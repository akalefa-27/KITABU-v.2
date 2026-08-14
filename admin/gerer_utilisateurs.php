<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('admin');

$pageTitle    = 'Gestion des utilisateurs';
$pageActive   = 'utilisateurs';
$utilisateurs = getTousUtilisateurs();
include __DIR__ . '/../includes/dashboard_header.php';
?>

<div class="add-form">
  <h3>Ajouter un utilisateur</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/admin_actions.php">
    <input type="hidden" name="action" value="ajouter_utilisateur"/>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nom complet</label>
        <input class="form-control" type="text" name="nom" required placeholder="Jean Mbemba"/>
      </div>
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input class="form-control" type="tel" name="telephone" placeholder="+243 ..."/>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required placeholder="email@exemple.com"/>
      </div>
      <div class="form-group">
        <label class="form-label">Rôle</label>
        <select class="form-control" name="role" required>
          <option value="etudiant">Étudiant</option>
          <option value="gestionnaire">Gestionnaire</option>
          <option value="admin">Admin</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Mot de passe</label>
      <input class="form-control" type="password" name="mot_de_passe" required minlength="8" placeholder="Min. 8 caractères"/>
    </div>
    <button type="submit" class="btn btn-primary">Créer le compte</button>
  </form>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Inscrit le</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($utilisateurs as $u): ?>
      <?php
        $partsInscription = explode('-', explode(' ', $u['date_inscription'])[0]);
        $dateInscriptionAffichee = $partsInscription[2] . '/' . $partsInscription[1] . '/' . $partsInscription[0];
      ?>
      <tr>
        <td><strong><?= s($u['nom']) ?></strong></td>
        <td><?= s($u['email']) ?></td>
        <td><?= s($u['telephone'] ?? '—') ?></td>
        <td><?= s($u['role'] ?? '—') ?></td>
        <td><?= $dateInscriptionAffichee ?></td>
        <td>
          <?php if ($u['id_utilisateur'] != utilisateurCourant()['id']): ?>
          <form method="POST" action="<?= BASE_URL ?>/admin/admin_actions.php">
            <input type="hidden" name="action"         value="supprimer_utilisateur"/>
            <input type="hidden" name="id_utilisateur" value="<?= $u['id_utilisateur'] ?>"/>
            <button type="submit" class="btn btn-danger btn-sm"
                    data-confirm="Supprimer « <?= s($u['nom']) ?> » ? Toutes ses réservations seront aussi supprimées.">
              <i class="fas fa-trash"></i> Supprimer
            </button>
          </form>
          <?php else: ?>
            <span class="td-muted">Vous-même</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/dashboard_footer.php'; ?>