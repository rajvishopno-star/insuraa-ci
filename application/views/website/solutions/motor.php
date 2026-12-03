<?php i18n_load('sol_motor'); /* text: application/language/<language>/sol_motor_lang.php */ ?>
<?php
/** Solutions > Motor insurance (/motor-insurance-crm-software) */
include __DIR__ . '/_kit.php';
?>
<main class="sol sol-v2 sol-motor" id="main-content">

    <section class="sol-hero sol-hero--navy" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs(t_raw('sol_motor.001')); ?>
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_motor.002'); ?></div>
                <h1 id="sol-title"><?php echo t_html('sol_motor.003'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_motor.004'); ?></p>
                <div class="sol-actions"><a class="sol-btn sol-btn--light" href="<?php echo lurl('book-demo'); ?>"><?php echo t_html('sol_motor.005'); ?> <?php echo $arrow; ?></a><?php echo $sol_link('features', 'Explore Insuraa', 'sol-link--light'); ?></div>
                <div class="sol-v2-chips" aria-label="<?php echo t_html('sol_motor.006'); ?>">
                    <?php echo t_html('sol_motor.007'); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-vehicle" role="img" aria-label="<?php echo t_html('sol_motor.008'); ?>">
                    <div aria-hidden="true">
                        <div class="sol-v2-chrome">
                            <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                            <b>Rohan Demo · Private car</b>
                            <span class="sol-sample">Sample data</span>
                        </div>
                        <div class="sol-plate">SAMPLE VEHICLE</div>
                        <dl><div><dt>Policy ends</dt><dd>14 Mar 2027</dd></div><div><dt>PUC valid until</dt><dd>30 Apr 2027</dd></div><div><dt>Manufacture year</dt><dd>2022</dd></div><div><dt>NCB</dt><dd>25%</dd></div></dl>
                        <p><span>OD premium</span><b>₹6,200</b></p><p><span>TP premium</span><b>₹3,400</b></p><p><span>Net premium</span><b>₹9,600</b></p>
                    </div>
                </div>
                <figcaption><?php echo t_html('sol_motor.009'); ?></figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow"><?php echo t_html('sol_motor.010'); ?></div>
                    <h2 id="sol-what"><?php echo t_html('sol_motor.011'); ?></h2>
                </div>
                <div>
                    <p class="sol-answer-text"><?php echo t_html('sol_motor.012'); ?></p>
                    <div class="sol-v2-answer-tags">
                        <?php echo t_html('sol_motor.013'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-first">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_motor.014'); ?></div>
                <h2 id="sol-first"><?php echo t_html('sol_motor.015'); ?></h2>
                <p><?php echo t_html('sol_motor.016'); ?></p>
            </div>
            <ol class="sol-track">
                <li class="is-blue"><?php echo t_html('sol_motor.017'); ?><h3><?php echo t_html('sol_motor.018'); ?></h3><p><?php echo t_html('sol_motor.019'); ?></p></li>
                <li class="is-amber"><?php echo t_html('sol_motor.020'); ?><h3><?php echo t_html('sol_motor.021'); ?></h3><p><?php echo t_html('sol_motor.022'); ?></p></li>
                <li class="is-red"><?php echo t_html('sol_motor.023'); ?><h3><?php echo t_html('sol_motor.024'); ?></h3><p><?php echo t_html('sol_motor.025'); ?></p></li>
                <li class="is-grey"><?php echo t_html('sol_motor.026'); ?><h3><?php echo t_html('sol_motor.027'); ?></h3><p><?php echo t_html('sol_motor.028'); ?></p></li>
            </ol>
            <p class="sol-aside"><?php echo t_html('sol_motor.029'); ?></p>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-fields">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_motor.030'); ?></div>
                <h2 id="sol-fields"><?php echo t_html('sol_motor.031'); ?></h2>
                <p><?php echo t_html('sol_motor.032'); ?></p>
                <p><?php echo t_html('sol_motor.033'); ?></p>
                <ul class="sol-list">
                    <li><?php echo t_html('sol_motor.034'); ?></li>
                    <li><?php echo t_html('sol_motor.035'); ?></li>
                </ul>
                <?php echo $sol_link('ai-policy-extraction', 'Add a policy from its document'); ?>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr"><?php echo t_html('sol_motor.036'); ?></caption>
                    <thead><tr><th scope="col"><?php echo t_html('sol_motor.037'); ?></th><th scope="col"><?php echo t_html('sol_motor.038'); ?></th></tr></thead>
                    <tbody>
                        <tr><th scope="row"><?php echo t_html('sol_motor.039'); ?></th><td><?php echo t_html('sol_motor.040'); ?></td></tr>
                        <tr><th scope="row"><?php echo t_html('sol_motor.041'); ?></th><td><?php echo t_html('sol_motor.042'); ?></td></tr>
                        <tr><th scope="row"><?php echo t_html('sol_motor.043'); ?></th><td><?php echo t_html('sol_motor.044'); ?></td></tr>
                        <tr><th scope="row"><?php echo t_html('sol_motor.045'); ?></th><td><?php echo t_html('sol_motor.046'); ?></td></tr>
                        <tr><th scope="row"><?php echo t_html('sol_motor.047'); ?></th><td><?php echo t_html('sol_motor.048'); ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-docs">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow"><?php echo t_html('sol_motor.049'); ?></div>
                <h2 id="sol-docs"><?php echo t_html('sol_motor.050'); ?></h2>
                <p><?php echo t_html('sol_motor.051'); ?></p>
            </div>
            <div class="sol-v2-grid-4">
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg></div>
                    <h3><?php echo t_html('sol_motor.052'); ?></h3>
                    <p><?php echo t_html('sol_motor.053'); ?></p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                    <h3><?php echo t_html('sol_motor.054'); ?></h3>
                    <p><?php echo t_html('sol_motor.055'); ?></p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                    <h3><?php echo t_html('sol_motor.056'); ?></h3>
                    <p><?php echo t_html('sol_motor.057'); ?></p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3><?php echo t_html('sol_motor.058'); ?></h3>
                    <p><?php echo t_html('sol_motor.059'); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-quote">
        <div class="sol-wrap">
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                    <h2 class="sol-h2" id="sol-quote" style="margin-top:16px;"><?php echo t_html('sol_motor.060'); ?></h2>
                    <p><?php echo t_html('sol_motor.061'); ?></p>
                    <?php echo $sol_link('insurance-crm-software', 'See leads and customers'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                    <h2 class="sol-h2" style="margin-top:16px;"><?php echo t_html('sol_motor.062'); ?></h2>
                    <p><?php echo t_html('sol_motor.063'); ?></p>
                    <?php echo $sol_link('insurance-whatsapp-automation', 'Explore WhatsApp automation'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-renewal-management-software', t_raw('sol_motor.064'), t_raw('sol_motor.065')],
        ['insurance-agent-software', t_raw('sol_motor.066'), t_raw('sol_motor.067')],
        ['general-insurance-agency-software', t_raw('sol_motor.068'), t_raw('sol_motor.069')],
        ['insurance-reports', t_raw('sol_motor.070'), t_raw('sol_motor.071')],
    ]); ?>
</main>
