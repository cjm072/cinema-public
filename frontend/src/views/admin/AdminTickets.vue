<template>
  <div class="scan-page">
    <h1>Scan Ticket</h1>

    <div id="reader"></div>

    <p class="message">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Html5Qrcode } from 'html5-qrcode'
import { scanTicket } from '@/api/admin/ticket'

const message = ref('Waiting for QR code...')
const scanning = ref(false)

let scanner = null

async function onScanSuccess(decodedText) {

  if (scanning.value) return

  scanning.value = true
  scanner.pause()

  try {
    message.value = 'Checking ticket...'

    const response = await scanTicket(decodedText)

    message.value = response.data.message

  } catch (err) {

    message.value =
      err.response?.data?.message ?? 'Unable to verify ticket.'

  }

  setTimeout(() => {

    scanner.resume()

    scanning.value = false

    message.value = 'Waiting for QR code...'

  }, 2000)
}

onMounted(async () => {

  scanner = new Html5Qrcode('reader')

  try {

    await scanner.start(
      {
        facingMode: 'environment'
      },
      {
        fps: 10,
        qrbox: 250
      },
      onScanSuccess
    )

  } catch (err) {

    console.error(err)

    message.value = 'Unable to access camera.'

  }

})

onUnmounted(async () => {

  if (scanner) {

    try {

      await scanner.stop()

    } catch (err) {

      console.error(err)

    }

    scanner.clear()

  }

})
</script>

<style scoped lang="scss">
.scan-page {
  min-height: 100vh;
  background: #000;
  color: #fff;

  display: flex;
  flex-direction: column;
  align-items: center;

  padding: 2rem;
}

h1 {
  margin-bottom: 2rem;
  font-size: clamp(1.5rem, 3vw, 2rem);
}

#reader {
  width: 100%;
  max-width: 500px;
  border-radius: 10px;
  overflow: hidden;
}

.message {
  margin-top: 1.5rem;
  font-size: 1rem;
  font-weight: 600;
}
</style>