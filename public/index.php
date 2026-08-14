<?php
$pageTitle  = 'Accueil';
$pageActive = 'accueil';
require_once __DIR__ . '/../includes/header.php';
$points = getPointsRetrait();
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-eyebrow">Bibliothèque communautaire académique · UPC Kinshasa</div>
      <h1>Le savoir,<br><em>accessible à tous !</em></h1>
      <p>KITABU vous donne accès à des centaines de manuels académiques. Réservez en ligne, retirez sur le campus.</p>
    </div>
    <div class="hero-visual">
      <div class="hero-image-frame">
        <img src="<?= BASE_URL ?>/assets/images/KITABU.png" alt="KITABU"/>
      </div>
    </div>
  </div>
</section>

<!-- INTRO -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Pourquoi KITABU ?</h2>
    </div>
    <div class="intro-body">
      <p>En swahili, <strong>« kitabu »</strong> signifie <strong>« livre »</strong>. Ce mot simple porte l'essence de notre projet : remettre le livre au cœur de l'apprentissage.</p>
      <div class="intro-highlight">
        « L'intelligence, la curiosité et l'envie d'apprendre ne devraient jamais dépendre du portefeuille. »
      </div>
      <p>Dans un contexte où les manuels deviennent de plus en plus coûteux et difficiles à trouver, KITABU est une solution locale, pensée par des étudiants pour des étudiants.</p>
    </div>
    <div class="intro-pillars">
      <div class="pillar">
        <div class="pillar-icon"><i class="fas fa-book"></i></div>
        <h4>Large collection</h4>
        <p>Des dizaines de manuels dans toutes les disciplines</p>
      </div>
      <div class="pillar">
        <div class="pillar-icon"><i class="fas fa-clock"></i></div>
        <h4>24h/24, 7j/7</h4>
        <p>Réservation en ligne à toute heure</p>
      </div>
      <div class="pillar">
        <div class="pillar-icon"><i class="fas fa-map-marker-alt"></i></div>
        <h4>Retrait sur campus</h4>
        <p>Deux points de retrait accessibles sur le campus UPC</p>
      </div>
      <div class="pillar">
        <div class="pillar-icon"><i class="fas fa-graduation-cap"></i></div>
        <h4>Par des étudiants</h4>
        <p>Une initiative solidaire et communautaire</p>
      </div>
    </div>
  </div>
</section>

<!-- POINTS DE RETRAIT -->
<section class="section section--alt">
  <div class="container">
    <div class="section-header">
      <h2>Notre point de retrait</h2>
    </div>
    <div class="points-grid">
      <?php foreach ($points as $p): ?>
      <div class="point-card">
        <div class="point-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
        <h3><?= s($p['nom']) ?></h3>
        <div class="point-detail"><i class="fas fa-location-dot"></i><?= s($p['adresse']) ?></div>
        <div class="point-detail"><i class="fas fa-clock"></i><?= s($p['horaires']) ?></div>
        <div class="point-detail"><i class="fas fa-phone"></i><?= s($p['telephone']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>