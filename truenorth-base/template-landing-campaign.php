<?php 
/* Template Name: Landing Page - Campaign */ 

get_header('alt'); ?>


<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-primary uk-section-xsmall uk-text-center uk-background-cover uk-preserve-color uk-text-contrast" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/bg-stars2.jpg);">		
	<div class="uk-container">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-expand@m" uk-lightbox>
				<div class="uk-inline-clip uk-transition-toggle uk-light" tabindex="0">
					<video src="<?php echo get_template_directory_uri(); ?>/images/brand-video.mp4" width="1800" height="1200" loop muted playsinline uk-video="autoplay: inview"></video>
					<div class="uk-position-cover uk-transition-fade uk-flex uk-flex-center uk-flex-middle uk-text-center" style="background:rgba(0,0,0,0.3);"><div>
						<span uk-icon="icon: play-circle; ratio: 5"></span>
						<br />
						Watch Video
					</div></div>
					<a href="<?php echo get_template_directory_uri(); ?>/images/brand-video.mp4" class="uk-position-cover"></a>
				</div>
			</div>
			
			<div class="uk-width-2-5@m uk-flex-first@m">
				<div class="uk-text-center uk-margin-small"><img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" style="height:32px;" /></div>
				<div class="uk-text-uppercase uk-text-contrast w100 s3">Let Your Purpose</div>
				<h1 class="uk-margin-small uk-text-contrast" style="text-shadow:0 0 50px rgba(0,0,0,0.4);">direct your<br />financial plan</h1>
				<p><a href="#schedule" class="uk-button uk-button-secondary" uk-scroll>Schedule a Meeting</a></p>
			</div>
		</div>
	</div>
</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/section-background.png);">
	<div class="uk-container uk-container-small uk-text-center">
		<h2 class="uk-text-center lh18" uk-scrollspy="cls: uk-animation-fade; delay: 500">
			At TrueNorth, we look beyond the numbers.
		</h2>
		
		<p class="uk-width-3-4@m uk-align-center font8" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 800">We believe wealth management should take everything into account - your legacy, your family, your values. Whether you’re thinking about retirement, looking ahead or just need a guide, we’re here. Welcome to a different kind of wealth management.</p>
		
		<p class="uk-width-3-4@m uk-align-center font8" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1000"><strong>Schedule a meeting with Bryan or Troy today.</strong></p>
		
		<div class="uk-flex-center uk-child-width-1-3@m uk-flex-center" id="schedule" uk-grid>
			<div>
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200">
					<canvas width="300" height="300"></canvas>
					<img src="https://findtruenorth.com/wp-content/uploads/2025/05/bryanvowels_400x400_360.jpg" uk-cover />
					<a href="#modal-meet-bryan" class="uk-position-cover" uk-toggle></a>
				</div>
				<div class="w500 uk-margin-top">Bryan Vowels, CFP<sup>®</sup>, CFA<sup>®</sup></div>
				<div class="font8 lh2">Financial Guide<br>Founding Partner, CEO</div>
				<p uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200"><a href="#modal-meet-bryan" class="uk-button uk-button-primary" uk-toggle>Schedule</a></p>
			</div>
			<div>
				<div class="uk-cover-container" uk-scrollspy="cls: uk-animation-fade; delay: 1200">
					<canvas width="300" height="300"></canvas>
					<img src="https://findtruenorth.com/wp-content/uploads/2025/05/troystovern_400x400_360.jpg" uk-cover />
					<a href="#modal-meet-troy" class="uk-position-cover" uk-toggle></a>
				</div>
				<div class="w500 uk-margin-top">Troy Stovern, CFP<sup>®</sup></div>
				<div class="font8 lh2">Financial Guide<br>Founding Partner, COO</div>
				<p uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1200"><a href="#modal-meet-troy" class="uk-button uk-button-primary" uk-toggle>Schedule</a></p>
			</div>
		</div>
		
		<p class="font8" uk-scrollspy="cls: uk-animation-fade; delay: 1500">Or call us at 417-434-9400 to schedule a meeting.</p>
		
		<p class="uk-width-3-4@m uk-align-center font8 uk-text-italic" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1600">Our complimentary <strong>Meet Your Guide</strong> meeting is an opportunity to determine whether we’re the right guide for you and to answer your questions.</p>
		
	</div>
</div>


<div id="modal-meet-bryan" class="uk-flex-top uk-modal-container" uk-modal>
	<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

		<button class="uk-modal-close-default" type="button" uk-close></button>

		<!-- Start of Meetings Embed Script -->
			<div class="meetings-iframe-container" data-src="https://meetings.hubspot.com/frankel-media/meet-with-bryan?embed=true"></div>
			<script type="text/javascript" src="https://static.hsappstatic.net/MeetingsEmbed/ex/MeetingsEmbedCode.js"></script>
		  <!-- End of Meetings Embed Script -->

	</div>
</div>

<div id="modal-meet-troy" class="uk-flex-top uk-modal-container" uk-modal>
	<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">

	<button class="uk-modal-close-default" type="button" uk-close></button>
	
		<!-- Start of Meetings Embed Script -->
			<div class="meetings-iframe-container" data-src="https://meetings.hubspot.com/frankel-media/meet-with-troy?embed=true"></div>
			<script type="text/javascript" src="https://static.hsappstatic.net/MeetingsEmbed/ex/MeetingsEmbedCode.js"></script>
		  <!-- End of Meetings Embed Script -->
	</div>
</div>


<!-- Bottom
================================================== -->
<div class="uk-section uk-section-large uk-background-gray uk-text-contrast">
	<div class="uk-container">
		
		<div class="uk-child-width-expand@m uk-flex-middle uk-grid-large" uk-grid>
			<div>
				<div class="uk-flex uk-flex-middle uk-flex-center" style="padding-bottom:25px;">
					<div style="width:150px; height:200px; border:1px solid #aaa; background:#fff; margin-top:-50px; margin-right:-25px; overflow:hidden;">
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-prep.png" alt="Image 1" style="width:100%; height:100%; object-fit:cover;">
					</div>
					<div style="width:150px; height:200px; border:1px solid #aaa; background:#fff; margin-bottom:-50px; overflow:hidden;">
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-invest.png" alt="Image 2" style="width:100%; height:100%; object-fit:cover;">
					</div>
					<div style="width:150px; height:200px; border:1px solid #aaa; background:#fff; margin-top:-50px; margin-left:-25px; overflow:hidden;">
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-business.png" alt="Image 3" style="width:100%; height:100%; object-fit:cover;">
					</div>
					<div style="width:150px; height:200px; border:1px solid #aaa; background:#fff; margin-bottom:-50px; margin-left:-25px; overflow:hidden;">
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-give.png" alt="Image 4" style="width:100%; height:100%; object-fit:cover;">
					</div>
				</div>

			</div>
			<div>
				<div class="uk-text-center uk-margin">
					<img src="<?php echo get_template_directory_uri(); ?>/images/truenorth-star.png" style="height:32px;" />
					<div class="uk-text-uppercase uk-text-contrast w100 s3 uk-margin-small">We Know You Have Questions.</div>
					<h2 class="uk-margin-remove">Think of us as a resource.</h2>
				</div>
				<div class="uk-width-4-5@m uk-text-center uk-align-center">
					<p class="font8">We’ve brought together some of the collective wisdom that has helped so many of our clients. We invite you to explore it here.</p>
					<p><a href="#modal-download" class="uk-button uk-button-contrast" uk-toggle>Click to View</a></p>
					
				</div>
			</div>
		</div>
		
	</div>
</div>


<div id="modal-download" class="uk-modal-container uk-flex-top" uk-modal>
	<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical uk-text-primary" style="background:rgba(255,255,255,.85); border-radius:15px;">
		<button class="uk-modal-close-default" type="button" uk-close></button>
		
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<p class="uk-text-large">Submit your email to access guides on common financial planning questions for families and business owners.</p>
			</div>
			<div class="uk-width-expand@m">
				<?php echo do_shortcode('[gravityform id="4" title="false" ajax="true"]'); ?>
			</div>
		</div>
		
		<div id="downloadables" class="uk-child-width-expand@m uk-grid-large" uk-grid>
			<div>
				<div class="uk-text-center uk-text-uppercase s2 w300 uk-margin-small">Families & Individuals</div>
				<div class="uk-child-width-expand uk-grid-small uk-text-center" uk-grid>
					<div>
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-invest.png" style="border:1px solid #999;" alt="Image 2" />
						<p class="download-btn" style="display:none;"><a href="https://findtruenorth.com/wp-content/uploads/2025/05/when-should-i-invest.pdf" class="uk-button uk-button-secondary uk-button-small" target="outside">View</a></p>
					</div>
					<div>
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-give.png" style="border:1px solid #999;" alt="Image 2" />
						<p class="download-btn" style="display:none;"><a href="https://findtruenorth.com/wp-content/uploads/2025/05/give-with-purpose.pdf" class="uk-button uk-button-secondary uk-button-small" target="outside">View</a></p>
					</div>
				</div>
			</div>
			
			<div>
				<div class="uk-text-center uk-text-uppercase s2 w300 uk-margin-small">Business Owners & Businesses</div>
				<div class="uk-child-width-expand uk-grid-small uk-text-center" uk-grid>
					<div>
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-prep.png" style="border:1px solid #999;" alt="Image 2" />
						<p class="download-btn" style="display:none;"><a href="https://findtruenorth.com/wp-content/uploads/2025/05/how-can-i-prepare-my-business.pdf" class="uk-button uk-button-primary uk-button-small" target="outside">View</a></p>
					</div>
					<div>
						<img src="<?php echo get_template_directory_uri(); ?>/images/how-business.png" style="border:1px solid #999;" alt="Image 2" />
						<p class="download-btn" style="display:none;"><a href="https://findtruenorth.com/wp-content/uploads/2025/05/business-financial-future.pdf" class="uk-button uk-button-primary uk-button-small" target="outside">View</a></p>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>

<script type="text/javascript">
jQuery(document).on('gform_confirmation_loaded', function(event, formId){
	jQuery('.download-btn').show();
});
</script>


<!-- Grid of Three
================================================== -->
<div class="uk-section uk-section-default uk-section-large">
	<div class="uk-container">
		
		<h2 class="uk-text-center" uk-parallax="opacity: 0,1; end: 60vh + 100%;"><?php echo get_field('process', 2)['title']; ?></h2>
		
		<?php if(get_field('process', 2)['items']): $i=1; $offset=0; ?>
		<div class="uk-child-width-expand@m uk-flex-middle uk-text-center uk-margin-large-top" uk-grid>
			<?php foreach(get_field('process', 2)['items'] as $item): ?>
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
		
		<p class="uk-text-center"><a href="#schedule" class="uk-button uk-button-secondary" uk-scroll>Schedule a Meeting</a></p>
		
	</div>
</div>

<div class="uk-section">
	<div class="uk-container">
		
		<p class="font7 lh3">Certified Financial Planner Board of Standards Center for Financial Planning, Inc. owns and licenses the certification marks CFP®, CERTIFIED FINANCIAL PLANNER™, and CFP® (with plaque design) in the United States to Certified Financial Planner Board of Standards, Inc., which authorizes individuals who successfully complete the organization’s initial and ongoing certification requirements to use the certification marks</p>
		
	</div>
</div>

<?php get_footer(); ?>