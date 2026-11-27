<?php if (!empty($searchdata)) { ?>
    <?php foreach ($searchdata as $card) { ?>
        <div class="col-md-4">
            <div class="ahentview card" onclick="window.open('<?php echo $card['file_url']; ?>', '_blank')">
                <a class="btn btn-primary" href="<?php echo $card['file_url']; ?>" target="_blank"><i class="fa fa-download"></i></a>
                <div class="vdetail">
                    <h4><?php echo $card['file_name']; ?></h4>
                    <p style="margin-bottom: 0px;"><i class="fa fa-caret-right"></i> <b>Downloads : </b> <?php echo $card['download_count']; ?></p>
                    <p style="margin-bottom: 0px;"><i class="fa fa-caret-right"></i> <b>File Type : </b> <?php echo $card['file_type']; ?></p>
                    <p style="margin-bottom: 0px;"><i class="fa fa-caret-right"></i> <b>File Size : </b> <?php echo $card['file_size']; ?></p>
                    <p style="margin-bottom: 10px;"><i class="fa fa-caret-right"></i> <b>Category : </b> <?php echo $card['category']; ?></p>
                    <p style="margin-bottom: 10px;"><?php echo $card['description']; ?></p>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <center>
        <br><br><br><br><br><br><br>
        <img src="<?php echo base_url('assets/ddl.png');?>" class="imgs">
        <br>
        <p>No data found!</p>
        <br><br><br><br><br><br><br>
    </center>
<?php } ?>
