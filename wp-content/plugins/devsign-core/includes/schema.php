<?php
/**
 * Single source of truth for post types, their fields and the site settings.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post type definitions.
 *
 * @return array<string,array>
 */
function devsign_post_types() {
	return array(
		'ds_service'  => array(
			'one'      => __( 'Service', 'devsign-core' ),
			'many'     => __( 'Services', 'devsign-core' ),
			'icon'     => 'dashicons-screenoptions',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'public'   => true,
			'slug'     => 'services',
			'hint'     => __( 'Excerpt = card text. Featured image = card icon (or pick a library icon below). Content = the service page.', 'devsign-core' ),
		),
		'ds_solution' => array(
			'one'      => __( 'Solution', 'devsign-core' ),
			'many'     => __( 'Solutions', 'devsign-core' ),
			'icon'     => 'dashicons-building',
			'supports' => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Shown in the "Smart Digital Solutions" section. Excerpt = card text. Featured image = icon.', 'devsign-core' ),
		),
		'ds_tech'     => array(
			'one'      => __( 'Technology', 'devsign-core' ),
			'many'     => __( 'Technologies', 'devsign-core' ),
			'icon'     => 'dashicons-editor-code',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Featured image = logo.', 'devsign-core' ),
		),
		'ds_client'   => array(
			'one'      => __( 'Client', 'devsign-core' ),
			'many'     => __( 'Clients', 'devsign-core' ),
			'icon'     => 'dashicons-groups',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Featured image = logo, shown in the "Trusted by" strip.', 'devsign-core' ),
		),
		'ds_step'     => array(
			'one'      => __( 'Process Step', 'devsign-core' ),
			'many'     => __( 'Process Steps', 'devsign-core' ),
			'icon'     => 'dashicons-randomize',
			'supports' => array( 'title', 'excerpt', 'page-attributes' ),
			'hint'     => __( 'The numbers follow the order of the steps.', 'devsign-core' ),
		),
		'ds_faq'      => array(
			'one'      => __( 'FAQ', 'devsign-core' ),
			'many'     => __( 'FAQs', 'devsign-core' ),
			'icon'     => 'dashicons-editor-help',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
			'hint'     => __( 'Title = question, content = answer.', 'devsign-core' ),
		),
		'ds_review'   => array(
			'one'      => __( 'Review', 'devsign-core' ),
			'many'     => __( 'Reviews', 'devsign-core' ),
			'icon'     => 'dashicons-star-filled',
			'supports' => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Title = name of the client, excerpt = the review in the client’s own words (two or three sentences), featured image = square photo or logo (optional). Publish only real reviews, with the permission of the client. The section appears on the home page as soon as one review is published.', 'devsign-core' ),
		),
		'ds_job'      => array(
			'one'      => __( 'Job Opening', 'devsign-core' ),
			'many'     => __( 'Careers', 'devsign-core' ),
			'icon'     => 'dashicons-id-alt',
			'supports' => array( 'title', 'editor', 'excerpt', 'page-attributes', 'revisions' ),
			'public'   => true,
			'slug'     => 'careers',
			'hint'     => __( 'Title = job title, content = job description, excerpt = short text on the Careers page. Vacancies leave the Careers page when they are closed or their deadline has passed.', 'devsign-core' ),
		),
	);
}

/**
 * Meta box fields per post type.
 *
 * @return array<string,array>
 */
function devsign_meta_schema() {
	$icon = array(
		'type'  => 'icon',
		'label' => __( 'Library icon', 'devsign-core' ),
		'help'  => __( 'Used when no featured image is set.', 'devsign-core' ),
	);
	$link = array(
		'type'  => 'url',
		'label' => __( 'Link (optional)', 'devsign-core' ),
	);
	$size = array(
		'type'    => 'number',
		'label'   => __( 'Logo height (px)', 'devsign-core' ),
		'default' => 44,
	);
	return array(
		'ds_service'  => array(
			'art'       => array(
				'type'    => 'select',
				'label'   => __( 'Card illustration', 'devsign-core' ),
				'default' => '',
				'options' => array(
					''         => __( 'None (large icon)', 'devsign-core' ),
					'software' => __( 'Custom software', 'devsign-core' ),
					'mobile'   => __( 'Mobile app', 'devsign-core' ),
					'design'   => __( 'UI/UX design', 'devsign-core' ),
					'ai'       => __( 'Artificial intelligence', 'devsign-core' ),
					'shop'     => __( 'Online store', 'devsign-core' ),
					'cms'      => __( 'Website and CMS', 'devsign-core' ),
				),
			),
			'art_image' => array( 'type' => 'image', 'label' => __( 'Own picture', 'devsign-core' ), 'help' => __( 'Optional. Replaces the card illustration and is shown beside the introduction of the service page. Wide images work best (1600 × 800).', 'devsign-core' ) ),
			'icon'      => $icon,
			'intro_heading'    => array( 'type' => 'text', 'label' => __( 'Page: overview heading', 'devsign-core' ), 'help' => __( 'The text beside it is the content in the editor above. Every part of the page is hidden when its fields are empty.', 'devsign-core' ) ),
			'fit'              => array( 'type' => 'repeater', 'label' => __( 'Page: a good fit when…', 'devsign-core' ), 'fields' => array( 'text' => array( 'type' => 'text', 'label' => __( 'Text', 'devsign-core' ) ) ) ),
			'features_heading' => array( 'type' => 'text', 'label' => __( 'Page: what is included, heading', 'devsign-core' ) ),
			'features'         => array(
				'type'   => 'repeater',
				'label'  => __( 'Page: what is included', 'devsign-core' ),
				'help'   => __( 'Six (or three) items fill the rows evenly.', 'devsign-core' ),
				'fields' => array(
					'icon'  => array( 'type' => 'icon', 'label' => __( 'Icon', 'devsign-core' ) ),
					'title' => array( 'type' => 'text', 'label' => __( 'Title', 'devsign-core' ) ),
					'text'  => array( 'type' => 'textarea', 'rows' => 2, 'label' => __( 'Text', 'devsign-core' ) ),
				),
			),
			'changes_heading'  => array( 'type' => 'text', 'label' => __( 'Page: before and after, heading', 'devsign-core' ) ),
			'changes'          => array(
				'type'   => 'repeater',
				'label'  => __( 'Page: before and after', 'devsign-core' ),
				'fields' => array(
					'before' => array( 'type' => 'text', 'label' => __( 'Before', 'devsign-core' ) ),
					'after'  => array( 'type' => 'text', 'label' => __( 'After', 'devsign-core' ) ),
				),
			),
			'deliverables'     => array( 'type' => 'repeater', 'label' => __( 'Page: what the client receives', 'devsign-core' ), 'fields' => array( 'text' => array( 'type' => 'text', 'label' => __( 'Text', 'devsign-core' ) ) ) ),
			'tech'             => array( 'type' => 'text', 'label' => __( 'Page: technologies', 'devsign-core' ), 'help' => __( 'Names separated by commas. A name from the Technologies list is shown with its logo.', 'devsign-core' ) ),
			'faqs'             => array(
				'type'   => 'repeater',
				'label'  => __( 'Page: questions', 'devsign-core' ),
				'fields' => array(
					'question' => array( 'type' => 'text', 'label' => __( 'Question', 'devsign-core' ) ),
					'answer'   => array( 'type' => 'textarea', 'label' => __( 'Answer', 'devsign-core' ) ),
				),
			),
		),
		'ds_solution' => array(
			'icon'  => $icon,
			'label' => array( 'type' => 'text', 'label' => __( 'Button label', 'devsign-core' ), 'default' => 'Get Started' ),
			'url'   => array( 'type' => 'url', 'label' => __( 'Button link', 'devsign-core' ), 'help' => __( 'Leave empty to use the meeting link from Site Settings.', 'devsign-core' ) ),
		),
		'ds_tech'     => array(
			'height' => $size,
			'url'    => $link,
		),
		'ds_client'   => array( 'height' => $size, 'url' => $link ),
		'ds_step'     => array(
			'icon'  => array( 'type' => 'icon', 'label' => __( 'Diagram icon', 'devsign-core' ), 'default' => 'line-lightbulb' ),
			'color' => array(
				'type'    => 'select',
				'label'   => __( 'Number colour', 'devsign-core' ),
				'default' => 'blue',
				'options' => array( 'blue' => __( 'Blue', 'devsign-core' ), 'green' => __( 'Green', 'devsign-core' ) ),
			),
			'points' => array( 'type' => 'textarea', 'label' => __( 'Short labels', 'devsign-core' ), 'help' => __( 'One per line. Shown under the text on the home page.', 'devsign-core' ) ),
		),
		'ds_review'   => array(
			'role'    => array( 'type' => 'text', 'label' => __( 'Position', 'devsign-core' ), 'help' => __( 'e.g. Founder', 'devsign-core' ) ),
			'company' => array( 'type' => 'text', 'label' => __( 'Company', 'devsign-core' ) ),
			'rating'  => array(
				'type'    => 'select',
				'label'   => __( 'Stars', 'devsign-core' ),
				'default' => '',
				'options' => array( '' => __( 'No rating given', 'devsign-core' ), '5' => '5', '4' => '4', '3' => '3', '2' => '2', '1' => '1' ),
			),
			'place'   => array( 'type' => 'select', 'label' => __( 'City of the client', 'devsign-core' ), 'default' => 'bharatpur', 'options' => array_map( static fn( $place ) => $place[0], devsign_places() ) + array( 'other' => __( 'Another city (fill in below)', 'devsign-core' ) ), 'help' => __( 'Places the photo on the globe.', 'devsign-core' ) ),
			'city'    => array( 'type' => 'text', 'label' => __( 'Another city: name and country', 'devsign-core' ), 'help' => __( 'e.g. Berlin, Germany', 'devsign-core' ) ),
			'coords'  => array( 'type' => 'text', 'label' => __( 'Another city: position', 'devsign-core' ), 'help' => __( 'Right-click the city in Google Maps and copy the two numbers, e.g. 52.52, 13.40', 'devsign-core' ) ),
			'source'  => array( 'type' => 'url', 'label' => __( 'Link to the original review (optional)', 'devsign-core' ), 'help' => __( 'e.g. the review on Google. Visitors can then check it themselves.', 'devsign-core' ) ),
		),
		'ds_job'      => array(
			'vacancy'      => array(
				'type'    => 'select',
				'label'   => __( 'Vacancy', 'devsign-core' ),
				'default' => 'open',
				'options' => array( 'open' => __( 'Open', 'devsign-core' ), 'closed' => __( 'Closed', 'devsign-core' ) ),
				'help'    => __( 'A closed vacancy leaves the Careers page and accepts no applications.', 'devsign-core' ),
			),
			'type'         => array(
				'type'    => 'select',
				'label'   => __( 'Job type', 'devsign-core' ),
				'default' => 'full-time',
				'options' => array(
					'full-time'  => __( 'Full-time', 'devsign-core' ),
					'part-time'  => __( 'Part-time', 'devsign-core' ),
					'internship' => __( 'Internship', 'devsign-core' ),
					'contract'   => __( 'Contract', 'devsign-core' ),
					'freelance'  => __( 'Freelance', 'devsign-core' ),
				),
			),
			'location'     => array( 'type' => 'text', 'label' => __( 'Location', 'devsign-core' ), 'help' => __( 'e.g. Bharatpur, Chitwan or Remote', 'devsign-core' ) ),
			'deadline'     => array( 'type' => 'date', 'label' => __( 'Application deadline', 'devsign-core' ), 'help' => __( 'Applications are accepted up to and including this day. Leave empty for no deadline.', 'devsign-core' ) ),
			'requirements' => array( 'type' => 'textarea', 'rows' => 8, 'label' => __( 'Requirements', 'devsign-core' ), 'help' => __( 'One per line.', 'devsign-core' ) ),
			'apply'        => array( 'type' => 'url', 'label' => __( 'Other application page', 'devsign-core' ), 'help' => __( 'Leave empty to use the application form of this website.', 'devsign-core' ) ),
		),
	);
}

/**
 * Home page sections that can be reordered or hidden.
 *
 * @return array<string,string>
 */
function devsign_home_sections() {
	return array(
		'hero'       => __( 'Hero', 'devsign-core' ),
		'clients'    => __( 'Trusted by (client logos)', 'devsign-core' ),
		'about'      => __( 'About & stats', 'devsign-core' ),
		'ceo'        => __( 'Message from the CEO', 'devsign-core' ),
		'solutions'  => __( 'Solutions', 'devsign-core' ),
		'services'   => __( 'Services', 'devsign-core' ),
		'technology' => __( 'Technology', 'devsign-core' ),
		'process'    => __( 'Working process', 'devsign-core' ),
		'reviews'    => __( 'Client reviews', 'devsign-core' ),
		'faq'        => __( 'FAQ', 'devsign-core' ),
		'gallery'    => __( 'Photo gallery', 'devsign-core' ),
		'news'       => __( 'Latest articles', 'devsign-core' ),
		'contact'    => __( 'Contact form', 'devsign-core' ),
	);
}

/**
 * Settings, grouped in tabs.
 *
 * @return array<string,array>
 */
function devsign_settings_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}
	$text  = static function ( $label, $default = '', $help = '' ) {
		return array( 'type' => 'text', 'label' => $label, 'default' => $default, 'help' => $help );
	};
	$area  = static function ( $label, $default = '', $help = '' ) {
		return array( 'type' => 'textarea', 'label' => $label, 'default' => $default, 'help' => $help );
	};
	$url   = static function ( $label, $default = '', $help = '' ) {
		return array( 'type' => 'url', 'label' => $label, 'default' => $default, 'help' => $help );
	};
	$color = static function ( $label, $default ) {
		return array( 'type' => 'color', 'label' => $label, 'default' => $default );
	};
	$image = static function ( $label, $help = '' ) {
		return array( 'type' => 'image', 'label' => $label, 'default' => 0, 'help' => $help );
	};
	$icon  = static function () {
		return array( 'type' => 'icon', 'label' => __( 'Icon', 'devsign-core' ) );
	};
	$pick  = static function ( $label, $default ) {
		return array( 'type' => 'icon', 'label' => $label, 'default' => $default );
	};
	$toggle = static function ( $label, $default = 1, $help = '' ) {
		return array( 'type' => 'toggle', 'label' => $label, 'default' => $default, 'help' => $help );
	};
	$social = static function ( $label, $default ) use ( $icon, $text, $url ) {
		return array(
			'type'    => 'repeater',
			'label'   => $label,
			'default' => $default,
			'help'    => __( 'Icons without a link are shown but not clickable.', 'devsign-core' ),
			'fields'  => array( 'icon' => $icon(), 'label' => $text( __( 'Name', 'devsign-core' ) ), 'url' => $url( __( 'Link', 'devsign-core' ) ) ),
		);
	};
	$sections = array();
	foreach ( array_keys( devsign_home_sections() ) as $key ) {
		$sections[] = array( 'section' => $key, 'show' => 1 );
	}
	$html_help = __( 'You can use <b>, <em>, <br> and <a>.', 'devsign-core' );

	$schema = array(
		'general'  => array(
			'label'  => __( 'General', 'devsign-core' ),
			'fields' => array(
				'home_sections' => array(
					'type'    => 'repeater',
					'label'   => __( 'Home page sections', 'devsign-core' ),
					'help'    => __( 'Drag to reorder, untick to hide.', 'devsign-core' ),
					'default' => $sections,
					'keep_empty' => true,
					'fields'  => array(
						'section' => array( 'type' => 'select', 'label' => __( 'Section', 'devsign-core' ), 'options' => devsign_home_sections() ),
						'show'    => array( 'type' => 'toggle', 'label' => __( 'Visible', 'devsign-core' ), 'default' => 1 ),
					),
				),
				'meeting_url'   => $url( __( 'Meeting link', 'devsign-core' ), '/contact-us/', __( 'Used by every "Schedule a Meeting" / "Start a Project" button without its own link. A booking page such as Calendly works too.', 'devsign-core' ) ),
				'loader_show'   => $toggle( __( 'Show the logo while the website loads', 'devsign-core' ), 1, __( 'Uses the light logo from the Footer tab.', 'devsign-core' ) ),
				'eyebrows_show' => $toggle( __( 'Show the small titles above all section headings', 'devsign-core' ), 0, __( 'The coloured sections on the home page always show theirs.', 'devsign-core' ) ),
				'color_primary' => $color( __( 'Primary blue', 'devsign-core' ), '#47a9ec' ),
				'color_accent'  => $color( __( 'Button blue', 'devsign-core' ), '#03a9f4' ),
				'color_green'   => $color( __( 'Brand green', 'devsign-core' ), '#50d070' ),
				'color_eyebrow' => $color( __( 'Small titles', 'devsign-core' ), '#14a800' ),
				'color_dark'    => $color( __( 'Dark navy', 'devsign-core' ), '#002a37' ),
			),
		),
		'header'   => array(
			'label'  => __( 'Header', 'devsign-core' ),
			'menus'  => true,
			'fields' => array(
				'header_logo'       => $image( __( 'Logo', 'devsign-core' ), __( 'Leave empty to choose automatically: the light footer logo on a dark header, the main logo on a light one.', 'devsign-core' ) ),
				'header_logo_width' => array( 'type' => 'number', 'label' => __( 'Logo width (px)', 'devsign-core' ), 'default' => 150 ),
				'header_sticky'     => $toggle( __( 'Stay visible while scrolling', 'devsign-core' ) ),
				'header_services'   => $toggle( __( 'List the services under the Services menu item', 'devsign-core' ) ),
				'header_cta'        => $toggle( __( 'Show button', 'devsign-core' ) ),
				'header_label'      => $text( __( 'Button label', 'devsign-core' ), 'Schedule a Meeting' ),
				'header_url'        => $url( __( 'Button link', 'devsign-core' ), '', __( 'Leave empty to use the meeting link from the General tab.', 'devsign-core' ) ),
				'header_icon'       => array( 'type' => 'icon', 'label' => __( 'Button icon (optional)', 'devsign-core' ), 'default' => 'arrow-up-right' ),
				'header_bg'         => $color( __( 'Background', 'devsign-core' ), '#01212c' ),
				'header_text'       => $color( __( 'Menu text', 'devsign-core' ), '#dbe7ec' ),
				'header_hover'      => $color( __( 'Menu hover and current page', 'devsign-core' ), '#50d070' ),
				'button_color'      => $color( __( 'Main buttons on the whole website', 'devsign-core' ), '#50d070' ),
			),
		),
		'hero'     => array(
			'label'  => __( 'Hero', 'devsign-core' ),
			'fields' => array(
				'hero_tagline' => $text( __( 'Tagline', 'devsign-core' ), '', __( 'Small text above the headline. Empty = not shown.', 'devsign-core' ) ),
				'hero_tagline_icon' => $pick( __( 'Tagline icon', 'devsign-core' ), 'rocket' ),
				'hero_tagline_color' => $color( __( 'Tagline colour', 'devsign-core' ), '#50d070' ),
				'hero_heading' => $text( __( 'Heading (fixed part)', 'devsign-core' ), 'Empowering The Businesses Through' ),
				'hero_typed'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Heading (animated words)', 'devsign-core' ),
					'default' => array( array( 'text' => 'AI-Driven Solutions' ), array( 'text' => 'Digital Solutions' ), array( 'text' => 'Smart Technology' ) ),
					'fields'  => array( 'text' => $text( __( 'Text', 'devsign-core' ) ) ),
				),
				'hero_word_from' => $color( __( 'Animated words: first colour', 'devsign-core' ), '#46a9ec' ),
				'hero_word_to' => $color( __( 'Animated words: second colour', 'devsign-core' ), '#52d16d' ),
				'hero_lead'        => $area( __( 'Introduction', 'devsign-core' ), 'We design, build and support custom software, AI automation, and web and mobile apps that bring your orders, records and approvals into one place. Your team spends its day on customers, not on copying data.', $html_help ),
				'hero_cta_label'   => $text( __( 'Main button label', 'devsign-core' ), 'Discuss your project' ),
				'hero_cta_url'     => $url( __( 'Main button link', 'devsign-core' ), '', __( 'Leave empty to use the meeting link.', 'devsign-core' ) ),
				'hero_cta2_label'  => $text( __( 'Second button label', 'devsign-core' ), 'See what we build' ),
				'hero_cta2_url'    => $url( __( 'Second button link', 'devsign-core' ), '/services/' ),
				'hero_marquee'     => $toggle( __( 'Show the moving technology strip', 'devsign-core' ) ),
				'hero_flow_note'   => $text( __( 'Example: note', 'devsign-core' ), 'How we work: example project', __( 'Tells visitors that the card shows an example, not a real customer.', 'devsign-core' ) ),
				'hero_flows'       => array(
					'type'    => 'repeater',
					'label'   => __( 'Example projects', 'devsign-core' ),
					'help'    => __( 'Each example is one tab. Three or four short steps work best.', 'devsign-core' ),
					'default' => array(
						array( 'tab' => 'Software', 'steps' => "We discuss your goals and needs\nWe plan and design the system\nWe develop and test it\nWe launch it and support you", 'result' => 'One system, built for your business.' ),
						array( 'tab' => 'Mobile App', 'steps' => "We learn what customers need\nWe design every screen with you\nWe build and test the app\nWe launch it and keep improving", 'result' => 'Your service, in your customer’s hand.' ),
						array( 'tab' => 'AI Solutions', 'steps' => "We find the right tasks for AI\nWe build an assistant for you\nWe test it with your team\nWe connect it to your website", 'result' => 'Faster replies, less repeated work.' ),
					),
					'fields'  => array(
						'tab'     => $text( __( 'Tab name', 'devsign-core' ) ),
						'steps'   => array( 'rows' => 4 ) + $area( __( 'Steps (one per line)', 'devsign-core' ) ),
						'result'  => $text( __( 'Result', 'devsign-core' ) ),
					),
				),
			),
		),
		'about'    => array(
			'label'  => __( 'About', 'devsign-core' ),
			'fields' => array(
				'about_eyebrow' => $text( __( 'Small title', 'devsign-core' ), 'About Us' ),
				'about_icon'    => $pick( __( 'Small title icon', 'devsign-core' ), 'users' ),
				'about_page_title' => $text( __( 'About page: headline', 'devsign-core' ), 'Turning Ideas Into *Digital Products*', __( 'Shown at the top of the About page with the text below and the counters. Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'about_page_text'  => $area( __( 'About page: text', 'devsign-core' ), 'Devsign Technologies is a complete software and digital solutions company helping businesses transform ideas into meaningful digital products.' ),
				'about_title'   => $text( __( 'Heading', 'devsign-core' ), 'Who Is *Devsign Technologies*?', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'about_heading' => $area( __( 'Introduction', 'devsign-core' ), 'Devsign Technologies is a software development and digital transformation company committed to helping businesses innovate, grow, and stay competitive in an increasingly digital world.' ),
				'about_text'    => $area( __( 'Text', 'devsign-core' ), 'As a software company in Chitwan, we build websites, mobile apps, custom software and AI tools for startups, SMEs, enterprises and organisations.', $html_help ),
				'about_page_intro' => $area( __( 'About page: introduction', 'devsign-core' ), 'We are a software company in Bharatpur, Chitwan. Since 2016 we have designed and built websites, apps and business systems for clients in Nepal and abroad.', __( 'Replaces the introduction above on the About page. Leave empty to show the same one as on the home page.', 'devsign-core' ) ),
				'about_page_story' => array( 'rows' => 7 ) + $area( __( 'About page: longer text', 'devsign-core' ), "Our name is two words joined together: <strong>dev</strong>elopment and de<strong>sign</strong>. It is also how we work. The people who draw the screens and the people who write the code work side by side, so a good idea does not get lost between them.\n\nWe started in Chitwan with websites, software and branding, and we are still based here. Today we also build mobile apps, online stores and AI tools, and we stay on to support them after launch.", __( 'Replaces the text above on the About page. An empty line starts a new paragraph.', 'devsign-core' ) ),
				'about_page_points' => array(
					'type'    => 'repeater',
					'label'   => __( 'About page: more about the company', 'devsign-core' ),
					'default' => array(
						array( 'title' => 'Who we work with', 'text' => 'Businesses in education, tourism, real estate and retail, and corporate offices. You may need a first website, or one system to replace a pile of spreadsheets. Either way, we start by asking how you work today.' ),
						array( 'title' => 'We also teach', 'text' => '<a href="https://devsignacademy.com/">Devsign Academy</a> is our training wing. People learn web development, Python, WordPress, UI/UX design and digital marketing there, on practical projects and with mentors from the industry.' ),
						array( 'title' => 'Part of the WordPress community', 'text' => 'We sponsored WordCamp Bharatpur <a href="https://bharatpur.wordcamp.org/2019/sponsor/devsign-technologies/">in 2019</a> and <a href="https://bharatpur.wordcamp.org/2025/sponsor/devsign-technologies/">again in 2025</a>. Our founder also spoke at <a href="https://nepal.wordcamp.org/2025/">WordCamp Nepal 2025</a> in Kathmandu, about the words people read on a website.' ),
					),
					'fields'  => array(
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $area( __( 'Text', 'devsign-core' ) ),
					),
				),
				'about_label1'  => $text( __( 'First button label (home page only)', 'devsign-core' ), 'More About Us' ),
				'about_url1'    => $url( __( 'First button link', 'devsign-core' ), '/about-us/' ),
				'about_label2'  => $text( __( 'Second button label', 'devsign-core' ), 'See Our Services' ),
				'about_url2'    => $url( __( 'Second button link', 'devsign-core' ), '/services/' ),
				'about_stats'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Counters', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'calendar-days', 'number' => 10, 'suffix' => '+', 'label' => 'years of experience, since 2016' ),
						array( 'icon' => 'users', 'number' => 8, 'suffix' => '+', 'label' => 'developers and designers in our team' ),
						array( 'icon' => 'award', 'number' => 580, 'suffix' => '+', 'label' => 'projects completed with a 5-star rating' ),
					),
					'fields'  => array(
						'icon'   => $icon(),
						'number' => array( 'type' => 'number', 'label' => __( 'Number', 'devsign-core' ) ),
						'suffix' => $text( __( 'Suffix', 'devsign-core' ), '+' ),
						'label'  => $text( __( 'Label', 'devsign-core' ) ),
					),
				),
				'about_image2'  => $image( __( 'Large photo (top)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1600 × 1200 pixels.', 'devsign-core' ) ),
				'about_image1'  => $image( __( 'Small photo (left)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1200 × 900 pixels.', 'devsign-core' ) ),
				'about_image4'  => $image( __( 'Small photo (right)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1200 × 900 pixels.', 'devsign-core' ) ),
				'quote_text'    => $area( __( 'CEO message: text', 'devsign-core' ), 'Technology is not just about code. It is about <b>solving real problems</b>, creating meaningful experiences, and <b>driving growth</b> for businesses and communities.', __( 'Shown large on the home page and the About page. Put important words between <b> and </b>.', 'devsign-core' ) ),
				'quote_name'    => $text( __( 'CEO message: name', 'devsign-core' ), 'Dipendra Sunwar' ),
				'quote_role'    => $text( __( 'CEO message: role', 'devsign-core' ), 'CEO/Founder, Devsign Technologies' ),
				'quote_photo'   => $image( __( 'CEO message: photo', 'devsign-core' ), __( 'Shown square. At least 600 pixels wide.', 'devsign-core' ) ),
				'values_eyebrow' => $text( __( 'Core values (About page): small title', 'devsign-core' ), 'What We Stand For' ),
				'values_icon'    => $pick( __( 'Core values: small title icon', 'devsign-core' ), 'star' ),
				'values_heading' => $text( __( 'Core values: heading', 'devsign-core' ), 'Our Core *Values*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'values_text'    => $area( __( 'Core values: text', 'devsign-core' ), 'The principles behind how we think, build, and work with every client.' ),
				'values_items'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Core values: list', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'line-lightbulb', 'title' => 'Innovation', 'text' => 'Always exploring better ways to solve problems.', 'more' => 'If there is a simpler way to do something, we want to find it for you.' ),
						array( 'icon' => 'line-gem', 'title' => 'Quality', 'text' => 'Delivering solutions built with care and precision.', 'more' => 'We review and test our work as we go, so you can rely on it every day.' ),
						array( 'icon' => 'line-heart-handshake', 'title' => 'Collaboration', 'text' => 'Growing through meaningful partnerships.', 'more' => 'You know your business and we know software. We work on the project together, from the first talk to launch.' ),
						array( 'icon' => 'line-shield-check', 'title' => 'Integrity', 'text' => 'Building relationships through transparency and trust.', 'more' => 'We are open about scope, cost and timing, and tell you early when something has to change.' ),
						array( 'icon' => 'line-sprout', 'title' => 'Continuous Growth', 'text' => 'Learning, adapting, and improving.', 'more' => 'We listen to feedback and use what each project teaches us in the next one.' ),
						array( 'icon' => 'line-user-heart', 'title' => 'Customer Commitment', 'text' => 'Putting our clients at the heart of everything we do.', 'more' => 'Understanding their unique needs, delivering tailored solutions, and building lasting relationships through consistent support, trust, and shared success.' ),
					),
					'fields'  => array(
						'icon'  => $icon(),
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $text( __( 'Main sentence', 'devsign-core' ) ),
						'more'  => $area( __( 'Explanation', 'devsign-core' ) ),
					),
				),
				'why_eyebrow' => $text( __( 'Why choose us (About page): small title', 'devsign-core' ), 'Your Technology Partner' ),
				'why_icon'    => $pick( __( 'Why choose us: small title icon', 'devsign-core' ), 'circle-check' ),
				'why_heading' => $text( __( 'Why choose us: heading', 'devsign-core' ), 'Why Choose *Devsign*?', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'why_text'    => $area( __( 'Why choose us: text', 'devsign-core' ), 'What you can expect when you work with us.' ),
				'why_items'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Why choose us: list', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'briefcase', 'title' => 'Business-focused solutions', 'text' => 'We ask what your business needs first, and choose the features and technology after that.' ),
						array( 'icon' => 'users', 'title' => 'Experienced development and design team', 'text' => 'Our developers and designers work side by side on every product.' ),
						array( 'icon' => 'laptop-code', 'title' => 'Modern technology stack', 'text' => 'We use current, proven tools that other developers know and can maintain.' ),
						array( 'icon' => 'chart-line', 'title' => 'Scalable and maintainable products', 'text' => 'Organised code makes it easier to add features as your business grows.' ),
						array( 'icon' => 'handshake', 'title' => 'Client-focused collaboration', 'text' => 'You see the progress, give feedback and take part in decisions. We explain things in plain language.' ),
						array( 'icon' => 'headset', 'title' => 'Long-term technical support', 'text' => 'After launch we stay available to fix issues, update the product and plan improvements with you.' ),
					),
					'fields'  => array(
						'icon'  => $icon(),
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $area( __( 'Text', 'devsign-core' ) ),
					),
				),
			),
		),
		'reviews'  => array(
			'label'  => __( 'Reviews & blog', 'devsign-core' ),
			'fields' => array(
				'reviews_eyebrow'  => $text( __( 'Reviews: small title', 'devsign-core' ), 'Client Reviews' ),
				'reviews_icon'     => $pick( __( 'Reviews: small title icon', 'devsign-core' ), 'star' ),
				'reviews_heading'  => $text( __( 'Reviews: heading', 'devsign-core' ), 'What Our Clients *Say*', __( 'Words between *stars* get the brand colours. The reviews themselves are in the Reviews menu.', 'devsign-core' ) ),
				'reviews_text'     => $area( __( 'Reviews: text', 'devsign-core' ), 'Words from the people we have worked with, and where they are.' ),
				'reviews_label'    => $text( __( 'Reviews: button label', 'devsign-core' ), 'Read all reviews' ),
				'reviews_url'      => $url( __( 'Reviews: button link', 'devsign-core' ), '', __( 'e.g. your Google Business Profile. Without a link the button is hidden.', 'devsign-core' ) ),
				'reviews_autoplay' => $toggle( __( 'Reviews: change automatically', 'devsign-core' ), 1, __( 'Pauses while a visitor points at or uses the globe.', 'devsign-core' ) ),
				'news_eyebrow'     => $text( __( 'Blog on the home page: small title', 'devsign-core' ), 'From Our Blog' ),
				'news_icon'        => $pick( __( 'Blog on the home page: small title icon', 'devsign-core' ), 'message' ),
				'news_heading'     => $text( __( 'Blog on the home page: heading', 'devsign-core' ), 'Latest *Articles*', __( 'The three newest articles are shown.', 'devsign-core' ) ),
				'news_text'        => $area( __( 'Blog on the home page: text', 'devsign-core' ), 'Plain answers about software, websites and AI, to help you plan your next project.' ),
				'news_label'       => $text( __( 'Blog on the home page: button label', 'devsign-core' ), 'See All Articles' ),
			),
		),
		'gallery'  => array(
			'label'  => __( 'Gallery', 'devsign-core' ),
			'fields' => array(
				'gallery_images'  => array( 'type' => 'gallery', 'label' => __( 'Photos', 'devsign-core' ), 'default' => '', 'help' => __( 'Choose several at once. Drag to reorder. The first half moves in the upper row, the second half in the lower one. Eight or more landscape photos, at least 1000 pixels wide, look best. Without photos the section is hidden.', 'devsign-core' ) ),
				'gallery_eyebrow' => $text( __( 'Small title', 'devsign-core' ), 'Life at Devsign' ),
				'gallery_icon'    => $pick( __( 'Small title icon', 'devsign-core' ), 'building' ),
				'gallery_heading' => $text( __( 'Heading', 'devsign-core' ), 'Explore Our *Environment*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'gallery_text'    => $area( __( 'Text', 'devsign-core' ) ),
			),
		),
		'sections' => array(
			'label'  => __( 'Section titles', 'devsign-core' ),
			'fields' => array(
				'cta_show'          => $toggle( __( 'Closing banner: show', 'devsign-core' ), 1, __( 'Appears above the FAQ, or above the footer on pages without an FAQ.', 'devsign-core' ) ),
				'cta_bg'            => $color( __( 'Closing banner: background', 'devsign-core' ), '#01212c' ),
				'cta_heading'       => $text( __( 'Closing banner: heading', 'devsign-core' ), 'Let’s Build What Your Business *Needs Next*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'cta_text'          => $area( __( 'Closing banner: text', 'devsign-core' ), 'Tell us what you need. We will listen, ask questions and suggest the next step.' ),
				'cta_label'         => $text( __( 'Closing banner: button label', 'devsign-core' ), 'Start a Project' ),
				'cta_logos'         => array( 'type' => 'gallery', 'label' => __( 'Closing banner: circling logos', 'devsign-core' ), 'default' => '', 'help' => __( 'Up to fifteen, from the inner circle to the outer one. Square logos look best. Drag to reorder. Leave empty to use the Technology logos.', 'devsign-core' ) ),
				'clients_eyebrow'   => $text( __( 'Trusted by: small title', 'devsign-core' ), 'Our Trusted Partners' ),
				'clients_icon'      => $pick( __( 'Trusted by: small title icon', 'devsign-core' ), 'handshake' ),
				'clients_heading'   => $text( __( 'Trusted by: heading', 'devsign-core' ), 'Trusted by Businesses and Organisations *Since 2016*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'clients_text'      => $area( __( 'Trusted by: text', 'devsign-core' ), 'We design, build and support software, websites and mobile apps for clients who count on us to keep their work moving.' ),
				'tech_eyebrow'      => $text( __( 'Technology: small title', 'devsign-core' ), 'Our Tech Stack' ),
				'tech_icon'          => $pick( __( 'Technology: small title icon', 'devsign-core' ), 'code' ),
				'tech_heading'      => $text( __( 'Technology: heading', 'devsign-core' ), 'Technology *We Use*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'tech_text'         => $area( __( 'Technology: text', 'devsign-core' ), 'We use modern, reliable technologies to build secure and scalable software.' ),
				'solutions_eyebrow' => $text( __( 'Solutions: small title', 'devsign-core' ), 'Our Solutions' ),
				'solutions_icon'     => $pick( __( 'Solutions: small title icon', 'devsign-core' ), 'lightbulb' ),
				'solutions_heading' => $text( __( 'Solutions: heading', 'devsign-core' ), 'Smart Digital Solutions for *Every Business*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'solutions_text'    => $area( __( 'Solutions: text', 'devsign-core' ), 'We look after the technology behind your business, from infrastructure to maintenance.' ),
				'services_eyebrow'  => $text( __( 'Services: small title', 'devsign-core' ), 'We Offer' ),
				'services_icon'      => $pick( __( 'Services: small title icon', 'devsign-core' ), 'laptop-code' ),
				'services_heading'  => $text( __( 'Services: heading', 'devsign-core' ), 'Software, Web, App, *Design and AI Services*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'services_text'     => $area( __( 'Services: text', 'devsign-core' ), 'Software planned around the way your business works.' ),
				'services_count'    => array( 'type' => 'number', 'label' => __( 'Services: how many on the home page', 'devsign-core' ), 'default' => 4, 'help' => __( 'The first ones in the Services list are shown. 0 shows all.', 'devsign-core' ) ),
				'services_label1'   => $text( __( 'Single service page: button label', 'devsign-core' ), 'Schedule a Meeting' ),
				'services_process'  => $toggle( __( 'Services pages: show the working process', 'devsign-core' ), 0 ),
				'services_cta'      => $toggle( __( 'Services pages: show the closing banner', 'devsign-core' ), 0 ),
				'svc_intro_eyebrow' => $text( __( 'Single service page, overview: small title', 'devsign-core' ), 'Overview' ),
				'svc_intro_icon'    => $pick( __( 'Single service page, overview: small title icon', 'devsign-core' ), 'laptop-code' ),
				'svc_fit_title'     => $text( __( 'Single service page, overview: list title', 'devsign-core' ), 'A good fit when' ),
				'svc_features_eyebrow' => $text( __( 'Single service page, included: small title', 'devsign-core' ), 'What’s Included' ),
				'svc_features_icon'    => $pick( __( 'Single service page, included: small title icon', 'devsign-core' ), 'circle-check' ),
				'svc_changes_eyebrow' => $text( __( 'Single service page, before and after: small title', 'devsign-core' ), 'The Difference' ),
				'svc_changes_icon'    => $pick( __( 'Single service page, before and after: small title icon', 'devsign-core' ), 'arrow-right' ),
				'svc_before'        => $text( __( 'Single service page: title of the first column', 'devsign-core' ), 'Before' ),
				'svc_after'         => $text( __( 'Single service page: title of the second column', 'devsign-core' ), 'What we work towards' ),
				'svc_receive_eyebrow' => $text( __( 'Single service page, results: small title', 'devsign-core' ), 'At Handover' ),
				'svc_receive_icon'    => $pick( __( 'Single service page, results: small title icon', 'devsign-core' ), 'handshake' ),
				'svc_receive_heading' => $text( __( 'Single service page, results: heading', 'devsign-core' ), 'What You Get *at the End*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'svc_tech_title'    => $text( __( 'Single service page: technologies title', 'devsign-core' ), 'Technologies we use for this' ),
				'svc_faq_heading'   => $text( __( 'Single service page: questions heading', 'devsign-core' ), 'Good *to Know*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'svc_faq_text'      => $area( __( 'Single service page: questions text', 'devsign-core' ), 'Short answers about this service, before we talk in person.' ),
				'svc_more_heading'  => $text( __( 'Single service page: other services heading', 'devsign-core' ), 'Other *Services*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'services_label2'   => $text( __( 'Services: button label', 'devsign-core' ), 'See All Services' ),
				'process_eyebrow'   => $text( __( 'Process: small title', 'devsign-core' ), 'Our Working Process' ),
				'process_icon' => $pick( __( 'Process: small title icon', 'devsign-core' ), 'gear' ),
				'process_heading'   => $text( __( 'Process: heading', 'devsign-core' ), 'How *We Work*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'process_text'      => $area( __( 'Process: text', 'devsign-core' ), 'From the first conversation to support after launch.' ),
				'process_image'     => $image( __( 'Process: custom image', 'devsign-core' ), __( 'Optional. Replaces the automatic diagram.', 'devsign-core' ) ),
				'faq_eyebrow'       => $text( __( 'FAQ: small title', 'devsign-core' ), 'Got Questions? We’ve Got Answers.' ),
				'faq_icon'          => $pick( __( 'FAQ: small title icon', 'devsign-core' ), 'circle-question' ),
				'faq_heading'       => $text( __( 'FAQ: heading', 'devsign-core' ), 'Frequently Asked *Questions*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'faq_text'          => $area( __( 'FAQ: text', 'devsign-core' ), 'Find answers to common questions about our services, development process, pricing, and working with Devsign Technologies.' ),
				'blog_text'         => $area( __( 'Blog: text', 'devsign-core' ), 'Plain answers about software, websites and AI, to help you plan your next project.', __( 'The heading is the title of the page chosen under Settings > Reading.', 'devsign-core' ) ),
			),
		),
		'careers'  => array(
			'label'  => __( 'Careers', 'devsign-core' ),
			'fields' => array(
				'careers_eyebrow'   => $text( __( 'Page: small title', 'devsign-core' ), 'Join Our Team' ),
				'careers_icon'      => $pick( __( 'Page: small title icon', 'devsign-core' ), 'briefcase' ),
				'careers_heading'   => $text( __( 'Page: heading', 'devsign-core' ), 'Careers' ),
				'careers_text'      => $area( __( 'Page: text', 'devsign-core' ), 'Work with our developers and designers in Chitwan on software, websites and mobile apps.' ),
				'careers_empty'     => $area( __( 'Page: text without openings', 'devsign-core' ), 'There are no open positions at the moment. Please check back later.' ),
				'apply_heading'   => $text( __( 'Form: heading', 'devsign-core' ), 'Apply for *This Position*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'apply_text'      => $area( __( 'Form: text', 'devsign-core' ), 'Fill in the form and attach your CV. We read every application.' ),
				'apply_button'    => $text( __( 'Form: button label', 'devsign-core' ), 'Send Application' ),
				'apply_privacy'   => $area( __( 'Form: privacy note', 'devsign-core' ), 'We use your details and CV only to review your application.' ),
				'apply_success'   => $text( __( 'Form: success message', 'devsign-core' ), 'Thank you! We have received your application.' ),
				'apply_recipient' => array( 'type' => 'email', 'label' => __( 'Send new applications to', 'devsign-core' ), 'default' => '', 'help' => __( 'Leave empty to use the address of the contact form. Every application is also stored under Careers → Applications.', 'devsign-core' ) ),
				'apply_confirm'   => $toggle( __( 'Confirm every application by email', 'devsign-core' ), 1 ),
				'apply_mail_received' => array( 'rows' => 6 ) + $area( __( 'Email: application received', 'devsign-core' ), "Hello {name},\n\nThank you for applying for {job}. We have received your application and will contact you after we have reviewed it.\n\nBest regards,\n{company}", __( 'You can use {name}, {job} and {company}.', 'devsign-core' ) ),
				'apply_mail_shortlisted' => array( 'rows' => 6 ) + $area( __( 'Email: shortlisted', 'devsign-core' ), "Hello {name},\n\nThank you for your application for {job}. We liked it and have shortlisted you. We will contact you soon about the next step.\n\nBest regards,\n{company}", __( 'Suggested when you change the status. It is sent only when you tick "Email the applicant".', 'devsign-core' ) ),
				'apply_mail_interview' => array( 'rows' => 6 ) + $area( __( 'Email: interview', 'devsign-core' ), "Hello {name},\n\nWe would like to invite you to an interview for {job}. Please reply with a day and time that suits you.\n\nBest regards,\n{company}", __( 'You can use {name}, {job} and {company}.', 'devsign-core' ) ),
				'apply_mail_selected' => array( 'rows' => 6 ) + $area( __( 'Email: selected', 'devsign-core' ), "Hello {name},\n\nWe are happy to tell you that you have been selected for {job}. We will contact you with the details.\n\nBest regards,\n{company}", __( 'You can use {name}, {job} and {company}.', 'devsign-core' ) ),
				'apply_mail_rejected' => array( 'rows' => 6 ) + $area( __( 'Email: rejected', 'devsign-core' ), "Hello {name},\n\nThank you for your interest in {job} and for the time you put into your application. We have decided to continue with other applicants. We wish you all the best.\n\nBest regards,\n{company}", __( 'You can use {name}, {job} and {company}.', 'devsign-core' ) ),
			),
		),
		'contact'  => array(
			'label'  => __( 'Contact', 'devsign-core' ),
			'fields' => array(
				'email'            => array( 'type' => 'email', 'label' => __( 'Email', 'devsign-core' ), 'default' => 'hello@devsigntechnologies.com', 'help' => __( 'Used in the footer and by "Email Us Directly".', 'devsign-core' ) ),
				'phone'            => $text( __( 'Phone', 'devsign-core' ), '+977 9802910012', __( 'Used in the footer and by the floating call and WhatsApp buttons.', 'devsign-core' ) ),
				'contact_badge'    => $text( __( 'Page badge', 'devsign-core' ), 'Get In Touch' ),
				'contact_icon'     => $pick( __( 'Page badge icon', 'devsign-core' ), 'envelope' ),
				'contact_heading'  => $text( __( 'Page heading', 'devsign-core' ), 'Let\'s Start a *Conversation*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'contact_text'     => $area( __( 'Page introduction', 'devsign-core' ), 'Have a project in mind, a question about our services or an idea for working together? Write to us, call us or visit our office.' ),
				'contact_cards'    => array(
					'type'    => 'repeater',
					'label'   => __( 'Contact cards', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'envelope', 'color' => 'green', 'title' => 'Email Us', 'text' => 'Our friendly team is here to help.', 'value' => 'devsign.technologies@gmail.com', 'url' => 'mailto:devsign.technologies@gmail.com', 'social' => 0 ),
						array( 'icon' => 'phone', 'color' => 'blue', 'title' => 'Call Us', 'text' => 'Sun-Fri from 9am to 6pm.', 'value' => '+977 9802910012', 'url' => 'tel:+9779802910012', 'social' => 0 ),
						array( 'icon' => 'location-dot', 'color' => 'green', 'title' => 'Visit Us', 'text' => 'Come say hello at our office.', 'value' => 'Dursanchar road, Chaubiskoti, Chitwan, Nepal', 'url' => '', 'social' => 0 ),
						array( 'icon' => 'globe', 'color' => 'blue', 'title' => 'Social Media', 'text' => 'Connect with us online.', 'value' => '', 'url' => '', 'social' => 1 ),
					),
					'fields'  => array(
						'icon'   => $icon(),
						'color'  => array( 'type' => 'select', 'label' => __( 'Colour', 'devsign-core' ), 'options' => array( 'green' => __( 'Green', 'devsign-core' ), 'blue' => __( 'Blue', 'devsign-core' ) ) ),
						'title'  => $text( __( 'Title', 'devsign-core' ) ),
						'text'   => $text( __( 'Text', 'devsign-core' ) ),
						'value'  => $text( __( 'Value', 'devsign-core' ) ),
						'url'    => $url( __( 'Link', 'devsign-core' ), '', __( 'mailto:, tel: or a map URL.', 'devsign-core' ) ),
						'social' => array( 'type' => 'toggle', 'label' => __( 'Show social icons', 'devsign-core' ) ),
					),
				),
				'contact_social'   => $social(
					__( 'Social icons (contact card)', 'devsign-core' ),
					array(
						array( 'icon' => 'brand-square-facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/devsigntechnologies/' ),
						array( 'icon' => 'brand-whatsapp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/9779802910012' ),
						array( 'icon' => 'brand-tiktok', 'label' => 'TikTok', 'url' => '' ),
						array( 'icon' => 'brand-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/devsigntechnologies/' ),
					)
				),
				'form_heading'     => $text( __( 'Form: heading', 'devsign-core' ), 'Send us a *Message*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'form_text'        => $area( __( 'Form: text', 'devsign-core' ), 'Fill out the form and our team will get back to you within 24 hours.' ),
				'form_points'      => array(
					'type'    => 'repeater',
					'label'   => __( 'Form: highlights', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'circle-check', 'title' => 'Expert Support', 'text' => 'Get help from industry professionals.' ),
						array( 'icon' => 'circle-check', 'title' => 'Quick Response', 'text' => 'We reply to all inquiries promptly.' ),
					),
					'fields'  => array( 'icon' => $icon(), 'title' => $text( __( 'Title', 'devsign-core' ) ), 'text' => $text( __( 'Text', 'devsign-core' ) ) ),
				),
				'form_subjects'    => array(
					'type'    => 'repeater',
					'label'   => __( 'Form: subjects', 'devsign-core' ),
					'default' => array( array( 'text' => 'General Inquiry' ), array( 'text' => 'Course Information' ), array( 'text' => 'Technical Support' ), array( 'text' => 'Partnership Opportunity' ) ),
					'fields'  => array( 'text' => $text( __( 'Subject', 'devsign-core' ) ) ),
				),
				'form_button'      => $text( __( 'Form: button label', 'devsign-core' ), 'Send' ),
				'form_success'     => $text( __( 'Form: success message', 'devsign-core' ), 'Thank you! Your message has been sent.' ),
				'form_recipient'   => array( 'type' => 'email', 'label' => __( 'Form: send notifications to', 'devsign-core' ), 'default' => '', 'help' => __( 'Leave empty to use the administrator email. Every message is also stored under Messages.', 'devsign-core' ) ),
				'form_google_id'   => $text( __( 'Form: Google Client ID', 'devsign-core' ), '', __( 'When filled in, visitors must continue with a real Google account before they can send a message. It ends in .apps.googleusercontent.com. Leave empty to turn this off. Never enter the Client Secret here.', 'devsign-core' ) ),
			),
		),
		'footer'   => array(
			'label'  => __( 'Footer', 'devsign-core' ),
			'menus'  => true,
			'fields' => array(
				'footer_logo'       => $image( __( 'Logo', 'devsign-core' ), __( 'A white or light logo works best on the dark background.', 'devsign-core' ) ),
				'footer_logo_width' => array( 'type' => 'number', 'label' => __( 'Logo width (px)', 'devsign-core' ), 'default' => 210 ),
				'footer_text'       => $area( __( 'About text', 'devsign-core' ), 'Devsign Technologies is a complete software and digital solutions company helping businesses transform ideas into meaningful digital products.', $html_help ),
				'footer_contacts'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Contact lines', 'devsign-core' ),
					'help'    => __( 'Email and phone lines follow the Contact tab automatically.', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'envelope', 'source' => 'email', 'text' => '', 'url' => '' ),
						array( 'icon' => 'phone', 'source' => 'phone', 'text' => '', 'url' => '' ),
						array( 'icon' => 'location-dot', 'source' => 'custom', 'text' => 'Dursanchar road, Chaubiskoti, Chitwan', 'url' => 'https://www.google.com/maps/search/?api=1&query=Devsign+Academy+IT+Training+Center+Bharatpur' ),
					),
					'fields'  => array(
						'icon'   => $icon(),
						'source' => array(
							'type'    => 'select',
							'label'   => __( 'Shows', 'devsign-core' ),
							'options' => array(
								'custom' => __( 'Own text', 'devsign-core' ),
								'email'  => __( 'Site email', 'devsign-core' ),
								'phone'  => __( 'Site phone', 'devsign-core' ),
							),
						),
						'text'   => $text( __( 'Own text', 'devsign-core' ) ),
						'url'    => $url( __( 'Link (optional)', 'devsign-core' ) ),
					),
				),
				'footer_social'     => array( 'help' => __( 'Icons without a link are hidden.', 'devsign-core' ) ) + $social(
					__( 'Social icons', 'devsign-core' ),
					array(
						array( 'icon' => 'brand-facebook-f', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/devsigntechnologies/' ),
						array( 'icon' => 'brand-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/devsigntechnologies/' ),
						array( 'icon' => 'brand-linkedin', 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/devsign-technologies/' ),
						array( 'icon' => 'brand-x-twitter', 'label' => 'X', 'url' => '' ),
					)
				),
				'footer_map_show'   => $toggle( __( 'Show map', 'devsign-core' ) ),
				'footer_map_title'  => $text( __( 'Map heading', 'devsign-core' ), 'Our Location' ),
				'footer_map'        => array(
					'type'    => 'map',
					'label'   => __( 'Map location', 'devsign-core' ),
					'default' => 'Devsign Academy IT Training Center, Bharatpur',
					'help'    => __( 'Type the place name or address as you would search it in Google Maps, or paste the code from Google Maps → Share → Embed a map.', 'devsign-core' ),
				),
				'footer_map_gray'   => $toggle( __( 'Grey map (colour on hover)', 'devsign-core' ) ),
				'footer_copyright'  => $text( __( 'Copyright', 'devsign-core' ), '© {year} Devsign Technologies. All rights reserved.', __( '{year} becomes the current year.', 'devsign-core' ) ),
				'footer_bg'         => $color( __( 'Background', 'devsign-core' ), '#1f2937' ),
				'footer_glow'       => $color( __( 'Gradient colour', 'devsign-core' ), '#10b981' ),
				'float_buttons'     => array(
					'type'    => 'repeater',
					'label'   => __( 'Floating buttons', 'devsign-core' ),
					'help'    => __( 'Shown at the bottom right of every page. Call and WhatsApp use the phone number from the Contact tab.', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'phone', 'source' => 'phone', 'label' => 'Call us', 'url' => '', 'color' => '#2b7fff' ),
						array( 'icon' => 'brand-whatsapp', 'source' => 'whatsapp', 'label' => 'Chat on WhatsApp', 'url' => '', 'color' => '#25d366' ),
					),
					'fields'  => array(
						'icon'   => $icon(),
						'source' => array(
							'type'    => 'select',
							'label'   => __( 'Action', 'devsign-core' ),
							'options' => array(
								'custom'   => __( 'Own link', 'devsign-core' ),
								'phone'    => __( 'Call', 'devsign-core' ),
								'whatsapp' => __( 'WhatsApp', 'devsign-core' ),
								'email'    => __( 'Email', 'devsign-core' ),
							),
						),
						'label'  => $text( __( 'Name', 'devsign-core' ) ),
						'url'    => $url( __( 'Own link', 'devsign-core' ) ),
						'color'  => $color( __( 'Colour', 'devsign-core' ), '#2b7fff' ),
					),
				),
				'float_top'         => $toggle( __( 'Show "back to top" button', 'devsign-core' ) ),
			),
		),
	);
	return $schema;
}

/**
 * All settings fields as a flat list.
 *
 * @return array<string,array>
 */
function devsign_settings_fields() {
	static $flat = null;
	if ( null === $flat ) {
		$flat = array();
		foreach ( devsign_settings_schema() as $tab ) {
			$flat += $tab['fields'];
		}
	}
	return $flat;
}
