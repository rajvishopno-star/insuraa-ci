<?php i18n_load('sol_renewals'); /* text: application/language/<language>/sol_renewals_lang.php */ ?>
<?php
/**
 * Solutions > Renewals & retention  (/insurance-renewal-management-software)
 *
 * Content rules (docs/solutions, section 7.1): only capabilities evidenced on
 * insuraa.in or in product screens are described. No prices, plans, ratings,
 * customer counts or testimonials. All names, policy numbers and insurers in
 * the interface mockups are fictitious and labelled "Sample data".
 *
 * Visible FAQs and FAQPage JSON-LD both come from $faqs (Website controller).
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$svg = function ($paths, $size = 18) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};
$arrow = $svg('<path d="M5 12h14M13 6l6 6-6 6"/>', 16);

/* Sample renewal list. Reference day for every mockup: Wed 10 March 2027. */
$sample_rows = [
    [t_raw('sol_renewals.001'), t_raw('sol_renewals.002'), t_raw('sol_renewals.003'), t_raw('sol_renewals.004'), t_raw('sol_renewals.005'), 'red'],
    [t_raw('sol_renewals.006'), t_raw('sol_renewals.007'), t_raw('sol_renewals.008'), t_raw('sol_renewals.009'), t_raw('sol_renewals.010'), 'red'],
    [t_raw('sol_renewals.011'), t_raw('sol_renewals.012'), t_raw('sol_renewals.013'), t_raw('sol_renewals.014'), t_raw('sol_renewals.015'), 'red'],
    [t_raw('sol_renewals.016'), t_raw('sol_renewals.017'), t_raw('sol_renewals.018'), t_raw('sol_renewals.019'), t_raw('sol_renewals.020'), 'amber'],
    [t_raw('sol_renewals.021'), t_raw('sol_renewals.022'), t_raw('sol_renewals.023'), t_raw('sol_renewals.024'), t_raw('sol_renewals.025'), 'amber'],
];

$buckets = [
    ['red', t_raw('sol_renewals.026'), t_raw('sol_renewals.027'), t_raw('sol_renewals.028')],
    ['amber', t_raw('sol_renewals.029'), t_raw('sol_renewals.030'), t_raw('sol_renewals.031')],
    ['blue', t_raw('sol_renewals.032'), t_raw('sol_renewals.033'), t_raw('sol_renewals.034')],
    ['grey', t_raw('sol_renewals.035'), t_raw('sol_renewals.036'), t_raw('sol_renewals.037')],
];

$steps = [
    [t_raw('sol_renewals.038'), t_raw('sol_renewals.039')],
    [t_raw('sol_renewals.040'), t_raw('sol_renewals.041')],
    [t_raw('sol_renewals.042'), t_raw('sol_renewals.043')],
    [t_raw('sol_renewals.044'), t_raw('sol_renewals.045')],
    [t_raw('sol_renewals.046'), t_raw('sol_renewals.047')],
];

$templates = [
    [t_raw('sol_renewals.048'), t_raw('sol_renewals.049')],
    [t_raw('sol_renewals.050'), t_raw('sol_renewals.051')],
    [t_raw('sol_renewals.052'), t_raw('sol_renewals.053')],
    [t_raw('sol_renewals.054'), t_raw('sol_renewals.055')],
    [t_raw('sol_renewals.056'), t_raw('sol_renewals.057')],
    [t_raw('sol_renewals.058'), t_raw('sol_renewals.059')],
];

$reports = [
    [t_raw('sol_renewals.060'), t_raw('sol_renewals.061')],
    [t_raw('sol_renewals.062'), t_raw('sol_renewals.063')],
    [t_raw('sol_renewals.064'), t_raw('sol_renewals.065')],
    [t_raw('sol_renewals.066'), t_raw('sol_renewals.067')],
    [t_raw('sol_renewals.068'), t_raw('sol_renewals.069')],
    [t_raw('sol_renewals.070'), t_raw('sol_renewals.071')],
];

$related = [
    ['insurance-crm-software', t_raw('sol_renewals.072'), t_raw('sol_renewals.073')],
    ['insurance-agency-management-software', t_raw('sol_renewals.074'), t_raw('sol_renewals.075')],
    ['motor-insurance-crm-software', t_raw('sol_renewals.076'), t_raw('sol_renewals.077')],
    ['life-insurance-crm-software', t_raw('sol_renewals.078'), t_raw('sol_renewals.079')],
];

/* Policy calendar sample, coloured by policy type as in the product. March 2027 begins on a Monday. */
$cal_marks = [12 => 'red', 14 => 'blue', 17 => 'amber', 20 => 'blue', 24 => 'red', 28 => 'violet', 30 => 'violet'];
?>

<main class="sol sol-v2" id="main-content">

    <!-- Hero -->
    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid">
            <div>
                <nav class="sol-crumbs" aria-label="<?php echo t_html('sol_renewals.080'); ?>">
                    <ol>
                        <li><a href="<?php echo lurl(''); ?>"><?php echo t_html('sol_renewals.081'); ?></a></li>
                        <li><a href="<?php echo lurl('solutions'); ?>"><?php echo t_html('sol_renewals.082'); ?></a></li>
                        <li aria-current="page"><?php echo t_html('sol_renewals.083'); ?></li>
                    </ol>
                </nav>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.084'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_renewals.085'); ?></h1>
                <p class="sol-lede">
                    <?php echo t_html('sol_renewals.086'); ?>
                </p>
                <div class="sol-actions">
                    <a class="sol-btn sol-btn--primary" href="<?php echo lurl('book-demo'); ?>"><?php echo t_html('sol_renewals.087'); ?> <?php echo $arrow; ?></a>
                    <a class="sol-btn sol-btn--ghost" href="<?php echo lurl('features'); ?>"><?php echo t_html('sol_renewals.088'); ?></a>
                </div>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_renewals.089'); ?>">
                    <?php echo t_html('sol_renewals.090'); ?>
                </div>
                <p class="sol-lines"><?php echo t_html('sol_renewals.091'); ?></p>
            </div>

            <figure class="sol-shot">
                <div class="sol-app" id="mock-renewals" role="img" aria-label="<?php echo t_html('sol_renewals.092'); ?>">
                    <div class="sol-app-bar" aria-hidden="true">
                        <img src="<?php echo base_url('assets/insuraa.png'); ?>" alt="" width="84" height="24">
                        <span class="sol-app-search">Search customer, policy…</span>
                        <span class="sol-app-user">A</span>
                    </div>
                    <div class="sol-app-body" aria-hidden="true">
                        <div class="sol-app-side">
                            <span>Dashboard</span><span>Insurance</span><span>Claim</span><span>Customers</span><span class="is-on">Renewals</span><span>Reports</span><span>Manage Tasks</span><span>Agent</span>
                        </div>
                        <div class="sol-app-main">
                            <div class="sol-app-title"><b>Renewal &amp; Expired</b><span class="sol-sample">Sample data</span></div>
                            <div class="sol-kpis">
                                <div class="is-red"><small>0–7 days</small><b>3</b></div>
                                <div class="is-amber"><small>8–15 days</small><b>4</b></div>
                                <div class="is-blue"><small>16+ days</small><b>6</b></div>
                                <div class="is-grey"><small>Expired</small><b>2</b></div>
                            </div>
                            <div class="sol-grid">
                                <div class="sol-grid-row sol-grid-head"><span>Customer</span><span>Policy</span><span>End date</span><span>Due in</span></div>
                                <?php foreach ($sample_rows as $r): ?>
                                    <div class="sol-grid-row">
                                        <span><b><?php echo $h($r[0]); ?></b></span>
                                        <span><?php echo $h($r[1]); ?><small><?php echo $h($r[2]); ?></small></span>
                                        <span><?php echo $h($r[3]); ?></span>
                                        <span><i class="sol-pill is-<?php echo $h($r[5]); ?>"><?php echo $h($r[4]); ?></i></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_renewals.093'); ?></figcaption>
            </figure>
        </div>
    </section>

    <!-- Direct answer -->
    <section class="sol-section sol-answer" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.094'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_renewals.095'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text">
                        <?php echo t_html('sol_renewals.096'); ?>
                    </p>
                    <p>
                        <?php echo t_html('sol_renewals.097'); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Buckets -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-buckets">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.098'); ?></div>
                <h2 id="sol-buckets"><?php echo t_html('sol_renewals.099'); ?></h2>
                <p><?php echo t_html('sol_renewals.100'); ?></p>
            </div>
            <ol class="sol-track">
                <?php foreach ($buckets as $b): ?>
                    <li class="is-<?php echo $h($b[0]); ?>">
                        <span class="sol-track-when"><?php echo $h($b[1]); ?></span>
                        <h3><?php echo $h($b[2]); ?></h3>
                        <p><?php echo $h($b[3]); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Process -->
    <section class="sol-section" aria-labelledby="sol-how">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.101'); ?></div>
                <h2 id="sol-how"><?php echo t_html('sol_renewals.102'); ?></h2>
                <p><?php echo t_html('sol_renewals.103'); ?></p>
                <a class="sol-link" href="<?php echo lurl('ai-policy-extraction'); ?>"><?php echo t_html('sol_renewals.104'); ?> <?php echo $arrow; ?></a>
            </div>
            <ol class="sol-steps">
                <?php foreach ($steps as $s): ?>
                    <li>
                        <h3><?php echo $h($s[0]); ?></h3>
                        <p><?php echo $h($s[1]); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Premium calendar -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-cal">
        <div class="sol-wrap sol-split">
            <figure class="sol-cal-card" id="mock-calendar">
                <div role="img" aria-label="<?php echo t_html('sol_renewals.105'); ?>">
                    <div class="sol-v2-chrome" aria-hidden="true">
                        <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                        <b>March 2027</b>
                        <span class="sol-sample">Sample data</span>
                    </div>
                    <div class="sol-cal" aria-hidden="true">
                        <?php foreach ([t_raw('sol_renewals.106'), t_raw('sol_renewals.107'), t_raw('sol_renewals.108'), t_raw('sol_renewals.109'), t_raw('sol_renewals.110'), t_raw('sol_renewals.111'), t_raw('sol_renewals.112')] as $dow): ?><span class="sol-cal-dow"><?php echo $dow; ?></span><?php endforeach; ?>
                        <?php for ($d = 1; $d <= 31; $d++): ?><span class="<?php echo isset($cal_marks[$d]) ? 'is-' . $cal_marks[$d] : ''; ?><?php echo $d === 10 ? t_raw('sol_renewals.113') : ''; ?>"><?php echo $d; ?></span><?php endfor; ?>
                    </div>
                    <div class="sol-cal-key" aria-hidden="true"><span class="is-red">Health</span><span class="is-blue">Motor</span><span class="is-violet">Life</span><span class="is-amber">Other</span></div>
                </div>
            </figure>
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.114'); ?></div>
                <h2 id="sol-cal"><?php echo t_html('sol_renewals.115'); ?></h2>
                <p><?php echo t_html('sol_renewals.116'); ?></p>
                <ul class="sol-list">
                    <li><?php echo t_html('sol_renewals.117'); ?></li>
                    <li><?php echo t_html('sol_renewals.118'); ?></li>
                    <li><?php echo t_html('sol_renewals.119'); ?></li>
                </ul>
            </div>
        </div>
    </section>

    <!-- WhatsApp -->
    <section class="sol-section" aria-labelledby="sol-wa">
        <div class="sol-wrap sol-split">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.120'); ?></div>
                <h2 id="sol-wa"><?php echo t_html('sol_renewals.121'); ?></h2>
                <p>
                    <?php echo t_html('sol_renewals.122'); ?>
                </p>
                <dl class="sol-templates">
                    <?php foreach ($templates as $t): ?>
                        <div><dt><?php echo $h($t[0]); ?></dt><dd><?php echo $h($t[1]); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <p class="sol-fine"><?php echo t_html('sol_renewals.123'); ?></p>
                <a class="sol-link" href="<?php echo lurl('insurance-whatsapp-automation'); ?>"><?php echo t_html('sol_renewals.124'); ?> <?php echo $arrow; ?></a>
            </div>
            <figure class="sol-chat">
                <div class="sol-chat-head" aria-hidden="true"><span>S</span><div><b>Sample Insurance Agency</b><small>WhatsApp</small></div></div>
                <div class="sol-chat-body">
                    <p><?php echo t_html('sol_renewals.125'); ?></p>
                </div>
                <figcaption><?php echo t_html('sol_renewals.126'); ?></figcaption>
            </figure>
        </div>
    </section>

    <!-- Customer context -->
    <section class="sol-section sol-section--navy" aria-labelledby="sol-context">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.127'); ?></div>
                <h2 id="sol-context"><?php echo t_html('sol_renewals.128'); ?></h2>
                <p><?php echo t_html('sol_renewals.129'); ?></p>
            </div>
            <div class="sol-v2-grid-4">
                <article class="sol-v2-card sol-v2-card--navy"><h3><?php echo t_html('sol_renewals.130'); ?></h3><p><?php echo t_html('sol_renewals.131'); ?></p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3><?php echo t_html('sol_renewals.132'); ?></h3><p><?php echo t_html('sol_renewals.133'); ?></p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3><?php echo t_html('sol_renewals.134'); ?></h3><p><?php echo t_html('sol_renewals.135'); ?></p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3><?php echo t_html('sol_renewals.136'); ?></h3><p><?php echo t_html('sol_renewals.137'); ?></p></article>
            </div>
            <div class="sol-actions">
                <a class="sol-btn sol-btn--light" href="<?php echo lurl('book-demo'); ?>"><?php echo t_html('sol_renewals.138'); ?> <?php echo $arrow; ?></a>
                <a class="sol-link sol-link--light" href="<?php echo lurl('insurance-policy-management'); ?>"><?php echo t_html('sol_renewals.139'); ?> <?php echo $arrow; ?></a>
            </div>
        </div>
    </section>

    <!-- Audiences -->
    <section class="sol-section" aria-labelledby="sol-who">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.140'); ?></div>
                <h2 id="sol-who"><?php echo t_html('sol_renewals.141'); ?></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_renewals.142'); ?></h3>
                    <p><?php echo t_html('sol_renewals.143'); ?></p>
                    <ul class="sol-list">
                        <li><?php echo t_html('sol_renewals.144'); ?></li>
                        <li><?php echo t_html('sol_renewals.145'); ?></li>
                        <li><?php echo t_html('sol_renewals.146'); ?></li>
                    </ul>
                    <a class="sol-link" href="<?php echo lurl('insurance-agent-software'); ?>"><?php echo t_html('sol_renewals.147'); ?> <?php echo $arrow; ?></a>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_renewals.148'); ?></h3>
                    <p><?php echo t_html('sol_renewals.149'); ?></p>
                    <ul class="sol-list">
                        <li><?php echo t_html('sol_renewals.150'); ?></li>
                        <li><?php echo t_html('sol_renewals.151'); ?></li>
                        <li><?php echo t_html('sol_renewals.152'); ?></li>
                    </ul>
                    <a class="sol-link" href="<?php echo lurl('insurance-agency-management-software'); ?>"><?php echo t_html('sol_renewals.153'); ?> <?php echo $arrow; ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Reports -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-reports">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_renewals.154'); ?></div>
                <h2 id="sol-reports"><?php echo t_html('sol_renewals.155'); ?></h2>
                <a class="sol-link" href="<?php echo lurl('insurance-reports'); ?>"><?php echo t_html('sol_renewals.156'); ?> <?php echo $arrow; ?></a>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr"><?php echo t_html('sol_renewals.157'); ?></caption>
                    <thead><tr><th scope="col"><?php echo t_html('sol_renewals.158'); ?></th><th scope="col"><?php echo t_html('sol_renewals.159'); ?></th></tr></thead>
                    <tbody>
                        <?php foreach ($reports as $r): ?>
                            <tr><th scope="row"><?php echo $h($r[0]); ?></th><td><?php echo $h($r[1]); ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Related -->
    <section class="sol-section" aria-labelledby="sol-related">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-related"><?php echo t_html('sol_renewals.160'); ?></h2></div>
            <ul class="sol-related">
                <?php foreach ($related as $r): ?>
                    <li><a href="<?php echo lurl($r[0]); ?>"><b><?php echo $h($r[1]); ?></b><span><?php echo $h($r[2]); ?></span></a></li>
                <?php endforeach; ?>
            </ul>
            <p class="sol-guides">
                <?php echo t_html('sol_renewals.161'); ?>
                <a href="<?php echo lurl('blog/a-simple-way-for-insurance-agents-to-track-pending-and-upcoming-renewals'); ?>"><?php echo t_html('sol_renewals.162'); ?></a>
                <?php echo t_html('sol_renewals.163'); ?>
                <a href="<?php echo lurl('blog/7-practical-strategies-for-managing-upcoming-insurance-policy-renewals'); ?>"><?php echo t_html('sol_renewals.164'); ?></a>.
            </p>
        </div>
    </section>
</main>
