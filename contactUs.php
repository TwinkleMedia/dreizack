
<?php
$in = 'w-full px-4 py-3.5 rounded-lg border border-dreizack-dark/15 bg-[#fafbf9] text-[15px] text-dreizack-dark placeholder:text-dreizack-dark/40 focus:outline-none focus:bg-white focus:ring-2 focus:ring-dreizack-gold/60 focus:border-dreizack-green transition-colors';
$lbl = 'font-heading font-semibold text-[14px] text-dreizack-dark';

function ico($d) {
    return '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';
}

$pin = '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link rel="icon" href="./favicon.ico" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" href="./favicon-96.png" sizes="96x96">
<link rel="apple-touch-icon" href="./apple-touch-icon.png">

<style>
    #scrollProgress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 100%;
        background: #f5b800;
        transform-origin: 0 50%;
        transform: scaleX(0);
        z-index: 60;
        pointer-events: none;
    }

    .panel-grid {
        background-image:
            linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
        background-size: 56px 56px;
    }

    .hero-rise {
        animation: heroRise .9s cubic-bezier(.2,.7,.2,1) both;
        animation-delay: var(--hd,0ms);
    }

    @keyframes heroRise {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: none; }
    }

    .hero-bar {
        transform-origin: 0 50%;
        animation: heroBar .8s cubic-bezier(.2,.7,.2,1) .5s both;
    }

    @keyframes heroBar {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    .hero-zoom {
        animation: heroZoom 14s ease-out both;
    }

    @keyframes heroZoom {
        from { transform: scale(1.08); }
        to { transform: scale(1); }
    }

    .js-anim .reveal {
        opacity: 0;
        translate: 0 24px;
        transition: opacity .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms),
                    translate .7s cubic-bezier(.2,.7,.2,1) var(--d,0ms);
    }

    .js-anim .reveal.in {
        opacity: 1;
        translate: 0 0;
    }

    :focus-visible {
        outline: 2px solid #f5b800;
        outline-offset: 3px;
    }

    @media (prefers-reduced-motion:reduce) {
        .hero-rise,.hero-bar,.hero-zoom {
            animation: none;
        }

        .js-anim .reveal {
            opacity: 1 !important;
            translate: none !important;
            transition: none !important;
        }
    }
</style>
</head>

<body class="antialiased">

<?php include "./navbar.php" ?>

<!-- HERO -->
<section class="relative w-full overflow-hidden bg-dreizack-dark">

    <div class="hero-zoom absolute inset-0 bg-cover bg-center"
         style="background-image:url('https://images.unsplash.com/photo-1541976590-713941681591?q=80&w=1920&auto=format&fit=crop');">
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-dreizack-dark via-dreizack-dark/85 to-dreizack-dark/30"></div>

    <div class="panel-grid absolute inset-0 opacity-60 [mask-image:linear-gradient(to_right,black,transparent_70%)]" aria-hidden="true"></div>

    <div class="relative z-10 max-w-[1240px] mx-auto px-6 sm:px-8 py-20 sm:py-24 lg:py-28">

        <nav aria-label="Breadcrumb" class="hero-rise flex items-center gap-2 text-sm text-white/70" style="--hd:100ms">
            <a href="/" class="hover:text-white transition-colors">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-dreizack-gold">Contact Us</span>
        </nav>

        <h1 class="hero-rise font-heading font-extrabold text-white text-4xl sm:text-5xl lg:text-6xl leading-[1.05] mt-5 max-w-3xl" style="--hd:250ms">
            Let&rsquo;s talk about your project
        </h1>

        <div class="hero-bar mt-6 h-1 w-20 bg-dreizack-gold" aria-hidden="true"></div>

        <p class="hero-rise mt-6 max-w-xl text-white/80 text-base sm:text-lg leading-relaxed" style="--hd:500ms">
            Reach out for a quote, a technical query or a site consultation. Our team typically responds within one business day.
        </p>

    </div>
</section>


<!-- CONTACT SECTION -->
<section class="relative bg-[#f1f3ef]">

    <div class="max-w-[1240px] mx-auto px-6 sm:px-8 py-16 lg:py-24">

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-10 items-start">

            <!-- CONTACT FORM -->
            <div data-r class="lg:col-span-3 bg-white rounded-2xl border border-dreizack-dark/10 shadow-xl shadow-dreizack-dark/5 p-7 sm:p-10">

                <h2 class="font-heading font-extrabold text-dreizack-dark text-2xl sm:text-3xl leading-tight mb-2">
                    Send us a message
                </h2>

                <p class="text-[#5a655f] text-[15px] mb-8">
                    Tell us a little about the job and we&rsquo;ll come back with the right people.
                </p>

                <!-- WhatsApp Form -->
                <form id="contactForm" class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div class="flex flex-col gap-2">
                        <label for="cf-name" class="<?= $lbl ?>">Full name</label>

                        <input
                            type="text"
                            id="cf-name"
                            name="name"
                            placeholder="Your name"
                            required
                            class="<?= $in ?>"
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="cf-phone" class="<?= $lbl ?>">Phone number</label>

                        <input
                            type="tel"
                            id="cf-phone"
                            name="phone"
                            placeholder="+91 00000 00000"
                            required
                            class="<?= $in ?>"
                        >
                    </div>

                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="cf-email" class="<?= $lbl ?>">Email address</label>

                        <input
                            type="email"
                            id="cf-email"
                            name="email"
                            placeholder="you@company.com"
                            required
                            class="<?= $in ?>"
                        >
                    </div>

                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="cf-subject" class="<?= $lbl ?>">Subject</label>

                        <select
                            id="cf-subject"
                            name="subject"
                            class="<?= $in ?>"
                        >
                            <option value="">Select an option</option>
                            <option value="Request a Quote">Request a Quote</option>
                            <option value="Product Enquiry">Product Enquiry</option>
                            <option value="Refurbishment / Re-designing">Refurbishment / Re-designing</option>
                            <option value="Aluminium Formwork Rental">Aluminium Formwork Rental</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2 sm:col-span-2">
                        <label for="cf-message" class="<?= $lbl ?>">Message</label>

                        <textarea
                            id="cf-message"
                            name="message"
                            rows="5"
                            placeholder="Tell us about your project..."
                            required
                            class="<?= $in ?> resize-none"
                        ></textarea>
                    </div>

                    <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center gap-4">

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 font-heading font-bold text-[15px] text-dreizack-dark px-8 py-3.5 rounded-lg bg-dreizack-gold hover:bg-dreizack-dark hover:text-white transition-colors duration-200"
                        >
                            Send message

                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 17 17 7M8 7h9v9"/>
                            </svg>
                        </button>

                        <p class="text-[#5a655f] text-[13.5px]">
                            We reply within one business day.
                        </p>

                    </div>

                </form>

            </div>


            <!-- CONTACT INFORMATION -->
            <aside data-r class="lg:col-span-2 relative overflow-hidden rounded-2xl bg-dreizack-dark p-7 sm:p-9">

                <div class="panel-grid absolute inset-0 opacity-40" aria-hidden="true"></div>

                <div class="relative divide-y divide-white/10">

                    <div class="flex items-start gap-4 pb-6">

                        <div class="w-11 h-11 shrink-0 rounded-lg border border-dreizack-gold/40 text-dreizack-gold flex items-center justify-center">
                            <?= ico('<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>') ?>
                        </div>

                        <div>
                            <h3 class="font-heading font-bold text-white text-[16px] mb-1">Call us</h3>

                            <a href="tel:+919082007056" class="text-white/75 text-[15px] hover:text-dreizack-gold transition-colors">
                                +91 9082007056
                            </a>
                        </div>

                    </div>


                    <div class="flex items-start gap-4 py-6">

                        <div class="w-11 h-11 shrink-0 rounded-lg border border-dreizack-gold/40 text-dreizack-gold flex items-center justify-center">
                            <?= ico('<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>') ?>
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-heading font-bold text-white text-[16px] mb-1">Email us</h3>

                            <a href="mailto:sales@dreizackinc.com" class="text-white/75 text-[15px] hover:text-dreizack-gold transition-colors break-words">
                               sales@dreizackinc.com
                            </a>
                        </div>

                    </div>


                    <div class="flex items-start gap-4 py-6">

                        <div class="w-11 h-11 shrink-0 rounded-lg border border-dreizack-gold/40 text-dreizack-gold flex items-center justify-center">
                            <?= ico($pin) ?>
                        </div>

                        <div>
                            <h3 class="font-heading font-bold text-white text-[16px] mb-1">Head office</h3>

                            <p class="text-white/75 text-[15px] leading-relaxed">
                                   Gami Industrial Park No , C-39 , Unit No.68,5th Floor,B1 Wing ,Pawne MIDC , Navi Mumbai - 400710 , Maharashtra , India  
                            </p>
                        </div>

                    </div>


                    <div class="flex items-start gap-4 pt-6">

                        <div class="w-11 h-11 shrink-0 rounded-lg border border-dreizack-gold/40 text-dreizack-gold flex items-center justify-center">
                            <?= ico($pin) ?>
                        </div>

                        <div>
                            <h3 class="font-heading font-bold text-white text-[16px] mb-1">Manufacturing HQ</h3>

                            <p class="text-white/75 text-[15px] leading-relaxed">
                                  M.No.1146/1 , Lonikand , Pune-410307 , Maharashtra-India 
                            </p>
                        </div>

                    </div>

                </div>

            </aside>

        </div>


        <!-- GOOGLE MAP -->
        <div data-r class="mt-8 lg:mt-10 rounded-2xl overflow-hidden border-4 border-white shadow-xl shadow-dreizack-dark/10">

            <iframe
                title="Dreizack Formwork Solutions on Google Maps"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6930.228828671149!2d73.07069338353288!3d19.163670897823362!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7bfc5718c2783%3A0xe8ac62181766ad12!2sDreizack%20Formwork%20Solutions!5e1!3m2!1sen!2sin!4v1790576560102!5m2!1sen!2sin"
                class="block w-full h-[320px] sm:h-[420px]"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>

        </div>

    </div>

</section>


<?php include "footer.php" ?>


<script>

// ============================================
// CONTACT FORM TO WHATSAPP
// ============================================

document.addEventListener('DOMContentLoaded', () => {

    const contactForm = document.getElementById('contactForm');

    // Owner's WhatsApp number (Country code + Number)
    const whatsappNumber = '919082007056';

    contactForm.addEventListener('submit', function(e) {

        e.preventDefault();

        // Get form values
        const name = document.getElementById('cf-name').value.trim();
        const phone = document.getElementById('cf-phone').value.trim();
        const email = document.getElementById('cf-email').value.trim();
        const subject = document.getElementById('cf-subject').value;
        const message = document.getElementById('cf-message').value.trim();

        // Validate form
        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }

        // Create WhatsApp message
        const whatsappMessage =
`Hello Dreizack Formwork Solutions,

I would like to enquire about your services.

*Customer Details*

*Full Name:* ${name}
*Phone Number:* ${phone}
*Email Address:* ${email}

*Enquiry Type:* ${subject || 'Not Selected'}

*Message:*
${message}

Thank you.`;


        // Encode message for WhatsApp URL
        const encodedMessage = encodeURIComponent(whatsappMessage);

        // WhatsApp redirect URL
        const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;

        // Redirect customer to WhatsApp
        window.location.href = whatsappURL;

    });


    // ============================================
    // SCROLL PROGRESS BAR
    // ============================================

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


    // ============================================
    // SCROLL REVEAL ANIMATION
    // ============================================

    if (reduce) return;

    document.documentElement.classList.add('js-anim');

    const els = [...document.querySelectorAll('[data-r]')];

    els.forEach(el => {

        const sibs = [...el.parentElement.children].filter(c => c.hasAttribute('data-r'));

        el.classList.add('reveal');
        el.style.setProperty('--d', `${sibs.indexOf(el) * 120}ms`);

    });

    const io = new IntersectionObserver(entries => {

        entries.forEach(e => {

            if (!e.isIntersecting) return;

            e.target.classList.add('in');
            io.unobserve(e.target);

        });

    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -6% 0px'
    });

    els.forEach(el => io.observe(el));

});

</script>

</body>
</html>
