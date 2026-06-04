<?php
require('wp-load.php');

global $wpdb;

$form_id = 4;
$form = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}fluentform_forms WHERE id = $form_id");
if (!$form) {
    die("Form 4 not found.\n");
}

$fields = json_decode($form->form_fields, true);

if (!isset($fields['fields']) || !is_array($fields['fields'])) {
    die("Form fields is not a valid array.\n");
}

echo "Updating fields schema for Form ID 4:\n";

function process_fields(&$fields_list) {
    foreach ($fields_list as $index => &$field) {
        if (!isset($field['element'])) {
            continue;
        }

        $element = $field['element'];
        echo "Processing field: {$element}\n";

        // Handle nested fields in container columns if any
        if (isset($field['columns']) && is_array($field['columns'])) {
            foreach ($field['columns'] as &$column) {
                if (isset($column['fields']) && is_array($column['fields'])) {
                    process_fields($column['fields']);
                }
            }
        }

        // If this is the specific textarea, rebuild it using valid Fluent Forms textarea schema
        if ($element === 'textarea' && isset($field['attributes']['name']) && $field['attributes']['name'] === 'strategy_target') {
            echo "  -> Rebuilding Text Area field schema using Form 1 textarea schema as base...\n";
            $field = [
                'index' => $index,
                'element' => 'textarea',
                'attributes' => [
                    'name' => 'strategy_target',
                    'value' => '',
                    'id' => '',
                    'class' => '',
                    'placeholder' => 'Tell us about your organic search rankings and conversion growth goals...',
                    'rows' => 4,
                    'cols' => 2
                ],
                'settings' => [
                    'container_class' => '',
                    'label' => 'Primary Strategy Target',
                    'admin_field_label' => 'Primary Strategy Target',
                    'label_placement' => '',
                    'help_message' => '',
                    'validation_rules' => [
                        'required' => [
                            'value' => '',
                            'message' => 'This field is required'
                        ]
                    ],
                    'conditional_logics' => [
                        'type' => 'any',
                        'status' => '',
                        'conditions' => [
                            [
                                'field' => '',
                                'value' => '',
                                'operator' => ''
                            ]
                        ]
                    ]
                ],
                'editor_options' => [
                    'title' => 'Text Area',
                    'icon_class' => 'ff-edit-textarea',
                    'template' => 'inputTextarea'
                ],
                'uniqElKey' => 'el_strategy_target'
            ];
            continue;
        }

        // Avoid modifying structural container elements' attributes/settings unless needed
        $is_layout = in_array($element, ['container', 'grid', 'form_step']);

        if (!$is_layout) {
            // Ensure settings exists
            if (!isset($field['settings']) || !is_array($field['settings'])) {
                $field['settings'] = [];
            }

            // Ensure attributes exists
            if (!isset($field['attributes']) || !is_array($field['attributes'])) {
                $field['attributes'] = [];
            }

            // 1. Ensure attributes.class exists
            if (!isset($field['attributes']['class'])) {
                $field['attributes']['class'] = '';
                echo "  - Added attributes.class\n";
            }

            // 2. Ensure attributes.id exists
            if (!isset($field['attributes']['id'])) {
                $field['attributes']['id'] = '';
                echo "  - Added attributes.id\n";
            }

            // 3. Ensure attributes.placeholder exists
            if (!isset($field['attributes']['placeholder'])) {
                $field['attributes']['placeholder'] = '';
                echo "  - Added attributes.placeholder\n";
            }

            // 4. Ensure settings.container_class exists
            if (!isset($field['settings']['container_class'])) {
                $field['settings']['container_class'] = '';
                echo "  - Added settings.container_class\n";
            }

            // 5. Ensure settings.label_placement exists
            if (!isset($field['settings']['label_placement'])) {
                $field['settings']['label_placement'] = '';
                echo "  - Added settings.label_placement\n";
            }

            // 6. Ensure settings.validation_rules exists
            if (!isset($field['settings']['validation_rules']) || !is_array($field['settings']['validation_rules'])) {
                $field['settings']['validation_rules'] = [];
                echo "  - Added settings.validation_rules\n";
            }
        }
    }
}

process_fields($fields['fields']);

$updated_json = json_encode($fields, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$result = $wpdb->update(
    "{$wpdb->prefix}fluentform_forms",
    ['form_fields' => $updated_json],
    ['id' => $form_id]
);

if ($result !== false) {
    echo "Form ID 4 fields updated in database successfully!\n";
} else {
    echo "Database update failed or no changes made.\n";
}

// Clear any cache if needed
echo "Clearing WordPress and Fluent Forms transients...\n";
delete_transient('fluentform_dashboard_stats_v1');
wp_cache_flush();
echo "Cache cleared.\n";
