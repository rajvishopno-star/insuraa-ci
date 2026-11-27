<?php if (!empty($searchdata)) { ?>
    <?php foreach ($searchdata as $card) { ?>
        <div class="col-md-4">
            <div class="ahentview card" onclick="window.open('<?php echo base_url().@$card['id'].'/'.$card['url']; ?>', '_blank')">
                <img src="<?php echo base_url('upload/agent/').$card['vprofile'];?>" class="img-thumbnail">
                <div class="vdetail">
                    <h4><?php echo $card['vname']; ?></h4>
                    <p style="margin-bottom: 0px;"><i class="fa fa-caret-right"></i> <?php echo '*****' . substr($card['vnumber'], 8); ?></p>
                    <p style="margin-bottom: 10px;"><i class="fa fa-caret-right"></i> <?php echo $card['vdetail']; ?></p>
                    <a class="btn btn-primary" href="<?php echo base_url().@$card['id'].'/'.$card['url']; ?>" target="_blank">View Profile &nbsp; <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <center>
        <br><br><br><br><br><br><br>
        <img src="<?php echo base_url('assets/search.png');?>" class="imgs">
        <br><br>
        <p>No data found!</p>
        <br><br><br><br><br><br><br>
    </center>
<?php } ?>
