<?php
/**
 * StageLink v3 - Sidebar de navigation
 * Appelé depuis les pages protégées APRÈS requireRole()
 * * CORRECTION PATHS :
 * - Suppression des slashes absolus au début des liens pour supporter l'hébergement en sous-dossier (ex: /stage-management/)
 * - Utilisation de $basePath pour rendre la navigation relative et robuste.
 */
$_role = getCurrentRole();
$_page = basename($_SERVER['PHP_SELF'], '.php');

// Calcul du chemin de base relatif
$isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
$basePath = $isSubfolder ? '../' : '';
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo-area">
    <div class="sidebar-brand">
      <div class="sidebar-brand-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <div>
        <span class="sidebar-brand-name">StageLink</span>
        <span class="sidebar-brand-tagline">Gestion des Stages</span>
      </div>
    </div>
    <button class="sidebar-close-btn" id="sidebarClose" title="Fermer">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-nav-section">Navigation</div>

    <?php if ($_role === 'student'): ?>
      <a href="<?= $basePath ?>student/dashboard.php"       class="nav-link-item <?= $_page === 'dashboard'       ? 'active' : '' ?>">
        <i class="fas fa-home nav-link-icon"></i><span>Tableau de bord</span></a>
      <a href="<?= $basePath ?>student/internships.php"     class="nav-link-item <?= $_page === 'internships'     ? 'active' : '' ?>">
        <i class="fas fa-briefcase nav-link-icon"></i><span>Stages disponibles</span></a>
      <a href="<?= $basePath ?>student/my-applications.php" class="nav-link-item <?= $_page === 'my-applications' ? 'active' : '' ?>">
        <i class="fas fa-file-alt nav-link-icon"></i><span>Mes candidatures</span></a>
      <a href="<?= $basePath ?>student/notifications.php"   class="nav-link-item <?= $_page === 'notifications'   ? 'active' : '' ?>">
        <i class="fas fa-bell nav-link-icon"></i><span>Notifications</span>
        <?php if ($unreadCount > 0): ?><span class="nav-link-badge" id="navNotifBadge"><?= $unreadCount ?></span><?php endif; ?>
      </a>
      <a href="<?= $basePath ?>student/profile.php"         class="nav-link-item <?= $_page === 'profile'         ? 'active' : '' ?>">
        <i class="fas fa-user nav-link-icon"></i><span>Mon profil</span></a>
      <a href="<?= $basePath ?>student/settings.php"        class="nav-link-item <?= $_page === 'settings'        ? 'active' : '' ?>">
        <i class="fas fa-cog nav-link-icon"></i><span>Paramètres</span></a>

    <?php elseif ($_role === 'company'): ?>
      <a href="<?= $basePath ?>company/dashboard.php"      class="nav-link-item <?= $_page === 'dashboard'      ? 'active' : '' ?>">
        <i class="fas fa-home nav-link-icon"></i><span>Tableau de bord</span></a>
      <a href="<?= $basePath ?>company/add-internship.php" class="nav-link-item <?= $_page === 'add-internship' ? 'active' : '' ?>">
        <i class="fas fa-plus-circle nav-link-icon"></i><span>Publier un stage</span></a>
      <a href="<?= $basePath ?>company/internships.php"    class="nav-link-item <?= $_page === 'internships'    ? 'active' : '' ?>">
        <i class="fas fa-list nav-link-icon"></i><span>Mes offres</span></a>
      <a href="<?= $basePath ?>company/applications.php"   class="nav-link-item <?= $_page === 'applications'   ? 'active' : '' ?>">
        <i class="fas fa-users nav-link-icon"></i><span>Candidatures</span></a>
      <a href="<?= $basePath ?>company/profile.php"        class="nav-link-item <?= $_page === 'profile'        ? 'active' : '' ?>">
        <i class="fas fa-building nav-link-icon"></i><span>Profil entreprise</span></a>
      <a href="<?= $basePath ?>company/settings.php"       class="nav-link-item <?= $_page === 'settings'       ? 'active' : '' ?>">
        <i class="fas fa-cog nav-link-icon"></i><span>Paramètres</span></a>

    <?php elseif ($_role === 'admin'): ?>
      <a href="<?= $basePath ?>admin/dashboard.php"  class="nav-link-item <?= $_page === 'dashboard'  ? 'active' : '' ?>">
        <i class="fas fa-tachometer-alt nav-link-icon"></i><span>Tableau de bord</span></a>
      <a href="<?= $basePath ?>admin/users.php"      class="nav-link-item <?= $_page === 'users'       ? 'active' : '' ?>">
        <i class="fas fa-users nav-link-icon"></i><span>Utilisateurs</span></a>
      <a href="<?= $basePath ?>admin/statistics.php" class="nav-link-item <?= $_page === 'statistics' ? 'active' : '' ?>">
        <i class="fas fa-chart-bar nav-link-icon"></i><span>Statistiques</span></a>
      <a href="<?= $basePath ?>admin/internships.php" class="nav-link-item <?= $_page === 'internships' ? 'active' : '' ?>">
        <i class="fas fa-list nav-link-icon"></i><span>Offres</span></a>
      <a href="<?= $basePath ?>admin/settings.php"   class="nav-link-item <?= $_page === 'settings'   ? 'active' : '' ?>">
        <i class="fas fa-cog nav-link-icon"></i><span>Paramètres</span></a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer-area">
    <div class="sidebar-help-card">
      <i class="fas fa-headset fa-2x mb-2" style="color:rgba(255,255,255,0.5)"></i>
      <p class="sidebar-help-title">Besoin d'aide ?</p>
      <p class="sidebar-help-sub">Consultez notre guide ou contactez le support.</p>
      <a href="#" class="sidebar-help-btn">Centre d'aide</a>
    </div>
  </div>
</aside>
