<?php i18n_load('feat_agentapp'); /* text: application/language/<language>/feat_agentapp_lang.php */ ?>
<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = lurl('book-demo');
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$top_features = [
    [
        'accent' => 'mint',
        'tag'    => t_raw('feat_agentapp.001'),
        'title'  => t_raw('feat_agentapp.002'),
        'desc'   => t_raw('feat_agentapp.003'),
        'meta'   => t_raw('feat_agentapp.004'),
        'icon'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    ],
    [
        'accent' => 'brand',
        'tag'    => t_raw('feat_agentapp.005'),
        'title'  => t_raw('feat_agentapp.006'),
        'desc'   => t_raw('feat_agentapp.007'),
        'meta'   => t_raw('feat_agentapp.008'),
        'icon'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    ],
];

$mid_features = [
    [
        'accent' => 'violet',
        'title'  => t_raw('feat_agentapp.009'),
        'desc'   => t_raw('feat_agentapp.010'),
        'pill'   => t_raw('feat_agentapp.011'),
        'icon'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    ],
    [
        'accent' => 'rose',
        'title'  => t_raw('feat_agentapp.012'),
        'desc'   => t_raw('feat_agentapp.013'),
        'pill'   => t_raw('feat_agentapp.014'),
        'icon'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1"/>',
    ],
    [
        'accent' => 'amber',
        'title'  => t_raw('feat_agentapp.015'),
        'desc'   => t_raw('feat_agentapp.016'),
        'pill'   => t_raw('feat_agentapp.017'),
        'icon'   => '<path d="M6 4h12M6 9h12M9 4c4 0 6 2 6 5s-2 5-6 5H6l8 7"/>',
    ],
];

$bot_features = [
    [
        'accent' => 'mint',
        'title'  => t_raw('feat_agentapp.018'),
        'desc'   => t_raw('feat_agentapp.019'),
        'pill'   => t_raw('feat_agentapp.020'),
        'icon'   => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    ],
    [
        'accent' => 'brand',
        'title'  => t_raw('feat_agentapp.021'),
        'desc'   => t_raw('feat_agentapp.022'),
        'pill'   => t_raw('feat_agentapp.023'),
        'icon'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
    ],
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* Insurance Agent Mobile Business Experience Mockup */
  .ins-ag-stage {
    position: relative;
    display: flex;
    justify-content: center;
    padding: 18px 0;
  }

  .ins-ag-phone {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 332px;
    padding: 10px;
    border-radius: 36px;
    background-color: var(--fp-ink);
    box-shadow: 0 32px 64px -26px rgba(15, 20, 36, 0.42);
  }

  .ins-ag-screen {
    border-radius: 28px;
    background-color: #f8fafc;
    overflow: hidden;
    padding-bottom: 14px;
  }

  .ins-ag-notch {
    width: 90px;
    height: 18px;
    margin: 0 auto;
    border-radius: 0 0 12px 12px;
    background-color: var(--fp-ink);
  }

  .ins-ag-appbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
  }

  .ins-ag-appbar-id {
    display: flex;
    align-items: center;
    gap: 9px;
  }

  .ins-ag-mark {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background-color: var(--fp-brand);
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    display: grid;
    place-items: center;
  }

  .ins-ag-appbar-id strong {
    display: block;
    font-size: 13px;
    color: var(--fp-ink);
    line-height: 1.2;
  }

  .ins-ag-appbar-id small {
    display: block;
    font-size: 10.5px;
    color: var(--fp-muted);
  }

  .ins-ag-body {
    padding: 0 14px;
    display: grid;
    gap: 10px;
  }

  .ins-ag-comm-box {
    padding: 14px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--fp-navy) 0%, var(--fp-brand) 100%);
    color: #ffffff;
  }

  .ins-ag-comm-box small {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.72);
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .ins-ag-comm-box strong {
    display: block;
    margin-top: 3px;
    font-size: 22px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-ag-comm-sub {
    margin-top: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    color: var(--fp-mint);
    font-weight: 700;
  }

  .ins-ag-quick {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 7px;
  }

  .ins-ag-quick div {
    padding: 10px 6px;
    border-radius: 12px;
    background-color: #ffffff;
    border: 1px solid var(--fp-line-soft);
    text-align: center;
  }

  .ins-ag-quick strong {
    display: block;
    font-size: 14px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-ag-quick small {
    display: block;
    font-size: 10px;
    font-weight: 700;
    color: var(--fp-muted);
  }

  .ins-ag-listcard {
    padding: 12px;
    border-radius: 14px;
    background-color: #ffffff;
    border: 1px solid var(--fp-line-soft);
    display: grid;
    gap: 8px;
  }

  .ins-ag-listrow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
  }

  .ins-ag-listrow b {
    color: var(--fp-ink);
  }

  .ins-ag-float {
    display: none;
  }

  @media (min-width: 640px) {
    .ins-ag-float {
      position: absolute;
      z-index: 3;
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 10px 14px;
      border-radius: 14px;
      border: 1px solid var(--fp-sand-line);
      background-color: #ffffff;
      box-shadow: 0 18px 36px -18px rgba(15, 20, 36, 0.28);
      font-size: 12px;
      font-weight: 700;
      color: var(--fp-ink);
    }

    .ins-ag-float--a {
      top: 44px;
      left: 12px;
    }

    .ins-ag-float--b {
      bottom: 48px;
      right: 10px;
    }
  }

  /* 2 + 3 + 2 Zero-Orphan Asymmetric Bento for 7 Agent Features */
  .ins-ag-bento {
    display: grid;
    gap: 18px;
  }

  .ins-ag-row-2 {
    display: grid;
    gap: 18px;
  }

  .ins-ag-row-3 {
    display: grid;
    gap: 18px;
  }

  @media (min-width: 768px) {
    .ins-ag-row-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }

    .ins-ag-row-3 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-ag-card-wide {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    padding: 26px;
    border-radius: 22px;
    border: 1px solid var(--fp-sand-line);
    background-color: var(--fp-sand);
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ag-card-wide:hover,
  .ins-ag-card-mid:hover,
  .ins-ag-card-strip:hover {
    transform: translateY(-3px);
    border-color: var(--fp-brand-100);
    box-shadow: var(--fp-shadow);
  }

  .ins-ag-card-wide h3,
  .ins-ag-card-mid h3,
  .ins-ag-card-strip h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-ag-card-wide p,
  .ins-ag-card-mid p,
  .ins-ag-card-strip p {
    margin: 6px 0 0;
    font-size: 14px;
    line-height: 1.6;
    color: var(--fp-muted);
  }

  .ins-ag-card-meta {
    margin-top: 12px;
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background-color: #ffffff;
    border: 1px solid var(--fp-sand-line);
    font-size: 12px;
    font-weight: 700;
    color: var(--fp-ink-2);
  }

  .ins-ag-card-mid {
    display: flex;
    flex-direction: column;
    padding: 24px;
    border-radius: 22px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ag-card-mid-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
  }

  .ins-ag-card-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 24px;
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ag-strip-left {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
  }

  @media (max-width: 575px) {
    .ins-ag-card-strip {
      flex-direction: column;
      align-items: flex-start;
    }
  }

  /* Field to Office Sync Strip */
  .ins-ag-sync-grid {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 768px) {
    .ins-ag-sync-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-ag-sync-tile {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
  }

  .ins-ag-sync-tile small {
    display: inline-block;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--fp-brand);
    margin-bottom: 6px;
  }

  .ins-ag-sync-tile h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-ag-sync-tile p {
    margin: 6px 0 0;
    font-size: 14px;
    line-height: 1.55;
    color: var(--fp-muted);
    
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: Mobile Agent App Showcase ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-ag-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow"><?php echo t_html('feat_agentapp.024'); ?></p>
          <h1 id="ins-ag-hero-title" class="ins-fp-display ins-fp-hero-title">
            <?php echo t_html('feat_agentapp.025'); ?>
          </h1>
          <p class="ins-fp-lead">
            <?php echo t_html('feat_agentapp.026'); ?>
          </p>

          <div class="ins-fp-actions">
            <a href="<?php echo lurl('book-demo'); ?>"  class="ins-fp-btn ins-fp-btn--primary">
              <?php echo t_html('feat_agentapp.027'); ?>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#agent-features" class="ins-fp-btn ins-fp-btn--ghost"><?php echo t_html('feat_agentapp.028'); ?></a>
          </div>

          <ul class="ins-fp-ticks" aria-label="<?php echo t_html('feat_agentapp.029'); ?>">
            <li><?php echo t_html('feat_agentapp.030'); ?></li>
            <li><?php echo t_html('feat_agentapp.031'); ?></li>
            <li><?php echo t_html('feat_agentapp.032'); ?></li>
          </ul>
        </div>

        <div class="ins-ag-stage" aria-hidden="true">
          <div class="ins-ag-float ins-ag-float--a">
            <span class="ins-fp-tag ins-fp-tag--mint">Field Ready</span>
            <span>Android &amp; iOS Agent App</span>
          </div>

          <div class="ins-ag-phone">
            <div class="ins-ag-screen">
              <div class="ins-ag-notch"></div>
              <div class="ins-ag-appbar">
                <div class="ins-ag-appbar-id">
                  <span class="ins-ag-mark">In</span>
                  <div>
                    <strong>Insuraa Agent</strong>
                    <small>Rakesh · Field Advisor</small>
                  </div>
                </div>
                <span class="ins-fp-sample">Sample</span>
              </div>

              <div class="ins-ag-body">
                <div class="ins-ag-comm-box">
                  <small>My Commission · This Month</small>
                  <strong>₹24,600</strong>
                  <div class="ins-ag-comm-sub">
                    <span>Across 31 active policies</span>
                    <span>Live sync ✓</span>
                  </div>
                </div>

                <div class="ins-ag-quick">
                  <div><strong>142</strong><small>Clients</small></div>
                  <div><strong style="color:var(--fp-rose);">12</strong><small>Due Renewals</small></div>
                  <div><strong style="color:var(--fp-brand);">8</strong><small>Open Leads</small></div>
                </div>

                <div class="ins-ag-listcard">
                  <div class="ins-ag-listrow">
                    <b>P. Mehta · Motor</b>
                    <span class="ins-fp-tag ins-fp-tag--rose">Due 2d</span>
                  </div>
                  <div class="ins-ag-listrow">
                    <b>A. Shah · Health Floater</b>
                    <span class="ins-fp-tag ins-fp-tag--amber">Due 5d</span>
                  </div>
                  <div class="ins-ag-listrow">
                    <b>N. Patel · New Inquiry</b>
                    <span class="ins-fp-tag ins-fp-tag--mint">Lead Follow-up</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="ins-ag-float ins-ag-float--b">
            <span class="ins-fp-tag ins-fp-tag--brand">Synced</span>
            <span>Connected to Agency CRM</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Agent App Features (Asymmetric 2 + 3 + 2 Bento) ===== -->
  <section class="ins-fp-sec" id="agent-features" aria-labelledby="ins-ag-feat-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow"><?php echo t_html('feat_agentapp.033'); ?></p>
        <h2 id="ins-ag-feat-title" class="ins-fp-display ins-fp-h2">
          <?php echo t_html('feat_agentapp.034'); ?>
        </h2>
        <p class="ins-fp-lead">
          <?php echo t_html('feat_agentapp.035'); ?>
        </p>
      </div>

      <div class="ins-ag-bento">
        <!-- Row 1: 2 Wide Foundation Cards -->
        <div class="ins-ag-row-2">
          <?php foreach ($top_features as $feat): ?>
            <article class="ins-ag-card-wide">
              <span class="ins-fp-ico ins-fp-ico--<?php echo $h($feat['accent']); ?>" aria-hidden="true">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $feat['icon']; ?>
                </svg>
              </span>
              <div>
                <span class="ins-fp-tag ins-fp-tag--<?php echo $h($feat['accent']); ?>" style="margin-bottom:8px;"><?php echo $h($feat['tag']); ?></span>
                <h3><?php echo $h($feat['title']); ?></h3>
                <p><?php echo $h($feat['desc']); ?></p>
                <span class="ins-ag-card-meta"><?php echo $h($feat['meta']); ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Row 2: 3 Balanced Core Workflow Cards -->
        <div class="ins-ag-row-3">
          <?php foreach ($mid_features as $feat): ?>
            <article class="ins-ag-card-mid">
              <div class="ins-ag-card-mid-top">
                <span class="ins-fp-ico ins-fp-ico--<?php echo $h($feat['accent']); ?>" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <?php echo $feat['icon']; ?>
                  </svg>
                </span>
                <span class="ins-fp-tag ins-fp-tag--<?php echo $h($feat['accent']); ?>"><?php echo $h($feat['pill']); ?></span>
              </div>
              <h3><?php echo $h($feat['title']); ?></h3>
              <p><?php echo $h($feat['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Row 3: 2 Horizontal Split Strips -->
        <div class="ins-ag-row-2">
          <?php foreach ($bot_features as $feat): ?>
            <article class="ins-ag-card-strip">
              <div class="ins-ag-strip-left">
                <span class="ins-fp-ico ins-fp-ico--<?php echo $h($feat['accent']); ?>" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <?php echo $feat['icon']; ?>
                  </svg>
                </span>
                <div>
                  <h3><?php echo $h($feat['title']); ?></h3>
                  <p><?php echo $h($feat['desc']); ?></p>
                </div>
              </div>
              <span class="ins-fp-tag ins-fp-tag--<?php echo $h($feat['accent']); ?>"><?php echo $h($feat['pill']); ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 3. Mobile-to-Agency Sync Overview (Sand Band) ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" aria-labelledby="ins-ag-sync-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow"><?php echo t_html('feat_agentapp.036'); ?></p>
        <h2 id="ins-ag-sync-title" class="ins-fp-display ins-fp-h2">
          <?php echo t_html('feat_agentapp.037'); ?>
        </h2>
      </div>

      <div class="ins-ag-sync-grid">
        <article class="ins-ag-sync-tile">
          <?php echo t_html('feat_agentapp.038'); ?>
          <h3><?php echo t_html('feat_agentapp.039'); ?></h3>
          <p><?php echo t_html('feat_agentapp.040'); ?></p>
        </article>
        <article class="ins-ag-sync-tile">
          <?php echo t_html('feat_agentapp.041'); ?>
          <h3><?php echo t_html('feat_agentapp.042'); ?></h3>
          <p><?php echo t_html('feat_agentapp.043'); ?></p>
        </article>
        <article class="ins-ag-sync-tile">
          <?php echo t_html('feat_agentapp.044'); ?>
          <h3><?php echo t_html('feat_agentapp.045'); ?></h3>
          <p><?php echo t_html('feat_agentapp.046'); ?></p>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => lurl('insurance-reports'),
      'cta_sec_label' => t_raw('feat_agentapp.047'),
  ]); ?>
</main>
