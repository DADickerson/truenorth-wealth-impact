<?php
/**
 * Section: Page Not Found
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-text-center">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
