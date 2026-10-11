<template>
  <div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

      <div class="logo">
        {{ isAdmin ? "Cinema Admin" : "Cinema Staff" }}
      </div>

      <nav class="nav-links">

        <RouterLink to="/admin/dashboard">
          Dashboard
        </RouterLink>

        <template v-if="isAdmin">
          <RouterLink to="/admin/movies">
            Movies
          </RouterLink>

          <RouterLink to="/admin/halls">
            Halls
          </RouterLink>

          <RouterLink to="/admin/showtimes">
            Showtimes
          </RouterLink>
        </template>

        <RouterLink to="/admin/tickets">
          Scan Ticket
        </RouterLink>

      </nav>

    </aside>

    <!-- MAIN -->
    <div class="main-content">

      <!-- TOPBAR -->
      <header class="topbar">

        <div class="cinema-name">
          {{ adminStore.selectedCinema?.name }}
        </div>

        <div class="topbar-right">

          <button
            class="switch-btn"
            @click="switchCinema"
          >
            Switch Cinema
          </button>

          <button class="logout-btn" @click="handleLogout">
            Logout
          </button>

        </div>

      </header>

      <!-- PAGE -->
      <main class="page-content">
        <RouterView />
      </main>

    </div>

  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAdminStore } from '@/stores/admin'
import { logout } from '@/api/login.js'

const router = useRouter()

const adminStore = useAdminStore()

const user = JSON.parse(localStorage.getItem('user') || '{}')

const isAdmin = computed(() => user.role === 'admin')

function switchCinema() {
  router.push('/admin/select-cinema')
}

async function handleLogout() {
  try {

    await logout()

  } catch (error) {
    console.error('Logout failed:', error)
  }

  localStorage.removeItem('token')
  localStorage.removeItem('user')

  router.push('/login')
}

</script>

<style scoped lang="scss">
.admin-layout {
  display: flex;
  min-height: 100vh;
  background: #000;
  color: #fff;
}

.sidebar {
  width: 250px;
  background: #111;
  padding: 30px 20px;

  display: flex;
  flex-direction: column;
}

.logo {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 40px;
  color: #ffef00;
}

.nav-links {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.nav-links a {
  color: #ccc;
  text-decoration: none;
  padding: 14px;
  border-radius: 8px;
  transition: 0.3s;
}

.nav-links a:hover,
.router-link-active {
  background: #ffef00;
  color: #000 !important;
}

.main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.topbar {
  height: 80px;
  background: #111;
  border-bottom: 1px solid #222;

  display: flex;
  justify-content: space-between;
  align-items: center;

  padding: 0 30px;
}

.cinema-name {
  font-size: 20px;
  font-weight: 600;
}

.topbar-right {
  display: flex;
  gap: 14px;
}

.switch-btn,
.logout-btn {
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
}

.switch-btn {
  background: #ffef00;
  color: #000;
}

.logout-btn {
  background: #222;
  color: #fff;
}

.page-content {
  padding: 30px;
}

/* =========================
   TABLET
========================= */
@media (max-width: 1024px) {

  .sidebar {
    width: 200px;
    padding: 20px 15px;
  }

  .logo {
    font-size: 20px;
  }

  .topbar {
    padding: 0 20px;
  }

  .page-content {
    padding: 20px;
  }

}


/* =========================
   MOBILE
========================= */
@media (max-width: 768px) {

  .admin-layout {
    flex-direction: column;
  }

  /* Sidebar becomes top navigation */
  .sidebar {
    width: 100%;
    padding: 15px;
  }

  .logo {
    margin-bottom: 15px;
    text-align: center;
  }

  .nav-links {
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
  }

  .nav-links a {
    padding: 10px 14px;
    font-size: 14px;
  }

  /* Topbar */
  .topbar {
    height: auto;
    padding: 15px;
    flex-direction: column;
    gap: 15px;
    align-items: stretch;
  }

  .cinema-name {
    text-align: center;
  }

  .topbar-right {
    width: 100%;
  }

  .topbar-right button {
    flex: 1;
  }

  .page-content {
    padding: 15px;
  }

}
</style>