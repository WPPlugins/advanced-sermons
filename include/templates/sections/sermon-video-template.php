<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


function asp_sermon_video_template() {
    global $post;
    $sermonyoutube = get_post_meta($post->ID, 'asp_sermon_youtube', true);
    $sermonvimeo = get_post_meta($post->ID, 'asp_sermon_vimeo', true);
    $sermonfacebook = get_post_meta($post->ID, 'asp_sermon_facebook', true);
    $sermon_featured_image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'single-post-thumbnail' );
    $url = "$sermonyoutube";
    $vimeourl = "$sermonvimeo";
    $youtube_id = '';
    $vimeo_id = '';
    // Format Sermon Youtube Video URL
    if ( !empty( $sermonyoutube ) ) {
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            $youtube_id = $match[1];
        }
    }
    // Format Sermon Vimeo Video URL
    if ( !empty( $sermonvimeo ) ) {
        if (preg_match('%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $vimeourl, $vimeo_match)) {
            $vimeo_id = $vimeo_match[3];
        }
    }
    // Display Sermon Youtube Video
    if ( !empty( $sermonyoutube ) ) {
        echo '<div class="sermon-youtube-player"><iframe src="https://www.youtube.com/embed/'.$youtube_id.'" frameborder="0" allowfullscreen></iframe></div>';
    }
    // Display Sermon Vimeo Video
    if ( !empty( $sermonvimeo ) && empty( $sermonyoutube ) && empty( $sermonfacebook ) ) {
        echo '<div class="sermon-vimeo-player"><iframe src="https://player.vimeo.com/video/'.$vimeo_id.'" frameborder="0" allowfullscreen></iframe></div>';
    }
    // Display Sermon Facebook Video
    if ( !empty( $sermonfacebook ) && empty( $sermonyoutube ) ) { ?>
        <div class="sermon-facebook-player">
            <div id="fb-root"></div>
            <div class="fb-video" data-href="<?php echo $sermonfacebook ?>" data-allowfullscreen="true"></div>
        </div>
    <?php }
    // Display sermon featured image if enabled and no videos applied. Added version 2.8.
    if ( !empty( $sermon_featured_image ) && empty( $sermonfacebook ) && empty( $sermonyoutube ) && empty( $sermonvimeo ) ) {
        echo '<div class="asp-sermon-image-holder"><img class="asp-single-sermon-image" src="' . $sermon_featured_image[0] . '" /></div>';
    }
}
