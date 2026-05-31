<?php
get_header();

$partners = array(
    array('title' => 'Food Vendor', 'copy' => 'A person or business that cooks and sells food.'),
    array('title' => 'Delivery Vendor', 'copy' => 'Bike or car delivery partner for CookOnline orders.'),
    array('title' => 'Market Agent', 'copy' => 'Buys ingredients from market and hands over to delivery vendor.'),
);
?>
<main class="site-main" id="siteMain" data-cook-page="partners">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('PARTNERS', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Grow with CookOnline by Tafid', 'cookonline-tafid'); ?></h1>
            </div>
            <div class="card-grid card-grid--three">
                <?php foreach ($partners as $partner) : ?>
                    <article class="card partner-card">
                        <h2><?php echo esc_html($partner['title']); ?></h2>
                        <p><?php echo esc_html($partner['copy']); ?></p>
                        <a class="button button-primary" href="#"><?php esc_html_e('Start partner signup', 'cookonline-tafid'); ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
