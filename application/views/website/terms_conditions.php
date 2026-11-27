<main>
<style>
.policy{
    margin-bottom: 100px;
}
.policy h2 {
    font-size: 22px;
    margin-top: 25px;
    margin-bottom: 10px;
}
.policy p,.policy ul{
    margin-left: 20px;
}
.policy a {
    color: #222;
}
.ma0{
    margin-left: 0px !important;
}
</style>

<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Terms & Conditions</h1>
    </div>
  </div>
</div>
</section>

<!-- Counter Area -->
<section class="counter-area section-padding">

<div class="container policy">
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
</div>

</section>

</main>