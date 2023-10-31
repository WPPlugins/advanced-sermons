<?php


// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/** Load WordPress export API */
require_once ABSPATH . 'wp-admin/includes/export.php';
// Design page content

add_action('asp_settings_content', 'asp_render_export_page');
function asp_render_export_page()
{
    global $asp_active_tab;
    if ('export' != $asp_active_tab) {
        return;
    }

    ?>

    <h3><?php _e('Export files to XML', 'advanced-sermons'); ?></h3>
    <p class="asp-settings-desc"><?php _e('Export Your Sermons, Series, Speakers, Topics or Books to an XML file','advanced-sermons');?></p>

    <form  method="get" id="asp_export_xml">
        <div class="asp-inner-wrapper">
        <table class="form-table">
            <tbody>
            <tr class="asp-pro-version">
                <th scope="row">
                    <label for="asp_export_type"><?php _e('Export Type', 'advanced-sermons'); ?></label>
                </th>
                <td>
                    <select name="asp_export_type" id="asp_export_type">
                        <option value="sermons">All Sermons</option>
                        <option value="sermon_settings">Settings</option>
                    </select>
                </td>
            </tr>
            <tr class="asp-pro-version">
                <td>
                    <input type="hidden" name="download" value="1">
                    <input type="hidden" name="asp_export" value="true">
                    <input type="hidden" name="post_type" value="sermons">
                    <input type="hidden" name="page" value="asp-settings">
                    <input type="hidden" name="tab" value="export">
                    <input type="hidden" name="cat" value="0">
                    <input type="hidden" name="post_author" value="0">
                    <input type="hidden" name="post_start_date" value="0">
                    <input type="hidden" name="post_end_date" value="0">
                    <input type="hidden" name="post_status" value="0">
                    <input type="hidden" name="page_author" value="0">
                    <input type="hidden" name="page_start_date" value="0">
                    <input type="hidden" name="page_end_date" value="0">
                    <input type="hidden" name="page_status" value="0">
                    <input type="hidden" name="attachment_start_date" value="0">
                    <input type="hidden" name="attachment_end_dat" value="0">
                    <input type="submit" name="submit" class="button button-primary" value="Download Export File">
                </td>
            </tr>
            </tbody>
        </table>
        </div>
    </form>
<?php }

function asp_export_xml()
{
    if (isset($_GET['download']) && $_GET['asp_export'] && $_GET['asp_export_type'] === 'sermons') {
        asp_export_all_sermons();
    }

    if (isset($_GET['download']) && $_GET['asp_export'] && $_GET['asp_export_type'] === 'sermon_settings') {
        $xml = new SimpleXMLElement('<root/>');

        asp_get_sermons_settings($xml);


        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="export_sermons_settings.xml"');
        echo $xml->asXML();
        exit;
    }
}

function asp_export_all_sermons()
{
    $args = array();

    if (isset($_GET['content'])) {
        $args['content'] = $_GET['content'];
    }
    $args['content'] = 'sermons';
    $args['post_type'] = 'sermons';

    $args['taxonomy'] = [
        'sermon_series',
        'sermon_speaker',
        'sermon_topic',
        'sermon_book',
    ];

    $args['numberposts'] = -1;
    $args['exclude'] = [];

    if (isset($_GET['post_author'])) {
        $args['post_author'] = $_GET['post_author'];
    }

    $args = apply_filters('export_args', $args);

    export_wp($args);
    die();
}

// Function that get all sermons to XML
function asp_get_sermons_settings($xml)
{
    $options = apply_filters('asp_options', null);

    foreach ($options as $option_group => $option) {
        $item = $xml->addChild('group');
        $item->addAttribute('setting', $option_group);

        foreach ($option as $key => $option_name) {
            $value = get_option($option_name);
            $item->addChild($option_name, htmlspecialchars($value));
        }
    }

    if (is_plugin_active('advanced-sermons-pro/advanced-sermons-pro.php')) {
        $pro_options = apply_filters('asp_pro_options', null);

        foreach ($pro_options as $option_group => $option) {
            $item = $xml->addChild('group');
            $item->addAttribute('setting', $option_group);
            $item->addAttribute('version', 'pro');

            foreach ($option as $key => $option_name) {
                $value = get_option($option_name);
                $item->addChild($option_name, htmlspecialchars($value));
            }
        }
    }
}


add_action('admin_init', 'asp_export_xml');


