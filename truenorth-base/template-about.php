<?php 
/* Template Name: About */ 

get_header(); ?>


<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:300; ratio:1200:300">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero')['image']['url']; ?>" alt="<?php echo get_field('hero')['image']['alt']; ?>" uk-cover>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-center-left star" />
		</li>
	</ul>

</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<div class="uk-grid-divider uk-flex-center" uk-grid>
			<div class="uk-width-auto@m">
				<h1 uk-scrollspy="cls: uk-animation-slide-left-small; delay: 300"><?php echo get_field('hero')['title']; ?></h1>
			</div>
			<div class="uk-width-2-3@m">
				<p class="uk-text-large w400 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('hero')['leading_text']; ?></p>
				<div class="uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 1200">
					<?php echo get_field('hero')['text']; ?>
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Banner
================================================== -->
<div class="uk-section uk-background-cover uk-section-xlarge uk-text-contrast uk-position-relative" style="background-image:url('<?php echo get_field('banner')['image']['url']; ?>);">
	<div class="uk-overlay uk-overlay-primary uk-position-cover"></div>

	<div class="uk-container uk-position-relative">
		<div class="uk-text-center uk-width-4-5@m uk-align-center">
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" width="40" uk-parallax="opacity: 0,1; y:-25,0; end: 50vh + 50%;" />
			<h2 uk-parallax="opacity: 0,1; y: 25,0; end: 50vh + 50%;"><?php echo get_field('banner')['title']; ?></h2>
			<div class="lh8" uk-parallax="opacity: 0,1; end: 50vh + 50%;">
				<?php echo get_field('banner')['text']; ?>
			</div>
		</div>
	</div>
</div>


<!-- Pattern
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/bg-pattern.jpg);">
	<div class="uk-container">

		<div class="uk-grid-divider uk-flex-center" uk-grid>
			<div class="uk-width-1-5@m">
				<h2 uk-scrollspy="cls: uk-animation-slide-left-small; delay: 300"><?php echo get_field('team')['title']; ?></h2>
			</div>
			<div class="uk-width-2-3@m">
				<p class="font12 w400" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('team')['leading_text']; ?></p>
				<div uk-scrollspy="cls: uk-animation-fade; delay: 1200">
					<?php echo get_field('team')['text']; ?>
				</div>
			</div>
		</div>

		<?php $team = tn_team_members( get_the_ID() ); ?>
		<?php if ( $team ) : ?>
		<div class="uk-grid-large uk-flex-center" uk-parallax="opacity: 0,1; y: 25,0; end: 50vh + 50%; media: @m" uk-grid>
			<?php foreach ( $team as $i => $person ) : ?>
			<?php
			$tags       = array( 'sup' => array(), 'br' => array(), 'em' => array(), 'strong' => array() );
			$plain_name = trim( wp_strip_all_tags( $person['name'] ) );
			$first_word = strtok( $plain_name, ' ,' );
			$modal      = 'modal-' . $person['id'];
			$photo      = $person['photo'] ? wp_get_attachment_image( $person['photo'], 'medium_large', false, array( 'uk-cover' => '', 'alt' => $plain_name, 'loading' => 'lazy' ) ) : '';
			?>
			<?php if ( 2 === $i ) : echo '<div class="uk-width-1-1">&nbsp;</div>'; endif; ?>
			<div class="uk-width-1-3@m">
				<div class="uk-cover-container uk-transition-toggle uk-background-primary">
					<canvas width="300" height="300"></canvas>
					<?php echo $photo; ?>
					<div class="uk-transition-fade uk-position-cover uk-overlay uk-overlay-primary uk-flex uk-flex-center uk-flex-middle">
						<span class="uk-button uk-button-primary uk-button-small">Meet <?php echo esc_html( $first_word ); ?></span>
					</div>
					<a href="#<?php echo esc_attr( $modal ); ?>" class="uk-position-cover" uk-toggle aria-label="Meet <?php echo esc_attr( $plain_name ); ?>"></a>
				</div>
				<div class="w500 uk-margin-top"><?php echo wp_kses( $person['name'], $tags ); ?></div>
				<div class="font8 lh2"><?php echo wp_kses( $person['title'], $tags ); ?></div>

				<div id="<?php echo esc_attr( $modal ); ?>" class="uk-flex-top uk-modal-container" uk-modal>
					<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

						<button class="uk-modal-close-default" type="button" uk-close aria-label="Close"></button>

						<div uk-grid>
							<div class="uk-width-1-4@m">
								<div class="uk-cover-container uk-background-primary">
									<canvas width="300" height="300"></canvas>
									<?php echo $photo; ?>
								</div>
							</div>
							<div class="uk-width-expand@m">
								<h2 class="uk-margin-remove"><?php echo wp_kses( $person['name'], $tags ); ?></h2>
								<p class="uk-margin-remove-top"><strong><?php echo wp_kses( $person['title'], $tags ); ?></strong></p>

								<div class="font8">
									<?php echo wp_kses_post( $person['text'] ); ?>

									<ul class="uk-list">
										<?php if ( $person['credentials'] ) : ?>
										<li><strong>Credentials:</strong>
											<ul class="uk-list uk-list-square">
												<?php foreach ( $person['credentials'] as $item ) : ?>
												<li><?php echo wp_kses( $item, $tags ); ?></li>
												<?php endforeach; ?>
											</ul>
										</li>
										<?php endif; ?>

										<?php if ( $person['experience'] ) : ?>
										<li><strong>Experience:</strong>
											<ul class="uk-list uk-list-square">
												<?php foreach ( $person['experience'] as $item ) : ?>
												<li><?php echo wp_kses( $item, $tags ); ?></li>
												<?php endforeach; ?>
											</ul>
										</li>
										<?php endif; ?>
									</ul>
								</div>

								<?php if ( $person['disclaimer'] ) : ?>
								<div class="font6 lh3">
									<?php echo wp_kses_post( $person['disclaimer'] ); ?>
								</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		
		<?php if(get_field('awards')['items']): ?>
		<div class="uk-child-width-expand@m uk-text-center uk-margin-large-top" uk-grid>
			<?php $y = 25; $e = 0; foreach(get_field('awards')['items'] as $item): ?>
			<div>
				<div uk-parallax="opacity: 0,1; y: <?php echo $y; ?>,0; end: 50vh + 50%; easing:<?php echo $e; ?>"><img src="<?php echo $item['icon']['url']; ?>" uk-svg /></div>
				<p uk-parallax="opacity: 0,1; end: 50vh + 50%; easing:<?php echo $e; ?>"><?php echo $item['text']; ?></p>
			</div>
			<?php $y = $y + 10; $e++; endforeach; ?>
		</div>
		
		<div class="font7 lh3 uk-margin-large-top uk-text-center" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 2600">
			<?php echo get_field('awards')['disclaimer']; ?>
		</div>
		<?php endif; ?>
		
	</div>
</div>


<!-- Default
================================================== -->
<div class="uk-section uk-section-default uk-section-large">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 300">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo get_field('body')['image']['url']; ?>" alt="<?php echo get_field('body')['image']['alt']; ?>" uk-cover />
				</div>
			</div>
			<div class="uk-width-expand@m">
				<h2 uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('body')['title']; ?></h2>
				<div uk-scrollspy="cls: uk-animation-fade; delay: 1200">
					<?php echo get_field('body')['text']; ?>
				</div>
			</div>
		</div>

	</div>
</div>


<?php if(get_field('gallery')['images']): ?>
<!-- Gallery
================================================== -->
<div class="uk-section uk-section-primary uk-preserve-color uk-text-contrast uk-text-center">
	<div class="uk-container">
		<h2 class="uk-margin-remove" uk-scrollspy="cls: uk-animation-slide-top-small; delay: 300"><?php echo get_field('gallery')['title']; ?></h2>
		<div class="uk-width-3-4@m uk-align-center uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 800">
			<?php echo get_field('gallery')['text']; ?>
		</div>
	</div>

	<div class="uk-position-relative uk-visible-toggle uk-margin carousel2" tabindex="-1" uk-slider="clsActivated: uk-transition-active; center:true">

		<div class="uk-slider-items uk-grid-small">
			<?php foreach(get_field('gallery')['images'] as $image): ?>
			<div class="uk-width-1-2@m">
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" uk-cover />
					
					<div class="caption uk-transition-slide-bottom">
						<p><?php echo $image['caption']; ?></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
			
			<?php foreach(get_field('gallery')['images'] as $image): ?>
			<div class="uk-width-1-2@m">
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" uk-cover />
					
					<div class="caption uk-transition-slide-bottom">
						<p><?php echo $image['caption']; ?></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>

		<div class="uk-text-center uk-light uk-margin">
			<a href uk-slidenav-previous uk-slider-item="previous"></a>
			   <a href uk-slidenav-next uk-slider-item="next"></a>
		   </div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			var slider = UIkit.slider('.uk-slider');
			
			slider.on('afterItemVisible', function() {
				var centeredItem = slider.slides[slider.index()];
				// Remove previously added class from previously centered item
				document.querySelector('.uk-slider-item.centered').classList.remove('centered');
				// Add class to the currently centered item
				centeredItem.classList.add('centered');
			});
		});
	</script>

</div>
<?php endif; ?>


<?php if(get_field('faqs')): ?>
<!-- Pattern
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png); background-attachment: fixed; min-height:940px;">
	<div class="uk-container">
		
		<div class="uk-width-3-4@m uk-align-center">
			<div class="uk-grid-divider" uk-grid>
				<div class="uk-width-auto@m">
					<h2 uk-scrollspy="cls: uk-animation-slide-left-small; delay: 300"><?php echo get_field('faqs')['title']; ?></h2>
				</div>
				<div class="uk-width-3-5@m">
					<div class="font12" uk-scrollspy="cls: uk-animation-fade; delay: 800">
						<?php echo get_field('faqs')['text']; ?>
					</div>
				</div>
			</div>
			
			<?php if(get_field('faqs')['items']): ?>
			<ul uk-accordion>
				<?php foreach(get_field('faqs')['items'] as $item): ?>
				<li>
					<a class="uk-accordion-title" href><?php echo $item['question']; ?></a>
					<div class="uk-accordion-content">
						<?php echo $item['answer']; ?>
					</div>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		
			<p class="uk-text-center uk-margin-large-top"><a href="<?php echo home_url(); ?>/contact/" class="uk-button uk-button-secondary">Contact Us</a></p>
		</div>

	</div>
</div>
<?php endif; ?>


<?php get_footer(); ?>
