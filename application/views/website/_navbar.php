<?php
$segment = $this->uri->segment(1);

$ci =& get_instance();
$ci->load->model('dynamic_route_model');
$dynamic_routes = $ci->dynamic_route_model->get_page_type();

$core_solution_segments = [
    'insurance-software',
    'who-is-insuraa-for',
    'insurance-agent-app',
    'insurance-customer-app',
    'ai-policy-extraction',
    'insurance-crm',
    'insurance-renewal-management',
    'insurance-whatsapp-automation',
    'insurance-policy-management',
    'insurance-reports',
    'insurance-customization',
    'insurance-dashboard',
    'insurance-agent',
    'insurance-role-permission',
    'crm-software',
    'investment-software',
    'loan-software'
];

$is_solution_active = in_array($segment, $core_solution_segments, true);
if (!$is_solution_active && !empty($segment) && $ci->dynamic_route_model->get_by_route($segment)) {
    $is_solution_active = true;
}
$is_resources_active = in_array($segment, ['blog', 'blogs', 'about-us', 'faq'], true);
?>

<div class="ins-header-wrap" id="insHeaderWrap">
    <!-- Top Announcement Bar -->
    <div class="ins-topbar">
        <a href="<?php echo base_url('book-demo'); ?>" class="ins-topbar-link">
            <span class="ins-topbar-sparkle" aria-hidden="true">✨</span>
            <span class="ins-topbar-text">
                <b>Book a live demo</b><span class="ins-topbar-desc"> — AI-Powered Insurance CRM walkthrough in 20 minutes, free</span>
            </span>
            <span class="ins-topbar-cta">Book a demo →</span>
        </a>
    </div>

    <!-- Main Sticky Glassmorphic Header -->
    <header class="header-area ins-header sticky-nav" id="insHeader">
        <div class="ins-nav-container">
            <a class="ins-brand header_logo" href="<?php echo base_url(); ?>" aria-label="Insuraa home">
                <img class="main_logo"
                    src="<?= !empty($setting['header_logo']) ? base_url($setting['header_logo']) : base_url('assets/insuraa.png'); ?>"
                    alt="Insuraa" width="118" height="34">
            </a>

            <nav class="ins-nav" aria-label="Main">
                <a href="<?php echo base_url('features'); ?>"
                    class="ins-nav-link <?php echo ($segment == 'features') ? 'active' : ''; ?>">Features</a>

                <div class="ins-dropdown-item" data-ins-dropdown="0">
                    <button type="button"
                        class="ins-nav-link <?php echo $is_solution_active ? 'active' : ''; ?>"
                        aria-expanded="false"
                        aria-haspopup="menu">
                        <span>Solutions</span>
                        <svg class="ins-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <div class="ins-mega-menu" role="menu">
                        <div class="ins-mega-card">
                            <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="ins-mega-featured" role="menuitem">
                                <span class="ins-mega-featured-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"></path>
                                        <path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"></path>
                                    </svg>
                                </span>
                                <span class="ins-mega-featured-body">
                                    <span class="ins-mega-featured-title-row">
                                        <span class="ins-mega-featured-title">AI Policy Extraction</span>
                                        <span class="ins-mega-badge">New</span>
                                    </span>
                                    <span class="ins-mega-featured-desc">Upload policy PDFs and auto-extract client &amp; policy details instantly</span>
                                </span>
                                <svg class="ins-mega-featured-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>

                            <div class="ins-mega-body">
                                <div>
                                    <div class="ins-mega-col-title">Everything inside Insuraa</div>
                                    <div class="ins-mega-grid">
                                        <a href="<?php echo base_url('insurance-software'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'insurance-software') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 21h18"></path>
                                                    <path d="M5 21V7l8-4v18"></path>
                                                    <path d="M19 21V11l-6-4"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">Insurance Agencies</span>
                                                <span class="ins-mega-item-desc">Policies, renewals &amp; agency operations</span>
                                            </span>
                                        </a>

                                        <a href="<?php echo base_url('who-is-insuraa-for'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'who-is-insuraa-for') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">IMFs &amp; Brokers</span>
                                                <span class="ins-mega-item-desc">Built for advisor networks &amp; teams</span>
                                            </span>
                                        </a>

                                        <a href="<?php echo base_url('insurance-crm'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'insurance-crm' || $segment == 'crm-software') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                    <path d="M9 12l2 2 4-4"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">Insurance CRM</span>
                                                <span class="ins-mega-item-desc">Leads, follow-ups &amp; client lifecycle</span>
                                            </span>
                                        </a>

                                        <a href="<?php echo base_url('insurance-renewal-management'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'insurance-renewal-management') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                                    <path d="M13.7 21a2 2 0 0 1-3.4 0"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">Renewal Management</span>
                                                <span class="ins-mega-item-desc">Automated premium &amp; expiry reminders</span>
                                            </span>
                                        </a>

                                        <a href="<?php echo base_url('insurance-agent-app'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'insurance-agent-app' || $segment == 'insurance-customer-app') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="7" y="2" width="10" height="20" rx="2"></rect>
                                                    <path d="M11 18h2"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">Mobile Apps</span>
                                                <span class="ins-mega-item-desc">Agent &amp; Customer apps on iOS &amp; Android</span>
                                            </span>
                                        </a>

                                        <a href="<?php echo base_url('insurance-whatsapp-automation'); ?>"
                                            class="ins-mega-item <?php echo ($segment == 'insurance-whatsapp-automation') ? 'active' : ''; ?>"
                                            role="menuitem">
                                            <span class="ins-mega-icon" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
                                                </svg>
                                            </span>
                                            <span class="ins-mega-text">
                                                <span class="ins-mega-item-title">WhatsApp Automation</span>
                                                <span class="ins-mega-item-desc">Instant renewal alerts &amp; client greetings</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <?php if (!empty($dynamic_routes)): ?>
                                    <div>
                                        <div class="ins-mega-col-title">Specialized Solutions</div>
                                        <div class="ins-mega-grid ins-mega-dynamic-scroll">
                                            <?php foreach ($dynamic_routes as $route):
                                                $r_name = $route['route_name'] ?? '';
                                                $r_title = $route['title1'] ?? '';
                                                if (empty($r_name) || empty($r_title)) {
                                                    continue;
                                                }
                                                ?>
                                                <a href="<?php echo base_url($r_name); ?>"
                                                    class="ins-mega-dynamic-item <?php echo ($segment === $r_name) ? 'active' : ''; ?>"
                                                    role="menuitem">
                                                    <span class="ins-mega-dynamic-dot" aria-hidden="true"></span>
                                                    <span><?php echo htmlspecialchars($r_title, ENT_QUOTES, 'UTF-8'); ?></span>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mega-footer">
                                <span>Explore all Insuraa solutions</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                


                <a href="<?php echo base_url('pricing'); ?>"
                    class="ins-nav-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>">Pricing</a>

                <a href="<?php echo base_url('happy-clients'); ?>"
                    class="ins-nav-link <?php echo ($segment == 'happy-clients') ? 'active' : ''; ?>">Customer</a>

                <div class="ins-dropdown-item" data-ins-dropdown="1">
                    <button type="button"
                        class="ins-nav-link <?php echo $is_resources_active ? 'active' : ''; ?>"
                        aria-expanded="false"
                        aria-haspopup="menu">
                        <span>Resources</span>
                        <svg class="ins-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <div class="ins-mega-menu ins-mega-menu--resources" role="menu">
                        <div class="ins-mega-card">
                            <div class="ins-mega-body">
                                <div class="ins-mega-col-title">Learn</div>
                                <div class="ins-mega-grid ins-mega-grid--single">
                                    <a href="<?php echo base_url('blog'); ?>"
                                        class="ins-mega-item <?php echo ($segment == 'blog' || $segment == 'blogs') ? 'active' : ''; ?>"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title">Blog</span>
                                            <span class="ins-mega-item-desc">Insurance CRM guides, product updates &amp; insights</span>
                                        </span>
                                    </a>

                                    <a href="<?php echo base_url('about-us'); ?>"
                                        class="ins-mega-item <?php echo ($segment == 'about-us') ? 'active' : ''; ?>"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title">About Us</span>
                                            <span class="ins-mega-item-desc">Our story and mission for Indian agencies</span>
                                        </span>
                                    </a>

                                    <a href="<?php echo base_url('faq'); ?>"
                                        class="ins-mega-item <?php echo ($segment == 'faq') ? 'active' : ''; ?>"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title">FAQ</span>
                                            <span class="ins-mega-item-desc">Policy imports, WhatsApp renewals, pricing &amp; setup</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Desktop Right Actions -->
            <div class="ins-nav-right">
                <a href="<?php echo base_url('contact-us'); ?>"
                    class="ins-nav-text-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>">Contact us</a>

                <a href="<?php echo base_url('distribution-partner'); ?>"
                    class="ins-btn-outline">Partner with us</a>

                <a href="<?php echo base_url('book-demo'); ?>"
                    class="ins-btn-demo <?php echo ($segment == 'book-demo') ? 'active' : ''; ?>">
                    <span>Book Free Demo</span>
                    <span class="ins-btn-demo-arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Mobile / Tablet Right Actions -->
            <div class="ins-mobile-controls">
                <a href="<?php echo base_url('book-demo'); ?>"
                    class="ins-btn-demo ins-mobile-bar-cta">
                    <span>Book Free Demo</span>
                </a>
                <button type="button"
                    class="ins-mobile-toggle"
                    id="insMobileToggle"
                    aria-label="Open menu"
                    aria-expanded="false">
                    <svg id="insIconOpen" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M3 6h18M3 12h18M3 18h18"></path>
                    </svg>
                    <svg id="insIconClose" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="display:none;">
                        <path d="M18 6 6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div class="ins-mobile-drawer" id="insMobileDrawer">
            <nav class="ins-mobile-nav" aria-label="Mobile">
                <a href="<?php echo base_url('features'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'features') ? 'active' : ''; ?>">Features</a>

                <div>
                    <button type="button"
                        class="ins-mobile-accordion-btn"
                        data-ins-mobile-acc="solutions"
                        aria-expanded="false">
                        <span>Solutions</span>
                        <svg class="ins-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mobile-sub" data-ins-mobile-panel="solutions">
                        <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="ins-mobile-featured">
                            <span class="ins-mobile-featured-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"></path>
                                </svg>
                            </span>
                            <span class="ins-mobile-featured-title">AI Policy Extraction</span>
                            <span class="ins-mega-badge">New</span>
                        </a>

                        <div class="ins-mobile-sub-label">Everything inside Insuraa</div>
                        <a href="<?php echo base_url('insurance-software'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'insurance-software') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"></path>
                                </svg>
                            </span>
                            Insurance Agencies
                        </a>
                        <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'who-is-insuraa-for') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            IMFs &amp; Brokers
                        </a>
                        <a href="<?php echo base_url('insurance-crm'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'insurance-crm') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>
                            </span>
                            Insurance CRM
                        </a>
                        <a href="<?php echo base_url('insurance-renewal-management'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'insurance-renewal-management') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.7 21a2 2 0 0 1-3.4 0"></path>
                                </svg>
                            </span>
                            Renewal Management
                        </a>
                        <a href="<?php echo base_url('insurance-agent-app'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'insurance-agent-app') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="7" y="2" width="10" height="20" rx="2"></rect>
                                    <path d="M11 18h2"></path>
                                </svg>
                            </span>
                            Mobile Apps
                        </a>
                        <a href="<?php echo base_url('insurance-whatsapp-automation'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'insurance-whatsapp-automation') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
                                </svg>
                            </span>
                            WhatsApp Automation
                        </a>

                        <?php if (!empty($dynamic_routes)): ?>
                            <div class="ins-mobile-sub-label">Specialized Solutions</div>
                            <div class="ins-mobile-dynamic-scroll">
                                <?php foreach ($dynamic_routes as $route):
                                    $r_name = $route['route_name'] ?? '';
                                    $r_title = $route['title1'] ?? '';
                                    if (empty($r_name) || empty($r_title)) {
                                        continue;
                                    }
                                    ?>
                                    <a href="<?php echo base_url($r_name); ?>"
                                        class="ins-mobile-sub-link <?php echo ($segment === $r_name) ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($r_title, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mobile-sub-all">Explore all solutions →</a>
                    </div>
                </div>

                <a href="<?php echo base_url('pricing'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>">Pricing</a>

                <a href="<?php echo base_url('happy-clients'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'happy-clients') ? 'active' : ''; ?>">Customer</a>

                <div>
                    <button type="button"
                        class="ins-mobile-accordion-btn"
                        data-ins-mobile-acc="resources"
                        aria-expanded="false">
                        <span>Resources</span>
                        <svg class="ins-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mobile-sub" data-ins-mobile-panel="resources">
                        <a href="<?php echo base_url('blog'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'blog' || $segment == 'blogs') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                </svg>
                            </span>
                            Blog
                        </a>
                        <a href="<?php echo base_url('about-us'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'about-us') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            About Us
                        </a>
                        <a href="<?php echo base_url('faq'); ?>" class="ins-mobile-sub-link <?php echo ($segment == 'faq') ? 'active' : ''; ?>">
                            <span class="ins-mobile-sub-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                            </span>
                            FAQ
                        </a>
                    </div>
                </div>

                <a href="<?php echo base_url('distribution-partner'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'distribution-partner') ? 'active' : ''; ?>">Partner with us</a>

                <a href="<?php echo base_url('contact-us'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>">Contact us</a>

                <div class="ins-mobile-actions">
                    <a href="<?php echo base_url('book-demo'); ?>"
                        class="ins-btn-demo"
                        data-ins-close-drawer>
                        <span>Book Free Demo</span>
                        <span class="ins-btn-demo-arrow" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                    <a href="<?php echo base_url('distribution-partner'); ?>" class="ins-btn-outline">Partner with us</a>
                </div>
            </nav>
        </div>
    </header>
</div>

<script>
    (function () {
        "use strict";

        var header = document.getElementById('insHeader');
        var mainNav = header ? header.querySelector('nav.ins-nav') : null;
        var dropdowns = mainNav ? Array.prototype.slice.call(mainNav.querySelectorAll('.ins-dropdown-item')) : [];
        var openIndex = -1;
        var closeTimer = null;

        function onScrollHeader() {
            if (!header) return;
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        }
        window.addEventListener('scroll', onScrollHeader, { passive: true });
        onScrollHeader();

        function setMenu(index) {
            if (index === openIndex) return;
            dropdowns.forEach(function (wrap, i) {
                var btn = wrap.querySelector('button.ins-nav-link');
                var isOpen = i === index;
                wrap.classList.toggle('is-open', isOpen);
                if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            openIndex = index;
        }

        dropdowns.forEach(function (wrap, i) {
            var btn = wrap.querySelector('button.ins-nav-link');
            wrap.addEventListener('mouseenter', function () {
                clearTimeout(closeTimer);
                setMenu(i);
            });
            wrap.addEventListener('mouseleave', function () {
                closeTimer = setTimeout(function () { setMenu(-1); }, 140);
            });
            if (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setMenu(openIndex === i ? -1 : i);
                });
            }
            wrap.querySelectorAll('.ins-mega-menu a').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMenu(-1);
                });
            });
        });

        document.addEventListener('mousedown', function (e) {
            if (openIndex !== -1 && mainNav && !mainNav.contains(e.target)) {
                setMenu(-1);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setMenu(-1);
                if (mobileOpen) setMobileOpen(false);
            }
        });

        /* Mobile Drawer */
        var mobileToggle = document.getElementById('insMobileToggle');
        var mobileDrawer = document.getElementById('insMobileDrawer');
        var iconOpen = document.getElementById('insIconOpen');
        var iconClose = document.getElementById('insIconClose');
        var mobileOpen = false;

        function setMobileOpen(next) {
            mobileOpen = !!next;
            if (mobileDrawer) mobileDrawer.classList.toggle('is-open', mobileOpen);
            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', mobileOpen ? 'true' : 'false');
                mobileToggle.setAttribute('aria-label', mobileOpen ? 'Close menu' : 'Open menu');
            }
            if (iconOpen && iconClose) {
                iconOpen.style.display = mobileOpen ? 'none' : 'block';
                iconClose.style.display = mobileOpen ? 'block' : 'none';
            }
            document.body.style.overflow = mobileOpen ? 'hidden' : '';
        }

        if (mobileToggle && mobileDrawer) {
            mobileToggle.addEventListener('click', function () {
                setMobileOpen(!mobileOpen);
            });

            mobileDrawer.querySelectorAll('[data-ins-mobile-acc]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var key = btn.getAttribute('data-ins-mobile-acc');
                    var isCurrentlyOpen = btn.getAttribute('aria-expanded') === 'true';
                    mobileDrawer.querySelectorAll('[data-ins-mobile-acc]').forEach(function (otherBtn) {
                        var otherKey = otherBtn.getAttribute('data-ins-mobile-acc');
                        var panel = mobileDrawer.querySelector('[data-ins-mobile-panel="' + otherKey + '"]');
                        var openThis = (!isCurrentlyOpen && otherKey === key);
                        otherBtn.setAttribute('aria-expanded', openThis ? 'true' : 'false');
                        if (panel) panel.classList.toggle('is-open', openThis);
                    });
                });
            });

            mobileDrawer.querySelectorAll('[data-ins-close-drawer]').forEach(function (el) {
                el.addEventListener('click', function () {
                    setMobileOpen(false);
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && mobileOpen) {
                    setMobileOpen(false);
                }
            });
        }
    })();
</script>
