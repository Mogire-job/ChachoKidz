<template>
  <nav class="navbar navbar-expand-xl fixed-top">
    <div class="container">
      <!-- Logo mobile-->
      <a class="navbar-brand-small page-scroll my-auto d-xl-none" href="#page-top">
        <img src="/Logo.png" alt="" />
      </a>

      <div class="justify-content-lg-end">
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav-alphabet"
            aria-controls="nav-alphabet"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
          <i class="fa fa-bars" aria-hidden="true"></i>
        </button>
      </div>

      <div class="collapse navbar-collapse" id="nav-alphabet">
        <ul class="navbar-nav mx-auto">
          <!-- left side -->
          <li v-for="item in leftItems" :key="item.href" class="nav-item">
            <a class="nav-link" :href="item.href" @click.prevent="go(item.href)">{{ item.label }}</a>
          </li>

          <!-- centered desktop logo -->
          <li class="nav-item d-none d-xl-block navbar-brand-centered">
            <a href="#page-top" @click.prevent="go('#page-top')">
              <img src="/Logo.png" alt="" />
            </a>
          </li>

          <!-- right side -->
          <li v-for="item in rightItems" :key="item.href" class="nav-item">
            <a class="nav-link" :href="item.href" @click.prevent="go(item.href)">{{ item.label }}</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { onMounted } from 'vue'

const items = [
  { label: 'Home', href: '#layerslider' },
  { label: 'Services', href: '#services' },
  { label: 'About', href: '#about' },
  { label: 'Team', href: '#team' },
  { label: 'Activities', href: '#activities' },
  // centered logo sits here
  { label: 'Gallery', href: '#gallery' },
  { label: 'Blog', href: '#latestblog' },
  { label: 'Prices', href: '#prices' },
  { label: 'Contact', href: '#contact' }
]

const leftItems = items.slice(0, 5)
const rightItems = items.slice(5)

function go(hash) {
  // smooth scroll
  const el = document.querySelector(hash)
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' })

  // close mobile menu if open
  const collapseEl = document.getElementById('nav-alphabet')
  if (collapseEl?.classList.contains('show')) {
    try {
      const bs = window.bootstrap?.Collapse.getInstance(collapseEl)
          ?? new window.bootstrap.Collapse(collapseEl, { toggle: false })
      bs.hide()
    } catch {
      // fallback: remove class
      collapseEl.classList.remove('show')
    }
  }
}

onMounted(() => {
  try {
    if (window.bootstrap?.ScrollSpy) {
      new window.bootstrap.ScrollSpy(document.body, {
        target: '.navbar-nav',
        offset: 100
      })
    }
  } catch {}
})
</script>