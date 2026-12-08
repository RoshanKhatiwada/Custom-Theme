<?php
get_header(); 
?>
  
<div class="main-content"><!-- main-content -->
  <div class="main-column"><!-- main-column -->
      <?php
      if ( have_posts() ) :
      ?>
     <h2> <?php  
        if (is_category()){
          single_cat_title( 'Category Archive: ' );
        }
        elseif ( is_tag() ) {
          single_tag_title( 'Tag Archive: ' );
        }       
        elseif ( is_author() ) {
          the_post();
          echo 'Author Archives: ' . get_the_author();
          rewind_posts();
        }       
        elseif ( is_day() ) {
          echo 'Daily Archives: ' . get_the_date();
        }       
        elseif ( is_month() ) {
          echo 'Monthly Archives: ' . get_the_date( 'F Y' );
        }       
        elseif ( is_year() ) {
          echo 'Yearly Archives: ' . get_the_date( 'Y' );
        }
        ?>
      </h2>
      
      <?php  
        while ( have_posts() ) : the_post();
      ?>
      <article class="post">
        <h2><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
        <p>Published on <?php the_time('j F, Y'); ?> |<?php single_cat_title(' Category: '); ?> | by <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta('user_nicename' ) ); ?>"><?php the_author(); ?></a> | <?php edit_post_link(); ?></p>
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
    ?>
  </div><!-- sidebar-column -->
</div><!-- main-content -->
<?php pagignation(); ?>
<?php
get_footer();
?>
