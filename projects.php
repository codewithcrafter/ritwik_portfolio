<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Case Studies | Ritwik Sachdeva &mdash; Marketing Consultant Portfolio</title>
  <meta name="description"
    content="Explore marketing consulting case studies by Ritwik Sachdeva across Launch Campaigns, Brand Strategy, E-commerce Growth, and Creative Strategy.">
  <meta property="og:title" content="Case Studies | Ritwik Sachdeva &mdash; Marketing Consultant">
  <meta property="og:description"
    content="Interactive marketing portfolio featuring Launch Campaigns, Brand Strategy, E-commerce Growth, and Creative Strategy.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="assets/images/project-creative.jpg">
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228">
  <?php require_once __DIR__ . '/includes/service_urls.php'; renderSiteSchemaMarkup(basename(__FILE__)); ?>
</head>

<body>
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
    <span class="preloader-text">Loading Case Studies</span>
  </div>

  <!-- Fixed Header -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="./">Home</a> <span>/</span> <span>Projects</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <span class="eyebrow eyebrow-pink">Marketing Showcase</span>
            <h1>Selected Case Studies</h1>
          </div>
          <p style="max-width:460px;">Filter by category and open any case brief to explore positioning strategy,
            deliverables, and campaign concepts.</p>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <!-- Category Filters -->
        <div class="filter-bar" role="group" aria-label="Filter case studies by category">
          <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">All Case
            Studies</button>
          <button type="button" class="filter-btn" data-filter="Launch Campaigns" aria-pressed="false">Launch
            Campaigns</button>
          <button type="button" class="filter-btn" data-filter="Brand Strategy" aria-pressed="false">Brand
            Strategy</button>
          <button type="button" class="filter-btn" data-filter="E-commerce Growth" aria-pressed="false">E-commerce
            Growth</button>
          <button type="button" class="filter-btn" data-filter="Creative Strategy" aria-pressed="false">Creative
            Strategy</button>
        </div>

        <div class="projects-grid">
          <!-- Card 1 -->
          <article class="project-card reveal" data-category="Launch Campaigns">
            <div class="project-media">
              <span class="project-category-pill">Launch Campaigns</span>
              <img src="assets/images/project-landing.jpg" alt="Velvet Crumb Artisan Bakery brand launch showcase">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="velvet-crumb"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Velvet Crumb &mdash; Artisan Bakery Launch</h3>
              <p>A warm seasonal product launch strategy with clear offer positioning, customer storytelling, and
                pre-order touchpoints.</p>
              <div class="tech-tags">
                <span class="tech-tag">Launch Strategy</span>
                <span class="tech-tag">Messaging</span>
                <span class="tech-tag">Customer Funnel</span>
                <span class="tech-tag">Brand Voice</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="velvet-crumb"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="velvet-crumb"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 2 -->
          <article class="project-card reveal" data-category="Brand Strategy">
            <div class="project-media">
              <span class="project-category-pill">Brand Strategy</span>
              <img src="assets/images/project-business.jpg"
                alt="Atelier Monolith Architecture brand positioning showcase">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="atelier-monolith"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Atelier Monolith &mdash; Brand Positioning</h3>
              <p>A refined positioning and B2B advisory framework built for an architectural practice with clear service
                clarity.</p>
              <div class="tech-tags">
                <span class="tech-tag">Brand Positioning</span>
                <span class="tech-tag">B2B Advisory</span>
                <span class="tech-tag">Content Architecture</span>
                <span class="tech-tag">SEO Brief</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="atelier-monolith"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="atelier-monolith"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 3 -->
          <article class="project-card reveal" data-category="E-commerce Growth">
            <div class="project-media">
              <span class="project-category-pill">E-commerce Growth</span>
              <img src="assets/images/project-ecommerce.jpg"
                alt="Bloom Botanicals skincare merchandising and digital campaign visual">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Bloom Botanicals &mdash; Skincare Growth</h3>
              <p>Customer journey and e-commerce merchandising blueprint featuring collection storytelling and retention
                campaigns.</p>
              <div class="tech-tags">
                <span class="tech-tag">E-commerce Growth</span>
                <span class="tech-tag">Retention</span>
                <span class="tech-tag">Merchandising</span>
                <span class="tech-tag">Paid Social</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 4 -->
          <article class="project-card reveal" data-category="Creative Strategy">
            <div class="project-media">
              <span class="project-category-pill">Creative Strategy</span>
              <img src="assets/images/project-creative.jpg"
                alt="Prism Creative digital studio campaign direction visual">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="prism-atelier"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Prism Creative &mdash; Campaign Direction</h3>
              <p>A vibrant brand voice and creative marketing playbook aligning messaging pillars, visual identity, and
                social direction.</p>
              <div class="tech-tags">
                <span class="tech-tag">Creative Direction</span>
                <span class="tech-tag">Brand Identity</span>
                <span class="tech-tag">Content Pillars</span>
                <span class="tech-tag">Positioning</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="prism-atelier"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="prism-atelier"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 5 -->
          <article class="project-card reveal" data-category="Launch Campaigns">
            <div class="project-media">
              <span class="project-category-pill">Launch Campaigns</span>
              <img src="assets/images/service-landing.jpg" alt="Aura Desk product go-to-market launch page"
                loading="lazy">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="aura-launch"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Aura Desk &mdash; Product Go-To-Market Plan</h3>
              <p>A focused launch messaging strategy crafted to frame clear product benefits and build early prospect
                demand.</p>
              <div class="tech-tags">
                <span class="tech-tag">Go-To-Market</span>
                <span class="tech-tag">Value Framing</span>
                <span class="tech-tag">Waitlist Funnel</span>
                <span class="tech-tag">Copy Direction</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="aura-launch"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="aura-launch"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 6 -->
          <article class="project-card reveal" data-category="Brand Strategy">
            <div class="project-media">
              <span class="project-category-pill">Brand Strategy</span>
              <img src="assets/images/service-responsive.jpg"
                alt="Katha Advisory consultancy positioning across screens" loading="lazy">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="katha-digital"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Katha Advisory &mdash; Consultancy Growth</h3>
              <p>A structured brand narrative and thought-leadership roadmap built for high-trust advisory positioning.
              </p>
              <div class="tech-tags">
                <span class="tech-tag">Consultancy Brand</span>
                <span class="tech-tag">Thought Leadership</span>
                <span class="tech-tag">Audience Mapping</span>
                <span class="tech-tag">Journey Audit</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="katha-digital"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="katha-digital"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Marquee -->
    <div class="marquee-band marquee-pink" aria-hidden="true">
      <div class="marquee-track">
        <div class="marquee-group">
          <span>LAUNCH CAMPAIGNS</span><span class="marquee-dot"></span>
          <span>BRAND STRATEGY</span><span class="marquee-dot"></span>
          <span>E-COMMERCE GROWTH</span><span class="marquee-dot"></span>
          <span>CREATIVE DIRECTION</span><span class="marquee-dot"></span>
          <span>YOUR VISION, MY STRATEGY</span><span class="marquee-dot"></span>
        </div>
        <div class="marquee-group">
          <span>LAUNCH CAMPAIGNS</span><span class="marquee-dot"></span>
          <span>BRAND STRATEGY</span><span class="marquee-dot"></span>
          <span>E-COMMERCE GROWTH</span><span class="marquee-dot"></span>
          <span>CREATIVE DIRECTION</span><span class="marquee-dot"></span>
          <span>YOUR VISION, MY STRATEGY</span><span class="marquee-dot"></span>
        </div>
      </div>
    </div>

    <!-- Pre-Footer Compact Contact Form -->
    <section class="prefooter-contact" aria-labelledby="prefooter-contact-heading">
      <div class="container">
        <div class="prefooter-grid">
          <div class="reveal">
            <span class="eyebrow eyebrow-pink">Quick Message</span>
            <h2 id="prefooter-contact-heading">Like This Approach?</h2>
            <p style="margin-top:12px;">Tell me about the brand or campaign goals you want to achieve and I&rsquo;ll
              reply with a clear strategic plan.</p>
            <div style="margin-top:22px;display:grid;gap:8px;font-size:0.94rem;color:var(--color-chocolate);">
              <span><strong>Phone:</strong> <a href="tel:+918178501096">+91 8178501096</a></span>
              <span><strong>Email:</strong> <a
                  href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></span>
              <span><strong>Instagram:</strong> <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank"
                  rel="noopener noreferrer">@ritwik_sachdeva_official</a></span>
            </div>
          </div>

          <div class="compact-form-card reveal">
            <form data-portfolio-form="compact" novalidate>
              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label" for="compact-name-projects">Name *</label>
                  <input class="form-control" id="compact-name-projects" name="name" type="text" placeholder="Your name"
                    required>
                  <div class="field-error"></div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="compact-email-projects">Email *</label>
                  <input class="form-control" id="compact-email-projects" name="email" type="email"
                    placeholder="you@example.com" required>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="compact-message-projects">Message *</label>
                <textarea class="form-control" id="compact-message-projects" name="message" rows="3"
                  placeholder="Tell me about your brand goals..." required></textarea>
                <div class="field-error"></div>
              </div>
              <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
              <div class="form-feedback" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- Final CTA Section -->
    <section class="section-pad">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Want to Talk About Your Marketing?</h2>
            <p class="cta-banner-desc">Start with a short conversation about where things stand today.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="https://wa.me/918178501096" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
              Book a Call
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </a>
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

  <!-- Project Preview Modal -->
  <div id="project-preview-modal" class="modal-backdrop" role="dialog" aria-modal="true"
    aria-labelledby="modal-project-title" aria-hidden="true">
    <div class="project-modal-card">
      <button type="button" class="popup-close" id="project-modal-close"
        aria-label="Close project preview">&times;</button>
      <div class="project-modal-media">
        <img id="modal-project-img" src="" alt="">
      </div>
      <div class="project-modal-body">
        <span id="modal-project-category" class="eyebrow eyebrow-pink">Category</span>
        <h2 id="modal-project-title" style="font-size:1.7rem;margin-bottom:8px;">Project Title</h2>
        <p id="modal-project-role"
          style="font-size:0.88rem;color:var(--color-chocolate);font-weight:500;margin-bottom:12px;"></p>
        <p id="modal-project-summary" style="margin-bottom:16px;"></p>
        <ul id="modal-project-deliverables" class="service-features" style="margin:14px 0 18px;"></ul>
        <div id="modal-project-tech" class="tech-tags" style="margin-bottom:18px;"></div>
        <p id="modal-project-link-note"
          style="font-size:0.84rem;background:var(--color-peach);padding:10px 14px;border-radius:10px;margin-bottom:18px;display:none;">
        </p>
        <div style="display:flex;flex-wrap:wrap;gap:12px;">
          <a id="modal-live-demo" href="contact-us/" class="btn btn-primary btn-sm">Request Similar Strategy</a>
          <a id="modal-github-link" href="#" class="btn btn-outline btn-sm" style="display:none;">View Deck</a>
        </div>
      </div>
    </div>
  </div>

  <script src="js/main.js"></script>
  <script src="js/projects.js"></script>
  <script src="js/forms.js?v=20261224"></script>
  <script src="js/popup.js?v=20261224"></script>
  <script src="js/chatbot.js"></script>
</body>

</html>