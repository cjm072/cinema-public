<template>
  <div class="payment-page">
    <div class="payment-card">
      <h1>{{ t('header.payment') }}</h1>

      <!-- Payment Details Section -->
      <div class="payment-details">
        <h2>{{ t('header.paymentDetails') }}</h2>

        <div class="detail-row">
          <span>{{ t('header.movie') }}</span>
          <span>{{ booking.movie }}</span>
        </div>

        <div class="detail-row">
          <span>{{ t('header.cinema') }}</span>
          <span>{{ booking.cinema }}</span>
        </div>

        <div class="detail-row">
          <span>{{ t('header.date') }}</span>
          <span>{{ booking.date }}</span>
        </div>

        <div class="detail-row">
          <span>{{ t('header.time') }}</span>
          <span>{{ booking.time }}</span>
        </div>

        <div class="detail-row total">
          <span>{{ t('header.TotalAmount') }}</span>
          <span>RM {{ booking.total }}</span>
        </div>
      </div>

      <!-- Stripe Payment Element -->
      <div id="card-element" class="card-element"></div>

      <button
        class="pay-btn"
        :disabled="loading"
        @click="handlePayment"
      >
        {{ loading ? t('button.processing') : t('button.payNow') }}
      </button>

      <p v-if="errorMessage" class="error">
        {{ errorMessage }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { loadStripe } from '@stripe/stripe-js'
import { useRoute, useRouter } from 'vue-router'
import { getBooking } from '@/api/booking'
import { createPaymentIntent } from '@/api/payment'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()

const router = useRouter()

const bookingId = route.query.booking_id

const showtimeId = route.params.showtimeId

const stripe = ref(null)
const elements = ref(null)
const paymentElement = ref(null)
const clientSecret = ref(null)

const loading = ref(false)
const errorMessage = ref('')

const booking = ref({
  movie: null,
  cinema: null,
  date: null,
  time: null,
  hall: null,
  seats: null,
  total: 0
})

onMounted(async () => {
  const bookingResponse = await getBooking(bookingId)
  const data = bookingResponse.data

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

  stripe.value = await loadStripe(import.meta.env.VITE_STRIPE_PUBLIC_KEY)

  // Create PaymentIntent immediately
  const response = await createPaymentIntent(bookingId)

  clientSecret.value = response.data.client_secret

  // Initialize elements WITH clientSecret
  elements.value = stripe.value.elements({
    clientSecret: clientSecret.value
  })

  // Create Payment Element (not card)
  paymentElement.value = elements.value.create('payment')

  paymentElement.value.mount('#card-element')
})

async function handlePayment() {
  loading.value = true
  errorMessage.value = ''

  const { error } = await stripe.value.confirmPayment({
    elements: elements.value,
    confirmParams: {
      return_url: `http://localhost:5173/payment-success?booking_id=${bookingId}`
    }
  })

  if (error) {
    errorMessage.value = error.message
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.payment-page {
  background: #000;
  color: #fff;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.payment-card {
  width: 400px;
  background: #111;
  padding: 32px;
  border-radius: 8px;
}

.payment-details {
  background: #1a1a1a;
  padding: 16px;
  border-radius: 6px;
  margin-bottom: 20px;
}

.payment-details h2 {
  font-size: 16px;
  margin-bottom: 12px;
  color: #ffef00;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 14px;
}

.detail-row.total {
  border-top: 1px solid #333;
  padding-top: 10px;
  font-weight: 600;
  font-size: 15px;
}

.card-element {
  margin: 20px 0;
  padding: 12px;
  background: #fff;
  border-radius: 6px;
}

.pay-btn {
  width: 100%;
  padding: 12px;
  background: #ffef00;
  border: none;
  color: #000;
  font-weight: 600;
  cursor: pointer;
}

.error {
  margin-top: 10px;
  color: red;
}

.success {
  margin-top: 10px;
  color: #00ff88;
}
</style>