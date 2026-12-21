<?php
/**
 * Section: Team
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-stone uk-text-contrast">
	<div class="uk-container">
		
		<div class="uk-child-width-1-2 uk-child-width-expand@m uk-grid-small team-grid" uk-grid>
			<div>
				<div class="uk-cover-container uk-transition-toggle uk-background-primary">
					<canvas width="300" height="300"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					<div class="uk-transition-fade uk-position-cover uk-overlay uk-overlay-default uk-text-stone uk-flex uk-flex-center uk-flex-middle">
						<span class="uk-transition-fade" uk-icon="icon: user; ratio: 2"></span>
					</div>
					<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" uk-toggle></a>
				</div>
				<p>
					<span class="w500"><?php dd_text( 'text' ); ?><sup>&reg;</sup><?php dd_text( 'text_2' ); ?><sup>&reg;</sup></span><br />
					<span class="font7"><?php dd_text( 'text_3' ); ?></span><br />
					<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-text font7" uk-toggle><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
				</p>

				<div id="modal-bryan" class="uk-flex-top uk-modal-container" uk-modal>
					<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

						<button class="uk-modal-close-default" type="button" uk-close></button>

						<div uk-grid>
							<div class="uk-width-1-4@m">
								<div class="uk-cover-container uk-background-primary">
									<canvas width="300" height="300"></canvas>
									<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" uk-cover><?php endif; ?>
								</div>
							</div>
							<div class="uk-width-expand@m">
								<h2 class="uk-margin-remove"><?php dd_text( 'text_4' ); ?><sup>&reg;</sup><?php dd_text( 'text_5' ); ?><sup>&reg;</sup></h2>
								<?php if ( get_sub_field( 'text_6' ) ) : ?><p class="uk-margin-remove-top"><?php dd_text( 'text_6' ); ?></p><?php endif; ?>

								<div class="font8">
									<?php the_sub_field( 'text_7' ); ?>

									<ul class="uk-list">
										<?php while ( have_rows( 'items' ) ) : the_row(); ?><li><strong><?php dd_text( 'text' ); ?></strong>
											<ul class="uk-list uk-list-square">
												<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><li><?php dd_text( 'item' ); ?></li><?php endwhile; ?>
												<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?><li><?php dd_text( 'text' ); ?><sup>&trade;</sup> <?php dd_text( 'text_2' ); ?></li><?php endwhile; ?>
												<?php while ( have_rows( 'sub_items_3' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
												<?php endwhile; ?>
											</ul>
										</li><?php endwhile; ?>

										<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><strong><?php dd_text( 'text' ); ?></strong>
											<ul class="uk-list uk-list-square">
												<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
												<?php endwhile; ?>
											</ul>
										</li><?php endwhile; ?>
									</ul>
								</div>

								<div class="font6 lh3">
									<?php the_sub_field( 'text_8' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div>
				<div class="uk-cover-container uk-transition-toggle uk-background-primary">
					<canvas width="300" height="300"></canvas>
					<?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" alt="<?php dd_alt( 'image_3' ); ?>" uk-cover><?php endif; ?>
					<div class="uk-transition-fade uk-position-cover uk-overlay uk-overlay-default uk-text-stone uk-flex uk-flex-center uk-flex-middle">
						<span class="uk-transition-fade" uk-icon="icon: user; ratio: 2"></span>
					</div>
					<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-position-cover" uk-toggle></a>
				</div>
				<p>
					<span class="w500"><?php dd_text( 'text_9' ); ?></span><br />
					<span class="font7"><?php dd_text( 'text_10' ); ?></span><br />
					<?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-button uk-button-text font7" uk-toggle><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?>
				</p>

				<div id="modal-troy" class="uk-flex-top uk-modal-container" uk-modal>
					<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

						<button class="uk-modal-close-default" type="button" uk-close></button>

						<div uk-grid>
							<div class="uk-width-1-4@m">
								<div class="uk-cover-container uk-background-primary">
									<canvas width="300" height="300"></canvas>
									<?php if ( get_sub_field( 'image_4' ) ) : ?><img src="<?php dd_image( 'image_4' ); ?>" alt="<?php dd_alt( 'image_4' ); ?>" uk-cover><?php endif; ?>
								</div>
							</div>
							<div class="uk-width-expand@m">
								<h2 class="uk-margin-remove"><?php dd_text( 'text_11' ); ?><sup>&reg;</sup></h2>
								<?php if ( get_sub_field( 'text_12' ) ) : ?><p class="uk-margin-remove-top"><?php dd_text( 'text_12' ); ?></p><?php endif; ?>

								<div class="font8">
									<?php the_sub_field( 'text_13' ); ?>

									<ul class="uk-list">
										<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><strong><?php dd_text( 'text' ); ?></strong>
											<ul class="uk-list uk-list-square">
												<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><li><?php dd_text( 'text' ); ?><sup>&trade;</sup> <?php dd_text( 'text_2' ); ?></li><?php endwhile; ?>
												<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?><li><?php dd_text( 'item' ); ?></li><?php endwhile; ?>
											</ul>
										</li><?php endwhile; ?>

										<?php while ( have_rows( 'items_4' ) ) : the_row(); ?><li><strong><?php dd_text( 'text' ); ?></strong>
											<ul class="uk-list uk-list-square">
												<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
												<?php endwhile; ?>
											</ul>
										</li><?php endwhile; ?>
									</ul>
								</div>

								<div class="font6 lh3">
									<?php the_sub_field( 'text_14' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?>
<div>
				<div class="<?php dd_attr( 'css_class' ); ?>">
					<canvas width="300" height="300"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					<div class="uk-transition-fade uk-position-cover uk-overlay uk-overlay-default uk-text-stone uk-flex uk-flex-center uk-flex-middle">
						<span class="uk-transition-fade" uk-icon="icon: user; ratio: 2"></span>
					</div>
					<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" uk-toggle></a>
				</div>
				<p>
					<span class="w500"><?php dd_text( 'text' ); ?></span><br />
					<span class="font7"><?php dd_text( 'text_2' ); ?></span><br />
					<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-text font7" uk-toggle><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
				</p>

				<div id="<?php dd_attr( 'element_id' ); ?>" class="uk-flex-top uk-modal-container" uk-modal>
					<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

						<button class="uk-modal-close-default" type="button" uk-close></button>

						<div uk-grid>
							<div class="uk-width-1-4@m">
								<div class="uk-cover-container uk-background-primary">
									<canvas width="300" height="300"></canvas>
									<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" uk-cover><?php endif; ?>
								</div>
							</div>
							<div class="uk-width-expand@m">
								<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
								<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-margin-remove-top"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>

								<div class="font8">
									<?php the_sub_field( 'text_4' ); ?>

									<ul class="uk-list uk-list-square">
										<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
										<?php endwhile; ?>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>


		<div class="uk-child-width-expand@m uk-text-center uk-margin-large-top" uk-grid>
			<div>
				<?php if ( get_sub_field( 'image_5' ) ) : ?><img src="<?php dd_image( 'image_5' ); ?>" uk-svg alt="<?php dd_alt( 'image_5' ); ?>"><?php endif; ?>
				<p><?php dd_text( 'text_15' ); ?><sup>&trade;</sup> <?php dd_text( 'text_16' ); ?></p>
			</div>
			<?php while ( have_rows( 'items_6' ) ) : the_row(); ?>
<div>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
