<?php

// Archive Filter Orderby

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_orderby', 10 );
function asp_archive_filter_orderby() {

$asp_hide_filter_orderby = get_option( 'asp_archive_hide_filter_orderby' ); ?>

		<!-- Orderby Filter -->
		<?php if (empty($asp_hide_filter_orderby)) { ?>
		<select name="orderby" class="asp-filter-orderby">
				<?php
				$orderby_options = array(
						'post_date' => __('Order By Date', 'advanced-sermons'),
						'post_title' => __('Order By Title', 'advanced-sermons'),
						'rand' => __('Random Order', 'advanced-sermons'),
				);
				foreach( $orderby_options as $value => $label ) {
					 	 echo "<option ".selected( $_GET['orderby'], $value )." value='$value'>$label</option>";
				}
				?>
		</select>

		<?php }
}


// Archive Filter Order

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_order', 20 );
function asp_archive_filter_order() {
$asp_hide_filter_order = get_option( 'asp_archive_hide_filter_order' ); ?>

		<!-- Order Filter -->
		<?php if (empty($asp_hide_filter_order)) { ?>
		<select name="order" class="asp-filter-order">
				<?php
				$order_options = array(
						'DESC' => __('Desc', 'advanced-sermons'),
						'ASC' => __('Asc', 'advanced-sermons'),
				);
				foreach( $order_options as $value => $label ) {
						 echo "<option ".selected( $_GET['order'], $value )." value='$value'>$label</option>";
				}
				?>
		</select>

	<?php }
}


// Archive Filter Paged

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_paged', 20 );
function asp_archive_filter_paged() { ?>

		<!-- Paged Filter -->
		<select name="paged" class="asp-filter-paged" style="display: none!important;">
			  <?php
				global $paged;
				$order_options = array(
		         'paged' => $paged,
				);
				foreach( $order_options as $value => $label ) {
						  echo "<option ".selected( $_GET['order'], $value )." value='$value'>$label</option>";
				}
			  ?>
		</select>

<?php }


// Archive Filter Speaker

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_speaker', 30 );
function asp_archive_filter_speaker() {
$asp_hide_filter_speaker = get_option( 'asp_archive_hide_filter_speaker' ); ?>

		<!-- Get sermon speaker data -->
    <?php
		if (empty($asp_hide_filter_speaker)) {
    $taxonomies = array('sermon_speaker'); //CHANGE ME!
    $args = array('orderby'=>'name','hide_empty'=>true);
    $select = asp_filter_terms_dropdown_speaker($taxonomies, $args);
    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
    			echo $select;
		}
}


// Archive Filter Topic

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_topic', 40 );
function asp_archive_filter_topic() {
$asp_hide_filter_topic = get_option( 'asp_archive_hide_filter_topic' ); ?>


		<!-- Get sermon topic data -->
		<?php
		if (empty($asp_hide_filter_topic)) {
		$taxonomies = array('sermon_topics'); //CHANGE ME!
		$args = array('orderby'=>'name','hide_empty'=>true);
		$select = asp_filter_terms_dropdown_topic($taxonomies, $args);
		$select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
					echo $select;
		}
}


// Archive Filter Series

add_action( 'asp_hook_filter_bar_fields', 'asp_archive_filter_series', 50 );
function asp_archive_filter_series() {
$asp_hide_filter_series = get_option( 'asp_archive_hide_filter_series' ); ?>

		<!-- Get sermon series data -->
    <?php
		if (empty($asp_hide_filter_series)) {
    $taxonomies = array('sermon_series'); //CHANGE ME!
    $args = array('orderby'=>'name','hide_empty'=>true);
    $select = asp_filter_terms_dropdown_series($taxonomies, $args);
    $select = preg_replace("#<select([^>]*)>#", "<select$1>", $select);
    			echo $select;
		}
}
