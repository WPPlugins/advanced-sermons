<?php


// Design page content

add_action( 'asp_settings_content', 'asp_render_customization_page' );
function asp_render_customization_page() {
global $asp_active_tab;
    if ( 'customization' != $asp_active_tab )
    return;
?>

    <h3><?php _e( 'Customization', 'advanced-sermons' ); ?></h3>
    <p class="asp-settings-desc">Developers can add their own customization options here. Click here to view our online <a href="https://advancedsermons.com/hooks/" target="_blank" >documentions</a>.</p>

    <form action="options.php" method="post">

        <?php
            settings_fields('asp-customization-settings');
            do_settings_sections( 'asp-customization-settings' );
        ?>

            <!-- Design option section -->

            <div class="asp-inner-wrapper">

            <div class="asp-form-message"><?php settings_errors('asp-notices'); ?></div>

            <table class="form-table">
            <tbody>

              <?php do_action( 'asp_hook_customization_options_page' ); ?>

        			<tr class="asp-float-option">
        			<th class="asp-save-section dashboard">
        			<?php submit_button(); ?>
        			</th>
        			</tr>

    			  </tbody>
            </table>
            </div>
      </form>
<?php }
