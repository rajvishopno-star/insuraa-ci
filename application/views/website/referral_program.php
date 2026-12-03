<?php i18n_load('referral'); /* text: application/language/<language>/referral_lang.php */ ?>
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
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;"><?php echo t_html('referral.001'); ?></h1>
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
        <button class="tab-btn active" data-tab="referral-program"><?php echo t_html('referral.002'); ?></button>
        <button class="tab-btn" data-tab="referral-policy"><?php echo t_html('referral.003'); ?></button>
    </div>
        
    <div id="referral-program" class="tab-content active">
        <center>
            <img src="<?php echo base_url('assets/images/');?>6272286.jpg" style="width: 60%;">
            <br><br>
            <h2><?php echo t_html('referral.004'); ?></h2><p><?php echo t_html('referral.005'); ?></p>
            <hr>
        </center>
        
        <ul>
            <li><?php echo t_html('referral.006'); ?></li>
            <li><?php echo t_html('referral.007'); ?></li>
            <li><?php echo t_html('referral.008'); ?></li>
            <li><?php echo t_html('referral.009'); ?></li>
            <li><?php echo t_html('referral.010'); ?></li>
            <li><?php echo t_html('referral.011'); ?></li>
        </ul>
    </div>
    
    <div id="referral-policy" class="tab-content">    
        <div class="policy">
            <p class="ma0"><?php echo t_html('referral.012'); ?></p>
        
            <h2><?php echo t_html('referral.013'); ?></h2>
            
            <p><?php echo t_html('referral.014'); ?></p>
            
            <h2><?php echo t_html('referral.015'); ?></h2>
            <p><?php echo t_html('referral.016'); ?></p>
            <ul>
                <li><?php echo t_html('referral.017'); ?></li>
                <li><?php echo t_html('referral.018'); ?></li>
                <li><?php echo t_html('referral.019'); ?></li>
            </ul>
            
            <h2><?php echo t_html('referral.020'); ?></h2>
            <ul>
                <li><?php echo t_html('referral.021'); ?></li>
                <li><?php echo t_html('referral.022'); ?></li>
                <li><?php echo t_html('referral.023'); ?></li>
                <li><?php echo t_html('referral.024'); ?></li>
            </ul>
            
            <h2><?php echo t_html('referral.025'); ?></h2>
            <p><?php echo t_html('referral.026'); ?></p>
            <ul>
                <li><?php echo t_html('referral.027'); ?></li>
                <li><?php echo t_html('referral.028'); ?></li>
                <li><?php echo t_html('referral.029'); ?></li>
            </ul>
            
            <h2><?php echo t_html('referral.030'); ?></h2>
            <ul>
                <li><?php echo t_html('referral.031'); ?></li>
                <li><?php echo t_html('referral.032'); ?></li>
                <li><?php echo t_html('referral.033'); ?></li>
            </ul>
    
            <h2><?php echo t_html('referral.034'); ?></h2>
            <ul>
                <li><?php echo t_html('referral.035'); ?></li>
                <li><?php echo t_html('referral.036'); ?></li>
            </ul>
    
            <h2><?php echo t_html('referral.037'); ?></h2>
            <ul>
                <li><?php echo t_html('referral.038'); ?></li>
                <li><?php echo t_html('referral.039'); ?></li>
                <li><?php echo t_html('referral.040'); ?></li>
            </ul>
            
            <h2><?php echo t_html('referral.041'); ?></h2>
            <p><?php echo t_html('referral.042'); ?></p>
            <ul>
                <li><?php echo t_html('referral.043'); ?></li>
                <li><?php echo t_html('referral.044'); ?></li>
            </ul>
            
            <h2><?php echo t_html('referral.045'); ?></h2>
            <p><?php echo t_html('referral.046'); ?></p>
            <p><?php echo t_html('referral.047'); ?> <a href="mailto:support@insuraa.in"><?php echo t_html('referral.048'); ?></a></p>
            <p><?php echo t_html('referral.049'); ?> <a href="https://insuraa.in" target="_blank"><?php echo t_html('referral.050'); ?></a></p>
    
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