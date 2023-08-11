<?php


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


// Add the series detail fields to the add new series page
function asp_series_details_add_new_meta() { ?>

    <div class="form-field">
        <label for="asp_series_meta[series_date]"><?php _e( 'Start Date / Series Dates', 'advanced-sermons' ); ?></label>
        <input type="text" placeholder="Example: March 10, 2022" name="asp_series_meta[series_date]" id="asp_series_meta[series_date]" value="">
        <p style="padding-bottom: 8px; padding-top: 1px;">This is for informational use only. Series are displayed in the order of creation.</p>
    </div>

<?php }
add_action( 'sermon_series_add_form_fields', 'asp_series_details_add_new_meta', 1, 2 );


// Add the series detail fields to the edit series page

function asp_series_details_edit_meta($term) {

		// Put the term ID into a variable
		$asp_series_id = $term->term_id;

		// Retrieve the existing value(s) for this meta field. This returns an array
		$asp_series_meta = get_option( "taxonomy_$asp_series_id" );

    ?>

    <tr class="form-field">
    <th scope="row" valign="top"><label for="asp_series_meta[series_date]"><?php _e( 'Start Date / Series Dates', 'advanced-sermons' ); ?></label></th>
        <td>
            <input type="text" name="asp_series_meta[series_date]" id="asp_series_meta[series_date]" value="<?php if ( !empty($asp_series_meta['series_date'])) { echo esc_attr( $asp_series_meta['series_date'] ) ? esc_attr( $asp_series_meta['series_date'] ) : '' ; } ?>">
            <p style="padding-bottom: 8px;">This is for informational use only. Series are displayed in the order of creation.</p>
        </td>
    </tr>

<?php }
add_action( 'sermon_series_edit_form_fields', 'asp_series_details_edit_meta', 1, 2 );


// Save extra taxonomy fields callback function

function asp_series_details_save_meta( $term_id ) {
    if ( isset( $_POST['asp_series_meta'] ) ) {
      	$asp_series_id = $term_id;
      	$asp_series_meta = get_option( "taxonomy_$asp_series_id" );
      	$cat_keys = array_keys( $_POST['asp_series_meta'] );
          	foreach ( $cat_keys as $key ) {
            		if ( isset ( $_POST['asp_series_meta'][$key] ) ) {
            			$asp_series_meta[$key] = $_POST['asp_series_meta'][$key];
            		}
          	}
  	// Save the option array.
  	update_option( "taxonomy_$asp_series_id", $asp_series_meta );
    }
}
add_action( 'edited_sermon_series', 'asp_series_details_save_meta', 10, 2 );
add_action( 'create_sermon_series', 'asp_series_details_save_meta', 10, 2 );


// Add series details to taxamony columns

add_filter( 'manage_edit-sermon_series_columns', 'asp_taxonomy_columns_series_details', 1);
add_filter( 'manage_sermon_series_custom_column', 'asp_taxonomy_columns_series_details_manage', 1, 3);

function asp_taxonomy_columns_series_details($columns) {
    $columns['series-date'] = 'Series Date';
    return $columns;
}
function asp_taxonomy_columns_series_details_manage( $out ,$column_name, $term_id) {
    global $wp_version;
  	$asp_series_id = $term_id;
  	$asp_series_meta = get_option( "taxonomy_$asp_series_id" );
      if ( $column_name == 'series-date' && !empty($asp_series_meta) ) {
  		    $asp_series_date = $asp_series_meta['series_date'];
          if( ( ( float )$wp_version )<3.1 )
              return $asp_series_date;
          else
              echo "$asp_series_date";
      }
}


// Make series detail columns sortable

function asp_register_series_details_column_for_issues_sortable($columns) {
  $columns['series-date'] = 'Date';
		return $columns;
}
add_filter('manage_edit-sermon_series_sortable_columns', 'asp_register_series_details_column_for_issues_sortable');


// Change order of series details admin column

function asp_series_admin_column_order($defaults) {

    $new = array();
    $tags = $defaults['tags'];  // save the tags column
    unset($defaults['tags']);   // remove it from the columns list

    foreach($defaults as $key=>$value) {
        if($key=='slug') {  // when we find the date column
           $new['series-date'] = $tags;  // put the tags column before it
        }
        $new[$key]=$value;
    }

    return $new;
}
add_filter('manage_edit-sermon_series_columns', 'asp_series_admin_column_order');
