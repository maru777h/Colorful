export function problems() {
  jQuery(function ($) {
    $("[data-target]").hover(
      // 1. マウスが乗った時（mouseenter）
      function () {
        const target = $(this).data("target");
        $(`[data-target="${target}"]`).addClass("is-active");
      },
      // 2. マウスが離れた時（mouseleave）
      function () {
        const target = $(this).data("target");
        $(`[data-target="${target}"]`).removeClass("is-active");
      },
    );
  });
}
