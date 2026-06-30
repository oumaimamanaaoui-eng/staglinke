<?php
/**
 * StageLink v3 - Gestion des Stages (Espace Administration)
 * Fichier: /admin/internships.php
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Vérification blli li m-connecti rahou ADMIN
requireRole('admin');

$pageTitle = 'Gestion des Stages';
$db = getDB();

// 1. Récupération dyal l-baht dynamic (Mots-clés, Ville, Statut)
$q = trim($_GET['q'] ?? '');
$city = trim($_GET['city'] ?? '');
$status = trim($_GET['status'] ?? ''); // active aw inactive

$where = ['1=1']; 
$params = [];

if ($q) {
    $where[] = '(i.title LIKE ? OR i.skills LIKE ? OR c.name LIKE ?)';
    $k = "%$q%";
    $params = array_merge($params, [$k, $k, $k]);
}
if ($city) {
    $where[] = 'i.city LIKE ?';
    $params[] = "%$city%";
}
if ($status !== '') {
    $where[] = 'i.is_active = ?';
    $params[] = ($status === 'active') ? 1 : 0;
}

// 2. [ISLAH] Hyydna c.email hit ma kanch f la table companies
$sql = "SELECT i.*, 
               c.name AS company_name, 
               c.logo AS company_logo, 
               (SELECT COUNT(*) FROM applications a WHERE a.internship_id = i.id) AS total_applications
        FROM internships i 
        JOIN companies c ON i.company_id = c.id 
        WHERE " . implode(' AND ', $where) . " 
        ORDER BY i.created_at DESC";

$s = $db->prepare($sql);
$s->execute($params);
$internships = $s->fetchAll();

// Jib gaa l-modon bach d-dir bihom l-filtre
$cities = $db->query("SELECT DISTINCT city FROM internships WHERE city IS NOT NULL ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
$unreadCount = getUnreadCount($_SESSION['user_id']);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="page-title" style="font-size:1.5rem; font-weight:700; color:var(--text-dark)">Gestion des Offres de Stage</h1>
        <p class="page-subtitle" style="color:var(--text-light)"><?= count($internships) ?> offre(s) enregistrée(s)</p>
      </div>
    </div>

    <div class="sl-card mb-4 p-3" style="background:#fff; border-radius:12px; border:1px solid var(--border-color)">
      <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="sl-label" style="font-weight:600; font-size:.85rem">Mot-clé (Stage ou Entreprise)</label>
          <div style="position:relative">
            <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-light)"></i>
            <input type="text" name="q" class="form-control" style="padding-left:36px" placeholder="Titre, entreprise, compétences..." value="<?= e($q) ?>">
          </div>
        </div>
        <div class="col-md-3">
          <label class="sl-label" style="font-weight:600; font-size:.85rem">Ville</label>
          <select name="city" class="form-select">
            <option value="">Toutes les villes</option>
            <?php foreach($cities as $c): ?>
              <option value="<?= e($c) ?>" <?= $city===$c?'selected':'' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="sl-label" style="font-weight:600; font-size:.85rem">Statut</label>
          <select name="status" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="active" <?= $status==='active'?'selected':'' ?>>Actif (Visible)</option>
            <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactif (Masqué)</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn-violet w-100" style="background:var(--violet-600); color:#fff; border:none; padding:8px; border-radius:6px">
            <i class="fas fa-filter me-1"></i>Filtrer
          </button>
          <?php if($q || $city || $status !== ''): ?>
            <a href="internships.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="sl-card" style="background:#fff; border-radius:12px; border:1px solid var(--border-color); overflow:hidden">
      <div style="overflow-x:auto">
        <table class="sl-table" style="width:100%; border-collapse:collapse; text-align:left">
          <thead style="background:#F9FAFB; border-bottom:1px solid var(--border-color)">
            <tr>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light)">Stage</th>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light)">Entreprise</th>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light)">Lieu & Type</th>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light)">Candidatures</th>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light)">Statut</th>
              <th style="padding:14px; font-size:.85rem; color:var(--text-light); text-align:center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($internships)): ?>
              <tr>
                <td colspan="6" style="text-align:center; padding:40px; color:var(--text-light)">
                  <i class="fas fa-briefcase d-block mb-2" style="font-size:2rem"></i>
                  Aucun stage trouvé dans la base de données.
                </td>
              </tr>
            <?php else: foreach($internships as $i): ?>
              <tr style="border-bottom:1px solid var(--border-color)">
                <td style="padding:14px">
                  <div style="font-weight:600; color:var(--text-dark)"><?= e($i['title']) ?></div>
                  <div style="font-size:.78rem; color:var(--text-light)">Posté le : <?= date('d/m/Y', strtotime($i['created_at'])) ?></div>
                </td>
                <td style="padding:14px">
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:32px; height:32px; background:#F3F4F6; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden; font-weight:700; font-size:.8rem">
                      <?php if($i['company_logo']): ?>
                        <img src="../uploads/logos/<?= e($i['company_logo']) ?>" style="width:100%; height:100%; object-fit:cover" alt="Logo">
                      <?php else: ?>
                        <?= strtoupper(substr($i['company_name'], 0, 1)) ?>
                      <?php endif; ?>
                    </div>
                    <div>
                      <div style="font-weight:500; font-size:.88rem"><?= e($i['company_name']) ?></div>
                    </div>
                  </div>
                </td>
                <td style="padding:14px">
                  <div style="font-size:.85rem"><i class="fas fa-map-marker-alt text-danger me-1"></i><?= e($i['city']) ?></div>
                  <div style="font-size:.78rem; font-weight:500; color:var(--violet-600)"><?= strtoupper($i['type']) ?></div>
                </td>
                <td style="padding:14px">
                  <span class="badge bg-light text-dark" style="padding:6px 10px; border-radius:20px; font-weight:600; border:1px solid #E5E7EB">
                    <i class="fas fa-users me-1" style="color:var(--violet-500)"></i><?= $i['total_applications'] ?> postulant(s)
                  </span>
                </td>
                <td style="padding:14px">
                  <?php if($i['is_active'] == 1): ?>
                    <span style="background:#D1FAE5; color:#065F46; padding:4px 8px; border-radius:4px; font-size:.75rem; font-weight:600">Actif</span>
                  <?php else: ?>
                    <span style="background:#FEE2E2; color:#991B1B; padding:4px 8px; border-radius:4px; font-size:.75rem; font-weight:600">Masqué</span>
                  <?php endif; ?>
                </td>
                <td style="padding:14px; text-align:center">
                  <div class="d-flex justify-content-center gap-2">
                    <a href="toggle-internship.php?id=<?= $i['id'] ?>" class="btn btn-sm <?= $i['is_active'] == 1 ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="Changer le statut">
                      <i class="fas <?= $i['is_active'] == 1 ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                    </a>
                    <a href="delete-internship.php?id=<?= $i['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Voulez-vous vraiment supprimer définitivement ce stage ainsi que toutes ses candidatures ?')" title="Supprimer">
                      <i class="fas fa-trash-alt"></i>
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