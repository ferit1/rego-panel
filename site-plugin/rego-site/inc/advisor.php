<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Device advisor: [rego_cihaz_secici] */
function rego_advisor_images() {
	$map = rego_media_map();
	$ids = array(
		'alphascan'  => 'e4be3ec0d11071001441dbfe0b0e438f',
		'alphavista' => '721d532b3256d1dbb0e88ff62126f866',
		'vtrack'     => '0575c7d2505430aeeffbc942a842f5a3',
		'betascan'   => 'a1036b67a9e1d474fdc9778a2e557bf6',
		'apex'       => '991ef8c581a3fdc2163ef8e13a1d7435',
		'autoscan'   => '31026fbac37ebf6c8961ebf1f3ac7756',
		'vprobe'     => '9b3f2a1c7d5e4f60a8b9c0d1e2f3a4b5',
	);
	$out = array();
	foreach ( $ids as $k => $bid ) {
		if ( isset( $map[ $bid ] ) ) {
			$src       = wp_get_attachment_image_src( $map[ $bid ]['id'], 'medium' );
			$out[ $k ] = $src ? $src[0] : $map[ $bid ]['url'];
		}
	}
	return $out;
}

add_shortcode( 'rego_cihaz_secici', function () {
	wp_enqueue_style( 'rego-advisor', REGO_SITE_URL . 'assets/advisor.css', array( 'rego-site' ), REGO_SITE_VER );
	wp_enqueue_script( 'rego-advisor', REGO_SITE_URL . 'assets/advisor.js', array(), REGO_SITE_VER, true );
	wp_add_inline_script( 'rego-advisor', 'window.RGX_IMG=' . wp_json_encode( rego_advisor_images() ) . ';', 'before' );
	ob_start();
	include REGO_SITE_DIR . 'templates/advisor.php';
	return ob_get_clean();
} );

function rego_el_id() {
	return substr( md5( uniqid( '', true ) ), 0, 7 );
}

/* Page additions that are applied to fresh installs and, once, to existing sites. */
/** Remove every element (at any depth) for which $drop returns true. */
function rego_strip_elements( $els, $drop ) {
	$out = array();
	foreach ( (array) $els as $el ) {
		if ( $drop( $el ) ) {
			continue;
		}
		if ( ! empty( $el['elements'] ) ) {
			$el['elements'] = rego_strip_elements( $el['elements'], $drop );
		}
		$out[] = $el;
	}
	return $out;
}

function rego_apply_patches( $key, $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	if ( 'home' === $key && function_exists( 'rego_swap_ref_logo' ) ) {
		$data = rego_swap_ref_logo( $data );
	}
	$data = rego_strip_elements( $data, function ( $el ) use ( $key ) {
		$c = ' ' . ( $el['settings']['css_classes'] ?? '' ) . ' ';
		$t = (string) ( $el['settings']['editor'] ?? '' );
		if ( 'tpl-footer' === $key && false !== strpos( $c, ' foot-top ' ) ) {
			return true; // "Gerçeği dijitale…" band with the buttons (removed 1.7.0)
		}
		if ( in_array( $key, array( 'home', 'cihazlar' ), true ) && false !== strpos( $t, 'Cihaz Satışı · Demo · Eğitim' ) ) {
			return true; // small label above "Tarayıcıları yerinde görün" (removed 1.7.0)
		}
		if ( false !== strpos( $t, 'yayımladığı verilerdir' ) && false !== strpos( $t, 'tnote' ) ) {
			return true; // manufacturer-source footnote under spec tables (removed 1.8.1)
		}
		return false;
	} );
	$json = wp_json_encode( $data );
	if ( 'cihazlar' === $key && false === strpos( $json, 'rego_cihaz_secici' ) ) {
		$sec = array(
			'id' => rego_el_id(), 'elType' => 'container', 'isInner' => false,
			'settings' => array( 'content_width' => 'full', 'html_tag' => 'section', 'css_classes' => 'rg section tight-top', '_element_id' => 'secici' ),
			'elements' => array( array(
				'id' => rego_el_id(), 'elType' => 'container', 'isInner' => true,
				'settings' => array( 'content_width' => 'full', 'html_tag' => 'div', 'css_classes' => 'rg container' ),
				'elements' => array( array( 'id' => rego_el_id(), 'elType' => 'widget', 'widgetType' => 'shortcode', 'settings' => array( 'shortcode' => '[rego_cihaz_secici]' ), 'elements' => array() ) ),
			) ),
		);
		array_splice( $data, 1, 0, array( $sec ) );
	}
	if ( 'home' === $key && false === strpos( $json, 'cihazlar\/#secici' ) && false === strpos( $json, 'cihazlar/#secici' ) ) {
		$add = function ( &$els ) use ( &$add ) {
			foreach ( $els as &$el ) {
				$c = ' ' . ( $el['settings']['css_classes'] ?? '' ) . ' ';
				if ( false !== strpos( $c, ' dev-cta ' ) ) {
					foreach ( $el['elements'] as &$ch ) {
						if ( false !== strpos( ' ' . ( $ch['settings']['css_classes'] ?? '' ) . ' ', ' stack ' ) ) {
							$ch['elements'][] = array( 'id' => rego_el_id(), 'elType' => 'widget', 'widgetType' => 'button', 'settings' => array( 'text' => 'Hangisi size uygun? Seçim asistanı', 'link' => array( 'url' => untrailingslashit( home_url() ) . '/cihazlar/#secici', 'is_external' => '', 'nofollow' => '' ), '_css_classes' => 'arrow-link', 'size' => 'sm' ), 'elements' => array() );
							return true;
						}
					}
				}
				if ( ! empty( $el['elements'] ) && $add( $el['elements'] ) ) {
					return true;
				}
			}
			return false;
		};
		$add( $data );
	}
	// home "Taranan her parça…" block: second paragraph + 3-step process next to the tall photo (1.8.0)
	if ( 'home' === $key && false === strpos( wp_json_encode( $data ), 'about-steps' ) ) {
		$more = function ( &$els ) use ( &$more ) {
			foreach ( $els as &$el ) {
				foreach ( (array) ( $el['elements'] ?? array() ) as $i => $ch ) {
					if ( false !== strpos( (string) ( $ch['settings']['editor'] ?? '' ), 'ara teslimlerde bilgi kaybolmaz' ) ) {
						$el['settings']['css_classes'] = trim( ( $el['settings']['css_classes'] ?? '' ) . ' about-col' );
						$p2 = '<p class="body">2021’den bu yana Sakarya merkezli mobil ekibimizle Türkiye’nin her yerinde, parçanın bulunduğu yerde çalışıyoruz. Taşınması zor kalıp, makine ve araç parçaları için parçayı yerinden sökmenize gerek kalmaz.</p>';
						$st = '<ol class="about-steps">'
							. '<li><b>01</b><div><strong>Tarama</strong><span>Parça metroloji sınıfı tarayıcıyla yerinde dijitalleştirilir.</span></div></li>'
							. '<li><b>02</b><div><strong>Modelleme</strong><span>Tarama datasından üretime hazır parametrik CAD modeli kurulur.</span></div></li>'
							. '<li><b>03</b><div><strong>Doğrulama</strong><span>Model tarama verisiyle karşılaştırılır, sapmalar raporlanır.</span></div></li>'
							. '</ol>';
						array_splice( $el['elements'], $i + 1, 0, array(
							array( 'id' => rego_el_id(), 'elType' => 'widget', 'widgetType' => 'text-editor', 'settings' => array( 'editor' => $p2 ), 'elements' => array() ),
							array( 'id' => rego_el_id(), 'elType' => 'widget', 'widgetType' => 'text-editor', 'settings' => array( 'editor' => $st ), 'elements' => array() ),
						) );
						return true;
					}
				}
				if ( ! empty( $el['elements'] ) && $more( $el['elements'] ) ) {
					return true;
				}
			}
			return false;
		};
		$more( $data );
	}
	// contact page: 0850 line also takes WhatsApp – card becomes a box with two links (1.8.0)
	if ( 'iletisim' === $key && false === strpos( wp_json_encode( $data ), 'wa.me\/908502424263' ) && false === strpos( wp_json_encode( $data ), 'wa.me/908502424263' ) ) {
		$wa = function ( &$els ) use ( &$wa ) {
			foreach ( $els as &$el ) {
				if ( 'tel:+908502424263' === ( $el['settings']['link']['url'] ?? '' ) && false !== strpos( ' ' . ( $el['settings']['css_classes'] ?? '' ) . ' ', ' ct-card ' ) ) {
					$el['settings']['html_tag'] = 'div';
					unset( $el['settings']['link'] );
					foreach ( $el['elements'] as &$ch ) {
						if ( 'text-editor' === ( $ch['widgetType'] ?? '' ) ) {
							$ch['settings']['editor'] = '<small>Telefon · WhatsApp</small><b><a href="tel:+908502424263">0850 242 42 63</a></b><a class="ct-wa" href="https://wa.me/908502424263" target="_blank" rel="noopener">WhatsApp’tan yazın →</a>';
						}
					}
					return true;
				}
				if ( ! empty( $el['elements'] ) && $wa( $el['elements'] ) ) {
					return true;
				}
			}
			return false;
		};
		$wa( $data );
	}
	// comparison table under the device cards (home + devices page), before the "Tarayıcıları yerinde görün" band
	if ( in_array( $key, array( 'home', 'cihazlar' ), true ) && false === strpos( wp_json_encode( $data ), 'rego_cihaz_karsilastirma' ) ) {
		$put = function ( &$els ) use ( &$put ) {
			foreach ( $els as &$el ) {
				foreach ( (array) ( $el['elements'] ?? array() ) as $i => $ch ) {
					if ( false !== strpos( ' ' . ( $ch['settings']['css_classes'] ?? '' ) . ' ', ' dev-cta ' ) ) {
						array_splice( $el['elements'], $i, 0, array( array( 'id' => rego_el_id(), 'elType' => 'widget', 'widgetType' => 'shortcode', 'settings' => array( 'shortcode' => '[rego_cihaz_karsilastirma]' ), 'elements' => array() ) ) );
						return true;
					}
				}
				if ( ! empty( $el['elements'] ) && $put( $el['elements'] ) ) {
					return true;
				}
			}
			return false;
		};
		$put( $data );
	}
	if ( function_exists( 'rego_vprobe_patch' ) ) {
		$data = rego_vprobe_patch( $key, $data );
	}
	return $data;
}

/* Device facts (manufacturer's published specs, INSVISION 3D) – same values as the selection assistant */
function rego_device_facts() {
	return array(
		'alphascan'  => array( 'AlphaScan', 'El tipi metroloji tarayıcı', '0,020 mm', '650 × 550 mm', '8,1 M ölçüm/sn', '—', 'Hayır', 'Evet · delik kenarı tanıma', 'En ince detay ve delik kenarlarının otomatik tanınması gerektiğinde.' ),
		'betascan'   => array( 'BetaScan Elite S1', 'Hafif, yüksek hızlı mavi lazer tarayıcı', '0,020 mm', '650 × 550 mm', '8,3 M ölçüm/sn', '1,15 kg', 'Hayır', 'Evet · 17 paralel ince çizgi', 'Metroloji hassasiyetini hafif bir gövdede (1,15 kg) istediğinizde.' ),
		'apex'       => array( 'Apex 3D', 'Markersız, hafif el tarayıcı', '0,03 mm', '1000 × 800 mm (maks.)', '6,5 M ölçüm/sn', '≈ 450 g', 'Evet', 'Evet', 'Marker hazırlığı olmadan, en hafif cihazla hızlı başlamak istediğinizde.' ),
		'alphavista' => array( 'AlphaVista', 'Büyük parçalar için el tipi tarayıcı', '0,073 mm', '2200 × 2200 mm', '7,1 M ölçüm/sn', '1,38 kg', 'Hayır', '—', 'Çok büyük yüzeyleri hızla taramak ve modellemek önemliyse.' ),
		'vtrack'     => array( 'V-Track', 'Optik izleyicili tarama sistemi', '0,020 mm (tarayıcı) · 0,025 mm (izleyici)', '2600 × 2200 mm (izleyici)', '7,1 M ölçüm/sn', 'Karbon fiber gövde', 'Evet (izleyiciyle)', 'Evet', 'Büyük parçada da metroloji hassasiyeti ve markersız çalışma gerekiyorsa.' ),
		'vprobe'     => array( 'V-Probe', 'Kablosuz optik ölçüm probu (izleyiciyle)', '0,025 mm (tekil nokta)', '10–37 m³ ölçüm hacmi (izleyiciyle)', 'Temaslı nokta ölçümü', '710 g (prob)', 'Evet', 'Evet · 555 mm prob boyu', 'Derin delik, gizli nokta ve delik konumlarını temasla ölçmek gerektiğinde.' ),
		'autoscan'   => array( 'AlphaAutoScan-400', 'Robotlu otomatik tarama sistemi', 'Takılan tarayıcıya bağlı', '919 mm robot yarıçapı · 50 kg tabla', 'Tek tıkla otomatik', '250 kg (sabit hücre)', '—', '—', 'Aynı parçanın her gün, operatörden bağımsız kontrolü gerekiyorsa.' ),
	);
}

add_shortcode( 'rego_cihaz_karsilastirma', function () {
	wp_enqueue_style( 'rego-advisor', REGO_SITE_URL . 'assets/advisor.css', array( 'rego-site' ), REGO_SITE_VER );
	$f    = rego_device_facts();
	$img  = rego_advisor_images();
	$home = untrailingslashit( home_url() );
	$rows = array( 'Tür', 'Hassasiyet', 'Tarama alanı', 'Ölçüm hızı', 'Ağırlık', 'Markersız', 'Derin delik', 'En uygun olduğu durum' );
	$h    = '<div class="rgx rgx-solo" id="karsilastir"><div class="rgx-solo-head"><div><p class="rgx-eyebrow">Teknik karşılaştırma</p><h3 class="rgx-solo-h">INSVISION 3D tarayıcıların temel özellikleri</h3></div><a class="rgx-solo-link" href="' . esc_url( $home . '/cihazlar/#secici' ) . '">Size uygun cihazı bulun</a></div>';
	$h   .= '<div class="rgx-tw"><table><thead><tr><th></th>';
	foreach ( $f as $k => $d ) {
		$h .= '<th data-k="' . esc_attr( $k ) . '"><a href="' . esc_url( $home . '/cihazlar/' . $k . '/' ) . '">' . ( ! empty( $img[ $k ] ) ? '<span class="rgx-th-pic"><img src="' . esc_url( $img[ $k ] ) . '" alt="" loading="lazy" decoding="async"></span>' : '' ) . esc_html( $d[0] ) . '</a></th>';
	}
	$h .= '</tr></thead><tbody>';
	foreach ( $rows as $i => $label ) {
		$h .= '<tr><th>' . esc_html( $label ) . '</th>';
		foreach ( $f as $k => $d ) {
			$h .= '<td data-k="' . esc_attr( $k ) . '">' . esc_html( $d[ $i + 1 ] ) . '</td>';
		}
		$h .= '</tr>';
	}
	$h .= '</tbody></table></div></div>';
	return $h;
} );
