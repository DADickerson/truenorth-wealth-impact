<?php
/**
 * Section: Outro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-xlarge uk-background-primary uk-text-contrast uk-text-center uk-background-cover" data-parallax="0.15" style="background-image:url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="width:50px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-width-4-5@m uk-width-5-6 uk-align-center" uk-scrollspy="cls: uk-animation-fade"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-width-4-5@m uk-width-5-6 uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 400"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
