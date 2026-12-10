<?php get_header(); get_template_part( 'template-parts/layout-start' ); ?>
<header class="page-heading library-heading"><span class="eyebrow">DISCOVER / LIBRARY</span><h1><?php echo is_category() ? esc_html( single_cat_title( '', false ) ) : esc_html( get_the_title() ); ?></h1><p>Discover books, reviews and learning resources.</p></header>
<?php
$book_page = isset( $_GET['book_page'] ) && is_string( $_GET['book_page'] ) ? max( 1, absint( $_GET['book_page'] ) ) : 1;
$books = new WP_Query( [ 'post_type' => 'books', 'post_status' => 'publish', 'posts_per_page' => 8, 'paged' => $book_page ] );
if ( $books->have_posts() ) : ?><div class="story-grid"><?php while ( $books->have_posts() ) : $books->the_post(); get_template_part( 'template-parts/book-card' ); endwhile; ?></div><?php
wp_reset_postdata();
if ( $books->max_num_pages > 1 ) {
    $base = str_replace( '999999999', '%#%', esc_url_raw( add_query_arg( 'book_page', 999999999, remove_query_arg( 'book_page' ) ) ) );
    echo '<nav class="pagination" aria-label="Book pages">' . wp_kses_post( paginate_links( [ 'base' => $base, 'format' => '', 'current' => $book_page, 'total' => $books->max_num_pages ] ) ) . '</nav>';
}
?>
<?php else : ?><div class="empty-state"><h2>No books yet.</h2><p>Add a book from the WordPress dashboard to build your library.</p></div><?php endif; get_template_part( 'template-parts/layout-end' ); get_footer(); ?>
