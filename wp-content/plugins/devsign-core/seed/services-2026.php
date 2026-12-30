<?php
/**
 * The twelve services of December 2026. Applied once by includes/services-update.php.
 *
 * "was" holds the earlier texts: a title or card text that was edited in the meantime is left alone.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

$rows = static function ( $texts ) {
	return array_map(
		static function ( $text ) {
			return array( 'text' => $text );
		},
		$texts
	);
};
$table = static function ( $keys, $lines ) {
	return array_map(
		static function ( $line ) use ( $keys ) {
			return array_combine( $keys, $line );
		},
		$lines
	);
};
$features = array( 'icon', 'title', 'text' );
$changes  = array( 'before', 'after' );
$faqs     = array( 'question', 'answer' );

return array(
	array(
		'slug'    => 'web-design-development',
		'title'   => 'Web Design & Development',
		'excerpt' => 'Get a fast, mobile-responsive, SEO-ready website engineered around your business goals. We build corporate sites and custom web applications designed to attract qualified visitors, generate leads, and deliver effortless user experiences.',
		'content' => array(
			'Your website is often the first meeting with a new customer. In a few seconds they decide whether you look trustworthy and whether you offer what they need.',
			'We plan the pages around those questions, design them for your brand and build them to load quickly on every phone. When a website needs to do more, such as bookings, accounts or reports, we develop it as a web application.',
		),
		'meta'    => array(
			'art'              => 'web',
			'menu_text'        => 'Fast, SEO-ready websites and web apps',
			'intro_heading'    => 'A Website That *Works for You*',
			'fit'              => $rows( array( 'Your business has no website yet', 'Your website looks outdated or loads slowly', 'You get visitors but few enquiries' ) ),
			'features_heading' => 'What Goes Into *Your Website*',
			'features'         => $table(
				$features,
				array(
					array( 'line-layout-template', 'Design for your brand', 'Pages planned around your customers and drawn in your own style.' ),
					array( 'line-smartphone', 'Right on every screen', 'Layouts that are easy to read and use on phone, tablet and desktop.' ),
					array( 'line-rocket', 'Fast loading', 'Light pages and images, so visitors do not have to wait.' ),
					array( 'line-search', 'Ready for search engines', 'Clear structure, titles and descriptions that search engines understand.' ),
					array( 'line-app-window', 'Web applications', 'Bookings, customer accounts, dashboards and other special functions.' ),
					array( 'line-target', 'Paths to contact', 'Forms, calls and messages placed where visitors are ready to use them.' ),
				)
			),
			'changes_heading'  => 'From Online to *Useful*',
			'changes'          => $table(
				$changes,
				array(
					array( 'A website that only shows your address', 'Pages that answer questions and bring enquiries' ),
					array( 'Text that is hard to read on a phone', 'A layout made for small screens first' ),
					array( 'Visitors leave while the page loads', 'Quick pages, also on mobile data' ),
					array( 'Nobody knows what visitors do', 'Figures that show what works' ),
				)
			),
			'deliverables'     => $rows( array( 'A website designed for your brand', 'A layout tested on phone, tablet and desktop', 'Contact forms that reach your inbox', 'Basic search engine setup', 'A walk-through for your team', 'Support after launch' ) ),
			'tech'             => 'React, Next.js, Vue.js, Laravel, PHP, WordPress, Figma',
			'faqs'             => $table(
				$faqs,
				array(
					array( 'What is the difference between a website and a web application?', 'A website mainly presents information. A web application lets people do something, such as book, sign in, order or manage data. Many projects combine both, and we help you decide what you need.' ),
					array( 'Can you redesign the website we already have?', 'Yes. We review the current pages, keep what works and plan redirects, so visitors and search engines still find the right page.' ),
					array( 'Will our website appear in Google?', 'We build it so that search engines can read and understand it. The position depends on your content, your competition and time, so nobody can promise a certain place.' ),
					array( 'How much does a website cost in Nepal?', 'It depends on the number of different page designs, the functions you need and the content. Domain and hosting are paid separately. You get an estimated budget with a clear scope, before any work starts.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'mobile-app-development',
		'title'   => 'Mobile App Development',
		'excerpt' => 'Launch intuitive Android and iOS applications that keep your business in your customers\' pockets. We design and engineer reliable mobile apps that simplify everyday workflows and drive long-term engagement.',
		'was'     => array( 'title' => 'Mobile App Development', 'excerpt' => 'Mobile apps that let your customers reach and use your business from their phones.' ),
		'meta'    => array( 'menu_text' => 'Android and iOS apps for your customers' ),
	),
	array(
		'slug'    => 'custom-software-development',
		'title'   => 'Custom Software Development',
		'excerpt' => 'Replace clunky spreadsheets and manual processes with software built specifically for your operations. From tailored CRMs to enterprise management systems, we create scalable applications that save time and support growth.',
		'was'     => array( 'title' => 'Custom Software Development', 'excerpt' => 'Software built for your own processes, so your team spends less time on manual work.' ),
		'meta'    => array( 'menu_text' => 'CRMs and systems built for your operations' ),
	),
	array(
		'slug'    => 'ui-ux-design-audit',
		'title'   => 'UI/UX Design & Audit',
		'excerpt' => 'Turn visitors into loyal customers with clean, user-friendly interfaces. Our design and audit services pinpoint usability bottlenecks and deliver clear navigation, accessible interactions, and engaging digital journeys.',
		'was'     => array( 'title' => 'UI/UX Design & Audit', 'excerpt' => 'We design new products and review existing ones, so people can use them without help.' ),
		'meta'    => array( 'menu_text' => 'Clean interfaces and usability reviews' ),
	),
	array(
		'slug'    => 'ai-development',
		'title'   => 'AI & Workflow Automation',
		'excerpt' => 'Work smarter with practical AI tools and automated workflows. We help you eliminate repetitive tasks, speed up internal operations, and turn your business data into instant, actionable answers.',
		'was'     => array( 'title' => 'AI Development', 'excerpt' => 'AI tools for everyday tasks such as answering questions, sorting requests and preparing reports.' ),
		'meta'    => array( 'menu_text' => 'AI tools and workflows that save time' ),
	),
	array(
		'slug'    => 'ecommerce-store',
		'title'   => 'E-commerce Solutions',
		'excerpt' => 'Launch an online store built to convert. We develop seamless e-commerce platforms complete with intuitive product management, secure local and international payment integrations, and streamlined order fulfillment.',
		'was'     => array( 'title' => 'eCommerce Store', 'excerpt' => 'Online stores where customers can find, order and pay for your products.' ),
		'meta'    => array( 'menu_text' => 'Online stores with secure payments' ),
	),
	array(
		'slug'    => 'cybersecurity',
		'title'   => 'Cybersecurity',
		'excerpt' => 'Safeguard your digital assets and customer trust with proactive security solutions. We focus on website hardening, application protection, vulnerability checks, and reliable business data safeguards.',
		'content' => array(
			'Most attacks are not aimed at one company. Automatic programs search the internet for old software, weak passwords and open doors, and small businesses are found just as easily as large ones.',
			'We check your website and applications for these weak points, close them in order of importance and set up protection that keeps working. You get a clear report in plain language, not a list of technical terms.',
		),
		'meta'    => array(
			'art'              => 'security',
			'menu_text'        => 'Hardening, checks and data protection',
			'intro_heading'    => 'Protection Before *Something Happens*',
			'fit'              => $rows( array( 'Your website has not been updated for a while', 'You store customer or payment data', 'You had spam, a warning or an attack before' ) ),
			'features_heading' => 'How We *Protect Your Business*',
			'features'         => $table(
				$features,
				array(
					array( 'line-search', 'Vulnerability checks', 'We look for outdated software, weak settings and known security gaps.' ),
					array( 'line-shield-check', 'Website hardening', 'Safer settings, protected logins and fewer ways in for attackers.' ),
					array( 'line-code-xml', 'Application protection', 'Forms, accounts and data connections reviewed and secured.' ),
					array( 'line-users-round', 'Access rights', 'Each person can open only what they need for their work.' ),
					array( 'line-database', 'Backups', 'Copies of your data, and a tested way to bring them back.' ),
					array( 'line-settings', 'Updates and monitoring', 'Regular updates and checks, so problems are noticed early.' ),
				)
			),
			'changes_heading'  => 'From Hoping to *Knowing*',
			'changes'          => $table(
				$changes,
				array(
					array( 'Updates are postponed for months', 'Updates follow a plan, with a backup first' ),
					array( 'Everyone shares one password', 'Personal accounts with their own rights' ),
					array( 'Nobody knows whether the backup works', 'Restoring a backup has been tested' ),
					array( 'You hear about problems from customers', 'Regular checks find them earlier' ),
				)
			),
			'deliverables'     => $rows( array( 'A security report in plain language', 'A list of risks in order of importance', 'The agreed weak points closed', 'A backup and recovery plan', 'Clear access rights for your team', 'Advice for safe everyday work' ) ),
			'faqs'             => $table(
				$faqs,
				array(
					array( 'Can you guarantee that we will never be attacked?', 'No, and nobody honestly can. Good protection makes an attack much harder, helps you notice it sooner and lets you recover faster.' ),
					array( 'Our website was hacked. Can you help?', 'Yes, contact us as soon as possible. We look at what happened, clean the website or restore a safe copy, and close the gap that was used.' ),
					array( 'Will our website be offline during a check?', 'A normal check runs while your website stays online. If a step could interrupt it, we agree on a quiet time with you first.' ),
					array( 'How often should security be checked?', 'Updates and backups need regular attention. A full check makes sense about once a year and after every large change.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'hosting-cloud-services',
		'title'   => 'Hosting & Cloud Services',
		'excerpt' => 'Keep your websites and applications fast, stable, and always online with flexible cloud and VPS hosting. We match you with infrastructure built for peak performance today and effortless scaling tomorrow.',
		'content' => array(
			'Hosting is the ground your website stands on. When it is too small, pages become slow at the worst moment. When it is too large, you pay for something you never use.',
			'We look at your visitors, your software and your plans, then recommend the hosting that fits. We set it up, move your website and stay available when it needs to grow.',
		),
		'meta'    => array(
			'art'              => 'cloud',
			'menu_text'        => 'Fast, stable cloud and VPS hosting',
			'intro_heading'    => 'Hosting That *Fits and Grows*',
			'fit'              => $rows( array( 'Your website is slow or often offline', 'Your application needs its own server', 'You want one contact for all technical questions' ) ),
			'features_heading' => 'Everything Behind *Your Website*',
			'features'         => $table(
				$features,
				array(
					array( 'line-cloud', 'Cloud hosting', 'Flexible resources that can grow with your visitors.' ),
					array( 'line-layers', 'VPS hosting', 'Your own reserved part of a server for software with special needs.' ),
					array( 'line-package', 'Moving your website', 'Files, database and domain moved with as little interruption as possible.' ),
					array( 'line-rocket', 'Speed settings', 'Caching and server settings that shorten loading times.' ),
					array( 'line-database', 'Backups', 'Regular copies, stored apart from your website.' ),
					array( 'line-life-buoy', 'Technical help', 'Domains, certificates and server questions answered by one team.' ),
				)
			),
			'changes_heading'  => 'From Fragile to *Stable*',
			'changes'          => $table(
				$changes,
				array(
					array( 'The website slows down when many people visit', 'Resources that can be raised when needed' ),
					array( 'Domain, email and hosting in different hands', 'One contact who knows the whole setup' ),
					array( 'A server nobody has updated', 'Planned updates and regular backups' ),
					array( 'Paying for a package you do not use', 'A size that matches your real needs' ),
				)
			),
			'deliverables'     => $rows( array( 'A recommendation based on your real needs', 'Hosting set up and secured', 'Your website moved and tested', 'A security certificate for your domain', 'Regular backups', 'Access details that belong to you' ) ),
			'faqs'             => $table(
				$faqs,
				array(
					array( 'What is the difference between shared, VPS and cloud hosting?', 'With shared hosting, many websites use one server. A VPS gives you your own reserved part of it. Cloud hosting spreads the work over several machines and is easier to enlarge. We recommend the simplest one that does the job.' ),
					array( 'Will our website be offline while you move it?', 'We prepare and test a copy first, then switch the domain. In most cases visitors notice nothing.' ),
					array( 'Do we stay the owner of the domain and the data?', 'Yes. Your domain, your files and your access details belong to you.' ),
					array( 'What does hosting cost?', 'It depends on the visitors, the storage and the software you use. Hosting is usually paid every month or every year. We show you the options with their prices before you decide.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'branding-creative-design',
		'title'   => 'Branding & Creative Design',
		'excerpt' => 'Stand out in a crowded market with a cohesive, memorable brand identity. From logos and visual guidelines to marketing collateral, we craft sharp designs tailored for both digital and print channels.',
		'content' => array(
			'People remember a business that always looks like itself. The logo on the door, the post on the phone and the card in the hand should clearly belong together.',
			'We start with who you are and who you want to reach. From that we design your logo, colours, fonts and layouts, and write down simple rules so that everyone uses them in the same way.',
		),
		'meta'    => array(
			'art'              => 'brand',
			'menu_text'        => 'Logos, visual guidelines and print design',
			'intro_heading'    => 'A Brand People *Recognise*',
			'fit'              => $rows( array( 'You are starting a new business', 'Your logo no longer suits your company', 'Every flyer and post looks different' ) ),
			'features_heading' => 'From Logo to *Print*',
			'features'         => $table(
				$features,
				array(
					array( 'line-gem', 'Logo design', 'A clear mark that works on a sign, a screen and a small icon.' ),
					array( 'line-palette', 'Colours and fonts', 'A set that suits your business and is easy to read.' ),
					array( 'line-file-text', 'Visual guidelines', 'Simple rules with examples, so your brand stays consistent.' ),
					array( 'line-package', 'Printed material', 'Business cards, brochures, banners and packaging, ready for the printer.' ),
					array( 'line-megaphone', 'Social media design', 'Templates for posts and covers that your team can use again.' ),
					array( 'line-layout-template', 'Presentations', 'Slides and documents that look as professional as your work.' ),
				)
			),
			'changes_heading'  => 'From Mixed to *Memorable*',
			'changes'          => $table(
				$changes,
				array(
					array( 'A new style for every design', 'One look that people recognise' ),
					array( 'A logo that is blurred in print', 'Files for every size and use' ),
					array( 'Long discussions about colours', 'Clear rules everyone can follow' ),
					array( 'Posts made in a hurry', 'Templates that are ready to fill in' ),
				)
			),
			'deliverables'     => $rows( array( 'Your logo in all common file formats', 'Colours and fonts for screen and print', 'A guide with clear examples', 'Print-ready files for the agreed designs', 'Templates for social media', 'The right to use the finished designs' ) ),
			'tech'             => 'Figma',
			'faqs'             => $table(
				$faqs,
				array(
					array( 'Can you refresh our logo without changing it completely?', 'Yes. Often it is enough to simplify the shape, improve the lettering and choose better colours. Your customers will still recognise you.' ),
					array( 'How many logo ideas will we see?', 'We agree on the number of ideas and rounds of changes before we start, so you know what to expect.' ),
					array( 'Do you also print the designs?', 'We prepare files that are ready for printing. You can give them to a printer of your choice.' ),
					array( 'What do you need from us to begin?', 'Tell us what you offer, who your customers are and which designs you like or dislike. Existing files are helpful too.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'business-email-solutions',
		'title'   => 'Business Email Solutions',
		'excerpt' => 'Communicate with credibility using professional, domain-based email accounts (you@yourcompany.com). We handle setup, migration, and security configurations so your team stays connected reliably.',
		'content' => array(
			'An address with your own domain shows customers that they are writing to a real company. It also keeps business messages in the company when a person leaves the team.',
			'We help you choose a provider, create the accounts and move your old messages. We also set up the records that help your emails arrive in the inbox and make it harder for others to misuse your name.',
		),
		'meta'    => array(
			'art'              => 'email',
			'menu_text'        => 'Domain-based email, set up and secured',
			'intro_heading'    => 'Email in *Your Own Name*',
			'fit'              => $rows( array( 'Your team uses private email addresses', 'Your emails often land in spam', 'You want to change your email provider' ) ),
			'features_heading' => 'Email That *Simply Works*',
			'features'         => $table(
				$features,
				array(
					array( 'mail-outline', 'Accounts on your domain', 'Addresses for people and departments, such as info@ and sales@.' ),
					array( 'line-package', 'Moving old messages', 'Emails, folders and contacts brought to the new accounts.' ),
					array( 'line-shield-check', 'Sender protection', 'SPF, DKIM and DMARC records that confirm your emails are genuine.' ),
					array( 'line-smartphone', 'Phone and computer', 'Accounts set up on the devices your team already uses.' ),
					array( 'line-users-round', 'Team management', 'Add new people, set permissions and close old accounts easily.' ),
					array( 'line-file-text', 'Signatures', 'One tidy signature with your logo for the whole team.' ),
				)
			),
			'changes_heading'  => 'From Private to *Professional*',
			'changes'          => $table(
				$changes,
				array(
					array( 'Offers sent from a private address', 'Every message carries your company name' ),
					array( 'Messages are lost when someone leaves', 'Accounts stay with the company' ),
					array( 'Customers find your emails in spam', 'Records that confirm you as the sender' ),
					array( 'One shared password for everyone', 'A personal account for each person' ),
				)
			),
			'deliverables'     => $rows( array( 'Email accounts on your own domain', 'Your old messages moved, if you wish', 'Security records set up and tested', 'Email working on phones and computers', 'A signature for your team', 'Short instructions for daily use' ) ),
			'faqs'             => $table(
				$faqs,
				array(
					array( 'Do we need our own domain?', 'Yes, for example yourcompany.com. If you do not have one, we help you choose and register it.' ),
					array( 'Will we lose emails when we change the provider?', 'We copy the old messages first and switch afterwards. For a short time we watch both sides, so new messages are not missed.' ),
					array( 'Can we still use Gmail or Outlook?', 'Yes. Your team can usually keep the program it knows and send from the new address.' ),
					array( 'Can you promise that no email lands in spam?', 'No. The receiving side decides that. Correct records and careful sending improve your chances clearly.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'digital-marketing',
		'title'   => 'Digital Marketing',
		'excerpt' => 'Get in front of the right audience at the right time. Through data-backed SEO, social media management, and targeted ad campaigns, we turn online visibility into measurable traffic, leads, and revenue.',
		'content' => array(
			'Good marketing starts with a simple question: who should hear about you, and where do they spend their time? The answer decides which channels are worth your money.',
			'We plan your search engine work, social media and advertising around one goal. Then we measure the results, explain them clearly and put more effort into what works.',
		),
		'meta'    => array(
			'art'              => 'marketing',
			'menu_text'        => 'SEO, social media and targeted ads',
			'intro_heading'    => 'Be Seen by the *Right People*',
			'fit'              => $rows( array( 'Few people find you online', 'You post often but get no enquiries', 'You pay for ads without clear results' ) ),
			'features_heading' => 'Channels That *Work Together*',
			'features'         => $table(
				$features,
				array(
					array( 'line-search', 'Search engine optimisation', 'Better pages and content for the words your customers search for.' ),
					array( 'line-message-circle', 'Social media', 'A plan, regular posts and answers in the voice of your brand.' ),
					array( 'line-megaphone', 'Targeted ads', 'Campaigns for a chosen audience, with a budget you control.' ),
					array( 'line-pen-tool', 'Content', 'Texts and pictures that explain your offer and build trust.' ),
					array( 'line-target', 'Landing pages', 'Pages made for one campaign and one clear next step.' ),
					array( 'line-chart-no-axes-combined', 'Reports', 'Figures you can understand, with a suggestion for what to do next.' ),
				)
			),
			'changes_heading'  => 'From Guessing to *Measuring*',
			'changes'          => $table(
				$changes,
				array(
					array( 'Posts without a plan', 'A calendar with topics and goals' ),
					array( 'Ads shown to everyone', 'Ads for people who may need you' ),
					array( 'Counting likes', 'Counting enquiries and orders' ),
					array( 'Money spent without knowing the result', 'A clear report for each campaign' ),
				)
			),
			'deliverables'     => $rows( array( 'A marketing plan with clear goals', 'A review of your website for search engines', 'A calendar for your social media', 'Campaigns set up and looked after', 'Regular reports in plain language', 'Accounts that belong to you' ) ),
			'faqs'             => $table(
				$faqs,
				array(
					array( 'How soon will we see results?', 'Ads can bring visitors within days. Search engine work needs patience, often several months. We agree on early signs to watch, so you can see the direction.' ),
					array( 'Can you guarantee the first place in Google?', 'No. Search engines decide the order and change it often. We can improve your pages step by step and show you how they develop.' ),
					array( 'How much should we spend on ads?', 'Start with an amount you are comfortable with. After the first results we can see what an enquiry costs you and adjust the budget.' ),
					array( 'Which social media channels do we need?', 'Only those your customers use. Two channels that are looked after well are better than five that are empty.' ),
				)
			),
		),
	),
	array(
		'slug'    => 'wordpress-cms',
		'title'   => 'Custom WordPress Development',
		'excerpt' => 'Enjoy the flexibility of WordPress without the bloat of cookie-cutter templates. We build tailored themes and custom plugins that are fast, secure, and effortless for your team to manage.',
		'was'     => array( 'title' => 'WordPress CMS', 'excerpt' => 'Business websites, blogs and shops on WordPress that your own team can update.' ),
		'meta'    => array( 'menu_text' => 'Tailored themes and custom plugins' ),
	),
);
