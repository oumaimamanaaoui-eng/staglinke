<?php
/**
 * StageLink v3 - Détails du stage (Étudiant)
 * * CORRECTION PATHS :
 * - Remplacement des slashes initiaux par des chemins relatifs exacts depuis /student/
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole('student');

$pageTitle='Détails du stage'; $db=getDB(); $sid=(int)($_SESSION['profile_id']??0);
$id=(int)($_GET['id']??0); 

if(!$id){ 
    header('Location: internships.php'); // CORRECTION : relative path (bla slash)
    exit; 
}

$s=$db->prepare("SELECT i.*,c.name cn,c.logo,c.sector,c.description cdesc,c.website,c.city ccity,c.is_verified,
  (SELECT COUNT(*) FROM applications a WHERE a.internship_id=i.id AND a.student_id=?) applied,
  (SELECT COUNT(*) FROM applications a2 WHERE a2.internship_id=i.id) total_apps
  FROM internships i JOIN companies c ON i.company_id=c.id WHERE i.id=?");
$s->execute([$sid,$id]); $intern=$s->fetch();

if(!$intern){ 
    header('Location: internships.php'); // CORRECTION : relative path (bla slash)
    exit; 
}

$db->prepare("UPDATE internships SET views=views+1 WHERE id=?")->execute([$id]);
$sim=$db->prepare("SELECT i.*,c.name cn FROM internships i JOIN companies c ON i.company_id=c.id WHERE i.city=? AND i.id!=? AND i.is_active=1 LIMIT 3");
$sim->execute([$intern['city'],$id]); $similar=$sim->fetchAll();
$unreadCount=getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="page-header">
      <a href="javascript:history.back()" style="font-size:.82rem;color:var(--text-light);display:inline-flex;align-items:center;gap:6px;margin-bottom:10px;text-decoration:none">
        <i class="fas fa-arrow-left"></i>Retour
      </a>
      <h1 class="page-title"><?= e($intern['title']) ?></h1>
      <p class="page-subtitle"><?= e($intern['cn']) ?> · <?= e($intern['city']) ?></p>
    </div>
    <div style="display:grid;grid-template-columns:1fr 320px;gap:22px">
      <div>
        <div class="sl-card mb-4">
          <div style="padding:28px">
            <div style="display:flex;align-items:flex-start;gap:18px;margin-bottom:22px">
              <div class="co-logo-box" style="width:64px;height:64px;border-radius:16px;font-size:1.5rem">
                <?php if($intern['logo']): ?><img src="../uploads/logos/<?= e($intern['logo']) ?>" alt="Logo"><?php else: ?><?= e(strtoupper(substr($intern['cn'],0,1))) ?><?php endif; ?>
              </div>
              <div style="flex:1">
                <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:4px"><?= e($intern['title']) ?></h2>
                <div style="color:var(--text-light)"><?= e($intern['cn']) ?><?php if($intern['is_verified']): ?> <i class="fas fa-check-circle ms-1" style="color:var(--violet-600)" title="Vérifiée"></i><?php endif; ?></div>
              </div>
              <?= getTypeBadge($intern['type']) ?>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:16px;padding:16px;background:var(--bg-light);border-radius:12px;margin-bottom:22px">
              <div style="display:flex;align-items:center;gap:8px;font-size:.85rem">
                <i class="fas fa-map-marker-alt" style="color:var(--violet-600)"></i>
                <div><div style="font-size:.7rem;color:var(--text-light);text-transform:uppercase;font-weight:600">Lieu</div><?= e($intern['city']) ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:8px;font-size:.85rem">
                <i class="fas fa-clock" style="color:var(--violet-600)"></i>
                <div><div style="font-size:.7rem;color:var(--text-light);text-transform:uppercase;font-weight:600">Durée</div><?= e($intern['duration']) ?></div>
              </div>
              <?php if($intern['salary']): ?>
              <div style="display:flex;align-items:center;gap:8px;font-size:.85rem">
                <i class="fas fa-money-bill-wave" style="color:#10B981"></i>
                <div><div style="font-size:.7rem;color:var(--text-light);text-transform:uppercase;font-weight:600">Rémunération</div><?= e($intern['salary']) ?></div>
              </div>
              <?php endif; ?>
              <div style="display:flex;align-items:center;gap:8px;font-size:.85rem">
                <i class="fas fa-users" style="color:var(--warning)"></i>
                <div><div style="font-size:.7rem;color:var(--text-light);text-transform:uppercase;font-weight:600">Candidats</div><?= $intern['total_apps'] ?></div>
              </div>
              <?php if($intern['deadline']): ?>
              <div style="display:flex;align-items:center;gap:8px;font-size:.85rem">
                <i class="fas fa-calendar-times" style="color:#EF4444"></i>
                <div><div style="font-size:.7rem;color:var(--text-light);text-transform:uppercase;font-weight:600">Date limite</div><?= formatDate($intern['deadline']) ?></div>
              </div>
              <?php endif; ?>
            </div>
            <h3 style="font-size:1rem;font-weight:700;margin-bottom:12px">Description du stage</h3>
            <p style="font-size:.9rem;color:var(--text-medium);line-height:1.7;margin-bottom:20px"><?= nl2br(e($intern['description']??'')) ?></p>
            <?php if($intern['requirements']): ?>
            <h3 style="font-size:1rem;font-weight:700;margin-bottom:12px">Profil recherché</h3>
            <p style="font-size:.9rem;color:var(--text-medium);line-height:1.7;margin-bottom:20px"><?= nl2br(e($intern['requirements'])) ?></p>
            <?php endif; ?>
            <h3 style="font-size:1rem;font