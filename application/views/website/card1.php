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

<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="<?php echo base_url('assets/homescreen/icon');?>/ms-icon-144x144.png">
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


<link href="https://fonts.googleapis.com/css2?family=Paytone+One&amp;display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.4.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" id="hcode-style-css" href="<?php echo base_url('assets/dvcard-new/itappit/');?>view_custom4c56.css?ver=2.0.2" type="text/css" media="all">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css">
<link rel="shortcut icon" href="<?php echo base_url('assets/favicon.png');?>" type="image/x-icon" />
<style>
.iti__country-name, .iti__flag-box {
    margin-right: 6px;
    color: #222;
}
.iti__dial-code {
    color: #000000;
}
h1, h2, .h1, .h2 {
    font-weight: 600 !important;
}
<?php if(@$card['color'] == 'color1'){ ?>
    .customernames h2 {
        color: #8f60de;
    }
    a.addtocontact {
        background: #8f60de !important;
    } 
    a.phoneiconsright{
        border: 1px solid #8f60de;
    }
    .social_defualt_profiles ul li a{
        background: #8f60de;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #8f60de;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #8f60de;
        background-color: #eee7fa;
    }
    .ttview{
        background-color: #8f60de;
    }
    .tabsss .fa{
        color: #8f60de !important;
    }
    .profile-setup{
        border: 1px solid #8f60de;
    }
    .tytyty{
        color: #8f60de !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #8f60de;
        background-color: #8f60de;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #8f60de;
        background-color: #8f60de;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon1.svg');
    ?>
<?php }elseif(@$card['color'] == 'color2'){ ?>
    .customernames h2 {
        color: #3a59ae;
    }
    a.addtocontact {
        background: #3a59ae !important;
    }
    a.phoneiconsright{
        border: 1px solid #3a59ae;
    }
    .social_defualt_profiles ul li a{
        background: #3a59ae;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #3a59ae;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #3a59ae;
        background-color: #e2e6f3;
    }
    .ttview{
        background-color: #3a59ae;
    }
    .tabsss .fa{
        color: #3a59ae !important;
    }
    .profile-setup{
        border: 1px solid #3a59ae;
    }
    .tytyty{
        color: #3a59ae !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #3a59ae;
        background-color: #3a59ae;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #3a59ae;
        background-color: #3a59ae;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon2.svg');
    ?>
<?php }elseif(@$card['color'] == 'color3'){ ?>
    .customernames h2 {
        color: #628af8;
    }
    a.addtocontact {
        background: #628af8 !important;
    }
    a.phoneiconsright{
        border: 1px solid #628af8;
    }
    .social_defualt_profiles ul li a{
        background: #628af8;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #628af8;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #628af8;
        background-color: #e8eefe;
    }
    .ttview{
        background-color: #628af8;
    }
    .tabsss .fa{
        color: #628af8 !important;
    }
    .profile-setup{
        border: 1px solid #628af8;
    }
    .tytyty{
        color: #628af8 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #628af8;
        background-color: #628af8;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #628af8;
        background-color: #628af8;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon3.svg');
    ?>
<?php }elseif(@$card['color'] == 'color4'){ ?>
    .customernames h2 {
        color: #6dd3c7;
    }
    a.addtocontact {
        background: #6dd3c7 !important;
    }
    a.phoneiconsright{
        border: 1px solid #6dd3c7;
    }
    .social_defualt_profiles ul li a{
        background: #6dd3c7;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #6dd3c7;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #6dd3c7;
        background-color: #e9f8f7;
    }
    .ttview{
        background-color: #6dd3c7;
    }
    .tabsss .fa{
        color: #6dd3c7 !important;
    }
    .profile-setup{
        border: 1px solid #6dd3c7;
    }
    .tytyty{
        color: #6dd3c7 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #6dd3c7;
        background-color: #6dd3c7;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #6dd3c7;
        background-color: #6dd3c7;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon4.svg');
    ?>
<?php }elseif(@$card['color'] == 'color5'){ ?>
    .customernames h2 {
        color: #3bb55d;
    }
    a.addtocontact {
        background: #3bb55d !important;
    }
    a.phoneiconsright{
        border: 1px solid #3bb55d;
    }
    .social_defualt_profiles ul li a{
        background: #3bb55d;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #3bb55d;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #3bb55d;
        background-color: #e2f4e7;
    }
    .ttview{
        background-color: #3bb55d;
    }
    .tabsss .fa{
        color: #3bb55d !important;
    }
    .profile-setup{
        border: 1px solid #3bb55d;
    }
    .tytyty{
        color: #3bb55d !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #3bb55d;
        background-color: #3bb55d;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #3bb55d;
        background-color: #3bb55d;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon5.svg');
    ?>
<?php }elseif(@$card['color'] == 'color6'){ ?>
    .customernames h2 {
        color: #ffc631;
    }
    .addtocontact {
        background: #ffc631 !important;
    }
    a.phoneiconsright{
        border: 1px solid #ffc631;
    }
    .social_defualt_profiles ul li a{
        background: #ffc631;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #ffc631;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #ffc631;
        background-color: #fff7e0;
    }
    .ttview{
        background-color: #ffc631;
    }
    .tabsss .fa{
        color: #ffc631 !important;
    }
    .profile-setup{
        border: 1px solid #ffc631;
    }
    .tytyty{
        color: #ffc631 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #ffc631;
        background-color: #ffc631;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #ffc631;
        background-color: #ffc631;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon6.svg');
    ?>
<?php }elseif(@$card['color'] == 'color7'){ ?>
    .customernames h2 {
        color: #ff8c39;
    }
    a.addtocontact {
        background: #ff8c39 !important;
    }
    a.phoneiconsright{
        border: 1px solid #ff8c39;
    }
    .social_defualt_profiles ul li a{
        background: #ff8c39;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #ff8c39;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #ff8c39;
        background-color: #ffeee1;
    }
    .ttview{
        background-color: #ff8c39;
    }
    .tabsss .fa{
        color: #ff8c39 !important;
    }
    .profile-setup{
        border: 1px solid #ff8c39;
    }
    .tytyty{
        color: #ff8c39 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #ff8c39;
        background-color: #ff8c39;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #ff8c39;
        background-color: #ff8c39;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon7.svg');
    ?>
<?php }elseif(@$card['color'] == 'color8'){ ?>
    .customernames h2 {
        color: #ea3a2e;
    }
    a.addtocontact {
        background: #ea3a2e !important;
    }
    a.phoneiconsright{
        border: 1px solid #ea3a2e;
    }
    .social_defualt_profiles ul li a{
        background: #ea3a2e;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #ea3a2e;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #ea3a2e;
        background-color: #fce2e0;
    }
    .ttview{
        background-color: #ea3a2e;
    }
    .tabsss .fa{
        color: #ea3a2e !important;
    }
    .profile-setup{
        border: 1px solid #ea3a2e;
    }
    .tytyty{
        color: #ea3a2e !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #ea3a2e;
        background-color: #ea3a2e;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #ea3a2e;
        background-color: #ea3a2e;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon8.svg');
    ?>
<?php }elseif(@$card['color'] == 'color9'){ ?>
    .customernames h2 {
        color: #ee85dd;
    }
    a.addtocontact {
        background: #ee85dd !important;
    }
    a.phoneiconsright{
        border: 1px solid #ee85dd;
    }
    .social_defualt_profiles ul li a{
        background: #ee85dd;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #ee85dd;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #ee85dd;
        background-color: #fbe8f8;
    }
    .ttview{
        background-color: #ee85dd;
    }
    .tabsss .fa{
        color: #ee85dd !important;
    }
    .profile-setup{
        border: 1px solid #ee85dd;
    }
    .tytyty{
        color: #ee85dd !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #ee85dd;
        background-color: #ee85dd;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #ee85dd;
        background-color: #ee85dd;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon9.svg');
    ?>
<?php }elseif(@$card['color'] == 'color10'){ ?>
    .customernames h2 {
        color: #4a4a4a;
    }
    a.addtocontact {
        background: #4a4a4a !important;
    }
    a.phoneiconsright{
        border: 1px solid #4a4a4a;
    }
    .social_defualt_profiles ul li a{
        background: #4a4a4a;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #4a4a4a;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #4a4a4a;
        background-color: #e4e4e4;
    }
    .ttview{
        background-color: #4a4a4a;
    }
    .tabsss .fa{
        color: #4a4a4a !important;
    }
    .profile-setup{
        border: 1px solid #4a4a4a;
    }
    .tytyty{
        color: #4a4a4a !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #4a4a4a;
        background-color: #4a4a4a;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #4a4a4a;
        background-color: #4a4a4a;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon10.svg');
    ?>
<?php }elseif(@$card['color'] == 'color11'){ ?>
    .customernames h2 {
        color: #B0CB1F;
    }
    a.addtocontact {
        background: #B0CB1F !important;
    }
    a.phoneiconsright{
        border: 1px solid #B0CB1F;
    }
    .social_defualt_profiles ul li a{
        background: #B0CB1F;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #B0CB1F;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #B0CB1F;
        background-color: #f8faeb;
    }
    .ttview{
        background-color: #B0CB1F;
    }
    .tabsss .fa{
        color: #B0CB1F !important;
    }
    .profile-setup{
        border: 1px solid #B0CB1F;
    }
    .tytyty{
        color: #B0CB1F !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #B0CB1F;
        background-color: #B0CB1F;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #B0CB1F;
        background-color: #B0CB1F;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon11.svg');
    ?>
<?php }elseif(@$card['color'] == 'color12'){ ?>
    .customernames h2 {
        color: #C56B35;
    }
    a.addtocontact {
        background: #C56B35 !important;
    }
    a.phoneiconsright{
        border: 1px solid #C56B35;
    }
    .social_defualt_profiles ul li a{
        background: #C56B35;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #C56B35;
    }
    .ttview{
        background-color: #C56B35;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #C56B35;
        background-color: #f9f0ea;
    }
    .tabsss .fa{
        color: #C56B35 !important;
    }
    .profile-setup{
        border: 1px solid #C56B35;
    }
    .tytyty{
        color: #C56B35 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #C56B35;
        background-color: #C56B35;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #C56B35;
        background-color: #C56B35;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon12.svg');
    ?>
<?php }elseif(@$card['color'] == 'color13'){ ?>
    .customernames h2 {
        color: #782d89;
    }
    a.addtocontact {
        background: #782d89 !important;
    }
    a.phoneiconsright{
        border: 1px solid #782d89;
    }
    .social_defualt_profiles ul li a{
        background: #782d89;
    }
    a.togglemeu i {
        font-size: 24px;
        color: #782d89;
    }
    .ttview{
        background-color: #782d89;
    }
    .allapplications-itappid .profile-setup:hover{
        border: 1px solid #782d89;
        background-color: #f0e7f2;
    }
    .tabsss .fa{
        color: #782d89 !important;
    }
    .profile-setup{
        border: 1px solid #782d89;
    }
    .tytyty{
        color: #782d89 !important;
    }
    .download_btn .profile-setup{
        border: 1px solid #782d89;
        background-color: #782d89;
    }
    .download_btn .profile-setup:hover{
        border: 1px solid #782d89;
        background-color: #782d89;
    }
    <?php
        $callimg = base_url('assets/hihello_design/Icon13.svg');
    ?>
<?php } ?>
.toggle-content .togglemeu {
    width: 32px;
    height: 32px;
    text-align: center;
    line-height: 32px;
    margin-top: -25px;
    margin-right: -7px;
}
a.addtocontact{
    border-radius: 30px;
}
.profile-setup i {
    color: #ffffff;
    font-size: 14px;
    line-height: 21px;
    margin-right: 6px;
}
.mobilemenu{
    position: absolute;
    top: 19px;
    z-index: 99;
    width: fit-content;
    right: 0px;
}
.mobilemenu ul {
    width: 100px;
    right: 0px;
}
.tabsss i{
    color: #000000;
    font-size: 18px;
    line-height: 16px;
    margin-right: 0px;
}
.tabsss p {
    color: #000000;
    margin: 0px;
    font-size: 16px;
}
img.callicons{
    width: 51px !important;
}
.tytyty{
    font-size: 12px !important;
    float: unset !important;
    margin-bottom: 0px !important;
    margin-top: -25px !important;
    margin-left: -7px !important;
    position: absolute;
    background-color: #fff !important;
    padding: 0px 7px !important;
}
.ttview {
    position: absolute;
    margin-top: -25px;
    font-size: 12px;
    padding: 0px 10px;
    border-radius: 25px;
    color: #ffff;
    right: 0;
}
.powerby p{
    color: #222;
    margin-top: -5px;
    padding: 4px;
}
.powerby p a{
    color: #222;
}
.whatsapp_share .profile-setup{
    display: block;
    background: #ededed;
    border: none;
}
.whatsapp_share #whatsapp{
    width: 82%;
    height: 25px;
    padding: 10px 10px 10px 62px;
    border: none;
    background-color: #fff;
    border-radius: 4px;
}
.whatsapp_share button i{
    color: #fff; 
}
.whatsapp_share button{
    width: 110px;
    background-color: #4caf50;
    border: none;
    height: 45px;
    font-size: 18px;
    color: #fff;
    border-radius: 5px;
    position: absolute;
    margin-left: -13px;
    right: 13px;
    margin-top: -45px;
}
.social_defualt_profiles li{
    margin: 0px 10px 20px 0px;
}
.download_btn .profile-setup{
    text-align: center;
    width: 100%;
    border-radius: 30px;
}
.download_btn .profile-setup div{
    width: 100%;
    font-size: 18px;
}
.sss {
    position: absolute;
    height: 45px;
    border-radius: 5px;
    border-color: #ddd;
}
.whatsapp_share #whatsapp {
    width: 123%;
    height: 45px;
    padding: 10px 10px 10px 45px;
    border: none;
    background-color: #fff;
    border-radius: 4px;
}
.whatsapp_share button{
    margin-top: 0px !important;
}
@media only screen and (max-width: 600px) {
.whatsapp_share button{
    width: 110px;
    background-color: #4caf50;
    border: none;
    height: 45px;
    font-size: 18px;
    color: #fff;
    border-radius: 5px;
    position: absolute;
    margin-left: -13px;
    right: 8px;
    margin-top: -45px;
}
}
<?php echo @$card['google_map'];?>
</style>

<!--<link rel="manifest" id="manifest-placeholder">-->
<?php
    $myurl = $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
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
<body class="viewprofile_edit" oncontextmenu="return false;">
   <div class="profile-views">
      <div class="container">
         <div class="logo_images">
            <div class="toggle-content">
               <?php
                if($card['view_card'] == 'Show'){
                    echo "<span class='ttview'>Total View : ".$card['hit']." </span>";
                }
               ?>
            </div>
         </div>
         <div class="col-lg-12 personal-info">
            <div class="personal-info-title"></div>
            <div class="fullnameheader itappid-mobile">
               <div class="fullheadername">
                  <div class="profile-setup greybg">
                     <div class="profilebuttonright">
                        <img src="<?php echo base_url('upload/agent/').$card['vprofile'];?>" class="img-responsive img-circle profile_img" />
                        <div class="profile-setupcontent">
                           <div class="addconnect-colume">
                              <a href="<?php echo base_url('vcf/').@$card['id'];?>" class="addtocontact">
                                  <i class="fa fa-user"></i> Save Contact
                              </a>
                              <a href="tel:<?php echo @$card['vnumber'];?>" class="phoneiconsright">
                                <img src="<?php echo $callimg;?>" class="callicons">
                              </a>
                           </div>
                        </div>
                     </div>
                     <div class="customernames">
                        <h2><?php echo @$card['vname'];?> </h2>
                        <p class="profile_titles"><?php echo @$card['vdetail'];?></p>
                     </div>
                  </div>
               </div>
               <div class="social_defualt_profiles">
                  <ul>
                    <?php if(@$card['fb']){ ?>
                     <li><a href="<?php echo $card['fb'];?>" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['insta']){ ?>
                     <li><a href="<?php echo $card['insta'];?>"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['tw']){ ?>
                     <li><a href="<?php echo $card['tw'];?>"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <?php } ?> 
                    <?php if(@$card['li']){ ?>
                     <li><a href="<?php echo $card['li'];?>"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                    <?php } ?> 
                    <?php if(@$card['yo']){ ?>
                     <li><a href="<?php echo $card['yo'];?>"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['pi']){ ?>
                     <li><a href="<?php echo $card['pi'];?>"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['pii']){ ?>
                     <li><a href="<?php echo $card['pii'];?>"><i class="fa fa-globe" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['wec']){ ?>
                     <li><a href="<?php echo $card['wec'];?>"><i class="fa fa-wechat" aria-hidden="true"></i></a></li>
                    <?php } ?>
                    <?php if(@$card['tel']){ ?>
                     <li><a href="<?php echo $card['tel'];?>"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="24" height="24" viewBox="0 0 24 24" style=" fill:#ffffff;padding: 10px;"><path d="M 20.302734 2.984375 C 20.013769 2.996945 19.748583 3.080055 19.515625 3.171875 C 19.300407 3.256634 18.52754 3.5814726 17.296875 4.0976562 C 16.06621 4.61384 14.435476 5.2982348 12.697266 6.0292969 C 9.2208449 7.4914211 5.314238 9.1361259 3.3125 9.9785156 C 3.243759 10.007156 2.9645852 10.092621 2.65625 10.328125 C 2.3471996 10.564176 2.0039062 11.076462 2.0039062 11.636719 C 2.0039062 12.088671 2.2295201 12.548966 2.5019531 12.8125 C 2.7743861 13.076034 3.0504903 13.199244 3.28125 13.291016 C 3.9563403 13.559857 6.0424892 14.392968 6.9492188 14.755859 C 7.2668647 15.707799 8.0129251 17.950071 8.1875 18.501953 L 8.1855469 18.501953 C 8.3275588 18.951162 8.4659791 19.243913 8.6582031 19.488281 C 8.7543151 19.610465 8.8690398 19.721184 9.0097656 19.808594 C 9.0637596 19.842134 9.1235454 19.868148 9.1835938 19.892578 C 9.191962 19.896131 9.2005867 19.897012 9.2089844 19.900391 L 9.1855469 19.894531 C 9.2029579 19.901531 9.2185841 19.911859 9.2363281 19.917969 C 9.2652427 19.927926 9.2852873 19.927599 9.3242188 19.935547 C 9.4612233 19.977694 9.5979794 20.005859 9.7246094 20.005859 C 10.26822 20.005859 10.601562 19.710938 10.601562 19.710938 L 10.623047 19.695312 L 12.970703 17.708984 L 15.845703 20.367188 C 15.897113 20.439837 16.308174 20.998047 17.261719 20.998047 C 17.829844 20.998047 18.280978 20.718791 18.568359 20.423828 C 18.855741 20.128866 19.034757 19.82706 19.115234 19.417969 L 19.115234 19.414062 L 19.115234 19.412109 C 19.171124 19.121728 21.931641 5.265625 21.931641 5.265625 L 21.925781 5.2890625 C 22.01148 4.9067181 22.036735 4.5369631 21.935547 4.1601562 C 21.834358 3.7833495 21.561271 3.4156252 21.232422 3.2226562 C 20.903572 3.0296874 20.591699 2.9718046 20.302734 2.984375 z M 19.908203 5.1738281 C 19.799749 5.7182284 17.343164 18.059965 17.183594 18.878906 L 14.328125 16.240234 C 13.59209 15.559749 12.44438 15.535812 11.679688 16.181641 L 10.222656 17.414062 L 11 14.375 C 11 14.375 16.362547 8.9468594 16.685547 8.6308594 C 16.945547 8.3778594 17 8.2891719 17 8.2011719 C 17 8.0841719 16.939781 8 16.800781 8 C 16.675781 8 16.506016 8.1197812 16.416016 8.1757812 C 15.267511 8.8918132 10.350132 11.694224 7.96875 13.048828 C 7.8792978 12.995267 7.7913128 12.939666 7.6933594 12.900391 C 6.9119785 12.587666 5.4101276 11.985551 4.53125 11.634766 C 6.6055146 10.76177 10.161156 9.2658083 13.472656 7.8730469 C 15.210571 7.142109 16.840822 6.4570977 18.070312 5.9414062 C 19.108158 5.5060977 19.649538 5.2807035 19.908203 5.1738281 z M 17.152344 19.023438 C 17.152344 19.023438 17.154297 19.023438 17.154297 19.023438 C 17.154234 19.023761 17.152444 19.03095 17.152344 19.03125 C 17.154024 19.022709 17.151187 19.029588 17.152344 19.023438 z"></path></svg></a></li>
                    <?php } ?>
                  </ul>
               </div>
               <?php
                $alltype = $this->db->select("*")->where("uid",@$card['id'])->get("tbl_types")->row_array();
               ?>
               <!--  new profile infos-->
               <div class="allapplications-itappid new_profile_tabs">
                    <?php if(@$card['vemail']){ ?>
                    <a href="mailto:<?php echo @$card['vemail'];?>" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-envelope"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['email_type'];?></p> 
                               <p><?php echo @$card['vemail'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['wp']){ ?>
                    <a href="https://api.whatsapp.com/send?phone=91<?php echo @$card['wp'];?>" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-whatsapp"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['wp_type'];?></p> 
                               <p><?php echo @$card['wp'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['vnumber']){ ?>
                    <a href="tel:<?php echo @$card['vnumber'];?>" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-phone"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['number1_type'];?></p>     
                               <p><?php echo @$card['vnumber'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['vnumber2']){ ?>
                    <a href="tel:<?php echo @$card['vnumber2'];?>" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-phone"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['number2_type'];?></p>    
                               <p><?php echo @$card['vnumber2'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['about_us']){ ?>
                    <a href="" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-bars"></i>
                            <div class="profile-setupcontent">
                               <p><?php echo @$card['about_us'];?></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['vaddress']){ ?>
                    <a href="<?php echo @$card['gmaplink'];?>" class="tabsss" target="_blank">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-map-marker"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['address_type'];?></p>    
                               <p><?php echo @$card['vaddress'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['vaddress2']){ ?>
                    <a href="<?php echo @$card['gmaplink2'];?>" class="tabsss" target="_blank">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-map-marker"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['address_typee'];?></p>    
                               <p><?php echo @$card['vaddress2'];?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['gst']){ ?>
                    <a href="" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-check-circle"></i>
                            <div class="profile-setupcontent">
                                <p class="tytyty">GST</p>
                                <p><?php echo @$card['gst'];?></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php if(@$card['vdate'] != "0000-00-00"){ ?>
                    <a href="" class="tabsss">
                        <div class="profile-setup greybg mailbg" style="display:block;">
                            <i class="fa fa-calendar"></i>
                            <div class="profile-setupcontent">
                               <p class="tytyty"><?php echo @$alltype['date_type'];?></p>
                               <p><?php echo date('d M Y', strtotime(@$card['vdate']));?> <span><i class="fa fa-angle-right" aria-hidden="true"></i></span></p>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    
                    <?php if(@$alltype['extra_op'] == "Text"){ ?>
                        <a href="<?php echo @$alltype['extra_link'];?>" class="tabsss">
                            <div class="profile-setup greybg mailbg" style="display:block;">
                                <i class="fa fa-check-circle"></i>
                                <div class="profile-setupcontent">
                                    <p class="tytyty"><?php echo @$alltype['extra_type'];?></p>
                                    <p><?php echo @$alltype['extra_text'];?></span></p>
                                </div>
                            </div>
                        </a>
                    <?php }elseif(@$alltype['extra_op'] == "Button"){ ?>
                        <a href="<?php echo @$alltype['extra_link'];?>" class="tabsss">
                            <div class="download_btn">
                                <div class="profile-setup greybg mailbg" style="display:block;">
                                    <div><?php echo @$alltype['extra_text'];?></div>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                    
                    <?php if(@$card['download_link']){ ?>
                    <a href="<?php echo @$card['download_link'];?>" class="tabsss">
                        <div class="download_btn">
                            <div class="profile-setup greybg mailbg" style="display:block;">
                                <div><?php echo @$alltype['dlink_type'];?></div>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    
                    <a href="javascript:void(0)" class="tabsss contactbtn" data-toggle="modal" data-target="#fillForm">
                        <div class="download_btn">
                            <div class="profile-setup greybg mailbg" style="display:block;">
                                <div>Enquiry Now</div>
                            </div>
                        </div>
                    </a>
        
               </div>
               <div class="whatsapp_share tabsss">
                   <div class="profile-setup greybg mailbg" style="display:block;">
                        <?php
                            $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                        ?>
                        <input type="hidden" name="whatsapp_url" id="whatsapp_url" value="<?php echo $url;?>">
                        <input type="hidden" name="card_id" id="card_id" value="<?php echo $card['id'];?>">
                        <input type="number" name="whatsapp" id="whatsapp" placeholder="Enter whatsapp number">
                        <button type="button" onClick="whatsappshare()"><i class="fa fa-whatsapp" style="color:#fff !important;"></i> Share</button>
                   </div>
                   <center class="powerby">
                       <img class="main_logo" src="<?php echo base_url();?>assets/insuraa.png" style="width: 150px;margin: 10px;" alt="Insuraa : Insurance Agents Software" />
                       <p>Powered By <a href="<?php echo base_url();?>">Insuraa</a></p>
                   </center>
              </div>    
            </div>
         </div>
      </div>
   </div>
   
<script src="<?php echo base_url('assets/dvcard-new/itappit/jquery.min.js');?>"></script>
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
<!-- toggle -->
<script>
  $(document).ready(function(){
    $("#toggle_menu").click(function(){
      $(".mobilemenu").toggle();
    });
    
  });
  $(document).mouseup(function(e){
      var container = $(".mobilemenu");
      if(!container.is(e.target) && container.has(e.target).length === 0){
          container.hide();
      }
  });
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
</script>  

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

<?php
    $up['hit'] = $card['hit']+1;
  	$this->db->where('id',$card['id']);
  	$this->db->update('tbl_admin', $up);
?> 

<style>
#fillForm {
    overflow: hidden;
}
#fillForm .modal-dialog{
    border-radius: 10px;
    border: none;
}
#fillForm .modal-content{
    border: none;
       border-radius: 6px;
}
h4.modal-title {
    font-size: 15px;
    margin-left: -12px;
    margin-top: 3px;
    margin-bottom: 0px;
    font-weight: 500;
    color: #222;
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
    right: -15px;
    margin-top: -25px;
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

.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0, 0, 0, 0.6);
}

.modal-dialog {
  position: relative;
  margin: 10% auto;
  width: 90%;
  max-width: 500px;
}

.modal-content {
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
  animation: fadeIn 0.3s ease-in-out;
}

.modal-header {
  position: relative;
  text-align: center;
  padding: 10px 0;
  border-bottom: 1px solid #ddd;
}

.modal-header .close {
  position: absolute;
  right: 10px;
  top: 10px;
  font-size: 20px;
  color: #333;
  cursor: pointer;
}

.modal-header .close:hover {
  color: #ff0000;
}

.modal-title {
  font-size: 20px;
  font-weight: bold;
  color: #2d419c;
}

.modal-body {
  padding: 15px;
}

.modal-body form {
  display: flex;
  flex-direction: column;
}

.modal-body .form-group {
  margin-bottom: 15px;
}

.modal-body label {
  font-weight: 500;
  font-size: 14px;
}

.modal-body input,
.modal-body select,
.modal-body textarea {
  width: 100%;
  padding: 10px;
  font-size: 14px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.modal-body button {
  background-color: #29439d;
  color: white;
  padding: 15px;
  font-size: 16px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.modal-body button:hover {
  background-color: #1a2b7a;
}

#successMsg, #ErrorMsg {
  display: none;
  text-align: center;
  padding: 15px;
  border-radius: 5px;
  font-size: 16px;
  margin-top: 15px;
}

#successMsg {
  background-color: #d4edda;
  color: #155724;
}

#ErrorMsg {
  background-color: #f8d7da;
  color: #721c24;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.8);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}
.modal-dialog {
    max-width: 500px; 
    width: 100%;
    margin: 10% auto;
}

.modal-content {
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
    width: 100%; 
}

.modal-body {
    display: flex;
    flex-direction: column;
}

.modal-body .form-group {
    width: 100%;
}

.modal-body input,
.modal-body select,
.modal-body textarea {
    width: 100%; 
    box-sizing: border-box; 
}

.modal-body button {
    width: 100%;
}

@media screen and (max-width: 768px) {
    .modal-dialog {
        width: 90%;
        height: 100%;
        margin: 0;
    }

    .modal-content {
        height: 100vh;
        border-radius: 0 !important;
        display: flex;
        flex-direction: column;
    }

    .modal-body {
        flex-grow: 1;
        overflow-y: auto;
        padding: 15px 2px;
    }

    .modal-footer {
        flex-shrink: 0;
        padding: 10px;
        border-top: 1px solid #ddd;
    }

    .modal-body input,
    .modal-body select,
    .modal-body textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .modal-body button {
        width: 100%;
        font-size: 16px;
        padding: 12px;
    }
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
            <button type="button" class="close close-modal" data-dismiss="modal">&times;</button>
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
        <div id="successMsg" class="alert alert-success mt-3" style="display: none;text-align: center;margin: 0px;margin-top: 15px !important;">
            <br><br>
            <i class="fa fa-check-circle fa-5x"></i>
            <br><br>
            Inquiry Submitted Successfully!
            <br><br>
        </div>
        <div id="ErrorMsg" class="alert alert-danger mt-3" style="display: none;text-align: center;margin: 0px;margin-top: 15px !important;">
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
    $(".contactbtn").on("click", function () {
       document.getElementById("fillForm").style.display = "block";
    });

    $(".close-modal").on("click", function () {
      $("#fillForm").fadeOut(500);
    });
    
  });
</script>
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