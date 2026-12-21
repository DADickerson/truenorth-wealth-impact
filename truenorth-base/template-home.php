<?php 
/* Template Name: Homepage */ 

get_header(); ?>


<!-- Hero
================================================== -->
<div class="hero uk-position-relative" uk-slideshow="min-height:450; ratio:1200:550">
   
	<ul id="top" class="uk-slideshow-items">
		<li>
			<video src="<?php echo get_field('hero')['video']['url']; ?>" autoplay loop muted playsinline uk-cover></video>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" class="uk-position-center-left star" />

			<div class="uk-position-center uk-text-contrast uk-width-1-1">
				<div class="uk-flex-middle">
					<div class="uk-margin-large-top uk-text-center">
						<p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php echo get_field('hero')['sup_title']; ?></p>
						<h1 class="uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php echo get_field('hero')['title']; ?></h1>
						<p class="uk-width-2-3@m uk-align-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"></p>
						<p><a href="<?php echo get_field('hero')['button']['url']; ?>" class="uk-button uk-button-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800"><?php echo get_field('hero')['button']['title']; ?></a></p>
					</div>
				</div>
			</div>
		</li>
	</ul>

</div>

<!-- Body
================================================== -->
<div class="uk-section uk-section-large">
	<div class="uk-container">

		<h2 class="uk-text-center uk-width-4-5@m uk-align-center lh18" id="fade-in-text">
			<?php
			$text = get_field('intro'); // Get the text from the ACF field
			$words = explode(' ', $text); // Split the text into an array of words
			
			$wrapped_words = array_map(function($word) {
				return '<span class="fade-word">' . $word . '</span>';
			}, $words); // Wrap each word in a span tag
			
			$wrapped_text = implode(' ', $wrapped_words); // Join the words back into a single string
			
			echo $wrapped_text; // Output the wrapped text
			?>
		</h2>
		
		<script>
			document.addEventListener("DOMContentLoaded", function() {
				var words = document.querySelectorAll("#fade-in-text .fade-word");
				words.forEach((word, index) => {
					let delay = index * 500; // Delay in milliseconds
					let yOffsetStart = 3 + (index * 3); // Starting Y offset, increases with each word
					let yOffsetEnd = 0; // Ending Y offset
		
					word.setAttribute("uk-parallax", `opacity: 0,1; y: ${yOffsetStart},${yOffsetEnd}; end: 30vh + 50%; delay: ${delay};`);
				});
			});
		</script>
		<style>
			.fade-word { display:inline-block; }
		</style>

	</div>
</div>

<!-- Pattern
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/bg-pattern.jpg);">
	<div class="uk-container">

		<div class="uk-text-center">
			<h2 uk-parallax="opacity: 0,1; y: -10,0; end: 50vh + 50%;"><?php echo get_field('body')['title']; ?></h2>
			<div class="callout" uk-parallax="opacity: 0,1; y: -15,0; end: 50vh + 50%;"><?php echo get_field('body')['call_out']; ?></div>

			<div class="uk-width-2-3@m uk-align-center" uk-parallax="opacity: 0,1; end: 50vh + 50%;">
				<?php echo get_field('body')['text']; ?>
			</div>

		</div>

	</div>
</div>

<!-- Grid of Three
================================================== -->
<div class="uk-section uk-section-default uk-section-large">
	<div class="uk-container">
		
		<h2 class="uk-text-center" uk-parallax="opacity: 0,1; end: 60vh + 100%;"><?php echo get_field('process')['title']; ?></h2>
		
		<?php if(get_field('process')['items']): $i=1; $offset=0; ?>
		<div class="uk-child-width-expand@m uk-flex-middle uk-text-center uk-margin-large-top" uk-grid>
			<?php foreach(get_field('process')['items'] as $item): ?>
			<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo 500+$offset; ?>">
				<div><img src="<?php echo $item['icon']['url']; ?>" uk-svg /></div>
				<p class="uk-text-large"><?php echo $iem['title']; ?></p>
				<p><?php echo $item['text']; ?></p>
			</div>
			<?php if($i==1 OR $i==2): ?>
			<div class="uk-width-auto@m uk-text-center">
				<span class="uk-visible@m"uk-icon="icon: arrow-right; ratio: 1.5" uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $offset+700; ?>"></span>
				<span class="uk-hidden@m" uk-icon="icon: arrow-down; ratio: 1.5" uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $offset+700; ?>"></span>
			</div>
			<?php endif; ?>
			<?php $i++; $offset=$offset+500; endforeach; ?>
		</div>
		<?php endif; ?>
		
		<div class="uk-text-center uk-margin-large-top" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 2000">
			<p uk-parallax="opacity: 0,1; end: 60vh + 100%;"><a href="<?php echo get_field('process')['button']['url']; ?>" class="uk-button uk-button-gray"><?php echo get_field('process')['button']['title']; ?></a></p>

		</div>
		
	</div>
</div>

<!-- Switcher
================================================== -->
<div class="uk-section uk-section-primary uk-section-large uk-preserve-color uk-text-contrast">
	<div class="uk-container">

		<div class="uk-text-center uk-width-3-4@m uk-align-center">
			<h2 uk-parallax="opacity: 0,1; y: -15,0; end: 50vh + 50%;"><?php echo get_field('services')['title']; ?></h2>
			<div uk-parallax="opacity: 0,1; y: -25,0; end: 50vh + 50%;">
				<?php echo get_field('services')['text']; ?>
			</div>
		</div>
		
		<?php if(get_field('services')['items']): ?>
		<ul class="uk-subnav uk-flex-center" uk-parallax="opacity: 0,1; end: 50vh + 50%;" uk-switcher="animation: uk-animation-fade">
			<?php foreach(get_field('services')['items'] as $item): ?>
			<li><a href="#"><?php echo $item['title']; ?></a></li>
			<?php endforeach; ?>
		</ul>

		<div class="uk-switcher uk-margin" uk-parallax="opacity: 0,1; end: 50vh + 50%;">
			<?php foreach(get_field('services')['items'] as $item): ?>
			<div>
				<div class="uk-flex-middle" uk-grid>
					<div class="uk-width-1-2@m">
						<div class="uk-cover-container">
							<canvas width="600" height="325"></canvas>
							<img src="<?php echo $item['image']['sizes']['large']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
						</div>
					</div>
					<div class="uk-width-expand@m uk-position-relative">
						<?php echo $item['text']; ?>
						<p><a href="<?php echo $item['button']['url']; ?>" class="uk-button uk-button-secondary"><?php echo $item['button']['title']; ?></a></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

	</div>
</div>


<?php
$args = array(
	'posts_per_page' => 5,
	'orderby'        => 'date',   
);

// Create a new WP_Query instance
$posts_query = new WP_Query($args);

// Start the loop
if ($posts_query->have_posts()): ?>
<!-- Pattern
================================================== -->
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div style="padding-left:25%;">

		<div class="uk-grid-divider" uk-grid>
			<div class="uk-width-1-3@m">
				<h2>The latest from TrueNorth</h2>
			</div>
			<div class="uk-width-1-3@m">
				<p class="font12 uk-padding-small">Your go-to for news, insights and happenings.</p>
			</div>
		</div>

		<div class="uk-margin carousel1" uk-slider>
			<div class="uk-position-relative">
				
				<!-- Move arrows to bottom right -->
				<div class="uk-slider-arrows">
					<a href uk-slidenav-previous uk-slider-item="previous"></a>
					<a href uk-slidenav-next uk-slider-item="next"></a>
				</div>
		
				<div class="uk-slider-container">
					<div class="uk-slider-items uk-grid">
						<?php while ($posts_query->have_posts()): $posts_query->the_post(); ?>
						<div class="uk-width-3-5@m uk-width-5-6">
							<?php
							$thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
							if ($thumbnail_url) {
								echo '<div class="uk-cover-container">';
								echo '<canvas width="600" height="400"></canvas>';
								echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . get_the_title() . '" uk-cover />';
								echo '<a href="' . get_permalink() . '" class="uk-position-cover"></a>';
								echo '</div>';
							}
							?>
							
							<div class="details uk-margin-top" uk-grid>
								<div class="uk-width-expand@m">
									<h3 class="uk-margin-remove"><?php the_title(); ?></h3>
									<p class="uk-margin-small-top"><?php the_excerpt(); ?></p>
								</div>
								<div class="uk-width-auto@m">
									<a href="<?php the_permalink(); ?>" class="uk-button uk-button-secondary">Read More</a>
								</div>
							</div>
						</div>
						<?php endwhile; ?>
					</div>
				</div>
		
			</div>
		</div>
		<style>
			.uk-slider-arrows {
				position: absolute;
				bottom: 50px;
				right: 50px;
				display: flex;
				gap: 10px; /* Space between arrows */
				z-index: 9999;
			}
		</style>

	</div>
</div>
<?php wp_reset_postdata(); endif; ?>


<!-- Scroll
================================================== -->
<div id="scroll-block" style="min-height: 200vh">
	<div class="uk-background-primary uk-text-contrast uk-text-center uk-background-cover" style="background-image:url(<?php echo get_field('outro')['background']['url']; ?>);" uk-height-viewport uk-sticky="end: #scroll-block">
		<div uk-parallax="target: #scroll-block; y: 55vh, 45vh;">

			<div class="uk-position-center uk-width-1-1" uk-parallax="target: #scroll-block; start: 100vh; end: 100% + 100vh - 150vh; opacity: 0,1 20%,1 80%,0">
				<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" style="width:50px;" />
				<h2 class="uk-width-4-5@m uk-width-5-6 uk-align-center"><?php echo get_field('outro')['items'][0]['text']; ?></h2>
			</div>
			
			<div class="uk-position-center uk-width-1-1" uk-parallax="target: #scroll-block; start: 150vh; end: 100% + 100vh - 200vh; opacity: 0,1 20%,1 80%,1">
				<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" style="width:50px;" />
				<h2 class="uk-width-4-5@m uk-width-5-6 uk-align-center"><?php echo get_field('outro')['items'][1]['text']; ?></h2>
			</div>
			
		</div>
	</div>
</div>

<?php get_footer(); ?>