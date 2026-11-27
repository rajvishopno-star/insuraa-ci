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
<style>
.chat-container {
    width: 100%;
    max-width: 600px;
    margin: auto;
    border: 1px solid #ccc;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
}
.chat-body {
    height: 300px;
    overflow-y: auto;
    padding: 10px;
    background: #f9f9f9;
}
.chat-message {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}
.chat-message img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    margin-right: 10px;
}
.message-content {
    padding: 10px;
    border-radius: 10px;
}
.agent-message .message-content {
    background: #29449c14;
    color: #000000;
    font-size: 18px;
}
.message-date {
    font-size: 14px;
    color: #111111;
    margin-left: 0px;
    margin-top: 5px;
}
.chat-footer {
    background: #fff;
    display: flex;
    margin-top: 40px;
}
.chat-footer input {
    flex: 1;
    border: 1px solid #ccc;
    outline: none;
    padding: 10px;
    font-size: 16px;
    height: 56px;
}
.chat-footer button {
    padding: 8px 15px;
    border: none;
    background: #28a745;
    color: white;
    margin-left: 10px;
    cursor: pointer;
    border-radius: 5px;
}
.insuraa-message {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    text-align: right;
}

.insuraa-message .message-content {
    background: #c3e6cb82;
    color: #000000;
    padding: 10px;
    border-radius: 10px;
    max-width: 70%;
    order: 1;
    font-size: 18px;
}

.insuraa-message img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    margin-left: 10px;
    order: 2;
    margin-right: 0px;
}
.chat-footer .btn{
    width: 200px;
    font-size: 20px;
}
</style>
<div class="content-wrapper">
<section class="content">
<div class="row">
      
<div class="col-md-12 col-xs-12">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Chat Support</h3>
        </div>
        <div class="box-body" style="padding: 15px;">
            <div class="">
                <div class="">
                    <?php foreach ($messages as $msg) { ?>
                        <div class="chat-message <?= ($msg->sender_type == 'agent') ? 'agent-message' : 'insuraa-message' ?>">
                            <img src="https://yt3.googleusercontent.com/YGfrOMXtiOMbVtt567mFIwcg-l3gKJSaKYccAGTsK3gR44O1mmj_3IxLHvgMVoTBbafoux0BA6g=s160-c-k-c0x00ffffff-no-rj" alt="Profile">
                            <div class="message-content">
                                <?= $msg->message ?>
                                <div class="message-date"><i class="fa fa-clock-o"></i> <?= date('d M Y, h:i A', strtotime($msg->created_at)) ?></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <form action="<?= base_url('chat/sendMessage') ?>" method="post">
                    <div class="chat-footer">
                        <input type="text" name="message" placeholder="Type a message..." required>
                        <input type="hidden" name="sender" value="insuraa">
                        <button class="btn btn-primary" type="submit">Send</button>
                    </div>
                </form>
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
    $("#Contact").addClass('active');
});
</script>