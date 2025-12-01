<template>
    <div 
        v-for="category in sub_categories.children"
        :key="category.id"
        class="col-6 col-lg-4 mb-3"
    >
        <div 
            class="card category-card" 
            :class="{'active': activeCategory === category.id}"
            @click="selectedCategory(category)"
        >
            <div class="card-body text-center">
                <h6 class="card-title mb-1">{{ category.name }}</h6>
                <p class="text-primary fw-bold">Category</p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useCategoryStore } from '../../../store/category';
import { useProductStore } from '../../../store/product';
import { storeToRefs } from 'pinia'
import { Category } from '../../types/Category';
import { ref } from 'vue';

const categoryStore = useCategoryStore()
const productStore = useProductStore()

const { sub_categories } = storeToRefs(categoryStore)

const activeCategory = ref(0)

function selectedCategory(value: Category) {
    activeCategory.value = value.id,
    productStore.fetchProducts(value.slug)
}

</script>