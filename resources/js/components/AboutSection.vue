<template>
  <section id="about" class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-visual">
          <div class="about-card-stack">
            <div class="about-card-bg"></div>
            <div class="about-card-main">
              <div class="card-inner">
                <div class="card-icon-block">
                  <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                  </svg>
                </div>
                <h3>Your Dev Team</h3>
                <p>We embed ourselves in your business problem and build software that actually solves it.</p>
              </div>
            </div>
            <div class="about-card-accent">
              <div class="accent-stat"><strong>15+</strong><span>Years</span></div>
              <div class="accent-stat"><strong>200+</strong><span>Clients</span></div>
            </div>
          </div>
        </div>

        <div class="about-text">
          <span class="section-label">Who We Are</span>
          <div class="gold-line"></div>
          <h2 class="section-title">Software Built Around How You Actually Work</h2>
          <p class="about-lead">
            At Bespoke Business Solutions, we build custom software for businesses — not generic tools you
            have to bend your processes around, but solutions designed specifically for the way you operate.
          </p>
          <p class="about-body">
            Whether you're a small business drowning in spreadsheets, a growing company whose systems can't
            keep up, or an entrepreneur with an idea for a platform — we sit down with you, understand the
            problem properly, and build something that actually works. We've done it across industries, from
            logistics and retail to professional services and startups.
          </p>
          <div class="about-values">
            <div class="value-item" v-for="v in values" :key="v.title">
              <div class="value-dot"></div>
              <div>
                <strong>{{ v.title }}</strong>
                <p>{{ v.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const values = [
  { title: 'Built for You', desc: 'No off-the-shelf templates. Every system is designed around your specific workflow and needs.' },
  { title: 'Experienced Developers', desc: 'Senior developers who understand both the technology and the business problem behind it.' },
  { title: 'We Stay Accountable', desc: 'You know what you\'re getting, when you\'re getting it, and it works when we hand it over.' },
];
</script>

<style scoped>
.about-section { padding: 7rem 0; background: var(--off-white); }
.about-grid {
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 5rem; align-items: center;
}
.about-card-stack { position: relative; height: 420px; }
.about-card-bg {
  position: absolute; top: 20px; left: 20px; right: -20px; bottom: -20px;
  background: var(--navy-mid); border-radius: 4px; opacity: 0.3;
}
.about-card-main {
  position: absolute; inset: 0;
  background: var(--navy); border-radius: 4px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(13,27,42,0.3);
}
.card-inner {
  padding: 3rem; height: 100%;
  display: flex; flex-direction: column; justify-content: center;
  background: linear-gradient(160deg, var(--navy) 60%, var(--navy-light));
}
.card-icon-block {
  width: 60px; height: 60px; background: rgba(201,168,76,0.15);
  border-radius: 2px; display: flex; align-items: center; justify-content: center;
  color: var(--gold); margin-bottom: 1.5rem;
}
.card-inner h3 { font-family: 'Playfair Display', serif; color: var(--white); font-size: 1.5rem; margin-bottom: 0.75rem; }
.card-inner p  { color: rgba(255,255,255,0.6); line-height: 1.75; }
.about-card-accent {
  position: absolute; bottom: -24px; right: -24px;
  background: var(--gold); padding: 1.25rem 1.75rem;
  display: flex; gap: 2rem; border-radius: 2px;
  box-shadow: 0 10px 30px rgba(201,168,76,0.4);
}
.accent-stat { display: flex; flex-direction: column; align-items: center; }
.accent-stat strong { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: var(--navy); line-height: 1; }
.accent-stat span   { font-size: 0.72rem; color: var(--navy); font-weight: 600; letter-spacing: 0.08em; margin-top: 3px; }
.about-lead {
  font-size: 1.1rem; color: var(--navy); font-weight: 500;
  line-height: 1.75; margin-bottom: 1.25rem;
}
.about-body { color: var(--text-muted); line-height: 1.85; margin-bottom: 2rem; }
.about-values { display: flex; flex-direction: column; gap: 1.25rem; }
.value-item { display: flex; gap: 1rem; align-items: flex-start; }
.value-dot {
  width: 10px; height: 10px; background: var(--gold);
  border-radius: 50%; flex-shrink: 0; margin-top: 6px;
}
.value-item strong { display: block; color: var(--navy); font-weight: 600; margin-bottom: 0.2rem; }
.value-item p { color: var(--text-muted); font-size: 0.92rem; margin: 0; }
@media (max-width: 900px) {
  .about-grid { grid-template-columns: 1fr; }
  .about-card-stack { height: 320px; margin-bottom: 3rem; }
}
</style>

