<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url      = base_url('book-demo');
$customers_url = base_url('happy-clients');
$arrow_svg     = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$app_features = [
    [
        'accent' => 'mint',
        'title'  => 'My Policies',
        'desc'   => 'View all your active and past policies in one place.',
        'screen' => '4 active policies across Health, Motor & Life with instant policy summary.',
        'icon'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    ],
    [
        'accent' => 'violet',
        'title'  => 'Documents',
        'desc'   => 'Access your policy documents, receipts and more.',
        'screen' => 'Download verified policy PDFs and premium payment receipts 24/7.',
        'icon'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
    ],
    [
        'accent' => 'brand',
        'title'  => 'Renewals',
        'desc'   => 'Track upcoming renewals and never miss a date.',
        'screen' => 'See upcoming renewal dates and due premiums clearly on one calendar.',
        'icon'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    ],
    [
        'accent' => 'amber',
        'title'  => 'Notifications',
        'desc'   => 'Get the latest updates and important alerts.',
        'screen' => 'Receive instant renewal reminders and policy endorsement alerts.',
        'icon'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
    ],
    [
        'accent' => 'rose',
        'title'  => 'Support',
        'desc'   => 'Contact your agency for quick help.',
        'screen' => 'One-tap call or message straight to your trusted insurance advisor.',
        'icon'   => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
    ],
    [
        'accent' => 'mint',
        'title'  => 'Customer Information',
        'desc'   => 'View and manage your personal details.',
        'screen' => 'Review contact info, family members, and nominee records securely.',
        'icon'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    ],
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* Customer Mobile App Mockup & Interactive Walkthrough */
  .ins-ca-tagline {
    margin: 18px 0 0;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 14px;
    border-radius: 12px;
    background-color: var(--fp-mint-50);
    color: var(--fp-mint-ink);
    font-size: 14px;
    font-weight: 800;
  }

  .ins-ca-stage {
    position: relative;
    display: flex;
    justify-content: center;
    padding: 16px 0;
  }

  .ins-ca-phone {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 332px;
    padding: 10px;
    border-radius: 36px;
    background-color: var(--fp-ink);
    box-shadow: 0 32px 64px -26px rgba(15, 20, 36, 0.42);
  }

  .ins-ca-screen {
    border-radius: 28px;
    background-color: #ffffff;
    overflow: hidden;
    padding-bottom: 16px;
  }

  .ins-ca-notch {
    width: 90px;
    height: 18px;
    margin: 0 auto;
    border-radius: 0 0 12px 12px;
    background-color: var(--fp-ink);
  }

  .ins-ca-appbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
  }

  .ins-ca-appbar strong {
    display: block;
    font-size: 13.5px;
    color: var(--fp-ink);
  }

  .ins-ca-appbar small {
    display: block;
    font-size: 11px;
    color: var(--fp-muted);
  }

  .ins-ca-body {
    padding: 0 14px;
    display: grid;
    gap: 10px;
  }

  .ins-ca-card-hero {
    padding: 14px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--fp-brand) 0%, var(--fp-navy) 100%);
    color: #ffffff;
  }

  .ins-ca-card-hero small {
    display: block;
    font-size: 10.5px;
    color: rgba(255, 255, 255, 0.74);
    font-weight: 700;
  }

  .ins-ca-card-hero strong {
    display: block;
    margin-top: 3px;
    font-size: 19px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-ca-actions-mini {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 7px;
  }

  .ins-ca-actions-mini div {
    padding: 9px 6px;
    border-radius: 11px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--fp-ink);
  }

  .ins-ca-pols {
    display: grid;
    gap: 7px;
  }

  .ins-ca-pol {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 11px;
    border-radius: 11px;
    border: 1px solid var(--fp-line-soft);
    background-color: #fafbfc;
    font-size: 11.5px;
  }

  .ins-ca-pol b {
    color: var(--fp-ink);
  }

  .ins-ca-float {
    display: none;
  }

  @media (min-width: 640px) {
    .ins-ca-float {
      position: absolute;
      z-index: 3;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 14px;
      border-radius: 14px;
      border: 1px solid var(--fp-sand-line);
      background-color: #ffffff;
      box-shadow: 0 18px 36px -18px rgba(15, 20, 36, 0.28);
      font-size: 12px;
      font-weight: 700;
      color: var(--fp-ink);
    }

    .ins-ca-float--a {
      top: 46px;
      left: 8px;
    }

    .ins-ca-float--b {
      bottom: 42px;
      right: 8px;
    }
  }

  /* Interactive Possible Features Showcase */
  .ins-ca-showcase {
    display: grid;
    gap: 24px;
    align-items: start;
  }

  @media (min-width: 960px) {
    .ins-ca-showcase {
      grid-template-columns: 0.78fr 1.22fr;
      gap: 32px;
    }
  }

  .ins-ca-screen-panel {
    padding: 24px;
    border-radius: 26px;
    background: radial-gradient(65% 70% at 95% 5%, rgba(43, 67, 155, 0.52), transparent 72%), var(--fp-navy);
    color: #ffffff;
    box-shadow: 0 24px 52px -28px rgba(11, 18, 64, 0.45);
  }

  @media (min-width: 960px) {
    .ins-ca-screen-panel {
      position: sticky;
      top: 110px;
    }
  }

  .ins-ca-sp-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  }

  .ins-ca-sp-top strong {
    font-size: 15px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-ca-sp-box {
    margin-top: 16px;
    padding: 18px;
    border-radius: 16px;
    background-color: #ffffff;
    color: var(--fp-ink);
  }

  .ins-ca-sp-box strong {
    display: block;
    font-size: 16px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-ca-sp-box p {
    margin: 6px 0 0;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--fp-muted);
  }

  .ins-ca-grid-6 {
    display: grid;
    gap: 14px;
  }

  @media (min-width: 640px) {
    .ins-ca-grid-6 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }
  }

  .ins-ca-feat {
    width: 100%;
    text-align: left;
    padding: 20px;
    border-radius: 20px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
    font-family: inherit;
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-ca-feat:hover {
    transform: translateY(-2px);
    border-color: var(--fp-brand-100);
  }

  .ins-ca-feat.is-active {
    border-color: var(--fp-brand);
    box-shadow: var(--fp-shadow);
  }

  .ins-ca-feat h3 {
    margin: 14px 0 0;
    font-size: 17px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-ca-feat p {
    margin: 6px 0 0;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--fp-muted);
  }

  /* Pocket Highlight Banner */
  .ins-ca-pocket {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 30px 26px;
    border-radius: 24px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
  }

  @media (min-width: 768px) {
    .ins-ca-pocket {
      padding: 34px 40px;
    }
  }

  .ins-ca-pocket-left {
    display: flex;
    align-items: center;
    gap: 18px;
  }

  .ins-ca-pocket h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: var(--fp-ink);
    line-height: 1.25;
  }

  .ins-ca-pocket h2 span {
    color: var(--fp-brand);
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: Customer Mobile App Preview ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-ca-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow">Customer App</p>
          <h1 id="ins-ca-hero-title" class="ins-fp-display ins-fp-hero-title">
            Give Customers Their Own <b>Insurance App.</b>
          </h1>
          <p class="ins-fp-lead">
            Help customers access their insurance information and stay connected with your agency through a dedicated customer mobile experience.
          </p>

          <div class="ins-ca-tagline">
            <span>Your agency in your customer's pocket.</span>
          </div>

          <div class="ins-fp-actions">
            <a href="<?php echo base_url('book-demo'); ?>"  class="ins-fp-btn ins-fp-btn--primary">
              <span>Explore Customer App</span>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#app-features" class="ins-fp-btn ins-fp-btn--ghost">See app features</a>
          </div>
        </div>

        <div class="ins-ca-stage" aria-hidden="true">
          <div class="ins-ca-float ins-ca-float--a">
            <span class="ins-fp-tag ins-fp-tag--mint">24/7 Access</span>
            <span>Policy PDFs &amp; Receipts</span>
          </div>

          <div class="ins-ca-phone">
            <div class="ins-ca-screen">
              <div class="ins-ca-notch"></div>
              <div class="ins-ca-appbar">
                <div>
                  <strong>Welcome, Aarav Shah</strong>
                  <small>Shah Insurance Advisors</small>
                </div>
                <span class="ins-fp-sample">Sample</span>
              </div>

              <div class="ins-ca-body">
                <div class="ins-ca-card-hero">
                  <small>My Active Portfolio</small>
                  <strong>4 Policies Covered</strong>
                  <div style="margin-top:8px;font-size:11px;color:var(--fp-mint);font-weight:700;">Health · Motor · Life · Travel</div>
                </div>

                <div class="ins-ca-actions-mini">
                  <div>Policy PDFs</div>
                  <div>Renewals</div>
                  <div>Support</div>
                </div>

                <div class="ins-ca-pols">
                  <div class="ins-ca-pol">
                    <b>Health · Family Floater</b>
                    <span class="ins-fp-tag ins-fp-tag--amber">Due 5d</span>
                  </div>
                  <div class="ins-ca-pol">
                    <b>Motor · Car Shield</b>
                    <span class="ins-fp-tag ins-fp-tag--mint">PDF Saved</span>
                  </div>
                  <div class="ins-ca-pol">
                    <b>Life · Term Plan</b>
                    <span class="ins-fp-tag ins-fp-tag--brand">Active</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="ins-ca-float ins-ca-float--b">
            <span class="ins-fp-tag ins-fp-tag--brand">Connected</span>
            <span>Direct Agency Support</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Possible Features Walkthrough + 6 Cards ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" id="app-features" aria-labelledby="ins-ca-feat-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">Possible Features</p>
        <h2 id="ins-ca-feat-title" class="ins-fp-display ins-fp-h2">
          Self-service for policyholders, <b>zero hassle for your team.</b>
        </h2>
        <p class="ins-fp-lead">
          Explore what customers can view and manage directly inside the mobile app.
        </p>
      </div>

      <div class="ins-ca-showcase">
        <div class="ins-ca-screen-panel" aria-live="polite">
          <div class="ins-ca-sp-top">
            <strong>Customer App View</strong>
            <span class="ins-fp-tag ins-fp-tag--mint">Mobile Ready</span>
          </div>
          <div class="ins-ca-sp-box">
            <strong id="caScreenTitle"><?php echo $h($app_features[0]['title']); ?></strong>
            <p id="caScreenDesc"><?php echo $h($app_features[0]['screen']); ?></p>
          </div>
        </div>

        <div class="ins-ca-grid-6" role="tablist" aria-label="Customer app modules">
          <?php foreach ($app_features as $idx => $feat): ?>
            <button type="button"
                    class="ins-ca-feat <?php echo $idx === 0 ? 'is-active' : ''; ?>"
                    data-ca-idx="<?php echo $idx; ?>"
                    aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
              <span class="ins-fp-ico ins-fp-ico--<?php echo $h($feat['accent']); ?>" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $feat['icon']; ?>
                </svg>
              </span>
              <h3><?php echo $h($feat['title']); ?></h3>
              <p><?php echo $h($feat['desc']); ?></p>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 3. Highlight Callout Strip ===== -->
  <section class="ins-fp-sec" aria-labelledby="ins-ca-pocket-title">
    <div class="ins-fp-container">
      <div class="ins-ca-pocket">
        <div class="ins-ca-pocket-left">
          <span class="ins-fp-ico ins-fp-ico--mint" style="width:52px;height:52px;" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>
            </svg>
          </span>
          <h2 id="ins-ca-pocket-title">Your agency in your <span>customer's pocket.</span></h2>
        </div>

        <a href="<?php echo $customers_url; ?>" class="ins-fp-btn ins-fp-btn--primary">
          <span>See customer management</span>
          <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => base_url('insurance-agent'),
      'cta_sec_label' => 'Explore Agent App',
  ]); ?>
</main>

<script>
  (function () {
    var data = <?php echo json_encode(array_map(function ($x) {
        return ['title' => $x['title'], 'screen' => $x['screen']];
    }, $app_features)); ?>;
    var btns = document.querySelectorAll('[data-ca-idx]');
    var tEl = document.getElementById('caScreenTitle');
    var dEl = document.getElementById('caScreenDesc');
    if (!btns.length || !tEl) return;

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var idx = parseInt(btn.getAttribute('data-ca-idx'), 10);
        var item = data[idx];
        if (!item) return;
        btns.forEach(function (b) {
          var active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        tEl.textContent = item.title;
        dEl.textContent = item.screen;
      });
    });
  })();
</script>
