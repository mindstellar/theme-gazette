<?php
/*
 * Gazette footer. Portions from Storefront, copyright Mindstellar and contributors.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
?>
<?php if (!osc_is_home_page()) { ?></div><?php /* .sf-container */ ?><?php } ?>
<?php osc_run_hook('after-main'); ?>
</main>

<?php
// Buffered so an empty footer location adds no box.
ob_start();
osc_show_widgets('footer');
$sf_footer_widgets = trim(ob_get_clean());
if ($sf_footer_widgets !== '') { ?>
<div class="sf-container sf-footer-widgets"><?php echo $sf_footer_widgets; ?></div>
<?php } ?>

<footer class="sf-footer">
    <div class="sf-container sf-footer__grid">
        <div class="sf-footer__brand">
            <a class="sf-logo" href="<?php echo osc_esc_html(gazette_home_url()); ?>"><?php echo storefront_logo(); ?></a>
            <?php $message = storefront_text_setting('footer_message', osc_page_description()); if ($message !== '') { ?>
                <p class="sf-footer__tagline"><?php echo osc_esc_html($message); ?></p>
            <?php } ?>
        </div>
        <?php
        gazette_menu('gazette-market', __('Marketplace', 'storefront'), 'sf-footer__links');
        if (osc_users_enabled()) {
            $account = osc_is_web_user_logged_in() ? 'gazette-member-footer' : 'gazette-guest-footer';
            gazette_menu($account, __('Account', 'storefront'), 'sf-footer__links');
        }
        gazette_menu('footer', __('Links', 'storefront'), 'sf-footer__links');
        gazette_menu('social', __('Social', 'storefront'), 'sf-footer__links');
        ?>
    </div>

    <div class="sf-footer__legal">
        <div class="sf-container sf-footer__legal-row">
            <p class="sf-footer__copy">
                <?php // A copyright line always renders, so the legal bar is never an empty ruled strip. ?>
                &copy; <?php echo osc_esc_html(date('Y') . ' ' . osc_page_title()); ?>
                <?php if ((!defined('MULTISITE') || MULTISITE == 0) && osc_get_preference('footer_link', 'storefront') !== '0') { ?>
                    <span class="sf-footer__sep" aria-hidden="true">&middot;</span>
                    <?php printf(__('Powered by %s', 'storefront'), '<a href="https://mindstellar.com">Shopclass</a>'); ?>
                <?php } ?>
            </p>

            <div class="sf-footer__legal-end">
                <?php if (osc_count_web_enabled_locales() > 1) {
                    // Build the locale links once; capture the active locale's name so the
                    // collapsed switcher can label itself with the current language.
                    $sf_locale = osc_current_user_locale();
                    $sf_locale_name = '';
                    osc_goto_first_locale();
                    ob_start();
                    while (osc_has_web_enabled_locales()) {
                        $sf_active = osc_locale_code() === $sf_locale;
                        if ($sf_active) { $sf_locale_name = osc_locale_name(); }
                        echo '<a href="' . osc_change_language_url(osc_locale_code()) . '"'
                            . ($sf_active ? ' class="is-active" aria-current="true"' : '') . '>'
                            . osc_esc_html(osc_locale_name()) . '</a>';
                    }
                    $sf_locales = ob_get_clean();
                    if ($sf_locale_name === '') { $sf_locale_name = __('Language', 'storefront'); }
                    // A handful stay inline; more than that would swamp the legal row, so
                    // collapse into a disclosure menu labelled with the current language.
                    if (osc_count_web_enabled_locales() > 4) { ?>
                        <details class="sf-footer__lang-menu">
                            <summary aria-label="<?php echo osc_esc_html(__('Change language', 'storefront')); ?>">
                                <?php echo storefront_icon('globe', 15); ?>
                                <span><?php echo osc_esc_html($sf_locale_name); ?></span>
                                <?php echo storefront_icon('chevron-down', 14); ?>
                            </summary>
                            <div class="sf-footer__lang-list" role="menu"><?php echo $sf_locales; ?></div>
                        </details>
                    <?php } else { ?>
                        <nav class="sf-footer__lang" aria-label="<?php echo osc_esc_html(__('Language', 'storefront')); ?>">
                            <span class="sf-footer__lang-label"><?php _e('Language', 'storefront'); ?></span>
                            <?php echo $sf_locales; ?>
                        </nav>
                    <?php }
                } ?>

                <a class="sf-footer__top" href="#top">
                    <?php _e('Back to top', 'storefront'); ?>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"></path><path d="m5 12 7-7 7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<?php if (osc_is_web_user_logged_in()) {
    // Shared confirmation dialog for destructive owner actions (delete a listing or
    // comment). One branded <dialog> the core JS fills per click with the target's
    // name, so an irreversible action names exactly what it will remove — the trust
    // moment the browser's own confirm() can't carry. Only rendered for signed-in
    // users, since every destructive link that uses it requires login. ?>
<dialog id="sf-confirm" class="sf-confirm" aria-labelledby="sf-confirm-title">
    <form method="dialog" class="sf-confirm__box">
        <h2 class="sf-confirm__title" id="sf-confirm-title"><?php _e('Delete this?', 'storefront'); ?></h2>
        <p class="sf-confirm__msg" data-confirm-msg></p>
        <div class="sf-confirm__actions">
            <button type="submit" class="sf-btn sf-btn--ghost" value="cancel"><?php _e('Cancel', 'storefront'); ?></button>
            <a class="sf-btn sf-btn--danger" data-confirm-go href="#"><?php _e('Delete', 'storefront'); ?></a>
        </div>
    </form>
</dialog>
<?php } ?>

<?php osc_run_hook('footer'); ?>
</body>
</html>
