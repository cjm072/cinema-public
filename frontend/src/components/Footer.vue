<template>
  <footer class="footer">

    <div class="footer-content">

      <div class="footer-section">
        <h3>GOC Cinema</h3>
        <p>Book your movie tickets anytime, anywhere.</p>
      </div>

      <div class="footer-section">
        <h3>Contact Us</h3>
        <p>Email: support@goccinema.com</p>
        <p>Phone: +60 3-1234 5678</p>
        <p>Address: 123 Cinema Avenue, Kuala Lumpur, Malaysia</p>
      </div>

      <div class="footer-section footer-right">
        <p>&copy; {{ currentYear }} GOC Cinema.</p>
        <p>All rights reserved.</p>
      </div>

    </div>

  </footer>
</template>

<script setup>
const currentYear = new Date().getFullYear()
</script>

<style scoped>
.footer {
  background: #111;
  color: #ccc;
  border-top: 1px solid #222;
  padding: 2rem 1.5rem;
}

.footer-content {
  max-width: 1200px;
  margin: 0 auto;

  display: flex;
  justify-content: space-between;
  gap: 2rem;

  flex-wrap: wrap;
}

.footer-section {
  flex: 1;
  min-width: 220px;
}

.footer-section h3 {
  margin-bottom: 0.75rem;
  color: #ffef00;
  font-size: 1.1rem;
}

.footer-section p {
  margin: 0.35rem 0;
  color: #aaa;
  font-size: 0.95rem;
  line-height: 1.5;
}

.footer-right {
  text-align: right;
}

@media (max-width: 767px) {
  .footer-content {
    flex-direction: column;
    text-align: center;
  }

  .footer-right {
    text-align: center;
  }
}
</style>