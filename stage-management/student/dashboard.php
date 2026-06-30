<?php
/**
 * StageLink v3 - Tableau de bord Étudiant
 * * CORRECTION PATHS :
 * - Remplacement des slashes initiaux par des chemins relatifs exacts depuis /student/
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole('student'); // vérifie session ET rôle, redirige sinon

$pageTitle = 'Tableau de bord';
$db        = getDB();
$sid       = (int)($_SESSION['profile_id'] ?? 0);

// Stats
$sStmt = $db->prepare("SELECT COUNT(*) total, SUM(status='accepted') acc, SUM(status='pending') pend, SUM(status='interview') inter FROM applications WHERE student_id=?");
$sStmt->execute([$sid]); $stats = $sStmt->fetch();

// Stages recommandés
$riStmt = $db->prepare("SELECT i.*, c.name company_name, c.logo,
  (SELECT COUNT(*) FROM applications a WHERE a.internship_id=i.id AND a.student_id=?) applied
  FROM internships i JOIN companies c ON i.company_id=c.id
  WHERE i.is_active=1 ORDER BY i.created_at DESC LIMIT 6");
$riStmt->execute([$sid]); $reco = $riStmt->fetchAll();

// Mes candidatures récentes
$raStmt = $db->prepare("SELECT a.*, i.title it, c.name cn FROM applications a
  JOIN internships i ON a.internship_id=i.id
  JOIN companies c ON i.company_id=c.id
  WHERE a.student_id=? ORDER BY a.applied_at DESC LIMIT 5");
$raStmt->execute([$sid]); $myApps = $raStmt->fetchAll();

// Notifications récentes
$rnStmt = $db->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 4");
$rnStmt->execute([$_SESSION['user_id']]); $notifs = $rnStmt->fetchAll();

// Entreprises populaires
$popCos = $db->query("SELECT c.*, COUNT(i.id) ic FROM companies c
  LEFT JOIN internships i ON c.id=i.company_id AND i.is_active=1
  WHERE c.is_verified=1 GROUP BY c.id ORDER BY ic DESC LIMIT 4")->fetchAll();

$flash = getFlash();
$unreadCount = getUnreadCount($_SESSION['user_id']);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>

  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type']==='success'?'success':'danger' ?> alert-dismissible fade show mb-3">
      <?= e($flash['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="kpi-grid">
      <div class="kpi-card kpi-violet">
        <div class="kpi-icon"><i class="fas fa-paper-plane"></i></div>
        <div><div class="kpi-value" data-target="<?=(int)$stats['total']?>"><?=(int)$stats['total']?></div><div class="kpi-label">Candidatures</div></div>
      </div>
      <div class="kpi-card kpi-green">
        <div class="kpi-icon"><i class="fas fa-check-circle"></i></div>
        <div><div class="kpi-value" data-target="<?=(int)$stats['acc']?>"><?=(int)$stats['acc']?></div><div class="kpi-label">Acceptées</div></div>
      </div>
      <div class="kpi-card kpi-orange">
        <div class="kpi-icon"><i class="fas fa-clock"></i></div>
        <div><div class="kpi-value" data-target="<?=(int)$stats['pend']?>"><?=(int)$stats['pend']?></div><div class="kpi-label">En attente</div></div>
      </div>
      <div class="kpi-card kpi-blue">
        <div class="kpi-icon"><i class="fas fa-comments"></i></div>
        <div><div class="kpi-value" data-target="<?=(int)$stats['inter']?>"><?=(int)$stats['inter']?></div><div class="kpi-label">Entretiens</div></div>
      </div>
    </div>

    <div class="dash-layout">
      <div>
        <div class="hero-banner mb-4">
          <div class="hero-content">
            <h1 class="hero-title">Trouvez le stage qui<br><span>booste votre carrière</span></h1>
            <p class="hero-subtitle">Des centaines d'opportunités vous attendent.</p>
            <div class="hero-search">
              <input type="text" id="searchKeyword" class="hero-search-input" placeholder="Métier, compétence, entreprise...">
              <input type="text" id="searchCity"    class="hero-search-input" placeholder="Ville ou lieu">
              <button id="searchBtn" class="hero-search-btn"><i class="fas fa-search me-1"></i>Rechercher</button>
            </div>
          </div>
          <div class="hero-features">
            <div class="hero-feat"><i class="fas fa-th-large"></i><span>Multi Layout</span></div>
            <div class="hero-feat"><i class="fas fa-lightbulb"></i><span>Creative Idea</span></div>
            <div class="hero-feat"><i class="fas fa-users"></i><span>Top Entreprises</span></div>
            <div class="hero-feat"><i class="fas fa-rocket"></i><span>Reach Top</span></div>
          </div>
        </div>

        <div id="searchResults"></div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-dark)">
            <i class="fas fa-star me-2" style="color:var(--violet-500)"></i>Stages recommandés
          </h2>
          <a href="internships.php" class="sl-card-link">Voir tout <i class="fas fa-arrow-right ms-1"></i></a> </div>

        <div class="intern-grid" id="internsGrid">
          <?php if (empty($reco)): ?>
          <div class="empty-state" style="grid-column:1/-1">
            <div class="empty-state-icon"><i class="fas fa-briefcase"></i></div>
            <div class="empty-state-title">Aucun stage disponible</div>
            <div class="empty-state-text">De nouvelles offres seront ajoutées prochainement.</div>
          </div>
          <?php else: foreach ($reco as $i): ?>
          <div class="intern-card">
            <div class="intern-header">
              <div class="co-logo-box">
                <?php if ($i['logo']): ?>
                  <img src="../uploads/logos/<?= e($i['logo']) ?>" alt="Logo <?= e($i['company_name']) ?>">
                <?php else: ?>
                  <?= e(strtoupper(substr($i['company_name'], 0, 1))) ?>
                <?php endif; ?>
              </div>
              <div>
                <div class="intern-title"><?= e($i['title']) ?></div>
                <div class="intern-company"><?= e($i['company_name']) ?></div>
              </div>
            </div>
            <div class="intern-meta">
              <span class="intern-meta-item"><i class="fas fa-map-marker-alt"></i><?= e($i['city']) ?></span>
              <span class="intern-meta-item"><i class="fas fa-clock"></i><?= e($i['duration']) ?></span>
              <?= getTypeBadge($i['type']) ?>
            </div>
            <div class="intern-skills"><?= getSkillTags($i['skills'] ?? '') ?></div>
            <div class="intern-footer">
              <?= $i['salary'] ? '<span class="intern-salary">'.e($i['salary']).'</span>' : '<span></span>' ?>
              <div class="d-flex gap-2">
                <a href="internship-details.php?id=<?= $i['id'] ?>" class="btn-intern-details">Détails</a> <?php if ($i['applied']): ?>
                  <button class="btn-intern-apply" disabled style="background:#10B981">
                    <i class="fas fa-check me-1"></i>Postulé
                  </button>
                <?php else: ?>
                  <button class="btn-intern-apply" onclick="applyToInternship(<?= $i['id'] ?>, this)">
                    Postuler
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>

        <div class="sl-card mt-4">
          <div class="sl-card-header">
            <span class="sl-card-title"><i class="fas fa-file-alt me-2" style="color:var(--violet-500)"></i>Mes candidatures</span>
            <a href="my-applications.php" class="sl-card-link">Voir tout</a> </div>
          <div style="overflow-x:auto">
            <table class="sl-table">
              <thead>
                <tr><th>Stage</th><th>Entreprise</th><th>Date</th><th>Statut</th></tr>
              </thead>
              <tbody>
                <?php if (empty($myApps)): ?>
                <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text-light)">
                  Aucune candidature pour le moment
                </td></tr>
                <?php else: foreach ($myApps as $a): ?>
                <tr>
                  <td style="font-weight:600"><?= e($a['it']) ?></td>
                  <td><?= e($a['cn']) ?></td>
                  <td style="color:var(--text-light);font-size:.82rem"><?= date('d/m/Y', strtotime($a['applied_at'])) ?></td>
                  <td><?= getStatusBadge($a['status']) ?></td>
                </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="right-panel">
        <div class="panel-card">
          <div class="panel-head">
            <span class="panel-title"><i class="fas fa-bell me-2" style="color:var(--violet-500)"></i>Notifications</span>
            <a href="notifications.php" class="panel-link">Tout voir</a> </div>
          <?php if (empty($notifs)): ?>
          <div style="padding:20px;text-align:center;color:var(--text-light);font-size:.85rem">Aucune notification</div>
          <?php else:
            $niIcons = ['success'=>'check-circle','info'=>'info-circle','warning'=>'exclamation-triangle','danger'=>'times-circle'];
            foreach ($notifs as $n): $ic = $niIcons[$n['type']] ?? 'bell'; ?>
          <div class="notif-panel-item">
            <div class="np-icon ni-<?= e($n['type']) ?>"><i class="fas fa-<?= $ic ?>"></i></div>
            <div>
              <div class="np-title"><?= e($n['title']) ?></div>
              <div class="np-sub"><?= e(mb_strimwidth($n['message'] ?? '', 0, 55, '...')) ?></div>
              <div class="np-time"><?= timeAgo($n['created_at']) ?></div>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>

        <div class="panel-card">
          <div class="panel-head">
            <span class="panel-title"><i class="fas fa-building me-2" style="color:var(--violet-500)"></i>Entreprises</span>
          </div>
          <?php foreach ($popCos as $co): ?>
          <div class="co-panel-item">
            <div class="co-mini-logo">
              <?php if ($co['logo']): ?>
                <img src="../uploads/logos/<?= e($co['logo']) ?>" alt="Logo <?= e($co['name']) ?>">
              <?php else: ?>
                <?= e(strtoupper(substr($co['name'], 0, 1))) ?>
              <?php endif; ?>
            </div>
            <div>
              <div class="co-panel-name"><?= e($co['name']) ?></div>
              <div class="co-panel-sector"><?= e($co['sector'] ?? '') ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div style="margin-top:28px;padding-top:18px;border-top:1px solid var(--border-color);text-align:center;font-size:.78rem;color:var(--text-light)">
      © <?= date('Y') ?> StageLink — Tous droits réservés &nbsp;·&nbsp;
      <a href="#" style="color:var(--text-light)">À propos</a> &nbsp;·&nbsp;
      <a href="#" style="color:var(--text-light)">Contact</a>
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
<script>
// Baht dyal l-wst (Melli t-cliqui 3la bouton Rechercher)
document.getElementById('searchBtn').addEventListener('click', function() {
    let keyword = document.getElementById('searchKeyword').value;
    let city = document.getElementById('searchCity').value;

    // Kansifto l-mou3tayate l-page internships.php
    window.location.href = 'internships.php?keyword=' + encodeURIComponent(keyword) + '&city=' + encodeURIComponent(city);
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>