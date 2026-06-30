<?php /** StageLink v3 - Footer HTML */ ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<?php
// Détecter si la page actuelle est à l'intérieur d'un sous-dossier (comme /student/)
$isSubfolder = (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/company/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
$basePath = $isSubfolder ? '../assets/' : 'assets/';
?>

<script src="<?= $basePath ?>js/main.js"></script>
<script src="<?= $basePath ?>js/search.js"></script>
<script src="<?= $basePath ?>js/ajax.js"></script>

<?php if (isLoggedIn()): ?>
<script src="<?= $basePath ?>js/dashboard.js"></script>
<script>
  // Polling : vérifier les nouvelles notifications toutes les 12 secondes
  if (typeof fetchNotifCount === 'function') {
      setInterval(fetchNotifCount, 12000);
  }
</script>
<?php endif; ?>
</body>
</html>
