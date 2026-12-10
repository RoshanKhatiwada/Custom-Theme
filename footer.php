<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?><span class="footer-dot">.</span></a>
      <p><?php bloginfo('description'); ?></p><small>Read. Learn. Build.</small>
    </div>
    <?php $any = false;
    foreach (['footer_widget_one', 'footer_widget_two', 'footer_widget_three', 'footer_widget_four'] as $id) {
      if (is_active_sidebar($id)) {
        $any = true; ?><div class="footer-column"><?php dynamic_sidebar($id); ?></div><?php }
                                                                                                                                                                                                                                                      } ?>
    <?php if (! $any) : ?><div class="footer-column">
        <h2>Explore</h2><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><a href="<?php echo esc_url(get_post_type_archive_link('books')); ?>">Book library</a>
      </div>
      <div class="footer-column">
        <h2>Topics</h2>
        <ul><?php wp_list_categories(['title_li' => '', 'number' => 5]); ?></ul>
      </div><?php endif; ?>
  </div>
  <div class="wrap footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></span><span><?php if (get_privacy_policy_url()) {
                                                                                                                                the_privacy_policy_link();
                                                                                                                              } ?> <a href="#" class="back-top">Back to top ↑</a></span></div>
</footer>
<?php wp_footer(); ?>
</body>

</html>