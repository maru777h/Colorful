// ------------------------------------
//  ! features:水平一回転アニメーション
// ------------------------------------

export function features() {
  jQuery(function () {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            jQuery(entry.target).addClass("is-active");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -40% 0px" }, // 40%で発火、cssでデュレイ管理
    );

    const targets = document.querySelectorAll(".js-top-features__card");
    targets.forEach((target) => observer.observe(target));
  });
}
