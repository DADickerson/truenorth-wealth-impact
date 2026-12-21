<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container">
		
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="font7 lh3"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		
	</div>
</div>
