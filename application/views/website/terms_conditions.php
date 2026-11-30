<?php ob_start(); ?>
<?php if (!empty($policy['termandcondition'])): ?>
    <?php echo $policy['termandcondition']; ?>
<?php else: ?>
    <p class="ma0">Last Updated: 01/01/2025</p>
        
    <p class="ma0">Welcome to <strong>Insuraa</strong>. By using our website and services, you agree to comply with the following terms and conditions. Please read them carefully.</p>
    
    <h2>1. Acceptance of Terms</h2>
    <p>By accessing our platform, you agree to be bound by these Terms & Conditions and our Privacy Policy.</p>

    <h2>2. Use of Services</h2>
    <p>You agree to:</p>
    <ul>
        <li>Provide accurate and complete information during registration.</li>
        <li>Use our services only for lawful purposes.</li>
        <li>Not engage in fraudulent activities.</li>
    </ul>

    <h2>3. Account Security</h2>
    <p>You are responsible for maintaining the confidentiality of your account credentials. Any unauthorized activity must be reported immediately.</p>

    <h2>4. Payment & Subscription</h2>
    <ul>
        <li>All payments for insurance plans, loans, or investments must be made through authorized channels.</li>
        <li>Subscription fees are non-refundable unless stated otherwise.</li>
    </ul>

    <h2>5. Policy & Claim Processing</h2>
    <p>Insurance policies and claims are subject to verification and approval. We do not guarantee claim acceptance as it depends on the provider's policies.</p>

    <h2>6. Limitation of Liability</h2>
    <p>Insuraa is not liable for:</p>
    <ul>
        <li>Any financial losses arising from policy rejections.</li>
        <li>Delays caused by third-party insurance providers.</li>
        <li>Unauthorized access to user accounts due to negligence.</li>
    </ul>

    <h2>7. Termination</h2>
    <p>We reserve the right to terminate accounts that violate our terms, engage in fraudulent activities, or misuse our platform.</p>

    <h2>8. Changes to Terms</h2>
    <p>We may update these terms from time to time. Continued use of our services after modifications means you accept the revised terms.</p>

    <h2>9. Contact Us</h2>
    <p>If you have any questions, please contact us at:</p>
    <p>Email: <a href="mailto:support@insuraa.in">support@insuraa.in</a></p>
    <p>Website: <a href="https://insuraa.in" target="_blank">www.insuraa.in</a></p>
<?php endif; ?>
<?php
$this->load->view('website/_policy_page', [
    'policy_slug'     => 'terms-conditions',
    'policy_eyebrow'  => 'Platform Agreement',
    'policy_title_a'  => 'Terms &',
    'policy_title_b'  => 'Conditions',
    'policy_subtitle' => 'Rules and responsibilities governing access to Insuraa services, account security, subscriptions, and policy workflows.',
    'policy_badge'    => 'Service Terms',
    'policy_icon'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 14l2 2 4-4"/>',
    'policy_facts'    => [
        'Authorized payment & subscription terms',
        'Account confidentiality & lawful use standards',
        'Clear policy verification & liability boundaries',
    ],
    'policy_html'     => ob_get_clean(),
]);
