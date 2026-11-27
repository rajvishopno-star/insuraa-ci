<!-- Footer Area -->
<footer class="footer-area bg-black">
  <div class="footer-top">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="footer-content">
            <!-- <img src="<?php echo base_url(); ?>assets/insuraa2.png" alt="Insuraa Logo" /> -->
            <img
              src="<?= !empty($setting['footer_logo']) ? base_url($setting['footer_logo']) : base_url('assets/insuraa2.png'); ?>"
              alt="Insuraa Logo">
            <br>
            <!--<span>All-in-One Solution for Insurance & CRM</span>-->
            <!-- <ul class="social-link-bg">
              <li>
                <a href="https://www.facebook.com/profile.php?id=61572830352858" target="_blank"><i
                    class="fab fa-facebook-f"></i></a>
              </li>
              <li>
                <a href="https://www.instagram.com/insuraa.in/" target="_blank"><i class="fab fa-instagram"></i></a>
              </li>
              <li>
                <a href="https://www.youtube.com/@insuraa-soft" target="_blank"><i class="fab fa-youtube"></i></a>
              </li>
            </ul> -->
            <p style="color: white; margin-bottom: 20px;">
              Insuraa is an AI-powered, all-in-one Insurance Management Software
              that helps insurance agencies manage policies, customers, renewals,
              agents, automation and business growth from one platform.
          	</p>
            <ul class="social-link-bg">

              <?php if (!empty($setting['facebook'])): ?>
                <li>
                  <a href="<?= $setting['facebook']; ?>" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                  </a>
                </li>
              <?php endif; ?>

              <?php if (!empty($setting['instagram'])): ?>
                <li>
                  <a href="<?= $setting['instagram']; ?>" target="_blank">
                    <i class="fab fa-instagram"></i>
                  </a>
                </li>
              <?php endif; ?>

              <?php if (!empty($setting['youtube'])): ?>
                <li>
                  <a href="<?= $setting['youtube']; ?>" target="_blank">
                    <i class="fab fa-youtube"></i>
                  </a>
                </li>
              <?php endif; ?>

            </ul>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="row justify-content-between">
            <div class="col-4 col-sm-4 col-md-4">
              <div class="footer-menu">
                <h4>Solution</h4>
                <ul>
                  <li><a href="<?php echo base_url('insurance-software'); ?>">- Insurance</a></li>
                  <!-- <li><a href="<?php echo base_url('investment-software'); ?>">- Investment</a></li>
                  <li><a href="<?php echo base_url('loan-software'); ?>">- Loan</a></li> -->
                  <li><a href="<?php echo base_url('crm-software'); ?>">- CRM</a></li>
                  <li><a href="<?php echo base_url('insurance-agent'); ?>">- Insurance Agent</a></li>
                  <li><a href="<?php echo base_url('insurance-customer-app'); ?>">- Insurance Customer App</a></li>
                  <li><a href="<?php echo base_url('insurance-role-permission'); ?>">- Insurance Role Permission</a></li>
                </ul>
              </div>
            </div>
            <div class="col-4 col-sm-4 col-md-4">
              <div class="footer-menu">
                <h4>Company</h4>
                <ul>
                  <li><a href="<?php echo base_url('about-us'); ?>">- About Us</a></li>
                  <!-- <li><a href="<?php echo base_url('pricing'); ?>">- Pricing</a></li> -->
                  <!-- <li><a href="<?php echo base_url('agents'); ?>">- Agents</a></li>  -->
                  <li><a href="<?php echo base_url('features'); ?>">- Features</a></li>
                  <li><a href="<?php echo base_url('referral-program'); ?>">- Referral Program</a></li>
                  <li><a href="<?php echo base_url('contact-us'); ?>">- Contact Us</a></li>
                </ul>
              </div>
            </div>
            <div class="col-4 col-sm-4 col-md-4">
              <div class="footer-menu">
                <h4>Policy</h4>
                <ul>
                  <li><a href="<?php echo base_url('privacy-policy'); ?>">- Privacy Policy</a></li>
                  <li><a href="<?php echo base_url('terms-conditions'); ?>">- Terms & Conditions</a></li>
                  <li><a href="<?php echo base_url('refund-cancellation-policy'); ?>">- Refund & Cancellation Policy</a>
                  </li>
                  <li><a href="<?php echo base_url('data-security-policy'); ?>">- Data Security Policy</a></li>
                </ul>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="footer-bottom">
      <div class="row align-items-center text-center">
        <div class="col-lg-12">
          <p class="footerp">Copyright 2025, All Rights Reserved by <a href="https://insuraa.in/" target="_blank"
              style="color:#fff">Insuraa  </a> <span class="footerp">Powered by <a
                href="https://digitalkstechno.com/" target="_blank" style="color:#fff">Digitalks Techno LLP.</a></span></p>
        </div>
        <!-- <div class="col-lg-6">
            <p class="fright"></p> 
        </div> -->
      </div>
    </div>
  </div>
  <span class="footer-shape"></span>
</footer>
<!-- Footer Area -->



<!-- <script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery-3.5.0.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/website/js/plugin/popper.min.js"></script>
<!-- <script src="<?php echo base_url(); ?>assets/website/js/plugin/bootstrap.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/website/js/plugin/TweenMax.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/ScrollMagic.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/animation.gsap.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/debug.addIndicators.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/squareCountDownClock.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/wow.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.nice-select.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.fancybox.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/swiper-bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.counterup.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.paroller.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/isotope.pkgd.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/script.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
  $(".company-item").hide();
  $(".company-item").slice(0, 6).show();
</script>
<script>
  $(document).ready(function () {

    $("#bookingForm").validate({
      rules: {
        full_name: {
          required: true,
          minlength: 3
        },
        email: {
          required: true,
          email: true
        },
        phone: {
          required: true,
          digits: true,
          minlength: 10,
          maxlength: 15
        }
      },
      messages: {
        full_name: {
          required: "Please enter your name",
          minlength: "Name must be at least 3 characters"
        },
        email: {
          required: "Please enter your email",
          email: "Please enter a valid email"
        },
        phone: {
          required: "Please enter your phone number",
          digits: "Only numbers are allowed",
          minlength: "Phone number must be at least 10 digits",
          maxlength: "Phone number can be maximum 15 digits"
        }
      },
      errorClass: 'text-danger',
      submitHandler: function (form) {

        // Disable submit button to prevent double click
        $(form).find('button[type="submit"]').prop('disabled', true);

        // AJAX submission
        $.ajax({
          url: '<?php echo base_url("website/submit"); ?>',
          type: 'POST',
          data: $(form).serialize(),
          dataType: 'json',
          success: function (res) {
            if (res.status == 'success') {
              // Show Toastr
              toastr.success('Booking submitted successfully!');

              // Hide step2 and show success container
              $("#step2").hide();
              $("#bookingSuccess").fadeIn();

              // Reset form
              form.reset();

              // Close modal after 3 seconds
              setTimeout(function () {
                $("#bookingModal").modal('hide');
                //    $("#bookingSuccess").hide();
                location.reload(); // reset calendar & steps
              }, 1000);
            } else {
              toastr.error(res.message || 'Something went wrong!');
              $(form).find('button[type="submit"]').prop('disabled', false);
            }
          },
          error: function (err) {
            toastr.error('Something went wrong!');
            $(form).find('button[type="submit"]').prop('disabled', false);
          }
        });

      }
    });

  });
</script>

<style>
  .floating_btn {
    position: fixed;
    bottom: 0px;
    right: 5px;
    width: 100px;
    height: 100px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 1000;
  }

  .contact_icon {
    background-color: #009744;
    color: #fff;
    width: 60px;
    height: 60px;
    font-size: 30px;
    border-radius: 50px;
    text-align: center;
    box-shadow: 2px 2px 3px #999;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translatey(0px);
    animation: pulse 1.5s infinite;
    box-shadow: 0 0 0 0 #009744;
    -webkit-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    -moz-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    -ms-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    font-weight: normal;
    font-family: sans-serif;
    text-decoration: none !important;
    transition: all 300ms ease-in-out;
  }
</style>
<!--<div class="floating_btn">
  <a target="_blank"
    href="https://api.whatsapp.com/send?phone=918866779008&text=Hello%2C%20I%20have%20visited%20your%20website%20and%20am%20interested%20in%20a%20demo%20of%20Insuraa%20%F0%9F%98%80.%20Please%20share%20the%20details.%20Thank%20you%21">
    <div class="contact_icon">
      <i class="fab fa-whatsapp my-float"></i>
    </div>
  </a>
</div>-->

<div class="floating_btn">
    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal">
        <div class="contact_icon">
            <i class="fab fa-whatsapp my-float"></i>
        </div>
    </a>
</div>


</body>

</html>