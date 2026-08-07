(function () {
  var nextScrollKey = 'itr-wizard-scroll-next';

  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback, { once: true });
      return;
    }

    callback();
  }

  function findField(name) {
    if (!name) {
      return null;
    }

    if (window.CSS && typeof window.CSS.escape === 'function') {
      var escaped = window.CSS.escape(name);
      return document.querySelector('[name="' + escaped + '"]')
        || document.querySelector('[name="' + escaped + '[]"]');
    }

    return document.querySelector('[name="' + name + '"]')
      || document.querySelector('[name="' + name + '[]"]');
  }

  function applyFieldError(field, message) {
    if (!field) {
      return;
    }

    field.classList.add('is-invalid', 'itr-field-highlight');
    field.setAttribute('aria-invalid', 'true');

    var hintId = field.id ? field.id + '-error' : '';
    var existing = field.parentElement && field.parentElement.parentElement
      ? field.parentElement.parentElement.querySelector('.field-error')
      : null;

    if (!existing) {
      existing = document.createElement('div');
      existing.className = 'field-error';
      if (field.parentElement && field.parentElement.parentElement) {
        field.parentElement.parentElement.appendChild(existing);
      } else if (field.parentElement) {
        field.parentElement.appendChild(existing);
      }
    }

    if (hintId) {
      existing.id = hintId;
      field.setAttribute('aria-describedby', hintId);
    }

    if (message) {
      existing.textContent = message;
    }
  }

  function enhanceErrorSummary() {
    var summary = document.querySelector('[data-itr-error-summary]');
    if (!summary) {
      return;
    }

    var errorMap = {};
    try {
      errorMap = JSON.parse(summary.getAttribute('data-error-map') || '{}');
    } catch (error) {
      errorMap = {};
    }

    var firstField = null;
    Object.keys(errorMap).forEach(function (name) {
      var field = findField(name);
      if (!field) {
        return;
      }

      applyFieldError(field, errorMap[name]);
      if (!firstField) {
        firstField = field;
      }
    });

    if (firstField) {
      summary.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      window.setTimeout(function () {
        firstField.focus({ preventScroll: true });
      }, 120);
    }
  }

  function enhanceSubmitButtons() {
    document.querySelectorAll('.wizard-container form').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        try {
          window.sessionStorage.setItem(nextScrollKey, '1');
        } catch (error) {
          // Ignore storage issues and preserve default navigation.
        }

        var submitter = event.submitter || form.querySelector('button[type="submit"]');
        if (!submitter || submitter.dataset.loadingApplied === '1') {
          return;
        }

        submitter.dataset.loadingApplied = '1';
        submitter.dataset.originalHtml = submitter.innerHTML;
        submitter.disabled = true;
        submitter.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Saving';
      });
    });
  }

  function syncStepperMetrics() {
    var stepper = document.querySelector('[data-itr-stepper]');
    if (!stepper) {
      return;
    }

    document.documentElement.style.setProperty('--itr-stepper-height', stepper.offsetHeight + 'px');
  }

  function centerCurrentStep() {
    var currentStep = document.querySelector('[data-itr-current-step]');
    if (!currentStep || typeof currentStep.scrollIntoView !== 'function') {
      return;
    }

    currentStep.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
  }

  function rememberNavigationLinks() {
    document.querySelectorAll('.itr-actions a[href]').forEach(function (link) {
      link.addEventListener('click', function () {
        try {
          window.sessionStorage.setItem(nextScrollKey, '1');
        } catch (error) {
          // Ignore storage issues and preserve default navigation.
        }
      });
    });
  }

  function restoreWizardPosition() {
    try {
      if (window.sessionStorage.getItem(nextScrollKey) !== '1') {
        return;
      }
      window.sessionStorage.removeItem(nextScrollKey);
    } catch (error) {
      return;
    }

    var stepper = document.querySelector('[data-itr-stepper]');
    var formShell = document.querySelector('.wizard-container');
    if (!stepper || !formShell) {
      return;
    }

    var top = window.pageYOffset + formShell.getBoundingClientRect().top - stepper.offsetHeight - 12;
    window.scrollTo({ top: Math.max(top, 0), behavior: 'auto' });
  }

  onReady(function () {
    if (!document.querySelector('.itr-stepper-shell')) {
      return;
    }

    syncStepperMetrics();
    restoreWizardPosition();
    enhanceErrorSummary();
    enhanceSubmitButtons();
    rememberNavigationLinks();
    window.setTimeout(centerCurrentStep, 60);
    window.addEventListener('resize', syncStepperMetrics);
  });
})();