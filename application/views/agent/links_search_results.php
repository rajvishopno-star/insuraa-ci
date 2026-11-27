<?php if (!empty($searchdata)) { ?>
    <?php foreach ($searchdata as $card) { ?>
        <div class="col-md-4">
            <div class="ahentview card" onclick="window.open('<?php echo $card['url']; ?>', '_blank')">
                <a class="btn btn-primary" href="<?php echo $card['url']; ?>" target="_blank"><i class="fa fa-link"></i></a>
                <div class="vdetail">
                    <h4><?php echo $card['title']; ?></h4>
                    <p style="margin-bottom: 0px;"><i class="fa fa-caret-right"></i> <?php echo $card['category']; ?></p>
                    <p style="margin-bottom: 10px;"><i class="fa fa-caret-right"></i> <?php echo $card['description']; ?></p>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <center>
        <br><br><br><br><br><br><br>
        <img src="<?php echo base_url('assets/search2.png');?>" class="imgs">
        <br>
        <p>No data found!</p>
        <br><br><br><br><br><br><br>
    </center>
<?php } ?>
