<?php
/**
 * Section: Download
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default" style="padding-top:50px;">
	<div class="uk-container">
		
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-center uk-margin-large-bottom"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		
		<div class="uk-grid-match uk-child-width-1-2@m" uk-grid uk-height-match="target: > div > .uk-flex">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-flex uk-flex-column uk-flex-between">
				<div class="uk-flex uk-flex-column uk-flex-left">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 200"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<ul class="uk-list uk-list-square uk-margin-small-top" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500">
						<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
						<?php endwhile; ?>
					</ul>
					
					<div class="uk-margin-small">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800" target="_blank" rel="noopener"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					</div>
				</div>
			</div>

			<?php endwhile; ?>
		</div>
	</div>
</div>
<style>
	.uk-list a {
		padding-right: 5px; /* space between link and arrw */
	}
</style>
