<?php require_once __DIR__ . '/includes/service_urls.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8'); ?>
  <base href="<?= $siteBase ?>">
  <title>Freelance Graphic Designer in Delhi</title>
  <meta name="description"
    content="Ritwik Sachdeva works as a freelance graphic designer and branding design consultant in Delhi, building brand identities that hold together across every touchpoint — logo, business card, social media creative, and pitch deck all pulling from the same visual system instead of looking like they were designed by different people at different times.">
  <link rel="canonical" href="<?= htmlspecialchars(serviceUrl('freelance-graphic-designer-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="Freelance Graphic Designer &amp; Branding Design Consultant in Delhi &mdash; Ritwik Sachdeva">
  <meta property="og:description"
    content="Ritwik Sachdeva works as a freelance graphic designer and branding design consultant in Delhi, building brand identities that hold together across every touchpoint — logo, business card, social media creative, and pitch deck all pulling from the same visual system instead of looking like they were designed by different people at different times.">
  <meta property="og:url" content="<?= htmlspecialchars(serviceUrl('freelance-graphic-designer-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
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
  <link rel="stylesheet" href="css/service-detail-v3.css?v=20261230">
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
  <link rel="stylesheet" href="css/service-master-ref.css?v=20261231t">
  <?php require_once __DIR__ . '/includes/service_urls.php'; renderSiteSchemaMarkup(basename(__FILE__)); ?>
  <style>
    /* Page-specific overrides — /freelance-graphic-designer-in-delhi/ only */
    body.sv-theme-design main .gd-package-cost-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 28px;
      width: 100%;
      max-width: 100%;
      margin: 40px 0 44px;
      align-items: stretch;
    }

    body.sv-theme-design main .gd-package-cost-card {
      display: flex;
      flex-direction: column;
      height: 100%;
      min-width: 0;
      padding: 34px 32px;
      border-radius: 18px;
      box-sizing: border-box;
      text-align: left;
      transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease;
    }

    body.sv-theme-design main .gd-package-cost-card:first-child {
      background: #FFFFFF;
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-top: 4px solid #315B55;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.22);
    }

    body.sv-theme-design main .gd-package-cost-card:nth-child(2) {
      background: #FAF8F4;
      border: 1px solid rgba(184, 155, 94, 0.3);
      border-top: 4px solid #B89B5E;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.18);
    }

    body.sv-theme-design main .gd-package-cost-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 22px 42px -24px rgba(29, 46, 43, 0.28);
    }

    body.sv-theme-design main .gd-package-cost-card h2 {
      font-size: clamp(1.38rem, 2.05vw, 1.72rem);
      line-height: 1.26;
      letter-spacing: -0.02em;
      color: #1D2E2B;
      margin: 0 0 16px;
      max-width: none;
      text-align: left;
    }

    body.sv-theme-design main .gd-package-cost-card p {
      font-size: 1.01rem;
      line-height: 1.8;
      color: #3C4745;
      margin: 0;
      max-width: none;
      text-align: left;
    }

    @media (max-width: 860px) {
      body.sv-theme-design main .gd-package-cost-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin: 30px 0 34px;
      }

      body.sv-theme-design main .gd-package-cost-card {
        padding: 26px 22px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      body.sv-theme-design main .gd-package-cost-card {
        transition: none;
      }
    }
  </style>
</head>

<body class="service-detail-page sr-page sr-v3 sv-page sv-theme-design">
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Consulting Services</span>
  </div>

  <!-- Fixed Header -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="sr-hero sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box sv-content-box--hero">
          <div class="sv-hero-split">
            <div class="sv-hero-split-copy">
              <div class="sv-hero-heading">
          <h1>Freelance Graphic Designer &amp; Branding Design Consultant in Delhi — Ritwik Sachdeva</h1>
        </div>
              <span class="eyebrow">Custom design solutions that build a cohesive, memorable brand identity — not just one-off graphics.</span>
            
            <div><p>Ritwik Sachdeva works as a freelance graphic designer and branding design consultant in Delhi, building brand identities that hold together across every touchpoint — logo, business card, social media creative, and pitch deck all pulling from the same visual system instead of looking like they were designed by different people at different times.</p></div>
            <div class="sr-hero-actions">
              <a href="contact-us/" class="sr-btn-primary">Book a Consultation <span aria-hidden="true">→</span></a>
            </div>
            </div>
            <div class="sv-hero-split-form">
            <?php $heroServiceName = 'Graphic Design & Branding'; include __DIR__ . '/includes/service_hero_form.php'; ?>
          </div>
          </div>
          
      </div>
      </div>
    </section>

    <section class="sr-section sr-section--surface sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        
        <div class="gd-comparison-section reveal">
          <div class="section-heading gd-comparison-heading">
<h3>Graphic Designer vs. Branding Design Consultant: What’s the Difference?</h3>
          </div>
          <div class="gd-comparison-grid">
            <article class="home-service-card gd-comparison-card">
              <h4>Graphic Designer</h4>
              <p>typically executes individual design pieces – a logo, a flyer, a social media post.</p>
            </article>
            <article class="home-service-card gd-comparison-card">
              <h4>Branding Design Consultant</h4>
              <p>works a level up: defining brand strategy, positioning, and visual identity system first, so every individual design piece that follows has a consistent foundation to draw from.</p>
            </article>
          </div>
          <p class="gd-comparison-note">Many freelance designers only offer the first; fewer offer both – which is usually why brands end up with a decent logo but a visual identity that feels disconnected everywhere else.</p>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Brand Identity Design Services</h2></div>
        <div class="sr-grid">
          <article class="sr-card reveal"><h3>Logo Design &amp; Visual Identity</h3><p>Logo design built alongside typography, color palette, and visual hierarchy decisions – not as an isolated deliverable disconnected from the rest of the brand.</p></article>
          <article class="sr-card reveal"><h3>Brand Style Guide &amp; Brand Book</h3><p>A documented brand guidelines system covering logo usage, color codes, typography, and tone, so the brand stays consistent even as more people touch it over time.</p></article>
          <article class="sr-card reveal"><h3>Rebranding &amp; Brand Architecture</h3><p>Rebranding strategy for businesses that have outgrown their original identity or need repositioning against a changed market or competitive landscape.</p></article>
          <article class="sr-card reveal"><h3>Creative Direction</h3><p>Overarching creative direction across campaigns and collateral, so new design work stays aligned with brand messaging and visual tone of voice instead of drifting over time.</p></article>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section sr-section--surface sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Design Collateral &amp; Marketing Assets</h2></div>
        <div class="sr-grid" data-sv-slider data-sv-label="Design Collateral and Marketing Assets">
          <article class="sr-card reveal"><h3>Business Card, Letterhead &amp; Corporate Stationery</h3><p>the everyday brand touchpoints that quietly signal professionalism (or the lack of it)</p></article>
          <article class="sr-card reveal"><h3>Company Profile &amp; Brochure Design</h3><p>for businesses that need a polished, print-ready leave-behind for clients or investors</p></article>
          <article class="sr-card reveal"><h3>Pitch Deck &amp; Presentation Design</h3><p>visual storytelling built to support the narrative, not distract from it</p></article>
          <article class="sr-card reveal"><h3>Packaging &amp; Label Design</h3><p>for product-based brands where the packaging often is the first (and sometimes only) brand impression</p></article>
          <article class="sr-card reveal"><h3>Social Media Creatives &amp; Ad Creatives</h3><p>digital banners and campaign assets designed with actual platform specs and performance in mind, not resized print graphics</p></article>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Strategic Branding, Not Just Visual Design</h2></div>
        <p class="reveal">Good branding work starts with brand strategy and target audience alignment before any visual design begins – understanding brand positioning, how the brand should be perceived, and how it needs to differentiate in a crowded market. Visual storytelling and brand messaging are built from that strategic foundation, which is why identity work that skips this step often produces visuals that look fine but don’t actually communicate anything specific about the business.</p>
              </div>
      </div>
    </section>

    <section class="sr-section sr-section--surface sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Tools &amp; Process</h2></div>
        <p class="reveal">Design work is done using Adobe Creative Cloud (Illustrator, Photoshop, InDesign) for professional-grade vector and raster assets, and Figma for collaborative design and layout work where needed. Every project is delivered with proper, print-ready files and scalable vector assets – so a logo works as well on a billboard as it does on a favicon, without quality loss or last-minute file format issues.</p>
              </div>
      </div>
    </section>

    <section class="sr-section">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Why Hire a Freelance Graphic Designer Instead of a Design Agency?</h2></div>
        <p class="reveal">A freelance designer typically means working directly with the person actually doing the design – no account manager relaying feedback, no junior designer executing someone else’s brief. That usually means faster turnaround and more consistent creative direction across a project, since the same person who understands the brand strategy is the one making every visual decision. An agency can make sense for very large, multi-team projects, but for most brand identity and collateral work, a freelance consultant offers a tighter, more accountable process.</p>

        <div class="gd-package-cost-grid">
          <article class="gd-package-cost-card reveal">
            <h2>What’s Included in a Complete Brand Identity Package</h2>
        <p class="reveal">A complete brand identity engagement typically includes logo design (with variations for different use cases), a defined color palette and typography system, a documented brand style guide, and core collateral like business cards and letterhead. Depending on the business, it can extend to packaging, social media templates, and a pitch deck – built to be immediately usable rather than requiring further design work before launch.</p>
          </article>
          <article class="gd-package-cost-card reveal">
            <h2>Cost of Freelance Graphic Design in Delhi NCR</h2>
        <p class="reveal">Freelance graphic design and branding costs vary based on project scope – a single logo is priced very differently from a full brand identity system with a style guide and multiple collateral pieces. Because pricing depends heavily on what’s actually needed, the more useful starting point is a conversation about your brand’s current stage and what deliverables you need.</p>
          </article>
        </div>

        <div class="section-heading reveal"><h2>How to Hire the Best Freelance Branding Consultant in Delhi</h2></div>
        <p class="reveal">If you’re looking for a branding consultant who thinks about strategy and market positioning – not just how a logo looks – Ritwik Sachdeva is worth talking to, especially given the added advantage of a visual identity built with performance marketing expertise behind it. A brand identity designed by someone who also works across digital marketing, SEO, and paid advertising tends to translate more directly into social media creatives, ad campaigns, and marketing assets that actually perform – instead of a beautiful identity that has to be reinterpreted by a separate marketing team later.</p>
              </div>
      </div>
    </section>

    <section class="sr-section sr-section--surface sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-heading reveal"><h2>Frequently Asked Questions</h2></div>
        <div class="faq-list">
          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-1">
              <span class="faq-question">How much does a freelance graphic designer charge in Delhi NCR?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-1" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Freelance graphic design and branding costs vary based on project scope and the deliverables required.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2">
              <span class="faq-question">What is the difference between a graphic designer and a branding design consultant?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-2" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>A graphic designer typically executes individual design pieces, while a branding design consultant defines the broader brand strategy and visual identity system.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3">
              <span class="faq-question">What is included in a complete brand identity design package?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-3" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>A complete package can include logo design, color palette, typography, brand style guide, and core brand collateral.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4">
              <span class="faq-question">How do I hire the best freelance branding consultant in Delhi?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-4" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Look for someone who understands both branding strategy and how the identity will be used across marketing channels.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-5">
              <span class="faq-question">Why hire a freelance graphic designer instead of a design agency?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-5" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>A freelance designer usually means working directly with the person doing the design, offering a tighter and more accountable process.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-6">
              <span class="faq-question">Do you design social media creatives and ad creatives, not just logos?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-6" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Social media creatives and ad creatives can be designed as part of a consistent visual identity system.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-7">
              <span class="faq-question">Can you help with a company profile or pitch deck, not just a logo?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-7" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Company profiles, brochures, pitch decks, and presentation design are included within the broader design collateral services.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-8">
              <span class="faq-question">Do you offer rebranding services for businesses that already have a logo?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-8" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Rebranding and brand architecture can help businesses that have outgrown their original identity or need repositioning.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-9">
              <span class="faq-question">Is packaging and label design part of your branding services?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-9" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Yes. Packaging and label design can be included for product-based brands where packaging is an important brand touchpoint.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-10">
              <span class="faq-question">What design software and tools do you use for branding projects?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="faq-panel-10" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Design work uses Adobe Creative Cloud including Illustrator, Photoshop and InDesign, along with Figma where needed for collaborative design and layout work.</p>
              </div>
            </div>
          </div>
        </div>
                </div>
        <div class="sr-cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Want to Talk About Your Marketing?</h2>
            <p class="cta-banner-desc">Start with a short conversation about where things stand today.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="https://ritwiksachdeva.in/contact-us/" class="sr-btn-primary">Book a Consultation</a>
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
  <script src="js/service-detail-v3.js?v=20261230"></script>
  <script src="js/service-visuals.js?v=20261231f" defer></script>
</body>

</html>