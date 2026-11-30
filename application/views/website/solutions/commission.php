<?php
/** Solutions > Commission tracking (/insurance-commission-management-software). All amounts are sample data, not Insuraa prices. */
include __DIR__ . '/_kit.php';

$ledger = [
    ['Health', 'DEMO-1042', 'Agent A', '3,000', '1,200', 'Done'],
    ['Motor', 'DEMO-1077', 'Agent B', '1,400', '560', 'Pending'],
    ['Life', 'DEMO-1090', 'Agent A', '6,000', '2,400', 'Pending'],
    ['Fire', 'DEMO-1103', 'Agent C', '1,600', '640', 'Done'],
];
$income = [['Health', 'DEMO-1042', '3,000', '3,000', '0'], ['Life', 'DEMO-1090', '6,000', '5,400', '600'], ['Motor', 'DEMO-1077', '1,400', '0', '1,400']];
?>
<main class="sol sol-commission" id="main-content">

    <section class="sol-hero sol-hero--navy" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs('Commission tracking'); ?>
            <div class="sol-hero-row">
                <h1 id="sol-title">Insurance Commission Management Software</h1>
                <div>
                    <p class="sol-lede">Know what each policy should earn, what has arrived and what belongs to your agents, without rebuilding the sheet every month-end.</p>
                    <div class="sol-actions"><a class="sol-btn sol-btn--light" href="<?php echo base_url('book-demo'); ?>">Book a free demo <?php echo $arrow; ?></a><?php echo $sol_link('features', 'Explore Insuraa', 'sol-link--light'); ?></div>
                </div>
            </div>
            <figure>
                <div class="sol-panel" id="mock-commission">
                    <div class="sol-panel-head"><b>Agent commission report</b><span class="sol-sample">Sample data</span></div>
                    <div class="sol-filters" aria-hidden="true"><span>Insurance type</span><span>Agent</span><span>Status</span><b>Generate PDF</b></div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample commission report, scrolls sideways on small screens">
                        <table class="sol-data sol-data--num">
                            <caption class="sol-sr">Sample agent commission report. Amounts in rupees.</caption>
                            <thead><tr><th scope="col">Policy</th><th scope="col">Policy number</th><th scope="col">Agent</th><th scope="col">Company commission (₹)</th><th scope="col">Agent commission (₹)</th><th scope="col">Status</th></tr></thead>
                            <tbody><?php foreach ($ledger as $r): ?><tr><?php foreach ($r as $k => $v): ?><td><?php echo $k === 5 ? '<i class="sol-pill ' . ($v === 'Done' ? 'is-green' : 'is-amber') . '">' . $h($v) . '</i>' : $h($v); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption>Illustrative report. Agents, policies and amounts are sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-what">What is insurance commission management software?</h2>
            <div><p class="sol-answer-text">Insurance commission management software records the commission linked to each policy and shows how it divides between an agency and its agents. Insuraa helps insurance agencies in India record, track and report commission for agents and sub-agents, and compare the income they expect with the income they receive.</p></div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-gap">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-gap">Find the gap between expected and received</h2><p>Insurance income has three figures in Insuraa. The third one tells you where to look.</p></div>
            <div class="sol-equation" role="group" aria-label="Expected minus received equals the difference">
                <div><span>Expected</span><p>The income you expect from a policy.</p></div>
                <i aria-hidden="true">−</i>
                <div><span>Received</span><p>The amount recorded as received, with the bank and date.</p></div>
                <i aria-hidden="true">=</i>
                <div><span>Difference</span><p>What still needs a question or a correction.</p></div>
            </div>
            <figure>
                <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample income list, scrolls sideways on small screens">
                    <table class="sol-data sol-data--num" id="mock-income">
                        <caption class="sol-sr">Sample insurance income list. Amounts in rupees.</caption>
                        <thead><tr><th scope="col">Policy</th><th scope="col">Policy number</th><th scope="col">Expected (₹)</th><th scope="col">Received (₹)</th><th scope="col">Difference (₹)</th></tr></thead>
                        <tbody><?php foreach ($income as $r): ?><tr><?php foreach ($r as $k => $v): ?><td<?php echo $k === 4 && $v !== '0' ? ' class="is-red"' : ''; ?>><?php echo $h($v); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                    </table>
                </div>
                <figcaption>Illustrative income list with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-example">
        <div class="sol-wrap sol-split">
            <div>
                <h2 id="sol-example">A worked example</h2>
                <p>Suppose an agency earns ₹6,000 commission on one policy and has agreed to share 40% with the agent who brought it in. These figures are invented; your rates come from your own agreements.</p>
                <p class="sol-fine">The arithmetic only explains the split. Set up and confirm your own commission values in Insuraa.</p>
            </div>
            <dl class="sol-sum">
                <div><dt>Commission on the policy</dt><dd>₹6,000</dd></div>
                <div><dt>Agent’s share, 40% of ₹6,000</dt><dd>− ₹2,400</dd></div>
                <div class="is-total"><dt>Stays with the agency</dt><dd>₹3,600</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-views">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-views">Three reports, three questions</h2></div>
            <div class="sol-trio">
                <div><h3>Commission report</h3><p>What has the agency earned?</p></div>
                <div><h3>Agent commission report</h3><p>What is linked to each agent? Filter by insurance type, agent and status, then generate a PDF.</p></div>
                <div><h3>Sub-agent commission report</h3><p>What is linked to each sub-agent in the network?</p></div>
            </div>
            <?php echo $sol_link('insurance-reports', 'See all Insuraa reports'); ?>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-month">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-month">A calmer month-end</h2><p>A suggested routine for closing the month. Adjust it to your insurers and your agreements.</p></div>
            <ol class="sol-steps">
                <li><h3>Record income as it arrives</h3><p>Enter the received amount, bank and date against the policy.</p></li>
                <li><h3>Review the differences</h3><p>Look at the policies where expected and received do not match.</p></li>
                <li><h3>Check pending agent entries</h3><p>Filter the agent report by status and confirm each line.</p></li>
                <li><h3>Share the report</h3><p>Generate a PDF for the conversation with your agent.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-limits">
        <div class="sol-wrap sol-split sol-split--top">
            <div><h2 id="sol-limits">What to track here, and what to keep elsewhere</h2><p>Commission affects people’s income, so the limits should be clear.</p></div>
            <div class="sol-duo sol-duo--tight">
                <div><h3>Track in Insuraa</h3><ul class="sol-list"><li>Commission records by policy</li><li>Agent and sub-agent reports</li><li>Expected, received and difference</li><li>Income and expense records</li></ul></div>
                <div><h3>Keep in your own process</h3><ul class="sol-list sol-list--plain"><li>Setting insurer commission rates</li><li>Paying agents or moving money</li><li>Tax advice, TDS and filings</li></ul></div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agency-management-software', 'Agencies & sub-agents', 'The team and permissions behind each report.'],
        ['insurance-agent', 'Agent app', 'Agents can check commission on Android and iOS.'],
        ['insurance-agent-software', 'Independent agents', 'For advisors running their own book.'],
        ['insurance-renewal-management-software', 'Renewals & retention', 'Keep the policies that commission depends on.'],
    ]); ?>
</main>
