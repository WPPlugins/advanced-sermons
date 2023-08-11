<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Sermon Archive Grid View
add_action( 'asp_archive_grid_view', 'asp_archive_grid_view_layout' );
function asp_archive_grid_view_layout() {

    global $post, $asp_archive_slug, $asp_speaker_label, $asp_speaker_label_slug, $asp_topic_label, $asp_topic_label_slug, $asp_sermon_label, $asp_sermon_label_slug, $asp_date_format, $asp_target_control;

    $asp_sermon_speaker = wp_get_post_terms($post->ID, 'sermon_speaker', array("fields" => "names"));
    $asp_sermon_series = wp_get_post_terms($post->ID, 'sermon_series', array("fields" => "names"));
    $asp_sermon_topic = wp_get_post_terms($post->ID, 'sermon_topics', array("fields" => "names"));
    $asp_sermon_book = wp_get_post_terms($post->ID, 'sermon_book', array("fields" => "names"));
    $asp_sermon_speaker_slug = wp_get_post_terms($post->ID, 'sermon_speaker', array("fields" => "slugs"));
    $asp_sermon_series_slug = wp_get_post_terms($post->ID, 'sermon_series', array("fields" => "slugs"));
    $asp_sermon_topic_slug = wp_get_post_terms($post->ID, 'sermon_topics', array("fields" => "slugs"));
    $asp_sermon_book_slug = wp_get_post_terms($post->ID, 'sermon_book', array("fields" => "slugs"));
    ?>

    <li class='sermon-archive-single'>
        <?php if ( has_post_thumbnail() ) { ?><a class="semon-thumbnail-link" itemprop="url" href="<?php the_permalink(); ?>" target="<?php echo $asp_target_control ?>" title=""><div class='sermon-thumbnail'><?php the_post_thumbnail('large'); ?></div></a><?php } ?>
        <div class='sermon-media'>
            <div class='preached-date'><p><?php if(!empty($asp_date_format)) { echo the_time($asp_date_format);  } else { echo the_time('F j, Y'); } ?></p></div>
            <?php if (isset($asp_sermon_series[0])) { ?><div class='sermon-series'><p><?php _e( 'Series', 'advanced-sermons' ); ?>: <a href='<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_series=<?php echo $asp_sermon_series_slug[0]?>'><?php print_r($asp_sermon_series[0]); ?></a></p></div><?php } ?>
        </div>
        <div class="sermon-title"><h2><a itemprop="url" href="<?php the_permalink(); ?>" target="<?php echo $asp_target_control ?>" title="<?php the_title();  ?>"><?php the_title();  ?></a></h2></div>
        <div class="sermon-archive-details">

            <?php if (isset($asp_sermon_speaker[0])) { ?>
                <div class='sermon-speaker'><p>
                    <?php if(!empty($asp_speaker_label)) { _e( "$asp_speaker_label", "advanced-sermons" ); } else { _e( 'Speaker', 'advanced-sermons' ); } ?>: <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[0] ?>"><?php print_r($asp_sermon_speaker[0]); ?></a>
                    <?php if (!empty($asp_sermon_speaker[1])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[1] ?>">, <?php echo $asp_sermon_speaker[1]; ?></a><?php } ?>
                    <?php if (!empty($asp_sermon_speaker[2])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[2] ?>">, <?php echo $asp_sermon_speaker[2]; ?></a><?php } ?>
                    <?php if (!empty($asp_sermon_speaker[3])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[3] ?>">, <?php echo $asp_sermon_speaker[3]; ?></a><?php } ?>
                    <?php if (!empty($asp_sermon_speaker[4])) { ?><a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_speaker=<?php echo $asp_sermon_speaker_slug[4] ?>">, <?php echo $asp_sermon_speaker[4]; ?></a><?php } ?>
                </p></div>
            <?php } ?>

            <?php if (isset($asp_sermon_topic[0])) { ?>
                <div class='sermon-topic'><p>
                    <?php if (isset($asp_sermon_topic[0])) { ?><?php if(!empty($asp_topic_label)) { _e( "$asp_topic_label", "advanced-sermons" ); } else { _e( 'Topic', 'advanced-sermons' ); } ?>: <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[0] ?>"><?php echo $asp_sermon_topic[0]; ?></a><?php } ?>
                    <?php if (isset($asp_sermon_topic[1])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[1] ?>"><?php echo $asp_sermon_topic[1]; ?></a><?php } ?>
                    <?php if (isset($asp_sermon_topic[2])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[2] ?>"><?php echo $asp_sermon_topic[2]; ?></a><?php } ?>
                    <?php if (isset($asp_sermon_topic[3])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[2] ?>"><?php echo $asp_sermon_topic[3]; ?></a><?php } ?>
                    <?php if (isset($asp_sermon_topic[4])) { ?>, <a href="<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_topics=<?php echo $asp_sermon_topic_slug[2] ?>"><?php echo $asp_sermon_topic[4]; ?></a><?php } ?>
                </p></div>
            <?php } ?>

            <?php if (isset($asp_sermon_book[0])) { ?><div class='sermon-book'><p><?php _e( 'Book', 'advanced-sermons' ); ?>: <a href='<?php echo get_home_url(); ?>/<?php echo $asp_archive_slug ?>/?sermon_book=<?php echo $asp_sermon_book_slug[0]?>'><?php print_r($asp_sermon_book[0]); ?></a></p></div><?php } ?>

            <?php do_action( 'asp_hook_sermon_archive_header_details' ); ?>
        </div>
        <?php do_action( 'asp_hook_sermon_archive_before_excerpt' ); ?>
        <?php if ( !empty( get_the_excerpt() ) ) { ?>
            <div class='sermon-master-content'><p><?php the_excerpt(); ?></p></div>
        <?php } ?>
        <?php do_action( 'asp_hook_sermon_archive_after_excerpt' ); ?>
    </li>
<?php }
