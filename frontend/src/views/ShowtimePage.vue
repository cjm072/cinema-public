<template>
  <div class="showtime-page">

    <!-- Movie Banner -->
    <section
      v-if="movie"
      class="movie-banner"
      :style="{ backgroundImage: `url(${movie.poster_url})` }"
    >
      <div class="banner-overlay">
        <div class="movie-info">
          <h1 class="movie-title">{{ movie.title }}</h1>
          <div class="movie-meta">
            <span>{{ movie.duration }}</span>
            <span class="dot">•</span>
            <span>{{ movie.language }}</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Date Selector -->
    <section class="date-section">
      <h2>{{ t('showtime.selectDate') }}</h2>
      <div class="date-list">
        <div
          v-for="date in dates"
          :key="date"
          class="date-item"
          :class="{ active: selectedDate === date }"
          @click="selectedDate = date"
        >
          {{ formatDate(date) }}
        </div>
      </div>
    </section>

    <!-- Cinema & Showtime -->
    <section class="cinema-section">
      <h2>{{ t('showtime.selectCinemaAndTime') }}</h2>

      <div
        v-for="cinema in cinemas"
        :key="cinema.id"
        class="cinema-block"
      >
        <h3 class="cinema-name">{{ cinema.name }}</h3>

        <div class="showtime-list">
          <button
            v-for="(showtime) in cinema.showtimes"
            :key="showtime"
            class="showtime-btn"
            @click="goToSeatSelection(showtime.showtimeId, showtime.price)"
          >
            {{ showtime.time }}
            <hr>
            {{ showtime.hall }}
          </button>
        </div>
      </div>
    </section>

  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getMovieShowtimes, getMovie } from '@/api/movie'
import { createBooking } from '@/api/booking'
import { useShowtimeStore } from '@/stores/showtime'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()

const movieId = route.params.id

const userId = JSON.parse(localStorage.getItem('user'))?.id

const router = useRouter()

const showtimeStore = useShowtimeStore()

async function goToSeatSelection(showtimeId, showtimePrice) {
  try {
    showtimeStore.setShowtimePrice(showtimePrice)
    
    const response = await createBooking({
      user_id: userId,
      showtime_id: showtimeId
    })

    const bookingId = response.data.booking.id

    router.push(`/seats/${showtimeId}?booking_id=${bookingId}`)
  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

const movie = ref(null)

const showtimes = ref([])

const dates = computed(() => {
  if (!showtimes.value) return []

  const uniqueDates = new Set()

  showtimes.value.forEach(st => {
    const dateOnly = st.start_time.split(' ')[0]
    uniqueDates.add(dateOnly)
  })

  return Array.from(uniqueDates).sort()
})

const selectedDate = ref(null)

const cinemas = computed(() => {
  if (!showtimes.value || !selectedDate.value) return []

  const grouped = {}

  showtimes.value.forEach(st => {

    const dateOnly = st.start_time.split(' ')[0]

    if (dateOnly !== selectedDate.value) return

    const cinema = st.hall.cinema

    if (!grouped[cinema.id]) {
      grouped[cinema.id] = {
        id: cinema.id,
        name: cinema.name,
        showtimes: []
      }
    }

    grouped[cinema.id].showtimes.push({
      showtimeId: st.id,
      time: st.start_time.split(' ')[1].slice(0,5),
      hall: st.hall.name,
      price: st.price
    })
  })

  Object.values(grouped).forEach(cinema => {
    cinema.showtimes.sort((a, b) => a.time.localeCompare(b.time))
  })

  return Object.values(grouped)
})

function formatDate(dateStr) {
  const d = new Date(dateStr)
  return d.toLocaleDateString([], {
    weekday: 'short',
    day: 'numeric',
    month: 'short',
  })
}

onMounted(async () => {
  const response = await getMovieShowtimes(movieId)
  showtimes.value = response.data

  if (dates.value.length > 0) {
    selectedDate.value = dates.value[0]
  }

  const movieResponse = await getMovie(movieId)
  movie.value = movieResponse.data
})
</script>

<style scoped lang="scss">
.showtime-page {
  background: #000;
  color: #fff;
}

/* Banner */
.movie-banner {
  height: 420px;
  background-size: cover;
  background-position: center;
  position: relative;
}

.banner-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to top,
    rgba(0, 0, 0, 0.85),
    rgba(0, 0, 0, 0.2)
  );
  display: flex;
  align-items: flex-end;
}

.movie-info {
  padding: 40px;
}

.movie-title {
  font-size: 2.5rem;
  font-weight: 700;
}

.movie-meta {
  margin-top: 8px;
  font-size: 1rem;
  opacity: 0.9;

  .dot {
    margin: 0 8px;
  }
}

/* Date Section */
.date-section {
  padding: 40px;
}

.date-list {
  display: flex;
  gap: 16px;
  margin-top: 16px;
  flex-wrap: wrap;
}

.date-item {
  padding: 10px 18px;
  border: 1px solid #555;
  cursor: pointer;
  border-radius: 6px;
  transition: 0.3s;

  &:hover {
    background: #222;
  }

  &.active {
    background: #ffef00;
    color: #000;
    font-weight: 600;
  }
}

/* Cinema Section */
.cinema-section {
  padding: 40px;
}

.cinema-block {
  margin-bottom: 32px;
}

.cinema-name {
  margin-bottom: 12px;
  font-size: 1.2rem;
}

.showtime-list {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.showtime-btn {
  padding: 8px 16px;
  border: 1px solid #888;
  background: transparent;
  color: #fff;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;

  &:hover {
    border-color: #ffef00;
    color: #ffef00;
  }
}
</style>
