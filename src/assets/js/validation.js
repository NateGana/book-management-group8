/*!
 * Book Management System - client-side form validation
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 * Branch: feature/form-validation
 *
 * Works on any <form data-validate-form novalidate>.
 * Reads the normal HTML attributes: required, minlength, maxlength, min, max.
 * Extra rule: data-rule="isbn" (ISBN-10 / ISBN-13 with check digit).
 *
 * NOTE: this only improves the user experience. The PHP code must still
 * validate every value on the server (prepared statements + checks).
 */
(function () {
  'use strict';

  /* ---------- ISBN helpers ---------- */

  function cleanIsbn(value) {
    return value.replace(/[\s-]/g, '').toUpperCase();
  }

  function isValidIsbn10(digits) {
    if (!/^\d{9}[\dX]$/.test(digits)) return false;
    var sum = 0;
    for (var i = 0; i < 10; i++) {
      var ch = digits.charAt(i);
      sum += (10 - i) * (ch === 'X' ? 10 : parseInt(ch, 10));
    }
    return sum % 11 === 0;
  }

  function isValidIsbn13(digits) {
    if (!/^\d{13}$/.test(digits)) return false;
    var sum = 0;
    for (var i = 0; i < 13; i++) {
      sum += parseInt(digits.charAt(i), 10) * (i % 2 === 0 ? 1 : 3);
    }
    return sum % 10 === 0;
  }

  function isValidIsbn(value) {
    var digits = cleanIsbn(value);
    return digits.length === 10 ? isValidIsbn10(digits) : isValidIsbn13(digits);
  }

  /* ---------- Field helpers ---------- */

  function labelFor(field) {
    var label = field.form.querySelector('label[for="' + field.id + '"]');
    if (!label) return field.name || 'This field';
    // Take the visible text, drop the required asterisk.
    return label.textContent.replace('*', '').replace(/\s+/g, ' ').trim();
  }

  function errorBox(field) {
    return document.getElementById(field.id + '-error');
  }

  /** Returns an error message, or '' when the field is valid. */
  function validateField(field) {
    var name = labelFor(field);
    var isSelect = field.tagName === 'SELECT';
    var value = isSelect ? field.value : field.value.trim();

    if (field.required && value === '') {
      return isSelect ? 'Select a ' + name.toLowerCase() + '.' : name + ' is required.';
    }
    if (field.validity && field.validity.badInput) {
      return name + ' must be a whole number.';
    }
    if (value === '') return ''; // optional and empty: nothing more to check

    var minLen = field.getAttribute('minlength');
    var maxLen = field.getAttribute('maxlength');
    if (minLen && value.length < parseInt(minLen, 10)) {
      return name + ' must be at least ' + minLen + ' characters.';
    }
    if (maxLen && value.length > parseInt(maxLen, 10)) {
      return name + ' must be ' + maxLen + ' characters or fewer.';
    }

    if (field.type === 'number') {
      if (!/^-?\d+$/.test(value)) return name + ' must be a whole number.';
      var num = parseInt(value, 10);
      var min = field.getAttribute('min');
      var max = field.getAttribute('max');
      if (min !== null && max !== null && (num < +min || num > +max)) {
        return name + ' must be between ' + min + ' and ' + max + '.';
      }
      if (min !== null && num < +min) return name + ' must be ' + min + ' or more.';
      if (max !== null && num > +max) return name + ' must be ' + max + ' or less.';
    }

    if (field.getAttribute('data-rule') === 'isbn' && !isValidIsbn(value)) {
      return 'Enter a valid ISBN-10 or ISBN-13, for example 978-0-13-468599-1.';
    }
    return '';
  }

  function showError(field, message) {
    var box = errorBox(field);
    field.setAttribute('aria-invalid', 'true');
    if (box) {
      box.textContent = message;
      box.hidden = false;
    }
  }

  function clearError(field) {
    var box = errorBox(field);
    field.setAttribute('aria-invalid', 'false');
    if (box) {
      box.textContent = '';
      box.hidden = true;
    }
  }

  function checkField(field) {
    var message = validateField(field);
    if (message) showError(field, message);
    else clearError(field);
    return message;
  }

  /* ---------- Error summary ---------- */

  function fillSummary(form, problems) {
    var summary = form.parentNode.querySelector('.error-summary');
    if (!summary) return;
    if (!problems.length) {
      summary.hidden = true;
      summary.innerHTML = '';
      return;
    }
    var heading = document.createElement('h2');
    heading.textContent = 'Please fix the following';
    var list = document.createElement('ul');
    problems.forEach(function (p) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + p.field.id;
      a.textContent = p.message;
      a.addEventListener('click', function (ev) {
        ev.preventDefault();
        p.field.focus();
      });
      li.appendChild(a);
      list.appendChild(li);
    });
    summary.innerHTML = '';
    summary.appendChild(heading);
    summary.appendChild(list);
    summary.hidden = false;
  }

  /* ---------- Wire up each form ---------- */

  function setup(form) {
    var fields = Array.prototype.slice.call(
      form.querySelectorAll('input:not([type="hidden"]), select, textarea')
    );

    // When the user presses the submit button, skip the blur check. Otherwise the
    // error text appears, the button moves down, and the click is lost.
    var pressingSubmit = false;
    var submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
      var press = function () {
        pressingSubmit = true;
        setTimeout(function () { pressingSubmit = false; }, 400);
      };
      submitButton.addEventListener('mousedown', press);
      submitButton.addEventListener('touchstart', press, { passive: true });
    }

    fields.forEach(function (field) {
      // Check a field once the user leaves it; re-check live after it was flagged.
      field.addEventListener('blur', function () {
        if (pressingSubmit) return;
        if (field.value !== '' || field.getAttribute('aria-invalid') === 'true') {
          checkField(field);
        }
      });
      var live = function () {
        if (field.getAttribute('aria-invalid') === 'true') checkField(field);
      };
      field.addEventListener('input', live);
      field.addEventListener('change', live);
    });

    form.addEventListener('submit', function (event) {
      var problems = [];
      fields.forEach(function (field) {
        var message = checkField(field);
        if (message) problems.push({ field: field, message: message });
      });

      if (problems.length) {
        event.preventDefault();
        fillSummary(form, problems);
        problems[0].field.focus();
        return;
      }

      fillSummary(form, []);
      // Trim stray spaces, then block double submits.
      fields.forEach(function (field) {
        if (field.tagName !== 'SELECT' && typeof field.value === 'string') {
          field.value = field.value.trim();
        }
      });
      var button = form.querySelector('button[type="submit"]');
      if (button) {
        setTimeout(function () { button.disabled = true; }, 0);
      }
    });
  }

  // Re-enable the button if the user comes back with the browser's Back button.
  window.addEventListener('pageshow', function () {
    var buttons = document.querySelectorAll('form[data-validate-form] button[type="submit"]');
    Array.prototype.forEach.call(buttons, function (b) { b.disabled = false; });
  });

  document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('form[data-validate-form]');
    Array.prototype.forEach.call(forms, setup);
  });

  // Exposed for testing in the browser console / unit tests.
  window.BookValidation = { isValidIsbn: isValidIsbn };
})();
