<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION


// IMPORT CUSTOM STYLE FILE
function create_custom_styles() {
    wp_enqueue_style( 'custom-style', get_stylesheet_directory_uri() . '/custom-style.css' );

    wp_enqueue_style( 'utilities', get_stylesheet_directory_uri() . '/utilities.css' );
}
add_action( 'wp_enqueue_scripts', 'create_custom_styles' );

// IMPORT CUSTOM JavaScript FILE
function my_custom_js() {
	wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/custom-js.js', array(), false, true );
}
add_action( 'wp_enqueue_scripts', 'my_custom_js' );

// ************************************************************

/**
 * Validate phone number for Elementor Pro Forms: Must start with '0' and be 10 digits long.
 */
function validate_phone_number($field, $record, $ajax_handler)
{
    // Check only if the field has a value
    if (!empty($field['value'])) {
        $phone = trim($field['value']);

        // Set error message based on language
        $message = (defined('ICL_LANGUAGE_CODE') && ICL_LANGUAGE_CODE == 'en')
            ? "The mobile number must start with 0 and consist of only 10 digits."
            : "رقم الجوال يجب أن يبدأ بـ 0 ويكون مكونًا من 10 أرقام فقط.";

        // Regex check: starts with 0, followed by 9 digits, ends ($)
        if (!preg_match('/^0\d{9}$/', $phone)) {
            $ajax_handler->add_error($field['id'], $message);
        }
    }
}
// Apply validation to 'tel' fields in Elementor Pro forms
add_action('elementor_pro/forms/validation/tel', 'validate_phone_number', 10, 3);

// ************************************************************
