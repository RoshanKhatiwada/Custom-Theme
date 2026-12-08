<?php
get_header(); 
?>

  
<div class="main-content-category8"><!-- main-content-catgory8 -->
  <div class="main-column-category8"><!-- main-column-category8 -->
      <?php
      if ( have_posts() ) :
      ?>
     <h2> <?php  
          single_cat_title( 'Category Archive: ' );
          ?>
     </h2>
    <div class="breadcrumbs">
      <p id="breadcrumbs">
        <span>
          <a href="http://localhost/Example/" title="Example">Example</a>
        </span>
        <span>>></span>
        <span>
          <a href="localhost/Example/category">Category</a>
        </span>
        <span>>></span>
        <span>
          Login Page
        </span>
        <br>
        <h2>100+ Blogs on Login Page
        </h2>
        <p>Example Login Pagae tutorials allow you to extend the power of website. Our step by step tutorials are easy to understand and follows the best practices. Don't waste your time buying books that cover just the basics. These tutorials contain real-life examples, tips, and hacks that allows you to learn faster.</p> 
    </div>
     <?php  
        while ( have_posts() ) : the_post();
      ?>
      <article class="post-category8">
        <h2>
          <a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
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
  
  </div><!-- main-column-category8 -->
  
  <div class="sidebar-column-category8"><!-- sidebar-column-category8 -->
    <?php 
      get_sidebar();
    ?>
  </div><!-- sidebar-column-category8 -->
</div><!-- main-content-category8 -->
<?php pagignation(); ?>
<?php
get_footer();
?>
