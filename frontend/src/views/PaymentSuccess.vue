<template>
  <div class="success-page">
    <div class="success-card">
      
      <div class="icon">✅</div>

      <h1>{{ t('header.paymentSuccessful') }}</h1>
      <p class="subtitle">
        {{ t('payment.paymentSuccessfulText') }}
      </p>

      <div class="payment-info">
        <!-- <div class="info-row">
          <span>Payment Intent</span>
          <span class="value">{{ paymentIntent }}</span>
        </div> -->

        <div class="info-row">
          <span>{{ t('payment.status') }}</span>
          <span class="value success-text">{{ status }}</span>
        </div>
      </div>

      <button class="tickets-btn" @click="goToTickets">
        {{ t('button.continueToMyTickets') }}
      </button>

    </div>
  </div>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router'
import { computed, onMounted } from 'vue'
import { confirmPayment } from '@/api/payment'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()
const router = useRouter()

// Stripe adds these to URL after redirect
const status = computed(() => route.query.redirect_status || 'succeeded')

function goToTickets() {
  router.push('/ticket')
}

const bookingId = route.query.booking_id

const paymentIntent = route.query.payment_intent

onMounted(async () => {
  try {
    if (!bookingId) return

    await confirmPayment(bookingId)
  } catch (err) {
    console.error('Confirm payment failed:', err.response?.data || err.message)
  }
})
</script>

<style scoped lang="scss">
.success-page {
  background: #000;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
}

.success-card {
  background: #111;
  width: 420px;
  padding: 40px;
  border-radius: 10px;
  text-align: center;
}

.icon {
  font-size: 50px;
  margin-bottom: 15px;
}

h1 {
  margin-bottom: 10px;
}

.subtitle {
  color: #aaa;
  margin-bottom: 25px;
}

.payment-info {
  background: #1a1a1a;
  padding: 15px;
  border-radius: 6px;
  margin-bottom: 30px;
  text-align: left;
}

.info-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-size: 14px;
}

.value {
  font-weight: 500;
}

.success-text {
  color: #00ff88;
  font-weight: 600;
}

.tickets-btn {
  width: 100%;
  padding: 14px;
  background: #ffef00;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  color: #000;
  font-size: 15px;
}
</style>