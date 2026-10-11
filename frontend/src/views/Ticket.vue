# Tickets.vue

```vue
<template>
  <div class="tickets-page">

    <!-- Header -->
    <div class="page-header">
      <h1>{{ t('ticket.myTickets') }}</h1>

      <div class="tabs">
        <button
          :class="['tab-btn', { active: activeTab === 'active' }]"
          @click="activeTab = 'active'"
        >
          {{ t('ticket.active') }}
        </button>

        <button
          :class="['tab-btn', { active: activeTab === 'history' }]"
          @click="activeTab = 'history'"
        >
          {{ t('ticket.history') }}
        </button>
      </div>
    </div>

    <!-- Booking List -->
    <div class="booking-list">

      <div
        v-for="booking in filteredBookings"
        :key="booking.id"
        class="booking-card"
        @click="openBooking(booking)"
      >
        <img
          :src="booking.movie.poster_url"
          class="movie-poster"
          alt="movie poster"
        >

        <div class="booking-info">
          <h2>{{ booking.movie.title }}</h2>

          <div class="booking-meta">
            <span>{{ booking.date }}</span>
            <span class="dot">•</span>
            <span>{{ booking.time }}</span>
          </div>

          <div class="booking-meta secondary">
            <span>{{ booking.cinema }}</span>
            <span class="dot">•</span>
            <span>{{ booking.hall }}</span>
          </div>

          <div class="seat-count">
            {{ booking.tickets.length }} {{ t('ticket.ticket') }}
          </div>
        </div>
      </div>

      <div
        v-if="filteredBookings.length === 0"
        class="empty-state"
      >
        {{ t('ticket.noTicketsFound') }}
      </div>
    </div>

    <!-- Ticket Modal -->
    <div
      v-if="selectedBooking"
      class="modal-overlay"
      @click.self="closeModal"
    >
      <div class="modal-content">

        <div class="modal-header">
          <h2>{{ selectedBooking.movie.title }}</h2>

          <button
            class="close-btn"
            @click="closeModal"
          >
            ✕
          </button>
        </div>

        <div class="ticket-list">

          <div
            v-for="ticket in selectedBooking.tickets"
            :key="ticket.id"
            class="ticket-card"
          >

            <!-- Top -->
            <div class="ticket-top">
              <h3>{{ selectedBooking.movie.title }}</h3>

              <div class="qr-wrapper">
                <img
                  :src="ticket.qr_code"
                  alt="QR Code"
                  class="qr-image"
                >
              </div>
            </div>

            <!-- Divider -->
            <div class="ticket-divider"></div>

            <!-- Bottom -->
            <div class="ticket-bottom">

              <div class="ticket-row">
                <span>{{ t('header.cinema') }}</span>
                <span>{{ selectedBooking.cinema }}</span>
              </div>

              <div class="ticket-row">
                <span>{{ t('header.date') }}</span>
                <span>{{ selectedBooking.date }}</span>
              </div>

              <div class="ticket-row">
                <span>{{ t('header.time') }}</span>
                <span>{{ selectedBooking.time }}</span>
              </div>

              <div class="ticket-row">
                <span>{{ t('header.hall') }}</span>
                <span>{{ selectedBooking.hall }}</span>
              </div>

              <div class="ticket-row highlight">
                <span>{{ t('header.seat') }}</span>
                <span>
                  {{ ticket.seat.row }}{{ ticket.seat.seat_number }}
                </span>
              </div>

              <div class="ticket-row status">
                <span>{{ t('payment.status') }}</span>
                <span :class="ticket.status">
                  {{ ticket.status }}
                </span>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { getMyTickets } from '@/api/ticket'
import QRCode from 'qrcode'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const activeTab = ref('active')

const bookings = ref([])

const selectedBooking = ref(null)

const filteredBookings = computed(() => {
  return bookings.value.filter(booking => {

    const hasActive = booking.tickets.some(
      ticket => ticket.status === 'valid'
    )

    const hasHistory = booking.tickets.some(
      ticket => ticket.status === 'used'
    )

    if (activeTab.value === 'active') {
      return hasActive
    }

    return hasHistory
  })
})

function openBooking(booking) {
  selectedBooking.value = booking
}

function closeModal() {
  selectedBooking.value = null
}

onMounted(async () => {
  try {
    const response = await getMyTickets()

    const bookingData = response.data

    // generate QR image for every ticket
    for (const booking of bookingData) {

      for (const ticket of booking.tickets) {

        ticket.qr_code = await QRCode.toDataURL(
          ticket.qr_code_data
        )
      }
    }

    bookings.value = bookingData

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
})
</script>

<style scoped lang="scss">
.tickets-page {
  min-height: 100vh;
  background: #000;
  color: #fff;
  padding: 2.5rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.875rem;

  h1 {
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 700;
  }
}

.tabs {
  display: flex;
  gap: 0.75rem;
}

.tab-btn {
  background: transparent;
  border: 1px solid #444;
  color: #fff;
  padding: 0.625rem 1.125rem;
  border-radius: 0.375rem;
  cursor: pointer;
  transition: 0.3s;
  font-size: 1rem;

  &.active {
    background: #ffef00;
    color: #000;
    border-color: #ffef00;
    font-weight: 600;
  }
}

.booking-list {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.booking-card {
  display: flex;
  background: #111;
  border-radius: 0.625rem;
  overflow: hidden;
  cursor: pointer;
  transition: 0.3s;

  &:hover {
    transform: translateY(-2px);
    background: #181818;
  }
}

.movie-poster {
  width: 8.75rem;
  height: 12.5rem;
  object-fit: cover;
}

.booking-info {
  padding: 1.25rem;
  flex: 1;

  h2 {
    margin-bottom: 0.625rem;
    font-size: clamp(1.25rem, 2.5vw, 1.5rem);
    font-weight: 600;
  }
}

.booking-meta {
  display: flex;
  gap: 0.5rem;
  color: #ccc;
  margin-bottom: 0.5rem;
  font-size: 1rem;
}

.secondary {
  color: #888;
}

.dot {
  opacity: 0.5;
}

.seat-count {
  margin-top: 0.9375rem;
  color: #ffef00;
  font-weight: 600;
  font-size: 1rem;
}

.empty-state {
  text-align: center;
  padding: 5rem 0;
  color: #888;
  font-size: 1rem;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.8);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  width: 90%;
  max-width: 68.75rem;
  max-height: 90vh;
  overflow-y: auto;
  background: #111;
  border-radius: 0.75rem;
  padding: 1.875rem;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5625rem;

  h2 {
    font-size: clamp(1.4rem, 2.8vw, 1.8rem);
    font-weight: 700;
  }
}

.close-btn {
  background: transparent;
  border: none;
  color: #fff;
  font-size: 1.5rem;
  cursor: pointer;
}

.ticket-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(20rem, 1fr));
  gap: 1.25rem;
}

.ticket-card {
  background: #1a1a1a;
  border-radius: 0.875rem;
  overflow: hidden;
}

.ticket-top {
  padding: 1.25rem;
  text-align: center;

  h3 {
    margin-bottom: 1.125rem;
    font-size: clamp(1.125rem, 2vw, 1.375rem);
    font-weight: 600;
  }
}

.qr-wrapper {
  background: #fff;
  padding: 1rem;
  border-radius: 0.625rem;
  display: inline-block;
}

.qr-image {
  width: 12.5rem;
  height: 12.5rem;
}

.ticket-divider {
  height: 1px;
  background: repeating-linear-gradient(
    to right,
    #444,
    #444 10px,
    transparent 10px,
    transparent 20px
  );
}

.ticket-bottom {
  padding: 1.25rem;
}

.ticket-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.75rem;
  font-size: 1rem;
}

.highlight {
  color: #ffef00;
  font-weight: 600;
}

.status .valid {
  color: #00ff88;
  font-weight: 600;
}

.status .used {
  color: #888;
  font-weight: 600;
}
</style>