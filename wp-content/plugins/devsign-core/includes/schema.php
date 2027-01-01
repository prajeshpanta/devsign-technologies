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
		'ds_industry' => array(
			'one'      => __( 'Industry', 'devsign-core' ),
			'many'     => __( 'Industries', 'devsign-core' ),
			'icon'     => 'dashicons-networking',
			'supports' => array( 'title', 'editor', 'excerpt', 'page-attributes', 'revisions' ),
			'public'   => true,
			'slug'     => 'industries',
			'classic'  => true,
			'hint'     => __( 'Title = name of the industry, excerpt = short introduction, content = more text for the page of the industry (optional). Drag the list to change the order. Shown on the home page and on the Industries page.', 'devsign-core' ),
		),
		'ds_project'  => array(
			'one'      => __( 'Project', 'devsign-core' ),
			'many'     => __( 'Projects', 'devsign-core' ),
			'icon'     => 'dashicons-portfolio',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'public'   => true,
			'slug'     => 'our-work',
			'classic'  => true,
			'hint'     => __( 'Shown on the Our Work page. Title = name of the client or project, excerpt = one sentence for the card, content = the story of the project, featured image = screenshot of the website (1440 × 900). Drag the list to change the order. Publish only work your team has done and may show.', 'devsign-core' ),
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
		'ds_team'     => array(
			'one'      => __( 'Team Member', 'devsign-core' ),
			'many'     => __( 'Team', 'devsign-core' ),
			'icon'     => 'dashicons-businessperson',
			'supports' => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Title = name, excerpt = short text about the person, featured image = square photo (at least 400 × 400). Without a photo the first letters of the name are shown. Drag the list to change the order. Shown on the About page.', 'devsign-core' ),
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
		'ds_popup'    => array(
			'one'      => __( 'Popup', 'devsign-core' ),
			'many'     => __( 'Popups', 'devsign-core' ),
			'icon'     => 'dashicons-megaphone',
			'supports' => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			'hint'     => __( 'Title = heading of the popup, featured image = poster (upright, best size 1440 × 1800), excerpt = message. A popup needs an image or a message; it can have both. Publish = on, draft = off. To start later, choose a future date beside "Publish". Drag the list to change the order.', 'devsign-core' ),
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
					'web'      => __( 'Web design', 'devsign-core' ),
					'security' => __( 'Security', 'devsign-core' ),
					'cloud'    => __( 'Hosting and cloud', 'devsign-core' ),
					'brand'    => __( 'Branding', 'devsign-core' ),
					'email'    => __( 'Email', 'devsign-core' ),
					'marketing' => __( 'Marketing', 'devsign-core' ),
				),
			),
			'art_image' => array( 'type' => 'image', 'label' => __( 'Own picture', 'devsign-core' ), 'help' => __( 'Optional. Replaces the card illustration and is shown beside the introduction of the service page. Wide images work best (1600 × 800).', 'devsign-core' ) ),
			'icon'      => $icon,
			'menu_icon' => array( 'type' => 'icon', 'label' => __( 'Icon in the header menu', 'devsign-core' ), 'default' => '', 'help' => __( 'Leave empty to use the icon that belongs to the card illustration.', 'devsign-core' ) ),
			'menu_text' => array( 'type' => 'text', 'label' => __( 'Text in the header menu', 'devsign-core' ), 'help' => __( 'One short line, up to about 45 characters. Leave empty to use the beginning of the excerpt.', 'devsign-core' ) ),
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
		'ds_industry' => array(
			'icon'      => array( 'type' => 'icon', 'label' => __( 'Icon', 'devsign-core' ), 'default' => 'line-layers' ),
			'card_icon' => array( 'type' => 'icon', 'label' => __( 'Icon on the cards', 'devsign-core' ), 'default' => '', 'help' => __( 'Leave empty to use the two-colour icon that belongs to this industry, or the icon above when there is none.', 'devsign-core' ) ),
			'tagline'   => array( 'type' => 'text', 'label' => __( 'Tagline', 'devsign-core' ), 'help' => __( 'One short line below the name.', 'devsign-core' ) ),
			'solutions' => array(
				'type'   => 'repeater',
				'label'  => __( 'Solutions', 'devsign-core' ),
				'help'   => __( 'Five look best. The first three names are also shown on the card on the home page.', 'devsign-core' ),
				'fields' => array(
					'icon'  => array( 'type' => 'icon', 'label' => __( 'Icon', 'devsign-core' ), 'default' => 'line-circle-check' ),
					'title' => array( 'type' => 'text', 'label' => __( 'Title', 'devsign-core' ) ),
					'text'  => array( 'type' => 'textarea', 'rows' => 2, 'label' => __( 'Text', 'devsign-core' ) ),
				),
			),
			'services'  => array( 'type' => 'text', 'label' => __( 'Related services', 'devsign-core' ), 'help' => __( 'The last part of the address of each service, separated by commas, e.g. custom-software-development.', 'devsign-core' ) ),
			'projects'  => array( 'type' => 'text', 'label' => __( 'Show projects from', 'devsign-core' ), 'help' => __( 'Separated by commas. Projects with one of these words in their Industry field appear on the page.', 'devsign-core' ) ),
		),
		'ds_project'  => array(
			'kind'       => array( 'type' => 'text', 'label' => __( 'Type of project', 'devsign-core' ), 'help' => __( 'e.g. Website, Web App or Mobile App. Each type gets a filter button on the Our Work page.', 'devsign-core' ) ),
			'industry'   => array( 'type' => 'text', 'label' => __( 'Industry', 'devsign-core' ), 'help' => __( 'e.g. Healthcare', 'devsign-core' ) ),
			'location'   => array( 'type' => 'text', 'label' => __( 'Location', 'devsign-core' ), 'help' => __( 'e.g. Bharatpur, Nepal', 'devsign-core' ) ),
			'url'        => array( 'type' => 'url', 'label' => __( 'Website', 'devsign-core' ), 'help' => __( 'For the Visit Website button. Leave empty to hide the button.', 'devsign-core' ) ),
			'services'   => array( 'type' => 'text', 'label' => __( 'Services', 'devsign-core' ), 'help' => __( 'What your team did, separated by commas.', 'devsign-core' ) ),
			'logo'       => array( 'type' => 'image', 'label' => __( 'Client logo (optional)', 'devsign-core' ), 'help' => __( 'Shown beside the name on the card and on the project page. Transparent PNG, WebP or SVG.', 'devsign-core' ) ),
			'phone'      => array( 'type' => 'image', 'label' => __( 'Phone screenshot (optional)', 'devsign-core' ), 'help' => __( 'Upright, best size: 780 × 1688 pixels.', 'devsign-core' ) ),
			'screens'    => array( 'type' => 'gallery', 'label' => __( 'Screenshots', 'devsign-core' ), 'help' => __( 'Move in a strip across the page. Four or more, 1440 × 900 pixels.', 'devsign-core' ) ),
			'built_text' => array( 'type' => 'textarea', 'rows' => 2, 'label' => __( 'What we built: introduction', 'devsign-core' ) ),
			'built'      => array(
				'type'   => 'repeater',
				'label'  => __( 'What we built', 'devsign-core' ),
				'help'   => __( 'Three fit in one row; six or three look best. The two-tone icons match the design.', 'devsign-core' ),
				'fields' => array(
					'icon'  => array( 'type' => 'icon', 'label' => __( 'Icon', 'devsign-core' ), 'default' => 'duo-star' ),
					'title' => array( 'type' => 'text', 'label' => __( 'Title', 'devsign-core' ) ),
					'text'  => array( 'type' => 'textarea', 'rows' => 2, 'label' => __( 'Text', 'devsign-core' ) ),
				),
			),
			'tech'       => array(
				'type'   => 'repeater',
				'label'  => __( 'Technology', 'devsign-core' ),
				'help'   => __( 'A name from the Technologies list is shown with its logo.', 'devsign-core' ),
				'fields' => array(
					'name' => array( 'type' => 'text', 'label' => __( 'Name', 'devsign-core' ) ),
					'text' => array( 'type' => 'text', 'label' => __( 'Used for', 'devsign-core' ) ),
					'logo' => array( 'type' => 'image', 'label' => __( 'Logo (only if it is not in the Technologies list)', 'devsign-core' ) ),
				),
			),
			'quote'      => array( 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Words of the client (optional)', 'devsign-core' ), 'help' => __( 'Only a real quote, with the permission of the client.', 'devsign-core' ) ),
			'quote_name' => array( 'type' => 'text', 'label' => __( 'Name and position', 'devsign-core' ) ),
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
		'ds_team'     => array(
			'role'     => array( 'type' => 'text', 'label' => __( 'Designation', 'devsign-core' ), 'help' => __( 'e.g. Full Stack Mentor', 'devsign-core' ) ),
			'linkedin' => array( 'type' => 'url', 'label' => __( 'LinkedIn profile (optional)', 'devsign-core' ) ),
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
		'ds_popup'    => array(
			'link'    => array( 'type' => 'url', 'label' => __( 'Link', 'devsign-core' ), 'help' => __( 'Opens with a click on the image or the first button. May stay empty. #request-quote opens the quote form.', 'devsign-core' ) ),
			'button'  => array( 'type' => 'text', 'label' => __( 'Button label', 'devsign-core' ), 'help' => __( 'e.g. Register. Without a label or a link there is no button.', 'devsign-core' ) ),
			'link2'   => array( 'type' => 'url', 'label' => __( 'Second button link', 'devsign-core' ) ),
			'button2' => array( 'type' => 'text', 'label' => __( 'Second button label', 'devsign-core' ), 'help' => __( 'e.g. Join Now. Optional; this one gets the brand colours.', 'devsign-core' ) ),
			'where'   => array(
				'type'    => 'select',
				'label'   => __( 'Shown on', 'devsign-core' ),
				'default' => 'home',
				'options' => array(
					'home'  => __( 'Home page', 'devsign-core' ),
					'all'   => __( 'All pages', 'devsign-core' ),
					'pages' => __( 'Chosen pages (fill in below)', 'devsign-core' ),
				),
			),
			'pages'   => array( 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Chosen pages', 'devsign-core' ), 'help' => __( 'One address per line, e.g. /about-us/ or /services/. Only used with "Chosen pages".', 'devsign-core' ) ),
			'often'   => array(
				'type'    => 'select',
				'label'   => __( 'How often', 'devsign-core' ),
				'default' => 'always',
				'options' => array(
					'always' => __( 'Every time the website is opened or reloaded', 'devsign-core' ),
					'day'    => __( 'Once a day for each visitor', 'devsign-core' ),
					'once'   => __( 'Only once for each visitor', 'devsign-core' ),
				),
			),
			'until'   => array( 'type' => 'date', 'label' => __( 'Last day', 'devsign-core' ), 'help' => __( 'After this day the popup stays away by itself. Empty = no end.', 'devsign-core' ) ),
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
		'industries' => __( 'Industries', 'devsign-core' ),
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
 * Sections of the About page that can be reordered or hidden.
 *
 * @return array<string,string>
 */
function devsign_about_sections() {
	return array(
		'about'  => __( 'Who we are', 'devsign-core' ),
		'goal'   => __( 'Our goal', 'devsign-core' ),
		'story'  => __( 'Origin story', 'devsign-core' ),
		'ceo'    => __( 'Message from the CEO', 'devsign-core' ),
		'values' => __( 'Core values', 'devsign-core' ),
		'giving' => __( 'Giving back', 'devsign-core' ),
		'team'   => __( 'Team', 'devsign-core' ),
		'why'    => __( 'Why choose us', 'devsign-core' ),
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
	$video = static function ( $label, $help = '' ) {
		return array( 'type' => 'video', 'label' => $label, 'default' => 0, 'help' => $help );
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
	$about_sections = array();
	foreach ( array_keys( devsign_about_sections() ) as $key ) {
		$about_sections[] = array( 'section' => $key, 'show' => 'why' === $key ? 0 : 1 );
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
				'header_services_title' => $text( __( 'Services menu: title', 'devsign-core' ), 'What We Do' ),
				'header_services_text'  => $area( __( 'Services menu: text', 'devsign-core' ), 'We plan, design and build digital products around your business, and support them after launch.' ),
				'header_services_label' => $text( __( 'Services menu: link to all services', 'devsign-core' ), 'See all services' ),
				'header_industries_label' => $text( __( 'Services menu: link to the industries', 'devsign-core' ), 'Explore industries' ),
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
				'hero_cta_url'     => $url( __( 'Main button link', 'devsign-core' ), '', __( 'Leave empty to open the quote request.', 'devsign-core' ) ),
				'hero_cta2_label'  => $text( __( 'Second button label', 'devsign-core' ), 'See what we build' ),
				'hero_cta2_url'    => $url( __( 'Second button link', 'devsign-core' ), '/services/' ),
				'hero_marquee'     => $toggle( __( 'Show the moving technology strip', 'devsign-core' ), 0 ),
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
				'about_page_title' => $text( __( 'About page: headline', 'devsign-core' ), 'Building Digital Experiences. *Empowering Businesses Through Technology.*', __( 'Shown at the top of the About page with the text below and the counters. Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'about_page_text'  => $area( __( 'About page: text', 'devsign-core' ), 'Devsign Technologies is a complete software and digital solutions company helping businesses transform ideas into meaningful digital products.' ),
				'about_title'   => $text( __( 'Heading', 'devsign-core' ), 'Who Is *Devsign Technologies*?', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'about_heading' => $area( __( 'Introduction', 'devsign-core' ), 'Devsign Technologies is a software development and digital transformation company committed to helping businesses innovate, grow, and stay competitive in an increasingly digital world.' ),
				'about_text'    => $area( __( 'Text', 'devsign-core' ), 'As a software company in Chitwan, we build websites, mobile apps, custom software and AI tools for startups, SMEs, enterprises and organisations.', $html_help ),
				'about_page_intro' => $area( __( 'About page: introduction', 'devsign-core' ), 'Devsign Technologies is a technology and digital solutions company based in Bharatpur, Chitwan, Nepal, helping businesses turn ideas into meaningful digital experiences.', __( 'Replaces the introduction above on the About page. Leave empty to show the same one as on the home page.', 'devsign-core' ) ),
				'about_page_label' => $text( __( 'About page: small title of the introduction', 'devsign-core' ), 'Who We Are' ),
				'about_page_heading' => $text( __( 'About page: heading of the introduction', 'devsign-core' ), 'Your Technology Partner for *Digital Innovation and Business Growth.*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'about_page_story' => array( 'rows' => 7 ) + $area( __( 'About page: longer text', 'devsign-core' ), "Since 2016, we have been combining technology, creativity, and strategic thinking to develop digital solutions that solve real business challenges. From custom software and website development to UI/UX design and digital marketing, we help businesses establish, improve, and grow their digital presence.\n\nOur approach goes beyond delivering projects. We focus on understanding business needs, creating user-friendly solutions, and building technology that delivers long-term value.\n\nWhether you are a startup, growing business, or established organization, we bring the expertise and commitment to move your ideas forward.", __( 'Replaces the text above on the About page. Leave an empty line between paragraphs.', 'devsign-core' ) ),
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
				'about_video'   => $video( __( 'Video (top)', 'devsign-core' ), __( 'Shown on the home page and the About page. Plays by itself without sound, again and again, in place of the large photo. MP4, 16:9, best 1280 × 720 pixels and below 15 MB. Without a video the large photo is shown.', 'devsign-core' ) ),
				'about_video_poster' => $image( __( 'Picture before the video starts', 'devsign-core' ), __( 'Shown 16:9. Best size: 1280 × 720 pixels.', 'devsign-core' ) ),
				'about_video_label' => $text( __( 'What the video shows', 'devsign-core' ), 'Film about Devsign Technologies: our team, our services and our work', __( 'Read aloud to visitors who cannot see the video.', 'devsign-core' ) ),
				'about_image2'  => $image( __( 'Large photo (top)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1600 × 1200 pixels. Shown only while no video is chosen.', 'devsign-core' ) ),
				'about_image1'  => $image( __( 'Small photo (left)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1200 × 900 pixels.', 'devsign-core' ) ),
				'about_image4'  => $image( __( 'Small photo (right)', 'devsign-core' ), __( 'Shown 4:3. Best size: 1200 × 900 pixels.', 'devsign-core' ) ),
				'quote_text'    => $area( __( 'CEO message: text', 'devsign-core' ), 'Technology is not just about code. It is about <b>solving real problems</b>, creating meaningful experiences, and <b>driving growth</b> for businesses and communities.', __( 'Shown large on the home page and the About page. Put important words between <b> and </b>.', 'devsign-core' ) ),
				'quote_name'    => $text( __( 'CEO message: name', 'devsign-core' ), 'Dipendra Sunuwar' ),
				'quote_role'    => $text( __( 'CEO message: role', 'devsign-core' ), 'CEO/Founder, Devsign Technologies' ),
				'quote_photo'   => $image( __( 'CEO message: photo', 'devsign-core' ), __( 'Shown square. At least 600 pixels wide.', 'devsign-core' ) ),
				'team_eyebrow'   => $text( __( 'Team (About page): small title', 'devsign-core' ), 'Meet Our Team' ),
				'team_icon'      => $pick( __( 'Team: small title icon', 'devsign-core' ), 'users' ),
				'team_heading'   => $text( __( 'Team: heading', 'devsign-core' ), 'The People *Behind Devsign*', __( 'Words between *stars* get the brand colours. The people themselves are in the Team menu.', 'devsign-core' ) ),
				'team_text'      => $area( __( 'Team: text', 'devsign-core' ), 'The people who plan, design, build and support your project.' ),
				'values_eyebrow' => $text( __( 'Core values (About page): small title', 'devsign-core' ), 'Our Core Values' ),
				'values_icon'    => $pick( __( 'Core values: small title icon', 'devsign-core' ), 'star' ),
				'values_heading' => $text( __( 'Core values: heading', 'devsign-core' ), 'The Principles Behind *Everything We Build.*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'values_text'    => $area( __( 'Core values: text', 'devsign-core' ), 'Our values shape how we think, work, collaborate, and deliver. They guide our relationships with clients, our team, and the communities we serve.' ),
				'values_items'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Core values: list', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'line-lightbulb', 'title' => 'Innovation & Creativity', 'text' => 'We embrace new ideas, explore better possibilities, and use creativity to develop meaningful digital solutions.', 'more' => '' ),
						array( 'icon' => 'line-gem', 'title' => 'Quality & Excellence', 'text' => 'We believe good work comes from attention to detail, continuous improvement, and a commitment to delivering quality.', 'more' => '' ),
						array( 'icon' => 'line-user-heart', 'title' => 'Client-Centric Approach', 'text' => 'We listen, understand, and collaborate closely with our clients to create solutions that align with their goals.', 'more' => '' ),
						array( 'icon' => 'line-shield-check', 'title' => 'Integrity & Transparency', 'text' => 'We value honest communication, accountability, and building relationships based on trust.', 'more' => '' ),
						array( 'icon' => 'line-sprout', 'title' => 'Continuous Learning', 'text' => 'Technology never stops evolving, and neither do we. We encourage learning, experimentation, and professional development.', 'more' => '' ),
						array( 'icon' => 'line-heart-handshake', 'title' => 'Collaboration & Growth', 'text' => 'We believe great things happen when people share ideas, support each other, and work towards common goals.', 'more' => '' ),
					),
					'fields'  => array(
						'icon'  => $icon(),
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $text( __( 'Main sentence (optional)', 'devsign-core' ) ),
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
		'story'    => array(
			'label'  => __( 'About page', 'devsign-core' ),
			'fields' => array(
				'about_sections' => array(
					'type'       => 'repeater',
					'label'      => __( 'About page sections', 'devsign-core' ),
					'help'       => __( 'Drag to reorder, untick to hide. The texts of the introduction, team, values and CEO message are in the About tab.', 'devsign-core' ),
					'default'    => $about_sections,
					'keep_empty' => true,
					'fields'     => array(
						'section' => array( 'type' => 'select', 'label' => __( 'Section', 'devsign-core' ), 'options' => devsign_about_sections() ),
						'show'    => array( 'type' => 'toggle', 'label' => __( 'Visible', 'devsign-core' ), 'default' => 1 ),
					),
				),
				'goal_eyebrow'   => $text( __( 'Goal: small title', 'devsign-core' ), 'Our Goal' ),
				'goal_icon'      => $pick( __( 'Goal: small title icon', 'devsign-core' ), 'lightbulb' ),
				'goal_heading'   => $text( __( 'Goal: heading', 'devsign-core' ), 'Making Technology *Meaningful, Accessible, and Impactful.*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'goal_lead'      => $area( __( 'Goal: large statement', 'devsign-core' ), 'Our goal is to *empower businesses* through innovative, practical, and reliable digital solutions.', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'goal_text'      => $area( __( 'Goal: text', 'devsign-core' ), 'We believe technology should simplify business operations, improve customer experiences, and create opportunities for sustainable growth.' ),
				'goal_intro'     => $area( __( 'Goal: sentence above the points', 'devsign-core' ), 'We aim to become a trusted technology partner for businesses in Nepal and beyond by:' ),
				'goal_items'     => array(
					'type'    => 'repeater',
					'label'   => __( 'Goal: points', 'devsign-core' ),
					'help'    => __( 'Three fit in one row. With five, the last two share the second row.', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'line-rocket', 'title' => 'Driving Digital Transformation', 'text' => 'Helping businesses adopt the right digital technologies.' ),
						array( 'icon' => 'line-palette', 'title' => 'Creating Better Experiences', 'text' => 'Designing intuitive and user-focused digital products.' ),
						array( 'icon' => 'line-target', 'title' => 'Solving Real Problems', 'text' => 'Building practical solutions that address actual business challenges.' ),
						array( 'icon' => 'line-lightbulb', 'title' => 'Empowering Innovation', 'text' => 'Turning ideas into scalable and sustainable digital solutions.' ),
						array( 'icon' => 'line-users-round', 'title' => 'Developing Future Talent', 'text' => 'Creating opportunities for learning, mentorship, and professional growth through <a href="https://devsignacademy.com/">Devsign Academy</a>.' ),
					),
					'fields'  => array(
						'icon'  => $icon(),
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $area( __( 'Text', 'devsign-core' ), '', $html_help ),
					),
				),
				'story_eyebrow'  => $text( __( 'Origin story: small title', 'devsign-core' ), 'Our Origin Story' ),
				'story_icon'     => $pick( __( 'Origin story: small title icon', 'devsign-core' ), 'calendar-days' ),
				'story_heading'  => $text( __( 'Origin story: heading', 'devsign-core' ), 'It Started with a Vision. *Today, We Build What’s Next.*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'story_lead'     => $area( __( 'Origin story: large statement', 'devsign-core' ), 'Devsign Technologies began its journey on December 6, 2016, with a simple vision: to create meaningful digital solutions and make technology more accessible to businesses.' ),
				'story_text'     => array( 'rows' => 9 ) + $area( __( 'Origin story: paragraphs', 'devsign-core' ), "<b>What started as a small initiative</b> driven by creativity, curiosity, and a passion for technology gradually evolved into a technology and digital solutions company.\n\n<b>Throughout our journey,</b> we have embraced new technologies, explored creative possibilities, worked with diverse businesses, and continuously expanded our capabilities.\n\n<b>Our journey has never been just about building websites or developing software.</b> It has been about solving problems, creating opportunities, nurturing talent, and helping businesses move forward.", __( 'Beside the statement. Leave an empty line between paragraphs; three look best. Put important words between <b> and </b>.', 'devsign-core' ) ),
				'story_close'    => $area( __( 'Origin story: text below the milestones', 'devsign-core' ), 'Today, Devsign Technologies continues to grow with the same founding spirit, combining design, technology, and innovation to shape better digital experiences.' ),
				'story_end'      => $text( __( 'Origin story: closing line', 'devsign-core' ), 'And this is *just the beginning.*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'story_items'    => array(
					'type'    => 'repeater',
					'label'   => __( 'Origin story: milestones', 'devsign-core' ),
					'help'    => __( 'In order of time. Three to five look best.', 'devsign-core' ),
					'default' => array(
						array( 'year' => '2016', 'title' => 'The start in Chitwan', 'text' => 'Devsign Technologies is founded in Bharatpur to design and build websites, software and brands.' ),
						array( 'year' => '2019', 'title' => 'First WordCamp in Bharatpur', 'text' => 'We are a <a href="https://bharatpur.wordcamp.org/2019/thank-you-devsign-for-being-bronze-sponsor/">Bronze Sponsor</a> of the city’s first WordCamp, and our founder is one of the <a href="https://bharatpur.wordcamp.org/2019/organizer/dipendra-sunuwar-sponsor-wrangler/">organisers</a>.' ),
						array( 'year' => '2025', 'title' => 'Back on the stage', 'text' => 'Our founder speaks on UX writing at <a href="https://nepal.wordcamp.org/2025/speaker/dipendra-sunuwar/">WordCamp Nepal</a>. We return to WordCamp Bharatpur as <a href="https://bharatpur.wordcamp.org/2025/a-big-thank-you-to-our-silver-sponsor-devsign-technologies/">Silver Sponsor</a>.' ),
						array( 'year' => 'Today', 'title' => 'More than websites', 'text' => 'We work for clients in education, tourism, real estate and retail, and train new talent at <a href="https://devsignacademy.com/">Devsign Academy</a>.' ),
					),
					'fields'  => array(
						'year'  => $text( __( 'Year', 'devsign-core' ) ),
						'title' => $text( __( 'Title', 'devsign-core' ) ),
						'text'  => $area( __( 'Text', 'devsign-core' ), '', $html_help ),
					),
				),
				'giving_eyebrow' => $text( __( 'Giving back: small title', 'devsign-core' ), 'Giving Back' ),
				'giving_icon'    => $pick( __( 'Giving back: small title icon', 'devsign-core' ), 'handshake' ),
				'giving_heading' => $text( __( 'Giving back: heading', 'devsign-core' ), 'We Sponsor and *Contribute*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'giving_text'    => $area( __( 'Giving back: text', 'devsign-core' ), 'We learned a lot from communities that share what they know. Supporting them is our way of passing it on.' ),
				'giving_image'   => $image( __( 'Giving back: photo', 'devsign-core' ), __( 'Shown 4:3. Best size: 1200 × 900 pixels.', 'devsign-core' ) ),
				'giving_slides'  => array( 'type' => 'gallery', 'label' => __( 'Giving back: moving photos', 'devsign-core' ), 'default' => '', 'help' => __( 'Two or more photos change by themselves and take the place of the single photo. Shown 3:2, best size: 1500 × 1000 pixels. Drag to reorder. The caption of a photo in the media library appears on it.', 'devsign-core' ) ),
				'giving_items'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Giving back: events and organisations', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'globe', 'title' => 'WordCamp', 'tag' => 'Sponsor 2019 and 2025', 'text' => 'The conference of the WordPress community. We sponsored WordCamp Bharatpur twice.', 'url' => 'https://bharatpur.wordcamp.org/2025/sponsor/devsign-technologies/' ),
						array( 'icon' => 'palette', 'title' => 'Think Purple – Design Circle', 'tag' => 'Meetup venue 2026', 'text' => 'A design community in Nepal for designers, product thinkers and makers. We hosted Purple Talks in our office.', 'url' => 'https://thinkpurple.site/' ),
						array( 'icon' => 'lightbulb', 'title' => 'Nepal Aaviskar Kendra', 'tag' => '', 'text' => 'The National Innovation Center, a non-profit that helps Nepali innovators turn their ideas into products.', 'url' => 'https://nicnepal.org/' ),
						array( 'icon' => 'location-dot', 'title' => 'Better Chitwan', 'tag' => '', 'text' => 'A voluntary youth initiative from Chitwan, active since 2015 in education, environment and health.', 'url' => 'https://betterchitwan.com/' ),
						array( 'icon' => 'graduation-cap', 'title' => 'SMC IT Club', 'tag' => '', 'text' => 'Students who explore technology together, outside the classroom.', 'url' => '' ),
					),
					'fields'  => array(
						'icon'  => $icon(),
						'logo'  => $image( __( 'Logo (optional, replaces the icon)', 'devsign-core' ) ),
						'title' => $text( __( 'Name', 'devsign-core' ) ),
						'tag'   => $text( __( 'Our part, e.g. Sponsor 2025', 'devsign-core' ) ),
						'text'  => $area( __( 'Text', 'devsign-core' ) ),
						'url'   => $url( __( 'Link (optional)', 'devsign-core' ) ),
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
				'reviews_team'     => $toggle( __( 'Reviews: these are voices of our own team', 'devsign-core' ), 0, __( 'Switch on when the people work at Devsign. Stars, the number of reviews and the average are then hidden, and the texts above should say that the team is speaking.', 'devsign-core' ) ),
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
				'services_eyebrow'  => $text( __( 'Services: small title', 'devsign-core' ), 'Our Services' ),
				'services_icon'      => $pick( __( 'Services: small title icon', 'devsign-core' ), 'laptop-code' ),
				'services_heading'  => $text( __( 'Services: heading', 'devsign-core' ), 'Services That Move Your *Business Forward*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'services_text'     => $area( __( 'Services: text', 'devsign-core' ), 'Websites, software, cloud and marketing that help your business work smarter and grow.' ),
				'services_list_heading' => $text( __( 'Services page: heading above the list', 'devsign-core' ), 'Explore Our *Digital Services*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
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
		'work'     => array(
			'label'  => __( 'Our Work', 'devsign-core' ),
			'fields' => array(
				'work_eyebrow'  => $text( __( 'Page: small title', 'devsign-core' ), 'Our Work' ),
				'work_icon'     => $pick( __( 'Page: small title icon', 'devsign-core' ), 'briefcase' ),
				'work_heading'  => $text( __( 'Page: heading', 'devsign-core' ), 'Websites Built for *Real Organisations*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'work_text'     => $area( __( 'Page: text', 'devsign-core' ), 'Explore our websites, platforms, and digital solutions, built with thoughtful design, reliable technology, and real-world needs in mind.' ),
				'work_all'      => $text( __( 'Filter: button for all projects', 'devsign-core' ), 'All' ),
				'work_view'     => $text( __( 'Button to the project page', 'devsign-core' ), 'View Project' ),
				'work_visit'    => $text( __( 'Button to the website', 'devsign-core' ), 'Visit Website' ),
				'work_empty'    => $area( __( 'Page: text without projects', 'devsign-core' ), 'Our projects will be shown here soon.' ),
				'work_about'    => $text( __( 'Project: overview heading', 'devsign-core' ), 'About the *Project*' ),
				'work_built'    => $text( __( 'Project: heading of the functions', 'devsign-core' ), 'What We *Built*' ),
				'work_tech'     => $text( __( 'Project: heading of the technology', 'devsign-core' ), 'Technology *Behind It*' ),
				'work_more'     => $text( __( 'Project: heading of other projects', 'devsign-core' ), 'More of *Our Work*' ),
				'work_all_link' => $text( __( 'Project: button to all projects', 'devsign-core' ), 'See All Projects' ),
			),
		),
		'request'    => array(
			'label'  => __( 'Quote request', 'devsign-core' ),
			'fields' => array(
				'request_show'    => $toggle( __( 'Open the quote request with the "Discuss your project" buttons', 'devsign-core' ), 1, __( 'When switched off, these buttons lead to the contact page. Any other link can open it too: use #request-quote as its address. Requests are stored under Messages.', 'devsign-core' ) ),
				'request_eyebrow' => $text( __( 'Small title', 'devsign-core' ), 'Request a Quote' ),
				'request_heading' => $text( __( 'Heading', 'devsign-core' ), 'Tell Us About *Your Project*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'request_text'    => $area( __( 'Text', 'devsign-core' ), 'Share what you need for your website, software, app or marketing. We will review it and contact you soon.' ),
				'request_budgets' => array(
					'type'    => 'repeater',
					'label'   => __( 'Budgets', 'devsign-core' ),
					'default' => array( array( 'text' => 'Below NPR 50,000' ), array( 'text' => 'NPR 50,000 to 100,000' ), array( 'text' => 'NPR 100,000 to 300,000' ), array( 'text' => 'NPR 300,000 to 500,000' ), array( 'text' => 'Above NPR 500,000' ), array( 'text' => 'Not sure yet' ) ),
					'fields'  => array( 'text' => $text( __( 'Budget', 'devsign-core' ) ) ),
				),
				'request_times'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Times', 'devsign-core' ),
					'default' => array( array( 'text' => '1 month' ), array( 'text' => '3 months' ), array( 'text' => '6 months' ) ),
					'fields'  => array( 'text' => $text( __( 'Time', 'devsign-core' ) ) ),
				),
				'request_button'  => $text( __( 'Button label', 'devsign-core' ), 'Request a Quote' ),
				'request_success' => $area( __( 'Success message', 'devsign-core' ), 'Thank you! We have received your request and will contact you soon.' ),
			),
		),
		'popup'      => array(
			'label'  => __( 'Popup', 'devsign-core' ),
			'fields' => array(
				'popup_show' => $toggle( __( 'Show popups', 'devsign-core' ), 1, __( 'Turns all popups on or off. Add and change them in the Popups menu on the left. They open when somebody opens or reloads the website, not while they move between the pages.', 'devsign-core' ) ),
				'popup_mode' => array(
					'type'    => 'select',
					'label'   => __( 'When there are several popups', 'devsign-core' ),
					'default' => 'turns',
					'options' => array(
						'turns' => __( 'Take turns: one each time the website is opened', 'devsign-core' ),
						'all'   => __( 'One after the other: closing one opens the next', 'devsign-core' ),
					),
				),
			),
		),
		'industries' => array(
			'label'  => __( 'Industries', 'devsign-core' ),
			'fields' => array(
				'industries_eyebrow'       => $text( __( 'Small title', 'devsign-core' ), 'Industries' ),
				'industries_icon'          => $pick( __( 'Small title icon', 'devsign-core' ), 'briefcase' ),
				'industries_heading'       => $text( __( 'Home page: heading', 'devsign-core' ), 'Explore Our *Industry Solutions*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'industries_text'          => $area( __( 'Home page: text', 'devsign-core' ), 'Every sector faces its own operational hurdles. We build custom digital systems that solve real industry challenges, streamline workflows, and drive long-term growth.' ),
				'industries_count'         => array( 'type' => 'number', 'label' => __( 'Home page: how many industries', 'devsign-core' ), 'default' => 5, 'help' => __( 'The first ones in the Industries list are shown. 0 shows all.', 'devsign-core' ) ),
				'industries_button'        => $text( __( 'Home page: button label', 'devsign-core' ), 'Explore Industries' ),
				'industries_open'          => $text( __( 'Cards: link to the industry', 'devsign-core' ), 'Explore Solutions' ),
				'industries_card_link'     => $text( __( 'Page: link on each card', 'devsign-core' ), 'Explore' ),
				'industries_book'          => $text( __( 'Consultation button', 'devsign-core' ), 'Book a Consultation', __( 'Opens the contact form with the industry already filled in.', 'devsign-core' ) ),
				'industries_title'         => $text( __( 'Page: headline', 'devsign-core' ), 'Digital Solutions Built for *Your Industry*' ),
				'industries_lead'          => $area( __( 'Page: text below the headline', 'devsign-core' ), 'Every sector faces its own operational hurdles. Our team at Devsign Technologies pairs thoughtful design, modern technology, and hands-on engineering to build custom digital systems that solve real industry challenges, streamline workflows, and drive long-term growth.' ),
				'industries_cta1'          => $text( __( 'Page: first button', 'devsign-core' ), 'Discuss Your Project' ),
				'industries_cta2'          => $text( __( 'Page: second button', 'devsign-core' ), 'Explore Industries' ),
				'industries_intro_heading' => $text( __( 'Page: introduction heading', 'devsign-core' ), 'Your Industry Challenges, *Our Digital Expertise*' ),
				'industries_intro_text'    => $area( __( 'Page: introduction text', 'devsign-core' ), 'A growing school, a busy hospital, and an expanding retail chain all need very different technology. We start by understanding your people, processes, and goals—then bring strategy, design, and engineering together to build a solution that fits seamlessly into how you actually work.' ),
				'industries_list_heading'  => $text( __( 'Page: heading above the cards', 'devsign-core' ), 'Explore Our *Industry Solutions*' ),
				'industries_other_title'   => $text( __( 'Page: tile after the last card, heading', 'devsign-core' ), 'Is your industry not on the list?' ),
				'industries_other_text'    => $area( __( 'Page: tile after the last card, text', 'devsign-core' ), 'Tell us how your organisation works today and what slows it down. We will look at it together and suggest a sensible first step.' ),
				'industries_steps_heading' => $text( __( 'Process: heading', 'devsign-core' ), 'From Industry Challenges to *Digital Solutions*' ),
				'industries_steps'         => array(
					'type'    => 'repeater',
					'label'   => __( 'Process: steps', 'devsign-core' ),
					'fields'  => array( 'icon' => $icon(), 'title' => $text( __( 'Title', 'devsign-core' ) ), 'text' => $area( __( 'Text', 'devsign-core' ) ) ),
					'default' => array(
						array( 'icon' => 'line-search', 'title' => 'Discover', 'text' => 'We unpack your business goals, user needs, existing systems, and operational bottlenecks.' ),
						array( 'icon' => 'line-clipboard-list', 'title' => 'Plan', 'text' => 'We define the project scope, recommend the right tech stack, and align on clear priorities.' ),
						array( 'icon' => 'line-pen-tool', 'title' => 'Design', 'text' => 'We map intuitive user flows and craft clean interfaces around the tasks your team and customers perform daily.' ),
						array( 'icon' => 'line-code-xml', 'title' => 'Develop', 'text' => 'Our engineers build, integrate, and rigorously test your solution against every agreed requirement.' ),
						array( 'icon' => 'line-rocket', 'title' => 'Launch & Support', 'text' => 'We handle a smooth rollout and partner with your team for ongoing maintenance and improvements.' ),
					),
				),
				'industries_end_heading'   => $text( __( 'Banner: heading', 'devsign-core' ), 'Ready to Move Your Industry Forward?' ),
				'industries_end_text'      => $area( __( 'Banner: text', 'devsign-core' ), 'Whether you’re replacing manual processes, launching a new digital service, or modernizing an existing platform, Devsign Technologies is ready to help you plan your next step. Share your challenges with us, and let’s explore what we can build together.' ),
				'industries_end_label1'    => $text( __( 'Banner: first button', 'devsign-core' ), 'Discuss Your Project' ),
				'industries_end_label2'    => $text( __( 'Banner: second button', 'devsign-core' ), 'Schedule a Meeting' ),
				'industry_solutions'       => $text( __( 'Single industry: heading of the solutions', 'devsign-core' ), 'What We Can *Build for You*' ),
				'industry_services'        => $text( __( 'Single industry: heading of the services', 'devsign-core' ), 'The Services *Behind It*' ),
				'industry_projects'        => $text( __( 'Single industry: heading of the projects', 'devsign-core' ), 'Our Work in *This Field*' ),
				'industry_more'            => $text( __( 'Single industry: heading of other industries', 'devsign-core' ), 'Other *Industries*' ),
				'industries_meta_title'    => $text( __( 'Search engines: page title', 'devsign-core' ), 'Industry Solutions & Digital Transformation | Devsign Technologies' ),
				'industries_meta_text'     => $area( __( 'Search engines: description', 'devsign-core' ), 'Discover tailored software, web, mobile, and AI solutions for education, healthcare, retail, finance, logistics, and more from Devsign Technologies.' ),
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
				'contact_map_show'  => $toggle( __( 'Map: show on the contact page', 'devsign-core' ) ),
				'contact_map_title' => $text( __( 'Map: heading', 'devsign-core' ), 'Find *Our Office*', __( 'Words between *stars* get the brand colours.', 'devsign-core' ) ),
				'contact_map'       => array(
					'type'    => 'map',
					'label'   => __( 'Map: location', 'devsign-core' ),
					'default' => 'Devsign Academy IT Training Center, Bharatpur',
					'help'    => __( 'Type the place name or address as you would search it in Google Maps, or paste the code from Google Maps → Share → Embed a map.', 'devsign-core' ),
				),
			),
		),
		'footer'   => array(
			'label'  => __( 'Footer', 'devsign-core' ),
			'menus'  => true,
			'fields' => array(
				'footer_logo'       => $image( __( 'Logo', 'devsign-core' ), __( 'A white or light logo works best on the dark background.', 'devsign-core' ) ),
				'footer_logo_width' => array( 'type' => 'number', 'label' => __( 'Logo width (px)', 'devsign-core' ), 'default' => 210 ),
				'footer_contacts'   => array(
					'type'    => 'repeater',
					'label'   => __( 'Contact lines', 'devsign-core' ),
					'help'    => __( 'Email and phone lines follow the Contact tab automatically.', 'devsign-core' ),
					'default' => array(
						array( 'icon' => 'envelope', 'source' => 'email', 'text' => '', 'url' => '', 'note' => 'Start email chat' ),
						array( 'icon' => 'phone', 'source' => 'phone', 'text' => '', 'url' => '', 'note' => 'Speak to an expert' ),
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
						'note'   => $text( __( 'Small text below', 'devsign-core' ) ),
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
				'footer_follow'     => $text( __( 'Text before the social icons', 'devsign-core' ), 'Follow us:' ),
				'footer_cta_heading' => $text( __( 'Call to action: heading', 'devsign-core' ), 'Have a Project *in Mind?*', __( 'Words between *stars* are green.', 'devsign-core' ) ),
				'footer_cta_text'    => $area( __( 'Call to action: text', 'devsign-core' ), 'Tell us what you want to build. Our team in Chitwan will help you plan it, design it and bring it online.' ),
				'footer_cta_label1'  => $text( __( 'Call to action: first button (opens the quote request)', 'devsign-core' ), 'Discuss Your Project' ),
				'footer_cta_label2'  => $text( __( 'Call to action: second button', 'devsign-core' ), 'Explore Our Work' ),
				'footer_cta_url2'    => $url( __( 'Call to action: second button link', 'devsign-core' ), '/our-work/' ),
				'footer_services_title'   => $text( __( 'Services column: heading', 'devsign-core' ), 'Services', __( 'Lists the first services. Empty hides the column.', 'devsign-core' ) ),
				'footer_industries_title' => $text( __( 'Industries column: heading', 'devsign-core' ), 'Industries', __( 'Lists the first industries. Empty hides the column.', 'devsign-core' ) ),
				'footer_count'            => array( 'type' => 'number', 'label' => __( 'Services and industries: how many each', 'devsign-core' ), 'default' => 8, 'help' => __( 'The order is the one of the services and industries themselves. 0 shows all.', 'devsign-core' ) ),
				'footer_copyright'  => $text( __( 'Copyright', 'devsign-core' ), '© {year} Devsign Technologies. All rights reserved.', __( '{year} becomes the current year.', 'devsign-core' ) ),
				'footer_bg'         => $color( __( 'Background', 'devsign-core' ), '#0a323f' ),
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
