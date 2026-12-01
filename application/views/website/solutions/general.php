<?php
/** Solutions > General & commercial (/general-insurance-agency-software) */
include __DIR__ . '/_kit.php';
$lines = [
    ['Fire', 'For example, a shop, office or warehouse'],
    ['Marine', 'For example, goods in transit'],
    ['Travel', 'For example, a business or family trip'],
    ['Home', 'For example, a house and its contents'],
];
?>
<main class="sol sol-v2 sol-general" id="main-content">

    <section class="sol-hero sol-hero--sand" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('General & commercial'); ?>
                <div class="sol-v2-eyebrow">Corporate &amp; multi-line accounts</div>
                <h1 id="sol-title">General Insurance <b>Agency Software</b></h1>
                <p class="sol-lede">A business client rarely has one policy. There may be fire for the shop, marine for the goods and travel for the owner, each ending on a different day. Insuraa puts them under one client.</p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="Supported lines">
                    <span class="sol-v2-chip">Fire &amp; Marine</span>
                    <span class="sol-v2-chip">Travel &amp; Home</span>
                    <span class="sol-v2-chip">Individual &amp; Corporate clients</span>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-client" role="img" aria-label="Illustration of a corporate client with sample data, holding fire, marine, motor and travel policies with different end dates.">
                    <div aria-hidden="true">
                        <div class="sol-v2-chrome">
                            <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                            <b>Sample Traders · Corporate</b>
                            <span class="sol-sample">Sample data</span>
                        </div>
                        <p><b>Fire</b><span>DEMO-1103</span><i class="sol-pill is-red">17 Mar 2027</i></p>
                        <p><b>Marine</b><span>DEMO-1131</span><i class="sol-pill is-amber">22 Mar 2027</i></p>
                        <p><b>Motor</b><span>DEMO-1146</span><i class="sol-pill is-blue">9 Jun 2027</i></p>
                        <p><b>Travel</b><span>DEMO-1158</span><i class="sol-pill is-blue">2 Jul 2027</i></p>
                    </div>
                </div>
                <figcaption>Illustrative client with sample data. Reference day: 10 March 2027.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is <b>general insurance agency</b> software?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">General insurance agency software manages non-life policies and the clients who hold them. Insuraa lets insurance agents and agencies in India keep Fire, Marine, Travel, Home, Health and Motor policies in one system, for individual and corporate clients, with documents, end dates and reports.</p>
                    <div class="sol-v2-answer-tags">
                        <span class="sol-v2-tag">Corporate Portfolios</span>
                        <span class="sol-v2-tag sol-v2-tag--mint">Insurer-wise Summaries</span>
                        <span class="sol-v2-tag">Excel Import &amp; Export</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-lines">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Uniform workspace</div>
                <h2 id="sol-lines">Four lines, <b>one way of working</b></h2>
                <p>Each line has its own list. What you keep with a policy stays familiar from one to the next.</p>
            </div>
            <div class="sol-v2-lines-card sol-scroll" tabindex="0" role="region" aria-label="Lines of business, scrolls sideways on small screens">
                <table class="sol-lines-table">
                    <caption class="sol-sr">General insurance lines and shared capabilities</caption>
                    <thead><tr><th scope="col">Line</th><th scope="col">Typical use</th><th scope="col">Policy record</th><th scope="col">Documents</th><th scope="col">End date</th><th scope="col">Reports</th></tr></thead>
                    <tbody><?php foreach ($lines as $l): ?><tr><th scope="row"><?php echo $h($l[0]); ?></th><td><?php echo $h($l[1]); ?></td><td>Yes</td><td>Yes</td><td>Yes</td><td>Yes</td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-client">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">Account view</div>
                <h2 id="sol-client">Think in clients, <b>not in policies</b></h2>
                <p>The useful question is “what does this client hold, and what ends next?”</p>
                <?php echo $sol_link('insurance-crm-software', 'See the customer record'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt>Client type</dt><dd>Mark a customer as individual or corporate.</dd></div>
                <div><dt>Portfolio</dt><dd>Open the client portfolio and policy history from one record.</dd></div>
                <div><dt>Calendar</dt><dd>See the client’s premium calendar.</dd></div>
                <div><dt>Documents</dt><dd>Keep policy files with the client instead of in separate inboxes.</dd></div>
                <div><dt>Excel</dt><dd>Import and export customer, policy and report data.</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-insurers">
        <div class="sol-wrap">
            <div class="sol-v2-card">
                <div class="sol-head" style="margin-bottom:24px;">
                    <div class="sol-v2-eyebrow">Business registers</div>
                    <h2 id="sol-insurers">See your business <b>by insurer</b></h2>
                    <p>An agency that places business with several insurers needs one summary. The business summary register brings the figures together for the dates you choose.</p>
                </div>
                <ul class="sol-list sol-list--cols">
                    <li>Number of policies, new and renewed</li>
                    <li>Basic or OD premium and TP premium</li>
                    <li>GST and gross premium</li>
                    <li>Totals by insurance company</li>
                    <li>Business by insurance type on the dashboard</li>
                    <li>Export to Excel</li>
                </ul>
                <?php echo $sol_link('insurance-reports', 'See all Insuraa reports'); ?>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-deeper">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Dedicated guides</div>
                <h2 id="sol-deeper">Health and Motor have <b>their own pages</b></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9-9.5C1.5 7.5 4.5 4 8.5 4c2.1 0 3.5 1.2 3.5 1.2S13.4 4 15.5 4C19.5 4 22.5 7.5 21 11.5c-2 5-9 9.5-9 9.5z"/></svg></div>
                    <h3 style="margin-top:16px;">Health insurance</h3>
                    <p>Families, plan types, quotations and claim status.</p>
                    <?php echo $sol_link('health-insurance-crm-software', 'Insuraa for health insurance'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="7" rx="2"/><path d="M5 11l2-5h10l2 5"/></svg></div>
                    <h3 style="margin-top:16px;">Motor insurance</h3>
                    <p>Vehicles, NCB, document dates and expiry.</p>
                    <?php echo $sol_link('motor-insurance-crm-software', 'Insuraa for motor insurance'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agency-management-software', 'Agencies & sub-agents', 'For teams that serve business clients together.'],
        ['insurance-renewal-management-software', 'Renewals & retention', 'Every end date in one set of lists.'],
        ['insurance-commission-management-software', 'Commission tracking', 'Expected and received, across insurers.'],
        ['insurance-policy-management', 'Policy management', 'How policies are stored in Insuraa.'],
    ]); ?>
</main>
