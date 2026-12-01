<?php
/**
 * Solutions > Renewals & retention  (/insurance-renewal-management-software)
 *
 * Content rules (docs/solutions, section 7.1): only capabilities evidenced on
 * insuraa.in or in product screens are described. No prices, plans, ratings,
 * customer counts or testimonials. All names, policy numbers and insurers in
 * the interface mockups are fictitious and labelled "Sample data".
 *
 * Visible FAQs and FAQPage JSON-LD both come from $faqs (Website controller).
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$svg = function ($paths, $size = 18) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};
$arrow = $svg('<path d="M5 12h14M13 6l6 6-6 6"/>', 16);

/* Sample renewal list. Reference day for every mockup: Wed 10 March 2027. */
$sample_rows = [
    ['Asha Demo', 'Health', 'DEMO-1042', '12 Mar 2027', '2 days', 'red'],
    ['Rohan Demo', 'Motor', 'DEMO-1077', '14 Mar 2027', '4 days', 'red'],
    ['Sample Traders', 'Fire', 'DEMO-1103', '17 Mar 2027', '7 days', 'red'],
    ['Meera Demo', 'Motor', 'DEMO-1118', '20 Mar 2027', '10 days', 'amber'],
    ['Kabir Demo', 'Health', 'DEMO-1126', '24 Mar 2027', '14 days', 'amber'],
];

$buckets = [
    ['red', '0–7 days', 'Urgent', 'Due within a week. These customers need a conversation today, before anything else on the list.'],
    ['amber', '8–15 days', 'Upcoming', 'Close enough to confirm details, collect missing documents and discuss any change in cover.'],
    ['blue', '16+ days', 'Later', 'Not urgent yet. Useful for planning the weeks ahead and for an early first reminder.'],
    ['grey', 'Expired', 'Follow-up required', 'The end date has passed. Kept in its own list, so a missed renewal is not lost among upcoming ones.'],
];

$steps = [
    ['Add the policy', 'Enter the details, or upload the policy document and let AI policy extraction fill in the form for you to check and save.'],
    ['Insuraa groups it by due date', 'The policy’s end date decides which list it belongs to: 0–7 days, 8–15 days, 16+ days or expired.'],
    ['Reminders go out', 'With the WhatsApp API connected, customers can receive a renewal message before the policy ends.'],
    ['Your team follows up', 'Open the customer, see their policies and documents, and record the next follow-up or task.'],
    ['Record the outcome', 'Update the policy status, for example Active, Renewed or Lapsed, so the record shows what happened.'],
];

$templates = [
    ['Policy renewal', 'Before a policy reaches its end date'],
    ['Life insurance installment', 'When a life premium payment is pending'],
    ['Policy expired', 'About expiring policies'],
    ['Lead reminder', 'A custom message for leads'],
    ['Birthday', 'A personal greeting'],
    ['Anniversary', 'A personal greeting'],
];

$reports = [
    ['Upcoming renewals', 'Policies that are coming up for renewal.'],
    ['Expired policies', 'Policies that have passed their end date.'],
    ['Premium calendar', 'Premium due dates laid out by month.'],
    ['Upcoming installments', 'Life insurance premiums falling due.'],
    ['Vehicle documents validity', 'Motor document dates alongside the policy.'],
    ['New and renewal business', 'How much business is new and how much is renewed.'],
];

$related = [
    ['insurance-crm-software', 'Leads & customers', 'Keep every enquiry, customer and follow-up together.'],
    ['insurance-agency-management-software', 'Agencies & sub-agents', 'Decide who sees, edits and follows up on each policy.'],
    ['motor-insurance-crm-software', 'Motor insurance', 'Yearly expiries and vehicle document dates.'],
    ['life-insurance-crm-software', 'Life & LIC agents', 'Installments, due dates and long policy histories.'],
];

/* Policy calendar sample, coloured by policy type as in the product. March 2027 begins on a Monday. */
$cal_marks = [12 => 'red', 14 => 'blue', 17 => 'amber', 20 => 'blue', 24 => 'red', 28 => 'violet', 30 => 'violet'];
?>

<main class="sol sol-v2" id="main-content">

    <!-- Hero -->
    <section class="sol-hero" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid">
            <div>
                <nav class="sol-crumbs" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li><a href="<?php echo base_url('solutions'); ?>">Solutions</a></li>
                        <li aria-current="page">Renewal management</li>
                    </ol>
                </nav>
                <div class="sol-v2-eyebrow">Due-date command center</div>
                <h1 id="sol-title">Insurance <b>Renewal Management</b> Software</h1>
                <p class="sol-lede">
                    Know which policies end this week, who still needs a call, and what has already slipped past.
                    Insuraa turns the end dates in your policy book into a working renewal list for agents and agencies.
                </p>
                <div class="sol-actions">
                    <a class="sol-btn sol-btn--primary" href="<?php echo base_url('book-demo'); ?>">Book a free demo <?php echo $arrow; ?></a>
                    <a class="sol-btn sol-btn--ghost" href="<?php echo base_url('features'); ?>">Explore Insuraa</a>
                </div>
                <div class="sol-v2-chips" aria-label="Renewal features">
                    <span class="sol-v2-chip">0–7 / 8–15 / 16+ day lists</span>
                    <span class="sol-v2-chip">WhatsApp API reminders</span>
                    <span class="sol-v2-chip">Expired follow-up list</span>
                </div>
                <p class="sol-lines">Health, Motor, Life, Fire, Marine, Travel and Home policies.</p>
            </div>

            <figure class="sol-shot">
                <div class="sol-app" id="mock-renewals" role="img" aria-label="Illustration of the Insuraa renewal list with sample data. Policies are grouped as 0 to 7 days, 8 to 15 days, 16 or more days, and expired.">
                    <div class="sol-app-bar" aria-hidden="true">
                        <img src="<?php echo base_url('assets/insuraa.png'); ?>" alt="" width="84" height="24">
                        <span class="sol-app-search">Search customer, policy…</span>
                        <span class="sol-app-user">A</span>
                    </div>
                    <div class="sol-app-body" aria-hidden="true">
                        <div class="sol-app-side">
                            <span>Dashboard</span><span>Insurance</span><span>Claim</span><span>Customers</span><span class="is-on">Renewals</span><span>Reports</span><span>Manage Tasks</span><span>Agent</span>
                        </div>
                        <div class="sol-app-main">
                            <div class="sol-app-title"><b>Renewal &amp; Expired</b><span class="sol-sample">Sample data</span></div>
                            <div class="sol-kpis">
                                <div class="is-red"><small>0–7 days</small><b>3</b></div>
                                <div class="is-amber"><small>8–15 days</small><b>4</b></div>
                                <div class="is-blue"><small>16+ days</small><b>6</b></div>
                                <div class="is-grey"><small>Expired</small><b>2</b></div>
                            </div>
                            <div class="sol-grid">
                                <div class="sol-grid-row sol-grid-head"><span>Customer</span><span>Policy</span><span>End date</span><span>Due in</span></div>
                                <?php foreach ($sample_rows as $r): ?>
                                    <div class="sol-grid-row">
                                        <span><b><?php echo $h($r[0]); ?></b></span>
                                        <span><?php echo $h($r[1]); ?><small><?php echo $h($r[2]); ?></small></span>
                                        <span><?php echo $h($r[3]); ?></span>
                                        <span><i class="sol-pill is-<?php echo $h($r[5]); ?>"><?php echo $h($r[4]); ?></i></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <figcaption>Illustrative screen. Names, policies and counts are sample data.</figcaption>
            </figure>
        </div>
    </section>

    <!-- Direct answer -->
    <section class="sol-section sol-answer" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is <b>insurance renewal management</b> software?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">
                        Insurance renewal management software tracks when each customer’s policy ends and helps an agent
                        follow up before that date. Insuraa does this for insurance agents, sub-agents and agencies in India.
                        It sorts policies into upcoming and expired lists, shows premium due dates on a calendar and can send
                        reminders through the WhatsApp API.
                    </p>
                    <p>
                        It is the working list for policies you have already sold. Insurers still issue the renewed policy;
                        Insuraa helps you keep the date, the customer and the follow-up together.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Buckets -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-buckets">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Priority buckets</div>
                <h2 id="sol-buckets">Four lists, sorted by <b>how soon you need to act</b></h2>
                <p>A long list of dates hides the urgent ones. Insuraa splits renewals by the time left, so the day starts with the right calls.</p>
            </div>
            <ol class="sol-track">
                <?php foreach ($buckets as $b): ?>
                    <li class="is-<?php echo $h($b[0]); ?>">
                        <span class="sol-track-when"><?php echo $h($b[1]); ?></span>
                        <h3><?php echo $h($b[2]); ?></h3>
                        <p><?php echo $h($b[3]); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Process -->
    <section class="sol-section" aria-labelledby="sol-how">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">End-to-end process</div>
                <h2 id="sol-how">How renewal tracking <b>works in Insuraa</b></h2>
                <p>From a policy document to a recorded outcome, in the order the work happens.</p>
                <a class="sol-link" href="<?php echo base_url('ai-policy-extraction'); ?>">See how AI policy extraction works <?php echo $arrow; ?></a>
            </div>
            <ol class="sol-steps">
                <?php foreach ($steps as $s): ?>
                    <li>
                        <h3><?php echo $h($s[0]); ?></h3>
                        <p><?php echo $h($s[1]); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Premium calendar -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-cal">
        <div class="sol-wrap sol-split">
            <figure class="sol-cal-card" id="mock-calendar">
                <div role="img" aria-label="Illustration of a premium calendar for March 2027 with sample dates marked by policy type: Health, Motor, Life and Other.">
                    <div class="sol-v2-chrome" aria-hidden="true">
                        <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                        <b>March 2027</b>
                        <span class="sol-sample">Sample data</span>
                    </div>
                    <div class="sol-cal" aria-hidden="true">
                        <?php foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dow): ?><span class="sol-cal-dow"><?php echo $dow; ?></span><?php endforeach; ?>
                        <?php for ($d = 1; $d <= 31; $d++): ?><span class="<?php echo isset($cal_marks[$d]) ? 'is-' . $cal_marks[$d] : ''; ?><?php echo $d === 10 ? ' is-today' : ''; ?>"><?php echo $d; ?></span><?php endfor; ?>
                    </div>
                    <div class="sol-cal-key" aria-hidden="true"><span class="is-red">Health</span><span class="is-blue">Motor</span><span class="is-violet">Life</span><span class="is-amber">Other</span></div>
                </div>
            </figure>
            <div>
                <div class="sol-v2-eyebrow">Monthly calendar</div>
                <h2 id="sol-cal">See <b>premium due dates</b> before they arrive</h2>
                <p>A yearly motor policy and a life policy with regular installments need different attention. The premium calendar puts their dates in one view.</p>
                <ul class="sol-list">
                    <li><b>Due dates by month.</b> View premium due dates across customers and policies.</li>
                    <li><b>Collection status.</b> Track which premiums are collected and which are overdue.</li>
                    <li><b>Life installments.</b> See paid and unpaid installments on a life policy, and those pending.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- WhatsApp -->
    <section class="sol-section" aria-labelledby="sol-wa">
        <div class="sol-wrap sol-split">
            <div>
                <div class="sol-v2-eyebrow">Automated templates</div>
                <h2 id="sol-wa">Reminders where your <b>customers already reply</b></h2>
                <p>
                    Insuraa connects to the WhatsApp API and has editable message templates that you switch on or off.
                    Two are written for policy dates and one for life installments.
                </p>
                <dl class="sol-templates">
                    <?php foreach ($templates as $t): ?>
                        <div><dt><?php echo $h($t[0]); ?></dt><dd><?php echo $h($t[1]); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <p class="sol-fine">Automated WhatsApp messages need a WhatsApp API connection. Insuraa can also send email messages.</p>
                <a class="sol-link" href="<?php echo base_url('insurance-whatsapp-automation'); ?>">Explore WhatsApp automation <?php echo $arrow; ?></a>
            </div>
            <figure class="sol-chat">
                <div class="sol-chat-head" aria-hidden="true"><span>S</span><div><b>Sample Insurance Agency</b><small>WhatsApp</small></div></div>
                <div class="sol-chat-body">
                    <p>Hello Asha,<br><br>Your health policy <b>DEMO-1042</b> ends on <b>12 March 2027</b>.<br><br>Please reply here if you would like us to help with the renewal or if any details have changed.<br><br>Sample Insurance Agency</p>
                </div>
                <figcaption>Example wording with sample data. You edit the template to suit your agency.</figcaption>
            </figure>
        </div>
    </section>

    <!-- Customer context -->
    <section class="sol-section sol-section--navy" aria-labelledby="sol-context">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Customer context</div>
                <h2 id="sol-context">A renewal call is easier with the <b>whole customer in front of you</b></h2>
                <p>Each renewal belongs to a customer record, so the person calling can see more than a date.</p>
            </div>
            <div class="sol-v2-grid-4">
                <article class="sol-v2-card sol-v2-card--navy"><h3>Policies</h3><p>Every policy the customer holds, with its history and premium calendar.</p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3>Family</h3><p>Family details linked to the customer, useful when several policies sit in one household.</p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3>Documents</h3><p>Policy files and customer documents, ready when someone asks for a copy.</p></article>
                <article class="sol-v2-card sol-v2-card--navy"><h3>Follow-ups</h3><p>Past interactions, the next action, and tasks with a date, priority and status.</p></article>
            </div>
            <div class="sol-actions">
                <a class="sol-btn sol-btn--light" href="<?php echo base_url('book-demo'); ?>">See it in a demo <?php echo $arrow; ?></a>
                <a class="sol-link sol-link--light" href="<?php echo base_url('insurance-policy-management'); ?>">Explore policy management <?php echo $arrow; ?></a>
            </div>
        </div>
    </section>

    <!-- Audiences -->
    <section class="sol-section" aria-labelledby="sol-who">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Who uses it</div>
                <h2 id="sol-who">One renewal book, <b>two ways of working</b></h2>
            </div>
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                    <h3 style="margin-top:16px;">For independent agents</h3>
                    <p>You sell, service and renew. Insuraa takes the dates out of the diary so you can plan the week.</p>
                    <ul class="sol-list">
                        <li>Start from the 0–7 day list each morning.</li>
                        <li>Check clients, policies and renewals on the Insuraa Agent app, on Android and iOS.</li>
                        <li>Customers can see policies, documents and renewal dates in the customer app.</li>
                    </ul>
                    <a class="sol-link" href="<?php echo base_url('insurance-agent-software'); ?>">Insuraa for independent agents <?php echo $arrow; ?></a>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3 style="margin-top:16px;">For agencies with a team</h3>
                    <p>Several people touch one renewal. Insuraa shows the owner what is due and controls who can act on it.</p>
                    <ul class="sol-list">
                        <li>Give staff, agents and sub-agents access that matches their role.</li>
                        <li>Assign tasks and see what is still pending.</li>
                        <li>Compare new and renewal business in reports.</li>
                    </ul>
                    <a class="sol-link" href="<?php echo base_url('insurance-agency-management-software'); ?>">Insuraa for agencies and sub-agents <?php echo $arrow; ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Reports -->
    <section class="sol-section sol-section--sand" aria-labelledby="sol-reports">
        <div class="sol-wrap sol-split sol-split--top">
            <div>
                <div class="sol-v2-eyebrow">Renewal reporting</div>
                <h2 id="sol-reports">Reports that answer <b>“what is due, and what did we keep?”</b></h2>
                <a class="sol-link" href="<?php echo base_url('insurance-reports'); ?>">See all Insuraa reports <?php echo $arrow; ?></a>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr">Insuraa reports used for renewal work</caption>
                    <thead><tr><th scope="col">Report</th><th scope="col">What it shows</th></tr></thead>
                    <tbody>
                        <?php foreach ($reports as $r): ?>
                            <tr><th scope="row"><?php echo $h($r[0]); ?></th><td><?php echo $h($r[1]); ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Related -->
    <section class="sol-section" aria-labelledby="sol-related">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-related">Related solutions and guides</h2></div>
            <ul class="sol-related">
                <?php foreach ($related as $r): ?>
                    <li><a href="<?php echo base_url($r[0]); ?>"><b><?php echo $h($r[1]); ?></b><span><?php echo $h($r[2]); ?></span></a></li>
                <?php endforeach; ?>
            </ul>
            <p class="sol-guides">
                Guides:
                <a href="<?php echo base_url('blog/a-simple-way-for-insurance-agents-to-track-pending-and-upcoming-renewals'); ?>">how to track pending and upcoming renewals</a>
                and
                <a href="<?php echo base_url('blog/7-practical-strategies-for-managing-upcoming-insurance-policy-renewals'); ?>">strategies for managing upcoming renewals</a>.
            </p>
        </div>
    </section>
</main>
