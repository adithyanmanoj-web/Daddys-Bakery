<?php
declare(strict_types=1);
session_start();

/*
 * Daddys Bakery configuration.
 * PHP-only persistence: JSON files in /data (no MySQL/database server).
 * For deployment, set APP_ENV=production, APP_URL, ADMIN_EMAIL,
 * ADMIN_PASSWORD_HASH and Razorpay credentials as environment variables.
 */
define('APP_NAME', "Daddy's Bakery");
define('APP_URL', getenv('APP_URL') ?: 'http://localhost/daddys_bakery');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('DATA_DIR', __DIR__ . '/data');
define('CURRENCY', 'INR');
define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: '');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: '');
define('RAZORPAY_ENABLED', RAZORPAY_KEY_ID !== '' && RAZORPAY_KEY_SECRET !== '');

if (!is_dir(DATA_DIR)) { mkdir(DATA_DIR, 0750, true); }
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(float|int $amount): string { return '₹' . number_format((float)$amount, 2); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = (string)($_POST['csrf'] ?? '');
        if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419); exit('Your session expired. Please go back and try again.');
        }
    }
}
function json_read(string $file, array $default = []): array {
    $path = DATA_DIR . '/' . $file;
    if (!is_file($path)) return $default;
    $raw = file_get_contents($path);
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : $default;
}
function json_write(string $file, array $data): bool {
    $path = DATA_DIR . '/' . $file;
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0); rewind($fp);
    $ok = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    fflush($fp); flock($fp, LOCK_UN); fclose($fp);
    return $ok;
}
function products(): array { return json_read('products.json', []); }
function find_product(string $id): ?array {
    foreach (products() as $product) if (($product['id'] ?? '') === $id) return $product;
    return null;
}
function cart_count(): int { return array_sum($_SESSION['cart'] ?? []); }
function cart_items(): array {
    $items = [];
    foreach (($_SESSION['cart'] ?? []) as $id => $qty) {
        $p = find_product((string)$id);
        if ($p && (int)$qty > 0) { $p['qty'] = (int)$qty; $p['line_total'] = $p['price'] * $p['qty']; $items[] = $p; }
    }
    return $items;
}
function cart_total(): float { return array_sum(array_column(cart_items(), 'line_total')); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return !empty($_SESSION['user']['is_admin']); }
function require_admin(): void { if (!is_admin()) { header('Location: login.php?next=admin.php'); exit; } }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }

verify_csrf();
