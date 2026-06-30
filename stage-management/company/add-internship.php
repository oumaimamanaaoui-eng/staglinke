<?php
/**
 * StageLink v3 - Publier un stage (Espace Entreprise)
 * - CORRECTION BUGS & PATHS : Redirections et liens sécurisés en chemins relatifs directs.
 */
require_once __DIR__ . '/../config/database.php'; // Inclus automatiquement config/app.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole('company');

$pageTitle = 'Publier un stage'; 
$db = getDB(); 
$cid = (int)($_SESSION['profile_id'] ?? 0); 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = []; 
    foreach (['title', 'description', 'requirements', 'city', 'duration', 'type', 'skills', 'salary', 'deadline'] as $f) {
        $d[$f] = trim($_POST[$f] ?? '');
    }
    
    if (!$d['title'] || !$d['city'] || !$d['duration']) { 
        $error = 'Titre, ville et durée sont obligatoires.'; 
    } else {
        try {
            $db->prepare("INSERT INTO internships (company_id, title, description, requirements, city, duration, type, skills, salary, deadline) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
               ->execute([$cid, $d['title'], $d['description'], $d['requirements'], $d['city'], $d['duration'], $d['type'] ?: 'stage', $d['skills'], $d['salary'], $d['deadline'] ?: null]);
            
            setFlash('success', 'Offre publiée avec succès !'); 
            // CORRECTION REDIRECTION : Chemin relatif direct puisque nous sommes déjà dans le dossier /company/
            header('Location: internships.php'); 
            exit;
        } catch (Exception $e) { 
            $error = $e->getMessage(); 
        }
    }
}

$unreadCount = getUnreadCount($_SESSION['user_id']);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="page-header">
      <h1 class="page-title">Publier un stage</h1>
    </div>
    
    <?php if ($error): ?>
      <div class="alert alert-danger mb-3">
        <i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" style="max-width:780px">
      <div class="sl-card p-4 mb-3">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-briefcase me-2" style="color:var(--violet-500)"></i>Informations générales
        </h3>
        <div class="row g-3">
          <div class="col-12">
            <label class="sl-label">Titre du poste *</label>
            <input type="text" name="title" class="form-control" placeholder="Ex: Développeur Web Full-Stack" value="<?= e($_POST['title'] ?? '') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="sl-label">Ville *</label>
            <input type="text" name="city" class="form-control" placeholder="Casablanca" value="<?= e($_POST['city'] ?? '') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="sl-label">Durée *</label>
            <input type="text" name="duration" class="form-control" placeholder="6 mois" value="<?= e($_POST['duration'] ?? '') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="sl-label">Type</label>
            <select name="type" class="form-select">
              <option value="stage" <?= ($_POST['type'] ?? '') === 'stage' ? 'selected' : '' ?>>Stage</option>
              <option value="alternance" <?= ($_POST['type'] ?? '') === 'alternance' ? 'selected' : '' ?>>Alternance</option>
              <option value="cdi" <?= ($_POST['type'] ?? '') === 'cdi' ? 'selected' : '' ?>>CDI</option>
              <option value="cdd" <?= ($_POST['type'] ?? '') === 'cdd' ? 'selected' : '' ?>>CDD</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="sl-label">Rémunération</label>
            <input type="text" name="salary" class="form-control" placeholder="2000 MAD/mois" value="<?= e($_POST['salary'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="sl-label">Date limite</label>
            <input type="date" name="deadline" class="form-control" value="<?= e($_POST['deadline'] ?? '') ?>">
          </div>
        </div>
      </div>
      
      <div class="sl-card p-4 mb-3">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border-color)">
          <i class="fas fa-align-left me-2" style="color:var(--violet-500)"></i>Description
        </h3>
        <div class="row g-3">
          <div class="col-12">
            <label class="sl-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Décrivez les missions..."><?= e($_POST['description'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="sl-label">Profil recherché</label>
            <textarea name="requirements" class="form-control" rows="3" placeholder="Niveau requis, qualités..."><?= e($_POST['requirements'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="sl-label">Compétences (séparées par virgules)</label>
            <input type="text" name="skills" class="form-control" placeholder="PHP, JavaScript, MySQL..." value="<?= e($_POST['skills'] ?? '') ?>">
          </div>
        </div>
      </div>
      
      <div class="d-flex gap-2">
        <button type="submit" class="btn-violet"><i class="fas fa-paper-plane me-2"></i>Publier l'offre</button>
        <a href="internships.php" class="btn-violet-outline">Annuler</a>
      </div>
    </form>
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