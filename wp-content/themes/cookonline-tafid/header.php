<?php
if (!defined('ABSPATH')) {
    exit;
}

$app_icon = cookonline_tafid_app_icon_url();
$logo = cookonline_tafid_logo_url();
$current_url = home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''));
$sign_in_url = cookonline_tafid_sign_in_url($current_url, 'checkout', cookonline_tafid_current_referral_code());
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
<header class="site-header">
    <div class="site-header__inner">
        <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="site-brand__mark" aria-hidden="true">
                <?php if ($app_icon) : ?>
                    <img class="site-brand__image" src="<?php echo esc_url($app_icon); ?>" alt="">
                <?php else : ?>
                    C
                <?php endif; ?>
            </span>
            <span class="site-brand__copy">CookOnline by Tafid</span>
        </a>

        <form class="site-search" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>">
            <label class="screen-reader-text" for="headerIngredientSearch"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></label>
            <input id="headerIngredientSearch" type="search" name="q" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" value="<?php echo esc_attr(wp_unslash($_GET['q'] ?? '')); ?>">
        </form>

        <nav class="site-nav" aria-label="<?php esc_attr_e('Primary navigation', 'cookonline-tafid'); ?>">
            <a href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" class="site-nav__link site-nav__link--location"><?php esc_html_e('Choose location', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url(cookonline_tafid_page_url('meals')); ?>" class="site-nav__link"><?php esc_html_e('Meals', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" class="site-nav__link"><?php esc_html_e('Buy Ingredients', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url(cookonline_tafid_page_url('partners')); ?>" class="site-nav__link"><?php esc_html_e('Partners', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url(home_url('/support/')); ?>" class="site-nav__link"><?php esc_html_e('Support', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url($sign_in_url); ?>" class="site-nav__action"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
            <a href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>" class="site-nav__cart" id="siteHeaderCart">
                <span class="site-nav__cart-label"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                <span class="site-nav__cart-meta" id="siteHeaderCartMeta" hidden></span>
            </a>
        </nav>
    </div>
</header>

