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
<style>
    .tab-container {
        width: 100%;
        margin: -30px 0 40px;
    }
    .tab-buttons {
        display: flex;
        border-bottom: 2px solid var(--primary-color, #2b439b);
    }
    .tab-buttons button {
        flex: 1;
        padding: 10px;
        border: none;
        cursor: pointer;
        background: var(--primary-light, #eef2fb);
        font-size: 16px;
    }
    .tab-buttons button.active {
        background: var(--primary-color, #2b439b);
        color: #fff;
    }
    .tab-content {
        display: none;
        padding: 20px;
        border: 1px solid #ddd;
    }
    .tab-content.active {
        display: block;
    }
</style>
    
<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Referral Program</h1>
    </div>
  </div>
</div>
</section>

<!-- Counter Area -->
<section class="counter-area section-padding">
<div class="container">
<div class="row">
     
<div class="tab-container">
    <div class="tab-buttons">
        <button class="tab-btn active" data-tab="referral-program">Referral Program</button>
        <button class="tab-btn" data-tab="referral-policy">Referral Program Policy</button>
    </div>
        
    <div id="referral-program" class="tab-content active">
        <center>
            <img src="<?php echo base_url('assets/images/');?>6272286.jpg" style="width: 60%;">
            <br><br>
            <h2>Welcome to the Insuraa Referral Program</h2><p>Invite your friends and earn real money!</p>
            <hr>
        </center>
        
        <ul>
            <li>✅ Share your unique referral link with other agents.</li>
            <li>✅ Your referred agent must sign up and purchase the software.</li>
            <li>✅ You will earn a percentage of the purchase amount.</li>
            <li>✅ Every year, when the referred agent renews the software, you will again receive a commission.</li>
            <li>✅ Referral amount will be credited to your bank account via NEFT within 30 days.</li>
            <li>✅ You can track your referral history and earnings in your agent panel.</li>
        </ul>
    </div>
    
    <div id="referral-policy" class="tab-content">    
        <div class="policy">
            <p class="ma0">Last Updated: 01/01/2025</p>
        
            <h2>Referral Program Policy - Insuraa</h2>
            
            <p>Welcome to the <strong>Insuraa Referral Program</strong>. By participating in this program, you agree to comply with the following terms and conditions. Please read them carefully.</p>
            
            <h2>1. Eligibility</h2>
            <p>To participate in the referral program, you must:</p>
            <ul>
                <li>Be a registered agent of Insuraa.</li>
                <li>Have a valid account in good standing.</li>
                <li>Refer only genuine agents who are interested in purchasing the software.</li>
            </ul>
            
            <h2>2. How the Referral Program Works</h2>
            <ul>
                <li>Each agent will receive a unique referral code or link.</li>
                <li>Share the referral link with other agents.</li>
                <li>When the referred agent purchases the software, the referrer will receive a percentage of the software price as a commission.</li>
                <li>Every year, when the referred agent renews the software, the referrer will again receive a commission.</li>
            </ul>
            
            <h2>3. Referral Commission</h2>
            <p>Agents will receive real money as commission based on the following conditions:</p>
            <ul>
                <li>The referred agent must sign up using the referral link and purchase the software.</li>
                <li>The commission percentage will be as per the Insuraa referral policy.</li>
                <li>The same percentage commission will be given every time the referred agent renews the software.</li>
            </ul>
            
            <h2>4. Payment & Withdrawal</h2>
            <ul>
                <li>Referral commission will be transferred to the agent's registered bank account via NEFT.</li>
                <li>The transfer process will take up to **30 days** after the referral is confirmed.</li>
                <li>Minimum payout criteria may apply.</li>
            </ul>
    
            <h2>5. Referral History & Panel</h2>
            <ul>
                <li>Agents can track all their referred users and commissions in the referral history section.</li>
                <li>The referral panel will show total earnings, pending payments, and withdrawal status.</li>
            </ul>
    
            <h2>6. Restrictions</h2>
            <ul>
                <li>Agents cannot refer themselves by creating multiple accounts.</li>
                <li>Fraudulent or fake referrals will result in disqualification from the program.</li>
                <li>Referral commissions are non-transferable and cannot be exchanged for cash in any other way.</li>
            </ul>
            
            <h2>7. Program Modifications</h2>
            <p>Insuraa reserves the right to:</p>
            <ul>
                <li>Modify or discontinue the referral program at any time without prior notice.</li>
                <li>Change commission structures based on company policies.</li>
            </ul>
            
            <h2>8. Contact Us</h2>
            <p>If you have any questions regarding the referral program, please contact us at:</p>
            <p>Email: <a href="mailto:support@insuraa.in">support@insuraa.in</a></p>
            <p>Website: <a href="https://insuraa.in" target="_blank">www.insuraa.in</a></p>
    
        </div>
    </div>

</div>

</div>
</div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $(".tab-btn").click(function () {
            var tabId = $(this).data("tab");

            $(".tab-btn").removeClass("active");
            $(".tab-content").removeClass("active");

            $(this).addClass("active");
            $("#" + tabId).addClass("active");
        });
    });
</script>

</main>