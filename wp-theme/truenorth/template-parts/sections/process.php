<?php
/**
 * Section: Process
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-primary uk-text-contrast uk-background-cover process-section" data-parallax="0.12" style="background-image:url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container uk-container-small">
		<div class="uk-text-center uk-margin-medium-bottom"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="40" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="process-step" uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
			<div class="process-num"><?php dd_text( 'text' ); ?></div>
			<div>
				<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-uppercase s4 uk-margin-remove"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-top"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php the_sub_field( 'text_3' ); ?>
			</div>
		</div>
		<?php endwhile; ?>
		<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div class="process-step" uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
			<div class="process-num"><?php dd_text( 'text' ); ?></div>
			<div>
				<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-uppercase s4 uk-margin-remove"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-top"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php the_sub_field( 'text_3' ); ?>
			</div>
		</div>
		<?php endwhile; ?>
	</div>
</div>
