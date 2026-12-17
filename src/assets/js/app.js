/*!
 * Book Management System - small UI behaviours
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * 1. Confirmation prompt: any <form data-confirm="message"> asks the user
 *    to confirm before it is submitted (used by the Delete button).
 * 2. Moves keyboard focus to the error summary when the server returned errors.
 */
(function () {
  'use strict';

  document.addEventListener('submit', function (event) {
    var form = event.target;
    var message = form.getAttribute && form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
      event.preventDefault();
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    var summary = document.querySelector('.error-summary:not([hidden])');
    if (summary) summary.focus();
  });
})();
