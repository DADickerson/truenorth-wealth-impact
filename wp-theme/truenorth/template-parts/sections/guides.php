<?php
/**
 * Section: Guides
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="guides" class="uk-section uk-section-large uk-background-gray uk-text-contrast guides-section">
	<div class="uk-container">

		<div class="uk-text-center uk-margin-medium-bottom" uk-scrollspy="cls: uk-animation-fade">
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:32px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			<div class="uk-text-uppercase uk-text-contrast w100 s3 uk-margin-small"><?php dd_text( 'text' ); ?></div>
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="font8 uk-width-2-3@m uk-align-center uk-margin-small-top"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		</div>

		<div class="uk-child-width-1-2@m uk-grid-large guides-grid" uk-grid uk-scrollspy="target: .guide-card; cls: uk-animation-slide-bottom-small; delay: 120">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="guide-group-title"><?php dd_text( 'text' ); ?></div>
				<div class="uk-child-width-1-2 uk-grid-small uk-grid-match" uk-grid>
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<div>
						<div class="guide-card">
							<a href="<?php dd_url( 'link_url' ); ?>" class="guide-cover guide-link" target="_blank" rel="noopener">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" loading="lazy"><?php endif; ?>
								<span class="guide-badge"><?php dd_text( 'text' ); ?></span>
								<span class="guide-lock" uk-icon="icon: lock; ratio: .8"></span>
							</a>
							<div class="guide-body">
								<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="guide-title"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
								<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="guide-desc"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
								<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-button uk-button-secondary uk-button-small guide-link guide-btn" target="_blank" rel="noopener"><?php while ( have_rows( 'inner_items' ) ) : the_row(); ?><span class="<?php dd_attr( 'css_class' ); ?>"><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span> <?php dd_text( 'text' ); ?></span><?php endwhile; ?></a>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
				</div>
			</div>
			<?php endwhile; ?>
		</div>

		<div class="uk-text-center uk-margin-large-top guides-cta">
			<p class="when-locked"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" uk-toggle><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			<p class="when-open guides-unlocked-note"><span uk-icon="icon: check"></span> <?php dd_text( 'text_3' ); ?></p>
		</div>

	</div>
</div>
