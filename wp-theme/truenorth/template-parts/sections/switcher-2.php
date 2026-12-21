<?php
/**
 * Section: Switcher 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-primary uk-preserve-color uk-text-contrast">
	<div class="uk-container">
		<div class="uk-text-center"><?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?></div>
		<ul class="uk-subnav uk-flex-center uk-margin-large-top" uk-switcher="animation: uk-animation-fade"><?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
		<div class="uk-switcher uk-width-4-5@m uk-align-center">
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
				<div uk-grid>
					<div class="uk-width-1-4@m">
						<ul class="uk-tab-left" uk-tab="<?php dd_attr( 'uk_tab' ); ?>"><?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
					</div>
					<div class="uk-width-expand@m">
						<div id="<?php dd_attr( 'element_id' ); ?>" class="uk-switcher"><?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?><div><?php the_sub_field( 'text' ); ?></div><?php endwhile; ?></div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
			<div>
				<div uk-grid>
					<div class="uk-width-1-4@m">
						<ul class="uk-tab-left" uk-tab="connect: #tab-sec3; animation: uk-animation-fade"><?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?></ul>
					</div>
					<div class="uk-width-expand@m">
						<div id="tab-sec3" class="uk-switcher"><?php while ( have_rows( 'items_4' ) ) : the_row(); ?><div><?php the_sub_field( 'text' ); ?></div><?php endwhile; ?></div>
					</div>
				</div>
			</div>
		</div>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-margin-large-top uk-text-small"><?php dd_text( 'text' ); ?></p><?php endif; ?>
	</div>
</div>
