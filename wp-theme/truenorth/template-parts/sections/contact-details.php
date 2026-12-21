<?php
/**
 * Section: Contact Details
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m uk-background-gray uk-flex uk-flex-middle uk-flex-center" style="background-image:url('<?php dd_image( 'background_image' ); ?>'); background-position:-55px 0; background-repeat:no-repeat; background-size:contain;">
				<div class="uk-padding uk-text-center font8 lh3">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<?php the_sub_field( 'text' ); ?>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<iframe src="<?php dd_url( 'embed_url' ); ?>" width="100%" height="450" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map to TrueNorth"></iframe>
			</div>
		</div>
	</div>
</div>
