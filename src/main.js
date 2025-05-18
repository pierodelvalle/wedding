import './assets/main.css'

import { createI18n } from 'vue-i18n'
import { createApp } from 'vue'

import App from './App.vue'
import locales from './locales'

const params = new URLSearchParams(window.location.search);
const lang = params.get('lang');

if (lang) locales.locale = lang;

const i18n = createI18n(locales);

const app = createApp(App);

app.use(i18n);
app.mount('#app');