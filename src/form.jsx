import { data, contact, services, urls } from './data';
import { Icon, Arrow, Roll } from './ui';

const messages = {
	sent: [ 'notice--ok', 'status', 'Thank you — we’ve received your enquiry and will call you back shortly.' ],
	invalid: [ 'notice--err', 'alert', 'Please add your name and a phone number or email so we can reach you.' ],
	error: [ 'notice--err', 'alert', 'Something went wrong. Please try again, or call us on ' + contact.phone + '.' ],
};

/* Posts to admin-post.php; inc/enquiry.php saves and emails the enquiry. */
export function EnquiryForm( { selected = '', compact = false } ) {
	const notice = messages[ data.form.status ];
	/* A WhatsApp draft with the filled-in details opens in a new tab, ready to send; the form
	   still posts to the server so the enquiry is also saved and emailed. */
	const draft = ( form ) => {
		const v = ( name ) => ( form.elements[ name ] ? String( form.elements[ name ].value || '' ).trim() : '' );
		if ( v( 'company_website' ) ) { return; }
		const lines = [ 'Hello Jindal Agencies, I would like a call back.', '' ];
		[ [ 'name', 'Name' ], [ 'phone', 'Phone' ], [ 'email', 'Email' ], [ 'organisation', 'Organisation' ], [ 'service', 'Interested in' ], [ 'message', 'Requirement' ] ].forEach( ( [ key, label ] ) => {
			if ( v( key ) ) { lines.push( label + ': ' + v( key ) ); }
		} );
		window.open( 'https://wa.me/' + contact.whatsapp + '?text=' + encodeURIComponent( lines.join( '\n' ) ), '_blank', 'noopener' );
	};
	/* One click, one enquiry: the button stays off while the page posts. */
	/* Re-enabled after a few seconds in case the visitor comes back with the Back button. */
	const lock = ( e ) => {
		draft( e.currentTarget );
		const btn = e.currentTarget.querySelector( '[type="submit"]' );
		if ( btn ) {
			btn.disabled = true;
			setTimeout( () => { btn.disabled = false; }, 6000 );
		}
	};
	const options = [ ...services.map( ( s ) => s.title ), 'AMC & Support', 'Something else' ];
	return (
		<form className={ compact ? 'form form--compact' : 'form' } id="enquiry" method="post" action={ data.form.action } onSubmit={ lock }>
			{ notice && (
				<div className={ 'notice ' + notice[ 0 ] } role={ notice[ 1 ] }>{ 'sent' === data.form.status && <Icon name="check" /> } { notice[ 2 ] }</div>
			) }
			<input type="hidden" name="action" value="jindal_enquiry" />
			<input type="hidden" name="_wp_http_referer" value={ window.location.pathname + window.location.search } />
			<div className="hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabIndex="-1" autoComplete="off" /></label></div>
			<div className="form__grid">
				<label className="field"><span>Name <em>*</em></span><input type="text" name="name" required autoComplete="name" /></label>
				<label className="field"><span>Phone <em>*</em></span><input type="tel" name="phone" required autoComplete="tel" inputMode="tel" /></label>
				<label className="field"><span>Email</span><input type="email" name="email" autoComplete="email" /></label>
				<label className="field"><span>Organisation</span><input type="text" name="organisation" autoComplete="organization" /></label>
				<label className="field field--full"><span>I’m interested in</span>
					<select name="service" defaultValue={ selected }>
						<option value="">Choose a service</option>
						{ options.map( ( o ) => <option key={ o } value={ o }>{ o }</option> ) }
					</select>
				</label>
				{ ! compact && (
					<label className="field field--full"><span>How can we help?</span><textarea name="message" rows="4" placeholder="e.g. 40 laptops for a new computer lab, CCTV for two floors, AMC for our office…" /></label>
				) }
			</div>
			<button className="btn btn--primary btn--block" type="submit"><Roll text="Request a call back" /> <Arrow /></button>
			<p className="form__note">Prefer to talk? Call { contact.phone }. Sending also opens a WhatsApp message with your details, ready for you to send. Your details are only used to respond to this enquiry — see our <a href={ urls.privacy }>Privacy Policy</a>.</p>
		</form>
	);
}
