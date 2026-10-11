<template>
  <div class="profile-page">

    <div class="profile-card">

      <h1>My Profile</h1>

      <div class="info-row">
        <label>Name</label>
        <span>{{ user.name }}</span>
      </div>

      <div class="info-row">
        <label>Email</label>
        <span>{{ user.email }}</span>
      </div>

      <div class="info-row">
        <label>Role</label>
        <span>{{ user.role }}</span>
      </div>

      <button
        class="password-btn"
        @click="showModal = true"
      >
        Change Password
      </button>

    </div>

    <!-- Modal -->
    <div
      v-if="showModal"
      class="modal-overlay"
      @click.self="closeModal"
    >
      <div class="modal">

        <h2>Change Password</h2>

        <!-- Step 1 -->
        <template v-if="step === 1">

          <input
            v-model="currentPassword"
            type="password"
            placeholder="Current Password"
          >

          <button @click="verifyCurrentPassword">
            Continue
          </button>

        </template>

        <!-- Step 2 -->
        <template v-else>

          <input
            v-model="newPassword"
            type="password"
            placeholder="New Password"
          >

          <input
            v-model="confirmPassword"
            type="password"
            placeholder="Confirm Password"
          >

          <button @click="changePassword">
            Change Password
          </button>

        </template>

        <p class="message">
          {{ message }}
        </p>

      </div>
    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import { verifyPassword, updatePassword } from '@/api/profile'

const user = JSON.parse(localStorage.getItem('user'))

const showModal = ref(false)

const step = ref(1)

const currentPassword = ref('')

const newPassword = ref('')

const confirmPassword = ref('')

const message = ref('')

function closeModal() {
  showModal.value = false

  step.value = 1

  currentPassword.value = ''
  newPassword.value = ''
  confirmPassword.value = ''

  message.value = ''
}

async function verifyCurrentPassword() {

  try {

    await verifyPassword(currentPassword.value)

    step.value = 2

    message.value = ''

  } catch (err) {

    message.value =
      err.response?.data?.message ??
      'Current password is incorrect.'

  }

}

async function changePassword() {

  if (newPassword.value !== confirmPassword.value) {

    message.value = 'Passwords do not match.'

    return

  }

  try {

    await updatePassword(newPassword.value, confirmPassword.value)

    message.value = 'Password changed successfully.'

    setTimeout(closeModal, 1500)

  } catch (err) {

    message.value =
      err.response?.data?.message ??
      'Unable to change password.'

  }

}
</script>

<style scoped lang="scss">
.profile-page {
  min-height: 100vh;
  background: #000;
  color: #fff;

  display: flex;
  justify-content: center;
  align-items: flex-start;

  padding: 3rem 1rem;
}

.profile-card {
  width: 100%;
  max-width: 500px;

  background: #111;

  border-radius: 12px;

  padding: 2rem;
}

h1 {
  margin-bottom: 2rem;
}

.info-row {
  display: flex;
  justify-content: space-between;

  margin-bottom: 1.2rem;

  padding-bottom: .8rem;

  border-bottom: 1px solid #333;
}

label {
  color: #999;
}

.password-btn {
  margin-top: 2rem;

  width: 100%;

  padding: .9rem;

  border: none;

  border-radius: 8px;

  background: #ffef00;

  color: #000;

  font-weight: 600;

  cursor: pointer;
}

.modal-overlay {
  position: fixed;
  inset: 0;

  background: rgba(0,0,0,.7);

  display: flex;
  justify-content: center;
  align-items: center;
}

.modal {
  width: 90%;
  max-width: 400px;

  background: #1b1b1b;

  padding: 2rem;

  border-radius: 12px;
}

.modal input {
  width: 100%;

  padding: .8rem;

  margin-bottom: 1rem;

  border: 1px solid #444;

  border-radius: 6px;

  background: #111;

  color: white;

  box-sizing: border-box;
}

.modal button {
  width: 100%;

  padding: .9rem;

  border: none;

  border-radius: 6px;

  background: #ffef00;

  color: #000;

  font-weight: 600;

  cursor: pointer;
}

.message {
  margin-top: 1rem;

  color: #ffef00;

  text-align: center;
}
</style>