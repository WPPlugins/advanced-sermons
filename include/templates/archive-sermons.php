<?php

/*
Template Name: Sermon Archive
*/

$asp_disallow_comments = get_option( 'asp_general_disable_comments' );
$asp_hide_filtering = get_option( 'asp_archive_hide_filtering' );
$asp_hide_criteria_box = get_option( 'asp_archive_hide_criteria_box' );
$asp_disable_title_image = get_option( 'asp_design_disable_sermon_title_image' );
$asp_general_sermon_layout = get_option( 'asp_general_sermon_layout' );
$asp_language_filter_button = get_option( 'asp_language_filter_button' );

global $post, $asp_archive_slug, $asp_speaker_label, $asp_speaker_label_slug, $asp_topic_label, $asp_topic_label_slug, $asp_sermon_label, $asp_sermon_label_slug, $asp_date_format;

// Handles archive excerpt length
asp_sermon_excerpt_functions();

// Handles sermon view count
setSermonsViews(get_the_ID());

?>

<!-- Get Theme Header -->

<?php get_header(); ?>

<!-- Archive Sermon Wrapper -->

<div class="sermon-wrapper">

    <!-- Archive Title Section -->

    <?php do_action( 'asp_hook_archive_title' ); ?>

		<?php do_action( 'asp_hook_archive_top_holder' ); ?>

    <div class="sermon-container">
        <div class="sermon-container_inner">
            <div class="asp-archive-container">

						<?php do_action( 'asp_hook_archive_top_container' );

						// Handles pagination filter settings
						{ $args = array(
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
								<?php if ( !empty( $_GET['sermon_speaker'] ) || !empty( $_GET['sermon_topics'] ) || !empty( $_GET['sermon_series'] ) ) { ?><a class="asp-clear-filter-criteria" href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>" target="_self">Clear</a><?php } ?>
								</form>

							 	<?php } ?>
            </div>

						<!-- Criteria box -->

            <?php do_action( 'asp_hook_filter_criteria_box' ); ?>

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

<!-- Get Theme Footer -->

<?php get_footer(); ?>
