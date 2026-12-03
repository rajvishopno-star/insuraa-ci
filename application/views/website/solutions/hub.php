<?php i18n_load('sol_hub'); /* text: application/language/<language>/sol_hub_lang.php */ ?>
<?php
/** Solutions hub (/solutions). Cards come from the same list as the menu. */
include __DIR__ . '/_kit.php';
include dirname(__DIR__) . '/_nav_items.php';
$loss = [
    'insurance-agent-software' => t_raw('sol_hub.001'),
    'insurance-agency-management-software' => t_raw('sol_hub.002'),
    'life-insurance-crm-software' => t_raw('sol_hub.003'),
    'health-insurance-crm-software' => t_raw('sol_hub.004'),
    'motor-insurance-crm-software' => t_raw('sol_hub.005'),
    'general-insurance-agency-software' => t_raw('sol_hub.006'),
    'insurance-crm-software' => t_raw('sol_hub.007'),
    'insurance-renewal-management-software' => t_raw('sol_hub.008'),
    'insurance-commission-management-software' => t_raw('sol_hub.009'),
];
$intro = ['By business' => t_raw('sol_hub.010'), 'By insurance line' => t_raw('sol_hub.011'), 'By goal' => t_raw('sol_hub.012')];
$fit = [
    [t_raw('sol_hub.013'), 'insurance-agent-software', t_raw('sol_hub.014')],
    [t_raw('sol_hub.015'), 'insurance-agency-management-software', t_raw('sol_hub.016')],
    [t_raw('sol_hub.017'), 'insurance-agency-management-software', t_raw('sol_hub.018')],
    [t_raw('sol_hub.019'), 'life-insurance-crm-software', t_raw('sol_hub.020')],
    [t_raw('sol_hub.021'), 'motor-insurance-crm-software', t_raw('sol_hub.022')],
    [t_raw('sol_hub.023'), 'general-insurance-agency-software', t_raw('sol_hub.024')],
];
?>
<main class="sol sol-hub" id="main-content">

    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <nav class="sol-crumbs" aria-label="<?php echo t_html('sol_hub.025'); ?>"><ol><li><a href="<?php echo lurl(''); ?>"><?php echo t_html('sol_hub.026'); ?></a></li><li aria-current="page"><?php echo t_html('sol_hub.027'); ?></li></ol></nav>
            <div class="sol-hub-intro">
                <h1 id="sol-title"><?php echo t_html('sol_hub.028'); ?></h1>
                <p class="sol-lede"><?php echo t_html('sol_hub.029'); ?></p>
                <?php echo $sol_actions(); ?>
            </div>
        </div>
    </section>

    <?php foreach ($ins_nav_solutions as $group => $items): $gid = 'sol-' . str_replace(' ', '-', strtolower($group)); ?>
        <section class="sol-section sol-hub-group" aria-labelledby="<?php echo $h($gid); ?>">
            <div class="sol-wrap sol-hub-grid">
                <div><h2 id="<?php echo $h($gid); ?>"><?php echo $h($group); ?></h2><p><?php echo $h($intro[$group]); ?></p></div>
                <ul>
                    <?php foreach ($items as $item): ?>
                        <li><a href="<?php echo lurl($item[0]); ?>"><span class="sol-hub-ico" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $item[3]; ?></svg></span><span><b><?php echo $h($item[1]); ?></b><span><?php echo $h($loss[$item[0]]); ?></span></span><?php echo $arrow; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-fit">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-fit"><?php echo t_html('sol_hub.030'); ?></h2><p><?php echo t_html('sol_hub.031'); ?></p></div>
            <table class="sol-table">
                <caption class="sol-sr"><?php echo t_html('sol_hub.032'); ?></caption>
                <thead><tr><th scope="col"><?php echo t_html('sol_hub.033'); ?></th><th scope="col"><?php echo t_html('sol_hub.034'); ?></th></tr></thead>
                <tbody><?php foreach ($fit as $f): ?><tr><th scope="row"><?php echo $h($f[0]); ?></th><td><a class="sol-inline" href="<?php echo lurl($f[1]); ?>"><?php echo $h($f[2]); ?></a></td></tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-who">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-who"><?php echo t_html('sol_hub.035'); ?></h2>
            <div>
                <p class="sol-answer-text"><?php echo t_html('sol_hub.036'); ?></p>
                <p><?php echo t_html('sol_hub.037'); ?></p>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-same">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-same"><?php echo t_html('sol_hub.038'); ?></h2><p><?php echo t_html('sol_hub.039'); ?></p></div>
            <div class="sol-context">
                <div><h3><?php echo t_html('sol_hub.040'); ?></h3><p><?php echo t_html('sol_hub.041'); ?></p></div>
                <div><h3><?php echo t_html('sol_hub.042'); ?></h3><p><?php echo t_html('sol_hub.043'); ?></p></div>
                <div><h3><?php echo t_html('sol_hub.044'); ?></h3><p><?php echo t_html('sol_hub.045'); ?></p></div>
                <div><h3><?php echo t_html('sol_hub.046'); ?></h3><p><?php echo t_html('sol_hub.047'); ?></p></div>
            </div>
            <div class="sol-actions"><?php echo $sol_link('features', 'Explore all features', 'sol-link--light'); ?></div>
        </div>
    </section>
</main>
