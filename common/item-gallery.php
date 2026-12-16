<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
?>
<div class="sf-detail__media">
    <figure class="sf-gallery" data-gallery>
        <button type="button" class="sf-gallery__stage" data-gallery-open
                aria-label="<?php echo osc_esc_html(__('View photo full size', 'storefront')); ?>">
            <img class="sf-gallery__backdrop" src="<?php echo osc_esc_html($photos[0]['large']); ?>"
                 srcset="<?php echo osc_esc_html($photos[0]['srcset']); ?>" sizes="64px"
                 alt="" aria-hidden="true" data-gallery-backdrop
                 width="<?php echo (int) $photos[0]['width']; ?>" height="<?php echo (int) $photos[0]['height']; ?>" />
            <img src="<?php echo osc_esc_html($photos[0]['large']); ?>"
                 srcset="<?php echo osc_esc_html($photos[0]['srcset']); ?>" sizes="(min-width: 1100px) 50vw, 100vw"
                 alt="<?php echo osc_esc_html(osc_item_title()); ?>" fetchpriority="high"
                 data-gallery-stage width="<?php echo (int) $photos[0]['width']; ?>" height="<?php echo (int) $photos[0]['height']; ?>" />
            <span class="sf-gallery__zoom"><?php echo storefront_icon('image', 14); ?><?php echo osc_esc_html(count($photos) > 1 ? sprintf(__('%d photos', 'storefront'), count($photos)) : __('View', 'storefront')); ?></span>
        </button>

        <?php if (count($photos) > 1) { ?>
        <ul class="sf-gallery__thumbs">
            <?php foreach ($photos as $i => $p) { ?>
            <li>
                <button type="button" class="sf-gallery__thumb"
                        data-gallery-select="<?php echo (int) $i; ?>"
                        data-large="<?php echo osc_esc_html($p['large']); ?>"
                        data-srcset="<?php echo osc_esc_html($p['srcset']); ?>"
                        data-width="<?php echo (int) $p['width']; ?>" data-height="<?php echo (int) $p['height']; ?>"
                        aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        aria-label="<?php echo osc_esc_html(sprintf(__('Photo %1$d of %2$d', 'storefront'), $i + 1, count($photos))); ?>">
                    <?php echo $p['thumb']; ?>
                </button>
            </li>
            <?php } ?>
        </ul>
        <?php } ?>
    </figure>
</div>
