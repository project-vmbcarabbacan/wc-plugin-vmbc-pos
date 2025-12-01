<template>
    <div 
        class="col-6 col-lg-4 mb-3"
        v-for="product in display_products"
        :key="product.id"
    >
            <div class="card product-card h-100 d-flex flex-column" @click="addToCart(product)">
                <template v-if="product.type != 'go_back'">
                    <img :src="product.image" class="fixed-img" >
                    <div class="card-body text-center">
                        <h6 class="card-title mb-1">{{ product.name }}</h6>
                        <p class="text-primary fw-bold" v-if="product.type == 'simple'" v-html="`${product.currency} ${product.price}`"></p>
                        <p class="text-primary fw-bold" v-else> Select Option </p>
                    </div>
                </template>
                <div class="card-body d-flex justify-content-center align-items-center text-center flex-grow-1" v-else>
                        <h6 class="card-title mb-1">Back to {{ product.name }}</h6>
                    </div>
            </div>
        </div>
</template>

<script setup lang="ts">
import { useProductStore } from '../../../store/product';
import { storeToRefs } from 'pinia'
import { Product } from '../../types/Product';

const productStore = useProductStore()

const { display_products } = storeToRefs(productStore)

function addToCart(product: Product) {
    productStore.setProductOrCheckout(product)
}

</script>