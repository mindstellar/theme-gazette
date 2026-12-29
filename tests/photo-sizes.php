<?php
/*
 * Gazette, a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

/**
 * The listing card, the listing gallery and the photo viewer print core's photo sizes, and the viewer's
 * script data carries the same. Runs the real views on real Shopclass core, with no database.
 * Usage:  SHOPCLASS_CORE=/path/to/shopclass/ php tests/photo-sizes.php
 */

$core = rtrim((string) (getenv('SHOPCLASS_CORE') ?: dirname(__DIR__, 2) . '/shopclass'), '/') . '/';
$root = dirname(__DIR__);
$fail = [];

require_once $core . 'tests/lib/boot.php';
require_once $root . '/inc/photo.php';

// The gallery script that swaps photo sizes came with this Storefront function.
function storefront_photo(): string
{
    return '';
}

function storefront_icon($name, $size = 16, $class = '')
{
    return '';
}

function storefront_excerpt($text)
{
    return (string) $text;
}

function storefront_distance_search()
{
    return false;
}

$pin = static function (string $what, $want, $got) use (&$fail): void {
    if ($want !== $got) {
        $fail[] = $what . "\n    want " . json_encode($want) . "\n    got  " . json_encode($got);
    }
};
/** Each <img> in $html as its attributes. */
$imgs = static function (string $html): array {
    $doc = new DOMDocument();
    @$doc->loadHTML('<!DOCTYPE html><html><body>' . $html . '</body></html>');
    $out = [];
    foreach ($doc->getElementsByTagName('img') as $img) {
        $a = [];
        foreach ($img->attributes as $attr) {
            $a[$attr->name] = $attr->value;
        }
        $out[] = $a;
    }

    return $out;
};
$widths = static fn (string $srcset): array => array_map(static fn (string $c): string => (string) preg_replace('/^.*\s/', '', trim($c)), explode(',', $srcset));

foreach (['dimNormal' => '1600x1200', 'dimPreview' => '960x720', 'dimThumbnail' => '480x360', 'keep_original_image' => '1',
    'force_aspect_image' => '1', 'enableField#images@items' => '1'] as $name => $value) {
    osc_set_preference($name, $value);
}
$rows = [];
foreach ([[4000, 3000], [300, 200]] as $i => [$w, $h]) {
    $rows[] = ['pk_i_id' => (string) (10 + $i), 'fk_i_item_id' => '3', 's_name' => 'x', 's_extension' => 'jpg', 's_content_type' => 'image/jpeg',
        's_path' => 'oc-content/uploads/0/', 's_storage' => 'local', 'i_width' => (string) $w, 'i_height' => (string) $h];
}
$title = 'Red "<b>" bike';
View::getInstance()->_exportVariableToView('item', ['pk_i_id' => '3', 's_title' => $title, 'fk_i_category_id' => '1', 's_category_name' => 'Cars', 's_city' => 'Town', 'b_premium' => 0, 'dt_pub_date' => '2026-01-01 00:00:00',
    'locale' => ['en_US' => ['s_title' => $title, 's_description' => '']]]);
(new ReflectionProperty(\mindstellar\billing\ItemUpgradeStore::class, 'primed'))->setValue(null, [3 => []]);
$resources = ItemResource::getInstance();
(new ReflectionProperty($resources, 'primed'))->setValue($resources, [3 => $rows]);
$base = osc_base_url() . 'oc-content/uploads/0/';

if (!function_exists('osc_resource_image')) {
    // Shopclass before 7.3: one plain file per image, and thumbs keep the address the script swaps.
    require "$root/common/item-photos.php";
    ob_start();
    include "$root/common/item-gallery.php";
    $html = (string) ob_get_clean();
    $pin('an older core shows the plain files', [$base . '10_thumbnail.jpg', $base . '10_preview.jpg', $base . '10_thumbnail.jpg', $base . '11_thumbnail.jpg'], array_column($imgs($html), 'src'));
    $pin('...with no srcset', false, str_contains($html, 'srcset'));
    $pin('...and the address for the script', true, str_contains($html, 'data-large="' . $base . '11_preview.jpg"'));
    if ($fail) {
        fwrite(STDERR, "FAIL\n  " . implode("\n  ", $fail) . "\n");
        exit(1);
    }
    echo "ok (core without photo sizes)\n";
    exit(0);
}

$premium = false;
ob_start();
include "$root/common/ad.php";
$card = $imgs(ob_get_clean())[0] ?? [];
osc_reset_resources();
$pin('the card picks from every size at its slot, with the size of its src', [['480w', '960w', '1600w', '4000w'], '(max-width: 760px) 50vw, 300px', $base . '10_preview.jpg', '960'],
    [$widths($card['srcset'] ?? ''), $card['sizes'] ?? null, $card['src'] ?? null, $card['width'] ?? null]);

require "$root/common/item-photos.php";
ob_start();
include "$root/common/item-gallery.php";
$gallery = $imgs(ob_get_clean());
$pin('the backdrop, the stage and one thumb per photo', 4, count($gallery));
$pin('the backdrop asks for a tiny slot', [$base . '10_thumbnail.jpg', '64px', 'true'], [$gallery[0]['src'] ?? null, $gallery[0]['sizes'] ?? null, $gallery[0]['aria-hidden'] ?? null]);
$pin('the stage lists every size and loads first', [['480w', '960w', '1600w', '4000w'], '960', '720', 'high', $title],
    [$widths($gallery[1]['srcset'] ?? ''), $gallery[1]['width'] ?? null, $gallery[1]['height'] ?? null, $gallery[1]['fetchpriority'] ?? null, $gallery[1]['alt'] ?? null]);
$pin('the stage is the one the script swaps', true, isset($gallery[1]['data-gallery-stage']));
$pin('each thumb is its own photo at the thumb slot', [[$base . '10_thumbnail.jpg', '140px'], [$base . '11.jpg', '140px']],
    [[$gallery[2]['src'] ?? null, $gallery[2]['sizes'] ?? null], [$gallery[3]['src'] ?? null, $gallery[3]['sizes'] ?? null]]);

$can_contact = false;
$is_owner = true;
ob_start();
include "$root/common/item-dialogs.php";
$dialogs = ob_get_clean();
$box = array_values(array_filter($imgs($dialogs), static fn (array $a): bool => isset($a['data-lightbox-img'])))[0] ?? [];
$pin('the viewer opens on the original and can pick a smaller size', [$base . '10_original.jpg', '4000w'], [$box['src'] ?? null, $widths($box['srcset'] ?? '')[3] ?? null]);
preg_match('~id="sf-gallery-data">(.*?)</script>~s', $dialogs, $m);
$data = (array) json_decode($m[1] ?? '[]', true);
$pin('the script gets the keys Storefront\'s gallery reads', ['src', 'srcset', 'width', 'height', 'full', 'dl'], array_keys($data[0] ?? []));
$pin('...with the stage\'s srcset', $gallery[1]['srcset'] ?? null, $data[0]['srcset'] ?? '');
$pin('the title cannot close the script tag', false, str_contains($m[1] ?? '', '<b>'));

if ($fail) {
    fwrite(STDERR, "FAIL\n  " . implode("\n  ", $fail) . "\n");
    exit(1);
}
echo "ok\n";
