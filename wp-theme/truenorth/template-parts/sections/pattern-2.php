<?php
/**
 * Section: Pattern 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">

		<div class="uk-grid-divider uk-flex-center" uk-grid>
			<div class="uk-width-1-5@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			</div>
			<div class="uk-width-2-3@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="font12 w400"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<?php the_sub_field( 'text_2' ); ?>
				&nbsp;
			</div>
		</div>
		
	</div>
</div>
