<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerConnexion();

$user = utilisateurCourant();
$pdo  = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = nettoyage($_POST['nom'] ?? '');
    $tel = nettoyage($_POST['telephone'] ?? '');
    if ($nom) {
        $pdo->prepare("UPDATE utilisateurs SET nom=?, telephone=? WHERE id_utilisateur=?")
            ->execute([$nom, $tel, $user['id']]);
        $_SESSION['user']['nom'] = $nom;
        setFlash('success', 'Profil mis à jour.');
    }
    header('Location: ' . BASE_URL . '/etudiant/profil.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur=?");
$stmt->execute([$user['id']]);
$profil = $stmt->fetch();

$pageTitle = 'Mon profil';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-hero">
  <div class="container">
    <h1>Mon profil</h1>
    <p>Gérez vos informations personnelles</p>
  </div>
</div>

<div class="container" style="padding-top:48px;padding-bottom:64px;max-width:600px;">
  <div class="reservation-box">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Nom complet</label>
        <input class="form-control" type="text" name="nom" value="<?= s($profil['nom']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Email (non modifiable)</label>
        <input class="form-control" type="email" value="<?= s($profil['email']) ?>" disabled/>
      </div>
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input class="form-control" type="tel" name="telephone" value="<?= s($profil['telephone'] ?? '') ?>"/>
      </div>
      <div class="form-group">
        <label class="form-label">Rôle</label>
        <input class="form-control" type="text" value="<?= s($profil['role']) ?>" disabled/>
      </div>
      <button type="submit" class="btn btn-primary btn-full">
        Enregistrer les modifications
      </button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>