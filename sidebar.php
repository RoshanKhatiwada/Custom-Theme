<aside class="sidebar" aria-label="Explore the journal">
    <?php if (! dynamic_sidebar('sidebar-1')) : ?>
        <section class="widget sidebar-intro"><span class="eyebrow">THE JOURNAL</span>
            <h2>Stay curious.</h2>
            <p>Practical ideas, clear explanations and useful reads for your next project.</p><a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('books')); ?>">Browse the library →</a>
        </section>
        <section class="widget">
            <h2 class="widget-title">Explore topics</h2>
            <ul class="topic-list"><?php wp_list_categories(['title_li' => '', 'show_count' => true, 'number' => 8]); ?></ul>
        </section>
        <section class="widget">
            <h2 class="widget-title">Recent posts</h2>
            <ul class="recent-list"><?php wp_get_archives(['type' => 'postbypost', 'limit' => 4]); ?></ul>
        </section>
        <section class="widget">
            <h2 class="widget-title">Archives</h2>
            <ul><?php wp_get_archives(['type' => 'monthly', 'limit' => 6]); ?></ul>
        </section>
    <?php endif; ?>
    <?php dynamic_sidebar('sidebar-2'); ?>
</aside>