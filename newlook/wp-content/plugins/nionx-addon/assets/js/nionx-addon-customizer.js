(function ($) {
  "use strict";
  $(document).ready(function () {
    $('[id*="-nionx_"] .customize-control-select select').each(function () {
      $(this).select2();
    });
  });
})(jQuery);
