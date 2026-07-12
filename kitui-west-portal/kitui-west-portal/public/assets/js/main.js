// ===== Kitui West Portal — front-end helpers =====
document.addEventListener('DOMContentLoaded', function () {
  // Auto-dismiss alerts after 6s
  document.querySelectorAll('.alert-dismissible').forEach(function (el) {
    setTimeout(function () {
      var alert = bootstrap.Alert.getOrCreateInstance(el);
      alert.close();
    }, 6000);
  });

  // AJAX example: live search on projects page (progressive enhancement)
  var searchInput = document.querySelector('input[name="q"]');
  if (searchInput && searchInput.form) {
    var t = null;
    searchInput.addEventListener('input', function () {
      clearTimeout(t);
      t = setTimeout(function () {
        // Debounced auto-submit keeps a REST-style GET query in the URL
        if (searchInput.value.length === 0 || searchInput.value.length > 2) {
          searchInput.form.submit();
        }
      }, 700);
    });
  }
});
