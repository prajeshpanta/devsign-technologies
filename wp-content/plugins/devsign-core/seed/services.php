<?php
/**
 * Starter content of the service pages, by illustration name.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

$features = static function ( ...$rows ) {
	return array_map(
		static function ( $row ) {
			return array( 'icon' => $row[0], 'title' => $row[1], 'text' => $row[2] );
		},
		$rows
	);
};
$pairs = static function ( ...$rows ) {
	return array_map(
		static function ( $row ) {
			return array( 'before' => $row[0], 'after' => $row[1] );
		},
		$rows
	);
};
$list = static function ( ...$rows ) {
	return array_map(
		static function ( $row ) {
			return array( 'text' => $row );
		},
		$rows
	);
};
$faqs = static function ( ...$rows ) {
	return array_map(
		static function ( $row ) {
			return array( 'question' => $row[0], 'answer' => $row[1] );
		},
		$rows
	);
};

return array(
	'software' => array(
		'content' => array(
			'Every business has its own way of working. Ready-made software asks you to change that way. Custom software does the opposite: it is built around your people, your rules and the steps you already follow.',
			'We start with how the work is done today, find where time is lost, and design a system that removes those steps. You see it grow in small, usable parts, so you can comment early and change direction before it becomes expensive.',
		),
		'meta'    => array(
			'intro_heading'    => 'Software That Fits *the Way You Work*',
			'fit'              => $list( 'Your team works across many spreadsheets', 'Ready-made tools do only half the job', 'You enter the same data more than once' ),
			'features_heading' => 'One Team for the *Whole System*',
			'features'         => $features(
				array( 'line-settings', 'Business management systems', 'Orders, stock, staff, finance and daily tasks together in one place.' ),
				array( 'line-users-round', 'CRM platforms', 'Every customer, conversation and follow-up in a clear history your team shares.' ),
				array( 'line-git-branch', 'Workflow automation', 'Approvals, reminders and repeated steps that run without anyone chasing them.' ),
				array( 'line-app-window', 'Web portals', 'Secure areas where customers, partners or staff help themselves.' ),
				array( 'line-database', 'Integrations and APIs', 'Your existing tools connected, so data moves by itself instead of by copy and paste.' ),
				array( 'line-chart-no-axes-combined', 'Dashboards and reports', 'The figures you need for a decision, up to date and easy to read.' )
			),
			'changes_heading'  => 'From Busy Work to *Clear Work*',
			'changes'          => $pairs(
				array( 'Information spread over files, chats and notebooks', 'One system that everyone can trust' ),
				array( 'The same details typed again and again', 'Data entered once and used everywhere' ),
				array( 'Reports put together by hand', 'Reports that are ready when you open them' ),
				array( 'Work stops when one person is away', 'Clear steps that anyone in the team can follow' )
			),
			'deliverables'     => $list( 'A written scope with the features and steps we agreed', 'Screen designs to review before development starts', 'A tested system, set up and ready for your team', 'User roles and permissions that match your organisation', 'A walk-through for the people who will use it', 'Updates and support as your business grows' ),
			'tech'             => 'Laravel, PHP, Node.js, React, Vue.js, Next.js, Python, MongoDB',
			'faqs'             => $faqs(
				array( 'Can you work with the software we already use?', 'In many cases, yes. If your current tools offer an API or a way to export data, we can usually connect them. We check this first, before we suggest replacing anything.' ),
				array( 'Do we need a complete specification before we contact you?', 'No. A description of the problem is enough to begin. We ask questions, look at how the work is done today and turn it into a written scope together with you.' ),
				array( 'Can we start small and add more later?', 'Yes, and we often recommend it. We begin with the part that saves the most time, put it to use, and plan the next parts from what your team learns.' ),
				array( 'How is our data protected?', 'Each person gets only the access they need, connections are encrypted, and backups are planned from the start. If your organisation has its own rules, we include them in the scope.' )
			),
		),
	),
	'mobile'   => array(
		'content' => array(
			'A good app feels simple. It opens quickly, shows the right thing first and lets people finish what they came for with one hand. Getting there takes careful planning long before the first line of code.',
			'We begin with the few actions that matter most to your customers, turn them into a prototype you can hold in your hand, and then build the app and everything behind it.',
		),
		'meta'    => array(
			'intro_heading'    => 'An App People *Keep Using*',
			'fit'              => $list( 'Your customers come back often', 'Your team works away from a desk', 'Your idea needs the camera, location or notifications' ),
			'features_heading' => 'Everything Behind *a Great App*',
			'features'         => $features(
				array( 'line-smartphone', 'Android and iOS apps', 'One consistent experience on the phones your customers already own.' ),
				array( 'line-palette', 'App interface design', 'Clear screens, comfortable buttons and short paths to every action.' ),
				array( 'line-database', 'Backend and APIs', 'The secure server side that stores data and keeps every device in step.' ),
				array( 'line-message-circle', 'Notifications', 'Useful messages at the right moment, with choices your users control.' ),
				array( 'line-shield-check', 'Sign-in and security', 'Simple login and careful handling of personal information.' ),
				array( 'line-package', 'Store release', 'Preparation of the listing, images and builds for the app stores.' )
			),
			'changes_heading'  => 'From an Idea to *Every Pocket*',
			'changes'          => $pairs(
				array( 'Customers have to call or visit for simple things', 'They finish it themselves in a few taps' ),
				array( 'A website that is awkward on a phone', 'An experience made for the small screen' ),
				array( 'Messages lost in a full inbox', 'Notifications that reach the right person' ),
				array( 'Guessing which features people need', 'A tested prototype before development' )
			),
			'deliverables'     => $list( 'A clickable prototype to try on your own phone', 'The finished app, tested on different screen sizes', 'The backend and admin area to manage content and users', 'Help with publishing in the app stores', 'A walk-through for your team', 'Updates and support after launch' ),
			'tech'             => 'React, JavaScript, Node.js, Laravel, MongoDB, Figma',
			'faqs'             => $faqs(
				array( 'Do you build for both Android and iPhone?', 'Yes. We can plan for both from the start, or begin with the one most of your customers use and add the other later.' ),
				array( 'Do we need an app, or is a website enough?', 'A website is often the better first step if people visit only now and then. An app makes sense for frequent use, work without a connection, or phone features such as the camera and notifications. We tell you honestly which one fits.' ),
				array( 'Can the app use data from our current system?', 'Usually, yes. If your system has an API we connect to it. If not, we look at the safest way to add one.' ),
				array( 'What happens after the app is published?', 'Phones and app stores change, so apps need regular care. We can continue with updates, fixes and new features based on what your users tell you.' )
			),
		),
	),
	'design'   => array(
		'content' => array(
			'Design decides whether people understand your product in the first few seconds, or leave. It is not decoration. It is the order of information, the words on a button and the number of steps to a goal.',
			'We design new products from the first sketch, and we audit existing ones to find what confuses people. In both cases you get clear reasons for every decision, not only attractive pictures.',
		),
		'meta'    => array(
			'intro_heading'    => 'Design That *Makes Sense* at First Sight',
			'fit'              => $list( 'Visitors leave before they finish', 'Your product has grown without a plan', 'You want to test an idea before building it' ),
			'features_heading' => 'From First Sketch to *Final Screen*',
			'features'         => $features(
				array( 'line-search', 'UX audit', 'A careful review of your website or app with a list of problems, sorted by importance.' ),
				array( 'line-users-round', 'User research', 'Conversations and observation that show what people really need.' ),
				array( 'line-layout-template', 'Wireframes', 'The structure of each screen agreed first, before time goes into colours.' ),
				array( 'line-pen-tool', 'Interface design', 'Polished screens in your brand for phone, tablet and desktop.' ),
				array( 'line-app-window', 'Interactive prototypes', 'A clickable version you can show to customers, partners or investors.' ),
				array( 'line-palette', 'Design systems', 'Reusable buttons, forms and rules that keep every new page consistent.' )
			),
			'changes_heading'  => 'From Confusing to *Clear*',
			'changes'          => $pairs(
				array( 'Decisions based on personal taste', 'Decisions based on how people use it' ),
				array( 'Every page looks a little different', 'One design system for everything' ),
				array( 'Problems discovered after launch', 'Problems found in the prototype' ),
				array( 'Developers have to guess the details', 'Complete files with every state and size' )
			),
			'deliverables'     => $list( 'An audit report with clear priorities', 'User flows and wireframes of the key screens', 'Finished designs for phone, tablet and desktop', 'A clickable prototype', 'A small design system with colours, type and components', 'Organised files, ready for development' ),
			'tech'             => 'Figma, Relume, Elementor, React, Vue.js',
			'faqs'             => $faqs(
				array( 'What exactly is a UX audit?', 'We go through your website or app the way a customer would, note where people can get stuck, and explain how to fix each point. You receive a report that puts the most important changes first.' ),
				array( 'Can you improve our design without starting again?', 'Yes. Often a clearer order, better wording and consistent components make a big difference. We keep what works and change only what gets in the way.' ),
				array( 'Will you use our existing brand?', 'Yes. We work with your logo, colours and fonts, and extend them carefully where a digital product needs more, for example colours for messages and errors.' ),
				array( 'Can you also develop the design?', 'Yes. Our designers and developers work together, so the result matches the design. If you have your own developers, we hand over organised files and answer their questions.' )
			),
		),
	),
	'ai'       => array(
		'content' => array(
			'Artificial intelligence is useful when it solves a real, everyday problem: answering the same question for the hundredth time, reading long documents or sorting requests. It is less useful as a feature nobody asked for.',
			'We look for the places where AI can save your team time, test the idea on a small scale with your own material, and only then build it into the tools you already use. People stay in control of important decisions.',
		),
		'meta'    => array(
			'intro_heading'    => 'Practical AI for *Everyday Work*',
			'fit'              => $list( 'Your team answers the same questions daily', 'Documents take hours to read and sort', 'You have data but little time to use it' ),
			'features_heading' => 'Where AI *Really Helps*',
			'features'         => $features(
				array( 'line-bot', 'Assistants and chatbots', 'Answers based on your own information, with a hand-over to a person when needed.' ),
				array( 'line-file-text', 'Document processing', 'Important details read from forms, invoices and letters and placed where you need them.' ),
				array( 'line-git-branch', 'Smart automation', 'Requests understood, sorted and sent to the right person or system.' ),
				array( 'line-search', 'Search in your knowledge', 'Ask a question in plain words and find the right passage in your documents.' ),
				array( 'line-chart-no-axes-combined', 'Data insights', 'Patterns and summaries that help you plan with more confidence.' ),
				array( 'line-brain-circuit', 'AI in your product', 'Helpful AI features added to an existing website, app or system.' )
			),
			'changes_heading'  => 'From Repeating to *Deciding*',
			'changes'          => $pairs(
				array( 'The same questions answered by hand', 'An assistant that prepares the first answer' ),
				array( 'Long documents read line by line', 'Key points ready in a short summary' ),
				array( 'Requests waiting in one shared inbox', 'Requests sorted and sent to the right person' ),
				array( 'AI tools tried without a plan', 'One clear use, tested before you invest' )
			),
			'deliverables'     => $list( 'A short review of where AI makes sense for you', 'A small trial with your own examples', 'The finished solution inside the tools you use', 'Clear rules for when a person takes over', 'Guidance for your team on using it well', 'Monitoring and improvement after launch' ),
			'tech'             => 'Python, Node.js, Next.js, React, Laravel, MongoDB',
			'faqs'             => $faqs(
				array( 'Is our business large enough for AI?', 'Size matters less than the task. If something is repeated often and follows a pattern, even a small team can benefit. We tell you if a simpler solution would do the job.' ),
				array( 'Can AI make mistakes?', 'Yes, and a good solution is planned with that in mind. We test it with your real examples, limit what it may do on its own, and keep a person involved wherever a mistake would matter.' ),
				array( 'What happens to our data?', 'Before we start, we agree which data is used, where it is processed and who can see it. Sensitive information can be left out or removed first.' ),
				array( 'Do we have to replace our current software?', 'Usually not. Most AI features can be added to the systems you already use through an integration.' )
			),
		),
	),
	'shop'     => array(
		'content' => array(
			'An online store needs two things to succeed: a shop that is easy to buy from, and people who find it. We take care of both, so your store and your marketing work towards the same goal.',
			'We set up your products, payments and delivery in a store that is quick on every phone and simple to manage. Then we help the right customers discover it and give them good reasons to return.',
		),
		'meta'    => array(
			'intro_heading'    => 'A Store That *Sells* and *Gets Found*',
			'fit'              => $list( 'You sell in a shop and want to go online', 'Orders arrive through chats and calls', 'Your store gets visitors but few orders' ),
			'features_heading' => 'Everything Your *Store Needs*',
			'features'         => $features(
				array( 'line-shopping-cart', 'Store design and setup', 'A shop in your brand with clear categories, product pages and search.' ),
				array( 'line-shield-check', 'Payments and checkout', 'A short, trustworthy checkout with the payment options your customers know.' ),
				array( 'line-package', 'Products and orders', 'Stock, prices, delivery and order status managed from one simple screen.' ),
				array( 'line-search', 'Search visibility', 'Pages structured so that search engines and customers understand them.' ),
				array( 'line-megaphone', 'Digital marketing', 'Campaigns and content that bring the right audience to your products.' ),
				array( 'line-chart-no-axes-combined', 'Measuring results', 'See what people look at, what they buy and where they stop.' )
			),
			'changes_heading'  => 'From Messages to *Orders*',
			'changes'          => $pairs(
				array( 'Orders collected from chats and phone calls', 'Orders arrive complete in one list' ),
				array( 'Customers ask for the price and availability', 'Prices and stock are always visible' ),
				array( 'Sales end when the shop closes', 'Customers can order at any time' ),
				array( 'Advertising without knowing what works', 'Clear figures for every campaign' )
			),
			'deliverables'     => $list( 'An online store in your brand, ready for orders', 'Your first products and categories set up', 'Payment and delivery options tested', 'Basic search engine setup', 'A walk-through for managing products and orders', 'Support with marketing and improvements' ),
			'tech'             => 'Shopify, WordPress, Elementor, PHP, Laravel, Zoho',
			'faqs'             => $faqs(
				array( 'Which platform is right for our store?', 'Shopify is quick to start and easy to run. WordPress gives you more freedom with content. A custom store makes sense for special rules or large systems. We compare them with you based on your products and budget.' ),
				array( 'Can we manage the products ourselves?', 'Yes. You can add products, change prices and follow orders without technical knowledge. We show your team how it works.' ),
				array( 'Which payment methods can you add?', 'That depends on the platform and on the providers available in your country. We check the options with you and test each one before the store opens.' ),
				array( 'Can you improve a store we already have?', 'Yes. We review the store, look at where customers stop, and suggest the changes that should help most.' )
			),
		),
	),
	'cms'      => array(
		'content' => array(
			'Your website should be easy to change. With WordPress you can update a text, add a page or publish an article yourself, without waiting for a developer.',
			'We build WordPress websites with a design made for your brand and only the functions you need. That keeps the site quick, easier to protect and pleasant to work with for your whole team.',
		),
		'meta'    => array(
			'intro_heading'    => 'A Website You Can *Run Yourself*',
			'fit'              => $list( 'You want to edit the content yourself', 'Your current website is slow or outdated', 'You plan to add pages, a blog or a shop' ),
			'features_heading' => 'WordPress, *Done Properly*',
			'features'         => $features(
				array( 'line-monitor', 'Business websites', 'A clear presentation of your company that leads visitors to contact you.' ),
				array( 'line-layout-template', 'Custom themes', 'A design made for your brand instead of a template many others use.' ),
				array( 'line-code-xml', 'Custom plugins', 'Special functions built for your needs, without a pile of extra plugins.' ),
				array( 'line-shopping-cart', 'E-commerce', 'Sell products on the same website where you tell your story.' ),
				array( 'line-rocket', 'Speed improvements', 'Lighter pages and images so visitors wait less, also on mobile data.' ),
				array( 'line-shield-check', 'Care and security', 'Updates, backups and checks that keep your website healthy.' )
			),
			'changes_heading'  => 'From Waiting to *Publishing*',
			'changes'          => $pairs(
				array( 'Every small change needs a developer', 'Your team edits texts and images directly' ),
				array( 'A slow website with too many plugins', 'A lean website with only what you need' ),
				array( 'A design that breaks on phones', 'Pages that look right on every screen' ),
				array( 'Updates postponed because something may break', 'Planned updates with a backup first' )
			),
			'deliverables'     => $list( 'A website designed for your brand', 'Easy editing for pages, images and menus', 'A layout tested on phone, tablet and desktop', 'Contact forms and basic search engine setup', 'A walk-through for your editors', 'Updates and support after launch' ),
			'tech'             => 'WordPress, Elementor, PHP, JavaScript, Figma, Relume',
			'faqs'             => $faqs(
				array( 'Can we edit the website without technical knowledge?', 'Yes. We prepare the pages so that you can change texts, images and menus in simple forms. We also show your team how to do it.' ),
				array( 'Can you move our current website to WordPress?', 'Yes. We can bring over your pages, images and articles and plan redirects, so visitors and search engines still find the right page.' ),
				array( 'Is WordPress secure?', 'WordPress is safe when it is built carefully and kept up to date. We use few plugins, limit access rights and recommend regular updates and backups.' ),
				array( 'Can we add a shop or a blog later?', 'Yes. WordPress grows with you. If we know your plans early, we prepare the structure so that adding them later is simple.' )
			),
		),
	),
);
