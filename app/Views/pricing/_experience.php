<?php
$pricingContext = $pricingContext ?? 'page';
$pricingRootId = $pricingRootId ?? ('pricing-' . uniqid());

$pricingHero = [
    'eyebrow' => 'Plans & Pricing',
    'title' => 'A modern pricing experience for ITR and GST compliance.',
    'description' => 'Compare plans by workflow, turnover, and support depth with a cleaner conversion path that stays aligned with the existing 1taxCAres visual system.',
    'primaryCta' => ['label' => 'Explore GST Filing', 'url' => site_url('tax/gst-filing')],
    'secondaryCta' => ['label' => 'Talk to an Expert', 'url' => site_url('contact')],
    'highlights' => [
        ['value' => '2', 'label' => 'plan families'],
        ['value' => '3', 'label' => 'GST tiers'],
        ['value' => '24x7', 'label' => 'support access'],
    ],
];

$itrPlans = [
    [
        'name' => 'ITR Basic',
        'badge' => 'For salaried filers',
        'price' => '999',
        'original_price' => '1499',
        'billing' => '/ return',
        'description' => 'Ideal for salaried individuals who want a fast, guided filing experience with clear regime comparison.',
        'featured' => false,
        'cta' => ['label' => 'Choose Basic', 'url' => site_url('login')],
        'stats' => ['Best for' => 'Salary income', 'Turnaround' => 'Fast-track filing'],
        'features' => [
            'ITR preparation & filing',
            'Pre-filled data support',
            'Old vs New regime comparison',
            'Email support',
        ],
        'support' => ['Guided filing flow', 'Document checklist', 'Post-filing acknowledgement help'],
    ],
    [
        'name' => 'ITR Premium',
        'badge' => 'Most Popular',
        'price' => '1499',
        'original_price' => '2999',
        'billing' => '/ return',
        'description' => 'Designed for business, professional, or capital gains cases that need deeper review and faster support.',
        'featured' => true,
        'cta' => ['label' => 'Choose Premium', 'url' => site_url('login')],
        'stats' => ['Best for' => 'Complex returns', 'Support' => 'Priority response'],
        'features' => [
            'Everything in Basic',
            'CA review & consultation',
            'Notices & queries guidance',
            'Priority response',
        ],
        'support' => ['CA-reviewed filing', 'Consultation support', 'Priority resolution window'],
    ],
];

$gstDurations = [
    '1' => ['label' => 'Monthly', 'note' => '1 month coverage'],
    '3' => ['label' => 'Quarterly', 'note' => '3 month bundle'],
    '6' => ['label' => 'Half Yearly', 'note' => '6 month bundle'],
    '12' => ['label' => 'Annual', 'note' => 'Best yearly value'],
];

$gstPlans = [
    [
        'key' => 'bronze',
        'name' => 'Bronze',
        'badge' => 'Starter',
        'description' => 'Essential GST compliance for lean filing operations with visibility, reminders, and reliable execution.',
        'featured' => false,
        'hero' => ['starting' => 'From ₹499', 'support' => '24x7 support'],
        'cta' => ['label' => 'Choose Bronze', 'url' => site_url('login')],
        'featureGroups' => [
            'Operations' => [
                'Dashboard for performance analysis',
                'Document sharing facility',
                '24x7 support',
                'Time-to-time updates & notifications',
            ],
        ],
        'reports' => ['Performance dashboard', 'Compliance reminders', 'Shared document workspace'],
        'support' => ['Dashboard access included', 'Shared document collection', 'Compliance update alerts'],
        'slabs' => [
            'upto-50-lakh' => ['label' => 'Up to 50 Lakh', 'prices' => ['1' => 499, '3' => 1399, '6' => 2699, '12' => 4499]],
            'upto-1-crore' => ['label' => 'Up to 1 Crore', 'prices' => ['1' => 599, '3' => 1499, '6' => 2999, '12' => 4999]],
            'above-1-crore' => ['label' => 'Above 1 Crore', 'prices' => ['1' => 699, '3' => 1999, '6' => 4999, '12' => 9999]],
        ],
    ],
    [
        'key' => 'gold',
        'name' => 'Gold',
        'badge' => 'Growth',
        'description' => 'A stronger reporting package for businesses that need better reconciliation and clearer decisions every cycle.',
        'featured' => true,
        'popular' => 'Most Popular',
        'hero' => ['starting' => 'From ₹599', 'support' => 'Priority updates'],
        'cta' => ['label' => 'Choose Gold', 'url' => site_url('login')],
        'featureGroups' => [
            'Detailed analysis reports' => [
                'Sales summary',
                'Purchase summary',
                'GST 3B vs GST 2B analysis report',
                'Tax liability offset summary',
            ],
            'Operations' => [
                'Dashboard for performance analysis',
                'Document sharing facility',
                '24x7 support',
                'Time-to-time updates & notifications',
            ],
        ],
        'reports' => ['Sales summary', 'Purchase summary', 'GST 3B vs 2B insights'],
        'support' => ['Priority compliance updates', 'Dashboard access included', 'Reconciliation-ready reporting'],
        'slabs' => [
            'upto-50-lakh' => ['label' => 'Up to 50 Lakh', 'prices' => ['1' => 599, '3' => 1499, '6' => 2999, '12' => 5999]],
            'upto-1-crore' => ['label' => 'Up to 1 Crore', 'prices' => ['1' => 699, '3' => 1699, '6' => 3499, '12' => 6999]],
            'above-1-crore' => ['label' => 'Above 1 Crore', 'prices' => ['1' => 899, '3' => 2199, '6' => 5999, '12' => 11999]],
        ],
    ],
    [
        'key' => 'platinum',
        'name' => 'Platinum',
        'badge' => 'Scale',
        'description' => 'Premium GST operations with invoice generation, executive visibility, and the deepest reporting stack.',
        'featured' => false,
        'hero' => ['starting' => 'From ₹699', 'support' => 'Advanced workflows'],
        'cta' => ['label' => 'Choose Platinum', 'url' => site_url('login')],
        'featureGroups' => [
            'Advanced tools' => [
                'Invoice generation facility',
            ],
            'Detailed analysis reports' => [
                'Sales summary',
                'Purchase summary',
                'GST 3B vs GST 2B analysis report',
                'Tax liability offset summary',
            ],
            'Operations' => [
                'Dashboard for performance analysis',
                'Document sharing facility',
                '24x7 support',
                'Time-to-time updates & notifications',
            ],
        ],
        'reports' => ['Detailed analysis reports', 'Invoice generation', 'Executive dashboard'],
        'support' => ['Invoice workflow access', 'Advanced reporting layers', '24x7 support'],
        'slabs' => [
            'upto-50-lakh' => ['label' => 'Up to 50 Lakh', 'prices' => ['1' => 699, '3' => 1999, '6' => 3499, '12' => 7999]],
            'upto-1-crore' => ['label' => 'Up to 1 Crore', 'prices' => ['1' => 799, '3' => 2499, '6' => 5999, '12' => 11999]],
            'above-1-crore' => ['label' => 'Above 1 Crore', 'prices' => ['1' => 999, '3' => 2999, '6' => 8999, '12' => 14999]],
        ],
    ],
];

$activeGstSlab = 'upto-50-lakh';
$activeGstDuration = '12';
?>

<style>
  .pricing-experience {
    --pricing-border: rgba(15, 23, 42, .08);
    --pricing-ink-soft: #53657d;
    --pricing-panel: linear-gradient(180deg, rgba(255, 255, 255, .98), rgba(247, 251, 255, .98));
    --pricing-glow: 0 24px 56px rgba(15, 23, 42, .08);
    --pricing-card-shadow: 0 18px 36px rgba(15, 23, 42, .08);
    --pricing-card-shadow-strong: 0 24px 48px rgba(15, 23, 42, .12);
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(960px 420px at 100% 0%, rgba(91, 124, 250, .10), transparent 60%),
      radial-gradient(820px 400px at 0% 100%, rgba(17, 153, 142, .10), transparent 55%),
      linear-gradient(180deg, var(--surface) 0%, var(--surface-soft) 100%);
  }

  .pricing-experience.is-home {
    padding: 2.8rem 0 2.6rem;
  }

  .pricing-experience.is-page {
    padding: 2.5rem 0 4rem;
  }

  .pricing-page-hero {
    padding: 1rem 0 1.6rem;
  }

  .pricing-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    padding: .48rem .8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, .72);
    border: 1px solid rgba(15, 23, 42, .08);
    color: var(--pricing-ink-soft);
    font-weight: 700;
    font-size: .88rem;
    text-decoration: none;
  }

  .pricing-breadcrumb a {
    color: inherit;
    text-decoration: none;
  }

  .pricing-breadcrumb a:hover {
    color: var(--brand-blue-start);
  }

  .pricing-hero-grid {
    display: grid;
    gap: 1.2rem;
    margin-top: 1.25rem;
    align-items: stretch;
  }

  @media (min-width: 992px) {
    .pricing-hero-grid {
      grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr);
    }
  }

  .pricing-hero-copy {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .pricing-eyebrow,
  .pricing-section-kicker {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    width: fit-content;
    padding: .45rem .8rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(91, 124, 250, .12), rgba(42, 160, 255, .08));
    border: 1px solid rgba(42, 160, 255, .14);
    color: #36506d;
    font-size: .84rem;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
  }

  .pricing-hero-title,
  .pricing-title,
  .pricing-subtitle,
  .pricing-card-title,
  .pricing-gst-title,
  .pricing-tier-title {
    font-family: var(--font-display);
    color: var(--ink);
  }

  .pricing-hero-title {
    margin: 0;
    font-size: clamp(2.1rem, 2vw + 1.5rem, 3.4rem);
    line-height: 1.03;
  }

  .pricing-hero-description,
  .pricing-subtitle,
  .pricing-copy,
  .pricing-note,
  .pricing-tier-copy,
  .pricing-gst-copy,
  .pricing-matrix-note,
  .pricing-support-copy,
  .pricing-cta-copy {
    margin: 0;
    color: var(--pricing-ink-soft);
    font-weight: 600;
  }

  .pricing-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .8rem;
  }

  .pricing-primary-btn,
  .pricing-secondary-btn,
  .pricing-plan-btn,
  .pricing-gst-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .55rem;
    min-height: 48px;
    border-radius: 14px;
    padding: .85rem 1.25rem;
    font-weight: 800;
    text-decoration: none;
    transition: transform .18s ease, box-shadow .18s ease, filter .18s ease, border-color .18s ease, background .18s ease;
  }

  .pricing-primary-btn,
  .pricing-plan-btn,
  .pricing-gst-btn {
    color: #fff;
    border: 0;
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
    box-shadow: 0 14px 30px rgba(42, 160, 255, .22);
  }

  .pricing-secondary-btn {
    color: #1d2a3a;
    border: 1px solid rgba(15, 23, 42, .10);
    background: rgba(255, 255, 255, .82);
    box-shadow: 0 12px 24px rgba(15, 23, 42, .06);
  }

  .pricing-primary-btn:hover,
  .pricing-secondary-btn:hover,
  .pricing-plan-btn:hover,
  .pricing-gst-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.99);
  }

  .pricing-hero-card,
  .pricing-shell,
  .pricing-trust-card,
  .pricing-itr-card-inner,
  .pricing-gst-card-inner,
  .pricing-glance-card,
  .pricing-compare-card,
  .pricing-support-strip,
  .pricing-gst-group,
  .pricing-contact-strip {
    border: 1px solid var(--pricing-border);
    background: var(--pricing-panel);
    box-shadow: var(--pricing-card-shadow);
  }

  .pricing-hero-card {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.3rem;
    background:
      radial-gradient(circle at 22% 18%, rgba(255, 255, 255, .76), rgba(255, 255, 255, 0) 26%),
      linear-gradient(145deg, rgba(11, 18, 32, .98), rgba(42, 160, 255, .88));
    color: #fff;
    box-shadow: 0 26px 56px rgba(15, 23, 42, .18);
  }

  .pricing-hero-card::before,
  .pricing-hero-card::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    opacity: .9;
  }

  .pricing-hero-card::before {
    width: 180px;
    height: 180px;
    top: -48px;
    right: -30px;
    background: rgba(255, 255, 255, .14);
  }

  .pricing-hero-card::after {
    width: 120px;
    height: 120px;
    left: -20px;
    bottom: -18px;
    background: rgba(255, 255, 255, .10);
  }

  .pricing-hero-card > * {
    position: relative;
    z-index: 1;
  }

  .pricing-hero-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: .8rem;
    margin-bottom: 1rem;
  }

  .pricing-hero-card-label {
    display: block;
    color: rgba(255, 255, 255, .72);
    font-size: .82rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .08em;
  }

  .pricing-hero-card strong {
    display: block;
    font-size: 1.7rem;
    font-weight: 900;
    line-height: 1.05;
  }

  .pricing-hero-card-copy {
    color: rgba(255, 255, 255, .78);
    font-weight: 600;
    max-width: 26ch;
  }

  .pricing-hero-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .8rem;
    margin-top: 1.2rem;
  }

  .pricing-hero-stat {
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, .14);
    background: rgba(255, 255, 255, .08);
    padding: .9rem;
  }

  .pricing-hero-stat-value {
    display: block;
    font-size: 1.18rem;
    font-weight: 900;
  }

  .pricing-hero-stat-label {
    display: block;
    margin-top: .24rem;
    color: rgba(255, 255, 255, .74);
    font-size: .84rem;
    font-weight: 700;
  }

  .pricing-shell {
    margin-top: 1.2rem;
    border-radius: 28px;
    padding: clamp(1rem, 2vw, 1.35rem);
    overflow: hidden;
    box-shadow: var(--pricing-glow);
  }

  .pricing-head {
    display: grid;
    gap: 1rem;
    justify-items: center;
    margin-bottom: 1.2rem;
    text-align: center;
  }

  .pricing-head > div {
    max-width: 760px;
  }

  .pricing-title {
    margin: .55rem 0 .35rem;
    font-size: clamp(1.75rem, 1.1vw + 1.2rem, 2.4rem);
    line-height: 1.08;
  }

  .pricing-glance {
    display: grid;
    gap: .85rem;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
  }

  .pricing-glance-card {
    border-radius: 18px;
    padding: .95rem 1rem;
  }

  .pricing-glance-card strong {
    display: block;
    color: #172234;
    font-size: 1rem;
    font-weight: 900;
    margin-bottom: .22rem;
  }

  .pricing-glance-card span {
    color: var(--pricing-ink-soft);
    font-size: .9rem;
    font-weight: 700;
  }

  .pricing-tablist {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .5rem;
    width: min(100%, 460px);
    margin-inline: auto;
    margin-bottom: 1.25rem;
    padding: .45rem;
    border-radius: 18px;
    background: rgba(15, 23, 42, .05);
    border: 1px solid rgba(15, 23, 42, .08);
  }

  .pricing-tab-btn {
    border: 0;
    border-radius: 14px;
    min-height: 52px;
    padding: .9rem 1rem;
    background: transparent;
    color: #445a74;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .55rem;
    transition: transform .18s ease, color .18s ease, background .18s ease, box-shadow .18s ease;
  }

  .pricing-tab-btn:hover {
    color: #172234;
  }

  .pricing-tab-btn.is-active {
    color: #fff;
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
    box-shadow: 0 14px 28px rgba(42, 160, 255, .22);
  }

  .pricing-panel {
    opacity: 0;
    transform: translateY(10px);
    transition: opacity .28s ease, transform .28s ease;
  }

  .pricing-panel.is-active {
    opacity: 1;
    transform: none;
  }

  .pricing-panel[hidden] {
    display: none !important;
  }

  .pricing-panel-head {
    display: grid;
    gap: 1rem;
    align-items: start;
    margin: 1.25rem 0 1rem;
  }

  @media (min-width: 992px) {
    .pricing-panel-head {
      grid-template-columns: minmax(0, 1fr) minmax(0, .9fr);
    }
  }

  .pricing-panel-title {
    margin: 0 0 .35rem;
    font-family: var(--font-display);
    color: #172234;
    font-weight: 900;
    font-size: clamp(1.35rem, 1vw + 1rem, 1.8rem);
  }

  .pricing-trust-grid {
    display: grid;
    gap: .8rem;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  }

  .pricing-trust-card {
    border-radius: 18px;
    padding: .95rem 1rem;
  }

  .pricing-trust-card strong {
    display: block;
    color: #172234;
    font-weight: 900;
    margin-bottom: .18rem;
  }

  .pricing-trust-card span {
    color: var(--pricing-ink-soft);
    font-size: .92rem;
    font-weight: 700;
  }

  .pricing-itr-grid,
  .pricing-gst-grid {
    display: grid;
    gap: 1rem;
  }

  .pricing-itr-grid {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  }

  .pricing-gst-grid {
    grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
  }

  .pricing-itr-card,
  .pricing-gst-card {
    position: relative;
    border-radius: 24px;
    padding: 1px;
    background: linear-gradient(145deg, rgba(91, 124, 250, .30), rgba(42, 160, 255, .22), rgba(17, 153, 142, .20));
    transition: transform .22s ease, box-shadow .22s ease;
  }

  .pricing-itr-card:hover,
  .pricing-gst-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--pricing-card-shadow-strong);
  }

  .pricing-itr-card.is-featured,
  .pricing-gst-card.is-featured {
    background: linear-gradient(145deg, rgba(245, 158, 11, .36), rgba(91, 124, 250, .34), rgba(17, 153, 142, .22));
  }

  .pricing-itr-card-inner,
  .pricing-gst-card-inner {
    height: 100%;
    border-radius: 23px;
    padding: 1.2rem;
  }

  .pricing-gst-card-inner {
    display: flex;
    flex-direction: column;
  }

  .pricing-card-badge,
  .pricing-tier-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .42rem .74rem;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
  }

  .pricing-card-badge {
    background: rgba(91, 124, 250, .10);
    color: #385476;
  }

  .pricing-tier-badge {
    background: linear-gradient(135deg, #fff1c4, #ffd873);
    color: #805000;
    box-shadow: 0 10px 18px rgba(245, 158, 11, .18);
  }

  .pricing-card-top,
  .pricing-gst-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: .85rem;
  }

  .pricing-card-title,
  .pricing-gst-title {
    margin: .4rem 0 .25rem;
    font-size: 1.35rem;
    line-height: 1.08;
  }

  .pricing-price-row {
    display: flex;
    align-items: baseline;
    gap: .4rem;
    margin: .35rem 0 1rem;
  }

  .pricing-price-row strong,
  .pricing-gst-amount {
    color: #121c2b;
    font-size: 2.15rem;
    font-weight: 900;
    line-height: 1;
  }

  .pricing-price-row span,
  .pricing-gst-cycle,
  .pricing-gst-slab-note {
    color: #62748b;
    font-weight: 700;
  }

  .pricing-original-price {
    color: #94a3b8;
    font-size: 1.25rem;
    font-weight: 500;
    text-decoration: line-through;
    margin-left: 0.35rem;
    align-self: center;
  }

  .pricing-compare-grid,
  .pricing-support-list,
  .pricing-feature-list,
  .pricing-gst-support-list,
  .pricing-gst-feature-list,
  .pricing-gst-report-list {
    display: grid;
    gap: .65rem;
  }

  .pricing-compare-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin-bottom: .95rem;
  }

  .pricing-compare-card {
    border-radius: 16px;
    padding: .78rem .85rem;
  }

  .pricing-compare-card span,
  .pricing-gst-matrix-heading,
  .pricing-gst-section-title,
  .pricing-support-title,
  .pricing-gst-support-title {
    display: block;
    color: #5a6e86;
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .05em;
    text-transform: uppercase;
    margin-bottom: .18rem;
  }

  .pricing-compare-card strong {
    color: #172234;
    font-size: .98rem;
    font-weight: 900;
  }

  .pricing-feature-list,
  .pricing-support-list,
  .pricing-gst-support-list,
  .pricing-gst-feature-list,
  .pricing-gst-report-list {
    margin: 0;
    padding: 0;
  }

  .pricing-feature-list li,
  .pricing-support-list li,
  .pricing-gst-support-list li,
  .pricing-gst-feature-list li,
  .pricing-gst-report-list li {
    list-style: none;
    display: flex;
    gap: .55rem;
    align-items: flex-start;
    color: #445a74;
    font-weight: 700;
  }

  .pricing-feature-list i,
  .pricing-support-list i,
  .pricing-gst-support-list i,
  .pricing-gst-feature-list i,
  .pricing-gst-report-list i {
    color: #10b981;
    margin-top: .12rem;
  }

  .pricing-support-strip {
    border-radius: 18px;
    padding: .95rem 1rem;
    margin-top: 1rem;
  }

  .pricing-plan-btn,
  .pricing-gst-btn {
    width: 100%;
    margin-top: 1rem;
  }

  .pricing-filterbar {
    display: grid;
    gap: .9rem;
    margin-bottom: 1rem;
    padding: 1rem;
    border-radius: 22px;
    background: linear-gradient(135deg, rgba(15, 23, 42, .96), rgba(30, 41, 59, .92));
    box-shadow: 0 18px 36px rgba(15, 23, 42, .12);
  }

  @media (min-width: 768px) {
    .pricing-filterbar {
      grid-template-columns: minmax(0, 1.15fr) minmax(260px, .85fr);
    }
  }

  .pricing-filter-copy strong,
  .pricing-filter-copy span {
    display: block;
  }

  .pricing-filter-copy strong {
    color: #fff;
    font-size: 1rem;
    font-weight: 900;
    margin-bottom: .18rem;
  }

  .pricing-filter-copy span {
    color: rgba(255, 255, 255, .72);
    font-size: .92rem;
    font-weight: 600;
  }

  .pricing-filter-pills {
    display: flex;
    flex-wrap: wrap;
    gap: .55rem;
    margin: .8rem 0 0;
    padding: 0;
  }

  .pricing-filter-pills li {
    list-style: none;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .45rem .7rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, .08);
    color: #fff;
    font-size: .82rem;
    font-weight: 800;
  }

  .pricing-filter-pills i {
    color: #93c5fd;
  }

  .pricing-filter-controls {
    display: grid;
    gap: .8rem;
    align-content: center;
  }

  @media (min-width: 576px) {
    .pricing-filter-controls {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .pricing-filter-control label {
    display: block;
    color: rgba(255, 255, 255, .76);
    font-size: .84rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: .4rem;
  }

  .pricing-select-wrap {
    position: relative;
  }

  .pricing-select-wrap i {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #4f46e5;
    pointer-events: none;
  }

  .pricing-select {
    width: 100%;
    appearance: none;
    border: 0;
    border-radius: 14px;
    min-height: 50px;
    padding: .95rem 2.8rem .95rem 1rem;
    background: #fff;
    color: #172234;
    font-weight: 800;
    box-shadow: inset 0 0 0 1px rgba(15, 23, 42, .08);
  }

  .pricing-gst-summary {
    display: grid;
    gap: .9rem;
  }

  .pricing-gst-hero {
    display: grid;
    gap: .55rem;
  }

  .pricing-gst-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
    margin: 0;
    padding: 0;
  }

  .pricing-gst-highlights li,
  .pricing-gst-support-pill {
    list-style: none;
    display: inline-flex;
    align-items: center;
    gap: .38rem;
    padding: .44rem .64rem;
    border-radius: 999px;
    background: rgba(15, 23, 42, .05);
    color: #40556f;
    font-size: .82rem;
    font-weight: 800;
  }

  .pricing-gst-highlight-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    flex-wrap: wrap;
  }

  .pricing-gst-spotlight {
    border-radius: 18px;
    padding: 1rem;
    background: linear-gradient(135deg, rgba(91, 124, 250, .10), rgba(42, 160, 255, .08));
    border: 1px solid rgba(42, 160, 255, .12);
  }

  .pricing-gst-spotlight-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: .8rem;
    margin-bottom: .85rem;
  }

  .pricing-gst-spotlight-label,
  .pricing-gst-spotlight-note {
    display: block;
  }

  .pricing-gst-spotlight-label {
    color: #385476;
    font-size: .76rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: .2rem;
  }

  .pricing-gst-spotlight-note {
    color: #0f766e;
    font-size: .84rem;
    font-weight: 800;
    margin-top: .22rem;
  }

  .pricing-gst-cycle-pill {
    display: inline-flex;
    align-items: center;
    gap: .38rem;
    padding: .45rem .68rem;
    border-radius: 999px;
    background: rgba(15, 23, 42, .08);
    color: #172234;
    font-size: .8rem;
    font-weight: 800;
    white-space: nowrap;
  }

  .pricing-gst-compare-grid {
    display: grid;
    gap: .7rem;
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .pricing-gst-compare-grid > div {
    border-radius: 14px;
    padding: .78rem .82rem;
    background: rgba(255, 255, 255, .78);
    border: 1px solid rgba(15, 23, 42, .06);
  }

  .pricing-gst-compare-grid span {
    display: block;
    color: #5a6e86;
    font-size: .8rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .05em;
    margin-bottom: .16rem;
  }

  .pricing-gst-compare-grid strong {
    color: #172234;
    font-size: 1.05rem;
    font-weight: 900;
  }

  .pricing-gst-sections {
    display: grid;
    gap: .9rem;
    margin-top: 1rem;
    flex: 1 1 auto;
    align-content: start;
  }

  @media (min-width: 992px) {
    .pricing-gst-sections {
      height: 31rem;
      overflow: auto;
      padding-right: .2rem;
      scrollbar-gutter: stable;
    }
  }

  .pricing-gst-group {
    border-radius: 18px;
    padding: 1rem;
  }

  .pricing-gst-group h4 {
    display: flex;
    align-items: center;
    gap: .5rem;
    margin: 0 0 .75rem;
    color: #172234;
    font-size: 1rem;
    font-weight: 900;
  }

  .pricing-gst-support-bar {
    display: flex;
    flex-wrap: wrap;
    gap: .55rem;
    margin-top: auto;
  }

  .pricing-gst-btn {
    margin-top: .9rem;
  }

  .pricing-contact-strip {
    display: grid;
    gap: 1rem;
    border-radius: 24px;
    padding: 1.1rem 1.2rem;
    margin-top: 1.25rem;
  }

  @media (min-width: 768px) {
    .pricing-contact-strip {
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: center;
    }
  }

  .pricing-contact-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .7rem;
  }

  @media (max-width: 767.98px) {
    .pricing-hero-stats,
    .pricing-compare-grid,
    .pricing-gst-compare-grid {
      grid-template-columns: 1fr;
    }

    .pricing-tablist {
      width: 100%;
    }

    .pricing-tab-btn {
      padding-inline: .7rem;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .pricing-experience *,
    .pricing-experience *::before,
    .pricing-experience *::after {
      transition: none !important;
      animation: none !important;
      scroll-behavior: auto !important;
    }
  }
</style>

<section class="pricing-experience <?= $pricingContext === 'page' ? 'is-page' : 'is-home' ?>" id="<?= esc($pricingRootId) ?>" data-pricing-root data-pricing-default-tab="<?= $pricingContext === 'home' ? 'itr' : 'gst' ?> ">
  <div class="container">
    <?php if ($pricingContext === 'page'): ?>
      <div class="pricing-page-hero">
        <div class="pricing-breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url('home') ?>">Home</a>
          <span><i class="bi bi-chevron-right"></i></span>
          <span>Pricing</span>
        </div>

        <div class="pricing-hero-grid">
          <div class="pricing-hero-copy">
            <span class="pricing-eyebrow"><i class="bi bi-stars"></i> <?= esc($pricingHero['eyebrow']) ?></span>
            <h1 class="pricing-hero-title"><?= esc($pricingHero['title']) ?></h1>
            <p class="pricing-hero-description"><?= esc($pricingHero['description']) ?></p>
            <div class="pricing-hero-actions">
              <a href="<?= esc($pricingHero['primaryCta']['url']) ?>" class="pricing-primary-btn">
                <?= esc($pricingHero['primaryCta']['label']) ?> <i class="bi bi-arrow-right"></i>
              </a>
              <a href="<?= esc($pricingHero['secondaryCta']['url']) ?>" class="pricing-secondary-btn">
                <?= esc($pricingHero['secondaryCta']['label']) ?> <i class="bi bi-headset"></i>
              </a>
            </div>
          </div>

          <div class="pricing-hero-card">
            <div class="pricing-hero-card-header">
              <div>
                <span class="pricing-hero-card-label">Conversion-focused structure</span>
                <strong>Compare faster. Choose with more confidence.</strong>
              </div>
              <span class="pricing-tier-badge"><i class="bi bi-patch-check-fill"></i> Trusted support</span>
            </div>
            <p class="pricing-hero-card-copy">The pricing flow now separates ITR and GST cleanly, keeps CTAs obvious, and turns the GST slab matrix into readable cards without introducing a disconnected design language.</p>
            <div class="pricing-hero-stats">
              <?php foreach ($pricingHero['highlights'] as $highlight): ?>
                <div class="pricing-hero-stat">
                  <span class="pricing-hero-stat-value"><?= esc($highlight['value']) ?></span>
                  <span class="pricing-hero-stat-label"><?= esc($highlight['label']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="pricing-shell">
      <div class="pricing-head">
        <div>
          <span class="pricing-section-kicker"><i class="bi bi-cash-coin"></i> Plans &amp; Pricing</span>
          <h2 class="pricing-title">Premium pricing for tax and compliance workflows</h2>
          <!-- <p class="pricing-subtitle">Compare ITR and GST offerings inside one responsive system with clearer pricing hierarchy, stronger trust signals, and cleaner mobile behavior.</p> -->
        </div>
      </div>

      <?php if ($pricingContext !== 'home'): ?>
      <div class="pricing-tablist" role="tablist" aria-label="Pricing categories">
        <button type="button" class="pricing-tab-btn is-active" id="<?= esc($pricingRootId) ?>-tab-gst" role="tab" aria-selected="true" aria-controls="<?= esc($pricingRootId) ?>-panel-gst" data-pricing-tab="gst">
          <i class="bi bi-receipt-cutoff"></i> GST Plans
        </button>
        <button type="button" class="pricing-tab-btn" id="<?= esc($pricingRootId) ?>-tab-itr" role="tab" aria-selected="false" aria-controls="<?= esc($pricingRootId) ?>-panel-itr" data-pricing-tab="itr" tabindex="-1">
          <i class="bi bi-file-earmark-text"></i> ITR Plans
        </button>
      </div>
      <?php endif; ?>

      <div class="pricing-panel<?= $pricingContext === 'home' ? ' is-active' : '' ?>" id="<?= esc($pricingRootId) ?>-panel-itr" role="tabpanel" aria-labelledby="<?= esc($pricingRootId) ?>-tab-itr"<?= $pricingContext === 'home' ? '' : ' hidden' ?>>
        <!-- <div class="pricing-panel-head">
          <div>
            <h3 class="pricing-panel-title">Simple ITR pricing, presented with stronger hierarchy</h3>
            <p class="pricing-copy">The ITR plan structure remains intentionally simple, but the presentation now makes plan differences, support levels, and CTA priority much easier to scan.</p>
          </div>
          <div class="pricing-trust-grid">
            <div class="pricing-trust-card">
              <strong>CA-reviewed guidance</strong>
              <span>Sharper plan comparison without changing the filing intent.</span>
            </div>
            <div class="pricing-trust-card">
              <strong>Fast onboarding</strong>
              <span>Clear route into salaried or complex-return flows.</span>
            </div>
            <div class="pricing-trust-card">
              <strong>Support visibility</strong>
              <span>Support expectations are visible before the click.</span>
            </div>
          </div>
        </div> -->

        <div class="pricing-itr-grid">
          <?php foreach ($itrPlans as $plan): ?>
            <article class="pricing-itr-card<?= !empty($plan['featured']) ? ' is-featured' : '' ?>">
              <div class="pricing-itr-card-inner">
                <div class="pricing-card-top">
                  <div>
                    <span class="pricing-card-badge"><i class="bi bi-shield-check"></i> <?= esc($plan['badge']) ?></span>
                    <h4 class="pricing-card-title"><?= esc($plan['name']) ?></h4>
                    <p class="pricing-tier-copy"><?= esc($plan['description']) ?></p>
                  </div>
                  <?php if (!empty($plan['featured'])): ?>
                    <span class="pricing-tier-badge"><i class="bi bi-fire"></i> Most Popular</span>
                  <?php endif; ?>
                </div>

                <div class="pricing-price-row">
                  <strong>₹<?= esc($plan['price']) ?></strong>
                  <?php if (!empty($plan['original_price'])): ?>
                    <del class="pricing-original-price">₹<?= esc($plan['original_price']) ?></del>
                  <?php endif; ?>
                  <span><?= esc($plan['billing']) ?></span>
                </div>

                <div class="pricing-compare-grid">
                  <?php foreach ($plan['stats'] as $label => $value): ?>
                    <div class="pricing-compare-card">
                      <span><?= esc($label) ?></span>
                      <strong><?= esc($value) ?></strong>
                    </div>
                  <?php endforeach; ?>
                </div>

                <ul class="pricing-feature-list">
                  <?php foreach ($plan['features'] as $feature): ?>
                    <li><i class="bi bi-check-circle-fill"></i><span><?= esc($feature) ?></span></li>
                  <?php endforeach; ?>
                </ul>

                <div class="pricing-support-strip">
                  <span class="pricing-support-title">Included support</span>
                  <ul class="pricing-support-list">
                    <?php foreach ($plan['support'] as $supportItem): ?>
                      <li><i class="bi bi-stars"></i><span><?= esc($supportItem) ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                </div>

                <a href="<?= esc($plan['cta']['url']) ?>" class="pricing-plan-btn">
                  <?= esc($plan['cta']['label']) ?> <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <?php if ($pricingContext !== 'home'): ?>
      <div class="pricing-panel is-active" id="<?= esc($pricingRootId) ?>-panel-gst" role="tabpanel" aria-labelledby="<?= esc($pricingRootId) ?>-tab-gst">
        <div class="pricing-filterbar">
          <div class="pricing-filter-copy">
            <strong>Choose one turnover slab and one billing duration</strong>
            <span>Every GST card updates to the same comparison state so pricing differences stay obvious and no plan hides its details inside a disconnected view.</span>
            <ul class="pricing-filter-pills">
              <li><i class="bi bi-check2-circle"></i> Shared comparison state</li>
              <li><i class="bi bi-bar-chart-line"></i> Better plan contrast</li>
              <li><i class="bi bi-phone"></i> Mobile-friendly selectors</li>
            </ul>
          </div>
          <div class="pricing-filter-controls">
            <div class="pricing-filter-control">
              <label for="<?= esc($pricingRootId) ?>-gst-slab">Turnover category</label>
              <div class="pricing-select-wrap">
                <select id="<?= esc($pricingRootId) ?>-gst-slab" class="pricing-select" data-pricing-gst-slab>
                  <option value="upto-50-lakh">Up to 50 Lakh</option>
                  <option value="upto-1-crore">Up to 1 Crore</option>
                  <option value="above-1-crore">Above 1 Crore</option>
                </select>
                <i class="bi bi-chevron-down"></i>
              </div>
            </div>
            <div class="pricing-filter-control">
              <label for="<?= esc($pricingRootId) ?>-gst-duration">Pricing duration</label>
              <div class="pricing-select-wrap">
                <select id="<?= esc($pricingRootId) ?>-gst-duration" class="pricing-select" data-pricing-gst-duration>
                  <option value="12">Annual</option>
                  <option value="6">Half Yearly</option>
                  <option value="3">Quarterly</option>
                  <option value="1">Monthly</option>
                </select>
                <i class="bi bi-chevron-down"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="pricing-gst-grid">
          <?php foreach ($gstPlans as $plan): ?>
            <?php $activeSlab = $plan['slabs'][$activeGstSlab]; ?>
            <?php $selectedAmount = $activeSlab['prices'][$activeGstDuration]; ?>
            <?php $monthlyTotal = ($activeSlab['prices']['1'] ?? 0) * 12; ?>
            <?php $annualSavings = max(0, $monthlyTotal - ($activeSlab['prices']['12'] ?? 0)); ?>
            <article class="pricing-gst-card<?= !empty($plan['featured']) ? ' is-featured' : '' ?>" data-pricing-plan>
              <div class="pricing-gst-card-inner">
                <div class="pricing-gst-top">
                  <div>
                    <span class="pricing-card-badge"><i class="bi bi-gem"></i> <?= esc($plan['badge']) ?></span>
                    <h4 class="pricing-gst-title"><?= esc($plan['name']) ?></h4>
                    <p class="pricing-gst-copy"><?= esc($plan['description']) ?></p>
                  </div>
                  <?php if (!empty($plan['popular'])): ?>
                    <span class="pricing-tier-badge"><i class="bi bi-fire"></i> <?= esc($plan['popular']) ?></span>
                  <?php endif; ?>
                </div>

                <div class="pricing-gst-summary">
                  <div class="pricing-gst-highlight-row">
                    <ul class="pricing-gst-highlights">
                      <li><i class="bi bi-lightning-charge-fill"></i><span><?= esc($plan['hero']['starting']) ?></span></li>
                      <li><i class="bi bi-headset"></i><span><?= esc($plan['hero']['support']) ?></span></li>
                    </ul>
                  </div>

                  <div class="pricing-gst-spotlight" data-pricing-gst-prices='<?= htmlspecialchars(json_encode($plan['slabs']), ENT_QUOTES, 'UTF-8') ?>'>
                    <div class="pricing-gst-spotlight-head">
                      <div>
                        <span class="pricing-gst-spotlight-label">Selected pricing</span>
                        <strong class="pricing-gst-amount" data-pricing-gst-amount>₹<?= number_format($selectedAmount) ?></strong>
                        <span class="pricing-gst-slab-note" data-pricing-gst-caption><?= esc($activeSlab['label']) ?> for <?= esc($gstDurations[$activeGstDuration]['label']) ?></span>
                        <span class="pricing-gst-spotlight-note" data-pricing-gst-note><?= $annualSavings > 0 ? 'Save ₹' . number_format($annualSavings) . ' on annual billing' : 'Clear fixed pricing for this slab' ?></span>
                      </div>
                      <span class="pricing-gst-cycle-pill"><i class="bi bi-stars"></i> <span data-pricing-gst-cycle><?= esc($gstDurations[$activeGstDuration]['label']) ?></span></span>
                    </div>
                    <div class="pricing-gst-compare-grid">
                      <div>
                        <span>Turnover slab</span>
                        <strong data-pricing-gst-slab-label><?= esc($activeSlab['label']) ?></strong>
                      </div>
                      <div>
                        <span>Annual savings</span>
                        <strong data-pricing-gst-savings><?= $annualSavings > 0 ? '₹' . number_format($annualSavings) : 'Stable pricing' ?></strong>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="pricing-gst-sections">
                  <div class="pricing-gst-group">
                    <span class="pricing-gst-section-title">Included reports</span>
                    <ul class="pricing-gst-report-list">
                      <?php foreach ($plan['reports'] as $report): ?>
                        <li><i class="bi bi-check-circle-fill"></i><span><?= esc($report) ?></span></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>

                  <?php foreach ($plan['featureGroups'] as $groupTitle => $groupItems): ?>
                    <div class="pricing-gst-group">
                      <h4><i class="bi bi-check2-circle"></i> <?= esc($groupTitle) ?></h4>
                      <ul class="pricing-gst-feature-list">
                        <?php foreach ($groupItems as $item): ?>
                          <li><i class="bi bi-check-circle-fill"></i><span><?= esc($item) ?></span></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endforeach; ?>

                  <div class="pricing-gst-group">
                    <span class="pricing-gst-support-title">Support &amp; access</span>
                    <ul class="pricing-gst-support-list">
                      <?php foreach ($plan['support'] as $supportItem): ?>
                        <li><i class="bi bi-stars"></i><span><?= esc($supportItem) ?></span></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                </div>

                <div class="pricing-gst-support-bar">
                  <?php foreach (array_slice($plan['support'], 0, 3) as $supportPill): ?>
                    <span class="pricing-gst-support-pill"><i class="bi bi-shield-check"></i> <?= esc($supportPill) ?></span>
                  <?php endforeach; ?>
                </div>

                <a href="<?= esc($plan['cta']['url']) ?>" class="pricing-gst-btn">
                  <?= esc($plan['cta']['label']) ?> <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($pricingContext === 'page'): ?>
        <div class="pricing-contact-strip">
          <div>
            <h3 class="pricing-panel-title">Need help choosing the right plan?</h3>
            <p class="pricing-cta-copy">Speak with the team for guidance on GST volume, return complexity, and the right filing workflow before you start.</p>
          </div>
          <div class="pricing-contact-actions">
            <a href="<?= site_url('contact') ?>" class="pricing-primary-btn">Contact Team <i class="bi bi-arrow-right"></i></a>
            <a href="<?= site_url('home') ?>#<?= esc($pricingRootId) ?>" class="pricing-secondary-btn">Back to Home Flow <i class="bi bi-house-door"></i></a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
  (function () {
    const durationLabels = {
      '1': 'Monthly',
      '3': 'Quarterly',
      '6': 'Half Yearly',
      '12': 'Annual'
    };

    const roots = document.querySelectorAll('[data-pricing-root]');
    roots.forEach(root => {
      if (root.dataset.pricingInitialized === 'true') {
        return;
      }

      root.dataset.pricingInitialized = 'true';

      const tabButtons = Array.from(root.querySelectorAll('[data-pricing-tab]'));
      const panels = {
        itr: root.querySelector('[id$="-panel-itr"]'),
        gst: root.querySelector('[id$="-panel-gst"]')
      };

      function activateTab(key) {
        tabButtons.forEach(button => {
          const active = button.dataset.pricingTab === key;
          button.classList.toggle('is-active', active);
          button.setAttribute('aria-selected', active ? 'true' : 'false');
          button.tabIndex = active ? 0 : -1;
        });

        Object.entries(panels).forEach(([panelKey, panel]) => {
          if (!panel) {
            return;
          }

          const active = panelKey === key;
          panel.hidden = !active;
          panel.classList.toggle('is-active', active);
        });
      }

      tabButtons.forEach((button, index) => {
        button.addEventListener('click', () => activateTab(button.dataset.pricingTab));
        button.addEventListener('keydown', event => {
          if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
            return;
          }

          event.preventDefault();
          const nextIndex = event.key === 'ArrowRight'
            ? (index + 1) % tabButtons.length
            : (index - 1 + tabButtons.length) % tabButtons.length;
          tabButtons[nextIndex].focus();
          activateTab(tabButtons[nextIndex].dataset.pricingTab);
        });
      });

      const slabSelect = root.querySelector('[data-pricing-gst-slab]');
      const durationSelect = root.querySelector('[data-pricing-gst-duration]');
      const planCards = Array.from(root.querySelectorAll('[data-pricing-plan]'));

      function renderGstSelection() {
        if (!slabSelect || !durationSelect) {
          return;
        }

        const slabKey = slabSelect.value;
        const durationKey = durationSelect.value;
        const durationLabel = durationLabels[durationKey] || 'Annual';

        planCards.forEach(card => {
          const spotlight = card.querySelector('[data-pricing-gst-prices]');
          if (!spotlight) {
            return;
          }

          const slabMap = JSON.parse(spotlight.dataset.pricingGstPrices || '{}');
          const slab = slabMap[slabKey];
          if (!slab || !slab.prices) {
            return;
          }

          const prices = slab.prices;
          const amount = Number(prices[durationKey] || prices['12'] || 0);
          const monthlyAmount = Number(prices['1'] || 0);
          const annualAmount = Number(prices['12'] || 0);
          const annualSavings = Math.max(0, (monthlyAmount * 12) - annualAmount);
          const amountNode = card.querySelector('[data-pricing-gst-amount]');
          const captionNode = card.querySelector('[data-pricing-gst-caption]');
          const noteNode = card.querySelector('[data-pricing-gst-note]');
          const cycleNode = card.querySelector('[data-pricing-gst-cycle]');
          const slabLabelNode = card.querySelector('[data-pricing-gst-slab-label]');
          const savingsNode = card.querySelector('[data-pricing-gst-savings]');

          if (amountNode) {
            amountNode.textContent = '₹' + amount.toLocaleString('en-IN');
          }

          if (captionNode) {
            captionNode.textContent = slab.label + ' for ' + durationLabel;
          }

          if (noteNode) {
            noteNode.textContent = durationKey === '12' && annualSavings > 0
              ? 'Save ₹' + annualSavings.toLocaleString('en-IN') + ' on annual billing'
              : 'Clear ' + durationLabel.toLowerCase() + ' pricing for this turnover slab';
          }

          if (cycleNode) {
            cycleNode.textContent = durationLabel;
          }

          if (slabLabelNode) {
            slabLabelNode.textContent = slab.label;
          }

          if (savingsNode) {
            savingsNode.textContent = annualSavings > 0
              ? '₹' + annualSavings.toLocaleString('en-IN')
              : 'Stable pricing';
          }

        });
      }

      if (slabSelect) {
        slabSelect.addEventListener('change', renderGstSelection);
      }

      if (durationSelect) {
        durationSelect.addEventListener('change', renderGstSelection);
      }

      const defaultTab = root.dataset.pricingDefaultTab ? root.dataset.pricingDefaultTab.trim() : 'gst';
      activateTab(defaultTab);
      renderGstSelection();
    });
  })();
</script>