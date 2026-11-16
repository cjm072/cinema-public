<template>
  <div class="success-card">

      <!-- Checking payment -->
      <div v-if="status === 'checking' || status === 'pending'">
          <h1>Verifying Payment</h1>
          <p>Please wait while we verify your payment.</p>
      </div>

      <!-- Payment successful -->
      <div v-else-if="status === 'completed'">
          <div class="icon">✅</div>

          <h1>{{ t('header.paymentSuccessful') }}</h1>

          <p class="subtitle">
              {{ t('payment.paymentSuccessfulText') }}
          </p>

          <button class="tickets-btn" @click="goToTickets">
              {{ t('button.continueToMyTickets') }}
          </button>
      </div>

      <!-- Payment failed -->
      <div v-else-if="status === 'failed'">
          <div class="icon">❌</div>

          <h1>Payment Failed</h1>

          <p class="subtitle">
              Your payment was unsuccessful. Please try again.
          </p>
      </div>

      <!-- Error -->
      <div v-else>
          <h1>Unable to Check Payment</h1>
          <p>{{ errorMessage }}</p>
      </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getPaymentStatus } from '@/api/payment'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const route = useRoute()
const router = useRouter()

const bookingId = route.query.booking_id

const status = ref('checking')
const bookingStatus = ref('pending')
const errorMessage = ref('')

let pollingInterval = null

async function checkPaymentStatus() {
    try {
        const response = await getPaymentStatus(bookingId)

        status.value = response.data.status
        bookingStatus.value = response.data.booking_status

        // Stop polling when payment reaches a final state
        if (
            status.value === 'completed' ||
            status.value === 'failed'
        ) {
            clearInterval(pollingInterval)
            pollingInterval = null
        }

    } catch (error) {
        console.error(
            'Failed to retrieve payment status:',
            error.response?.data || error.message
        )

        errorMessage.value = 'Unable to retrieve payment status.'
    }
}

onMounted(async () => {
    if (!bookingId) {
        status.value = 'error'
        errorMessage.value = 'Booking ID is missing.'
        return
    }

    // Check immediately
    await checkPaymentStatus()

    // Continue checking while payment is pending
    if (status.value === 'pending') {
        pollingInterval = setInterval(checkPaymentStatus, 2000)
    }
})

onBeforeUnmount(() => {
    if (pollingInterval) {
        clearInterval(pollingInterval)
    }
})

function goToTickets() {
    router.push('/ticket')
}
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