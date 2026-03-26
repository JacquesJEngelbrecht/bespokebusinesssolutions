<template>
  <section id="why-us" class="whyus-section">
    <div class="container">
      <div class="whyus-header">
        <span class="section-label">The Difference</span>
        <div class="gold-line"></div>
        <h2 class="section-title">Why Bespoke Business Solutions?</h2>
        <p class="section-subtitle">
          There are plenty of software companies. Here's what makes us different —
          we understand your business first, and build the software second.
        </p>
      </div>
      <div class="differentiators">
        <div class="diff-card" v-for="d in differentiators" :key="d.title">
          <div class="diff-icon" v-html="d.icon"></div>
          <h3>{{ d.title }}</h3>
          <p>{{ d.desc }}</p>
        </div>
      </div>

      <div class="testimonial-strip">
        <div class="testimonial-inner">
          <div class="quote-mark">"</div>
          <blockquote>
            We were running everything on spreadsheets and WhatsApp. Bespoke built us a system that
            manages our entire operation — jobs, staff, invoicing, the lot. It paid for itself within
            three months. We haven't looked back.
          </blockquote>
          <div class="testimonial-author">
            <div class="author-avatar">MC</div>
            <div>
              <strong>Michael C.</strong>
              <span>Owner, Meridian Logistics</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const differentiators = [
  {
    title: 'We Speak Business, Not Just Tech',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    desc: 'We understand your business problem first. The software is the solution — not the starting point.',
  },
  {
    title: 'Any Industry, Any Size',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>`,
    desc: 'From a one-person business to a company with 500 staff — logistics, retail, finance, services. We\'ve built for them all.',
  },
  {
    title: 'Fixed Pricing, No Surprises',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>`,
    desc: 'You know what you\'re paying before we start. Clear scope, clear deliverables — no hidden costs or moving goalposts.',
  },
  {
    title: 'Your Data Stays Yours',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`,
    desc: 'All projects are governed by strict NDAs. Your business data, processes, and systems stay completely confidential.',
  },
  {
    title: 'We Don\'t Disappear at Go-Live',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4.5 3.5C6 2 8 2 9.5 3.5l1 1 1-1C13 2 15 2 16.5 3.5c1.5 1.5 1.5 4 0 5.5L12 14l-4.5-5C6 7.5 3 6 4.5 3.5z"/></svg>`,
    desc: 'Ongoing support, bug fixes, and new features as your business grows. We build long-term relationships, not one-off projects.',
  },
  {
    title: 'It Works When We Hand It Over',
    icon: `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>`,
    desc: 'We test thoroughly, train your team, and only sign off when the software is doing exactly what it\'s supposed to do.',
  },
];
</script>

<style scoped>
.whyus-section { padding: 7rem 0; background: var(--off-white); }
.whyus-header { max-width: 720px; margin-bottom: 4rem; }
.differentiators {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem; margin-bottom: 4rem;
}
.diff-card {
  background: var(--white);
  border-radius: 4px; padding: 2rem;
  border-left: 3px solid var(--gold);
  box-shadow: 0 2px 20px rgba(13,27,42,0.06);
  transition: transform 0.25s, box-shadow 0.25s;
}
.diff-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(13,27,42,0.12);
}
.diff-icon {
  width: 50px; height: 50px;
  background: rgba(13,27,42,0.06);
  border-radius: 2px;
  display: flex; align-items: center; justify-content: center;
  color: var(--navy); margin-bottom: 1.25rem;
}
.diff-card h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--navy); margin-bottom: 0.6rem; }
.diff-card p  { color: var(--text-muted); font-size: 0.9rem; line-height: 1.75; }
.testimonial-strip {
  background: var(--navy);
  border-radius: 4px; padding: 3rem 3.5rem;
  position: relative; overflow: hidden;
}
.testimonial-strip::before {
  content: ''; position: absolute; right: -50px; top: -50px;
  width: 200px; height: 200px; border-radius: 50%;
  background: rgba(201,168,76,0.05);
}
.testimonial-inner { position: relative; z-index: 1; }
.quote-mark { font-family: 'Playfair Display', serif; font-size: 5rem; color: var(--gold); line-height: 0.6; margin-bottom: 1rem; }
blockquote {
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem; color: var(--white); font-style: italic;
  line-height: 1.7; margin-bottom: 2rem; max-width: 800px;
}
.testimonial-author { display: flex; align-items: center; gap: 1rem; }
.author-avatar {
  width: 48px; height: 48px; border-radius: 50%;
  background: var(--gold); color: var(--navy);
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 0.95rem;
}
.testimonial-author strong { display: block; color: var(--white); font-weight: 600; }
.testimonial-author span  { font-size: 0.82rem; color: rgba(255,255,255,0.5); }
@media (max-width: 1024px) { .differentiators { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .differentiators { grid-template-columns: 1fr; } .testimonial-strip { padding: 2rem; } }
</style>

