<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$life_items = [
    'Policy details',
    'Customer information',
    'Premium information',
    'Policy documents',
    'Installments',
    'Policy history',
];

$general_items = [
    'Health Insurance',
    'Motor Insurance',
    'Fire Insurance',
    'Marine Insurance',
    'Travel Insurance',
    'Other General Insurance policies',
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* Policy Management Workbench & Register Preview */
  .ins-pm-stage {
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--fp-sand-line);
    background: linear-gradient(180deg, var(--fp-sand) 0%, #efede6 100%);
    box-shadow: 0 26px 56px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-pm-win {
    padding: 18px;
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
  }

  .ins-pm-win-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--fp-line-soft);
  }

  .ins-pm-tabs {
    display: inline-flex;
    gap: 5px;
    padding: 4px;
    border-radius: 999px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
  }

  .ins-pm-tab {
    border: none;
    background: transparent;
    padding: 5px 12px;
    border-radius: 999px;
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--fp-muted);
    cursor: pointer;
    transition: background-color 0.18s ease, color 0.18s ease;
  }

  .ins-pm-tab.is-on {
    background-color: var(--fp-brand);
    color: #ffffff;
  }

  .ins-pm-rows {
    margin-top: 12px;
    display: grid;
    gap: 8px;
  }

  .ins-pm-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--fp-line-soft);
    background-color: #fafbfc;
  }

  .ins-pm-row[hidden] {
    display: none;
  }

  .ins-pm-row-main strong {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-pm-row-main small {
    display: block;
    font-size: 11.5px;
    color: var(--fp-muted);
  }

  .ins-pm-row-right {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: flex-end;
  }

  .ins-pm-win-foot {
    margin-top: 12px;
    padding: 9px 12px;
    border-radius: 10px;
    background-color: var(--fp-mint-50);
    color: var(--fp-mint-ink);
    font-size: 11.5px;
    font-weight: 700;
    display: flex;
    justify-content: space-between;
    gap: 8px;
  }

  /* Two-Column Life & General Portfolio Split */
  .ins-pm-split {
    display: grid;
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 900px) {
    .ins-pm-split {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-pm-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border-radius: 26px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
    box-shadow: 0 2px 10px rgba(15, 20, 36, 0.03);
    transition: transform 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
  }

  .ins-pm-card:hover {
    transform: translateY(-4px);
    border-color: var(--fp-brand-100);
    box-shadow: var(--fp-shadow);
  }

  .ins-pm-card-head {
    padding: 24px 26px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    border-bottom: 1px solid var(--fp-line-soft);
  }

  .ins-pm-card-head--life {
    background: linear-gradient(135deg, var(--fp-brand-50) 0%, #ffffff 100%);
  }

  .ins-pm-card-head--gen {
    background: linear-gradient(135deg, var(--fp-mint-50) 0%, #ffffff 100%);
  }

  .ins-pm-card-head-left {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .ins-pm-card-head h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 800;
    color: var(--fp-ink);
    line-height: 1.2;
  }

  .ins-pm-card-head small {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--fp-muted);
  }

  .ins-pm-card-body {
    padding: 24px 26px 26px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .ins-pm-manage-label {
    margin: 0 0 12px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--fp-brand);
  }

  .ins-pm-checklist {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 9px;
    flex: 1;
  }

  @media (min-width: 520px) {
    .ins-pm-checklist {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }
  }

  .ins-pm-checklist li {
    position: relative;
    padding: 10px 12px 10px 36px;
    border-radius: 12px;
    background-color: #f9fafb;
    border: 1px solid var(--fp-line-soft);
    font-size: 13.5px;
    font-weight: 700;
    color: var(--fp-ink-2);
  }

  .ins-pm-checklist li::before {
    content: "";
    position: absolute;
    left: 11px;
    top: 12px;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: var(--fp-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 10px no-repeat;
  }

  .ins-pm-subbar {
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid var(--fp-line-soft);
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .ins-pm-pill {
    padding: 4px 11px;
    border-radius: 999px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
    font-size: 12px;
    font-weight: 700;
    color: var(--fp-ink-2);
  }

  /* 4-Stage Policy Lifecycle Bar */
  .ins-pm-lifecycle {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-pm-lifecycle {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-pm-lifecycle {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
    }
  }

  .ins-pm-stage-card {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
  }

  .ins-pm-stage-num {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    background-color: var(--fp-brand-50);
    color: var(--fp-brand);
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 12px;
  }

  .ins-pm-stage-card h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-pm-stage-card p {
    margin: 7px 0 0;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--fp-muted);
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: Policy Management Overview + Interactive Register ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-pm-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow">Policy Management</p>
          <h1 id="ins-pm-hero-title" class="ins-fp-display ins-fp-hero-title">
            Complete Insurance <b>Policy Management.</b>
          </h1>
          <p class="ins-fp-lead">
            Manage your insurance portfolio from one centralized platform instead of relying on spreadsheets, files and disconnected systems.
          </p>

          <div class="ins-fp-actions">
            <a href="<?php echo base_url('book-demo'); ?>"  class="ins-fp-btn ins-fp-btn--primary">
              <span>Explore Policy Management</span>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#policy-lines" class="ins-fp-btn ins-fp-btn--ghost">View policy lines</a>
          </div>

          <ul class="ins-fp-ticks" aria-label="Policy capabilities">
            <li>Life &amp; General policy lines</li>
            <li>Stored PDFs &amp; installments</li>
            <li>Complete policy history</li>
          </ul>
        </div>

        <div class="ins-pm-stage" aria-hidden="true">
          <div class="ins-pm-win">
            <div class="ins-pm-win-top">
              <div class="ins-pm-tabs">
                <button type="button" class="ins-pm-tab is-on" data-pm-filter="all">All Lines</button>
                <button type="button" class="ins-pm-tab" data-pm-filter="life">Life</button>
                <button type="button" class="ins-pm-tab" data-pm-filter="general">General</button>
              </div>
              <span class="ins-fp-sample">Sample</span>
            </div>

            <div class="ins-pm-rows">
              <div class="ins-pm-row" data-pm-type="general">
                <div class="ins-pm-row-main">
                  <strong>Health · Family Floater (HL-204871)</strong>
                  <small>Aarav &amp; Priya Shah · Annual ₹18,450</small>
                </div>
                <div class="ins-pm-row-right">
                  <span class="ins-fp-tag ins-fp-tag--amber">Due 5d</span>
                  <span class="ins-fp-tag ins-fp-tag--mint">PDF</span>
                </div>
              </div>

              <div class="ins-pm-row" data-pm-type="life">
                <div class="ins-pm-row-main">
                  <strong>Life · Term Protection (LF-918342)</strong>
                  <small>R. Patel · Half-yearly installment · Verified</small>
                </div>
                <div class="ins-pm-row-right">
                  <span class="ins-fp-tag ins-fp-tag--brand">Life</span>
                  <span class="ins-fp-tag ins-fp-tag--mint">PDF</span>
                </div>
              </div>

              <div class="ins-pm-row" data-pm-type="general">
                <div class="ins-pm-row-main">
                  <strong>Motor · Comprehensive (MT-882410)</strong>
                  <small>P. Mehta · Renewed · History synced</small>
                </div>
                <div class="ins-pm-row-right">
                  <span class="ins-fp-tag ins-fp-tag--mint">Active</span>
                </div>
              </div>

              <div class="ins-pm-row" data-pm-type="general">
                <div class="ins-pm-row-main">
                  <strong>Fire &amp; Marine Cargo (FM-309114)</strong>
                  <small>Surat Textiles LLP · Commercial line</small>
                </div>
                <div class="ins-pm-row-right">
                  <span class="ins-fp-tag ins-fp-tag--violet">General</span>
                </div>
              </div>
            </div>

            <div class="ins-pm-win-foot">
              <span>Documents, installments &amp; renewals linked</span>
              <span>Centralized vault</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Life Insurance vs General Insurance Portfolio Split ===== -->
  <section class="ins-fp-sec" id="policy-lines" aria-labelledby="ins-pm-lines-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">Supported Portfolio</p>
        <h2 id="ins-pm-lines-title" class="ins-fp-display ins-fp-h2">
          Life and General policies <b>organized together.</b>
        </h2>
        <p class="ins-fp-lead">
          Track every policy line, customer record, installment mode, and attached PDF inside one clean policy register.
        </p>
      </div>

      <div class="ins-pm-split">
        <!-- Life Insurance Card -->
        <article class="ins-pm-card">
          <div class="ins-pm-card-head ins-pm-card-head--life">
            <div class="ins-pm-card-head-left">
              <span class="ins-fp-ico ins-fp-ico--brand" aria-hidden="true">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
              </span>
              <div>
                <h2>Life Insurance</h2>
                <small>Term, Endowment &amp; Long-Term Plans</small>
              </div>
            </div>
            <span class="ins-fp-tag ins-fp-tag--brand">6 Modules</span>
          </div>

          <div class="ins-pm-card-body">
            <p class="ins-pm-manage-label">Manage:</p>
            <ul class="ins-pm-checklist">
              <?php foreach ($life_items as $li): ?>
                <li><?php echo $h($li); ?></li>
              <?php endforeach; ?>
            </ul>

            <div class="ins-pm-subbar">
              <span class="ins-pm-pill">Installment Schedules</span>
              <span class="ins-pm-pill">Policy PDF Vault</span>
              <span class="ins-pm-pill">Renewal Tracking</span>
            </div>
          </div>
        </article>

        <!-- General Insurance Card -->
        <article class="ins-pm-card">
          <div class="ins-pm-card-head ins-pm-card-head--gen">
            <div class="ins-pm-card-head-left">
              <span class="ins-fp-ico ins-fp-ico--mint" aria-hidden="true">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
                </svg>
              </span>
              <div>
                <h2>General Insurance</h2>
                <small>Personal &amp; Commercial Coverage Lines</small>
              </div>
            </div>
            <span class="ins-fp-tag ins-fp-tag--mint">All Lines</span>
          </div>

          <div class="ins-pm-card-body">
            <p class="ins-pm-manage-label">Manage:</p>
            <ul class="ins-pm-checklist">
              <?php foreach ($general_items as $gi): ?>
                <li><?php echo $h($gi); ?></li>
              <?php endforeach; ?>
            </ul>

            <div class="ins-pm-subbar">
              <span class="ins-pm-pill">Annual Renewals</span>
              <span class="ins-pm-pill">Vehicle Docs Validity</span>
              <span class="ins-pm-pill">Endorsements</span>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== 3. 4-Stage Policy Lifecycle Bar ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" aria-labelledby="ins-pm-life-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">End-to-End Flow</p>
        <h2 id="ins-pm-life-title" class="ins-fp-display ins-fp-h2">
          Connected from upload <b>through renewal.</b>
        </h2>
      </div>

      <div class="ins-pm-lifecycle">
        <article class="ins-pm-stage-card">
          <span class="ins-pm-stage-num">01 · Capture</span>
          <h3>AI PDF Upload</h3>
          <p>Upload any insurer policy PDF or image to populate core policy details cleanly without manual re-entry.</p>
        </article>
        <article class="ins-pm-stage-card">
          <span class="ins-pm-stage-num">02 · Organize</span>
          <h3>Vault &amp; Client Link</h3>
          <p>Tie every policy directly to its policyholder profile with stored policy PDFs, receipts, and KYC copies.</p>
        </article>
        <article class="ins-pm-stage-card">
          <span class="ins-pm-stage-num">03 · Track</span>
          <h3>Installments &amp; Buckets</h3>
          <p>Stay ahead of due dates using 0–7, 8–15, and 16+ day renewal buckets and installment alerts.</p>
        </article>
        <article class="ins-pm-stage-card">
          <span class="ins-pm-stage-num">04 · Audit</span>
          <h3>Full Policy History</h3>
          <p>Review prior renewals, insurer changes, commission logs, and policy registers anytime from one dashboard.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => base_url('ai-policy-extraction'),
      'cta_sec_label' => 'Explore AI policy extraction',
  ]); ?>
</main>

<script>
  (function () {
    var tabs = document.querySelectorAll('[data-pm-filter]');
    var rows = document.querySelectorAll('[data-pm-type]');
    if (!tabs.length || !rows.length) return;

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var filter = tab.getAttribute('data-pm-filter');
        tabs.forEach(function (t) { t.classList.toggle('is-on', t === tab); });
        rows.forEach(function (row) {
          var type = row.getAttribute('data-pm-type');
          row.hidden = !(filter === 'all' || type === filter);
        });
      });
    });
  })();
</script>
