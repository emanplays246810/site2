<?php
/**
 * SokoHub Multi-Currency Engine
 * - Admin sets base currency (all DB prices stored in base)
 * - Shoppers can switch display currency
 * - Exchange rates fetched from free API & cached in DB
 * - Works in both single-currency and multi-currency mode
 */

class Currency {

    private PDO    $pdo;
    private array  $settings = [];
    private array  $rates    = [];
    private string $base;
    private string $active;  // currently displayed currency

    // All supported currencies
    public static array $ALL = [
        'KES' => ['name'=>'Kenyan Shilling',    'symbol'=>'KES', 'decimals'=>0, 'flag'=>'🇰🇪'],
        'NGN' => ['name'=>'Nigerian Naira',      'symbol'=>'₦',   'decimals'=>2, 'flag'=>'🇳🇬'],
        'USD' => ['name'=>'US Dollar',           'symbol'=>'$',   'decimals'=>2, 'flag'=>'🇺🇸'],
        'GBP' => ['name'=>'British Pound',       'symbol'=>'£',   'decimals'=>2, 'flag'=>'🇬🇧'],
        'EUR' => ['name'=>'Euro',                'symbol'=>'€',   'decimals'=>2, 'flag'=>'🇪🇺'],
        'ZAR' => ['name'=>'South African Rand',  'symbol'=>'R',   'decimals'=>2, 'flag'=>'🇿🇦'],
        'GHS' => ['name'=>'Ghanaian Cedi',       'symbol'=>'₵',   'decimals'=>2, 'flag'=>'🇬🇭'],
        'TZS' => ['name'=>'Tanzanian Shilling',  'symbol'=>'TSh', 'decimals'=>0, 'flag'=>'🇹🇿'],
        'UGX' => ['name'=>'Ugandan Shilling',    'symbol'=>'USh', 'decimals'=>0, 'flag'=>'🇺🇬'],
        'RWF' => ['name'=>'Rwandan Franc',       'symbol'=>'Fr',  'decimals'=>0, 'flag'=>'🇷🇼'],
        'ETB' => ['name'=>'Ethiopian Birr',      'symbol'=>'Br',  'decimals'=>2, 'flag'=>'🇪🇹'],
        'ZMW' => ['name'=>'Zambian Kwacha',      'symbol'=>'ZK',  'decimals'=>2, 'flag'=>'🇿🇲'],
        'EGP' => ['name'=>'Egyptian Pound',      'symbol'=>'E£',  'decimals'=>2, 'flag'=>'🇪🇬'],
        'MAD' => ['name'=>'Moroccan Dirham',     'symbol'=>'MAD', 'decimals'=>2, 'flag'=>'🇲🇦'],
        'INR' => ['name'=>'Indian Rupee',        'symbol'=>'₹',   'decimals'=>2, 'flag'=>'🇮🇳'],
        'PKR' => ['name'=>'Pakistani Rupee',     'symbol'=>'₨',   'decimals'=>0, 'flag'=>'🇵🇰'],
        'BDT' => ['name'=>'Bangladeshi Taka',    'symbol'=>'৳',   'decimals'=>2, 'flag'=>'🇧🇩'],
        'PHP' => ['name'=>'Philippine Peso',     'symbol'=>'₱',   'decimals'=>2, 'flag'=>'🇵🇭'],
        'IDR' => ['name'=>'Indonesian Rupiah',   'symbol'=>'Rp',  'decimals'=>0, 'flag'=>'🇮🇩'],
        'MYR' => ['name'=>'Malaysian Ringgit',   'symbol'=>'RM',  'decimals'=>2, 'flag'=>'🇲🇾'],
        'SGD' => ['name'=>'Singapore Dollar',    'symbol'=>'S$',  'decimals'=>2, 'flag'=>'🇸🇬'],
        'AED' => ['name'=>'UAE Dirham',          'symbol'=>'AED', 'decimals'=>2, 'flag'=>'🇦🇪'],
        'SAR' => ['name'=>'Saudi Riyal',         'symbol'=>'SAR', 'decimals'=>2, 'flag'=>'🇸🇦'],
        'BRL' => ['name'=>'Brazilian Real',      'symbol'=>'R$',  'decimals'=>2, 'flag'=>'🇧🇷'],
        'MXN' => ['name'=>'Mexican Peso',        'symbol'=>'MX$', 'decimals'=>2, 'flag'=>'🇲🇽'],
        'CAD' => ['name'=>'Canadian Dollar',     'symbol'=>'CA$', 'decimals'=>2, 'flag'=>'🇨🇦'],
        'AUD' => ['name'=>'Australian Dollar',   'symbol'=>'A$',  'decimals'=>2, 'flag'=>'🇦🇺'],
        'JPY' => ['name'=>'Japanese Yen',        'symbol'=>'¥',   'decimals'=>0, 'flag'=>'🇯🇵'],
        'CNY' => ['name'=>'Chinese Yuan',        'symbol'=>'¥',   'decimals'=>2, 'flag'=>'🇨🇳'],
        'CHF' => ['name'=>'Swiss Franc',         'symbol'=>'Fr',  'decimals'=>2, 'flag'=>'🇨🇭'],
        'SEK' => ['name'=>'Swedish Krona',       'symbol'=>'kr',  'decimals'=>2, 'flag'=>'🇸🇪'],
        'NOK' => ['name'=>'Norwegian Krone',     'symbol'=>'kr',  'decimals'=>2, 'flag'=>'🇳🇴'],
        'DKK' => ['name'=>'Danish Krone',        'symbol'=>'kr',  'decimals'=>2, 'flag'=>'🇩🇰'],
        'ZWL' => ['name'=>'Zimbabwean Dollar',   'symbol'=>'Z$',  'decimals'=>2, 'flag'=>'🇿🇼'],
        'XOF' => ['name'=>'West African CFA',    'symbol'=>'CFA', 'decimals'=>0, 'flag'=>'🌍'],
        'XAF' => ['name'=>'Central African CFA', 'symbol'=>'CFA', 'decimals'=>0, 'flag'=>'🌍'],
    ];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        // Load all settings
        try {
            foreach ($pdo->query("SELECT setting_key,setting_value FROM settings")->fetchAll() as $r)
                $this->settings[$r['setting_key']] = $r['setting_value'];
        } catch (Exception $e) {}

        $this->base = $this->s('base_currency_code', $this->s('currency_code','KES'));

        // Determine active display currency
        $this->active = $this->resolveActiveCurrency();

        // Load cached rates
        $cached = json_decode($this->s('exchange_rates_cache','{}'), true) ?: [];
        $this->rates = $cached;
    }

    private function s(string $k, string $d = ''): string {
        return $this->settings[$k] ?? $d;
    }

    // ── Determine which currency to show ──
    private function resolveActiveCurrency(): string {
        // Multi-currency disabled → always use base
        if ($this->s('multicurrency_enabled','0') !== '1') {
            return $this->base;
        }

        // Check session override (user switched currency)
        if (!empty($_SESSION['currency'])) {
            return $_SESSION['currency'];
        }

        // Check cookie
        if (!empty($_COOKIE['sokohub_currency'])) {
            return $_COOKIE['sokohub_currency'];
        }

        // Auto-detect from IP (if enabled)
        if ($this->s('auto_detect_currency','0') === '1') {
            $detected = $this->detectCurrencyFromIP();
            if ($detected) return $detected;
        }

        return $this->base;
    }

    // ── Auto-detect currency from visitor IP ──
    private function detectCurrencyFromIP(): ?string {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if (!$ip || $ip === '127.0.0.1') return null;
        try {
            $ch = curl_init("https://ipapi.co/$ip/currency/");
            curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>3]);
            $code = strtoupper(trim(curl_exec($ch)));
            curl_close($ch);
            if (strlen($code) === 3 && isset(self::$ALL[$code])) return $code;
        } catch (Exception $e) {}
        return null;
    }

    // ── Fetch fresh rates from API ──
    public function refreshRates(): array {
        $provider = $this->s('exchange_rate_provider','free');
        $apiKey   = $this->s('exchange_rate_api','');
        $base     = $this->base;
        $rates    = [];

        try {
            if ($provider === 'exchangerate-api' && $apiKey) {
                // exchangerate-api.com (freemium, 1500 req/month free)
                $url  = "https://v6.exchangerate-api.com/v6/$apiKey/latest/$base";
                $data = json_decode(file_get_contents($url), true);
                if ($data['result'] === 'success') {
                    $rates = $data['conversion_rates'];
                }
            } elseif ($provider === 'openexchangerates' && $apiKey) {
                // openexchangerates.org (1000 req/month free, base=USD only on free plan)
                $url  = "https://openexchangerates.org/api/latest.json?app_id=$apiKey";
                $data = json_decode(file_get_contents($url), true);
                if (!empty($data['rates'])) {
                    // Convert to base currency
                    $usdToBase = $data['rates'][$base] ?? 1;
                    foreach ($data['rates'] as $code => $rateFromUsd) {
                        $rates[$code] = $rateFromUsd / $usdToBase;
                    }
                    $rates[$base] = 1.0;
                }
            } else {
                // Free fallback: exchangerate.host (no key needed)
                $url  = "https://api.exchangerate.host/latest?base=$base";
                $data = json_decode(@file_get_contents($url), true);
                if (!empty($data['rates'])) {
                    $rates = $data['rates'];
                } else {
                    // Second free fallback: frankfurter.app (EUR base, convert)
                    $url2 = "https://api.frankfurter.app/latest?from=$base";
                    $data2 = json_decode(@file_get_contents($url2), true);
                    if (!empty($data2['rates'])) {
                        $rates = $data2['rates'];
                        $rates[$base] = 1.0;
                    }
                }
            }
        } catch (Exception $e) {
            return ['success'=>false,'error'=>$e->getMessage()];
        }

        if (empty($rates)) {
            return ['success'=>false,'error'=>'No rates received from provider'];
        }

        // Cache in DB
        $rates[$base] = 1.0; // ensure base = 1
        $json = json_encode($rates);
        $this->pdo->prepare("INSERT INTO settings(setting_key,setting_value) VALUES('exchange_rates_cache',?) ON DUPLICATE KEY UPDATE setting_value=?")->execute([$json,$json]);
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare("INSERT INTO settings(setting_key,setting_value) VALUES('exchange_rates_updated',?) ON DUPLICATE KEY UPDATE setting_value=?")->execute([$now,$now]);
        $this->rates = $rates;
        return ['success'=>true,'count'=>count($rates),'updated'=>$now];
    }

    // ── Get exchange rate: base → target ──
    public function getRate(string $to): float {
        if ($to === $this->base) return 1.0;
        return (float)($this->rates[$to] ?? 1.0);
    }

    // ── Convert amount from base to target currency ──
    public function convert(float $amount, string $to = ''): float {
        $target = $to ?: $this->active;
        return $amount * $this->getRate($target);
    }

    // ── Format price in active display currency ──
    public function format(float $amountInBase, string $toCurrency = ''): string {
        $code = $toCurrency ?: $this->active;
        $info = self::$ALL[$code] ?? ['symbol'=>$code,'decimals'=>2];

        // Use admin-set symbol/position for base currency
        if ($code === $this->base) {
            $symbol   = $this->s('base_currency_symbol', $info['symbol']);
            $position = $this->s('base_currency_position', 'before');
            $decimals = (int)$this->s('base_currency_decimals', (string)$info['decimals']);
        } else {
            $symbol   = $info['symbol'];
            $position = 'before';
            $decimals = $info['decimals'];
        }

        $converted = $amountInBase * $this->getRate($code);
        $formatted = number_format($converted, $decimals, '.', ',');

        return $position === 'after'
            ? $formatted . ' ' . $symbol
            : $symbol . ' ' . $formatted;
    }

    // ── Format for ADMIN panel (always in base currency) ──
    public function formatBase(float $amount): string {
        return $this->format($amount, $this->base);
    }

    // Getters
    public function getBase(): string   { return $this->base; }
    public function getActive(): string { return $this->active; }
    public function isMulti(): bool     { return $this->s('multicurrency_enabled','0') === '1'; }
    public function getRates(): array   { return $this->rates; }
    public function getLastUpdated(): string { return $this->s('exchange_rates_updated','Never'); }

    public function getEnabledCurrencies(): array {
        $codes = json_decode($this->s('enabled_currencies','[]'), true) ?: [$this->base];
        $result = [];
        foreach ($codes as $code) {
            if (isset(self::$ALL[$code])) {
                $result[$code] = self::$ALL[$code];
                $result[$code]['rate'] = $this->getRate($code);
            }
        }
        return $result;
    }

    // ── Switch display currency (called via AJAX) ──
    public static function handleSwitch(): void {
        if (isset($_GET['set_currency'])) {
            $code = strtoupper(trim($_GET['set_currency']));
            if (isset(self::$ALL[$code])) {
                $_SESSION['currency'] = $code;
                setcookie('sokohub_currency', $code, time()+86400*30, '/');
            }
            // Redirect back
            $ref = $_SERVER['HTTP_REFERER'] ?? '/';
            header('Location: '.$ref);
            exit;
        }
    }

    // ── Currency switcher widget HTML ──
    public function switcherWidget(): string {
        if (!$this->isMulti()) return '';
        $enabled  = $this->getEnabledCurrencies();
        $active   = $this->active;
        $activeInfo = self::$ALL[$active] ?? ['symbol'=>$active,'flag'=>'🌍'];

        $html  = '<div class="currency-switcher" style="position:relative;display:inline-block">';
        $html .= '<button class="currency-btn" onclick="toggleCurrencyDropdown()" style="background:rgba(255,255,255,.15);border:none;color:white;padding:7px 12px;border-radius:8px;font-weight:700;font-size:12px;cursor:pointer;display:flex;align-items:center;gap:5px;font-family:inherit">';
        $html .= $activeInfo['flag'].' '.$active.' <span style="opacity:.7">▾</span></button>';
        $html .= '<div id="currency_dropdown" style="display:none;position:absolute;right:0;top:calc(100%+6px);background:white;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.15);min-width:200px;z-index:999;overflow:hidden">';
        foreach ($enabled as $code => $info) {
            $isActive = $code === $active;
            $rateText = $code !== $this->base ? ('1 '.$this->base.' = '.$info['rate'].' '.$code) : 'Base currency';
            $html .= '<a href="'.SITE_URL.'/pages/set-currency.php?code='.$code.'"
                style="display:flex;align-items:center;gap:10px;padding:10px 14px;text-decoration:none;
                       background:'.($isActive?'var(--orange-pale)':'white').';
                       color:'.($isActive?'var(--orange)':'#374151').'">';
            $html .= '<span style="font-size:18px">'.$info['flag'].'</span>';
            $html .= '<div style="flex:1"><div style="font-weight:700;font-size:13px">'.$code.'</div>';
            $html .= '<div style="font-size:10px;color:#9ca3af">'.$rateText.'</div></div>';
            if ($isActive) $html .= '<span style="color:var(--orange);font-size:14px">✓</span>';
            $html .= '</a>';
        }
        $html .= '</div></div>';
        $html .= '<script>function toggleCurrencyDropdown(){var d=document.getElementById("currency_dropdown");d.style.display=d.style.display==="none"?"block":"none";}</script>';
        $html .= '<script>document.addEventListener("click",function(e){if(!e.target.closest(".currency-switcher")){var d=document.getElementById("currency_dropdown");if(d)d.style.display="none";}});</script>';
        return $html;
    }
}

// ── Bootstrap: create global $currency instance and fp() shorthand ──
global $currency;
$currency = new Currency($pdo);

// Handle currency switch redirect
Currency::handleSwitch();

// Override fp() to use Currency engine
if (!function_exists('fp')) {
    function fp(float $amount): string {
        global $currency;
        return $currency ? $currency->format($amount) : number_format($amount, 0);
    }
}

// Admin always sees base currency
if (!function_exists('fpBase')) {
    function fpBase(float $amount): string {
        global $currency;
        return $currency ? $currency->formatBase($amount) : number_format($amount, 0);
    }
}

// Format in specific currency
if (!function_exists('fpIn')) {
    function fpIn(float $amount, string $code): string {
        global $currency;
        return $currency ? $currency->format($amount, $code) : number_format($amount, 0);
    }
}
