<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<?php
get_header(); 
?>

<div class="main-content"><!-- main-content -->
  <div class="main-column"><!-- main-column -->
    <div class="heading">
      <h1><?php the_title(); ?></h1>
    </div>
    <?php if(have_rows('team'));?>
      <?php while(have_rows('team')): the_row();
        $name = get_sub_field('name');
        $position = get_sub_field('position');
        $image = get_sub_field('image');
        $picture = $image['sizes']['thumbnail'];
        $link = get_sub_field('social_links');
      ?>
      <div class="team">
        <div class="team_image">
          <?php if ($image):?> <img src= "<?php echo $picture;?>" style="border-radius: 50%;"> <?php endif ?>
        </div>
        <div class="team_name"> 
          <h4><?php if ($name):?> <?php echo $name; ?> <?php endif ?></h4>
        </div><br>
        <div class="team_position">
          <h5><?php if ($position):?> <?php echo $position; ?> <?php endif ?></h5>
        </div>
        <div class="team_social">
          <?php if($link):?> <a class="fa fa-facebook" href = "<?php echo $link; ?>"></a><?php endif ?>
          <?php if($link):?> <a class="fa fa-twitter" href = "<?php echo $link; ?>"></a><?php endif ?>
        </div>
      </div>
      <?php endwhile ?>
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