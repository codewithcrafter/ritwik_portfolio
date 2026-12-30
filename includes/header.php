<?php
require_once __DIR__ . '/service_urls.php';
$siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8');
$currentPage = isset($_SERVER['SCRIPT_NAME']) ? basename($_SERVER['SCRIPT_NAME']) : '';
?>
<?php if (in_array($currentPage, ['404.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link"><span>+91 8178501096</span></a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer" class="topbar-link"><span>@ritwik_sachdeva_official</span></a>
        </div>
      </div>
    </div>
    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 19V5h6a4 4 0 0 1 0 8H6"/><path d="M12 13l5 6"/></svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>
      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link">About</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>services/" class="nav-link">Services</a></div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link">Contact</a></div>
      </nav>
      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link">About</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>services/" class="mobile-nav-link">Services</a></div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link">Contact</a></div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['about.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">

      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>

    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link active" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link active" data-page="about.php">About</a>
    </div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a>
    </div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['blogs.php', 'common-ecommerce-management-mistakes-delhi-brands-make.php', 'common-performance-marketing-mistakes-that-waste-ad-budget.php', 'common-ppc-campaign-mistakes-that-drain-your-budget.php', 'common-seo-myths-delhi-business-owners-still-believe.php', 'common-smo-mistakes-that-hurt-engagement-and-how-to-fix-them.php', 'common-video-editing-mistakes-that-reduce-engagement.php', 'ecommerce-management-vs-ecommerce-marketing-whats-the-difference.php', 'google-ads-vs-meta-ads-which-works-better-for-delhi-businesses.php', 'how-ecommerce-management-services-help-online-stores-grow-in-delhi.php', 'how-performance-marketing-agencies-track-roi-for-delhi-businesses.php', 'how-smo-services-improve-brand-visibility-on-social-media.php', 'how-to-choose-the-right-branding-consultant-in-delhi.php', 'how-to-choose-the-right-ppc-expert-for-your-business-in-delhi.php', 'how-to-choose-the-right-seo-expert-in-delhi.php', 'how-to-choose-the-right-social-media-marketing-agency-in-delhi.php', 'organic-vs-paid-social-media-marketing-whats-the-right-mix.php', 'product-photography-mistakes-that-hurt-online-sales.php', 'reels-vs-long-form-video-what-works-better-for-brand-growth.php', 'signs-your-brand-identity-needs-a-redesign.php', 'signs-your-social-media-strategy-needs-professional-help.php', 'signs-your-website-needs-an-seo-expert-not-a-diy-approach.php', 'what-is-performance-marketing-and-how-it-differs-from-traditional-advertising.php', 'what-is-smo-and-how-its-different-from-seo.php', 'what-to-expect-from-a-professional-product-shoot-in-delhi.php', 'why-branding-design-matters-more-than-a-logo-for-delhi-businesses.php', 'why-professional-product-photography-boosts-ecommerce-sales.php', 'why-professional-video-editing-matters-for-brand-content.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>
    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link active" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link active" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a></div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['best-digital-marketing-consultant.php', 'e-commerce-management-services-in-delhi.php', 'freelance-graphic-designer-in-delhi.php', 'performance-marketing-consultant-in-delhi.php', 'ppc-expert-in-delhi.php', 'product-shoot-services-in-delhi.php', 'seo-expert-in-delhi.php', 'services.php', 'smo-services-in-delhi.php', 'social-media-marketing-consultant-in-delhi.php', 'video-editing-services-in-delhi.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">

      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>

    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link active" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link active" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a>
    </div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>
  
<?php } ?>
<?php if (in_array($currentPage, ['case-studies.php', 'digital-marketing-case-study-for-ngo.php', 'meta-ads-case-study-for-education.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>
    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link active" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link active" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a></div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

    
<?php } ?>
<?php if (in_array($currentPage, ['contact.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">

      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>

    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link active" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>services/" class="btn btn-secondary btn-sm">View Services</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link active"
        data-page="contact.php">Contact</a></div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
    </div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['index.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">

        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>

      </div>
    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item">
          <a href="./" class="nav-link active" data-page="index.php">Home</a>
        </div>
        <div class="nav-item">
          <a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a>
        </div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item">
          <a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a>
        </div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item">
      <a href="./" class="mobile-nav-link active" data-page="index.php">Home</a>
    </div>
    <div class="mobile-nav-item">
      <a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a>
    </div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item">
      <a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a>
    </div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['projects.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">

      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>

    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="projects" class="nav-link active" data-page="projects.php" aria-haspopup="true">
            Projects
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu" role="menu">
            <a href="projects?category=all" class="dropdown-link" role="menuitem">All Case Studies <span
                class="dropdown-badge">6</span></a>
            <a href="projects?category=Launch%20Campaigns" class="dropdown-link" role="menuitem">Launch
              Campaigns</a>
            <a href="projects?category=Brand%20Strategy" class="dropdown-link" role="menuitem">Brand Strategy</a>
            <a href="projects?category=E-commerce%20Growth" class="dropdown-link" role="menuitem">E-commerce
              Growth</a>
            <a href="projects?category=Creative%20Strategy" class="dropdown-link" role="menuitem">Creative
              Strategy</a>
          </div>
        </div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="projects" class="mobile-nav-link active" data-page="projects.php">Projects</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-projects-sub"
          aria-label="Toggle project categories">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-projects-sub" class="mobile-submenu">
        <a href="projects?category=all">All Case Studies</a>
        <a href="projects?category=Launch%20Campaigns">Launch Campaigns</a>
        <a href="projects?category=Brand%20Strategy">Brand Strategy</a>
        <a href="projects?category=E-commerce%20Growth">E-commerce Growth</a>
        <a href="projects?category=Creative%20Strategy">Creative Strategy</a>
      </div>
    </div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a>
    </div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

  
<?php } ?>
<?php if (in_array($currentPage, ['website-designer-in-delhi.php'], true)) { ?>
<header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:+918178501096" class="topbar-link" aria-label="Call Ritwik Sachdeva at +91 8178501096">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>+91 8178501096</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>
    </div>

    <div class="header-main">
      <a href="./" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="./" class="nav-link" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>about-us/" class="nav-link" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="<?= $siteBase ?>services/" class="nav-link active" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="<?= $siteBase ?>ppc-expert-in-delhi/" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="<?= $siteBase ?>product-shoot-services-in-delhi/" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="<?= $siteBase ?>seo-expert-in-delhi/" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="<?= $siteBase ?>smo-services-in-delhi/" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="<?= $siteBase ?>video-editing-services-in-delhi/" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="<?= $siteBase ?>best-digital-marketing-consultant/" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="<?= $siteBase ?>website-designer-in-delhi/" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs" class="nav-link" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies" class="nav-link" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="<?= $siteBase ?>contact-us/" class="nav-link" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="./" class="mobile-nav-link" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>about-us/" class="mobile-nav-link" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="<?= $siteBase ?>services/" class="mobile-nav-link active" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a>
        <a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a>
        <a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing Consultant in Delhi</a>
        <a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC Expert in Delhi</a>
        <a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot Service in Delhi</a>
        <a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO Expert in Delhi</a>
        <a href="<?= $siteBase ?>smo-services-in-delhi/">SMO Service in Delhi</a>
        <a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing Agency in Delhi</a>
        <a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editing Service in Delhi</a>
        <a href="<?= $siteBase ?>best-digital-marketing-consultant/">Best Marketing Consultant</a>
        <a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs" class="mobile-nav-link" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies" class="mobile-nav-link" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="<?= $siteBase ?>contact-us/" class="mobile-nav-link" data-page="contact.php">Contact</a></div>
    <div class="mobile-contact-box">
      <a href="tel:+918178501096" class="topbar-link">Phone: +91 8178501096</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="<?= $siteBase ?>contact-us/" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>

  
<?php } ?>
