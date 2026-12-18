<?php require 'config.php'; require_login(); $u=me();
$s=db()->prepare("SELECT l.*,m.name material FROM listings l JOIN materials m ON m.id=l.material_id WHERE l.id=? AND l.user_id=? AND l.status='open'"); $s->execute([(int)($_GET['id']??0),$u['id']]); $l=$s->fetch();
if(!$l){ flash('Listing not found.','err'); header('Location: dashboard.php'); exit; }
$s=db()->prepare('SELECT j.*,r.rate_per_kg FROM yard_rates r JOIN junkyards j ON j.id=r.yard_id WHERE r.material_id=? ORDER BY j.distance_km'); $s->execute([$l['material_id']]); $yards=$s->fetchAll();
foreach($yards as &$y){ $y['est']=round($l['weight_kg']*$y['rate_per_kg'],2); $y['score']=$y['est']-$y['distance_km']*TRAVEL_COST_PER_KM; } unset($y);
$closest=$yards[0]['id']??0; $high=$pick=$yards[0]??null; $hi=$yards[0]??null;
foreach($yards as $y){ if($y['est']>$hi['est']) $hi=$y; if($y['score']>$pick['score']) $pick=$y; }
head('Compare offers'); ?>
<div class="wrap page"><a href="dashboard.php">← My scrap</a><br><br><span class="chip">Junkyard finder</span>
<h1 style="font-size:2.4rem">Offers for <?= e($l['material']) ?> · <?= e($l['weight_kg']) ?> kg</h1>
<?php if($pick): ?>
<div class="ai"><span class="eyebrow">AI recommendation</span><h2><?= e($pick['name']) ?> balances price and distance</h2>
 <p>Estimated <?= money($pick['est']) ?> at <?= e($pick['distance_km']) ?> km.<?php if($hi['id']!=$pick['id']) echo ' The highest offer pays '.money($hi['est']-$pick['est']).' more and is '.number_format($hi['distance_km']-$pick['distance_km'],1).' km farther away.'; else echo ' It is also the highest payout.'; ?></p>
 <small style="color:#bde896">Ranking = estimated payout minus <?= money(TRAVEL_COST_PER_KM) ?> per km of travel.</small></div>
<h2 style="font-size:1.3rem"><?= count($yards) ?> offers</h2>
<?php foreach($yards as $y): $tags=[]; if($y['id']==$closest)$tags[]='Closest yard'; if($y['id']==$hi['id'])$tags[]='Highest payout'; ?>
 <div class="row <?= $y['id']==$pick['id']?'pick':'' ?>"><div><b><?= e($y['name']) ?></b><br><small><?= e($y['address']) ?> · <?= e($y['district']) ?> · <?= e($y['distance_km']) ?> km</small><br>
  <span class="tag aipick"><?= $y['id']==$pick['id']?'AI pick ':'' ?></span><span class="tag"><?= e(implode(' · ',$tags)) ?></span></div>
  <div class="actions"><div class="price"><?= money($y['rate_per_kg']) ?> / kg<small><?= money($y['est']) ?> est.</small></div>
  <form method="post" action="sell.php" onsubmit="return confirm('Sell to <?= e($y['name']) ?> for <?= money($y['est']) ?>?')"><?= csrf_field() ?><input type="hidden" name="listing_id" value="<?= $l['id'] ?>"><input type="hidden" name="yard_id" value="<?= $y['id'] ?>"><button class="btn dark sm">Sell here</button></form></div></div>
<?php endforeach; else: ?><div class="card"><p>No yard buys this material yet.</p></div><?php endif; ?>
<p class="hint">Prototype data. Estimates are not guaranteed offers; confirm rates before visiting.</p></div>
<?php foot();
