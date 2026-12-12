<?php
// SPDX-License-Identifier: GPL-3.0-or-later
// Build the canonical listing URL in the visitor's locale so a redirect cannot drop the preview flag.
if (osc_customiser_preview() && Params::getParamString('gazette_view') === 'listing') {
    $items = (new Search())->getLatestItems(1, [], true) ?: (new Search())->getLatestItems(1);
    if ($items) {
        $url = osc_item_url_from_item(reset($items));
        osc_redirect_to(\mindstellar\widgets\CustomiserScreen::previewUrl($url), 302);
        return;
    }
    osc_current_web_theme_path('common/header.php');
    echo '<div class="sf-container gz-board"><p>' . osc_esc_html(__('No listings yet.', 'gazette')) . '</p>';
    gazette_widgets('gazette-listing');
    echo '</div>';
    osc_current_web_theme_path('common/footer.php');
    return;
}

storefront_enqueue_search();
osc_current_web_theme_path('common/header.php');
?>
<div class="sf-container gz-board">
    <h1 class="sf-sr-only"><?php echo osc_esc_html(osc_page_title()); ?></h1>
    <?php if (osc_customiser_preview() || osc_get_preference('board_installed', 'gazette') === '1') {
        gazette_widgets('gazette-board');
    } else {
        foreach (gazette_sections() as $name => $label) {
            osc_render_widget(['s_type' => 'gazette.' . $name, 'pk_i_id' => 0]);
        }
    } ?>
</div>
<?php osc_current_web_theme_path('common/footer.php'); ?>
