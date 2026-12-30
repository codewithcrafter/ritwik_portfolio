<?php
require_once __DIR__ . '/service_urls.php';
$siteBase = htmlspecialchars(siteBasePath(), ENT_QUOTES, 'UTF-8');
$currentPage = isset($_SERVER['SCRIPT_NAME']) ? basename($_SERVER['SCRIPT_NAME']) : '';
?>
<?php if (in_array($currentPage, ['404.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO, Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="https://ritwiksachdeva.in/">Home</a></li>
            <li><a href="https://ritwiksachdeva.in/about-us/">About Us</a></li>
            <li><a href="https://ritwiksachdeva.in/blogs">Blogs</a></li>
            <li><a href="https://ritwiksachdeva.in/contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a></li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a>SEO</a></li>
            <li><a>SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing</a></li>
            <li><a>Video Editor</a></li>
            <li><a>Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['about.php', 'best-digital-marketing-consultant.php', 'contact.php', 'e-commerce-management-services-in-delhi.php', 'freelance-graphic-designer-in-delhi.php', 'performance-marketing-consultant-in-delhi.php', 'ppc-expert-in-delhi.php', 'product-shoot-services-in-delhi.php', 'projects.php', 'seo-expert-in-delhi.php', 'services.php', 'smo-services-in-delhi.php', 'social-media-marketing-consultant-in-delhi.php', 'video-editing-services-in-delhi.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="https://ritwiksachdeva.in/">Home</a></li>
            <li><a href="https://ritwiksachdeva.in/about-us/">About Us</a></li>
            <li><a href="https://ritwiksachdeva.in/blogs">Blogs</a></li>
            <li><a href="https://ritwiksachdeva.in/contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a>
            </li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a>SEO</a></li>
            <li><a>SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media
                Marketing</a></li>
            <li><a>Video Editor</a></li>
            <li><a>Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['blogs.php', 'common-seo-myths-delhi-business-owners-still-believe.php', 'common-smo-mistakes-that-hurt-engagement-and-how-to-fix-them.php', 'common-video-editing-mistakes-that-reduce-engagement.php', 'how-smo-services-improve-brand-visibility-on-social-media.php', 'how-to-choose-the-right-seo-expert-in-delhi.php', 'how-to-choose-the-right-social-media-marketing-agency-in-delhi.php', 'organic-vs-paid-social-media-marketing-whats-the-right-mix.php', 'product-photography-mistakes-that-hurt-online-sales.php', 'reels-vs-long-form-video-what-works-better-for-brand-growth.php', 'signs-your-social-media-strategy-needs-professional-help.php', 'signs-your-website-needs-an-seo-expert-not-a-diy-approach.php', 'what-is-smo-and-how-its-different-from-seo.php', 'why-professional-video-editing-matters-for-brand-content.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="./">Home</a></li>
            <li><a href="<?= $siteBase ?>about-us/">About Us</a></li>
            <li><a href="blogs">Blogs</a></li>
            <li><a href="<?= $siteBase ?>contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a></li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO</a></li>
            <li><a href="<?= $siteBase ?>smo-services-in-delhi/">SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing</a></li>
            <li><a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editor</a></li>
            <li><a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['case-studies.php', 'digital-marketing-case-study-for-ngo.php', 'meta-ads-case-study-for-education.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="./">Home</a></li>
            <li><a href="<?= $siteBase ?>about-us/">About Us</a></li>
            <li><a href="blogs">Blogs</a></li>
            <li><a href="case-studies">Case Studies</a></li>
            <li><a href="<?= $siteBase ?>contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a></li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO</a></li>
            <li><a href="<?= $siteBase ?>smo-services-in-delhi/">SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing</a></li>
            <li><a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editor</a></li>
            <li><a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['common-ecommerce-management-mistakes-delhi-brands-make.php', 'common-performance-marketing-mistakes-that-waste-ad-budget.php', 'common-ppc-campaign-mistakes-that-drain-your-budget.php', 'ecommerce-management-vs-ecommerce-marketing-whats-the-difference.php', 'google-ads-vs-meta-ads-which-works-better-for-delhi-businesses.php', 'how-ecommerce-management-services-help-online-stores-grow-in-delhi.php', 'how-performance-marketing-agencies-track-roi-for-delhi-businesses.php', 'how-to-choose-the-right-branding-consultant-in-delhi.php', 'how-to-choose-the-right-ppc-expert-for-your-business-in-delhi.php', 'signs-your-brand-identity-needs-a-redesign.php', 'what-is-performance-marketing-and-how-it-differs-from-traditional-advertising.php', 'what-to-expect-from-a-professional-product-shoot-in-delhi.php', 'why-branding-design-matters-more-than-a-logo-for-delhi-businesses.php', 'why-professional-product-photography-boosts-ecommerce-sales.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="./">Home</a></li>
            <li><a href="<?= $siteBase ?>about-us/">About Us</a></li>
            <li><a href="blogs">Blogs</a></li>
            <li><a href="<?= $siteBase ?>contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a></li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO</a></li>
            <li><a href="<?= $siteBase ?>smo-services-in-delhi/">SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing</a></li>
            <li><a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editor</a></li>
            <li><a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['index.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="https://ritwiksachdeva.in/">Home</a></li>
            <li><a href="https://ritwiksachdeva.in/about-us/">About Us</a></li>
            <li><a href="https://ritwiksachdeva.in/blogs">Blogs</a></li>
            <li><a href="https://ritwiksachdeva.in/contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a>
            </li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a href="<?= $siteBase ?>seo-expert-in-delhi/">SEO</a></li>
            <li><a href="<?= $siteBase ?>smo-services-in-delhi/">SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media
                Marketing</a></li>
            <li><a href="<?= $siteBase ?>video-editing-services-in-delhi/">Video Editor</a></li>
            <li><a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
<?php if (in_array($currentPage, ['website-designer-in-delhi.php'], true)) { ?>
<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="https://ritwiksachdeva.in/">Home</a></li>
            <li><a href="https://ritwiksachdeva.in/about-us/">About Us</a></li>
            <li><a href="https://ritwiksachdeva.in/blogs">Blogs</a></li>
            <li><a href="https://ritwiksachdeva.in/contact-us/">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="<?= $siteBase ?>best-digital-marketing-consultant/">Marketing Consultant</a></li>
            <li><a href="<?= $siteBase ?>e-commerce-management-services-in-delhi/">E-Commerce</a></li>
            <li><a href="<?= $siteBase ?>freelance-graphic-designer-in-delhi/">Graphic Designer</a></li>
            <li><a href="<?= $siteBase ?>performance-marketing-consultant-in-delhi/">Performance Marketing</a></li>
            <li><a href="<?= $siteBase ?>ppc-expert-in-delhi/">PPC</a></li>
            <li><a href="<?= $siteBase ?>product-shoot-services-in-delhi/">Product Shoot</a></li>
            <li><a>SEO</a></li>
            <li><a>SMO</a></li>
            <li><a href="<?= $siteBase ?>social-media-marketing-consultant-in-delhi/">Social Media Marketing</a></li>
            <li><a>Video Editor</a></li>
            <li><a href="<?= $siteBase ?>website-designer-in-delhi/">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:work@ritwiksachdeva.in">work@ritwiksachdeva.in</a></li>
            <li><a href="tel:+918178501096">+91 8178501096</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
        <span class="footer-credit">
          <a href="https://www.buzzspiremedia.com/" target="_blank" rel="noopener noreferrer"
            class="footer-credit-link">Designed by BuzzSpire Media</a>
        </span>
      </div>
    </div>
  </footer>
<?php } ?>
