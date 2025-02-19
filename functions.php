<?php

function link_parent_theme_style()
{
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'link_parent_theme_style');

define('STOWE_CHILD_INST_CEMETERIES', '1.0.0');




function sandc_titlebar_register( $wp_customize ){
    
	
	// Add color options
	$wp_customize->add_setting( 'themeColor', //Give it a SERIALIZED name (so all theme settings can live under one db record)
		array(
			'default' => 'bs-color-husky-blue', //Default setting/value to save
			'type' => 'theme_mod', //Is this an 'option' or a 'theme_mod'?
			'capability' => 'edit_theme_options', //Optional. Special permissions for accessing this setting.
			'transport' => 'refresh'
			)
		);
	$wp_customize->add_control('themeColor', array(
        'type' => 'radio',
        'label' => 'Accent Color',
        'section' => 'colors',
        'choices' => array(
			'bs-color-husky-blue' => 'Husky Blue',
			//'bs-color-royal-blue' => 'Royal Blue',
			'bs-color-imperial-purple' => 'Imperial Purple',
			'bs-color-pumpkin-orange' => 'Pumpkin Orange',
            'bs-color-emerald-green' => 'Emerald Green',
            'bs-color-ruby-red' => 'Ruby Red'
            
        	)
    	)
	);
	
	
	 // Add font options
	$wp_customize->add_section( 'fontStyle', array(
	  'title' => __( 'Font Style' ),
	  'description' => __( 'Select from pre-defined font combinations' ),
	  'panel' => '', // Not typically needed.
	  'priority' => 41,
	  'capability' => 'edit_theme_options',
	  'theme_supports' => '', // Rarely needed.
	) );
	
	$wp_customize->add_setting( 'fontSelect', //Give it a SERIALIZED name (so all theme settings can live under one db record)
		array(
			'default' => 'bs-font-sans', //Default setting/value to save
			'type' => 'theme_mod', //Is this an 'option' or a 'theme_mod'?
			'capability' => 'edit_theme_options', //Optional. Special permissions for accessing this setting.
			'transport' => 'refresh'
			)
		);
	$wp_customize->add_control('fontSelect', array(
        'type' => 'radio',
        'label' => '',
        'section' => 'fontStyle',
        'choices' => array(
			'bs-font-sans' => 'UConn Brand Standard',
            'bs-font-plex' => 'Plex', 
			'bs-font-serif' => 'Newsworthy',
            'bs-font-book' => 'Book',
            'bs-font-compressed' => 'Compressed' 
        	)
    	)
	);
}
add_action( 'customize_register', 'sandc_titlebar_register' , 34);


function beecher_stowe_scripts() {
	wp_enqueue_script( 'bs-js', get_stylesheet_directory_uri() . '/js/custom.js', array( 'jquery' ));	
	$stylesheet = get_theme_mod('themeColor');
	if( $stylesheet ){
		wp_enqueue_style( $stylesheet, get_stylesheet_directory_uri() . '/css/'.$stylesheet.'.css', array('cs-style') );
	} else {
		wp_enqueue_style( 'bs-husky-blue', get_stylesheet_directory_uri() . '/css/bs-color-husky-blue.css', array('cs-style') );
	}
	
	$stylesheet = get_theme_mod('fontSelect');
	if( $stylesheet ){
		wp_enqueue_style( $stylesheet, get_stylesheet_directory_uri() . '/css/'.$stylesheet.'.css', array('cs-style') );
	} else {
		wp_enqueue_style( 'bs-sans', get_stylesheet_directory_uri() . '/css/bs-font-sans.css', array('cs-style') );
	}
}

add_action( 'wp_enqueue_scripts', 'beecher_stowe_scripts', 50);

// enqueue scripts htmx cdn
add_action('wp_enqueue_scripts', 'stowe_child_enqueue_scripts');

function stowe_child_enqueue_scripts()
{
    wp_enqueue_script('htmx', 'https://unpkg.com/htmx.org/dist/htmx.min.js', array(), STOWE_CHILD_INST_CEMETERIES, true);
}

//add featured thumbnail to api
add_action( 'rest_api_init', function () {
    register_rest_field( 'cemetery', 'featured_image_url', array(
        'get_callback' => function( $post_arr ) {
            // Get the featured image URL and alt text
            $thumbnail_url = get_the_post_thumbnail_url( $post_arr['id'], 'full' );
            $thumbnail_id = get_post_thumbnail_id( $post_arr['id'] );
            $thumbnail_alt = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );

            // Return the image URL and alt text
            return array(
                'url' => $thumbnail_url,
                'alt' => $thumbnail_alt
            );
        },
        'schema' => null,
    ) );
});


