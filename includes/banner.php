<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$end = signal_banner_timestamp();
if ( ! $end ) { return; }
$active = $end > time();
$code = get_theme_mod( 'banner_section_4', '' );
?>
<aside class="offer-bar<?php echo $active ? '' : ' is-ended'; ?>" data-countdown="<?php echo esc_attr( $end * 1000 ); ?>" aria-label="Offer announcement">
 <div class="wrap offer-inner">
  <div class="offer-copy" data-offer-active><span class="offer-tag">OFFER</span><strong><?php echo esc_html( get_theme_mod( 'banner_section_1', 'Limited time offer' ) ); ?></strong><span class="offer-detail"><?php echo esc_html( get_theme_mod( 'banner_section_2', 'Explore our latest resources.' ) ); ?></span></div>
  <div class="offer-clock" data-offer-active aria-label="Time remaining"><span><b data-unit="days">--</b><small>days</small></span><span><b data-unit="hours">--</b><small>hrs</small></span><span><b data-unit="minutes">--</b><small>min</small></span><span><b data-unit="seconds">--</b><small>sec</small></span></div>
  <?php if ( $code ) : ?><div class="offer-code" data-offer-active><small><?php echo esc_html( get_theme_mod( 'banner_section_3', 'Coupon code' ) ); ?></small><button type="button" data-copy="<?php echo esc_attr( $code ); ?>" aria-label="Copy coupon code"><?php echo esc_html( $code ); ?> <span aria-hidden="true">↗</span></button><span class="sr-only" data-copy-status aria-live="polite"></span></div><?php endif; ?>
  <div class="offer-expired" data-offer-expired>This offer has ended. Explore the latest articles below.</div>
 </div>
</aside>
