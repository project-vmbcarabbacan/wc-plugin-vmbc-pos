<template>
    <h6 v-if="vat > 0">Sub Total:  <span class="cart-total"> {{ currency }} {{ settingStore.formatMoney(sub_total) }} </span></h6>
    <h6 v-if="vat > 0">Vat {{ vat }}% : <span class="cart-total">{{ currency }} {{ settingStore.formatMoney(total_tax) }} </span></h6>
    <h6>Total:  <span class="cart-total"> {{ currency }} {{ settingStore.formatMoney(total_amount) }} </span></h6>
    <button 
        class="btn btn-success w-100 mt-2"
        @click="checkout"
    >
        Checkout
    </button>
</template>

<script setup lang="ts">
import { useCartStore } from '../../../store/cart';
import { useSettingStore } from '../../../store/setting';
import { storeToRefs } from 'pinia';

const cartStore = useCartStore()
const settingStore = useSettingStore()

const { currency, vat } = storeToRefs(settingStore)
const { sub_total, total_tax, total_amount } = storeToRefs(cartStore)

async function checkout() {
    await cartStore.checkout()
    resetNav()
    printReceipt()
    cartStore.clearCart()
}

function printReceipt() {
    const receipt = document.getElementById("receiptForm")
    if (!receipt) return

    const printWindow = window.open('', '', 'width=600,height=600')
    if (!printWindow) return

    printWindow.document.write(`
        <html>
        <head>
            <title>Print Receipt</title>
            <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #000; padding: 5px; text-align: left; }
            th { background: #eee; }
            .no-print { display: none !important; }
            .cart-total { float: right !important; }
            </style>
        </head>
        <body>
            ${receipt.innerHTML}
        </body>
        </html>
    `)

    printWindow.document.close()
    printWindow.focus()
    printWindow.print()
    printWindow.close()
}

function resetNav() {
    document.querySelectorAll('.mobile-nav-item')
        .forEach(btn => btn.classList.remove('active'));

    const btnHome = document.getElementById('btnHome')!;

    const productGrid = document.getElementById('productGrid')!;
    const mobileCart  = document.getElementById('mobileCart')!;

    btnHome.classList.add('active')

    productGrid.classList.add('active');
    mobileCart.classList.remove('active');
}

</script>