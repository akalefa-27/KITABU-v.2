<?php
require_once __DIR__ . '/../config/database.php';

// ── SESSION
function demarrerSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function estConnecte(): bool {
    demarrerSession();
    return isset($_SESSION['user_id']) && is_int($_SESSION['user_id']);
}

function utilisateurCourant(): ?array {
    demarrerSession();
    if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    return null;
}

function aRole(string ...$roles): bool {
    $user = utilisateurCourant();
    return $user !== null && in_array($user['role'], $roles, true);
}

function exigerConnexion(): void {
    demarrerSession();
    if (!estConnecte()) {
        setFlash('error', 'Vous devez être connecté pour accéder à cette page.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

function exigerRole(string ...$roles): void {
    exigerConnexion();
    if (!aRole(...$roles)) {
        setFlash('error', 'Accès refusé.');
        header('Location: ' . BASE_URL . '/public/index.php');
        exit;
    }
}

// ── FLASH 
function setFlash(string $type, string $message): void {
    demarrerSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    demarrerSession();
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// ── SANITIZE 
function s(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function nettoyage(string $str): string {
    return trim(strip_tags($str));
}

// ── LIVRES 
function getLivres(string $recherche = ''): array {
    $pdo = getPDO();
    if ($recherche !== '') {
        $stmt = $pdo->prepare("
            SELECT * FROM livres
            WHERE titre LIKE ? OR auteur LIKE ?
            ORDER BY titre
        ");
        $stmt->execute(["%$recherche%", "%$recherche%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM livres ORDER BY titre");
    }
    return $stmt->fetchAll();
}

function getLivreById(int $id): ?array {
    $pdo  = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id_livre = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    return $result !== false ? $result : null;
}

// ── POINTS DE RETRAIT 
function getPointsRetrait(): array {
    return getPDO()
        ->query("SELECT * FROM points_retrait WHERE actif = 1 ORDER BY nom")
        ->fetchAll();
}

// ── RÉSERVATIONS 
function creerReservation(int $idUser, int $idLivre, int $idPoint, string $dateRetrait): array {
    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT stock, disponible FROM livres WHERE id_livre = ?");
    $stmt->execute([$idLivre]);
    $livre = $stmt->fetch();

    if (!$livre || $livre['stock'] < 1 || !$livre['disponible']) {
        return ['ok' => false, 'message' => 'Ce livre n\'est plus disponible.'];
    }

    $stmt = $pdo->prepare("
        SELECT id_reservation FROM reservations
        WHERE id_utilisateur = ? AND id_livre = ?
        AND statut NOT IN ('annulee','retiree')
    ");
    $stmt->execute([$idUser, $idLivre]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'message' => 'Vous avez déjà une réservation active pour ce livre.'];
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare("
            INSERT INTO reservations (id_utilisateur, id_livre, id_point, date_retrait)
            VALUES (?, ?, ?, ?)
        ")->execute([$idUser, $idLivre, $idPoint, $dateRetrait]);

        $nouveauStock = $livre['stock'] - 1;
        $pdo->prepare("
            UPDATE livres SET stock = ?, disponible = ? WHERE id_livre = ?
        ")->execute([$nouveauStock, $nouveauStock > 0 ? 1 : 0, $idLivre]);

        $pdo->commit();
        return ['ok' => true, 'message' => 'Réservation effectuée avec succès !'];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['ok' => false, 'message' => 'Erreur technique, veuillez réessayer.'];
    }
}

function getReservationsEtudiant(int $idUser): array {
    $stmt = getPDO()->prepare("
        SELECT r.*, l.titre, l.auteur, l.image, p.nom AS point_nom,
               lo.statut_retour, lo.date_retour_prevue, lo.date_retour_effective
        FROM reservations r
        JOIN livres l ON l.id_livre = r.id_livre
        JOIN points_retrait p ON p.id_point = r.id_point
        LEFT JOIN locations lo ON lo.id_reservation = r.id_reservation
        WHERE r.id_utilisateur = ?
        ORDER BY r.date_reservation DESC
    ");
    $stmt->execute([$idUser]);
    return $stmt->fetchAll();
}

function getReservationsAttente(): array {
    return getPDO()->query("
        SELECT r.*, l.titre, l.image,
               u.nom AS etudiant, u.telephone,
               p.nom AS point_nom
        FROM reservations r
        JOIN livres l       ON l.id_livre        = r.id_livre
        JOIN utilisateurs u ON u.id_utilisateur  = r.id_utilisateur
        JOIN points_retrait p ON p.id_point      = r.id_point
        WHERE r.statut IN ('en_attente','confirmee')
        ORDER BY r.date_retrait ASC
    ")->fetchAll();
}

// ── LOCATIONS 
function creerLocation(int $idReservation, int $idGestionnaire, string $dateRetourPrevue): bool {
    $pdo = getPDO();
    try {
        $pdo->prepare("
            INSERT INTO locations (id_reservation, id_gestionnaire, date_retour_prevue)
            VALUES (?, ?, ?)
        ")->execute([$idReservation, $idGestionnaire, $dateRetourPrevue]);

        $pdo->prepare("
            UPDATE reservations SET statut = 'retiree' WHERE id_reservation = ?
        ")->execute([$idReservation]);

        return true;
    } catch (Exception $e) {
        return false;
    }
}

function getLocationsEnCours(): array {
    return getPDO()->query("
        SELECT lo.*, u.nom AS etudiant, l.titre, p.nom AS point_nom,
               lo.date_retour_prevue
        FROM locations lo
        JOIN reservations r  ON r.id_reservation  = lo.id_reservation
        JOIN livres l        ON l.id_livre         = r.id_livre
        JOIN utilisateurs u  ON u.id_utilisateur   = r.id_utilisateur
        JOIN points_retrait p ON p.id_point        = r.id_point
        WHERE lo.statut_retour = 'en_cours'
        ORDER BY lo.date_retour_prevue ASC
    ")->fetchAll();
}

function enregistrerRetour(int $idLocation): bool {
    $pdo  = getPDO();
    $stmt = $pdo->prepare("
        SELECT r.id_livre FROM locations lo
        JOIN reservations r ON r.id_reservation = lo.id_reservation
        WHERE lo.id_location = ?
    ");
    $stmt->execute([$idLocation]);
    $row = $stmt->fetch();
    if (!$row) return false;

    $pdo->prepare("
        UPDATE locations
        SET statut_retour = 'rendu', date_retour_effective = NOW()
        WHERE id_location = ?
    ")->execute([$idLocation]);

    $pdo->prepare("
        UPDATE livres SET stock = stock + 1, disponible = 1 WHERE id_livre = ?
    ")->execute([$row['id_livre']]);

    return true;
}

// ── UTILISATEURS (admin)
function getTousUtilisateurs(): array {
    return getPDO()->query("
        SELECT id_utilisateur, nom, email, telephone, role, actif, date_inscription
        FROM utilisateurs
        ORDER BY date_inscription DESC
    ")->fetchAll();
}

function getTousLivresAdmin(): array {
    return getPDO()->query("SELECT * FROM livres ORDER BY titre")->fetchAll();
}

// ── STATS ADMIN 
function getStats(): array {
    $pdo = getPDO();
    return [
        'utilisateurs' => (int)$pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn(),
        'livres'       => (int)$pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn(),
        'reservations' => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE statut='en_attente'")->fetchColumn(),
        'locations'    => (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE statut_retour='en_cours'")->fetchColumn(),
    ];
}

// ── STATS GESTIONNAIRE 
function getStatsGestionnaire(): array {
    $pdo = getPDO();
    return [
        'en_attente' => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE statut='en_attente'")->fetchColumn(),
        'en_cours'   => (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE statut_retour='en_cours'")->fetchColumn(),
        'en_retard'  => (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE statut_retour='en_cours' AND date_retour_prevue < CURDATE()")->fetchColumn(),
        'rendus'     => (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE statut_retour='rendu'")->fetchColumn(),
    ];
}