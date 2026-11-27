<style>
.activespan{
    background-color: #ffffff;
    color: #222;
    padding: 3px 9px;
    border-radius: 4px;
    font-weight: 600;
    position: absolute;
    right: 10px;
    margin-top: -5px;
}
.ppp{
    text-align: left;
    font-size: 20px;
}
.aaa{
    border-top: 1px solid #ddd;
}
.aaa a{
    width: 100% !important;
    height: 41px !important;
    margin-top: 10px !important;
    padding: 7px !important;
    font-size: 18px !important;
}
</style>
<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <?php
        $ck = $this->db->select("plans")->where("id",$_SESSION['dcard_id'])->get("tbl_admin")->row_array();
        if($ck['plans'] == 1){
            $plan1 = '<span class="activespan">Active</span>';
        }elseif($ck['plans'] == 2){
            $plan2 = '<span class="activespan">Active</span>';
        }elseif($ck['plans'] == 3){
            $plan3 = '<span class="activespan">Active</span>';
        }
    ?>
      
    <div class="col-md-4 col-xs-4">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Free Plan</h3>
          <?php echo $plan1;?>
        </div>
        <div class="box-body" style="text-align: center;">
           <div class="ppp">
                <p>✅ Free Business Listing</p>

                <p>✅ Free Digital Card</p>
                
                <p>✅ Free Inquiry Reception</p>
                
                <p>✅ Free Analytics</p>
                
                <p>✅ Referral Program</p>
           </div>
           <div class="aaa">
               <a class="btn btn-<?php echo ($ck['plans'] == 1)?'success':'primary';?>" href=""><?php echo ($ck['plans'] == 1)?'Active':'Buy Plan';?></a>
           </div>
        </div>
      </div>
    </div>
    
    <div class="col-md-4 col-xs-4">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Pro Plan</h3>
          <?php echo $plan2;?>
        </div>
        <div class="box-body" style="text-align: center;">
           <div class="ppp">
                <p>✅ Free Business Listing</p>

                <p>✅ Free Digital Card</p>
                
                <p>✅ Free Inquiry Reception</p>
                
                <p>✅ Free Analytics</p>
                
                <p>✅ Referral Program</p>
           </div>
           <div class="aaa">
               <a class="btn btn-<?php echo ($ck['plans'] == 2)?'success':'primary';?>" href=""><?php echo ($ck['plans'] == 2)?'Active':'Buy Plan';?></a>
           </div>
        </div>
      </div>
    </div>
    
    <div class="col-md-4 col-xs-4">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Customize Plan</h3>
          <?php echo $plan3;?>
        </div>
        <div class="box-body" style="text-align: center;">
           <div class="ppp">
                <p>✅ Free Business Listing</p>

                <p>✅ Free Digital Card</p>
                
                <p>✅ Free Inquiry Reception</p>
                
                <p>✅ Free Analytics</p>
                
                <p>✅ Referral Program</p>
           </div>
           <div class="aaa">
               <a class="btn btn-<?php echo ($ck['plans'] == 3)?'success':'primary';?>" href=""><?php echo ($ck['plans'] == 3)?'Active':'Buy Plan';?></a>
           </div>
        </div>
      </div>
    </div>
    
  </div>
</section>
<br><br>
</div>


<script type="text/javascript">
$(document).ready(function() {
    $("#Plans").addClass('active');
});

</script>