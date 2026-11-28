<style>
    .dp {
        --g: var(--secondary-color, #18cb96);
        --g2: var(--primary-color, #2b439b);
        --ink: #0f172a;
        --mute: #64748b;
        --line: #e2e8f0;
        color: var(--ink);
    }

    .dp section {
        padding: 80px 0;
    }

    .dp .dp-wrap {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .dp .center {
        text-align: center;
    }

    .dp .pill {
        display: inline-block;
        background: rgba(24, 203, 150, 0.1);
        color: var(--g2);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 6px 16px;
        border-radius: 30px;
        margin-bottom: 18px;
    }

    .dp h1 {
        font-size: 54px;
        font-weight: 800;
        line-height: 1.15;
        margin: 0 0 18px;
    }

    .dp h2.dp-h2 {
        font-size: 40px;
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 14px;
    }

    .dp h1 span,
    .dp h2.dp-h2 span {
        color: var(--g);
    }

    .dp .lead {
        color: var(--mute);
        font-size: 16px;
        line-height: 1.7;
        max-width: 640px;
        margin: 0 auto 28px;
    }

    .dp .bg-soft {
        background: #f8fbff;
    }

    /* hero */
    .dp-hero {
        background: linear-gradient(180deg, #eaf8f3 0%, #f8fbff 100%);
        padding: 130px 0 70px !important;
        text-align: center;
    }

    .dp-crumb {
        font-size: 12px;
        color: var(--mute);
        margin-bottom: 22px;
    }

    .dp-btns {
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 26px;
    }

    .dp-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 26px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 15px;
        background: var(--g);
        color: #fff !important;
        border: 1px solid var(--g);
        text-decoration: none !important;
        transition: .25s;
        cursor: pointer;
    }

    .dp-btn:hover {
        background: var(--g2);
        transform: translateY(-2px);
    }

    .dp-btn.ghost {
        background: #fff;
        color: var(--ink) !important;
        border-color: var(--line);
    }

    .dp-btn.ghost:hover {
        border-color: var(--g);
    }

    .dp-btn.white {
        background: #fff;
        color: #000000a3 !important;
        border-color: #fff;
    }

    .dp-ticks {
        display: flex;
        gap: 26px;
        justify-content: center;
        flex-wrap: wrap;
        font-size: 13px;
        color: var(--mute);
    }

    .dp-tick::before,
    .dp-li::before {
        content: "✓";
        display: inline-grid;
        place-items: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--g);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        margin-right: 8px;
        flex: none;
    }

    .dp-usp {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-top: 44px;
        text-align: left;
    }

    /* cards */
    .dp-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 12px 34px -20px rgba(15, 23, 42, .25);
        transition: .25s;
        height: 100%;
    }

    .dp-card:hover {
        transform: translateY(-5px);
        border-color: rgba(24, 203, 150, 0.4);
    }

    .dp-card h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .dp-card p {
        font-size: 13.5px;
        line-height: 1.65;
        color: var(--mute);
        margin: 0;
    }

    .dp-num {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--g);
        color: #fff;
        font-weight: 700;
        display: grid;
        place-items: center;
        margin-bottom: 16px;
    }

    .dp-grid3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 44px;
    }

    .dp-grid4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
        margin-top: 44px;
    }

    .dp-grid2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 44px;
        text-align: left;
    }

    .dp-ico {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        color: var(--g2);
        display: grid;
        place-items: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .dp-best {
        display: block;
        margin-top: 14px;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--g2);
    }

    .dp-foot {
        margin-top: 28px;
        font-size: 13px;
        color: var(--ink);
        font-weight: 600;
    }

    /* job / job */
    .dp-job {
        border-radius: 20px;
        padding: 34px;
    }

    .dp-job.light {
        background: #fff;
        border: 1px solid var(--line);
    }

    .dp-job.dark {
        background: linear-gradient(135deg, var(--g), var(--g2));
        color: #fff;
    }

    .dp-job small {
        display: block;
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 12px;
        opacity: .8;
    }

    .dp-job h3 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .dp-job p {
        font-size: 14px;
        line-height: 1.7;
        margin: 0 0 14px;
        opacity: .9;
    }

    .dp-job ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .dp-job li {
        display: flex;
        align-items: center;
        font-size: 14px;
        font-weight: 600;
        padding: 7px 0;
    }

    .dp-job.dark li::before {
        content: "✓";
        width: 18px;
        height: 18px;
        border-radius: 50%;
        margin-bottom: 10px;
        color: white;
        font-size: 16px;
        display: inline-grid;
        place-items: center;
        margin-right: 10px;
        flex: none;
    }

    .dp-job.light li::before {
        content: "•";
        color: var(--g);
        font-size: 22px;
        margin-right: 10px;
        line-height: 1;
    }

    /* rows */
    .dp-rows {
        max-width: 760px;
        margin: 40px auto 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: left;
    }

    .dp-row {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 16px 20px;
        font-size: 14px;
        display: flex;
        align-items: flex-start;
    }

    .dp-row b {
        margin-right: 4px;
    }

    .dp-row span {
        color: var(--mute);
    }

    /* flow */
    .dp-flow {
        max-width: 360px;
        margin: 36px auto 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .dp-flow div {
        width: 100%;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        text-align: center;
    }

    .dp-flow div:last-child {
        background: var(--g);
        color: #fff;
        border-color: var(--g);
    }

    .dp-flow i {
        color: var(--g);
        font-style: normal;
        font-size: 20px;
        line-height: 1;
    }

    .dp-lines p {
        margin: 0 0 6px;
        font-size: 15px;
        color: var(--mute);
    }

    /* city */
    .dp-city {
        background: linear-gradient(135deg, var(--g), var(--g2));
        color: #fff;
        border-radius: 24px;
        padding: 54px 30px;
        text-align: center;
    }

    .dp-city h2 {
        font-size: 38px;
        font-weight: 800;
        margin: 0 0 14px;
    }

    .dp-city p {
        max-width: 640px;
        margin: 0 auto 24px;
        opacity: .92;
        line-height: 1.7;
    }

    /* revenue */
    .dp-steps {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin: 34px 0 20px;
    }

    .dp-steps div {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px 26px;
        font-weight: 800;
        font-size: 20px;
    }

    .dp-steps div:last-child {
        background: var(--g);
        color: #fff;
        border-color: var(--g);
        font-size: 15px;
    }

    .dp-steps i {
        color: var(--g);
        font-style: normal;
        font-size: 22px;
    }

    .dp-note {
        font-size: 12px;
        color: var(--mute);
        margin-top: 18px;
    }

    /* trust */
    .dp-trust {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 24px;
        padding: 46px 30px;
        text-align: center;
        box-shadow: 0 20px 50px -30px rgba(15, 23, 42, .3);
    }

    .dp-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        margin: 22px 0;
    }

    .dp-chips span {
        background: rgba(24, 203, 150, 0.1);
        color: var(--g2);
        font-weight: 700;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 30px;
    }

    /* form */
    .dp-form-wrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
    }

    .dp-form {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 20px 50px -25px rgba(15, 23, 42, .3);
    }

    .dp-form h4 {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .dp-form .sub {
        font-size: 12.5px;
        color: var(--mute);
        margin-bottom: 18px;
    }

    .dp-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .dp-form input,
    .dp-form textarea {
        width: 100%;
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13.5px;
        margin-bottom: 14px;
        outline: none;
    }

    .dp-form input:focus,
    .dp-form textarea:focus {
        border-color: var(--g);
    }

    .dp-form .two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .dp-form button {
        width: 100%;
        justify-content: center;
    }

    .dp-form .tiny {
        font-size: 11px;
        color: var(--mute);
        text-align: center;
        margin-top: 12px;
    }

    .dp-points {
        list-style: none;
        padding: 0;
        margin: 20px 0 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 14px;
    }

    .dp-points li {
        display: flex;
        align-items: center;
    }

    /* faq */
    .dp-faq {
        max-width: 760px;
        margin: 40px auto 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: left;
    }

    .dp-faq details {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 18px 22px;
    }

    .dp-faq summary {
        cursor: pointer;
        font-weight: 600;
        font-size: 14.5px;
        list-style: none;
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .dp-faq summary::-webkit-details-marker {
        display: none;
    }

    .dp-faq summary::after {
        content: "+";
        color: var(--mute);
        font-size: 20px;
        line-height: 1;
    }

    .dp-faq details[open] summary::after {
        content: "−";
    }

    .dp-faq details p {
        margin: 12px 0 0;
        font-size: 13.5px;
        line-height: 1.7;
        color: var(--mute);
    }

    /* final cta */
    .dp-final {
        background: linear-gradient(135deg, #1aa7ec, #0f7fc4);
        background: linear-gradient(135deg, var(--g), var(--g2));
        border-radius: 26px;
        padding: 64px 30px;
        text-align: center;
        color: #fff;
    }

    .dp-final h2 {
        font-size: 38px;
        font-weight: 800;
        margin: 0 0 14px;
    }

    .dp-final p {
        max-width: 560px;
        margin: 0 auto 26px;
        opacity: .92;
        line-height: 1.7;
    }

    @media (max-width: 991px) {
        .dp section {
            padding: 56px 0;
        }

        .dp h1 {
            font-size: 38px;
        }

        .dp h2.dp-h2,
        .dp-city h2,
        .dp-final h2 {
            font-size: 30px;
        }

        .dp-grid4 {
            grid-template-columns: repeat(2, 1fr);
        }

        .dp-grid3,
        .dp-usp {
            grid-template-columns: 1fr 1fr;
        }

        .dp-form-wrap,
        .dp-grid2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .dp h1 {
            font-size: 30px;
        }

        .dp-grid4,
        .dp-grid3,
        .dp-usp,
        .dp-form .two {
            grid-template-columns: 1fr;
        }

        .dp-steps div {
            width: 100%;
            text-align: center;
        }

        .dp-steps i {
            transform: rotate(90deg);
        }
    }

    /* Redesigned Reasons Section */
    .dp-reasons-sec {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        padding: 90px 0;
        position: relative;
    }

    .dp-reasons-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(43, 67, 155, 0.1);
        color: var(--primary-hover, #21347a);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 50px;
        margin-bottom: 18px;
        border: 1px solid rgba(43, 67, 155, 0.25);
    }

    .dp-reasons-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        max-width: 1000px;
        margin: 46px auto 0;
        text-align: left;
    }

    .dp-reason-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 28px;
        box-shadow: 0 10px 30px -15px rgba(15, 23, 42, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: flex-start;
        gap: 20px;
        position: relative;
        overflow: hidden;
    }

    .dp-reason-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--primary-color, #2b439b);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .dp-reason-card:hover {
        transform: translateY(-4px);
        border-color: rgba(43, 67, 155, 0.4);
        box-shadow: 0 20px 40px -15px rgba(43, 67, 155, 0.18);
    }

    .dp-reason-card:hover::before {
        opacity: 1;
    }

    .dp-reason-card.featured {
        grid-column: span 2;
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1.5px solid rgba(43, 67, 155, 0.35);
        padding: 30px 34px;
    }

    .dp-reason-card.featured::before {
        opacity: 1;
    }

    .dp-reason-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(43, 67, 155, 0.12);
        color: var(--primary-color, #2b439b);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .dp-reason-card:hover .dp-reason-icon {
        background: var(--primary-color, #2b439b);
        color: #ffffff;
        transform: scale(1.05);
    }

    .dp-reason-content {
        flex: 1;
    }

    .dp-reason-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dp-reason-desc {
        font-size: 14.5px;
        line-height: 1.65;
        color: #64748b;
        margin: 0;
    }

    .dp-badge-tag {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background: var(--primary-color, #2b439b);
        color: #ffffff;
        padding: 3px 10px;
        border-radius: 20px;
    }

    @media (max-width: 768px) {
        .dp-reasons-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .dp-reason-card.featured {
            grid-column: span 1;
            padding: 24px;
        }

        .dp-reason-card {
            padding: 20px;
            gap: 16px;
        }

        .dp-reason-icon {
            width: 44px;
            height: 44px;
            font-size: 18px;
        }

        .dp-reason-title {
            font-size: 16px;
        }
    }

    /* Section 8: Your Network -> Your Business Redesign */
    .dp-net-sec {
        background: #ffffff;
        padding: 95px 0;
        position: relative;
        overflow: hidden;
    }

    .dp-net-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-bottom: 60px;
        text-align: left;
    }

    .dp-net-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(43, 67, 155, 0.1);
        color: var(--primary-hover, #21347a);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 50px;
        margin-bottom: 20px;
        border: 1px solid rgba(43, 67, 155, 0.25);
    }

    .dp-net-title {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .dp-net-title span {
        color: var(--primary-color, #2b439b);
    }

    .dp-net-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 28px;
    }

    .dp-net-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 15px;
        color: #334155;
        font-weight: 600;
        transition: all 0.25s ease;
    }

    .dp-net-item:hover {
        background: #ffffff;
        border-color: rgba(43, 67, 155, 0.4);
        box-shadow: 0 8px 20px -8px rgba(43, 67, 155, 0.2);
        transform: translateX(4px);
    }

    .dp-net-item-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-color, #2b439b);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .dp-net-highlight {
        background: linear-gradient(135deg, var(--primary-hover, #21347a) 0%, var(--primary-color, #2b439b) 100%);
        color: #ffffff;
        padding: 22px 26px;
        border-radius: 16px;
        box-shadow: 0 14px 30px -10px rgba(43, 67, 155, 0.4);
    }

    .dp-net-highlight p {
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
        font-weight: 600;
    }

    /* Right Side Visual Graphic Card */
    .dp-net-graphic-card {
        background: linear-gradient(145deg, #f0fdf4 0%, #ffffff 100%);
        border: 1.5px solid rgba(43, 67, 155, 0.25);
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08);
        position: relative;
        text-align: center;
    }

    /* Flow Step Pipeline */
    .dp-net-pipeline-sec {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 40px 30px;
    }

    .dp-net-pipeline-title {
        text-align: center;
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 35px;
    }

    .dp-pipeline-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        position: relative;
    }

    .dp-pipeline-step {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 14px;
        text-align: center;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.06);
    }

    .dp-pipeline-step:hover {
        transform: translateY(-5px);
        border-color: var(--primary-color, #2b439b);
        box-shadow: 0 16px 30px -10px rgba(43, 67, 155, 0.25);
    }

    .dp-pipeline-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(43, 67, 155, 0.12);
        color: var(--primary-hover, #21347a);
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }

    .dp-pipeline-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(43, 67, 155, 0.1);
        color: var(--primary-color, #2b439b);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin: 0 auto 12px;
        transition: all 0.3s ease;
    }

    .dp-pipeline-step:hover .dp-pipeline-icon {
        background: var(--primary-color, #2b439b);
        color: #ffffff;
    }

    .dp-pipeline-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
    }

    .dp-pipeline-step.final {
        /* background: linear-gradient(135deg, var(--primary-hover, #21347a) 0%, var(--primary-color, #2b439b) 100%); */
        border: 1px solid #e2e8f0;
    }

    .dp-pipeline-step.final .dp-pipeline-num {
        background: rgb(16 180 132 / 12%);
        color: var(--primary-color, #2b439b);
    }

    .dp-pipeline-step.final .dp-pipeline-icon {
        background: rgb(16 180 132 / 12%);
        color: var(--primary-color, #2b439b);
    }

    .dp-pipeline-step.final .dp-pipeline-label {
        color: #000;
    }

    .dp-pipeline-arrow {
        position: absolute;
        right: -13px;
        top: 50%;
        transform: translateY(-50%);
        width: 26px;
        height: 26px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 50%;
        color: var(--primary-color, #2b439b);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        z-index: 2;
    }

    @media (max-width: 991px) {
        .dp-net-container {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .dp-pipeline-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .dp-pipeline-arrow {
            display: none;
        }

        .dp-net-title {
            font-size: 30px;
        }
    }

    @media (max-width: 575px) {
        .dp-pipeline-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Section 9: City-Wise Opportunity - Ambient Light & Pastel Gradient INSIDE the Box */
    .dp-city-sec {
        background: #ffffff;
        padding: 90px 0;
        position: relative;
    }

    .dp-city-wrap {
        position: relative;
        z-index: 1;
    }

    .dp-city {
        background: linear-gradient(135deg, #e6fcf5 0%, #f0fdf4 40%, #f3e8ff52 100%);
        border: 1.5px solid rgba(43, 67, 155, 0.35);
        border-radius: 32px;
        padding: 64px 40px;
        text-align: center;
        color: #0f172a;
        box-shadow:
            0 30px 70px -15px rgba(43, 67, 155, 0.25),
            0 15px 35px -10px rgba(124, 58, 237, 0.18);
        position: relative;
        overflow: hidden;
        /* max-width: 960px; */
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    /* Ambient Glowing Light Orbs INSIDE the Box (Light Green Mint Glow) */
    .dp-city::before {
        content: '';
        position: absolute;
        width: 420px;
        height: 420px;
        top: -70px;
        left: -70px;
        background: radial-gradient(circle, rgb(19 206 150 / 7%) 0%, rgb(15 167 123 / 8%) 50%, transparent 70%);
        filter: blur(45px);
        pointer-events: none;
        z-index: 0;
    }

    .dp-city::after {
        content: '';
        position: absolute;
        width: 440px;
        height: 440px;
        bottom: -70px;
        right: -70px;
        background: radial-gradient(circle, rgb(39 68 150 / 7%) 0%, rgb(19 206 150 / 28%) 50%, transparent 70%);
        filter: blur(55px);
        pointer-events: none;
        z-index: 0;
    }

    .dp-city:hover {
        transform: translateY(-4px);
        box-shadow:
            0 35px 80px -15px rgba(149, 88, 236, 0.28),
            0 20px 45px -10px rgba(43, 67, 155, 0.25);
    }

    .dp-city-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgb(45 67 153 / 9%);
        color: #274796;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 50px;
        margin-bottom: 22px;
        border: 1px solid rgb(47 66 159 / 72%);
        position: relative;
        z-index: 1;
    }

    .dp-city h2 {
        font-size: 44px;
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 18px;
        color: #0f172a;
        letter-spacing: -0.5px;
        position: relative;
        z-index: 1;
    }

    .dp-city h2 .gradient-text {
        background: linear-gradient(135deg, var(--primary-color, #2b439b) 0%, var(--primary-color, #2b439b) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .dp-city p {
        max-width: 680px;
        margin: 0 auto 32px;
        color: #475569;
        font-size: 16.5px;
        line-height: 1.75;
        font-weight: 450;
        position: relative;
        z-index: 1;
    }

    .dp-city p b {
        color: #0f172a;
        font-weight: 700;
    }

    .dp-city-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--primary-color, #2b439b) 0%, var(--primary-hover, #21347a) 100%);
        color: #ffffff !important;
        font-size: 16px;
        font-weight: 700;
        padding: 16px 36px;
        border-radius: 14px;
        text-decoration: none !important;
        box-shadow: 0 12px 30px -8px rgba(43, 67, 155, 0.45);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        position: relative;
        z-index: 1;
    }

    .dp-city-btn:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 18px 38px -8px rgba(43, 67, 155, 0.6);
        background: linear-gradient(135deg, var(--primary-hover, #21347a) 0%, var(--primary-color, #2b439b) 100%);
    }

    @media (max-width: 991px) {
        .dp-city {
            padding: 44px 24px;
            border-radius: 24px;
        }

        .dp-city h2 {
            font-size: 32px;
        }

        .dp-city p {
            font-size: 15px;
        }
    }

    /* 12. FINAL CTA BANNER REDESIGN - ULTRA PROFESSIONAL */
    .dp-final-sec {
        padding: 40px 0 100px;
    }

    .dp-final {
            background: linear-gradient(135deg, rgba(24, 203, 150, 0.08) 0%, rgba(24, 203, 150, 0.65) 50%, rgba(43, 67, 155, 0.04) 100%);
        border-radius: 32px;
        padding: 80px 48px;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 80px -20px rgba(15, 23, 42, 0.4), 0 15px 40px -15px rgba(43, 67, 155, 0.3);
        border: 1.5px solid rgba(43, 67, 155, 0.25);
    }

    /* Ambient Glow Behind Text */
    .dp-final::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        background: radial-gradient(circle, rgba(43, 67, 155, 0.35) 0%, rgba(15, 167, 123, 0.1) 50%, transparent 70%);
        filter: blur(60px);
        pointer-events: none;
        z-index: 0;
    }

    /* Subtle Decorative Grid Lines */
    .dp-final::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
        background-size: 32px 32px;
        opacity: 0.6;
        pointer-events: none;
        z-index: 0;
    }

    .dp-final-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }

    .dp-final-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(43, 67, 155, 0.15);
        color: var(--primary-color, #2b439b);
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 8px 22px;
        border-radius: 50px;
        margin-bottom: 24px;
        border: 1px solid rgba(43, 67, 155, 0.3);
    }

    .dp-final h2 {
        font-size: 46px;
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 20px;
        color: #000000a3;
        letter-spacing: -0.5px;
    }

    .dp-final h2 .gradient-text {
        background: linear-gradient(135deg, var(--primary-color, #2b439b) 0%, var(--secondary-color, #18cb96) 50%, #60a5fa 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .dp-final p {
        font-size: 17.5px;
        line-height: 1.7;
        color: #000000a3;
        margin: 0 auto 32px;
        max-width: 620px;
        font-weight: 400;
    }

    .dp-final-tags {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 36px;
        font-size: 14px;
        font-weight: 600;
        color: #94a3b8;
    }

    .dp-final-tags span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #e2e8f0;
    }

    .dp-final-tags i {
        color: var(--primary-color, #2b439b);
    }

    .dp-final-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, var(--primary-color, #2b439b) 0%, var(--primary-hover, #21347a) 100%);
        color: #ffffff !important;
        font-size: 17px;
        font-weight: 700;
        padding: 18px 42px;
        border-radius: 14px;
        text-decoration: none !important;
        box-shadow: 0 14px 35px -8px rgba(43, 67, 155, 0.5);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
    }

    .dp-final-btn:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 20px 45px -8px rgba(43, 67, 155, 0.7);
        background: linear-gradient(135deg, var(--primary-hover, #21347a) 0%, var(--primary-color, #2b439b) 100%);
    }

    .dp-final-btn i {
        transition: transform 0.2s ease;
    }

    .dp-final-btn:hover i {
        transform: translateX(4px);
    }

    @media (max-width: 991px) {
        .dp-final {
            padding: 56px 24px;
            border-radius: 24px;
        }

        .dp-final h2 {
            font-size: 32px;
        }

        .dp-final p {
            font-size: 15.5px;
        }
    }
</style>

<main class="dp">

    <!-- 1. HERO -->
    <section class="dp-hero">
        <div class="dp-wrap">

            <span class="pill">Insuraa Distribution Partner Program</span>
            <h1>Bring a Lead , We Power the Platform , You Grow the Business</h1>
            <p class="lead">Connect insurance agents and agencies with Insuraa — and build your own insurance-tech distribution business with the support of our technology, product and partner team</p>
            <div class="dp-btns">
                <a href="#dp-apply" class="dp-btn">Become a Distribution Partner</a>
                <a href="#dp-how" class="dp-btn ghost">How It Works</a>
            </div>
            <div class="dp-usp">
                <div class="dp-card">
                    <h3>Low Infrastructure</h3>
                    <p>No need to build your own software.</p>
                </div>
                <div class="dp-card">
                    <h3>Insurance-Focused Product</h3>
                    <p>Built specifically for insurance professionals.</p>
                </div>
                <div class="dp-card">
                    <h3>Recurring Revenue Opportunity</h3>
                    <p>Build a growing customer base with Insuraa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. HOW IT WORKS -->
    <section id="dp-how">
        <div class="dp-wrap center">
            <span class="pill">How It Works</span>
            <h2 class="dp-h2">Build Your Insuraa Business <span>in 3 Simple Steps</span></h2>
            <p class="lead">You bring the relationships. Insuraa gives you the technology, platform and support to build
                your market.</p>
            <div class="dp-grid3" style="text-align:left;">
                <div class="dp-card">
                    <div class="dp-num">1</div>
                    <h3>Become a Partner</h3>
                    <p>Apply to become an Insuraa Distribution Partner. Get access to the resources and tools you need
                        to introduce Insuraa to insurance professionals.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-num">2</div>
                    <h3>Introduce Insuraa</h3>
                    <p>Connect Insuraa with insurance agents, agencies, brokers and insurance teams in your network.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-num">3</div>
                    <h3>Grow Your Customer Base</h3>
                    <p>Convert businesses into Insuraa customers and build a growing software distribution business with
                        recurring revenue potential.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. YOUR EXPERTISE, OUR TECHNOLOGY -->
    <section class="bg-soft">
        <div class="dp-wrap center">
            <span class="pill">Your Expertise, Our Technology</span>
            <h2 class="dp-h2">You Build the Relationships <span>Insuraa Powers the Business</span></h2>
            <p class="lead">You don't need to develop an insurance software platform from scratch</p>
            <div class="dp-grid2">
                <div class="dp-job light">
                    <small>Your Job</small>
                    <h3>Build the Network</h3>
                    <p>Use your existing relationships with:</p>
                    <ul>
                        <li>Insurance Agents</li>
                        <li>Insurance Agencies</li>
                        <li>Brokers</li>
                        <li>Financial Advisors</li>
                        <li>Insurance Consultants</li>
                        <li>Local Business Networks</li>
                    </ul>
                    <p style="margin-top:14px;">Introduce them to Insuraa and create new business opportunities.</p>
                </div>
                <div class="dp-job dark">
                    <small>Insuraa's Job</small>
                    <h2 style="color: #fff">Power the Technology</h2>
                    <p>Insuraa provides:</p>
                    <ul>
                        <li>AI-powered Insurance Management Software</li>
                        <li>Product &amp; Feature Support</li>
                        <li>Demo &amp; Product Assistance</li>
                        <li>Technical Support</li>
                        <li>Partner Dashboard</li>
                        <li>Marketing Resources</li>
                        <li>Continuous Product Improvements</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. WHO CAN JOIN -->
    <section>
        <div class="dp-wrap center">
            <span class="pill">Who Can Join?</span>
            <h2 class="dp-h2">If You Know Insurance Professionals, <span>You Can Build With Insuraa</span></h2>
            <p class="lead">You don't need to be a software developer. If you have a strong professional network in
                insurance or financial services, the Insuraa Distribution Partner Program can help you turn those
                relationships into a technology business opportunity.</p>
            <div class="dp-grid3" style="text-align:left;">
                <div class="dp-card">
                    <div class="dp-ico">🛡️</div>
                    <h3>Insurance Professionals</h3>
                    <p>Already connected with agents and agencies? Introduce them to Insuraa.</p><span
                        class="dp-best">Best fit for: Insurance industry networks</span>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">🏢</div>
                    <h3>Agency Owners</h3>
                    <p>Know other insurance professionals who need better software?</p><span class="dp-best">Best fit
                        for: Insurance agency networks</span>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">💼</div>
                    <h3>Financial Advisors</h3>
                    <p>Help your professional network adopt better technology for insurance management.</p><span
                        class="dp-best">Best fit for: Financial &amp; insurance networks</span>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📊</div>
                    <h3>Business Consultants</h3>
                    <p>Add an insurance technology solution to your existing B2B services.</p><span class="dp-best">Best
                        fit for: Business consultants &amp; advisors</span>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">💻</div>
                    <h3>Software &amp; IT Professionals</h3>
                    <p>Expand your portfolio with an insurance-focused SaaS product.</p><span class="dp-best">Best fit
                        for: Software resellers &amp; IT networks</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WHAT YOU GET -->
    <section class="bg-soft">
        <div class="dp-wrap center">
            <span class="pill">What You Get</span>
            <h2 class="dp-h2">Everything You Need to Build <span>Your Insuraa Distribution Business</span></h2>
            <div class="dp-grid4" style="text-align:left;">
                <div class="dp-card">
                    <div class="dp-ico">🗂️</div>
                    <h3>Dedicated Distributor Panel</h3>
                    <p>Manage your leads, demos, customers and business activity from one place.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">👥</div>
                    <h3>Lead Management</h3>
                    <p>Add potential customers and keep track of every opportunity.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">🎯</div>
                    <h3>Demo Tracking</h3>
                    <p>Track demo status and know where every prospect stands.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">🤝</div>
                    <h3>Closed Deal Tracking</h3>
                    <p>Monitor converted customers and your business performance.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📞</div>
                    <h3>Sales Support</h3>
                    <p>Get product and sales assistance from the Insuraa team.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">🛠️</div>
                    <h3>Technical Support</h3>
                    <p>Our team supports you with product-related technical requirements.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📣</div>
                    <h3>Marketing Resources</h3>
                    <p>Get product information and marketing material to help you approach your market.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">🔁</div>
                    <h3>Recurring Revenue Opportunity</h3>
                    <p>Build a growing customer portfolio and participate in the agreed recurring revenue structure.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. WHY YOUR CUSTOMER WILL SAY YES -->
    <section class="dp-reasons-sec">
        <div class="dp-wrap center">
            <span class="dp-reasons-pill">
                <i class="fas fa-check-circle"></i> Why Your Customer Will Say Yes
            </span>
            <h2 class="dp-h2">Give Your Customers a <span>Product They Actually Need</span></h2>
            <p class="lead">Your success depends on your customers seeing real value in Insuraa. That's why Insuraa is
                built around the everyday problems insurance professionals face.</p>

            <div class="dp-reasons-grid">
                <!-- Featured Top Card -->
                <div class="dp-reason-card featured">
                    <div class="dp-reason-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">
                            One Unified Platform <span class="dp-badge-tag">All-In-One</span>
                        </div>
                        <p class="dp-reason-desc">Policies, customers, renewals, documents, agents, reports, and
                            complete agency automation in one powerful, centralized solution.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">AI-Powered Policy Management</div>
                        <p class="dp-reason-desc">Upload policy documents and leverage AI to extract policy data, dates,
                            and client details instantly without manual entry.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">Never Miss Renewals</div>
                        <p class="dp-reason-desc">Automated tracking for upcoming policy renewals, premium due dates,
                            and client follow-up notifications.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">Customer Relationship CRM</div>
                        <p class="dp-reason-desc">Complete 360-degree view of client history, active policy portfolios,
                            communication records, and next actions.</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">WhatsApp Automation</div>
                        <p class="dp-reason-desc">Send instant policy updates, renewal reminders, greeting cards, and
                            reports directly to clients on WhatsApp.</p>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">Agent &amp; Customer Mobile Apps</div>
                        <p class="dp-reason-desc">Provide field agents and policyholders convenient, on-the-go mobile
                            access to policy info and services.</p>
                    </div>
                </div>

                <!-- Card 7 -->
                <div class="dp-reason-card">
                    <div class="dp-reason-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <div class="dp-reason-content">
                        <div class="dp-reason-title">Fully Customizable</div>
                        <p class="dp-reason-desc">Adapt workflows, custom fields, commission structures, reports, and
                            modules to match specific agency requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. WHY INSURAA -->
    <section class="bg-soft">
        <div class="dp-wrap center">
            <span class="pill">Why Insuraa</span>
            <h2 class="dp-h2">More Than Software. <span>A Technology Partner for Insurance Businesses.</span></h2>
            <p class="lead">Insuraa is designed around the way insurance professionals actually work.</p>
            <div class="dp-grid3" style="text-align:left;">
                <div class="dp-card">
                    <div class="dp-ico">🤖</div>
                    <h3>AI-Powered</h3>
                    <p>Use AI to reduce repetitive policy data entry and improve efficiency.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📋</div>
                    <h3>Insurance-Focused</h3>
                    <p>Built around insurance policies, customers, renewals and agency operations.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📱</div>
                    <h3>Mobile Ready</h3>
                    <p>Agent and customer mobile applications.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">⚙️</div>
                    <h3>Customizable</h3>
                    <p>Your customer's workflow doesn't have to fit into a rigid SaaS model.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">💬</div>
                    <h3>Automation</h3>
                    <p>Connect customer communication and renewal workflows.</p>
                </div>
                <div class="dp-card">
                    <div class="dp-ico">📈</div>
                    <h3>Continuously Evolving</h3>
                    <p>Insuraa continues to improve with new features, workflows and integrations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. YOUR NETWORK -> YOUR BUSINESS -->
    <section class="dp-net-sec">
        <div class="dp-wrap">
            <div class="dp-net-container">
                <!-- Left Content Column -->
                <div class="dp-net-left">
                    <span class="dp-net-badge">
                        <i class="fas fa-network-wired"></i> Your Network → Your Business
                    </span>
                    <h2 class="dp-net-title">Your Network Is <span>More Valuable Than You Think.</span></h2>

                    <div class="dp-net-list">
                        <div class="dp-net-item">
                            <div class="dp-net-item-icon"><i class="fas fa-check"></i></div>
                            <span>You already know insurance agents in your region.</span>
                        </div>
                        <div class="dp-net-item">
                            <div class="dp-net-item-icon"><i class="fas fa-check"></i></div>
                            <span>You already connect with agency owners &amp; brokers.</span>
                        </div>
                        <div class="dp-net-item">
                            <div class="dp-net-item-icon"><i class="fas fa-check"></i></div>
                            <span>You already have relationships with financial &amp; business professionals.</span>
                        </div>
                    </div>

                    <div class="dp-net-highlight">
                        <p><i class="fas fa-rocket me-2"></i> <b>Insuraa gives you the AI technology platform</b> —
                            around which you can build a high-growth, recurring revenue distribution business.</p>
                    </div>
                </div>

                <!-- Right Graphic Diagram Column -->
                <div class="dp-net-right">
                    <div class="dp-net-graphic-card">
                        <svg viewBox="0 0 500 340" width="100%" height="auto" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="gradBg" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#18cb96" stop-opacity="0.1" />
                                    <stop offset="100%" stop-color="#2b439b" stop-opacity="0.2" />
                                </linearGradient>
                                <linearGradient id="gradNode" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#18cb96" />
                                    <stop offset="100%" stop-color="#2b439b" />
                                </linearGradient>
                                <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                                    <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#0f172a"
                                        flood-opacity="0.12" />
                                </filter>
                            </defs>

                            <!-- Background card shapes -->
                            <rect x="10" y="10" width="480" height="320" rx="20" fill="url(#gradBg)" stroke="#18cb96"
                                stroke-opacity="0.3" stroke-width="1.5" />

                            <!-- Connecting Lines -->
                            <path d="M140,90 L250,170 M140,170 L250,170 M140,250 L250,170" stroke="#18cb96"
                                stroke-width="2.5" stroke-dasharray="6,4" stroke-opacity="0.7" />
                            <path d="M250,170 L370,170" stroke="#2b439b" stroke-width="3" />

                            <!-- Left Network Nodes -->
                            <g filter="url(#shadow)">
                                <rect x="30" y="65" width="130" height="48" rx="12" fill="#ffffff" />
                                <circle cx="54" cy="89" r="14" fill="#18cb96" fill-opacity="0.15" />
                                <text x="54" y="93" font-family="Inter, sans-serif" font-size="12" text-anchor="middle"
                                    fill="#18cb96">🤝</text>
                                <text x="76" y="93" font-family="Inter, sans-serif" font-size="12" font-weight="700"
                                    fill="#0f172a">Agents</text>
                            </g>

                            <g filter="url(#shadow)">
                                <rect x="30" y="146" width="130" height="48" rx="12" fill="#ffffff" />
                                <circle cx="54" cy="170" r="14" fill="#18cb96" fill-opacity="0.15" />
                                <text x="54" y="174" font-family="Inter, sans-serif" font-size="12" text-anchor="middle"
                                    fill="#18cb96">🏢</text>
                                <text x="76" y="174" font-family="Inter, sans-serif" font-size="12" font-weight="700"
                                    fill="#0f172a">Agencies</text>
                            </g>

                            <g filter="url(#shadow)">
                                <rect x="30" y="226" width="130" height="48" rx="12" fill="#ffffff" />
                                <circle cx="54" cy="250" r="14" fill="#18cb96" fill-opacity="0.15" />
                                <text x="54" y="254" font-family="Inter, sans-serif" font-size="12" text-anchor="middle"
                                    fill="#18cb96">💼</text>
                                <text x="76" y="254" font-family="Inter, sans-serif" font-size="12" font-weight="700"
                                    fill="#0f172a">Brokers</text>
                            </g>

                            <!-- Center Node: Insuraa Logo -->
                            <g filter="url(#shadow)">
                                <circle cx="250" cy="170" r="54" fill="#ffffff" stroke="#18cb96" stroke-width="3" />
                                <circle cx="250" cy="170" r="48" fill="rgba(43, 67, 155, 0.05)" />
                                <image href="<?php echo base_url('assets/insuraa.png'); ?>"
                                    xlink:href="<?php echo base_url('assets/insuraa.png'); ?>" x="205" y="140"
                                    width="90" height="60" preserveAspectRatio="xMidYMid meet" />
                            </g>

                            <!-- Right Output Node: Recurring Revenue -->
                            <g filter="url(#shadow)">
                                <rect x="330" y="140" width="135" height="60" rx="16" fill="#ffffff" stroke="#18cb96"
                                    stroke-width="2" />
                                <circle cx="358" cy="170" r="16" fill="#18cb96" />
                                <text x="358" y="175" font-family="Inter, sans-serif" font-size="14" font-weight="800"
                                    text-anchor="middle" fill="#ffffff">₹</text>
                                <text x="382" y="165" font-family="Inter, sans-serif" font-size="11" font-weight="800"
                                    fill="#0f172a">RECURRING</text>
                                <text x="382" y="179" font-family="Inter, sans-serif" font-size="11" font-weight="800"
                                    fill="#18cb96">REVENUE</text>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Bottom Horizontal 5-Step Process Pipeline -->
            <div class="dp-net-pipeline-sec">
                <h3 class="dp-net-pipeline-title">How Your Network Transforms Into a Growth Business</h3>
                <div class="dp-pipeline-grid">
                    <!-- Step 1 -->
                    <div class="dp-pipeline-step">
                        <div class="dp-pipeline-num">1</div>
                        <div class="dp-pipeline-icon"><i class="fas fa-users"></i></div>
                        <div class="dp-pipeline-label">Your Network</div>
                        <div class="dp-pipeline-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <!-- Step 2 -->
                    <div class="dp-pipeline-step">
                        <div class="dp-pipeline-num">2</div>
                        <div class="dp-pipeline-icon"><i class="fas fa-cubes"></i></div>
                        <div class="dp-pipeline-label">Insuraa Platform</div>
                        <div class="dp-pipeline-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <!-- Step 3 -->
                    <div class="dp-pipeline-step">
                        <div class="dp-pipeline-num">3</div>
                        <div class="dp-pipeline-icon"><i class="fas fa-building"></i></div>
                        <div class="dp-pipeline-label">Insurance Businesses</div>
                        <div class="dp-pipeline-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <!-- Step 4 -->
                    <div class="dp-pipeline-step">
                        <div class="dp-pipeline-num">4</div>
                        <div class="dp-pipeline-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="dp-pipeline-label">Growing Customer Base</div>
                        <div class="dp-pipeline-arrow"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <!-- Step 5 (Final) -->
                    <div class="dp-pipeline-step final">
                        <div class="dp-pipeline-num">5</div>
                        <div class="dp-pipeline-icon"><i class="fas fa-coins"></i></div>
                        <div class="dp-pipeline-label">Recurring Revenue Opportunity</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. CITY-WISE OPPORTUNITY -->
    <section class="dp-city-sec">
        <div class="dp-wrap dp-city-wrap">
            <div class="dp-city">
                <span class="dp-city-pill">
                    <i class="fas fa-map-marker-alt"></i> City-Wise Opportunity
                </span>
                <h2>One City. One Strong Network.<br><span class="gradient-text">One Insuraa Partner.</span></h2>
                <p><b>Build Your Insuraa Network in Your City.</b> Insurance professionals in every city are looking for
                    better ways to manage their customers, policies, and renewals. Become the local technology partner
                    helping them move from manual processes to modern insurance management.</p>
                <a href="#dp-apply" class="dp-city-btn">Check Partner Availability in My City <i
                        class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>

    <!-- 10. RECURRING REVENUE -->
    <section>
        <div class="dp-wrap center">
            <span class="pill">Recurring Revenue</span>
            <h2 class="dp-h2">Build a Customer Base <span>That Can Grow With You</span></h2>
            <div class="dp-steps">
                <div>10 Customers</div><i>→</i>
                <div>50 Customers</div><i>→</i>
                <div>100 Customers</div><i>→</i>
                <div>Growing Recurring Revenue Portfolio</div>
            </div>
            <p class="lead" style="margin-bottom:8px;">Every new insurance business you bring onto Insuraa can become
                part of your growing customer portfolio.</p>
            <p class="dp-foot">More Customers → Larger Network → Greater Revenue Potential</p>
            <p class="dp-note">Revenue share, commission, pricing and renewal terms are subject to the applicable
                Insuraa partner agreement.</p>
        </div>
    </section>

    <!-- 11. SUPPORT -->
    <section class="bg-soft">
        <div class="dp-wrap center">
            <span class="pill">Support</span>
            <h2 class="dp-h2">You're Not <span>Building Alone</span></h2>
            <div class="dp-grid3" style="text-align:left;">
                <div class="dp-card">
                    <h3>Sales Support</h3>
                    <p>Get assistance when introducing Insuraa to potential customers.</p>
                </div>
                <div class="dp-card">
                    <h3>Product Training</h3>
                    <p>Understand the platform and confidently explain its capabilities.</p>
                </div>
                <div class="dp-card">
                    <h3>Technical Support</h3>
                    <p>Get assistance with product and technical requirements.</p>
                </div>
                <div class="dp-card">
                    <h3>Marketing Support</h3>
                    <p>Access product information and marketing resources.</p>
                </div>
                <div class="dp-card">
                    <h3>Partner Support</h3>
                    <p>Work directly with the Insuraa team as you grow your distribution business.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. TRUST -->
    <section>
        <div class="dp-wrap">
            <div class="dp-trust">
                <span class="pill">Trust</span>
                <h2 class="dp-h2">Built for the Insurance Industry. <span>Designed for Long-Term Growth.</span></h2>
                <p class="lead" style="margin-bottom:0;">Insuraa combines:</p>
                <div class="dp-chips">
                    <span>Insurance
                        Expertise</span><span>AI</span><span>Automation</span><span>CRM</span><span>Mobile</span><span>Customization</span>
                </div>
                <p class="lead">into one technology platform.</p>
                <p style="font-size:20px;font-weight:800;margin:0;">You Focus on Growing the Network. <span
                        style="color:var(--g);">Insuraa Keeps the Technology Moving.</span></p>
            </div>
        </div>
    </section>

    <!-- 13. FINAL CTA + FORM -->
    <section class="bg-soft" id="dp-apply">
        <div class="dp-wrap">
            <div class="dp-form-wrap">
                <div>
                    <span class="pill">Become a Partner</span>
                    <h2 class="dp-h2">Ready to Turn Your Insurance Network <span>Into a Business Opportunity?</span>
                    </h2>
                    <p style="color:var(--mute);line-height:1.7;font-size:15px;">Become an Insuraa Distribution Partner
                        and help insurance professionals in your market move to a smarter, AI-powered insurance
                        management platform.</p>
                    <ul class="dp-points">
                        <li class="dp-li">Talk to Our Partner Team</li>
                        <li class="dp-li">Product training &amp; support</li>
                        <li class="dp-li">Dedicated Distributor Panel</li>
                    </ul>
                </div>
               <div class="dp-form">
                  <h4>Sign up in 2 minutes</h4>
                  <div class="sub">Tell us a little about you. We'll take it from there.</div>
                  <form id="dpPartnerForm">
                      <label>Full name*</label>
                      <input type="text" id="dp_name" placeholder="Your name" required>

                      <label>Mobile number*</label>
                      <input type="tel" id="dp_mobile" placeholder="10-digit number" required>

                      <label>City*</label>
                      <input type="text" id="dp_city" placeholder="Start typing to search for your city" required>

                      <label>Company / firm name (optional)</label>
                      <input type="text" id="dp_company" placeholder="If you represent a business">

                      <button type="submit" class="dp-btn">Become a Partner</button>
                      <div class="tiny">By signing up you agree to our Terms &amp; Privacy Policy. We'll only contact
                          you about the partner program.</div>
                  </form>
              </div>
            </div>
        </div>
    </section>

    <!-- 14. FAQ -->
    <section>
        <div class="dp-wrap center">
            <span class="pill">FAQ</span>
            <h2 class="dp-h2">Everything You <span>Might Be Wondering</span></h2>
            <div class="dp-faq">
                <details>
                    <summary>What is the Insuraa Distribution Partner Program?</summary>
                    <p>It is a partner program that enables individuals and businesses with insurance industry networks
                        to introduce Insuraa's insurance management software to insurance professionals and build a
                        software distribution business.</p>
                </details>
                <details>
                    <summary>Who can become an Insuraa Distribution Partner?</summary>
                    <p>Insurance professionals, agency owners, financial advisors, business consultants, software/IT
                        professionals and entrepreneurs with relevant professional networks can apply.</p>
                </details>
                <details>
                    <summary>Do I need to develop software?</summary>
                    <p>No. Insuraa provides the software platform. Partners focus on developing relationships,
                        generating opportunities and growing their customer network.</p>
                </details>
                <details>
                    <summary>Do I need technical knowledge?</summary>
                    <p>Technical expertise is not required to understand the core Insuraa platform. Product training and
                        support are available to partners.</p>
                </details>
                <details>
                    <summary>What tools do partners get?</summary>
                    <p>Partners can receive access to distributor tools for managing leads, demos, closed deals and
                        business activity, according to the applicable partner plan.</p>
                </details>
                <details>
                    <summary>Does Insuraa provide marketing support?</summary>
                    <p>Insuraa can provide product information and marketing resources to help partners present the
                        platform to potential customers.</p>
                </details>
                <details>
                    <summary>How does the revenue model work?</summary>
                    <p>Partners can earn according to the agreed commission/revenue-sharing structure. Exact commercial
                        terms are provided during partner onboarding.</p>
                </details>
                <details>
                    <summary>Is city exclusivity available?</summary>
                    <p>City or territory exclusivity depends on the specific partner agreement and applicable
                        conditions.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- FINAL BANNER -->
    <section style="padding-top:0;">
        <div class="dp-wrap">
            <div class="dp-final">
                <h2>Your Network. Your Market.<br>Your Business. Powered by Insuraa.</h2>
                <p>Become an Insuraa Distribution Partner and start building your insurance-tech business today.</p>
                <a href="#dp-apply" class="dp-btn white">Become an Insuraa Distribution Partner →</a>
            </div>
        </div>
    </section>
</main>

<script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
   function dpToast(message, type) {
    Toastify({
        text: message, duration: 3000, gravity: "top", position: "right", stopOnFocus: true,
        style: { background: type === 'error' ? "linear-gradient(to right, #ff5f6d, #ffc371)" : "linear-gradient(to right, #2b439b, #18cb96)" }
    }).showToast();
}
    $(document).on('submit', '#dpPartnerForm', function (e) {
    e.preventDefault();

    var name = $('#dp_name').val().trim();
    var mobile = $('#dp_mobile').val().trim();
    var city = $('#dp_city').val().trim();
    var company = $('#dp_company').val().trim();

    if (!name || !mobile || !city) {
        dpToast('Please enter your name, mobile number and city.', 'error');
        return;
    }

    // WhatsApp redirect: +91 70162 68071
    var waText = "Hello Insuraa, I want to become a Distribution Partner.\n" +
        "Name: " + name + "\n" +
        "Mobile: " + mobile + "\n" +
        "City: " + city +
        (company ? "\nCompany: " + company : "");
    var waUrl = "https://wa.me/917016268071?text=" + encodeURIComponent(waText);

    function goWhatsApp() {
        setTimeout(function () {
            window.location.href = waUrl;
        }, 1200);
    }

    $.ajax({
        url: "https://crm.insuraa.in/add-demo-lead",
        type: "POST",
        dataType: "json",
        data: {
            name: name,
            mobile: mobile,
            company: company,
            city: city,
            message: "Distribution Partner Program application."
        },
        success: function (response) {
            if (response.status) {
                $('#dpPartnerForm')[0].reset();
                dpToast(response.message, 'success');
            } else {
                dpToast(response.message, 'error');
            }
            goWhatsApp();
        },
        error: function () {
            dpToast('Redirecting to WhatsApp...', 'success');
            goWhatsApp();
        }
    });
});
</script>