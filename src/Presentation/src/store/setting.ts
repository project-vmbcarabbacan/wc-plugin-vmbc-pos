import { defineStore } from "pinia";

export const useSettingStore = defineStore('setting', {
    state: () => ({
        vat: Number(
            (window.WC_POS_COUNTER_SETTING && WC_POS_COUNTER_SETTING.pos_vat)
                ? WC_POS_COUNTER_SETTING.pos_vat
                : 0
        ) as number,
        currency: (window.WC_POS_COUNTER_SETTING && WC_POS_COUNTER_SETTING.currency)
            ? WC_POS_COUNTER_SETTING.currency
            : '$' as string
    }),

    actions: {
        formatMoney(num: number) {
            const formatter = new Intl.NumberFormat('en-US', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            return formatter.format(num);
        }
    }
})