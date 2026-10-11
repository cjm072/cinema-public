<template>
  <div class="summary-page">

    <section class="summary-card">

      <h1 class="title">{{ t('header.reviewSummary') }}</h1>

      <div class="summary-row">
        <span>{{ t('header.movie') }}</span>
        <span>{{ booking.movie }}</span>
      </div>

      <div class="summary-row">
        <span>{{ t('header.cinema') }}</span>
        <span>{{ booking.cinema }}</span>
      </div>

      <div class="summary-row">
        <span>{{ t('header.date') }}</span>
        <span>{{ booking.date }}</span>
      </div>

      <div class="summary-row">
        <span>{{ t('header.time') }}</span>
        <span>{{ booking.time }}</span>
      </div>

      <div class="summary-row">
        <span>{{ t('header.hall') }}</span>
        <span>{{ booking.hall }}</span>
      </div>

      <div class="summary-row">
        <span>{{ t('header.seats') }}</span>
        <span>
          <span
            v-for="seat in booking.seats"
            :key="seat"
            class="seat-tag"
          >
            {{ seat }}
          </span>
        </span>
      </div>

      <div class="summary-row total">
        <span>{{ t('header.total') }}</span>
        <span>${{ booking.total }}</span>
      </div>

      <button 
      class="checkout-btn"
      @click="handleCheckout">
        {{ t('button.checkoutAndPay') }}
      </button>

    </section>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getBooking } from '@/api/booking'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()

const router = useRouter()

const showtimeId = route.params.showtimeId

const bookingId = route.query.booking_id

const booking = ref({
  movie: null,
  cinema: null,
  date: null,
  time: null,
  hall: null,
  seats: null,
  total: 0
})

function handleCheckout() {
  router.push({
    path: `/payment/${showtimeId}`,
    query: {
      booking_id: bookingId
    }
  })
}

onMounted(async () => {
  const response = await getBooking(bookingId)
  const data = response.data

  booking.value = {
    movie: data.booking.showtime.movie.title,
    cinema: data.booking.showtime.hall.cinema.name,
    date: data.booking.showtime.start_time.split(' ')[0],
    time: data.booking.showtime.start_time.split(' ')[1],
    hall: data.booking.showtime.hall.name,
    seats: data.booking.booked_seats
      .sort((a, b) => {
        // compare row first
        if (a.seat.row !== b.seat.row) {
          return a.seat.row.localeCompare(b.seat.row)
        }

        // if same row, compare seat number
        return a.seat.seat_number - b.seat.seat_number
      })
      .map(s => `${s.seat.row}${s.seat.seat_number}`),
    total: data.total
  }
})
</script>

<style scoped lang="scss">
.summary-page {
  background: #000;
  color: #fff;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.summary-card {
  width: 500px;
  background: #111;
  padding: 32px;
  border-radius: 8px;
}

.title {
  margin-bottom: 24px;
  font-size: 1.8rem;
  text-align: center;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 14px;
  padding-bottom: 6px;
  border-bottom: 1px solid #222;
}

.summary-row.total {
  font-size: 1.2rem;
  font-weight: 600;
  margin-top: 20px;
}

.seat-tag {
  background: #ffef00;
  color: #000;
  padding: 4px 8px;
  margin-left: 6px;
}

.checkout-btn {
  margin-top: 28px;
  width: 100%;
  padding: 14px;
  background: #ffef00;
  color: #000;
  border: none;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;

  &:hover {
    background: #d4c800;
  }
}
</style>