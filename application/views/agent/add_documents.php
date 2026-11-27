<style>
.card{
    background-color: #ffffff;
    padding: 10px;
    border: 1px solid #d2d6de;
    text-align: center;
}
.box-body {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
    border-bottom-right-radius: 3px;
    border-bottom-left-radius: 3px;
    padding: 20px 7px 7px;
}
h2{
    font-size: 14px;
    margin-bottom: 15px;
}
.ma107 {
    margin: 20px;
}

button.btn.btn-primary {
    background-color: rgb(41 73 167);
    border-color: #29449c;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
.box-body label {
    border-radius: 4px;
    margin-bottom: 5px;
    font-size: 17px;
    color: #222;
}
.aaaa{
    background-color: #00a65a73 !important;
    border: none;
    color: #222 !important;
    font-size: 18px;
    padding: 20px;
}
.radio span{
    font-size: 18px;
    padding-left: 7px;
    font-weight: 600;
}
.radio{
    display: flex
}
.aalltt{
    background-color: #29449c29;
    padding: 10px;
    margin-bottom: 12px;
    font-size: 18px;
    border-radius: 6px;
}
.alertalert{
    margin-bottom: 13px;
    text-align: center;
    font-size: 19px;
    padding: 10px;
    color: #000000 !important;
    background-color: #4caf5052 !important;
    border: none;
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
.box-body .table tbody td {
    border: none;
    padding: 10px 10px;
    letter-spacing: .2px;
    border-right: 1px solid #dddddddd;
}
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
    
    <div class="col-md-12 col-xs-12">  
    <?php if ($this->session->flashdata('success')) { ?>
        <div class="alert alert-success alertalert">✅ <?= $this->session->flashdata('success') ?></div>
    <?php } elseif ($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger alertalert">❌ <?= $this->session->flashdata('error') ?></div>
    <?php } ?> 
    </div>
      
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"> Add Documents</h3>
        </div>
        <div class="box-body" style="padding:15px">
            <form action="<?= base_url('agent/add_customer_document') ?>" method="post" enctype="multipart/form-data">
                
                <div class="aalltt">
                    <b>Customer</b> : <?php echo $customer['name'];?> &nbsp; ( <?php echo $customer['email'];?> ) ( <?php echo $customer['number'];?> )
                </div>
                <input type="hidden" name="customer_id" value="<?php echo $customer['id'];?>">
                <div class="form-group">
                    <label>Document Name</label>
                    <input type="text" name="name" class="form-control" value="" required>
                </div>
                <div class="form-group">
                    <label>Upload Type</label>
                    <div class="radio" style="margin-top: 0px;">
                        <div style="width: 100px;margin-left: 20px;">
                            <input type="radio" name="upload_type" value="1" checked onclick="toggleInput()" style="width:18px;height: 18px;"> <span>Link</span>
                        </div>
                        <div>
                            <input type="radio" name="upload_type" value="2" onclick="toggleInput()" style="width: 18px;height: 18px;"> <span>File</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group" id="linkInput">
                    <label>Enter Link</label>
                    <input type="text" class="form-control" name="link" placeholder="Enter Link ( Drive )">
                </div>
                
                <div class="form-group" id="fileInput" style="display: none;">
                    <label>Upload File</label>
                    <input type="file" class="form-control" name="file" accept=".jpg,.jpeg,.png,.pdf" onchange="validateFileSize(this)">
                    <p id="fileError" style="color: red; display: none;">File size must be less than 2MB.</p>
                </div>

                <div class="form-group">
                    <label>Password <small>( Optional )</small></label>
                    <input type="text" name="password" class="form-control" value="">
                </div>

                <button type="submit" class="btn btn-primary" style="width:200px;margin-bottom::0px;margin-top:10px">Submit</button>
            </form>
        </div>
        <hr>
        <div class="row">
            <div class="box-body" style="padding:30px;text-align:center;">

                <img src="<?php echo base_url('assets/7554838.png') ?>" style="width: 170px;margin-top: -20px;margin-bottom: 15px;">

                <div class="alert alert-success aaaa" role="alert" style="text-align: center;margin-bottom: -15px;padding:15px;">
                    <strong><h3>🔒 Your Documents is Secure!</h3></strong>
                    All your customer's documents are securely stored with us. <br>We use advanced encryption and security protocols to ensure complete data protection.
                </div>

            </div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Manage Documents</h3>
        </div>
        <?php 
            $documents = $this->db->select('*')->where('customer_id',$customer['id'])->get('customer_document')->result_array();
        ?>
        <div class="box-body" style="padding: 14px;">
          <?php if($documents){ ?>
          <table id="userTable" class="table table-bordered table-striped">
            <thead>
            <tr>
              <th>No</th>
              <th>Name</th>
              <th>Document</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
            </thead>
            <tbody>            
                <?php foreach ($documents as $k => $v): ?>
                    <tr>
                      <td><?php echo $k+1; ?></td>
                      <td><?php echo $v['name'];?></td>
                      <td><button class="btn btn-primary" onclick="viewDocument(<?php echo $v['id'];?>)"> <i class="fa fa-eye"></i> View</button></td>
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
    
    
  </div>
</section>
<br><br>
</div>

<div id="documentModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Customer Documents</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="filepath"></div>
                <div id="password">Password : </div>
                <button class="btn btn-success" id="downloadbtn"><i class="fa fa-download"></i> Download</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewDocument(document_id) {
    $.ajax({
        url: "<?= base_url('agent/get_document'); ?>",
        type: "POST",
        data: { id: document_id },
        dataType: "json",
        success: function(response) {
            if (response.status) {
                let doc = response.data;
                let filePath = "<?= base_url('agent/view_file/'); ?>" + doc.encrypted_id;
                let fileExt = doc.extension.toLowerCase();

                let fileView = '';

                if (doc.upload_type == 1) {
                    fileView = `<a href="${doc.link}" target="_blank">${doc.link}</a>`;
                } else {
                    if (['jpg', 'jpeg', 'png'].includes(fileExt)) {
                        fileView = `<img src="${filePath}" width="100%" />`;
                    } else if (fileExt === 'pdf') {
                        fileView = `<iframe src="${filePath}" width="100%" height="500px"></iframe>`;
                    } else {
                        fileView = `<a href="${filePath}" download>Download File</a>`;
                    }
                }

                $("#filepath").html(fileView);
                $("#password").html("Password: " + (doc.password ? doc.password : "No Password"));
                $("#downloadbtn").attr("onclick", `window.location.href='${filePath}'`);
                $("#documentModal").modal("show");
            } else {
                alert("Document not found!");
            }
        }
    });
}
</script>
<script>
    function validateFileSize(input) {
        if (input.files[0].size > 2097152) {
            document.getElementById("fileError").style.display = "block";
            input.value = "";
        } else {
            document.getElementById("fileError").style.display = "none";
        }
    }
</script>
<script>
function toggleInput() {
    var linkInput = document.getElementById('linkInput');
    var fileInput = document.getElementById('fileInput');
    var selected = document.querySelector('input[name="upload_type"]:checked').value;

    if (selected === "link") {
        linkInput.style.display = "block";
        fileInput.style.display = "none";
    } else {
        linkInput.style.display = "none";
        fileInput.style.display = "block";
    }
}
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("#MyCustomer").addClass('active');
});
</script>