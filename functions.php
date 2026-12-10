<?php
if (! defined('ABSPATH')) {
    exit;
}
require_once __DIR__ . '/includes/customizer.php';
require_once __DIR__ . '/includes/books.php';
require_once __DIR__ . '/includes/demo-content.php';

add_action('after_setup_theme', function () {
    load_theme_textdomain('signal-press', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('automatic-feed-links');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 80, 'width' => 300, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    register_nav_menu('my-custom-menu', 'Primary navigation');
});
add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('signal-press', get_stylesheet_uri(), [], $version);
    wp_enqueue_script('signal-press', get_theme_file_uri('/assets/site.js'), [], $version, true);
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
    $text = sanitize_hex_color(get_option('content_text_color', '#17243a')) ?: '#17243a';
    $link = sanitize_hex_color(get_option('content_link_color', '#1647d8')) ?: '#1647d8';
    wp_add_inline_style('signal-press', ':root{--ink:' . $text . ';--accent:' . $link . ';}');
});
add_action('widgets_init', function () {
    $areas = ['sidebar-1' => 'Primary Sidebar', 'sidebar-2' => 'Secondary Sidebar', 'footer_widget_one' => 'Footer Widget 1', 'footer_widget_two' => 'Footer Widget 2', 'footer_widget_three' => 'Footer Widget 3', 'footer_widget_four' => 'Footer Widget 4'];
    foreach ($areas as $id => $label) {
        register_sidebar(['name' => $label, 'id' => $id, 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="widget-title">', 'after_title' => '</h2>']);
    }
    register_widget('Signal_Note_Widget');
});
class Signal_Note_Widget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct('custom_widget', 'Signal / Editorial note', ['description' => 'Display a short note in a widget area.']);
    }
    public function widget($args, $instance)
    {
        echo $args['before_widget'];
        $title = apply_filters('widget_title', $instance['title'] ?? '');
        if ($title) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }
        echo wpautop(esc_html($instance['text'] ?? ''));
        echo $args['after_widget'];
    }
    public function form($instance)
    {
        foreach (['title' => 'Title', 'text' => 'Note'] as $key => $label) { ?>
            <p><label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($label); ?></label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" value="<?php echo esc_attr($instance[$key] ?? ''); ?>">
            </p><?php }
        }
        public function update($new, $old)
        {
            return ['title' => sanitize_text_field($new['title'] ?? ''), 'text' => sanitize_textarea_field($new['text'] ?? '')];
        }
    }
    add_filter('excerpt_length', function ($length) {
        return 30;
    });
    add_filter('excerpt_more', function ($more) {
        return '…';
    });
    function signal_menu_fallback()
    {
        echo '<ul class="nav-list"><li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
        $blog = get_option('page_for_posts');
        if ($blog && 'page' === get_option('show_on_front')) {
            echo '<li><a href="' . esc_url(get_permalink($blog)) . '">Articles</a></li>';
        }
        echo '<li><a href="' . esc_url(get_post_type_archive_link('books')) . '">Books</a></li>';
        foreach (['team' => 'Team', 'about' => 'About'] as $slug => $label) {
            $page = get_page_by_path($slug);
            if ($page && 'publish' === $page->post_status) {
                echo '<li><a href="' . esc_url(get_permalink($page)) . '">' . esc_html($label) . '</a></li>';
            }
        }
        echo '</ul>';
    }
    function signal_image($kind = 'article')
    {
        $number = get_the_ID() % 3 + 1;
        if (has_post_thumbnail()) {
            the_post_thumbnail('large', ['class' => 'cover-image']);
        } else {
            echo '<img class="cover-image" src="' . esc_url(get_theme_file_uri('/assets/' . ('book' === $kind ? 'book-' : 'article-') . $number . '.svg')) . '" alt="" loading="lazy" width="800" height="500">';
        }
    }
    function signal_meta()
    { ?>
    <div class="post-meta"><time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date('M j, Y')); ?></time><span aria-hidden="true">·</span><span><?php the_author_posts_link(); ?></span></div>
<?php }
    function signal_read_time()
    {
        return max(1, (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 220));
    }
    function signal_pagination()
    {
        the_posts_pagination(['mid_size' => 1, 'prev_text' => '← Previous', 'next_text' => 'Next →']);
    }
    function pagignation()
    {
        signal_pagination();
    } // Legacy helper retained for compatibility.
