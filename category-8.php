<?php // Preserve the original category-specific tutorial layout without hard-coded URLs.
if (! get_theme_mod('signal_legacy_ids', false)) {
    get_template_part('category');
    return;
}
get_header();
get_template_part('template-parts/layout-start'); ?>
<header class="page-heading tutorial-heading"><a class="text-link" href="<?php echo esc_url(home_url('/')); ?>">← Home</a><span class="eyebrow">LEARN / TUTORIALS</span>
    <h1><?php single_cat_title(); ?></h1><?php if (category_description()) {
                                                the_archive_description('<div class="archive-description">', '</div>');
                                            } else { ?><p>Step-by-step tutorials, practical examples and ideas to build your skills.</p><?php } ?>
</header>
<?php get_template_part('template-parts/loop');
get_template_part('template-parts/layout-end');
get_footer(); ?>