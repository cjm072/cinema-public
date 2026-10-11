import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAdminStore = defineStore('admin', () => {

  const selectedCinema = ref(
    JSON.parse(localStorage.getItem('selectedCinema')) || null
  )

  function setCinema(cinema) {
    selectedCinema.value = cinema

    localStorage.setItem(
      'selectedCinema',
      JSON.stringify(cinema)
    )
  }

  function clearCinema() {
    selectedCinema.value = null

    localStorage.removeItem('selectedCinema')
  }

  return {
    selectedCinema,
    setCinema,
    clearCinema
  }
})