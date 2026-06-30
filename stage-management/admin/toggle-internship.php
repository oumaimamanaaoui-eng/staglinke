<?php
/**
 * StageLink v3 - Activer / Désactiver un Stage (Admin)
 * Fichier: /admin/toggle-internship.php
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Verification Admin
requireRole('admin');

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $db = getDB();
    
    // 1. Kan-jibou l-statut l-hali dyal l-stage
    $stmt = $db->prepare("SELECT is_active FROM internships WHERE id = ?");
    $stmt->execute([$id]);
    $internship = $stmt->fetch();
    
    if ($internship) {
        // 2. Kan-qlebo l-statut dynamic
        $newStatus = ($internship['is_active'] == 1) ? 0 : 1;
        
        $update = $db->prepare("UPDATE internships SET is_active = ? WHERE id = ?");
        $update->execute([$newStatus, $id]);
    }
}

// 3. Redirection l la page l-asliya dyal l-admin
header('Location: internships.php');
exit;