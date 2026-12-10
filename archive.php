<?php get_header(); get_template_part( 'template-parts/layout-start' ); ?>
<header class="page-heading"><span class="eyebrow">BROWSE / ARCHIVE</span><h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1><?php the_archive_description( '<div class="archive-description">', '</div>' ); ?></header>
<?php get_template_part( 'template-parts/loop' ); get_template_part( 'template-parts/layout-end' ); get_footer(); ?>
