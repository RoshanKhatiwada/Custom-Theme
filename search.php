<?php
	get_header(); 
?>

<div class="main-content"><!-- main-content -->
	<div class="main-column"><!-- main-column -->
    <?php
      if ( have_posts() ) :
    ?>
    <h2>Search results for query: "<?php the_search_query(); ?>"</h2>
    <?php
      while ( have_posts() ) : the_post();
    ?>
    <article class="post">
      <h2><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
      <p>Published on <?php the_time('j F, Y'); ?> | by <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ); ?>"><?php the_author(); ?></a> | <?php edit_post_link(); ?></p>
      <?php the_excerpt(); ?>
    </article>
      <?php endwhile; ?>
      <?php
        else :
          echo '<p>No matching search results!</p>';
      	endif;
      ?>
	</div><!-- main-column -->
	
  <div class="sidebar-column"><!-- sidebar-column -->
	 <?php 
      get_sidebar();
   ?>
	</div><!-- sidebar-column -->
</div><!-- main-content -->

<?php
get_footer();
?>
