/**
 * Keyce - Gestion des cours - Scripts légers
 */
(function () {
  // Confirmation avant suppression (déjà en HTML onclick, ceci en secours)
  document.querySelectorAll('.link-delete').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm('Confirmer la suppression ?')) e.preventDefault();
    });
  });
})();
