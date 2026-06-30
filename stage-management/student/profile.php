<?php
/**
 * StageLink v3 - Mon profil (Étudiant)
 * * CORRECTION PATHS :
 * - Remplacement de cv par cv_path pour correspondre à la base de données.
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole('student');
$pageTitle = 'Mon profil';
$db=getDB(); $uid=$_SESSION['user_id'];
$s=$db->prepare("SELECT s.*,u.email FROM students s JOIN users u ON s.user_id=u.id WHERE s.user_id=?");
$s->execute([$uid]); $student=$s->fetch();
$success=$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $fields=['first_name','last_name','phone','city','university','field_of_study','bio','skills'];
  $data=[]; foreach($fields as $f) $data[$f]=clean($_POST[$f]??'');
  try{
    $db->prepare("UPDATE students SET first_name=?,last_name=?,phone=?,city=?,university=?,field_of_study=?,bio=?,skills=? WHERE user_id=?")
       ->execute(array_merge(array_values($data),[$uid]));
    $_SESSION['display_name']=trim($data['first_name'].' '.$data['last_name']);
    
    // Upload de l'avatar
    if(!empty($_FILES['avatar'])&&$_FILES['avatar']['error']===UPLOAD_ERR_OK){
      $name=uploadFile($_FILES['avatar'],__DIR__.'/../uploads/logos/',['image/jpeg','image/png','image/webp']);
      if($name){ $db->prepare("UPDATE students SET avatar=? WHERE user_id=?")->execute([$name,$uid]); $_SESSION['avatar']=$name; }
    }
    
    // FIX: Upload du CV avec la bonne colonne 'cv_path'
    if(!empty($_FILES['cv'])&&$_FILES['cv']['error']===UPLOAD_ERR_OK){
      $cvName=uploadFile($_FILES['cv'],__DIR__.'/../uploads/cvs/',['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
      if($cvName){ 
        $db->prepare("UPDATE students SET cv_path=? WHERE user_id=?")->execute([$cvName,$uid]); 
      }
    }

    $success='Profil mis à jour avec succès !';
    $s->execute([$uid]); $student=$s->fetch();
  }catch(Exception $e){ $error=$e->getMessage(); }
}
$unreadCount=getUnreadCount($uid);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="main-content">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="page-header"><h1 class="page-title">Mon profil</h1></div>
    <?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= e($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if($error):   ?><div class="alert alert-danger  alert-dismissible fade show"><i class="fas fa-times-circle me-2"></i><?= e($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:280px 1fr;gap:22px;align-items:start">
        <div class="sl-card p-4 text-center">
          <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#4B0082,#6B3FA0);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:#fff;margin:0 auto 14px;overflow:hidden;border:3px solid var(--violet-200)">
            <?php if(!empty($student['avatar'])): ?>
              <img src="../uploads/logos/<?= e($student['avatar']) ?>" style="width:100%;height:100%;object-fit:cover" alt="Avatar">
            <?php else: ?><?= e(strtoupper(substr($student['first_name']??'U',0,1))) ?><?php endif; ?>
          </div>
          <div style="font-size:1.1rem;font-weight:700;margin-bottom:4px"><?= e(($student['first_name']??'').' '.($student['last_name']??'')) ?></div>
          <div style="font-size:.82rem;color:var(--text-light);margin-bottom:16px"><?= e($student['university']??'') ?></div>
          
          <label style="cursor:pointer;display:block;margin-bottom:10px">
            <span class="btn-violet-outline" style="display:block;text-align:center;font-size:.82rem;padding:8px 12px">
              <i class="fas fa-camera me-1"></i>Changer la photo
            </span>
            <input type="file" name="avatar" accept="image/*" style="display:none">
          </label>
          
          <label style="cursor:pointer;display:block">
            <span class="btn-violet" style="display:block;text-align:center;font-size:.82rem;padding:8px 12px;background:#6B3FA0;color:#fff;border-radius:6px">
              <i class="fas fa-file-pdf me-1"></i><?= !empty($student['cv_path']) ? 'Modifier mon CV' : 'Ajouter mon CV (PDF)' ?>
            </span>
            <input type="file" name="cv" accept=".pdf,.doc,.docx" style="display:none">
          </label>
          <?php if(!empty($student['cv_path'])): ?>
            <div style="margin-top:8px;"><a href="../uploads/cvs/<?= e($student['cv_path']) ?>" target="_blank" style="font-size:.8rem;color:var(--violet-500);text-decoration:underline;">
              <i class="fas fa-eye me-1"></i>Voir mon CV actuel</a></div>
          <?php endif; ?>
        </div>
        <div>
          <div class="sl-card p-4 mb-3">
            <h3 style="font-size:1rem;font-weight:700;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border-color)"><i class="fas fa-user me-2" style="color:var(--violet-500)"></i>Informations personnelles</h3>
            <div class="row g-3">
              <div class="col-md-6"><label class="sl-label">Prénom</label><input type="text" name="first_name" class="form-control" value="<?= e($student['first_name']??'') ?>"></div>
              <div class="col-md-6"><label class="sl-label">Nom</label><input type="text" name="last_name" class="form-control" value="<?= e($student['last_name']??'') ?>"></div>
              <div class="col-md-6"><label class="sl-label">Téléphone</label><input type="tel" name="phone" class="form-control" value="<?= e($student['phone']??'') ?>"></div>
              <div class="col-md-6"><label class="sl-label">Ville</label><input type="text" name="city" class="form-control" value="<?= e($student['city']??'') ?>"></div>
              <div class="col-md-6"><label class="sl-label">Université</label><input type="text" name="university" class="form-control" value="<?= e($student['university']??'') ?>"></div>
              <div class="col-md-6"><label class="sl-label">Filière</label><input type="text" name="field_of_study" class="form-control" value="<?= e($student['field_of_study']??'') ?>"></div>
              <div class="col-12"><label class="sl-label">Bio</label><textarea name="bio" class="form-control" rows="3"><?= e($student['bio']??'') ?></textarea></div>
              <div class="col-12"><label class="sl-label">Compétences (séparées par des virgules)</label><input type="text" name="skills" class="form-control" placeholder="PHP, JavaScript, Python..." value="<?= e($student['skills']??'') ?>"></div>
            </div>
          </div>
          <button type="submit" class="btn-violet"><i class="fas fa-save me-2"></i>Enregistrer</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
document.getElementById('topbarSearchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        let keyword = this.value;
        if(keyword.trim() !== "") {
            window.location.href = 'internships.php?keyword=' + encodeURIComponent(keyword);
        }
    }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>