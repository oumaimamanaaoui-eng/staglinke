<?php
/**
 * StageLink v3 - API AJAX Mise à jour du Statut des Candidatures (Espace Entreprise)
 * * INPUT : POST via AJAX (application_id, status)
 * * OUTPUT : JSON Response standardisé avec notifications automatiques
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Sécurisation de l'accès au rôle Entreprise uniquement
if (!isLoggedIn() || getCurrentRole() !== 'company') { 
    echo json_encode(['success' => false, 'message' => 'Accès refusé.']); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    echo json_encode(['success' => false, 'message' => 'Méthode invalide.']); 
    exit; 
}

$aid     = (int)($_POST['application_id'] ?? 0);
$ns      = trim($_POST['status'] ?? '');
$allowed = ['pending', 'accepted', 'rejected', 'interview'];

if (!$aid || !in_array($ns, $allowed)) { 
    echo json_encode(['success' => false, 'message' => 'Données invalides ou statut non autorisé.']); 
    exit; 
}

try {
    $db = getDB();
    
    // ID dial la entreprise connectée (profile_id mîn la session)
    $company_id = (int)($_SESSION['profile_id'] ?? 0);

    // FIX SQL: Vérification stricte en utilisant company_id direct de la table internships
    $c = $db->prepare("SELECT a.id, i.title, s.user_id AS suid FROM applications a
                        JOIN internships i ON a.internship_id = i.id
                        JOIN students s ON a.student_id = s.id
                        WHERE a.id = ? AND i.company_id = ?");
    $c->execute([$aid, $company_id]); 
    $app = $c->fetch();
    
    if (!$app) { 
        echo json_encode(['success' => false, 'message' => 'Action non autorisée ou candidature introuvable.']); 
        exit; 
    }

    // Mise à jour du statut dans la base de données
    $db->prepare("UPDATE applications SET status = ? WHERE id = ?")->execute([$ns, $aid]);

    // Préparation dynamique des notifications personnalisées pour l'étudiant
    $labels = [
        'accepted'  => 'Candidature acceptée',
        'rejected'  => 'Candidature refusée',
        'interview' => 'Entretien planifié',
        'pending'   => 'Statut mis à jour'
    ];
    
    $msgs = [
        'accepted'  => 'Félicitations ! Votre candidature pour « ' . $app['title'] . ' » a été acceptée.',
        'rejected'  => 'Votre candidature pour « ' . $app['title'] . ' » n\'a pas été retenue.',
        'interview' => 'Vous êtes convoqué(e) pour un entretien pour « ' . $app['title'] . ' ».',
        'pending'   => 'Le statut de votre candidature pour « ' . $app['title'] . ' » a été mis à jour.'
    ];
    
    $types = [
        'accepted'  => 'success',
        'rejected'  => 'danger',
        'interview' => 'success',
        'pending'   => 'info'
    ];
    
    // Envoi automatique de la notification à l'étudiant concerné
    $db->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)")
       ->execute([$app['suid'], $labels[$ns], $msgs[$ns], $types[$ns]]);

    // Response JSON standardisée avec message de succès pour l'UI
    echo json_encode(['success' => true, 'message' => 'Statut mis à jour et étudiant notifié !']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}