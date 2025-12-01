declare global {
    interface Window {
        WC_POS_COUNTER_SETTING: {
            rest_url: string;
            nonce: string;
            currency: string;
        };
    }
}

export { };
