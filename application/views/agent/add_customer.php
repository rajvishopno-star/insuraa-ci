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
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"> <?php echo ($customer)?'Edit':'Add';?> Customer</h3>
        </div>
        <div class="box-body" style="padding:15px">
            <form action="<?= base_url('agent/add_customer') ?>" method="post">
                
                <?php if($customer){ ?>
                    <input type="hidden" name="edit_id" value="<?php echo $customer['id'];?>">
                <?php } ?>
                
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $customer['name'];?>" required>
                </div>
                <div class="form-group">
                    <label>Number</label>
                    <input type="text" name="number" class="form-control" value="<?php echo $customer['number'];?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $customer['email'];?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" class="form-control" value="<?php echo $customer['password'];?>" required>
                </div>
                <div class="form-group">
                    <label>Birthday</label>
                    <input type="date" name="birthday" class="form-control" value="<?php echo $customer['birthday'];?>" required>
                </div>
                <div class="form-group">
                    <label>Anniversary</label>
                    <input type="date" name="anniversary" class="form-control" value="<?php echo $customer['anniversary'];?>">
                </div>
                <button type="submit" class="btn btn-primary" style="width:200px">Submit</button>
            </form>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
        <div class="box" style="background-color:#fff;padding:10px">
        <center  class="box-body">
            <img src="<?php echo base_url('assets/Data_security_28.jpg') ?>" style="width: 530px;">
            <br><br>
            <div class="alert alert-success aaaa" role="alert" style="text-align: center;margin-bottom:0px">
                <strong><h3>🔒 Your Data is Secure!</h3></strong><br>  
                We ensure the safety and confidentiality of all your customer data.<br>Your information is protected by our advanced security system.  
            </div>
        </center>
        </div>
    </div>
    
  </div>
</section>
<br><br>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $("#MyCustomer").addClass('active');
});
</script>