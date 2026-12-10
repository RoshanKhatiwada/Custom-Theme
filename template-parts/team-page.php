<?php get_header(); get_template_part( 'template-parts/layout-start' ); while ( have_posts() ) : the_post(); ?>
<header class="page-heading"><span class="eyebrow">ABOUT / PEOPLE</span><h1><?php the_title(); ?></h1></header><div class="entry-content"><?php the_content(); ?></div>
<?php if ( function_exists( 'have_rows' ) && function_exists( 'get_sub_field' ) && have_rows( 'team' ) ) : ?><div class="team-grid"><?php while ( have_rows( 'team' ) ) : the_row();
$name = get_sub_field( 'name' ); $position = get_sub_field( 'position' ); $image = get_sub_field( 'image' ); $link = get_sub_field( 'social_links' );
$src = is_array( $image ) ? ( $image['sizes']['medium'] ?? $image['url'] ?? '' ) : ( is_numeric( $image ) ? wp_get_attachment_image_url( (int) $image, 'medium' ) : ( is_string( $image ) ? $image : '' ) );
$url = is_array( $link ) ? ( $link['url'] ?? '' ) : ( is_string( $link ) ? $link : '' );
?><article class="team-card"><?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy"><?php else : ?><div class="avatar-placeholder" aria-hidden="true">✳</div><?php endif; ?><h2><?php echo esc_html( is_string( $name ) ? $name : '' ); ?></h2><p><?php echo esc_html( is_string( $position ) ? $position : '' ); ?></p><?php if ( $url && esc_url( $url ) ) : ?><a class="text-link" href="<?php echo esc_url( $url ); ?>">Profile ↗</a><?php endif; ?></article><?php endwhile; ?></div><?php endif; ?>
<?php endwhile; get_template_part( 'template-parts/layout-end' ); get_footer(); ?>
