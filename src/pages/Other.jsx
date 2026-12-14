/* Pages the theme does not design itself: legacy pages, posts, archives and 404. */
import { data, contact, urls } from '../data';
import { Img, Roll } from '../ui';
import { PageHero, Cta } from '../chrome';

export function Generic() {
	const { title, crumbs, html } = data.page;
	return (
		<Fragment>
			<PageHero title={ title } crumbs={ crumbs } />
			<section className="section"><div className="container prose" dangerouslySetInnerHTML={ { __html: html } } /></section>
			<Cta />
		</Fragment>
	);
}

export function Archive() {
	const { title, posts, pagination } = data.page;
	return (
		<Fragment>
			<PageHero title={ title } />
			<section className="section">
				<div className="container">
					{ posts.length ? (
						<div className="post-grid">
							{ posts.map( ( p ) => (
								<article key={ p.url } className="post-card">
									{ p.image && <a className="post-card__media" href={ p.url } data-cursor="View"><Img image={ p.image } /></a> }
									<div className="post-card__body">
										<p className="post-card__date">{ p.date }</p>
										<h2 className="post-card__title"><a href={ p.url }>{ p.title }</a></h2>
										<p>{ p.excerpt }</p>
									</div>
								</article>
							) ) }
						</div>
					) : <p>Nothing found.</p> }
					<div dangerouslySetInnerHTML={ { __html: pagination || '' } } />
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}

export function NotFound() {
	return (
		<section className="section notfound">
			<div className="container notfound__inner">
				<p className="eyebrow">Error 404</p>
				<h1 className="section-title">We couldn’t find that page</h1>
				<p className="lead">It may have moved. Try one of these instead, or call us on <a href={ 'tel:' + contact.phone_raw }>{ contact.phone }</a>.</p>
				<div className="hero__actions">
					<a className="btn btn--primary" href={ urls.home }><Roll text="Go to homepage" /></a>
					<a className="btn btn--outline" href={ urls.services }><Roll text="View services" /></a>
					<a className="btn btn--outline" href={ urls.contact }><Roll text="Contact us" /></a>
				</div>
			</div>
		</section>
	);
}
