<main>
<style>
.pricing-area-two {
    background-color: #ffffff;
    position: relative;
}
.details{
    padding: 20px;
}
.details p{
    padding: 10px 0px 10px 0px;
    border-bottom: 1px solid #eee;
}
.details a{
    color: #222 !important;
}
.pricing-item-3 hr{
    width: 100%;
    margin: 10px 0px;
}
.item-title{
    width: 100%;
    text-align: center;
    padding: 10px;
    margin-bottom: 20px;
    font-size: 26px;
}
.details .fa{
    color: var(--secondary-text, #0f8f69) !important;
    margin-right: 5px;
}
</style>    
    
    
<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Companies Detail</h1>
    </div>
  </div>
</div>
</section>

<section class="pricing-area-two pt-50 pb-50" id="pricing">
<div class="container">
  <div class="tab-content">
    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
      <div class="row align-items-end gy-4 gy-lg-0">
          
        <div class="row">
            <div class="col-lg-6 col-md-6 order-lg-1 pe-28">
                <div class="pricing-item-3 wow fadeInUp" data-wow-delay="0.1s">
                    <img src="<?php echo base_url('assets/companies/').$companies['logo'];?>" alt="Insuraa" style="width: 100%;">
                    <hr>
                    <h4 class="item-title"><?php echo $companies['company_name'];?></h4>
                </div>
            </div>
        
            <div class="col-lg-6 col-md-6 order-lg-1 pe-28">
                <div class="pricing-item-3 wow fadeInUp details" data-wow-delay="0.1s">
                    <p style="margin-top: -15px;"><i class="fa fa-th"></i> <?php echo $companies['category'];?> Insurance</p>
                    <p><i class="fa fa-calendar"></i> Established Year <?php echo $companies['year'];?> </p>
                    <p><i class="fa fa-users"></i> <?php echo $companies['total_employees'];?> Employees Work</p>
                    <p><i class="fa fa-building"></i> <?php echo $companies['total_branches'];?> Branches</p>
                    <p><i class="fa fa-info-circle"></i> <?php echo $companies['sort_des'];?></p>
                    <p><i class="fa fa-map-marker"></i> <?php echo $companies['address'];?></p>
                    <p><i class="fa fa-globe"></i> <a href="<?php echo $companies['website'];?>" target="_blank"><?php echo $companies['website'];?></a></p>
                    <p style="border-bottom:0px"><i class="fa fa-file-text"></i> <?php echo $companies['full_des'];?></p>
                </div>
            </div>
        </div>

        
      </div>
    </div>
  </div>
</div>
</section>

</main>