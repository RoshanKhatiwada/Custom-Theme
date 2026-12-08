<?php  
function New_customize_register( $wp_customize ) {
  //Changing colors (Color)
  $colors = array();
  $colors[] = array(
    'slug'=>'content_text_color',
    'default' => 'black',
    'label' => __('Content Text Color')
);
  $colors[] = array(
    'slug'=>'content_link_color',
    'default' => '#00b2ef',
    'label' => __('Content Link Color')
);

foreach( $colors as $color ) {
  // SETTINGS
  $wp_customize->add_setting(
    $color['slug'], array(
      'default' => $color['default'],
      'type' => 'option',
      'capability' =>
      'edit_theme_options'
    )
  );
  // CONTROLS
  $wp_customize->add_control(
    new WP_Customize_Color_Control(
      $wp_customize,
      $color['slug'],
      array('label' => $color['label'],
      'section' => 'colors',
      'settings' => $color['slug'])
    )
  );
}
//Footer
/*$wp_customize->add_setting('Footer',array());
$wp_customize->add_control('Footer', array(
  'label' =>__('Footer'),
  'section' => 'footer',
  'settings' => 'Footer',
));
$wp_customize-> add_section('footer', array(
  'title' => __('Footer'),
));
//Sidebar Position (Layout)
$wp_customize->add_setting('sidebar_position', array());
$wp_customize->add_control('sidebar_position', array(
  'label'      => __('Sidebar position'),
  'section'    => 'layout',
  'settings'   => 'sidebar_position',
  'type'       => 'radio',
  'choices'    => array(
    'left'   => 'left',
    'right'  => 'right',
  ),
));

$wp_customize->add_section('layout' , array(
    'title' => __('Layout'),
));*/
//Banner
$wp_customize-> add_section('banner_section',array(
  'title'=> 'Banner'
));
//Control and settings for radio button
$wp_customize-> add_setting('button_for_banner',array());
$wp_customize-> add_control(new WP_Customize_Control($wp_customize,'button_for_banner',array(
  'label'=> 'Add Countdown Banner',
  'section'=> 'banner_section',
  'settings'=> 'button_for_banner',
  'type'=> 'radio',
  'choices'=> array(
    'Yes'=>'Yes',
    'No'=> 'No',
  ),
)));
//Control and setting for first text of banner
$wp_customize->add_setting('banner_section_1',array(
  'default'=> 'Special Limited Time Offer !!'
));

$wp_customize->add_control(new WP_Customize_Control($wp_customize,'banner_section_1_control', array(
    'label'=>'First Text',
    'section'=> 'banner_section',
    'settings'=> 'banner_section_1'  
)));
//Control and setting for date in banner
$wp_customize->add_setting('banner_date',array(
  'default'=> 'January 1 2023'
));

$wp_customize->add_control(new WP_Customize_Control($wp_customize,'banner_date_control', array(
    'label'=>'Date',
    'section'=> 'banner_section',
    'settings'=> 'banner_date',
    'type'=>'date'  
)));
//Control and setting for seoncd text of banner
$wp_customize->add_setting('banner_section_2',array(
  'default'=> 'Get up to 20% discount on our Annual Plan.'
));

$wp_customize->add_control(new WP_Customize_Control($wp_customize,'banner_section_2_control', array(
    'label'=>'Second Text',
    'section'=> 'banner_section',
    'settings'=> 'banner_section_2'  
)));
//Control and setting for coupon
$wp_customize->add_setting('banner_section_3',array(
  'default'=> 'Coupon Code:'
));

$wp_customize->add_control(new WP_Customize_Control($wp_customize,'banner_section_3_control', array(
    'label'=>'Coupon Text',
    'section'=> 'banner_section',
    'settings'=> 'banner_section_3'  
)));
//Control and setting for coupon code
$wp_customize->add_setting('banner_section_4',array(
  'default'=> 'MTSALE22'
));

$wp_customize->add_control(new WP_Customize_Control($wp_customize,'banner_section_4_control', array(
    'label'=>'Coupon Code',
    'section'=> 'banner_section',
    'settings'=> 'banner_section_4'  
)));
}
add_action( 'customize_register', 'New_customize_register' );
?>