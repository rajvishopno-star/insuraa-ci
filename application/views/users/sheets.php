 <style>
    ul.list-unstyled{
      margin-top: 0px;
      background: #fff;
      color: #000;
    }
    .list-unstyled li{
      padding: 12px;
      cursor: pointer;
      color: black;
    }
    .list-unstyled li:hover{
      background: #f0f0f0;
    }
 </style>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <!--<h1>-->
      <!--  User-->
      <!--  <small>Profile</small>-->
      <!--</h1>-->
      <!--<ol class="breadcrumb">-->
      <!--  <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>-->
      <!--  <li class="active">Profile</li>-->
      <!--</ol>-->
    </section>

<!-- Main content -->
<section class="content">
  <!-- Small boxes (Stat box) -->
<div class="row">
<div class="col-md-12 col-xs-12">
<div class="box">
<div class="box-body">
<div class="row">
<div class="col-md-12">
    <center><h3 style="margin: 0px;margin-bottom: 20px;">All Uploaded Sheets</h3></center>
</div>     
<?php
    $directory = "upload";
    $xlsx = array_reverse(glob($directory . "/*.xlsx"));
    
    foreach($xlsx as $v){
?>   

<div class="col-md-3">
    <?php
        $expo = explode("/",$v);
    ?>
    <a class="btn btn-success" href="<?php echo base_url().$v;?>" style="width: 100%;margin-bottom: 30px;"><?php echo $expo[1];?> &nbsp; &nbsp; &nbsp; &nbsp; <i class="fa fa-download"></i></a>
</div>

<?php } ?>
</div>         
</div>
</div>
</div>
</div>
</section>
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#sheetsNav").addClass('active');
    });
  </script>
  <script>
</script>

 
