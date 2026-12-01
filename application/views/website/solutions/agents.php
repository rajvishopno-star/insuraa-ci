<?php
/** Solutions > Independent agents (/insurance-agent-software) */
include __DIR__ . '/_kit.php';

$day = [
    ['Start of day', 'Check what is due', 'Open the 0–7 day renewal list and the calendar. Birthdays, anniversaries and lead reminders are there too.', 'insurance-renewal-management-software', 'How renewal lists work'],
    ['Before a visit', 'Know the customer', 'See the policies, family details and documents you need before you reach the door.', 'insurance-crm-software', 'What the customer record holds'],
    ['During the visit', 'Answer from your phone', 'Look up a policy or its document in the Insuraa Agent app while you are with the customer.', 'insurance-agent', 'Explore the agent app'],
    ['Back at your desk', 'Add the new policy', 'Upload the document. AI policy extraction fills in the details, and you check them before saving.', 'ai-policy-extraction', 'How policy extraction works'],
    ['End of day', 'Set tomorrow’s next steps', 'Move each lead to its next stage and note the follow-ups you promised.', '', ''],
];

$swap = [
    ['A due date written in a diary', 'A renewal list sorted by how soon it is due'],
    ['Policy PDFs in email and chat', 'Documents stored with the customer and policy'],
    ['Typing each policy into a sheet', 'A form filled from the document for you to check'],
    ['Remembering who to call back', 'Follow-ups, tasks and lead stages'],
    ['Sending the same copy again', 'A customer app where clients can open their documents'],
];

$lines_grid = [
    ['life-insurance-crm-software', 'Life', 'Installments, paid and unpaid, with riders and policy history.', 'sol-v2-ico--violet'],
    ['health-insurance-crm-software', 'Health', 'Sum assured, premium, dates and whether a policy is fresh, ported or a renewal.', 'sol-v2-ico--mint'],
    ['motor-insurance-crm-software', 'Motor', 'Vehicle details, NCB, premium and vehicle document dates.', 'sol-v2-ico'],
    ['general-insurance-agency-software', 'General', 'Fire, Marine, Travel and Home policies.', 'sol-v2-ico--amber'],
];
?>
<main class="sol sol-v2 sol-agents" id="main-content">

    <section class="sol-hero sol-hero--sand" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--phone">
            <div>
                <?php echo $sol_crumbs('Independent agents'); ?>
                <div class="sol-v2-eyebrow">For independent advisors</div>
                <h1 id="sol-title">Insurance Agent Software for <b>Independent Agents and Advisors</b></h1>
                <p class="sol-lede">You are the salesperson, the service desk and the renewal reminder. Insuraa keeps your clients, policies and dates in one place, at your desk and on your phone.</p>
                <?php echo $sol_actions(); ?>
                <div class="sol-v2-chips" aria-label="Included lines and platforms">
                    <span class="sol-v2-chip">Web + Android &amp; iOS apps</span>
                    <span class="sol-v2-chip">Life &amp; General insurance</span>
                    <span class="sol-v2-chip">AI policy extraction</span>
                </div>
                <p class="sol-lines">For independent agents, advisors and POSPs selling Life or General insurance.</p>
            </div>
            <figure class="sol-phone-wrap">
                <div class="sol-phone" id="mock-agent-app" role="img" aria-label="Illustration of the Insuraa agent app dashboard with sample data: policy, renewal, customer and lead totals, and a calendar of events.">
                    <div class="sol-phone-screen" aria-hidden="true">
                        <div class="sol-phone-bar"><img src="<?php echo base_url('assets/insuraa.png'); ?>" alt="" width="84" height="24"><span class="sol-sample">Sample</span></div>
                        <div class="sol-phone-kpis"><div><small>Policies</small><b>126</b></div><div><small>Renewals</small><b>9</b></div><div><small>Customers</small><b>74</b></div><div><small>Leads</small><b>18</b></div></div>
                        <div class="sol-phone-card">
                            <b>Thursday, 11 March</b>
                            <p><i class="is-amber"></i>Birthday<span>Kabir Demo</span></p>
                            <p><i class="is-blue"></i>Lead reminder<span>Nila Demo</span></p>
                            <p><i class="is-red"></i>Renewal<span>Asha Demo</span></p>
                            <p><i class="is-violet"></i>Vehicle PUC<span>Rohan Demo</span></p>
                        </div>
                        <div class="sol-phone-nav"><span class="is-on">Dashboard</span><span>CRM</span><span>Customer</span><span>Insurance</span></div>
                    </div>
                </div>
                <figcaption>Illustrative agent app screen with sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What does <b>insurance agent software</b> do?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">Insurance agent software keeps an agent’s clients, policies, documents, renewal dates and follow-ups together. Insuraa is made for insurance agents and advisors in India. It works on the web with an agent app for Android and iOS, and covers Life, Health, Motor, Fire, Marine, Travel and Home policies.</p>
                    <div class="sol-v2-answer-tags">
                        <span class="sol-v2-tag">Desktop Web Workspace</span>
                        <span class="sol-v2-tag sol-v2-tag--mint">Agent &amp; Customer Mobile Apps</span>
                        <span class="sol-v2-tag">7 Insurance Lines</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-day">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Daily workflow</div>
                <h2 id="sol-day">A working day with your <b>book in order</b></h2>
                <p>One way an independent agent can use Insuraa, from the first call to the last note.</p>
            </div>
            <ol class="sol-day">
                <?php foreach ($day as $idx => $d): ?>
                    <li>
                        <span class="sol-day-when">0<?php echo $idx + 1; ?> · <?php echo $h($d[0]); ?></span>
                        <div><h3><?php echo $h($d[1]); ?></h3><p><?php echo $h($d[2]); ?></p><?php if ($d[3] !== '') echo $sol_link($d[3], $d[4], 'sol-link--light'); ?></div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-swap">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">Upgrade your routine</div>
                <h2 id="sol-swap">Replace the diary, the sheet and the <b>phone gallery</b></h2>
                <p>You can bring existing records in with Excel import, or add policies from their documents.</p>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr">What changes when an agent moves to Insuraa</caption>
                    <thead><tr><th scope="col">Today</th><th scope="col">With Insuraa</th></tr></thead>
                    <tbody><?php foreach ($swap as $r): ?><tr><td><?php echo $h($r[0]); ?></td><th scope="row"><?php echo $h($r[1]); ?></th></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-apps">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Connected mobile experience</div>
                <h2 id="sol-apps">Two apps, <b>one book of business</b></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3 style="margin-top:16px;">For you: the agent app</h3>
                    <p>Clients, policies, renewals, leads, commission and reports, when you are away from the office.</p>
                    <?php echo $sol_link('insurance-agent', 'See the Insuraa Agent app'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3 style="margin-top:16px;">For your clients: the customer app</h3>
                    <p>Your clients can see their policies, open documents, check renewal dates and contact you.</p>
                    <?php echo $sol_link('insurance-customer-app', 'See the customer app'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-lines">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Multi-line support</div>
                <h2 id="sol-lines">Built around <b>what you sell</b></h2>
                <p>The dates and details that matter differ by line. Insuraa keeps each in its own policy list.</p>
            </div>
            <div class="sol-v2-grid-2">
                <?php foreach ($lines_grid as $lg): ?>
                    <article class="sol-v2-card">
                        <div class="sol-v2-ico <?php echo $h($lg[3]); ?>" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <h3><a href="<?php echo base_url($lg[0]); ?>" style="color:inherit;"><?php echo $h($lg[1]); ?></a></h3>
                        <p><?php echo $h($lg[2]); ?></p>
                        <?php echo $sol_link($lg[0], 'Explore ' . $lg[1] . ' insurance CRM'); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="sol-aside">Insuraa is independent software. It is not affiliated with LIC or any other insurance company.</p>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-renewal-management-software', 'Renewals & retention', 'Upcoming, due and expired policies in separate lists.'],
        ['insurance-crm-software', 'Leads & customers', 'Enquiries, follow-ups and the customer record.'],
        ['insurance-commission-management-software', 'Commission tracking', 'Expected and received, side by side.'],
        ['insurance-agency-management-software', 'Agencies & sub-agents', 'For when your business grows into a team.'],
    ]); ?>
</main>
