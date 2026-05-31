<?php get_header(); ?>
<section class="cook-shell cook-page-intro">
	<p class="cook-eyebrow">GET MEAL</p>
	<h1>How would you like to plan your meal?</h1>
	<div class="cook-hero-tabs" role="tablist" aria-label="Get Meal options">
		<?php
		$tabs = array(
			array( 'cook', 'Cook your meal', 'Select a dish and get the required ingredients.', 'Start cooking flow', '#' ),
			array( 'market', 'Buy ingredients from local market', 'Shop ingredients from nearby local markets.', 'Buy ingredients', home_url( '/markets/' ) ),
			array( 'diet', 'Get diets for specific health conditions', 'Browse diet-focused meal options when available.', 'Explore diets', '#' ),
			array( 'monthly', 'Plan family monthly meal', 'Organize meals and monthly family shopping.', 'Plan monthly meals', '#' ),
		);
		foreach ( $tabs as $index => $tab ) :
			?>
			<button class="cook-hero-tab <?php echo 0 === $index ? 'is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="meal-panel-<?php echo esc_attr( $tab[0] ); ?>" data-meal-tab="<?php echo esc_attr( $tab[0] ); ?>"><?php echo esc_html( $tab[1] ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="cook-tab-panels">
		<?php foreach ( $tabs as $index => $tab ) : ?>
		<section class="cook-card cook-meal-panel <?php echo 0 === $index ? 'is-active' : ''; ?>" id="meal-panel-<?php echo esc_attr( $tab[0] ); ?>" role="tabpanel" data-meal-panel="<?php echo esc_attr( $tab[0] ); ?>">
			<h2><?php echo esc_html( $tab[1] ); ?></h2><p><?php echo esc_html( $tab[2] ); ?></p>
			<a class="cook-button" href="<?php echo esc_url( $tab[4] ); ?>"><?php echo esc_html( $tab[3] ); ?></a>
		</section>
		<?php endforeach; ?>
	</div>
</section>
<?php get_footer(); ?>
