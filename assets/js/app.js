// KINET front-end helpers
// KINET front-end helpers
(function () {
  var els = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add("in");
            io.unobserve(e.target);
          }
        });
      },
      { threshold: 0.12 },
    );
    els.forEach(function (el) {
      io.observe(el);
    });
  } else
    els.forEach(function (el) {
      el.classList.add("in");
    });
  var f = document.getElementById("newsletter");
  if (f)
    f.addEventListener("submit", function (ev) {
      ev.preventDefault();
      f.hidden = true;
      document.getElementById("news-msg").hidden = false;
    });
})();
