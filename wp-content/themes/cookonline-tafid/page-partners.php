<?php get_header(); ?>
<section class="cook-shell cook-page-intro"><p class="cook-eyebrow">PARTNER WITH TAFID</p><h1>Choose how you want to partner</h1><div class="cook-partner-grid">
<?php $partners = array( 'Food Vendor' => 'A person or business that cooks and sells food.', 'Delivery Vendor' => 'Bike or car delivery partner.', 'Market Agent' => 'Buys ingredients from market and hands over to delivery vendor.' ); foreach ( $partners as $title => $text ) : ?><article class="cook-card"><h2><?php echo esc_html( $title ); ?></h2><p><?php echo esc_html( $text ); ?></p><a class="cook-button" href="#">Start partner signup</a></article><?php endforeach; ?>
</div></section>
<?php get_footer(); ?>
