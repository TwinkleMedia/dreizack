<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safety Screen — Dreizack</title>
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

<!-- ============ ANIMATIONS (CSS) ============ -->
<style>
  #scrollProgress {
    position: fixed; top: 0; left: 0; height: 3px; width: 100%;
    background: #FFCC29;
    transform-origin: 0 50%; transform: scaleX(0);
    z-index: 60; pointer-events: none;
  }
  .hero-zoom { animation: heroZoom 9s ease-out both; }
  @keyframes heroZoom { from { transform: scale(1.12); } to { transform: scale(1); } }
  .hero-rise { animation: heroRise .9s cubic-bezier(.2,.7,.2,1) both; animation-delay: var(--hd, 0ms); }
  @keyframes heroRise { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }

  .js-anim .reveal {
    opacity: 0;
    translate: 0 28px;
    transition: opacity .7s cubic-bezier(.2,.7,.2,1) var(--d, 0ms),
                translate .7s cubic-bezier(.2,.7,.2,1) var(--d, 0ms),
                scale .7s cubic-bezier(.2,.7,.2,1) var(--d, 0ms);
  }
  .js-anim .reveal.from-left  { translate: -36px 0; }
  .js-anim .reveal.from-right { translate: 36px 0; }
  .js-anim .reveal.pop        { translate: 0 14px; scale: .9; }
  .js-anim .reveal.fade-only  { translate: 0 0; }
  .js-anim .reveal.in { opacity: 1; translate: 0 0; scale: 1; }

  .js-anim .icon-pop { scale: .6; transition: scale .5s cubic-bezier(.3,1.6,.5,1) calc(var(--d, 0ms) + 250ms); }
  .js-anim .in .icon-pop { scale: 1; }

  @media (prefers-reduced-motion: reduce) {
    .hero-zoom, .hero-rise { animation: none; }
    .js-anim .reveal, .js-anim .icon-pop {
      opacity: 1 !important; translate: none !important; scale: 1 !important; transition: none !important;
    }
  }
</style>
</head>
<body class="font-body bg-[#FAFAF7]">

<?php include "./navbar.php"; ?>

<?php
/* ============ CONTENT DATA (edit text here) ============ */
$stats = [['1.8 m','Vision break above working floor'],['2.5 floors','Screen height coverage'],['3 levels','Integrated working platforms']];

$lifting = [
  ['Crane handled','Screen units relocated using a crane.'],
  ['Guided and crane handled','Guided configuration with crane-assisted relocation.'],
  ['Guided electric lift','Crane-free, electric motor lifting configuration.'],
  ['Guided hydraulic','Hydraulic lifting configuration.'],
];

$benefits = [
  'Provide a visual barrier at the working level.',
  'Offer three working platform levels for peripheral work and movement of personnel.',
  'Help protect surrounding areas from falling objects.',
  'Modular assemblies with adjustable support spacing.',
  'Adaptable configurations for different building layouts and floor heights.',
  'Potential for reuse on future projects, subject to engineering review.',
  'Screen surfaces may provide space for project branding.',
];

$criteria = [
  ['Scaffold classification','Class 2, BS 1139 Part 5 (reference)'],
  ['Wind load basis','IS 875 Part 3; Mumbai example: 44 m/s'],
  ['Building height','Up to 300 m (reference)'],
  ['Fixing method','Through tie rods and/or anchor screws'],
  ['Fixing location','Wall or beam sides; slab top'],
  ['Crane-handled unit','Typically below 1.2 MT (reference)'],
  ['Guided unit','Typically below 1.6 MT (reference)'],
];

/* ---------- IMAGES ----------
   1. Put your images in the folders below.
   2. Type the file name next to each item (include the extension: .jpg / .png / .webp).
   A placeholder photo shows automatically if a file is missing or the path is wrong. */

$img_dir_platforms = './assets/safety/';            // folder for "Integrated working platforms"
$img_dir_perimeter = './assets/safety/';            // folder for "Building perimeter"

// Integrated working platforms  [title, text, file name]
$platform_items = [
  ['Vision Barrier',      'Screen coverage above the working level.',  'aa1.png'],
  ['Anti-Skid Platform',  'Metal working platform for peripheral access.', 'aa2.png'],
  ['Gap Closure',         'Hinged flap at the bottom level.',          'aa3.png'],
];

// Building perimeter  [alt text, file name]
$perimeter_items = [
  ['Building perimeter layout on a high-rise slab', 'p1.png'],
  ['Safety screen along the building edge',         'p2.png'],
];

// Builds the arrays used by the page (adds placeholder fallbacks)
$fb_p = [1080,1082,1084,1076,1078,1041];
$platforms = [];
foreach ($platform_items as $i => $p) {
  $platforms[] = [$p[0], $p[1], $img_dir_platforms . $p[2], 'https://picsum.photos/id/' . $fb_p[$i % 6] . '/600/700'];
}
$perimeter = [];
foreach ($perimeter_items as $i => $p) {
  $perimeter[] = [$p[0], $img_dir_perimeter . $p[1], 'https://picsum.photos/id/' . $fb_p[($i + 3) % 6] . '/900/600'];
}

$support = [
  'Design of safety screen system','Fabrication and material supply','Assembly and erection supervision',
  'Supervision during first lifting or relocation','Training for further lifting and safe operation',
];

$tick = '<svg class="w-4 h-4 mt-[5px] shrink-0 text-dreizack-lime" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
?>

<!-- ============ HERO ============ -->
<section class="relative overflow-hidden bg-dreizack-dark">
  <div class="absolute inset-0 overflow-hidden">
    <img src="./assets/safety-screen.jpg"
         onerror="this.onerror=null;this.src='https://picsum.photos/id/1080/1600/900';"
         alt="Safety Screen on site" class="hero-zoom w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark via-dreizack-dark/85 to-dreizack-dark/40"></div>
  </div>

  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 pt-20 pb-24 lg:pt-28 lg:pb-32">
    <nav class="hero-rise flex items-center gap-2 text-[13.5px] font-heading font-semibold text-white/60 mb-6" style="--hd:100ms">
      <a href="./index.php" class="hover:text-dreizack-gold transition-colors">Home</a>
      <span>/</span>
      <span class="text-white/40">Products</span>
      <span>/</span>
      <span class="text-dreizack-gold">Safety Screen</span>
    </nav>

    <p class="hero-rise text-dreizack-gold text-[13px] font-heading font-bold tracking-wide uppercase mb-4" style="--hd:220ms">Product</p>
    <h1 class="hero-rise font-heading font-extrabold text-white text-[36px] sm:text-[52px] leading-[1.08] max-w-2xl mb-6" style="--hd:340ms">
      Peripheral Edge Protection
    </h1>
    <p class="hero-rise text-white/75 text-[16px] sm:text-[17px] leading-relaxed max-w-xl mb-9" style="--hd:480ms">
      A modular system concept for perimeter protection and access at elevated construction levels.
    </p>

    <div class="hero-rise flex flex-wrap items-center gap-4" style="--hd:640ms">
      <a href="./contactUs.php"
         class="inline-flex items-center gap-2 font-heading font-bold text-[14.5px] text-white px-7 py-3.5 rounded-lg
                bg-gradient-to-br from-dreizack-green to-dreizack-lime
                shadow-[0_6px_16px_-6px_rgba(2,176,86,0.5)]
                hover:-translate-y-0.5 hover:shadow-[0_10px_22px_-6px_rgba(2,176,86,0.6)] hover:brightness-105
                transition-all duration-200">
        Get a Quote
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
      </a>
      <a href="./assets/Driezack_safety_Screen.pdf"
         class="inline-flex items-center gap-2 font-heading font-bold text-[14.5px] text-white px-7 py-3.5 rounded-lg
                border border-white/30 hover:bg-white/10 transition-colors duration-200">
        Download Brochure
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"></path><polyline points="7 10 12 15 17 10"></polyline><path d="M5 21h14"></path></svg>
      </a>
    </div>
  </div>
</section>

<!-- ============ SYSTEM CONCEPT ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

      <div class="ov-text">
        <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">System Concept</p>
        <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-5">
          A protective enclosure around the building perimeter
        </h2>
        <p class="text-[#5a655f] text-[15px] leading-relaxed mb-4">
          Modular frames, integrated working platforms and corrugated perforated screen sheets form a protective enclosure around the building perimeter.
        </p>
        <p class="text-[#5a655f] text-[15px] leading-relaxed mb-8">
          The reference system combines a vision barrier above the working floor with coverage across multiple levels.
        </p>

        <div class="ov-stats grid grid-cols-3 gap-6">
          <?php foreach ($stats as $s): ?>
          <div>
            <p class="font-heading font-extrabold text-dreizack-dark text-[26px] sm:text-[28px]"><?= $s[0] ?></p>
            <p class="text-[#5a655f] text-[13px]"><?= $s[1] ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="ov-img relative aspect-[4/3] rounded-2xl overflow-hidden">
        <img src="./assets/g7.png"
             onerror="this.onerror=null;this.src='https://picsum.photos/id/1082/800/600';"
             alt="Safety screen system mounted on building perimeter" class="w-full h-full object-cover">
      </div>

    </div>
  </div>
</section>

<!-- ============ LIFTING & RELOCATION ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Handling</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">Lifting &amp; relocation</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">Four handling configurations described in the safety-screen reference.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      <?php foreach ($lifting as $i => $l): ?>
      <div class="feat-card flex bg-white border border-dreizack-dark/10 rounded-2xl overflow-hidden hover:border-dreizack-green/40 hover:shadow-[0_20px_40px_-20px_rgba(0,72,45,0.25)] hover:-translate-y-1.5 transition-all duration-300">
        <div class="shrink-0 w-20 sm:w-24 bg-dreizack-dark flex items-center justify-center font-heading font-extrabold text-dreizack-gold text-[26px]"><?= sprintf('%02d', $i + 1) ?></div>
        <div class="p-6">
          <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-1.5"><?= $l[0] ?></h3>
          <p class="text-[#5a655f] text-[14px] leading-relaxed"><?= $l[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ SAFETY WITH PRODUCTIVITY ============ -->
<section class="relative bg-dreizack-dark">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-gold text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Benefits</p>
      <h2 class="font-heading font-extrabold text-white text-[28px] sm:text-[34px] leading-[1.15] mb-4">Safety with productivity</h2>
      <p class="text-white/70 text-[15px] leading-relaxed">Design objectives and potential benefits of modular peripheral protection.</p>
    </div>
    <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-4">
      <?php foreach ($benefits as $b): ?>
      <li class="pt-item flex gap-3 p-4 rounded-xl bg-white/5 border border-white/10 text-white text-[15px] leading-relaxed"><?= $tick ?><span><?= $b ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ============ DESIGN & FIXING CRITERIA ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Specifications</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">Design &amp; fixing criteria</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">Reference design parameters for engineering discussion.</p>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-dreizack-dark/10">
      <table class="w-full text-left border-collapse min-w-[560px]">
        <thead>
          <tr class="bg-dreizack-dark text-white">
            <th class="px-6 py-4 font-heading font-bold text-[13.5px] w-1/3">Parameter</th>
            <th class="px-6 py-4 font-heading font-bold text-[13.5px]">Reference details</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-dreizack-dark/10">
          <?php foreach ($criteria as $i => $r): ?>
          <tr class="spec-row <?= $i % 2 ? 'bg-white' : 'bg-[#f7f8f6]' ?>">
            <td class="px-6 py-4 font-heading font-semibold text-dreizack-dark text-[14.5px]"><?= $r[0] ?></td>
            <td class="px-6 py-4 text-[#5a655f] text-[14.5px]"><?= $r[1] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="text-[#8a938d] text-[13px] mt-4">*Specifications vary by project design and are engineered to site-specific drawings.</p>
  </div>
</section>

<!-- ============ INTEGRATED WORKING PLATFORMS ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Access</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">Integrated working platforms</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">Reference details showing access, anti-skid surfaces and perimeter gap closure.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <?php foreach ($platforms as $p): ?>
      <div class="plat-card group bg-white border border-dreizack-dark/10 rounded-2xl overflow-hidden">
        <div class="aspect-[4/5] overflow-hidden bg-dreizack-dark">
          <img src="<?= $p[2] ?>" onerror="this.onerror=null;this.src='<?= $p[3] ?>';" alt="<?= $p[0] ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="p-6">
          <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-1.5"><?= $p[0] ?></h3>
          <p class="text-[#5a655f] text-[14px] leading-relaxed"><?= $p[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ BUILDING PERIMETER ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Layouts</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">Building perimeter</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">Illustrative layouts for high-rise construction and complex building geometry.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
      <?php foreach ($perimeter as $g): ?>
      <div class="gallery-item aspect-[3/2] rounded-xl overflow-hidden bg-dreizack-dark">
        <img src="<?= $g[1] ?>" onerror="this.onerror=null;this.src='<?= $g[2] ?>';" alt="<?= $g[0] ?>" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FROM DESIGN TO SITE SUPPORT ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Our Scope</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">From design to site support</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">Reference scope for discussion and agreement on project responsibilities.</p>
    </div>
    <ol class="grid grid-cols-1 gap-4 max-w-3xl">
      <?php foreach ($support as $i => $s): ?>
      <li class="step-item flex items-center gap-4 p-5 rounded-xl bg-white border border-dreizack-dark/10">
        <span class="shrink-0 w-10 h-10 rounded-full bg-dreizack-lime text-dreizack-dark font-heading font-extrabold text-[14px] flex items-center justify-center"><?= sprintf('%02d', $i + 1) ?></span>
        <span class="font-heading font-semibold text-dreizack-dark text-[15.5px] leading-snug"><?= $s ?></span>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ CTA BANNER ============ -->
<section id="enquire" class="relative bg-dreizack-dark">
  <div class="cta-inner max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-20 flex flex-col lg:flex-row items-center justify-between gap-8">
    <div>
      <h2 class="font-heading font-extrabold text-white text-[26px] sm:text-[32px] leading-[1.15] mb-2">
        Ready to spec Safety Screen for your next project?
      </h2>
      <p class="text-white/65 text-[15px]">Get a technical consultation and a project-specific quote from our team.</p>
    </div>
    <a href="./contactUs.php"
       class="shrink-0 inline-flex items-center gap-2 font-heading font-bold text-[14.5px] text-white px-7 py-3.5 rounded-lg
              bg-gradient-to-br from-dreizack-green to-dreizack-lime
              shadow-[0_6px_16px_-6px_rgba(2,176,86,0.5)]
              hover:-translate-y-0.5 hover:shadow-[0_10px_22px_-6px_rgba(2,176,86,0.6)] hover:brightness-105
              transition-all duration-200">
      Request a Quote
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
    </a>
  </div>
</section>

<?php include "./footer.php"; ?>

<!-- ============ ANIMATIONS (JS) ============ -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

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

  const reveal = (els, cls = '', step = 90) =>
    els.forEach((el, i) => {
      el.classList.add('reveal');
      cls.split(' ').filter(Boolean).forEach(c => el.classList.add(c));
      el.style.setProperty('--d', `${i * step}ms`);
    });

  $$('.sec-head').forEach(h => reveal([...h.children], '', 110));

  const ovText = document.querySelector('.ov-text');
  if (ovText) reveal([...ovText.children], '', 100);
  const ovImg = document.querySelector('.ov-img');
  if (ovImg) reveal([ovImg], 'from-right');

  const group = (sel, cls, step) => {
    const groups = new Map();
    $$(sel).forEach(el => {
      if (!groups.has(el.parentElement)) groups.set(el.parentElement, []);
      groups.get(el.parentElement).push(el);
    });
    groups.forEach(list => reveal(list, cls, step));
  };
  group('.feat-card', '', 100);
  group('.app-item', 'pop', 80);
  group('.gallery-item', 'pop', 100);
  group('.step-item', '', 90);
  group('.pt-item', '', 70);
  group('.plat-card', 'pop', 100);
  group('.spec-row', 'fade-only', 40);

  const cta = document.querySelector('.cta-inner');
  if (cta) reveal([...cta.children], '', 150);

  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target;
      el.classList.add('in');
      io.unobserve(el);
      const delay = parseFloat(el.style.getPropertyValue('--d')) || 0;
      setTimeout(() => {
        el.classList.remove('reveal', 'from-left', 'from-right', 'pop', 'fade-only', 'in');
        el.style.removeProperty('--d');
      }, delay + 1100);
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

  $$('.reveal').forEach(el => io.observe(el));
});
</script>

</body>
</html>