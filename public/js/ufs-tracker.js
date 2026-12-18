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

  function freightIcon(mode) {
    if (mode === "air") return "✈";
    if (mode === "sea") return "🚢";
    return "🚚";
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

    var stepsHtml = stages
      .map(function (st, i) {
        var cls = i < activeIdx ? "is-done" : (i === activeIdx ? "is-active" : "");
        return '<div class="ufs-step-item ' + cls + '">' + escapeHtml(st.label) + "</div>";
      })
      .join("");

    var photoHtml = shipment.image_url
      ? '<a href="' + escapeHtml(shipment.image_url) + '" target="_blank" title="View full package photo"><img src="' + escapeHtml(shipment.image_url) + '" alt="' + escapeHtml(shipment.item_name) + '"></a>'
      : '<div style="height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;text-align:center;color:#475569;background:linear-gradient(135deg,#e2e8f0,#f8fafc);">' +
          '<div style="font-size:44px;margin-bottom:8px;">' + freightIcon(shipment.freight_mode) + '</div>' +
          '<div style="font-weight:800;color:#091f38;">' + escapeHtml(shipment.freight_mode_label) + '</div>' +
          '<div style="font-size:12px;margin-top:4px;">Verified Universal Freight Systems Package</div>' +
        '</div>';

    var refundableHtml = "";
    if (shipment.refundable_fee_amount || shipment.refundable_fee_status !== "none") {
      refundableHtml =
        '<div style="margin-top:20px;padding:18px 20px;border-radius:14px;background:linear-gradient(135deg,#fff7ed,#ffedd5);border:1px solid #fdba74;">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">' +
            '<div>' +
              '<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#9a3412;">Refundable Security / Clearance Fee Protection</div>' +
              '<div style="font-size:17px;font-weight:800;color:#091f38;margin-top:2px;">' +
                (shipment.refundable_fee_amount ? "$" + escapeHtml(shipment.refundable_fee_amount) + " USD &mdash; " : "") +
                escapeHtml(shipment.refundable_fee_status_label) +
              '</div>' +
            '</div>' +
            '<span style="background:#16a34a;color:#fff;padding:6px 14px;border-radius:999px;font-size:11.5px;font-weight:800;">100% REFUNDABLE GUARANTEE</span>' +
          '</div>' +
          (shipment.refundable_fee_note
            ? '<p style="margin:8px 0 0;font-size:13.5px;color:#7c2d12;line-height:1.55;">' + escapeHtml(shipment.refundable_fee_note) + "</p>"
            : "") +
        "</div>";
    }

    var updatesHtml = (shipment.updates || [])
      .map(function (u) {
        return (
          '<div style="position:relative;padding:0 0 18px 24px;border-left:2px solid #cbd5e1;">' +
            '<span style="position:absolute;left:-7px;top:3px;width:12px;height:12px;border-radius:50%;background:#FF8C20;border:2px solid #fff;box-shadow:0 0 0 2px #FF8C20;"></span>' +
            '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:3px;">' +
              '<strong style="color:#091f38;font-size:14px;">' + escapeHtml(u.status_label) + ' &mdash; ' + escapeHtml(u.location) + '</strong>' +
              '<span style="font-size:12px;color:#64748b;font-weight:600;">' + escapeHtml(u.occurred_at) + '</span>' +
            '</div>' +
            (u.remark ? '<div style="font-size:13.5px;color:#475569;">' + escapeHtml(u.remark) + "</div>" : "") +
          "</div>"
        );
      })
      .join("");

    resultInner.innerHTML =
      '<div class="ufs-result-card">' +
        '<div class="ufs-result-banner">' +
          '<div>' +
            '<div style="font-size:11.5px;font-weight:800;letter-spacing:1.6px;color:#FF8C20;text-transform:uppercase;margin-bottom:4px;">&#10003; SHIPMENT VERIFIED &bull; ' + escapeHtml(shipment.freight_mode_label) + '</div>' +
            '<div style="font-family:monospace;font-size:28px;font-weight:900;letter-spacing:2px;">' + escapeHtml(shipment.tracking_number) + '</div>' +
            '<div style="font-size:13.5px;color:#cbd5e1;margin-top:4px;">' + escapeHtml(shipment.item_name) + ' (' + escapeHtml(shipment.package_category) + ')</div>' +
          '</div>' +
          '<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">' +
            '<span class="ufs-status-pill"><span class="dot"></span>' + escapeHtml(shipment.status_label) + '</span>' +
            '<a href="' + escapeHtml(shipment.receipt_url) + '" target="_blank" style="background:#FF8C20;color:#fff;padding:10px 20px;border-radius:999px;font-weight:700;font-size:13.5px;text-decoration:none;box-shadow:0 6px 16px rgba(255,140,32,0.35);">Print Official Receipt</a>' +
          '</div>' +
        '</div>' +

        '<div class="ufs-stepper-wrap">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;font-size:13.5px;">' +
            '<div><strong>Origin:</strong> ' + escapeHtml(shipment.origin) + '</div>' +
            '<div style="color:#0f3c69;font-weight:800;">Current Hub: ' + escapeHtml(shipment.current_location || shipment.origin) + '</div>' +
            '<div><strong>Destination:</strong> ' + escapeHtml(shipment.destination) + '</div>' +
          '</div>' +
          '<div class="ufs-progress-bar-bg">' +
            '<div class="ufs-progress-bar-fill" id="ufs-live-progress-fill" style="width:0%;">' +
              '<div class="ufs-moving-vehicle">' + freightIcon(shipment.freight_mode) + '</div>' +
            '</div>' +
          '</div>' +
          '<div class="ufs-steps-grid">' + stepsHtml + '</div>' +
        '</div>' +

        '<div class="ufs-detail-grid">' +
          '<div>' +
            '<div class="ufs-package-photo-card">' +
              photoHtml +
              '<div style="padding:14px 16px;border-top:1px solid #e2e8f0;">' +
                '<div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#64748b;">Verified Package Photo &amp; Specs</div>' +
                '<div style="font-weight:800;color:#091f38;font-size:15px;margin-top:3px;">' + escapeHtml(shipment.item_name) + '</div>' +
                (shipment.description ? '<p style="font-size:12.5px;color:#475569;margin:6px 0 0;line-height:1.5;">' + escapeHtml(shipment.description) + '</p>' : '') +
              '</div>' +
            '</div>' +
          '</div>' +

          '<div>' +
            '<div class="ufs-info-grid">' +
              '<div class="ufs-info-box"><div class="ufs-info-label">Recipient / Client</div><div class="ufs-info-val">' + escapeHtml(shipment.recipient_name) + '</div><div style="font-size:12px;color:#64748b;margin-top:2px;">' + escapeHtml(shipment.destination) + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label">Shipper / Origin</div><div class="ufs-info-val">' + escapeHtml(shipment.sender_name) + '</div><div style="font-size:12px;color:#64748b;margin-top:2px;">' + escapeHtml(shipment.origin) + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label">Estimated Delivery</div><div class="ufs-info-val">' + escapeHtml(shipment.estimated_delivery_date || "Scheduled") + '</div><div style="font-size:12px;color:#64748b;margin-top:2px;">Dispatched: ' + escapeHtml(shipment.dispatch_date || "Confirmed") + '</div></div>' +
              '<div class="ufs-info-box"><div class="ufs-info-label">Weight &amp; Dimensions</div><div class="ufs-info-val">' + escapeHtml(shipment.weight || "Standard") + ' &bull; Qty ' + escapeHtml(shipment.quantity) + '</div><div style="font-size:12px;color:#64748b;margin-top:2px;">' + escapeHtml(shipment.dimensions || "Verified Crate/Parcel") + '</div></div>' +
            '</div>' +
            refundableHtml +
            '<div style="margin-top:24px;">' +
              '<h3 style="margin:0 0 14px;font-size:16px;font-weight:800;color:#091f38;">Live Shipment Milestone History</h3>' +
              '<div style="padding-left:6px;">' + (updatesHtml || '<p style="color:#64748b;">Shipment registered and awaiting next scan.</p>') + '</div>' +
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

    setTimeout(function () {
      var fill = document.getElementById("ufs-live-progress-fill");
      if (fill) {
        fill.style.width = shipment.progress_percent + "%";
      }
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

