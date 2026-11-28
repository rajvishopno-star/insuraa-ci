<style> :root {
  --primary-mint: #19cb94;
  --dark-navy: #1c313a;
  /* image_d97deb se inspired */
  --soft-mint: #f0fdf9;
  --white: #ffffff;
  --text-main: #2d3436;
  --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.08);
}

body {
  font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
  color: var(--text-main);
  line-height: 1.6;
}

.header-area nav {
  background-color: var(--white);
  border-bottom: 1px solid #eee;
}

/* ================= Professional SaaS Hero ================= */
.page-header {
  position: relative;
  padding: 150px 0 60px;
  background: radial-gradient(circle at 20% 30%,
      rgba(34, 197, 94, 0.15),
      transparent 45%),
    linear-gradient(135deg,
      #0b1220 0%,
      #0f1f4d 45%,
      #0a3d62 100%);
  overflow: hidden;
}

.getstart-padding {
  padding: 0px 0 60px;
}

/* subtle overlay for contrast */
.page-header::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgb(55 71 160 / 22%);
  z-index: 1;
}

.page-header .container {
  position: relative;
  z-index: 2;
}

/* Heading */
.page-header h1 {
  font-size: 3.4rem;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: -0.6px;
  line-height: 1.15;
  margin-bottom: 20px;
}

/* Subtitle */
.page-header .lead {
  font-size: 1.15rem;
  color: rgba(255, 255, 255, 0.9);
  max-width: 760px;
  line-height: 1.7;
  text-transform: capitalize;
}

/* CTA Button – refined */
.page-header .btn-warning {
  background: #13ce96;
  border: none;
  font-size: 17px;
  color: #ffffff;
  font-weight: 500;
  padding: 10px 20px;
  border-radius: 4px;
  box-shadow: none;
  transition: all 0.25s ease;
}

.page-header .btn-warning:hover {
  transform: translateY(-2px);
  /* box-shadow: 0 22px 55px rgba(34, 197, 94, 0.5); */
}





/* Table of Contents - Professional Card */
.toc-box {
  background: #ffffff;
  padding: 42px 44px;
  border-radius: 10px;
  margin-top: -70px;
  position: relative;
  overflow: hidden;
  border: 1px solid #18ca98;
}

/* Top brand accent */
.toc-box::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 6px;
  background: #18ca98;
}

/* Title */
.toc-box h4 {
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 28px;
  font-size: 1.45rem;
}

/* List layout */
.toc-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 14px 24px;
}

/* Links */
.toc-list li a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 18px;
  border-radius: 12px;
  background: #f8fafc;
  color: #787878;
  font-weight: 600;
  font-size: 15.5px;
  text-decoration: none;
  transition: all 0.25s ease;
  border: 1px solid #e5e7eb;
}

/* Number badge */
.toc-index {
  min-width: 28px;
  height: 28px;
  border-radius: 50%;
  background: rgba(34, 197, 94, 0.15);
  color: #16a34a;
  font-weight: 700;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Hover effect */
.toc-list li a:hover {
  background: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
  border-color: #13ce96;
  color: #13ce96;
}

/* Mobile */
@media (max-width: 576px) {
  .toc-box {
    padding: 32px 24px;
    margin-top: -50px;
  }
}

/* Sections */
.section-padding {
  margin: 60px 0;
}

.bg-light-soft {
  background-color: var(--soft-mint);
}



/* Checklist Style */
.check-list {
  list-style: none;
  padding: 0;
}

.check-list li {
  margin-bottom: 15px;
  position: relative;
  padding-left: 35px;
  font-weight: 500;
}

.check-list li:before {
  content: '✔';
  position: absolute;
  left: 0;
  top: 2px;
  color: var(--primary-mint);
  font-weight: 900;
  font-size: 18px;
}

/* Modern Table - Image screencapture style */
.table-responsive {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: var(--shadow-card);
}

.table thead {
  background-color: var(--dark-navy);
  color: white;
}

.table thead th {
  padding: 20px;
  font-weight: 600;
  border: none;
}

.table tbody td {
  padding: 20px;
  border-bottom: 1px solid #eee;
}

/* FAQ - Screencapture Style */
.faq-card {
  border: 1px solid #eef2f6;
  border-radius: 8px;
  margin-bottom: 12px;
  transition: 0.3s;
}

.faq-header {
  background: #fff;
  padding: 18px 25px;
  cursor: pointer;
  font-weight: 700;
  color: var(--dark-navy);
  font-size: 17px;
}

.faq-header:hover {
  background: var(--soft-mint);
}

.faq-body {
  padding: 20px 25px;
  background: #fafafa;
  border-top: 1px solid #eef2f6;
  color: #555;
}

/* Buttons - screencapture & image style */
.btn-warning {
  background: #ffc107;
  color: #000;
  font-weight: 700;
  padding: 16px 40px;
  border-radius: 8px;
  border: none;
  font-size: 1.1rem;
  box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
}

.btn-primary {
  background: var(--primary-mint);
  color: white;
  font-weight: 700;
  padding: 16px 40px;
  border-radius: 8px;
  border: none;
  transition: 0.3s;
}

.btn-primary:hover {
  background: #14a377;
  transform: scale(1.02);
}

/* Mobile Section - Dark Style */
#mobile {
  /* background: var(--dark-navy); */
  color: white;
  border-radius: 20px;
  padding: 60px;
}

.mobile-mockup {
  border: 2px dashed rgba(255, 255, 255, 0.2);
  padding: 50px;
  border-radius: 15px;
  text-align: center;
}

/* ================= What Is Section – Professional ================= */
/* ===== Soft section background ===== */
.bg-soft {
  background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

/* ===== Features Section ===== */


/* ===== Feature Box ===== */
.feature-box {
  background: #ffffff;
  padding: 26px 25px;
  border-radius: 10px;
  height: 100%;
  border: 1px solid #13ce969c;
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
  transition: all 0.35s ease;
  position: relative;
  overflow: hidden;
}

/* Hover effect */
.feature-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.12);
  border-color: #13ce96;
}

/* Top gradient line */
.feature-box::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: #13ce96;
  opacity: 0;
  transition: 0.3s ease;
}

.feature-box:hover::before {
  opacity: 1;
}

/* Icon */
.feature-icon {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: rgb(111 225 191);
  color: #f6fffc;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 18px;
}

.feature-icon i {
  font-size: 22px;
}

/* Title */
.feature-box h4 {
  font-weight: 600;
  color: #0f172a;
  margin-bottom: 12px;
}

/* Text */
.feature-box p {
  font-size: 15px;
  line-height: 1.7;
  color: #475569;
}

.feature-box strong {
  color: #0f172a;
}

/* Responsive */
@media (max-width: 768px) {
  .section-padding {
    padding: 70px 0;
  }
}

/* ===== Premium Info Card ===== */
.info-card {
  /* max-width: 980px; */
  margin: 0 auto;
  padding: 60px 55px;
  background: #ffffff;
  border-radius: 10px;
  border: 1px solid #18c897;
  text-align: center;
}

/* Title */
.info-title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.25;
  margin-bottom: 16px;
}

/* Divider */
.info-divider {
  width: 70px;
  height: 4px;
  margin: 18px auto 28px;
  background: linear-gradient(90deg, #22c55e, #1f3bb3);
  border-radius: 6px;
}

/* Content */
.info-card p {
  font-size: 1.05rem;
  line-height: 1.8;
  color: #334155;
  margin-bottom: 18px;
}

/* Highlighted keywords */
.info-card strong {
  color: #0f172a;
  font-weight: 600;
}

/* ===== Section Headings ===== */
.section-title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 10px;
}

.section-divider {
  width: 60px;
  height: 4px;
  background: linear-gradient(90deg, #22c55e, #1f3bb3);
  margin: 14px auto 20px;
  border-radius: 6px;
}

.section-subtitle {
  max-width: 780px;
  margin: 0 auto;
  font-size: 1.05rem;
  color: #475569;
}

/* ===== Solution Cards ===== */
.solution-card-1 {
  position: relative;
  background: #ffffff;
  border-radius: 10px;
  padding: 40px;
  height: 100%;
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.10);
  border: 1px solid #e5e7eb;
  transition: all 0.4s ease;
  overflow: hidden;

  border-top: 3px solid #13ce96;
}

.solution-card {
  position: relative;
  background: #ffffff;
  border-radius: 10px;
  padding: 20px;
  text-align: center;
  height: 100%;
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.10);
  border: 1px solid #e5e7eb;
  transition: all 0.4s ease;
  overflow: hidden;

  border-top: 3px solid #13ce96;
}

.solution-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 30px 65px rgba(0, 0, 0, 0.12);
  border-color: #22c55e;
}

/* Icon */
.solution-icon {
  width: 48px;
  height: 48px;
  background: rgba(34, 197, 94, 0.15);
  color: #16a34a;
  border-radius: 50%;
  font-size: 22px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 18px;
}

/* Card Text */
.solution-card h5 {
  font-weight: 700;
  margin-bottom: 12px;
  color: #0f172a;
}

.solution-card p {
  font-size: 0.95rem;
  color: #475569;
  line-height: 1.6;
}

/* ===== Section Background ===== */
.comparison-section {
  padding: 60px 0;
  margin-top: 50px;
  background: linear-gradient(180deg, #f0fdf9 0%, #ffffff 100%);
}

/* ===== Header ===== */
.comparison-header h2 {
  font-size: 2.4rem;
  font-weight: 800;
  color: #0f172a;
}

/* ===== Card Wrapper ===== */
.comparison-wrapper {
  margin: 0 auto;
  background: #ffffff;
  border-radius: 10px;
  box-shadow: 0 35px 80px rgb(0 0 0 / 6%);
  border: 1px solid #b1b1b173;
  overflow: hidden;
  margin-top: 40px;
}

/* ===== Table ===== */
.comparison-table {
  width: 100%;
  border-collapse: collapse;
}

/* Header */
.comparison-table thead th {
  background: #1ec996;
  color: #ffffff;
  padding: 20px 24px;
  font-size: 0.95rem;
  font-weight: 700;
  text-align: left;
}

/* Rounded header corners */
.comparison-table thead th:first-child {
  border-top-left-radius: 10px;
}

.comparison-table thead th:last-child {
  border-top-right-radius: 10px;
}

/* Body cells */
.comparison-table tbody td {
  padding: 18px 24px;
  font-size: 0.95rem;
  color: #374151;
  border-top: 1px solid #e5e7eb;
}

/* Row hover */
.comparison-table tbody tr:hover {
  background: #f8fafc;
}

/* Highlight Insuraa column */
.comparison-table .highlight {
  color: #7a817d;
  font-weight: 600;
}

/* ===== Advanced Types Section ===== */
.types-advanced {
  background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
  padding: 40px 0;
}

/* Heading */
.types-heading {
  font-size: 2.4rem;
  font-weight: 800;
  color: #0f172a;
}

/* Card */

/* Accent strip */
.solution-accent {
  position: absolute;
  top: 20px;
  left: 18px;
  width: 6px;
  height: calc(100% - 40px);
  border-radius: 10px;
  background: linear-gradient(180deg, #22c55e, #1f3bb3);
}

/* Content */
.solution-content h4 {
  font-size: 1.35rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 14px;
}

.solution-content p {
  font-size: 0.95rem;
  line-height: 1.7;
  color: #475569;
}

.solution-content strong {
  color: #0f172a;
}

/* Hover effect */
.solution-card:hover {
  transform: translateY(-12px) scale(1.02);
  box-shadow: 0 45px 100px rgba(0, 0, 0, 0.14);
  border-color: #22c55e;
}

/* ===== White App Section ===== */
.app-white-section {
  padding: 100px 0px 0px;
  background: #ffffff;
}

/* Card */
.app-white-card {
  background: #ffffff;
  border-radius: 10px;
  padding: 60px;
  /* box-shadow: 0 30px 70px rgba(0, 0, 0, 0.12); */
  position: relative;
  overflow: hidden;
  border: 1px solid #13ce96;
}

/* Top accent line */
.app-white-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  height: 5px;
  width: 100%;
  background: linear-gradient(90deg, #22c55e, #1f3bb3);
}

/* Title */
.app-white-title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 18px;
}

/* Text */
.app-white-text {
  font-size: 1.05rem;
  line-height: 1.7;
  color: #475569;
  max-width: 520px;
}

/* Button */
.app-white-btn {
  display: inline-block;
  margin-top: 28px;
  padding: 14px 36px;
  border-radius: 10px;
  background: #13ce96;
  color: #ffffff;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.3s ease;
}

.app-white-btn:hover {
  background: #16a34a;
  transform: translateY(-3px);
  color: white;
}

/* Mock */
.app-white-mock {
  height: 220px;
  border-radius: 18px;
  border: 2px dashed #cbd5e1;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  color: #475569;
}

.app-white-mock i {
  font-size: 52px;
  margin-bottom: 8px;
}

/* FAQ Accordion */
.cta-box {
  background: #ffffff;
  padding: 40px 40px;
  border-radius: 10px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
  border: 1px solid #1987544d;
  position: relative;
}

.cta-box h2 {
  font-size: 25px;
}

/* Accent top line */
.cta-box::before {
  content: "";
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 120px;
  height: 4px;
  background: var(--primary-mint);
  border-radius: 0 0 6px 6px;
}

/* Small badge */
.cta-badge {
  background: rgba(0, 200, 140, 0.12);
  color: #198754;
  font-weight: 600;
  padding: 10px 20px;
  border-radius: 10px;
  font-size: 14px;
}

/* Button enhancement */
.cta-box .btn-success {
  border-radius: 10px;
  font-weight: 500;
  /* box-shadow: 0 10px 25px rgba(0, 200, 140, 0.35); */
  transition: 0.3s ease;
  border: 1px solid #198754;
      margin-top: 20px;
}

.cta-box .btn-success:hover {
  transform: translateY(-3px);
}

.app-feature-list {
  margin: 20px 0 25px;
  padding: 0;
  list-style: none;
}

.app-feature-list li {
  margin-bottom: 10px;
  font-size: 15px;
  color: #555;
  line-height: 1.6;
}

  .faq-area {
    padding-top: 0px;
    padding-bottom: 50px;
  }
@media (max-width: 768px) {
  .app-white-card {
    padding: 40px 28px;
    text-align: center;
  }

  .app-white-title {
    font-size: 2rem;
  }

  .app-white-text {
    margin: 0 auto;
  }

  .app-white-mock {
    margin-top: 40px;
  }

  .faq-area {
    padding-top: 50px;
    padding-bottom: 50px;
  }

  .section-title {
    font-size: 25px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 10px;
  }

  .types-heading {
    font-size: 2rem;
  }

  .solution-card {
    padding: 34px 28px 34px 42px;
  }

  .comparison-header h2 {
    font-size: 2rem;
  }

  .comparison-table thead th,
  .comparison-table tbody td {
    padding: 14px 14px;
    font-size: 0.9rem;
  }

  .info-card {
    padding: 40px 26px;
  }

  .info-title {
    font-size: 25px;
  }

  .info-card p {
    font-size: 1rem;
  }
}



/* Responsive tuning */
@media (max-width: 992px) {
  .page-header {
    padding: 120px 0 110px;
  }

  .page-header h1 {
    font-size: 2.6rem;
  }
}

@media (max-width: 576px) {
  .page-header h1 {
    font-size: 2.2rem;
  }

  .page-header .lead {
    font-size: 1.05rem;
  }
}

</style>