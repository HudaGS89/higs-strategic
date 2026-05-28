(function () {
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function revealContent() {
    const items = document.querySelectorAll(".hs-reveal");

    if (reducedMotion || !window.gsap) {
      items.forEach((item) => {
        item.style.opacity = "1";
      });
      return;
    }

    window.gsap.fromTo(
      items,
      { autoAlpha: 0, y: 18 },
      { autoAlpha: 1, duration: 0.8, ease: "power3.out", stagger: 0.08, y: 0 }
    );
  }

  function compactHeader() {
    const header = document.querySelector("[data-hs-header]");
    if (!header) return;

    window.addEventListener(
      "scroll",
      function () {
        header.classList.toggle("is-compact", window.scrollY > 64);
      },
      { passive: true }
    );
  }

  document.addEventListener("DOMContentLoaded", function () {
    revealContent();
    compactHeader();
  });
})();
