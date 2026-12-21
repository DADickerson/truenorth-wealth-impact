<?php
/**
 * Section: Pattern
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<div class="callout" uk-scrollspy="cls: uk-animation-fade; delay: 300"><?php dd_text( 'text' ); ?></div>
			<div class="uk-width-2-3@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 500">
				<?php the_sub_field( 'text_2' ); ?>
			</div>
		</div>
	</div>
</div>
