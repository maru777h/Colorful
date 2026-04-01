// ------------------------------------
//  top-flow:棒が伸びる
// ------------------------------------

export function flow() {
  jQuery(function () {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            // クラスを付与
            jQuery(entry.target).find(".js-top-flow__item").addClass("is-active");
            observer.unobserve(entry.target); // 1回動いたら監視を終了
          }
        });
      },
      { rootMargin: "0px 0px -60% 0px" }, // 60%で発火
    );

    const target = document.querySelector(".js-top-flow");
    if (target) observer.observe(target);
  });
}
