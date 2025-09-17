import { createApp } from 'vue'
import App from './App.vue'

import $ from 'jquery'
window.$ = window.jQuery = $

// CSS
import 'bootstrap/dist/css/bootstrap.min.css'
import './assets/css/style.css'
import './assets/css/calendar.css'
import './assets/css/plugins.css'
import './assets/layerslider/css/layerslider.css'
import './assets/styles/childhood.css'
import './assets/styles/games.css'
import './assets/styles/maincolors.css'
import './assets/styles/nanny.css'
import './assets/styles/playground.css'
import './assets/styles/school.css'
import './assets/styles/toddler.css'

import 'bootstrap/dist/js/bootstrap.bundle.min.js'

createApp(App).mount('#app')