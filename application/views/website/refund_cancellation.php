<?php ob_start(); ?>
<?php if (!empty($policy['refund_and_cancellationpolicy'])): ?>
    <?php echo $policy['refund_and_cancellationpolicy']; ?>
<?php else: ?>
    <p class="ma0">Last Updated: 01/01/2025</p>

    <p class="ma0">At <strong>Insuraa</strong>, we strive to provide a seamless experience for our users. Below is our policy regarding refunds and cancellations for services offered on our platform.</p>

    <h2>1. Cancellation Policy</h2>
    <ul>
        <li>Users can cancel their subscription or service request within **24 hours** of purchase.</li>
        <li>Cancellations must be requested via email at <a href="mailto:support@insuraa.in">support@insuraa.in</a>.</li>
        <li>Once a policy or service is activated, cancellation may not be possible, subject to the terms of the respective insurance provider.</li>
    </ul>

    <h2>2. Refund Policy</h2>
    <ul>
        <li>Refunds will be processed only for valid cancellation requests made within the allowed timeframe.</li>
        <li>If a service has already been availed, no refund will be provided.</li>
        <li>Processing fees, transaction charges, and administrative costs may be deducted from the refund amount.</li>
        <li>Refunds will be credited to the original payment method within **7-10 business days**.</li>
    </ul>

    <h2>3. Non-Refundable Services</h2>
    <ul>
        <li>Any fees paid for consultancy, documentation, or administrative processing are non-refundable.</li>
        <li>Customized software or CRM solutions are non-refundable after purchase.</li>
        <li>Once a policy is issued by an insurance provider, the refund will be subject to their cancellation policy.</li>
    </ul>

    <h2>4. Policy Changes</h2>
    <p>We reserve the right to modify this policy at any time. Any changes will be updated on our website.</p>

    <h2>5. Contact Us</h2>
    <p>If you have any questions or concerns regarding refunds and cancellations, reach out to us:</p>
    <p>Email: <a href="mailto:support@insuraa.in">support@insuraa.in</a></p>
    <p>Website: <a href="https://insuraa.in" target="_blank">www.insuraa.in</a></p>
<?php endif; ?>
<?php
$this->load->view('website/_policy_page', [
    'policy_slug'     => 'refund-cancellation-policy',
    'policy_eyebrow'  => 'Billing & Cancellation',
    'policy_title_a'  => 'Refund &',
    'policy_title_b'  => 'Cancellation Policy',
    'policy_subtitle' => 'Guidelines covering cancellation windows, refund eligibility, non-refundable services, and processing timelines.',
    'policy_badge'    => 'Clear Guidelines',
    'policy_icon'     => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/>',
    'policy_facts'    => [
        'Cancellation requests via support@insuraa.in',
        'Refunds credited to the original payment method',
        'Clear rules on consultancy & custom software fees',
    ],
    'policy_html'     => ob_get_clean(),
]);
