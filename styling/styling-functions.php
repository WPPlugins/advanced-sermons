<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Link Advanced Sermons backend stylesheet
function asp_backend_styling() {
    global $asp_plugin_version;
    wp_enqueue_style( 'asp-backend-styling', plugins_url( '/css/asp-backend.css', __FILE__ ), array(), "$asp_plugin_version"  );
}
add_action( 'admin_enqueue_scripts', 'asp_backend_styling' );


// Link Advanced Sermons frontend stylesheet
function asp_frontend_styling() {
    global $asp_plugin_version;
    wp_enqueue_style( 'asp-frontend-styling', plugins_url( '/css/asp-frontend.css', __FILE__ ), array(), "$asp_plugin_version"  );
}
add_action( 'wp_enqueue_scripts', 'asp_frontend_styling' );


// Load FontAwesome 5 Icons
function asp_register_fontawesome_icons() {
    $asp_misc_font_awesome = get_option('asp_misc_font_awesome');
    if ( empty( $asp_misc_font_awesome ) ) {
        wp_enqueue_style( 'asp-font-awesome-free', '//use.fontawesome.com/releases/v5.14.0/css/all.css', array(), '5.14.0'  );
    }
}
add_action( 'wp_enqueue_scripts', 'asp_register_fontawesome_icons' );


// Include Dynamic CSS PHP File
include( plugin_dir_path( __FILE__ ) . 'asp-dynamic-css.php');


// Advanced Sermons media player theme
function asp_register_media_player_theme() {
    global $asp_plugin_version;
    $asp_misc_media_player_style_kit = get_option('asp_misc_media_player_style_kit');
    if ( empty( $asp_misc_media_player_style_kit ) ) {
        wp_enqueue_style( 'asp-media-player', plugins_url( '/media-player/asp-media-player.css', __FILE__ ), array(), "$asp_plugin_version" );
    }
}
add_action( 'wp_enqueue_scripts', 'asp_register_media_player_theme' );
