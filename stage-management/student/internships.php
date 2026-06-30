<?php
/**
 * StageLink v3 - Stages disponibles (Liste & Filtres Étudiant)
 * - CORRECTION PATHS & SCRIPT AJAX POUR POSTULER (VERS ../ajax/apply.php)
 * - CORRECTION DES PARAMÈTRES DE RECHERCHE (q & keyword)
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole('student');

$pageTitle = 'Stages disponibles';
$db = getDB(); 
$sid = (int)($_SESSION['profile_id'] ?? 0);

// Récupération dynamique du mot-clé (q ou keyword)
$q = trim($_GET['q'] ?? $_GET['keyword'] ?? ''); 
$city = trim($_GET['city'] ?? ''); 
$type = trim($_GET['type'] ?? '');

$where = ['i.is_active=1']; 
$params = [$sid];

if ($q) { 
    $where[] = '(i.title LIKE ? OR i.skills LIKE ? OR c.name LIKE ?)'; 
    $k = "%$q%"; 
    $params = array_merge($params, [$k, $k, $k]); 
}
if ($city) { 
    $where[] = 'i.city LIKE ?'; 
    $params[] = "%$city%"; 
}
if ($type && in_array($type, ['stage', 'alternance', 'cdi', 'cdd'])) { 
    $where[] = 'i.type=?'; 
    $params[] = $type; 
}

$sql = "SELECT i.*, c.name company_name, c.logo, (SELECT COUNT(*) FROM applications a WHERE a.internship_id=i.id AND a.student_id=?) applied FROM internships i JOIN companies c ON i.company_id=c.id WHERE ".implode(' AND ', $where)." ORDER BY i.created_at DESC";
$s = $db->prepare($sql); 
$s->execute($params); 
$interns = $s->fetchAll();

$cities = $db->query("SELECT DISTINCT city FROM internships WHERE is_active=1 AND city IS NOT NULL ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
$unreadCount = getUnreadCount($_SESSION['user_id']);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="page-header d-flex justify-content-between align-items-center">
      <div><h1 class="page-title">Stages disponibles</h1><p class="page-subtitle"><?= count($interns) ?> offre(s)</p></div>
    </div>
    <div class="sl-card mb-4 p-3">
      <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4"><label class="sl-label">Mot-clé</label>
          <div style="position:relative"><i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-light);font-size:.85rem"></i>
          <input type="text" name="q" class="form-control" style="padding-left:36px" placeholder="Titre, compétence..." value="<?= e($q) ?>"></div></div>
        <div class="col-md-3"><label class="sl-label">Ville</label>
          <select name="city" class="form-select"><option value="">Toutes les villes</option>
          <?php foreach($cities as $c): ?><option value="<?= e($c) ?>" <?= $city===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?>
          </select></div>
        <div class="col-md-3"><label class="sl-label">Type</label>
          <select name="type" class="form-select"><option value="">Tous</option>
          <option value="stage"      <?= $type==='stage'?'selected':'' ?>>Stage</option>
          <option value="alternance" <?= $type==='alternance'?'selected':'' ?>>Alternance</option>
          <option value="cdi"        <?= $type==='cdi'?'selected':'' ?>>CDI</option>
          <option value="cdd"        <?= $type==='cdd'?'selected':'' ?>>CDD</option>
          </select></div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn-violet w-100"><i class="fas fa-filter me-1"></i>Filtrer</button>
          <?php if($q||$city||$type): ?><a href="internships.php" class="btn-violet-outline"><i class="fas fa-times"></i></a><?php endif; ?>
        </div>
      </form>
    </div>
    <?php if(empty($interns)): ?>
    <div class="empty-state"><div class="empty-state-icon"><i class="fas fa-search-minus"></i></div><div class="empty-state-title">Aucun stage trouvé</div><div class="empty-state-text">Modifiez vos critères de recherche.</div></div>
    <?php else: ?><div class="intern-grid"><?php foreach($interns as $i): ?>
    <div class="intern-card">
      <div class="intern-header">
        <div class="co-logo-box"><?php if($i['logo']): ?><img src="../uploads/logos/<?= e($i['logo']) ?>" alt="Logo"><?php else: ?><?= e(strtoupper(substr($i['company_name'],0,1))) ?><?php endif; ?></div>
        <div><div class="intern-title"><?= e($i['title']) ?></div><div class="intern-company"><?= e($i['company_name']) ?></div></div>
      </div>
      <div class="intern-meta"><span class="intern-meta-item"><i class="fas fa-map-marker-alt"></i><?= e($i['city']) ?></span><span class="intern-meta-item"><i class="fas fa-clock"></i><?= e($i['duration']) ?></span><?= getTypeBadge($i['type']) ?></div>
      <p style="font-size:.8rem;color:var(--text-light);line-height:1.5"><?= e(mb_strimwidth($i['description']??'',0,90,'...')) ?></p>
      <div class="intern-skills"><?= getSkillTags($i['skills']??'') ?></div>
      <div class="intern-footer"><?= $i['salary']?'<span class="intern-salary">'.e($i['salary']).'</span>':'<span></span>' ?>
        <div class="d-flex gap-2">
          <a href="internship-details.php?id=<?= $i['id'] ?>" class="btn-intern-details">Détails</a>
          <?php if($i['applied']): ?><button class="btn-intern-apply" disabled style="background:#10B981"><i class="fas fa-check me-1"></i>Postulé</button>
          <?php else: ?><button class="btn-intern-apply" onclick="applyToInternship(<?= $i['id'] ?>,this)">Postuler</button><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?></div><?php endif; ?>
  </div>
</div>

<script>
function applyToInternship(internshipId, btn) {
    // Désactiver le bouton pour éviter les double-clics
    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Envoi...';

    const formData = new FormData();
    formData.append('internship_id', internshipId);

    fetch('../ajax/apply.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Vérifier que la réponse HTTP est OK avant de parser le JSON
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error('Erreur serveur (' + response.status + '): ' + text);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Changer visuellement le bouton en "Postulé"
            btn.innerHTML = '✓ Postulé';
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            btn.disabled = true;
            showToast('Candidature envoyée avec succès !', 'success');
        } else {
            // Erreur métier renvoyée par le PHP (ex: déjà postulé)
            btn.disabled = false;
            btn.innerHTML = originalText;
            showToast(data.message || 'Une erreur est survenue.', 'danger');
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        console.error('Erreur AJAX:', error);
        showToast('Erreur de connexion : ' + error.message, 'danger');
    });
}

// Utilitaire toast (adapte selon ton système de notifications UI)
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container') 
                   || document.body;
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} toast-notification`;
    toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:300px;';
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}
</script>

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