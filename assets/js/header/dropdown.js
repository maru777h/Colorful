export function dropdown() {
  jQuery(".js-dropdown")
    .focus(function() {
      jQuery(this).siblings(".js-dropdown-sub-list").addClass("is-focused");
    })
    .blur(function () {
      jQuery(this).siblings(".js-dropdown-sub-list").removeClass("is-focused");
    });

  jQuery(".js-dropdown-sub-list a")
    .focus(function () {
      jQuery(this).parents(".js-dropdown-sub-list").addClass("is-focused");
    })
    .blur(function () {
      jQuery(this).parents(".js-dropdown-sub-list").removeClass("is-focused");
    });
}