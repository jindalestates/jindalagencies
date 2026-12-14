/* Small building blocks shared by every view. */
import paths from './icon-paths';
import { motion, useReveal, useParallax } from './motion';

export const cx = ( ...names ) => names.filter( Boolean ).join( ' ' );

export function Icon( { name, className = '' } ) {
	if ( ! paths[ name ] ) { return null; }
	return (
		<svg className={ 'icon ' + className } width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" focusable="false" dangerouslySetInnerHTML={ { __html: paths[ name ] } } />
	);
}
export const Arrow = () => <Icon name="arrow" className="icon--arrow" />;

/** Media-library image; renders nothing if the attachment is missing. */
export function Img( { image, imgRef, sizes, eager, alt, ...rest } ) {
	if ( ! image ) { return null; }
	return (
		<img
			ref={ imgRef }
			src={ image.src }
			srcSet={ image.srcSet }
			sizes={ image.srcSet ? sizes || `(max-width: ${ image.width }px) 100vw, ${ image.width }px` : undefined }
			width={ image.width }
			height={ image.height }
			alt={ undefined === alt ? image.alt : alt }
			loading={ eager ? 'eager' : 'lazy' }
			decoding="async"
			{ ...rest }
		/>
	);
}
export function ParallaxImg( { strength = 0.07, ...props } ) {
	const ref = useParallax( strength );
	return <Img imgRef={ ref } data-parallax={ motion ? strength : undefined } { ...props } />;
}

/** Gets .is-in when scrolled into view. */
export function Reveal( { as: Tag = 'div', className, wipe, fade, children, ...rest } ) {
	const [ ref, inView ] = useReveal();
	return (
		<Tag ref={ ref } className={ cx( className, ! fade && 'reveal', wipe && motion && 'img-reveal', fade && motion && 'quote-fade', inView && 'is-in' ) } { ...rest }>
			{ children }
		</Tag>
	);
}
/** Heading or quote that fades up as one block. */
export const Fade = ( props ) => <Reveal fade { ...props } />;

/** Words rise out of a mask. */
export function Words( { text } ) {
	if ( ! motion ) { return text; }
	return text.split( ' ' ).map( ( word, i ) => (
		<Fragment key={ i }>
			{ i > 0 && ' ' }
			<span className="word"><span className="word__in" style={ { '--i': i } }>{ word }</span></span>
		</Fragment>
	) );
}
export function Chars( { text } ) {
	if ( ! motion ) { return text; }
	return text.split( '' ).map( ( ch, i ) => (
		<span className="char" key={ i }><span className="char__in" style={ { '--i': i } }>{ ' ' === ch ? '\u00a0' : ch }</span></span>
	) );
}

/** Label that rolls over on hover (buttons and navigation). */
export const Roll = ( { text } ) => <span className="roll" data-text={ text }><span>{ text }</span></span>;

export const LinkArrow = ( { href, className, children } ) => (
	<a className={ cx( 'link-arrow', className ) } href={ href }>{ children } <Icon name="external" /></a>
);
