<?php
/**
 * Insuraa homepage (redesign, December 2026).
 * Plan: docs/INSURAA_HOMEPAGE_REDESIGN_PLAN.md section 2. Styles: assets/website/css/home.css.
 *
 * Sections: 1 hero (+ client logos) · 2 what is Insuraa · 3 without vs with ·
 * 4 how it works · 5 core capabilities · 6 demo video · 7 apps ·
 * 8 built for India + trust · 9 FAQ and closing CTA (rendered by footer.php).
 *
 * All text comes from application/language/english/home_lang.php through t()/t_html().
 * Product visuals are real Insuraa screens or the
 * "Sample data" recreations of them (application/tools/images/build-images.js).
 * Copy rules: shipped features only; no prices, counts, ratings or testimonials.
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$img = function ($file) {
    return base_url('assets/website/imgs/home/' . $file);
};

/* Icons: the Insuraa icon system (application/helpers/ins_icon_helper.php). */
$icon = function ($name, $size = 20) {
    return ins_icon($name, $size);
};
$arrow = ins_icon('arrow-right', 16);

/* Responsive picture: AVIF + WebP, art-directed mobile crop when given. */
$picture = function ($base, $w, $hgt, $alt, $mobile = null, $lazy = true) use ($img, $h) {
    $out = '<picture>';
    if ($mobile) {
        $out .= '<source media="(max-width: 639px)" type="image/avif" srcset="' . $img($mobile[0] . '.avif') . '">';
        $out .= '<source media="(max-width: 639px)" type="image/webp" srcset="' . $img($mobile[0] . '.webp') . '">';
    }
    $out .= '<source type="image/avif" srcset="' . $img($base . '.avif') . '">';
    $out .= '<img src="' . $img($base . '.webp') . '" width="' . (int) $w . '" height="' . (int) $hgt . '" alt="' . $h($alt) . '"'
        . ($lazy ? ' loading="lazy" decoding="async"' : '') . '>';
    return $out . '</picture>';
};

$demo_href = lurl('book-demo'); // crawlable fallback; the button opens the demo form modal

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
            'alt'  => $name !== '' ? $name . ' ' . t_raw('home.logos.alt_suffix') : t_raw('home.logos.alt_default'),
        ];
    }
}

/* ---------- App store links (admin: Agent mobile app) ---------- */
$agent_appstore = !empty($agent_mobile_app['appstore']) ? $agent_mobile_app['appstore'] : 'https://apps.apple.com/in/app/insuraa-agent/id6759244708';
$agent_playstore = !empty($agent_mobile_app['playstore']) ? $agent_mobile_app['playstore'] : 'https://play.google.com/store/apps/details?id=com.insuraa.agentapp';

/* ---------- Capability tabs ---------- */
$caps = [
    ['id' => 'customers', 'k' => 'a', 'icon' => 'customer', 'img' => ['insuraa-customer-profile-policies-792', 792, 529], 'mob' => ['insuraa-customer-profile-policies-mobile-420'],
     'links' => [['insurance-crm-software', 'a_link1'], ['policy-management-software', 'a_link2']]],
    ['id' => 'renewals', 'k' => 'b', 'icon' => 'renewal', 'img' => ['insuraa-renewal-buckets-737', 737, 650], 'mob' => ['insuraa-renewal-buckets-mobile-540'],
     'links' => [['insurance-renewal-management-software', 'b_link1']]],
    ['id' => 'whatsapp', 'k' => 'c', 'icon' => 'message', 'img' => ['insuraa-whatsapp-message-templates-795', 795, 600], 'mob' => ['insuraa-whatsapp-message-templates-mobile-520'], 'no_marker' => true,
     'links' => [['insurance-whatsapp-automation', 'c_link1'], ['insurance-whatsapp-integration-software', 'c_link2']]],
    ['id' => 'ai', 'k' => 'd', 'icon' => 'extract', 'img' => null,
     'links' => [['ai-policy-extraction', 'd_link1']]],
    ['id' => 'commission', 'k' => 'e', 'icon' => 'commission', 'img' => ['insuraa-agent-commission-report-1274', 1274, 558], 'mob' => ['insuraa-agent-commission-report-mobile-640'],
     'links' => [['insurance-commission-management-software', 'e_link1'], ['insurance-reports', 'e_link2'], ['insurance-reporting-analytics-software', 'e_link3']]],
    ['id' => 'team', 'k' => 'f', 'icon' => 'team', 'img' => ['insuraa-roles-permissions-810', 810, 561], 'mob' => ['insuraa-roles-permissions-mobile-560'],
     'links' => [['insurance-agency-management-software', 'f_link1']]],
];

$video_id = 'bDW25cQSd3A';
?>
<main id="main-content" class="ih">

    <!-- ======================================================= 1. HERO -->
    <section class="ih-hero" aria-labelledby="ih-hero-title">
        <div class="ih-container">
            <div class="ih-hero-grid">
                <div class="ih-hero-text">
                    <p class="ih-eyebrow"><?php echo t('home.hero.eyebrow'); ?></p>
                    <h1 id="ih-hero-title" class="ih-display ih-hero-title"><?php echo t_html('home.hero.title'); ?></h1>
                    <p class="ih-hero-copy"><?php echo t('home.hero.lead'); ?></p>
                    <div class="ih-actions">
                        <a class="ih-btn ih-btn--primary" href="<?php echo $h($demo_href); ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                            <?php echo t('home.hero.cta_demo'); ?> <span class="ih-btn-arrow"><?php echo $arrow; ?></span>
                        </a>
                        <a class="ih-btn ih-btn--ghost" href="#demo-video" data-ih-play-video>
                            <span class="ih-btn-play"><?php echo $icon('play', 12); ?></span> <?php echo t('home.hero.cta_video'); ?>
                        </a>
                    </div>
                    <ul class="ih-tick-row" aria-label="<?php echo t('home.hero.chips_label'); ?>">
                        <li><?php echo t('home.hero.chip1'); ?></li>
                        <li><?php echo t('home.hero.chip2'); ?></li>
                        <li><?php echo t('home.hero.chip3'); ?></li>
                        <li><?php echo t('home.hero.chip4'); ?></li>
                    </ul>
                    <p class="ih-hero-note"><?php echo t('home.hero.note'); ?></p>
                </div>
                <div class="ih-hero-visual">
                    <picture>
                        <source type="image/avif" srcset="<?php echo $img('insuraa-renewals-screen-and-agent-app-560.avif'); ?> 560w, <?php echo $img('insuraa-renewals-screen-and-agent-app-1120.avif'); ?> 1120w" sizes="(min-width: 1200px) 560px, (min-width: 1024px) 46vw, 92vw">
                        <img src="<?php echo $img('insuraa-renewals-screen-and-agent-app-1120.webp'); ?>"
                             srcset="<?php echo $img('insuraa-renewals-screen-and-agent-app-560.webp'); ?> 560w, <?php echo $img('insuraa-renewals-screen-and-agent-app-1120.webp'); ?> 1120w"
                             sizes="(min-width: 1200px) 560px, (min-width: 1024px) 46vw, 92vw"
                             width="1120" height="860" fetchpriority="high" decoding="async"
                             alt="<?php echo t('home.hero.img_alt'); ?>">
                    </picture>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($client_logos)): ?>
        <section class="ih-logos" aria-labelledby="ih-logos-title">
            <div class="ih-container">
                <div class="ih-logos-card">
                    <div class="ih-logos-label">
                        <p id="ih-logos-title"><?php echo t('home.logos.title'); ?></p>
                        <a class="ih-link" href="<?php echo lurl('happy-clients'); ?>"><?php echo t('home.logos.link'); ?> <?php echo $arrow; ?></a>
                    </div>
                    <?php
                    // Scrolling logo strip: the list is printed twice so the loop is seamless; the copy is
                    // hidden from screen readers and keyboard. Speed scales with the number of logos.
                    $logo_list = function ($copy) use ($client_logos, $h) {
                        $tab = $copy ? ' tabindex="-1"' : '';
                        $out = '<ul class="ih-logo-row"' . ($copy ? ' aria-hidden="true"' : '') . '>';
                        foreach ($client_logos as $logo) {
                            $img = '<img src="' . $h($logo['src']) . '" alt="' . ($copy ? '' : $h($logo['alt'])) . '" width="120" height="38" loading="lazy" decoding="async">';
                            $out .= '<li>' . ($logo['link'] !== ''
                                ? '<a class="ih-logo-pill" href="' . $h($logo['link']) . '" target="_blank" rel="noopener"' . $tab . '>' . $img . '</a>'
                                : '<span class="ih-logo-pill">' . $img . '</span>') . '</li>';
                        }
                        return $out . '</ul>';
                    };
                    ?>
                    <div class="ih-marquee" style="--ih-marquee-dur: <?php echo max(20, count($client_logos) * 3); ?>s">
                        <?php echo $logo_list(false); ?>
                        <?php echo $logo_list(true); ?>
                        <?php if (count($client_logos) < 10) { echo $logo_list(true); } // few logos: a third copy keeps wide screens filled ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ======================================================= 2. WHAT IS INSURAA -->
    <section class="ih-section" id="what-is-insuraa" aria-labelledby="ih-what-title">
        <div class="ih-container">
            <div class="ih-what">
                <div>
                    <h2 id="ih-what-title" class="ih-display ih-h2"><?php echo t_html('home.what.title'); ?></h2>
                    <p class="ih-define"><strong><?php echo t('home.what.define_lead'); ?></strong> <?php echo t('home.what.define_rest'); ?></p>
                    <p class="ih-lines-label"><?php echo t('home.what.lines_label'); ?></p>
                    <ul class="ih-chips" aria-label="<?php echo t('home.what.lines_label'); ?>">
                        <?php foreach (['life', 'health', 'motor', 'fire', 'marine', 'travel', 'home'] as $line): ?>
                            <li class="ih-chip"><?php echo t('home.what.line_' . $line); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="ih-note ih-note--left"><?php echo t('home.what.note'); ?></p>
                </div>
                <ul class="ih-ways">
                    <?php foreach ([['web', 'way1'], ['app', 'way2'], ['customer', 'way3']] as $w): ?>
                        <li class="ih-way">
                            <span class="ih-ico"><?php echo $icon($w[0], 20); ?></span>
                            <div>
                                <h3><?php echo t('home.what.' . $w[1] . '_title'); ?></h3>
                                <p><?php echo t('home.what.' . $w[1] . '_text'); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- ======================================================= 3. WITHOUT VS WITH -->
    <section class="ih-section ih-section--sand" id="without-vs-with" aria-labelledby="ih-compare-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.compare.eyebrow'); ?></p>
                <h2 id="ih-compare-title" class="ih-display ih-h2"><?php echo t_html('home.compare.title'); ?></h2>
                <p class="ih-lead"><?php echo t('home.compare.lead'); ?></p>
            </div>

            <?php /* The picture: the same customer and policies, scattered (left) or on one record (right).
                     Built from HTML, CSS and the Insuraa icon system; no people, no stock art, no images.
                     Hidden from screen readers: the table below says the same thing in full. */ ?>
            <figure class="ih-vs">
                <div class="ih-vs-grid">
                    <div class="ih-vs-side ih-vs-side--without">
                        <p class="ih-vs-label"><span class="ins-tile ins-tile--sm ins-tile--red"><?php echo ins_icon('close', 16); ?></span><?php echo t('home.compare.col_without'); ?></p>
                        <div class="ih-vs-desk" aria-hidden="true">
                            <svg class="ih-vs-wires" viewBox="0 0 100 100" preserveAspectRatio="none" focusable="false">
                                <path d="M22 20 C 40 38, 58 10, 72 34 S 30 60, 26 70 S 70 64, 78 86" />
                                <path d="M80 18 C 60 30, 74 52, 50 54 S 18 44, 14 88" />
                            </svg>
                            <div class="ih-scrap ih-scrap--sheet">
                                <p class="ih-scrap-bar"><?php echo ins_icon('sheet', 14); ?> <?php echo t('home.vs.sheet_file'); ?></p>
                                <div class="ih-sheet">
                                    <span class="ih-sheet-h"><?php echo t('home.vs.sheet_c1'); ?></span><span class="ih-sheet-h"><?php echo t('home.vs.sheet_c2'); ?></span><span class="ih-sheet-h"><?php echo t('home.vs.sheet_c3'); ?></span>
                                    <span>Asha Demo</span><span><?php echo t('home.what.line_health'); ?></span><span>12/03</span>
                                    <span>Rohan Demo</span><span><?php echo t('home.what.line_motor'); ?></span><span class="ih-sheet-bad">??</span>
                                    <span>Kabir Demo</span><span><?php echo t('home.what.line_life'); ?></span><span class="ih-sheet-bad">—</span>
                                </div>
                            </div>
                            <div class="ih-scrap ih-scrap--diary">
                                <p class="ih-scrap-title"><?php echo t('home.vs.diary_title'); ?></p>
                                <ul>
                                    <li><s><?php echo t('home.vs.diary_l1'); ?></s></li>
                                    <li><?php echo t('home.vs.diary_l2'); ?></li>
                                    <li><?php echo t('home.vs.diary_l3'); ?></li>
                                </ul>
                            </div>
                            <div class="ih-scrap ih-scrap--chat">
                                <p class="ih-chat-msg"><?php echo t('home.vs.chat_msg'); ?></p>
                                <p class="ih-chat-file"><?php echo ins_icon('documents', 14); ?> policy_scan.pdf</p>
                                <p class="ih-chat-time"><?php echo t('home.vs.chat_time'); ?></p>
                            </div>
                            <div class="ih-scrap ih-scrap--note">
                                <p class="ih-scrap-title"><?php echo t('home.vs.note_title'); ?></p>
                                <p class="ih-note-sum">₹1,250 + ₹980 + ₹2,400 = ?</p>
                                <p class="ih-note-text"><?php echo t('home.vs.note_text'); ?></p>
                            </div>
                            <div class="ih-scrap ih-scrap--calls">
                                <?php echo ins_icon('phone', 16); ?> <?php echo t('home.vs.calls'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="ih-vs-turn" aria-hidden="true"><?php echo ins_icon('arrow-right', 22); ?></div>

                    <div class="ih-vs-side ih-vs-side--with">
                        <p class="ih-vs-label"><span class="ins-tile ins-tile--sm ins-tile--mint"><?php echo ins_icon('check', 16); ?></span><?php echo t('home.compare.col_with'); ?></p>
                        <div class="ih-record" aria-hidden="true">
                            <div class="ih-record-head">
                                <span class="ih-avatar">AD</span>
                                <div>
                                    <p class="ih-record-name">Asha Demo</p>
                                    <p class="ih-record-meta"><?php echo t('home.vs.rec_meta'); ?></p>
                                </div>
                                <span class="ins-badge ins-badge--sample"><?php echo t('home.vs.sample'); ?></span>
                            </div>
                            <ul class="ih-record-policies">
                                <li><?php echo ins_icon('policy', 18); ?><span><b><?php echo t('home.what.line_health'); ?></b> DEMO-1042</span><span class="ins-badge ins-badge--warn"><?php echo t('home.vs.st1'); ?></span></li>
                                <li><?php echo ins_icon('policy', 18); ?><span><b><?php echo t('home.what.line_motor'); ?></b> DEMO-1077</span><span class="ins-badge ins-badge--ok"><?php echo t('home.vs.st2'); ?></span></li>
                                <li><?php echo ins_icon('policy', 18); ?><span><b><?php echo t('home.what.line_life'); ?></b> DEMO-1090</span><span class="ins-badge ins-badge--brand"><?php echo t('home.vs.st3'); ?></span></li>
                            </ul>
                            <div class="ih-record-docs">
                                <?php echo ins_icon('documents', 16); ?>
                                <span class="ih-record-docs-label"><?php echo t('home.vs.docs'); ?></span>
                                <span class="ih-doc-chip"><?php echo t('home.vs.doc1'); ?></span>
                                <span class="ih-doc-chip"><?php echo t('home.vs.doc2'); ?></span>
                            </div>
                            <ul class="ih-record-events">
                                <li><span class="ins-tile ins-tile--sm ins-tile--mint"><?php echo ins_icon('message', 16); ?></span><?php echo t('home.vs.wa'); ?><?php echo ins_icon('check', 16, null, 'ih-ok'); ?></li>
                                <li><span class="ins-tile ins-tile--sm"><?php echo ins_icon('commission', 16); ?></span><?php echo t('home.vs.comm'); ?><b>₹1,250</b></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <figcaption class="ih-vs-caption"><?php echo t('home.vs.caption'); ?></figcaption>
            </figure>

            <table class="ih-compare">
                <thead>
                    <tr>
                        <th scope="col"><span class="ih-sr"><?php echo t('home.compare.col_task'); ?></span></th>
                        <th scope="col" class="ih-compare-without"><?php echo t('home.compare.col_without'); ?></th>
                        <th scope="col" class="ih-compare-with"><?php echo t('home.compare.col_with'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $row_icons = [1 => 'policy', 2 => 'renewal', 3 => 'message', 4 => 'extract', 5 => 'commission', 6 => 'app']; ?>
                    <?php for ($r = 1; $r <= 6; $r++): ?>
                        <tr>
                            <th scope="row"><span class="ih-row-head"><span class="ih-row-ico"><?php echo ins_icon($row_icons[$r], 18); ?></span><span><?php echo t('home.compare.r' . $r . '_label'); ?></span></span></th>
                            <td class="ih-compare-without">
                                <span class="ih-mark ih-mark--x"><?php echo ins_icon('close', 14); ?></span>
                                <span><span class="ih-sr"><?php echo t('home.compare.col_without'); ?>: </span><?php echo t('home.compare.r' . $r . '_without'); ?></span>
                            </td>
                            <td class="ih-compare-with">
                                <span class="ih-mark ih-mark--ok"><?php echo ins_icon('check', 14); ?></span>
                                <span><span class="ih-sr"><?php echo t('home.compare.col_with'); ?>: </span><?php echo t('home.compare.r' . $r . '_with'); ?></span>
                            </td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            <p class="ih-note"><?php echo t('home.compare.footnote'); ?></p>
            <div class="ih-center">
                <a class="ih-btn ih-btn--primary" href="<?php echo $h($demo_href); ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal"><?php echo t('home.hero.cta_demo'); ?> <span class="ih-btn-arrow"><?php echo $arrow; ?></span></a>
            </div>
        </div>
    </section>

    <!-- ======================================================= 4. HOW IT WORKS -->
    <section class="ih-section" id="how-it-works" aria-labelledby="ih-how-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.how.eyebrow'); ?></p>
                <h2 id="ih-how-title" class="ih-display ih-h2"><?php echo t_html('home.how.title'); ?></h2>
            </div>
            <ol class="ih-steps">
                <?php foreach ([['extract', 's1'], ['calendar', 's2'], ['message', 's3']] as $i => $s): ?>
                    <li class="ih-step">
                        <span class="ih-step-num" aria-hidden="true"><?php echo $i + 1; ?></span>
                        <span class="ih-ico"><?php echo $icon($s[0], 20); ?></span>
                        <h3><?php echo t('home.how.' . $s[1] . '_title'); ?></h3>
                        <p><?php echo t('home.how.' . $s[1] . '_text'); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- ======================================================= 5. CORE CAPABILITIES -->
    <section class="ih-section ih-section--sand" id="features" aria-labelledby="ih-cap-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.cap.eyebrow'); ?></p>
                <h2 id="ih-cap-title" class="ih-display ih-h2"><?php echo t_html('home.cap.title'); ?></h2>
                <p class="ih-lead"><?php echo t('home.cap.lead'); ?></p>
            </div>

            <div class="ih-tabs" role="tablist" aria-label="<?php echo t('home.cap.tabs_label'); ?>" data-ih-tabs hidden>
                <?php foreach ($caps as $i => $c): ?>
                    <button type="button" class="ih-tab" role="tab" id="ih-tab-<?php echo $c['id']; ?>" aria-controls="ih-panel-<?php echo $c['id']; ?>"
                        aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>"><?php echo t('home.cap.' . $c['k'] . '_tab'); ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($caps as $i => $c): $k = 'home.cap.' . $c['k']; ?>
                <div class="ih-tabpanel" id="ih-panel-<?php echo $c['id']; ?>" role="tabpanel" aria-labelledby="ih-tab-<?php echo $c['id']; ?>" tabindex="0">
                    <div class="ih-cap">
                        <div class="ih-cap-text">
                            <span class="ih-ico ih-ico--solid"><?php echo $icon($c['icon'], 22); ?></span>
                            <h3 class="ih-cap-title"><?php echo t($k . '_title'); ?></h3>
                            <p class="ih-cap-lead"><?php echo t($k . '_text'); ?></p>
                            <?php if ($c['id'] !== 'ai'): ?>
                                <ul class="ih-checks">
                                    <li><?php echo t($k . '_p1'); ?></li>
                                    <li><?php echo t($k . '_p2'); ?></li>
                                    <li><?php echo t($k . '_p3'); ?></li>
                                </ul>
                            <?php endif; ?>
                            <ul class="ih-cap-links">
                                <?php foreach ($c['links'] as $l): ?>
                                    <li><a class="ih-link" href="<?php echo lurl($l[0]); ?>"><?php echo t('home.cap.' . $l[1]); ?> <?php echo $arrow; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="ih-btn ih-btn--primary" href="<?php echo $h($demo_href); ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal"><?php echo t('home.hero.cta_demo'); ?> <span class="ih-btn-arrow"><?php echo $arrow; ?></span></a>
                        </div>

                        <?php if ($c['img']): ?>
                            <figure class="ih-cap-visual">
                                <div class="ih-shot"><?php echo $picture($c['img'][0], $c['img'][1], $c['img'][2], t_raw($k . '_alt'), $c['mob']); ?></div>
                                <figcaption>
                                    <?php if (empty($c['no_marker'])): ?><span class="ih-marker" aria-hidden="true">1</span><?php endif; ?>
                                    <span><?php echo t($k . '_marker'); ?></span>
                                </figcaption>
                            </figure>
                        <?php else: ?>
                            <div class="ih-flow-card">
                                <p class="ih-flow-title"><?php echo t($k . '_flow_title'); ?></p>
                                <ol class="ih-flow">
                                    <?php for ($f = 1; $f <= 4; $f++): ?>
                                        <li><span class="ih-flow-num"><?php echo $f; ?></span><b><?php echo t($k . '_f' . $f . '_title'); ?></b><span><?php echo t($k . '_f' . $f . '_text'); ?></span></li>
                                    <?php endfor; ?>
                                </ol>
                                <div class="ih-fields">
                                    <p><?php echo t($k . '_fields_title'); ?></p>
                                    <ul class="ih-chips">
                                        <?php for ($f = 1; $f <= 11; $f++): ?><li class="ih-chip"><?php echo t($k . '_field' . $f); ?></li><?php endfor; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <p class="ih-note"><?php echo t('home.cap.sample_note'); ?> <?php echo t('home.cap.also'); ?>
                <a class="ih-link ih-link--inline" href="<?php echo lurl('features'); ?>"><?php echo t('home.cap.all_features'); ?> <?php echo $arrow; ?></a></p>
        </div>
    </section>

    <!-- ======================================================= 6. DEMO VIDEO -->
    <section class="ih-section" id="demo-video" aria-labelledby="ih-video-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.video.eyebrow'); ?></p>
                <h2 id="ih-video-title" class="ih-display ih-h2"><?php echo t_html('home.video.title'); ?></h2>
                <p class="ih-lead"><?php echo t('home.video.lead'); ?></p>
            </div>
            <div class="ih-video" data-ih-video="<?php echo $h($video_id); ?>" data-ih-video-title="<?php echo t('home.video.iframe_title'); ?>">
                <button type="button" class="ih-video-btn" aria-label="<?php echo t('home.video.play'); ?>">
                    <picture>
                        <source type="image/avif" srcset="<?php echo $img('insuraa-demo-video-thumbnail-640.avif'); ?> 640w, <?php echo $img('insuraa-demo-video-thumbnail-1280.avif'); ?> 1280w" sizes="(min-width: 960px) 880px, 92vw">
                        <img src="<?php echo $img('insuraa-demo-video-thumbnail-1280.webp'); ?>"
                             srcset="<?php echo $img('insuraa-demo-video-thumbnail-640.webp'); ?> 640w, <?php echo $img('insuraa-demo-video-thumbnail-1280.webp'); ?> 1280w"
                             sizes="(min-width: 960px) 880px, 92vw" width="1280" height="720" loading="lazy" decoding="async"
                             alt="<?php echo t('home.video.thumb_alt'); ?>">
                    </picture>
                </button>
            </div>
            <p class="ih-note"><?php echo t('home.video.note'); ?>
                <a class="ih-link ih-link--inline" href="https://www.youtube.com/watch?v=<?php echo $h($video_id); ?>" target="_blank" rel="noopener">YouTube <?php echo $arrow; ?></a></p>
        </div>
    </section>

    <!-- ======================================================= 7. APPS -->
    <section class="ih-section ih-section--sand" id="mobile-apps" aria-labelledby="ih-apps-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.apps.eyebrow'); ?></p>
                <h2 id="ih-apps-title" class="ih-display ih-h2"><?php echo t_html('home.apps.title'); ?></h2>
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

    <!-- ======================================================= 14. PLATFORMS -->
    <section class="ih-section ih-section--sand" id="mobile-apps" aria-labelledby="ih-stack-title">
        <div class="ih-container">
            <div class="ih-stack">
                <div>
                    <p class="ih-eyebrow">Platforms</p>
                    <h2 id="ih-stack-title" class="ih-display ih-h2">Works where <b>your team works.</b></h2>
                    <p class="ih-lead">In the office on the web, in the field on the Insuraa Agent app, and with your customers on the customer app. WhatsApp reminders run through the WhatsApp API.</p>
                    <div class="ih-actions">
                        <a class="ih-btn ih-btn--ghost" href="<?php echo base_url('insurance-agent'); ?>">The agent app</a>
                        <a class="ih-link" href="<?php echo base_url('insurance-customer-app'); ?>">The customer app <?php echo $arrow; ?></a>
                    </div>
                </div>
                <div class="ih-stack-table">
                    <div class="ih-stack-head"><span>Where Insuraa runs</span><span class="ih-tag ih-tag--mint">Web · Android · iOS</span></div>
                    <div class="ih-stack-row">
                        <span class="ih-stack-label">Office</span>
                        <div class="ih-stack-pills"><span class="ih-stack-pill"><i><?php echo $icon('chart', 14); ?></i>Insuraa web platform</span></div>
                    </div>
                    <div class="ih-stack-row">
                        <span class="ih-stack-label">Agent app</span>
                        <div class="ih-stack-pills">
                            <a class="ih-stack-pill" href="<?php echo $h($agent_playstore); ?>" target="_blank" rel="noopener" aria-label="Insuraa Agent app on Google Play"><i><svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.6 1.8 13.4 12l-9.8 10.2c-.4-.2-.6-.6-.6-1.1V2.9c0-.5.2-.9.6-1.1Zm11 11.4 2.6 2.7-11.1 6.3 8.5-9Zm3.6-3.6 3 1.7c.8.5.8 1.6 0 2.1l-3 1.7-2.9-3 2.9-2.5ZM6.1 1.8l11.1 6.3-2.6 2.7-8.5-9Z"/></svg></i>Google Play</a>
                            <a class="ih-stack-pill" href="<?php echo $h($agent_appstore); ?>" target="_blank" rel="noopener" aria-label="Insuraa Agent app on the App Store"><i><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.4 12.6c0-2.4 2-3.6 2.1-3.7a4.6 4.6 0 0 0-3.6-2c-1.5-.2-3 .9-3.8.9-.8 0-2-.9-3.3-.8a4.9 4.9 0 0 0-4.1 2.5c-1.8 3.1-.5 7.6 1.3 10.1.8 1.2 1.8 2.6 3.1 2.5 1.3 0 1.7-.8 3.3-.8 1.5 0 1.9.8 3.3.8 1.4 0 2.2-1.2 3-2.5.9-1.4 1.3-2.7 1.4-2.8-.1 0-2.6-1-2.7-4.2ZM14 5.3c.7-.8 1.1-2 1-3.1-1 0-2.2.7-2.9 1.5-.6.7-1.2 1.9-1 3 1.1.1 2.2-.6 2.9-1.4Z"/></svg></i>App Store</a>
                        </div>
                    </div>
                    <div class="ih-stack-row">
                        <span class="ih-stack-label">Customer app</span>
                        <div class="ih-stack-pills">
                            <?php if (!empty($customer_playstore)): ?><a class="ih-stack-pill" href="<?php echo $h($customer_playstore); ?>" target="_blank" rel="noopener" aria-label="Insuraa customer app on Google Play"><i><svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.6 1.8 13.4 12l-9.8 10.2c-.4-.2-.6-.6-.6-1.1V2.9c0-.5.2-.9.6-1.1Zm11 11.4 2.6 2.7-11.1 6.3 8.5-9Zm3.6-3.6 3 1.7c.8.5.8 1.6 0 2.1l-3 1.7-2.9-3 2.9-2.5ZM6.1 1.8l11.1 6.3-2.6 2.7-8.5-9Z"/></svg></i>Google Play</a><?php endif; ?>
                            <?php if (!empty($customer_appstore)): ?><a class="ih-stack-pill" href="<?php echo $h($customer_appstore); ?>" target="_blank" rel="noopener" aria-label="Insuraa customer app on the App Store"><i><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.4 12.6c0-2.4 2-3.6 2.1-3.7a4.6 4.6 0 0 0-3.6-2c-1.5-.2-3 .9-3.8.9-.8 0-2-.9-3.3-.8a4.9 4.9 0 0 0-4.1 2.5c-1.8 3.1-.5 7.6 1.3 10.1.8 1.2 1.8 2.6 3.1 2.5 1.3 0 1.7-.8 3.3-.8 1.5 0 1.9.8 3.3.8 1.4 0 2.2-1.2 3-2.5.9-1.4 1.3-2.7 1.4-2.8-.1 0-2.6-1-2.7-4.2ZM14 5.3c.7-.8 1.1-2 1-3.1-1 0-2.2.7-2.9 1.5-.6.7-1.2 1.9-1 3 1.1.1 2.2-.6 2.9-1.4Z"/></svg></i>App Store</a><?php endif; ?>
                            <?php if (empty($customer_playstore) && empty($customer_appstore)): ?><a class="ih-stack-pill" href="<?php echo base_url('insurance-customer-app'); ?>"><i><?php echo $icon('phone', 14); ?></i>Customer mobile app</a><?php endif; ?>
                        </div>
                    </div>
                    <div class="ih-stack-row">
                        <span class="ih-stack-label">Messaging</span>
                        <div class="ih-stack-pills"><a class="ih-stack-pill" href="<?php echo base_url('insurance-whatsapp-automation'); ?>"><i style="color:#1fa855"><?php echo $icon('chat', 14); ?></i>WhatsApp API</a></div>
                    </div>
                    <div class="ih-stack-row">
                        <span class="ih-stack-label">Your tools</span>
                        <div class="ih-stack-pills"><a class="ih-stack-pill" href="<?php echo base_url('insurance-customization'); ?>"><i><?php echo $icon('tools', 14); ?></i>Custom integrations on request</a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================= 8. BUILT FOR INDIA + TRUST -->
    <section class="ih-section" id="built-for-india" aria-labelledby="ih-india-title">
        <div class="ih-container">
            <div class="ih-head ih-head--center">
                <p class="ih-eyebrow"><?php echo t('home.india.eyebrow'); ?></p>
                <h2 id="ih-india-title" class="ih-display ih-h2"><?php echo t_html('home.india.title'); ?></h2>
            </div>
            <ul class="ih-grid-4">
                <?php foreach ([['lines', 'p1'], ['team', 'p2'], ['message', 'p3'], ['customise', 'p4']] as $p): ?>
                    <li class="ih-point">
                        <span class="ih-ico"><?php echo $icon($p[0], 20); ?></span>
                        <h3><?php echo t('home.india.' . $p[1] . '_title'); ?></h3>
                        <p><?php echo t('home.india.' . $p[1] . '_text'); ?></p>
                        <?php if ($p[1] === 'p4'): ?><a class="ih-link" href="<?php echo lurl('insurance-customization'); ?>"><?php echo t('home.india.p4_link'); ?> <?php echo $arrow; ?></a><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <nav class="ih-who" aria-labelledby="ih-who-title">
                <h3 id="ih-who-title"><?php echo t('home.india.who_title'); ?></h3>
                <ul>
                    <?php foreach (['insurance-agent-software', 'insurance-agency-management-software', 'life-insurance-crm-software', 'health-insurance-crm-software', 'motor-insurance-crm-software', 'general-insurance-agency-software'] as $n => $slug): ?>
                        <li><a href="<?php echo lurl($slug); ?>"><?php echo t('home.india.who' . ($n + 1)); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <?php /* "Your agency stays in control" box removed on request (Dec 2026); its links stay for internal linking. */ ?>
            <ul class="ih-trust-links">
                <li><a class="ih-link" href="<?php echo lurl('happy-clients'); ?>"><?php echo t('home.india.link_customers'); ?> <?php echo $arrow; ?></a></li>
                <li><a class="ih-link" href="<?php echo lurl('about-us'); ?>"><?php echo t('home.india.link_about'); ?> <?php echo $arrow; ?></a></li>
                <li><a class="ih-link" href="<?php echo lurl('blog'); ?>"><?php echo t('home.india.link_blog'); ?> <?php echo $arrow; ?></a></li>
            </ul>
        </div>
    </section>

</main>

<script>
/* Accessible tabs: without JavaScript every panel stays visible and the tab bar stays hidden. */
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

/* Lite YouTube: the thumbnail is a button; the privacy-enhanced iframe loads only on click. */
(function () {
    var box = document.querySelector('[data-ih-video]');
    if (!box) return;
    function play() {
        if (box.querySelector('iframe')) return;
        var f = document.createElement('iframe');
        f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(box.getAttribute('data-ih-video')) + '?autoplay=1&rel=0';
        f.title = box.getAttribute('data-ih-video-title') || '';
        f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        f.referrerPolicy = 'strict-origin-when-cross-origin';
        f.allowFullscreen = true;
        box.innerHTML = '';
        box.appendChild(f);
        f.focus();
    }
    var btn = box.querySelector('button');
    if (btn) btn.addEventListener('click', play);
    Array.prototype.forEach.call(document.querySelectorAll('[data-ih-play-video]'), function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            box.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'center' });
            play();
        });
    });
})();
</script>
