<?php
/**
 * StageLink v3 - Statistiques & Analyses (Espace Administration)
 * * CORRECTION PATHS & INITIALISATION :
 * - Rectification de l'inclusion relative pour l'initialisation stable de database.php.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('admin');

$pageTitle = 'Statistiques'; 
$db = getDB();

// Récupération des données statistiques globales
$byStatus = $db->query("SELECT status, COUNT(*) c FROM applications GROUP BY status")->fetchAll();
$byRole   = $db->query("SELECT role, COUNT(*) c FROM users GROUP BY role")->fetchAll();
$topCos   = $db->query("SELECT c.name, COUNT(DISTINCT i.id) ic, COUNT(a.id) ac FROM companies c LEFT JOIN internships i ON c.id=i.company_id LEFT JOIN applications a ON i.id=a.internship_id GROUP BY c.id ORDER BY ac DESC LIMIT 5")->fetchAll();
$monthly  = $db->query("SELECT DATE_FORMAT(applied_at,'%Y-%m') m, COUNT(*) c FROM applications GROUP BY m ORDER BY m DESC LIMIT 6")->fetchAll();

$statusLabels = ['pending' => 'En attente', 'accepted' => 'Acceptées', 'rejected' => 'Refusées', 'interview' => 'Entretiens'];
$statusColors = ['pending' => '#F59E0B', 'accepted' => '#10B981', 'rejected' => '#EF4444', 'interview' => '#4B0082'];

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Statistiques</h1>
      <p class="page-subtitle">Analyse de la plateforme</p>
    </div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">
      <div class="sl-card p-4">
        <h3 style="font-size:.95rem;font-weight:700;margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-chart-pie me-2" style="color:var(--violet-500)"></i>Candidatures par statut
        </h3>
        <?php $totalApps = array_sum(array_column($byStatus, 'c')); foreach ($byStatus as $r): $pct = $totalApps > 0 ? round($r['c'] / $totalApps * 100) : 0; ?>
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <span style="font-size:.85rem;font-weight:600"><?= e($statusLabels[$r['status']] ?? $r['status']) ?></span>
            <span style="font-size:.82rem;color:var(--text-light)"><?= $r['c'] ?> (<?= $pct ?>%)</span>
          </div>
          <div style="height:8px;background:var(--bg-light);border-radius:10px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= $statusColors[$r['status']] ?? '#4B0082' ?>;border-radius:10px;transition:width .8s ease"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      
      <div class="sl-card p-4">
        <h3 style="font-size:.95rem;font-weight:700;margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-users me-2" style="color:var(--violet-500)"></i>Utilisateurs par rôle
        </h3>
        <?php $totalU = array_sum(array_column($byRole, 'c')); $rColors = ['student' => '#4B0082', 'company' => '#1D4ED8', 'admin' => '#047857']; foreach ($byRole as $r): $pct = $totalU > 0 ? round($r['c'] / $totalU * 100) : 0; ?>
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <span style="font-size:.85rem;font-weight:600;text-transform:capitalize"><?= e($r['role']) ?></span>
            <span style="font-size:.82rem;color:var(--text-light)"><?= $r['c'] ?> (<?= $pct ?>%)</span>
          </div>
          <div style="height:8px;background:var(--bg-light);border-radius:10px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= $rColors[$r['role']] ?? '#4B0082' ?>;border-radius:10px"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      
      <div class="sl-card">
        <div class="sl-card-header">
          <span class="sl-card-title"><i class="fas fa-trophy me-2" style="color:var(--violet-500)"></i>Top 5 entreprises</span>
        </div>
        <div style="overflow-x:auto">
          <table class="sl-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Entreprise</th>
                <th>Offres</th>
                <th>Candidatures</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($topCos as $k => $co): ?>
              <tr>
                <td><span style="font-weight:700;color:var(--violet-600)"><?= $k + 1 ?></span></td>
                <td style="font-weight:600"><?= e($co['name']) ?></td>
                <td><?= $co['ic'] ?></td>
                <td><strong style="color:var(--violet-700)"><?= $co['ac'] ?></strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="sl-card p-4">
        <h3 style="font-size:.95rem;font-weight:700;margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-calendar me-2" style="color:var(--violet-500)"></i>Tendance mensuelle
        </h3>
        <?php if ($monthly): $maxM = max(array_column($monthly, 'c')); foreach (array_reverse($monthly) as $r): $pct = $maxM > 0 ? round($r['c'] / $maxM * 100) : 0; ?>
        <div style="margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;margin-bottom:5px">
            <span style="font-size:.82rem;font-weight:600"><?= e($r['m']) ?></span>
            <span style="font-size:.78rem;color:var(--text-light)"><?= $r['c'] ?> candidatures</span>
          </div>
          <div style="height:8px;background:var(--bg-light);border-radius:10px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,#4B0082,#6B3FA0);border-radius:10px"></div>
          </div>
        </div>
        <?php endforeach; else: ?>
          <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-chart-bar"></i></div>
            <div class="empty-state-title">Pas encore de données</div>
          </div>
        <?php endif; ?>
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