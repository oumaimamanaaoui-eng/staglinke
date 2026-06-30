/**
 * StageLink v3 - JavaScript Principal
 */
document.addEventListener('DOMContentLoaded', function () {

  // ══════════════════════════════════════
  // SIDEBAR MOBILE
  // ══════════════════════════════════════
  var sidebar    = document.getElementById('sidebar');
  var toggleBtn  = document.getElementById('topbarToggle');
  var closeBtn   = document.getElementById('sidebarClose');

  // Créer l'overlay
  var overlay = document.createElement('div');
  overlay.className = 'sidebar-overlay';
  document.body.appendChild(overlay);

  function openSidebar() {
    if (sidebar) sidebar.classList.add('open');
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
  }

  if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
  if (closeBtn)  closeBtn.addEventListener('click', closeSidebar);
  overlay.addEventListener('click', closeSidebar);

  // ══════════════════════════════════════
  // DROPDOWN NOTIFICATIONS
  // ══════════════════════════════════════
  var notifBtn      = document.getElementById('notifToggleBtn');
  var notifDropdown = document.getElementById('notifDropdown');

  if (notifBtn && notifDropdown) {
    notifBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = notifDropdown.classList.toggle('show');
      if (isOpen) loadNotifDropdown();
    });
    // Fermer en cliquant ailleurs
    document.addEventListener('click', function (e) {
      if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
        notifDropdown.classList.remove('show');
      }
    });
  }

  // ══════════════════════════════════════
  // AUTO-DISMISS ALERTS
  // ══════════════════════════════════════
  document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
    setTimeout(function () {
      if (alert && alert.parentNode) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(function () { if (alert.parentNode) alert.remove(); }, 500);
      }
    }, 5000);
  });

  // ══════════════════════════════════════
  // TOPBAR SEARCH REDIRECT
  // ══════════════════════════════════════
  var tsInput = document.getElementById('topbarSearchInput');
  if (tsInput) {
    tsInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && this.value.trim()) {
        window.location.href = APP_BASE + '/student/internships.php?q=' + encodeURIComponent(this.value.trim());
      }
    });
  }
});

// ══════════════════════════════════════
// CHARGER LES NOTIFICATIONS
// ══════════════════════════════════════

// Détection dynamique de la racine de l'application (compatible sous-dossier XAMPP)
var APP_BASE = (function() {
  var scripts = document.querySelectorAll('script[src]');
  for (var i = 0; i < scripts.length; i++) {
    var src = scripts[i].getAttribute('src');
    var match = src.match(/^(.*?)\/assets\/js\/main\.js/);
    if (match) return match[1];
  }
  return ''; // Fallback racine web
})();

function loadNotifDropdown() {
  var list = document.getElementById('notifDropdownList');
  if (!list) return;

  fetch(APP_BASE + '/ajax/notifications.php?action=list&limit=5')
    .then(function (r) { return r.json(); })
    .then(function (data) {
      if (!data.notifications || data.notifications.length === 0) {
        list.innerHTML = '<div style="padding:20px;text-align:center;color:#9CA3AF;font-size:.85rem">'
          + '<i class="fas fa-bell-slash me-2"></i>Aucune notification</div>';
        return;
      }
      var iconMap = {
        success: 'check-circle',
        info:    'info-circle',
        warning: 'exclamation-triangle',
        danger:  'times-circle'
      };
      var html = '';
      data.notifications.forEach(function (n) {
        var ic = iconMap[n.type] || 'bell';
        html += '<div class="notif-dd-item' + (n.is_read == 0 ? ' unread' : '') + '" onclick="markNotifRead(' + n.id + ')">'
          + '<div class="notif-dd-icon ni-' + escH(n.type) + '"><i class="fas fa-' + ic + '"></i></div>'
          + '<div>'
          + '<div class="notif-dd-title">' + escH(n.title) + '</div>'
          + '<div class="notif-dd-msg">' + escH((n.message || '').substring(0, 55)) + '</div>'
          + '<div class="notif-dd-time">' + escH(n.time_ago || '') + '</div>'
          + '</div></div>';
      });
      list.innerHTML = html;
    })
    .catch(function () {
      list.innerHTML = '<div style="padding:16px;text-align:center;color:#EF4444;font-size:.85rem">Erreur de chargement</div>';
    });
}

function markNotifRead(id) {
  fetch(APP_BASE + '/ajax/notifications.php?action=mark_read&id=' + id, { method: 'POST' })
    .then(function () { loadNotifDropdown(); fetchNotifCount(); });
}

// Mise à jour du badge notification
function fetchNotifCount() {
  fetch(APP_BASE + '/ajax/notifications.php?action=count')
    .then(function (r) { return r.json(); })
    .then(function (data) {
      var count = data.count || 0;
      ['topbarNotifBadge', 'navNotifBadge'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
          el.textContent = count > 0 ? count : '';
          el.style.display = count > 0 ? '' : 'none';
        }
      });
    })
    .catch(function () {});
}

// ══════════════════════════════════════
// TOAST NOTIFICATIONS
// ══════════════════════════════════════
function showToast(message, type) {
  type = type || 'success';
  var container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    document.body.appendChild(container);
  }
  var colors = { success: '#10B981', danger: '#EF4444', info: '#6B3FA0', warning: '#F59E0B' };
  var icons  = { success: 'check-circle', danger: 'times-circle', info: 'info-circle', warning: 'exclamation-triangle' };

  var toast = document.createElement('div');
  toast.className = 'sl-toast';
  toast.style.borderLeftColor = colors[type] || colors.info;
  toast.innerHTML = '<i class="fas fa-' + (icons[type] || 'info-circle') + '" style="color:' + (colors[type] || colors.info) + ';flex-shrink:0"></i>'
    + '<span>' + escH(message) + '</span>';

  container.appendChild(toast);
  setTimeout(function () {
    toast.style.transition = 'opacity 0.4s, transform 0.4s';
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(30px)';
    setTimeout(function () { if (toast.parentNode) toast.remove(); }, 400);
  }, 3500);
}

// Échapper le HTML
function escH(str) {
  var d = document.createElement('div');
  d.appendChild(document.createTextNode(str || ''));
  return d.innerHTML;
}