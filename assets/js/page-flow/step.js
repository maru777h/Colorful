export function pageFlowStep() {
  const mqSp = window.matchMedia("(max-width: 1023px)");

  // PC：先頭に来たら、3枚とも表示
  const observeGroup = () => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const cards = entry.target.querySelectorAll(
              ".js-step-card"
            );

            cards.forEach((card) => {
              card.classList.add("is-active");
            });

            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -20% 0px" }
    );

    const list = document.getElementById("js-step-list");
    if (list) observer.observe(list);
  };

  // SP・TB：スクロールごとに1枚ずつに表示
  const observeEach = () => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const card = entry.target.querySelector(
              ".js-step-card"
            );
            if (card) card.classList.add("is-active");

            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -10% 0px" }
    );

    document
      .querySelectorAll(".js-step-item")
      .forEach((item) => observer.observe(item));
  };

  if (mqSp.matches) {
    observeEach();
  } else {
    observeGroup();
  }
}
