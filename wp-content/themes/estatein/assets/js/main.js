(function () {
  const toggle = document.querySelector(".mobile-menu-toggle");
  const nav = document.querySelector(".site-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      const isOpen = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  const promoBar = document.querySelector("[data-promo-bar]");
  const promoClose = document.querySelector("[data-promo-close]");

  if (promoBar && promoClose) {
    promoClose.addEventListener("click", function () {
      promoBar.remove();
    });
  }
})();