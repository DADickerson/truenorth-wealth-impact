<?php
/**
 * Section: Header
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="header uk-section uk-section-xsmall uk-section-default" id="top">
	<div class="uk-container uk-position-relative">
		<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="logo"><?php endif; ?></a>
	</div>
</div>
