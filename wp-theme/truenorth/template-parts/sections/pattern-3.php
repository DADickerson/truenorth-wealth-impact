<?php
/**
 * Section: Pattern 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		
		<div class="uk-width-3-4@m uk-align-center">
			<div class="uk-grid-divider" uk-grid>
				<div class="uk-width-auto@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				</div>
				<div class="uk-width-3-5@m">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="font12"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
			</div>
	
			<ul uk-accordion>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?><li class="uk-open">
					<a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
					<div class="uk-accordion-content">
						<?php the_sub_field( 'text_2' ); ?>
					</div>
				</li><?php endwhile; ?>
				<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li>
					<a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
					<div class="uk-accordion-content">
						<?php the_sub_field( 'text_2' ); ?>
					</div>
				</li>
				<?php endwhile; ?>
			</ul>
	
	
			<p class="uk-text-center uk-margin-large-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>

	</div>
</div>
