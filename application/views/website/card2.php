<!DOCTYPE html>
<html lang="en">
<head>
 
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="Insuraa">

<link rel="apple-touch-icon" sizes="57x57" href="<?php echo base_url('assets/homescreen');?>/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="<?php echo base_url('assets/homescreen');?>/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo base_url('assets/homescreen');?>/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="<?php echo base_url('assets/homescreen');?>/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo base_url('assets/homescreen');?>/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="<?php echo base_url('assets/homescreen');?>/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="<?php echo base_url('assets/homescreen');?>/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="<?php echo base_url('assets/homescreen');?>/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url('assets/homescreen');?>/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo base_url('assets/homescreen');?>/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url('assets/homescreen');?>/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="<?php echo base_url('assets/homescreen');?>/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url('assets/homescreen');?>/favicon-16x16.png">
<!--<link rel="manifest" href="<?php echo base_url('assets/homescreen');?>/manifest.json">-->
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="<?php echo base_url('assets/homescreen');?>/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">

<!-- ===== PAGE TITLE ===== -->
<title><?php echo @$card['vname']; ?> | Insurance Agent Profile | Insurance CRM & Policy Management Software – Insuraa</title>

<!-- ===== META DESCRIPTION ===== -->
<meta name="description" content="<?php echo @$card['vname']; ?> is an insurance agent using Insuraa – a cloud-based Insurance Management Software with Insurance CRM, Policy Management System, Investment Management Software and Loan Management Software in India. Call <?php echo @$card['vnumber']; ?> for insurance services.">

<!-- ===== META KEYWORDS ===== -->
<meta name="keywords" content="insurance agent software, insurance crm software, policy management system, investment management software, loan management software, digital insurance card, insurance renewal reminder, insurance leads management, client management for insurance agents, cloud-based insurance software, insuraa">

<meta name="author" content="Insuraa">
<meta name="robots" content="index, follow">
<?php $card_canonical = htmlspecialchars(current_url(), ENT_QUOTES, 'UTF-8'); ?>
<link rel="canonical" href="<?php echo $card_canonical; ?>" />

<!-- ===== OPEN GRAPH (FACEBOOK / WHATSAPP) ===== -->
<meta property="og:type" content="website" />
<meta property="og:url" content="<?php echo $card_canonical; ?>" />
<meta property="og:title" content="<?php echo @$card['vname']; ?> | Insurance Agent Profile – Powered by Insuraa" />
<meta property="og:description" content="Manage insurance, investments and loans digitally with Insuraa – India’s trusted Insurance CRM & Policy Management Software." />
<meta property="og:image" content="<?php echo base_url('upload/agent/').$card['vprofile']; ?>" />
<meta property="og:site_name" content="Insuraa" />

<!-- ===== TWITTER ===== -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo @$card['vname']; ?> | Insurance Agent – Insuraa">
<meta name="twitter:description" content="Insurance Agent profile powered by Insuraa – Insurance CRM, Policy Management, Investment & Loan Management Software." />
<meta name="twitter:image" content="<?php echo base_url('upload/agent/').$card['vprofile']; ?>" />


<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" type="text/css" media="all">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" type="text/css" media="all">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css">
<link rel="shortcut icon" href="<?php echo base_url('assets/favicon.png');?>" type="image/x-icon" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
<link href="https://fonts.googleapis.com/css2?family=Alata&amp;display=swap" rel="stylesheet">

<style>
.iti__country-name, .iti__flag-box {
    margin-right: 6px;
    color: #222;
}
.iti__dial-code {
    color: #000000;
}
*,a,p,span,div,h1,h2,h3,h4,h5,h6,input{
    font-family: 'Alata', sans-serif;
}
body {
    background: #EAEDF4;
}
.card {
    width: 450px;
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 5px -3px rgb(0 0 0 / 20%), 0 8px 10px 1px rgb(0 0 0 / 14%), 0 3px 14px 2px rgb(0 0 0 / 12%) !important;
    margin-bottom: 60px;
}
.media {
    padding: 0px;
}
.media img{
    border-radius: 15px;
}
span.text-muted {
    font-size: 12px
}
p.pt-1 {
    font-size: 13px;
    color: #8686AC;
    cursor: pointer
}
.fas {
    color: #ABB0B4
}
.fa-angle-right {
    color: #E6E6E6
}
span {
    font-size: 14px
}
.justify-content-between {
    height: 50px;
    margin-bottom: 10px
}
/*.justify-content-between:hover {
    background-color: #EFF3FF;
    color: #7175B5;
    cursor: pointer
}
.justify-content-between:hover .fas {
    color: #7175B5
}*/
.justify-content-between.sample {
    background-color: #EFF3FF;
    color: #7175B5
}
.preview {
    color: #7175B5
}
.width100{
    width:100%;
}
.ma10{
    padding: 10px 30px 0px;
}
.text-muted {
    color: #000000b0!important;
    margin-top: 10px;
    margin-bottom: 15px;
    font-size: 16px;
}
p.pt-1 {
    font-size: 14px;
    color: #000000;
    cursor: pointer;
}
.fas-round{
    color: #ffffff;
    background-color: #020202dd;
    padding: 12px;
    border-radius: 50px;
    width: 40px;
    height: 40px;
    font-size: 14px;
    text-align: center;
    line-height: 15px;
    min-width: 40px;
}
.svgdiv{
    margin-top: -85px;
}
/*.justify-content-between:hover {
    background-color: #ebf5ee;
    color: #000000;
    cursor: pointer;
    border-radius: 50px;
}
.justify-content-between:hover .fas {
    color: #ffffff;
}*/
.justify-content-between {
    height: 70px;
    margin-bottom: 10px;
}
.justify-content-between a {
    color: #222;
    font-size: 17px;
}
.justify-content-between a:hover{
    text-decoration: unset;
}
.savecontact{
    background-color: #242424;
    color: #fff;
    width: fit-content;
    padding: 5px 20px 10px;
    border-radius: 50px;
    position: absolute;
    right: 10px;
    margin-top: -70px;
}
.savecontact .fas{
    color: #ffff;
    font-size: 13px;
    margin-right: 8px;
}
.savecontact:hover{
    background-color: #242424;
    color: #fff;
    text-decoration: unset;
}
.justify-content-between {
    height: 60px;
    margin-bottom: 0px;
}
.fas-social{
    color: #ffffff;
    background-color: #020202dd;
    padding: 14px;
    border-radius: 50px;
    width: 50px;
    height: 50px;
    font-size: 22px;
    text-align: center;
    line-height: 23px;
}
.social_div{
    background-color: #eaedf4;
    padding: 18px !important;
    height: 80px;
    border-radius: 50px;
    margin-top: 10px;
}
.vl {
    border-left: 4px solid;
    height: 65px;
    margin-right: 10px;
    margin-top: 10px;
    margin-bottom: 10px;
    border-radius: 10px;
}
.all-center{
    align-items: center!important;
    align-content: center;
    text-align: center;
    margin: 0px auto;
}
/*.justify-content-between:hover{
    padding: 10px !important;
}*/
<?php if(@$card['color'] == 'color1'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output1.svg';
    ?> 
    body {
        background: #eee7fa;
    }
    .social_div{
        background-color: #eee7fa;
    }
    /*.justify-content-between:hover {
        background-color: #eee7fa;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #eee7fa;
    }
    
    .fas-round{
        background-color: #8f60de;
    }
    .fas-social {
        background-color: #8f60de;
    }
    .savecontact{
        background-color: #8f60de;
    }
    .vl {
        border-left: 4px solid #8f60de;
    }
    .download_btn .ml-3{
        background-color: #8f60de;
    }
<?php }elseif(@$card['color'] == 'color2'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output2.svg';
    ?> 
    body {
        background: #e2e6f3;
    }
    .social_div{
        background-color: #e2e6f3;
    }
    /*.justify-content-between:hover {
        background-color: #e2e6f3;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #e2e6f3;
    }
    
    .fas-round{
        background-color: #3a59ae;
    }
    .fas-social {
        background-color: #3a59ae;
    }
    .savecontact{
        background-color: #3a59ae;
    }
    .vl {
        border-left: 4px solid #3a59ae;
    }
    .download_btn .ml-3{
        background-color: #3a59ae;
    }
<?php }elseif(@$card['color'] == 'color3'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output3.svg';
    ?> 
    body {
        background: #e8eefe;
    }
    .social_div{
        background-color: #e8eefe;
    }
    /*.justify-content-between:hover {
        background-color: #e8eefe;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #e8eefe;
    }
    
    .fas-round{
        background-color: #628af8;
    }
    .fas-social {
        background-color: #628af8;
    }
    .savecontact{
        background-color: #628af8;
    }
    .vl {
        border-left: 4px solid #628af8;
    }
    .download_btn .ml-3{
        background-color: #628af8;
    }
<?php }elseif(@$card['color'] == 'color4'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output4.svg';
    ?> 
    body {
        background: #e9f8f7;
    }
    .social_div{
        background-color: #e9f8f7;
    }
    /*.justify-content-between:hover {
        background-color: #e9f8f7;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #e9f8f7;
    }
    
    .fas-round{
        background-color: #6dd3c7;
    }
    .fas-social {
        background-color: #6dd3c7;
    }
    .savecontact{
        background-color: #6dd3c7;
    }
    .vl {
        border-left: 4px solid #6dd3c7;
    }
    .download_btn .ml-3{
        background-color: #6dd3c7;
    }
<?php }elseif(@$card['color'] == 'color5'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output5.svg';
    ?> 
    body {
        background: #e2f4e7;
    }
    .social_div{
        background-color: #e2f4e7;
    }
    /*.justify-content-between:hover {
        background-color: #e2f4e7;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #e2f4e7;
    }
    
    .fas-round{
        background-color: #3bb55d;
    }
    .fas-social {
        background-color: #3bb55d;
    }
    .savecontact{
        background-color: #3bb55d;
    }
    .vl {
        border-left: 4px solid #3bb55d;
    }
    .download_btn .ml-3{
        background-color: #3bb55d;
    }
<?php }elseif(@$card['color'] == 'color6'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output6.svg';
    ?> 
    body {
        background: #fff7e0;
    }
    .social_div{
        background-color: #fff7e0;
    }
    /*.justify-content-between:hover {
        background-color: #fff7e0;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #fff7e0;
    }
    
    .fas-round{
        background-color: #ffc631;
    }
    .fas-social {
        background-color: #ffc631;
    }
    .savecontact{
        background-color: #ffc631;
    }
    .vl {
        border-left: 4px solid #ffc631;
    }
    .download_btn .ml-3{
        background-color: #ffc631;
    }
<?php }elseif(@$card['color'] == 'color7'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output7.svg';
    ?> 
    body {
        background: #ffeee1;
    }
    .social_div{
        background-color: #ffeee1;
    }
    /*.justify-content-between:hover {
        background-color: #ffeee1;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #ffeee1;
    }
    
    .fas-round{
        background-color: #ff8c39;
    }
    .fas-social {
        background-color: #ff8c39;
    }
    .savecontact{
        background-color: #ff8c39;
    }
    .vl {
        border-left: 4px solid #ff8c39;
    }
    .download_btn .ml-3{
        background-color: #ff8c39;
    }
<?php }elseif(@$card['color'] == 'color8'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output8.svg';
    ?> 
    body {
        background: #fce2e0;
    }
    .social_div{
        background-color: #fce2e0;
    }
    /*.justify-content-between:hover {
        background-color: #fce2e0;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #fce2e0;
    }
    
    .fas-round{
        background-color: #ea3a2e;
    }
    .fas-social {
        background-color: #ea3a2e;
    }
    .savecontact{
        background-color: #ea3a2e;
    }
    .vl {
        border-left: 4px solid #ea3a2e;
    }
    .download_btn .ml-3{
        background-color: #ea3a2e;
    }
<?php }elseif(@$card['color'] == 'color9'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output9.svg';
    ?> 
    body {
        background: #fbe8f8;
    }
    .social_div{
        background-color: #fbe8f8;
    }
    /*.justify-content-between:hover {
        background-color: #fbe8f8;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #fbe8f8;
    }
    
    .fas-round{
        background-color: #ee85dd;
    }
    .fas-social {
        background-color: #ee85dd;
    }
    .savecontact{
        background-color: #ee85dd;
    }
    .vl {
        border-left: 4px solid #ee85dd;
    }
    .download_btn .ml-3{
        background-color: #ee85dd;
    }
<?php }elseif(@$card['color'] == 'color10'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output10.svg';
    ?> 
    body {
        background: #e4e4e4;
    }
    .social_div{
        background-color: #e4e4e4;
    }
    /*.justify-content-between:hover {
        background-color: #e4e4e4;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #e4e4e4;
    }
    
    .fas-round{
        background-color: #4a4a4a;
    }
    .fas-social {
        background-color: #4a4a4a;
    }
    .savecontact{
        background-color: #4a4a4a;
    }
    .vl {
        border-left: 4px solid #4a4a4a;
    }
    .download_btn .ml-3{
        background-color: #4a4a4a;
    }
<?php }elseif(@$card['color'] == 'color11'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output11.svg';
    ?> 
    body {
        background: #f5f8e2;
    }
    .social_div{
        background-color: #f5f8e2;
    }
    /*.justify-content-between:hover {
        background-color: #f5f8e2;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #f5f8e2;
    }
    
    .fas-round{
        background-color: #B0CB1F;
    }
    .fas-social {
        background-color: #B0CB1F;
    }
    .savecontact{
        background-color: #B0CB1F;
    }
    .vl {
        border-left: 4px solid #B0CB1F;
    }
    .download_btn .ml-3{
        background-color: #B0CB1F;
    }
<?php }elseif(@$card['color'] == 'color12'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output12.svg';
    ?> 
    body {
        background: #f7ece5;
    }
    .social_div{
        background-color: #f7ece5;
    }
    /*.justify-content-between:hover {
        background-color: #f7ece5;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #f7ece5;
    }
    
    .fas-round{
        background-color: #a75f4a;
    }
    .fas-social {
        background-color: #a75f4a;
    }
    .savecontact{
        background-color: #a75f4a;
    }
    .vl {
        border-left: 4px solid #a75f4a;
    }
    .download_btn .ml-3{
        background-color: #a75f4a;
    }
<?php }elseif(@$card['color'] == 'color13'){ ?>
    <?php
        $img = base_url().'assets/hihello_design/svgviewer-output13.svg';
    ?> 
    body {
        background: #f0e7f2;
    }
    .social_div{
        background-color: #f0e7f2;
    }
    /*.justify-content-between:hover {
        background-color: #f7ece5;
    }*/
    .whatsapp_share .profile-setup{
        background-color: #f0e7f2;
    }
    
    .fas-round{
        background-color: #782d89;
    }
    .fas-social {
        background-color: #782d89;
    }
    .savecontact{
        background-color: #782d89;
    }
    .vl {
        border-left: 4px solid #782d89;
    }
    .download_btn .ml-3{
        background-color: #782d89;
    }
    .svgdiv {
        margin-top: -160px;
    }
    @media only screen and (max-width: 600px) {
        .svgdiv {
            margin-top: -140px !important;
            margin-bottom: -30px;
        }
    }
<?php } ?>

.svgdiv img{
    width: 100%;
}
.tytyty {
    color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 3px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.tytyty_add2 {
    color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 0px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.tytyty_add {
   color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 18px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.align-items-start>span>a{
    position: absolute;
    margin-top: -20px;
}
.ttview{
    position: absolute;
    margin-top: -23px;
    font-size: 12px;
    padding: 0px 10px;
    border-radius: 25px;
    color: #ffff;
}
.powerby p{
    color: #222;
    margin-top: 7px;
    padding: 4px;
    margin-bottom: 0px;
}
.powerby p a{
    color: #222;
    text-decoration: underline;
}
.whatsapp_share .profile-setup{
    display: block;
    border: none;
    padding: 15px;
}
.whatsapp_share #whatsapp{
    width: 100%;
    height: 50px;
    border: none;
    background-color: #fff;
    border-radius: 4px;
    padding: 25px 10px 25px 45px;
}
.whatsapp_share button i{
    color: #fff; 
}
.whatsapp_share button {
    width: 110px;
    background-color: #4caf50;
    border: none;
    height: 50px;
    font-size: 18px;
    color: #fff;
    border-radius: 5px;
    position: absolute;
    margin-left: 0px;
    right: 15px;
    margin-top: 0px;
}
.whatsapp_share{
    margin-top: 25px;
}
.download_btn .ml-3{
    line-height: 32px;
    width: 93%;
    text-align: center;
    padding: 10px;
    border-radius: 30px;
    margin-top: 15px;
    margin-bottom: 13px;
}
.bbll{
    color: #fff;
}
.bbll:hover{
    color: #fff;
    text-decoration: none;
}
.download_btn span{
    font-size: 20px;
}
.addressspan a{
    color: #222;
    font-size: 16px;
    line-height: 18px;
}
.sss{
    position: absolute;
    height: 50px;
    border-radius: 5px;
    border-color: #fff;
}
.justify-content-between {
    min-height: 60px;
    margin-bottom: 0px;
    height: fit-content;
    padding: 0px 15px !important;
}
.social_div {
    padding: 10px 15px !important;
}
.whatsapp_share #whatsapp{
    width: 130%;
}
@media only screen and (max-width: 600px) {
.svgdiv {
    margin-top: -70px;
}
.mt-5, .my-5 {
    margin-top: 1rem!important;
}
.ma10 {
    padding: 20px 20px 0px;
}
.savecontact {
    color: #fff;
    width: fit-content;
    padding: 6px 15px 7px;
    border-radius: 20px;
    position: absolute;
    right: 10px;
    margin-top: -45px;
    font-size: 14px;
}
.p-3 {
    padding: 0rem!important;
}
.social_div {
    padding: 0px !important;
    width: 100%;
    border-radius: 0px;
    margin: 0px !important;
}
.align-items-start>span>a {
    position: absolute;
    margin-top: -15px;
}

.justify-content-between a {
    color: #222;
    font-size: 15px;
}
.justify-content-between a {
    color: #222;
    font-size: 16px;
    line-height: 18px;
}
.tytyty {
    color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 0px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.tytyty_add2 {
    color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 0px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.tytyty_add {
   color: #9e9e9e !important;
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: 25px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: unset;
    padding: 0px 7px !important;
}
.whatsapp_share button {
    width: 95px;
    background-color: #4caf50;
    border: none;
    height: 50px;
    font-size: 18px;
    color: #fff;
    border-radius: 5px;
    position: absolute;
    margin-left: 0px;
    right: 15px;
    margin-top: 0px;
}
.addressspan a{
    font-size: 14px;
}
.fullwidthdiv{
    width: 100%;
    overflow: auto;
}
.justify-content-between a{
    margin-right:5px;
}
}
<?php echo @$card['google_map'];?>
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

<!--<link rel="manifest" id="manifest-placeholder">-->
<?php
    $myurl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>
<script>
    // var dynamicManifest = {
    //      "name": "<?php echo @$card['vname'];?>",
    //      "short_name": "insuraa.in",
    //      "background_color": "#ffed00",
    //      "theme_color": "#ffed00",
    //      "display": "standalone",
    //      "scope": "<?php echo $myurl;?>",
    //      "id": "<?php echo $myurl;?>",
    //      "start_url": "<?php echo $myurl;?>",
    //      "icons": [
    //         {
    //           "src": "<?php echo base_url();?>assets/homescreen/icon/android-icon-72x72.png",
    //           "sizes": "72x72",
    //           "type": "image/png"
    //         },
    //         {
    //           "src": "<?php echo base_url();?>assets/homescreen/icon/android-icon-96x96.png",
    //           "sizes": "96x96",
    //           "type": "image/png"
    //         },
    //         {
    //           "src": "<?php echo base_url();?>assets/homescreen/icon/android-icon-144x144.png",
    //           "sizes": "144x144",
    //           "type": "image/png"
    //         },
    //         {
    //           "src": "<?php echo base_url();?>assets/homescreen/icon/android-icon-192x192.png",
    //           "sizes": "192x192",
    //           "type": "image/png"
    //         } 
    //      ],
    //      "splash_pages": null
    // }
    // const stringManifest = JSON.stringify(dynamicManifest);
    // const blob = new Blob([stringManifest], {type: 'application/json'});
    // const manifestURL = URL.createObjectURL(blob);
    // document.querySelector('#manifest-placeholder').setAttribute('href', manifestURL);
</script>
<!--<link rel="stylesheet" href="<?php echo base_url('assets/homescreen/addtohomescreen.css');?>" type="text/css" media="all">-->
<!--<script src="<?php echo base_url('assets/homescreen/addtohomescreen.js');?>"></script>-->

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://insuraa.in/#organization",
      "name": "Insuraa",
      "url": "https://insuraa.in/",
      "logo": "https://insuraa.in/assets/logo.png",
      "email": "contact@insuraa.in",
      "telephone": "+91-8866779008",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "2nd Floor, Shreenathji Bungalow, 6, Peddar Rd, near Raghuvir Shoppers",
        "addressLocality": "Mota Varachha",
        "addressRegion": "Gujarat",
        "postalCode": "394101",
        "addressCountry": "IN"
      },
      "sameAs": [
        "https://www.facebook.com/profile.php?id=61572830352858",
        "https://www.instagram.com/insuraa.in/",
        "https://www.youtube.com/@insuraa-soft"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://insuraa.in/#website",
      "url": "https://insuraa.in/",
      "name": "Insuraa – Insurance, Investment & Loan Management Software",
      "publisher": {
        "@id": "https://insuraa.in/#organization"
      },
      "inLanguage": "en-IN"
    },
    {
      "@type": "SoftwareApplication",
      "@id": "https://insuraa.in/#software",
      "name": "Insuraa",
      "url": "https://insuraa.in/",
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Web",
      "description": "Insuraa is a cloud-based Insurance Management Software in India with Insurance CRM, Policy Management System, Investment Management Software and Loan Management Software for agents, brokers and financial businesses.",
      "publisher": {
        "@id": "https://insuraa.in/#organization"
      },
      "offers": {
        "@type": "Offer",
        "priceCurrency": "INR",
        "price": "0",
        "availability": "https://schema.org/InStock"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://insuraa.in<?php echo $_SERVER['REQUEST_URI']; ?>#webpage",
      "url": "https://insuraa.in<?php echo $_SERVER['REQUEST_URI']; ?>",
      "name": "Insurance Agent Profile | Powered by Insuraa",
      "isPartOf": {
        "@id": "https://insuraa.in/#website"
      },
      "about": {
        "@id": "https://insuraa.in/#software"
      }
    }
  ]
}
</script>

</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card mt-5 pb-3">
        <div class="media">
            <img src="<?php echo base_url('upload/agent/').$card['vprofile'];?>" class="width100">
        </div>
        <div class="svgdiv">
            <img src="<?php echo @$img; ?>"/>
        </div>
        
        <div class="media ma10">
            <div class="vl"></div>
            <a class="savecontact" href="<?php echo base_url('vcf/').@$card['id'];?>">
                <i class="fas fa-user" aria-hidden="true"></i> Save Contact
            </a>
            <div class="media-body vname">
                <?php if(@$card['vname']){ ?>
                    <h2 class="mt-1 mb-0"><?php echo @$card['vname'];?></h2> 
                <?php } ?>
                <?php if(@$card['vdetail']){ ?>
                    <h5 class="text-muted"><?php echo @$card['vdetail'];?></h5>
                <?php } ?>
            </div>
        </div>
        <?php
            $alltype = $this->db->select("*")->where("uid",@$card['id'])->get("tbl_types")->row_array();
        ?>
        <?php if(@$card['vemail']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 mailto">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-envelope fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a href="mailto:<?php echo @$card['vemail'];?>"><?php echo @$card['vemail'];?></a></span>
                    <p class="tytyty"><?php echo @$alltype['email_type'];?></p> 
                </div>
            </div>
        </div>
        <?php } ?>
        
        <?php if($card['id'] == 7308){ ?>
            
            <?php if(@$card['wp']){ ?>
            <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 wpme">
                <div class="d-flex flex-row align-items-center">
                    <i class="fab fa-whatsapp fas-round" style="font-size: 20px;"></i>
                    <div class="d-flex flex-row align-items-start ml-3">
                        <span><a href="https://api.whatsapp.com/send?phone=13474333446"><?php echo @$card['wp'];?></a></span>
                        <p class="tytyty"><?php echo @$alltype['wp_type'];?></p> 
                    </div>
                </div>
            </div>
            <?php } ?>
            
        <?php }else{ ?>
        
            <?php if(@$card['wp']){ ?>
            <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 wpme">
                <div class="d-flex flex-row align-items-center">
                    <i class="fab fa-whatsapp fas-round" style="font-size: 20px;"></i>
                    <div class="d-flex flex-row align-items-start ml-3">
                        <span><a href="https://api.whatsapp.com/send?phone=91<?php echo @$card['wp'];?>"><?php echo @$card['wp'];?></a></span>
                        <p class="tytyty"><?php echo @$alltype['wp_type'];?></p> 
                    </div>
                </div>
            </div>
            <?php } ?>
        
        <?php } ?>
        
        <?php if(@$card['vnumber']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 vnumber">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-phone fas-round" style="transform:rotate(90deg);"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a href="tel:<?php echo @$card['vnumber'];?>"><?php echo @$card['vnumber'];?></a></span>
                    <p class="tytyty"><?php echo @$alltype['number1_type'];?></p>    
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['vnumber2']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 vnumber2">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-phone fas-round" style="transform:rotate(90deg);"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a href="tel:<?php echo @$card['vnumber2'];?>"><?php echo @$card['vnumber2'];?></a></span>
                    <p class="tytyty"><?php echo @$alltype['number2_type'];?></p>    
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['about_us']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 about_us">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-bars fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><?php echo @$card['about_us'];?></span>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['vaddress']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 gmaplink vaddress">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-map fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span class="addressspan"><a target="_blank" href="<?php echo @$card['gmaplink'];?>"><?php echo @$card['vaddress'];?></a></span>
                    <?php 
                        $cc = strlen(@$card['vaddress']);
                        if($cc < 40){ 
                    ?>
                        <p class="tytyty_add2"><?php echo @$alltype['address_type'];?></p>
                    <?php }else{ ?>
                        <p class="tytyty_add"><?php echo @$alltype['address_type'];?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['vaddress2']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 gmaplink vaddress">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-map fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span class="addressspan"><a target="_blank" href="<?php echo @$card['gmaplink2'];?>"><?php echo @$card['vaddress2'];?></a></span>
                    <?php 
                        $cc = strlen(@$card['vaddress2']);
                        if($cc < 40){ 
                    ?>
                        <p class="tytyty_add2"><?php echo @$alltype['address_typee'];?></p>
                    <?php }else{ ?>
                        <p class="tytyty_add"><?php echo @$alltype['address_typee'];?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['vdate'] != "0000-00-00"){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 date_type">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-calendar fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a><?php echo date('d M Y', strtotime(@$card['vdate']));;?></a></span>
                    <p class="tytyty"><?php echo @$alltype['date_type'];?></p>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$card['gst']){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 date_type">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-check-circle fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a><?php echo @$card['gst'];?></a></span>
                    <p class="tytyty">GST</p>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(@$alltype['extra_op'] == "Text"){ ?>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 vnumber2">
            <div class="d-flex flex-row align-items-center">
                <i class="fas fa-th-large fas-round"></i>
                <div class="d-flex flex-row align-items-start ml-3">
                    <span><a href="<?php echo @$alltype['extra_link'];?>"><?php echo @$alltype['extra_text'];?></a></span>
                    <p class="tytyty"><?php echo @$alltype['extra_type'];?></p>    
                </div>
            </div>
        </div>
        <?php }elseif(@$alltype['extra_op'] == "Button"){ ?>
            <div class="download_link">
                <a href="<?php echo @$alltype['extra_link'];?>" class="bbll">
                <div class="align-items-center download_btn">
                    <div class="ml-3">
                        <span><?php echo @$alltype['extra_text'];?></span>
                    </div>
                </div>
                </a>
            </div>
        <?php } ?>
     
        <?php if(@$card['download_link']){ ?>
        <div class="download_link">
            <a href="<?php echo @$card['download_link'];?>" class="bbll">
            <div class="align-items-center download_btn">
                <div class="ml-3">
                    <span><?php echo @$alltype['dlink_type'];?></span>
                </div>
            </div>
            </a>
        </div>
        <?php } ?>
        
        <div class="download_link">
            <a href="javascript:void(0)" class="bbll" data-toggle="modal" data-target="#fillForm">
            <div class="align-items-center download_btn">
                <div class="ml-3">
                    <span>Enquiry Now</span>
                </div>
            </div>
            </a>
        </div>

        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 social_div fullwidthdiv">
            <div class="d-flex flex-row align-items-center all-center">
                <?php if(@$card['fb']){ ?>
                <a href="<?php echo @$card['fb'];?>">
                    <i class="fab fa-facebook fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['insta']){ ?>
                <a href="<?php echo @$card['insta'];?>">
                    <i class="fab fa-instagram fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['tw']){ ?>
                <a href="<?php echo @$card['tw'];?>">
                    <i class="fab fa-twitter fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['li']){ ?>
                <a href="<?php echo @$card['li'];?>">
                    <i class="fab fa-linkedin fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['yo']){ ?>
                <a href="<?php echo @$card['yo'];?>">
                    <i class="fab fa-youtube fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['pi']){ ?>
                <a href="<?php echo @$card['pi'];?>">
                    <i class="fab fa-pinterest fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['pii']){ ?>
                <a href="<?php echo @$card['pii'];?>">
                    <i class="fas fa-globe fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['wec']){ ?>
                <a href="<?php echo @$card['wec'];?>">
                    <i class="fab fa-weixin fas-social"></i>
                </a>
                &nbsp; &nbsp;
                <?php } ?>
                <?php if(@$card['tel']){ ?>
                <a href="<?php echo @$card['tel'];?>">
                    <i class="fab fa-telegram fas-social"></i>
                </a>
                <?php } ?>
            </div>
        </div>
        
        <div class="whatsapp_share tabsss">
           <div class="profile-setup greybg mailbg" style="display:block;">
                <?php
                    $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                ?>
                <input type="hidden" name="whatsapp_url" id="whatsapp_url" value="<?php echo $url;?>">
                <input type="hidden" name="card_id" id="card_id" value="<?php echo $card['id'];?>">
                <input type="hidden" name="cc" id="cc" value="91">
                <input type="tel" name="whatsapp" id="whatsapp" placeholder="Enter whatsapp number">
                <button type="button" onClick="whatsappshare()"><i class="fab fa-whatsapp"></i> Share</button>
           </div>
           <center class="powerby">
               <img class="main_logo" src="<?php echo base_url();?>assets/insuraa.png" style="width: 150px;margin: 10px 0px 0px;" alt="Insuraa : Insurance Agents Software" />
               <p>Powered By <a href="<?php echo base_url();?>">Insuraa</a></p>
           </center>
       </div>
        
    </div>
</div>    

<style>
@media only screen and (max-width: 600px) {
.float-button {
    text-decoration: none;
    position: fixed;
    padding: 10px 15px;
    bottom: 30px;
    right: 30px;
    color: #fff;
    background-color: #4caf50;
    border-radius: 30px 30px 5px 30px;
    z-index: 100;
    font-family: Arial;
    font-size: 17px;
    animation: whatsapp-animation 0.5s ease-in-out;
    box-shadow: 1px 2px 5px 2px rgb(30 30 30 / 30%);
    transition: all 0.3s ease-out;
    display:block !important;
}
.float-button:hover {
    color: #fff;
    background-color: #4caf50;
}
.float-button .fa-whatsapp {
    font-size: 20px !important;
    padding-right: 5px;
    padding-left: 5px;
    background-color: #ffffff;
    padding: 9px 10px;
    border-radius: 100px;
    color: #4caf50;
}
}
</style>
<a href="javascript:void(0)" target="_blank" class="float-button share-button" style="display:none">
    <i class="fa fa-share-alt"></i></span>
</a>
<script>
const shareButton = document.querySelector('.share-button');
shareButton.addEventListener('click', event => {
  if (navigator.share) { 
   navigator.share({
      title: '<?php echo @$card['vname'];?>',
      url: '<?php echo $myurl;?>'
    }).then(() => {
    //   console.log('Thanks for sharing!');
    })
    .catch(console.error);
    } else {
        shareDialog.classList.add('is-open');
    }
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/utils.min.js"></script>
<script>
// set Country code
const input = document.querySelector('#whatsapp');
const iti = window.intlTelInput(input, {
    initialCountry: 'auto',
    geoIpLookup: (success) => {
        fetch('https://ipinfo.io', {
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then((response) => response.json())
        .then((data) => {
            const countryCode = (data && data.country) ? data.country : '';
            success(countryCode);
        });
    },
});
</script>

<script>
function whatsappshare(){
    // var wpn = $("#whatsapp").val();
    var cid = $("#card_id").val();
    var cc = iti.getNumber();
    var url = $("#whatsapp_url").val();
    $.ajax
    ({
        url:'<?php echo site_url("website/welcome_whatsappshare"); ?>',
        data:{cid:cid,url:url,cc:cc},
        type:'POST',
        success:function(rurl) 
        {
          location.href = rurl;
        }
    });
}
$(".mailto").click(function() {
    window.location = "mailto:<?php echo @$card['vemail'];?>";
});
$(".wpme").click(function() {
    window.location = "https://api.whatsapp.com/send?phone=91<?php echo @$card['wp'];?>";
});
$(".vnumber").click(function() {
    window.location = "tel:<?php echo @$card['vnumber'];?>";
});
$(".vnumber2").click(function() {
    window.location = "tel:<?php echo @$card['vnumber2'];?>";
});
$(".gmaplink").click(function() {
    window.location = "<?php echo @$card['gmaplink'];?>";
});
</script>  
<script>
// addToHomescreen();
</script>

<?php
    $up['hit'] = $card['hit']+1;
  	$this->db->where('id',$card['id']);
  	$this->db->update('tbl_admin', $up);
?> 

<style>
#fillForm .modal-dialog{
    border-radius: 10px;
    border: none;
    height: 100vh;
}
#fillForm .modal-content{
    border: none;
       border-radius: 6px;
}
h4.modal-title{
    font-size: 16px;
    margin-left: -20px;
    margin-top: 10px;
}  
.form-control:focus {
    color: #495057;
    background-color: #fff;
    border-color: unset;
    outline: 0;
    box-shadow: none;
}
#fillForm .close {
    border: none !important;
    color: #ffffff;
    opacity: 1;
    position: absolute;
    right: 19px;
    margin-top: -100px;
    background-color: #222;
    padding: 5px 10px 7px;
    border-radius: 4px;
    font-weight: 400;
}
success:not(:disabled):not(.disabled):active:focus, .show>.btn-success.dropdown-toggle:focus {
    box-shadow: unset;
}
.btn-primary:not(:disabled):not(.disabled).active:focus, .btn-primary:not(:disabled):not(.disabled):active:focus, .show>.btn-primary.dropdown-toggle:focus {
    box-shadow: unset !important;
}
</style>
<div id="fillForm" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        
        <center style="width:100%;">
            <img class="main_logo" src="<?php echo base_url();?>assets/insuraa.png" style="width: 150px;margin: 10px 0px 0px;" alt="Insuraa : Insurance Agents Software" />
            <br>
            <h4 class="modal-title" >Contact to Agent</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </center>
      </div>
      <div class="modal-body">
        <form action="<?php base_url('website/post_fillform');?>" method="post" id="contactform">
          <input type="hidden" class="form-control" name="cid" id="cid" value="<?php echo @$card['id'];?>">
          <?php
            $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
          ?>
          <input type="hidden" class="form-control" name="link" id="link" value="<?php echo $actual_link;?>">
          <div class="form-group">
            <label for="name">Name</label>
            <input type="name" class="form-control" name="name" id="name" required>
          </div>
          <div class="form-group">
            <label for="number">Number</label>
            <input type="number" class="form-control" name="number" id="number" required>
          </div>
          <div class="form-group">
            <label for="service">Service Interested</label>
            <select class="form-control" name="service" id="service" required>
                <option>Select Service</option>
                <option value="1">Insurance</option>
                <option value="2">Investment</option>
                <option value="3">Loan</option>
            </select>
          </div>
          <div class="form-group">
            <label for="message">Message</label>
            <textarea type="number" class="form-control" name="message" id="message" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary active" style="width: 100%;padding:10px;background-color: #2d419c;border: none;">Submit</button>
        </form>
        <div id="successMsg" class="alert alert-success mt-3" style="display: none;text-align: center;margin: 0px;margin-top: 0px !important;">
            <br><br>
            <i class="fa fa-check-circle fa-5x"></i>
            <br><br>
            Inquiry Submitted Successfully!
            <br><br>
        </div>
        <div id="ErrorMsg" class="alert alert-danger mt-3" style="display: none;text-align: center;margin: 0px;margin-top: 0px !important;">
            <br><br>
            <i class="fa fa-times-circle fa-5x"></i>
            <br><br>
            Something went wrong! Please try again.
            <br><br>
        </div> 
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function () {
    $("#contactform").submit(function (e) {
      e.preventDefault();
      
      $.ajax({
        url: "<?php echo base_url('website/post_fillform'); ?>",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function (response) {
          if (response.status == "success") {
            $("#contactform")[0].reset();
            $("#contactform").hide();
            $("#successMsg").fadeIn(500);
          } else {
            $("#ErrorMsg").fadeIn(500);
          }
        },
        error: function () {
          $("#ErrorMsg").fadeIn(500);
        }
      });
    });
  });
</script>


</body>
</html>