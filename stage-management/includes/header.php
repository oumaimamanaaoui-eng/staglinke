<?php
/**
 * StageLink v3 - Header HTML (chargé en premier sur toutes les pages)
 * * CORRECTION PATHS ASSETS :
 * - Rendu dynamique des chemins CSS pour qu'ils fonctionnent aussi bien à la racine que dans /student/ ou /company/
 */
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

$unreadCount = isLoggedIn() ? getUnreadCount(getCurrentUserId()) : 0;
$_currentRole = getCurrentRole();

// CORRECTION PATHS : Détecter si la page actuelle est dans un sous-dossier (student, company, admin)
$isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
$basePath = $isSubfolder ? '../assets/' : 'assets/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>StageLink</title>

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234B0082'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='central' text-anchor='middle' fill='white' font-size='18' font-weight='bold'%3ES%3C/text%3E%3C/svg%3E">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="<?= $basePath ?>css/style.css"      rel="stylesheet">
  <link href="<?= $basePath ?>css/dashboard.css"  rel="stylesheet">
  <link href="<?= $basePath ?>css/responsive.css" rel="stylesheet">
</head>
<body>