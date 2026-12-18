/**
 * Unique Vanilla JS Runtime for page: ho-ho-holding-pattern-universal-logistics-services-guide-to-surviving-the-christmas-logistics-crunch
 * Drives background videos, YouTube embeds/playlists, carousels, flip boxes,
 * accordions, gallery lightboxes, and forms in pure vanilla JavaScript.
 */
(function () {
  "use strict";

  // 1. Background HTML5 Videos (e.g., Hero Sizzle Loop)
  document.querySelectorAll("[data-uls-settings]").forEach(function (el) {
    var raw = el.getAttribute("data-uls-settings");
    if (!raw || raw.indexOf("background_video_link") === -1) return;
    try {
      var cfg = JSON.parse(raw);
      if (cfg.background_background === "video" && cfg.background_video_link) {
        var box = el.querySelector(".uls-background-video-container");
        if (box && !box.querySelector("video")) {
          var v = document.createElement("video");
          v.className = "uls-background-video-hosted uls-html5-video";
          v.autoplay = true;
          v.muted = true;
          v.loop = true;
          v.playsInline = true;
          v.src = cfg.background_video_link;
          v.style.width = "100%";
          v.style.height = "100%";
          v.style.objectFit = "cover";
          box.appendChild(v);
          v.play().catch(function () {});
        }
      }
    } catch (e) {}
  });

  // 2. YouTube Video Widgets (click overlay to play)
  document.querySelectorAll("[data-uls-widget^='video.']").forEach(function (w) {
    var raw = w.getAttribute("data-uls-settings");
    if (!raw) return;
    try {
      var cfg = JSON.parse(raw);
      var url = cfg.youtube_url || "";
      var m = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{6,})/);
      if (!m) return;
      var ytId = m[1];
      var overlay = w.querySelector(".uls-custom-embed-image-overlay");
      var target = w.querySelector(".uls-video");
      if (overlay && target) {
        overlay.style.cursor = "pointer";
        overlay.addEventListener("click", function () {
          var ifr = document.createElement("iframe");
          ifr.src = "https://www.youtube.com/embed/" + ytId + "?autoplay=1&rel=0";
          ifr.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
          ifr.allowFullscreen = true;
          ifr.style.width = "100%";
          ifr.style.height = "100%";
          ifr.style.border = "0";
          target.innerHTML = "";
          target.appendChild(ifr);
        });
      }
    } catch (e) {}
  });

  // 3. YouTube Video Playlists
  document.querySelectorAll("[data-uls-widget^='video-playlist.']").forEach(function (pl) {
    var raw = pl.getAttribute("data-uls-settings");
    var tabs = pl.querySelectorAll(".uls-tab-title");
    var inner = pl.querySelector(".uls-video-playlist-inner, .uls-tab-content");
    if (!tabs.length) return;
    var ytMap = {};
    if (raw) {
      try {
        var cfg = JSON.parse(raw);
        (cfg.tabs || []).forEach(function (t, i) {
          var m = (t.youtube_url || "").match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{6,})/);
          if (m) ytMap[i] = m[1];
        });
      } catch (e) {}
    }
    tabs.forEach(function (tab, idx) {
      tab.style.cursor = "pointer";
      tab.addEventListener("click", function () {
        var url = tab.getAttribute("data-tab-url") || "";
        var m = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{6,})/);
        var id = m ? m[1] : ytMap[idx];
        if (!id) return;
        tabs.forEach(function (t) { t.classList.remove("uls-active"); });
        tab.classList.add("uls-active");
        var ifr = pl.querySelector("iframe");
        if (ifr) {
          ifr.src = "https://www.youtube.com/embed/" + id + "?autoplay=1&rel=0";
        } else if (inner) {
          inner.innerHTML = '<iframe style="width:100%;aspect-ratio:16/9;border:0" src="https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0" allowfullscreen></iframe>';
        }
      });
    });
  });

  // 4. Image / Logo Carousels (Swiper-compatible Vanilla JS)
  document.querySelectorAll(".uls-image-carousel-wrapper.swiper").forEach(function (swiper) {
    var wrapper = swiper.querySelector(".swiper-wrapper");
    var slides = swiper.querySelectorAll(".swiper-slide");
    var prev = swiper.parentElement.querySelector(".uls-swiper-button-prev");
    var next = swiper.parentElement.querySelector(".uls-swiper-button-next");
    if (!wrapper || !slides.length) return;

    var idx = 0;
    wrapper.style.transition = "transform 0.45s ease";
    wrapper.style.display = "flex";

    function perView() {
      if (window.innerWidth <= 767) return 2;
      if (window.innerWidth <= 1024) return 3;
      return 5;
    }

    function layout() {
      var pv = perView();
      slides.forEach(function (s) {
        s.style.flex = "0 0 " + (100 / pv) + "%";
      });
      var maxIdx = Math.max(0, slides.length - pv);
      if (idx > maxIdx) idx = 0;
      if (idx < 0) idx = maxIdx;
      wrapper.style.transform = "translate3d(-" + ((100 / pv) * idx) + "%, 0, 0)";
    }

    if (prev) prev.addEventListener("click", function () { idx--; layout(); });
    if (next) next.addEventListener("click", function () { idx++; layout(); });
    window.addEventListener("resize", layout);
    layout();
    setInterval(function () { idx++; layout(); }, 3500);
  });

  // 5. Flip Boxes (touch support)
  document.querySelectorAll(".uls-flip-box").forEach(function (fb) {
    fb.addEventListener("click", function (e) {
      if (e.target.closest("a")) return;
      fb.classList.toggle("uls-hover");
    });
  });

  // 6. Accordions
  document.querySelectorAll(".uls-accordion-item").forEach(function (item) {
    var title = item.querySelector(".uls-tab-title");
    var content = item.querySelector(".uls-tab-content");
    if (!title || !content) return;
    title.addEventListener("click", function () {
      var isOpen = title.classList.contains("uls-active");
      title.classList.toggle("uls-active", !isOpen);
      content.classList.toggle("uls-active", !isOpen);
      content.style.display = isOpen ? "none" : "block";
    });
  });

  // 7. Gallery Lightbox
  var lbLinks = document.querySelectorAll("a[data-uls-open-lightbox='yes']");
  if (lbLinks.length) {
    var lb = document.createElement("div");
    lb.className = "uls-lightbox-overlay";
    lb.innerHTML = '<button class="uls-lightbox-close" type="button" aria-label="Close">&times;</button><img alt="">';
    document.body.appendChild(lb);
    var lbImg = lb.querySelector("img");
    lb.querySelector(".uls-lightbox-close").addEventListener("click", function () { lb.classList.remove("is-open"); });
    lb.addEventListener("click", function (e) { if (e.target === lb) lb.classList.remove("is-open"); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") lb.classList.remove("is-open"); });
    lbLinks.forEach(function (a) {
      a.addEventListener("click", function (e) {
        e.preventDefault();
        lbImg.src = a.getAttribute("href");
        lb.classList.add("is-open");
      });
    });
  }

  // 8. Forms (Tracking, Contact, Shipping Request, Newsletter)
  document.querySelectorAll("form.uls-form, form.uls-nl-form").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (typeof form.reportValidity === "function" && !form.reportValidity()) return;
      form.querySelectorAll(".uls-form-feedback").forEach(function (el) { el.remove(); });
      var name = (form.getAttribute("name") || form.getAttribute("data-name") || "").toLowerCase();
      var msg = document.createElement("div");
      msg.className = "uls-form-feedback";
      if (name.indexOf("tracking") !== -1) {
        var inp = form.querySelector('input[type="text"], input[name*="name"]');
        msg.textContent = "Tracking lookup received for " + (inp && inp.value ? inp.value.trim() : "your shipment") + ". Connect to your live carrier/TMS API endpoint for real-time milestones.";
      } else if (name.indexOf("newsletter") !== -1 || form.classList.contains("uls-nl-form")) {
        msg.textContent = "Thank you for subscribing to Universal Logistics Services updates!";
        form.reset();
      } else {
        msg.textContent = "Thank you! Your submission has been received and our team will follow up shortly.";
        form.reset();
      }
      form.appendChild(msg);
    });
  });
})();
