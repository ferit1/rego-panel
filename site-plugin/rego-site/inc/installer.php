<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Rego Kurulum', 'Rego Site', 'manage_options', 'rego-setup', 'rego_setup_page', 'dashicons-admin-site-alt3', 59 );
	add_submenu_page( 'rego-setup', 'Rego Kurulum', 'Kurulum', 'manage_options', 'rego-setup', 'rego_setup_page' );
	add_submenu_page( 'rego-setup', 'Rego Ayarlar', 'Ayarlar', 'manage_options', 'rego-settings', 'rego_settings_page' );
} );

function rego_elementor_ready() {
	return did_action( 'elementor/loaded' ) && defined( 'ELEMENTOR_VERSION' );
}

function rego_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$installed = get_option( 'rego_installed' );
	$nonce     = wp_create_nonce( 'rego_setup' );
	$ready     = rego_elementor_ready();
	?>
	<div class="wrap" style="max-width:820px">
		<h1>Rego Technology – Site kurulumu</h1>
		<?php if ( ! $ready ) : ?>
			<div class="notice notice-error"><p><b>Elementor eklentisi etkin değil.</b> Önce Eklentiler → Yeni Ekle bölümünden <b>Elementor</b>'u kurup etkinleştirin, sonra bu sayfaya dönün.</p></div>
		<?php endif; ?>
		<?php if ( $installed ) : ?>
			<div class="notice notice-success"><p>Kurulum tamamlandı (<?php echo esc_html( $installed ); ?>). Sayfalarınızı <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Sayfalar</a> bölümünden Elementor ile düzenleyebilirsiniz.</p></div>
		<?php endif; ?>
		<?php if ( ! glob( REGO_SITE_DIR . 'media/*' ) ) : ?>
			<div class="notice notice-info" style="padding:12px 14px"><p style="margin:0"><b>1. adım – görselleri yükleyin:</b> <code>rego-medya.zip</code> dosyasını bilgisayarınızda açın, içindeki <b>tüm dosyaları</b> seçip <a href="<?php echo esc_url( admin_url( 'media-new.php' ) ); ?>" target="_blank">Medya → Yeni Ekle</a> sayfasına sürükleyin. Yükleme bitince bu sayfaya dönüp <b>Kurulumu başlat</b>'a basın.</p></div>
		<?php endif; ?>
		<p>Bu işlem sitenin tüm içeriğini WordPress'e aktarır:</p>
		<ul style="list-style:disc;padding-left:20px">
			<li>Görseller ve videolar <b>Ortam Kütüphanesi</b>'ne yüklenir.</li>
			<li>Ana sayfa, hizmet sayfaları, cihaz sayfaları, Hakkımızda ve İletişim sayfaları <b>Elementor sayfası</b> olarak oluşturulur.</li>
			<li>Header ve footer, <b>Elementor → Şablonlar</b> altında “Rego Header” ve “Rego Footer” olarak oluşturulur.</li>
			<li>Blog yazıları kategorileri ve kapak görselleriyle <b>Yazılar</b>'a eklenir.</li>
			<li>Ana sayfa ve blog sayfası ayarlanır, kalıcı bağlantılar <code>/yazi-adi/</code> biçimine alınır.</li>
		</ul>
		<p><label><input type="checkbox" id="rego-overwrite"> Daha önce oluşturulan sayfaları ve yazıları <b>üzerine yaz</b> (Elementor'da yaptığınız değişiklikler kaybolur)</label></p>
		<p><button class="button button-primary button-hero" id="rego-run" <?php disabled( ! $ready ); ?>><?php echo $installed ? 'Kurulumu tekrar çalıştır' : 'Kurulumu başlat'; ?></button></p>
		<div id="rego-prog" style="display:none;margin-top:16px">
			<div style="height:10px;background:#e2e4e7;border-radius:6px;overflow:hidden"><div id="rego-bar" style="height:100%;width:0;background:#3FBF95;transition:width .3s"></div></div>
			<p id="rego-msg" style="margin-top:10px">Hazırlanıyor…</p>
			<pre id="rego-log" style="max-height:220px;overflow:auto;background:#f6f7f7;padding:10px;font-size:12px"></pre>
		</div>
	</div>
	<script>
	(function(){
		var btn=document.getElementById('rego-run');if(!btn)return;
		var steps=['media','templates','pages','posts','finish'],labels={media:'Görseller yükleniyor',templates:'Header ve footer oluşturuluyor',pages:'Sayfalar oluşturuluyor',posts:'Blog yazıları ekleniyor',finish:'Son ayarlar yapılıyor'};
		function log(t){var l=document.getElementById('rego-log');l.textContent+=t+"\n";l.scrollTop=l.scrollHeight}
		function call(step,offset,cb){
			var fd=new FormData();fd.append('action','rego_setup');fd.append('_wpnonce','<?php echo esc_js( $nonce ); ?>');fd.append('step',step);fd.append('offset',offset);fd.append('overwrite',document.getElementById('rego-overwrite').checked?1:0);
			fetch(ajaxurl,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.text()}).then(function(t){var j;try{j=JSON.parse(t)}catch(e){throw new Error(t.slice(0,400))}if(!j.success)throw new Error(j.data||'Hata');cb(j.data)}).catch(function(e){document.getElementById('rego-msg').innerHTML='<b style="color:#b32d2e">Hata:</b> '+e.message+' — sayfayı yenileyip tekrar deneyebilirsiniz; kaldığı yerden devam eder.';btn.disabled=false});
		}
		function run(si,offset){
			if(si>=steps.length){document.getElementById('rego-bar').style.width='100%';document.getElementById('rego-msg').innerHTML='<b>Kurulum tamamlandı.</b> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">Siteyi görüntüle</a>';btn.disabled=false;btn.textContent='Kurulumu tekrar çalıştır';return}
			var st=steps[si];document.getElementById('rego-msg').textContent=labels[st]+'…';
			call(st,offset,function(d){if(d.log)d.log.forEach(log);var p=(si+(d.total?Math.min(1,d.next/d.total):1))/steps.length;document.getElementById('rego-bar').style.width=(p*100)+'%';
				if(d.total&&d.next<d.total){document.getElementById('rego-msg').textContent=labels[st]+' ('+d.next+' / '+d.total+')…';run(si,d.next)}else run(si+1,0)});
		}
		btn.addEventListener('click',function(){btn.disabled=true;document.getElementById('rego-prog').style.display='block';run(0,0)});
	})();
	</script>
	<?php
}

add_action( 'wp_ajax_rego_setup', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'rego_setup', '_wpnonce', false ) ) {
		wp_send_json_error( 'Yetki yok' );
	}
	if ( ! rego_elementor_ready() ) {
		wp_send_json_error( 'Elementor etkin değil.' );
	}
	@set_time_limit( 300 );
	$step      = sanitize_key( $_POST['step'] ?? '' );
	$offset    = (int) ( $_POST['offset'] ?? 0 );
	$overwrite = ! empty( $_POST['overwrite'] );
	try {
		switch ( $step ) {
			case 'media':
				wp_send_json_success( rego_install_media( $offset ) );
			case 'templates':
				wp_send_json_success( rego_install_templates( $overwrite ) );
			case 'pages':
				wp_send_json_success( rego_install_pages( $offset, $overwrite ) );
			case 'posts':
				wp_send_json_success( rego_install_posts( $offset, $overwrite ) );
			case 'finish':
				wp_send_json_success( rego_install_finish() );
		}
	} catch ( Throwable $e ) {
		wp_send_json_error( $e->getMessage() );
	}
	wp_send_json_error( 'Bilinmeyen adım' );
} );

/* ------------------------------------------------------------------ media */
function rego_install_media( $offset ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$list  = rego_data( 'media.json' );
	$map   = rego_media_map();
	$total = count( $list );
	$log   = array();
	$batch = 6;
	$end   = min( $total, $offset + $batch );
	for ( $i = $offset; $i < $end; $i++ ) {
		$m   = $list[ $i ];
		$bid = $m['bid'];
		if ( isset( $map[ $bid ] ) && get_post( $map[ $bid ]['id'] ) ) {
			continue;
		}
		// already in the library from an earlier run?
		$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_rego_bid', 'meta_value' => $bid, 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $found ) {
			$map[ $bid ] = array( 'id' => $found[0], 'url' => wp_get_attachment_url( $found[0] ) );
			continue;
		}
		$src = REGO_SITE_DIR . 'media/' . $m['file'];
		if ( ! file_exists( $src ) && file_exists( REGO_SITE_DIR . 'assets/refs/' . $m['file'] ) ) {
			$src = REGO_SITE_DIR . 'assets/refs/' . $m['file']; // reference logos added after the first release ship with the plugin
		}
		if ( ! file_exists( $src ) ) {
			// files uploaded by hand through Medya → Yeni Ekle
			$aid = rego_find_uploaded( $m['file'] );
			if ( $aid ) {
				update_post_meta( $aid, '_rego_bid', $bid );
				if ( ! empty( $m['alt'] ) && ! get_post_meta( $aid, '_wp_attachment_image_alt', true ) ) {
					update_post_meta( $aid, '_wp_attachment_image_alt', $m['alt'] );
				}
				$map[ $bid ] = array( 'id' => $aid, 'url' => wp_get_attachment_url( $aid ) );
			} else {
				$log[] = 'Bulunamadı: ' . $m['file'];
			}
			continue;
		}
		$up = wp_upload_bits( $m['file'], null, file_get_contents( $src ) );
		if ( ! empty( $up['error'] ) ) {
			throw new Exception( $m['file'] . ': ' . $up['error'] );
		}
		$aid = wp_insert_attachment( array(
			'post_mime_type' => $m['mime'],
			'post_title'     => $m['title'],
			'post_status'    => 'inherit',
		), $up['file'] );
		if ( is_wp_error( $aid ) ) {
			throw new Exception( $aid->get_error_message() );
		}
		if ( 0 === strpos( $m['mime'], 'image/' ) ) {
			wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $up['file'] ) );
		}
		if ( ! empty( $m['alt'] ) ) {
			update_post_meta( $aid, '_wp_attachment_image_alt', $m['alt'] );
		}
		update_post_meta( $aid, '_rego_bid', $bid );
		$map[ $bid ] = array( 'id' => $aid, 'url' => wp_get_attachment_url( $aid ) );
	}
	update_option( 'rego_media_map', $map, false );
	if ( $end >= $total ) {
		$miss = $total - count( array_intersect_key( $map, array_flip( wp_list_pluck( $list, 'bid' ) ) ) );
		$log[] = ( $total - $miss ) . ' / ' . $total . ' medya dosyası hazır.';
		if ( $miss ) {
			throw new Exception( $miss . ' görsel/video bulunamadı, kurulum durduruldu (sayfalar boş görselle oluşmasın diye). rego-medya.zip içindeki tüm dosyaları Medya → Yeni Ekle ile yükleyin, yükleme bitince Kurulumu başlat\'a tekrar basın.' );
		}
	}
	return array( 'next' => $end, 'total' => $total, 'log' => $log );
}

/* ------------------------------------------------------------------ elementor helpers */
function rego_save_elementor( $post_id, $json_raw, $type = 'wp-page' ) {
	$json = rego_fill_json( $json_raw );
	$data = json_decode( $json, true );
	$pkey = get_post_meta( $post_id, '_rego_key', true );
	if ( $pkey && function_exists( 'rego_apply_patches' ) ) {
		$data = rego_apply_patches( $pkey, $data );
	}
	if ( ! is_array( $data ) ) {
		throw new Exception( 'Elementor verisi okunamadı (#' . $post_id . ')' );
	}
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', $type );
	update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $post_id, '_elementor_css' );
	delete_post_meta( $post_id, '_elementor_element_cache' );
	delete_post_meta( $post_id, '_elementor_page_assets' );
}

function rego_find_by_key( $key, $type = 'page' ) {
	$ids = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'meta_key' => '_rego_key', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
	return $ids ? (int) $ids[0] : 0;
}

/* ------------------------------------------------------------------ header / footer */
function rego_install_templates( $overwrite ) {
	$log = array();
	foreach ( array( 'header' => 'Rego Header', 'footer' => 'Rego Footer' ) as $k => $title ) {
		$id = rego_find_by_key( 'tpl-' . $k, 'elementor_library' );
		if ( $id && ! $overwrite ) {
			update_option( 'rego_' . $k . '_tpl', $id );
			$log[] = $title . ' zaten var, korundu.';
			continue;
		}
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_title' => $title, 'post_status' => 'publish' ) );
			update_post_meta( $id, '_rego_key', 'tpl-' . $k );
		}
		rego_save_elementor( $id, rego_data_raw( $k . '.json' ), 'section' );
		wp_set_object_terms( $id, 'section', 'elementor_library_type' );
		update_option( 'rego_' . $k . '_tpl', $id );
		$log[] = $title . ' oluşturuldu.';
	}
	return array( 'log' => $log );
}

/* ------------------------------------------------------------------ pages */
function rego_install_pages( $offset, $overwrite ) {
	if ( 0 === (int) $offset && function_exists( 'rego_vprobe_media' ) ) {
		rego_vprobe_media();
	}
	$pages = rego_data( 'pages.json' );
	$total = count( $pages );
	$log   = array();
	$end   = min( $total, $offset + 3 );
	for ( $i = $offset; $i < $end; $i++ ) {
		$p      = $pages[ $i ];
		$parent = 0;
		if ( ! empty( $p['parent'] ) ) {
			$parent = rego_find_by_key( $p['parent'] );
		}
		$id = rego_find_by_key( $p['key'] );
		if ( ! $id ) {
			$ex = get_page_by_path( ( $p['parent_slug'] ?? '' ) ? $p['parent_slug'] . '/' . $p['slug'] : $p['slug'] );
			if ( $ex ) {
				$id = $ex->ID;
			}
		}
		$is_new = ! $id;
		if ( $id && ! $overwrite && get_post_meta( $id, '_rego_key', true ) ) {
			$log[] = $p['title'] . ' zaten var, korundu.';
			continue;
		}
		$args = array(
			'post_type'   => 'page',
			'post_title'  => $p['title'],
			'post_name'   => $p['slug'],
			'post_status' => 'publish',
			'post_parent' => $parent,
			'menu_order'  => $p['order'] ?? 0,
		);
		if ( $id ) {
			$args['ID'] = $id;
			wp_update_post( $args );
		} else {
			$id = wp_insert_post( $args );
		}
		update_post_meta( $id, '_rego_key', $p['key'] );
		if ( ! empty( $p['elementor'] ) ) {
			update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
			rego_save_elementor( $id, $p['elementor'] );
		}
		if ( ! empty( $p['seo'] ) ) {
			update_post_meta( $id, '_rego_seo_title', $p['seo']['t'] );
			update_post_meta( $id, '_rego_seo_desc', $p['seo']['d'] );
		}
		if ( ! empty( $p['ld'] ) ) {
			update_post_meta( $id, '_rego_ld', wp_slash( rego_fill( $p['ld'] ) ) );
		}
		$log[] = $p['title'] . ( $is_new ? ' oluşturuldu.' : ' güncellendi.' );
	}
	return array( 'next' => $end, 'total' => $total, 'log' => $log );
}

/* ------------------------------------------------------------------ posts */
function rego_install_posts( $offset, $overwrite ) {
	$posts = rego_data( 'posts.json' );
	$total = count( $posts );
	$log   = array();
	$end   = min( $total, $offset + 5 );
	$names = rego_cat_names();
	$cats  = array();
	foreach ( rego_data( 'categories.json' ) as $key => $c ) {
		$t = term_exists( $c['slug'], 'category' );
		if ( ! $t ) {
			$t = wp_insert_term( $c['name'], 'category', array( 'slug' => $c['slug'], 'description' => $c['desc'] ) );
		}
		$cats[ $key ] = is_array( $t ) ? (int) $t['term_id'] : (int) $t;
	}
	for ( $i = $offset; $i < $end; $i++ ) {
		$p  = $posts[ $i ];
		$id = rego_find_by_key( 'post-' . $p['slug'], 'post' );
		if ( ! $id ) {
			$ex = get_page_by_path( $p['slug'], OBJECT, 'post' );
			if ( $ex ) {
				$id = $ex->ID;
			}
		}
		if ( $id && ! $overwrite && get_post_meta( $id, '_rego_key', true ) ) {
			$log[] = 'Yazı korundu: ' . $p['title'];
			continue;
		}
		$args = array(
			'post_type'     => 'post',
			'post_title'    => $p['title'],
			'post_name'     => $p['slug'],
			'post_status'   => 'publish',
			'post_date'     => $p['date'] . ' 10:00:00',
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => rego_fill( $p['content'] ),
			'post_category' => array_values( array_filter( array_map( function ( $c ) use ( $cats ) {
				return $cats[ $c ] ?? 0;
			}, $p['cats'] ) ) ),
		);
		kses_remove_filters();
		if ( $id ) {
			$args['ID'] = $id;
			wp_update_post( $args );
		} else {
			$id = wp_insert_post( $args );
		}
		kses_init_filters();
		update_post_meta( $id, '_rego_key', 'post-' . $p['slug'] );
		update_post_meta( $id, '_rego_rt', $p['rt'] );
		update_post_meta( $id, '_rego_seo_title', $p['seo_t'] );
		update_post_meta( $id, '_rego_seo_desc', $p['excerpt'] );
		update_post_meta( $id, '_rego_kw', $p['kw'] );
		if ( ! empty( $p['cover_bg'] ) ) {
			update_post_meta( $id, '_rego_cover_bg', $p['cover_bg'] );
		}
		$map = rego_media_map();
		if ( ! empty( $p['thumb'] ) && isset( $map[ $p['thumb'] ] ) ) {
			set_post_thumbnail( $id, $map[ $p['thumb'] ]['id'] );
		}
		$log[] = 'Yazı eklendi: ' . $p['title'];
	}
	return array( 'next' => $end, 'total' => $total, 'log' => $log );
}

/* ------------------------------------------------------------------ finish */
function rego_install_finish() {
	rego_create_kvkk_page();
	rego_create_sunum_page();
	// remove WordPress sample content (only if untouched)
	foreach ( array( 'hello-world', 'merhaba-dunya', 'merhaba-dunyа' ) as $slug ) {
		$hp = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $hp && $hp->post_date === $hp->post_modified ) {
			wp_trash_post( $hp->ID );
		}
	}
	foreach ( array( 'sample-page', 'ornek-sayfa' ) as $slug ) {
		$sp = get_page_by_path( $slug );
		if ( $sp && $sp->post_date === $sp->post_modified ) {
			wp_trash_post( $sp->ID );
		}
	}
	$front = rego_find_by_key( 'home' );
	$blog  = rego_find_by_key( 'blog' );
	if ( $front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );
	}
	update_option( 'page_for_posts', 0 ); // the Blog page is an Elementor page with the [rego_blog_liste] shortcode
	update_option( 'blogname', 'Rego Technology' );
	update_option( 'blogdescription', '3D Tarama, Tersine Mühendislik ve Kalite Kontrol' );
	if ( ! get_option( 'permalink_structure' ) || '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	// Elementor: containers on, default kit colours/fonts off, pages + posts editable
	update_option( 'elementor_experiment-container', 'active' );
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	$cpt = (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	update_option( 'elementor_cpt_support', array_values( array_unique( array_merge( $cpt, array( 'page', 'post' ) ) ) ) );
	update_option( 'elementor_unfiltered_files_upload', get_option( 'elementor_unfiltered_files_upload', '' ) );
	rego_setup_kit();
	if ( ! get_option( 'rego_form_email' ) ) {
		update_option( 'rego_form_email', 'info@regotechnology.com' );
	}
	// site icon
	$map = rego_media_map();
	$ico = rego_data( 'site.json' );
	if ( $ico && ! empty( $ico['icon'] ) && isset( $map[ $ico['icon'] ] ) && ! get_option( 'site_icon' ) ) {
		update_option( 'site_icon', $map[ $ico['icon'] ]['id'] );
	}
	flush_rewrite_rules();
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'rego_installed', current_time( 'mysql' ) );
	return array( 'log' => array( 'Ana sayfa ve blog sayfası ayarlandı.', 'Kalıcı bağlantılar: /yazi-adi/', 'Elementor önbelleği temizlendi.' ) );
}

/* ------------------------------------------------------------------ settings */
function rego_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['rego_save'] ) && check_admin_referer( 'rego_settings' ) ) {
		update_option( 'rego_form_email', sanitize_text_field( wp_unslash( $_POST['rego_form_email'] ?? '' ) ) );
		update_option( 'rego_gsc', sanitize_text_field( wp_unslash( $_POST['rego_gsc'] ?? '' ) ) );
		$sid = rego_sunum_page_id();
		$spw = sanitize_text_field( wp_unslash( $_POST['rego_sunum_pw'] ?? '' ) );
		if ( $sid && '' !== $spw && $spw !== get_post_field( 'post_password', $sid ) ) {
			wp_update_post( array( 'ID' => $sid, 'post_password' => $spw ) );
		}
		update_option( 'rego_rc_site', sanitize_text_field( wp_unslash( $_POST['rego_rc_site'] ?? '' ) ) );
		update_option( 'rego_rc_secret', sanitize_text_field( wp_unslash( $_POST['rego_rc_secret'] ?? '' ) ) );
		echo '<div class="notice notice-success"><p>Kaydedildi.</p></div>';
	}
	?>
	<div class="wrap">
		<h1>Rego Site – Ayarlar</h1>
		<form method="post">
			<?php wp_nonce_field( 'rego_settings' ); ?>
			<table class="form-table">
				<tr><th><label for="rego_form_email">Form mesajlarının gideceği e-posta</label></th>
					<td><input class="regular-text" id="rego_form_email" name="rego_form_email" value="<?php echo esc_attr( get_option( 'rego_form_email', 'info@regotechnology.com' ) ); ?>">
					<p class="description">Virgülle birden fazla adres yazabilirsiniz. Gelen mesajlar ayrıca <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=rego_mesaj' ) ); ?>">Form Mesajları</a> bölümünde saklanır.</p></td></tr>
				<tr><th><label for="rego_gsc">Google Search Console doğrulama kodu</label></th>
					<td><input class="regular-text" id="rego_gsc" name="rego_gsc" value="<?php echo esc_attr( get_option( 'rego_gsc', '' ) ); ?>" placeholder="google-site-verification içeriği"></td></tr>
				<?php $sid = rego_sunum_page_id(); if ( $sid ) : list( $sdir ) = rego_sunum_media_dir(); ?>
				<tr><th><label for="rego_sunum_pw">Sunum şifresi</label></th>
					<td><input class="regular-text" id="rego_sunum_pw" name="rego_sunum_pw" value="<?php echo esc_attr( get_post_field( 'post_password', $sid ) ); ?>" autocomplete="off">
					<p class="description">Sunum adresi: <a href="<?php echo esc_url( get_permalink( $sid ) ); ?>" target="_blank"><?php echo esc_html( get_permalink( $sid ) ); ?></a> · Şifreyi değiştirip kaydedin; yeni şifreyi müşteriye iletin. <?php echo is_dir( $sdir ) ? '<b style="color:#1a7f37">Sunum görselleri yüklü.</b>' : '<b style="color:#b32d2e">Sunum görselleri yüklenmedi</b> (rego-sunum-medya.zip → wp-content/uploads).'; ?></p></td></tr>
				<?php endif; ?>
				<tr><th>Form doğrulaması<br>(reCAPTCHA)</th>
					<td><p style="margin-top:0">Durum: <?php echo rego_rc_keys() ? '<b style="color:#1a7f37">“Ben robot değilim” kutusu formlarda gösteriliyor</b>' : '<b style="color:#b32d2e">Anahtar girilmedi – kutu gösterilmiyor</b>'; ?>. KVKK onay kutusu her zaman gösterilir: <a href="<?php echo esc_url( rego_kvkk_url() ); ?>" target="_blank">KVKK Aydınlatma Metni</a></p>
					<p><label>Site anahtarı (Site key)<br><input class="regular-text" name="rego_rc_site" value="<?php echo esc_attr( get_option( 'rego_rc_site', '' ) ); ?>" autocomplete="off"></label></p>
					<p><label>Gizli anahtar (Secret key)<br><input class="regular-text" type="password" name="rego_rc_secret" value="<?php echo esc_attr( get_option( 'rego_rc_secret', '' ) ); ?>" autocomplete="off"></label></p>
					<p class="description" style="max-width:640px">Anahtar almak için: <a href="https://www.google.com/recaptcha/admin/create" target="_blank" rel="noopener">google.com/recaptcha/admin/create</a> → Etiket: Rego Technology → Tür: <b>Challenge (v2) → “Ben robot değilim” onay kutusu</b> → Alan adı: <code>regotechnology.com</code> → Gönder. Verilen iki anahtarı buraya yapıştırıp kaydedin.</p></td></tr>
			</table>
			<p><button class="button button-primary" name="rego_save" value="1">Kaydet</button></p>
		</form>
		<hr>
		<h2>E-posta testi</h2>
		<?php if ( isset( $_GET['rego_mail'] ) ) : ?>
			<?php if ( 'ok' === $_GET['rego_mail'] ) : ?>
				<div class="notice notice-success inline"><p>Test e-postası gönderildi: <b><?php echo esc_html( implode( ', ', rego_form_recipients() ) ); ?></b>. Birkaç dakika içinde gelen kutusuna (ve Spam klasörüne) bakın.</p></div>
			<?php else : ?>
				<div class="notice notice-error inline"><p>Sunucu e-postayı gönderemedi. <?php echo esc_html( rawurldecode( sanitize_text_field( wp_unslash( $_GET['rego_err'] ?? '' ) ) ) ); ?> Aşağıdaki SMTP adımlarını uygulayın.</p></div>
			<?php endif; ?>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="rego_test_mail"><?php wp_nonce_field( 'rego_test_mail' ); ?>
			<p><button class="button">Test e-postası gönder</button> <span class="description">Formdan gelen mesajların e-postanıza ulaşıp ulaşmadığını kontrol eder.</span></p>
		</form>
		<p class="description" style="max-width:640px">Test e-postası gelmiyor ya da Spam'e düşüyorsa: <b>WP Mail SMTP</b> eklentisini kurun, gönderici olarak <code><?php echo esc_html( rego_mail_from() ); ?></code> yazın, “Diğer SMTP” seçip cPanel → E-posta Hesapları → <i>Cihazları Bağla</i> sayfasındaki giden sunucu bilgilerini (sunucu adı, port 465, SSL, e-posta adresi ve şifresi) girin.</p>
		<h2>Hız</h2>
		<?php
		$lsc   = defined( 'LSCWP_V' ) || is_plugin_active( 'litespeed-cache/litespeed-cache.php' );
		$other = array_filter( array( 'wp-rocket/wp-rocket.php', 'w3-total-cache/w3-total-cache.php', 'wp-super-cache/wp-cache.php', 'wp-fastest-cache/wpFastestCache.php' ), 'is_plugin_active' );
		?>
		<table class="widefat striped" style="max-width:640px">
			<tr><td>Sayfa önbelleği</td><td><?php echo $lsc ? '<b style="color:#1a7f37">LiteSpeed Cache etkin</b>' : ( $other ? '<b style="color:#1a7f37">Önbellek eklentisi etkin</b>' : '<b style="color:#b32d2e">Yok</b> – en büyük yavaşlık nedeni budur' ); ?></td></tr>
			<tr><td>Eklenti sürümü</td><td><?php echo esc_html( REGO_SITE_VER ); ?></td></tr>
		</table>
		<p class="description" style="max-width:640px">Sunucunuz LiteSpeed. <b>Eklentiler → Yeni Ekle</b>’de “LiteSpeed Cache” kurup etkinleştirin; varsayılan ayarlar yeterlidir. <b>LiteSpeed Cache → Sayfa Optimizasyonu</b>’nda CSS/JS “Birleştir” ve “Gecikmeli yükle (Delay JS)” seçeneklerini <b>kapalı</b> bırakın. Hızı her zaman <b>gizli pencerede</b> deneyin: yönetici olarak giriş yaptığınızda önbellek ve sayfa ön yükleme kapalıdır, site daha yavaş görünür.</p>

	</div>
	<?php
}

/** Site colours and fonts as Elementor global colours / fonts, so they are one click away in the editor. */
function rego_setup_kit() {
	$kit = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit ) {
		return;
	}
	$st = get_post_meta( $kit, '_elementor_page_settings', true );
	$st = is_array( $st ) ? $st : array();
	$st['system_colors'] = array(
		array( '_id' => 'primary', 'title' => 'Yeşil (vurgu)', 'color' => '#3FBF95' ),
		array( '_id' => 'secondary', 'title' => 'Başlık metni', 'color' => '#F3F4F2' ),
		array( '_id' => 'text', 'title' => 'Gövde metni', 'color' => '#B9BCB8' ),
		array( '_id' => 'accent', 'title' => 'Soluk metin', 'color' => '#8C8F8C' ),
	);
	$st['custom_colors'] = array(
		array( '_id' => 'rgbg', 'title' => 'Arka plan', 'color' => '#1C1D1D' ),
		array( '_id' => 'rgbg2', 'title' => 'Koyu bant', 'color' => '#141515' ),
		array( '_id' => 'rgcard', 'title' => 'Kart', 'color' => '#262828' ),
		array( '_id' => 'rgteal', 'title' => 'Petrol', 'color' => '#1F6E68' ),
		array( '_id' => 'rgviolet', 'title' => 'Mor', 'color' => '#6E5FAE' ),
		array( '_id' => 'rgamber', 'title' => 'Turuncu', 'color' => '#D98A4E' ),
	);
	$font = function ( $id, $title, $fam, $w ) {
		return array( '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => $fam, 'typography_font_weight' => $w );
	};
	$st['system_typography'] = array(
		$font( 'primary', 'Başlık', 'Instrument Sans', '500' ),
		$font( 'secondary', 'İtalik vurgu', 'Instrument Serif', '400' ),
		$font( 'text', 'Metin', 'Instrument Sans', '400' ),
		$font( 'accent', 'Buton', 'Instrument Sans', '600' ),
	);
	$st['body_background_background'] = 'classic';
	$st['body_background_color']      = '#1C1D1D';
	update_post_meta( $kit, '_elementor_page_settings', $st );
}

/** Find an attachment the user uploaded by hand, by its original file name (WordPress may add -1, -2 … or -scaled). */
function rego_find_uploaded( $file ) {
	global $wpdb;
	$base = pathinfo( $file, PATHINFO_FILENAME );
	$ext  = pathinfo( $file, PATHINFO_EXTENSION );
	$rows = $wpdb->get_results( $wpdb->prepare(
		"SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s",
		'%' . $wpdb->esc_like( $base ) . '%.' . $wpdb->esc_like( $ext )
	) );
	foreach ( $rows as $r ) {
		$b = pathinfo( $r->meta_value, PATHINFO_FILENAME );
		if ( preg_match( '/^' . preg_quote( $base, '/' ) . '(-\d+)?(-scaled)?$/', $b ) ) {
			return (int) $r->post_id;
		}
	}
	return 0;
}

/* 1.5.0: Blog and KVKK pages become Elementor pages (editable like the others) */
function rego_upgrade_editable_pages() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$pages = rego_data( 'pages.json' );
	foreach ( (array) $pages as $p ) {
		if ( ! in_array( $p['key'], array( 'blog', 'kvkk' ), true ) || empty( $p['elementor'] ) ) {
			continue;
		}
		$id = rego_find_by_key( $p['key'] );
		if ( ! $id ) {
			$ex = get_page_by_path( $p['slug'] );
			$id = $ex ? $ex->ID : 0;
		}
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_name' => $p['slug'], 'menu_order' => $p['order'] ?? 0 ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
		}
		$new = json_decode( rego_fill_json( $p['elementor'] ), true );
		if ( 'kvkk' === $p['key'] ) {
			$old = json_decode( (string) get_post_meta( $id, '_elementor_data', true ), true );
			if ( is_array( $old ) && $old ) {
				// already edited in Elementor: keep that content under the new title area
				$new = array_merge( array( $new[0] ), $old );
			} else {
				$cur = trim( preg_replace( '/<!-- \/?wp:[^>]*-->\s*/', '', (string) get_post_field( 'post_content', $id ) ) );
				$def = trim( preg_replace( '/<!-- \/?wp:[^>]*-->\s*/', '', rego_kvkk_default_content() ) );
				if ( $cur && preg_replace( '/\s+/', '', $cur ) !== preg_replace( '/\s+/', '', $def ) ) {
					// edited in the WordPress editor: carry that text over
					array_walk_recursive( $new, function ( &$v, $k ) use ( $cur ) {
						if ( 'editor' === $k && false !== strpos( $v, '6698' ) ) {
							$v = $cur;
						}
					} );
				}
			}
			update_option( 'rego_kvkk_page', (int) $id );
		}
		update_post_meta( $id, '_rego_key', $p['key'] );
		update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
		rego_save_elementor( $id, wp_json_encode( $new ) );
		if ( ! empty( $p['seo'] ) ) {
			update_post_meta( $id, '_rego_seo_title', $p['seo']['t'] );
			update_post_meta( $id, '_rego_seo_desc', $p['seo']['d'] );
		}
		if ( 'blog' === $p['key'] && (int) get_option( 'page_for_posts' ) === (int) $id ) {
			update_option( 'page_for_posts', 0 );
		}
	}
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	flush_rewrite_rules( false );
}
