<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="skip-link sr-only" href="#main-content">Skip to content</a>
  <?php
  if ('Yes' === get_theme_mod('button_for_banner', 'No')) {
    get_template_part('includes/banner');
  }
  ?>
  <header class="site-header">
    <div class="wrap header-inner">
      <div class="brand">
        <?php if (has_custom_logo()) { ?>
          <?php the_custom_logo(); ?>
        <?php } else { ?>
          <a class="brand-link" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="brand-mark" aria-hidden="true">
              <i></i>
              <i></i>
              <i></i>
            </span>
            <span>
              <?php bloginfo('name'); ?>
              <small>THE DIGITAL JOURNAL</small>
            </span>
          </a>
        <?php } ?>
      </div>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
        <span aria-hidden="true">☰</span>
        Menu
      </button>
      <nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
        <?php
        wp_nav_menu(
          [
            'theme_location' => 'my-custom-menu',
            'container'      => false,
            'menu_class'     => 'nav-list',
            'fallback_cb'    => 'signal_menu_fallback',
          ]
        );
        ?>
      </nav>
      <div class="header-search">
        <?php get_search_form(); ?>
      </div>
    </div>
  </header>