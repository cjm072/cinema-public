import { createI18n } from 'vue-i18n'

import en from './locales/en.json'
import bm from './locales/bm.json'
import cn from './locales/cn.json'

const i18n = createI18n({
  legacy: false,
  locale: localStorage.getItem('language') || 'en',
  fallbackLocale: 'en',

  messages: {
    en,
    bm,
    cn
  }
})

export default i18n