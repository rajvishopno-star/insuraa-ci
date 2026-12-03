<?php i18n_load('sol_crm'); /* text: application/language/<language>/sol_crm_lang.php */ ?>
<?php
/** Solutions > Leads & customers (/insurance-crm-software) */
include __DIR__ . '/_kit.php';

/* Stage names follow the product's lead board. */
$board = [
    'Pending' => [[t_raw('sol_crm.001'), t_raw('sol_crm.002'), t_raw('sol_crm.003'), t_raw('sol_crm.004')], [t_raw('sol_crm.005'), t_raw('sol_crm.006'), t_raw('sol_crm.007'), t_raw('sol_crm.008')], [t_raw('sol_crm.009'), t_raw('sol_crm.010'), t_raw('sol_crm.011'), t_raw('sol_crm.012')]],
    'Call Later' => [[t_raw('sol_crm.013'), t_raw('sol_crm.014'), t_raw('sol_crm.015'), t_raw('sol_crm.016')], [t_raw('sol_crm.017'), t_raw('sol_crm.018'), t_raw('sol_crm.019'), t_raw('sol_crm.020')]],
    'Schedule Meeting' => [[t_raw('sol_crm.021'), t_raw('sol_crm.022'), t_raw('sol_crm.023'), t_raw('sol_crm.024')], [t_raw('sol_crm.025'), t_raw('sol_crm.026'), t_raw('sol_crm.027'), t_raw('sol_crm.028')]],
    'Hold' => [[t_raw('sol_crm.029'), t_raw('sol_crm.030'), t_raw('sol_crm.031'), t_raw('sol_crm.032')]],
    'Done' => [[t_raw('sol_crm.033'), t_raw('sol_crm.034'), t_raw('sol_crm.035'), t_raw('sol_crm.036')], [t_raw('sol_crm.037'), t_raw('sol_crm.038'), t_raw('sol_crm.039'), t_raw('sol_crm.040')]],
];

$compare = [
    [t_raw('sol_crm.041'), t_raw('sol_crm.042'), t_raw('sol_crm.043'), t_raw('sol_crm.044')],
    [t_raw('sol_crm.045'), t_raw('sol_crm.046'), t_raw('sol_crm.047'), t_raw('sol_crm.048')],
    [t_raw('sol_crm.049'), t_raw('sol_crm.050'), t_raw('sol_crm.051'), t_raw('sol_crm.052')],
    [t_raw('sol_crm.053'), t_raw('sol_crm.054'), t_raw('sol_crm.055'), t_raw('sol_crm.056')],
    [t_raw('sol_crm.057'), t_raw('sol_crm.058'), t_raw('sol_crm.059'), t_raw('sol_crm.060')],
];
?>
<main class="sol sol-v2 sol-crm" id="main-content">

    <section class="sol-hero sol-hero--stack" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs(t_raw('sol_crm.061')); ?>
            <div class="sol-hero-row">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.062'); ?></div>
                    <h1 id="sol-title"><?php echo t_html('sol_crm.063'); ?></h1>
                </div>
                <div>
                    <p class="sol-lede"><?php echo t_html('sol_crm.064'); ?></p>
                    <?php echo $sol_actions(); ?>
                </div>
            </div>
            <figure class="sol-board-wrap">
                <div class="sol-panel" style="padding:0; overflow:hidden;">
                    <div class="sol-v2-chrome" style="margin:0; border-radius:0;">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <?php echo t_html('sol_crm.065'); ?>
                    </div>
                    <div class="sol-scroll sol-board-scroll" style="border:0; border-radius:0; box-shadow:none;" tabindex="0" role="region" aria-label="<?php echo t_html('sol_crm.066'); ?>">
                        <div class="sol-board" id="mock-leads" role="img" aria-label="<?php echo t_html('sol_crm.067'); ?>">
                            <?php foreach ($board as $stage => $cards): ?>
                                <div class="sol-board-col" aria-hidden="true">
                                    <div class="sol-board-head"><span><?php echo $h($stage); ?></span><b><?php echo count($cards); ?></b></div>
                                    <?php foreach ($cards as $c): ?>
                                        <div class="sol-lead"><b><?php echo $h($c[0]); ?></b><span><?php echo $h($c[1]); ?> insurance</span><small><?php echo $h($c[2]); ?><i><?php echo $h($c[3]); ?></i></small></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_crm.068'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.069'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_crm.070'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_crm.071'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_crm.072'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-path">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.073'); ?></div>
                <h2 id="sol-path"><?php echo t_html('sol_crm.074'); ?></h2>
                <p><?php echo t_html('sol_crm.075'); ?></p>
            </div>
            <ol class="sol-path">
                <li><h3><?php echo t_html('sol_crm.076'); ?></h3><p><?php echo t_html('sol_crm.077'); ?></p></li>
                <li><h3><?php echo t_html('sol_crm.078'); ?></h3><p><?php echo t_html('sol_crm.079'); ?></p></li>
                <li><h3><?php echo t_html('sol_crm.080'); ?></h3><p><?php echo t_html('sol_crm.081'); ?></p></li>
                <li><h3><?php echo t_html('sol_crm.082'); ?></h3><p><?php echo t_html('sol_crm.083'); ?></p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-record">
        <div class="sol-wrap sol-split">
            <figure>
                <div class="sol-profile" id="mock-customer" role="img" aria-label="<?php echo t_html('sol_crm.084'); ?>">
                    <div class="sol-profile-top" aria-hidden="true"><span>AD</span><div><b>Asha Demo</b><small>Individual · Group code DEMO-07</small></div><i class="sol-sample">Sample data</i></div>
                    <div class="sol-profile-tabs" aria-hidden="true"><span>Policy history</span><span>Premium calendar</span><span>Client portfolio</span></div>
                    <div class="sol-profile-cols" aria-hidden="true">
                        <div><h4>Insurance</h4><p><span>Life insurance</span><b>1</b></p><p><span>Health insurance</span><b>2</b></p><p><span>Motor insurance</span><b>1</b></p><p><span>Claim</span><b>0</b></p></div>
                        <div><h4>Family details</h4><p><span>Members</span><b>3</b></p><h4>Documents</h4><p><span>Health policy</span><b>PDF</b></p><p><span>Motor policy</span><b>PDF</b></p></div>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_crm.085'); ?></figcaption>
            </figure>
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.086'); ?></div>
                <h2 id="sol-record"><?php echo t_html('sol_crm.087'); ?></h2>
                <p><?php echo t_html('sol_crm.088'); ?></p>
                <ul class="sol-list">
                    <li><?php echo t_html('sol_crm.089'); ?></li>
                    <li><?php echo t_html('sol_crm.090'); ?></li>
                    <li><?php echo t_html('sol_crm.091'); ?></li>
                    <li><?php echo t_html('sol_crm.092'); ?></li>
                </ul>
                <?php echo $sol_link('insurance-policy-management', 'Explore policy management'); ?>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-compare">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.093'); ?></div>
                <h2 id="sol-compare"><?php echo t_html('sol_crm.094'); ?></h2>
                <p><?php echo t_html('sol_crm.095'); ?></p>
            </div>
            <div class="sol-v2-table-card sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_crm.096'); ?>">
                <table class="sol-table sol-table--compare">
                    <caption class="sol-sr"><?php echo t_html('sol_crm.097'); ?></caption>
                    <thead><tr><th scope="col"><?php echo t_html('sol_crm.098'); ?></th><th scope="col"><?php echo t_html('sol_crm.099'); ?></th><th scope="col"><?php echo t_html('sol_crm.100'); ?></th><th scope="col"><?php echo t_html('sol_crm.101'); ?></th></tr></thead>
                    <tbody><?php foreach ($compare as $r): ?><tr><th scope="row"><?php echo $h($r[0]); ?></th><td><?php echo $h($r[1]); ?></td><td><?php echo $h($r[2]); ?></td><td><?php echo $h($r[3]); ?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
            <p class="sol-aside"><?php echo t_html('sol_crm.102'); ?></p>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-next">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_crm.103'); ?></div>
                <h2 id="sol-next"><?php echo t_html('sol_crm.104'); ?></h2>
                <p><?php echo t_html('sol_crm.105'); ?></p>
                <?php echo $sol_link('insurance-whatsapp-automation', 'Explore WhatsApp automation'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt><?php echo t_html('sol_crm.106'); ?></dt><dd><?php echo t_html('sol_crm.107'); ?></dd></div>
                <div><dt><?php echo t_html('sol_crm.108'); ?></dt><dd><?php echo t_html('sol_crm.109'); ?></dd></div>
                <div><dt><?php echo t_html('sol_crm.110'); ?></dt><dd><?php echo t_html('sol_crm.111'); ?></dd></div>
                <div><dt><?php echo t_html('sol_crm.112'); ?></dt><dd><?php echo t_html('sol_crm.113'); ?></dd></div>
            </dl>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agent-software', t_raw('sol_crm.114'), t_raw('sol_crm.115')],
        ['insurance-agency-management-software', t_raw('sol_crm.116'), t_raw('sol_crm.117')],
        ['insurance-renewal-management-software', t_raw('sol_crm.118'), t_raw('sol_crm.119')],
        ['ai-policy-extraction', t_raw('sol_crm.120'), t_raw('sol_crm.121')],
    ]); ?>
</main>
