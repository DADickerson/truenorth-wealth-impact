<?php
/**
 * Section: Banner
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-gray">
	<div class="uk-container">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 200"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="lh8" uk-scrollspy="cls: uk-animation-fade; delay: 200"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-fade; delay: 200">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.1" uk-cover><?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
