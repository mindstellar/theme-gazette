<?php
// SPDX-License-Identifier: GPL-3.0-or-later
if (!osc_count_item_meta()) {
    return;
}

$fields = [];
while (osc_has_item_meta()) {
    $meta = osc_item_meta();
    if (!osc_field_is_visible($meta)) {
        continue;
    }
    $type = osc_field_resolve_type($meta);
    $raw = is_scalar($meta['s_value'] ?? null) ? trim((string) $meta['s_value']) : '';
    if ($type === 'CHECKBOX' && $raw !== '1') {
        continue;
    }
    $value = osc_item_meta_value();
    if (trim((string) $value) === '') {
        continue;
    }
    if ($raw !== '' && ($type === 'PHONE' || $type === 'EMAIL')) {
        $href = $type === 'PHONE' ? 'tel:' . preg_replace('/[^0-9+]/', '', $raw) : 'mailto:' . $raw;
        $value = '<a href="' . osc_esc_html($href) . '">' . osc_esc_html($raw) . '</a>';
    }
    $fields[osc_item_meta_id()] = ['name' => osc_item_meta_name(), 'value' => $value];
}
if (!$fields) {
    return;
}

$groups = [];
foreach (osc_get_category_field_groups(osc_item_category_id()) as $group) {
    $rows = [];
    foreach ($group['fields'] ?? [] as $field) {
        $id = $field['pk_i_id'];
        if (isset($fields[$id])) {
            $rows[] = $fields[$id];
            unset($fields[$id]);
        }
    }
    if ($rows) {
        $groups[] = ['title' => $group['s_name'], 'rows' => $rows];
    }
}
if ($fields) {
    $groups[] = ['title' => $groups ? __('Other details', 'storefront') : '', 'rows' => $fields];
}
?>
<section class="sf-detail__section">
    <h2><?php echo osc_esc_html(count($groups) === 1 && $groups[0]['title'] !== ''
        ? $groups[0]['title'] : __('Details', 'storefront')); ?></h2>
    <?php foreach ($groups as $group) { ?>
        <?php if (count($groups) > 1 && $group['title'] !== '') { ?>
            <h3 class="sf-spec-group__title"><?php echo osc_esc_html($group['title']); ?></h3>
        <?php } ?>
        <dl class="gz-specs">
            <?php foreach ($group['rows'] as $row) { ?>
                <div>
                    <dt><?php echo osc_esc_html($row['name']); ?></dt>
                    <dd><?php echo $row['value']; ?></dd>
                </div>
            <?php } ?>
        </dl>
    <?php } ?>
</section>
