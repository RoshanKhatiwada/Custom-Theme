</div> <!-- closes <div class=container"> -->
<footer class="site-footer">

    <section class="footer">
        <div class="floatcontainer">
            <div class="floatchild">
                <?php get_theme_mod('Footer');?>
                <?php dynamic_sidebar('footer_widget_one'); ?>
            </div>

            <div class="floatchild">
                <?php get_theme_mod('Footer');?>
                <?php dynamic_sidebar('footer_widget_two'); ?>
            </div>
        
            <div class="floatchild">
                <?php get_theme_mod('Footer');?>
                <?php dynamic_sidebar('footer_widget_three'); ?>   
            </div>
        
            <div class="floatchild">
                <?php get_theme_mod('Footer');?>
                <?php dynamic_sidebar('footer_widget_four'); ?>
            </div>
        </div>  
    </section>
</footer>

<footer>
    <div class="copyright">Copyright@<?php bloginfo( 'name' ); ?><?php echo date("Y");?></div>
</footer>
