<?php
// Adapted from Storefront. SPDX-License-Identifier: GPL-3.0-or-later
?>
<div class="sf-detail__media">
    <figure class="sf-gallery" data-gallery>
        <button type="button" class="sf-gallery__stage" data-gallery-open
                aria-label="<?php echo osc_esc_html(__('View photo full size', 'storefront')); ?>">
            <?php echo gazette_photo(array(
                'photo' => $photos[0]['row'], 'src' => 'thumbnail', 'sizes' => '64px', 'alt' => '',
                'class' => 'sf-gallery__backdrop', 'loading' => 'eager', 'fetchpriority' => 'low',
                'attrs' => array('aria-hidden' => 'true', 'data-gallery-backdrop' => true),
            )); ?>
            <?php echo gazette_photo(array(
                'photo' => $photos[0]['row'], 'alt' => $photos[0]['alt'], 'sizes' => '(min-width: 1100px) 50vw, 100vw',
                'loading' => 'eager', 'fetchpriority' => 'high', 'attrs' => array('data-gallery-stage' => true),
            )); ?>
            <span class="sf-gallery__zoom"><?php echo storefront_icon('image', 14); ?><?php echo osc_esc_html(count($photos) > 1 ? sprintf(__('%d photos', 'storefront'), count($photos)) : __('View', 'storefront')); ?></span>
        </button>

        <?php if (count($photos) > 1) { ?>
        <ul class="sf-gallery__thumbs">
            <?php // data-large is for the gallery script of Storefront 2.8.0 and older. ?>
            <?php foreach ($photos as $i => $p) { ?>
            <li>
                <button type="button" class="sf-gallery__thumb"
                        data-gallery-select="<?php echo (int) $i; ?>"
                        data-large="<?php echo osc_esc_html($p['src']); ?>"
                        aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        aria-label="<?php echo osc_esc_html(sprintf(__('Photo %1$d of %2$d', 'storefront'), $i + 1, count($photos))); ?>">
                    <?php echo gazette_photo(array('photo' => $p['row'], 'src' => 'thumbnail', 'alt' => '', 'sizes' => '140px')); ?>
                </button>
            </li>
            <?php } ?>
        </ul>
        <?php } ?>
    </figure>
</div>
