import { data, services, urls, pad } from '../data';
import { Icon, Reveal, Fade, ParallaxImg } from '../ui';
import { PageHero, Cta } from '../chrome';
import { EnquiryForm } from '../form';

export default function Service() {
	const s = services.find( ( item ) => item.slug === data.service );
	return (
		<Fragment>
			<PageHero title={ s.title } subtitle={ s.tag } crumbs={ [ [ 'Services', urls.services ] ] } image={ s.image.header || s.image.large } />
			{ s.brands && (
				<section className="brand-band">
					<div className="container">
						<div className="brand-strip" aria-label="Brands we supply">
							<p className="brand-strip__title">Brands we supply</p>
							<ul className="brand-strip__list">
								{ s.brands.map( ( b ) => <li key={ b.name } className="brand-strip__item"><img src={ b.src } alt={ b.name } loading="lazy" decoding="async" /></li> ) }
							</ul>
						</div>
					</div>
				</section>
			) }
			<section className="section">
				<div className="container service-layout">
					<div className="service-layout__main">
						<Reveal className="service-feature window" wipe>
							<div className="window__bar">
								<div className="window__dots" aria-hidden="true"><span /><span /><span /></div>
								<div className="window__url"><Icon name={ s.icon } /> { s.tag }</div>
							</div>
							<div className="window__body"><ParallaxImg image={ s.image.large } sizes="(min-width: 1000px) 760px, 100vw" eager /></div>
						</Reveal>
						{ s.lead && <p className="service-lead">{ s.lead }</p> }
						<p className="label">{ s.label } <Icon name="chevron-right" /></p>
						<Fade as="h2" className="section-title section-title--sm">What you get with Jindal Agencies</Fade>
						<div className="offer-grid">
							{ s.items.map( ( [ title, text ], i ) => <div key={ title } className="offer"><span className="offer__num">{ pad( i + 1 ) }</span><h3>{ title }</h3><p>{ text }</p></div> ) }
						</div>
						<div className="assurance">
							<span className="assurance__icon"><Icon name="shield" /></span>
							<div>
								<h3>Annual Maintenance Contract</h3>
								<p>Add this service to an <a href={ urls.amc }>Annual Maintenance Contract</a> for preventive maintenance, health checks and repairs.</p>
							</div>
						</div>
					</div>
					<aside className="service-layout__aside">
						<div className="form-card form-card--sticky">
							<h3 className="form-card__title">Get a quote for { s.title }</h3>
							<EnquiryForm selected={ s.title } compact />
						</div>
						<nav className="side-nav" aria-label="Other services">
							<h3 className="side-nav__title">Other services</h3>
							<ul>{ services.filter( ( o ) => o.slug !== s.slug ).map( ( o ) => <li key={ o.slug }><a href={ o.url }><Icon name={ o.icon } /> { o.title }</a></li> ) }</ul>
						</nav>
					</aside>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
