// ------------------------------------
//  ! loading
// ------------------------------------
export function loading() {
  //一回だけ--------------------------------------
  if (sessionStorage.getItem("visited")) {
    gsap.set(".loading", { display: "none" });
    gsap.set(".js-main", { opacity: 1, scale: 1 });
    return;
  }
  //-----------------------------------------------

  const tl = gsap.timeline({
    onComplete: () => {
      sessionStorage.setItem("visited", "true");
    },
  });

  // 1. 鍼の落下
  tl.from(".loading-line", {
    y: "-100vh",
    duration: 1.8,
    ease: "power4.out",
  })

    // 2. 刺さって消える
    .to(
      ".loading-line",
      {
        duration: 0.6,
        ease: "power2.in",
      },
      "-=0.8",
    )
    // lightを表示
    .to(
      ".loading-light",
      {
        opacity: 1,
        scale: 1,
        duration: 0.1,
      },
      "-=0.1",
    )

    // 3. light(光）の拡大
    .to(".loading-light", {
      scale: 1200,
      duration: 1.4,
      ease: "expo.inOut",
    })
    // 光が最大になる少し前から背景を消し始める
    .to(
      ".loading",
      {
        opacity: 0,
        duration: 1.7,
        ease: "power2.out",
      },
      "-=1.2",
    )
    //　mainコンテンツの表示
    .to(
      ".js-main",
      {
        opacity: 1,
        scale: 1,
        duration: 1.2,
        ease: "power2.out",
      },
      "-=10",
    )

    // 4. loadingを抹消！
    .set(".loading", { display: "none" });
}
