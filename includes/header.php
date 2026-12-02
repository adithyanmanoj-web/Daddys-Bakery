<?php require_once __DIR__ . '/../config.php'; $pageTitle = $pageTitle ?? APP_NAME; $flashMessage = get_flash(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Freshly baked cakes, breads, pastries and treats from Daddy's Bakery.">
<title><?= h($pageTitle) ?> | Daddy's Bakery</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<script defer src="assets/app.js"></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header">
 <div class="container nav-wrap">
  <a class="brand" href="index.php" aria-label="Daddy's Bakery home"><span class="brand-mark">D</span><span>Daddy's <em>Bakery</em></span></a>
  <button class="nav-toggle" aria-label="Open navigation" aria-expanded="false" aria-controls="main-nav">☰</button>
  <nav id="main-nav" class="main-nav" aria-label="Main navigation">
   <a href="index.php">Home</a><a href="menu.php">Our Menu</a><a href="about.php">Our Story</a><a href="contact.php">Contact</a>
   <?php if (current_user()): ?><a href="orders.php">My Orders</a><?php endif; ?>
   <?php if (is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?>
   <a class="nav-cart" href="cart.php">Cart <span><?= cart_count() ?></span></a>
   <?php if (current_user()): ?><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><?php endif; ?>
  </nav>
 </div>
</header>
<?php if ($flashMessage): ?><div class="container"><div class="notice <?= h($flashMessage['type']) ?>" role="status"><?= h($flashMessage['message']) ?></div></div><?php endif; ?>
<main id="main">
