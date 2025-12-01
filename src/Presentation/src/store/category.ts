import { defineStore } from "pinia";
import { Category } from "../core/types/Category";
import { ApiResponse } from "../core/types/ApiResponse";

export const useCategoryStore = defineStore('category', {
    state: () => ({
        categories: [] as Category[],
        side_bar: 0 as number,
        loading: false,
        error: null as string | null
    }),

    getters: {
        pos_categories(state): Category[] {
            return [
                { id: 0, name: "All Categories", slug: "", image: "", children: [] },
                ...state.categories
            ]
        },
        sub_categories(state): Category {
            return state.categories.find(cat => cat.id === state.side_bar) as Category
        }
    },

    actions: {
        async fetchCategories(): Promise<void> {
            this.loading = true
            this.error = null

            try {
                const res = await fetch(`${WC_POS_COUNTER_SETTING.rest_url}/categories`)
                const json = (await res.json()) as ApiResponse<Category[]>

                if (!json.success) throw new Error(json.message)

                this.categories = json.data ?? []
            } catch (e: any) {
                this.error = e.message
            } finally {
                this.loading = false
            }
        },

        setSideBar(value: number): void {
            this.side_bar = value
        }
    }
})