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
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />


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
    height: 470px;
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
    margin: 6% auto;
}
.bbttnn {
    border-radius: 5px !important;
    height: 40px;
    font-size: 17px;
    margin-bottom: -30px;
    margin-top: 5px;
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

.custom-checkbox input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.custom-checkbox {
    display: flex;
    align-items: center;
    font-size: 16px;
    cursor: pointer;
    user-select: none;
    gap: 8px;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #2e419f;
    border-radius: 4px;
    display: inline-block;
    position: relative;
    transition: all 0.3s ease;
}

.custom-checkbox input:checked + .checkmark::after {
    content: "";
    position: absolute;
    left: 6px;
    top: 2px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.custom-checkbox input:checked + .checkmark {
    background-color: #2e419f;
    border-color: #2e419f;
}
a {
    color: #2b42a1;
}
.imgr{
    width:300px;
    position: absolute;
    bottom: 0;
    right: 0;
}

.select2-container--default .select2-selection--single {
    -webkit-box-shadow: 0 0 0px 100px white inset, 0px 4px 10px 0px #dddddd6e;
    background-color: transparent;
    border: 1px solid #ddd;
    border-radius: 7px;
    height: 48px;
    padding: 12px 5px;
    font-size: 17px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
    position: absolute;
    top: 1px;
    right: 10px;
    width: 20px;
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



<div class="login-box" style="display:<?php echo ($error_big)?'none':'block';?>">
<div class="login-logo">
    <a href="<?php echo base_url();?>">
        <img src="<?php echo base_url('assets/insuraa.png');?>" style="width:200px">
    </a>
</div>

<?php 
    if($_SESSION['success']){
        $display1 = 'none';
        $display2 = 'block';
    }else{
        $display1 = 'block';
        $display2 = 'none';
    }
?>


<!-- /.login-logo -->
<div class="login-box-body" style="display:<?php echo $display1;?>">

<?php if($page == 'verify'){ ?>
<center>
    <h2 style="color:#000">Verify Number & Email</h2>
    <br>
</center>
<?php }else{ ?>
<center>
    <h2 style="color:#000">New Agent Register</h2>
    <br>
</center>
<?php } ?>

<?php echo validation_errors(); ?>  

<?php if($errors) { ?>
<div class="alert alert-error alert-dismissible" role="alert">
    <?php echo $errors; ?>
</div>
<?php } ?>

<?php if($page == 'verify'){ ?>

<style>
.login-box-body, .register-box-body{
    height: 375px;
}
</style>

<form method="post" id="otpForm">

    <div class="form-group has-feedback">
        <input type="number" class="form-control" name="number_opt" id="number_opt" placeholder="Verify Code" autocomplete="off" required>
        <span class="fa fa-whatsapp form-control-feedback"></span>
    </div>
    
    <div class="form-group has-feedback">
        <input type="number" class="form-control" name="emailr_opt" id="emailr_opt" placeholder="Verify Code" autocomplete="off" required>
        <span class="fa fa-envelope form-control-feedback"></span>
    </div>

    <div class="row">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat bbttnn" id="verifyBtn">Verify</button>
        </div>
    </div>
    
    <div class="alert alert-success alert-dismissible" role="alert" style="margin-top: 50px;font-size: 15px;">
        If you did not receive the code via Email or WhatsApp, you can <a href="<?php echo base_url('register');?>">go back</a> and re-enter your details.
    </div>
</form>

<form method="post" id="lastForm">

    <div class="form-group has-feedback">
        <input type="text" class="form-control" name="cname" id="cname" placeholder="Company Name" autocomplete="off" required="">
        <span class="fa fa-building form-control-feedback"></span>
    </div>
    
    <div class="form-group has-feedback">
        <textarea name="address" id="address" placeholder="Address" autocomplete="off" required=""></textarea>
        <span class="fa fa-map-marker form-control-feedback"></span>
    </div>

    <div class="row">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat bbttnn" id="lastBtn"></button>
        </div>
    </div>
    
</form>


<?php }else{ ?>

<style>
.login-box-body, .register-box-body{
    height: 555px;
}
.alert-primary{
    background-color: #222;
    text-align: center;
    padding: 10px 5px;
    font-size: 15px;
    margin-top: 10px;
}
.borderr{
    padding: 13px 18px 0px;
    background-color: #eeeeee4f;
    border: 1px solid #f5f5f5;
    border-radius: 7px;
}
.select2-container{
    width: 100% !important;
}
</style>

<form action="<?php echo base_url('auth/register') ?>" method="post" onsubmit="disableButton()">
    <div class="form-group has-feedback">
        <input type="text" class="form-control" name="name" id="name" placeholder="Name" autocomplete="off" required="">
        <span class="fa fa-user form-control-feedback"></span>
    </div>
    
    <div class="form-group has-feedback">
        <input type="text" class="form-control" name="number" id="number" placeholder="Number" autocomplete="off" required title="Mobile number must be exactly 10 digits">
        <span class="fa fa-phone form-control-feedback"></span>
    </div>
    
    <div class="form-group has-feedback">
        <input type="email" class="form-control" name="email" id="email" placeholder="Email" autocomplete="off" required title="Please enter a valid email address (e.g., example@domain.com)">
        <span class="fa fa-envelope form-control-feedback"></span>
    </div>
    
    
    <div class="form-group has-feedback borderr">
        <label style="font-weight: 600;">Referral Agent</label>
        <select name="reffer_user" id="reffer_user" class="form-control select2">
            <option value="">Select Agent</option>
            <?php foreach($tbl_admin as $k => $v){ ?>
            <option value="<?php echo $v['id'];?>">
                <?php echo $v['vname'];?> ( <?php echo $v['vnumber'];?> )
            </option>
            <?php } ?>
        </select>
        <p class="alert alert-primary"><a href="<?php echo base_url('referral-program');?>">Referral policy and its benefits, click here to read.</a></p>
    </div>
    
    <div class="form-group">
        <label class="custom-checkbox">
            <input type="checkbox" name="terms" id="terms" required>
            <span class="checkmark"></span>
            I agree to the <a href="<?php echo base_url('terms-conditions');?>" target="_blank">Terms & Conditions</a>
        </label>
    </div>

    <div class="row">
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat bbttnn" id="registerBtn">Register</button>
        </div>
    </div>
</form>

<?php } ?> 

</div>

<div style="display:<?php echo $display1;?>;height: 85px;padding: 10px;text-align: center;">
    <a class="btn btn btn-primary bbttnn" href="<?php echo base_url('login');?>" style="width:200px;"><i class="fa fa-chevron-circle-left"></i> &nbsp; Back to Login</a>
</div>

<div class="rrss" style="display:<?php echo $display2;?>;height: 350px !important;">
    <br>
    <img src="<?php echo base_url();?>assets/success.png" style="width: 100%;"><br><br><br>
    <p style="font-size: 20px;">We have received your data. <br>Our team will contact you shortly. <br>🙏 Thank you.</p>
    <br><br>
</div>

<div>
    <img src="<?php echo base_url('assets/images/rrrrrr.png');?>" class="imgr">
</div>

</div>
<!-- /.login-box -->

<?php if($error_big){ ?>
<br>
<div class="alert alert-error alert-dismissible" role="alert" style="width: auto;margin: 0px 20px;text-align: center;font-size: 20px;">
    Too Many Attempts! <br>Please wait a few moments before trying again. <br>If you are trying to register, ensure your details are correct and try again later.
</div>
<br>
<?php } ?>

<!-- jQuery 3 -->
<script src="<?php echo base_url('assets/bower_components/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?php echo base_url('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select a Agent",
        allowClear: true,
        width: 'resolve'
    });
});
</script>

<script>
    $(document).ready(function() {
        $("#otpForm").submit(function(e) {
            e.preventDefault();

            var otp1 = $("#number_opt").val();
            var otp2 = $("#emailr_opt").val();
            var btn = $("#verifyBtn");

            btn.prop("disabled", true).text("Verifying...");

            $.ajax({
                url: "<?php echo base_url('auth/verify_otp') ?>",
                type: "POST",
                data: { otp1: otp1, otp2: otp2 },
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        toastr.success("OTP Verified Successfully!");
                        
                    } else {
                        toastr.error("Invalid OTP! Please try again.");
                        btn.prop("disabled", false).text("Verify");
                    }
                },
                error: function() {
                    toastr.error("Something went wrong! Try again.");
                    btn.prop("disabled", false).text("Verify");
                }
            });
        });
    });
</script>
<script>
    function disableButton() {
        var btn = document.getElementById("registerBtn");
        btn.disabled = true;
        btn.innerHTML = "Processing...";
    }
</script>
<script>
$(document).ready(function () {
    function validateForm() {
        var number = $("#number").val();
        var email = $("#email").val();
        var numberPattern = /^[0-9]{10}$/;
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

        var isValid = true;

        // Mobile number validation
        if (!numberPattern.test(number)) {
            $("#number").css("border", "1px solid red");
            isValid = false;
        } else {
            $("#number").css("border", "1px solid green");
        }

        // Email validation
        if (!emailPattern.test(email)) {
            $("#email").css("border", "1px solid red");
            isValid = false;
        } else {
            $("#email").css("border", "1px solid green");
        }

        return isValid;
    }

    // On keyup validation
    $("#number, #email").on("keyup", function () {
        validateForm();
    });

    // Prevent form submission if validation fails
    $("form").on("submit", function (e) {
        if (!validateForm()) {
            e.preventDefault();
            alert("Please enter valid details before submitting.");
        }
    });
});
</script>

</body>
</html>
