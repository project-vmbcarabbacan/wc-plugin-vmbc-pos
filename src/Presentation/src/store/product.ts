import { defineStore } from "pinia";
import { Product } from "../core/types/Product";
import { ApiResponse } from "../core/types/ApiResponse";
import { useCartStore } from "./cart";

export const useProductStore = defineStore('product', {
    state: () => ({
        products: [] as Product[],
        display_products: [] as Product[],
        loading: false,
        error: null as string | null
    }),

    actions: {
        async fetchProducts(slug: string): Promise<void> {
            this.loading = true
            this.error = null

            try {
                const res = await fetch(`${WC_POS_COUNTER_SETTING.rest_url}/products`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': WC_POS_COUNTER_SETTING.nonce
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        slug
                    })
                })

                const json = (await res.json()) as ApiResponse<Product[]>

                if (!json.success) throw new Error(json.message)

                this.display_products = this.products = json.data ?? []

            } catch (e: any) {
                this.error = e.message
                this.display_products = this.products = []
            } finally {
                this.loading = false
            }
        },

        async searchProducts(search: string) {
            try {
                const res = await fetch(`${WC_POS_COUNTER_SETTING.rest_url}/products/search`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': WC_POS_COUNTER_SETTING.nonce
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        search
                    })
                })

                const json = (await res.json()) as ApiResponse<Product[]>

                if (!json.success) throw new Error(json.message)

                this.display_products = this.products = json.data ?? []

            } catch (e: any) {
                this.error = e.message
                this.display_products = this.products = []
            }
        },

        setProductOrCheckout(product: Product) {
            console.log({ product })
            if (product.type == 'variable') {
                const variables = [
                    {
                        id: 0,
                        type: 'go_back',
                        name: product.name,
                        parent: product.id
                    },
                    ...product.variables as Product[]
                ] as Product[]
                this.display_products = variables
            }

            if (product.type == 'go_back') {
                this.display_products = this.products
            }

            if (product.type == 'simple') {
                /* add the product to cart */
                const cartStore = useCartStore();
                cartStore.addToCart(product)
            }
        }
    }
})