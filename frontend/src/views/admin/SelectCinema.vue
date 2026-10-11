<template>
  <div class="select-page">

    <div class="select-card">

      <h1>Select Cinema</h1>

      <div class="cinema-list">

        <div
          v-for="cinema in cinemas"
          :key="cinema.id"
          class="cinema-card"
          @click="selectCinema(cinema)"
        >
          {{ cinema.name }}
        </div>

      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAdminStore } from '@/stores/admin'
import { getCinemas, getCinema, createCinema, updateCinema, deleteCinema } from '@/api/admin/cinema'

const router = useRouter()

const adminStore = useAdminStore()

const cinemas = ref([])

function selectCinema(cinema) {

  adminStore.setCinema(cinema)

  router.push('/admin/dashboard')
}

const fetchCinema = async () => {
  try {
    const response = await getCinemas()

    cinemas.value = response.data

  } catch (error) {
    console.error(error.response?.data || error.message)
  }
}

onMounted(() => {
  fetchCinema()
})
</script>

<style scoped lang="scss">
.select-page {
  min-height: 100vh;
  background: #000;
  color: #fff;

  display: flex;
  justify-content: center;
  align-items: center;
}

.select-card {
  width: 600px;
  background: #111;
  padding: 40px;
  border-radius: 16px;
}

h1 {
  margin-bottom: 30px;
}

.cinema-list {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.cinema-card {
  background: #1a1a1a;
  padding: 20px;
  border-radius: 10px;
  cursor: pointer;
  transition: 0.3s;
}

.cinema-card:hover {
  background: #ffef00;
  color: #000;
}
</style>