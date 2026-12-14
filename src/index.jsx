import { data } from './data';
import { startMotion, runCurtain } from './motion';
import { Header, Footer, Cursor } from './chrome';
import Home from './pages/Home';
import About from './pages/About';
import Amc from './pages/Amc';
import Clients from './pages/Clients';
import Contact from './pages/Contact';
import Services from './pages/Services';
import Service from './pages/Service';
import Why from './pages/Why';
import { Generic, Archive, NotFound } from './pages/Other';

const { createRoot, render, useEffect } = window.wp.element;
const views = { home: Home, about: About, amc: Amc, clients: Clients, contact: Contact, services: Services, service: Service, why: Why, generic: Generic, archive: Archive, notfound: NotFound };

function App() {
	const View = views[ data.view ] || Generic;
	useEffect( () => {
		runCurtain();
		/* The browser cannot jump to #enquiry before React has drawn it. */
		const target = window.location.hash && document.getElementById( window.location.hash.slice( 1 ) );
		if ( target ) { target.scrollIntoView(); }
	}, [] );
	return (
		<Fragment>
			<a className="skip-link" href="#main">Skip to content</a>
			<Header />
			<main id="main" className="site-main"><View /></main>
			<Footer />
			<Cursor />
		</Fragment>
	);
}

startMotion();
const root = document.getElementById( 'jindal-root' );
if ( createRoot ) { createRoot( root ).render( <App /> ); } else { render( <App />, root ); }
