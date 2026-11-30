<?php ob_start(); ?>
<?php if (!empty($policy['datasecuritypolicy'])): ?>
    <?php echo $policy['datasecuritypolicy']; ?>
<?php else: ?>
    <p class="ma0">Last Updated: 01/01/2025</p>

    <p class="ma0">At <strong>Insuraa</strong>, we prioritize the security and confidentiality of user data. This policy outlines our measures to ensure data protection.</p>

    <h2>1. Data Protection Measures</h2>
    <ul>
        <li>All user data is encrypted using **AES-256** and **SSL/TLS** protocols.</li>
        <li>Regular security audits and penetration testing are conducted to identify vulnerabilities.</li>
        <li>Access to sensitive information is restricted to authorized personnel only.</li>
    </ul>

    <h2>2. User Data Collection & Storage</h2>
    <ul>
        <li>We collect only essential data required for services such as policy management and CRM.</li>
        <li>Data is stored in **ISO 27001-certified** data centers with multi-layer security.</li>
        <li>All payment transactions are processed through **PCI-DSS compliant** gateways.</li>
    </ul>

    <h2>3. Data Sharing & Third-Party Access</h2>
    <ul>
        <li>We do **not** sell or share personal data with unauthorized third parties.</li>
        <li>Data is shared with insurance providers only for service processing, with strict confidentiality agreements.</li>
        <li>Third-party integrations (e.g., payment gateways) follow industry security standards.</li>
    </ul>

    <h2>4. Data Retention & Deletion</h2>
    <ul>
        <li>User data is retained only for as long as required by law or service agreements.</li>
        <li>Upon account closure, personal data is deleted within **90 days** unless retention is legally mandated.</li>
    </ul>

    <h2>5. User Rights & Controls</h2>
    <ul>
        <li>Users can request data deletion or correction by contacting support@insuraa.in.</li>
        <li>Two-factor authentication (2FA) is recommended for added account security.</li>
        <li>Users should avoid sharing login credentials with anyone.</li>
    </ul>

    <h2>6. Policy Updates</h2>
    <p>We may update this policy from time to time. Any changes will be reflected on our website.</p>

    <h2>7. Contact Us</h2>
    <p>If you have any security concerns, please reach out to us:</p>
    <p>Email: <a href="mailto:support@insuraa.in">support@insuraa.in</a></p>
    <p>Website: <a href="https://insuraa.in" target="_blank">www.insuraa.in</a></p>
<?php endif; ?>
<?php
$this->load->view('website/_policy_page', [
    'policy_slug'     => 'data-security-policy',
    'policy_eyebrow'  => 'Security Standards',
    'policy_title_a'  => 'Data Security',
    'policy_title_b'  => 'Policy',
    'policy_subtitle' => 'Encryption protocols, access controls, certified storage practices, and retention safeguards protecting Insuraa user data.',
    'policy_badge'    => 'AES-256 & SSL/TLS',
    'policy_icon'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1"/>',
    'policy_facts'    => [
        'AES-256 and SSL/TLS encryption protocols',
        'PCI-DSS compliant payment gateways',
        'Restricted personnel access & 2FA security guidance',
    ],
    'policy_html'     => ob_get_clean(),
]);
