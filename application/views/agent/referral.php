<style>
.activespan{
    background-color: #ffffff;
    color: #222;
    padding: 3px 9px;
    border-radius: 4px;
    font-weight: 600;
    position: absolute;
    right: 10px;
    margin-top: -5px;
}
.ppp{
    text-align: left;
    font-size: 20px;
}
.aaa{
    border-top: 1px solid #ddd;
}
.aaa a{
    width: 100% !important;
    height: 41px !important;
    margin-top: 10px !important;
    padding: 7px !important;
    font-size: 18px !important;
}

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
    font-size: 16px;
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
    line-height: 20px;
    padding: 0 2px;
    width: 95px;
    margin-bottom: 13px;
    margin-right: 0px;
}

.a2a_default_style .a2a_counter img, .a2a_default_style .a2a_dd, .a2a_default_style .a2a_svg {
    float: left;
    width: 80px;
    height: 59px;
    padding: 10px 20px;
}

.aaa{
    margin-bottom: 20px;
    font-size: 20px !important;
    width: 300px;
    height: 50px;
    padding: 10px;
    margin-top: 4px;
}
.bxx{
    border-radius: 4px;
    padding: 10px;
    color: #fff;
    height: 75px;
}
.bxx h2{
    font-size: 50px;
    position: absolute;
    margin-top: -2px;
    font-weight: 700;
    margin-left: 15px;
}
.bxx span{
    position: absolute;
    left: 24px;
    font-size: 24px;
    margin-top: 5px;
}
.bxx p{
    margin-top: 10px;
    position: absolute;
    right: 30px;
    font-size: 20px;
}
.box1{
    background-color: #e60023;
}
.box2{
    background-color: #12af0a;
}
.box3{
    background-color: #007bb5;
}
</style>
<style>
    .tab-container {
        width: 100%;
        margin: -30px 0 40px;
    }
    .tab-buttons {
        display: flex;
        border-bottom: 2px solid #29449c;
    }
    .tab-buttons button {
        flex: 1;
        padding: 10px;
        border: none;
        cursor: pointer;
        background: #eef0f7;
        font-size: 16px;
    }
    .tab-buttons button.active {
        background: #29449c;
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
    .boxxxx{
        margin: -26px -12px -12px;
    }
.box-body .table thead th {
    border-bottom: 1px solid #ffffff !important;
    border: none;
    background-color: #29449c;
}
.table>caption+thead>tr:first-child>td, .table>caption+thead>tr:first-child>th, .table>colgroup+thead>tr:first-child>td, .table>colgroup+thead>tr:first-child>th, .table>thead:first-child>tr:first-child>td, .table>thead:first-child>tr:first-child>th {
    border-top: 0;
    font-weight: 600;
    color: #ffffff !important;
    border-right: 1px solid #f0edfaa6;
    padding: 10px;
}
.box-body .table tbody td {
    border: none;
    padding: 10px 10px;
    letter-spacing: .2px;
}
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <?php
        $referral = $this->db->select("refer")->where("id",$_SESSION['dcard_id'])->get("tbl_admin")->row_array();
        $url = base_url().'register?code='.$referral['refer'];
        $referral = $this->db->select("*")->where("admin_id",$_SESSION['dcard_id'])->get("referral_program")->result_array();
    ?>
    <div class="col-md-4 col-xs-4">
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
    
    
    <div class="col-md-8 col-xs-8">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"> My Referral Amount</h3>
        </div>
        <div class="box-body">
           <div class="row" style="padding: 0px 15px 15px;">
              <div class="col-md-4">
                  <div class="box1 bxx">
                      <span>₹</span>
                      <h2>10</h2>
                      <p>Payment is due</p>
                  </div>
              </div> 
              <div class="col-md-4">
                  <div class="box2 bxx">
                      <span>₹</span>
                      <h2>10</h2>
                      <p>Payment is paid</p>
                  </div>
              </div> 
              <div class="col-md-4">
                  <div class="box3 bxx">
                      <h2 style="margin-left: 5px;">10</h2>
                      <p>Total referrals</p>
                  </div>
              </div> 
           </div>
        </div>
      </div>
      
      <div class="box" style="margin-top:20px">
        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-btn active" data-tab="referral-program">Referrals List</button>
                <button class="tab-btn" data-tab="referral-policy">Transaction History</button>
            </div>
            <div id="referral-program" class="tab-content active">
                <?php 
                    $enquiry = $this->db->select('*')->where('cid',$this->session->userdata('id'))->get('tbl_enquiry')->result_array();
                ?>
                <div class="box-body boxxxx">
                  <?php if($enquiry){ ?>
                  <table id="userTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                      <th>No</th>
                      <th>Name</th>
                      <th>Number</th>
                      <th>Interested</th>
                      <th>Message</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>            
                        <?php foreach ($enquiry as $k => $v): ?>
                            <tr>
                              <td><?php echo $k+1; ?></td>
                              <td><?php echo $v['name'];?></td>
                              <td><?php echo $v['number'];?></td>
                              <td>
                                  <?php if($v['service'] == 1){ ?>
                                    Insurance
                                  <?php }elseif($v['service'] == 2){ ?>
                                    Investment
                                  <?php }elseif($v['service'] == 3){ ?>
                                    Loan
                                  <?php } ?>
                              </td>
                              <td><p style="max-width:300px;margin:0px"><?php echo $v['message'];?></p></td>
                              <td><?php echo date('d/m/Y', strtotime($v['date'])); ?></td>
                              <td><button type="button" class="btn btn-danger" onclick="removeFunc(<?php echo $v['id'];?>)" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                  </table>
                  <?php }else{ ?>
                    <center>
                        <img src="<?php echo base_url();?>assets/images/nodata.webp" style="width:200px;margin:100px;">
                    </center>
                  <?php } ?>
                </div>
            </div>
            <div id="referral-policy" class="tab-content">    
                <?php 
                    $enquiry = $this->db->select('*')->where('cid',$this->session->userdata('id'))->get('tbl_enquiry')->result_array();
                ?>
                <div class="box-body boxxxx">
                  <?php if($enquiry){ ?>
                  <table id="userTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                      <th>No</th>
                      <th>Name</th>
                      <th>Number</th>
                      <th>Interested</th>
                      <th>Message</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>            
                        <?php foreach ($enquiry as $k => $v): ?>
                            <tr>
                              <td><?php echo $k+1; ?></td>
                              <td><?php echo $v['name'];?></td>
                              <td><?php echo $v['number'];?></td>
                              <td>
                                  <?php if($v['service'] == 1){ ?>
                                    Insurance
                                  <?php }elseif($v['service'] == 2){ ?>
                                    Investment
                                  <?php }elseif($v['service'] == 3){ ?>
                                    Loan
                                  <?php } ?>
                              </td>
                              <td><p style="max-width:300px;margin:0px"><?php echo $v['message'];?></p></td>
                              <td><?php echo date('d/m/Y', strtotime($v['date'])); ?></td>
                              <td><button type="button" class="btn btn-danger" onclick="removeFunc(<?php echo $v['id'];?>)" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                  </table>
                  <?php }else{ ?>
                    <center>
                        <img src="<?php echo base_url();?>assets/images/nodata.webp" style="width:200px;margin:100px;">
                    </center>
                  <?php } ?>
                </div>
            </div>
        </div> 
      </div>
    </div>
    
  </div>
</section>
<br><br>
</div>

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

<script async src="https://static.addtoany.com/menu/page.js"></script>
<script type="text/javascript">
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  $temp.remove();
  toastr.success('successfully link copied.');
}
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("#Referral").addClass('active');
});
</script>