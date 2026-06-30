/**
 * StageLink v3 - Actions AJAX
 */

// Postuler à un stage
function applyToInternship(id, btn) {
  var modal = document.getElementById('applyModal');
  if (modal) { new bootstrap.Modal(modal).show(); return; }
  if (!confirm('Voulez-vous postuler à cette offre ?')) return;

  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Envoi...';

  var fd = new FormData();
  fd.append('internship_id', id);

  fetch('../ajax/apply.php', { method: 'POST', body: fd })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (d.success) {
        showToast(d.message || 'Candidature envoyée !', 'success');
        btn.innerHTML = '<i class="fas fa-check me-1"></i>Postulé';
        btn.style.background = '#10B981';
      } else {
        showToast(d.message || 'Erreur.', 'danger');
        btn.disabled = false;
        btn.innerHTML = 'Postuler';
      }
    })
    .catch(function () {
      showToast('Erreur réseau.', 'danger');
      btn.disabled = false;
      btn.innerHTML = 'Postuler';
    });
}

// Soumettre candidature avec modal
function submitApplication(internshipId) {
  var fd = new FormData();
  fd.append('internship_id', internshipId);

  var cvInput = document.getElementById('cvInput');
  if (cvInput && cvInput.files[0]) fd.append('cv', cvInput.files[0]);

  var cl = document.getElementById('coverLetterInput');
  if (cl) fd.append('cover_letter', cl.value);

  var btn = document.querySelector('.btn-submit-apply');
  if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi...'; }

  fetch('../ajax/apply.php', { method: 'POST', body: fd })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      var m = document.getElementById('applyModal');
      if (m) { var bi = bootstrap.Modal.getInstance(m); if (bi) bi.hide(); }
      if (d.success) {
        showToast(d.message || 'Candidature envoyée !', 'success');
        setTimeout(function () { location.reload(); }, 1500);
      } else {
        showToast(d.message || 'Erreur.', 'danger');
        if (btn) { btn.disabled = false; btn.innerHTML = 'Envoyer ma candidature'; }
      }
    })
    .catch(function () {
      showToast('Erreur réseau.', 'danger');
      if (btn) { btn.disabled = false; btn.innerHTML = 'Envoyer ma candidature'; }
    });
}

// Mettre à jour statut candidature (espace entreprise)
function updateStatus(appId, newStatus) {
  var fd = new FormData();
  fd.append('application_id', appId);
  fd.append('status', newStatus);

  fetch('/stage-management/ajax/update-status.php', { method: 'POST', body: fd })
    .then(function (r) { return r.json(); })
    .then(function (d) {
      if (d.success) showToast('Statut mis à jour.', 'success');
      else showToast(d.message || 'Erreur.', 'danger');
    })
    .catch(function () { showToast('Erreur réseau.', 'danger'); });
}
