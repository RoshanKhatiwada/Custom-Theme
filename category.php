<?php get_header(); get_template_part( 'template-parts/layout-start' ); ?>
<header class="page-heading"><a class="text-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Home</a><span class="eyebrow">BROWSE / TOPICS</span><h1><?php single_cat_title(); ?></h1><?php the_archive_description( '<div class="archive-description">', '</div>' ); ?></header>
<?php get_template_part( 'template-parts/loop' ); get_template_part( 'template-parts/layout-end' ); get_footer(); ?>
