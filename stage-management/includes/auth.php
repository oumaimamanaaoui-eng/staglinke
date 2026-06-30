<?php
/**
 * StageLink v3 - Authentification (Fonctions Backend)
 * * CORRECTION PATHS :
 * - Ajustement des require_once puisque auth.php est déjà à l'intérieur du dossier /includes/
 */
require_once __DIR__ . '/../config/database.php';
// CORRECTION : auth.php est déjà dans includes/, donc pas besoin de /../includes/
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

/**
 * Tente de connecter un utilisateur.
 * Retourne true si succès, false sinon.
 */
function loginUser(string $email, string $password): bool {
    if (empty($email) || empty($password)) {
        return false;
    }

    $db   = getDB();
    $stmt = $db->prepare(
        "SELECT u.id, u.password, u.role, u.is_active
         FROM users u
         WHERE u.email = ?
         LIMIT 1"
    );
    $stmt->execute([mb_strtolower(trim($email))]);
    $user = $stmt->fetch();

    // Vérifications : user existe + actif + mot de passe correct
    if (!$user || !$user['is_active'] || !password_verify($password, $user['password'])) {
        return false;
    }

    // ── Régénérer l'ID de session (protection contre la fixation) ──
    session_regenerate_id(true);

    // ── Stocker les données de session ──
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['email']   = $email;

    // Charger le profil selon le rôle
    switch ($user['role']) {
        case 'student':
            $s = $db->prepare("SELECT id, first_name, last_name, avatar FROM students WHERE user_id = ?");
            $s->execute([$user['id']]);
            $profile = $s->fetch();
            if ($profile) {
                $_SESSION['profile_id']   = (int)$profile['id'];
                $_SESSION['display_name'] = trim($profile['first_name'] . ' ' . $profile['last_name']);
                $_SESSION['avatar']       = $profile['avatar'];
            }
            break;

        case 'company':
            $s = $db->prepare("SELECT id, name, logo FROM companies WHERE user_id = ?");
            $s->execute([$user['id']]);
            $profile = $s->fetch();
            if ($profile) {
                $_SESSION['profile_id']   = (int)$profile['id'];
                $_SESSION['display_name'] = $profile['name'];
                $_SESSION['logo']         = $profile['logo'];
            }
            break;

        case 'admin':
            $_SESSION['display_name'] = 'Administrateur';
            break;
    }

    return true;
}

/**
 * Inscription d'un nouvel utilisateur.
 */
function registerUser(array $data): array {
    // ── Validation ──
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Adresse email invalide.'];
    }
    if (empty($data['password']) || strlen($data['password']) < 6) {
        return ['success' => false, 'message' => 'Mot de passe : minimum 6 caractères.'];
    }
    $role = in_array($data['role'] ?? '', ['student', 'company']) ? $data['role'] : 'student';

    $db    = getDB();
    $email = mb_strtolower(trim($data['email']));

    // Vérifier doublons
    $chk = $db->prepare("SELECT id FROM users WHERE email = ?");
    $chk->execute([$email]);
    if ($chk->fetch()) {
        return ['success' => false, 'message' => 'Cette adresse email est déjà utilisée.'];
    }

    $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 10]);

    $db->beginTransaction();
    try {
        // Créer le compte
        $s = $db->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        $s->execute([$email, $hash, $role]);
        $uid = (int)$db->lastInsertId();

        // Créer le profil selon le rôle
        if ($role === 'student') {
            $s2 = $db->prepare(
                "INSERT INTO students (user_id, first_name, last_name, city, university, field_of_study)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $s2->execute([
                $uid,
                htmlspecialchars(strip_tags($data['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars(strip_tags($data['last_name']  ?? ''), ENT_QUOTES, 'UTF-8'),
                $data['city']       ?? '',
                $data['university'] ?? '',
                $data['field']      ?? '',
            ]);
        } elseif ($role === 'company') {
            $s2 = $db->prepare(
                "INSERT INTO companies (user_id, name, sector, city) VALUES (?, ?, ?, ?)"
            );
            $s2->execute([
                $uid,
                htmlspecialchars(strip_tags($data['company_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
                $data['sector'] ?? '',
                $data['city']   ?? '',
            ]);
        }

        $db->commit();
        return ['success' => true];

    } catch (Exception $e) {
        $db->rollBack();
        error_log('Register error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de l\'inscription. Réessayez.'];
    }
}
