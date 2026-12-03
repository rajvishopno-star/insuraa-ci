<?php i18n_load('sol_health'); /* text: application/language/<language>/sol_health_lang.php */ ?>
<?php
/** Solutions > Health insurance (/health-insurance-crm-software) */
include __DIR__ . '/_kit.php';
$rows = [
    [t_raw('sol_health.001'), t_raw('sol_health.002'), '10,00,000', t_raw('sol_health.003'), t_raw('sol_health.004')],
    [t_raw('sol_health.005'), t_raw('sol_health.006'), '5,00,000', t_raw('sol_health.007'), t_raw('sol_health.008')],
    [t_raw('sol_health.009'), t_raw('sol_health.010'), '5,00,000', t_raw('sol_health.011'), t_raw('sol_health.012')],
    [t_raw('sol_health.013'), t_raw('sol_health.014'), '3,00,000', t_raw('sol_health.015'), t_raw('sol_health.016')],
];
?>
<main class="sol sol-v2 sol-health" id="main-content">

    <section class="sol-hero sol-hero--mint" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs(t_raw('sol_health.017')); ?>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_health.018'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_health.019'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_health.020'); ?></p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_health.021'); ?>">
                    <?php echo t_html('sol_health.022'); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-family" role="img" aria-label="<?php echo t_html('sol_health.023'); ?>">
                    <div aria-hidden="true">
                        <div class="sol-v2-chrome">
                            <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                            <b>Demo household</b>
                            <span class="sol-sample">Sample data</span>
                        </div>
                        <div class="sol-family-policy"><b>Family floater · DEMO-1042</b><span>Ends 12 Mar 2027</span></div>
                        <ul><li><i>A</i><b>Asha Demo</b><span>Self</span></li><li><i>S</i><b>Samir Demo</b><span>Spouse</span></li><li><i>R</i><b>Riya Demo</b><span>Daughter</span></li><li><i>V</i><b>Vihaan Demo</b><span>Son</span></li></ul>
                        <p><span>Policy document</span><b>PDF</b></p><p><span>Claim</span><b>None recorded</b></p>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_health.024'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_health.025'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_health.026'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_health.027'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_health.028'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-list">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_health.029'); ?></div>
                <h2 id="sol-list"><?php echo t_html('sol_health.030'); ?></h2>
                <p><?php echo t_html('sol_health.031'); ?></p>
            </div>
            <figure>
                <div class="sol-panel" id="mock-health-wrap">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <div class="sol-v2-tabs" role="tablist" aria-label="<?php echo t_html('sol_health.032'); ?>">
                            <button type="button" class="sol-v2-tab is-active" data-plan-filter="all"><?php echo t_html('sol_health.033'); ?></button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Fresh"><?php echo t_html('sol_health.034'); ?></button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Port"><?php echo t_html('sol_health.035'); ?></button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Renewal"><?php echo t_html('sol_health.036'); ?></button>
                        </div>
                        <?php echo t_html('sol_health.037'); ?>
                    </div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_health.038'); ?>">
                        <table class="sol-data">
                            <caption class="sol-sr"><?php echo t_html('sol_health.039'); ?></caption>
                            <thead><tr><th scope="col"><?php echo t_html('sol_health.040'); ?></th><th scope="col"><?php echo t_html('sol_health.041'); ?></th><th scope="col"><?php echo t_html('sol_health.042'); ?></th><th scope="col"><?php echo t_html('sol_health.043'); ?></th><th scope="col"><?php echo t_html('sol_health.044'); ?></th></tr></thead>
                            <tbody><?php foreach ($rows as $r): ?><tr data-plan="<?php echo $h($r[1]); ?>"><td><b><?php echo $h($r[0]); ?></b></td><td><?php echo $h($r[1]); ?></td><td><?php echo $h($r[2]); ?></td><td><?php echo $h($r[3]); ?></td><td><i class="sol-pill <?php echo $r[4] === 'Lapsed' ? 'is-red' : 'is-green'; ?>"><?php echo $h($r[4]); ?></i></td></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_health.045'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-year">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_health.046'); ?></div>
                <h2 id="sol-year"><?php echo t_html('sol_health.047'); ?></h2>
                <p><?php echo t_html('sol_health.048'); ?></p>
                <p><?php echo t_html('sol_health.049'); ?></p>
                <ul class="sol-list">
                    <li><?php echo t_html('sol_health.050'); ?></li>
                    <li><?php echo t_html('sol_health.051'); ?></li>
                    <li><?php echo t_html('sol_health.052'); ?></li>
                </ul>
                <?php echo $sol_link('insurance-renewal-management-software', 'See how renewals work'); ?>
            </div>
            <ol class="sol-steps">
                <li><h3><?php echo t_html('sol_health.053'); ?></h3><p><?php echo t_html('sol_health.054'); ?></p></li>
                <li><h3><?php echo t_html('sol_health.055'); ?></h3><p><?php echo t_html('sol_health.056'); ?></p></li>
                <li><h3><?php echo t_html('sol_health.057'); ?></h3><p><?php echo t_html('sol_health.058'); ?></p></li>
                <li><h3><?php echo t_html('sol_health.059'); ?></h3><p><?php echo t_html('sol_health.060'); ?></p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-claim">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_health.061'); ?></div>
                <h2 id="sol-claim"><?php echo t_html('sol_health.062'); ?></h2>
                <p><?php echo t_html('sol_health.063'); ?></p>
            </div>
            <dl class="sol-defs">
                <div><dt><?php echo t_html('sol_health.064'); ?></dt><dd><?php echo t_html('sol_health.065'); ?></dd></div>
                <div><dt><?php echo t_html('sol_health.066'); ?></dt><dd><?php echo t_html('sol_health.067'); ?></dd></div>
                <div><dt><?php echo t_html('sol_health.068'); ?></dt><dd><?php echo t_html('sol_health.069'); ?></dd></div>
                <div><dt><?php echo t_html('sol_health.070'); ?></dt><dd><?php echo t_html('sol_health.071'); ?></dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-app">
        <div class="sol-wrap sol-split">
            <div class="sol-v2-card">
                <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                <h2 id="sol-app" style="margin-top:16px;"><?php echo t_html('sol_health.072'); ?></h2>
                <p><?php echo t_html('sol_health.073'); ?></p>
                <?php echo $sol_link('insurance-customer-app', 'Explore the customer app'); ?>
            </div>
            <p class="sol-aside"><?php echo t_html('sol_health.074'); ?></p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-crm-software', t_raw('sol_health.075'), t_raw('sol_health.076')],
        ['general-insurance-agency-software', t_raw('sol_health.077'), t_raw('sol_health.078')],
        ['insurance-agency-management-software', t_raw('sol_health.079'), t_raw('sol_health.080')],
        ['ai-policy-extraction', t_raw('sol_health.081'), t_raw('sol_health.082')],
    ]); ?>
</main>
<script>
(function(){
    var wrap = document.getElementById('mock-health-wrap');
    if (!wrap) return;
    var tabs = wrap.querySelectorAll('[data-plan-filter]');
    var rows = wrap.querySelectorAll('tbody tr[data-plan]');
    tabs.forEach(function(btn){
        btn.addEventListener('click', function(){
            var f = btn.getAttribute('data-plan-filter');
            tabs.forEach(function(b){ b.classList.toggle('is-active', b === btn); });
            rows.forEach(function(r){
                r.style.display = (f === 'all' || r.getAttribute('data-plan') === f) ? '' : 'none';
            });
        });
    });
})();
</script>
