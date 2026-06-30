<?php
/**
 * StageLink v3 - API AJAX Notifications Centralisée (Espaces Rôles Globaux)
 * * INPUT : GET ?action= [count | list | mark_read | mark_all_read]
 * * OUTPUT : JSON Response standardisé
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Vérification de la session globale
if (!isLoggedIn()) { 
    echo json_encode(['error' => 'Non autorisé']); 
    exit; 
}

$action = $_GET['action'] ?? 'list';
$uid    = getCurrentUserId();
$db     = getDB();

switch ($action) {
    case 'count':
        $s = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $s->execute([$uid]);
        echo json_encode(['count' => (int)$s->fetchColumn()]);
        break;
        
    case 'list':
        $lim = (int)($_GET['limit'] ?? 10);
        
        // CORRECTION CRITICAL : Utilisation de bindValue pour forcer le type INTEGER sur le LIMIT
        $s = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT :limit");
        $s->bindValue(':user_id', $uid, PDO::PARAM_INT);
        $s->bindValue(':limit', $lim, PDO::PARAM_INT);
        $s->execute();
        
        $notifs = $s->fetchAll();
        foreach ($notifs as &$n) {
            $n['time_ago'] = timeAgo($n['created_at']);
        }
        echo json_encode(['notifications' => $notifs]);
        break;
        
    case 'mark_read':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?")
               ->execute([$id, $uid]);
        }
        echo json_encode(['success' => true]);
        break;
        
    case 'mark_all_read':
        $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")
           ->execute([$uid]);
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['error' => 'Action inconnue']);
}