<?php i18n_load('sol_agents'); /* text: application/language/<language>/sol_agents_lang.php */ ?>
<?php
/** Solutions > Independent agents (/insurance-agent-software) */
include __DIR__ . '/_kit.php';

$day = [
    [t_raw('sol_agents.001'), t_raw('sol_agents.002'), t_raw('sol_agents.003'), 'insurance-renewal-management-software', t_raw('sol_agents.004')],
    [t_raw('sol_agents.005'), t_raw('sol_agents.006'), t_raw('sol_agents.007'), 'insurance-crm-software', t_raw('sol_agents.008')],
    [t_raw('sol_agents.009'), t_raw('sol_agents.010'), t_raw('sol_agents.011'), 'insurance-agent', t_raw('sol_agents.012')],
    [t_raw('sol_agents.013'), t_raw('sol_agents.014'), t_raw('sol_agents.015'), 'ai-policy-extraction', t_raw('sol_agents.016')],
    [t_raw('sol_agents.017'), t_raw('sol_agents.018'), t_raw('sol_agents.019'), '', ''],
];

$swap = [
    [t_raw('sol_agents.020'), t_raw('sol_agents.021')],
    [t_raw('sol_agents.022'), t_raw('sol_agents.023')],
    [t_raw('sol_agents.024'), t_raw('sol_agents.025')],
    [t_raw('sol_agents.026'), t_raw('sol_agents.027')],
    [t_raw('sol_agents.028'), t_raw('sol_agents.029')],
];

$lines_grid = [
    ['life-insurance-crm-software', t_raw('sol_agents.030'), t_raw('sol_agents.031'), 'sol-v2-ico--violet'],
    ['health-insurance-crm-software', t_raw('sol_agents.032'), t_raw('sol_agents.033'), 'sol-v2-ico--mint'],
    ['motor-insurance-crm-software', t_raw('sol_agents.034'), t_raw('sol_agents.035'), 'sol-v2-ico'],
    ['general-insurance-agency-software', t_raw('sol_agents.036'), t_raw('sol_agents.037'), 'sol-v2-ico--amber'],
];
?>
<main class="sol sol-v2 sol-agents" id="main-content">

    <section class="sol-hero sol-hero--sand" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--phone">
            <div>
                <?php echo $sol_crumbs(t_raw('sol_agents.038')); ?>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.039'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_agents.040'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_agents.041'); ?></p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_agents.042'); ?>">
                    <?php echo t_html('sol_agents.043'); ?>
                </div>
                <p class="sol-lines"><?php echo t_html('sol_agents.044'); ?></p>
            </div>
            <figure class="sol-phone-wrap">
                <div class="sol-phone" id="mock-agent-app" role="img" aria-label="<?php echo t_html('sol_agents.045'); ?>">
                    <div class="sol-phone-screen" aria-hidden="true">
                        <div class="sol-phone-bar"><img src="<?php echo base_url('assets/insuraa.png'); ?>" alt="" width="84" height="24"><span class="sol-sample">Sample</span></div>
                        <div class="sol-phone-kpis"><div><small>Policies</small><b>126</b></div><div><small>Renewals</small><b>9</b></div><div><small>Customers</small><b>74</b></div><div><small>Leads</small><b>18</b></div></div>
                        <div class="sol-phone-card">
                            <b>Thursday, 11 March</b>
                            <p><i class="is-amber"></i>Birthday<span>Kabir Demo</span></p>
                            <p><i class="is-blue"></i>Lead reminder<span>Nila Demo</span></p>
                            <p><i class="is-red"></i>Renewal<span>Asha Demo</span></p>
                            <p><i class="is-violet"></i>Vehicle PUC<span>Rohan Demo</span></p>
                        </div>
                        <div class="sol-phone-nav"><span class="is-on">Dashboard</span><span>CRM</span><span>Customer</span><span>Insurance</span></div>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_agents.046'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.047'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_agents.048'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_agents.049'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_agents.050'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-day">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.051'); ?></div>
                <h2 id="sol-day"><?php echo t_html('sol_agents.052'); ?></h2>
                <p><?php echo t_html('sol_agents.053'); ?></p>
            </div>
            <ol class="sol-day">
                <?php foreach ($day as $idx => $d): ?>
                    <li>
                        <span class="sol-day-when">0<?php echo $idx + 1; ?> · <?php echo $h($d[0]); ?></span>
                        <div><h3><?php echo $h($d[1]); ?></h3><p><?php echo $h($d[2]); ?></p><?php if ($d[3] !== '') echo $sol_link($d[3], $d[4], 'sol-link--light'); ?></div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-swap">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.054'); ?></div>
                <h2 id="sol-swap"><?php echo t_html('sol_agents.055'); ?></h2>
                <p><?php echo t_html('sol_agents.056'); ?></p>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr"><?php echo t_html('sol_agents.057'); ?></caption>
                    <thead><tr><th scope="col"><?php echo t_html('sol_agents.058'); ?></th><th scope="col"><?php echo t_html('sol_agents.059'); ?></th></tr></thead>
                    <tbody><?php foreach ($swap as $r): ?><tr><td><?php echo $h($r[0]); ?></td><th scope="row"><?php echo $h($r[1]); ?></th></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-apps">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.060'); ?></div>
                <h2 id="sol-apps"><?php echo t_html('sol_agents.061'); ?></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_agents.062'); ?></h3>
                    <p><?php echo t_html('sol_agents.063'); ?></p>
                    <?php echo $sol_link('insurance-agent', 'See the Insuraa Agent app'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_agents.064'); ?></h3>
                    <p><?php echo t_html('sol_agents.065'); ?></p>
                    <?php echo $sol_link('insurance-customer-app', 'See the customer app'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-lines">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agents.066'); ?></div>
                <h2 id="sol-lines"><?php echo t_html('sol_agents.067'); ?></h2>
                <p><?php echo t_html('sol_agents.068'); ?></p>
            </div>
            <div class="sol-v2-grid-2">
                <?php foreach ($lines_grid as $lg): ?>
                    <article class="sol-v2-card">
                        <div class="sol-v2-ico <?php echo $h($lg[3]); ?>" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <h3><a href="<?php echo lurl($lg[0]); ?>" style="color:inherit;"><?php echo $h($lg[1]); ?></a></h3>
                        <p><?php echo $h($lg[2]); ?></p>
                        <?php echo $sol_link($lg[0], 'Explore ' . $lg[1] . ' insurance CRM'); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="sol-aside"><?php echo t_html('sol_agents.069'); ?></p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-renewal-management-software', t_raw('sol_agents.070'), t_raw('sol_agents.071')],
        ['insurance-crm-software', t_raw('sol_agents.072'), t_raw('sol_agents.073')],
        ['insurance-commission-management-software', t_raw('sol_agents.074'), t_raw('sol_agents.075')],
        ['insurance-agency-management-software', t_raw('sol_agents.076'), t_raw('sol_agents.077')],
    ]); ?>
</main>
