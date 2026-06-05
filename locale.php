<?php
/**
 * SokoHub Locale Engine
 * ─────────────────────────────────────────────────────────────────
 * Loaded automatically by config/db.php immediately after the PDO
 * connection is established and getSetting() is defined.
 *
 * Responsibilities:
 *  • Apply timezone              → affects ALL date() calls site-wide
 *  • fmtDate() / fmtDateTime()  → use admin-configured date format
 *  • taxName() / taxRate()      → single source of truth for VAT/GST
 *  • weightUnit() / dimUnit()   → for product shipping specs
 *  • isRTL() / htmlDir()        → RTL layout support
 *  • siteLanguage()             → HTML lang attribute
 *  • phoneCode() / countryName()→ checkout & registration hints
 *  • fmtNumber()                → locale-aware number formatting
 *  • timeAgo() override         → respects configured timezone
 * ─────────────────────────────────────────────────────────────────
 */

// ── 1. Apply Timezone ────────────────────────────────────────────────────────
//    Must happen first so ALL subsequent date() calls use the right zone.
$_locale_tz = getSetting($pdo, 'timezone', 'UTC');
if ($_locale_tz) {
    date_default_timezone_set($_locale_tz);
}

// ── 2. Date & Time Formatting ────────────────────────────────────────────────

/**
 * Format a DB datetime string using the admin-configured date format.
 * e.g. fmtDate('2025-03-15 10:30:00') → "15 Mar 2025"
 */
function fmtDate(string $datetime, string $fallback = '—'): string {
    global $pdo;
    if (!$datetime || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
        return $fallback;
    }
    $fmt = getSetting($pdo, 'date_format', 'd M Y');
    return date($fmt, strtotime($datetime));
}

/**
 * Format a DB datetime with both date and time.
 * e.g. fmtDateTime('2025-03-15 14:30:00') → "15 Mar 2025, 14:30"
 */
function fmtDateTime(string $datetime, string $fallback = '—'): string {
    global $pdo;
    if (!$datetime || $datetime === '0000-00-00 00:00:00') return $fallback;
    $dateFmt = getSetting($pdo, 'date_format', 'd M Y');
    $timeFmt = getSetting($pdo, 'time_format', '24') === '12' ? 'g:i A' : 'H:i';
    return date("{$dateFmt}, {$timeFmt}", strtotime($datetime));
}

/**
 * Format only the time portion.
 * e.g. fmtTime('2025-03-15 14:30:00') → "14:30" or "2:30 PM"
 */
function fmtTime(string $datetime, string $fallback = '—'): string {
    global $pdo;
    if (!$datetime) return $fallback;
    $timeFmt = getSetting($pdo, 'time_format', '24') === '12' ? 'g:i A' : 'H:i';
    return date($timeFmt, strtotime($datetime));
}

/**
 * Human-readable "time ago" — respects configured timezone.
 * Overrides the basic timeAgo() defined in db.php.
 */
function timeAgo(string $dt): string {
    global $pdo;
    if (!$dt) return '—';
    $diff = time() - strtotime($dt);
    if ($diff < 0)       return 'Just now';
    if ($diff < 60)      return 'Just now';
    if ($diff < 3600)    return floor($diff / 60) . 'm ago';
    if ($diff < 86400)   return floor($diff / 3600) . 'h ago';
    if ($diff < 604800)  return floor($diff / 86400) . 'd ago';
    return fmtDate($dt);
}

// ── 3. Tax Helpers ───────────────────────────────────────────────────────────

/**
 * Get the tax label configured by admin (VAT, GST, Sales Tax, etc.)
 */
function taxName(): string {
    global $pdo;
    return getSetting($pdo, 'tax_name', 'VAT') ?: 'VAT';
}

/**
 * Get tax rate as a float (e.g. 16.0 for 16%).
 */
function taxRate(): float {
    global $pdo;
    return (float) getSetting($pdo, 'vat_rate', '0');
}

/**
 * Whether tax is active (rate > 0).
 */
function taxEnabled(): bool {
    return taxRate() > 0;
}

/**
 * Calculate tax amount for a given subtotal.
 */
function calcTax(float $subtotal): float {
    return $subtotal * (taxRate() / 100);
}

// ── 4. Unit Helpers ──────────────────────────────────────────────────────────

/**
 * Weight unit: kg, lb, g, oz
 */
function weightUnit(): string {
    global $pdo;
    return getSetting($pdo, 'weight_unit', 'kg');
}

/**
 * Dimension unit: cm, in, m
 */
function dimUnit(): string {
    global $pdo;
    return getSetting($pdo, 'dimension_unit', 'cm');
}

// ── 5. Country & Contact ─────────────────────────────────────────────────────

function countryName(): string {
    global $pdo;
    return getSetting($pdo, 'country_name', '');
}

function countryCode(): string {
    global $pdo;
    return strtolower(getSetting($pdo, 'country_code', ''));
}

function phoneCode(): string {
    global $pdo;
    return getSetting($pdo, 'phone_code', '');
}

// ── 6. RTL & Language ────────────────────────────────────────────────────────

/**
 * True if admin has enabled right-to-left layout (Arabic, Hebrew, Urdu, etc.)
 */
function isRTL(): bool {
    global $pdo;
    return getSetting($pdo, 'rtl_enabled', '0') === '1';
}

/**
 * Returns 'rtl' or 'ltr' for use in <html dir="...">
 */
function htmlDir(): string {
    return isRTL() ? 'rtl' : 'ltr';
}

/**
 * The configured site language code (en, fr, ar, sw, etc.)
 */
function siteLanguage(): string {
    global $pdo;
    return getSetting($pdo, 'language', 'en') ?: 'en';
}

// ── 7. Number Formatting ─────────────────────────────────────────────────────

/**
 * Format a number using the locale's separator settings.
 * e.g. fmtNumber(1500000, 2) → "1,500,000.00"
 */
function fmtNumber(float $number, int $decimals = 0): string {
    global $pdo;
    $sep = getSetting($pdo, 'currency_separator', ',');
    $dec = getSetting($pdo, 'decimal_point', '.');
    return number_format($number, $decimals, $dec, $sep);
}
