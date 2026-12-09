import fs from "node:fs";
import path from "node:path";

const BASE_URL = "http://natiyapallilocal.local";
const ROOT_DIR = process.cwd();
const DOCS_DIR = path.join(ROOT_DIR, "docs");
const THEME_ASSETS_SRC = path.join(ROOT_DIR, "wordpress", "themes", "taip-theme", "assets");
const THEME_ASSETS_DST = path.join(DOCS_DIR, "assets", "theme");
const UPLOADS_DST = path.join(DOCS_DIR, "assets", "uploads");

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function copyDir(src, dst) {
  ensureDir(dst);
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dst, entry.name);
    if (entry.isDirectory()) copyDir(s, d);
    else fs.copyFileSync(s, d);
  }
}

async function fetchText(url) {
  const res = await fetch(url, { headers: { "User-Agent": "TAIP-Static-Exporter/1.0" } });
  if (!res.ok) throw new Error(`HTTP ${res.status} for ${url}`);
  return await res.text();
}

async function downloadBinary(url, dstPath) {
  if (fs.existsSync(dstPath)) return;
  const res = await fetch(url);
  if (!res.ok) return;
  const buf = Buffer.from(await res.arrayBuffer());
  ensureDir(path.dirname(dstPath));
  fs.writeFileSync(dstPath, buf);
}

function relPrefixForOut(outRelPath) {
  const depth = outRelPath.split("/").length - 1;
  return depth === 0 ? "./" : "../".repeat(depth);
}

function routeToOutPath(route, lang) {
  const clean = route.replace(/^\/+|\/+$/g, "");
  if (lang === "en") {
    return clean ? `en/${clean}/index.html` : "en/index.html";
  }
  return clean ? `${clean}/index.html` : "index.html";
}

function discoverUpdateRoutes(html) {
  const routes = new Set();
  const re = /https?:\/\/natiyapallilocal\.local(\/updates\/[^"'?#\s<>]+\/?)/gi;
  let m;
  while ((m = re.exec(html)) !== null) {
    let r = m[1];
    if (!r.endsWith("/")) r += "/";
    routes.add(r);
  }
  return [...routes];
}

function discoverUploads(html) {
  const urls = new Set();
  const re = /https?:\/\/natiyapallilocal\.local\/wp-content\/uploads\/([^"'?#\s<>]+)/gi;
  let m;
  while ((m = re.exec(html)) !== null) {
    urls.add(m[1]);
  }
  return [...urls];
}

function rewriteHtml(html, route, lang) {
  const outRel = routeToOutPath(route, lang);
  const prefix = relPrefixForOut(outRel);

  // 1. Rewrite theme assets & uploads
  html = html.replace(
    /https?:\/\/natiyapallilocal\.local\/wp-content\/themes\/taip-theme\/assets\//gi,
    `${prefix}assets/theme/`
  );
  html = html.replace(
    /https?:\/\/natiyapallilocal\.local\/wp-content\/uploads\//gi,
    `${prefix}assets/uploads/`
  );

  // 2. Rewrite language switcher links (?lang=ta / ?lang=en) on the current page
  const taTarget = `${prefix}${routeToOutPath(route, "ta")}`;
  const enTarget = `${prefix}${routeToOutPath(route, "en")}`;
  html = html.replace(
    /href="[^"]*\?lang=ta[^"]*"/gi,
    `href="${taTarget}"`
  );
  html = html.replace(
    /href="[^"]*\?lang=en[^"]*"/gi,
    `href="${enTarget}"`
  );

  // 3. Rewrite internal site links (preserving current language)
  html = html.replace(
    /href="https?:\/\/natiyapallilocal\.local(\/[^"#?]*)?(\?lang=(ta|en))?(#[^"]*)?"/gi,
    (full, p = "/", _qs, qLang, hash = "") => {
      if (p.includes("/wp-content/") || p.includes("/wp-admin/") || p.includes("/wp-json/")) {
        return full;
      }
      const targetLang = qLang || lang;
      const targetOut = routeToOutPath(p, targetLang);
      return `href="${prefix}${targetOut}${hash || ""}"`;
    }
  );

  // 4. Remove WP REST / oEmbed discovery tags that point to localhost
  html = html.replace(/<link[^>]+natiyapallilocal\.local[^>]+>/gi, "");

  // 5. On static Contact page, intercept form submit to open prefilled WhatsApp directly
  if (route === "/contact/") {
    const waScript = `
<script>
document.addEventListener("DOMContentLoaded", function () {
  var form = document.querySelector("form.taip-card");
  if (!form) return;
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var name = (form.querySelector('[name="taip_name"]') || {}).value || "";
    var phone = (form.querySelector('[name="taip_phone"]') || {}).value || "";
    var course = (form.querySelector('[name="taip_course_choice"]') || {}).value || "";
    var msg = (form.querySelector('[name="taip_message"]') || {}).value || "";
    var isTa = document.documentElement.getAttribute("data-lang") === "ta";
    var lines = [
      isTa ? "வணக்கம், திருவாவடுதுறை ஆதீன இசைப்பள்ளி - டிவைன் பைன் ஆர்ட்ஸ் சபா விசாரணை:" : "Hello, Enquiry for Thiruvavaduthurai Adheenam Isai Palli - Divine Fine Arts Sabha:",
      (isTa ? "பெயர்: " : "Name: ") + name,
      (isTa ? "தொலைபேசி: " : "Phone: ") + phone
    ];
    if (course) lines.push((isTa ? "பாடப்பிரிவு: " : "Course: ") + course);
    lines.push((isTa ? "செய்தி: " : "Message: ") + msg);
    var url = "https://wa.me/919750021080?text=" + encodeURIComponent(lines.join("\\n"));
    window.open(url, "_blank", "noopener");
  });
});
</script>
</body>`;
    html = html.replace(/<\/body>/i, waScript);
  }

  return html;
}

async function main() {
  if (fs.existsSync(DOCS_DIR)) {
    fs.rmSync(DOCS_DIR, { recursive: true, force: true });
  }
  ensureDir(DOCS_DIR);
  fs.writeFileSync(path.join(DOCS_DIR, ".nojekyll"), "");
  copyDir(THEME_ASSETS_SRC, THEME_ASSETS_DST);

  const baseRoutes = ["/", "/about/", "/courses/", "/faculty/", "/news/", "/gallery/", "/contact/"];
  const discoveredUpdates = new Set();
  const uploadFiles = new Set();
  const pages = [];

  // First pass: fetch base routes in Tamil to discover all /updates/<slug>/ pages
  for (const r of baseRoutes) {
    const htmlTa = await fetchText(`${BASE_URL}${r}?lang=ta`);
    discoverUpdateRoutes(htmlTa).forEach((u) => discoveredUpdates.add(u));
    discoverUploads(htmlTa).forEach((f) => uploadFiles.add(f));
    pages.push({ route: r, lang: "ta", html: htmlTa });

    const htmlEn = await fetchText(`${BASE_URL}${r}?lang=en`);
    discoverUpdateRoutes(htmlEn).forEach((u) => discoveredUpdates.add(u));
    discoverUploads(htmlEn).forEach((f) => uploadFiles.add(f));
    pages.push({ route: r, lang: "en", html: htmlEn });
  }

  // Second pass: fetch all discovered /updates/<slug>/ detail pages
  for (const u of discoveredUpdates) {
    const htmlTa = await fetchText(`${BASE_URL}${u}?lang=ta`);
    discoverUploads(htmlTa).forEach((f) => uploadFiles.add(f));
    pages.push({ route: u, lang: "ta", html: htmlTa });

    const htmlEn = await fetchText(`${BASE_URL}${u}?lang=en`);
    discoverUploads(htmlEn).forEach((f) => uploadFiles.add(f));
    pages.push({ route: u, lang: "en", html: htmlEn });
  }

  // Download all referenced wp-content/uploads assets
  for (const rel of uploadFiles) {
    const url = `${BASE_URL}/wp-content/uploads/${rel}`;
    const dst = path.join(UPLOADS_DST, rel.split("/").join(path.sep));
    await downloadBinary(url, dst);
  }

  // Write rewritten HTML files
  for (const p of pages) {
    const outRel = routeToOutPath(p.route, p.lang);
    const dst = path.join(DOCS_DIR, outRel.split("/").join(path.sep));
    ensureDir(path.dirname(dst));
    const finalHtml = rewriteHtml(p.html, p.route, p.lang);
    fs.writeFileSync(dst, finalHtml, "utf8");
  }

  console.log(`Exported ${pages.length} HTML pages and ${uploadFiles.size} upload assets to docs/`);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
