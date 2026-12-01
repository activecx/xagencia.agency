<?php
/**
 * Fixed line icons (sectors and the three about cards), by position.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

function xagencia_icons() {
	return array(
		'tiles' => array(
			'<svg class="tile__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3.2"/></svg>',
			'<svg class="tile__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4"/><path d="M11 13 20 4M16 4h4v4"/></svg>',
			'<svg class="tile__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 4h11L22 10 12 21 2 10l4.5-6Z"/><path d="M2 10h20M9 4l-1.5 6L12 21l4.5-11L15 4"/></svg>',
		),
		'industries' => array(
			1 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3l1.9 5.6L18.5 10.500l-5.6 1.9L11 18l-1.9-5.6L3.5 10.500l5.6-1.9L11 3Z"/><path d="M19 15l.8 2.200L22 18l-2.2.8L19 21l-.8-2.200L16 18l2.2-.8L19 15Z"/></svg>',
			2 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v8a2 2 0 0 0 2 2v8M5 3v5M9 3v5M5 8a2 2 0 0 0 4 0M17 3c-2.2 2-2.8 5-2.8 8H17v10"/></svg>',
			3 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 19h18M4.5 19a7.5 7.5 0 0 1 15 0M12 8.500v3M9.5 8.500h5"/></svg>',
			4 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 13H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
			5 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V7l8-4v18M12 9l8 3v9M2 21h20M8 9.500v.01M8 13.500v.01M8 17.500v.01M16 14.500v.01M16 18v.01"/></svg>',
			6 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="4"/><path d="M12 8v8M8 12h8"/></svg>',
			7 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5L2 9Z"/><path d="M6 11.500V16c2 2.3 10 2.3 12 0v-4.500M22 9v6"/></svg>',
			8 => '<svg class="ind-card__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 5.500l-3 13"/></svg>',
		),
	);
}
