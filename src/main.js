import './assets/main.css'

import { createI18n } from 'vue-i18n'
import { createApp } from 'vue'

import App from './App.vue'
import locales from './locales'

const i18n = createI18n(locales);

const app = createApp(App);

app.use(i18n);
app.mount('#app');