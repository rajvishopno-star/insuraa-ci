<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$wa_examples = [
    [
        'id'      => 'renewal',
        'accent'  => 'mint',
        'tag'     => '0–7 & 8–15 Day Buckets',
        'title'   => 'Renewal Reminder',
        'desc'    => 'Notify customers before their policy renewal date.',
        'trigger' => 'Auto-triggered before policy expiry',
        'preview' => 'Hi Aarav, your Health policy (HL-204871) is due for renewal in 5 days. Reply YES or call us to renew seamlessly without losing coverage.',
        'time'    => '09:30 AM · Delivered ✓✓',
        'icon'    => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
    ],
    [
        'id'      => 'birthday',
        'accent'  => 'violet',
        'tag'     => 'Loyalty Automation',
        'title'   => 'Birthday Message',
        'desc'    => 'Send warm birthday wishes to your customers.',
        'trigger' => 'Scheduled from customer date of birth',
        'preview' => 'Happy Birthday, Priya! Wishing you health and happiness ahead. Our team at Shah Insurance Advisors is always just a message away.',
        'time'    => '08:00 AM · Delivered ✓✓',
        'icon'    => '<path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20"/><path d="M7 8v3M12 8v3M17 8v3"/>',
    ],
    [
        'id'      => 'anniversary',
        'accent'  => 'rose',
        'tag'     => 'Client Retention',
        'title'   => 'Anniversary Message',
        'desc'    => 'Celebrate special moments with your customers.',
        'trigger' => 'Scheduled on policy or wedding anniversary',
        'preview' => 'Warm anniversary wishes to you and your family! Thank you for trusting us to protect what matters most to you year after year.',
        'time'    => '09:00 AM · Delivered ✓✓',
        'icon'    => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>',
    ],
    [
        'id'      => 'policy',
        'accent'  => 'brand',
        'tag'     => 'Document Dispatch',
        'title'   => 'Policy Notification',
        'desc'    => 'Share policy updates, documents and important information.',
        'trigger' => 'Triggered when policy or PDF is saved',
        'preview' => 'Your renewed Motor Comprehensive policy copy (MT-882410) is ready! Open the attached PDF or view it anytime in your Insuraa Customer App.',
        'time'    => '11:15 AM · PDF Attached ✓✓',
        'icon'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    ],
    [
        'id'      => 'updates',
        'accent'  => 'amber',
        'tag'     => 'Agency Broadcasts',
        'title'   => 'Customer Updates',
        'desc'    => 'Keep customers informed about new plans, offers and news.',
        'trigger' => 'Targeted agency update via WhatsApp API',
        'preview' => 'Important update: Top-up health coverage options are now available ahead of renewal season. Message us if you would like a family review.',
        'time'    => '04:00 PM · Delivered ✓✓',
        'icon'    => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
    ],
];
?>
<link rel="stylesheet" href="<?php echo base_url('assets/website/css/feature-pages.css?v=' . (@filemtime(FCPATH . 'assets/website/css/feature-pages.css') ?: 1)); ?>" />

<style>
  /* WhatsApp Automation Specific Workbench Styles */
  .ins-wa-stage {
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--fp-sand-line);
    background: linear-gradient(180deg, var(--fp-sand) 0%, #efede6 100%);
    box-shadow: 0 26px 56px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-wa-phone {
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
    overflow: hidden;
  }

  .ins-wa-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 16px;
    background-color: var(--fp-navy);
    color: #ffffff;
  }

  .ins-wa-bar-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .ins-wa-avatar {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: var(--fp-mint);
    color: var(--fp-navy);
    font-size: 13px;
    font-weight: 800;
    display: grid;
    place-items: center;
  }

  .ins-wa-bar-left strong {
    display: block;
    font-size: 13.5px;
    line-height: 1.2;
    color: #ffffff;
  }

  .ins-wa-bar-left small {
    display: block;
    font-size: 11px;
    color: var(--fp-mint);
    font-weight: 700;
  }

  .ins-wa-feed {
    padding: 16px;
    background: radial-gradient(circle at 100% 0%, rgba(24, 203, 150, 0.08), transparent 60%), #faf9f5;
    display: grid;
    gap: 10px;
  }

  .ins-wa-bubble {
    padding: 12px 14px;
    border-radius: 16px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
    box-shadow: 0 2px 8px rgba(15, 20, 36, 0.03);
  }

  .ins-wa-bubble--accent {
    border-left: 3px solid var(--fp-mint);
  }

  .ins-wa-bubble-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 5px;
  }

  .ins-wa-bubble-head b {
    font-size: 12px;
    color: var(--fp-ink);
  }

  .ins-wa-bubble p {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--fp-ink-2);
  }

  .ins-wa-bubble-meta {
    margin-top: 6px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 10.5px;
    font-weight: 700;
    color: var(--fp-mint-ink);
  }

  .ins-wa-foot-bar {
    padding: 10px 16px;
    border-top: 1px solid var(--fp-line-soft);
    background-color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--fp-ink-2);
  }

  /* Interactive 5-Example Communication Workbench */
  .ins-wa-workbench {
    display: grid;
    gap: 24px;
    align-items: start;
  }

  @media (min-width: 960px) {
    .ins-wa-workbench {
      grid-template-columns: 1.08fr 0.92fr;
      gap: 32px;
    }
  }

  .ins-wa-list {
    display: grid;
    gap: 10px;
  }

  .ins-wa-item {
    width: 100%;
    text-align: left;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 15px 18px;
    border-radius: 18px;
    border: 1px solid var(--fp-sand-line);
    background-color: #ffffff;
    cursor: pointer;
    font-family: inherit;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
  }

  .ins-wa-item:hover {
    border-color: var(--fp-brand-100);
    transform: translateX(3px);
  }

  .ins-wa-item.is-active {
    border-color: var(--fp-brand);
    box-shadow: var(--fp-shadow);
    background-color: #ffffff;
  }

  .ins-wa-item-text {
    min-width: 0;
    flex: 1;
  }

  .ins-wa-item-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .ins-wa-item-top h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-wa-item-text p {
    margin: 3px 0 0;
    font-size: 13.5px;
    line-height: 1.5;
    color: var(--fp-muted);
  }

  .ins-wa-preview {
    padding: 24px;
    border-radius: 26px;
    background: radial-gradient(65% 70% at 95% 5%, rgba(43, 67, 155, 0.52), transparent 72%), var(--fp-navy);
    color: #ffffff;
    box-shadow: 0 24px 52px -28px rgba(11, 18, 64, 0.45);
  }

  @media (min-width: 960px) {
    .ins-wa-preview {
      position: sticky;
      top: 110px;
    }
  }

  .ins-wa-prev-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  }

  .ins-wa-prev-head strong {
    font-size: 16px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-wa-prev-status {
    padding: 4px 10px;
    border-radius: 999px;
    background-color: rgba(24, 203, 150, 0.18);
    color: var(--fp-mint);
    font-size: 11px;
    font-weight: 800;
  }

  .ins-wa-prev-trigger {
    margin: 14px 0 0;
    font-size: 12.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.72);
  }

  .ins-wa-prev-card {
    margin-top: 14px;
    padding: 18px;
    border-radius: 16px;
    background-color: #ffffff;
    color: var(--fp-ink);
  }

  .ins-wa-prev-card p {
    margin: 0;
    font-size: 14px;
    line-height: 1.6;
    color: var(--fp-ink-2);
  }

  .ins-wa-prev-time {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid var(--fp-line-soft);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--fp-mint-ink);
  }

  /* 3-Column Timing Cadence Band */
  .ins-wa-cadence {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 768px) {
    .ins-wa-cadence {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-wa-step {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid var(--fp-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-wa-step:hover {
    transform: translateY(-3px);
    border-color: var(--fp-brand-100);
    box-shadow: var(--fp-shadow);
  }

  .ins-wa-step-num {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    background-color: var(--fp-brand-50);
    color: var(--fp-brand);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 12px;
  }

  .ins-wa-step h3 {
    margin: 0;
    font-size: 17.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-wa-step p {
    margin: 6px 0 0;
    font-size: 14px;
    line-height: 1.55;
    color: var(--fp-muted);
  }

  .ins-wa-buckets {
    margin-top: 28px;
    padding: 18px 22px;
    border-radius: 18px;
    background-color: var(--fp-sand);
    border: 1px solid var(--fp-sand-line);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .ins-wa-buckets strong {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--fp-ink);
  }

  .ins-wa-bucket-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
</style>

<main id="main-content" class="ins-fp">
  <!-- ===== 1. Hero: WhatsApp Automation + Live Messaging Mockup ===== -->
  <section class="ins-fp-hero" aria-labelledby="ins-wa-hero-title">
    <div class="ins-fp-container">
      <div class="ins-fp-hero-grid">
        <div>
          <p class="ins-fp-eyebrow">WhatsApp Automation</p>
          <h1 id="ins-wa-hero-title" class="ins-fp-display ins-fp-hero-title">
            Turn WhatsApp Into Your Customer Communication <b>Assistant.</b>
          </h1>
          <p class="ins-fp-lead">
            Connect WhatsApp API with Insuraa to automate important customer communications.
          </p>

          <div class="ins-fp-actions">
            <a href="<?php echo base_url('book-demo'); ?>" class="ins-fp-btn ins-fp-btn--primary">
              <span>Explore WhatsApp Automation</span>
              <span class="ins-fp-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#automation-examples" class="ins-fp-btn ins-fp-btn--ghost">See automation examples</a>
          </div>

          <ul class="ins-fp-ticks" aria-label="WhatsApp capabilities">
            <li>Automated renewal alerts</li>
            <li>Birthday &amp; anniversary wishes</li>
            <li>Policy updates &amp; documents</li>
          </ul>
        </div>

        <div class="ins-wa-stage" aria-hidden="true">
          <div class="ins-wa-phone">
            <div class="ins-wa-bar">
              <div class="ins-wa-bar-left">
                <span class="ins-wa-avatar">In</span>
                <div>
                  <strong>Insuraa WhatsApp API</strong>
                  <small>Automated Dispatch · Active</small>
                </div>
              </div>
              <span class="ins-fp-sample">Sample</span>
            </div>

            <div class="ins-wa-feed">
              <div class="ins-wa-bubble ins-wa-bubble--accent">
                <div class="ins-wa-bubble-head">
                  <b>Renewal Reminder · A. Shah</b>
                  <span class="ins-fp-tag ins-fp-tag--amber">Due 0–7d</span>
                </div>
                <p>Hi Aarav, your Health Family Floater (HL-204871) is due in 5 days. Reply to confirm your renewal.</p>
                <div class="ins-wa-bubble-meta">
                  <span>Triggered automatically</span>
                  <span>Delivered ✓✓</span>
                </div>
              </div>

              <div class="ins-wa-bubble">
                <div class="ins-wa-bubble-head">
                  <b>Policy Notification · P. Mehta</b>
                  <span class="ins-fp-tag ins-fp-tag--brand">PDF Shared</span>
                </div>
                <p>Motor_Policy_Schedule.pdf has been saved and shared with your registered WhatsApp number.</p>
                <div class="ins-wa-bubble-meta">
                  <span>Policy document attached</span>
                  <span>Read ✓✓</span>
                </div>
              </div>

              <div class="ins-wa-bubble">
                <div class="ins-wa-bubble-head">
                  <b>Birthday Wishes · K. Desai</b>
                  <span class="ins-fp-tag ins-fp-tag--violet">Loyalty</span>
                </div>
                <p>Wishing you a joyful birthday from Shah Insurance Advisors!</p>
              </div>
            </div>

            <div class="ins-wa-foot-bar">
              <span>Connected via official WhatsApp API</span>
              <span class="ins-fp-tag ins-fp-tag--mint">Auto-sync on</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Interactive 5 Automation Examples Workbench ===== -->
  <section class="ins-fp-sec ins-fp-sec--sand" id="automation-examples" aria-labelledby="ins-wa-ex-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">Automation Examples</p>
        <h2 id="ins-wa-ex-title" class="ins-fp-display ins-fp-h2">
          Automate every key <b>client touchpoint.</b>
        </h2>
        <p class="ins-fp-lead">
          Select any workflow below to preview how Insuraa keeps customers informed automatically via WhatsApp API.
        </p>
      </div>

      <div class="ins-wa-workbench">
        <div class="ins-wa-list" role="tablist" aria-label="WhatsApp automation types">
          <?php foreach ($wa_examples as $idx => $ex): ?>
            <button type="button"
                    class="ins-wa-item <?php echo $idx === 0 ? 'is-active' : ''; ?>"
                    data-wa-idx="<?php echo $idx; ?>"
                    aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
              <span class="ins-fp-ico ins-fp-ico--<?php echo $h($ex['accent']); ?>" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $ex['icon']; ?>
                </svg>
              </span>
              <span class="ins-wa-item-text">
                <span class="ins-wa-item-top">
                  <h3><?php echo $h($ex['title']); ?></h3>
                  <span class="ins-fp-tag ins-fp-tag--<?php echo $h($ex['accent']); ?>"><?php echo $h($ex['tag']); ?></span>
                </span>
                <p><?php echo $h($ex['desc']); ?></p>
              </span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="ins-wa-preview" aria-live="polite">
          <div class="ins-wa-prev-head">
            <strong id="waPrevTitle"><?php echo $h($wa_examples[0]['title']); ?></strong>
            <span class="ins-wa-prev-status">WhatsApp API</span>
          </div>
          <p class="ins-wa-prev-trigger" id="waPrevTrigger"><?php echo $h($wa_examples[0]['trigger']); ?></p>

          <div class="ins-wa-prev-card">
            <p id="waPrevBody"><?php echo $h($wa_examples[0]['preview']); ?></p>
            <div class="ins-wa-prev-time">
              <span>Sample message preview</span>
              <span id="waPrevTime"><?php echo $h($wa_examples[0]['time']); ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 3. Right Message. Right Customer. Right Time. ===== -->
  <section class="ins-fp-sec" aria-labelledby="ins-wa-cadence-title">
    <div class="ins-fp-container">
      <div class="ins-fp-head">
        <p class="ins-fp-eyebrow">Communication Flow</p>
        <h2 id="ins-wa-cadence-title" class="ins-fp-display ins-fp-h2">
          Right Message. <b>Right Customer. Right Time.</b>
        </h2>
        <p class="ins-fp-lead">
          Eliminate manual follow-up gaps by connecting policy dates and customer events directly to WhatsApp alerts.
        </p>
      </div>

      <div class="ins-wa-cadence">
        <article class="ins-wa-step">
          <span class="ins-wa-step-num">01 · Policy &amp; Customer Events</span>
          <h3>Event detected in Insuraa</h3>
          <p>Upcoming renewal dates, birthdays, anniversaries, or newly saved policy schedules trigger the workflow.</p>
        </article>
        <article class="ins-wa-step">
          <span class="ins-wa-step-num">02 · Smart Personalization</span>
          <h3>Policy details filled in</h3>
          <p>Customer name, policy type, renewal due date, and attached documents are matched accurately to each recipient.</p>
        </article>
        <article class="ins-wa-step">
          <span class="ins-wa-step-num">03 · Instant Reach</span>
          <h3>Sent via WhatsApp API</h3>
          <p>Customers receive timely messages right on WhatsApp so renewals stay on schedule and service feels effortless.</p>
        </article>
      </div>

      <div class="ins-wa-buckets">
        <strong>Aligned with Insuraa Renewal Buckets:</strong>
        <div class="ins-wa-bucket-pills">
          <span class="ins-fp-tag ins-fp-tag--rose">0–7 Days Urgent</span>
          <span class="ins-fp-tag ins-fp-tag--amber">8–15 Days Upcoming</span>
          <span class="ins-fp-tag ins-fp-tag--brand">16+ Days Planned</span>
          <span class="ins-fp-tag ins-fp-tag--mint">Birthdays &amp; Anniversaries</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 4. Shared Home-Styled CTA Banner ===== -->
  <?php $this->load->view('website/_feature_cta', [
      'cta_sec_url'   => base_url('features'),
      'cta_sec_label' => 'See all features',
  ]); ?>
</main>

<script>
  (function () {
    var items = <?php echo json_encode(array_map(function ($x) {
        return ['title' => $x['title'], 'trigger' => $x['trigger'], 'preview' => $x['preview'], 'time' => $x['time']];
    }, $wa_examples)); ?>;
    var btns = document.querySelectorAll('.ins-wa-item');
    var tEl = document.getElementById('waPrevTitle');
    var trEl = document.getElementById('waPrevTrigger');
    var bEl = document.getElementById('waPrevBody');
    var tmEl = document.getElementById('waPrevTime');
    if (!btns.length || !tEl) return;

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var idx = parseInt(btn.getAttribute('data-wa-idx'), 10);
        var item = items[idx];
        if (!item) return;
        btns.forEach(function (b) {
          var active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        tEl.textContent = item.title;
        trEl.textContent = item.trigger;
        bEl.textContent = item.preview;
        tmEl.textContent = item.time;
      });
    });
  })();
</script>
