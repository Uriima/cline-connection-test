<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="meals">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Get Meal', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Choose how you want to continue.', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Browse first, build your basket, and create an account only when you are ready to check out.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="feature-grid feature-grid--two">
                <article class="card option-card">
                    <div class="option-card__badge">01</div>
                    <h2><?php esc_html_e('Cook your meal', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Select a dish and get the required ingredients.', 'cookonline-tafid'); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_flow_url('cook')); ?>"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></a>
                </article>
                <article class="card option-card">
                    <div class="option-card__badge">02</div>
                    <h2><?php esc_html_e('Buy ingredients from local market', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Shop ingredients from nearby markets.', 'cookonline-tafid'); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_flow_url('market')); ?>"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></a>
                </article>
                <article class="card option-card">
                    <div class="option-card__badge">03</div>
                    <h2><?php esc_html_e('Get diets for specific health conditions', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Browse diet-focused meal options when available.', 'cookonline-tafid'); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_flow_url('diet')); ?>"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></a>
                </article>
                <article class="card option-card">
                    <div class="option-card__badge">04</div>
                    <h2><?php esc_html_e('Plan family monthly meals', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Organize repeat meals and monthly family planning.', 'cookonline-tafid'); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_flow_url('monthly')); ?>"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></a>
                </article>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

