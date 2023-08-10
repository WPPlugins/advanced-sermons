<?php


// Include template files

include( plugin_dir_path( __FILE__ ) . 'general.php');
include( plugin_dir_path( __FILE__ ) . 'design.php');
include( plugin_dir_path( __FILE__ ) . 'single-sermon.php');
include( plugin_dir_path( __FILE__ ) . 'archive.php');
include( plugin_dir_path( __FILE__ ) . 'shortcodes.php');
include( plugin_dir_path( __FILE__ ) . 'customization.php');

// Pro Feature template files

include( plugin_dir_path( __FILE__ ) . 'upgrade.php');


// Create settings general page template

function asp_settings() {
global $asp_active_tab;
global $asp_plugin_version;
$asp_active_tab = isset( $_GET['tab'] ) ? $_GET['tab'] : 'general'; ?>


		<div class="wrap asp-settings-wrapper">
				<div class="advanced-header">
						<img clas="asp-logo" style="padding-top: 4px;" src="<?php echo plugins_url( 'assets/Advanced-Sermon-Logo-Light.png', __FILE__ ); ?>" alt="Advanced Sermons" height="50" width="50" />
						<h1><span class="asp-developer"><?php _e( 'by WP Codeus.' ) ?> <?php echo $asp_plugin_version; ?></span></h1>
				</div>

				<div class="asp-page-navigation vertical left clearfix">

							<div class="asp-tabs-navigation-wrapper">
									<?php do_action( 'asp_settings_tab' ); ?>
							</div>

							<div class="asp-tab-content">
									<?php do_action( 'asp_settings_content' ); ?>
							</div>

		</div>

		<!-- Footer -->
    <div class="asp-footer"><?php _e( 'Proudly developed by ' ) ?><a href="https://wpcodeus.com/" target="_blank"><?php _e( 'WP Codeus.' ) ?></a></div>

<?php }
