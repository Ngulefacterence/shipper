/* Unique vanilla JS for page: eta-calculator */
(function () {
  "use strict";

  var form = document.getElementById("eta-form");
  var departInput = document.getElementById("eta-depart");
  var resetBtn = document.getElementById("eta-reset");
  var emptyBox = document.getElementById("eta-empty");
  var statsBox = document.getElementById("eta-stats");

  if (departInput && !departInput.value) {
    var now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    departInput.value = now.toISOString().slice(0, 16);
  }

  function formatDuration(hours) {
    var h = Math.floor(hours);
    var m = Math.round((hours - h) * 60);
    if (m === 60) { h += 1; m = 0; }
    return h + "h " + m + "m";
  }

  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;

      var origin = document.getElementById("eta-origin").value.trim();
      var dest = document.getElementById("eta-destination").value.trim();
      var miles = parseFloat(document.getElementById("eta-miles").value);
      var mph = parseFloat(document.getElementById("eta-mph").value);
      var departStr = departInput.value;
      var service = document.getElementById("eta-service").value;

      var driveHours = miles / mph;
      var restHours = 0;
      if (service === "solo" && driveHours > 11) {
        var breaks = Math.floor((driveHours - 0.01) / 11);
        restHours = breaks * 10;
      }
      var totalHours = driveHours + restHours;
      var departDate = new Date(departStr);
      var etaDate = new Date(departDate.getTime() + totalHours * 3600000);

      document.getElementById("res-route").textContent = origin + " → " + dest;
      document.getElementById("res-distance").textContent = miles.toLocaleString() + " mi";
      document.getElementById("res-drive").textContent = formatDuration(driveHours);
      document.getElementById("res-rest").textContent = restHours > 0 ? formatDuration(restHours) : "None";
      document.getElementById("res-total").textContent = formatDuration(totalHours);
      document.getElementById("res-eta").textContent = etaDate.toLocaleString(undefined, {
        weekday: "short", month: "short", day: "numeric", year: "numeric",
        hour: "numeric", minute: "2-digit"
      });

      emptyBox.hidden = true;
      statsBox.hidden = false;
    });
  }

  if (resetBtn && form) {
    resetBtn.addEventListener("click", function () {
      form.reset();
      emptyBox.hidden = false;
      statsBox.hidden = true;
    });
  }
})();
