/**
 * StageLink v3 - Animations du dashboard
 */
document.addEventListener('DOMContentLoaded', function () {
  // Compteurs animés sur les KPIs
  document.querySelectorAll('.kpi-value[data-target]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-target')) || 0;
    if (!target) return;
    var step = target / 60, current = 0;
    var timer = setInterval(function () {
      current += step;
      if (current >= target) { el.textContent = target; clearInterval(timer); }
      else el.textContent = Math.floor(current);
    }, 16);
  });

  // Drag & Drop pour les zones de fichier
  document.querySelectorAll('.file-drop-zone').forEach(function (zone) {
    var input = zone.querySelector('input[type=file]');
    if (!input) return;

    zone.addEventListener('dragover',  function (e) { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', function ()  { zone.classList.remove('drag-over'); });
    zone.addEventListener('drop', function (e) {
      e.preventDefault(); zone.classList.remove('drag-over');
      if (e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        updateDropZone(zone, e.dataTransfer.files[0].name);
      }
    });
    zone.addEventListener('click', function () { input.click(); });
    input.addEventListener('change', function () {
      if (input.files.length) updateDropZone(zone, input.files[0].name);
    });
  });

  function updateDropZone(zone, filename) {
    var label = zone.querySelector('.drop-label');
    if (label) label.innerHTML = '<i class="fas fa-file-pdf me-2" style="color:#EF4444"></i>' + escH(filename);
  }
});
