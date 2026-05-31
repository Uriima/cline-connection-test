<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="cook-header">
	<div class="cook-header-main cook-shell">
		<a class="cook-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">CookOnline <span>by Tafid</span></a>
		<label class="cook-search"><span class="screen-reader-text"><?php esc_html_e( 'Find an ingredient', 'cookonline-tafid' ); ?></span><input type="search" placeholder="Find an ingredient" data-header-search></label>
		<a class="cook-location-control" href="<?php echo esc_url( home_url( '/markets/' ) ); ?>">Choose location</a>
		<div class="cook-header-actions">
			<a href="<?php echo esc_url( home_url( '/sign-in/' ) ); ?>">Sign in</a>
			<a class="cook-cart-link" href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" data-cart-link>Cart</a>
		</div>
	</div>
	<nav class="cook-nav cook-shell" aria-label="Marketplace navigation">
		<a href="<?php echo esc_url( home_url( '/meals/' ) ); ?>">Meals</a>
		<a href="<?php echo esc_url( home_url( '/markets/' ) ); ?>">Buy Ingredients</a>
		<a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>">Partners</a>
	</nav>
</header>
<main class="cook-main">
