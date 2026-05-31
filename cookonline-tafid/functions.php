<?php
/**
 * CookOnline Tafid theme functions.
 *
 * @package CookOnline_Tafid
 */

defined( 'ABSPATH' ) || exit;

function cookonline_tafid_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'cookonline_tafid_setup' );

function cookonline_tafid_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'cookonline-tafid', get_template_directory_uri() . '/assets/css/cookonline.css', array(), $version );
	wp_enqueue_script( 'cookonline-tafid', get_template_directory_uri() . '/assets/js/cookonline.js', array(), $version, true );
	wp_localize_script(
		'cookonline-tafid',
		'cookonlineConfig',
		array(
			'cartUrl'     => home_url( '/cart/' ),
			'checkoutUrl' => home_url( '/checkout/' ),
			'currency'    => '₦',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cookonline_tafid_assets' );

function cookonline_tafid_products() {
	$products = array(
		array( 'local-rice', 'Local Rice', 'Rice & Grains', '1 paint bucket', 4500, 'Local favourite', true ),
		array( 'foreign-rice', 'Foreign Rice', 'Rice & Grains', '1 paint bucket', 6000, 'Popular', true ),
		array( 'beans', 'Beans', 'Rice & Grains', '1 paint bucket', 3800, 'Market staple', true ),
		array( 'yam', 'Yam', 'Tubers', '1 tuber', 1800, 'Fresh pick', true ),
		array( 'sweet-potatoes', 'Sweet Potatoes', 'Tubers', '1 basket', 2500, 'Fresh pick', true ),
		array( 'irish-potatoes', 'Irish Potatoes', 'Tubers', '1 basket', 3000, 'Fresh pick', false ),
		array( 'tomatoes', 'Tomatoes', 'Tomatoes & Pepper', '1 basket', 4000, 'Market fresh', true ),
		array( 'pepper', 'Pepper', 'Tomatoes & Pepper', '1 paint bucket', 2500, 'Market fresh', true ),
		array( 'tatashe', 'Tatashe', 'Tomatoes & Pepper', '1 paint bucket', 3000, 'Market fresh', true ),
		array( 'onions', 'Onions', 'Tomatoes & Pepper', '1 paint bucket', 2800, 'Kitchen essential', true ),
		array( 'ugwu', 'Ugwu', 'Vegetables', '1 bunch', 500, 'Leafy fresh', true ),
		array( 'okra', 'Okra', 'Vegetables', '1 bowl', 800, 'Soup essential', true ),
		array( 'waterleaf', 'Waterleaf', 'Vegetables', '1 bunch', 500, 'Leafy fresh', false ),
		array( 'scent-leaf', 'Scent Leaf', 'Vegetables', '1 bunch', 400, 'Leafy fresh', true ),
		array( 'egusi', 'Egusi', 'Soup Ingredients', '1 paint bucket', 6500, 'Soup essential', true ),
		array( 'ogbono', 'Ogbono', 'Soup Ingredients', '1 cup', 2000, 'Soup essential', true ),
		array( 'stockfish', 'Stockfish', 'Soup Ingredients', '1 piece', 3500, 'Soup essential', true ),
		array( 'dry-fish', 'Dry Fish', 'Soup Ingredients', '1 piece', 2500, 'Soup essential', true ),
		array( 'crayfish-cup', 'Crayfish', 'Seafood & Proteins', '1 cup', 1500, 'Protein pick', true ),
		array( 'crayfish-bucket', 'Crayfish', 'Seafood & Proteins', '1 paint bucket', 8000, 'Value size', true ),
		array( 'fresh-fish', 'Fresh Fish', 'Seafood & Proteins', '1 kg', 4500, 'Protein pick', true ),
		array( 'chicken', 'Chicken', 'Seafood & Proteins', '1 kg', 4000, 'Protein pick', false ),
		array( 'palm-oil', 'Palm Oil', 'Oils & Seasoning', '1 bottle', 1800, 'Kitchen essential', true ),
		array( 'groundnut-oil', 'Groundnut Oil', 'Oils & Seasoning', '1 bottle', 2300, 'Kitchen essential', true ),
		array( 'maggi-cubes', 'Maggi Cubes', 'Oils & Seasoning', '1 pack', 900, 'Seasoning', true ),
		array( 'knorr-cubes', 'Knorr Cubes', 'Oils & Seasoning', '1 pack', 950, 'Seasoning', true ),
		array( 'salt', 'Salt', 'Oils & Seasoning', '1 pack', 500, 'Kitchen essential', true ),
		array( 'garri', 'Garri', 'Swallow & Flour', '1 paint bucket', 2200, 'Local favourite', true ),
		array( 'semo', 'Semo', 'Swallow & Flour', '1 pack', 2000, 'Pantry pick', true ),
		array( 'poundo-yam', 'Poundo Yam', 'Swallow & Flour', '1 pack', 2800, 'Pantry pick', true ),
		array( 'wheat-meal', 'Wheat Meal', 'Swallow & Flour', '1 pack', 2500, 'Pantry pick', false ),
	);

	return array_map(
		function ( $product, $index ) {
			return array(
				'id'            => $product[0],
				'name'          => $product[1],
				'category'      => $product[2],
				'unit'          => $product[3],
				'price'         => $product[4],
				'tag'           => $product[5],
				'stock'         => $product[6],
				'display_order' => $index + 1,
			);
		},
		$products,
		array_keys( $products )
	);
}

function cookonline_tafid_numeric_customer_id() {
	$year = gmdate( 'Y' );
	$option_name = 'cookonline_tafid_customer_sequence_' . $year;
	$sequence = (int) get_option( $option_name, 0 ) + 1;
	update_option( $option_name, $sequence, false );
	return $year . str_pad( (string) $sequence, 6, '0', STR_PAD_LEFT );
}

function cookonline_tafid_signup_url( $next = '' ) {
	$url = home_url( '/get-meal-signup/' );
	return $next ? add_query_arg( 'next', sanitize_key( $next ), $url ) : $url;
}

function cookonline_tafid_process_signup() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['cookonline_signup_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cookonline_signup_nonce'] ) ), 'cookonline_signup' ) ) {
		wp_die( esc_html__( 'Your form session expired. Please try again.', 'cookonline-tafid' ) );
	}

	$method = isset( $_POST['signup_method'] ) ? sanitize_key( wp_unslash( $_POST['signup_method'] ) ) : '';
	$method = in_array( $method, array( 'email', 'phone' ), true ) ? $method : '';
	$first_name = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last_name = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';
	$confirm = isset( $_POST['confirm_password'] ) ? (string) wp_unslash( $_POST['confirm_password'] ) : '';
	$referral = isset( $_POST['referral_code'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_code'] ) ) : '';
	$next = isset( $_POST['next'] ) ? sanitize_key( wp_unslash( $_POST['next'] ) ) : '';
	$errors = array();

	if ( ! $method || ! $first_name || ! $last_name || ! $phone || ! $password ) {
		$errors[] = __( 'Please complete every required field.', 'cookonline-tafid' );
	}
	if ( 'email' === $method && ( ! $email || ! is_email( $email ) ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'cookonline-tafid' );
	}
	if ( strlen( $password ) < 8 ) {
		$errors[] = __( 'Use a password with at least 8 characters.', 'cookonline-tafid' );
	}
	if ( $password !== $confirm ) {
		$errors[] = __( 'Your passwords do not match.', 'cookonline-tafid' );
	}
	if ( empty( $_POST['agreement'] ) || empty( $_POST['privacy'] ) ) {
		$errors[] = __( 'Accept the User Agreement and Privacy Policy to continue.', 'cookonline-tafid' );
	}

	$username = 'email' === $method ? $email : 'cookonline_' . preg_replace( '/\D+/', '', $phone );
	$user_email = $email;
	if ( ! $username ) {
		$errors[] = __( 'Please enter a valid phone number.', 'cookonline-tafid' );
	}
	if ( username_exists( $username ) || ( $user_email && email_exists( $user_email ) ) ) {
		$errors[] = __( 'An account already exists for these details.', 'cookonline-tafid' );
	}

	if ( $errors ) {
		set_transient( 'cookonline_signup_errors_' . wp_get_session_token(), $errors, MINUTE_IN_SECONDS );
		wp_safe_redirect( cookonline_tafid_signup_url( $next ) );
		exit;
	}

	$user_id = wp_insert_user(
		array(
			'user_login' => $username,
			'user_email' => $user_email,
			'user_pass'  => $password,
			'first_name' => $first_name,
			'last_name'  => $last_name,
			'role'       => 'subscriber',
		)
	);
	if ( is_wp_error( $user_id ) ) {
		set_transient( 'cookonline_signup_errors_' . wp_get_session_token(), array( $user_id->get_error_message() ), MINUTE_IN_SECONDS );
		wp_safe_redirect( cookonline_tafid_signup_url( $next ) );
		exit;
	}

	$timestamp = current_time( 'mysql' );
	update_user_meta( $user_id, 'cookonline_phone', $phone );
	update_user_meta( $user_id, 'cookonline_signup_method', $method );
	update_user_meta( $user_id, 'cookonline_referral_code', $referral );
	update_user_meta( $user_id, 'cookonline_agreement_timestamp', $timestamp );
	update_user_meta( $user_id, 'cookonline_privacy_timestamp', $timestamp );
	update_user_meta( $user_id, 'cookonline_numeric_customer_id', cookonline_tafid_numeric_customer_id() );
	update_user_meta( $user_id, 'cookonline_intended_next_flow', $next );
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id );
	wp_safe_redirect( 'checkout' === $next ? home_url( '/checkout/' ) : home_url( '/customer-home/' ) );
	exit;
}
add_action( 'template_redirect', 'cookonline_tafid_process_signup' );

function cookonline_tafid_signup_errors() {
	$key = 'cookonline_signup_errors_' . wp_get_session_token();
	$errors = get_transient( $key );
	delete_transient( $key );
	return is_array( $errors ) ? $errors : array();
}

function cookonline_tafid_profile_fields( $user ) {
	$fields = array(
		'cookonline_numeric_customer_id'    => __( 'Numeric customer ID', 'cookonline-tafid' ),
		'cookonline_phone'                  => __( 'Phone number', 'cookonline-tafid' ),
		'cookonline_signup_method'          => __( 'Signup method', 'cookonline-tafid' ),
		'cookonline_referral_code'          => __( 'Referral code', 'cookonline-tafid' ),
		'cookonline_agreement_timestamp'    => __( 'Agreement accepted', 'cookonline-tafid' ),
		'cookonline_privacy_timestamp'      => __( 'Privacy accepted', 'cookonline-tafid' ),
		'cookonline_intended_next_flow'     => __( 'Intended next flow', 'cookonline-tafid' ),
	);
	?>
	<h2><?php esc_html_e( 'CookOnline customer details', 'cookonline-tafid' ); ?></h2>
	<table class="form-table" role="presentation">
		<?php foreach ( $fields as $key => $label ) : ?>
		<tr><th><?php echo esc_html( $label ); ?></th><td><?php echo esc_html( get_user_meta( $user->ID, $key, true ) ); ?></td></tr>
		<?php endforeach; ?>
	</table>
	<?php
}
add_action( 'show_user_profile', 'cookonline_tafid_profile_fields' );
add_action( 'edit_user_profile', 'cookonline_tafid_profile_fields' );

/**
 * Future integration seam: a backend setting named price_per_km can feed a
 * Google Maps distance calculation and nearest-market suggestion here.
 */
function cookonline_tafid_price_per_km() {
	return apply_filters( 'cookonline_tafid_price_per_km', null );
}
