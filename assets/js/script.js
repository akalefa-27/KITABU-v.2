document.addEventListener('DOMContentLoaded', function () {

  // Auto-fermeture des messages flash après 5s
  const flash = document.querySelector('.flash');
  if (flash) {
    setTimeout(() => {
      flash.style.transition = 'opacity 0.5s';
      flash.style.opacity = '0';
      setTimeout(() => flash.remove(), 500);
    }, 5000);
  }

  // Date minimum = demain pour les réservations
  const dateInput = document.getElementById('date_retrait');
  if (dateInput) {
    const demain = new Date();
    demain.setDate(demain.getDate() + 1);
    dateInput.min = demain.toISOString().split('T')[0];
  }

  // Confirmation avant suppression
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // Menu utilisateur dépliant
  const userDropdown = document.getElementById('userDropdown');
  const userDropdownToggle = document.getElementById('userDropdownToggle');

  if (userDropdown && userDropdownToggle) {
    userDropdownToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      userDropdown.classList.toggle('open');
    });

    document.addEventListener('click', function (e) {
      if (!userDropdown.contains(e.target)) {
        userDropdown.classList.remove('open');
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        userDropdown.classList.remove('open');
      }
    });
  }

});