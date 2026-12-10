<?php get_header();
get_template_part('template-parts/layout-start');
while (have_posts()) : the_post(); ?>
    <article <?php post_class('single-story'); ?>>
        <header class="page-heading"><a class="text-link" href="<?php echo esc_url('books' === get_post_type() ? get_post_type_archive_link('books') : home_url('/')); ?>">← Back to <?php echo 'books' === get_post_type() ? 'library' : 'home'; ?></a><span class="eyebrow"><?php echo 'books' === get_post_type() ? 'LIBRARY / BOOK' : 'THE EDIT / ARTICLE'; ?></span>
            <h1><?php the_title(); ?></h1><?php signal_meta(); ?><p class="reading-time"><?php echo esc_html(signal_read_time()); ?> min read <?php edit_post_link('Edit article', ' · '); ?></p>
        </header>
        <?php if (has_post_thumbnail()) : ?><div class="single-cover"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
        <?php if ('books' === get_post_type()) {
            signal_book_facts();
        } ?><div class="entry-content"><?php the_content();
                                                                                                        wp_link_pages(); ?></div><?php the_tags('<div class="tag-links">Tags: ', ' ', '</div>'); ?>
    </article>
<?php the_post_navigation();
    if (comments_open() || get_comments_number()) {
        comments_template();
    }
endwhile;
get_template_part('template-parts/layout-end');
get_footer(); ?>