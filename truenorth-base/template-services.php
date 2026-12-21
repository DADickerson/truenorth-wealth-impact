<?php 
/* Template Name: Services */ 

get_header(); ?>

<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/images/bg-scroll.jpg;" as="image">

<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:350; ratio:1200:350">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero')['image']['url']; ?>" alt="<?php echo get_field('hero')['image']['alt']; ?>" uk-cover>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-center-left star" />

			<div class="uk-position-center uk-text-center uk-text-contrast">
				<div class="uk-container">
					<p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('hero')['sup_title']; ?></p>
					<h1 class="uk-margin-remove-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('hero')['title']; ?></h1>
					<div class="uk-width-2-3@m uk-align-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800">
						<?php echo get_field('hero')['text']; ?>
					</div>
				</div>
			</div>
		</li>
	</ul>

</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div class="uk-container">

		<div class="uk-grid-divider uk-flex-center uk-flex-middle" uk-grid>
			<div class="uk-width-1-3@m">
				<h2 class="uk-text-right@m uk-text-center" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 300"><?php echo get_field('intro')['title']; ?></h2>
			</div>
			<div class="uk-width-1-2@m">
				&nbsp;
				<div class="lh8" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('intro')['text']; ?></div>
			</div>
		</div>

	</div>
</div>

<div id="scroll-block" style="min-height: 550vh">
	<div class="uk-background-primary uk-text-contrast uk-text-center uk-background-cover" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/bg-scroll.jpg;'); background-size:cover; background-position:bottom right; background-repeat:no-repeat;" uk-height-viewport uk-sticky="end: #scroll-block" uk-parallax="bgx:-1600,0; target: #scroll-block; start: 100%; end: 100%;">
		<div uk-parallax="target: #scroll-block; y: 55vh, 45vh;">
			
			<?php if(have_rows('process')): $i=1; $start = 50; $end = 150; $last = count(get_field('process')); while(have_rows('process')): the_row(); ?>
			<div class="uk-position-center uk-width-1-1" uk-parallax="target: #scroll-block; start: <?php echo $start; ?>vh; end: 100% + 100vh - <?php echo $end; ?>vh; opacity: 0,1 20%,1 80%,<?php if($i==$last): echo "1"; else: echo "0"; endif; ?>">
				<div class="uk-container uk-container-small">
					
					<?php if($i==1): ?>
					<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" width="40" />
					<?php endif; ?>
					
					<?php if(get_sub_field('sup_title')): ?><p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_sub_field('sup_title'); ?></p><?php endif; ?>
					<?php if(get_sub_field('title')): ?><h2 class="uk-margin-remove-top"><?php echo get_sub_field('title'); ?></h2><?php endif; ?>
					<?php if(get_sub_field('text')): ?><div class="uk-width-2-3@m uk-align-center"><?php echo get_sub_field('text'); ?></div><?php endif; ?>
					<?php if(get_sub_field('button')): ?><br />	<p><a href="<?php echo get_sub_field('button')['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_sub_field('button')['title']; ?></a></p><?php endif; ?>
				</div>
			</div>
			<?php $i++; $start = $start + 100; $end = $end + 100; endwhile; endif; ?>
			
		</div>
	</div>
</div>

<?php if(have_rows('services')): ?>
<!-- Switcher
================================================== -->
<div class="uk-section uk-section-large uk-section-primary uk-preserve-color uk-text-contrast">
	<div class="uk-container">

		<div class="uk-text-center">
			<h2 uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500">Learn More About Our Services</h2>
		</div>

		<ul class="uk-subnav uk-flex-center uk-margin-large-top" uk-switcher="animation: uk-animation-fade">
			<?php while(have_rows('services')): the_row(); ?>
			<li><a href="#"><?php echo get_sub_field('title'); ?></a></li>
			<?php endwhile; ?>
		</ul>

		<div class="uk-switcher uk-width-4-5@m uk-align-center">
			<?php $i=1; while(have_rows('services')): the_row(); ?>
			<div>
				<?php if(have_rows('sections')): ?>
				<div uk-grid>
					<div class="uk-width-1-4@m">
						<ul class="uk-tab-left" uk-tab="connect: #tab-sec<?php echo $i; ?>; animation: uk-animation-fade">
							<?php while(have_rows('sections')): the_row(); ?>
							<li><a href="#"><?php echo get_sub_field('title'); ?></a></li>
							<?php endwhile; ?>
						</ul>
					</div>
					<div class="uk-width-expand@m">
			
						<div id="tab-sec<?php echo $i; ?>" class="uk-switcher">
							<?php while(have_rows('sections')): the_row(); ?>
							<!--<?php echo get_sub_field('title'); ?>-->
							<div>
								<?php echo get_sub_field('text'); ?>
							</div>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>
			</div>
			<?php $i++; endwhile; ?>
		</div>

		<p class="uk-text-center uk-margin-large-top uk-text-small">TrueNorth does not provide tax, legal or accounting advice.</p>

	</div>
</div>
<?php endif; ?>


<!-- Pattern
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div class="uk-container">

		<div class="uk-text-center uk-width-3-4@m uk-align-center">
			<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('outro')['title']; ?></h2>

			<div uk-scrollspy="cls: uk-animation-fade; delay: 800">
				<?php echo get_field('outro')['text']; ?>
			</div>

			<p><a href="<?php echo get_field('outro')['button']['url']; ?>" class="uk-button uk-button-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php echo get_field('outro')['button']['title']; ?></a></p>
		</div>

	</div>
</div>


<?php get_footer(); ?>