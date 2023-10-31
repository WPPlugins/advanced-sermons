<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// Archive Filter Search
function asp_archive_filter_search() {
		$asp_language_search_keyword_placeholder = get_option( 'asp_language_search_keyword_placeholder' );
		?><div class="sermon-search-container">
            <input id="asp-search-field" type="text" class="asp-filter-search" placeholder="<?php if (empty($asp_language_search_keyword_placeholder)) { _e( 'Keyword', 'advanced-sermons' ); } else { _e( "$asp_language_search_keyword_placeholder", "advanced-sermons" ); } ?>" value="<?php echo esc_html( get_search_query() ); ?>" name="s" />
		</div><?php }
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_search', 10 );


// Archive Filter Order
function asp_archive_filter_order() {
		$asp_hide_filter_order = get_option( 'asp_archive_hide_filter_order' );
		$asp_language_order_newest_placeholder = get_option( 'asp_language_order_newest_placeholder' );
		$asp_language_order_oldest_placeholder = get_option( 'asp_language_order_oldest_placeholder' );

		// Handles newest placeholder translation
		if (empty($asp_language_order_newest_placeholder)) {
		    $newest_text = __('Newest', 'advanced-sermons');
		} else {
		    $newest_text = __($asp_language_order_newest_placeholder, 'advanced-sermons');
		}

		// Handles oldest placeholder translation
		if (empty($asp_language_order_oldest_placeholder)) {
		    $oldest_text = __('Oldest', 'advanced-sermons');
		} else {
		    $oldest_text = __($asp_language_order_oldest_placeholder, 'advanced-sermons');
		}

		?>
		<?php if (empty($asp_hide_filter_order)) { ?><div class="sermon-field-container order-container">
            <select name="order" class="asp-filter-order">
                <?php
                $order_options = array(
                    'DESC' => $newest_text,
                    'ASC' => $oldest_text,
                );
                foreach( $order_options as $value => $label ) {
                     if ( !empty( $_REQUEST['order'] ) ) {
                        echo "<option ".selected( $_REQUEST['order'], $value )." value='$value'>$label</option>";
                     } else {
                        echo "<option value='$value'>$label</option>";
                     }
                }
                ?>
            </select>
        </div><?php }
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_order', 20 );


// Archive Filter Dropdown Series
function asp_archive_filter_series() {
		$asp_series_orderby = get_option( 'asp_archive_series_dropdown_orderby' );
		if ( !empty( $asp_series_orderby ) ) { $asp_series_orderby = $asp_series_orderby; } else { $asp_series_orderby = 'name'; }
		$asp_series_order = get_option( 'asp_archive_series_dropdown_order' );
		if ( !empty( $asp_series_order ) ) { $asp_series_order = $asp_series_order; } else { $asp_series_order = 'ASC'; }

		$asp_hide_filter_series = get_option( 'asp_archive_hide_filter_series' );
		if ( empty( $asp_hide_filter_series ) ) {
		    $taxonomies = array( 'sermon_series' );
		    $args = array( "orderby" => "$asp_series_orderby", "hide_empty" => true, "order" => "$asp_series_order" );
		    asp_filter_terms_dropdown_series($taxonomies, $args);
		}
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_series', 30 );


// Archive Filter Dropdown Speaker
function asp_archive_filter_speaker() {
		$asp_speaker_orderby = get_option( 'asp_archive_speaker_dropdown_orderby' );
		if ( !empty( $asp_speaker_orderby ) ) { $asp_speaker_orderby = $asp_speaker_orderby; } else { $asp_speaker_orderby = 'name'; }
		$asp_speaker_order = get_option( 'asp_archive_speaker_dropdown_order' );
		if ( !empty( $asp_speaker_order ) ) { $asp_speaker_order = $asp_speaker_order; } else { $asp_speaker_order = 'ASC'; }

		$asp_hide_filter_speaker = get_option( 'asp_archive_hide_filter_speaker' );

		if (empty($asp_hide_filter_speaker)) {
		    $taxonomies = array( 'sermon_speaker' );
		    $args = array( "orderby" => "$asp_speaker_orderby", "hide_empty" => true, "order" => "$asp_speaker_order" );
		    asp_filter_terms_dropdown_speaker($taxonomies, $args);
		}
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_speaker', 40 );


// Archive Filter Dropdown Topic
function asp_archive_filter_topic() {
		$asp_topic_orderby = get_option( 'asp_archive_topic_dropdown_orderby' );
		if ( !empty( $asp_topic_orderby ) ) { $asp_topic_orderby = $asp_topic_orderby; } else { $asp_topic_orderby = 'name'; }
		$asp_topic_order = get_option( 'asp_archive_topic_dropdown_order' );
		if ( !empty( $asp_topic_order ) ) { $asp_topic_order = $asp_topic_order; } else { $asp_topic_order = 'ASC'; }

		$asp_hide_filter_topic = get_option( 'asp_archive_hide_filter_topic' );

		if (empty($asp_hide_filter_topic)) {
            $taxonomies = array( 'sermon_topics' );
            $args = array( "orderby" => "$asp_topic_orderby", "hide_empty" => true, "order" => "$asp_topic_order" );
            asp_filter_terms_dropdown_topic($taxonomies, $args);
		}
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_topic', 50 );


// Archive Filter Dropdown Book
function asp_archive_filter_book() {
		$asp_book_orderby = get_option( 'asp_archive_book_dropdown_orderby' );
		if ( !empty( $asp_book_orderby ) ) { $asp_book_orderby = $asp_book_orderby; } else { $asp_book_orderby = 'name'; }
		$asp_book_order = get_option( 'asp_archive_book_dropdown_order' );
		if ( !empty( $asp_book_order ) ) { $asp_book_order = $asp_book_order; } else { $asp_book_order = 'ASC'; }

		$asp_hide_filter_book = get_option( 'asp_archive_hide_filter_book' );

		if ( empty( $asp_hide_filter_book ) ) {
		    $taxonomies = array( 'sermon_book' );
		    $args = array( "orderby" => "$asp_book_orderby", "hide_empty" => true, "order" => "$asp_book_order" );
		    asp_filter_terms_dropdown_book($taxonomies, $args);
		}
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_book', 60 );


// Archive Filter Data Range
function asp_archive_filter_date_range() {
    $asp_hide_date_range = get_option( 'asp_archive_hide_date_range' );
    if($asp_hide_date_range) {
        return;
    }

    asp_filter_data_range();
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_date_range', 15 );


// Archive Filter Criteria Box
function asp_filter_criteria_box($args) {
    global $asp_speaker_label, $asp_topic_label, $asp_book_label, $asp_archive_slug, $asp_date_format;
    $asp_hide_filtering = get_option( 'asp_archive_hide_filtering' );
    $asp_hide_criteria_box = get_option( 'asp_archive_hide_criteria_box' );
    $asp_language_filter_clear_all = get_option( 'asp_language_filter_clear_all' );

    $sermon_topic = $args['sermon_topics'] ?? $_REQUEST['sermon_topics'] ?? '';
    $sermon_book = $args['sermon_book'] ?? $_REQUEST['sermon_book'] ?? '';
    $sermon_speaker = $args['sermon_speaker'] ?? $_REQUEST['sermon_speaker'] ?? '';
    $sermon_series = $args['sermon_series'] ?? $_REQUEST['sermon_series'] ?? '';
    $sermon_search = $args['s'] ?? $_REQUEST['s'] ?? '';
    $dates = $args['sermon_dates'] ?? $_REQUEST['sermon_dates'] ?? '';

    if (!empty($dates)) {
        $dates = explode(' - ', $dates);

        $date_start = $dates[0];
        $date_end = $dates[1];
    }

		// Default to 'F j, Y' if $asp_date_format is not changed in setings
		if (empty($asp_date_format)) {
		    $asp_date_format = 'F j, Y';
		}

    if ( !empty( $sermon_search ) ) { $selected_keyword = $sermon_search; }
    if ( !empty( $sermon_speaker ) ) { $selected_speaker = $sermon_speaker; $selected_speaker_slug = get_term_by('slug', "$selected_speaker", 'sermon_speaker'); $selected_speaker_name = $selected_speaker_slug->name; }
    if ( !empty( $sermon_topic ) ) { $selected_topics = $sermon_topic; $selected_topics_slug = get_term_by('slug', "$selected_topics", 'sermon_topics'); $selected_topics_name = $selected_topics_slug->name; }
    if ( !empty( $sermon_series ) ) { $selected_series = $sermon_series; $selected_series_slug = get_term_by('slug', "$selected_series", 'sermon_series'); $selected_series_name = $selected_series_slug->name; }
    if ( !empty( $sermon_book ) ) { $selected_book = $sermon_book; $selected_book_slug = get_term_by('slug', "$selected_book", 'sermon_book'); $selected_book_name = $selected_book_slug->name; }

		// We apply a filter to modify the if statement's condition.
    $asp_filter_selected_taxonomy = apply_filters('asp_filter_selected_taxonomy', isset( $selected_keyword ) || isset( $selected_speaker_name ) || isset( $selected_topics_name ) || isset( $selected_series_name ) || isset( $selected_book_name ) || isset($date_start) || isset($date_end) );

    if ( empty( $asp_hide_filtering ) && empty( $asp_hide_criteria_box ) ) {
        if ( $asp_filter_selected_taxonomy ) { ?>
            <div class="asp-criteria-box">
                <p class="asp-selected-title"><?php _e( 'Filtered by', 'advanced-sermons' ); ?>:</p>
                <?php if(isset($selected_keyword)) { ?>
										<p class='asp-selected-keyword'>
												<?php _e( "Keyword", "advanced-sermons" ); ?>:
												<?php _e( "$selected_keyword", "advanced-sermons" ); ?>
										</p>
								<?php } ?>
                <?php if(isset($selected_series_name)) { ?>
										<p class='asp-selected-series'>
												<?php _e( "Series", "advanced-sermons" ); ?>:
												<?php _e( "$selected_series_name", "advanced-sermons" ); ?>
										</p>
								<?php } ?>
                <?php if(isset($selected_speaker_name)) { ?>
										<p class='asp-selected-speaker'>
												<?php _e( "$asp_speaker_label", "advanced-sermons" ); ?>:
												<?php _e( "$selected_speaker_name", "advanced-sermons" ); ?>
										</p>
								<?php } ?>
                <?php if(isset($selected_topics_name)) { ?>
										<p class='asp-selected-topic'>
												<?php _e( "$asp_topic_label", "advanced-sermons" ); ?>:
												<?php _e( "$selected_topics_name", "advanced-sermons" ); ?>
										</p>
								<?php } ?>
                <?php if(isset($selected_book_name)) { ?>
										<p class='asp-selected-book'>
												<?php _e( "$asp_book_label", "advanced-sermons" ); ?>:
												<?php _e( "$selected_book_name", "advanced-sermons" ); ?>
										</p>
								<?php } ?>
								<?php if(!empty($date_start)) { ?>
								    <p class='asp-selected-date'>
								        <?php _e( "From", "advanced-sermons" ); ?>:
								        <?php _e( date($asp_date_format, strtotime($date_start)), "advanced-sermons" ); ?>
								    </p>
								<?php } ?>
								<?php if(!empty($date_end)) { ?>
								    <p class='asp-selected-date'>
								        <?php _e( "To", "advanced-sermons" ); ?>:
								        <?php _e( date($asp_date_format, strtotime($date_end)), "advanced-sermons" ); ?>
								    </p>
								<?php } ?>
								<?php echo apply_filters('asp_custom_filter_criteria', ''); ?>
                <a class="asp-clear-filter-criteria" href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>" target="_self"><?php if (empty($asp_language_filter_clear_all)) { _e( 'Clear', 'advanced-sermons' ); } else { _e( "$asp_language_filter_clear_all", "advanced-sermons" ); } ?></a>
            </div>
        <?php }
    }
}
add_action( 'asp_hook_filter_criteria_box', 'asp_filter_criteria_box', 10 );
