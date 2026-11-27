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
.aaa{
    margin-bottom: 20px;
    font-size: 20px !important;
    width: 300px;
    height: 50px;
    padding: 10px;
    margin-top: 4px;
}
button.btn.btn-primary {
    background-color: rgb(41 68 156);
    border-color: #29449c;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
</style>
<div class="content-wrapper">
<section class="content">
<div class="row">
      
<div class="col-md-12 col-xs-12">
    <div class="box">
        <div class="box-body" style="padding: 15px;">
            <div class="">
                <div class="tabs">
                    <button class="tablink active" onclick="openTab(event, 'home')">Home Page</button>
                    <button class="tablink" onclick="openTab(event, 'awards')">Awards</button>
                    <button class="tablink" onclick="openTab(event, 'customers')">Testimonials</button>
                    <button class="tablink" onclick="openTab(event, 'gallery')">Gallery</button>
                    <button class="tablink" onclick="openTab(event, 'blogs')">Blogs</button>
                    <button class="tablink" onclick="openTab(event, 'details')">Extra Details</button>
                    <button class="tablink" onclick="openTab(event, 'contact')">Contact Us</button>
                </div>
                
                <div id="home" class="tabcontent" style="display: block;"></div>
                <div id="awards" class="tabcontent">
                    <div class="row">
                        <div class="col-md-4">
                            <form action="<?php echo base_url('admin/add_award_post');?>" method="post" enctype="multipart/form-data" class="products_details" style="padding: 20px 20px 10px;">
                                <input type="hidden" name="id" value="<?php echo @$v['id'];?>">
                                <div class="row form-group" >
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="file" name="award" class="form-control" style="padding: 6px;">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="text" name="award_name" class="form-control" placeholder="Award Name">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 0px;">
                                    <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;">Add Award</button>  
                                  </div>
                                </div>
                            </form>
                        </div>  
                        <div class="col-md-8">
                            <table class="products_details">
                            <tbody>
                                <?php
                                    $ad = $this->db->select("*")->where("agent_id",$_SESSION['dcard_id'])->get("website_award")->result_array();
                                    foreach($ad as $k => $v){
                                ?>
                                <tr>
                                 <td style="width:40%;text-align: center;">
                                    <img src="<?php echo base_url('upload/website/').$v['award'];?>" style="width:100px;height:100px;">
                                 </td>    
                                 <td style="width:40%;text-align: center;"><?php echo $v['award_name'];?></td>
                                 <td style="width:20%;text-align: center;">
                                     <a href="javascript:void" onclick="delete_record(<?php echo $v['id'];?>)" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> </a>
                                 </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="customers" class="tabcontent">
                    <div class="row">
                    <?php if(@$id){ ?>
                        <?php
                            $v = $this->db->select("*")->where("id",$id)->get("website_happy_client")->row_array();
                        ?>
                        <div class="col-md-4">
                            <form action="<?php echo base_url('admin/add_client_post');?>" method="post" enctype="multipart/form-data" class="products_details" style="padding: 20px 20px 10px;">
                                <input type="hidden" name="id" value="<?php echo @$v['id'];?>">
                                <div class="row form-group" >
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <img src="<?php echo base_url('upload/').$v['client'];?>" style="width:100px;height:100px;">  
                                    <input type="file" name="client" class="form-control" style="padding: 6px;">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="text" name="client_name" class="form-control" placeholder="Client Name" value="<?php echo $v['client_name'];?>">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <textarea name="client_review" class="form-control" placeholder="Client Review"><?php echo $v['client_review'];?></textarea>
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="text" name="sort" class="form-control" placeholder="Sort" value="<?php echo $v['sort'];?>">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 0px;">
                                    <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;">Edit Client</button>  
                                  </div>
                                </div>
                            </form>
                        </div>  
                        
                    <?php }else{ ?>
                        <div class="col-md-4">
                            <form action="<?php echo base_url('admin/add_client_post');?>" method="post" enctype="multipart/form-data" class="products_details" style="padding: 20px 20px 10px;">
                                <div class="row form-group" >
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="file" name="client" class="form-control" style="padding: 6px;">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="text" name="client_name" class="form-control" placeholder="Client Name">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <textarea name="client_review" class="form-control" placeholder="Client Review"></textarea>
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 10px;">
                                    <input type="text" name="sort" class="form-control" placeholder="Sort">
                                  </div>
                                  <div class="col-lg-12" style="margin-bottom: 0px;">
                                    <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;">Add Client</button>  
                                  </div>
                                </div>
                            </form>
                        </div>  
                        <div class="col-md-8">
                            <table class="products_details">
                            <tbody>
                                <?php
                                    $ad = $this->db->select("*")->order_by("sort","desc")->get("website_happy_client")->result_array();
                                    foreach($ad as $k => $v){
                                ?>
                                <tr>
                                 <td style="width:40%;text-align: center;">
                                    <img src="<?php echo base_url('upload/').$v['client'];?>" style="width:100px;height:100px;">
                                 </td>    
                                 <td style="width:40%;text-align: center;"><?php echo $v['client_name'];?></td>
                                 <td style="width:20%;text-align: center;">
                                    <a href="javascript:void" onclick="edit_record(<?php echo $v['id'];?>)" class="btn btn-primary btn-sm"> <i class="fa fa-edit"></i> </a> 
                                    <a href="javascript:void" onclick="delete_record(<?php echo $v['id'];?>)" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> </a>
                                 </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                            </table>
                        </div> 
                    <?php } ?>
                    </div>  
                </div>
                <div id="gallery" class="tabcontent">
                    <div class="row">
                        <?php if(@$id){ ?>
                            <?php
                                $v = $this->db->select("*")->where("id",$id)->get("website_gallery")->row_array();
                            ?>
                            <div class="col-md-4">
                                <form action="<?php echo base_url('admin/add_gallery_post');?>" method="post" enctype="multipart/form-data" class="products_details" style="padding: 20px 20px 10px;">
                                    <input type="hidden" name="id" value="<?php echo @$v['id'];?>">
                                    <div class="row form-group" >
                                      <div class="col-lg-12" style="margin-bottom: 10px;">
                                        <img src="<?php echo base_url('upload/').$v['gallery'];?>" style="width:100px;height:100px;">  
                                        <input type="file" name="gallery" class="form-control" style="padding: 6px;">
                                      </div>
                                      <div class="col-lg-12" style="margin-bottom: 10px;">
                                        <input type="text" name="sort" class="form-control" placeholder="Sort" value="<?php echo $v['sort'];?>">
                                      </div>
                                      <div class="col-lg-12" style="margin-bottom: 0px;">
                                        <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;">Edit Gallery</button>  
                                      </div>
                                    </div>
                                </form>
                            </div>  
                        <?php }else{ ?>
                            <div class="col-md-4">
                                <form action="<?php echo base_url('admin/add_gallery_post');?>" method="post" enctype="multipart/form-data" class="products_details" style="padding: 20px 20px 10px;">
                                    <div class="row form-group" >
                                      <div class="col-lg-12" style="margin-bottom: 10px;">
                                        <input type="file" name="gallery" class="form-control" style="padding: 6px;">
                                      </div>
                                      <div class="col-lg-12" style="margin-bottom: 10px;">
                                        <input type="text" name="sort" class="form-control" placeholder="Sort">
                                      </div>
                                      <div class="col-lg-12" style="margin-bottom: 0px;">
                                        <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;">Add Gallery</button>  
                                      </div>
                                    </div>
                                </form>
                            </div>  
                            <div class="col-md-8">
                                <table class="products_details">
                                <tbody>
                                    <?php
                                        $ad = $this->db->select("*")->order_by("sort","asc")->get("website_gallery")->result_array();
                                        foreach($ad as $k => $v){
                                    ?>
                                    <tr>
                                     <td style="width:40%;text-align: center;">
                                        <img src="<?php echo base_url('upload/').$v['gallery'];?>" style="width:100px;height:100px;">
                                     </td> 
                                     <td style="width:20%;text-align: center;">
                                        <a href="<?php echo base_url('admin/gallery/').$v['id'];?>" class="btn btn-primary btn-sm"> <i class="fa fa-edit"></i> </a> 
                                        <a href="javascript:void" onclick="delete_record(<?php echo $v['id'];?>)" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> </a>
                                     </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                                </table>
                            </div>
                        <?php } ?>
                    </div>  
                </div>
                <div id="blogs" class="tabcontent"></div>
                <div id="details" class="tabcontent"></div>
                <div id="contact" class="tabcontent"></div>

            </div>
        </div>
    </div>
</div>
    
</div>
</section>
<br><br>
</div>

<style>
    .tabs {
        display: flex;
        margin-bottom: 10px;
    }
    .tablink {
        background-color: #f1f1f1;
        border: none;
        padding: 7px 21px;
        cursor: pointer;
        margin: 5px;
        border-radius: 5px;
        font-size: 18px;
    }
    .tablink.active {
        background-color: #29449c;
        color: #fff;
    }
    .tabcontent {
        display: none;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }
    .tabcontent:first-child {
        display: block;
    }
</style>

<script>
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        document.getElementById(tabName).style.display = "block";

        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        evt.currentTarget.classList.add("active");
    }
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("#Website").addClass('active');
});
</script>