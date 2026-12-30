<?php
/**
 * Reusable Vertical Hero Lead Inquiry Form for Service Pages
 * Expects $heroServiceName (string) to be set before include.
 */
$selectedService = $heroServiceName ?? 'Digital Marketing';
$serviceOptions = [
    'E-Commerce Management',
    'Graphic Design & Branding',
    'Performance Marketing',
    'PPC & Google Ads',
    'Product Shoot & Photography',
    'SEO Services',
    'SMO Services',
    'Social Media Marketing',
    'Video Editing',
    'Digital Marketing Consulting',
    'Website Designing',
];
?>
<div class="sr-form-card reveal">
  <div class="sr-form-head">
    <h3>Request a Consultation</h3>
    <p>Share your requirements and get a tailored strategy.</p>
  </div>
  <form class="sr-form" id="serviceHeroForm" action="submit-enquiry.php" method="POST" novalidate>
    <input type="hidden" name="source_form" value="service-hero">
    <div class="sr-field">
      <label for="sr-name">Full Name *</label>
      <input id="sr-name" type="text" name="name" placeholder="Enter your full name" required autocomplete="name">
    </div>
    <div class="sr-field">
      <label for="sr-email">Email Address *</label>
      <input id="sr-email" type="email" name="email" placeholder="you@company.com" required autocomplete="email">
    </div>
    <div class="sr-field">
      <label for="sr-phone">Contact Number *</label>
      <input id="sr-phone" type="tel" name="phone" placeholder="+91 98XXXXXXXX" required autocomplete="tel">
    </div>
    <div class="sr-field">
      <label for="sr-service">Service Interested In</label>
      <select id="sr-service" name="service">
        <?php foreach ($serviceOptions as $opt): ?>
          <option value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>"<?= $opt === $selectedService ? ' selected' : '' ?>>
            <?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sr-field">
      <label for="sr-message">Message / Requirements</label>
      <textarea id="sr-message" name="message" rows="3" placeholder="Briefly describe your goals or project requirements"></textarea>
    </div>
    <button type="submit" class="sr-btn-primary sr-form-submit" id="srFormSubmitBtn">Submit Inquiry</button>
    <p class="sr-form-status" id="srFormStatus" aria-live="polite"></p>
  </form>
</div>
<script>
(function () {
  var form = document.getElementById('serviceHeroForm');
  if (!form) return;
  var btn = document.getElementById('srFormSubmitBtn');
  var status = document.getElementById('srFormStatus');
  var submitting = false;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (submitting) return;

    var name = form.querySelector('#sr-name').value.trim();
    var email = form.querySelector('#sr-email').value.trim();
    var phone = form.querySelector('#sr-phone').value.trim();

    status.className = 'sr-form-status';
    if (!name || !email || !phone) {
      status.className = 'sr-form-status is-error';
      status.textContent = 'Please fill in your name, email address, and contact number.';
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      status.className = 'sr-form-status is-error';
      status.textContent = 'Please enter a valid email address.';
      return;
    }
    if (phone.replace(/\D/g, '').length < 7) {
      status.className = 'sr-form-status is-error';
      status.textContent = 'Please enter a valid contact number.';
      return;
    }

    submitting = true;
    btn.disabled = true;
    btn.textContent = 'Submitting...';
    status.textContent = '';

    fetch(form.getAttribute('action'), {
      method: 'POST',
      body: new FormData(form)
    })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data && data.ok) {
          status.className = 'sr-form-status is-success';
          status.textContent = data.message || 'Thank you! Your inquiry has been submitted.';
          form.reset();
        } else {
          status.className = 'sr-form-status is-error';
          status.textContent = (data && data.message) ? data.message : 'Unable to submit inquiry. Please try again.';
        }
      })
      .catch(function () {
        status.className = 'sr-form-status is-error';
        status.textContent = 'Network error. Please try again.';
      })
      .finally(function () {
        submitting = false;
        btn.disabled = false;
        btn.textContent = 'Submit Inquiry';
      });
  });
})();
</script>
