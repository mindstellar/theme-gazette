<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
if ($is_owner) {
    $pay_url = osc_item_pay_url(); ?>
<div class="sf-detail__owner">
    <p class="sf-detail__owner-label"><?php _e('This is your listing.', 'storefront'); ?></p>
    <div class="sf-detail__owner-actions">
        <?php if ($pay_url !== '') { ?>
        <a class="sf-btn sf-btn--primary" href="<?php echo osc_esc_html($pay_url); ?>"><?php echo storefront_icon('credit-card', 16, 'sf-btn__icon'); ?><?php _e('Pay to publish', 'storefront'); ?></a>
        <?php } ?>
        <a class="sf-btn sf-btn--ghost" href="<?php echo osc_item_edit_url(); ?>"><?php echo storefront_icon('edit', 16, 'sf-btn__icon'); ?><?php _e('Edit', 'storefront'); ?></a>
        <a class="sf-btn sf-btn--ghost" rel="nofollow" href="<?php echo osc_item_delete_url(); ?>"
           data-confirm="<?php echo osc_esc_html(sprintf(__('Delete “%s”? This cannot be undone.', 'storefront'), osc_item_title())); ?>"
           data-confirm-title="<?php echo osc_esc_html(__('Delete listing', 'storefront')); ?>"
           data-confirm-ok="<?php echo osc_esc_html(__('Delete listing', 'storefront')); ?>">
            <?php echo storefront_icon('trash', 16, 'sf-btn__icon'); ?><?php _e('Delete', 'storefront'); ?>
        </a>
    </div>
</div>
<?php } ?>

<?php
if (osc_is_admin_user_logged_in()) {
    $admin_action = static function ($action, $label, $icon, $danger = false) use ($item_id) {
        ?>
        <form method="post" action="<?php echo osc_esc_html(osc_base_url(true)); ?>" class="sf-admin__form">
            <?php echo gazette_language_field(); ?>
            <input type="hidden" name="route" value="storefront-item-admin" />
            <input type="hidden" name="id" value="<?php echo (int) $item_id; ?>" />
            <input type="hidden" name="admin_action" value="<?php echo osc_esc_html($action); ?>" />
            <button type="submit" class="sf-btn <?php echo $danger ? 'sf-btn--danger' : 'sf-btn--ghost'; ?>">
                <?php echo storefront_icon($icon, 15, 'sf-btn__icon'); ?><?php echo osc_esc_html($label); ?>
            </button>
        </form>
        <?php
    };
?>
<section class="sf-admin">
    <h2 class="sf-admin__head"><?php echo storefront_icon('settings', 13); ?><?php _e('Admin', 'storefront'); ?></h2>

    <ul class="sf-admin__state">
        <?php if (!osc_item_is_enabled()) { ?><li class="sf-state sf-state--danger"><?php _e('Blocked', 'storefront'); ?></li><?php } ?>
        <?php if ($inactive) { ?><li class="sf-state sf-state--warn"><?php _e('Inactive', 'storefront'); ?></li><?php } ?>
        <?php if (osc_item_is_spam()) { ?><li class="sf-state sf-state--danger"><?php _e('Spam', 'storefront'); ?></li><?php } ?>
        <?php if ($expired) { ?><li class="sf-state sf-state--warn"><?php _e('Expired', 'storefront'); ?></li><?php } ?>
        <?php if (osc_item_is_premium()) { ?><li class="sf-state sf-state--ok"><?php _e('Featured', 'storefront'); ?></li><?php } ?>
        <?php if (osc_item_is_enabled() && osc_item_is_active() && !osc_item_is_spam() && !$expired) { ?><li class="sf-state sf-state--ok"><?php _e('Live', 'storefront'); ?></li><?php } ?>
    </ul>

    <div class="sf-admin__actions">
        <?php
        osc_item_is_enabled() ? $admin_action('block', __('Block', 'storefront'), 'lock', true)
                              : $admin_action('unblock', __('Unblock', 'storefront'), 'check');
        osc_item_is_active()  ? $admin_action('deactivate', __('Deactivate', 'storefront'), 'ban')
                              : $admin_action('activate', __('Activate', 'storefront'), 'check');
        osc_item_is_spam()    ? $admin_action('unspam', __('Not spam', 'storefront'), 'check')
                              : $admin_action('spam', __('Mark spam', 'storefront'), 'flag', true);
        osc_item_is_premium() ? $admin_action('unpremium', __('Unfeature', 'storefront'), 'star')
                              : $admin_action('premium', __('Feature', 'storefront'), 'star');
        ?>
    </div>

    <a class="sf-admin__link" href="<?php echo osc_esc_html(osc_admin_base_url(true) . '?page=items&action=item_edit&id=' . $item_id); ?>">
        <?php echo storefront_icon('edit', 14); ?><?php _e('Open in admin', 'storefront'); ?>
    </a>
</section>
<?php } ?>
