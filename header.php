<?php
if (!defined('ABSPATH')) {
    exit;
}

$sign_in_url = cookonline_tafid_sign_in_url(cookonline_tafid_page_url('customer-home'));
$cart_url    = cookonline_tafid_page_url('cart');
$app_icon    = cookonline_tafid_app_icon_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="cook-shell">
    <a class="skip-link" href="#siteMain"><?php esc_html_e('Skip to content', 'cookonline-tafid'); ?></a>
    <header class="site-header" id="siteHeader">
        <div class="site-header__inner">
            <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="site-brand__mark" aria-hidden="true">
                    <?php if ($app_icon) : ?>
                        <img class="site-brand__image" src="<?php echo esc_url($app_icon); ?>" alt="">
                    <?php else : ?>
                        C
                    <?php endif; ?>
                </span>
                <span class="site-brand__text"><?php esc_html_e('CookOnline by Tafid', 'cookonline-tafid'); ?></span>
            </a>

            <button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="siteNavPanel">
                <span></span>
                <span></span>
                <span></span>
                <span class="screen-reader-text"><?php esc_html_e('Toggle navigation', 'cookonline-tafid'); ?></span>
            </button>

            <div class="site-nav-panel" id="siteNavPanel">
                <nav class="site-nav" aria-label="<?php esc_attr_e('Primary navigation', 'cookonline-tafid'); ?>">
                    <ul class="site-menu">
                        <?php foreach (cookonline_tafid_nav_items() as $slug => $label) : ?>
                            <li><a href="<?php echo esc_url(cookonline_tafid_page_url($slug)); ?>"><?php echo esc_html($label); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>

                <div class="site-actions">
                    <a class="button button-secondary sign-in-link" href="<?php echo esc_url($sign_in_url); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                    <a class="cart-link" href="<?php echo esc_url($cart_url); ?>" aria-label="<?php echo esc_attr(cookonline_tafid_header_cart_aria_label()); ?>">
                        <span class="cart-link__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 6h2l2 9h8l2-6H8"></path>
                                <circle cx="10" cy="19" r="1"></circle>
                                <circle cx="16" cy="19" r="1"></circle>
                            </svg>
                        </span>
                        <span class="cart-link__label"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                        <span class="cart-link__count" id="siteCartCount" hidden>0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>
