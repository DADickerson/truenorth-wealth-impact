<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-position-relative" uk-slideshow="min-height:350; ratio:1200:350">
   
	<ul id="top" class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.15" uk-cover><?php endif; ?>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" class="uk-position-center-left star" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
			
			<div class="uk-position-center uk-text-center uk-text-contrast">
				<div class="uk-container">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-remove-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-2-3@m uk-align-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
			</div>
		</li><?php endwhile; ?>
	</ul>

</div>
