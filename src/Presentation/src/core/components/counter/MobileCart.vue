<template>
    <div id="mobileCart" class="mobile-cart">
        <div class="mobile-cart-header">
            <h5 class="mb-0">Cart</h5>
            <button class="btn-close" onclick="closeCart()"></button>
        </div>
        <div id="mobileCartItems" class="p-3">
            <CartItem />
        </div>
        <div class="p-3 border-top bg-white">
            <CheckoutItem />
        </div>
    </div>
</template>

<script setup lang="ts">
import CartItem from './CartItem.vue';
import CheckoutItem from './CheckoutItem.vue';

</script>