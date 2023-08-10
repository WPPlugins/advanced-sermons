<?php

/*
Template Name: Sermon Archive
*/

$asp_disallow_comments = get_option( 'asp_general_disable_comments' );
$asp_hide_filtering = get_option( 'asp_archive_hide_filtering' );
$asp_hide_criteria_box = get_option( 'asp_archive_hide_criteria_box' );
$asp_disable_title_image = get_option( 'asp_design_disable_sermon_title_image' );

global $post, $asp_archive_slug, $asp_speaker_label, $asp_speaker_label_slug, $asp_topic_label, $asp_topic_label_slug, $asp_sermon_label, $asp_sermon_label_slug, $asp_date_format;

$asp_general_sermon_layout = get_option( 'asp_general_sermon_layout' );
$asp_language_archive_title = get_option( 'asp_language_archive_title' );
$asp_language_filter_button = get_option( 'asp_language_filter_button' );

// Handles archive excerpt length
asp_sermon_excerpt_functions();
// Handles sermon view count
setSermonsViews(get_the_ID());


// Get filtered criteria values

if (!empty($_GET['sermon_speaker'])) {
		$selected_speaker = $_GET['sermon_speaker'];
		$selected_speaker_slug = get_term_by('slug', "$selected_speaker", 'sermon_speaker');
		$selected_speaker_name = $selected_speaker_slug->name;
}
if (!empty($_GET['sermon_topics'])) {
		$selected_topics = $_GET['sermon_topics'];
		$selected_topics_slug = get_term_by('slug', "$selected_topics", 'sermon_topics');
		$selected_topics_name = $selected_topics_slug->name;
}
if (!empty($_GET['sermon_series'])) {
		$selected_series = $_GET['sermon_series'];
		$selected_series_slug = get_term_by('slug', "$selected_series", 'sermon_series');
		$selected_series_name = $selected_series_slug->name;
}



?>

<?php get_header(); ?>

<div class="sermon-wrapper">

    <!-- Archive Title Section -->

    <div class="sermon-title-holder">
        <div class="sermon-featured-image">
            <?php if ( is_post_type_archive( 'sermons' ) && !is_tax( 'sermon_speaker' ) && !is_tax( 'sermon_topics' ) &&  !is_tax( 'sermon_series' ) ) { ?>
            		<div class="sermon-title"><h1><?php if (empty($asp_language_archive_title)) { _e( "{$asp_sermon_label}s", 'advanced-sermons' ); } else { echo $asp_language_archive_title; } ?></h1></div>
            <?php } ?>
            <?php if ( is_post_type_archive( 'sermons' ) && is_tax( 'sermon_speaker' ) ) { ?>
            		<div class="sermon-title"><h1><?php _e( "$asp_speaker_label", 'advanced-sermons' ); ?>: <?php if(!empty($selected_speaker)) { echo $selected_speaker_name; } ?></h1></div>
            <?php } ?>
            <?php if ( is_post_type_archive( 'sermons' ) && is_tax( 'sermon_topics' ) ) {
            		$asp_sermon_topic = wp_get_post_terms($post->ID, 'sermon_topics', array("fields" => "names")); ?>
            		<div class="sermon-title"><h1><?php _e( "$asp_topic_label", 'advanced-sermons' ); ?>: <?php if(!empty($selected_topics)) { echo $selected_topics_name;  } ?></h1></div>
            <?php } ?>
            <?php if ( is_post_type_archive( 'sermons' ) && is_tax( 'sermon_series' ) ) {
            		$asp_sermon_series = wp_get_post_terms($post->ID, 'sermon_series', array("fields" => "names")); ?>
            		<div class="sermon-title"><h1><?php _e( 'Series:', 'advanced-sermons' ) ?> <?php if(!empty($selected_series)) { echo $selected_series_name;  } ?></h1></div>
            <?php } ?>
        </div>
    </div>

		<?php do_action( 'asp_hook_archive_top_holder' ); ?>

    <div class="sermon-container">
        <div class="sermon-container_inner">
            <div class="asp-archive-container">

						<?php do_action( 'asp_hook_archive_top_container' );

						// Handles pagination filter settings

						{
					  $args = array(
						    'post_type'         => 'sermons',
						    'posts_per_page'    => -1,
						    'paged'             => $paged,
						    'orderby'           => 'date',
						    'order'             => 'DESC'
						);
								$articles = new WP_Query($args );
						}

						?>

						<!-- Filter bar -->

            <div class="sermon-filter-holder <?php if(empty($asp_hide_filtering)) { echo 'show-filter-bar'; } ?>">
            		<?php if (empty($asp_hide_filtering)) { ?>

								<form class='asp-archive-filter'>

								<?php do_action( 'asp_hook_filter_bar_fields' ); ?>

								<input type='submit' name='asp_filter_submit' value='<?php if (empty($asp_language_filter_button)) { _e( 'Filter', 'advanced-sermons' ); } else { echo $asp_language_filter_button; } ?>'>
								</form>

							 	<?php } ?>
            </div>

						<!-- Criteria box -->

						<?php if(empty($asp_hide_filtering) && empty($asp_hide_criteria_box)) { ?>
						<?php if(isset($selected_speaker_name) || isset($selected_topics_name) || isset($selected_series_name)) { ?>
								<div class="asp-criteria-box">
								<p class="asp-selected-title"><?php _e( 'Filtered by', 'advanced-sermons' ) ?>:</p>
								<?php if(isset($selected_speaker_name)) { echo "<p class='asp-selected-speaker'>$asp_speaker_label: $selected_speaker_name</p>"; } ?>
								<?php if(isset($selected_topics_name)) { echo "<p class='asp-selected-topic'>$asp_topic_label: $selected_topics_name</p>"; } ?>
								<?php if(isset($selected_series_name)) { echo "<p class='asp-selected-series'>Series: $selected_series_name</p>"; } ?>
								</div>
						<?php } ?>
						<?php } ?>

            <!-- Archive filter error message -->

            <div class="sermon-filter-error">
		            <?php if (have_posts()) {
		                // Do nothing
		            } else {
		              	echo '<p>No results for your criteria. Please select a different filter combination.</p>';
		            } ?>
            </div>

						<?php do_action( 'asp_hook_archive_after_filter_bar' ); ?>

						<!-- Filter Details -->

						<?php do_action( 'asp_filter_details' ); ?>

            <!-- Archive Content Section -->

            <ul class="sermon-archive-holder">

            <?php if ( have_posts() ) : while( have_posts() ) : the_post(); ?>

								<?php do_action( 'asp_hook_archive_have_posts_top' ); ?>

                <!-- Archive Grid View -->

								<?php if ( empty( $asp_general_sermon_layout ) || $asp_general_sermon_layout == "grid-view" || $asp_general_sermon_layout == "list-view" && !in_array('advanced-sermons-pro/advanced-sermons-pro.php', apply_filters('active_plugins', get_option('active_plugins'))) ) { ?>

              			<?php do_action( 'asp_archive_grid_view' ); ?>

								<?php } else if ( $asp_general_sermon_layout == "list-view" && in_array('advanced-sermons-pro/advanced-sermons-pro.php', apply_filters('active_plugins', get_option('active_plugins'))) ) { ?>

								<!-- Archive List View -->

										<?php do_action( 'asp_archive_list_view' ); ?>

								<?php } ?>

								<?php do_action( 'asp_hook_archive_have_posts_bottom' ); ?>

		            <?php endwhile; ?>
		            <?php wp_reset_postdata(); ?>
		            <?php endif; ?>

	          </ul>


						<!-- Archive Pagination -->

						<div class="asp-sermon-pagination">
								<div class="prev"><?php echo get_previous_posts_link( 'Previous', $articles->max_num_pages ); ?></div>
								<div class="next"><?php echo get_next_posts_link( 'Next', $articles->max_num_pages ); ?></div>
						</div>

						<?php do_action( 'asp_hook_archive_bottom_container' ); ?>

            </div>
        </div>
    </div>

		<?php do_action( 'asp_hook_archive_bottom_holder' ); ?>

</div>


<!-- Archive get footer -->

<?php get_footer(); ?>
