<?php
// SPDX-License-Identifier: GPL-3.0-or-later
declare(strict_types=1);

// Storefront registers this callback on init and lets child themes supply its definition.
function storefront_menu_places(): void
{
    $post = ['type' => 'builtin', 'ref' => 'post'];
    osc_add_theme_support('menus', [
        'main' => ['label' => __('Main menu', 'gazette'), 'depth' => 3, 'default' => [
            ['type' => 'builtin', 'ref' => 'home'],
            ['type' => 'builtin', 'ref' => 'search'],
            ['type' => 'builtin', 'ref' => 'contact'],
        ]],
        'gazette-guest' => ['label' => __('Guest header', 'gazette'), 'depth' => 3, 'default' => [
            ['type' => 'builtin', 'ref' => 'login'], $post,
        ]],
        'gazette-member' => ['label' => __('Signed-in header', 'gazette'), 'depth' => 3, 'default' => [
            ['type' => 'link', 'url' => osc_user_dashboard_url(), 'label' => __('My account', 'gazette')], $post,
        ]],
        'gazette-market' => ['label' => __('Marketplace', 'storefront'), 'depth' => 3, 'default' => [
            ['type' => 'builtin', 'ref' => 'search'], $post, ['type' => 'builtin', 'ref' => 'contact'],
        ]],
        'gazette-guest-footer' => ['label' => __('Guest account links', 'gazette'), 'depth' => 3, 'default' => [
            ['type' => 'builtin', 'ref' => 'login'], ['type' => 'builtin', 'ref' => 'register'],
        ]],
        'gazette-member-footer' => ['label' => __('Signed-in account links', 'gazette'), 'depth' => 3, 'default' => [
            ['type' => 'link', 'url' => osc_user_dashboard_url(), 'label' => __('Dashboard', 'storefront')],
            ['type' => 'link', 'url' => osc_user_list_items_url(), 'label' => __('My listings', 'storefront')],
            ['type' => 'link', 'url' => osc_user_alerts_url(), 'label' => __('Alerts', 'storefront')],
            ['type' => 'link', 'url' => osc_user_logout_url(), 'label' => __('Sign out', 'storefront')],
        ]],
        'footer' => ['label' => __('Footer', 'storefront'), 'depth' => 3],
        'social' => ['label' => __('Social', 'storefront'), 'depth' => 3],
    ]);
}

function gazette_menu(string $id, string $label, string $class): void
{
    $items = osc_menu($id);
    if (!$items) {
        return;
    }
    echo '<nav class="' . osc_esc_html($class) . '" aria-label="' . osc_esc_html($label) . '">';
    if ($class === 'sf-footer__links') {
        $saved = \mindstellar\menu\MenuService::getInstance()->load($id);
        $heading = trim((string) ($saved['label'] ?? ''));
        echo '<h2>' . osc_esc_html($heading !== '' ? $heading : $label) . '</h2>';
    }
    if ($id === 'main') {
        echo '<details class="gz-navigation" open><summary aria-label="' . osc_esc_html($label) . '"><span></span></summary>';
    }
    gazette_menu_list($items, $id);
    if ($id === 'main') {
        echo '</details>';
    }
    echo '</nav>';
}

function gazette_menu_list(array $items, string $id): void
{
    $header = in_array($id, ['main', 'gazette-guest', 'gazette-member'], true);
    echo '<ul class="gz-menu">';
    foreach ($items as $item) {
        $url = (string) $item['url'];
        $label = osc_esc_html($item['label']);
        if ($id === 'gazette-member-footer' && osc_is_shopper() && in_array($url, [osc_user_list_items_url(), osc_user_alerts_url()], true)) {
            continue;
        }
        $post = $header && $id !== 'main' && $url === osc_item_post_url_in_category();
        echo '<li><a href="' . osc_esc_html($url) . '"' . ($post ? ' class="gz-post"' : '')
            . (storefront_menu_current($url) ? ' aria-current="page"' : '') . '>';
        if ($post) {
            echo storefront_icon('plus', 16);
        }
        if ($id === 'social') {
            echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . storefront_social_icon($url) . '</svg> ';
        }
        if ($id === 'gazette-member' && $url === osc_user_dashboard_url()) {
            echo storefront_icon('user', 20, 'gz-user-icon') . '<span>' . $label . '</span>';
        } else {
            echo $label;
        }
        echo '</a>';
        if (!empty($item['children'])) {
            if ($header) {
                echo '<details><summary aria-label="' . osc_esc_html(sprintf(__('More under %s', 'gazette'), $item['label'])) . '">'
                    . storefront_icon('chevron-down', 16) . '</summary>';
            }
            gazette_menu_list($item['children'], $id);
            if ($header) { echo '</details>'; }
        }
        echo '</li>';
    }
    echo '</ul>';
}
