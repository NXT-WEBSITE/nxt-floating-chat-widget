(function ($) {
  'use strict';

  $(function () {
    // Click tracking (optional)
    if (typeof NXTFCW !== 'undefined' && NXTFCW.tracking) {
      var $btn = $('#' + NXTFCW.buttonId);
      if ($btn.length) {
        $btn.on('click', function () {
          // Fire-and-forget; user still opens WhatsApp in new tab
          $.post(NXTFCW.ajax_url, {
            action: 'nxtfcw_track_click',
            nonce: NXTFCW.nonce
          });
        });
      }
    }
  });

})(jQuery);
