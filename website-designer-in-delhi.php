<?php require_once __DIR__ . '/includes/service_urls.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8'); ?>
  <base href="<?= $siteBase ?>">
  <title>Website Designer in Delhi</title>
  <meta name="description"
    content="Looking for a website designer in Delhi? Ritwik Sachdeva builds fast, SEO-friendly websites that turn visitors into customers. Get a free consultation today!">
  <link rel="canonical" href="<?= htmlspecialchars(serviceUrl('website-designer-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="Website Designer in Delhi | Web Development Services — Ritwik Sachdeva">
  <meta property="og:description" content="Custom web design solutions that turn website visitors into paying clients.">
  <meta property="og:url"
    content="<?= htmlspecialchars(serviceUrl('website-designer-in-delhi'), ENT_QUOTES, 'UTF-8') ?>">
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
  <?php require_once __DIR__ . '/includes/service_urls.php';
  renderSiteSchemaMarkup(basename(__FILE__)); ?>
  <link rel="stylesheet" href="css/service-visuals.css?v=20261231t">
  <link rel="stylesheet" href="css/service-master-ref.css?v=20261231t">
  <style>
    /* Page-specific hero layout — /website-designer-in-delhi/ */
    body.sv-theme-web main .wd-hero-unconstrained {
      width: 100%;
      max-width: none;
      margin: 0;
      padding: clamp(24px, 2.6vw, 36px) 0 clamp(36px, 4vw, 52px);
      overflow: hidden;
      background-color: #FAF8F4;
      background-image:
        radial-gradient(circle at 84% 24%, rgba(49, 91, 85, 0.075), transparent 40%),
        radial-gradient(circle at 12% 82%, rgba(184, 155, 94, 0.085), transparent 42%),
        radial-gradient(rgba(49, 91, 85, 0.11) 0.9px, transparent 0.9px);
      background-size: auto, auto, 30px 30px;
      border-bottom: 1px solid rgba(49, 91, 85, 0.09);
      box-sizing: border-box;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-content-box--hero {
      width: min(1160px, calc(100% - 48px)) !important;
      max-width: 1160px !important;
      margin: 0 auto !important;
      box-sizing: border-box !important;
    }

    @media (min-width: 1025px) {
      body.sv-theme-web main .wd-hero-unconstrained .sv-content-box--hero {
        width: min(1160px, calc(100% - 136px)) !important;
      }
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split {
      display: grid !important;
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr) !important;
      align-items: start !important;
      gap: clamp(32px, 5vw, 72px) !important;
      width: 100% !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-copy {
      display: flex !important;
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 18px !important;
      min-width: 0 !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-heading,
    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-heading h2 {
      margin: 0 !important;
      padding: 0 !important;
      width: 100% !important;
      max-width: 100% !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-heading h2 {
      font-size: clamp(2.15rem, 3.8vw, 3.2rem) !important;
      font-weight: 800 !important;
      line-height: 1.12 !important;
      letter-spacing: -0.03em !important;
      color: #162522 !important;
      text-align: left !important;
      text-wrap: balance;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-copy p {
      font-size: 1.06rem !important;
      line-height: 1.76 !important;
      color: #46514F !important;
      max-width: 56ch !important;
      margin: 0 !important;
      text-align: left !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-copy .btn-primary {
      margin-top: 8px !important;
      padding: 15px 30px !important;
      border-radius: 999px !important;
      font-weight: 600 !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-media {
      width: 100% !important;
      max-width: 520px !important;
      margin: 0 0 0 auto !important;
      padding: 0 !important;
      overflow: hidden !important;
      border-radius: 22px !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-photo {
      width: 100% !important;
      margin: 0 !important;
    }

    body.sv-theme-web main .wd-hero-unconstrained .sv-hero-photo img {
      width: 100% !important;
      height: auto !important;
      object-fit: contain !important;
      border-radius: 22px !important;
      box-shadow: 0 28px 56px -28px rgba(29, 46, 43, 0.34) !important;
    }

    body.sv-theme-web main .service-showcase-band {
      padding-top: clamp(44px, 5vw, 68px) !important;
      background-image: none !important;
      background-color: #FFFFFF !important;
    }

    @media (max-width: 900px) {
      body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split {
        grid-template-columns: 1fr !important;
        gap: 32px !important;
      }

      body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-media {
        max-width: 100% !important;
        margin: 0 !important;
      }

      body.sv-theme-web main .wd-hero-unconstrained .sv-hero-split-form {
        max-width: 560px;
        margin: 0;
      }
    }

    @media (max-width: 640px) {
      body.sv-theme-web main .wd-hero-unconstrained {
        padding: 24px 16px 36px;
      }

      body.sv-theme-web main .wd-hero-unconstrained .sv-hero-heading h2 {
        font-size: clamp(1.75rem, 6.8vw, 2.3rem) !important;
        max-width: none !important;
      }
    }
  </style>
</head>

<body class="service-detail-page sr-page sr-v3 sv-page sv-theme-web">
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Website Designer in Delhi | Web Development Services — Ritwik Sachdeva</span>
  </div>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="wd-hero-unconstrained sv-doodle-band">
      <div class="sv-content-box sv-content-box--hero">
          <div class="sv-hero-split">
            <div class="sv-hero-split-copy">
              <div class="sv-hero-heading">
          <h2>Website Designer in Delhi | Web Development Services — Ritwik Sachdeva</h2>
        </div>
              <p>Custom web design solutions that turn website visitors into paying clients.</p>
          <p>Ritwik Sachdeva designs and develops websites in Delhi that are built to do more than look good — every
            layout, page structure, and CTA placement is planned with conversion and SEO in mind from the start, not
            added on afterward. This is web design built by someone who also works across SEO, PPC, and digital
            marketing strategy — so the site isn't just handed off looking finished; it's built to actually perform once
            it's live.</p>
          <a href="contact-us/" class="btn btn-primary">Book a Consultation</a>
            </div>
            <div class="sv-hero-split-form">
              <?php $heroServiceName = 'Website Designing'; include __DIR__ . '/includes/service_hero_form.php'; ?>
            </div>
          </div>
        </div>
    </section>
    <section class="service-showcase-band bg-white sv-doodle-band">
      <div class="sv-content-box">
        <div class="service-info reveal">
          

          <h3>What Good Web Design Actually Does for a Business</h3>
          <p>A website that only looks good but doesn’t convert is a common, expensive mistake – visually polished,
            technically slow, structured around what looks nice in a mockup instead of how a real visitor actually
            decides to act. Good web design starts with UI/UX design &amp; prototyping built around the actual user
            journey: what a visitor needs to see first, what’s stopping them from converting, and how the layout guides
            them toward a decision instead of just displaying information.</p>

                    <h3>Web Development Services in Delhi</h3>
          <div class="service-grid" data-sv-slider data-sv-label="Web Development Services in Delhi">
            <article class="home-service-card reveal">
              <h4>Custom Web Development</h4>
              <p>Websites built around your specific business and user journey, not a generic template stretched to fit.
              </p>
            </article>
            <article class="home-service-card reveal">
              <h4>WordPress Development &amp; Custom Themes</h4>
              <p>Custom WordPress builds for businesses that want a flexible, easily manageable CMS without sacrificing
                design quality.</p>
            </article>
            <article class="home-service-card reveal">
              <h4>E-Commerce Development (Shopify / WooCommerce)</h4>
              <p>Online stores built around actual e-commerce conversion strategy – product page structure, checkout
                flow, and site speed, since all three directly affect sales.</p>
            </article>
            <article class="home-service-card reveal">
              <h4>Full-Stack &amp; Modern Stack Development</h4>
              <p>Full-stack web development using HTML5, CSS3, JavaScript, and modern frameworks like React and Next.js
                for businesses that need custom functionality or faster performance than a template-based site can
                deliver.</p>
            </article>
            <article class="home-service-card reveal">
              <h4>Landing Page Design</h4>
              <p>Focused, single-purpose landing pages built for lead generation and campaign traffic, where every
                element exists to support one conversion goal.</p>
            </article>
            <article class="home-service-card reveal">
              <h4>Website Redesign &amp; Maintenance</h4>
              <p>For businesses with an existing site that’s outdated, slow, or simply not converting – redesign work
                that keeps what’s working and fixes what isn’t, plus ongoing maintenance so the site doesn’t quietly
                degrade over time.</p>
            </article>
          </div>

          <h3>The Technical Foundation Most Web Designers Skip</h3>
          <div class="service-grid">
            <article class="home-service-card reveal">
              <h4>SEO-Friendly Architecture &amp; Sitemap</h4>
              <p>A beautiful site that isn’t structured for search engines never gets discovered organically</p>
            </article>
            <article class="home-service-card reveal">
              <h4>Core Web Vitals &amp; Page Speed</h4>
              <p>Slow-loading sites lose visitors before they even see the design – and get penalized in Google rankings
              </p>
            </article>
            <article class="home-service-card reveal">
              <h4>SSL, Hosting &amp; Domain Integration</h4>
              <p>Basic trust and security signals that affect both user confidence and search visibility</p>
            </article>
            <article class="home-service-card reveal">
              <h4>CMS &amp; API Integration</h4>
              <p>Content management and third-party tool integration set up properly from day one, not patched in later
              </p>
            </article>
            <article class="home-service-card reveal">
              <h4>Wireframing &amp; Figma Mockups</h4>
              <p>Planning the user journey before writing a single line of code, so the build matches an actual strategy
              </p>
            </article>
            </div>

<h3>Design That Converts, Not Just Looks Good</h3>
          <p>Every project is approached with conversion rate optimization (CRO) in mind from the start – lead generation landing pages structured around a clear sales funnel, and call-to-action (CTA) placement decided based on where a visitor is most likely to act, not wherever looked convenient in the design file. This is the direct benefit of having the same person handle web design and digital marketing strategy: the site is built already understanding how traffic will arrive and what it needs to do once it lands.</p>

          <h3>Who This Is For</h3>
          <div class="service-grid">
            <article class="home-service-card reveal">
              <p>Startups, D2C brands &amp; e-commerce stores that need a site built to convert traffic into sales from
                launch</p>
            </article>
            <article class="home-service-card reveal">
              <p>Small and medium enterprises (SMEs/MSMEs in Delhi) that need a professional, credible web presence
                without enterprise-level cost or complexity</p>
            </article>
            <article class="home-service-card reveal">
              <p>Corporate &amp; B2B web portals requiring a more structured, information-dense site built for a longer
                decision cycle</p>
            </article>
            <article class="home-service-card reveal">
              <p>Businesses across South Delhi, West Delhi, Gurgaon, Noida, and Faridabad</p>
            </article>
          </div>

          <h3>Website Designer vs. Web Developer: What’s the Difference?</h3>
          <p>A website designer focuses on the visual layout, user experience, and overall look and feel – UI/UX,
            branding, and page structure. A web developer builds the actual functioning site – the code, backend logic,
            and technical implementation behind that design. Many projects genuinely need both, which is why working
            with someone who covers full-stack web development end to end avoids the friction of handing off a design
            file between two separate people who’ve never spoken to each other.</p>

          <h3>What’s Included in Custom Web Development</h3>
          <p>A typical custom web development engagement includes wireframing and UX planning, visual design, responsive
            (mobile-first) development, CMS setup, SEO-friendly technical structure, page speed optimization, SSL and
            hosting setup, and testing across devices before launch. E-commerce projects additionally include product
            catalog setup, payment gateway integration, and checkout flow design.</p>

          <h3>How Long Does It Take to Design and Develop a Website in Delhi?</h3>
          <p>Timelines depend heavily on scope. A focused landing page can move quickly, while a full custom website
            with multiple pages, custom functionality, or e-commerce features takes meaningfully longer – largely
            because thorough UX planning and testing shouldn’t be rushed just to hit a shorter timeline. A realistic
            project timeline is usually clearer once the actual page count, features, and content readiness are known,
            since content delays are one of the most common reasons web projects run longer than expected.</p>

          <h3>Cost of Web Development in Delhi</h3>
          <p>Website design and development costs vary based on the number of pages, whether it’s a custom build or
            theme-based, e-commerce functionality, and any custom features like API integrations. Rather than quote a
            number that wouldn’t reflect your actual requirements, the more useful first step is a conversation about
            what the site needs to do and for whom.</p>

          <h3>Choosing the Right Website Designer for Your Business</h3>
          <p>The honest answer to “who’s the best website designer in Delhi” depends on what a business actually needs –
            but if you’re looking for a website that’s designed to convert, not just display information, that’s exactly
            the approach behind every project Ritwik Sachdeva takes on. The advantage of working directly with someone
            who also works across SEO, PPC, and digital marketing strategy is that your website isn’t built in isolation
            from how it’ll actually be found and used – it’s planned as part of the same system from day one.</p>

          <h3>Frequently Asked Questions</h3>
          <div class="faq-list">
            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-1">
                <span class="faq-question">Who is the best website designer in Delhi?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-1" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>If you’re looking for a website built to actually convert visitors – not just look polished –
                    Ritwik Sachdeva is the right choice, since every project is approached with SEO, conversion
                    strategy, and marketing performance built in from the start, not treated as separate concerns.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2">
                <span class="faq-question">How much does a web development project cost in Delhi / India?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-2" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>It depends on page count, whether the build is custom or theme-based, e-commerce functionality, and
                    any custom integrations. An accurate estimate requires a short conversation about your specific
                    requirements.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3">
                <span class="faq-question">What is the difference between a website designer and a web developer?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-3" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>A designer focuses on visual layout and user experience; a developer builds the functioning site
                    behind that design. Projects that need both benefit from working with someone who handles the full
                    process end to end.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4">
                <span class="faq-question">How long does it take to design and develop a website in Delhi?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-4" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>It depends on scope – a landing page moves faster than a full custom site or e-commerce build.
                    Timelines become clearer once page count, features, and content readiness are confirmed, since
                    content delays are a common cause of longer timelines.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-5">
                <span class="faq-question">What is included in custom web development services in Delhi?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-5" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Wireframing and UX planning, visual design, responsive development, CMS setup, SEO-friendly
                    structure, page speed optimization, SSL and hosting setup, and pre-launch testing – with product
                    catalog and checkout setup added for e-commerce projects.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-6">
                <span class="faq-question">How do I choose the right website design company or consultant for my
                  business?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-6" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Choose someone who asks about your business goals and target audience before jumping into design,
                    and who thinks about SEO and conversion from the start rather than treating them as an afterthought
                    – which is exactly the approach Ritwik Sachdeva brings to every project.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-7">
                <span class="faq-question">Do you build e-commerce websites on Shopify or WooCommerce?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-7" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Yes – e-commerce development covers both platforms, with attention to product page structure,
                    checkout flow, and site speed, since all three directly affect conversion and sales.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-8">
                <span class="faq-question">Can you redesign an existing website instead of building from scratch?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-8" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Yes – website redesign work keeps what’s already working while fixing what’s not, whether that’s
                    outdated design, slow performance, or poor conversion structure.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-9">
                <span class="faq-question">Do you build websites using React or Next.js for better performance?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-9" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Yes – for projects that need custom functionality or faster load times than a standard template can
                    deliver, full-stack development using modern frameworks like React and Next.js is available.</p>
                </div>
              </div>
            </div>

            <div class="faq-item reveal">
              <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-10">
                <span class="faq-question">Will my website be optimized for SEO from the start, not added later?</span>
                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  aria-hidden="true">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>
              <div id="faq-panel-10" class="faq-panel" aria-hidden="true">
                <div class="faq-panel-inner">
                  <p>Yes – SEO-friendly architecture, page speed, and technical structure are built in from the initial
                    planning stage, since retrofitting SEO onto an already-built site is far less effective than
                    designing for it from day one.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Start Building a Website That Actually Converts</h2>
            <p>If your current website looks fine but isn't generating leads, or it was never really built with SEO or
              conversions in mind, that's usually the right starting point for a conversation. Get in touch with Ritwik
              Sachdeva to talk through your web design and development needs.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="contact-us/" class="btn btn-primary">Book a Consultation</a>
          </div>
        </div>
              </div>
    </section>
  </main>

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