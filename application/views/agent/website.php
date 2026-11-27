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
    min-width: 200px;
    background-color: #29449c;
    color: #fff;
    padding: 14px;
    font-size: 18px;
    position: absolute;
    margin-top: -55px;
    height: 41px;
    line-height: 11px;
    cursor: pointer;
    right: 27px;
    border-radius: 5px;
}
.howto{
    text-align: left;
}
.bxx1{
    text-align: center;
    line-height: 40px;
    font-size: 20px;
    background-color: #0ca25e14;
    padding: 15px;
    border-radius: 10px;
    color: #222 !important;
}
.bxx2{
    text-align: center;
    line-height: 40px;
    font-size: 20px;
    background-color: #cd41301c;
    padding: 15px;
    border-radius: 10px;
    color: #222 !important;
}
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <div class="col-md-12 col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Demo Website</h3>
        </div>
        <div class="box-body" style="text-align: center;padding: 20px;">
            <a href="<?php echo 'web1.'.base_url();?>" class="btn btn-success" target="_blank">Demo Website 1 &nbsp; <i class="fa fa-arrow-right"></i></a>
            &nbsp; &nbsp; 
            <a href="<?php echo 'web2.'.base_url();?>" class="btn btn-success" target="_blank">Demo Website 2 &nbsp; <i class="fa fa-arrow-right"></i></a>
            &nbsp; &nbsp; 
            <a href="<?php echo 'web3.'.base_url();?>" class="btn btn-success" target="_blank">Demo Website 3 &nbsp; <i class="fa fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
      
      
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Connect Domain</h3>
        </div>
        <div class="box-body" style="text-align: center;">
            <div style="padding: 0px 15px;">
                <?php
                    $ip = '88.222.245.224';
                ?>
                <p class="p2" id="p2"><?php echo $ip;?></p>
                <span id="copylink" onclick="copyToClipboard('#p2')">Copy A Record</span>
            </div>
            
            <hr>
            
            <div class="howto">
                <h2 style="font-size:20px;font-weight: 600;text-align: center;">How To Connect Domain ?</h2>
                
                <div class="tabs">
                    <button class="tablink active" onclick="openTab(event, 'hostinger')">Hostinger</button>
                    <button class="tablink" onclick="openTab(event, 'godaddy')">GoDaddy</button>
                    <button class="tablink" onclick="openTab(event, 'namecheap')">Namecheap</button>
                    <button class="tablink" onclick="openTab(event, 'google')">Google Domains</button>
                    <button class="tablink" onclick="openTab(event, 'bluehost')">Bluehost</button>
                    <button class="tablink" onclick="openTab(event, 'cloudflare')">Cloudflare</button>
                </div>
                <div id="hostinger" class="tabcontent" style="display: block;">
                    <p><b>Hostinger</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://support.hostinger.com/en/articles/4468886-how-to-manage-a-records" target="_blank">How to Add A Record in Hostinger</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in Hostinger:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://www.hostinger.in/login" target="_blank">Hostinger account</a>.</p>  
                    <p>2. Navigate to <b>hPanel > Domains</b> and select your domain.</p>  
                    <p>3. Click on <b>DNS / Manage DNS</b>.</p>  
                    <p>4. Look for the <b>A Record</b> section.</p>  
                    <p>5. Add a new A Record or edit the existing one:</p>  
                    <ul>
                        <li><b>Host:</b> @ (or leave blank)</li>
                        <li><b>Points to:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>TTL:</b> Default (14400 or auto)</li>
                    </ul>  
                    <p>6. <b>Save changes</b> and wait for propagation (can take up to 24 hours).</p>  
                    
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify if your A Record is updated.</p>
                </div>
                
                <div id="godaddy" class="tabcontent">
                    <p><b>GoDaddy</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://www.godaddy.com/help/add-an-a-record-19238" target="_blank">How to Add A Record in GoDaddy</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in GoDaddy:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://sso.godaddy.com/login" target="_blank">GoDaddy account</a>.</p>
                    <p>2. Navigate to <b>My Products > Domains</b> and select your domain.</p>
                    <p>3. Click on <b>Manage DNS</b>.</p>
                    <p>4. Find the <b>A Record</b> section.</p>
                    <p>5. Add a new A Record or edit the existing one:</p>
                    <ul>
                        <li><b>Host:</b> @ (or leave blank)</li>
                        <li><b>Points to:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>TTL:</b> Default (1 Hour or auto)</li>
                    </ul>
                    <p>6. <b>Save changes</b> and wait for DNS propagation.</p>
                
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify.</p>
                </div>
                
                <div id="namecheap" class="tabcontent">
                    <p><b>Namecheap</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://www.namecheap.com/support/knowledgebase/article.aspx/319/2237/how-to-set-up-an-a-record-for-your-domain" target="_blank">How to Add A Record in Namecheap</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in Namecheap:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://www.namecheap.com/myaccount/login/" target="_blank">Namecheap account</a>.</p>
                    <p>2. Go to <b>Domain List</b> and click <b>Manage</b> next to your domain.</p>
                    <p>3. Click on <b>Advanced DNS</b>.</p>
                    <p>4. Locate the <b>A Record</b> section.</p>
                    <p>5. Add/Edit the A Record:</p>
                    <ul>
                        <li><b>Host:</b> @</li>
                        <li><b>Points to:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>TTL:</b> Automatic</li>
                    </ul>
                    <p>6. <b>Save changes</b> and wait for DNS propagation.</p>
                
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify.</p>
                </div>
                
                <div id="google" class="tabcontent">
                    <p><b>Google Domains</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://support.google.com/a/answer/2579934?hl=en" target="_blank">How to Add A Record in Google Domains</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in Google Domains:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://domains.google.com/" target="_blank">Google Domains account</a>.</p>
                    <p>2. Select your domain and go to <b>DNS</b>.</p>
                    <p>3. Scroll to <b>Custom resource records</b>.</p>
                    <p>4. Add/Edit an <b>A Record</b>:</p>
                    <ul>
                        <li><b>Host:</b> @</li>
                        <li><b>Points to:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>TTL:</b> Default</li>
                    </ul>
                    <p>5. <b>Save changes</b> and wait for propagation.</p>
                
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify.</p>
                </div>
                
                <div id="bluehost" class="tabcontent">
                    <p><b>Bluehost</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://www.bluehost.com/help/article/dns-records-explained#ARecord" target="_blank">How to Add A Record in Bluehost</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in Bluehost:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://www.bluehost.com/web-hosting/login" target="_blank">Bluehost account</a>.</p>
                    <p>2. Go to <b>Domains</b> and select your domain.</p>
                    <p>3. Click on <b>DNS Zone Editor</b>.</p>
                    <p>4. Locate the <b>A Record</b> section.</p>
                    <p>5. Add/Edit the A Record:</p>
                    <ul>
                        <li><b>Host:</b> @</li>
                        <li><b>Points to:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>TTL:</b> Default (4 Hours or auto)</li>
                    </ul>
                    <p>6. <b>Save changes</b> and wait for propagation.</p>
                
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify.</p>
                </div>
                
                <div id="cloudflare" class="tabcontent">
                    <p><b>Cloudflare</b></p>
                    <p>✅ <b>Guide:</b> <a href="https://developers.cloudflare.com/dns/manage-dns-records/how-to/create-dns-records/" target="_blank">How to Add A Record in Cloudflare</a></p>
                    
                    <p>✅ <b>Steps to Add A Record in Cloudflare:</b></p>
                    
                    <p>1. <b>Login</b> to your <a href="https://dash.cloudflare.com/login" target="_blank">Cloudflare account</a>.</p>
                    <p>2. Select your domain and go to <b>DNS Management</b>.</p>
                    <p>3. Click <b>Add Record</b>.</p>
                    <p>4. Add/Edit an <b>A Record</b>:</p>
                    <ul>
                        <li><b>Type:</b> A</li>
                        <li><b>Name:</b> @</li>
                        <li><b>IPv4 Address:</b> Your IP address (e.g., <b>88.222.245.224</b>)</li>
                        <li><b>Proxy Status:</b> DNS Only</li>
                        <li><b>TTL:</b> Auto</li>
                    </ul>
                    <p>5. <b>Save changes</b> and wait for propagation.</p>
                
                    <p>🔍 <b>Check Propagation:</b> Use <a href="https://dnschecker.org/" target="_blank">DNS Checker</a> to verify.</p>
                </div>


            </div>
            
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-md-6">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-phone"></i> Contact Insuraa</h3>
            </div>
            <div class="box-body" style="padding:20px">
                <center>
                    <img src="<?php echo base_url('assets/');?>customer-support.avif" style="width:265px">
                    <h3 style="margin-bottom: 20px;text-align: center;line-height: 35px;margin-top:-10px">After adding or updating the A Record,<br> Please contact the Insuraa team for further assistance.</h3>
                </center>
                <hr>
                <div class="col-md-6" style="padding-left: 0px;margin-bottom:-10px">
                    <p class="bxx1">
                        <b><i class="fa fa-whatsapp fa-2x"></i> <br>
                        Call & WhatsApp</b> <br>
                        <a href="tel:8866779008" style="color: #222;">+91 8866779008</a> <br>
                        <a href="https://wa.me/8866779008?text=Please%20connect%20my%20domain" target="_blank" class="btn btn-success" style="width: 100%;">WhatsApp</a>
                    </p>
                </div>
                <div class="col-md-6" style="padding-right: 0px;margin-bottom:-10px">
                    <p class="bxx2">
                        <b><i class="fa fa-envelope-o fa-2x"></i><br>
                        Email:</b>  <br>
                        <a href="mailto:contact@insuraa.in?subject=Domain%20Connection%20Request&body=Please%20connect%20my%20domain."  style="color: #222;">
                            contact@insuraa.in
                        </a> <br>
                        <a href="mailto:contact@insuraa.in?subject=Domain%20Connection%20Request&body=Please%20connect%20my%20domain." target="_blank" class="btn btn-danger" style="width: 100%;">Email</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
  </div>
</section>
<br><br>
</div>

<style>
    .tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 10px;
    }
    .tablink {
        background-color: #f1f1f1;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        margin: 3px;
        border-radius: 5px;
    }
    .tablink.active {
        background-color: #29449c;
        color: #fff;
    }
    .tabcontent {
        display: none;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }
    .tabcontent:first-child {
        display: block;
    }
</style>

<script>
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        document.getElementById(tabName).style.display = "block";

        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        evt.currentTarget.classList.add("active");
    }
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("#Website").addClass('active');
});
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  $temp.remove();
  toastr.success('Successfully A Record Copied.');
}
</script>