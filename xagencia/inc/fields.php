<?php
/**
 * Every editable text and picture on the home page, with its default.
 *
 * Each field becomes a setting in Appearance > Customize > Xagencia home page.
 * Headings accept three marks: *words* in the crimson gradient, _words_ highlighted,
 * and [X] for the brand X.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

/**
 * The six service lines. The order here is the order of the tabs.
 * "shape" is the figure the hero's points of light form for that service (fixed).
 * "hero" is the position of the service in the hero's word cycle.
 */
function xagencia_services() {
	return array(
		1 => array(
			'shape'  => 'code',
			'hero'   => 5,
			'visual' => 'photo',
			'num'    => '1',
			'name'   => 'Digital transformation',
			'over'   => 'Service line 1',
			'caps'   => "Website and mobile app development\nUX/UI design\nCRM / POS / HRMS / LMS\nCustom web applications\nCGI and VFX",
			'note'   => 'Websites and mobile apps, UX/UI design, CRM, POS, HRMS and LMS, CGI and VFX.',
			'images' => array(
				array( 'art/digital-a.webp', 'A hand placing a glowing card marked Development into a console of interface panels', 1000, 1136 ),
				array( 'art/digital-b.webp', '', 1000, 1136 ),
			),
		),
		2 => array(
			'shape'  => 'gem',
			'hero'   => 1,
			'visual' => 'float',
			'num'    => '2',
			'name'   => 'Branding',
			'over'   => 'Service line 2, Marketing and creative',
			'caps'   => "Brand strategy and identity\nBrand persona and positioning",
			'note'   => 'Brand strategy and identity. Brand persona and positioning.',
			'images' => array(
				array( 'art/mock-stationery.webp', 'Xagencia branded stationery', 760, 532 ),
				array( 'art/mock-tees.webp', 'Branded T-shirts', 760, 438 ),
				array( 'art/mock-mug.webp', 'Branded mug', 443, 460 ),
				array( 'art/mock-notebook.webp', 'Branded notebook', 613, 620 ),
			),
		),
		3 => array(
			'shape'  => 'camera',
			'hero'   => 2,
			'visual' => 'fan',
			'num'    => '2-1',
			'name'   => 'Visual production',
			'over'   => 'Service line 2-1, Marketing and creative',
			'caps'   => "Photography and video production\nMotion graphics\nInfographics and design\nFull production services",
			'note'   => 'Photography and video production, motion graphics, infographics and design.',
			'images' => array(
				array( 'art/poster-2.webp', 'A summer drinks poster shot by a pool', 560, 700 ),
				array( 'art/poster-1.webp', 'An Xagencia poster: Not just content, a show', 560, 747 ),
				array( 'art/poster-3.webp', 'A restaurant delivery bag handed to a driver in a red car', 560, 747 ),
			),
		),
		4 => array(
			'shape'  => 'megaphone',
			'hero'   => 3,
			'visual' => 'phone',
			'num'    => '2-2',
			'name'   => 'Digital marketing',
			'over'   => 'Service line 2-2, Marketing and creative',
			'caps'   => "Social media management\nPaid ads (Meta, Google, TikTok)\nEmail / SMS / affiliate marketing\nInfluencer strategy\nMedia buying",
			'note'   => 'Social media management, paid ads, influencer strategy and media buying.',
			'images' => array(
				array( 'art/phone.webp', "A phone showing a restaurant's social media grid", 622, 900 ),
			),
		),
		5 => array(
			'shape'  => 'puzzle',
			'hero'   => 4,
			'visual' => 'hands',
			'num'    => '3',
			'name'   => 'Business consultation',
			'over'   => 'Service line 3',
			'caps'   => "Market research\nInnovation and product development\nCustomer journey and experience strategy\nOperational efficiency",
			'note'   => 'Market research, product development, customer journey and operational efficiency.',
			'images' => array(
				array( 'art/hands.webp', 'Two hands bringing two puzzle pieces together', 614, 1100 ),
			),
		),
		6 => array(
			'shape'  => 'robot',
			'hero'   => 6,
			'visual' => 'robots',
			'num'    => '4',
			'name'   => 'Service robots',
			'over'   => 'Service line 4, Autonomous innovation',
			'caps'   => "Smart delivery and transport\nInteractive display service\nAdvanced navigation system\nEnhanced efficiency and performance",
			'note'   => 'Smart delivery and transport, interactive display service, advanced navigation.',
			'images' => array(
				array( 'art/robot-1.webp', 'A service robot with a screen face', 470, 620 ),
				array( 'art/robot-2.webp', 'A delivery robot with trays', 510, 760 ),
				array( 'art/robot-3.webp', 'A robot carrying an interactive display', 346, 700 ),
				array( 'art/robot-4.webp', 'A yellow delivery robot', 327, 760 ),
			),
		),
	);
}

/** The eight sectors. Icons stay with their position. */
function xagencia_industries() {
	return array(
		1 => array( 'Beauty & wellness', "Social media campaigns\nBrand identity\nClinic photoshoots" ),
		2 => array( 'Food & beverage', "Menu photoshoots\nCafé branding\nInfluencer activations" ),
		3 => array( 'Hospitality', "Hotel launch campaigns\nSeasonal offers\nGuest experience content" ),
		4 => array( 'Retail & fashion', "Product photography\nE-commerce visuals\nSMS campaigns" ),
		5 => array( 'Construction & real estate', "Brochures\nProject walkthrough videos\nSocial content" ),
		6 => array( 'Health & clinics', "Motion graphics\nDoctor profiles\nAwareness series" ),
		7 => array( 'Education & training', "Course launch campaigns\nLMS systems\nBranding" ),
		8 => array( 'Tech & startups', "UI/UX\nLaunch campaigns\nPitch decks\nApp demos" ),
	);
}

/**
 * All Customizer fields, grouped by section.
 * Each field: key => array( label, type, default ). Types: text, textarea, email, url, image.
 */
function xagencia_fields() {
	static $fields = null;
	if ( null !== $fields ) {
		return $fields;
	}

	$fields = array(
		'hero'       => array(
			'title'  => 'Hero',
			'fields' => array(
				'hero_line1'   => array( 'Headline, line 1 (crimson)', 'text', 'More than' ),
				'hero_line2'   => array( 'Headline, line 2', 'text', 'a marketing' ),
				'hero_line3'   => array( 'Headline, line 3', 'text', 'agency.' ),
				'hero_note'    => array( 'Sentence under the headline', 'textarea', 'End-to-end solutions in marketing, business strategy, and digital transformation.' ),
				'hero_cta1'    => array( 'Main button', 'text', 'Start a project' ),
				'hero_cta2'    => array( 'Second button', 'text', 'See our work' ),
				'ticker'       => array( 'Moving words under the hero (one per line)', 'textarea', "Branding\nVisual production\nDigital marketing\nBusiness consultation\nDigital transformation\nService robots" ),
			),
		),
		'about'      => array(
			'title'  => 'About',
			'fields' => array(
				'about_title'   => array( 'Heading', 'text', 'Welcome to *Xagencia*' ),
				'about_lead'    => array( 'First paragraph (larger)', 'textarea', 'Founded in Amman, Jordan in 2022, Xagencia is a new-generation marketing agency with regional reach across Jordan and Iraq.' ),
				'about_body'    => array( 'Further paragraphs (blank line between paragraphs)', 'textarea', "We deliver end-to-end solutions in marketing, business strategy, and digital transformation.\n\nOur work blends creativity with clarity, and innovation with results, helping our partners grow in today's fast-paced world." ),
				'fact1_label'   => array( 'Fact 1, label', 'text', 'Founded' ),
				'fact1_value'   => array( 'Fact 1, value', 'text', '2022' ),
				'fact2_label'   => array( 'Fact 2, label', 'text', 'Headquarters' ),
				'fact2_value'   => array( 'Fact 2, value', 'text', 'Amman, Jordan' ),
				'fact3_label'   => array( 'Fact 3, label', 'text', 'Regional office' ),
				'fact3_value'   => array( 'Fact 3, value', 'text', 'Baghdad, Iraq' ),
				'about_image'   => array( 'Picture beside the text', 'image', '' ),
				'mission_title' => array( 'Card 1, title', 'text', 'Our mission' ),
				'mission_text'  => array( 'Card 1, text', 'textarea', 'To create bold, intelligent marketing solutions that drive business results and build powerful brand connections.' ),
				'vision_title'  => array( 'Card 2, title', 'text', 'Our vision' ),
				'vision_text'   => array( 'Card 2, text', 'textarea', 'To become the most trusted and innovative agency in the region, where strategy, design, and technology come together to elevate brands.' ),
				'purpose_title' => array( 'Card 3, title', 'text', 'Our purpose' ),
				'purpose_text'  => array( 'Card 3, text', 'textarea', 'To deliver more than marketing through storytelling, digital solutions, and strategic thinking.' ),
			),
		),
		'services'   => array(
			'title'  => 'Services',
			'fields' => array(
				'services_title' => array( 'Heading', 'text', 'Our *services*' ),
				'services_note'  => array( 'Sentence under the heading', 'textarea', 'Marketing and creative, business consultation, digital transformation and service robots. Full-spectrum services under one roof.' ),
			),
		),
		'approach'   => array(
			'title'  => 'Approach',
			'fields' => array(
				'approach_title' => array( 'Heading', 'text', '*Our* approach' ),
				'approach_note'  => array( 'Sentence under the heading', 'textarea', "We don't believe in one-size-fits-all. Here's how we work:" ),
			),
		),
		'industries' => array(
			'title'  => 'Industries',
			'fields' => array(
				'industries_title' => array( 'Heading', 'text', '*Our client* work by industry' ),
				'industries_note'  => array( 'Sentence under the heading', 'textarea', 'A curated showcase of our diverse client base across sectors.' ),
			),
		),
		'work'       => array(
			'title'       => 'Work gallery',
			'description' => 'The pictures themselves are managed under Work in the admin menu.',
			'fields'      => array(
				'work_design'      => array( 'Tab 1 name', 'text', 'Design' ),
				'work_branding'    => array( 'Tab 2 name', 'text', 'Branding' ),
				'work_photography' => array( 'Tab 3 name', 'text', 'Photography' ),
				'work_more'        => array( 'Button under the gallery', 'text', 'Show more work' ),
			),
		),
		'why'        => array(
			'title'  => 'Why Xagencia',
			'fields' => array(
				'why_title' => array( 'Heading', 'text', '*Why* Xagencia' ),
				'why_items' => array( 'Reasons (one per line)', 'textarea', "Results-first, but story-led.\nFull-spectrum services under one roof.\nYoung, agile, and creative team.\nTech-savvy meets emotionally intelligent marketing.\nJordanian-born with regional impact." ),
			),
		),
		'clients'    => array(
			'title'       => 'Clients',
			'description' => 'The logos themselves are managed under Clients in the admin menu.',
			'fields'      => array(
				'clients_title' => array( 'Heading', 'text', '[X] Clients' ),
				'clients_note'  => array( 'Sentence under the heading', 'textarea', 'Brands we have worked with across Jordan and Iraq.' ),
			),
		),
		'offices'    => array(
			'title'  => 'Offices',
			'fields' => array(
				'where_title'   => array( 'Heading', 'text', '*Where* we _operate_' ),
				'office1_over'  => array( 'Office 1, small label', 'text', 'Headquarters' ),
				'office1_name'  => array( 'Office 1, city', 'text', 'Amman, Jordan' ),
				'office1_text'  => array( 'Office 1, address', 'textarea', 'Abdallah Ghosheh St., QJ Center, 3rd floor' ),
				'office2_over'  => array( 'Office 2, small label', 'text', 'Regional office' ),
				'office2_name'  => array( 'Office 2, city', 'text', 'Baghdad, Iraq' ),
				'office2_text'  => array( 'Office 2, address', 'textarea', 'Regional reach across Jordan and Iraq.' ),
				'bigline'       => array( 'Large moving line', 'text', 'More than a marketing agency' ),
			),
		),
		'contact'    => array(
			'title'  => 'Contact and form',
			'fields' => array(
				'contact_title'   => array( 'Heading', 'text', 'Ready for *more than marketing?*' ),
				'contact_text'    => array( 'Sentence under the heading', 'textarea', 'Tell us about your brand and your goals. We take it from there: discover, strategize, create, execute, optimize.' ),
				'phone'           => array( 'Phone (as shown)', 'text', '+962 79 028 0767' ),
				'email'           => array( 'Email (shown on the page)', 'email', 'info@xagencia.pro' ),
				'instagram'       => array( 'Instagram handle', 'text', '@x.agencia.jo' ),
				'instagram_url'   => array( 'Instagram link', 'url', 'https://www.instagram.com/x.agencia.jo' ),
				'website'         => array( 'Website (as shown)', 'text', 'www.xagencia.pro' ),
				'address'         => array( 'Address', 'textarea', 'Abdallah Ghosheh St., QJ Center, 3rd floor, Amman' ),
				'form_title'      => array( 'Form heading', 'text', 'Start a project' ),
				'form_needs'      => array( 'Form choices, "What do you need?" (one per line)', 'textarea', "Branding\nVisual production\nDigital marketing\nBusiness consultation\nDigital transformation\nService robots" ),
				'form_button'     => array( 'Form button', 'text', 'Send enquiry' ),
				'form_privacy'    => array( 'Line beside the button', 'textarea', 'Your message goes straight to the Xagencia team.' ),
				'form_thanks'     => array( 'Message after sending', 'textarea', 'Thank you. Your enquiry has reached the Xagencia team, and we will be in touch soon.' ),
				'form_to'         => array( 'Send enquiries to (email address)', 'email', 'info@xagencia.pro' ),
			),
		),
		'footer'     => array(
			'title'  => 'Footer and search',
			'fields' => array(
				'footer_line'      => array( 'Footer line', 'text', 'More than a marketing agency.' ),
				'footer_legal'     => array( 'Copyright line ({year} becomes the current year)', 'text', '© {year} Xagencia. Amman and Baghdad.' ),
				'meta_description' => array( 'Description for Google and link previews', 'textarea', 'Xagencia is a new-generation marketing agency founded in Amman in 2022, with regional reach across Jordan and Iraq. Marketing, business strategy and digital transformation under one roof.' ),
			),
		),
	);

	foreach ( xagencia_services() as $i => $s ) {
		$fields['services']['fields'][ "svc{$i}_name" ] = array( "Service {$i}, name", 'text', $s['name'] );
		$fields['services']['fields'][ "svc{$i}_num" ]  = array( "Service {$i}, number on the tab", 'text', $s['num'] );
		$fields['services']['fields'][ "svc{$i}_over" ] = array( "Service {$i}, small label", 'text', $s['over'] );
		$fields['services']['fields'][ "svc{$i}_caps" ] = array( "Service {$i}, what it includes (one per line)", 'textarea', $s['caps'] );
		$fields['services']['fields'][ "svc{$i}_note" ] = array( "Service {$i}, sentence in the hero", 'textarea', $s['note'] );
		foreach ( $s['images'] as $n => $img ) {
			$fields['services']['fields'][ "svc{$i}_img" . ( $n + 1 ) ] = array( "Service {$i}, picture " . ( $n + 1 ), 'image', '' );
		}
	}

	$steps = array(
		1 => array( 'Discover', 'Understand your brand, audience, and market.' ),
		2 => array( 'Strategize', 'Build a solid plan tailored to your goals.' ),
		3 => array( 'Create', 'Deliver visuals, stories, and tools that resonate.' ),
		4 => array( 'Execute', 'Launch with impact.' ),
		5 => array( 'Optimize', 'Track, test, and grow continuously.' ),
	);
	foreach ( $steps as $i => $s ) {
		$fields['approach']['fields'][ "step{$i}_title" ] = array( "Step {$i}, title", 'text', $s[0] );
		$fields['approach']['fields'][ "step{$i}_text" ]  = array( "Step {$i}, text", 'textarea', $s[1] );
	}

	foreach ( xagencia_industries() as $i => $s ) {
		$fields['industries']['fields'][ "ind{$i}_title" ] = array( "Sector {$i}, name", 'text', $s[0] );
		$fields['industries']['fields'][ "ind{$i}_items" ] = array( "Sector {$i}, examples (one per line)", 'textarea', $s[1] );
	}

	return $fields;
}

/** Flat list: key => array( label, type, default ). */
function xagencia_field_index() {
	static $index = null;
	if ( null === $index ) {
		$index = array();
		foreach ( xagencia_fields() as $section ) {
			$index += $section['fields'];
		}
	}
	return $index;
}
