<template>
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <div class="footer-logo">
            <span class="brand-icon">B</span>
            <div class="brand-text">
              <span class="brand-name">Bespoke</span>
              <span class="brand-sub">Business Solutions</span>
            </div>
          </div>
          <p class="footer-tagline">
            Custom software for real business problems.<br/>
            Built to fit. Built to last.
          </p>
          <a href="mailto:info@bespokebusinessolutions.com" class="footer-email">
            info@bespokebusinessolutions.com
          </a>
        </div>

        <div class="footer-links">
          <div class="footer-col">
            <h4>What We Build</h4>
            <ul>
              <li><a href="#services" @click.prevent="scrollTo('services')">Internal Business Systems</a></li>
              <li><a href="#services" @click.prevent="scrollTo('services')">Customer-Facing Platforms</a></li>
              <li><a href="#services" @click.prevent="scrollTo('services')">Automation Tools</a></li>
              <li><a href="#services" @click.prevent="scrollTo('services')">System Integrations</a></li>
              <li><a href="#services" @click.prevent="scrollTo('services')">Web & Mobile Apps</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Company</h4>
            <ul>
              <li><a href="#about"   @click.prevent="scrollTo('about')">About Us</a></li>
              <li><a href="#process" @click.prevent="scrollTo('process')">Our Process</a></li>
              <li><a href="#why-us"  @click.prevent="scrollTo('why-us')">Why Us</a></li>
              <li><a href="#contact" @click.prevent="scrollTo('contact')">Contact</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Get Started</h4>
            <p style="color:rgba(255,255,255,0.5);font-size:0.88rem;line-height:1.7;margin-bottom:1rem;">
              Got a problem, an idea, or a process that needs fixing? Let's talk about it.
            </p>
            <a href="#contact" class="footer-cta" @click.prevent="scrollTo('contact')">
              Start a Conversation
            </a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; {{ year }} Bespoke Business Solutions. All rights reserved.</p>
        <p class="footer-disclaimer">
          Custom Software Development · Johannesburg, South Africa
        </p>
      </div>
    </div>
  </footer>
</template>

<script setup>
const year = new Date().getFullYear();
function scrollTo(id) {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
}
</script>

<style scoped>
.footer {
  background: var(--navy);
  border-top: 1px solid rgba(201,168,76,0.2);
  padding: 5rem 0 2rem;
}
.footer-top {
  display: grid; grid-template-columns: 1fr 1.8fr;
  gap: 4rem; margin-bottom: 4rem;
}
.footer-logo { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem; }
.brand-icon {
  width: 42px; height: 42px;
  background: var(--gold);
  color: var(--navy);
  font-family: 'Playfair Display', serif; font-weight: 800; font-size: 1.4rem;
  display: flex; align-items: center; justify-content: center;
  border-radius: 2px;
}
.brand-text { display: flex; flex-direction: column; line-height: 1.1; }
.brand-name { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.05rem; color: var(--white); }
.brand-sub  { font-size: 0.6rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--gold); }
.footer-tagline {
  color: rgba(255,255,255,0.5); font-size: 0.92rem; line-height: 1.75;
  margin-bottom: 1.25rem; font-family: 'Playfair Display', serif; font-style: italic;
}
.footer-email {
  color: var(--gold); font-size: 0.88rem; text-decoration: none;
  letter-spacing: 0.02em; transition: color 0.2s;
}
.footer-email:hover { color: var(--gold-light); }
.footer-links { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
.footer-col h4 {
  font-family: 'Inter', sans-serif; font-size: 0.72rem; font-weight: 700;
  letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold);
  margin-bottom: 1.25rem;
}
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.65rem; }
.footer-col a {
  color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.9rem;
  transition: color 0.2s;
}
.footer-col a:hover { color: var(--white); }
.footer-cta {
  display: inline-block;
  background: var(--gold); color: var(--navy);
  padding: 0.65rem 1.4rem; border-radius: 2px;
  font-weight: 700; font-size: 0.85rem; text-decoration: none;
  transition: background 0.2s;
}
.footer-cta:hover { background: var(--gold-light); }
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.07);
  padding-top: 2rem;
  display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;
}
.footer-bottom p     { color: rgba(255,255,255,0.3); font-size: 0.82rem; }
.footer-disclaimer   { font-size: 0.78rem !important; }
@media (max-width: 900px) {
  .footer-top  { grid-template-columns: 1fr; gap: 3rem; }
  .footer-links { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 540px) {
  .footer-links { grid-template-columns: 1fr; }
  .footer-bottom { flex-direction: column; text-align: center; }
}
</style>

