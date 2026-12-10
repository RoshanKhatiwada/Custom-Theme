# Signal Press – Custom WordPress Theme

Signal Press is a responsive editorial theme for technology articles, tutorials and book reviews. It modernises the original New Theme practice project while retaining its WordPress functionality.

[Visit Signal Press](https://roshan-khatiwada.site.je/Signal%20Press/)

![Homepage preview](screenshot.png)

## Features

- Responsive editorial homepage, post cards, search, archives and article pages
- Configurable countdown banner, coupon copy and expired-offer state
- Books custom post type, genres and price/rating/edition metadata
- Team page with optional Advanced Custom Fields repeater support
- WordPress Customizer, logo, primary menu and six widget areas
- Reusable PHP templates, pagination, and nonce-protected book metadata editing

## Installation

1. Install WordPress (6.2+ and PHP 7.4+; a currently supported PHP version is recommended).
2. Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme** and activate it.
3. Under **Settings → Reading**, select **Your latest posts** for the editorial homepage. Set your title under **Settings → General**.
4. Optional: **Appearance → Signal Press setup → Add sample content** creates six sample articles, three fictional books and a sample team page. Existing matching slugs are skipped. Sample prices, ratings and content are for demonstration only.
5. Use **Appearance → Customize** to set the homepage introduction, colours, sidebar and countdown banner. The banner is off by default; set a valid end date and enable it. Its deadline is the end of that date in the WordPress site time zone.
6. Use **Books → Add New** to manage books and metadata, **Appearance → Menus** for navigation, and **Appearance → Widgets** for sidebar/footer content. Save permalinks if the book archive returns 404.

## Existing site compatibility

The original `books` post type, `genres` taxonomy, `book_price`, `book_rating`, `book_edition`, menu location, widget area IDs, and Customizer setting keys are retained. `includes/banner.php` and `includes/customizer.php` remain in the includes directory.

Back up the original theme and database first. If installing under a new theme directory, WordPress theme-specific settings may need to be configured again. Existing posts and books are not migrated or deleted. To restore special behaviour for old page IDs 155 (team) and 158 (books), and category IDs 5 (books) and 8 (tutorials), enable **Customize → Editorial layout → Use legacy page and category IDs** on the original site only. New installations can assign **Book Library** or **Team Directory** from the page editor instead. Avoid creating a page with the `books` slug if you are using the book archive at `/books/`.

For the optional team repeater, use ACF Pro (or an existing compatible ACF repeater setup) with `team`, and subfields `name`, `position`, `image`, `social_links`. The standard page content works without ACF. Book ratings edited via the new meta box use a 0–5 scale; existing values are displayed without migration.

## Stack

WordPress, PHP, MySQL, HTML5, CSS3, JavaScript.

## Testing and deployment

PHP and JS syntax checked. Browser screenshots use illustrative sample data rendered through a lightweight template test harness, not a running WordPress installation. Test activation, Customizer settings, book saving, and plugin integrations on a real WordPress site before publishing. Use the theme with WordPress on InfinityFree or LocalWP, not a plain PHP server. Keep `wp-config.php`, credentials and database exports out of GitHub.

**Author:** Roshan Khatiwada — [GitHub](https://github.com/RoshanKhatiwada)
