import { data, urls } from '../data';
import { motion, useReveal } from '../motion';
import { cx, Icon, Arrow, Roll, Reveal, Fade, ParallaxImg } from '../ui';
import { PageHero, Cta } from '../chrome';

const stats = [ [ '30+', 'years of experience' ], [ '5,000+', 'devices deployed' ], [ '24/7', 'helpline' ], [ '5', 'leading brand partnerships' ] ];
const points = [ 'Tailor-made configurations', 'Enterprise-scale fulfilment, quick delivery', 'Warranty handling and buyback' ];

function Stats() {
	const [ ref, inView ] = useReveal();
	return (
		<div ref={ ref } className={ cx( 'stats-band', motion && inView && 'is-in' ) }>
			{ stats.map( ( [ n, label ] ) => <div key={ label }><strong>{ n }</strong><span>{ label }</span></div> ) }
		</div>
	);
}

export default function Why() {
	return (
		<Fragment>
			<PageHero title="Why Choose Jindal Agencies" image={ { src: urls.theme + '/assets/img/pages/why.jpg', width: 1600, height: 900, alt: '' } } />
			<section className="section">
				<div className="container">
					<div className="card-grid card-grid--4">
						{ data.reasons.map( ( [ icon, title, text ] ) => <div key={ title } className="card"><span className="card__icon"><Icon name={ icon } /></span><h3>{ title }</h3><p>{ text }</p></div> ) }
					</div>
				</div>
			</section>
			<section className="section section--flush" aria-label="In numbers">
				<div className="container" style={ { paddingInline: 0 } }><Stats /></div>
			</section>
			<section className="section">
				<div className="container split">
					<Reveal className="split__media" wipe>
						<ParallaxImg image={ data.media.workspace } className="rounded-img" sizes="(min-width: 1000px) 540px, 100vw" />
					</Reveal>
					<div className="split__copy">
						<Fade as="h2" className="section-title section-title--sm">Purchase, leasing or bundled packages</Fade>
						<p>Tailor-made configurations and procurement models. We also offer buyback and certified refurbished options.</p>
						<ul className="check-list">{ points.map( ( p ) => <li key={ p }><Icon name="check" /> { p }</li> ) }</ul>
						<a className="btn btn--primary" href={ urls.contact + '#enquiry' }><Roll text="Talk to our team" /> <Arrow /></a>
					</div>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
