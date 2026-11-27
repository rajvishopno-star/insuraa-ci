<style>
    .card{
        background-color: #ffffff;
        padding: 10px;
        border: 1px solid #d2d6de;
        text-align: center;
    }
    .box-body {
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-bottom-right-radius: 3px;
        border-bottom-left-radius: 3px;
        padding: 20px 7px 7px;
    }
    h2{
        font-size: 14px;
        margin-bottom: 15px;
    }
    .ma107 {
        margin: 20px;
    }
.p2 {
    color: #222;
    border: 2px solid #29449c;
    padding: 13.6px;
    height: 50px;
    overflow: hidden;
    line-height: 18px;
    font-weight: 600;
    text-align: left;
    border-radius: 7px;
    font-size: 20px;
    background-color: #29449c14;
}
#copylink {
    background-color: #29449c;
    color: #fff;
    padding: 14px;
    font-size: 18px;
    position: absolute;
    margin-top: -55px;
    height: 41px;
    line-height: 11px;
    cursor: pointer;
    right: 25px;
    border-radius: 5px;
}
.a2a_default_style:not(.a2a_flex_style) a {
    float: left;
    line-height: 16px;
    padding: 0 2px;
    width: 100px;
    margin-bottom: 15px;
    margin-right: 10px;
}
.a2a_default_style .a2a_counter img, .a2a_default_style .a2a_dd, .a2a_default_style .a2a_svg {
    float: left;
    width: 90px;
    height: 75px;
    padding: 13px 20px;
}
.aaa{
    margin-bottom: 20px;
    font-size: 20px !important;
    width: 300px;
    height: 50px;
    padding: 10px;
    margin-top: 4px;
}

.anaimg{
    width: 140px;
    position: absolute;
}
.analyticsdiv{
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 10px;
    margin-top: 20px;
}
.aaa2 {
    margin-left: 155px;
    margin-top: 7px;
    margin-bottom: 10px;
    margin-right: 8px;
}
.aaa2 p{
        margin: 0px;
    margin-top: 10px;
}
.alert-primary{
        background-color: #e8eaf4 !important;
    color: #222 !important;
    font-size: 16px;
    padding: 10px;
    border: 1px solid #29449c2b;
}
.ddttll h3{
    margin: 0px;
    margin-bottom: 10px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 10px;
    font-weight: 600;
    color: #222;
    font-size: 30px;
}
.fa22{
    font-size: 22px;
    font-weight: 600;
}
.off{
    color: #ffffff;
    background-color: #00c300;
    padding: 2px 10px;
    border-radius: 100px;
    font-size: 17px;
}
.ddttll a{
    width: fit-content;
    font-size: 20px !important;
    height: 50px;
    padding: 11px;
    letter-spacing: 1px;
    margin-top: 0px;
}
.spoffer{
    width: 250px;
    position: absolute;
    right: 0;
    background-color: #fff;
    z-index: 999999;
    bottom: 30px;
}
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">QR Code</h3>
        </div>
        <div class="box-body" style="text-align: center;">
            <?php
                $url = base_url().@$card['id'].'/'.@$card['url'];
            ?>
            <img src="https://qrcode.tec-it.com/API/QRCode?data=<?php echo @$url;?>%2F&choe=UTF-8" title="Link to Dcard" style="width: 300px;border: 1px solid;padding: 10px;border-radius:4px" />
            <br>
            <a href="<?php echo base_url('agent/download?img=https://qrcode.tec-it.com/API/QRCode?data='.@$url.'%2F&choe=UTF-8');?>" style="" class="btn btn-success aaa"><i class="fa fa-download" aria-hidden="true"></i> &nbsp; Download QR Code</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Copy & Share Link</h3>
        </div>
        <div class="box-body" style="padding:20px">
            <p class="p2" id="p2"><?php echo $url;?></p>
            <span id="copylink" onclick="copyToClipboard('#p2')">Copy Link</span>
            
            <hr>
            
            <!-- AddToAny BEGIN -->
            <div class="a2a_kit a2a_kit_size_32 a2a_default_style" data-a2a-url="<?= $url; ?>">
            <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
            <a class="a2a_button_facebook"></a>
            <a class="a2a_button_email"></a>
            <a class="a2a_button_pinterest"></a>
            <a class="a2a_button_whatsapp"></a>
            <a class="a2a_button_facebook_messenger"></a>
            <a class="a2a_button_telegram"></a>
            <a class="a2a_button_copy_link"></a>
            <a class="a2a_button_twitter"></a>
            <a class="a2a_button_wechat"></a>
            <a class="a2a_button_wordpress"></a>
            <a class="a2a_button_outlook_com"></a>
            <a class="a2a_button_line"></a>
            <a class="a2a_button_linkedin"></a>
            <a class="a2a_button_sms"></a>
            </div>
            <script defer src="https://static.addtoany.com/menu/page.js"></script>

        </div>
      </div>
    </div>
    
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title">NFC Card + Standee</h3>
            </div>
            <div class="box-body" style="padding: 15px;">
            <div class="row">
                <img src="https://i.ibb.co/ZzMLM8z7/360-F-659785322-uj1v-Yh5-FVSEGCCBeuav4ei-RYGjk-Nh-Igs.jpg" class="spoffer">
                <div class="col-md-3">
                    <img src="https://i.ibb.co/Tx4j4Dcj/nfc-google-review-standy-and-card-for-your-business-500x500.webp" class="img-thumbnail">
                </div>
                <div class="col-md-9 ddttll">
                    <h3>NFC Card + Standee</h3>
                    <p class="fa22">₹ 500/- <del>₹1000</del> &nbsp; <span class="off">50% Off</span></p>
                    <p>⭐⭐⭐⭐⭐ 400+ Reviews</p>    
                  
                    <p style="margin-top: 10px;"><b>Benefits of NFC Card + Standee for Business Growth:</b></p>
                    
                    <ul style="list-style: none; padding: 0;font-size: 16px;">
                        <li><b>✅ Instant Contact Sharing:</b> Easily share your contact details with a simple tap, eliminating the need for paper business cards.</li>
                        <li><b>✅ Professional Branding:</b> A customized NFC card and standee enhance your brand image and credibility.</li>
                        <li><b>✅ Easy Access to Information:</b> Customers can quickly access your website, portfolio, or social media just by scanning.</li>
                        <li><b>✅ Cost-Effective & Eco-Friendly:</b> Reduces the need for printed materials, saving costs and supporting sustainability.</li>
                        <li><b>✅ Increased Engagement:</b> Interactive NFC technology helps attract and retain customers effortlessly.</li>
                    </ul>
                    
                    <p style="margin-top: 20px;">
                        For NFC Card + Standee, call or message us on this number.
                    </p>
                    <a href="https://wa.me/7016268071?text=I%20want%20to%20order%20NFC%20Card%20+%20Standee." class="btn btn-primary">
                        &nbsp; <i class="fa fa-phone"></i> &nbsp; Call & Whatsapp : 7016268071 &nbsp;
                    </a>

                </div>
            </div>
            </div>
        </div>
    </div>
    
  </div>
</section>
<br><br>
</div>

<script async src="https://static.addtoany.com/menu/page.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    $("#Mycardcopy").addClass('active');
});
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  $temp.remove();
  toastr.success('successfully link copied.');
}
</script>