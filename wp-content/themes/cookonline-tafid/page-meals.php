<?php
get_header();
$tiles = array(
    array(
        'title'       => __('Cook your meal', 'cookonline-tafid'),
        'description' => __('Build an ingredient basket around common home-cooked dishes before checkout.', 'cookonline-tafid'),
        'href'        => cookonline_tafid_page_url('cook-your-meal'),
    ),
    array(
        'title'       => __('Buy ingredients from local market', 'cookonline-tafid'),
        'description' => __('Choose your city, pick a market, and shop ingredient cards with cart-first flow.', 'cookonline-tafid'),
        'href'        => home_url('/markets/'),
        'featured'    => true,
    ),
    array(
        'title'       => __('Get diets for specific health conditions', 'cookonline-tafid'),
        'description' => __('Browse clean diet support suggestions and add relevant items to your cart later.', 'cookonline-tafid'),
        'href'        => '#',
    ),
    array(
        'title'       => __('Plan family monthly meal', 'cookonline-tafid'),
        'description' => __('Preview a simple planning flow and save it to an account only when you are ready.', 'cookonline-tafid'),
        'href'        => '#',
    ),
);
?>
<main class="site-main" id="siteMain" data-cook-page="meals">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('GET MEAL', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Choose how you want to continue', 'cookonline-tafid'); ?></h1>
            </div>

            <nav class="cook-meal-options" aria-label="<?php esc_attr_e('Get Meal options', 'cookonline-tafid'); ?>">
                <?php foreach ($tiles as $tile) : ?>
                    <a class="cook-meal-tile<?php echo !empty($tile['featured']) ? ' cook-meal-tile-featured' : ''; ?>" href="<?php echo esc_url($tile['href']); ?>">
                        <span class="cook-meal-tile-content">
                            <span class="cook-meal-tile-title"><?php echo esc_html($tile['title']); ?></span>
                            <span class="cook-meal-tile-description"><?php echo esc_html($tile['description']); ?></span>
                        </span>
                        <span class="cook-meal-tile-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>
</main>
<?php
get_footer();
