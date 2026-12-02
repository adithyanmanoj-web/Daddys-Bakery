<?php $pageTitle='Fresh from the oven'; require 'includes/header.php'; ?>
<section class="hero hero-premium">
 <div class="container hero-grid">
  <div class="hero-copy"><span class="eyebrow">DADDYS BAKERY · FRESH FROM THE OVEN</span><h1>Every day deserves<br><em>something sweet.</em></h1>
   <p>Warm breads, golden puffs, crunchy biscuits and celebration cakes—made to bring a little happiness to your day.</p>
   <div class="hero-actions"><a class="btn btn-primary" href="menu.php">Explore the menu <span>↗</span></a><a class="text-link" href="about.php">Our story</a></div>
   <div class="hero-note"><span class="note-stars">★★★★★</span><span>Freshly prepared in small batches</span></div>
  </div>
  <div class="hero-photo hero-banner-photo" role="img" aria-label="Assortment of fresh bakery treats"><div class="banner-badge"><span>FRESH BAKES</span><strong>Made with love</strong><small>Every single day</small></div></div>
 </div>
</section>
<section class="section container">
 <div class="section-heading"><div><span class="eyebrow">THE GOOD STUFF</span><h2>Our customer favourites</h2></div><a class="text-link" href="menu.php">View full menu ↗</a></div>
 <div class="product-grid">
 <?php foreach (array_slice(products(),0,3) as $p): ?>
 <article class="product-card"><a href="product.php?id=<?= h($p['id']) ?>"><div class="product-art <?= h($p['art']) ?>"><span><?= h($p['emoji']) ?></span></div></a><div class="product-info"><div><h3><a href="product.php?id=<?= h($p['id']) ?>"><?= h($p['name']) ?></a></h3><p><?= h($p['short']) ?></p></div><strong><?= money($p['price']) ?></strong></div><form method="post" action="cart_action.php"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= h($p['id']) ?>"><input type="hidden" name="qty" value="1"><button class="btn btn-outline btn-small" type="submit">Add to cart</button></form></article>
 <?php endforeach; ?>
 </div>
</section>
<section class="story-band"><div class="container story-band-inner"><div><span class="eyebrow">A BAKERY WITH HEART</span><h2>Good things take time.<br><em>And a little butter.</em></h2></div><p>We believe the best memories are made around a table. That's why we bake with thoughtful ingredients, familiar recipes and plenty of love.</p><a class="btn btn-light" href="about.php">Meet the bakers</a></div></section>
<section class="section container values-grid"><div><span class="value-icon">✦</span><h3>Fresh every day</h3><p>Prepared in small batches for flavour and freshness.</p></div><div><span class="value-icon">♡</span><h3>Thoughtful ingredients</h3><p>Simple ingredients and care in every recipe.</p></div><div><span class="value-icon">♧</span><h3>Made to be shared</h3><p>Sweet treats for celebrations, gifting and everyday moments.</p></div></section>
<?php require 'includes/footer.php'; ?>
