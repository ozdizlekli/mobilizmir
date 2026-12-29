<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>
</div><!-- #content -->

<!-- ============ SON CTA ============ -->
<div class="cta-band light" id="iletisim">
  <div class="wrap">
    <h2 class="serif">Aracınız için randevu almaya hazır mısınız?</h2>
    <div>
      <div class="tel-big serif">WhatsApp ile yazın</div>
      <div style="margin-top:14px;"><a href="https://wa.me/<?php echo esc_attr(MOBILIZMIR_WA); ?>?text=Merhaba%2C%20web%20sitenizin%20ileti%C5%9Fim%20b%C3%B6l%C3%BCm%C3%BCnden%20ula%C5%9F%C4%B1yorum.%20Size%20bir%20sorum%20olacakt%C4%B1." class="btn solid">WhatsApp'tan Yazın</a></div>
    </div>
  </div>
</div>

<div class="site-footer-wrapper light-footer-wrap">
    <div class="floating-footer light-floating-footer">
        <div class="ff-top">
            <div class="ff-col">
                <a href="/" style="display:inline-block; margin-bottom:15px;">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" alt="Mobilİzmir Logo" style="height:40px; width:auto;">
                </a>
                <p>Mobilİzmir olarak İzmir'de PDR, pasta cila, seramik kaplama ve detaylı temizlik alanında profesyonel yerinde hizmet çözümleri sunuyoruz.</p>
                <div class="ff-socials">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                </div>
            </div>
            <div class="ff-col">
                <h4>Firma</h4>
                <ul>
                    <li><a href="/hakkimizda/">Hakkımızda</a></li>
                    <li><a href="/uygulamalarimiz/">Uygulamalarımız</a></li>
                    <li><a href="/iletisim/">İletişim</a></li>
                </ul>
            </div>
            <div class="ff-col">
                <h4>Hizmetler</h4>
                <ul>
                    <li><a href="/hizmetlerimiz/koltuk-yikama/">Koltuk Yıkama</a></li>
                    <li><a href="/hizmetlerimiz/pasta-cila/">Pasta Cila</a></li>
                    <li><a href="/hizmetlerimiz/far-temizligi/">Far Temizliği</a></li>
                    <li><a href="/hizmetlerimiz/gocuk-duzeltme/">Göçük Düzeltme</a></li>
                    <li><a href="/hizmetlerimiz/periyodik-bakim/">Periyodik Bakım</a></li>
                </ul>
            </div>
            <div class="ff-col">
                <h4>İletişim</h4>
                <p>İzmir / Türkiye<br><br>info@mobilizmir.com<br><br>WhatsApp ile iletişime geçin</p>
            </div>
        </div>
        <div class="ff-bottom">
            <div class="copyright">© 2026 Mobilİzmir. All rights reserved.</div>
            <div class="agency">Designed with premium aesthetics.</div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll(".reveal").forEach(el => observer.observe(el));
});
</script>

<a href="https://wa.me/<?php echo esc_attr(MOBILIZMIR_WA); ?>?text=Merhaba%2C%20web%20siteniz%20%C3%BCzerinden%20ula%C5%9F%C4%B1yorum.%20H%C4%B1zl%C4%B1ca%20destek%20almak%20istiyorum." class="wa-fab" aria-label="WhatsApp">
  <svg viewBox="0 0 32 32"><path d="M16.004 0h-.008C7.174 0 0 7.176 0 16.004c0 3.5 1.132 6.744 3.054 9.378L1.054 31.28l6.156-1.97C9.776 30.962 12.766 32 16.004 32 24.826 32 32 24.826 32 16.004 32 7.176 24.826 0 16.004 0zm9.084 22.618c-.378 1.064-2.202 1.98-3.038 2.1-.836.12-1.91.17-3.08-.194-.708-.222-1.616-.516-2.78-1.014-4.882-2.088-8.066-7.024-8.31-7.352-.244-.328-1.996-2.654-1.996-5.062 0-2.408 1.264-3.594 1.712-4.084.45-.49 .978-.612 1.302-.612.328 0 .652.004.938.016.302.014.706-.114 1.104.842.408.978 1.386 3.386 1.508 3.63.12.244.202.53.04.856-.162.328-.244.53-.49.816-.244.286-.514.64-.734.858-.244.244-.498.508-.214.998.284.49 1.264 2.084 2.714 3.376 1.866 1.662 3.436 2.176 3.926 2.42.49.244.776.204 1.062-.122.284-.328 1.224-1.428 1.55-1.918.326-.49.652-.408 1.1-.244.45.162 2.854 1.346 3.344 1.59.49.244.816.368.936.57.122.204.122 1.164-.256 2.228z"/></svg>
</a>

<script>
// FAQ Accordion
document.querySelectorAll('.faq-q').forEach(function(btn){
  btn.addEventListener('click', function(){
    var item = btn.closest('.faq-item');
    var wasOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(function(i){ i.classList.remove('open'); });
    if(!wasOpen) item.classList.add('open');
  });
});

// Mobile Menu
const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('nav.primary');
toggle?.addEventListener('click', () => {
  nav.classList.toggle('open');
  toggle.setAttribute('aria-expanded', nav.classList.contains('open'));
});

// Before/After Slider
document.querySelectorAll('.ba-range').forEach(r=>{
  r.addEventListener('input', e=>{
    e.target.closest('.ba-slider').style.setProperty('--pos', e.target.value+'%');
  });
});

// Dinamik İstatistik Sayacı
const counters = document.querySelectorAll('.counter-val');
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if(entry.isIntersecting) {
      const counter = entry.target;
      const target = +counter.getAttribute('data-target');
      const duration = 1500;
      const stepTime = 30;
      const steps = duration / stepTime;
      const increment = target / steps;
      let current = 0;
      const updateCounter = setInterval(() => {
        current += increment;
        if(current >= target) {
          counter.innerText = target;
          clearInterval(updateCounter);
        } else {
          counter.innerText = Math.ceil(current);
        }
      }, stepTime);
      observer.unobserve(counter);
    }
  });
}, { threshold: 0.5 });
counters.forEach(c => observer.observe(c));

</script>
<?php wp_footer(); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.querySelector('.scroll-story-wrap');
  if(!wrap) return;

  const l1 = document.querySelector('.layer-1');
  const l2 = document.querySelector('.layer-2');
  const l3 = document.querySelector('.layer-3');
  const l4 = document.querySelector('.layer-4');
  const l5 = document.querySelector('.layer-5');
  const steps = document.querySelectorAll('.story-step');
  const fill = document.querySelector('.story-progress-fill');

  function mapRange(val, inMin, inMax, outMin, outMax) {
    let res = (val - inMin) * (outMax - outMin) / (inMax - inMin) + outMin;
    if (outMin < outMax) return Math.max(outMin, Math.min(res, outMax));
    return Math.max(outMax, Math.min(res, outMin));
  }

  window.addEventListener('scroll', () => {
    const rect = wrap.getBoundingClientRect();
    const maxScroll = rect.height - window.innerHeight;
    let progress = -rect.top / maxScroll;
    
    if (progress < 0) progress = 0;
    if (progress > 1) progress = 1;

    fill.style.width = (progress * 100) + '%';

    // Sabit hafif zoom (parallax)
    const baseScale = 1 + (progress * 0.1);
    const transformStr = `scale(${baseScale})`;
    
    l1.style.transform = transformStr;
    l2.style.transform = transformStr;
    l3.style.transform = transformStr;
    l4.style.transform = transformStr;
    l5.style.transform = transformStr;

    if (progress < 0.2) {
      l1.style.opacity = 1;
      l2.style.opacity = mapRange(progress, 0.15, 0.2, 0, 1);
      l3.style.opacity = 0; l4.style.opacity = 0; l5.style.opacity = 0;
      steps.forEach((s,i) => s.classList.toggle('active', i===0));
    } 
    else if (progress < 0.4) {
      l1.style.opacity = mapRange(progress, 0.2, 0.25, 1, 0);
      l2.style.opacity = 1;
      l3.style.opacity = mapRange(progress, 0.35, 0.4, 0, 1);
      l4.style.opacity = 0; l5.style.opacity = 0;
      steps.forEach((s,i) => s.classList.toggle('active', i===1));
    } 
    else if (progress < 0.6) {
      l1.style.opacity = 0;
      l2.style.opacity = mapRange(progress, 0.4, 0.45, 1, 0);
      l3.style.opacity = 1;
      l4.style.opacity = mapRange(progress, 0.55, 0.6, 0, 1);
      l5.style.opacity = 0;
      steps.forEach((s,i) => s.classList.toggle('active', i===2));
    } 
    else if (progress < 0.8) {
      l1.style.opacity = 0; l2.style.opacity = 0;
      l3.style.opacity = mapRange(progress, 0.6, 0.65, 1, 0);
      l4.style.opacity = 1;
      l5.style.opacity = mapRange(progress, 0.75, 0.8, 0, 1);
      steps.forEach((s,i) => s.classList.toggle('active', i===3));
    } 
    else {
      l1.style.opacity = 0; l2.style.opacity = 0; l3.style.opacity = 0;
      l4.style.opacity = mapRange(progress, 0.8, 0.85, 1, 0);
      l5.style.opacity = 1;
      steps.forEach((s,i) => s.classList.toggle('active', i===4));
    }
  });
    // GALLERY SLIDER
  const gallerySlider = document.getElementById('gallerySlider');
  if (gallerySlider) {
      let isDragging = false;
      const updateSlider = (e) => {
          const rect = gallerySlider.getBoundingClientRect();
          let clientX = e.clientX;
          if (e.touches && e.touches.length > 0) clientX = e.touches[0].clientX;
          if (clientX === undefined) return;
          
          let x = clientX - rect.left;
          let percent = Math.max(0, Math.min(100, (x / rect.width) * 100));
          gallerySlider.style.setProperty('--pos', percent + '%');
      };
      
      gallerySlider.addEventListener('mousedown', (e) => { isDragging = true; updateSlider(e); });
      window.addEventListener('mouseup', () => isDragging = false);
      window.addEventListener('mousemove', (e) => { if(isDragging) updateSlider(e); });
      
      gallerySlider.addEventListener('touchstart', (e) => { isDragging = true; updateSlider(e); }, {passive: true});
      window.addEventListener('touchend', () => isDragging = false);
      window.addEventListener('touchmove', (e) => { if(isDragging) updateSlider(e); }, {passive: true});
      
      // Thumbnails
      const thumbs = document.querySelectorAll('.g-thumb');
      const gDirty = document.getElementById('gDirty');
      const gClean = document.getElementById('gClean');
      
      thumbs.forEach(t => {
          t.addEventListener('click', () => {
              thumbs.forEach(th => th.classList.remove('active'));
              t.classList.add('active');
              const imgUrl = t.getAttribute('data-img');
              gDirty.style.backgroundImage = `url('${imgUrl}')`;
              gClean.style.backgroundImage = `url('${imgUrl}')`;
          });
      });
  }

  // X-RAY HOTSPOTS JS
  const hotspots = document.querySelectorAll('.hotspot');
  const xrayInfo = document.querySelector('.xray-info');
  const xrayTitle = document.getElementById('xray-title');
  const xrayDesc = document.getElementById('xray-desc');

  if (hotspots.length > 0) {
    // Show first one by default on mobile, or just let them click
    hotspots.forEach(spot => {
      const showInfo = () => {
        hotspots.forEach(s => s.classList.remove('active'));
        spot.classList.add('active');
        xrayTitle.textContent = spot.getAttribute('data-title');
        xrayDesc.textContent = spot.getAttribute('data-desc');
        xrayInfo.classList.add('active');
      };
      
      spot.addEventListener('click', showInfo);
      spot.addEventListener('mouseenter', showInfo);
    });
  }
});
</script>

<!-- Floating WA -->
<a href="https://wa.me/<?php echo esc_attr(MOBILIZMIR_WA); ?>" class="wa-float-global" target="_blank" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" width="35" height="35" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

</body>
</html>
