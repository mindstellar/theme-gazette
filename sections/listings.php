<?php
$featured = $name === 'featured';
if ($featured) {
    osc_get_premiums(4);
    if (!osc_count_premiums()) { return; }
}
?>
<header class="gz-section-head">
    <?php gazette_heading($title, $label); ?>
    <?php if (!$featured) { ?><a href="<?php echo osc_esc_html(osc_search_show_all_url()); ?>"><?php _e('Browse all', 'gazette'); ?> <?php echo storefront_icon('arrow-right', 16); ?></a><?php } ?>
</header>
<?php
if ($featured) { osc_run_hook('home_before_featured'); } else { osc_run_hook('home_before_listings'); }
if ($featured || osc_count_latest_items()) {
    View::getInstance()->_exportVariableToView('listType', $featured ? 'premiums' : 'latestItems');
    osc_current_web_theme_path('common/loop.php');
} else { ?>
    <p><?php _e('No listings yet.', 'gazette'); ?>
    <?php if (storefront_can_post()) { ?><a href="<?php echo osc_esc_html(osc_item_post_url_in_category()); ?>"><?php _e('Post the first listing', 'gazette'); ?></a><?php } ?></p>
<?php }
if ($featured) { osc_run_hook('home_after_featured'); } else { osc_run_hook('home_after_listings'); }
