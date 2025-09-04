<?php

if (!defined('ABSPATH')) exit;

if( !class_exists('Enqueue') ) :

class Enqueue {
    public $styles;
    public $scripts;
    public $images;

    public function __construct()
    {
        // Paths
        $this->styles = get_template_directory_uri() . "/assets/css/";
        $this->scripts = get_template_directory_uri() . "/assets/js/";
        $this->images = get_template_directory_uri() . "/assets/imagens/";

        add_action('wp_enqueue_scripts', array($this, 'styles'));
        add_action('wp_enqueue_scripts', array($this, 'scripts'));
    }

    public function styles(){
        // wp_enqueue_style($handle, $src, $deps, $ver);
        wp_enqueue_style('bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css', '', '1.0');
        wp_enqueue_style('fancyapps-thumbs', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/carousel/carousel.thumbs.css', '', '1.0');
        wp_enqueue_style('fancyapps-carousel', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.css', '', '1.0');
        wp_enqueue_style('fancyapps-fancybox', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css', '', '1.0');
        wp_enqueue_style('styles', $this->styles . 'styles.min.css', '', '1.0');
    }

    public function scripts(){
        // wp_enqueue_script( $handle, $src, $deps, $ver, $args );
        wp_enqueue_script('bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js', array(), null, true);
        wp_enqueue_script('fancyapps-thumbs', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/carousel/carousel.thumbs.umd.js', array(), null, true);
        wp_enqueue_script('fancyapps-carousel', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.umd.js', array(), null, true);
        wp_enqueue_script('fancyapps-fancybox', '//cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js', array(), null, true);
        wp_enqueue_script('main-carousel', $this->scripts . 'main-carousel.js', array(), null, true);

        wp_register_script( 'scripts', $this->scripts . 'index.js', array(), null, true );
        
        wp_localize_script( 'scripts', '_params', array(
            'predictive_search_nonce' => wp_create_nonce('wp_rest')
        ) );

        wp_enqueue_script( 'scripts' );
    }
}

$Enqueue = new Enqueue();

endif;