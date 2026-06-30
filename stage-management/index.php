<?php
/**
 * StageLink v3 - Point d'entrée principal
 * Redirige vers l'espace correct selon le rôle
 * * CORRECTION : Suppression des slashes initiaux pour les chemins relatifs
 */
require_once __DIR__ . '/includes/session.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

switch (getCurrentRole()) {
    case 'student':
        header('Location: student/dashboard.php');
        exit;
    case 'company':
        header('Location: company/dashboard.php');
        exit;
    case 'admin':
        header('Location: admin/dashboard.php');
        exit;
    default:
        destroySession();
        header('Location: login.php');
        exit;
}
