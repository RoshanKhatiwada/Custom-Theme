<?php get_header();
get_template_part('template-parts/layout-start');
while (have_posts()) : the_post(); ?>
    <article <?php post_class('single-story'); ?>>
        <header class="page-heading"><span class="eyebrow">THE JOURNAL</span>
            <h1><?php the_title(); ?></h1>
        </header><?php if (has_post_thumbnail()) : ?><div class="single-cover"><?php the_post_thumbnail('large'); ?></div><?php endif; ?><div class="entry-content"><?php the_content();
                                                                                                                                                                        wp_link_pages(); ?></div>
    </article>
<?php if (comments_open() || get_comments_number()) {
        comments_template();
    }
endwhile;
get_template_part('template-parts/layout-end');
get_footer(); ?>