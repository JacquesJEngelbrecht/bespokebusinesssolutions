<template>
  <nav class="navbar" :class="{ 'navbar--scrolled': scrolled }">
    <div class="nav-inner container">
      <a href="#hero" class="nav-brand" @click.prevent="scrollTo('hero')">
        <span class="brand-icon">B</span>
        <div class="brand-text">
          <span class="brand-name">Bespoke</span>
          <span class="brand-sub">Business Solutions</span>
        </div>
      </a>

      <ul class="nav-links" :class="{ open: menuOpen }">
        <li v-for="link in links" :key="link.id">
          <a :href="'#' + link.id" @click.prevent="navClick(link.id)">{{ link.label }}</a>
        </li>
        <li>
          <a href="#contact" class="nav-cta" @click.prevent="navClick('contact')">Get In Touch</a>
        </li>
      </ul>

      <button class="hamburger" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

const scrolled = ref(false);
const menuOpen = ref(false);

const links = [
  { id: 'about',    label: 'About' },
  { id: 'services', label: 'Services' },
  { id: 'process',  label: 'Our Process' },
  { id: 'why-us',   label: 'Why Us' },
];

function scrollTo(id) {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
  menuOpen.value = false;
}
function navClick(id) { scrollTo(id); }

function onScroll() { scrolled.value = window.scrollY > 60; }

onMounted(() => window.addEventListener('scroll', onScroll));
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<style scoped>
.navbar {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  padding: 1.4rem 0;
  transition: background 0.35s, padding 0.35s, box-shadow 0.35s;
}
.navbar--scrolled {
  background: rgba(13,27,42,0.97);
  padding: 0.9rem 0;
  box-shadow: 0 4px 30px rgba(0,0,0,0.35);
  backdrop-filter: blur(8px);
}
.nav-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.nav-brand {
  display: flex; align-items: center; gap: 0.75rem;
  text-decoration: none;
}
.brand-icon {
  width: 42px; height: 42px;
  background: var(--gold);
  color: var(--navy);
  font-family: 'Playfair Display', serif;
  font-weight: 800; font-size: 1.4rem;
  display: flex; align-items: center; justify-content: center;
  border-radius: 2px;
}
.brand-text { display: flex; flex-direction: column; line-height: 1.1; }
.brand-name  { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.1rem; color: var(--white); }
.brand-sub   { font-size: 0.62rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--gold); }
.nav-links {
  display: flex; align-items: center; gap: 2.5rem;
  list-style: none;
}
.nav-links a {
  color: rgba(255,255,255,0.82);
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  letter-spacing: 0.03em;
  transition: color 0.2s;
}
.nav-links a:hover { color: var(--gold); }
.nav-cta {
  background: var(--gold) !important;
  color: var(--navy) !important;
  padding: 0.55rem 1.4rem !important;
  border-radius: 2px;
  font-weight: 700 !important;
  transition: background 0.2s !important;
}
.nav-cta:hover { background: var(--gold-light) !important; }
.hamburger {
  display: none; flex-direction: column; gap: 5px;
  background: none; border: none; cursor: pointer;
}
.hamburger span {
  display: block; width: 26px; height: 2px;
  background: var(--white); border-radius: 2px; transition: 0.3s;
}
@media (max-width: 768px) {
  .hamburger { display: flex; }
  .nav-links {
    position: fixed; top: 0; right: -100%; bottom: 0;
    width: 75%; max-width: 320px;
    background: var(--navy);
    flex-direction: column; justify-content: center; gap: 2rem;
    padding: 2rem;
    transition: right 0.35s;
    box-shadow: -4px 0 30px rgba(0,0,0,0.4);
  }
  .nav-links.open { right: 0; }
  .nav-links a { font-size: 1.05rem; }
}
</style>

