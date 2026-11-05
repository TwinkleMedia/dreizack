<?php
function ico($d,$c='w-6 h-6'){return '<svg class="'.$c.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';}

$feats = [
 ['Condition inspection','Components are reviewed to identify wear, damage, deformation and parts that require attention before reuse.','<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>'],
 ['Cleaning &amp; preparation','Used components are cleaned and prepared so their condition can be properly assessed and restoration can be carried out.','<path d="M4 7h16"/><path d="M6 7v12h12V7"/><path d="M9 7V4h6v3"/>'],
 ['Repair &amp; restoration','Suitable panels and components can be repaired or restored to return them to useful service.','<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17v3h3l5.3-5.3a4 4 0 0 0 5.4-5.4l-2.2 2.2-2.8-2.8z"/>'],
 ['Component replacement','Worn or unsuitable supporting components can be identified for replacement as part of the refurbishment assessment.','<path d="M12 3v18"/><path d="M3 12h18"/><path d="m5 5 14 14"/><path d="m19 5-14 14"/>'],
 ['Reuse planning','Refurbished equipment can be assessed and organised for subsequent project use based on its condition and requirements.','<path d="M4 12a8 8 0 0 1 13.7-5.6L20 8"/><path d="M20 4v4h-4"/><path d="M20 12a8 8 0 0 1-13.7 5.6L4 16"/><path d="M4 20v-4h4"/>'],
 ['Quality review','Completed refurbishment is reviewed before the equipment is considered ready for its next intended application.','<path d="M12 3 5 6v5c0 4.4 3 8.4 7 10 4-1.6 7-5.6 7-10V6z"/><path d="m9 12 2 2 4-4"/>'],
];
$steps = [
 ['Inspect','Review the condition of panels and associated components.'],
 ['Assess','Separate items requiring cleaning, repair, replacement or further review.'],
 ['Refurbish','Carry out the required restoration and component work.'],
 ['Reuse','Prepare suitable equipment for its next project application.'],
];
$benefits = [
 ['Extend usable life','Address wear and damage so suitable equipment can continue serving future projects.','<path d="M12 3v18"/><path d="M3 12h18"/>'],
 ['Reduce avoidable replacement','Identify what can be restored before deciding that equipment needs to be replaced.','<path d="M4 12h16"/><path d="m12 4 8 8-8 8"/>'],
 ['Support repeat use','Keep suitable components in circulation and organised for future construction requirements.','<path d="M6 3v18"/><path d="M18 3v18"/><path d="M3 8h18"/><path d="M3 16h18"/>'],
];
$scope = [
 ['Aluminium panels','Panels can be assessed for condition, cleanliness, damage, deformation and suitability for refurbishment.'],
 ['Pins, wedges &amp; accessories','Associated components can be reviewed alongside the main formwork system.'],
 ['Damaged components','Items showing wear or damage can be identified for repair, replacement or further technical assessment.'],
 ['Existing formwork inventory','Existing equipment can be reviewed as a complete inventory to determine an appropriate refurbishment path.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Refurbishment Program — Dreizack</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        dreizack: {
          dark: "#00482D",
          green: "#02B056",
          lime: "#A8CF45",
          yellow: "#FFF212",
          gold: "#FFCC29",
          orange: "#F58634",
        },
      },
      fontFamily: {
        heading: ["Raleway", "sans-serif"],
        body: ["Bahnschrift", "Raleway", "sans-serif"],
      },
    },
  },
};
</script>

<style>
  html{scroll-behavior:smooth}
  section[id]{scroll-margin-top:72px}
  #scrollProgress{position:fixed;top:0;left:0;height:3px;width:100%;background:#FFCC29;transform-origin:0 50%;transform:scaleX(0);z-index:60;pointer-events:none}

  .panel-grid{background-image:linear-gradient(rgba(255,255,255,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.07) 1px,transparent 1px);background-size:56px 56px}

  .hero-zoom{animation:heroZoom 12s ease-out both}
  @keyframes heroZoom{from{transform:scale(1.1)}to{transform:scale(1)}}
  .hero-rise{animation:heroRise .9s cubic-bezier(.2,.7,.2,1) both;animation-delay:var(--hd,0ms)}
  @keyframes heroRise{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}

  .js-anim .reveal{opacity:0;translate:0 24px;transition:opacity .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms),translate .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms)}
  .js-anim .reveal.in{opacity:1;translate:0 0}

  .tile:hover .tile-icon{background:#FFCC29;color:#00482D}
  :focus-visible{outline:2px solid #FFCC29;outline-offset:3px}

  @media (prefers-reduced-motion:reduce){
    html{scroll-behavior:auto}
    .hero-zoom,.hero-rise{animation:none}
    .js-anim .reveal{opacity:1!important;translate:none!important;transition:none!important}
  }
</style>
</head>

<body class="font-body bg-[#FAFAF7] antialiased">
<?php include "./navbar.php"; ?>

<!-- ============ HERO ============ -->
<section class="relative overflow-hidden bg-dreizack-dark">
  <img src="./assets/service-refurbishment-hero.jpg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1076/1600/900';" alt="" class="hero-zoom absolute inset-0 w-full h-full object-cover opacity-40">
  <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark via-dreizack-dark/85 to-dreizack-dark/30"></div>
  <div class="panel-grid absolute inset-0 opacity-60 [mask-image:linear-gradient(to_right,black,transparent_70%)]" aria-hidden="true"></div>

  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 sm:py-24 lg:py-32">
    <nav aria-label="Breadcrumb" class="hero-rise flex items-center gap-2 text-sm text-white/70" style="--hd:100ms">
      <a href="./index.php" class="hover:text-white transition-colors">Home</a>
      <span class="text-white/40">/</span>
      <span class="text-white/50">Services</span>
      <span class="text-white/40">/</span>
      <span class="text-dreizack-gold">Refurbishment Program</span>
    </nav>

    <h1 class="hero-rise font-heading font-extrabold text-white text-4xl sm:text-5xl lg:text-6xl leading-[1.05] mt-5 mb-6 max-w-3xl" style="--hd:250ms">Refurbishment Program</h1>

    <p class="hero-rise text-white/80 text-base sm:text-lg leading-relaxed max-w-xl mb-9" style="--hd:420ms">
      Extend the working life of your formwork with a structured program of inspection, restoration, repair and reliable reuse.
    </p>

    <div class="hero-rise flex flex-wrap items-center gap-4" style="--hd:580ms">
      <a href="#enquire" class="inline-flex items-center gap-2 font-heading font-bold text-[15px] text-dreizack-dark px-7 py-3.5 rounded-lg bg-dreizack-gold hover:bg-white transition-colors duration-200">
        Enquire now
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
      </a>
      <a href="#process" class="inline-flex items-center font-heading font-bold text-[15px] text-white px-7 py-3.5 rounded-lg border border-white/40 hover:bg-white hover:text-dreizack-dark transition-colors duration-200">Explore the process</a>
    </div>
  </div>
</section>

<!-- ============ OVERVIEW ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

      <div>
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-6">Restore. Reuse. Perform.</h2>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-4">A refurbishment program gives used formwork a structured path back to productive service. Panels and components can be inspected, cleaned, repaired and prepared for reuse according to their condition and project requirements.</p>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-9">The objective is simple: preserve usable equipment, address wear before it becomes a larger issue and maintain consistent formwork performance across repeated projects.</p>

        <div data-r class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-dreizack-dark/10 border border-dreizack-dark/10 rounded-xl overflow-hidden">
          <?php foreach($steps as $i=>$s): ?>
          <div class="bg-white p-5">
            <p class="font-heading font-extrabold text-dreizack-green text-3xl leading-none">0<?= $i+1 ?></p>
            <p class="font-heading font-bold text-dreizack-dark text-[15px] mt-3"><?= $s[0] ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div data-r class="relative">
        <div class="absolute -bottom-5 -right-5 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[4/3] overflow-hidden bg-dreizack-dark shadow-2xl">
          <img src="./assets/service-refurbishment-overview.jpg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1078/800/600';" alt="Formwork refurbishment" class="w-full h-full object-cover">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ WHAT WE DO ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-12 lg:mb-14">A practical refurbishment workflow</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach($feats as $f): ?>
      <div data-r class="tile bg-white rounded-xl border border-dreizack-dark/10 p-7 hover:shadow-xl transition-shadow duration-300">
        <div class="tile-icon w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center mb-5 transition-colors duration-300"><?= ico($f[2]) ?></div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-2"><?= $f[0] ?></h3>
        <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $f[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section id="process" class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-14">From used equipment to ready-to-use formwork</h2>

    <ol class="relative grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-6">
      <div class="hidden md:block absolute top-6 left-6 right-6 h-px bg-white/20" aria-hidden="true"></div>
      <?php foreach($steps as $i=>$s): $last = $i===count($steps)-1; ?>
      <li data-r class="relative">
        <span class="w-12 h-12 rounded-full flex items-center justify-center font-heading font-extrabold text-[16px] <?= $last ? 'bg-dreizack-gold text-dreizack-dark' : 'bg-dreizack-dark border border-white/30 text-dreizack-gold' ?>">0<?= $i+1 ?></span>
        <h3 class="font-heading font-bold text-white text-[19px] mt-5 mb-2"><?= $s[0] ?></h3>
        <p class="text-white/70 text-[15px] leading-relaxed max-w-[260px]"><?= $s[1] ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ BENEFITS ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

      <div data-r class="relative order-2 lg:order-1">
        <div class="absolute -bottom-5 -left-5 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[4/3] overflow-hidden bg-dreizack-dark shadow-2xl">
          <img src="./assets/service-refurbishment-process.jpg" onerror="this.onerror=null;this.src='https://picsum.photos/id/1080/800/600';" alt="Refurbishment work" class="w-full h-full object-cover">
        </div>
      </div>

      <div class="order-1 lg:order-2">
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-8">Make more value from the equipment you already have</h2>
        <div class="space-y-6">
          <?php foreach($benefits as $b): ?>
          <div data-r class="flex gap-4">
            <div class="shrink-0 w-11 h-11 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center"><?= ico($b[2],'w-5 h-5') ?></div>
            <div>
              <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-1"><?= $b[0] ?></h3>
              <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $b[1] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ SCOPE ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-12 lg:mb-14">What can be assessed?</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <?php foreach($scope as $s): ?>
      <div data-r class="flex gap-4 bg-white rounded-xl border border-dreizack-dark/10 p-6">
        <span class="shrink-0 w-8 h-8 rounded-full bg-dreizack-green/15 text-dreizack-dark flex items-center justify-center mt-0.5"><?= ico('<path d="m5 12 5 5 9-10"/>','w-4 h-4') ?></span>
        <div>
          <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-1.5"><?= $s[0] ?></h3>
          <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $s[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section id="enquire" class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-20 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
    <div data-r>
      <h2 class="font-heading font-extrabold text-white text-[28px] sm:text-[36px] leading-[1.1] mb-3">Ready to assess your existing formwork?</h2>
      <p class="text-white/70 text-[16px]">Talk to our team about a refurbishment assessment for your equipment.</p>
    </div>
    <a data-r href="contact.php" class="shrink-0 self-start lg:self-auto inline-flex items-center gap-2 font-heading font-bold text-[15px] text-dreizack-dark px-8 py-4 rounded-lg bg-dreizack-gold hover:bg-white transition-colors duration-200">
      Request a consultation
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
    </a>
  </div>
</section>

<?php include './footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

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
  const els = [...document.querySelectorAll('[data-r]')];
  els.forEach(el => {
    const sibs = [...el.parentElement.children].filter(c => c.hasAttribute('data-r'));
    el.classList.add('reveal');
    el.style.setProperty('--d', `${sibs.indexOf(el) * 100}ms`);
  });
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
  els.forEach(el => io.observe(el));
});
</script>

</body>
</html>