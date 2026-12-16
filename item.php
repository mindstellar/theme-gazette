<?php
/*
 * Gazette listing detail, adapted from Storefront.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
storefront_enqueue_bundle('item');
osc_current_web_theme_path('common/header.php');

$item_id   = (int) osc_item_id();
$seller_id = (int) osc_item_user_id();
$expired   = osc_item_is_expired();
$inactive  = osc_item_is_inactive();
$unpaid    = osc_item_is_unpaid();
$is_owner  = $seller_id > 0 && $seller_id === (int) osc_logged_user_id();
$price_state = osc_price_enabled_at_items() ? storefront_price_state() : null;

$price = match ($price_state) {
    'price' => osc_item_formatted_price(),
    'free' => __('Free', 'storefront'),
    'ask' => __('Check with seller', 'storefront'),
    default => '',
};

$photos = array();
if (osc_images_enabled_at_items()) {
    while (osc_has_item_resources()) {
        $data = osc_resource_image_data(array('alt' => osc_item_title()));
        if ($data === array()) {
            continue;
        }
        $photos[] = array(
            'thumb'  => osc_resource_image(array('src' => 'thumbnail', 'alt' => '', 'sizes' => '140px')),
            'large'  => $data['src'],
            'srcset' => $data['srcset'],
            'width'  => $data['width'],
            'height' => $data['height'],
            'full'   => $data['full'],
            'dl'     => osc_resource_download_url(),
        );
    }
    osc_reset_resources();
}

$location = storefront_location_line(array(
    osc_item_city_area(), osc_item_city(), osc_item_region(), osc_item_country(),
));

$must_login  = osc_reg_user_can_contact() && !osc_is_web_user_logged_in();
$can_contact = !$expired && !$is_owner && !$must_login;

$prev = storefront_adjacent_item_url('prev');
$next = storefront_adjacent_item_url('next');
$categories = storefront_item_category_path();
?>
<div class="sf-crumbs gz-path">
    <a href="<?php echo osc_esc_html(osc_base_url()); ?>"><?php _e('Home', 'storefront'); ?></a>
    <?php foreach ($categories as $category) { ?>
        <?php echo storefront_icon('chevron-right', 12); ?>
        <a href="<?php echo osc_esc_html($category['url']); ?>"><?php echo osc_esc_html($category['name']); ?></a>
    <?php } ?>
</div>

<?php if ($expired || ($inactive && !$unpaid)) { ?>
<p class="sf-alert sf-alert--warning" role="status">
    <?php echo storefront_icon('alert', 18); ?>
    <span><?php echo $expired
        ? osc_esc_html(__('This listing has expired — you can no longer contact the seller.', 'storefront'))
        : osc_esc_html(__('This listing is not active yet.', 'storefront')); ?></span>
</p>
<?php } ?>

<article class="gz-listing">
    <header class="gz-item-head">
        <div class="gz-item-heading">
            <h1 class="sf-detail__title"><?php echo osc_esc_html(osc_item_title()); ?></h1>
            <div class="gz-item-facts">
                <?php if ($location !== '') { ?>
                    <span><?php echo storefront_icon('map-pin', 15); ?><?php echo osc_esc_html($location); ?></span>
                <?php } ?>
                <time datetime="<?php echo osc_esc_html(substr(osc_item_pub_date(), 0, 10)); ?>"><?php echo osc_esc_html(osc_format_date(osc_item_pub_date())); ?></time>
                <span><?php printf(osc_esc_html(__('Listing #%d', 'storefront')), $item_id); ?></span>
                <?php if (osc_item_views() > 0) { ?>
                    <span><?php printf(osc_esc_html(_n('%s view', '%s views', osc_item_views(), 'storefront')), number_format(osc_item_views())); ?></span>
                <?php } ?>
            </div>
        </div>
        <?php if ($price !== '' || (!$is_owner && !$expired)) { ?>
        <div class="gz-item-offer">
            <?php if ($price !== '') { ?>
                <p class="sf-detail__price" data-price-state="<?php echo osc_esc_html($price_state); ?>"><bdi><?php echo osc_esc_html($price); ?></bdi></p>
            <?php } ?>
            <?php if ($can_contact) { ?>
                <button type="button" class="sf-btn sf-btn--primary" data-dialog-open="sf-dialog-contact"><?php echo storefront_icon('mail', 16); ?><?php _e('Message seller', 'storefront'); ?></button>
            <?php } elseif ($must_login && !$expired && !$is_owner) { ?>
                <a class="sf-btn sf-btn--primary" href="<?php echo osc_esc_html(osc_user_login_url(osc_item_url())); ?>"><?php echo storefront_icon('mail', 16); ?><?php _e('Sign in to message seller', 'gazette'); ?></a>
            <?php } ?>
        </div>
        <?php } ?>
    </header>

    <?php if ($is_owner || osc_is_admin_user_logged_in()) {
        require __DIR__ . '/common/item-manage.php';
    } ?>

    <div class="gz-item-lead">
        <?php if ($photos) { require __DIR__ . '/common/item-gallery.php'; } ?>
        <section class="gz-item-description">
            <h2><?php _e('Description', 'storefront'); ?></h2>
            <div class="sf-prose"><?php echo osc_item_description(); ?></div>
        </section>
        <aside class="gz-item-seller">
            <?php require __DIR__ . '/common/item-seller.php'; ?>
            <?php if (!$unpaid || !$is_owner) { ?>
            <div class="sf-detail__actions">
                <?php if (!$unpaid) { ?>
                <button type="button" class="sf-btn sf-btn--ghost" data-dialog-open="sf-dialog-share">
                    <?php echo storefront_icon('share', 16, 'sf-btn__icon'); ?><?php _e('Share', 'storefront'); ?>
                </button>
                <?php } ?>
                <?php if (!$is_owner) { ?>
                <button type="button" class="sf-btn sf-btn--ghost" data-dialog-open="sf-dialog-report">
                    <?php echo storefront_icon('flag', 16, 'sf-btn__icon'); ?><?php _e('Report', 'storefront'); ?>
                </button>
                <?php } ?>
            </div>
            <?php } ?>

            <?php osc_show_widgets('item_sidebar'); ?>
            <?php osc_run_hook('item_sidebar', osc_item()); ?>
        </aside>
    </div>

    <div class="gz-item-info">
        <?php osc_current_web_theme_path('common/item-fields.php'); ?>
        <?php osc_run_hook('item_meta', osc_item()); ?>
        <?php osc_current_web_theme_path('common/item-map.php'); ?>
    </div>
    <?php osc_run_hook('item_detail', osc_item()); ?>
    <?php gazette_widgets('gazette-listing'); ?>
    <?php osc_current_web_theme_path('common/item-comments.php'); ?>

    <?php
    $limit = match (gazette_setting('related', 'four')) {
        'off' => 0,
        'two' => 2,
        'six' => 6,
        default => 4,
    };
    $related = $limit ? storefront_related_items($limit) : [];
    if ($related) { ?>
    <section class="sf-related">
        <h2 class="sf-related__title"><?php _e('Related listings', 'storefront'); ?></h2>
        <?php osc_run_hook('item_before_related', osc_item()); ?>
        <?php
        View::getInstance()->_exportVariableToView('items', $related);
        View::getInstance()->_reset('items');
        View::getInstance()->_exportVariableToView('listType', 'items');
        osc_current_web_theme_path('common/loop.php');
        ?>
        <?php osc_run_hook('item_after_related', osc_item()); ?>
    </section>
    <?php } ?>
</article>

<?php if ($prev !== '' || $next !== '') { ?>
<nav class="sf-itemnav" aria-label="<?php echo osc_esc_html(__('Listing navigation', 'storefront')); ?>">
    <?php if ($prev !== '') { ?>
    <a class="sf-itemnav__link sf-itemnav__link--prev" href="<?php echo osc_esc_html($prev); ?>" rel="prev">
        <?php echo storefront_icon('chevron-left'); ?><span><?php _e('Previous listing', 'storefront'); ?></span>
    </a>
    <?php } ?>
    <?php if ($next !== '') { ?>
    <a class="sf-itemnav__link sf-itemnav__link--next" href="<?php echo osc_esc_html($next); ?>" rel="next">
        <span><?php _e('Next listing', 'storefront'); ?></span><?php echo storefront_icon('chevron-right'); ?>
    </a>
    <?php } ?>
</nav>
<?php } ?>

<?php if ($can_contact) { ?>
<div class="sf-buybar" data-buybar hidden>
    <div class="sf-buybar__price">
        <?php if ($price !== '') { ?>
            <span class="sf-buybar__amount"><bdi><?php echo osc_esc_html($price); ?></bdi></span>
        <?php } ?>
        <span class="sf-buybar__title"><?php echo osc_esc_html(osc_item_title()); ?></span>
    </div>
    <button type="button" class="sf-btn sf-btn--primary" data-dialog-open="sf-dialog-contact">
        <?php echo storefront_icon('mail', 16, 'sf-btn__icon'); ?><span><?php _e('Message seller', 'storefront'); ?></span>
    </button>
</div>
<?php } ?>

<?php
require __DIR__ . '/common/item-dialogs.php';
osc_current_web_theme_path('common/footer.php');
