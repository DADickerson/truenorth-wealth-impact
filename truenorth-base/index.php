<?php get_header(); ?>

<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:350; ratio:1200:350">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero', 9)['image']['url']; ?>" alt="<?php echo get_field('hero', 9)['image']['alt']; ?>" uk-cover>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-center-left" style="width:100px; left:-50px;" />

			<div class="uk-position-center uk-text-center uk-text-contrast">
				<div class="uk-container">
					<p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('hero', 9)['sup_title']; ?></p>
					<h1 class="uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('hero', 9)['title']; ?></h1>
				</div>
			</div>
		</li>
	</ul>

</div>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container">


		<?php get_template_part('loop'); ?>

		<?php get_template_part('pagination'); ?>



	</div><!-- container -->
</div>


<!-- Signup
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div class="uk-container">

		<div class="uk-text-center uk-align-center uk-width-2-3@m">
			<h2>Subscribe To Our Quarterly Email.</h2>
			<?php echo do_shortcode('[gravityform id="2" title="false" ajax="true"]'); ?>
		</div>

	</div>
</div>


<?php get_footer(); ?>
