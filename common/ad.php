<?php
// SPDX-License-Identifier: GPL-3.0-or-later
$title = $premium ? osc_premium_title() : osc_item_title();
$url = $premium ? osc_premium_url() : osc_item_url();
$category = $premium ? osc_premium_category() : osc_item_category();
$place = $premium ? osc_premium_city() : osc_item_city();
if ($place === '') { $place = $premium ? osc_premium_region() : osc_item_region(); }
if ($place === '') { $place = $premium ? osc_premium_country() : osc_item_country(); }
$date = $premium ? osc_premium_pub_date() : osc_item_pub_date();
$description = storefront_excerpt($premium ? osc_premium_description() : osc_item_description());
$photo = osc_images_enabled_at_items() && ($premium
    ? osc_count_premium_resources() && osc_has_premium_resources()
    : osc_has_item_resources());
$featured = $premium || osc_item_is_premium();
$urgent = !$premium && osc_item_is_urgent();
$highlighted = !$premium && osc_item_is_highlighted();
?>
<li class="gz-ad<?php if ($photo) { echo ' gz-ad-photo'; } if ($highlighted) { echo ' gz-ad-highlight'; } ?>">
    <?php if ($photo) { ?>
        <a class="gz-ad-image" href="<?php echo osc_esc_html($url); ?>" tabindex="-1" aria-hidden="true">
            <img loading="lazy" width="160" height="120" src="<?php echo osc_esc_html(osc_resource_thumbnail_url()); ?>" alt="">
        </a>
    <?php } ?>
    <div class="gz-ad-copy">
        <div class="gz-ad-meta">
            <?php if ($urgent || $featured) { ?><strong><?php echo osc_esc_html($urgent ? __('Urgent', 'storefront') : __('Featured', 'storefront')); ?></strong><?php } ?>
            <?php if ($category !== '') { ?><span><?php echo osc_esc_html($category); ?></span><?php } ?>
            <time datetime="<?php echo osc_esc_html(substr($date, 0, 10)); ?>"><?php echo osc_esc_html(osc_format_date($date)); ?></time>
        </div>
        <h3><a class="gz-ad-title" href="<?php echo osc_esc_html($url); ?>"><?php echo osc_esc_html($title); ?></a></h3>
        <?php if ($description !== '') { ?><p><?php echo osc_esc_html($description); ?></p><?php } ?>
        <div class="gz-ad-facts">
            <?php if (osc_price_enabled_at_items()) {
                $price = $premium ? osc_premium_formated_price() : osc_item_formatted_price(); ?>
                <strong><bdi><?php echo osc_esc_html($price !== '' ? $price : __('Check with seller', 'storefront')); ?></bdi></strong>
            <?php } ?>
            <?php if ($place !== '') { ?><span><?php echo storefront_icon('map-pin', 14); ?> <?php echo osc_esc_html($place); ?></span><?php } ?>
            <?php if (!$premium && storefront_distance_search() && osc_item_distance() !== null) { ?><span><?php echo osc_esc_html(osc_distance_label(osc_item_distance())); ?></span><?php } ?>
        </div>
    </div>
</li>
