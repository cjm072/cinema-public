<template>
  <div class="movie-details-page">

    <div class="movie-container">

      <!-- LEFT COLUMN -->
      <div class="poster-section">
        <img
          :src="movie.poster_url"
          :alt="movie.title"
          class="movie-poster"
        >
      </div>

      <!-- RIGHT COLUMN -->
      <div class="details-section">

        <!-- Title -->
        <h1 class="movie-title">
          {{ movie.title }}
        </h1>

        <!-- Movie Meta -->
        <div class="movie-meta-grid">

          <div class="meta-card">
            <span class="label">{{ t('movie.runningTime') }}</span>
            <span class="value">{{ formattedDuration }}</span>
          </div>

          <div class="meta-card">
            <span class="label">{{ t('movie.spokenLanguage') }}</span>
            <span class="value">{{ movie.language }}</span>
          </div>

          <div class="meta-card">
            <span class="label">{{ t('movie.genre') }}</span>
            <span class="value">{{ movie.genre }}</span>
          </div>

          <div class="meta-card">
            <span class="label">{{ t('movie.subtitles') }}</span>
            <span class="value">
                {{ movie.subtitles.join(', ') }}
            </span>
          </div>

        </div>

        <!-- Director -->
        <div class="info-section">
          <h2>{{ t('movie.director') }}</h2>

          <p>
            {{ movie.director }}
          </p>
        </div>

        <!-- Cast -->
        <div class="info-section">
          <h2>{{ t('movie.cast') }}</h2>

          <p>
            {{ movie.cast.join(', ') }}
          </p>
        </div>

        <!-- Description -->
        <div class="info-section">
          <h2>{{ t('movie.description') }}</h2>

          <p class="description">
            {{ movie.description }}
          </p>
        </div>

      </div>

    </div>

    <!-- Floating Buy Ticket Button -->
    <button class="buy-ticket-btn" @click="handleBuyTicket">
        {{ t('button.buyTicketsNow') }}
    </button>

  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getMovie } from '@/api/movie'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()

const router = useRouter()

const movieId = route.params.movieId

const movie = ref({
  title: '',
  poster_url: '',
  duration: 0,
  genre: '',
  language: '',
  subtitles: [],
  director: '',
  cast: [],
  description: '',
})

const formattedDuration = computed(() => {

  const totalMinutes = movie.value.duration

  const hours = Math.floor(totalMinutes / 60)

  const minutes = totalMinutes % 60

  if (hours === 0) {
    return `${minutes} mins`
  }

  return `${hours} hr ${minutes} mins`
})

const handleBuyTicket = () => {
    router.push(`/showtimes/${movieId}`)
}

onMounted(async () => {
  try {
    const response = await getMovie(movieId)

    movie.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
})
</script>

<style scoped lang="scss">
.movie-details-page {
  min-height: 100vh;
  background: #000;
  color: #fff;
  padding: 50px;
}

.movie-container {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 50px;
  align-items: start;
}

/* LEFT */
.poster-section {
  width: 100%;
}

.movie-poster {
  width: 100%;
  border-radius: 14px;
  object-fit: cover;
  box-shadow: 0 0 30px rgba(255, 255, 255, 0.08);
}

/* RIGHT */
.details-section {
  display: flex;
  flex-direction: column;
  gap: 35px;
}

.movie-title {
  font-size: 42px;
  font-weight: 700;
  line-height: 1.2;
}

/* META GRID */
.movie-meta-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
}

.meta-card {
  background: #111;
  padding: 18px;
  border-radius: 12px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.label {
  color: #888;
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.value {
  font-size: 16px;
  font-weight: 600;
}

/* INFO */
.info-section {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.info-section h2 {
  font-size: 22px;
  color: #ffef00;
}

.info-section p {
  color: #ccc;
  line-height: 1.8;
  font-size: 15px;
}

.description {
  max-width: 900px;
}

/* RESPONSIVE */
@media (max-width: 900px) {

  .movie-container {
    grid-template-columns: 1fr;
  }

  .poster-section {
    max-width: 320px;
    margin: 0 auto;
  }

  .movie-title {
    text-align: center;
    font-size: 32px;
  }

  .movie-meta-grid {
    grid-template-columns: 1fr;
  }
}

.buy-ticket-btn {
  position: fixed;
  right: 30px;
  bottom: 30px;

  background: #ffef00;
  color: #000;

  border: none;
  border-radius: 10px;

  padding: 16px 28px;

  font-size: 16px;
  font-weight: 700;

  cursor: pointer;

  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);

  transition: 0.25s ease;

  z-index: 1000;

  &:hover {
    transform: translateY(-2px) scale(1.03);
  }
}
</style>