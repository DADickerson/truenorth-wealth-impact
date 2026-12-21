<?php
/**
 * Section: Signup
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		<div class="uk-text-center uk-align-center uk-width-2-3@m">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="uk-grid-small uk-flex-center" uk-grid>
<?php dd_form_fields(); ?>
				<div class="uk-width-expand@s"><input class="uk-input" type="email" name="email" placeholder="Email address" aria-label="Email address" required></div>
				<div class="uk-width-auto@s"><button class="uk-button uk-button-secondary" type="submit">Subscribe</button></div>
			</form>
		</div>
	</div>
</div>
