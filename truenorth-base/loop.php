<?php if (have_posts()): while (have_posts()) : the_post(); ?>
	
	<article id="post-<?php the_ID(); ?>" class="uk-margin-large">
		<div class="uk-flex-middle" uk-grid>
			<?php if ( has_post_thumbnail()) : ?>
			<div class="uk-width-2-5@m">
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'large'); ?>" alt="<?php the_title(); ?>" uk-cover />
					
					<a href="<?php the_permalink(); ?>" class="uk-position-cover"></a>
				</div>
			</div>
			<?php endif; ?>
		
			<div class="uk-width-1-2@m">
				<h2><?php the_title(); ?></h2>
		
				<p><?php alt_wp_excerpt('short_excerpt'); ?></p>
		
				<br />
		
				<p><a href="<?php the_permalink(); ?>" class="uk-button uk-button-text">Read More</a></p>
			</div>
		</div>
    </article>

<?php endwhile; ?>

<?php else: ?>

	<!-- article -->
	<article>
		<h2><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h2>
	</article>
	<!-- /article -->

<?php endif; ?>
