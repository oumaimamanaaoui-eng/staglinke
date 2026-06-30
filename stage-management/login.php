<?php
/**
 * StageLink v3 - Page de connexion
 *
 * CORRECTION BUG PAGE BLANCHE & PATHS :
 * - session_start() via session.php AVANT tout echo/HTML
 * - header() suivi de exit obligatoire
 * - Correction des chemins absolus (supression du slash initial)
 */

// ── Chargement des dépendances en premier (AVANT tout HTML) ──
require_once __DIR__ . '/includes/session.php';   // session_start() centralisé
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// ── Si déjà connecté → rediriger sans afficher la page ──
if (isLoggedIn()) {
    header('Location: index.php'); // CORRECTION : relative path
    exit; 
}

// ── Traitement du formulaire ──
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } elseif (loginUser($email, $password)) {
        // ── Connexion réussie ──
        // Récupérer la page mémorisée ou rediriger vers index
        $redirect = $_SESSION['redirect_after_login'] ?? 'index.php'; // CORRECTION : relative path
        unset($_SESSION['redirect_after_login']);
        
        // Nettoyage au cas où la session contenait un slash absolu historique
        if (strpos($redirect, '/') === 0) {
            $redirect = ltrim($redirect, '/');
        }
        
        header('Location: ' . $redirect);
        exit; 
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}

// ── Récupérer le message flash (ex: après logout ou inscription) ──
$flash = getFlash();

// ── À partir d'ici on peut afficher du HTML ──
$pageTitle = 'Connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — StageLink</title>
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
        <div class="auth-welcome-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="auth-welcome-title">StageLink</div>
      </div>
      <div class="auth-welcome-subtitle">
        La plateforme de stages qui booste votre carrière au Maroc
      </div>
    </div>

    <div class="auth-card">
    
      <h1 class="auth-card-title">Bienvenue 👋</h1>
      <p class="auth-card-subtitle">Connectez-vous à votre espace personnel.</p>

      <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show mb-3">
        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>

      <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show mb-3">
        <i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>

      <form method="POST" action="login.php" novalidate id="loginForm">

        <div class="auth-form-group">
          <label class="auth-label" for="loginEmail">Adresse email</label>
          <div class="auth-input-wrap">
            <i class="fas fa-envelope input-icon-left"></i>
            <input type="email"
                   name="email"
                   id="loginEmail"
                   class="auth-input has-left-icon"
                   placeholder="votre@email.ma"
                   value="<?= e($_POST['email'] ?? '') ?>"
                   autocomplete="email"
                   required>
          </div>
        </div>

        <div class="auth-form-group">
          <label class="auth-label" for="loginPassword">Mot de passe</label>
          <div class="auth-input-wrap">
            <i class="fas fa-lock input-icon-left"></i>
            <input type="password"
                   name="password"
                   id="loginPassword"
                   class="auth-input has-left-icon has-right-icon"
                   placeholder="••••••••"
                   autocomplete="current-password"
                   required>
            <i class="fas fa-eye input-icon-right" id="toggleLoginPw" title="Afficher le mot de passe"></i>
          </div>
        </div>

        <div style="text-align:right;margin-bottom:16px">
          <a href="#" style="font-size:0.82rem;color:#4B0082;font-weight:600">
            Mot de passe oublié ?
          </a>
        </div>

        <button type="submit" class="btn-auth-submit" id="loginSubmitBtn">
          <i class="fas fa-sign-in-alt"></i>
          Se connecter
        </button>
      </form>

      <div class="auth-divider">ou</div>

      <div class="auth-demo-box">
        <div class="auth-demo-title">
          <i class="fas fa-key"></i> Comptes de démonstration
        </div>
        <div class="auth-demo-item">
          <span>Étudiant :</span> <strong>amira@student.ma</strong>
        </div>
        <div class="auth-demo-item">
          <span>Entreprise :</span> <strong>hr@orange.ma</strong>
        </div>
        <div class="auth-demo-item">
          <span>Admin :</span> <strong>admin@stagelink.ma</strong>
        </div>
        <div class="auth-demo-item" style="margin-top:6px;color:#6B7280">
          Mot de passe pour tous : <strong style="color:#4B0082">password</strong>
        </div>
      </div>

      <p class="auth-switch-link">
        Pas encore de compte ?
        <a href="register.php">S'inscrire gratuitement</a>
      </p>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('toggleLoginPw').addEventListener('click', function() {
  var inp  = document.getElementById('loginPassword');
  var icon = this;
  if (inp.type === 'password') {
    inp.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    inp.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
});

document.getElementById('loginForm').addEventListener('submit', function() {
  var btn = document.getElementById('loginSubmitBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion...';
  btn.disabled = true;
});
</script>
</body>
</html>