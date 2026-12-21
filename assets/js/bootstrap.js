document.addEventListener("click", function (e) {
  var toggle = e.target.closest("[data-toggle='dropdown']");
  document.querySelectorAll(".dropdown.open").forEach(function (el) {
    if (!toggle || !el.contains(toggle)) el.classList.remove("open");
  });
  if (toggle) {
    e.preventDefault();
    toggle.parentElement.classList.toggle("open");
  }
});
