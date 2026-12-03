// node application/tools/images/extend-customer-app.js
// Makes a 444x762 copy of the customer-app sample screen (444x672) so it matches the agent-app
// screen on the homepage. It stretches one blank row of the "My policies" card by 90 px; nothing
// is drawn or invented. Source stays unchanged. Needs the "sharp" package (NODE_PATH).
const path = require('path');
const sharp = require('sharp');
const dir = path.join(__dirname, '../../../assets/website/imgs/solutions');
const src = path.join(dir, 'customer-app-policies.webp');
const out = path.join(dir, 'customer-app-policies-762.webp');
const SPLIT = 450, ADD = 90, W = 444, H = 672; // row 450 lies inside the empty part of the card
(async () => {
  const top = await sharp(src).extract({ left: 0, top: 0, width: W, height: SPLIT }).png().toBuffer();
  const strip = await sharp(src).extract({ left: 0, top: SPLIT, width: W, height: 1 }).resize(W, ADD, { kernel: 'nearest', fit: 'fill' }).png().toBuffer();
  const bottom = await sharp(src).extract({ left: 0, top: SPLIT, width: W, height: H - SPLIT }).png().toBuffer();
  await sharp({ create: { width: W, height: H + ADD, channels: 4, background: { r: 0, g: 0, b: 0, alpha: 0 } } })
    .composite([{ input: top, top: 0, left: 0 }, { input: strip, top: SPLIT, left: 0 }, { input: bottom, top: SPLIT + ADD, left: 0 }])
    .webp({ quality: 86 }).toFile(out);
  const m = await sharp(out).metadata();
  console.log(path.basename(out), m.width + 'x' + m.height);
})();
