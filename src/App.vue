<template>
  <div id="page-top" class="full" data-bs-spy="scroll" data-bs-target=".navbar-nav">
    <Preloader :show="loading" />
    <NavBar />
    <HeroSlider />

    <CloudDivider id="cloud-home" />

    <ServicesSection />
    <CalloutSection />
    <AboutSection />
    <GallerySection />
    <CTASection />
    <ContactSection />


    <FooterSection />
  </div>
</template>

<script setup>
import {nextTick, onMounted, ref} from 'vue'
import Preloader from './components/Preloader.vue'
import NavBar from './components/Navigation/Navbar.vue'
import HeroSlider from './components/Slider/HeroSlider.vue'
import CloudDivider from './components/CloudDivider.vue'
import ServicesSection from './components/Sections/Services.vue'
import CalloutSection from './components/Sections/Callout.vue'
import AboutSection from './components/Sections/About.vue'
import GallerySection from './components/Sections/Gallery.vue'
import CTASection from './components/Sections/CTA.vue'
import ContactSection from './components/Sections/Contact.vue'
import FooterSection from './components/Footer/Footer.vue'

const loading = ref(true)

onMounted(async () => {
  await nextTick()
  loading.value = false

  const hasJQ = !!window.jQuery || !!window.$

  if (hasJQ) {
    try { await import('./assets/js/plugins.js') } catch (e) { console.warn('plugins.js failed', e) }

    try { await import('./assets/layerslider/js/greensock.js') } catch (e) { console.warn('greensock failed', e) }
    try { await import('./assets/layerslider/js/layerslider.kreaturamedia.jquery.js') } catch (e) { console.warn('layerslider core failed', e) }
    try { await import('./assets/layerslider/js/layerslider.transitions.js') } catch (e) { console.warn('layerslider transitions failed', e) }
    try { await import('./assets/layerslider/js/layerslider.load.js') } catch (e) { console.warn('layerslider.load.js failed', e) }
  }

  try { await import('./assets/js/isotope.js') } catch (e) { console.warn('isotope.js failed', e) }
  try { await import('./assets/js/contact.js') } catch (e) { console.warn('contact.js failed', e) }
  try { await import('./assets/js/main.js') } catch (e) { console.warn('main.js failed', e) }

  const $ = window.jQuery
  if ($?.fn?.isotope) {
    $('#lightbox').isotope({
      itemSelector: '#lightbox > [class*="col-"]',
      layoutMode: 'fitRows'
    })
    $('#gallerytab a').on('click', function (e) {
      e.preventDefault()
      const filter = $(this).data('filter')
      $('#lightbox').isotope({ filter })
      $('#gallerytab a').removeClass('active')
      $(this).addClass('active')
    })
  }
})
</script>