<?php
/**
 * StageLink v3 - Suppression Définitive d'un Stage (Admin)
 * Fichier: /admin/delete-internship.php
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
    
    try {
        // 1. Supprimer l-candidatures liés l had l-stage hit hya l-ouwwla (Anti-error constraints)
        $deleteApps = $db->prepare("DELETE FROM applications WHERE internship_id = ?");
        $deleteApps->execute([$id]);
        
        // 2. Supprimer l-stage dynamic mn la table internships
        $deleteIntern = $db->prepare("DELETE FROM internships WHERE id = ?");
        $deleteIntern->execute([$id]);
        
    } catch (PDOException $e) {
        // Ila bqa chi error f SQL, iqdr n-choufouh hna
        die("Erreur de suppression : " . $e->getMessage());
    }
}

// 3. Redirection l la page dyal l-admin
header('Location: internships.php');
exit;