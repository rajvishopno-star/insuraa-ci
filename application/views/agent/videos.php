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
    background-color: #29449c14;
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
</style>


<div class="content-wrapper">
<section class="content">
<div class="row">
      
<?php
    $channels = $this->db->order_by('sort', 'ASC')->get('youtube_channel')->result();
?>


<div class="col-md-12 col-xs-12">
    <div class="box">
        <div class="box-body">

            <ul class="nav nav-tabs" id="channelTabs">
                <?php 
                $firstTab = true;
                foreach ($channels as $channel) { ?>
                    <li class="<?= $firstTab ? 'active' : '' ?>">
                        <a href="#tab<?= $channel->id ?>" data-toggle="tab">
                            <img src="<?= $channel->thumbnail ?>" width="40" height="40"> 
                            <?= $channel->channel_name ?>
                        </a>
                    </li>
                <?php 
                $firstTab = false;
                } ?>
            </ul>

            <div class="tab-content">
            <?php 
                $firstTab = true;
                foreach ($channels as $channel) { 
                    $videos = $this->db->where('channel_id', $channel->id)->order_by('created_at', 'DESC')->get('new_videos')->result();
            ?>
                    <div id="tab<?= $channel->id ?>" class="tab-pane fade <?= $firstTab ? 'in active' : '' ?>">
                        <h3><?= $channel->channel_name ?> (Subscribers: <?= number_format($channel->subscribers) ?>)</h3>
                        <p><a class="btn btn-youtube" href="<?= $channel->channel_link ?>" target="_blank">Visit Channel</a></p>

                        <div class="row">
                            <?php foreach ($videos as $video) { 
                                preg_match("/(?:youtu\.be\/|youtube\.com\/(?:.*v=|embed\/|v\/|.*[?&]v=))([^?&\"'>]+)/", $video->video_url, $matches);
                                $video_id = $matches[1] ?? ''; 
                            ?>
                                <div class="col-md-3">
                                    <div class="card">
                                        <iframe width="100%" height="150" src="https://www.youtube.com/embed/<?= $video_id ?>" frameborder="0" allowfullscreen></iframe>
                                        <p><?= $video->title ?></p>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
            <?php 
                $firstTab = false;
            } ?>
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
    $("#Videos").addClass('active');
});
</script>