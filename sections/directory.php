<?php if (osc_count_categories() === 0) { return; } ?>
<?php gazette_heading($title, __('By category', 'gazette')); ?>
<ul class="gz-index">
<?php osc_goto_first_category(); while (osc_has_categories()) { ?>
    <li><a href="<?php echo osc_esc_html(osc_search_category_url()); ?>">
        <span><?php echo osc_esc_html(osc_category_name()); ?></span>
        <span class="gz-count" aria-label="<?php $count = (int) osc_category_total_items(); echo osc_esc_html(sprintf(_n('%d listing', '%d listings', $count, 'gazette'), $count)); ?>"><?php echo $count; ?></span>
    </a></li>
<?php } ?>
</ul>
