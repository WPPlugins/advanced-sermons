<?php

/*
Plugin Name: Advanced Sermons
Plugin URI: https://advancedsermons.com/
Description: A beautiful. mordern WordPress sermon plugin for church websites. Add audio and video sermons, manager speakers, series, and more.
Author: WP Codeus
Version: 2.7
Author URI: https://wpcodeus.com/
License: GPL2
Text Domain: advanced-sermons
*/

// If this file is called directly, abort
if ( ! defined( 'ABSPATH' ) ) {
     die ('Silly human what are you doing here');
}


// The core plugin file that is used to define internationalization, hooks and functions
require( plugin_dir_path( __FILE__ ) . '/include/plugin-functions.php');


// The file that manages admin views and functionality
require( plugin_dir_path( __FILE__ ) . '/admin/admin-functions.php');


// The file that manages stylsheets
require( plugin_dir_path( __FILE__ ) . '/styling/styling-functions.php');


// Get and broadcast the current version of Advanced Sermons
$asp_plugin_data = get_file_data(__FILE__, array('Version' => 'Version'), false);
$asp_plugin_version = $asp_plugin_data['Version'];
global $asp_plugin_version;


// Display additional action links for Advanced Sermons
function asp_plugin_add_settings_link( $links ) {
    $links = array_merge( array(
    	'<a href="' . esc_url( admin_url( 'edit.php?post_type=sermons&page=asp-settings' ) ) . '">' . __( 'Settings', 'advanced-sermons' ) . '</a>',
      '<a href="https://advancedsermons.com/installation/" target="_blank" >' . __( 'Documentation', 'advanced-sermons' ) . '</a>'
    ), $links );
    return $links;
}
add_action( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'asp_plugin_add_settings_link' );


// Display additional ASP row meta links
add_filter( 'plugin_row_meta', 'asp_plugin_add_meta_link', 10, 2 );
function asp_plugin_add_meta_link( $links, $file ) {
    if ( strpos( $file, 'advanced-sermons.php' ) !== false ) {
        if ( !is_plugin_active('advanced-sermons-pro/advanced-sermons-pro.php') ) {
        		$asp_meta_links = array(
        				'upgrade' => '<a style="color:#cd9f58;" href="https://advancedsermons.com/pricing/" target="_blank">Get Advanced Sermons Pro</a>',
        		);
        		$links = array_merge( $links, $asp_meta_links );
        }
    }
    return $links;
}


// Flush permalinks when plugin is activated
function asp_flush_rewrites() {
    // Hook into register sermon post type
    asp_register_cpts_sermons();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'asp_flush_rewrites' );
