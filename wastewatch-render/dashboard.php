<?php require 'config.php'; require_login(); $u=me();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf();
  if (($_POST['action']??'')==='add') {                       // DATA ENTRY
    $m=(int)$_POST['material_id']; $w=(float)$_POST['weight_kg']; $loc=trim($_POST['location']??'');
    if ($m<1||$w<=0||$loc==='') flash('Choose a material, a weight above 0 and your area.','err');
    else { db()->prepare('INSERT INTO listings (user_id,material_id,weight_kg,location) VALUES (?,?,?,?)')->execute([$u['id'],$m,$w,$loc]); flash('Scrap listed. Compare offers to sell it.'); }
  }
  if (($_POST['action']??'')==='delete') {                    // DELETE
    $s=db()->prepare("DELETE FROM listings WHERE id=? AND user_id=? AND status='open'"); $s->execute([(int)$_POST['id'],$u['id']]);
    flash($s->rowCount() ? 'Listing deleted.' : 'Only open listings can be deleted.', $s->rowCount()?'ok':'err');
  }
  header('Location: dashboard.php'); exit;
}
$mats=db()->query('SELECT * FROM materials ORDER BY name')->fetchAll();
$s=db()->prepare('SELECT l.*,m.name material FROM listings l JOIN materials m ON m.id=l.material_id WHERE l.user_id=? ORDER BY l.status,l.id DESC'); $s->execute([$u['id']]); $rows=$s->fetchAll(); // DISPLAY
$s=db()->prepare('SELECT s.*,j.name yard,m.name material FROM sales s JOIN junkyards j ON j.id=s.yard_id JOIN listings l ON l.id=s.listing_id JOIN materials m ON m.id=l.material_id WHERE s.seller_id=? ORDER BY s.id DESC LIMIT 5'); $s->execute([$u['id']]); $sales=$s->fetchAll();
head('My scrap'); ?>
<div class="wrap page"><span class="chip">Junkyard finder</span><h1 style="font-size:2.6rem">Find a buyer for your scrap</h1>
<p class="hint">Compare what nearby junkyards will pay before you make the trip.</p>
<div class="grid2">
 <form method="post" class="card"><h3>List scrap</h3><?= csrf_field() ?><input type="hidden" name="action" value="add">
  <label for="m">Material</label><select id="m" name="material_id" required><?php foreach($mats as $m) echo '<option value="'.$m['id'].'">'.e($m['name']).'</option>'; ?></select>
  <label for="w">Weight (kg)</label><input id="w" type="number" step="0.01" min="0.01" name="weight_kg" placeholder="5" required>
  <label for="l">Your area</label><input id="l" name="location" placeholder="Brookfield" required><br><br>
  <button class="btn dark block">Add listing</button>
  <?php if($sales): ?><h3 style="margin-top:28px">Recent sales</h3><?php foreach($sales as $x) echo '<p class="hint">'.e($x['material']).' · '.e($x['weight_kg']).' kg to '.e($x['yard']).' · <b>'.money($x['amount']).'</b></p>'; endif; ?>
 </form>
 <div><h2 style="font-size:1.4rem">Your listings</h2>
 <?php if(!$rows) echo '<div class="card"><p>No scrap listed yet. Add your first listing to see offers.</p></div>';
 foreach($rows as $r): ?>
  <div class="row <?= $r['status']==='sold'?'sold':'' ?>"><div><b><?= e($r['material']) ?> · <?= e($r['weight_kg']) ?> kg</b><br><small><?= e($r['location']) ?> · <?= $r['status']==='sold'?'Sold':'Open' ?></small></div>
   <?php if($r['status']==='open'): ?><div class="actions">
    <a class="btn dark sm" href="finder.php?id=<?= $r['id'] ?>">Compare offers</a>
    <a class="btn sm" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Delete this listing?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn danger sm">Delete</button></form>
   </div><?php endif; ?></div>
 <?php endforeach; ?></div></div></div>
<?php foot();
