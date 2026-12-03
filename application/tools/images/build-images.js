/**
 * Builds the homepage / Open Graph images from REAL Insuraa screens only:
 *   - assets/website/imgs/solutions/*.webp  ("Sample data" recreations of real screens)
 *   - assets/insuraa/new_image/Software_image_14.png (real screen, no customer data)
 * Nothing here invents a screen, data, person or logo. Compositions are plain
 * HTML/CSS frames, crops and numbered markers, rendered with headless Chrome.
 *
 * Build tool only, never loaded by the website. Run from the repo root:
 *   NODE_PATH=<dir with puppeteer-core and sharp node_modules> node application/tools/images/build-images.js
 * Requires Google Chrome (path below) and the npm packages puppeteer-core and sharp
 * installed OUTSIDE the repo.
 *
 * Output: assets/website/imgs/home/ (WebP + AVIF) and assets/website/imgs/og/.
 */
const path = require('path');
const fs = require('fs');
const puppeteer = require('puppeteer-core');
const sharp = require('sharp');

const ROOT = path.resolve(__dirname, '../../..');
const SRC = path.join(ROOT, 'assets/website/imgs/solutions');
const REAL = path.join(ROOT, 'assets/insuraa/new_image');
const FONTS = path.join(ROOT, 'assets/website/fonts');
const OUT = path.join(ROOT, 'assets/website/imgs/home');
const OUT_OG = path.join(ROOT, 'assets/website/imgs/og');
const CHROME = process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const BRAND = '#2b439b';
const MINT = '#18cb96';

const fileUrl = (p) => 'file:///' + encodeURI(p.replace(/\\/g, '/'));
const TMP = fs.mkdtempSync(path.join(require('os').tmpdir(), 'insuraa-img-'));
let tmpN = 0;
fs.mkdirSync(OUT, { recursive: true });
fs.mkdirSync(OUT_OG, { recursive: true });

const page = (w, h, body, extraCss = '') => `<!doctype html><html><head><meta charset="utf-8"><style>
@font-face{font-family:NotoGu;src:url('${fileUrl(path.join(FONTS, 'noto-sans-gujarati-var.woff2'))}') format('woff2');font-weight:100 900}
@font-face{font-family:NotoHi;src:url('${fileUrl(path.join(FONTS, 'noto-sans-devanagari-var.woff2'))}') format('woff2');font-weight:100 900}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:${w}px;height:${h}px;background:transparent;overflow:hidden;font-family:"Segoe UI",Arial,sans-serif}
.marker{position:absolute;display:grid;place-items:center;border-radius:50%;background:${BRAND};color:#fff;font-weight:700;
  border:3px solid #fff;box-shadow:0 4px 14px rgba(15,20,36,.35);font-family:"Segoe UI",Arial,sans-serif}
${extraCss}</style></head><body>${body}</body></html>`;

async function render(browser, w, h, html, file, { transparent = false } = {}) {
  const tab = await browser.newPage();
  await tab.setViewport({ width: w, height: h, deviceScaleFactor: 1 });
  // Pages must be real files so they may load the local source images.
  const tmp = path.join(TMP, `c${tmpN++}.html`);
  fs.writeFileSync(tmp, html);
  await tab.goto(fileUrl(tmp), { waitUntil: 'load' });
  const broken = await tab.evaluate(() => [...document.images].filter((i) => !i.complete || !i.naturalWidth).map((i) => i.src));
  if (broken.length) throw new Error('Image did not load: ' + broken.join(', '));
  await tab.evaluate(() => document.fonts.ready);
  const png = Buffer.from(await tab.screenshot({ type: 'png', omitBackground: transparent }));
  await tab.close();
  return png;
}

async function encode(png, base, widths, { webpQ = 80, avifQ = 55 } = {}) {
  const out = [];
  for (const w of widths) {
    const img = sharp(png).resize({ width: w });
    const webp = path.join(base.dir, `${base.name}-${w}.webp`);
    const avif = path.join(base.dir, `${base.name}-${w}.avif`);
    await img.clone().webp({ quality: webpQ, alphaQuality: 90, effort: 6 }).toFile(webp);
    await img.clone().avif({ quality: avifQ, effort: 6 }).toFile(avif);
    const m = await sharp(webp).metadata();
    out.push(`${path.basename(webp)} ${m.width}x${m.height} ${fs.statSync(webp).size}B / avif ${fs.statSync(avif).size}B`);
  }
  return out;
}

/** A crop of a source image with optional numbered markers (coordinates in source pixels). */
function cropHtml(srcFile, crop, markers = []) {
  const size = Math.round(Math.max(34, crop.w * 0.05));
  const ms = markers.map((m, i) => `<div class="marker" style="left:${m.x - crop.x - size / 2}px;top:${m.y - crop.y - size / 2}px;width:${size}px;height:${size}px;font-size:${Math.round(size * 0.5)}px">${m.n || i + 1}</div>`).join('');
  return page(crop.w, crop.h, `<div style="position:relative;width:${crop.w}px;height:${crop.h}px;overflow:hidden;background:#fff">
    <img src="${fileUrl(srcFile)}" style="position:absolute;left:${-crop.x}px;top:${-crop.y}px">${ms}</div>`);
}

(async () => {
  const browser = await puppeteer.launch({ executablePath: CHROME, headless: true, args: ['--allow-file-access-from-files', '--font-render-hinting=none'] });
  const log = [];

  // 1. HERO: real renewal screen in a laptop frame + agent app screen (already phone-framed) beside it.
  const heroHtml = page(1120, 860, `
    <div style="position:absolute;left:30px;top:24px;width:860px">
      <div style="background:#0f1424;border-radius:26px 26px 0 0;padding:16px 16px 0;box-shadow:0 30px 60px -24px rgba(15,20,36,.45)">
        <div style="height:620px;overflow:hidden;border-radius:10px 10px 0 0;background:#fff">
          <img src="${fileUrl(path.join(SRC, 'renewal-list.webp'))}" style="width:828px;display:block">
        </div>
      </div>
      <div style="height:24px;margin:0 -30px;background:linear-gradient(#d9dde7,#b9bfcc);border-radius:0 0 22px 22px"></div>
    </div>
    <img src="${fileUrl(path.join(SRC, 'agent-app-dashboard.webp'))}"
      style="position:absolute;right:6px;bottom:0;width:322px;border-radius:40px;filter:drop-shadow(0 26px 40px rgba(15,20,36,.38))">`);
  const heroPng = await render(browser, 1120, 860, heroHtml, null, { transparent: true });
  log.push(...await encode(heroPng, { dir: OUT, name: 'insuraa-renewals-screen-and-agent-app' }, [560, 1120], { webpQ: 74, avifQ: 50 }));

  // 2. CAPABILITY SCREENS: desktop crop + tighter mobile crop, same marker.
  const caps = [
    { name: 'insuraa-customer-profile-policies', src: path.join(SRC, 'customer-record.webp'),
      desk: { x: 0, y: 0, w: 792, h: 529 }, mob: { x: 0, y: 120, w: 420, h: 390 }, markers: [{ x: 150, y: 236 }] },
    { name: 'insuraa-renewal-buckets', src: path.join(SRC, 'renewal-list.webp'),
      desk: { x: 186, y: 90, w: 737, h: 650 }, mob: { x: 196, y: 90, w: 540, h: 470 }, markers: [{ x: 300, y: 160 }] },
    { name: 'insuraa-agent-commission-report', src: path.join(SRC, 'commission-report.webp'),
      desk: { x: 430, y: 0, w: 1274, h: 558 }, mob: { x: 440, y: 160, w: 640, h: 398 }, markers: [{ x: 520, y: 205 }] },
    { name: 'insuraa-roles-permissions', src: path.join(SRC, 'role-permissions.webp'),
      desk: { x: 0, y: 0, w: 810, h: 561 }, mob: { x: 0, y: 95, w: 560, h: 450 }, markers: [{ x: 120, y: 470 }] },
  ];
  for (const c of caps) {
    log.push(...await encode(await render(browser, c.desk.w, c.desk.h, cropHtml(c.src, c.desk, c.markers)), { dir: OUT, name: c.name }, [c.desk.w]));
    log.push(...await encode(await render(browser, c.mob.w, c.mob.h, cropHtml(c.src, c.mob, c.markers)), { dir: OUT, name: c.name + '-mobile' }, [c.mob.w]));
  }

  // 3. WHATSAPP TEMPLATES (real screen): the two columns of six template cards stacked into one column.
  const wa = path.join(REAL, 'Software_image_14.png');
  // Interleave the six cards (left/right columns, three rows) so they read 1..6 as on screen.
  const waCard = (x, y) => `<div style="position:relative;width:795px;height:100px;overflow:hidden"><img src="${fileUrl(wa)}" style="position:absolute;left:${-x}px;top:${-y}px"></div>`;
  const waHtml = page(795, 600, `<div style="background:#fff">${[150, 250, 350].map((y) => waCard(290, y) + waCard(1088, y)).join("")}</div>`);
  const waPng = await render(browser, 795, 600, waHtml);
  log.push(...await encode(waPng, { dir: OUT, name: 'insuraa-whatsapp-message-templates' }, [795]));
  const waMob = await sharp(waPng).extract({ left: 0, top: 0, width: 520, height: 600 }).png().toBuffer();
  log.push(...await encode(waMob, { dir: OUT, name: 'insuraa-whatsapp-message-templates-mobile' }, [520]));

  // 4. VIDEO THUMBNAIL (language-neutral): real renewal screen + play button.
  const thumbHtml = page(1280, 720, `<div style="position:absolute;inset:0;background:#eef2fb"></div>
    <div style="position:absolute;left:250px;top:60px;width:780px;height:640px;overflow:hidden;border-radius:22px;box-shadow:0 30px 70px -30px rgba(15,20,36,.45)">
      <img src="${fileUrl(path.join(SRC, 'renewal-list.webp'))}" style="width:780px"></div>
    <div style="position:absolute;inset:0;background:rgba(11,18,64,.28)"></div>
    <div style="position:absolute;left:560px;top:280px;width:160px;height:160px;border-radius:50%;background:${BRAND};border:6px solid #fff;
      box-shadow:0 18px 40px rgba(0,0,0,.35);display:grid;place-items:center">
      <div style="margin-left:12px;width:0;height:0;border-left:54px solid #fff;border-top:34px solid transparent;border-bottom:34px solid transparent"></div></div>`);
  log.push(...await encode(await render(browser, 1280, 720, thumbHtml), { dir: OUT, name: 'insuraa-demo-video-thumbnail' }, [640, 1280], { webpQ: 76 }));

  // 5. OPEN GRAPH (1200x630) per language: H1 + real screens. JPEG for widest crawler support + WebP.
  const og = {
    en: { font: "'Segoe UI',Arial", title: 'Insurance Management Software for Agents and Agencies in India' },
    gu: { font: "NotoGu,'Segoe UI'", title: 'ભારતના એજન્ટ અને એજન્સીઓ માટે ઇન્શ્યોરન્સ મેનેજમેન્ટ સોફ્ટવેર' },
    hi: { font: "NotoHi,'Segoe UI'", title: 'भारत में एजेंट और एजेंसियों के लिए इंश्योरेंस मैनेजमेंट सॉफ्टवेयर' },
  };
  const heroData = 'data:image/png;base64,' + heroPng.toString('base64');
  for (const [lang, o] of Object.entries(og)) {
    const html = page(1200, 630, `<div style="position:absolute;inset:0;background:#f6f8fd"></div>
      <div style="position:absolute;left:0;top:0;width:10px;height:630px;background:${MINT}"></div>
      <div style="position:absolute;left:64px;top:64px;width:560px;font-family:${o.font}">
        <div style="font:800 34px 'Segoe UI',Arial;color:${BRAND};letter-spacing:-.5px">Insuraa</div>
        <div style="margin-top:34px;font-family:${o.font};font-size:${lang === 'en' ? 50 : 46}px;line-height:${lang === 'en' ? 1.12 : 1.38};font-weight:700;color:#0f1424">${o.title}</div>
        <div style="margin-top:30px;font:600 24px 'Segoe UI',Arial;color:#344054">insuraa.in</div>
      </div>
      <img src="${heroData}" style="position:absolute;right:-40px;bottom:-30px;width:640px">`);
    const png = await render(browser, 1200, 630, html);
    const jpg = path.join(OUT_OG, `insuraa-og-${lang}-1200x630.jpg`);
    await sharp(png).jpeg({ quality: 84, mozjpeg: true }).toFile(jpg);
    log.push(`${path.basename(jpg)} 1200x630 ${fs.statSync(jpg).size}B`);
  }

  await browser.close();
  console.log(log.join('\n'));
})().catch((e) => { console.error(e); process.exit(1); });
