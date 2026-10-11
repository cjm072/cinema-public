<template>
  <section class="showtime-section">
    <div class="section-header">
      <h2>Movie Showtimes</h2>
    </div>

    <MovieHorizontalCarousel :category="activeTab" />
  </section>
</template>

<script setup>
import { ref } from 'vue'
import MovieHorizontalCarousel from './MovieHorizontalCarousel.vue'
</script>

<style scoped>
.section-header {
  color: #fff;
}
</style>
