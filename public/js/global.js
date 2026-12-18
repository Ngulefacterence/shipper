/**
 * Universal Logistics Services — Clean Vanilla Global Runtime
 * Drives sticky header, dropdown menus, mobile drawer, and entrance animations.
 */
(function () {
  "use strict";

  function initStickyHeader() {
    var stickyEls = document.querySelectorAll(".uls-sticky-header-yes, .uls-sticky");
    if (!stickyEls.length) return;
    function onScroll() {
      var scrolled = window.scrollY > 40;
      stickyEls.forEach(function (el) {
        el.classList.toggle("uls-sticky--active", scrolled);
        el.classList.toggle("uls-sticky-header", scrolled);
      });
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  function initMenus() {
    // Mobile menu toggle
    document.querySelectorAll(".uls-menu-toggle").forEach(function (toggle) {
      toggle.addEventListener("click", function () {
        var expanded = toggle.getAttribute("aria-expanded") === "true";
        toggle.setAttribute("aria-expanded", String(!expanded));
        toggle.classList.toggle("uls-active", !expanded);
        var container = toggle.parentElement;
        var dropdown = container ? container.querySelector(".uls-nav-menu--dropdown") : null;
        if (dropdown) {
          dropdown.classList.toggle("is-open", !expanded);
          dropdown.setAttribute("aria-hidden", String(expanded));
        }
      });
    });

    // Desktop & mobile submenu hover/click
    document.querySelectorAll(".menu-item-has-children").forEach(function (li) {
      var link = li.querySelector("a");
      var sub = li.querySelector(".sub-menu");
      if (!link || !sub) return;
      li.addEventListener("mouseenter", function () {
        if (window.innerWidth > 1024) sub.style.display = "block";
      });
      li.addEventListener("mouseleave", function () {
        if (window.innerWidth > 1024) sub.style.display = "";
      });
      link.addEventListener("click", function (e) {
        if (window.innerWidth <= 1024 || link.getAttribute("href") === "#") {
          e.preventDefault();
          var open = sub.style.display === "block";
          sub.style.display = open ? "none" : "block";
        }
      });
    });
  }

  function initAnimationsAndLazy() {
    // Ensure lazy background containers are active
    document.querySelectorAll(".uls-lazyload").forEach(function (el) {
      el.classList.add("uls-lazyloaded");
    });

    var animated = document.querySelectorAll(".uls-invisible, [data-uls-settings]");
    if (!animated.length) return;

    function reveal(el) {
      el.classList.remove("uls-invisible");
      var raw = el.getAttribute("data-uls-settings");
      if (raw) {
        try {
          var cfg = JSON.parse(raw);
          var anim = cfg._animation || cfg.animation;
          if (anim && anim !== "none") {
            el.classList.add("animated", anim);
          }
        } catch (e) {}
      }
    }

    if (!("IntersectionObserver" in window)) {
      animated.forEach(reveal);
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            reveal(entry.target);
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -30px 0px", threshold: 0.05 }
    );
    animated.forEach(function (el) {
      if (el.classList.contains("uls-invisible")) io.observe(el);
    });
  }

  function boot() {
    initStickyHeader();
    initMenus();
    initAnimationsAndLazy();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
