<?php

if (!defined('ABSPATH')) exit;

if( !class_exists('Theme') ) :

	class Theme {
		public function __construct()
		{
			add_action( 'after_setup_theme', array($this, 'theme_support'));
			add_action( 'after_setup_theme', array($this, 'themeslug_remove_core_patterns' ));
			add_filter( 'should_load_remote_block_patterns', '__return_false' );
			// add_filter( 'show_admin_bar', '__return_false' );
			add_filter( 'wp_get_attachment_image_attributes', array($this, 'lazy_load_images'));
		}

		function setup_form_args( $form_args ) {
			$form_args['ajax'] = true;
		 
			return $form_args;
		}

		function theme_support()
		{
			add_theme_support('post-thumbnails', array('post', 'page'));

			add_post_type_support( 'post', 'excerpt' );
			add_post_type_support( 'page', 'excerpt' );

			// Add theme support for selective refresh for widgets.
			add_theme_support( 'customize-selective-refresh-widgets' );			

			// registrando menu
			register_nav_menus( array(
				'menu-header' => 'Main menu',
				'menu-footer' => 'Menu footer',
				'menu-footer-mobile' => 'Menu footer mobile',
				'site-map' => 'Mapa do site',
			) );
		}

		/**
		 * Adiciona o atributo loading="lazy" nas imagens
		 */
		function lazy_load_images( $attr ) {
			$attr['loading'] = 'lazy'; // Adiciona o atributo loading="lazy"
			return $attr;
		}

		function themeslug_remove_core_patterns() {
			remove_theme_support( 'core-block-patterns' );
		}
	}

	$Theme = new Theme();

endif;