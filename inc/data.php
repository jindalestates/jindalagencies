<?php
/**
 * Site content, taken from the existing pages so the theme does not
 * depend on page-builder shortcodes.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

/** Business contact details. */
if ( ! function_exists( 'jindal_contact' ) ) {
function jindal_contact( $key = null ) {
	$c = array(
		'phone'         => '+91 98210 12221',
		'phone_raw'     => '+919821012221',
		'phone_2'       => '+91 80801 22221',
		'phone_2_raw'   => '+918080122221',
		'whatsapp'      => '919821012221',
		'email'         => 'hitesh@jindalagencies.co.in',
		'hours'         => '10:00 AM – 6:00 PM',
		'address_lines' => array( 'Office no. 26, 4th Floor, Mahavir Chambers', '333/337 Samuel Street', 'Mumbai – 400 003' ),
		'map_embed'     => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d739.0576676958277!2d72.83606457121057!3d18.95062237430711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7cfd35b5e5209%3A0x45f97c5a8d4a1377!2sJindal%20Agencies!5e0!3m2!1sen!2sin!4v1797407797018!5m2!1sen!2sin',
		'map_link'      => 'https://www.google.com/maps/search/?api=1&query=Mahavir+Chambers,+Samuel+Street,+Masjid+Bandar,+Mumbai+400003',
	);
	return null === $key ? $c : ( $c[ $key ] ?? '' );
}
}

/** Media used by the theme (attachment IDs from the media library). */
if ( ! function_exists( 'jindal_media' ) ) {
function jindal_media( $key ) {
	$m = array(
		'logo'      => 3461,
		'hero'      => 3476,
		'about'     => 3435,
		'workspace' => 3472,
		'amc'       => 3496,
	);
	return $m[ $key ] ?? 0;
}
}

/** Services, keyed by page slug (children of /our-services/). */
if ( ! function_exists( 'jindal_services' ) ) {
function jindal_services() {
	return array(
		'personal-computing-solutions-computers-laptops' => array(
			'title'   => 'Personal Computing Solutions',
			'tag'     => 'Computers & Laptops',
			'icon'    => 'laptop',
			'image'   => 3436,
			'header'  => 'assets/img/pages/computing-hero.jpg',
			'short'   => 'Laptops, desktops and workstations from Apple, Dell, HP, ASUS and Lenovo — configured, deployed and supported.',
			'intro'   => 'End-to-end personal computing for individuals and enterprises. As partners of Apple, Dell, HP, ASUS and Lenovo, we supply the latest computers, laptops, workstations, notebooks and tablet PCs.',
			'label'   => 'Our expertise includes',
			'brands'  => array(
				array( 'Apple', 'assets/img/brands/apple.png' ),
				array( 'Dell', 'assets/img/brands/dell.png' ),
				array( 'HP', 'assets/img/brands/hp.png' ),
				array( 'ASUS', 'assets/img/brands/asus.png' ),
				array( 'Lenovo', 'assets/img/brands/lenovo.png' ),
				array( 'Acer', 'assets/img/brands/acer.png' ),
				array( 'Microsoft Surface', 'assets/img/brands/surface.png' ),
				array( 'LG', 'assets/img/brands/lg.png' ),
			),
			'items'   => array(
				array( 'Sales & supply', 'An extensive product range tailored to every user profile and workload.' ),
				array( 'Customised configurations', 'Tailor-made setups with quick delivery and enterprise-scale fulfilment.' ),
				array( 'Installation & deployment', 'OS setup, software installation, imaging, asset labelling and desk-side installation to reduce your IT workload.' ),
				array( 'Optimisation & repairs', 'Virus removal, OS installs, RAM/SSD upgrades, data recovery, full system optimisation and repairs.' ),
				array( 'Lifecycle management', 'Warranty handling, buyback of older systems, and flexible procurement — purchase, leasing or bundled IT packages.' ),
			),
		),
		'interactive-display-visual-solutions-interactive-led-projectors' => array(
			'title'   => 'Interactive Displays & Projectors',
			'tag'     => 'Interactive LED & Projectors',
			'icon'    => 'display',
			'image'   => 3452,
			'header'  => 'assets/img/pages/interactive-hero.jpg',
			'short'   => 'Interactive LED panels, projectors and screens for classrooms, boardrooms and event spaces.',
			'intro'   => 'Transform classrooms and workspaces with interactive LED screens, projectors and projection screens that make collaboration, teaching and presentations more engaging.',
			'label'   => 'Our services include',
			'items'   => array(
				array( 'Consultation & selection', 'Expert guidance on the right display for your room, audience and budget.' ),
				array( 'Professional installation', 'Proper mounting, optimal viewing setup and integration with your existing AV systems.' ),
				array( 'Content assistance', 'Help creating engaging presentations, educational material and promotional content.' ),
				array( 'Training & support', 'Hands-on user training, manuals and ongoing technical support.' ),
				array( 'Maintenance & repairs', 'Regular servicing, upgrades and repairs for peak performance and longevity.' ),
			),
		),
		'cctv-cameras-security-solutions' => array(
			'title'   => 'CCTV & Security Solutions',
			'tag'     => 'Surveillance',
			'icon'    => 'camera',
			'image'   => 3453,
			'header'  => 'assets/img/pages/cctv-hero.jpg',
			'short'   => 'Surveillance systems planned for your premises, installed cleanly and viewable from your phone.',
			'intro'   => 'Complete peace of mind with CCTV surveillance tailored to your space and security needs — from site survey to mobile viewing.',
			'label'   => 'Our CCTV services include',
			'items'   => array(
				array( 'Site assessment & planning', 'Expert advice on camera placement for full coverage without blind spots.' ),
				array( 'Professional installation', 'Cabling, DVR/NVR configuration and mobile viewing setup.' ),
				array( 'Advanced features', 'Motion detection and secure footage storage.' ),
				array( 'Support & repairs', 'Maintenance, firmware updates, footage backup and repairs.' ),
			),
		),
		'communication-systems-epabx' => array(
			'title'   => 'Communication Systems (EPABX)',
			'tag'     => 'EPABX & Intercom',
			'icon'    => 'phone',
			'image'   => 3447,
			'header'  => 'assets/img/pages/epabx-hero.jpg',
			'short'   => 'EPABX, intercom, VoIP and SIP systems designed, programmed and maintained for your organisation.',
			'intro'   => 'Seamless internal and external communication with EPABX systems we design, install and maintain.',
			'label'   => 'Our EPABX solutions include',
			'items'   => array(
				array( 'System design & setup', 'VoIP and SIP-based solutions through to traditional intercom systems.' ),
				array( 'Configuration & management', 'Complete setup, line programming and extension management.' ),
				array( 'Reliability & repairs', 'Maintenance, troubleshooting, software upgrades and power-backup integration.' ),
			),
		),
		'power-protection-stabilizers-ups' => array(
			'title'   => 'Power Protection',
			'tag'     => 'Stabilizers & UPS',
			'icon'    => 'bolt',
			'image'   => 3437,
			'header'  => 'assets/img/pages/power-hero.jpg',
			'short'   => 'Correctly sized UPS and stabilizers that protect your equipment from fluctuations and outages.',
			'intro'   => 'Protect valuable IT and electronic equipment from voltage fluctuations and power failures with high-quality stabilizers and UPS systems.',
			'label'   => 'Our power solutions include',
			'items'   => array(
				array( 'Load analysis & sizing', 'Expert consultation to choose the right capacity for your setup.' ),
				array( 'Installation & testing', 'Professional setup, battery replacement and performance validation.' ),
				array( 'Continuous protection', 'Emergency support, preventive maintenance and AMC plans for round-the-clock protection.' ),
			),
		),
		'networking-products-services' => array(
			'title'   => 'Networking Products & Services',
			'tag'     => 'LAN, Wi-Fi & Security',
			'icon'    => 'network',
			'image'   => 'assets/img/networking-router.jpg',
			'header'  => 'assets/img/pages/networking-hero.jpg',
			'short'   => 'Routers, switches, firewalls, Wi-Fi and structured cabling — designed, configured and managed.',
			'intro'   => 'A robust, secure digital backbone for your operations — from network design to ongoing management.',
			'label'   => 'Our networking services include',
			'items'   => array(
				array( 'Supply & configuration', 'Routers, switches, firewalls, wireless access points and structured cabling.' ),
				array( 'Network setup', 'IP configuration, Wi-Fi optimisation and network security implementation.' ),
				array( 'Management & support', 'Monitoring, firmware updates, troubleshooting and proactive issue resolution.' ),
				array( 'Specialised services', 'Home networking, firewall management, LAN/WAN management and wired & wireless setup.' ),
			),
		),
		'refurbished-products' => array(
			'title'   => 'Refurbished Products',
			'tag'     => 'Refurbished Laptops & Desktops',
			'icon'    => 'recycle',
			'image'   => 3472,
			'header'  => 'assets/img/pages/refurbished-hero.jpg',
			'short'   => 'Certified refurbished laptops, desktops, monitors and accessories with warranty options.',
			'intro'   => 'Cost-effective IT hardware: certified refurbished laptops, desktops, monitors and accessories, quality-checked and ready to work.',
			'lead'    => 'We supply certified refurbished laptops and desktops, quality-checked and ready to work, with warranty options to suit your budget.',
			'label'   => 'Our refurbished services include',
			'items'   => array(
				array( 'Quality assurance', 'Rigorous quality checks on every product.' ),
				array( 'Customisation', 'Installation, software licensing, performance tuning and custom configuration.' ),
				array( 'Flexible options', 'Warranty options, trade-in and buyback programmes.' ),
				array( 'Support & repairs', 'Ongoing support and repair services.' ),
			),
		),
	);
}
}

/** Reasons to choose Jindal Agencies. */
if ( ! function_exists( 'jindal_reasons' ) ) {
function jindal_reasons() {
	return array(
		array( 'award', 'Over 30 years of expertise', 'Decades of industry knowledge and a proven track record in end-user computing and IT solutions.' ),
		array( 'grid', 'One partner, every service', 'Computers, laptops, CCTV, projectors, interactive LEDs, networking, AMC and repairs — under one roof.' ),
		array( 'map', 'Pan-India reach', 'More than 5,000 devices supplied and deployed nationwide.' ),
		array( 'headset', '24/7 dedicated support', 'A round-the-clock helpline and experienced technical team that keeps downtime to a minimum.' ),
		array( 'badge', 'Certified engineers', 'Pre-sales and deployment teams of qualified engineers, trained by leading vendors.' ),
		array( 'shield', 'Quality & reliability', 'Partnerships with Apple, Dell, HP, ASUS and Lenovo mean you get genuine, dependable equipment.' ),
		array( 'sliders', 'Customised solutions', 'Tailor-made configurations and procurement models — purchase, leasing or bundled packages.' ),
		array( 'heart', 'Gold-standard service', 'Proactive monitoring, prompt resolution and personal attention — aiming for 100% satisfaction.' ),
	);
}
}

/** AMC commitments. */
if ( ! function_exists( 'jindal_amc' ) ) {
function jindal_amc() {
	return array(
		'commitments' => array(
			array( 'shield', '360° coverage', 'Preventive and comprehensive plans for computers, laptops, CCTV, projectors and interactive LEDs.' ),
			array( 'clock', 'Guaranteed response times', 'On-call support, remote assistance and prompt on-site visits.' ),
			array( 'check', 'Proactive maintenance', 'Scheduled preventive maintenance, performance audits and regular health checks.' ),
			array( 'wrench', 'Troubleshooting & repairs', 'Hardware fixes, software and firmware updates, and spare-part replacement.' ),
			array( 'badge', 'Expert team', 'Certified engineers with over 30 years of experience in end-user computing.' ),
			array( 'map', 'Nationwide reach', 'IT and networking AMC services across India with trained engineering staff.' ),
		),
		'benefits'    => array(
			array( 'Time & cost savings', 'One decision that saves valuable time, at predictable, cost-effective rates.' ),
			array( 'Peace of mind', 'No more firefighting — your systems stay up and running.' ),
			array( 'Dedicated support', 'A committed team focused on 100% customer satisfaction.' ),
		),
	);
}
}

/** Client testimonials. */
if ( ! function_exists( 'jindal_testimonials' ) ) {
function jindal_testimonials() {
	return array(
		array( 'We have been associated with Jindal Agencies for 30 years and have upgraded our entire computer lab and smart classrooms with them. From consultation to installation, the team was professional, fast and incredibly knowledgeable. The interactive displays have transformed our teaching.', 'Fr. Flovi D’Souza', 'Principal, Don Bosco High School, Matunga, Mumbai' ),
		array( 'Jindal Agencies has been our IT partner for over 15 years. Their AMC support is proactive, their response time is unmatched, and their pricing is always fair. We’ve never had to worry about downtime.', 'Mr. Suhil Sawant', 'Stratygy Inc.' ),
		array( 'Jindal Agencies helped us upgrade our entire IT infrastructure with zero downtime. Their support is top-notch!', 'Fr. Crispino D’Souza', 'Principal, Don Bosco High School, Pune' ),
		array( 'Most reliable, fast and honest — exactly what you want in an IT partner.', 'Fr. Bonnie Borges', 'St. Joseph’s, Wadala' ),
		array( 'I bought a refurbished workstation and it runs like new. The team helped me choose the right specs for my design work and optimised the system before delivery. Great value and great service!', 'Bespoke', 'Refurbished workstation customer' ),
	);
}
}

/** Client logos. */
if ( ! function_exists( 'jindal_clients' ) ) {
function jindal_clients() {
	return array(
		array( 3353, 'Don Bosco, Borivali' ),
		array( 3352, 'Bosco Boys Home, Borivali' ),
		array( 3354, 'Holy Family Institute of Nursing Education, Kurla' ),
		array( 3355, 'Mittal Builders' ),
		array( 3356, 'St. Dominic Savio School, Andheri' ),
		array( 3357, 'St. Joseph’s School, Wadala' ),
		array( 3429, 'Yadav Hospital, Nallasopara' ),
	);
}
}

/** Equipment we supply and support (tile grid). */
if ( ! function_exists( 'jindal_equipment' ) ) {
function jindal_equipment() {
	return array(
		array( 'laptop', 'Laptops' ),
		array( 'desktop', 'Desktops' ),
		array( 'cpu', 'Workstations' ),
		array( 'tablet', 'Tablet PCs' ),
		array( 'monitor', 'Monitors' ),
		array( 'display', 'Interactive LED' ),
		array( 'projector', 'Projectors' ),
		array( 'screen', 'Projection screens' ),
		array( 'camera', 'CCTV cameras' ),
		array( 'server', 'DVR / NVR' ),
		array( 'phone', 'EPABX' ),
		array( 'intercom', 'Intercom' ),
		array( 'battery', 'UPS' ),
		array( 'bolt', 'Stabilizers' ),
		array( 'router', 'Routers' ),
		array( 'network', 'Switches' ),
		array( 'shield', 'Firewalls' ),
		array( 'wifi', 'Wi-Fi access points' ),
		array( 'cable', 'Structured cabling' ),
		array( 'recycle', 'Refurbished' ),
		array( 'harddrive', 'RAM & SSD upgrades' ),
	);
}
}

/** Who we serve (tabbed section). */
if ( ! function_exists( 'jindal_sectors' ) ) {
function jindal_sectors() {
	return array(
		'schools'    => array(
			'label' => 'Schools & colleges',
			'title' => 'Computer labs and smart classrooms that just work.',
			'text'  => 'From a single classroom to a whole campus — we supply, image and install lab machines and interactive displays, then keep them running term after term.',
			'items' => array( 'Computer labs set up end to end', 'Interactive LED panels & projectors', 'Teacher training and ongoing support' ),
			'image' => 3452,
		),
		'healthcare' => array(
			'label' => 'Hospitals',
			'title' => 'Dependable systems where downtime isn’t an option.',
			'text'  => 'Reliable desktops, networking, CCTV and power protection for hospitals and healthcare institutes — backed by a 24/7 helpline.',
			'items' => array( 'CCTV coverage planned for every floor', 'UPS & stabilizers sized to the load', 'Guaranteed response times under AMC' ),
			'image' => 3453,
		),
		'business'   => array(
			'label' => 'Businesses',
			'title' => 'Your whole office, handled by one IT partner.',
			'text'  => 'Laptops, networks, EPABX and security for offices of every size — on purchase, lease or bundled packages that fit your budget.',
			'items' => array( 'Enterprise-scale fulfilment and deployment', 'Office networks, Wi-Fi and firewalls', 'Lifecycle management and buyback' ),
			'image' => 3447,
		),
	);
}
}

/** Frequently asked questions (answers taken from the site's own content). */
if ( ! function_exists( 'jindal_faqs' ) ) {
function jindal_faqs() {
	return array(
		array( 'Which brands do you supply?', 'We are partners of Apple, Dell, HP, ASUS and Lenovo, and supply computers, laptops, workstations, notebooks and tablet PCs from them — along with displays, CCTV, networking and power equipment.' ),
		array( 'Do you work outside Mumbai?', 'Yes. We are based in Mumbai and deliver Pan-India — over 5,000 devices supplied and deployed nationwide, with AMC and networking support across India.' ),
		array( 'Can we lease instead of buying outright?', 'Yes. We offer outright purchase, leasing and bundled IT packages, so you can choose the model that suits your budget.' ),
		array( 'What does an AMC cover?', 'Our preventive and comprehensive plans cover computers, laptops, CCTV, projectors and interactive LEDs — with scheduled maintenance, health checks, troubleshooting, updates, spare-part replacement and on-site support.' ),
		array( 'Do you sell refurbished hardware?', 'Yes — certified refurbished laptops, desktops, monitors and accessories, each quality-checked, with warranty options plus trade-in and buyback programmes.' ),
		array( 'Will you take back our old systems?', 'We offer buyback options for older systems as part of our lifecycle management, which makes upgrading simpler and more affordable.' ),
		array( 'What if something breaks outside office hours?', 'Our office is open 10:00 AM – 6:00 PM, and our 24/7 helpline on +91 98210 12221 is there for urgent support.' ),
	);
}
}

/** Brands supplied. */
if ( ! function_exists( 'jindal_brands' ) ) {
function jindal_brands() {
	return array( 'Apple', 'Dell', 'HP', 'Lenovo', 'ASUS' );
}
}
