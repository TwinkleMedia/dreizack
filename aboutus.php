<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>About Us</title>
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


<!-- ============ ABOUT US ============ -->
<section id="about" class="relative overflow-hidden">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-center">

      <!-- Image -->
      <div class="lg:col-span-5 relative reveal">
        <div class="absolute -bottom-5 -right-5 w-full h-full border-2 border-dreizack-gold hidden sm:block" aria-hidden="true"></div>
        <div class="relative aspect-[4/5] w-full overflow-hidden bg-dreizack-dark shadow-2xl">
          <img src="./assets/banner1.webp"
               onerror="this.onerror=null;this.src='https://picsum.photos/id/1073/900/1100';"
               alt="MDFS aluminium formwork manufacturing system"
               class="w-full h-full object-cover">
          <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-dreizack-dark/90 to-transparent"></div>
          <div class="absolute bottom-0 left-0 p-6">
            <p class="font-heading font-extrabold text-white text-xl leading-tight">Dreizack<br>Aluminium Formwork</p>
          </div>
          <div class="absolute top-0 left-0 bg-dreizack-gold text-dreizack-dark px-5 py-3">
            <p class="font-heading font-extrabold text-2xl leading-none">2017</p>
            <p class="text-xs font-semibold mt-1">Established</p>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="lg:col-span-7">
        <h2 class="reveal font-heading font-extrabold text-dreizack-dark text-[32px] sm:text-[40px] lg:text-[46px] leading-[1.1] mb-6 max-w-xl" style="--d:80ms">
          Technical advantage in modern construction
        </h2>

        <div class="space-y-4 max-w-xl text-[#3d4a44] text-[16px] leading-[1.75]">
          <p class="reveal" style="--d:160ms">
            Dreizack Formwork Solutions (DFS), based in Mumbai and established in April 2017, provides innovative and reliable solutions for the construction industry. With over 18 years of expertise in Monolithic, Modular and Climbing Formwork Systems, as well as Scaffoldings, we deliver efficient solutions for modern RCC structures.
          </p>
          <p class="reveal" style="--d:240ms">
            DFS works closely with leading technology and manufacturing partners to provide engineered, cost-effective, and high-quality formwork solutions. Through strong collaboration and technical expertise, we aim to support the advancement of modern civil engineering and construction practices.
          </p>
        </div>

        <div class="reveal mt-10 grid grid-cols-1 sm:grid-cols-3 gap-px bg-dreizack-dark/10 border border-dreizack-dark/10 rounded-xl overflow-hidden" style="--d:320ms">
          <div class="bg-white p-6">
            <p class="font-heading font-extrabold text-dreizack-green text-4xl leading-none">18+</p>
            <p class="font-heading font-bold text-dreizack-dark text-[15px] mt-3 mb-1">Years of experience</p>
            <p class="text-[#5a655f] text-[13.5px] leading-relaxed">Expertise across multiple formwork and construction systems.</p>
          </div>
          <div class="bg-white p-6">
            <p class="font-heading font-extrabold text-dreizack-green text-4xl leading-none">3</p>
            <p class="font-heading font-bold text-dreizack-dark text-[15px] mt-3 mb-1">Engineered systems</p>
            <p class="text-[#5a655f] text-[13.5px] leading-relaxed">Monolithic, modular and climbing, cost-effective and technically advanced.</p>
          </div>
          <div class="bg-white p-6">
            <p class="font-heading font-extrabold text-dreizack-green text-4xl leading-none">100%</p>
            <p class="font-heading font-bold text-dreizack-dark text-[15px] mt-3 mb-1">Partner-backed</p>
            <p class="text-[#5a655f] text-[13.5px] leading-relaxed">Strong collaboration with technology and manufacturing partners.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ============ WHY US ============ -->
<section class="relative bg-dreizack-dark overflow-hidden">
  <div class="panel-grid absolute inset-0 opacity-50" aria-hidden="true"></div>
  <div class="relative max-w-[1240px] mx-auto px-6 sm:px-8 py-20 lg:py-28">

    <h2 class="reveal font-heading font-extrabold text-white text-[32px] sm:text-[40px] leading-[1.1] max-w-2xl mb-14">
      Built on precision, backed by people who show up
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-10">

      <div class="why-card border-t-2 border-dreizack-gold pt-6">
        <svg class="w-9 h-9 text-dreizack-gold mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V10l6 4V10l6 4V10l6 4v7Z"/><path d="M3 21h18"/><circle cx="18" cy="6" r="2"/></svg>
        <h3 class="font-heading font-bold text-white text-lg mb-2.5">Manufacturing excellence</h3>
        <p class="text-white/70 text-[14.5px] leading-relaxed">Advanced machinery and stringent quality controls deliver high-precision, durable formwork that meets global standards.</p>
      </div>

      <div class="why-card border-t-2 border-dreizack-gold pt-6">
        <svg class="w-9 h-9 text-dreizack-gold mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 12h.01M12 12h.01M16 12h.01"/><path d="M21 12a9 9 0 1 1-4.2-7.6"/><path d="M21 3v6h-6"/></svg>
        <h3 class="font-heading font-bold text-white text-lg mb-2.5">End-to-end support</h3>
        <p class="text-white/70 text-[14.5px] leading-relaxed">From design consultation to on-site technical assistance and post-sales coordination, we partner with you at every stage.</p>
      </div>

      <div class="why-card border-t-2 border-dreizack-gold pt-6">
        <svg class="w-9 h-9 text-dreizack-gold mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c0-3.3 2.5-6 6-6s6 2.7 6 6"/><circle cx="17" cy="8.5" r="2.6"/><path d="M15.5 12.2c2.6.3 4.5 2.4 4.5 5.8"/></svg>
        <h3 class="font-heading font-bold text-white text-lg mb-2.5">Experienced team</h3>
        <p class="text-white/70 text-[14.5px] leading-relaxed">Seasoned industry veterans bring deep expertise, practical insight and a solution-oriented mindset to every project.</p>
      </div>

      <div class="why-card border-t-2 border-dreizack-gold pt-6">
        <svg class="w-9 h-9 text-dreizack-gold mb-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 2l4 4-4 4"/><path d="M21 6H8a5 5 0 0 0 0 10h1"/><path d="M7 22l-4-4 4-4"/><path d="M3 18h13a5 5 0 0 0 0-10h-1"/></svg>
        <h3 class="font-heading font-bold text-white text-lg mb-2.5">Long lifecycle</h3>
        <p class="text-white/70 text-[14.5px] leading-relaxed">Engineered for reuse. A high-quality finish and robust build mean lower long-term costs and better outcomes.</p>
      </div>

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
    <a href="contact.php"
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