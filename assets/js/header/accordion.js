export function accordion() {
  jQuery(".js-accordion").on("click", function(e) {
    e.preventDefault();

    if(jQuery(this).parent().hasClass("is-open")) {
      jQuery(this).parent().removeClass("is-open");
      jQuery(this).next().slideUp();
    } else {
      jQuery(this).parent().addClass("is-open");
      jQuery(this).next().slideDown();
    }
  });
}