<?php
get_header(); 
?>

<div class="main-content"><!-- main-content -->
  <div class="main-column"><!-- main-column -->
    <?php
      if ( have_posts() ) :
        while ( have_posts() ) : the_post();
    ?>
    <article class="post">
      <h2><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
      <p>Published on <?php the_time('j F, Y'); ?> |<?php get_the_category(); ?> | by <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ); ?>"><?php the_author(); ?></a> | <?php edit_post_link(); ?></p>
     <div class="content">
          <div class="thumbnail">
            <?php the_post_thumbnail(); ?>
          </div>
          <div class="excerpt">
            <?php the_excerpt(); ?>
          </div>
        </div>
    </article>
        
    <?php endwhile;
      else :
        echo '<p>There are no posts!</p>';
      endif;
      ?>
  </div><!-- main-column -->

  <div class="sidebar-column"><!-- sidebar-column -->
    <?php 
      get_sidebar();
    ?>a
  </div><!-- sidebar-column -->
</div><!-- main-content -->
  
<?php pagignation(); ?>
<?php 
get_footer();
?>