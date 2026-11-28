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
<link rel="stylesheet" href="<?php echo base_url('assets/plugins/iCheck/square/blue.css') ?>">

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
<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible" role="alert">
<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<?php echo $this->session->flashdata('success'); ?>
</div>
<?php elseif($this->session->flashdata('error')): ?>
<div class="alert alert-error alert-dismissible" role="alert">
<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<?php echo $this->session->flashdata('error'); ?>
</div>
<?php endif; ?>

<div class="login-box">
<div class="login-logo">
    <a href="<?php echo base_url();?>">
        <img src="<?php echo base_url('assets/insuraa.png');?>" style="width:200px">
    </a>
</div>
<!-- /.login-logo -->
<div class="login-box-body">
<center>
    <h2 style="color:#000">Agent Login</h2>
    <br>
</center>

<form action="<?php echo base_url('auth/login') ?>" method="post">
  <div class="form-group has-feedback">
    <input type="text" class="form-control" name="email" id="email" placeholder="Email" autocomplete="off">
    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
  </div>
  <div class="form-group has-feedback">
    <input type="password" class="form-control" name="password" id="password" placeholder="Password" autocomplete="off">
    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
  </div>
  <div class="row">
    <div class="col-xs-8">
      <div class="checkbox icheck">
        <label>
          <a href="<?php echo base_url('auth/forgotpass') ;?>">forgot password ?</a>
        </label>
      </div>
    </div>
    <!-- /.col -->
    <div class="col-xs-12">
      <button type="submit" class="btn btn-primary btn-block btn-flat bbttnn">Login</button>
    </div>
    <!-- /.col -->
  </div>
</form>

</div>

<?php if(validation_errors() || !empty($errors)) : ?>
    <div class="alert alert-danger" role="alert" style="margin-top: 20px;">
        <?php echo validation_errors(); ?>
        <?php if(!empty($errors)) echo $errors; ?>
    </div>
<?php endif; ?>

<div class="rrss">
    <div class="row">
        <div class="col-md-4">
            <img src="<?php echo base_url();?>assets/25341832.png" style="width: 170px;margin-left: -15px;margin-left: -30px;margin-top: -5px;"><br>
        </div>
        <div class="col-md-8">
            <a class="btn btn btn-primary bbttnn" href="<?php echo base_url('register');?>" style="width: 100%;margin-top:0px"><i class="fa fa-plus"></i> &nbsp; New Agent Register</a>
            <div class="clearfix"></div>
            <div class="alert alert-success">
                In Insuraa, when a new agent registers, we provide them with a free public profile (digital card).
            </div>

        </div>
    </div>

</div>

</div>
<!-- /.login-box -->

<!-- jQuery 3 -->
<script src="<?php echo base_url('assets/bower_components/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?php echo base_url('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>
<script src="<?php echo base_url('assets/plugins/iCheck/icheck.min.js') ?>"></script>
</body>
</html>
