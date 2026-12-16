import { data, urls } from '../data';
import { cx, Reveal, Fade, ParallaxImg } from '../ui';
import { PageHero, Cta } from '../chrome';

const columns = [
	'Our journey began with a clear vision: to provide seamless, high-performance and secure technology that truly empowers our clients. We believe robust IT infrastructure is the backbone of modern success — and our mission is to keep yours running at its peak.',
	'Our certified pre-sales and deployment engineers handle everything from the first consultation to post-installation support. With more than 5,000 devices supplied and deployed Pan-India, our track record speaks for itself.',
	'We are more than a supplier — we are your strategic partner in navigating modern technology, keeping your systems future-ready and secure.',
];
const values = [
	[ 'Integrity', 'Every interaction conducted with honesty and transparency.', 'integrity' ],
	[ 'Customer focus', 'Your needs first, with solutions tailored to them.', 'customer' ],
	[ 'Excellence', 'The highest standards in every product and service.', 'excellence' ],
	[ 'Reliability', 'Systems that stay up and running, backed by committed support.', 'reliability' ],
];

export default function About() {
	return (
		<Fragment>
			<PageHero title="About Jindal Agencies" image={ { src: urls.theme + '/assets/img/pages/about.jpg', width: 1600, height: 1060, alt: '' } } />
			<section className="section">
				<div className="container">
					<div className="story__top">
						<Fade as="h2" className="section-title">Welcome to Jindal Agencies</Fade>
						<Fade as="p">Established over 30 years ago, Jindal Agencies has grown from its roots in Mumbai into a leading provider for businesses, healthcare facilities, educational institutions and individuals across India.</Fade>
					</div>
					<Reveal as="figure" className="story__media" wipe>
						<ParallaxImg image={ data.media.about } sizes="100vw" eager />
					</Reveal>
					<div className="story__cols">
						{ columns.map( ( text, i ) => <Reveal key={ i } className="story__col"><span>/0{ i + 1 }</span><p>{ text }</p></Reveal> ) }
					</div>
				</div>
			</section>
			<section className="section section--dark">
				<div className="container pledge">
					<Reveal as="figure">
						<Fade as="blockquote">“Our three decades in this industry have taught us that true success comes from genuine partnerships and an unwavering commitment to client satisfaction. We built Jindal Agencies on these principles, and they continue to guide every solution we deliver.”</Fade>
						<figcaption><strong>Hitesh R. Jindal</strong><span>Founder, Jindal Agencies</span></figcaption>
					</Reveal>
				</div>
			</section>
			<section className="section">
				<div className="container">
					<div className="values__head">
						<Fade as="h2" className="section-title">Our values</Fade>
					</div>
					<ol className="values">
						{ values.map( ( [ title, text, photo ], i ) => (
							<Reveal as="li" key={ title } className="value" tabIndex="0">
								<div className="value__inner">
									{ [ 'front', 'back' ].map( ( side ) => (
										<div key={ side } className={ 'value__face value__face--' + side } aria-hidden={ 'back' === side || undefined }>
											<span className="value__num">/0{ i + 1 }</span>
											<img className={ cx( 'value__img', 'back' === side && 'value__img--back' ) } src={ urls.theme + '/assets/img/values/' + photo + '.jpg' } width="600" height="400" alt="" loading="lazy" decoding="async" />
											<div className="value__body"><h3>{ title }</h3><p>{ text }</p></div>
										</div>
									) ) }
								</div>
							</Reveal>
						) ) }
					</ol>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
