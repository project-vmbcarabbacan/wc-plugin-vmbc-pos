<template>
    <div id="receiptForm">
      <h2>Receipt</h2>
      <p>Order ID: #{{ receipt }}</p>
      <p>Customer: {{ cashier }}</p>
      <CartItem />
      <p v-if="vat > 0">Sub Total:  <span class="cart-total"> {{ currency }} {{ settingStore.formatMoney(sub_total) }} </span></p>
    <p v-if="vat > 0">Vat {{ vat }}: <span class="cart-total">{{ currency }} {{ settingStore.formatMoney(total_tax) }} </span></p>
    <p>Total:  <span class="cart-total"> {{ currency }} {{ settingStore.formatMoney(total_amount) }} </span></p>
    </div>
</template>
<script setup lang="ts">
import CartItem from './CartItem.vue';

import { useCartStore } from '../../../store/cart';
import { useSettingStore } from '../../../store/setting';
import { storeToRefs } from 'pinia';

const cartStore = useCartStore()
const settingStore = useSettingStore()

const { currency, vat } = storeToRefs(settingStore)
const { sub_total, total_tax, total_amount, receipt, cashier } = storeToRefs(cartStore)


</script>