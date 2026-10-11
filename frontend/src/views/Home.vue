<template>
  <div class="home">
    <HeroMovieCarousel />

    <MovieShowtimeSection />

    <Top10MoviesTable />
  </div>
</template>

<script setup>
import HeroMovieCarousel from '@/components/home/HeroMovieCarousel.vue'
import MovieShowtimeSection from '@/components/home/MovieShowtimeSection.vue'
import Top10MoviesTable from '@/components/home/Top10MoviesTable.vue'
</script>

<style scoped>
.home {
  background-color: #000000;
}
</style>
