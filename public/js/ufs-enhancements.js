/**
 * Universal Freight Systems — High-Level Scroll Animations, Counters & Typewriter Swapper
 */
(function () {
  "use strict";

  // 1. Typewriter / Writing & Swapping Text Engine
  function initTypewriters() {
    document.querySelectorAll("[data-ufs-typewriter]").forEach(function (el) {
      var raw = el.getAttribute("data-ufs-typewriter");
      var phrases = [];
      try {
        phrases = JSON.parse(raw);
      } catch (e) {
        phrases = raw ? raw.split("|") : [];
      }
      if (!phrases.length) return;

      var phraseIdx = 0;
      var charIdx = 0;
      var deleting = false;

      function tick() {
        var current = phrases[phraseIdx];
        if (!deleting) {
          charIdx++;
          el.textContent = current.substring(0, charIdx);
          if (charIdx === current.length) {
            deleting = true;
            setTimeout(tick, 2200);
            return;
          }
          setTimeout(tick, 52);
        } else {
          charIdx--;
          el.textContent = current.substring(0, charIdx);
          if (charIdx === 0) {
            deleting = false;
            phraseIdx = (phraseIdx + 1) % phrases.length;
            setTimeout(tick, 340);
            return;
          }
          setTimeout(tick, 28);
        }
      }

      tick();
    });
  }

  // 2. Scroll-Based Reveal Animations (works on .ufs-reveal & subtly animates existing .uls-inner-column cards)
  function initScrollReveals() {
    var autoTargets = document.querySelectorAll(
      ".ufs-reveal, .uls-inner-column, .uls-widget-flip-box, .uls-widget-image-carousel"
    );

    if (!autoTargets.length) return;

    autoTargets.forEach(function (el, index) {
      if (!el.classList.contains("ufs-reveal")) {
        el.classList.add("ufs-reveal");
        var delayClass = "ufs-delay-" + ((index % 3) + 1);
        el.classList.add(delayClass);
      }
    });

    if (!("IntersectionObserver" in window)) {
      autoTargets.forEach(function (el) {
        el.classList.add("ufs-in-view");
      });
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("ufs-in-view");
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -45px 0px", threshold: 0.08 }
    );

    autoTargets.forEach(function (el) {
      io.observe(el);
    });
  }

  // 3. Animated Numeric Counters on Scroll
  function initCounters() {
    var counters = document.querySelectorAll("[data-ufs-counter]");
    if (!counters.length) return;

    function animate(el) {
      var target = parseInt(el.getAttribute("data-ufs-counter"), 10);
      var suffix = el.getAttribute("data-ufs-suffix") || "";
      if (isNaN(target)) return;
      var duration = 1400;
      var start = performance.now();

      function frame(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.floor(eased * target);
        el.textContent = current.toLocaleString() + suffix;
        if (progress < 1) {
          requestAnimationFrame(frame);
        } else {
          el.textContent = target.toLocaleString() + suffix;
        }
      }
      requestAnimationFrame(frame);
    }

    if (!("IntersectionObserver" in window)) {
      counters.forEach(animate);
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animate(entry.target);
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.25 }
    );

    counters.forEach(function (el) {
      io.observe(el);
    });
  }

  function boot() {
    initTypewriters();
    initScrollReveals();
    initCounters();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();

