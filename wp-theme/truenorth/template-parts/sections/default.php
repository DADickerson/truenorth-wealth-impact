<?php
/**
 * Section: Default
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-section-large">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.1" uk-cover><?php endif; ?>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div>
		</div>

	</div>
</div>
