

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Manage
        <small>Groups</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?php echo base_url('users/') ?>">Users</a></li>
        <li class="active">Delete</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-md-12 col-xs-12">
          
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

          <h1>Do you really want to remove ?</h1>

          <form action="<?php echo base_url('users/delete/'.$id) ?>" method="post">
              
            <div class="modal-body" style="width: 460px;padding: 0px;margin-bottom: 15px;">
               <div class="row" id="form_row">
                   <div class="col-md-8">
                       <input type="password" class="form-control" name="pass" id="pass" placeholder="Enter Password">
                   </div>
                   <div class="col-md-4">
                       <button type="button" id="ckpass" class="btn btn-primary" style="width:100%;">Password Verify</button>
                   </div>
               </div>
               <div class="row" id="delete_row" style="display:none;">
                  <center>
                    <p style="margin-bottom: 0px;font-size: 20px;margin-top: 10px;">Are you sure?</p>
                  </center>
               </div>
               <div class="row" id="delete_row2" style="display:none;">
                  <center>
                    <p style="margin-bottom: 0px;font-size: 20px;margin-top: 10px;">Enter current password!</p>
                  </center>
               </div>
            </div>
            <input type="submit" class="btn btn-primary" name="confirm" value="Confirm" id="submit_btn" style="display:none;">
            <a href="<?php echo base_url('users') ?>" class="btn btn-warning">Cancel</a>
          </form>

        </div>
        <!-- col-md-12 -->
      </div>
      <!-- /.row -->
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


<script type="text/javascript">
  $(document).ready(function() {
    $("#mainUserNav").addClass('active');
    $("#manageUserNav").addClass('active');
  });
  
  $("#ckpass").click(function(){
    var pass = $("#pass").val();
    
    $.ajax({
        url: '<?php echo base_url('products/ck_password');?>',
        type: 'post',
        data: { pass:pass },
        success:function(response) {
            if(response == "success"){
                $("#submit_btn").show();
                $("#delete_row").show();
                $("#form_row").hide();
                $("#delete_row2").hide();
            }else{
                $("#delete_row2").show();
            }
        }
    });
});

$(document).ready(function() {
  $(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
    
</script>