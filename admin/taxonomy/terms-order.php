<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

function asp_taxonomies_keys() {
    return [
        'sermon_speaker' => 'speaker',
        'sermon_series' => 'series',
        'sermon_topics' => 'topic',
        'sermon_book' => 'book',
    ];
}

// Enable JS for archive drag & drop ordering for taxonomies
add_action('admin_enqueue_scripts', 'asp_archive_drag_drop');
function asp_archive_drag_drop()
{
    global $asp_plugin_version;

    $screen = get_current_screen();
    if($screen->post_type !== 'sermons' || strpos($screen->id, 'edit-sermon_') !== 0) {
        return false;
    }

    wp_enqueue_script('asp-drag-drop', ASPURL . '/admin/settings/js/asp-drag-drop.js', ['jquery-ui-sortable'], $asp_plugin_version);

    wp_localize_script('asp-drag-drop', 'asp_ajax', [
        'url' => admin_url( 'admin-ajax.php' ),
        '_nonce' => wp_create_nonce( 'asp_archive_sort_nonce'),
        'taxonomy' => $screen->taxonomy,
        'post_type' => $screen->post_type,
    ]);
}


// Handle ordering save request
add_action('wp_ajax_asp_archive_order', 'asp_save_archive_order');
function asp_save_archive_order() {
    global $wpdb;

    if(!isset($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'asp_archive_sort_nonce')) {
        return;
    }

    $order = [];

    wp_parse_str($_POST['order'], $order);
    $order = isset($order['tag']) ? $order['tag'] : [];

    if(!$order) {
        wp_send_json_success();
    }

    $terms_order = $wpdb->get_col(
        "SELECT meta_value FROM {$wpdb->termmeta} WHERE term_id IN(" . join(',', array_values($order)). ") AND meta_key = 'asp_term_order' ORDER BY meta_value"
    );

    foreach($order as $key => $term_id) {
        $term_order = isset($terms_order[ $key ]) && $terms_order[ $key ] > 0 ? $terms_order[ $key ] : $key * 100;
        update_term_meta($term_id, 'asp_term_order', $term_order);
    }

    wp_send_json_success();
}


// Order terms in query
add_action('parse_term_query', 'asp_term_orderby', 999);
function asp_term_orderby($query) {
    $orderby = null;
    $taxonomies = asp_taxonomies_keys();

    if(is_array($query->query_vars['taxonomy']) && in_array($query->query_vars['taxonomy'][0], array_keys($taxonomies))) {
        $orderby = get_option(
            'asp_archive_' . $taxonomies[$query->query_vars['taxonomy'][0]] . '_dropdown_orderby'
        );
    }

    if(is_admin() || $orderby === 'custom_order') {
        $query->query_vars['orderby'] = 'meta_value';
        $query->query_vars['meta_query'] = [
            'relation' => 'OR',
            array(
                'key'     => 'asp_term_order',
                'compare' => 'EXISTS',
            ),
            array(
                'key'     => 'asp_term_order',
                'compare' => 'NOT EXISTS',
            )
        ];
    }
}


// Add drag icon to taxonomy columns
add_action('admin_init', 'asp_taxonomy_order_init');
function asp_taxonomy_order_init() {
    $taxonomies = asp_taxonomies_keys();

    foreach($taxonomies as $taxonomy => $key) {
        add_filter( "manage_edit-{$taxonomy}_columns", 'asp_taxonomy_column_order', 1);
        add_filter( "manage_{$taxonomy}_custom_column", 'asp_taxonomy_column_order_content', 1, 3);
    }
}

function asp_taxonomy_column_order($columns) {
    $columns['asp_order'] = '';
    return $columns;
}

function asp_taxonomy_column_order_content($output, $column_name, $term_id) {
    if($column_name !== 'asp_order') {
        return '';
    }

	return '<div class="asp-draggable"><span class="dashicons dashicons-menu"></span></div>';
}
