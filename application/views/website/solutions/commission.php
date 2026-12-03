<?php i18n_load('sol_commission'); /* text: application/language/<language>/sol_commission_lang.php */ ?>
<?php
/** Solutions > Commission tracking (/insurance-commission-management-software). All amounts are sample data, not Insuraa prices. */
include __DIR__ . '/_kit.php';

$ledger = [
    [t_raw('sol_commission.001'), t_raw('sol_commission.002'), t_raw('sol_commission.003'), '3,000', '1,200', t_raw('sol_commission.004')],
    [t_raw('sol_commission.005'), t_raw('sol_commission.006'), t_raw('sol_commission.007'), '1,400', '560', t_raw('sol_commission.008')],
    [t_raw('sol_commission.009'), t_raw('sol_commission.010'), t_raw('sol_commission.011'), '6,000', '2,400', t_raw('sol_commission.012')],
    [t_raw('sol_commission.013'), t_raw('sol_commission.014'), t_raw('sol_commission.015'), '1,600', '640', t_raw('sol_commission.016')],
];
$income = [[t_raw('sol_commission.017'), t_raw('sol_commission.018'), '3,000', '3,000', '0'], [t_raw('sol_commission.019'), t_raw('sol_commission.020'), '6,000', '5,400', '600'], [t_raw('sol_commission.021'), t_raw('sol_commission.022'), '1,400', '0', '1,400']];
?>
<main class="sol sol-v2 sol-commission" id="main-content">

    <section class="sol-hero sol-hero--navy" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs(t_raw('sol_commission.023')); ?>
            <div class="sol-hero-row">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.024'); ?></div>
                    <h1 id="sol-title"><?php echo t_html('sol_commission.025'); ?></h1>
                </div>
                <div>
                    <p class="sol-lede"><?php echo t_html('sol_commission.026'); ?></p>
                    <div class="sol-actions"><a class="sol-btn sol-btn--light" href="<?php echo lurl('book-demo'); ?>"><?php echo t_html('sol_commission.027'); ?> <?php echo $arrow; ?></a><?php echo $sol_link('features', 'Explore Insuraa', 'sol-link--light'); ?></div>
                </div>
            </div>
            <figure>
                <div class="sol-panel" id="mock-commission">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <?php echo t_html('sol_commission.028'); ?>
                    </div>
                    <div class="sol-filters" role="tablist" aria-label="<?php echo t_html('sol_commission.029'); ?>">
                        <button type="button" class="sol-v2-tab is-active" data-comm-filter="all"><?php echo t_html('sol_commission.030'); ?></button>
                        <button type="button" class="sol-v2-tab" data-comm-filter="Done"><?php echo t_html('sol_commission.031'); ?></button>
                        <button type="button" class="sol-v2-tab" data-comm-filter="Pending"><?php echo t_html('sol_commission.032'); ?></button>
                        <?php echo t_html('sol_commission.033'); ?>
                    </div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_commission.034'); ?>">
                        <table class="sol-data sol-data--num">
                            <caption class="sol-sr"><?php echo t_html('sol_commission.035'); ?></caption>
                            <thead><tr><th scope="col"><?php echo t_html('sol_commission.036'); ?></th><th scope="col"><?php echo t_html('sol_commission.037'); ?></th><th scope="col"><?php echo t_html('sol_commission.038'); ?></th><th scope="col"><?php echo t_html('sol_commission.039'); ?></th><th scope="col"><?php echo t_html('sol_commission.040'); ?></th><th scope="col"><?php echo t_html('sol_commission.041'); ?></th></tr></thead>
                            <tbody><?php foreach ($ledger as $r): ?><tr data-comm-status="<?php echo $h($r[5]); ?>"><?php foreach ($r as $k => $v): ?><td><?php echo $k === 5 ? '<i class="sol-pill ' . ($v === 'Done' ? 'is-green' : 'is-amber') . '">' . $h($v) . '</i>' : $h($v); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_commission.042'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.043'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_commission.044'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_commission.045'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_commission.046'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-gap">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.047'); ?></div>
                <h2 id="sol-gap"><?php echo t_html('sol_commission.048'); ?></h2>
                <p><?php echo t_html('sol_commission.049'); ?></p>
            </div>
            <div class="sol-equation" role="group" aria-label="<?php echo t_html('sol_commission.050'); ?>">
                <div><?php echo t_html('sol_commission.051'); ?><p><?php echo t_html('sol_commission.052'); ?></p></div>
                <i aria-hidden="true">−</i>
                <div><?php echo t_html('sol_commission.108'); ?></div>
                <i aria-hidden="true">=</i>
                <div><?php echo t_html('sol_commission.109'); ?></div>
            </div>
            <figure>
                <div class="sol-v2-table-card sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_commission.053'); ?>">
                    <table class="sol-data sol-data--num" id="mock-income">
                        <caption class="sol-sr"><?php echo t_html('sol_commission.054'); ?></caption>
                        <thead><tr><th scope="col"><?php echo t_html('sol_commission.055'); ?></th><th scope="col"><?php echo t_html('sol_commission.056'); ?></th><th scope="col"><?php echo t_html('sol_commission.057'); ?></th><th scope="col"><?php echo t_html('sol_commission.058'); ?></th><th scope="col"><?php echo t_html('sol_commission.059'); ?></th></tr></thead>
                        <tbody><?php foreach ($income as $r): ?><tr><?php foreach ($r as $k => $v): ?><td<?php echo $k === 4 && $v !== '0' ? t_raw('sol_commission.060') : ''; ?>><?php echo $h($v); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                    </table>
                </div>
                <figcaption><?php echo t_html('sol_commission.061'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-example">
        <div class="sol-wrap sol-split">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.062'); ?></div>
                <h2 id="sol-example"><?php echo t_html('sol_commission.063'); ?></h2>
                <p><?php echo t_html('sol_commission.064'); ?></p>
                <p class="sol-fine"><?php echo t_html('sol_commission.065'); ?></p>
            </div>
            <dl class="sol-sum">
                <div><dt><?php echo t_html('sol_commission.066'); ?></dt><dd>₹6,000</dd></div>
                <div><dt><?php echo t_html('sol_commission.067'); ?></dt><dd>− ₹2,400</dd></div>
                <div class="is-total"><dt><?php echo t_html('sol_commission.068'); ?></dt><dd>₹3,600</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-views">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.069'); ?></div>
                <h2 id="sol-views"><?php echo t_html('sol_commission.070'); ?></h2>
            </div>
            <div class="sol-v2-grid-3">
                <article class="sol-v2-card">
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                    <h3><?php echo t_html('sol_commission.071'); ?></h3>
                    <p><?php echo t_html('sol_commission.072'); ?></p>
                </article>
                <article class="sol-v2-card">
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                    <h3><?php echo t_html('sol_commission.073'); ?></h3>
                    <p><?php echo t_html('sol_commission.074'); ?></p>
                </article>
                <article class="sol-v2-card">
                    <div class="sol-v2-ico sol-v2-ico--violet" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3><?php echo t_html('sol_commission.075'); ?></h3>
                    <p><?php echo t_html('sol_commission.076'); ?></p>
                </article>
            </div>
            <?php echo $sol_link('insurance-reports', 'See all Insuraa reports'); ?>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-month">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.077'); ?></div>
                <h2 id="sol-month"><?php echo t_html('sol_commission.078'); ?></h2>
                <p><?php echo t_html('sol_commission.079'); ?></p>
            </div>
            <ol class="sol-steps">
                <li><h3><?php echo t_html('sol_commission.080'); ?></h3><p><?php echo t_html('sol_commission.081'); ?></p></li>
                <li><h3><?php echo t_html('sol_commission.082'); ?></h3><p><?php echo t_html('sol_commission.083'); ?></p></li>
                <li><h3><?php echo t_html('sol_commission.084'); ?></h3><p><?php echo t_html('sol_commission.085'); ?></p></li>
                <li><h3><?php echo t_html('sol_commission.086'); ?></h3><p><?php echo t_html('sol_commission.087'); ?></p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-limits">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_commission.088'); ?></div>
                <h2 id="sol-limits"><?php echo t_html('sol_commission.089'); ?></h2>
                <p><?php echo t_html('sol_commission.090'); ?></p>
            </div>
            <div class="sol-duo sol-duo--tight">
                <div><h3><?php echo t_html('sol_commission.091'); ?></h3><ul class="sol-list"><li><?php echo t_html('sol_commission.092'); ?></li><li><?php echo t_html('sol_commission.093'); ?></li><li><?php echo t_html('sol_commission.094'); ?></li><li><?php echo t_html('sol_commission.095'); ?></li></ul></div>
                <div><h3><?php echo t_html('sol_commission.096'); ?></h3><ul class="sol-list sol-list--plain"><li><?php echo t_html('sol_commission.097'); ?></li><li><?php echo t_html('sol_commission.098'); ?></li><li><?php echo t_html('sol_commission.099'); ?></li></ul></div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agency-management-software', t_raw('sol_commission.100'), t_raw('sol_commission.101')],
        ['insurance-agent', t_raw('sol_commission.102'), t_raw('sol_commission.103')],
        ['insurance-agent-software', t_raw('sol_commission.104'), t_raw('sol_commission.105')],
        ['insurance-renewal-management-software', t_raw('sol_commission.106'), t_raw('sol_commission.107')],
    ]); ?>
</main>
<script>
(function(){
    var wrap = document.getElementById('mock-commission');
    if (!wrap) return;
    var tabs = wrap.querySelectorAll('[data-comm-filter]');
    var rows = wrap.querySelectorAll('tbody tr[data-comm-status]');
    tabs.forEach(function(btn){
        btn.addEventListener('click', function(){
            var f = btn.getAttribute('data-comm-filter');
            tabs.forEach(function(b){ b.classList.toggle('is-active', b === btn); });
            rows.forEach(function(r){
                r.style.display = (f === 'all' || r.getAttribute('data-comm-status') === f) ? '' : 'none';
            });
        });
    });
})();
</script>
