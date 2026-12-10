// Budget Tracker - client-side behaviour (menu, validation, confirmations)
document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () { nav.classList.toggle('open'); });
  }

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!validateForm(form)) { e.preventDefault(); }
    });
    form.querySelectorAll('input').forEach(function (input) {
      input.addEventListener('blur', function () { validateField(input, form); });
    });
  });

  function validateForm(form) {
    var ok = true, first = null;
    form.querySelectorAll('input, select').forEach(function (el) {
      if (!validateField(el, form)) { ok = false; first = first || el; }
    });
    if (first) { first.focus(); }
    return ok;
  }

  function validateField(el, form) {
    if (el.type === 'hidden' || el.type === 'radio' || el.type === 'checkbox') { return true; }
    var value = el.value.trim(), msg = '';
    if (el.required && value === '') {
      msg = 'This field is required.';
    } else if (el.type === 'email' && value !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
      msg = 'Enter a valid email address.';
    } else if (el.dataset.rule === 'password' && value !== '' && (value.length < 8 || !/\d/.test(value) || !/[A-Za-z]/.test(value))) {
      msg = 'Use at least 8 characters with a letter and a number.';
    } else if (el.dataset.match && value !== form.elements[el.dataset.match].value) {
      msg = 'Passwords do not match.';
    } else if (el.type === 'number' && value !== '' && (isNaN(Number(value)) || Number(value) <= 0)) {
      msg = 'Enter a number greater than 0.';
    }
    showError(el, msg);
    return msg === '';
  }

  // Every validated field gets a permanent message slot, so showing/hiding an error never moves
  // the layout (a shift between mousedown and mouseup used to swallow the click on "Submit").
  document.querySelectorAll('form[data-validate] .field').forEach(function (field) {
    var input = field.querySelector('input, select');
    if (!input || input.type === 'radio') { return; }
    var box = document.createElement('span');
    box.className = 'error-msg';
    box.id = (input.id || input.name) + '-error';
    box.setAttribute('aria-live', 'polite');
    field.appendChild(box);
    input.setAttribute('aria-describedby', box.id);
  });

  function showError(el, msg) {
    var field = el.closest('.field');
    var box = field && field.querySelector('.error-msg');
    if (!box) { return; }
    box.textContent = msg;
    field.classList.toggle('has-error', msg !== '');
    el.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }
});
