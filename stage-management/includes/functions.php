<?php
/**
 * StageLink v3 - Fonctions utilitaires globales
 * * OPTIMISATION :
 * - Sécurisation de la fonction timeAgo() contre les écarts de secondes négatives (Inversion relative).
 */

/** Protection XSS : à utiliser sur TOUTE sortie utilisateur dans le HTML */
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Nettoie une entrée utilisateur (input) */
function clean(string $str): string {
    return trim(strip_tags($str));
}

/** Redirige proprement (header + exit) */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/** Badge HTML pour le statut d'une candidature */
function getStatusBadge(string $status): string {
    $badges = [
        'pending'   => '<span class="badge badge-pending"><i class="fas fa-clock me-1"></i>En attente</span>',
        'accepted'  => '<span class="badge badge-accepted"><i class="fas fa-check me-1"></i>Acceptée</span>',
        'rejected'  => '<span class="badge badge-rejected"><i class="fas fa-times me-1"></i>Refusée</span>',
        'interview' => '<span class="badge badge-interview"><i class="fas fa-comments me-1"></i>Entretien</span>',
    ];
    return $badges[$status] ?? '<span class="badge">Inconnu</span>';
}

/** Badge HTML pour le type de contrat */
function getTypeBadge(string $type): string {
    $badges = [
        'stage'      => '<span class="badge badge-type-stage">Stage</span>',
        'alternance' => '<span class="badge badge-type-alt">Alternance</span>',
        'cdi'        => '<span class="badge badge-type-cdi">CDI</span>',
        'cdd'        => '<span class="badge badge-type-cdd">CDD</span>',
    ];
    return $badges[$type] ?? '<span class="badge badge-type-stage">Stage</span>';
}

/** Formate une date en français */
function formatDate(?string $date): string {
    if (!$date) return '—';
    try {
        $d = new DateTime($date);
        $months = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
        return $d->format('d') . ' ' . $months[(int)$d->format('m') - 1] . ' ' . $d->format('Y');
    } catch (Exception $e) {
        return $date;
    }
}

/** Temps relatif */
function timeAgo(?string $datetime): string {
    if (!$datetime) return '';
    try {
        $now = new DateTime();
        $past = new DateTime($datetime);
        
        // CORRECTION BUG LOGIC : Si la date est dans le futur ultra-proche (écart micro-secondes serveur)
        if ($past > $now) {
            return 'À l\'instant';
        }
        
        $diff = $now->diff($past);
        
        if ($diff->d === 0 && $diff->h === 0 && $diff->i < 2) return 'À l\'instant';
        if ($diff->d === 0 && $diff->h === 0) return "Il y a {$diff->i} min";
        if ($diff->d === 0) return "Il y a {$diff->h}h";
        if ($diff->d  <  7) return "Il y a {$diff->d} jour" . ($diff->d > 1 ? 's' : '');
        return formatDate($datetime);
    } catch (Exception $e) {
        return '';
    }
}

/** Génère des tags de compétences */
function getSkillTags(string $skills): string {
    if (empty(trim($skills))) return '';
    $html = '';
    foreach (explode(',', $skills) as $skill) {
        $s = trim($skill);
        if ($s) $html .= '<span class="skill-tag">' . e($s) . '</span>';
    }
    return $html;
}

/** Upload sécurisé d'un fichier */
function uploadFile(array $file, string $destDir, array $allowedMimes = ['application/pdf']): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    // Vérifier le type MIME réel
    if (!function_exists('finfo_open')) return null;
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $realMime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($realMime, $allowedMimes, true)) return null;
    $fileSize = $file['size'] ?? 0;
    if ($fileSize > 5 * 1024 * 1024) return null; // Max 5 Mo

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $dest     = rtrim($destDir, '/') . '/' . $filename;

    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    return move_uploaded_file($file['tmp_name'], $dest) ? $filename : null;
}

/** Nombre de notifications non lues */
function getUnreadCount(int $userId): int {
    try {
        $s = getDB()->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $s->execute([$userId]);
        return (int)$s->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}
