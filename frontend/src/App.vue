<template>
  <div id="app">
    <Header
      :hiddenByScroll="headerHiddenByScroll"
      :hiddenByRoute="headerHiddenByRoute"
    />

    <router-view />

    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import Header from './components/Header.vue'
import Footer from './components/Footer.vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const headerHiddenByScroll = ref(false)
let lastScrollY = window.scrollY

const handleScroll = () => {
  const currentScrollY = window.scrollY

  if (currentScrollY > lastScrollY && currentScrollY > 50) {
    headerHiddenByScroll.value = true
  } else {
    headerHiddenByScroll.value = false
  }

  lastScrollY = currentScrollY
}

const headerHiddenByRoute = computed(() => {
  return route.path.startsWith('/admin')
})

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<style scoped>
#app {
  background-color: #000000;
  width: 100%;
}
</style>
