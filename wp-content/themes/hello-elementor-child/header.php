<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
	<div class="container header-container">
		<!-- Brand Logo -->
		<div class="logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/logo/logo-primary-dark.svg" alt="HikeMyTraffic" class="site-logo" style="height: 38px; width: auto; display: block; filter: drop-shadow(0 0 10px rgba(0, 242, 153, 0.15)); transition: transform 0.3s ease;">
			</a>
		</div>

		<!-- Navigation Menu -->
		<nav class="main-navigation" aria-label="Main Navigation">
			<?php
			if ( has_nav_menu( 'header-menu' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'header-menu',
					'container'      => false,
					'menu_class'     => 'nav-menu',
					'fallback_cb'    => false,
				) );
			} else {
				// Fallback navigation menu so the site looks gorgeous immediately
				?>
				<ul class="nav-menu">
					<li class="nav-item <?php echo is_front_page() ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
					</li>
					<li class="nav-item <?php echo is_page('about') ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a>
					</li>
					<li class="nav-item has-children <?php echo is_page('services') ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services <svg class="nav-chevron" viewBox="0 0 24 24" width="12" height="12" style="fill:none; stroke:currentColor; stroke-width:2.5; margin-left:4px; vertical-align:middle; transition: transform 0.2s;"><path d="M6 9l6 6 6-6"/></svg></a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">All Services</a></li>
						</ul>
					</li>
					<li class="nav-item <?php echo is_page('seo-services') ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/seo-services/' ) ); ?>">SEO Services</a>
					</li>
					<li class="nav-item <?php echo (is_home() || is_singular('post')) ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
					</li>
					<li class="nav-item <?php echo is_page('contact') ? 'active' : ''; ?>">
						<a class="nav-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
					</li>
				</ul>
				<?php
			}
			?>
		</nav>

		<!-- Header CTA Button -->
		<div class="header-actions" style="display: flex; align-items: center; gap: 16px;">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary" style="padding: 10px 22px; font-size: 14px;">Get Free Audit</a>
			<button class="mobile-toggle" aria-label="Toggle Navigation">☰</button>
		</div>
	</div>
</header>
