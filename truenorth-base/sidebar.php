<!-- sidebar -->
<aside class="sidebar" role="complementary">
	
	<?php
	$current_post_id = get_the_ID();
	
	$args = array(
		'post__not_in'   => array($current_post_id), 
		'posts_per_page' => 5,                      
		'orderby'        => 'date',                 
	);
	
	$related_posts_query = new WP_Query($args);
	
	if ($related_posts_query->have_posts()) {
		echo '<div class="uk-margin">';
		while ($related_posts_query->have_posts()) {
			$related_posts_query->the_post();
			echo '<div class="uk-margin">';
			
			// Display the featured image
			$thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); // 'thumbnail' can be changed to any size
			if ($thumbnail_url) {
				echo '<div class="uk-cover-container">';
				echo '<canvas width="600" height="400"></canvas>';
				echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . get_the_title() . '" uk-cover />';
				echo '<a href="' . get_permalink() . '" class="uk-position-cover"></a>';
				echo '</div>';
			}
			
			// Display the post title with a link to the full post
			echo '<div class="uk-text-uppercase w600 uk-margin-top"><a href="' . get_permalink() . '" class="uk-link-reset">' . get_the_title() . '</a></div>';
			
			// Display the post excerpt
			echo '<p class="font7 lh5 uk-margin-small-top">' . get_the_excerpt() . '</p>';
			echo '<p><a href="' . get_permalink() . '" class="uk-button uk-button-text">Read More</a>';
			
			echo '</div>';
		}
		echo '</div>';
	} else {
		echo 'No related posts found.';
	}
	
	wp_reset_postdata();
	?>

</aside>
<!-- /sidebar -->
