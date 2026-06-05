<?php
ini_set('display_errors','1'); error_reporting(E_ALL);
$base = __DIR__;
$ok = []; $fail = [];

if (isset($_POST['go'])) {
    $map = [
        'files/pages/cart-action.php'          => 'pages/cart-action.php',
        'files/pages/checkout.php'             => 'pages/checkout.php',
        'files/securerun/pages/coupons.php'    => 'securerun/pages/coupons.php',
    ];
    foreach ($map as $src => $dst) {
        $s = $base.'/'.$src; $d = $base.'/'.$dst;
        if (!file_exists($s)) { $fail[] = 'Missing: '.$src; continue; }
        if (!is_dir(dirname($d))) mkdir(dirname($d), 0755, true);
        copy($s,$d) ? $ok[] = $dst : $fail[] = 'Failed: '.$dst;
    }
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Coupons Installer</title>
<style>body{font-family:sans-serif;background:#0f172a;padding:30px}
.box{background:white;max-width:560px;margin:auto;border-radius:14px;padding:32px}
h2{font-size:19px;font-weight:800;margin:0 0 6px}p{color:#6b7280;font-size:13px;margin:0 0 18px}
.warn{background:#fef3c7;border:1px solid #fcd34d;border-radius:8px;padding:12px;font-size:13px;color:#92400e;margin-bottom:16px}
.list{background:#f8fafc;border-radius:8px;padding:14px;font-size:12px;font-family:monospace;line-height:2.2;margin-bottom:18px}
.btn{display:block;width:100%;padding:13px;background:#f97316;color:white;border:none;border-radius:8px;font-size:15px;font-weight:800;cursor:pointer}
.g{color:#16a34a;font-size:13px;padding:2px 0}.r{color:#dc2626;font-size:13px;padding:2px 0}
.done{background:#f0fdf4;border:1px solid #86efac;border-radius:8px;padding:16px;margin-top:14px;text-align:center}
</style></head><body>
<div class="box">
<h2>🎟 SokoHub — Coupon Improvements</h2>
<p>Adds per-vendor coupons, per-user usage limits, usage logging, and an upgraded admin coupon manager.</p>
<?php if (!isset($_POST['go'])): ?>
<div class="warn">⚠️ <strong>Run the SQL migration first!</strong><br>
Open phpMyAdmin → <code>smartwor_soko</code> → SQL tab → paste <code>migrate_coupons.sql</code> → Go</div>
<div class="list">
pages/cart-action.php<br>
pages/checkout.php<br>
securerun/pages/coupons.php
</div>
<form method="POST"><button class="btn" name="go" value="1">🚀 Install 3 Files</button></form>
<?php else: ?>
<?php foreach($ok as $f): ?><div class="g">✓ <?=htmlspecialchars($f)?></div><?php endforeach; ?>
<?php foreach($fail as $f): ?><div class="r">✗ <?=htmlspecialchars($f)?></div><?php endforeach; ?>
<?php if(empty($fail)): ?>
<div class="done"><strong>✅ Done!</strong><br>Go to <strong>Admin → Coupons</strong> to create vendor-specific coupons.<br><small style="color:#dc2626">Delete install.php and files/ folder.</small></div>
<?php else: ?><div style="background:#fef2f2;padding:12px;border-radius:8px;margin-top:12px;font-size:13px;color:#dc2626">Some files failed.</div><?php endif; ?>
<?php endif; ?>
</div></body></html>
