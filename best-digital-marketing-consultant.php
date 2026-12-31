<?php require_once __DIR__ . '/includes/service_urls.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8'); ?>
  <base href="<?= $siteBase ?>">
  <title>Delhi’s Most Trusted &amp; Best Digital Marketing Consultant</title>
  <meta name="description" content="Looking for the best digital marketing consultant in Delhi? Ritwik Sachdeva delivers data-driven SEO, PPC &amp; social media strategies. Book a free consultation">
  <link rel="canonical" href="<?= htmlspecialchars(serviceUrl('best-digital-marketing-consultant'), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="Best Marketing Consultant in Delhi | Ritwik Sachdeva">
  <meta property="og:description" content="Ritwik Sachdeva is a performance-focused best digital marketing consultant based in Delhi, helping brands grow through strategic SEO, social media marketing, and paid advertising.">
  <meta property="og:url" content="<?= htmlspecialchars(serviceUrl('best-digital-marketing-consultant'), ENT_QUOTES, 'UTF-8') ?>">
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
    .skip-link {
      position: absolute;
      top: -60px;
      left: 16px;
      z-index: 2000;
      padding: 10px 16px;
      border-radius: var(--radius-sm);
      background: var(--bg-elevated);
      color: var(--text-main);
    }

    .skip-link:focus {
      top: 16px;
    }
  </style>
  <link rel="stylesheet" href="css/service-visuals.css?v=20261231t">
  <link rel="stylesheet" href="css/service-master-ref.css?v=20261231t">
  <?php require_once __DIR__ . '/includes/service_urls.php'; renderSiteSchemaMarkup(basename(__FILE__)); ?>
  <style>
    /* Page-specific overrides — /best-digital-marketing-consultant/ */

    /* A. Larger, bolder hero H1 & clean balanced hero spacing */
    body.sv-theme-consult main .sv-hero-split-copy .sv-hero-heading h1 {
      font-size: clamp(2.45rem, 4.4vw, 3.6rem) !important;
      font-weight: 800 !important;
      line-height: 1.07 !important;
      letter-spacing: -0.032em !important;
      color: #162522 !important;
      margin: 0 0 16px !important;
      max-width: 14ch !important;
    }

    body.sv-theme-consult main #brand-strategy {
      padding-top: 48px !important;
    }

    body.sv-theme-consult main .sv-hero-split {
      align-items: flex-start !important;
      gap: clamp(40px, 5vw, 72px) !important;
    }

    body.sv-theme-consult main .sv-hero-split-copy .sv-hero-heading {
      margin-top: 0 !important;
      padding-top: 0 !important;
    }

    /* C. Seamless infinite horizontal brand logo marquee */
    body.sv-theme-consult main .bd-marquee {
      position: relative;
      overflow: hidden;
      width: 100%;
      padding: 18px 0;
      -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
      mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }

    body.sv-theme-consult main .bd-marquee-track {
      display: flex;
      align-items: center;
      width: max-content;
      gap: 28px;
      animation: bd-marquee-scroll 26s linear infinite;
    }

    body.sv-theme-consult main .bd-marquee:hover .bd-marquee-track {
      animation-play-state: paused;
    }

    body.sv-theme-consult main .bd-marquee-item {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 188px;
      height: 88px;
      padding: 14px 20px;
      border-radius: 16px;
      background: #FFFFFF;
      border: 1px solid rgba(49, 91, 85, 0.14);
      box-shadow: 0 10px 24px -18px rgba(29, 46, 43, 0.2);
      flex-shrink: 0;
      box-sizing: border-box;
    }

    body.sv-theme-consult main .bd-marquee-item img {
      max-width: 100%;
      max-height: 58px;
      width: auto;
      height: auto;
      object-fit: contain;
      display: block;
    }

    @keyframes bd-marquee-scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(calc(-50% - 14px)); }
    }

    /* D. Clean aligned 4-column Statistics row */
    body.sv-theme-consult main .bd-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 22px;
      width: 100%;
      max-width: 100%;
      margin: 28px 0 8px;
      align-items: stretch;
    }

    body.sv-theme-consult main .bd-stat-card {
      display: flex;
      flex-direction: column-reverse;
      justify-content: center;
      align-items: center;
      text-align: center;
      gap: 10px;
      padding: 32px 22px;
      border-radius: 18px;
      background: #FFFFFF;
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-top: 4px solid #315B55;
      box-shadow: 0 14px 32px -24px rgba(29, 46, 43, 0.22);
      box-sizing: border-box;
      transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease;
    }

    body.sv-theme-consult main .bd-stat-card:nth-child(even) {
      background: #FAF8F4;
      border-color: rgba(184, 155, 94, 0.3);
      border-top-color: #B89B5E;
    }

    body.sv-theme-consult main .bd-stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 22px 42px -24px rgba(29, 46, 43, 0.28);
    }

    body.sv-theme-consult main .bd-stat-card p {
      font-size: clamp(2.15rem, 3.2vw, 2.95rem) !important;
      font-weight: 800 !important;
      line-height: 1.05 !important;
      letter-spacing: -0.025em !important;
      color: #1D2E2B !important;
      margin: 0 !important;
      white-space: nowrap !important;
      text-align: center !important;
    }

    body.sv-theme-consult main .bd-stat-card h3 {
      font-size: 0.98rem !important;
      font-weight: 600 !important;
      line-height: 1.38 !important;
      color: #46514F !important;
      margin: 0 !important;
      text-align: center !important;
    }

    @media (max-width: 960px) {
      body.sv-theme-consult main .bd-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 640px) {
      body.sv-theme-consult main .bd-stats-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }

      body.sv-theme-consult main .bd-marquee-item {
        width: 152px;
        height: 76px;
        padding: 12px 16px;
      }

      body.sv-theme-consult main .bd-marquee-item img {
        max-height: 48px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      body.sv-theme-consult main .bd-marquee-track {
        animation: none;
        flex-wrap: wrap;
        width: 100%;
        justify-content: center;
      }
      body.sv-theme-consult main .bd-marquee-item--dup {
        display: none;
      }
      body.sv-theme-consult main .bd-stat-card {
        transition: none;
      }
    }
  
    /* Our Results — 7-image seamless horizontal marquee (page-scoped) */
    body.sv-theme-consult main .bd-results-marquee {
      position: relative;
      overflow: hidden;
      width: 100%;
      padding: 18px 0;
      -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
      mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
    }

    body.sv-theme-consult main .bd-results-track {
      display: flex;
      align-items: center;
      width: max-content;
      gap: 24px;
      animation: bd-results-scroll 34s linear infinite;
    }

    body.sv-theme-consult main .bd-results-marquee:hover .bd-results-track {
      animation-play-state: paused;
    }

    body.sv-theme-consult main .bd-results-item {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 340px;
      height: 260px;
      padding: 10px;
      border-radius: 16px;
      background: #FFFFFF;
      border: 1px solid rgba(49, 91, 85, 0.14);
      box-shadow: 0 12px 26px -18px rgba(29, 46, 43, 0.22);
      flex-shrink: 0;
      box-sizing: border-box;
      overflow: hidden;
    }

    body.sv-theme-consult main .bd-results-item img {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
      object-fit: contain;
      display: block;
      border-radius: 10px;
    }

    @keyframes bd-results-scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(calc(-50% - 12px)); }
    }

    @media (max-width: 640px) {
      body.sv-theme-consult main .bd-results-item {
        width: 260px;
        height: 200px;
        padding: 8px;
      }

      body.sv-theme-consult main .bd-results-track {
        gap: 16px;
      }

      @keyframes bd-results-scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-50% - 8px)); }
      }
    }

    @media (prefers-reduced-motion: reduce) {
      body.sv-theme-consult main .bd-results-track {
        animation: none;
        flex-wrap: wrap;
        width: 100%;
        justify-content: center;
      }
      body.sv-theme-consult main .bd-results-item--dup {
        display: none;
      }
    }
  </style>
</head>

<body class="service-detail-page sr-page sr-v3 sv-page sv-theme-consult">
  <a class="skip-link" href="<?= $siteBase ?>best-digital-marketing-consultant/#main-content">Skip to content</a>
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Best Marketing Consultant</span>
  </div>

  <!-- Fixed Header -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main-content">
    <section id="brand-strategy" class="service-showcase-band sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box sv-content-box--hero">
          <div class="sv-hero-split">
            <div class="sv-hero-split-copy">
              <div class="sv-hero-heading">
          <h1>THE BEST<br>MARKETING<br>CONSULTANT IN<br>DELHI</h1>
        </div>
              <span class="eyebrow">WHO WE ARE</span>
            
            <p>Ritwik Sachdeva is a performance-focused best digital marketing consultant based in Delhi, helping brands grow through strategic SEO, social media marketing, and paid advertising.</p>
            <p>With a deep understanding of audience behavior and data-driven marketing, Ritwik creates campaigns that increase visibility, generate quality leads, and deliver measurable results not just impressions. Every strategy is customized, transparent, and aligned with business goals, making him a trusted choice for startups, entrepreneurs, and growing brands looking for real digital growth.</p>
            <p>Ritwik Sachdeva Digital Marketing Consultant</p>
            </div>
            <div id="strategy-call-form" class="sv-hero-split-form">
              <?php $heroServiceName = 'Digital Marketing Consulting'; include __DIR__ . '/includes/service_hero_form.php'; ?>
            </div>
          </div>
      </div>
      </div>
    </section>

    <section class="section-pad home-band-alt">
      <div class="sr-container">
        <div class="sv-content-box">
          

        <div class="section-header reveal">
          <h2>Proven Digital Impact</h2>
          <p>Real numbers that showcase performance, consistency, and measurable growth.</p>
        </div>
        <div class="home-results-grid">
          <article class="home-result-card reveal">
            <h3>100 M+</h3>
            <p>Social Media Reach Generated</p>
          </article>
          <article class="home-result-card reveal">
            <h3>100 +</h3>
            <p>Successful Projects Delivered</p>
          </article>
          <article class="home-result-card reveal">
            <h3>500 +</h3>
            <p>Marketing Campaigns Executed</p>
          </article>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-header reveal">
          <h2>Our Digital Marketing Services</h2>
        </div>
        <div class="home-services-grid" data-sv-slider data-sv-label="Our Digital Marketing Services">
          <article class="sr-card reveal">
            <h3>Web Design &amp; Development</h3>
            <p>We create fast, responsive and high-converting websites tailored for your business growth.</p>
          </article>
          <article class="sr-card reveal">
            <h3>Social Media Marketing</h3>
            <p>Grow your brand with strategic content, engagement, and targeted campaigns.</p>
          </article>
          <article class="sr-card reveal">
            <h3>Content Writing</h3>
            <p>SEO-optimized content that drives traffic, builds trust, and converts visitors.</p>
          </article>
          <article class="sr-card reveal">
            <h3>Video Production &amp; Editing</h3>
            <p>High-quality videos and reels designed to capture attention and boost engagement.</p>
          </article>
          <article class="sr-card reveal">
            <h3>Performance Marketing</h3>
            <p>Data-driven ad campaigns focused on leads, sales, and ROI.</p>
          </article>
          <article class="sr-card reveal">
            <h3>SEO Services</h3>
            <p>Improve your Google rankings and drive organic traffic with proven SEO strategies.</p>
          </article>
        </div>
              </div>
      </div>
    </section>

    <section class="section-pad home-band-alt">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-header reveal">
          <h2>Trusted by Leading Brands</h2>
        </div>
        <div class="bd-marquee" aria-label="Trusted by Leading Brands">
          <div class="bd-marquee-track">
            <div class="bd-marquee-item"><img src="assets/images/brands/trektripper.webp" alt="Trektripper OPC Private Limited" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item"><img src="assets/images/brands/raise-india-foundation.webp" alt="Raise India Foundation" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item"><img src="assets/images/brands/delhi-6.webp" alt="Delhi-6 Restaurant" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item"><img src="assets/images/brands/printex.webp" alt="Printex" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item"><img src="assets/images/brands/harichand-steel.jpeg" alt="Harichand Steel" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item bd-marquee-item--dup" aria-hidden="true"><img src="assets/images/brands/trektripper.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item bd-marquee-item--dup" aria-hidden="true"><img src="assets/images/brands/raise-india-foundation.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item bd-marquee-item--dup" aria-hidden="true"><img src="assets/images/brands/delhi-6.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item bd-marquee-item--dup" aria-hidden="true"><img src="assets/images/brands/printex.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-marquee-item bd-marquee-item--dup" aria-hidden="true"><img src="assets/images/brands/harichand-steel.jpeg" alt="" loading="lazy" decoding="async"></div>
          </div>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section sv-doodle-band">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-header reveal">
          <h2>🚀 Our Results</h2>
        </div>
        <div class="bd-results-marquee" aria-label="Our Results">
          <div class="bd-results-track">
            <div class="bd-results-item"><img src="assets/images/results/client-result-1.webp" alt="Instagram views, reach, interactions, and follows analytics dashboard result" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-2.webp" alt="Meta ads performance overview showing profile visits and cost per result" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-3.webp" alt="Social media views analytics graph showing 584.4K views" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-4.webp" alt="Views growth analytics chart showing 4.0M views" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-5.webp" alt="Reach growth analytics chart showing 2.4M reach" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-6.webp" alt="Campaign metrics table showing CTR, average CPC, cost, and conversion rate" loading="lazy" decoding="async"></div>
            <div class="bd-results-item"><img src="assets/images/results/client-result-7.webp" alt="Social media views, reach, interactions, and follows results summary" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-1.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-2.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-3.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-4.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-5.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-6.webp" alt="" loading="lazy" decoding="async"></div>
            <div class="bd-results-item bd-results-item--dup" aria-hidden="true"><img src="assets/images/results/client-result-7.webp" alt="" loading="lazy" decoding="async"></div>
          </div>
        </div>
              </div>
      </div>
    </section>

    <section class="section-pad home-band-alt">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="reveal">
          <h2>Digital Marketing Results That Speak for Themselves</h2>
          <p class="home-results-intro">I help brands grow through data-driven digital marketing strategies focused on visibility, leads, and revenue. Every campaign is optimized for performance, scalability, and long-term success—because numbers matter more than promises.</p>
        </div>
        <div class="bd-stats-grid">
          <article class="bd-stat-card reveal">
            <h3>Years of experience</h3>
            <p>6</p>
          </article>
          <article class="bd-stat-card reveal">
            <h3>Qualified Leads Generated</h3>
            <p>100K</p>
          </article>
          <article class="bd-stat-card reveal">
            <h3>Brands Scaled</h3>
            <p>120+</p>
          </article>
          <article class="bd-stat-card reveal">
            <h3>Client Satisfaction Rate</h3>
            <p>98%</p>
          </article>
        </div>
              </div>
      </div>
    </section>

    <section class="sr-section sv-doodle-band">
      <div class="sr-container">
        <div class="sr-cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Let's Build a Winning Digital Growth Strategy</h2>
            <p class="cta-banner-desc">Get a personalized digital marketing roadmap designed to increase traffic, leads, and revenue.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/#strategy-call-form" class="sr-btn-primary">Start Your Growth Plan</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section-pad home-band-alt">
      <div class="sr-container">
        <div class="sv-content-box">
        <div class="section-header reveal">
          <h2>The Person Behind The Work</h2>
          <h3>About Ritwik Sachdeva</h3>
        </div>
        <div class="home-results-grid">
          <article class="home-result-card reveal">
            <h3>01</h3><h4>Who He Is</h4>
            <p>Ritwik Sachdeva is a results-driven marketing consultant with strong experience in helping businesses grow through smart, practical strategies.</p>
          </article>
          <article class="home-result-card reveal">
            <h3>02</h3><h4>Why He Stands Out</h4>
            <p>He creates tailored marketing strategies based on the unique goals and challenges of each business, instead of using generic plans.</p>
          </article>
          <article class="home-result-card reveal">
            <h3>03</h3><h4>Expertise</h4>
            <p>Digital marketing, brand strategy, lead generation, performance marketing, and funnel optimization — end to end.</p>
          </article>
          <article class="home-result-card reveal">
            <h3>04</h3><h4>Client Benefit</h4>
            <p>He helps businesses identify gaps in their marketing, improve efficiency, and reduce unnecessary spend.</p>
          </article>
          <article class="home-result-card reveal">
            <h3>05</h3><h4>Client Trust</h4>
            <p>Clients value his transparent communication and realistic growth approach over unrealistic marketing promises.</p>
          </article>
        </div>
              </div>
      </div>
    </section>

    <section class="section-pad contact-form-band">
      <div class="sr-container">
        <div class="sr-cta-banner reveal" style="margin-top:40px;">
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