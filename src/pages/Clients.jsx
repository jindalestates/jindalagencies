import { data, services, urls } from '../data';
import { cx, Img, Reveal, Fade, ParallaxImg } from '../ui';
import { PageHero, Cta } from '../chrome';

export default function Clients() {
	const quotes = data.testimonials;
	/* Three columns of tiles: [type, index]. Extra testimonials are added in turn. */
	const columns = [
		[ [ 'light', 0 ], [ 'photo', 0 ] ],
		[ [ 'photo', 1 ], [ 'dark', 2 ], [ 'light', 4 ] ],
		[ [ 'light', 1 ], [ 'photo', 2 ], [ 'light', 3 ] ],
	];
	for ( let i = 5; i < quotes.length; i++ ) { columns[ i % 3 ].push( [ 'light', i ] ); }

	const tile = ( [ type, i ] ) => {
		if ( 'photo' === type ) {
			return services[ i ] && (
				<Reveal key={ type + i } className="wall__photo" wipe>
					<ParallaxImg image={ services[ i ].image.large } alt={ services[ i ].title } sizes="(min-width: 900px) 420px, 100vw" />
				</Reveal>
			);
		}
		return quotes[ i ] && (
			<Reveal as="figure" key={ type + i } className={ cx( 'wall__card', 'dark' === type && 'wall__card--dark' ) }>
				<blockquote>{ quotes[ i ][ 0 ] }</blockquote>
				<figcaption><strong>{ quotes[ i ][ 1 ] }</strong><span>{ quotes[ i ][ 2 ] }</span></figcaption>
			</Reveal>
		);
	};

	return (
		<Fragment>
			<PageHero title="Clients & Testimonials" crumbs={ [ [ 'About', urls.about ] ] } image={ { src: urls.theme + '/assets/img/pages/clients-hero.jpg', width: 612, height: 408, alt: '' } } />
			<section className="section">
				<div className="container">
					<Fade as="h2" className="section-title voices__title">What our clients say</Fade>
					<div className="wall">{ columns.map( ( column, i ) => <div key={ i } className="wall__col">{ column.map( tile ) }</div> ) }</div>
				</div>
			</section>
			<section className="section section--tint">
				<div className="container">
					<Fade as="h2" className="section-title voices__title">Our clients</Fade>
					<ul className="client-wall" aria-label="Clients">
						{ data.clients.map( ( c ) => (
							<li key={ c.name }><span className="client-wall__logo"><Img image={ c.image } alt="" /></span><span className="client-wall__name">{ c.name }</span></li>
						) ) }
					</ul>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
