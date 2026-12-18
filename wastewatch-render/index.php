<?php require 'config.php'; head('Sell your scrap'); ?>
<div class="wrap">
 <section class="hero">
  <div><span class="chip" style="background:#1f5a41;color:var(--lime)">Turn scrap into cash</span>
   <h1>Sell your scrap.<br><span>Find the right junkyard.</span></h1>
   <p>See which nearby junkyards buy your scrap, compare their prices, and get an AI recommendation based on payout and distance.</p>
   <a class="btn lime" href="<?= me() ? 'dashboard.php' : 'register.php' ?>">Find junkyards →</a><a class="btn ghost" href="#how">How it works</a></div>
  <div class="panel"><?= art() ?></div>
 </section>
 <section id="how"><span class="eyebrow">How it works</span><h2>Sell scrap in three steps</h2><p class="hint">Give your unwanted materials a second life.</p>
  <div class="steps">
   <div class="card"><span class="eyebrow">Step 01</span><h3>List your scrap</h3><p>Add the material and weight you want to sell.</p></div>
   <div class="card"><span class="eyebrow">Step 02</span><h3>Compare offers</h3><p>Check rates by weight and see how much you could earn.</p></div>
   <div class="card"><span class="eyebrow">Step 03</span><h3>Get an AI recommendation</h3><p>See which yard balances payout and distance, then sell in one tap.</p></div>
  </div></section>
</div>
<?php foot();
