<?php

/*
Template Name: Sermons Single Template
*/


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


$page_title = $wp_query->post->post_title;
$sermon_featured_image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'single-post-thumbnail' );
$asp_all_sermons_button = get_option( 'asp_single_sermon_all_sermons_button' );
$asp_archive_button_url = get_option( 'asp_single_sermon_archive_button_url' );
$asp_disallow_comments = get_option( 'asp_single_sermon_disable_comments' );
$asp_related_sermons = get_option( 'asp_single_sermon_related_sermons' );
$asp_disable_title_image = get_option( 'asp_design_disable_sermon_title_image' );
$asp_design_hide_featured_image = get_option( 'asp_design_hide_featured_image' );
$asp_disable_social_share = get_option( 'asp_single_sermon_disable_social_share' );
$asp_language_archive_button = get_option( 'asp_language_archive_button' );
$asp_language_audio_player_heading = get_option( 'asp_language_audio_player_heading' );
$asp_language_sermon_details_download = get_option( 'asp_language_sermon_details_download' );
$asp_language_sermon_details_listen = get_option( 'asp_language_sermon_details_listen' );
$asp_language_sermon_details_bulletin = get_option( 'asp_language_sermon_details_bulletin' );
$asp_language_sermon_details_soundcloud = get_option( 'asp_language_sermon_details_soundcloud' );

global $asp_archive_slug, $asp_speaker_label, $asp_speaker_label_slug, $asp_topic_label, $asp_topic_label_slug, $asp_sermon_label, $asp_sermon_label_slug, $asp_date_format;

// Handles sermon view count
setSermonsViews(get_the_ID());

?>

<!-- Get Theme Header -->

<?php get_header(); ?>

<!-- Single Sermon Wrapper -->

<div class="sermon-wrapper">

    <!-- Single Sermon Title -->

    <div class="sermon-title-holder">
          <div class="sermon-featured-image" style="background-image: url('<?php if ( empty( $asp_design_hide_featured_image ) ) { echo $sermon_featured_image[0]; } ?>')!important;">
              <div class="sermon-title"><h1><?php _e( "$page_title", 'advanced-sermons' ); ?></h1></div>
          </div>
    </div>

    <?php do_action( 'asp_hook_sermon_single_top_holder' ); ?>

        <div class="sermon-container">
            <div class="sermon-container_inner">
                <div class="asp-column-inner">


                    <!-- Begin Sermon Content Section -->

                    <div class="asp-column1">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

                    <?php $asp_sermon_soundcloud = get_post_meta($post->ID, 'asp_sermon_soundcloud', true); ?>
                    <?php $asp_sermon_mp4 = get_post_meta($post->ID, 'asp_sermon_mp4', true); ?>
                    <?php $sermon_audio_embed = get_post_meta($post->ID, 'asp_sermon_audio_embed', true); ?>
                    <?php $asp_sermon_pdf = get_post_meta($post->ID, 'asp_sermon_pdf', true); ?>
                    <?php $asp_sermon_bulletin = get_post_meta($post->ID, 'asp_sermon_bulletin', true); ?>
                    <?php $asp_sermon_series = wp_get_post_terms($post->ID, 'sermon_series', array("fields" => "names")); ?>
                    <?php $asp_sermon_series_slug = wp_get_post_terms($post->ID, 'sermon_series', array("fields" => "slugs")); ?>
                    <?php $asp_sermon_topic = wp_get_post_terms($post->ID, 'sermon_topics', array("fields" => "names")); ?>
                    <?php $asp_sermon_topic_slug = wp_get_post_terms($post->ID, 'sermon_topics', array("fields" => "slugs")); ?>
                    <?php $asp_sermon_speaker = wp_get_post_terms($post->ID, 'sermon_speaker', array("fields" => "names")); ?>
                    <?php $asp_sermon_speaker_slug = wp_get_post_terms($post->ID, 'sermon_speaker', array("fields" => "slugs")); ?>
                    <?php $asp_sermon_book = wp_get_post_terms($post->ID, 'sermon_book', array("fields" => "names")); ?>
                    <?php $asp_sermon_book_slug = wp_get_post_terms($post->ID, 'sermon_book', array("fields" => "slugs")); ?>
                    <?php $asp_home_url = get_home_url(); ?>
                    <?php $asp_sermon_content = get_the_content(); ?>

        						<?php
        						// Get Sermon Speaker Image
        						$terms = get_the_terms($post->ID, 'sermon_speaker');
        						if (!empty($terms)) {
        								foreach($terms as $term) {
        										$image_id = get_term_meta($term->term_id, 'speaker-taxonomy-image-id', true);
        								}
        								$asp_speaker = wp_get_attachment_image ( $image_id, "medium" );
        						}
        						?>

                        <?php do_action( 'asp_hook_sermon_single_top' ); ?>

                        <!-- Sermon Header Section -->

                        <div class='sermon-info'>

                            <?php if(empty($asp_all_sermons_button)) { ?>
                            <div class='sermon-archive-button-holder'>
                                <a class="asp-sermon-archive-button" href="<?php echo get_home_url(); ?>/<?php if( empty( $asp_archive_button_url ) ) { echo $asp_archive_slug; } else {  echo $asp_archive_button_url; } ?>/" target="_self"><i class="fa fa-angle-left" aria-hidden="true"></i>
                                <?php if (empty($asp_language_archive_button)) {
                                    _e( "All" . " " . asp_sermon_plural( $asp_sermon_label ), 'advanced-sermons' );
                                } else {
                                    _e( "$asp_language_archive_button", "advanced-sermons" );
                                } ?></a>
                            </div>
                            <?php } ?>

                            <div class="sermon-title"><h2><?php _e( "$page_title", 'advanced-sermons' ); ?></h2></div>

                            <div class='sermon-header-details'>

                                    <div class='preached-date'><?php if ( !empty( $asp_date_format ) ) { echo the_time( $asp_date_format );  } else { echo the_time( 'F j, Y' ); } ?></div>

                                    <?php if (isset($asp_sermon_series[0])) { ?><div class="sermon-series"><?php _e( 'Series', 'advanced-sermons' ); ?>: <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_series=<?php echo $asp_sermon_series_slug[0] ?>"><?php echo $asp_sermon_series[0]; ?></a></div><?php } ?>

                                    <?php if (isset($asp_sermon_topic[0])) { ?>
                                        <div class='sermon-topic'>
                                            <?php if (isset($asp_sermon_topic[0])) { ?><?php if(!empty($asp_topic_label)) { _e( "$asp_topic_label", "advanced-sermons" ); } else { _e( 'Topic', 'advanced-sermons' ); } ?>: <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[0] ?>"><?php echo $asp_sermon_topic[0]; ?></a><?php } ?>
                                            <?php if (isset($asp_sermon_topic[1])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[1] ?>"><?php echo $asp_sermon_topic[1]; ?></a><?php } ?>
                                            <?php if (isset($asp_sermon_topic[2])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[2] ?>"><?php echo $asp_sermon_topic[2]; ?></a><?php } ?>
                                            <?php if (isset($asp_sermon_topic[3])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[3] ?>"><?php echo $asp_sermon_topic[3]; ?></a><?php } ?>
                                            <?php if (isset($asp_sermon_topic[4])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[3] ?>"><?php echo $asp_sermon_topic[4]; ?></a><?php } ?>
                                        </div>
                                    <?php } ?>

                                    <?php if (isset($asp_sermon_book[0])) { ?><div class="sermon-book"><?php _e( 'Book', 'advanced-sermons' ); ?>: <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_book=<?php echo $asp_sermon_book_slug[0] ?>"><?php echo $asp_sermon_book[0]; ?></a></div><?php } ?>

                                    <!-- Action hook to add custom content in single sermon header details -->
                                    <?php do_action( 'asp_hook_sermon_single_header_details' ); ?>

                            </div>

                        </div>

                        <!-- Sermon Video Section -->

                        <?php do_action( 'asp_hook_sermon_single_before_video_player' ); ?>

                        <?php asp_sermon_video_template(); ?>

                        <!-- Sermon Details Section -->

                        <?php if (isset($asp_sermon_speaker[0]) || $asp_sermon_pdf !== '' || $asp_sermon_mp4 !== '' || $asp_sermon_soundcloud !== '' || $asp_sermon_bulletin !== '') { ?>
                        <div class='sermon-details'>

                        <?php if (isset($asp_sermon_speaker[0])) { ?>
                        <div class='sermon-speaker-holder'>
                        <div class="details-sermon-speaker"><?php if (!empty($asp_speaker)) { ?><div class="speaker-image"><?php echo $asp_speaker ?></div><?php } ?><p><?php if($asp_speaker_label !== '') { _e( "$asp_speaker_label", "advanced-sermons" ); } else { _e( 'Speaker', 'advanced-sermons' ); } ?>:
                        <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[0] ?>"><?php echo $asp_sermon_speaker[0]; ?></a>
                        <?php if (!empty($asp_sermon_speaker[1])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[1] ?>">, <?php echo $asp_sermon_speaker[1]; ?></a><?php } ?>
                        <?php if (!empty($asp_sermon_speaker[2])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[2] ?>">, <?php echo $asp_sermon_speaker[2]; ?></a><?php } ?>
                        <?php if (!empty($asp_sermon_speaker[3])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[3] ?>">, <?php echo $asp_sermon_speaker[3]; ?></a><?php } ?>
                        <?php if (!empty($asp_sermon_speaker[4])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[4] ?>">, <?php echo $asp_sermon_speaker[4]; ?></a><?php } ?>
                        </p></div>
                        </div>
                        <?php } ?>

                        <?php if (!empty($asp_sermon_soundcloud )) { ?>
                            <div class="sermon-soundcloud asp-sermon-downloadable">
                                <a href='<?php echo $asp_sermon_soundcloud; ?>' target='_blank'><i class="fab fa-soundcloud"></i><span><?php if (empty($asp_language_sermon_details_soundcloud)) { _e( 'Soundcloud', 'advanced-sermons' ); } else { _e( "$asp_language_sermon_details_soundcloud", "advanced-sermons" ); } ?></span></a>
                                <span class="asp-download-tooltip"><?php _e( 'Listen', 'advanced-sermons' ); ?></span>
                            </div>
                        <?php } ?>
                        <?php if (!empty($asp_sermon_mp4)) { ?>
                            <div class="sermon-mp4-file asp-sermon-downloadable">
                                <a href='<?php echo $asp_sermon_mp4; ?>' target='_blank' download><i class="far fa-file-audio"></i><span><?php if (empty($asp_language_sermon_details_listen)) { _e( 'Audio', 'advanced-sermons' ); } else { _e( "$asp_language_sermon_details_listen", "advanced-sermons" ); } ?></span></a>
                                <span class="asp-download-tooltip"><?php _e( 'Download', 'advanced-sermons' ); ?></span>
                            </div>
                        <?php } ?>
                        <?php if (!empty($asp_sermon_bulletin)) { ?>
                            <div class="sermon-bulletin-file asp-sermon-downloadable">
                                <a href='<?php echo $asp_sermon_bulletin; ?>' target='_blank' download><i class="far fa-sticky-note"></i><span><?php if (empty($asp_language_sermon_details_bulletin)) { _e( 'Bulletin', 'advanced-sermons' ); } else { _e( "$asp_language_sermon_details_bulletin", "advanced-sermons" ); } ?></span></a>
                                <span class="asp-download-tooltip"><?php _e( 'Download', 'advanced-sermons' ); ?></span>
                            </div>
                        <?php } ?>
                        <?php if (!empty($asp_sermon_pdf)) { ?>
                            <div class="sermon-pdf-file asp-sermon-downloadable">
                                <a href='<?php echo $asp_sermon_pdf; ?>' target='_blank' download><i class="far fa-file-pdf"></i><span><?php if (empty($asp_language_sermon_details_download)) { _e( 'Notes', 'advanced-sermons' ); } else { _e( "$asp_language_sermon_details_download", "advanced-sermons" ); } ?></span></a>
                                <span class="asp-download-tooltip"><?php _e( 'Download', 'advanced-sermons' ); ?></span>
                            </div>
                        <?php } ?>

                        </div>
                        <?php } ?>

                        <!-- Sermon Audio Player -->

                        <?php if ( !empty( $asp_sermon_mp4 ) ) {
        							 	$asp_mp3 = 'mp3'; $asp_mp4 = 'mp4';
        								if (strpos($asp_sermon_mp4, $asp_mp3) == true || strpos($asp_sermon_mp4, $asp_mp4) == true )  { ?>
                        <div class='sermon-audio-player-wrapper'>
                            <h4 class="sermon-audio-title"><?php if (empty($asp_language_audio_player_heading)) { _e( "Listen to" . " " . $asp_sermon_label, 'advanced-sermons' ); } else { _e( "$asp_language_audio_player_heading", "advanced-sermons" ); } ?></h4>
                            <div class='sermon-audio-player'><?php echo do_shortcode( "[audio src='$asp_sermon_mp4']" ); ?></div>
                        </div>
        								<?php } } ?>

                        <!-- Sermon Audio Embed -->

                        <?php do_action( 'asp_audio_embed' ); ?>

                        <!-- Sermon Main Content -->

                        <div class='sermon-main-content <?php if(!empty($asp_sermon_content)) { ?>sermon-has-content<?php } ?>'>

                            <?php do_action( 'asp_hook_sermon_single_before_content' ); ?>

                            <!-- Sermon Bible Passage -->

            								<?php do_action( 'asp_bible_passage' ); ?>

                            <?php the_content(); ?>

                            <?php do_action( 'asp_hook_sermon_single_after_content' ); ?>

                        </div>

                        <!-- Sermon Social Share -->

                        <?php do_action( 'asp_social_share' ); ?>

                        <!-- Sermon Single Navigation -->

                        <?php do_action( 'asp_single_navigation' ); ?>

                        <!-- Sermon Comments Section -->

                        <?php if (!empty($asp_disallow_comments)) {  ?>
                            <div class="sermon-comments"><?php comments_template('', true); ?></div>
                        <?php } else { /* Disable Comments */ } ?>

        								<!-- Related Sermons -->

        								<?php do_action( 'asp_related_sermons' ); ?>

                        <?php do_action( 'asp_hook_sermon_single_bottom' ); ?>

                        <?php endwhile; endif; ?>

                    </div>


                    <!-- Sermon Sidebar Section -->

        						<?php do_action( 'asp_sermon_sidebar' ); ?>


                </div>
            </div>
        </div>

    <?php do_action( 'asp_hook_sermon_single_bottom_holder' ); ?>

</div>

<!-- Get Theme Footer -->

<?php get_footer(); ?>
