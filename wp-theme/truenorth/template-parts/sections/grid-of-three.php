<?php
/**
 * Section: Grid Of Three
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-section-large">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-child-width-expand@m uk-flex-middle uk-text-center uk-margin-large-top" uk-grid>
			<div uk-scrollspy="cls: uk-animation-fade; delay: 500">
				<div><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<?php the_sub_field( 'text_2' ); ?>
			</div>
			<div class="uk-width-auto@m uk-text-center">
				<span class="uk-visible@m" uk-icon="icon: arrow-right; ratio: 1.5"></span>
				<span class="uk-hidden@m" uk-icon="icon: arrow-down; ratio: 1.5"></span>
			</div>
			<div uk-scrollspy="cls: uk-animation-fade; delay: 1000">
				<div><?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" uk-svg alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?></div>
				<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
				<?php the_sub_field( 'text_4' ); ?>
			</div>
			<div class="uk-width-auto@m uk-text-center">
				<span class="uk-visible@m" uk-icon="icon: arrow-right; ratio: 1.5"></span>
				<span class="uk-hidden@m" uk-icon="icon: arrow-down; ratio: 1.5"></span>
			</div>
			<div uk-scrollspy="cls: uk-animation-fade; delay: 1500">
				<div><?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" uk-svg alt="<?php dd_alt( 'image_3' ); ?>"><?php endif; ?></div>
				<?php if ( get_sub_field( 'text_5' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
				<?php the_sub_field( 'text_6' ); ?>
			</div>
		</div>
		<div class="uk-text-center uk-margin-large-top">
			<?php the_sub_field( 'text_7' ); ?>
		</div>
	</div>
</div>
