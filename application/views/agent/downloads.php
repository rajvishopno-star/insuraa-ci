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
.p2 {
    color: #222;
    border: 2px solid #29449c;
    padding: 13.6px;
    height: 50px;
    overflow: hidden;
    line-height: 18px;
    font-weight: 600;
    text-align: left;
    border-radius: 7px;
    font-size: 20px;
}
#copylink {
    background-color: #29449c;
    color: #fff;
    padding: 14px;
    font-size: 18px;
    position: absolute;
    margin-top: -55px;
    height: 41px;
    line-height: 11px;
    cursor: pointer;
    right: 25px;
    border-radius: 5px;
}
.a2a_default_style:not(.a2a_flex_style) a {
    float: left;
    line-height: 16px;
    padding: 0 2px;
    width: 100px;
    margin-bottom: 15px;
    margin-right: 10px;
}
.a2a_default_style .a2a_counter img, .a2a_default_style .a2a_dd, .a2a_default_style .a2a_svg {
    float: left;
    width: 90px;
    height: 75px;
    padding: 13px 20px;
}
.aaa{
    margin-bottom: 20px;
    font-size: 20px !important;
    width: 300px;
    height: 50px;
    padding: 10px;
    margin-top: 4px;
}
.imgs{
    width: 100px;
}
button.btn.btn-primary {
    background-color: rgb(41 68 156);
    border-color: #29449c;
    color: #ffffff;
    font-weight: 500;
    font-size: 16px;
}
.searchbtn{
    width: 100px;
    position: absolute;
    margin-top: -44px;
    right: 21px;
}
.ahentview img {
    width: 120px;
    height: 144px;
    object-fit: cover;
    object-position: center; 
    position: absolute;
    border-radius: 5px;
}
.ahentview {
    background-color: #eee;
    border: none;
    margin-bottom: 20px;
    border-radius: 10px;
    text-align: left;
    box-shadow: 0 6px 15px rgb(0 0 0 / 4%);
    cursor: pointer;
}
.ahentview:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    transition: box-shadow 0.3s ease-in-out;
}
.ahentview .vdetail {
    padding-left: 7px;
    margin-top: -5px;
    margin-bottom: 5px;
}
.vdetail p{
    font-size: 20px;
    margin-bottom: 5px;
}
.vdetail h4{
    font-size: 20px;
    font-weight: 600;
}

#preloader {
    position: fixed;
    width: 100%;
    height: 100%;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    top: 0px;
}
.imgs {
    width: 150px;
    height: auto;
}
#content {
    display: none;
}
.nagents{
    margin: 0px;
    background-color: #29449c21;
    padding: 12px;
    font-size: 24px;
    text-align: center;
    font-weight: 600;
    border-radius: 5px;
}
.ahentview a{
    float: right;
}
</style>

<div class="content-wrapper">

<section class="content">
  <div class="row">
      
    <div class="col-md-12 col-xs-12">
        <div class="box">
        <div class="box-header">
          <h3 class="box-title">Search Downloads</h3>
        </div>
        <div class="box-body" style="padding:30px">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" class="form-control" name="search" id="search" value="<?php echo $_GET['search'];?>" placeholder="Enter text" required="" style="height: 50px;">
                    <button class="btn btn-primary searchbtn">Search</button>
                </div>
                <div class="col-md-3">
                    <?php
                        $all = $this->db->select("id")->get("free_downloads")->num_rows();
                    ?>
                    <h1 class="nagents"><i class="fa fa-download"></i> &nbsp; Number of Downloads : <?php echo $all;?></h1>
                </div>
            </div>
        </div>
        </div>
        
        
        <div class="box" style="margin-top: -20px;">
        <div class="box-body" style="padding:20px">
            <div class="row" id="adddata">
                <center>
                    <br><br><br><br><br><br><br>
                    <img src="<?php echo base_url('assets/ddl.png');?>" class="imgs">
                    <br>
                    <p>No data found!</p>
                    <br><br><br><br><br><br><br>
                </center>
            </div>
        </div>
        </div>
        
    </div>
    
  </div>
</section>
<br><br>
</div>

<script>
    $(document).ready(function () {
        $("#search").on("keyup", function () {
            var searchText = $(this).val();
            if (searchText.length > 2) {
                $.ajax({
                    url: "<?php echo base_url('agent/searchdownloads'); ?>",
                    type: "GET",
                    data: { search: searchText },
                    beforeSend: function () {
                        $("#adddata").fadeOut(200);
                    },
                    success: function (response) {
                        $("#adddata").html(response).fadeIn(400);
                    },
                    complete: function () {
                        $(".searchbtn").text("Search").prop("disabled", false);
                    }
                });
            } else {
                $("#adddata").html('<center><br><br><br><br><br><br><br><img src="<?php echo base_url('assets/ddl.png');?>" class="imgs"><br><p>No data found!</p><br><br><br><br><br><br><br></center>');
            }
        });
    });
</script>

<script type="text/javascript">
$(document).ready(function() {
    $("#Downloads").addClass('active');
});
</script>