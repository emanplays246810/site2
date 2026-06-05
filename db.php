<?php
// ============================================================
//  SokoHub — Database Configuration
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'smartwor_soko');
define('DB_USER',    'smartwor_soko');
define('DB_PASS',    'smartwor_soko');
define('DB_CHARSET', 'utf8mb4');

define('SITE_URL',   'https://smartworldfashion.top');
define('SITE_NAME',  'SokoHub');
define('UPLOADS_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOADS_URL',  SITE_URL . '/assets/uploads/');

// ── PDO Connection ──
try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ]
    );
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    $msg = $e->getMessage();
    if (strpos($msg,'1045') !== false) $friendly = '<strong>Wrong DB username or password.</strong>';
    elseif (strpos($msg,'1049') !== false) $friendly = '<strong>Database "'.DB_NAME.'" not found.</strong>';
    else $friendly = htmlspecialchars($msg);
    die('<div style="font-family:sans-serif;max-width:560px;margin:40px auto;padding:28px;background:#fef2f2;border:2px solid #fca5a5;border-radius:12px;color:#991b1b">
        <h2>⚠️ Database Connection Failed</h2><p style="margin:10px 0">'.$friendly.'</p>
        <p style="font-size:13px;margin-top:10px">Open <code>config/db.php</code> and update your DB credentials.</p>
    </div>');
}

if (session_status() === PHP_SESSION_NONE) session_start();

// ============================================================
//  SETTINGS CACHE — loads all at once, avoids repeated queries
// ============================================================
$_sc = [];
function getSetting(PDO $p, string $k, string $d = ''): string {
    global $_sc;
    if (empty($_sc)) {
        try {
            foreach ($p->query("SELECT setting_key,setting_value FROM settings")->fetchAll() as $r)
                $_sc[$r['setting_key']] = $r['setting_value'];
        } catch (Exception $e) {}
    }
    return $_sc[$k] ?? $d;
}
function setSetting(PDO $p, string $k, string $v): void {
    global $_sc;
    $p->prepare("INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?")
      ->execute([$k, $v, $v]);
    $_sc[$k] = $v;
}

// ============================================================
//  LOCALE / CURRENCY HELPERS
//  These replace the old formatPrice() — use these everywhere
// ============================================================

/**
 * Format a price using the admin-configured currency settings.
 * Usage: formatPrice($pdo, 1500)  → "KES 1,500" or "₦1,500.00" etc.
 */
function formatPrice(PDO $p, float $amount): string {
    $symbol   = getSetting($p, 'currency_symbol',   'KES');
    $position = getSetting($p, 'currency_position', 'before');
    $decimals = (int) getSetting($p, 'currency_decimals', '0');
    $sep      = getSetting($p, 'currency_separator', ',');
    $dec      = getSetting($p, 'decimal_point',      '.');

    $formatted = number_format($amount, $decimals, $dec, $sep);

    return $position === 'after'
        ? $formatted . ' ' . $symbol
        : $symbol . ' ' . $formatted;
}

/**
 * fp() and fpBase() are defined in includes/currency.php
 * which is loaded by header.php. This stub prevents errors
 * if currency.php hasn't loaded yet.
 */
if (!function_exists('fp')) {
    function fp(float $amount): string {
        global $pdo;
        return formatPrice($pdo, $amount);
    }
}
if (!function_exists('fpBase')) {
    function fpBase(float $amount): string {
        global $pdo;
        return formatPrice($pdo, $amount);
    }
}

/**
 * Get currency symbol only.
 */
function currencySymbol(): string {
    global $pdo;
    return getSetting($pdo, 'currency_symbol', 'KES');
}

/**
 * Get currency code only (e.g. KES, NGN, USD).
 */
function currencyCode(): string {
    global $pdo;
    return getSetting($pdo, 'currency_code', 'KES');
}

/**
 * Get delivery zones as array.
 */
function getDeliveryZones(): array {
    global $pdo;
    $json = getSetting($pdo, 'delivery_zones', '[]');
    return json_decode($json, true) ?: [];
}

/**
 * Get service cities as array.
 */
function getServiceCities(): array {
    global $pdo;
    $json = getSetting($pdo, 'service_cities', '[]');
    return json_decode($json, true) ?: [];
}

/**
 * Get enabled payment methods as array.
 */
function getPaymentMethods(): array {
    global $pdo;
    $json    = getSetting($pdo, 'payment_methods', '{}');
    $methods = json_decode($json, true) ?: [];
    return array_filter($methods, fn($m) => !empty($m['enabled']));
}

// ============================================================
//  CORE HELPERS
// ============================================================
function discount(float $orig, float $sale): int {
    if ($orig <= 0) return 0;
    return (int) round((($orig - $sale) / $orig) * 100);
}
function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9\-]/', '-', $s);
    return trim(preg_replace('/-+/', '-', $s), '-');
}
function sanitize(string $s): string {
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}
function redirect(string $u): void { header("Location: $u"); exit; }
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function isAdmin(): bool    { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function isVendor(): bool   { return isset($_SESSION['role']) && $_SESSION['role'] === 'vendor'; }
function requireLogin(): void {
    if (!isLoggedIn()) redirect(SITE_URL.'/pages/login.php?redirect='.urlencode($_SERVER['REQUEST_URI']));
}
function requireAdmin(): void {
    if (!isAdmin()) redirect(SITE_URL.'/securerun/login.php');
}
function getCartCount(PDO $p): int {
    if (isLoggedIn()) {
        $s = $p->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=?");
        $s->execute([$_SESSION['user_id']]);
    } else {
        $s = $p->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE session_id=?");
        $s->execute([session_id()]);
    }
    return (int)$s->fetchColumn();
}
function generateOrderNumber(): string {
    return 'ORD-'.date('Ymd').'-'.strtoupper(substr(uniqid(),'',5));
}
function uploadImage(array $f, string $dir = 'products'): ?string {
    if (!in_array($f['type'], ['image/jpeg','image/png','image/webp','image/gif','image/svg+xml'])) return null;
    if ($f['size'] > 5*1024*1024) return null;
    $fn  = uniqid().'.'.strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $dst = UPLOADS_PATH.$dir.'/';
    if (!is_dir($dst)) mkdir($dst, 0755, true);
    return move_uploaded_file($f['tmp_name'], $dst.$fn) ? $dir.'/'.$fn : null;
}
// timeAgo() is overridden by includes/locale.php (respects configured timezone)
// Stub here as fallback in case locale.php hasn't loaded yet.
if (!function_exists('timeAgo')) {
    function timeAgo(string $dt): string {
        $diff = time() - strtotime($dt);
        if ($diff < 60)      return 'Just now';
        if ($diff < 3600)    return floor($diff/60).'m ago';
        if ($diff < 86400)   return floor($diff/3600).'h ago';
        if ($diff < 2592000) return floor($diff/86400).'d ago';
        return date('M j, Y', strtotime($dt));
    }
}

// ── Locale Engine ─────────────────────────────────────────────────────────────
// Loads immediately after getSetting() is available.
// Applies timezone and exposes: fmtDate(), fmtDateTime(), taxName(), taxRate(),
// weightUnit(), dimUnit(), isRTL(), htmlDir(), siteLanguage(), phoneCode(), fmtNumber()
$_locale_path = __DIR__ . '/../includes/locale.php';
if (file_exists($_locale_path)) {
    require_once $_locale_path;
}
