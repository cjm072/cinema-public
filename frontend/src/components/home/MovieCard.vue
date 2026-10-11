<template>
  <v-card width="160" class="mx-2" @click="goToShowtimes">
    <v-btn
      icon
      size="small"
      class="info-btn"
      @click.stop="goToMovieDetails"
    >
      <v-icon size="18">
        mdi-information
      </v-icon>
    </v-btn>
    <v-img :src="movie.poster_url" height="220" cover />
    <v-card-title class="text-sm">
      {{ movie.title }}
    </v-card-title>
  </v-card>
</template>

<script setup>
import { useRouter } from 'vue-router'

const props = defineProps({
  movie: Object
})

const router = useRouter()

function goToShowtimes() {
  router.push(`/showtimes/${props.movie.id}`)
}

function goToMovieDetails() {
  router.push({
    name: 'Movie',
    params: {
      movieId: props.movie.id
    }
  })
}
</script>

<style scoped>
.movie-card {
  cursor: pointer;
}

.info-btn {
  position: absolute;
  top: 8px;
  left: 8px;
  z-index: 10;
  background: rgba(0, 0, 0, 0.7);
  color: white;
}
</style>