<?php
/**
 * Section: Story
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
		<?php the_sub_field( 'text' ); ?>
		<div class="uk-cover-container uk-margin">
			<canvas width="1200" height="600"></canvas>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.15" uk-cover><?php endif; ?>
		</div>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-h2"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-meta"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		<?php the_sub_field( 'text_3' ); ?>
	</div>
</div>
