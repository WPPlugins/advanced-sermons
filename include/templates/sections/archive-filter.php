<?php

// Archive Filter Orderby

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_orderby', 10 );
function asp_archive_filter_orderby() {

$asp_hide_filter_orderby = get_option( 'asp_archive_hide_filter_orderby' ); ?>

		<!-- Orderby Filter -->
		<?php if (empty($asp_hide_filter_orderby)) { ?>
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


// Archive Filter Order

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_order', 20 );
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


// Archive Filter Paged

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_paged', 20 );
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


// Archive Filter Speaker

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_speaker', 30 );
function asp_archive_filter_speaker() {
$asp_hide_filter_speaker = get_option( 'asp_archive_hide_filter_speaker' ); ?>

		<!-- Get sermon speaker data -->
    <?php
		if (empty($asp_hide_filter_speaker)) {
    $taxonomies = array('sermon_speaker');
    $args = array('orderby'=>'name','hide_empty'=>true, 'order' => 'ASC');
    $select = asp_filter_terms_dropdown_speaker($taxonomies, $args);
    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
    			echo $select;
		}
}


// Archive Filter Topic

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_topic', 40 );
function asp_archive_filter_topic() {
$asp_hide_filter_topic = get_option( 'asp_archive_hide_filter_topic' ); ?>


		<!-- Get sermon topic data -->
		<?php
		if (empty($asp_hide_filter_topic)) {
		$taxonomies = array('sermon_topics');
		$args = array('orderby'=>'term_id','hide_empty'=>true, 'order' => 'DESC');
		$select = asp_filter_terms_dropdown_topic($taxonomies, $args);
		$select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
					echo $select;
		}
}


// Archive Filter Series

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_series', 50 );
function asp_archive_filter_series() {
$asp_hide_filter_series = get_option( 'asp_archive_hide_filter_series' ); ?>

		<!-- Get sermon series data -->
    <?php
		if (empty($asp_hide_filter_series)) {
    $taxonomies = array('sermon_series');
    $args = array('orderby'=>'term_id','hide_empty'=>true, 'order' => 'DESC');
    $select = asp_filter_terms_dropdown_series($taxonomies, $args);
    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
    			echo $select;
		}
}


// Archive Filter Criteria Box

add_action( 'asp_hook_filter_criteria_box', 'asp_filter_criteria_box', 10 );
function asp_filter_criteria_box() {

global $post, $asp_speaker_label, $asp_topic_label;
$asp_hide_filtering = get_option( 'asp_archive_hide_filtering' );
$asp_hide_criteria_box = get_option( 'asp_archive_hide_criteria_box' );
if (!empty($_GET['sermon_speaker'])) { $selected_speaker = $_GET['sermon_speaker']; $selected_speaker_slug = get_term_by('slug', "$selected_speaker", 'sermon_speaker'); $selected_speaker_name = $selected_speaker_slug->name; }
if (!empty($_GET['sermon_topics'])) { $selected_topics = $_GET['sermon_topics']; $selected_topics_slug = get_term_by('slug', "$selected_topics", 'sermon_topics'); $selected_topics_name = $selected_topics_slug->name; }
if (!empty($_GET['sermon_series'])) { $selected_series = $_GET['sermon_series']; $selected_series_slug = get_term_by('slug', "$selected_series", 'sermon_series'); $selected_series_name = $selected_series_slug->name; }

if(empty($asp_hide_filtering) && empty($asp_hide_criteria_box)) {
if(isset($selected_speaker_name) || isset($selected_topics_name) || isset($selected_series_name)) { ?>
		<div class="asp-criteria-box">
				<p class="asp-selected-title"><?php _e( 'Filtered by', 'advanced-sermons' ); ?>:</p>
				<?php if(isset($selected_speaker_name)) { ?><p class='asp-selected-speaker'><?php _e( "$asp_speaker_label", "advanced-sermons" ); ?>: <?php echo $selected_speaker_name ?></p><?php } ?>
				<?php if(isset($selected_topics_name)) { ?><p class='asp-selected-topic'><?php _e( "$asp_topic_label", "advanced-sermons" ); ?>: <?php echo $selected_topics_name ?></p><?php } ?>
				<?php if(isset($selected_series_name)) { ?><p class='asp-selected-series'><?php _e( "Series", "advanced-sermons" ); ?>: <?php echo $selected_series_name ?></p><?php } ?>
		</div>
<?php }
	 }
}
