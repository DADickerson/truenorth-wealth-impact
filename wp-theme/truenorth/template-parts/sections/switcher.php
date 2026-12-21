<?php
/**
 * Section: Switcher
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-section-large uk-preserve-color uk-text-contrast">
	<div class="uk-container">
		<div class="uk-text-center uk-width-3-4@m uk-align-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
		</div>
		<ul class="uk-subnav uk-flex-center" uk-switcher="animation: uk-animation-fade"><?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
		<div class="uk-switcher uk-margin">
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
				<div class="uk-flex-middle" uk-grid>
					<div class="uk-width-1-2@m">
						<div class="uk-cover-container">
							<canvas width="600" height="325"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.08" uk-cover><?php endif; ?>
						</div>
					</div>
					<div class="uk-width-expand@m uk-position-relative">
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
