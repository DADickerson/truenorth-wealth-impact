<?php
/**
 * Section: Gallery
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-preserve-color uk-text-contrast uk-text-center">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-3-4@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
	</div>

	<div class="uk-position-relative uk-visible-toggle uk-margin carousel2" tabindex="-1" uk-slider="clsActivated: uk-transition-active; center:true">

		<div class="uk-slider-items uk-grid-small">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-width-1-2@m">
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					
					<div class="caption uk-transition-slide-bottom">
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>
			</div>

			<?php endwhile; ?>
		</div>

		<div class="uk-text-center uk-light uk-margin">
			<a href uk-slidenav-previous uk-slider-item="previous"></a>
			   <a href uk-slidenav-next uk-slider-item="next"></a>
		   </div>
	</div>

	<?php the_sub_field( 'text_2' ); ?>
</div>
