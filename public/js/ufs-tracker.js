/**
 * Universal Freight Systems — Animated Barcode Scanner & Live Shipment Tracking Engine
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

  function escapeHtml(str) {
    if (str === null || str === undefined) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function renderBarcodeSpans() {
    return barcodeWidths
      .map(function (w) {
        return '<span style="width:' + w + 'px"></span>';
      })
      .join("");
  }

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

    setTimeout(function () {
      if (bar) bar.style.width = "38%";
    }, 120);

    setTimeout(function () {
      if (bar) bar.style.width = "74%";
      if (caption) caption.textContent = "Verifying USDOT & Broker Authority manifest...";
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
        '<div class="ufs-verified-badge">&#10003; VERIFIED</div>' +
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
    if (closeBtn) {
      closeBtn.addEventListener("click", closeModal);
    }
  }

  function closeModal() {
    overlay.classList.remove("is-open");
    document.body.style.overflow = "";
  }

  var ICONS = {
    plane: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>',
    ship: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/><path d="M12 2v3"/></svg>',
    truck: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>',
    clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    pkg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
    customs: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
    checkCircle: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    alertTriangle: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
    check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
    mapPin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    building: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    scale: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>',
    route: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/></svg>'
  };

  function freightIcon(mode) {
    if (mode === "air") return ICONS.plane;
    if (mode === "sea") return ICONS.ship;
    return ICONS.truck;
  }

  function renderShipmentDashboard(shipment, company) {
    var stages = [
      { key: "pending", label: "Pending" },
      { key: "picked_up", label: "Picked Up" },
      { key: "in_transit", label: "In Transit" },
      { key: "customs_clearance", label: "Hub / Customs" },
      { key: "out_for_delivery", label: "Out for Delivery" },
      { key: "delivered", label: "Delivered" }
    ];

    var activeIdx = stages.findIndex(function (s) { return s.key === shipment.status; });
    if (activeIdx === -1) activeIdx = 2;

    var statusThemes = {
      pending: { color: "#f59e0b", soft: "rgba(245,158,11,0.16)", icon: ICONS.clock },
      picked_up: { color: "#0ea5e9", soft: "rgba(14,165,233,0.16)", icon: ICONS.pkg },
      in_transit: { color: "#2563eb", soft: "rgba(37,99,235,0.16)", icon: freightIcon(shipment.freight_mode) },
      customs_clearance: { color: "#8b5cf6", soft: "rgba(139,92,246,0.16)", icon: ICONS.customs },
      out_for_delivery: { color: "#ff8c20", soft: "rgba(255,140,32,0.18)", icon: ICONS.truck },
      delivered: { color: "#16a34a", soft: "rgba(22,163,74,0.16)", icon: ICONS.checkCircle },
      on_hold: { color: "#ef4444", soft: "rgba(239,68,68,0.16)", icon: ICONS.alertTriangle }
    };
    var theme = statusThemes[shipment.status] || statusThemes.in_transit;

    var currentLocation = shipment.current_location || shipment.origin;
    var showOtherLocations = Boolean(shipment.show_other_locations);
    var allUpdates = shipment.updates || [];
    var latestUpdate = allUpdates.length ? allUpdates[0] : null;
    var lastScanTime = latestUpdate ? latestUpdate.occurred_at : "Just now";
    var lastRemark = latestUpdate && latestUpdate.remark ? latestUpdate.remark : "Shipment scanned at this facility.";

    function normLoc(loc) {
      return String(loc || "").trim().toLowerCase();
    }

    function buildPlaceEmbedUrl(loc) {
      return "https://maps.google.com/maps?q=" + encodeURIComponent(loc) + "&t=m&z=12&ie=UTF8&iwloc=&output=embed";
    }

    function buildPlaceLinkUrl(loc) {
      return "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(loc);
    }

    function buildRouteEmbedUrl() {
      var daddr = shipment.destination;
      if (currentLocation && normLoc(currentLocation) !== normLoc(shipment.origin) && normLoc(currentLocation) !== normLoc(shipment.destination)) {
        daddr = currentLocation + " to:" + shipment.destination;
      }
      return "https://maps.google.com/maps?saddr=" + encodeURIComponent(shipment.origin) + "&daddr=" + encodeURIComponent(daddr) + "&ie=UTF8&output=embed";
    }

    function buildRouteLinkUrl() {
      var url = "https://www.google.com/maps/dir/?api=1&origin=" + encodeURIComponent(shipment.origin) + "&destination=" + encodeURIComponent(shipment.destination);
      if (currentLocation && normLoc(currentLocation) !== normLoc(shipment.origin) && normLoc(currentLocation) !== normLoc(shipment.destination)) {
        url += "&waypoints=" + encodeURIComponent(currentLocation);
      }
      return url;
    }

    var mapLocations = [
      {
        id: "current",
        kind: "pin",
        label: "Current Location",
        badge: shipment.status_label,
        kicker: "LIVE LOCATION",
        location: currentLocation,
        sub: lastRemark,
        time: "Last scan: " + lastScanTime,
        color: theme.color,
        soft: theme.soft,
        icon: theme.icon,
        embedUrl: buildPlaceEmbedUrl(currentLocation),
        openUrl: buildPlaceLinkUrl(currentLocation)
      }
    ];

    if (showOtherLocations) {
      mapLocations.unshift({
        id: "route",
        kind: "route",
        label: "Full Route",
        badge: "FULL ROUTE",
        kicker: "ROUTE OVERVIEW",
        location: shipment.origin + " → " + shipment.destination,
        sub: "Showing route through " + currentLocation,
        time: "",
        color: "#0f3c69",
        soft: "rgba(15,60,105,0.14)",
        icon: ICONS.route,
        embedUrl: buildRouteEmbedUrl(),
        openUrl: buildRouteLinkUrl()
      });

      var seenLocs = {};
      seenLocs[normLoc(currentLocation)] = true;

      if (shipment.origin && !seenLocs[normLoc(shipment.origin)]) {
        seenLocs[normLoc(shipment.origin)] = true;
        mapLocations.push({
          id: "origin",
          kind: "pin",
          label: "Origin",
          badge: "ORIGIN",
          kicker: "DISPATCH ORIGIN",
          location: shipment.origin,
          sub: "Dispatched: " + (shipment.dispatch_date || "Confirmed"),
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
        if (!key || seenLocs[key] || key === normLoc(shipment.destination)) return;
        seenLocs[key] = true;
        var ut = statusThemes[u.status] || statusThemes.in_transit;
        mapLocations.push({
          id: "stop-" + idx,
          kind: "pin",
          label: u.location.split(",")[0],
          badge: u.status_label,
          kicker: "MILESTONE STOP",
          location: u.location,
          sub: u.remark || "Shipment scanned at this stop.",
          time: u.occurred_at,
          color: ut.color,
          soft: ut.soft,
          icon: ut.icon,
          embedUrl: buildPlaceEmbedUrl(u.location),
          openUrl: buildPlaceLinkUrl(u.location)
        });
      });

      if (shipment.destination && !seenLocs[normLoc(shipment.destination)]) {
        seenLocs[normLoc(shipment.destination)] = true;
        mapLocations.push({
          id: "destination",
          kind: "pin",
          label: "Destination",
          badge: "DESTINATION",
          kicker: "FINAL DESTINATION",
          location: shipment.destination,
          sub: "Est. Delivery: " + (shipment.estimated_delivery_date || "Scheduled"),
          time: shipment.estimated_delivery_date || "Arrival Point",
          color: "#ea580c",
          soft: "rgba(234,88,12,0.14)",
          icon: ICONS.mapPin,
          embedUrl: buildPlaceEmbedUrl(shipment.destination),
          openUrl: buildPlaceLinkUrl(shipment.destination)
        });
      }
    }

    var mapSrc = buildPlaceEmbedUrl(currentLocation);
    var mapsLink = buildPlaceLinkUrl(currentLocation);

    var mapTabsHtml = "";
    if (showOtherLocations) {
      mapTabsHtml =
        '<div class="ufs-map-tabs" role="tablist" aria-label="Shipment map locations">' +
          mapLocations.map(function (loc) {
            var isActive = loc.id === "current";
            return (
              '<button type="button" class="ufs-map-tab' + (isActive ? ' is-active' : '') + '" data-map-id="' + escapeHtml(loc.id) + '" style="--ufs-accent:' + loc.color + ';">' +
                '<span class="ufs-inline-icon">' + loc.icon + '</span>' +
                '<span>' + escapeHtml(loc.label) + '</span>' +
              '</button>'
            );
          }).join("") +
        '</div>';
    }

    var chipsHtml = stages
      .map(function (st, i) {
        var cls = i < activeIdx ? "is-done" : (i === activeIdx ? "is-active" : "");
        if (shipment.status === "on_hold" && i === activeIdx) cls = "is-hold";
        return (
          '<div class="ufs-chip ' + cls + '" style="--ufs-accent:' + theme.color + ';">' +
            '<span class="ufs-chip-dot">' + (i < activeIdx ? '<span class="ufs-chip-check">' + ICONS.check + '</span>' : (i + 1)) + '</span>' +
            '<span>' + escapeHtml(st.label) + '</span>' +
          '</div>'
        );
      })
      .join("");

    var photoHtml = shipment.image_url
      ? '<a href="' + escapeHtml(shipment.image_url) + '" target="_blank" title="View full package photo"><img src="' + escapeHtml(shipment.image_url) + '" alt="' + escapeHtml(shipment.item_name) + '"></a>'
      : '<div class="ufs-photo-placeholder">' +
          '<div class="ufs-placeholder-icon">' + freightIcon(shipment.freight_mode) + '</div>' +
          '<div style="font-weight:800;color:#091f38;">' + escapeHtml(shipment.freight_mode_label) + '</div>' +
          '<div style="font-size:12px;margin-top:4px;">Verified Universal Freight Systems Package</div>' +
        '</div>';

    var refundableHtml = "";
    if (shipment.refundable_fee_amount || shipment.refundable_fee_status !== "none") {
      refundableHtml =
        '<div class="ufs-refund-card">' +
          '<div class="ufs-refund-icon">' + ICONS.customs + '</div>' +
          '<div style="flex:1;min-width:200px;">' +
            '<div class="ufs-info-label" style="color:#9a3412;">Refundable Security / Clearance Fee</div>' +
            '<div style="font-size:18px;font-weight:800;color:#091f38;margin-top:2px;">' +
              (shipment.refundable_fee_amount ? "$" + escapeHtml(shipment.refundable_fee_amount) + " USD" : "") +
            '</div>' +
            '<div style="font-size:13px;font-weight:700;color:#c2410c;margin-top:2px;">' + escapeHtml(shipment.refundable_fee_status_label) + '</div>' +
            (shipment.refundable_fee_note ? '<p style="margin:6px 0 0;font-size:13px;color:#7c2d12;line-height:1.55;">' + escapeHtml(shipment.refundable_fee_note) + '</p>' : '') +
          '</div>' +
          '<span class="ufs-refund-badge">100% REFUNDABLE</span>' +
        '</div>';
    }

    var visibleUpdates = showOtherLocations ? allUpdates : (latestUpdate ? [latestUpdate] : []);

    var updatesHtml = visibleUpdates
      .map(function (u, i) {
        var t = statusThemes[u.status] || statusThemes.in_transit;
        var locBtn = showOtherLocations
          ? '<button type="button" class="ufs-tl-map-btn" data-jump-loc="' + escapeHtml(u.location) + '"><span class="ufs-inline-icon ufs-inline-icon-sm">' + ICONS.mapPin + '</span>View on map</button>'
          : '';
        return (
          '<div class="ufs-tl-item' + (i === 0 ? ' is-latest' : '') + '" style="--ufs-accent:' + t.color + ';">' +
            '<span class="ufs-tl-dot"></span>' +
            '<div class="ufs-tl-head">' +
              '<span class="ufs-tl-status" style="background:' + t.soft + ';color:' + t.color + ';">' + escapeHtml(u.status_label) + '</span>' +
              '<span class="ufs-tl-time">' + escapeHtml(u.occurred_at) + '</span>' +
            '</div>' +
            '<div class="ufs-tl-loc-row">' +
              '<div class="ufs-tl-loc"><span class="ufs-inline-icon" style="color:' + t.color + ';">' + ICONS.mapPin + '</span>' + escapeHtml(u.location) + '</div>' +
              locBtn +
            '</div>' +
            (u.remark ? '<div class="ufs-tl-remark">' + escapeHtml(u.remark) + '</div>' : '') +
          '</div>'
        );
      })
      .join("");

    var routeStripHtml = showOtherLocations
      ? '<div class="ufs-route-strip" style="--ufs-accent:' + theme.color + ';">' +
          '<button type="button" class="ufs-route-node ufs-route-btn" data-jump-loc="' + escapeHtml(shipment.origin) + '">' +
            '<span class="ufs-route-icon origin">A</span>' +
            '<div><div class="ufs-info-label">Origin</div><div class="ufs-route-val">' + escapeHtml(shipment.origin) + '</div></div>' +
          '</button>' +
          '<div class="ufs-route-line"><span></span></div>' +
          '<button type="button" class="ufs-route-node current ufs-route-btn" data-jump-loc="' + escapeHtml(currentLocation) + '">' +
            '<span class="ufs-route-icon now">' + theme.icon + '</span>' +
            '<div><div class="ufs-info-label" style="color:' + theme.color + ';">Current Location</div><div class="ufs-route-val">' + escapeHtml(currentLocation) + '</div></div>' +
          '</button>' +
          '<div class="ufs-route-line future"><span></span></div>' +
          '<button type="button" class="ufs-route-node ufs-route-btn" data-jump-loc="' + escapeHtml(shipment.destination) + '">' +
            '<span class="ufs-route-icon dest">B</span>' +
            '<div><div class="ufs-info-label">Destination</div><div class="ufs-route-val">' + escapeHtml(shipment.destination) + '</div></div>' +
          '</button>' +
        '</div>'
      : '<div class="ufs-route-strip is-single" style="--ufs-accent:' + theme.color + ';">' +
          '<div class="ufs-route-node current">' +
            '<span class="ufs-route-icon now">' + theme.icon + '</span>' +
            '<div><div class="ufs-info-label" style="color:' + theme.color + ';">Current Verified Location</div><div class="ufs-route-val">' + escapeHtml(currentLocation) + '</div></div>' +
          '</div>' +
        '</div>';

    resultInner.innerHTML =
      '<div class="ufs-result-card">' +
        '<div class="ufs-result-banner">' +
          '<div>' +
            '<div style="display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:800;letter-spacing:1.6px;color:#FF8C20;text-transform:uppercase;margin-bottom:4px;"><span class="ufs-inline-icon ufs-inline-icon-sm">' + ICONS.checkCircle + '</span> SHIPMENT VERIFIED &bull; ' + escapeHtml(shipment.freight_mode_label) + '</div>' +
            '<div style="font-family:monospace;font-size:28px;font-weight:900;letter-spacing:2px;">' + escapeHtml(shipment.tracking_number) + '</div>' +
            '<div style="font-size:13.5px;color:#cbd5e1;margin-top:4px;">' + escapeHtml(shipment.item_name) + ' (' + escapeHtml(shipment.package_category) + ')</div>' +
          '</div>' +
          '<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">' +
            '<span class="ufs-status-pill" style="color:' + theme.color + ';background:' + theme.soft + ';border-color:' + theme.color + ';"><span class="dot"></span>' + escapeHtml(shipment.status_label) + '</span>' +
            '<a href="' + escapeHtml(shipment.receipt_url) + '" target="_blank" class="ufs-banner-btn">Print Official Receipt</a>' +
          '</div>' +
        '</div>' +

        // ===== Live Google Map (Current Location Only or Multi-Location per Admin Toggle) =====
        mapTabsHtml +
        '<div class="ufs-map-wrap">' +
          '<div class="ufs-map-skeleton"><span>Loading live location map…</span></div>' +
          '<iframe class="ufs-map-frame" title="Current shipment location: ' + escapeHtml(currentLocation) + '" src="' + escapeHtml(mapSrc) + '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" tabindex="-1"></iframe>' +
          '<div class="ufs-map-vignette"></div>' +

          '<div class="ufs-map-pin-anchor" style="--ufs-accent:' + theme.color + ';--ufs-accent-soft:' + theme.soft + ';">' +
            '<span class="ufs-pin-pulse"></span>' +
            '<span class="ufs-pin-pulse delay"></span>' +
            '<span class="ufs-pin-shadow"></span>' +
            '<div class="ufs-pin"><div class="ufs-pin-inner">' + theme.icon + '</div></div>' +
            '<div class="ufs-pin-callout">' +
              '<div class="ufs-callout-status"><span class="ufs-callout-dot"></span><span class="ufs-callout-status-text">' + escapeHtml(shipment.status_label) + '</span></div>' +
              '<div class="ufs-callout-loc">' + escapeHtml(currentLocation) + '</div>' +
              '<div class="ufs-callout-time">Last scan: ' + escapeHtml(lastScanTime) + '</div>' +
            '</div>' +
          '</div>' +

          '<div class="ufs-map-topcard">' +
            '<div class="ufs-map-live"><span class="ufs-live-dot"></span> <span class="ufs-map-kicker">LIVE LOCATION</span></div>' +
            '<div class="ufs-map-topcard-title">' + escapeHtml(currentLocation) + '</div>' +
            '<div class="ufs-map-topcard-sub">' + escapeHtml(lastRemark) + '</div>' +
          '</div>' +

          '<a class="ufs-map-open" href="' + escapeHtml(mapsLink) + '" target="_blank" rel="noopener">' +
            '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>' +
            'Open in Google Maps' +
          '</a>' +
        '</div>' +

        // ===== Route strip + status chips =====
        '<div class="ufs-route-panel">' +
          routeStripHtml +
          '<div class="ufs-chips-row">' + chipsHtml + '</div>' +
        '</div>' +

        '<div class="ufs-detail-grid">' +
          '<div>' +
            '<div class="ufs-package-photo-card">' +
              photoHtml +
              '<div style="padding:14px 16px;border-top:1px solid #e2e8f0;">' +
                '<div class="ufs-info-label">Verified Package Photo &amp; Specs</div>' +
                '<div style="font-weight:800;color:#091f38;font-size:15px;margin-top:3px;">' + escapeHtml(shipment.item_name) + '</div>' +
                (shipment.description ? '<p style="font-size:12.5px;color:#475569;margin:6px 0 0;line-height:1.5;">' + escapeHtml(shipment.description) + '</p>' : '') +
              '</div>' +
            '</div>' +
          '</div>' +

          '<div>' +
            '<div class="ufs-info-grid">' +
              '<div class="ufs-info-box"><div class="ufs-info-label ufs-info-label-icon"><span class="ufs-inline-icon">' + ICONS.user + '</span>Recipient / Client</div><div class="ufs-info-val">' + escapeHtml(shipment.recipient_name) + '</div><div class="ufs-info-sub">' + escapeHtml(shipment.destination) + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label ufs-info-label-icon"><span class="ufs-inline-icon">' + ICONS.building + '</span>Shipper / Origin</div><div class="ufs-info-val">' + escapeHtml(shipment.sender_name) + '</div><div class="ufs-info-sub">' + escapeHtml(shipment.origin) + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label ufs-info-label-icon"><span class="ufs-inline-icon">' + ICONS.calendar + '</span>Estimated Delivery</div><div class="ufs-info-val">' + escapeHtml(shipment.estimated_delivery_date || "Scheduled") + '</div><div class="ufs-info-sub">Dispatched: ' + escapeHtml(shipment.dispatch_date || "Confirmed") + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label ufs-info-label-icon"><span class="ufs-inline-icon">' + ICONS.scale + '</span>Weight &amp; Dimensions</div><div class="ufs-info-val">' + escapeHtml(shipment.weight || "Standard") + ' &bull; Qty ' + escapeHtml(shipment.quantity) + '</div><div class="ufs-info-sub">' + escapeHtml(shipment.dimensions || "Verified Crate/Parcel") + '</div></div>' +
            '</div>' +
            refundableHtml +
            '<div class="ufs-tl-card">' +
              '<h3 class="ufs-tl-title">Shipment Milestone History</h3>' +
              '<div class="ufs-tl">' + (updatesHtml || '<p style="color:#64748b;margin:0;">Shipment registered and awaiting next scan.</p>') + '</div>' +
            '</div>' +
          '</div>' +
        '</div>' +

        '<div class="ufs-authority-grid">' +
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
            '<div style="font-size:12px;color:#cbd5e1;margin-top:2px;">Worldwide Land, Air &amp; Sea Freight &mdash; All Packages Safely Delivered</div>' +
          '</div>' +
          '<div class="ufs-authority-item">' +
            '<div style="font-size:11px;font-weight:800;color:#FF8C20;text-transform:uppercase;letter-spacing:1px;">24/7 Official Support Line</div>' +
            '<div style="font-size:18px;font-weight:800;margin-top:4px;color:#ffffff;">' + escapeHtml(company.phone) + '</div>' +
            '<div style="font-size:12px;color:#cbd5e1;margin-top:4px;">Email: ' + escapeHtml(company.email) + '</div>' +
          '</div>' +
        '</div>' +
      '</div>';

    resultSection.classList.add("is-visible");

    var frame = resultInner.querySelector(".ufs-map-frame");
    var mapWrap = resultInner.querySelector(".ufs-map-wrap");
    if (frame && mapWrap) {
      frame.addEventListener("load", function () {
        mapWrap.classList.add("is-loaded");
      });
      setTimeout(function () { mapWrap.classList.add("is-loaded"); }, 2500);
    }

    if (showOtherLocations && frame && mapWrap) {
      var pinAnchor = resultInner.querySelector(".ufs-map-pin-anchor");
      var pinInner = resultInner.querySelector(".ufs-pin-inner");
      var calloutStatusText = resultInner.querySelector(".ufs-callout-status-text");
      var calloutLoc = resultInner.querySelector(".ufs-callout-loc");
      var calloutTime = resultInner.querySelector(".ufs-callout-time");
      var kickerEl = resultInner.querySelector(".ufs-map-kicker");
      var topTitle = resultInner.querySelector(".ufs-map-topcard-title");
      var topSub = resultInner.querySelector(".ufs-map-topcard-sub");
      var openBtn = resultInner.querySelector(".ufs-map-open");
      var tabButtons = resultInner.querySelectorAll(".ufs-map-tab");

      function selectMapLocation(target) {
        if (!target) return;
        tabButtons.forEach(function (btn) {
          btn.classList.toggle("is-active", btn.getAttribute("data-map-id") === target.id);
        });

        mapWrap.classList.remove("is-loaded");
        mapWrap.classList.toggle("is-route-mode", target.kind === "route");

        frame.title = target.label + ": " + target.location;
        frame.src = target.embedUrl;

        if (openBtn) openBtn.href = target.openUrl;
        if (kickerEl) kickerEl.textContent = target.kicker;
        if (topTitle) topTitle.textContent = target.location;
        if (topSub) topSub.textContent = target.sub;

        if (pinAnchor && target.kind === "pin") {
          pinAnchor.style.setProperty("--ufs-accent", target.color);
          pinAnchor.style.setProperty("--ufs-accent-soft", target.soft);
          if (pinInner) pinInner.innerHTML = target.icon;
          if (calloutStatusText) calloutStatusText.textContent = target.badge;
          if (calloutLoc) calloutLoc.textContent = target.location;
          if (calloutTime) calloutTime.textContent = target.time;
        }
      }

      tabButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
          var id = btn.getAttribute("data-map-id");
          var match = mapLocations.find(function (l) { return l.id === id; });
          selectMapLocation(match);
        });
      });

      resultInner.querySelectorAll("[data-jump-loc]").forEach(function (el) {
        el.addEventListener("click", function () {
          var locName = el.getAttribute("data-jump-loc");
          var match = mapLocations.find(function (l) { return normLoc(l.location) === normLoc(locName); });
          if (match) {
            selectMapLocation(match);
            mapWrap.scrollIntoView({ behavior: "smooth", block: "center" });
          }
        });
      });
    }

    setTimeout(function () {
      resultSection.scrollIntoView({ behavior: "smooth", block: "start" });
    }, 120);
  }

  function runTrackingLookup(code) {
    var cleanCode = (code || "").trim().toUpperCase();
    if (!cleanCode) return;

    showScanningPhase(cleanCode);

    var fetchPromise = fetch(lookupUrl, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify({ tracking_number: cleanCode })
    }).then(function (res) {
      return res.json().then(function (data) {
        return { ok: res.ok, data: data };
      });
    });

    var minScanDelay = new Promise(function (resolve) {
      setTimeout(resolve, 2350);
    });

    Promise.all([fetchPromise, minScanDelay])
      .then(function (results) {
        var response = results[0];
        if (response.ok && response.data && response.data.found) {
          showVerifiedPhase();
          setTimeout(function () {
            closeModal();
            renderShipmentDashboard(response.data.shipment, response.data.company);
          }, 1650);
        } else {
          var errMsg =
            (response.data && response.data.message) ||
            "We could not find a shipment with that tracking reference.";
          showNotFoundPhase(errMsg);
        }
      })
      .catch(function () {
        showNotFoundPhase("Network error while contacting Universal Freight Systems tracking servers. Please try again.");
      });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    runTrackingLookup(input.value);
  });

  // Close modal on Escape key
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && overlay.classList.contains("is-open")) {
      closeModal();
    }
  });

  // Auto-trigger if a ?code=UFS-... query parameter was provided (e.g. from client email link)
  var initialCode = form.getAttribute("data-initial-code");
  if (initialCode) {
    input.value = initialCode;
    setTimeout(function () {
      runTrackingLookup(initialCode);
    }, 450);
  }
})();

