<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
demarrerSession();
exigerRole('gestionnaire', 'admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/gestionnaire/dashboard.php'); exit;
}

$action = $_POST['action'] ?? '';
$user   = utilisateurCourant();

if ($action === 'remettre') {
    $idRes     = (int)($_POST['id_reservation'] ?? 0);
    $datePrev  = nettoyage($_POST['date_retour_prevue'] ?? '');
    // Confirmer la réservation
    getPDO()->prepare("UPDATE reservations SET statut='confirmee' WHERE id_reservation=? AND statut='en_attente'")
            ->execute([$idRes]);
    creerLocation($idRes, $user['id'], $datePrev)
        ? setFlash('success', 'Livre remis à l\'étudiant avec succès.')
        : setFlash('error', 'Erreur : cette réservation a déjà été traitée.');
}

if ($action === 'retour') {
    $idLoc = (int)($_POST['id_location'] ?? 0);
    enregistrerRetour($idLoc)
        ? setFlash('success', 'Retour enregistré, le stock est mis à jour.')
        : setFlash('error', 'Erreur lors de l\'enregistrement du retour.');
}

header('Location: ' . BASE_URL . '/gestionnaire/dashboard.php'); exit;