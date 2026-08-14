<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();

// N'accepte que les POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/auth/login.php'); exit;
}

$action = $_POST['action'] ?? '';

// ── CONNEXION 
if ($action === 'login') {
    $email = nettoyage($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        setFlash('error', 'Veuillez remplir tous les champs.');
        header('Location: ' . BASE_URL . '/auth/login.php'); exit;
    }

    $pdo  = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id_utilisateur'];
        $_SESSION['user']    = [
            'id'    => (int)$user['id_utilisateur'],
            'nom'   => $user['nom'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        setFlash('success', 'Bienvenue, ' . $user['nom'] . ' !');
        match($user['role']) {
            'admin'        => header('Location: ' . BASE_URL . '/admin/dashboard.php'),
            'gestionnaire' => header('Location: ' . BASE_URL . '/gestionnaire/dashboard.php'),
            default        => header('Location: ' . BASE_URL . '/etudiant/dashboard.php'),
        };
        exit;
    }

    setFlash('error', 'Email ou mot de passe incorrect.');
    header('Location: ' . BASE_URL . '/auth/login.php'); exit;
}

header('Location: ' . BASE_URL . '/auth/login.php'); exit;