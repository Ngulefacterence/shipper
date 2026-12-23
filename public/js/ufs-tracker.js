/**
 * Universal Freight Systems — Barcode Scanner, Fleet & Pet Transport Profile,
 * Real Google Maps with Multi-Location View & Slow Automatic Live Motion,
 * Document Centre, Pet Welfare & Delivery Confirmation Engine
 * (100% crisp inline SVG icons — zero emojis)
 */
(function () {
  "use strict";

  var form = document.getElementById("ufs-tracking-form");
  if (!form) return;

  var input = document.getElementById("ufs-tracking-input");
  var overlay = document.getElementById("ufs-scanner-overlay");
  var modalBody = document.getElementById("ufs-scanner-body");
  var resultSection = document.getElementById("ufs-tracking-result");
  var resultInner = document.getElementById("ufs-tracking-result-inner");
  var lookupUrl = form.getAttribute("data-lookup-url");
  var csrfToken = form.getAttribute("data-csrf");

  var barcodeWidths = [3,1,2,1,4,1,1,3,2,1,3,1,2,4,1,2,1,3,1,2,1,4,2,1,3,1,1,2,3,1,2,1,4,1,2,3,1,2,1,3,1,2];

  var ICONS = {
    plane: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>',
    ship: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/><path d="M12 2v3"/></svg>',
    truck: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>',
    clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    pkg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
    shield: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
    checkCircle: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    alertTriangle: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
    mapPin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    speed: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
    route: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/></svg>',
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    phone: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    mail: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
    doc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
    download: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
    printer: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>',
    thermo: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"/></svg>',
    star: '<svg viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
    play: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>',
    pause: '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>',
    check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
    building: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    scale: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/></svg>'
  };

  function icon(name, cls) {
    return '<span class="ufs-inline-icon ' + (cls || "") + '">' + (ICONS[name] || "") + "</span>";
  }

  function freightIcon(mode) {
    if (mode === "air") return ICONS.plane;
    if (mode === "sea") return ICONS.ship;
    return ICONS.truck;
  }

  function escapeHtml(str) {
    if (str === null || str === undefined) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  // Fallback city coordinate resolver for shipments without manual lat/lng
  var CITY_COORDS = {
    chicago: [41.8781, -87.6298],
    atlanta: [33.7490, -84.3880],
    louisville: [38.2527, -85.7585],
    dayton: [39.7589, -84.1916],
    cincinnati: [39.1031, -84.5120],
    nashville: [36.1627, -86.7816],
    "bowling green": [36.9685, -86.4808],
    birmingham: [33.5186, -86.8104],
    savannah: [32.0809, -81.0912],
    hamburg: [53.5413, 9.9841],
    "new york": [40.7128, -74.0060],
    miami: [25.7617, -80.1918],
    dallas: [32.7767, -96.7970],
    houston: [29.7604, -95.3698],
    "los angeles": [34.0522, -118.2437],
    denver: [39.7392, -104.9903],
    seattle: [47.6062, -122.3321],
    london: [51.5072, -0.1276],
    paris: [48.8566, 2.3522]
  };

  function resolveCoords(lat, lng, label, fallback) {
    if (typeof lat === "number" && typeof lng === "number" && !isNaN(lat) && !isNaN(lng)) {
      return [lat, lng];
    }
    var lower = String(label || "").toLowerCase();
    for (var city in CITY_COORDS) {
      if (lower.indexOf(city) !== -1) return CITY_COORDS[city];
    }
    return fallback || [39.8283, -98.5795];
  }

  function renderBarcodeSpans() {
    return barcodeWidths.map(function (w) { return '<span style="width:' + w + 'px"></span>'; }).join("");
  }

  // ===== Cinematic Barcode Scanner Modal =====
  function showScanningPhase(code) {
    modalBody.innerHTML =
      '<div class="ufs-scanner-head">' +
        '<div class="ufs-scanner-brand">UNIVERSAL<br>FREIGHT SYSTEMS<br>INC</div>' +
        '<div class="ufs-scanner-pill">TRACKING SYSTEM</div>' +
      '</div>' +
      '<div class="ufs-barcode-stage">' +
        '<div class="ufs-scan-glow-band"></div>' +
        '<div class="ufs-scan-laser"></div>' +
        '<div class="ufs-barcode-box">' +
          '<div class="ufs-barcode-bars">' + renderBarcodeSpans() + '</div>' +
          '<div class="ufs-barcode-code">' + escapeHtml(code) + '</div>' +
        '</div>' +
      '</div>' +
      '<h2 class="ufs-scan-title">SCANNING SHIPMENT</h2>' +
      '<p class="ufs-scan-subtitle">Please wait while your shipment reference is being checked.</p>' +
      '<div class="ufs-scan-progress-track"><div class="ufs-scan-progress-fill" id="ufs-scan-progress"></div></div>' +
      '<div class="ufs-scan-status-line">' +
        '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="12" x2="17" y2="12"/></svg>' +
        '<span id="ufs-scan-caption">Reading tracking information...</span>' +
      '</div>';

    overlay.classList.add("is-open");
    document.body.style.overflow = "hidden";

    var bar = document.getElementById("ufs-scan-progress");
    var caption = document.getElementById("ufs-scan-caption");

    setTimeout(function () { if (bar) bar.style.width = "38%"; }, 120);
    setTimeout(function () {
      if (bar) bar.style.width = "74%";
      if (caption) caption.textContent = "Verifying vehicle assignment & GPS manifest...";
    }, 950);
    setTimeout(function () {
      if (bar) bar.style.width = "100%";
      if (caption) caption.textContent = "Matching shipment record...";
    }, 1800);
  }

  function showVerifiedPhase() {
    modalBody.innerHTML =
      '<div class="ufs-verified-state">' +
        '<div class="ufs-shield-wrap">' +
          '<svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>' +
            '<path class="ufs-check-path" d="M9 12l2 2 4-4"/>' +
          '</svg>' +
        '</div>' +
        '<h2 class="ufs-verified-heading">SHIPMENT VERIFIED</h2>' +
        '<div class="ufs-verified-sub">Verification Complete &bull; Reference Confirmed</div>' +
        '<p class="ufs-verified-desc">The tracking reference has been matched with the available Universal Freight Systems shipment record.</p>' +
        '<div class="ufs-verified-badge">' + icon("check", "ufs-inline-icon-sm") + ' VERIFIED</div>' +
      '</div>';
  }

  function showNotFoundPhase(message) {
    modalBody.innerHTML =
      '<div class="ufs-verified-state">' +
        '<div class="ufs-shield-wrap" style="background:rgba(239,68,68,0.16);animation:none;">' +
          '<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>' +
          '</svg>' +
        '</div>' +
        '<h2 class="ufs-verified-heading" style="color:#ef4444;text-shadow:none;font-size:26px;">SHIPMENT NOT FOUND</h2>' +
        '<p class="ufs-verified-desc" style="margin-top:10px;color:#cbd5e1;">' + escapeHtml(message) + '</p>' +
        '<button type="button" id="ufs-close-not-found" style="background:#FF8C20;color:#fff;border:0;padding:11px 28px;border-radius:999px;font-weight:700;font-size:14px;cursor:pointer;">Try Another Tracking Code</button>' +
      '</div>';
    var closeBtn = document.getElementById("ufs-close-not-found");
    if (closeBtn) closeBtn.addEventListener("click", closeModal);
  }

  function closeModal() {
    overlay.classList.remove("is-open");
    document.body.style.overflow = "";
  }

  function normLoc(loc) {
    return String(loc || "").trim().toLowerCase();
  }

  function buildPlaceEmbedUrl(loc) {
    return "https://maps.google.com/maps?q=" + encodeURIComponent(loc) + "&t=m&z=12&ie=UTF8&iwloc=&output=embed";
  }

  function buildPlaceLinkUrl(loc) {
    return "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(loc);
  }

  function buildRouteEmbedUrl(origin, currentLocation, destination) {
    var daddr = destination;
    if (currentLocation && normLoc(currentLocation) !== normLoc(origin) && normLoc(currentLocation) !== normLoc(destination)) {
      daddr = currentLocation + " to:" + destination;
    }
    return "https://maps.google.com/maps?saddr=" + encodeURIComponent(origin) + "&daddr=" + encodeURIComponent(daddr) + "&ie=UTF8&output=embed";
  }

  function buildRouteLinkUrl(origin, currentLocation, destination) {
    var url = "https://www.google.com/maps/dir/?api=1&origin=" + encodeURIComponent(origin) + "&destination=" + encodeURIComponent(destination);
    if (currentLocation && normLoc(currentLocation) !== normLoc(origin) && normLoc(currentLocation) !== normLoc(destination)) {
      url += "&waypoints=" + encodeURIComponent(currentLocation);
    }
    return url;
  }

  // ===== Main Shipment Dashboard Renderer =====
  function renderShipmentDashboard(shipment, company) {
    var allUpdates = shipment.updates || [];
    var latestUpdate = allUpdates.length ? allUpdates[0] : null;
    var currentLocation = shipment.current_location || shipment.origin;
    var showOther = Boolean(shipment.show_other_locations);
    var lastScanTime = latestUpdate ? latestUpdate.occurred_at : "Verified";
    var lastRemark = latestUpdate && latestUpdate.remark ? latestUpdate.remark : "Shipment scanned at this facility.";
    var isActivelyMoving = ["picked_up", "in_transit", "customs_clearance", "out_for_delivery"].indexOf(shipment.status) !== -1;

    var statusThemes = {
      pending: { color: "#f59e0b", soft: "rgba(245,158,11,0.16)", icon: ICONS.clock },
      picked_up: { color: "#0ea5e9", soft: "rgba(14,165,233,0.16)", icon: ICONS.pkg },
      in_transit: { color: "#2563eb", soft: "rgba(37,99,235,0.16)", icon: freightIcon(shipment.freight_mode) },
      customs_clearance: { color: "#8b5cf6", soft: "rgba(139,92,246,0.16)", icon: ICONS.shield },
      out_for_delivery: { color: "#ff8c20", soft: "rgba(255,140,32,0.18)", icon: ICONS.truck },
      delivered: { color: "#16a34a", soft: "rgba(22,163,74,0.16)", icon: ICONS.checkCircle },
      on_hold: { color: "#ef4444", soft: "rgba(239,68,68,0.16)", icon: ICONS.alertTriangle }
    };
    var theme = statusThemes[shipment.status] || statusThemes.in_transit;

    // Build Google Map location entries (respects admin show_other_locations toggle)
    var mapLocations = [];
    if (showOther) {
      mapLocations.push({
        id: "route",
        kind: "route",
        label: "Full Route",
        kicker: "LIVE GOOGLE ROUTE",
        title: shipment.origin + " → " + shipment.destination,
        sub: "Active route via " + currentLocation,
        badge: shipment.status_label,
        time: "Last scan: " + lastScanTime,
        color: "#0f3c69",
        soft: "rgba(15,60,105,0.16)",
        icon: ICONS.route,
        embedUrl: buildRouteEmbedUrl(shipment.origin, currentLocation, shipment.destination),
        openUrl: buildRouteLinkUrl(shipment.origin, currentLocation, shipment.destination)
      });
    }

    mapLocations.push({
      id: "current",
      kind: "pin",
      label: "Current Location",
      kicker: "LIVE LOCATION",
      title: currentLocation,
      sub: lastRemark,
      badge: shipment.status_label,
      time: "Last scan: " + lastScanTime,
      color: theme.color,
      soft: theme.soft,
      icon: theme.icon,
      embedUrl: buildPlaceEmbedUrl(currentLocation),
      openUrl: buildPlaceLinkUrl(currentLocation)
    });

    if (showOther) {
      var seen = {};
      seen[normLoc(currentLocation)] = true;

      if (shipment.origin && !seen[normLoc(shipment.origin)]) {
        seen[normLoc(shipment.origin)] = true;
        mapLocations.push({
          id: "origin",
          kind: "pin",
          label: "Origin",
          kicker: "DISPATCH ORIGIN",
          title: shipment.origin,
          sub: "Dispatched: " + (shipment.dispatch_date || "Confirmed"),
          badge: "Origin",
          time: shipment.dispatch_date || "Origin Facility",
          color: "#0f3c69",
          soft: "rgba(15,60,105,0.14)",
          icon: ICONS.building,
          embedUrl: buildPlaceEmbedUrl(shipment.origin),
          openUrl: buildPlaceLinkUrl(shipment.origin)
        });
      }

      allUpdates.forEach(function (u, idx) {
        var key = normLoc(u.location);
        if (!key || seen[key] || key === normLoc(shipment.destination)) return;
        seen[key] = true;
        var ut = statusThemes[u.status] || statusThemes.in_transit;
        mapLocations.push({
          id: "stop-" + idx,
          kind: "pin",
          label: u.location.split(",")[0],
          kicker: "CHECKPOINT STOP",
          title: u.location,
          sub: u.remark || "Verified scan recorded.",
          badge: u.status_label,
          time: u.occurred_at,
          color: ut.color,
          soft: ut.soft,
          icon: ut.icon,
          embedUrl: buildPlaceEmbedUrl(u.location),
          openUrl: buildPlaceLinkUrl(u.location)
        });
      });

      if (shipment.destination && !seen[normLoc(shipment.destination)]) {
        seen[normLoc(shipment.destination)] = true;
        mapLocations.push({
          id: "destination",
          kind: "pin",
          label: "Destination",
          kicker: "FINAL DESTINATION",
          title: shipment.destination,
          sub: "Est. Arrival: " + (shipment.estimated_delivery_date || "Scheduled"),
          badge: "Destination",
          time: shipment.estimated_delivery_date || "Arrival Point",
          color: "#ea580c",
          soft: "rgba(234,88,12,0.14)",
          icon: ICONS.mapPin,
          embedUrl: buildPlaceEmbedUrl(shipment.destination),
          openUrl: buildPlaceLinkUrl(shipment.destination)
        });
      }
    }

    var defaultMap = mapLocations[0];
    var mapTabsHtml = showOther
      ? '<div class="ufs-gmap-tabs" role="tablist" aria-label="Google Map locations">' +
          mapLocations.map(function (loc) {
            return (
              '<button type="button" class="ufs-gmap-tab' + (loc.id === defaultMap.id ? ' is-active' : '') + '" data-gmap-id="' + escapeHtml(loc.id) + '">' +
                icon(loc.kind === "route" ? "route" : "mapPin", "ufs-inline-icon-sm") +
                '<span>' + escapeHtml(loc.label) + '</span>' +
              '</button>'
            );
          }).join("") +
        '</div>'
      : '';

    var statusOrder = ["pending", "picked_up", "in_transit", "customs_clearance", "out_for_delivery", "delivered"];
    var stageIdx = statusOrder.indexOf(shipment.status);
    if (stageIdx === -1) stageIdx = 2;

    var vehicle = shipment.vehicle;
    var driver = shipment.driver;
    var documents = shipment.documents || [];
    var photoUpdates = allUpdates.filter(function (u) { return Boolean(u.photo_url); });

    // Mini steps inside left navy card
    var miniStepsData = [
      { label: "Reservation confirmed", done: true, time: shipment.dispatch_date || "Logged" },
      { label: "In transit", done: stageIdx >= 2, active: stageIdx >= 1 && stageIdx <= 4, time: stageIdx >= 2 ? lastScanTime.split("•")[0].trim() : "Pending" },
      { label: "Delivered", done: shipment.status === "delivered", active: false, time: shipment.confirmed_by_customer_at ? "Confirmed" : (shipment.estimated_delivery_date || "Scheduled") }
    ];

    var miniStepsHtml = miniStepsData.map(function (ms) {
      var cls = ms.done ? "is-done" : (ms.active ? "is-active" : "");
      return (
        '<div class="ufs-mini-step ' + cls + '">' +
          '<span class="dot"></span>' +
          '<span>' + escapeHtml(ms.label) + '</span>' +
          '<span style="font-size:11px;opacity:0.85;">' + escapeHtml(ms.time) + '</span>' +
        '</div>'
      );
    }).join("");

    // Customer confirmation block
    var confirmHtml = shipment.confirmed_by_customer_at
      ? '<div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:12px 14px;color:#065f46;font-size:12.5px;">' +
          '<div style="font-weight:800;display:flex;align-items:center;gap:6px;margin-bottom:3px;">' + icon("checkCircle", "ufs-inline-icon-sm") + ' Delivery Acknowledged</div>' +
          '<div>Confirmed by <strong>' + escapeHtml(shipment.confirmed_by_name) + '</strong></div>' +
          '<div style="font-size:11.5px;opacity:0.85;">' + escapeHtml(shipment.confirmed_by_customer_at) + '</div>' +
          (shipment.confirmed_by_note ? '<div style="margin-top:5px;font-style:italic;">"' + escapeHtml(shipment.confirmed_by_note) + '"</div>' : '') +
        '</div>'
      : '<form id="ufs-confirm-delivery-form" style="display:flex;flex-direction:column;gap:9px;">' +
          '<p style="margin:0;font-size:12.5px;color:#475569;">Received your shipment safely? Confirm delivery below with your name and optional note.</p>' +
          '<input type="text" name="confirmed_by_name" required placeholder="Your full name" value="' + escapeHtml(shipment.recipient_name) + '" style="padding:9px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px;font-family:inherit;">' +
          '<textarea name="confirmed_by_note" rows="2" placeholder="Optional delivery feedback..." style="padding:9px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px;font-family:inherit;resize:vertical;"></textarea>' +
          '<button type="submit" class="ufs-act-btn primary" style="justify-content:center;">' + icon("checkCircle", "ufs-inline-icon-sm") + ' Confirm Final Delivery</button>' +
        '</form>';

    // Delay alert
    var delayHtml = shipment.delay_notice
      ? '<div class="ufs-delay-alert"><strong>Schedule Notice:</strong> ' + escapeHtml(shipment.delay_notice) + '</div>'
      : '';

    // Vehicle Showcase Tab HTML (prominent real photograph!)
    var vehicleTabHtml = vehicle
      ? '<div class="ufs-vehicle-showcase">' +
          '<div class="ufs-vehicle-photo-frame">' +
            (vehicle.photo_url
              ? '<a href="' + escapeHtml(vehicle.photo_url) + '" target="_blank"><img src="' + escapeHtml(vehicle.photo_url) + '" alt="' + escapeHtml(vehicle.name) + '"></a>'
              : '<div style="height:100%;display:flex;align-items:center;justify-content:center;color:#0f3c69;">' + freightIcon(shipment.freight_mode) + '</div>') +
            '<span class="ufs-util-pill">' + escapeHtml(vehicle.space_utilization) + '% Space Allocated</span>' +
          '</div>' +
          '<div>' +
            '<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">' +
              '<div>' +
                '<div style="font-size:11.5px;font-weight:800;color:#ff8c20;text-transform:uppercase;letter-spacing:1px;font-family:monospace;">' + escapeHtml(vehicle.fleet_number) + ' &bull; ' + escapeHtml(vehicle.status_label) + '</div>' +
                '<h3 style="margin:2px 0 0;font-size:21px;font-weight:800;color:#091f38;">' + escapeHtml(vehicle.name) + '</h3>' +
                '<div style="font-size:13.5px;color:#475569;">' + escapeHtml(vehicle.display_title) + (vehicle.year ? ' (' + escapeHtml(vehicle.year) + ')' : '') + ' &bull; ' + escapeHtml(vehicle.vehicle_type) + '</div>' +
              '</div>' +
              '<div style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:999px;background:#fef3c7;color:#92400e;font-weight:800;font-size:13px;">' +
                '<span class="ufs-inline-icon">' + ICONS.star + '</span>' + escapeHtml(vehicle.rating) +
              '</div>' +
            '</div>' +
            '<div class="ufs-spec-grid">' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Registration / Plate</div><div class="ufs-spec-val" style="font-family:monospace;">' + escapeHtml(vehicle.registration_number || "Verified") + '</div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">GPS Tracker ID</div><div class="ufs-spec-val" style="font-family:monospace;">' + escapeHtml(vehicle.gps_tracker_id || "Active Telemetry") + '</div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Weight Capacity</div><div class="ufs-spec-val">' + escapeHtml(vehicle.weight_capacity || "Standard") + '</div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Load Volume</div><div class="ufs-spec-val">' + escapeHtml(vehicle.load_volume || "Full Bay") + '</div></div>' +
              '<div class="ufs-spec-item" style="grid-column:1/-1;"><div class="ufs-spec-label">Cabin Climate &amp; Space Utilization (' + escapeHtml(vehicle.space_utilization) + '% / 100%)</div><div class="ufs-spec-val" style="font-size:13px;">' + escapeHtml(vehicle.temperature_control || "Controlled Transit Environment") + '</div><div class="ufs-util-bar"><span style="width:' + escapeHtml(vehicle.space_utilization) + '%;"></span></div></div>' +
            '</div>' +
            (vehicle.specifications ? '<p style="margin:12px 0 0;font-size:13px;color:#475569;line-height:1.55;">' + escapeHtml(vehicle.specifications) + '</p>' : '') +
          '</div>' +
        '</div>'
      : '<div style="padding:26px;text-align:center;color:#64748b;background:#f8fafc;border-radius:12px;">A dedicated fleet vehicle is currently being finalized for this shipment.</div>';

    // Driver Tab HTML
    var driverTabHtml = driver
      ? '<div class="ufs-driver-box">' +
          '<div class="ufs-driver-avatar">' +
            (driver.photo_url ? '<img src="' + escapeHtml(driver.photo_url) + '" alt="' + escapeHtml(driver.name) + '">' : escapeHtml(driver.initials)) +
          '</div>' +
          '<div>' +
            '<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">' +
              '<div>' +
                '<div style="font-size:11px;font-weight:800;color:#ff8c20;text-transform:uppercase;letter-spacing:1px;">Assigned Transport Specialist</div>' +
                '<h3 style="margin:2px 0 0;font-size:21px;font-weight:800;color:#091f38;">' + escapeHtml(driver.name) + '</h3>' +
                '<div style="font-size:13px;color:#0f3c69;font-weight:700;margin-top:2px;">' + escapeHtml(driver.certification || "Certified Fleet Specialist") + '</div>' +
              '</div>' +
              '<div style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:999px;background:#fef3c7;color:#92400e;font-weight:800;font-size:13px;">' +
                '<span class="ufs-inline-icon">' + ICONS.star + '</span>' + escapeHtml(driver.rating) +
              '</div>' +
            '</div>' +
            '<div class="ufs-spec-grid">' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Direct Phone</div><div class="ufs-spec-val"><a href="tel:' + escapeHtml(driver.phone) + '" style="color:#0f3c69;text-decoration:none;">' + escapeHtml(driver.phone) + '</a></div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Email</div><div class="ufs-spec-val" style="font-size:13px;">' + escapeHtml(driver.email || company.email) + '</div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">License / Credential</div><div class="ufs-spec-val" style="font-family:monospace;">' + escapeHtml(driver.license_number || "Verified") + '</div></div>' +
              '<div class="ufs-spec-item"><div class="ufs-spec-label">Experience</div><div class="ufs-spec-val">' + escapeHtml(driver.years_experience) + ' Years Active</div></div>' +
            '</div>' +
            (driver.bio ? '<p style="margin:12px 0 0;font-size:13px;color:#475569;line-height:1.55;">' + escapeHtml(driver.bio) + '</p>' : '') +
          '</div>' +
        '</div>'
      : '<div style="padding:26px;text-align:center;color:#64748b;background:#f8fafc;border-radius:12px;">Driver assignment details will appear here once dispatched. Contact ' + escapeHtml(company.phone) + ' for inquiries.</div>';

    // Pet Safety & Welfare Tab
    var welfareTabHtml =
      '<div class="ufs-spec-grid" style="margin-top:0;">' +
        '<div class="ufs-spec-item"><div class="ufs-spec-label">Climate &amp; Temperature Control</div><div class="ufs-spec-val" style="display:flex;align-items:center;gap:6px;">' + icon("thermo") + escapeHtml(shipment.temperature_range || (vehicle && vehicle.temperature_control) || "Climate Controlled Environment") + '</div></div>' +
        '<div class="ufs-spec-item"><div class="ufs-spec-label">Last Verified Welfare Check</div><div class="ufs-spec-val">' + escapeHtml(shipment.last_welfare_check_at || lastScanTime) + '</div></div>' +
      '</div>' +
      '<div style="margin-top:16px;padding:16px 18px;border-radius:13px;background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;">' +
        '<div style="font-weight:800;font-size:13.5px;display:flex;align-items:center;gap:7px;margin-bottom:6px;">' + icon("shield", "ufs-inline-icon-sm") + ' Transportation Arrangements &amp; Safety Log</div>' +
        '<p style="margin:0;font-size:13.5px;line-height:1.6;">' + escapeHtml(shipment.welfare_notes || "Climate-controlled transport, scheduled comfort & inspection intervals, continuous GPS telemetry, and verified veterinary compliance documentation apply to this delivery.") + '</p>' +
      '</div>' +
      (shipment.notes ? '<div style="margin-top:14px;padding:14px 16px;border-radius:12px;background:#f8fafd;border:1px solid #e2e8f0;font-size:13px;color:#334155;"><strong>Special Handling Instructions:</strong> ' + escapeHtml(shipment.notes) + '</div>' : '');

    // Document Centre Tab
    var docsTabHtml = documents.length
      ? documents.map(function (d) {
          return (
            '<div class="ufs-doc-item">' +
              '<div style="display:flex;align-items:center;gap:12px;">' +
                '<div style="width:40px;height:40px;border-radius:10px;background:#eff4fb;color:#0f3c69;display:flex;align-items:center;justify-content:center;">' + icon("doc") + '</div>' +
                '<div>' +
                  '<div style="font-weight:800;color:#091f38;font-size:14px;">' + escapeHtml(d.title) + '</div>' +
                  '<div style="font-size:12px;color:#64748b;">' + escapeHtml(d.category_label) + (d.issued_at ? ' &bull; Issued ' + escapeHtml(d.issued_at) : '') + '</div>' +
                  (d.notes ? '<div style="font-size:12px;color:#475569;margin-top:2px;">' + escapeHtml(d.notes) + '</div>' : '') +
                '</div>' +
              '</div>' +
              '<a href="' + escapeHtml(d.download_url) + '" class="ufs-act-btn">' + icon("download", "ufs-inline-icon-sm") + ' Download</a>' +
            '</div>'
          );
        }).join("")
      : '<div style="padding:26px;text-align:center;color:#64748b;background:#f8fafc;border-radius:12px;">Veterinary certificates, vaccination records, and transport paperwork will appear here as soon as uploaded by dispatch. You can also <a href="' + escapeHtml(shipment.receipt_url) + '" target="_blank">print your official waybill receipt</a>.</div>';

    // Photo Updates Gallery Tab
    var photosTabHtml = (photoUpdates.length || shipment.image_url)
      ? '<div class="ufs-photo-grid">' +
          (shipment.image_url
            ? '<a href="' + escapeHtml(shipment.image_url) + '" target="_blank" class="ufs-photo-tile"><img src="' + escapeHtml(shipment.image_url) + '" alt="' + escapeHtml(shipment.item_name) + '"><div class="ufs-photo-tile-cap"><strong>Shipment Profile Photo</strong><div>' + escapeHtml(shipment.item_name) + '</div></div></a>'
            : '') +
          photoUpdates.map(function (u) {
            return '<a href="' + escapeHtml(u.photo_url) + '" target="_blank" class="ufs-photo-tile"><img src="' + escapeHtml(u.photo_url) + '" alt="' + escapeHtml(u.location) + '"><div class="ufs-photo-tile-cap"><strong>' + escapeHtml(u.location) + '</strong><div>' + escapeHtml(u.occurred_at) + '</div></div></a>';
          }).join("") +
        '</div>'
      : '<div style="padding:26px;text-align:center;color:#64748b;background:#f8fafc;border-radius:12px;">Genuine checkpoint and transportation photo updates will appear here as your delivery progresses.</div>';

    // Order & Profile Tab
    var orderTabHtml =
      '<div style="display:grid;grid-template-columns:220px minmax(0,1fr);gap:22px;align-items:start;" class="ufs-order-grid-inner">' +
        '<div style="border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;background:#f8fafc;">' +
          (shipment.image_url
            ? '<a href="' + escapeHtml(shipment.image_url) + '" target="_blank"><img src="' + escapeHtml(shipment.image_url) + '" alt="' + escapeHtml(shipment.item_name) + '" style="width:100%;height:190px;object-fit:cover;display:block;"></a>'
            : '<div style="height:175px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#0f3c69;padding:16px;text-align:center;"><div style="width:52px;height:52px;border-radius:14px;background:#fff;display:flex;align-items:center;justify-content:center;margin-bottom:8px;box-shadow:0 6px 14px rgba(0,0,0,0.06);">' + freightIcon(shipment.freight_mode) + '</div><strong style="font-size:13px;">' + escapeHtml(shipment.freight_mode_label) + '</strong></div>') +
        '</div>' +
        '<div>' +
          '<h3 style="margin:0 0 3px;font-size:19px;font-weight:800;color:#091f38;">' + escapeHtml(shipment.item_name) + '</h3>' +
          '<div style="font-size:13px;color:#ff8c20;font-weight:700;margin-bottom:10px;">' + escapeHtml(shipment.package_category) + (shipment.pet_breed ? ' &bull; ' + escapeHtml(shipment.pet_breed) : '') + '</div>' +
          (shipment.description ? '<p style="margin:0 0 14px;font-size:13.5px;color:#475569;line-height:1.55;">' + escapeHtml(shipment.description) + '</p>' : '') +
          '<div class="ufs-spec-grid">' +
            '<div class="ufs-spec-item"><div class="ufs-spec-label">Recipient / Client</div><div class="ufs-spec-val">' + escapeHtml(shipment.recipient_name) + '</div><div style="font-size:12px;color:#64748b;">' + escapeHtml(shipment.destination) + '</div></div>' +
            '<div class="ufs-spec-item"><div class="ufs-spec-label">Shipper / Origin</div><div class="ufs-spec-val">' + escapeHtml(shipment.sender_name) + '</div><div style="font-size:12px;color:#64748b;">' + escapeHtml(shipment.origin) + '</div></div>' +
            '<div class="ufs-spec-item"><div class="ufs-spec-label">Estimated Arrival</div><div class="ufs-spec-val">' + escapeHtml(shipment.estimated_delivery_date || "Scheduled") + (shipment.estimated_arrival_time ? ' &bull; ' + escapeHtml(shipment.estimated_arrival_time) : '') + '</div></div>' +
            '<div class="ufs-spec-item"><div class="ufs-spec-label">Weight &amp; Dimensions</div><div class="ufs-spec-val">' + escapeHtml(shipment.weight || "Standard") + ' &bull; Qty ' + escapeHtml(shipment.quantity) + '</div><div style="font-size:12px;color:#64748b;">' + escapeHtml(shipment.dimensions || "Verified Parcel/Crate") + '</div></div>' +
          '</div>' +
        '</div>' +
      '</div>' +
      ((shipment.refundable_fee_amount || shipment.refundable_fee_status !== "none")
        ? '<div class="ufs-refund-card" style="margin-top:18px;">' +
            '<div class="ufs-refund-icon">' + ICONS.shield + '</div>' +
            '<div style="flex:1;min-width:200px;">' +
              '<div class="ufs-info-label" style="color:#9a3412;">Refundable Security / Clearance Protection Fee</div>' +
              '<div style="font-size:17px;font-weight:800;color:#091f38;margin-top:2px;">' + (shipment.refundable_fee_amount ? '$' + escapeHtml(shipment.refundable_fee_amount) + ' USD &mdash; ' : '') + escapeHtml(shipment.refundable_fee_status_label) + '</div>' +
              (shipment.refundable_fee_note ? '<p style="margin:6px 0 0;font-size:13px;color:#7c2d12;line-height:1.5;">' + escapeHtml(shipment.refundable_fee_note) + '</p>' : '') +
            '</div>' +
            '<span class="ufs-refund-badge">100% REFUNDABLE</span>' +
          '</div>'
        : '');

    // Numbered Transportation Journey Timeline (matches reference image #2!)
    var journeyStages = [
      { title: "Reservation confirmation", desc: "Shipment profile created and verified under USDOT & Broker Authority", minIdx: 0 },
      { title: "Transportation arranged", desc: vehicle ? ("Vehicle assignment confirmed: " + vehicle.name + " (" + vehicle.fleet_number + ")") : "Dedicated fleet vehicle & certified handler assignment", minIdx: 0 },
      { title: "Actual dispatch & departure", desc: "Departed from " + shipment.origin + (shipment.dispatch_date ? " on " + shipment.dispatch_date : ""), minIdx: 1 },
      { title: "Journey checkpoint & progress", desc: "Verified location: " + currentLocation + " (" + lastScanTime + ")", minIdx: 2 },
      { title: "Approaching destination", desc: "Final-mile routing toward " + shipment.destination, minIdx: 4 },
      { title: "Final delivery confirmation", desc: shipment.confirmed_by_customer_at ? ("Confirmed by " + shipment.confirmed_by_name + " • " + shipment.confirmed_by_customer_at) : "Recipient handover & customer acknowledgment", minIdx: 5 }
    ];

    var journeyHtml = journeyStages.map(function (st, idx) {
      var isDone = shipment.status === "delivered" || idx < stageIdx || (idx === 0 && stageIdx >= 0) || (idx === 1 && vehicle && stageIdx >= 0);
      var isActive = !isDone && idx === stageIdx + 1;
      if (idx === 3 && (shipment.status === "in_transit" || shipment.status === "customs_clearance")) {
        isDone = false;
        isActive = true;
      }
      if (idx === 4 && shipment.status === "out_for_delivery") {
        isDone = false;
        isActive = true;
      }
      var cls = isDone ? "is-done" : (isActive ? "is-active" : "");
      var badgeCls = isDone ? "done" : (isActive ? "progress" : "pending");
      var badgeText = isDone ? "Completed" : (isActive ? "In progress" : "Pending");

      return (
        '<div class="ufs-journey-step ' + cls + '">' +
          '<div class="ufs-journey-num">' + (isDone ? icon("check", "ufs-inline-icon-sm") : (idx + 1)) + '</div>' +
          '<div>' +
            '<div style="font-size:15px;font-weight:800;color:#091f38;">' + escapeHtml(st.title) + '</div>' +
            '<span class="ufs-journey-badge ' + badgeCls + '">' + badgeText + '</span>' +
            '<div style="font-size:13px;color:#475569;">' + escapeHtml(st.desc) + '</div>' +
          '</div>' +
        '</div>'
      );
    }).join("");

    // Detailed Checkpoint Log with Photos
    var visibleUpdates = showOther ? allUpdates : (latestUpdate ? [latestUpdate] : []);
    var checkpointsHtml = visibleUpdates.map(function (u) {
      return (
        '<div style="display:flex;gap:14px;padding:13px 0;border-top:1px solid #f1f5f9;align-items:flex-start;flex-wrap:wrap;">' +
          '<div style="width:32px;height:32px;border-radius:10px;background:#eff4fb;color:#0f3c69;display:flex;align-items:center;justify-content:center;flex-shrink:0;">' + icon("mapPin") + '</div>' +
          '<div style="flex:1;min-width:200px;">' +
            '<div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;">' +
              '<strong style="font-size:13.5px;color:#091f38;">' + escapeHtml(u.location) + ' &mdash; <span style="color:#0f3c69;">' + escapeHtml(u.status_label) + '</span></strong>' +
              '<span style="font-size:12px;color:#64748b;font-weight:600;">' + escapeHtml(u.occurred_at) + '</span>' +
            '</div>' +
            (u.remark ? '<div style="font-size:13px;color:#475569;margin-top:3px;">' + escapeHtml(u.remark) + '</div>' : '') +
            (u.photo_url ? '<a href="' + escapeHtml(u.photo_url) + '" target="_blank" style="display:inline-block;margin-top:8px;"><img src="' + escapeHtml(u.photo_url) + '" alt="Checkpoint update" style="height:82px;border-radius:10px;border:1px solid #cbd5e1;object-fit:cover;"></a>' : '') +
          '</div>' +
        '</div>'
      );
    }).join("");

    // Render complete modern workspace
    resultInner.innerHTML =
      '<div class="ufs-workspace">' +
        // ===== LEFT COLUMN =====
        '<aside class="ufs-ws-rail">' +
          '<h2 class="ufs-rail-heading">Tracking Delivery</h2>' +

          '<div class="ufs-active-card">' +
            '<div class="ufs-ac-top">' +
              '<div class="ufs-ac-code">#' + escapeHtml(shipment.tracking_number) + '</div>' +
              '<span class="ufs-ac-status">' + escapeHtml(shipment.status_label) + '</span>' +
            '</div>' +
            '<div class="ufs-ac-progress"><span style="width:' + escapeHtml(shipment.progress_percent) + '%;"></span></div>' +
            '<div class="ufs-ac-profile">' +
              '<div class="ufs-ac-thumb">' + (shipment.image_url ? '<img src="' + escapeHtml(shipment.image_url) + '" alt="' + escapeHtml(shipment.item_name) + '">' : freightIcon(shipment.freight_mode)) + '</div>' +
              '<div style="min-width:0;">' +
                '<div class="ufs-ac-name">' + escapeHtml(shipment.item_name) + '</div>' +
                '<div class="ufs-ac-breed">' + escapeHtml(shipment.pet_breed || shipment.package_category) + '</div>' +
              '</div>' +
            '</div>' +
            '<div class="ufs-mini-steps">' + miniStepsHtml + '</div>' +
          '</div>' +

          '<div class="ufs-rail-card">' +
            '<div class="ufs-rail-card-title">' + icon("calendar") + ' Estimated Arrival</div>' +
            '<div class="ufs-eta-box">' +
              '<div style="font-size:16px;font-weight:800;color:#091f38;">' + escapeHtml(shipment.estimated_delivery_date || "Scheduled") + '</div>' +
              '<div style="font-size:12.5px;color:#0f3c69;font-weight:700;margin-top:2px;">' + escapeHtml(shipment.estimated_arrival_time || shipment.delivery_label || "Updated live") + '</div>' +
            '</div>' +
            delayHtml +
          '</div>' +

          '<div class="ufs-rail-card">' +
            '<div class="ufs-rail-card-title">' + icon("checkCircle") + ' Delivery Confirmation</div>' +
            confirmHtml +
          '</div>' +

          '<div class="ufs-rail-card">' +
            '<div class="ufs-rail-card-title">' + icon("phone") + ' Direct Customer Support</div>' +
            '<p style="margin:0 0 10px;font-size:12.5px;color:#475569;">Questions about this delivery? Speak directly with our dispatch team 24/7.</p>' +
            '<a href="tel:' + escapeHtml(company.phone) + '" class="ufs-act-btn" style="width:100%;justify-content:center;margin-bottom:8px;">' + icon("phone", "ufs-inline-icon-sm") + escapeHtml(company.phone) + '</a>' +
            '<a href="mailto:' + escapeHtml(company.email) + '" class="ufs-act-btn" style="width:100%;justify-content:center;">' + icon("mail", "ufs-inline-icon-sm") + escapeHtml(company.email) + '</a>' +
          '</div>' +
        '</aside>' +

        // ===== RIGHT MAIN COLUMN =====
        '<div class="ufs-ws-main">' +
          '<div class="ufs-ws-header">' +
            '<div class="ufs-ws-order">' +
              '<span style="font-size:13px;color:#64748b;font-weight:700;">Tracking ID:</span>' +
              '<span class="ufs-ws-order-id">#' + escapeHtml(shipment.tracking_number) + '</span>' +
              '<span class="ufs-verified-pill">' + icon("check", "ufs-inline-icon-sm") + ' Verified</span>' +
            '</div>' +
            '<div class="ufs-header-actions">' +
              '<button type="button" class="ufs-act-btn" id="ufs-jump-docs">' + icon("doc", "ufs-inline-icon-sm") + ' Documentation (' + documents.length + ')</button>' +
              '<a href="' + escapeHtml(shipment.receipt_url) + '" target="_blank" class="ufs-act-btn primary">' + icon("printer", "ufs-inline-icon-sm") + ' Print Receipt</a>' +
            '</div>' +
          '</div>' +

          // ===== Real Google Maps (with other locations per admin toggle + smooth slow live motion) =====
          '<div class="ufs-gmap-card">' +
            mapTabsHtml +
            '<div class="ufs-gmap-stage' + (defaultMap.kind === "route" ? ' is-route-mode' : '') + (isActivelyMoving ? ' is-moving' : '') + '" id="ufs-gmap-stage">' +
              '<div class="ufs-map-skeleton"><span>Loading Google Map…</span></div>' +
              '<iframe id="ufs-gmap-frame" class="ufs-map-frame" title="Shipment Google Map: ' + escapeHtml(defaultMap.title) + '" src="' + escapeHtml(defaultMap.embedUrl) + '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" tabindex="-1"></iframe>' +
              '<div class="ufs-map-vignette"></div>' +

              '<div class="ufs-map-pin-anchor" id="ufs-gmap-pin" style="--ufs-accent:' + defaultMap.color + ';--ufs-accent-soft:' + defaultMap.soft + ';">' +
                '<span class="ufs-pin-pulse"></span>' +
                '<span class="ufs-pin-pulse delay"></span>' +
                '<span class="ufs-pin-shadow"></span>' +
                '<div class="ufs-pin"><div class="ufs-pin-inner" id="ufs-gmap-pin-inner">' + defaultMap.icon + '</div></div>' +
                '<div class="ufs-pin-callout">' +
                  '<div class="ufs-callout-status"><span class="ufs-callout-dot"></span><span id="ufs-gmap-callout-status">' + escapeHtml(defaultMap.badge) + '</span></div>' +
                  '<div class="ufs-callout-loc" id="ufs-gmap-callout-loc">' + escapeHtml(defaultMap.title) + '</div>' +
                  '<div class="ufs-callout-time" id="ufs-gmap-callout-time">' + escapeHtml(defaultMap.time) + '</div>' +
                '</div>' +
              '</div>' +

              '<div class="ufs-gmap-badge-top">' +
                '<div class="ufs-map-live"><span class="ufs-live-dot"></span> <span id="ufs-gmap-kicker">' + escapeHtml(defaultMap.kicker) + '</span></div>' +
                '<div class="ufs-map-topcard-title" id="ufs-gmap-title">' + escapeHtml(defaultMap.title) + '</div>' +
                '<div class="ufs-map-topcard-sub" id="ufs-gmap-sub">' + escapeHtml(defaultMap.sub) + '</div>' +
              '</div>' +

              '<a class="ufs-gmap-open-btn" id="ufs-gmap-open" href="' + escapeHtml(defaultMap.openUrl) + '" target="_blank" rel="noopener">' +
                '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>' +
                'Open in Google Maps' +
              '</a>' +
            '</div>' +

            '<div class="ufs-slow-motion-strip">' +
              '<div class="ufs-sms-labels">' +
                '<span>' + escapeHtml(showOther ? shipment.origin : "Current Verified Location") + '</span>' +
                '<span style="color:#0f3c69;">' + escapeHtml(shipment.status_label) + (isActivelyMoving ? ' &bull; Live Transit Motion' : '') + '</span>' +
                (showOther ? '<span>' + escapeHtml(shipment.destination) + '</span>' : '') +
              '</div>' +
              '<div class="ufs-sms-track">' +
                '<span class="ufs-sms-track-done" style="width:' + escapeHtml(shipment.progress_percent) + '%;"></span>' +
                '<span class="ufs-sms-track-dash" style="left:' + escapeHtml(shipment.progress_percent) + '%;"></span>' +
                '<div class="ufs-sms-mover' + (isActivelyMoving ? ' is-moving' : '') + '" style="left:' + escapeHtml(Math.min(96, Math.max(4, shipment.progress_percent))) + '%;">' + freightIcon(shipment.freight_mode) + '</div>' +
              '</div>' +
            '</div>' +

            '<div class="ufs-gmap-telemetry">' +
              '<div class="ufs-tele-item"><div class="ufs-tele-icon">' + ICONS.mapPin + '</div><div style="min-width:0;"><div class="ufs-tele-label">Current Location</div><div class="ufs-tele-val">' + escapeHtml(currentLocation) + '</div></div></div>' +
              '<div class="ufs-tele-item"><div class="ufs-tele-icon">' + ICONS.speed + '</div><div style="min-width:0;"><div class="ufs-tele-label">Speed</div><div class="ufs-tele-val">' + escapeHtml(shipment.current_speed || (shipment.status === "delivered" ? "0 mph" : "58 mph")) + '</div></div></div>' +
              '<div class="ufs-tele-item"><div class="ufs-tele-icon">' + ICONS.route + '</div><div style="min-width:0;"><div class="ufs-tele-label">Distance Left</div><div class="ufs-tele-val">' + escapeHtml(shipment.distance_remaining || (shipment.status === "delivered" ? "0 km" : "In route")) + '</div></div></div>' +
              '<div class="ufs-tele-item"><div class="ufs-tele-icon">' + ICONS.clock + '</div><div style="min-width:0;"><div class="ufs-tele-label">Last Stop</div><div class="ufs-tele-val">' + escapeHtml(lastScanTime) + '</div></div></div>' +
            '</div>' +
          '</div>' +

          // ===== Main Info Tabbed Card =====
          '<div class="ufs-tabs-card" id="ufs-main-info-tabs">' +
            '<div class="ufs-tabs-head">' +
              '<h3 class="ufs-tabs-title">Main Information</h3>' +
              '<div class="ufs-tabs-nav" role="tablist">' +
                '<button type="button" class="ufs-tab-btn is-active" data-tab="vehicle">Vehicle</button>' +
                '<button type="button" class="ufs-tab-btn" data-tab="order">Order &amp; Profile</button>' +
                '<button type="button" class="ufs-tab-btn" data-tab="driver">Driver Information</button>' +
                '<button type="button" class="ufs-tab-btn" data-tab="welfare">Pet Safety &amp; Welfare</button>' +
                '<button type="button" class="ufs-tab-btn" data-tab="docs">Document Centre (' + documents.length + ')</button>' +
                '<button type="button" class="ufs-tab-btn" data-tab="photos">Photo Updates</button>' +
              '</div>' +
            '</div>' +
            '<div class="ufs-tabs-body">' +
              '<div class="ufs-tab-pane is-active" data-pane="vehicle">' + vehicleTabHtml + '</div>' +
              '<div class="ufs-tab-pane" data-pane="order">' + orderTabHtml + '</div>' +
              '<div class="ufs-tab-pane" data-pane="driver">' + driverTabHtml + '</div>' +
              '<div class="ufs-tab-pane" data-pane="welfare">' + welfareTabHtml + '</div>' +
              '<div class="ufs-tab-pane" data-pane="docs">' + docsTabHtml + '</div>' +
              '<div class="ufs-tab-pane" data-pane="photos">' + photosTabHtml + '</div>' +
            '</div>' +
          '</div>' +

          // ===== Professional Numbered Transportation Journey Timeline =====
          '<div class="ufs-journey-card">' +
            '<h3 style="margin:0 0 20px;font-size:18px;font-weight:800;color:#091f38;">Transportation Journey</h3>' +
            '<div class="ufs-journey-list">' + journeyHtml + '</div>' +
            (checkpointsHtml ? '<div style="margin-top:22px;"><h4 style="margin:0 0 6px;font-size:13.5px;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:#64748b;">Verified Journey Checkpoints</h4>' + checkpointsHtml + '</div>' : '') +
          '</div>' +

          // ===== Company Registration & Authority Bar =====
          '<div class="ufs-authority-grid" style="border-radius:16px;overflow:hidden;">' +
            '<div class="ufs-authority-item">' +
              '<div style="font-size:11px;font-weight:800;color:#FF8C20;text-transform:uppercase;letter-spacing:1px;">Official Registration &amp; Authority</div>' +
              '<div style="font-size:14px;font-weight:700;margin-top:4px;">' + escapeHtml(company.legal_name) + '</div>' +
              '<div style="font-size:12px;color:#cbd5e1;margin-top:4px;">Original Broker Authority Granted: <strong>' + escapeHtml(company.broker_authority_date) + '</strong></div>' +
              '<div style="font-size:12px;color:#cbd5e1;margin-top:2px;">USDOT Registration: <strong>' + escapeHtml(company.usdot_registration_date) + '</strong></div>' +
            '</div>' +
            '<div class="ufs-authority-item">' +
              '<div style="font-size:11px;font-weight:800;color:#FF8C20;text-transform:uppercase;letter-spacing:1px;">Global Logistics Heritage</div>' +
              '<div style="font-size:14px;font-weight:700;margin-top:4px;">Over ' + escapeHtml(company.years_experience) + ' Years Experience</div>' +
              '<div style="font-size:12px;color:#cbd5e1;margin-top:4px;">' + escapeHtml(company.deliveries_completed) + '</div>' +
              '<div style="font-size:12px;color:#cbd5e1;margin-top:2px;">Worldwide Land, Air &amp; Sea Freight</div>' +
            '</div>' +
            '<div class="ufs-authority-item">' +
              '<div style="font-size:11px;font-weight:800;color:#FF8C20;text-transform:uppercase;letter-spacing:1px;">24/7 Support Line</div>' +
              '<div style="font-size:18px;font-weight:800;margin-top:4px;color:#ffffff;">' + escapeHtml(company.phone) + '</div>' +
              '<div style="font-size:12px;color:#cbd5e1;margin-top:4px;">' + escapeHtml(company.email) + '</div>' +
            '</div>' +
          '</div>' +
        '</div>' +
      '</div>';

    resultSection.classList.add("is-visible");

    // Wire up tab switching
    function activateTab(tabKey) {
      resultInner.querySelectorAll(".ufs-tab-btn").forEach(function (b) {
        b.classList.toggle("is-active", b.getAttribute("data-tab") === tabKey);
      });
      resultInner.querySelectorAll(".ufs-tab-pane").forEach(function (p) {
        p.classList.toggle("is-active", p.getAttribute("data-pane") === tabKey);
      });
    }

    resultInner.querySelectorAll(".ufs-tab-btn").forEach(function (btn) {
      btn.addEventListener("click", function () { activateTab(btn.getAttribute("data-tab")); });
    });

    var jumpDocs = document.getElementById("ufs-jump-docs");
    if (jumpDocs) {
      jumpDocs.addEventListener("click", function () {
        activateTab("docs");
        document.getElementById("ufs-main-info-tabs")?.scrollIntoView({ behavior: "smooth", block: "center" });
      });
    }

    // Wire up Customer Delivery Confirmation
    var confirmForm = document.getElementById("ufs-confirm-delivery-form");
    if (confirmForm) {
      confirmForm.addEventListener("submit", function (ev) {
        ev.preventDefault();
        var submitBtn = confirmForm.querySelector("button[type='submit']");
        if (submitBtn) submitBtn.disabled = true;

        fetch(shipment.confirm_url, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": csrfToken
          },
          body: JSON.stringify({
            confirmed_by_name: confirmForm.querySelector("[name='confirmed_by_name']").value,
            confirmed_by_note: confirmForm.querySelector("[name='confirmed_by_note']").value
          })
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && res.confirmed) {
              runTrackingLookup(shipment.tracking_number, true);
            }
          })
          .catch(function () {
            if (submitBtn) submitBtn.disabled = false;
          });
      });
    }

    // Wire up Google Maps stage & multi-location selector tabs
    var stage = document.getElementById("ufs-gmap-stage");
    var frame = document.getElementById("ufs-gmap-frame");
    if (frame && stage) {
      frame.addEventListener("load", function () { stage.classList.add("is-loaded"); });
      setTimeout(function () { stage.classList.add("is-loaded"); }, 2200);
    }

    if (showOther && stage && frame) {
      var tabBtns = resultInner.querySelectorAll(".ufs-gmap-tab");
      tabBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
          var id = btn.getAttribute("data-gmap-id");
          var target = mapLocations.find(function (l) { return l.id === id; });
          if (!target) return;

          tabBtns.forEach(function (b) { b.classList.toggle("is-active", b === btn); });
          stage.classList.remove("is-loaded");
          stage.classList.toggle("is-route-mode", target.kind === "route");

          frame.title = target.label + ": " + target.title;
          frame.src = target.embedUrl;

          var kicker = document.getElementById("ufs-gmap-kicker");
          var titleEl = document.getElementById("ufs-gmap-title");
          var subEl = document.getElementById("ufs-gmap-sub");
          var openEl = document.getElementById("ufs-gmap-open");
          var pin = document.getElementById("ufs-gmap-pin");
          var pinInner = document.getElementById("ufs-gmap-pin-inner");
          var cStatus = document.getElementById("ufs-gmap-callout-status");
          var cLoc = document.getElementById("ufs-gmap-callout-loc");
          var cTime = document.getElementById("ufs-gmap-callout-time");

          if (kicker) kicker.textContent = target.kicker;
          if (titleEl) titleEl.textContent = target.title;
          if (subEl) subEl.textContent = target.sub;
          if (openEl) openEl.href = target.openUrl;

          if (pin && target.kind === "pin") {
            pin.style.setProperty("--ufs-accent", target.color);
            pin.style.setProperty("--ufs-accent-soft", target.soft);
            if (pinInner) pinInner.innerHTML = target.icon;
            if (cStatus) cStatus.textContent = target.badge;
            if (cLoc) cLoc.textContent = target.title;
            if (cTime) cTime.textContent = target.time;
          }
        });
      });
    }

    setTimeout(function () {
      resultSection.scrollIntoView({ behavior: "smooth", block: "start" });
    }, 120);
  }

  function runTrackingLookup(code, skipAnimation) {
    var cleanCode = (code || "").trim().toUpperCase();
    if (!cleanCode) return;

    if (!skipAnimation) {
      showScanningPhase(cleanCode);
    }

    var fetchPromise = fetch(lookupUrl, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify({ tracking_number: cleanCode })
    }).then(function (res) {
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    });

    var delay = skipAnimation
      ? Promise.resolve()
      : new Promise(function (resolve) { setTimeout(resolve, 2350); });

    Promise.all([fetchPromise, delay])
      .then(function (results) {
        var response = results[0];
        if (response.ok && response.data && response.data.found) {
          if (skipAnimation) {
            renderShipmentDashboard(response.data.shipment, response.data.company);
          } else {
            showVerifiedPhase();
            setTimeout(function () {
              closeModal();
              renderShipmentDashboard(response.data.shipment, response.data.company);
            }, 1600);
          }
        } else {
          var errMsg = (response.data && response.data.message) || "We could not find a shipment with that tracking reference.";
          showNotFoundPhase(errMsg);
        }
      })
      .catch(function () {
        showNotFoundPhase("Network error while contacting Universal Freight Systems tracking servers. Please try again.");
      });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    runTrackingLookup(input.value, false);
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && overlay.classList.contains("is-open")) {
      closeModal();
    }
  });

  var initialCode = form.getAttribute("data-initial-code");
  if (initialCode) {
    input.value = initialCode;
    setTimeout(function () { runTrackingLookup(initialCode, false); }, 450);
  }
})();
