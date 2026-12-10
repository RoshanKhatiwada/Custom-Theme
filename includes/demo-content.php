<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Optional, administrator-triggered starter content. Never runs on activation.
add_action( 'admin_menu', function () {
    add_theme_page( 'Signal Press setup', 'Signal Press setup', 'manage_options', 'signal-press-setup', 'signal_setup_page' );
} );
function signal_setup_page() { ?>
<div class="wrap"><h1>Signal Press setup</h1><p>Optional starter content for a new portfolio website. This creates example articles, books and a team page only if their slugs are unused. It does not delete or replace existing content, change your homepage or enable the offer banner.</p>
<?php if ( isset( $_GET['signal_imported'] ) ) : ?><div class="notice notice-info"><p><?php echo esc_html( absint( $_GET['signal_imported'] ) ); ?> items created. Existing items were skipped. Check Posts, Books and Pages.</p></div><?php endif; ?>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="signal_add_samples"><?php wp_nonce_field( 'signal_add_samples' ); submit_button( 'Add sample content' ); ?></form>
<p>Set your site title under Settings → General. Use Appearance → Customize for the banner, colours and homepage introduction. For the editorial homepage, set Settings → Reading to Your latest posts.</p></div><?php }
add_action( 'admin_post_signal_add_samples', function () {
    if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Permission denied.' ); }
    check_admin_referer( 'signal_add_samples' );
    $created = 0;
    $articles = [
        [ 'signal-building-better-interfaces', 'Building better interfaces, one detail at a time', 'Design', 'A practical look at spacing, contrast and hierarchy — the small decisions that make digital products easier to use.', 'Start with the content. Make the primary action clear, give related elements enough breathing room and use consistent spacing. Test the experience on a small screen and with a keyboard before shipping.' ],
        [ 'signal-wordpress-under-the-hood', 'WordPress under the hood: the template hierarchy', 'Development', 'Understand how WordPress chooses a template and how reusable components make a theme easier to maintain.', 'WordPress uses a template hierarchy to select the most specific file for a request. Build shared parts for cards, headers and footers. Use the Loop for posts and reset post data after custom queries.' ],
        [ 'signal-small-projects', 'Small projects, real progress', 'Learning', 'Build a habit of learning through focused personal projects, documenting your decisions and improving one feature at a time.', 'Choose a small problem, define a useful first version and track your changes in Git. Write down what you learned and what you would improve next. A working demo is a useful way to share progress.' ],
        [ 'signal-accessible-web', 'A more accessible web starts with the basics', 'Design', 'Simple changes that help more people navigate and understand your website.', 'Use semantic headings, visible focus indicators and descriptive labels. Check colour contrast and make sure controls work without a mouse. Respect reduced-motion preferences.' ],
        [ 'signal-php-workflows', 'A practical approach to PHP development', 'Development', 'Separate presentation, validation and data access for simpler, more reliable web applications.', 'Validate incoming data, escape output for its context and use prepared statements for database queries. Keep configuration outside version control and test failure paths as well as successful requests.' ],
        [ 'signal-reading-notes', 'How to turn reading into a learning habit', 'Learning', 'Make notes, revisit key concepts and put new ideas into practice.', 'After each reading session, write a short summary in your own words. Try an example and revisit your notes a few days later. Focus on applying ideas rather than collecting resources.' ],
    ];
    foreach ( $articles as $a ) {
        if ( get_page_by_path( $a[0], OBJECT, 'post' ) ) { continue; }
        $term = term_exists( $a[2], 'category' );
        if ( ! $term ) { $term = wp_insert_term( $a[2], 'category' ); }
        $cat = ! is_wp_error( $term ) ? (int) ( is_array( $term ) ? $term['term_id'] : $term ) : 0;
        $id = wp_insert_post( [ 'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $a[0], 'post_title' => $a[1], 'post_excerpt' => $a[3], 'post_content' => '<p><em>Sample article for the Signal Press theme.</em></p><p>' . esc_html( $a[4] ) . '</p>', 'post_category' => $cat ? [ $cat ] : [] ], true );
        if ( ! is_wp_error( $id ) && $id ) { ++$created; }
    }
    $books = [ [ 'signal-book-interface', 'The Interface Notebook', 'A fictional sample guide to interface design.', 'AUD 24.00', '4.5', '1st' ], [ 'signal-book-code', 'Code, Carefully', 'A fictional sample book about maintainable web development.', 'AUD 29.00', '4.7', '2nd' ], [ 'signal-book-learning', 'The Curious Developer', 'A fictional sample guide to lifelong learning.', 'AUD 19.00', '4.3', '1st' ] ];
    foreach ( $books as $b ) {
        if ( get_page_by_path( $b[0], OBJECT, 'books' ) ) { continue; }
        $id = wp_insert_post( [ 'post_type' => 'books', 'post_status' => 'publish', 'post_name' => $b[0], 'post_title' => $b[1], 'post_excerpt' => $b[2], 'post_content' => $b[2] . ' All details are demonstration data, not a real product listing.', 'meta_input' => [ 'book_price' => $b[3], 'book_rating' => $b[4], 'book_edition' => $b[5] ] ], true );
        if ( ! is_wp_error( $id ) && $id ) { ++$created; }
    }
    if ( ! get_page_by_path( 'team' ) ) {
        $id = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'team', 'post_title' => 'Meet the team', 'post_content' => '<p>A sample team introduction. Replace this with your own team details in the page editor, or use the optional ACF repeater fields.</p>', 'page_template' => 'template-team.php' ], true );
        if ( ! is_wp_error( $id ) && $id ) { ++$created; }
    }
    wp_safe_redirect( add_query_arg( [ 'page' => 'signal-press-setup', 'signal_imported' => $created ], admin_url( 'themes.php' ) ) ); exit;
} );
