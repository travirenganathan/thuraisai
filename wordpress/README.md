# Thiruvavaduthurai Adheenam Isai Palli — WordPress Theme & CMS Plugin

Custom bilingual (Tamil default + English toggle) WordPress theme (`taip-theme`) and companion CMS plugin (`sabha-cms-core`) for **திருவாவடுதுறை ஆதீன இசைப்பள்ளி / Thiruvavaduthurai Adheenam Isai Palli**.

---

## Folder Structure

- `wordpress/themes/taip-theme/` — Custom PHP theme (no Elementor/Divi or page builders)
- `wordpress/sabha-cms-core/` — Custom CMS plugin keeping content separate from the theme:
  - **Courses** (`taip_course`) — Bilingual Title, Description, Syllabus, Learning Levels, Duration, Eligibility
  - **News & Updates** (`taip_news`) — Category (`Programmes` / `Announcements`), Date, Bilingual Title & Summary, Featured Image, PDF attachment
  - **Faculty** (`taip_faculty`) — Bilingual Name, Role, Discipline, Bio, Portrait
  - **Gallery Photos** (`gallery_album`) & **Gallery Videos** (`video_item`)
  - **Inquiries Inbox** (`inquiry`) — Contact/Admission submissions + CSV Export
  - **Isai Palli Settings** — Institution name, tagline, logo, Aadheenam photograph, phone (`8610325998`), WhatsApp (`9750021080`), Karur address, Managing Director, and About Us / Guru Parampara placeholders.

---

## 1. Installing on LocalWP (Local Testing)

1. Open **LocalWP** and create a new WordPress site (e.g., `taip-site`).
2. Open the site folder (`app/public/wp-content/`):
   - Copy `wordpress/themes/taip-theme` into `wp-content/themes/taip-theme`
   - Copy `wordpress/sabha-cms-core` into `wp-content/plugins/sabha-cms-core`
3. Open **WP Admin** (`/wp-admin`):
   - Go to **Appearance → Themes** and activate **Thiruvavaduthurai Adheenam Isai Palli**.
   - Go to **Plugins** and activate **Sabha CMS Core (Thiruvavaduthurai Adheenam Isai Palli)**.
4. Go to **Isai Palli Settings** in the left sidebar and click **Seed Starter Pages & Content**:
   - This automatically creates the 6 site pages (`About Us`, `Courses`, `Faculty`, `News & Updates`, `Gallery`, `Contact Us`) with their custom templates (`page-about.php`, `page-courses.php`, `page-faculty.php`, `page-news.php`, `page-gallery.php`, `page-contact.php`) and seeds starter Courses, News & Updates, and placeholder Faculty profiles.
5. Set the Homepage:
   - Go to **Pages → Add New**, title it `Home`, and click **Publish**.
   - Go to **Settings → Reading**, select **A static page**, choose **Home** as the **Homepage**, and click **Save Changes**.
   - Go to **Settings → Permalinks**, select **Post name**, and click **Save Changes**.
6. Click **Open Site** in LocalWP to preview the Tamil-default homepage and switch between Tamil / English from the header.

---

## 2. Deploying to Hostinger (Production)

1. On **Hostinger hPanel**, install WordPress on your domain (using Auto Installer).
2. Compress `taip-theme` into `taip-theme.zip` and `sabha-cms-core` into `sabha-cms-core.zip`:
   - In **WP Admin → Appearance → Themes → Add New → Upload Theme**, upload and activate `taip-theme.zip`.
   - In **WP Admin → Plugins → Add New → Upload Plugin**, upload and activate `sabha-cms-core.zip`.
3. Follow steps **4 & 5** above (**Isai Palli Settings → Seed Starter Pages & Content**, set static **Home** page in **Settings → Reading**, and set **Post name** in **Settings → Permalinks**).
4. Replace all placeholder entries (Faculty profiles, confirmed Course durations/eligibility/syllabi, Guru Parampara details, and Gallery photos) directly in **WP Admin**.
