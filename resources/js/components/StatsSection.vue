<template>
  <section class="stats-section">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-item" v-for="s in stats" :key="s.label">
          <div class="stat-value">{{ s.value }}</div>
          <div class="stat-label">{{ s.label }}</div>
          <div class="stat-desc">{{ s.desc }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const stats = [
  { value: '15+', label: 'Years in Software Dev', desc: 'Decades of combined hands-on experience' },
  { value: '200+', label: 'Systems Built', desc: 'From simple tools to full platforms' },
  { value: '98%', label: 'Client Satisfaction', desc: 'Clients who come back and refer others' },
  { value: '18+', label: 'Industries Served', desc: 'Logistics, retail, finance, services & more' },
];
</script>

<style scoped>
.stats-section {
  background: var(--gold);
  padding: 5rem 0;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 2rem;
}
.stat-item {
  text-align: center;
  padding: 1rem;
  border-right: 1px solid rgba(13,27,42,0.15);
}
.stat-item:last-child { border-right: none; }
.stat-value {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2.2rem, 4vw, 3.5rem);
  font-weight: 800;
  color: var(--navy);
  line-height: 1;
  margin-bottom: 0.4rem;
}
.stat-label {
  font-weight: 700;
  font-size: 0.95rem;
  color: var(--navy);
  margin-bottom: 0.3rem;
  letter-spacing: 0.02em;
}
.stat-desc {
  font-size: 0.82rem;
  color: rgba(13,27,42,0.65);
}
@media (max-width: 900px) {
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .stat-item { border-right: none; border-bottom: 1px solid rgba(13,27,42,0.15); }
  .stat-item:last-child { border-bottom: none; }
}
@media (max-width: 480px) {
  .stats-grid { grid-template-columns: 1fr; }
}
</style>

