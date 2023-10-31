<?php


// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}


// Get required template files
require(plugin_dir_path(__FILE__) . '/templates/template-functions.php');


// Create the sermon custom post type required by Advanced Sermons
function asp_register_cpts_sermons() {
// Get Advanced Sermons global variables
    global $asp_archive_slug, $asp_sermon_label, $asp_sermon_label_slug;

    /**
     * Post Type: Sermons.
     **/

    $labels = array(
        "name" => __(asp_sermon_plural($asp_sermon_label), "advanced-sermons"),
        "singular_name" => __("$asp_sermon_label", "advanced-sermons"),
        'menu_name' => __(asp_sermon_plural($asp_sermon_label), "advanced-sermons"),
        "not_found" => __("No" . " " . asp_sermon_plural($asp_sermon_label) . " " . "Found", "advanced-sermons"),
        "featured_image" => __("$asp_sermon_label Image", "advanced-sermons"),
        "remove_featured_image" => __("Remove $asp_sermon_label_slug image", "advanced-sermons"),
        "add_new" => __("Add $asp_sermon_label", "advanced-sermons"),
        "all_items" => __("All" . " " . asp_sermon_plural($asp_sermon_label), "advanced-sermons"),
        'add_new_item' => __("Add New $asp_sermon_label", "advanced-sermons"),
        'new_item' => __("New $asp_sermon_label", "advanced-sermons"),
        'edit_item' => __("Edit $asp_sermon_label", "advanced-sermons"),
        'filter_items_list' => __("Filter" . " " . asp_sermon_plural($asp_sermon_label), "advanced-sermons"),
        "search_items" => __("Search" . " " . asp_sermon_plural($asp_sermon_label), "advanced-sermons"),
        "item_updated" => __("$asp_sermon_label updated.", "advanced-sermons"),
        "view_item" => __("View $asp_sermon_label", "advanced-sermons"),
    );
    $args = array(
        "label" => __("Sermons", "advanced-sermons"),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => false,
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "exclude_from_search" => true,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => true,
        "rewrite" => array("slug" => "$asp_archive_slug", "with_front" => false),
        "query_var" => true,
        "menu_position" => 49,
        "menu_icon" => 'dashicons-book-alt',
        "supports" => array("title", "editor", "thumbnail", "excerpt", "comments"),
    );
    register_post_type("sermons", $args);
}

add_action('init', 'asp_register_cpts_sermons');


// Create sermon series taxonomy
function asp_register_taxes_series() {
    // Get Advanced Sermons global variables
    global $asp_archive_slug;

    /**
     * Taxonomy: Sermon Series.
     **/

    $labels = array(
        "name" => __("Series", "advanced-sermons"),
        "singular_name" => __("Series", "advanced-sermons"),
        "menu_name" => __("Series", "advanced-sermons"),
        "search_items" => __("Search Series", "advanced-sermons"),
        "popular_items" => __("Most popular series", "advanced-sermons"),
        "all_items" => __("All Series", "advanced-sermons"),
        "edit_item" => __("Edit Series", "advanced-sermons"),
        "update_item" => __("Update Series", "advanced-sermons"),
        "add_new" => __("Add New Series", "advanced-sermons"),
        "add_new_item" => __("Add New Series", "advanced-sermons"),
        'view_item' => __("View Series", "advanced-sermons"),
        "back_to_items" => __("Back to Series", "advanced-sermons"),
        'parent_item' => null,
        'parent_item_colon' => null,
    );
    $args = array(
        "label" => __("Series", "advanced-sermons"),
        "labels" => $labels,
        "public" => true,
        "hierarchical" => true,
        "label" => "Series",
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => false,
        "query_var" => true,
        "has_archive" => true,
        "rewrite" => array(
            "slug" => "/$asp_archive_slug/?sermon_series=",
            "with_front" => false,
        ),
        "show_admin_column" => true,
        "show_in_rest" => false,
        "show_in_quick_edit" => true,
    );
    register_taxonomy("sermon_series", array("sermons"), $args);
}

add_action('init', 'asp_register_taxes_series');


// Create sermon speaker taxonomy
function asp_register_taxes_sermon_speaker() {
    // Get Advanced Sermons global variables
    global $asp_archive_slug, $asp_speaker_label, $asp_speaker_label_slug;

    /**
     * Taxonomy: Sermon Speakers.
     **/

    $labels = array(
        "name" => __(asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "singular_name" => __("$asp_speaker_label", "advanced-sermons"),
        "menu_name" => __(asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "search_items" => __("Search" . " " . asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "popular_items" => __("Most popular" . " " . asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "all_items" => __("All" . " " . asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "edit_item" => __("Edit $asp_speaker_label", "advanced-sermons"),
        "update_item" => __("Update $asp_speaker_label", "advanced-sermons"),
        "add_new" => __("Add New $asp_speaker_label", "advanced-sermons"),
        "add_new_item" => __("Add New $asp_speaker_label", "advanced-sermons"),
        'view_item' => __("View $asp_speaker_label", "advanced-sermons"),
        "back_to_items" => __("Back to" . " " . asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        'parent_item' => null,
        'parent_item_colon' => null,
    );
    $args = array(
        "label" => __(asp_speaker_plural($asp_speaker_label), "advanced-sermons"),
        "labels" => $labels,
        "public" => true,
        "hierarchical" => true,
        "label" => "$asp_speaker_label",
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => false,
        "query_var" => true,
        "has_archive" => true,
        "rewrite" => array("slug" => "/$asp_archive_slug/?sermon_speaker=", "with_front" => false),
        "show_admin_column" => true,
        "show_in_rest" => false,
        "show_in_quick_edit" => true,
    );
    register_taxonomy("sermon_speaker", array("sermons"), $args);
}

add_action('init', 'asp_register_taxes_sermon_speaker');


// Create sermon topics taxonomy
function asp_register_taxes_topics() {
    // Get Advanced Sermons global variables
    global $asp_archive_slug, $asp_topic_label, $asp_topic_label_slug;

    /**
     * Taxonomy: Sermon Topics.
     **/

    $labels = array(
        "name" => __(asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "singular_name" => __("$asp_topic_label", "advanced-sermons"),
        "menu_name" => __(asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "search_items" => __("Search" . " " . asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "popular_items" => __("Most popular" . " " . asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "all_items" => __("All" . " " . asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "edit_item" => __("Edit $asp_topic_label", "advanced-sermons"),
        "update_item" => __("Update $asp_topic_label", "advanced-sermons"),
        "add_new" => __("Add New $asp_topic_label", "advanced-sermons"),
        "add_new_item" => __("Add New $asp_topic_label", "advanced-sermons"),
        'view_item' => __("View $asp_topic_label", "advanced-sermons"),
        "back_to_items" => __("Back to" . " " . asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "separate_items_with_commas" => __("Seperate" . " " . asp_topic_plural($asp_topic_label) . " " . "with commas. Limited five" . " " . asp_topic_plural($asp_topic_label),
            "advanced-sermons"),
        "choose_from_most_used" => __("Choose from the most used" . " " . asp_topic_plural($asp_topic_label),
            "advanced-sermons"),
        'parent_item' => null,
        'parent_item_colon' => null,
    );
    $args = array(
        "label" => __(asp_topic_plural($asp_topic_label), "advanced-sermons"),
        "labels" => $labels,
        "public" => true,
        "hierarchical" => true,
        "label" => "$asp_topic_label",
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => false,
        "query_var" => true,
        "has_archive" => true,
        "rewrite" => array("slug" => "/$asp_archive_slug/?sermon_topics=", "with_front" => false),
        "show_admin_column" => true,
        "show_in_rest" => false,
        "show_in_quick_edit" => true,
    );
    register_taxonomy("sermon_topics", array("sermons"), $args);
}

add_action('init', 'asp_register_taxes_topics');


// Create sermon book taxonomy
function asp_register_taxes_book() {
    // Get Advanced Sermons global variables
    global $asp_archive_slug, $asp_book_label, $asp_book_label_slug;

    /**
     * Taxonomy: Sermon Book.
     **/

    $labels = array(
        "name" => __(asp_book_plural($asp_book_label), "advanced-sermons"),
        "singular_name" => __("$asp_book_label", "advanced-sermons"),
        "menu_name" => __(asp_book_plural($asp_book_label), "advanced-sermons"),
        "search_items" => __("Search" . " " . asp_book_plural($asp_book_label), "advanced-sermons"),
        "popular_items" => __("Most popular" . " " . asp_book_plural($asp_book_label), "advanced-sermons"),
        "all_items" => __("All" . " " . asp_book_plural($asp_book_label), "advanced-sermons"),
        "edit_item" => __("Edit $asp_book_label", "advanced-sermons"),
        "update_item" => __("Update $asp_book_label", "advanced-sermons"),
        "add_new" => __("Add New $asp_book_label", "advanced-sermons"),
        "add_new_item" => __("Add New $asp_book_label", "advanced-sermons"),
        'view_item' => __("View $asp_book_label", "advanced-sermons"),
        "back_to_items" => __("Back to" . " " . asp_book_plural($asp_book_label), "advanced-sermons"),
        "separate_items_with_commas" => __("Seperate" . " " . asp_book_plural($asp_book_label) . " " . "with commas. Limited five" . " " . asp_book_plural($asp_book_label),
            "advanced-sermons"),
        "choose_from_most_used" => __("Choose from the most used" . " " . asp_book_plural($asp_book_label),
            "advanced-sermons"),
        'parent_item' => null,
        'parent_item_colon' => null,
    );
    $args = array(
        "label" => __(asp_book_plural($asp_book_label), "advanced-sermons"),
        "labels" => $labels,
        "public" => true,
        "hierarchical" => true,
        "label" => "$asp_book_label",
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => false,
        "query_var" => true,
        "has_archive" => true,
        "rewrite" => array("slug" => "/$asp_archive_slug/?sermon_book=", "with_front" => false),
        "show_admin_column" => true,
        "show_in_rest" => false,
        "show_in_quick_edit" => true,
    );
    register_taxonomy("sermon_book", array("sermons"), $args);
}

add_action('init', 'asp_register_taxes_book');


// Should sermons be included in the default WordPress search results?. Added version 2.6.
add_filter('register_post_type_args', 'asp_rest_post_type_search_arg', 10, 2);
function asp_rest_post_type_search_arg($args, $post_type) {
    $asp_sermon_search = get_option('asp_general_sermon_search');
    // Make sure we are targeting post type sermons
    if ('sermons' === $post_type) {
        if (!empty($asp_sermon_search)) {
            // Update exclude from search to false
            $args['exclude_from_search'] = false;
        }
    }
    return $args;
}


// Adds Advanced Sermons custom css to WordPress theme head
function asp_frontend_custom_css() {
    $asp_frontend_custom_css = get_option('asp_design_custom_css');
    if (!empty($asp_frontend_custom_css)) { ?>
        <!-- Advanced Sermons Custom CSS -->
        <style type="text/css">
            <?php echo $asp_frontend_custom_css; ?>
        </style>
    <?php }
}

add_action('wp_head', 'asp_frontend_custom_css');


// Load Facebook Video Assets if enabled. Added version 2.5.
function asp_load_facebook_video_assets(){
    if (is_singular('sermons')) {
        $asp_misc_facebook_assets = get_option('asp_misc_facebook_assets');
        if (empty($asp_misc_facebook_assets)) { ?>
            <div id="fb-root"></div>
            <script async defer src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2"></script>
        <?php }
    }
}
add_action('wp_head', 'asp_load_facebook_video_assets', 99);


// Disable auto pluralization for sermon, topic, and speaker labels. Added version 2.6.
function asp_sermon_plural($singular = "", $plural = "s") {
    $asp_general_disable_plural = get_option('asp_general_disable_plural');
    global $asp_sermon_label;
    if (!empty($asp_general_disable_plural)) {
        return $singular;
    }
    return "$asp_sermon_label" . "$plural";
}

function asp_topic_plural($singular = "", $plural = "s") {
    $asp_general_disable_plural = get_option('asp_general_disable_plural');
    global $asp_topic_label;
    if (!empty($asp_general_disable_plural)) {
        return $singular;
    }
    return "$asp_topic_label" . "$plural";
}

function asp_speaker_plural($singular = "", $plural = "s") {
    $asp_general_disable_plural = get_option('asp_general_disable_plural');
    global $asp_speaker_label;
    if (!empty($asp_general_disable_plural)) {
        return $singular;
    }
    return "$asp_speaker_label" . "$plural";
}

function asp_book_plural($singular = "", $plural = "s") {
    $asp_general_disable_plural = get_option('asp_general_disable_plural');
    global $asp_book_label;
    if (!empty($asp_general_disable_plural)) {
        return $singular;
    }
    return "$asp_book_label" . "$plural";
}

// Front page sort by menu_order for archive page
add_action('pre_get_posts', function ($query) {
    if (!empty($_GET['sermon_dates']) && !is_admin() && $query->get('post_type') == 'sermons') {
        $dates = explode(' - ', $_GET['sermon_dates']);

        $query->set('date_query', array(
            'relation' => 'AND',
            array(
                'before' => $dates[1] ?? '',
                'inclusive' => true,
            ),
            array(
                'after' => $dates[0] ?? '',
                'inclusive' => true,
            ),
        ));
    }

    if ((!empty($_GET['sermon_series']) || !empty($_GET['sermon_speaker']) || !empty($_GET['sermon_book']) || !empty($_GET['sermon_topics'])) && !is_admin() && $query->get('post_type') == 'sermons') {
        $taxonomies_query = [];
        if (!empty($_GET['sermon_series'])) {
            $taxonomies_query[] = [
                'taxonomy' => 'sermon_series',
                'field' => 'slug',
                'terms' => $_GET['sermon_series']
            ];
        }

        if (!empty($_GET['sermon_speaker'])) {
            $taxonomies_query[] = [
                'taxonomy' => 'sermon_speaker',
                'field' => 'slug',
                'terms' => $_GET['sermon_speaker']
            ];
        }

        if (!empty($_GET['sermon_book'])) {
            $taxonomies_query[] = [
                'taxonomy' => 'sermon_book',
                'field' => 'slug',
                'terms' => $_GET['sermon_book']
            ];
        }

        if (!empty($_GET['sermon_topics'])) {
            $taxonomies_query[] = [
                'taxonomy' => 'sermon_topics',
                'field' => 'slug',
                'terms' => $_GET['sermon_topics']
            ];
        }

        $query->set('tax_query', array(
            'relation' => 'AND',
            $taxonomies_query,
        ));
    }

        return $query;

});
