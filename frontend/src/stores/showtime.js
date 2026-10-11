import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useShowtimeStore = defineStore('showtime', () => {

  // =========================
  // STATE
  // =========================

  const showtimePrice = ref(0)

  // =========================
  // GETTERS
  // =========================


  // =========================
  // ACTIONS
  // =========================

  function setShowtimePrice(price) {
    showtimePrice.value = Number(price)
  }

  function clearShowtimePrice() {
    showtimePrice.value = 0
  }

  return {
    showtimePrice,

    setShowtimePrice,
    clearShowtimePrice
  }
})