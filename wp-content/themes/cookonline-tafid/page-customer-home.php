<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="customer-home">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('CUSTOMER HOME', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Your CookOnline dashboard', 'cookonline-tafid'); ?></h1>
            </div>
            <div class="dashboard-grid">
                <article class="card dashboard-card">
                    <h2><?php esc_html_e('Cart', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Continue with your ingredient basket anytime.', 'cookonline-tafid'); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('Open cart', 'cookonline-tafid'); ?></a>
                </article>
                <article class="card dashboard-card">
                    <h2><?php esc_html_e('Transaction history', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Order history will appear here in the next phase.', 'cookonline-tafid'); ?></p>
                </article>
                <article class="card dashboard-card">
                    <h2><?php esc_html_e('Reorder', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Saved reorder shortcuts will appear here later.', 'cookonline-tafid'); ?></p>
                </article>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

