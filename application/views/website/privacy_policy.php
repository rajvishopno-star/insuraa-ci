<?php ob_start(); ?>
<?php if (!empty($policy['privacy_policy'])): ?>
    <?php echo $policy['privacy_policy']; ?>
<?php else: ?>
    <p class="ma0">Last Updated: 01/01/2025</p>
    
    <p class="ma0">Welcome to <strong>Insuraa</strong>. Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information.</p>
    
    <h2>1. Information We Collect</h2>
    <p>We may collect the following types of information:</p>
    <ul>
        <li><strong>Personal Information:</strong> Name, email, phone number, and other details provided by you.</li>
        <li><strong>Transaction Data:</strong> Payment details, policy purchases, and claim information.</li>
        <li><strong>Device & Usage Data:</strong> IP address, browser type, and interactions with our platform.</li>
    </ul>

    <h2>2. How We Use Your Information</h2>
    <p>We use your information to:</p>
    <ul>
        <li>Provide and improve our insurance services.</li>
        <li>Process payments and claims.</li>
        <li>Send important notifications and updates.</li>
        <li>Enhance security and prevent fraud.</li>
    </ul>

    <h2>3. Data Sharing & Security</h2>
    <p>We do not sell your personal information. We may share your data with:</p>
    <ul>
        <li>Insurance providers and financial institutions for policy processing.</li>
        <li>Government agencies if required by law.</li>
        <li>Service providers for analytics and customer support.</li>
    </ul>
    <p>We implement strict security measures to protect your data.</p>

    <h2>4. Your Rights</h2>
    <p>You have the right to:</p>
    <ul>
        <li>Access, update, or delete your personal data.</li>
        <li>Opt-out of marketing communications.</li>
        <li>Request a copy of your stored data.</li>
    </ul>

    <h2>5. Changes to This Policy</h2>
    <p>We may update this policy from time to time. Any changes will be posted on this page.</p>

    <h2>6. Contact Us</h2>
    <p>If you have any questions, please contact us at:</p>
    <p>Email: <a href="mailto:support@insuraa.in">support@insuraa.in</a></p>
    <p>Website: <a href="https://insuraa.in" target="_blank">www.insuraa.in</a></p>
<?php endif; ?>
<?php
$this->load->view('website/_policy_page', [
    'policy_slug'     => 'privacy-policy',
    'policy_eyebrow'  => 'Privacy & Data Protection',
    'policy_title_a'  => 'Privacy',
    'policy_title_b'  => 'Policy',
    'policy_subtitle' => 'How Insuraa collects, uses, shares, and protects personal, transaction, and device information across our platform.',
    'policy_badge'    => 'Transparent Usage',
    'policy_icon'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="10" r="2.2"/><path d="M9.5 16c.6-1.4 4.4-1.4 5 0"/>',
    'policy_facts'    => [
        'We do not sell your personal information',
        'Access, update, or deletion rights supported',
        'Privacy inquiries answered at support@insuraa.in',
    ],
    'policy_html'     => ob_get_clean(),
]);
