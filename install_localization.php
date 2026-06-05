<?php
/**
 * SokoHub Localization Update Installer
 * Upload this folder to public_html and visit /install_localization.php
 * It will copy all files to the correct locations automatically.
 */

$results = [];

function writeFile(string $dest, string $src, array &$results): void {
    $dir = dirname($dest);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    if (copy($src, $dest)) {
        $results[] = ['ok', "✅ $dest"];
    } else {
        $results[] = ['err', "❌ Failed: $dest (check permissions)"];
    }
}

$base = __DIR__;

$files = [
    // [source inside this folder, destination relative to public_html]
    ['files/locale.php',           'includes/locale.php'],
    ['files/db.php',               'config/db.php'],
    ['files/header.php',           'includes/header.php'],
    ['files/currency.php',         'includes/currency.php'],
    ['files/rtl.css',              'assets/css/rtl.css'],
    ['files/localization.php',     'securerun/pages/localization.php'],
    ['files/layout.php',           'securerun/includes/layout.php'],
];

$ran = false;
if (isset($_POST['run'])) {
    $ran = true;
    foreach ($files as [$src, $dest]) {
        writeFile(__DIR__ . '/' . $dest, $base . '/' . $src, $results);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SokoHub — Localization Installer</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:system-ui,sans-serif;background:#0f172a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:white;border-radius:16px;padding:40px;max-width:600px;width:100%;box-shadow:0 25px 50px rgba(0,0,0,.4)}
h1{font-size:22px;font-weight:800;color:#0f172a;margin-bottom:6px}
.sub{color:#6b7280;font-size:14px;margin-bottom:28px}
.file-list{background:#f8fafc;border-radius:10px;padding:16px;margin-bottom:24px;font-size:13px;font-family:monospace;line-height:2.2}
.file-list span{color:#6b7280}
.btn{width:100%;padding:14px;background:#F97316;color:white;border:none;border-radius:10px;font-size:16px;font-weight:800;cursor:pointer;font-family:inherit}
.btn:hover{background:#ea580c}
.result{padding:8px 12px;border-radius:8px;margin-bottom:6px;font-size:13px;display:flex;align-items:center;gap:8px}
.ok{background:#f0fdf4;color:#166534}
.err{background:#fef2f2;color:#991b1b}
.done{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;margin-top:16px;text-align:center}
.done h2{color:#166534;font-size:16px;font-weight:800;margin-bottom:6px}
.done p{color:#4b5563;font-size:13px}
.warn{background:#fef3c7;border:1px solid #fcd34d;border-radius:10px;padding:14px;font-size:13px;color:#92400e;margin-bottom:20px;line-height:1.7}
</style>
</head>
<body>
<div class="card">
  <h1>🛒 SokoHub — Localization Update</h1>
  <p class="sub">This installer will copy 7 files to the correct locations in your public_html.</p>

  <?php if (!$ran): ?>
  <div class="warn">
    ⚠️ <strong>Before running:</strong><br>
    Make sure your server can write to these folders:<br>
    <code>includes/</code> &nbsp;·&nbsp; <code>config/</code> &nbsp;·&nbsp; <code>assets/css/</code> &nbsp;·&nbsp; <code>securerun/pages/</code> &nbsp;·&nbsp; <code>securerun/includes/</code>
  </div>
  <div class="file-list">
    <?php foreach ($files as [$src, $dest]): ?>
    <div>📄 <span>→</span> <?= htmlspecialchars($dest) ?></div>
    <?php endforeach; ?>
  </div>
  <form method="POST">
    <button class="btn" name="run" value="1">🚀 Run Installer</button>
  </form>

  <?php else: ?>
  <?php
  $errors = array_filter($results, fn($r) => $r[0] === 'err');
  foreach ($results as [$status, $msg]):
  ?>
  <div class="result <?= $status ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endforeach; ?>

  <?php if (empty($errors)): ?>
  <div class="done">
    <h2>✅ All files installed successfully!</h2>
    <p>Go to your <a href="securerun/" style="color:#F97316;font-weight:700">Admin Panel → Localization</a> to configure your settings.</p>
    <p style="margin-top:10px;color:#dc2626;font-weight:700">🔴 Delete this folder from your server after installation.</p>
  </div>
  <?php else: ?>
  <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;padding:14px;margin-top:16px;font-size:13px;color:#991b1b">
    ❌ Some files failed. Check folder permissions (chmod 755) and try again.
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
