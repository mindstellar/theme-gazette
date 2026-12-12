<?php
// SPDX-License-Identifier: GPL-3.0-or-later
if (!osc_is_home_page() && !osc_is_search_page() && !osc_is_ad_page()) {
    require osc_themes_path() . 'storefront/common/loop.php';
    return;
}
$type = __get('listType');
$premium = $type === 'premiums';
?>
<ul class="gz-ads">
    <?php if ($premium) {
        while (osc_has_premiums()) { require __DIR__ . '/ad.php'; }
    } elseif ($type === 'latestItems') {
        while (osc_has_latest_items()) { require __DIR__ . '/ad.php'; }
    } else {
        $position = 0;
        while (osc_has_items()) {
            require __DIR__ . '/ad.php';
            if (osc_is_search_page() && ++$position % 6 === 0) { osc_run_hook('search_ads_listing_medium'); }
        }
    } ?>
</ul>
