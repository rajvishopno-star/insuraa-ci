<?php
/** Solutions > Leads & customers (/insurance-crm-software) */
include __DIR__ . '/_kit.php';

/* Stage names follow the product's lead board. */
$board = [
    'Pending' => [['Isha Demo', 'Health', '11 Mar', 'Team A'], ['Sample Stores', 'Fire', '12 Mar', 'Team B'], ['Dev Demo', 'Motor', '12 Mar', 'Team A']],
    'Call Later' => [['Nila Demo', 'Life', '15 Mar', 'Team B'], ['Arun Demo', 'Motor', '16 Mar', 'Team A']],
    'Schedule Meeting' => [['Tara Demo', 'Health', '13 Mar', 'Team A'], ['Sample Clinic', 'Fire', '14 Mar', 'Team B']],
    'Hold' => [['Vivan Demo', 'Life', '28 Mar', 'Team A']],
    'Done' => [['Asha Demo', 'Health', '9 Mar', 'Team B'], ['Rohan Demo', 'Motor', '8 Mar', 'Team A']],
];

$compare = [
    ['Enquiries', 'Rows in a sheet', 'Deals in a sales pipeline', 'Leads by stage and insurance type'],
    ['After the sale', 'Another sheet for policies', 'The deal is usually closed', 'The customer, their policies and renewals continue'],
    ['Family', 'Usually separate rows', 'Contacts or accounts', 'Family details on the customer record'],
    ['Policy documents', 'Folders and chats', 'General attachments', 'Stored with the policy and customer'],
    ['Due dates', 'Checked by hand', 'General reminders', 'Renewal lists and a premium calendar'],
];
?>
<main class="sol sol-v2 sol-crm" id="main-content">

    <section class="sol-hero sol-hero--stack" aria-labelledby="sol-title">
        <div class="sol-wrap">
            <?php echo $sol_crumbs('Leads & customers'); ?>
            <div class="sol-hero-row">
                <div>
                    <div class="sol-v2-eyebrow">Pipeline &amp; 360° customer record</div>
                    <h1 id="sol-title">Insurance CRM Software for <b>Agents and Agencies</b></h1>
                </div>
                <div>
                    <p class="sol-lede">An enquiry should not disappear into a chat. Insuraa gives each lead a stage and a next step, then keeps the customer, their family and every policy together after the sale.</p>
                    <?php echo $sol_actions(); ?>
                </div>
            </div>
            <figure class="sol-board-wrap">
                <div class="sol-panel" style="padding:0; overflow:hidden;">
                    <div class="sol-v2-chrome" style="margin:0; border-radius:0;">
                        <div class="sol-v2-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        <b>Lead Board · 5 Stages</b>
                        <span class="sol-sample">Sample data</span>
                    </div>
                    <div class="sol-scroll sol-board-scroll" style="border:0; border-radius:0; box-shadow:none;" tabindex="0" role="region" aria-label="Sample lead board, scrolls sideways on small screens">
                        <div class="sol-board" id="mock-leads" role="img" aria-label="Illustration of the Insuraa lead board with sample data. Five columns: Pending, Call Later, Schedule Meeting, Hold and Done.">
                            <?php foreach ($board as $stage => $cards): ?>
                                <div class="sol-board-col" aria-hidden="true">
                                    <div class="sol-board-head"><span><?php echo $h($stage); ?></span><b><?php echo count($cards); ?></b></div>
                                    <?php foreach ($cards as $c): ?>
                                        <div class="sol-lead"><b><?php echo $h($c[0]); ?></b><span><?php echo $h($c[1]); ?> insurance</span><small><?php echo $h($c[2]); ?><i><?php echo $h($c[3]); ?></i></small></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <figcaption>Illustrative lead board with sample data. Stages match the Insuraa web app.</figcaption>
            </figure>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-what">
        <div class="sol-wrap">
            <div class="sol-v2-answer-card sol-answer-grid">
                <div>
                    <div class="sol-v2-eyebrow">Overview</div>
                    <h2 id="sol-what">What is an <b>insurance CRM</b>?</h2>
                </div>
                <div>
                    <p class="sol-answer-text">An insurance CRM is software that helps an agent or agency manage enquiries, customers and the policies those customers hold. Insuraa’s CRM is built for insurance agents, sub-agents and agencies in India, so a lead can become a customer record with Life and General insurance policies, family details, documents and follow-ups.</p>
                    <div class="sol-v2-answer-tags">
                        <span class="sol-v2-tag">5-Stage Lead Board</span>
                        <span class="sol-v2-tag sol-v2-tag--mint">Family &amp; Claim Records</span>
                        <span class="sol-v2-tag">Tasks &amp; Follow-ups</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-path">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Enquiry workflow</div>
                <h2 id="sol-path">From first enquiry to <b>long-term customer</b></h2>
                <p>One process, from the first conversation to the policy.</p>
            </div>
            <ol class="sol-path">
                <li><h3>Capture</h3><p>Add a lead with its product and source, or import a list. Leads can be exported too.</p></li>
                <li><h3>Work the stage</h3><p>Move it between Pending, Call Later, Schedule Meeting, Hold and Done as the conversation develops.</p></li>
                <li><h3>Quote</h3><p>For Health and Motor, prepare a quotation and share it with the customer.</p></li>
                <li><h3>Convert</h3><p>Turn the lead into a customer and add the policy to their record.</p></li>
            </ol>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-record">
        <div class="sol-wrap sol-split">
            <figure>
                <div class="sol-profile" id="mock-customer" role="img" aria-label="Illustration of a customer record with sample data, showing policies, family and documents.">
                    <div class="sol-profile-top" aria-hidden="true"><span>AD</span><div><b>Asha Demo</b><small>Individual · Group code DEMO-07</small></div><i class="sol-sample">Sample data</i></div>
                    <div class="sol-profile-tabs" aria-hidden="true"><span>Policy history</span><span>Premium calendar</span><span>Client portfolio</span></div>
                    <div class="sol-profile-cols" aria-hidden="true">
                        <div><h4>Insurance</h4><p><span>Life insurance</span><b>1</b></p><p><span>Health insurance</span><b>2</b></p><p><span>Motor insurance</span><b>1</b></p><p><span>Claim</span><b>0</b></p></div>
                        <div><h4>Family details</h4><p><span>Members</span><b>3</b></p><h4>Documents</h4><p><span>Health policy</span><b>PDF</b></p><p><span>Motor policy</span><b>PDF</b></p></div>
                    </div>
                </div>
                <figcaption>Illustrative customer record with sample data.</figcaption>
            </figure>
            <div>
                <div class="sol-v2-eyebrow">Single client dossier</div>
                <h2 id="sol-record">One customer, the <b>complete insurance view</b></h2>
                <p>When a customer calls, the answer is on one screen instead of in three places.</p>
                <ul class="sol-list">
                    <li><b>Policies by type.</b> Life, Health, Motor and other lines, with history.</li>
                    <li><b>Family.</b> Family details linked to the same customer.</li>
                    <li><b>Documents.</b> Policy files and customer papers with the record.</li>
                    <li><b>Claims.</b> A claim’s status and documents, tracked for your reference.</li>
                </ul>
                <?php echo $sol_link('insurance-policy-management', 'Explore policy management'); ?>
            </div>
        </div>
    </section>

    <section class="sol-section sol-section--sand" aria-labelledby="sol-compare">
        <div class="sol-wrap">
            <div class="sol-head">
                <div class="sol-v2-eyebrow">Fit comparison</div>
                <h2 id="sol-compare">Insurance CRM, <b>general CRM or Excel?</b></h2>
                <p>They solve different problems. The right choice depends on how much happens after the first sale.</p>
            </div>
            <div class="sol-v2-table-card sol-scroll" tabindex="0" role="region" aria-label="Comparison table, scrolls sideways on small screens">
                <table class="sol-table sol-table--compare">
                    <caption class="sol-sr">Comparison of Excel, a general sales CRM and Insuraa’s insurance CRM</caption>
                    <thead><tr><th scope="col">What you manage</th><th scope="col">Excel or a diary</th><th scope="col">General sales CRM</th><th scope="col">Insuraa</th></tr></thead>
                    <tbody><?php foreach ($compare as $r): ?><tr><th scope="row"><?php echo $h($r[0]); ?></th><td><?php echo $h($r[1]); ?></td><td><?php echo $h($r[2]); ?></td><td><?php echo $h($r[3]); ?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
            <p class="sol-aside"><b>When Excel is enough:</b> you handle a small, stable list alone, rarely share it, and can check every due date without help. General CRMs vary, and some can be configured for insurance.</p>
        </div>
    </section>

    <section class="sol-section" aria-labelledby="sol-next">
        <div class="sol-wrap sol-split sol-split--top">
            <div class="sol-sticky">
                <div class="sol-v2-eyebrow">Follow-up discipline</div>
                <h2 id="sol-next">Every conversation ends with a <b>next step</b></h2>
                <p>Follow-ups are where most enquiries are won or forgotten. Insuraa keeps the next action visible.</p>
                <?php echo $sol_link('insurance-whatsapp-automation', 'Explore WhatsApp automation'); ?>
            </div>
            <dl class="sol-defs">
                <div><dt>Follow-ups</dt><dd>Past interactions and the next action on the customer record.</dd></div>
                <div><dt>Tasks</dt><dd>A task has a user, customer, priority, status and date.</dd></div>
                <div><dt>Lead reminder</dt><dd>An editable WhatsApp template, sent once the WhatsApp API is connected.</dd></div>
                <div><dt>Calendar</dt><dd>Lead reminders beside birthdays and anniversaries on the dashboard.</dd></div>
            </dl>
        </div>
    </section>

    <?php echo $sol_related([
        ['insurance-agent-software', 'Independent agents', 'Run your own book from the office or your phone.'],
        ['insurance-agency-management-software', 'Agencies & sub-agents', 'Share leads and customers with the right access.'],
        ['insurance-renewal-management-software', 'Renewals & retention', 'What happens when the first policy year ends.'],
        ['ai-policy-extraction', 'AI policy extraction', 'Fill in a policy from its document, then check and save.'],
    ]); ?>
</main>
