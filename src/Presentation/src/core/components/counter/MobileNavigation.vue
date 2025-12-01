<template>
    <nav class="mobile-nav d-md-none">
        <button class="mobile-nav-item active" id="btnHome" ref="product" @click="changeNav('product')"><i class="bi bi-box"></i><br>Products</button>
        <button class="mobile-nav-item" id="btnCart" ref="cart" @click="changeNav('cart')"><i class="bi bi-cart"></i><br>Cart</button>
    </nav>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const product = ref<HTMLElement | null>(null)
const cart = ref<HTMLElement | null>(null)

const productGrid = document.getElementById('productGrid')!;
const mobileCart  = document.getElementById('mobileCart')!;

function changeNav(value: string) {

    document.querySelectorAll('.mobile-nav-item')
        .forEach(btn => btn.classList.remove('active'))

    if(value == 'product' && product.value) {
        product.value.classList.add('active')

        productGrid.classList.add('active');
        mobileCart.classList.remove('active');
    }

    if(value == 'cart' && cart.value) {
        cart.value.classList.add('active')

        productGrid.classList.remove('active');
        mobileCart.classList.add('active');
    }
}

</script>