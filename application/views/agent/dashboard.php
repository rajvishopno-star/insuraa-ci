<style>
.skin-blue .content-header {
    padding: 20px 15px 5px 25px;
}
.h11{
    text-transform: capitalize;
}
#mainSlider{
    border: 2px solid #12ce95;
    border-radius: 8px;
}
#mainSlider img{
    border-radius: 8px;
}
.carousel-control {
    width: 5%;
    background-color: none;
}
.carousel-control .glyphicon-chevron-left, .carousel-control .glyphicon-chevron-right, .carousel-control .icon-next, .carousel-control .icon-prev {
    color: #57e3a4;
}

</style>
<div class="content-wrapper">
<?php
    $user_id = $this->session->userdata('id');
    $name = $this->db->select('vname,email,hit')->where('id',$user_id)->get('tbl_admin')->row_array();
?> 
  
<section class="content-header">
  <h1 class="h11">
    👋 <?php echo $name['vname'];?>
  </h1>
 
  <ol class="breadcrumb">
    
  </ol>
</section>

<!-- Main content -->
<section class="content">
    <?php
        $enquiry = $this->db->select('*')->where('cid',$user_id)->get('tbl_enquiry')->num_rows();
    ?>
    <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $name['hit'];?></h3>
            <p>Total Profile View</p>
          </div>
          <div class="icon">
            <i class="fa fa-eye"></i>
          </div>
          <a href="<?php echo base_url('agent/analytics');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    
    <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $enquiry;?></h3>
            <p>Total Enquiry</p>
          </div>
          <div class="icon">
            <i class="fa fa-whatsapp"></i>
          </div>
          <a href="<?php echo base_url('agent/enquiry');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    
    
    <div class="col-lg-4 col-xs-6"></div>

    
    <div class="col-lg-12 col-xs-12" style="margin-top:20px">

    <div id="mainSlider" class="carousel slide" data-ride="carousel" data-interval="3000">
        <div class="carousel-inner">
            <div class="item active">
                <img src="<?php echo base_url('assets/website/slider/1.png');?>" class="img-responsive" alt="Slide 1">
            </div>
            <div class="item">
                <img src="<?php echo base_url('assets/website/slider/2.png');?>" class="img-responsive" alt="Slide 2">
            </div>
            <div class="item">
                <img src="<?php echo base_url('assets/website/slider/3.png');?>" class="img-responsive" alt="Slide 3">
            </div>
        </div>
    
        <!-- Previous & Next Buttons -->
        <a class="left carousel-control" href="#mainSlider" role="button" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left"></span>
        </a>
        <a class="right carousel-control" href="#mainSlider" role="button" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right"></span>
        </a>
    </div>
        
    
    <br><br><br><br>
    </div>
      
</section>
</div>
<!-- /.content-wrapper -->


<script type="text/javascript">
$(document).ready(function() {
  $("#dashboardMainMenu").addClass('active');
}); 
</script>
