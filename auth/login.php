<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();



$pageTitle = 'Connexion';
include __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
  <div class="auth-card">
    <div class="auth-card-header">
      <h2>Connexion</h2>
      <p>Accédez à votre espace KITABU</p>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/auth/auth_action.php">
      <input type="hidden" name="action" value="login"/>

      <div class="form-group">
        <label class="form-label" for="email">Adresse email</label>
        <input class="form-control" type="email" id="email" name="email" placeholder="votre@email.com" required autocomplete="email"/>
      </div>

      <div class="form-group">
        <label class="form-label" for="mot_de_passe">Mot de passe</label>
        <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required/>
      </div>

      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">Se connecter</button>
    </form>
    </div>
  </div>
</div>