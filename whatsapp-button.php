<!-- Floating WhatsApp support button (all pages) -->
<style>
  .wa-support{position:fixed;right:20px;bottom:20px;right:calc(20px + env(safe-area-inset-right,0px));bottom:calc(20px + env(safe-area-inset-bottom,0px));z-index:45;display:inline-flex;align-items:center;gap:10px;height:56px;padding:0 22px 0 18px;border-radius:999px;background:#25D366;color:#00301E;font:700 15px/1 "Raleway",sans-serif;text-decoration:none;box-shadow:0 8px 24px rgba(0,48,30,.28);transition:background-color .2s,box-shadow .2s}
  .wa-support:hover{background:#3DE07A;box-shadow:0 10px 30px rgba(0,48,30,.36)}
  .wa-support:focus-visible{outline:3px solid #00482D;outline-offset:3px}
  .wa-support svg{width:26px;height:26px;flex:none}
  @media (max-width:640px){.wa-support{width:56px;padding:0;justify-content:center;right:16px;bottom:16px}.wa-support span{display:none}}
  @media print{.wa-support{display:none}}
</style>
<a class="wa-support" href="https://wa.me/919082007056?text=Hello%20Dreizack%2C%20I%20would%20like%20to%20enquire%20about%20your%20services."
   target="_blank" rel="noopener noreferrer" aria-label="WhatsApp support: +91 9082007056">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 11.5h.01M12 11.5h.01M16 11.5h.01"/></svg>
  <span>WhatsApp Support</span>
</a>
