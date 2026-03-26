<template>
  <section id="services" class="services-section">
    <div class="container">
      <div class="services-header">
        <span class="section-label">What We Do</span>
        <div class="gold-line center"></div>
        <h2 class="section-title" style="text-align:center">
          Custom Software Built for Your Business
        </h2>
        <p class="section-subtitle" style="margin:0 auto;text-align:center">
          When off-the-shelf tools don't fit, we build exactly what you need — tailored software that solves real business problems.
        </p>
      </div>

      <div class="services-grid">
        <div class="service-card" v-for="s in services" :key="s.title">
          <div class="service-icon" v-html="s.icon"></div>
          <h3>{{ s.title }}</h3>
          <p>{{ s.desc }}</p>
          <ul class="service-points">
            <li v-for="pt in s.points" :key="pt">{{ pt }}</li>
          </ul>
          <div class="service-tag">{{ s.tag }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const services = [
  {
    title: 'Internal Business Systems',
    tag: 'All Businesses',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>`,
    desc: 'Replace messy spreadsheets and manual processes with a clean, custom system built around how your business actually works.',
    points: ['Job & task management dashboards','Staff & operations tracking','Real-time reporting & alerts','Role-based access for your team'],
  },
  {
    title: 'Customer-Facing Platforms',
    tag: 'All Businesses',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    desc: 'Give your customers a professional, seamless way to interact with your business online — bookings, orders, accounts and more.',
    points: ['Online booking & scheduling','Customer portals & self-service','Order & payment management','Automated notifications & reminders'],
  },
  {
    title: 'Automation Tools',
    tag: 'All Businesses',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M4.93 4.93a10 10 0 0 0 0 14.14"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M8.46 8.46a5 5 0 0 0 0 7.07"/></svg>`,
    desc: 'Stop paying people to do things a computer can handle. We automate the repetitive tasks eating your team\'s time and energy.',
    points: ['Automated invoicing & payment follow-ups','Report & document generation','Data syncing between systems','Scheduled workflows & triggers'],
  },
  {
    title: 'System Integrations',
    tag: 'All Businesses',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>`,
    desc: 'Connect your existing tools so they work together seamlessly — no more re-capturing data or switching between disconnected systems.',
    points: ['Accounting & ERP integrations','Payment gateway connections','API & third-party service linking','Stock, sales & fulfilment sync'],
  },
  {
    title: 'Web & Mobile Apps',
    tag: 'Startups & SMEs',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>`,
    desc: 'Got an idea for an app or platform? We design and build it from the ground up — web, mobile, or both.',
    points: ['Full web application development','iOS & Android mobile apps','MVP builds for startups','Ongoing maintenance & feature updates'],
  },
  {
    title: 'Custom Dashboards & Reporting',
    tag: 'All Businesses',
    icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
    desc: 'See exactly what\'s happening in your business at a glance — live data, clear visuals, and the numbers that actually matter to you.',
    points: ['Live business performance dashboards','Sales, finance & ops reporting','Exportable reports & data views','Custom KPIs & goal tracking'],
  },
];
</script>

<style scoped>
.services-section { padding: 7rem 0; background: var(--white); }
.services-header { text-align: center; margin-bottom: 4rem; }
.services-header .section-subtitle { margin-top: 1rem; }
.services-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
}
.service-card {
  background: var(--off-white);
  border: 1px solid rgba(13,27,42,0.07);
  border-radius: 4px;
  padding: 2.25rem;
  transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
  position: relative;
}
.service-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(13,27,42,0.12);
  border-color: var(--gold);
}
.service-card:hover .service-icon { background: var(--navy); color: var(--gold); }
.service-icon {
  width: 58px; height: 58px;
  background: rgba(13,27,42,0.07);
  border-radius: 2px;
  display: flex; align-items: center; justify-content: center;
  color: var(--navy); margin-bottom: 1.5rem;
  transition: background 0.25s, color 0.25s;
}
.service-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.2rem; color: var(--navy);
  margin-bottom: 0.75rem;
}
.service-card p { color: var(--text-muted); font-size: 0.92rem; line-height: 1.75; margin-bottom: 1.25rem; }
.service-points { list-style: none; display: flex; flex-direction: column; gap: 0.45rem; margin-bottom: 1.5rem; }
.service-points li {
  font-size: 0.85rem; color: var(--text-muted);
  padding-left: 1.1rem; position: relative;
}
.service-points li::before {
  content: '–'; position: absolute; left: 0; color: var(--gold); font-weight: 700;
}
.service-tag {
  display: inline-block;
  font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em;
  text-transform: uppercase; color: var(--navy);
  background: rgba(201,168,76,0.18);
  padding: 0.3rem 0.75rem; border-radius: 2px;
}
@media (max-width: 1024px) { .services-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .services-grid { grid-template-columns: 1fr; } }
</style>

