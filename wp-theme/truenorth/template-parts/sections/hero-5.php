<?php
/**
 * Section: Hero 5
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-section uk-section-primary uk-section-xsmall uk-text-center uk-background-cover uk-preserve-color uk-text-contrast" data-parallax="0.15" style="background-image:url(<?php dd_image( 'background_image' ); ?>);">		
	<div class="uk-container">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-expand@m" uk-lightbox>
				<div class="uk-inline-clip uk-transition-toggle uk-light" tabindex="0">
					<video src="<?php dd_url( 'video_url' ); ?>" width="1800" height="1200" loop muted playsinline uk-video="autoplay: inview"></video>
					<div class="uk-position-cover uk-transition-fade uk-flex uk-flex-center uk-flex-middle uk-text-center" style="background:rgba(0,0,0,0.3);"><div>
						<span uk-icon="icon: play-circle; ratio: 5"></span>
						<br />
						<?php dd_text( 'text' ); ?>
					</div></div>
					<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover"></a>
				</div>
			</div>
			
			<div class="uk-width-2-5@m uk-flex-first@m">
				<div class="uk-text-center uk-margin-small"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:32px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
				<div class="uk-text-uppercase uk-text-contrast w100 s3"><?php dd_text( 'text_2' ); ?></div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small uk-text-contrast" style="text-shadow:0 0 50px rgba(0,0,0,0.4);"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
				<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
		</div>
	</div>
</div>
