import { services, urls, pad, data } from '../data';
import { cx, Icon, Arrow, Roll, Reveal, Fade, ParallaxImg } from '../ui';
import { PageHero, Cta } from '../chrome';

export default function Services() {
	return (
		<Fragment>
			<PageHero title="Our Services" image={ { src: urls.theme + '/assets/img/pages/services.jpg', width: 1600, height: 1067, alt: '' } } />
			<section className="section">
				<div className="container">
					<div className="service-list">
						{ services.map( ( s, i ) => (
							<article key={ s.slug } className={ cx( 'service-row', i % 2 === 1 && 'service-row--flip' ) }>
								<Reveal as="a" className="service-row__media" wipe href={ s.url } tabIndex="-1" aria-hidden="true" data-cursor="View">
									<ParallaxImg image={ s.image.card } sizes="(min-width: 1000px) 520px, 100vw" />
								</Reveal>
								<div className="service-row__body">
									<p className="service-row__tag"><span>{ pad( i + 1 ) }</span>{ s.tag }</p>
									<Fade as="h2" className="section-title section-title--sm"><a href={ s.url }>{ s.title }</a></Fade>
									<p>{ s.intro }</p>
									<ul className="check-list check-list--compact">{ s.items.map( ( [ name ] ) => <li key={ name }><Icon name="check" /> { name }</li> ) }</ul>
									<a className="btn btn--outline" href={ s.url }><Roll text="View details" /> <Arrow /></a>
								</div>
							</article>
						) ) }
					</div>
				</div>
			</section>
			<section className="section section--tint">
				<div className="container amc-teaser">
					<div>
						<Fade as="h2" className="section-title section-title--sm">Annual Maintenance Contract</Fade>
						<p>Preventive and comprehensive AMC plans covering computers, laptops, CCTV, projectors, interactive LEDs, networking and power equipment.</p>
					</div>
					<a className="btn btn--primary btn--lg" href={ urls.amc }><Roll text="View AMC plans" /> <Arrow /></a>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
