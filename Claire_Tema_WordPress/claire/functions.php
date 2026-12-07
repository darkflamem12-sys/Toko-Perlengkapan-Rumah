<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'claire-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'claire-style', get_stylesheet_uri(), array( 'claire-fonts' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'claire-app', get_template_directory_uri() . '/app.js', array(), wp_get_theme()->get( 'Version' ), true );
	wp_add_inline_script( 'claire-app', 'window.CLAIRE_URL=' . wp_json_encode( trailingslashit( get_template_directory_uri() ) ) . ';', 'before' );
} );
