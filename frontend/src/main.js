import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { createPinia } from 'pinia'
import vuetify from './plugins/vuetify'
import '@mdi/font/css/materialdesignicons.css'
import './main.css'
import './assets/styles/style.scss'
import i18n from './i18n'

const app = createApp(App)
const pinia = createPinia()
app.use(router)
app.use(pinia)
app.use(vuetify)
app.use(i18n)
app.mount('#app')
