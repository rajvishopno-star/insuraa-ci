<?php i18n_load('sol_life'); /* text: application/language/<language>/sol_life_lang.php */ ?>
<?php
/** Solutions > Life & LIC agents (/life-insurance-crm-software) */
include __DIR__ . '/_kit.php';
$inst = [[t_raw('sol_life.001'), 'paid'], [t_raw('sol_life.002'), 'paid'], [t_raw('sol_life.003'), 'paid'], [t_raw('sol_life.004'), 'paid'], [t_raw('sol_life.005'), 'due'], [t_raw('sol_life.006'), 'next'], [t_raw('sol_life.007'), 'next'], [t_raw('sol_life.008'), 'next']];
$names = ['paid' => t_raw('sol_life.009'), 'due' => t_raw('sol_life.010'), 'next' => t_raw('sol_life.011')];
?>
<main class="sol sol-v2 sol-life" id="main-content">

    <section class="sol-hero sol-hero--stack" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs(t_raw('sol_life.012')); ?>
            <div class="sol-hero-row">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_life.013'); ?></div>
                    <h1 id="sol-title"><?php echo t_html('sol_life.014'); ?></h1>
                </div>
                <div>
                    <p class="sol-lede"><?php echo t_html('sol_life.015'); ?></p>
                    <?php echo $sol_actions(); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <?php echo t_html('sol_life.016'); ?>
                    </div>
                    <dl class="sol-tiles"><div><dt><?php echo t_html('sol_life.017'); ?></dt><dd>8</dd></div><div><dt><?php echo t_html('sol_life.018'); ?></dt><dd>4</dd></div><div><dt><?php echo t_html('sol_life.019'); ?></dt><dd>4</dd></div><div><dt><?php echo t_html('sol_life.020'); ?></dt><dd>2</dd></div></dl>
                    <ol class="sol-inst">
                        <?php foreach ($inst as $i): ?><li class="is-<?php echo $h($i[1]); ?>"><b><?php echo $h($i[0]); ?></b><span><?php echo $h($names[$i[1]]); ?></span></li><?php endforeach; ?>
                    </ol>
                </div>
                <figcaption><?php echo t_html('sol_life.021'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_life.022'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_life.023'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_life.024'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_life.025'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-record">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_life.026'); ?></div>
                <h2 id="sol-record"><?php echo t_html('sol_life.027'); ?></h2>
                <p><?php echo t_html('sol_life.028'); ?></p>
                <?php echo $sol_link('insurance-policy-management', 'Explore policy management'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt><?php echo t_html('sol_life.029'); ?></dt><dd><?php echo t_html('sol_life.030'); ?></dd></div>
                <div><dt><?php echo t_html('sol_life.031'); ?></dt><dd><?php echo t_html('sol_life.032'); ?></dd></div>
                <div><dt><?php echo t_html('sol_life.033'); ?></dt><dd><?php echo t_html('sol_life.034'); ?></dd></div>
                <div><dt><?php echo t_html('sol_life.035'); ?></dt><dd><?php echo t_html('sol_life.036'); ?></dd></div>
                <div><dt><?php echo t_html('sol_life.037'); ?></dt><dd><?php echo t_html('sol_life.038'); ?></dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-due">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_life.039'); ?></div>
                <h2 id="sol-due"><?php echo t_html('sol_life.040'); ?></h2>
                <p><?php echo t_html('sol_life.041'); ?></p>
            </div>
            <ol class="sol-path">
                <li><h3><?php echo t_html('sol_life.042'); ?></h3><p><?php echo t_html('sol_life.043'); ?></p></li>
                <li><h3><?php echo t_html('sol_life.044'); ?></h3><p><?php echo t_html('sol_life.045'); ?></p></li>
                <li><h3><?php echo t_html('sol_life.046'); ?></h3><p><?php echo t_html('sol_life.047'); ?></p></li>
                <li><h3><?php echo t_html('sol_life.048'); ?></h3><p><?php echo t_html('sol_life.049'); ?></p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-relation">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_life.050'); ?></div>
                <h2 id="sol-relation"><?php echo t_html('sol_life.051'); ?></h2>
                <p><?php echo t_html('sol_life.052'); ?></p>
            </div>
            <div class="sol-v2-grid-3">
                <article class="sol-v2-card">
                    <div class="sol-v2-ico sol-v2-ico--amber" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                    <h3><?php echo t_html('sol_life.053'); ?></h3>
                    <p><?php echo t_html('sol_life.054'); ?></p>
                </article>
                <article class="sol-v2-card">
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3><?php echo t_html('sol_life.055'); ?></h3>
                    <p><?php echo t_html('sol_life.056'); ?></p>
                </article>
                <article class="sol-v2-card">
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3><?php echo t_html('sol_life.057'); ?></h3>
                    <p><?php echo t_html('sol_life.058'); ?></p>
                </article>
            </div>
            <p class="sol-aside"><?php echo t_html('sol_life.059'); ?></p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agent-software', t_raw('sol_life.060'), t_raw('sol_life.061')],
        ['insurance-renewal-management-software', t_raw('sol_life.062'), t_raw('sol_life.063')],
        ['health-insurance-crm-software', t_raw('sol_life.064'), t_raw('sol_life.065')],
        ['insurance-whatsapp-automation', t_raw('sol_life.066'), t_raw('sol_life.067')],
    ]); ?>
</main>
