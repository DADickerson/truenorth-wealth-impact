<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-PJDJFSST');</script>
	<!-- End Google Tag Manager -->
	
	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
  	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">

	<!-- CSS & Scripts
  	================================================== -->
  	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
	<link rel="stylesheet" href="https://use.typekit.net/mbp0hrz.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css?v=4.8" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	

	<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PJDJFSST"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- Header
================================================== -->
<div class="header uk-section uk-section-xsmall uk-section-default" id="top">
	<div class="uk-container">

		<a href="<?php echo home_url(); ?>"><img src="<?php echo get_field('logo', 'options')['url']; ?>" alt="<?php echo get_field('logo', 'options')['alt']; ?>" class="logo" /></a>

		<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
			<div class="uk-navbar-center">
				<ul class="uk-navbar-nav">
					<li><a href="<?php echo home_url(); ?>/about-us/">About Us</a></li>
					<li><a href="<?php echo home_url(); ?>/services/">Services</a></li>
					<li><a href="<?php echo home_url(); ?>/news/">News</a></li>
					<li><a href="<?php echo home_url(); ?>/contact/">Contact</a></li>
					<!--<li><a href="https://tradepmr.fccaccessonline.com/" target="outside">Client Portal</a></li>-->
					<li><a href="<?php echo home_url(); ?>/client-portal/">Client Portal</a></li>
					
				</ul>
			</div>
		</nav>

	</div><!-- container -->
</div>
