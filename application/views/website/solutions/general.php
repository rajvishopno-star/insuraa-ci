<?php i18n_load('sol_general'); /* text: application/language/<language>/sol_general_lang.php */ ?>
<?php
/** Solutions > General & commercial (/general-insurance-agency-software) */
include __DIR__ . '/_kit.php';
$lines = [
    [t_raw('sol_general.001'), t_raw('sol_general.002')],
    [t_raw('sol_general.003'), t_raw('sol_general.004')],
    [t_raw('sol_general.005'), t_raw('sol_general.006')],
    [t_raw('sol_general.007'), t_raw('sol_general.008')],
];
?>
<main class="sol sol-v2 sol-general" id="main-content">

    <section class="sol-hero sol-hero--sand" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs(t_raw('sol_general.009')); ?>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.010'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_general.011'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_general.012'); ?></p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_general.013'); ?>">
                    <?php echo t_html('sol_general.014'); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-client" role="img" aria-label="<?php echo t_html('sol_general.015'); ?>">
                    <div aria-hidden="true">
                        <div class="sol-v2-chrome">
                            <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                            <b>Sample Traders · Corporate</b>
                            <span class="sol-sample">Sample data</span>
                        </div>
                        <p><b>Fire</b><span>DEMO-1103</span><i class="sol-pill is-red">17 Mar 2027</i></p>
                        <p><b>Marine</b><span>DEMO-1131</span><i class="sol-pill is-amber">22 Mar 2027</i></p>
                        <p><b>Motor</b><span>DEMO-1146</span><i class="sol-pill is-blue">9 Jun 2027</i></p>
                        <p><b>Travel</b><span>DEMO-1158</span><i class="sol-pill is-blue">2 Jul 2027</i></p>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_general.016'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.017'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_general.018'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_general.019'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_general.020'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-lines">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.021'); ?></div>
                <h2 id="sol-lines"><?php echo t_html('sol_general.022'); ?></h2>
                <p><?php echo t_html('sol_general.023'); ?></p>
            </div>
            <div class="sol-v2-lines-card sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_general.024'); ?>">
                <table class="sol-lines-table">
                    <caption class="sol-sr"><?php echo t_html('sol_general.025'); ?></caption>
                    <thead><tr><th scope="col"><?php echo t_html('sol_general.026'); ?></th><th scope="col"><?php echo t_html('sol_general.027'); ?></th><th scope="col"><?php echo t_html('sol_general.028'); ?></th><th scope="col"><?php echo t_html('sol_general.029'); ?></th><th scope="col"><?php echo t_html('sol_general.030'); ?></th><th scope="col"><?php echo t_html('sol_general.031'); ?></th></tr></thead>
                    <tbody><?php foreach ($lines as $l): ?><tr><th scope="row"><?php echo $h($l[0]); ?></th><td><?php echo $h($l[1]); ?></td><td><?php echo t_html('sol_general.032'); ?></td><td><?php echo t_html('sol_general.033'); ?></td><td><?php echo t_html('sol_general.034'); ?></td><td><?php echo t_html('sol_general.035'); ?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-client">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.036'); ?></div>
                <h2 id="sol-client"><?php echo t_html('sol_general.037'); ?></h2>
                <p><?php echo t_html('sol_general.038'); ?></p>
                <?php echo $sol_link('insurance-crm-software', 'See the customer record'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt><?php echo t_html('sol_general.039'); ?></dt><dd><?php echo t_html('sol_general.040'); ?></dd></div>
                <div><dt><?php echo t_html('sol_general.041'); ?></dt><dd><?php echo t_html('sol_general.042'); ?></dd></div>
                <div><dt><?php echo t_html('sol_general.043'); ?></dt><dd><?php echo t_html('sol_general.044'); ?></dd></div>
                <div><dt><?php echo t_html('sol_general.045'); ?></dt><dd><?php echo t_html('sol_general.046'); ?></dd></div>
                <div><dt><?php echo t_html('sol_general.047'); ?></dt><dd><?php echo t_html('sol_general.048'); ?></dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-insurers">
        <div class="sol-wrap">
            <div class="sol-v2-card">
                <div class="sol-head" style="margin-bottom:24px;">
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.049'); ?></div>
                    <h2 id="sol-insurers"><?php echo t_html('sol_general.050'); ?></h2>
                    <p><?php echo t_html('sol_general.051'); ?></p>
                </div>
                <ul class="sol-list sol-list--cols">
                    <li><?php echo t_html('sol_general.052'); ?></li>
                    <li><?php echo t_html('sol_general.053'); ?></li>
                    <li><?php echo t_html('sol_general.054'); ?></li>
                    <li><?php echo t_html('sol_general.055'); ?></li>
                    <li><?php echo t_html('sol_general.056'); ?></li>
                    <li><?php echo t_html('sol_general.057'); ?></li>
                </ul>
                <?php echo $sol_link('insurance-reports', 'See all Insuraa reports'); ?>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-deeper">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_general.058'); ?></div>
                <h2 id="sol-deeper"><?php echo t_html('sol_general.059'); ?></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9-9.5C1.5 7.5 4.5 4 8.5 4c2.1 0 3.5 1.2 3.5 1.2S13.4 4 15.5 4C19.5 4 22.5 7.5 21 11.5c-2 5-9 9.5-9 9.5z"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_general.060'); ?></h3>
                    <p><?php echo t_html('sol_general.061'); ?></p>
                    <?php echo $sol_link('health-insurance-crm-software', 'Insuraa for health insurance'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="7" rx="2"/><path d="M5 11l2-5h10l2 5"/></svg></div>
                    <h3 style="margin-top:16px;"><?php echo t_html('sol_general.062'); ?></h3>
                    <p><?php echo t_html('sol_general.063'); ?></p>
                    <?php echo $sol_link('motor-insurance-crm-software', 'Insuraa for motor insurance'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agency-management-software', t_raw('sol_general.064'), t_raw('sol_general.065')],
        ['insurance-renewal-management-software', t_raw('sol_general.066'), t_raw('sol_general.067')],
        ['insurance-commission-management-software', t_raw('sol_general.068'), t_raw('sol_general.069')],
        ['insurance-policy-management', t_raw('sol_general.070'), t_raw('sol_general.071')],
    ]); ?>
</main>
