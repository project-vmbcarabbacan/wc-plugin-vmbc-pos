import { defineStore } from "pinia";
import { Product } from "../core/types/Product";
import { Cart } from "../core/types/Cart";
import { ApiResponse } from "../core/types/ApiResponse";
import { useSettingStore } from "./setting";

export const useCartStore = defineStore('cart', {
    state: () => ({
        cart: [] as Cart[],
        loading: false,
        error: null as string | null,
        receipt: 0 as number,
        cashier: '' as string
    }),

    getters: {
        tax(): number {
            const settingStore = useSettingStore();
            return settingStore.vat / 100
        },

        sub_total(state) {
            return state.cart.reduce((acc, l) => acc + (l.price * l.qty), 0)
        },

        total_tax(): number {
            return this.sub_total * this.tax
        },

        total_amount(): number {
            return this.sub_total + this.total_tax
        }
    },

    actions: {
        async checkout() {
            this.loading = true
            this.error = null

            try {
                const payload = { items: this.cart.map(i => ({ product_id: i.id, sku: i.sku, name: i.name, price: i.price, qty: i.qty })), create_wc_order: false };

                const res = await fetch(`${WC_POS_COUNTER_SETTING.rest_url}/create-order`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': WC_POS_COUNTER_SETTING.nonce
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        ...payload
                    })
                })

                const json = (await res.json()) as ApiResponse

                if (!json.success) throw new Error(json.message)

                this.receipt = json.data.receipt
                this.cashier = json.data.name

                return json

            } catch (e: any) {
                this.error = e.message
            } finally {
                this.loading = false
            }
        },

        addToCart(product: Product, qty: number = 1): void {
            const found = this.cart.find(x => x.id === product.id)
            if (found) found.qty = Math.max(1, found.qty + qty)
            else this.cart.push({
                id: product.id,
                sku: product.sku || '',
                name: product.name,
                price: product.price,
                currency: product.currency,
                qty
            })
        },

        removeFromCart(index: number) {
            this.cart.splice(index, 1)
        },

        clearCart() {
            this.cart = []
        }
    }
})