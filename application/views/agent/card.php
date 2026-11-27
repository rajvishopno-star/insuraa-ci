<?php 
    if($this->session->flashdata('success_edit_vcard')){
        echo "<script> setTimeout(function(){ toastr.success('successfully update card'); }, 1000);</script>";
    }    
?>
<?php 
    if($this->session->flashdata('error')){
        echo "<script>setTimeout(function(){ toastr.error('something went wrong, please try again'); }, 1000);</script>";
    }
?>
<?php 
    if($this->session->flashdata('success')){
        echo "<script>setTimeout(function(){ toastr.success('successfully created your dcard :)'); }, 1000);</script>";
    }
?>

<style type="text/css">
.table-earning thead th{
    text-align: unset !important;
}
.au-card{
    background: #fcfcfc !important;
}
.login-form{
    padding: 15px 25px 25px;
}
.login-form input, .login-form select, .login-form textarea{
    height: 50px;
    padding: 0 10px;
    width: 100%;
    border-radius: 0;
    border: 1px solid #ccc;
    margin-bottom: 10px;
    color: #000000;
    font-weight: 600;
    font-size: 16px;
}
.statistic {
    padding-top: 0px;
}
input[type="file"] {
    padding: 5px 6px !important;
}
textarea{
    padding: 5px 10px !important;
    height: 90px !important;
}
.fancy-checkbox-label>input[type=checkbox]{position:absolute;opacity:0;cursor:inherit}.fancy-checkbox-label{font-weight:400;cursor:pointer}.fancy-checkbox:before{font-family:FontAwesome;content:"\f00c";background:#fff;color:transparent;border:2px solid #555;border-radius:3px;z-index:1}.fancy-checkbox-label:hover>.fancy-checkbox:before,input:focus+.fancy-checkbox:before{border-color:#555}.fancy-checkbox-label:hover>input:not(:checked)+.fancy-checkbox:before{color:#555}input:checked+.fancy-checkbox:before{color:#fff;background:#555;border-color:#555}.fancy-checkbox-img:before{position:absolute;margin:3px;line-height:normal}input:checked+.fancy-checkbox-img+img{transform:scale(.9);box-shadow:0 0 5px #555;border-radius:4px}@media screen and (max-width:767px){.col-sm-6{width:50%;float:left}}
.pcleftbo{border-right:1px solid #222;}
.widget-desc li {
    display: inline-block;
}
.widget-desc a {
    width: auto;
    min-width: 37px!important;
    padding: 0 10px!important;
    cursor: pointer;
}
.widget-desc a {
    font-size: 12px;
    padding: 0;
    width: 35px !important;
    height: 35px !important;
    border: 2px solid #fff;
    font-weight: 700;
    text-align: center;
    line-height: 50px;
    border-radius: 50px;
}
.widget-desc a.active {
    border: 3px solid #222 !important;
    color: #fff !important;
    border-radius: 50px;
}
.widget-desc a.active2 {
    background-color: #4CAF50;
}
#colorcode{
    margin-top:30px;
    margin-bottom: 30px;
    padding: 15px 0px 10px;
}
#colorcode2{
    margin-top:30px;
    margin-bottom: 30px;
    padding: 15px 0px 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
}
#wp_msg{
    padding: 15px 0px 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
}
.namename {
    position: absolute;
    background-color: #000;
    font-size: 12px;
    color: #fff;
    padding: 0px 5px;
    margin-top: -10px;
    margin-left: 8px;
    border-radius: 4px;
}
@media only screen and (max-width: 600px) {
    .moboboma{
        border-right:none;
        margin-bottom:15px;
    }
    .container-fluid>.row>.col-sm-12 {
        padding-right: 0px;
        padding-left: 0px;
    }
    .login-form {
        padding: 15px 15px 0px;
    }
    .au-card{
        padding: 0px !important;
        border-radius: 0px;
    }
    .chart-percent-card {
        margin-bottom: 0px;
    }
    .ma-7{
        margin-bottom: -7px;
    }
    .ma-30{
        margin-top: 30px !important;
    }
    #logotype{height: 85px !important;line-height: 120px !important;margin-top: 20px !important;}
    .col-xm-6{
        float: left;
    }
    .ma1520{
        margin-bottom: 15px !important;
        margin-top: 20px !important;
    }
    #colorcode2 {
        margin-top: 15px;
        margin-bottom: 15px;
    }
}
.login-form input, .login-form select, .login-form textarea{
    margin-bottom: 25px;
}
.mabo25{
    margin-bottom: 25px;
}
.iffmm{
    width: 100%;
    min-height:500px;
    border: 1px solid #ddd;
    border-radius: 10px 10px 0px 0px;
}
.bbrrdd{
    padding: 0px;
    border: 1px solid #ddd;
    border-radius: 10px;
}
.ma1020{
    margin-top: 10px;
    margin-bottom: 20px;
}
.dflex{
    display: flex;
}
.left15{
    left: 15px;
}
.cover_img{
    width: 175px;
    height: 50px;
    position: absolute;
    margin-top: -55px;
    right: 25px;
}
@media only screen and (max-width: 600px) {
  .bbrrdd {
    margin-bottom: 20px;
  }
  .iffmm {
    width: 100%;
    min-height: 300px;
  }
  #colorcode {
        margin-top: -5px;
        margin-bottom: 15px;
        padding: 15px 0px 10px;
    }
  .btn-group-lg>.btn, .btn-lg {
    padding: 5px 10px;
    font-size: 16px;
  }
  .pcview{
      display:none !important;
  }
  #colorcode2 {
    margin-top: 15px;
    margin-bottom: 15px;
}
.login-form input, .login-form select, .login-form textarea {
    margin-bottom: 15px;
}
.mbcss{
    margin-bottom: -5px !important;
    margin-top: -5px !important;
}
.twobtn{
    
}
.twobtn a{
    width: 49% !important;
}
.onebtn a{
   width: 98% !important; 
}
.onebtn{
    text-align: left;
    margin-top: -12px;
    margin-bottom: 24px;
    border-bottom: 2px solid #ddd;
    padding-bottom: 24px;
}
.login-form input, .login-form select, .login-form textarea{
    margin-bottom: 25px;
    border-radius: 4px;
    border: 1px solid #ededed;
    box-shadow: 2px 7px 21px -10px rgb(28 29 30 / 40%);
}
.mobilefooter{
    margin-bottom: 78px;
}
}
.ma1020 {
    margin-top: 10px;
    margin-bottom: 15px;
}
.bbrrdd {
    padding: 0px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: #fff;
    text-align: center;
}
.twobtn a.first{
    width: 49%;
    margin-right: 15px;
}
.twobtn a{
    width: 49%;
}
.ma1020{
    width: 94%;
}
button.btn.btn-primary {
    background-color: rgb(41 68 156);
    border-color: #29449c;
}
#colorcode {
    margin-top: 0px;
    margin-bottom: 30px;
    padding: 15px 0px 10px;
}
.col-md-7{
    background-color: #fff;
    padding: 15px 0px;
}
.col-md-5{
    padding: 15px 0px;
    background-color: #fff;
    border-right: 1px solid #ddd;
}
input[type="file"] {
    padding: 13px !important;
}
.dflex select{
    width: 275px !important;
}
#wp_msg,#colorcode{
    border-radius: 0px !important;
}

#colorcode ul {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 10px; /* Circles ke beech gap */
}

#colorcode ul li {
    display: inline-block;
}

#colorcode ul li a {
    display: inline-block;
    width: 40px;
    height: 40px;
    border-radius: 50%; /* Circle shape */
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

#colorcode ul li a.active {
    border-color: #000; /* Active color border */
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    transform: scale(1.1);
}

#colorcode ul li a:hover {
    opacity: 0.8;
}
#colorcode {
    margin-top: 0px;
    margin-bottom: 30px;
    padding: 15px 10px 0px;
}
.login-form input, .login-form select, .login-form textarea{
    border-radius: 0px !important;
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
.aaa {
    margin-left: 155px;
    margin-top: 7px;
    margin-bottom: 10px;
    margin-right: 8px;
}
.aaa p{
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
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<section class="content">

<div class="login-form" style="padding: 5px 20px;margin-bottom:50px">
<form action="<?php echo base_url('agent/edit_myvcard');?>" method="post" enctype="multipart/form-data">
  <div class="row">
  <div class="col-md-5">
    <div class="col-md-12 pcview">
        <select name="theme" style="width: 100%;" onchange="activeTheme(this.value);">
            <option value="">Select Theme </option>
            <option value="1" <?php echo (@$card['theme']=='card1')?'selected':'';?>>Theme 1</option>
            <option value="2" <?php echo (@$card['theme']=='card2')?'selected':'';?>>Theme 2</option>
        </select>
    </div> 
    <div class="col-md-12">
        <input type="hidden" name="color" id="color" value="<?php echo @$card['color'];?>">
        <h2 style="font-size: 18px;font-weight: 600 !important;margin-bottom:10px;margin-top: -10px;">Theme Color</h2>
        <div class="widget-desc bbrrdd" id="colorcode">
            <ul>
                <li><a class="<?php echo (@$card['color']=='color1')?'active':'';?>" id="colorcode_color1" style="background-color:#8f60de;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color2')?'active':'';?>" id="colorcode_color2" style="background-color:#3a59ae;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color3')?'active':'';?>" id="colorcode_color3" style="background-color:#628af8;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color4')?'active':'';?>" id="colorcode_color4" style="background-color:#6dd3c7;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color5')?'active':'';?>" id="colorcode_color5" style="background-color:#3bb55d;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color6')?'active':'';?>" id="colorcode_color6" style="background-color:#ffc631;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color7')?'active':'';?>" id="colorcode_color7" style="background-color:#ff8c39;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color8')?'active':'';?>" id="colorcode_color8" style="background-color:#ea3a2e;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color9')?'active':'';?>" id="colorcode_color9" style="background-color:#ee85dd;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color10')?'active':'';?>" id="colorcode_color10" style="background-color:#4a4a4a;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color11')?'active':'';?>" id="colorcode_color11" style="background-color:#B0CB1F;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color12')?'active':'';?>" id="colorcode_color12" style="background-color:#C56B35;" onclick="clickAtt(this.id);"></a></li>
                <li><a class="<?php echo (@$card['color']=='color13')?'active':'';?>" id="colorcode_color13" style="background-color:#782d89;" onclick="clickAtt(this.id);"></a></li>
            </ul>
        </div>
    </div>
    <script>
        function activeTheme(theme) {
            $.ajax(
            {
              url:"<?php echo base_url('agent/edit_theme');?>",
              data:{theme:theme},
              type:'POST',
              success:function(response)
              {
                 toastr.success('successfully update card'); 
                 setTimeout(function(){location.reload();}, 500);
              }
            });
        }
        function clickAtt(id) {
            var cut = id.split("_");
            var li = $('#'+cut[0]).find('li');
            for (var i = 0; i < li.length; i++) {
                $("#"+cut[0]+" ul li a").removeClass("active");
            }
            var val = $("#"+id).addClass("active");
            $('#color').val(cut[1]);
            var color = cut[1];
            $.ajax(
            {
              url:"<?php echo base_url('agent/edit_color');?>",
              data:{color:color},
              type:'POST',
              success:function(response)
              {
                 toastr.success('successfully update card'); 
                 setTimeout(function(){location.reload();}, 500);
              }
            });
        }
    </script>
    <div class="col-md-12" style="text-align: left;">
        <h2 style="font-size: 18px;font-weight: 600 !important;margin-bottom:10px;margin-top: -10px;">Whatsapp Msg</h2>
        <?php
            $wp_msg = $this->db->select("*")->where("cid",$card['id'])->get("tbl_wpmsg")->row_array();
        ?>
        <textarea class="" placeholder="Enter Message" name="wp_msg" id="wp_msg" style="margin-bottom: 0px;"><?php echo @$wp_msg['msg'];?></textarea>
    </div>
    <div class="col-md-12" style="text-align: left;display:none">
        <h2 style="font-size: 18px;font-weight: 600 !important;margin-bottom: -20px;">Product / Service </h2>
        <div class="row" style="margin: 30px 0px 0px -5px;height: 30px;">
            <input type="checkbox" id="inform" name="inform" value="1" style="width: 25px;height: 13px;" <?php (@$card['buy_now']==1)?"checked":"";?>><label for="inform">Fill Form</label>
        </div>
        <div class="row" id="html_div">
            <?php
                $proser = $this->db->select("*")->where("cid",$card['id'])->get("tbl_proser")->row_array();
                $psarr = array_filter(json_decode($proser['proser'], true));
                foreach($psarr as $k => $v){
            ?>
                <div class="col-md-4" id="clone_div">
                    <input style="width:100%;margin-bottom:5px;" type="text" name="proser[]" class="form-control" placeholder="Product / Service" value="<?php echo $v;?>">
                </div>
            <?php } ?>
            <div class="col-md-4" id="clone_div">
                <input style="width:100%;margin-bottom:5px;" type="text" name="proser[]" class="form-control" placeholder="Product / Service">
            </div>
        </div>
        
        <div class="col-md-12" style="padding:0px;margin-top: 5px;margin-bottom: 30px;">
            <button type="button" class="btn btn-primary" id="add_btn" style="width:fit-content;"><i class="fa fa-plus"></i></button>
            &nbsp;
            <button type="button" class="btn btn-danger" id="remove_btn" style="width:fit-content;"><i class="fa fa-minus"></i></button>
            &nbsp;
            <button class="btn btn-success" id="add_product" style="width:fit-content;"><i class="fa fa-check"></i></button>
        </div>
    </div>
    <div class="col-md-12 twobtn" style="text-align: left;margin-bottom:10px;margin-top: -10px;display:none">
        <a target="_blank" href="https://qrcode.tec-it.com/API/QRCode?data=<?php echo base_url().$card['id'].'/'.$card['url'];?>&backcolor=%23ffffff&method=download" class="btn btn-success first">
            <i class="fa fa-qrcode" aria-hidden="true"></i>
            &nbsp; Download QR Code
        </a>
        <a target="_blank" href="https://www.the-qrcode-generator.com/" class="btn btn-success">
            <i class="fa fa-qrcode" aria-hidden="true"></i>
            &nbsp; QR Code Generator
        </a>
        <br><br>
    </div>
    <div class="col-md-12 mobilefooter" style="margin-top:20px;">
        <button id="add-mycard" class="btn btn-primary btn-lg" type="submit" style="width:200px">Save Changes</button>
        &nbsp;
        <!--<a target="_blank"  class="btn btn-primary btn-lg" href="<?php echo base_url().$card['id'].'/'.$card['url'];?>" style="float: right;">View Card</a>-->
        &nbsp;
        <br>
    </div> 
    
    <div class="col-md-12">
        <div class="analyticsdiv">
            <img src="<?php echo base_url('assets/2344620.png');?>" class="anaimg">
            <div class="aaa">
                <a class="btn btn-primary btn-lg" href="<?php echo base_url('agent/analytics') ?>">Profile Analytics &nbsp; <i class="fa fa-arrow-circle-right"></i></a>
                <p class="alert alert-primary">View your profile analytics here & <br>Click here add the Google Analytics code.</p>
            </div>
        </div>
    </div>
    
    
  </div>
  <?php
    $alltype = $this->db->select("*")->where("uid",@$card['id'])->get("tbl_types")->row_array();
  ?>
  <div class="col-md-7">    
    <input type="hidden" name="v_id" id="v_id" value="<?php echo @$card['id'];?>">
    <div class="col-md-12" style="margin-bottom: 5px;margin-bottom: 20px;">
        <?php if(@$card['vprofile']){ ?>
            <div id="pwr-remove-pro" style="text-align: left;">
                <img src="<?php echo base_url('upload/agent/').@$card['vprofile'];?>" style="width:75px;height:75px;border: 1px solid #ccc;">
                <button type="button" style="width:30px;" class="btn btn-danger btn-sm" id="remove-pro"><i class="fa fa-times"></i></button>
            </div>
            <input type="hidden" id="hd_pro" name="hd_pro" value="<?php echo @$card['vprofile'];?>">
            <input type="hidden" id="rhd_pro" name="hd_pro" value="<?php echo @$card['vprofile'];?>">
        <?php }else{ ?>
            <input type="file" name="vprofile" id="vprofile" style="padding: 0 0px;" accept="image/*">
        <?php } ?>
    </div>
    <div class="col-md-12">
        <label class="namename">Name</label>
        <input type="text" placeholder="Enter name" name="vname" maxlength="200" required value="<?php echo @$card['vname'];?>" />
    </div>
    <div class="col-md-12">
        <label class="namename">Tag Line /  Company Name</label>
        <input type="text" placeholder="Enter tagline" name="vdetail" maxlength="1000" required value="<?php echo @$card['vdetail'];?>" />
    </div>
    <div class="col-md-12">
        <label class="namename left15">Email</label>
        <div class="dflex">
            <select name="email_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Personal" <?php echo (@$alltype['email_type']=='Personal')?'selected':'';?>>Personal</option>
                <option value="Business" <?php echo (@$alltype['email_type']=='Business')?'selected':'';?>>Business</option>
            </select> 
            <input type="text" placeholder="Enter Type" name="email_type2" maxlength="300" value="<?php echo @$alltype['email_type2'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter email" name="vemail" maxlength="200" value="<?php echo @$card['vemail'];?>"/>
        </div>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Number</label>
        <div class="dflex">
            <select name="number1_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Work" <?php echo (@$alltype['number1_type']=='Work')?'selected':'';?>>Work</option>
                <option value="Personal" <?php echo (@$alltype['number1_type']=='Personal')?'selected':'';?>>Personal</option>
            </select> 
            <input type="text" placeholder="Enter Type" name="number1_type2" maxlength="300" value="<?php echo @$alltype['number1_type'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter number" name="vnumber" maxlength="200" value="<?php echo @$card['vnumber'];?>"/>
        </div>
    </div>
    <div class="col-md-12 ma-7">
        <label class="namename left15">Alternative Number</label>
        <div class="dflex">
            <select name="number2_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Work" <?php echo (@$alltype['number2_type']=='Work')?'selected':'';?>>Work</option>
                <option value="Personal" <?php echo (@$alltype['number2_type']=='Personal')?'selected':'';?>>Personal</option>
                <option value="Alternative" <?php echo (@$alltype['number2_type']=='Alternative')?'selected':'';?>>Alternative</option>
            </select> 
            <input type="text" placeholder="Enter Type" name="number2_type2" maxlength="300" value="<?php echo @$alltype['number2_type'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter alternative number" name="vnumber2" maxlength="200" value="<?php echo @$card['vnumber2'];?>"/>
        </div>
    </div>
    <div class="col-md-12 ma-7">
       <label class="namename">About Us</label> 
       <textarea style="height:60px;" placeholder="Enter about" name="about_us" maxlength="1000"><?php echo @$card['about_us'];?></textarea>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Whatsapp Number</label>
        <div class="dflex">
            <select name="wp_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Personal" <?php echo (@$alltype['wp_type']=='Personal')?'selected':'';?>>Personal</option>
                <option value="Business" <?php echo (@$alltype['wp_type']=='Business')?'selected':'';?>>Business</option>
            </select>
            <input type="text" placeholder="Enter Type" name="wp_type2" maxlength="300" value="<?php echo @$alltype['wp_type'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter whatsapp number" name="wp" maxlength="200" value="<?php echo @$card['wp'];?>"/>
        </div>
    </div>
    <div class="row" style="padding-left: 15px;padding-right: 15px;">
        <div class="col-md-6" style="padding-right: 5px;">
            <label class="namename">Facebook Link</label>
            <input type="text" placeholder="Enter facebook" name="fb" maxlength="500" value="<?php echo @$card['fb'];?>"/>
        </div>
        <div class="col-md-6" style="padding-left: 5px;">
            <label class="namename">Instagram Link</label>
            <input type="text" placeholder="Enter instagram" name="insta" maxlength="500" value="<?php echo @$card['insta'];?>"/>
        </div>
        <div class="col-md-6" style="padding-right: 5px;">
            <label class="namename">Twitter Link</label>
            <input type="text" placeholder="Enter twitter" name="tw" maxlength="500" value="<?php echo @$card['tw'];?>"/>
        </div>
        <div class="col-md-6" style="padding-left: 5px;">
            <label class="namename">Youtube Link</label>
            <input type="text" placeholder="Enter youtube" name="yo" maxlength="500" value="<?php echo @$card['yo'];?>"/>
        </div>
        <div class="col-md-6" style="padding-right: 5px;">
            <label class="namename">Pinterest Link</label>
            <input type="text" placeholder="Enter pinterest" name="pi" maxlength="500" value="<?php echo @$card['pi'];?>"/>
        </div>
        <div class="col-md-6" style="padding-left: 5px;">
            <label class="namename">Linkedin Link</label>
            <input type="text" placeholder="Enter linkedin" name="li" maxlength="500" value="<?php echo @$card['li'];?>"/>
        </div>
        <div class="col-md-6" style="padding-right: 5px;">
            <label class="namename">Wechat Link</label>
            <input type="text" placeholder="Enter Wechat" name="wec" maxlength="500" value="<?php echo @$card['wec'];?>"/>
        </div>
        <div class="col-md-6" style="padding-left: 5px;">
            <label class="namename">Telegram Link</label>
            <input type="text" placeholder="Enter Telegram" name="tel" maxlength="500" value="<?php echo @$card['tel'];?>"/>
        </div>
    </div>
    <div class="col-md-12">
        <label class="namename">Website Link</label>
        <input type="text" placeholder="Enter Website" name="pii" maxlength="500" value="<?php echo @$card['pii'];?>"/>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Address</label>
        <div class="dflex">
            <select name="address_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Home" <?php echo (@$alltype['address_type']=='Home')?'selected':'';?>>Home</option>
                <option value="Office" <?php echo (@$alltype['address_type']=='Office')?'selected':'';?>>Office</option>
                <option value="Company" <?php echo (@$alltype['address_type']=='Company')?'selected':'';?>>Company</option>
            </select>
            <input type="text" placeholder="Enter Type" name="address_type2" maxlength="300" value="<?php echo @$alltype['address_type'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter Address" name="vaddress" maxlength="300" value="<?php echo @$card['vaddress'];?>"/>
        </div>
        <input style="margin-top:-30px;" type="text" placeholder="Enter Location" name="gmaplink" maxlength="500" value="<?php echo @$card['gmaplink'];?>"/>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Address 2</label>
        <div class="dflex">
            <select name="address_typee" style="width: 150px;">
                <option value="">Type</option>
                <option value="Home" <?php echo (@$alltype['address_typee']=='Home')?'selected':'';?>>Home</option>
                <option value="Office" <?php echo (@$alltype['address_typee']=='Office')?'selected':'';?>>Office</option>
                <option value="Company" <?php echo (@$alltype['address_typee']=='Company')?'selected':'';?>>Company</option>
            </select>
            <input type="text" placeholder="Enter Type" name="address_typee2" maxlength="300" value="<?php echo @$alltype['address_typee'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter Address" name="vaddress2" maxlength="300" value="<?php echo @$card['vaddress2'];?>"/>
        </div>
        <input style="margin-top:-30px;" type="text" placeholder="Enter Location" name="gmaplink2" maxlength="500" value="<?php echo @$card['gmaplink2'];?>"/>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Date</label>
        <div class="dflex">
            <select name="date_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="Birthdate" <?php echo (@$alltype['date_type']=='Birthdate')?'selected':'';?>>Birthdate</option>
                <option value="Anniversary" <?php echo (@$alltype['date_type']=='Anniversary')?'selected':'';?>>Anniversary</option>
                <option value="Opening" <?php echo (@$alltype['date_type']=='Opening')?'selected':'';?>>Opening</option>
                <option value="Company Established" <?php echo (@$alltype['date_type']=='Company Established')?'selected':'';?>>Company Established</option>
            </select>
            <input type="text" placeholder="Enter Type" name="date_type2" maxlength="300" value="<?php echo @$alltype['date_type'];?>" style="max-width: 125px;"/>
            <input type="date" name="vdate" value="<?php echo @$card['vdate'];?>"/>
        </div>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Download Link</label>
        <div class="dflex">
            <select name="dlink_type" style="width: 150px;">
                <option value="">Type</option>
                <option value="View More" <?php echo (@$alltype['dlink_type']=='View More')?'selected':'';?>>View More</option>
                <option value="Download" <?php echo (@$alltype['dlink_type']=='Download')?'selected':'';?>>Download</option>
                <option value="Our Brochure" <?php echo (@$alltype['dlink_type']=='Our Brochure')?'selected':'';?>>Our Brochure</option>
                <option value="Book Appointment" <?php echo (@$alltype['dlink_type']=='Book Appointment')?'selected':'';?>>Book Appointment</option>
                <option value="Visit Now" <?php echo (@$alltype['dlink_type']=='Visit Now')?'selected':'';?>>Visit Now</option>
                <option value="Call Now" <?php echo (@$alltype['dlink_type']=='Call Now')?'selected':'';?>>Call Now</option>
                <option value="Book Now" <?php echo (@$alltype['dlink_type']=='Book Now')?'selected':'';?>>Book Now</option>
                <option value="Order Now" <?php echo (@$alltype['dlink_type']=='Order Now')?'selected':'';?>>Order Now</option>
                <option value="Namo App Download" <?php echo (@$alltype['dlink_type']=='Namo App Download')?'selected':'';?>>Namo App Download</option>
            </select>
            <input type="text" placeholder="Enter Button" name="dlink_type2" maxlength="300" value="<?php echo @$alltype['dlink_type'];?>" style="max-width: 125px;"/>
            <input type="text" placeholder="Enter Download Link" name="download_link" maxlength="300" value="<?php echo @$card['download_link'];?>"/>
        </div>
    </div>
    <div class="col-md-12">
        <label class="namename">GST</label>
        <input type="text" placeholder="Enter GST" name="gst" maxlength="500" value="<?php echo @$card['gst'];?>"/>
    </div>
    <div class="col-md-12">
        <label class="namename left15">Extra</label>
        <div class="dflex">
            <select name="extra_op">
                <option value="">Select Option</option>
                <option value="Text" <?php echo (@$alltype['extra_op']=='Text')?'selected':'';?>>Text</option>
                <option value="Button" <?php echo (@$alltype['extra_op']=='Button')?'selected':'';?>>Button</option>
            </select>
            <input type="text" placeholder="Enter Type" name="extra_type" maxlength="500" value="<?php echo @$alltype['extra_type'];?>"/>
            <input type="text" placeholder="Enter Text" name="extra_text" maxlength="500" value="<?php echo @$alltype['extra_text'];?>"/>
            <input type="text" placeholder="Enter Link" name="extra_link" maxlength="500" value="<?php echo @$alltype['extra_link'];?>"/>
        </div>
    </div>
    <div class="col-md-12" style="margin-bottom:-20px;">
        <label class="namename">View Count</label>
        <select name="view_card">
            <option value="">Select Option</option>
            <option value="Show" <?php echo (@$card['view_card']=='Show')?'selected':'';?>>Show</option>
            <option value="Hide" <?php echo (@$card['view_card']=='Hide')?'selected':'';?>>Hide</option>
        </select>
    </div>
    
  </div>
  </div>
   <br><br>
</form>
</div>

<script type="text/javascript">
    $('#add_btn').click(function() {
        var div = $('#clone_div').clone();
        $('#html_div').append(div);
    });
    $('#remove_btn').click(function() {
        $("#html_div #clone_div").last().remove();
    });
</script>
<script>
    $("#remove-pro").click(function(){
        $("#hd_pro").val('');
        $("#pwr-remove-pro").replaceWith('<input type="file" name="vprofile" id="vprofile" style="padding: 0 0px;" accept="image/*">');
    });
    $('#vprofile').bind('change', function() {
      if(this.files[0].size > 1000000) {
       alert("Please upload file less than 1MB. Thanks!!");
       $(this).val('');
     }
    });
</script>

</section>
</div>

<script type="text/javascript">
$(document).ready(function() {
  $("#Mycard").addClass('active');
}); 
</script>
