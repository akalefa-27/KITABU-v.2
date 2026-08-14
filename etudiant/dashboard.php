<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('etudiant');

$user = utilisateurCourant();

// Traitement réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reserver') {
    $idLivre = (int)($_POST['id_livre'] ?? 0);
    $idPoint = (int)($_POST['id_point'] ?? 0);
    $date    = nettoyage($_POST['date_retrait'] ?? '');

    if (!$idLivre || !$idPoint || !$date) {
        setFlash('error', 'Veuillez remplir tous les champs.');
    } else {
        $res = creerReservation($user['id'], $idLivre, $idPoint, $date);
        setFlash($res['ok'] ? 'success' : 'error', $res['message']);
    }
    header('Location: ' . BASE_URL . '/etudiant/dashboard.php'); exit;
}

$pageTitle  = 'Mon espace';
$pageActive = '';
$reservations = getReservationsEtudiant($user['id']);
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-hero">
  <div class="container">
    <h1>Bonjour, <?= s($user['nom']) ?></h1>
    <p>Voici un résumé de vos réservations</p>
  </div>
</div>

<div class="container" style="padding-top:48px;padding-bottom:64px;">

  <?php if (empty($reservations)): ?>
    <div class="empty-state">
      <i class="fas fa-bookmark"></i>
      <p>Aucune réservation pour le moment.</p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Livre</th>
          <th>Point de retrait</th>
          <th>Date souhaitée</th>
          <th>Réservé le</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <?php
          $partsResa = explode('-', explode(' ', $r['date_reservation'])[0]);
          $dateResaAffichee = $partsResa[2] . '/' . $partsResa[1] . '/' . $partsResa[0];
        ?>
        <tr>
          <td>
            <strong><?= s($r['titre']) ?></strong>
            <div class="td-muted"><?= s($r['auteur']) ?></div>
          </td>
          <td><?= s($r['point_nom']) ?></td>
          <td><?= s($r['date_retrait']) ?></td>
          <td><?= $dateResaAffichee ?></td>
          <?php
            $statutAffiche = $r['statut'];
            if ($r['statut'] === 'retiree' && !empty($r['statut_retour'])) {
                $statutAffiche = $r['statut_retour']; // en_cours / rendu / retard
            }
          ?>
          <td><span class="status status--<?= s($statutAffiche) ?>"><?= s($statutAffiche) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>