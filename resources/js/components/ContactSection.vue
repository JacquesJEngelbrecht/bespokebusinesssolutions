<template>
  <section id="contact" class="contact-section">
    <div class="container">
      <div class="contact-grid">
        <!-- Left panel -->
        <div class="contact-info">
          <span class="section-label">Let's Talk</span>
          <div class="gold-line"></div>
          <h2 class="section-title light">Got a Problem We Can Solve?</h2>
          <p class="section-subtitle light">
            Whether you need a system built from scratch, an existing process automated, or an idea turned
            into an app — tell us about it. We'll come back to you within one business day with honest thoughts
            on how we can help.
          </p>
          <div class="contact-details">
            <div class="contact-item">
              <div class="contact-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </div>
              <div>
                <strong>Email Us</strong>
                <a href="mailto:info@bespokebusinessolutions.com">info@bespokebusinessolutions.com</a>
              </div>
            </div>

          </div>
          <div class="response-promise">
            <div class="promise-icon">⚡</div>
            <p>We respond to all enquiries within <strong>1 business day</strong>. Your confidentiality is fully protected.</p>
          </div>
        </div>

        <!-- Right panel: form -->
        <div class="contact-form-wrap">
          <div v-if="submitted" class="form-success">
            <div class="success-icon">✓</div>
            <h3>Message Received!</h3>
            <p>Thank you for reaching out. A senior member of our team will be in touch within one business day.</p>
          </div>
          <form v-else @submit.prevent="submitForm" class="contact-form" novalidate>
            <h3>Send Us a Message</h3>
            <p class="form-intro">Fill in the details below and we'll be in touch shortly.</p>

            <div class="form-row">
              <div class="form-group">
                <label for="name">Full Name *</label>
                <input id="name" v-model="form.name" type="text" placeholder="Jane Smith" required />
                <span class="err" v-if="errors.name">{{ errors.name }}</span>
              </div>
              <div class="form-group">
                <label for="email">Email Address *</label>
                <input id="email" v-model="form.email" type="email" placeholder="jane@company.com" required />
                <span class="err" v-if="errors.email">{{ errors.email }}</span>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="company">Company / Organisation</label>
                <input id="company" v-model="form.company" type="text" placeholder="Acme Corp" />
              </div>
              <div class="form-group">
                <label for="stage">Business Size *</label>
                <select id="stage" v-model="form.stage" required>
                  <option value="">Select size…</option>
                  <option>Just me / Solo operator</option>
                  <option>Small team (2–10 people)</option>
                  <option>Medium business (10–50 people)</option>
                  <option>Large business (50+ people)</option>
                  <option>Corporate / Enterprise</option>
                </select>
                <span class="err" v-if="errors.stage">{{ errors.stage }}</span>
              </div>
            </div>

            <div class="form-group">
              <label for="service">What Do You Need?</label>
              <select id="service" v-model="form.service">
                <option value="">Select type of work…</option>
                <option>Internal Business System</option>
                <option>Customer-Facing Platform</option>
                <option>Automation Tool</option>
                <option>System Integration</option>
                <option>Web or Mobile App</option>
                <option>Custom Dashboard / Reporting</option>
                <option>Not Sure Yet / General Enquiry</option>
              </select>
            </div>

            <div class="form-group">
              <label for="message">Describe the Problem or What You Want to Build *</label>
              <textarea id="message" v-model="form.message" rows="5"
                placeholder="Tell us what's going wrong, what you're doing manually that should be automated, or what you'd like to build. The more detail the better…" required></textarea>
              <span class="err" v-if="errors.message">{{ errors.message }}</span>
            </div>

            <button type="submit" class="btn-submit" :disabled="loading">
              <span v-if="loading">Sending…</span>
              <span v-else>Send Enquiry &#8594;</span>
            </button>
            <p class="form-note">* Required fields. We treat all information with strict confidentiality.</p>
            <div class="form-error-banner" v-if="serverError">{{ serverError }}</div>
          </form>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';

const form = reactive({ name: '', email: '', company: '', stage: '', service: '', message: '' });
const errors = reactive({});
const loading = ref(false);
const submitted = ref(false);
const serverError = ref('');

function validate() {
  Object.keys(errors).forEach(k => delete errors[k]);
  if (!form.name.trim())    errors.name    = 'Full name is required.';
  if (!form.email.trim())   errors.email   = 'Email address is required.';
  else if (!/\S+@\S+\.\S+/.test(form.email)) errors.email = 'Please enter a valid email.';
  if (!form.stage)          errors.stage   = 'Please select a business stage.';
  if (!form.message.trim()) errors.message = 'Please describe your business and goals.';
  return Object.keys(errors).length === 0;
}

async function submitForm() {
  if (!validate()) return;
  loading.value = true;
  serverError.value = '';
  try {
    await axios.post('/api/contact', form);
    submitted.value = true;
  } catch (e) {
    serverError.value = e.response?.data?.message || 'Something went wrong. Please try emailing us directly.';
  } finally {
    loading.value = false;
  }
}
</script>

<style scoped>
.contact-section {
  padding: 7rem 0;
  background: linear-gradient(160deg, var(--navy) 0%, var(--navy-light) 100%);
}
.contact-grid {
  display: grid; grid-template-columns: 1fr 1.2fr; gap: 5rem; align-items: start;
}
.contact-details { margin-top: 2.5rem; display: flex; flex-direction: column; gap: 1.5rem; }
.contact-item { display: flex; gap: 1rem; align-items: flex-start; }
.contact-icon {
  width: 44px; height: 44px; background: rgba(201,168,76,0.12);
  border-radius: 2px; display: flex; align-items: center; justify-content: center;
  color: var(--gold); flex-shrink: 0;
}
.contact-item strong { display: block; color: var(--white); font-weight: 600; margin-bottom: 0.2rem; }
.contact-item a, .contact-item span { color: rgba(255,255,255,0.55); font-size: 0.9rem; text-decoration: none; }
.contact-item a:hover { color: var(--gold); }
.response-promise {
  display: flex; gap: 1rem; align-items: flex-start;
  background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.25);
  border-radius: 4px; padding: 1.25rem; margin-top: 2rem;
}
.promise-icon { font-size: 1.5rem; line-height: 1; flex-shrink: 0; }
.response-promise p { color: rgba(255,255,255,0.7); font-size: 0.9rem; line-height: 1.6; }
.response-promise strong { color: var(--gold-light); }
/* Form */
.contact-form-wrap {
  background: var(--white); border-radius: 4px; padding: 3rem;
  box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}
.contact-form h3 {
  font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--navy); margin-bottom: 0.4rem;
}
.form-intro { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.25rem; }
.form-group label { font-size: 0.82rem; font-weight: 600; color: var(--navy); letter-spacing: 0.03em; text-transform: uppercase; }
.form-group input, .form-group select, .form-group textarea {
  border: 1.5px solid rgba(13,27,42,0.15);
  border-radius: 2px; padding: 0.75rem 1rem;
  font-family: 'Inter', sans-serif; font-size: 0.95rem; color: var(--text-dark);
  background: var(--off-white); transition: border-color 0.2s, box-shadow 0.2s;
  outline: none; width: 100%;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
  border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.12);
  background: var(--white);
}
.form-group textarea { resize: vertical; min-height: 120px; }
.err { color: #e53e3e; font-size: 0.8rem; }
.btn-submit {
  width: 100%; padding: 1rem;
  background: var(--navy); color: var(--gold);
  font-family: 'Inter', sans-serif; font-weight: 700; font-size: 1rem;
  border: none; border-radius: 2px; cursor: pointer;
  transition: background 0.25s, transform 0.2s;
  letter-spacing: 0.04em;
}
.btn-submit:hover:not(:disabled) { background: var(--navy-light); transform: translateY(-2px); }
.btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
.form-note { font-size: 0.78rem; color: var(--text-muted); margin-top: 1rem; text-align: center; }
.form-error-banner { background: #fed7d7; color: #c53030; padding: 0.75rem 1rem; border-radius: 2px; font-size: 0.88rem; margin-top: 1rem; }
/* Success state */
.form-success {
  text-align: center; padding: 3rem 1rem;
}
.success-icon {
  width: 72px; height: 72px; border-radius: 50%;
  background: rgba(72,187,120,0.15);
  color: #38a169; font-size: 2rem;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1.5rem;
}
.form-success h3 { font-family: 'Playfair Display', serif; font-size: 1.75rem; color: var(--navy); margin-bottom: 0.75rem; }
.form-success p   { color: var(--text-muted); line-height: 1.75; }
@media (max-width: 900px) {
  .contact-grid { grid-template-columns: 1fr; gap: 3rem; }
  .form-row { grid-template-columns: 1fr; }
  .contact-form-wrap { padding: 2rem; }
}
</style>

