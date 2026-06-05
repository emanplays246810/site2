<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = getSetting($pdo, 'site_name', 'SokoHub');

// ── Data queries ──────────────────────────────────────────────────────────────
$categories    = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL AND is_active=1 ORDER BY sort_order LIMIT 12")->fetchAll();
$flashProducts = $pdo->query("SELECT p.*,v.store_name,v.slug AS vendor_slug FROM products p JOIN vendors v ON p.vendor_id=v.id WHERE p.status='active' AND p.is_featured=1 ORDER BY p.total_sold DESC LIMIT 10")->fetchAll();
$newArrivals   = $pdo->query("SELECT p.*,v.store_name,v.slug AS vendor_slug FROM products p JOIN vendors v ON p.vendor_id=v.id WHERE p.status='active' ORDER BY p.created_at DESC LIMIT 20")->fetchAll();
$topSelling    = $pdo->query("SELECT p.*,v.store_name,v.slug AS vendor_slug FROM products p JOIN vendors v ON p.vendor_id=v.id WHERE p.status='active' ORDER BY p.total_sold DESC LIMIT 20")->fetchAll();
$vendors       = $pdo->query("SELECT v.*,(SELECT COUNT(*) FROM products WHERE vendor_id=v.id AND status='active') AS pc FROM vendors v WHERE v.status='active' ORDER BY v.rating DESC LIMIT 6")->fetchAll();

// Wishlist state
$userWishlist = [];
if (isLoggedIn()) {
    $wl = $pdo->prepare("SELECT product_id FROM wishlist WHERE user_id=?");
    $wl->execute([$_SESSION['user_id']]);
    $userWishlist = array_column($wl->fetchAll(), 'product_id');
}

$brandColor = getSetting($pdo,'primary_color','#F97316');
$siteName   = getSetting($pdo,'site_name','SokoHub');
$freeMin    = (float)getSetting($pdo,'free_delivery_threshold','0');

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ════════════════════════════════════════
   KILIMALL-STYLE HOMEPAGE
   ════════════════════════════════════════ */

/* ── Search bar ── */
.kili-search-wrap {
  background:<?= $brandColor ?>;
  padding:12px 16px;
  position:sticky;
  top:0;
  z-index:100;
}
.kili-search-form {
  display:flex;
  gap:0;
  max-width:900px;
  margin:0 auto;
}
.kili-search-input {
  flex:1;
  padding:12px 16px;
  border:none;
  border-radius:6px 0 0 6px;
  font-size:14px;
  outline:none;
  background:white;
}
.kili-search-btn {
  background:<?= $brandColor ?>;
  color:white;
  border:2px solid rgba(255,255,255,.5);
  border-left:none;
  border-radius:0 6px 6px 0;
  padding:0 20px;
  cursor:pointer;
  font-size:18px;
  display:flex;
  align-items:center;
}

/* ── Category icons row ── */
.cat-icon-section {
  background:white;
  padding:14px 0 6px;
  border-bottom:1px solid #f3f4f6;
}
.cat-icon-scroll {
  display:flex;
  gap:0;
  overflow-x:auto;
  padding:0 12px;
  scroll-snap-type:x mandatory;
  -webkit-overflow-scrolling:touch;
}
.cat-icon-scroll::-webkit-scrollbar { display:none; }
.cat-icon-item {
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:6px;
  padding:6px 14px 10px;
  text-decoration:none;
  flex-shrink:0;
  scroll-snap-align:start;
  min-width:72px;
}
.cat-icon-circle {
  width:52px;
  height:52px;
  border-radius:50%;
  background:var(--orange-pale,#fff7ed);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:24px;
  transition:transform .2s;
  border:2px solid transparent;
}
.cat-icon-item:hover .cat-icon-circle,
.cat-icon-item:active .cat-icon-circle {
  transform:scale(1.1);
  border-color:<?= $brandColor ?>;
}
.cat-icon-label {
  font-size:11px;
  font-weight:600;
  color:#374151;
  text-align:center;
  line-height:1.3;
  max-width:64px;
}

/* ── Banner ── */
.kili-banner {
  background:linear-gradient(135deg,#0f172a,#1e3a5f);
  padding:28px 24px;
  color:white;
  position:relative;
  overflow:hidden;
  margin-bottom:0;
}
.kili-banner-title {
  font-size:clamp(20px,4vw,36px);
  font-weight:900;
  line-height:1.2;
  margin-bottom:8px;
}
.kili-banner-title span { color:<?= $brandColor ?>; }
.kili-banner-sub { font-size:14px; opacity:.75; margin-bottom:20px; }
.kili-banner-btns { display:flex; gap:10px; flex-wrap:wrap; }
.kili-banner-btn-main {
  background:<?= $brandColor ?>;
  color:white;
  padding:10px 24px;
  border-radius:6px;
  font-weight:700;
  font-size:14px;
  text-decoration:none;
  display:inline-block;
}
.kili-banner-btn-sec {
  background:rgba(255,255,255,.15);
  color:white;
  padding:10px 24px;
  border-radius:6px;
  font-weight:700;
  font-size:14px;
  text-decoration:none;
  display:inline-block;
  border:1px solid rgba(255,255,255,.3);
}
.kili-banner-badge {
  position:absolute;
  right:24px;
  top:50%;
  transform:translateY(-50%);
  font-size:80px;
  opacity:.1;
  pointer-events:none;
}

/* ── Section headers ── */
.kili-sec-header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:16px 16px 12px;
  background:white;
  border-bottom:1px solid #f3f4f6;
}
.kili-sec-title {
  font-size:16px;
  font-weight:800;
  color:#111827;
  display:flex;
  align-items:center;
  gap:8px;
}
.kili-sec-title-line {
  width:4px;
  height:20px;
  background:<?= $brandColor ?>;
  border-radius:2px;
}
.kili-see-all {
  font-size:13px;
  font-weight:600;
  color:<?= $brandColor ?>;
  text-decoration:none;
  display:flex;
  align-items:center;
  gap:4px;
}

/* ── Flash sale header ── */
.flash-sale-header {
  background:<?= $brandColor ?>;
  padding:12px 16px;
  display:flex;
  align-items:center;
  gap:12px;
}
.flash-sale-title {
  font-size:18px;
  font-weight:900;
  color:white;
  display:flex;
  align-items:center;
  gap:6px;
}
.flash-sale-timer {
  display:flex;
  align-items:center;
  gap:4px;
  margin-left:auto;
}
.timer-digit {
  background:rgba(0,0,0,.3);
  color:white;
  font-weight:900;
  font-size:16px;
  padding:4px 8px;
  border-radius:4px;
  min-width:32px;
  text-align:center;
  font-variant-numeric:tabular-nums;
}
.timer-colon {
  color:white;
  font-weight:900;
  font-size:16px;
}

/* ── Horizontal product scroll ── */
.h-product-scroll {
  display:flex;
  gap:10px;
  overflow-x:auto;
  padding:12px 12px;
  background:white;
  scroll-snap-type:x mandatory;
  -webkit-overflow-scrolling:touch;
}
.h-product-scroll::-webkit-scrollbar { height:3px; }
.h-product-scroll::-webkit-scrollbar-track { background:#f3f4f6; }
.h-product-scroll::-webkit-scrollbar-thumb { background:<?= $brandColor ?>; border-radius:2px; }

/* ── Product card (Kilimall style) ── */
.k-card {
  background:white;
  border-radius:8px;
  overflow:hidden;
  border:1px solid #f3f4f6;
  transition:box-shadow .2s, transform .2s;
  position:relative;
  display:flex;
  flex-direction:column;
}
.k-card:hover {
  box-shadow:0 4px 20px rgba(0,0,0,.12);
  transform:translateY(-2px);
}
/* horizontal scroll card */
.k-card-h {
  width:150px;
  flex-shrink:0;
  scroll-snap-align:start;
}
/* grid card */
.k-card-g { width:100%; }

.k-card-img {
  width:100%;
  aspect-ratio:1;
  background:#f9fafb;
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:40px;
  position:relative;
}
.k-card-img img {
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .3s;
}
.k-card:hover .k-card-img img { transform:scale(1.05); }

.k-card-discount {
  position:absolute;
  top:6px;
  left:6px;
  background:#dc2626;
  color:white;
  font-size:10px;
  font-weight:800;
  padding:2px 6px;
  border-radius:3px;
}
.k-card-wish {
  position:absolute;
  top:6px;
  right:6px;
  width:28px;
  height:28px;
  background:white;
  border:none;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:13px;
  cursor:pointer;
  box-shadow:0 2px 6px rgba(0,0,0,.15);
  z-index:5;
}
.k-card-body {
  padding:10px;
  flex:1;
  display:flex;
  flex-direction:column;
  gap:4px;
}
.k-card-name {
  font-size:12px;
  color:#374151;
  line-height:1.4;
  font-weight:500;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
  overflow:hidden;
  text-decoration:none;
  flex:1;
}
.k-card-name:hover { color:<?= $brandColor ?>; }
.k-card-price {
  font-size:15px;
  font-weight:900;
  color:<?= $brandColor ?>;
  line-height:1;
}
.k-card-price-old {
  font-size:11px;
  color:#9ca3af;
  text-decoration:line-through;
}
.k-card-stars {
  font-size:11px;
  color:#f59e0b;
  display:flex;
  align-items:center;
  gap:3px;
}
.k-card-stars span { color:#6b7280; font-size:10px; }
.k-card-btn {
  background:<?= $brandColor ?>;
  color:white;
  border:none;
  border-radius:0 0 6px 6px;
  padding:8px;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
  width:100%;
  transition:opacity .2s;
  margin-top:auto;
}
.k-card-btn:hover { opacity:.9; }

/* ── Product grid ── */
.k-product-grid {
  display:grid;
  gap:8px;
  padding:12px;
  background:#f9fafb;
}
.k-product-grid-2  { grid-template-columns:repeat(2,1fr); }
.k-product-grid-4  { grid-template-columns:repeat(4,1fr); }
.k-product-grid-5  { grid-template-columns:repeat(5,1fr); }

/* ── Vendor row ── */
.k-vendor-scroll {
  display:flex;
  gap:10px;
  overflow-x:auto;
  padding:12px;
  background:white;
}
.k-vendor-scroll::-webkit-scrollbar { display:none; }
.k-vendor-card {
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:6px;
  padding:14px 16px;
  border:1.5px solid #f3f4f6;
  border-radius:10px;
  text-decoration:none;
  flex-shrink:0;
  min-width:110px;
  background:white;
  transition:border-color .2s, box-shadow .2s;
}
.k-vendor-card:hover { border-color:<?= $brandColor ?>; box-shadow:0 2px 12px rgba(0,0,0,.08); }
.k-vendor-avatar {
  width:52px;
  height:52px;
  border-radius:50%;
  background:<?= $brandColor ?>;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  font-weight:900;
  color:white;
  overflow:hidden;
}
.k-vendor-avatar img { width:100%; height:100%; object-fit:cover; }
.k-vendor-name { font-size:12px; font-weight:700; color:#111827; text-align:center; }
.k-vendor-meta { font-size:11px; color:#6b7280; text-align:center; }
.k-vendor-badge { font-size:10px; color:var(--green,#16a34a); font-weight:600; }

/* ── Section wrapper ── */
.kili-section {
  background:white;
  margin-bottom:8px;
  overflow:hidden;
}

/* ── Trust bar ── */
.trust-bar {
  display:flex;
  gap:0;
  overflow-x:auto;
  background:white;
  border-top:1px solid #f3f4f6;
  border-bottom:1px solid #f3f4f6;
  padding:14px 0;
}
.trust-bar::-webkit-scrollbar { display:none; }
.trust-item {
  display:flex;
  align-items:center;
  gap:10px;
  padding:0 24px;
  border-right:1px solid #f3f4f6;
  flex-shrink:0;
}
.trust-icon { font-size:24px; }
.trust-text-title { font-size:13px; font-weight:700; color:#111827; }
.trust-text-sub { font-size:11px; color:#6b7280; }

/* ── Free delivery bar ── */
.free-del-bar {
  background:linear-gradient(90deg,<?= $brandColor ?>,#fbbf24);
  color:white;
  text-align:center;
  padding:8px;
  font-size:13px;
  font-weight:700;
}

/* ── Responsive ── */
@media(max-width:768px){
  .kili-banner { padding:20px 16px; }
  .kili-banner-badge { font-size:56px; right:12px; }
  .k-product-grid-4, .k-product-grid-5 { grid-template-columns:repeat(2,1fr); }
  .kili-search-wrap { position:relative; }
}
@media(min-width:769px){
  .cat-icon-item { min-width:90px; padding:8px 16px 12px; }
  .cat-icon-circle { width:64px; height:64px; font-size:28px; }
  .cat-icon-label { font-size:12px; }
  .k-card-h { width:200px; }
}
</style>

<!-- ── Search bar ──────────────────────────────────────────── -->
<div class="kili-search-wrap">
  <form class="kili-search-form" action="<?= SITE_URL ?>/pages/listing.php" method="GET">
    <input class="kili-search-input" type="text" name="search"
      placeholder="I am searching for..." autocomplete="off">
    <button class="kili-search-btn" type="submit">🔍</button>
  </form>
</div>

<!-- ── Category icons ──────────────────────────────────────── -->
<div class="cat-icon-section">
  <div class="cat-icon-scroll">
    <?php foreach($categories as $cat): ?>
    <a class="cat-icon-item" href="<?= SITE_URL ?>/pages/listing.php?category=<?= $cat['id'] ?>">
      <div class="cat-icon-circle"><?= $cat['icon'] ?: '📦' ?></div>
      <div class="cat-icon-label"><?= sanitize($cat['name']) ?></div>
    </a>
    <?php endforeach; ?>
    <a class="cat-icon-item" href="<?= SITE_URL ?>/pages/listing.php">
      <div class="cat-icon-circle">🛒</div>
      <div class="cat-icon-label">All Products</div>
    </a>
  </div>
</div>

<div style="background:#f3f4f6;padding-bottom:8px">

<!-- ── Banner ─────────────────────────────────────────────── -->
<div class="kili-banner">
  <div class="kili-banner-badge">🛍️</div>
  <div class="kili-banner-title">
    <?= getSetting($pdo,'hero_title', 'Shop. Compare. <span>Save.</span>') ?>
  </div>
  <div class="kili-banner-sub"><?= getSetting($pdo,'hero_subtitle','Thousands of vendors. Millions of products.') ?></div>
  <div class="kili-banner-btns">
    <a href="<?= SITE_URL ?>/pages/listing.php" class="kili-banner-btn-main">🛒 Shop Now</a>
    <a href="<?= SITE_URL ?>/pages/listing.php?deals=1" class="kili-banner-btn-sec">⚡ Flash Deals</a>
  </div>
</div>

<?php if($freeMin > 0): ?>
<div class="free-del-bar">🚚 FREE Delivery on orders over <?= fp($freeMin) ?></div>
<?php endif; ?>

<!-- ── Trust bar ───────────────────────────────────────────── -->
<div class="trust-bar">
  <?php
  $pm = array_filter(json_decode(getSetting($pdo,'payment_methods','{}'),true)?:[], fn($p)=>!empty($p['enabled']));
  $fp1 = reset($pm);
  $trusts = [
    ['🚚','Fast Delivery','Track your orders live'],
    ['🔒','Secure Payments', $fp1 ? sanitize($fp1['label']??'Safe checkout') : 'Safe checkout'],
    ['✅','Verified Vendors','Trusted sellers only'],
    ['🔄','Easy Returns','7-day return policy'],
  ];
  foreach($trusts as [$ic,$t,$s]):
  ?>
  <div class="trust-item">
    <div class="trust-icon"><?= $ic ?></div>
    <div>
      <div class="trust-text-title"><?= $t ?></div>
      <div class="trust-text-sub"><?= $s ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ── Flash Sale ───────────────────────────────────────────── -->
<?php if(!empty($flashProducts)): ?>
<div class="kili-section">
  <div class="flash-sale-header">
    <div class="flash-sale-title">⚡ Flash Sale</div>
    <div class="flash-sale-timer">
      <div class="timer-digit" id="fh">04</div>
      <div class="timer-colon">:</div>
      <div class="timer-digit" id="fm">23</div>
      <div class="timer-colon">:</div>
      <div class="timer-digit" id="fs">59</div>
    </div>
    <a href="<?= SITE_URL ?>/pages/listing.php?deals=1"
       style="color:white;font-size:12px;font-weight:700;margin-left:12px;opacity:.85;text-decoration:none;flex-shrink:0">
       See All →
    </a>
  </div>
  <div class="h-product-scroll">
    <?php foreach($flashProducts as $p):
      $dp   = (float)($p['sale_price'] ?: $p['price']);
      $disc = $p['sale_price'] ? discount((float)$p['price'], (float)$p['sale_price']) : 0;
    ?>
    <div class="k-card k-card-h">
      <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
        <div class="k-card-img">
          <?php if($disc): ?><div class="k-card-discount">-<?= $disc ?>%</div><?php endif; ?>
          <button class="k-card-wish product-wishlist" data-product-id="<?= $p['id'] ?>">
            <?= in_array($p['id'],$userWishlist)?'❤️':'🤍' ?>
          </button>
          <?php if($p['thumbnail']): ?>
          <img src="<?= SITE_URL ?>/assets/uploads/<?= $p['thumbnail'] ?>" alt="" loading="lazy">
          <?php else: ?>📦<?php endif; ?>
        </div>
      </a>
      <div class="k-card-body">
        <a class="k-card-name" href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
          <?= sanitize($p['name']) ?>
        </a>
        <div class="k-card-price"><?= fp($dp) ?></div>
        <?php if($p['sale_price']): ?>
        <div class="k-card-price-old"><?= fp((float)$p['price']) ?></div>
        <?php endif; ?>
        <?php if($p['total_reviews'] > 0): ?>
        <div class="k-card-stars">
          <?= str_repeat('★', round($p['rating'])) ?><?= str_repeat('☆', 5-round($p['rating'])) ?>
          <span>(<?= number_format($p['total_reviews']) ?>)</span>
        </div>
        <?php endif; ?>
      </div>
      <button class="k-card-btn add-to-cart-btn" data-product-id="<?= $p['id'] ?>">Add to Cart</button>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- ── Top Selling ─────────────────────────────────────────── -->
<?php if(!empty($topSelling)): ?>
<div class="kili-section">
  <div class="kili-sec-header">
    <div class="kili-sec-title">
      <div class="kili-sec-title-line"></div>
      🔥 Top Selling
    </div>
    <a href="<?= SITE_URL ?>/pages/listing.php?sort=popular" class="kili-see-all">See All →</a>
  </div>
  <div class="h-product-scroll">
    <?php foreach(array_slice($topSelling,0,10) as $p):
      $dp   = (float)($p['sale_price'] ?: $p['price']);
      $disc = $p['sale_price'] ? discount((float)$p['price'], (float)$p['sale_price']) : 0;
    ?>
    <div class="k-card k-card-h">
      <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
        <div class="k-card-img">
          <?php if($disc): ?><div class="k-card-discount">-<?= $disc ?>%</div><?php endif; ?>
          <?php if($p['total_sold']>50 && !$disc): ?><div class="k-card-discount" style="background:#f97316">🔥Hot</div><?php endif; ?>
          <button class="k-card-wish product-wishlist" data-product-id="<?= $p['id'] ?>">
            <?= in_array($p['id'],$userWishlist)?'❤️':'🤍' ?>
          </button>
          <?php if($p['thumbnail']): ?>
          <img src="<?= SITE_URL ?>/assets/uploads/<?= $p['thumbnail'] ?>" alt="" loading="lazy">
          <?php else: ?>📦<?php endif; ?>
        </div>
      </a>
      <div class="k-card-body">
        <a class="k-card-name" href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
          <?= sanitize($p['name']) ?>
        </a>
        <div class="k-card-price"><?= fp($dp) ?></div>
        <?php if($p['sale_price']): ?><div class="k-card-price-old"><?= fp((float)$p['price']) ?></div><?php endif; ?>
        <?php if($p['total_reviews'] > 0): ?>
        <div class="k-card-stars">
          <?= str_repeat('★', round($p['rating'])) ?><?= str_repeat('☆', 5-round($p['rating'])) ?>
          <span>(<?= number_format($p['total_reviews']) ?>)</span>
        </div>
        <?php endif; ?>
      </div>
      <button class="k-card-btn add-to-cart-btn" data-product-id="<?= $p['id'] ?>">Add to Cart</button>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- ── Top Vendors ─────────────────────────────────────────── -->
<?php if(!empty($vendors)): ?>
<div class="kili-section">
  <div class="kili-sec-header">
    <div class="kili-sec-title">
      <div class="kili-sec-title-line"></div>
      🏪 Top Vendors
    </div>
    <a href="<?= SITE_URL ?>/pages/vendors.php" class="kili-see-all">All Vendors →</a>
  </div>
  <div class="k-vendor-scroll">
    <?php foreach($vendors as $v): $ini=strtoupper(substr($v['store_name'],0,2)); ?>
    <a class="k-vendor-card" href="<?= SITE_URL ?>/pages/vendor.php?slug=<?= urlencode($v['slug']) ?>">
      <div class="k-vendor-avatar">
        <?php if($v['logo']): ?>
        <img src="<?= SITE_URL ?>/assets/uploads/<?= $v['logo'] ?>" alt="">
        <?php else: echo $ini; endif; ?>
      </div>
      <div class="k-vendor-name"><?= sanitize($v['store_name']) ?></div>
      <div class="k-vendor-meta"><?= $v['pc'] ?> products</div>
      <div class="k-vendor-badge">✓ Verified</div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- ── What's New ──────────────────────────────────────────── -->
<?php if(!empty($newArrivals)): ?>
<div class="kili-section">
  <div class="kili-sec-header">
    <div class="kili-sec-title">
      <div class="kili-sec-title-line"></div>
      🆕 What's New
    </div>
    <a href="<?= SITE_URL ?>/pages/listing.php?sort=newest" class="kili-see-all">See All →</a>
  </div>
  <div class="k-product-grid k-product-grid-2 k-product-grid-on-desktop">
    <?php foreach($newArrivals as $p):
      $dp   = (float)($p['sale_price'] ?: $p['price']);
      $disc = $p['sale_price'] ? discount((float)$p['price'], (float)$p['sale_price']) : 0;
    ?>
    <div class="k-card k-card-g">
      <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
        <div class="k-card-img" style="aspect-ratio:1">
          <?php if($disc): ?><div class="k-card-discount">-<?= $disc ?>%</div><?php endif; ?>
          <button class="k-card-wish product-wishlist" data-product-id="<?= $p['id'] ?>">
            <?= in_array($p['id'],$userWishlist)?'❤️':'🤍' ?>
          </button>
          <?php if($p['thumbnail']): ?>
          <img src="<?= SITE_URL ?>/assets/uploads/<?= $p['thumbnail'] ?>" alt="<?= sanitize($p['name']) ?>" loading="lazy">
          <?php else: ?>📦<?php endif; ?>
        </div>
      </a>
      <div class="k-card-body">
        <a class="k-card-name" href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
          <?= sanitize($p['name']) ?>
        </a>
        <div style="display:flex;align-items:baseline;gap:6px;flex-wrap:wrap">
          <div class="k-card-price"><?= fp($dp) ?></div>
          <?php if($p['sale_price']): ?><div class="k-card-price-old"><?= fp((float)$p['price']) ?></div><?php endif; ?>
        </div>
        <?php if($p['total_reviews'] > 0): ?>
        <div class="k-card-stars">
          <?= str_repeat('★', round($p['rating'])) ?><?= str_repeat('☆', 5-round($p['rating'])) ?>
          <span>(<?= number_format($p['total_reviews']) ?>)</span>
        </div>
        <?php endif; ?>
        <div style="font-size:11px;color:#9ca3af;margin-top:2px"><?= sanitize($p['store_name']) ?></div>
      </div>
      <button class="k-card-btn add-to-cart-btn" data-product-id="<?= $p['id'] ?>">Add to Cart</button>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

</div><!-- /bg -->

<script>
// Flash sale timer
(function(){
  var secs = 4*3600 + 23*60 + 59;
  function tick(){
    if(secs<=0) return;
    secs--;
    document.getElementById('fh').textContent = String(Math.floor(secs/3600)).padStart(2,'0');
    document.getElementById('fm').textContent = String(Math.floor((secs%3600)/60)).padStart(2,'0');
    document.getElementById('fs').textContent = String(secs%60).padStart(2,'0');
  }
  setInterval(tick,1000);
})();

// Desktop grid — switch to 4 cols
if(window.innerWidth >= 769){
  document.querySelectorAll('.k-product-grid-on-desktop').forEach(function(g){
    g.classList.remove('k-product-grid-2');
    g.classList.add('k-product-grid-4');
  });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>