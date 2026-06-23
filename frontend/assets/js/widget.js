(function () {
  'use strict';

  function initialize() {
    if (typeof NXTFCW === 'undefined') {
      return;
    }
    var button = document.getElementById(NXTFCW.buttonId);
    if (!button) {
      return;
    }
    button.addEventListener('click', function () {
      var data = new URLSearchParams({action: 'nxtfcw_track_click', nonce: NXTFCW.nonce});
      fetch(NXTFCW.ajaxUrl, {method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}, body: data.toString(), credentials: 'same-origin', keepalive: true}).catch(function () {});
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialize);
  } else {
    initialize();
  }
}());
