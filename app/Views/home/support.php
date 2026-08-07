<style>
  .support-hero {
    background: linear-gradient(135deg, var(--brand-teal-start), var(--brand-teal-end));
    border-radius: var(--radius-md);
    padding: 2rem;
    color: #fff;
    box-shadow: var(--shadow-md);
  }
  .support-hero h3 {
    font-family: var(--font-display);
    font-weight: 800;
    margin-bottom: .3rem;
  }
  .support-hero p {
    opacity: .88;
    margin: 0;
  }
  .support-card {
    background: var(--surface);
    border-radius: var(--radius-md);
    border: 1px solid var(--border-soft);
    box-shadow: var(--shadow-sm);
    padding: 2rem;
    text-align: center;
  }
  .support-card i {
    font-size: 2.5rem;
    margin-bottom: .75rem;
  }
  .support-card h5 { font-family: var(--font-display); font-weight: 700; color: var(--ink); }
  .support-card p { color: var(--ink-muted); font-size: .9rem; }
</style>

<div class="row g-4">
  <div class="col-12">
    <div class="support-hero">
      <h3>Need Help?</h3>
      <p>We're here to assist you with any questions about tax filing and compliance.</p>
    </div>
  </div>

  <div class="col-md-4">
    <div class="support-card h-100">
      <i class="bi bi-envelope-fill" style="color: var(--brand-blue-start);"></i>
      <h5>Email Support</h5>
      <p>Send us an email and we'll get back within 24 hours*.</p>
      <a href="mailto:icaretaxadvisory@gmail.com" class="btn btn-sm btn-brand">
        <i class="bi bi-send me-1"></i> Email Us
      </a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="support-card h-100">
      <i class="bi bi-whatsapp" style="color: #25D366;"></i>
      <h5>WhatsApp</h5>
      <p>Chat with our team for quick assistance on WhatsApp.</p>
      <a href="https://wa.me/919104131818" target="_blank" class="btn btn-sm btn-brand-accent">
        <i class="bi bi-chat-dots me-1"></i> Chat Now
      </a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="support-card h-100">
      <i class="bi bi-question-circle-fill" style="color: var(--brand-orange-start);"></i>
      <h5>FAQ</h5>
      <p>Find answers to common questions about our services.</p>
      <a href="<?= site_url('contact') ?>" class="btn btn-sm btn-brand" style="background: linear-gradient(135deg, var(--brand-orange-start), var(--brand-orange-end)); color: #1f1f1f; box-shadow: 0 12px 24px rgba(247, 151, 30, .20);">
        <i class="bi bi-book me-1"></i> View FAQ
      </a>
    </div>
  </div>
</div>
