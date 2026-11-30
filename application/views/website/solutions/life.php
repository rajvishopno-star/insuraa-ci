<?php
/** Solutions > Life & LIC agents (/life-insurance-crm-software) */
include __DIR__ . '/_kit.php';
$inst = [['Mar 2026', 'paid'], ['Jun 2026', 'paid'], ['Sep 2026', 'paid'], ['Dec 2026', 'paid'], ['Mar 2027', 'due'], ['Jun 2027', 'next'], ['Sep 2027', 'next'], ['Dec 2027', 'next']];
$names = ['paid' => 'Paid', 'due' => 'Pending', 'next' => 'Unpaid'];
?>
<main class="sol sol-life" id="main-content">

    <section class="sol-hero sol-hero--stack" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs('Life & LIC agents'); ?>
            <div class="sol-hero-row">
                <h1 id="sol-title">Life Insurance CRM for LIC and Life Insurance Agents</h1>
                <div>
                    <p class="sol-lede">A life policy can run for decades, with a premium due again and again. Insuraa keeps each installment, rider and document with the customer it belongs to.</p>
                    <?php echo $sol_actions(); ?>
                </div>
            </div>
            <figure>
                <div class="sol-panel">
                    <div class="sol-panel-head"><b>Life policy DEMO-1090 · Nila Demo</b><span class="sol-sample">Sample data</span></div>
                    <dl class="sol-tiles"><div><dt>Total installments</dt><dd>8</dd></div><div><dt>Paid</dt><dd>4</dd></div><div><dt>Unpaid</dt><dd>4</dd></div><div><dt>Active riders</dt><dd>2</dd></div></dl>
                    <ol class="sol-inst">
                        <?php foreach ($inst as $i): ?><li class="is-<?php echo $h($i[1]); ?>"><b><?php echo $h($i[0]); ?></b><span><?php echo $h($names[$i[1]]); ?></span></li><?php endforeach; ?>
                    </ol>
                </div>
                <figcaption>Illustrative quarterly policy with sample data. Reference month: March 2027.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-what">What is a life insurance CRM?</h2>
            <div><p class="sol-answer-text">A life insurance CRM keeps an agent’s customers, life policies and premium due dates together over the whole policy term. Insuraa is made for life insurance agents in India, including LIC agents, and shows paid and unpaid installments, riders, policy dates and documents for each policy.</p></div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-record">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-record">A long policy needs a complete record</h2><p>Years later, the customer will ask a simple question. The answer should not depend on your memory.</p><?php echo $sol_link('insurance-policy-management', 'Explore policy management'); ?></div>
            <dl class="sol-defs">
                <div><dt>Policy dates</dt><dd>Start date, premium end date and term end date.</dd></div>
                <div><dt>People</dt><dd>The customer, the policy holder and linked family details.</dd></div>
                <div><dt>Cover</dt><dd>Sum insured, with riders and additional benefits listed.</dd></div>
                <div><dt>Documents</dt><dd>The policy file, stored with the policy.</dd></div>
                <div><dt>Your team</dt><dd>The agent and sub-agent on the policy.</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-due">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-due">From due date to paid</h2><p>The same short routine, every time a premium comes round.</p></div>
            <ol class="sol-path">
                <li><h3>See what is pending</h3><p>The dashboard lists pending life payments by date, customer and amount.</p></li>
                <li><h3>Look further ahead</h3><p>The upcoming installments report shows premiums that are falling due.</p></li>
                <li><h3>Remind</h3><p>Use the life installment template once the WhatsApp API is connected.</p></li>
                <li><h3>Check progress</h3><p>Paid and unpaid counts stay visible on the policy.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-relation">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-relation">Stay in touch between premiums</h2><p>Life insurance depends on trust. A good record gives you better reasons to call than “your payment is due”.</p></div>
            <div class="sol-trio">
                <div><h3>Birthdays and anniversaries</h3><p>Both appear on the dashboard calendar, with editable WhatsApp greetings.</p></div>
                <div><h3>Family conversations</h3><p>Family details sit with the customer, so you know who else is in the household.</p></div>
                <div><h3>A customer app</h3><p>Customers can see policies, documents and upcoming installments on their phone.</p></div>
            </div>
            <p class="sol-aside">Insuraa is independent software. It is not affiliated with or endorsed by Life Insurance Corporation of India or any other insurer. LIC is named only to describe the agents who can use it.</p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agent-software', 'Independent agents', 'Run your own book from the office or your phone.'],
        ['insurance-renewal-management-software', 'Renewals & retention', 'Due dates across every line you sell.'],
        ['health-insurance-crm-software', 'Health insurance', 'For agents who also look after health cover.'],
        ['insurance-whatsapp-automation', 'WhatsApp automation', 'Templates for installments and greetings.'],
    ]); ?>
</main>
