<?php
/**
 * Juice Project Theme functions and definitions
 */

if ( ! function_exists( 'juice_theme_setup' ) ) :
	function juice_theme_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );
	}
endif;
add_action( 'after_setup_theme', 'juice_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function juice_theme_scripts() {
	// Enqueue default style.css
	wp_enqueue_style( 'juice-theme-style', get_stylesheet_uri(), array(), '1.0.0' );
	
	// Enqueue main custom CSS
	wp_enqueue_style( 'juice-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), time() );

	// Enqueue GSAP Core & ScrollTrigger from CDN
	wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
	wp_enqueue_script( 'scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array('gsap'), '3.12.5', true );

	// Enqueue our custom animation script
	wp_enqueue_script( 'juice-script', get_template_directory_uri() . '/assets/js/script.js', array('gsap', 'scrolltrigger'), time(), true );
}
add_action( 'wp_enqueue_scripts', 'juice_theme_scripts' );


/**
 * Register 'Juices' Custom Post Type
 */
function juice_register_cpt() {
	$labels = array(
		'name'                  => _x( 'Juices', 'Post type general name', 'juice-theme' ),
		'singular_name'         => _x( 'Juice', 'Post type singular name', 'juice-theme' ),
		'menu_name'             => _x( 'Juices', 'Admin Menu text', 'juice-theme' ),
		'name_admin_bar'        => _x( 'Juice', 'Add New on Toolbar', 'juice-theme' ),
		'add_new'               => __( 'Add New', 'juice-theme' ),
		'add_new_item'          => __( 'Add New Juice', 'juice-theme' ),
		'new_item'              => __( 'New Juice', 'juice-theme' ),
		'edit_item'             => __( 'Edit Juice', 'juice-theme' ),
		'view_item'             => __( 'View Juice', 'juice-theme' ),
		'all_items'             => __( 'All Juices', 'juice-theme' ),
		'search_items'          => __( 'Search Juices', 'juice-theme' ),
		'parent_item_colon'     => __( 'Parent Juices:', 'juice-theme' ),
		'not_found'             => __( 'No juices found.', 'juice-theme' ),
		'not_found_in_trash'    => __( 'No juices found in Trash.', 'juice-theme' )
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'juice' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'          => 'dashicons-carrot', // fun icon
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'       => true, // Enable Gutenberg
	);

	register_post_type( 'juice', $args );
}
add_action( 'init', 'juice_register_cpt' );

/**
 * Add Meta Boxes for Juice Data
 */
function juice_add_meta_boxes() {
	add_meta_box(
		'juice_product_data',                 // Unique ID
		'Juice Product Details',              // Box title
		'juice_product_data_html',            // Content callback, must be of type callable
		'juice'                               // Post type
	);
}
add_action( 'add_meta_boxes', 'juice_add_meta_boxes' );

function juice_product_data_html( $post ) {
	$bg_text = get_post_meta( $post->ID, '_juice_bg_text', true );
	$color_start = get_post_meta( $post->ID, '_juice_color_start', true );
	$color_end = get_post_meta( $post->ID, '_juice_color_end', true );
	$price_500 = get_post_meta( $post->ID, '_juice_price_500', true );
	$price_300 = get_post_meta( $post->ID, '_juice_price_300', true );
	$price_100 = get_post_meta( $post->ID, '_juice_price_100', true );

	wp_nonce_field( 'juice_save_product_data', 'juice_product_nonce' );
	?>
	<p>
		<label for="juice_bg_text">Background Text (e.g. BE RY):</label><br>
		<input type="text" id="juice_bg_text" name="juice_bg_text" value="<?php echo esc_attr( $bg_text ); ?>" style="width:100%;" />
	</p>
	<p>
		<label for="juice_color_start">Gradient Start Color (Hex):</label><br>
		<input type="color" id="juice_color_start" name="juice_color_start" value="<?php echo esc_attr( $color_start ); ?>" />
	</p>
	<p>
		<label for="juice_color_end">Gradient End Color (Hex):</label><br>
		<input type="color" id="juice_color_end" name="juice_color_end" value="<?php echo esc_attr( $color_end ); ?>" />
	</p>
	<p>
		<label for="juice_price_500">Price 500ml:</label><br>
		<input type="text" id="juice_price_500" name="juice_price_500" value="<?php echo esc_attr( $price_500 ); ?>" />
	</p>
	<p>
		<label for="juice_price_300">Price 300ml:</label><br>
		<input type="text" id="juice_price_300" name="juice_price_300" value="<?php echo esc_attr( $price_300 ); ?>" />
	</p>
	<p>
		<label for="juice_price_100">Price 100ml:</label><br>
		<input type="text" id="juice_price_100" name="juice_price_100" value="<?php echo esc_attr( $price_100 ); ?>" />
	</p>
	<?php
}

function juice_save_product_data( $post_id ) {
	if ( ! isset( $_POST['juice_product_nonce'] ) || ! wp_verify_nonce( $_POST['juice_product_nonce'], 'juice_save_product_data' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['juice_bg_text'] ) ) {
		update_post_meta( $post_id, '_juice_bg_text', sanitize_text_field( $_POST['juice_bg_text'] ) );
	}
	if ( isset( $_POST['juice_color_start'] ) ) {
		update_post_meta( $post_id, '_juice_color_start', sanitize_hex_color( $_POST['juice_color_start'] ) );
	}
	if ( isset( $_POST['juice_color_end'] ) ) {
		update_post_meta( $post_id, '_juice_color_end', sanitize_hex_color( $_POST['juice_color_end'] ) );
	}
	if ( isset( $_POST['juice_price_500'] ) ) {
		update_post_meta( $post_id, '_juice_price_500', sanitize_text_field( $_POST['juice_price_500'] ) );
	}
	if ( isset( $_POST['juice_price_300'] ) ) {
		update_post_meta( $post_id, '_juice_price_300', sanitize_text_field( $_POST['juice_price_300'] ) );
	}
	if ( isset( $_POST['juice_price_100'] ) ) {
		update_post_meta( $post_id, '_juice_price_100', sanitize_text_field( $_POST['juice_price_100'] ) );
	}
}
add_action( 'save_post', 'juice_save_product_data' );
