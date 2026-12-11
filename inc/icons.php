<?php
/**
 * Inline SVG icons (24px grid, stroke-based).
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

function jindal_icon( $name, $class = '' ) {
	$p = array(
		'laptop'   => '<path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v9H4z"/><path d="M2 19h20"/><path d="M4 15l-2 4"/><path d="M20 15l2 4"/>',
		'display'  => '<rect x="2" y="3" width="20" height="13" rx="2"/><path d="M8 21h8"/><path d="M12 16v5"/><path d="M15.5 8.5l-4 3-2-1.5"/>',
		'camera'   => '<path d="M3 7l12-3 2 7-12 3z"/><path d="M17 8l4-1v6l-4-1"/><path d="M6 14l1 3h-4"/><path d="M3 21v-4"/>',
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
		'network'  => '<rect x="9" y="2" width="6" height="5" rx="1"/><rect x="2" y="17" width="6" height="5" rx="1"/><rect x="16" y="17" width="6" height="5" rx="1"/><path d="M12 7v5M5 17v-2a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v2"/>',
		'recycle'  => '<path d="M7 19H4.8a1.8 1.8 0 0 1-1.6-2.7L7 9.5"/><path d="M11 19h8.2a1.8 1.8 0 0 0 1.6-2.7l-1.2-2.1"/><path d="M14 16l-3 3 3 3"/><path d="M8.3 13.6L7 9.5l-4 1.2"/><path d="M9.3 5.6l1.1-1.9a1.8 1.8 0 0 1 3.1 0l3.9 6.8"/><path d="M13.4 9.4l4.1 1.1 1.1-4.1"/>',
		'wrench'   => '<path d="M14.7 6.3a4 4 0 0 0 5 5L22 13.6 13.6 22l-2.3-2.3a4 4 0 0 0-5-5L2 10.4 10.4 2z" transform="scale(.9) translate(1.3 1.3)"/>',
		'award'    => '<circle cx="12" cy="8" r="6"/><path d="M8.2 13.3L7 22l5-3 5 3-1.2-8.7"/>',
		'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'map'      => '<path d="M12 22s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'headset'  => '<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><path d="M21 15a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2zM3 15a2 2 0 0 0 2 2h1v-6H5a2 2 0 0 0-2 2z"/><path d="M19 17v1a3 3 0 0 1-3 3h-3"/>',
		'badge'    => '<path d="M12 2l2.4 1.8 3-.2.9 2.9 2.5 1.7-1 2.8 1 2.8-2.5 1.7-.9 2.9-3-.2L12 22l-2.4-1.8-3 .2-.9-2.9-2.5-1.7 1-2.8-1-2.8 2.5-1.7.9-2.9 3 .2z"/><path d="M8.5 12l2.3 2.3 4.7-4.6"/>',
		'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
		'sliders'  => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
		'heart'    => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
		'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'check'    => '<path d="M20 6L9 17l-5-5"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'mail'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/>',
		'pin'      => '<path d="M12 22s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'    => '<path d="M18 6L6 18M6 6l12 12"/>',
		'chevron'  => '<path d="M6 9l6 6 6-6"/>',
		'quote'    => '<path d="M7 11H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6a5 5 0 0 1-3 4.6M18 11h-3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6a5 5 0 0 1-3 4.6"/>',
		'whatsapp' => '<path d="M3 21l1.6-4.7A9 9 0 1 1 8 19.7z"/><path d="M9 9.5c.3 1.6 1.9 3.6 4 4.5l1.2-1.1 2 .9c-.2 1.1-1.2 1.7-2.2 1.6-3-.4-5.9-3.2-6.3-6.2-.1-1 .5-2 1.6-2.2l.9 2z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/>',
		'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
		'target'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
		'desktop'  => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M9 20h6M12 16v4"/>',
		'cpu'      => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M9 6h6M9 10h6"/><circle cx="12" cy="16" r="1.5"/>',
		'tablet'   => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M11 18h2"/>',
		'monitor'  => '<rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/>',
		'projector'=> '<rect x="2" y="8" width="20" height="9" rx="2"/><circle cx="16" cy="12.5" r="2.5"/><path d="M5 12.5h5M5 20v-3M19 20v-3"/>',
		'screen'   => '<path d="M3 4h18M4 4v11h16V4M12 15v5M9 20h6"/>',
		'server'   => '<rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="13" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 16.5h.01"/>',
		'intercom' => '<rect x="6" y="2" width="12" height="20" rx="2"/><circle cx="12" cy="8" r="2.5"/><path d="M9.5 14h5M9.5 17h5"/>',
		'battery'  => '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 11v2"/><path d="M11 9l-2 3h3l-2 3"/>',
		'router'   => '<rect x="2" y="13" width="20" height="7" rx="2"/><path d="M6 16.5h.01M10 16.5h.01M8 13l-2-6M16 13l2-6"/>',
		'wifi'     => '<path d="M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0M2 9a15 15 0 0 1 20 0"/><path d="M12 19.5h.01"/>',
		'cable'    => '<path d="M17 3v4a2 2 0 0 1-2 2h-1M7 21v-4a2 2 0 0 1 2-2h1"/><path d="M14 9a5 5 0 0 1 0 6h-4a5 5 0 0 0 0 6"/><rect x="15" y="1" width="4" height="3" rx=".5"/><rect x="5" y="20" width="4" height="3" rx=".5"/>',
		'harddrive'=> '<rect x="2" y="12" width="20" height="8" rx="2"/><path d="M5.5 5.5L2 12h20l-3.5-6.5A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.5zM6 16h.01M10 16h.01"/>',
		'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'moon'     => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
		'mark'     => '<path d="M7 17L17 7M9 7h8v8"/><path d="M4 12l5-5M12 20l5-5" opacity=".55"/>',
		'external' => '<path d="M7 17L17 7M8 7h9v9"/>',
		'lock'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'truck'    => '<path d="M1 3h14v13H1zM15 8h4l3 3v5h-7"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
		'plus'     => '<path d="M12 5v14M5 12h14"/>',
		'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
		'chevron-left'  => '<path d="M15 6l-6 6 6 6"/>',
		'star'     => '<path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon %s" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( $class ),
		$p[ $name ]
	);
}
