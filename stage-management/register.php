<?php
/**
 * StageLink v3 - Page d'inscription
 * * CORRECTION PATHS :
 * - Remplacement des slashes initiaux par des chemins relatifs
 */
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) { 
    header('Location: index.php'); // CORRECTION : relative path
    exit; 
}

$error = '';
$role  = $_POST['role'] ?? 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email'        => trim($_POST['email']        ?? ''),
        'password'     => $_POST['password']          ?? '',
        'role'         => in_array($role, ['student','company']) ? $role : 'student',
        'first_name'   => clean($_POST['first_name']  ?? ''),
        'last_name'    => clean($_POST['last_name']   ?? ''),
        'company_name' => clean($_POST['company_name']?? ''),
        'city'         => clean($_POST['city']        ?? ''),
        'university'   => clean($_POST['university']  ?? ''),
        'field'        => clean($_POST['field']       ?? ''),
        'sector'       => clean($_POST['sector']      ?? ''),
    ];
    $result = registerUser($data);
    if ($result['success']) {
        setFlash('success', 'Compte créé avec succès ! Connectez-vous maintenant.');
        header('Location: login.php'); // CORRECTION : relative path
        exit;
    }
    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription — StageLink</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234B0082'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='central' text-anchor='middle' fill='white' font-size='18' font-weight='bold'%3ES%3C/text%3E%3C/svg%3E">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-overlay"></div>
  <div class="auth-content">
    <div class="auth-welcome">
      <div class="auth-welcome-logo">
        <div class="auth-welcome-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="auth-welcome-title">StageLink</div>
      </div>
      <div class="auth-welcome-subtitle">Rejoignez la plateforme des stages au Maroc</div>
    </div>

    <div class="auth-card" style="max-width:520px">
      <h1 class="auth-card-title">Créer un compte</h1>
      <p class="auth-card-subtitle">Remplissez le formulaire ci-dessous.</p>

      <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show mb-3">
        <i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>

      <form method="POST" action="register.php" novalidate>
        <div class="role-tabs mb-3">
          <button type="button" class="role-tab <?= $role==='student'?'active':'' ?>" onclick="setRole('student',this)">
            <i class="fas fa-user-graduate me-1"></i>Étudiant
          </button>
          <button type="button" class="role-tab <?= $role==='company'?'active':'' ?>" onclick="setRole('company',this)">
            <i class="fas fa-building me-1"></i>Entreprise
          </button>
        </div>
        <input type="hidden" name="role" id="roleInput" value="<?= e($role) ?>">

        <div id="studentFields" style="<?= $role==='company'?'display:none':'' ?>">
          <div class="auth-grid-2">
            <div class="auth-form-group">
              <label class="auth-label">Prénom</label>
              <div class="auth-input-wrap">
                <i class="fas fa-user input-icon-left"></i>
                <input type="text" name="first_name" class="auth-input has-left-icon" placeholder="Amira" value="<?= e($_POST['first_name']??'') ?>">
              </div>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Nom</label>
              <div class="auth-input-wrap">
                <i class="fas fa-user input-icon-left"></i>
                <input type="text" name="last_name" class="auth-input has-left-icon" placeholder="Benyahia" value="<?= e($_POST['last_name']??'') ?>">
              </div>
            </div>
          </div>
          <div class="auth-grid-2">
            <div class="auth-form-group">
              <label class="auth-label">Université</label>
              <div class="auth-input-wrap">
                <i class="fas fa-university input-icon-left"></i>
                <input type="text" name="university" class="auth-input has-left-icon" placeholder="ENSIAS" value="<?= e($_POST['university']??'') ?>">
              </div>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Filière</label>
              <div class="auth-input-wrap">
                <i class="fas fa-book input-icon-left"></i>
                <input type="text" name="field" class="auth-input has-left-icon" placeholder="Génie Logiciel" value="<?= e($_POST['field']??'') ?>">
              </div>
            </div>
          </div>
        </div>

        <div id="companyFields" style="<?= $role==='student'?'display:none':'' ?>">
          <div class="auth-form-group">
            <label class="auth-label">Nom de l'entreprise</label>
            <div class="auth-input-wrap">
              <i class="fas fa-building input-icon-left"></i>
              <input type="text" name="company_name" class="auth-input has-left-icon" placeholder="Ma Société SARL" value="<?= e($_POST['company_name']??'') ?>">
            </div>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Secteur d'activité</label>
            <div class="auth-input-wrap">
              <i class="fas fa-industry input-icon-left"></i>
              <input type="text" name="sector" class="auth-input has-left-icon" placeholder="Technologie / IT" value="<?= e($_POST['sector']??'') ?>">
            </div>
          </div>
        </div>

        <div class="auth-form-group">
          <label class="auth-label">Ville</label>
          <div class="auth-input-wrap">
            <i class="fas fa-map-marker-alt input-icon-left"></i>
            <input type="text" name="city" class="auth-input has-left-icon" placeholder="Casablanca" value="<?= e($_POST['city']??'') ?>">
          </div>
        </div>
        <div class="auth-form-group">
          <label class="auth-label">Email <span style="color:#EF4444">*</span></label>
          <div class="auth-input-wrap">
            <i class="fas fa-envelope input-icon-left"></i>
            <input type="email" name="email" class="auth-input has-left-icon" placeholder="votre@email.ma" value="<?= e($_POST['email']??'') ?>" required>
          </div>
        </div>
        <div class="auth-form-group">
          <label class="auth-label">Mot de passe <span style="color:#EF4444">*</span></label>
          <div class="auth-input-wrap">
            <i class="fas fa-lock input-icon-left"></i>
            <input type="password" name="password" id="regPw" class="auth-input has-left-icon has-right-icon" placeholder="Minimum 6 caractères" required>
            <i class="fas fa-eye input-icon-right" id="toggleRegPw"></i>
          </div>
        </div>

        <button type="submit" class="btn-auth-submit">
          <i class="fas fa-user-plus"></i>
          Créer mon compte
        </button>
      </form>
      <p class="auth-switch-link">Déjà inscrit ? <a href="login.php">Se connecter</a></p> </div>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
function setRole(role, btn) {
  document.getElementById('roleInput').value = role;
  document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('studentFields').style.display = role === 'student' ? '' : 'none';
  document.getElementById('companyFields').style.display = role === 'company' ? '' : 'none';
}
document.getElementById('toggleRegPw').addEventListener('click', function() {
  var inp = document.getElementById('regPw');
  inp.type = inp.type === 'password' ? 'text' : 'password';
  this.classList.toggle('fa-eye');
  this.classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>