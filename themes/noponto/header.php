<?php if (!defined('ABSPATH')) exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?> >
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
	
	<?php wp_head(); ?>

	<!-- title -->
	<title><?php wp_title(); ?></title>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header id="header">
		<div class="header-top">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="header-top__content">
							<!-- actions -->
							<div class="actions-group">
								<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
										<path d="M0 3H24V5.004H0V3ZM0 11.004H24V12.996H0V11.004ZM0 18.996H24V21H0V18.996Z" fill="white"/>
									</svg>
								</button>

								<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop" aria-label="offcanvasTop">
									<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
										<path d="M13.921 7.29321C13.8434 5.73096 13.1882 4.24856 12.0769 3.13726C10.8915 1.95179 9.28361 1.28572 7.6071 1.28571C6.03524 1.28571 4.52373 1.87118 3.3641 2.9213L3.13726 3.13726C1.95178 4.32274 1.28571 5.93057 1.28571 7.6071C1.28572 9.28361 1.95179 10.8915 3.13726 12.0769C4.32274 13.2624 5.93059 13.9285 7.6071 13.9285C9.28361 13.9285 10.8915 13.2624 12.0769 12.0769L12.2929 11.8501C13.343 10.6905 13.9285 9.17895 13.9285 7.6071L13.921 7.29321ZM15.205 7.98461C15.1223 9.65051 14.492 11.2394 13.4196 12.5105L17.8116 16.9025L17.8559 16.9511C18.0619 17.2036 18.0469 17.5762 17.8116 17.8116C17.5762 18.0469 17.2036 18.0619 16.9511 17.8559L16.9025 17.8116L12.5105 13.4196C11.1437 14.5728 9.40916 15.2142 7.6071 15.2142C5.5896 15.2142 3.65482 14.4126 2.22822 12.986C0.801633 11.5594 1.08137e-05 9.6246 0 7.6071C-1.50317e-08 5.58958 0.801624 3.65482 2.22822 2.22822L2.5011 1.9679C3.89656 0.704287 5.71561 0 7.6071 0C9.6246 1.08001e-05 11.5594 0.801633 12.986 2.22822C14.4126 3.65482 15.2142 5.5896 15.2142 7.6071L15.205 7.98461Z" fill="white"/>
									</svg>
								</button>
							</div>
							<!-- // actions -->

							<!-- logo -->
							<?php get_template_part( 'components/logo' ); ?>
							<!-- // logo -->

							<div class="btn-group">
								<a href="#" class="btn btn-signup">
									Assine por R$ 4,90/mês
								</a>

								<a href="#" class="btn btn-login">
									Entrar
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- offcanvas menu -->
		<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
			<div class="offcanvas-header">									
				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
			</div>
			<div class="offcanvas-body">
				<?php 
					wp_nav_menu(array(
						'theme_location' => 'menu-header',
						'container' => false,
						'menu_class' => '',
						'fallback_cb' => '__return_false',
						'items_wrap' => '<ul id="%1$s" class="navbar-nav %2$s">%3$s</ul>',
						'depth' => 3,
					)); 
				?>
			</div>
		</div>
		<!-- // offcanvas menu -->

		<!-- offcanvas search -->
		<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel">
			<div class="offcanvas-header">	
				<a class="logo" href="<?= get_option('home') ?>" aria-label="noPonto">
					<img src="<?= get_template_directory_uri() . '/assets/images/logo-icone.svg' ?>" alt="logo noPonto" />
				</a>

				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
			</div>
			
			<div class="offcanvas-body">
				<form action="/" method="get" id="search" class="d-flex" role="search" autocomplete="off">									
					<input 
						class="form-control me-2" 
						name="s" 
						type="text" 
						placeholder="Buscar por palavras-chave…" 
						aria-label="Search"
					/>
					
					<button class="btn" type="submit" aria-label="buscar">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
							<path d="M15.4677 8.35356C15.3815 6.61774 14.6536 4.97062 13.4188 3.73584C12.1016 2.41865 10.3151 1.67858 8.45233 1.67856C6.70582 1.67856 5.02636 2.32908 3.73789 3.49589L3.48584 3.73584C2.16864 5.05305 1.42856 6.83953 1.42856 8.70233C1.42858 10.5651 2.16865 12.3516 3.48584 13.6688C4.80304 14.986 6.58955 15.7261 8.45233 15.7261C10.3151 15.7261 12.1016 14.986 13.4188 13.6688L13.6588 13.4168C14.8256 12.1283 15.4761 10.4488 15.4761 8.70233L15.4677 8.35356ZM16.8944 9.12179C16.8025 10.9728 16.1022 12.7382 14.9106 14.1506L19.7906 19.0306L19.8399 19.0845C20.0688 19.3651 20.0522 19.7791 19.7906 20.0406C19.5291 20.3022 19.1151 20.3188 18.8345 20.0899L18.7806 20.0406L13.9006 15.1606C12.3818 16.442 10.4546 17.1547 8.45233 17.1547C6.21067 17.1547 4.06091 16.2639 2.4758 14.6789C0.890704 13.0938 1.20153e-05 10.944 0 8.70233C-1.67019e-08 6.46065 0.890693 4.31092 2.4758 2.7258L2.779 2.43656C4.32952 1.03254 6.35068 0.25 8.45233 0.25C10.694 0.250012 12.8438 1.1407 14.4289 2.7258C16.0139 4.31091 16.9047 6.46067 16.9047 8.70233L16.8944 9.12179Z" fill="#808080"/>
						</svg>
					</button>
				</form>
			</div>
		</div>
		<!-- // offcanvas search -->

		<div class="header-nav">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="header-nav__content">
							<!-- menu -->
							<?php 
								wp_nav_menu(array(
									'theme_location' => 'menu-header',
									'container' => false,
									'menu_class' => '',
									'fallback_cb' => '__return_false',
									'items_wrap' => '<ul id="%1$s" class="navbar-nav %2$s">%3$s</ul>',
									'depth' => 3,
									'walker' => new bootstrap_5_wp_nav_menu_walker()
								)); 
							?>
							<!-- // menu -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<main role="main">