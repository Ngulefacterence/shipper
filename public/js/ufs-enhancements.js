/**
 * Universal Freight Systems — Site-Wide Scroll Choreography,
 * Opposing Side-to-Side "Come & Meet" Animations, Counters & Typewriter Swapper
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

  // 2. Top Scroll Progress Bar
  function initScrollProgress() {
    var bar = document.createElement("div");
    bar.className = "ufs-scroll-progress";
    bar.setAttribute("aria-hidden", "true");
    document.body.appendChild(bar);

    function update() {
      var scrollTop = window.scrollY || document.documentElement.scrollTop;
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      var pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
      bar.style.width = pct + "%";
    }

    window.addEventListener("scroll", update, { passive: true });
    update();
  }

  // 3. Site-Wide Scroll-Based Reveal & Opposing "Come & Meet" Choreography
  function initScrollChoreography() {
    var assigned = new Set();

    function tag(el, variantClass, delayIndex) {
      if (!el || assigned.has(el)) return;
      // Never hide elements inside header or fixed scanner modal
      if (el.closest("header#masthead") || el.closest("#ufs-scanner-overlay")) return;

      assigned.add(el);
      if (!el.classList.contains("ufs-reveal")) {
        el.classList.add("ufs-reveal");
      }
      if (variantClass) {
        el.classList.add(variantClass);
      }
      if (delayIndex && delayIndex >= 1 && delayIndex <= 4) {
        el.classList.add("ufs-delay-" + delayIndex);
      }
    }

    // A. Choreograph every multi-column row across the entire site so left & right sides come and meet!
    document.querySelectorAll(".uls-section > .uls-container").forEach(function (container) {
      if (container.closest("header#masthead")) return;

      // Direct column children of this row
      var cols = Array.prototype.filter.call(container.children, function (child) {
        return child.classList && child.classList.contains("uls-column");
      });

      if (cols.length === 2) {
        // 2-column sections (e.g. Over 30 Years, Carrier Performance Recognition, Newsletter, About, Services):
        // Left side slides in from left, Right side slides in from right -> they come and meet!
        tag(cols[0], "ufs-meet-left", 1);
        tag(cols[1], "ufs-meet-right", 2);

        // Also animate individual widgets inside each half if one half is empty (like the Over 30 Years section)
        var leftWidgets = cols[0].querySelectorAll(".uls-widget-heading, .uls-widget-text-editor, .uls-widget-image, .uls-widget-button");
        var rightWidgets = cols[1].querySelectorAll(".uls-widget-heading, .uls-widget-text-editor, .uls-widget-image, .uls-widget-button");

        if (leftWidgets.length > 0 && rightWidgets.length === 0) {
          leftWidgets.forEach(function (w, i) {
            tag(w, i % 2 === 0 ? "ufs-meet-left" : "ufs-zoom-up", (i % 3) + 1);
          });
        }
      } else if (cols.length === 3) {
        // 3-column sections (Shippers / Suppliers / Careers, Premier Logistic Services):
        // Left slides from left, Center zooms up, Right slides from right -> converge together!
        tag(cols[0], "ufs-meet-left", 1);
        tag(cols[1], "ufs-zoom-up", 2);
        tag(cols[2], "ufs-meet-right", 3);
      } else if (cols.length === 4) {
        // 4-column sections (The Universal Process flip boxes, Footer columns):
        // Outer left & inner left come from left; inner right & outer right come from right -> meet in center!
        tag(cols[0], "ufs-meet-left", 1);
        tag(cols[1], "ufs-meet-left", 2);
        tag(cols[2], "ufs-meet-right", 2);
        tag(cols[3], "ufs-meet-right", 1);
      }
    });

    // B. Animate standalone widgets in full-width (1-column) sections (headings, images, videos, carousels, forms)
    var singleSelectors = [
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-heading",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-text-editor",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-image",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-video",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-image-carousel",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-button",
      ".uls-col-100 > .uls-widget-wrap > .uls-widget-form",
      ".ufs-reveal"
    ];

    document.querySelectorAll(singleSelectors.join(", ")).forEach(function (el, idx) {
      if (el.closest("header#masthead")) return;
      // Don't double-hide a child whose parent column is already animated
      if (el.parentElement && el.parentElement.closest(".ufs-reveal") && !el.classList.contains("ufs-reveal")) {
        return;
      }
      var variant = el.classList.contains("uls-widget-image")
        ? (idx % 2 === 0 ? "ufs-meet-left" : "ufs-meet-right")
        : "ufs-zoom-up";
      tag(el, el.classList.contains("ufs-reveal") ? "" : variant, (idx % 3) + 1);
    });

    var allTargets = Array.prototype.slice.call(document.querySelectorAll(".ufs-reveal"));
    if (!allTargets.length) return;

    // Immediately reveal elements already visible in the initial viewport (like the Hero)
    function revealIfVisible(el) {
      var rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
        el.classList.add("ufs-in-view");
        return true;
      }
      return false;
    }

    if (!("IntersectionObserver" in window)) {
      allTargets.forEach(function (el) {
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
      { rootMargin: "0px 0px -50px 0px", threshold: 0.08 }
    );

    allTargets.forEach(function (el) {
      if (!revealIfVisible(el)) {
        io.observe(el);
      }
    });

    // Subtle scroll-linked parallax shift for images inside 2-column & feature sections
    var parallaxImgs = document.querySelectorAll(".uls-widget-image img, .uls-element-28ea0c1");
    if (parallaxImgs.length) {
      var ticking = false;
      window.addEventListener(
        "scroll",
        function () {
          if (ticking) return;
          ticking = true;
          requestAnimationFrame(function () {
            var vh = window.innerHeight || 800;
            parallaxImgs.forEach(function (el) {
              var rect = el.getBoundingClientRect();
              if (rect.top < vh && rect.bottom > 0) {
                var progress = (rect.top + rect.height / 2 - vh / 2) / vh;
                if (el.tagName === "IMG") {
                  // Subtle vertical float without overriding hover or column transform
                  el.style.objectPosition = "50% " + (50 + progress * 8).toFixed(1) + "%";
                } else {
                  // Section background subtle glide (e.g. Over 30 Years orange graphic)
                  el.style.backgroundPositionY = (50 + progress * 14).toFixed(1) + "%";
                }
              }
            });
            ticking = false;
          });
        },
        { passive: true }
      );
    }
  }

  // 4. Animated Numeric Counters on Scroll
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
    initScrollProgress();
    initTypewriters();
    initScrollChoreography();
    initCounters();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
