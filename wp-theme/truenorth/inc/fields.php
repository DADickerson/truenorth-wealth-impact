<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'video_url', 'Video Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'text', 'Text', 'Welcome to TrueNorth' ),
				dd_f( 'text', 'heading', 'Heading', 'Find your passion, your purpose, your TrueNorth.' ),
				dd_f( 'link', 'link', 'Link', 'Find Your Purpose' ),
			) ),
		) ),
		'body' => array( 'label' => 'Body', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Working with us feels like taking a meaningful pa…' ),
		) ),
		'pattern' => array( 'label' => 'Pattern', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'At TrueNorth, we look beyond the numbers.' ),
			dd_f( 'text', 'text', 'Text', 'A rich life is greater than the bottom line.' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'grid_of_three' => array( 'label' => 'Grid Of Three', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'So what is the first step? Finding your direction.' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text', 'Text', 'Discover' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Plan' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Guide' ),
			dd_f( 'wysiwyg', 'text_6', 'Text 6' ),
			dd_f( 'wysiwyg', 'text_7', 'Text 7' ),
		) ),
		'switcher' => array( 'label' => 'Switcher', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'How We Help' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Families & Individuals' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'news' => array( 'label' => 'News', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'The latest from TrueNorth' ),
			dd_f( 'text', 'text', 'Text', 'Your go-to for news, insights and happenings.' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'text', 'heading', 'Heading', 'Story Headline' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet.' ),
				dd_f( 'link', 'link', 'Link', 'Read More' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'outro' => array( 'label' => 'Outro', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'People have long used stars to find their place i…' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'TrueNorth is here to help you navigate today’s ch…' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'page_not_found' => array( 'label' => 'Page Not Found', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Not Found' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'heading', 'Heading', 'Find Your TrueNorth' ),
				dd_f( 'textarea', 'text', 'Text', 'Working with us feels like taking a meaningful pa…' ),
			) ),
		) ),
		'banner' => array( 'label' => 'Banner', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'So what is the first step?Finding your direction.' ),
			dd_f( 'textarea', 'text', 'Text', 'Through our conversations with you, we will uncov…' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'pattern_2' => array( 'label' => 'Pattern 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Our Team' ),
			dd_f( 'textarea', 'text', 'Text', 'Together, Bryan Vowels and Troy Stovern have craf…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'team' => array( 'label' => 'Team', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text', 'Text', 'Bryan Vowels, CFP' ),
			dd_f( 'text', 'text_2', 'Text 2', ', CFA' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Financial Guide, Founding Partner, CEO' ),
			dd_f( 'link', 'link', 'Link', 'See More' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'text_4', 'Text 4', 'Bryan Vowels, CFP' ),
			dd_f( 'text', 'text_5', 'Text 5', ', CFA' ),
			dd_f( 'textarea', 'text_6', 'Text 6', 'Financial GuideFounding Partner, CEO' ),
			dd_f( 'wysiwyg', 'text_7', 'Text 7' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Credentials:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'Chartered Financial Analyst® Designation (CFA®)' ),
				) ),
				dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
					dd_f( 'text', 'text', 'Text', 'CERTIFIED FINANCIAL PLANNER' ),
					dd_f( 'text', 'text_2', 'Text 2', 'professional' ),
				) ),
				dd_f( 'repeater', 'sub_items_3', 'Sub Items 3', array(
					dd_f( 'text', 'item', 'Item', 'MBA – University of Arkansas' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Experience:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', '25+ Years of experience in the industry' ),
				) ),
			) ),
			dd_f( 'wysiwyg', 'text_8', 'Text 8' ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'text', 'text_9', 'Text 9', 'Troy Stovern, CFP®' ),
			dd_f( 'text', 'text_10', 'Text 10', 'Financial Guide, Founding Partner, COO' ),
			dd_f( 'link', 'link_2', 'Link 2', 'See More' ),
			dd_f( 'image', 'image_4', 'Image 4' ),
			dd_f( 'text', 'text_11', 'Text 11', 'Troy Stovern, CFP' ),
			dd_f( 'textarea', 'text_12', 'Text 12', 'Financial GuideFounding Partner, COO' ),
			dd_f( 'wysiwyg', 'text_13', 'Text 13' ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'Credentials:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'text', 'Text', 'CERTIFIED FINANCIAL PLANNER' ),
					dd_f( 'text', 'text_2', 'Text 2', 'professional' ),
				) ),
				dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
					dd_f( 'text', 'item', 'Item', 'BSBA, Economics and Finance – Missouri Southern S…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'text', 'Text', 'Experience:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', '20+ Years of experience in the industry' ),
				) ),
			) ),
			dd_f( 'wysiwyg', 'text_14', 'Text 14' ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-cover-container uk-transition-toggle uk-background-primary' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'text', 'text', 'Text', 'Cari Ray' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Director of Operations' ),
				dd_f( 'link', 'link', 'Link', 'See More' ),
				dd_f( 'attr', 'element_id', 'Element Id', 'modal-cari' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'heading', 'Heading', 'Cari Ray' ),
				dd_f( 'textarea', 'text_3', 'Text 3', 'Director of Operations' ),
				dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', '20+ years of experience' ),
				) ),
			) ),
			dd_f( 'image', 'image_5', 'Image 5' ),
			dd_f( 'text', 'text_15', 'Text 15', 'CERTIFIED FINANCIAL PLANNER' ),
			dd_f( 'text', 'text_16', 'Text 16', 'professional' ),
			dd_f( 'repeater', 'items_6', 'Items 6', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'default' => array( 'label' => 'Default', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'A place to focus your goals.' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'gallery' => array( 'label' => 'Gallery', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'A rich life is greater than the bottom line.' ),
			dd_f( 'textarea', 'text', 'Text', 'TrueNorth believes in being of service to others.…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'pattern_3' => array( 'label' => 'Pattern 3', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'FAQ' ),
			dd_f( 'textarea', 'text', 'Text', 'We believe in a truly different way of looking at…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'What is a financial advisor?' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Are you a fiduciary?' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Find Your Purpose' ),
		) ),
		'hero_3' => array( 'label' => 'Hero 3', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'text', 'Text', 'Welcome To' ),
				dd_f( 'text', 'heading', 'Heading', 'TrueNorth Client Portal' ),
			) ),
		) ),
		'download' => array( 'label' => 'Download', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Use the links below for access to your account an…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'TradePMR Access Online' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'View your TrueNorth accounts / balances' ),
				) ),
				dd_f( 'link', 'link', 'Link', 'Enter' ),
			) ),
		) ),
		'hero_4' => array( 'label' => 'Hero 4', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'text', 'Text', 'Contact Us' ),
			dd_f( 'text', 'heading', 'Heading', 'Let’s start the conversation.' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Reach out with any questions. We look forward to …' ),
		) ),
		'contact_details' => array( 'label' => 'Contact Details', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Contact Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'embed_url', 'Embed Url' ),
		) ),
		'signup' => array( 'label' => 'Signup', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Subscribe To Our Quarterly Email.' ),
		) ),
		'header' => array( 'label' => 'Header', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'hero_5' => array( 'label' => 'Hero 5', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'video_url', 'Video Url' ),
			dd_f( 'text', 'text', 'Text', 'Watch Video' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Let Your Purpose' ),
			dd_f( 'textarea', 'heading', 'Heading', 'direct yourfinancial plan' ),
			dd_f( 'link', 'link', 'Link', 'Schedule a Meeting' ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'At TrueNorth, we look beyond the numbers.' ),
			dd_f( 'textarea', 'text', 'Text', 'We believe wealth management should take everythi…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Schedule a meeting with Bryan or Troy today.' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Bryan Vowels, CFP' ),
			dd_f( 'text', 'text_4', 'Text 4', ', CFA' ),
			dd_f( 'textarea', 'text_5', 'Text 5', 'Financial GuideFounding Partner, CEO' ),
			dd_f( 'link', 'link', 'Link', 'Schedule' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'text', 'text_6', 'Text 6', 'Troy Stovern, CFP' ),
			dd_f( 'textarea', 'text_7', 'Text 7', 'Financial GuideFounding Partner, COO' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Schedule' ),
			dd_f( 'text', 'text_8', 'Text 8', 'Or call us at 417-434-9400 to schedule a meeting.' ),
			dd_f( 'textarea', 'text_9', 'Text 9', 'Our complimentary Meet Your Guide meeting is an o…' ),
		) ),
		'modal_meet_bryan' => array( 'label' => 'Modal Meet Bryan', 'fields' => array(
			dd_f( 'attr', 'element_id', 'Element Id', 'modal-meet-bryan' ),
			dd_f( 'attr', 'data_src', 'Data Src', 'https://meetings.hubspot.com/frankel-media/meet-with-bryan?embed=true' ),
		) ),
		'guides' => array( 'label' => 'Guides', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text', 'Text', 'We Know You Have Questions.' ),
			dd_f( 'text', 'heading', 'Heading', 'Think of us as a resource.' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'We’ve brought together some of the collective wis…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Families & Individuals' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'text', 'Text', 'PDF' ),
					dd_f( 'text', 'heading', 'Heading', 'When Should I Invest?' ),
					dd_f( 'text', 'text_2', 'Text 2', 'Timing, risk and staying the course: how to decid…' ),
					dd_f( 'text', 'link_url_2', 'Link Url 2' ),
					dd_f( 'repeater', 'inner_items', 'Inner Items', array(
						dd_f( 'attr', 'css_class', 'Css Class', 'when-locked' ),
						dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: lock; ratio: .8' ),
						dd_f( 'text', 'text', 'Text', 'Unlock Guide' ),
					) ),
				) ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Unlock All 4 Free Guides' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Your guides are unlocked — click any cover to ope…' ),
		) ),
		'email_gate_for_the_guides' => array( 'label' => 'Email Gate For The Guides', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Get the free guides' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'textarea', 'text', 'Text', 'Certified Financial Planner Board of Standards Ce…' ),
		) ),
		'hero_6' => array( 'label' => 'Hero 6', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'textarea', 'heading', 'Heading', 'The Latest Adventuresand Insights from TrueNorth.' ),
			) ),
		) ),
		'stories' => array( 'label' => 'Stories', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'text', 'heading', 'Heading', 'Story Headline' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'story' => array( 'label' => 'Story', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Story Headline' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Month 00, 2025' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
		) ),
		'hero_7' => array( 'label' => 'Hero 7', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'text', 'Text', 'Our Services' ),
				dd_f( 'text', 'heading', 'Heading', 'Navigating your path forward' ),
			) ),
		) ),
		'intro_2' => array( 'label' => 'Intro 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'How will our relationship work?' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'process' => array( 'label' => 'Process', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 0' ),
				dd_f( 'text', 'text', 'Text', '01' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Step 1' ),
				dd_f( 'text', 'heading', 'Heading', 'Discover' ),
				dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 300' ),
				dd_f( 'text', 'text', 'Text', '03' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Step 3' ),
				dd_f( 'text', 'heading', 'Heading', 'Implement' ),
				dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			) ),
		) ),
		'switcher_2' => array( 'label' => 'Switcher 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Learn More About Our Services' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Families & Individuals' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'uk_tab', 'Uk Tab', 'connect: #tab-sec1; animation: uk-animation-fade' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'link', 'link', 'Link', 'Overview' ),
				) ),
				dd_f( 'attr', 'element_id', 'Element Id', 'tab-sec1' ),
				dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
					dd_f( 'wysiwyg', 'text', 'Text' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'link', 'link', 'Link', 'Overview' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'text', 'text', 'Text', 'TrueNorth does not provide tax, legal or accounti…' ),
		) ),
		'outro_2' => array( 'label' => 'Outro 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Ready to find your direction?' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'About Us' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'About Us' ),
		) ),
		dd_f( 'textarea', 'text', 'Text', 'Disclosures' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'View Form CRS' ),
		) ),
		dd_f( 'text', 'text_2', 'Text 2', '2026' ),
		dd_f( 'text', 'text_3', 'Text 3', 'TrueNorth Wealth & Impact. TrueNorth does not pro…' ),
		dd_f( 'textarea', 'text_4', 'Text 4', 'Office Address:' ),
		dd_f( 'text', 'text_5', 'Text 5', '4037 Gateway Drive' ),
		dd_f( 'text', 'text_6', 'Text 6', 'Joplin, MO 64804' ),
		dd_f( 'textarea', 'text_7', 'Text 7', 'Phone: 417-434-9400' ),
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'text', 'text_8', 'Text 8', 'BACK TO TOP' ),
		dd_f( 'image', 'image_2', 'Image 2' ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
	);
}
