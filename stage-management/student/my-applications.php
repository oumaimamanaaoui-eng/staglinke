<?php
/**
 * StageLink v3 - Mes candidatures (Suivi Étudiant)
 * * CORRECTION PATHS :
 * - Remplacement des slashes initiaux par des chemins relatifs exacts depuis /student/
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole('student');
$pageTitle = 'Mes candidatures';
$db = getDB(); $sid = (int)($_SESSION['profile_id'] ?? 0);
$s = $db->prepare("SELECT a.*,i.title it,i.city,i.type,c.name cn FROM applications a JOIN internships i ON a.internship_id=i.id JOIN companies c ON i.company_id=c.id WHERE a.student_id=? ORDER BY a.applied_at DESC");
$s->execute([$sid]); $apps = $s->fetchAll();
$stats = ['total'=>count($apps),'accepted'=>0,'pending'=>0,'rejected'=>0,'interview'=>0];
foreach($apps as $a) if(isset($stats[$a['status']])) $stats[$a['status']]++;
$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="page-header"><h1 class="page-title">Mes candidatures</h1><p class="page-subtitle">Suivez l'état de toutes vos candidatures.</p></div>
    <div class="kpi-grid" style="grid-template-columns:repeat(5,1fr)">
      <div class="kpi-card kpi-violet"><div class="kpi-icon"><i class="fas fa-paper-plane"></i></div><div><div class="kpi-value"><?= $stats['total'] ?></div><div class="kpi-label">Total</div></div></div>
      <div class="kpi-card kpi-green"><div class="kpi-icon"><i class="fas fa-check"></i></div><div><div class="kpi-value"><?= $stats['accepted'] ?></div><div class="kpi-label">Acceptées</div></div></div>
      <div class="kpi-card kpi-orange"><div class="kpi-icon"><i class="fas fa-clock"></i></div><div><div class="kpi-value"><?= $stats['pending'] ?></div><div class="kpi-label">En attente</div></div></div>
      <div class="kpi-card kpi-blue"><div class="kpi-icon"><i class="fas fa-comments"></i></div><div><div class="kpi-value"><?= $stats['interview'] ?></div><div class="kpi-label">Entretiens</div></div></div>
      <div class="kpi-card kpi-red"><div class="kpi-icon"><i class="fas fa-times"></i></div><div><div class="kpi-value"><?= $stats['rejected'] ?></div><div class="kpi-label">Refusées</div></div></div>
    </div>
    <div class="sl-card">
      <div class="sl-card-header"><span class="sl-card-title">Historique</span><a href="internships.php" class="btn-violet" style="font-size:.8rem;padding:7px 14px"><i class="fas fa-plus me-1"></i>Nouvelle</a></div>
      <div style="overflow-x:auto"><table class="sl-table">
        <thead><tr><th>Stage</th><th>Entreprise</th><th>Ville</th><th>Type</th><th>Date</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
        <?php if(empty($apps)): ?><tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)"><i class="fas fa-inbox fa-2x d-block mb-2 opacity-50"></i>Aucune candidature</td></tr>
        <?php else: foreach($apps as $a): ?>
        <tr>
          <td style="font-weight:600"><?= e($a['it']) ?></td><td><?= e($a['cn']) ?></td><td><?= e($a['city']) ?></td>
          <td><?= getTypeBadge($a['type']) ?></td>
          <td style="font-size:.82rem;color:var(--text-light)"><?= date('d/m/Y',strtotime($a['applied_at'])) ?></td>
          <td><?= getStatusBadge($a['status']) ?></td>
          <td><a href="internship-details.php?id=<?= $a['internship_id'] ?>" style="font-size:.8rem;color:var(--violet-600);font-weight:600">Voir</a></td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
// Baht l-fouqani dyal la Navbar (Melli t-cliqui Enter)
document.getElementById('topbarSearchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault(); // Kangolo l-navigateur may-rechargich l-page 3shwa2iyan
        let keyword = this.value;
        if(keyword.trim() !== "") {
            window.location.href = 'internships.php?keyword=' + encodeURIComponent(keyword);
        }
    }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>