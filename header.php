<?php
// Load currency engine (overrides fp() with multi-currency aware version)
if (file_exists(__DIR__ . '/../includes/currency.php')) {
    require_once __DIR__ . '/../includes/currency.php';
}
// Locale helpers already loaded via db.php → locale.php
$_lang = function_exists('siteLanguage') ? siteLanguage() : 'en';
$_dir  = function_exists('htmlDir')      ? htmlDir()      : 'ltr';
$_rtl  = ($_dir === 'rtl');
?>
<!DOCTYPE html>
<html lang="<?= $_lang ?>" dir="<?= $_dir ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
$siteName   = getSetting($pdo, 'site_name',    'SokoHub');
$siteTagline= getSetting($pdo, 'site_tagline', "Kenya's #1 Marketplace");
$siteLogo   = getSetting($pdo, 'site_logo',    '');
$siteFavicon= getSetting($pdo, 'site_favicon', '');
$brandColor = getSetting($pdo, 'primary_color','#F97316');
$metaDesc   = getSetting($pdo, 'meta_description', 'Shop the best deals from verified vendors in Kenya.');
$metaKeys   = getSetting($pdo, 'meta_keywords', '');
$gaId       = getSetting($pdo, 'google_analytics', '');
$maintenance= getSetting($pdo, 'maintenance_mode', '0');
$initials   = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $siteName), 0, 2) ?: 'SH');

// Compute brand color shades dynamically
$hex = ltrim($brandColor, '#');
if (strlen($hex) === 6) {
    $r = hexdec(substr($hex,0,2)); $g = hexdec(substr($hex,2,2)); $b = hexdec(substr($hex,4,2));
    $brandDark  = '#'.sprintf('%02x%02x%02x', max(0,$r-22), max(0,$g-22), max(0,$b-22));
    $brandPale  = '#'.sprintf('%02x%02x%02x', min(255,$r+((255-$r)*0.93)), min(255,$g+((255-$g)*0.93)), min(255,$b+((255-$b)*0.93)));
    $brandLight = '#'.sprintf('%02x%02x%02x', min(255,$r+((255-$r)*0.70)), min(255,$g+((255-$g)*0.70)), min(255,$b+((255-$b)*0.70)));
} else {
    $brandDark = '#EA580C'; $brandPale = '#FFF7ED'; $brandLight = '#FED7AA';
}
?>
<title><?= isset($pageTitle) ? sanitize($pageTitle).' — '.sanitize($siteName) : sanitize($siteName).' | '.sanitize($siteTagline) ?></title>
<meta name="description" content="<?= sanitize($metaDesc) ?>">
<?php if($metaKeys): ?><meta name="keywords" content="<?= sanitize($metaKeys) ?>"><?php endif; ?>
<?php if($siteFavicon): ?><link rel="icon" href="<?= SITE_URL ?>/assets/uploads/<?= sanitize($siteFavicon) ?>" type="image/png"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
<?php if ($_rtl): ?>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/rtl.css">
<?php endif; ?>
<style>
/* Dynamic brand colors from admin settings */
:root {
  --orange:       <?= $brandColor ?>;
  --orange-dark:  <?= $brandDark ?>;
  --orange-pale:  <?= $brandPale ?>;
  --orange-light: <?= $brandLight ?>;
}
</style>
<?php if($gaId): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= sanitize($gaId) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= sanitize($gaId) ?>');</script>
<?php endif; ?>
</head>
<body>

<?php
// Maintenance mode — block non-admins
if ($maintenance === '1' && !isAdmin()):
?>
<div style="position:fixed;inset:0;background:#0f172a;z-index:99999;display:flex;align-items:center;justify-content:center;flex-direction:column;color:white;text-align:center;padding:20px">
  <div style="font-size:56px;margin-bottom:20px">🚧</div>
  <h1 style="font-size:28px;font-weight:800;margin-bottom:10px"><?= sanitize($siteName) ?></h1>
  <p style="color:#94a3b8;font-size:16px;max-width:400px">We're performing maintenance. We'll be back shortly!</p>
</div>
<?php return; endif; ?>

<!-- TOP BAR -->
<div class="topbar">
  <div class="container topbar-inner">
    <span>📍 Fast Delivery Nationwide · Nairobi, Mombasa, Nakuru &amp; more</span>
    <span class="topbar-links">
      <?php if(isAdmin()): ?>
        <a href="<?= SITE_URL ?>/securerun/index.php">🔐 Admin Panel</a> |
      <?php elseif(isVendor()): ?>
        <a href="<?= SITE_URL ?>/vendor-panel/index.php">🏪 Vendor Dashboard</a> |
      <?php endif; ?>
      <a href="<?= SITE_URL ?>/pages/track-order.php">Track Order</a> |
      <a href="<?= SITE_URL ?>/pages/vendor-register.php">Sell on <?= sanitize($siteName) ?></a> |
      <?php if(isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/pages/account.php"><?= sanitize($_SESSION['name']) ?></a> |
        <a href="<?= SITE_URL ?>/pages/logout.php">Logout</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/pages/login.php">Login</a> |
        <a href="<?= SITE_URL ?>/pages/register.php">Register</a>
      <?php endif; ?>
    </span>
  </div>
</div>

<!-- HEADER -->
<header class="main-header">
  <div class="container header-inner">
    <a href="<?= SITE_URL ?>/" class="logo">
      <?php if ($siteLogo): ?>
        <img src="<?= SITE_URL ?>/assets/uploads/<?= sanitize($siteLogo) ?>"
             alt="<?= sanitize($siteName) ?>"
             style="height:44px;max-width:180px;object-fit:contain">
      <?php else: ?>
        <div class="logo-icon"><?= $initials ?></div>
        <span><?= sanitize($siteName) ?></span>
      <?php endif; ?>
    </a>
    <form class="search-bar" action="<?= SITE_URL ?>/pages/search.php" method="GET">
      <select name="category" class="cat-select">
        <option value="">All Categories</option>
        <?php
        $cats = $pdo->query("SELECT id,name,icon FROM categories WHERE parent_id IS NULL AND is_active=1 ORDER BY sort_order")->fetchAll();
        foreach ($cats as $c):
        ?>
        <option value="<?= $c['id'] ?>"><?= $c['icon'] ?> <?= sanitize($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" name="q" placeholder="Search products, brands, vendors..."
             value="<?= sanitize($_GET['q'] ?? '') ?>" class="search-input">
      <button type="submit" class="search-btn">🔍 Search</button>
    </form>
    <div class="header-actions">
      <a href="<?= SITE_URL ?>/pages/wishlist.php" class="icon-btn">❤️ Wishlist</a>
      <?php if(function_exists('\Currency::handleSwitch') || isset($currency)): ?>
    <?php global $currency; if($currency && $currency->isMulti() && getSetting($pdo,'show_currency_switcher','1')==='1'): ?>
    <?= $currency->switcherWidget() ?>
    <?php endif; ?>
    <?php endif; ?>
    <a href="<?= SITE_URL ?>/pages/cart.php" class="icon-btn cart-btn">
        🛒 Cart <span class="badge" id="cart-badge"><?= getCartCount($pdo) ?></span>
      </a>
    </div>
  </div>
</header>

<!-- MAIN NAV -->
<nav class="main-nav">
  <div class="container nav-inner">
    <a class="nav-link" href="<?= SITE_URL ?>/">🏠 Home</a>
    <?php foreach ($cats as $c): ?>
    <a class="nav-link" href="<?= SITE_URL ?>/pages/listing.php?category=<?= $c['id'] ?>">
      <?= $c['icon'] ?> <?= sanitize($c['name']) ?>
    </a>
    <?php endforeach; ?>
    <a class="nav-link" href="<?= SITE_URL ?>/pages/vendors.php">🏪 Vendors</a>
    <a class="nav-link" href="<?= SITE_URL ?>/pages/blog.php">📝 Blog</a>
    <a class="nav-link deals" href="<?= SITE_URL ?>/pages/listing.php?deals=1">🔥 Flash Deals</a>
  </div>
</nav>
