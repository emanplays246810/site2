<?php
// Load currency engine — admin always sees BASE currency
if (file_exists(dirname(__DIR__,2).'/includes/currency.php')) {
    require_once dirname(__DIR__,2).'/includes/currency.php';
}
global $currency;
if (isset($currency)) { $_SESSION['currency'] = $currency->getBase(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle).' — SecureRun' : 'SokoHub SecureRun' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<?php
// Use relative path so CSS works regardless of SITE_URL config
// __DIR__ = .../sokohub/securerun/includes
// CSS is at  .../sokohub/securerun/assets/admin.css
$proto   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host    = $_SERVER['HTTP_HOST'];
$script  = $_SERVER['SCRIPT_NAME']; // e.g. /sokohub/securerun/pages/orders.php
// Find /securerun/ position in the URL and build base
$srPos   = strpos($script, '/securerun/');
$appBase = $srPos !== false ? substr($script, 0, $srPos) : '';
$cssUrl  = $proto . '://' . $host . $appBase . '/securerun/assets/admin.css';
?>
<link rel="stylesheet" href="<?= $cssUrl ?>">
<style>
:root { --sidebar-bg:#0f172a; --sidebar-hover:#1e293b; --sidebar-active:#F97316; }
.admin-sidebar { border-right:1px solid #1e293b; }
.sidebar-logo { background:#0f172a; }
.securerun-tag { background:rgba(249,115,22,.2); color:#F97316; font-size:10px; font-weight:700; padding:2px 6px; border-radius:6px; margin-left:6px; }
</style>
</head>
<body>

<?php
// Build SR base URL from actual request (reliable, no dependency on SITE_URL)
$SR = $proto . '://' . $host . $appBase . '/securerun';
?>

<aside class="admin-sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-icon" style="background:#F97316">SH</div>
    <div>
      <div class="sidebar-logo-text">SokoHub <span class="securerun-tag">SECURERUN</span></div>
      <div class="sidebar-logo-sub">Super Admin Panel</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-group">
      <a class="nav-item <?= ($activePage??'')==='dashboard'?'active':'' ?>" href="<?= $SR ?>/index.php">
        <span class="icon">📊</span> Dashboard
      </a>
    </div>
    <div class="nav-group">
      <div class="nav-group-label">Catalog</div>
      <a class="nav-item <?= ($activePage??'')==='products'?'active':'' ?>"   href="<?= $SR ?>/pages/products.php"><span class="icon">📦</span> Products</a>
      <a class="nav-item <?= ($activePage??'')==='categories'?'active':'' ?>" href="<?= $SR ?>/pages/categories.php"><span class="icon">🗂</span> Categories</a>
      <a class="nav-item <?= ($activePage??'')==='banners'?'active':'' ?>"    href="<?= $SR ?>/pages/banners.php"><span class="icon">🖼</span> Banners</a>
    </div>
    <div class="nav-group">
      <div class="nav-group-label">Sales</div>
      <a class="nav-item <?= ($activePage??'')==='orders'?'active':'' ?>" href="<?= $SR ?>/pages/orders.php">
        <span class="icon">🛒</span> Orders
        <?php $n=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn(); if($n>0): ?><span class="nav-badge"><?= $n ?></span><?php endif; ?>
      </a>
      <a class="nav-item <?= ($activePage??'')==='coupons'?'active':'' ?>" href="<?= $SR ?>/pages/coupons.php"><span class="icon">🎟</span> Coupons</a>
    </div>
    <div class="nav-group">
      <div class="nav-group-label">Vendors</div>
      <a class="nav-item <?= ($activePage??'')==='vendors'?'active':'' ?>" href="<?= $SR ?>/pages/vendors.php">
        <span class="icon">🏪</span> Vendors
        <?php $n=(int)$pdo->query("SELECT COUNT(*) FROM vendors WHERE status='pending'")->fetchColumn(); if($n>0): ?><span class="nav-badge"><?= $n ?></span><?php endif; ?>
      </a>
      <a class="nav-item <?= ($activePage??'')==='payouts'?'active':'' ?>" href="<?= $SR ?>/pages/payouts.php"><span class="icon">💸</span> Payouts</a>
    </div>
    <div class="nav-group">
      <div class="nav-group-label">Content</div>
      <a class="nav-item <?= ($activePage??'')==='blog'?'active':'' ?>"    href="<?= $SR ?>/pages/blog.php"><span class="icon">📝</span> Blog</a>
      <a class="nav-item <?= ($activePage??'')==='reviews'?'active':'' ?>" href="<?= $SR ?>/pages/reviews.php">
        <span class="icon">⭐</span> Reviews
        <?php $n=(int)$pdo->query("SELECT COUNT(*) FROM reviews WHERE is_approved=0")->fetchColumn(); if($n>0): ?><span class="nav-badge"><?= $n ?></span><?php endif; ?>
      </a>
    </div>
    <div class="nav-group">
      <div class="nav-group-label">System</div>
      <a class="nav-item <?= ($activePage??'')==='users'?'active':'' ?>"    href="<?= $SR ?>/pages/users.php"><span class="icon">👥</span> Users</a>
      <a class="nav-item <?= ($activePage??'')==='admins'?'active':'' ?>"   href="<?= $SR ?>/pages/admins.php"><span class="icon">🛡</span> Admins</a>
      <a class="nav-item <?= ($activePage??'')==='settings'?'active':'' ?>" href="<?= $SR ?>/pages/settings.php"><span class="icon">⚙️</span> Settings</a>
      <a class="nav-item <?= ($activePage??'')=='localization'?'active':'' ?>" href="<?= $SR ?>/pages/localization.php"><span class="icon">🌍</span> Localization</a>
      <a class="nav-item <?= ($activePage??'')=='payments'?'active':'' ?>" href="<?= $SR ?>/pages/payments.php"><span class="icon">💳</span> Payments</a>
      <a class="nav-item <?= ($activePage??'')=='currency'?'active':'' ?>" href="<?= $SR ?>/pages/currency.php"><span class="icon">💰</span> Currency</a>
    </div>
    <div class="nav-group">
      <a class="nav-item" href="<?= SITE_URL ?>/" target="_blank"><span class="icon">🌐</span> View Site</a>
      <a class="nav-item" href="<?= $SR ?>/logout.php"><span class="icon">🚪</span> Logout</a>
    </div>
  </nav>

  <div class="sidebar-footer">🛡 <?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></div>
</aside>

<main class="admin-main">
  <div class="admin-topbar">
    <div class="admin-topbar-left">
      <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="admin-topbar-right">
      <a href="<?= $SR ?>/pages/vendors.php?status=pending" style="font-size:13px;color:var(--gray-500)">
        🏪 <?= (int)$pdo->query("SELECT COUNT(*) FROM vendors WHERE status='pending'")->fetchColumn() ?> pending
      </a>
      <a href="<?= $SR ?>/pages/products.php?action=add" class="btn btn-primary btn-sm">+ Product</a>
      <div class="admin-avatar"><?= strtoupper(substr($_SESSION['name']??'A',0,2)) ?></div>
    </div>
  </div>
  <div class="admin-content">
