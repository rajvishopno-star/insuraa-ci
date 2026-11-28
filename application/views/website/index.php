<style>
    .hero-feature-ui {
        padding: 90px 0;
        background: #f8fbff;
    }

    .hero-feature-image {
        position: relative;
        text-align: center;
    }

    .image-bg {
        width: 430px;
        height: 430px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 50%;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        opacity: .12;
    }

    .main-image {
        position: relative;
        z-index: 2;
        max-width: 95%;
    }

    .floating-card {
        position: absolute;
        bottom: 40px;
        right: 20px;
        background: #fff;
        padding: 18px 24px;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .12);
        z-index: 5;
    }

    .floating-card h4 {
        margin: 0;
        color: var(--primary-color);
        font-size: 30px;
        font-weight: 700;
    }

    .feature-badge {
        display: inline-block;
        background: var(--secondary-soft);
        color: var(--primary-color);
        padding: 8px 18px;
        border-radius: 30px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .hero-feature-ui h2 {
        font-size: 48px;
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 20px;
    }

    .hero-feature-ui h2 span {
        color: var(--secondary-text);
    }

    .hero-feature-ui p {
        color: #666;
        font-size: 17px;
        line-height: 30px;
        margin-bottom: 30px;
    }

    .feature-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 35px;
    }

    .feature-list div {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
        font-weight: 600;
        transition: .3s;
    }

    .feature-list div:hover {
        transform: translateY(-5px);
    }

    .explore {
        color: white;
        background-color: var(--primary-color);
        border: none
    }

    .explore:hover {
        background-color: var(--primary-hover);
        color: white;
    }

    .hero-benefits {
        /* max-width: 1100px; */
        /* margin: 40px auto 19px; */
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .hero-benefits .benefit {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        display: flex;
        gap: 16px;
        align-items: center;
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .hero-benefits .benefit:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 16px 32px -16px rgba(15, 23, 42, .25);
    }

    .hero-benefits .icon {
        flex: none;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
    }

    .hero-benefits .icon svg {
        width: 24px;
        height: 24px
    }

    .hero-benefits .icon.blue {
        background: #dbeafe;
        color: #2563eb
    }

    .hero-benefits .icon.amber {
        background: #fef3c7;
        color: #d97706
    }

    .hero-benefits .icon.purple {
        background: #ede9fe;
        color: #7c3aed
    }

    .hero-benefits span {
        display: block;
        margin-bottom: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .hero-benefits p {
        margin: 0;
        font-size: 12px;
        line-height: 1.5;
        color: #475569;
    }

    @media(max-width:900px) {
        .hero-benefits {
            grid-template-columns: 1fr
        }
    }

    @media(max-width:425px) {

        .image-bg {
            width: 230px;
            height: 230px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            opacity: .12;
        }

        .hero-feature-ui h2 {
            font-size: 35px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 20px;
        }
    }

    .feature-cards {
        /* max-width: 1100px; */
        margin: 30px auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .fcard {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 15px;
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .fcard:hover {
        transform: translateY(-6px);
        border-color: var(--secondary-color);
        box-shadow: 0 22px 40px -20px var(--primary-soft);
    }

    .ficon {
        width: 40px;
        height: 40px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        margin-bottom: 20px;
    }

    .ficon svg {
        width: 28px;
        height: 28px
    }

    .ficon.blue {
        background: #dbeafe;
        color: #2563eb
    }

    .ficon.amber {
        background: #fef3c7;
        color: #d97706
    }

    .ficon.green {
        background: #d1fae5;
        color: #059669
    }

    .ficon.purple {
        background: #ede9fe;
        color: #7c3aed
    }

    .fcard h3 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    .fcard .tagline {
        display: block;
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .tagline.blue {
        color: #2563eb
    }

    .tagline.amber {
        color: #d97706
    }

    .tagline.green {
        color: #059669
    }

    .tagline.purple {
        color: #7c3aed
    }

    .fcard p {
        margin: 0;
        font-size: 12px;
        line-height: 1.65;
        color: #475569;
    }


    .flow-item ul {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .flow-item ul li {
        position: relative;
        display: block;
        padding-left: 18px;
        /* dot mate jagya */
        font-weight: 600;
        color: black;
    }

    .flow-item ul li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--secondary-color);
        /* black dot */
    }

    @media(max-width:768px) {
        .feature-cards {
            grid-template-columns: 1fr
        }

        .fcard {
            padding: 24px
        }
    }
</style>

<style>
    .who-use-section {
        padding: 85px 0;
        background: #ffffff;
        font-family: inherit;
        position: relative;
        overflow: hidden;
    }

    .who-use-wrap {
        position: relative;
    }

    /* Heading */
    .who-use-head {
        text-align: center;
        max-width: 740px;
        margin: 0 auto 50px;
    }

    .who-use-tag {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 6px 20px;
        border-radius: 50px;
        background: var(--secondary-soft);
        color: var(--primary-color);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .who-use-tag::before,
    .who-use-tag::after {
        content: "";
        width: 24px;
        height: 1.5px;
        background: var(--secondary-color);
        display: inline-block;
    }

    .who-use-head h2 {
        font-size: 42px;
        line-height: 1.25;
        font-weight: 800;
        color: #111827;
        margin: 0 0 16px;
    }

    .who-use-head h2 span.blue-text {
        color: var(--primary-color);
    }

    .who-use-head p {
        font-size: 15.5px;
        line-height: 1.65;
        color: #6b7280;
        margin: 0;
    }

    /* Layout */
    .who-use-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: start;
    }

    /* Image */
    .who-use-image {
        position: sticky;
        top: 100px;
        align-self: start;
        text-align: center;
    }

    .who-use-image img {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 540px;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Cards - Scrollable side content without visible scrollbar */
    .who-use-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        max-height: 400px;
        overflow-y: auto;
        padding: 8px 6px 8px 2px;
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE and Edge */
    }

    .who-use-list::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari and Opera */
        width: 0;
        height: 0;
    }

    .who-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 18px 22px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none !important;
    }

    .who-card:hover {
        border-color: var(--primary-color);
        box-shadow: 0 10px 30px var(--primary-soft);
        transform: translateY(-2px);
    }

    .who-card-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .who-icon {
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .who-icon.blue {
        background: #e0edff;
        color: #2563eb;
    }

    .who-icon.green {
        background: #dcfce7;
        color: #16a34a;
    }

    .who-icon.purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .who-icon.orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .who-icon.sky {
        background: #e0f2fe;
        color: #0284c7;
    }

    .who-icon svg {
        width: 24px;
        height: 24px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .who-card-content h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px;
    }

    .who-card-content p {
        font-size: 13.5px;
        line-height: 1.5;
        color: #64748b;
        margin: 0;
    }

    .who-card-arrow {
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        transition: all 0.25s ease;
    }

    .who-card-arrow svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .who-card:hover .who-card-arrow {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #ffffff;
        transform: translateX(3px);
    }
      .readmore {
        padding: 7px 20px;
        background-color: #222;
        margin-top: 20px;
        font-size: 14px;
        width:auto;
    }


    /* ================= INDISSELL-STYLE INSURAA HERO SECTION ================= */
    .ins-hero-mesh {
        position: relative;
        overflow: hidden;
        padding: 138px 0 82px;
        background:
            radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.13), transparent 62%),
            radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
            linear-gradient(180deg, #faf8f5 0%, #ffffff 100%);
        font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
    }

    .ins-hero-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    @media (min-width: 640px) {
        .ins-hero-container {
            padding: 0 32px;
        }
    }

    .ins-hero-grid {
        display: grid;
        grid-template-columns: 1fr;
        align-items: center;
        gap: 48px;
    }

    @media (min-width: 992px) {
        .ins-hero-grid {
            grid-template-columns: 1.05fr 0.95fr;
            gap: 36px;
        }
    }

    .ins-hero-left {
        position: relative;
        z-index: 10;
    }

    .ins-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        color: var(--primary-color, #2b439b);
        margin-bottom: 18px;
    }

    .ins-hero-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 9999px;
        background-color: var(--secondary-color, #18cb96);
        flex-shrink: 0;
    }

    .ins-hero-title {
        font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
        font-size: 38px;
        font-weight: 700;
        line-height: 1.08;
        letter-spacing: -0.035em;
        color: #0f172a;
        margin: 0 0 22px;
        max-width: 580px;
    }

    @media (min-width: 640px) {
        .ins-hero-title {
            font-size: 50px;
        }
    }

    @media (min-width: 1200px) {
        .ins-hero-title {
            font-size: 56px;
        }
    }

    .ins-hero-title span {
        color: var(--primary-color, #2b439b);
    }

    .ins-hero-copy {
        font-size: 16.5px;
        line-height: 1.65;
        color: #475569;
        max-width: 540px;
        margin: 0 0 28px;
        font-weight: 300;
    }

    @media (min-width: 640px) {
        .ins-hero-copy {
            font-size: 20px;
        }
    }

    .ins-hero-cta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .ins-hero-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        height: 50px;
        padding: 0 24px;
        border-radius: 9999px;
        background-color: var(--primary-color, #2b439b);
        color: #ffffff !important;
        font-size: 15.5px;
        font-weight: 700;
        text-decoration: none !important;
        border: 1.5px solid var(--primary-color, #2b439b);
        box-shadow: 0 18px 36px -16px rgba(43, 67, 155, 0.55);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ins-hero-btn-primary:hover {
        background-color: var(--primary-hover, #21347a);
        border-color: var(--primary-hover, #21347a);
        color: #ffffff !important;
        transform: translateY(-2px);
    }

    .ins-hero-btn-arrow {
        display: grid;
        width: 24px;
        height: 24px;
        place-items: center;
        border-radius: 9999px;
        background: rgba(24, 203, 150, 0.24);
        color: var(--secondary-color, #18cb96);
        transition: transform 0.15s ease;
    }

    .ins-hero-btn-primary:hover .ins-hero-btn-arrow {
        transform: translateX(2px);
    }

    .ins-hero-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 50px;
        padding: 0 24px;
        border-radius: 9999px;
        background-color: #ffffff;
        color: #0f172a !important;
        font-size: 15.5px;
        font-weight: 700;
        text-decoration: none !important;
        border: 1.5px solid rgba(15, 23, 42, 0.16);
        box-shadow: 0 8px 20px -12px rgba(15, 23, 42, 0.18);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ins-hero-btn-secondary:hover {
        border-color: var(--primary-color, #2b439b);
        background-color: var(--primary-light, #eef2fb);
        color: var(--primary-color, #2b439b) !important;
        transform: translateY(-2px);
    }

    .ins-hero-social-proof {
        font-size: 13.5px;
        font-weight: 600;
        color: #64748b;
        margin: 0 0 26px;
    }

    .ins-hero-social-proof strong {
        color: var(--primary-color, #2b439b);
        font-weight: 800;
    }

    .ins-hero-trust-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
    }

    .ins-hero-trust-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .ins-hero-trust-check {
        display: grid;
        width: 19px;
        height: 19px;
        place-items: center;
        border-radius: 9999px;
        background: var(--secondary-soft, rgba(24, 203, 150, 0.16));
        color: var(--secondary-text, #0f8f69);
        flex-shrink: 0;
    }

    /* Right Mockup Stage (Indisell Layered Card + Phone + Floating Pills) */
    .ins-hero-right {
        position: relative;
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
        padding: 18px 0 24px;
    }

    .ins-hero-orbit-outer {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 520px;
        height: 520px;
        transform: translate(-50%, -50%);
        border-radius: 9999px;
        border: 1px solid rgba(43, 67, 155, 0.10);
        pointer-events: none;
    }

    .ins-hero-orbit-inner {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 390px;
        height: 390px;
        transform: translate(-50%, -50%);
        border-radius: 9999px;
        background: rgba(43, 67, 155, 0.05);
        pointer-events: none;
    }

    .ins-hero-stage {
        position: relative;
        width: 100%;
        min-height: 495px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @media (min-width: 576px) {
        .ins-hero-stage {
            justify-content: flex-end;
        }
    }

    /* Left Dashboard Overview Card */
    .ins-mock-stats-card {
        display: none;
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 268px;
        background: #ffffff;
        border: 1px solid #e7e5df;
        border-radius: 22px;
        padding: 16px;
        box-shadow: 0 30px 70px -40px rgba(16, 24, 40, 0.45);
        z-index: 5;
    }

    @media (min-width: 576px) {
        .ins-mock-stats-card {
            display: block;
        }
    }

    .ins-mock-stats-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .ins-mock-stats-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #64748b;
    }

    .ins-mock-stats-pill {
        border-radius: 9999px;
        background: #f5f3ee;
        padding: 3px 8px;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .ins-mock-kpis {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }

    .ins-mock-kpi {
        background: #f7f6f2;
        border-radius: 12px;
        padding: 8px 9px;
    }

    .ins-mock-kpi-label {
        font-size: 9.5px;
        font-weight: 600;
        color: #64748b;
        white-space: nowrap;
    }

    .ins-mock-kpi-val {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2px;
    }

    .ins-mock-kpi-val.is-primary {
        color: var(--primary-color, #2b439b);
    }

    .ins-mock-kpi-val.is-secondary {
        color: var(--secondary-text, #0f8f69);
    }

    .ins-mock-bars {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        height: 62px;
        margin-top: 12px;
    }

    .ins-mock-bar {
        flex: 1;
        border-radius: 5px 5px 0 0;
        background: var(--primary-light, #eef2fb);
    }

    .ins-mock-bar.is-solid {
        background: var(--primary-color, #2b439b);
    }

    .ins-mock-bar.is-mint {
        background: var(--secondary-color, #18cb96);
    }

    .ins-mock-rows {
        display: grid;
        gap: 6px;
        margin-top: 12px;
    }

    .ins-mock-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #eceae4;
        border-radius: 9px;
        padding: 6px 10px;
        font-size: 10px;
    }

    .ins-mock-row-id {
        font-weight: 700;
        color: #0f172a;
    }

    .ins-mock-row-tag {
        border-radius: 6px;
        background: var(--primary-light, #eef2fb);
        color: var(--primary-color, #2b439b);
        padding: 2px 6px;
        font-weight: 700;
        font-size: 9.5px;
    }

    .ins-mock-row-status {
        font-weight: 700;
        color: var(--secondary-text, #0f8f69);
    }

    .ins-mock-row-meta {
        color: #64748b;
        font-weight: 600;
    }

    /* Right Phone Mockup */
    .ins-mock-phone-glow {
        display: none;
        position: absolute;
        right: 36px;
        bottom: -20px;
        width: 240px;
        height: 40px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.22);
        filter: blur(22px);
        pointer-events: none;
    }

    @media (min-width: 576px) {
        .ins-mock-phone-glow {
            display: block;
        }
    }

    .ins-mock-phone {
        position: relative;
        z-index: 10;
        width: 292px;
        border-radius: 44px;
        border: 6px solid #0f172a;
        background: #0f172a;
        padding: 3px;
        box-shadow: 0 50px 100px -40px rgba(16, 24, 40, 0.6);
    }

    .ins-mock-notch {
        position: absolute;
        left: 50%;
        top: 10px;
        transform: translateX(-50%);
        width: 88px;
        height: 20px;
        border-radius: 9999px;
        background: #0f172a;
        z-index: 20;
    }

    .ins-mock-screen {
        border-radius: 36px;
        background: #ffffff;
        overflow: hidden;
    }

    .ins-mock-statusbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 22px 4px;
        font-size: 10px;
        font-weight: 700;
        color: #0f172a;
    }

    .ins-mock-signal {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .ins-mock-signal-dot {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background: rgba(15, 23, 42, 0.72);
    }

    .ins-mock-signal-bar {
        width: 14px;
        height: 7px;
        border-radius: 2px;
        background: rgba(15, 23, 42, 0.72);
    }

    .ins-mock-appbar {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 15px 9px;
    }

    .ins-mock-appicon {
        display: grid;
        width: 26px;
        height: 26px;
        place-items: center;
        border-radius: 8px;
        background: var(--primary-color, #2b439b);
        color: var(--secondary-color, #18cb96);
        font-size: 11px;
        font-weight: 800;
    }

    .ins-mock-appname {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
    }

    .ins-mock-verified {
        margin-left: auto;
        border-radius: 9999px;
        background: var(--secondary-light, #e8fbf5);
        color: var(--secondary-text, #0f8f69);
        padding: 3px 8px;
        font-size: 9.5px;
        font-weight: 700;
    }

    .ins-mock-banner {
        background: var(--primary-light, #eef2fb);
        color: var(--primary-color, #2b439b);
        text-align: center;
        font-size: 10px;
        font-weight: 700;
        padding: 6px 10px;
    }

    .ins-mock-body {
        padding: 10px 12px 12px;
        display: grid;
        gap: 8px;
    }

    .ins-mock-policy-card {
        display: flex;
        align-items: center;
        gap: 9px;
        border: 1px solid #eceae4;
        border-radius: 13px;
        padding: 8px 10px;
    }

    .ins-mock-policy-ico {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 9px;
        background: var(--secondary-light, #e8fbf5);
        color: var(--secondary-text, #0f8f69);
        flex-shrink: 0;
    }

    .ins-mock-policy-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .ins-mock-policy-sub {
        font-size: 9.5px;
        color: #64748b;
    }

    .ins-mock-policy-price {
        margin-left: auto;
        text-align: right;
        font-size: 11px;
        font-weight: 800;
        color: #0f172a;
    }

    .ins-mock-policy-price span {
        display: block;
        font-size: 8.5px;
        font-weight: 600;
        color: var(--secondary-text, #0f8f69);
    }

    .ins-mock-client-box {
        border: 1px solid rgba(43, 67, 155, 0.25);
        border-radius: 13px;
        padding: 8px 10px;
    }

    .ins-mock-client-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 3px;
    }

    .ins-mock-client-tag {
        border-radius: 9999px;
        background: var(--primary-light, #eef2fb);
        color: var(--primary-color, #2b439b);
        padding: 1px 6px;
        font-size: 8.5px;
        text-transform: none;
    }

    .ins-mock-client-name {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f172a;
    }

    .ins-mock-client-meta {
        font-size: 9.5px;
        color: #64748b;
    }

    .ins-mock-actions-box {
        border: 1px solid #eceae4;
        border-radius: 13px;
        padding: 8px;
    }

    .ins-mock-actions-label {
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        padding: 0 3px 5px;
    }

    .ins-mock-act-list {
        display: grid;
        gap: 5px;
    }

    .ins-mock-act {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #eceae4;
        border-radius: 10px;
        padding: 6px 9px;
        font-size: 10.5px;
        font-weight: 600;
        color: #334155;
    }

    .ins-mock-act.is-selected {
        border: 1.5px solid var(--primary-color, #2b439b);
        background: var(--primary-light, #eef2fb);
        color: #0f172a;
        font-weight: 700;
    }

    .ins-mock-act-badge {
        border-radius: 9999px;
        background: var(--secondary-color, #18cb96);
        color: #0f172a;
        padding: 1px 6px;
        font-size: 8.5px;
        font-weight: 800;
    }

    .ins-mock-act-right {
        margin-left: auto;
        font-size: 10px;
        font-weight: 700;
        color: var(--primary-color, #2b439b);
    }

    .ins-mock-cta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 14px;
        background: var(--primary-color, #2b439b);
        color: #ffffff;
        padding: 10px 14px;
        font-size: 11.5px;
        font-weight: 700;
        animation: insHeroPulse 2.4s ease-out infinite;
    }

    .ins-mock-footnote {
        text-align: center;
        font-size: 9px;
        color: #64748b;
        margin: 0;
        padding-bottom: 2px;
    }

    /* Floating Status Pills */
    .ins-float-pill {
        display: none;
        position: absolute;
        z-index: 20;
        align-items: center;
        gap: 9px;
        background: #ffffff;
        border: 1px solid #e7e5df;
        border-radius: 9999px;
        padding: 6px 14px 6px 6px;
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
        box-shadow: 0 18px 40px -18px rgba(16, 24, 40, 0.4);
        animation: insHeroFloaty 6s ease-in-out infinite;
        white-space: nowrap;
    }

    @media (min-width: 576px) {
        .ins-float-pill {
            display: inline-flex;
        }
    }

    .ins-float-pill-ico {
        display: grid;
        width: 28px;
        height: 28px;
        place-items: center;
        border-radius: 9999px;
        color: #ffffff;
        flex-shrink: 0;
    }

    .ins-float-pill--top {
        top: 6px;
        left: 14%;
        animation-delay: 0s;
    }

    .ins-float-pill--bottom-left {
        bottom: 42px;
        left: 0;
        animation-delay: 1.8s;
    }

    .ins-float-pill--bottom-right {
        bottom: -14px;
        right: 6px;
        animation-delay: 3.2s;
    }

    @keyframes insHeroFloaty {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    @keyframes insHeroPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(43, 67, 155, 0.45); }
        70% { box-shadow: 0 0 0 10px rgba(43, 67, 155, 0); }
    }

    @media (max-width: 991px) {
        .ins-hero-mesh {
            padding: 124px 0 64px;
        }
        .ins-hero-title {
            max-width: none;
        }
    }

    @media (max-width: 575px) {
        .ins-hero-mesh {
            padding: 116px 0 48px;
        }
        .ins-hero-stage {
            min-height: auto;
        }
        .ins-hero-cta-row a {
            width: 100%;
        }
    }

    @media (max-width: 991px) {
        .who-use-section {
            padding: 60px 0;
        }

        .who-use-head h2 {
            font-size: 32px;
        }

        .who-use-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .who-use-image {
            position: static;
        }

        .who-use-image img {
            max-width: 100%;
        }

        .who-use-list {
            max-height: none;
            overflow-y: visible;
            padding-right: 0;
        }
    }

    @media (max-width: 575px) {
        .who-use-head h2 {
            font-size: 26px;
        }

        .who-use-head p {
            font-size: 15px;
        }

        .who-card {
            padding: 16px;
            gap: 12px;
        }

        .who-card-left {
            gap: 14px;
        }
    }
</style>
<main>

    <section class="ins-hero-mesh">
        <div class="ins-hero-container">
            <div class="ins-hero-grid">
                <!-- Left Column: Content from Image 2 in Indisell Hero Design -->
                <div class="ins-hero-left">
                    <span class="ins-hero-eyebrow">
                        <span class="ins-hero-eyebrow-dot" aria-hidden="true"></span>
                        Built for Indian Insurance Agencies
                    </span>

                    <h1 class="ins-hero-title">
                        Insurance Management Software for <span>Agents and Agencies</span> in India
                    </h1>

                    <p class="ins-hero-copy">
                        Keep every Life and General insurance policy, customer, renewal, sub-agent and commission in one place. Upload a policy document and let AI fill in the details. Send renewal reminders on WhatsApp.
                    </p>

                    <div class="ins-hero-cta-row">
                        <a href="javascript:void(0);"
                            class="ins-hero-btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#demoContactModal">
                            <span>Book free demo</span>
                            <span class="ins-hero-btn-arrow" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </a>

                        <a href="<?php echo base_url('pricing'); ?>" class="ins-hero-btn-secondary">
                            See pricing
                        </a>
                    </div>

                    <p class="ins-hero-social-proof">
                        Used by <strong>100+</strong> insurance agencies and advisors across India
                    </p>

                    <div class="ins-hero-trust-row">
                        <span class="ins-hero-trust-item">
                            <span class="ins-hero-trust-check" aria-hidden="true">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            AI Policy Extraction
                        </span>
                        <span class="ins-hero-trust-item">
                            <span class="ins-hero-trust-check" aria-hidden="true">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            WhatsApp Renewals
                        </span>
                        <span class="ins-hero-trust-item">
                            <span class="ins-hero-trust-check" aria-hidden="true">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            Commission &amp; Sub-Agents
                        </span>
                    </div>
                </div>

                <!-- Right Column: Indisell-Replicated Layered Card + Phone + Floating Pills -->
                <div class="ins-hero-right" aria-hidden="true">
                    <div class="ins-hero-orbit-outer"></div>
                    <div class="ins-hero-orbit-inner"></div>

                    <div class="ins-hero-stage">
                        <!-- Floating Stats Dashboard Card -->
                        <div class="ins-mock-stats-card">
                            <div class="ins-mock-stats-head">
                                <span class="ins-mock-stats-title">Today · IST</span>
                                <span class="ins-mock-stats-pill">Live CRM</span>
                            </div>

                            <div class="ins-mock-kpis">
                                <div class="ins-mock-kpi">
                                    <div class="ins-mock-kpi-label">Policies</div>
                                    <div class="ins-mock-kpi-val">1,248</div>
                                </div>
                                <div class="ins-mock-kpi">
                                    <div class="ins-mock-kpi-label">Renewed</div>
                                    <div class="ins-mock-kpi-val is-primary">92%</div>
                                </div>
                                <div class="ins-mock-kpi">
                                    <div class="ins-mock-kpi-label">AI scans</div>
                                    <div class="ins-mock-kpi-val is-secondary">48</div>
                                </div>
                            </div>

                            <div class="ins-mock-bars">
                                <span class="ins-mock-bar" style="height:40%"></span>
                                <span class="ins-mock-bar" style="height:54%"></span>
                                <span class="ins-mock-bar is-solid" style="height:48%"></span>
                                <span class="ins-mock-bar" style="height:64%"></span>
                                <span class="ins-mock-bar" style="height:58%"></span>
                                <span class="ins-mock-bar is-solid" style="height:76%"></span>
                                <span class="ins-mock-bar" style="height:68%"></span>
                                <span class="ins-mock-bar" style="height:86%"></span>
                                <span class="ins-mock-bar is-mint" style="height:78%"></span>
                                <span class="ins-mock-bar" style="height:94%"></span>
                            </div>

                            <div class="ins-mock-rows">
                                <div class="ins-mock-row">
                                    <span class="ins-mock-row-id">#POL-4082</span>
                                    <span class="ins-mock-row-tag">Life</span>
                                    <span class="ins-mock-row-status">AI Synced</span>
                                    <span class="ins-mock-row-meta">Active</span>
                                </div>
                                <div class="ins-mock-row">
                                    <span class="ins-mock-row-id">#POL-4081</span>
                                    <span class="ins-mock-row-tag">Health</span>
                                    <span class="ins-mock-row-status">Due · 3d</span>
                                    <span class="ins-mock-row-meta">Alerted</span>
                                </div>
                                <div class="ins-mock-row">
                                    <span class="ins-mock-row-id">#POL-4079</span>
                                    <span class="ins-mock-row-tag">Motor</span>
                                    <span class="ins-mock-row-status">Renewed</span>
                                    <span class="ins-mock-row-meta">₹24.8k</span>
                                </div>
                            </div>
                        </div>

                        <div class="ins-mock-phone-glow"></div>

                        <!-- Smartphone Mockup -->
                        <div class="ins-mock-phone">
                            <div class="ins-mock-notch"></div>
                            <div class="ins-mock-screen">
                                <div class="ins-mock-statusbar">
                                    <span>9:41</span>
                                    <span class="ins-mock-signal">
                                        <span class="ins-mock-signal-dot"></span>
                                        <span class="ins-mock-signal-dot"></span>
                                        <span class="ins-mock-signal-bar"></span>
                                    </span>
                                </div>

                                <div class="ins-mock-appbar">
                                    <span class="ins-mock-appicon">&raquo;</span>
                                    <span class="ins-mock-appname">Insuraa CRM</span>
                                    <span class="ins-mock-verified">✓ AI Verified</span>
                                </div>

                                <div class="ins-mock-banner">
                                    Policy PDF extracted in 2 sec · Zero manual typing
                                </div>

                                <div class="ins-mock-body">
                                    <div class="ins-mock-policy-card">
                                        <span class="ins-mock-policy-ico">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="8" y1="13" x2="16" y2="13"></line>
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="ins-mock-policy-title">Jeevan Anand · Life</div>
                                            <div class="ins-mock-policy-sub">Policy #LI-88412</div>
                                        </div>
                                        <div class="ins-mock-policy-price">
                                            ₹42,500
                                            <span>Yearly</span>
                                        </div>
                                    </div>

                                    <div class="ins-mock-client-box">
                                        <div class="ins-mock-client-top">
                                            <span>Policyholder</span>
                                            <span class="ins-mock-client-tag">Auto-filled</span>
                                        </div>
                                        <div class="ins-mock-client-name">Aarav Shah · Family Floater</div>
                                        <div class="ins-mock-client-meta">Renewal: 18 Dec · Sub-agent mapped</div>
                                    </div>

                                    <div class="ins-mock-actions-box">
                                        <div class="ins-mock-actions-label">Automation</div>
                                        <div class="ins-mock-act-list">
                                            <div class="ins-mock-act is-selected">
                                                <span>WhatsApp Reminder</span>
                                                <span class="ins-mock-act-badge">Auto</span>
                                                <span class="ins-mock-act-right">Scheduled</span>
                                            </div>
                                            <div class="ins-mock-act">
                                                <span>Sub-Agent Commission</span>
                                                <span class="ins-mock-act-right">₹6,375</span>
                                            </div>
                                            <div class="ins-mock-act">
                                                <span>Customer Portal</span>
                                                <span class="ins-mock-act-right">Live</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ins-mock-cta-bar">
                                        <span>Send Renewal Reminder</span>
                                        <span>WhatsApp &rarr;</span>
                                    </div>

                                    <p class="ins-mock-footnote">Cloud encrypted · Powered by <b>Insuraa</b></p>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Pills -->
                        <div class="ins-float-pill ins-float-pill--top">
                            <span class="ins-float-pill-ico" style="background: var(--primary-color, #2b439b);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"></path>
                                </svg>
                            </span>
                            <span><b>AI extraction</b> · after PDF upload</span>
                        </div>

                        <div class="ins-float-pill ins-float-pill--bottom-left">
                            <span class="ins-float-pill-ico" style="background: var(--secondary-hover, #12a87c);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
                                </svg>
                            </span>
                            <span><b>WhatsApp alerts</b> · auto-scheduled</span>
                        </div>

                        <div class="ins-float-pill ins-float-pill--bottom-right">
                            <span class="ins-float-pill-ico" style="background: var(--primary-color, #2b439b);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </span>
                            <span><b>Less typing.</b> Every policy synced.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Businesses (Indisell-Replicated Marquee Bar with Dynamic Admin Logos) -->
    <?php
    $dynamic_brand_logo = !empty($setting['header_logo'])
        ? base_url($setting['header_logo'])
        : base_url('assets/insuraa.png');

    $client_marquee_items = [];
    if (!empty($sliders) && is_array($sliders)) {
        foreach ($sliders as $slider) {
            if (!empty($slider['logo'])) {
                $client_marquee_items[] = $slider;
            }
        }
    }
    // Ensure continuous seamless loop width even when few logos are configured
    $client_loop_items = $client_marquee_items;
    if (!empty($client_loop_items)) {
        while (count($client_loop_items) < 10) {
            $client_loop_items = array_merge($client_loop_items, $client_marquee_items);
        }
    }
    $marquee_duration = !empty($client_loop_items) ? max(36, (int) round(count($client_loop_items) * 1.45)) : 40;
    ?>
    <style>
        .ins-client-area {
            position: relative;
            z-index: 30;
            margin-top: 0 !important;
            padding: 6px 20px 28px;
            background: #ffffff;
            font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
        }

        @media (min-width: 640px) {
            .ins-client-area {
                padding: 8px 32px 32px;
            }
        }

        .ins-client-card {
            max-width: 1200px;
            margin: -25px auto;
            transform: translateY(-8px);
            overflow: hidden;
            border-radius: 22px;
            border: 1px solid #e6e3d9;
            background: #ffffff;
            box-shadow: 0 24px 60px -40px rgba(16, 24, 40, 0.35);
        }

        .ins-client-grid {
            display: grid;
            grid-template-columns: 1fr;
            align-items: center;
        }

        @media (min-width: 640px) {
            .ins-client-grid {
                grid-template-columns: 245px 1fr;
            }
        }

        .ins-client-label {
            padding: 18px 22px;
            border-bottom: 1px solid #e6e3d9;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        @media (min-width: 640px) {
            .ins-client-label {
                padding: 18px 24px;
                border-bottom: 0;
                border-right: 1px solid #e6e3d9;
            }
        }

      
        .ins-client-headline {
            font-size: 14.5px;
            font-weight: 500;
            line-height: 1.40;
            color: #0f172a;
            margin: 0;
        }

        .ins-client-brand-row {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .ins-client-brand-logo {
            height: 20px;
            width: auto;
            max-width: 96px;
            object-fit: contain;
            display: inline-block;
            vertical-align: middle;
        }

        .ins-client-rating {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            line-height: 1.2;
        }

        .ins-client-stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            color: #efba34;
            font-size: 11px;
        }

        .ins-client-rating strong {
            color: #0f172a;
            font-weight: 700;
        }

        .ins-client-mq-pause {
            position: relative;
            overflow: hidden;
            padding: 18px 0;
        }

        @media (min-width: 640px) {
            .ins-client-mq-pause {
                padding: 20px 0;
            }
        }

        .ins-client-fade-left,
        .ins-client-fade-right {
            pointer-events: none;
            position: absolute;
            top: 0;
            bottom: 0;
            z-index: 10;
            width: 44px;
        }

        @media (min-width: 640px) {
            .ins-client-fade-left,
            .ins-client-fade-right {
                width: 64px;
            }
        }

        .ins-client-fade-left {
            left: 0;
            background: linear-gradient(to right, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
        }

        .ins-client-fade-right {
            right: 0;
            background: linear-gradient(to left, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
        }

        .ins-client-mq-track {
            display: flex;
            align-items: center;
            gap: 12px;
            width: max-content;
            animation: insClientMqScroll <?php echo $marquee_duration; ?>s linear infinite;
            will-change: transform;
        }

        .ins-client-mq-pause:hover .ins-client-mq-track {
            animation-play-state: paused;
        }

        @keyframes insClientMqScroll {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .ins-client-pill-wrap {
            flex-shrink: 0;
            display: inline-flex;
        }

        .ins-client-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 44px;
            padding: 7px 16px;
            border-radius: 9999px;
            border: 1px solid #e6e3d9;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            text-decoration: none;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        @media (min-width: 640px) {
            .ins-client-pill {
                height: 46px;
                padding: 8px 18px;
            }
        }

        a.ins-client-pill:hover {
            border-color: var(--primary-color, #2b439b);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -12px rgba(43, 67, 155, 0.35);
        }

        .ins-client-pill img {
            height: 24px;
            width: auto;
            max-width: 118px;
            display: block;
            object-fit: contain;
        }

        @media (min-width: 640px) {
            .ins-client-pill img {
                height: 28px;
                max-width: 132px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ins-client-mq-track {
                animation: none !important;
                flex-wrap: wrap;
                width: 100%;
                padding: 0 20px;
                justify-content: center;
            }
            .ins-client-pill-wrap[aria-hidden="true"] {
                display: none;
            }
        }
    </style>

    <section class="client-area ins-client-area">
        <div class="ins-client-card">
            <div class="ins-client-grid">
                <div class="ins-client-label">
                    <p class="ins-client-headline">
                    Trusted by 100+ Insurance Professionals Across India   </p>
                    
                </div>

                <div class="ins-client-mq-pause" aria-label="Trusted Insurance Businesses">
                    <div class="ins-client-fade-left" aria-hidden="true"></div>
                    <div class="ins-client-fade-right" aria-hidden="true"></div>
                    <div class="ins-client-mq-track">
                        <?php if (!empty($client_loop_items)): ?>
                            <?php foreach ([false, true] as $is_duplicate_pass): ?>
                                <?php foreach ($client_loop_items as $slider): ?>
                                    <span class="ins-client-pill-wrap" aria-hidden="<?php echo $is_duplicate_pass ? 'true' : 'false'; ?>">
                                        <?php if (!empty($slider['link'])): ?>
                                            <a class="ins-client-pill"
                                                href="<?php echo htmlspecialchars($slider['link'], ENT_QUOTES, 'UTF-8'); ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                <?php echo $is_duplicate_pass ? 'tabindex="-1"' : ''; ?>>
                                                <img src="<?php echo htmlspecialchars(base_url($slider['logo']), ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="<?php echo $is_duplicate_pass ? '' : 'Client Logo'; ?>"
                                                    loading="lazy">
                                            </a>
                                        <?php else: ?>
                                            <span class="ins-client-pill">
                                                <img src="<?php echo htmlspecialchars(base_url($slider['logo']), ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="<?php echo $is_duplicate_pass ? '' : 'Client Logo'; ?>"
                                                    loading="lazy">
                                            </span>
                                        <?php endif; ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end -->

    <style>
        /* ===== Indisell-Replicated Core Six Features Section (Above About Us) ===== */
        .ins-sixfeat-sec {
            padding: 40px 0;
            background-color: #ffffff;
            font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-sec {
                padding: 64px 0;
            }
        }

        .ins-sixfeat-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-container {
                padding: 0 32px;
            }
        }

        .ins-sixfeat-header {
            max-width: 48rem;
            margin: 0 auto 32px;
            text-align: center;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-header {
                margin-bottom: 56px;
            }
        }

        .ins-sixfeat-eyebrow-wrap {
            margin-bottom: 16px;
        }

        .ins-sixfeat-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--primary-color, #2b439b);
        }

        .ins-sixfeat-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: var(--secondary-color, #18cb96);
            flex: none;
        }

        .ins-sixfeat-title {
            margin: 0;
            font-size: 30px;
            font-weight: 500;
            line-height: 1.04;
            letter-spacing: -0.035em;
            text-wrap: balance;
            color: #0f172a;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-title {
                font-size: 44px;
            }
        }

        @media (min-width: 992px) {
            .ins-sixfeat-title {
                font-size: 48px;
            }
        }

        .ins-sixfeat-title b,
        .ins-sixfeat-title strong {
            font-weight: 800;
            color: #0f172a;
        }

        .ins-sixfeat-sub {
            margin: 16px auto 0;
            max-width: 42rem;
            font-size: 15.5px;
            font-weight: 400;
            line-height: 1.625;
            color: #64748b;
            text-wrap: pretty;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-sub {
                margin-top: 20px;
                font-size: 18px;
            }
        }

        .ins-sixfeat-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 992px) {
            .ins-sixfeat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .ins-sixfeat-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            height: 100%;
            border-radius: 20px;
            border: 1px solid #e6e3d9;
            background-color: #f6f5f0;
            padding: 16px;
            text-decoration: none !important;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (min-width: 640px) {
            .ins-sixfeat-card {
                flex-direction: column;
                border-radius: 24px;
                padding: 24px;
            }
        }

        .ins-sixfeat-card:hover {
            transform: translateY(-4px);
            background-color: #ffffff;
            border-color: rgba(43, 67, 155, 0.22);
            box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.35);
        }

        .ins-sixfeat-icon {
            display: grid;
            width: 36px;
            height: 36px;
            flex: none;
            place-items: center;
            border-radius: 16px;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-icon {
                width: 44px;
                height: 44px;
            }
        }

        .ins-sixfeat-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            min-width: 0;
        }

        .ins-sixfeat-card-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.375;
            color: #0f172a;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-card-title {
                margin-top: 20px;
                font-size: 16.5px;
            }
        }

        .ins-sixfeat-card-desc {
            margin: 4px 0 0;
            flex: 1;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.625;
            color: #64748b;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-card-desc {
                margin-top: 8px;
                font-size: 14px;
            }
        }

        .ins-sixfeat-more {
            display: none;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-more {
                display: inline-flex;
                margin-top: 20px;
                font-size: 13.5px;
            }
        }

        .ins-sixfeat-more svg {
            width: 14px;
            height: 14px;
            transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ins-sixfeat-card:hover .ins-sixfeat-more svg {
            transform: translateX(2px);
        }

        .ins-sixfeat-footer {
            margin-top: 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        @media (min-width: 640px) {
            .ins-sixfeat-footer {
                margin-top: 40px;
            }
        }

        .ins-sixfeat-footer-note {
            margin: 0;
            text-align: center;
            font-size: 15px;
            color: #344054;
        }

        .ins-sixfeat-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .ins-sixfeat-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 24px;
            border-radius: 9999px;
            background-color: var(--primary-color, #2b439b);
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            box-shadow: 0 12px 28px -12px var(--primary-soft, rgba(43, 67, 155, 0.65));
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ins-sixfeat-btn-primary:hover {
            background-color: var(--primary-hover, #21347a);
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        .ins-sixfeat-btn-arrow {
            display: grid;
            width: 24px;
            height: 24px;
            flex: none;
            place-items: center;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.2);
            transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ins-sixfeat-btn-primary:hover .ins-sixfeat-btn-arrow {
            transform: translateX(2px);
        }

        .ins-sixfeat-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 24px;
            border-radius: 9999px;
            border: 1px solid rgba(15, 20, 36, 0.15);
            background-color: #ffffff;
            color: #0f172a !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ins-sixfeat-btn-outline:hover {
            border-color: #0f172a;
            color: #0f172a !important;
            transform: translateY(-2px);
        }
    </style>

    <!-- Core Six Features Section (Indisell 6-Card Reference Placed Immediately Above About Us) -->
    <section id="core-features" class="ins-sixfeat-sec">
        <div class="ins-sixfeat-container">
            <div class="ins-sixfeat-header">
                <div class="ins-sixfeat-eyebrow-wrap">
                    <span class="ins-sixfeat-eyebrow">
                        <span class="ins-sixfeat-dot" aria-hidden="true"></span>
                        Core Platform Features
                    </span>
                </div>
                <h2 class="ins-sixfeat-title">
                    Everything your insurance business runs on, <b>built in one place.</b>
                </h2>
                <p class="ins-sixfeat-sub">
                    Manage Life and General policies, customer portfolios, urgent renewals, sub-agent commissions, WhatsApp alerts, and reports without switching tools.
                </p>
            </div>

            <div class="ins-sixfeat-grid">
                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-crm'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #2b439b; background: rgba(43, 67, 155, 0.09);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">Insurance CRM</h3>
                            <p class="ins-sixfeat-card-desc">Every policy, document and renewal for a customer in one view Manage customers, leads, policy details and documents in one place.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>

                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-policy-management'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #0f8f69; background: rgba(24, 203, 150, 0.14);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">Policy management</h3>
                            <p class="ins-sixfeat-card-desc">Life, Health, Motor, Fire, Marine, Travel insurance policies with complete policy details, premiums and customer records.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>

                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-renewal-management'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #ea580c; background: rgba(234, 88, 12, 0.09);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <polyline points="12 7 12 12 15 14"></polyline>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">Renewals</h3>
                            <p class="ins-sixfeat-card-desc">Track upcoming, overdue and expired policies with smart renewal reminders to avoid missed renewals and maintain customer relationships.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>

                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-agent'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #7c3aed; background: rgba(124, 58, 237, 0.09);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="M9 12l2 2 4-4"></path>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">Commission reports</h3>
                            <p class="ins-sixfeat-card-desc">Monitor policy-wise, agent-wise and agency-wise commissions. Get a clear overview of earnings and business performance.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>

                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-whatsapp-automation'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #12b76a; background: rgba(18, 183, 106, 0.1);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
                                <path d="M8.5 10.5c1 2.5 2.5 4 5 5"></path>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">WhatsApp automation</h3>
                            <p class="ins-sixfeat-card-desc">Automate policy renewal reminders, payment notifications, birthday wishes and anniversary messages to stay connected with customers.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>

                <div>
                    <a class="ins-sixfeat-card" href="<?php echo base_url('insurance-reports'); ?>">
                        <span class="ins-sixfeat-icon" style="color: #0891b2; background: rgba(8, 145, 178, 0.09);" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 21H4a1 1 0 0 1-1-1V3"></path>
                                <path d="M7 14l4-4 3 3 5-6"></path>
                            </svg>
                        </span>
                        <span class="ins-sixfeat-body">
                            <h3 class="ins-sixfeat-card-title">Reports</h3>
                            <p class="ins-sixfeat-card-desc">Analyze policy registrations, premium collections, new and renewal business, and overall insurance performance with detailed reports.</p>
                            <span class="ins-sixfeat-more">
                                Learn more
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="ins-sixfeat-footer">
                <p class="ins-sixfeat-footer-note">See how every policy, renewal reminder, and commission report stays synced automatically.</p>
                <div class="ins-sixfeat-actions">
                    <a class="ins-sixfeat-btn-primary" href="<?php echo base_url('features'); ?>">
                        <span>Explore all features</span>
                        <span class="ins-sixfeat-btn-arrow" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                    <a class="ins-sixfeat-btn-outline" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                        <span>Book a demo</span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- About -->
    <section class="features section-padding" id="aboutus">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="features-image">
                        <img src="<?php echo base_url('assets/website/imgs/img11.png'); ?>" alt="Features Image" />

                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-2.svg"
                            alt="Features Object" class="features-object2" />
                        <img class="features-object3 object-element" data-paroller-factor="0.05"
                            data-paroller-type="foreground" data-paroller-direction="horizontal"
                            data-paroller-transition="transform .2s linear"
                            src="<?php echo base_url(); ?>assets/website/images/features/features-object-3.svg"
                            alt="Features Object" />
                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-4.svg"
                            alt="Features Object" class="features-object4 object-element" data-paroller-factor="0.05"
                            data-paroller-type="foreground" data-paroller-transition="transform .2s linear" />
                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-5.svg"
                            alt="Features Object" class="features-object5 object-element"
                            data-paroller-type="foreground" data-paroller-factor="0.1"
                            data-paroller-transition="transform .2s linear" />
                        <div class="round-object"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="features-content">
                        <h2>About Insuraa</h2>
                        <h5>
                            All-in-One Insurance Agency Management Software
                        </h5>
                        <p>
                            Insuraa is an all-in-one <b>Insurance Agency Management Software</b> built to help insurance
                            agencies, insurance agents, sub-agents and wealth management teams manage their complete
                            business from one platform.
                            From <b>Life & General Insurance Policy Management</b> to customers, renewals, premium
                            calendars, agents, sub-agents, commissions, reports and business dashboards — Insuraa brings
                            everything together in one powerful platform.
                        </p><br>
                        <p>
                            Insuraa also connects with <b>WhatsApp API</b> to automate customer communication such as
                            renewal reminders, birthday messages, anniversary messages and other important
                            notifications.
                            <b>Developed and powered by Digitalks Techno LLP.</b> Insuraa is built to enhance
                            productivity, compliance, and business growth for financial professionals across India.
                        </p><br>
                        
                    </div>
                </div>
                <p>
                            <b>More Than Ready-Made Software</b>
                            Every insurance business works differently. That's why Insuraa goes beyond standard SaaS
                            software by offering <b>customization</b> for your specific business requirements —
                            including custom workflows, reports, integrations, modules and features.
                            Manage your insurance business your way — with Insuraa.
                        </p>
                        <a href="<?php echo base_url('about-us'); ?>" class=" btn-red readmore">Explore About us </a>

            </div>
        </div>
    </section>
    <!-- end -->

    <!-- Pricing  -->
    <section class="pricing-area-two pt-50 pb-50" id="pricing" style="display:none;">
        <div class="container">
            <div class="section-title-center">
                <h2 class="wow fadeInUp">Choose Your Plan</h2>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row align-items-end gy-4 gy-lg-0">
                        <div class="col-lg-4 col-md-6 order-lg-1 pe-28">
                            <div class="pricing-item-3 wow fadeInUp" data-wow-delay="0.1s">
                                <h5>Basic</h5>
                                <div class="price-body">
                                    <div class="price">₹4,999</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>100 Customers Add
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Manage Customers
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customers Documents
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Public Profile</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Email Support</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Basic Analytics
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Data Export</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Secure Cloud
                                            Storage
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Basic Dashboard
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Regular Updates
                                        </li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=1'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 order-lg-2 order-3 px-sm-0 px-3 mx-auto">
                            <div class="pricing-item-3 wow fadeInUp middle" data-wow-delay="0.3s">
                                <h5>Business</h5>
                                <div class="price-body">
                                    <div class="price">₹9,999</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>All Basic Features
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>1000 Customers Add
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customers Leads
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Promote by Insuraa
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Advanced Analytics
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Team Collaboration
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>CRM Integration
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Priority Support
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Marketing Tools
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Automated
                                            Follow-ups
                                        </li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=2'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 order-lg-3 order-2 ps-28">
                            <div class="pricing-item-3 wow fadeInUp" data-wow-delay="0.5s">
                                <h5>Advanced</h5>
                                <div class="price-body">
                                    <div class="price">Customize</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>All Business
                                            Features
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customized Software
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customized App</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>AI-Powered Insights
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Multi-User Access
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Dedicated Account
                                            Manager</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Custom API
                                            Integration</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Personalized
                                            Reports
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Custom Branding
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Advanced Security
                                            Features</li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=3'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end -->

    <!-- features Area -->



    <section class="hero-feature-ui py-100">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT CONTENT -->
                <div class="col-lg-6">

                    <span class="feature-badge">
                        Insurance CRM Software
                    </span>

                    <h2>
                        One Platform
                        <span>Your Entire Insurance </span>
                        Business
                    </h2>

                    <p>
                        Manage policies, customers, agents, renewals and business operations with <b>Insuraa</b> —
                        powered by AI, WhatsApp automation and customizable technology.
                    </p>


                    <a href="<?php echo base_url('insurance-software'); ?>" class="btn explore mt-4">
                        Book Your Free Demo →
                    </a>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="col-lg-6">
                    <div class="hero-feature-image">

                        <div class="image-bg"></div>

                        <img src="<?php echo base_url(); ?>assets/website/imgs/i56.png" class="img-fluid main-image"
                            alt="Insurance CRM">

                        <div class="floating-card">
                            <h4>220+</h4>
                            <span>Trusted Businesses</span>
                        </div>

                    </div>
                </div>
                <div class="feature-cards">

                    <div class="fcard">
                        <div class="ficon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z" />
                                <path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z" />
                            </svg>
                        </div>
                        <h3>AI-Powered Policy Management</h3>
                        <strong class="tagline blue">Upload. Extract. Manage.</strong>
                        <p>AI automatically extracts policy information from uploaded documents.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon amber">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                            </svg>
                        </div>
                        <h3>Smart Renewal Management</h3>
                        <strong class="tagline amber">Never Miss a Renewal.</strong>
                        <p>Track upcoming, urgent and expired policies with automated reminders.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="2" width="12" height="20" rx="3" />
                                <path d="M11 18h2" />
                            </svg>
                        </div>
                        <h3>Connected Business Apps</h3>
                        <strong class="tagline green">Web + Agent + Customer Apps.</strong>
                        <p>Give your team and customers a seamless digital experience.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                            </svg>
                        </div>
                        <h3>Customizable Insurance Software</h3>
                        <strong class="tagline purple">Your Workflow. Your Software.</strong>
                        <p>Customize workflows, reports, integrations and features around your business.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

   

    <!-- Features crm -->
    <section class="features-area-two section-padding">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 col-lg-7 order-1">
                    <div class="features-image">
                        <img src="<?php echo base_url(); ?>assets/website/imgs/crmm.png" alt="Features Image" />
                    </div>
                </div>

                <div class="col-md-6 col-lg-5 order-2">
                    <div class="features-content">
                        <h2 class="mt-n4">Powerful Insurance CRM & Lead Management Software</h2>

                        <p>
                            Manage leads, automate follow-ups, and build strong customer relationships using our
                            Insurance CRM Software and CRM Policy Management tools.
                        </p>

                        <div class="features-counter">
                            <span>Trusted By</span>
                            <br />
                            <strong><span class="counter">500</span>+</strong>
                            <br />
                            <p>Businesses & Financial Professionals Across India</p>
                        </div>

                        <a href="<?php echo base_url('crm-software'); ?>" class="btn btn-red readmore2">Read
                            More...</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- end -->

    


    <?php


    $app_images = [];
    if (!empty($customer_mobile_app['images'])) {
        $decoded = json_decode($customer_mobile_app['images'], true);
        if (is_array($decoded))
            $app_images = $decoded;
    }
    ?>
    <?php if (!empty($customer_mobile_app) && !empty($app_images)): ?>
        <section class="mobile-app-area">
            <div class="container">
                <div class="row align-items-center gy-4 gy-lg-0">

                    <div class="col-md-6 mx-auto wow fadeInLeft">
                        <div id="appCarousel" class="carousel slide app-carousel" data-bs-ride="carousel"
                            data-bs-interval="3500">

                            <div class="carousel-indicators">
                                <?php foreach ($app_images as $i => $img): ?>
                                    <button type="button" data-bs-target="#appCarousel" data-bs-slide-to="<?php echo $i; ?>"
                                        class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
                                <?php endforeach; ?>
                            </div>

                            <div class="carousel-inner">
                                <?php foreach ($app_images as $i => $img): ?>
                                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo base_url($img); ?>" class="d-block w-100">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button class="carousel-control-prev custom-arrow" type="button" data-bs-target="#appCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next custom-arrow" type="button" data-bs-target="#appCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>

                        </div>
                    </div>

                    <div class="col-lg-6 ps-lg-5 wow fadeInRight">
                        <h3>
                            <?php echo htmlspecialchars($customer_mobile_app['title'] ?? ''); ?>
                        </h3>
                        <h5><span class="insurence-1">
                                <?php echo htmlspecialchars($customer_mobile_app['subtitle'] ?? ''); ?>
                            </span></h5>

                        <?php echo $customer_mobile_app['description'] ?? ''; ?>

                        <br>
                        <?php if (!empty($customer_mobile_app['appstore'])): ?>
                            <a href="<?php echo htmlspecialchars($customer_mobile_app['appstore']); ?>" target="_blank"
                                class="app-store-link wow fadeInRight" data-wow-delay="0.4s">
                                <i class="fab fa-apple"></i>
                                <p><span>Available on the</span>Apple Store</p>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($customer_mobile_app['playstore'])): ?>
                            <a href="<?php echo htmlspecialchars($customer_mobile_app['playstore']); ?>" target="_blank"
                                class="app-store-link ml-25 wow fadeInLeft" data-wow-delay="0.4s">
                                <i class="fab fa-google-play"></i>
                                <p><span>Android App On</span>Google Play</p>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end -->

    <!-- Agent Mobile app -->
    <?php
    $agent_app_images = [];
    if (!empty($agent_mobile_app['images'])) {
        $decoded = json_decode($agent_mobile_app['images'], true);
        if (is_array($decoded))
            $agent_app_images = $decoded;
    }
    ?>
    <?php if (!empty($agent_mobile_app) && !empty($agent_app_images)): ?>
        <section class="mobile-app-area">
            <div class="container">
                <div class="row align-items-center gy-4 gy-lg-0">

                    <!-- Text left side -->
                    <div class="col-lg-6 pe-lg-5 order-2 order-lg-1 wow fadeInLeft">
                        <h3>
                            <?php echo htmlspecialchars($agent_mobile_app['title'] ?? ''); ?>
                        </h3>
                        <h5><span class="insurence-1">
                                <?php echo htmlspecialchars($agent_mobile_app['subtitle'] ?? ''); ?>
                            </span></h5>

                        <?php echo $agent_mobile_app['description'] ?? ''; ?>

                        <br>
                        <?php if (!empty($agent_mobile_app['appstore'])): ?>
                            <a href="<?php echo htmlspecialchars($agent_mobile_app['appstore']); ?>" target="_blank"
                                class="app-store-link wow fadeInRight" data-wow-delay="0.4s">
                                <i class="fab fa-apple"></i>
                                <p><span>Available on the</span>Apple Store</p>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($agent_mobile_app['playstore'])): ?>
                            <a href="<?php echo htmlspecialchars($agent_mobile_app['playstore']); ?>" target="_blank"
                                class="app-store-link ml-25 wow fadeInLeft" data-wow-delay="0.4s">
                                <i class="fab fa-google-play"></i>
                                <p><span>Android App On</span>Google Play</p>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Image carousel right side -->
                    <div class="col-md-6 mx-auto order-1 order-lg-2 wow fadeInRight">
                        <div id="agentAppCarousel" class="carousel slide app-carousel" data-bs-ride="carousel"
                            data-bs-interval="3500">

                            <div class="carousel-indicators">
                                <?php foreach ($agent_app_images as $i => $img): ?>
                                    <button type="button" data-bs-target="#agentAppCarousel"
                                        data-bs-slide-to="<?php echo $i; ?>"
                                        class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
                                <?php endforeach; ?>
                            </div>

                            <div class="carousel-inner">
                                <?php foreach ($agent_app_images as $i => $img): ?>
                                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo base_url($img); ?>" class="d-block w-100">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button class="carousel-control-prev custom-arrow" type="button"
                                data-bs-target="#agentAppCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next custom-arrow" type="button"
                                data-bs-target="#agentAppCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end -->
   <?php
    // =========================================================================
    // DYNAMIC INSTAGRAM REELS (Managed via Admin Panel: admin/video-loop)
    // =========================================================================
    $display_reels = [];
    if (!empty($video_loops) && is_array($video_loops)) {
        foreach ($video_loops as $v) {
            if (!empty($v['instagram_url'])) {
                $display_reels[] = $v['instagram_url'];
            }
        }
    }

   
    ?>

    <section class="video-looping-section wow fadeInUp" data-wow-delay="0.2s">
        <div class="container-fluid px-0">
            <!-- Header with Title & Navigation Arrows -->
            <div class="video-looping-header">
                <h2 class="video-looping-heading">
                    <span class="video-word-regular">See Insuraa in Action</span>
                </h2>
                <div class="video-looping-controls" style="display: none;">
                    <button type="button" class="video-nav-btn video-nav-prev" aria-label="Previous Slide">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="video-nav-btn video-nav-next" aria-label="Next Slide">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Swiper Slider Container -->
            <div class="video-looping-slider-container">
                <div class="swiper-container video-looping-swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($display_reels as $index => $instaUrl):
                            $embedUrl = rtrim($instaUrl, '/') . '/embed/';
                            ?>
                            <div class="swiper-slide video-slide-wrapper">
                                <div class="instagram-card-box" data-index="<?= $index; ?>">
                                    <div class="instagram-crop-wrapper">
                                        <iframe class="instagram-embed-iframe" src="<?= htmlspecialchars($embedUrl); ?>"
                                            frameborder="0" scrolling="no" allowtransparency="true"
                                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                            loading="lazy">
                                        </iframe>
                                    </div>
                                    <!-- Clickable overlay on side slides so swiper slides to clicked slide -->
                                    <div class="slide-click-overlay" title="Click to view"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

   

    <style>
        /* Video Looping Carousel Styles */
        .video-looping-section {
            padding: 70px 0 80px;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .video-looping-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .video-looping-heading {
            margin: 0 0 10px;
            font-size: 38px;
            line-height: 1.2;
            display: inline-flex;
            align-items: baseline;
            justify-content: center;
            gap: 12px;
        }

        .video-looping-heading .video-word-regular {
            font-family: inherit;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -0.5px;
        }

        .video-looping-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 6px;
        }

        .video-nav-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #d6dbe1;
            background: #ffffff;
            color: #718096;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.25s ease;
            padding: 0;
            outline: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .video-nav-btn:hover {
            border-color: #1ba1e2;
            color: #1ba1e2;
            background: #f0f9ff;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(27, 161, 226, 0.18);
        }

        .video-nav-btn:active {
            transform: translateY(0);
        }

        .video-looping-slider-container {
            width: 100%;
            overflow: hidden;
            padding: 20px 0 30px;
        }

        .video-looping-swiper {
            width: 100%;
            overflow: visible !important;
        }

        .video-slide-wrapper {
            width: 250px !important;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.4s ease;
        }

        /* Card Container - Only Video Display */
        .instagram-card-box {
            width: 250px;
            height: 440px;
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            background: #000000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            border: 1px solid #e2e8f0;
            transform: scale(0.9);
            filter: grayscale(40%);
            opacity: 0.85;
            transition: all 0.45s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Active Slide (Center Card: Full color, enlarged, high shadow) */
        .swiper-slide-active .instagram-card-box {
            transform: scale(1.04);
            filter: grayscale(0%);
            opacity: 1;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.22);
            z-index: 5;
        }

        /* Crop Wrapper: Accurately hides top profile header & bottom comments/footer */
        .instagram-crop-wrapper {
            position: absolute;
            top: -72px;
            left: 50%;
            transform: translateX(-50%) scale(1.38);
            transform-origin: top center;
            width: 250px;
            height: 560px;
            pointer-events: auto;
        }

        /* Iframe element */
        .instagram-embed-iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
            background: #000000;
        }

        /* Overlay on side slides to slide on click */
        .slide-click-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 4;
            cursor: pointer;
            display: block;
        }

        /* Active slide lets user interact directly with video / play button */
        .swiper-slide-active .slide-click-overlay {
            display: none;
            pointer-events: none;
        }

        /* Responsive Mobile Adjustments */
        @media (max-width: 767px) {
            .video-looping-section {
                padding: 50px 0 60px;
            }
            .video-looping-heading {
                font-size: 30px;
            }
            .video-slide-wrapper {
                width: 230px !important;
            }
            .instagram-card-box {
                width: 230px;
                height: 405px;
            }
            .instagram-crop-wrapper {
                top: -66px;
                transform: translateX(-50%) scale(1.38);
                width: 230px;
                height: 520px;
            }
        }
    </style>
     
    <!-- ==================== END VIDEO LOOPING SECTION ==================== -->



    

    <!-- end -->
    <section class="seo-keyword-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <div class="seo-content-card text-center">

                        <h2>
                            All-in-One Insurance Management Software
                            <br class="d-none d-md-block">
                            Manage Your Entire Insurance Business in One Place
                        </h2>

                        <div class="seo-divider"></div>

                        <p class="mb-3">
                            Insuraa is an <strong>AI-powered Insurance Management Software</strong>
                            built for insurance agents, agencies, brokers and growing insurance businesses.
                            It brings your <strong>policies, customers, renewals, follow-ups, documents,
                                agents and reports</strong> together in one simple platform.
                        </p>

                        <p class="mb-3">
                            Manage <strong>Life, Health, Motor, Fire, Travel and General Insurance policies</strong>
                            without relying on multiple tools or spreadsheets. From adding new policies
                            to tracking renewals and staying connected with customers, everything is
                            accessible from one centralized dashboard.
                        </p>

                        <p class="mb-3">
                            Insuraa helps reduce repetitive work with
                            <strong>AI-powered policy extraction</strong> that reads important information
                            from uploaded policy documents. Smart reminders also help you stay on top
                            of upcoming renewals and customer follow-ups.
                        </p>

                        <p class="mb-3">
                            Whether you manage a small insurance agency or a growing team of agents
                            and sub-agents, Insuraa provides the tools to
                            <strong>manage customers, track business performance, monitor renewals,
                                automate communication and make better decisions</strong> from one platform.
                        </p>
                        <p class="mt-3 mb-0">
                            <strong>Insuraa — Manage More. Stress Less.</strong>
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </section>



    <section class="smart-feature-unique">
        <div class="container">
            <div class="row align-items-start g-5">

                <!-- LEFT CONTENT -->
                <div class="col-lg-5 unique-left">
                    <h2>
                        Smart Features for Modern Insurance Agencies

                    </h2>
                    <p>
                        <strong>Insuraa </strong>brings your entire insurance operation together in one powerful
                        platform — from <strong>policy management and renewals</strong> to AI automation,
                        <strong>customer management</strong> and <strong>team management</strong>.

                    </p>
                    <P>Manage your insurance business with less manual work, better visibility and smarter automation.
                    </P>

                    <p>
                        The same platform also works as an advanced
                        <strong>Investment Management Software</strong> 
                    </p>

                    <p class="unique-footer">
                        By combining <strong>Insurance Management Software</strong>,
                        <strong>Investment Management Software</strong>,and
                        <strong>CRM Policy Management</strong>,
                        Insuraa helps businesses save time, increase productivity, and scale faster.
                    </p>
                </div>

                <!-- RIGHT FEATURE FLOW -->
                <div class="col-lg-7">
                    <div class="feature-flow">

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>All-in-One Policy Management</li>
                            </ul>
                            <p>Manage Life & General Insurance policies, documents, customers and policy history from
                                one centralized platform.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>AI-Powered Policy Extraction</li>
                            </ul>
                            <p> Upload a policy document and let AI extract relevant policy information automatically —
                                reducing repetitive manual data entry.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Smart Renewal Management</li>
                            </ul>
                            <p> Track upcoming and expired policies with renewal alerts, premium calendar and timely
                                customer follow-ups.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Agent & Sub-Agent Management</li>
                            </ul>
                            <p> Manage your team with dedicated agent/sub-agent access, role-based permissions, business
                                tracking and commission reports.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>WhatsApp Customer Automation</li>
                            </ul>
                            <p> Connect WhatsApp API to automate renewal reminders, birthday messages, anniversary
                                messages and important customer notifications.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Customizable Insurance Platform</li>
                            </ul>
                            <p> Don't fit your business into fixed software. Customize workflows, reports, integrations
                                and features around your agency's requirements.</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


   



    <section class="who-use-section">
        <div class="container">
            <div class="who-use-wrap">

                <div class="who-use-head">
                    <span class="who-use-tag">Who Can Use Insuraa</span>
                    <h2>Built for Insurance Businesses <br><span class="blue-text">of Every Size</span></h2>
                    <p>
                        Everything You Need to Run Your Insurance Business. Insuraa is designed for
                        professionals and businesses that want to manage their complete insurance
                        operations from one centralized platform.
                    </p>
                </div>

                <div class="who-use-grid">

                    <div class="who-use-image">
                        <img src="<?php echo base_url('assets/website/imgs/built_for_every_size_left.png'); ?>"
                            alt="Insuraa insurance management platform dashboard mockup" loading="lazy">
                    </div>

                    <div class="who-use-list">

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon blue">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Insurance Agency Owners</h3>
                                    <p>Manage customers, policies, renewals, agents, commissions and business reports
                                        from one dashboard.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon green">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                        <path d="M16 11l2 2 4-4" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Insurance Agents &amp; Advisors</h3>
                                    <p>Organize your client portfolio, policy information, renewals and daily follow-ups
                                        with less manual work.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon purple">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="5" r="2.5" />
                                        <circle cx="5" cy="19" r="2.5" />
                                        <circle cx="19" cy="19" r="2.5" />
                                        <path d="M12 7.5v4M12 11.5l-6 5M12 11.5l6 5" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Sub-Agent Networks</h3>
                                    <p>Give your sub-agents controlled access while maximizing reach and management.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon orange">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Wealth Management Teams</h3>
                                    <p>Manage insurance-related client portfolios, policies, renewals and customer
                                        communication alongside your existing business workflows.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon sky">
                                    <svg viewBox="0 0 24 24">
                                        <line x1="18" y1="20" x2="18" y2="10" />
                                        <line x1="12" y1="20" x2="12" y2="4" />
                                        <line x1="6" y1="20" x2="6" y2="14" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Growing Insurance Businesses</h3>
                                    <p>Start with the ready-to-use platform and customize Insurance as your business and
                                        operational requirements grow.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="seo-section">
        <div class="container">

            <h2 class="text-center mb-2">
                What Solutions You Can Get from Insuraa?
            </h2>
            <div class="seo-divider"></div>
            <p class="text-center mb-5">
                Insuraa is an all-in-one <strong>Insurance Management Software</strong> that also works as
                <strong>Investment Management Software</strong>,and advanced <strong>CRM Policy Management</strong> platform for Indian financial businesses.
            </p>

            <div class="row text-center g-4">

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Dashboard</h5>
                        <p>
                            Centralized dashboard to monitor insurance, investment in real-time.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Manage Clients</h5>
                        <p>
                            Powerful CRM Policy Management to manage leads, clients, follow-ups & relationships.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Policy Management</h5>
                        <p>
                            Complete Insurance Management Software to manage all policy types efficiently.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Renewal & Alerts</h5>
                        <p>
                            Automated renewal, EMI & payment alerts using  Software.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <style>
        /* ===== Indisell-Replicated "Who Uses Insuraa" Section & 3 Cards ===== */
        .seo-section-1.ins-who-sec {
            background-color: #F6F5F0 !important;
            padding: 40px 0 !important;
            border-top: 1px solid #eceae4;
            /* border-bottom: 1px solid #eceae4; */
            font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
            -webkit-font-smoothing: antialiased;
        }

        @media (min-width: 640px) {
            .seo-section-1.ins-who-sec {
                padding: 64px 0 !important;
            }
        }

        .ins-who-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (min-width: 640px) {
            .ins-who-container {
                padding: 0 32px;
            }
        }

        .ins-who-grid {
            display: grid;
            grid-template-columns: 1fr;
            align-items: start;
            gap: 40px;
        }

        @media (min-width: 992px) {
            .ins-who-grid {
                grid-template-columns: 380px 1fr;
            }
        }

        .ins-who-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--primary-color, #2b439b);
        }

        .ins-who-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: var(--secondary-color, #18cb96);
            flex: none;
        }

        .seo-section-1.ins-who-sec .ins-who-title {
            margin: 16px 0 0 !important;
            font-size: 30px !important;
            font-weight: 500 !important;
            line-height: 1.04 !important;
            letter-spacing: -0.035em !important;
            text-wrap: balance;
            color: #0f172a !important;
            text-align: left !important;
        }

        @media (min-width: 640px) {
            .seo-section-1.ins-who-sec .ins-who-title {
                margin-top: 20px !important;
                font-size: 44px !important;
            }
        }

        .seo-section-1.ins-who-sec .ins-who-title b,
        .seo-section-1.ins-who-sec .ins-who-title strong {
            font-weight: 800;
            color: #0f172a;
        }

        .seo-section-1.ins-who-sec .ins-who-desc {
            margin: 16px 0 0 !important;
            font-size: 15px !important;
            font-weight: 400;
            line-height: 1.625 !important;
            color: #64748b !important;
            text-align: left !important;
        }

        @media (min-width: 640px) {
            .seo-section-1.ins-who-sec .ins-who-desc {
                margin-top: 20px !important;
                font-size: 16px !important;
            }
        }

        .ins-who-desc strong {
            font-weight: 600;
            color: #334155;
        }

        .ins-who-demo-link {
            display: inline-block;
            font-weight: 700;
            color: var(--primary-color, #2b439b) !important;
            text-decoration: none !important;
            transition: color 0.15s ease, transform 0.15s ease;
        }

        .ins-who-demo-link:hover {
            color: var(--primary-hover, #21347a) !important;
        }

        ol.ins-who-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        @media (min-width: 640px) {
            ol.ins-who-cards {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        ol.ins-who-cards li {
            display: flex;
            list-style: none;
        }

        .ins-who-card {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            width: 100%;
            height: 100%;
            border-radius: 22px;
            background-color: #ffffff;
            border: 1px solid #eceae4;
            padding: 20px;
            text-align: left;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        @media (min-width: 640px) {
            .ins-who-card {
                display: block;
                padding: 24px;
            }
        }

        .ins-who-card:hover {
            transform: translateY(-2px);
            border-color: rgba(43, 67, 155, 0.28);
            box-shadow: 0 20px 44px -26px rgba(43, 67, 155, 0.24);
        }

        .ins-who-badge {
            display: grid;
            width: 36px;
            height: 36px;
            flex: none;
            place-items: center;
            border-radius: 9999px;
            background-color: var(--primary-color, #2b439b);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
        }

        @media (min-width: 640px) {
            .ins-who-badge {
                width: 40px;
                height: 40px;
                font-size: 15px;
            }
        }

        .ins-who-card-body {
            display: block;
            min-width: 0;
        }

        .seo-section-1.ins-who-sec .ins-who-card-title {
            margin: 0 !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            line-height: 1.35 !important;
            color: #0f172a !important;
            text-align: left !important;
        }

        @media (min-width: 640px) {
            .seo-section-1.ins-who-sec .ins-who-card-title {
                margin-top: 20px !important;
                font-size: 17px !important;
            }
        }

        .seo-section-1.ins-who-sec .ins-who-card-desc {
            margin: 6px 0 0 !important;
            font-size: 13.5px !important;
            font-weight: 400;
            line-height: 1.625 !important;
            color: #64748b !important;
            text-align: left !important;
        }

        @media (min-width: 640px) {
            .seo-section-1.ins-who-sec .ins-who-card-desc {
                margin-top: 8px !important;
                font-size: 14px !important;
            }
        }
    </style>

  


    <section class="crm-feature-section">
        <div class="container">

            <h2>Features of Insurance CRM Software</h2>
            <div class="crm-accent"></div>

            <div class="row g-4">

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center" style="margin-top: 10px;">
                            <h5>Client Information Centralization</h5>
                            <p>
                                CRM Policy Management stores client data, policies and
                                investments securely.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center"  style="margin-top: 10px;">
                            <h5>Efficient Client Onboarding</h5>
                            <p>
                                Insurance Management Software simplifies onboarding with digital
                                documentation.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center"  style="margin-top: 10px;">
                            <h5>Policy Tracking</h5>
                            <p>
                                Track policy status, renewals and payments using
                                Investment Management Software.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="agent-box-section">
        <div class="container">

            <div class="agent-box">

                <h2>Software for Insurance Agents</h2>
                <div class="agent-divider"></div>

                <p>
                    Insuraa is a comprehensive <strong>Insurance Management Software</strong>
                    designed specifically for insurance agents in India. It helps agents manage
                    policies, customers, commissions, renewals and follow-ups using advanced
                    <strong>CRM Policy Management</strong>.
                </p>

                <p>
                    Agents can also manage investment portfolios using
                    <strong>Investment Management Software</strong> and — all from one dashboard.
                </p>

            </div>

        </div>
    </section>


    <section class="cloud-section">
        <div class="container text-center">

            <h2 class="mb-3">Cloud-Based Insurance Management Software</h2>
            <div class="crm-accent"></div>
            <p class="mb-4">
                Insuraa is a cloud-based Insurance Management Software that provides
                secure, scalable and anytime-anywhere access.
            </p>

            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Multi-Device Access</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Policy & EMI Tracking</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Customizable Reports</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Automated Workflows</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ CRM Policy Management</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Secure Data Storage</div>
                </div>
            </div>

        </div>
    </section>


    <section class="agency-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">

                    <h2 class="mb-4">
                        Agency Management Software for Insurance Businesses
                    </h2>

                    <p>
                        Insuraa provides top-level <strong>Agency Management Software</strong>
                        with benefits like improved efficiency, enhanced accuracy,
                        better customer satisfaction, scalability and security.
                    </p>

                    <ul>
                        <li>✔ Improved Efficiency & Automation</li>
                        <li>✔ Better Customer Communication</li>
                        <li>✔ Scalable Insurance Management Software</li>
                        <li>✔ Advanced CRM Policy Management</li>
                        <li>✔ Cost Savings & Real-Time Analytics</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>


    

    <!-- <section class="seo-popular-searches py-5">
        <div class="container">

            <h4>Popular Insurance & Financial Software Searches in India</h4>

            <div class="search-tags">
                <?php if (!empty($routes)): ?>
                    <?php foreach ($routes as $row): ?>
                        <a href="<?php echo base_url($row['route_name']); ?>" class="search-tag">
                            <?php echo htmlspecialchars($row['title1']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section> -->

      <section class="seo-section-1 ins-who-sec">
        <div class="ins-who-container">
            <div class="ins-who-grid">
                <div>
                    <span class="ins-who-eyebrow">
                        <span class="ins-who-dot" aria-hidden="true"></span>
                        Built for Insurance Teams
                    </span>
                    <h2 class="ins-who-title">
                        Who Uses <b>Insuraa</b> Management Software?
                    </h2>
                    <p class="ins-who-desc">
                        Insuraa is trusted by <strong>insurance professionals</strong> for smart policy management and CRM. <br>
                        <a class="ins-who-demo-link" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal">Book a demo &rarr;</a>
                    </p>
                </div>

                <ol class="ins-who-cards">
                    <li>
                        <div class="ins-who-card">
                            <span class="ins-who-badge">1</span>
                            <span class="ins-who-card-body">
                                <h3 class="ins-who-card-title">Policy Holders</h3>
                                <p class="ins-who-card-desc">
                                    Track insurance policies, renewals, payments and documents using Insurance Management Software with customer access.
                                </p>
                            </span>
                        </div>
                    </li>

                    <li>
                        <div class="ins-who-card">
                            <span class="ins-who-badge">2</span>
                            <span class="ins-who-card-body">
                                <h3 class="ins-who-card-title">Insurance Agents</h3>
                                <p class="ins-who-card-desc">
                                    Use Insurance CRM Software to manage clients, policies, commissions, renewals and daily operations.
                                </p>
                            </span>
                        </div>
                    </li>

                    <li>
                        <div class="ins-who-card">
                            <span class="ins-who-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            <span class="ins-who-card-body">
                                <h3 class="ins-who-card-title">Brokers &amp; Agencies</h3>
                                <p class="ins-who-card-desc">
                                    All-in-one platform combining Insurance &amp; Investment in one system.
                                </p>
                            </span>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <style>
        /* ===== Indisell-Replicated "Why Insuraa Exists" Split Card (Above FAQ) ===== */
        .ins-story-sec {
            padding: 40px 0;
            background-color: #ffffff;
            font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        @media (min-width: 640px) {
            .ins-story-sec {
                padding: 64px 0;
            }
        }

        .ins-story-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (min-width: 640px) {
            .ins-story-container {
                padding: 0 32px;
            }
        }

        .ins-story-card {
            max-width: 56rem;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid #e6e3d9;
            background-color: #ffffff;
        }

        .ins-story-grid {
            display: grid;
            grid-template-columns: 1fr;
        }

        @media (min-width: 768px) {
            .ins-story-grid {
                grid-template-columns: 1fr 300px;
            }
        }

        .ins-story-left {
            padding: 24px;
        }

        @media (min-width: 640px) {
            .ins-story-left {
                padding: 48px;
            }
        }

        .ins-story-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--primary-color, #2b439b);
        }

        .ins-story-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: var(--secondary-color, #18cb96);
            flex: none;
        }

        .ins-story-title {
            margin: 16px 0 0;
            font-size: 26px;
            font-weight: 500;
            line-height: 1.04;
            letter-spacing: -0.035em;
            text-wrap: balance;
            color: #0f172a;
        }

        @media (min-width: 640px) {
            .ins-story-title {
                margin-top: 20px;
                font-size: 36px;
            }
        }

        .ins-story-title b,
        .ins-story-title strong {
            font-weight: 800;
            color: #0f172a;
        }

        .ins-story-desc {
            margin: 16px 0 0;
            font-size: 15px;
            font-weight: 400;
            line-height: 1.625;
            color: #344054;
        }

        @media (min-width: 640px) {
            .ins-story-desc {
                margin-top: 20px;
                font-size: 16px;
            }
        }

        .ins-story-author {
            margin-top: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ins-story-avatar {
            display: grid;
            width: 44px;
            height: 44px;
            flex: none;
            place-items: center;
            border-radius: 9999px;
            background: linear-gradient(135deg, var(--primary-color, #2b439b) 0%, var(--secondary-color, #18cb96) 100%);
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
        }

        .ins-story-author-name {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.35;
            color: #0f172a;
        }

        .ins-story-author-org {
            display: block;
            font-size: 12px;
            line-height: 1.4;
            color: #64748b;
        }

        .ins-story-right {
            display: grid;
            align-content: center;
            gap: 10px;
            border-top: 1px solid #e6e3d9;
            background-color: #f6f5f0;
            padding: 24px;
        }

        @media (min-width: 640px) {
            .ins-story-right {
                padding: 32px;
            }
        }

        @media (min-width: 768px) {
            .ins-story-right {
                border-top: 0;
                border-left: 1px solid #e6e3d9;
            }
        }

        .ins-story-point {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: #0f172a;
        }

        .ins-story-check {
            display: grid;
            width: 18px;
            height: 18px;
            flex: none;
            place-items: center;
            border-radius: 9999px;
            background-color: var(--secondary-soft, rgba(24, 203, 150, 0.16));
            color: var(--secondary-text, #0f8f69);
        }

        .ins-story-about-link {
            margin-top: 12px;
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-color, #2b439b) !important;
            text-decoration: none !important;
            transition: color 0.15s ease;
        }

        .ins-story-about-link:hover {
            color: var(--primary-hover, #21347a) !important;
        }

        .ins-story-about-link svg {
            transition: transform 0.15s ease;
        }

        .ins-story-about-link:hover svg {
            transform: translateX(2px);
        }
    </style>

    <!-- Why Insuraa Exists Split Card (Placed Immediately Above FAQ) -->
    <section id="why-insuraa-story" class="ins-story-sec">
        <div class="ins-story-container">
            <div class="ins-story-card">
                <div class="ins-story-grid">
                    <div class="ins-story-left">
                        <span class="ins-story-eyebrow">
                            <span class="ins-story-dot" aria-hidden="true"></span>
                            Why Insuraa exists
                        </span>

                        <h2 class="ins-story-title">
                            Built for Indian insurance agencies, <b>not generic spreadsheets.</b>
                        </h2>

                        <p class="ins-story-desc">
                            Insurance agents and brokers lose hours every week chasing scattered policy PDFs, manual renewal sheets, sub-agent commissions, and missed client follow-ups. So we built Insuraa — unifying Life &amp; General policy tracking, AI document extraction, WhatsApp renewal alerts, and agency CRM into one secure platform built specifically for insurance professionals.
                        </p>

                        <div class="ins-story-author">
                            <span class="ins-story-avatar" aria-hidden="true">I</span>
                            <span>
                                <span class="ins-story-author-name">Team Insuraa</span>
                                <span class="ins-story-author-org">Digitalks Techno LLP.</span>
                            </span>
                        </div>
                    </div>

                    <div class="ins-story-right">
                        <span class="ins-story-point">
                            <span class="ins-story-check" aria-hidden="true">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            Built for Life &amp; General Insurance
                        </span>

                        <span class="ins-story-point">
                            <span class="ins-story-check" aria-hidden="true">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            Automated WhatsApp renewals
                        </span>

                        <span class="ins-story-point">
                            <span class="ins-story-check" aria-hidden="true">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            Trusted by 100+ Indian agencies
                        </span>

                        <a class="ins-story-about-link" href="<?php echo base_url('about-us'); ?>">
                            <span>About us</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    $(document).on('submit', '#contactDemoForm', function (e) {
        e.preventDefault();

        var name = $('#contact_name').val().trim();
        var mobile = $('#contact_number').val().trim();
        var company = $('#contact_company').val().trim();
        var city = $('#contact_city').val().trim();
        var message = $('#contact_message').val().trim();

        if (!name || !mobile) {
            showToast('Please enter your name and mobile number.', 'error');
            return;
        }

        $.ajax({
            url: "https://crm.insuraa.in/add-demo-lead",
            type: "POST",
            dataType: "json",
            data: { name, mobile, company, city, message },
            success: function (response) {
                if (response.status) {
                    var modalInstance = bootstrap.Modal.getInstance(document.getElementById('demoContactModal'));
                    if (modalInstance) modalInstance.hide();
                    $('#contactDemoForm')[0].reset();
                    showToast(response.message, 'success');
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                showToast('Something went wrong. Please try again.', 'error');
            }
        });
    });

    // Reusable toast function
    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            stopOnFocus: true,
            style: {
                background: type === 'success'
                    ? "linear-gradient(to right, #2b439b, #18cb96)"
                    : "linear-gradient(to right, #ff5f6d, #ffc371)",
            }
        }).showToast();
    }
</script>

<script>
    $(document).on('submit', '#bkp_contactDemoForm', function (e) {
        e.preventDefault();

        var name = $('#contact_name').val().trim();
        var number = $('#contact_number').val().trim();
        var company = $('#contact_company').val().trim();
        var city = $('#contact_city').val().trim();
        var message = $('#contact_message').val().trim();

        if (!name || !number || !company || !city || !message) {
            alert('Please fill all fields.');
            return;
        }

        // Popup માં જે same WhatsApp number વાપરો છો એ જ અહીં
        var waNumber = "<?= preg_replace('/\D+/', '', $setting['bookdemonumber']); ?>";

        if (waNumber.length === 10) {
            waNumber = '91' + waNumber;
        }

        var text = "Hello, I want to book a Free Demo.%0A%0A"
            + "Name: " + encodeURIComponent(name) + "%0A"
            + "Mobile: " + encodeURIComponent(number) + "%0A"
            + "Company: " + encodeURIComponent(company) + "%0A"
            + "City: " + encodeURIComponent(city) + "%0A"
            + "Message: " + encodeURIComponent(message);

        var waUrl = "https://wa.me/" + waNumber + "?text=" + text;

        window.open(waUrl, '_blank');
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const allFaqs = document.querySelectorAll(
            "#projectAccordion > .accordion-item"
        );

        const toggleBtn = document.getElementById("faqToggleBtn");
        const limit = 10;
        let isExpanded = false;

        // Safety check
        if (!allFaqs.length || !toggleBtn) {
            console.error("FAQ items or button not found");
            return;
        }

        // Hide FAQs after 10
        allFaqs.forEach((item, index) => {
            if (index >= limit) {
                item.classList.add("faq-hidden");
            }
        });

        // Button click
        toggleBtn.addEventListener("click", function () {
            isExpanded = !isExpanded;

            allFaqs.forEach((item, index) => {
                if (index >= limit) {
                    item.classList.toggle("faq-hidden", !isExpanded);
                }
            });

            toggleBtn.innerText = isExpanded ?
                "Show Less FAQs" :
                "Read More FAQs";
        });

    });
</script>
<script>
    $('#heroDemoForm').on('submit', function (e) {
        e.preventDefault();

        var mobile = $('#hero_mobile').val().trim();

        if (mobile == '') {
            alert('Please enter mobile number.');
            return;
        }

        // Popup માં mobile autofill કરો
        $('#demo_mobile').val(mobile);

        // Popup open કરો
        var demoModal = new bootstrap.Modal(document.getElementById('demoContactModal'));
        demoModal.show();

        // જરૂર હોય તો focus name પર મૂકો
        $('#demo_name').focus();
    });

</script>


<script>
    /* ==================== INSTAGRAM REELS LOOPING SLIDER JS ==================== */
    $(document).ready(function () {
        function initInstagramSwiper() {
            if (typeof Swiper === 'undefined') {
                setTimeout(initInstagramSwiper, 100);
                return;
            }

            if ($('.video-looping-swiper').length === 0) return;

            var instaSwiper = new Swiper('.video-looping-swiper', {
                slidesPerView: 'auto',
                centeredSlides: true,
                spaceBetween: 24,
                loop: true,
                loopedSlides: 6,
                speed: 700,
                slideToClickedSlide: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: '.video-nav-next',
                    prevEl: '.video-nav-prev',
                },
                keyboard: {
                    enabled: true,
                },
                breakpoints: {
                    320: {
                        spaceBetween: 14,
                    },
                    768: {
                        spaceBetween: 20,
                    },
                    1024: {
                        spaceBetween: 28,
                    }
                }
            });

            // Clicking on a side slide's overlay moves it into the center
            $(document).on('click', '.slide-click-overlay', function () {
                var $slide = $(this).closest('.swiper-slide');
                if (instaSwiper) {
                    var slideIndex = $slide.index();
                    instaSwiper.slideTo(slideIndex);
                }
            });
        }

        initInstagramSwiper();
    });
</script>