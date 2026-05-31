<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="home">
    <section class="hero hero--home">
        <div class="page-container page-container--narrow">
            <div class="hero__content hero__content--center">
                <h1><?php esc_html_e('Cook, shop, and plan meals with ease.', 'cookonline-tafid'); ?></h1>
                <div class="hero__actions hero__actions--center">
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('meals')); ?>"><?php esc_html_e('Get Meal', 'cookonline-tafid'); ?></a>
                    <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('partners')); ?>"><?php esc_html_e('Partner with Tafid', 'cookonline-tafid'); ?></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

