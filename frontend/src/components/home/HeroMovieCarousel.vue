<template>
  <v-carousel
    v-if="movies.length > 0"
    cycle
    hide-delimiters
    height="auto"
  >
    <v-carousel-item
      v-for="movie in movies"
      :key="movie.id"
    >
      <div class="hero-slide">
        <img :src="movie.banner_url" />
        <div class="overlay">
          <h1>{{ movie.title }}</h1>
          <button class="buy-ticket-btn" @click="goToShowtimes(movie.id)">BUY NOW</button>
        </div>
      </div>
    </v-carousel-item>
  </v-carousel>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getMovies } from '@/api/movie'
import { useRouter } from 'vue-router'

const router = useRouter()

const movies = ref([])

const goToShowtimes = (movieId) => {
  router.push(`/showtimes/${movieId}`)
}

onMounted(async () => {
  try {
    const response = await getMovies()
    movies.value = response.data
  } catch (error) {
    console.error('Failed to fetch movies:', error)
  }
})
</script>

<style scoped>
.overlay {
  position: absolute;
  left: 5%;
  bottom: 10%;

  color: white;
}

.buy-ticket-btn {
  background-color: #FFEF00;
  color: #000000;
  font-weight: 500;
}

.hero-slide {
  position: relative;
  width: 100%;
  max-width: 100%;
  margin: 0 auto;
  aspect-ratio: 16 / 9;
  max-height: auto;
}

.hero-slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

</style>
