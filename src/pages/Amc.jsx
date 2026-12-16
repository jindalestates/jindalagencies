import { data, contact, quoteHref, urls } from '../data';
import { cx, Icon, Arrow, Roll, Reveal, Fade } from '../ui';
import { PageHero, Cta } from '../chrome';

const plans = [
	{ name: 'Preventive AMC', desc: 'Scheduled preventive maintenance and health checks.', price: 'Custom quote', note: 'Based on the assets covered', button: 'Request a quote',
		items: [ 'Scheduled preventive maintenance', 'Performance audits & health checks', 'Software & firmware updates', 'On-call & remote assistance' ] },
	{ name: 'Comprehensive AMC', desc: 'Everything in Preventive, plus repairs and spare parts.', price: 'Custom quote', note: 'Based on the assets covered', button: 'Request a quote', featured: true,
		items: [ 'Everything in Preventive AMC', 'Hardware troubleshooting & repairs', 'Spare-part replacement', 'Prompt on-site technical support', 'Guaranteed response times' ] },
	{ name: 'Multi-site & institutions', desc: 'For institutions and multi-site organisations across India.', price: 'Let’s talk', note: 'Tailored to your locations', button: 'Talk to us',
		items: [ 'Everything in Comprehensive AMC', 'Pan-India engineer coverage', 'Networking & power equipment', 'Dedicated support team' ] },
];
const Head = ( { children } ) => <div className="section-head section-head--center"><Fade as="h2" className="section-title">{ children }</Fade></div>;

export default function Amc() {
	return (
		<Fragment>
			<PageHero title="Annual Maintenance Contracts & Support" image={ { src: urls.theme + '/assets/img/pages/amc-hero.jpg', width: 612, height: 408, alt: '' } } />
			<section className="section">
				<div className="container">
					<div className="section-head">
						<div><Fade as="h2" className="section-title">What every AMC includes</Fade></div>
						<p className="section-head__aside">Covers computers, laptops, CCTV, projectors, interactive LEDs, networking and power equipment.</p>
					</div>
					<div className="card-grid card-grid--3">
						{ data.amc.commitments.map( ( [ icon, title, text ] ) => (
							<div key={ title } className="card"><span className="card__icon"><Icon name={ icon } /></span><h3>{ title }</h3><p>{ text }</p></div>
						) ) }
					</div>
				</div>
			</section>
			<section className="section section--tint">
				<div className="container repair-split">
					<Reveal className="repair-split__media window" wipe>
						<img src={ urls.theme + '/assets/img/amc-repair.jpg' } width="1024" height="576" alt="Technician repairing a desktop computer" loading="lazy" decoding="async" />
					</Reveal>
					<div className="repair-split__text">
						<p className="label">Repairs &amp; upgrades</p>
						<h2 className="section-title section-title--sm">Computer &amp; laptop repairs, on your AMC</h2>
						<p>Our engineers diagnose and repair desktops and laptops on site or at our workshop: hardware faults, component replacement, upgrades and clean-up for slow machines.</p>
						<ul className="check-list">
							<li>Hardware diagnosis and component replacement</li>
							<li>Genuine spare parts with warranty</li>
							<li>Data-safe repairs and backups where needed</li>
						</ul>
					</div>
				</div>
			</section>
			<section className="section">
				<div className="container">
					<Head>Preventive and comprehensive cover</Head>
					<div className="plans">
						{ plans.map( ( p ) => (
							<Reveal key={ p.name } className={ cx( 'plan', p.featured && 'plan--featured' ) }>
								{ p.featured && <span className="plan__flag">Most complete</span> }
								<h3 className="plan__name">{ p.name }</h3>
								<p className="plan__desc">{ p.desc }</p>
								<p className="plan__price">{ p.price }<small>{ p.note }</small></p>
								<a className={ 'btn btn--block ' + ( p.featured ? 'btn--primary' : 'btn--secondary' ) } href={ quoteHref }><Roll text={ p.button } /> <Arrow /></a>
								<ul className="check-list">{ p.items.map( ( it ) => <li key={ it }><Icon name="check" /> { it }</li> ) }</ul>
							</Reveal>
						) ) }
					</div>
					<p className="plans-note">Not sure which plan fits? Call <a href={ 'tel:' + contact.phone_raw }>{ contact.phone }</a> and we’ll help you choose.</p>
				</div>
			</section>
			<section className="section">
				<div className="container">
					<Head>Why organisations sign an AMC with us</Head>
					<div className="card-grid card-grid--3">
						{ data.amc.benefits.map( ( [ title, text ] ) => <div key={ title } className="card card--plain"><h3>{ title }</h3><p>{ text }</p></div> ) }
					</div>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
