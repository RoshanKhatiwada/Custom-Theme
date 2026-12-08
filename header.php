<?php

/**
 * The header for our theme.
**/
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> lang="">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php bloginfo( 'name' ); ?></title>
    <?php wp_head();?>

    <?php
        $content_text_color = get_option('content_text_color');
        $content_link_color = get_option('content_link_color');
    ?>
    <style>
        article.post { color:  <?php echo $content_text_color; ?>; }
        a { color:  <?php echo $content_link_color; ?>; }
    </style>

   <!-- <?php
    //    $sidebar_position = get_theme_mod('sidebar_position');
    ?>
        <style>
            .sidebar-column {float:  <?php //echo $sidebar_position; ?>;}
            .main-column {float: right;}
            div.container{margin-left: 0px;}
            .main-column {margin-right: 10px;}
        </style>
    -->
</head>

<body <?php body_class(); ?>>
    <div>
        <?php 
            $banner = get_theme_mod('button_for_banner');
            if($banner=='Yes'){
                include 'includes/banner.php';
                } 
        ?>
    </div>
    <header class="site-header"> 
        <?php
            $custom_logo_id = get_theme_mod( 'custom_logo' );
            $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
 
            if (has_custom_logo()){
                echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" >';
            } 
            else {
                echo '<h1>' . get_bloginfo('name') . '</h1>';
            }
        ?>
        
        <?php
            wp_nav_menu( array( 
            'theme_location' => 'my-custom-menu', 
            'container_class' => 'custom-menu' ) ); 
        ?>
    </header>    
<div class="container">