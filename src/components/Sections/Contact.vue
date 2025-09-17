<template>
  <section id="contact" class="color-section">
    <div class="container pb-5 pb-lg-3">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <div class="section-heading">
            <h2>Get in Touch</h2>
          </div>
        </div>

        <div class="col-lg-8 offset-lg-2 mb-4 text-center">
          <p class="lead mb-0">
            Questions about <strong>tickets</strong>, <strong>partnerships</strong>, <strong>vendors</strong>, or <strong>schools</strong>?
            We’re here to help make your <em>Chacho Kidz Experience 2025 — Mountain of Love</em> unforgettable.
          </p>
        </div>

        <!-- Left: contact info -->
        <div class="col-lg-4 text-center">
          <h4>Contact Information</h4>

          <div class="contact-info">
            <p class="mb-2">
              <i class="flaticon-back"></i>
              <a href="mailto:hello@chachokidz.com" aria-label="Email hello at chacho kidz">hello@chachokidz.com</a>
            </p>
            <p class="mb-2">
              <i class="fa fa-briefcase margin-icon"></i>
              Partnerships: <a href="mailto:daisy.rono@chachokidz.com">daisy.rono@chachokidz.com</a>
            </p>
            <p class="mb-2">
              <i class="fa fa-phone margin-icon"></i>
              <a href="tel:+254700000000" aria-label="Call Chacho Kidz">+254&nbsp;700&nbsp;000&nbsp;000</a>
            </p>
            <p class="mb-3">
              <i class="fa fa-whatsapp margin-icon"></i>
              <a
                  href="https://wa.me/254700000000?text=Hi%20Chacho%20Kidz!%20I%27d%20like%20to%20learn%20more%20about%20the%20Experience%202025."
                  target="_blank" rel="noopener"
              >Chat on WhatsApp</a>
            </p>
          </div>

          <p class="mb-1"><strong>Venue:</strong> Ulinzi Sports Complex, Nairobi</p>
          <p class="mb-3">Event date: <strong>Sat, 8 Nov 2025</strong></p>

          <!-- Map (responsive embed fallback for your old #map-canvas) -->
          <div class="ratio ratio-4x3 rounded shadow-sm mb-4">
            <iframe
                title="Ulinzi Sports Complex Map"
                src="https://www.google.com/maps?q=Ulinzi%20Sports%20Complex,%20Nairobi&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                style="border:0;width:100%;height:100%;"
            ></iframe>
          </div>
        </div>

        <!-- Right: form -->
        <div class="col-lg-7 offset-lg-1">
          <h4>Contact Form</h4>

          <!-- status area (for Netlify success/error redirects you can also use a thank-you page) -->
          <div id="contact_results" class="sr-only" aria-live="polite"></div>

          <!-- Keep #contact_form wrapper for theme scripts, but put a real Netlify form inside -->
          <div id="contact_form">
            <form
                name="contact"
                method="POST"
                action="/"
                data-netlify="true"
                netlify-honeypot="bot-field"
                data-netlify-recaptcha="true"
                class="needs-validation"
                novalidate
            >
              <!-- Hidden form-name (required by Netlify) -->
              <input type="hidden" name="form-name" value="contact" />
              <!-- Honeypot -->
              <div style="display:none;">
                <label>Don’t fill this out: <input name="bot-field" /></label>
              </div>

              <div class="row g-3 form-group">
                <div class="col-md-6">
                  <label for="name" class="visually-hidden">Name</label>
                  <input
                      id="name"
                      name="name"
                      type="text"
                      class="form-control input-field"
                      placeholder="Full Name"
                      autocomplete="name"
                      required
                  />
                </div>

                <div class="col-md-6">
                  <label for="email" class="visually-hidden">Email</label>
                  <input
                      id="email"
                      name="email"
                      type="email"
                      class="form-control input-field"
                      placeholder="Email"
                      autocomplete="email"
                      required
                  />
                </div>

                <div class="col-md-6">
                  <label for="phone" class="visually-hidden">Phone</label>
                  <input
                      id="phone"
                      name="phone"
                      type="tel"
                      inputmode="tel"
                      class="form-control input-field"
                      placeholder="Phone (optional)"
                      autocomplete="tel"
                  />
                </div>

                <div class="col-md-6">
                  <label for="reason" class="visually-hidden">Reason</label>
                  <select id="reason" name="reason" class="form-control input-field" required>
                    <option value="" disabled selected>Reason for contacting</option>
                    <option>Tickets</option>
                    <option>Partnerships / Sponsorship</option>
                    <option>Vendors / Exhibitors</option>
                    <option>Schools / Groups</option>
                    <option>Press / Media</option>
                    <option>Other</option>
                  </select>
                </div>

                <div class="col-12">
                  <label for="subject" class="visually-hidden">Subject</label>
                  <input
                      id="subject"
                      name="subject"
                      type="text"
                      class="form-control input-field"
                      placeholder="Subject"
                      required
                  />
                </div>

                <div class="col-12">
                  <label for="message" class="visually-hidden">Message</label>
                  <textarea
                      id="message"
                      name="message"
                      class="textarea-field form-control"
                      rows="4"
                      placeholder="Enter your message"
                      required
                  ></textarea>
                </div>

                <div class="col-12 d-flex align-items-center gap-2">
                  <input id="consent" name="consent" type="checkbox" required />
                  <label for="consent" class="m-0">
                    I agree to be contacted about Chacho Kidz Experience 2025.
                  </label>
                </div>

                <!-- Netlify reCAPTCHA (optional but helps) -->
                <div class="col-12">
                  <div data-netlify-recaptcha="true"></div>
                </div>

                <div class="col-12">
                  <button type="submit" id="submit_btn" value="Submit" class="btn mx-auto">
                    Submit
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div id="error-message" class="mt-3" role="status" aria-live="polite"></div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
</script>