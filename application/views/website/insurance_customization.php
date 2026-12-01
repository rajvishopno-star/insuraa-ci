<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$custom_items = [
    [
        'accent' => 'brand',
        'title'  => 'Custom Reports',
        'desc'   => 'Need specialized reports for specific business lines, sales teams, or financial tracking? We build custom report formats for your business.',
        'icon'   => '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>',
    ],
    [
        'accent' => 'mint',
        'title'  => 'Custom Integrations',
        'desc'   => 'Connect Insuraa with existing tools, accounting systems, third-party platforms, custom WhatsApp APIs, or external databases.',
        'icon'   => '<path d="M12 22v-5"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/>',
    ],
    [
        'accent' => 'violet',
        'title'  => 'Custom Modules',
        'desc'   => 'Require a specialized module specific to your insurance niche? We construct dedicated modules built to your exact specifications.',
        'icon'   => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
    ],
    [
        'accent' => 'amber',
        'title'  => 'Mobile App Features',
        'desc'   => 'Custom agent mobile app features including branded interfaces, specialized field tools, and tailored agent workflows.',
        'icon'   => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
    ],
    [
        'accent' => 'mint',
        'title'  => 'Communication Automation',
        'desc'   => 'Custom message templates, multi-channel alert sequences, and automated reminders configured for your customer communication flow.',
        'icon'   => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
    ],
    [
        'accent' => 'brand',
        'title'  => 'Role & Permission Structures',
        'desc'   => 'Configure complex staff, manager, agent, and branch permission levels aligned with your organizational hierarchy.',
        'icon'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    ],
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* Customization Configurator Workbench Mockup */
  .ins-cu-stage {
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--fp-sand-line);
    background: linear-gradient(180deg, var(--fp-sand) 0%, #efede6 100%);
    box-shadow: 0 26px 56px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-cu-win {
    padding: 20px;
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
  }

  .ins-cu-win-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--fp-line-soft);
  }

  .ins-cu-win-head strong {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-cu-toggles {
    margin-top: 14px;
    display: grid;
    gap: 9px;
  }

  .ins-cu-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 14px;
    border-radius: 14px;
    border: 1px solid var(--fp-line-soft);
    background-color: #fafbfc;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease;
  }

  .ins-cu-row.is-on {
    border-color: var(--fp-brand-100);
    background-color: #ffffff;
  }

  .ins-cu-row-info strong {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-cu-row-info small {
    display: block;
    font-size: 11.5px;
    color: var(--fp-muted);
  }

  .ins-cu-switch {
    width: 38px;
    height: 22px;
    border-radius: 999px;
    background-color: #cbd5e1;
    padding: 3px;
    flex: none;
    transition: background-color 0.2s ease;
  }

  .ins-cu-switch i {
    display: block;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background-color: #ffffff;
    transition: transform 0.2s ease;
  }

  .ins-cu-row.is-on .ins-cu-switch {
    background-color: var(--fp-mint);
  }

  .ins-cu-row.is-on .ins-cu-switch i {
    transform: translateX(16px);
  }

  .ins-cu-win-foot {
    margin-top: 14px;
    padding: 10px 14px;
    border-radius: 12px;
    background-color: var(--fp-brand-50);
    color: var(--fp-brand);
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  /* Band 2: 1 Anchor Workflow Card + 6 Grid Capabilities (Zero Orphan Slot) */
  .ins-cu-bento {
    display: grid;
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 1024px) {
    .ins-cu-bento {
      grid-template-columns: 0.85fr 1.15fr;
      gap: 24px;
    }
  }

  .ins-cu-anchor {
    display: flex;
    flex-direction: column;
    padding: 28px;
    border-radius: 26px;
    background: radial-gradient(65% 70% at 90% 10%, rgba(43, 67, 155, 0.52), transparent 72%), var(--fp-navy);
    color: #ffffff;
  }

  .ins-cu-anchor h3 {
    margin: 18px 0 0;
    font-size: 24px;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.2;
  }

  .ins-cu-anchor p {
    margin: 10px 0 0;
    font-size: 14.5px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-cu-stages {
    margin-top: 22px;
    padding: 16px;
    border-radius: 18px;
    background-color: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    display: grid;
    gap: 9px;
    flex: 1;
  }

  .ins-cu-stage-pill {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.08);
    font-size: 12.5px;
    font-weight: 700;
    color: #ffffff;
  }

  .ins-cu-stage-pill span {
    color: var(--fp-mint);
    font-size: 11px;
  }

  .ins-cu-grid-6 {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-cu-grid-6 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-cu-tile {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-cu-tile:hover {
    transform: translateY(-3px);
    border-color: var(--fp-brand-100);
    box-shadow: var(--fp-shadow);
  }

  .ins-cu-tile h3 {
    margin: 14px 0 0;
    font-size: 17px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-cu-tile p {
    margin: 7px 0 0;
    font-size: 13.5px;
    line-height: 1.58;
    color: var(--fp-muted);
  }

  /* Band 3: Requirements Callout Strip */
  .ins-cu-req {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 32px 26px;
    border-radius: 24px;
    border: 1px solid var(--fp-sand-line);
    background-color: var(--fp-sand);
  }

  @media (min-width: 768px) {
    .ins-cu-req {
      padding: 36px 40px;
    }
  }

  .ins-cu-req-left {
    display: flex;
    align-items: center;
    gap: 18px;
    max-width: 620px;
  }

  .ins-cu-req-left h3 {
    margin: 0;
    font-size: 23px;
    font-weight: 800;
    color: var(--fp-ink);
    line-height: 1.25;
  }

  .ins-cu-req-left h3 b {
    color: var(--fp-brand);
  }

  .ins-cu-req-left p {
    margin: 5px 0 0;
    font-size: 15px;
    color: var(--fp-muted);
  }

  @media (max-width: 575px) {
    .ins-cu-req-left {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: Tailored Architecture & Interactive Config Mockup ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-cu-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow">Customization</p>
          <h1 id="ins-cu-hero-title" class="ins-fp-display ins-fp-hero-title">
            Not Just Ready-Made Software. Built Around <b>Your Business.</b>
          </h1>
          <p class="ins-fp-lead">
            Every insurance agency operates differently. Standard off-the-shelf software often forces you to change your processes to fit the software.
          </p>
          <p class="ins-fp-lead" style="margin-top:12px;">
            With Insuraa, the software adapts to you. We provide custom development and tailored workflows so the platform fits your exact business needs, operational rules, and reporting structures.
          </p>

          <div class="ins-fp-actions">
            <a href="<?php echo base_url('book-demo'); ?>"  class="ins-fp-btn ins-fp-btn--primary">
              <span>Explore Customization</span>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#custom-capabilities" class="ins-fp-btn ins-fp-btn--ghost">See what we customize</a>
          </div>
        </div>

        <div class="ins-cu-stage" aria-hidden="true">
          <div class="ins-cu-win">
            <div class="ins-cu-win-head">
              <strong>Agency Configuration Profile</strong>
              <span class="ins-fp-sample">Sample</span>
            </div>

            <div class="ins-cu-toggles">
              <div class="ins-cu-row is-on" data-cu-toggle>
                <div class="ins-cu-row-info">
                  <strong>Custom Policy Workflows</strong>
                  <small>Multi-step review, endorsement &amp; approval stages</small>
                </div>
                <span class="ins-cu-switch"><i></i></span>
              </div>
              <div class="ins-cu-row is-on" data-cu-toggle>
                <div class="ins-cu-row-info">
                  <strong>Personalized Report Formats</strong>
                  <small>Branch-wise commission &amp; policy registers</small>
                </div>
                <span class="ins-cu-switch"><i></i></span>
              </div>
              <div class="ins-cu-row is-on" data-cu-toggle>
                <div class="ins-cu-row-info">
                  <strong>External API &amp; Accounting Sync</strong>
                  <small>Connect custom WhatsApp APIs &amp; internal tools</small>
                </div>
                <span class="ins-cu-switch"><i></i></span>
              </div>
              <div class="ins-cu-row is-on" data-cu-toggle>
                <div class="ins-cu-row-info">
                  <strong>Branch &amp; Sub-Agent Role Tree</strong>
                  <small>Granular view, edit, and export permissions</small>
                </div>
                <span class="ins-cu-switch"><i></i></span>
              </div>
            </div>

            <div class="ins-cu-win-foot">
              <span>Built on top of Insuraa Core</span>
              <span id="insCuCount">4 / 4 enabled</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. We Can Customize (1 Navy Anchor + 6 Capability Tiles) ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" id="custom-capabilities" aria-labelledby="ins-cu-cap-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">We Can Customize</p>
        <h2 id="ins-cu-cap-title" class="ins-fp-display ins-fp-h2">
          Tailored Solutions for <b>Your Unique Workflow.</b>
        </h2>
        <p class="ins-fp-lead">
          From custom reports to full feature development — we build what your business needs.
        </p>
      </div>

      <div class="ins-cu-bento">
        <article class="ins-cu-anchor">
          <span class="ins-fp-ico" style="background:rgba(24,203,150,0.2);color:#18cb96;" aria-hidden="true">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5l-5.5 5.5M12 11.5l5.5 5.5"/>
            </svg>
          </span>
          <h3>Custom Workflows</h3>
          <p>
            Modify policy creation, approval stages, status movement, and endorsement processes to match how your office operates.
          </p>

          <div class="ins-cu-stages" aria-hidden="true">
            <div class="ins-cu-stage-pill"><b>01 · Policy Intake</b><span>Tailored fields</span></div>
            <div class="ins-cu-stage-pill"><b>02 · Verification Stage</b><span>Approval rule</span></div>
            <div class="ins-cu-stage-pill"><b>03 · Endorsement Flow</b><span>Status tracking</span></div>
            <div class="ins-cu-stage-pill"><b>04 · Branch &amp; Alert Sync</b><span>Automated</span></div>
          </div>
        </article>

        <div class="ins-cu-grid-6">
          <?php foreach ($custom_items as $item): ?>
            <article class="ins-cu-tile">
              <span class="ins-fp-ico ins-fp-ico--<?php echo $h($item['accent']); ?>" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $item['icon']; ?>
                </svg>
              </span>
              <h3><?php echo $h($item['title']); ?></h3>
              <p><?php echo $h($item['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 3. Requirements Callout Banner ===== -->
  <section class="ins-fp-sec" aria-labelledby="ins-cu-req-title">
    <div class="ins-fp-container">
      <div class="ins-cu-req">
        <div class="ins-cu-req-left">
          <span class="ins-fp-ico ins-fp-ico--brand" style="width:52px;height:52px;" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1"/>
            </svg>
          </span>
          <div>
            <h3 id="ins-cu-req-title">Your Business. Your Workflow. <b>Your Insuraa.</b></h3>
            <p>Tell us what custom features or integrations your agency needs.</p>
          </div>
        </div>

        <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-fp-btn ins-fp-btn--primary">
          <span>Talk About Your Requirements</span>
          <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => base_url('pricing'),
      'cta_sec_label' => 'View Advanced plan',
  ]); ?>
</main>

<script>
  (function () {
    var rows = document.querySelectorAll('[data-cu-toggle]');
    var countEl = document.getElementById('insCuCount');
    if (!rows.length || !countEl) return;

    function refreshCount() {
      var active = document.querySelectorAll('[data-cu-toggle].is-on').length;
      countEl.textContent = active + ' / ' + rows.length + ' enabled';
    }

    rows.forEach(function (row) {
      row.addEventListener('click', function () {
        row.classList.toggle('is-on');
        refreshCount();
      });
    });
  })();
</script>
