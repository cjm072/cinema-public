<template>
  <section class="top10">
    <h2 class="section-title">{{ t('header.top10movies') }}</h2>

    <div class="top10-grid">
      <div
        v-for="(movie, index) in top10Movies"
        :key="movie.id"
        class="top10-item"
      >
        <span class="movie-title">
          <strong class="rank">{{ index + 1 }}.</strong>
          {{ movie.title }}
        </span>
        <button class="buy-btn" @click="buyTicket(movie.id)">
          {{ t('button.buyNow') }}
        </button>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { getTop10Movies } from '@/api/movie'
import { useRouter } from 'vue-router'

const { t } = useI18n()

const router = useRouter()

const top10Movies = ref([])

const buyTicket = (movieId) => {
  router.push(`/showtimes/${movieId}`)
}

onMounted(async () => {
  try {
    const response = await getTop10Movies()
    top10Movies.value = response.data
  } catch (error) {
    console.error('Error fetching top 10 movies:', error)
  }
})
</script>

<style scoped>
.top10 {
  margin: 48px auto 0;
  max-width: 1200px;
  padding: 0 24px;
}


.section-title {
  margin-bottom: 16px;
  font-size: 1.5rem;
  font-weight: 600;
  color: #fff;
}

/* 2 columns × 5 rows */
.top10-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
}

@media (max-width: 768px) {
  .top10-grid {
    grid-template-columns: 1fr;
  }
}

.top10-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 16px;
  border-bottom: 1px solid #808080;
  background: #000000;
}

.movie-title {
  font-weight: 500;
  color: #fff;
}

.buy-btn {
  padding: 6px 14px;
  background-color: #FFEF00;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  color: #000000;
  font-weight: 500;
}

.buy-btn:hover {
  background-color: #BA8E23;
}

.rank {
  margin-right: 8px;
  color: #FFA500;
  font-weight: 700;
}

</style>
