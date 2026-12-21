<?php 
/* Template Name: client portal */ 

get_header(); ?>

<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:300; ratio:1200:300">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="https://truenorth5dev.wpenginepowered.com/wp-content/uploads/2024/08/post03-hero-scaled.jpg" alt="" uk-cover>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-center-left star" />
			<div class="uk-position-center">
				<p class="uk-text-large uk-text-center uk-text-uppercase s4 uk-margin-remove" style="color: white;" uk-scrollspy="cls: uk-animation-fade; delay: 500">Welcome To</p>
				<h1 class="uk-text-center uk-margin-remove-top" style="color: white;" uk-scrollspy="cls: uk-animation-fade; delay: 500">TrueNorth Client Portal</h1>
			</div>
		</li>
	</ul>

</div>

<!-- Download
================================================== -->
<div class="uk-section uk-section-large uk-section-default" style="padding-top:50px;">
	<div class="uk-container">
		
		<p class="uk-text-large uk-text-center uk-margin-large-bottom">Use the links below for access to your account and planning resources.</p>
		
		<div class="uk-grid-match uk-child-width-1-2@m" uk-grid uk-height-match="target: > div > .uk-flex">
			<!-- Grid Left -->
			<div class="uk-flex uk-flex-column uk-flex-between">
				<div class="uk-flex uk-flex-column uk-flex-left">
					<h2 class="uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 200">TradePMR Access Online</h2>
					<ul class="uk-list uk-list-square uk-margin-small-top" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500">
						<li>View your TrueNorth accounts / balances</li>
						<li>Change your delivery preferences – go paperless</li>
						<li>Download tax docs</li>
						<li>Download statement</li>
					</ul>
					
					<div class="uk-margin-small">
						<a href="https://tradepmr.fccaccessonline.com/" class="uk-button uk-button-secondary"  uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800" target="outside">Enter</a>
					</div>
				</div>
			</div>

			<!-- Grid Right -->
			<div class="uk-flex uk-flex-column uk-flex-between">
				<div class="uk-flex uk-flex-column uk-flex-left">
					<h2 class="uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 200">RightCapital</h2>

					<ul class="uk-list uk-list-square uk-margin-small-top" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500">
						<li>Securely upload statements, tax docs</li>
						<li>View plan</li>
					</ul>
					
					<div class="uk-margin-small">
						<a href="https://app.rightcapital.com/account/login?cobrand=GM-0E4Z7SWNzhqgdYZ342Q&type=client" class="uk-button uk-button-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800" target="outside">Enter</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<style>
	.uk-list a {
		padding-right: 5px; /* space between link and arrw */
	}
</style>



<?php get_footer(); ?>