<?php
/*
 * Gazette, a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

/**
 * The listing card and the listing gallery print photos with every size in srcset, and the lightbox
 * data carries the same. Renders the real views on stub core functions.
 * Usage:  php tests/photo-sizes.php
 */

$root = dirname(__DIR__);
$fail = [];

function osc_esc_html($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function __($s, $d = null) { return $s; }
function _e($s, $d = null) { echo $s; }
function storefront_icon($n, $s = 16, $c = '') { return ''; }
function storefront_excerpt($t) { return $t; }
function storefront_distance_search() { return false; }
function osc_item_title() { return 'Bike "x"'; }
function osc_premium_title() { return 'P'; }
function osc_item_url() { return '/i/1'; }
function osc_item_category() { return 'Cars'; }
function osc_item_city() { return 'Town'; }
function osc_item_region() { return ''; }
function osc_item_country() { return ''; }
function osc_item_pub_date() { return '2026-01-02 10:00:00'; }
function osc_format_date($d) { return $d; }
function osc_item_description() { return 'd'; }
function osc_item_is_premium() { return false; }
function osc_item_is_urgent() { return false; }
function osc_item_is_highlighted() { return false; }
function osc_price_enabled_at_items() { return false; }
function osc_images_enabled_at_items() { return true; }
function osc_has_item_resources() { return true; }
function osc_resource_image(array $a = array()): string
{
    $GLOBALS['calls'][] = $a;
    return '<img src="a.jpg" srcset="a-480.jpg 480w, a-960.jpg 960w" sizes="' . osc_esc_html($a['sizes'] ?? '') . '">';
}

$premium = false;
$GLOBALS['calls'] = [];
ob_start();
include "$root/common/ad.php";
$ad = ob_get_clean();
if (strpos($ad, 'srcset="a-480.jpg 480w, a-960.jpg 960w"') === false) {
    $fail[] = 'the card does not print the helper image';
}
if (empty($GLOBALS['calls'][0]['sizes'])) {
    $fail[] = 'the card gives no sizes hint';
}

$photos = [
    ['thumb' => '<img src="t.jpg">', 'large' => 'p.jpg', 'srcset' => 'p-480.jpg 480w, p-960.jpg 960w', 'width' => 960, 'height' => 720, 'full' => 'f.jpg', 'dl' => ''],
    ['thumb' => '<img src="t2.jpg">', 'large' => 'p2.jpg', 'srcset' => 'p2-480.jpg 480w', 'width' => 480, 'height' => 360, 'full' => 'f2.jpg', 'dl' => ''],
];
ob_start();
include "$root/common/item-gallery.php";
$html = ob_get_clean();
$doc = new DOMDocument();
@$doc->loadHTML('<?xml encoding="utf-8"?>' . $html);
$x = new DOMXPath($doc);
$stage = $x->query('//img[@data-gallery-stage]')->item(0);
$back = $x->query('//img[@data-gallery-backdrop]')->item(0);
$thumbs = $x->query('//button[@data-gallery-select]');
if (!$stage || $stage->getAttribute('srcset') !== $photos[0]['srcset'] || $stage->getAttribute('width') !== '960') {
    $fail[] = 'the stage should carry srcset and the real width';
}
if (!$back || $back->getAttribute('sizes') !== '64px') {
    $fail[] = 'the backdrop should ask for the smallest size';
}
if ($thumbs->length !== 2 || $thumbs->item(1)->getAttribute('data-srcset') !== 'p2-480.jpg 480w') {
    $fail[] = 'each thumb should carry its srcset for the swap';
}

$can_contact = false;
$is_owner = true;
ob_start();
include "$root/common/item-dialogs.php";
$dialogs = ob_get_clean();
if (!preg_match('~id="sf-gallery-data">(.*?)</script>~s', $dialogs, $m) || (json_decode($m[1], true)[1]['srcset'] ?? '') !== 'p2-480.jpg 480w') {
    $fail[] = 'the gallery data should carry srcset';
}

if (!preg_match('/^Requires Shopclass:\s*7\.3\.0\s*$/m', (string) file_get_contents("$root/index.php"))) {
    $fail[] = 'index.php should require Shopclass 7.3.0';
}

if ($fail) {
    fwrite(STDERR, "FAIL\n  " . implode("\n  ", $fail) . "\n");
    exit(1);
}
echo "ok\n";
