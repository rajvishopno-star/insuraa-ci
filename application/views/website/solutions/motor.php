<?php
/** Solutions > Motor insurance (/motor-insurance-crm-software) */
include __DIR__ . '/_kit.php';
?>
<main class="sol sol-v2 sol-motor" id="main-content">

    <section class="sol-hero sol-hero--navy" aria-labelledby="sol-title">
        <div class="sol-wrap sol-hero-grid sol-hero-grid--even">
            <div>
                <?php echo $sol_crumbs('Motor insurance'); ?>
                <div class="sol-v2-eyebrow">Private car &amp; two-wheeler renewals</div>
                <h1 id="sol-title">Motor Insurance CRM for <b>Insurance Agents</b></h1>
                <p class="sol-lede">Motor business is won on timing. The policy ends, the customer has other offers, and the vehicle has dates of its own. Insuraa keeps them on one record.</p>
                <div class="sol-actions"><a class="sol-btn sol-btn--light" href="<?php echo base_url('book-demo'); ?>">Book a free demo <?php echo $arrow; ?></a><?php echo $sol_link('features', 'Explore Insuraa', 'sol-link--light'); ?></div>
                <div class="sol-v2-chips" aria-label="Motor CRM features">
                    <span class="sol-v2-chip">NCB &amp; vehicle details</span>
                    <span class="sol-v2-chip">PUC &amp; validity tracking</span>
                    <span class="sol-v2-chip">OD + TP premium breakdown</span>
                </div>
            </div>
            <figure>
                <div class="sol-panel sol-vehicle" role="img" aria-label="Illustration of a vehicle record with sample data, showing policy end date, PUC date, no-claim bonus and premium parts.">
                    <div aria-hidden="true">
                        <div class="sol-v2-chrome">
                            <div class="sol-v2-dots"><i></i><i></i><i></i></div>
                            <b>Rohan Demo · Private car</b>
                            <span class="sol-sample">Sample data</span>
                        </div>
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
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is a <b>motor insurance CRM</b>?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">A motor insurance CRM keeps an agent’s customers, vehicles, motor policies and expiry dates together. Insuraa helps motor insurance agents in India record cars, two-wheelers and other vehicles, follow up before a policy ends and check vehicle document validity.</p>
                    <div class="sol-v2-answer-tags">
                        <span class="sol-v2-tag">Cars &amp; Two-Wheelers</span>
                        <span class="sol-v2-tag sol-v2-tag--mint">Document Validity</span>
                        <span class="sol-v2-tag">Motor Quotations</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-first">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Renewal timing</div>
                <h2 id="sol-first">Be the <b>first call</b>, not the last</h2>
                <p>A motor customer can renew anywhere. What you control is when you speak to them.</p>
            </div>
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
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">Complete vehicle record</div>
                <h2 id="sol-fields">The details that decide a <b>motor renewal</b></h2>
                <p>Kept on the policy, so you do not start each year by asking for them again. When renewal season arrives, accurate vehicle data, NCB eligibility, and prior insurer terms let your team share quotes faster than competitors.</p>
                <p>Insuraa’s Motor Insurance CRM centralises private car, two-wheeler, and commercial vehicle policies alongside customer profiles, documents, and quotations—so agents and agencies handle every renewal smoothly.</p>
                <ul class="sol-list">
                    <li><b>Instant renewal quoting.</b> Reuse stored vehicle specs, NCB percentage, and prior insurer details without chasing RC photos every year.</li>
                    <li><b>Multi-insurer policy book.</b> Compare plans across insurance companies and organise multi-vehicle households under one customer record.</li>
                </ul>
                <?php echo $sol_link('ai-policy-extraction', 'Add a policy from its document'); ?>
            </div>
            <div class="sol-v2-table-card">
                <table class="sol-table">
                    <caption class="sol-sr">Motor policy details recorded in Insuraa</caption>
                    <thead><tr><th scope="col">Detail</th><th scope="col">What it covers</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Vehicle</th><td>Vehicle type (car, two-wheeler, commercial), registration number, and vehicle identification details</td></tr>
                        <tr><th scope="row">Year and NCB</th><td>Manufacture year and no-claim bonus (NCB) percentage carried forward into renewal quotations</td></tr>
                        <tr><th scope="row">Premium</th><td>Own Damage (OD), Third-Party (TP), net premium, GST, and gross total for clear year-on-year comparison</td></tr>
                        <tr><th scope="row">Policy</th><td>Insurance company, plan, policy type, policy number, start/end dates, and attached policy PDF</td></tr>
                        <tr><th scope="row">People</th><td>Customer contact, assigned agent or sub-agent, and team ownership for renewal follow-ups</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--navy" aria-labelledby="sol-docs">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Proactive touchpoints</div>
                <h2 id="sol-docs">A vehicle has <b>more than one date</b></h2>
                <p>A useful reminder about another document is also a reason to stay in touch before the next renewal.</p>
            </div>
            <div class="sol-v2-grid-4">
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg></div>
                    <h3>Policy end date</h3>
                    <p>Sorted into the renewal lists.</p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                    <h3>PUC</h3>
                    <p>Vehicle PUC events appear on the dashboard calendar.</p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                    <h3>Document validity</h3>
                    <p>A report of vehicle document validity.</p>
                </article>
                <article class="sol-v2-card sol-v2-card--navy">
                    <div class="sol-v2-ico sol-v2-ico--navy" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3>Mobile</h3>
                    <p>A vehicle report in the agent app’s report list.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-quote">
        <div class="sol-wrap">
            <div class="sol-duo">
                <div>
                    <div class="sol-v2-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                    <h2 class="sol-h2" id="sol-quote" style="margin-top:16px;">Motor quotations</h2>
                    <p>Create a quotation for a motor customer and share it, with the customer’s record in the same system.</p>
                    <?php echo $sol_link('insurance-crm-software', 'See leads and customers'); ?>
                </div>
                <div>
                    <div class="sol-v2-ico sol-v2-ico--mint" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                    <h2 class="sol-h2" style="margin-top:16px;">Renewal reminders</h2>
                    <p>Send an editable WhatsApp message before the policy ends, once the WhatsApp API is connected.</p>
                    <?php echo $sol_link('insurance-whatsapp-automation', 'Explore WhatsApp automation'); ?>
                </div>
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
