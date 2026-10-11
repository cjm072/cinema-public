<template>
  <div class="seat-page">

    <!-- ========================= -->
    <!-- BOOKING INFO SECTION -->
    <!-- ========================= -->
    <section class="booking-info">

      <div class="movie-header">
        <h1>{{ movie.title }}</h1>
        <span class="duration">{{ movie.duration }}</span>
      </div>

      <div class="cinema-info">
        <p>{{ cinema.name }}</p>
        <p>{{ cinema.address }}</p>
        <p>{{ selectedShowtime.date }} • {{ selectedShowtime.time }} • {{ selectedShowtime.hall }}</p>
      </div>

    </section>

    <!-- ========================= -->
    <!--  SEAT LAYOUT SECTION -->
    <!-- ========================= -->
    <section class="seat-layout">

      <div class="timer">
        {{ t('seat.seatsHeldFor') }}: <strong>{{ minutes }}:{{ seconds }}</strong>
      </div>

      <div class="screen">{{ t('seat.screen') }}</div>

      <div class="seats">
        <div
          v-for="row in seatRows"
          :key="row"
          class="seat-row"
        >
          <div
            v-for="num in 8"
            :key="num"
            class="seat"
            :class="{
              selected: isSelected(row + num),
              taken: isTaken(row + num)
            }"
            @click="toggleSeat(row, num)"
          >
            {{ row + num }}
          </div>
        </div>
      </div>

    </section>

    <!-- ========================= -->
    <!--  SUMMARY SECTION -->
    <!-- ========================= -->
    <section class="summary">
        <div class="summary-top">
            <div class="summary-left">
            <h3>{{ t('seat.selectedSeats') }}</h3>
            <div v-if="selectedSeats.length">
                <span
                v-for="seat in selectedSeats"
                :key="seat"
                class="seat-tag"
                >
                {{ seat }}
                </span>
            </div>
            <div v-else>{{ t('seat.noSeatsSelected') }}</div>
            </div>

            <div class="summary-right">
            <h3>{{ t('header.total') }}</h3>
            <p class="price">RM {{ totalPrice }}</p>
            </div>
        </div>

        <!-- Button now full-width row -->
        <button
            class="confirm-btn"
            :disabled="!selectedSeats.length"
            @click="goToSummary"
        >
            {{ t('button.confirm') }}
        </button>
    </section>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getBookedSeats, toggleSeatLock } from '@/api/bookedSeat'
import { getBooking } from '@/api/booking'
import { getMovieShowtimes} from '@/api/movie'
import { useShowtimeStore } from '@/stores/showtime'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()

const router = useRouter()

const showtimeId = route.params.showtimeId

const bookingId = route.query.booking_id

const showtimeStore = useShowtimeStore()

const seats = ref([])

const movie = ref({
  id: null,
  title: '',
  duration: ''
})

const cinema = ref({
  name: '',
  address: ''
})

const selectedShowtime = ref({
  date: '',
  time: '',
  hall: ''
})

const seatRows = ['A', 'B', 'C', 'D', 'E']

const takenSeats = ref([])

const selectedSeats = ref([])

async function toggleSeat(row, seatNumber) {
  const seat = row + seatNumber

  if (isTaken(seat)) return

  try {
    await toggleSeatLock({
      booking_id: bookingId,
      showtime_id: showtimeId,
      row: row,
      seat_number: seatNumber
    })

    if (selectedSeats.value.includes(seat)) {
      selectedSeats.value = selectedSeats.value.filter(s => s !== seat)
    } else {
      selectedSeats.value.push(seat)
    }

  } catch (error) {
    console.error('Failed to toggle seat lock', error)
  }
}

function isSelected(seat) {
  return selectedSeats.value.includes(seat)
}

function isTaken(seat) {
  return takenSeats.value.includes(seat)
}

const seatPrice = showtimeStore.showtimePrice

const totalPrice = computed(() =>
  selectedSeats.value.length * seatPrice
)

function goToSummary() {
  router.push({
    name: 'Summary',
    params: {
      showtimeId: showtimeId
    },
    query: {
      booking_id: bookingId
    }
  })
}

/* 10-minute countdown */
const timeLeft = ref(600)
let interval = null

const minutes = computed(() =>
  String(Math.floor(timeLeft.value / 60)).padStart(2, '0')
)

const seconds = computed(() =>
  String(timeLeft.value % 60).padStart(2, '0')
)

function resetTimer() {
  timeLeft.value = 600
}

let pollInterval = null

async function fetchSeats() {
  try {
    const response = await getBookedSeats(showtimeId, bookingId)

    const data = response.data

    seats.value = data

    takenSeats.value = [
      ...data.locked,
      ...data.confirmed
    ].map(seat => `${seat.row}${seat.seat_number}`)

  } catch (error) {
    console.error('Failed to fetch seats', error)
  }
}

onMounted(async() => {
  try {
    const response = await getBooking(bookingId)
    const data = response.data

    movie.value = {
      id: data.booking.showtime.movie.id,
      title: data.booking.showtime.movie.title,
      duration: data.booking.showtime.movie.duration
    }

    cinema.value = {
      name: data.booking.showtime.hall.cinema.name,
      address: `${data.booking.showtime.hall.cinema.street}, ${data.booking.showtime.hall.cinema.postcode}, ${data.booking.showtime.hall.cinema.state}`
    }

    selectedShowtime.value = {
      date: data.booking.showtime.start_time.split(' ')[0],
      time: data.booking.showtime.start_time.split(' ')[1],
      hall: data.booking.showtime.hall.name
    }

  } catch (error) {
    console.error('Failed to fetch booking info', error)
  }
  
  await fetchSeats()

  selectedSeats.value = seats.value.locked_by_me
    .map(seat => `${seat.row}${seat.seat_number}`)

  pollInterval = setInterval(fetchSeats, 5000)

  interval = setInterval(() => {
    if (timeLeft.value > 0) {
      timeLeft.value--
    } else {

      clearInterval(interval)

      alert('Seat hold expired')

      router.back()
    }
  }, 1000)
})

onUnmounted(() => {
  clearInterval(interval)
  clearInterval(pollInterval)
})
</script>

<style scoped lang="scss">
.seat-page {
  background: #000;
  color: #fff;
  padding-bottom: 40px;
}

/* Booking Info */
.booking-info {
  padding: 32px;
  border-bottom: 1px solid #333;
}

.movie-header {
  display: flex;
  gap: 12px;
  align-items: baseline;

  h1 {
    font-size: 1.8rem;
  }

  .duration {
    opacity: 0.7;
  }
}

.available-showtime {
  margin-top: 20px;
}

.showtime-list {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.showtime-btn {
  padding: 6px 14px;
  border: 1px solid #777;
  background: transparent;
  color: #fff;
  cursor: pointer;

  &.active {
    background: #ffef00;
    color: #000;
  }
}

/* Seat Layout */
.seat-layout {
  padding: 32px;
  text-align: center;
}

.screen {
  margin: 20px auto;
  width: 60%;
  padding: 10px;
  background: #222;
  border-radius: 50px;
}

.seats {
  margin-top: 20px;
}

.seat-row {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-bottom: 10px;
}

.seat {
  width: 36px;
  height: 36px;
  background: #444;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 0.8rem;

  &.selected {
    background: #ffef00;
    color: #000;
  }

  &.taken {
    background: #777;
    cursor: not-allowed;
  }
}

/* Summary */
.summary {
  margin-top: 30px;
  padding: 32px;
  border-top: 1px solid #333;
}

.summary-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.confirm-btn {
  margin-top: 24px;
  width: 100%;
  padding: 14px;
  background: #ffef00;
  border: none;
  color: #000;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: 0.3s;

  &:disabled {
    background: #666;
    cursor: not-allowed;
  }

  &:hover:not(:disabled) {
    background: #d4c800;
  }
}

.seat-tag {
  background: #ffef00;
  color: #000;
  padding: 4px 10px;
  margin-right: 6px;
}

.price {
  font-size: 1.5rem;
  font-weight: 600;
}
</style>