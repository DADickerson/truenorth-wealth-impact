<?php
/**
 * Section: Stories
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large">
	<div class="uk-container">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-margin-large">
			<div class="uk-flex-middle" uk-grid>
				<div class="uk-width-2-5@m">
					<div class="uk-cover-container">
						<canvas width="600" height="400"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Read story"></a>
					</div>
				</div>
				<div class="uk-width-expand@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-small"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<?php the_sub_field( 'text' ); ?>
				</div>
			</div>
		</div>
		<?php endwhile; ?>
	</div>
</div>
