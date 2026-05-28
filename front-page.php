<?php
get_header();

$media_type  = cookonline_tafid_landing_media_type();
$image_url   = cookonline_tafid_landing_media_image_url();
$video_url   = cookonline_tafid_landing_media_video_url();
$meals_url   = cookonline_tafid_page_url('meals');
$partner_url = cookonline_tafid_page_url('partners');
?>
<main class="site-main" id="siteMain" data-cook-page="home">
    <section class="page-section page-section--hero">
        <div class="page-container">
            <article class="hero-card">
                <div class="hero-copy">
                    <h1>Cook, shop, and plan meals with ease.</h1>
                    <div class="hero-actions">
                        <a class="button button-primary" href="<?php echo esc_url($meals_url); ?>"><?php esc_html_e('Get Meal', 'cookonline-tafid'); ?></a>
                        <a class="button button-secondary" href="<?php echo esc_url($partner_url); ?>"><?php esc_html_e('Partner with Tafid', 'cookonline-tafid'); ?></a>
                    </div>
                </div>

                <div class="landing-media-frame">
                    <?php if ('video' === $media_type && $video_url) : ?>
                        <video class="landing-media-frame__media" controls playsinline preload="metadata">
                            <source src="<?php echo esc_url($video_url); ?>">
                        </video>
                    <?php elseif ('image' === $media_type && $image_url) : ?>
                        <img class="landing-media-frame__media" src="<?php echo esc_url($image_url); ?>" alt="<?php esc_attr_e('CookOnline landing media', 'cookonline-tafid'); ?>" loading="lazy">
                    <?php else : ?>
                        <div class="landing-media-frame__blank" aria-hidden="true"></div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();

