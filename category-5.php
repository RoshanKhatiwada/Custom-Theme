<?php // Legacy ID template; opt in on the original site to avoid collisions on new installations.
if ( get_theme_mod( 'signal_legacy_ids', false ) ) { get_template_part( 'template-parts/books-page' ); } else { get_template_part( 'category' ); }
