<?php require 'config.php'; require_login(); $u=me();
$s=db()->prepare("SELECT * FROM listings WHERE id=? AND user_id=? AND status='open'"); $s->execute([(int)($_GET['id']??$_POST['id']??0),$u['id']]); $l=$s->fetch();
if(!$l){ flash('That listing is not available to edit.','err'); header('Location: dashboard.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf(); $m=(int)$_POST['material_id']; $w=(float)$_POST['weight_kg']; $loc=trim($_POST['location']??'');
  if ($m<1||$w<=0||$loc==='') flash('Choose a material, a weight above 0 and your area.','err');
  else { db()->prepare('UPDATE listings SET material_id=?,weight_kg=?,location=? WHERE id=? AND user_id=?')->execute([$m,$w,$loc,$l['id'],$u['id']]); flash('Listing updated.'); header('Location: dashboard.php'); exit; }
}
$mats=db()->query('SELECT * FROM materials ORDER BY name')->fetchAll();
head('Edit listing'); ?>
<div class="wrap page" style="max-width:520px"><span class="chip">Update</span><h2 style="margin-top:12px">Edit your listing</h2>
<form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $l['id'] ?>">
 <label for="m">Material</label><select id="m" name="material_id"><?php foreach($mats as $m) echo '<option value="'.$m['id'].'"'.($m['id']==$l['material_id']?' selected':'').'>'.e($m['name']).'</option>'; ?></select>
 <label for="w">Weight (kg)</label><input id="w" type="number" step="0.01" min="0.01" name="weight_kg" value="<?= e($l['weight_kg']) ?>" required>
 <label for="l">Your area</label><input id="l" name="location" value="<?= e($l['location']) ?>" required><br><br>
 <div class="actions"><button class="btn dark">Save changes</button><a class="btn" href="dashboard.php">Cancel</a></div></form></div>
<?php foot();
