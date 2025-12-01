<template>
     <!-- ========================= NAVBAR ========================= -->
    <DesktopNavgiation />
    <ReceiptForm />

    <!-- ========================= MAIN LAYOUT ========================= -->
    <div class="container-fluid mt-3">
        <div class="row">

            <!-- CATEGORY SIDEBAR (Desktop Only) -->
            <DesktopSideBar @clear="search = ''" />

            <!-- PRODUCT GRID -->
            <div class="col-md-7">
                <input 
                    type="text" 
                    class="form-control mb-3" 
                    placeholder="Search products..."
                    v-model="search"
                    @keyup.enter="searchProducts"
                >

                <div class="row active" id="productGrid">
                    <!-- CATEGORY CARD -->
                     <CategoryCard />

                    <!-- PRODUCT CARD -->
                    <ProductCard />
                </div>
            </div>

            <!-- CART SIDEBAR (Desktop) -->
            <DesktopCheckout />

        </div>
    </div>

    <!-- ========================= MOBILE CART (BOTTOM SHEET) ========================= -->
    <MobileCart />

    <!-- Bottom Mobile Navbar -->
     <MobileNavigation />
    
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useProductStore } from '../store/product';
import { useCategoryStore } from '../store/category';
import { storeToRefs } from 'pinia'

import DesktopNavgiation from '../core/components/counter/DesktopNavgiation.vue';
import DesktopSideBar from '../core/components/counter/DesktopSideBar.vue';
import ProductCard from '../core/components/counter/ProductCard.vue';
import CategoryCard from '../core/components/counter/CategoryCard.vue';
import DesktopCheckout from '../core/components/counter/DesktopCheckout.vue';
import MobileCart from '../core/components/counter/MobileCart.vue';
import MobileNavigation from '../core/components/counter/MobileNavigation.vue';
import ReceiptForm from '../core/components/counter/ReceiptForm.vue';

const categoryStore = useCategoryStore()
const productStore = useProductStore()

const search = ref('')

async function searchProducts() {
    await productStore.searchProducts(search.value)
    categoryStore.setSideBar(0)
}
</script>