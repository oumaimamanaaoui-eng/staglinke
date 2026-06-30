<?php
/**
 * StageLink v3 - Candidatures reçues (Espace Entreprise)
 * * CORRECTION PATHS & BUGS :
 * - Ajustement des inclusions relatives depuis le dossier /company/
 * - Sécurisation du lien de téléchargement des CVs grâce à la constante APP_URL.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Candidatures'; 
$db = getDB(); 
$cid = (int)($_SESSION['profile_id'] ?? 0); 
$idf = (int)($_GET['internship'] ?? 0);

$sql = "SELECT a.*, i.title it, s.first_name, s.last_name, s.university, u.email 
        FROM applications a 
        JOIN internships i ON a.internship_id = i.id 
        JOIN students s ON a.student_id = s.id 
        JOIN users u ON s.user_id = u.id 
        WHERE i.company_id = ?";

$params = [$cid]; 
if ($idf) { 
    $sql .= " AND a.internship_id = ?"; 
    $params[] = $idf; 
} 
$sql .= " ORDER BY a.applied_at DESC";

$s = $db->prepare($sql); 
$s->execute($params); 
$apps = $s->fetchAll();

$offers = $db->prepare("SELECT id, title FROM internships WHERE company_id = ? ORDER BY title"); 
$offers->execute([$cid]); 
$offList = $offers->fetchAll();

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Candidatures reçues</h1>
      <p class="page-subtitle"><?= count($apps) ?> candidature(s)</p>
    </div>
    
    <div class="sl-card p-3 mb-3">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
        <div style="flex:1">
          <label class="sl-label">Filtrer par offre</label>
          <select name="internship" class="form-select">
            <option value="">Toutes les offres</option>
            <?php foreach ($offList as $o): ?>
              <option value="<?= $o['id'] ?>" <?= $idf == $o['id'] ? 'selected' : '' ?>><?= e($o['title']) ?></option>
            <?php endforeach; ?>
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
              <th>Candidat</th>
              <th>Université</th>
              <th>Poste</th>
              <th>Date</th>
              <th>CV</th>
              <th>Statut</th>
              <th>Modifier</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($apps)): ?>
              <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">Aucune candidature.</td>
              </tr>
            <?php else: foreach ($apps as $a): ?>
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#4B0082,#6B3FA0);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0">
                      <?= e(strtoupper(substr($a['first_name'], 0, 1))) ?>
                    </div>
                    <div>
                      <div style="font-weight:600;font-size:.875rem"><?= e($a['first_name'] . ' ' . $a['last_name']) ?></div>
                      <div style="font-size:.72rem;color:var(--text-light)"><?= e($a['email']) ?></div>
                    </div>
                  </div>
                </td>
                <td style="font-size:.82rem;color:var(--text-light)"><?= e($a['university'] ?? '') ?></td>
                <td style="font-weight:600;font-size:.82rem"><?= e($a['it']) ?></td>
                <td style="font-size:.75rem;color:var(--text-light)"><?= date('d/m/Y', strtotime($a['applied_at'])) ?></td>
                <td>
                  <?php if ($a['cv_path']): ?>
                    <a href="<?= APP_URL ?>/uploads/cvs/<?= e($a['cv_path']) ?>" target="_blank" style="color:var(--violet-600);font-size:.8rem;font-weight:600">
                      <i class="fas fa-file-pdf me-1" style="color:#EF4444"></i>CV
                    </a>
                  <?php else: ?>
                    <span style="color:var(--text-light);font-size:.78rem">—</span>
                  <?php endif; ?>
                </td>
                <td><?= getStatusBadge($a['status']) ?></td>
                <td>
                  <select class="form-select" style="font-size:.78rem;padding:5px 10px;min-width:130px" onchange="forceUpdateStatus(<?= $a['id'] ?>,this.value)">
                    <option value="pending"   <?= $a['status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                    <option value="accepted"  <?= $a['status'] === 'accepted' ? 'selected' : '' ?>>Acceptée</option>
                    <option value="interview" <?= $a['status'] === 'interview' ? 'selected' : '' ?>>Entretien</option>
                    <option value="rejected"  <?= $a['status'] === 'rejected' ? 'selected' : '' ?>>Refusée</option>
                  </select>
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
// FIX ULTRA DIRECT: Utilisation d'un nom de fonction unique pour squeezer le cache du navigateur
function forceUpdateStatus(appId, newStatus) {
  var fd = new FormData();
  fd.append('application_id', appId);
  fd.append('status', newStatus);

  fetch('/stage-management/ajax/update-status.php', { method: 'POST', body: fd })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (d.success) {
        location.reload();
      } else {
        alert(d.message || 'Erreur lors de la mise à jour.');
      }
    })
    .catch(function () { 
      alert('Erreur réseau.'); 
    });
}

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