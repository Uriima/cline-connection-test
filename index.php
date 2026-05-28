<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="generic">
    <section class="page-section">
        <div class="page-container">
            <article class="card content-card">
                <h1><?php bloginfo('name'); ?></h1>
                <p><?php esc_html_e('Select a CookOnline page from the navigation to begin.', 'cookonline-tafid'); ?></p>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();

