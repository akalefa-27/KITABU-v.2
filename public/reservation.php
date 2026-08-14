<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('etudiant');

$id    = (int)($_GET['id'] ?? 0);
$livre = getLivreById($id);
if (!$livre || !$livre['disponible']) {
    setFlash('error', 'Ce livre est introuvable ou indisponible.');
    header('Location: ' . BASE_URL . '/public/catalogue.php'); exit;
}

$points = getPointsRetrait();
$user   = utilisateurCourant();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $idLivre = (int)($_POST['id_livre']      ?? 0);
    $idPoint = (int)($_POST['id_point']      ?? 0);
    $date    = isset($_POST['date_retrait']) ? $_POST['date_retrait'] : '';

    if (!$idLivre || !$idPoint || !$date) {
        setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
        header('Location: ' . BASE_URL . '/public/reservation.php?id=' . $idLivre); exit;
    }

    // Comparaison de date
    $aujourdhui = date('Y-m-d');
    if ($date <= $aujourdhui) {
        setFlash('error', 'La date de retrait doit être au moins demain.');
        header('Location: ' . BASE_URL . '/public/reservation.php?id=' . $idLivre); exit;
    }

    $res = creerReservation($user['id'], $idLivre, $idPoint, $date);
    setFlash($res['ok'] ? 'success' : 'error', $res['message']);

    if ($res['ok']) {
        header('Location: ' . BASE_URL . '/etudiant/dashboard.php'); exit;
    }
    header('Location: ' . BASE_URL . '/public/reservation.php?id=' . $idLivre); exit;
}

$pageTitle  = 'Réserver — ' . $livre['titre'];
$pageActive = 'catalogue';
include __DIR__ . '/../includes/header.php';

// Date minimum
$dateMin = date('Y-m-d', time() + 86400);
?>

<section class="section">
  <div class="container" style="max-width:860px;">

    <a href="<?= BASE_URL ?>/public/catalogue.php?id=<?= $livre['id_livre'] ?>"
       style="display:inline-flex;align-items:center;gap:6px;font-size:0.88rem;color:var(--gray);margin-bottom:32px;">
      <i class="fas fa-arrow-left"></i> Retour au catalogue
    </a>

    <div style="display:flex;gap:28px;align-items:center;background:var(--ink);
                border-radius:var(--radius-md);padding:28px 32px;margin-bottom:40px;
                box-shadow:var(--shadow-md);">
      <img src="<?= BASE_URL ?>/<?= htmlspecialchars($livre['image'], ENT_QUOTES, 'UTF-8') ?>"
           alt="<?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?>"
           style="width:80px;height:110px;object-fit:contain;
                  border-radius:6px;background:white;padding:6px;flex-shrink:0;"/>
      <div>
        <p style="font-size:0.72rem;font-weight:600;text-transform:uppercase;
                  letter-spacing:0.1em;color:var(--gold);margin-bottom:6px;">
          Livre sélectionné
        </p>
        <h3 style="color:white;margin-bottom:4px;font-size:1.3rem;">
          <?= htmlspecialchars($livre['titre'], ENT_QUOTES, 'UTF-8') ?>
        </h3>
        <p style="color:rgba(255,255,255,0.55);margin:0;font-size:0.9rem;">
          <?= htmlspecialchars($livre['auteur'], ENT_QUOTES, 'UTF-8') ?> &mdash; <?= htmlspecialchars($livre['editeur'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <span class="badge badge--dispo" style="margin-top:10px;">
          <?= $livre['stock'] ?> exemplaire(s) disponible(s)
        </span>
      </div>
    </div>

    <div class="reservation-box">
      <h3 style="margin-bottom:6px;">
        <i class="fas fa-calendar-check" style="color:var(--gold);margin-right:10px;"></i>
        Formulaire de réservation
      </h3>
      <p style="font-size:0.88rem;color:var(--gray);margin-bottom:32px;">
        Remplissez les informations ci-dessous. Présentez-vous avec une pièce d'identité le jour du retrait.
      </p>

      <form method="POST" action="<?= BASE_URL ?>/public/reservation.php?id=<?= $livre['id_livre'] ?>">
        <input type="hidden" name="id_livre"   value="<?= $livre['id_livre'] ?>"/>

        <p style="font-size:0.8rem;font-weight:700;text-transform:uppercase;
                  letter-spacing:0.08em;color:var(--gray);margin-bottom:16px;
                  padding-bottom:8px;border-bottom:1px solid var(--gray-light);">
          Vos informations
        </p>

        <div class="form-row" style="margin-bottom:0;">
          <div class="form-group">
            <label class="form-label">Nom complet</label>
            <input class="form-control" type="text"
                   value="<?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>" disabled
                   style="background:var(--ivory-dark);color:var(--gray);cursor:not-allowed;"/>
          </div>
          <div class="form-group">
            <label class="form-label">Adresse email</label>
            <input class="form-control" type="email"
                   value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" disabled
                   style="background:var(--ivory-dark);color:var(--gray);cursor:not-allowed;"/>
          </div>
        </div>

        <hr style="border:none;border-top:1px solid var(--gray-light);margin:8px 0 24px;"/>

        <p style="font-size:0.8rem;font-weight:700;text-transform:uppercase;
                  letter-spacing:0.08em;color:var(--gray);margin-bottom:16px;
                  padding-bottom:8px;border-bottom:1px solid var(--gray-light);">
          Modalités de retrait
        </p>

        <div class="form-group">
          <label class="form-label" for="id_point">
            Point de retrait <span style="color:var(--danger);">*</span>
          </label>
          <select class="form-control" id="id_point" name="id_point" required>
            <option value="">— Sélectionnez un point de retrait —</option>
            <?php foreach ($points as $p): ?>
            <option value="<?= $p['id_point'] ?>"><?= htmlspecialchars($p['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="date_retrait">
            Date de retrait souhaitée <span style="color:var(--danger);">*</span>
          </label>
          <input class="form-control" type="date" id="date_retrait"
                 name="date_retrait" required min="<?= $dateMin ?>"/>
          <p style="font-size:0.78rem;color:var(--gray);margin-top:6px;margin-bottom:0;">
            <i class="fas fa-info-circle"></i>
            Présentez-vous impérativement à la date choisie avec votre pièce d'identité.
          </p>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top:12px;padding:16px;">
          <i class="fas fa-check-circle"></i> Confirmer la réservation
        </button>
      </form>
    </div>

  </div>
</section>

<script>
const horairesData = {
  <?php foreach ($points as $p): ?>
  "<?= $p['id_point'] ?>": "<?= htmlspecialchars($p['horaires'], ENT_QUOTES, 'UTF-8') ?>",
  <?php endforeach; ?>
};

document.getElementById('id_point').addEventListener('change', function () {
  const box = document.getElementById('horaires-box');
  const txt = document.getElementById('horaires-txt');
  if (this.value && horairesData[this.value]) {
    txt.textContent = horairesData[this.value];
    box.style.display = 'block';
  } else {
    box.style.display = 'none';
  }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>