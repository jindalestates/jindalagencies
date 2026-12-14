export const data = window.jindalData;
export const { contact, services, urls } = data;
export const quoteHref = 'mailto:' + contact.email + '?subject=Quote%20request';
export const pad = ( n ) => String( n ).padStart( 2, '0' );
