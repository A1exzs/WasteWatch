<?php require 'config.php'; require_login(); $u=me();
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: dashboard.php'); exit; }
check_csrf();
$pdo=db(); $lid=(int)$_POST['listing_id']; $yid=(int)$_POST['yard_id'];
try {
  $pdo->beginTransaction();
  // Lock both actors' rows so the transfer is atomic
  $s=$pdo->prepare("SELECT * FROM listings WHERE id=? AND user_id=? AND status='open' FOR UPDATE"); $s->execute([$lid,$u['id']]); $l=$s->fetch();
  if(!$l) throw new Exception('This listing is no longer available.');
  $s=$pdo->prepare('SELECT * FROM junkyards WHERE id=? FOR UPDATE'); $s->execute([$yid]); $y=$s->fetch();
  $s=$pdo->prepare('SELECT rate_per_kg FROM yard_rates WHERE yard_id=? AND material_id=?'); $s->execute([$yid,$l['material_id']]); $rate=$s->fetchColumn();
  if(!$y||$rate===false) throw new Exception('That yard does not buy this material.');
  $amount=round($l['weight_kg']*$rate,2);
  if($y['budget']<$amount) throw new Exception($y['name'].' cannot cover '.money($amount).' right now. Try another yard.');
  $pdo->prepare('UPDATE junkyards SET budget=budget-? WHERE id=?')->execute([$amount,$yid]);            // actor 1: junkyard pays
  $pdo->prepare('UPDATE users SET balance=balance+? WHERE id=?')->execute([$amount,$u['id']]);          // actor 2: seller receives
  $pdo->prepare("UPDATE listings SET status='sold' WHERE id=?")->execute([$lid]);
  $pdo->prepare('INSERT INTO sales (listing_id,seller_id,yard_id,weight_kg,rate_per_kg,amount) VALUES (?,?,?,?,?,?)')->execute([$lid,$u['id'],$yid,$l['weight_kg'],$rate,$amount]);
  $pdo->commit();
  flash('Sold to '.$y['name'].' for '.money($amount).'. Your balance was updated.');
} catch (Throwable $ex) {
  if($pdo->inTransaction()) $pdo->rollBack();
  flash($ex->getMessage(),'err');
}
header('Location: dashboard.php');
