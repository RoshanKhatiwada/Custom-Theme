<?php
get_header(); 
?>
<div class="main-content"><!-- main-content -->
  <div class="main-column"><!-- main-column -->

  <?php
    $args = array(
      'post_type' => 'books',
      'posts_per_page' => 4
      );
  // Query the posts:
  $books_query = new WP_Query($args);
  // Loop through the details:
  while ($books_query->have_posts()) : 
  ?>
  <div class="books">  
    <div class="book-image">
      <?php
        $books_query->the_post();
      ?>
      <a href="<?php the_permalink() ?>">
      <?php
      the_post_thumbnail(array(500,500));
      ?>
      </a>
    <div class="book-details">
      <?php
        echo "<br>";
        the_title();  
        $book_price = get_post_custom_values('book_price');
        $book_rating = get_post_custom_values('book_rating');
        $book_edition = get_post_custom_values('book_edition');
        echo "<br>Price: ".$book_price[0]."<br>";
        echo "Rating: ".$book_rating[0]."<br>";
        echo "Edition:.".$book_edition[0];
        ?>
    </div>
    </div>
  </div>
  <?php endwhile; ?>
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