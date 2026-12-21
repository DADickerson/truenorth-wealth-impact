<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container uk-container-small uk-text-center">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center lh18" uk-scrollspy="cls: uk-animation-fade; delay: 500">
			<?php dd_text( 'heading' ); ?>
		</h2><?php endif; ?>
		
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-3-4@m uk-align-center font8" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-width-3-4@m uk-align-center font8" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1000"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		
		<div class="uk-flex-center uk-child-width-1-3@m uk-flex-center" id="schedule" uk-grid>
			<div>
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200">
					<canvas width="300" height="300"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" uk-toggle></a>
				</div>
				<div class="w500 uk-margin-top"><?php dd_text( 'text_3' ); ?><sup>®</sup><?php dd_text( 'text_4' ); ?><sup>®</sup></div>
				<div class="font8 lh2"><?php dd_text( 'text_5' ); ?></div>
				<p uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" uk-toggle><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
			<div>
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-fade; delay: 1200">
					<canvas width="300" height="300"></canvas>
					<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" uk-cover alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
					<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-position-cover" uk-toggle></a>
				</div>
				<div class="w500 uk-margin-top"><?php dd_text( 'text_6' ); ?><sup>®</sup></div>
				<div class="font8 lh2"><?php dd_text( 'text_7' ); ?></div>
				<p uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200"><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-button uk-button-primary" uk-toggle><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
			</div>
		</div>
		
		<?php if ( get_sub_field( 'text_8' ) ) : ?><p class="font8" uk-scrollspy="cls: uk-animation-fade; delay: 1500"><?php dd_text( 'text_8' ); ?></p><?php endif; ?>
		
		<?php if ( get_sub_field( 'text_9' ) ) : ?><p class="uk-width-3-4@m uk-align-center font8 uk-text-italic" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1600"><?php dd_text( 'text_9' ); ?></p><?php endif; ?>
		
	</div>
</div>
