<?php


// Register sermon field options

include( plugin_dir_path( __FILE__ ) . '/register-options.php');

add_action( 'admin_init', 'asp_main_register_options' );
function asp_main_register_options() {

      do_action( 'asp_create_options' );

}
