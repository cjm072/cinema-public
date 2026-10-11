<template>
  <div class="auth-page">

    <div class="auth-card">

      <!-- Tabs -->
      <div class="auth-tabs">
        <button
          :class="{ active: mode === 'login' }"
          @click="mode = 'login'"
        >
          Login
        </button>

        <button
          :class="{ active: mode === 'register' }"
          @click="mode = 'register'"
        >
          Register
        </button>
      </div>

      <h1>
        {{ mode === 'login' ? 'Login' : 'Create Account' }}
      </h1>

      <!-- Register Only -->
      <div
        v-if="mode === 'register'"
        class="form-group"
      >
        <label>Name</label>

        <input
          v-model="form.name"
          type="text"
          placeholder="Enter your name"
        />
      </div>

      <!-- Email -->
      <div class="form-group">
        <label>Email</label>

        <input
          v-model="form.email"
          type="email"
          placeholder="Enter your email"
        />
      </div>

      <!-- Password -->
      <div class="form-group">
        <label>Password</label>

        <input
          v-model="form.password"
          type="password"
          placeholder="Enter your password"
        />
      </div>

      <!-- Submit -->
      <button
        class="submit-btn"
        :disabled="loading"
        @click="submit"
      >
        {{
          loading
            ? 'Please wait...'
            : mode === 'login'
              ? 'Login'
              : 'Register'
        }}
      </button>

      <!-- Error -->
      <p
        v-if="errorMessage"
        class="error"
      >
        {{ errorMessage }}
      </p>

    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'
import { login, register } from '@/api/login'

const router = useRouter()

const mode = ref('login')

const loading = ref(false)

const errorMessage = ref('')

const form = ref({
  name: '',
  email: '',
  password: '',
})

async function submit() {
  loading.value = true
  errorMessage.value = ''

  try {

    // LOGIN
    if (mode.value === 'login') {

      const response = await login(
        {
          email: form.value.email,
          password: form.value.password,
        }
      )

      // Save token
      localStorage.setItem('token', response.data.token)

      // Save user
      localStorage.setItem(
        'user',
        JSON.stringify(response.data.user)
      )

      // Redirect
      if (
        response.data.user.role === 'admin' ||
        response.data.user.role === 'staff'
      ) {
        router.push('/admin/select-cinema')
      } else {
        router.push('/home')
      }

    }

    // REGISTER
    else {

      await register(
        {
          name: form.value.name,
          email: form.value.email,
          password: form.value.password,
          role: 'customer',
        }
      )

      // Auto switch to login
      mode.value = 'login'

      alert('Registration successful. Please login.')

    }

  } catch (error) {

    errorMessage.value =
      error.response?.data?.message ||
      'Something went wrong'

  }

  loading.value = false
}
</script>

<style scoped lang="scss">
.auth-page {
  min-height: 100vh;
  background: #000;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
}

.auth-card {
  width: 400px;
  background: #111;
  padding: 32px;
  border-radius: 8px;
}

.auth-tabs {
  display: flex;
  margin-bottom: 24px;

  button {
    flex: 1;
    padding: 12px;
    background: transparent;
    border: none;
    color: #fff;
    cursor: pointer;
    border-bottom: 2px solid transparent;

    &.active {
      border-color: #ffef00;
      color: #ffef00;
      font-weight: 600;
    }
  }
}

h1 {
  margin-bottom: 24px;
}

.form-group {
  margin-bottom: 18px;

  label {
    display: block;
    margin-bottom: 8px;
  }

  input {
    width: 100%;
    padding: 12px;
    border: 1px solid #444;
    background: #222;
    color: #fff;
    border-radius: 6px;
    outline: none;

    &:focus {
      border-color: #ffef00;
    }
  }
}

.submit-btn {
  width: 100%;
  margin-top: 10px;
  padding: 12px;
  border: none;
  background: #ffef00;
  color: #000;
  font-weight: 600;
  cursor: pointer;
  border-radius: 6px;
}

.error {
  margin-top: 16px;
  color: red;
}
</style>