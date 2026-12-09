/* Rego Technology – site behaviour for the WordPress / Elementor build */
(function(){
  var D=document,W=window,body=D.body;
  var EDIT=body.classList.contains('elementor-editor-active')||/[?&]elementor-preview=/.test(location.search);
  var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ARW='<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 8h11M9 4l4 4-4 4"/></svg>';
  var CFG=window.REGO||{};
  /* English pages (/en/…): the page itself is translated on the server; the texts written here by script follow the language too */
  var EN=/^en/i.test(D.documentElement.lang||'');
  var TX={'Detayları gör':'See details','Menüyü kapat':'Close menu','Menüyü aç':'Open menu','Videoları oynat':'Play videos','Videoları durdur':'Pause videos','Görsel':'Image','Kapat':'Close','Önceki görsel':'Previous image','Sonraki görsel':'Next image',
    'Jant':'Wheel rim','Krank mili':'Crankshaft','Düz dişli':'Spur gear','Kompresör çarkı':'Compressor wheel','Kaynak boyunlu flanş':'Weld neck flange','Motor bloğu':'Engine block','Fan pervanesi':'Fan propeller','Vana gövdesi':'Valve body','Redüktör gövdesi':'Gearbox housing','Salyangoz pompa gövdesi':'Volute pump casing','Biyel kolu':'Connecting rod','Konik dişli':'Bevel gear',
    '3D Tarama':'3D Scanning','Tersine Mühendislik':'Reverse Engineering','Kalite Kontrol':'Quality Control','Eğitim & Danışmanlık':'Training & Consulting','Fiyat Teklifi':'Price Quote','Cihaz Satışı':'Scanner Sales','Cihaz Demosu':'Scanner Demo','Diğer':'Other','Firma':'Company',
    'Devam etmek için KVKK Aydınlatma Metni onay kutusunu işaretleyin.':'Please tick the Privacy Notice (KVKK) box to continue.','Ad soyad ve geçerli bir e-posta adresi girin.':'Please enter your full name and a valid e-mail address.',
    'Lütfen “Ben robot değilim” kutusunu işaretleyin.':'Please tick the “I\'m not a robot” box.','Form şu anda gönderilemiyor, lütfen bizi telefonla arayın.':'The form cannot be sent right now, please call us.','Gönderiliyor…':'Sending…',
    'Teşekkürler, mesajınız bize ulaştı. En kısa sürede dönüş yapacağız.':'Thank you, we have received your message. We will get back to you as soon as possible.','Mesaj gönderilemedi. Lütfen tekrar deneyin ya da bizi arayın.':'The message could not be sent. Please try again or call us.',
    'Mesaj gönderilemedi. Lütfen bizi arayın: 0850 242 42 63':'The message could not be sent. Please call us: +90 850 242 42 63','Teşekkürler.':'Thank you.',
    'Çok fazla deneme yaptınız. Lütfen birkaç dakika sonra tekrar deneyin ya da bizi arayın.':'Too many attempts. Please try again in a few minutes or call us.',
    'Doğrulama şu anda yapılamadı. Lütfen tekrar deneyin ya da bizi arayın: 0850 242 42 63':'Verification could not be completed right now. Please try again or call us: +90 850 242 42 63',
    'Doğrulama başarısız oldu. “Ben robot değilim” kutusunu yeniden işaretleyip tekrar gönderin.':'Verification failed. Please tick the “I\'m not a robot” box again and resend.'};
  function L(t){return EN&&TX[t]||t}
  /* English form labels are sent with their Turkish names, so the panel and e-mails stay the same */
  var LBL={'Full name':'Ad soyad','Phone':'Telefon','E-mail':'E-posta','Company':'Firma','Service':'Hizmet','Your project':'Projeniz','Message':'Mesaj'};
  var MOB=window.matchMedia('(max-width:760px), (pointer:coarse)').matches;
  function $$(s,r){return [].slice.call((r||D).querySelectorAll(s))}
  function $(s,r){return (r||D).querySelector(s)}

  /* ---------- decorations (never inside the Elementor editor, so they are not saved) ---------- */
  if(!EDIT){
    // rolling button labels
    $$('.btn .elementor-button-text, .arrow-link .elementor-button-text, button.btn, a.btn:not(.elementor-button)').forEach(function(el){
      if(el.querySelector('.roll'))return;var t=el.textContent.trim();if(!t)return;
      if(el.tagName==='BUTTON'||el.tagName==='A'){var tn=[].slice.call(el.childNodes).filter(function(n){return n.nodeType===3&&n.textContent.trim()})[0];if(!tn)return;var r=D.createElement('span');r.className='roll';r.innerHTML='<span></span><span></span>';r.children[0].textContent=r.children[1].textContent=tn.textContent.trim();el.replaceChild(r,tn);return}
      el.innerHTML='<span class="roll"><span></span><span></span></span>';el.querySelectorAll('.roll span').forEach(function(s){s.textContent=t});
    });
    // arrow boxes
    $$('.arrow-link').forEach(function(a){var host=a.classList.contains('elementor-widget')?a.querySelector('.elementor-button'):a;if(!host||host.querySelector('.ar'))return;var s=D.createElement('span');s.className='ar';s.innerHTML=ARW+ARW;host.appendChild(s)});
    $$('a.card .cb').forEach(function(cb){if(cb.querySelector('.card-go'))return;var s=D.createElement('span');s.className='card-go';s.innerHTML=L('Detayları gör')+' <span class="ar">'+ARW+ARW+'</span>';cb.appendChild(s)});
    $$('.has-arrow .elementor-button').forEach(function(a){if(a.querySelector('svg'))return;a.insertAdjacentHTML('beforeend',ARW)});
  }

  /* ---------- word motion on headings ---------- */
  function split(el,mode){
    if(!el||el.dataset.split)return;el.dataset.split='1';var n=0;
    (function walk(node){
      [].slice.call(node.childNodes).forEach(function(c){
        if(c.nodeType===3){
          var parts=c.textContent.split(/(\s+)/),f=D.createDocumentFragment();
          parts.forEach(function(p){if(!p)return;if(/^\s+$/.test(p)){f.appendChild(D.createTextNode(p));return}
            var w=D.createElement('span');w.className='w';var i=D.createElement('i');i.textContent=p;i.style.setProperty('--i',n++);w.appendChild(i);f.appendChild(w)});
          c.parentNode.replaceChild(f,c);
        }else if(c.nodeType===1&&c.tagName!=='BR'&&!c.classList.contains('hp-rot')&&!c.classList.contains('sr-only'))walk(c);
      });
    })(el);
    el.classList.add('split',mode);
  }
  window.REGO_SPLIT=split;
  if(!reduce&&!EDIT){
    $$('.sp-hero .display.elementor-widget-heading, .bl-hero h1.display').forEach(function(e){split(e,'load')});
    $$('.h2.elementor-widget-heading, .mid .elementor-widget-heading, .final .display.elementor-widget-heading, .vsec>.rv .h2').forEach(function(e){split(e,'scroll')});
  }

  /* ---------- navigation ---------- */
  var nav=D.getElementById('nav');
  if(nav){
    var bg=nav.querySelector('.burger'),ddb=nav.querySelector('.nv-dd'),ht=null;
    function mega(o){nav.classList.toggle('mega-open',o);if(ddb)ddb.setAttribute('aria-expanded',o)}
    var hov=window.matchMedia('(hover:hover)').matches;
    var tbs=nav.querySelectorAll('.nv-tab'),pns=nav.querySelectorAll('.nv-pane');
    function sekme(i){[].forEach.call(tbs,function(x,j){x.classList.toggle('on',j===i);x.setAttribute('aria-selected',j===i);if(pns[j])pns[j].classList.toggle('on',j===i)})}
    [].forEach.call(tbs,function(t,i){t.addEventListener('mouseenter',function(){sekme(i)});t.addEventListener('click',function(e){e.stopPropagation();sekme(i)})});
    function ac(i){return function(){clearTimeout(ht);if(i!=null)sekme(i);mega(true)}}
    function kapat(){ht=setTimeout(function(){mega(false)},180)}
    if(ddb){
      ddb.addEventListener('click',function(e){e.stopPropagation();sekme(0);mega(hov?true:!nav.classList.contains('mega-open'))});
      if(hov){ddb.addEventListener('mouseenter',ac(0));ddb.addEventListener('mouseleave',kapat);var mg=nav.querySelector('.nv-mega');if(mg){mg.addEventListener('mouseenter',ac(null));mg.addEventListener('mouseleave',kapat)}}
    }
    // "Cihazlar" in the top bar: hovering opens the same menu on the scanner tab (clicking still goes to /cihazlar/).
    if(hov){[].forEach.call(nav.querySelectorAll('.nv-lnk'),function(a){if(!/\/(cihazlar|3d-scanners)\/?$/.test(a.getAttribute('href')||'')||a.classList.contains('nv-dd'))return;a.setAttribute('aria-haspopup','true');a.addEventListener('mouseenter',ac(1));a.addEventListener('mouseleave',kapat)})}
    D.addEventListener('click',function(e){if(!nav.contains(e.target))mega(false)});
    D.addEventListener('keydown',function(e){if(e.key==='Escape')mega(false)});
    if(bg)bg.addEventListener('click',function(){var o=nav.classList.toggle('open');bg.setAttribute('aria-expanded',o);bg.setAttribute('aria-label',L(o?'Menüyü kapat':'Menüyü aç'))});
    nav.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){nav.classList.remove('open');if(bg)bg.setAttribute('aria-expanded',false);mega(false)})});
    // active item from the current URL
    var path=location.pathname.replace(/\/+$/,'/')||'/';
    var SV=['/3d-tarama/','/tersine-muhendislik/','/kalite-kontrol/','/egitim-danismanlik/','/3d-scanning/','/reverse-engineering/','/quality-control/','/training-consulting/'];
    function rel(h){try{var u=new URL(h,location.href);return u.origin===location.origin?u.pathname.replace(/\/+$/,'/'):null}catch(e){return null}}
    var home=(CFG.home||'/').replace(/\/+$/,'/');
    function under(p,base){return p.indexOf(base)===0}
    var isPost=body.classList.contains('single-post')||body.classList.contains('blog')||body.classList.contains('category')||body.classList.contains('archive');
    nav.querySelectorAll('.nv-lnk').forEach(function(a){
      var on=false;
      if(a.classList.contains('nv-dd'))on=SV.some(function(s){return path===home.replace(/\/$/,'')+s||path.slice(-s.length)===s});
      else{var p=rel(a.getAttribute('href'));if(p&&p!==home&&p!=='/en/'&&p.indexOf('#')<0){on=under(path,p)||(isPost&&/\/blog\/$/.test(p))}}
      a.classList.toggle('is-active',on);
    });
    nav.querySelectorAll('.nv-mob a').forEach(function(a){var p=rel(a.getAttribute('href'));a.classList.toggle('is-active',!!p&&p===path&&p!==home&&p!=='/en/')});
  }

  /* ---------- hero: rotating service name ---------- */
  (function(){var el=$('[data-rot]');if(!el||reduce)return;var ws=el.children,k=0;setInterval(function(){if(D.hidden)return;ws[k].classList.remove('on');k=(k+1)%ws.length;ws[k].classList.add('on')},3200)})();

  /* ---------- hero point cloud ---------- */
  // 22 point cloud: machine parts that morph into one another
  [].forEach.call(D.querySelectorAll('[data-cloud]'),function(cv){
    var ctx=cv.getContext('2d'),W,H,dpr=Math.min(MOB?1.5:2,window.devicePixelRatio||1),a=.6,vis=true,N=(MOB?2600:6500),TAU=Math.PI*2;
    var ptsEl=(cv.closest('.cw')||cv.parentNode).querySelector('[data-pts]'),pctEl=(cv.closest('.cw')||cv.parentNode).querySelector('[data-pct]'),barEl=(cv.closest('.cw')||cv.parentNode).querySelector('[data-bar]'),lbl=(cv.closest('.cw')||cv.parentNode).querySelector('[data-part]'),dots=(cv.closest('.cw')||cv.parentNode).querySelectorAll('[data-dots] i');
    var pal=[[43,89,195],[41,163,214],[63,191,149],[227,211,74],[224,112,58],[210,59,59]],CS=[];
    for(var q=0;q<48;q++){var t=q/47*(pal.length-1),i0=Math.min(pal.length-2,Math.floor(t)),f=t-i0,A=pal[i0],C=pal[i0+1];CS.push('rgb('+Math.round(A[0]+(C[0]-A[0])*f)+','+Math.round(A[1]+(C[1]-A[1])*f)+','+Math.round(A[2]+(C[2]-A[2])*f)+')')}
    var R=Math.random;
    function dev(x,y,z,k){return .5+.28*Math.sin(2.3*x+k)+.18*Math.cos(3.1*z+4*y+k*.7)}
    function fill(list,k){var out=new Float32Array(N*4);for(var i=0;i<N;i++){var p=list[Math.floor(R()*list.length)];out[i*4]=p[0];out[i*4+1]=p[1];out[i*4+2]=p[2];out[i*4+3]=Math.max(0,Math.min(.999,dev(p[0],p[1],p[2],k)))}return out}
    function cylY(L,r,y0,y1,n,cx,cz){for(var i=0;i<n;i++){var u=R()*TAU;L.push([(cx||0)+r*Math.cos(u),y0+R()*(y1-y0),(cz||0)+r*Math.sin(u)])}}
    function cylZ(L,r,z0,z1,n,cx,cy){for(var i=0;i<n;i++){var u=R()*TAU;L.push([(cx||0)+r*Math.cos(u),(cy||0)+r*Math.sin(u),z0+R()*(z1-z0)])}}
    function annY(L,ri,ro,y,n,cx,cz){for(var i=0;i<n;i++){var u=R()*TAU,p=Math.sqrt(ri*ri+R()*(ro*ro-ri*ri));L.push([(cx||0)+p*Math.cos(u),y,(cz||0)+p*Math.sin(u)])}}
    function annZ(L,ri,ro,z,n,cx,cy){for(var i=0;i<n;i++){var u=R()*TAU,p=Math.sqrt(ri*ri+R()*(ro*ro-ri*ri));L.push([(cx||0)+p*Math.cos(u),(cy||0)+p*Math.sin(u),z])}}
    var SH=[];
    // Jant
    SH.push(['Jant',.9,function(){var L=[],i,u,v;for(i=0;i<2600;i++){u=R()*TAU;v=R()*TAU;var rr=1+.16*Math.cos(v);L.push([rr*Math.cos(u),.26*Math.sin(v),rr*Math.sin(u)])}
      for(i=0;i<1400;i++){u=R()*TAU;L.push([.86*Math.cos(u),(R()-.5)*.5,.86*Math.sin(u)])}
      for(var s=0;s<5;s++){var b=s*TAU/5;for(i=0;i<420;i++){var t=.22+R()*.66,ang=b+(R()-.5)*.16*(1.1-t)+t*.25;L.push([t*Math.cos(ang),(R()-.5)*.12,t*Math.sin(ang)])}}
      for(i=0;i<500;i++){u=R()*TAU;var q=Math.sqrt(R())*.22;L.push([q*Math.cos(u),(R()-.5)*.18,q*Math.sin(u)])}return L},0.45]);
    // Düz dişli
    SH.push(['Düz dişli',.95,function(){var L=[],Z=20,th=.13;
      function rad(u){var t=(u*Z/TAU)%1;if(t<.32)return 1;if(t<.5)return 1-(t-.32)/.18*.13;if(t<.82)return .87;return .87+(t-.82)/.18*.13}
      function hole(x,z){for(var h=0;h<5;h++){var b=h*TAU/5,cx=.56*Math.cos(b),cz=.56*Math.sin(b);if((x-cx)*(x-cx)+(z-cz)*(z-cz)<.016)return true}return false}
      var c=0;while(c<2200){var u=R()*TAU,p=Math.sqrt(.04+R()*(1-.04));if(p>rad(u)||hole(p*Math.cos(u),p*Math.sin(u)))continue;L.push([p*Math.cos(u),c<1700?th:-th,p*Math.sin(u)]);c++}
      for(var i=0;i<3400;i++){var u2=R()*TAU,r2=rad(u2);L.push([r2*Math.cos(u2),i<1600?th:(i<2400?-th:(R()*2-1)*th),r2*Math.sin(u2)])}
      cylY(L,.2,-.3,.3,300);annY(L,.2,.32,.3,250);cylY(L,.32,th,.3,250);cylY(L,.32,.3,.3,250);cylY(L,.2,.3,.3,250);
      for(var h=0;h<5;h++){var b=h*TAU/5;cylY(L,.126,th,th,140,.56*Math.cos(b),.56*Math.sin(b))}return L},0.4]);
    // Redüktör
    SH.push(['Redüktör gövdesi',.42,function(){var L=[],i,x0=-.75,x1=.75,y0=-.42,y1=.5,z0=-.42,z1=.42;
      function box(n,ax0,ax1,ay0,ay1,az0,az1){var A=[(ay1-ay0)*(az1-az0),(ax1-ax0)*(az1-az0),(ax1-ax0)*(ay1-ay0)],T=2*(A[0]+A[1]+A[2]);for(var k=0;k<n;k++){var r=R()*T,x=ax0+R()*(ax1-ax0),y=ay0+R()*(ay1-ay0),z=az0+R()*(az1-az0);if(r<2*A[0])x=r<A[0]?ax0:ax1;else if(r<2*A[0]+2*A[1])y=r<2*A[0]+A[1]?ay0:ay1;else z=r<T-A[2]?az0:az1;L.push([x,y,z])}}
      box(1800,x0,x1,y0,y1,z0,z1);
      function edge(n,a,b){for(var k=0;k<n;k++){var t=R();L.push([a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t,a[2]+(b[2]-a[2])*t])}}
      var X=[x0,x1],Y=[y0,y1],Zs=[z0,z1];X.forEach(function(x){Y.forEach(function(y){edge(150,[x,y,z0],[x,y,z1])})});X.forEach(function(x){Zs.forEach(function(z){edge(130,[x,y0,z],[x,y1,z])})});Y.forEach(function(y){Zs.forEach(function(z){edge(190,[x0,y,z],[x1,y,z])})});
      cylZ(L,.24,z1,z1,300,.35,.12);cylZ(L,.15,z1,z1,220,-.4,.25);
      box(500,-.95,-.75,-.42,-.34,-.5,.5);box(500,.75,.95,-.42,-.34,-.5,.5);
      cylZ(L,.24,z1,.55,420,.35,.12);annZ(L,.1,.24,.55,320,.35,.12);cylZ(L,.1,.55,.95,380,.35,.12);
      cylZ(L,.15,z1,.52,300,-.4,.25);annZ(L,.06,.15,.52,200,-.4,.25);cylZ(L,.06,.52,.85,260,-.4,.25);
      box(300,-.25,.25,y1,y1+.08,-.2,.2);return L},0.55]);
    // Flanş
    SH.push(['Kaynak boyunlu flanş',.85,function(){var L=[],th=.12;
      function hole(x,z){for(var h=0;h<8;h++){var b=h*TAU/8,cx=.78*Math.cos(b),cz=.78*Math.sin(b);if((x-cx)*(x-cx)+(z-cz)*(z-cz)<.0081)return true}return false}
      var c=0;while(c<1500){var u=R()*TAU,p=Math.sqrt(.12+R()*(1-.12));if(hole(p*Math.cos(u),p*Math.sin(u)))continue;L.push([p*Math.cos(u),c<1100?th:-th,p*Math.sin(u)]);c++}
      cylY(L,1,th,th,900);cylY(L,1,-th,-th,600);cylY(L,1,-th,th,400);
      for(var h=0;h<8;h++){var b=h*TAU/8;cylY(L,.09,th,th,110,.78*Math.cos(b),.78*Math.sin(b))}
      for(var i=0;i<1100;i++){var t=R(),u2=R()*TAU,r=.58-.2*t;L.push([r*Math.cos(u2),th+t*.6,r*Math.sin(u2)])}
      cylY(L,.58,th,th,400);cylY(L,.38,th+.6,th+.6,500);
      cylY(L,.34,th+.6,th+.6,400);annY(L,.34,.38,th+.6,150);return L},0.15]);
    // Fan pervanesi
    SH.push(['Fan pervanesi',.75,function(){var L=[],B=7;
      for(var b=0;b<B;b++){var base=b*TAU/B;for(var i=0;i<900;i++){var r=.24+R()*.76,s=i<220?1:(i<440?-1:R()*2-1);if(i>=440&&i<540)r=1;var w=.34*(1-.35*r);var ang=base+s*w+r*.35;L.push([r*Math.cos(ang),s*.22*(1.1-r*.4),r*Math.sin(ang)])}}
      cylY(L,.24,-.22,.22,700);annY(L,0,.24,.22,500);annY(L,0,.24,-.22,300);cylY(L,.08,-.45,-.22,250);annY(L,.24,.3,-.22,200);return L},0.35]);
    // Biyel kolu
    SH.push(['Biyel kolu',.9,function(){var L=[],th=.14,i;
      function ring(cx,ri,ro,n){annY(L,ri,ro,th,n*.35,cx,0);annY(L,ri,ro,-th,n*.35,cx,0);cylY(L,ro,-th,th,n*.18,cx,0);cylY(L,ri,-th,th,n*.12,cx,0)}
      ring(-.62,.22,.36,2600);ring(.72,.12,.2,1500);
      for(i=0;i<2200;i++){var x=-.3+R()*.86,hw=.12-.05*(x+.3)/.86,s=R();if(s<.5)L.push([x,R()<.5?th*.6:-th*.6,(R()*2-1)*hw]);else L.push([x,(R()*2-1)*th,R()<.5?hw:-hw])}return L},0.08]);
    function cylX(L,r,x0,x1,n,cy,cz){for(var i=0;i<n;i++){var u=R()*TAU;L.push([x0+R()*(x1-x0),(cy||0)+r*Math.cos(u),(cz||0)+r*Math.sin(u)])}}
    function annX(L,ri,ro,x,n,cy,cz){for(var i=0;i<n;i++){var u=R()*TAU,p=Math.sqrt(ri*ri+R()*(ro*ro-ri*ri));L.push([x,(cy||0)+p*Math.cos(u),(cz||0)+p*Math.sin(u)])}}
    // Krank mili
    SH.push(['Krank mili',.5,function(){var L=[],i,k,m=[-1,-.5,0,.5,1],pins=[[-.75,0],[-.25,Math.PI],[.25,Math.PI],[.75,0]];
      m.forEach(function(x){cylX(L,.1,x-.07,x+.07,260);annX(L,0,.1,x-.07,40);annX(L,0,.1,x+.07,40)});
      pins.forEach(function(p){var cy=.22*Math.cos(p[1]),cz=.22*Math.sin(p[1]);cylX(L,.09,p[0]-.07,p[0]+.07,240,cy,cz);
        [-1,1].forEach(function(sd){var wx=p[0]+sd*.1,c=0;while(c<520){var v=(R()*2-1)*.42,w=(R()*2-1)*.42,inn=((v-.22)*(v-.22)+w*w<.0196)||(v>0&&v<.22&&Math.abs(w)<.12)||(v<=0&&v*v+w*w<.1089);if(!inn)continue;var ca=Math.cos(p[1]),sa=Math.sin(p[1]);var yy=v*ca-w*sa,zz=v*sa+w*ca;L.push([wx+(R()<.5?-.03:.03),yy,zz]);c++}
          for(k=0;k<160;k++){var u=Math.PI/2+R()*Math.PI,ca2=Math.cos(p[1]),sa2=Math.sin(p[1]),v2=.33*Math.cos(u),w2=.33*Math.sin(u);L.push([wx+(R()*2-1)*.03,v2*ca2-w2*sa2,v2*sa2+w2*ca2])}})});
      cylX(L,.07,-1.35,-1.07,200);annX(L,.07,.18,-1.25,160);cylX(L,.18,-1.3,-1.2,160);annX(L,0,.27,1.1,320);cylX(L,.27,1.07,1.13,220);return L},.8]);
    // Salyangoz pompa gövdesi
    SH.push(['Salyangoz pompa gövdesi',.9,function(){var L=[],i;
      for(i=0;i<3600;i++){var u=R()*TAU,f=u/TAU,Rc=.42+.22*f,rt=.07+.15*f,v=R()*TAU,rr=Rc+rt*Math.cos(v);L.push([rr*Math.cos(u),rt*Math.sin(v)*.9,rr*Math.sin(u)])}
      cylZ(L,.22,-.05,.72,900,.64,0);annZ(L,.22,.34,.72,300,.64,0);cylZ(L,.34,.66,.72,200,.64,0);
      annY(L,0,.62,-.2,500);cylY(L,.62,-.2,-.12,200);cylY(L,.24,.12,.5,500);annY(L,.24,.36,.5,260);cylY(L,.36,.44,.5,160);return L},.85]);
    // Kompresör çarkı
    SH.push(['Kompresör çarkı',.75,function(){var L=[],i,B=12;
      function hub(y){var t=(.45-y)/.65;return .15+.75*t*t}
      for(i=0;i<1500;i++){var y=.45-R()*.65,u=R()*TAU,r=hub(y);L.push([r*Math.cos(u),y,r*Math.sin(u)])}
      annY(L,.06,.9,-.2,600);cylY(L,.9,-.26,-.2,300);annY(L,.06,.15,.45,80);
      for(var b=0;b<B;b++){var base=b*TAU/B,sp=b%2===1;for(i=0;i<(sp?260:420);i++){var t=sp?.42+R()*.58:R(),s=(i%5===0)?1:R(),y2=.45-.65*t,rh=hub(y2),rtp=Math.max(rh+.05,.45+.5*t),r2=rh+s*(rtp-rh),ang=base+1.3*(1-t)*(1-t)+.25*s*(1-t);L.push([r2*Math.cos(ang),y2+s*.05,r2*Math.sin(ang)])}}return L},.95]);
    // Motor bloğu
    SH.push(['Motor bloğu',.62,function(){var L=[],i,x0=-.92,x1=.92,y0=-.42,y1=.42,z0=-.4,z1=.4;
      function edge(n,a,b){for(var k=0;k<n;k++){var t=R();L.push([a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t,a[2]+(b[2]-a[2])*t])}}
      [x0,x1].forEach(function(x){[y0,y1].forEach(function(y){edge(110,[x,y,z0],[x,y,z1])});[z0,z1].forEach(function(z){edge(110,[x,y0,z],[x,y1,z])})});[y0,y1].forEach(function(y){[z0,z1].forEach(function(z){edge(220,[x0,y,z],[x1,y,z])})});
      var bores=[-.63,-.21,.21,.63];function inB(x,z){for(var k=0;k<4;k++){if((x-bores[k])*(x-bores[k])+z*z<.0324)return true}return false}
      var c=0;while(c<1300){var x=x0+R()*(x1-x0),z=z0+R()*(z1-z0);if(inB(x,z))continue;L.push([x,y1,z]);c++}
      bores.forEach(function(bx){cylY(L,.18,y1,y1,260,bx,0);cylY(L,.18,.0,y1,300,bx,0);[[-.11,.27],[.11,.27],[-.11,-.27],[.11,-.27]].forEach(function(o){cylY(L,.025,y1,y1,30,bx+o[0]*1.6,o[1]*1.1)})});
      for(i=0;i<1000;i++){var r=R(),x2=x0+R()*(x1-x0),y2=y0+R()*(y1-y0),z2=z0+R()*(z1-z0);if(r<.5)L.push([x2,y2,R()<.5?z0:z1]);else L.push([R()<.5?x0:x1,y2,z2])}
      cylX(L,.22,x0,x1,500,y0+.05,0);for(i=0;i<5;i++)annX(L,.22,.3,x0+i*(x1-x0)/4,70,y0+.05,0);return L},1]);
    // Vana gövdesi
    SH.push(['Vana gövdesi',.45,function(){var L=[],i;
      for(i=0;i<1500;i++){var u=R()*TAU,v=Math.acos(2*R()-1);L.push([.4*Math.sin(v)*Math.cos(u),.4*Math.cos(v),.4*Math.sin(v)*Math.sin(u)])}
      [-1,1].forEach(function(sd){cylX(L,.2,sd*.36,sd*.82,450);annX(L,.12,.36,sd*.82,330);annX(L,.12,.36,sd*.9,200);cylX(L,.36,sd*.82,sd*.9,220);cylX(L,.12,sd*.82,sd*.9,60);
        for(var h=0;h<4;h++){var a=h*TAU/4+Math.PI/4;annX(L,0,.035,sd*.9,20,.27*Math.cos(a),.27*Math.sin(a))}});
      cylY(L,.18,.32,.6,360);annY(L,.04,.27,.6,260);cylY(L,.27,.55,.6,140);cylY(L,.04,.6,.95,180);
      for(i=0;i<700;i++){var u2=R()*TAU,v2=R()*TAU,rr=.32+.03*Math.cos(v2);L.push([rr*Math.cos(u2),.95+.03*Math.sin(v2),rr*Math.sin(u2)])}
      for(var s2=0;s2<3;s2++){var a2=s2*TAU/3;for(i=0;i<70;i++){var t=R()*.32;L.push([t*Math.cos(a2),.95,t*Math.sin(a2)])}}return L},.7]);
    // Konik dişli
    SH.push(['Konik dişli',.7,function(){var L=[],Z=22,i;
      function rad(u){var t=(u*Z/TAU)%1;if(t<.32)return 1;if(t<.5)return 1-(t-.32)/.18*.12;if(t<.82)return .88;return .88+(t-.82)/.18*.12}
      for(i=0;i<2600;i++){var u=R()*TAU,t=R(),y=.42*t,r=(.9-.36*t)*rad(u);L.push([r*Math.cos(u),y,r*Math.sin(u)])}
      for(i=0;i<1100;i++){var u2=R()*TAU,r2=.9*rad(u2);L.push([r2*Math.cos(u2),0,r2*Math.sin(u2)])}
      for(i=0;i<800;i++){var u3=R()*TAU,r3=.54*rad(u3);L.push([r3*Math.cos(u3),.42,r3*Math.sin(u3)])}
      annY(L,.12,.75,0,500);annY(L,.12,.46,.42,300);cylY(L,.26,-.28,0,360);annY(L,.12,.26,-.28,160);cylY(L,.12,-.28,.42,220);return L},.6]);
    var ORD=['Jant','Krank mili','Düz dişli','Kompresör çarkı','Kaynak boyunlu flanş','Motor bloğu','Fan pervanesi','Vana gövdesi','Redüktör gövdesi','Salyangoz pompa gövdesi','Biyel kolu','Konik dişli'];
    SH.sort(function(a,b){return ORD.indexOf(a[0])-ORD.indexOf(b[0])});
    var data=SH.map(function(s,k){return {name:s[0],tilt:s[1],p:fill(s[2](),k*1.7),cx:s[3]}});
    function newTarget(k){var c=data[k].cx;return Math.round(Math.min(3e6,Math.max(1e6,1e6+2e6*(c*.88+R()*.12))))}
    data.forEach(function(d,k){d.tg=newTarget(k)});
    var cur=0,nxt=0,mt=1,MD=1600,HOLD=5200,t0=performance.now(),last=t0;
    function ease(t){return t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2}
    function setLbl(k){if(lbl)lbl.textContent=L(data[k].name);[].forEach.call(dots,function(d,j){d.classList.toggle('on',j===k)})}
    setLbl(0);
    cv.goPart=function(k){cur=nxt=k;mt=1;t0=performance.now();data[k].tg=newTarget(k)};
    function size(){var b=cv.getBoundingClientRect();W=b.width;H=b.height;cv.width=W*dpr;cv.height=H*dpr;ctx.setTransform(dpr,0,0,dpr,0,0)}
    size();window.addEventListener('resize',size);
    new IntersectionObserver(function(e){vis=e[0].isIntersecting},{threshold:0}).observe(cv);
    function draw(){ctx.clearRect(0,0,W,H);var e=ease(Math.min(1,mt)),P=data[cur].p,Q=data[nxt].p,tx=data[cur].tilt+(data[nxt].tilt-data[cur].tilt)*e;
      var sc=Math.min(W,H)*.4,cx=W/2,cy=H/2,ca=Math.cos(a),sa=Math.sin(a),ct=Math.cos(tx),st=Math.sin(tx),wob=mt<1?Math.sin(e*Math.PI)*.25:0;
      for(var i=0,j=0;i<N;i++,j+=4){var x0=P[j]+(Q[j]-P[j])*e,y0=P[j+1]+(Q[j+1]-P[j+1])*e,z0=P[j+2]+(Q[j+2]-P[j+2])*e,d=P[j+3]+(Q[j+3]-P[j+3])*e;
        if(wob){var n=Math.sin(i*1.37)*wob;x0+=n*.3;z0+=Math.cos(i*.91)*wob*.3}
        var x=x0*ca-z0*sa,z=x0*sa+z0*ca,y2=y0*ct-z*st,z2=y0*st+z*ct,f=3/(3+z2);
        ctx.globalAlpha=Math.max(.15,.3+.6*(1-(z2+1.2)/2.4));ctx.fillStyle=CS[(d*47)|0];ctx.fillRect(cx+x*sc*f,cy+y2*sc*f,1.6,1.6)}
      ctx.globalAlpha=1}
    draw();
    (function frame(now){requestAnimationFrame(frame);if(MOB&&now-last<30)return;var dt=now-last;last=now;if(!vis||reduce)return;a+=.0035*(dt/16.7);
      if(mt<1){mt+=dt/MD;if(mt>=1){mt=1;cur=nxt;t0=now;data[cur].tg=newTarget(cur)}}
      else if(now-t0>HOLD){nxt=(cur+1)%data.length;mt=0;setLbl(nxt)}
      if(ptsEl){var f=mt<1?0:Math.min(1,(now-t0)/(HOLD*.85));var g=1-Math.pow(1-f,2);ptsEl.textContent=Math.round(data[cur].tg*g).toLocaleString(EN?'en-US':'tr-TR');pctEl.textContent=EN?Math.round(g*100)+'%':'%'+Math.round(g*100);barEl.style.width=(g*100)+'%'}
      draw()})(performance.now());
    [].forEach.call(dots,function(d,j){d.addEventListener('click',function(){if(j===cur&&mt>=1)return;nxt=j;mt=0;setLbl(j)})});
  });
  
  
  

  /* ---------- video mosaic ---------- */
  (function(){
    var mos=D.getElementById('mos'),hp=D.getElementById('hpause');if(!mos)return;var running=!reduce,vs=[],vis=new WeakMap();
    function play(v){var p=v.play();if(p&&p.catch)p.catch(function(){})}
    var io=new IntersectionObserver(function(es){es.forEach(function(e){var v=e.target;vis.set(v,e.isIntersecting);if(e.isIntersecting){if(!v.getAttribute('src')&&v.dataset.src)v.src=v.dataset.src;if(running)play(v)}else v.pause()})},{threshold:.05});
    $$('video',mos).forEach(function(v){v.muted=true;vs.push(v);io.observe(v)});
    var PAUSE='<svg viewBox="0 0 16 16" fill="currentColor"><rect x="3" y="2" width="3.5" height="12"/><rect x="9.5" y="2" width="3.5" height="12"/></svg>',PLAYI='<svg viewBox="0 0 16 16" fill="currentColor"><path d="M4 2v12l10-6z"/></svg>';
    if(!hp)return;
    if(!running){hp.innerHTML=PLAYI;hp.setAttribute('aria-label',L('Videoları oynat'))}
    hp.addEventListener('click',function(){running=!running;vs.forEach(function(v){if(running&&vis.get(v))play(v);else v.pause()});hp.innerHTML=running?PAUSE:PLAYI;hp.setAttribute('aria-label',L(running?'Videoları durdur':'Videoları oynat'))});
  })();

  /* ---------- image slider ---------- */
  (function(){
    var sl=D.getElementById('slides');if(!sl)return;var ss=sl.children,si=0,cnt=D.getElementById('scount');
    function fit(){$$('.slide').forEach(function(s){var g=s.querySelector('.glass-bottom'),st=s.querySelector('.stage');if(g&&st)st.style.bottom=(g.offsetHeight+28)+'px'})}
    window.addEventListener('resize',fit);fit();if(D.fonts&&D.fonts.ready)D.fonts.ready.then(fit);
    function go(n){si=(n+ss.length)%ss.length;sl.style.transform='translateX('+(-100*si)+'%)';for(var i=0;i<ss.length;i++)ss[i].classList.toggle('is-on',i===si);if(cnt)cnt.textContent=String(si+1).padStart(2,'0')+' / '+String(ss.length).padStart(2,'0')}
    var p=D.getElementById('sprev'),n=D.getElementById('snext');if(p)p.onclick=function(){go(si-1)};if(n)n.onclick=function(){go(si+1)};
    go(0);
  })();

  /* ---------- services row ---------- */
  (function(){
    var row=D.getElementById('svcrow');if(!row)return;
    function stepRow(d){var c=row.querySelector('.svc');if(c)row.scrollBy({left:d*(c.getBoundingClientRect().width+20),behavior:'smooth'})}
    var p=D.getElementById('vprev'),n=D.getElementById('vnext');if(p)p.onclick=function(){stepRow(-1)};if(n)n.onclick=function(){stepRow(1)};
    var down=false,sx=0,sl0=0;
    row.addEventListener('pointerdown',function(e){if(e.pointerType!=='mouse')return;down=true;sx=e.clientX;sl0=row.scrollLeft;row.classList.add('drag')});
    window.addEventListener('pointermove',function(e){if(down){row.scrollLeft=sl0-(e.clientX-sx);if(Math.abs(e.clientX-sx)>6)row.classList.add('moved')}});
    window.addEventListener('pointerup',function(){down=false;row.classList.remove('drag');setTimeout(function(){row.classList.remove('moved')},0)});
    row.addEventListener('click',function(e){if(row.classList.contains('moved')){e.preventDefault();e.stopPropagation()}},true);
  })();

  /* ---------- project slider with dots ---------- */
  (function(){
    var it=D.getElementById('itrack'),dots=D.getElementById('idots');if(!it||!dots)return;var n=it.children.length,ii=0,timer;
    dots.innerHTML='';
    for(var k=0;k<n;k++){(function(k){var b=D.createElement('button');b.type='button';b.setAttribute('aria-label','Proje '+(k+1));b.onclick=function(){show(k);restart()};dots.appendChild(b)})(k)}
    function show(k){ii=k;it.style.transform='translateX('+(-100*k)+'%)';[].forEach.call(dots.children,function(d,j){d.setAttribute('aria-current',j===k)})}
    function restart(){clearInterval(timer);if(!reduce&&!EDIT)timer=setInterval(function(){show((ii+1)%n)},5000)}
    show(0);restart();
  })();

  /* ---------- reference logos: duplicate once for the marquee ---------- */
  /* logos move with a CSS animation, so lazy loaders never see them come into view: load them all now */
  $$('.logos-row img').forEach(function(i){['src','srcset','sizes'].forEach(function(a){var v=i.getAttribute('data-lazy-'+a)||i.getAttribute('data-'+a);if(v&&v.indexOf('data:')!==0)i.setAttribute(a,v)});i.loading='eager';i.removeAttribute('data-lazy-src');i.removeAttribute('data-src');i.classList.remove('lazyload','lazy','perfmatters-lazy','litespeed-loaded');i.style.opacity='';if(i.decode)i.decode().catch(function(){})});
  if(!EDIT)$$('.logos-row').forEach(function(r){if(r.dataset.dup)return;r.dataset.dup=1;[].slice.call(r.children).forEach(function(c){var x=c.cloneNode(true);x.setAttribute('aria-hidden','true');$$('img',x).forEach(function(i){i.alt=''});r.appendChild(x)})});

  /* ---------- lightbox ---------- */
  var gal=[],gi=0;
  var lb=D.createElement('div');lb.className='lb';lb.hidden=true;lb.setAttribute('role','dialog');lb.setAttribute('aria-modal','true');lb.setAttribute('aria-label',L('Görsel'));
  lb.innerHTML='<img alt=""><p></p><button class="arr x" type="button" aria-label="'+L('Kapat')+'"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l10 10M13 3L3 13"/></svg></button><button class="arr prev lp" type="button" aria-label="'+L('Önceki görsel')+'">'+ARW+ARW+'</button><button class="arr ln" type="button" aria-label="'+L('Sonraki görsel')+'">'+ARW+ARW+'</button>';
  body.appendChild(lb);
  function showLb(){var g=gal[gi],im=lb.querySelector('img');im.style.background=g[2]||'transparent';im.style.padding=g[2]?'24px':'0';im.src=g[0];im.alt=g[1];lb.querySelector('p').textContent=g[1]+'  ·  '+(gi+1)+' / '+gal.length}
  function openLb(list,n){if(EDIT)return;gal=list;gi=n||0;showLb();lb.hidden=false;lb.querySelector('.x').focus()}
  window.REGO_OPENLB=openLb;
  lb.querySelector('.x').onclick=function(){lb.hidden=true};
  lb.querySelector('.lp').onclick=function(){gi=(gi-1+gal.length)%gal.length;showLb()};
  lb.querySelector('.ln').onclick=function(){gi=(gi+1)%gal.length;showLb()};
  lb.addEventListener('click',function(e){if(e.target===lb)lb.hidden=true});
  D.addEventListener('keydown',function(e){if(lb.hidden)return;if(e.key==='Escape')lb.hidden=true;if(e.key==='ArrowRight')lb.querySelector('.ln').click();if(e.key==='ArrowLeft')lb.querySelector('.lp').click()});
  function bgOf(el){while(el&&el!==body){var s=getComputedStyle(el).getPropertyValue('--gbg')||'';if(s.trim())return s.trim();var b=getComputedStyle(el).backgroundColor;if(el.matches&&el.matches('.pf,.pic,.im')&&b&&b!=='rgba(0, 0, 0, 0)')return b;el=el.parentElement}return ''}
  function itemOf(el){var im=el.querySelector('img');if(!im)return null;var cap=el.querySelector('.cap-t,figcaption,.chip');return [im.currentSrc||im.src,(cap?cap.textContent.trim():'')||im.alt||'',im.classList.contains('contain')||el.querySelector('.contain')?bgOf(el):'']}
  // galleries
  $$('.gal').forEach(function(g){var items=[].slice.call(g.children).filter(function(c){return c.querySelector('img')});var list=items.map(itemOf);
    items.forEach(function(c,i){c.setAttribute('role','button');c.tabIndex=0;c.style.cursor='zoom-in';c.addEventListener('click',function(){openLb(list,i)});c.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();openLb(list,i)}})})});
  // scan → model pairs
  (function(){var figs=$$('.pair-row .pf');if(!figs.length)return;var list=figs.map(function(f){var it=itemOf(f);var row=f.closest('.pair');var t=row&&row.querySelector('.pair-t,h3,.h5');if(it&&t)it[1]=t.textContent.trim()+' · '+it[1];return it});
    figs.forEach(function(f,i){f.style.cursor='zoom-in';f.addEventListener('click',function(){openLb(list,i)})})})();
  $$('img.zoomable, .zoomable img').forEach(function(im){im.style.cursor='zoom-in';im.addEventListener('click',function(){openLb([[im.currentSrc||im.src,im.alt,'']],0)})});

  /* ---------- click-to-play videos ---------- */
  $$('.vid .frame').forEach(function(f){
    var v=f.querySelector('video'),w=f.closest('.vid');if(!v)return;
    if(v.hasAttribute('muted')){v.muted=true;v.addEventListener('volumechange',function(){if(!v.muted)v.muted=true})}
    function t(){if(v.paused){$$('.vid video').forEach(function(o){if(o!==v){o.pause();var ow=o.closest('.vid');if(ow)ow.classList.remove('playing')}});v.controls=true;v.play();w.classList.add('playing')}}
    f.addEventListener('click',function(e){if(!w.classList.contains('playing')){e.preventDefault();t()}});
    f.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();t()}});
  });

  /* ---------- blog: category filter, table of contents, cover fallback ---------- */
  $$('.bl-filter button').forEach(function(b){b.addEventListener('click',function(){$$('.bl-filter button').forEach(function(x){x.classList.toggle('on',x===b)});var f=b.dataset.f;$$('.bl-grid .bl-card').forEach(function(c){c.hidden=!!f&&(' '+c.dataset.cats+' ').indexOf(' '+f+' ')<0})})});
  (function(){var toc=$('.toc'),hs=$$('.prose h2');if(!toc||hs.length<3)return;var ol=toc.querySelector('ol');hs.forEach(function(x,i){if(!x.id)x.id='b-'+(i+1);var li=D.createElement('li'),a=D.createElement('a');a.href='#'+x.id;a.textContent=x.textContent;a.addEventListener('click',function(e){e.preventDefault();x.scrollIntoView({behavior:'smooth',block:'start'})});li.appendChild(a);ol.appendChild(li)});toc.hidden=false})();
  $$('.prose img').forEach(function(im){im.addEventListener('error',function(){var f=im.closest('figure');(f||im).style.display='none'})});

  /* ---------- forms (home + contact page + pop-up) ---------- */
  var HIZMET=['3D Tarama','Tersine Mühendislik','Kalite Kontrol','Eğitim & Danışmanlık','Fiyat Teklifi','Cihaz Satışı','Cihaz Demosu','Diğer'];
  /* Pre-select the service from the request (?talep=, ?cihaz=) or from the page the visitor is on. */
  function rgOnSecim(f,talep,cihaz,yol){
    var sel=f.querySelector('select'),msg=f.querySelector('textarea');if(!sel)return;
    var v='';
    if(talep)v=talep==='demo'?'Cihaz Demosu':'Cihaz Satışı';
    else if(/\/(cihazlar|3d-scanners)\//.test(yol))v='Cihaz Satışı';
    else if(/tersine|reverse/.test(yol))v='Tersine Mühendislik';
    else if(/kalite|quality/.test(yol))v='Kalite Kontrol';
    else if(/egitim|danisman|training/.test(yol))v='Eğitim & Danışmanlık';
    else if(/3d-tarama|tarama|scanning/.test(yol))v='3D Tarama';
    if(v)sel.value=v;
    if(talep&&msg&&!msg.value)msg.value=EN?(talep==='demo'?'I would like to request a demo':'I would like a price quote')+' for '+(cihaz||'your 3D scanners')+'.':(cihaz?cihaz+' için ':'Tarama cihazları için ')+(talep==='demo'?'demo talep ediyorum.':'fiyat teklifi almak istiyorum.');
  }
  function rgForm(f){
      if(f._rgf)return;f._rgf=1;
      var note=f.querySelector('.note,#note,#cnote,#mnote')||f.parentNode.querySelector('#note,#cnote');
      var sel=f.querySelector('select'),msg=f.querySelector('textarea');
      if(sel){var cur=sel.value==='Cihaz Satışı · Fiyat Teklifi'?'Cihaz Satışı':sel.value;sel.innerHTML=HIZMET.map(function(h){var e=function(x){return x.replace(/&/g,'&amp;').replace(/"/g,'&quot;')};return '<option value="'+e(h)+'">'+e(L(h))+'</option>'}).join('');sel.value=HIZMET.indexOf(cur)>-1?cur:HIZMET[0]}
      // "Firma" field right after the name (forms saved before it existed get it here too)
      if(![].some.call(f.querySelectorAll('label'),function(l){return /^(firma|company)/i.test(l.textContent.trim())})){
        var adI=f.querySelector('input[autocomplete="name"]'),adF=adI&&adI.closest('.field');
        if(adF){var fid=(adI.id||'x').replace(/-?ad$/,'')+'-firma';adF.insertAdjacentHTML('afterend','<div class="field"><label for="'+fid+'">'+L('Firma')+'</label><input autocomplete="organization" id="'+fid+'"></div>')}
        if(sel){var hf=sel.closest('.field');if(hf)hf.classList.add('full')}
      }
      if(!f.querySelector('input[name="rg_web"]'))f.insertAdjacentHTML('beforeend','<input type="text" name="rg_web" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">');
      /* KVKK consent + Google reCAPTCHA ("Ben robot değilim"), placed above the send button */
      var sub=f.querySelector('button[type=submit],button.btn'),slot=sub?(sub.closest('.field')||sub):null,rc=null;
      if(slot&&!f.querySelector('.rg-kvkk')){
        slot.insertAdjacentHTML('beforebegin','<div class="field full rg-kvkk"><label class="rg-check"><input type="checkbox" name="rg_kvkk" value="1" required><span>'+(EN?'I have read the <a href="'+(CFG.kvkk||'#')+'" target="_blank" rel="noopener">Privacy Notice (KVKK)</a> and agree to my details being processed to respond to my request.':'<a href="'+(CFG.kvkk||'#')+'" target="_blank" rel="noopener">KVKK Aydınlatma Metni</a>’ni okudum; bilgilerimin talebime dönüş yapılması amacıyla işlenmesini kabul ediyorum.')+'</span></label></div>'+(CFG.rc?'<div class="field full rg-verify"><div class="rg-rc"></div></div>':''));
      }
      function newQ(){if(rc!==null&&W.grecaptcha)W.grecaptcha.reset(rc)}
      function initV(){
        if(f._rgv||!CFG.rc)return;f._rgv=1;var box=f.querySelector('.rg-rc');if(!box)return;
        var go=function(){rc=W.grecaptcha.render(box,{sitekey:CFG.rc,theme:'light'})};
        if(W.grecaptcha&&W.grecaptcha.render)go();else{W._rgrc=(W._rgrc||[]).concat(go);if(!D.getElementById('rg-rc-js')){W.rgRcReady=function(){(W._rgrc||[]).forEach(function(g){g()});W._rgrc=[]};var sc=D.createElement('script');sc.id='rg-rc-js';sc.src='https://www.google.com/recaptcha/api.js?onload=rgRcReady&render=explicit&hl='+(EN?'en':'tr');sc.async=true;D.head.appendChild(sc)}}
      }
      if('IntersectionObserver' in W){var io=new IntersectionObserver(function(es){if(es.some(function(e){return e.isIntersecting})){initV();io.disconnect()}},{rootMargin:'400px'});io.observe(f)}else initV();
      f.addEventListener('focusin',initV);
      f.addEventListener('submit',function(e){
        e.preventDefault();
        initV();
        if(!f.checkValidity()){var bad=f.querySelector(':invalid');if(note)note.textContent=L(bad&&bad.name==='rg_kvkk'?'Devam etmek için KVKK Aydınlatma Metni onay kutusunu işaretleyin.':'Ad soyad ve geçerli bir e-posta adresi girin.');return}
        var rcv=(rc!==null&&W.grecaptcha)?W.grecaptcha.getResponse(rc):'';
        if(CFG.rc&&!rcv){if(note)note.textContent=L('Lütfen “Ben robot değilim” kutusunu işaretleyin.');return}
        if(!CFG.ajax){if(note)note.textContent=L('Form şu anda gönderilemiyor, lütfen bizi telefonla arayın.');return}
        var fd=new FormData();fd.append('action','rego_form');
        $$('input,select,textarea',f).forEach(function(el){if(el.name&&el.name.indexOf('rg_')===0&&el.name!=='rg_web')return;if(!el.id&&el.name!=='rg_web')return;var lab=f.querySelector('label[for="'+el.id+'"]');var lt=lab?lab.textContent.trim():el.id;fd.append(el.name==='rg_web'?'rg_web':'f['+(LBL[lt]||lt)+']',el.value)});
        fd.append('page',location.href);if(EN)fd.append('lang','en');
        var kv=f.querySelector('input[name="rg_kvkk"]');if(kv&&kv.checked)fd.append('rg_kvkk','1');
        if(rcv)fd.append('rg_rc',rcv);
        var btn=f.querySelector('button[type=submit],button.btn');if(btn)btn.disabled=true;if(note)note.textContent=L('Gönderiliyor…');
        var url=CFG.ajax;try{url=new URL(CFG.ajax,location.href).pathname}catch(_){}
        fetch(url,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.text().then(function(t){var m=t.match(/\{[\s\S]*\}\s*$/);try{return JSON.parse(m?m[0]:t)}catch(e){throw new Error('HTTP '+r.status+' '+t.replace(/<[^>]+>/g,' ').replace(/\s+/g,' ').trim().slice(0,120))}})}).then(function(j){
          if(j&&j.success){if(note)note.textContent=L(j.data&&j.data.msg?j.data.msg:'Teşekkürler, mesajınız bize ulaştı. En kısa sürede dönüş yapacağız.');f.reset();newQ()}
          else{if(note)note.textContent=L((j&&j.data&&j.data.msg)||'Mesaj gönderilemedi. Lütfen tekrar deneyin ya da bizi arayın.');newQ()}
        }).catch(function(e){if(note)note.textContent=L('Mesaj gönderilemedi. Lütfen bizi arayın: 0850 242 42 63')+(e&&e.message?' ('+e.message+')':'')}).then(function(){if(btn)btn.disabled=false});
      });
  }
  (function(){
    var q=new URLSearchParams(location.search),talep=q.get('talep'),cihaz=q.get('cihaz');
    $$('form#form, form#cform').forEach(function(f){
      rgForm(f);
      if(talep){rgOnSecim(f,talep,cihaz,'');setTimeout(function(){f.scrollIntoView({behavior:'smooth',block:'center'})},400)}
    });
  })();

  /* ---------- "Teklif alın" / quote links open the form in a pop-up ---------- */
  (function(){
    var md=null,son=null;
    function kur(){
      md=D.createElement('div');md.className='rg-fm';md.hidden=true;md.setAttribute('role','dialog');md.setAttribute('aria-modal','true');md.setAttribute('aria-labelledby','rg-fm-h');
      var T2=EN?['Close','Quote form','Let\'s talk about what you need and find the <em>right</em> solution together.','Full name','Phone','E-mail','Service','Your project','The size and material of the part, and what you would like done','Send']
        :['Kapat','Teklif formu','İhtiyacınızı konuşalım, size en <em>doğru</em> çözümü birlikte bulalım.','Ad soyad','Telefon','E-posta','Hizmet','Projeniz','Parçanın boyutu, malzemesi ve ne yapılmasını istediğiniz','Gönder'];
      md.innerHTML='<div class="rg-fm-bg" data-kapat></div><div class="rg-fm-box"><button type="button" class="rg-fm-x" data-kapat aria-label="'+T2[0]+'">×</button>'+
        '<p class="rg-fm-ust">'+T2[1]+'</p><h2 id="rg-fm-h">'+T2[2]+'</h2>'+
        '<form id="mform" novalidate><div class="field"><label for="m-ad">'+T2[3]+'</label><input autocomplete="name" id="m-ad" required></div>'+
        '<div class="field"><label for="m-tel">'+T2[4]+'</label><input autocomplete="tel" id="m-tel" inputmode="tel" type="tel"></div>'+
        '<div class="field"><label for="m-mail">'+T2[5]+'</label><input autocomplete="email" id="m-mail" required type="email"></div>'+
        '<div class="field"><label for="m-hizmet">'+T2[6]+'</label><select id="m-hizmet"></select></div>'+
        '<div class="field full"><label for="m-msg">'+T2[7]+'</label><textarea id="m-msg" placeholder="'+T2[8]+'"></textarea></div>'+
        '<div class="field full"><button class="btn" type="submit">'+T2[9]+'</button></div><p class="note" id="mnote" role="status"></p></form></div>';
      D.body.appendChild(md);
      rgForm(md.querySelector('form'));
      md.addEventListener('click',function(e){if(e.target.closest('[data-kapat]'))kapat()});
      md.addEventListener('keydown',function(e){
        if(e.key==='Escape'){e.preventDefault();kapat()}
        if(e.key==='Tab'){var fs=[].filter.call(md.querySelectorAll('button,input,select,textarea,a[href],iframe'),function(x){return x.offsetParent!==null&&!x.disabled});if(!fs.length)return;var a=fs[0],b=fs[fs.length-1];if(e.shiftKey&&D.activeElement===a){e.preventDefault();b.focus()}else if(!e.shiftKey&&D.activeElement===b){e.preventDefault();a.focus()}}
      });
    }
    function ac(talep,cihaz){
      if(!md)kur();
      var nv=D.getElementById('nav');if(nv){nv.classList.remove('open','mega-open')}
      son=D.activeElement;var f=md.querySelector('form'),n=md.querySelector('#mnote');
      if(n&&/Teşekkürler|Thank you/.test(n.textContent))n.textContent='';
      rgOnSecim(f,talep,cihaz,location.pathname);
      md.hidden=false;D.documentElement.classList.add('rg-fm-acik');
      setTimeout(function(){md.classList.add('on');var i=md.querySelector('#m-ad');if(i)i.focus({preventScroll:true})},10);
    }
    function kapat(){if(!md||md.hidden)return;md.classList.remove('on');D.documentElement.classList.remove('rg-fm-acik');setTimeout(function(){md.hidden=true},200);if(son&&son.focus)son.focus()}
    D.addEventListener('click',function(e){
      if(e.defaultPrevented||e.button!==0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;
      var a=e.target.closest&&e.target.closest('a[href]');if(!a||(md&&md.contains(a)))return;
      var u;try{u=new URL(a.getAttribute('href'),location.href)}catch(_){return}
      if(u.origin!==location.origin||!/\/(iletisim|en\/contact)\/?$/.test(u.pathname))return;
      var talep=u.searchParams.get('talep'),txt=(a.textContent||'').toLocaleLowerCase(EN?'en':'tr');
      // Quote / demo links only; the plain "İletişim" menu link still opens the contact page.
      if(!talep&&!a.classList.contains('nv-btn')&&!/teklif|demo|fiyat|başvur|form|görüş|quote|price|apply/.test(txt))return;
      e.preventDefault();e.stopPropagation();ac(talep,u.searchParams.get('cihaz'));
    },true);
    W.rgTeklifFormu=ac;
  })();
})();
