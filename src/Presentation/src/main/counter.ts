import { createApp } from 'vue';
import { createPinia } from 'pinia'
import App from '../pages/Counter.vue';
import { useCategoryStore } from '../store/category';
import { useProductStore } from '../store/product';
import "../core/styles/main-style.css"


async function init() {
    const app = createApp(App)
    const pinia = createPinia()

    app.use(pinia)

    const categoryStore = useCategoryStore()
    const productStore = useProductStore()
    await categoryStore.fetchCategories()
    await productStore.fetchProducts('')

    app.mount('#vmbc-pos-counter')
}

init()