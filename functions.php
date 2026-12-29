<?php
// SPDX-License-Identifier: GPL-3.0-or-later
declare(strict_types=1);

defined('ABS_PATH') || exit;

require_once __DIR__ . '/inc/customiser.php';
require_once __DIR__ . '/inc/menus.php';
require_once __DIR__ . '/inc/photo.php';

function gazette_home_url(): string
{
    return function_exists('osc_home_url') ? osc_home_url() : osc_base_url();
}

function gazette_language_field(): string
{
    return function_exists('osc_language_field') ? osc_language_field() : '';
}

function gazette_setting(string $key, string $fallback): string
{
    $value = osc_customiser_draft_value('gazette', $key) ?? osc_get_preference($key, 'gazette');
    return is_string($value) && $value !== '' ? $value : $fallback;
}

osc_add_hook('header', static function (): void {
    osc_enqueue_style('gazette', osc_asset_url_versioned(osc_current_web_theme_url('css/gazette.css')));
    osc_register_script('gazette-navigation', osc_asset_url_versioned(osc_current_web_theme_url('js/navigation.js')));
    osc_enqueue_script('gazette-navigation');
    if (osc_customiser_preview()) {
        osc_register_script('gazette-customise', osc_asset_url_versioned(osc_current_web_theme_url('js/customise.js')));
        osc_enqueue_script('gazette-customise');
    }
    if (osc_is_home_page() || osc_is_ad_page() || osc_is_search_page()) {
        osc_enqueue_style('osc-page-blocks');
    }
}, 6);

// Storefront calls this before the shared post and edit forms.
function storefront_post_intro($edit): string
{
    if ($edit) {
        return osc_moderate_admin_edit()
            ? __('Fill in the details below. An admin approves your changes before they go live.', 'storefront')
            : '';
    }
    if (osc_moderate_admin_post()) {
        return __('Fill in the details below. An admin approves each listing before it goes live.', 'storefront');
    }
    $actor = \mindstellar\auth\Actor::visitor();
    return \mindstellar\listing\ListingPolicy::newListingStatus($actor) === 'INACTIVE'
        ? __('Fill in the details below. We email you a link to confirm your listing before it goes live.', 'storefront')
        : '';
}
