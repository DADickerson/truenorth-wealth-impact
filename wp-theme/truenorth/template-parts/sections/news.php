<?php
/**
 * Section: News
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover latest-news" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="latest-news-inner">
		<div class="uk-grid-divider" uk-grid>
			<div class="uk-width-1-3@m"><?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?></div>
			<div class="uk-width-1-3@m"><?php if ( get_sub_field( 'text' ) ) : ?><p class="font12 uk-padding-small"><?php dd_text( 'text' ); ?></p><?php endif; ?></div>
		</div>
		<div class="uk-margin carousel1" uk-slider>
			<div class="uk-position-relative">
				<div class="uk-slider-container">
					<div class="uk-slider-items uk-grid">
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-width-3-5@m uk-width-5-6">
							<div class="uk-cover-container">
								<canvas width="600" height="400"></canvas>
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
								<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Read story"></a>
							</div>
							<div class="details uk-margin-top" uk-grid>
								<div class="uk-width-expand@m">
									<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
									<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-small-top"><?php dd_text( 'text' ); ?></p><?php endif; ?>
								</div>
								<div class="uk-width-auto@m">
									<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
								</div>
							</div>
						</div>
						<?php endwhile; ?>
					</div>
				</div>
				<div class="slider-arrows">
					<a href="<?php dd_url( 'link_url' ); ?>" uk-slidenav-previous uk-slider-item="previous" aria-label="Previous"></a>
					<a href="<?php dd_url( 'link_url_2' ); ?>" uk-slidenav-next uk-slider-item="next" aria-label="Next"></a>
				</div>
			</div>
		</div>
	</div>
</div>
