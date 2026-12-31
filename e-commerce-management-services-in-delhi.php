<?php require_once __DIR__ . '/includes/service_urls.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8'); ?>
  <base href="<?= $siteBase ?>">
  <title>E-Commerce Management Services in Delhi</title>
  <meta name="description"
    content="E-commerce management services in Delhi for Amazon, Flipkart &amp; Shopify sellers. Ritwik Sachdeva grows your store. Book a free consultation today!">
  <link rel="canonical" href="<?= htmlspecialchars(serviceUrl('e-commerce-management-services-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="E-Commerce Management Services in Delhi &mdash; Amazon, Flipkart &amp; Shopify | Ritwik Sachdeva">
  <meta property="og:description"
    content="Ritwik Sachdeva provides e-commerce management services in Delhi across Amazon, Flipkart, and Shopify, handling the operational and growth work so sellers and D2C brands can scale without those details slipping through the cracks.">
  <meta property="og:url" content="<?= htmlspecialchars(serviceUrl('e-commerce-management-services-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="assets/images/about-developer.jpg">
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228">
  <link rel="stylesheet" href="css/service-redesign.css?v=20261230">
  <link rel="stylesheet" href="css/ecom-below-hero.css?v=20261230">
  <style>
    .faq-item.is-open .faq-panel {
      max-height: 600px;
    }

    .faq-panel-inner {
      padding: 16px 20px;
    }

    .faq-panel-inner p {
      margin: 0;
    }

    @media (max-width: 680px) {
      .faq-panel-inner {
        margin: 0 18px 18px;
        padding: 14px 16px;
      }
    }
  </style>
  <link rel="stylesheet" href="css/service-visuals.css?v=20261231t">
  <?php require_once __DIR__ . '/includes/service_urls.php'; renderSiteSchemaMarkup(basename(__FILE__)); ?>
  <style>
    .ecom-v2 .sr-grid-4x2 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-top: 24px; }
    .ecom-v2 .sr-cta-banner .sr-btn-primary { background: #FFFFFF; color: #1D2E2B; }
    .ecom-v2 .sr-cta-banner .sr-btn-primary:hover { background: #F7F5F0; }
    @media (max-width: 1024px) { .ecom-v2 .sr-grid-4x2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .ecom-v2 .sr-grid-4x2 { grid-template-columns: 1fr; } }

    /* ======================================================================
       Page-Specific Overrides — /e-commerce-management-services-in-delhi/
       Scoped exclusively to body.ecom-v2 (zero effect on any other page)
       ====================================================================== */

    /* 1. Full-width "E-Commerce Management Services in Delhi" heading + 2-col cards below */
    body.ecom-v2 main .ec-b-editorial {
      display: flex !important;
      flex-direction: column !important;
      gap: 32px !important;
      width: 100% !important;
      max-width: 100% !important;
    }
    body.ecom-v2 main .ec-b-editorial-left,
    body.ecom-v2 main .ec-b-editorial-left .ec-b-head {
      width: 100% !important;
      max-width: 100% !important;
      margin: 0 !important;
    }
    body.ecom-v2 main .ec-b-editorial-left h2 {
      width: 100% !important;
      max-width: none !important;
      font-size: clamp(1.9rem, 3vw, 2.55rem) !important;
      line-height: 1.18 !important;
      letter-spacing: -0.025em !important;
      text-align: left !important;
      margin: 0 !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panels {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 28px !important;
      width: 100% !important;
      max-width: 100% !important;
      align-items: stretch !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel {
      display: flex !important;
      flex-direction: column !important;
      height: 100% !important;
      padding: 32px 30px !important;
      border-radius: 18px !important;
      border: 1px solid rgba(49, 91, 85, 0.14) !important;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.22) !important;
      transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel:first-child {
      background: #FFFFFF !important;
      border-top: 4px solid #315B55 !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel:nth-child(2) {
      background: #FAF8F4 !important;
      border-top: 4px solid #B89B5E !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel:hover {
      transform: translateY(-4px) !important;
      box-shadow: 0 22px 42px -24px rgba(29, 46, 43, 0.28) !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel-head {
      display: flex !important;
      flex-direction: row !important;
      align-items: center !important;
      gap: 14px !important;
      margin-bottom: 16px !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel h3 {
      margin: 0 !important;
      font-size: 1.2rem !important;
      line-height: 1.32 !important;
      text-align: left !important;
    }
    body.ecom-v2 main .ec-b-editorial .ec-b-panel p {
      margin: 0 !important;
      line-height: 1.78 !important;
      text-align: left !important;
    }

    /* 2. Visually varied section designs (S6 In-House, S7 Compliance, S8 RTO, S9 Pricing) */
    body.ecom-v2 main .ec-b-inhouse-layout {
      display: grid !important;
      grid-template-columns: minmax(0, 0.42fr) minmax(0, 0.58fr) !important;
      align-items: start !important;
      gap: clamp(24px, 4vw, 56px) !important;
      width: 100% !important;
      padding: 8px 0 !important;
    }
    body.ecom-v2 main .ec-b-inhouse-layout .ec-b-head { margin: 0 !important; }
    body.ecom-v2 main .ec-b-inhouse-layout h2 {
      font-size: clamp(1.7rem, 2.5vw, 2.2rem) !important;
      line-height: 1.2 !important;
      margin: 0 !important;
    }
    body.ecom-v2 main .ec-b-inhouse-layout > p {
      margin: 0 !important;
      padding-left: 28px !important;
      border-left: 3px solid #B89B5E !important;
      font-size: 1.05rem !important;
      line-height: 1.82 !important;
      color: #3C4745 !important;
      max-width: none !important;
    }

    body.ecom-v2 main .ec-b-compliance {
      display: grid !important;
      grid-template-columns: auto minmax(0, 1fr) !important;
      align-items: start !important;
      gap: 24px !important;
      padding: 36px 38px !important;
      background: #FFFFFF !important;
      border: 1px solid rgba(49, 91, 85, 0.14) !important;
      border-left: 5px solid #B89B5E !important;
      border-radius: 18px !important;
      box-shadow: 0 18px 38px -28px rgba(29, 46, 43, 0.24) !important;
      max-width: 100% !important;
    }
    body.ecom-v2 main .ec-b-compliance .ec-b-icon {
      width: 48px !important;
      height: 48px !important;
      border-radius: 14px !important;
      background: rgba(184, 155, 94, 0.14) !important;
      color: #8F743D !important;
    }
    body.ecom-v2 main .ec-b-compliance h2 { margin: 0 0 12px !important; }
    body.ecom-v2 main .ec-b-compliance p { margin: 0 !important; max-width: 78ch !important; line-height: 1.8 !important; }

    body.ecom-v2 main .ec-b-rto-layout {
      display: grid !important;
      grid-template-columns: minmax(0, 0.56fr) minmax(0, 0.44fr) !important;
      align-items: center !important;
      gap: clamp(24px, 4vw, 56px) !important;
      padding-top: 28px !important;
      border-top: 2px solid rgba(49, 91, 85, 0.16) !important;
    }
    body.ecom-v2 main .ec-b-rto-layout .ec-b-head { order: 2 !important; margin: 0 !important; }
    body.ecom-v2 main .ec-b-rto-layout > p { order: 1 !important; margin: 0 !important; font-size: 1.04rem !important; line-height: 1.82 !important; max-width: none !important; }

    body.ecom-v2 main .ec-b-pricing-layout {
      padding: 40px 42px !important;
      background: linear-gradient(135deg, #FAF8F4 0%, #F1EDE4 100%) !important;
      border: 1px solid rgba(49, 91, 85, 0.14) !important;
      border-top: 4px solid #315B55 !important;
      border-radius: 20px !important;
    }
    body.ecom-v2 main .ec-b-pricing-layout .ec-b-head { margin: 0 0 16px !important; }
    body.ecom-v2 main .ec-b-pricing-layout > p { margin: 0 !important; font-size: 1.04rem !important; line-height: 1.82 !important; max-width: 82ch !important; }

    @media (max-width: 900px) {
      body.ecom-v2 main .ec-b-editorial .ec-b-panels,
      body.ecom-v2 main .ec-b-inhouse-layout,
      body.ecom-v2 main .ec-b-rto-layout {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
      }
      body.ecom-v2 main .ec-b-inhouse-layout > p { padding-left: 18px !important; }
      body.ecom-v2 main .ec-b-rto-layout .ec-b-head { order: 1 !important; }
      body.ecom-v2 main .ec-b-rto-layout > p { order: 2 !important; }
    }
    @media (max-width: 640px) {
      body.ecom-v2 main .ec-b-editorial .ec-b-panel,
      body.ecom-v2 main .ec-b-compliance,
      body.ecom-v2 main .ec-b-pricing-layout {
        padding: 22px 20px !important;
      }
      body.ecom-v2 main .ec-b-compliance {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
      }
    }
  
    /* ======================================================================
       2-Card-Per-Row Redesign: S6, S8+S9, S10 (S7 Protected & Untouched)
       ====================================================================== */
    body.ecom-v2 main .ec-b-pair-grid {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 28px !important;
      width: 100% !important;
      max-width: 100% !important;
      align-items: stretch !important;
    }

    body.ecom-v2 main .ec-b-pair-card {
      display: flex !important;
      flex-direction: column !important;
      justify-content: flex-start !important;
      height: 100% !important;
      min-width: 0 !important;
      padding: 34px 32px !important;
      border-radius: 18px !important;
      box-sizing: border-box !important;
      text-align: left !important;
      transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease, border-color 220ms ease !important;
    }

    body.ecom-v2 main .ec-b-pair-card:hover {
      transform: translateY(-4px) !important;
    }

    body.ecom-v2 main .ec-b-pair-card h2 {
      font-size: clamp(1.45rem, 2.2vw, 1.85rem) !important;
      line-height: 1.24 !important;
      letter-spacing: -0.02em !important;
      margin: 0 0 16px !important;
      max-width: none !important;
      text-align: left !important;
    }

    body.ecom-v2 main .ec-b-pair-card p {
      font-size: 1.01rem !important;
      line-height: 1.8 !important;
      margin: 0 !important;
      max-width: none !important;
      text-align: left !important;
    }

    /* Row 1 (S6: In-House vs Outsourcing) — crisp white + warm ivory pair */
    body.ecom-v2 main .ec-b-pair-grid--inhouse .ec-b-pair-card--a {
      background: #FFFFFF !important;
      border: 1px solid rgba(49, 91, 85, 0.14) !important;
      border-top: 4px solid #315B55 !important;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.22) !important;
    }
    body.ecom-v2 main .ec-b-pair-grid--inhouse .ec-b-pair-card--b {
      background: #FAF8F4 !important;
      border: 1px solid rgba(184, 155, 94, 0.28) !important;
      border-top: 4px solid #B89B5E !important;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.18) !important;
      justify-content: center !important;
    }

    /* Row 2 (S8 Reducing RTO/DTO + S9 Pricing Models) — clean asymmetric surface pair */
    body.ecom-v2 main .ec-b-pair-grid--ops .ec-b-pair-card--a {
      background: #FFFFFF !important;
      border: 1px solid rgba(49, 91, 85, 0.14) !important;
      border-left: 4px solid #315B55 !important;
      box-shadow: 0 16px 34px -26px rgba(29, 46, 43, 0.24) !important;
    }
    body.ecom-v2 main .ec-b-pair-grid--ops .ec-b-pair-card--b {
      background: linear-gradient(155deg, #FFFFFF 0%, #F4F0E8 100%) !important;
      border: 1px solid rgba(184, 155, 94, 0.3) !important;
      border-left: 4px solid #B89B5E !important;
      box-shadow: 0 16px 34px -26px rgba(29, 46, 43, 0.22) !important;
    }

    /* Row 3 (S10 Choosing the Right Partner — dark green translucent glass pair) */
    body.ecom-v2 main .ec-b-pair-grid--dark .ec-b-pair-card--a {
      background: rgba(255, 255, 255, 0.06) !important;
      border: 1px solid rgba(255, 255, 255, 0.14) !important;
      border-top: 3px solid #B89B5E !important;
      box-shadow: 0 20px 40px -28px rgba(0, 0, 0, 0.45) !important;
    }
    body.ecom-v2 main .ec-b-pair-grid--dark .ec-b-pair-card--b {
      background: rgba(255, 255, 255, 0.09) !important;
      border: 1px solid rgba(184, 155, 94, 0.3) !important;
      border-top: 3px solid rgba(255, 255, 255, 0.42) !important;
      box-shadow: 0 20px 40px -28px rgba(0, 0, 0, 0.45) !important;
      justify-content: center !important;
    }
    body.ecom-v2 main .ec-b-pair-grid--dark .ec-b-pair-card h2 { color: #FFFFFF !important; }
    body.ecom-v2 main .ec-b-pair-grid--dark .ec-b-pair-card p { color: rgba(247, 245, 240, 0.9) !important; }

    @media (max-width: 860px) {
      body.ecom-v2 main .ec-b-pair-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
      }
      body.ecom-v2 main .ec-b-pair-card {
        padding: 26px 22px !important;
      }
    }
    @media (prefers-reduced-motion: reduce) {
      body.ecom-v2 main .ec-b-pair-card { transition: none !important; }
    }
  
    /* S10 — Single premium full-width card (Choosing the Right Partner) */
    body.ecom-v2 main .ec-b-single-partner-card {
      width: 100% !important;
      max-width: 100% !important;
      padding: clamp(34px, 4.5vw, 52px) clamp(26px, 4.5vw, 54px) !important;
      border-radius: 20px !important;
      background: rgba(255, 255, 255, 0.07) !important;
      border: 1px solid rgba(184, 155, 94, 0.34) !important;
      border-top: 3px solid #B89B5E !important;
      box-shadow: 0 26px 52px -30px rgba(0, 0, 0, 0.5) !important;
      box-sizing: border-box !important;
      text-align: left !important;
    }

    body.ecom-v2 main .ec-b-single-partner-card h2 {
      color: #FFFFFF !important;
      font-size: clamp(1.65rem, 2.5vw, 2.25rem) !important;
      line-height: 1.22 !important;
      letter-spacing: -0.022em !important;
      margin: 0 0 20px !important;
      max-width: none !important;
      text-align: left !important;
    }

    body.ecom-v2 main .ec-b-single-partner-card p {
      color: rgba(247, 245, 240, 0.92) !important;
      font-size: 1.04rem !important;
      line-height: 1.82 !important;
      margin: 0 0 16px !important;
      max-width: 82ch !important;
      text-align: left !important;
    }

    body.ecom-v2 main .ec-b-single-partner-card p:last-child {
      margin-bottom: 0 !important;
    }

    @media (max-width: 640px) {
      body.ecom-v2 main .ec-b-single-partner-card {
        padding: 26px 22px !important;
        border-radius: 16px !important;
      }
    }
  </style>
</head>

<body class="service-detail-page sr-page ecom-v2 sv-page sv-theme-ecom">
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">E-Commerce Management Services in Delhi</span>
  </div>

  <!-- Fixed Header -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="sr-hero">
      <div class="sr-container">
        <div class="sv-content-box sv-content-box--hero">
          <div class="sv-hero-split">
            <div class="sv-hero-split-copy">
              <div class="sv-hero-heading">
          <h1>E-Commerce Management Services in Delhi — Amazon, Flipkart &amp; Shopify | Ritwik Sachdeva</h1>
        </div>
              <p>Running a seller account or online store well takes more than listing products and waiting for orders — cataloging accuracy, PPC management, inventory sync, account health, and store conversion all need ongoing attention, or growth stalls quietly without an obvious single cause.</p>
            <p>Ritwik Sachdeva provides e-commerce management services in Delhi across Amazon, Flipkart, and Shopify, handling the operational and growth work so sellers and D2C brands can scale without those details slipping through the cracks.</p>
            <div class="sr-hero-actions">
              <a href="contact-us/" class="sr-btn-primary">Book a Consultation</a>
            </div>
            </div>
            <div class="sv-hero-split-form">
            <?php $heroServiceName = 'E-Commerce Management'; include __DIR__ . '/includes/service_hero_form.php'; ?>
          </div>
          </div>
          
      </div>
      </div>
    </section>

        <!-- 2. End-to-End E-Commerce Management (Asymmetrical Editorial) -->
    <section class="ec-b-section sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="ec-b-editorial">
          <div class="ec-b-editorial-left reveal">
            <div class="ec-b-head">
              <h2>E-Commerce Management Services in Delhi</h2>
              <div class="ec-b-accent-line" aria-hidden="true"></div>
            </div>
          </div>
          <div class="ec-b-panels">
            <div class="ec-b-panel reveal">
              <div class="ec-b-panel-head">
                <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
                <h3>What End-to-End E-Commerce Account Management Includes</h3>
              </div>
              <p>A full-scope engagement typically covers product cataloging and SKU mapping, PPC and advertising management, inventory forecasting and stock sync, account health monitoring, and order fulfillment coordination. The goal is treating these as one connected system – a great ad campaign driving traffic to a poorly cataloged listing, or strong sales outpacing inventory sync, both quietly cap growth even when the individual pieces look fine in isolation.</p>
            </div>
            <div class="ec-b-panel reveal">
              <div class="ec-b-panel-head">
                <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
                <h3>Multi-Channel E-Commerce Management</h3>
              </div>
              <p>Selling across multiple channels – Amazon Seller Central, Flipkart Seller Hub, Meesho, Myntra, a Shopify store, and increasingly Quick Commerce platforms like Blinkit, Zepto, and Instamart – means managing different listing formats, ad systems, and fulfillment rules on each. Multi-channel management keeps catalog data, pricing, and stock levels consistent across all of them, so a sale on one platform doesn’t create a stock-out or pricing mismatch on another.</p>
            </div>
          </div>
        </div>
              </div>
      </div>
    </section>

    <!-- 3. Amazon & Flipkart Account Management Services (4x2 Bento Grid) -->
    <section class="ec-b-section ec-b-section--white">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="ec-b-head reveal">
          <h2>Amazon &amp; Flipkart Account Management Services</h2>
          <div class="ec-b-accent-line" aria-hidden="true"></div>
        </div>
        <div class="ec-b-bento" data-sv-slider data-sv-label="Amazon and Flipkart Account Management Services">
          <article class="ec-b-card ec-b-card--featured reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg></div>
            <h3>PPC &amp; Sponsored Products</h3>
            <p>Campaign management aimed at Return on Ad Spend (ROAS), not just visibility</p>
          </article>
          <article class="ec-b-card ec-b-card--featured reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
            <h3>Buy Box / Featured Offer Optimization</h3>
            <p>Pricing, fulfillment, and account health factors that affect who wins the Buy Box</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
            <h3>A+ Content &amp; Enhanced Brand Content</h3>
            <p>Richer product pages built to improve conversion, not just meet minimum listing requirements</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            <h3>Amazon Brand Registry</h3>
            <p>Setup and management support for registered brands, including the added protection and content tools it unlocks</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
            <h3>Cataloging &amp; SKU Mapping</h3>
            <p>Accurate, search-optimized listings structured to perform on Amazon’s A9/A10 algorithm</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
            <h3>Account Reinstatement &amp; Plan of Action (POA)</h3>
            <p>Drafting appeal documentation and POAs for suspended accounts or policy violations</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
            <h3>FBA / Flipkart Smart-FA Coordination</h3>
            <p>Inventory forecasting and fulfillment coordination to avoid stock-outs and storage inefficiencies</p>
          </article>
          <article class="ec-b-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg></div>
            <h3>RTO / DTO Reduction</h3>
            <p>Catalog accuracy, sizing chart optimization, and listing clarity aimed at reducing returns</p>
          </article>
        </div>
              </div>
      </div>
    </section>

    <!-- 4. Shopify Store Management Services (Split Layout) -->
    <section class="ec-b-section ec-b-section--surface">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="ec-b-split">
          <div class="reveal">
            <div class="ec-b-head">
              <h2>Shopify Store Management Services</h2>
              <div class="ec-b-accent-line" aria-hidden="true"></div>
            </div>
            <p>For D2C brands running their own Shopify store, management typically covers app integrations and payment gateway setup (Razorpay, Cashfree), Meta and Google Ads pixel integration for accurate tracking, catalog and inventory management, and ongoing maintenance so the store doesn’t quietly accumulate broken links, outdated apps, or slow-loading pages. Conversion rate optimization (CRO) work – page speed, localized checkout, COD verification, and trust badges – is treated as ongoing, not a one-time fix, since small friction points in checkout compound into real lost revenue. Indian logistics integration with providers like Shiprocket and Delhivery is also part of keeping the store’s shipping and tracking automated rather than manually managed.</p>
          </div>
          <figure class="sv-visual-frame sv-visual-frame--split">
            <div class="sv-visual-media">
              <img src="assets/images/services/e-commerce-management-services-in-delhi.jpg" alt="Stacked matte shipping boxes, kraft mailers, tissue paper, sage ribbon, and laptop edge on a travertine e-commerce desk" width="1344" height="756" loading="lazy" decoding="async">
            </div>
          </figure>
        </div>
              </div>
      </div>
    </section>

    <!-- 5. Who This Is For (Audience Segment Cards) -->
    <section class="ec-b-section sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="ec-b-head reveal">
          <h2>Who This Is For</h2>
          <div class="ec-b-accent-line" aria-hidden="true"></div>
        </div>
        <div class="ec-b-audience">
          <div class="ec-b-audience-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg></div>
            <p>D2C brands &amp; digital-native businesses in Delhi scaling across Amazon, Flipkart, and their own Shopify store</p>
          </div>
          <div class="ec-b-audience-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
            <p>SME retailers transitioning to online marketplaces who need structured onboarding rather than a trial-and-error setup</p>
          </div>
          <div class="ec-b-audience-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div>
            <p>Manufacturers and exporters based in hubs like Okhla, Gandhi Nagar (apparel), and Kirti Nagar (furniture) expanding their wholesale business into online marketplaces</p>
          </div>
          <div class="ec-b-audience-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
            <p>Traders and wholesalers in Chandni Chowk, Sadar Bazar, and Karol Bagh moving inventory onto Amazon, Flipkart, or Meesho</p>
          </div>
          <div class="ec-b-audience-card reveal">
            <div class="ec-b-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <p>South Delhi D2C brands (Saket, Malviya Nagar, Hauz Khas) running Shopify stores that need ongoing CRO and maintenance</p>
          </div>
        </div>
              </div>
      </div>
    </section>

    <!-- 6. In-House vs Outsourcing -->
    <section class="ec-b-section ec-b-section--white">
      <div class="sr-container">
        <div class="ec-b-pair-grid ec-b-pair-grid--inhouse">
          <article class="ec-b-pair-card ec-b-pair-card--a reveal">
            <h2>In-House E-Commerce Manager vs. Outsourcing</h2>
            <p>An in-house hire makes sense once order volume and catalog size are large enough to justify a full-time salary dedicated to account and store management.</p>
          </article>
          <article class="ec-b-pair-card ec-b-pair-card--b reveal">
            <p>For most growing sellers and D2C brands, outsourcing to a dedicated e-commerce manager is more cost-effective and brings a broader skill set – PPC, cataloging, account health, and CRO – than a single in-house generalist typically covers. It also means faster response to time-sensitive issues like account health warnings, which can affect sales immediately if left unaddressed.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 7. Handling Suspended Accounts & Policy Violations -->
    <section class="ec-b-section sv-doodle-band">
      <div class="sr-container">
        <div class="ec-b-compliance reveal">
          <div class="ec-b-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <div>
            <h2>Handling Suspended Accounts &amp; Policy Violations</h2>
            <p>Account suspensions and policy violation warnings need a structured response – understanding the specific reason for the suspension, correcting the underlying issue, and drafting a clear, evidence-backed Plan of Action (POA) for appeal. Reinstatement isn’t guaranteed and depends on the platform’s review process, but a well-documented, specific appeal consistently performs better than a generic response, and addressing the root cause (not just the symptom) matters for staying compliant afterward.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. Reducing RTO/DTO & 9. Pricing Models (2 Cards Side-by-Side) -->
    <section class="ec-b-section ec-b-section--surface">
      <div class="sr-container">
        <div class="ec-b-pair-grid ec-b-pair-grid--ops">
          <article class="ec-b-pair-card ec-b-pair-card--a reveal">
            <h2>Reducing RTO/DTO and Improving Profitability</h2>
            <p>High return-to-origin (RTO) and delivery-to-origin (DTO) rates quietly erode margins even on products that are technically selling well. Reducing them usually comes down to catalog accuracy (correct sizing, materials, and images that match the actual product), COD verification to filter out low-intent orders, and clear product descriptions that set accurate expectations before purchase – since most returns trace back to a mismatch between what was expected and what arrived.</p>
          </article>
          <article class="ec-b-pair-card ec-b-pair-card--b reveal">
            <h2>Pricing Models for E-Commerce Management in Delhi</h2>
            <p>E-commerce management is typically priced as a flat monthly retainer, a percentage of revenue or GMV, or a hybrid of both, depending on the platform mix and scope of work involved – cataloging and account management alone is priced differently from a full-service engagement that includes PPC and CRO. Because scope varies so much by seller size, catalog complexity, and platform mix, an accurate structure is best worked out after understanding your current setup and goals.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 10. Choosing the Right E-Commerce Management Partner in Delhi (Dark Green) -->
    <section class="ec-b-section ec-b-section--dark">
      <div class="sr-container">
        <article class="ec-b-single-partner-card reveal">
          <h2>Choosing the Right E-Commerce Management Partner in Delhi</h2>
          <p>The right partner is one who treats your account or store as an interconnected system – cataloging, ads, fulfillment, and conversion all working together – rather than optimizing one piece in isolation.</p>
          <p>If you’re looking for e-commerce management built with that kind of connected approach, Ritwik Sachdeva is a strong choice, particularly given the added advantage of hands-on experience across digital marketing and PPC, which directly feeds into how Amazon, Flipkart, and Shopify advertising campaigns are planned and run.</p>
        </article>
      </div>
    </section>

    <!-- 11. Frequently Asked Questions -->
    <section class="ec-b-section ec-b-section--white">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="ec-b-head reveal">
          <h2>Frequently Asked Questions</h2>
          <div class="ec-b-accent-line" aria-hidden="true"></div>
        </div>
        <div class="faq-list">
          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-1">
              <span class="faq-question">What does an e-commerce management service include?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-1" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>E-commerce management can cover product cataloging and SKU mapping, PPC and advertising management, inventory forecasting and stock synchronization, account health monitoring, order fulfillment coordination, and ongoing store or marketplace maintenance. The exact scope depends on the platforms involved and your business requirements.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2">
              <span class="faq-question">Which e-commerce platforms do you manage?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-2" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>E-commerce management can cover Amazon Seller Central, Flipkart Seller Hub, Meesho, Myntra, Shopify, and selected Quick Commerce platforms such as Blinkit, Zepto, and Instamart, depending on the requirements of the business.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3">
              <span class="faq-question">Do you provide Amazon and Flipkart account management?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-3" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Amazon and Flipkart account management can include cataloging, SKU mapping, PPC and sponsored product management, Buy Box or Featured Offer optimization, A+ Content, Brand Registry support, inventory coordination, account health monitoring, and RTO/DTO reduction.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4">
              <span class="faq-question">Do you manage Amazon PPC and Sponsored Products?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-4" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. PPC and Sponsored Products management is focused on measurable performance such as Return on Ad Spend (ROAS), rather than visibility alone. Campaign structure, targeting, budgets, and performance are managed according to the account’s goals.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-5">
              <span class="faq-question">Can you help with Amazon account suspension and Plan of Action (POA)?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-5" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. The process involves understanding the specific policy issue, correcting the underlying problem, and preparing a clear, evidence-backed Plan of Action for appeal. Reinstatement is not guaranteed and ultimately depends on the platform’s review process.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-6">
              <span class="faq-question">Do you provide Shopify store management?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-6" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Shopify management can include app integrations, payment gateway setup such as Razorpay and Cashfree, Meta and Google Ads tracking integration, catalog and inventory management, ongoing maintenance, and conversion rate optimization.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-7">
              <span class="faq-question">Can you integrate Shopify with Indian payment and logistics providers?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-7" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Shopify management can include payment gateway integrations such as Razorpay and Cashfree, along with logistics integrations using providers such as Shiprocket and Delhivery to automate shipping and tracking.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-8">
              <span class="faq-question">How can e-commerce management reduce RTO and DTO?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-8" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>RTO and DTO can be reduced through better catalog accuracy, correct sizing and product information, images that accurately represent the product, COD verification, and clear descriptions that set realistic expectations before purchase.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-9">
              <span class="faq-question">Do you manage inventory and stock synchronization across multiple marketplaces?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-9" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Multi-channel management focuses on keeping catalog data, pricing, and stock levels consistent across platforms so that sales on one channel do not create avoidable stock-outs or pricing mismatches on another.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-10">
              <span class="faq-question">Is e-commerce management better than hiring an in-house manager?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-10" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>It depends on the size and complexity of the business. An in-house manager can make sense when order volume and catalog size justify a full-time role. For many growing sellers and D2C brands, outsourcing can provide access to a broader skill set covering PPC, cataloging, account health, and CRO without the cost of a dedicated full-time hire.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-11">
              <span class="faq-question">How much do e-commerce management services cost in Delhi?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-11" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>E-commerce management can be priced as a flat monthly retainer, a percentage of revenue or GMV, or a hybrid model. Pricing depends on the number of platforms, catalog size, complexity, and whether the engagement includes services such as PPC and CRO. An accurate structure is best determined after reviewing the current setup and goals.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-12">
              <span class="faq-question">Why choose an e-commerce management partner with digital marketing and PPC experience?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-12" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>E-commerce performance depends on more than account maintenance. Experience across digital marketing and PPC helps connect catalog quality, advertising, conversion, and overall account performance instead of treating each area separately. This is particularly useful when managing Amazon, Flipkart, and Shopify advertising campaigns alongside day-to-day account operations.</p>
              </div>
            </div>
          </div>
        </div>
              </div>
      </div>
    </section>

    <!-- 12. Final CTA -->
    <section class="ec-b-section sv-doodle-band">
      <div class="sr-container">
        <div class="ec-b-final-cta reveal">
          <div>
            <h3>Start Growing Your E-Commerce Business</h3>
            <p>If your Amazon, Flipkart, or Shopify store isn't converting the way it should — slow order growth, rising ad costs, or account health issues piling up — that's usually the right starting point for a conversation. Get in touch with Ritwik Sachdeva to talk through your e-commerce management needs.</p>
          </div>
          <div>
            <a href="contact-us/" class="ec-b-cta-btn">Book a Consultation <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <aside class="floating-dock" aria-label="Quick Contact and Scroll Actions">
    <a href="tel:+918178501096" class="dock-btn dock-call" data-tooltip="Call" aria-label="Call Ritwik Sachdeva">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
      </svg>
    </a>
    <a href="https://wa.me/918178501096" target="_blank" rel="noopener noreferrer" class="dock-btn dock-whatsapp"
      data-tooltip="WhatsApp" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.26-1.38a9.88 9.88 0 0 0 4.78 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm5.77 14.08c-.24.68-1.42 1.3-1.97 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.74-.64-3.06-1.32-5.06-4.41-5.21-4.61-.15-.2-1.24-1.65-1.24-3.15s.79-2.23 1.07-2.54c.28-.31.61-.39.81-.39h.58c.19 0 .44-.07.69.53.24.6.84 2.06.91 2.21.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.17-.32.39-.45.52-.15.15-.31.31-.13.62.18.31.79 1.3 1.7 2.11 1.17 1.04 2.16 1.36 2.47 1.51.31.15.49.13.67-.08.18-.2.77-.9.98-1.21.2-.31.41-.26.69-.15.28.1 1.78.84 2.08.99.31.15.51.23.59.35.07.13.07.74-.17 1.42z" />
      </svg>
    </a>
    <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
      class="dock-btn dock-instagram" data-tooltip="Instagram" aria-label="Open Instagram Profile">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
      </svg>
    </a>
    <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
      class="dock-btn dock-linkedin" data-tooltip="LinkedIn" aria-label="Open LinkedIn Profile">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z" />
      </svg>
    </a>
    <button type="button" id="dock-go-up" class="dock-btn dock-goup" data-tooltip="Go Up" aria-label="Scroll to top">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <line x1="12" y1="19" x2="12" y2="5" />
        <polyline points="5 12 12 5 19 12" />
      </svg>
    </button>
  </aside>

  <script src="js/main.js"></script>
  <script src="js/forms.js?v=20261224"></script>
  <script src="js/popup.js?v=20261224"></script>
  <script src="js/chatbot.js"></script>
  <script>
    (function () {
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      document.body.classList.add('ec-motion-ready');

      var groups = document.querySelectorAll('.ec-b-bento, .ec-b-audience');
      groups.forEach(function (group) {
        var items = group.children;
        for (var i = 0; i < items.length; i++) {
          items[i].style.setProperty('--ec-delay', (i * 90) + 'ms');
        }
      });

      var targets = document.querySelectorAll('.ec-b-section .reveal, .ec-b-section .ec-b-card, .ec-b-section .ec-b-audience-card');
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-in-view');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        targets.forEach(function (el) { io.observe(el); });
      } else {
        targets.forEach(function (el) { el.classList.add('is-in-view'); });
      }

      document.querySelectorAll('.ec-b-card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
          var rect = card.getBoundingClientRect();
          card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
          card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
        });
      });
    })();
  </script>
  <script src="js/service-visuals.js?v=20261231f" defer></script>
</body>

</html>