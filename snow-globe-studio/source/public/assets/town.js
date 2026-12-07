(function () {
  var root = document.documentElement;
  root.dataset.js = "on";

  // one orchestrated arrival: rule pass, then the venue object plays once
  requestAnimationFrame(function () { document.body.dataset.enter = ""; });

  var scene = document.querySelector(".scene");
  if (scene && "IntersectionObserver" in window) {
    var seen = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { scene.dataset.play = ""; seen.disconnect(); }
      });
    }, { threshold: 0.25 });
    seen.observe(scene);
  } else if (scene) {
    scene.dataset.play = "";
  }

  // native submit only: say what is happening, never intercept the navigation
  document.querySelectorAll("form[data-form]").forEach(function (form) {
    form.addEventListener("submit", function () {
      var status = form.querySelector("[data-status]");
      if (status && form.checkValidity()) {
        status.textContent = form.method === "post" ? "Sending…" : "Opening…";
      }
    });
  });

  window.addEventListener("pageshow", function () {
    document.querySelectorAll("[data-status]").forEach(function (s) { s.textContent = ""; });
  });
})();
