<?php
/** Solutions > Motor insurance (/motor-insurance-crm-software) */
include __DIR__ . '/_kit.php';
?>
<main class="sol sol-motor" id="main-content">

    <section class="sol-hero sol-hero--navy" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Motor insurance'); ?>
                <h1 id="sol-title">Motor Insurance CRM for Insurance Agents</h1>
                <p class="sol-lede">Motor business is won on timing. The policy ends, the customer has other offers, and the vehicle has dates of its own. Insuraa keeps them on one record.</p>
                <div class="sol-actions"><a class="sol-btn sol-btn--light" href="<?php echo base_url('book-demo'); ?>">Book a free demo <?php echo $arrow; ?></a><?php echo $sol_link('features', 'Explore Insuraa', 'sol-link--light'); ?></div>
            </div>
            <figure>
                <div class="sol-panel sol-vehicle" role="img" aria-label="Illustration of a vehicle record with sample data, showing policy end date, PUC date, no-claim bonus and premium parts.">
                    <div aria-hidden="true">
                        <div class="sol-panel-head"><b>Rohan Demo · Private car</b><span class="sol-sample">Sample data</span></div>
                        <div class="sol-plate">SAMPLE VEHICLE</div>
                        <dl><div><dt>Policy ends</dt><dd>14 Mar 2027</dd></div><div><dt>PUC valid until</dt><dd>30 Apr 2027</dd></div><div><dt>Manufacture year</dt><dd>2022</dd></div><div><dt>NCB</dt><dd>25%</dd></div></dl>
                        <p><span>OD premium</span><b>₹6,200</b></p><p><span>TP premium</span><b>₹3,400</b></p><p><span>Net premium</span><b>₹9,600</b></p>
                    </div>
                </div>
                <figcaption>Illustrative record. The vehicle and premium amounts are sample data.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap sol-answer-grid">
            <h2 id="sol-what">What is a motor insurance CRM?</h2>
            <div><p class="sol-answer-text">A motor insurance CRM keeps an agent’s customers, vehicles, motor policies and expiry dates together. Insuraa helps motor insurance agents in India record cars, two-wheelers and other vehicles, follow up before a policy ends and check vehicle document validity.</p></div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-first">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-first">Be the first call, not the last</h2><p>A motor customer can renew anywhere. What you control is when you speak to them.</p></div>
            <ol class="sol-track">
                <li class="is-blue"><span class="sol-track-when">16+ days</span><h3>Prepare</h3><p>Check vehicle details and NCB on the record, and prepare a motor quotation.</p></li>
                <li class="is-amber"><span class="sol-track-when">8–15 days</span><h3>Open the conversation</h3><p>Share the quotation and ask whether anything has changed.</p></li>
                <li class="is-red"><span class="sol-track-when">0–7 days</span><h3>Close</h3><p>Call, and make sure the customer knows the end date.</p></li>
                <li class="is-grey"><span class="sol-track-when">Expired</span><h3>Recover</h3><p>Follow up from the expired list instead of losing sight of it.</p></li>
            </ol>
            <p class="sol-aside">The lists are part of Insuraa. The actions above are a suggestion; use what suits your customers and insurers.</p>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-fields">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky"><h2 id="sol-fields">The details that decide a motor renewal</h2><p>Kept on the policy, so you do not start each year by asking for them again.</p><?php echo $sol_link('ai-policy-extraction', 'Add a policy from its document'); ?></div>
            <table class="sol-table">
                <caption class="sol-sr">Motor policy details recorded in Insuraa</caption>
                <thead><tr><th scope="col">Detail</th><th scope="col">What it covers</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Vehicle</th><td>Type, registration and vehicle identification details</td></tr>
                    <tr><th scope="row">Year and NCB</th><td>Manufacture year and no-claim bonus</td></tr>
                    <tr><th scope="row">Premium</th><td>OD, TP, net, GST and total</td></tr>
                    <tr><th scope="row">Policy</th><td>Insurer, plan, type, number and dates</td></tr>
                    <tr><th scope="row">People</th><td>Customer, agent and who added the policy</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-docs">
        <div class="sol-wrap">
            <div class="sol-head"><h2 id="sol-docs">A vehicle has more than one date</h2><p>A useful reminder about another document is also a reason to stay in touch before the next renewal.</p></div>
            <div class="sol-context">
                <div><h3>Policy end date</h3><p>Sorted into the renewal lists.</p></div>
                <div><h3>PUC</h3><p>Vehicle PUC events appear on the dashboard calendar.</p></div>
                <div><h3>Document validity</h3><p>A report of vehicle document validity.</p></div>
                <div><h3>Mobile</h3><p>A vehicle report in the agent app’s report list.</p></div>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-quote">
        <div class="sol-wrap">
            <div class="sol-duo">
                <div><h2 class="sol-h2" id="sol-quote">Motor quotations</h2><p>Create a quotation for a motor customer and share it, with the customer’s record in the same system.</p><?php echo $sol_link('insurance-crm-software', 'See leads and customers'); ?></div>
                <div><h2 class="sol-h2">Renewal reminders</h2><p>Send an editable WhatsApp message before the policy ends, once the WhatsApp API is connected.</p><?php echo $sol_link('insurance-whatsapp-automation', 'Explore WhatsApp automation'); ?></div>
            </div>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-renewal-management-software', 'Renewals & retention', 'The lists and calendar behind every follow-up.'],
        ['insurance-agent-software', 'Independent agents', 'Work from the office or your phone.'],
        ['general-insurance-agency-software', 'General & commercial', 'Fire, Marine, Travel and Home policies.'],
        ['insurance-reports', 'Reports & dashboard', 'Vehicle document validity and more.'],
    ]); ?>
</main>
