<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function signal_yes_no( $value ) { return 'Yes' === $value ? 'Yes' : 'No'; }
function signal_sidebar_choice( $value ) { return in_array( $value, [ 'left', 'right', 'none' ], true ) ? $value : 'right'; }
function signal_date( $value ) {
    $value = sanitize_text_field( $value );
    if ( '' === $value ) { return ''; }
    $date = DateTimeImmutable::createFromFormat( '!Y-m-d', $value, wp_timezone() );
    return $date && $date->format( 'Y-m-d' ) === $value ? $value : '';
}
function signal_banner_timestamp() {
    $value = get_theme_mod( 'banner_date', '' );
    if ( ! $value ) { return 0; }
    // Accept the old theme's textual dates as well as new ISO dates.
    try { $date = new DateTimeImmutable( $value, wp_timezone() ); return $date->setTime( 23, 59, 59 )->getTimestamp(); } catch ( Exception $e ) { return 0; }
}
add_action( 'customize_register', function ( $c ) {
    foreach ( [ 'content_text_color' => [ 'Content text', '#17243a' ], 'content_link_color' => [ 'Link / accent', '#1647d8' ] ] as $key => $v ) {
        $c->add_setting( $key, [ 'default' => $v[1], 'type' => 'option', 'sanitize_callback' => 'sanitize_hex_color' ] );
        $c->add_control( new WP_Customize_Color_Control( $c, $key, [ 'label' => $v[0], 'section' => 'colors' ] ) );
    }
    $c->add_section( 'signal_layout', [ 'title' => 'Editorial layout' ] );
    $c->add_setting( 'sidebar_position', [ 'default' => 'right', 'sanitize_callback' => 'signal_sidebar_choice' ] );
    $c->add_control( 'sidebar_position', [ 'section' => 'signal_layout', 'label' => 'Sidebar position', 'type' => 'select', 'choices' => [ 'right' => 'Right', 'left' => 'Left', 'none' => 'Hidden' ] ] );
    $c->add_setting( 'signal_legacy_ids', [ 'default' => false, 'sanitize_callback' => function ( $v ) { return (bool) $v; } ] );
    $c->add_control( 'signal_legacy_ids', [ 'section' => 'signal_layout', 'label' => 'Use legacy page and category IDs', 'description' => 'Enable only when updating the original site with page IDs 155/158 and category IDs 5/8.', 'type' => 'checkbox' ] );
    $c->add_section( 'signal_home', [ 'title' => 'Homepage introduction' ] );
    foreach ( [ 'signal_hero_title' => [ 'Headline', 'Ideas for a smarter digital world.' ], 'signal_hero_text' => [ 'Introduction', 'Explore practical tutorials, thoughtful articles and books for curious minds.' ] ] as $key => $v ) {
        $c->add_setting( $key, [ 'default' => $v[1], 'sanitize_callback' => 'sanitize_text_field' ] );
        $c->add_control( $key, [ 'label' => $v[0], 'section' => 'signal_home', 'type' => 'text' ] );
    }
    $c->add_section( 'banner_section', [ 'title' => 'Countdown banner' ] );
    $c->add_setting( 'button_for_banner', [ 'default' => 'No', 'sanitize_callback' => 'signal_yes_no' ] );
    $c->add_control( 'button_for_banner', [ 'label' => 'Show countdown banner', 'section' => 'banner_section', 'type' => 'radio', 'choices' => [ 'Yes' => 'Yes', 'No' => 'No' ] ] );
    $c->add_setting( 'banner_date', [ 'default' => '', 'sanitize_callback' => 'signal_date' ] );
    $c->add_control( 'banner_date', [ 'section' => 'banner_section', 'label' => 'Offer end date', 'description' => 'Ends at 23:59:59 in the WordPress site time zone.', 'type' => 'date' ] );
    foreach ( [ 'banner_section_1' => [ 'Headline', 'Limited time offer' ], 'banner_section_2' => [ 'Offer details', 'Explore our latest resources.' ], 'banner_section_3' => [ 'Coupon label', 'Coupon code' ], 'banner_section_4' => [ 'Coupon code', '' ] ] as $key => $v ) {
        $c->add_setting( $key, [ 'default' => $v[1], 'sanitize_callback' => 'sanitize_text_field' ] );
        $c->add_control( $key, [ 'section' => 'banner_section', 'label' => $v[0], 'type' => 'text' ] );
    }
} );
