<?php
require_once __DIR__ . '/../includes/guard.php';
$pageTitle  = 'Localization';
$activePage = 'localization';

$currencies = [
    'KES'=>['name'=>'Kenyan Shilling',    'symbol'=>'KSh', 'decimals'=>0],
    'NGN'=>['name'=>'Nigerian Naira',      'symbol'=>'₦',   'decimals'=>2],
    'USD'=>['name'=>'US Dollar',           'symbol'=>'$',   'decimals'=>2],
    'GBP'=>['name'=>'British Pound',       'symbol'=>'£',   'decimals'=>2],
    'EUR'=>['name'=>'Euro',                'symbol'=>'€',   'decimals'=>2],
    'ZAR'=>['name'=>'South African Rand',  'symbol'=>'R',   'decimals'=>2],
    'GHS'=>['name'=>'Ghanaian Cedi',       'symbol'=>'₵',   'decimals'=>2],
    'TZS'=>['name'=>'Tanzanian Shilling',  'symbol'=>'TSh', 'decimals'=>0],
    'UGX'=>['name'=>'Ugandan Shilling',    'symbol'=>'USh', 'decimals'=>0],
    'RWF'=>['name'=>'Rwandan Franc',       'symbol'=>'Fr',  'decimals'=>0],
    'ETB'=>['name'=>'Ethiopian Birr',      'symbol'=>'Br',  'decimals'=>2],
    'ZMW'=>['name'=>'Zambian Kwacha',      'symbol'=>'ZK',  'decimals'=>2],
    'MWK'=>['name'=>'Malawian Kwacha',     'symbol'=>'MK',  'decimals'=>2],
    'EGP'=>['name'=>'Egyptian Pound',      'symbol'=>'E£',  'decimals'=>2],
    'MAD'=>['name'=>'Moroccan Dirham',     'symbol'=>'MAD', 'decimals'=>2],
    'INR'=>['name'=>'Indian Rupee',        'symbol'=>'₹',   'decimals'=>2],
    'PKR'=>['name'=>'Pakistani Rupee',     'symbol'=>'₨',   'decimals'=>0],
    'BDT'=>['name'=>'Bangladeshi Taka',    'symbol'=>'৳',   'decimals'=>2],
    'PHP'=>['name'=>'Philippine Peso',     'symbol'=>'₱',   'decimals'=>2],
    'IDR'=>['name'=>'Indonesian Rupiah',   'symbol'=>'Rp',  'decimals'=>0],
    'MYR'=>['name'=>'Malaysian Ringgit',   'symbol'=>'RM',  'decimals'=>2],
    'SGD'=>['name'=>'Singapore Dollar',    'symbol'=>'S$',  'decimals'=>2],
    'AED'=>['name'=>'UAE Dirham',          'symbol'=>'AED', 'decimals'=>2],
    'SAR'=>['name'=>'Saudi Riyal',         'symbol'=>'SAR', 'decimals'=>2],
    'BRL'=>['name'=>'Brazilian Real',      'symbol'=>'R$',  'decimals'=>2],
    'MXN'=>['name'=>'Mexican Peso',        'symbol'=>'MX$', 'decimals'=>2],
    'CAD'=>['name'=>'Canadian Dollar',     'symbol'=>'CA$', 'decimals'=>2],
    'AUD'=>['name'=>'Australian Dollar',   'symbol'=>'A$',  'decimals'=>2],
    'JPY'=>['name'=>'Japanese Yen',        'symbol'=>'¥',   'decimals'=>0],
    'CNY'=>['name'=>'Chinese Yuan',        'symbol'=>'¥',   'decimals'=>2],
    'CHF'=>['name'=>'Swiss Franc',         'symbol'=>'Fr',  'decimals'=>2],
    'SEK'=>['name'=>'Swedish Krona',       'symbol'=>'kr',  'decimals'=>2],
    'NOK'=>['name'=>'Norwegian Krone',     'symbol'=>'kr',  'decimals'=>2],
    'DKK'=>['name'=>'Danish Krone',        'symbol'=>'kr',  'decimals'=>2],
    'Custom'=>['name'=>'Custom Currency',  'symbol'=>'',    'decimals'=>2],
];

$languages = [
    'en'=>'🇬🇧 English','fr'=>'🇫🇷 French','es'=>'🇪🇸 Spanish','pt'=>'🇧🇷 Portuguese',
    'ar'=>'🇸🇦 Arabic (RTL)','sw'=>'🇰🇪 Swahili','ha'=>'🇳🇬 Hausa','yo'=>'🇳🇬 Yoruba',
    'ig'=>'🇳🇬 Igbo','am'=>'🇪🇹 Amharic','hi'=>'🇮🇳 Hindi','ur'=>'🇵🇰 Urdu (RTL)',
    'id'=>'🇮🇩 Indonesian','ms'=>'🇲🇾 Malay','tr'=>'🇹🇷 Turkish','de'=>'🇩🇪 German',
    'it'=>'🇮🇹 Italian','nl'=>'🇳🇱 Dutch','ru'=>'🇷🇺 Russian','zh'=>'🇨🇳 Chinese',
    'ja'=>'🇯🇵 Japanese','ko'=>'🇰🇷 Korean',
];
$rtlLangs  = ['ar','ur','he','fa','ku','ps'];
$timezones = DateTimeZone::listIdentifiers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['tab'] ?? 'currency';

    if ($tab === 'currency') {
        $code     = $_POST['currency_code'] ?? 'KES';
        $symbol   = trim($_POST['currency_symbol'] ?? ($currencies[$code]['symbol'] ?? $code));
        $decimals = (int)($_POST['currency_decimals'] ?? ($currencies[$code]['decimals'] ?? 2));
        setSetting($pdo,'currency_code',         $code);
        setSetting($pdo,'currency_symbol',        $symbol);
        setSetting($pdo,'base_currency_code',     $code);
        setSetting($pdo,'base_currency_symbol',   $symbol);
        setSetting($pdo,'currency_position',      $_POST['currency_position'] ?? 'before');
        setSetting($pdo,'currency_decimals',      (string)$decimals);
        setSetting($pdo,'base_currency_decimals', (string)$decimals);
        setSetting($pdo,'currency_separator',     $_POST['currency_separator'] ?? ',');
        setSetting($pdo,'decimal_point',          $_POST['decimal_point'] ?? '.');
        $_SESSION['flash_msg']  = '💰 Currency updated to '.$symbol.' — all prices now reflect this.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'region') {
        $lang = $_POST['language'] ?? 'en';
        setSetting($pdo,'country_name',     trim($_POST['country_name'] ?? ''));
        setSetting($pdo,'country_code',     strtoupper(trim($_POST['country_code'] ?? '')));
        setSetting($pdo,'timezone',         $_POST['timezone'] ?? 'UTC');
        setSetting($pdo,'language',         $lang);
        setSetting($pdo,'phone_code',       trim($_POST['phone_code'] ?? ''));
        setSetting($pdo,'business_name',    trim($_POST['business_name'] ?? ''));
        setSetting($pdo,'business_address', trim($_POST['business_address'] ?? ''));
        setSetting($pdo,'rtl_suggested',    in_array($lang,$rtlLangs) ? '1' : '0');
        $_SESSION['flash_msg']  = '🌍 Region settings saved.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'format') {
        setSetting($pdo,'date_format',    $_POST['date_format']    ?? 'd M Y');
        setSetting($pdo,'time_format',    $_POST['time_format']    ?? '24');
        setSetting($pdo,'weight_unit',    $_POST['weight_unit']    ?? 'kg');
        setSetting($pdo,'dimension_unit', $_POST['dimension_unit'] ?? 'cm');
        setSetting($pdo,'rtl_enabled',    isset($_POST['rtl_enabled']) ? '1' : '0');
        $_SESSION['flash_msg']  = '📐 Format & layout settings saved site-wide.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'tax') {
        setSetting($pdo,'tax_name',      trim($_POST['tax_name']   ?? 'VAT'));
        setSetting($pdo,'vat_rate',      trim($_POST['vat_rate']   ?? '0'));
        setSetting($pdo,'tax_number',    trim($_POST['tax_number'] ?? ''));
        setSetting($pdo,'tax_inclusive', isset($_POST['tax_inclusive']) ? '1' : '0');
        $_SESSION['flash_msg']  = '🧾 Tax settings saved.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'cities') {
        $raw    = $_POST['service_cities_text'] ?? '';
        $cities = array_values(array_filter(array_map('trim', explode("\n", $raw))));
        setSetting($pdo,'service_cities', json_encode($cities, JSON_UNESCAPED_UNICODE));
        $_SESSION['flash_msg']  = '📍 '.count($cities).' cities/areas saved.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'delivery') {
        $names=$_POST['zone_name']??[]; $fees=$_POST['zone_fee']??[];
        $mnd=$_POST['zone_min_days']??[]; $mxd=$_POST['zone_max_days']??[];
        $zones=[];
        foreach($names as $i=>$name){
            if(trim($name)==='') continue;
            $zones[]=['name'=>trim($name),'fee'=>(float)($fees[$i]??0),'min_days'=>(int)($mnd[$i]??1),'max_days'=>(int)($mxd[$i]??3)];
        }
        setSetting($pdo,'delivery_zones',          json_encode($zones,JSON_UNESCAPED_UNICODE));
        setSetting($pdo,'free_delivery_threshold', trim($_POST['free_delivery_threshold']??'0'));
        setSetting($pdo,'delivery_fee_note',       trim($_POST['delivery_fee_note']??''));
        $_SESSION['flash_msg']  = '🚚 '.count($zones).' delivery zones saved.';
        $_SESSION['flash_type'] = 'success';
    }

    if ($tab === 'payment') {
        $current = json_decode(getSetting($pdo,'payment_methods','{}'),true) ?: [];
        foreach(['mpesa','card','bank','cod','crypto'] as $m){
            if(!isset($current[$m])) $current[$m]=[];
            $current[$m]['enabled']     = isset($_POST['pm_'.$m.'_enabled']);
            $current[$m]['label']       = trim($_POST['pm_'.$m.'_label']  ?? ucfirst($m));
            $current[$m]['icon']        = trim($_POST['pm_'.$m.'_icon']   ?? '💳');
            $current[$m]['description'] = trim($_POST['pm_'.$m.'_desc']   ?? '');
            if($m==='mpesa'){ $current[$m]['paybill']=trim($_POST['mpesa_paybill']??''); $current[$m]['till']=trim($_POST['mpesa_till']??''); $current[$m]['account']=trim($_POST['mpesa_account']??''); }
            if($m==='bank'){  $current[$m]['bank_name']=trim($_POST['bank_name']??''); $current[$m]['account_name']=trim($_POST['bank_acc_name']??''); $current[$m]['account_no']=trim($_POST['bank_acc_no']??''); $current[$m]['swift']=trim($_POST['bank_swift']??''); }
        }
        setSetting($pdo,'payment_methods',json_encode($current,JSON_UNESCAPED_UNICODE));
        $_SESSION['flash_msg']  = '💳 Payment methods saved.';
        $_SESSION['flash_type'] = 'success';
    }

    header('Location: '.$self.'?tab='.$tab); exit;
}

$flash     = $_SESSION['flash_msg']  ?? ''; unset($_SESSION['flash_msg']);
$flashType = $_SESSION['flash_type'] ?? 'success'; unset($_SESSION['flash_type']);
$activeTab = $_GET['tab'] ?? 'currency';
$s       = fn($k,$d='') => getSetting($pdo,$k,$d);
$zones   = json_decode($s('delivery_zones','[]'),true) ?: [];
$cities  = json_decode($s('service_cities','[]'),true)  ?: [];
$pmethods= json_decode($s('payment_methods','{}'),true) ?: [];
$curCode = $s('currency_code','KES');

$dateFormats = [
    'd M Y'   => date('d M Y'),
    'd/m/Y'   => date('d/m/Y'),
    'm/d/Y'   => date('m/d/Y'),
    'Y-m-d'   => date('Y-m-d'),
    'D, d M Y'=> date('D, d M Y'),
    'F j, Y'  => date('F j, Y'),
    'j F Y'   => date('j F Y'),
];

require_once __DIR__ . '/../includes/layout.php';
?>

<?php if($flash): ?>
<div class="alert alert-<?= $flashType==='success'?'success':'error' ?>" style="margin-bottom:16px"><?= sanitize($flash) ?></div>
<?php endif; ?>

<!-- Tab Nav -->
<div style="display:flex;flex-wrap:wrap;background:white;border-radius:var(--radius-lg);box-shadow:var(--shadow);overflow:hidden;margin-bottom:20px">
<?php
$tabs=['currency'=>'💰 Currency','region'=>'🌍 Region','format'=>'📐 Format & Units','tax'=>'🧾 Tax','cities'=>'📍 Cities','delivery'=>'🚚 Delivery','payment'=>'💳 Payment'];
foreach($tabs as $k=>$label):$act=$activeTab===$k;?>
<a href="<?=$self?>?tab=<?=$k?>" style="padding:13px 16px;font-size:13px;font-weight:700;white-space:nowrap;text-decoration:none;color:<?=$act?'var(--orange)':'var(--gray-600)'?>;border-bottom:3px solid <?=$act?'var(--orange)':'transparent'?>;background:<?=$act?'var(--orange-pale)':'white'?>"><?=$label?></a>
<?php endforeach; ?>
</div>

<!-- ══ CURRENCY ══ -->
<?php if($activeTab==='currency'): ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
<div class="admin-card">
<div class="card-header"><span class="card-title">💰 Currency Settings</span></div>
<div class="card-body">
<div style="background:var(--orange-pale);border-radius:var(--radius);padding:12px 14px;margin-bottom:18px;font-size:13px;color:var(--orange-dark)">
⚡ Changes take effect <strong>immediately site-wide</strong> — all product prices, order totals, delivery fees, and invoices update instantly.
</div>
<form method="POST">
<input type="hidden" name="tab" value="currency">
<div class="form-group">
  <label>Currency</label>
  <select class="form-control" name="currency_code" id="cur_select" onchange="onCurChange(this)">
    <?php foreach($currencies as $code=>$info): ?>
    <option value="<?=$code?>" data-symbol="<?=htmlspecialchars($info['symbol'])?>" data-decimals="<?=$info['decimals']?>" <?=$curCode===$code?'selected':''?>><?=$code?> — <?=$info['name']?> (<?=$info['symbol']?>)</option>
    <?php endforeach; ?>
  </select>
  <div class="form-hint">All prices are stored in this base currency. Multi-currency conversion is in the Currency page.</div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
  <div class="form-group"><label>Symbol</label><input class="form-control" type="text" name="currency_symbol" id="cur_symbol" value="<?=sanitize($s('currency_symbol','KES'))?>" placeholder="KES"><div class="form-hint">e.g. KSh, $, £, ₦, €</div></div>
  <div class="form-group"><label>Symbol Position</label><select class="form-control" name="currency_position" id="cur_pos" onchange="updatePreview()"><option value="before" <?=$s('currency_position','before')==='before'?'selected':''?>>Before — KES 1,500</option><option value="after" <?=$s('currency_position','before')==='after'?'selected':''?>>After — 1,500 KES</option></select></div>
  <div class="form-group"><label>Decimal Places</label><select class="form-control" name="currency_decimals" id="cur_decimals" onchange="updatePreview()"><option value="0" <?=$s('currency_decimals','0')==='0'?'selected':''?>>0 — No decimals (1,500)</option><option value="2" <?=$s('currency_decimals','0')==='2'?'selected':''?>>2 — Cents (1,500.00)</option></select></div>
  <div class="form-group"><label>Thousands Separator</label><select class="form-control" name="currency_separator" id="cur_sep" onchange="updatePreview()"><option value="," <?=$s('currency_separator',',')===',' ?'selected':''?>>, comma (1,500)</option><option value="." <?=$s('currency_separator',',')==='.'?'selected':''?>>. period (1.500)</option><option value=" " <?=$s('currency_separator',',' )===' '?'selected':''?>>  space (1 500)</option><option value="" <?=$s('currency_separator','')===''?'selected':''?>>None (1500)</option></select></div>
  <div class="form-group"><label>Decimal Point</label><select class="form-control" name="decimal_point" id="cur_dec" onchange="updatePreview()"><option value="." <?=$s('decimal_point','.')==='.'?'selected':''?>>. period (1,500.00)</option><option value="," <?=$s('decimal_point',',')===',' ?'selected':''?>>, comma (1.500,00)</option></select></div>
</div>
<button type="submit" class="btn btn-primary" style="padding:11px 28px;margin-top:4px">💾 Save Currency</button>
</form></div></div>

<div style="position:sticky;top:80px">
<div class="admin-card"><div class="card-header"><span class="card-title">👁 Live Preview</span></div>
<div class="card-body">
<div style="font-size:12px;color:var(--gray-400);margin-bottom:10px">How prices appear everywhere on the site</div>
<?php foreach([99=>'Small (99)',1500=>'Product (1,500)',125000=>'Order (125,000)'] as $amt=>$lbl): ?>
<div style="background:var(--gray-50);border-radius:var(--radius);padding:12px;margin-bottom:8px">
  <div style="font-size:10px;color:var(--gray-400);margin-bottom:4px"><?=$lbl?></div>
  <div id="prev<?=$amt?>" style="font-size:20px;font-weight:900;color:var(--orange-dark)"><?=formatPrice($pdo,$amt)?></div>
</div>
<?php endforeach; ?>
<hr style="border:none;border-top:1px solid var(--gray-200);margin:12px 0">
<div style="font-size:12px;line-height:2.2;color:var(--gray-600)">Code: <strong><?=sanitize($s('currency_code','KES'))?></strong><br>Symbol: <strong><?=sanitize($s('currency_symbol','KES'))?></strong><br>Position: <strong><?=$s('currency_position','before')==='before'?'Before':'After'?></strong><br>Decimals: <strong><?=$s('currency_decimals','0')?></strong></div>
</div></div></div></div>
<script>
var curData=<?=json_encode($currencies)?>;
function fmt(n,sym,pos,dec,sep,dch){var f=parseFloat(n).toFixed(parseInt(dec)||0);var p=f.split('.');if(sep!=='')p[0]=p[0].replace(/\B(?=(\d{3})+(?!\d))/g,sep);var num=dec>0?p[0]+dch+(p[1]||'00'):p[0];return pos==='after'?num+' '+sym:sym+' '+num;}
function updatePreview(){var sym=document.getElementById('cur_symbol').value||'?';var pos=document.getElementById('cur_pos').value;var dec=document.getElementById('cur_decimals').value;var sep=document.getElementById('cur_sep').value;var dch=document.getElementById('cur_dec').value;[99,1500,125000].forEach(function(a){document.getElementById('prev'+a).textContent=fmt(a,sym,pos,dec,sep,dch);});}
function onCurChange(sel){var info=curData[sel.value]||{};if(info.symbol)document.getElementById('cur_symbol').value=info.symbol;if(info.decimals!==undefined)document.getElementById('cur_decimals').value=info.decimals;updatePreview();}
document.getElementById('cur_symbol').addEventListener('input',updatePreview);
</script>

<!-- ══ REGION ══ -->
<?php elseif($activeTab==='region'): ?>
<div class="admin-card"><div class="card-header"><span class="card-title">🌍 Region & Business Settings</span></div>
<div class="card-body" style="max-width:760px">
<form method="POST"><input type="hidden" name="tab" value="region">
<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin-bottom:14px">🌍 Country & Language</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
  <div class="form-group"><label>Country Name</label><input class="form-control" type="text" name="country_name" value="<?=sanitize($s('country_name',''))?>" placeholder="e.g. Kenya, Nigeria, India"><div class="form-hint">Shown on checkout, invoices, and footer</div></div>
  <div class="form-group"><label>Country Code (2 letters)</label><input class="form-control" type="text" name="country_code" maxlength="2" value="<?=sanitize($s('country_code',''))?>" placeholder="KE, NG, IN, US"><div class="form-hint">ISO 3166-1 alpha-2</div></div>
  <div class="form-group"><label>Phone Code</label><input class="form-control" type="text" name="phone_code" value="<?=sanitize($s('phone_code',''))?>" placeholder="+254, +234, +91"><div class="form-hint">Hint shown in phone number fields</div></div>
  <div class="form-group"><label>Site Language</label><select class="form-control" name="language" id="lang_sel" onchange="onLangChange(this)"><?php foreach($languages as $lc=>$ln): ?><option value="<?=$lc?>" data-rtl="<?=in_array($lc,$rtlLangs)?'1':'0'?>" <?=$s('language','en')===$lc?'selected':''?>><?=$ln?></option><?php endforeach; ?></select><div class="form-hint">Sets HTML <code>lang</code> attribute for SEO &amp; accessibility</div></div>
  <div class="form-group" style="grid-column:1/-1"><label>Timezone</label><select class="form-control" name="timezone"><?php foreach($timezones as $tz): ?><option value="<?=$tz?>" <?=$s('timezone','Africa/Nairobi')===$tz?'selected':''?>><?=$tz?></option><?php endforeach; ?></select><div class="form-hint">All order timestamps, date displays, and scheduled tasks use this timezone</div></div>
</div>
<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin:20px 0 14px">🏢 Business Info</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
  <div class="form-group"><label>Legal Business Name</label><input class="form-control" type="text" name="business_name" value="<?=sanitize($s('business_name',''))?>" placeholder="Your registered company name"><div class="form-hint">Appears on invoices and receipts</div></div>
  <div class="form-group" style="grid-column:1/-1"><label>Business Address</label><input class="form-control" type="text" name="business_address" value="<?=sanitize($s('business_address',''))?>" placeholder="Full registered address"></div>
</div>
<div id="rtl_tip" style="display:none;background:#fef3c7;border:1px solid #f59e0b;border-radius:var(--radius);padding:12px 14px;margin-top:12px;font-size:13px">💡 <strong>Tip:</strong> The selected language is RTL. Go to <a href="<?=$self?>?tab=format" style="color:var(--orange);font-weight:700">Format &amp; Units → Enable RTL Layout</a> to flip the site direction.</div>
<button type="submit" class="btn btn-primary" style="padding:11px 28px;margin-top:16px">💾 Save Region Settings</button>
</form></div></div>
<script>
var rtlL=<?=json_encode($rtlLangs)?>;
function onLangChange(s){document.getElementById('rtl_tip').style.display=s.options[s.selectedIndex].dataset.rtl==='1'?'block':'none';}
onLangChange(document.getElementById('lang_sel'));
</script>

<!-- ══ FORMAT & UNITS ══ -->
<?php elseif($activeTab==='format'): ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
<div class="admin-card"><div class="card-header"><span class="card-title">📐 Format & Units</span></div>
<div class="card-body">
<form method="POST" id="fmt_form"><input type="hidden" name="tab" value="format">

<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin-bottom:14px">📅 Date Format</h3>
<div class="form-group">
  <label>Date Display Format</label>
  <select class="form-control" name="date_format" id="date_fmt" onchange="updateFmtPreview()">
    <?php foreach($dateFormats as $fmt=>$ex): ?><option value="<?=$fmt?>" <?=$s('date_format','d M Y')===$fmt?'selected':''?>><?=$ex?></option><?php endforeach; ?>
  </select>
  <div class="form-hint">Used on order dates, blog posts, reviews, invoices — everywhere a date shows</div>
</div>

<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin:20px 0 14px">🕐 Time Format</h3>
<div class="form-group">
  <div style="display:flex;gap:12px">
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;padding:10px 16px;border:2px solid <?=$s('time_format','24')==='24'?'var(--orange)':'var(--gray-200)'?>;border-radius:var(--radius);flex:1" id="lbl24">
      <input type="radio" name="time_format" value="24" <?=$s('time_format','24')==='24'?'checked':''?> onchange="updateFmtPreview();document.getElementById('lbl24').style.borderColor='var(--orange)';document.getElementById('lbl12').style.borderColor='var(--gray-200)'">
      <div><strong>24-hour</strong><br><span style="font-size:12px;color:var(--gray-400)">14:30, 09:00</span></div>
    </label>
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;padding:10px 16px;border:2px solid <?=$s('time_format','24')==='12'?'var(--orange)':'var(--gray-200)'?>;border-radius:var(--radius);flex:1" id="lbl12">
      <input type="radio" name="time_format" value="12" <?=$s('time_format','24')==='12'?'checked':''?> onchange="updateFmtPreview();document.getElementById('lbl12').style.borderColor='var(--orange)';document.getElementById('lbl24').style.borderColor='var(--gray-200)'">
      <div><strong>12-hour</strong><br><span style="font-size:12px;color:var(--gray-400)">2:30 PM, 9:00 AM</span></div>
    </label>
  </div>
</div>

<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin:20px 0 14px">⚖️ Units</h3>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
  <div class="form-group"><label>Weight Unit</label><select class="form-control" name="weight_unit"><?php foreach(['kg'=>'Kilogram (kg)','lb'=>'Pound (lb)','g'=>'Gram (g)','oz'=>'Ounce (oz)'] as $v=>$l): ?><option value="<?=$v?>" <?=$s('weight_unit','kg')===$v?'selected':''?>><?=$l?></option><?php endforeach; ?></select><div class="form-hint">Shown on product shipping specs</div></div>
  <div class="form-group"><label>Dimension Unit</label><select class="form-control" name="dimension_unit"><?php foreach(['cm'=>'Centimetre (cm)','in'=>'Inch (in)','m'=>'Metre (m)','mm'=>'Millimetre (mm)'] as $v=>$l): ?><option value="<?=$v?>" <?=$s('dimension_unit','cm')===$v?'selected':''?>><?=$l?></option><?php endforeach; ?></select><div class="form-hint">Used for product L × W × H</div></div>
</div>

<h3 style="font-size:13px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin:20px 0 14px">↔️ Layout Direction</h3>
<div style="background:<?=$s('rtl_enabled','0')==='1'?'var(--orange-pale)':'var(--gray-50)'?>;border:2px solid <?=$s('rtl_enabled','0')==='1'?'var(--orange)':'var(--gray-200)'?>;border-radius:var(--radius-lg);padding:16px" id="rtl_box">
  <label style="display:flex;align-items:flex-start;gap:14px;cursor:pointer">
    <input type="checkbox" name="rtl_enabled" value="1" <?=$s('rtl_enabled','0')==='1'?'checked':''?> style="width:20px;height:20px;margin-top:2px;accent-color:var(--orange);flex-shrink:0" onchange="var b=document.getElementById('rtl_box');b.style.borderColor=this.checked?'var(--orange)':'var(--gray-200)';b.style.background=this.checked?'var(--orange-pale)':'var(--gray-50)'">
    <div>
      <div style="font-weight:800;font-size:15px">Enable RTL (Right-to-Left) Layout</div>
      <div style="font-size:13px;color:var(--gray-500);margin-top:4px;line-height:1.6">Flips the entire site layout for Arabic, Hebrew, Urdu, Persian and other RTL languages. Loads <code>assets/css/rtl.css</code> which mirrors navigation, forms, product cards, and the admin sidebar automatically.</div>
      <?php if($s('rtl_enabled','0')==='1'): ?><div style="margin-top:8px;font-size:12px;background:var(--orange);color:white;padding:3px 10px;border-radius:20px;display:inline-block;font-weight:700">✓ Currently Active</div><?php endif; ?>
    </div>
  </label>
</div>
<button type="submit" class="btn btn-primary" style="padding:11px 28px;margin-top:20px">💾 Save Format & Units</button>
</form></div></div>

<div style="position:sticky;top:80px">
<div class="admin-card"><div class="card-header"><span class="card-title">👁 Live Preview</span></div>
<div class="card-body">
<div style="font-size:12px;color:var(--gray-400);margin-bottom:12px">How dates & times appear across the site</div>
<div style="background:var(--gray-50);border-radius:var(--radius);padding:12px;margin-bottom:8px"><div style="font-size:10px;color:var(--gray-400);margin-bottom:4px">ORDER DATE</div><div id="pd" style="font-size:16px;font-weight:700"><?=fmtDate(date('Y-m-d H:i:s'))?></div></div>
<div style="background:var(--gray-50);border-radius:var(--radius);padding:12px;margin-bottom:8px"><div style="font-size:10px;color:var(--gray-400);margin-bottom:4px">DATE + TIME</div><div id="pdt" style="font-size:16px;font-weight:700"><?=fmtDateTime(date('Y-m-d H:i:s'))?></div></div>
<div style="background:var(--gray-50);border-radius:var(--radius);padding:12px;margin-bottom:8px"><div style="font-size:10px;color:var(--gray-400);margin-bottom:4px">TIME ONLY</div><div id="pt" style="font-size:16px;font-weight:700"><?=fmtTime(date('Y-m-d H:i:s'))?></div></div>
<hr style="border:none;border-top:1px solid var(--gray-200);margin:12px 0">
<div style="font-size:12px;line-height:2.2;color:var(--gray-600)">Timezone: <strong><?=sanitize($s('timezone','UTC'))?></strong><br>Weight: <strong><?=sanitize($s('weight_unit','kg'))?></strong><br>Dimensions: <strong><?=sanitize($s('dimension_unit','cm'))?></strong><br>RTL: <strong><?=$s('rtl_enabled','0')==='1'?'<span style="color:var(--orange)">Enabled</span>':'Disabled'?></strong></div>
</div></div></div></div>
<script>
var dfmts=<?=json_encode(array_keys($dateFormats))?>;var dexs=<?=json_encode(array_values($dateFormats))?>;
function updateFmtPreview(){
  var idx=document.getElementById('date_fmt').selectedIndex;
  var ex=dexs[idx]||'';
  var tf=document.querySelector('input[name="time_format"]:checked')?.value||'24';
  var now=new Date();var hh=String(now.getHours()).padStart(2,'0');var mm=String(now.getMinutes()).padStart(2,'0');
  var ts=tf==='12'?(now.getHours()%12||12)+':'+mm+' '+(now.getHours()<12?'AM':'PM'):hh+':'+mm;
  document.getElementById('pd').textContent=ex;
  document.getElementById('pdt').textContent=ex+', '+ts;
  document.getElementById('pt').textContent=ts;
}
</script>

<!-- ══ TAX ══ -->
<?php elseif($activeTab==='tax'): ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
<div class="admin-card"><div class="card-header"><span class="card-title">🧾 Tax Settings</span></div>
<div class="card-body">
<div style="background:var(--orange-pale);border-radius:var(--radius);padding:12px 14px;margin-bottom:18px;font-size:13px;color:var(--orange-dark)">⚡ Tax name and rate are applied <strong>globally</strong> — checkout totals, order summaries, invoices, and admin reports all use these values.</div>
<form method="POST"><input type="hidden" name="tab" value="tax">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
  <div class="form-group"><label>Tax Label</label><input class="form-control" type="text" name="tax_name" value="<?=sanitize($s('tax_name','VAT'))?>" placeholder="VAT, GST, Sales Tax, IVA..."><div class="form-hint">Shown next to the tax line on checkout & invoices</div></div>
  <div class="form-group"><label>Tax Rate (%)</label><input class="form-control" type="number" name="vat_rate" step="0.01" min="0" max="100" value="<?=sanitize($s('vat_rate','0'))?>" placeholder="0" id="tax_ri" oninput="updateTaxPrev()"><div class="form-hint">Set to 0 if you don't charge tax</div></div>
  <div class="form-group" style="grid-column:1/-1"><label>Tax / VAT Registration Number</label><input class="form-control" type="text" name="tax_number" value="<?=sanitize($s('tax_number',''))?>" placeholder="KRA PIN, VAT Reg. No., GST Number..."><div class="form-hint">Printed on invoices for legal compliance</div></div>
</div>
<div style="background:var(--gray-50);border-radius:var(--radius);padding:14px;margin-top:8px">
  <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
    <input type="checkbox" name="tax_inclusive" value="1" <?=$s('tax_inclusive','0')==='1'?'checked':''?> style="width:18px;height:18px;accent-color:var(--orange)">
    <div><strong>Prices are tax-inclusive</strong><div style="font-size:12px;color:var(--gray-500);margin-top:2px">Tick this if product prices already include tax. The tax line will show the included amount rather than adding it on top.</div></div>
  </label>
</div>
<button type="submit" class="btn btn-primary" style="padding:11px 28px;margin-top:18px">💾 Save Tax Settings</button>
</form></div></div>

<div style="position:sticky;top:80px">
<div class="admin-card"><div class="card-header"><span class="card-title">🧾 Checkout Preview</span></div>
<div class="card-body">
<div style="font-size:12px;color:var(--gray-400);margin-bottom:12px">Example order of <?=formatPrice($pdo,5000)?></div>
<div style="font-size:13px;line-height:2.4">
  <div style="display:flex;justify-content:space-between"><span>Subtotal</span><span><?=formatPrice($pdo,5000)?></span></div>
  <div style="display:flex;justify-content:space-between"><span>Delivery</span><span><?=formatPrice($pdo,200)?></span></div>
  <div style="display:flex;justify-content:space-between;color:var(--orange)" id="tax_row"><span id="tax_lbl"><?=sanitize($s('tax_name','VAT'))?> (<?=$s('vat_rate','0')?>%)</span><span id="tax_amt"><?=formatPrice($pdo,5000*((float)$s('vat_rate','0')/100))?></span></div>
  <div style="display:flex;justify-content:space-between;font-weight:800;font-size:16px;border-top:1px solid var(--gray-200);padding-top:8px;margin-top:4px"><span>Total</span><span id="tax_tot" style="color:var(--orange-dark)"><?=formatPrice($pdo,5200+5000*((float)$s('vat_rate','0')/100))?></span></div>
</div>
<hr style="border:none;border-top:1px solid var(--gray-200);margin:12px 0">
<div style="font-size:12px;line-height:2;color:var(--gray-600)">Tax name: <strong><?=sanitize($s('tax_name','VAT'))?></strong><br>Rate: <strong><?=$s('vat_rate','0')?>%</strong><br>Reg. No.: <strong><?=sanitize($s('tax_number','—') ?: '—')?></strong><br>Inclusive: <strong><?=$s('tax_inclusive','0')==='1'?'Yes':'No'?></strong></div>
</div></div></div></div>
<script>
function updateTaxPrev(){
  var r=parseFloat(document.getElementById('tax_ri').value)||0;
  var t=5000*(r/100);var sym='<?=addslashes(sanitize($s("currency_symbol","KES")))?>';var pos='<?=$s("currency_position","before")?>';
  var fmt=function(n){return pos==='after'?Math.round(n)+' '+sym:sym+' '+Math.round(n);};
  document.getElementById('tax_amt').textContent=fmt(t);
  document.getElementById('tax_tot').textContent=fmt(5200+t);
  document.getElementById('tax_row').style.display=r>0?'flex':'none';
}
</script>

<!-- ══ CITIES ══ -->
<?php elseif($activeTab==='cities'): ?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
<div class="admin-card"><div class="card-header"><span class="card-title">📍 Cities & Service Areas</span></div>
<div class="card-body">
<div style="background:var(--orange-pale);border-radius:var(--radius);padding:12px 14px;margin-bottom:16px;font-size:13px">These cities appear in the <strong>checkout city dropdown</strong>, <strong>vendor registration</strong>, and <strong>store settings</strong>. Add every city, town, or area you serve — one per line.</div>
<form method="POST"><input type="hidden" name="tab" value="cities">
<div class="form-group"><label>Cities / Areas (one per line)</label><textarea class="form-control" name="service_cities_text" rows="22" style="font-family:monospace;font-size:13px;line-height:1.9" placeholder="Nairobi&#10;Mombasa&#10;Kisumu&#10;Nakuru..."><?=implode("\n",$cities)?></textarea><div class="form-hint">Currently <?=count($cities)?> cities/areas configured</div></div>
<button type="submit" class="btn btn-primary" style="padding:11px 28px">💾 Save Cities</button>
</form></div></div>
<div class="admin-card" style="position:sticky;top:80px"><div class="card-header"><span class="card-title">📋 Current List (<?=count($cities)?>)</span></div>
<div class="card-body" style="max-height:520px;overflow-y:auto">
<?php foreach($cities as $c): ?><div style="padding:6px 10px;background:var(--gray-50);border-radius:6px;margin-bottom:6px;font-size:13px;display:flex;align-items:center;gap:8px"><span>📍</span> <?=sanitize($c)?></div><?php endforeach; ?>
<?php if(empty($cities)): ?><div style="color:var(--gray-400);font-size:13px;text-align:center;padding:20px">No cities configured yet</div><?php endif; ?>
</div></div></div>

<!-- ══ DELIVERY ══ -->
<?php elseif($activeTab==='delivery'): ?>
<div class="admin-card"><div class="card-header"><span class="card-title">🚚 Delivery Zones & Fees</span></div>
<div class="card-body">
<div style="background:var(--orange-pale);border-radius:var(--radius);padding:12px 14px;margin-bottom:20px;font-size:13px">Zones appear as a dropdown on checkout. The fee is added automatically. Set fee to 0 for free delivery in that zone.</div>
<form method="POST"><input type="hidden" name="tab" value="delivery">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px">
  <div class="form-group"><label>Free Delivery Threshold (<?=sanitize($s('currency_code',''))?>)</label><input class="form-control" type="number" name="free_delivery_threshold" value="<?=sanitize($s('free_delivery_threshold','0'))?>" placeholder="0 = disabled"><div class="form-hint">Orders above this amount get free delivery. 0 = disabled.</div></div>
  <div class="form-group"><label>Free Delivery Message</label><input class="form-control" type="text" name="delivery_fee_note" value="<?=sanitize($s('delivery_fee_note','Free delivery on orders above'))?>"><div class="form-hint">Shown in cart when customer is close to threshold</div></div>
</div>
<div style="margin-bottom:12px;font-size:14px;font-weight:700">Delivery Zones</div>
<div style="background:white;border-radius:var(--radius);overflow:hidden;border:1px solid var(--gray-200)">
<table style="width:100%;border-collapse:collapse">
<thead style="background:var(--gray-50)"><tr>
  <th style="padding:10px 14px;text-align:left;font-size:12px;color:var(--gray-500);font-weight:700">Zone / Area Name</th>
  <th style="padding:10px 14px;text-align:left;font-size:12px;color:var(--gray-500);font-weight:700">Fee (<?=sanitize($s('currency_code',''))?>)</th>
  <th style="padding:10px 14px;text-align:left;font-size:12px;color:var(--gray-500);font-weight:700">Min Days</th>
  <th style="padding:10px 14px;text-align:left;font-size:12px;color:var(--gray-500);font-weight:700">Max Days</th>
  <th style="padding:10px 14px;width:40px"></th>
</tr></thead>
<tbody id="zb">
<?php while(count($zones)<5)$zones[]=['name'=>'','fee'=>0,'min_days'=>1,'max_days'=>3];foreach($zones as $z): ?>
<tr style="border-top:1px solid var(--gray-100)">
  <td style="padding:8px 14px"><input class="form-control" type="text" name="zone_name[]" value="<?=sanitize($z['name'])?>" placeholder="e.g. Nairobi CBD"></td>
  <td style="padding:8px 14px"><input class="form-control" type="number" name="zone_fee[]" value="<?=$z['fee']?>" placeholder="0" style="max-width:120px"></td>
  <td style="padding:8px 14px"><input class="form-control" type="number" name="zone_min_days[]" value="<?=$z['min_days']?>" placeholder="1" style="max-width:80px"></td>
  <td style="padding:8px 14px"><input class="form-control" type="number" name="zone_max_days[]" value="<?=$z['max_days']?>" placeholder="3" style="max-width:80px"></td>
  <td style="padding:8px"><button type="button" onclick="this.closest('tr').remove()" class="btn btn-danger btn-sm">✕</button></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<button type="button" onclick="addZ()" class="btn btn-gray btn-sm" style="margin-top:10px">+ Add Zone</button>
<div style="margin-top:20px"><button type="submit" class="btn btn-primary" style="padding:11px 28px">💾 Save Delivery Zones</button></div>
</form></div></div>
<script>
function addZ(){var t=document.getElementById('zb');var r=document.createElement('tr');r.style.borderTop='1px solid var(--gray-100)';r.innerHTML='<td style="padding:8px 14px"><input class="form-control" type="text" name="zone_name[]" placeholder="Zone name"></td><td style="padding:8px 14px"><input class="form-control" type="number" name="zone_fee[]" value="0" style="max-width:120px"></td><td style="padding:8px 14px"><input class="form-control" type="number" name="zone_min_days[]" value="1" style="max-width:80px"></td><td style="padding:8px 14px"><input class="form-control" type="number" name="zone_max_days[]" value="3" style="max-width:80px"></td><td style="padding:8px"><button type="button" onclick="this.closest(\'tr\').remove()" class="btn btn-danger btn-sm">✕</button></td>';t.appendChild(r);}
</script>

<!-- ══ PAYMENT ══ -->
<?php elseif($activeTab==='payment'): ?>
<div class="admin-card"><div class="card-header"><span class="card-title">💳 Manual Payment Methods</span></div>
<div class="card-body">
<div style="background:var(--orange-pale);border-radius:var(--radius);padding:12px 14px;margin-bottom:18px;font-size:13px">These are <strong>manual payment methods</strong> shown at checkout. For automated gateways (Flutterwave, M-Pesa STK Push, PayPal, etc.) go to ⚙️ <a href="<?=$SR?>/pages/payments.php" style="color:var(--orange);font-weight:700">Settings → Payments</a>.</div>
<form method="POST"><input type="hidden" name="tab" value="payment">
<?php
$dpm=['mpesa'=>['label'=>'M-Pesa / Mobile Money','icon'=>'📱','desc'=>'Pay via mobile money'],'card'=>['label'=>'Credit / Debit Card','icon'=>'💳','desc'=>'Visa, Mastercard, etc.'],'bank'=>['label'=>'Bank Transfer','icon'=>'🏦','desc'=>'Direct bank transfer'],'cod'=>['label'=>'Cash on Delivery','icon'=>'💵','desc'=>'Pay when you receive'],'crypto'=>['label'=>'Cryptocurrency','icon'=>'₿','desc'=>'Bitcoin, USDT, etc.']];
foreach($dpm as $mid=>$def): $pm=$pmethods[$mid]??[];?>
<div style="background:white;border:1.5px solid <?=!empty($pm['enabled'])?'var(--green)':'var(--gray-200)'?>;border-radius:var(--radius-lg);padding:18px;margin-bottom:14px">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:<?=!empty($pm['enabled'])?'16':'0'?>px">
    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;flex:1">
      <input type="checkbox" name="pm_<?=$mid?>_enabled" value="1" style="width:18px;height:18px;accent-color:var(--green);flex-shrink:0" <?=!empty($pm['enabled'])?'checked':''?> onchange="this.closest('div').style.borderColor=this.checked?'var(--green)':'var(--gray-200)';this.closest('div').querySelector('.pmb').style.display=this.checked?'grid':'none'">
      <div><div style="font-weight:800;font-size:15px"><?=$pm['icon']??$def['icon']?> <?=sanitize($pm['label']??$def['label'])?></div><div style="font-size:12px;color:var(--gray-400)"><?=!empty($pm['enabled'])?'✅ Enabled':'○ Disabled'?></div></div>
    </label>
  </div>
  <div class="pmb" style="display:<?=!empty($pm['enabled'])?'grid':'none'?>;grid-template-columns:1fr 1fr;gap:12px">
    <div class="form-group"><label style="font-size:12px">Display Label</label><input class="form-control" type="text" name="pm_<?=$mid?>_label" value="<?=sanitize($pm['label']??$def['label'])?>"></div>
    <div class="form-group"><label style="font-size:12px">Icon (emoji)</label><input class="form-control" type="text" name="pm_<?=$mid?>_icon" value="<?=sanitize($pm['icon']??$def['icon'])?>" style="max-width:80px"></div>
    <div class="form-group" style="grid-column:1/-1"><label style="font-size:12px">Customer Description</label><input class="form-control" type="text" name="pm_<?=$mid?>_desc" value="<?=sanitize($pm['desc']??$def['desc'])?>"></div>
    <?php if($mid==='mpesa'): ?>
    <div class="form-group"><label style="font-size:12px">Paybill Number</label><input class="form-control" type="text" name="mpesa_paybill" value="<?=sanitize($pm['paybill']??$s('mpesa_paybill',''))?>" placeholder="e.g. 400200"></div>
    <div class="form-group"><label style="font-size:12px">Till Number</label><input class="form-control" type="text" name="mpesa_till" value="<?=sanitize($pm['till']??'')?>" placeholder="e.g. 123456"></div>
    <div class="form-group" style="grid-column:1/-1"><label style="font-size:12px">Account Reference</label><input class="form-control" type="text" name="mpesa_account" value="<?=sanitize($pm['account']??'')?>" placeholder="Account name shown to customer"></div>
    <?php elseif($mid==='bank'): ?>
    <div class="form-group"><label style="font-size:12px">Bank Name</label><input class="form-control" type="text" name="bank_name" value="<?=sanitize($pm['bank_name']??'')?>" placeholder="e.g. KCB Bank"></div>
    <div class="form-group"><label style="font-size:12px">Account Name</label><input class="form-control" type="text" name="bank_acc_name" value="<?=sanitize($pm['account_name']??'')?>"></div>
    <div class="form-group"><label style="font-size:12px">Account Number</label><input class="form-control" type="text" name="bank_acc_no" value="<?=sanitize($pm['account_no']??'')?>"></div>
    <div class="form-group"><label style="font-size:12px">SWIFT / Sort Code</label><input class="form-control" type="text" name="bank_swift" value="<?=sanitize($pm['swift']??'')?>"></div>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>
<button type="submit" class="btn btn-primary" style="padding:11px 28px">💾 Save Payment Methods</button>
</form></div></div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/end.php'; ?>
