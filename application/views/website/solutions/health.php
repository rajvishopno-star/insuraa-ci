<?php
/** Solutions > Health insurance (/health-insurance-crm-software) */
include __DIR__ . '/_kit.php';
$rows = [
    ['Asha Demo', 'Fresh', '10,00,000', '12 Mar 2027', 'Active'],
    ['Kabir Demo', 'Port', '5,00,000', '24 Mar 2027', 'Active'],
    ['Tara Demo', 'Renewal', '5,00,000', '2 Apr 2027', 'Active'],
    ['Arun Demo', 'Fresh', '3,00,000', '28 Feb 2027', 'Lapsed'],
];
?>
<main class="sol sol-v2 sol-health" id="main-content">

    <section class="sol-hero sol-hero--mint" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Health insurance'); ?>
                <div class="sol-v2-eyebrow">Family floaters &amp; claims</div>
                <h1 id="sol-title">Health Insurance CRM for <b>Agents and Agencies</b></h1>
                <p class="sol-lede">One policy, several family members, and a call that usually comes when someone needs an answer quickly. Keep the household, the documents and the renewal date together.</p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="Health policy capabilities">
                    <span class="sol-v2-chip">Fresh, Port &amp; Renewal lists</span>
                    <span class="sol-v2-chip">Family floater records</span>
                    <span class="sol-v2-chip">Claim reference tracking</span>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-family" role="img" aria-label="Illustration of a family health policy with sample data: one policy, four family members, a policy document and a claim entry.">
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
                <figcaption>Illustrative household view with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is a <b>health insurance CRM</b>?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">A health insurance CRM helps an agent manage health policies, the families they cover, their documents and their yearly renewals. Insuraa gives insurance agents and agencies in India a health policy list, family details, health quotations, renewal lists and a place to track claim status.</p>
                    <div class="sol-v2-answer-tags">
                        <span class="sol-v2-tag sol-v2-tag--mint">Family Quotations</span>
                        <span class="sol-v2-tag">Policy Documents</span>
                        <span class="sol-v2-tag">Yearly Renewal Lists</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-list">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Plan visibility</div>
                <h2 id="sol-list">Fresh, ported or renewed: <b>see it on the list</b></h2>
                <p>The health list shows the plan type, cover, dates and status, so you can tell one conversation from another before you call.</p>
            </div>
            <figure>
                <div class="sol-panel" id="mock-health-wrap">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <div class="sol-v2-tabs" role="tablist" aria-label="Filter sample health plans">
                            <button type="button" class="sol-v2-tab is-active" data-plan-filter="all">All</button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Fresh">Fresh</button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Port">Port</button>
                            <button type="button" class="sol-v2-tab" data-plan-filter="Renewal">Renewal</button>
                        </div>
                        <span class="sol-sample">Sample data</span>
                    </div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample health policy list, scrolls sideways on small screens">
                        <table class="sol-data">
                            <caption class="sol-sr">Sample health policy list</caption>
                            <thead><tr><th scope="col">Customer</th><th scope="col">Plan type</th><th scope="col">Sum assured (₹)</th><th scope="col">End date</th><th scope="col">Status</th></tr></thead>
                            <tbody><?php foreach ($rows as $r): ?><tr data-plan="<?php echo $h($r[1]); ?>"><td><b><?php echo $h($r[0]); ?></b></td><td><?php echo $h($r[1]); ?></td><td><?php echo $h($r[2]); ?></td><td><?php echo $h($r[3]); ?></td><td><i class="sol-pill <?php echo $r[4] === 'Lapsed' ? 'is-red' : 'is-green'; ?>"><?php echo $h($r[4]); ?></i></td></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption>Illustrative list. Names and cover amounts are sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-year">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">Annual lifecycle</div>
                <h2 id="sol-year">The health <b>policy year</b></h2>
                <p>What an agent does changes through the year. The record stays the same. Unlike one-off transactions, a health policy requires active service across quoting, onboarding, mid-year family queries, and renewal follow-ups.</p>
                <p>With Insuraa’s Health Insurance CRM, every insured family member, plan type, document, and claim note stays anchored to one timeline—so your agency answers faster and retains more policies every year.</p>
                <ul class="sol-list">
                    <li><b>Full household view.</b> Keep individual and family floater members, sum assured, and plan history together.</li>
                    <li><b>Instant document access.</b> Retrieve policy PDFs and previous endorsements during hospitalisation or support calls.</li>
                    <li><b>Structured renewal pipeline.</b> Track upcoming expiries early across Fresh, Port, and Renewal categories.</li>
                </ul>
                <?php echo $sol_link('insurance-renewal-management-software', 'See how renewals work'); ?>
            </div>
            <ol class="sol-steps">
                <li><h3>Before the sale: quote</h3><p>Prepare and compare health quotations—including individual and family floater options—and share clear plan details with prospects before they decide.</p></li>
                <li><h3>At purchase: record</h3><p>Enter the policy manually or upload the PDF so AI policy extraction fills in insurer, sum assured, dates, and member fields for you to verify.</p></li>
                <li><h3>During the year: answer</h3><p>Pull up stored policy PDFs in seconds, answer household coverage questions, and track ongoing claim statuses and admission notes for clients.</p></li>
                <li><h3>Near the end date: renew</h3><p>Prioritise outreach using due-date renewal lists, send timely WhatsApp API reminders, and update the policy status once renewed or ported.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-claim">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow">Claim reference</div>
                <h2 id="sol-claim">When a customer <b>has a claim</b></h2>
                <p>The insurer decides and settles the claim. Your job is to know where it stands and which papers exist. Insuraa gives you a place to keep that.</p>
            </div>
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
            <div class="sol-v2-card">
                <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                <h2 id="sol-app" style="margin-top:16px;">Documents in the <b>customer’s hand</b></h2>
                <p>In the customer app, a family can open its policies and documents and check renewal dates without calling you first.</p>
                <?php echo $sol_link('insurance-customer-app', 'Explore the customer app'); ?>
            </div>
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
