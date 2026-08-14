<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('gestionnaire');

$pageTitle  = 'Espace gestionnaire';
$pageActive = 'dashboard';
$reservations = getReservationsAttente();
$locations    = getLocationsEnCours();
$stats        = getStatsGestionnaire();
include __DIR__ . '/../includes/dashboard_header.php';
$user = utilisateurCourant();
$aujourdhui = date('Y-m-d');
?>

<div class="stats-row">
  <div class="stat-card">
    <span class="stat-number"><?= $stats['en_attente'] ?></span>
    <span class="stat-label">Réservations en attente</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['en_cours'] ?></span>
    <span class="stat-label">Livres en cours</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['en_retard'] ?></span>
    <span class="stat-label">Retards</span>
  </div>
  <div class="stat-card">
    <span class="stat-number"><?= $stats['rendus'] ?></span>
    <span class="stat-label">Total rendus</span>
  </div>
</div>

<!-- Réservations à traiter -->
<div class="dashboard-toolbar">
  <h3><i class="fas fa-inbox" style="color:var(--gold);margin-right:8px;"></i>Réservations à traiter</h3>
</div>

<?php if (empty($reservations)): ?>
  <div class="empty-state" style="margin-bottom:48px;">
    <i class="fas fa-check-circle"></i>
    <p>Aucune réservation en attente.</p>
  </div>
<?php else: ?>
<div class="table-wrap" style="margin-bottom:48px;">
  <table>
    <thead>
      <tr><th>Étudiant</th><th>Livre</th><th>Point</th><th>Date retrait</th><th>Retour prévu et Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($reservations as $r): ?>
      <tr>
        <td>
          <strong><?= s($r['etudiant']) ?></strong>
          <div class="td-muted"><?= s($r['telephone'] ?? '') ?></div>
        </td>
        <td><?= s($r['titre']) ?></td>
        <td><?= s($r['point_nom']) ?></td>
        <td><?= s($r['date_retrait']) ?></td>
        <td>
          <form method="POST" action="<?= BASE_URL ?>/gestionnaire/gestion_action.php" class="inline-form">
            <input type="hidden" name="action" value="remettre"/>
            <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>"/>
            <input type="date" name="date_retour_prevue" required/>
            <button type="submit" class="btn btn-primary btn-sm">Remettre</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<!-- Locations en cours -->
<div class="dashboard-toolbar">
  <h3><i class="fas fa-book-reader" style="color:var(--gold);margin-right:8px;"></i>Locations en cours</h3>
</div>

<?php if (empty($locations)): ?>
  <div class="empty-state">
    <i class="fas fa-check-circle"></i>
    <p>Aucune location en cours.</p>
  </div>
<?php else: ?>
<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Étudiant</th><th>Livre</th><th>Point</th><th>Remis le</th><th>Retour prévu</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($locations as $lo): ?>
      <?php
        $retardCss = '';
        if ($lo['date_retour_prevue'] && $lo['date_retour_prevue'] < $aujourdhui) {
            $retardCss = 'background:#fff5f5;';
        }
        $dateRemiseParts = explode(' ', $lo['date_remise']);
        $dateRemiseSansHeure = $dateRemiseParts[0];
        $partsRemise = explode('-', $dateRemiseSansHeure);
        $dateRemiseAffichee = $partsRemise[2] . '/' . $partsRemise[1] . '/' . $partsRemise[0];
      ?>
      <tr style="<?= $retardCss ?>">
        <td><?= s($lo['etudiant']) ?></td>
        <td><?= s($lo['titre']) ?></td>
        <td><?= s($lo['point_nom']) ?></td>
        <td><?= $dateRemiseAffichee ?></td>
        <td><?= $lo['date_retour_prevue'] ? s($lo['date_retour_prevue']) : '—' ?></td>
        <td>
          <form method="POST" action="<?= BASE_URL ?>/gestionnaire/gestion_action.php">
            <input type="hidden" name="action" value="retour"/>
            <input type="hidden" name="id_location" value="<?= $lo['id_location'] ?>"/>
            <button type="submit" class="btn btn-primary btn-sm"
                    data-confirm="Confirmer le retour du livre ?">
              <i class="fas fa-undo"></i> Retour reçu
            </button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/dashboard_footer.php'; ?>