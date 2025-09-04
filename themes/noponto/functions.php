<?php
if (!defined('ABSPATH')) exit;

if( !class_exists('Functions') ) :

class Functions {
  public $include;
  public $blocks;
  private static $instance = null;

  public function __construct()
  {
    $this->include = get_template_directory() . '/' . 'inc/';
    $this->includes();

    add_filter( 'body_class', array ($this, 'add_slug_body_class') );
  }

  private function includes()
  {
    require_once $this->include . "theme.php";
    require_once $this->include . "enqueues.php";
    require_once $this->include . "bootstrap_menu.php";
    require_once $this->include . "block_types/index.php";
  }

  public static function get_instance() {
    if (self::$instance === null) {
      self::$instance = new self();
    }
    
    return self::$instance;
  }

  function add_slug_body_class( $classes ) {
    global $post;
    
    if ( isset( $post ) ) {
      $classes[] = $post->post_type . '-' . $post->post_name;
    }

    return $classes;
  }
}

$Functions = new Functions();

endif;