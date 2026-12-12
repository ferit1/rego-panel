<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Capability set per panel role. */
function rego_panel_role_caps() {
	$all = array(
		'rego_access', 'rego_finans', 'rego_musteri_edit', 'rego_teklif', 'rego_fatura',
		'rego_proje_edit', 'rego_saha_edit', 'rego_ayarlar', 'rego_kullanici', 'rego_sil', 'rego_kasa',
	);
	return array(
		'rego_yonetici' => array( 'label' => 'Rego Yönetici', 'caps' => $all ),
		'rego_satis'    => array( 'label' => 'Rego Satış', 'caps' => array( 'rego_access', 'rego_finans', 'rego_musteri_edit', 'rego_teklif', 'rego_fatura' ) ),
		'rego_saha'     => array( 'label' => 'Rego Saha Ekibi', 'caps' => array( 'rego_access', 'rego_proje_edit', 'rego_saha_edit' ) ),
	);
}

function rego_panel_install_roles() {
	$defs = rego_panel_role_caps();
	foreach ( $defs as $role => $def ) {
		remove_role( $role );
		$caps = array( 'read' => true );
		foreach ( $def['caps'] as $c ) {
			$caps[ $c ] = true;
		}
		add_role( $role, $def['label'], $caps );
	}
	// Site administrators get full access to the panel.
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( $defs['rego_yonetici']['caps'] as $c ) {
			$admin->add_cap( $c );
		}
	}
}

function rego_panel_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();
	$p = $wpdb->prefix . 'rego_';

	dbDelta( "CREATE TABLE {$p}musteri (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		firma varchar(190) NOT NULL,
		kisi varchar(190) NOT NULL DEFAULT '',
		hitap varchar(20) NOT NULL DEFAULT 'Bey',
		email varchar(190) NOT NULL DEFAULT '',
		tel varchar(60) NOT NULL DEFAULT '',
		sehir varchar(120) NOT NULL DEFAULT '',
		sektor varchar(120) NOT NULL DEFAULT '',
		unvan varchar(255) NOT NULL DEFAULT '',
		vergi_dairesi varchar(190) NOT NULL DEFAULT '',
		vergi_no varchar(40) NOT NULL DEFAULT '',
		adres text NULL,
		notlar text NULL,
		created_at datetime NOT NULL,
		created_by bigint(20) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		KEY firma (firma)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}kisi (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		musteri_id bigint(20) unsigned NOT NULL,
		ad varchar(190) NOT NULL DEFAULT '',
		hitap varchar(20) NOT NULL DEFAULT 'Bey',
		gorev varchar(60) NOT NULL DEFAULT '',
		email varchar(190) NOT NULL DEFAULT '',
		tel varchar(60) NOT NULL DEFAULT '',
		sira int(11) NOT NULL DEFAULT 0,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY musteri_id (musteri_id)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}kargo (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		yon varchar(10) NOT NULL DEFAULT 'gelen',
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		proje_id bigint(20) unsigned NOT NULL DEFAULT 0,
		karsi varchar(190) NOT NULL DEFAULT '',
		icerik varchar(255) NOT NULL DEFAULT '',
		kargo_firma varchar(60) NOT NULL DEFAULT '',
		takip_no varchar(80) NOT NULL DEFAULT '',
		tarih date NULL,
		durum varchar(20) NOT NULL DEFAULT 'bekliyor',
		teslim_tarihi date NULL,
		teslim_yeri varchar(120) NOT NULL DEFAULT '',
		teslim_kisi varchar(120) NOT NULL DEFAULT '',
		ucret decimal(14,2) NOT NULL DEFAULT 0,
		odeme varchar(20) NOT NULL DEFAULT '',
		notlar text NULL,
		created_at datetime NOT NULL,
		created_by bigint(20) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		KEY durum (durum)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}proje (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		kod varchar(40) NOT NULL,
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		teklif_id bigint(20) unsigned NOT NULL DEFAULT 0,
		ad varchar(255) NOT NULL,
		hizmet varchar(60) NOT NULL DEFAULT '',
		asama varchar(20) NOT NULL DEFAULT 'onay',
		teslim date NULL,
		notlar text NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY musteri_id (musteri_id)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}teklif (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		no varchar(40) NOT NULL,
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		firma varchar(190) NOT NULL DEFAULT '',
		kisi varchar(190) NOT NULL DEFAULT '',
		kisi_email varchar(190) NOT NULL DEFAULT '',
		kisi_tel varchar(60) NOT NULL DEFAULT '',
		hitap varchar(255) NOT NULL DEFAULT '',
		tarih date NOT NULL,
		gonderen_id bigint(20) unsigned NOT NULL DEFAULT 0,
		gonderen_ad varchar(190) NOT NULL DEFAULT '',
		gonderen_email varchar(190) NOT NULL DEFAULT '',
		gonderen_tel varchar(60) NOT NULL DEFAULT '',
		durum varchar(20) NOT NULL DEFAULT 'taslak',
		kalemler longtext NULL,
		kosullar longtext NULL,
		ek_baslik varchar(255) NOT NULL DEFAULT '',
		ek_metin longtext NULL,
		kisiler longtext NULL,
		gorseller longtext NULL,
		ek_yeni_sayfa tinyint(1) NOT NULL DEFAULT 0,
		toplam_goster tinyint(1) NOT NULL DEFAULT 0,
		kase tinyint(1) NOT NULL DEFAULT 0,
		belge varchar(20) NOT NULL DEFAULT 'teklif',
		alici_unvan varchar(255) NOT NULL DEFAULT '',
		alici_vd varchar(190) NOT NULL DEFAULT '',
		alici_vn varchar(40) NOT NULL DEFAULT '',
		alici_adres text NULL,
		gecerlilik int(11) NOT NULL DEFAULT 0,
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY no (no),
		KEY musteri_id (musteri_id)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}fatura (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		no varchar(60) NOT NULL DEFAULT '',
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		teklif_id bigint(20) unsigned NOT NULL DEFAULT 0,
		tarih date NOT NULL,
		vade date NULL,
		tutar decimal(14,2) NOT NULL DEFAULT 0,
		para varchar(8) NOT NULL DEFAULT '₺',
		odendi tinyint(1) NOT NULL DEFAULT 0,
		odeme_tarihi date NULL,
		notlar text NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY musteri_id (musteri_id)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}hareket (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		tur varchar(10) NOT NULL DEFAULT 'gider',
		tarih date NOT NULL,
		tutar decimal(14,2) NOT NULL DEFAULT 0,
		para varchar(8) NOT NULL DEFAULT '₺',
		kategori varchar(120) NOT NULL DEFAULT '',
		aciklama varchar(255) NOT NULL DEFAULT '',
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		hesap varchar(60) NOT NULL DEFAULT '',
		durum varchar(20) NOT NULL DEFAULT 'odendi',
		odeme_tarihi date NULL,
		tekrar varchar(10) NOT NULL DEFAULT 'yok',
		sonraki_id bigint(20) unsigned NOT NULL DEFAULT 0,
		notlar text NULL,
		created_at datetime NOT NULL,
		created_by bigint(20) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		KEY tarih (tarih)
	) $c;" );

	dbDelta( "CREATE TABLE {$p}saha (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		tarih date NOT NULL,
		saat varchar(5) NOT NULL DEFAULT '',
		musteri_id bigint(20) unsigned NOT NULL DEFAULT 0,
		proje_id bigint(20) unsigned NOT NULL DEFAULT 0,
		konum varchar(190) NOT NULL DEFAULT '',
		is_tanimi varchar(255) NOT NULL DEFAULT '',
		ekip varchar(255) NOT NULL DEFAULT '',
		durum varchar(20) NOT NULL DEFAULT 'planli',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY tarih (tarih)
	) $c;" );

	// Instagram üzerinden gelen dodik / spoiler / tampon talepleri — müşteri tablosundan ayrı tutulur.
	dbDelta( "CREATE TABLE {$p}insta (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		ad varchar(190) NOT NULL DEFAULT '',
		insta varchar(120) NOT NULL DEFAULT '',
		tel varchar(60) NOT NULL DEFAULT '',
		sehir varchar(120) NOT NULL DEFAULT '',
		arac varchar(190) NOT NULL DEFAULT '',
		urunler varchar(255) NOT NULL DEFAULT '',
		urun_diger varchar(190) NOT NULL DEFAULT '',
		fiyat decimal(14,2) NOT NULL DEFAULT 0,
		para varchar(8) NOT NULL DEFAULT '₺',
		durum varchar(20) NOT NULL DEFAULT 'yeni',
		tarih date NULL,
		donus_tarihi date NULL,
		notlar text NULL,
		created_at datetime NOT NULL,
		created_by bigint(20) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		KEY durum (durum)
	) $c;" );
}

/** Default company info, quote texts and term templates (from Rego's own quote forms). */
function rego_panel_default_settings() {
	$sertifika = 'https://www.regotechnology.com';
	return array(
		'firma_unvan'    => 'Rego Technology',
		'vergi_no'       => '67117188908',
		'telefon'        => '0850 242 4263',
		'email'          => 'info@regotechnology.com',
		'web'            => 'www.regotechnology.com',
		'adres'          => "Tabakhane mah. Mehmet Akif Ersoy Cad. No:53/A 54200,\nErenler/Sakarya",
		'teklif_baslik'  => 'Mühendislik Hizmetleri Teklif Formu',
		'teklif_onek'    => 'RT',
		'giris_metni'    => 'Teklif isteğiniz için teşekkür ederiz. Talep, istek ve bilgi almak isterseniz bizimle iletişime geçebilirsiniz. Değerli siparişlerinizi bekler, iyi çalışmalar dileriz.',
		'kdv_orani'      => 20,
		'kdv_notu'       => "*Birim fiyatlarına KDV dahil değildir. Uygulanacak KDV oranı {oran}'dir.",
		'teyit_metni'    => 'Teklif formu dahilinde verilen ürün, fiyat ve adetleri onayladığımızı, Teklif Koşullarının tarafımızca okunduğunu ve kabul edildiğini beyan ederiz.',
		'teyit_alt'      => 'Yetkili kişi imzası varsa kaşe',
		'proforma_baslik' => 'Proforma Fatura',
		'proforma_notu'  => 'Bu belge proforma faturadır; resmi fatura yerine geçmez ve mali değeri yoktur. Hizmet tamamlandığında e-Fatura / e-Arşiv fatura düzenlenir.',
		'proforma_gecerlilik' => 30,
		'banka_bilgileri' => '',
		'wa_aktif'       => 0,
		'wa_phone_id'    => '',
		'wa_token'       => '',
		'wa_sablon'      => 'rego_hatirlatma',
		'wa_dil'         => 'tr',
		'wa_surum'       => 'v24.0',
		'hazirlayanlar'  => array(
			array( 'ad' => 'Ferit ÖZEN', 'email' => 'ferit@regotechnology.com', 'tel' => '+90 542 430 5866' ),
			array( 'ad' => 'Kübra BOZKURT', 'email' => '', 'tel' => '' ),
		),
		'gider_kategorileri' => array( 'Kira', 'Maaş', 'SGK / Vergi', 'Elektrik, su, doğalgaz', 'İnternet ve telefon', 'Yakıt ve yol', 'Malzeme', 'Yazılım ve lisans', 'Bakım ve onarım', 'Diğer' ),
		'gelir_kategorileri' => array( 'Hizmet bedeli', 'Cihaz satışı', 'Eğitim', 'Diğer' ),
		'hesaplar'       => array( 'Banka', 'Nakit', 'Kredi kartı' ),
		'gorevler'       => array( 'Satın alma', 'Patron / Genel müdür', 'Ar-Ge', 'Kalite', 'Üretim', 'Bakım', 'Teknik / Mühendislik', 'Diğer' ),
		'hazir_kalemler' => array(
			array( 'ad' => "3D Lazer Tarama ve\nTersine Mühendislik Hizmeti", 'birim' => 'Adet', 'fiyat' => 300, 'para' => '€', 'teslim' => '3 Gün' ),
			array( 'ad' => '3D Lazer Tarama Hizmeti', 'birim' => 'Adet', 'fiyat' => 0, 'para' => '€', 'teslim' => '' ),
			array( 'ad' => "Tersine Mühendislik\n(CAD Modelleme)", 'birim' => 'Adet', 'fiyat' => 0, 'para' => '€', 'teslim' => '' ),
			array( 'ad' => "Kalite Kontrol\n(Sapma Analizi Raporu)", 'birim' => 'Adet', 'fiyat' => 0, 'para' => '€', 'teslim' => '' ),
			array( 'ad' => 'Teknik Resim (PDF)', 'birim' => 'Adet', 'fiyat' => 0, 'para' => '€', 'teslim' => '' ),
			array( 'ad' => "İnsvision Alphascan 3D\nLazer Tarayıcı", 'birim' => 'Adet', 'fiyat' => 25000, 'para' => '$', 'teslim' => '15 Gün' ),
			array( 'ad' => "Geomagic Design X\nYazılımı-Ömür Boyu\nLisans", 'birim' => 'Adet', 'fiyat' => 23000, 'para' => '$', 'teslim' => '3 Gün' ),
			array( 'ad' => "Geomagic Design X\nEğitimi", 'birim' => 'Gün', 'fiyat' => 2000, 'para' => '$', 'teslim' => '' ),
			array( 'ad' => 'CNC İşleme', 'birim' => 'Adet', 'fiyat' => 0, 'para' => '₺', 'teslim' => '' ),
		),
		'kargo_firmalari' => array( 'Yurtiçi Kargo', 'Aras Kargo', 'MNG Kargo', 'PTT Kargo', 'Sürat Kargo', 'DHL', 'UPS', 'Kurye', 'Elden' ),
		'birimler'       => array( 'Adet', 'Gün', 'Saat' ),
		'hizmetler'      => array( '3D Tarama', 'Tersine Mühendislik', 'Kalite Kontrol', 'CNC İşleme', '3D Baskı', 'Cihaz / Yazılım Satışı', 'Eğitim' ),
		'sablonlar'      => array(
			rego_sablon_kalite_kontrol(),
			array(
				'ad'       => 'Tarama ve tersine mühendislik hizmeti',
				'kosullar' => array(
					array( 'baslik' => 'Ödeme Şartları', 'metin' => 'Sipariş olması durumunda ödeme sipariş tesliminden sonra, belirtilen hesaplara peşin olarak yapılacaktır.' ),
					array( 'baslik' => 'Teslim Süresi', 'metin' => 'Öngörülen teslim tarihleri teklifimizde belirtilmiştir.' ),
					array( 'baslik' => 'Dataların Teslimi', 'metin' => 'Gönderilecek dataların 3D tasarımları STEP, IGES veya PARASOLID olarak gönderilir.' ),
					array( 'baslik' => 'Önemli Notlar', 'metin' => "Verilen teklif fiyatları; parçaların yerinde taranması ve tasarım hizmetini kapsamaktadır.\nYerinde tarama için sadece elektrik bağlantısı (220V) istenilmektedir.\nLazer tarama cihazımızın hassasiyeti 0.02mm’dir.\nCihazımıza ait sertifikasyonlara [buradan]($sertifika) ulaşabilirsiniz." ),
				),
				'ek_baslik' => '', 'ek_metin' => '', 'ek_yeni_sayfa' => 0,
			),
			array(
				'ad'       => 'Cihaz, yazılım satışı ve eğitim',
				'kosullar' => array(
					array( 'baslik' => 'Ödeme Şartları', 'metin' => 'Sipariş olması durumunda ödeme sipariş ile, belirtilen hesaplara peşin olarak yapılacaktır.' ),
					array( 'baslik' => 'Teslim Süresi', 'metin' => 'Öngörülen teslim tarihleri teklifimizde belirtilmiştir.' ),
					array( 'baslik' => 'Önemli Notlar', 'metin' => "- Bu teklif kapsamında müşteriye aşağıdaki hizmetler eksiksiz olarak sağlanacaktır:\n- 3D Tarayıcı Teslimatı ve Kurulumu\n  - Belirlenen 3D tarama cihazının teslimatı yapılacaktır.\n  - Cihazın bilgisayar bağlantıları ve gerekli kurulum işlemleri gerçekleştirilecektir.\n  - Tarama için gerekli aksesuarlar ve temel kullanım bilgileri aktarılacaktır.\n- 3D Tarama Eğitimi\n  - Tarayıcının çalışma prensipleri anlatılacaktır.\n  - Doğru tarama teknikleri uygulamalı olarak gösterilecektir.\n  - Marker kullanımı, tarama açılarının belirlenmesi ve veri toplama süreçleri öğretilecektir.\n  - Tarama sırasında karşılaşılabilecek hatalar ve çözüm yöntemleri aktarılacaktır.\n- Yazılım Kurulumu ve Konfigürasyonu\n  - Tarama yazılımının kurulumu gerçekleştirilecektir.\n  - Lisans aktivasyon işlemleri yapılacaktır.\n  - Yazılım ayarları kullanım senaryolarına uygun şekilde yapılandırılacaktır.\n- Parça Tarama Uygulamaları\n  - Örnek parçalar üzerinde uygulamalı tarama çalışmaları yapılacaktır.\n  - Büyük ve karmaşık yüzeylerin nasıl taranacağı gösterilecektir.\n  - Tarama verilerinin düzenlenmesi ve temizlenmesi öğretilecektir.\n- Tersine Mühendislik Eğitimi\n  - Tarama verilerinden CAD model oluşturma süreçleri anlatılacaktır.\n  - Nokta bulutu ve mesh verilerinin işlenmesi gösterilecektir.\n  - Yüzey modelleme ve katı model oluşturma yöntemleri öğretilecektir.\n  - Örnek parçaların yeniden modellenmesi uygulamalı olarak gerçekleştirilecektir.\n- Uygulamalı Proje Çalışması\n  - Firmanın seçtiği örnek bir parçanın tarama ve tasarım süreci baştan sona birlikte gerçekleştirilecektir.\n  - 2D ve 3D çizimler yapılacaktır.\n- Teknik Destek\n  - Eğitim sonrasında belirlenen süre (1 ay) boyunca uzaktan teknik destek sağlanacaktır.\n  - Yazılım ve cihaz kullanımı ile ilgili temel sorulara destek verilecektir." ),
				),
				'ek_baslik' => '',
				'ek_metin'  => 'Amaç: Firmanın 3D tarama, veri işleme ve tersine mühendislik süreçlerini kendi bünyesinde bağımsız olarak yürütebilmesi ve tasarımlarını dijital ortama aktararak sahip oldukları data ile üretim süreçlerinde kullanabilmesidir.',
				'ek_yeni_sayfa' => 0,
			),
			array(
				'ad'       => 'Çok parçalı proje (ek parça ve gruplandırma)',
				'kosullar' => array(
					array( 'baslik' => 'Ödeme Şartları', 'metin' => 'Sipariş olması durumunda ödeme sipariş tesliminden sonra, belirtilen hesaplara peşin olarak yapılacaktır.' ),
					array( 'baslik' => 'Teslim Süresi', 'metin' => 'Öngörülen teslim tarihleri teklifimizde belirtilmiştir.' ),
					array( 'baslik' => 'Dataların Teslimi', 'metin' => 'Gönderilecek dataların 3D tasarımları STEP uzantı olarak gönderilir. Ayrıca talep edilmesi durumunda IGES, PARASOLID olarak da gönderilebilir. Teknik resimler PDF formatta teslim edilir.' ),
					array( 'baslik' => 'Önemli Notlar', 'metin' => "Verilen teklif fiyatları; parçaların taranması, tasarlanması ve teknik resmi oluşturma hizmetini kapsamaktadır.\nLazer tarama cihazımızın hassasiyeti 0.02mm’dir.\nCihazımıza ait sertifikasyonlara [buradan]($sertifika) ulaşabilirsiniz.\nEk parça durumu: Proje kapsamına sonradan parça eklenmesi halinde:\n  - Her ek parça için birim fiyat: [250] € + KDV (aynı fiyat geçerli)\n  - Ek parçalar için süre: her [5] parça için [2] iş günü ilave edilir (veya: ek parça adedine göre takvim güncellenir)\n  - Ek parçalar, ana teslimat takvimini etkilemeyecek şekilde ayrı bir teslim planıyla ya da ana işler bittikten sonra teslim edilebilir." ),
				),
				'ek_baslik' => 'Parça Gruplandırma ve Fiyatlandırma Ölçütleri',
				'ek_metin'  => "Parçalar, işin teknik özelliklerine göre üç gruba ayrılmıştır. Bu ayrım, her parçanın fiyatının ve teslim süresinin şeffaf ve tutarlı şekilde belirlenmesini sağlar. Gruplandırma ölçütleri (işlem sayısı, tolerans, malzeme ve fikstür ihtiyacı) önceden tanımlandığı için, sonradan ek parça geldiğinde ya da iş kapsamı değiştiğinde aynı ölçütlerle yeniden değerlendirme yapılabilir.\n\nParçaları işin özelliğine göre üç gruba ayırıyoruz:\n- Grup 1: Tek işlemle tamamlanan, standart malzemeden yapılan ve geniş toleranslı parçalar.\n- Grup 2: Birden fazla işlem gerektiren veya daha hassas ölçü istenen parçalar.\n- Grup 3: Özel fikstür veya kalıp gerektiren, dar toleranslı ya da zor malzemeden üretilen parçalar.\n\n**Grup 1 (Basit)**\n- Tipik işlemler: düz kesim, temel delik açma, kılavuz çekme, basit taşlama\n- Tolerans aralığı: örneğin ±0,2 mm ve üzeri\n- Malzeme: standart çelik, alüminyum, plastik gibi kolay işlenebilen malzemeler\n- Fikstür: standart bağlama aparatı yeterli, özel fikstür gerekmez\n\n**Grup 2 (Orta)**\n- Tipik işlemler: birden fazla yüzeyin işlenmesi, kademeli delikler, frezeleme ve tornalama kombinasyonu\n- Tolerans aralığı: örneğin ±0,05 ila ±0,2 mm arası\n- Malzeme: genellikle standart malzeme, ancak bazı durumlarda daha sert alaşımlar\n- Fikstür: standart fikstür kullanılabilir, gerekirse basit bir bağlama aparatı üretilir\n\n**Grup 3 (Karmaşık)**\n- Tipik işlemler: çok aşamalı üretim, özel yüzey geometrileri, dar açılı ya da derin cepler\n- Tolerans aralığı: örneğin ±0,05 mm ve altı\n- Malzeme: paslanmaz çelik, titanyum gibi zor işlenen malzemeler veya ısıl işlem gerektiren parçalar\n- Fikstür: özel fikstür veya kalıp üretimi gerekir, bu süreye ve maliyete ayrıca yansır\n\n| Grup | Tanım | Tolerans | Birim fiyat aralığı (€) | Termin süresi (iş günü) |\n| Grup 1: Basit | Tek işlem, standart malzeme, standart bağlama | ±0,2 mm ve üzeri | [100] – [200] | [2] – [3] |\n| Grup 2: Orta | Birden fazla işlem, kademeli ölçüler, basit aparat | ±0,05 – ±0,2 mm | [200] – [350] | [2] – [5] |\n| Grup 3: Karmaşık | Çok aşamalı, özel fikstür/kalıp, zor malzeme | ±0,05 mm ve altı | [350] – [500] | [2] – [7] |",
				'ek_yeni_sayfa' => 1,
			),
		),
	);
}

function rego_panel_create_page() {
	$id = (int) get_option( 'rego_panel_page_id' );
	if ( $id && get_post_status( $id ) ) {
		return;
	}
	$existing = get_page_by_path( 'panel' );
	$slug     = $existing ? 'rego-panel' : 'panel';
	$id       = wp_insert_post( array(
		'post_title'   => 'Rego Panel',
		'post_name'    => $slug,
		'post_content' => '[rego_panel]',
		'post_status'  => 'publish',
		'post_type'    => 'page',
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'rego_panel_page_id', $id );
	}
}

function rego_panel_activate() {
	rego_panel_install_tables();
	if ( function_exists( 'rego_hat_tables' ) ) {
		rego_hat_tables();
	}
	rego_panel_install_roles();
	if ( ! get_option( 'rego_panel_settings' ) ) {
		add_option( 'rego_panel_settings', rego_panel_default_settings(), '', false );
	}
	rego_panel_create_page();
	rego_panel_migrate_v5();


	rego_panel_migrate_v7();
	rego_panel_migrate_v8();
	rego_panel_migrate_v9();
	rego_panel_migrate_v10();
	rego_panel_migrate_v11();
	rego_panel_migrate_v12();
	rego_panel_migrate_v18();
	rego_panel_migrate_v21();
	rego_panel_migrate_v22();
	rego_panel_migrate_v23();
	rego_panel_migrate_v24();
	rego_panel_migrate_v25();
	if ( function_exists( 'rego_blog_cta_duzelt' ) ) {
		did_action( 'init' ) ? rego_blog_cta_duzelt() : add_action( 'init', 'rego_blog_cta_duzelt', 20 );
		if ( function_exists( 'rego_form_eski_temizle' ) && version_compare( (string) get_option( 'rego_panel_db_version' ), '17', '<' ) ) {
			did_action( 'init' ) ? rego_form_eski_temizle() : add_action( 'init', 'rego_form_eski_temizle', 22 );
		}
		if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '19', '<' ) ) {
			did_action( 'init' ) ? rego_blog_gorsel_yenile() : add_action( 'init', 'rego_blog_gorsel_yenile', 21 );
		}
	}
	update_option( 'rego_panel_db_version', REGO_PANEL_DB_VERSION );
}

function rego_panel_deactivate() {
	// Data and roles are kept; nothing to clean up on deactivation.
}

function rego_panel_maybe_upgrade() {
	if ( get_option( 'rego_panel_db_version' ) !== REGO_PANEL_DB_VERSION ) {
		rego_panel_activate();
	}
}

/** v5: one contact row per existing customer contact; company itself is no longer a quote sender. */
function rego_panel_migrate_v5() {
	global $wpdb;
	$k = $wpdb->prefix . 'rego_kisi';
	$m = $wpdb->prefix . 'rego_musteri';
	$rows = $wpdb->get_results( "SELECT id, kisi, hitap, email, tel FROM $m WHERE kisi <> ''", ARRAY_A ); // phpcs:ignore
	foreach ( (array) $rows as $r ) {
		$has = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $k WHERE musteri_id = %d", $r['id'] ) ); // phpcs:ignore
		if ( ! $has ) {
			$wpdb->insert( $k, array( 'musteri_id' => $r['id'], 'ad' => $r['kisi'], 'hitap' => $r['hitap'] ? $r['hitap'] : 'Bey', 'email' => $r['email'], 'tel' => $r['tel'], 'created_at' => current_time( 'mysql' ) ) );
		}
	}
	$s = get_option( 'rego_panel_settings' );
	if ( is_array( $s ) && ! empty( $s['hazirlayanlar'] ) ) {
		$s['hazirlayanlar'] = array_values( array_filter( $s['hazirlayanlar'], function ( $h ) {
			return 'rego technology' !== mb_strtolower( trim( $h['ad'] ?? '' ) );
		} ) );
		update_option( 'rego_panel_settings', $s, false );
	}
}

/** Quality-control (measurement) terms template. */
function rego_sablon_kalite_kontrol() {
	return array(
		'ad'       => 'Kalite kontrol (3D tarama ile ölçüm)',
		'kosullar' => array(
			array( 'baslik' => 'Ödeme Şartları', 'metin' => 'Sipariş olması durumunda ödeme hizmet tesliminden sonra, belirtilen hesaplara peşin olarak yapılacaktır.' ),
			array( 'baslik' => 'Teslim Süresi', 'metin' => 'Öngörülen teslim tarihleri teklifimizde belirtilmiştir.' ),
			array( 'baslik' => 'Dataların Teslimi', 'metin' => 'Ölçüm sonuçları; renk haritası (sapma analizi) ve ölçü tablolarını içeren PDF rapor olarak iletilir. Talep edilmesi durumunda tarama verisi (STL) de teslim edilebilir.' ),
			array( 'baslik' => 'Önemli Notlar', 'metin' => "Verilen teklif fiyatları; parçaların 3D lazer tarayıcı ile taranmasını, CAD verisi ya da referans ölçülerle karşılaştırılmasını ve ölçüm raporunun hazırlanmasını kapsamaktadır.\n- Saatlik ve günlük çalışmalarda tarama firmanızda yerinde yapılır; ölçüm raporu çalışma sırasında sahada hazırlanarak aynı gün teslim edilir.\n- Parça bazlı çalışmalarda parçaların taraması yapılır; ölçüm raporları ofisimizde hazırlanarak teklifte belirtilen teslim süresi içinde e-posta ile iletilir.\nKarşılaştırma için parçalara ait 3D CAD verisi (STEP/IGES) ya da teknik resmin tarafımıza iletilmesi gerekmektedir.\nYerinde tarama için sadece elektrik bağlantısı (220V) istenilmektedir.\nLazer tarama cihazımızın hassasiyeti 0.02mm’dir.\nCihazımıza ait sertifikasyonlara [buradan](https://www.regotechnology.com) ulaşabilirsiniz." ),
		),
		'ek_baslik' => '', 'ek_metin' => '', 'ek_yeni_sayfa' => 0,
	);
}

/** v7: add the quality-control template to saved settings (once, unless a template with that name exists). */
function rego_panel_migrate_v7() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) || ! isset( $s['sablonlar'] ) ) {
		return; // defaults (which include it) are used
	}
	$yeni = rego_sablon_kalite_kontrol();
	foreach ( (array) $s['sablonlar'] as $sb ) {
		if ( mb_strtolower( $sb['ad'] ?? '' ) === mb_strtolower( $yeni['ad'] ) ) {
			return;
		}
	}
	$s['sablonlar'][] = $yeni;
	update_option( 'rego_panel_settings', $s, false );
}

/** v8: units are Adet / Gün / Saat; ready-made lines using "Günlük"/"Saatlik" follow. */
function rego_panel_migrate_v8() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) ) {
		return;
	}
	$s['birimler'] = array( 'Adet', 'Gün', 'Saat' );
	$map           = array( 'günlük' => 'Gün', 'saatlik' => 'Saat', 'adet' => 'Adet', 'gün' => 'Gün', 'saat' => 'Saat' );
	foreach ( (array) ( $s['hazir_kalemler'] ?? array() ) as $i => $h ) {
		$b = mb_strtolower( trim( $h['birim'] ?? '' ) );
		$s['hazir_kalemler'][ $i ]['birim'] = $map[ $b ] ?? 'Adet';
	}
	update_option( 'rego_panel_settings', $s, false );
}

/** v9: "%20" was stripped from saved texts; restore the VAT note. */
function rego_panel_migrate_v9() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) || empty( $s['kdv_notu'] ) ) {
		return;
	}
	if ( false === strpos( $s['kdv_notu'], '%' ) && false !== mb_strpos( $s['kdv_notu'], 'KDV oranı' ) ) {
		$s['kdv_notu'] = preg_replace( "/KDV oranı\s*'?dir\.?/u", "KDV oranı %20'dir.", $s['kdv_notu'] );
		update_option( 'rego_panel_settings', $s, false );
	}
}

/** v10: the VAT rate is its own setting; the note shows it where {oran} stands. */
function rego_panel_migrate_v10() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) ) {
		return;
	}
	if ( empty( $s['kdv_orani'] ) ) {
		$s['kdv_orani'] = 20;
	}
	$s['kdv_notu'] = "*Birim fiyatlarına KDV dahil değildir. Uygulanacak KDV oranı {oran}'dir.";
	update_option( 'rego_panel_settings', $s, false );
}

/** v11: clear browser-autofilled login details that may have been saved into the WhatsApp fields. */
function rego_panel_migrate_v11() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) ) {
		return;
	}
	$changed = false;
	if ( ! empty( $s['wa_phone_id'] ) && ! ctype_digit( (string) $s['wa_phone_id'] ) ) {
		$s['wa_phone_id'] = '';
		$changed          = true;
	}
	if ( ! empty( $s['wa_token'] ) && ( 0 !== strpos( $s['wa_token'], 'EA' ) || strlen( $s['wa_token'] ) <= 40 ) ) {
		$s['wa_token'] = '';
		$s['wa_aktif'] = 0;
		$changed       = true;
	}
	if ( $changed ) {
		update_option( 'rego_panel_settings', $s, false );
	}
}

/** Add "3D Baskı" to the service types (after CNC İşleme). */
function rego_panel_migrate_v12() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) || empty( $s['hizmetler'] ) || ! is_array( $s['hizmetler'] ) ) {
		return;
	}
	foreach ( $s['hizmetler'] as $h ) {
		if ( false !== mb_stripos( $h, 'baskı' ) || false !== stripos( $h, '3d print' ) ) {
			return;
		}
	}
	$i = array_search( 'CNC İşleme', $s['hizmetler'], true );
	array_splice( $s['hizmetler'], false === $i ? count( $s['hizmetler'] ) : $i + 1, 0, array( '3D Baskı' ) );
	update_option( 'rego_panel_settings', $s );
}

/** Add "Bakım" to the contact roles (after Üretim). */
function rego_panel_migrate_v18() {
	$s = get_option( 'rego_panel_settings' );
	if ( ! is_array( $s ) || empty( $s['gorevler'] ) || ! is_array( $s['gorevler'] ) || in_array( 'Bakım', $s['gorevler'], true ) ) {
		return;
	}
	$i = array_search( 'Üretim', $s['gorevler'], true );
	if ( false === $i ) {
		$i = array_search( 'Diğer', $s['gorevler'], true );
		$i = false === $i ? count( $s['gorevler'] ) - 1 : $i - 1;
	}
	array_splice( $s['gorevler'], $i + 1, 0, array( 'Bakım' ) );
	update_option( 'rego_panel_settings', $s );
}

/** Gazi Metal logosu sunumun referans slaytına geri eklenir (panelden yüklenmiş sunumda da). */
function rego_panel_migrate_v21() {
	if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '21', '>=' ) ) {
		return;
	}
	foreach ( array( 'rego_sunum_slides', 'rego_sunum_slides_onceki' ) as $opt ) {
		$html = (string) get_option( $opt, '' );
		if ( '' === $html || false !== strpos( $html, 'alt="Gazi Metal"' ) ) {
			continue;
		}
		$ged = '<img data-src="{{SM}}/03b7c94e4cdac146d80dc913bef6ca22.png" alt="Gedik Döküm ve Vana" style="width:330px; height:100px; object-fit:contain" decoding="async">';
		$i   = strpos( $html, $ged );
		if ( false === $i ) {
			continue;
		}
		$j = strpos( $html, '</div>', $i );
		if ( false === $j ) {
			continue;
		}
		$j   += strlen( '</div>' );
		$gazi = "\n    <div style=\"width:398px; height:140px; display:flex; flex-direction:row; align-items:center; justify-content:center; padding:18px 32px; background:#ffffff; border-radius:16px\">\n      <img data-src=\"{{SM}}/3b98e7fd8cb0cb38e82f714340db079e.png\" alt=\"Gazi Metal\" style=\"width:330px; height:100px; object-fit:contain\" decoding=\"async\">\n    </div>";
		update_option( $opt, substr( $html, 0, $j ) . $gazi . substr( $html, $j ), false );
	}
}

/** Özel projelere "Jet Uçağı Gövde Ölçümü" (RVSM) slaytı eklenir (panelden yüklenmiş sunumda da). */
function rego_panel_migrate_v22() {
	if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '22', '>=' ) ) {
		return;
	}
	$f = __DIR__ . '/sunum-jet.html';
	if ( ! file_exists( $f ) ) {
		return;
	}
	$jet = file_get_contents( $f );
	foreach ( array( 'rego_sunum_slides', 'rego_sunum_slides_onceki' ) as $opt ) {
		$html = (string) get_option( $opt, '' );
		if ( '' === $html || false !== strpos( $html, '<section id="jet"' ) || false === strpos( $html, '<section id="ref1"' ) ) {
			continue;
		}
		$html = str_replace( '<section id="ref1"', $jet . '<section id="ref1"', $html );
		$html = preg_replace( '#Özel (\d\d) / 12<#u', 'Özel $1 / 13<', $html );
		$html = str_replace( '· Boğum Makinesi</p>', '· Boğum Makinesi · Jet Uçağı</p>', $html );
		update_option( $opt, $html, false );
	}
}

/** Jet slaytının yeni hali (doğrulama kutusu yerine ölçüm noktaları haritası) panelden yüklenmiş sunuma da işlenir. */
function rego_panel_migrate_v23() {
	if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '23', '>=' ) ) {
		return;
	}
	$f = __DIR__ . '/sunum-jet.html';
	if ( ! file_exists( $f ) ) {
		return;
	}
	$jet = file_get_contents( $f );
	foreach ( array( 'rego_sunum_slides', 'rego_sunum_slides_onceki' ) as $opt ) {
		$html = (string) get_option( $opt, '' );
		if ( '' === $html || false === strpos( $html, '<section id="jet"' ) || false !== strpos( $html, 'jet-veri-kapsami' ) ) {
			continue;
		}
		$yeni = preg_replace_callback( '#<section id="jet".*?</section>\n?#s', function () use ( $jet ) { return $jet; }, $html, 1 );
		if ( is_string( $yeni ) && '' !== $yeni ) {
			update_option( $opt, $yeni, false );
		}
	}
}

/** Jet slaytı: fotoğraf kutuları geri geldi, yanlarına "Ölçüm" kutusu (panelden yüklenmiş sunumda da). */
function rego_panel_migrate_v24() {
	if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '24', '>=' ) ) {
		return;
	}
	$f = __DIR__ . '/sunum-jet.html';
	if ( ! file_exists( $f ) ) {
		return;
	}
	$jet = file_get_contents( $f );
	foreach ( array( 'rego_sunum_slides', 'rego_sunum_slides_onceki' ) as $opt ) {
		$html = (string) get_option( $opt, '' );
		if ( '' === $html || false === strpos( $html, '<section id="jet"' ) || false !== strpos( $html, 'jet-olcum-sag' ) ) {
			continue;
		}
		$yeni = preg_replace_callback( '#<section id="jet".*?</section>\n?#s', function () use ( $jet ) { return $jet; }, $html, 1 );
		if ( is_string( $yeni ) && '' !== $yeni ) {
			update_option( $opt, $yeni, false );
		}
	}
}

/** Sunum: Redstar Aviation logosu üst referanslara, Can Makina ikinci sayfaya; New Holland özel projesi kaldırıldı, özel projeler yeniden numaralandı (panelden yüklenmiş sunumda da). */
function rego_panel_migrate_v25() {
	if ( version_compare( (string) get_option( 'rego_panel_db_version' ), '25', '>=' ) ) {
		return;
	}
	$big   = '    <div style="width:398px; height:140px; display:flex; flex-direction:row; align-items:center; justify-content:center; padding:18px 32px; background:#ffffff; border-radius:16px">
      <img data-src="{{SM}}/d37f83653e649465e7240c317b27258b.png" alt="Can Makina" style="width:330px; height:100px; object-fit:contain" decoding="async">
    </div>
';
	$tem   = 'alt="TEMSAN Millî Enerji Teknolojileri" style="width:330px; height:100px; object-fit:contain" decoding="async">
    </div>
';
	$red   = '    <div style="width:398px; height:140px; display:flex; flex-direction:row; align-items:center; justify-content:center; padding:18px 32px; background:#ffffff; border-radius:16px">
      <img data-src="https://www.regotechnology.com/wp-content/plugins/rego-site/sunum/media/redstar-aviation.png" alt="Redstar Aviation" style="width:330px; height:100px; object-fit:contain" decoding="async">
    </div>
';
	$erel  = '    <div style="width:224px; height:116px; display:flex; flex-direction:row; align-items:center; justify-content:center; padding:14px; background:#ffffff; border-radius:12px">
      <img data-src="{{SM}}/fbc390a0f4ffa4bcc421576cef8895b3.png" alt="Erel Savunma"';
	$can   = '    <div style="width:224px; height:116px; display:flex; flex-direction:row; align-items:center; justify-content:center; padding:14px; background:#ffffff; border-radius:12px">
      <img data-src="{{SM}}/d37f83653e649465e7240c317b27258b.png" alt="Can Makina" style="width:196px; height:88px; object-fit:contain" decoding="async">
    </div>
';
	foreach ( array( 'rego_sunum_slides', 'rego_sunum_slides_onceki' ) as $opt ) {
		$html = (string) get_option( $opt, '' );
		if ( '' === $html ) {
			continue;
		}
		$eski = $html;
		if ( false === strpos( $html, 'alt="Redstar Aviation"' ) && false !== strpos( $html, $tem ) ) {
			$html = str_replace( $tem, $tem . $red, $html );
		}
		if ( false !== strpos( $html, $big ) && false !== strpos( $html, $erel ) ) {
			$html = str_replace( $big, '', $html );
			$html = str_replace( $erel, $can . $erel, $html );
		}
		$html = preg_replace( '#<section id="traktor".*?</section>\n?#s', '', $html, 1 );
		$html = str_replace( '· New Holland ·', '·', $html );
		$top  = preg_match_all( '#Özel \d\d / \d\d<#u', $html );
		if ( $top ) {
			$i    = 0;
			$html = preg_replace_callback( '#Özel \d\d / \d\d<#u', function () use ( &$i, $top ) { $i++; return sprintf( 'Özel %02d / %d<', $i, $top ); }, $html );
		}
		if ( is_string( $html ) && '' !== $html && $html !== $eski ) {
			update_option( $opt, $html, false );
		}
	}
}
