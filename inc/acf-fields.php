<?php
defined('ABSPATH') || exit;

// ─── SCENT COMPOSITION (ACF field group) ──────────────────────
// Registered in code so the fields appear on every Product edit
// screen automatically once ACF is active — no manual field-group
// setup needed in wp-admin.
add_action('acf/init', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_scent_composition',
        'title' => 'Scent Composition',
        'fields' => [
            [
                'key' => 'field_scent_top_notes',
                'label' => 'Top Notes',
                'name' => 'scent_top_notes',
                'type' => 'textarea',
                'instructions' => 'e.g. Neroli, Bergamot. Not every product has this info — leave empty to hide this column. If Top, Heart, and Base are all left empty, the whole Scent Composition section is hidden.',
                'rows' => 2,
            ],
            [
                'key' => 'field_scent_heart_notes',
                'label' => 'Heart Notes',
                'name' => 'scent_heart_notes',
                'type' => 'textarea',
                'instructions' => 'e.g. Rose, Jasmine',
                'rows' => 2,
            ],
            [
                'key' => 'field_scent_base_notes',
                'label' => 'Base Notes',
                'name' => 'scent_base_notes',
                'type' => 'textarea',
                'instructions' => 'e.g. Sandalwood, White Musk',
                'rows' => 2,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'product',
                ],
            ],
        ],
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'field',
    ]);
});