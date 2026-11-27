<main>
<style>
.pricing-area-two {
    background-color: #ffffff;
    position: relative;
}
.post-item {
    margin-bottom: 30px;
    border: 1px solid #eee;
}

.pagination {
    margin-top: 20px;
}

.page-item {
    margin: 0 5px;
}

.page-link {
    color: #007bff;
}

.page-link:hover {
    color: #0056b3;
}
.pagination strong{
        width: fit-content;
    background-color: #ddd;
    text-align: center;
    color: #222;
    border-radius: 4px;
    margin-right: 10px;
    height: 35px;
    padding: 4px 12px;
    font-weight: 500;
}
.pagination a{
        width: fit-content;
    background-color: #ddd;
    text-align: center;
    color: #222;
    border-radius: 4px;
    margin-right: 10px;
    height: 35px;
    padding: 4px 12px;
    font-weight: 500;
}
</style>    
    
    
<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Insurance Agents</h1>
    </div>
  </div>
</div>
</section>

<section class="blog-post-area pt-50 pb-50">
<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <div class="row">
        <?php
        foreach ($agents as $k => $v) {
            $link = base_url() . $v['id'] . '/' . url_title($v['vname'], 'dash', true);
        ?>
            <div class="col-md-4">
                <div class="post-item">
                    <a href="<?php echo $link; ?>">  
                        <img src="<?php echo base_url('upload/agent/') . $v['vprofile']; ?>" alt="Insurance Agent : Insuraa">
                    </a>
                    <div class="post-content">
                        <a href="<?php echo $link; ?>" class="cate-btn">Insurance Agent</a>
                        <h4 class="post-title">
                            <a href="<?php echo $link; ?>" target="_blank"><i class="far fa-user-circle"></i> <?php echo @$v['vname']; ?></a>
                        </h4>
                        <p class="post-para"><i class='fas fa-phone-alt'></i> <?php echo @$v['vnumber']; ?></p>
                        <p class="post-para"><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo @$v['vaddress']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
        
        <div class="col-md-12">
            <div class="pagination">
                <?php echo $links; ?>
            </div>
        </div>
        
      </div>
    </div>
  </div>
</div>
</section>

</main>