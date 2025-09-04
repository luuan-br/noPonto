<?php if (!defined('ABSPATH')) exit; ?>  
        </main>
        <footer id="footer">
            <div class="container">
                <div class="footer">
                    <div class="row">
                        <div class="col-12">
                            <div class="footer__header">
                                <a class="logo" href="<?= get_option('home') ?>" aria-label="noPonto">
					                <img src="<?= get_template_directory_uri() . '/assets/images/logo-icone.svg' ?>" alt="logo noPonto" />
				                </a>

                                <ul class="btns-editorial">
                                    <li>
                                        <a href="#">da Política</a>
                                    </li>
                                    <li>
                                        <a href="#">da Economia</a>
                                    </li>
                                    <li>
                                        <a href="#">Quente</a>
                                    </li>
                                    <li>
                                        <a href="#">da Cultura</a>
                                    </li>
                                    <li>
                                        <a href="#">Veículos</a>
                                    </li>
                                    <li>
                                        <a href="#">das Cidades</a>
                                    </li>
                                    <li>
                                        <a href="#">do Esporte</a>
                                    </li>
                                    <li>
                                        <a href="#">da Mídia & Tecnologia</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="footer__body">
                                <?php 
                                    wp_nav_menu(array(
                                        'theme_location' => 'menu-footer',
                                        'container' => false,
                                        'menu_class' => '',
                                        'fallback_cb' => '__return_false',
                                        'items_wrap' => '<ul id="%1$s" class="navbar-nav %2$s">%3$s</ul>',
                                        'depth' => 1,
                                    )); 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <?php wp_footer(); ?>
    </body>
</html>