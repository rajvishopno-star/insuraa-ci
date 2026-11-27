<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Dashboard
    <small>Control panel</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Dashboard</li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
    
    <?php
        $agent = $this->db->select('*')->where('username','agent')->get('users')->num_rows();
        $user = $this->db->select('*')->where('username','user')->get('users')->num_rows();
    ?>

    <!-- ./col -->
      <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $agent;?></h3>
            <p>Total Agent</p>
          </div>
          <div class="icon">
            <i class="ion ion-android-people"></i>
          </div>
          <a href="<?php echo base_url('user_roles/employee');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
      </div>
      
      <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-yellow">
          <div class="inner">
            <h3><?php echo $user;?></h3>
            <p>Total User</p>
          </div>
          <div class="icon">
            <i class="ion ion-android-people"></i>
          </div>
          <a href="<?php echo base_url('user_roles/employee');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
      </div>
      
    <!-- ./col -->

</section>
</div>
<!-- /.content-wrapper -->

<script type="text/javascript">
$(document).ready(function() {
  $("#dashboardMainMenu").addClass('active');
}); 
</script>
