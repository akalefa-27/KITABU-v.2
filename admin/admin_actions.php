<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit;
}

$action = $_POST['action'] ?? '';
$pdo    = getPDO();

if ($action === 'ajouter_livre') {
    $titre   = nettoyage($_POST['titre']   ?? '');
    $auteur  = nettoyage($_POST['auteur']  ?? '');
    $editeur = nettoyage($_POST['editeur'] ?? '');
    $image   = nettoyage($_POST['image']   ?? '');
    $stock   = max(0, (int)($_POST['stock'] ?? 1));
    if ($titre && $auteur) {
        $pdo->prepare("INSERT INTO livres (titre, auteur, editeur, image, stock, disponible) VALUES (?,?,?,?,?,?)")
            ->execute([$titre, $auteur, $editeur, $image, $stock, $stock > 0 ? 1 : 0]);
        setFlash('success', 'Livre « ' . $titre . ' » ajouté avec succès.');
    }
    header('Location: ' . BASE_URL . '/admin/gerer_livres.php'); exit;
}

if ($action === 'supprimer_livre') {
    $id = (int)($_POST['id_livre'] ?? 0);
    $pdo->prepare("DELETE FROM livres WHERE id_livre = ?")->execute([$id]);
    setFlash('success', 'Livre supprimé.');
    header('Location: ' . BASE_URL . '/admin/gerer_livres.php'); exit;
}

if ($action === 'supprimer_utilisateur') {
    $id = (int)($_POST['id_utilisateur'] ?? 0);
    if ($id === (int)utilisateurCourant()['id']) {
        setFlash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    } else {
        $pdo->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?")->execute([$id]);
        setFlash('success', 'Utilisateur supprimé.');
    }
    header('Location: ' . BASE_URL . '/admin/gerer_utilisateurs.php'); exit;
}

if ($action === 'ajouter_utilisateur') {
    $nom  = nettoyage($_POST['nom']       ?? '');
    $email = nettoyage($_POST['email']     ?? '');
    $tel   = nettoyage($_POST['telephone'] ?? '');
    $role  = $_POST['role'] ?? 'etudiant';
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (!in_array($role, ['etudiant', 'gestionnaire', 'admin'], true)) {
        $role = 'etudiant';
    }

    if (!$nom || !$email || strlen($mdp) < 8) {
        setFlash('error', 'Nom, email et mot de passe (8 caractères min.) sont obligatoires.');
        header('Location: ' . BASE_URL . '/admin/gerer_utilisateurs.php'); exit;
    }

    $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        setFlash('error', 'Cet email est déjà utilisé.');
        header('Location: ' . BASE_URL . '/admin/gerer_utilisateurs.php'); exit;
    }

    $hash = password_hash($mdp, PASSWORD_BCRYPT);
    $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, telephone, role) VALUES (?,?,?,?,?)")
        ->execute([$nom, $email, $hash, $tel, $role]);

    setFlash('success', 'Utilisateur « ' . $nom . ' » créé avec succès.');
    header('Location: ' . BASE_URL . '/admin/gerer_utilisateurs.php'); exit;
}

header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit;