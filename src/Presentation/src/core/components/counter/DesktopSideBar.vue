<template>
    <div class="col-md-2 d-none d-md-block">
        <div class="list-group">
            <button 
                v-for="category in pos_categories"
                class="list-group-item list-group-item-action"
                :class="{'active': side_bar == category.id}"
                @click="setSideBar(category)"
            >
                {{ category.name }}
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { defineEmits } from 'vue';
import { useCategoryStore } from '../../../store/category';
import { useProductStore } from '../../../store/product';
import { storeToRefs } from 'pinia'
import { Category } from '../../types/Category';

const emit = defineEmits([ 'clear' ])

const categoryStore = useCategoryStore()
const productStore = useProductStore()

const { pos_categories, side_bar } = storeToRefs(categoryStore)

async function setSideBar(value: Category) {
    categoryStore.setSideBar(value.id)
    await productStore.fetchProducts(value.slug)
    emit("clear")
}

</script>