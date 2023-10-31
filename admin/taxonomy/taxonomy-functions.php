<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Files that are required for sermon taxamony modifications
require( plugin_dir_path( __FILE__ ) . 'speaker-image.php');
require( plugin_dir_path( __FILE__ ) . 'speaker-meta.php');
require( plugin_dir_path( __FILE__ ) . 'series-meta.php');
require( plugin_dir_path( __FILE__ ) . 'series-image.php');
require( plugin_dir_path( __FILE__ ) . 'terms-order.php');


// Add necessary scripts to handle taxonomy upload image functionality
add_action('plugins_loaded', function(){
    if($GLOBALS['pagenow']=='post.php'){
        add_action('admin_print_scripts', 'asp_sermon_admin_scripts');
        add_action('admin_print_styles',  'asp_sermon_admin_styles');
    }
});


function asp_sermon_admin_scripts(){
    wp_enqueue_script('jquery');
    wp_enqueue_script('media-upload');
    wp_enqueue_script('thickbox');
}


function asp_sermon_admin_styles(){
    wp_enqueue_style('thickbox');
}
