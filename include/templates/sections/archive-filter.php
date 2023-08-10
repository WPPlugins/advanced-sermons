<?php

// Archive Filter Orderby
function asp_archive_filter_orderby() {
		$asp_hide_filter_orderby = get_option( 'asp_archive_hide_filter_orderby' ); ?>
		<!-- Orderby Filter -->
		<?php if ( empty( $asp_hide_filter_orderby ) ) { ?>
		<select name="orderby" class="asp-filter-orderby">
				<?php
				$orderby_options = array(
						'post_date' => __('Order By Date', 'advanced-sermons'),
						'post_title' => __('Order By Title', 'advanced-sermons'),
						'rand' => __('Random Order', 'advanced-sermons'),
				);
				foreach( $orderby_options as $value => $label ) {
					  if ( !empty( $_GET['orderby'] ) ) {
						 	 	echo "<option ".selected( $_GET['orderby'], $value )." value='$value'>$label</option>";
						} else {
							   echo "<option value='$value'>$label</option>";
						}
				}
				?>
		</select>
		<?php }
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_orderby', 10 );


// Archive Filter Order
function asp_archive_filter_order() {
		$asp_hide_filter_order = get_option( 'asp_archive_hide_filter_order' ); ?>
		<!-- Order Filter -->
		<?php if (empty($asp_hide_filter_order)) { ?>
		<select name="order" class="asp-filter-order">
				<?php
				$order_options = array(
						'DESC' => __('Desc', 'advanced-sermons'),
						'ASC' => __('Asc', 'advanced-sermons'),
				);
				foreach( $order_options as $value => $label ) {
					 if ( !empty( $_GET['order'] ) ) {
								echo "<option ".selected( $_GET['order'], $value )." value='$value'>$label</option>";
					 } else {
								echo "<option value='$value'>$label</option>";
					 }
				}
				?>
		</select>
	<?php }
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_order', 20 );


// Archive Filter Paged
function asp_archive_filter_paged() { ?>
		<!-- Paged Filter -->
		<select name="paged" class="asp-filter-paged" style="display: none!important;">
			  <?php
				global $paged;
				$order_options = array(
		         'paged' => $paged,
				);
				foreach( $order_options as $value => $label ) {
						if ( !empty( $_GET['order'] ) ) {
								 echo "<option ".selected( $_GET['order'], $value )." value='$value'>$label</option>";
						} else {
								 echo "<option value='$value'>$label</option>";
						}
				}
			  ?>
		</select>
<?php }
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_paged', 20 );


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
		    $select = asp_filter_terms_dropdown_series($taxonomies, $args);
		    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
		    echo $select;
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
		global $asp_filter_orderby, $asp_filter_order;
		if (empty($asp_hide_filter_speaker)) {
		    $taxonomies = array( 'sermon_speaker' );
		    $args = array( "orderby" => "$asp_speaker_orderby", "hide_empty" => true, "order" => "$asp_speaker_order" );
		    $select = asp_filter_terms_dropdown_speaker($taxonomies, $args);
		    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
		    echo $select;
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
		global $asp_filter_orderby, $asp_filter_order;
		if (empty($asp_hide_filter_topic)) {
				$taxonomies = array( 'sermon_topics' );
				$args = array( "orderby" => "$asp_topic_orderby", "hide_empty" => true, "order" => "$asp_topic_order" );
				$select = asp_filter_terms_dropdown_topic($taxonomies, $args);
				$select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
				echo $select;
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
		global $asp_filter_orderby, $asp_filter_order;
		if ( empty( $asp_hide_filter_book ) ) {
		    $taxonomies = array( 'sermon_book' );
		    $args = array( "orderby" => "$asp_book_orderby", "hide_empty" => true, "order" => "$asp_book_order" );
		    $select = asp_filter_terms_dropdown_book($taxonomies, $args);
		    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
		    echo $select;
		}
}
add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_book', 60 );


// Archive Filter Criteria Box
function asp_filter_criteria_box() {
		global $post, $asp_speaker_label, $asp_topic_label;
		$asp_hide_filtering = get_option( 'asp_archive_hide_filtering' );
		$asp_hide_criteria_box = get_option( 'asp_archive_hide_criteria_box' );
		if ( !empty( $_GET['sermon_speaker'] ) ) { $selected_speaker = $_GET['sermon_speaker']; $selected_speaker_slug = get_term_by('slug', "$selected_speaker", 'sermon_speaker'); $selected_speaker_name = $selected_speaker_slug->name; }
		if ( !empty( $_GET['sermon_topics'] ) ) { $selected_topics = $_GET['sermon_topics']; $selected_topics_slug = get_term_by('slug', "$selected_topics", 'sermon_topics'); $selected_topics_name = $selected_topics_slug->name; }
		if ( !empty( $_GET['sermon_series'] ) ) { $selected_series = $_GET['sermon_series']; $selected_series_slug = get_term_by('slug', "$selected_series", 'sermon_series'); $selected_series_name = $selected_series_slug->name; }
		if ( !empty( $_GET['sermon_book'] ) ) { $selected_book = $_GET['sermon_book']; $selected_book_slug = get_term_by('slug', "$selected_book", 'sermon_book'); $selected_book_name = $selected_book_slug->name; }

		if ( empty( $asp_hide_filtering ) && empty( $asp_hide_criteria_box ) ) {
				if(isset( $selected_speaker_name ) || isset( $selected_topics_name ) || isset( $selected_series_name ) || isset( $selected_book_name ) ) { ?>
						<div class="asp-criteria-box">
								<p class="asp-selected-title"><?php _e( 'Filtered by', 'advanced-sermons' ); ?>:</p>
								<?php if(isset($selected_series_name)) { ?><p class='asp-selected-series'><?php _e( "Series", "advanced-sermons" ); ?>: <?php _e( "$selected_series_name", "advanced-sermons" ); ?></p><?php } ?>
								<?php if(isset($selected_speaker_name)) { ?><p class='asp-selected-speaker'><?php _e( "$asp_speaker_label", "advanced-sermons" ); ?>: <?php _e( "$selected_speaker_name", "advanced-sermons" ); ?></p><?php } ?>
								<?php if(isset($selected_topics_name)) { ?><p class='asp-selected-topic'><?php _e( "$asp_topic_label", "advanced-sermons" ); ?>: <?php _e( "$selected_topics_name", "advanced-sermons" ); ?></p><?php } ?>
								<?php if(isset($selected_book_name)) { ?><p class='asp-selected-book'><?php _e( "Book", "advanced-sermons" ); ?>: <?php _e( "$selected_book_name", "advanced-sermons" ); ?></p><?php } ?>
						</div>
	<?php }
		}
}
add_action( 'asp_hook_filter_criteria_box', 'asp_filter_criteria_box', 10 );
