/**
 * WCR Theme Main JS
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ---------------------------
       Mobile Hamburger Menu
    --------------------------- */
    var hamburger = document.getElementById('wcr-hamburger');
    var navLinks = document.getElementById('wcr-nav-links');

    if (hamburger && navLinks) {
      hamburger.addEventListener('click', function () {
        var isOpen = navLinks.classList.toggle('open');
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });

      // Close menu when clicking outside
      document.addEventListener('click', function (e) {
        if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {
          navLinks.classList.remove('open');
          hamburger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    /* ---------------------------
       Newsletter AJAX Submit
    --------------------------- */
    var newsletterForm = document.getElementById('wcr-newsletter-form');

    if (newsletterForm && typeof wcr_ajax !== 'undefined') {
      newsletterForm.addEventListener('submit', function (e) {
        e.preventDefault();

        var emailInput = newsletterForm.querySelector('input[name="email"]');
        var messageEl = newsletterForm.parentElement.querySelector('.wcr-newsletter-message');
        var submitBtn = newsletterForm.querySelector('button[type="submit"]');
        var email = emailInput.value.trim();

        if (!email) return;

        submitBtn.disabled = true;
        submitBtn.textContent = '...';

        var formData = new FormData();
        formData.append('action', 'wcr_newsletter');
        formData.append('nonce', wcr_ajax.nonce);
        formData.append('email', email);

        fetch(wcr_ajax.ajax_url, {
          method: 'POST',
          credentials: 'same-origin',
          body: formData,
        })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (messageEl) {
              messageEl.textContent = data.data && data.data.message ? data.data.message : '';
              messageEl.style.color = data.success ? '#d4f4dd' : '#ffd6d6';
            }
            if (data.success) {
              newsletterForm.reset();
            }
          })
          .catch(function () {
            if (messageEl) {
              messageEl.textContent = 'Terjadi kesalahan. Coba lagi.';
              messageEl.style.color = '#ffd6d6';
            }
          })
          .finally(function () {
            submitBtn.disabled = false;
            submitBtn.textContent = 'SUBMIT';
          });
      });
    }

  });
})();
