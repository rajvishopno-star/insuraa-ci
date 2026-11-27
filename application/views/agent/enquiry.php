<style>
table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {
    border-bottom-width: 0;
    font-size: 15px !important;
    color: #222;
}
.modal-header {
    background: #2d449b;
    color: #fff;
}
button.btn.btn-primary {
    background-color: #2d449b;
    border-color: #2d449b;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
</style>
<style>
    .tab-container {
        width: 100%;
        margin: -30px 0 40px;
    }
    .tab-buttons {
        display: flex;
        border-bottom: 2px solid #13ce96;
    }
    .tab-buttons button {
        flex: 1;
        padding: 10px;
        border: none;
        cursor: pointer;
        background: #f4fdfa;
        font-size: 16px;
    }
    .tab-buttons button.active {
        background: #13ce96;
        color: #fff;
    }
    .tab-content {
        display: none;
        padding: 20px;
        border: 1px solid #ddd;
    }
    .tab-content.active {
        display: block;
    }
    .box-body .table thead th {
    border-bottom: 1px solid #ffffff !important;
    border: none;
    background-color: #29449c;
}
.table>caption+thead>tr:first-child>td, .table>caption+thead>tr:first-child>th, .table>colgroup+thead>tr:first-child>td, .table>colgroup+thead>tr:first-child>th, .table>thead:first-child>tr:first-child>td, .table>thead:first-child>tr:first-child>th {
    border-top: 0;
    font-weight: 600;
    color: #ffffff !important;
    border-right: 1px solid #f0edfaa6;
    padding: 10px;
}
.box-body .table tbody td {
    border: none;
    padding: 10px 10px;
    letter-spacing: .2px;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->

<!-- Main content -->
<section class="content">
  <!-- Small boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12 col-xs-12">

      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Manage Enquiry</h3>
        </div>
        <?php 
            $enquiry = $this->db->select('*')->where('cid',$this->session->userdata('id'))->get('tbl_enquiry')->result_array();
        ?>
        <div class="box-body">
          <?php if($enquiry){ ?>
          <table id="userTable" class="table table-bordered table-striped">
            <thead>
            <tr>
              <th>No</th>
              <th>Name</th>
              <th>Number</th>
              <th>Interested</th>
              <th>Message</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
            </thead>
            <tbody>            
                <?php foreach ($enquiry as $k => $v): ?>
                    <tr>
                      <td><?php echo $k+1; ?></td>
                      <td><?php echo $v['name'];?></td>
                      <td><?php echo $v['number'];?></td>
                      <td>
                          <?php if($v['service'] == 1){ ?>
                            Insurance
                          <?php }elseif($v['service'] == 2){ ?>
                            Investment
                          <?php }elseif($v['service'] == 3){ ?>
                            Loan
                          <?php } ?>
                      </td>
                      <td><p style="max-width:300px;margin:0px"><?php echo $v['message'];?></p></td>
                      <td><?php echo date('d/m/Y', strtotime($v['date'])); ?></td>
                      <td><button type="button" class="btn btn-danger" onclick="removeFunc(<?php echo $v['id'];?>)" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
          </table>
          <?php }else{ ?>
            <center>
                <img src="<?php echo base_url();?>assets/images/nodata.webp" style="width:200px;margin:200px 100px;">
            </center>
          <?php } ?>
        </div>
      </div>
    </div>
    <!-- col-md-12 -->
  </div>
  <!-- /.row -->
  

</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- remove brand modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Remove Enquiry</h4>
      </div>
      <form role="form" action="<?php echo base_url('agent/remove_enquiry') ?>" method="post" id="removeForm">
        <div class="modal-body">
          <center>
              <img src="<?php echo base_url();?>assets/images/3807871.png" style="width:100px;margin:50px;">
              <p>Do you really want to remove?</p>
              <button type="submit" class="btn btn-danger" style="background-color: #eb2d3f;">Yes Remove</button>
              <br><br>
              <div id="messages"></div>
          </center>
        </div>
      </form>
    </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
  $('#userTable').DataTable();
  $("#Myenquiry").addClass('active');
});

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
        data: { id:id }, 
        dataType: 'json',
        success:function(response) {

          if(response.success === true) {
            $("#messages").html('<div class="alert alert-success alert-dismissible" role="alert">'+response.messages+'</div>');

            setTimeout(function() {
                location.reload();
            }, 500);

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
</script>
