<?php $pageTitle='Our Menu'; require 'includes/header.php'; $category=$_GET['category']??'All'; $all=products(); $filtered=array_filter($all,fn($p)=>$category==='All'||$p['category']===$category); ?>
<section class="page-hero"><div class="container"><span class="eyebrow">BAKED WITH LOVE</span><h1>Something for <em>every craving.</em></h1><p>Browse our little collection of daily favourites and celebration treats.</p></div></section>
<section class="section container">
 <div class="filter-row" aria-label="Filter products"><?php foreach(['All','Bread & Buns','Puffs','Rusks','Biscuits','Cakes','Sweets'] as $c): ?><a class="filter-chip <?= $category===$c?'active':'' ?>" href="menu.php?category=<?= urlencode($c) ?>"><?= h($c) ?></a><?php endforeach; ?></div>
 <div class="product-grid">
 <?php foreach($filtered as $p): ?><article class="product-card"><a href="product.php?id=<?= h($p['id']) ?>"><div class="product-art <?= h($p['art']) ?>"><?php if (!empty($p['image'])): ?><img loading="lazy" src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>"><?php else: ?><span><?= h($p['emoji']) ?></span><?php endif; ?></div></a><div class="product-info"><div><span class="product-category"><?= h($p['category']) ?><?= !empty($p['size']) ? ' · ' . h($p['size']) : '' ?></span><h3><a href="product.php?id=<?= h($p['id']) ?>"><?= h($p['name']) ?></a></h3><p><?= h($p['short']) ?></p></div><strong><?= money($p['price']) ?></strong></div><form method="post" action="cart_action.php"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= h($p['id']) ?>"><button class="btn btn-outline btn-small" type="submit">Add to cart</button></form></article><?php endforeach; ?>
 </div>
 <?php if (!$filtered): ?><p>No items in this category yet.</p><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
