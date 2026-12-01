<?php
/** Solutions > Agencies & sub-agents (/insurance-agency-management-software) */
include __DIR__ . '/_kit.php';

/* Example set-up only. Roles and rights follow the live role-permission page. */
$matrix = [
    ['Admin', 'Full control', [1, 1, 1, 1]],
    ['Staff', 'Assigned operations', [1, 1, 1, 0]],
    ['Agent', 'Customer and policy access', [1, 1, 0, 0]],
    ['Sub-agent', 'Controlled access', [1, 0, 0, 0]],
];
$tasks = [
    ['Agent A', 'Asha Demo', 'Call about health renewal', 'High', 'Pending'],
    ['Staff B', 'Sample Traders', 'Collect fire policy papers', 'Medium', 'Pending'],
    ['Agent C', 'Rohan Demo', 'Send motor quotation', 'Medium', 'Done'],
];
?>
<main class="sol sol-v2 sol-agencies" id="main-content">

    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Agencies & sub-agents'); ?>
                <div class="sol-v2-eyebrow">Team &amp; access control</div>
                <h1 id="sol-title">Insurance <b>Agency Management</b> Software</h1>
                <p class="sol-lede">When customers are shared between staff, agents and sub-agents, the owner needs two things: a clear view of the business, and control over who can change it.</p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="Agency highlights">
                    <span class="sol-v2-chip">Role-based permissions</span>
                    <span class="sol-v2-chip">Agent &amp; sub-agent tree</span>
                    <span class="sol-v2-chip">Task ownership</span>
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
                        <caption class="sol-sr">Example of role permissions in an agency</caption>
                        <thead><tr><th scope="col">Role</th><th scope="col">View</th><th scope="col">Create</th><th scope="col">Edit</th><th scope="col">Manage</th></tr></thead>
                        <tbody>
                            <?php foreach ($matrix as $m): ?>
                                <tr><th scope="row"><?php echo $h($m[0]); ?><small><?php echo $h($m[1]); ?></small></th><?php foreach ($m[2] as $on): ?><td class="<?php echo $on ? 'is-yes' : 'is-no'; ?>"><span class="sol-sr"><?php echo $on ? 'Yes' : 'No'; ?></span></td><?php endforeach; ?></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <figcaption>An example set-up. You choose the permissions for each role.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section sol-answer" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is <b>insurance agency management</b> software?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">Insurance agency management software brings an agency’s customers, policies, renewals, agents and commission into one system. Insuraa is made for insurance agencies in India that work with staff, agents and sub-agents across Life and General insurance, and adds role-based permissions so each person’s access matches their job.</p>
                    <p>Insurance marketing firms and broking firms can use it to organise the same work. Regulatory filing and broker compliance are not part of the features described here.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-team">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Network hierarchy</div>
                <h2 id="sol-team">Your network, the way it is <b>actually structured</b></h2>
                <p>Add agents and sub-agents, and link customers to the people who look after them.</p>
            </div>
            <div class="sol-tree">
                <div class="sol-tree-root"><b>Agency owner</b><span>Sees the dashboard, reports and team</span></div>
                <ul>
                    <li><b>Staff</b><span>Handle the operations you assign, from adding policies to follow-ups.</span></li>
                    <li><b>Agents</b><span>Work with their customers on the web or the Insuraa Agent app.</span></li>
                    <li><b>Sub-agents</b><span>Linked to an agent on customer and policy records, with controlled access.</span></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-work">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Team accountability</div>
                <h2 id="sol-work">Work has an <b>owner, a date and a status</b></h2>
                <p>Instead of asking in a group chat who is calling which customer, open the task list.</p>
            </div>
            <figure>
                <div class="sol-panel" id="mock-tasks-wrap">
                    <div class="sol-v2-chrome">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <div class="sol-v2-tabs" role="tablist" aria-label="Filter sample tasks">
                            <button type="button" class="sol-v2-tab is-active" data-task-filter="all">All</button>
                            <button type="button" class="sol-v2-tab" data-task-filter="Pending">Pending</button>
                            <button type="button" class="sol-v2-tab" data-task-filter="Done">Done</button>
                        </div>
                        <span class="sol-sample">Sample data</span>
                    </div>
                    <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample task list, scrolls sideways on small screens">
                        <table class="sol-data" id="mock-tasks">
                            <caption class="sol-sr">Sample task list</caption>
                            <thead><tr><th scope="col">User</th><th scope="col">Customer</th><th scope="col">Task</th><th scope="col">Priority</th><th scope="col">Status</th></tr></thead>
                            <tbody><?php foreach ($tasks as $t): ?><tr data-status="<?php echo $h($t[4]); ?>"><td><b><?php echo $h($t[0]); ?></b></td><td><?php echo $h($t[1]); ?></td><td><?php echo $h($t[2]); ?></td><td><i class="sol-pill <?php echo $t[3] === 'High' ? 'is-red' : 'is-amber'; ?>"><?php echo $h($t[3]); ?></i></td><td><i class="sol-pill <?php echo $t[4] === 'Done' ? 'is-green' : 'is-amber'; ?>"><?php echo $h($t[4]); ?></i></td></tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <figcaption>Illustrative task list with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-owner">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow">Executive visibility</div>
                <h2 id="sol-owner">What the <b>owner can see</b></h2>
                <p>The dashboard gives the day’s picture. Reports explain it.</p>
                <?php echo $sol_link('insurance-reports', 'See all Insuraa reports', 'sol-link--light'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt>Policies and customers</dt><dd>Totals against the targets you set.</dd></div>
                <div><dt>Renewals</dt><dd>What is coming up, on a calendar and in lists.</dd></div>
                <div><dt>Insurers and lines</dt><dd>Business by insurance company and by insurance type.</dd></div>
                <div><dt>New and renewal business</dt><dd>Policies and premium, with Excel export.</dd></div>
                <div><dt>Agent commission</dt><dd>Commission reports for agents and sub-agents.</dd></div>
            </dl>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-setup">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Rollout plan</div>
                <h2 id="sol-setup">A sensible order for <b>setting up a team</b></h2>
            </div>
            <ol class="sol-path">
                <li><h3>Define roles</h3><p>Decide what admins, staff, agents and sub-agents may view, create, edit and manage.</p></li>
                <li><h3>Add people</h3><p>Create users, agents and sub-agents.</p></li>
                <li><h3>Bring in records</h3><p>Import from Excel, or add policies from their documents.</p></li>
                <li><h3>Share the work</h3><p>Link customers to agents, assign tasks and review the reports.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-own">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Your brand</div>
                <h2 id="sol-own">Shaped <b>around your agency</b></h2>
            </div>
            <div class="sol-trio">
                <div><h3>Customisation</h3><p>Ask for changes to workflows, reports, modules, permissions or integrations.</p><?php echo $sol_link('insurance-customization', 'Explore customisation'); ?></div>
                <div><h3>Your own app</h3><p>Client-branded apps built on Insuraa are available on Google Play.</p><?php echo $sol_link('happy-clients', 'See agencies using Insuraa'); ?></div>
                <div><h3>Your website</h3><p>Manage an agency website, including services, team and enquiries, from the dashboard.</p><?php echo $sol_link('book-demo', 'Ask for a walkthrough'); ?></div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-commission-management-software', 'Commission tracking', 'Agency, agent and sub-agent commission.'],
        ['insurance-crm-software', 'Leads & customers', 'A shared lead board and one customer record.'],
        ['insurance-renewal-management-software', 'Renewals & retention', 'What is due, and who should follow up.'],
        ['data-security-policy', 'Data security policy', 'How Insuraa describes its handling of customer data.'],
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
