<?php get_header(); ?>
<?php if (is_home() && ! is_paged()) : ?>
    <section class="wrap hero-wrap">
        <div class="hero">
            <div class="hero-content"><span class="eyebrow hero-kicker"><span></span> THE DIGITAL JOURNAL / 01</span>
                <h1><?php echo esc_html(get_theme_mod('signal_hero_title', 'Ideas for a smarter digital world.')); ?></h1>
                <p><?php echo esc_html(get_theme_mod('signal_hero_text', 'Explore practical tutorials, thoughtful articles and books for curious minds.')); ?></p>
                <div class="hero-actions"><a class="button button-light" href="#main-content">Explore articles <span>↘</span></a><a class="hero-link" href="<?php echo esc_url(get_post_type_archive_link('books')); ?>">Book library ↗</a></div>
            </div>
            <div class="hero-art" aria-hidden="true"><img src="<?php echo esc_url(get_theme_file_uri('/assets/hero.svg')); ?>" alt="" width="550" height="450"></div>
            <div class="hero-caption">01 / EXPLORE · LEARN · CREATE</div>
        </div>
    </section>
<?php endif; ?>
<?php get_template_part('template-parts/layout-start'); ?>
<div class="section-heading">
    <div><span class="eyebrow">THE EDIT / ARTICLES</span><?php if (is_home() && ! is_paged()) : ?><h2>Latest stories</h2><?php else : ?><h1>Latest stories</h1><?php endif; ?></div><span class="section-note">Ideas worth sharing</span>
</div>
<?php get_template_part('template-parts/loop');
get_template_part('template-parts/layout-end');
get_footer(); ?>