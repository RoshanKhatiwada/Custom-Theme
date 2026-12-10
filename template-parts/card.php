<?php if ( 'books' === get_post_type() ) { get_template_part( 'template-parts/book-card' ); return; } ?>
<article <?php post_class( 'story-card' ); ?>>
<a class="card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php signal_image(); ?></a>
<div class="card-body"><?php $categories = get_the_category(); if ( $categories ) : ?><a class="category-label" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a><?php else : ?><span class="category-label">Article</span><?php endif; ?>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="card-excerpt"><?php the_excerpt(); ?></div><?php signal_meta(); ?><a class="text-link" href="<?php the_permalink(); ?>">Read article <span aria-hidden="true">↗</span><span class="sr-only">: <?php the_title(); ?></span></a></div></article>
