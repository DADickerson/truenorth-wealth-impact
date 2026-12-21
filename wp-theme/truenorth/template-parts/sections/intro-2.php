<?php
/**
 * Section: Intro 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		<div class="uk-grid-divider uk-flex-center uk-flex-middle" uk-grid>
			<div class="uk-width-1-3@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-right@m uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			</div>
			<div class="uk-width-1-2@m">
				<div class="lh8"><?php the_sub_field( 'text' ); ?></div>
			</div>
		</div>
	</div>
</div>
