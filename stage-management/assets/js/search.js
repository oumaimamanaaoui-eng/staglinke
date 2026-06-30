/**
 * StageLink v3 - Recherche AJAX temps réel
 */
var _searchTimer = null;

document.addEventListener('DOMContentLoaded', function () {
  var kwInput = document.getElementById('searchKeyword');
  var ctInput = document.getElementById('searchCity');
  var srBtn   = document.getElementById('searchBtn');
  var results = document.getElementById('searchResults');

  if (!kwInput && !srBtn) return;

  function runSearch() {
    var kw = kwInput ? kwInput.value.trim() : '';
    var ct = ctInput ? ctInput.value.trim() : '';
    if (!kw && !ct) { if (results) results.style.display = 'none'; return; }

    if (results) {
      results.style.display = 'block';
      results.innerHTML = '<div style="padding:20px;text-align:center;color:#6B3FA0">'
        + '<i class="fas fa-spinner fa-spin me-2"></i>Recherche en cours...</div>';
    }
    clearTimeout(_searchTimer);
    _searchTimer = setTimeout(function () {
      fetch('/ajax/search.php?' + new URLSearchParams({ keyword: kw, city: ct }))
        .then(function (r) { return r.json(); })
        .then(function (data) { renderSearchResults(data, results); })
        .catch(function () {
          if (results) results.innerHTML = '<div style="padding:16px;color:#EF4444">Erreur de recherche.</div>';
        });
    }, 350);
  }

  if (kwInput) { kwInput.addEventListener('input', runSearch); kwInput.addEventListener('keydown', function(e){ if(e.key==='Enter') runSearch(); }); }
  if (ctInput) { ctInput.addEventListener('input', runSearch); ctInput.addEventListener('keydown', function(e){ if(e.key==='Enter') runSearch(); }); }
  if (srBtn)   srBtn.addEventListener('click', runSearch);
});

function renderSearchResults(data, container) {
  if (!container) return;
  if (!data.internships || data.internships.length === 0) {
    container.innerHTML = '<div style="padding:30px;text-align:center">'
      + '<div style="font-size:2.5rem;color:#DDD6FE;margin-bottom:12px"><i class="fas fa-search-minus"></i></div>'
      + '<div style="font-weight:700;color:#1A1A2E;margin-bottom:6px">Aucun résultat</div>'
      + '<div style="color:#9CA3AF;font-size:.875rem">Essayez avec d\'autres mots-clés.</div></div>';
    return;
  }

  var html = '<div style="padding:12px 16px;border-bottom:1px solid #E2E8F0;font-size:.8rem;color:#6B7280;font-weight:600;">'
    + data.internships.length + ' résultat(s) trouvé(s)</div>';
  html += '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;padding:16px">';

  data.internships.forEach(function (i) {
    var skills = (i.skills || '').split(',').slice(0, 3).map(function (s) {
      return '<span class="skill-tag">' + escH(s.trim()) + '</span>';
    }).join('');
    html += '<div class="intern-card">'
      + '<div class="intern-header">'
      + '<div class="co-logo-box">' + escH((i.company_name || '?').charAt(0)) + '</div>'
      + '<div><div class="intern-title">' + escH(i.title) + '</div>'
      + '<div class="intern-company">' + escH(i.company_name || '') + '</div></div></div>'
      + '<div class="intern-meta"><span class="intern-meta-item"><i class="fas fa-map-marker-alt"></i>' + escH(i.city || '') + '</span>'
      + '<span class="intern-meta-item"><i class="fas fa-clock"></i>' + escH(i.duration || '') + '</span></div>'
      + '<div class="intern-skills">' + skills + '</div>'
      + '<div class="intern-footer">'
      + (i.salary ? '<span class="intern-salary">' + escH(i.salary) + '</span>' : '<span></span>')
      + '<a href="/student/internship-details.php?id=' + i.id + '" class="btn-intern-details">Voir détails</a>'
      + '</div></div>';
  });
  html += '</div>';
  container.innerHTML = html;
}
