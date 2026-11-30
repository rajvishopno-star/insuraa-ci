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
$tasks = [['Agent A', 'Asha Demo', 'Call about health renewal', 'High', 'Pending'], ['Staff B', 'Sample Traders', 'Collect fire policy papers', 'Medium', 'Pending'], ['Agent C', 'Rohan Demo', 'Send motor quotation', 'Medium', 'Done']];
?>
<main class="sol sol-agencies" id="main-content">

    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Agencies & sub-agents'); ?>
                <h1 id="sol-title">Insurance Agency Management Software</h1>
                <p class="sol-lede">When customers are shared between staff, agents and sub-agents, the owner needs two things: a clear view of the business, and control over who can change it.</p>
                <?php echo $sol_actions(); ?>
            </div>
            <figure>
                <div class="sol-panel" id="mock-permissions">
                    <div class="sol-panel-head"><b>Roles and permissions</b><span class="sol-sample">Example</span></div>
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
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-what">What is insurance agency management software?</h2>
            <div>
                <p class="sol-answer-text">Insurance agency management software brings an agency’s customers, policies, renewals, agents and commission into one system. Insuraa is made for insurance agencies in India that work with staff, agents and sub-agents across Life and General insurance, and adds role-based permissions so each person’s access matches their job.</p>
                <p>Insurance marketing firms and broking firms can use it to organise the same work. Regulatory filing and broker compliance are not part of the features described here.</p>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-team">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-team">Your network, the way it is actually structured</h2><p>Add agents and sub-agents, and link customers to the people who look after them.</p></div>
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
            <div class="sol-head"><h2 id="sol-work">Work has an owner, a date and a status</h2><p>Instead of asking in a group chat who is calling which customer, open the task list.</p></div>
            <figure>
                <div class="sol-scroll" tabindex="0" role="region" aria-label="Sample task list, scrolls sideways on small screens">
                    <table class="sol-data" id="mock-tasks">
                        <caption class="sol-sr">Sample task list</caption>
                        <thead><tr><th scope="col">User</th><th scope="col">Customer</th><th scope="col">Task</th><th scope="col">Priority</th><th scope="col">Status</th></tr></thead>
                        <tbody><?php foreach ($tasks as $t): ?><tr><td><?php echo $h($t[0]); ?></td><td><?php echo $h($t[1]); ?></td><td><?php echo $h($t[2]); ?></td><td><i class="sol-pill <?php echo $t[3] === 'High' ? 'is-red' : 'is-amber'; ?>"><?php echo $h($t[3]); ?></i></td><td><?php echo $h($t[4]); ?></td></tr><?php endforeach; ?></tbody>
                    </table>
                </div>
                <figcaption>Illustrative task list with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-owner">
        <div class="sol-wrap sol-split sol-split--top">
            <div><h2 id="sol-owner">What the owner can see</h2><p>The dashboard gives the day’s picture. Reports explain it.</p><?php echo $sol_link('insurance-reports', 'See all Insuraa reports', 'sol-link--light'); ?></div>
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
            <div class="sol-head"><h2 id="sol-setup">A sensible order for setting up a team</h2></div>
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
            <div class="sol-head"><h2 id="sol-own">Shaped around your agency</h2></div>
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
