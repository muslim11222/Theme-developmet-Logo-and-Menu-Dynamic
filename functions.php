<?php 

function lesson_theme_scripts() {


     //goolge font
     wp_enqueue_style('goolge-font', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400&family=Sen:wght@700&display=swap', array(), '1.0.0');

     wp_enqueue_style('style-css', get_template_directory_uri(). '/assets/css/style.css',);

     wp_enqueue_style('responsive-css', get_template_directory_uri(). '/assets/css/responsive.css',);
     
     //Slick carousel css
     wp_enqueue_style('slick-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css', array(), '1.9.0');


     //main css link
     wp_enqueue_style('main-css', get_stylesheet_uri() . 'style.css');
}
add_action('wp_enqueue_scripts','lesson_theme_scripts');


//Nav menu register menu function 


function lession_theme_register() {
     add_theme_support('custom-logo', array(
          'height' => 30,
          'witdh' => 80,
     ) );

     //menu register
     register_nav_menus(array(
          'primary_Menu' => __('Header Menu'),
          'Mobile_Menu' => __('Mobile Menu'),
     ));
}
add_action('after_setup_theme', 'lession_theme_register');