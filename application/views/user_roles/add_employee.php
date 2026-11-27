<style>
.form-control {
    border-radius: 5px;
    box-shadow: none;
    border-color: #d2d6de;
    height: 44px;
    font-size: 17px;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
      <h1>
         Add
         <small>Agent</small>
      </h1>
      <ol class="breadcrumb">
         <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
         <li class="active">Agent</li>
      </ol>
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
            <?php elseif($this->session->flashdata('valid_errors')): ?>
            <div class="alert alert-error alert-dismissible" role="alert">
               <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
               <?php echo $this->session->flashdata('valid_errors'); ?>
            </div>
            <?php elseif($this->session->flashdata('errors')): ?>
            <div class="alert alert-error alert-dismissible" role="alert">
               <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
               <?php echo $this->session->flashdata('errors'); ?>
            </div>
            <?php endif; ?>
           
            <div class="box" style="padding: 15px;">
                <form action="<?php echo base_url('user_roles/makemyvcard');?>" method="post">
                  <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Enter name" name="name" maxlength="200" required/><br>
                        <input type="email" class="form-control" placeholder="Enter email" name="email" maxlength="200" required/><br>
                        <input type="number" class="form-control" placeholder="Enter number" name="number" required/>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control"  placeholder="Enter refer" name="refer" required/><br>
                        <select name="theme" class="form-control"  id="theme" required>
                            <option value="">Select Design</option>
                            <option value="card1" >Theme 1</option>
                            <option value="card2" >Theme 2</option>
                        </select>
                        <br>
                        <button class="btn btn-primary" type="submit" style="width:100%;width: fit-content;"><i class="fa fa-check"></i> &nbsp; Add Agent</i></button>
                        <input type="hidden" name="payment" value="free"/>
                        <input type="hidden" name="printing" value="Delivered"/>
                    </div>
                  </div>
                </form>
            </div>
         </div>
      </div>
      <!-- /.row -->
   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<script type="text/javascript"> 
   $('#addexperience').click(function (){   
    var vv = $('#experience_div').children().last().attr('id');    
    var arr = vv.split('_');   
    var ar = arr[2];    
    var sum = parseInt(ar) + parseInt(1);   
        var content =`<div  id="experience_div_`+sum+`">
                         <div class="row">
                           <div class="col-md-3 form-group">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name[]" placeholder="Card No"  value="" autocomplete="off" required>              
                           </div>
                            <div class="col-md-3 form-group">
                              <label for="exp_year" class="form-label">Company Exp Year</label>
                              <input type="text" class="form-control" id="exp_year" name="exp_year[]"  placeholder="Company Experience Year" value="" autocomplete="off" required> 
                            </div>
                            <div class="col-md-3 form-group">
                              <label for="position" class="form-label">Position</label>
                              <input type="text" class="form-control" id="position" name="position[]" placeholder="Position" value="" autocomplete="off" required>
                            </div>
                             <div class="col-md-2 form-group">
                                 <label for="old_salary" class="form-label">Salary</label>
                                 <input type="number" class="form-control" id="old_salary" name="old_salary[]" placeholder="Salary" value="" autocomplete="off" required>
                              </div>                             
                            <div class="col-md-1 form-group">
                                <button type="button" class="btn btn-danger" style="margin-top: 29px;"  onclick="remove_link(`+sum +`);" ><i class="fa fa-minus"></i></button>
                            </div>
                        </div>                                                     
                      </div>`;
        $('#experience_div').append(content);   
    });
   $('#addfamily').click(function (){   
    var vv1 = $('#family_div').children().last().attr('id');    
    var arr1 = vv1.split('_');   
    var ar1 = arr1[2];    
    var sum1 = parseInt(ar1) + parseInt(1);   
        var content1 =`<div  id="family_div_`+sum1+`">
                         <div class="row">
                           <div class="col-md-2 form-group">
                            <label for="f_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="f_name" name="f_name[]" placeholder="Name"  value="" autocomplete="off">
                           </div>
                            <div class="col-md-2 form-group">
                              <label for="f_number" class="form-label">Number</label>
                              <input type="number" class="form-control" id="f_number" name="f_number[]"  placeholder="Number" value="" autocomplete="off">
                            </div>
                            <div class="col-md-2 form-group">
                              <label for="f_address" class="form-label">Address</label>
                              <input type="text" class="form-control" id="f_address" name="f_address[]" placeholder="Address" value="" autocomplete="off">
                            </div>
                            <div class="col-md-2 form-group">
                              <label for="f_adharcard" class="form-label">Adhar Card</label>
                              <input type="number" class="form-control" id="f_adharcard" name="f_adharcard[]" placeholder="Adharcard" value="" autocomplete="off">
                            </div>
                             <div class="col-md-2 form-group">
                              <label for="f_remark" class="form-label">Remark</label>
                              <input type="text" class="form-control" id="f_remark" name="f_remark[]" placeholder="Remark" value="" autocomplete="off">
                            </div> 
                            <div class="col-md-2 form-group">
                                <button type="button" class="btn btn-danger" style="margin-top: 29px;"  onclick="remove_family(`+sum1+`);" ><i class="fa fa-minus"></i></button>
                            </div>
                        </div>                                                     
                      </div>`;
        $('#family_div').append(content1);   
    });
   function remove_link(remove_div) { 
    $('#experience_div_'+remove_div).remove(); 
   }
   function remove_family(a1) {
      $('#family_div_'+a1).remove(); 
   }
 

$('#status').bind('click', function () {
  const val1 = $('#status').val();     
   if(0 == val1) {
       $('#expected_salarys').show();   
       $('#leave_dates').show(); 
       $('#s_lary').text("Expected Salary");        
   } else {
        $('#expected_salarys').hide();    
        $('#leave_dates').hide();     
   }   
});
$('#status1').bind('click', function () {
   const val2 = $('#status1').val(); 
   if(1 == val2) {
    $('#expected_salarys').show();    
    $('#leave_dates').hide(); 
    $('#s_lary').text("Salary");  
   } else {
     $('#expected_salarys').hide();
     $('#leave_dates').show(); 
   }
});
var statuss = "<?php echo @$emp['status']; ?>";
  if(statuss == 0 &&  statuss != ''){
       $('#expected_salarys').show();    
       $('#s_lary').text("Expected Salary");   
       $('#leave_dates').show(); 
  } 
  if(statuss == 1){
       $('#expected_salarys').show();    
       $('#s_lary').text("Salary");
       $('#salary_types').show();
       $("#salary_type").attr("required", "true"); 
       $('#leave_dates').hide(); 
    }
 $('#designation').on('change', function() {
  // alert( this.value );
  if(this.value == 5)
  {
    $('#main_manager_id').empty();   
    $('#main_manager_id').val('');      
    $('#manger_types').show();
    $("#manager_id").attr("required", "true"); 
  } else {
    $('#manager_id').empty();    
    $('#manger_types').hide();
    $("#manager_id").removeAttr("required"); 
  }
});
 $('#designation').on('change', function() {
  // alert( this.value );
  if(this.value == 3)
  {
    $('#manager_id').val('');
    $('#manager_id').empty();      
    $('#main_manger_types').show();
     $("#main_manager_id").attr("required", "true"); 
  } else {
    $('#main_manager_id').empty();
    $('#main_manger_types').hide();
    $("#main_manager_id").removeAttr("required"); 
  }
});

 var dddd = "<?php echo @$salary_details['designation']; ?>";
 if(dddd == 5){
   $('#manger_types').show();
   $("#manager_id").attr("required", "true"); 
    $('#main_manager_id').empty(); 
 } else {     
    $('#manager_id').empty(); 
    $('#manger_types').hide();
    $("#manager_id").removeAttr("required");
 } 
if(dddd == 3){
   $('#main_manger_types').show();
   $("#main_manager_id").attr("required", "true"); 
    $('#manager_id').empty(); 
 } else {
   $('#main_manager_id').empty();       
    $('#main_manger_types').hide();
    $("#main_manager_id").removeAttr("required");
 } 
 
 $('#birth_date').on('change', function() {
    var date = $('#birth_date').val();
    var dob = new Date($('#birth_date').val());    
    var month_diff = Date.now() - dob.getTime();   
    var age_dt = new Date(month_diff);
    var year = age_dt.getUTCFullYear();  
    var age = Math.abs(year - 1970);
    $('#emp_age').val(age);
    if(age < 18)
    {
       $("#emp_age").attr("required", "true"); 
    } else {
       $("#emp_age").removeAttr("required");
    }
 }); 
 $(document).ready(function() {   
       <?php if($page_name == 'edit_employee') { ?>
          get_data_main_manager();
          get_data_manager();
          $('#main_manager_id').empty();       
           $('#manager_id').empty(); 
       <?php } ?>   
        $("#department").on("change",function()
        {
           get_data_main_manager(); 
           get_data_manager();
           $('#main_manager_id').empty();       
           $('#manager_id').empty();       
        });

        function get_data_main_manager(){
         var designation = $('#designation').val();        
         var department = $('#department').val();        
          $.ajax({
               url : "<?php echo base_url('user_roles/get_details_main_manager') ?>",
               type: "post",
               data: {"designation":designation,
                      "department" : department
               },
               dataType: 'json',
               success : function(response)
               {  
                    <?php if($page_name == 'edit_employee') { ?>
                     var main_manager_id = "<?php echo $emp['main_manager_id'];?>"; 
                     $.each(response,function(index,data){  
                     if(main_manager_id == data.id){
                           $('#main_manager_id').append('<option value="'+ data.id +'" selected>'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                        } else {                   
                           $('#main_manager_id').append('<option value="'+ data.id +'">'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                        }
                       }); 
                     <?php } else { ?>
                       $.each(response,function(index,data){                     
                             $('#main_manager_id').append('<option value="'+ data.id +'">'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                       });                
                     <?php } ?>
               }
          });  
        }   

        function get_data_manager(){
         var designation = $('#designation').val();        
         var department = $('#department').val();        
          $.ajax({
               url : "<?php echo base_url('user_roles/get_details_manager') ?>",
               type: "post",
               data: {"designation":designation,
                      "department" : department
               },
               dataType: 'json',
               success : function(response)
               {  
                   <?php if($page_name == 'edit_employee') { ?>
                     var manager_id = "<?php echo $emp['manager_id'];?>";                      
                    $.each(response,function(index,data){                     
                        if(manager_id == data.id){
                           $('#manager_id').append('<option value="'+ data.id +'" selected>'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                        } else {                   
                           $('#manager_id').append('<option value="'+ data.id +'">'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                        }
                     });
                    <?php } else { ?>
                       $.each(response,function(index,data){                     
                          $('#manager_id').append('<option value="'+ data.id +'">'+ data.firstname +' '+data.middle_name+' '+data.lastname+'</option>');
                      });                
                     <?php } ?>             
               }
          });  
        }      
    });
</script>