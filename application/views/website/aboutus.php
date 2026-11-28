<main>
<style>
.client-area-two {
    padding-top: 50px;
    padding-bottom: 100px;
    border-top: 1px solid #eee;
}
.service-area.section-padding {
    padding-top: 3.75rem;
    padding-bottom: 5.4375rem;
    border-top: 1px solid #eee;
}
.service-area .section-title-center {
    padding-bottom: 0.8125rem;
}

/* Why Insuraa & Who Is Insuraa For Section */
.why-who-section {
  background: #fbfdfc;
  padding: 80px 0 70px;
  border-top: 1px solid #edf2f7;
  border-bottom: 1px solid #edf2f7;
}

.why-who-sec-header {
  margin-bottom: 48px;
}

.why-who-tag {
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 1.5px;
  color: var(--primary-color, #2b439b);
  text-transform: uppercase;
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
}

.why-who-tag::before,
.why-who-tag::after {
  content: "";
  display: inline-block;
  width: 24px;
  height: 2px;
  background: var(--secondary-color, #18cb96);
  border-radius: 2px;
}

.why-who-title {
  font-size: 34px;
  font-weight: 800;
  color: #111827;
  margin-bottom: 14px;
  line-height: 1.3;
}

.why-who-desc {
  font-size: 16px;
  color: #64748b;
  max-width: 680px;
  margin: 0 auto;
  line-height: 1.6;
}

.why-who-card {
  background: #ffffff;
  border: 1px solid #edf2f7;
  border-radius: 22px;
  padding: 38px 32px 30px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
  transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
  display: flex;
  flex-direction: column;
  height: 100%;
  position: relative;
}

.why-who-card:hover {
  transform: translateY(-6px);
  border-color: var(--secondary-color, #18cb96);
  box-shadow: 0 16px 36px var(--primary-soft, rgba(43, 67, 155, 0.12));
}

.card-pill {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: 50px;
  display: inline-block;
}

.card-pill.green {
  background: var(--secondary-light, #e8fbf5);
  color: var(--secondary-text, #0f8f69);
}

.card-pill.blue {
  background: var(--primary-light, #eef2fb);
  color: var(--primary-color, #2b439b);
}

.card-icon-wrap {
  width: 52px;
  height: 52px;
  border-radius: 16px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  transition: all 0.3s ease;
}

.card-icon-wrap.green {
  background: var(--secondary-light, #e8fbf5);
  color: var(--secondary-text, #0f8f69);
}

.card-icon-wrap.blue {
  background: var(--primary-light, #eef2fb);
  color: var(--primary-color, #2b439b);
}

.why-who-card:hover .card-icon-wrap.green {
  background: var(--secondary-color, #18cb96);
  color: #ffffff;
  transform: scale(1.08);
}

.why-who-card:hover .card-icon-wrap.blue {
  background: var(--primary-color, #2b439b);
  color: #ffffff;
  transform: scale(1.08);
}

.why-who-card h3.card-title {
  font-size: 22px;
  font-weight: 800;
  color: #0f172a;
  letter-spacing: 0.5px;
  margin-top: 10px;
  margin-bottom: 6px;
}

.why-who-card p.card-subtitle {
  font-size: 14px;
  font-weight: 600;
  color: var(--primary-color, #2b439b);
  margin-bottom: 14px;
}

.why-who-card p.card-lead-text {
  font-size: 14.5px;
  color: #4b5563;
  line-height: 1.65;
  margin-bottom: 22px;
}

.why-who-features {
  margin-bottom: 8px;
}

.feature-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 14px;
}

.feature-item:last-child {
  margin-bottom: 10px;
}

.feature-check {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: var(--secondary-light, #e8fbf5);
  color: var(--secondary-text, #0f8f69);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  font-weight: 700;
  flex-shrink: 0;
  margin-top: 2px;
}

.feature-check.blue {
  background: var(--primary-light, #eef2fb);
  color: var(--primary-color, #2b439b);
}

.feature-text {
  font-size: 14px;
  line-height: 1.55;
  color: #334155;
}

.feature-text strong {
  color: #0f172a;
  font-weight: 600;
  margin-right: 4px;
}

.why-who-expandable {
  border-top: 1px dashed #e2e8f0;
  padding-top: 18px;
  margin-top: 8px;
}

.why-who-card-footer {
  border-top: 1px solid #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: flex-end;
}

.card-inline-readmore {
  font-size: 13.5px;
  font-weight: 700;
  color: var(--primary-color, #2b439b);
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.25s ease;
  cursor: pointer;
}

.card-inline-readmore:hover {
  color: var(--secondary-text, #0f8f69);
  gap: 10px;
}

.why-who-readmore-btn {
  background: var(--primary-color, #2b439b);
  color: #ffffff;
  padding: 13px 40px;
  font-size: 15px;
  font-weight: 700;
  border-radius: 50px;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  box-shadow: 0 6px 20px rgba(19, 206, 150, 0.25);
  transition: all 0.3s ease;
}

.why-who-readmore-btn:hover {
  background: #0eb583;
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(19, 206, 150, 0.38);
  color: #ffffff;
}

.why-who-readmore-btn i {
  font-size: 13px;
  transition: transform 0.3s ease;
}

@media (max-width: 991px) {
  .why-who-section {
    padding: 60px 0 50px;
  }
  .why-who-title {
    font-size: 26px;
  }
  .why-who-card {
    padding: 28px 20px;
  }
}
</style>

<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">About Us</h1>
    </div>
  </div>
</div>
</section>

<!-- Counter Area -->
<section class="counter-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="text-red font-semi-bold">Launched in January</span>
        <h2 class="counter">2025</h2>
        <span class="text-black">Remote from day one</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">Our product powers</span>
        <div class="counter-number">
          <h2 class="counter">15</h2>
          <span>+</span>
        </div>
        <span class="text-black">Customer-facing teams</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">We serve customers in</span>
        <div class="counter-number">
          <h2 class="counter">300</h2>
          <span>+</span>
        </div>
        <span class="text-black">Happy agents</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">Daily User</span>
        <div class="counter-number">
          <h2 class="counter">1000</h2>
          <span>+</span>
        </div>
        <span class="text-black">Visited our site</span>
      </div>
    </div>
  </div>
</div>
</section>
<!-- Counter Area -->

<!-- Why Insuraa & Who Is Insuraa For Section -->
<section class="why-who-section section-padding">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="why-who-sec-header text-center">
          <span class="why-who-tag">Discover Insuraa</span>
          <h2 class="why-who-title">Empowering Insurance & Financial Leaders</h2>
          <p class="why-who-desc">Built to simplify operations, automate renewals, and accelerate business growth across India.</p>
        </div>
      </div>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Card 1: WHY INSURAA -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="why-who-card">
          <div class="why-who-card-top">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="card-pill green">WHY CHOOSE US</span>
              <div class="card-icon-wrap green">
                <i class="fas fa-shield-alt"></i>
              </div>
            </div>
            <h3 class="card-title">WHY INSURAA</h3>
            <p class="card-subtitle">Smarter insurance management engineered for high-growth advisors and agencies.</p>
            <p class="card-lead-text">
              Insuraa is India’s next-generation, cloud-based platform built to eliminate manual paperwork, scattered Excel sheets, and missed renewal commissions. It centralizes your entire insurance & investment business into one unified, intelligent workspace.
            </p>
          </div>

       

          <div class="why-who-card-footer mt-auto pt-3">
            <a href="<?php echo base_url('why-insuraa'); ?>" class="card-inline-readmore">
              <span class="inline-text">Read More</span> <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 2: WHO IS INSURAA FOR? -->
      <div class="col-lg-6">
        <div class="why-who-card">
          <div class="why-who-card-top">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="card-pill blue">TARGET AUDIENCE</span>
              <div class="card-icon-wrap blue">
                <i class="fas fa-users"></i>
              </div>
            </div>
            <h3 class="card-title">WHO IS INSURAA FOR?</h3>
            <p class="card-subtitle">Tailored for insurance and financial professionals of every scale.</p>
            <p class="card-lead-text">
              Whether you are an independent advisor managing a growing book of clients or an established insurance brokerage with a nationwide sub-agent network, Insuraa is engineered to adapt, scale, and accelerate your business efficiency.
            </p>
          </div>


          <div class="why-who-card-footer mt-auto pt-3">
            <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="card-inline-readmore">
              <span class="inline-text">Read More</span> <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Read More Button Below -->
    
  </div>
</section>

<!-- Our Story Area -->
<section id="our-story" class="our-story-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-12">
      <h2 class="mt-n4">Our Story</h2>
    </div>
    <div class="col-lg-6">
      <div class="our-story">
        <p>
          Insuraa was born from the vision of Bhavik & Ravi, founders of Digitalks Techno LLP, who recognized the need for an all-in-one solution to manage Insurance, Investment and CRM operations. Their journey began with a simple idea: to build an innovative insurance software that simplifies and automates financial management.
        </p>
        <p>
          Before bringing Insuraa to life, extensive market research was conducted to understand the challenges faced by insurance agents and financial professionals. Through deep analysis, they identified the gaps in existing solutions and set out to develop a platform that addresses these needs effectively.
        </p>
        <p>
          Engaging with industry leaders, including members of PA & BNI, Bhavik & Ravi gathered insights and feedback that helped shape Insuraa into a comprehensive and user-friendly platform. Today, Insuraa stands as a trusted software empowering agents and businesses across India to streamline their operations and maximize efficiency.
        </p>

      </div>
    </div>
    <div class="col-lg-6">
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Started Digitalks Techno LLP</h5>
                <span>Jan 2019</span>
            </div>
            <p>Bhavik & Ravi founded <a href="https://digitalkstechno.com/" target="_blank">Digitalks Techno LLP</a> with a vision to provide cutting-edge software solutions, laying the foundation for innovation in the tech industry.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Launched Dcard</h5>
                <span>Jun 2020</span>
            </div>
            <p>Digitalks introduced <a href="https://dcard.live/" target="_blank">Dcard.live</a>, a digital business card solution aimed at revolutionizing the way professionals share their contact information and network efficiently.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Achieved 500+ <br>Software</h5>
                <span>Apr 2023</span>
            </div>
            <p>Successfully developed and delivered over 500+ software and apps, serving 1000+ satisfied clients across various industries.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Launched Insuraa</h5>
                <span>Jan 2025</span>
            </div>
            <p>With deep market research and industry insights, Digitalks introduced Insuraa, an advanced platform for Insurance, Investment and CRM management.</p>
        </div>

    </div>
  </div>
</div>
</section>
<!-- Our Story Area -->

<!-- Service Area -->
<section class="service-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="section-title-center">
        <h2 class="mt-n3 mt-md-n4">Our Mission & Vision</h2>
      </div>
    </div>
    
    <div class="col-sm-6 col-lg-6">
      <div class="service-item">
        <img class="service-icon" src="<?php echo base_url('assets/website/imgs/');?>Insuraa design-08.png" alt="Insuraa Mission Icon" />
        <h4 class="service-title">Our Mission</h4>
        <p class="font-small">
          Our mission is to empower insurance agents and financial professionals with cutting-edge technology, 
          enabling them to manage policies, investments, and client relationships effortlessly. We strive to 
          simplify operations, enhance efficiency, and drive growth for businesses across India.
        </p>
      </div>
    </div>
    
    <div class="col-sm-6 col-lg-6">
      <div class="service-item">
        <img class="service-icon" src="<?php echo base_url('assets/website/imgs/');?>Insuraa design-09.png" alt="Insuraa Vision Icon" />
        <h4 class="service-title">Our Vision</h4>
        <p class="font-small">
          Our vision is to become India's leading insurance and financial management software, revolutionizing the 
          way professionals handle their businesses. We aim to build a seamless, AI-powered ecosystem that fosters 
          trust, transparency, and long-term success for our users.
        </p>
      </div>
    </div>

    
  </div>
</div>
</section>
<!-- Service Area -->


<!-- Client Area -->
<section class="client-area client-area-two">
<div class="container">
  <div class="client-wrapper">
    <div class="row">
      <div class="col-12">
        <div class="section-title-center">
          <h2 class="font-bold mt-n3 mt-md-n4">Our Clients</h2>
        </div>
        <div class="client-text">
          <h4 class="mt-n3"><span>50+ Businesses</span> Rely on Insuraa to manage their <span>insurance operations</span> seamlessly</h4>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/11.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/2.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/3.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/4.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/5.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/6.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/7.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/8.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/9.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/10.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/19.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/12.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/13.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/14.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/15.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/16.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/17.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/18.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/19.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/25.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/20.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/21.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/22.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/23.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/24.png');?>" alt="Brand Image" />
        </div>
      </div>
      
    </div>
    <div class="client-meta">
      <ul class="client-review-icon">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
      <div class="client-review-number"><span>4.9</span> Stars</div>
      <div class="client-review"><span>100+</span> Reviews</div>
    </div>
  </div>
</div>
</section>
<!-- Client Area -->

<script>
function toggleWhyWho() {
  var expandables = document.querySelectorAll('.why-who-expandable');
  var btn = document.getElementById('btnWhyWhoToggle');
  var inlineLinks = document.querySelectorAll('.card-inline-readmore .inline-text');
  var inlineIcons = document.querySelectorAll('.card-inline-readmore i');
  
  var isExpanded = false;
  expandables.forEach(function(el) {
    if (el.style.display !== 'none' && el.style.display !== '') {
      isExpanded = true;
    }
  });

  if (isExpanded) {
    expandables.forEach(function(el) {
      if (window.jQuery) {
        $(el).slideUp(350);
      } else {
        el.style.display = 'none';
      }
    });
    if (btn) {
      btn.innerHTML = '<span class="btn-text">Read More</span> <i class="fas fa-chevron-down"></i>';
    }
    inlineLinks.forEach(function(el) { el.textContent = 'Read More'; });
    inlineIcons.forEach(function(el) { el.className = 'fas fa-arrow-right'; });
  } else {
    expandables.forEach(function(el) {
      if (window.jQuery) {
        $(el).slideDown(350);
      } else {
        el.style.display = 'block';
      }
    });
    if (btn) {
      btn.innerHTML = '<span class="btn-text">Read Less</span> <i class="fas fa-chevron-up"></i>';
    }
    inlineLinks.forEach(function(el) { el.textContent = 'Read Less'; });
    inlineIcons.forEach(function(el) { el.className = 'fas fa-arrow-up'; });
  }
}
</script>
</main>