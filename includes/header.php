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
  <title>KITABU — Bibliothèque académique</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/styles.css"/>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/responsive.css"/>
</head>
<body>

<header class="site-header">
  <div class="header-inner">

    <!-- Logo -->
    <a href="<?= $base ?>/public/index.php" class="logo-link">
      <div class="logo-text">
        <span class="logo-name">KITABU</span>
        <span class="logo-sub">Bibliothèque académique</span>
      </div>
    </a>

    <!-- Navigation et actions -->
    <?php if ($userCourant): ?>
      <!-- Connecté : nav + menu utilisateur dépliant -->
      <nav class="main-nav">
        <a href="<?= $base ?>/public/index.php"
           class="nav-link <?= ($pageActive ?? '') === 'accueil'   ? 'active' : '' ?>">
          </i> Accueil
        </a>
        <a href="<?= $base ?>/public/catalogue.php"
           class="nav-link <?= ($pageActive ?? '') === 'catalogue' ? 'active' : '' ?>">
          </i> Catalogue
        </a>
      </nav>

      <div class="header-actions">
        <div class="user-dropdown" id="userDropdown">
          <button type="button" class="user-dropdown-toggle" id="userDropdownToggle">
            <span class="user-dropdown-name"><?= s($userCourant['nom']) ?></span>
            <i class="fas fa-chevron-down user-dropdown-caret"></i>
          </button>

          <div class="user-dropdown-menu" id="userDropdownMenu">

            <?php if ($userCourant['role'] === 'admin'): ?>
              <a href="<?= $base ?>/admin/dashboard.php" class="user-dropdown-item">
                </i> Dashboard
              </a>
            <?php elseif ($userCourant['role'] === 'gestionnaire'): ?>
              <a href="<?= $base ?>/gestionnaire/dashboard.php" class="user-dropdown-item">
                </i> Dashboad
              </a>
            <?php else: ?>
              <a href="<?= $base ?>/etudiant/dashboard.php" class="user-dropdown-item">
                </i> Mon espace
              </a>
              <a href="<?= $base ?>/etudiant/profil.php" class="user-dropdown-item">
                </i> Profil
              </a>
            <?php endif; ?>

            <div class="user-dropdown-divider"></div>

            <a href="<?= $base ?>/auth/logout.php" class="user-dropdown-item user-dropdown-item--logout">
              </i> Déconnexion
            </a>
          </div>
        </div>
      </div>

    <?php else: ?>
      <!-- Non connecté : bouton connexion à droite -->
      <div class="header-actions" style="margin-left:auto;">
        <a href="<?= $base ?>/auth/login.php" class="btn-primary-sm">Se connecter</a>
      </div>
    <?php endif; ?>

  </div>
</header>

<?php if ($flash): ?>
<div class="flash flash--<?= s($flash['type']) ?>" role="alert">
  <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
  <?= s($flash['message']) ?>
</div>
<?php endif; ?>

<main class="main-content">