<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer uk-section uk-section-xsmall uk-section-primary uk-text-left@m uk-text-center">
	<div class="uk-container-alt">
		<div class="uk-flex-top" uk-grid>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="90" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>

			<div class="uk-width-auto@m">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<ul class="uk-navbar-nav">
							<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
						</ul>
					</div>
				</nav>

				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<ul class="uk-list uk-column-1-2@m uk-margin-remove">
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
				<div class="uk-text-small uk-margin">&copy; <span data-current-year><?php dd_text( 'text_2' ); ?></span> <?php dd_text( 'text_3' ); ?></div>
			</div>

			<div class="uk-width-expand@m uk-text-right@m">
				<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_5' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_6' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text_6' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_7' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text_7' ); ?></p><?php endif; ?>
				<p class="uk-margin-top">
					<a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener" uk-icon="icon: linkedin; ratio: 1.5" aria-label="LinkedIn"></a>
				</p>
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-link-reset" uk-scroll>
					<strong><?php dd_text( 'text_8' ); ?> &nbsp; &nbsp;<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" width="30" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?></strong>
				</a>
			</div>
		</div>
	</div>
</div>

<div id="offcanvas-nav" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close></button>
		<ul class="uk-nav uk-nav-default uk-margin-large-top">
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
		</ul>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
