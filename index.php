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
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dreizack</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="style.css">
<script src="./script.js"></script>

<style>
  #scrollProgress{position:fixed;top:0;left:0;height:3px;width:100%;background:#f5b800;transform-origin:0 50%;transform:scaleX(0);z-index:60;pointer-events:none}

  /* Formwork-panel grid motif (same as About page) */
  .panel-grid{background-image:linear-gradient(rgba(255,255,255,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.07) 1px,transparent 1px);background-size:56px 56px}

  /* Hero: slow push-in on the active slide */
  #carouselTrack img{transform:scale(1);will-change:transform}
  #carouselTrack img.is-active{animation:heroPush 6.5s ease-out forwards}
  @keyframes heroPush{from{transform:scale(1)}to{transform:scale(1.08)}}

  /* Hero text: one load sequence */
  .hero-rise{animation:heroRise .9s cubic-bezier(.2,.7,.2,1) both;animation-delay:var(--hd,0ms)}
  @keyframes heroRise{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}

  /* Scroll reveal */
  .js-anim .reveal{opacity:0;translate:0 24px;transition:opacity .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms),translate .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms)}
  .js-anim .reveal.in{opacity:1;translate:0 0}

  .feat-tile:hover .feat-icon{background:#f5b800;color:#0b1f17}
  :focus-visible{outline:2px solid #f5b800;outline-offset:3px}

  @media (prefers-reduced-motion:reduce){
    #carouselTrack img.is-active,.hero-rise{animation:none}
    .js-anim .reveal{opacity:1!important;translate:none!important;transition:none!important}
  }
</style>
</head>
<body class="font-body bg-[#FAFAF7] min-h-screen antialiased">
<?php include "./navbar.php" ?>

<!-- ============ HERO CAROUSEL ============ -->
<section class="relative w-full h-[320px] sm:h-[420px] md:h-[520px] lg:h-[640px] overflow-hidden bg-dreizack-dark">
  <div id="carouselTrack" class="flex h-full w-full transition-transform duration-700 ease-in-out">
    <img src="./assets/banner1.webp" alt="" class="w-full h-full object-cover flex-shrink-0">
    <img src="./assets/banner2.webp" alt="" class="w-full h-full object-cover flex-shrink-0">
    <img src="./assets/banner3.jpg" alt="" class="w-full h-full object-cover flex-shrink-0">
    <img src="./assets/banner4.jpg" alt="" class="w-full h-full object-cover flex-shrink-0">
  </div>

  <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark/90 via-dreizack-dark/55 to-transparent pointer-events-none"></div>
  <div class="panel-grid absolute inset-0 opacity-50 pointer-events-none [mask-image:linear-gradient(to_right,black,transparent_65%)]" aria-hidden="true"></div>

  <div class="absolute inset-0 flex items-center pointer-events-none">
    <div class="max-w-[1240px] w-full mx-auto px-6 sm:px-8 sm:pl-20 lg:pl-8">
      <h1 class="hero-rise font-heading font-extrabold text-white text-[28px] sm:text-4xl lg:text-6xl leading-[1.08] max-w-2xl" style="--hd:150ms">
        Aluminium formwork for modern RCC construction
      </h1>
      <p class="hero-rise hidden sm:block mt-5 max-w-lg text-white/80 text-lg leading-relaxed" style="--hd:350ms">
        Monolithic, modular and climbing systems, designed and supported from Mumbai.
      </p>
      <div class="hero-rise mt-6 sm:mt-8 flex flex-wrap gap-3 pointer-events-auto" style="--hd:550ms">
        <a href="./aluminiumProducts.php" class="bg-dreizack-gold text-dreizack-dark font-heading font-bold px-6 py-3 rounded-lg hover:bg-white transition-colors">View products</a>
        <a href="contact.php" class="hidden sm:inline-block border border-white/40 text-white font-heading font-bold px-6 py-3 rounded-lg hover:bg-white hover:text-dreizack-dark transition-colors">Contact us</a>
      </div>
    </div>
  </div>

  <button id="prevBtn" aria-label="Previous slide" class="hidden sm:flex absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-11 h-11 items-center justify-center rounded-full bg-white/70 hover:bg-white text-dreizack-dark backdrop-blur-sm shadow-md transition-colors">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
  </button>
  <button id="nextBtn" aria-label="Next slide" class="hidden sm:flex absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-11 h-11 items-center justify-center rounded-full bg-white/70 hover:bg-white text-dreizack-dark backdrop-blur-sm shadow-md transition-colors">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
  </button>

  <div id="dots" class="absolute bottom-14 sm:bottom-16 left-1/2 -translate-x-1/2 flex gap-2 z-10">
    <?php for($i=0;$i<4;$i++): ?>
    <button class="dot w-2.5 h-2.5 rounded-full <?= $i?'bg-white/60 hover:bg-white':'bg-white scale-125' ?> transition-all" data-index="<?= $i ?>" aria-label="Go to slide <?= $i+1 ?>"></button>
    <?php endfor; ?>
  </div>
</section>

<!-- ============ STAT STRIP ============ -->
<section class="relative z-10 -mt-10">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-dreizack-dark/10 rounded-xl overflow-hidden shadow-xl border border-dreizack-dark/10">
      <?php foreach([['2017','Established in Mumbai'],['18+','Years of formwork expertise'],['9','Stages from raw material to dispatch'],['2','Core products, 3 support services']] as $s): ?>
      <div class="bg-white p-5 sm:p-7">
        <p class="font-heading font-extrabold text-dreizack-green text-3xl sm:text-4xl leading-none"><?= $s[0] ?></p>
        <p class="text-[#5a655f] text-[13.5px] sm:text-[14.5px] mt-2 leading-snug"><?= $s[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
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
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] lg:text-[46px] leading-[1.1] mb-6 max-w-xl">Technical advantage in modern construction</h2>
        <div class="space-y-4 max-w-xl text-[#3d4a44] text-[16px] leading-[1.75]">
          <p data-r>Dreizack Formwork Solutions (DFS), based in Mumbai and established in April 2017, provides innovative and reliable solutions for the construction industry. With over 18 years of expertise in Monolithic, Modular and Climbing Formwork Systems, as well as Scaffoldings, we deliver efficient solutions for modern RCC structures.</p>
          <p data-r>DFS works closely with leading technology and manufacturing partners to provide engineered, cost-effective, and high-quality formwork solutions. Through strong collaboration and technical expertise, we aim to support the advancement of modern civil engineering and construction practices.</p>
        </div>
        <div data-r class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-px bg-dreizack-dark/10 border border-dreizack-dark/10 rounded-xl overflow-hidden">
          <?php foreach([['18+ years experience','Expertise across multiple formwork and construction systems.'],['Engineered solutions','Cost-effective and technically advanced for modern construction.'],['Trusted partnerships','Strong collaboration with technology and manufacturing partners.']] as $f): ?>
          <div class="bg-white p-5">
            <p class="font-heading font-bold text-dreizack-dark text-[15px] mb-1"><?= $f[0] ?></p>
            <p class="text-[#5a655f] text-[13.5px] leading-relaxed"><?= $f[1] ?></p>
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
    <h2 data-r class="font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-14">Built on precision, backed by people who show up</h2>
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

<!-- ============ PRODUCTS ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="max-w-xl mb-12 lg:mb-14">
      <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-4">Engineered systems built for the site</h2>
      <p data-r class="text-[#3d4a44] text-[16px] leading-relaxed">Two core products, engineered to hold their line across every vertical element on site, from core walls to the smallest column.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 lg:gap-10">
      <?php
      card('./aluminiumProducts.php','./assets/alumframe.jpg','Aluminium Formwork product','Aluminium Formwork','https://picsum.photos/id/1076/700/560');
      card('./product-safety-screen.php','./assets/safety-screen.jpg','Safety Screen product','Safety Screen','https://picsum.photos/id/1080/700/560');
      ?>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="max-w-xl mb-12 lg:mb-14">
      <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-4">Support that goes beyond the system</h2>
      <p data-r class="text-[#3d4a44] text-[16px] leading-relaxed">From extending the life of your existing formwork to reshaping it for a new project, our team stays involved long after installation.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
      <?php
      card('./service-refurbishment-program.php','./assets/service1.jpg','Refurbishment Program service','Refurbishment Program','https://picsum.photos/id/1076/700/560');
      card('./service-formwork-redesigning.php','./assets/redesignFreame1.jpg','Formwork Re-designing service','Formwork Re-designing','https://picsum.photos/id/1080/700/560');
      card('./service-aluminium-formwork-rental.php','./assets/service3.jpg','Aluminium Formwork Rental service','Aluminium Formwork Rental','https://picsum.photos/id/1048/700/560');
      ?>
    </div>
  </div>
</section>

<!-- ============ MANUFACTURING PROCESS ============ -->
<section class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center mb-16 lg:mb-20">
      <div class="lg:col-span-6" data-r>
        <h2 class="font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-lg">From raw aluminium to a dispatch-ready panel</h2>
        <p class="text-white/70 text-[16px] leading-relaxed mt-5 max-w-md">Every panel passes the same nine stages, ending in a QR scan so each one can be tracked.</p>
      </div>
      <div class="lg:col-span-6 relative" data-r>
        <div class="absolute -bottom-4 -right-4 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[16/10] w-full overflow-hidden shadow-2xl">
          <img src="./assets/process.png" onerror="this.onerror=null;this.src='https://picsum.photos/id/1050/900/560';" alt="Dreizack manufacturing facility producing aluminium formwork panels" class="w-full h-full object-cover">
        </div>
      </div>
    </div>

    <ol class="relative grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-9 gap-y-10 gap-x-2">
      <div class="hidden lg:block absolute top-6 left-6 right-6 h-px bg-white/20" aria-hidden="true"></div>
      <?php foreach($steps as $i=>$s): $last = $i===count($steps)-1; ?>
      <li data-r class="relative flex flex-col items-center text-center px-1">
        <span class="w-12 h-12 rounded-full flex items-center justify-center font-heading font-extrabold text-[16px] <?= $last ? 'bg-dreizack-gold text-dreizack-dark' : 'bg-dreizack-dark border border-white/30 text-dreizack-gold' ?>"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
        <span class="mt-3 text-white text-[13.5px] font-heading font-semibold leading-snug"><?= $s ?></span>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ PROJECTS ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12 lg:mb-14">
      <div class="max-w-xl">
        <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] mb-4">Projects built on the Dreizack system</h2>
        <p data-r class="text-[#3d4a44] text-[16px] leading-relaxed">Where our tie-plate and panel systems have gone to work, across residential towers, commercial builds and infrastructure sites.</p>
      </div>
      <a href="./projects.html" class="shrink-0 inline-flex items-center gap-2 bg-dreizack-dark text-white font-heading font-bold text-[14px] px-5 py-3 rounded-lg hover:bg-dreizack-green transition-colors w-fit">
        View all projects
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
      </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
      <?php
      card('./project-skyline-residency.html','./assets/project-01.jpg','Skyline Residency Towers project','Skyline Residency','https://picsum.photos/id/1041/700/560','G+42 Residential Tower','Pune, Maharashtra · Shear walls, columns');
      card('./project-riverfront-business-park.html','./assets/project-02.jpg','Riverfront Business Park project','Riverfront Business Park','https://picsum.photos/id/1048/700/560','Commercial Complex','Navi Mumbai, Maharashtra · Lift-core walls, retaining walls');
      card('./project-metro-viaduct.html','./assets/project-03.jpg','Metro viaduct infrastructure project','Metro Viaduct Extension','https://picsum.photos/id/1069/700/560','Infrastructure','Pune, Maharashtra · Columns, staircase');
      ?>
    </div>
  </div>
</section>

<!-- ============ FEATURES ============ -->
<section class="relative bg-[#f1f3ef]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <h2 data-r class="font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-12 lg:mb-14">Engineered into every panel, before it reaches site</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach($feats as $f): ?>
      <div data-r class="feat-tile bg-white rounded-xl border border-dreizack-dark/10 p-7">
        <div class="feat-icon w-12 h-12 rounded-lg bg-dreizack-dark text-dreizack-gold flex items-center justify-center mb-5 transition-colors duration-300"><?= icon($f[2]) ?></div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[18px] mb-2"><?= $f[0] ?></h3>
        <p class="text-[#5a655f] text-[15px] leading-relaxed"><?= $f[1] ?></p>
      </div>
      <?php endforeach; ?>
      <div data-r class="rounded-xl bg-dreizack-green p-7 flex flex-col justify-between gap-6">
        <h3 class="font-heading font-extrabold text-white text-[22px] leading-snug">Planning a project? Talk to our technical team.</h3>
        <a href="contact.php" class="self-start bg-dreizack-gold text-dreizack-dark font-heading font-bold px-6 py-3 rounded-lg hover:bg-white transition-colors">Request a quote</a>
      </div>
    </div>
  </div>
</section>

<?php include "./footer.php" ?>

<!-- Carousel (unchanged logic) -->
<script>
(function () {
  const track = document.getElementById('carouselTrack');
  if (!track) return;
  const totalSlides = track.children.length;
  const dots = document.querySelectorAll('#dots .dot');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  let current = 0, autoSlide;
  const AUTO_DELAY = 4000;

  function goTo(index) {
    current = (index + totalSlides) % totalSlides;
    track.style.transform = `translateX(-${current * 100}%)`;
    dots.forEach((d, i) => {
      d.classList.toggle('bg-white', i === current);
      d.classList.toggle('scale-125', i === current);
      d.classList.toggle('bg-white/60', i !== current);
    });
  }
  const startAuto = () => { autoSlide = setInterval(() => goTo(current + 1), AUTO_DELAY); };
  const resetAuto = () => { clearInterval(autoSlide); startAuto(); };

  if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); resetAuto(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
  dots.forEach(dot => dot.addEventListener('click', () => { goTo(parseInt(dot.dataset.index)); resetAuto(); }));
  goTo(0);
  startAuto();
})();
</script>

<!-- Animations -->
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

  /* Hero push-in synced to the carousel */
  const track = document.getElementById('carouselTrack');
  if (track) {
    const imgs = [...track.children];
    const sync = () => {
      const m = /translateX\(-?([\d.]+)%\)/.exec(track.style.transform || '');
      const idx = m ? Math.round(parseFloat(m[1]) / 100) : 0;
      imgs.forEach((img, i) => {
        img.classList.remove('is-active');
        if (i === idx) { void img.offsetWidth; img.classList.add('is-active'); }
      });
    };
    new MutationObserver(sync).observe(track, { attributes: true, attributeFilter: ['style'] });
    sync();
  }

  /* Reveal on scroll, staggered among siblings */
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