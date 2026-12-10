<?php
/**
 * English version of the site.
 *
 * Turkish stays the default at the normal addresses. The English pages live under /en/ (for example /en/3d-scanning/)
 * and are the same WordPress pages: the finished HTML is translated on the way out with the dictionary in data/en.json,
 * so nothing has to be kept twice in Elementor. A text that is not in the dictionary (for example one changed later in
 * Elementor) simply stays Turkish until its English is added to data/en.json.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ dictionary */
function rego_en_data() {
	static $d = null;
	if ( null === $d ) {
		$f = REGO_SITE_DIR . 'data/en.json';
		$d = file_exists( $f ) ? json_decode( (string) file_get_contents( $f ), true ) : array();
		if ( ! is_array( $d ) ) {
			$d = array();
		}
		$d += array( 'slugs' => array(), 'seo' => array(), 'dict' => array() );
		// blog posts: their own file, keyed by the Turkish text of each paragraph, heading and list item
		$pf = REGO_SITE_DIR . 'data/en-posts.json';
		$pd = file_exists( $pf ) ? json_decode( (string) file_get_contents( $pf ), true ) : array();
		if ( ! empty( $pd['dict'] ) && is_array( $pd['dict'] ) ) {
			$d['dict'] += $pd['dict'];
		}
		// the file stores readable keys; look-ups use the normalised form
		$n = array();
		foreach ( $d['dict'] as $k => $v ) {
			$n[ rego_i18n_key( $k ) ] = $v;
		}
		$d['dict'] = $n;
	}
	return $d;
}

/** Look-up key for a piece of text: tags dropped, entities decoded, typographic quotes/dashes and spaces evened out. */
function rego_i18n_key( $s ) {
	$s = preg_replace( '/<[^>]*>/', ' ', (string) $s );
	$s = html_entity_decode( $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$s = strtr( $s, array( '“' => '"', '”' => '"', '„' => '"', '″' => '"', '‘' => "'", '’' => "'", '‚' => "'", '′' => "'", '–' => '-', '—' => '-', '…' => '...', '×' => 'x', "\xC2\xA0" => ' ', '&#8217;' => "'" ) );
	return trim( preg_replace( '/\s+/u', ' ', $s ) );
}

function rego_i18n_lookup( $text ) {
	$k = rego_i18n_key( $text );
	if ( '' === $k || ! preg_match( '/\p{L}/u', $k ) ) {
		return null;
	}
	$d = rego_en_data();
	return isset( $d['dict'][ $k ] ) ? $d['dict'][ $k ] : null;
}

/* ------------------------------------------------------------------ HTML translation */
const REGO_I18N_INLINE = '/^<\/?(a|b|strong|em|i|span|br|small|sup|sub|u|mark|abbr|code|time|s|q|cite|wbr)\b/i';
const REGO_I18N_ATTR   = '/\s(alt|title|placeholder|aria-label|data-label|value|content)="([^"]*)"/i';

/**
 * Splits HTML into translation units: runs of text with their inline markup (<b>, <a>, <span>…) between block tags.
 * $cb receives each unit and returns its replacement (or null to keep it). Script, style, svg and textarea are left alone.
 */
function rego_i18n_walk( $html, $cb, $attr_cb = null ) {
	$keep = array();
	$html = preg_replace_callback( '#<(script|style|svg|noscript)\b.*?</\1\s*>#is', function ( $m ) use ( &$keep ) {
		$keep[] = $m[0];
		return "\x01" . ( count( $keep ) - 1 ) . "\x01";
	}, $html );
	$tok = preg_split( '/(<!--.*?-->|<[^>]+>|\x01\d+\x01)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$out = '';
	$run = array();
	$flush = function () use ( &$run, &$out, $cb ) {
		if ( ! $run ) {
			return;
		}
		// tags and blanks at either end stay outside the unit
		$pre = '';
		$suf = '';
		while ( $run && ( '<' === $run[0][0] || '' === trim( $run[0] ) ) ) {
			$pre .= array_shift( $run );
		}
		while ( $run && ( '<' === $run[ count( $run ) - 1 ][0] || '' === trim( $run[ count( $run ) - 1 ] ) ) ) {
			$suf = array_pop( $run ) . $suf;
		}
		$core = implode( '', $run );
		$run  = array();
		if ( '' === $core ) {
			$out .= $pre . $suf;
			return;
		}
		preg_match( '/^\s*/u', $core, $l );
		preg_match( '/\s*$/u', $core, $r );
		$new = $cb( $core );
		if ( null === $new && false !== strpos( $core, '<' ) ) {
			// whole unit unknown: try its text pieces one by one
			$new = preg_replace_callback( '/(?<=^|>)([^<]+)(?=<|$)/', function ( $m ) use ( $cb ) {
				if ( '' === trim( $m[1] ) ) {
					return $m[1];
				}
				preg_match( '/^\s*/u', $m[1], $a );
				preg_match( '/\s*$/u', $m[1], $b );
				$t = $cb( $m[1] );
				return null === $t ? $m[1] : $a[0] . $t . $b[0];
			}, $core );
			$out .= $pre . $new . $suf;
			return;
		}
		$out .= $pre . ( null === $new ? $core : $l[0] . $new . $r[0] ) . $suf;
	};
	foreach ( $tok as $t ) {
		if ( "\x01" === $t[0] ) {
			$flush();
			$out .= $t;
		} elseif ( '<' === $t[0] ) {
			if ( $attr_cb && '<!' !== substr( $t, 0, 2 ) && '</' !== substr( $t, 0, 2 ) ) {
				$t = $attr_cb( $t );
			}
			if ( preg_match( REGO_I18N_INLINE, $t ) ) {
				$run[] = $t;
			} else {
				$flush();
				$out .= $t;
			}
		} else {
			$run[] = $t;
		}
	}
	$flush();
	return preg_replace_callback( '/\x01(\d+)\x01/', function ( $m ) use ( $keep ) {
		return $keep[ (int) $m[1] ];
	}, $out );
}

/** Tag names in order, e.g. "small,/small,b,/b": two texts with the same tags can replace each other. */
function rego_i18n_tags( $s ) {
	preg_match_all( '#<(/?)([a-z0-9]+)#i', (string) $s, $m, PREG_SET_ORDER );
	$o = array();
	foreach ( $m as $x ) {
		$o[] = $x[1] . strtolower( $x[2] );
	}
	return implode( ',', array_diff( $o, array( 'br', '/br' ) ) );
}

function rego_i18n_translate_html( $html ) {
	$home = untrailingslashit( home_url() );
	$fix  = function ( $s ) use ( $home ) {
		$s = preg_replace( '/\{\{LINK:([a-z0-9-]+)\}\}/', '{{HOME}}/$1/', $s );
		return str_replace( '{{HOME}}', $home, $s );
	};
	$html = rego_i18n_walk(
		$html,
		function ( $text ) use ( $fix ) {
			$t = rego_i18n_lookup( $text );
			if ( null === $t ) {
				return null;
			}
			// The translation must carry the same tags as the text it replaces; otherwise
			// (the page markup changed since it was written) the layout would break, so only
			// the plain text pieces are translated.
			if ( rego_i18n_tags( $t ) !== rego_i18n_tags( $text ) ) {
				return '' === rego_i18n_tags( $text ) ? $fix( wp_strip_all_tags( $t ) ) : null;
			}
			return $fix( $t );
		},
		function ( $tag ) {
			if ( ! preg_match( REGO_I18N_ATTR, $tag ) ) {
				return $tag;
			}
			$is_meta = 0 === stripos( $tag, '<meta' );
			return preg_replace_callback( REGO_I18N_ATTR, function ( $m ) use ( $is_meta, $tag ) {
				$a = strtolower( $m[1] );
				// "value" only for buttons/options shown as text, "content" only for meta descriptions/titles
				if ( ( 'content' === $a && ! $is_meta ) || ( 'value' === $a && ! preg_match( '/^<(option|input[^>]*type="(submit|button)")/i', $tag ) ) ) {
					return $m[0];
				}
				$t = rego_i18n_lookup( $m[2] );
				return null === $t ? $m[0] : ' ' . $m[1] . '="' . esc_attr( wp_strip_all_tags( $t ) ) . '"';
			}, $tag );
		}
	);
	return rego_i18n_links( $html );
}

/* ------------------------------------------------------------------ addresses */
/** Turkish page key => English path (without /en/). */
function rego_en_slugs() {
	return rego_en_data()['slugs'];
}

function rego_page_key( $id ) {
	return (string) get_post_meta( $id, '_rego_key', true );
}

/** Turkish post slug => its English translation (slug, title, seo_t, excerpt). */
function rego_en_posts() {
	static $p = null;
	if ( null === $p ) {
		$f = REGO_SITE_DIR . 'data/en-posts-index.json'; // kept apart from the big text file, which only English pages need
		$p = file_exists( $f ) ? json_decode( (string) file_get_contents( $f ), true ) : array();
		if ( ! is_array( $p ) ) {
			$p = array();
		}
	}
	return $p;
}

/** English data of a translated blog post, or null. */
function rego_en_post( $id ) {
	$p = get_post( $id );
	if ( ! $p || 'post' !== $p->post_type ) {
		return null;
	}
	$all = rego_en_posts();
	return isset( $all[ $p->post_name ] ) ? $all[ $p->post_name ] : null;
}

/** English address of a page or blog post, or '' when it has no English version. */
function rego_en_url_for( $id ) {
	if ( (int) $id === (int) get_option( 'page_on_front' ) ) {
		return home_url( '/en/' );
	}
	$ep = rego_en_post( $id );
	if ( $ep ) {
		return home_url( '/en/' . $ep['slug'] . '/' );
	}
	$s = rego_en_slugs();
	$k = rego_page_key( $id );
	return ( $k && isset( $s[ $k ] ) && '' !== $s[ $k ] ) ? home_url( '/en/' . $s[ $k ] . '/' ) : '';
}

/** Turkish path => English path map, built from the pages that have an English version. */
function rego_en_path_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = get_transient( 'rego_en_paths' );
	if ( is_array( $map ) ) {
		return $map;
	}
	$map = array( '/' => '/en/' );
	foreach ( rego_en_slugs() as $k => $en ) {
		$id = rego_find_by_key( $k );
		if ( ! $id || '' === $en ) {
			continue;
		}
		$tr = wp_make_link_relative( get_permalink( $id ) );
		if ( $tr && '/' !== $tr ) {
			$map[ trailingslashit( $tr ) ] = '/en/' . $en . '/';
		}
	}
	foreach ( rego_en_posts() as $tr_slug => $ep ) {
		$p = get_page_by_path( $tr_slug, OBJECT, 'post' );
		$tr = $p && 'publish' === $p->post_status ? wp_make_link_relative( get_permalink( $p ) ) : '/' . $tr_slug . '/';
		$map[ trailingslashit( $tr ) ] = '/en/' . $ep['slug'] . '/';
	}
	foreach ( get_categories( array( 'hide_empty' => true ) ) as $c ) {
		$tr = wp_make_link_relative( get_category_link( $c ) );
		if ( $tr ) {
			$map[ trailingslashit( $tr ) ] = '/en/category/' . $c->slug . '/';
		}
	}
	set_transient( 'rego_en_paths', $map, DAY_IN_SECONDS );
	return $map;
}

/** Points links to translated pages at their English address. */
function rego_i18n_links( $html ) {
	$map  = rego_en_path_map();
	$home = untrailingslashit( home_url() );
	$hq   = preg_quote( $home, '#' );
	$one  = function ( $m ) use ( $map ) {
		$abs  = ! empty( $m[2] );
		$path = isset( $m[3] ) ? $m[3] : '';
		if ( ! $abs && ( '' === $path || 0 !== strpos( $path, '/' ) ) ) {
			return $m[0]; // "#anchor", "tel:", "mailto:" …
		}
		$p = '' === $path ? '/' : trailingslashit( $path );
		return isset( $map[ $p ] ) ? $m[1] . $m[2] . $map[ $p ] . $m[4] . '"' : $m[0];
	};
	return preg_replace_callback( '#<a\b[^>]*>#i', function ( $a ) use ( $one, $hq ) {
		if ( false !== strpos( $a[0], 'data-no-en' ) ) {
			return $a[0];
		}
		return preg_replace_callback( '#(\shref=")(' . $hq . ')?(/[^"\#?]*)?([^"]*)"#i', $one, $a[0] );
	}, $html );
}

/* ------------------------------------------------------------------ routing */
add_action( 'init', function () {
	add_rewrite_rule( '^en/?$', 'index.php?rego_en=/', 'top' );
	add_rewrite_rule( '^en/(.+?)/?$', 'index.php?rego_en=$matches[1]', 'top' );
	if ( get_option( 'rego_en_rules' ) !== REGO_SITE_VER ) {
		update_option( 'rego_en_rules', REGO_SITE_VER );
		delete_transient( 'rego_en_paths' );
		flush_rewrite_rules( false );
	}
}, 5 );

add_filter( 'query_vars', function ( $v ) {
	$v[] = 'rego_en';
	return $v;
} );

$GLOBALS['rego_is_en'] = false;
function rego_is_en() {
	return ! empty( $GLOBALS['rego_is_en'] );
}

add_filter( 'request', function ( $q ) {
	if ( ! isset( $q['rego_en'] ) ) {
		return $q;
	}
	$path = trim( (string) $q['rego_en'], '/' );
	$id   = 0;
	if ( '' === $path ) {
		$id = (int) get_option( 'page_on_front' );
	} else {
		$key = array_search( $path, rego_en_slugs(), true );
		if ( false !== $key ) {
			$id = rego_find_by_key( $key );
		}
		// a category of the blog: /en/category/<slug>/
		if ( ! $id && preg_match( '#^category/([^/]+)$#', $path, $m ) && term_exists( $m[1], 'category' ) ) {
			$GLOBALS['rego_is_en'] = true;
			return array( 'category_name' => $m[1] );
		}
		// a translated blog post: /en/<english-slug>/
		if ( ! $id ) {
			foreach ( rego_en_posts() as $tr_slug => $ep ) {
				if ( $ep['slug'] === $path ) {
					$p = get_page_by_path( $tr_slug, OBJECT, 'post' );
					if ( $p && 'publish' === $p->post_status ) {
						$GLOBALS['rego_is_en'] = true;
						return array( 'p' => $p->ID );
					}
				}
			}
		}
	}
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return array( 'error' => '404' );
	}
	$GLOBALS['rego_is_en'] = true;
	return array( 'page_id' => $id );
} );

/* the English pages keep their own address */
add_filter( 'redirect_canonical', function ( $r ) {
	return rego_is_en() ? false : $r;
} );

add_filter( 'get_canonical_url', function ( $url, $post ) {
	if ( rego_is_en() ) {
		$en = rego_en_url_for( $post->ID );
		return $en ? $en : $url;
	}
	return $url;
}, 10, 2 );

add_filter( 'language_attributes', function ( $o ) {
	return rego_is_en() ? preg_replace( '/lang="[^"]*"/', 'lang="en-US"', $o ) : $o;
} );

/* hreflang: tells Google which address is the Turkish and which the English page */
add_action( 'wp_head', function () {
	if ( ! is_singular( array( 'page', 'post' ) ) && ! is_front_page() ) {
		return;
	}
	$id = get_queried_object_id();
	$en = rego_en_url_for( $id );
	if ( ! $en ) {
		return;
	}
	$tr = get_permalink( $id );
	echo '<link rel="alternate" hreflang="tr" href="' . esc_url( $tr ) . "\">\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( $en ) . "\">\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $tr ) . "\">\n";
}, 3 );

/* English titles and descriptions */
function rego_en_seo( $id ) {
	$ep = rego_en_post( $id );
	if ( $ep ) {
		return array( 't' => $ep['seo_t'], 'd' => $ep['excerpt'] );
	}
	$s = rego_en_data()['seo'];
	$k = (int) $id === (int) get_option( 'page_on_front' ) ? 'home' : rego_page_key( $id );
	return isset( $s[ $k ] ) ? $s[ $k ] : array();
}

/* ------------------------------------------------------------------ output */
add_action( 'template_redirect', function () {
	if ( ! rego_is_en() ) {
		return;
	}
	ob_start( function ( $html ) {
		if ( '' === $html || false === stripos( $html, '<html' ) ) {
			return $html;
		}
		$html = rego_i18n_translate_html( $html );
		$html = str_replace( array( 'content="tr_TR"', '&hl=tr' ), array( 'content="en_US"', '&hl=en' ), $html );
		return $html;
	} );
}, 1 );

/* ------------------------------------------------------------------ language switch (top right of the menu bar) */
function rego_lang_switch_html() {
	$tr = '';
	$en = '';
	if ( is_front_page() ) {
		$tr = home_url( '/' );
		$en = home_url( '/en/' );
	} elseif ( is_singular( array( 'page', 'post' ) ) ) {
		$id = get_queried_object_id();
		$tr = get_permalink( $id );
		$en = rego_en_url_for( $id );
	} elseif ( is_category() ) {
		$c  = get_queried_object();
		$tr = get_category_link( $c );
		$en = home_url( '/en/category/' . $c->slug . '/' );
	}
	if ( ! $tr ) {
		$tr = home_url( '/' );
	}
	if ( ! $en ) {
		$en = home_url( '/en/' ); // pages without an English version lead to the English home page
	}
	$is = rego_is_en();
	return '<nav class="rg-lang" aria-label="' . ( $is ? 'Language' : 'Dil' ) . '">'
		. '<a href="' . esc_url( $tr ) . '" hreflang="tr" lang="tr"' . ( $is ? '' : ' aria-current="true"' ) . ' data-no-en>TR</a>'
		. '<a href="' . esc_url( $en ) . '" hreflang="en" lang="en"' . ( $is ? ' aria-current="true"' : '' ) . ' data-no-en>EN</a></nav>';
}

/* put the switch into the header, just before the mobile menu button (right end of the bar) */
add_filter( 'rego_template_html', function ( $html, $id ) {
	if ( (int) $id !== (int) rego_header_id() || false !== strpos( $html, 'rg-lang' ) ) {
		return $html;
	}
	$sw  = rego_lang_switch_html();
	$pos = strpos( $html, '<button aria-controls="nv-mob"' );
	if ( false === $pos ) {
		$pos = strpos( $html, 'class="burger"' );
		$pos = false === $pos ? false : strrpos( substr( $html, 0, $pos ), '<' );
	}
	return false === $pos ? $sw . $html : substr( $html, 0, $pos ) . $sw . substr( $html, $pos );
}, 10, 2 );

/* ------------------------------------------------------------------ blog posts in English */
add_filter( 'the_title', function ( $t, $id = 0 ) {
	if ( rego_is_en() && $id ) {
		$ep = rego_en_post( $id );
		if ( $ep && ! empty( $ep['title'] ) ) {
			return $ep['title'];
		}
	}
	return $t;
}, 20, 2 );

add_filter( 'get_the_excerpt', function ( $ex, $post = null ) {
	if ( rego_is_en() && $post ) {
		$ep = rego_en_post( $post->ID );
		if ( $ep && ! empty( $ep['excerpt'] ) ) {
			return $ep['excerpt'];
		}
	}
	return $ex;
}, 20, 2 );

/* a new or renamed page/post changes the address map */
add_action( 'save_post', function () {
	delete_transient( 'rego_en_paths' );
} );
