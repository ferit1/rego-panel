<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="rgx" id="rgx" data-home="<?php echo esc_attr( untrailingslashit( home_url() ) ); ?>">
  <div class="rgx-head">
    <p class="rgx-eyebrow">Cihaz seçim asistanı</p>
    <h2 class="rgx-h">Size hangi tarayıcı uygun? <span>7 kısa soru, 1 dakika.</span></h2>
  </div>
  <div class="rgx-grid">
    <form class="rgx-form" id="rgx-form" novalidate>
      <fieldset class="rgx-q" data-q="goal">
        <legend><b>1</b> Tarayıcıyı en çok ne için kullanacaksınız?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="goal" value="kk"><span>Kalite kontrol<small>CAD ile karşılaştırma, ölçüm raporu</small></span></label>
          <label><input type="radio" name="goal" value="tm"><span>Tersine mühendislik<small>parçadan CAD modeli çıkarma</small></span></label>
          <label><input type="radio" name="goal" value="ds"><span>Ölçü alma ve tasarım<small>aksesuar, fikstür, kalıp tasarımı</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="tol">
        <legend><b>2</b> Ne kadar hassas ölçüme ihtiyacınız var?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="tol" value="met"><span>Çok hassas<small>±0,03 mm ve altı · ölçüm raporu, dar tolerans</small></span></label>
          <label><input type="radio" name="tol" value="gen"><span>Mühendislik hassasiyeti<small>±0,05–0,1 mm · montaj, yedek parça</small></span></label>
          <label><input type="radio" name="tol" value="kaba"><span>Genel ölçü yeterli<small>±0,2 mm ve üstü · aksesuar, görsel model</small></span></label>
          <label><input type="radio" name="tol" value="?"><span>Emin değilim<small>öneriyi diğer cevaplar belirlesin</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="size">
        <legend><b>3</b> Parçalarınız genelde ne büyüklükte?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="size" value="s"><span>Küçük<small>avuç içi – 30 cm · dişli, valf</small></span></label>
          <label><input type="radio" name="size" value="m"><span>Orta<small>30 cm – 1 m · gövde, jant</small></span></label>
          <label><input type="radio" name="size" value="l"><span>Büyük<small>1 – 3 m · kalıp, kabin</small></span></label>
          <label><input type="radio" name="size" value="xl"><span>Çok büyük<small>3 m+ · araç, tekne, şasi</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="geo">
        <legend><b>4</b> Parçalarda en zor kısım hangisi?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="geo" value="detail"><span>İnce detay, derin delik<small>kanal, cep, diş, keskin kenar</small></span></label>
          <label><input type="radio" name="geo" value="free"><span>Geniş eğri yüzeyler<small>kaporta, kalıp yüzeyi, gövde</small></span></label>
          <label><input type="radio" name="geo" value="simple"><span>Belirgin bir zorluk yok<small>düz, açık hatlı parçalar</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="use">
        <legend><b>5</b> Nerede ve nasıl tarayacaksınız?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="use" value="one"><span>Atölyede, proje proje<small>her gün farklı parça</small></span></label>
          <label><input type="radio" name="use" value="field"><span>Sahada, müşteride<small>cihaz sık taşınacak</small></span></label>
          <label><input type="radio" name="use" value="serial"><span>Üretim hattında<small>aynı parça, her gün kontrol</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="marker">
        <legend><b>6</b> Parçaya referans marker (küçük yuvarlak etiket) yapıştırılabilir mi?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="marker" value="ok"><span>Evet, sorun değil<small>atölye parçası, kendi ürünümüz</small></span></label>
          <label><input type="radio" name="marker" value="pref"><span>Mümkünse hayır<small>hazırlık süresini kısaltmak istiyoruz</small></span></label>
          <label><input type="radio" name="marker" value="no"><span>Hayır, yapıştırılamaz<small>hassas yüzey, müşteri parçası, boyalı yüzey</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="exp">
        <legend><b>7</b> Ekibinizin 3D tarama deneyimi var mı?</legend>
        <div class="rgx-opts">
          <label><input type="radio" name="exp" value="new"><span>Yeni başlıyoruz<small>ilk tarayıcımız olacak</small></span></label>
          <label><input type="radio" name="exp" value="pro"><span>Deneyimliyiz<small>daha önce tarayıcı kullandık</small></span></label>
        </div>
      </fieldset>
      <fieldset class="rgx-q" data-q="sector">
        <legend><b>8</b> Hangi sektörlerde çalışıyorsunuz? <em>birden fazla seçebilirsiniz</em></legend>
        <div class="rgx-opts rgx-chips">
          <label><input type="checkbox" name="sector" value="oto"><span>Otomotiv</span></label>
          <label><input type="checkbox" name="sector" value="kalip"><span>Kalıp</span></label>
          <label><input type="checkbox" name="sector" value="savunma"><span>Savunma</span></label>
          <label><input type="checkbox" name="sector" value="yedek"><span>Makine & yedek parça</span></label>
          <label><input type="checkbox" name="sector" value="rayli"><span>Raylı sistemler</span></label>
          <label><input type="checkbox" name="sector" value="medikal"><span>Medikal & dental</span></label>
          <label><input type="checkbox" name="sector" value="tarim"><span>Tarım & iş makineleri</span></label>
          <label><input type="checkbox" name="sector" value="marin"><span>Marin</span></label>
        </div>
      </fieldset>
      <div class="rgx-foot">
        <span class="rgx-progress" id="rgx-progress">0 / 7 soru</span>
        <button type="button" class="rgx-reset" id="rgx-reset">Sıfırla</button>
      </div>
    </form>

    <aside class="rgx-out" id="rgx-out" aria-live="polite">
      <div class="rgx-empty" id="rgx-empty">
        <div class="rgx-ring"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 16V8h8M32 8h8v8M40 32v8h-8M16 40H8v-8"/><circle cx="24" cy="24" r="7"/></svg></div>
        <p>Soruları yanıtladıkça öneri burada belirir. İlk sorudan sonra bile bir fikir verir.</p>
      </div>
      <div class="rgx-res" id="rgx-res" hidden>
        <p class="rgx-badge">Size en uygun</p>
        <a class="rgx-top" id="rgx-top" href="#">
          <div class="rgx-pic"><img id="rgx-img" alt=""></div>
          <div class="rgx-tb">
            <h3 id="rgx-name"></h3>
            <p class="rgx-kind" id="rgx-kind"></p>
            <div class="rgx-match"><i id="rgx-bar"></i></div>
            <p class="rgx-pct" id="rgx-pct"></p>
          </div>
        </a>
        <p class="rgx-sum" id="rgx-sum"></p>
        <ul class="rgx-why" id="rgx-why"></ul>
        <div class="rgx-cta">
          <a class="rgx-btn rgx-g" id="rgx-teklif" href="#">Fiyat teklifi al</a>
          <a class="rgx-btn" id="rgx-demo" href="#">Demo talep et</a>
        </div>
        <a class="rgx-cmpbtn" href="#karsilastir"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18M9 6v12M15 6v12"/></svg>Tüm cihazları teknik tabloda karşılaştırın</a>
        <p class="rgx-alt-h">Diğer seçenekler</p>
        <div class="rgx-alts" id="rgx-alts"></div>
        <p class="rgx-note" id="rgx-note"></p>
      </div>
    </aside>
  </div>
</div>
