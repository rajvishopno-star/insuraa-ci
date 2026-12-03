<?php i18n_load('feat_cta'); /* text: application/language/<language>/feat_cta_lang.php */ ?>
<?php
$cta_eyebrow   = $cta_eyebrow ?? t_raw('feat_cta.001');
$cta_sec_url   = $cta_sec_url ?? lurl('features');
$cta_sec_label = $cta_sec_label ?? t_raw('feat_cta.002');
$demo_url      = lurl('book-demo');
$arrow_svg     = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$check_svg     = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
?>
<section class="ins-fp-band" aria-labelledby="ins-fp-cta-title">
  <div class="ins-fp-cta-box">
    <div class="ins-fp-cta-grid">
      <div>
        <p class="ins-fp-cta-pill">
          <span class="ins-fp-cta-pill-dot" aria-hidden="true"></span>
          <span><?php echo htmlspecialchars($cta_eyebrow, ENT_QUOTES, 'UTF-8'); ?></span>
        </p>
        <h2 id="ins-fp-cta-title">
          <?php echo t_html('feat_cta.003'); ?>
        </h2>
        <p class="ins-fp-cta-desc">
          <?php echo t_html('feat_cta.004'); ?>
        </p>
        <div class="ins-fp-cta-badges" aria-label="<?php echo t_html('feat_cta.005'); ?>">
          <span><?php echo $check_svg; ?> <?php echo t_html('feat_cta.006'); ?><?php echo $check_svg; ?> <?php echo t_html('feat_cta.007'); ?><?php echo $check_svg; ?> <?php echo t_html('feat_cta.008'); ?>
        </div>
        <div class="ins-fp-actions">
          <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-fp-btn ins-fp-btn--light">
            <?php echo t_html('feat_cta.009'); ?>
            <span class="ins-fp-cta-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
          </a>
          <a href="<?php echo htmlspecialchars($cta_sec_url, ENT_QUOTES, 'UTF-8'); ?>" class="ins-fp-btn ins-fp-btn--outline-light">
            <?php echo htmlspecialchars($cta_sec_label, ENT_QUOTES, 'UTF-8'); ?>
          </a>
        </div>
        <p class="ins-fp-cta-note"><?php echo t_html('feat_cta.010'); ?></p>
      </div>

      <div class="ins-fp-cta-stage" role="img" aria-label="<?php echo t_html('feat_cta.011'); ?>">
        <div class="ins-fp-cta-stage-top" aria-hidden="true">
          <div class="ins-fp-cta-dots"><i></i><i></i><i></i></div>
          <span>Insuraa Connected Platform</span>
          <span class="ins-fp-cta-sample">Sample UI</span>
        </div>
        <div class="ins-fp-cta-flow" aria-hidden="true">
          <div class="ins-fp-cta-modules">
            <div class="ins-fp-cta-mod">
              <span class="ins-fp-cta-mod-ico">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              </span>
              <div><b>Policy &amp; AI Docs</b><small>Life &amp; General records</small></div>
            </div>
            <div class="ins-fp-cta-mod">
              <span class="ins-fp-cta-mod-ico">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              </span>
              <div><b>WhatsApp API</b><small>Renewal &amp; installment alerts</small></div>
            </div>
            <div class="ins-fp-cta-mod">
              <span class="ins-fp-cta-mod-ico">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
              </span>
              <div><b>Agent &amp; Client Apps</b><small>Android &amp; iOS access</small></div>
            </div>
          </div>

          <div class="ins-fp-cta-bridge">
            <div class="ins-fp-cta-bridge-node"><?php echo $arrow_svg; ?></div>
          </div>

          <div class="ins-fp-cta-record">
            <div class="ins-fp-cta-rec-head">
              <b>Agency Dashboard</b>
              <span class="ins-fp-cta-rec-badge">All-in-One Sync</span>
            </div>
            <div class="ins-fp-cta-kv">
              <div><small>Policies</small><b>Life &amp; General</b></div>
              <div><small>Renewals</small><b>0–7 / 8–15 / 16+d</b></div>
              <div><small>Team Access</small><b>Role Permissions</b></div>
              <div><small>Analytics</small><b>Reports &amp; Splits</b></div>
            </div>
            <div class="ins-fp-cta-rec-foot">
              <span>Web + Android &amp; iOS Apps</span>
              <span>Ready for Demo ✓</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
