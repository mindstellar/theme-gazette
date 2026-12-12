<?php
// SPDX-License-Identifier: GPL-3.0-or-later
declare(strict_types=1);

use mindstellar\admin\ui\FormSpec;
use mindstellar\widgets\WidgetStore;
use mindstellar\database\Db;

function gazette_heading(string $title, string $fallback): void
{
    $attributes = osc_customiser_preview()
        ? ' data-field="title" data-default="' . osc_esc_html($fallback) . '"'
        : '';
    echo '<h2' . $attributes . '>' . osc_esc_html($title !== '' ? $title : $fallback) . '</h2>';
}

function gazette_sections(): array
{
    return [
        'cover' => __('Search cover', 'gazette'),
        'directory' => __('Category directory', 'gazette'),
        'latest' => __('Latest listings', 'gazette'),
        'featured' => __('Featured listings', 'gazette'),
    ];
}

osc_add_hook('init', static function (): void {
    $location = 'gazette-board';
    $locations = osc_widget_locations();
    $locations[$location] = ['label' => __('Gazette front page', 'gazette')];
    $locations['gazette-results'] = ['label' => __('Above search results', 'gazette')];
    $locations['gazette-listing'] = ['label' => __('Below listing details', 'gazette')];
    osc_add_theme_support('widget_locations', $locations);

    $types = [];
    foreach (gazette_sections() as $name => $label) {
        $fields = [['name' => 'title', 'label' => __('Heading', 'gazette'), 'type' => 'text', 'translate' => true]];
        if ($name === 'cover') {
            $fields[] = ['name' => 'image', 'label' => __('Cover photograph', 'gazette'), 'type' => 'image'];
        }
        $type = 'gazette.' . $name;
        $types[] = $type;
        osc_register_widget($type, [
            'label' => $label, 'group' => 'Gazette', 'locations' => [$location], 'fields' => $fields,
            'render' => static function (array $config, array $row) use ($name, $label): void {
                $title = trim((string) ($config['title'] ?? ''));
                ob_start();
                require dirname(__DIR__) . '/sections/' . (in_array($name, ['latest', 'featured'], true) ? 'listings' : $name) . '.php';
                $html = trim((string) ob_get_clean());
                if ($html !== '' || osc_customiser_preview()) {
                    echo '<section class="gz-section gz-' . $name . '"';
                    if (osc_customiser_preview()) {
                        echo ' data-sec="' . osc_esc_html((string) ($row['s_key'] ?? $row['pk_i_id'])) . '" data-sec-name="' . osc_esc_html($label) . '"';
                    }
                    echo '>' . $html . '</section>';
                }
            },
        ]);
    }

    (new FormSpec('gazette'))->title('Gazette')->menu('appearance')->section('gazette')
        ->select('edition', __('Edition colour', 'gazette'), [
            'claret' => __('Claret', 'gazette'), 'pine' => __('Pine', 'gazette'), 'ocean' => __('Ocean', 'gazette'),
        ])->default('claret')
        ->select('scheme', __('Appearance', 'gazette'), [
            'auto' => __('Use device setting', 'gazette'), 'light' => __('Light', 'gazette'), 'dark' => __('Dark', 'gazette'),
        ])->default('auto')
        ->select('layout', __('Front page listings', 'gazette'), [
            'digest' => __('Compact columns', 'gazette'), 'gallery' => __('Photo gallery', 'gazette'),
        ])->default('digest')
        ->select('excerpts', __('Ad summaries', 'gazette'), [
            'show' => __('Show descriptions', 'gazette'), 'hide' => __('Hide descriptions', 'gazette'),
        ])->default('show')
        ->select('photo', __('Listing photo width', 'gazette'), [
            'balanced' => __('Half page', 'gazette'), 'wide' => __('Wide', 'gazette'), 'compact' => __('Compact', 'gazette'),
        ])->default('balanced')
        ->select('related', __('Related listings', 'storefront'), [
            'off' => __('Hide', 'gazette'), 'two' => '2', 'four' => '4', 'six' => '6',
        ])->default('four')->register();

    $blocks = ['core.rich_text', 'core.media_text', 'core.menu', 'core.form'];
    osc_add_theme_support('customiser', [
        'locations' => [
            $location => [
                'label' => $locations[$location]['label'],
                'types' => array_merge($types, $blocks),
                'preview' => osc_base_url(),
            ],
            'gazette-results' => [
                'label' => $locations['gazette-results']['label'],
                'types' => $blocks,
                'preview' => osc_search_url(),
            ],
            'gazette-listing' => [
                'label' => $locations['gazette-listing']['label'],
                'types' => $blocks,
                'preview' => osc_base_url() . '?gazette_view=listing',
            ],
        ],
        'settings' => ['page' => 'gazette', 'fields' => ['edition', 'scheme', 'layout', 'excerpts', 'photo', 'related']],
        'swatches' => ['edition' => ['claret' => '#743047', 'pine' => '#25564a', 'ocean' => '#264d70']],
        'live' => ['edition' => 'data-edition', 'scheme' => 'data-theme', 'layout' => 'data-layout',
            'excerpts' => 'data-excerpts', 'photo' => 'data-photo'],
    ]);
});

// Seed only the active theme's board, on the first admin visit. An intentionally empty board stays empty.
osc_add_hook('init_admin', static function (): void {
    if (osc_get_preference('board_installed', 'gazette') === '1' || osc_theme() !== 'gazette') {
        return;
    }
    Db::transaction(static function (): void {
        if (WidgetStore::idsAt('gazette-board') === []) {
            $sections = gazette_sections();
            foreach (array_keys($sections) as $order => $name) {
                WidgetStore::add(['s_description' => $sections[$name], 's_location' => 'gazette-board',
                    'e_kind' => 'HTML', 's_content' => '', 'i_order' => $order,
                    's_type' => 'gazette.' . $name, 's_config' => '{}']);
            }
        }
        osc_set_preference('board_installed', '1', 'gazette');
    });
});

function gazette_widgets(string $location): void
{
    if (!osc_customiser_preview()) {
        osc_show_widgets($location);
        return;
    }
    $rows = osc_customiser_preview_rows($location) ?? Widget::getInstance()->findByLocation($location);
    foreach ($rows as $row) {
        $native = !str_starts_with((string) ($row['s_type'] ?? ''), 'gazette.');
        if ($native) {
            echo '<div data-sec="' . osc_esc_html((string) ($row['s_key'] ?? $row['pk_i_id']))
                . '" data-sec-name="' . osc_esc_html($row['s_description']) . '">';
        }
        osc_render_widget($row);
        if ($native) {
            echo '</div>';
        }
    }
}

osc_add_hook('search_ads_listing_top', static function (): void {
    gazette_widgets('gazette-results');
});
