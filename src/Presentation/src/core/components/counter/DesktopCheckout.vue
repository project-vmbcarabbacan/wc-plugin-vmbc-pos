<template>
    <div class="col-md-3 d-none d-md-block">
                <div class="card shadow-sm" id="cartSidebar">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Cart</h5>
                    </div>
                    <div id="cartItems">
                        <CartItem />

                    </div>
                    <div class="card-footer">
                        <CheckoutItem />
                    </div>
                </div>
            </div>
</template>
<script setup lang="ts">
import CartItem from './CartItem.vue';
import CheckoutItem from './CheckoutItem.vue';


</script>