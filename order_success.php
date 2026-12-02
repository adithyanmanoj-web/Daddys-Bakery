<?php require 'config.php';$o=$_SESSION['last_order']??null;$pageTitle='Order received';require 'includes/header.php'; ?>
<section class="section container empty-state"><div class="success-mark">✓</div><span class="eyebrow">THANK YOU</span><h1>Your order is in the oven!</h1><?php if($o): ?><p>Order <strong><?= h($o['id']) ?></strong> has been recorded. Total: <strong><?= money($o['total']) ?></strong>.</p><p>Payment: <?= h($o['payment_status']) ?>.</p><?php endif; ?><a class="btn btn-primary" href="orders.php">View my orders</a></section>
<?php require 'includes/footer.php'; ?>
