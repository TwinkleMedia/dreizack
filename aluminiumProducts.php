<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aluminium Formwork — Dreizack</title>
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

// Monolithic system
$mono_points = [
  'PU premium form finish',
  'T6 6061 alloy of aluminium',
  'Full-welded L-extrusion and FSW',
  '8 support stiffeners per standard panel and side rail, so no undulation forms',
  'Dimension, alignment and hole accuracy',
];
$mono_sizes = ['600 × 100','600 × 1200','600 × 2400','450 × 1200','450 × 2400','450 × 2700'];

// Vertical (Alu-Tie) system
$vert_apps = ['Shear Walls','Retaining Walls','Lift-core Walls','Rectangular / Round Columns','Staircase'];
$vert_features = [
  'Aluminium panels in multiple sizes','Robotic & friction welding','Safety in execution','System weight of 19 kg/sqm',
  'Extrusion panel of AL6061-T6','Perfect panel geometry','Standardised panel sizes','High-precision welding in manufacturing',
  '8 heavy support stiffeners per standard panel','Panel load capacity of 80 kN/sqm','Crane-independent system',
  'Repairable at site or factory','Higher number of repetitions','Applicable to any vertical application',
];
$vert_benefits = [
  'Higher number of repetitions','Form finishes without honeycombing','Faster construction','Value addition to existing process',
  'Savings on labour costs and expenses','Salvage value to end users','No wooden wastage','Low investment',
];
$vert_sizes = ['2400 mm × 600 mm','2400 mm × 450 mm','2700 mm × 450 mm'];

// Technical specifications  [parameter, details]
$specs_mono = [
  ['Aluminium Face Thickness','4 mm ± 0.2 mm'],['Side Rail Dimension','65 mm × 8 mm'],['Average Weight of Aluminium','22 kg/m²'],
  ['MS Components Average Weight','9 kg/m²'],['Side Rail Hole Pattern','50 mm c/c – Dreizack pattern along the length'],
  ['Total Stiffeners in a Single Panel','8 stiffeners'],['Stiffener Type','U-type and H-type handle stiffeners'],
  ['Aluminium Extrusion','6061-T6 grade'],['Welding Wire, Electrode & Grade','5356 aluminium grade electrode'],
  ['Welding Type','A) Friction welding  B) Robotic welding  C) Manual welding'],['Load Capacity of Panel','60 kN/m²'],
  ['Corner Gussets','Triangular gusset'],['Material Hardness','90–100 BHN (Brinell Hardness Number)'],
  ['Ultimate Tensile Strength','310 MPa'],['Estimated Repetitions','200+ repetitions'],['Concrete Pour Rate','4 m/hour'],
  ['Maximum Floor Height','4500 mm'],['Hole Diameter','16.5 mm'],['Accessories','Good quality MS accessories as required for the project'],
  ['Wall Ties','38 × 3 mm, with plating'],['Fixing Components','MS pins, wedges and other accessories as per design'],
  ['Props','Double set with a load capacity of 2 tonnes'],['Platform Brackets and Kickers','Double set'],
  ['Standard Panel Sizes','600 × 2400, 600 × 1200, 450 × 2400'],['Surface Finish','PU lacquer coating with a good finish'],
  ['Concrete Finish with Aluform','Good quality finish'],['Reuse for Next Project','70% to 75% of standard panels, depending on the type of structure'],
  ['Speed of Work & Cycle Time','7–10 working days per cycle'],['Wall Thickness Cast with the Same Panel','Up to 450 mm with a wall tie'],
];
$specs_vert = [
  ['Aluminium Face Thickness','4 mm ± 0.2 mm'],['Side Rail Dimension','65 mm × 8 mm'],['Average Weight of Aluminium','19 kg/sqm'],
  ['MS Components Average Weight','4–5 kg/sqm'],['Side Rail Hole Pattern','@50 mm c/c – Dreizack pattern along length'],
  ['Total Stiffeners in Single Panel','8 nos'],['Stiffener Type','U-type & H-type handle stiffener'],['Aluminium Extrusion','6061-T6 grade'],
  ['Welding Wire, Electrode & Grade','5356 aluminium grade electrode'],['Welding Type','A) Friction welding  B) Robotic welding  C) Manual welding'],
  ['Load Capacity of Panel','80 kN/m²'],['Corner Gussets','Triangular gusset'],['Material Hardness','90–100 BHN (Brinell Hardness Number)'],
  ['Ultimate Tensile Strength','310 MPa'],['Estimated Repetitions','200+ nos'],['Concrete Pour Rate','4 m/hour'],['Max Floor Height','3000 mm'],
  ['Hole Diameter','16.5 mm'],['Accessories','As per project requirement, with good quality MS material'],['Wall Ties','38 × 3 mm thick, with plating'],
  ['Fixing Components','MS pin-wedges & other accessories per design'],['Standard Size of Panels','600 × 2400, 450 × 2400, IC 2400, ECV 2400'],
  ['Surface Finish','PU lacquer coated with good finish'],['Concrete Finish with Aluform','Good quality finish'],
  ['Reuse for Next Project','80% to 90% of standard panels'],['Speed of Work & Cycle Time','Depends on pour sequence'],
  ['Wall Thickness Cast by Same Panel','Up to 450 mm with wall tie; up to 1200 mm with tie-rod system'],
];

// Process flow
$flow = [
  'Architectural & structural drawings input from the client','Shell plan & formwork drawing scheme approval','Modulation drawing',
  'Bill of Quantity (BOQ)','BOQ import to software & production planning','Advanced machineries & robotic semi-automated fabrication process',
  'Automated buffering & lacquering process','Stickering','Accurate packing & dispatch','On-site aluminium formwork assembly','Client inspection & concrete casting',
];

// Manufacturing  [label, local image, fallback image]
$mfg = [
  ['Raw Material','./assets/pro1/raw material.png','https://picsum.photos/id/1076/600/450'],
  ['Cutting','./assets/pro1/cutting.png','https://picsum.photos/id/1078/600/450'],
  ['Multi Punching','./assets/pro1/Multipuching.png','https://picsum.photos/id/1080/600/450'],
  ['Multi Milling','./assets/pro1/multimilling.png','https://picsum.photos/id/1082/600/450'],
  ['Robotic Welding & FSW Lacquering','./assets/pro1/roboat.png','https://picsum.photos/id/1041/600/450'],
  ['Washing','./assets/pro1/washing.png','https://picsum.photos/id/1048/600/450'],
  ['QR Scanning','./assets/pro1/qrscanning.png','https://picsum.photos/id/1069/600/450'],
  ['Dispatch','./assets/pro1/dispatching.png','https://picsum.photos/id/1073/600/450'],
];

/* ---------- ON SITE & FINISHING PHOTOS ----------
   1. Put your images in the folders below.
   2. List the file names (add, remove or reorder freely).
   3. Optional: give a file a custom alt text by using  'file.png' => 'Alt text'.
   Tip: use 4, 8 or 12 images so the 4-column grid stays even. */

$onsite_dir   = './assets/pro1/onsite/';     // folder for On Site photos
$finish_dir   = './assets/pro1/finishing/';  // folder for Finishing photos

$onsite_files = [
  'alumframe.jpg',
  'alumframe2.jpg',
  'alumframe4.jpg',
  'g1.jpg',
  'g3.jpg',
  'g5.webp',
  'redesignFreame3.jpg',
];
$finish_files = [
  'f1.png',
  'f2.png',
  'f3.png',
  'f4.png',
  'f5.png',
  'f6.png',
  'f7.png',
  'f8.png',
];

// Builds [alt, image path, fallback image] for each file
function build_gallery($dir, $files, $alt_prefix, $fb_offset = 0) {
  $fb = [1076,1078,1080,1082,1041,1048,1069,1073];
  $out = [];
  $n = 0;
  foreach ($files as $key => $val) {
    // 'file.png' (plain) or 'file.png' => 'Custom alt text'
    $file = is_int($key) ? $val : $key;
    $alt  = is_int($key) ? $alt_prefix . ' ' . ($n + 1) : $val;
    $out[] = [$alt, $dir . $file, 'https://picsum.photos/id/' . ($fb[$n % 8] + $fb_offset) . '/600/450'];
    $n++;
  }
  return $out;
}
$onsite = build_gallery($onsite_dir, $onsite_files, 'Aluminium formwork on site');
$finish = build_gallery($finish_dir, $finish_files, 'Concrete finish with Dreizack formwork', 10);

$tick = '<svg class="w-4 h-4 mt-[3px] shrink-0 text-dreizack-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';

function spec_table($rows) { ?>
  <div class="overflow-x-auto rounded-2xl border border-dreizack-dark/10">
    <table class="w-full text-left border-collapse min-w-[560px]">
      <thead>
        <tr class="bg-dreizack-dark text-white">
          <th class="px-6 py-4 font-heading font-bold text-[13.5px] w-14">Sr.</th>
          <th class="px-6 py-4 font-heading font-bold text-[13.5px] w-1/3">Parameter</th>
          <th class="px-6 py-4 font-heading font-bold text-[13.5px]">Details</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-dreizack-dark/10">
        <?php foreach ($rows as $i => $r): ?>
        <tr class="spec-row <?= $i % 2 ? 'bg-white' : 'bg-[#f7f8f6]' ?>">
          <td class="px-6 py-4 text-[#8a938d] text-[14px]"><?= $i + 1 ?></td>
          <td class="px-6 py-4 font-heading font-semibold text-dreizack-dark text-[14.5px]"><?= $r[0] ?></td>
          <td class="px-6 py-4 text-[#5a655f] text-[14.5px]"><?= $r[1] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php }
?>

<!-- ============ HERO ============ -->
<section class="relative overflow-hidden bg-dreizack-dark">
  <div class="absolute inset-0 overflow-hidden">
    <img src="./assets/alumframe.jpg"
         onerror="this.onerror=null;this.src='https://picsum.photos/id/1076/1600/900';"
         alt="Aluminium Formwork on site" class="hero-zoom w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark via-dreizack-dark/85 to-dreizack-dark/40"></div>
  </div>

  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 pt-20 pb-24 lg:pt-28 lg:pb-32">
    <nav class="hero-rise flex items-center gap-2 text-[13.5px] font-heading font-semibold text-white/60 mb-6" style="--hd:100ms">
      <a href="./index.php" class="hover:text-dreizack-gold transition-colors">Home</a>
      <span>/</span>
      <span class="text-white/40">Products</span>
      <span>/</span>
      <span class="text-dreizack-gold">Aluminium Formwork</span>
    </nav>

    <p class="hero-rise text-dreizack-gold text-[13px] font-heading font-bold tracking-wide uppercase mb-4" style="--hd:220ms">Product</p>
    <h1 class="hero-rise font-heading font-extrabold text-white text-[36px] sm:text-[52px] leading-[1.08] max-w-2xl mb-6" style="--hd:340ms">
      Dreizack Monolithic &amp; Vertical Formwork Solutions
    </h1>
    <p class="hero-rise text-white/75 text-[16px] sm:text-[17px] leading-relaxed max-w-xl mb-9" style="--hd:480ms">
      Precision-engineered aluminium formwork in 6061-T6 alloy, built for 200+ reuses. Choose the full-set Monolithic system or the Alu-Tie Vertical system, both fabricated with robotic welding and a PU premium form finish.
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
      <a href="./assets/Monolithic_Formwork.pdf"
         class="inline-flex items-center gap-2 font-heading font-bold text-[14.5px] text-white px-7 py-3.5 rounded-lg
                border border-white/30 hover:bg-white/10 transition-colors duration-200">
        Download Brochure
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"></path><polyline points="7 10 12 15 17 10"></polyline><path d="M5 21h14"></path></svg>
      </a>
    </div>
  </div>
</section>

<!-- ============ OVERVIEW (MONOLITHIC SYSTEM) ============ -->
<section id="monolithic" class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

      <div class="ov-text">
        <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Monolithic Formwork System (Full Set)</p>
        <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-5">
          Dreizack Monolithic Formwork Solution
        </h2>
        <p class="text-[#5a655f] text-[15px] leading-relaxed mb-6">
          A complete aluminium formwork set that casts walls, slabs, columns and staircases monolithically, with dimension, alignment and hole accuracy built into every panel.
        </p>

        <ul class="space-y-2.5 mb-8">
          <?php foreach ($mono_points as $p): ?>
          <li class="flex gap-3 text-[#3d4a44] text-[15px] leading-relaxed"><?= $tick ?><span><?= $p ?></span></li>
          <?php endforeach; ?>
        </ul>

        <div class="ov-stats grid grid-cols-3 gap-6">
          <div>
            <p class="font-heading font-extrabold text-dreizack-dark text-[28px]">4 mm (+ 0.2 mm)</p>
            <p class="text-[#5a655f] text-[13px]">Surface thickness</p>
          </div>
          <div>
            <p class="font-heading font-extrabold text-dreizack-dark text-[28px]">80 kN</p>
            <p class="text-[#5a655f] text-[13px]">Wall panel load capacity (up to)</p>
          </div>
          <div>
            <p class="font-heading font-extrabold text-dreizack-dark text-[28px]">22 kg/m²</p>
            <p class="text-[#5a655f] text-[13px]">System weight</p>
          </div>
        </div>
      </div>

      <div class="ov-img relative aspect-[4/3] rounded-2xl overflow-hidden">
        <img src="./assets/alumframe.jpg"
             onerror="this.onerror=null;this.src='https://picsum.photos/id/1078/800/600';"
             alt="Dreizack monolithic aluminium formwork panels" class="w-full h-full object-cover">
      </div>

    </div>
  </div>
</section>

<!-- ============ STANDARD PANEL SIZES (MONOLITHIC) ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Monolithic System</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15]">Standard panel sizes</h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
      <?php foreach ($mono_sizes as $s): ?>
      <div class="app-item flex flex-col items-center text-center gap-1 p-6 bg-white border border-dreizack-dark/10 rounded-2xl">
        <p class="font-heading font-extrabold text-dreizack-dark text-[20px]"><?= $s ?></p>
        <p class="text-[#5a655f] text-[12.5px]">mm</p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ VERTICAL FORMWORK (ALU-TIE) ============ -->
<section id="vertical" class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">

    <div class="sec-head max-w-2xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Alu-Tie Formwork System</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15] mb-4">Dreizack Vertical Formwork</h2>
      <p class="text-[#5a655f] text-[15px] leading-relaxed">
        Our flagship product, widely accepted by the construction industry and best suited to vertical construction. Tie-plate systems work equally well for podiums and super-structures, with hassle-free execution and accessories that are easy to source for the best form finishes.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <!-- Applications -->
      <div class="feat-card flex flex-col p-7 bg-white border border-dreizack-dark/10 rounded-2xl">
        <div class="icon-pop w-14 h-14 mb-6 rounded-xl bg-dreizack-dark flex items-center justify-center">
          <svg class="w-6 h-6 text-dreizack-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="1"></rect><path d="M9 3v18"></path></svg>
        </div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-4">Applications</h3>
        <ul class="space-y-2.5">
          <?php foreach ($vert_apps as $a): ?>
          <li class="flex gap-3 text-[#5a655f] text-[14px] leading-relaxed"><?= $tick ?><span><?= $a ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Features -->
      <div class="feat-card flex flex-col p-7 bg-white border border-dreizack-dark/10 rounded-2xl">
        <div class="icon-pop w-14 h-14 mb-6 rounded-xl bg-dreizack-dark flex items-center justify-center">
          <svg class="w-6 h-6 text-dreizack-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"></path></svg>
        </div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-4">Features</h3>
        <ul class="space-y-2.5">
          <?php foreach ($vert_features as $f): ?>
          <li class="flex gap-3 text-[#5a655f] text-[14px] leading-relaxed"><?= $tick ?><span><?= $f ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="feat-card flex flex-col p-7 bg-white border border-dreizack-dark/10 rounded-2xl">
        <div class="icon-pop w-14 h-14 mb-6 rounded-xl bg-dreizack-dark flex items-center justify-center">
          <svg class="w-6 h-6 text-dreizack-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.5-6.36L21 8"></path><path d="M21 3v5h-5"></path><path d="M21 12a9 9 0 0 1-15.5 6.36L3 16"></path><path d="M3 21v-5h5"></path></svg>
        </div>
        <h3 class="font-heading font-bold text-dreizack-dark text-[17px] mb-4">Benefits</h3>
        <ul class="space-y-2.5 mb-8">
          <?php foreach ($vert_benefits as $b): ?>
          <li class="flex gap-3 text-[#5a655f] text-[14px] leading-relaxed"><?= $tick ?><span><?= $b ?></span></li>
          <?php endforeach; ?>
        </ul>
        <div class="mt-auto pt-6 border-t border-dreizack-dark/10">
          <p class="font-heading font-bold text-dreizack-dark text-[15px] mb-3">Standard panel sizes</p>
          <div class="flex flex-wrap gap-2">
            <?php foreach ($vert_sizes as $s): ?>
            <span class="px-3 py-1.5 rounded-lg bg-[#f7f8f6] border border-dreizack-dark/10 font-heading font-semibold text-dreizack-dark text-[13px]"><?= $s ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ TECHNICAL SPECIFICATIONS ============ -->
<section id="specs" class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10 lg:mb-12">
      <div class="sec-head max-w-xl">
        <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Specifications</p>
        <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15]">Technical details</h2>
      </div>
      <div class="inline-flex p-1 bg-white border border-dreizack-dark/10 rounded-xl w-fit" role="tablist">
        <button type="button" data-tab="mono" role="tab" aria-selected="true" class="spec-tab px-5 py-2.5 rounded-lg font-heading font-bold text-[14px] transition-colors">Monolithic</button>
        <button type="button" data-tab="vert" role="tab" aria-selected="false" class="spec-tab px-5 py-2.5 rounded-lg font-heading font-bold text-[14px] transition-colors">Vertical</button>
      </div>
    </div>

    <div data-panel="mono"><?php spec_table($specs_mono); ?></div>
    <div data-panel="vert" class="hidden"><?php spec_table($specs_vert); ?></div>

    <p class="text-[#8a938d] text-[13px] mt-4">*Specifications vary by project design and are engineered to site-specific drawings.</p>
  </div>
</section>

<!-- ============ PROCESS FLOW ============ -->
<section class="relative bg-dreizack-dark">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-gold text-[13px] font-heading font-bold tracking-wide uppercase mb-3">How we work</p>
      <h2 class="font-heading font-extrabold text-white text-[28px] sm:text-[34px] leading-[1.15]">Process flow diagram</h2>
    </div>
    <ol class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-4">
      <?php foreach ($flow as $i => $step): ?>
      <li class="step-item flex items-center gap-4 p-4 rounded-xl bg-white/5 border border-white/10">
        <span class="shrink-0 w-10 h-10 rounded-full bg-dreizack-lime text-dreizack-dark font-heading font-extrabold text-[14px] flex items-center justify-center"><?= sprintf('%02d', $i + 1) ?></span>
        <span class="font-heading font-semibold text-white text-[15px] leading-snug"><?= $step ?></span>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ MANUFACTURING PROCESS ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Our Factory</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15]">Manufacturing process</h2>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
      <?php foreach ($mfg as $i => $m): ?>
      <figure class="gallery-item">
        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-dreizack-dark">
          <img src="<?= $m[1] ?>" onerror="this.onerror=null;this.src='<?= $m[2] ?>';" alt="<?= $m[0] ?>" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
        </div>
        <figcaption class="flex items-center gap-2 mt-3 font-heading font-bold text-dreizack-dark text-[13.5px]">
          <span class="text-dreizack-green"><?= sprintf('%02d', $i + 1) ?></span><span class="w-px h-3.5 bg-dreizack-dark/25"></span><?= $m[0] ?>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ ON SITE ============ -->
<section class="relative bg-[#f7f8f6]">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Gallery</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15]">On site</h2>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
      <?php foreach ($onsite as $g): ?>
      <div class="gallery-item aspect-[4/3] rounded-xl overflow-hidden bg-dreizack-dark">
        <img src="<?= $g[1] ?>" onerror="this.onerror=null;this.src='<?= $g[2] ?>';" alt="<?= $g[0] ?>" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FINISHING OF PRODUCT ============ -->
<section class="relative">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">
    <div class="sec-head max-w-xl mb-12 lg:mb-14">
      <p class="text-dreizack-green text-[13px] font-heading font-bold tracking-wide uppercase mb-3">Results</p>
      <h2 class="font-heading font-extrabold text-dreizack-dark text-[28px] sm:text-[34px] leading-[1.15]">Finishing of product</h2>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
      <?php foreach ($finish as $g): ?>
      <div class="gallery-item aspect-[4/3] rounded-xl overflow-hidden bg-dreizack-dark">
        <img src="<?= $g[1] ?>" onerror="this.onerror=null;this.src='<?= $g[2] ?>';" alt="<?= $g[0] ?>" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA BANNER ============ -->
<section id="enquire" class="relative bg-dreizack-dark">
  <div class="cta-inner max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-20 flex flex-col lg:flex-row items-center justify-between gap-8">
    <div>
      <h2 class="font-heading font-extrabold text-white text-[26px] sm:text-[32px] leading-[1.15] mb-2">
        Ready to spec Aluminium Formwork for your next project?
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

<?php include './footer.php'; ?>

<!-- ============ SPEC TABS (JS) ============ -->
<script>
(function () {
  var tabs = document.querySelectorAll('.spec-tab');
  var panels = document.querySelectorAll('[data-panel]');
  function show(name) {
    tabs.forEach(function (t) {
      var on = t.dataset.tab === name;
      t.setAttribute('aria-selected', on);
      t.className = 'spec-tab px-5 py-2.5 rounded-lg font-heading font-bold text-[14px] transition-colors ' +
        (on ? 'bg-dreizack-dark text-white' : 'text-dreizack-dark hover:bg-dreizack-dark/5');
    });
    panels.forEach(function (p) { p.classList.toggle('hidden', p.dataset.panel !== name); });
  }
  tabs.forEach(function (t) { t.addEventListener('click', function () { show(t.dataset.tab); }); });
  show('mono');
})();
</script>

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
  group('.step-item', '', 70);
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