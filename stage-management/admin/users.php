<?php
/**
 * StageLink v3 - Gestion des Utilisateurs (Espace Administration)
 * * CORRECTION PATHS & REDIRECTIONS :
 * - Rectification de l'inclusion relative pour l'initialisation de database.php.
 * - Sécurisation complète des redirections PHP et des routings HTML via la constante APP_URL.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('admin');

$pageTitle = 'Utilisateurs'; 
$db = getDB();

// Action Toggle Statut (Activer/Désactiver) - Sécurité : Impossible de s'auto-bloquer
if (isset($_GET['toggle']) && is_numeric($_GET['toggle']) && (int)$_GET['toggle'] !== $_SESSION['user_id']) {
    $db->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?")->execute([(int)$_GET['toggle']]);
    // CORRECTION REDIRECTION
    header('Location: ' . APP_URL . '/admin/users.php'); 
    exit;
}

// Action Supprimer Utilisateur - Sécurité : Impossible de s'auto-supprimer
if (isset($_GET['delete']) && is_numeric($_GET['delete']) && (int)$_GET['delete'] !== $_SESSION['user_id']) {
    $db->prepare("DELETE FROM users WHERE id = ?")->execute([(int)$_GET['delete']]);
    // CORRECTION REDIRECTION
    header('Location: ' . APP_URL . '/admin/users.php'); 
    exit;
}

$rf = trim($_GET['role'] ?? '');

// Base Query avec fusion dynamique du nom d'affichage
$sql = "SELECT u.*, COALESCE(CONCAT(s.first_name, ' ', s.last_name), co.name, 'Administrateur') dname 
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        LEFT JOIN companies co ON u.id = co.user_id";
$params = [];

// Filtrage par rôle si spécifié
if ($rf && in_array($rf, ['student', 'company', 'admin'])) { 
    $sql .= " WHERE u.role = ?"; 
    $params[] = $rf; 
}

$sql .= " ORDER BY u.created_at DESC";
$s = $db->prepare($sql); 
$s->execute($params); 
$users = $s->fetchAll();

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Utilisateurs</h1>
      <p class="page-subtitle"><?= count($users) ?> utilisateur(s)</p>
    </div>
    
    <div class="sl-card p-3 mb-3">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
        <div>
          <label class="sl-label">Filtrer par rôle</label>
          <select name="role" class="form-select" style="min-width:160px">
            <option value="">Tous</option>
            <option value="student" <?= $rf === 'student' ? 'selected' : '' ?>>Étudiant</option>
            <option value="company" <?= $rf === 'company' ? 'selected' : '' ?>>Entreprise</option>
            <option value="admin"   <?= $rf === 'admin' ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>
        <button type="submit" class="btn-violet" style="padding:9px 18px">Filtrer</button>
       
      </form>
    </div>
    
    <div class="sl-card">
      <div style="overflow-x:auto">
        <table class="sl-table">
          <thead>
            <tr>
              <th>Utilisateur</th>
              <th>Email</th>
              <th>Rôle</th>
              <th>Statut</th>
              <th>Inscription</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($users)): ?>
              <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--text-light)">Aucun utilisateur.</td>
              </tr>
            <?php else: foreach ($users as $u): ?>
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#4B0082,#6B3FA0);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0">
                      <?= e(strtoupper(substr($u['dname'], 0, 1))) ?>
                    </div>
                    <span style="font-weight:600;font-size:.875rem"><?= e($u['dname']) ?></span>
                  </div>
                </td>
                <td style="font-size:.82rem;color:var(--text-light)"><?= e($u['email']) ?></td>
                <td>
                  <span class="badge" style="background:var(--violet-100);color:var(--violet-700);border:1px solid var(--violet-200)">
                    <?= e($u['role']) ?>
                  </span>
                </td>
                <td>
                  <span class="badge <?= $u['is_active'] ? 'badge-accepted' : 'badge-rejected' ?>">
                    <?= $u['is_active'] ? 'Actif' : 'Inactif' ?>
                  </span>
                </td>
                <td style="font-size:.78rem;color:var(--text-light)"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td>
                  <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                    <div class="d-flex gap-1">
                      <a href="?toggle=<?= $u['id'] ?>" class="btn-light-action" style="font-size:.75rem;padding:5px 9px" title="<?= $u['is_active'] ? 'Désactiver' : 'Activer' ?>">
                        <i class="fas fa-<?= $u['is_active'] ? 'ban' : 'check' ?>"></i>
                      </a>
                      <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')" class="btn-violet" style="font-size:.75rem;padding:5px 9px;background:linear-gradient(135deg,#DC2626,#EF4444)">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  <?php else: ?>
                    <span style="font-size:.78rem;color:var(--text-light);font-style:italic">Vous</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    
  </div>
</div>
<script>
// Baht l-fouqani dyal la Navbar
document.getElementById('topbarSearchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault(); 
        let keyword = this.value;
        if(keyword.trim() !== "") {
            window.location.href = 'internships.php?q=' + encodeURIComponent(keyword);
        }
    }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>