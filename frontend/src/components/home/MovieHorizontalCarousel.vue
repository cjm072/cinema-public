<template>
  <v-carousel
    v-if="slides.length > 0"
    cycle
    interval="3000"
    hide-delimiters
    height="320"
  >
    <v-carousel-item
      v-for="(slide, index) in slides"
      :key="index"
    >
      <div class="movie-row">
        <MovieCard
          v-for="movie in slide"
          :key="movie.id"
          :movie="movie"
        />
      </div>
    </v-carousel-item>
  </v-carousel>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import MovieCard from './MovieCard.vue'
import { getMovies } from '@/api/movie'

const movies = ref([])

const MOVIES_PER_SLIDE = 4

onMounted(async () => {
  try {
    const response = await getMovies()
    movies.value = response.data
  } catch (error) {
    console.error('Failed to fetch movies:', error)
  }
})

const slides = computed(() => {
  const result = []
  for (let i = 0; i < movies.value.length; i += MOVIES_PER_SLIDE) {
    result.push(movies.value.slice(i, i + MOVIES_PER_SLIDE))
  }
  return result
})
</script>

<style scoped>
.movie-row {
  display: flex;
  justify-content: center;
  gap: 16px;
}
</style>
