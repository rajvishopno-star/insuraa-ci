<main>
  <style>
    .pricing-area-two {
      background-color: #ffffff;
      position: relative;
    }

    .contact-address-area {
      background-color: #ffffff;
      padding: 70px 0px;
    }

    .contact-info {
      background-color: #ffffff;
      border: 1px solid #edf2f7;
      border-radius: 20px;
      padding: 40px 24px 34px;
      text-align: center;
      height: 100%;
      min-height: 220px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
      margin-bottom: 30px;
    }

    .contact-info:hover {
      transform: translateY(-6px);
      border-color: var(--secondary-color, #18cb96);
      box-shadow: 0 16px 36px var(--secondary-soft, rgba(24, 203, 150, 0.14));
    }

    .contact-icon-wrap {
      width: 68px;
      height: 68px;
      border-radius: 50%;
      background: var(--primary-light, #eef2fb);
      color: var(--primary-color, #2b439b);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 22px;
      transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
      box-shadow: 0 4px 14px var(--primary-soft, rgba(43, 67, 155, 0.14));
      flex-shrink: 0;
    }

    .contact-info:hover .contact-icon-wrap {
      background: var(--primary-color, #2b439b);
      color: #ffffff;
      transform: scale(1.08);
      box-shadow: 0 8px 24px var(--primary-soft, rgba(43, 67, 155, 0.3));
    }

    .contact-icon-wrap svg {
      width: 28px;
      height: 28px;
      stroke: currentColor;
      transition: stroke 0.35s ease;
    }

    .contact-info-content {
      width: 100%;
      text-align: center;
    }

    .contact-info h4 {
      font-size: 15px;
      font-weight: 600;
      color: #1e293b;
      line-height: 1.6;
      margin-bottom: 6px;
    }

    .contact-info h4:last-child {
      margin-bottom: 0;
    }

    .contact-info h4 a,
    .contact-info a {
      color: #1e293b;
      text-decoration: none;
      transition: color 0.25s ease;
      word-break: break-word;
    }

    .contact-info h4 a:hover,
    .contact-info a:hover {
      color: var(--primary-color, #2b439b);
      text-decoration: none;
    }

    .contact-form {
      background-color: #fafafa;
    }
  </style>
  <?php
  $mobiles = !empty($setting['mobile']) ? json_decode($setting['mobile'], true) : [];
  $emails = !empty($setting['email']) ? json_decode($setting['email'], true) : [];
  ?>

  <section class="process-banner-area pt-100 pb-100">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s"
            style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">Contact Us</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-address-area">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-sm-6 col-lg-4">
              <div class="contact-info">
                <div class="contact-icon-wrap">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                </div>
                <div class="contact-info-content">
                  <h4>
                    <a href="<?php echo htmlspecialchars($setting['maplink'] ?? ''); ?>" target="_blank">
                      <?php echo htmlspecialchars($setting['address'] ?? ''); ?>
                    </a>
                  </h4>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="contact-info">
                <div class="contact-icon-wrap">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                  </svg>
                </div>
                <div class="contact-info-content">
                  <?php foreach ($mobiles as $mobile): ?>
                    <h4>
                      <a href="tel:<?= preg_replace('/\s+/', '', $mobile); ?>">
                        <?= htmlspecialchars($mobile); ?>
                      </a>
                    </h4>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="contact-info">
                <div class="contact-icon-wrap">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                </div>
                <div class="contact-info-content">
                  <?php foreach ($emails as $email): ?>
                    <h4>
                      <a href="mailto:<?= htmlspecialchars($email); ?>">
                        <?= htmlspecialchars($email); ?>
                      </a>
                    </h4>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="contact-form">
            <div class="google-map">
              <?php
              $maplink = $setting['maplink'] ?? '';
              if (!empty($maplink)) {
                if (stripos($maplink, '<iframe') !== false) {
                  echo $maplink;
                } else {
                  $address = !empty($setting['address']) ? $setting['address'] : 'Surat, Gujarat';
                  $clean_address = str_replace(['(', ')'], '', $address);
                  // Remove any trailing typo mashes if present
                  $clean_address = str_replace('gbfbffgnnf', '', $clean_address);

                  $embed_url = 'https://maps.google.com/maps?q=' . urlencode(trim($clean_address)) . '&z=15&hl=en&output=embed';
                  echo '<iframe src="' . htmlspecialchars($embed_url) . '" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
                }
              }
              ?>
            </div>
          </div>
        </div>
        <!-- <div class="col-lg-6">
          <div class="contact-form">
            <form action="<?php echo base_url('website/waenquiry'); ?>" method="post">
              <div class="">
                <div class="contact-form-name">
                  <label for="name" class="mt-4">Your Name</label>
                  <input type="text" id="name" name="name" placeholder="" required>
                </div>
                <div class="contact-form-name">
                  <label for="phone">Your Number</label>
                  <input type="number" id="number" name="number" placeholder="" required>
                </div>
                <div class="contact-form-name">
                  <label for="email">Company Name</label>
                  <input type="text" id="company" name="company" placeholder="" required>
                </div>
                <div class="contact-form-name">
                  <label for="textarea">Message</label>
                  <textarea id="textarea" name="message" placeholder="" required></textarea>
                </div>
                <div class="contact-form-button">
                  <button type="submit" class="btn btn-red">Book A Demo</button>
                </div>
              </div>
            </form>
          </div>
        </div> -->
        <div class="col-lg-6">
          <div class="contact-form">
            <form id="contactDemoForm">
              <div class="mb-3">
                <label>Your Name</label>
                <input type="text" id="contact_name" required>
              </div>

              <div class="mb-3">
                <label>Your Number</label>
                <input type="tel" id="contact_number" required>
              </div>

              <div class="mb-3">
                <label>Company Name</label>
                <input type="text" id="contact_company" required>
              </div>

              <div class="mb-3">
                <label>City</label>
                <input type="text" id="contact_city" required>
              </div>

              <div class="mb-3">
                <label>Message</label>
                <textarea id="contact_message" required></textarea>
              </div>

              <div class="contact-form-button">
                <button type="submit" class="btn btn-red">Book A Demo</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>


<script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>
  	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  
  <script>
   $(document).on('submit', '#contactDemoForm', function (e) {
      e.preventDefault();

      var name    = $('#contact_name').val().trim();
      var mobile  = $('#contact_number').val().trim();
      var company = $('#contact_company').val().trim();
      var city    = $('#contact_city').val().trim();
      var message = $('#contact_message').val().trim();

      if (!name || !mobile) {
          showToast('Please enter your name and mobile number.', 'error');
          return;
      }

      $.ajax({
          url: "https://crm.insuraa.in/add-demo-lead",
          type: "POST",
          dataType: "json",
          data: { name, mobile, company, city, message },
          success: function (response) {
              if (response.status) {
                  var modalInstance = bootstrap.Modal.getInstance(document.getElementById('demoContactModal'));
                  if (modalInstance) modalInstance.hide();
                  $('#contactDemoForm')[0].reset();
                  showToast(response.message, 'success');
              } else {
                  showToast(response.message, 'error');
              }
          },
          error: function (xhr) {
              console.log(xhr.responseText);
              showToast('Something went wrong. Please try again.', 'error');
          }
      });
  });

  // Reusable toast function
  function showToast(message, type = 'success') {
      Toastify({
          text: message,
          duration: 3000,
          gravity: "top",
          position: "right",
          stopOnFocus: true,
          style: {
              background: type === 'success'
                  ? "linear-gradient(to right, #2b439b, #18cb96)"
                  : "linear-gradient(to right, #ff5f6d, #ffc371)",
          }
      }).showToast();
  }
  </script>


<script>
  $(document).on('submit', '#bkp_contactDemoForm', function (e) {
    e.preventDefault();

    var name = $('#contact_name').val().trim();
    var number = $('#contact_number').val().trim();
    var company = $('#contact_company').val().trim();
    var city = $('#contact_city').val().trim();
    var message = $('#contact_message').val().trim();

    if (!name || !number || !company || !city || !message) {
      alert('Please fill all fields.');
      return;
    }

    // Popup માં જે same WhatsApp number વાપરો છો એ જ અહીં
    var waNumber = "<?= preg_replace('/\D+/', '', $setting['bookdemonumber']); ?>";

    if (waNumber.length === 10) {
      waNumber = '91' + waNumber;
    }

    var text = "Hello, I want to book a Free Demo.%0A%0A"
      + "Name: " + encodeURIComponent(name) + "%0A"
      + "Mobile: " + encodeURIComponent(number) + "%0A"
      + "Company: " + encodeURIComponent(company) + "%0A"
      + "City: " + encodeURIComponent(city) + "%0A"
      + "Message: " + encodeURIComponent(message);

    var waUrl = "https://wa.me/" + waNumber + "?text=" + text;

    window.open(waUrl, '_blank');
  });
</script> 