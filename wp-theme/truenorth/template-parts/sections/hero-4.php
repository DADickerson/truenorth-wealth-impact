<?php
/**
 * Section: Hero 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero contact-hero uk-position-relative uk-background-cover" data-parallax="0.15" style="background-image:url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container uk-container-small">
		<div class="form-box uk-padding uk-text-contrast">
			<div uk-grid>
				<div class="uk-width-3-5@m">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-uppercase s4 uk-margin-remove"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				</div>
				<div class="uk-width-expand@m">
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="contact-form uk-grid-small" uk-grid>
<?php dd_form_fields(); ?>
						<div class="uk-width-1-1"><input class="uk-input" type="text" name="name" placeholder="Name" aria-label="Name" required></div>
						<div class="uk-width-1-1"><input class="uk-input" type="email" name="email" placeholder="Email" aria-label="Email" required></div>
						<div class="uk-width-1-1"><input class="uk-input" type="tel" name="phone" placeholder="Phone" aria-label="Phone"></div>
						<div class="uk-width-1-1"><textarea class="uk-textarea" name="message" rows="3" placeholder="Message" aria-label="Message"></textarea></div>
						<div class="uk-width-1-1"><button class="uk-button uk-button-secondary" type="submit">Send</button></div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
