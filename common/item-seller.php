<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
$seller = $seller_id ? User::getInstance()->findByPrimaryKey($seller_id) : array();
$is_company = !empty($seller['b_company']);
$since = $seller['dt_reg_date'] ?? '';
$seller_url = $seller_id ? osc_user_public_profile_url($seller_id) : '';
$seller_count = (int) ($seller['i_items'] ?? 0);
$seller_new = $since !== '' && $seller_count <= 2
    && (time() - strtotime($since)) < 45 * 86400;
$phone = '';
if (!empty($seller['s_phone_mobile']))    { $phone = $seller['s_phone_mobile']; }
elseif (!empty($seller['s_phone_land']))  { $phone = $seller['s_phone_land']; }

$seller_name = osc_item_contact_name();
$initial = $seller_name !== '' ? mb_strtoupper(mb_substr(trim($seller_name), 0, 1)) : '?';

?>
<section class="sf-seller">
    <h2 class="sf-seller__head"><?php _e('Seller', 'storefront'); ?></h2>

    <div class="sf-seller__id">
        <span class="sf-seller__avatar" aria-hidden="true">
            <?php if (sf_has_avatar($seller_id)) { ?>
                <img src="<?php echo osc_esc_html(osc_user_avatar_url($seller_id, 'thumbnail')); ?>" alt="" width="44" height="44" />
            <?php } else { ?>
                <?php echo osc_esc_html($initial); ?>
            <?php } ?>
        </span>
        <div class="sf-seller__name">
            <?php if ($seller_url !== '') { ?>
                <a href="<?php echo osc_esc_html($seller_url); ?>"><?php echo osc_esc_html($seller_name); ?></a>
            <?php } else { ?>
                <span><?php echo osc_esc_html($seller_name); ?></span>
            <?php } ?>
            <span class="sf-seller__kind"><?php echo $is_company ? osc_esc_html(__('Company', 'storefront')) : osc_esc_html(__('Individual', 'storefront')); ?></span>
        </div>
    </div>

    <?php if ($seller_new || $since !== '' || $seller_count > 0) { ?>
    <ul class="sf-seller__facts">
        <?php if ($seller_new) { ?>
            <li><span class="sf-seller__badge"><?php _e('New seller', 'storefront'); ?></span></li>
        <?php } elseif ($since !== '') { ?>
            <li><?php printf(osc_esc_html(__('Member since %s', 'storefront')), osc_esc_html(date('Y', strtotime($since)))); ?></li>
        <?php } ?>
        <?php if ($seller_count > 0) {
            $count_label = sprintf(_n('%d listing', '%d listings', $seller_count, 'storefront'), $seller_count); ?>
            <li><?php echo $seller_url !== ''
                ? '<a href="' . osc_esc_html($seller_url) . '">' . osc_esc_html($count_label) . '</a>'
                : osc_esc_html($count_label); ?></li>
        <?php } ?>
    </ul>
    <?php } ?>

    <?php if ($can_contact && $phone !== '') { ?>
    <details class="sf-phone">
        <summary class="sf-btn sf-btn--ghost"><?php echo storefront_icon('phone', 16); ?><?php _e('Show phone number', 'storefront'); ?></summary>
        <a class="sf-phone__num" href="tel:<?php echo osc_esc_html(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo osc_esc_html($phone); ?></a>
    </details>
    <?php } ?>
    <?php if (!$is_owner && !$expired) { ?>
    <p class="sf-safetynote"><?php _e('Never pay in advance. Meet in a public place and inspect the item before paying.', 'storefront'); ?></p>
    <?php } ?>
</section>
