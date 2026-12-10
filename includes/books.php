<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'init', 'signal_register_books' );
function signal_register_books() {
    register_post_type( 'books', [ 'labels' => [ 'name' => 'Books', 'singular_name' => 'Book', 'add_new_item' => 'Add new book', 'edit_item' => 'Edit book' ], 'public' => true, 'show_in_rest' => true, 'has_archive' => true, 'rewrite' => [ 'slug' => 'books' ], 'menu_icon' => 'dashicons-book-alt', 'supports' => [ 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields' ], 'taxonomies' => [ 'genres' ] ] );
    register_taxonomy( 'genres', 'books', [ 'label' => 'Genres', 'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'rewrite' => [ 'slug' => 'book-genre' ] ] );
}
add_action( 'after_switch_theme', function () { signal_register_books(); flush_rewrite_rules(); } );
add_action( 'add_meta_boxes_books', function () {
    add_meta_box( 'post_metadata_books_post', 'Book Details', 'signal_book_box', 'books', 'side' );
} );
function signal_book_box( $post ) {
    wp_nonce_field( 'signal_book_save', 'signal_book_nonce' );
    foreach ( [ 'book_price' => [ 'Price (amount and currency)', 'e.g. AUD 25.00' ], 'book_rating' => [ 'Rating (0–5)', 'e.g. 4.5' ], 'book_edition' => [ 'Edition', 'e.g. 2nd' ] ] as $key => $v ) { ?>
      <p><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $v[0] ); ?></label><input class="widefat" type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>" placeholder="<?php echo esc_attr( $v[1] ); ?>"></p><?php
    }
}
add_action( 'save_post_books', function ( $id ) {
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) || ! isset( $_POST['signal_book_nonce'] ) || ! is_string( $_POST['signal_book_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['signal_book_nonce'] ) ), 'signal_book_save' ) ) { return; }
    foreach ( [ 'book_price', 'book_rating', 'book_edition' ] as $key ) {
        if ( ! isset( $_POST[$key] ) || ! is_string( $_POST[$key] ) ) { continue; }
        $value = sanitize_text_field( wp_unslash( $_POST[$key] ) );
        if ( 'book_rating' === $key && '' !== $value && ( ! is_numeric( $value ) || (float) $value < 0 || (float) $value > 5 ) ) { continue; }
        if ( '' === $value ) { delete_post_meta( $id, $key ); } else { update_post_meta( $id, $key, $value ); }
    }
} );
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'books' ) || $query->is_tax( 'genres' ) ) ) { $query->set( 'posts_per_page', 8 ); }
} );
function signal_book_facts() {
    $price = get_post_meta( get_the_ID(), 'book_price', true ); $rating = get_post_meta( get_the_ID(), 'book_rating', true ); $edition = get_post_meta( get_the_ID(), 'book_edition', true );
    if ( '' === $price && '' === $rating && '' === $edition ) { return; }
    echo '<dl class="book-facts">';
    if ( '' !== $price ) { echo '<div><dt>Price</dt><dd>' . esc_html( $price ) . '</dd></div>'; }
    if ( '' !== $rating ) { echo '<div><dt>Rating</dt><dd>' . esc_html( $rating ) . ( is_numeric( $rating ) && (float) $rating <= 5 && (float) $rating >= 0 ? ' / 5' : '' ) . '</dd></div>'; }
    if ( '' !== $edition ) { echo '<div><dt>Edition</dt><dd>' . esc_html( $edition ) . '</dd></div>'; }
    echo '</dl>';
}
