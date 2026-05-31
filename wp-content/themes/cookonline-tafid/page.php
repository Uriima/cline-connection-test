<?php
get_header();

$slug = get_post_field('post_name', get_queried_object_id());
$placeholder = cookonline_tafid_placeholder_page_content($slug);
?>
<main class="site-main" id="siteMain">
    <section class="page-section">
        <div class="page-container">
            <?php if ($placeholder) : ?>
                <article class="card info-card">
                    <p class="eyebrow"><?php echo esc_html($placeholder['eyebrow']); ?></p>
                    <h1><?php echo esc_html($placeholder['title']); ?></h1>
                    <p class="lead"><?php echo esc_html($placeholder['body']); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url($placeholder['cta']['href']); ?>"><?php echo esc_html($placeholder['cta']['label']); ?></a>
                </article>
            <?php else : ?>
                <article class="card info-card">
                    <h1><?php the_title(); ?></h1>
                    <div class="wysiwyg"><?php the_content(); ?></div>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();

