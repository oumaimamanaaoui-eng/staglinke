<?php
/**
 * ajax/apply.php
 * Gère la candidature d'un étudiant à une offre de stage.
 * Attendu en POST : internship_id (int)
 */

// --- Toujours répondre en JSON ---
header('Content-Type: application/json; charset=utf-8');

// --- Inclusions ---
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Fonction utilitaire pour réponse JSON propre
function jsonResponse(bool $success, string $message, array $extra = []): void {
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

// --- 1. Vérification méthode HTTP ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée.');
}

// --- 2. Vérification session ---
if (!isLoggedIn() || getCurrentRole() !== 'student') {
    jsonResponse(false, 'Accès refusé. Veuillez vous connecter en tant qu\'étudiant.');
}

// --- 3. Validation de l'entrée ---
$internship_id = filter_input(INPUT_POST, 'internship_id', FILTER_VALIDATE_INT);
if (!$internship_id || $internship_id <= 0) {
    jsonResponse(false, 'Identifiant d\'offre invalide.');
}

// --- 4. Connexion DB ---
try {
    $pdo = getDB();
} catch (Exception $e) {
    jsonResponse(false, 'Erreur de connexion à la base de données.');
}

// --- 5. Récupérer le student_id ET le cv_path depuis la table students ---
$user_id = getCurrentUserId();

$stmt = $pdo->prepare("
    SELECT s.id AS student_id, s.cv_path
    FROM students s
    WHERE s.user_id = :user_id
    LIMIT 1
");
$stmt->execute([':user_id' => $user_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    jsonResponse(false, 'Profil étudiant introuvable.');
}

$student_id = (int) $student['student_id'];
$cv_path    = $student['cv_path'] ?? null; // NULL si l'étudiant n'a pas encore de CV

// --- 6. Vérifier que l'offre existe et récupérer le company_user_id ---
$stmt = $pdo->prepare("
    SELECT i.id, c.user_id AS company_user_id, i.title
    FROM internships i
    INNER JOIN companies c ON c.id = i.company_id
    WHERE i.id = :internship_id
    LIMIT 1
");
$stmt->execute([':internship_id' => $internship_id]);
$internship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$internship) {
    jsonResponse(false, 'Cette offre de stage n\'existe pas ou a été supprimée.');
}

// --- 7. Vérifier si l'étudiant a déjà postulé (contrainte UNIQUE uq_app) ---
$stmt = $pdo->prepare("
    SELECT id FROM applications
    WHERE internship_id = :internship_id AND student_id = :student_id
    LIMIT 1
");
$stmt->execute([
    ':internship_id' => $internship_id,
    ':student_id'    => $student_id,
]);

if ($stmt->fetch()) {
    jsonResponse(false, 'Vous avez déjà postulé à cette offre.');
}

// --- 8. Insérer la candidature ---
// Colonnes exactes de la table applications :
// internship_id, student_id, cv_path, cover_letter, status, applied_at, updated_at
// cover_letter non envoyé par ce formulaire → NULL
// status, applied_at, updated_at → valeurs DEFAULT gérées par MySQL
try {
    $stmt = $pdo->prepare("
        INSERT INTO applications (internship_id, student_id, cv_path, cover_letter)
        VALUES (:internship_id, :student_id, :cv_path, NULL)
    ");
    $stmt->execute([
        ':internship_id' => $internship_id,
        ':student_id'    => $student_id,
        ':cv_path'       => $cv_path,
    ]);

    $application_id = $pdo->lastInsertId();

} catch (PDOException $e) {
    // Doublon sur la contrainte UNIQUE (race condition)
    if ($e->getCode() === '23000') {
        jsonResponse(false, 'Vous avez déjà postulé à cette offre.');
    }
    // Autre erreur SQL
    error_log('apply.php PDO Error: ' . $e->getMessage());
    jsonResponse(false, 'Erreur lors de l\'enregistrement de la candidature.');
}

// --- 9. Insérer la notification pour l'entreprise ---
try {
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, title, message, type)
        VALUES (:user_id, :title, :message, 'info')
    ");
    $stmt->execute([
        ':user_id' => $internship['company_user_id'],
        ':title'   => 'Nouvelle candidature reçue',
        ':message' => 'Un étudiant vient de postuler à votre offre : « ' . $internship['title'] . ' ».',
    ]);
} catch (PDOException $e) {
    // La notification est non-critique : on log sans bloquer le succès
    error_log('apply.php Notification Error: ' . $e->getMessage());
}

// --- 10. Succès ---
jsonResponse(true, 'Votre candidature a été envoyée avec succès.', [
    'application_id' => (int) $application_id,
]);