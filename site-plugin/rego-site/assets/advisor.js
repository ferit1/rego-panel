(function(){
  var root=document.getElementById('rgx');if(!root)return;
  var HOME=(root.getAttribute('data-home')||'').replace(/\/$/,'');
  var IMG=window.RGX_IMG||{};
  /* Device facts: manufacturer's published specs (INSVISION 3D). */
  var D={
    alphascan:{n:'AlphaScan',k:'El tipi metroloji tarayıcı',acc:'0,020 mm',area:'650 × 550 mm',speed:'8,1 M ölçüm/sn',w:'—',mk:'Hayır',deep:'Evet · delik kenarı tanıma',
      when:'En ince detay ve delik kenarlarının otomatik tanınması gerektiğinde.'},
    betascan:{n:'BetaScan Elite S1',k:'Hafif, yüksek hızlı mavi lazer tarayıcı',acc:'0,020 mm',area:'650 × 550 mm',speed:'8,3 M ölçüm/sn',w:'1,15 kg',mk:'Hayır',deep:'Evet · 17 paralel ince çizgi',
      when:'Metroloji hassasiyetini hafif bir gövdede (1,15 kg) istediğinizde.'},
    apex:{n:'Apex 3D',k:'Markersız, hafif el tarayıcı',acc:'0,03 mm',area:'1000 × 800 mm (maks.)',speed:'6,5 M ölçüm/sn',w:'≈ 450 g',mk:'Evet',deep:'Evet',
      when:'Marker hazırlığı olmadan, en hafif cihazla hızlı başlamak istediğinizde.'},
    alphavista:{n:'AlphaVista',k:'Büyük parçalar için el tipi tarayıcı',acc:'0,073 mm',area:'2200 × 2200 mm',speed:'7,1 M ölçüm/sn',w:'1,38 kg',mk:'Hayır',deep:'—',
      when:'Çok büyük yüzeyleri hızla taramak ve modellemek önemliyse.'},
    vtrack:{n:'V-Track',k:'Optik izleyicili tarama sistemi',acc:'0,020 mm (tarayıcı) · 0,025 mm (izleyici)',area:'2600 × 2200 mm (izleyici)',speed:'7,1 M ölçüm/sn',w:'Karbon fiber gövde',mk:'Evet (izleyiciyle)',deep:'Evet',
      when:'Büyük parçada da metroloji hassasiyeti ve markersız çalışma gerekiyorsa.'},
    vprobe:{n:'V-Probe',k:'Kablosuz optik ölçüm probu (izleyiciyle)',acc:'0,025 mm (tekil nokta)',area:'10–37 m³ ölçüm hacmi (izleyiciyle)',speed:'Temaslı nokta ölçümü',w:'710 g (prob)',mk:'Evet',deep:'Evet · 555 mm prob boyu',
      when:'Derin delik, gizli nokta ve delik konumlarını temasla ölçmek gerektiğinde.'},
    autoscan:{n:'AlphaAutoScan-400',k:'Robotlu otomatik tarama sistemi',acc:'Takılan tarayıcıya bağlı',area:'919 mm robot yarıçapı · 50 kg tabla',speed:'Tek tıkla otomatik',w:'250 kg (sabit hücre)',mk:'—',deep:'—',
      when:'Aynı parçanın her gün, operatörden bağımsız kontrolü gerekiyorsa.'}
  };
  /* Fit scores (0–4) per answer; weights reflect how decisive each question is. */
  var S={
    goal:{kk:{alphascan:4,betascan:4,vtrack:3,autoscan:3,apex:2,alphavista:0,vprobe:3},tm:{apex:4,alphascan:3,betascan:3,vtrack:3,alphavista:2,autoscan:0,vprobe:0},ds:{apex:4,alphavista:3,betascan:2,alphascan:2,vtrack:2,autoscan:0,vprobe:0}},
    size:{s:{alphascan:4,betascan:4,apex:3,autoscan:2,vtrack:1,alphavista:0,vprobe:1},m:{apex:4,alphascan:3,betascan:3,vtrack:3,autoscan:3,alphavista:2,vprobe:2},l:{vtrack:4,alphavista:4,apex:1,alphascan:1,betascan:1,autoscan:0,vprobe:3},xl:{vtrack:4,alphavista:4,apex:0,alphascan:0,betascan:0,autoscan:0,vprobe:3}},
    geo:{detail:{alphascan:4,betascan:4,apex:3,vtrack:3,autoscan:2,alphavista:0,vprobe:4},free:{alphavista:4,vtrack:3,apex:3,alphascan:1,betascan:1,autoscan:1,vprobe:0},simple:{apex:3,betascan:3,alphascan:3,vtrack:2,alphavista:2,autoscan:2,vprobe:1}},
    tol:{met:{alphascan:4,betascan:4,vtrack:4,autoscan:3,apex:3,alphavista:0,vprobe:4},gen:{apex:4,alphascan:3,betascan:3,vtrack:3,alphavista:3,autoscan:3,vprobe:2},kaba:{apex:4,alphavista:4,betascan:2,alphascan:2,vtrack:2,autoscan:1,vprobe:0}},
    marker:{ok:{alphascan:3,betascan:3,apex:3,alphavista:3,vtrack:3,autoscan:3,vprobe:2},pref:{apex:4,vtrack:4,alphascan:2,betascan:2,alphavista:2,autoscan:3,vprobe:2},no:{apex:4,vtrack:4,autoscan:2,alphascan:0,betascan:0,alphavista:0,vprobe:2}},
    exp:{new:{apex:4,betascan:3,alphascan:3,alphavista:3,autoscan:3,vtrack:2,vprobe:1},pro:{alphascan:3,betascan:3,apex:3,alphavista:3,vtrack:3,autoscan:3,vprobe:3}},
    use:{one:{apex:3,alphascan:3,betascan:3,vtrack:3,alphavista:3,autoscan:0,vprobe:2},field:{apex:4,betascan:3,alphavista:3,alphascan:2,vtrack:1,autoscan:0,vprobe:2},serial:{autoscan:4,vtrack:1,alphascan:1,betascan:1,apex:0,alphavista:0,vprobe:1}}
  };
  var W={goal:1.3,tol:1.2,size:1.5,geo:1,use:1.2,marker:1.1,exp:.5},MAX=4,QS=['goal','tol','size','geo','use','marker','exp'];
  var SEC={ // small nudges + wording per sector
    oto:{t:'otomotivde',b:{alphavista:2,vtrack:2,apex:1}},kalip:{t:'kalıp işlerinde',b:{alphascan:2,betascan:2,vtrack:1}},savunma:{t:'savunma projelerinde',b:{vtrack:2,alphascan:1}},
    yedek:{t:'yedek parça ve makine imalatında',b:{betascan:2,alphascan:1,apex:1}},rayli:{t:'raylı sistemlerde',b:{vtrack:2,alphavista:2}},medikal:{t:'medikal ve dental uygulamalarda',b:{alphascan:2,betascan:2}},
    tarim:{t:'tarım ve iş makinelerinde',b:{alphavista:2,vtrack:2}},marin:{t:'marin sektöründe',b:{alphavista:2,vtrack:2}}
  };
  var T={goal:{kk:'kalite kontrol',tm:'tersine mühendislik',ds:'ölçü alma ve tasarım'},size:{s:'küçük',m:'orta boy',l:'büyük',xl:'çok büyük'},geo:{detail:'ince detaylı',free:'geniş eğri yüzeyli',simple:'sade'},use:{one:'atölyede',field:'sahada',serial:'üretim hattında'},tol:{met:'±0,03 mm ve altı',gen:'±0,05–0,1 mm',kaba:'±0,2 mm ve üstü'}};
  var form=document.getElementById('rgx-form'),$=function(id){return document.getElementById(id)};
  function url(k){return HOME+'/cihazlar/'+k+'/'}
  function req(t,k){return HOME+'/iletisim/?talep='+t+'&cihaz='+encodeURIComponent(D[k].n)}
  function answers(){var a={};a.secs=[].map.call(form.querySelectorAll('input[name="sector"]:checked'),function(c){return c.value});a.sector=a.secs[0]||'';QS.forEach(function(q){var c=form.querySelector('input[name="'+q+'"]:checked');if(c)a[q]=c.value});a.nomarker=a.marker==='no';return a}

  /* Reasons: the spec that answers each need, for the chosen device. */
  function reasons(k,a){
    var r=[],d=D[k];
    var big=a.size==='l'||a.size==='xl',small=a.size==='s',tight=a.tol==='met';
    var R={
      alphascan:function(){
        if(tight&&a.goal!=='kk')r.push('0,020 mm hassasiyet, istediğiniz ±0,03 mm altı toleransta güvenli pay bırakır.');
        if(a.goal==='kk')r.push('0,020 mm hassasiyet ve 0,01 mm çözünürlük: CAD karşılaştırması ve ölçüm raporu için metroloji sınıfı veri.');
        if(a.goal==='tm')r.push('0,020 mm hassasiyetle tasarım niyetini doğru yakalarsınız; parametrik modelde payınız kalır.');
        if(a.geo==='detail')r.push('Tek mavi ışınla derin delik taraması; Elite S1 delik ve kesik kenarları otomatik tanır.');
        if(small||a.size==='m')r.push('650 × 550 mm tarama alanı bu boyuttaki parçalarda yüksek nokta yoğunluğu verir.');
        if(a.use==='one')r.push('Gerçek zamanlı mesh: taramayı ekranda canlı görür, eksik bölgeyi anında tamamlarsınız.');
      },
      betascan:function(){
        if(a.goal==='kk')r.push('0,020 mm hassasiyet: ölçüm raporu ve sapma haritası için güvenilir veri.');
        if(tight&&a.goal!=='kk')r.push('0,020 mm hassasiyet, ±0,03 mm altı toleransta güvenli pay bırakır.');
        if(a.goal==='tm')r.push('0,020 mm hassasiyet ve 8,3 M ölçüm/sn: hassas ve hızlı veri toplama.');
        if(a.geo==='detail')r.push('17 paralel mavi lazerle ince detay, tek çizgiyle derin delik taraması.');
        if(a.use==='field')r.push('1,15 kg ağırlık ve kompakt gövde: sahada uzun süre rahat kullanılır.');
        if(small||a.size==='m')r.push('650 × 550 mm tarama alanı küçük ve orta parçalara uygun.');
      },
      apex:function(){
        r.push(a.marker==='no'?'Markersız tarama: parçaya hiçbir şey yapıştırmadan çalışır, hassas yüzeyler zarar görmez.':'Markersız tarama: parçaya hedef yapıştırma ve sökme süresi yok.');
        if(a.exp==='new')r.push('Marker hazırlığı gerektirmediği için yeni başlayan ekipler en hızlı alışan cihaz.');
        if(a.tol==='kaba'||a.tol==='gen')r.push('0,03 mm hassasiyet, '+T.tol[a.tol]+' toleransınız için fazlasıyla yeterli.');
        if(a.use==='field')r.push('Yaklaşık 450 g: listedeki en hafif el tarayıcısı, sahada taşıması en kolay olanı.');
        if(a.goal==='tm')r.push('0,03 mm hassasiyet: tersine mühendislikte hız ile doğruluk arasında en iyi denge.');
        if(a.goal==='ds')r.push('0,03 mm hassasiyet, tasarım ve ölçü alma için fazlasıyla yeterli.');
        if(a.size==='m')r.push('1000 × 800 mm’ye kadar tarama alanıyla orta boy parçalar hızlı biter.');
        if(a.geo==='detail')r.push('17 paralel çizgiyle ince detay, tek çizgiyle derin delik taraması.');
      },
      alphavista:function(){
        if(big)r.push('2200 × 2200 mm’ye kadar tarama alanı: büyük yüzeyleri birkaç geçişte toplar.');
        if(a.size==='xl')r.push('Üç çalışma mesafesi (2,5 m’ye kadar) ile araç ve tekne boyutunda parçalar.');
        if(a.geo==='free')r.push('50 mavi lazer ve geniş alan: kaporta ve serbest formlu yüzeylerde çok hızlı.');
        if(a.goal==='ds'||a.tol==='kaba')r.push('0,073 mm hassasiyet büyük parçalarda tasarım ve modelleme için yeterli.');
      },
      vtrack:function(){
        if(big)r.push('Optik izleyiciyle 2600 × 2200 mm tarama alanı; önerilen parça boyutu 10–8000 mm.');
        if(a.goal==='kk'||tight)r.push('Büyük parçada bile 0,025 mm izleyici hassasiyeti: ölçüm raporu güvenilir kalır.');
        if(a.size==='xl')r.push('Fotogrametriyle hacimsel hassasiyet 0,044 mm + 0,012 mm/m.');
        if(a.marker==='no'||a.marker==='pref'||big)r.push('İzleyiciyle markersız ve kablosuz çalışma: büyük parçada hazırlık süresi düşer.');
        if(a.geo==='detail')r.push('Tarayıcıda hassas tarama ve derin delik modları da var.');
      },
      vprobe:function(){
        r.push('Temaslı ölçüm: tarayıcının göremediği derin delik ve gizli noktaları 555 mm’ye varan probla ölçer.');
        if(a.goal==='kk'||tight)r.push('Tekil nokta ölçümünde 0,025 mm tekrarlanabilirlik: delik konumu, düzlemsellik ve paralellik kontrolü için.');
        if(big)r.push('İzleyiciyle 37 m³’e kadar ölçüm hacmi; istasyon değişimi için birkaç marker yeterli.');
        if(a.use==='field')r.push('Kablosuz ve 710 g: parçanın bulunduğu yerde, kablo olmadan ölçüm.');
        r.push('Yüzeyi tarayan V-Track ile birlikte kullanıldığında tarama ve temaslı ölçüm tek sistemde birleşir.');
      },
      autoscan:function(){
        r.push('Tek tıkla tarama ve otomatik raporlama: seri kontrol için tasarlandı.');
        r.push('7 eksenli işbirlikçi robot ve 50 kg döner tabla; sonuçlar operatörden bağımsız tekrarlanır.');
        r.push('MES ve üçüncü taraf veri tabanlarıyla entegrasyon desteği.');
      }
    };
    R[k]();
    if(!r.length)r.push(d.k+': '+d.acc+' hassasiyet, '+d.area+' tarama alanı.');
    // honest warnings
    var w=[];
    if(tight&&k==='alphavista')w.push('0,073 mm hassasiyet ±0,03 mm altı toleransa yetmez; dar tolerans için AlphaScan, BetaScan veya V-Track seçin.');
    if(tight&&k==='apex')w.push('0,03 mm hassasiyet ±0,03 mm sınırında kalır; en dar toleranslarda 0,020 mm’lik cihazlar daha güvenli.');
    if(a.goal==='kk'&&(k==='apex'||k==='alphavista'))w.push('Kalite kontrol için 0,020 mm’lik AlphaScan, BetaScan veya büyük parçada V-Track daha güvenli seçimdir.');
    if(a.nomarker&&['alphascan','betascan','alphavista'].indexOf(k)>-1)w.push('Bu cihaz referans marker ile çalışır. Marker yapıştıramıyorsanız Apex 3D veya V-Track’e bakın.');
    if(big&&['alphascan','betascan','apex'].indexOf(k)>-1)w.push('Büyük parçada çok sayıda markerla birleştirme gerekir; tarama süresi uzar.');
    if(k==='vprobe'&&(a.goal==='tm'||a.goal==='ds'))w.push('V-Probe yüzey taramaz, noktaları temasla ölçer. Tersine mühendislik ve tasarım için bir tarayıcıyla (ör. V-Track) birlikte düşünün.');
    if(k==='vprobe')w.push('Optik izleyiciyle birlikte çalışır; izleyici ayrıca gereklidir.');
    if(a.use==='field'&&k==='autoscan')w.push('Sabit robot hücresidir (250 kg), sahaya taşınmaz.');
    if(a.exp==='new'&&r.length<3)r.push('Teslimde kurulumu yapıyor, ekibinize kullanım eğitimi veriyoruz.');
    return {r:r.slice(0,3),w:w.slice(0,1)};
  }

  function render(){
    var a=answers(),qs=QS.filter(function(q){return a[q]}),sc=qs.filter(function(q){return S[q]&&S[q][a[q]]}),NQ=QS.length;
    [].forEach.call(form.querySelectorAll('.rgx-q'),function(f){f.classList.toggle('done',!!a[f.dataset.q])});
    $('rgx-progress').textContent=qs.length+' / '+NQ+' soru';
    if(!qs.length){$('rgx-empty').hidden=false;$('rgx-res').hidden=true;table(null);return}
    var max=0;sc.forEach(function(q){max+=W[q]*MAX});if(!max)max=1;
    var list=Object.keys(D).map(function(k){
      var s=0;sc.forEach(function(q){s+=W[q]*(S[q][a[q]][k]||0)});
      a.secs.forEach(function(x){if(SEC[x]&&SEC[x].b[k])s+=SEC[x].b[k]*.6/Math.max(1,a.secs.length*.7)});
      if(a.marker==='no'&&['alphascan','betascan','alphavista'].indexOf(k)>-1)s-=2;
      if(a.tol==='met'&&k==='alphavista')s-=2;
      if(a.use==='serial'&&k==='autoscan')s+=5;
      return {k:k,s:s,p:Math.max(5,Math.round(Math.min(1,s/max)*100))};
    }).sort(function(x,y){return y.s-x.s});
    var top=list[0],d=D[top.k],rs=reasons(top.k,a);
    $('rgx-empty').hidden=true;$('rgx-res').hidden=false;
    $('rgx-top').href=url(top.k);$('rgx-img').src=IMG[top.k]||'';$('rgx-img').alt=d.n;$('rgx-name').textContent=d.n;$('rgx-kind').textContent=d.k;
    $('rgx-bar').style.width=top.p+'%';
    $('rgx-pct').textContent=(top.p>=80?'Çok uygun':top.p>=60?'Uygun':'Kısmen uygun')+' · %'+top.p+(qs.length<NQ?' · '+(NQ-qs.length)+' soru daha netleştirir':'');
    // personal summary
    var who=[];if(a.size)who.push(T.size[a.size]);if(a.geo&&a.geo!=='simple')who.push(T.geo[a.geo]);
    var NM={oto:'otomotiv',kalip:'kalıp',savunma:'savunma',yedek:'makine ve yedek parça',rayli:'raylı sistemler',medikal:'medikal',tarim:'tarım ve iş makineleri',marin:'marin'};
    var st=a.secs.length===1?SEC[a.secs[0]].t:a.secs.length>1?a.secs.map(function(x){return NM[x]}).join(', ').replace(/, ([^,]*)$/,' ve $1')+' alanlarında':'';
    var sum=(st?st+' ':'')+(a.goal?'<b>'+T.goal[a.goal]+'</b> için ':'')+(who.length?who.join(', ')+' parçaları ':'parçalarınızı ')+(a.use?T.use[a.use]+' ':'')+'tarayacaksınız. ';
    sum=sum.replace(/^(<b>)?(.)/,function(m,b,c){return (b||'')+c.toLocaleUpperCase('tr-TR')});
    var ex=[];if(a.tol&&T.tol[a.tol])ex.push(T.tol[a.tol]+' tolerans');if(a.marker==='no')ex.push('marker kullanmadan');else if(a.marker==='pref')ex.push('mümkünse markersız');
    if(ex.length)sum=sum.replace(/tarayacaksınız\. $/,'tarayacaksınız; '+ex.join(', ')+' istiyorsunuz. ');
    sum+='Bu ihtiyaçta <b>'+d.n+'</b> öne çıkıyor.';
    $('rgx-sum').innerHTML=sum;
    $('rgx-why').innerHTML=rs.r.map(function(t){return '<li>'+t+'</li>'}).join('')+rs.w.map(function(t){return '<li class="warn">'+t+'</li>'}).join('');
    $('rgx-teklif').href=req('teklif',top.k);$('rgx-demo').href=req('demo',top.k);
    $('rgx-alts').innerHTML=list.slice(1,3).map(function(x){return '<a class="rgx-alt" href="'+url(x.k)+'"><div class="rgx-pic"><img src="'+(IMG[x.k]||'')+'" alt=""></div><div><b>'+D[x.k].n+' <small>· %'+x.p+'</small></b><em>'+D[x.k].when+'</em></div></a>'}).join('');
    var note=a.use==='serial'?'Seri kontrol hücresinin kurulumunu parçanıza göre planlıyoruz; demo için parçanızı gönderebilirsiniz.':'Karar vermeden önce kendi parçanızla demo yapalım ya da parçanızı biz tarayalım: <a href="'+HOME+'/3d-tarama/">3D tarama hizmeti</a>.';
    $('rgx-note').innerHTML=note;
    table(top.k);
  }
  var ROWS=[['Tür','k'],['Hassasiyet','acc'],['Tarama alanı','area'],['Ölçüm hızı','speed'],['Ağırlık','w'],['Markersız','mk'],['Derin delik','deep'],['En uygun olduğu durum','when']];
  function table(hl){
    var st=document.querySelector('#karsilastir table');
    if(st)[].forEach.call(st.querySelectorAll('[data-k]'),function(c){c.classList.toggle('hl',c.getAttribute('data-k')===hl)});
    if(!$('rgx-table'))return;
    var ks=Object.keys(D);
    var h='<thead><tr><th></th>'+ks.map(function(k){return '<th'+(k===hl?' class="hl"':'')+'><a href="'+url(k)+'">'+D[k].n+'</a></th>'}).join('')+'</tr></thead><tbody>';
    ROWS.forEach(function(r){h+='<tr><th>'+r[0]+'</th>'+ks.map(function(k){return '<td'+(k===hl?' class="hl"':'')+'>'+D[k][r[1]]+'</td>'}).join('')+'</tr>'});
    $('rgx-table').innerHTML=h+'</tbody>';
  }
  var jumped=false;
  form.addEventListener('change',function(e){render();
    var a=answers();if(!jumped&&QS.every(function(q){return a[q]})&&window.matchMedia('(max-width:900px)').matches&&e.target.name!=='sector'){jumped=true;setTimeout(function(){$('rgx-out').scrollIntoView({behavior:'smooth',block:'start'})},250)}});
  $('rgx-reset').addEventListener('click',function(){form.reset();render()});
  render();
})();
