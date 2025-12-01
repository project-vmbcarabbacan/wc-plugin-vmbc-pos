<template>
    <table class="widefat cart-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th class="no-print"></th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(line, idx) in cart" :key="idx">
                <td>{{ line.name }}</td>
                <td>{{ line.qty }}</td>
                <td>{{ currency }} {{ settingStore.formatMoney(line.price * line.qty) }}</td>
                <td class="no-print">
                    <i @click="removeFromCart(idx)" class="bi bi-trash text-red"></i>
                </td>
            </tr>
        </tbody>
    </table>
</template>

<script setup lang="ts">
import { useCartStore } from '../../../store/cart';
import { useSettingStore } from '../../../store/setting';
import { storeToRefs } from 'pinia';

const cartStore = useCartStore()
const settingStore = useSettingStore()
const { currency } = storeToRefs(settingStore)
const { cart } = storeToRefs(cartStore)


function removeFromCart(index: number) {
    cartStore.removeFromCart(index)
}

</script>