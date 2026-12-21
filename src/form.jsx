import { data, contact, services, urls } from './data';
import { Icon, Arrow, Roll } from './ui';

const { useState } = window.wp.element;

const messages = {
	invalid: [ 'notice--err', 'alert', 'Please add your name and a phone number or email so we can reach you.' ],
	error: [ 'notice--err', 'alert', 'Something went wrong. Please try again, or call us on ' + contact.phone + '.' ],
};

/* The WhatsApp message the visitor sends themselves: a plain link they click, so it is never blocked. */
const whatsappLink = ( form ) => {
	const v = ( name ) => ( form.elements[ name ] ? String( form.elements[ name ].value || '' ).trim() : '' );
	const lines = [ 'Hello Jindal Agencies, I would like a call back.', '' ];
	[ [ 'name', 'Name' ], [ 'phone', 'Phone' ], [ 'email', 'Email' ], [ 'organisation', 'Organisation' ], [ 'service', 'Interested in' ], [ 'message', 'Requirement' ] ].forEach( ( [ key, label ] ) => {
		if ( v( key ) ) { lines.push( label + ': ' + v( key ) ); }
	} );
	return 'https://wa.me/' + contact.whatsapp + '?text=' + encodeURIComponent( lines.join( '\n' ) );
};

/* Sends the enquiry in the background (no page reload), so the success message and the
   WhatsApp button appear right under the form. inc/enquiry.php saves and emails it. */
export function EnquiryForm( { selected = '', compact = false } ) {
	const [ state, setState ] = useState( { status: '', wa: '' } );
	const [ busy, setBusy ] = useState( false );
	const options = [ ...services.map( ( s ) => s.title ), 'AMC & Support', 'Something else' ];

	const submit = async ( e ) => {
		e.preventDefault();
		const form = e.currentTarget;
		if ( busy ) { return; }
		setBusy( true );
		const link = whatsappLink( form );
		const body = new URLSearchParams( new FormData( form ) );
		let status = 'error';
		/* The static GitHub Pages copy has no server: go straight to the WhatsApp step. */
		if ( ! data.form.action ) { status = 'sent'; }
		else try {
			const res = await fetch( data.form.action, { method: 'POST', body, credentials: 'same-origin' } );
			if ( res.url.includes( 'enquiry=sent' ) ) {
				status = 'sent';
			} else if ( res.url.includes( 'enquiry=invalid' ) ) {
				status = 'invalid';
			}
		} catch ( err ) {
			status = 'error';
		}
		if ( 'sent' === status ) {
			form.reset();
			setState( { status, wa: link } );
		} else {
			setState( { status, wa: '' } );
		}
		setBusy( false );
	};

	const note = state.status === 'sent' ? null : messages[ state.status ];
	return (
		<form className={ compact ? 'form form--compact' : 'form' } id="enquiry" method="post" action={ data.form.action } onSubmit={ submit }>
			{ state.status === 'sent' && (
				<div className="notice notice--ok" role="status">
					<Icon name="check" /> Thank you — we’ve received your enquiry and will call you back shortly.
					<div className="enquiry-wa">
						<a className="btn btn--primary" href={ state.wa } target="_blank" rel="noopener"><span>Send your details on WhatsApp</span> <Arrow /></a>
						<small>Optional: this opens WhatsApp with your details already written, so you only press send.</small>
					</div>
				</div>
			) }
			{ note && <div className={ 'notice ' + note[ 0 ] } role={ note[ 1 ] }>{ note[ 2 ] }</div> }
			<input type="hidden" name="action" value="jindal_enquiry" />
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
			<button className="btn btn--primary btn--block" type="submit" disabled={ busy }><Roll text={ busy ? 'Sending…' : 'Request a call back' } /> <Arrow /></button>
			<p className="form__note">Prefer to talk? Call { contact.phone }. Your details are only used to respond to this enquiry — see our <a href={ urls.privacy }>Privacy Policy</a>.</p>
		</form>
	);
}
