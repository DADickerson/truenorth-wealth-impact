<?php 
/* Template Name: Contact */ 

get_header(); 

$hero = get_field('hero');
$details = get_field('details');
?>
<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:550; ratio:1200:450">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="<?php echo $hero['image']['url']; ?>" alt="<?php echo $hero['image']['alt']; ?>" uk-cover>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.0);"></div>			
			
			<?php /*<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-bottom-center" style="width:100px; bottom:-50px;" />*/ ?>

			<div class="uk-position-bottom-center uk-text-contrast uk-width-1-1">
				<div class="uk-container uk-container-small">
					
					<div class="form-box uk-padding" style="padding-bottom:10px;">
						<div uk-grid>
							<div class="uk-width-3-5@m">
								<p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo $hero['sup_title']; ?></p>
								<h1 class="uk-margin-small" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo $hero['title']; ?></h1>
								<p class="uk-margin-small" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php echo $hero['text']; ?></p>
							</div>
							<div class="uk-width-expand@m">
								<?php if($hero['form_shortcode']): echo do_shortcode($hero['form_shortcode']); endif; ?>
							</div>
						</div>
					</div>
					
				</div>
			</div>
		</li>
	</ul>

</div>


<!-- Contact Details
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m uk-background-gray uk-flex uk-flex-middle uk-flex-center" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/bg-pattern03.png'); background-position:-55px 0; background-repeat:no-repeat; background-size:contain;">
				<div class="uk-padding uk-text-center font8 lh3">
					<h2>Contact Us</h2>
					<?php if($details['address']): ?><p><?php echo $details['address']; ?></p><?php endif; ?>

					<?php if($details['phone']): ?><p>Phone:<br /><a href="tel:<?php echo $details['phone']; ?>" class="uk-link-reset"><?php echo $details['phone']; ?></a></p><?php endif; ?>

					<?php if($details['fax']): ?><p>Fax:<br /><?php echo $details['fax']; ?></p><?php endif; ?>

					<?php if($details['email']): ?><p>E-mail:<br /><a href="mailto:<?php echo $details['email']; ?>" class="uk-link-reset"><?php echo $details['email']; ?></a></p><?php endif; ?>

					<?php if($details['hours']): ?><p><?php echo $details['hours']; ?></p><?php endif; ?>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php if($details['map']): echo $details['map']; endif; ?>
			</div>
		</div>

	</div>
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