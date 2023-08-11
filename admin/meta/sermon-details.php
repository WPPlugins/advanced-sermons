<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


add_action ('admin_init', 'asp_sermon_metaboxs');

function asp_admin_scripts() {
    wp_enqueue_script('media-upload');
    wp_enqueue_script('thickbox');
}

function asp_admin_styles() {
    wp_enqueue_style('thickbox');
}
add_action('admin_print_scripts', 'asp_admin_scripts');
add_action('admin_print_styles', 'asp_admin_styles');

function asp_sermon_metaboxs() {
    // Customize label options
    $sermon_label = get_option( 'asp_general_sermon_label' );
    if ( !empty( $sermon_label ) ) {
        $sermon_label = $sermon_label;
        $sermon_label_slug = strtolower("$sermon_label");
    } else {
        $sermon_label = 'Sermon';
        $sermon_label_slug = strtolower("Sermon");
    }
    add_meta_box("asp_sermon_details", "$sermon_label Details", "asp_sermon_details_metabox_fields", "sermons", "normal", "high");
}

function asp_sermon_details_metabox_fields() {
    global $post;

    // Use nonce for verification
    wp_nonce_field( 'wpp_meta_box_nonce', 'meta_box_nonce' );
    $sermonyoutube = get_post_meta($post->ID, 'asp_sermon_youtube', true);
    $sermonvimeo = get_post_meta($post->ID, 'asp_sermon_vimeo', true);
    $sermonfacebook = get_post_meta($post->ID, 'asp_sermon_facebook', true);
    $sermonmp4 = get_post_meta($post->ID, 'asp_sermon_mp4', true);
    $sermon_audio_embed = get_post_meta($post->ID, 'asp_sermon_audio_embed', true);
    $sermonpdf = get_post_meta($post->ID, 'asp_sermon_pdf', true);
    $soundcloud = get_post_meta($post->ID, 'asp_sermon_soundcloud', true);
    $sermon_bible_passage = get_post_meta($post->ID, 'asp_sermon_bible_passage', true);
    $sermon_bulletin = get_post_meta($post->ID, 'asp_sermon_bulletin', true);

    // Hide meta field options
    $asp_hide_passage_meta = get_option( 'asp_misc_passage_meta' );
    $asp_hide_pdf_meta = get_option( 'asp_misc_pdf_meta' );
    $asp_hide_youtube_meta = get_option( 'asp_misc_youtube_meta' );
    $asp_hide_vimeo_meta = get_option( 'asp_misc_vimeo_meta' );
    $asp_hide_facebook_meta = get_option( 'asp_misc_facebook_meta' );
    $asp_hide_audio_meta = get_option( 'asp_misc_audio_meta' );
    $asp_hide_audio_embed_meta = get_option( 'asp_misc_audio_embed_meta' );
    $asp_hide_soundcloud_meta = get_option( 'asp_misc_soundcloud_meta' );
    $asp_hide_bulletin_meta = get_option( 'asp_misc_bulletin_meta' );

    // Customize label options
    $sermon_label = get_option( 'asp_general_sermon_label' );
    if ( !empty( $sermon_label ) ) {
        $sermon_label = $sermon_label;
        $sermon_label_slug = strtolower("$sermon_label");
    } else {
        $sermon_label = 'Sermon';
        $sermon_label_slug = strtolower("Sermon");
    }

    // Meta box table ?>

    <table class="form-table">
          <tbody>

            <tr>
                <p class="asp-sermon-date-alert"><?php _e( "Reminder: You can change the $sermon_label_slug date by editing the published date", "advanced-sermons" ) ?></p>
            </tr>

            <?php do_action( 'asp_hook_sermon_details_metabox_top' ); ?>

            <!-- Bible Passage Meta Field -->

            <?php if ( empty( $asp_hide_passage_meta ) ) { ?>
                <tr class="asp-pro-version asp-meta-box">
                <th><?php _e( 'Bible Passage', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_bible_passage" id="sermon_bible_passage" value="<?php echo $sermon_bible_passage; ?>" />
                <p>
                <?php _e( "Enter the Bible passage for this sermon. Seperate multiple passages with a comma. Example: 1 Corinthians 13:4-8, John 3:16", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- YouTube Meta Field -->

            <?php if ( empty( $asp_hide_youtube_meta ) ) { ?>
                <tr>
                <th><?php _e( 'YouTube Video', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_youtube" id="sermon_youtube" value="<?php echo $sermonyoutube; ?>" />
                <p>
                <?php _e( "Paste a YouTube video link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- Vimeo Meta Field -->

            <?php if ( empty( $asp_hide_vimeo_meta ) ) { ?>
                <tr>
                <th><?php _e( 'Vimeo Video', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_vimeo" id="sermon_vimeo" value="<?php echo $sermonvimeo; ?>" />
                <p>
                <?php _e( "Paste a Vimeo video link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- Facebook Meta Field -->

            <?php if ( empty( $asp_hide_facebook_meta ) ) { ?>
                <tr class="asp-pro-version asp-meta-box">
                <th><?php _e( 'Facebook Video', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_facebook" id="sermon_facebook" value="<?php echo $sermonfacebook; ?>" />
                <p>
                <?php _e( "Paste a Facebook video link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- Audio Meta Field -->

            <?php if ( empty( $asp_hide_audio_meta ) ) { ?>
                <tr>
                <th><?php _e( 'Audio File', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_mp4" id="sermon_mp4" value="<?php echo $sermonmp4; ?>" />
                  <input type="button" name="sermon_mp4_button" id="sermon_mp4_button" value="<?php _e( 'Add Sermon Audio' ) ?>" />
                <p>
                <?php _e( "Add or paste an audio file link for this $sermon_label_slug. Supported formats: .mp3 and .mp4.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- Audio Embed Meta Field -->

            <?php if ( empty( $asp_hide_audio_embed_meta ) ) { ?>
                <tr class="asp-pro-version asp-meta-box">
                <th><?php _e( 'Audio Embed', 'advanced-sermons' ) ?></th>
                <td><textarea name="sermon_audio_embed" id="sermon_audio_embed" value="" ><?php echo $sermon_audio_embed; ?></textarea>
                <p>
                <?php _e( "Paste an audio embed code for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- SoundCloud Meta Field -->

            <?php if ( empty( $asp_hide_soundcloud_meta ) ) { ?>
                <tr>
                <th><?php _e( 'SoundCloud', 'advanced-sermons' ) ?></th>
                <td><input type="text" name="sermon_soundcloud" id="sermon_soundcloud" value="<?php echo $soundcloud; ?>" />
                <p>
                <?php _e( "Paste a SoundCloud audio link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <?php do_action( 'asp_hook_sermon_details_metabox_bottom' ); ?>

            <!-- Sermon Notes Meta Field -->

            <?php if ( empty( $asp_hide_pdf_meta ) ) { ?>
                <tr>
                <th><?php _e( "$sermon_label Notes", "advanced-sermons" ) ?></th>
                <td><input type="text" name="sermon_pdf" id="sermon_pdf" value="<?php echo $sermonpdf; ?>" />
                    <input type="button" name="sermon_pdf_button" id="sermon_pdf_button" value="<?php _e( 'Add File' ) ?>" />
                <p>
                <?php _e( "Add or paste a sermon notes file link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>

            <!-- Bulletin Meta Field -->

            <?php if ( empty( $asp_hide_bulletin_meta ) ) { ?>
                <tr class="asp-pro-version asp-meta-box">
                <th><?php _e( "Bulletin", "advanced-sermons" ) ?></th>
                <td><input type="text" name="sermon_bulletin" id="sermon_bulletin" value="<?php echo $sermon_bulletin; ?>" />
                    <input type="button" name="sermon_bulletin_button" id="sermon_bulletin_button" value="<?php _e( 'Add File' ) ?>" />
                <p>
                <?php _e( "Add or paste a bulletin file link for this $sermon_label_slug.", "advanced-sermons" ) ?>
                </p>
                </td>
                </tr>
            <?php } ?>


        </table>

        <!-- Meta Box JS -->

        <script type = "text/javascript">
                // Uploading Sermon MP4
                var file_frame;
            jQuery('#sermon_mp4_button').on('click', function(audio) {
                audio.preventDefault();
                // If the media frame already exists, reopen it.
                // if (file_frame) {
                //    file_frame.open();
                //    return;
                // }
                // Create the media frame.
                file_frame = wp.media.frames.file_frame = wp.media({
                    title: jQuery(this).data('uploader_title'),
                    button: {
                        text: jQuery(this).data('uploader_button_text'),
                    },
                    multiple: false // Set to true to allow multiple files to be selected
                });
                // When a file is selected, run a callback.
                file_frame.on('select', function(){
                    // We set multiple to false so only get one image from the uploader
                    attachment = file_frame.state().get('selection').first().toJSON();
                    var url = attachment.url;
                    var field = document.getElementById("sermon_mp4");
                    field.value = url; //set which variable you want the field to have
                });
                // Finally, open the modal
                file_frame.open();
            });
            // Uploading Sermon Notes
            var file_frame;
        jQuery('#sermon_pdf_button').on('click', function(pdf) {
            pdf.preventDefault();
            // If the media frame already exists, reopen it.
            // if (file_frame) {
            //    file_frame.open();
            //    return;
            // }
            // Create the media frame.
            file_frame = wp.media.frames.file_frame = wp.media({
                title: jQuery(this).data('uploader_title'),
                button: {
                    text: jQuery(this).data('uploader_button_text'),
                },
                multiple: false // Set to true to allow multiple files to be selected
            });
            // When a file is selected, run a callback.
            file_frame.on('select', function(){
                // We set multiple to false so only get one image from the uploader
                attachment = file_frame.state().get('selection').first().toJSON();
                var url = attachment.url;
                var field = document.getElementById("sermon_pdf");
                field.value = url; //set which variable you want the field to have
            });
            // Finally, open the modal
            file_frame.open();
            });
            // Uploading Bulletin
            var file_frame;
            jQuery('#sermon_bulletin_button').on('click', function(pdf) {
            pdf.preventDefault();
            // If the media frame already exists, reopen it.
            // if (file_frame) {
            //    file_frame.open();
            //    return;
            // }
            // Create the media frame.
            file_frame = wp.media.frames.file_frame = wp.media({
                title: jQuery(this).data('uploader_title'),
                button: {
                    text: jQuery(this).data('uploader_button_text'),
                },
                multiple: false // Set to true to allow multiple files to be selected
            });
            // When a file is selected, run a callback.
            file_frame.on('select', function(){
                // We set multiple to false so only get one image from the uploader
                attachment = file_frame.state().get('selection').first().toJSON();
                var url = attachment.url;
                var field = document.getElementById("sermon_bulletin");
                field.value = url; //set which variable you want the field to have
            });
            // Finally, open the modal
            file_frame.open();
            });
        </script>
        <?php
        wp_nonce_field ( 'c_nonce_field', 'c_wpnonce');
}


/* Do something with the sermon data entered */
add_action('save_post', 'asp_save_sermon_details');
function asp_save_sermon_details($post_id) {
    if ( defined("DOING_AJAX") AND DOING_AJAX )
        return;
        if(!current_user_can('edit_post', $post_id ))
        return;
        if( !isset( $_POST['meta_box_nonce'] ) || !wp_verify_nonce( $_POST['meta_box_nonce'], 'wpp_meta_box_nonce' ) ) return;
        $allowed_html = array(
                'a' => array(
                    'href' => array()
                ));
        update_post_meta ($post_id, 'asp_sermon_youtube', wp_kses( $_POST['sermon_youtube'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_vimeo', wp_kses( $_POST['sermon_vimeo'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_facebook', wp_kses( $_POST['sermon_facebook'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_mp4', wp_kses( $_POST['sermon_mp4'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_audio_embed', $_POST['sermon_audio_embed']);
        update_post_meta ($post_id, 'asp_sermon_soundcloud', wp_kses( $_POST['sermon_soundcloud'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_pdf', wp_kses( $_POST['sermon_pdf'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_bible_passage', wp_kses( $_POST['sermon_bible_passage'], $allowed_html));
        update_post_meta ($post_id, 'asp_sermon_bulletin', wp_kses( $_POST['sermon_bulletin'], $allowed_html));
        do_action( 'asp_hook_sermon_details_metabox_save' );
}
