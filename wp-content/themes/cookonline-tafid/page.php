<?php
get_header();
the_post();
?>
<main class="site-main" id="siteMain" data-cook-page="<?php echo esc_attr(get_post_field('post_name', get_post())); ?>">
    <section class="page-section">
        <div class="page-container">
            <article class="card content-card">
                <p class="eyebrow"><?php esc_html_e('CookOnline by Tafid', 'cookonline-tafid'); ?></p>
                <h1><?php the_title(); ?></h1>
                <div class="content-prose">
                    <?php
                    if (trim((string) get_the_content()) !== '') {
                        the_content();
                    } else {
                        echo wp_kses_post(cookonline_tafid_default_page_content(get_post_field('post_name', get_post())));
                    }
                    ?>
                </div>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();

