<?php
/** Solutions hub (/solutions). Cards come from the same list as the menu. */
include __DIR__ . '/_kit.php';
include dirname(__DIR__) . '/_nav_items.php';
$loss = [
    'insurance-agent-software' => 'Your client list lives in a diary, a spreadsheet and your phone.',
    'insurance-agency-management-software' => 'Several people share customers, and the owner cannot see who is doing what.',
    'life-insurance-crm-software' => 'Installments come round for years and every one needs attention.',
    'health-insurance-crm-software' => 'Families call when they need a document or an answer quickly.',
    'motor-insurance-crm-software' => 'Policies end, and the customer can renew anywhere.',
    'general-insurance-agency-software' => 'One business client holds many policies with different end dates.',
    'insurance-crm-software' => 'Enquiries get lost in chats and nobody owns the next step.',
    'insurance-renewal-management-software' => 'You find out about a renewal after it has passed.',
    'insurance-commission-management-software' => 'Month-end means rebuilding the same commission sheet.',
];
$intro = ['By business' => 'Start here to see how Insuraa fits the way you are organised.', 'By insurance line' => 'Start here if one line makes up most of your work.', 'By goal' => 'Start here if you already know the problem you want to fix.'];
$fit = [
    ['An agent working alone', 'insurance-agent-software', 'Independent agents'],
    ['An agency with staff, agents or sub-agents', 'insurance-agency-management-software', 'Agencies & sub-agents'],
    ['An IMF or broking firm organising a team', 'insurance-agency-management-software', 'Agencies & sub-agents'],
    ['Mostly selling LIC or private life policies', 'life-insurance-crm-software', 'Life & LIC agents'],
    ['Mostly selling car and two-wheeler policies', 'motor-insurance-crm-software', 'Motor insurance'],
    ['Serving business clients with several covers', 'general-insurance-agency-software', 'General & commercial'],
];
?>
<main class="sol sol-hub" id="main-content">

    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <nav class="sol-crumbs" aria-label="Breadcrumb"><ol><li><a href="<?php echo base_url(); ?>">Home</a></li><li aria-current="page">Solutions</li></ol></nav>
            <div class="sol-hub-intro">
                <h1 id="sol-title">Find the Insuraa setup for the way you sell insurance</h1>
                <p class="sol-lede">The same platform looks different to a solo life agent and to an agency with a network of sub-agents. Choose your business, your line or your goal.</p>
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
                        <li><a href="<?php echo base_url($item[0]); ?>"><span class="sol-hub-ico" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $item[3]; ?></svg></span><span><b><?php echo $h($item[1]); ?></b><span><?php echo $h($loss[$item[0]]); ?></span></span><?php echo $arrow; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-fit">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-fit">Which page should I read first?</h2><p>Find the description closest to you, then follow one goal that matters this month.</p></div>
            <table class="sol-table">
                <caption class="sol-sr">Recommended starting page by type of insurance business</caption>
                <thead><tr><th scope="col">I am</th><th scope="col">Start with</th></tr></thead>
                <tbody><?php foreach ($fit as $f): ?><tr><th scope="row"><?php echo $h($f[0]); ?></th><td><a class="sol-inline" href="<?php echo base_url($f[1]); ?>"><?php echo $h($f[2]); ?></a></td></tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-who">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-who">Who is Insuraa for?</h2>
            <div>
                <p class="sol-answer-text">Insuraa is insurance management software for insurance agents, sub-agents and agencies in India, built by Digitalks Techno LLP in Surat. Advisors and wealth teams that look after insurance customers can use it too.</p>
                <p>It is made for people who sell and service insurance, rather than for customers who want to compare and buy a policy.</p>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-same">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-same">One platform underneath</h2><p>Whichever page you start from, these are the parts you will meet.</p></div>
            <div class="sol-context">
                <div><h3>Web platform</h3><p>Customers, policies, renewals, team and reports.</p></div>
                <div><h3>Agent app</h3><p>For agents, on Android and iOS.</p></div>
                <div><h3>Customer app</h3><p>Policies and documents for your customers.</p></div>
                <div><h3>AI and WhatsApp</h3><p>Policy extraction you can check, and messages through the WhatsApp API.</p></div>
            </div>
            <div class="sol-actions"><?php echo $sol_link('features', 'Explore all features', 'sol-link--light'); ?></div>
        </div>
    </section>
</main>
