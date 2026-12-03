<?php
/**
 * Insuraa homepage.
 *
 * Layout: section-by-section translation of the static-html reference
 * (indisell.io layout) into Insuraa content and brand. Styles: assets/website/css/home.css.
 * SEO/AEO order and copy rules: docs/seo (Blueprint 7.1).
 * Copy rules: describe shipped features only. No customer counts, ratings,
 * testimonials or outcome statistics unless verified by the product owner.
 * Every product mock is decorative (aria-hidden) and labelled "Sample".
 * The FAQ, pre-footer CTA and footer are rendered by footer.php.
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_href = base_url('book-demo'); // crawlable fallback; Bootstrap opens the modal instead

/* Inline SVG icons (stroke icons, 24px grid). */
$icons = [
    'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'spark'    => '<path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/>',
    'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'file'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    'refresh'  => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5M12 7v5l3 2"/>',
    'rupee'    => '<path d="M6 4h12M6 9h12M9 4c4 0 6 2 6 5s-2 5-6 5H6l8 7"/>',
    'chat'     => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
    'chart'    => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    'phone'    => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
    'tools'    => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
    'x'        => '<path d="M18 6 6 18M6 6l12 12"/>',
    'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
    'lock'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
    'pin'      => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
    'heart'    => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>',
    'car'      => '<path d="M5 17h14M6 17v2M18 17v2M3 13l2-6h14l2 6v4H3z"/><circle cx="7.5" cy="14" r="1"/><circle cx="16.5" cy="14" r="1"/>',
    'building' => '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>',
    'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'network'  => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5l-5.5 5.5M12 11.5l5.5 5.5"/>',
];
$icon = function ($name, $size = 20, $stroke = 1.9) use ($icons) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $stroke . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
};
$arrow = $icon('arrow', 16, 2.4);

/* ---------- Client logos (admin: Home slider) ---------- */
$client_logos = [];
if (!empty($sliders) && is_array($sliders)) {
    foreach ($sliders as $slider) {
        if (empty($slider['logo'])) {
            continue;
        }
        $name = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($slider['title'] ?? $slider['description'] ?? ''))));
        if ($name === '' && !empty($slider['link'])) {
            $host = parse_url($slider['link'], PHP_URL_HOST);
            $name = $host ? preg_replace('/^www\./', '', $host) : '';
        }
        if (function_exists('mb_strimwidth')) {
            $name = mb_strimwidth($name, 0, 70, '…', 'UTF-8');
        }
        $client_logos[] = [
            'src'  => base_url($slider['logo']),
            'link' => (!empty($slider['link']) && filter_var($slider['link'], FILTER_VALIDATE_URL)) ? $slider['link'] : '',
            'alt'  => $name !== '' ? $name . ' logo' : 'Insuraa client logo',
        ];
    }
}
$marquee_seconds = max(30, count($client_logos) * 4);

/* ---------- App store links & screens (admin: Agent / Customer mobile app) ---------- */
$agent_appstore = !empty($agent_mobile_app['appstore']) ? $agent_mobile_app['appstore'] : 'https://apps.apple.com/in/app/insuraa-agent/id6759244708';
$agent_playstore = !empty($agent_mobile_app['playstore']) ? $agent_mobile_app['playstore'] : 'https://play.google.com/store/apps/details?id=com.insuraa.agentapp';
$customer_appstore = !empty($customer_mobile_app['appstore']) ? $customer_mobile_app['appstore'] : 'https://apps.apple.com/in/app/insuraa-customer/id6759246840';
$customer_playstore = !empty($customer_mobile_app['playstore']) ? $customer_mobile_app['playstore'] : 'https://play.google.com/store/apps/details?id=com.insuraa.customerapp';
$agent_app_img = 'public/uploads/agent_app/0badb844b76142a3b33a50a95fcec52e.png';
$customer_app_img = 'public/uploads/customer_app/8ed0ad7c909ddc12e33e7bd76f5b513a.png';

/* ---------- Platform tabs ---------- */
$tabs = [
    [
        'id' => 'capture', 'tab' => 'Capture', 'icon' => 'spark',
        'title' => 'AI policy extraction',
        'text' => 'Upload an insurer\'s policy document as a PDF or image. Insuraa reads it and fills in the policy details, so you check them instead of typing them.',
        'url' => 'ai-policy-extraction', 'explore' => 'Explore AI extraction',
        'points' => [
            ['PDF or image upload', 'Policy schedules straight from the insurer, or a photo of one.'],
            ['Eleven fields read', 'Holder, contact, policy number, type, insurer, dates and premium.'],
            ['You review, then save', 'Check the filled-in details against the document before saving.'],
            ['Linked to the customer', 'The policy joins the customer profile, renewals and reports.'],
        ],
    ],
    [
        'id' => 'manage', 'tab' => 'Manage', 'icon' => 'users',
        'title' => 'Insurance CRM and policy management',
        'text' => 'One profile per customer with every policy, document, renewal date and follow-up, across Life, Health, Motor, Fire, Marine and Travel.',
        'url' => 'insurance-crm-software', 'explore' => 'Explore the insurance CRM',
        'points' => [
            ['One customer, one view', 'Contact details, policies, documents and history together.'],
            ['Every line of business', 'Life and General policies with premiums and installments.'],
            ['Documents stored', 'Policy copies and customer documents kept with the record.'],
            ['Follow-ups', 'Next actions and past interactions on the customer profile.'],
        ],
    ],
    [
        'id' => 'renew', 'tab' => 'Renew', 'icon' => 'refresh',
        'title' => 'Renewal management',
        'text' => 'Renewals grouped by how soon they are due, a premium calendar for installments, and reminders on WhatsApp once the WhatsApp API is connected.',
        'url' => 'insurance-renewal-management-software', 'explore' => 'Explore renewal management',
        'points' => [
            ['Renewal buckets', 'Due in 0–7 days, 8–15 days and 16+ days.'],
            ['Expired policies', 'A separate list of policies that have already lapsed.'],
            ['Premium calendar', 'Premium due dates, collection status and overdue premiums.'],
            ['WhatsApp reminders', 'Renewal reminders, birthday and anniversary wishes.'],
        ],
    ],
    [
        'id' => 'team', 'tab' => 'Team', 'icon' => 'network',
        'title' => 'Agents, sub-agents and commission',
        'text' => 'Add agents and sub-agents, decide what each person can view, create, edit or delete, and see the commission earned by the agency and by each agent.',
        'url' => 'insurance-agency-management-software', 'explore' => 'Explore agency management',
        'points' => [
            ['Agents and sub-agents', 'Your whole network in one account.'],
            ['Role-based permissions', 'View, create, edit and delete rights per role.'],
            ['Commission reports', 'Earned by the agency and by each agent or sub-agent.'],
            ['Agent mobile app', 'Customers, renewals, leads and commission on Android and iOS.'],
        ],
    ],
    [
        'id' => 'report', 'tab' => 'Report', 'icon' => 'chart',
        'title' => 'Reports and dashboard',
        'text' => 'See the state of the agency on one dashboard, and open the reports you need for policies, premiums, renewals and commission.',
        'url' => 'insurance-reports', 'explore' => 'Explore reports',
        'points' => [
            ['Policy register', 'Every policy in one filterable list.'],
            ['Upcoming installments', 'Premiums falling due across the book.'],
            ['New vs renewal business', 'See where the agency\'s premium comes from.'],
            ['Agent commission report', 'Commission by agent and sub-agent.'],
        ],
    ],
];

/* ---------- Audience tiles ---------- */
$audiences = [
    ['user', '', 'Independent agents and advisors', 'Keep every customer, policy and renewal date in one place instead of spreadsheets and diaries, and work from your phone.', 'insurance-agent-software', 'Insurance agent software'],
    ['building', 'mint', 'Agency owners', 'See policies, renewals, premiums and commission across the whole agency, with role-based access for your staff.', 'insurance-agency-management-software', 'Agency management software'],
    ['phone', 'violet', 'Agents in the field', 'Customer and policy details, upcoming renewals, leads and commission in the Insuraa Agent app for Android and iOS.', 'insurance-agent', 'Insuraa Agent app'],
    ['heart', 'red', 'Life and LIC agents', 'Track life policies, premium due dates and installments, with reminders before each premium falls due.', 'life-insurance-crm-software', 'Life insurance CRM'],
    ['car', 'amber', 'Motor insurance agents', 'Car and two-wheeler policies renew every year. Renewal buckets show which ones are due this week.', 'motor-insurance-crm-software', 'Motor insurance CRM'],
    ['shield', '', 'General insurance agencies', 'Health, Motor, Fire, Marine and Travel policies managed together, each with documents and renewal history.', 'general-insurance-agency-software', 'General insurance agency software'],
];

/* ---------- Pricing (mirrors views/website/pricing.php) ---------- */
$plans = [
    [
        'name' => 'Basic', 'for' => 'For individual agents getting organised', 'price' => '₹4,999',
        'note' => 'Up to 100 customers', 'cta' => 'Get started with Basic', 'url' => 'contact-us?plan=1',
        'items' => ['Customer management and documents', 'Public profile', 'Basic dashboard and analytics', 'Data export', 'Secure cloud storage', 'Email support'],
    ],
    [
        'name' => 'Business', 'for' => 'For growing agencies with a team', 'price' => '₹9,999',
        'note' => 'Up to 1,000 customers', 'cta' => 'Get started with Business', 'url' => 'contact-us?plan=2', 'featured' => true,
        'items' => ['Everything in Basic', 'Customer leads', 'Advanced analytics', 'Team collaboration', 'Automated follow-ups', 'Promotion by Insuraa', 'Priority support'],
    ],
    [
        'name' => 'Advanced', 'for' => 'For agencies that need their own workflows', 'price' => 'Custom',
        'note' => 'Priced to your requirements', 'cta' => 'Talk to us about Advanced', 'url' => 'contact-us?plan=3',
        'items' => ['Everything in Business', 'Customised software and app', 'Custom API integration', 'Personalised reports', 'Custom branding', 'Dedicated account manager'],
    ],
];

/* ---------- Go deeper (one page per capability) ---------- */
$deeper = [
    ['users', 'Insurance CRM', 'One profile per customer', 'insurance-crm-software'],
    ['file', 'Policy management', 'Life and General policies', 'policy-management-software'],
    ['refresh', 'Renewal management', 'Buckets and premium calendar', 'insurance-renewal-management-software'],
    ['rupee', 'Commission management', 'By agency, agent and sub-agent', 'insurance-commission-management-software'],
    ['chat', 'WhatsApp automation', 'Reminders through the WhatsApp API', 'insurance-whatsapp-integration-software'],
    ['chart', 'Reports and dashboard', 'Registers, premiums, commission', 'insurance-reporting-analytics-software'],
    ['spark', 'AI policy extraction', 'Policy PDF to policy record', 'ai-policy-extraction'],
    ['tools', 'Customisation', 'Workflows, reports, integrations', 'insurance-customization'],
];
?>
<main id="main-content" class="ih">

    <!-- ======================================================= 1. HERO -->
    <section class="ih-hero" aria-labelledby="ih-hero-title">
        <div class="ih-container">
            <div class="ih-hero-grid">
                <div>
                    <p class="ih-eyebrow">Built for Indian insurance agents and agencies</p>
                    <h1 id="ih-hero-title" class="ih-display ih-hero-title">
                        Insurance Management Software for <span>Agents and Agencies</span> in India
                    </h1>
                    <p class="ih-hero-copy">
                        Keep every Life and General insurance policy, customer, renewal, sub-agent and commission in one
                        place. Upload a policy document and let AI fill in the details. Send renewal reminders on WhatsApp.
                    </p>
                    <div class="ih-actions">
                        <a class="ih-btn ih-btn--primary" href="<?php echo $h($demo_href); ?>">
                            Book a free demo <span class="ih-btn-arrow"><?php echo $arrow; ?></span>
                        </a>
                        <a class="ih-btn ih-btn--ghost" href="<?php echo base_url('pricing'); ?>">See pricing</a>
                    </div>
                    <ul class="ih-tick-row" aria-label="Highlights">
                        <li>AI policy extraction</li>
                        <li>Renewal buckets and premium calendar</li>
                        <li>Agent and customer apps</li>
                    </ul>
                    <p class="ih-hero-note">Web app with Android and iOS apps. Built by <b>Digitalks Techno LLP</b>, Surat.</p>
                </div>

                <!-- Illustrative product view (sample data). Decorative: the same facts are in the text. -->
                <div class="ih-stage" aria-hidden="true">
                    <div class="ih-orbit ih-orbit--outer"></div>
                    <div class="ih-orbit ih-orbit--inner"></div>

                    <div class="ih-statcard">
                        <div class="ih-statcard-head"><span>Today · Agency</span><span class="ih-sample">Sample</span></div>
                        <div class="ih-statkpis">
                            <div><small>Policies</small><strong>1,316</strong></div>
                            <div><small>Due 0–7 days</small><strong class="is-red">12</strong></div>
                            <div><small>Renewed</small><strong class="is-brand">38</strong></div>
                        </div>
                        <div class="ih-bars"><i style="height:38%"></i><i style="height:52%"></i><i class="is-on" style="height:46%"></i><i style="height:60%"></i><i style="height:55%"></i><i class="is-on" style="height:74%"></i><i style="height:66%"></i><i class="is-on" style="height:84%"></i><i class="is-mint" style="height:78%"></i><i class="is-on" style="height:92%"></i></div>
                        <div class="ih-statrows">
                            <div class="ih-statrow"><b>Health · A. Shah</b><span class="ih-tag ih-tag--amber">3 days</span><span class="ih-tag ih-tag--mint">Reminded</span></div>
                            <div class="ih-statrow"><b>Motor · P. Mehta</b><span class="ih-tag">New</span><span class="ih-tag ih-tag--mint">From PDF</span></div>
                            <div class="ih-statrow"><b>Life · R. Patel</b><span class="ih-tag">Life</span><span class="ih-tag">Sub-agent</span></div>
                        </div>
                    </div>

                    <div class="ih-phone">
                        <div class="ih-screen">
                            <div class="ih-notch"></div>
                            <div class="ih-statusbar"><span>9:41</span><span><i></i><i></i><i></i></span></div>
                            <div class="ih-appbar">
                                <span class="ih-appbar-mark">In</span>
                                <span><b>Insuraa Agent</b><small>Good morning, Rakesh</small></span>
                                <span class="ih-appbar-badge">AI</span>
                            </div>
                            <div class="ih-pbody">
                                <div class="ih-pcard ih-pcard--focus">
                                    <div class="ih-pcard-label"><span>Policy added from PDF</span><span class="ih-tag ih-tag--mint">Auto-filled</span></div>
                                    <div class="ih-pcard-title">Health · Family floater</div>
                                    <div class="ih-pkv">
                                        <div><span>Policy holder</span><b>A. Shah</b></div>
                                        <div><span>Policy no.</span><b>HL-204871</b></div>
                                        <div><span>Ends on</span><b>13 Jan 2027</b></div>
                                        <div><span>Premium</span><b>₹18,450</b></div>
                                    </div>
                                </div>
                                <div class="ih-pcard">
                                    <div class="ih-pcard-label"><span>Renewals due</span><span>This week</span></div>
                                    <div class="ih-plist">
                                        <div><b>P. Mehta · Motor</b><span class="ih-tag ih-tag--red">2 days</span></div>
                                        <div><b>A. Shah · Health</b><span class="ih-tag ih-tag--amber">3 days</span></div>
                                        <div><b>K. Desai · Life</b><span class="ih-tag ih-tag--amber">6 days</span></div>
                                    </div>
                                </div>
                                <div class="ih-pcard">
                                    <div class="ih-pcard-label"><span>My commission</span><span>This month</span></div>
                                    <div class="ih-plist"><div><b>₹24,600</b><span class="ih-pcard-sub">across 31 policies</span></div></div>
                                </div>
                            </div>
                            <div class="ih-pcta"><span>Send renewal reminder</span><span>WhatsApp →</span></div>
                            <p class="ih-pfoot">Sample data · <b>Insuraa</b></p>
                        </div>
                    </div>

                    <div class="ih-pill ih-pill--a">
                        <span class="ih-pill-ico" style="background:#2b439b"><?php echo $icon('spark', 14, 2.2); ?></span>
                        <span><b>Policy PDF read</b> · details filled in</span>
                    </div>
                    <div class="ih-pill ih-pill--b">
                        <span class="ih-pill-ico" style="background:#c0262d"><?php echo $icon('refresh', 14, 2.2); ?></span>
                        <span><b>Due in 0–7 days</b> · 12 renewals</span>
                    </div>
                    <div class="ih-pill ih-pill--c">
                        <span class="ih-pill-ico" style="background:#1fa855"><?php echo $icon('chat', 14, 2.2); ?></span>
                        <span><b>Reminder sent</b> · WhatsApp API</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================= 2. CLIENT LOGOS -->
    <?php if (!empty($client_logos)): ?>
        <section class="ih-logos" aria-labelledby="ih-logos-title">
            <div class="ih-container">
                <div class="ih-logos-card">
                    <div class="ih-logos-label">
                        <p id="ih-logos-title">Insurance agencies and advisors using Insuraa</p>
                        <a class="ih-link" href="<?php echo base_url('happy-clients'); ?>">See our customers <?php echo $arrow; ?></a>
                    </div>
                    <div class="ih-marquee" style="--ih-marquee-duration: <?php echo (int) $marquee_seconds; ?>s">
                        <ul class="ih-marquee-track">
                            <?php foreach ([false, true] as $is_dup): ?>
                                <?php foreach ($client_logos as $logo): ?>
                                    <li<?php echo $is_dup ? ' class="ih-dup" aria-hidden="true"' : ''; ?>>
                                        <?php if ($logo['link'] !== ''): ?>
                                            <a class="ih-logo-pill" href="<?php echo $h($logo['link']); ?>" target="_blank" rel="noopener"<?php echo $is_dup ? ' tabindex="-1"' : ''; ?>>
                                                <img src="<?php echo $h($logo['src']); ?>" alt="<?php echo $is_dup ? '' : $h($logo['alt']); ?>" width="120" height="38" loading="lazy" decoding="async">
                                            </a>
                                        <?php else: ?>
                                            <span class="ih-logo-pill">
                                                <img src="<?php echo $h($logo['src']); ?>" alt="<?php echo $is_dup ? '' : $h($logo['alt']); ?>" width="120" height="38" loading="lazy" decoding="async">
                                            </span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ======================================================= 3. WHAT IS INSURAA + PRODUCTS -->
    <section class="ih-section" id="what-is-insuraa" aria-labelledby="ih-what-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center" style="margin-bottom:0">
                <p class="ih-eyebrow">One platform, three apps</p>
                <h2 id="ih-what-title" class="ih-display ih-h2">What is <b>Insuraa?</b></h2>
                <p class="ih-define">
                    <strong>Insuraa is insurance management software for insurance agents, sub-agents and agencies in India.</strong>
                    It keeps Life and General insurance policies, customers, renewals, commissions and reports in one web
                    platform, with Android and iOS apps for agents and a mobile app for their customers.
                </p>
            </div>
            <div class="ih-products">
                <article class="ih-product" aria-labelledby="ih-prod-web">
                    <div class="ih-product-head">
                        <span class="ih-ico"><?php echo $icon('chart', 20); ?></span>
                        <h3 class="ih-product-title" id="ih-prod-web">Insuraa <span>Web Platform</span></h3>
                    </div>
                    <p class="ih-product-text">
                        The agency's system of record. Customers, Life and General policies, AI policy extraction,
                        renewal buckets, the premium calendar, agents and sub-agents with role-based permissions,
                        commission reports and WhatsApp reminders through the WhatsApp API.
                    </p>
                    <ul class="ih-chips" aria-label="Web platform capabilities">
                        <li class="ih-chip">Insurance CRM</li>
                        <li class="ih-chip">Policy management</li>
                        <li class="ih-chip">Renewal buckets</li>
                        <li class="ih-chip">Commission reports</li>
                        <li class="ih-chip">AI policy extraction</li>
                    </ul>
                    <a class="ih-link" href="<?php echo base_url('features'); ?>">See every feature <?php echo $arrow; ?></a>
                </article>
                <article class="ih-product" aria-labelledby="ih-prod-apps">
                    <div class="ih-product-head">
                        <span class="ih-ico ih-ico--mint"><?php echo $icon('phone', 20); ?></span>
                        <h3 class="ih-product-title" id="ih-prod-apps">Insuraa <span>Mobile Apps</span></h3>
                    </div>
                    <p class="ih-product-text">
                        The Insuraa Agent app puts customers, policies, upcoming renewals, leads and commission on an
                        agent's phone. The customer app lets your customers see their policies, open documents and
                        receipts, track renewal dates and contact your agency.
                    </p>
                    <ul class="ih-chips" aria-label="Mobile app capabilities">
                        <li class="ih-chip">Agent app · Android</li>
                        <li class="ih-chip">Agent app · iOS</li>
                        <li class="ih-chip">Customer app</li>
                        <li class="ih-chip">Renewal alerts</li>
                    </ul>
                    <a class="ih-link" href="<?php echo base_url('insurance-agent'); ?>">About the apps <?php echo $arrow; ?></a>
                </article>
            </div>
        </div>
    </section>

    <!-- ======================================================= 4. IN NUMBERS (product facts) -->
    <section class="ih-section ih-section--flush-top" aria-labelledby="ih-numbers-title">
        <div class="ih-container">
            <div class="ih-numbers">
                <h2 id="ih-numbers-title" class="ih-display ih-numbers-title">Insuraa, <b>by the numbers.</b></h2>
                <div>
                    <ul class="ih-num-grid">
                        <li class="ih-num"><div class="ih-num-circle"><strong>6</strong></div><h3>Insurance lines</h3><p>Life, Health, Motor, Fire, Marine and Travel.</p></li>
                        <li class="ih-num"><div class="ih-num-circle"><strong>4</strong></div><h3>Renewal buckets</h3><p>0–7 days, 8–15 days, 16+ days and expired.</p></li>
                        <li class="ih-num"><div class="ih-num-circle"><strong>11</strong></div><h3>Policy fields read</h3><p>Filled in by AI from an uploaded policy PDF or image.</p></li>
                        <li class="ih-num"><div class="ih-num-circle"><strong>3</strong></div><h3>Ways to work</h3><p>Web platform, Agent app and customer app.</p></li>
                        <li class="ih-num"><div class="ih-num-circle"><small>From</small><strong>₹4,999</strong></div><h3>Basic plan</h3><p>Up to 100 customers. Three plans in all.</p></li>
                    </ul>
                    <p class="ih-note" style="text-align:left;margin-left:0">These are product facts, not customer statistics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================= 5. NAVY PANEL: CUSTOMISATION -->
    <section class="ih-band" id="customisation" aria-labelledby="ih-custom-title">
        <div class="ih-navy">
            <p class="ih-navy-badge"><?php echo $icon('tools', 14, 2); ?> Customisable</p>
            <h2 id="ih-custom-title" class="ih-display ih-h2">Need something specific? <b>We customise it.</b></h2>
            <p class="ih-lead">Every agency works differently. Start with the ready-to-use platform and customise Insuraa as your business grows, without changing the way your office works.</p>
            <div class="ih-actions">
                <a class="ih-btn ih-btn--light" href="<?php echo $h($demo_href); ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal">Talk about your requirements</a>
                <a class="ih-btn ih-btn--outline-light" href="<?php echo base_url('insurance-customization'); ?>">What we customise</a>
            </div>
            <ul class="ih-navy-chips" aria-label="What can be customised">
                <li>Policy workflows and approval stages</li>
                <li>Custom report formats</li>
                <li>Integrations with your existing tools</li>
                <li>Dedicated modules</li>
                <li>Agent app features</li>
                <li>Message templates and alerts</li>
                <li>Staff, branch and agent permissions</li>
            </ul>
        </div>
    </section>

    <!-- ======================================================= 6. PLATFORM TABS -->
    <section class="ih-section" id="features" aria-labelledby="ih-features-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">The insurance management system</p>
                <h2 id="ih-features-title" class="ih-display ih-h2">Everything your insurance business runs on, <b>in one platform.</b></h2>
                <p class="ih-lead">Capturing policies, managing customers, renewing on time, running a team of agents and reporting on all of it: each step has its own place in Insuraa.</p>
            </div>

            <div class="ih-tabs" role="tablist" aria-label="Insuraa capabilities" data-ih-tabs hidden>
                <?php foreach ($tabs as $i => $t): ?>
                    <button type="button" class="ih-tab" role="tab" id="ih-tab-<?php echo $t['id']; ?>" aria-controls="ih-panel-<?php echo $t['id']; ?>"
                        aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>"><?php echo $h($t['tab']); ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($tabs as $i => $t): ?>
                <div class="ih-tabpanel" id="ih-panel-<?php echo $t['id']; ?>" role="tabpanel" aria-labelledby="ih-tab-<?php echo $t['id']; ?>" tabindex="0">
                    <div class="ih-tab-grid">
                        <div class="ih-tab-card">
                            <span class="ih-ico ih-ico--solid"><?php echo $icon($t['icon'], 22); ?></span>
                            <h3 class="ih-tab-title"><?php echo $h($t['title']); ?></h3>
                            <p class="ih-tab-text"><?php echo $h($t['text']); ?></p>
                            <a class="ih-btn ih-btn--primary" href="<?php echo $h($demo_href); ?>">Book a free demo <span class="ih-btn-arrow"><?php echo $arrow; ?></span></a>
                            <a class="ih-btn ih-btn--ghost" href="<?php echo base_url($t['url']); ?>"><?php echo $h($t['explore']); ?></a>
                        </div>

                        <div class="ih-tab-visual" aria-hidden="true">
                            <?php if ($t['id'] === 'capture'): ?>
                                <span class="ih-tv-pill ih-tv-pill--a">PDF or image</span>
                                <div class="ih-tv-card">
                                    <div class="ih-tv-head">Extracted from policy PDF <span class="ih-sample">Sample</span></div>
                                    <div class="ih-tv-row"><span>Policy holder</span><b>A. Shah</b></div>
                                    <div class="ih-tv-row"><span>Policy number</span><b>HL-204871</b></div>
                                    <div class="ih-tv-row"><span>Policy type</span><b>Health</b></div>
                                    <div class="ih-tv-row"><span>Start / end</span><b>14 Jan 2026 – 13 Jan 2027</b></div>
                                    <div class="ih-tv-row"><span>Premium</span><b>₹18,450</b></div>
                                    <span class="ih-tv-btn">Review and save</span>
                                </div>
                                <span class="ih-tv-pill ih-tv-pill--b">✓ Details filled in</span>
                            <?php elseif ($t['id'] === 'manage'): ?>
                                <span class="ih-tv-pill ih-tv-pill--a">4 policies · 1 customer</span>
                                <div class="ih-tv-card">
                                    <div class="ih-tv-head">Customer · A. Shah <span class="ih-sample">Sample</span></div>
                                    <div class="ih-tv-row"><span>Health · Family floater</span><b>Active</b></div>
                                    <div class="ih-tv-row"><span>Motor · Private car</span><b>Renews in 41 days</b></div>
                                    <div class="ih-tv-row"><span>Life · Term plan</span><b>Premium quarterly</b></div>
                                    <div class="ih-tv-row"><span>Documents</span><b>6 files</b></div>
                                    <span class="ih-tv-btn">Add follow-up</span>
                                </div>
                                <span class="ih-tv-pill ih-tv-pill--b">Next: call about car renewal</span>
                            <?php elseif ($t['id'] === 'renew'): ?>
                                <span class="ih-tv-pill ih-tv-pill--a">Premium calendar</span>
                                <div class="ih-tv-card">
                                    <div class="ih-tv-head">Renewals <span class="ih-sample">Sample</span></div>
                                    <div class="ih-tv-buckets">
                                        <div class="ih-b-red"><strong>12</strong>0–7 days</div>
                                        <div class="ih-b-amber"><strong>19</strong>8–15 days</div>
                                        <div class="ih-b-blue"><strong>26</strong>16+ days</div>
                                        <div class="ih-b-grey"><strong>4</strong>Expired</div>
                                    </div>
                                    <div class="ih-tv-row"><span>P. Mehta · Motor</span><b>Ends in 2 days</b></div>
                                    <div class="ih-tv-row"><span>A. Shah · Health</span><b>Ends in 3 days</b></div>
                                    <span class="ih-tv-btn ih-tv-btn--wa">Send WhatsApp reminder</span>
                                </div>
                                <span class="ih-tv-pill ih-tv-pill--b">✓ Reminder sent</span>
                            <?php elseif ($t['id'] === 'team'): ?>
                                <span class="ih-tv-pill ih-tv-pill--a">Role: Sub-agent</span>
                                <div class="ih-tv-card">
                                    <div class="ih-tv-head">Agents and commission <span class="ih-sample">Sample</span></div>
                                    <div class="ih-tv-row"><span>R. Patel · Agent</span><b>₹24,600</b></div>
                                    <div class="ih-tv-row"><span>S. Joshi · Sub-agent</span><b>₹11,250</b></div>
                                    <div class="ih-tv-row"><span>M. Iyer · Sub-agent</span><b>₹8,900</b></div>
                                    <div class="ih-tv-row"><span>Permissions</span><b>View · Create · Edit</b></div>
                                    <span class="ih-tv-btn">Add sub-agent</span>
                                </div>
                                <span class="ih-tv-pill ih-tv-pill--b">Commission this month</span>
                            <?php else: ?>
                                <span class="ih-tv-pill ih-tv-pill--a">Export ready</span>
                                <div class="ih-tv-card">
                                    <div class="ih-tv-head">Reports <span class="ih-sample">Sample</span></div>
                                    <div class="ih-tv-row"><span>Policy register</span><b>1,316 policies</b></div>
                                    <div class="ih-tv-row"><span>Upcoming installments</span><b>48 this month</b></div>
                                    <div class="ih-tv-row"><span>New vs renewal business</span><b>31% / 69%</b></div>
                                    <div class="ih-tv-row"><span>Agent commission</span><b>7 agents</b></div>
                                    <span class="ih-tv-btn">Open report</span>
                                </div>
                                <span class="ih-tv-pill ih-tv-pill--b">Life and General</span>
                            <?php endif; ?>
                        </div>

                        <ul class="ih-tab-points">
                            <?php foreach ($t['points'] as $p): ?>
                                <li class="ih-tab-point"><h4><?php echo $h($p[0]); ?></h4><p><?php echo $h($p[1]); ?></p></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ======================================================= 7. THE STATUS QUO -->
    <section class="ih-section ih-section--sand" aria-labelledby="ih-problem-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">The status quo</p>
                <h2 id="ih-problem-title" class="ih-display ih-h2">Right now, your agency runs on <b>spreadsheets and memory.</b></h2>
                <p class="ih-lead">Most agencies start with Excel, a diary and a phone full of policy PDFs. It works until the book grows. These are the four places it starts to cost you.</p>
            </div>
            <ul class="ih-grid-4">
                <li class="ih-problem"><span class="ih-ico ih-ico--red"><?php echo $icon('x', 16, 2.4); ?></span><h3>Policy PDFs everywhere</h3><p>Policies sit in email, WhatsApp chats and folders. Finding the right one while a customer waits on the phone takes too long.</p></li>
                <li class="ih-problem"><span class="ih-ico ih-ico--red"><?php echo $icon('x', 16, 2.4); ?></span><h3>Renewals slip past</h3><p>An expiry date written in a diary is easy to miss, and a lapsed policy can mean a customer who renews somewhere else.</p></li>
                <li class="ih-problem"><span class="ih-ico ih-ico--red"><?php echo $icon('x', 16, 2.4); ?></span><h3>Commission is worked out by hand</h3><p>With sub-agents, adding up who sold what and who is owed what turns month-end into a reconciliation exercise.</p></li>
                <li class="ih-problem"><span class="ih-ico ih-ico--red"><?php echo $icon('x', 16, 2.4); ?></span><h3>Customers keep calling</h3><p>For a copy of their policy, a receipt or a due date: questions they could answer themselves if they had the information.</p></li>
            </ul>
            <p class="ih-note ih-note--strong">Each of these has an answer below.</p>
        </div>
    </section>

    <!-- ======================================================= 8. THE SWITCH -->
    <section class="ih-section" aria-labelledby="ih-switch-title">
        <div class="ih-band"><div class="ih-switch">
            <div class="ih-switch-grid">
                <div>
                    <p class="ih-eyebrow">The switch</p>
                    <h2 id="ih-switch-title" class="ih-display ih-h2">Same agency. <b>Less paperwork.</b></h2>
                    <p class="ih-lead">Your customers, insurers and products stay the same. What changes is how policies, renewals and your team are managed day to day.</p>
                    <div class="ih-actions">
                        <a class="ih-btn ih-btn--light" href="<?php echo $h($demo_href); ?>">Book a free demo</a>
                    </div>
                </div>
                <div class="ih-switch-table" role="table" aria-label="Agency work without and with Insuraa">
                    <div class="ih-switch-head" role="row"><span role="columnheader"><span class="ih-sr">Task</span></span><span role="columnheader">Without Insuraa</span><span role="columnheader">With Insuraa</span></div>
                    <?php
                    $switch_rows = [
                        ['New policies', 'Typed in field by field from the policy document', 'Upload the PDF, review the filled-in details, save'],
                        ['Renewals', 'Checked by hand in a diary or spreadsheet', 'Grouped into 0–7, 8–15, 16+ days and expired'],
                        ['Reminders', 'One call or message at a time', 'WhatsApp reminders through the WhatsApp API'],
                        ['Sub-agents', 'Shared logins and manual commission sums', 'Role-based permissions and per-agent commission'],
                        ['Customer questions', 'A call for every copy, receipt and date', 'A customer app with policies, documents and renewals'],
                    ];
                    foreach ($switch_rows as $r): ?>
                        <div class="ih-switch-row" role="row">
                            <span class="ih-switch-label" role="rowheader"><?php echo $h($r[0]); ?></span>
                            <span class="ih-without" role="cell"><span><span class="ih-sr">Without Insuraa: </span><?php echo $h($r[1]); ?></span></span>
                            <span class="ih-with" role="cell"><span><span class="ih-sr">With Insuraa: </span><?php echo $h($r[2]); ?></span></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div></div>
    </section>

    <!-- ======================================================= 9. WHO IT'S FOR -->
    <section class="ih-section ih-section--flush-top" id="who-its-for" aria-labelledby="ih-who-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">Who it's for</p>
                <h2 id="ih-who-title" class="ih-display ih-h2">Built for agents, agency owners <b>and sub-agent networks.</b></h2>
                <p class="ih-lead">From an advisor with fifty customers to an agency with a network of sub-agents, across Life and General insurance.</p>
            </div>
            <ul class="ih-grid-3">
                <?php foreach ($audiences as $a): ?>
                    <li>
                        <article class="ih-tile">
                            <span class="ih-ico<?php echo $a[1] ? ' ih-ico--' . $a[1] : ''; ?>"><?php echo $icon($a[0], 20); ?></span>
                            <h3 class="ih-tile-title"><?php echo $h($a[2]); ?></h3>
                            <p class="ih-tile-text"><?php echo $h($a[3]); ?></p>
                            <a class="ih-link ih-cover" href="<?php echo base_url($a[4]); ?>"><?php echo $h($a[5]); ?> <?php echo $arrow; ?></a>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="ih-note">Insuraa is independent software for insurance intermediaries. It is not affiliated with LIC or any other insurance company.</p>
        </div>
    </section>

    <!-- ======================================================= 10. ONE DASHBOARD -->
    <section class="ih-section ih-section--flush-top" aria-labelledby="ih-dash-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">The control room</p>
                <h2 id="ih-dash-title" class="ih-display ih-h2">One dashboard <b>runs the agency.</b></h2>
                <p class="ih-lead">Customers, active policies, upcoming renewals, premium and commission, with the policy register and renewal list one click away.</p>
            </div>
            <div class="ih-dash-frame" aria-hidden="true">
                <div class="ih-dash">
                    <div class="ih-dash-bar"><i></i><i></i><i></i><span class="ih-dash-url">Insuraa · Dashboard</span><span class="ih-sample">Sample data</span></div>
                    <div class="ih-dash-body">
                        <div class="ih-dash-side">
                            <div class="ih-dash-logo"><span>In</span>Insuraa</div>
                            <div class="ih-dash-group">Overview</div>
                            <div class="ih-dash-nav"><span class="is-on">Dashboard</span><span>Reports</span></div>
                            <div class="ih-dash-group">Business</div>
                            <div class="ih-dash-nav"><span>Customers</span><span>Policies</span><span>Renewals</span><span>Premium calendar</span></div>
                            <div class="ih-dash-group">Team</div>
                            <div class="ih-dash-nav"><span>Agents</span><span>Commission</span><span>Roles</span></div>
                        </div>
                        <div class="ih-dash-main">
                            <div class="ih-dash-top"><span><b>Good morning, Shah Insurance Advisors</b><small>Life and General · all agents</small></span><span class="ih-tag ih-tag--mint">Updated today</span></div>
                            <div class="ih-dash-kpis">
                                <div class="ih-dash-kpi"><small>Customers</small><strong>842</strong><span>+14 this month</span></div>
                                <div class="ih-dash-kpi"><small>Active policies</small><strong>1,316</strong><span>Life and General</span></div>
                                <div class="ih-dash-kpi"><small>Renewals due</small><strong>57</strong><span>next 30 days</span></div>
                                <div class="ih-dash-kpi"><small>Commission</small><strong>₹1,12,430</strong><span>this month</span></div>
                            </div>
                            <div class="ih-dash-row2">
                                <div class="ih-dash-panel">
                                    <div class="ih-dash-panel-head">Premium · last 12 months <span class="ih-dash-legend"><span><i></i>Renewal</span><span><i class="is-light"></i>New</span></span></div>
                                    <div class="ih-dash-chart">
                                        <?php foreach ([[40, 14], [46, 18], [42, 12], [52, 20], [48, 16], [56, 22], [54, 18], [60, 24], [58, 20], [66, 26], [62, 22], [70, 28]] as $b): ?>
                                            <div><i class="is-light" style="height:<?php echo $b[1]; ?>%"></i><i style="height:<?php echo $b[0]; ?>%"></i></div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="ih-dash-panel">
                                    <div class="ih-dash-panel-head">Policy mix</div>
                                    <div class="ih-dash-mix">
                                        <div><span>Health</span><span class="bar"><i style="width:38%"></i></span><b>38%</b></div>
                                        <div><span>Motor</span><span class="bar"><i style="width:29%"></i></span><b>29%</b></div>
                                        <div><span>Life</span><span class="bar"><i style="width:24%"></i></span><b>24%</b></div>
                                        <div><span>Other</span><span class="bar"><i style="width:9%"></i></span><b>9%</b></div>
                                    </div>
                                </div>
                            </div>
                            <div class="ih-dash-table">
                                <div class="ih-dash-tr"><span>Customer</span><span>Policy</span><span>Due</span><span>Status</span></div>
                                <div class="ih-dash-tr"><b>P. Mehta</b><span>Motor · Car</span><span class="ih-tag ih-tag--red">2 days</span><span class="ih-tag ih-tag--mint">Reminded</span></div>
                                <div class="ih-dash-tr"><b>A. Shah</b><span>Health · Floater</span><span class="ih-tag ih-tag--amber">3 days</span><span class="ih-tag ih-tag--mint">Reminded</span></div>
                                <div class="ih-dash-tr"><b>K. Desai</b><span>Life · Endowment</span><span class="ih-tag ih-tag--amber">6 days</span><span class="ih-tag">Premium due</span></div>
                                <div class="ih-dash-tr"><b>N. Rao</b><span>Fire · Shop</span><span class="ih-tag">21 days</span><span class="ih-tag">Upcoming</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="ih-tick-row">
                <li>Renewal buckets</li>
                <li>Premium calendar</li>
                <li>Commission per agent</li>
                <li>Role-based access</li>
            </ul>
        </div>
    </section>

    <!-- ======================================================= 11. AI POLICY EXTRACTION -->
    <section class="ih-section ih-section--sand" id="ai-policy-extraction" aria-labelledby="ih-ai-title">
        <div class="ih-container">
            <div class="ih-split">
                <div>
                    <p class="ih-eyebrow">AI policy extraction</p>
                    <h2 id="ih-ai-title" class="ih-display ih-h2">Upload a policy. <b>Insuraa reads it for you.</b></h2>
                    <p class="ih-lead">Typing a policy into software is slow and easy to get wrong. With Insuraa you upload the insurer's policy document and check the details instead of entering them.</p>
                    <ul class="ih-checks ih-checks--dark">
                        <li><b>Works with what insurers send.</b> A policy PDF, or an image of the policy document.</li>
                        <li><b>Reads the fields that matter.</b> Policy holder, contact details, policy number, type, insurer, dates and premium.</li>
                        <li><b>Stays connected.</b> The saved policy appears in the customer profile, renewal buckets and reports.</li>
                    </ul>
                    <div class="ih-actions">
                        <a class="ih-btn ih-btn--dark" href="<?php echo base_url('ai-policy-extraction'); ?>">How AI policy extraction works <span class="ih-btn-arrow"><?php echo $arrow; ?></span></a>
                    </div>
                </div>
                <div class="ih-flow-card">
                    <p class="ih-flow-title">What happens to one policy document</p>
                    <ol class="ih-flow">
                        <li><span class="ih-flow-num">1</span><b>Upload</b><span>PDF or image of the policy</span></li>
                        <li><span class="ih-flow-num">2</span><b>AI reads it</b><span>Policy details are extracted</span></li>
                        <li><span class="ih-flow-num">3</span><b>You review</b><span>Check the filled-in fields</span></li>
                        <li><span class="ih-flow-num">4</span><b>Saved</b><span>To the customer's profile</span></li>
                    </ol>
                    <div class="ih-fields">
                        <p>Fields Insuraa reads from the document</p>
                        <ul class="ih-chips">
                            <li class="ih-chip">Policy holder name</li>
                            <li class="ih-chip">Mobile number</li>
                            <li class="ih-chip">Email</li>
                            <li class="ih-chip">Address</li>
                            <li class="ih-chip">Date of birth</li>
                            <li class="ih-chip">Policy number</li>
                            <li class="ih-chip">Policy type</li>
                            <li class="ih-chip">Insurer</li>
                            <li class="ih-chip">Start date</li>
                            <li class="ih-chip">End date</li>
                            <li class="ih-chip">Premium amount</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================= 12. PRICING -->
    <section class="ih-section" id="pricing" aria-labelledby="ih-pricing-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">Pricing</p>
                <h2 id="ih-pricing-title" class="ih-display ih-h2">Simple, <b>transparent pricing.</b></h2>
                <p class="ih-lead">Three plans, chosen by how many customers you manage and how much you want tailored.</p>
            </div>
            <div class="ih-plans">
                <?php foreach ($plans as $plan): $pid = 'ih-plan-' . strtolower($plan['name']); ?>
                    <article class="ih-plan<?php echo !empty($plan['featured']) ? ' ih-plan--featured' : ''; ?>" aria-labelledby="<?php echo $pid; ?>">
                        <?php if (!empty($plan['featured'])): ?><span class="ih-plan-badge">For growing agencies</span><?php endif; ?>
                        <h3 class="ih-plan-name" id="<?php echo $pid; ?>"><?php echo $h($plan['name']); ?></h3>
                        <p class="ih-plan-for"><?php echo $h($plan['for']); ?></p>
                        <p class="ih-price"><?php echo $h($plan['price']); ?></p>
                        <p class="ih-price-note"><?php echo $h($plan['note']); ?></p>
                        <ul class="ih-checks">
                            <?php foreach ($plan['items'] as $item): ?><li><?php echo $h($item); ?></li><?php endforeach; ?>
                        </ul>
                        <a class="ih-btn <?php echo !empty($plan['featured']) ? 'ih-btn--primary' : 'ih-btn--ghost'; ?>" href="<?php echo base_url($plan['url']); ?>"><?php echo $h($plan['cta']); ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="ih-plans-foot">
                <span>Not sure which plan fits?</span>
                <a class="ih-link" href="<?php echo $h($demo_href); ?>">Book a free demo <?php echo $arrow; ?></a>
                <a class="ih-link" href="<?php echo base_url('pricing'); ?>">Compare plans in detail <?php echo $arrow; ?></a>
            </div>
        </div>
    </section>

    <!-- ======================================================= 13. TRUST -->
    <section class="ih-section ih-section--flush-top" aria-labelledby="ih-trust-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">Built to be trusted</p>
                <h2 id="ih-trust-title" class="ih-display ih-h2">Your data. Your agency. <b>Secure.</b></h2>
                <p class="ih-lead">An agency's book holds customers' personal and policy details. Here is how Insuraa treats it.</p>
            </div>
            <ul class="ih-grid-4">
                <li class="ih-trust"><span class="ih-ico ih-ico--mint"><?php echo $icon('lock', 20); ?></span><h3>Encrypted</h3><p>Data is encrypted with SSL/TLS in transit and AES-256, as set out in the Insuraa data security policy.</p></li>
                <li class="ih-trust"><span class="ih-ico"><?php echo $icon('shield', 20); ?></span><h3>Access by role</h3><p>Role-based permissions decide what each admin, staff member, agent and sub-agent can view, create, edit or delete.</p></li>
                <li class="ih-trust"><span class="ih-ico ih-ico--amber"><?php echo $icon('download', 20); ?></span><h3>Your data, exportable</h3><p>Data export is included from the Basic plan, so your customer and policy records stay yours.</p></li>
                <li class="ih-trust"><span class="ih-ico ih-ico--violet"><?php echo $icon('pin', 20); ?></span><h3>Built in India</h3><p>Developed by Digitalks Techno LLP in Surat for Indian insurance agents, sub-agents and agencies.</p></li>
            </ul>
            <div class="ih-center"><a class="ih-link ih-link--ink" href="<?php echo base_url('data-security-policy'); ?>">Read the data security policy <?php echo $arrow; ?></a></div>
        </div>
    </section>

    <!-- ======================================================= 14. MOBILE APPS & PLATFORMS -->
    <section class="ih-section ih-section--sand" id="mobile-apps" aria-labelledby="ih-stack-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">Mobile apps</p>
                <h2 id="ih-stack-title" class="ih-display ih-h2">Apps for your agents <b>and your customers.</b></h2>
                <p class="ih-lead">In the office on the web, in the field on the Insuraa Agent app, and with your clients on the Insuraa Customer app.</p>
            </div>

            <?php
            $gp_badge_svg = '<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M3.6 1.8c-.4.3-.6.8-.6 1.3v17.8c0 .5.2 1 .6 1.3l.1.1L13.5 12v-.2L3.7 1.7l-.1.1z"/><path fill="#34A853" d="m16.8 15.3-3.3-3.3v-.2l3.3-3.3.1.1 3.9 2.2c1.1.6 1.1 1.7 0 2.3l-3.9 2.2-.1-.1z"/><path fill="#FBBC05" d="M16.9 15.2 13.5 11.9 3.6 21.8c.4.4 1 .4 1.7 0l11.6-6.6z"/><path fill="#EA4335" d="M16.9 8.8 5.3 2.2c-.7-.4-1.3-.4-1.7 0l9.9 9.9 3.4-3.3z"/></svg>';
            $apple_badge_svg = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.4 12.6c0-2.4 2-3.6 2.1-3.7a4.6 4.6 0 0 0-3.6-2c-1.5-.2-3 .9-3.8.9-.8 0-2-.9-3.3-.8a4.9 4.9 0 0 0-4.1 2.5c-1.8 3.1-.5 7.6 1.3 10.1.8 1.2 1.8 2.6 3.1 2.5 1.3 0 1.7-.8 3.3-.8 1.5 0 1.9.8 3.3.8 1.4 0 2.2-1.2 3-2.5.9-1.4 1.3-2.7 1.4-2.8-.1 0-2.6-1-2.7-4.2ZM14 5.3c.7-.8 1.1-2 1-3.1-1 0-2.2.7-2.9 1.5-.6.7-1.2 1.9-1 3 1.1.1 2.2-.6 2.9-1.4Z"/></svg>';
            $mobile_apps_cards = [
                [
                    'badge'     => 'For Agents & Teams',
                    'badge_cls' => '',
                    'title'     => 'Insuraa Agent app',
                    'desc'      => 'Customers, policies, renewals due, leads and commission on an agent\'s phone. Birthdays, renewals and vehicle follow-ups appear on the daily list.',
                    'img'       => $agent_app_img,
                    'alt'       => 'Insuraa Agent mobile app dashboard screen',
                    'playstore' => $agent_playstore,
                    'appstore'  => $agent_appstore,
                    'about_url' => 'insurance-agent',
                    'about_txt' => 'About the agent app',
                ],
                [
                    'badge'     => 'For Your Clients',
                    'badge_cls' => 'ih-app-badge--mint',
                    'title'     => 'Customer app',
                    'desc'      => 'Your customers see their active policies, open stored documents and receipts, check renewal dates and contact your agency anytime.',
                    'img'       => $customer_app_img,
                    'alt'       => 'Insuraa Customer mobile app portfolio screen',
                    'playstore' => $customer_playstore,
                    'appstore'  => $customer_appstore,
                    'about_url' => 'insurance-customer-app',
                    'about_txt' => 'About the customer app',
                ],
            ];
            ?>

            <div class="ih-apps-grid">
                <?php foreach ($mobile_apps_cards as $app): ?>
                    <article class="ih-app-card">
                        <div class="ih-app-visual">
                            <img src="<?php echo base_url($app['img']); ?>"
                                 alt="<?php echo $h($app['alt']); ?>"
                                 class="ih-app-phone"
                                 width="156"
                                 height="310"
                                 loading="lazy"
                                 decoding="async">
                        </div>

                        <div class="ih-app-info">
                            <span class="ih-app-badge <?php echo $h($app['badge_cls']); ?>"><?php echo $h($app['badge']); ?></span>
                            <h3 class="ih-app-title"><?php echo $h($app['title']); ?></h3>
                            <p class="ih-app-desc"><?php echo $h($app['desc']); ?></p>

                            <div class="ih-store-row">
                                <a class="ih-store-badge"
                                   href="<?php echo $h($app['playstore']); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="<?php echo $h($app['title']); ?> on Google Play">
                                    <?php echo $gp_badge_svg; ?>
                                    <span class="ih-store-text">
                                        <small>Get it on</small>
                                        <strong>Google Play</strong>
                                    </span>
                                </a>

                                <a class="ih-store-badge"
                                   href="<?php echo $h($app['appstore']); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="<?php echo $h($app['title']); ?> on the App Store">
                                    <?php echo $apple_badge_svg; ?>
                                    <span class="ih-store-text">
                                        <small>Download on the</small>
                                        <strong>App Store</strong>
                                    </span>
                                </a>
                            </div>

                            <a class="ih-link ih-app-link" href="<?php echo base_url($app['about_url']); ?>">
                                <?php echo $h($app['about_txt']); ?> <?php echo $arrow; ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="ih-platform-strip" aria-label="Connected Insuraa ecosystem">
                <div class="ih-platform-item">
                    <span class="ih-platform-label">Office</span>
                    <span class="ih-stack-pill"><i><?php echo $icon('chart', 14); ?></i>Insuraa web platform</span>
                </div>
                <div class="ih-platform-item">
                    <span class="ih-platform-label">Messaging</span>
                    <a class="ih-stack-pill" href="<?php echo base_url('insurance-whatsapp-automation'); ?>"><i style="color:#1fa855"><?php echo $icon('chat', 14); ?></i>WhatsApp API</a>
                </div>
                <div class="ih-platform-item">
                    <span class="ih-platform-label">Your tools</span>
                    <a class="ih-stack-pill" href="<?php echo base_url('insurance-customization'); ?>"><i><?php echo $icon('tools', 14); ?></i>Custom integrations on request</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================= 15. GO DEEPER -->
    <section class="ih-section" aria-labelledby="ih-deeper-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow">Go deeper</p>
                <h2 id="ih-deeper-title" class="ih-display ih-h2">Eight capabilities. <b>One platform.</b></h2>
                <p class="ih-lead">Each one has its own page: what it does, who it is for and how it works.</p>
            </div>
            <ul class="ih-deeper">
                <?php foreach ($deeper as $d): ?>
                    <li class="ih-deep">
                        <span class="ih-ico"><?php echo $icon($d[0], 18); ?></span>
                        <div>
                            <h3><a href="<?php echo base_url($d[3]); ?>"><?php echo $h($d[1]); ?>&nbsp;<?php echo $icon('arrow', 14, 2.4); ?></a></h3>
                            <p><?php echo $h($d[2]); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ======================================================= 16. GET STARTED -->
    <section class="ih-section ih-section--sand" aria-labelledby="ih-start-title">
        <div class="ih-container">
            <div class="ih-steps-wrap">
                <div>
                    <p class="ih-eyebrow">Get started</p>
                    <h2 id="ih-start-title" class="ih-display ih-h2">Three steps <b>to get going.</b></h2>
                    <p class="ih-lead">Prefer to see it first? <a href="<?php echo $h($demo_href); ?>">Book a free demo →</a></p>
                </div>
                <ol class="ih-steps">
                    <li class="ih-step"><span class="ih-step-num">1</span><h3>Book a free demo</h3><p>See Insuraa on a live call and ask how it fits the way your agency works.</p></li>
                    <li class="ih-step"><span class="ih-step-num">2</span><h3>Pick a plan</h3><p>Basic, Business or Advanced, depending on how many customers you manage.</p></li>
                    <li class="ih-step"><span class="ih-step-num">3</span><h3>Bring in your policies</h3><p>Upload policy documents and let AI policy extraction fill in the details.</p></li>
                </ol>
            </div>
        </div>
    </section>

    <!-- ======================================================= 17. WHY INSURAA EXISTS -->
    <section class="ih-section" id="about-insuraa" aria-labelledby="ih-about-title">
        <div class="ih-container">
            <div class="ih-story">
                <div class="ih-story-main">
                    <p class="ih-eyebrow">Why Insuraa exists</p>
                    <h2 id="ih-about-title" class="ih-display ih-story-title">Built for Indian insurance agencies, <b>not generic spreadsheets.</b></h2>
                    <p class="ih-story-text">
                        Insurance agents lose hours every week chasing scattered policy PDFs, manual renewal sheets,
                        sub-agent commissions and missed follow-ups. Insuraa brings Life and General insurance, renewals,
                        sub-agents, commissions and customer communication into one platform, so the agency's time goes
                        to customers instead of paperwork.
                    </p>
                    <div class="ih-signoff">
                        <span class="ih-signoff-mark" aria-hidden="true">D</span>
                        <span><b>Team Insuraa</b><small>Digitalks Techno LLP, Surat</small></span>
                    </div>
                </div>
                <div class="ih-story-side">
                    <ul class="ih-checks">
                        <li>Made for Indian insurance intermediaries</li>
                        <li>Life and General insurance in one system</li>
                        <li>Ready-made, then customised</li>
                    </ul>
                    <a class="ih-link" href="<?php echo base_url('about-us'); ?>">About us <?php echo $arrow; ?></a>
                    <a class="ih-link" href="<?php echo base_url('blog'); ?>">Guides for insurance agents <?php echo $arrow; ?></a>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
/* Accessible tabs for the platform section. Without JavaScript every panel
   stays visible and the tab bar stays hidden, so all content is crawlable. */
(function () {
    var list = document.querySelector('[data-ih-tabs]');
    if (!list) return;
    var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
    var panels = tabs.map(function (t) { return document.getElementById(t.getAttribute('aria-controls')); });
    list.hidden = false;
    function select(i, focus) {
        tabs.forEach(function (t, j) {
            var on = i === j;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            if (panels[j]) panels[j].hidden = !on;
        });
        if (focus) tabs[i].focus();
    }
    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { select(i, false); });
        t.addEventListener('keydown', function (e) {
            var k = e.key, n = tabs.length, next = null;
            if (k === 'ArrowRight') next = (i + 1) % n;
            else if (k === 'ArrowLeft') next = (i - 1 + n) % n;
            else if (k === 'Home') next = 0;
            else if (k === 'End') next = n - 1;
            if (next !== null) { e.preventDefault(); select(next, true); }
        });
    });
    select(0, false);
})();
</script>