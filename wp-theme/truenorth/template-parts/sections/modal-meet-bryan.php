<?php
/**
 * Section: Modal Meet Bryan
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="<?php dd_attr( 'element_id' ); ?>" class="uk-flex-top uk-modal-container" uk-modal>
	<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

		<button class="uk-modal-close-default" type="button" uk-close></button>

			<div class="meetings-iframe-container" data-src="<?php dd_attr( 'data_src' ); ?>"></div>
			<script type="text/javascript" src="https://static.hsappstatic.net/MeetingsEmbed/ex/MeetingsEmbedCode.js"></script>

	</div>
</div>
