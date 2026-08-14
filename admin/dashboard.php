<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('admin');

$pageTitle  = 'Tableau de bord';
$pageActive = 'dashboard';
$stats = getStats();
include __DIR__ . '/../includes/dashboard_header.php';
?>

<div class="stats-row">
  <div class="stat-card">
    <span class="stat-number"><?= $stats['utilisateurs'] ?></span>
    <span class="stat-label">Utilisateurs</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['livres'] ?></span>
    <span class="stat-label">Livres</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['reservations'] ?></span>
    <span class="stat-label">Réservations en attente</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['locations'] ?></span>
    <span class="stat-label">Locations en cours</span>
  </div>
</div>

<?php include __DIR__ . '/../includes/dashboard_footer.php'; ?>