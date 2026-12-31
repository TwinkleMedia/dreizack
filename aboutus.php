<?php
/* ---------- Content (edit here) ---------- */
function icon($d){return '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';}

function card($href,$img,$alt,$title,$fb,$tag='',$sub=''){
  echo '<a href="'.$href.'" data-r class="group block overflow-hidden rounded-xl bg-white border border-dreizack-dark/10 shadow-sm hover:shadow-xl transition-shadow duration-300">
    <div class="relative aspect-[4/3] overflow-hidden bg-dreizack-dark">
      <img src="'.$img.'" onerror="this.onerror=null;this.src=\''.$fb.'\';" alt="'.$alt.'" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
      <div class="absolute inset-0 bg-gradient-to-t from-dreizack-dark/60 to-transparent"></div>'
      .($tag?'<span class="absolute top-4 left-4 bg-dreizack-gold text-dreizack-dark text-[12.5px] font-heading font-bold px-3 py-1.5 rounded-md">'.$tag.'</span>':'').'
    </div>
    <div class="flex items-center justify-between gap-4 p-5">
      <div><h3 class="font-heading font-bold text-dreizack-dark text-[18px] leading-snug">'.$title.'</h3>'.($sub?'<p class="text-[#5a655f] text-[14px] mt-1">'.$sub.'</p>':'').'</div>
      <span class="shrink-0 w-10 h-10 rounded-full bg-dreizack-dark text-dreizack-gold flex items-center justify-center group-hover:bg-dreizack-gold group-hover:text-dreizack-dark transition-colors duration-200">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
      </span>
    </div></a>';
}

$why = [
 ['Manufacturing excellence','Advanced machinery and stringent quality controls deliver high-precision, durable formwork that meets global standards.','<path d="M3 21V10l6 4V10l6 4V10l6 4v7Z"/><path d="M3 21h18"/><circle cx="18" cy="6" r="2"/>'],
 ['End-to-end support','From design consultation to on-site technical assistance and post-sales coordination, we partner with you at every stage.','<path d="M8 12h.01M12 12h.01M16 12h.01"/><path d="M21 12a9 9 0 1 1-4.2-7.6"/><path d="M21 3v6h-6"/>'],
 ['Experienced team','Seasoned industry veterans bring deep expertise, practical insight and a solution-oriented mindset to every project.','<circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c0-3.3 2.5-6 6-6s6 2.7 6 6"/><circle cx="17" cy="8.5" r="2.6"/><path d="M15.5 12.2c2.6.3 4.5 2.4 4.5 5.8"/>'],
 ['Long lifecycle','MDFS formwork is engineered for reuse. A high-quality finish and robust build mean lower long-term costs and better outcomes.','<path d="M17 2l4 4-4 4"/><path d="M21 6H8a5 5 0 0 0 0 10h1"/><path d="M7 22l-4-4 4-4"/><path d="M3 18h13a5 5 0 0 0 0-10h-1"/>'],
];
$steps = ['Raw material','Cutting','Multi punching','Multi milling','Robotic welding &amp; FSW','Lacquering','Washing','QR scanning','Dispatch'];
$feats = [
 ['Higher number of repetitions','Panels built to be reused pour after pour without losing shape or finish.','<path d="M3 12a9 9 0 0 1 15.5-6.36L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.36L3 16"/><path d="M3 21v-5h5"/>'],
 ['Faster construction','Quicker assembly and strike times shorten the cycle on every floor.','<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>'],
 ['Saving on labour costs and expenses','A smaller crew handles more area, cutting site labour spend.','<circle cx="8" cy="9" r="4.5"/><circle cx="16" cy="15" r="4.5"/>'],
 ['No wooden wastage','Reusable aluminium panels remove timber shuttering from the site entirely.','<rect x="3" y="9" width="18" height="6" rx="0.5"/><path d="M3 3l18 18"/>'],
 ['Low investment','A lean upfront cost that pays back quickly across repeat use.','<path d="M6 4h9a3 3 0 0 1 0 6H8"/><path d="M6 4v16"/><path d="M6 13h8"/><path d="M6 20l3-3"/>'],
];
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>About Us</title>
<link rel="icon" href="./favicon.ico" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" href="./favicon-96.png" sizes="96x96">
<link rel="apple-touch-icon" href="./apple-touch-icon.png">
<script src="https://cdn.tailwindcss.com"></script>

<style>
  #scrollProgress{position:fixed;top:0;left:0;height:3px;width:100%;background:#f5b800;transform-origin:0 50%;transform:scaleX(0);z-index:60;pointer-events:none}

  /* Formwork-panel grid motif, reused in hero + dark section */
  .panel-grid{
    background-image:
      linear-gradient(rgba(255,255,255,.07) 1px,transparent 1px),
      linear-gradient(90deg,rgba(255,255,255,.07) 1px,transparent 1px);
    background-size:56px 56px;
  }

  /* Hero load sequence (the one orchestrated moment) */
  .hero-rise{animation:heroRise .9s cubic-bezier(.2,.7,.2,1) both;animation-delay:var(--hd,0ms)}
  @keyframes heroRise{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
  .hero-bar{transform-origin:0 50%;animation:heroBar .8s cubic-bezier(.2,.7,.2,1) .5s both}
  @keyframes heroBar{from{transform:scaleX(0)}to{transform:scaleX(1)}}
  .hero-zoom{animation:heroZoom 14s ease-out both}
  @keyframes heroZoom{from{transform:scale(1.08)}to{transform:scale(1)}}

  /* Simple scroll reveal */
  .js-anim .reveal{opacity:0;translate:0 24px;transition:opacity .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms),translate .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms)}
  .js-anim .reveal.in{opacity:1;translate:0 0}

  .feat-row:hover .feat-icon{background:#f5b800;color:#0b1f17}
  :focus-visible{outline:2px solid #f5b800;outline-offset:3px}

  @media (prefers-reduced-motion:reduce){
    .hero-rise,.hero-bar,.hero-zoom{animation:none}
    .js-anim .reveal{opacity:1!important;translate:none!important;transition:none!important}
  }
</style>
</head>
<body class="bg-white antialiased">

<?php
include "./navbar.php"
?>

<!-- ============ HERO ============ -->
<section class="relative w-full overflow-hidden bg-dreizack-dark">
  <div class="hero-zoom absolute inset-0 bg-cover bg-center"
       style="background-image:url('https://images.unsplash.com/photo-1541976590-713941681591?q=80&w=1920&auto=format&fit=crop');"></div>
  <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark via-dreizack-dark/85 to-dreizack-dark/30"></div>
  <div class="panel-grid absolute inset-0 opacity-60 [mask-image:linear-gradient(to_right,black,transparent_70%)]" aria-hidden="true"></div>

  <div class="relative z-10 max-w-[1240px] mx-auto px-6 sm:px-8 py-20 sm:py-24 lg:py-32">
    <nav aria-label="Breadcrumb" class="hero-rise flex items-center gap-2 text-sm text-white/70" style="--hd:100ms">
      <a href="/" class="hover:text-white transition-colors">Home</a>
      <span class="text-white/40">/</span>
      <span class="text-dreizack-gold">About Us</span>
    </nav>

    <h1 class="hero-rise font-heading font-extrabold text-white text-4xl sm:text-5xl lg:text-6xl leading-[1.05] mt-5 max-w-3xl" style="--hd:250ms">
      Formwork that builds faster and lasts longer
    </h1>

    <div class="hero-bar mt-6 h-1 w-20 bg-dreizack-gold" aria-hidden="true"></div>

    <p class="hero-rise mt-6 max-w-xl text-white/80 text-base sm:text-lg leading-relaxed" style="--hd:500ms">
      Monolithic, modular and climbing formwork systems, engineered in Mumbai for modern RCC structures.
    </p>
  </div>
</section>

<!-- ============ ABOUT ============ -->
<section id="about" class="relative overflow-hidden">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-center">

      <div class="lg:col-span-5 relative" data-r>
        <div class="absolute -bottom-5 -right-5 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[4/5] w-full overflow-hidden bg-dreizack-dark shadow-2xl">
          <img src="./assets/banner1.webp" onerror="this.onerror=null;this.src='https://picsum.photos/id/1073/900/1100';" alt="MDFS aluminium formwork manufacturing system" class="w-full h-full object-cover">
          <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-dreizack-dark/90 to-transparent"></div>
          <p class="absolute bottom-0 left-0 p-6 font-heading font-extrabold text-white text-xl leading-tight">Dreizack<br>Aluminium Formwork</p>
        </div>
      </div>

      <div class="lg:col-span-7">
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] lg:text-[46px] leading-[1.1] mb-6 max-w-xl">PRACTICAL CARE FOR VALUABLE ASSETS</h2>
        <div class="space-y-4 max-w-xl text-[#3d4a44] text-[16px] leading-[1.75]">
          <p data-r>At Dreizack Formwork Solutions, we understand the value of your aluminium formwork assets. Repeated use, handling, transportation and site conditions can lead to wear, damage and performance issues over time. Our repair and refurbishment services are designed to help assess the condition of existing formwork components and identify suitable repair options.</p>
          <p data-r>Our focus is on practical workmanship, careful material handling and clear coordination helping clients evaluate whether components can be repaired, refurbished or should be withdrawn from service.</p>
        </div>
        <div data-r class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-px bg-dreizack-dark/10 border border-dreizack-dark/10 rounded-xl overflow-hidden">
          <?php foreach([
            ['Our Mission','To support efficient construction operations by helping maintain and restore aluminium formwork through responsible repair and refurbishment practices.'],
            ['Our Approach','Inspect every component. Identify the right repair. Check the result. Return serviceable material with clear communication.']
          ] as $f): ?>
          <div class="bg-white p-6">
            <p class="font-heading font-bold text-dreizack-dark text-[15px] uppercase tracking-wide mb-2"><?= $f[0] ?></p>
            <p class="text-[#5a655f] text-[14.5px] leading-relaxed"><?= $f[1] ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<section class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-50" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-14">WHY
DREIZACK
MONOLITHIC FORMWORK</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-10">
      <?php foreach($why as $w): ?>
      <div data-r class="border-t-2 border-dreizack-gold pt-6">
        <div class="text-dreizack-gold mb-5 [&>svg]:w-9 [&>svg]:h-9"><?= icon($w[2]) ?></div>
        <h3 class="font-heading font-bold text-white text-lg mb-2.5"><?= $w[0] ?></h3>
        <p class="text-white/70 text-[14.5px] leading-relaxed"><?= $w[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FEATURES ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

    <div class="lg:col-span-5">
      <div class="lg:sticky lg:top-28">
        <h2 class="reveal font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-5">
          Engineered into every panel, before it reaches site
        </h2>
        <p class="reveal text-[#3d4a44] text-[16px] leading-relaxed max-w-md" style="--d:100ms">
          Aluminium panels that go up quickly, come down cleanly and keep earning on the next floor.
        </p>
      </div>
    </div>

    <div class="lg:col-span-7 divide-y divide-dreizack-dark/10 border-y border-dreizack-dark/10">

      <div class="feat-row group flex gap-5 py-7">
        <div class="feat-icon shrink-0 w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center transition-colors duration-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.36L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.36L3 16"/><path d="M3 21v-5h5"/></svg>
        </div>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1">Higher number of repetitions</h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed">Panels built to be reused pour after pour without losing shape or finish.</p>
        </div>
      </div>

      <div class="feat-row group flex gap-5 py-7">
        <div class="feat-icon shrink-0 w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center transition-colors duration-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>
        </div>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1">Faster construction</h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed">Quicker assembly and strike times shorten the cycle on every floor.</p>
        </div>
      </div>

      <div class="feat-row group flex gap-5 py-7">
        <div class="feat-icon shrink-0 w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center transition-colors duration-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="9" r="4.5"/><circle cx="16" cy="15" r="4.5"/></svg>
        </div>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1">Saving on labour costs and expenses</h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed">A smaller crew handles more area, cutting site labour spend.</p>
        </div>
      </div>

      <div class="feat-row group flex gap-5 py-7">
        <div class="feat-icon shrink-0 w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center transition-colors duration-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="9" width="18" height="6" rx="0.5"/><path d="M3 3l18 18"/></svg>
        </div>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1">No wooden wastage</h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed">Reusable aluminium panels remove timber shuttering from the site entirely.</p>
        </div>
      </div>

      <div class="feat-row group flex gap-5 py-7">
        <div class="feat-icon shrink-0 w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center transition-colors duration-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 4h9a3 3 0 0 1 0 6H8"/><path d="M6 4v16"/><path d="M6 13h8"/><path d="M6 20l3-3"/></svg>
        </div>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1">Low investment</h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed">A lean upfront cost that pays back quickly across repeat use.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ============ CTA ============ -->
<section class="bg-dreizack-green">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-14 lg:py-16 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
    <h2 class="font-heading font-extrabold text-white text-2xl sm:text-3xl leading-tight max-w-xl">
      Planning a project? Talk to our technical team.
    </h2>
    <a href="contactUs.php"
       class="inline-flex items-center justify-center bg-dreizack-gold text-dreizack-dark font-heading font-bold px-7 py-3.5 rounded-lg hover:bg-white transition-colors duration-200 self-start md:self-auto">
      Request a quote
    </a>
  </div>
</section>

<?php
include "./footer.php"
?>

<!-- ============ JS ============ -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Scroll progress bar */
  const bar = document.createElement('div');
  bar.id = 'scrollProgress';
  document.body.appendChild(bar);
  const onScroll = () => {
    const h = document.documentElement.scrollHeight - innerHeight;
    bar.style.transform = `scaleX(${h > 0 ? scrollY / h : 0})`;
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (reduce) return;
  document.documentElement.classList.add('js-anim');

  /* Stagger cards within each grid */
  document.querySelectorAll('.why-card').forEach((el, i) => {
    el.classList.add('reveal');
    el.style.setProperty('--d', `${i * 110}ms`);
  });

  /* Reveal on scroll */
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
});
</script>

</body>
</html>