<?php
get_header();
$locations = array( 'port-harcourt', 'lagos', 'abuja' );
$markets = array( 'market-a' => 'Market A', 'market-b' => 'Market B', 'market-c' => 'Market C' );
$location = isset( $_GET['location'] ) ? sanitize_key( wp_unslash( $_GET['location'] ) ) : '';
$market = isset( $_GET['market'] ) ? sanitize_key( wp_unslash( $_GET['market'] ) ) : '';
$location = in_array( $location, $locations, true ) ? $location : '';
$market = isset( $markets[ $market ] ) ? $market : '';
$products = cookonline_tafid_products();
$categories = array( 'All', 'Rice & Grains', 'Tubers', 'Tomatoes & Pepper', 'Vegetables', 'Soup Ingredients', 'Seafood & Proteins', 'Meat & Fish', 'Oils & Seasoning', 'Swallow & Flour', 'Beverages', 'Household' );
?>
<section class="cook-shell cook-market-page">
<?php if ( ! $location ) : ?>
	<div class="cook-market-form-panel cook-card">
		<p class="cook-eyebrow">BUY INGREDIENTS</p><h1>Choose your shopping location</h1>
		<p>Select your city to see available local markets.</p>
		<form action="<?php echo esc_url( home_url( '/markets/' ) ); ?>" method="get" data-required-select-form>
			<label for="cook-location">Shopping location</label>
			<select class="cook-market-dropdown" id="cook-location" name="location" data-required-select>
				<option value="">Select location</option><option value="port-harcourt">Port Harcourt</option><option value="lagos">Lagos</option><option value="abuja">Abuja</option>
			</select>
			<p class="cook-inline-error" data-select-error hidden>Please select a location to continue.</p>
			<button class="cook-button" type="submit">Continue</button>
		</form>
		<button class="cook-button cook-button-muted" type="button" disabled>Use my location <small>Coming later</small></button>
	</div>
<?php elseif ( 'lagos' === $location || 'abuja' === $location ) : ?>
	<div class="cook-market-form-panel cook-card">
		<p class="cook-eyebrow">COMING SOON</p><h1>CookOnline is coming soon to <?php echo esc_html( ucfirst( $location ) ); ?>.</h1>
		<p>We are preparing local-market ingredient shopping for your city.</p>
		<a class="cook-button cook-button-secondary" href="<?php echo esc_url( home_url( '/markets/' ) ); ?>">Back to location selection</a>
	</div>
<?php elseif ( ! $market ) : ?>
	<div class="cook-market-form-panel cook-card">
		<p class="cook-eyebrow">PORT HARCOURT IS ACTIVE</p><h1>Choose a Port Harcourt Market</h1>
		<p>Select where CookOnline should shop your ingredients.</p>
		<form action="<?php echo esc_url( home_url( '/markets/' ) ); ?>" method="get" data-required-select-form>
			<input type="hidden" name="location" value="port-harcourt">
			<label for="cook-market">Select market</label>
			<select class="cook-market-dropdown" id="cook-market" name="market" data-required-select>
				<option value="">Select market</option><option value="market-a">Market A</option><option value="market-b">Market B</option><option value="market-c">Market C</option>
			</select>
			<p class="cook-inline-error" data-select-error hidden>Please select a market to continue.</p>
			<button class="cook-button" type="submit">Shop selected market</button>
		</form>
		<a class="cook-text-link" href="<?php echo esc_url( home_url( '/markets/' ) ); ?>">Back to location selection</a>
	</div>
<?php else : ?>
	<?php $market_name = $markets[ $market ]; ?>
	<section class="cook-shop-toolbar">
		<label class="cook-search"><span class="screen-reader-text">Find an ingredient</span><input type="search" placeholder="Find an ingredient" data-product-search></label>
		<span class="cook-chip">Port Harcourt</span><span class="cook-chip"><?php echo esc_html( $market_name ); ?></span>
		<a class="cook-text-link" href="<?php echo esc_url( home_url( '/markets/?location=port-harcourt' ) ); ?>">Change market</a>
		<a href="<?php echo esc_url( home_url( '/sign-in/' ) ); ?>">Sign in</a><a class="cook-cart-link" href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" data-cart-link>Cart</a>
	</section>
	<div class="cook-shop-heading"><div><p class="cook-eyebrow">Port Harcourt · <?php echo esc_html( $market_name ); ?></p><h1><?php echo esc_html( $market_name ); ?> ingredients</h1></div></div>
	<nav class="cook-category-row" aria-label="Product categories">
		<?php foreach ( $categories as $index => $category ) : ?><button class="<?php echo 0 === $index ? 'is-active' : ''; ?>" type="button" data-category="<?php echo esc_attr( $category ); ?>"><?php echo esc_html( $category ); ?></button><?php endforeach; ?>
	</nav>
	<div class="cook-product-tools">
		<strong data-product-count>Showing <?php echo esc_html( count( $products ) ); ?> items</strong>
		<label>Sort <select data-product-sort><option value="featured">Featured</option><option value="name">Name</option><option value="price-asc">Price: low to high</option><option value="price-desc">Price: high to low</option></select></label>
		<label>Availability <select data-product-stock><option value="all">All</option><option value="in">In stock only</option><option value="out">Out of stock only</option></select></label>
	</div>
	<div class="cook-product-grid" data-product-grid>
	<?php foreach ( $products as $product ) : ?>
		<article class="cook-product-card" data-product-card data-id="<?php echo esc_attr( $product['id'] ); ?>" data-name="<?php echo esc_attr( $product['name'] ); ?>" data-category="<?php echo esc_attr( $product['category'] ); ?>" data-unit="<?php echo esc_attr( $product['unit'] ); ?>" data-price="<?php echo esc_attr( $product['price'] ); ?>" data-stock="<?php echo $product['stock'] ? 'in' : 'out'; ?>" data-order="<?php echo esc_attr( $product['display_order'] ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/placeholder.svg' ); ?>" alt="" width="240" height="160">
			<div class="cook-product-card-body"><span class="cook-product-tag"><?php echo esc_html( $product['tag'] ); ?></span><h2><?php echo esc_html( $product['name'] ); ?></h2><p><?php echo esc_html( $product['unit'] ); ?></p><strong>₦<?php echo esc_html( number_format_i18n( $product['price'] ) ); ?></strong>
			<div class="cook-product-action" data-product-action><?php if ( $product['stock'] ) : ?><button class="cook-add-button" type="button" data-cart-add>Add</button><?php else : ?><span class="cook-out-stock">Out of stock</span><?php endif; ?></div></div>
		</article>
	<?php endforeach; ?>
	</div>
	<a class="cook-cart-summary" href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" data-cart-summary hidden></a>
<?php endif; ?>
</section>
<?php get_footer(); ?>
