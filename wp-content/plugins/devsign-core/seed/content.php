<?php
/**
 * Starter content taken from devsigntechnologies.com.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

$logo = static function ( $title, $file, $height ) {
	return array( 'title' => $title, 'image' => $file, 'meta' => array( 'height' => $height ) );
};
$step = static function ( $title, $text, $icon, $color ) {
	return array( 'title' => $title, 'excerpt' => $text, 'meta' => compact( 'icon', 'color' ) );
};
$faq = static function ( $title, $content ) {
	return array( 'title' => $title, 'content' => $content );
};
$card = static function ( $title, $image, $excerpt, $content = '' ) {
	return array( 'title' => $title, 'image' => $image, 'excerpt' => $excerpt, 'content' => $content );
};
$pages   = require __DIR__ . '/services.php';
$service = static function ( $title, $image, $art, $excerpt ) use ( $card, $pages ) {
	$content = '';
	foreach ( $pages[ $art ]['content'] as $text ) {
		$content .= "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return array( 'meta' => array( 'art' => $art ) + $pages[ $art ]['meta'] ) + $card( $title, $image, $excerpt, trim( $content ) );
};

return array(
	'items'           => array(
		'ds_service'  => array(
			$service( 'Custom Software Development', 'service-website.png', 'software', 'We build tailored software solutions that simplify complex operations, automate workflows, and help businesses work smarter, faster, and more efficiently.' ),
			$service( 'Mobile App Development', 'service-developer.png', 'mobile', 'We create intuitive, high-performance mobile apps that connect businesses with their customers and turn ideas into engaging digital experiences.' ),
			$service( 'UI/UX Design & Audit', 'service-layout.png', 'design', 'We design and audit digital experiences to improve usability, clarity, and engagement helping businesses create products users love and trust.' ),
			$service( 'AI Development', 'service-ai.png', 'ai', 'We develop practical AI-powered solutions that streamline operations, solve complex challenges, and unlock new opportunities for your business.' ),
			$service( 'eCommerce Store', 'service-shopping-online.png', 'shop', 'We help businesses grow online with strategic digital marketing that builds visibility, engages the right audience, and drives meaningful results.' ),
			$service( 'WordPress CMS', 'service-website.png', 'cms', 'From business websites and blogs to e-commerce platforms and custom solutions, we create fast, responsive, secure, and easy-to-manage WordPress experiences tailored to your needs.' ),
		),
		'ds_solution' => array(
			$card( 'Startup', 'solution-startup.svg', 'We extend our support to emerging startups with proper consulting, training, and by offering affordable technical solutions that will help them streamline their business operations.' ),
			$card( 'SMEs', 'solution-business.svg', 'We help SMEs modernize their business with practical technology solutions that streamline operations, improve efficiency, and support sustainable growth.' ),
			$card( 'Corporate Business', 'solution-corporate.svg', 'We help corporate businesses leverage technology to optimize operations, strengthen their digital presence, and build scalable solutions that support long-term growth.' ),
			$card( 'Government', 'solution-government.svg', 'We help government organizations modernize public services with secure, scalable, and accessible digital solutions that improve efficiency, transparency, and citizen experiences.' ),
		),
		'ds_client'   => array(
			$logo( 'AllSafeIT', 'client-allsafeit.webp', 44 ),
			$logo( 'Growth Digital', 'client-growth-digital.webp', 33 ),
			$logo( 'Beautiful Mind Rehabilitation Center', 'client-beautiful-mind.webp', 43 ),
			$logo( 'BHC', 'client-bhc.webp', 50 ),
			$logo( 'Devsign Academy', 'client-devsign-academy.webp', 31 ),
			$logo( 'Jobshine', 'client-jobshine.svg', 41 ),
		),
		'ds_tech'     => array(
			$logo( 'Shopify', 'tech-shopify.webp', 50 ),
			$logo( 'Next.js', 'tech-nextjs.svg', 44 ),
			$logo( 'PHP', 'tech-php.svg', 35 ),
			$logo( 'React', 'tech-react.svg', 43 ),
			$logo( 'Python', 'tech-python.svg', 33 ),
			$logo( 'WordPress', 'tech-wordpress.svg', 47 ),
			$logo( 'JavaScript', 'tech-javascript.svg', 49 ),
			$logo( 'Relume', 'tech-relume.svg', 44 ),
			$logo( 'Technology (rename me)', 'tech-q.svg', 40 ),
			$logo( 'MongoDB', 'tech-mongodb.webp', 70 ),
			$logo( 'Zoho', 'tech-zoho.webp', 44 ),
			$logo( 'Node.js', 'tech-nodejs.svg', 48 ),
			$logo( 'Laravel', 'tech-laravel.svg', 48 ),
			$logo( 'Elementor', 'tech-elementor.svg', 47 ),
			$logo( 'Vue.js', 'tech-vue.svg', 44 ),
			$logo( 'Figma', 'tech-figma.webp', 50 ),
		),
		'ds_step'     => array(
			$step( 'Discuss', 'We listen to your goals, study your needs, and research your market and audience.', 'line-users-round', 'green' ),
			$step( 'Deliver', 'We create a strategy, explore creative ideas and plan the best approach for your project.', 'line-lightbulb', 'blue' ),
			$step( 'Discover', 'Our team brings the plan to life with clean design, solid development and the latest technologies.', 'line-laptop-minimal', 'blue' ),
			$step( 'Design', 'We test everything, make sure it’s perfect, and launch it smoothly for your users.', 'line-monitor-code', 'blue' ),
			$step( 'Development', 'We provide ongoing support, updates and help you scale for long success.', 'line-rocket', 'green' ),
		),
		'ds_faq'      => array(
			$faq( 'What services does Devsign Technologies offer?', 'Devsign Technologies provides complete software and digital solutions, including custom software development, website development, mobile app development, UI/UX design, digital marketing, graphic design, branding, e-commerce solutions, and AI-powered business solutions.' ),
			$faq( 'What types of businesses do you work with?', 'We work with startups, small and medium-sized businesses, enterprises, educational institutions, and organizations across different industries. Whether you’re launching a new idea or transforming an existing business, we can help.' ),
			$faq( 'How much does it cost to develop a website or software?', 'The cost depends on your project requirements, complexity, features, technology, and timeline. We evaluate your needs and provide a customized proposal with a clear scope and estimated budget before starting.' ),
			$faq( 'How long does it take to complete a project?', 'Project timelines vary depending on the scope and complexity. A standard business website may take a few weeks, while custom software and mobile applications may require several months. We provide an estimated timeline after understanding your requirements.' ),
			$faq( 'Do you provide customized software solutions?', 'Yes. We specialize in developing customized software based on your business requirements. From business management systems and CRM platforms to enterprise applications, we build solutions designed around your workflows and goals.' ),
		),
	),
	'pages'           => array(
		'home'       => array( 'title' => 'Home' ),
		'about-us'   => array( 'title' => 'About Us', 'template' => 'page-templates/about.php' ),
		'blog'       => array( 'title' => 'Blog' ),
		'contact-us' => array( 'title' => 'Contact Us', 'template' => 'page-templates/contact.php' ),
	),
	'images'          => array(
		'about_image1' => array( 'about-1.jpg', 'Developer working on a laptop' ),
		'about_image2' => array( 'about-2.jpg', 'Devsign at WordCamp Nepal' ),
		'about_image3' => array( 'about-3.jpg', 'Devsign Academy sign on a meeting table' ),
		'about_image4' => array( 'about-4.jpg', 'Team member giving a presentation about design' ),
		'quote_photo'  => array( 'dipendra-sir.jpeg', 'Dipendra Sunwar' ),
		'footer_logo'  => array( 'logo-white.svg', 'Devsign Technologies' ),
	),
	'footer_services' => array(
		'Web Development'        => 'WordPress CMS',
		'Mobile App Development' => 'Mobile App Development',
		'UI/UX Design'           => 'UI/UX Design & Audit',
		'AI Solutions'           => 'AI Development',
		'Cloud Services'         => '',
		'IT Consulting'          => '',
	),
);
