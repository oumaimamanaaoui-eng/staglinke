<?php
/**
 * StageLink v3 - Paramètres / Sécurité (Espace Entreprise)
 * - CORRECTION PATHS & REDIRECTIONS : Utilisation du chemin relatif sécurisé pour le logout.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Paramètres'; 
$db = getDB(); 
$uid = $_SESSION['user_id']; 
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cur  = trim($_POST['current_password'] ?? ''); 
    $new  = trim($_POST['new_password'] ?? ''); 
    $conf = trim($_POST['confirm_password'] ?? '');
    
    if ($cur && $new) {
        $s = $db->prepare("SELECT password FROM users WHERE id = ?"); 
        $s->execute([$uid]); 
        $u = $s->fetch();
        
        if (!password_verify($cur, $u['password'])) {
            $error = 'Mot de passe actuel incorrect.';
        } elseif ($new !== $conf) {
            $error = 'Les mots de passe ne correspondent pas.';
        } elseif (strlen($new) < 6) {
            $error = 'Minimum 6 caractères.';
        } else { 
            $db->prepare("UPDATE users SET password = ? WHERE id = ?")
               ->execute([password_hash($new, PASSWORD_BCRYPT, ['cost' => 10]), $uid]); 
            $success = 'Mot de passe mis à jour !'; 
        }
    }
}

$unreadCount = getUnreadCount($uid);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Paramètres</h1>
    </div>
    
    <?php if ($success): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i><?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-times-circle me-2"></i><?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <div style="max-width:580px">
      <div class="sl-card p-4 mb-3">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-lock me-2" style="color:var(--violet-500)"></i>Sécurité
        </h3>
        <form method="POST">
          <div class="mb-3">
            <label class="sl-label">Mot de passe actuel</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="sl-label">Nouveau mot de passe</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="sl-label">Confirmer</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <button type="submit" class="btn-violet"><i class="fas fa-save me-2"></i>Mettre à jour</button>
        </form>
      </div>
      
      <div class="sl-card p-4" style="border-color:rgba(239,68,68,.3)">
        <h3 style="font-size:1rem;font-weight:700;color:#B91C1C;margin-bottom:12px">
          <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
        </h3>
        <a href="../logout.php" class="btn-violet" style="background:linear-gradient(135deg,#DC2626,#EF4444)">
          <i class="fas fa-sign-out-alt me-2"></i>Se déconnecter
        </a>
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
