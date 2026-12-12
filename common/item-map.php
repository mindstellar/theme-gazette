<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
$map_type = osc_item_map_type();
$map_key = $map_type === 'google' ? trim((string) osc_google_maps_api_key()) : '';
$map_addr = storefront_location_line(array(
    osc_item_address(), osc_item_city(), osc_item_region(), osc_item_country(),
));
$lat = osc_item_latitude();
$lon = osc_item_longitude();
$has_coords = ($lat != 0.0 || $lon != 0.0);
$has_loc = $has_coords || $map_addr !== '';
$show_map = $has_loc && ($map_type === 'openstreet'
    || ($map_type === 'google' && $map_key !== ''));
if (!$show_map) {
    return;
}

if ($map_type === 'google') {
    $map_link = 'https://www.google.com/maps/search/?api=1&query='
        . rawurlencode($has_coords ? ($lat . ',' . $lon) : $map_addr);
} elseif ($has_coords) {
    $map_link = 'https://www.openstreetmap.org/?mlat=' . rawurlencode((string) $lat)
        . '&mlon=' . rawurlencode((string) $lon) . '#map=16/' . $lat . '/' . $lon;
} else {
    $map_link = 'https://www.openstreetmap.org/search?query=' . rawurlencode($map_addr);
}

?>
<section class="sf-detail__section gz-location">
    <h2><?php _e('Location', 'storefront'); ?></h2>
    <?php if ($map_addr !== '') { ?><p><?php echo osc_esc_html($map_addr); ?></p><?php } ?>
    <div class="sf-map" data-map
         data-map-provider="<?php echo osc_esc_html($map_type); ?>"
         data-map-key="<?php echo osc_esc_html($map_key); ?>"
         data-map-lat="<?php echo osc_esc_html((string) $lat); ?>"
         data-map-lng="<?php echo osc_esc_html((string) $lon); ?>"
         data-map-address="<?php echo osc_esc_html($map_addr); ?>"
         data-map-error="<?php echo osc_esc_html(__("We couldn't load the map for this location.", 'storefront')); ?>">
        <button type="button" class="sf-map__load" data-map-load>
            <?php echo storefront_icon('map-pin'); ?><span><?php _e('Show map', 'storefront'); ?></span>
        </button>
        <div class="sf-map__canvas" data-map-canvas hidden></div>
    </div>
    <p class="sf-map__link">
        <a href="<?php echo osc_esc_html($map_link); ?>" target="_blank" rel="noopener nofollow"><?php _e('Open in full map', 'storefront'); ?><?php echo storefront_icon('external-link', 13); ?></a>
    </p>
</section>
