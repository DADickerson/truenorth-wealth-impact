<?php
/**
 * Section: Email Gate For The Guides
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="modal-download" class="uk-flex-top" uk-modal>
	<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical uk-text-primary guide-modal">
		<button class="uk-modal-close-default" type="button" uk-close></button>
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:28px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-small-top uk-margin-small-bottom"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
		</div>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" id="guide-form" class="uk-grid-small" uk-grid>
<?php dd_form_fields(); ?>
			<div class="uk-width-1-1"><input class="uk-input" type="email" name="email" placeholder="Email address" aria-label="Email address" required></div>
			<div class="uk-width-1-1"><button class="uk-button uk-button-secondary uk-width-1-1" type="submit">Unlock the Guides</button></div>
		</form>
	</div>
</div>
<script type="text/javascript">
(function () {
	var KEY = 'tn-guides-unlocked';
	var section = document.getElementById('guides');
	function isOpen() { try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; } }
	function unlock() {
		section.classList.add('is-unlocked');
		try { localStorage.setItem(KEY, '1'); } catch (e) {}
	}
	if (isOpen()) section.classList.add('is-unlocked');

	// While locked, clicking a guide opens the email form instead of the PDF
	section.addEventListener('click', function (e) {
		var link = e.target.closest('.guide-link');
		if (!link || section.classList.contains('is-unlocked')) return;
		e.preventDefault();
		UIkit.modal('#modal-download').show();
	});

	document.getElementById('guide-form').addEventListener('submit', function (e) {
		if (!this.getAttribute('action')) { e.preventDefault(); }
		unlock();
		UIkit.modal('#modal-download').hide();
		section.scrollIntoView({ behavior: "smooth" });
	});
})();
</script>
