<template>
  <section id="hero" class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-particles">
      <span v-for="i in 12" :key="i" class="particle" :style="particleStyle(i)"></span>
    </div>
    <div class="container hero-content">
      <p class="hero-eyebrow">Custom Software · Built for Business · Delivered with Purpose</p>
      <h1 class="hero-title">
        Software That Fits<br/>
        <span class="hero-title-gold">Your Business Perfectly</span>
      </h1>
      <p class="hero-desc">
        When off-the-shelf tools don't cut it, we build exactly what you need.
        From internal systems to customer-facing platforms — Bespoke Business Solutions
        turns your real business problems into clean, custom software solutions.
      </p>
      <div class="hero-actions">
        <a href="#contact" class="btn-primary" @click.prevent="scrollTo('contact')">
          Tell Us Your Problem &#8594;
        </a>
        <a href="#services" class="btn-outline" @click.prevent="scrollTo('services')">
          See What We Build
        </a>
      </div>
      <div class="hero-badges">
        <div class="badge" v-for="b in badges" :key="b.label">
          <strong>{{ b.value }}</strong>
          <span>{{ b.label }}</span>
        </div>
      </div>
    </div>
    <div class="hero-scroll-indicator" @click="scrollTo('about')">
      <span>Scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>
</template>

<script setup>
const badges = [
  { value: '15+', label: 'Years in Software Development' },
  { value: '200+', label: 'Systems Built & Delivered' },
  { value: '98%', label: 'Client Satisfaction' },
];

function scrollTo(id) {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
}

function particleStyle(i) {
  return {
    left: `${(i * 8.33) % 100}%`,
    top:  `${(i * 13.7) % 100}%`,
    animationDelay: `${i * 0.6}s`,
    animationDuration: `${6 + (i % 4)}s`,
    width:  `${3 + (i % 4)}px`,
    height: `${3 + (i % 4)}px`,
    opacity: `${0.1 + (i % 3) * 0.08}`,
  };
}
</script>

<style scoped>
.hero {
  min-height: 100vh;
  background: linear-gradient(135deg, #0D1B2A 0%, #1A2E45 45%, #243B55 100%);
  display: flex; align-items: center;
  position: relative; overflow: hidden;
  padding-top: 5rem;
}
.hero-overlay {
  position: absolute; inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C9A84C' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.hero-particles { position: absolute; inset: 0; pointer-events: none; }
.particle {
  position: absolute; border-radius: 50%;
  background: var(--gold);
  animation: float linear infinite;
}
@keyframes float {
  0%   { transform: translateY(0) scale(1); opacity: 0.12; }
  50%  { transform: translateY(-30px) scale(1.2); opacity: 0.25; }
  100% { transform: translateY(0) scale(1); opacity: 0.12; }
}
.hero-content {
  position: relative; z-index: 2;
  padding: 6rem 2rem 4rem;
}
.hero-eyebrow {
  font-size: 0.78rem; font-weight: 600;
  letter-spacing: 0.22em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 1.5rem;
}
.hero-title {
  font-size: clamp(2.8rem, 6vw, 5rem);
  color: var(--white); font-weight: 800;
  margin-bottom: 1.5rem; line-height: 1.1;
}
.hero-title-gold { color: var(--gold); }
.hero-desc {
  font-size: 1.15rem; color: rgba(255,255,255,0.75);
  max-width: 600px; line-height: 1.85; margin-bottom: 2.5rem;
}
.hero-actions { display: flex; gap: 1.25rem; flex-wrap: wrap; margin-bottom: 4rem; }
.hero-badges {
  display: flex; gap: 3rem; flex-wrap: wrap;
  border-top: 1px solid rgba(201,168,76,0.2);
  padding-top: 2rem;
}
.badge { display: flex; flex-direction: column; }
.badge strong {
  font-family: 'Playfair Display', serif;
  font-size: 2rem; color: var(--gold); line-height: 1;
}
.badge span { font-size: 0.8rem; color: rgba(255,255,255,0.55); margin-top: 0.3rem; }
.hero-scroll-indicator {
  position: absolute; bottom: 2.5rem; left: 50%;
  transform: translateX(-50%);
  display: flex; flex-direction: column; align-items: center; gap: 0.5rem;
  cursor: pointer; z-index: 3;
}
.hero-scroll-indicator span { font-size: 0.7rem; letter-spacing: 0.18em; color: rgba(255,255,255,0.4); text-transform: uppercase; }
.scroll-line {
  width: 1px; height: 50px;
  background: linear-gradient(to bottom, rgba(201,168,76,0.8), transparent);
  animation: scrollPulse 2s ease-in-out infinite;
}
@keyframes scrollPulse {
  0%, 100% { opacity: 0.3; } 50% { opacity: 1; }
}
</style>

