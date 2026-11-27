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
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Privacy Policy</h1>
    </div>
  </div>
</div>
</section>

<!-- Counter Area -->
<section class="counter-area section-padding">

<div class="container policy">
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
</div>


</section>

</main>