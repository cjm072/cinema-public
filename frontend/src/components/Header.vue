<template>
  <header
    :class="{
      hidden: hiddenByScroll,
      fixedHidden: hiddenByRoute
    }"
  >
    <div class="header-grid">

      <!-- Left: logo + brand -->
      <div class="header-left">

        <button
          v-if="showBackButton"
          class="back-btn"
          @click="goBack"
        >
          ←
        </button>

        <div
          class="logo-wrapper"
          @click="goToHomepage"
        >
          <img
            src="@/assets/images/cinema_logo.png"
            alt="Logo"
            class="logo"
          >

          <span class="brand">GOC</span>
        </div>

      </div>

      <!-- Right -->
      <div class="header-right">

        <!-- Right Actions -->
        <div class="right-actions">

          <!-- Language Switch -->
          <div class="lang-switch">
            <button @click="changeLanguage('en')">EN</button>
            <button @click="changeLanguage('bm')">BM</button>
            <button @click="changeLanguage('cn')">中</button>
          </div>

          <!-- Profile -->
          <div class="profile-menu">
            <button class="profile-btn" @click="goToProfile">
              👤
            </button>

            <div class="dropdown-menu">
              <button @click="goToProfile">
                Profile
              </button>

              <button @click="goToTickets">
                My Tickets
              </button>

              <button @click="handleLogout">
                Logout
              </button>
            </div>
          </div>

        </div>

      </div>

    </div>
  </header>
</template>

<script setup>
import { useRouter, useRoute } from 'vue-router'
import { logout } from '@/api/login'
import { useI18n } from 'vue-i18n'
import { computed } from 'vue'

const { locale } = useI18n()

function changeLanguage(lang) {
  locale.value = lang
  localStorage.setItem('language', lang)
}

defineProps({
  hiddenByScroll: Boolean,
  hiddenByRoute: Boolean
})

const router = useRouter()

const route = useRoute()

const showBackButton = computed(() => route.path !== '/home')

const goBack = () => {
  router.back()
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

const goToHomepage = () => {
  router.push('/home')
}

const goToProfile = () => {
  router.push('/profile')
}

const goToTickets = () => {
  router.push('/ticket')
}
</script>

<style>
header {
  position: sticky;
  top: 0;
  left: 0;
  right: 0;
  height: 64px;
  background: white;
  border-bottom: 1px solid #eee;
  transition: transform 0.3s ease;
  z-index: 1000;
}

header.hidden {
  transform: translateY(-100%);
}

header.fixedHidden {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;

  transform: translateY(-100%);
  transition: transform 0.3s ease;
  z-index: 2000;
}

/* GRID */
.header-grid {
  display: grid;
  grid-template-columns: auto 1fr;
  align-items: center;
  height: 100%;
  padding: 0 24px;
}

/* LEFT */
.header-left {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-wrapper {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
}

.back-btn {
  width: 36px;
  height: 36px;

  border: none;
  border-radius: 50%;

  background: #f5f5f5;

  font-size: 1.2rem;

  cursor: pointer;

  display: flex;
  justify-content: center;
  align-items: center;

  transition: background 0.2s;
}

.back-btn:hover {
  background: #e5e5e5;
}

.logo {
  height: 36px;
}

.brand {
  font-size: 1.2rem;
  font-weight: 600;
}

/* RIGHT */
.header-right {
  display: flex;
  align-items: center;
  justify-content: flex-end;
}

/* RIGHT ACTIONS */
.right-actions {
  display: flex;
  align-items: center;
  gap: 16px;
}

/* LANG SWITCH */
.lang-switch {
  display: flex;
  gap: 8px;
}

.lang-switch button {
  background: none;
  border: 1px solid #ddd;
  padding: 4px 10px;
  border-radius: 4px;
  cursor: pointer;
}

.lang-switch button:hover {
  background: #f5f5f5;
}

/* PROFILE */

.profile-menu {
  position: relative;
}

.profile-btn {
  width: 40px;
  height: 40px;
  border: none;
  border-radius: 50%;
  background: #ffef00;
  cursor: pointer;
  font-size: 1.2rem;

  display: flex;
  justify-content: center;
  align-items: center;
}

.profile-btn:hover {
  opacity: 0.9;
}

/* Dropdown */

.dropdown-menu {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;

  min-width: 180px;

  background: #fff;
  border: 1px solid #ddd;
  border-radius: 8px;

  display: flex;
  flex-direction: column;

  opacity: 0;
  visibility: hidden;
  transform: translateY(8px);

  transition: 0.2s;

  z-index: 9999;
}

.profile-menu:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.dropdown-menu button {
  background: none;
  border: none;

  padding: 12px 16px;

  text-align: left;
  cursor: pointer;

  font-size: 0.95rem;
}

.dropdown-menu button:hover {
  background: #f5f5f5;
}

/* LOGOUT */
.logout-btn {
  background: #ffef00;
  border: none;
  padding: 6px 14px;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
}

.logout-btn:hover {
  opacity: 0.9;
}

@media (max-width: 767px) {

  .header-grid {
    padding: 0 1rem;
  }

  .header-right {
    justify-content: flex-end;
  }

  .right-actions {
    gap: 0.5rem;
  }

  .lang-switch button {
    padding: 2px 6px;
    font-size: 0.75rem;
  }

  .logout-btn {
    padding: 4px 10px;
    font-size: 0.85rem;
  }

  .brand {
    font-size: 1rem;
  }
}

@media (min-width: 768px) and (max-width: 1023px) {

  .header-grid {
    padding: 0 1.5rem;
  }

  .right-actions {
    gap: 12px;
  }

  .lang-switch button {
    padding: 3px 8px;
  }

  .logout-btn {
    padding: 5px 12px;
  }
}
</style>