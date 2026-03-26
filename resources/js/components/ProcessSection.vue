<template>
  <section id="process" class="process-section">
    <div class="container">
      <div class="process-header">
        <span class="section-label">How We Work</span>
        <div class="gold-line"></div>
        <h2 class="section-title light">How We Build Your Software</h2>
        <p class="section-subtitle light">
          A straightforward process — no jargon, no surprises. Just clear steps from your problem to a working solution.
        </p>
      </div>
      <div class="process-steps">
        <div class="process-step" v-for="(step, i) in steps" :key="step.title">
          <div class="step-number">{{ String(i + 1).padStart(2, '0') }}</div>
          <div class="step-connector" v-if="i < steps.length - 1"></div>
          <div class="step-content">
            <h3>{{ step.title }}</h3>
            <p>{{ step.desc }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const steps = [
  {
    title: 'Understand the Problem',
    desc: 'We sit down with you and listen. We want to understand your business, your pain points, and what you\'re trying to achieve — in plain language, no tech jargon required.',
  },
  {
    title: 'Design the Solution',
    desc: 'Before writing a single line of code, we show you exactly what we\'re going to build — how it will look, how it will work, and how it fits your team\'s day-to-day.',
  },
  {
    title: 'Build in Stages',
    desc: 'We build your software in stages so you can see real progress, give feedback, and course-correct early. No waiting six months only to be surprised at the end.',
  },
  {
    title: 'Test & Refine',
    desc: 'We test everything thoroughly before it goes live — with your team, in your real environment. If something doesn\'t feel right, we fix it before handover.',
  },
  {
    title: 'Hand Over & Support',
    desc: 'We train your team, hand everything over cleanly, and stay available. If you need changes, new features, or just something fixed — we\'re a message away.',
  },
];
</script>

<style scoped>
.process-section {
  padding: 7rem 0;
  background: linear-gradient(160deg, var(--navy) 0%, var(--navy-light) 100%);
  position: relative; overflow: hidden;
}
.process-section::before {
  content: '';
  position: absolute; top: -100px; right: -100px;
  width: 500px; height: 500px;
  border-radius: 50%;
  background: rgba(201,168,76,0.04);
}
.process-header { max-width: 640px; margin-bottom: 4.5rem; }
.process-steps {
  display: flex; flex-direction: column; gap: 0;
}
.process-step {
  display: flex; gap: 2rem; align-items: flex-start;
  position: relative;
}
.step-number {
  font-family: 'Playfair Display', serif;
  font-size: 3rem; font-weight: 800;
  color: rgba(201,168,76,0.25);
  line-height: 1; min-width: 70px;
  flex-shrink: 0;
  transition: color 0.3s;
}
.process-step:hover .step-number { color: var(--gold); }
.step-connector {
  position: absolute;
  left: 34px; top: 3.5rem; bottom: -2.5rem;
  width: 1px;
  background: linear-gradient(to bottom, rgba(201,168,76,0.4), rgba(201,168,76,0.05));
}
.step-content {
  padding: 0 0 3.5rem;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  flex: 1;
}
.process-step:last-child .step-content { border-bottom: none; }
.step-content h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.3rem; color: var(--white);
  margin-bottom: 0.6rem;
}
.step-content p { color: rgba(255,255,255,0.6); line-height: 1.8; max-width: 620px; }
@media (max-width: 640px) {
  .step-number { font-size: 2rem; min-width: 50px; }
  .step-connector { left: 24px; }
}
</style>

