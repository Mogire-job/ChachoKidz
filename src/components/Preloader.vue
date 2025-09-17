<template>
  <transition name="fade">
    <div v-if="show" id="preloader">
      <div class="preloader">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </transition>
</template>

<script setup>
defineProps({ show: { type: Boolean, default: true } })
</script>

<style scoped>
#preloader { position: fixed; inset: 0; z-index: 9999; }
.fade-enter-active, .fade-leave-active { transition: opacity .35s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
