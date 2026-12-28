/**
 * RITWIK SACHDEVA PORTFOLIO - FORMS HANDLER
 * Validates all page forms, posts to submit-enquiry.php -> MySQL `enquiries`,
 * and renders genuine success or error feedback without false success fallbacks.
 */
(function () {
  'use strict';

  function resolveSubmitUrl() {
    try {
      const s = document.currentScript || document.querySelector('script[src*="js/forms.js"]');
      if (s && s.src) {
        return new URL('../submit-enquiry.php', s.src).toString();
      }
    } catch (e) { /* fallback below */ }
    return 'submit-enquiry.php';
  }

  const SUBMIT_URL = resolveSubmitUrl();

  document.addEventListener('DOMContentLoaded', () => {
    prefillServiceFromUrl();
    initManagedForms();
  });

  function prefillServiceFromUrl() {
    const params = new URLSearchParams(window.location.search);
    const serviceParam = params.get('service');
    if (!serviceParam) return;

    const selectEl = document.getElementById('contact-service');
    if (!selectEl) return;

    const normalized = serviceParam.trim().toLowerCase();
    Array.from(selectEl.options).forEach((opt) => {
      if (opt.value.toLowerCase() === normalized || opt.textContent.trim().toLowerCase() === normalized) {
        selectEl.value = opt.value;
      }
    });
  }

  function initManagedForms() {
    const forms = document.querySelectorAll('form[data-portfolio-form]');
    forms.forEach((form) => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        handleFormSubmit(form);
      });

      form.querySelectorAll('.form-control').forEach((input) => {
        input.addEventListener('input', () => clearFieldError(input));
      });
    });
  }

  function validateField(field) {
    const value = field.value.trim();
    const isRequired = field.hasAttribute('required');
    const type = field.getAttribute('type') || field.tagName.toLowerCase();

    if (isRequired && !value) {
      return 'This field is required.';
    }

    if (value && type === 'email') {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        return 'Please enter a valid email address.';
      }
    }

    if (value && type === 'tel') {
      const digits = value.replace(/\D/g, '');
      if (digits.length < 7 || digits.length > 15) {
        return 'Please enter a valid phone number (7-15 digits).';
      }
    }

    return '';
  }

  function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const errorEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errorEl) {
      errorEl.textContent = message;
      errorEl.classList.add('is-visible');
    }
  }

  function clearFieldError(field) {
    field.classList.remove('is-invalid');
    const errorEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errorEl) {
      errorEl.textContent = '';
      errorEl.classList.remove('is-visible');
    }
  }

  function ensureFeedbackEl(form) {
    let feedback = form.querySelector('.form-feedback');
    if (!feedback) {
      feedback = document.createElement('div');
      feedback.className = 'form-feedback';
      feedback.setAttribute('aria-live', 'polite');
      form.appendChild(feedback);
    }
    return feedback;
  }

  function deriveSourceForm(form) {
    const pathLower = (window.location.pathname || '').toLowerCase();
    const explicit = form.getAttribute('data-portfolio-form') || 'main';
    if (pathLower.includes('contact')) return 'contact_page';
    if (pathLower.includes('projects')) return 'project_enquiry';
    if (pathLower.includes('best-digital-marketing-consultant')) return 'brand_strategy_enquiry';
    if (pathLower.includes('services') || pathLower.includes('-in-delhi')) return 'service_enquiry';
    return explicit;
  }

  async function handleFormSubmit(form) {
    if (form.dataset.submitting === '1') return;

    const fields = Array.from(form.querySelectorAll('.form-control'));
    const feedback = ensureFeedbackEl(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    let firstInvalid = null;
    let hasErrors = false;

    fields.forEach((field) => {
      const err = validateField(field);
      if (err) {
        hasErrors = true;
        showFieldError(field, err);
        if (!firstInvalid) firstInvalid = field;
      } else {
        clearFieldError(field);
      }
    });

    if (hasErrors) {
      feedback.className = 'form-feedback is-error';
      feedback.textContent = 'Please check the highlighted fields before submitting.';
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    const formData = new FormData(form);
    const name = (formData.get('name') || '').toString().trim();
    formData.set('source_form', deriveSourceForm(form));
    formData.set('page_url', window.location.pathname || '');

    const origBtnText = submitBtn ? submitBtn.textContent : '';
    form.dataset.submitting = '1';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending...';
    }
    feedback.className = 'form-feedback';
    feedback.textContent = '';

    try {
      const res = await fetch(SUBMIT_URL, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      const contentType = res.headers.get('content-type') || '';
      if (!contentType.includes('application/json')) {
        throw new Error('Unexpected server response.');
      }
      const data = await res.json();
      if (res.ok && data && data.ok === true) {
        feedback.className = 'form-feedback is-success';
        feedback.innerHTML =
          `Thank you, <strong>${escapeHtml(name)}</strong>! Your enquiry has been saved and Ritwik&rsquo;s team will get back to you shortly.`;
        form.reset();
      } else {
        feedback.className = 'form-feedback is-error';
        feedback.textContent = (data && data.message)
          ? data.message
          : 'Unable to save your enquiry right now. Please try again.';
      }
    } catch (err) {
      feedback.className = 'form-feedback is-error';
      feedback.textContent = 'Unable to connect to the server to save your enquiry. Please try again in a moment.';
    } finally {
      delete form.dataset.submitting;
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = origBtnText;
      }
    }
  }

  function escapeHtml(str) {
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  window.PortfolioForms = {
    validateField,
    showFieldError,
    clearFieldError,
    handleFormSubmit
  };
})();
