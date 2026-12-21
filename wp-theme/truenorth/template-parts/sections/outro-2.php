<?php
/**
 * Section: Outro 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		<div class="uk-text-center uk-width-3-4@m uk-align-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
		</div>
	</div>
</div>
