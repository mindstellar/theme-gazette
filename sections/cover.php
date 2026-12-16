<?php
$photo = trim((string) ($config['image'] ?? ''));
if (!preg_match('~^(?:https?://|/(?!/))~i', $photo)) {
    $photo = osc_current_web_theme_url('img/cover.webp');
}
?>
<div class="gz-cover-copy">
    <time class="gz-dateline" datetime="<?php echo date('Y-m-d'); ?>"><?php echo osc_esc_html(osc_format_date(date('Y-m-d'))); ?></time>
    <?php gazette_heading($title, __('The local classifieds.', 'gazette')); ?>
    <form action="<?php echo osc_esc_html(osc_base_url(true)); ?>" method="get" role="search" class="gz-search nocsrf">
        <?php echo gazette_language_field(); ?>
        <input type="hidden" name="page" value="search">
        <label><?php _e('What', 'gazette'); ?><input type="search" name="sPattern" placeholder="<?php echo osc_esc_html(__('Item or keyword', 'gazette')); ?>"></label>
        <label><?php _e('Where', 'gazette'); ?><input type="text" name="sCity" autocomplete="off" data-ac="location_cities" data-ac-url="<?php echo osc_esc_html(osc_base_url(true)); ?>" placeholder="<?php echo osc_esc_html(__('City or town', 'gazette')); ?>"></label>
        <button type="submit"><?php echo storefront_icon('search', 18); ?><?php _e('Search', 'gazette'); ?></button>
    </form>
</div>
<img class="gz-cover-photo" src="<?php echo osc_esc_html($photo); ?>" width="640" height="480" alt="" fetchpriority="high">
