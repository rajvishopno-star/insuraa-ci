<style>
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
.searchbtn {
    width: 100px;
    position: absolute;
    margin-top: -35px;
    right: 20px;
    height: 40px;
}
#search{
    height: 50px;
    margin-bottom: -10px;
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
    padding-left: 135px;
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
.mb-3{
    margin-bottom: 15px;
}
.boxx1 h2{
    margin: 0px;
    font-size: 23px;
}
.boxx1 .addbtn{
    margin: 0px;
    font-size: 23px;
}
.tab-container {
    width: 100%;
    margin: 0px 0 40px;
}
.tab-buttons {
    display: flex;
    border-bottom: 2px solid #29449c;
}
.tab-buttons button.active {
    background: #29449c;
    color: #fff;
}

.tab-buttons button {
    flex: 1;
    padding: 10px;
    border: none;
    cursor: pointer;
    background: #eef0f7;
    font-size: 16px;
}
.tab-content {
    display: none;
    padding: 20px;
    border: 1px solid #ddd;
}
.tab-content.active {
    display: block;
}
.ttt{
    background-color: #29449c5c;
    font-size: 14px;
    padding: 5px 10px;
    width: fit-content;
    border: none;
    color: #000;
    margin-right: 10px;
    border-radius: 50px;
    font-weight: 600;
}
.aaa{
    background-color: #00a65a5c !important;
    font-size: 14px;
    padding: 5px 10px;
    width: fit-content;
    border: none;
    color: #000;
    margin-right: 10px;
    border-radius: 50px;
    font-weight: 600;
}
.iii{
    background-color: #dd4b3954 !important;
    font-size: 14px;
    padding: 5px 10px;
    width: fit-content;
    border: none;
    color: #000;
    margin-right: 10px;
    border-radius: 50px;
    font-weight: 600;
}
.ffll{
    padding-left: 0px;
}
.ffll2 {
   
   
}
.ffll2 a {
    padding: 10px 20px !important;
    height: 45px;
    width: fit-content;
}
.borderss{
    border: 1px solid #d2d6de;
    border-radius: 7px;
}
.borderss h3{
    margin-top: 10px;
    font-size: 20px;
    font-weight: 600;
}
.borderss p{
    margin-bottom: 2px;
}
.bboo .addbtn{
    width: 50%;
}
.bboo {
    padding-bottom: 20px;
}
.box-header2 {
    display: flex;
    border-bottom: 1px solid #ddd;
}
.box-header2 img{
    width: 50px;
    padding: 5px;
    border-radius: 100px;
}
.box-header2 h2{
    font-size: 20px;
    padding-left: 10px;
    padding-top: 12px;
}
.box-header2 a {
    width: 40px;
    height: 37px;
    position: absolute;
    right: 22px;
    padding: 8px;
    margin-top: 6px;
}

.burrr {
    filter: blur(5px);
    transition: filter 0.3s ease;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 10px;
}

.unblur {
    filter: blur(0);
}

.eye-button {
    position: absolute;
    left: 30px;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    border-radius: 6px;
    padding: 12px;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    pointer-events: auto;
    margin-top: 30px;
}
.boxx {
    border: 1px solid #ddd;
    box-shadow: 0 0.25rem 0.75rem rgb(18 38 63 / 1%);
    border-radius: 5px;
    margin-bottom: 15px;
}
.heightfix{
    height: 100vh;
    overflow: auto;
}
</style>
<div class="content-wrapper">
<section class="content">
<div class="row">
<div class="col-md-12">     
    
    <!-- Bootstrap Tabs -->
    <div class="tab-container">
        <div class="tab-buttons">
            <button class="tab-btn active" data-tab="jobseeker"><i class="fa fa-user"></i> &nbsp; Job Seeker</button>
            <button class="tab-btn" data-tab="jobprovider"><i class="fa fa-building"></i> &nbsp; Job Provider</button>
        </div>

        <!-- Job Seeker Tab -->
        <div id="jobseeker" class="tab-content active" style="padding: 0px;">
            <div class="box" style="margin: 0px;">
                <div class="box-body boxx1" style="padding:15px;">
                    <div class="col-md-12" style="padding:0px">
                        <div class="col-md-6 ffll heightfix">

                            <div>
                                <input type="text" class="form-control" name="search" id="search" value="" placeholder="Enter name, number, city" required="" style="height: 50px;">
                                <button class="btn btn-primary searchbtn">Search</button>
                                <br>
                                <button class="ttt">Total Candidate : 100 </button>
                                <button class="aaa">Active Candidate : 100 </button>
                                <button class="iii">Inactive Candidate : 100 </button>
                            </div>
                            <br>
                            
                            <div class="">
                                <center style="display:none;">
                                    <div class="ppddmm">
                                        <i class="fa fa-search"></i>
                                        <p>&nbsp; Searching...</p>
                                    </div>
                                </center>
                                
                                <div class="boxx">
                                    <div class="box-header2">
                                        <img src="https://yt3.googleusercontent.com/YGfrOMXtiOMbVtt567mFIwcg-l3gKJSaKYccAGTsK3gR44O1mmj_3IxLHvgMVoTBbafoux0BA6g=s160-c-k-c0x00ffffff-no-rj">
                                        <h2>Agent Name</h2>
                                        <a class="btn btn-primary" href="">
                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>🚀 We're Hiring: Angular Full Stack Developer! 🚀</p>
                                        <p>Are you an experienced Angular Full Stack Developer looking for an exciting opportunity? Join our team at WRT Infotech and take your career to the next level!</p>
                                        <p>💻 Position: Full Stack Developer<br />📌 Experience: 1-2 years</p>
                                        <p>📌 Required Skills:<br />✅ Angular.js<br />✅ Node.js<br />✅ Basic PHP</p>
                                        <p>📍 Location: Surat (On-site)</p>
                                        <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                    </div>
                                </div>
                                <div class="boxx">
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>🚀 We're Hiring: Angular Full Stack Developer! 🚀</p>
                                            <p>Are you an experienced Angular Full Stack Developer looking for an exciting opportunity? Join our team at WRT Infotech and take your career to the next level!</p>
                                            <p>💻 Position: Full Stack Developer<br />📌 Experience: 1-2 years</p>
                                            <p>📌 Required Skills:<br />✅ Angular.js<br />✅ Node.js<br />✅ Basic PHP</p>
                                            <p>📍 Location: Surat (On-site)</p>
                                            <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                <div class="boxx">
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="boxx">
                                    <div class="box-header2">
                                        <img src="https://yt3.googleusercontent.com/YGfrOMXtiOMbVtt567mFIwcg-l3gKJSaKYccAGTsK3gR44O1mmj_3IxLHvgMVoTBbafoux0BA6g=s160-c-k-c0x00ffffff-no-rj">
                                        <h2>Agent Name</h2>
                                        <a class="btn btn-primary" href="">
                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-md-6 ffll2">
                            <div class="row borderss"  style="margin-left: 0px;">
                                <div class="col-md-7 ddttll">
                                    <h3>Job Seeker Rules : </h3>
                                    <p>1. Job posting on Insuraa is a free service.</p>
                                    <p>2. Your job post will remain active for 15 days.</p>
                                    <p>3. You can add a maximum of 3 job posts per month.</p>
                                    <p>4. The information in your post or resume must be accurate. Legal action may be taken for any false information.</p>
                                    <p>5. Your post will be visible to all agents listed on Insuraa across India.</p>
                                    <p>6. Carefully consider before sharing personal details like phone number, email, etc.</p>
                                    <p>7. Insuraa reserves the right to edit or remove any post.</p>
                                    <p>8. Posts must not contain any offensive or inappropriate language.</p>
                                    <br>
                                    <a href="<?php echo base_url('agent/jobs_policy');?>" style="padding: 0px !important;">Read more Job Portals Policy...</a>
                                </div>
                                <div class="col-md-5">
                                    <img src="<?php echo base_url('assets/690.jpg');?>" style="width:100%">
                                </div>
                                <div class="col-md-12 bboo">
                                    <hr>
                                    <div class="col-md-6" style="padding-left: 0px;padding-right:7px">
                                        <a class="btn btn-success addbtn" href="" style="width:100%;"><i class="fa fa-user"></i> &nbsp; Upload Resume</a>
                                    </div>
                                    <div class="col-md-6" style="padding-right: 0px;padding-left:7px">
                                        <a class="btn btn-danger addbtn" href="" style="width:100%;"><i class="fa fa-bars"></i> &nbsp; My Resume</a>
                                    </div>
                                </div>
                            </div>
            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Job Provider Tab -->
        <div id="jobprovider" class="tab-content" style="padding: 0px;">
            <div class="box" style="margin: 0px;">
                <div class="box-body boxx1" style="padding:15px;">
                    <div class="col-md-12" style="padding:0px">
                        <div class="col-md-6 ffll2">
                            <div class="row borderss" style="margin-right: 0px;">
                                <div class="col-md-7 ddttll">
                                    <h3>Job Provider Rules : </h3>
                                    <p>1. Job posting on Insuraa is a free service.</p>
                                    <p>2. Your job post will remain active for 15 days.</p>
                                    <p>3. You can add a maximum of 3 job posts per month.</p>
                                    <p>4. The information in your post or resume must be accurate. Legal action may be taken for any false information.</p>
                                    <p>5. Your post will be visible to all agents listed on Insuraa across India.</p>
                                    <p>6. Carefully consider before sharing personal details like phone number, email, etc.</p>
                                    <p>7. Insuraa reserves the right to edit or remove any post.</p>
                                    <p>8. Posts must not contain any offensive or inappropriate language.</p>
                                    <br>
                                    <a href="<?php echo base_url('agent/jobs_policy');?>" style="padding: 0px !important;">Read more Job Portals Policy...</a>
                                </div>
                                <div class="col-md-5">
                                    <img src="<?php echo base_url('assets/133782182_10191037.jpg');?>" style="width:100%">
                                </div>
                                <div class="col-md-12 bboo">
                                    <hr>
                                    <div class="col-md-6" style="padding-left: 0px;padding-right:7px">
                                        <a class="btn btn-success addbtn" href="" style="width:100%;"><i class="fa fa-user"></i> &nbsp; Post a Jobs</a>
                                    </div>
                                    <div class="col-md-6" style="padding-right: 0px;padding-left:7px">
                                        <a class="btn btn-danger addbtn" href="" style="width:100%;"><i class="fa fa-bars"></i> &nbsp; My Post</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 ffll heightfix">

                            <div>
                                <input type="text" class="form-control" name="search" id="search" value="" placeholder="Enter company name, agent name, city" required="" style="height: 50px;">
                                <button class="btn btn-primary searchbtn">Search</button>
                                <br>
                                <button class="ttt">Total Jobs : 100 </button>
                                <button class="aaa">Active Jobs : 100 </button>
                                <button class="iii">Inactive Jobs : 100 </button>
                            </div>
                            <br>
                            
                            <div class="">
                                <center style="display:none;">
                                    <div class="ppddmm">
                                        <i class="fa fa-search"></i>
                                        <p>&nbsp; Searching...</p>
                                    </div>
                                </center>
                                
                                <div class="boxx">
                                    <div class="box-header2">
                                        <img src="https://yt3.googleusercontent.com/YGfrOMXtiOMbVtt567mFIwcg-l3gKJSaKYccAGTsK3gR44O1mmj_3IxLHvgMVoTBbafoux0BA6g=s160-c-k-c0x00ffffff-no-rj">
                                        <h2>Agent Name</h2>
                                        <a class="btn btn-primary" href="">
                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>🚀 We're Hiring: Angular Full Stack Developer! 🚀</p>
                                        <p>Are you an experienced Angular Full Stack Developer looking for an exciting opportunity? Join our team at WRT Infotech and take your career to the next level!</p>
                                        <p>💻 Position: Full Stack Developer<br />📌 Experience: 1-2 years</p>
                                        <p>📌 Required Skills:<br />✅ Angular.js<br />✅ Node.js<br />✅ Basic PHP</p>
                                        <p>📍 Location: Surat (On-site)</p>
                                        <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                    </div>
                                </div>
                                <div class="boxx">
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>🚀 We're Hiring: Angular Full Stack Developer! 🚀</p>
                                            <p>Are you an experienced Angular Full Stack Developer looking for an exciting opportunity? Join our team at WRT Infotech and take your career to the next level!</p>
                                            <p>💻 Position: Full Stack Developer<br />📌 Experience: 1-2 years</p>
                                            <p>📌 Required Skills:<br />✅ Angular.js<br />✅ Node.js<br />✅ Basic PHP</p>
                                            <p>📍 Location: Surat (On-site)</p>
                                            <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                <div class="boxx">
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>📩 Apply Now &amp; Become a Part of Our Team!<br />📞 Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="boxx">
                                    <div class="box-header2">
                                        <img src="https://yt3.googleusercontent.com/YGfrOMXtiOMbVtt567mFIwcg-l3gKJSaKYccAGTsK3gR44O1mmj_3IxLHvgMVoTBbafoux0BA6g=s160-c-k-c0x00ffffff-no-rj">
                                        <h2>Agent Name</h2>
                                        <a class="btn btn-primary" href="">
                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                    <button class="eye-button" onclick="removeBlur(this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <div class="box-body burrr">
                                        <p>
                                            <p>Contact:&nbsp;+91&nbsp;63521&nbsp;38099</p>
                                        </p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
</div> 
</div>
</section>
<br><br>
</div>

<script>
function removeBlur(button) {
    let parentBox = button.closest('.boxx');
    let burrrDiv = parentBox.querySelector('.burrr');

    if (burrrDiv) {
        burrrDiv.classList.remove('burrr');
        button.style.display = 'none'; 
    }
}
</script>
<script>
    $(document).ready(function () {
        $(".tab-btn").click(function () {
            var tabId = $(this).data("tab");

            $(".tab-btn").removeClass("active");
            $(".tab-content").removeClass("active");

            $(this).addClass("active");
            $("#" + tabId).addClass("active");
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#Jobs").addClass('active');
    });
</script>