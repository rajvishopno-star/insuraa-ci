<!DOCTYPE html>
<html>
<head>
    
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
  
<title><?php echo $mtitle; ?></title>
<meta name="description" content="<?php echo $mdiscription; ?>">
<meta name="keywords" content="<?php echo $mkeyword; ?>">
<meta name="author" content="insuraa.in">
<meta name="robots" content="noindex, nofollow">

<meta name='subject' content='Insurance Software'>
<meta name='copyright' content="Insuraa">
<meta name='classification' content="Software">
<meta name='owner' content="insuraa.in">
<meta name='url' content="https://insuraa.in/">

<meta property="og:url" content="https://insuraa.in/" />
<meta property="og:title" content="<?php echo $mtitle; ?>" />
<meta property="og:description" content="<?php echo $mdiscription; ?>" />
<meta property="og:image" content="<?php echo base_url('assets/preview.png');?>" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="insuraa.in" />

<meta name="twitter:site" content="insuraa.in">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo $mtitle; ?>">
<meta name="twitter:description" content="<?php echo $mdiscription; ?>">
<meta name="twitter:image" content="<?php echo base_url('assets/preview.png');?>">

<meta property="business:contact_data:street_address" content="India" />
<meta property="business:contact_data:country_name" content="India" />
<meta property="business:contact_data:email" content="contact@insuraa.in" />
<meta property="business:contact_data:phone_number" content="+91 9586890010" />
<meta property="business:contact_data:website" content="https://insuraa.in/" />

<link rel="shortcut icon" href="<?php echo base_url('assets/favicon.png');?>" type="image/x-icon" />

<link rel="stylesheet" href="<?php echo base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bower_components/font-awesome/css/font-awesome.min.css') ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/bower_components/Ionicons/css/ionicons.min.css') ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/dist/css/AdminLTE.min.css?v=1') ?>">

<!-- Google Font -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">


<style>
.loginpagebox {
    background-color: #fff;
}

.loginpagebox {
    box-shadow:0px 5px 20px 5px #dfdfdf9c;
    padding: 50px 15px;
}

body{
  background-color: #eee !important;
}
.login-box-body input {
    -webkit-box-shadow: 0 0 0px 100px white inset, 0px 4px 10px 0px #dddddd6e;
    background-color: transparent;
    border: 1px solid #ddd;
    border-radius: 7px;
    height: 48px;
    padding: 15px;
    font-size: 17px;
}
.login-box-body .form-control-feedback, .register-box-body .form-control-feedback {
    color: #292929;
    background-color: #ddd;
    height: 34px;
    margin-right: 8px;
    line-height: 34px;
    border-radius: 5px;
    margin-top: 7px;
}
.bbttnn{
    border-radius: 5px !important;
    height: 40px;
    font-size: 17px;
    margin-bottom: -30px;
}
.login-logo, .register-logo {
    font-size: 35px;
    text-align: center;
    margin-bottom: 25px;
    font-weight: 300;
    margin-top: -20px;
}
.login-box-body, .register-box-body {
    background: #fff;
    padding: 10px;
    border-top: 0;
    color: #666;
}
body{
    height:85%;
}
.form-control {
    -webkit-box-shadow: 0 0 0px 100px white inset, 0px 4px 10px 0px #dddddd6e;
    background-color: transparent;
    border: 1px solid #ddd;
    border-radius: 7px;
    height: 48px;
    padding: 10px;
    font-size: 17px;
}
.h1, .h2, .h3, h1, h2, h3 {
    margin-top: 5px;
    margin-bottom: 5px;
}
.login-box-body, .register-box-body {
    background: #fff;
    padding: 25px;
    border-top: 0;
    color: #000000;
    border-radius: 7px;
    height: 330px;
}
.h2, h2 {
    font-size: 24px;
}
.col-xs-8 a {
    color: #2c429b;
    font-size: 18px;
}
.btn-primary {
    background-color: #27449d;
    border-color: #294595;
}
.btn-primary:hover, .btn-primary:active, .btn-primary.hover {
    background-color: #264499;
}
.login-box, .register-box {
    width: 450px;
    margin: 8% auto;
}
.bbttnn {
    border-radius: 5px !important;
    height: 40px;
    font-size: 17px;
    margin-bottom: -30px;
    margin-top: 10px;
}

a.btn.btn-primary {
    background-color: rgb(41 68 156) !important;
    border-color: #29449c !important;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
.rrss {
    width: 100%;
    text-align: center;
    background-color: #fff;
    margin-top: 10px;
    height: 200px;
    border-radius: 6px;
    padding: 25px;
}
.rrss .alert-success{
    margin-top: 45px;
    padding: 10px;
    background-color: #4caf5070 !important;
    border: none !important;
    color: #222 !important;
}
</style>
</head>
<body class="hold-transition login-page">
    
<div class="login-box" style="display:<?php echo ($error_big)?'none':'block';?>">
  <div class="login-logo">
    <a href="<?php echo base_url();?>">
        <img src="<?php echo base_url('assets/insuraa.png');?>" style="width:200px">
    </a>
  </div>

  <div class="login-box-body">
  <?php if($success){ ?>
    
    <center>
        <img src="<?php echo base_url();?>assets/images/check.jpg" style="width:200px;">
        <br>
        <a class="btn btn btn-primary bbttnn" href="<?php echo base_url('login');?>" style="width:200px;"><i class="fa fa-chevron-circle-left"></i> &nbsp; Back to Login</a>
    </center>
    
  <?php }else{ ?>   
  
    <center>
        <img src="<?php echo base_url();?>assets/images/1000999.png" style="width: 114px;margin-top:0px;margin-bottom:15px;"> 
        <p class="login-box-msg">Forgot Password ?</p>
    </center>

    <form action="<?php echo base_url('auth/forgotpass') ?>" method="post" onsubmit="disableButton()">
      <div class="form-group has-feedback">
        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" autocomplete="off">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat bbttnn" id="registerBtn" style="width:100%">Send</button>
        </div>
      </div>
    </form>
    
    <?php if(validation_errors() || !empty($errors)) : ?>
        <div class="alert alert-danger" role="alert" style="margin-top: 20px;">
            <?php echo validation_errors(); ?>
            <?php if(!empty($errors)) echo $errors; ?>
        </div>
    <?php endif; ?>

  <?php } ?>
  </div>
</div>

<?php if($error_big){ ?>
<br>
<div class="alert alert-error alert-dismissible" role="alert" style="width: auto;margin: 0px 20px;text-align: center;font-size: 20px;">
    Too Many Attempts! <br>Please wait a few moments before trying again. <br>If you are trying to reset your password, ensure your details are correct and try again later.
</div>
<br>
<?php } ?>

<script src="<?php echo base_url('assets/bower_components/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?php echo base_url('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>

<script>
    function disableButton() {
        var btn = document.getElementById("registerBtn");
        btn.disabled = true;
        btn.innerHTML = "Sending...";
    }
</script>

</body>
</html>
