<style type="text/css">
.box-body .table tbody td {
    border: none;
    padding: 15px 10px;
    font-size: 17px;
    letter-spacing: .2px;
    color: #222;
    line-height: 26px;
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      New
      <small>Agent</small>
    </h1>
  </section>
  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <div id="messages"></div>
        <?php if(validation_errors()){ echo validation_errors(); } ?>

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

        <?php if($this->session->flashdata('valid_errors')){ ?>
          <div class="alert alert-error alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $this->session->flashdata('valid_errors'); ?>
          </div>
        <?php } ?>

        <div class="box">
          <div class="box-header">
            <h3 class="box-title">New Agent Request</h3>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Number</th>
                        <th>Email</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th style="width:100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $agents = $this->db->select("*")->get("new_agents")->result_array();
                    if (!empty($agents)) { $no = 1; ?>
                        <?php foreach ($agents as $agent) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $agent['name']; ?></td>
                                <td><?php echo $agent['number']; ?></td>
                                <td><?php echo $agent['email']; ?></td>
                                <td><?php echo $agent['company_name']; ?></td>
                                <td><?php echo $agent['address']; ?></td>
                                <td>
                                    <a href="<?php echo base_url('user_roles/delete/'.$agent['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="text-center">No agents found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>
    <!-- /.row -->
    
  </section>
</div>
<!-- /.content-wrapper -->

<?php if(in_array('deleteCategory', $user_permission)): ?>
<!-- remove brand modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Remove Category</h4>
      </div>
      <form role="form" action="<?php echo base_url('user_roles/remove_manager') ?>" method="post" id="removeForm">
        <div class="modal-body">
          <p>Do you really want to remove?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>


<script type="text/javascript">
var manageTable;

$(document).ready(function() {
  $("#mainPurchaseNav").addClass('active');
  $("#Employee2").addClass('active');
  
  // initialize the datatable 
  manageTable = $('#manageTable').DataTable({
    'ajax': 'fetchData3',
    'order': []
  });

});

// remove functions 
function removeFunc(id)
{
  if(id) {
    $("#removeForm").on('submit', function() {

      var form = $(this);

      // remove the text-danger
      $(".text-danger").remove();

      $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: { seller_id:id }, 
        dataType: 'json',
        success:function(response) {

          manageTable.ajax.reload(null, false); 

          if(response.success === true) {
            $("#messages").html('<div class="alert alert-success alert-dismissible" role="alert">'+
              '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
              '<strong> <span class="glyphicon glyphicon-ok-sign"></span> </strong>'+response.messages+
            '</div>');

            // hide the modal
            $("#removeModal").modal('hide');

          } else {

            $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert">'+
              '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
              '<strong> <span class="glyphicon glyphicon-exclamation-sign"></span> </strong>'+response.messages+
            '</div>'); 
          }
        }
      }); 

      return false;
    });
  }
}

  $("#remove-img").click(function(){
    $("#hdimg").val('');
    $(this).parent().hide().removeClass("img-thumbnail");
    $("#editimg").append('<label for="brand_name">Category Image</label><input type="file" class="form-control" id="edit_category_img" name="edit_category_img" required>');
  });

</script>
