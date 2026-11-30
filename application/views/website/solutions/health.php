<?php
/** Solutions > Health insurance (/health-insurance-crm-software) */
include __DIR__ . '/_kit.php';
$rows = [['Asha Demo', 'Fresh', '10,00,000', '12 Mar 2027', 'Active'], ['Kabir Demo', 'Port', '5,00,000', '24 Mar 2027', 'Active'], ['Tara Demo', 'Renewal', '5,00,000', '2 Apr 2027', 'Active'], ['Arun Demo', 'Fresh', '3,00,000', '28 Feb 2027', 'Lapsed']];
?>
<main class="sol sol-health" id="main-content">

    <section class="sol-hero sol-hero--mint" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Health insurance'); ?>
                <h1 id="sol-title">Health Insurance CRM for Agents and Agencies</h1>
                <p class="sol-lede">One policy, several family members, and a call that usually comes when someone needs an answer quickly. Keep the household, the documents and the renewal date together.</p>
                <?php echo $sol_actions(); ?>
            </div>
            <figure>
                <div class="sol-panel sol-family" role="img" aria-label="Illustration of a family health policy with sample data: one policy, four family members, a policy document and a claim entry.">
                    <div aria-hidden="true">
                        <div class="sol-panel-head"><b>Demo household</b><span class="sol-sample">Sample data</span></div>
                        <div class="sol-family-policy"><b>Family floater · DEMO-1042</b><span>Ends 12 Mar 2027</span></div>
                        <ul><li><i>A</i><b>Asha Demo</b><span>Self</span></li><li><i>S</i><b>Samir Demo</b><span>Spouse</span></li><li><i>R</i><b>Riya Demo</b><span>Daughter</span></li><li><i>V</i><b>Vihaan Demo</b><span>Son</span></li></ul>
                        <p><span>Policy document</span><b>PDF</b></p><p><span>Claim</span><b>None recorded</b></p>
                    </div>
                </div>
                <figcaption>Illustrative household view with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-what">What is a health insurance CRM?</h2>
            <div><p class="sol-answer-text">A health insurance CRM helps an agent manage health policies, the families they cover, their documents and their yearly renewals. Insuraa gives insurance agents and agencies in India a health policy list, family details, health quotations, renewal lists and a place to track claim status.</p></div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-list">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-list">Fresh, ported or renewed: see it on the list</h2><p>The health list shows the plan type, cover, dates and status, so you can tell one conversation from another before you call.</p></div>
            <figure>
                <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample health policy list, scrolls sideways on small screens">
                    <table class="sol-data">
                        <caption class="sol-sr">Sample health policy list</caption>
                        <thead><tr><th scope="col">Customer</th><th scope="col">Plan type</th><th scope="col">Sum assured (₹)</th><th scope="col">End date</th><th scope="col">Status</th></tr></thead>
                        <tbody><?php foreach ($rows as $r): ?><tr><td><?php echo $h($r[0]); ?></td><td><?php echo $h($r[1]); ?></td><td><?php echo $h($r[2]); ?></td><td><?php echo $h($r[3]); ?></td><td><i class="sol-pill <?php echo $r[4] === 'Lapsed' ? 'is-red' : 'is-green'; ?>"><?php echo $h($r[4]); ?></i></td></tr><?php endforeach; ?></tbody>
                    </table>
                </div>
                <figcaption>Illustrative list. Names and cover amounts are sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-year">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-year">The health policy year</h2><p>What an agent does changes through the year. The record stays the same.</p><?php echo $sol_link('insurance-renewal-management-software', 'See how renewals work'); ?></div>
            <ol class="sol-steps">
                <li><h3>Before the sale: quote</h3><p>Prepare a health quotation, including family floater options, and share it with the customer.</p></li>
                <li><h3>At purchase: record</h3><p>Add the policy by hand, or let AI policy extraction fill in the form for you to check.</p></li>
                <li><h3>During the year: answer</h3><p>Open the policy document, and track the status of a claim for the customer.</p></li>
                <li><h3>Near the end date: renew</h3><p>Work from the renewal lists, then update the status.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-claim">
        <div class="sol-wrap sol-split sol-split--top">
            <div><h2 id="sol-claim">When a customer has a claim</h2><p>The insurer decides and settles the claim. Your job is to know where it stands and which papers exist. Insuraa gives you a place to keep that.</p></div>
            <dl class="sol-defs">
                <div><dt>Amounts</dt><dd>The claim amount and the deducted amount you record.</dd></div>
                <div><dt>Date</dt><dd>The admission date.</dd></div>
                <div><dt>Status</dt><dd>For example, intimated or in process.</dd></div>
                <div><dt>Documents</dt><dd>Claim papers kept for reference.</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-app">
        <div class="sol-wrap sol-split">
            <div><h2 id="sol-app">Documents in the customer’s hand</h2><p>In the customer app, a family can open its policies and documents and check renewal dates without calling you first.</p><?php echo $sol_link('insurance-customer-app', 'Explore the customer app'); ?></div>
            <p class="sol-aside">Insuraa organises policies and follow-ups. It does not replace advice from a licensed insurance professional, the policy wording or medical advice.</p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-crm-software', 'Leads & customers', 'From a health enquiry to a family record.'],
        ['general-insurance-agency-software', 'General & commercial', 'Fire, Marine, Travel and Home policies.'],
        ['insurance-agency-management-software', 'Agencies & sub-agents', 'Share customers with the right access.'],
        ['ai-policy-extraction', 'AI policy extraction', 'Fill in a policy from its document.'],
    ]); ?>
</main>
