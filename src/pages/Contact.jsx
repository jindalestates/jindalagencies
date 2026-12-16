import { data, contact, urls } from '../data';
import { Icon, Fade } from '../ui';
import { PageHero } from '../chrome';
import { EnquiryForm } from '../form';

const Card = ( { href, external, icon, wa, label, value, note, breakValue } ) => {
	const Tag = href ? 'a' : 'div';
	return (
		<Tag className="contact-card" href={ href } target={ external ? '_blank' : undefined } rel={ external ? 'noopener' : undefined }>
			<span className={ wa ? 'contact-card__icon contact-card__icon--wa' : 'contact-card__icon' }><Icon name={ icon } /></span>
			<span><small>{ label }</small><strong className={ breakValue ? 'break' : undefined }>{ value }</strong>{ note && <em>{ note }</em> }</span>
		</Tag>
	);
};

export default function Contact() {
	const lines = contact.address_lines;
	return (
		<Fragment>
			<PageHero title="Contact us" image={ { src: urls.theme + '/assets/img/pages/contact.jpg', width: 623, height: 350, alt: '' } } />
			<section className="section">
				<div className="container contact-layout">
					<div className="contact-cards">
						<Card href={ 'tel:' + contact.phone_raw } icon="phone" label="Primary helpline" value={ contact.phone } note={ 'Also ' + contact.phone_2 } />
						<Card href={ 'https://wa.me/' + contact.whatsapp } external wa icon="whatsapp" label="WhatsApp" value="Chat with us" note="Quick questions & quotes" />
						<Card href={ 'mailto:' + contact.email } icon="mail" label="Email — enquiries & support" value={ contact.email } breakValue />
						<Card icon="clock" label="Office hours" value={ contact.hours } note={ '24/7 helpline for urgent support: ' + contact.phone } />
						<Card href={ contact.map_link } external icon="pin" label="Mumbai office" value={ lines[ 0 ] } note={ lines[ 1 ] + ', ' + lines[ 2 ] } />
					</div>
					<div className="form-card">
						<h2 className="form-card__title">Send us your requirement</h2>
						<EnquiryForm />
					</div>
				</div>
			</section>
			<section className="section map">
				<div className="container">
					<iframe title="Jindal Agencies office location — Mahavir Chambers, Samuel Street, Mumbai" src={ contact.map_embed } loading="lazy" referrerPolicy="no-referrer-when-downgrade" allowFullScreen />
				</div>
			</section>
			<section className="section">
				<div className="container faq">
					<div><Fade as="h2" className="faq__title"><strong>Good questions,</strong> straight answers.</Fade></div>
					<div className="faq__list">
						{ data.faqs.map( ( [ q, a ], i ) => (
							<details key={ q } open={ 0 === i }><summary>{ q } <Icon name="plus" /></summary><p>{ a }</p></details>
						) ) }
					</div>
				</div>
			</section>
		</Fragment>
	);
}
