<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Get required section and layout files
require( plugin_dir_path( __FILE__ ) . 'sections/archive-filter.php');
require( plugin_dir_path( __FILE__ ) . 'sections/archive-title-template.php');
require( plugin_dir_path( __FILE__ ) . 'sections/sermon-video-template.php');
require( plugin_dir_path( __FILE__ ) . 'layouts/grid-view.php');


// Assign the single sermon template
add_filter( 'single_template', 'asp_sermon_single_template' ) ;
function asp_sermon_single_template($single_template) {
    global $post;
    if ( $post->post_type == 'sermons' ) {
        $single_template = get_stylesheet_directory() . '/advanced-sermons/sermon-single.php';

        if ( ! file_exists( $single_template ) ) {
            // If the override template does NOT exist, fallback to the default single sermon template.
            $single_template = dirname( __FILE__ ) . '/sermon-single.php';
        }
    }
    return $single_template;
}


// Assign the sermon archive template
add_filter( 'archive_template', 'asp_sermon_archive_template' ) ;
function asp_sermon_archive_template($archive_template) {
    global $post;
    if ( is_post_type_archive ( 'sermons' ) ) {
        $archive_template = get_stylesheet_directory() . '/advanced-sermons/archive-sermons.php';

        if ( ! file_exists( $archive_template ) ) {
            // If the override template does NOT exist, fallback to the default archive sermon template.
            $archive_template = dirname( __FILE__ ) . '/archive-sermons.php';
        }
    }
    return $archive_template;
}


// Sermon archive function linked on archive-sermons.php. Handles archive excerpt read more and length
function asp_sermon_excerpt_functions() {
    // Sermon archive read more function
    function asp_sermon_excerpt_more( $more ) {
    $asp_disable_read_more = get_option( 'asp_archive_read_more' );
    global $post, $asp_target_control;
        if (empty($asp_disable_read_more)) {
            if( $post->post_type == 'sermons' ){
                return sprintf( '<a class="read-more" href="%1$s" target="' . $asp_target_control . '"> %2$s</a>', get_permalink( get_the_ID() ), __( 'read more...', 'advanced-sermons' ) );
            }
        }
    }
    // Sermon archive excerpt length
    add_filter( 'excerpt_more', 'asp_sermon_excerpt_more' );
    function asp_sermon_excerpt_length( $length ) {
        $asp_expect_length = esc_attr( get_option('asp_archive_excerpt_length') ?: '15' );
        global $post;
        if( $post->post_type == 'sermons' ){
            return "$asp_expect_length";
        }
    }
    add_filter( 'excerpt_length', 'asp_sermon_excerpt_length', 999 );
}


// Dynamically populate speaker data into sermon archive filter
function asp_filter_terms_dropdown_speaker($taxonomies, $args) {
    global $asp_speaker_label;
    $asp_speaker_terms = get_terms($taxonomies, $args);
    if ( !empty( $asp_speaker_terms ) ) {
        echo '<div class="sermon-field-container series-container">';
        echo "<select name='sermon_speaker' class='asp-filter-speaker'>";
        echo '<option value="">' . __("All", "advanced-sermons") . " " . __( asp_speaker_plural( $asp_speaker_label ), "advanced-sermons") . '</option>';
        foreach( $asp_speaker_terms as $term ){
                $root_url = get_bloginfo('url');
                $term_taxonomy = $term->taxonomy;
                $term_slug = $term->slug;
                $term_name = $term->name;
                $term_count = $term->count;
                $link = $term_slug;
                if ( !empty( $_GET['sermon_speaker'] ) ) {
                     echo "<option ".selected( $_GET['sermon_speaker'], $link )." value='$link'>$term_name ($term_count)</option>";
                } else {
                     echo "<option value='$link'>$term_name ($term_count)</option>";
                }
        }
        echo "</select>";
        echo "</div>";
    }
}


// Dynamically populate topic data into sermon archive filter
function asp_filter_terms_dropdown_topic($taxonomies, $args) {
    global $asp_topic_label;
    $asp_topic_terms = get_terms($taxonomies, $args);
    if ( !empty( $asp_topic_terms ) ) {
        echo '<div class="sermon-field-container series-container">';
        echo "<select name='sermon_topics' class='asp-filter-topic'>";
        echo '<option value="">' . __("All", "advanced-sermons") . " " . __( asp_topic_plural( $asp_topic_label ), "advanced-sermons") . '</option>';
        foreach( $asp_topic_terms as $term ){
                $root_url = get_bloginfo('url');
                $term_taxonomy = $term->taxonomy;
                $term_slug = $term->slug;
                $term_name = $term->name;
                $term_count = $term->count;
                $link = $term_slug;
                if ( !empty( $_GET['sermon_topics'] ) ) {
                     echo "<option ".selected( $_GET['sermon_topics'], $link )." value='$link'>$term_name ($term_count)</option>";
                } else {
                     echo "<option value='$link'>$term_name ($term_count)</option>";
                }
        }
        echo "</select>";
        echo "</div>";
    }
}


// Dynamically populate series data into sermon archive filter
function asp_filter_terms_dropdown_series($taxonomies, $args) {
    $asp_series_terms = get_terms($taxonomies, $args);
    if ( !empty( $asp_series_terms ) ) {
        echo '<div class="sermon-field-container series-container">';
        echo "<select name='sermon_series' class='asp-filter-series'>";
        echo '<option value="">' . __("All Series", "advanced-sermons") . '</option>';
        foreach( $asp_series_terms as $term ){
                $root_url = get_bloginfo('url');
                $term_taxonomy = $term->taxonomy;
                $term_slug = $term->slug;
                $term_name = $term->name;
                $term_count = $term->count;
                $link = $term_slug;
                if ( !empty( $_GET['sermon_series'] ) ) {
                     echo "<option ".selected( $_GET['sermon_series'], $link )." value='$link'>$term_name ($term_count)</option>";
                } else {
                     echo "<option value='$link'>$term_name ($term_count)</option>";
                }
        }
        echo "</select>";
        echo "</div>";
    }
}


// Dynamically populate book data into sermon archive filter
function asp_filter_terms_dropdown_book($taxonomies, $args) {
    $asp_book_terms = get_terms($taxonomies, $args);
    if ( !empty( $asp_book_terms ) ) {
        echo '<div class="sermon-field-container series-container">';
        echo "<select name='sermon_book' class='asp-filter-book'>";
        echo '<option value="">' . __("All Books", "advanced-sermons") . '</option>';
        foreach( $asp_book_terms as $term ){
                $root_url = get_bloginfo('url');
                $term_taxonomy = $term->taxonomy;
                $term_slug = $term->slug;
                $term_name = $term->name;
                $term_count = $term->count;
                $link = $term_slug;
                if ( !empty( $_GET['sermon_book'] ) ) {
                     echo "<option ".selected( $_GET['sermon_book'], $link )." value='$link'>$term_name ($term_count)</option>";
                } else {
                     echo "<option value='$link'>$term_name ($term_count)</option>";
                }
        }
        echo "</select>";
        echo "</div>";
    }
}


// New sermon archive numbered pagination. Added version 2.6.
function asp_numeric_sermon_archive_nav() {
    if( is_singular('sermons') )
        return;
    global $wp_query;
    /* Stop execution if there's only 1 page */
    if( $wp_query->max_num_pages <= 1 )
        return;
    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
    $max   = intval( $wp_query->max_num_pages );
    /* Add current page to the array */
    if ( $paged >= 1 )
        $links[] = $paged;
    /* Add the pages around the current page to the array */
    if ( $paged >= 3 ) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
    if ( ( $paged + 2 ) <= $max ) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
    echo '<div class="asp-sermon-pagination"><ul>' . "\n";
    /* Previous Post Link */
    if ( get_previous_posts_link() )
        printf( '<li>%s</li>' . "\n", get_previous_posts_link( $label = "<i class='fas fa-chevron-left asp-prev-icon'></i>" . __( 'Previous', 'advanced-sermons' ) ) );
    /* Link to first page, plus ellipses if necessary */
    if ( ! in_array( 1, $links ) ) {
        $class = 1 == $paged ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );
        if ( ! in_array( 2, $links ) )
            echo '<li class="asp-pagination-spacing first">...</li>';
    }
    /* Link to current page, plus 2 pages in either direction if necessary */
    sort( $links );
    foreach ( (array) $links as $link ) {
        $class = $paged == $link ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
    }
    /* Link to last page, plus ellipses if necessary */
    if ( ! in_array( $max, $links ) ) {
        if ( ! in_array( $max - 1, $links ) )
            echo '<li class="asp-pagination-spacing second">...</li>' . "\n";
        $class = $paged == $max ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
    }
    /* Next Post Link */
    if ( get_next_posts_link() )
        printf( '<li>%s</li>' . "\n", get_next_posts_link( $label = __( 'Next', 'advanced-sermons' ) . "<i class='fas fa-chevron-right asp-next-icon'></i>" ) );
    echo '</ul></div>' . "\n";
}
