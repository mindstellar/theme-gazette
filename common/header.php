<?php
$scheme = gazette_setting('scheme', 'auto');
?>
<!doctype html>
<html lang="<?php echo osc_esc_html(str_replace('_', '-', osc_current_user_locale())); ?>" dir="<?php echo osc_locale_text_direction() === 'rtl' ? 'rtl' : 'ltr'; ?>"
      data-theme="<?php echo osc_esc_html($scheme); ?>"
      data-edition="<?php echo osc_esc_html(gazette_setting('edition', 'claret')); ?>"
      data-excerpts="<?php echo osc_esc_html(gazette_setting('excerpts', 'show')); ?>"
      data-photo="<?php echo osc_esc_html(gazette_setting('photo', 'balanced')); ?>"
      data-layout="<?php echo osc_esc_html(gazette_setting('layout', 'digest')); ?>">
<head>
    <?php osc_current_web_theme_path('common/head.php'); ?>
</head>
<body <?php storefront_body_class('gazette'); ?>>
<a class="sf-skip" href="#sf-main"><?php _e('Skip to content', 'gazette'); ?></a>
<header class="gz-mast" id="top">
    <div class="sf-container gz-bar">
        <a class="gz-brand sf-logo" href="<?php echo osc_esc_html(osc_base_url()); ?>"><?php echo storefront_logo(); ?></a>
        <?php gazette_menu('main', __('Main menu', 'gazette'), 'gz-nav'); ?>
        <div class="gz-actions">
            <?php echo sf_messaging_link('gz-inbox'); ?>
            <?php if (osc_is_web_user_logged_in()) {
                gazette_menu('gazette-member', __('Signed-in header', 'gazette'), 'gz-action-menu');
            } else {
                gazette_menu('gazette-guest', __('Guest header', 'gazette'), 'gz-action-menu');
            } ?>
        </div>
    </div>
</header>
<main id="sf-main" class="sf-main">
<?php osc_run_hook('before-main'); ?>
<div class="sf-container"><?php osc_show_flash_message(); ?></div>
<?php if (!osc_is_home_page()) { ?><div class="sf-container sf-main__pad"><?php } ?>
