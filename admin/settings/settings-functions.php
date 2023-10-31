<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Include template function file
require( plugin_dir_path( __FILE__ ) . 'main.php');
require( plugin_dir_path( __FILE__ ) . 'create-tabs.php');


// Include color picker assets
add_action( 'admin_enqueue_scripts', 'asp_color_picker' );
function asp_color_picker( $hook ) {
    global $asp_plugin_version;

    if( is_admin() ) {
        // Add the color picker css file
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'asp-custom-script-handle', plugins_url( 'js/asp-backend.js', __FILE__ ), ['wp-color-picker'], $asp_plugin_version, true );
    }
}
