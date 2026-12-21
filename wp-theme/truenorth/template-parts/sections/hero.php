<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-position-relative" uk-slideshow="min-height: 450; ratio: 1200:550">
	<ul class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<video data-parallax="0.15" src="<?php dd_url( 'video_url' ); ?>" poster="<?php dd_image( 'image' ); ?>" autoplay loop muted playsinline uk-cover></video>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>
			<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" class="uk-position-center-left star" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
			<div class="uk-position-center uk-text-contrast uk-width-1-1">
				<div class="uk-margin-large-top uk-text-center uk-padding-small">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>
		</li><?php endwhile; ?>
	</ul>
</div>
