<?php
/**
 * StageLink v3 - Notifications (Centre de notifications Étudiant)
 * * CORRECTION PATHS :
 * - Remplacement de la redirection absolue par un chemin relatif pour éviter l'erreur 404
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole('student');
$pageTitle = 'Notifications';
$db = getDB(); $uid = $_SESSION['user_id'];

// CORRECTION PATH REDIRECTION : Rendu relatif (bla /student/)
if(isset($_GET['mark_all'])){ 
    $db->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]); 
    header('Location: notifications.php'); 
    exit; 
}

$s = $db->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$s->execute([$uid]); $notifs = $s->fetchAll();
$unread = count(array_filter($notifs, fn($n) => !$n['is_read']));
$unreadCount = $unread;
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="page-header d-flex justify-content-between align-items-center">
      <div><h1 class="page-title">Notifications</h1><p class="page-subtitle"><?= $unread ?> non lue(s)</p></div>
      <a href="?mark_all=1" class="btn-violet-outline" style="font-size:.85rem"><i class="fas fa-check-double me-1"></i>Tout marquer lu</a>
    </div>
    <div class="sl-card">
      <?php if(empty($notifs)): ?><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-bell-slash"></i></div><div class="empty-state-title">Aucune notification</div></div>
      <?php else:
        $ic2 = ['success'=>'check-circle','info'=>'info-circle','warning'=>'exclamation-triangle','danger'=>'times-circle'];
        foreach($notifs as $n): $ic=($ic2[$n['type']]??'bell'); ?>
      <div class="notif-panel-item" style="padding:16px 22px;background:<?=!$n['is_read']?'#FAFBFF':'transparent'?>">
        <div class="np-icon ni-<?= e($n['type']) ?>" style="width:42px;height:42px;border-radius:12px"><i class="fas fa-<?= $ic ?>"></i></div>
        <div style="flex:1"><div class="np-title" style="font-size:.9rem"><?= e($n['title']) ?></div><div class="np-sub"><?= e($n['message']??'') ?></div><div class="np-time"><?= timeAgo($n['created_at']) ?></div></div>
        <?php if(!$n['is_read']): ?><div style="width:8px;height:8px;background:var(--violet-500);border-radius:50%;margin-top:4px;flex-shrink:0"></div><?php endif; ?>
      </div>
      <?php endforeach; endif; ?>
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
