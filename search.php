<?php get_header();
get_template_part('template-parts/layout-start'); ?>
<header class="page-heading"><span class="eyebrow">DISCOVER / SEARCH</span>
    <h1>Search results</h1>
    <p>Results for “<?php echo esc_html(get_search_query(false)); ?>”</p><?php get_search_form(); ?>
</header>
<?php get_template_part('template-parts/loop');
get_template_part('template-parts/layout-end');
get_footer(); ?>