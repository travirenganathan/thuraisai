import fs from "node:fs";
import path from "node:path";

const ROOT = process.cwd();
const CONTENT_DIR = path.join(ROOT, "content");
const DOCS_DIR = path.join(ROOT, "docs");

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function readJson(filePath) {
  return JSON.parse(fs.readFileSync(filePath, "utf8"));
}

function readCollection(subDir) {
  const dir = path.join(CONTENT_DIR, subDir);
  if (!fs.existsSync(dir)) return [];
  return fs
    .readdirSync(dir)
    .filter((f) => f.endsWith(".json"))
    .map((f) => ({
      slug: f.replace(/\.json$/i, "").replace(/^\d{4}-\d{2}-\d{2}-/, ""),
      ...readJson(path.join(dir, f)),
    }));
}

function esc(str = "") {
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function slugify(str = "") {
  return String(str)
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "") || "item";
}

function nl2br(str = "") {
  return esc(str).replace(/\r?\n/g, "<br />");
}

function wpautop(str = "") {
  return String(str)
    .split(/\r?\n\r?\n/)
    .filter((p) => p.trim())
    .map((p) => `<p>${nl2br(p.trim())}</p>`)
    .join("\n");
}

function trimWords(str = "", count = 24) {
  const words = String(str).trim().split(/\s+/);
  return words.length > count ? words.slice(0, count).join(" ") + "..." : words.join(" ");
}

function relPrefix(outRel) {
  const depth = outRel.split("/").length - 1;
  return depth === 0 ? "./" : "../".repeat(depth);
}

function routeToOut(route, lang) {
  const clean = route.replace(/^\/+|\/+$/g, "");
  if (lang === "en") return clean ? `en/${clean}/index.html` : "en/index.html";
  return clean ? `${clean}/index.html` : "index.html";
}

function assetUrl(prefix, relAsset) {
  if (!relAsset) return "";
  if (/^https?:\/\//i.test(relAsset)) return relAsset;
  return `${prefix}${relAsset.replace(/^\/+/, "")}`;
}

function gopuramSvg(color = "#803B0B", accent = "#D99B26", bg = "#FFF9EC", cls = "taip-gopuram-svg") {
  const kalasams = [104, 113, 122, 131, 140, 149, 158, 167, 176]
    .map((kx) => `<path d="M${kx} 28 V21" stroke="${accent}" stroke-width="1.6" stroke-linecap="round"/><circle cx="${kx}" cy="18.5" r="2.1" fill="${accent}"/>`)
    .join("");
  const tiers = [
    [44, 108, 17, [94, 108, 172, 186]],
    [63, 128, 18, [84, 98, 112, 168, 182, 196]],
    [83, 148, 19, [74, 89, 104, 118, 162, 176, 191, 206]],
    [104, 170, 20, [63, 78, 94, 110, 170, 186, 202, 217]],
    [126, 194, 22, [51, 67, 83, 99, 114, 166, 181, 197, 213, 229]],
  ]
    .map(([y, w, h, shrines]) => {
      const x = 140 - w / 2;
      const sh = shrines
        .map((sx) => `<path d="M${sx - 4} ${y + h} V${y + 6} C${sx - 4} ${y + 2}, ${sx + 4} ${y + 2}, ${sx + 4} ${y + 6} V${y + h}" stroke="${color}" stroke-width="1.4"/>`)
        .join("");
      return `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="2.5" fill="${bg}" stroke="${color}" stroke-width="2"/>${sh}<rect x="125" y="${y - 1}" width="30" height="${h + 1}" rx="2" fill="${bg}" stroke="${color}" stroke-width="2"/><path d="M134 ${y + h} V${y + 6} C134 ${y + 2}, 146 ${y + 2}, 146 ${y + h} Z" fill="${color}"/><line x1="${x - 4}" y1="${y + h}" x2="${x + w + 4}" y2="${y + h}" stroke="${color}" stroke-width="2.4" stroke-linecap="round"/>`;
    })
    .join("");
  const pillars = [48, 63, 78, 93, 187, 202, 217, 232]
    .map((px) => `<line x1="${px}" y1="152" x2="${px}" y2="200" stroke="${color}" stroke-width="2.1"/><line x1="${px - 3}" y1="157" x2="${px + 3}" y2="157" stroke="${accent}" stroke-width="1.5"/><line x1="${px - 3}" y1="196" x2="${px + 3}" y2="196" stroke="${accent}" stroke-width="1.5"/>`)
    .join("");
  return `<svg viewBox="0 0 280 230" class="${cls}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">${kalasams}<path d="M92 28 C88 18, 93 13, 99 18 L101 28 H179 L181 18 C187 13, 192 18, 188 28 L194 42 H86 L92 28 Z" fill="${bg}" stroke="${color}" stroke-width="2.2" stroke-linejoin="round"/><line x1="82" y1="42" x2="198" y2="42" stroke="${color}" stroke-width="2.6" stroke-linecap="round"/><path d="M128 42 V28 C128 19, 152 19, 152 28 V42" fill="${bg}" stroke="${color}" stroke-width="2"/><circle cx="140" cy="30" r="2.6" fill="${accent}"/>${tiers}<line x1="30" y1="150" x2="250" y2="150" stroke="${color}" stroke-width="3" stroke-linecap="round"/><rect x="36" y="152" width="208" height="48" fill="${bg}" stroke="${color}" stroke-width="2.2"/>${pillars}<rect x="110" y="146" width="60" height="54" fill="${bg}" stroke="${color}" stroke-width="2.4"/><line x1="104" y1="146" x2="176" y2="146" stroke="${color}" stroke-width="2.8" stroke-linecap="round"/><rect x="124" y="160" width="32" height="40" fill="${color}"/><line x1="120" y1="160" x2="160" y2="160" stroke="${accent}" stroke-width="1.8"/><rect x="26" y="200" width="228" height="8" rx="1" fill="${bg}" stroke="${color}" stroke-width="2.1"/><line x1="14" y1="212" x2="266" y2="212" stroke="${color}" stroke-width="2.8" stroke-linecap="round"/></svg>`;
}

function mandalaSvg(cls = "taip-bg-mandala") {
  const petals = Array.from({ length: 12 }, (_, i) => `<path d="M160 42 C174 68, 174 96, 160 118 C146 96, 146 68, 160 42 Z" stroke="currentColor" stroke-width="1" transform="rotate(${i * 30} 160 160)"/>`).join("");
  return `<svg viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="${cls}" aria-hidden="true"><circle cx="160" cy="160" r="144" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6"/><circle cx="160" cy="160" r="118" stroke="currentColor" stroke-width="1.2"/><circle cx="160" cy="160" r="82" stroke="currentColor" stroke-width="1"/><circle cx="160" cy="160" r="42" stroke="currentColor" stroke-width="1.2"/>${petals}</svg>`;
}

function natarajaPoint(prefix, size = 30) {
  return `<img src="${prefix}assets/theme/images/nataraja-lineart.jpg" alt="" width="${size}" height="${size}" class="taip-nataraja-point" style="width:${size}px;height:${size}px;" aria-hidden="true" />`;
}

function renderVideoEmbed(url) {
  if (!url) return "";
  const u = url.trim();
  if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(u)) {
    return `<video controls preload="metadata" style="width:100%;aspect-ratio:16/9;background:#000;display:block;"><source src="${esc(u)}" /></video>`;
  }
  const yt = u.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
  if (yt) {
    return `<div style="position:relative;width:100%;aspect-ratio:16/9;background:#000;"><iframe src="https://www.youtube.com/embed/${esc(yt[1])}" title="Video" style="position:absolute;inset:0;width:100%;height:100%;border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>`;
  }
  const vm = u.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
  if (vm) {
    return `<div style="position:relative;width:100%;aspect-ratio:16/9;background:#000;"><iframe src="https://player.vimeo.com/video/${esc(vm[1])}" title="Video" style="position:absolute;inset:0;width:100%;height:100%;border:0;" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>`;
  }
  return `<p style="padding:16px;margin:0;"><a href="${esc(u)}" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">Watch Video &rarr;</a></p>`;
}

function parseGradeSyllabus(raw = "") {
  const lines = String(raw).split(/\r?\n/);
  const grades = [];
  let current = null;
  let mode = "practical";
  for (const line of lines) {
    const t = line.trim();
    if (!t) continue;
    const gm = t.match(/^\[(.+)\]$/);
    if (gm) {
      if (current) grades.push(current);
      current = { grade: gm[1].trim(), practical: [], theory: [] };
      mode = "practical";
      continue;
    }
    if (!current) continue;
    if (/^(Practical|செயல்முறை)\s*:?$/i.test(t)) { mode = "practical"; continue; }
    if (/^(Theory|கோட்பாடு)\s*:?$/i.test(t)) { mode = "theory"; continue; }
    const item = t.replace(/^[-•*\s]+/, "");
    if (item) current[mode].push(item);
  }
  if (current) grades.push(current);
  return grades;
}

function renderSyllabusBlock(raw, groupId, isTa) {
  const grades = parseGradeSyllabus(raw);
  if (!grades.length) {
    return `<p style="margin-top:12px;"><strong>${isTa ? "பாடத்திட்டம்:" : "Syllabus:"}</strong><br />${nl2br(raw)}</p>`;
  }
  const pills = grades
    .map((g, idx) => `<button type="button" class="taip-pill ${idx === 0 ? "is-active" : ""}" data-taip-grade-group="${esc(groupId)}" data-taip-grade-target="${esc(groupId + "-g" + idx)}" style="padding:7px 14px;font-size:0.8rem;">${esc(g.grade)}</button>`)
    .join("");
  const panels = grades
    .map((g, idx) => {
      const prac = g.practical.length
        ? `<div style="padding-top:14px;border-top:2px solid var(--kumkum);"><p style="font-size:0.78rem;font-weight:700;color:var(--kumkum);margin:0 0 12px;text-transform:uppercase;letter-spacing:0.06em;">${isTa ? "செயல்முறை (Practical)" : "Practical"}</p><ul style="margin:0;padding-left:18px;display:grid;gap:8px;font-size:0.94rem;line-height:1.65;color:var(--ink);">${g.practical.map((x) => `<li>${esc(x)}</li>`).join("")}</ul></div>`
        : "";
      const theo = g.theory.length
        ? `<div style="padding-top:14px;border-top:2px solid var(--gold);"><p style="font-size:0.78rem;font-weight:700;color:var(--bronze);margin:0 0 12px;text-transform:uppercase;letter-spacing:0.06em;">${isTa ? "கோட்பாடு (Theory)" : "Theory"}</p><ul style="margin:0;padding-left:18px;display:grid;gap:8px;font-size:0.94rem;line-height:1.65;color:var(--ink);">${g.theory.map((x) => `<li>${esc(x)}</li>`).join("")}</ul></div>`
        : "";
      return `<div id="${esc(groupId + "-g" + idx)}" data-taip-grade-panel="${esc(groupId)}" ${idx === 0 ? "" : "hidden"}><div class="taip-grid-2" style="gap:28px;margin-top:8px;">${prac}${theo}</div></div>`;
    })
    .join("");
  return `<div style="margin-top:16px;padding-top:16px;border-top:1px dashed rgba(217,155,38,0.45);"><p style="font-size:0.82rem;font-weight:700;color:var(--kumkum);margin:0 0 10px;">${isTa ? "தரவரிசைப் பாடத்திட்டம் (நிலையைத் தேர்ந்தெடுக்கவும்):" : "Grade-wise Syllabus (Select Grade):"}</p><div class="taip-pills" style="justify-content:flex-start;margin-bottom:16px;">${pills}</div>${panels}</div>`;
}

function layoutHtml({ settings, lang, route, pageTitle, metaDesc, ogImage, extraSchema, bodyHtml }) {
  const isTa = lang === "ta";
  const outRel = routeToOut(route, lang);
  const prefix = relPrefix(outRel);
  const siteUrl = (settings.site_url || "https://travirenganathan.github.io/thuraisai").replace(/\/+$/, "");
  const canonicalUrl = `${siteUrl}/${route === "/" ? (isTa ? "" : "en/") : (isTa ? route.replace(/^\/+/, "") : "en/" + route.replace(/^\/+/, ""))}`;
  const taUrl = `${siteUrl}/${route === "/" ? "" : route.replace(/^\/+/, "")}`;
  const enUrl = `${siteUrl}/en/${route === "/" ? "" : route.replace(/^\/+/, "")}`;

  const title = isTa ? settings.name_ta : settings.name_en;
  const tag = isTa ? settings.tagline_ta : settings.tagline_en;
  const md = isTa ? settings.md_ta : settings.md_en;
  const logoSrc = `${prefix}assets/theme/images/logo.jpg`;
  const resolvedOgImg = ogImage ? `${siteUrl}/${ogImage.replace(/^\/+/, "")}` : `${siteUrl}/assets/theme/images/logo.jpg`;

  const navItems = [
    { label: isTa ? "முகப்பு" : "Home", route: "/" },
    { label: isTa ? "எங்களைப் பற்றி" : "About Us", route: "/about/" },
    { label: isTa ? "பாடப்பிரிவுகள்" : "Courses", route: "/courses/" },
    { label: isTa ? "ஆசிரியர்கள்" : "Faculty", route: "/faculty/" },
    { label: isTa ? "செய்திகள் & நிகழ்வுகள்" : "News & Updates", route: "/news/" },
    { label: isTa ? "காட்சியகம்" : "Gallery", route: "/gallery/" },
    { label: isTa ? "தொடர்பு" : "Contact", route: "/contact/" },
  ];

  const orgSchema = {
    "@context": "https://schema.org",
    "@type": "EducationalOrganization",
    name: settings.name_en,
    alternateName: settings.name_ta,
    url: siteUrl,
    logo: `${siteUrl}/assets/theme/images/logo.jpg`,
    telephone: `+91-${settings.phone}`,
    address: {
      "@type": "PostalAddress",
      streetAddress: "#75, Ther Veethi",
      addressLocality: "Karur",
      addressRegion: "Tamil Nadu",
      postalCode: "639001",
      addressCountry: "IN",
    },
  };

  const navLinks = navItems
    .map((it) => `<a href="${prefix}${routeToOut(it.route, lang)}" class="taip-nav-link ${it.route === route ? "is-active" : ""}">${esc(it.label)}</a>`)
    .join("");
  const mobileLinks = navItems
    .map((it) => `<a href="${prefix}${routeToOut(it.route, lang)}" class="taip-mobile-link">${esc(it.label)}</a>`)
    .join("");
  const footerLinks = navItems
    .map((it) => `<li><a href="${prefix}${routeToOut(it.route, lang)}" class="taip-footer-link"><span class="taip-chev" aria-hidden="true">&rsaquo;</span><span>${esc(it.label)}</span></a></li>`)
    .join("");

  return `<!DOCTYPE html>
<html lang="${isTa ? "ta" : "en"}" data-lang="${lang}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>${esc(pageTitle)} | ${esc(title)}</title>
  <meta name="description" content="${esc(metaDesc)}" />
  <link rel="canonical" href="${esc(canonicalUrl)}" />
  <link rel="alternate" hreflang="ta" href="${esc(taUrl)}" />
  <link rel="alternate" hreflang="en" href="${esc(enUrl)}" />
  <link rel="alternate" hreflang="x-default" href="${esc(taUrl)}" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="${esc(pageTitle)} | ${esc(title)}" />
  <meta property="og:description" content="${esc(metaDesc)}" />
  <meta property="og:url" content="${esc(canonicalUrl)}" />
  <meta property="og:image" content="${esc(resolvedOgImg)}" />
  <meta name="twitter:card" content="summary_large_image" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Lato:wght@400;700&family=Noto+Sans+Tamil:wght@400;500;600;700&family=Noto+Serif+Tamil:wght@500;600;700&display=swap" />
  <link rel="stylesheet" href="${prefix}assets/theme/css/theme.css" />
  <script type="application/ld+json">${JSON.stringify(orgSchema)}</script>
  ${extraSchema ? `<script type="application/ld+json">${JSON.stringify(extraSchema)}</script>` : ""}
</head>
<body class="${isTa ? "taip-lang-ta" : "taip-lang-en"}">
<header class="taip-header">
  <div class="taip-container taip-header-top">
    <a href="${prefix}${routeToOut("/", lang)}" class="taip-brand">
      <span class="taip-brand-logo"><img src="${logoSrc}" alt="${esc(title)}" /></span>
      <span class="taip-brand-text">
        <span class="taip-brand-title">${esc(title)}</span>
        <span class="taip-brand-sub">${esc(tag)}</span>
      </span>
    </a>
    <div class="taip-header-actions">
      <div class="taip-lang-switch" role="group" aria-label="Language Switch">
        <a href="${prefix}${routeToOut(route, "ta")}" class="taip-lang-seg ${isTa ? "is-active" : ""}">தமிழ்</a>
        <a href="${prefix}${routeToOut(route, "en")}" class="taip-lang-seg ${!isTa ? "is-active" : ""}">EN</a>
      </div>
      <button type="button" class="taip-mobile-toggle" id="taip-mobile-toggle" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>
    </div>
  </div>
  <div class="taip-nav-strip">
    <nav class="taip-container taip-nav" aria-label="Primary Navigation">${navLinks}</nav>
  </div>
  <div class="taip-mobile-drawer" id="taip-mobile-drawer" hidden>${mobileLinks}</div>
</header>
<main class="taip-main">
${bodyHtml}
</main>
<footer class="taip-footer">
  <div class="taip-container">
    <div class="taip-gopuram-divider is-dark">
      <span class="taip-divider-line"></span>
      ${gopuramSvg("#D99B26", "#B31910", "#2A150B", "taip-gopuram-svg-sm")}
      <span class="taip-divider-line"></span>
    </div>
    <div class="taip-footer-grid">
      <div class="taip-footer-col taip-footer-lockup" style="display:flex;align-items:flex-start;gap:24px;">
        <span class="taip-footer-logo"><img src="${logoSrc}" alt="${esc(title)}" /></span>
        <div style="display:flex;flex-direction:column;min-width:0;">
          <h3 style="margin:0 0 8px;font-size:clamp(1.02rem,1.45vw,1.16rem);line-height:1.45;color:var(--cream-ring);">${esc(title)}</h3>
          <p style="margin:0 0 16px;color:var(--gold);font-size:0.9rem;font-weight:700;letter-spacing:0.01em;">${esc(tag)}</p>
          <div style="border-left:2px solid var(--gold);padding-left:12px;">
            <small style="color:#dfc89d;display:block;font-size:0.75rem;margin-bottom:2px;">${isTa ? "நிர்வாக இயக்குநர்" : "Managing Director"}</small>
            <strong style="color:var(--cream-ring);font-size:0.96rem;">${esc(md)}</strong>
          </div>
        </div>
      </div>
      <div class="taip-footer-col">
        <h4>${isTa ? "விரைவு இணைப்புகள்" : "Quick Links"}</h4>
        <ul class="taip-footer-links" style="grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 28px;">${footerLinks}</ul>
      </div>
    </div>
    <div class="taip-footer-bottom">
      <p style="margin:0;">&copy; ${new Date().getFullYear()} ${esc(title)}</p>
      <p style="margin:0;color:var(--gold);font-weight:700;text-align:center;">திருச்சிற்றம்பலம்</p>
      <p class="taip-footer-bottom-right" style="margin:0;">Crafted by <a href="https://growthsmith.in" target="_blank" rel="noreferrer" style="color:var(--gold);font-weight:700;text-decoration:underline;">Growthsmith</a></p>
    </div>
  </div>
</footer>
<script src="${prefix}assets/theme/js/theme.js"></script>
<a href="https://wa.me/91${esc(settings.whatsapp)}" target="_blank" rel="noreferrer" class="taip-wa-float" aria-label="WhatsApp Enquiry">
  <span>WhatsApp: ${esc(settings.whatsapp)}</span>
</a>
</body>
</html>`;
}

function build() {
  const settings = readJson(path.join(CONTENT_DIR, "settings.json"));
  const news = readCollection("news")
    .map((n) => ({ ...n, slug: slugify(n.title_en || n.slug) }))
    .sort((a, b) => String(b.date || "").localeCompare(String(a.date || "")));
  const courses = readCollection("courses").sort((a, b) => (a.order || 99) - (b.order || 99));
  const faculty = readCollection("faculty");

  const sitemapUrls = [];
  const siteUrl = (settings.site_url || "https://travirenganathan.github.io/thuraisai").replace(/\/+$/, "");

  const writePage = (route, lang, opts) => {
    const outRel = routeToOut(route, lang);
    const dst = path.join(DOCS_DIR, outRel);
    ensureDir(path.dirname(dst));
    fs.writeFileSync(dst, layoutHtml({ settings, lang, route, ...opts }), "utf8");
    const u = `${siteUrl}/${route === "/" ? (lang === "ta" ? "" : "en/") : (lang === "ta" ? route.replace(/^\/+/, "") : "en/" + route.replace(/^\/+/, ""))}`;
    sitemapUrls.push(u);
  };

  for (const lang of ["ta", "en"]) {
    const isTa = lang === "ta";
    const prefix = (r) => relPrefix(routeToOut(r, lang));

    // 1. HOME
    const pHome = prefix("/");
    const homeNewsCards = news.slice(0, 3).map((n) => {
      const t = isTa ? n.title_ta : n.title_en;
      const d = isTa ? n.desc_ta : n.desc_en;
      const img = n.featured_image ? assetUrl(pHome, n.featured_image) : `${pHome}assets/theme/images/logo.jpg`;
      const imgStyle = n.featured_image ? "width:100%;height:100%;object-fit:fill;display:block;" : "width:100%;height:100%;object-fit:contain;padding:20px;box-sizing:border-box;display:block;";
      const detail = `${pHome}${routeToOut(`/updates/${n.slug}/`, lang)}`;
      return `<article class="taip-card"><div style="display:flex;flex-direction:column;height:100%;"><a href="${detail}" style="display:block;aspect-ratio:1/1;background:rgba(253,230,184,0.35);overflow:hidden;text-decoration:none;"><img src="${img}" alt="${esc(t)}" style="${imgStyle}"/></a><div style="padding:22px;display:flex;flex-direction:column;flex:1;"><p style="font-size:0.78rem;font-weight:700;color:var(--bronze);margin:0 0 8px;">${esc(n.date)}</p><h3 style="font-size:1.08rem;color:var(--ink);margin-bottom:8px;"><a href="${detail}" style="color:inherit;text-decoration:none;">${esc(t)}</a></h3><div style="flex:1;font-size:0.92rem;color:var(--muted);">${esc(trimWords(d, 24))}</div><p style="margin-top:14px;margin-bottom:0;"><a href="${detail}" style="color:var(--kumkum);font-weight:700;font-size:0.86rem;text-decoration:none;">${isTa ? "விவரமாகப் பார்க்க &rarr;" : "Read in Detail &rarr;"}</a></p></div></div></article>`;
    }).join("");

    const strengths = [
      ["ஆதீனத்தின் நல் ஆசியுடன் நடத்தப்படுகிறது", "Conducted with the blessings of Aadheenam"],
      ["அனுபவம் வாய்ந்த ஆசிரியர்கள்", "Experienced teachers"],
      ["முறையான பாடத்திட்டம், தேர்வுகள் மற்றும் சான்றிதழ்கள்", "Systematic syllabus, examinations and certificates"],
      ["ஆரம்ப நிலை முதல் உயர் நிலை வரை தனிப்பட்ட வழிகாட்டுதல்", "Personal guidance from beginner to advanced level"],
    ].map((s, idx) => `<div class="taip-num-card"><div class="taip-num-head"><span>0${idx + 1}</span>${natarajaPoint(pHome, 26)}</div><div style="padding:22px;"><h3 style="font-size:1.06rem;line-height:1.55;color:var(--ink);margin:0;">${esc(isTa ? s[0] : s[1])}</h3></div></div>`).join("");

    const achievements = [
      ["200-க்கும் மேற்பட்ட உலக சாதனை நிகழ்வுகள்", "More than 200 World Record Events"],
      ["பரதம், நட்டுவாங்கம், வாய்ப்பாட்டு, நாட்டுப்புற நடனம் மற்றும் கைவினைப் பொருட்கள் தயாரிப்புப் பயிற்சிப் பட்டறைகள்", "Workshops in Bharatham, Nattuvangam, Vocal Music, Folk Dance and Handicraft Making"],
      ["தனித்திறன் போட்டிகள்", "Individual Talent Competitions"],
      ["தொலைக்காட்சி நிகழ்ச்சிகள்", "Television Programmes"],
      ["திருக்கோவில் திருவிழாக்களில் மாணவர்கள் தங்கள் திறமைகளை வெளிப்படுத்தும் வாய்ப்புகள்", "Opportunities for students to showcase their talents during temple festivals"],
    ].map((a) => `<div class="taip-dark-card">${natarajaPoint(pHome, 34)}<p style="margin:0;font-size:0.98rem;font-weight:600;line-height:1.65;color:var(--cream-ring);">${esc(isTa ? a[0] : a[1])}</p></div>`).join("");

    const tickerArts = (isTa
      ? ["தேவாரம்", "பரதம்", "பாட்டு", "ஓவியம்", "யோகா", "சிலம்பம்", "நாட்டுப்புறக் கலைகள்"]
      : ["Thevaram", "Bharatham", "Paattu", "Oviyam", "Yoga", "Silambam", "Nattupura Kalaigal"]
    );
    const tickerHtml = [...tickerArts, ...tickerArts]
      .map((item) => `<span class="taip-ticker-item"><span>${esc(item)}</span><span class="taip-ticker-dot">&bull;</span></span>`)
      .join("");

    const statsHtml = [
      ["200+", isTa ? "உலக சாதனை நிகழ்வுகள்" : "World Record Events"],
      ["7", isTa ? "பாரம்பரிய கலைப் பிரிவுகள்" : "Classical Art Forms"],
      ["2016", isTa ? "நிறுவப்பட்ட பாரம்பரியம்" : "Established Heritage"],
      ["24", isTa ? "ஆதீன குரு பரம்பரை" : "Adheenam Guru Parampara"],
    ].map(([num, lbl]) => `<div class="taip-stat-card"><p class="taip-stat-num">${esc(num)}</p><p class="taip-stat-label">${esc(lbl)}</p></div>`).join("");

    const facultyCards = faculty.slice(0, 3).map((f) => {
      const fn = isTa ? f.name_ta : f.name_en;
      const fr = isTa ? f.role_ta : f.role_en;
      const fb = isTa ? f.bio_ta : f.bio_en;
      const img = f.photo ? `<img src="${assetUrl(pHome, f.photo)}" alt="${esc(fn)}" style="width:100%;height:100%;object-fit:cover;"/>` : `<span style="font-size:0.8rem;color:var(--bronze);">${isTa ? "[ஆசிரியர் புகைப்படம்]" : "[Faculty Photo]"}</span>`;
      return `<button type="button" class="taip-card" style="text-align:left;cursor:pointer;padding:0;" data-taip-faculty="1" data-role="${esc(fr)}" data-name="${esc(fn)}" data-disc="${esc(f.discipline)}" data-bio="${esc(fb)}"><div style="aspect-ratio:4/3;background:rgba(253,230,184,0.6);display:flex;align-items:center;justify-content:center;overflow:hidden;">${img}</div><div style="padding:20px;"><p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 6px;">${esc(fr)}</p><h3 style="font-size:1.05rem;color:var(--ink);">${esc(fn)}</h3></div></button>`;
    }).join("");

    writePage("/", lang, {
      pageTitle: isTa ? "முகப்பு" : "Home",
      metaDesc: isTa
        ? "திருவாவடுதுறை ஆதீன இசைப்பள்ளி – டிவைன் பைன் ஆர்ட்ஸ் சபா, கரூர். தேவாரம், பரதம், பாட்டு, ஓவியம், யோகா, சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள் பயிற்சி."
        : "Thiruvavaduthurai Adheenam Isai Palli – Divine Fine Arts Sabha, Karur. Classical training in Thevaram, Bharatham, Carnatic Vocal, Oviyam, Yoga, and Silambam.",
      bodyHtml: `
<section class="taip-hero">
  <div class="taip-hero-nataraja" aria-hidden="true"><img src="${pHome}assets/theme/images/hero-nataraja-bronze.jpg" alt="" /></div>
  <div class="taip-hero-overlay" aria-hidden="true"></div>
  <div class="taip-container taip-hero-inner">
    <h1>${esc(isTa ? settings.name_ta : settings.name_en)}</h1>
    <p class="taip-hero-subname">${esc(isTa ? settings.name_en : settings.name_ta)}</p>
    <div class="taip-hero-quote">
      <p class="taip-hero-tagline">${esc(isTa ? settings.tagline_ta : settings.tagline_en)}</p>
      <p class="taip-hero-intro">${isTa ? "திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின் ஆசியுடன் தொடங்கப்பட்டது." : "Started with the blessings of Thirukkailaya Paramparai Thiruvavaduthurai Adheenam."}</p>
    </div>
    <div class="taip-btn-row">
      <a href="${pHome}${routeToOut("/courses/", lang)}" class="taip-btn taip-btn-primary">${isTa ? "பாடப்பிரிவுகளை காண்க &rarr;" : "Explore Our Courses &rarr;"}</a>
      <a href="${pHome}${routeToOut("/contact/", lang)}" class="taip-btn taip-btn-outline">${isTa ? "சேர்க்கைக்கு தொடர்பு கொள்ளவும்" : "Contact for Admission"}</a>
    </div>
  </div>
  <div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div>
</section>
<section class="taip-section" style="padding:40px 0;">
  <div class="taip-container"><div class="taip-stats-grid">${statsHtml}</div></div>
</section>
<section class="taip-section taip-section-warm">
  ${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}
  <div class="taip-container taip-section-inner">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:28px;">
      <div><p class="taip-eyebrow">${isTa ? "அண்மைத் தகவல்கள்" : "Latest Updates"}</p><h2 class="taip-h2">${isTa ? "செய்திகள் & அறிவிப்புகள்" : "News & Updates"}</h2></div>
      <a href="${pHome}${routeToOut("/news/", lang)}" class="taip-btn taip-btn-primary">${isTa ? "அனைத்தையும் காண்க &rarr;" : "View All Updates &rarr;"}</a>
    </div>
    <div class="taip-grid-3">${homeNewsCards}</div>
  </div>
</section>
<section class="taip-section">
  ${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}
  <div class="taip-container taip-section-inner">
    <div class="taip-split">
      <div><div class="taip-photo-mat"><img src="${pHome}assets/theme/images/aadheenam.jpg" alt="${isTa ? "திருவாவடுதுறை ஆதீனம்" : "Thiruvavaduthurai Adheenam"}" /></div><p style="font-size:0.78rem;text-align:center;color:var(--muted);margin-top:8px;">${isTa ? "திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனம்" : "Thirukkailaya Paramparai Thiruvavaduthurai Adheenam"}</p></div>
      <div>
        <p class="taip-eyebrow">${isTa ? "நிறுவனம் பற்றி" : "About the Institution"}</p>
        <h2 class="taip-h2">${isTa ? "பாரம்பரியக் கலைகளை இன்றைய தலைமுறையிடம் கொண்டு சேர்க்கும் பணி" : "Taking Our Traditional Arts to Today's Generation"}</h2>
        <p>${isTa ? "திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின் நல் ஆசியுடன் திருவாவடுதுறை ஆதீன இசைப்பள்ளி தொடங்கப்பட்டது. நமது பாரம்பரிய கலைகளை இன்றைய தலைமுறையிடம் கொண்டு சேர்ப்பதே இசைப்பள்ளியின் முக்கிய நோக்கமாகும்." : "With the blessings of Thirukkailaya Paramparai Thiruvavaduthurai Adheenam, Thiruvavaduthurai Adheenam Isai Palli was started. The main aim of this Isai Palli is to take our traditional arts to today's generation."}</p>
        <p style="border-left:2px solid var(--gold);padding-left:14px;color:var(--bronze);">${isTa ? "2016-ஆம் ஆண்டு இந்தியாவின் வளமான கலாச்சார பாரம்பரியத்தையும் நுண்கலைகளையும் பாதுகாத்து மேம்படுத்தும் நோக்கில் டிவைன் பைன் ஆர்ட்ஸ் சபா தொடங்கப்பட்டு, மாணவர்களுக்குச் சிறந்த கலை மேடையை வழங்கி வருகிறது." : "Divine Fine Arts Sabha was started in 2016 to protect and nurture India's rich cultural heritage and fine arts, providing a dedicated stage for students to express their artistic talents."}</p>
        <p style="margin-top:20px;"><a href="${pHome}${routeToOut("/about/", lang)}" class="taip-btn taip-btn-primary">${isTa ? "மேலும் அறிய &rarr;" : "Read About Us &rarr;"}</a></p>
      </div>
    </div>
  </div>
</section>
<section class="taip-dark-band">
  <div class="taip-ticker-wrap" aria-hidden="true"><div class="taip-ticker-track">${tickerHtml}</div></div>
  <div class="taip-container taip-section-inner"><p class="taip-eyebrow">${isTa ? "எங்கள் சாதனைகள்" : "Our Achievements"}</p><h2 class="taip-h2" style="margin-bottom:28px;">${isTa ? "கலைப் பயணத்தில் முக்கிய நிகழ்வுகள்" : "Institutional Milestones"}</h2><div class="taip-grid-3">${achievements}</div></div>
</section>
<section class="taip-section">
  ${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}
  <div class="taip-container taip-section-inner"><p class="taip-eyebrow">${isTa ? "ஏன் எங்களைத் தேர்ந்தெடுக்க வேண்டும்?" : "Why Choose Us?"}</p><h2 class="taip-h2" style="margin-bottom:28px;">${isTa ? "நிறுவனத்தின் தனித்துவச் சிறப்புகள்" : "Our Four Institutional Strengths"}</h2><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">${strengths}</div></div>
</section>
<section class="taip-section taip-section-warm">
  <div class="taip-container taip-section-inner">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:28px;">
      <div><p class="taip-eyebrow">${isTa ? "ஆசிரியர்கள்" : "Faculty"}</p><h2 class="taip-h2">${isTa ? "எங்கள் கலை ஆசிரியர்கள்" : "Our Teaching Faculty"}</h2></div>
      <a href="${pHome}${routeToOut("/faculty/", lang)}" style="color:var(--kumkum);font-weight:700;text-decoration:none;">${isTa ? "அனைத்து ஆசிரியர்களும் &rarr;" : "View All Faculty &rarr;"}</a>
    </div>
    <div class="taip-grid-3">${facultyCards}</div>
  </div>
</section>
<section class="taip-prefooter">
  <div class="taip-container" style="max-width:780px;">
    <p class="taip-eyebrow" style="color:var(--gold);margin-bottom:10px;">${esc(isTa ? settings.tagline_ta : settings.tagline_en)}</p>
    <h2 class="taip-h2" style="color:var(--cream-ring);font-size:clamp(1.7rem,3.6vw,2.6rem);margin-bottom:18px;">${isTa ? "பாரம்பரியக் கலைப் பயணத்தை இன்றே தொடங்குங்கள்" : "Begin Your Classical Arts Journey Today"}</h2>
    <a href="${pHome}${routeToOut("/contact/", lang)}" class="taip-btn taip-btn-primary">${isTa ? "சேர்க்கைக்கு தொடர்பு கொள்ளவும் &rarr;" : "Contact for Admission &rarr;"}</a>
  </div>
</section>
<div class="taip-modal-backdrop" id="taip-faculty-modal" hidden><div class="taip-modal"><div class="taip-modal-head"><span id="taip-modal-role" style="font-size:0.8rem;font-weight:700;color:var(--gold);"></span><button type="button" id="taip-modal-close" style="background:none;border:none;color:var(--cream-ring);font-size:1.3rem;cursor:pointer;">&times;</button></div><div style="padding:26px;"><h3 id="taip-modal-name" style="color:var(--kumkum);font-size:1.25rem;margin-bottom:6px;"></h3><p id="taip-modal-disc" style="color:var(--bronze);font-weight:700;font-size:0.9rem;margin:0 0 12px;"></p><p id="taip-modal-bio" style="border-top:1px solid rgba(217,155,38,0.35);padding-top:12px;margin:0;"></p></div></div></div>`,
    });

    // 2. ABOUT
    const pAbout = prefix("/about/");
    const g1Brief = isTa ? settings.guru_1_brief_ta : settings.guru_1_brief_en;
    const g24Brief = isTa ? settings.guru_24_brief_ta : settings.guru_24_brief_en;
    const parampara = [
      ["முதல் பட்டம்", "1st Pattam", "ஸ்ரீலஸ்ரீ நமசிவாய மூர்த்திகள்", "Srila Sri Namasivaya Moorthigal", "குரு முதல்வர்", "Guru Mudhalvar"],
      ["இரண்டாம் பட்டம்", "2nd Pattam", "ஸ்ரீலஸ்ரீ மறைஞான தேசிகர்", "Srila Sri Maraignana Desikar", "", ""],
      ["மூன்றாம் பட்டம்", "3rd Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "", ""],
      ["நான்காம் பட்டம்", "4th Pattam", "ஸ்ரீலஸ்ரீ உருத்திரகோடி தேசிகர்", "Srila Sri Uruthirakodi Desikar", "", ""],
      ["ஐந்தாம் பட்டம்", "5th Pattam", "ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்", "Srila Sri Velappa Desikar", "", ""],
      ["ஆறாம் பட்டம்", "6th Pattam", "ஸ்ரீலஸ்ரீ குமாரசாமி தேசிகர்", "Srila Sri Kumarasamy Desikar", "", ""],
      ["ஏழாம் பட்டம்", "7th Pattam", "ஸ்ரீலஸ்ரீ குமாரசாமி தேசிகர்", "Srila Sri Kumarasamy Desikar", "1622 - 1625", "1622 - 1625"],
      ["எட்டாம் பட்டம்", "8th Pattam", "ஸ்ரீலஸ்ரீ மாசிலாமணி தேசிகர்", "Srila Sri Masilamani Desikar", "1625 - 1658", "1625 - 1658"],
      ["ஒன்பதாம் பட்டம்", "9th Pattam", "ஸ்ரீலஸ்ரீ இராமலிங்க தேசிகர்", "Srila Sri Ramalinga Desikar", "1658 - 1678", "1658 - 1678"],
      ["பத்தாம் பட்டம்", "10th Pattam", "ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்", "Srila Sri Velappa Desikar", "1678 - 1700", "1678 - 1700"],
      ["பதினொன்றாம் பட்டம்", "11th Pattam", "ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்", "Srila Sri Velappa Desikar", "1700 - 1730", "1700 - 1730"],
      ["பன்னிரண்டாம் பட்டம்", "12th Pattam", "ஸ்ரீலஸ்ரீ திருச்சிற்றம்பல தேசிகர்", "Srila Sri Thiruchitrambala Desikar", "1730 - 1770", "1730 - 1770"],
      ["பதிமூன்றாம் பட்டம்", "13th Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "1770 - 1789", "1770 - 1789"],
      ["பதினான்காம் பட்டம்", "14th Pattam", "ஸ்ரீலஸ்ரீ வேளூர் சுப்பிரமணிய தேசிகர்", "Srila Sri Velur Subramania Desikar", "1789 - 1845", "1789 - 1845"],
      ["பதினைந்தாம் பட்டம்", "15th Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "1845 - 1869", "1845 - 1869"],
      ["பதினாறாம் பட்டம்", "16th Pattam", "ஸ்ரீலஸ்ரீ மேலகரம் சுப்பிரமணிய தேசிகர்", "Srila Sri Melagaram Subramania Desikar", "1869 - 1888", "1869 - 1888"],
      ["பதினேழாம் பட்டம்", "17th Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "ஜனவரி 1, 1888 - ஏப்ரல் 15, 1920", "Jan 1, 1888 - Apr 15, 1920"],
      ["பதினெட்டாம் பட்டம்", "18th Pattam", "ஸ்ரீலஸ்ரீ சுப்பிரமணிய தேசிகர்", "Srila Sri Subramania Desikar", "ஏப்ரல் 15, 1920 - பெப்ருவரி 5, 1922", "Apr 15, 1920 - Feb 5, 1922"],
      ["பத்தொன்பதாம் பட்டம்", "19th Pattam", "ஸ்ரீலஸ்ரீ வைத்தியலிங்க தேசிகர்", "Srila Sri Vaithiyalinga Desikar", "பெப்ருவரி 5, 1922 - 1937", "Feb 5, 1922 - 1937"],
      ["இருபதாம் பட்டம்", "20th Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "1937 - ஏப்ரல் 13, 1951", "1937 - Apr 13, 1951"],
      ["இருபத்தொன்றாம் பட்டம்", "21st Pattam", "ஸ்ரீலஸ்ரீ சுப்பிரமணிய தேசிகர்", "Srila Sri Subramania Desikar", "ஏப்ரல் 13, 1951 - செப்டம்பர் 23, 1967", "Apr 13, 1951 - Sep 23, 1967"],
      ["இருபத்திரண்டாம் பட்டம்", "22nd Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்", "Srila Sri Ambalavana Desikar", "செப்டம்பர் 23, 1967 - ஏப்ரல் 04, 1983", "Sep 23, 1967 - Apr 04, 1983"],
      ["இருபத்து மூன்றாம் பட்டம்", "23rd Pattam", "ஸ்ரீலஸ்ரீ சிவப்பிரகாச தேசிக பரமாச்சாரிய ஸ்வாமிகள்", "Srila Sri Sivaprakasa Desika Paramacharya Swamigal", "ஏப்ரல் 04, 1983 - நவம்பர் 23, 2012", "Apr 04, 1983 - Nov 23, 2012"],
      ["இருபத்து நான்காம் பட்டம்", "24th Pattam", "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்", "Srila Sri Ambalavana Desika Paramacharya Swamigal", "நவம்பர் 23, 2012 - தற்பொழுது வரை", "Nov 23, 2012 - Present"],
    ].map((g) => `<div style="display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px dashed rgba(217,155,38,0.4);">${natarajaPoint(pAbout, 20)}<div style="min-width:0;"><p style="margin:0 0 3px;font-size:0.74rem;font-weight:700;color:var(--kumkum);">${esc(isTa ? g[0] : g[1])}</p><p style="margin:0;font-weight:700;font-size:0.93rem;color:var(--ink);line-height:1.4;">${esc(isTa ? g[2] : g[3])}</p>${(isTa ? g[4] : g[5]) ? `<p style="margin:3px 0 0;font-size:0.78rem;color:var(--bronze);">${esc(isTa ? g[4] : g[5])}</p>` : ""}</div></div>`).join("");

    writePage("/about/", lang, {
      pageTitle: isTa ? "எங்களைப் பற்றி" : "About Us",
      metaDesc: isTa
        ? "திருவாவடுதுறை ஆதீனம், குரு பரம்பரை, திருவாவடுதுறை ஆதீன இசைப்பள்ளி மற்றும் டிவைன் பைன் ஆர்ட்ஸ் சபா பற்றிய விவரங்கள்."
        : "About Thiruvavaduthurai Adheenam, Guru Parampara, Thiruvavaduthurai Adheenam Isai Palli, and Divine Fine Arts Sabha.",
      bodyHtml: `
<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "நிறுவன வரலாறு & மரபு" : "Institutional Heritage"}</p><h1>${isTa ? "எங்களைப் பற்றி" : "About Us"}</h1><p class="taip-hero-intro" style="margin-top:10px;">${esc(isTa ? settings.tagline_ta : settings.tagline_en)}</p></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section>
<section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}<div class="taip-container taip-section-inner"><div class="taip-split" style="gap:48px;"><div><img src="${pAbout}assets/theme/images/aadheenam.jpg" alt="${isTa ? "திருவாவடுதுறை ஆதீனம்" : "Thiruvavaduthurai Adheenam"}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;box-shadow:0 18px 40px rgba(42,21,11,0.14);display:block;"/><p style="font-size:0.82rem;text-align:center;color:var(--muted);margin-top:12px;">${isTa ? "திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனம்" : "Thirukkailaya Paramparai Thiruvavaduthurai Adheenam"}</p></div><div><p class="taip-eyebrow">${isTa ? "ஆதீனம்" : "The Adheenam"}</p><h2 class="taip-h2" style="margin-bottom:20px;">${isTa ? "திருவாவடுதுறை ஆதீனம்" : "About Thiruvavaduthurai Adheenam"}</h2><p style="font-size:1.06rem;line-height:1.95;color:var(--ink);border-left:3px solid var(--gold);padding-left:20px;margin:0;">${isTa ? "<strong>திருவாவடுதுறை ஆதீனம்</strong>, தமிழ்நாட்டின் <strong>மயிலாடுதுறை மாவட்டத்தில் உள்ள திருவாவடுதுறையில்</strong> அமைந்துள்ள தென்னிந்தியாவின் மிகப் பழமையான மற்றும் முதன்மையான <strong>சைவத் திருமடங்களில்</strong> ஒன்றாகும். <strong>14-ஆம் நூற்றாண்டில் ஸ்ரீலஸ்ரீ நமச்சிவாய தேசிக மூர்த்திகளால்</strong> தோற்றுவிக்கப்பட்ட இவ்வாதீனம், <strong>சைவ சித்தாந்தத் தத்துவங்களையும் தமிழ் ஆன்மீக மரபுகளையும்</strong> பாதுகாத்து வளர்ப்பதைத் தனது தலையாய நோக்கமாகக் கொண்டு செயல்பட்டு வருகிறது. <strong>2012 நவம்பர் 23 முதல் 24-ஆம் பட்டம் ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்</strong> சிவஞான செங்கோலோச்சி வருகிறார்கள்." : "<strong>Thiruvavaduthurai Adheenam</strong>, located in <strong>Thiruvavaduthurai in Mayiladuthurai District</strong> of Tamil Nadu, is one of the oldest and foremost <strong>Saiva Adheenams</strong> in South India. Founded in the <strong>14th century by Srila Sri Namasivaya Desika Moorthigal</strong>, this Adheenam functions with the primary aim of preserving and nurturing <strong>Saiva Siddhanta philosophy and Tamil spiritual traditions</strong>. Since <strong>November 23, 2012, the 24th Pattam Srila Sri Ambalavana Desika Paramacharya Swamigal</strong> has been adorning the seat of spiritual leadership."}</p></div></div></div></section>
<section class="taip-section taip-section-warm">${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}<div class="taip-container taip-section-inner"><div style="text-align:center;margin-bottom:40px;"><p class="taip-eyebrow">${isTa ? "குரு பரம்பரை" : "Sacred Lineage"}</p><h2 class="taip-h2">${isTa ? "திருவாவடுதுறை ஆதீன குரு பரம்பரை" : "Guru Parampara of Thiruvavaduthurai Adheenam"}</h2></div><div class="taip-grid-2" style="gap:36px;margin-bottom:32px;"><div style="padding-top:18px;border-top:2px solid var(--kumkum);"><div style="display:flex;align-items:flex-start;gap:14px;">${natarajaPoint(pAbout, 34)}<div><p style="font-size:0.8rem;font-weight:700;color:var(--kumkum);margin:0 0 4px;">${isTa ? "முதல் பட்டம் • குரு முதல்வர்" : "1st Pattam • Guru Mudhalvar"}</p><h3 style="font-size:1.15rem;color:var(--ink);margin:0;">${isTa ? "ஸ்ரீலஸ்ரீ நமசிவாய மூர்த்திகள்" : "Srila Sri Namasivaya Moorthigal"}</h3></div></div>${g1Brief ? `<p style="margin:14px 0 0;font-size:0.95rem;color:var(--muted);line-height:1.8;">${nl2br(g1Brief)}</p>` : ""}</div><div style="padding-top:18px;border-top:2px solid var(--gold);"><div style="display:flex;align-items:flex-start;gap:14px;">${natarajaPoint(pAbout, 34)}<div><p style="font-size:0.8rem;font-weight:700;color:var(--bronze);margin:0 0 4px;">${isTa ? "இருபத்து நான்காம் பட்டம் (நவம்பர் 23, 2012 - தற்பொழுது வரை)" : "24th Pattam (Nov 23, 2012 - Present)"}</p><h3 style="font-size:1.15rem;color:var(--ink);margin:0;">${isTa ? "ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்" : "Srila Sri Ambalavana Desika Paramacharya Swamigal"}</h3></div></div>${g24Brief ? `<p style="margin:14px 0 0;font-size:0.95rem;color:var(--muted);line-height:1.8;">${nl2br(g24Brief)}</p>` : ""}</div></div><div style="text-align:center;"><button type="button" class="taip-btn taip-btn-primary" data-taip-accordion="taip-full-parampara" aria-expanded="false">${isTa ? "முழு குரு பரம்பரையைக் காண்க (24 பட்டங்கள்) &darr;" : "View Full Guru Parampara (24 Pattams) &darr;"}</button></div><div id="taip-full-parampara" class="taip-accordion-panel" hidden style="margin-top:28px;padding-top:24px;border-top:1px solid rgba(217,155,38,0.45);"><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px 28px;">${parampara}</div></div></div></section>
<section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}<div class="taip-container taip-section-inner" style="max-width:860px;"><div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:24px;"><div><p class="taip-eyebrow" style="margin:0 0 8px;">${esc(isTa ? settings.tagline_ta : settings.tagline_en)}</p><h2 class="taip-h2" style="margin:0;">${esc(isTa ? settings.name_ta : settings.name_en)}</h2></div>${natarajaPoint(pAbout, 40)}</div><div style="display:grid;gap:18px;font-size:1.05rem;line-height:1.95;color:var(--ink);">${isTa ? "<p style='margin:0;'>இந்தியாவின் வளமான கலாச்சாரப் பாரம்பரியத்தையும் நுண்கலைகளையும் பாதுகாத்து மேம்படுத்தும் நோக்கத்துடன் <strong>2016-ஆம் ஆண்டு டிவைன் பைன் ஆர்ட்ஸ் சபா</strong> தொடங்கப்பட்டது.</p><p style='margin:0;'><strong>திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின்</strong> அருளாசியுடன் நிறுவப்பட்ட <strong>திருவாவடுதுறை ஆதீன இசைப்பள்ளி</strong>, நம் <strong>பாரம்பரியக் கலைகளை</strong> இன்றைய தலைமுறைக்குக் கொண்டு சேர்ப்பதும், மாணவர்கள் தங்கள் திறமைகளையும் ஆர்வத்தையும் பல்வேறு கலை வடிவங்களில் வெளிப்படுத்த ஒரு <strong>சிறந்த மேடையை</strong> வழங்குவதுமே தலையாய நோக்கமாகக் கொண்டு செயல்பட்டு வருகிறது.</p><p style='margin:0;'><strong>தேவாரம், பரதம், பாட்டு, ஓவியம், யோகா, சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள்</strong> ஆகியவற்றை <strong>முறையான பாடத்திட்டத்தின் (Syllabus)</strong> கீழ் மாணவர்களுக்குக் கற்றுத் தருகிறோம்.</p>" : "<p style='margin:0;'><strong>Divine Fine Arts Sabha</strong> was started in <strong>2016</strong> with the aim of protecting and improving India's rich cultural heritage and fine arts.</p><p style='margin:0;'>Established with the blessings of <strong>Thirukkailaya Paramparai Thiruvavaduthurai Adheenam</strong>, <strong>Thiruvavaduthurai Adheenam Isai Palli</strong> functions with the primary objective of taking our <strong>traditional arts</strong> to today's generation and providing an <strong>ideal stage</strong> for students.</p><p style='margin:0;'>We teach <strong>Thevaram, Bharatham, Paattu, Oviyam, Yoga, Silambam, and Nattupura Kalaigal</strong> under a <strong>systematic syllabus</strong> with experienced teachers and graded examinations.</p>"}</div><div style="margin-top:44px;padding-top:32px;border-top:2px solid rgba(217,155,38,0.55);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px;"><div><h3 style="font-size:1.35rem;color:var(--kumkum);margin:0 0 6px;">${esc(isTa ? settings.md_ta : settings.md_en)}</h3><p style="color:var(--bronze);font-weight:700;margin:0 0 6px;font-size:0.95rem;">${esc((isTa ? "நிர்வாக இயக்குநர் — " : "Managing Director — ") + (isTa ? settings.name_ta : settings.name_en))}</p><p style="color:var(--muted);margin:0;font-size:0.93rem;">${esc(isTa ? settings.addr_ta : settings.addr_en)}</p></div><div style="display:flex;flex-wrap:wrap;gap:12px;"><a href="${pAbout}${routeToOut("/contact/", lang)}" class="taip-btn taip-btn-primary">${isTa ? "தொடர்பு கொள்ள &rarr;" : "Contact Us &rarr;"}</a><a href="https://wa.me/91${esc(settings.whatsapp)}" target="_blank" rel="noreferrer" class="taip-btn taip-btn-outline" style="color:var(--kumkum);border-color:var(--kumkum);">WhatsApp: ${esc(settings.whatsapp)}</a></div></div></div></section>`,
    });

    // 3. COURSES
    const pCourses = prefix("/courses/");
    const courseCards = courses.map((c, idx) => {
      const ct = isTa ? c.title_ta : c.title_en;
      const cd = isTa ? c.desc_ta : c.desc_en;
      const cs = isTa ? c.syllabus_ta : c.syllabus_en;
      const tplId = `taip-course-tpl-${idx}`;
      const waText = isTa
        ? `வணக்கம், ${settings.name_ta}-ல் "${ct}" பாடப்பிரிவு சேர்க்கை குறித்து விவரம் அறிய விரும்புகிறேன்.`
        : `Hello, I would like to enquire about admission for the "${ct}" course at ${settings.name_en}.`;
      const waUrl = `https://wa.me/91${settings.whatsapp}?text=${encodeURIComponent(waText)}`;
      return `<article class="taip-card" style="display:flex;flex-direction:column;border-top:4px solid var(--kumkum);"><div style="padding:26px;display:flex;flex-direction:column;flex:1;"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">${natarajaPoint(pCourses, 34)}</div><h3 style="font-size:1.25rem;color:var(--kumkum);margin:0 0 10px;">${esc(ct)}</h3><p style="flex:1;font-size:0.93rem;color:var(--muted);line-height:1.7;margin:0 0 20px;">${esc(trimWords(cd, 24))}</p><div><button type="button" class="taip-btn taip-btn-primary" data-taip-course-tpl="${tplId}" data-taip-course-title="${esc(ct)}" style="width:100%;justify-content:center;padding:11px 18px;font-size:0.88rem;">${isTa ? "பாடத்திட்டம் & விவரங்கள் &rarr;" : "View Syllabus &amp; Details &rarr;"}</button></div></div><template id="${tplId}"><div style="font-size:1rem;line-height:1.85;color:var(--ink);border-left:3px solid var(--gold);padding-left:16px;margin-bottom:18px;">${wpautop(cd)}</div>${cs ? renderSyllabusBlock(cs, `modal-course-${idx}`, isTa) : ""}<div style="margin-top:24px;padding-top:16px;border-top:1px solid rgba(217,155,38,0.35);display:flex;flex-wrap:wrap;gap:12px;"><a href="${waUrl}" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">${isTa ? "வாட்ஸ்அப்பில் விசாரிக்க &rarr;" : "Enquire on WhatsApp &rarr;"}</a></div></template></article>`;
    }).join("");

    writePage("/courses/", lang, {
      pageTitle: isTa ? "பாடப்பிரிவுகள்" : "Courses",
      metaDesc: isTa
        ? "தேவாரம், பரதம், பாட்டு, ஓவியம், யோகா, சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள் பாடத்திட்டம்."
        : "Courses and graded syllabi in Thevaram, Bharatham, Carnatic Vocal, Oviyam, Yoga, and Silambam.",
      bodyHtml: `
<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "கலைப் பாடத்திட்டம்" : "Curriculum"}</p><h1>${isTa ? "பாடப்பிரிவுகள்" : "Courses"}</h1><p class="taip-hero-intro" style="margin-top:10px;">${isTa ? "முறையான பாடத்திட்டம், அனுபவம் வாய்ந்த ஆசிரியர்களின் தனிப்பட்ட வழிகாட்டுதல் மற்றும் தரவரிசைத் தேர்வுகள்." : "Systematic syllabus, personal guidance from experienced teachers, and graded examinations."}</p></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section>
<section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}<div class="taip-container taip-section-inner"><div style="text-align:center;margin-bottom:36px;"><p class="taip-eyebrow" style="margin:0 0 6px;">${isTa ? "கலைப் பயிற்சிகள்" : "Disciplines & Syllabi"}</p><h2 class="taip-h2" style="margin:0;">${isTa ? "நாம் கற்பிக்கும் பாடப்பிரிவுகள்" : "Our Course Offerings"}</h2></div><div class="taip-grid-3">${courseCards}</div></div></section>
<div class="taip-modal-backdrop" id="taip-course-modal" hidden><div class="taip-modal" style="max-width:780px;width:94vw;max-height:88vh;display:flex;flex-direction:column;"><div class="taip-modal-head" style="flex-shrink:0;"><span id="taip-course-modal-title" style="font-size:1.1rem;font-weight:700;color:var(--gold);"></span><button type="button" id="taip-course-modal-close" style="background:none;border:none;color:var(--cream-ring);font-size:1.45rem;cursor:pointer;line-height:1;">&times;</button></div><div id="taip-course-modal-body" style="padding:26px;overflow-y:auto;"></div></div></div>`,
    });

    // 4. FACULTY
    const pFac = prefix("/faculty/");
    const facGrid = faculty.map((f) => {
      const fn = isTa ? f.name_ta : f.name_en;
      const fr = isTa ? f.role_ta : f.role_en;
      const fb = isTa ? f.bio_ta : f.bio_en;
      const img = f.photo ? `<img src="${assetUrl(pFac, f.photo)}" alt="${esc(fn)}" style="width:100%;height:100%;object-fit:cover;"/>` : `<span style="font-size:0.8rem;color:var(--bronze);">${isTa ? "[ஆசிரியர் புகைப்படம்]" : "[Faculty Photo]"}</span>`;
      return `<article class="taip-card"><div style="aspect-ratio:4/3;background:rgba(253,230,184,0.55);display:flex;align-items:center;justify-content:center;overflow:hidden;">${img}</div><div style="padding:22px;"><p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 6px;">${esc(fr)}</p><h2 style="font-size:1.12rem;color:var(--ink);margin-bottom:8px;">${esc(fn)}</h2><p style="font-size:0.9rem;color:var(--muted);margin:0;">${esc(fb)}</p></div></article>`;
    }).join("");

    writePage("/faculty/", lang, {
      pageTitle: isTa ? "ஆசிரியர்கள்" : "Faculty",
      metaDesc: isTa ? "திருவாவடுதுறை ஆதீன இசைப்பள்ளி கலை ஆசிரியர்கள் விவரம்." : "Faculty profiles at Thiruvavaduthurai Adheenam Isai Palli.",
      bodyHtml: `<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "குருமார்கள்" : "Teachers"}</p><h1>${isTa ? "ஆசிரியர்கள்" : "Faculty"}</h1></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section><section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}<div class="taip-container taip-section-inner"><div class="taip-grid-3">${facGrid}</div></div></section>`,
    });

    // 5. NEWS & UPDATES + DETAIL PAGES
    const pNews = prefix("/news/");
    const newsGrid = news.map((n) => {
      const t = isTa ? n.title_ta : n.title_en;
      const d = isTa ? n.desc_ta : n.desc_en;
      const img = n.featured_image ? assetUrl(pNews, n.featured_image) : `${pNews}assets/theme/images/logo.jpg`;
      const imgStyle = n.featured_image ? "width:100%;height:100%;object-fit:fill;display:block;" : "width:100%;height:100%;object-fit:contain;padding:20px;box-sizing:border-box;display:block;";
      const detail = `${pNews}${routeToOut(`/updates/${n.slug}/`, lang)}`;
      return `<article class="taip-card"><div style="display:flex;flex-direction:column;height:100%;"><a href="${detail}" style="display:block;aspect-ratio:1/1;background:rgba(253,230,184,0.35);overflow:hidden;text-decoration:none;"><img src="${img}" alt="${esc(t)}" style="${imgStyle}"/></a><div style="padding:22px;display:flex;flex-direction:column;flex:1;"><p style="font-size:0.78rem;font-weight:700;color:var(--bronze);margin:0 0 8px;">${esc(n.date)}</p><h2 style="font-size:1.08rem;color:var(--ink);margin-bottom:8px;"><a href="${detail}" style="color:inherit;text-decoration:none;">${esc(t)}</a></h2><div style="flex:1;font-size:0.92rem;color:var(--muted);">${esc(trimWords(d, 24))}</div><p style="margin-top:14px;margin-bottom:0;"><a href="${detail}" style="color:var(--kumkum);font-weight:700;font-size:0.86rem;text-decoration:none;">${isTa ? "விவரமாகப் பார்க்க &rarr;" : "Read in Detail &rarr;"}</a></p></div></div></article>`;
    }).join("");

    writePage("/news/", lang, {
      pageTitle: isTa ? "செய்திகள் & அறிவிப்புகள்" : "News & Updates",
      metaDesc: isTa ? "திருவாவடுதுறை ஆதீன இசைப்பள்ளி – டிவைன் பைன் ஆர்ட்ஸ் சபா நிகழ்ச்சிகள் மற்றும் அறிவிப்புகள்." : "Latest programmes, events, and announcements from Thiruvavaduthurai Adheenam Isai Palli – Divine Fine Arts Sabha.",
      bodyHtml: `<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "செய்திகள் & நிகழ்வுகள்" : "Updates"}</p><h1>${isTa ? "செய்திகள் & அறிவிப்புகள்" : "News & Updates"}</h1></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section><section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}<div class="taip-container taip-section-inner"><div class="taip-grid-3">${newsGrid}</div></div></section>`,
    });

    for (const n of news) {
      const uRoute = `/updates/${n.slug}/`;
      const pUp = prefix(uRoute);
      const t = isTa ? n.title_ta : n.title_en;
      const d = isTa ? n.desc_ta : n.desc_en;
      const imgBlock = n.featured_image
        ? `<div class="taip-card" style="padding:10px;margin-bottom:28px;background:#fff;"><button type="button" data-taip-zoom="${assetUrl(pUp, n.featured_image)}" style="display:block;width:100%;padding:0;border:none;background:none;cursor:zoom-in;"><img src="${assetUrl(pUp, n.featured_image)}" alt="${esc(t)}" style="width:100%;max-height:620px;object-fit:contain;border-radius:10px;display:block;margin:0 auto;"/></button><p style="text-align:center;font-size:0.78rem;color:var(--muted);margin:8px 0 4px;">${isTa ? "பெரிதாகப் பார்க்க படத்தை கிளிக் செய்யவும்" : "Click image to view full size"}</p></div>`
        : `<div class="taip-card" style="padding:24px;margin-bottom:28px;background:rgba(253,230,184,0.28);text-align:center;"><img src="${pUp}assets/theme/images/logo.jpg" alt="${esc(t)}" style="max-height:220px;width:auto;object-fit:contain;display:block;margin:0 auto;"/></div>`;
      const extraImgs = (n.gallery_images || []).length
        ? `<div style="margin-top:36px;"><p class="taip-eyebrow">${isTa ? "கூடுதல் புகைப்படங்கள் / செய்தித் துணுக்குகள்" : "Additional Photos & Clippings"}</p><h2 class="taip-h2" style="margin-bottom:20px;">${isTa ? "நிகழ்வுப் படங்கள்" : "Event & Clipping Gallery"}</h2><div class="taip-grid-3">${n.gallery_images.map((gi) => `<button type="button" class="taip-card" data-taip-zoom="${assetUrl(pUp, gi)}" style="padding:0;cursor:zoom-in;aspect-ratio:1/1;"><img src="${assetUrl(pUp, gi)}" alt="${esc(t)}" style="width:100%;height:100%;object-fit:fill;display:block;"/></button>`).join("")}</div></div>`
        : "";

      writePage(uRoute, lang, {
        pageTitle: t,
        metaDesc: trimWords(d, 28),
        ogImage: n.featured_image || "",
        extraSchema: {
          "@context": "https://schema.org",
          "@type": "NewsArticle",
          headline: t,
          datePublished: n.date,
          description: trimWords(d, 30),
        },
        bodyHtml: `<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:46px;padding-bottom:24px;"><p style="margin:0 0 10px;"><a href="${pUp}${routeToOut("/news/", lang)}" style="color:var(--gold);font-size:0.86rem;font-weight:700;text-decoration:none;">&larr; ${isTa ? "செய்திகள் & அறிவிப்புகளுக்குத் திரும்பு" : "Back to News & Updates"}</a></p><p class="taip-eyebrow" style="color:var(--cream-ring);margin-bottom:6px;">${esc(n.date)}</p><h1 style="font-size:clamp(1.6rem,3.5vw,2.4rem);">${esc(t)}</h1></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section><section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-tr")}<div class="taip-container taip-section-inner" style="max-width:960px;">${imgBlock}<div class="taip-card" style="padding:28px 30px;margin-bottom:28px;"><div style="font-size:1rem;line-height:1.85;color:var(--ink);">${wpautop(d)}</div>${n.pdf_url ? `<p style="margin-top:20px;margin-bottom:0;"><a href="${assetUrl(pUp, n.pdf_url)}" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">${isTa ? "PDF பதிவிறக்கம் &rarr;" : "Download PDF &rarr;"}</a></p>` : ""}</div>${n.video_url ? `<div class="taip-card" style="padding:12px;margin-bottom:28px;background:#fff;"><p class="taip-eyebrow" style="margin:6px 10px 10px;">${isTa ? "காணொளி" : "Video"}</p><div style="border-radius:10px;overflow:hidden;">${renderVideoEmbed(n.video_url)}</div></div>` : ""}${extraImgs}</div></section><div class="taip-modal-backdrop" id="taip-zoom-modal" hidden><div style="position:relative;max-width:92vw;max-height:90vh;display:flex;flex-direction:column;align-items:center;"><button type="button" id="taip-zoom-close" style="align-self:flex-end;margin-bottom:8px;background:var(--kumkum);color:#fff;border:1px solid var(--gold);border-radius:999px;width:36px;height:36px;font-size:1.3rem;cursor:pointer;">&times;</button><img id="taip-zoom-img" src="" alt="" style="max-width:92vw;max-height:82vh;object-fit:contain;border-radius:10px;box-shadow:0 20px 50px rgba(0,0,0,0.5);background:#fff;"/></div></div>`,
      });
    }

    // 6. GALLERY
    const pGal = prefix("/gallery/");
    const galItems = [];
    for (const n of news) {
      const t = isTa ? n.title_ta : n.title_en;
      const detail = `${pGal}${routeToOut(`/updates/${n.slug}/`, lang)}`;
      const imgs = [...new Set([n.featured_image, ...(n.gallery_images || [])].filter(Boolean))];
      for (const im of imgs) {
        galItems.push(`<article class="taip-card" data-filter-item="gallery" data-cat="photo"><div style="display:flex;flex-direction:column;height:100%;"><button type="button" data-taip-zoom="${assetUrl(pGal, im)}" style="display:block;width:100%;padding:0;border:none;background:rgba(253,230,184,0.35);cursor:zoom-in;aspect-ratio:1/1;overflow:hidden;"><img src="${assetUrl(pGal, im)}" alt="${esc(t)}" style="width:100%;height:100%;object-fit:fill;display:block;"/></button><div style="padding:18px;display:flex;flex-direction:column;flex:1;"><p style="font-size:0.75rem;font-weight:700;color:var(--bronze);margin:0 0 4px;">${esc(n.date)}</p><h2 style="font-size:1rem;color:var(--ink);margin-bottom:10px;flex:1;">${esc(t)}</h2><a href="${detail}" style="color:var(--kumkum);font-weight:700;font-size:0.84rem;text-decoration:none;">${isTa ? "தொடர்புடைய செய்தியைப் பார்க்க &rarr;" : "View Related News &rarr;"}</a></div></div></article>`);
      }
      if (n.video_url) {
        galItems.push(`<article class="taip-card" data-filter-item="gallery" data-cat="video"><div style="display:flex;flex-direction:column;height:100%;"><div style="background:#000;overflow:hidden;">${renderVideoEmbed(n.video_url)}</div><div style="padding:18px;display:flex;flex-direction:column;flex:1;"><p style="font-size:0.75rem;font-weight:700;color:var(--bronze);margin:0 0 4px;">${esc(n.date)}</p><h2 style="font-size:1rem;color:var(--ink);margin-bottom:10px;flex:1;">${esc(t)}</h2><a href="${detail}" style="color:var(--kumkum);font-weight:700;font-size:0.84rem;text-decoration:none;">${isTa ? "தொடர்புடைய செய்தியைப் பார்க்க &rarr;" : "View Related News &rarr;"}</a></div></div></article>`);
      }
    }

    writePage("/gallery/", lang, {
      pageTitle: isTa ? "காட்சியகம்" : "Gallery",
      metaDesc: isTa ? "நிகழ்ச்சிப் புகைப்படங்கள் மற்றும் காணொளிகள்." : "Event photographs and videos from Thiruvavaduthurai Adheenam Isai Palli.",
      bodyHtml: `<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "புகைப்படம் & காணொளி" : "Photos & Videos"}</p><h1>${isTa ? "காட்சியகம்" : "Gallery"}</h1></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section><section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}<div class="taip-container taip-section-inner"><div class="taip-pills"><button type="button" class="taip-pill is-active" data-group="gallery" data-taip-filter="all">${isTa ? "அனைத்தும்" : "All"}</button><button type="button" class="taip-pill" data-group="gallery" data-taip-filter="photo">${isTa ? "புகைப்படங்கள்" : "Photographs"}</button><button type="button" class="taip-pill" data-group="gallery" data-taip-filter="video">${isTa ? "காணொளிகள்" : "Videos"}</button></div><div class="taip-grid-3">${galItems.join("")}</div></div></section><div class="taip-modal-backdrop" id="taip-zoom-modal" hidden><div style="position:relative;max-width:92vw;max-height:90vh;display:flex;flex-direction:column;align-items:center;"><button type="button" id="taip-zoom-close" style="align-self:flex-end;margin-bottom:8px;background:var(--kumkum);color:#fff;border:1px solid var(--gold);border-radius:999px;width:36px;height:36px;font-size:1.3rem;cursor:pointer;">&times;</button><img id="taip-zoom-img" src="" alt="" style="max-width:92vw;max-height:82vh;object-fit:contain;border-radius:10px;box-shadow:0 20px 50px rgba(0,0,0,0.5);background:#fff;"/></div></div>`,
    });

    // 7. CONTACT
    const pCon = prefix("/contact/");
    const courseOpts = courses.map((c) => {
      const ct = isTa ? c.title_ta : c.title_en;
      return `<option value="${esc(ct)}">${esc(ct)}</option>`;
    }).join("");

    writePage("/contact/", lang, {
      pageTitle: isTa ? "தொடர்பு கொள்ள" : "Contact Us",
      metaDesc: isTa
        ? `கரூர் முகவரி, தொலைபேசி ${settings.phone}, வாட்ஸ்அப் ${settings.whatsapp} – சேர்க்கை தொடர்பு.`
        : `Contact Thiruvavaduthurai Adheenam Isai Palli in Karur. Phone: ${settings.phone}, WhatsApp: ${settings.whatsapp}.`,
      bodyHtml: `<section class="taip-hero"><div class="taip-hero-overlay"></div><div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;"><p class="taip-eyebrow" style="color:var(--gold);">${isTa ? "சேர்க்கை & தொடர்பு" : "Reach Us"}</p><h1>${isTa ? "தொடர்பு கொள்ள" : "Contact Us"}</h1></div><div class="taip-hero-frieze" aria-hidden="true"><span class="taip-frieze-line"></span>${gopuramSvg("#D99B26", "#FDE6B8", "#2A150B", "taip-gopuram-svg-frieze")}<span class="taip-frieze-line"></span></div></section><section class="taip-section">${mandalaSvg("taip-bg-mandala taip-bg-mandala-bl")}<div class="taip-container taip-section-inner"><div class="taip-grid-2" style="gap:32px;align-items:start;"><form id="taip-wa-form" class="taip-card taip-card-static" style="padding:28px;border-top:4px solid var(--kumkum);display:flex;flex-direction:column;gap:16px;min-width:0;width:100%;box-sizing:border-box;"><div><p class="taip-eyebrow" style="margin:0 0 4px;">${isTa ? "சேர்க்கை மற்றும் தகவல்களுக்கு" : "Admissions & Queries"}</p><h2 class="taip-h2" style="font-size:1.45rem;color:var(--kumkum);margin:0;">${isTa ? "விசாரணைப் படிவம்" : "Enquiry Form"}</h2></div><div><label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;">${isTa ? "பெயர் *" : "Full Name *"}</label><input type="text" name="taip_name" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);"/></div><div><label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;">${isTa ? "தொலைபேசி எண் *" : "Phone Number *"}</label><input type="tel" name="taip_phone" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);"/></div><div><label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;">${isTa ? "பாடப்பிரிவு (விருப்பம்)" : "Course (Optional)"}</label><select name="taip_course_choice" style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);"><option value="">${isTa ? "-- தேர்ந்தெடுக்கவும் --" : "-- Select --"}</option>${courseOpts}</select></div><div><label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;">${isTa ? "செய்தி *" : "Message *"}</label><textarea name="taip_message" rows="4" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);"></textarea></div><div style="padding-top:4px;"><button type="submit" class="taip-btn taip-btn-primary" style="width:100%;justify-content:center;">${isTa ? "வாட்ஸ்அப்பில் அனுப்பவும் &rarr;" : "Send Enquiry via WhatsApp &rarr;"}</button></div></form><div class="taip-card taip-card-static" style="padding:28px;border-top:4px solid var(--gold);background:rgba(255,253,248,0.98);min-width:0;width:100%;box-sizing:border-box;"><div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px;"><div><p class="taip-eyebrow" style="margin:0 0 4px;">${isTa ? "நேரடித் தொடர்பு" : "Institution Desk"}</p><h2 class="taip-h2" style="font-size:1.45rem;color:var(--kumkum);margin:0;">${isTa ? "அலுவலக முகவரி & தொடர்பு" : "Office Address & Contact"}</h2></div>${natarajaPoint(pCon, 34)}</div><div style="display:grid;gap:0;"><div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);"><p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">${isTa ? "நிர்வாக இயக்குநர்" : "Managing Director"}</p><p style="margin:0;font-size:1.05rem;font-weight:700;color:var(--ink);">${esc(isTa ? settings.md_ta : settings.md_en)}</p></div><div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);"><p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">${isTa ? "முகவரி" : "Address"}</p><p style="margin:0;font-size:0.96rem;line-height:1.7;color:var(--ink);">${esc(isTa ? settings.addr_ta : settings.addr_en)}</p></div><div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);"><p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">${isTa ? "தொலைபேசி" : "Phone"}</p><p style="margin:0;font-size:1.05rem;font-weight:700;"><a href="tel:${esc(settings.phone)}" style="color:var(--kumkum);text-decoration:none;">${esc(settings.phone)}</a></p></div><div style="padding:14px 0 0;border-top:1px dashed rgba(217,155,38,0.45);"><p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 10px;">${isTa ? "சேர்க்கை & வாட்ஸ்அப்" : "Admissions & WhatsApp"}</p><div style="display:flex;flex-wrap:wrap;gap:10px;"><a href="https://wa.me/91${esc(settings.whatsapp)}" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary" style="padding:10px 20px;font-size:0.88rem;">${isTa ? "வாட்ஸ்அப்:" : "WhatsApp:"} ${esc(settings.whatsapp)}</a><a href="tel:${esc(settings.phone)}" class="taip-btn taip-btn-outline" style="padding:10px 18px;font-size:0.88rem;color:var(--kumkum);border-color:var(--kumkum);">${isTa ? "அழைக்க:" : "Call:"} ${esc(settings.phone)}</a></div></div></div></div></div></div></section><script>document.getElementById("taip-wa-form").addEventListener("submit",function(e){e.preventDefault();var f=e.target;var n=f.taip_name.value||"";var p=f.taip_phone.value||"";var c=f.taip_course_choice.value||"";var m=f.taip_message.value||"";var t=document.documentElement.getAttribute("data-lang")==="ta";var l=[t?"வணக்கம், ${settings.name_ta} விசாரணை:":"Hello, Enquiry for ${settings.name_en}:",(t?"பெயர்: ":"Name: ")+n,(t?"தொலைபேசி: ":"Phone: ")+p];if(c)l.push((t?"பாடப்பிரிவு: ":"Course: ")+c);l.push((t?"செய்தி: ":"Message: ")+m);window.open("https://wa.me/91${settings.whatsapp}?text="+encodeURIComponent(l.join("\\n")),"_blank","noopener");});</script>`,
    });
  }

  // Write sitemap.xml, llms.txt, and .nojekyll
  const sitemapXml = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${sitemapUrls.map((u) => `  <url><loc>${esc(u)}</loc></url>`).join("\n")}\n</urlset>\n`;
  fs.writeFileSync(path.join(DOCS_DIR, "sitemap.xml"), sitemapXml, "utf8");

  const llmsTxt = `# ${settings.name_en} (${settings.name_ta})\n\n> ${settings.tagline_en} / ${settings.tagline_ta}\n\n- Managing Director: ${settings.md_en}\n- Address: ${settings.addr_en}\n- Phone: ${settings.phone}\n- WhatsApp (Admissions): ${settings.whatsapp}\n- Courses: ${courses.map((c) => c.title_en).join(", ")}\n- Website: ${siteUrl}/\n`;
  fs.writeFileSync(path.join(DOCS_DIR, "llms.txt"), llmsTxt, "utf8");
  fs.writeFileSync(path.join(DOCS_DIR, ".nojekyll"), "", "utf8");

  console.log(`Built ${sitemapUrls.length} pages + sitemap.xml + llms.txt into docs/`);
}

build();
