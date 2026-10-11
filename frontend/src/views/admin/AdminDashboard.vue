<template>
  <div>

    <h1 class="page-title">
      Dashboard
    </h1>

    <div class="stats-grid">

      <div class="stat-card">
        <h2>{{ moviesCount }}</h2>
        <p>Movies</p>
      </div>

      <div class="stat-card">
        <h2>{{ hallsCount }}</h2>
        <p>Halls</p>
      </div>

      <div class="stat-card">
        <h2>{{ showtimesCount }}</h2>
        <p>Showtimes Today</p>
      </div>

      <div class="stat-card">
        <h2>{{ ticketsSoldCount }}</h2>
        <p>Tickets Sold</p>
      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAdminStore } from '@/stores/admin'
import { getDashboardStats } from '@/api/admin/cinema'

const adminStore = useAdminStore()

const cinema = adminStore.selectedCinema

const moviesCount = ref(0)

const hallsCount = ref(0)

const showtimesCount = ref(0)

const ticketsSoldCount = ref(0)

onMounted(async () => {
  // Fetch the statistics from the API
  try {
    const response = await getDashboardStats(cinema.id)
    const data = response.data

    moviesCount.value = data.movies
    hallsCount.value = data.halls
    showtimesCount.value = data.showtimes_today
    ticketsSoldCount.value = data.tickets_sold_today
  } catch (error) {
    console.error('Error fetching dashboard statistics:', error)
  }
})
</script>

<style scoped lang="scss">
.page-title {
  margin-bottom: 30px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.stat-card {
  background: #111;
  padding: 30px;
  border-radius: 14px;
}

.stat-card h2 {
  font-size: 36px;
  color: #ffef00;
  margin-bottom: 10px;
}

.stat-card p {
  color: #aaa;
}

/* =========================
   TABLET
========================= */
@media (max-width: 1024px) {

  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }

}


/* =========================
   MOBILE
========================= */
@media (max-width: 768px) {

  .page-title {
    margin-bottom: 20px;
    font-size: 30px;
  }

  .stats-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .stat-card {
    padding: 22px;
  }

  .stat-card h2 {
    font-size: 30px;
  }

}
</style>