<?php
$pageTitle  = 'Catalogue';
$pageActive = 'catalogue';
require_once __DIR__ . '/../includes/header.php';

$recherche = isset($_GET['q']) ? $_GET['q'] : '';
$livres    = getLivres($recherche);
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Catalogue des livres</h2>
    </div>

    <form method="GET" class="search-bar">
      <input type="text" name="q" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher par titre ou auteur..."/>
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    <?php if (empty($livres)): ?>
      <div class="empty-state">
        <i class="fas fa-book-open"></i>
        <p>Aucun livre trouvé pour « <?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?> ».</p>
        <a href="<?= BASE_URL ?>/public/catalogue.php" class="btn btn-outline btn-sm">Voir tout le catalogue</a>
      </div>
    <?php else: ?>
    <div class="books-grid">
      <?php foreach ($livres as $l): ?>
      <div class="book-card">
        <div class="book-cover">
          <img src="<?= BASE_URL ?>/<?= htmlspecialchars($l['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($l['titre'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy"/>
        </div>
        <div class="book-body">
          <div class="book-title"><?= htmlspecialchars($l['titre'], ENT_QUOTES, 'UTF-8') ?></div>
          <div class="book-author"><?= htmlspecialchars($l['auteur'], ENT_QUOTES, 'UTF-8') ?></div>
          <div class="book-editor"><?= htmlspecialchars($l['editeur'], ENT_QUOTES, 'UTF-8') ?></div>
          <span class="badge <?= $l['disponible'] ? 'badge--dispo' : 'badge--indispo' ?>">
            <?= $l['disponible'] ? 'Disponible · ' . $l['stock'] . ' ex.' : 'Indisponible' ?>
          </span>
          <div class="book-actions">
            <?php if ($l['disponible']): ?>
              <a href="<?= BASE_URL ?>/public/reservation.php?id=<?= $l['id_livre'] ?>" class="btn btn-primary btn-sm btn-full">
                <i class="fas fa-bookmark"></i> Réserver
              </a>
            <?php else: ?>
              <button class="btn btn-sm btn-full" disabled style="background:var(--gray-light);color:var(--gray);cursor:not-allowed;">
                Indisponible
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>