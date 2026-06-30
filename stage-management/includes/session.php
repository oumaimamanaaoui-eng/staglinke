<?php
/**
 * StageLink v3 - Gestion stricte des sessions
 * * CORRECTION PATHS :
 * - Remplacement des redirections absolues (/login.php, /index.php) par des chemins dynamiques relatifs.
 * - Garantit le fonctionnement sous XAMPP dans n'importe quel sous-dossier.
 */

if (session_status() === PHP_SESSION_NONE) {
    // Configuration sécurisée du cookie de session
    session_set_cookie_params([
        'lifetime' => 0,        // Expire à la fermeture du navigateur
        'path'     => '/',
        'httponly' => true,     // Inaccessible via JavaScript (anti-XSS)
        'samesite' => 'Lax',    // Protection CSRF basique
    ]);
    session_start();
}

/** ─ Fonctions de base ─ */

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

function getCurrentUserId(): ?int {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function getCurrentRole(): ?string {
    return $_SESSION['role'] ?? null;
}

function getDisplayName(): string {
    return $_SESSION['display_name'] ?? 'Utilisateur';
}

/** ─ Protections de pages ─ */

/**
 * Redirige vers login si non connecté.
 * À appeler en HAUT de chaque page protégée.
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        // Mémoriser la page demandée pour redirection post-login
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        
        // CORRECTION PATH LOGIQUE : Détecter la profondeur du script pour calculer le retour à la racine
        $isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
        $backToRoot = $isSubfolder ? '../' : '';
        
        header('Location: ' . $backToRoot . 'login.php');
        exit; // IMPORTANT : exit après header() pour éviter la page blanche
    }
}

/**
 * Vérifie le rôle ET redirige si mauvais rôle.
 */
function requireRole(string $role): void {
    requireLogin(); // D'abord vérifier la connexion
    if (($_SESSION['role'] ?? '') !== $role) {
        // L'utilisateur est connecté mais pas avec le bon rôle
        $isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
        $backToRoot = $isSubfolder ? '../' : '';
        
        header('Location: ' . $backToRoot . 'index.php');
        exit;
    }
}

/** ─ Flash messages (messages de succès/erreur entre redirections) ─ */

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // Consommé une seule fois
        return $flash;
    }
    return null;
}

/** ─ CORRECTION BUG SESSION PERSISTANTE ─ */

/**
 * Détruit COMPLÈTEMENT la session :
 * - Vide les données session
 * - Efface le cookie de session
 * - Détruit la session côté serveur
 */
function destroySession(): void {
    // 1. Vider toutes les variables de session
    $_SESSION = [];

    // 2. Supprimer le cookie de session du navigateur
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000, // Date dans le passé = suppression
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // 3. Détruire la session côté serveur
    session_destroy();
}