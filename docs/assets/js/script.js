/* ==========================================================================
   Thiruvavaduthurai Adheenam Isai Palli — interactions
   Shared by the Tamil (index.html) and English (en/index.html) pages.
   ========================================================================== */

document.documentElement.classList.add("js");

(function () {
  "use strict";

  const isEN = (document.documentElement.lang || "ta").toLowerCase().startsWith("en");
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const ui = isEN
    ? {
        menuOpen: "Open navigation menu",
        menuClose: "Close navigation menu",
        marqueePause: "Pause the event gallery motion",
        marqueePlay: "Resume the event gallery motion",
        practical: "Practical",
        theory: "Theory",
        fullSyllabus: (count, hasPre) => `Full syllabus · ${count} grades${hasPre ? " + pre-grade" : ""}`,
        syllabusStatus: "Syllabus status",
        syllabusPendingTitle: "Grade-wise syllabus coming soon",
        syllabusPendingBody:
          "The confirmed grade-wise syllabus for this discipline has not been published yet. Please contact us for the current syllabus and class details.",
        call: "Call 86103 25998",
        whatsapp: "WhatsApp",
        courseMarqueePause: "Pause the course card motion",
        courseMarqueePlay: "Resume the course card motion"
      }
    : {
        menuOpen: "வழிசெலுத்தல் மெனுவைத் திறக்கவும்",
        menuClose: "வழிசெலுத்தல் மெனுவை மூடவும்",
        marqueePause: "நிகழ்வுப் படங்களின் அசைவை நிறுத்து",
        marqueePlay: "நிகழ்வுப் படங்களின் அசைவைத் தொடங்கு",
        practical: "நடைமுறைப் பயிற்சி",
        theory: "கோட்பாடு",
        fullSyllabus: (count, hasPre) => `முழுப் பாடத்திட்டம் · ${count} தரங்கள்${hasPre ? " + முன்நிலை" : ""}`,
        syllabusStatus: "பாடத்திட்ட நிலை",
        syllabusPendingTitle: "தரம் வாரியான பாடத்திட்டம் விரைவில்",
        syllabusPendingBody:
          "இந்தப் பாடப்பிரிவின் உறுதி செய்யப்பட்ட தரம் வாரியான பாடத்திட்டம் இன்னும் வெளியிடப்படவில்லை. தற்போதைய பாடத்திட்டம் மற்றும் வகுப்பு விவரங்களுக்கு எங்களைத் தொடர்பு கொள்ளுங்கள்.",
        call: "போன்: 86103 25998",
        whatsapp: "வாட்ஸ்அப்",
        courseMarqueePause: "பாடப்பிரிவு அட்டைகளின் அசைவை நிறுத்து",
        courseMarqueePlay: "பாடப்பிரிவு அட்டைகளின் அசைவைத் தொடங்கு"
      };

  /* ---------------------------------------------------------------------
     Sticky header
  --------------------------------------------------------------------- */
  const header = document.getElementById("site-header");

  if (header) {
    const onScroll = () => {
      header.classList.toggle("is-scrolled", window.scrollY > 24);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------------------------------------------------------------------
     Mobile navigation
  --------------------------------------------------------------------- */
  const toggle = document.getElementById("nav-toggle");
  const menu = document.getElementById("nav-menu");

  if (toggle && menu) {
    const setMenu = (open) => {
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? ui.menuClose : ui.menuOpen);
      menu.classList.toggle("is-open", open);
      document.body.classList.toggle("menu-open", open);
    };

    toggle.addEventListener("click", () => {
      setMenu(toggle.getAttribute("aria-expanded") !== "true");
    });

    menu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => setMenu(false));
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        setMenu(false);
      }
    });

    window.addEventListener("resize", () => {
      if (window.innerWidth > 1360) {
        setMenu(false);
      }
    });
  }

  /* ---------------------------------------------------------------------
     Active nav link while scrolling
  --------------------------------------------------------------------- */
  const navLinks = Array.from(document.querySelectorAll(".nav-link"));
  const sections = navLinks
    .map((link) => {
      const id = link.getAttribute("href");
      return id && id.startsWith("#") ? document.querySelector(id) : null;
    })
    .filter(Boolean);

  if ("IntersectionObserver" in window && sections.length) {
    const sectionObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          navLinks.forEach((link) => {
            link.classList.toggle("is-active", link.getAttribute("href") === `#${entry.target.id}`);
          });
        });
      },
      { rootMargin: "-40% 0px -55% 0px", threshold: 0 }
    );

    sections.forEach((section) => sectionObserver.observe(section));
  }

  /* ---------------------------------------------------------------------
     Scroll reveal
  --------------------------------------------------------------------- */
  const revealItems = document.querySelectorAll(".reveal");

  if (reduceMotion || !("IntersectionObserver" in window)) {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  } else {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
    );

    revealItems.forEach((item) => revealObserver.observe(item));
  }

  /* ---------------------------------------------------------------------
     Number count-up
  --------------------------------------------------------------------- */
  const counters = document.querySelectorAll("[data-count]");

  const runCounter = (el) => {
    const target = Number(el.dataset.count);
    if (!Number.isFinite(target)) return;

    if (reduceMotion) {
      el.textContent = String(target);
      return;
    }

    const duration = 1400;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = String(Math.round(target * eased));
      if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
  };

  if (counters.length && "IntersectionObserver" in window) {
    const counterObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.6 }
    );

    counters.forEach((counter) => counterObserver.observe(counter));
  }

  /* ---------------------------------------------------------------------
     Hero typing effect (Tamil grapheme aware)
  --------------------------------------------------------------------- */
  const typedEl = document.getElementById("typed-word");
  const words = isEN
    ? ["Thevaram", "Bharatanatyam", "Carnatic Vocal", "Oviyam", "Yoga", "Silambam", "Folk Arts"]
    : ["தேவாரம்", "பரதநாட்டியம்", "பாட்டு", "ஓவியம்", "யோகா", "சிலம்பம்", "நாட்டுப்புறக் கலைகள்"];

  const graphemes = (text) => {
    if (typeof Intl !== "undefined" && Intl.Segmenter) {
      const segmenter = new Intl.Segmenter(isEN ? "en" : "ta", { granularity: "grapheme" });
      return Array.from(segmenter.segment(text), (part) => part.segment);
    }
    return Array.from(text);
  };

  if (typedEl) {
    if (reduceMotion) {
      typedEl.textContent = words[0];
    } else {
      let wordIndex = 0;
      let charIndex = graphemes(words[0]).length;
      let deleting = true;
      let waiting = true;

      const type = () => {
        const current = words[wordIndex];
        const chars = graphemes(current);
        const delay = waiting ? 1800 : deleting ? 45 : 85;

        if (waiting) {
          waiting = false;
          setTimeout(type, delay);
          return;
        }

        if (deleting) {
          charIndex -= 1;
          typedEl.textContent = chars.slice(0, Math.max(charIndex, 0)).join("");

          if (charIndex <= 0) {
            deleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            charIndex = 0;
            setTimeout(type, 260);
            return;
          }
        } else {
          charIndex += 1;
          typedEl.textContent = graphemes(words[wordIndex]).slice(0, charIndex).join("");

          if (charIndex >= graphemes(words[wordIndex]).length) {
            deleting = true;
            waiting = true;
          }
        }

        setTimeout(type, delay);
      };

      setTimeout(type, 1600);
    }
  }

  /* ---------------------------------------------------------------------
     Marquee pause / play
  --------------------------------------------------------------------- */
  const marqueeButton = document.getElementById("marquee-toggle");
  const marqueeTrack = document.getElementById("journey-track");

  if (marqueeButton && marqueeTrack) {
    marqueeButton.setAttribute("aria-label", ui.marqueePause);
    marqueeButton.addEventListener("click", () => {
      const paused = marqueeButton.getAttribute("aria-pressed") === "true";
      marqueeButton.setAttribute("aria-pressed", String(!paused));
      marqueeButton.setAttribute("aria-label", paused ? ui.marqueePause : ui.marqueePlay);
      marqueeTrack.classList.toggle("is-paused", !paused);
    });
  }

  const courseMarqueeButton = document.getElementById("course-marquee-toggle");
  const courseTrack = document.getElementById("course-track");

  if (courseMarqueeButton && courseTrack) {
    courseMarqueeButton.setAttribute("aria-label", ui.courseMarqueePause);
    courseMarqueeButton.addEventListener("click", () => {
      const paused = courseMarqueeButton.getAttribute("aria-pressed") === "true";
      courseMarqueeButton.setAttribute("aria-pressed", String(!paused));
      courseMarqueeButton.setAttribute("aria-label", paused ? ui.courseMarqueePause : ui.courseMarqueePlay);
      courseTrack.classList.toggle("is-paused", !paused);
    });
  }

  /* ---------------------------------------------------------------------
     Course data
  --------------------------------------------------------------------- */
  const bharathamSyllabusTA = `[முன்நிலை (Pre-Grade)]
Practical:
- தட்டிக்கும்பிடுதல் (Thattikumbiduthal)
- தட்டடவு 5 (3 காலங்கள் / 3 speeds)
- தியான சுலோகம் (Dhyana Slokam)
- ஆதி தாளம் எண்ணிக்கை (Adi Talam Counting)

[முதல் நிலை (First Grade)]
Practical:
- தட்டடவு (Thattadavu)
- நாட்டடவு (Nattadavu)
- பரவல் அடவு (Paraval Adavu)
- குதித்து மெட்டடவு (Kudhithu Mettadavu)

[இரண்டாம் நிலை (Second Grade)]
Practical:
- கோர்வை அடவு (Korvai Adavu)
- குத்து அடவு (Kuth Adavu)
- சருக்கல் அடவு (Sarukkal Adavu)
- தட்டி மெட்டு அடவு (Thatti Mettu Adavu)
Theory:
- தலை அசைவுகள் (Head movements)
- கண் அசைவுகள் (Eyes)
- கழுத்து அசைவுகள் (Neck movement)

[மூன்றாம் நிலை (Third Grade)]
Practical:
- பாய்ச்சல் அடவு (Paychal Adavu)
- சாரிகா அடவு (Saarika Adavu)
- தீர்மான அடவு (Theermana Adavu)
- மண்டி அடவு (Mandi Adavu)
Theory:
- வரையறைகள்: பரதம், தாண்டவம், லாஸ்யம், ஜாதி, ஜதி, கதி, சொற்கட்டு
- அடவு, தீர்மானம், நிருத்தம், நிருத்தியம், நாட்டியம், அபிநயம்
- முத்திரை, லோக தர்மி, நாட்டிய தர்மி, அங்கசுத்தம்

[நான்காம் நிலை (Fourth Grade)]
Practical:
- 12 வகை அடவுகள் (12 kinds of Adavu)
- மெய் அடவு – அலங்கார அடவு (Mei Adavu – Alankara Adavu)
- ஆதி & ரூபக தாள ஆவர்த்தனங்களில் கோர்வை
- காவடி சிந்து, கும்மி, கோலாட்டம் (ஏதேனும் ஒன்று)
- பாரதியார் பாடல்கள் அல்லது திருப்புகழ்
Theory:
- அங்கங்களின் விநியோகங்கள் (Viniyogas of Angas)

[ஐந்தாம் நிலை (Fifth Grade)]
Practical:
- தோடய மங்களம் (Thodaya Mangalam)
- மல்லாரி (Mallari)
- புஷ்பாஞ்சலி (Pushpanjali)
- கௌத்துவம் (Kouthuvam)
- பாபநாசம் சிவன் அல்லது சீர்காழி முத்துத்தாண்டவர் பாடல்கள்
Theory:
- தோடய மங்களம், மல்லாரி, புஷ்பாஞ்சலி, கௌத்துவம்
- பக்கவாத்தியக் கருவிகள் மற்றும் கரணங்கள்

[ஆறாம் நிலை (Sixth Grade)]
Practical:
- அலாரிப்பு (Alarippu)
- ஜதீஸ்வரம் (Jathiswaram)
- சப்தம் (Sabtham)
- கீர்த்தனை (Keerthanai)
- பாபநாசம் சிவன் அல்லது சீர்காழி முத்துத்தாண்டவர் பாடல்கள்
Theory:
- அலாரிப்பு பொருள்
- ஜதீஸ்வரம் வரையறை
- சப்தம் – வரையறை மற்றும் பொருள்
- கீர்த்தனம் வரையறை
- தேவ ஹஸ்த முத்திரைகள் (Deva Hastham mudras)

[ஏழாம் நிலை (Seventh Grade)]
Practical:
- பதவர்ணம் (Pathavarnam)
- பதம் (Padham)
- கீர்த்தனம் (Keerthanam)
- தில்லானா (Thillana)
- பாரதிதாசன் பாடல்கள் அல்லது ஊத்துக்காடு வெங்கட சுப்பையர் பாடல்கள்
Theory:
- நவரசங்கள் (Navarasas)
- தாளத்தில் ஜதி, சொற்கட்டு, தீர்மானம் குறிப்புகள்
- இந்தியாவின் ஏதேனும் நான்கு செவ்வியல் நடனங்கள்
- நால்வர் வாழ்க்கை வரலாறு

[எட்டாம் நிலை (Eighth Grade)]
Practical:
- உருப்படி, பதவர்ணம், பதம், தில்லானா, தாளம்
- ஸ்வரஜதி, ஜாவளி, அஷ்டபதி, திருப்புகழ், திவ்யபிரபந்தம்`;

  const paattuSyllabusTA = `[முன்நிலை (Pre-Grade)]
Practical:
- சரளி வரிசை – 14 (3 காலங்கள்)
- சுருதி & தாளத்துடன் பஜனை அல்லது சுலோகங்கள்
- தமிழ்த்தாய் வாழ்த்து மற்றும் தேசிய கீதம்
- ஆதி மற்றும் ரூபக தாள விளக்கம்
Theory:
- ஏழு சுரங்களின் பெயர்கள் மற்றும் 12 சுரஸ்தானங்கள்

[முதல் நிலை (First Grade)]
Practical:
- சரளி வரிசைகள் – 14 (3 காலங்கள்)
- ஜண்டை வரிசைகள் – 9 (3 காலங்கள்)
- மேல் ஸ்தாயி – 5 (3 காலங்கள்)
- கீழ் ஸ்தாயி – 4 (3 காலங்கள்)
- தட்டு வரிசைகள் – 4 (3 காலங்கள்)
- அலங்காரம் – 3 (சதுஸ்ர ஜாதி ஏக, ரூபக & திஸ்ர ஜாதி திரிபுட தாளங்கள் – 3 காலங்கள்)
Theory:
- இசை அறிமுகம்
- நாதம் & சுருதி பற்றிய விவரம்
- மூன்று ஸ்தாயிகள்
- பூர்வாங்கம், உத்தராங்கம், தாது, மாது, அட்சர காலம்
- தாளம், அங்கங்கள், ஷடாங்கங்கள்

[இரண்டாம் நிலை (Second Grade)]
Practical:
- அலங்காரம் – 4 (மட்ய, துருவ, மிஸ்ர ஜாதி ஜம்ப, கண்ட ஜாதி அட தாளங்கள் – 3 காலங்கள்)
- கீதம் – 4 (தமிழ் கீதம் 1 மற்றும் பிற மொழி 3)
- நோட்டுஸ்வர சாகித்தியங்கள் – 2
- தேவாரம் – 1 அல்லது பஜனை
- திருப்புகழ் – 1 அல்லது தேசபக்திப் பாடல்
Theory:
- இசை வடிவங்கள் – அலங்காரம், கீதம்
- 7 தாளங்களின் பெயர்கள் & சப்த தாள அலங்காரங்களின் 3 முக்கிய அங்கங்கள்
- அடிப்படைப் பயிற்சிகள் மாயாமாளவகௌளை ராகத்தில் ஏன்?
- வாழ்க்கை வரலாறு: அருணகிரிநாதர், சுந்தரர், திருஞானசம்பந்தர்

[மூன்றாம் நிலை (Third Grade)]
Practical:
- லக்ஷண கீதம் (ஏதேனும் ஒரு மொழி) – 1
- ஜதீஸ்வரம் – 1
- ஸ்வரஜதி – 1
- ஆதி தாள வர்ணம் – 1
- திவ்யநாம கீர்த்தனம் – 2
Theory:
- இசை வடிவங்கள்: அனைத்து வகை வர்ணங்கள், ஸ்வரஜதி, ஜதீஸ்வரம்
- வாழ்க்கை வரலாறு: தியாகராஜர், அப்பர், மாணிக்கவாசகர்

[நான்காம் நிலை (Fourth Grade)]
Practical:
- ஆதி தாள வர்ணம் – 2 (சாவேரி, ஹம்சத்வனி, மோகனம்)
- கீர்த்தனம் – 3 (மாயாமாளவகௌளை, மோகனம், சாவேரி, சங்கராபரணம்; தியாகராஜர், சுவாதி திருநாள், முத்துத்தாண்டவர், அருணாசல கவிராயர், பாபநாசம் சிவன்)
- அலங்காரம் – 7 (சங்கராபரணம் & மோகனம் – 3 காலங்கள்)
- திவ்ய பிரபந்தம் – 1
- திருவாசகம் – 1 அல்லது ராமதாசர் கீர்த்தனை
- திருவருட்பா – 1 அல்லது அன்னமாச்சாரியா கீர்த்தனை
- அபங் – 1 அல்லது தேவர் நாமா – 1
Theory:
- இசைக் கருவிகளின் வகைப்பாடு
- வாழ்க்கைக் குறிப்பு: முத்துஸ்வாமி தீட்சிதர், சியாமா சாஸ்திரி & இராமலிங்க அடிகளார்
- 12 ஆழ்வார்கள் பெயர்கள் & ஆண்டாள் வாழ்க்கைக் குறிப்பு
- அபங் பற்றிய விளக்கம்

[ஐந்தாம் நிலை (Fifth Grade)]
Practical:
- அலங்காரம் – 7 (கல்யாணி & ஹம்சத்வனி)
- ஜதீஸ்வரம் – வசந்தா
- ஆதி தாள வர்ணம் – 2 (ஸ்ரீ, காம்போதி, கல்யாணி, ஆபோகி)
- கீர்த்தனம் – 4 (ஹம்சத்வனி, மத்யமாவதி, கல்யாணி, பிலஹரி, ஹரிகாம்போதி, கரஹரப்ரியா)
- பாரதிதாசன் பாடல் – 1 அல்லது அன்னமாச்சாரியா கீர்த்தனை – 1
- திருப்பாவை – 1 அல்லது புரந்தரதாசர் கீர்த்தனை – 1
Theory:
- 72 மேளகர்த்தா ராகங்கள்
- ராக வகைப்பாடு: ஜனக, ஜன்ய, உபாங்க, பாஷாங்க, வர்ஜ, வக்ர
- தாள தச பிராணங்கள்
- பண் அறிமுகம்
- இசைக் கருவிகள்: நாதஸ்வரம் மற்றும் தவில்`;

  const bharathamSyllabusEN = `[Pre-Grade]
Practical:
- Thattikumbiduthal
- Thattadavu 5 (3 speeds)
- Dhyana Slogam
- Adi Talam Counting

[First Grade]
Practical:
- Thattadavu
- Nattadavu
- Paraval Adavu
- Kudhithu Mettadavu

[Second Grade]
Practical:
- Korvai Adavu
- Kuth Adavu
- Sarukkal Adavu
- Thatti Mettu Adavu
Theory:
- Head movements
- Eye movements
- Neck movement

[Third Grade]
Practical:
- Paychal Adavu
- Saarika Adavu
- Theermana Adavu
- Mandi Adavu
Theory:
- Definitions: Bharatham, Thandavam, Lasyam, Jaathi, Jathi, Gathi, Solkattu
- Adavu, Theermanam, Nritham, Nrithyam, Natyam, Abinayam
- Mudra, Loka Dharmi, Natya dharma, Angasudham

[Fourth Grade]
Practical:
- 12 kinds of Adavu
- Mei Adavu – Alankara Adavu
- Korvai in Adi & Rupaka Thalam Aavarthanams
- Kavadi Sindhu, Kummi, or Kolattam (any one)
- Bharathiyar songs or Thiruppugazh
Theory:
- Viniyogas of Angas

[Fifth Grade]
Practical:
- Thodaya Mangalam
- Mallari
- Pushpanjali
- Kouthuvam
- Papanasam Sivan songs or Sirkali Muthuthandavar songs
Theory:
- Thodaya Mangalam, Mallari, Pushpanjali, Kouthuvam
- Accompaniment instruments, Karanas

[Sixth Grade]
Practical:
- Alarippu
- Jathiswaram
- Sabtham
- Keerthanai
- Papanasam Sivan songs or Sirkali Muthuthandavar songs
Theory:
- Meaning of Alarippu
- Definition of Jathiswaram
- Sabtham – define and tell the meaning
- Keerthanam definition
- Deva Hastham – mudras

[Seventh Grade]
Practical:
- Pathavarnam
- Padham
- Keerthanam
- Thillana
- Bharathidasan songs or Uthukaddu Venkata Subbaiyer songs
Theory:
- Navarasas
- Dance notations for jathis, solkattu and Theermanam in Thalam
- Any four kinds of classical dances of India
- Life history of Nalvar

[Eighth Grade]
Practical:
- Urupadi, Padhavarnam, Patham, Thillana, Thalam
- Swara jathi, Javali, Astapathy, Thiruppugazh, Dhivyaprabandham`;

  const paattuSyllabusEN = `[Pre-Grade]
Practical:
- Sarali Varisai – 14 Nos – 3 Speeds
- Bhajans or Slokas with Shruthi and Talam
- Tamil Thai Vazhthu and National Anthem
- Adi and Rupaka tala demonstration
Theory:
- Names of seven Notes and 12 Swarasthanas

[First Grade]
Practical:
- Sarali Varisaigal – 14 Nos – 3 Speeds
- Jandai Varisaigal – 9 Nos – 3 Speeds
- Male Sthayee – 5 Nos – 3 Speeds
- Keel Sthayee – 4 Nos – 3 Speeds
- Thattu Varisaigal – 4 Nos – 3 Speeds
- Alankaram – 3 Nos – 3 Speeds (Chathusra Jathi Eaka, Rupaka & Thisra Jathi Thruputa Talam)
Theory:
- Introduction to Music
- About Nadam & Sruthi
- Three Sthayee
- Purvanga, Uttharanga, Dhathu, Mathu, Akshara Kala
- About Tala, Angas, Shadangas

[Second Grade]
Practical:
- Alankaram (4 Nos): Matya, Dhruva, Misra Jathi Jampa & Kanda Jathi Ada Talam – 3 Speeds
- Geetham – 4 (Tamil Geetham 1 and Other Language 3)
- Nottuswara sahitya-s – 2
- Thevaram – 1 or Bhajan
- Thiruppugazh – 1 or Patriotic Song
Theory:
- Musical Forms – Alankaram, Geetham
- 7 Tala's name and main 3 Angas of Sapta tala alankaras
- Why basic Exercises in Mayamalavagowla?
- Life History: Arunagiri nadar, Sundarar, Thiru Gnanasamandhar

[Third Grade]
Practical:
- Lakshana Geetham (Any Language) – 1 No
- Jathiswaram – 1 No
- Swarajathi – 1 No
- Adi tala Varnam – 1 No
- Divyanama Keerthanam – 2 Nos
Theory:
- Musical Form: All types of Varnas, Swarajathi, Jathiswaram
- Life History of Thyagarajar, Appar, Manikkavasakar

[Fourth Grade]
Practical:
- Any 2 Adi Tala Varnam from Saveri, Hamsadhwani, Mohanam
- Kirtanam – Any 3 from Mayamalava gowla, Mohanam, Saveri, Sankarabaranam (Thyagarajar, Swathi Tirunal, Muthu Thandavar, Arunachala Kavirayar, Papanasam Sivan)
- Alankaram – 7 (In Sankarabharanam & Mohanam Ragas in 3 speeds)
- Divya Prabhandam – 1
- Thiruvasagam – 1 or Ramadasar Kriti
- Thiru Arutpa – 1 or Annamacharya Kriti
- Abang – 1 or Devar Nama 1
Theory:
- Classification of Musical Instruments
- Life Sketch of Muthuswamy Dikshidar, Syama Sastry & Ramalinga Adigalar
- Name the 12 alwars and Short life-sketch of Andal
- Describe about Abang

[Fifth Grade]
Practical:
- Alankaram – 7 (Kalyani & Hamsadhvani)
- Jatisvaram – Vasantha
- Adi Tala Varnam – Any 2 from Sri, Kambhodhi, Kalyani, Abhogi
- Kirtanam – Any 4 from Hamsadhwani, Madhyamavathi, Kalyani, Bilahari, Harikambhodhi, Karahara priya
- Bharathidasan songs – 1 (or) Annamacharya Kriti – 1
- Tiruppavai – 1 (or) Purandharasar Kriti – 1
Theory:
- 72 Melakarta
- Raga Classification Scheme – Janaka, Janya, Upanga, Bhashanga, Varja, Vakra
- Study of Talas and elements of Tala Dasa Prana-s
- Introduction to Pann
- Study of Musical Instruments: Nadasvaram and Thavil`;

  const coursesTA = {
    thevaram: {
      kicker: "பாரம்பரிய இசை",
      title: "தேவாரம்",
      desc: "சைவத் திருக்கோவில் மரபுப்படி, பண்ணிசை மாறாமல் திருமுறைப் பாடல்களை உச்சரிப்புத் துல்லியத்துடன் கற்றுத் தரும் பாரம்பரியப் பயிற்சி.",
      chips: ["பண்ணிசை", "திருமுறை", "கோவில் மரபு", "தொடர் பயிற்சி"],
      points: [
        "பண்ணிசை அடிப்படைகள் மற்றும் சுருதி பயிற்சி",
        "தேவாரம் மற்றும் திருமுறைப் பாடல்கள்",
        "கோவில் மரபு மற்றும் பாடல் வழிபாடு",
        "தொடர் பயிற்சி மற்றும் மதிப்பீடு"
      ],
      syllabus: null
    },
    bharatham: {
      kicker: "செவ்வியல் நடனம்",
      title: "பரதநாட்டியம்",
      desc: "அடிப்படை அடவுகள், தாளக் கட்டுக்கோப்பு, பாவம் மற்றும் அபிநயம் முதல் முழுமையான மேடை நிகழ்ச்சி வரை 8 தரங்களாகப் பிரிக்கப்பட்ட நடனப் பயிற்சி.",
      chips: ["அடவுகள்", "அபிநயம்", "தாளம்", "8 தரங்கள்"],
      points: [
        "முன்நிலை முதல் எட்டாம் நிலை வரை 8 தரங்கள்",
        "தட்டடவு, நாட்டடவு, கோர்வை, தீர்மான அடவுகள்",
        "அபிநயம், தாளம், நவரசங்கள் மற்றும் தியரி",
        "அலாரிப்பு, ஜதீஸ்வரம், சப்தம், கீர்த்தனை, தில்லானா",
        "மேடை நிகழ்ச்சி மற்றும் தேர்வு"
      ],
      syllabus: bharathamSyllabusTA
    },
    paattu: {
      kicker: "கர்நாடக இசை",
      title: "பாட்டு",
      desc: "சரளி வரிசை, ஜண்டை வரிசை, கீதம், வர்ணம் முதல் கீர்த்தனைகள் மற்றும் பக்திப் பாடல்கள் வரை 5 தரங்களில் முறைப்படுத்தப்பட்ட கர்நாடக இசைப் பயிற்சி.",
      chips: ["சரளி வரிசை", "கீர்த்தனை", "பஜனை", "5 தரங்கள்"],
      points: [
        "முன்நிலை முதல் ஐந்தாம் நிலை வரை 5 தரங்கள்",
        "சரளி, ஜண்டை, தட்டு வரிசைகள் மற்றும் அலங்காரம்",
        "கீதம், ஜதீஸ்வரம், ஸ்வரஜதி மற்றும் வர்ணம்",
        "கீர்த்தனை, திருப்பாவை, தேவாரம், திருப்புகழ்",
        "தியரி: ராகம், தாளம் மற்றும் 72 மேளகர்த்தா"
      ],
      syllabus: paattuSyllabusTA
    },
    oviyam: {
      kicker: "கைவினை & வரைதல்",
      title: "ஓவியம்",
      desc: "அடிப்படைக் கோட்டோவியம் (Sketching), வண்ணக்கலை, தஞ்சாவூர் பாணி மற்றும் தமிழ் பண்பாட்டு ஓவிய நுணுக்கங்களுக்கான படைப்பாற்றல் பயிற்சி.",
      chips: ["கோட்டோவியம்", "வண்ணக்கலை", "தஞ்சாவூர் பாணி"],
      points: [
        "அடிப்படைக் கோட்டோவியம் (Sketching) மற்றும் வண்ணக்கலை",
        "தஞ்சாவூர் பாணி ஓவியம்",
        "தமிழ் பண்பாட்டு ஓவிய நுணுக்கங்கள்",
        "தரம் வாரியான பாடத்திட்டம் நிறுவனத்தால் வெளியிடப்படும்"
      ],
      syllabus: null
    },
    yoga: {
      kicker: "உடல் & மனம்",
      title: "யோகா",
      desc: "உடல் வலிமை, மூச்சுக் கட்டுப்பாடு மற்றும் மன ஒருமைப்பாட்டிற்கான பாரம்பரிய ஆசனங்கள், பிராணாயாமம் மற்றும் தியானப் பயிற்சி.",
      chips: ["ஆசனம்", "பிராணாயாமம்", "தியானம்"],
      points: [
        "பாரம்பரிய ஆசனங்கள் மற்றும் உடல் வலிமைப் பயிற்சி",
        "பிராணாயாமம் மற்றும் மூச்சுக் கட்டுப்பாடு",
        "மன ஒருமைப்பாடு மற்றும் தியானம்",
        "தரம் வாரியான பாடத்திட்டம் நிறுவனத்தால் வெளியிடப்படும்"
      ],
      syllabus: null
    },
    silambam: {
      kicker: "வீரக்கலை",
      title: "சிலம்பம்",
      desc: "உடல் சுறுசுறுப்பு, மன ஒருமைப்பாடு, தன்னம்பிக்கை மற்றும் தற்காப்பிற்கான தமிழர் பாரம்பரிய வீரக்கலையான சிலம்பாட்டப் பயிற்சி.",
      chips: ["சிலம்பாட்டம்", "தற்காப்பு", "தன்னம்பிக்கை"],
      points: [
        "சிலம்பம் அடிப்படை மற்றும் தற்காப்பு நுட்பங்கள்",
        "உடல் சுறுசுறுப்பு, மன ஒருமைப்பாடு மற்றும் தன்னம்பிக்கை",
        "தமிழர் பாரம்பரிய வீரக்கலையான சிலம்பாட்டப் பயிற்சி",
        "தொடர் பயிற்சி மற்றும் மதிப்பீடு"
      ],
      syllabus: null
    },
    folk: {
      kicker: "பண்பாட்டுக் கலை",
      title: "நாட்டுப்புறக் கலைகள்",
      desc: "தமிழர் மண்ணின் பண்பாட்டையும் மரபையும் பறைசாற்றும் பாரம்பரிய நாட்டுப்புறக் கலைப் பயிற்சிகள்.",
      chips: ["நாட்டுப்புற நடனம்", "பண்பாடு", "கைவினை"],
      points: [
        "தமிழர் மண்ணின் பண்பாட்டையும் மரபையும் பறைசாற்றும் கலைப் பயிற்சிகள்",
        "நாட்டுப்புற நடனம் மற்றும் கலை வடிவங்கள்",
        "கைவினைப் பொருட்கள் செய்வதற்கான பட்டறைகள்",
        "திருவிழாக்கள் மற்றும் கலை நிகழ்வுகளில் பங்கேற்பு"
      ],
      syllabus: null
    }
  };

  const coursesEN = {
    thevaram: {
      kicker: "Traditional Music",
      title: "Thevaram",
      desc: "Traditional training in Thirumurai hymns, preserving Pann-based singing exactly as in Saiva temple tradition, with precise pronunciation.",
      chips: ["Pann-based singing", "Thirumurai", "Temple tradition", "Guided practice"],
      points: [
        "Foundations of Pann-based singing and sruthi",
        "Thevaram and Thirumurai hymns",
        "Temple tradition and devotional singing",
        "Continuous practice and assessment"
      ],
      syllabus: null
    },
    bharatham: {
      kicker: "Classical Dance",
      title: "Bharatanatyam",
      desc: "Dance training divided into eight grades — from foundational adavus, tala structure, Bhava and Abhinaya to complete stage presentation.",
      chips: ["Adavus", "Abhinaya", "Tala", "8 grades"],
      points: [
        "Eight grades, from Pre-Grade to Eighth Grade",
        "Thattadavu, Nattadavu, Korvai and Theermana adavus",
        "Abhinaya, tala, navarasas and theory",
        "Alarippu, Jathiswaram, Sabtham, Keerthanai and Thillana",
        "Stage presentation and examinations"
      ],
      syllabus: bharathamSyllabusEN
    },
    paattu: {
      kicker: "Carnatic Music",
      title: "Carnatic Vocal",
      desc: "Structured Carnatic music training in five grades — from Sarali Varisai, Jandai Varisai, Geetham and Varnam to Keerthanai and devotional songs.",
      chips: ["Sarali Varisai", "Keerthanai", "Bhajan", "5 grades"],
      points: [
        "Five grades, from Pre-Grade to Fifth Grade",
        "Sarali, Jandai and Thattu varisais, plus alankaram",
        "Geetham, Jathiswaram, Swarajathi and Varnam",
        "Keerthanai, Thiruppavai, Thevaram and Thiruppugazh",
        "Theory: ragas, talas and the 72 Melakarta ragas"
      ],
      syllabus: paattuSyllabusEN
    },
    oviyam: {
      kicker: "Art & Drawing",
      title: "Oviyam",
      desc: "Creative training in foundational sketching, colour art, the Thanjavur style, and the detailing of Tamil cultural painting.",
      chips: ["Sketching", "Colour art", "Thanjavur style"],
      points: [
        "Foundational sketching and colour art",
        "Thanjavur-style painting",
        "Detailing of Tamil cultural painting",
        "The grade-wise syllabus will be published by the institution"
      ],
      syllabus: null
    },
    yoga: {
      kicker: "Body & Mind",
      title: "Yoga",
      desc: "Traditional asanas, Pranayama and meditation for physical strength, breath control and mental concentration.",
      chips: ["Asanas", "Pranayama", "Meditation"],
      points: [
        "Traditional asanas and physical strength",
        "Pranayama and breath control",
        "Mental concentration and meditation",
        "The grade-wise syllabus will be published by the institution"
      ],
      syllabus: null
    },
    silambam: {
      kicker: "Martial Art",
      title: "Silambam",
      desc: "Training in Silambam — the traditional Tamil martial art — for agility, mental concentration, confidence and self-defence.",
      chips: ["Silambam", "Self-defence", "Confidence"],
      points: [
        "Silambam fundamentals and self-defence techniques",
        "Agility, mental concentration and confidence",
        "The traditional Tamil martial art of Silambattam",
        "Continuous practice and assessment"
      ],
      syllabus: null
    },
    folk: {
      kicker: "Cultural Arts",
      title: "Folk Arts",
      desc: "Traditional folk art practices that proclaim the culture and heritage of the Tamil soil.",
      chips: ["Folk dance", "Culture & heritage", "Handicraft"],
      points: [
        "Folk art practices proclaiming Tamil culture and heritage",
        "Folk dance and traditional art forms",
        "Workshops in making handicrafts",
        "Participation in festivals and arts events"
      ],
      syllabus: null
    }
  };

  const courses = isEN ? coursesEN : coursesTA;

  /* ---------------------------------------------------------------------
     Syllabus rendering
  --------------------------------------------------------------------- */
  const parseSyllabus = (text) => {
    const grades = [];
    let grade = null;
    let block = null;

    text.split("\n").forEach((line) => {
      const trimmed = line.trim();
      if (!trimmed) return;

      const gradeMatch = trimmed.match(/^\[(.+)\]$/);
      if (gradeMatch) {
        grade = { title: gradeMatch[1], blocks: [] };
        grades.push(grade);
        block = null;
        return;
      }

      if (grade && /^(Practical|Theory):$/i.test(trimmed)) {
        const isPractical = /^Practical/i.test(trimmed);
        block = { title: isPractical ? ui.practical : ui.theory, items: [] };
        grade.blocks.push(block);
        return;
      }

      if (block && trimmed.startsWith("- ")) {
        block.items.push(trimmed.slice(2));
      }
    });

    return grades;
  };

  const renderSyllabus = (course) => {
    const syllabus = document.getElementById("course-modal-syllabus");
    const label = document.getElementById("course-modal-syllabus-label");
    const body = document.getElementById("course-modal-syllabus-body");
    if (!syllabus || !label || !body) return;

    body.replaceChildren();

    if (!course.syllabus) {
      label.textContent = ui.syllabusStatus;
      syllabus.open = true;

      const note = document.createElement("div");
      note.className = "syllabus-empty";

      const title = document.createElement("strong");
      title.textContent = ui.syllabusPendingTitle;

      const text = document.createElement("p");
      text.textContent = ui.syllabusPendingBody;

      const actions = document.createElement("div");
      actions.className = "syllabus-empty-actions";

      const call = document.createElement("a");
      call.href = "tel:+918610325998";
      call.textContent = ui.call;

      const whatsapp = document.createElement("a");
      whatsapp.href = "https://wa.me/919750021080";
      whatsapp.target = "_blank";
      whatsapp.rel = "noopener";
      whatsapp.textContent = ui.whatsapp;

      actions.append(call, whatsapp);
      note.append(title, text, actions);
      body.append(note);
      return;
    }

    const grades = parseSyllabus(course.syllabus);
    const hasPreGrade = grades.some((grade) => /pre-?grade|முன்நிலை/i.test(grade.title));
    const gradedCount = hasPreGrade ? grades.length - 1 : grades.length;
    label.textContent = ui.fullSyllabus(gradedCount, hasPreGrade);
    syllabus.open = true;

    grades.forEach((grade, gradeIndex) => {
      const details = document.createElement("details");
      details.className = "syllabus-grade";
      if (gradeIndex === 0) details.open = true;

      const summary = document.createElement("summary");
      summary.textContent = grade.title;
      details.append(summary);

      const wrap = document.createElement("div");
      wrap.className = "syllabus-grade-body";

      grade.blocks.forEach((blockData) => {
        const block = document.createElement("div");
        block.className = "syllabus-block";

        const heading = document.createElement("h5");
        heading.textContent = blockData.title;

        const list = document.createElement("ul");
        blockData.items.forEach((item) => {
          const li = document.createElement("li");
          li.textContent = item;
          list.append(li);
        });

        block.append(heading, list);
        wrap.append(block);
      });

      details.append(wrap);
      body.append(details);
    });
  };

  /* ---------------------------------------------------------------------
     Course modal
  --------------------------------------------------------------------- */
  const modal = document.getElementById("course-modal");
  const modalTitle = document.getElementById("course-modal-title");
  const modalKicker = document.getElementById("course-modal-kicker");
  const modalDesc = document.getElementById("course-modal-desc");
  const modalChips = document.getElementById("course-modal-chips");
  const modalPoints = document.getElementById("course-modal-points");
  const modalClose = document.getElementById("course-modal-close");
  const modalCta = document.getElementById("course-modal-cta");

  const fillModal = (course) => {
    if (!course) return;
    modalKicker.textContent = course.kicker;
    modalTitle.textContent = course.title;
    modalDesc.textContent = course.desc;
    modalChips.replaceChildren(
      ...course.chips.map((chip) => {
        const span = document.createElement("span");
        span.textContent = chip;
        return span;
      })
    );
    modalPoints.replaceChildren(
      ...course.points.map((point) => {
        const li = document.createElement("li");
        li.textContent = point;
        return li;
      })
    );
    renderSyllabus(course);
  };

  if (modal && modalTitle && typeof modal.showModal === "function") {
    document.querySelectorAll("[data-course]").forEach((el) => {
      el.setAttribute("aria-haspopup", "dialog");

      if (el.classList.contains("course-cta")) {
        el.addEventListener("click", () => {
          fillModal(courses[el.dataset.course]);
          modal.showModal();
        });
        return;
      }

      // Footer course links: scroll to the courses section, then open the syllabus
      el.addEventListener("click", (event) => {
        event.preventDefault();
        const target = document.getElementById("courses");
        if (target) {
          target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
        }
        window.setTimeout(() => {
          fillModal(courses[el.dataset.course]);
          if (!modal.open) modal.showModal();
        }, reduceMotion ? 80 : 800);
      });
    });

    if (modalClose) {
      modalClose.addEventListener("click", () => modal.close());
    }

    if (modalCta) {
      modalCta.addEventListener("click", () => modal.close());
    }

    modal.addEventListener("click", (event) => {
      if (event.target === modal) {
        modal.close();
      }
    });
  }

  /* ---------------------------------------------------------------------
     Teacher flip cards
  --------------------------------------------------------------------- */
  document.querySelectorAll(".flip-card").forEach((card) => {
    const toggleCard = () => {
      const flipped = card.classList.toggle("is-flipped");
      card.setAttribute("aria-pressed", String(flipped));
    };
    card.addEventListener("click", toggleCard);
    card.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        toggleCard();
      }
    });
  });

  /* ---------------------------------------------------------------------
     Footer year
  --------------------------------------------------------------------- */
  const year = document.getElementById("year");
  if (year) {
    year.textContent = String(new Date().getFullYear());
  }
})();

/* News Clipping Modal */
(function () {
  const newsModal = document.getElementById("news-modal");
  const newsTrack = document.getElementById("journey-track");
  if (!newsModal || !newsTrack || typeof newsModal.showModal !== "function") return;

  const imgEl = document.getElementById("news-modal-img");
  const dateEl = document.getElementById("news-modal-date");
  const titleEl = document.getElementById("news-modal-title");
  const descEl = document.getElementById("news-modal-desc");
  const closeBtn = document.getElementById("news-modal-close");
  const isEn = document.documentElement.lang === "en";
  const fallbackLogo = isEn ? "../assets/images/logo.jpg" : "assets/images/logo.jpg";

  newsTrack.addEventListener("click", (e) => {
    const poster = e.target.closest(".poster");
    if (!poster) return;
    const pImg = poster.querySelector("img");
    const pDate = poster.querySelector(".poster-date");
    const pKicker = poster.querySelector(".poster-kicker");
    const pTitle = poster.querySelector("h3");

    imgEl.src = pImg ? pImg.getAttribute("src") : fallbackLogo;
    imgEl.alt = pImg ? (pImg.getAttribute("alt") || "") : (pTitle ? pTitle.textContent.trim() : "");
    dateEl.textContent = pDate ? pDate.textContent.trim() : "";
    titleEl.textContent = pTitle ? pTitle.textContent.replace(/\s+/g, " ").trim() : "";
    descEl.textContent = pKicker ? pKicker.textContent.trim() : "";
    newsModal.showModal();
  });

  if (closeBtn) closeBtn.addEventListener("click", () => newsModal.close());
  newsModal.addEventListener("click", (e) => {
    if (e.target === newsModal) newsModal.close();
  });
})();
