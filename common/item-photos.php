<?php
/*
 * Gazette, a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

// $photos: core's osc_resource_image_data() per photo of the listing, plus its row and download link.
$photos = array();
if (osc_images_enabled_at_items()) {
    while (osc_has_item_resources()) {
        $data = osc_resource_image_data(array('alt' => osc_item_title()));
        if ($data !== array()) {
            $photos[] = $data + array('row' => osc_resource(), 'dl' => osc_resource_download_url());
        }
    }
    osc_reset_resources();
}
