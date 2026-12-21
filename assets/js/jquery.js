/* Minimal DOM/ready/AJAX compatibility helper for offline preview */
(function (w) {
  function MiniQ(sel) {
    this.els = typeof sel === "string" ? Array.prototype.slice.call(document.querySelectorAll(sel)) :
               sel === document ? [document] : [];
  }
  MiniQ.prototype.ready = function (fn) {
    if (document.readyState !== "loading") fn();
    else document.addEventListener("DOMContentLoaded", fn);
    return this;
  };
  MiniQ.prototype.dataTable = function () {
    this.els.forEach(function (tbl) {
      if (tbl.dataset.dtInit) return;
      tbl.dataset.dtInit = "1";
      var wrap = document.createElement("div");
      wrap.className = "dataTables_wrapper";
      var bar = document.createElement("div");
      bar.className = "dt-controls";
      var rows = Array.prototype.slice.call(tbl.querySelectorAll("tbody tr"));
      var info = document.createElement("span");
      info.textContent = "Showing " + rows.length + " entries";
      var label = document.createElement("label");
      label.textContent = "Search: ";
      var input = document.createElement("input");
      input.type = "search";
      input.placeholder = "Filter table...";
      input.addEventListener("input", function () {
        var q = input.value.toLowerCase();
        var shown = 0;
        rows.forEach(function (tr) {
          var ok = tr.textContent.toLowerCase().indexOf(q) !== -1;
          tr.style.display = ok ? "" : "none";
          if (ok) shown++;
        });
        info.textContent = "Showing " + shown + " of " + rows.length + " entries";
      });
      label.appendChild(input);
      bar.appendChild(info);
      bar.appendChild(label);
      tbl.parentNode.insertBefore(wrap, tbl);
      wrap.appendChild(bar);
      wrap.appendChild(tbl);
    });
    return this;
  };
  MiniQ.prototype.html = function (s) {
    this.els.forEach(function (e) { e.innerHTML = s; });
    return this;
  };
  MiniQ.prototype.val = function () { return this.els[0] ? this.els[0].value : ""; };
  MiniQ.prototype.prop = function (k, v) { this.els.forEach(function (e) { e[k] = v; }); return this; };
  function $(sel) { return new MiniQ(sel); }
  $.ajax = function (opts) {
    var xhr = new XMLHttpRequest();
    xhr.open(opts.type || "GET", opts.url, true);
    if ((opts.type || "").toUpperCase() === "POST") {
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    }
    xhr.onload = function () { if (opts.success) opts.success(xhr.responseText); };
    xhr.send(opts.data || null);
  };
  w.$ = w.jQuery = $;
})(window);
