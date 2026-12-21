<?php
/**
 * Section: Hero 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-position-relative" uk-slideshow="min-height:300; ratio:1200:300">
   
	<ul id="top" class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" data-parallax="0.15" uk-cover><?php endif; ?>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" class="uk-position-center-left star" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
			<div class="uk-position-center">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-center uk-text-uppercase s4 uk-margin-remove" style="color: white;" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-margin-remove-top" style="color: white;" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			</div>
		</li><?php endwhile; ?>
	</ul>

</div>
