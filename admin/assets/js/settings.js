(function () {
  'use strict';

  function initialize() {
    var choices = document.querySelectorAll('input[name="nxtfcw_options[phone_source]"]');
    var customField = document.querySelector('.nxtfcw-custom-source-field');
    var cloudField = document.querySelector('.nxtfcw-cloud-source-field');

    function update() {
      var selected = document.querySelector('input[name="nxtfcw_options[phone_source]"]:checked');
      var cloud = selected && selected.value === 'nxt-cloud-chat';
      if (customField) {
        customField.hidden = cloud;
      }
      if (cloudField) {
        cloudField.hidden = !cloud;
      }
      choices.forEach(function (choice) {
        choice.closest('.nxtfcw-source-option').classList.toggle('is-selected', choice.checked);
      });
    }

    choices.forEach(function (choice) {
      choice.addEventListener('change', update);
    });
    update();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialize);
  } else {
    initialize();
  }
}());
