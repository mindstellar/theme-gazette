<?php
/*
 * Gazette, a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

/** Whether the core has photo sizes and the installed Storefront has the gallery script that swaps them. */
function gazette_has_photo_sizes(): bool
{
    return function_exists('osc_resource_image') && function_exists('storefront_photo');
}

/** osc_resource_image_data() of Shopclass 7.3, or the one file asked for without photo sizes. */
function gazette_photo_data(array $args = array()): array
{
    if (gazette_has_photo_sizes()) {
        return osc_resource_image_data($args);
    }
    $photo = $args['photo'] ?? osc_resource();
    if (!is_array($photo) || $photo === array()) {
        return array();
    }
    $size = $args['src'] ?? 'preview';

    return array(
        'src'    => osc_get_resource_url($photo, in_array($size, array('thumbnail', 'preview'), true) ? $size : ''),
        'srcset' => '',
        'width'  => 0,
        'height' => 0,
        'full'   => osc_get_resource_url($photo),
        'alt'    => (string) ($args['alt'] ?? osc_resource_alt()),
    );
}

/** The <img> of a listing photo: osc_resource_image() of Shopclass 7.3, or a plain one without photo sizes. */
function gazette_photo(array $args = array()): string
{
    if (gazette_has_photo_sizes()) {
        return osc_resource_image($args);
    }
    $data = gazette_photo_data($args);
    if ($data === array()) {
        return '';
    }
    $attrs = array('src' => $data['src'], 'alt' => $data['alt'], 'loading' => $args['loading'] ?? 'lazy', 'decoding' => 'async')
        + array_intersect_key($args, array('class' => 1, 'fetchpriority' => 1)) + ($args['attrs'] ?? array());
    $html = '<img';
    foreach ($attrs as $name => $value) {
        $html .= ' ' . $name . ($value === true ? '' : '="' . osc_esc_html((string) $value) . '"');
    }

    return $html . '>';
}
