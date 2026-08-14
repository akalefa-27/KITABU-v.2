<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('admin');

$pageTitle  = 'Gestion des livres';
$pageActive = 'livres';
$livres     = getTousLivresAdmin();
include __DIR__ . '/../includes/dashboard_header.php';
?>

<!-- Formulaire ajout -->
<div class="add-form">
  <h3>Ajouter un livre</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/admin_actions.php">
    <input type="hidden" name="action"     value="ajouter_livre"/>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Titre</label>
        <input class="form-control" type="text" name="titre" required placeholder="Titre du livre"/>
      </div>
      <div class="form-group">
        <label class="form-label">Auteur</label>
        <input class="form-control" type="text" name="auteur" required placeholder="Prénom Nom"/>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Éditeur</label>
        <input class="form-control" type="text" name="editeur" placeholder="Dunod, Ellipses..."/>
      </div>
      <div class="form-group">
        <label class="form-label">Stock initial</label>
        <input class="form-control" type="number" name="stock" value="1" min="0" max="99"/>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Chemin de l'image</label>
      <input class="form-control" type="text" name="image" placeholder="assets/images/livre.webp"/>
    </div>
    <button type="submit" class="btn btn-primary">Ajouter au catalogue</button>
  </form>
</div>

<!-- Liste -->
<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Titre</th><th>Auteur</th><th>Éditeur</th><th>Stock</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($livres as $l): ?>
      <tr>
        <td><strong><?= s($l['titre']) ?></strong></td>
        <td><?= s($l['auteur']) ?></td>
        <td><?= s($l['editeur']) ?></td>
        <td><?= $l['stock'] ?></td>
        <td>
          <form method="POST" action="<?= BASE_URL ?>/admin/admin_actions.php">
            <input type="hidden" name="action"     value="supprimer_livre"/>
            <input type="hidden" name="id_livre"   value="<?= $l['id_livre'] ?>"/>
            <button type="submit" class="btn btn-danger btn-sm"
                    data-confirm="Supprimer « <?= s($l['titre']) ?> » ? Cette action est irréversible.">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/dashboard_footer.php'; ?>