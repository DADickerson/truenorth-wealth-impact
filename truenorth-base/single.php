<?php get_header(); ?>


<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:300; ratio:1200:300" style="margin-bottom:100px;">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero')['url']; ?>" alt="<?php the_title(); ?>" uk-cover>
		</li>
	</ul>
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/icon-green.png" class="uk-position-bottom-center" style="width:250px; bottom:-125px;" />
</div>

<!-- Body
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-large">
		
		<div class="uk-grid-divider" uk-grid>
			<div class="uk-width-3-4@s">
	
				<?php if (have_posts()): while (have_posts()) : the_post(); ?>
	
				<!-- article -->
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
					<div class="uk-text-uppercase"><?php the_category(', '); ?></div>
					<h1 class="uk-text-primary uk-margin-remove"><?php the_title(); ?></h1>
					<div class="uk-text-uppercase uk-margin-bottom"><?php the_time('F j, Y'); ?></div>
					
					<?php the_content(); // Dynamic Content ?>
	
					<?php edit_post_link(); ?>
	
				</article>
				<!-- /article -->
	
				<?php endwhile; ?>
	
				<?php else: ?>
	
					<!-- article -->
					<article>
	
						<h1><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h1>
	
					</article>
					<!-- /article -->
	
				<?php endif; ?>
	
			</div>
			
			<div class="uk-width-expand@m">
				<?php get_sidebar(); ?>
			</div>
		</div>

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