<?php
/**
 * Privacy Policy and Disclaimer pages.
 *
 * Pages live in the database, so the theme creates them on WordPress the first
 * time an administrator loads the dashboard (or when the theme is activated),
 * only if they don't exist yet. After that they are ordinary pages: edit them
 * under Pages and the theme never overwrites your changes.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

/** Bump when new default pages are added, so existing sites pick them up. */
if ( ! defined( 'JINDAL_LEGAL_VERSION' ) ) {
	define( 'JINDAL_LEGAL_VERSION', 4 );
}

/** Slug => [ title, content ]. Company details come from inc/data.php. */
if ( ! function_exists( 'jindal_legal_pages' ) ) {
function jindal_legal_pages() {
	$c       = jindal_contact();
	$email   = esc_html( $c['email'] );
	$mailto  = esc_attr( 'mailto:' . $c['email'] );
	$phone   = esc_html( $c['phone'] );
	$address = esc_html( implode( ', ', $c['address_lines'] ) );
	$updated = esc_html( wp_date( 'j F Y' ) );
	$contact = '<p><strong>Jindal Agencies</strong><br>' . $address . '<br>Phone: ' . $phone . '<br>Email: <a href="' . $mailto . '">' . $email . '</a></p>';

	$privacy = <<<HTML
<p><em>Last updated: {$updated}</em></p>
<p>This Privacy Policy explains how Jindal Agencies ("we", "us") collects, uses and protects personal information when you visit this website or contact us. We collect only what we need to answer your enquiry and serve you, and we never sell your information.</p>

<h2>1. Who we are</h2>
{$contact}

<h2>2. Information we collect</h2>
<p><strong>Information you give us.</strong> When you send an enquiry through the form on this website we receive your name, phone number and, if you provide them, your email address, organisation, the service you are interested in and your message. We also receive the details you share when you call, email or message us on WhatsApp.</p>
<p><strong>Information collected automatically.</strong> Like every website, our hosting server records technical data such as your IP address, browser type and the pages requested, for security and to keep the site running. The website does not use advertising or analytics cookies. It stores one small setting in your browser for the current visit (so the opening animation is not repeated), and the WhatsApp chat button remembers whether you closed it.</p>

<h2>3. How we use your information</h2>
<ul>
<li>To reply to your enquiry, call you back and prepare quotations.</li>
<li>To supply, install and support the products and services you order, including AMC visits and repairs.</li>
<li>To keep records of enquiries and orders, and to meet our legal, tax and accounting obligations.</li>
<li>To protect the website against spam and misuse.</li>
</ul>
<p>We do not use your information for unrelated marketing without your consent, and we do not sell or rent it to anyone.</p>

<h2>4. Who can see your information</h2>
<p>Enquiries are saved in our website's admin area and emailed to our business inbox. They are seen only by our team and by service providers who help us run the business (for example our web hosting and email providers), who may use them only on our behalf.</p>
<p>This website also uses a few third-party services, which receive your IP address when they load and are governed by their own privacy policies:</p>
<ul>
<li><strong>Google Fonts</strong>, which supplies the typeface used on the site.</li>
<li><strong>Google Maps</strong>, which shows our office location on the Contact page.</li>
<li><strong>WhatsApp</strong> (Meta), when you use the WhatsApp button or submit the enquiry form. After you submit the form, a button opens a WhatsApp message with the details you entered, which you can review and send yourself; WhatsApp then handles that message under its own privacy policy.</li>
</ul>
<p>We may disclose information if required by law, court order or a government authority.</p>

<h2>5. How long we keep it</h2>
<p>We keep enquiry details for as long as needed to respond and to maintain our customer relationship, and longer only where the law requires us to keep business records. You can ask us to delete your details at any time (see section 7).</p>

<h2>6. How we protect it</h2>
<p>The website is served over a secure (HTTPS) connection, access to enquiries is limited to authorised staff, and the enquiry form is protected against spam. No method of transmission over the internet is completely secure, but we take reasonable steps to keep your information safe.</p>

<h2>7. Your rights</h2>
<p>Under the Digital Personal Data Protection Act, 2023 and other applicable Indian law you may ask us to:</p>
<ul>
<li>tell you what personal information we hold about you and how it is used;</li>
<li>correct or update it;</li>
<li>delete it, or withdraw any consent you have given;</li>
<li>nominate another person to exercise these rights on your behalf.</li>
</ul>
<p>Email <a href="{$mailto}">{$email}</a> or call {$phone}. We will respond within the time required by law.</p>

<h2>8. Children</h2>
<p>This website is meant for businesses, institutions and adults. We do not knowingly collect personal information from children under 18. If you believe a child has sent us their details, please contact us and we will delete them.</p>

<h2>9. Other websites</h2>
<p>Our pages link to other websites, such as manufacturer sites, Instagram and WhatsApp. We are not responsible for their content or privacy practices.</p>

<h2>10. Changes to this policy</h2>
<p>We may update this policy from time to time. The latest version will always be on this page, with the date it was last updated.</p>

<h2>11. Grievance Officer</h2>
<p>If you have a concern about how your information is handled, please contact our Grievance Officer:</p>
<p><strong>Hitesh R. Jindal</strong>, Founder, Jindal Agencies<br>{$address}<br>Phone: {$phone}<br>Email: <a href="{$mailto}">{$email}</a></p>
HTML;

	$disclaimer = <<<HTML
<p><em>Last updated: {$updated}</em></p>
<p>The information on this website is provided by Jindal Agencies for general information about our products and services. By using this website you accept this disclaimer.</p>

<h2>Accuracy of information</h2>
<p>We work to keep the content accurate and up to date, but we make no warranty that it is complete, current or free of errors. Product names, specifications, features, images and availability are based on information from manufacturers and may change without notice. Pictures are for illustration only.</p>

<h2>Prices and quotations</h2>
<p>Nothing on this website is an offer to sell at a particular price. Prices, stock and delivery times are confirmed only in a written quotation or invoice from Jindal Agencies.</p>

<h2>Advice and recommendations</h2>
<p>Suggestions on this website are general in nature. The right solution for your premises depends on your requirements and, where needed, a site survey. Please speak to our team before making purchasing decisions.</p>

<h2>Warranties</h2>
<p>New products carry the manufacturer's warranty on the manufacturer's terms. Warranty on refurbished products and the scope of any AMC are as stated in your quotation, invoice or contract.</p>

<h2>Trademarks and logos</h2>
<p>Apple, Dell, HP, ASUS, Lenovo and other product and brand names, logos and trademarks shown on this website belong to their respective owners. Their use here identifies products we supply and does not imply endorsement beyond our business relationship. Client names and logos belong to the respective organisations and are shown to identify customers we have served; testimonials reflect individual experiences.</p>

<h2>Limitation of liability</h2>
<p>To the fullest extent permitted by law, Jindal Agencies is not liable for any loss or damage arising from the use of, or reliance on, information on this website, or from the website being temporarily unavailable.</p>

<h2>External links</h2>
<p>Links to other websites are provided for convenience. We do not control and are not responsible for their content, availability or privacy practices.</p>

<h2>Governing law</h2>
<p>This disclaimer is governed by the laws of India, and the courts at Mumbai have exclusive jurisdiction.</p>

<h2>Contact</h2>
<p>Questions about this disclaimer? Get in touch:</p>
{$contact}
HTML;

	return array(
		'privacy-policy' => array( 'Privacy Policy', $privacy ),
		'disclaimer'     => array( 'Disclaimer', $disclaimer ),
	);
}
}

/** Create any missing legal page (or fill in WordPress's unpublished default template); published pages are never touched. */
if ( ! function_exists( 'jindal_ensure_legal_pages' ) ) {
function jindal_ensure_legal_pages() {
	if ( (int) get_option( 'jindal_legal_version' ) >= JINDAL_LEGAL_VERSION ) {
		return;
	}
	/* Version 4: reword the WhatsApp sentence in an already-published policy. Only that sentence changes. */
	$policy_old = get_page_by_path( 'privacy-policy' );
	if ( $policy_old && 'publish' === $policy_old->post_status && str_contains( $policy_old->post_content, 'Submitting the form opens a WhatsApp message with the details you entered, which you can review and send yourself;' ) ) {
		wp_update_post( array( 'ID' => $policy_old->ID, 'post_content' => str_replace( 'Submitting the form opens a WhatsApp message with the details you entered, which you can review and send yourself;', 'After you submit the form, a button opens a WhatsApp message with the details you entered, which you can review and send yourself;', $policy_old->post_content ) ) );
	}
	/* Version 3: swap the old WhatsApp sentence in an already-published policy. Only that sentence changes. */
	$policy = get_page_by_path( 'privacy-policy' );
	if ( $policy && 'publish' === $policy->post_status && str_contains( $policy->post_content, '<li><strong>WhatsApp</strong> (Meta), only if you choose to chat with us through the WhatsApp button.</li>' ) ) {
		wp_update_post( array( 'ID' => $policy->ID, 'post_content' => str_replace( '<li><strong>WhatsApp</strong> (Meta), only if you choose to chat with us through the WhatsApp button.</li>', '<li><strong>WhatsApp</strong> (Meta), when you use the WhatsApp button or submit the enquiry form. After you submit the form, a button opens a WhatsApp message with the details you entered, which you can review and send yourself; WhatsApp then handles that message under its own privacy policy.</li>', $policy->post_content ) ) );
	}
	foreach ( jindal_legal_pages() as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		/* WordPress installs ship an unpublished "Privacy Policy" template with this slug.
		   Fill it in and publish it; a draft someone actually wrote is left alone. */
		if ( $existing && 'publish' !== $existing->post_status ) {
			$body = trim( (string) $existing->post_content );
			if ( '' === $body || str_contains( $body, 'Suggested text:' ) || str_contains( $body, 'wp:heading' ) ) {
				wp_update_post(
					array(
						'ID'           => $existing->ID,
						'post_status'  => 'publish',
						'post_title'   => $page[0],
						'post_content' => $page[1],
					)
				);
			}
		}
		$id = $existing ? $existing->ID : wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_name'      => $slug,
				'post_title'     => $page[0],
				'post_content'   => $page[1],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);
		if ( 'privacy-policy' === $slug && $id && ! is_wp_error( $id ) ) {
			$current = (int) get_option( 'wp_page_for_privacy_policy' );
			if ( ! $current || 'publish' !== get_post_status( $current ) ) {
				update_option( 'wp_page_for_privacy_policy', (int) $id );
			}
		}
	}
	update_option( 'jindal_legal_version', JINDAL_LEGAL_VERSION );
}
}
add_action( 'after_switch_theme', 'jindal_ensure_legal_pages' );
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'publish_pages' ) ) {
			jindal_ensure_legal_pages();
		}
	}
);
