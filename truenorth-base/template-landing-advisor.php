<?php 
/* Template Name: Landing Page - Advisor */ 

get_header('alt'); ?>


<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-small uk-position-relative uk-text-center uk-background-cover" style="background-image:url(<?php echo get_field('hero')['image']['url']; ?>);">
	<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			

	<div class="uk-container uk-position-relative">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-3-5@m">
				<div class="uk-display-inline-block uk-background-secondary uk-text-uppercase uk-text-contrast font8 w100 s3" style="padding:3px 15px 1px;"><?php echo get_field('hero')['sup_title']; ?></div>
				<h1 class="uk-margin-remove uk-text-contrast" style="text-shadow:0 0 50px rgba(0,0,0,0.4);"><?php echo get_field('hero')['title']; ?></h1>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-padding" style="border-radius:15px; background:rgba(246,246,246,.9); border:1px solid #707070;">
					<p class="uk-text-uppercase w600 uk-margin-remove-bottom"><?php echo get_field('hero')['form_title']; ?></p>
					<p class="font8 uk-margin-remove-top"><?php echo get_field('hero')['form_text']; ?></p>
					
					<?php if(get_field('hero')['form_shortcode']): echo do_shortcode(get_field('hero')['form_shortcode']); endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div class="uk-container uk-container-small">
		
		<?php if(get_field('content')['title']): ?>
		<h2 class="uk-text-primary uk-text-center uk-margin-large"><?php echo get_field('content')['title']; ?></h2>
		<?php endif; ?>
		
		<?php if(get_field('content')['items']): ?>
		<div class="uk-child-width-expand@m" uk-grid>
			<?php foreach(get_field('content')['items'] as $item): ?>
			<div>
				<div class="uk-text-uppercase w500 font12 uk-margin"><?php echo $item['title']; ?></div>
				<div class="font8 lh3">
					<?php echo $item['text']; ?>
				</div>
			</div>
			<?php endforeach; ?>
			
		</div>
		<?php endif; ?>

	</div>
</div>


<!-- Bottom
================================================== -->
<div class="uk-section uk-background-gray uk-text-contrast uk-text-center">
	<div class="uk-container uk-container-small">

		<?php if(get_field('benefits')['title']): ?><h2><?php echo get_field('benefits')['title']; ?></h2><?php endif; ?>
		
		<?php if(get_field('benefits')['items']): ?>
		<div class="uk-child-width-expand@m" uk-grid>
			<?php foreach(get_field('benefits')['items'] as $item): ?>
			<div>
				<img src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['icon']['alt']; ?>" style="height:80px;" />
				<p class="uk-width-3-4@m uk-align-center lh3"><?php echo $item['text']; ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<br />
		
		<?php if(get_field('benefits')['button']): ?>
		<p class="uk-text-center"><a href="<?php echo get_field('benefits')['button']['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_field('benefits')['button']['title']; ?></a></p>
		<?php endif; ?>
		
	</div>
</div>


<?php get_footer(); ?>