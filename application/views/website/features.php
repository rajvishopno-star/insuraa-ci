<?php
$demo_url = base_url('book-demo');
$contact_url = base_url('contact-us');
?>

<style>
  .ins-ft-main {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: #0f1424;
    background-color: #ffffff;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-ft-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-ft-container {
      padding: 0 32px;
    }
  }

  /* ===== Hero Banner (Indisell /features brand-mesh) ===== */
  .ins-ft-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-ft-hero-sec {
    position: relative;
    padding: 40px 0 32px;
  }

  @media (min-width: 640px) {
    .ins-ft-hero-sec {
      padding: 190px 0 56px;
    }
  }

  .ins-ft-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-ft-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
    color: var(--primary-color, #2b439b);
  }

  .ins-ft-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-ft-hero-title {
    margin: 20px 0 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 38px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  .ins-ft-hero-title b {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-ft-hero-title {
      font-size: 58px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ft-hero-title {
      font-size: 66px;
    }
  }

  .ins-ft-hero-desc {
    margin: 20px auto 0;
    max-width: 42rem;
    font-size: 16px;
    font-weight: 400;
    line-height: 1.625;
    text-wrap: pretty;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-ft-hero-desc {
      margin-top: 24px;
      font-size: 19px;
    }
  }

  .ins-ft-jump-nav {
    margin-top: 32px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
  }

  .ins-ft-jump-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 9999px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 8px 16px;
    font-size: 13.5px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    transition: border-color 0.15s ease, transform 0.15s ease;
  }

  .ins-ft-jump-pill:hover {
    border-color: #0f1424;
    color: #0f1424;
    text-decoration: none;
  }

  .ins-ft-jump-dot {
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    flex: none;
  }

  .ins-ft-hero-actions {
    margin-top: 32px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
  }

  .ins-ft-btn-lg-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 56px;
    border-radius: 9999px;
    background-color: var(--primary-color, #2b439b);
    padding: 0 28px;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.7);
    transition: background-color 0.2s ease, transform 0.2s ease;
  }

  .ins-ft-btn-lg-primary:hover {
    background-color: var(--primary-hover, #21347a);
    transform: translateY(-2px);
    color: #ffffff;
    text-decoration: none;
  }

  .ins-ft-btn-arrow-circle {
    width: 24px;
    height: 24px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: rgba(255, 255, 255, 0.2);
    transition: transform 0.2s ease;
  }

  .ins-ft-btn-lg-primary:hover .ins-ft-btn-arrow-circle,
  .ins-ft-btn-md-primary:hover .ins-ft-btn-arrow-circle {
    transform: translateX(2px);
  }

  .ins-ft-btn-lg-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 56px;
    border-radius: 9999px;
    border: 1px solid rgba(15, 20, 36, 0.15);
    background-color: #ffffff;
    padding: 0 28px;
    font-size: 16px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    white-space: nowrap;
    transition: border-color 0.2s ease, transform 0.2s ease;
  }

  .ins-ft-btn-lg-outline:hover {
    border-color: #0f1424;
    transform: translateY(-2px);
    color: #0f1424;
    text-decoration: none;
  }

  /* ===== Band 2: 8-Tile Quick Feature Strip ===== */
  .ins-ft-quick-outer {
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-ft-quick-outer {
      padding: 0 32px;
    }
  }

  .ins-ft-quick-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
  }

  @media (min-width: 560px) {
    .ins-ft-quick-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  @media (min-width: 992px) {
    .ins-ft-quick-grid {
      grid-template-columns: repeat(8, minmax(0, 1fr));
    }
  }

  .ins-ft-quick-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    border-radius: 16px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 10px 6px;
    text-align: center;
    text-decoration: none;
    transition: transform 0.15s ease, border-color 0.15s ease;
  }

  @media (min-width: 640px) {
    .ins-ft-quick-tile {
      gap: 6px;
      padding: 12px 8px;
    }
  }

  .ins-ft-quick-tile:hover {
    transform: translateY(-2px);
    border-color: #0f1424;
    text-decoration: none;
  }

  .ins-ft-quick-icon {
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background-color: #f6f5f0;
    color: #0f1424;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .ins-ft-quick-tile:hover .ins-ft-quick-icon {
    background-color: #0f1424;
    color: #ffffff;
  }

  .ins-ft-quick-label {
    font-size: 11px;
    font-weight: 700;
    line-height: 1.25;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-ft-quick-label {
      font-size: 12px;
    }
  }

  /* ===== Feature Showcase Modules (01 - 06) ===== */
  .ins-ft-mod-sec {
    padding: 28px 0 0;
    scroll-margin-top: 88px;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-sec {
      padding: 40px 0 0;
    }
  }

  .ins-ft-mod-sec--last {
    padding-bottom: 28px;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-sec--last {
      padding-bottom: 40px;
    }
  }

  .ins-ft-mod-frame {
    overflow: hidden;
    border-radius: 28px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 10px;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-frame {
      padding: 12px;
    }
  }

  .ins-ft-mod-top {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
  }

  @media (min-width: 992px) {
    .ins-ft-mod-top {
      grid-template-columns: 400px 1fr;
    }

    .ins-ft-mod-top--reverse {
      grid-template-columns: 1fr 400px;
    }

    .ins-ft-mod-top--reverse > :first-child {
      order: 2;
    }
  }

  .ins-ft-mod-card {
    display: flex;
    flex-direction: column;
    border-radius: 22px;
    background-color: #ffffff;
    padding: 18px 20px;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-card {
      padding: 24px 26px;
    }
  }

  .ins-ft-mod-num {
    display: inline-grid;
    place-items: center;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    color: #ffffff;
  }

  .ins-ft-mod-cat {
    margin-top: 12px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-cat {
      margin-top: 14px;
    }
  }

  .ins-ft-mod-title {
    margin: 6px 0 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 24px;
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-title {
      margin-top: 8px;
      font-size: 32px;
    }
  }

  .ins-ft-mod-desc {
    margin: 8px 0 0;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.55;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-desc {
      margin-top: 10px;
      font-size: 15px;
    }
  }

  .ins-ft-mod-btns {
    margin-top: auto;
    padding-top: 16px;
    display: grid;
    grid-template-columns: 1fr;
  }

  @media (min-width: 640px) {
    .ins-ft-mod-btns {
      padding-top: 20px;
    }
  }

  .ins-ft-btn-md-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 42px;
    width: 100%;
    border-radius: 9999px;
    background-color: var(--primary-color, #2b439b);
    padding: 0 20px;
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 10px 24px -12px rgba(43, 67, 155, 0.7);
    transition: background-color 0.2s ease, transform 0.2s ease;
  }

  .ins-ft-btn-md-primary:hover {
    background-color: var(--primary-hover, #21347a);
    transform: translateY(-2px);
    color: #ffffff;
    text-decoration: none;
  }

  .ins-ft-btn-md-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 42px;
    width: 100%;
    border-radius: 9999px;
    border: 1px solid rgba(15, 20, 36, 0.15);
    background-color: #ffffff;
    padding: 0 20px;
    font-size: 14px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    white-space: nowrap;
    transition: border-color 0.2s ease, transform 0.2s ease;
  }

  .ins-ft-btn-md-outline:hover {
    border-color: #0f1424;
    transform: translateY(-2px);
    color: #0f1424;
    text-decoration: none;
  }

  /* ===== Navy Visual Showcase Box ===== */
  .ins-ft-navy-stage {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
    background-color: #0b1240;
    padding: 18px 16px;
    display: flex;
    align-items: center;
  }

  @media (min-width: 640px) {
    .ins-ft-navy-stage {
      padding: 26px 28px;
    }
  }

  .ins-ft-navy-gridbg {
    position: absolute;
    inset: 0;
    opacity: 0.07;
    pointer-events: none;
    background-image: linear-gradient(#ffffff 1px, transparent 1px), linear-gradient(90deg, #ffffff 1px, transparent 1px);
    background-size: 36px 36px;
  }

  .ins-ft-navy-glow {
    position: absolute;
    inset: 0;
    pointer-events: none;
  }

  .ins-ft-mock-card {
    position: relative;
    width: 100%;
    max-width: 44rem;
    margin: 0 auto;
    border-radius: 16px;
    border: 1px solid #e4e7ec;
    background-color: #ffffff;
    padding: 16px 18px;
    box-shadow: 0 24px 60px -30px rgba(16, 24, 40, 0.35);
  }

  @media (min-width: 640px) {
    .ins-ft-mock-card {
      padding: 20px 22px;
    }
  }

  .ins-ft-mock-head {
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .ins-ft-mock-kicker {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7589;
  }

  .ins-ft-mock-badge {
    border-radius: 9999px;
    background-color: #f2f4f7;
    padding: 4px 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #667085;
  }

  /* Sub-features grid inside module frame */
  .ins-ft-subgrid {
    margin-top: 10px;
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
    border-radius: 20px;
    background-color: rgba(255, 255, 255, 0.6);
    padding: 10px;
  }

  @media (min-width: 640px) {
    .ins-ft-subgrid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 992px) {
    .ins-ft-subgrid--3 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .ins-ft-subgrid--4 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-ft-subcard {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    height: 100%;
    border-radius: 16px;
    background-color: #ffffff;
    padding: 13px 14px;
  }

  @media (min-width: 640px) {
    .ins-ft-subcard {
      gap: 12px;
      padding: 14px 16px;
    }
  }

  .ins-ft-subcard-ico {
    width: 34px;
    height: 34px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 11px;
  }

  .ins-ft-subcard h3 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.3;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-ft-subcard h3 {
      font-size: 14.5px;
    }
  }

  .ins-ft-subcard p {
    margin: 3px 0 0;
    font-size: 12.5px;
    line-height: 1.48;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-ft-subcard p {
      margin-top: 4px;
      font-size: 12.5px;
    }
  }

  /* ===== Illustrative Mocks Inner Helpers ===== */
  .ins-ft-prog-list {
    display: grid;
    gap: 11px;
  }

  .ins-ft-prog-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-size: 12.5px;
  }

  .ins-ft-prog-track {
    height: 8px;
    border-radius: 9999px;
    background-color: #f2f4f7;
    overflow: hidden;
  }

  .ins-ft-prog-bar {
    height: 100%;
    border-radius: 9999px;
  }

  .ins-ft-pill-chain {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #f2f4f7;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
  }

  .ins-ft-pill-step {
    border-radius: 9999px;
    background-color: #eef2fb;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    color: var(--primary-color, #2b439b);
  }

  .ins-ft-split-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
  }

  @media (min-width: 640px) {
    .ins-ft-split-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-ft-mini-panel {
    border-radius: 12px;
    border: 1px solid #f2f4f7;
    background-color: #f9fafb;
    padding: 13px 14px;
  }

  .ins-ft-mini-status {
    margin-top: 10px;
    border-radius: 8px;
    padding: 6px 10px;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
  }

  .ins-ft-wa-box {
    overflow: hidden;
    border-radius: 14px;
    border: 1px solid #f2f4f7;
  }

  .ins-ft-wa-head {
    display: flex;
    align-items: center;
    gap: 8px;
    background-color: #075e54;
    padding: 8px 12px;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
  }

  .ins-ft-wa-body {
    display: grid;
    gap: 6px;
    background-color: #e5ddd5;
    padding: 10px;
  }

  .ins-ft-wa-bubble {
    border-radius: 10px;
    border-top-left-radius: 4px;
    background-color: #ffffff;
    padding: 8px 10px;
    font-size: 12px;
    line-height: 1.45;
    color: #0f1424;
  }

  .ins-ft-wa-cta {
    border-radius: 12px;
    background-color: #ffffff;
    padding: 8px 12px;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    color: #00a884;
  }

  .ins-ft-funnel-row {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .ins-ft-funnel-label {
    width: 112px;
    flex: none;
    text-align: right;
    font-size: 12px;
    font-weight: 600;
    color: #344054;
  }

  .ins-ft-funnel-bar-bg {
    height: 28px;
    flex: 1;
    border-radius: 8px;
    background-color: #f2f4f7;
    overflow: hidden;
  }

  .ins-ft-funnel-bar {
    height: 100%;
    display: grid;
    place-items: center end;
    padding: 0 8px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    color: #ffffff;
  }

  .ins-ft-chip-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
  }

  .ins-ft-tool-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 12px;
    border: 1px solid #e4e7ec;
    background-color: #ffffff;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 700;
    color: #344054;
    box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
  }

  /* ===== Band 9: All Capabilities Included Banner ===== */
  .ins-ft-all-outer {
    padding: 16px 12px 0;
  }

  @media (min-width: 640px) {
    .ins-ft-all-outer {
      padding: 24px 16px 0;
    }
  }

  .ins-ft-all-box {
    position: relative;
    max-width: 1400px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 28px;
    background-color: var(--primary-color, #2b439b);
    color: #ffffff;
    padding: 28px 18px;
  }

  @media (min-width: 640px) {
    .ins-ft-all-box {
      padding: 44px 28px;
    }
  }

  .ins-ft-all-glow {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(50% 60% at 85% 10%, rgba(255, 255, 255, 0.16), transparent 60%),
      radial-gradient(40% 50% at 10% 100%, rgba(11, 18, 64, 0.45), transparent 60%);
  }

  .ins-ft-all-grid {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 40px;
    align-items: center;
  }

  @media (min-width: 992px) {
    .ins-ft-all-grid {
      grid-template-columns: 380px 1fr;
    }
  }

  .ins-ft-all-eyebrow {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: rgba(255, 255, 255, 0.65);
  }

  .ins-ft-all-title {
    margin: 16px 0 0;
    font-size: 34px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    color: #ffffff !important;
  }

  @media (min-width: 640px) {
    .ins-ft-all-title {
      font-size: 44px;
    }
  }

  .ins-ft-all-title b {
    font-weight: 800;
  }

  .ins-ft-all-desc {
    margin: 16px 0 0;
    font-size: 16px;
    line-height: 1.625;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-ft-all-btn {
    margin-top: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 56px;
    border-radius: 9999px;
    background-color: #ffffff;
    padding: 0 28px;
    font-size: 16px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    box-shadow: 0 12px 28px -14px rgba(0, 0, 0, 0.5);
    transition: transform 0.2s ease;
  }

  .ins-ft-all-btn:hover {
    transform: translateY(-2px);
    color: #0f1424;
    text-decoration: none;
  }

  .ins-ft-all-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
  }

  @media (min-width: 640px) {
    .ins-ft-all-list {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-ft-all-item {
    display: flex;
    align-items: center;
    gap: 12px;
    border-radius: 16px;
    background-color: rgba(255, 255, 255, 0.1);
    padding: 14px 16px;
    font-size: 14.5px;
    font-weight: 600;
    color: #ffffff;
  }

  .ins-ft-all-check {
    width: 24px;
    height: 24px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: #ffffff;
    color: var(--primary-color, #2b439b);
  }

  /* ===== Band 10: Two Deep-Dive Highlight Cards ===== */
  .ins-ft-surfaces-sec {
    padding: 32px 0 24px;
  }

  @media (min-width: 640px) {
    .ins-ft-surfaces-sec {
      padding: 48px 0 32px;
    }
  }

  .ins-ft-surfaces-head {
    max-width: 48rem;
    margin: 0 auto 24px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-ft-surfaces-head {
      margin-bottom: 36px;
    }
  }

  .ins-ft-surfaces-title {
    margin: 16px 0 0;
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-ft-surfaces-title {
      font-size: 44px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ft-surfaces-title {
      font-size: 48px;
    }
  }

  .ins-ft-surfaces-title b {
    font-weight: 800;
  }

  .ins-ft-surfaces-desc {
    margin: 16px auto 0;
    max-width: 42rem;
    font-size: 15.5px;
    line-height: 1.625;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-ft-surfaces-desc {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  .ins-ft-surfaces-grid {
    max-width: 56rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-ft-surfaces-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-ft-surface-card {
    display: flex;
    flex-direction: column;
    gap: 10px;
    height: 100%;
    border-radius: 24px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 22px 24px;
    text-decoration: none;
    transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-ft-surface-card:hover {
    transform: translateY(-4px);
    background-color: #ffffff;
    box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.35);
    text-decoration: none;
  }

  .ins-ft-surface-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    flex: none;
  }

  .ins-ft-surface-name {
    font-size: 22px;
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -0.03em;
    color: #0f1424;
  }

  .ins-ft-surface-text {
    font-size: 14.5px;
    line-height: 1.52;
    color: #667085;
  }

  .ins-ft-surface-cta {
    margin-top: auto;
    padding-top: 4px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 700;
    color: #0f1424;
  }

  .ins-ft-surface-card:hover .ins-ft-surface-cta {
    color: var(--primary-color, #2b439b);
  }
</style>

<main class="ins-ft-main">
  <!-- Band 1: Hero Banner -->
  <div class="ins-ft-hero-wrap">
    <section class="ins-ft-hero-sec">
      <div class="ins-ft-container">
        <div class="ins-ft-hero-inner">
          <span class="ins-ft-eyebrow">
            <span class="ins-ft-eyebrow-dot" aria-hidden="true"></span>
            Everything inside Insuraa
          </span>

          <h1 class="ins-ft-hero-title">
            One platform. <b>Complete insurance management.</b>
          </h1>

          <p class="ins-ft-hero-desc">
            Cloud-based Insurance Agency Management Software built for India: AI policy PDF extraction, customer &amp; policy CRM, automated WhatsApp renewal alerts, claims &amp; quotation workflows, payment tracking, sub-agent commissions and analytics reports.
          </p>

          <nav class="ins-ft-jump-nav" aria-label="Feature groups">
            <a href="#ai-extraction" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: var(--primary-color, #2b439b);" aria-hidden="true"></span>
              AI Policy Extraction
            </a>
            <a href="#policy-crm" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: var(--secondary-color, #18cb96);" aria-hidden="true"></span>
              Customers &amp; Policies
            </a>
            <a href="#renewals-whatsapp" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: #0d9488;" aria-hidden="true"></span>
              Renewals &amp; Notifications
            </a>
            <a href="#claims-payments" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: #d92d20;" aria-hidden="true"></span>
              Claims, Quotes &amp; Payments
            </a>
            <a href="#agents-reports" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: #7c3aed;" aria-hidden="true"></span>
              Agents &amp; Analytics
            </a>
            <a href="#documents-platform" class="ins-ft-jump-pill">
              <span class="ins-ft-jump-dot" style="background: #ea580c;" aria-hidden="true"></span>
              Documents, Roles &amp; Custom
            </a>
          </nav>

          <div class="ins-ft-hero-actions">
            <a href="<?php echo $demo_url; ?>" class="ins-ft-btn-lg-primary">
              <span>Book a free demo</span>
              <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
              </span>
            </a>
            <a href="<?php echo $contact_url; ?>" class="ins-ft-btn-lg-outline">
              <span>Talk to an expert</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>

  

  <!-- Module 01: AI Policy Extraction -->
  <section id="ai-extraction" class="ins-ft-mod-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: var(--primary-color, #2b439b);">01</span>
            <span class="ins-ft-mod-cat" style="color: var(--primary-color, #2b439b);">AI-powered policy management</span>
            <h2 class="ins-ft-mod-title">Upload a policy PDF. Zero manual typing.</h2>
            <p class="ins-ft-mod-desc">
              Upload any Life, Health or Motor policy schedule and let Insuraa extract policy numbers, dates, insurer names and premiums in seconds for quick review and saving.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 80% 0%, rgba(43, 67, 155, 0.52), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Time per policy entry</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div class="ins-ft-prog-list">
                <div>
                  <div class="ins-ft-prog-row">
                    <span style="font-weight: 600; color: #344054;">Manual spreadsheet entry</span>
                    <span style="font-weight: 700; color: #667085;">4–6 min</span>
                  </div>
                  <div class="ins-ft-prog-track">
                    <div class="ins-ft-prog-bar" style="width: 100%; background: rgba(107, 117, 137, 0.55);"></div>
                  </div>
                </div>
                <div>
                  <div class="ins-ft-prog-row">
                    <span style="font-weight: 600; color: #344054;">Excel template import</span>
                    <span style="font-weight: 700; color: var(--primary-color, #2b439b);">~45 sec</span>
                  </div>
                  <div class="ins-ft-prog-track">
                    <div class="ins-ft-prog-bar" style="width: 34%; background: var(--primary-color, #2b439b);"></div>
                  </div>
                </div>
                <div>
                  <div class="ins-ft-prog-row">
                    <span style="font-weight: 600; color: #344054;">Insuraa AI PDF extraction</span>
                    <span style="font-weight: 700; color: #0f8f69;">~12 sec</span>
                  </div>
                  <div class="ins-ft-prog-track">
                    <div class="ins-ft-prog-bar" style="width: 15%; background: var(--secondary-color, #18cb96);"></div>
                  </div>
                </div>
              </div>
              <div class="ins-ft-pill-chain">
                <span class="ins-ft-pill-step">Upload PDF</span>
                <span style="color: #98a2b3;">→</span>
                <span class="ins-ft-pill-step">AI Reads 11 Fields</span>
                <span style="color: #98a2b3;">→</span>
                <span class="ins-ft-pill-step">Verify</span>
                <span style="color: #98a2b3;">→</span>
                <span class="ins-ft-pill-step">Linked to CRM</span>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--3">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: var(--primary-color, #2b439b); background: rgba(43, 67, 155, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"></path></svg>
            </span>
            <div>
              <h3>AI policy extraction</h3>
              <p>Upload insurer PDFs or policy images and automatically extract key fields without manual typing.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: var(--primary-color, #2b439b); background: rgba(43, 67, 155, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path></svg>
            </span>
            <div>
              <h3>Multi-insurer document formats</h3>
              <p>Supports Life, Health, Motor, Fire, Marine and Travel schedules across Indian insurers.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: var(--primary-color, #2b439b); background: rgba(43, 67, 155, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
            </span>
            <div>
              <h3>Review &amp; save accuracy</h3>
              <p>Review parsed holder, premium and renewal dates side by side with the PDF before committing.</p>
            </div>
          </div>

         

        
        </div>
      </div>
    </div>
  </section>

  <!-- Module 02: Customer & Policy Management (Reversed) -->
  <section id="policy-crm" class="ins-ft-mod-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top ins-ft-mod-top--reverse">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: #0f8f69;">02</span>
            <span class="ins-ft-mod-cat" style="color: #0f8f69;">Customer &amp; policy CRM</span>
            <h2 class="ins-ft-mod-title">Every customer, family &amp; policy in one view.</h2>
            <p class="ins-ft-mod-desc">
              Manage Life and General insurance policies, family portfolios, KYC documents, endorsements and renewal histories from one structured CRM record.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('insurance-policy-management'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 20% 0%, rgba(24, 203, 150, 0.38), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Customer 360° &amp; policy portfolio</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div class="ins-ft-split-2">
                <div class="ins-ft-mini-panel">
                  <div style="font-size: 14px; font-weight: 700; color: #0f1424;">Aarav Shah · Family</div>
                  <div style="font-size: 11.5px; color: #667085;">4 active policies · 6 stored PDFs</div>
                  <ul style="margin: 12px 0 0; padding: 0; list-style: none; display: grid; gap: 6px; font-size: 12px; color: #344054;">
                    <li><b>✓</b> Health · Family Floater (₹10L)</li>
                    <li><b>✓</b> Motor · Private Car Comprehensive</li>
                    <li><b>✓</b> Life · Term Protection Plan</li>
                  </ul>
                  <div class="ins-ft-mini-status" style="background: #e8fbf5; color: #0f8f69;">All KYC &amp; policies synced</div>
                </div>
                <div class="ins-ft-mini-panel">
                  <div style="font-size: 14px; font-weight: 700; color: #0f1424;">Policy #HL-204871</div>
                  <div style="font-size: 11.5px; color: #667085;">Health · Annual Premium ₹18,450</div>
                  <ul style="margin: 12px 0 0; padding: 0; list-style: none; display: grid; gap: 6px; font-size: 12px; color: #344054;">
                    <li><b>•</b> Agent: R. Patel</li>
                    <li><b>•</b> Endorsement history logged</li>
                    <li><b>•</b> Payment receipt verified</li>
                  </ul>
                  <div class="ins-ft-mini-status" style="background: #eef2fb; color: var(--primary-color, #2b439b);">Renewal alert scheduled</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--3">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0f8f69; background: rgba(24, 203, 150, 0.12);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
            </span>
            <div>
              <h3>Customer Management</h3>
              <p>Complete household and corporate client profiles with policy history, nominees, follow-ups and contact notes.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0f8f69; background: rgba(24, 203, 150, 0.12);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path></svg>
            </span>
            <div>
              <h3>Policy Management</h3>
              <p>Track Life, Health, Motor, Fire, Marine and Travel policies along with sum assured, tenure and endorsements.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0f8f69; background: rgba(24, 203, 150, 0.12);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1"></rect></svg>
            </span>
            <div>
              <h3>Family grouping &amp; cross-sell</h3>
              <p>See every member's active policies in one family tree and spot uncovered Health or Motor gaps instantly.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Module 03: Renewal Management & Automated Notifications -->
  <section id="renewals-whatsapp" class="ins-ft-mod-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: #0d9488;">03</span>
            <span class="ins-ft-mod-cat" style="color: #0d9488;">Renewals &amp; automated notifications</span>
            <h2 class="ins-ft-mod-title">Never miss a renewal. Reach clients on WhatsApp.</h2>
            <p class="ins-ft-mod-desc">
              Organize renewals in 0–7, 8–15 and 16+ day buckets and trigger automated WhatsApp renewal alerts, payment follow-ups, birthday and anniversary wishes.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('insurance-whatsapp-automation'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 80% 0%, rgba(13, 148, 136, 0.45), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Automated renewal journey</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div class="ins-ft-split-2">
                <div class="ins-ft-wa-box">
                  <div class="ins-ft-wa-head">
                    <span>Insuraa Agency Alert</span>
                  </div>
                  <div class="ins-ft-wa-body">
                    <div class="ins-ft-wa-bubble">
                      Hi <b>Aarav</b> 👋 your Family Floater Health policy <b>#HL-204871</b> is due on <b>14 Jan</b> (Premium <b>₹18,450</b>). Reply 1 to renew today.
                    </div>
                    <div class="ins-ft-wa-cta">Renew &amp; Confirm Policy</div>
                  </div>
                </div>
                <div style="display: grid; align-content: center; gap: 12px;">
                  <div style="display: flex; gap: 10px; align-items: flex-start;">
                    <span style="width: 24px; height: 24px; border-radius: 9999px; background: #0f8f69; color: #fff; font-size: 11px; font-weight: 700; display: grid; place-items: center; flex: none;">1</span>
                    <div>
                      <div style="font-size: 13.5px; font-weight: 700; color: #0f1424;">15 Days Before Expiry</div>
                      <div style="font-size: 12px; color: #667085;">Early WhatsApp reminder + policy summary</div>
                    </div>
                  </div>
                  <div style="display: flex; gap: 10px; align-items: flex-start;">
                    <span style="width: 24px; height: 24px; border-radius: 9999px; border: 2px solid #e4e7ec; background: #fff; color: #667085; font-size: 11px; font-weight: 700; display: grid; place-items: center; flex: none;">2</span>
                    <div>
                      <div style="font-size: 13.5px; font-weight: 700; color: #0f1424;">0–7 Days Urgent Bucket</div>
                      <div style="font-size: 12px; color: #667085;">Assigned automatically to agent follow-up queue</div>
                    </div>
                  </div>
                  <div style="display: flex; gap: 10px; align-items: flex-start;">
                    <span style="width: 24px; height: 24px; border-radius: 9999px; border: 2px solid #e4e7ec; background: #fff; color: #667085; font-size: 11px; font-weight: 700; display: grid; place-items: center; flex: none;">3</span>
                    <div>
                      <div style="font-size: 13.5px; font-weight: 700; color: #0f1424;">Birthdays &amp; Anniversaries</div>
                      <div style="font-size: 12px; color: #667085;">Warm client retention messages sent automatically</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--4">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0d9488; background: rgba(13, 148, 136, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"></path><path d="M21 3v5h-5"></path></svg>
            </span>
            <div>
              <h3>Renewal Management</h3>
              <p>Track upcoming, overdue and expired renewals with clear priority buckets and calendar views.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0d9488; background: rgba(13, 148, 136, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path></svg>
            </span>
            <div>
              <h3>WhatsApp Automation</h3>
              <p>Send automated policy renewal notices, greetings and festive wishes using customizable message templates.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0d9488; background: rgba(13, 148, 136, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.7 21a2 2 0 0 1-3.4 0"></path></svg>
            </span>
            <div>
              <h3>Automated Notifications</h3>
              <p>Real-time dashboard, SMS and WhatsApp alerts ensure zero missed due dates for staff and sub-agents.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #0d9488; background: rgba(13, 148, 136, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </span>
            <div>
              <h3>Premium Calendar</h3>
              <p>Forecast upcoming monthly and quarterly premium inflows across every insurer and line of business.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Module 04: Claims, Quotations & Payment Management (Reversed) -->
  <section id="claims-payments" class="ins-ft-mod-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top ins-ft-mod-top--reverse">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: #d92d20;">04</span>
            <span class="ins-ft-mod-cat" style="color: #d92d20;">Claims, quotations &amp; payments</span>
            <h2 class="ins-ft-mod-title">From quote to settlement, tracked cleanly.</h2>
            <p class="ins-ft-mod-desc">
              Prepare multi-insurer quotations, monitor premium installments and payments, and stay on top of every client claim until final settlement.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('insurance-renewal-management-software'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 20% 0%, rgba(217, 45, 32, 0.4), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Claims &amp; payment pipeline</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div class="ins-ft-split-2">
                <div class="ins-ft-mini-panel">
                  <div style="font-size: 14px; font-weight: 700; color: #0f1424;">Claim #CLM-4082</div>
                  <div style="font-size: 11.5px; color: #667085;">Health Cashless · R. Mehta</div>
                  <div style="margin-top: 12px; display: grid; gap: 6px; font-size: 12px;">
                    <div style="display: flex; justify-content: space-between; background: #fff; padding: 6px 10px; border-radius: 8px;">
                      <span>Intimation</span><b style="color: #0f8f69;">Done</b>
                    </div>
                    <div style="display: flex; justify-content: space-between; background: #fff; padding: 6px 10px; border-radius: 8px;">
                      <span>Docs Submitted</span><b style="color: #0f8f69;">Verified</b>
                    </div>
                  </div>
                  <div class="ins-ft-mini-status" style="background: #eef2fb; color: var(--primary-color, #2b439b);">Settlement in progress</div>
                </div>
                <div class="ins-ft-mini-panel">
                  <div style="font-size: 14px; font-weight: 700; color: #0f1424;">Premium &amp; Quotes</div>
                  <div style="font-size: 11.5px; color: #667085;">Multi-option proposal &amp; receipt status</div>
                  <div style="margin-top: 12px; display: grid; gap: 6px; font-size: 12px;">
                    <div style="display: flex; justify-content: space-between; background: #fff; padding: 6px 10px; border-radius: 8px;">
                      <span>Quote #Q-918</span><b>₹21,200</b>
                    </div>
                    <div style="display: flex; justify-content: space-between; background: #fff; padding: 6px 10px; border-radius: 8px;">
                      <span>Installment Paid</span><b style="color: #0f8f69;">UPI · Cleared</b>
                    </div>
                  </div>
                  <div class="ins-ft-mini-status" style="background: #e8fbf5; color: #0f8f69;">Receipt attached to policy</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--3">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #d92d20; background: rgba(217, 45, 32, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </span>
            <div>
              <h3>Claims Management</h3>
              <p>Log claim intimations, upload hospital or survey proofs, track insurer follow-ups and keep clients updated.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #d92d20; background: rgba(217, 45, 32, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 12h6M9 16h4"></path></svg>
            </span>
            <div>
              <h3>Quotation Management</h3>
              <p>Prepare clean premium proposals across insurers, record customer follow-ups and convert quotes into active policies.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #d92d20; background: rgba(217, 45, 32, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 7h20v10H2z"></path><path d="M2 11h20M16 15h2"></path></svg>
            </span>
            <div>
              <h3>Payment Management</h3>
              <p>Track cheque, UPI, ECS and online premium payments, installment modes and pending collections cleanly.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Module 05: Agent Management, Commissions & Reports Analytics -->
  <section id="agents-reports" class="ins-ft-mod-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: #7c3aed;">05</span>
            <span class="ins-ft-mod-cat" style="color: #7c3aed;">Agents, commissions &amp; analytics</span>
            <h2 class="ins-ft-mod-title">Clear numbers across every agent &amp; branch.</h2>
            <p class="ins-ft-mod-desc">
              Manage sub-agents, calculate commissions automatically, and monitor agency performance with actionable policy registers and renewal reports.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('insurance-reports'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 80% 0%, rgba(124, 58, 237, 0.42), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Agency performance &amp; payouts</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div style="display: grid; gap: 10px;">
                <div class="ins-ft-funnel-row">
                  <span class="ins-ft-funnel-label">Due Renewals</span>
                  <div class="ins-ft-funnel-bar-bg">
                    <div class="ins-ft-funnel-bar" style="width: 100%; background: rgba(43, 67, 155, 0.65);">100%</div>
                  </div>
                </div>
                <div class="ins-ft-funnel-row">
                  <span class="ins-ft-funnel-label">Reminded</span>
                  <div class="ins-ft-funnel-bar-bg">
                    <div class="ins-ft-funnel-bar" style="width: 94%; background: rgba(43, 67, 155, 0.82);">94%</div>
                  </div>
                </div>
                <div class="ins-ft-funnel-row">
                  <span class="ins-ft-funnel-label">Renewed</span>
                  <div class="ins-ft-funnel-bar-bg">
                    <div class="ins-ft-funnel-bar" style="width: 88%; background: #0f8f69;">88%</div>
                  </div>
                </div>
                <div class="ins-ft-funnel-row">
                  <span class="ins-ft-funnel-label">Commission Ready</span>
                  <div class="ins-ft-funnel-bar-bg">
                    <div class="ins-ft-funnel-bar" style="width: 100%; background: #7c3aed;">Synced</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--4">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #7c3aed; background: rgba(124, 58, 237, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path></svg>
            </span>
            <div>
              <h3>Agent Management</h3>
              <p>Onboard agents and sub-agents, assign leads and customers, and track business volume by producer.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #7c3aed; background: rgba(124, 58, 237, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h12M6 9h12M9 4c4 0 6 2 6 5s-2 5-6 5H6l8 7"></path></svg>
            </span>
            <div>
              <h3>Commission Ledgers</h3>
              <p>Compute agency vs sub-agent commissions accurately across new policies, renewals and payouts.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #7c3aed; background: rgba(124, 58, 237, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M7 14l3-3 3 3 4-5"></path></svg>
            </span>
            <div>
              <h3>Reports &amp; Analytics</h3>
              <p>Export policy registers, insurer-wise breakdowns, new vs renewal business and branch performance charts.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #7c3aed; background: rgba(124, 58, 237, 0.1);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </span>
            <div>
              <h3>Executive Dashboard</h3>
              <p>Daily summary of active policies, overdue renewals, premium collections and agent targets at a glance.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Module 06: Document Management, Roles & Customization (Reversed) -->
  <section id="documents-platform" class="ins-ft-mod-sec ins-ft-mod-sec--last">
    <div class="ins-ft-container">
      <div class="ins-ft-mod-frame">
        <div class="ins-ft-mod-top ins-ft-mod-top--reverse">
          <div class="ins-ft-mod-card">
            <span class="ins-ft-mod-num" style="background: #ea580c;">06</span>
            <span class="ins-ft-mod-cat" style="color: #ea580c;">Documents, roles &amp; customization</span>
            <h2 class="ins-ft-mod-title">Security, documents &amp; workflows built your way.</h2>
            <p class="ins-ft-mod-desc">
              Store KYC and policy documents securely, control data access with role-based permissions, and tailor custom fields and reports for your agency.
            </p>
            <div class="ins-ft-mod-btns">
              <a href="<?php echo base_url('insurance-customization'); ?>" class="ins-ft-btn-md-primary">
                <span>Deep dive</span>
                <span class="ins-ft-btn-arrow-circle" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </span>
              </a>
            </div>
          </div>

          <div class="ins-ft-navy-stage">
            <div class="ins-ft-navy-glow" style="background: radial-gradient(60% 80% at 20% 0%, rgba(234, 88, 12, 0.4), transparent 60%);" aria-hidden="true"></div>
            <div class="ins-ft-navy-gridbg" aria-hidden="true"></div>
            <div class="ins-ft-mock-card">
              <div class="ins-ft-mock-head">
                <span class="ins-ft-mock-kicker">Your agency operating spine</span>
                <span class="ins-ft-mock-badge">Illustrative</span>
              </div>
              <div class="ins-ft-chip-row">
                <span class="ins-ft-tool-chip">Policy PDF Vault</span>
                <span class="ins-ft-tool-chip">KYC Archive</span>
                <span class="ins-ft-tool-chip">Agent App</span>
                <span class="ins-ft-tool-chip">Customer App</span>
                <span class="ins-ft-tool-chip">Custom Fields</span>
                <span class="ins-ft-tool-chip">Daily Cloud Backups</span>
              </div>
              <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f2f4f7; display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px;">
                <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7589;">Team roles</span>
                <span class="ins-ft-pill-step">Admin</span>
                <span class="ins-ft-pill-step">Manager</span>
                <span class="ins-ft-pill-step">Sub-Agent</span>
                <span class="ins-ft-pill-step">Staff</span>
                <span style="font-size: 11.5px; font-weight: 500; color: #667085;">— scoped data access</span>
              </div>
            </div>
          </div>
        </div>

        <div class="ins-ft-subgrid ins-ft-subgrid--4">
          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #ea580c; background: rgba(234, 88, 12, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path></svg>
            </span>
            <div>
              <h3>Document Management</h3>
              <p>Keep policy PDFs, Aadhaar/PAN KYC, claim proofs and receipts organized and searchable anytime.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #ea580c; background: rgba(234, 88, 12, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
            </span>
            <div>
              <h3>Role &amp; Permission Control</h3>
              <p>Assign granular create, view, edit and export permissions across branches, staff and sub-agents.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #ea580c; background: rgba(234, 88, 12, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"></path></svg>
            </span>
            <div>
              <h3>Customizations</h3>
              <p>Adapt policy fields, custom report columns, agency branding and workflow stages to fit your exact model.</p>
            </div>
          </div>

          <div class="ins-ft-subcard">
            <span class="ins-ft-subcard-ico" style="color: #ea580c; background: rgba(234, 88, 12, 0.09);" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M11 18h2"></path></svg>
            </span>
            <div>
              <h3>Web + Mobile Access</h3>
              <p>Work from web dashboards plus dedicated Insuraa Agent and Customer apps on Android and iOS.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Band 9: All Core Capabilities Included Banner -->
  <div class="ins-ft-all-outer">
    <div class="ins-ft-all-box">
      <div class="ins-ft-all-glow" aria-hidden="true"></div>
      <div class="ins-ft-all-grid">
        <div>
          <span class="ins-ft-all-eyebrow">Built for scale</span>
          <h2 class="ins-ft-all-title">Every capability. <b>One unified CRM.</b></h2>
          <p class="ins-ft-all-desc">
            Start with one login or a multi-branch team — AI policy extraction, renewals, WhatsApp reminders and reports work together out of the box.
          </p>
          <a href="<?php echo $demo_url; ?>" class="ins-ft-all-btn">Book a free demo</a>
        </div>

        <ul class="ins-ft-all-list">
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            AI-powered policy PDF extraction
          </li>
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            Life, Health &amp; General policy tracking
          </li>
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            Automated WhatsApp &amp; renewal notifications
          </li>
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            Claims, quotations &amp; payment records
          </li>
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            Sub-agent hierarchy &amp; commission reports
          </li>
          <li class="ins-ft-all-item">
            <span class="ins-ft-all-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg></span>
            Role permissions &amp; secure document vault
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Band 10: Two Deep-Dive Highlight Cards -->
  <section class="ins-ft-surfaces-sec">
    <div class="ins-ft-container">
      <div class="ins-ft-surfaces-head">
        <span class="ins-ft-eyebrow">
          <span class="ins-ft-eyebrow-dot" aria-hidden="true"></span>
          Two more surfaces
        </span>
        <h2 class="ins-ft-surfaces-title">Mobile apps. <b>Executive control.</b></h2>
        <p class="ins-ft-surfaces-desc">
          Give policyholders self-service document access and equip your agency with a live business command center.
        </p>
      </div>

      <div class="ins-ft-surfaces-grid">
        <a href="<?php echo base_url('insurance-customer-app'); ?>" class="ins-ft-surface-card">
          <span class="ins-ft-surface-icon" style="color: #db2777; background: rgba(219, 39, 119, 0.08);" aria-hidden="true">
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M11 18h2"></path></svg>
          </span>
          <span class="ins-ft-surface-name">Agent &amp; Customer Mobile Apps</span>
          <span class="ins-ft-surface-text">
            Clients download policy schedules and renewal statuses anytime, while field agents capture leads and view portfolios on mobile.
          </span>
          <span class="ins-ft-surface-cta">
            <span>Explore Mobile Apps</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
          </span>
        </a>

        <a href="<?php echo base_url('insurance-dashboard'); ?>" class="ins-ft-surface-card">
          <span class="ins-ft-surface-icon" style="color: #0d9488; background: rgba(13, 148, 136, 0.08);" aria-hidden="true">
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M7 14l3-3 3 3 4-5"></path></svg>
          </span>
          <span class="ins-ft-surface-name">Agency Dashboard &amp; Analytics</span>
          <span class="ins-ft-surface-text">
            Monitor daily renewals, premium collections, insurer share and branch-level agent business performance in real time.
          </span>
          <span class="ins-ft-surface-cta">
            <span>Explore Dashboard</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
          </span>
        </a>
      </div>
    </div>
  </section>
</main>
