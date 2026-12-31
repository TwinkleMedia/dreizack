<?php
function ico($d,$c='w-6 h-6'){return '<svg class="'.$c.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';}

// Hero / overview steps
$steps = [['Inspect'],['Repair'],['Refurbish'],['Reuse']];

// Comprehensive repair & refurbishment  [title, text, icon]
$repairs = [
 ['Panel repair','Assessment and repair of suitable damaged or deformed aluminium formwork panels.','<rect x="3" y="3" width="18" height="18" rx="1"/><path d="M12 3v18M3 12h18"/>'],
 ['Welding &amp; joint repair','Repair of eligible welds, joints and connected components by appropriate qualified personnel.','<path d="m5 19 7-7"/><path d="m9 7 4 4"/><path d="M14 4l1 2M18 8l2 1M17 3v2"/><path d="M3 21h8"/>'],
 ['Dent &amp; damage rectification','Evaluation and rectification of repairable dents, bends and localised damage.','<rect x="5" y="4" width="14" height="6" rx="1"/><path d="M12 10v10"/>'],
 ['Rib &amp; stiffener repair','Inspection and repair of suitable ribs, stiffeners and supporting sections.','<path d="M6 4h12M6 20h12M12 4v16"/>'],
 ['Pin, wedge &amp; accessory check','Inspection, sorting and replacement recommendations for worn or damaged connecting accessories.','<rect x="4" y="3" width="5" height="18" rx="1"/><path d="M15 3h4l-2 18h-2z"/>'],
 ['Cleaning &amp; surface restoration','Removal of concrete residue and build-up using suitable methods, followed by condition review.','<path d="M12 3v7"/><path d="M7 10h10l2 10H5z"/><path d="M9 14v3M12 14v3M15 14v3"/>'],
 ['Alignment &amp; dimension check','Checking panel geometry and dimensions to identify distortion or fitment concerns.','<rect x="2" y="8" width="20" height="8" rx="1"/><path d="M6 8v4M10 8v3M14 8v4M18 8v3"/>'],
];

$components_l = ['Aluminium wall panels','Slab and deck panels','Beam panels and beam components','Column panels'];
$components_r = ['Corner and infill panels','Ribs, stiffeners and support sections','Pins, wedges and other compatible accessories','Other compatible aluminium formwork components'];

// Benefits  [title, text, icon]
$benefits = [
 ['Extend useful service life','Suitable repairs can help keep serviceable components in use for longer.','<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
 ['Reduce avoidable replacement','Repair assessment can help identify components that may be restored instead of replaced.','<path d="M4 12a8 8 0 0 1 13.7-5.6L20 8"/><path d="M20 4v4h-4"/><path d="M20 12a8 8 0 0 1-13.7 5.6L4 16"/><path d="M4 20v-4h4"/>'],
 ['Improve material readiness','Cleaning, sorting and inspection can help prepare suitable components for future deployment.','<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="m9 14 2 2 4-4"/>'],
 ['Support cost control','Repairing eligible items may reduce replacement expenditure, depending on condition and repair scope.','<circle cx="12" cy="12" r="9"/><path d="M8 8h8M8 12h8M10 8c4 0 4 5 0 5l4 4"/>'],
 ['Better inventory visibility','Inspection and segregation help distinguish serviceable, repairable and rejected materials.','<rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="8" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/>'],
 ['Responsible material use','Refurbishment supports reuse where technically appropriate and safe.','<path d="M5 19C5 10 10 5 20 4c0 10-5 15-14 15z"/><path d="M5 19 13 11"/>'],
];

// Process  [title, text]
$process = [
 ['Material receipt','Receive and identify the components submitted for inspection, with quantity and system details.'],
 ['Initial inspection','Check visible damage, corrosion, distortion, concrete build-up and accessory condition.'],
 ['Repair assessment','Classify items as suitable for repair, requiring further technical review or not suitable for repair.'],
 ['Repair &amp; refurbishment','Carry out the agreed repair, cleaning or restoration work within the approved scope.'],
 ['Quality &amp; dimension check','Review completed work against agreed acceptance criteria and applicable system requirements.'],
 ['Sorting &amp; handover','Segregate completed, pending and rejected items and coordinate handover with the client.'],
];

$partner = [
 'Project- and batch-based repair assessment','Clear communication on repair feasibility','Focus on workmanship and material care',
 'Sorting of serviceable, repairable and rejected items','Repair scope discussed before work begins',
 'Coordination around client timelines and priorities','A responsible approach to reuse and material lifecycle',
];
$support = [
 'Real estate developers and builders','Civil construction contractors','Aluminium formwork rental companies',
 'Formwork system owners and suppliers','Construction project and site teams',
];
$tri = '<svg class="w-3.5 h-3.5 mt-[6px] shrink-0 text-dreizack-lime" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 4l14 8-14 8z"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Repairing &amp; Refurbishment — Dreizack</title>
<link rel="icon" href="./favicon.ico" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" href="./favicon-96.png" sizes="96x96">
<link rel="apple-touch-icon" href="./apple-touch-icon.png">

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
      <span class="text-dreizack-gold">Repairing &amp; Refurbishment</span>
    </nav>

    <h1 class="hero-rise font-heading font-extrabold text-white text-4xl sm:text-5xl lg:text-6xl leading-[1.05] mt-5 mb-6 max-w-3xl" style="--hd:250ms">Aluminium Formwork Repairing &amp; Refurbishment</h1>

    <p class="hero-rise text-white/80 text-base sm:text-lg leading-relaxed max-w-xl mb-9" style="--hd:420ms">
      Giving your aluminium formwork a new life through careful inspection, repair and refurbishment.
    </p>

    <div class="hero-rise flex flex-wrap items-center gap-4" style="--hd:580ms">
      <a href="./contactUs.php" class="inline-flex items-center gap-2 font-heading font-bold text-[15px] text-dreizack-dark px-7 py-3.5 rounded-lg bg-dreizack-gold hover:bg-white transition-colors duration-200">
        Enquire now
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
      </a>
     <a href="./assets/Repairing_Aluminium Framework.pdf"
         class="inline-flex items-center gap-2 font-heading font-bold text-[14.5px] text-white px-7 py-3.5 rounded-lg
                border border-white/30 hover:bg-white/10 transition-colors duration-200">
        Download Brochure
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"></path><polyline points="7 10 12 15 17 10"></polyline><path d="M5 21h14"></path></svg>
      </a>
    </div>
  </div>
</section>

<!-- ============ OVERVIEW ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

      <div>
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-6">Restore. Repair. Reuse.</h2>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-4">Repair scope is determined after physical inspection, component identification and assessment against applicable system requirements.</p>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-9">Repair and refurbishment can support material readiness and responsible reuse, so you get more from the formwork you already own.</p>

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
          <img src="./assets/repair1.png" onerror="this.onerror=null;this.src='https://picsum.photos/id/1078/800/600';" alt="Aluminium formwork repair and refurbishment" class="w-full h-full object-cover">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ COMPREHENSIVE REPAIR ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-5">Comprehensive repair &amp; refurbishment</h2>
    <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] max-w-2xl mb-12 lg:mb-14">Repair scope is determined after physical inspection, component identification and assessment against applicable system requirements.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach($repairs as $f): ?>
      <div data-r class="tile bg-white rounded-xl border border-dreizack-dark/10 p-7 hover:shadow-xl transition-shadow duration-300">
        <div class="tile-icon w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center mb-5 transition-colors duration-300"><?= ico($f[2]) ?></div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-2"><?= $f[0] ?></h3>
        <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $f[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <p data-r class="mt-10 max-w-3xl border-l-4 border-dreizack-lime pl-5 text-[#3d4a44] text-[15px] leading-relaxed">All repairs are subject to technical assessment. Components that are unsafe, excessively damaged or unsuitable for repair should be rejected or referred for engineering review.</p>
  </div>
</section>

<!-- ============ CARE FOR COMPONENTS ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

      <div data-r class="relative order-2 lg:order-1">
        <div class="absolute -bottom-5 -left-5 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[4/3] overflow-hidden bg-dreizack-dark shadow-2xl">
          <img src="./assets/repair2.png" onerror="this.onerror=null;this.src='https://picsum.photos/id/1080/800/600';" alt="Wall, slab, corner and infill formwork panels" class="w-full h-full object-cover">
        </div>
      </div>

      <div class="order-1 lg:order-2">
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-5">Care for your formwork components</h2>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-8">We can assess a range of aluminium formwork components, subject to system type, condition and repair feasibility.</p>
        <ul data-r class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3">
          <?php foreach(array_merge($components_l,$components_r) as $c): ?>
          <li class="flex gap-3 text-[#3d4a44] text-[15px] leading-relaxed"><?= $tri ?><span><?= $c ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- ============ INSPECTION BEFORE REPAIR ============ -->
<section class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-14 lg:py-16">
    <h2 data-r class="font-heading font-extrabold text-white text-[26px] sm:text-[32px] leading-[1.15] mb-3">Inspection before repair</h2>
    <p data-r class="text-white/75 text-[16px] leading-[1.75] max-w-3xl">A component's material condition, dimensions, connections and structural integrity should be reviewed before deciding on a repair method. Critical or load-bearing damage requires competent technical evaluation.</p>
  </div>
</section>

<!-- ============ BENEFITS ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-5">Make the most of your existing formwork</h2>
    <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] max-w-2xl mb-12 lg:mb-14">Repair and refurbishment can support material readiness and responsible reuse.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach($benefits as $b): ?>
      <div data-r class="tile bg-white rounded-xl border border-dreizack-dark/10 p-7 hover:shadow-xl transition-shadow duration-300">
        <div class="tile-icon w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center mb-5 transition-colors duration-300"><?= ico($b[2]) ?></div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-2"><?= $b[0] ?></h3>
        <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $b[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <p data-r class="mt-10 max-w-3xl border-l-4 border-dreizack-lime pl-5 text-[#3d4a44] text-[15px] leading-relaxed">Repair decisions must always prioritise safety, system compatibility and manufacturer or engineering requirements.</p>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section id="process" class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-5">A clear process. Controlled work.</h2>
    <p data-r class="text-white/70 text-[16px] leading-[1.75] max-w-2xl mb-14">From material receipt to sorting and handover, with an agreed scope at each stage.</p>

    <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
      <?php foreach($process as $i=>$s): $last = $i===count($process)-1; ?>
      <li data-r class="relative">
        <span class="w-12 h-12 rounded-full flex items-center justify-center font-heading font-extrabold text-[16px] <?= $last ? 'bg-dreizack-gold text-dreizack-dark' : 'bg-dreizack-dark border border-white/30 text-dreizack-gold' ?>">0<?= $i+1 ?></span>
        <h3 class="font-heading font-bold text-white text-[19px] mt-5 mb-2"><?= $s[0] ?></h3>
        <p class="text-white/70 text-[15px] leading-relaxed max-w-[320px]"><?= $s[1] ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ PRACTICAL PARTNER ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20">

      <div>
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-5">A practical partner for formwork maintenance</h2>
        <p data-r class="text-[#3d4a44] text-[16px] leading-[1.75] mb-8">Repair assessment and coordination around your material and project needs.</p>
        <ul class="space-y-3 rounded-xl bg-dreizack-dark p-7">
          <?php foreach($partner as $p): ?>
          <li data-r class="flex gap-3 text-white text-[15px] leading-relaxed"><?= $tri ?><span><?= $p ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.1] mb-6">Who can we support?</h2>
        <ul class="space-y-3 mb-8">
          <?php foreach($support as $s): ?>
          <li data-r class="flex items-center gap-3 bg-[#f1f3ef] rounded-xl border border-dreizack-dark/10 px-5 py-4">
            <span class="shrink-0 w-8 h-8 rounded-full bg-dreizack-green/15 text-dreizack-dark flex items-center justify-center"><?= ico('<path d="m5 12 5 5 9-10"/>','w-4 h-4') ?></span>
            <span class="font-heading font-semibold text-dreizack-dark text-[15.5px]"><?= $s ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <p data-r class="text-[#3d4a44] text-[15px] leading-[1.75]">Whether you have a single batch or recurring maintenance requirements, we can discuss an inspection and repair plan suited to your material and project needs.</p>
      </div>

    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section id="enquire" class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-20 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
    <div data-r>
      <h2 class="font-heading font-extrabold text-white text-[28px] sm:text-[36px] leading-[1.1] mb-3">Ready to assess your existing formwork?</h2>
      <p class="text-white/70 text-[16px]">Talk to our team about a repair and refurbishment assessment for your equipment.</p>
    </div>
    <a data-r href="contactUs.php" class="shrink-0 self-start lg:self-auto inline-flex items-center gap-2 font-heading font-bold text-[15px] text-dreizack-dark px-8 py-4 rounded-lg bg-dreizack-gold hover:bg-white transition-colors duration-200">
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