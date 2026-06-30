<?php
/**
 * StageLink v3 - Tableau de bord (Espace Entreprise)
 * * CORRECTION PATHS & REDIRECTIONS :
 * - Rectification des inclusions relatives d'initialisation.
 * - Sécurisation de tous les liens internes via la constante APP_URL pour éviter les erreurs 404 sous XAMPP.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Tableau de bord Entreprise'; 
$db = getDB(); 
$cid = (int)($_SESSION['profile_id'] ?? 0);

// Récupération des statistiques (KPIs)
$s = $db->prepare("SELECT COUNT(DISTINCT i.id) ti, COUNT(DISTINCT a.id) ta, SUM(a.status='accepted') acc, SUM(a.status='pending') pend, SUM(a.status='interview') inter FROM internships i LEFT JOIN applications a ON i.id=a.internship_id WHERE i.company_id=?");
$s->execute([$cid]); 
$stats = $s->fetch();

// Récupération des 5 dernières offres publiées
$so = $db->prepare("SELECT i.*, COUNT(a.id) ac FROM internships i LEFT JOIN applications a ON i.id=a.internship_id WHERE i.company_id=? GROUP BY i.id ORDER BY i.created_at DESC LIMIT 5");
$so->execute([$cid]); 
$offers = $so->fetchAll();

// Récupération des 6 dernières candidatures reçues
$sa = $db->prepare("SELECT a.*, i.title it, s.first_name, s.last_name FROM applications a JOIN internships i ON a.internship_id=i.id JOIN students s ON a.student_id=s.id WHERE i.company_id=? ORDER BY a.applied_at DESC LIMIT 6");
$sa->execute([$cid]); 
$recentApps = $sa->fetchAll();

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header d-flex justify-content-between align-items-center">
      <div>
        <h1 class="page-title">Tableau de bord</h1>
        <p class="page-subtitle">Bienvenue, <?= e($_SESSION['display_name'] ?? '') ?></p>
      </div>
      <a href="<?= APP_URL ?>/add-internship.php" class="btn-violet"><i class="fas fa-plus me-2"></i>Publier un stage</a>
    </div>
    
    <div class="kpi-grid">
      <div class="kpi-card kpi-violet"><div class="kpi-icon"><i class="fas fa-briefcase"></i></div><div><div class="kpi-value" data-target="<?=(int)$stats['ti']?>"><?=(int)$stats['ti']?></div><div class="kpi-label">Offres publiées</div></div></div>
      <div class="kpi-card kpi-orange"><div class="kpi-icon"><i class="fas fa-users"></i></div><div><div class="kpi-value" data-target="<?=(int)$stats['ta']?>"><?=(int)$stats['ta']?></div><div class="kpi-label">Candidatures</div></div></div>
      <div class="kpi-card kpi-green"><div class="kpi-icon"><i class="fas fa-check-circle"></i></div><div><div class="kpi-value" data-target="<?=(int)$stats['acc']?>"><?=(int)$stats['acc']?></div><div class="kpi-label">Acceptées</div></div></div>
      <div class="kpi-card kpi-blue"><div class="kpi-icon"><i class="fas fa-comments"></i></div><div><div class="kpi-value" data-target="<?=(int)$stats['inter']?>"><?=(int)$stats['inter']?></div><div class="kpi-label">Entretiens</div></div></div>
    </div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">
      <div class="sl-card">
        <div class="sl-card-header"><span class="sl-card-title">Mes offres</span><a href="<?= APP_URL ?>/company/internships.php" class="sl-card-link">Voir tout</a></div>
        <?php if (empty($offers)): ?>
          <div class="empty-state p-4">
            <div class="empty-state-icon"><i class="fas fa-briefcase"></i></div>
            <div class="empty-state-title">Aucune offre</div>
            <a href="<?= APP_URL ?>/company/add-internship.php" class="btn-violet mt-2" style="font-size:.82rem;padding:8px 16px">Publier</a>
          </div>
        <?php else: foreach ($offers as $o): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:13px 18px;border-bottom:1px solid var(--border-color)">
            <div>
              <div style="font-weight:600;font-size:.875rem"><?= e($o['title']) ?></div>
              <div style="font-size:.75rem;color:var(--text-light)"><?= e($o['city']) ?> · <?= $o['ac'] ?> candidature(s)</div>
            </div>
            <span class="badge <?= $o['is_active'] ? 'badge-accepted' : 'badge-rejected' ?>"><?= $o['is_active'] ? 'Active' : 'Inactive' ?></span>
          </div>
        <?php endforeach; endif; ?>
      </div>
      
      <div class="sl-card">
        <div class="sl-card-header"><span class="sl-card-title">Dernières candidatures</span><a href="<?= APP_URL ?>/company/applications.php" class="sl-card-link">Voir tout</a></div>
        <?php if (empty($recentApps)): ?>
          <div class="empty-state p-4"><div class="empty-state-icon"><i class="fas fa-inbox"></i></div><div class="empty-state-title">Aucune candidature</div></div>
        <?php else: foreach ($recentApps as $a): ?>
          <div style="display:flex;align-items:center;gap:12px;padding:11px 18px;border-bottom:1px solid var(--border-color)">
            <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#4B0082,#6B3FA0);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0">
              <?= e(strtoupper(substr($a['first_name'], 0, 1))) ?>
            </div>
            <div style="flex:1">
              <div style="font-weight:600;font-size:.85rem"><?= e($a['first_name'] . ' ' . $a['last_name']) ?></div>
              <div style="font-size:.72rem;color:var(--text-light)"><?= e($a['it']) ?></div>
            </div>
            <?= getStatusBadge($a['status']) ?>
          </div>
        <?php endforeach; endif; ?>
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