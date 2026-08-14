<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
$flash       = getFlash();
$userCourant = utilisateurCourant();
$base        = BASE_URL;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($pageTitle) ? s($pageTitle) . ' — KITABU' : 'KITABU' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/styles.css"/>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/responsive.css"/>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/dashboard.css"/>
</head>
<body class="admin-body">

<div class="admin-layout" id="adminLayout">

  <aside class="admin-sidebar">
    <a href="<?= $base ?>/public/index.php" class="admin-sidebar-logo">
      <span class="logo-name">KITABU</span>
    </a>

    <nav class="admin-nav">
      <?php if ($userCourant['role'] === 'admin'): ?>
        <a href="<?= $base ?>/admin/dashboard.php" class="admin-nav-link <?= ($pageActive ?? '') === 'dashboard' ? 'active' : '' ?>">
          <i class="fas fa-gauge"></i> Tableau de bord
        </a>
        <a href="<?= $base ?>/admin/gerer_livres.php" class="admin-nav-link <?= ($pageActive ?? '') === 'livres' ? 'active' : '' ?>">
          <i class="fas fa-book"></i> Gérer les livres
        </a>
        <a href="<?= $base ?>/admin/gerer_utilisateurs.php" class="admin-nav-link <?= ($pageActive ?? '') === 'utilisateurs' ? 'active' : '' ?>">
          <i class="fas fa-users"></i> Gérer les utilisateurs
        </a>
      <?php elseif ($userCourant['role'] === 'gestionnaire'): ?>
        <a href="<?= $base ?>/gestionnaire/dashboard.php" class="admin-nav-link <?= ($pageActive ?? '') === 'dashboard' ? 'active' : '' ?>">
          <i class="fas fa-gauge"></i> Tableau de bord
        </a>
      <?php endif; ?>
    </nav>

    <div class="admin-sidebar-footer">
      <a href="<?= $base ?>/public/index.php" class="admin-nav-link">
        <i class="fas fa-arrow-left"></i> Retour au site
      </a>
      <a href="<?= $base ?>/auth/logout.php" class="admin-nav-link admin-nav-link--logout">
        <i class="fas fa-right-from-bracket"></i> Déconnexion
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="admin-burger" id="adminBurger" type="button" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
      <h1 class="admin-topbar-title"><?= isset($pageTitle) ? s($pageTitle) : '' ?></h1>
      <div class="admin-topbar-user">
        <span class="admin-topbar-name"><?= s($userCourant['nom']) ?></span>
        <span class="admin-topbar-role"><?= s($userCourant['role']) ?></span>
      </div>
    </header>

    <?php if ($flash): ?>
    <div class="flash flash--<?= s($flash['type']) ?>" role="alert">
      <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
      <?= s($flash['message']) ?>
    </div>
    <?php endif; ?>

    <main class="admin-content">