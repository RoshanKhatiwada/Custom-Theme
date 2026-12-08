<?php
include( get_stylesheet_directory() . '/includes/customizer.php' );

function new_theme_assets() {
    wp_enqueue_style( 'style', get_stylesheet_uri() );
}

add_action( 'wp_enqueue_scripts', 'new_theme_assets' );

//Widgtes
function register_widget_areas() {

	// First footer widget area
	register_sidebar( array(
    	'name'          => 'Footer Widget',
    	'id'            => 'footer_widget_one',
    	'description'   => 'This is the widget area discription',
    	'before_widget' => '<section class="footer-area footer-widget-one">',
    	'after_widget'  => '</section>',
    	'before_title'  => '<h3>',
    	'after_title'   => '</h3>',
    )
  ); 

	// Second footer widget area
	register_sidebar( array(
    	'name'          => 'Footer Widget 2',
    	'id'            => 'footer_widget_two',
    	'description'   => 'This is the widget area discription',
    	'before_widget' => '<section class="footer-area footer-widget-two">',
    	'after_widget'  => '</section>',
    	'before_title'  => '<h3>',
    	'after_title'   => '</h3>',
    )
  ); 

	// Third footer widget area
	register_sidebar( array(
    	'name'          => 'Footer Widget 3',
    	'id'            => 'footer_widget_three',
    	'description'   => 'This is the widget area discription',
    	'before_widget' => '<section class="footer-area footer-widget-three">',
    	'after_widget'  => '</section>',
    	'before_title'  => '<h4>',
    	'after_title'   => '</h4>',
    )
  ); 

	// Fourth footer widget area
	register_sidebar( array(
    	'name'          => 'Footer Widget 4',
    	'id'            => 'footer_widget_four',
    	'description'   => 'This is the widget area discription',
    	'before_widget' => '<section class="footer-area footer-widget-four">',
    	'after_widget'  => '</section>',
    	'before_title'  => '<h3>',
    	'after_title'   => '</h3>',
    )
  ); 
}
add_action( 'widgets_init', 'register_widget_areas' );

//Menus
function custom_menu() {
  register_nav_menu('my-custom-menu',( 'Custom Menu' ));
}
add_action( 'init', 'custom_menu' );

//Sidebars
function sidebar_widget(){
    //Primary Sidebar
    register_sidebar( array(
        'name'          => 'Primary Sidebar', 'theme_name',
        'id'            => 'sidebar-1',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    )
  );
    // Secondary Sidebar
    register_sidebar( array(
        'name'          => 'Secondary Sidebar', 'theme_name',
        'id'            => 'sidebar-2',
        'before_widget' => '<ul><li id="%1$s" class="widget %2$s">',
        'after_widget'  => '</li></ul>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    )
  );
}
add_action('widgets_init','sidebar_widget');

//Custom Logo 
function custom_logo() {
    $defaults = array(
        'height'               => 100,
        'width'                => 400,
        'flex-height'          => true,
        'flex-width'           => true,
    );
 
    add_theme_support( 'custom-logo', $defaults );
}
 
add_action( 'after_setup_theme', 'custom_logo' );

//Excerpt
// Changing length of excerpt
function new_excerpt_length($length) {
return 30;
}
add_filter('excerpt_length', 'new_excerpt_length');
// Changing excerpt more
function new_excerpt_more($more) {
return ' [Read More....]';
}
add_filter('excerpt_more', 'new_excerpt_more');
//Thumbnail
add_theme_support( 'post-thumbnails' );
set_post_thumbnail_size( 100, 100);

//Pagignation
function pagignation() {
  
    if( is_singular() )
        return;
  
    global $wp_query;
  
    /** Stop execution if there's only 1 page */
    if( $wp_query->max_num_pages <= 1 )
        return;
  
    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
    $max   = intval( $wp_query->max_num_pages );
  
    /** Add current page to the array */
    if ( $paged >= 1 )
        $links[] = $paged;
  
    /** Add the pages around the current page to the array */
    if ( $paged >= 3 ) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
  
    if ( ( $paged + 2 ) <= $max ) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
  
    echo '<div class="navigation"><ul>' . "\n";
  
    /** Previous Post Link */
    if ( get_previous_posts_link() )
        printf( '<li>%s</li>' . "\n", get_previous_posts_link() );
  
    /** Link to first page, plus ellipses if necessary */
    if ( ! in_array( 1, $links ) ) {
        $class = 1 == $paged ? ' class="active"' : '';
  
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );
  
        if ( ! in_array( 2, $links ) )
            echo '<li>…</li>';
    }
  
    /** Link to current page, plus 2 pages in either direction if necessary */
    sort( $links );
    foreach ( (array) $links as $link ) {
        $class = $paged == $link ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
    }
  
    /** Link to last page, plus ellipses if necessary */
    if ( ! in_array( $max, $links ) ) {
        if ( ! in_array( $max - 1, $links ) )
            echo '<li>…</li>' . "\n";
  
        $class = $paged == $max ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
    }
  
    /** Next Post Link */
    if ( get_next_posts_link() )
        printf( '<li>%s</li>' . "\n", get_next_posts_link() );
  
    echo '</ul></div>' . "\n";
  
}
//Creating custom widget
// Creating the widget
class custom_widget extends WP_Widget {
 
function __construct() {
parent::__construct(
 
// Base ID of your widget
'custom_widget', 
 
// Widget name will appear in UI
__('Custom Widget', 'custom_widget_domain'), 
 
// Widget description
array( 'description' => __( 'Sample custom widget.', 'custom_widget_domain' ), )
);
}
 
// Creating widget front-end
 
public function widget( $args, $instance ) {
$title = apply_filters( 'widget_title', $instance['title'] );
 
// before and after widget arguments are defined by themes
echo $args['before_widget'];
if ( ! empty( $title ) )
echo $args['before_title'] . $title . $args['after_title'];
 
// This is where you run the code and display the output
echo $args['after_widget'];
}
 
// Widget Backend
public function form( $instance ) {
if ( isset( $instance[ 'title' ] ) ) {
$title = $instance[ 'title' ];
}
else {
$title = __( 'New title', 'custom_widget_domain' );
}
// Widget admin form
?>
<p>
<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
</p>
<?php
} 
// Updating widget replacing old instances with new
public function update( $new_instance, $old_instance ) {
$instance = array();
$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
return $instance;
}
 
// Class custom_widget ends here
} 
 
// Register and load the widget
function load_custom_widget() {
    register_widget( 'custom_widget' );
}
add_action( 'widgets_init', 'load_custom_widget' );
//Creating custom post type
//Creating a function to create our CPT
function custom_post_type() {
  
// Set UI labels for Custom Post Type
    $labels = array(
        'name'                => _x( 'Books', 'Post Type General Name', 'NewTheme' ),
        'singular_name'       => _x( 'Book', 'Post Type Singular Name', 'NewTheme' ),
        'menu_name'           => __( 'Books', 'NewTheme' ),
        'parent_item_colon'   => __( 'Parent Book', 'NewTheme' ),
        'all_items'           => __( 'All Books', 'NewTheme' ),
        'view_item'           => __( 'View Book', 'NewTheme' ),
        'add_new_item'        => __( 'Add New Book', 'NewTheme' ),
        'add_new'             => __( 'Add New', 'NewTheme' ),
        'edit_item'           => __( 'Edit Book', 'NewTheme' ),
        'update_item'         => __( 'Update Book', 'NewTheme' ),
        'search_items'        => __( 'Search Book', 'NewTheme' ),
        'not_found'           => __( 'Not Found', 'NewTheme' ),
        'not_found_in_trash'  => __( 'Not found in Trash', 'NewTheme' ),
    );
      
// Setting other options for Custom Post Type
      
    $args = array(
        'label'               => __( 'books', 'NewTheme' ),
        'description'         => __( 'Book news and reviews', 'NewTheme' ),
        'labels'              => $labels,
        // Features this CPT supports in Post Editor
        'supports'            => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields', ), 
        'taxonomies'          => array( 'genres' ),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_admin_bar'   => true,
        'menu_position'       => 5,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest' => true,
  
    );      
    // Registering Custom Post Type
    register_post_type( 'books', $args );
}
  add_action( 'init', 'custom_post_type', 0 );


function add_details(){
    add_meta_box(
        "post_metadata_books_post",
        "Book Details",
        "post_meta_box_books_post",
        "books",
        "side",
        "low"
    );
}
add_action("admin_init", "add_details");

function save_post_metabox(){
    global $post;
    if(defined('DOING_AUTOSAVE')&& DOING_AUTOSAVE){
        return;
    }
    update_post_meta($post->ID, "book_price", sanitize_text_field($_POST["book_price"]));
    update_post_meta($post->ID, "book_rating", sanitize_text_field($_POST["book_rating"]));
    update_post_meta($post->ID, "book_edition", sanitize_text_field($_POST["book_edition"]));
}
add_action('save_post', 'save_post_metabox');

function post_meta_box_books_post(){
    global $post;
    $custom = get_post_custom($post->ID);
    $fieldData = $custom["book_price"][0];
    $fieldData2 = $custom["book_rating"][0];
    $fieldData3 = $custom["book_edition"][0];
    echo "Price: <input type\"number\" name=\"book_price\" value=\"".$fieldData."\" placeholder=\"Enter price of book\"\n>";
    echo "Rating: <input type\"number\" name=\"book_rating\" value=\"".$fieldData2."\" placeholder=\"Enter rating of book\"\n>";
    echo "Edition: <input type\"number\" name=\"book_edition\" value=\"".$fieldData3."\" placeholder=\"Enter edition of book\">";

}