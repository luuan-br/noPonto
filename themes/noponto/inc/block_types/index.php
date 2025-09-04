<?php

if( !class_exists('ACFBlocks') ) :

class ACFBlocks {
    public $blocks;


    public function __construct()
    {
        $this->blocks = get_template_directory() . '/' . 'inc/block_types';

        add_action( 'init', array($this, 'register_acf_blocks') );
        // Força Gutenberg a carregar apenas um CSS global
        add_filter( 'should_load_separate_core_block_assets', '__return_true' );
    }

    /**
     * We use WordPress's init hook to make sure
     * our blocks are registered early in the loading
     * process.
     *
     * @link https://developer.wordpress.org/reference/hooks/init/
     */
    public function register_acf_blocks() {
        /**
         * We register our block's with WordPress's handy
         * register_block_type();
         *
         * @link https://developer.wordpress.org/reference/functions/register_block_type/
         */
        // register_block_type( $this->blocks . '/mainCarousel' );
    }
}

$ACFBlocks = new ACFBlocks();

endif;
?>
