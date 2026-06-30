<?php 
/** * StageLink v3 - Topbar / Navbar
 * * CORRECTION PATHS :
 * - Utilisation d'un chemin dynamique ($basePath) pour les liens et les images
 * - Permet un fonctionnement parfait sous XAMPP dans le sous-dossier stage-management/
 */
$isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
$basePath = $isSubfolder ? '../' : '';
?>
<header class="topbar">
  <div class="topbar-left">
    <button class="topbar-toggle" id="topbarToggle" title="Menu">
      <i class="fas fa-bars"></i>
    </button>
    <div class="topbar-search-wrap">
      <i class="fas fa-search topbar-search-icon"></i>
      <input type="text" class="topbar-search-input" id="topbarSearchInput"
             placeholder="Rechercher un stage, une entreprise...">
    </div>
  </div>

  <div class="topbar-right">
    <div class="notif-dropdown-wrap">
      <button class="topbar-icon-btn" id="notifToggleBtn" title="Notifications">
        <i class="fas fa-bell"></i>
        <?php if ($unreadCount > 0): ?>
          <span class="notif-badge" id="topbarNotifBadge"><?= $unreadCount ?></span>
        <?php endif; ?>
      </button>
      <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-dd-head">
          <span><i class="fas fa-bell me-2" style="color:var(--violet-600)"></i>Notifications</span>
          <a href="<?= $basePath ?><?= e($_currentRole) ?>/notifications.php" class="panel-link">Voir tout</a>
        </div>
        <div id="notifDropdownList">
          <div style="padding:16px;text-align:center;color:var(--text-light);font-size:.85rem">
            <i class="fas fa-spinner fa-spin me-2"></i>Chargement...
          </div>
        </div>
      </div>
    </div>

    <div class="dropdown">
      <button class="user-menu-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="user-avatar">
          <?php if (!empty($_SESSION['avatar'])): ?>
            <img src="<?= $basePath ?>uploads/logos/<?= e($_SESSION['avatar']) ?>"
                 alt="Avatar de <?= e(getDisplayName()) ?>">
          <?php else: ?>
            <span><?= strtoupper(substr(getDisplayName(), 0, 1)) ?></span>
          <?php endif; ?>
        </div>
        <div class="user-info d-none d-md-block">
          <span class="user-display-name"><?= e(getDisplayName()) ?></span>
          <span class="user-display-role"><?= ucfirst($_currentRole ?? '') ?></span>
        </div>
        <i class="fas fa-chevron-down ms-1 d-none d-md-block" style="font-size:.65rem;color:var(--text-light)"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
        <li><a class="dropdown-item" href="<?= $basePath ?><?= e($_currentRole) ?>/profile.php">
          <i class="fas fa-user me-2" style="color:var(--violet-600)"></i>Mon profil</a></li>
        <li><a class="dropdown-item" href="<?= $basePath ?><?= e($_currentRole) ?>/settings.php">
          <i class="fas fa-cog me-2" style="color:var(--violet-600)"></i>Paramètres</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="<?= $basePath ?>logout.php">
          <i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
      </ul>
    </div>
  </div>
</header>