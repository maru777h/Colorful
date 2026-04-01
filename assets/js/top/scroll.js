export function scroll() {
  gsap.registerPlugin(ScrollTrigger);

  const initCommonLineAnimation = () => {
    //.js-scroll-sectionを監視
    const sections = document.querySelectorAll(".js-scroll-section");

    sections.forEach((section) => {
      // 💡 querySelectorAll、セクション内の全パスを取得
      const paths = section.querySelectorAll(".l-scroll-bg path");

      if (paths.length === 0) return;

      paths.forEach((path) => {
        const length = path.getTotalLength(); // 個別に長さを取得

        let maxProgress = 0;

        // 初期状態　　　　のセット
        gsap.set(path, {
          strokeDasharray: length,
          strokeDashoffset: length,
          opacity: 1,
        });

        gsap.to(path, {
          scrollTrigger: {
            trigger: section,
            start: "top 45%", //開始位置
            end: "+=500", //終了位置(スクロールpxで調整)
            scrub: 2.5,
            onUpdate: (self) => {
              if (self.progress > maxProgress) {
                maxProgress = self.progress;
                gsap.set(path, {
                  strokeDashoffset: length * (1 - maxProgress),
                });
              }
            },
          },
        });
      });
    });
  };

  initCommonLineAnimation();
}
