export function blog_accordion() {
  const accordion = document.querySelector(".p-page-blog__accordion");

  if (!accordion) return;

  const handleResize = () => {
    if (window.innerWidth >= 768) {
      accordion.open = true;
    } else {
      accordion.open = false;
    }
  };

  handleResize();

  window.addEventListener("resize", handleResize);
}
