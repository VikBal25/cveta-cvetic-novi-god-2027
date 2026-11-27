<?php
/**
 * Two languages: Serbian (main, at the normal addresses) and English (same addresses under /en/).
 *
 * - The /en/ prefix is taken off the request before WordPress reads it, so every page,
 *   product and category exists in both languages without copies.
 * - Links built with home_url() get /en/ automatically while the visitor is in English.
 * - Texts of the theme go through cc_t( 'Serbian text' ); English is in cc_i18n_en().
 * - hreflang links tell Google which address is which language.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- Language of this request ---------- */

if ( ! defined( 'CC_LANG' ) ) {
	$cc_uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$cc_lang = 'sr';
	if ( preg_match( '#^/en(?=/|\?|$)#', $cc_uri ) ) {
		$cc_lang = 'en';
		$cc_rest = substr( $cc_uri, 3 );
		if ( '' === $cc_rest || '?' === $cc_rest[0] ) {
			$cc_rest = '/' . $cc_rest;
		}
		$_SERVER['REQUEST_URI'] = $cc_rest; // WordPress now sees the normal address.
	}
	define( 'CC_LANG', $cc_lang );
	unset( $cc_uri, $cc_lang, $cc_rest );
}

function cc_lang() {
	return CC_LANG;
}

function cc_is_en() {
	return 'en' === CC_LANG;
}

/** Translate a theme text: Serbian in, English out when the visitor reads in English. */
function cc_t( $sr ) {
	if ( ! cc_is_en() ) {
		return $sr;
	}
	static $map = null;
	if ( null === $map ) {
		$map = cc_i18n_en();
	}
	return $map[ $sr ] ?? $sr;
}

/** The same page in the other language (current address with or without /en/). */
function cc_lang_url( $lang ) {
	$base = untrailingslashit( get_option( 'home' ) );
	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = remove_query_arg( array( 'add-to-cart', 'removed_item', 'undo_item', '_wpnonce' ), $path );
	return 'en' === $lang ? $base . '/en' . $path : $base . $path;
}

/* ---------- Links stay in the chosen language ---------- */

add_filter( 'home_url', function ( $url, $path ) {
	if ( ! cc_is_en() || ( is_admin() && ! wp_doing_ajax() ) ) {
		return $url;
	}
	// Technical addresses stay as they are.
	if ( preg_match( '#^/?(wp-json|wp-admin|wp-content|wp-includes|wp-login|wp-sitemap|xmlrpc|feed)#', (string) $path ) ) {
		return $url;
	}
	// Relative links ("/?wc-ajax=…" used by WooCommerce scripts).
	if ( '' !== $url && '/' === $url[0] && '/' !== substr( $url, 1, 1 ) ) {
		return preg_match( '#^/en(/|\?|$)#', $url ) ? $url : '/en' . $url;
	}
	$base = untrailingslashit( get_option( 'home' ) );
	if ( 0 !== strpos( $url, $base ) || 0 === strpos( $url, $base . '/en/' ) || $url === $base . '/en' ) {
		return $url;
	}
	return $base . '/en' . substr( $url, strlen( $base ) );
}, 10, 2 );

// WordPress would "correct" /en/… back to the Serbian address; in English we trust the address as typed.
add_filter( 'redirect_canonical', function ( $redirect ) {
	return cc_is_en() ? false : $redirect;
} );

/* ---------- Page language for browsers, Google and WooCommerce ---------- */

add_filter( 'language_attributes', function ( $attr ) {
	$lang = cc_is_en() ? 'en' : 'sr-Latn';
	return preg_replace( '/lang="[^"]*"/', 'lang="' . $lang . '"', $attr );
} );

// WooCommerce texts (cart, checkout, notices) in English on /en/; the admin keeps its language.
add_filter( 'locale', function ( $locale ) {
	return ( cc_is_en() && ! is_admin() ) ? 'en_US' : $locale;
} );
add_filter( 'determine_locale', function ( $locale ) {
	return ( cc_is_en() && ! is_admin() ) ? 'en_US' : $locale;
} );

add_action( 'wp_head', function () {
	if ( is_404() || is_search() ) {
		return;
	}
	$sr = cc_lang_url( 'sr' );
	$en = cc_lang_url( 'en' );
	echo '<link rel="alternate" hreflang="sr" href="' . esc_url( $sr ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( $en ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $sr ) . '">' . "\n";
}, 3 );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'lang-' . CC_LANG;
	return $classes;
} );

/* ---------- Language switcher ---------- */

/**
 * SR | EN pill. $variant: 'pill' (header) or 'menu' (mobile drawer, with full names).
 */
function cc_lang_switcher( $variant = 'pill' ) {
	$langs = array(
		'sr' => array( 'SR', 'Srpski' ),
		'en' => array( 'EN', 'English' ),
	);
	$out = '<div class="lang-switch lang-switch--' . esc_attr( $variant ) . '" role="group" aria-label="' . esc_attr( cc_t( 'Jezik' ) ) . '">';
	foreach ( $langs as $code => $names ) {
		$on    = CC_LANG === $code;
		$label = 'menu' === $variant ? $names[1] : $names[0];
		$out  .= '<a href="' . esc_url( cc_lang_url( $code ) ) . '" hreflang="' . esc_attr( $code ) . '" lang="' . esc_attr( $code ) . '"'
			. ' class="' . ( $on ? 'on' : '' ) . '"' . ( $on ? ' aria-current="true"' : '' )
			. ' title="' . esc_attr( $names[1] ) . '" data-lang="' . esc_attr( $code ) . '">' . esc_html( $label ) . '</a>';
	}
	return $out . '</div>';
}

/* ---------- English texts ---------- */

function cc_i18n_en() {
	return array(
		// Header and menus.
		'Početna'                => 'Home',
		'O nama'                 => 'About us',
		'Asortiman'              => 'Shop',
		'Aktuelnosti'            => 'News',
		'Česta pitanja'          => 'FAQ',
		'Kontakt'                => 'Contact',
		'Svi proizvodi'          => 'All products',
		'Lista želja'            => 'Wishlist',
		'Korpa'                  => 'Cart',
		'Glavni meni'            => 'Main menu',
		'Otvori meni'            => 'Open menu',
		'Zatvori meni'           => 'Close menu',
		'Meni'                   => 'Menu',
		'Pretraga proizvoda…'    => 'Search products…',
		'Pretraga proizvoda'     => 'Search products',
		'Jezik'                  => 'Language',
		'Cveta Cvetić – Flower & Gift shop, početna' => 'Cveta Cvetić – Flower & Gift shop, home',
		// Categories.
		'Buketi'                 => 'Bouquets',
		'Mini buketi'            => 'Mini bouquets',
		'Cvetni aranžmani'       => 'Flower arrangements',
		'Večna ruža'             => 'Eternal rose',
		'Poklon set'             => 'Gift sets',
		'Saksijsko cveće'        => 'Potted plants',
		'Helijum baloni'         => 'Helium balloons',
		'Kad je teško'           => 'Sympathy flowers',
		'Bidermajeri'            => 'Bridal bouquets',
		'Dodaci'                 => 'Extras',
		'Specijalne ponude'      => 'Special offers',
		// Home page.
		'Cveće koje<br>govori više<br>od reči' => 'Flowers that<br>say more<br>than words',
		'Vaš omiljeni izbor cvetnih aranžmana u Novom Sadu' => 'Your favourite flower shop in Novi Sad',
		'Poruči buket'           => 'Order a bouquet',
		'Od 2016'                => 'Since 2016',
		'Večna<br>ruža'          => 'Eternal<br>rose',
		'Poklon<br>set'          => 'Gift<br>sets',
		'Mini buketi<br>već od'  => 'Mini bouquets<br>from',
		'Saksijsko<br>cveće'     => 'Potted<br>plants',
		'Helijum<br>baloni'      => 'Helium<br>balloons',
		'Najprodavanije'         => 'Best sellers',
		'Pogledaj sve'           => 'View all',
		'Sveže i<br>pažljivo birano' => 'Fresh and<br>carefully chosen',
		'Brza dostava<br>u Novom Sadu' => 'Fast delivery<br>in Novi Sad',
		'Sigurna<br>kupovina'    => 'Safe<br>shopping',
		'Poklanjamo<br>emocije'  => 'We gift<br>emotions',
		'Niste sigurni šta da izaberete?' => 'Not sure what to choose?',
		'Pozovite nas:'          => 'Call us:',
		'Pošaljite upit'         => 'Send a message',
		// Product cards.
		'Dodaj u korpu'          => 'Add to cart',
		'Pogledaj'               => 'View',
		'Sa medom'               => 'With teddy',
		'Novo'                   => 'New',
		'Akcija'                 => 'Sale',
		'Dodaj u listu želja'    => 'Add to wishlist',
		// Footer.
		'Informacije'            => 'Information',
		'Naručivanje, plaćanje i dostava' => 'Ordering, payment & delivery',
		'Uslovi korišćenja i prodaje' => 'Terms of use and sale',
		'Pravila privatnosti'    => 'Privacy policy',
		'Mapa sajta'             => 'Sitemap',
		'Matični broj'           => 'Company ID',
		'Cvećara Cveta Cvetić'   => 'Cveta Cvetić Flower Shop',
		// Scripts (cookie notice, cart and wishlist messages).
		'Koristimo samo neophodne kolačiće (korpa, lista želja) kako bi sajt radio kako treba.' => 'We only use essential cookies (cart, wishlist) so the site works properly.',
		'Saznajte više'          => 'Learn more',
		'U redu'                 => 'OK',
		'Greška pri dodavanju u korpu. Pokušajte ponovo.' => 'Could not add to cart. Please try again.',
		'Pogledaj korpu'         => 'View cart',
		'Dodato u listu želja.'  => 'Added to wishlist.',
		'Uklonjeno iz liste želja.' => 'Removed from wishlist.',
		'Dodato u korpu.'        => 'Added to cart.',
		'Završi kupovinu'        => 'Checkout',
		'Vreme preuzimanja'      => 'Pickup time',
		'Vreme dostave'          => 'Delivery time',
		'Lista želja je prazna'  => 'Your wishlist is empty',
		'Kliknite na srce na proizvodu da ga sačuvate za kasnije.' => 'Tap the heart on a product to save it for later.',
		'Ukloni iz liste želja'  => 'Remove from wishlist',
		'Lista želja trenutno nije dostupna. Osvežite stranicu.' => 'The wishlist is not available right now. Please refresh the page.',
	);
}

/** Texts used by theme.js, sent with the page (English only when needed). */
function cc_i18n_js() {
	if ( ! cc_is_en() ) {
		return new stdClass();
	}
	$keys = array( 'Koristimo samo neophodne kolačiće (korpa, lista želja) kako bi sajt radio kako treba.', 'Saznajte više', 'U redu', 'Greška pri dodavanju u korpu. Pokušajte ponovo.', 'Pogledaj korpu', 'Dodato u listu želja.', 'Lista želja', 'Uklonjeno iz liste želja.', 'Dodato u korpu.', 'Završi kupovinu', 'Vreme preuzimanja', 'Vreme dostave', 'Lista želja je prazna', 'Kliknite na srce na proizvodu da ga sačuvate za kasnije.', 'Asortiman', 'Ukloni iz liste želja', 'Pogledaj', 'Dodaj u korpu', 'Lista želja trenutno nije dostupna. Osvežite stranicu.' );
	$out  = array();
	foreach ( $keys as $k ) {
		$out[ $k ] = cc_t( $k );
	}
	return $out;
}
