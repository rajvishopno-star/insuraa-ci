<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$general_reports = [
    'Policy Register',
    'Policy History',
    'Vehicle Documents Validity',
    'Upcoming Renewal',
    'Premium Calendar',
    'Client Portfolio',
];

$life_reports = [
    'Life Insurance Report',
    'Upcoming Installments',
];

$business_reports = [
    'Business Summary',
    'New & Renew Business',
    'Commission Report',
    'Agent Commission Report',
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* Data-Driven Agency Analytics & Reports Cockpit */
  .ins-rp-stage {
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--fp-sand-line);
    background: linear-gradient(180deg, var(--fp-sand) 0%, #efede6 100%);
    box-shadow: 0 26px 56px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-rp-win {
    padding: 18px;
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
  }

  .ins-rp-win-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--fp-line-soft);
  }

  .ins-rp-win-head strong {
    font-size: 13.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-rp-kpis {
    margin-top: 12px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
  }

  @media (min-width: 520px) {
    .ins-rp-kpis {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-rp-kpi {
    padding: 9px 10px;
    border-radius: 12px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
  }

  .ins-rp-kpi small {
    display: block;
    font-size: 10px;
    font-weight: 700;
    color: var(--fp-muted);
  }

  .ins-rp-kpi strong {
    display: block;
    margin-top: 2px;
    font-size: 15px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-rp-chart {
    margin-top: 12px;
    padding: 14px;
    border-radius: 14px;
    border: 1px solid var(--fp-line-soft);
    background-color: #fafbfc;
  }

  .ins-rp-chart-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 700;
    color: var(--fp-muted);
    margin-bottom: 10px;
  }

  .ins-rp-bars {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 76px;
  }

  .ins-rp-bar {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    gap: 4px;
  }

  .ins-rp-bar i {
    width: 100%;
    border-radius: 6px 6px 2px 2px;
    background-color: var(--fp-brand-100);
    display: block;
  }

  .ins-rp-bar i.is-brand { background-color: var(--fp-brand); }
  .ins-rp-bar i.is-mint { background-color: var(--fp-mint); }

  .ins-rp-bar small {
    font-size: 9.5px;
    font-weight: 700;
    color: var(--fp-muted);
  }

  .ins-rp-win-foot {
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 10px;
    background-color: var(--fp-brand-50);
    color: var(--fp-brand);
    font-size: 11.5px;
    font-weight: 700;
  }

  /* Balanced Asymmetric Reports Architecture (6 Left vs 2+4 Right) */
  .ins-rp-grid {
    display: grid;
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 900px) {
    .ins-rp-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-rp-right-stack {
    display: grid;
    gap: 20px;
  }

  .ins-rp-card {
    display: flex;
    flex-direction: column;
    padding: 26px;
    border-radius: 24px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
    box-shadow: 0 2px 10px rgba(15, 20, 36, 0.03);
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-rp-card:hover {
    transform: translateY(-3px);
    border-color: var(--fp-brand-100);
    box-shadow: var(--fp-shadow);
  }

  .ins-rp-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--fp-line-soft);
  }

  .ins-rp-card-title-group {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .ins-rp-card-title-group h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-rp-card-title-group small {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--fp-muted);
  }

  .ins-rp-arrow {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid var(--fp-line);
    background-color: #fafbfc;
    color: var(--fp-brand) !important;
    display: grid;
    place-items: center;
    flex: none;
    text-decoration: none !important;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
  }

  .ins-rp-arrow:hover {
    background-color: var(--fp-brand);
    border-color: var(--fp-brand);
    color: #ffffff !important;
    transform: translateX(2px);
  }

  .ins-rp-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 10px;
    flex: 1;
  }

  .ins-rp-list li {
    position: relative;
    padding: 11px 14px 11px 40px;
    border-radius: 13px;
    background-color: #f9fafb;
    border: 1px solid var(--fp-line-soft);
    font-size: 14px;
    font-weight: 700;
    color: var(--fp-ink-2);
  }

  .ins-rp-list li::before {
    content: "";
    position: absolute;
    left: 13px;
    top: 13px;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: var(--fp-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 10px no-repeat;
  }

  .ins-rp-split-2 {
    display: grid;
    gap: 10px;
  }

  @media (min-width: 540px) {
    .ins-rp-split-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  /* Summary Callout Strip */
  .ins-rp-note {
    margin-top: 24px;
    padding: 22px 24px;
    border-radius: 20px;
    border: 1px solid rgba(43, 67, 155, 0.14);
    background-color: #ffffff;
    display: flex;
    align-items: center;
    gap: 18px;
  }

  .ins-rp-note p {
    margin: 0;
    font-size: 15px;
    line-height: 1.65;
    color: var(--fp-ink-2);
  }

  @media (max-width: 575px) {
    .ins-rp-note {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: Analytics Cockpit & Reports Overview ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-rp-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow">Reports</p>
          <h1 id="ins-rp-hero-title" class="ins-fp-display ins-fp-hero-title">
            Powerful Reports for Better Business <b>Decisions.</b>
          </h1>
          <p class="ins-fp-lead">
            Get detailed and easy-to-understand reports to track your policies, customers, renewals, premiums, new business, renewal business and commissions — all in one place.
          </p>

          <div class="ins-fp-actions">
            <a href="<?php echo base_url('book-demo'); ?>"  class="ins-fp-btn ins-fp-btn--primary">
              <span>Explore Reports</span>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#report-categories" class="ins-fp-btn ins-fp-btn--ghost">Browse 3 report groups</a>
          </div>

          <ul class="ins-fp-ticks" aria-label="Reporting highlights">
            <li>Policy registers &amp; validity tracking</li>
            <li>New vs renewal business</li>
            <li>Agency &amp; agent commission reports</li>
          </ul>
        </div>

        <div class="ins-rp-stage" aria-hidden="true">
          <div class="ins-rp-win">
            <div class="ins-rp-win-head">
              <strong>Agency Reporting Summary</strong>
              <span class="ins-fp-sample">Sample</span>
            </div>

            <div class="ins-rp-kpis">
              <div class="ins-rp-kpi"><small>Policies</small><strong>1,316</strong></div>
              <div class="ins-rp-kpi"><small>Renewals Due</small><strong style="color:var(--fp-amber);">57</strong></div>
              <div class="ins-rp-kpi"><small>New vs Renew</small><strong style="color:var(--fp-brand);">31% / 69%</strong></div>
              <div class="ins-rp-kpi"><small>Commission</small><strong style="color:var(--fp-mint-ink);">₹1,12,430</strong></div>
            </div>

            <div class="ins-rp-chart">
              <div class="ins-rp-chart-head">
                <span>Portfolio &amp; Renewal Volume</span>
                <span>Life &amp; General</span>
              </div>
              <div class="ins-rp-bars">
                <div class="ins-rp-bar"><i style="height:48%"></i><small>Life</small></div>
                <div class="ins-rp-bar"><i class="is-brand" style="height:76%"></i><small>Health</small></div>
                <div class="ins-rp-bar"><i class="is-mint" style="height:90%"></i><small>Motor</small></div>
                <div class="ins-rp-bar"><i style="height:36%"></i><small>Fire</small></div>
                <div class="ins-rp-bar"><i class="is-brand" style="height:54%"></i><small>Travel</small></div>
                <div class="ins-rp-bar"><i class="is-mint" style="height:68%"></i><small>Renewal</small></div>
              </div>
            </div>

            <div class="ins-rp-win-foot">
              <span>Agent &amp; agency breakdowns ready</span>
              <span>Exportable CSV / PDF</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Report Categories Grid (Balanced 6 Left + 2 & 4 Right) ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" id="report-categories" aria-labelledby="ins-rp-cat-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">Reporting Suite</p>
        <h2 id="ins-rp-cat-title" class="ins-fp-display ins-fp-h2">
          Structured reports across <b>every agency metric.</b>
        </h2>
        <p class="ins-fp-lead">
          Access operational policy registers, upcoming life installments, and clear business &amp; commission summaries in seconds.
        </p>
      </div>

      <div class="ins-rp-grid">
        <!-- Left Column: General Reports (6 items) -->
        <article class="ins-rp-card">
          <div class="ins-rp-card-head">
            <div class="ins-rp-card-title-group">
              <span class="ins-fp-ico ins-fp-ico--mint" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>
                </svg>
              </span>
              <div>
                <h2>General Reports</h2>
                <small>Policy Registers &amp; Validity Tracking</small>
              </div>
            </div>
            <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-rp-arrow" aria-label="Explore General Reports">
              <?php echo $arrow_svg; ?>
            </a>
          </div>

          <ul class="ins-rp-list">
            <?php foreach ($general_reports as $r): ?>
              <li><?php echo $h($r); ?></li>
            <?php endforeach; ?>
          </ul>
        </article>

        <!-- Right Stacked Column: Life Insurance Reports (2) + Business Reports (4) -->
        <div class="ins-rp-right-stack">
          <article class="ins-rp-card">
            <div class="ins-rp-card-head">
              <div class="ins-rp-card-title-group">
                <span class="ins-fp-ico ins-fp-ico--violet" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                  </svg>
                </span>
                <div>
                  <h2>Life Insurance Reports</h2>
                  <small>Installments &amp; Policy Schedules</small>
                </div>
              </div>
              <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-rp-arrow" aria-label="Explore Life Insurance Reports">
                <?php echo $arrow_svg; ?>
              </a>
            </div>

            <ul class="ins-rp-list ins-rp-split-2">
              <?php foreach ($life_reports as $r): ?>
                <li><?php echo $h($r); ?></li>
              <?php endforeach; ?>
            </ul>
          </article>

          <article class="ins-rp-card">
            <div class="ins-rp-card-head">
              <div class="ins-rp-card-title-group">
                <span class="ins-fp-ico ins-fp-ico--brand" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>
                  </svg>
                </span>
                <div>
                  <h2>Business Reports</h2>
                  <small>Growth &amp; Commission Earnings</small>
                </div>
              </div>
              <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-rp-arrow" aria-label="Explore Business Reports">
                <?php echo $arrow_svg; ?>
              </a>
            </div>

            <ul class="ins-rp-list ins-rp-split-2">
              <?php foreach ($business_reports as $r): ?>
                <li><?php echo $h($r); ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        </div>
      </div>

      <div class="ins-rp-note">
        <span class="ins-fp-ico ins-fp-ico--brand" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>
          </svg>
        </span>
        <p>
          <strong>Insuraa insurance agency reports</strong> help businesses track policies, customers, renewals, premiums, new business, renewal business and commissions from one centralized reporting system.
        </p>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => base_url('insurance-policy-management'),
      'cta_sec_label' => 'Explore policy management',
  ]); ?>
</main>
