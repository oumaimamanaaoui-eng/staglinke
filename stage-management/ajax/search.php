<?php
/**
 * StageLink v3 - API AJAX Recherche & Filtrage des Offres (Espace Étudiant)
 * * INPUT : GET ?keyword=...&city=...&limit=12
 * * OUTPUT : JSON Response standardisé sans crash de syntaxe SQL
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) { 
    echo json_encode(['error' => 'Non autorisé']); 
    exit; 
}

$kw   = trim($_GET['keyword'] ?? '');
$city = trim($_GET['city']   ?? '');
$lim  = min(20, max(1, (int)($_GET['limit'] ?? 12)));

try {
    $db = getDB();
    $where  = ['i.is_active = 1'];
    $params = [];
    
    // Construction dynamique des conditions
    if ($kw) { 
        $where[] = '(i.title LIKE :kw OR i.skills LIKE :kw OR c.name LIKE :kw)'; 
        $params[':kw'] = "%$kw%"; 
    }
    if ($city) { 
        $where[] = 'i.city LIKE :city'; 
        $params[':city'] = "%$city%"; 
    }

    // SQL Template
    $sql = "SELECT i.*, c.name AS company_name, c.logo 
            FROM internships i
            JOIN companies c ON i.company_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY i.created_at DESC LIMIT :limit";

    $s = $db->prepare($sql);
    
    // Bind des paramètres nommés standard
    if ($kw) { $s->bindValue(':kw', $params[':kw'], PDO::PARAM_STR); }
    if ($city) { $s->bindValue(':city', $params[':city'], PDO::PARAM_STR); }
    
    // CORRECTION CRITICAL : Forcer explicitement le type INTEGER sur le LIMIT
    $s->bindValue(':limit', $lim, PDO::PARAM_INT);
    
    $s->execute();
    
    echo json_encode(['success' => true, 'internships' => $s->fetchAll()]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}