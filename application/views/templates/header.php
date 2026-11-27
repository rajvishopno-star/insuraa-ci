<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Insuraa Admin</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->  
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
  <!-- Font Awesome -->  
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/font-awesome/css/font-awesome.min.css') ?>">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/Ionicons/css/ionicons.min.css') ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/AdminLTE.min.css') ?>">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/skins/_all-skins.min.css?v=3') ?>">
  <!-- Morris chart -->
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/morris.js/morris.css') ?>">
  <!-- jvectormap -->
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/jvectormap/jquery-jvectormap.css') ?>">
  <!-- Date Picker -->
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') ?>">
  <!-- Daterange picker -->  
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') ?>">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') ?>">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/select2/dist/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/fileinput/fileinput.min.css?v=2') ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/plugins/toastr/toastr.css') ?>">
  <!-- icheck -->
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/iCheck/all.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="shortcut icon" href="<?php echo base_url('assets/favicon.png');?>" type="image/x-icon" />
  
  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">


  <style type="text/css">
    .select2-container--default .select2-selection--multiple .select2-selection__choice{
      color: #222d32;
    }
    /*-----*/
    #toast-container .toast {
        box-shadow: 0 0 12px #000000;
        opacity: 1;
        width: 100% !important;
    }
    .toast-message{
        opacity: 1;
        font-size: 18px;
        line-height: 22px;
        text-transform: lowercase;
    }
  </style>



  <!-- jQuery 3 -->
  <script src="<?php echo base_url('assets/bower_components/jquery/dist/jquery.min.js') ?>"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="<?php echo base_url('assets/bower_components/jquery-ui/jquery-ui.min.js') ?>"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button);
  </script>
  <!-- Bootstrap 3.3.7 -->
  <script src="<?php echo base_url('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>
  <!-- Morris.js charts -->
  <script src="<?php echo base_url('assets/bower_components/raphael/raphael.min.js') ?>"></script>
  <script src="<?php echo base_url('assets/bower_components/morris.js/morris.min.js') ?>"></script>
  <!-- Sparkline -->
  <script src="<?php echo base_url('assets/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js') ?>"></script>
  <!-- jvectormap -->
  <script src="<?php echo base_url('assets/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js') ?>"></script>
  <script src="<?php echo base_url('assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js') ?>"></script>
  <!-- jQuery Knob Chart -->
  <script src="<?php echo base_url('assets/bower_components/jquery-knob/dist/jquery.knob.min.js') ?>"></script>
  <!-- daterangepicker -->
  <script src="<?php echo base_url('assets/bower_components/moment/min/moment.min.js') ?>"></script>
  <script src="<?php echo base_url('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js') ?>"></script>
  <!-- datepicker -->
  <script src="<?php echo base_url('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') ?>"></script>
  <!-- Bootstrap WYSIHTML5 -->
  <script src="<?php echo base_url('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') ?>"></script>
  <!-- Slimscroll -->
  <script src="<?php echo base_url('assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js') ?>"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url('assets/bower_components/fastclick/lib/fastclick.js') ?>"></script>
  <!-- Select2 -->
  <script src="<?php echo base_url('assets/bower_components/select2/dist/js/select2.full.min.js') ?>"></script>
  <!-- AdminLTE App -->  
  <script src="<?php echo base_url('assets/dist/js/adminlte.min.js') ?>"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <script src="<?php echo base_url('assets/dist/js/pages/dashboard.js?v=1') ?>"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo base_url('assets/dist/js/demo.js') ?>"></script>
  <script src="<?php echo base_url('assets/plugins/fileinput/fileinput.min.js') ?>"></script>

  <!-- ChartJS -->
  <!--<script src="<?php echo base_url('assets/bower_components/Chart.js/Chart.js') ?>"></script>-->

  <!-- icheck -->
  <script src="<?php echo base_url('assets/plugins/iCheck/icheck.min.js') ?>"></script>
  <script src="<?php echo base_url('assets/plugins/toastr/toastr.js') ?>"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- DataTables -->
<script src="<?php echo base_url('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?php echo base_url('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') ?>"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const allFaqs = document.querySelectorAll(
    "#projectAccordion > .accordion-item"
  );

  const toggleBtn = document.getElementById("faqToggleBtn");
  const limit = 10;
  let isExpanded = false;

  // Safety check
  if (!allFaqs.length || !toggleBtn) {
    console.error("FAQ items or button not found");
    return;
  }

  // Hide FAQs after 10
  allFaqs.forEach((item, index) => {
    if (index >= limit) {
      item.classList.add("faq-hidden");
    }
  });

  // Button click
  toggleBtn.addEventListener("click", function () {
    isExpanded = !isExpanded;

    allFaqs.forEach((item, index) => {
      if (index >= limit) {
        item.classList.toggle("faq-hidden", !isExpanded);
      }
    });

    toggleBtn.innerText = isExpanded
      ? "Show Less FAQs"
      : "Read More FAQs";
  });

});
</script>

<script>
options = {
  tapToDismiss: true,
  toastClass: 'toast',
  containerId: 'toast-container',
  debug: false,
  fadeIn: 300,
  fadeOut: 500,
  extendedTimeOut: 500,
  iconClass: 'toast-info',
  positionClass: 'toast-top-bottom',
  timeOut: 500,
  titleClass: 'toast-title',
  messageClass: 'toast-message'
}
</script>


<style>
/* rutika css */

.small-box h2 {
    background-color: #29449c;
    color: #ffffff;
    padding: 16px !important;
    text-align: center;
    border-bottom: 1px solid #ddd;
    border-radius: 4px 4px 0px 0px;
    font-size: 17px !important;
    letter-spacing: .5px;
}

.skin-blue .main-header .logo span.logo-lg b {
    color: #000;
}

 .navbar-nav .user-menu{
    background-color: #ff9b00;
  }
  .navbar-nav .dropdown{
    background-color: #ff9b00; 
  }
  .skin-blue .main-header li.user-header {
    background-color: #ff9b00;
  }
  .skin-blue .main-header .logo {
    background-color: #ffffff !important;
    color: #fff;
    border-bottom: 0 solid transparent;
}
.imggg{
    width: 100px;
    margin-top: -5px;
}
.skin-blue .main-header .logo{
    border-right: 1px solid #eee;
    border-bottom: 1px solid #eee;
}
.main-header .sidebar-toggle {
    float: left;
    background-color: transparent;
    background-image: none;
    padding: 14px 20px;
    font-family: fontAwesome;
    color: #29449c !important;
    font-size: 22px;
}
.skin-blue .main-header .navbar .nav>li>a {
    color: #fff;
    border-left: 1px solid #dddd;
}
.skin-blue .main-header li.user-header {
    background-color: #29449c !important;
    color: #fff !important;
}
.imggg{
    width: 200px;
    margin-top: -10px;
}
.skin-blue .main-header .logo{
    border-right: 1px solid #eee;
    border-bottom: 1px solid #eee;
}
.main-header .sidebar-toggle {
    float: left;
    background-color: transparent;
    background-image: none;
    padding: 14px 20px;
    font-family: fontAwesome;
    color: #29449c !important;
    font-size: 22px;
}
.skin-blue .main-header .navbar .nav>li>a {
    color: #fff;
    border-left: 1px solid #dddd;
}
.skin-blue .main-header li.user-header {
    background-color: #29449c !important;
    color: #fff !important;
}


    .select2-container--default .select2-selection--multiple .select2-selection__choice{
      color: #222d32;
    }
    /*-----*/
    #toast-container .toast {
        box-shadow: 0 0 12px #000000;
        opacity: 1;
        width: 100% !important;
    }
    .toast-message{
        opacity: 1;
        font-size: 18px;
        line-height: 22px;
        text-transform: lowercase;
    }

    /* rutika css */

    .main-header .navbar {
    min-height: 60px;
}

@media (min-width: 768px){
.navbar-nav>li>a {
    padding-top: 20px;
    padding-bottom: 19px;
}
}

.skin-blue .main-header .navbar {
    background-color: #fff !important;
    box-shadow: 10px 0.25rem 0.75rem rgba(18,38,63,.08);
}

.main-header .logo {
    height: 60px;
}

.main-sidebar {
    padding-top: 60px !important;
}

body.skin-blue.sidebar-mini {
    background-color: #f4f5f8;
}

.content-wrapper {
    background-color: #f4f5f8;
}

.skin-blue .wrapper, .skin-blue .main-sidebar, .skin-blue .left-side {
    background-color: #fff !important;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.1);
}

.skin-blue .sidebar a {
    color: #797c88 !important;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: .2px;
    transition: all .5s ease;
}

.skin-blue .sidebar-menu>li:hover>a, .skin-blue .sidebar-menu>li.active>a, .skin-blue .sidebar-menu>li.menu-open>a {
    color: #29449c !important;
    background-color: #fff !important;
    border-left-color: #29449c !important;
}

.skin-blue .main-header .navbar .sidebar-toggle:hover {
    color: #29449c;
    background-color: transparent;
}

.skin-blue .main-header .navbar .sidebar-toggle {
    color: #000;
}

.navbar-nav .dropdown {
    background-color: #f6f6f9 !important;
}

.navbar-nav .dropdown span.hidden-xs {
    font-size: 16px !important;
    text-transform: capitalize !important;
}

.navbar-nav>.user-menu>.dropdown-menu>li.user-header {
    height: auto;
}

.skin-blue .main-header li.user-header {
    background-color: #ededed;
    box-shadow: 0 0.25rem 0.75rem rgba(18,38,63,.08);
}

.navbar-nav>.user-menu>.dropdown-menu>.user-footer .btn-default {
    border: none;
    box-shadow: 5px 5px 1rem 0px rgba(18,38,63,.08);
    background-color: #fff;
}

.skin-blue .content-header {}

.skin-blue .content-header {padding: 20px 30px 5px;}

.skin-blue .content-header h1 {
    font-weight: 600;
    color: #495057;
}

.skin-blue .content-header h1 small {
    font-weight: 500;
}

.skin-blue .content-header {
    display: flex;
    justify-content: space-between;
}

.content-header>.breadcrumb {
    float: none !important;
    position: relative !important;
    top: auto !important;
    padding: 0 !important;
    right: auto !important;
    display: flex;
    align-items: center;
    font-size: 14px !important;
    font-weight: 600;
}

.small-box {
    box-shadow: 0 0.25rem 0.75rem rgba(18,38,63,.08) !important;
    background-color: #fff !important;
}

.content-wrapper {margin-left: 250px !important;}


aside.main-sidebar {
    width: 250px !important;
}

.skin-blue .main-header .logo {
    width: 250px;
}

.skin-blue .main-header .navbar {
    margin-left: 250px;
}

.new_data {
    animation: 1s linear infinite condemned_blink_effect;
}

.small-box p {
    font-size: 18px;
    font-weight: 600;
    color: #746f85 !important;
}

.small-box .icon {
}

.small-box .icon {
    color: #f0edfa !important;
}

.small-box h3 {
    color: #444444 !important;
    font-size: 30px;
}

.small-box>.small-box-footer {
    background-color: #fff !important;
    color: #4d4d4d !important;
    font-size: 16px;
    font-weight: 600;
    text-align: left !important;
    padding-left: 10px !important;
    padding-top: 0 !important;
}

.small-box>.small-box-footer:hover {
    background-color: transparent !important;
    color: #29449c !important;
}

.box {
  background-color: #fff;
    border-top: none !important;
    box-shadow: 0 0.25rem 0.75rem rgba(18,38,63,.08);
    border-radius: 5px;
    margin-bottom: 30px;
}

.box .box-header {
    background-color: #fff;
    color: #495057;
    padding: 20px 0 0;
}

.box .box-header h3.box-title {
    font-weight: 600;
    letter-spacing: .2px;
}

.box thead tr {
    background-color: #ffffff !important;
    color: #6d6d6d !important;
}

.box-body table.table.table-bordered.table-striped {
    border: none;
}

.box-body .table thead th {
    border-bottom: 2px solid #29449c !important;
    padding: 15px 10px;
    border: none;
}

.table-striped>tbody>tr:nth-of-type(odd) {
    background-color: #f0edfa;
}

.box-body .table tbody td {
  border: none;
    padding: 15px 10px;
    font-size: 15px;
    letter-spacing: .2px;
}

.btn-primary {
    background-color: #29449c;
    border-color: #29449c;
}

.btn-primary:hover {
    background-color: transparent;
    color: #29449c;
        border-color: #29449c;
}

.main-footer {
    margin-left: 250px;
    padding-left: 30px;
        border-top: none;
}

.pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover {
    background-color: #f0edfa;
    color: #29449c;
    border-color: #29449c;
}

.btn-success {
    background-color: #ccf0e3;
    color: #278d68;
    font-weight: 600;
    letter-spacing: .2px;
    border: none;
    height: 36px;
}

.btn-danger {
    background-color: #ef676740;
    color: #c70000;
    font-weight: 600;
    letter-spacing: .2px;
    border: none;
    height: 36px;
}

form#destributor_form .box-header {
    padding-left: 25px;
}

.box-body label {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: .2px;
    color: #495057;
    margin-bottom: 10px;
}

.box-body input, select.form-control, .select2-container .select2-selection--single {
    height: 40px;
    font-size: 16px;
    border-radius: 5px !important;
}

.box-body .table thead th:first-child {border-radius: 5px 0 0 0 !important;}

.box-body .table thead th:last-child {
    border-radius: 0 5px 0 0 !important;
}

.box-footer {
    padding-left: 25px;
}

a{
  color: #29449c;
}

.tdtd, h1.h1h1  {
    background-color: #f0edfa !important;
    color: #666666 !important;
    font-weight: 600;
}
.table-striped>tbody>tr:first-child{
  background-color: #f0edfa !important;
}

.ccbox {
    border: none !important;
    box-shadow: 0 5px 15px rgb(75 75 75 / 8%);
    margin-bottom: 30px;
}

/* .btn-black {
    background-color: #00000036 !important;
    border-color: transparent !important;
    color: black !important;
    box-shadow: none;
    font-weight: 600;
} */

 .alert-info {
    background-color: #def8ff !important;
    color: #00c0ef !important;
    font-size: 16px;
    padding-top: 10px;
    padding-bottom: 10px;
}

textarea, .select2-container--default .select2-selection--multiple {
    border-radius: 5px !important;
}
.modal-header{
    background: #29449c;
    color: #fff;
}
.modal-header .close {
    margin-top: 1px;
    color: #fff;
    opacity: 1;
}
.form-control:focus {
    border-color: #29449c;
    box-shadow: none;
}
.skin-blue .main-header li.user-header {
    background-color: #29449c !important;
    color: #fff !important;
}
.spspsp{
        background-color: #29449c;
    padding: 0px 6px 1px;
    border-radius: 10px;
    color: #fff;
}



.black{
    color: #222 !important;
}
.small-box>.small-box-footer {
    position: relative;
    text-align: center;
    padding: 8px 0;
    color: #fff;
    color: rgb(255 255 255 / 80%);
    display: block;
    z-index: 10;
    background: rgb(34 45 50);
    text-decoration: none;
}
.small-box p {
    font-size: 25px;
}
.new_data {
/*    color:red !important;*/
    -webkit-animation: 2s linear infinite condemned_blink_effect;
    animation: 2s linear infinite condemned_blink_effect;
}
@-webkit-keyframes condemned_blink_effect {
  0% {
    visibility: hidden;
  }
  50% {
    visibility: hidden;
  }
  100% {
    visibility: visible;
  }
}

@keyframes condemned_blink_effect {
  0% {
    visibility: hidden;
  }
  50% {
    visibility: hidden;
  }
  100% {
    visibility: visible;
  }
}
.content{
}
.llbb{
    font-size: 14px;
    font-weight: 500;
    border-radius: 0px;
    padding: 2px 10px;
}
.box-header {
    color: #fff;
    display: block;
    padding: 10px;
    position: relative;
    text-align: center;
    background-color: #222d32;
}
.height280{
    height: 280px;
    overflow: auto;
}
.height380{
    height: 280px;
    overflow: auto;
}

.content{
}
.llbb{
        font-size: 14px;
    font-weight: 500;
    border-radius: 0px;
    padding: 2px 10px;
}
.box .box-header {
    background-color: #29449c;
    color: #ffffff;
    padding: 15px 0 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    border-radius: 4px 4px 0px 0px;
}
.bbbdd{
    padding: 0px;
    height: 350px;
    overflow: auto;
}
.bxbx{
    border: 1px solid #dddd !important;
    border-radius: 4px !important;
    box-shadow: none;
}
span.black{
    color: #444 !important;
    font-size: 24px !important;
    font-weight: 500 !important;
}
.small-box .icon {
    /* top: 0px; */
    /* right: 36px; */
    /* z-index: 0; */
    /* font-size: 60px; */
}
.small-box:hover .icon {
    font-size: 60px;
    color: #dddd;
}
.table>caption+thead>tr:first-child>td, .table>caption+thead>tr:first-child>th, .table>colgroup+thead>tr:first-child>td, .table>colgroup+thead>tr:first-child>th, .table>thead:first-child>tr:first-child>td, .table>thead:first-child>tr:first-child>th {
    border-top: 0;
    font-weight: 600;
    color: #222 !important;
}
.box-body .tbl1 thead th,.box-body .tbl2 thead th,.box-body .tbl3 thead th{
    border-bottom: none !important;
}
.box .tbl1 thead tr{
    background-color: #f5cbc6 !important;
    color: #6d6d6d !important;
}
.box .tbl2 thead tr{
    background-color: #ffe9a6 !important;
    color: #6d6d6d !important;
}
.box .tbl3 thead tr{
    background-color: #98dbbd !important;
    color: #6d6d6d !important;
}
.box-body label{
    border-radius: 4px;
}

.table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
    color: #000;
    font-size: 17px;
    font-weight: 600;
    color: #646464;
}

.small-box:has(.icon) {
    padding: 15px;
}

.small-box:has(.icon) .inner h3 small {color: #7a7a7a !important;font-size: 15px !important;font-weight: 600;letter-spacing: .3px;}

.skin-blue .sidebar-menu>li>.treeview-menu {
    background-color: #fff !important;
}

.skin-blue .sidebar-menu .treeview-menu>li.active>a, .skin-blue .sidebar-menu .treeview-menu>li>a:hover {
    background-color: #29449c;
    transition: all .5s ease;
    color: #fff !important;
}

ul.nav.navbar-nav .bbb {
    background-color: rgb(105 81 206 / 13%) !important;
    color: #29449c !important;
    display: flex;
    align-items: center;
    height: 37px;
}

a.btn.btn-primary {
    background-color: rgb(54 127 169 / 19%);
    border-color: transparent;
    color: #367fa9;
    font-weight: 600;
}

ol.breadcrumb {
    gap: 5px;
}

a.btn.btn-danger {
    background-color: rgb(215 57 37 / 19%);
    border-color: transparent;
    color: #d73925;
    font-weight: 600;
}

button.btn.btn-success {
    background-color: rgb(0 141 76 / 19%);
    color: #008d4c;
    BORDER-COLOR: TRANSPARENT;
    font-weight: 600;
}

ul.nav.nav-pills.bbb2 li {
    margin-right: 10px;
}

ul.nav.nav-pills.bbb2 li.active a {
    background-color: rgb(105 81 206);
    color: #ffffff !important;
    font-weight: 600;
    border-color: transparent;
    transition: all .5s ease;
}

ul.nav.nav-pills.bbb2 li a:hover {
    background-color: #29449c !important;
    color: #fff !important;
    transition: all .5s ease;
}

ul.nav.nav-pills.bbb2 a {
    background-color: #ece8f9;
    color: #6951CD !important;
    transition: all .5s ease;
}

div.dataTables_wrapper div.dataTables_filter {
    text-align: end;
    position: relative;
    right: auto;
    margin-top: auto;
}

button.btn.btn-danger {
    background-color: rgb(215 57 37 / 19%);
    color: #d73925;
    border-color: transparent;
}

.pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover {
    background-color: #29449c !important;
    border-color: #29449c !important;
}

a.btn.btn-success {
    background-color: rgb(0 166 90 / 19%);
    color: #00a65a;
    border-color: transparent;
    font-weight: 600;
}

button.btn.btn-primary {
    background-color: rgb(60 141 188 / 10%);
    color: #3c8dbc;
    border-color: transparent;
}

.spsp {
    background-color: #29449c;
}

.label.label-success {
    background-color: transparent !important;
    color: #00a65a !important;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: .5px;
}

a.btn.btn-warning {
    background-color: rgb(243 156 18 / 19%);
    color: #f39c12;
    border-color: transparent;
}

.small-box.mabo0 .inner h3, .small-box.mabo0 .inner p {
    color: #fff !important;
}

.label.label-warning {
    background-color: transparent !important;
    color: #f39c12 !important;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: .5px;
}

body.skin-blue.sidebar-mini.wysihtml5-supported .box-header button.btn.btn-success.ddddd {
    background-color: #fff;
    margin-right: 15px;
}

body.skin-blue.sidebar-mini.wysihtml5-supported .box-header a.btn.btn-primary.ddddd {
    background-color: #fff;
}


table#userTable tr td:last-child {
    display: flex;
}

.h2h2 {
    background-color: #29449c !important;
}


.rrr--navpills li.active a, .rrr--navpills li a:hover {
    background-color: #29449c !important;
    border-color: #29449c !important;
    color: #fff !important;
}

.rrr--navpills li a {
    background-color: rgb(105 81 206 / 19%);
    color: #29449c;
}

.rrr--navpills li {
    margin-right: 15px;
}

.label.label-info {
    background-color: transparent !important;
    color: #00c0ef !important;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: .5px;
}

div.dataTables_wrapper div.dataTables_filter{
    position: unset !important;
    margin-top: 0 !important;
    text-align: end !important;
}

.skin-blue .content-header {
    padding: 20px 18px 5px;
}

th.sorting {
    white-space: nowrap;
}

.box-body .table thead th {
    padding: 15px 25px;
}

.small-box.bg-yellow.mabo0 {
    background-color: rgb(255 156 0 / 28%) !important;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
    border-radius: 5px;
}

.small-box.bg-yellow.mabo0 .inner h3, .small-box.bg-yellow.mabo0 .inner p {
    color: #f39c12 !important;
}

.small-box.bg-yellow.mabo0 .icon {
    color: #f39c12 !important;
    font-size: 30px;
    position: unset;
}

.small-box.bg-yellow.mabo0 .inner, .small-box.bg-green.mabo0 .inner {
    padding: 5px 0;
}

.small-box.bg-green.mabo0 {
    background-color: rgb(24 119 76 / 20%) !important;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
    border-radius: 5px;
}
.small-box.bg-green.mabo0 .icon {
    color: #00a65a !important;
    font-size: 30px;
    position: unset;
}
.small-box.bg-green.mabo0 .inner h3, .small-box.bg-green.mabo0 .inner p {
    color: #00a65a !important;
}
.small-box.bg-yellow.mabo0 .inner h3,  .small-box.bg-green.mabo0 .inner h3{
    font-size: 25px;
    padding-top: 5px
}
div#manageTable1_length {
    display: flex;
    align-items: center;
}
div.dataTables_wrapper div.dataTables_length label {
    margin-bottom: 0;
}

.skin-blue .main-header li.user-header {
    background-color: #ffffff !important;
    color: #000 !important;
}
.navbar-custom-menu>.navbar-nav>li>.dropdown-menu{
    border: 1px solid #ddd;
}
.navbar-nav>.user-menu>.dropdown-menu>.user-footer {
    background-color: #dddde0;
    padding: 10px;
}
.navbar-nav>.user-menu>.dropdown-menu>.user-footer .btn-default {
    border: none;
    box-shadow: 5px 5px 1rem 0px rgba(18,38,63,.08);
    background-color: #29449c;
    color: #fff;
    border-radius: 4px;
}

a.btn.btn-warning {
    background-color: rgb(243 156 18);
    color: #ffffff;
    border-color: transparent;
}
.btn-info {
    background-color: #2196F3;
    border-color: #2196F3;
    border: transparent;
}
.pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover {
    background-color: #29449c !important;
    border-color: #29449c !important;
    color: #fff;
}
.box-body .table thead th {
    padding: 15px 25px;
}


.box-body .table thead th {
    border-bottom: 1px solid #dddddd !important;
    border: none;
}
.box-body table.table.table-bordered.table-striped {
    border: 1px solid #ddd;
    border-radius: 6px;
}

/*.skin-blue .sidebar-menu>li:hover>a, .skin-blue .sidebar-menu>li.active>a, .skin-blue .sidebar-menu>li.menu-open>a {
    color: #ffffff !important;
    background-color: #29449c !important;
    border-left-color: #29449c !important;
    border-radius: 6px;
    margin: 0px 8px;
    padding: 10px;
}*/

a.btn.btn-success {
    background-color: rgb(12 162 94);
    color: #ffffff;
    border-color: transparent;
    font-weight: 500;
    font-size: 16px;
}
button.btn.btn-success {
    background-color: rgb(12 162 94);
    color: #ffffff;
    border-color: transparent;
    font-weight: 500;
    font-size: 16px;
}
a.btn.btn-primary {
    background-color: rgb(105 81 206);
    border-color: #29449c;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
button.btn.btn-primary {
    background-color: rgb(105 81 206);
    border-color: #29449c;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}

a.btn.btn-danger {
    background-color: rgb(205 65 48);
    color: #ffffff;
    border-color: transparent;
    font-weight: 500;
    font-size: 16px;
}
button.btn.btn-danger {
    background-color: rgb(205 65 48);
    color: #ffffff;
    border-color: transparent;
    font-weight: 500;
    font-size: 16px;
}

label.btn-success{
    background-color: #ccf0e3 !important;
    color: #278d68 !important;
}
label.btn-danger{
    background-color: #cd413021 !important;
    color: #cd4130 !important;
}
.skin-blue .sidebar-menu>li.active>a{
    margin: 0px 5px;
    padding: 8px 12px;
}
.skin-blue .sidebar a {
    color: #3e3e3e !important;
    font-size: 18px;
    font-weight: 600;
}
.content-wrapper {
    margin-left: 250px !important;
    min-height: 94vh !important;
}
.main-footer {
    margin-left: 0px;
    border-top: none;
    position: fixed;
    bottom: 0;
    width: 100%;
}
.sidebar-menu {
    padding-top:6px;
}
.bg-light-blue, .label-primary, .modal-primary .modal-body {
    background-color: #29449c !important;
}
a.btn.btn-primary {
    background-color: rgb(41 68 156) !important;
    border-color: #29449c !important;
}
</style>
<style type="text/css">.jqstooltip { position: absolute;left: 0px;top: 0px;visibility: hidden;background: rgb(0, 0, 0) transparent;background-color: rgba(0,0,0,0.6);filter:progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000);-ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000)";color: white;font: 10px arial, san serif;text-align: left;white-space: nowrap;padding: 5px;border: 1px solid white;box-sizing: content-box;z-index: 10000;}.jqsfield { color: white;font: 10px arial, san serif;text-align: left;}</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  