<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
if ($can_contact) {
    $contact_error = (string) Session::getInstance()->_getForm('contact_error'); ?>
<dialog class="sf-dialog" id="sf-dialog-contact" aria-labelledby="sf-dialog-contact-title"<?php echo $contact_error !== '' ? ' data-dialog-show' : ''; ?>>
    <div class="sf-dialog__head">
        <h2 class="sf-dialog__title" id="sf-dialog-contact-title"><?php _e('Message seller', 'storefront'); ?></h2>
        <button type="button" class="sf-dialog__close" data-dialog-close aria-label="<?php echo osc_esc_html(__('Close', 'storefront')); ?>"><?php echo storefront_icon('x', 18); ?></button>
    </div>
    <div class="sf-dialog__body">
        <?php
        if (!defined('STOREFRONT_CONTACT_IN_DIALOG')) { define('STOREFRONT_CONTACT_IN_DIALOG', true); }
        osc_current_web_theme_path('item-contact.php'); ?>
    </div>
</dialog>
<?php } ?>

<dialog class="sf-dialog" id="sf-dialog-share" aria-labelledby="sf-dialog-share-title">
    <div class="sf-dialog__head">
        <h2 class="sf-dialog__title" id="sf-dialog-share-title"><?php _e('Share this listing', 'storefront'); ?></h2>
        <button type="button" class="sf-dialog__close" data-dialog-close aria-label="<?php echo osc_esc_html(__('Close', 'storefront')); ?>"><?php echo storefront_icon('x', 18); ?></button>
    </div>
    <div class="sf-dialog__body">
        <div class="sf-share__copy">
            <input class="sf-input" type="text" readonly data-share-url value="<?php echo osc_esc_html(osc_item_url()); ?>"
                   aria-label="<?php echo osc_esc_html(__('Listing link', 'storefront')); ?>" />
            <button type="button" class="sf-btn sf-btn--primary" data-share-copy
                    data-copied="<?php echo osc_esc_html(__('Link copied to clipboard.', 'storefront')); ?>"
                    data-select="<?php echo osc_esc_html(__('Link selected — press Ctrl+C to copy.', 'storefront')); ?>">
                <?php echo storefront_icon('copy', 16, 'sf-btn__icon'); ?><?php _e('Copy', 'storefront'); ?>
            </button>
        </div>
        <p class="sf-share__status" role="status" data-share-status></p>

        <button type="button" class="sf-btn sf-btn--primary sf-btn--block" data-share-native hidden
                data-share-title="<?php echo osc_esc_html(osc_item_title()); ?>"
                data-share-url="<?php echo osc_esc_html(osc_item_url()); ?>">
            <?php echo storefront_icon('share', 16, 'sf-btn__icon'); ?><?php _e('Share…', 'storefront'); ?>
        </button>

        <div class="sf-share__targets">
            <a class="sf-btn sf-btn--ghost" target="_blank" rel="noopener noreferrer" href="https://wa.me/?text=<?php echo urlencode(osc_item_title() . "\n" . osc_item_url()); ?>">WhatsApp</a>
            <a class="sf-btn sf-btn--ghost" target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(osc_item_url()); ?>">Facebook</a>
        </div>
    </div>
</dialog>

<?php if (!$is_owner) { ?>
<dialog class="sf-dialog" id="sf-dialog-report" aria-labelledby="sf-dialog-report-title">
    <div class="sf-dialog__head">
        <h2 class="sf-dialog__title" id="sf-dialog-report-title"><?php _e('Report this listing', 'storefront'); ?></h2>
        <button type="button" class="sf-dialog__close" data-dialog-close aria-label="<?php echo osc_esc_html(__('Close', 'storefront')); ?>"><?php echo storefront_icon('x', 18); ?></button>
    </div>
    <div class="sf-dialog__body">
        <p class="sf-muted" style="margin-top:0;"><?php _e("Tell us what's wrong. Reports are confidential.", 'storefront'); ?></p>
        <?php osc_current_web_theme_path('common/item-sidebar.php'); ?>
    </div>
</dialog>
<?php } ?>

<?php if ($photos) { ?>
<dialog class="sf-dialog sf-lightbox" id="sf-dialog-lightbox" aria-label="<?php echo osc_esc_html(__('Photo viewer', 'storefront')); ?>">
    <button type="button" class="sf-lightbox__btn sf-lightbox__close" data-dialog-close aria-label="<?php echo osc_esc_html(__('Close', 'storefront')); ?>"><?php echo storefront_icon('x', 20); ?></button>
    <?php echo osc_resource_image(array(
        'photo' => $photos[0]['row'], 'src' => 'original', 'alt' => $photos[0]['alt'],
        'sizes' => '(min-width: 1146px) 1100px, 96vw', 'class' => 'sf-lightbox__img',
        'attrs' => array('data-lightbox-img' => true),
    )); ?>
    <?php if (count($photos) > 1) { ?>
    <button type="button" class="sf-lightbox__btn sf-lightbox__nav sf-lightbox__nav--prev" data-lightbox-step="-1" aria-label="<?php echo osc_esc_html(__('Previous photo', 'storefront')); ?>"><?php echo storefront_icon('chevron-left', 24); ?></button>
    <button type="button" class="sf-lightbox__btn sf-lightbox__nav sf-lightbox__nav--next" data-lightbox-step="1" aria-label="<?php echo osc_esc_html(__('Next photo', 'storefront')); ?>"><?php echo storefront_icon('chevron-right', 24); ?></button>
    <?php } ?>
    <div class="sf-lightbox__bar">
        <?php if (count($photos) > 1) { ?><span class="sf-lightbox__count" data-lightbox-count aria-live="polite"></span><?php } ?>
        <a class="sf-lightbox__dl sf-btn sf-btn--ghost" data-lightbox-dl target="_blank" rel="noopener" href="#"><?php echo storefront_icon('download', 16, 'sf-btn__icon'); ?><?php _e('Download', 'storefront'); ?></a>
    </div>
</dialog>
<script type="application/json" id="sf-gallery-data"><?php
    echo json_encode(array_map(static function ($p) {
        return array('src' => $p['src'], 'srcset' => $p['srcset'], 'width' => $p['width'], 'height' => $p['height'], 'full' => $p['full'], 'dl' => $p['dl']);
    }, $photos), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?></script>
<?php } ?>
