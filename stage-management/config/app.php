<?php
/**
 * StageLink v3 - Configuration globale de l'application
 */

// =========================
// URL de base de l'application
// =========================
if (!defined('APP_URL')) {

    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https://'
        : 'http://';

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Nom du dossier du projet
    $projectFolder = 'stage-management';

    define('APP_URL', $protocol . $host . '/' . $projectFolder);
}

// =========================
// Chemins physiques
// =========================
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('UPLOADS_PATH')) {
    define('UPLOADS_PATH', ROOT_PATH . '/uploads');
}

// =========================
// Informations application
// =========================
if (!defined('APP_NAME')) {
    define('APP_NAME', 'StageLink');
}

if (!defined('APP_VERSION')) {
    define('APP_VERSION', '3.0.0');
}