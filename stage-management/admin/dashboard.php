<?php
/**
 * StageLink v3 - Dashboard (Espace Administration)
 * * CORRECTION PATHS & ROUTING :
 * - Rectification de l'inclusion relative pour l'initialisation du core.
 * - Sécurisation des liens internes de l'administration via la constante APP_URL.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('admin');

$pageTitle = 'Administration'; 
$db = getDB();

// Global stats calculation
$stats = [
  'users'        => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'students'     => $db->query("SELECT COUNT(*) FROM students")->fetchColumn(),
  'companies'    => $db->query("SELECT COUNT(*) FROM companies")->fetchColumn(),
  'internships'  => $db->query("SELECT COUNT(*) FROM internships WHERE is_active=1")->fetchColumn(),
  'applications' => $db->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
  'accepted'     => $db->query("SELECT COUNT(*) FROM applications WHERE status='accepted'")->fetchColumn(),
];

// Fetch 8 most recent registered users with combined display name
$recentUsers = $db->query("SELECT u.*, COALESCE(CONCAT(s.first_name,' ',s.last_name), co.name, 'Administrateur') dname FROM users u LEFT JOIN students s ON u.id=s.user_id LEFT JOIN companies co ON u.id=co.user_id ORDER BY u.created_at DESC LIMIT 8")->fetchAll();

// Fetch 5 most recent internship offers
$recentInterns = $db->query("SELECT i.*, c.name cn FROM internships i JOIN companies c ON i.company_id=c.id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
<?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Tableau de bord Admin</h1>
      <p class="page-subtitle">Vue d'ensemble de la plateforme StageLink</p>
    </div>
    
    <div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="kpi-card kpi-violet"><div class="kpi-icon"><i class="fas fa-users"></i></div><div><div class="kpi-value" data-target="<?= $stats['users'] ?>"><?= $stats['users'] ?></div><div class="kpi-label">Utilisateurs</div></div></div>
      <div class="kpi-card kpi-green"><div class="kpi-icon"><i class="fas fa-user-graduate"></i></div><div><div class="kpi-value" data-target="<?= $stats['students'] ?>"><?= $stats['students'] ?></div><div class="kpi-label">Étudiants</div></div></div>
      <div class="kpi-card kpi-orange"><div class="kpi-icon"><i class="fas fa-building"></i></div><div><div class="kpi-value" data-target="<?= $stats['companies'] ?>"><?= $stats['companies'] ?></div><div class="kpi-label">Entreprises</div></div></div>
      <div class="kpi-card kpi-blue"><div class="kpi-icon"><i class="fas fa-briefcase"></i></div><div><div class="kpi-value" data-target="<?= $stats['internships'] ?>"><?= $stats['internships'] ?></div><div class="kpi-label">Stages actifs</div></div></div>
      <div class="kpi-card kpi-violet"><div class="kpi-icon"><i class="fas fa-paper-plane"></i></div><div><div class="kpi-value" data-target="<?= $stats['applications'] ?>"><?= $stats['applications'] ?></div><div class="kpi-label">Candidatures</div></div></div>
      <div class="kpi-card kpi-green"><div class="kpi-icon"><i class="fas fa-check-circle"></i></div><div><div class="kpi-value" data-target="<?= $stats['accepted'] ?>"><?= $stats['accepted'] ?></div><div class="kpi-label">Acceptées</div></div></div>
    </div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">
      <div class="sl-card">
        <div class="sl-card-header">
          <span class="sl-card-title">Derniers utilisateurs</span>
          <a href="<?= APP_URL ?>/admin/users.php" class="sl-card-link">Voir tout</a>
        </div>
        <?php foreach($recentUsers as $u): $role_color=['student'=>'#4B0082','company'=>'#1D4ED8','admin'=>'#047857']; ?>
        <div style="display:flex;align-items:center;gap:12px;padding:11px 18px;border-bottom:1px solid var(--border-color)">
          <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#4B0082,#6B3FA0);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0"><?= e(strtoupper(substr($u['dname'],0,1))) ?></div>
          <div style="flex:1"><div style="font-weight:600;font-size:.85rem"><?= e($u['dname']) ?></div><div style="font-size:.72rem;color:var(--text-light)"><?= e($u['email']) ?></div></div>
          <span class="badge" style="background:rgba(75,0,130,.1);color:var(--violet-700);border:1px solid var(--violet-200)"><?= e($u['role']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      
      <div class="sl-card">
        <div class="sl-card-header"><span class="sl-card-title">Dernières offres</span></div>
        <?php foreach($recentInterns as $i): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-bottom:1px solid var(--border-color)">
          <div><div style="font-weight:600;font-size:.875rem"><?= e($i['title']) ?></div><div style="font-size:.75rem;color:var(--text-light)"><?= e($i['cn']) ?> · <?= e($i['city']) ?></div></div>
          <span class="badge <?= $i['is_active']?'badge-accepted':'badge-rejected' ?>"><?= $i['is_active']?'Active':'Inactive' ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    
  </div>
</div>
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