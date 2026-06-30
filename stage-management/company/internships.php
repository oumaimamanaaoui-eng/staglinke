<?php
/**
 * StageLink v3 - Liste des offres (Espace Entreprise)
 * - CORRECTION PATHS & REDIRECTIONS : Liens relatifs sécurisés pour éviter les doublons d'URL
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Mes offres'; 
$db = getDB(); 
$cid = (int)($_SESSION['profile_id'] ?? 0);

// Action Toggle Statut (Activer/Désactiver)
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) { 
    $db->prepare("UPDATE internships SET is_active = NOT is_active WHERE id = ? AND company_id = ?")
       ->execute([(int)$_GET['toggle'], $cid]); 
    // CORRECTION REDIRECTION : Utilisation du chemin relatif direct
    header('Location: internships.php'); 
    exit; 
}

// Action Supprimer l'offre
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) { 
    $db->prepare("DELETE FROM internships WHERE id = ? AND company_id = ?")
       ->execute([(int)$_GET['delete'], $cid]); 
    // CORRECTION REDIRECTION : Utilisation du chemin relatif direct
    header('Location: internships.php'); 
    exit; 
}

$flash = getFlash();

// Récupération des offres avec le nombre de candidatures
$s = $db->prepare("SELECT i.*, COUNT(a.id) ac FROM internships i LEFT JOIN applications a ON i.id = a.internship_id WHERE i.company_id = ? GROUP BY i.id ORDER BY i.created_at DESC");
$s->execute([$cid]); 
$interns = $s->fetchAll();

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show mb-3">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <div class="page-header d-flex justify-content-between align-items-center">
      <div>
        <h1 class="page-title">Mes offres</h1>
        <p class="page-subtitle"><?= count($interns) ?> offre(s)</p>
      </div>
      <a href="add-internship.php" class="btn-violet"><i class="fas fa-plus me-2"></i>Nouvelle offre</a>
    </div>
    
    <div class="sl-card">
      <div style="overflow-x:auto">
        <table class="sl-table">
          <thead>
            <tr>
              <th>Titre</th>
              <th>Ville</th>
              <th>Type</th>
              <th>Candidatures</th>
              <th>Date limite</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($interns)): ?>
              <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">
                  Aucune offre. <a href="add-internship.php" style="color:var(--violet-600)">Créer maintenant</a>
                </td>
              </tr>
            <?php else: foreach ($interns as $i): ?>
              <tr>
                <td style="font-weight:600"><?= e($i['title']) ?></td>
                <td><?= e($i['city']) ?></td>
                <td><?= getTypeBadge($i['type']) ?></td>
                <td>
                  <a href="applications.php?internship=<?= $i['id'] ?>" style="color:var(--violet-600);font-weight:600">
                    <?= $i['ac'] ?> candidature(s)
                  </a>
                </td>
                <td style="font-size:.82rem;color:var(--text-light)"><?= $i['deadline'] ? formatDate($i['deadline']) : '—' ?></td>
                <td><span class="badge <?= $i['is_active'] ? 'badge-accepted' : 'badge-rejected' ?>"><?= $i['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="?toggle=<?= $i['id'] ?>" class="btn-light-action" style="font-size:.75rem;padding:5px 9px" title="<?= $i['is_active'] ? 'Désactiver' : 'Activer' ?>">
                      <i class="fas fa-<?= $i['is_active'] ? 'eye-slash' : 'eye' ?>"></i>
                    </a>
                    <a href="applications.php?internship=<?= $i['id'] ?>" class="btn-violet" style="font-size:.75rem;padding:5px 9px">
                      <i class="fas fa-users"></i>
                    </a>
                    <a href="?delete=<?= $i['id'] ?>" onclick="return confirm('Supprimer?')" class="btn-violet" style="font-size:.75rem;padding:5px 9px;background:linear-gradient(135deg,#DC2626,#EF4444)">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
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