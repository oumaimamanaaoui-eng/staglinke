<?php
/**
 * StageLink v3 - Profil Entreprise
 * * CORRECTION PATHS & BUGS :
 * - Rectification de l'inclusion de database.php
 * - Sécurisation de la source d'affichage de l'image du logo grâce à APP_URL.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Profil Entreprise'; 
$db = getDB(); 
$uid = $_SESSION['user_id'];

$s = $db->prepare("SELECT c.*, u.email FROM companies c JOIN users u ON c.user_id = u.id WHERE c.user_id = ?");
$s->execute([$uid]); 
$co = $s->fetch();

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = []; 
    foreach (['name', 'sector', 'description', 'city', 'website', 'phone'] as $f) {
        $d[$f] = clean($_POST[$f] ?? '');
    }
    
    try {
        $db->prepare("UPDATE companies SET name = ?, sector = ?, description = ?, city = ?, website = ?, phone = ? WHERE user_id = ?")
           ->execute(array_merge(array_values($d), [$uid]));
        
        $_SESSION['display_name'] = $d['name'];
        
        if (!empty($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $name = uploadFile($_FILES['logo'], __DIR__ . '/../uploads/logos/', ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml']);
            if ($name) { 
                $db->prepare("UPDATE companies SET logo = ? WHERE user_id = ?")->execute([$name, $uid]); 
            }
        }
        
        $success = 'Profil mis à jour !';
        $s->execute([$uid]); 
        $co = $s->fetch();
    } catch (Exception $e) { 
        $error = $e->getMessage(); 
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
      <h1 class="page-title">Profil Entreprise</h1>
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
    
    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:260px 1fr;gap:22px;align-items:start">
        
        <div class="sl-card p-4 text-center">
          <div style="width:90px;height:90px;border-radius:16px;background:var(--violet-100);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:var(--violet-700);margin:0 auto 14px;border:2px solid var(--violet-200);overflow:hidden">
            <?php if (!empty($co['logo'])): ?>
              <img src="<?= APP_URL ?>/uploads/logos/<?= e($co['logo']) ?>" style="width:100%;height:100%;object-fit:contain;padding:6px" alt="Logo <?= e($co['name'] ?? '') ?>">
            <?php else: ?>
              <?= e(strtoupper(substr($co['name'] ?? 'C', 0, 1))) ?>
            <?php endif; ?>
          </div>
          <div style="font-size:1.1rem;font-weight:700;margin-bottom:4px"><?= e($co['name'] ?? '') ?></div>
          <div style="font-size:.82rem;color:var(--text-light);margin-bottom:16px"><?= e($co['sector'] ?? '') ?></div>
          
          <?php if ($co['is_verified']): ?>
            <div style="display:inline-flex;align-items:center;gap:5px;background:#D1FAE5;color:#047857;font-size:.78rem;font-weight:600;padding:4px 12px;border-radius:20px;margin-bottom:14px">
              <i class="fas fa-check-circle"></i>Entreprise vérifiée
            </div><br>
          <?php endif; ?>
          
          <label style="cursor:pointer;display:block">
            <span class="btn-violet-outline" style="display:block;text-align:center;font-size:.82rem;padding:8px 12px">
              <i class="fas fa-camera me-1"></i>Changer la photo
            </span>
             <input type="file" name="avatar" accept="image/*" style="display:none">
          </label>
        </div>
        
        <div>
          <div class="sl-card p-4 mb-3">
            <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
              <i class="fas fa-building me-2" style="color:var(--violet-500)"></i>Informations entreprise
            </h3>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="sl-label">Nom de l'entreprise</label>
                <input type="text" name="name" class="form-control" value="<?= e($co['name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="sl-label">Secteur d'activité</label>
                <input type="text" name="sector" class="form-control" value="<?= e($co['sector'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="sl-label">Ville</label>
                <input type="text" name="city" class="form-control" value="<?= e($co['city'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="sl-label">Téléphone</label>
                <input type="tel" name="phone" class="form-control" value="<?= e($co['phone'] ?? '') ?>">
              </div>
              <div class="col-12">
                <label class="sl-label">Site web</label>
                <input type="url" name="website" class="form-control" placeholder="https://..." value="<?= e($co['website'] ?? '') ?>">
              </div>
              <div class="col-12">
                <label class="sl-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?= e($co['description'] ?? '') ?></textarea>
              </div>
            </div>
          </div>
          <button type="submit" class="btn-violet"><i class="fas fa-save me-2"></i>Enregistrer</button>
        </div>
        
      </div>
    </form>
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