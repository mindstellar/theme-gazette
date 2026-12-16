<?php
$scheme = gazette_setting('scheme', 'auto');
$preview = osc_customiser_preview();
?>
<!doctype html>
<html lang="<?php echo osc_esc_html(str_replace('_', '-', osc_current_user_locale())); ?>" dir="<?php echo osc_locale_text_direction() === 'rtl' ? 'rtl' : 'ltr'; ?>"
      data-theme="<?php echo osc_esc_html($scheme); ?>"
      data-edition="<?php echo osc_esc_html(gazette_setting('edition', 'claret')); ?>"
      data-excerpts="<?php echo osc_esc_html(gazette_setting('excerpts', 'show')); ?>"
      data-photo="<?php echo osc_esc_html(gazette_setting('photo', 'balanced')); ?>"
      data-layout="<?php echo osc_esc_html(gazette_setting('layout', 'digest')); ?>">
<head>
    <?php if (!$preview) { ?>
    <script>
        try {
            const saved = localStorage.getItem('gazette-theme');
            if (saved === 'light' || saved === 'dark') document.documentElement.dataset.theme = saved;
        } catch {}
    </script>
    <?php } ?>
    <?php osc_current_web_theme_path('common/head.php'); ?>
</head>
<body <?php storefront_body_class('gazette'); ?>>
<a class="sf-skip" href="#sf-main"><?php _e('Skip to content', 'gazette'); ?></a>
<header class="gz-mast" id="top">
    <div class="sf-container gz-bar">
        <a class="gz-brand sf-logo" href="<?php echo osc_esc_html(gazette_home_url()); ?>"><?php echo storefront_logo(); ?></a>
        <?php gazette_menu('main', __('Main menu', 'gazette'), 'gz-nav'); ?>
        <div class="gz-actions">
            <?php if (!$preview) { ?>
            <button type="button" class="gz-theme" hidden
                    data-dark="<?php echo osc_esc_html(__('Switch to dark mode', 'gazette')); ?>"
                    data-light="<?php echo osc_esc_html(__('Switch to light mode', 'gazette')); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path class="gz-moon" d="M20.8 14A9 9 0 0 1 10 3.2 9 9 0 1 0 20.8 14Z"/>
                    <g class="gz-sun">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.4 1.4m11.2 11.2L19 19M5 19l1.4-1.4M17.6 6.4 19 5"/>
                    </g>
                </svg>
            </button>
            <?php } ?>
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
