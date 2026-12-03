<?php i18n_load('sol_agencies'); /* text: application/language/<language>/sol_agencies_lang.php */ ?>
<?php
/** Solutions > Agencies & sub-agents (/insurance-agency-management-software) */
include __DIR__ . '/_kit.php';

/* Example set-up only. Roles and rights follow the live role-permission page. */
$matrix = [
    [t_raw('sol_agencies.001'), t_raw('sol_agencies.002'), [1, 1, 1, 1]],
    [t_raw('sol_agencies.003'), t_raw('sol_agencies.004'), [1, 1, 1, 0]],
    [t_raw('sol_agencies.005'), t_raw('sol_agencies.006'), [1, 1, 0, 0]],
    [t_raw('sol_agencies.007'), t_raw('sol_agencies.008'), [1, 0, 0, 0]],
];
$tasks = [
    [t_raw('sol_agencies.009'), t_raw('sol_agencies.010'), t_raw('sol_agencies.011'), t_raw('sol_agencies.012'), t_raw('sol_agencies.013')],
    [t_raw('sol_agencies.014'), t_raw('sol_agencies.015'), t_raw('sol_agencies.016'), t_raw('sol_agencies.017'), t_raw('sol_agencies.018')],
    [t_raw('sol_agencies.019'), t_raw('sol_agencies.020'), t_raw('sol_agencies.021'), t_raw('sol_agencies.022'), t_raw('sol_agencies.023')],
];
?>
<main class="sol sol-v2 sol-agencies" id="main-content">

    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs(t_raw('sol_agencies.024')); ?>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.025'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_agencies.026'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_agencies.027'); ?></p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_agencies.028'); ?>">
                    <?php echo t_html('sol_agencies.029'); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel" id="mock-permissions">
                    <div class="sol-v2-chrome" aria-hidden="true">
                        <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                        <b>Roles &amp; Permissions</b>
                        <span class="sol-sample">Example</span>
                    </div>
                    <table class="sol-matrix">
                        <caption class="sol-sr"><?php echo t_html('sol_agencies.030'); ?></caption>
                        <thead><tr><th scope="col"><?php echo t_html('sol_agencies.031'); ?></th><th scope="col"><?php echo t_html('sol_agencies.032'); ?></th><th scope="col"><?php echo t_html('sol_agencies.033'); ?></th><th scope="col"><?php echo t_html('sol_agencies.034'); ?></th><th scope="col"><?php echo t_html('sol_agencies.035'); ?></th></tr></thead>
                        <tbody>
                            <?php foreach ($matrix as $m): ?>
                                <tr><th scope="row"><?php echo $h($m[0]); ?><small><?php echo $h($m[1]); ?></small></th><?php foreach ($m[2] as $on): ?><td class="<?php echo $on ? 'is-yes' : 'is-no'; ?>"><span class="sol-sr"><?php echo $on ? t_raw('sol_agencies.036') : t_raw('sol_agencies.037'); ?></span></td><?php endforeach; ?></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <figcaption><?php echo t_html('sol_agencies.038'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section sol-answer" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.039'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_agencies.040'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_agencies.041'); ?></p>
                    <p><?php echo t_html('sol_agencies.042'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-team">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.043'); ?></div>
                <h2 id="sol-team"><?php echo t_html('sol_agencies.044'); ?></h2>
                <p><?php echo t_html('sol_agencies.045'); ?></p>
            </div>
            <div class="sol-tree">
                <div class="sol-tree-root"><?php echo t_html('sol_agencies.046'); ?></div>
                <ul>
                    <li><?php echo t_html('sol_agencies.047'); ?></li>
                    <li><?php echo t_html('sol_agencies.048'); ?></li>
                    <li><?php echo t_html('sol_agencies.049'); ?></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-work">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.050'); ?></div>
                <h2 id="sol-work"><?php echo t_html('sol_agencies.051'); ?></h2>
                <p><?php echo t_html('sol_agencies.052'); ?></p>
            </div>
            <figure>
                <div class="sol-panel" id="mock-tasks-wrap">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <div class="sol-v2-tabs" role="tablist" aria-label="<?php echo t_html('sol_agencies.053'); ?>">
                            <button type="button" class="sol-v2-tab is-active" data-task-filter="all"><?php echo t_html('sol_agencies.054'); ?></button>
                            <button type="button" class="sol-v2-tab" data-task-filter="Pending"><?php echo t_html('sol_agencies.055'); ?></button>
                            <button type="button" class="sol-v2-tab" data-task-filter="Done"><?php echo t_html('sol_agencies.056'); ?></button>
                        </div>
                        <?php echo t_html('sol_agencies.057'); ?>
                    </div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="<?php echo t_html('sol_agencies.058'); ?>">
                        <table class="sol-data" id="mock-tasks">
                            <caption class="sol-sr"><?php echo t_html('sol_agencies.059'); ?></caption>
                            <thead><tr><th scope="col"><?php echo t_html('sol_agencies.060'); ?></th><th scope="col"><?php echo t_html('sol_agencies.061'); ?></th><th scope="col"><?php echo t_html('sol_agencies.062'); ?></th><th scope="col"><?php echo t_html('sol_agencies.063'); ?></th><th scope="col"><?php echo t_html('sol_agencies.064'); ?></th></tr></thead>
                            <tbody><?php foreach ($tasks as $t): ?><tr data-status="<?php echo $h($t[4]); ?>"><td><b><?php echo $h($t[0]); ?></b></td><td><?php echo $h($t[1]); ?></td><td><?php echo $h($t[2]); ?></td><td><i class="sol-pill <?php echo $t[3] === 'High' ? 'is-red' : 'is-amber'; ?>"><?php echo $h($t[3]); ?></i></td><td><i class="sol-pill <?php echo $t[4] === 'Done' ? 'is-green' : 'is-amber'; ?>"><?php echo $h($t[4]); ?></i></td></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_agencies.065'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-owner">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.066'); ?></div>
                <h2 id="sol-owner"><?php echo t_html('sol_agencies.067'); ?></h2>
                <p><?php echo t_html('sol_agencies.068'); ?></p>
                <?php echo $sol_link('insurance-reports', 'See all Insuraa reports', 'sol-link--light'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt><?php echo t_html('sol_agencies.069'); ?></dt><dd><?php echo t_html('sol_agencies.070'); ?></dd></div>
                <div><dt><?php echo t_html('sol_agencies.071'); ?></dt><dd><?php echo t_html('sol_agencies.072'); ?></dd></div>
                <div><dt><?php echo t_html('sol_agencies.073'); ?></dt><dd><?php echo t_html('sol_agencies.074'); ?></dd></div>
                <div><dt><?php echo t_html('sol_agencies.075'); ?></dt><dd><?php echo t_html('sol_agencies.076'); ?></dd></div>
                <div><dt><?php echo t_html('sol_agencies.077'); ?></dt><dd><?php echo t_html('sol_agencies.078'); ?></dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-setup">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.079'); ?></div>
                <h2 id="sol-setup"><?php echo t_html('sol_agencies.080'); ?></h2>
            </div>
            <ol class="sol-path">
                <li><h3><?php echo t_html('sol_agencies.081'); ?></h3><p><?php echo t_html('sol_agencies.082'); ?></p></li>
                <li><h3><?php echo t_html('sol_agencies.083'); ?></h3><p><?php echo t_html('sol_agencies.084'); ?></p></li>
                <li><h3><?php echo t_html('sol_agencies.085'); ?></h3><p><?php echo t_html('sol_agencies.086'); ?></p></li>
                <li><h3><?php echo t_html('sol_agencies.087'); ?></h3><p><?php echo t_html('sol_agencies.088'); ?></p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-own">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_agencies.089'); ?></div>
                <h2 id="sol-own"><?php echo t_html('sol_agencies.090'); ?></h2>
            </div>
            <div class="sol-trio">
                <div><h3><?php echo t_html('sol_agencies.091'); ?></h3><p><?php echo t_html('sol_agencies.092'); ?></p><?php echo $sol_link('insurance-customization', 'Explore customisation'); ?></div>
                <div><h3><?php echo t_html('sol_agencies.093'); ?></h3><p><?php echo t_html('sol_agencies.094'); ?></p><?php echo $sol_link('happy-clients', 'See agencies using Insuraa'); ?></div>
                <div><h3><?php echo t_html('sol_agencies.095'); ?></h3><p><?php echo t_html('sol_agencies.096'); ?></p><?php echo $sol_link('book-demo', 'Ask for a walkthrough'); ?></div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-commission-management-software', t_raw('sol_agencies.097'), t_raw('sol_agencies.098')],
        ['insurance-crm-software', t_raw('sol_agencies.099'), t_raw('sol_agencies.100')],
        ['insurance-renewal-management-software', t_raw('sol_agencies.101'), t_raw('sol_agencies.102')],
        ['data-security-policy', t_raw('sol_agencies.103'), t_raw('sol_agencies.104')],
    ]); ?>
</main>
<script>
(function(){
    var wrap = document.getElementById('mock-tasks-wrap');
    if (!wrap) return;
    var tabs = wrap.querySelectorAll('[data-task-filter]');
    var rows = wrap.querySelectorAll('tbody tr[data-status]');
    tabs.forEach(function(btn){
        btn.addEventListener('click', function(){
            var f = btn.getAttribute('data-task-filter');
            tabs.forEach(function(b){ b.classList.toggle('is-active', b === btn); });
            rows.forEach(function(r){
                r.style.display = (f === 'all' || r.getAttribute('data-status') === f) ? '' : 'none';
            });
        });
    });
})();
</script>
