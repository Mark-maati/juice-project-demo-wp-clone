<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Preconnect to Google Fonts for optimal font loading -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<header id="masthead" class="site-header">
		<div class="site-branding">
			<!-- In a real scenario, this would be a custom logo from the customizer -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="logo-link">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Juice-logo-e1759059600944-300x105.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo">
			</a>
		</div>
		<nav id="site-navigation" class="main-navigation">
            <div class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
			<!-- Simple placeholder nav as per demo -->
		</nav>
	</header>
	<div id="content" class="site-content">
