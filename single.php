<?php
get_header(); 
?>

<div class="main-content"><!-- main-content -->
    <div class="main-column"><!-- main-column -->
	   <?php
        while ( have_posts() ) : the_post();
       ?>
       <article class="post">
            <h2><?php the_title() ?></h2>
            <p>Published on <?php the_time('j F, Y'); ?> |<?php single_cat_title(' Category: '); ?> | by <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ); ?>"><?php the_author(); ?></a> | <?php edit_post_link(); ?></p>
          <div class="content">
          <div class="thumbnail">
            <?php the_post_thumbnail(); ?>
          </div>
          <div class="excerpt">
            <?php the_content(); ?>
          </div>
        </div>
        </article>
    	<?php endwhile;?>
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