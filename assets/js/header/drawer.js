export function drawer() {
  const jsDrawer = jQuery("#js-header");
  const jsToggleButton = jQuery("#js-header-toggle");

  // フォーカス可能な要素のリスト
  const focusableSelectors ='a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, object, embed, [tabindex="0"], [contenteditable]';

  // バーガーボタンを押すと、ドロワーを開閉する
  jQuery("#js-header-toggle").on("click", function (e) {
    e.preventDefault();
    jQuery("#js-header-toggle").toggleClass("is-checked");
    jQuery("#js-header-overlay").toggleClass("is-checked");
    jQuery("#js-drawer").slideToggle();
    jQuery("body").toggleClass("is-fixed");

    // ドロワーが開いている時、最後の要素(=バーガーボタン)にフォーカス
    if (jsToggleButton.hasClass("is-checked")) {
      setTimeout(function() {
        jsDrawer.find(focusableSelectors).last().focus();
      }, 350);
    }
  });

  // キーボードイベントの監視
  jsDrawer.on("keydown", function (e) {
    // ドロワーが開いていない時は、何もしない
    if (!jQuery("#js-header-toggle").hasClass("is-checked")) {
        return;
      }

    // Tabキー以外は無視
    if (e.key !== "Tab" && e.keyCode !== 9) return;

    const jsFocusableElements = jsDrawer.find(focusableSelectors);
    const jsFirstElement = jsFocusableElements.first();
    const jsLastElement = jsFocusableElements.last();

    if (e.shiftKey) {
      // Shift + Tab：最初の要素で押したら最後の要素へ
      if (document.activeElement === jsFirstElement[0]) {
        jsLastElement.focus();
        e.preventDefault();
      }
    } else {
      // Tab：最後の要素で押したら最初の要素へ
      if (document.activeElement === jsLastElement[0]) {
        jsFirstElement.focus();
        e.preventDefault();
      }
    }
  });

  // ドロワー内のリンクがクリックされたら、ドロワーを閉じる
  const mqSp = window.matchMedia("(min-width: 1023px)");

  jQuery('#js-drawer a[href^="#"]').on("click", function () {
    if (!mqSp.matches) {
    jQuery("#js-header-toggle").removeClass("is-checked");
    jQuery("#js-header-overlay").removeClass("is-checked");
    jQuery("#js-drawer").slideUp();
    jQuery("body").removeClass("is-fixed");
    }
  });

  // ドロワーの背景を押したら閉じる
  jQuery("#js-header-overlay").on("click", function (e) {
    e.preventDefault();
    jQuery("#js-header-toggle").removeClass("is-checked");
    jQuery("#js-header-overlay").removeClass("is-checked");
    jQuery("#js-drawer").slideUp();
    jQuery("body").removeClass("is-fixed");
  });

  // 1024px以上では#js-drawerのインラインdisplayを消す
  const mqPc = window.matchMedia("(min-width: 1024px)");

  mqPc.addEventListener("change", function (e) {
    if (e.matches) {
      // jQuery("#js-drawer").slideUp();
      jQuery("#js-drawer").removeAttr("style");
      jQuery("#js-header-overlay").removeClass("is-checked");
      jQuery("body").removeClass("is-fixed");
      jQuery("#js-header-toggle").removeClass("is-checked");
    }
  });

  // Escキーで閉じる
  jQuery(document).on("keydown", function (e) {
    if (e.key === "Escape") {
      if (jQuery("#js-header-toggle").hasClass("is-checked")) {
        jQuery("#js-header-toggle").removeClass("is-checked");
        jQuery("#js-header-overlay").removeClass("is-checked");
        jQuery("#js-drawer").slideUp();
        jQuery("body").removeClass("is-fixed");

        jQuery(document).off("keydown", trapFocus);
      }
    }
  });
}