</main>
  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
<script>
  const adminBurger = document.getElementById('adminBurger');
  const adminLayout = document.getElementById('adminLayout');
  if (adminBurger && adminLayout) {
    adminBurger.addEventListener('click', function () {
      adminLayout.classList.toggle('sidebar-open');
    });
  }
</script>
</body>
</html>