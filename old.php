<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
  <title>دارالافتاء اہلسنت (دعوتِ اسلامی) — ایمرجنسی شرعی و تحقیقی پلیٹ فارم</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Noto+Naskh+Arabic:wght@400;500;600;700&family=Noto+Nastaliq+Urdu:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --emerald-950: #01241A;
      --emerald-900: #023626;
      --emerald-800: #034732;
      --emerald-700: #0A6847;
      --emerald-50:  #EEF6F2;
      --gold-600:    #9D731E;
      --gold-500:    #C59633;
      --gold-300:    #E5CC8B;
      --gold-50:     #FBF6E9;
      --bg-canvas:   #F4F1E8;
      --bg-paper:    #FFFFFF;
      --bg-subtle:   #FAF8F3;
      --ink-900:     #121C18;
      --ink-700:     #2E3E37;
      --ink-500:     #586B62;
      --ink-400:     #7B8B83;
      --border-soft: #E3DDD0;
      --border-med:  #CCC3AE;
      --success-bg:  #ECF7F1;
      --success-bd:  #79C09A;
      --success-ink: #075336;
      --danger-bg:   #FDF3F3;
      --danger-bd:   #E2B4B4;
      --danger-ink:  #821D1D;
      --shadow-xs:   0 1px 2px rgba(1, 36, 26, 0.05);
      --shadow-sm:   0 4px 14px rgba(1, 36, 26, 0.06);
      --shadow-md:   0 10px 30px rgba(1, 36, 26, 0.09);
      --shadow-lg:   0 18px 42px rgba(1, 36, 26, 0.22);
      --shadow-dock: 0 -6px 26px rgba(1, 36, 26, 0.08);
      --text-secondary: var(--ink-500);
      --fatwa-font-size: 1.04rem;
      --font-urdu:   'Noto Nastaliq Urdu', 'Noto Naskh Arabic', serif;
      --font-naskh:  'Noto Naskh Arabic', 'Amiri', serif;
      --font-arabic: 'Amiri', 'Noto Naskh Arabic', serif;
      --font-en:     'Poppins', system-ui, -apple-system, sans-serif;
    }

    html[data-theme="parchment"] {
      --bg-canvas:   #EDE4D1;
      --bg-paper:    #FBF6EB;
      --bg-subtle:   #F3EBD8;
      --gold-50:     #F5E9CE;
      --emerald-50:  #E5EFE9;
      --ink-900:     #1E1912;
      --ink-700:     #3C3325;
      --ink-500:     #665842;
      --ink-400:     #8A7A60;
      --border-soft: #DFD2B6;
      --border-med:  #C6B490;
    }

    html[data-theme="night"] {
      --bg-canvas:   #081410;
      --bg-paper:    #0F211B;
      --bg-subtle:   #152C24;
      --emerald-950: #03110C;
      --emerald-900: #06281D;
      --emerald-800: #0A3D2C;
      --emerald-700: #16855E;
      --emerald-50:  #153328;
      --gold-600:    #D9A842;
      --gold-500:    #DDA944;
      --gold-300:    #F2D99B;
      --gold-50:     #1B2418;
      --ink-900:     #F2EFE6;
      --ink-700:     #D3DDD7;
      --ink-500:     #9EB3A8;
      --ink-400:     #778E82;
      --border-soft: #1F3E33;
      --border-med:  #2D5849;
      --success-bg:  #103023;
      --success-bd:  #256E4E;
      --success-ink: #8CE8BE;
      --danger-bg:   #2D1619;
      --danger-bd:   #6E2C34;
      --danger-ink:  #F6A8AE;
      --shadow-xs:   0 1px 2px rgba(0, 0, 0, 0.25);
      --shadow-sm:   0 6px 18px rgba(0, 0, 0, 0.35);
      --shadow-md:   0 12px 32px rgba(0, 0, 0, 0.48);
      --shadow-lg:   0 18px 46px rgba(0, 0, 0, 0.65);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    :focus-visible { outline: 2px solid var(--gold-500); outline-offset: 2px; }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: var(--bg-canvas); }
    ::-webkit-scrollbar-thumb { background: var(--border-med); border-radius: 999px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--gold-500); }

    body {
      background-color: var(--bg-canvas);
      background-image:
        radial-gradient(at 0% 0%, rgba(197, 150, 51, 0.08) 0px, transparent 45%),
        radial-gradient(at 100% 0%, rgba(10, 104, 71, 0.07) 0px, transparent 45%);
      color: var(--ink-900);
      font-family: var(--font-urdu);
      line-height: 2.25;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      -webkit-font-smoothing: antialiased;
      transition: background-color 0.25s ease, color 0.25s ease;
    }

    .en { font-family: var(--font-en); direction: ltr; unicode-bidi: isolate; line-height: 1.5; }
    .ar { font-family: var(--font-arabic); direction: rtl; unicode-bidi: isolate; line-height: 2.05; }

    .svg-icon {
      width: 17px; height: 17px;
      stroke: currentColor; fill: none;
      stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round;
      flex-shrink: 0;
    }

    /* ==================== EXECUTIVE STICKY HEADER ==================== */
    .portal-header {
      position: sticky;
      top: 0;
      z-index: 50;
      background:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23E5CC8B' stroke-opacity='0.065' stroke-width='0.9'%3E%3Cpolygon points='32,4 39,25 60,32 39,39 32,60 25,39 4,32 25,25'/%3E%3Crect x='18' y='18' width='28' height='28' transform='rotate(45 32 32)'/%3E%3C/g%3E%3C/svg%3E"),
        linear-gradient(160deg, var(--emerald-950) 0%, var(--emerald-900) 55%, var(--emerald-800) 100%);
      color: #FFFFFF;
      border-bottom: 2px solid var(--gold-500);
      box-shadow: var(--shadow-md);
    }

    .header-shell {
      max-width: 1060px;
      margin: 0 auto;
      padding: 10px 18px 0;
    }

    .header-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      padding-bottom: 10px;
    }

    .brand-lockup {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .seal-emblem {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: 1.5px solid var(--gold-500);
      background: rgba(1, 36, 26, 0.85);
      box-shadow: inset 0 0 0 2px rgba(229, 204, 139, 0.16);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .seal-emblem svg {
      width: 24px;
      height: 24px;
      stroke: var(--gold-300);
      fill: none;
      stroke-width: 1.4;
    }

    .brand-text h1 {
      font-family: var(--font-urdu);
      font-size: clamp(1.02rem, 2.2vw, 1.32rem);
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1.9;
    }

    .brand-sub-row {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: -2px;
    }

    .brand-sub-en {
      font-family: var(--font-en);
      font-size: 0.68rem;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      color: var(--gold-300);
      font-weight: 500;
      direction: ltr;
    }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-family: var(--font-naskh);
      font-size: 0.74rem;
      color: #C9EFE0;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.14);
      padding: 1px 9px;
      border-radius: 999px;
      cursor: pointer;
    }

    .live-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #2CE69B;
      box-shadow: 0 0 0 3px rgba(44, 230, 155, 0.22);
      flex-shrink: 0;
    }

    .live-dot.warn {
      background: #F59E0B;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.25);
    }

    .header-controls {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn-header {
      background: rgba(255, 255, 255, 0.09);
      color: #F6F9F7;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 7px;
      padding: 5px 12px;
      font-family: var(--font-naskh);
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.15s ease;
    }

    .btn-header:hover {
      background: rgba(255, 255, 255, 0.17);
      border-color: var(--gold-300);
    }

    .btn-header.gold {
      background: rgba(197, 150, 51, 0.2);
      border-color: rgba(229, 204, 139, 0.55);
      color: #FBF1D4;
    }

    .api-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #F59E0B;
      display: inline-block;
    }

    .api-dot.ready {
      background: #2CE69B;
    }

    /* Integrated Header Navigation Tabs */
    .header-tabs {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 7px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      padding-top: 8px;
    }

    .tab-btn {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-bottom: none;
      border-radius: 9px 9px 0 0;
      padding: 8px 14px 7px;
      color: rgba(255, 255, 255, 0.78);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      font-family: var(--font-naskh);
      transition: all 0.16s ease;
    }

    .tab-btn:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #FFFFFF;
    }

    .tab-btn.active {
      background: var(--bg-canvas);
      color: var(--emerald-900);
      border-color: var(--gold-500);
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.12);
    }

    .tab-titles {
      text-align: right;
    }

    .tab-ur {
      display: block;
      font-size: 0.92rem;
      font-weight: 700;
      line-height: 1.45;
    }

    .tab-en {
      display: block;
      font-family: var(--font-en);
      font-size: 0.66rem;
      font-weight: 500;
      opacity: 0.8;
      direction: ltr;
      text-align: right;
    }

    .tab-pill {
      font-family: var(--font-en);
      font-size: 0.64rem;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 4px;
      background: rgba(255, 255, 255, 0.14);
      color: #FFFFFF;
      flex-shrink: 0;
    }

    .tab-btn.active .tab-pill {
      background: var(--emerald-800);
      color: var(--gold-300);
    }

    /* Verification Mandate Bar */
    .mandate-bar {
      background: var(--gold-50);
      border-bottom: 1px solid var(--border-soft);
      padding: 6px 18px;
    }

    .mandate-inner {
      max-width: 1060px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .mandate-text {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-naskh);
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--emerald-900);
    }

    .mandate-text .svg-icon {
      color: var(--gold-600);
    }

    .mandate-sub {
      font-family: var(--font-en);
      font-size: 0.68rem;
      color: var(--ink-500);
      direction: ltr;
    }

    /* ==================== MAIN DOCUMENT WORKSPACE ==================== */
    .workspace {
      max-width: 1060px;
      width: 100%;
      margin: 0 auto;
      padding: 18px 18px 28px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .page-panel {
      display: none;
      flex-direction: column;
      gap: 16px;
      flex: 1;
    }

    .page-panel.active {
      display: flex;
    }

    /* Desk Toolbar */
    .desk-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      padding: 10px 16px;
      box-shadow: var(--shadow-xs);
    }

    .desk-toolbar-title {
      font-family: var(--font-naskh);
      font-size: 0.96rem;
      font-weight: 700;
      color: var(--emerald-900);
    }

    .desk-toolbar-sub {
      font-family: var(--font-en);
      font-size: 0.7rem;
      color: var(--ink-500);
      direction: ltr;
      text-align: right;
    }

    .btn-outline {
      background: var(--bg-subtle);
      border: 1px solid var(--border-med);
      color: var(--ink-700);
      border-radius: 7px;
      padding: 5px 12px;
      font-family: var(--font-naskh);
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.15s ease;
    }

    .btn-outline:hover {
      border-color: var(--emerald-800);
      color: var(--emerald-900);
      background: var(--emerald-50);
    }

    /* ==================== NATURAL PAGE-FLOW DOSSIER FEED ==================== */
    .dossier-feed {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    /* Executive Welcome Card */
    .welcome-dossier {
      background:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='none' stroke='%23C59633' stroke-opacity='0.055' stroke-width='0.8'%3E%3Cpolygon points='40,8 48,32 72,40 48,48 40,72 32,48 8,40 32,32'/%3E%3C/g%3E%3C/svg%3E"),
        var(--bg-paper);
      border: 1px solid var(--border-med);
      border-top: 3px solid var(--gold-500);
      box-shadow: inset 0 0 0 1px rgba(197, 150, 51, 0.14), var(--shadow-sm);
      border-radius: 12px;
      padding: 20px 22px;
    }

    .welcome-bismillah {
      text-align: center;
      font-family: var(--font-arabic);
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--emerald-800);
      padding-bottom: 10px;
      margin-bottom: 12px;
      border-bottom: 1px solid var(--border-soft);
    }

    .welcome-copy {
      font-family: var(--font-naskh);
      font-size: 0.98rem;
      line-height: 1.95;
      color: var(--ink-700);
      margin-bottom: 16px;
    }

    .quick-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
    }

    .quick-card {
      text-align: right;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 3px solid var(--emerald-700);
      border-radius: 8px;
      padding: 10px 13px;
      cursor: pointer;
      font-family: var(--font-naskh);
      transition: all 0.15s ease;
    }

    .quick-card:hover {
      background: var(--gold-50);
      border-color: var(--gold-500);
      transform: translateY(-1px);
      box-shadow: var(--shadow-xs);
    }

    .quick-card-title {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--emerald-900);
      margin-bottom: 2px;
    }

    .quick-card-desc {
      font-size: 0.78rem;
      color: var(--ink-500);
      line-height: 1.65;
    }

    /* Inquiry & Fatwa Cards */
    .entry-card {
      border-radius: 12px;
      box-shadow: var(--shadow-sm);
      scroll-margin-top: 130px;
      animation: cardIn 0.22s ease;
    }

    @keyframes cardIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .entry-card.user {
      background: var(--emerald-50);
      border: 1px solid var(--border-med);
      border-right: 4px solid var(--emerald-700);
      align-self: flex-start;
      width: 100%;
      max-width: 88%;
    }

    .entry-card.ai {
      background: var(--bg-paper);
      border: 1px solid var(--border-med);
      border-top: 3px solid var(--emerald-800);
      box-shadow: inset 0 0 0 1px rgba(197, 150, 51, 0.12), var(--shadow-sm);
      width: 100%;
    }

    .entry-card.error-card {
      border-color: var(--danger-bd);
      border-top-color: var(--danger-ink);
      background: var(--danger-bg);
    }

    .entry-header {
      padding: 9px 18px;
      border-bottom: 1px solid var(--border-soft);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
      border-radius: 11px 11px 0 0;
    }

    .entry-card.user .entry-header {
      background: rgba(255, 255, 255, 0.28);
    }

    .entry-card.ai .entry-header {
      background: linear-gradient(90deg, rgba(197, 150, 51, 0.10), rgba(10, 104, 71, 0.06));
    }

    .entry-role {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-naskh);
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--emerald-900);
    }

    html[data-theme="night"] .entry-role,
    html[data-theme="night"] .desk-toolbar-title,
    html[data-theme="night"] .quick-card-title,
    html[data-theme="night"] .mandate-text,
    html[data-theme="night"] .matrix-title,
    html[data-theme="night"] .form-label,
    html[data-theme="night"] .bookmark-q,
    html[data-theme="night"] .fatwa-bismillah,
    html[data-theme="night"] .welcome-bismillah,
    html[data-theme="night"] .fatwa-document h3,
    html[data-theme="night"] .fatwa-document h4 {
      color: var(--gold-300);
    }

    html[data-theme="night"] .btn-doc-action,
    html[data-theme="night"] .btn-outline,
    html[data-theme="night"] .btn-attach-photo,
    html[data-theme="night"] .btn-voice-mic {
      color: var(--ink-900);
    }

    html[data-theme="night"] .form-input {
      background: var(--bg-subtle);
      color: var(--ink-900);
    }

    .entry-stamp {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
      font-family: var(--font-en);
      font-size: 0.68rem;
      font-weight: 600;
      color: var(--ink-500);
      direction: ltr;
    }

    .stamp-badge {
      background: var(--emerald-900);
      color: var(--gold-300);
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 0.64rem;
      letter-spacing: 0.4px;
    }

    .cat-pill {
      font-family: var(--font-naskh);
      font-size: 0.72rem;
      font-weight: 700;
      background: var(--gold-50);
      color: var(--gold-600);
      border: 1px solid rgba(197, 150, 51, 0.45);
      padding: 1px 8px;
      border-radius: 999px;
      direction: rtl;
    }

    .readtime-pill {
      font-family: var(--font-naskh);
      font-size: 0.7rem;
      color: var(--ink-500);
      direction: rtl;
    }

    .entry-body {
      padding: 18px 22px;
      overflow: visible;
    }

    .user-text {
      font-family: var(--font-naskh);
      font-size: var(--fatwa-font-size);
      line-height: 1.95;
      color: var(--ink-900);
      white-space: pre-wrap;
    }

    .user-attached-image-wrap {
      margin-top: 12px;
      display: inline-block;
      border: 1px solid var(--border-med);
      border-radius: 8px;
      overflow: hidden;
      background: #FFFFFF;
      cursor: zoom-in;
      box-shadow: var(--shadow-xs);
    }

    .user-attached-image {
      display: block;
      max-width: 300px;
      max-height: 220px;
      object-fit: contain;
    }

    /* Official Fatwa Document Typography */
    .fatwa-document {
      font-family: var(--font-urdu);
      font-size: var(--fatwa-font-size);
      line-height: 2.32;
      color: var(--ink-900);
    }

    .fatwa-bismillah {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      text-align: center;
      font-family: var(--font-arabic);
      font-size: 1.34rem;
      font-weight: 700;
      color: var(--emerald-800);
      padding-bottom: 12px;
      margin-bottom: 14px;
      border-bottom: 1px solid var(--border-soft);
    }
    .fatwa-bismillah::before,
    .fatwa-bismillah::after {
      content: "۞";
      color: var(--gold-500);
      font-size: 1rem;
      opacity: 0.9;
    }

    .fatwa-document h3,
    .fatwa-document h4 {
      font-family: var(--font-naskh);
      color: var(--emerald-900);
      background: linear-gradient(90deg, transparent, var(--emerald-50));
      border-right: 4px solid var(--gold-500);
      padding: 6px 12px;
      border-radius: 4px;
      margin: 18px 0 10px;
      font-size: 1.06rem;
      font-weight: 700;
      line-height: 1.75;
    }

    .fatwa-document p {
      margin-bottom: 10px;
    }

    .fatwa-document ul,
    .fatwa-document ol {
      padding-right: 24px;
      margin: 8px 0 14px;
    }

    .fatwa-document li {
      margin-bottom: 6px;
    }

    .fatwa-document blockquote {
      font-family: var(--font-arabic);
      font-size: 1.24rem;
      line-height: 2.1;
      background: var(--gold-50);
      border: 1px solid rgba(197, 150, 51, 0.35);
      border-right: 4px solid var(--gold-500);
      border-radius: 8px;
      padding: 12px 16px;
      margin: 12px 0;
      color: var(--ink-900);
    }

    .fatwa-document hr {
      border: none;
      border-top: 1px solid var(--border-soft);
      margin: 14px 0;
    }

    .fatwa-document a {
      color: var(--emerald-700);
      font-weight: 600;
      text-decoration: underline;
      font-family: var(--font-en);
      direction: ltr;
      display: inline-block;
    }

    .fatwa-footer-actions {
      padding: 10px 22px;
      background: var(--bg-subtle);
      border-top: 1px solid var(--border-soft);
      border-radius: 0 0 11px 11px;
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn-doc-action {
      background: var(--bg-paper);
      border: 1px solid var(--border-med);
      color: var(--emerald-900);
      border-radius: 7px;
      padding: 4px 10px;
      font-family: var(--font-naskh);
      font-size: 0.79rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.15s ease;
    }

    .btn-doc-action:hover {
      background: var(--emerald-50);
      border-color: var(--emerald-800);
    }

    .btn-doc-action.active {
      background: var(--emerald-900);
      color: #FFFFFF;
      border-color: var(--gold-500);
    }

    .audio-lang-choices {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .audio-lang-option {
      width: 100%;
      min-height: 56px;
      padding: 10px 14px;
      border-radius: 10px;
      border: 1.5px solid var(--border-med);
      background: var(--bg-paper);
      color: var(--emerald-900);
      text-align: right;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      gap: 3px;
      transition: all 0.16s ease;
    }

    .audio-lang-option:hover:not(:disabled) {
      background: var(--emerald-50);
      border-color: var(--gold-500);
    }

    .audio-lang-option:disabled {
      opacity: 0.65;
      cursor: wait;
    }

    .audio-lang-title {
      font-family: var(--font-naskh);
      font-size: 0.96rem;
      font-weight: 700;
      color: var(--emerald-950);
    }

    .audio-lang-sub {
      font-family: var(--font-naskh);
      font-size: 0.8rem;
      color: var(--text-secondary);
    }

    .audio-player-pill {
      position: fixed;
      bottom: 16px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1900;
      display: none;
      align-items: center;
      gap: 10px;
      background: var(--emerald-950);
      color: #FAF8F2;
      border: 1.5px solid var(--gold-500);
      border-radius: 999px;
      padding: 7px 14px;
      box-shadow: var(--shadow-lg);
      max-width: calc(100vw - 24px);
    }

    .audio-player-pill.visible {
      display: inline-flex;
    }

    .audio-pill-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #4ADE80;
      animation: pulse-green 1.2s infinite;
      flex-shrink: 0;
    }

    .audio-pill-label {
      font-family: var(--font-naskh);
      font-size: 0.82rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .audio-pill-stop {
      background: #DC2626;
      color: #FFFFFF;
      border: none;
      border-radius: 999px;
      padding: 4px 12px;
      min-height: 32px;
      font-family: var(--font-naskh);
      font-size: 0.78rem;
      font-weight: 700;
      cursor: pointer;
      flex-shrink: 0;
    }

    .btn-voice-mic {
      background: var(--bg-subtle);
      color: var(--emerald-900);
      border: 1px solid var(--border-med);
      border-radius: 8px;
      min-height: 48px;
      padding: 0 11px;
      font-family: var(--font-naskh);
      font-size: 0.84rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.15s ease;
    }

    .btn-voice-mic:hover:not(:disabled) {
      background: var(--emerald-50);
      border-color: var(--emerald-800);
    }

    .btn-voice-mic.listening {
      background: var(--danger-bg);
      color: var(--danger-ink);
      border-color: var(--danger-bd);
    }

    .btn-voice-mic:disabled { opacity: 0.55; cursor: not-allowed; }

    .modal-tabs {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 6px;
      margin-bottom: 14px;
      background: var(--bg-subtle);
      padding: 5px;
      border-radius: 9px;
      border: 1px solid var(--border-soft);
    }

    .modal-tabs.three-col {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .modal-tab-btn {
      background: transparent;
      border: 1px solid transparent;
      border-radius: 7px;
      padding: 7px 6px;
      font-family: var(--font-naskh);
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--ink-500);
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .modal-tab-btn.active {
      background: var(--emerald-900);
      color: #FFFFFF;
      border-color: var(--gold-500);
    }

    /* Quick Topic Chips & Depth Bar + Calculators */
    .composer-meta-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 9px;
      padding-bottom: 8px;
      border-bottom: 1px solid var(--border-soft);
      flex-wrap: wrap;
    }

    .topic-chips-strip {
      display: flex;
      align-items: center;
      gap: 6px;
      overflow-x: auto;
      padding-bottom: 2px;
      flex: 1;
      min-width: 0;
      scrollbar-width: none;
    }
    .topic-chips-strip::-webkit-scrollbar { display: none; }

    .topic-chip {
      background: var(--bg-subtle);
      border: 1px solid var(--border-med);
      color: var(--ink-700);
      border-radius: 999px;
      padding: 3px 11px;
      font-family: var(--font-naskh);
      font-size: 0.76rem;
      font-weight: 600;
      white-space: nowrap;
      cursor: pointer;
      transition: all 0.14s ease;
      flex-shrink: 0;
    }
    .topic-chip:hover {
      background: var(--gold-50);
      border-color: var(--gold-500);
      color: var(--emerald-900);
    }

    .depth-select {
      border: 1px solid var(--border-med);
      background: var(--bg-subtle);
      color: var(--ink-900);
      border-radius: 7px;
      padding: 4px 10px;
      font-family: var(--font-naskh);
      font-size: 0.78rem;
      font-weight: 600;
      min-height: 32px;
      cursor: pointer;
    }

    .hijri-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(10, 104, 71, 0.1);
      border: 1px solid rgba(197, 150, 51, 0.45);
      color: var(--emerald-900);
      border-radius: 999px;
      padding: 2px 11px;
      font-family: var(--font-naskh);
      font-size: 0.76rem;
      font-weight: 700;
    }
    html[data-theme="night"] .hijri-badge {
      background: rgba(221, 169, 68, 0.14);
      color: var(--gold-300);
    }

    .font-scale-group {
      display: inline-flex;
      align-items: center;
      border: 1px solid var(--border-med);
      border-radius: 7px;
      overflow: hidden;
      background: var(--bg-subtle);
    }
    .font-scale-btn {
      background: transparent;
      border: none;
      color: var(--ink-700);
      padding: 5px 9px;
      font-family: var(--font-en);
      font-size: 0.76rem;
      font-weight: 700;
      cursor: pointer;
    }
    .font-scale-btn:hover { background: var(--emerald-50); }

    .calc-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }
    .calc-result-box {
      margin-top: 12px;
      padding: 13px 15px;
      border-radius: 10px;
      background: var(--emerald-50);
      border: 1px solid var(--border-med);
      border-right: 4px solid var(--gold-500);
      line-height: 1.9;
    }
    .calc-amount {
      font-size: 1.18rem;
      font-weight: 700;
      color: var(--emerald-900);
    }
    html[data-theme="night"] .calc-amount { color: var(--gold-300); }

    .tasbih-stage {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      padding: 14px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 12px;
      margin-bottom: 14px;
    }
    .tasbih-controls-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      width: 100%;
      justify-content: space-between;
      align-items: center;
    }
    .tasbih-circle-btn {
      width: 174px;
      height: 174px;
      border-radius: 50%;
      border: 3px solid var(--gold-500);
      background: radial-gradient(circle at 35% 30%, var(--emerald-700), var(--emerald-950));
      color: #FFFFFF;
      box-shadow: 0 10px 26px rgba(2, 54, 38, 0.28), inset 0 0 0 6px rgba(229, 204, 139, 0.16);
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      transition: transform 0.08s ease, box-shadow 0.15s ease;
      user-select: none;
      -webkit-tap-highlight-color: transparent;
    }
    .tasbih-circle-btn:active {
      transform: scale(0.95);
      box-shadow: 0 4px 14px rgba(2, 54, 38, 0.35), inset 0 0 0 8px rgba(229, 204, 139, 0.28);
    }
    .tasbih-zikr-label {
      font-family: var(--font-arabic);
      font-size: 1.15rem;
      color: var(--gold-300);
      font-weight: 700;
      line-height: 1.5;
    }
    .tasbih-count-num {
      font-family: var(--font-en);
      font-size: 2.2rem;
      font-weight: 700;
      line-height: 1.1;
      color: #FFFFFF;
    }
    .tasbih-target-sub {
      font-family: var(--font-naskh);
      font-size: 0.74rem;
      color: #CBE7DA;
    }
    .masnoon-dua-list {
      display: flex;
      flex-direction: column;
      gap: 9px;
    }
    .masnoon-dua-card {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--emerald-700);
      border-radius: 9px;
      padding: 11px 13px;
    }
    .masnoon-dua-title {
      font-weight: 700;
      color: var(--emerald-900);
      font-size: 0.92rem;
      margin-bottom: 4px;
    }
    .masnoon-dua-ar {
      font-family: var(--font-arabic);
      font-size: 1.18rem;
      line-height: 2;
      color: var(--ink-900);
      margin-bottom: 4px;
    }
    .masnoon-dua-ur {
      font-size: 0.84rem;
      color: var(--ink-700);
      line-height: 1.75;
      margin-bottom: 8px;
    }

    .hub-panel { display: none; }
    .hub-panel.active { display: block; }

    .bookmark-item {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--gold-500);
      border-radius: 9px;
      padding: 11px 13px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .bookmark-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
      font-family: var(--font-en);
      font-size: 0.68rem;
      color: var(--ink-500);
    }

    .bookmark-q {
      font-family: var(--font-naskh);
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--emerald-900);
      line-height: 1.65;
    }

    .bookmark-preview {
      font-family: var(--font-naskh);
      font-size: 0.82rem;
      color: var(--ink-700);
      line-height: 1.7;
    }

    .bookmark-actions {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      margin-top: 2px;
    }

    /* Loading Research Card */
    .research-loader {
      background: var(--bg-paper);
      border: 1px solid var(--border-med);
      border-right: 4px solid var(--gold-500);
      border-radius: 10px;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--emerald-900);
      font-family: var(--font-naskh);
      font-size: 0.94rem;
      font-weight: 600;
      box-shadow: var(--shadow-xs);
      scroll-margin-top: 130px;
    }

    .spinner {
      width: 18px;
      height: 18px;
      border: 2.5px solid rgba(3, 71, 50, 0.16);
      border-top-color: var(--emerald-800);
      border-radius: 50%;
      animation: spin 0.75s linear infinite;
      flex-shrink: 0;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* ==================== STICKY EXECUTIVE COMPOSER DOCK ==================== */
    .composer-dock {
      position: sticky;
      bottom: 10px;
      z-index: 35;
      margin-top: 8px;
      background: var(--bg-paper);
      border: 1.5px solid var(--border-med);
      border-radius: 12px;
      padding: 12px 14px;
      box-shadow: var(--shadow-dock);
      transition: border-color 0.15s ease, background 0.15s ease;
    }

    .composer-dock:focus-within {
      border-color: var(--emerald-800);
    }

    .composer-dock.drag-over {
      background: var(--emerald-50);
      border-style: dashed;
      border-color: var(--emerald-800);
    }

    .composer-dock.hidden-locked {
      display: none !important;
    }

    .composer-dock.composer-top {
      position: relative;
      bottom: auto;
      margin-top: 0;
      margin-bottom: 12px;
      border-top: 3px solid var(--emerald-800);
    }

    .attachment-preview-bar {
      display: none;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      background: var(--gold-50);
      border: 1px solid #DFCFA2;
      border-radius: 8px;
      padding: 7px 12px;
      margin-bottom: 10px;
    }

    .attachment-preview-bar.visible { display: flex; }
    .attachment-thumb-wrap { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .attachment-thumb {
      width: 48px; height: 48px; border-radius: 6px; object-fit: cover;
      border: 1px solid var(--border-med); background: #FFFFFF; flex-shrink: 0;
    }
    .attachment-title { font-family: var(--font-naskh); font-size: 0.84rem; font-weight: 700; color: var(--emerald-900); }
    .attachment-sub {
      font-family: var(--font-en); font-size: 0.68rem; color: var(--ink-500);
      direction: ltr; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .btn-remove-attachment {
      background: #FFFFFF; border: 1px solid var(--border-med); color: var(--danger-ink);
      border-radius: 6px; padding: 4px 10px; font-family: var(--font-naskh); font-size: 0.78rem;
      font-weight: 600; cursor: pointer; flex-shrink: 0;
    }

    .composer-row {
      display: flex;
      gap: 10px;
      align-items: flex-end;
    }

    .composer-textarea {
      flex: 1;
      min-height: 48px;
      max-height: 140px;
      resize: vertical;
      border: 1px solid var(--border-soft);
      border-radius: 8px;
      padding: 9px 13px;
      font-family: var(--font-naskh);
      font-size: 0.96rem;
      line-height: 1.85;
      color: var(--ink-900);
      background: var(--bg-subtle);
      outline: none;
      transition: border-color 0.15s ease, background 0.15s ease;
    }

    .composer-textarea:focus {
      border-color: var(--emerald-700);
      background: #FFFFFF;
    }

    .composer-actions {
      display: flex;
      gap: 8px;
      align-items: center;
      flex-shrink: 0;
    }

    .btn-attach-photo {
      background: var(--bg-subtle);
      color: var(--emerald-900);
      border: 1px solid var(--border-med);
      border-radius: 8px;
      min-height: 48px;
      padding: 0 13px;
      font-family: var(--font-naskh);
      font-size: 0.86rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.15s ease;
    }

    .btn-attach-photo:hover:not(:disabled) {
      background: var(--emerald-50);
      border-color: var(--emerald-800);
    }

    .btn-submit-inquiry {
      background: linear-gradient(135deg, var(--emerald-900), var(--emerald-700));
      color: #FFFFFF;
      border: 1px solid var(--gold-500);
      border-radius: 8px;
      min-height: 48px;
      padding: 0 18px;
      font-family: var(--font-naskh);
      font-size: 0.92rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      transition: filter 0.15s ease;
    }

    .btn-submit-inquiry:hover:not(:disabled) { filter: brightness(1.08); }
    .btn-submit-inquiry:disabled, .btn-attach-photo:disabled { opacity: 0.55; cursor: not-allowed; }
    .file-input-hidden { display: none; }

    /* ==================== PAGE 2: TRAINING PROTOCOL ==================== */
    .protocol-panel {
      background: var(--bg-paper);
      border: 1px solid var(--border-med);
      border-radius: 12px;
      padding: 16px 18px;
      box-shadow: var(--shadow-sm);
    }

    .protocol-banner {
      background: var(--gold-50);
      border: 1px solid #DFCFA2;
      border-right: 4px solid var(--gold-500);
      border-radius: 8px;
      padding: 10px 14px;
      display: flex;
      align-items: center;
      gap: 12px;
      color: #563F0C;
      margin-bottom: 14px;
    }

    .protocol-banner.unlocked {
      background: var(--success-bg);
      border-color: var(--success-bd);
      border-right-color: var(--success-ink);
      color: var(--success-ink);
    }

    .protocol-icon {
      width: 34px; height: 34px; border-radius: 7px;
      background: var(--emerald-900); color: var(--gold-300);
      display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }

    .protocol-banner.unlocked .protocol-icon { background: var(--success-ink); color: #FFFFFF; }

    .matrix-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 10px; flex-wrap: wrap; gap: 8px;
    }

    .matrix-title { font-family: var(--font-naskh); font-size: 0.94rem; font-weight: 700; color: var(--emerald-900); }
    .matrix-counter {
      font-family: var(--font-en); font-size: 0.72rem; font-weight: 700;
      padding: 2px 10px; border-radius: 4px; background: var(--emerald-900); color: var(--gold-300);
    }

    .matrix-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

    .step-card-btn {
      text-align: right; background: var(--bg-subtle); border: 1px solid var(--border-med);
      border-radius: 8px; padding: 10px 14px; cursor: pointer;
      display: flex; flex-direction: column; gap: 3px; font-family: var(--font-naskh); transition: all 0.15s ease;
    }
    .step-card-btn.ready {
      background: var(--bg-paper); border-color: var(--emerald-800);
      border-right: 4px solid var(--gold-500); box-shadow: var(--shadow-xs);
    }
    .step-card-btn.ready:hover:not(:disabled) { background: var(--gold-50); }
    .step-card-btn.completed { background: var(--success-bg); border-color: var(--success-bd); color: var(--success-ink); cursor: default; }
    .step-card-btn.locked { background: #EFECE2; border-color: #DCD6C4; color: var(--ink-400); cursor: not-allowed; opacity: 0.78; }

    .step-top-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; width: 100%; }
    .step-title { font-weight: 700; font-size: 0.9rem; color: var(--emerald-900); }
    .step-card-btn.locked .step-title { color: var(--ink-400); }
    .step-card-btn.completed .step-title { color: var(--success-ink); }
    .step-state-pill { font-family: var(--font-en); font-size: 0.66rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; flex-shrink: 0; }
    .step-card-btn.ready .step-state-pill { background: var(--emerald-900); color: #FFFFFF; }
    .step-card-btn.locked .step-state-pill { background: #D7D1C0; color: #5B615D; }
    .step-card-btn.completed .step-state-pill { background: var(--success-ink); color: #FFFFFF; }
    .step-desc { font-size: 0.8rem; line-height: 1.65; color: var(--ink-500); }

    /* ==================== MODALS & LIGHTBOX ==================== */
    .modal-backdrop {
      position: fixed; inset: 0; background: rgba(1, 36, 26, 0.72); backdrop-filter: blur(4px);
      display: none; align-items: center; justify-content: center; padding: 16px; z-index: 100;
    }
    .modal-backdrop.open { display: flex; }
    .modal-dialog {
      background: var(--bg-paper); border: 1px solid var(--gold-500); border-top: 4px solid var(--emerald-900);
      border-radius: 12px; max-width: 820px; width: 100%; max-height: 90vh; overflow-y: auto;
      box-shadow: 0 24px 54px rgba(0, 0, 0, 0.35);
    }
    .modal-dialog.modal-sm { max-width: 500px; }
    .modal-header {
      background: var(--emerald-900); color: #FFFFFF; padding: 12px 18px; border-bottom: 1px solid var(--gold-500);
      display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 5;
    }
    .modal-header h3 { font-family: var(--font-naskh); font-size: 1.04rem; line-height: 1.6; }
    .modal-close-btn {
      background: rgba(255, 255, 255, 0.14); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.28);
      width: 32px; height: 32px; border-radius: 6px; font-size: 1.1rem; cursor: pointer;
      display: inline-flex; align-items: center; justify-content: center;
    }
    .modal-body { padding: 18px; font-family: var(--font-naskh); }

    .video-tutorial-box {
      position: relative; width: 100%; aspect-ratio: 16 / 9; background: var(--emerald-950);
      border: 1.5px solid var(--gold-500); border-radius: 10px; overflow: hidden; margin-bottom: 10px;
      box-shadow: var(--shadow-sm);
    }
    .video-thumbnail-overlay {
      position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
      text-align: center; padding: 20px; color: #FFFFFF; background: radial-gradient(circle at center, #05583E 0%, #01241A 100%);
      cursor: pointer; z-index: 2;
    }
    .play-circle-btn {
      width: 62px; height: 62px; border-radius: 50%; background: var(--gold-500); color: #FFFFFF;
      display: flex; align-items: center; justify-content: center; margin-bottom: 10px; border: 2px solid var(--gold-300);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
    }
    .video-tutorial-frame { width: 100%; height: 100%; border: 0; display: none; background: #000000; object-fit: contain; }
    .video-chapter-bar {
      display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
      margin-bottom: 14px; padding: 8px 10px; background: var(--bg-subtle); border: 1px solid var(--border-soft); border-radius: 9px;
    }
    .video-chapter-pills { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    .video-chapter-btn {
      background: var(--bg-paper); border: 1px solid var(--border-med); color: var(--emerald-900);
      border-radius: 999px; padding: 4px 10px; font-family: var(--font-naskh); font-size: 0.74rem; font-weight: 600; cursor: pointer;
    }
    .video-chapter-btn:hover, .video-chapter-btn.active {
      background: var(--emerald-900); color: #FFFFFF; border-color: var(--gold-500);
    }

    .guide-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .guide-card { background: var(--bg-subtle); border: 1px solid var(--border-soft); border-radius: 8px; padding: 14px; }
    .guide-card h4 { color: var(--emerald-900); border-bottom: 1px solid var(--border-soft); padding-bottom: 6px; margin-bottom: 8px; font-size: 0.96rem; }
    .guide-card ol { padding-right: 20px; font-size: 0.88rem; line-height: 1.8; }
    .guide-card.en ol { padding-right: 0; padding-left: 20px; font-size: 0.8rem; line-height: 1.6; }
    .guide-card li { margin-bottom: 6px; }

    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-weight: 700; color: var(--emerald-900); margin-bottom: 5px; font-size: 0.9rem; }
    .form-input {
      width: 100%; padding: 9px 12px; border: 1px solid var(--border-med); border-radius: 6px;
      font-family: var(--font-en); font-size: 0.86rem; direction: ltr; background: #FFFFFF;
    }
    .form-input:focus { outline: none; border-color: var(--emerald-800); }
    .modal-footer-btns { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; margin-top: 14px; }
    .lightbox-img { max-width: 92vw; max-height: 85vh; border-radius: 10px; border: 2px solid var(--gold-500); background: #FFFFFF; }

    .toast-banner {
      position: fixed; bottom: 22px; left: 50%; transform: translateX(-50%) translateY(16px);
      background: var(--emerald-950); color: #FFFFFF; border: 1px solid var(--gold-500);
      padding: 8px 18px; border-radius: 8px; font-family: var(--font-naskh); font-size: 0.86rem;
      box-shadow: var(--shadow-md); opacity: 0; pointer-events: none; transition: all 0.2s ease; z-index: 200;
    }
    .toast-banner.show { opacity: 1; transform: translateX(-50%) translateY(0); }

    .toolbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .quick-card-num {
      display: inline-block; font-family: var(--font-en); font-size: 0.66rem; font-weight: 700;
      background: var(--emerald-800); color: var(--gold-300); padding: 1px 7px; border-radius: 4px;
      margin-bottom: 4px;
    }
    .memory-badge {
      font-family: var(--font-en); font-size: 0.68rem; font-weight: 700;
      background: var(--gold-500); color: #01241A; padding: 1px 7px; border-radius: 999px;
    }
    .memory-list { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; max-height: 240px; overflow-y: auto; }
    .memory-item {
      background: var(--bg-subtle); border: 1px solid var(--border-soft); border-right: 3px solid var(--emerald-700);
      border-radius: 8px; padding: 9px 12px; display: flex; align-items: flex-start; justify-content: space-between; gap: 10px;
    }
    .memory-item-text { font-family: var(--font-naskh); font-size: 0.86rem; line-height: 1.75; color: var(--ink-900); white-space: pre-wrap; word-break: break-word; }
    .btn-mini-del {
      background: var(--danger-bg); color: var(--danger-ink); border: 1px solid var(--danger-bd);
      border-radius: 5px; padding: 3px 9px; font-family: var(--font-naskh); font-size: 0.74rem; font-weight: 700; cursor: pointer; flex-shrink: 0;
    }

    .official-footer {
      background: var(--emerald-950); color: #C9D8D0; border-top: 2px solid var(--gold-500);
      padding: 18px 16px; text-align: center; font-family: var(--font-naskh); font-size: 0.84rem;
    }
    .footer-inner { max-width: 1060px; margin: 0 auto; display: flex; flex-direction: column; gap: 6px; align-items: center; }
    .footer-links { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 4px; }
    .footer-link {
      color: var(--gold-300); text-decoration: none; border: 1px solid rgba(229, 204, 139, 0.35);
      padding: 3px 12px; border-radius: 5px; font-size: 0.78rem;
    }
    .footer-link:hover { background: rgba(229, 204, 139, 0.12); }

    @media print {
      .portal-header, .mandate-bar, .desk-toolbar, .composer-dock, .fatwa-footer-actions, .official-footer, .protocol-panel, .audio-player-pill { display: none !important; }
      body { background: #FFFFFF !important; color: #000000 !important; }
      .workspace::before {
        content: "بِسْمِ اللّٰہِ الرَّحْمٰنِ الرَّحِیْمِ  —  دارالافتاء اہلسنت (دعوتِ اسلامی)  |  مستند شرعی تحقیق";
        display: block;
        text-align: center;
        font-family: var(--font-naskh);
        font-weight: 700;
        font-size: 1.05rem;
        padding: 10px;
        margin-bottom: 14px;
        border-bottom: 2px solid #9D731E;
      }
      .entry-card { box-shadow: none; border: 1px solid #CCC; break-inside: avoid; }
    }

    @media (max-width: 768px) {
      .header-shell { padding: 8px 12px 0; }
      .seal-emblem { width: 38px; height: 38px; }
      .seal-emblem svg { width: 20px; height: 20px; }
      .tab-btn { flex-direction: column; align-items: flex-start; gap: 3px; padding: 7px 10px; }
      .workspace { padding: 12px 12px 20px; }
      .quick-grid, .matrix-grid, .guide-grid, .calc-grid { grid-template-columns: 1fr; }
      .modal-tabs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .entry-card.user { max-width: 100%; }
      .entry-body { padding: 14px 15px; }
      .composer-row { flex-direction: column; align-items: stretch; }
      .composer-actions { justify-content: space-between; }
      .btn-attach-photo, .btn-voice-mic, .btn-submit-inquiry { flex: 1; justify-content: center; padding: 0 8px; font-size: 0.8rem; }
      .header-tabs { display: flex; overflow-x: auto; gap: 5px; padding-bottom: 2px; scrollbar-width: none; }
      .header-tabs::-webkit-scrollbar { display: none; }
      .tab-btn { padding: 6px 10px; flex: 0 0 auto; min-width: 118px; }
      .tab-ur { font-size: 0.78rem; }
      .tab-pill { display: none; }
      .suite-two-col, .prayer-grid, .asma-grid, .encyclo-grid { grid-template-columns: 1fr; }
    }

    /* ==================== ISLAMIC MEGA SUITE STYLES ==================== */
    .suite-hero {
      background: linear-gradient(135deg, var(--emerald-950), var(--emerald-800));
      color: #FFFFFF;
      border: 1px solid var(--gold-500);
      border-radius: 12px;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: wrap;
      box-shadow: var(--shadow-sm);
    }
    .suite-hero h2 { font-family: var(--font-naskh); font-size: 1.15rem; color: #FFFFFF; margin-bottom: 2px; }
    .suite-hero p { font-size: 0.82rem; color: #CBE6D9; }
    .suite-subtabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      padding: 8px;
      box-shadow: var(--shadow-xs);
    }
    .suite-subtab-btn {
      flex: 1;
      min-width: 125px;
      min-height: 40px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-med);
      color: var(--ink-700);
      border-radius: 8px;
      padding: 6px 12px;
      font-family: var(--font-naskh);
      font-size: 0.84rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .suite-subtab-btn:hover { background: var(--emerald-50); border-color: var(--emerald-800); }
    .suite-subtab-btn.active {
      background: var(--emerald-900);
      color: #FFFFFF;
      border-color: var(--gold-500);
    }
    .suite-panel { display: none; flex-direction: column; gap: 14px; }
    .suite-panel.active { display: flex; }
    .suite-card {
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-top: 3px solid var(--emerald-800);
      border-radius: 11px;
      padding: 16px 18px;
      box-shadow: var(--shadow-xs);
    }
    .suite-card-title {
      font-family: var(--font-naskh);
      font-size: 1rem;
      font-weight: 700;
      color: var(--emerald-900);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }
    .suite-two-col {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }
    .prayer-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-top: 12px;
    }
    .prayer-tile {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--gold-500);
      border-radius: 9px;
      padding: 10px 12px;
    }
    .prayer-tile.next-up {
      background: var(--emerald-50);
      border-color: var(--emerald-800);
      box-shadow: var(--shadow-xs);
    }
    .prayer-name { font-family: var(--font-naskh); font-size: 0.84rem; font-weight: 700; color: var(--emerald-900); }
    .prayer-time { font-family: var(--font-en); font-size: 1.05rem; font-weight: 700; color: var(--ink-900); direction: ltr; text-align: right; }
    .qibla-compass-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 12px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      text-align: center;
    }
    .asma-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      max-height: 460px;
      overflow-y: auto;
      padding-left: 4px;
    }
    .asma-card {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-top: 2.5px solid var(--gold-500);
      border-radius: 9px;
      padding: 10px 12px;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .asma-ar { font-family: var(--font-arabic); font-size: 1.24rem; font-weight: 700; color: var(--emerald-900); }
    .asma-ur { font-family: var(--font-naskh); font-size: 0.82rem; color: var(--ink-700); line-height: 1.55; }
    .encyclo-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      max-height: 500px;
      overflow-y: auto;
      padding-left: 4px;
    }
    .encyclo-item {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--emerald-700);
      border-radius: 9px;
      padding: 11px 13px;
      cursor: pointer;
      text-align: right;
      transition: all 0.14s ease;
    }
    .encyclo-item:hover {
      border-color: var(--gold-500);
      background: var(--gold-50);
    }
    .ibadat-list {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 9px;
    }
    .ibadat-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 9px;
      padding: 10px 13px;
      cursor: pointer;
    }
    .ibadat-item.done {
      background: var(--success-bg);
      border-color: var(--success-bd);
    }
    .btn-zakat-gold {
      background: linear-gradient(135deg, var(--gold-500), var(--gold-600));
      color: #FFFFFF;
      border: 1px solid var(--gold-300);
      border-radius: 7px;
      padding: 6px 13px;
      font-family: var(--font-naskh);
      font-size: 0.82rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: var(--shadow-xs);
    }
    .btn-zakat-gold:hover { filter: brightness(1.06); }
    @media (max-width: 768px) {
      .ibadat-list { grid-template-columns: 1fr; }
    }

    /* ==================== ENHANCED SUITE, DAILY PEARL, CALENDAR & QUIZ STYLES ==================== */
    html[data-font-style="naskh"] .fatwa-document,
    html[data-font-style="naskh"] .welcome-copy,
    html[data-font-style="naskh"] .quick-card-desc {
      font-family: var(--font-naskh);
      line-height: 2.02;
    }
    html.focus-reading .welcome-dossier,
    html.focus-reading .mandate-bar,
    html.focus-reading .official-footer {
      display: none !important;
    }
    html.focus-reading .workspace {
      max-width: 860px;
    }

    .daily-pearl-strip {
      background: linear-gradient(135deg, rgba(2, 54, 38, 0.05), rgba(197, 150, 51, 0.11));
      border: 1px solid rgba(197, 150, 51, 0.45);
      border-right: 4px solid var(--gold-500);
      border-radius: 10px;
      padding: 12px 15px;
      margin-bottom: 14px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }
    html[data-theme="night"] .daily-pearl-strip {
      background: linear-gradient(135deg, rgba(22, 133, 94, 0.14), rgba(221, 169, 68, 0.1));
    }
    .daily-pearl-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }
    .daily-pearl-tag {
      font-family: var(--font-naskh);
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--emerald-900);
      background: var(--gold-300);
      padding: 2px 10px;
      border-radius: 999px;
    }
    .daily-pearl-ar {
      font-family: var(--font-arabic);
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--emerald-900);
      line-height: 1.95;
    }
    html[data-theme="night"] .daily-pearl-ar { color: var(--gold-300); }
    .daily-pearl-ur {
      font-family: var(--font-naskh);
      font-size: 0.88rem;
      color: var(--ink-700);
      line-height: 1.75;
    }
    .daily-pearl-actions {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
    }

    .scroll-top-btn {
      position: fixed;
      bottom: 22px;
      left: 20px;
      z-index: 80;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--emerald-900), var(--emerald-700));
      color: var(--gold-300);
      border: 1.5px solid var(--gold-500);
      box-shadow: var(--shadow-md);
      cursor: pointer;
      display: none;
      align-items: center;
      justify-content: center;
      transition: transform 0.18s ease, opacity 0.18s ease;
    }
    .scroll-top-btn.visible { display: inline-flex; }
    .scroll-top-btn:hover { transform: translateY(-2px); }

    .suite-subtabs {
      display: flex;
      gap: 7px;
      flex-wrap: wrap;
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-radius: 11px;
      padding: 8px;
      box-shadow: var(--shadow-xs);
    }
    .suite-subtab-btn {
      flex: 1 1 auto;
      min-width: 115px;
      min-height: 42px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-med);
      color: var(--ink-700);
      border-radius: 8px;
      padding: 6px 11px;
      font-family: var(--font-naskh);
      font-size: 0.81rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .live-clock-pill {
      font-family: var(--font-en);
      font-size: 0.82rem;
      font-weight: 700;
      background: var(--emerald-900);
      color: var(--gold-300);
      border: 1px solid var(--gold-500);
      padding: 4px 12px;
      border-radius: 999px;
      direction: ltr;
    }

    .dua-grid, .hadith-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      max-height: 540px;
      overflow-y: auto;
      padding-left: 4px;
    }
    .dua-card, .hadith-card {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-top: 3px solid var(--gold-500);
      border-radius: 10px;
      padding: 13px 15px;
      display: flex;
      flex-direction: column;
      gap: 7px;
    }
    .dua-card-ar, .hadith-card-ar {
      font-family: var(--font-arabic);
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--emerald-900);
      line-height: 2.05;
    }
    html[data-theme="night"] .dua-card-ar,
    html[data-theme="night"] .hadith-card-ar,
    html[data-theme="night"] .asma-ar { color: var(--gold-300); }
    .dua-card-ur, .hadith-card-ur {
      font-family: var(--font-naskh);
      font-size: 0.85rem;
      color: var(--ink-700);
      line-height: 1.75;
    }

    .hijri-cal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 12px;
    }
    .hijri-cal-grid {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      gap: 6px;
    }
    .hijri-cal-dow {
      text-align: center;
      font-family: var(--font-naskh);
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--emerald-900);
      background: var(--emerald-50);
      padding: 6px 4px;
      border-radius: 6px;
    }
    .hijri-cal-cell {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 8px;
      min-height: 62px;
      padding: 6px 5px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
      text-align: center;
      position: relative;
    }
    .hijri-cal-cell.empty {
      background: transparent;
      border-color: transparent;
    }
    .hijri-cal-cell.friday {
      border-color: rgba(10, 104, 71, 0.35);
      background: rgba(10, 104, 71, 0.04);
    }
    .hijri-cal-cell.ayyam-beed {
      border-top: 3px solid var(--gold-500);
    }
    .hijri-cal-cell.today {
      background: var(--emerald-900);
      color: #FFFFFF;
      border: 2px solid var(--gold-500);
      box-shadow: var(--shadow-xs);
    }
    .hijri-cal-cell.today .cal-greg,
    .hijri-cal-cell.today .cal-hijri { color: #FFFFFF; }
    .cal-hijri { font-family: var(--font-naskh); font-size: 0.92rem; font-weight: 700; color: var(--emerald-900); }
    html[data-theme="night"] .cal-hijri { color: var(--gold-300); }
    .cal-greg { font-family: var(--font-en); font-size: 0.66rem; color: var(--ink-500); direction: ltr; }
    .cal-tag { font-size: 0.62rem; color: var(--gold-600); font-weight: 700; line-height: 1.2; }

    .quiz-progress-track {
      width: 100%;
      height: 8px;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 999px;
      overflow: hidden;
      margin: 8px 0 14px;
    }
    .quiz-progress-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--emerald-800), var(--gold-500));
      width: 0%;
      transition: width 0.25s ease;
    }
    .quiz-options-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      margin: 12px 0;
    }
    .quiz-opt-btn {
      min-height: 50px;
      text-align: right;
      background: var(--bg-subtle);
      border: 1.5px solid var(--border-med);
      border-radius: 9px;
      padding: 10px 14px;
      font-family: var(--font-naskh);
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--ink-900);
      cursor: pointer;
      transition: all 0.14s ease;
    }
    .quiz-opt-btn:hover:not(:disabled) {
      border-color: var(--gold-500);
      background: var(--gold-50);
    }
    .quiz-opt-btn.correct {
      background: var(--success-bg);
      border-color: var(--success-bd);
      color: var(--success-ink);
    }
    .quiz-opt-btn.wrong {
      background: var(--danger-bg);
      border-color: var(--danger-bd);
      color: var(--danger-ink);
    }

    .weekly-strip {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      gap: 7px;
      margin-bottom: 14px;
    }
    .weekly-day-box {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 8px;
      padding: 7px 5px;
      text-align: center;
      font-family: var(--font-naskh);
      font-size: 0.74rem;
    }
    .weekly-day-box.today-box {
      border-color: var(--gold-500);
      background: var(--gold-50);
    }
    .weekly-bar-bg {
      height: 6px;
      background: var(--border-soft);
      border-radius: 999px;
      margin: 5px 0 3px;
      overflow: hidden;
    }
    .weekly-bar-fill {
      height: 100%;
      background: var(--emerald-700);
      border-radius: 999px;
    }

    @media (max-width: 768px) {
      .dua-grid, .hadith-grid, .quiz-options-grid { grid-template-columns: 1fr; }
      .weekly-strip { grid-template-columns: repeat(4, minmax(0, 1fr)); }
      .hijri-cal-cell { min-height: 50px; padding: 4px 2px; }
      .scroll-top-btn { bottom: 16px; left: 14px; width: 44px; height: 44px; }
    }

    /* ==================== PRO QURAN, TAFSIR & HADITH LIBRARY READERS ==================== */
    .lib-controls-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 10px;
      align-items: end;
    }
    .ayah-feed, .live-hadith-feed {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .ayah-card, .live-hadith-card {
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--gold-500);
      border-radius: 12px;
      padding: 15px 18px;
      box-shadow: var(--shadow-xs);
      transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }
    .ayah-card.playing-ayah {
      border-color: var(--emerald-700);
      background: var(--emerald-50);
      box-shadow: var(--shadow-sm);
    }
    .ayah-top-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 10px;
      padding-bottom: 8px;
      border-bottom: 1px solid var(--border-soft);
    }
    .ayah-num-badge {
      background: var(--emerald-900);
      color: var(--gold-300);
      border: 1px solid var(--gold-500);
      font-family: var(--font-en);
      font-size: 0.74rem;
      font-weight: 700;
      padding: 2px 10px;
      border-radius: 999px;
      direction: ltr;
    }
    .ayah-ar-text {
      font-family: var(--font-arabic);
      font-size: 1.56rem;
      line-height: 2.35;
      color: var(--emerald-950);
      margin-bottom: 10px;
      word-spacing: 2px;
    }
    html[data-theme="night"] .ayah-ar-text { color: var(--gold-300); }
    .ayah-tr-text {
      font-family: var(--font-naskh);
      font-size: 0.98rem;
      line-height: 1.9;
      color: var(--ink-700);
      padding: 9px 12px;
      background: var(--bg-subtle);
      border-radius: 8px;
      border: 1px solid var(--border-soft);
      margin-bottom: 10px;
    }
    .tafsir-drawer {
      display: none;
      margin-top: 10px;
      padding: 13px 15px;
      background: linear-gradient(135deg, rgba(2, 54, 38, 0.04), rgba(197, 150, 51, 0.08));
      border: 1px solid var(--gold-500);
      border-radius: 10px;
      font-family: var(--font-naskh);
      font-size: 0.92rem;
      line-height: 2.05;
      color: var(--ink-900);
      max-height: 420px;
      overflow-y: auto;
    }
    .tafsir-drawer.open { display: block; }
    .tafsir-drawer.ar-dir { font-family: var(--font-arabic); font-size: 1.08rem; line-height: 2.15; }
    .tafsir-drawer.ltr-dir { font-family: var(--font-en); direction: ltr; text-align: left; font-size: 0.88rem; line-height: 1.75; }

    .hadith-shelf {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 9px;
    }
    .hadith-book-btn {
      background: var(--bg-subtle);
      border: 1px solid var(--border-med);
      border-top: 3px solid var(--emerald-800);
      border-radius: 10px;
      padding: 10px 10px;
      text-align: right;
      cursor: pointer;
      font-family: var(--font-naskh);
      transition: all 0.15s ease;
    }
    .hadith-book-btn:hover { border-color: var(--gold-500); background: var(--gold-50); }
    .hadith-book-btn.active {
      background: var(--emerald-900);
      color: #FFFFFF;
      border-color: var(--gold-500);
      border-top-color: var(--gold-500);
    }
    .hadith-book-btn.active .hb-sub { color: var(--gold-300); }
    .hb-title { font-size: 0.88rem; font-weight: 700; display: block; }
    .hb-sub { font-size: 0.7rem; color: var(--ink-500); display: block; margin-top: 2px; }

    .hadith-layout-split {
      display: grid;
      grid-template-columns: 290px minmax(0, 1fr);
      gap: 14px;
      align-items: start;
    }
    .chapter-sidebar {
      background: var(--bg-paper);
      border: 1px solid var(--border-soft);
      border-top: 3px solid var(--emerald-800);
      border-radius: 11px;
      padding: 12px;
      max-height: 620px;
      overflow-y: auto;
    }
    .chapter-btn {
      width: 100%;
      text-align: right;
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 8px;
      padding: 8px 10px;
      margin-bottom: 6px;
      font-family: var(--font-naskh);
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--ink-900);
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 6px;
    }
    .chapter-btn:hover { border-color: var(--gold-500); background: var(--gold-50); }
    .chapter-btn.active { background: var(--emerald-900); color: #FFFFFF; border-color: var(--gold-500); }

    .audio-bar-sticky {
      background: var(--emerald-900);
      color: #FFFFFF;
      border: 1px solid var(--gold-500);
      border-radius: 10px;
      padding: 10px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .world-clock-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 8px;
      margin-top: 10px;
    }
    .world-clock-card {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-top: 2.5px solid var(--gold-500);
      border-radius: 8px;
      padding: 8px 10px;
      text-align: center;
    }
    .wc-city { font-family: var(--font-naskh); font-size: 0.78rem; font-weight: 700; color: var(--emerald-900); }
    html[data-theme="night"] .wc-city { color: var(--gold-300); }
    .wc-time { font-family: var(--font-en); font-size: 0.88rem; font-weight: 700; color: var(--ink-900); direction: ltr; margin-top: 2px; }

    .seerah-timeline {
      display: flex;
      flex-direction: column;
      gap: 10px;
      border-right: 3px solid var(--gold-500);
      padding-right: 16px;
      margin-right: 6px;
    }
    .seerah-node {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      padding: 12px 14px;
      position: relative;
    }
    .seerah-node::before {
      content: "◆";
      position: absolute;
      right: -25px;
      top: 12px;
      color: var(--gold-500);
      background: var(--bg-paper);
      font-size: 0.9rem;
    }

    .spotlight-results {
      max-height: 390px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 7px;
      margin-top: 10px;
    }
    .spotlight-item {
      background: var(--bg-subtle);
      border: 1px solid var(--border-soft);
      border-right: 4px solid var(--emerald-700);
      border-radius: 8px;
      padding: 9px 12px;
      text-align: right;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .spotlight-item:hover { background: var(--gold-50); border-color: var(--gold-500); }

    @media (max-width: 900px) {
      .lib-controls-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .hadith-shelf { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .hadith-layout-split { grid-template-columns: 1fr; }
      .chapter-sidebar { max-height: 260px; }
      .world-clock-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
      .lib-controls-grid { grid-template-columns: 1fr; }
    }

    /* Always-visible Persistent 9 Suggestions Bar */
    .persistent-nine-strip {
      background: var(--bg-paper);
      border: 1px solid var(--border-med);
      border-right: 4px solid var(--gold-500);
      border-radius: 12px;
      padding: 11px 14px;
      box-shadow: var(--shadow-xs);
    }
    .persistent-nine-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 8px;
    }
    .persistent-nine-title {
      font-family: var(--font-naskh);
      font-size: 0.86rem;
      font-weight: 700;
      color: var(--emerald-900);
    }
    html[data-theme="night"] .persistent-nine-title { color: var(--gold-300); }
    .persistent-nine-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
    }
    .nine-pill-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      min-height: 36px;
      padding: 5px 11px;
      border-radius: 999px;
      border: 1px solid var(--border-med);
      background: var(--bg-subtle);
      color: var(--emerald-900);
      font-family: var(--font-naskh);
      font-size: 0.78rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s ease;
      text-align: right;
    }
    .nine-pill-btn:hover {
      background: var(--gold-50);
      border-color: var(--gold-500);
      transform: translateY(-1px);
    }
    .nine-pill-num {
      background: var(--emerald-900);
      color: var(--gold-300);
      border-radius: 999px;
      padding: 1px 7px;
      font-family: var(--font-en);
      font-size: 0.68rem;
      font-weight: 800;
      direction: ltr;
    }
    html[data-theme="night"] .nine-pill-btn {
      background: rgba(255, 255, 255, 0.05);
      color: var(--gold-300);
      border-color: rgba(212, 175, 55, 0.35);
    }
    html[data-theme="night"] .nine-pill-btn:hover {
      background: rgba(212, 175, 55, 0.15);
    }
  </style>
</head>
<body>

  <header class="portal-header">
    <div class="header-shell">
      <div class="header-top">
        <div class="brand-lockup">
          <div class="seal-emblem" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M12 2L14.5 5.5L18.8 5.2L18.5 9.5L22 12L18.5 14.5L18.8 18.8L14.5 18.5L12 22L9.5 18.5L5.2 18.8L5.5 14.5L2 12L5.5 9.5L5.2 5.2L9.5 5.5L12 2Z"/>
              <path d="M8 15c1.5-.8 2.8-.6 4 .3 1.2-.9 2.5-1.1 4-.3v-5c-1.5-.8-2.8-.6-4 .3-1.2-.9-2.5-1.1-4-.3v5z"/>
            </svg>
          </div>
          <div class="brand-text">
            <h1>دارالافتاء اہلسنت (دعوتِ اسلامی) — ایمرجنسی شرعی و تحقیقی پلیٹ فارم</h1>
            <div class="brand-sub-row">
              <span class="brand-sub-en">Darul Ifta Ahlesunnat · Dawat-e-Islami</span>
              <span class="status-pill" id="headerStatusPill" aria-live="polite" title="API کنکشن اسٹیٹس">
                <span class="live-dot" id="headerLiveDot"></span>
                <span id="headerStatusText">ایمرجنسی ڈیسک آن لائن ہے</span>
              </span>
            </div>
          </div>
        </div>

        <div class="header-controls">
          <button type="button" class="btn-header" id="openSpotlightBtn" title="تمام کتب، سورتیں، احادیث و مسائل فوری تلاش کریں">
            <svg class="svg-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <span>تلاشِ کتب و مسائل</span>
          </button>
          <button type="button" class="btn-header" id="themeCycleBtn" title="تھیم تبدیل کریں (روشن / کاغذ / شبینہ مطالعہ)">
            <span id="themeCycleIcon" aria-hidden="true">☀️</span>
            <span id="themeCycleLabel">شاہی تھیم</span>
          </button>
          <button type="button" class="btn-header" id="openMemoryBtn" title="Saved Rules, Bookmarked Fatwas &amp; Backup">
            <svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            <span>محفوظ مرکز</span>
            <span class="memory-badge" id="memoryCountBadge">0</span>
          </button>
          <button type="button" class="btn-header gold" id="openGuideBtn">
            <svg class="svg-icon" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span>استعمال کا طریقہ</span>
          </button>
          <button type="button" class="btn-header" id="openSettingsBtn" title="Configure OpenRouter API Key">
            <span class="api-dot" id="apiStatusDot"></span>
            <svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l-.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span class="en">API Settings</span>
          </button>
        </div>
      </div>

      <nav class="header-tabs" aria-label="Platform Modes">
        <button type="button" class="tab-btn active" id="tabOpenBtn" data-target="pageOpenChat">
          <div class="tab-titles">
            <span class="tab-ur">ایمرجنسی فتویٰ ڈیسک</span>
            <span class="tab-en">Open Emergency Fatwa Chat</span>
          </div>
          <span class="tab-pill">Open Desk</span>
        </button>

        <button type="button" class="tab-btn" id="tabQuranBtn" data-target="pageQuranTafsir">
          <div class="tab-titles">
            <span class="tab-ur">قرآن و تفاسیر لائبریری</span>
            <span class="tab-en">114 Surahs &amp; All Tafasir</span>
          </div>
          <span class="tab-pill">Quran/Tafsir</span>
        </button>

        <button type="button" class="tab-btn" id="tabHadithBtn" data-target="pageHadithBooks">
          <div class="tab-titles">
            <span class="tab-ur">کتبِ احادیث لائبریری</span>
            <span class="tab-en">Bukhari, Muslim &amp; Sihah</span>
          </div>
          <span class="tab-pill">Hadith Books</span>
        </button>

        <button type="button" class="tab-btn" id="tabSuiteBtn" data-target="pageIslamicSuite">
          <div class="tab-titles">
            <span class="tab-ur">جامع اسلامی مرکز</span>
            <span class="tab-en">13-in-1 Research Suite</span>
          </div>
          <span class="tab-pill">Mega Suite</span>
        </button>

        <button type="button" class="tab-btn" id="tabTrainingBtn" data-target="pageTrainingMode">
          <div class="tab-titles">
            <span class="tab-ur">تربیتی موڈ (Darul Ifta)</span>
            <span class="tab-en">Step-by-Step Training</span>
          </div>
          <span class="tab-pill" id="trainingTabBadge">Locked (0/9)</span>
        </button>
      </nav>
    </div>
  </header>

  <div class="mandate-bar">
    <div class="mandate-inner">
      <div class="mandate-text">
        <svg class="svg-icon" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
        <span>مستند شرعی رہنمائی — دارالافتاء اہلسنت (دعوتِ اسلامی) کے مفتیانِ کرام کی تصدیق و اصولوں کے عین مطابق</span>
      </div>
      <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <span class="hijri-badge" id="liveHijriDate">ہجری تاریخ لوڈ ہو رہی ہے...</span>
        <div class="mandate-sub">Verified Shariah Guidance · Text &amp; Photo Analysis</div>
      </div>
    </div>
  </div>

  <main class="workspace">

    <!-- ==================== PAGE 1: OPEN EMERGENCY FATWA DESK ==================== -->
    <section id="pageOpenChat" class="page-panel active" aria-labelledby="tabOpenBtn">
      <div class="desk-toolbar">
        <div>
          <div class="desk-toolbar-title">ایمرجنسی فتویٰ ڈیسک — براہِ راست شرعی تحقیق و دستاویزی مطالعہ</div>
          <div class="desk-toolbar-sub">All conversations &amp; custom rules are saved automatically · Attach book/receipt photos anytime</div>
        </div>
        <div class="toolbar-actions">
          <div class="font-scale-group" aria-label="Font Size and Script">
            <button type="button" class="font-scale-btn" id="fontDecreaseBtn" title="فونٹ چھوٹا کریں">A-</button>
            <button type="button" class="font-scale-btn" id="fontIncreaseBtn" title="فونٹ بڑا کریں">A+</button>
            <button type="button" class="font-scale-btn" id="fontStyleToggleBtn" title="خط تبدیل کریں: نستعلیق / نسخ">نسخ</button>
          </div>
          <button type="button" class="btn-outline" id="focusReadToggleBtn" title="توجہ سے مطالعہ موڈ (Reading Focus)">
            <svg class="svg-icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <span>مطالعہ موڈ</span>
          </button>
          <button type="button" class="btn-zakat-gold" id="quickZakatBtn" title="علامہ طاہر مدنی کی آفیشل ویب سائٹ پر زکوٰۃ کیلکولیٹر نئی ٹیب میں کھولیں">
            <svg class="svg-icon" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            <span>زکوٰۃ کیلکولیٹر</span>
          </button>
          <button type="button" class="btn-outline" id="openToolsBtn">
            <svg class="svg-icon" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="10" y2="18"/><line x1="14" y1="18" x2="16" y2="18"/></svg>
            <span>شرعی ٹولز</span>
          </button>
          <button type="button" class="btn-outline" id="toggleSuggestionsBtn">
            <svg class="svg-icon" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            <span>تمام 9 تجاویز (Suggestions)</span>
          </button>
          <button type="button" class="btn-outline" id="clearOpenChatBtn">
            <svg class="svg-icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            <span>نئی نشست (Clear)</span>
          </button>
        </div>
      </div>

      <form class="composer-dock composer-top" id="openChatForm">
        <div class="composer-meta-bar">
          <div class="topic-chips-strip" id="quickTopicChips" aria-label="فوری فقہی موضوعات">
            <button type="button" class="topic-chip" data-prefix="نماز و طہارت کا شرعی مسئلہ: ">نماز و طہارت</button>
            <button type="button" class="topic-chip" data-prefix="روزہ و زکوٰۃ کا شرعی حکم: ">روزہ و زکوٰۃ</button>
            <button type="button" class="topic-chip" data-prefix="نکاح و طلاق کا شرعی مسئلہ: ">نکاح و طلاق</button>
            <button type="button" class="topic-chip" data-prefix="کاروبار اور حلال و حرام کی شرعی تحقیق: ">کاروبار و حلال/حرام</button>
            <button type="button" class="topic-chip" data-prefix="عقائد و مناقبِ اولیاء کی تحقیق: ">عقائد و مناقب</button>
            <button type="button" class="topic-chip" data-prefix="وراثت و تقسیمِ ترکہ کا شرعی حکم: ">وراثت</button>
            <button type="button" class="topic-chip" data-prefix="اس منسلک تصویر / فتویٰ کی شرعی تصدیق و وضاحت فرمائیں: ">تصویر / فتویٰ تصدیق</button>
          </div>
          <select id="answerDepthSelect" class="depth-select" title="جواب کا انداز اور تفصیل منتخب کریں">
            <option value="full" selected>جامع و مفصل فتویٰ</option>
            <option value="short">مختصر شرعی حکم</option>
            <option value="hadith">تحقیقِ روایت و واقعہ</option>
          </select>
        </div>

        <div class="attachment-preview-bar" id="openAttachmentBar">
          <div class="attachment-thumb-wrap">
            <img class="attachment-thumb" id="openAttachmentThumb" alt="Attached inquiry photo" />
            <div class="attachment-meta">
              <div class="attachment-title">تصویر منسلک کر دی گئی ہے (تحقیق کے لیے تیار)</div>
              <div class="attachment-sub" id="openAttachmentName">image.jpg</div>
            </div>
          </div>
          <button type="button" class="btn-remove-attachment" id="openRemoveImgBtn">تصویر ہٹائیں</button>
        </div>

        <input type="file" id="openFileInput" class="file-input-hidden" accept="image/*" />

        <div class="composer-row">
          <textarea
            id="openChatInput"
            class="composer-textarea"
            placeholder="اپنا شرعی سوال لکھیں یا تصویر منسلک کر کے بھیجیں (کتاب کا صفحہ یا دستاویز پڑھوانے کے لیے صرف تصویر بھی کافی ہے)..."
            rows="2"
          ></textarea>

          <div class="composer-actions">
            <button type="button" class="btn-attach-photo" id="openAttachBtn" title="Attach image or screenshot">
              <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span>تصویر</span>
            </button>

            <button type="button" class="btn-voice-mic" id="openVoiceBtn" title="بول کر سوال لکھیں">
              <svg class="svg-icon" viewBox="0 0 24 24"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
              <span>بولیں</span>
            </button>

            <button type="submit" class="btn-submit-inquiry" id="openSendBtn">
              <svg class="svg-icon" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              <span>سوال بھیجیں</span>
            </button>
          </div>
        </div>
      </form>

      <div class="persistent-nine-strip" id="persistentNineStrip" aria-label="تمام 9 منتخب تجاویز">
        <div class="persistent-nine-head">
          <span class="persistent-nine-title">فوری 9 اصولی و منتخب پیغامات (MSG 1–9 — 1 کلک میں بھیجیں)</span>
          <button type="button" class="btn-doc-action" id="toggleWelcomeCardsInlineBtn">تفصیلی کارڈز دکھائیں/چھپائیں</button>
        </div>
        <div class="persistent-nine-chips" id="persistentNineChips"></div>
      </div>

      <div class="dossier-feed" id="openChatFeed">
        <div class="welcome-dossier" id="openWelcomeCard">
          <div class="welcome-bismillah">بِسْمِ اللّٰہِ الرَّحْمٰنِ الرَّحِیْمِ — اَلسَّلَامُ عَلَیْکُمْ وَرَحْمَۃُ اللّٰہِ وَبَرَکَاتُہٗ</div>
          <div class="daily-pearl-strip" id="dailyPearlStrip">
            <div class="daily-pearl-head">
              <span class="daily-pearl-tag" id="dailyPearlRef">آج کا قرآنی و روحانی موتی</span>
              <div class="daily-pearl-actions">
                <button type="button" class="btn-doc-action" id="dailyPearlListenBtn" style="padding:2px 9px; font-size:0.74rem;">سنیں</button>
                <button type="button" class="btn-doc-action" id="dailyPearlCopyBtn" style="padding:2px 9px; font-size:0.74rem;">کاپی</button>
                <button type="button" class="btn-doc-action" id="dailyPearlNextBtn" style="padding:2px 9px; font-size:0.74rem;">اگلا موتی ↻</button>
              </div>
            </div>
            <div class="daily-pearl-ar" id="dailyPearlAr"></div>
            <div class="daily-pearl-ur" id="dailyPearlUr"></div>
          </div>
          <p class="welcome-copy">
            <strong>دارالافتاء اہلسنت (دعوتِ اسلامی)</strong> کے ایمرجنسی شرعی و تحقیقی ڈیسک پر خوش آمدید۔ آپ اوپر دیے گئے خانے میں براہِ راست اپنا شرعی سوال لکھ کر، بول کر یا تصویر منسلک کر کے فوری بھیج سکتے ہیں، یا نیچے دیے گئے تمام <strong>9 منتخب پیغامات (Suggestions)</strong> میں سے کسی پر بھی کلک کر سکتے ہیں۔
          </p>
          <div class="quick-grid" id="suggestionChips"></div>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE 2: STEP-BY-STEP TRAINING LOCKED MODE ==================== -->
    <section id="pageTrainingMode" class="page-panel" aria-labelledby="tabTrainingBtn">
      <div class="desk-toolbar">
        <div>
          <div class="desk-toolbar-title">Darul Ifta Ahlesunnat — تربیتی و مقفل موڈ (All 9 Steps Protocol)</div>
          <div class="desk-toolbar-sub">Input and image upload stay locked until all 9 official messages &amp; principles are confirmed</div>
        </div>
        <button type="button" class="btn-outline" id="resetTrainingBtn">
          <svg class="svg-icon" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
          <span>تربیت دوبارہ شروع کریں (Reset Training)</span>
        </button>
      </div>

      <div class="protocol-panel">
        <div class="protocol-banner" id="trainingStatusBanner">
          <div class="protocol-icon" id="trainingLockIcon">
            <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </div>
          <div id="trainingStatusText" style="font-family:var(--font-naskh); font-weight:700; font-size:0.92rem; line-height:1.75;">
            پہلے نیچے دیے گئے تمام 9 تربیتی پیغامات و اصولوں کو ایک ایک کر کے بھیجیں، جب تمام اصول نافذ ہو جائیں گے تو سوال لکھنے کا خانہ خود بخود کھل جائے گا۔
          </div>
        </div>

        <div class="matrix-header">
          <span class="matrix-title">تمام 9 تربیتی مراحل کی ترتیب وار تنفیذ (All 9 Sequential Steps):</span>
          <span class="matrix-counter" id="trainingProgressCount">0 / 9 Completed</span>
        </div>

        <div class="matrix-grid" id="trainingStepsGrid"></div>
      </div>

      <div class="dossier-feed" id="trainingChatFeed"></div>

      <form class="composer-dock hidden-locked" id="trainingChatForm">
        <div class="attachment-preview-bar" id="trainingAttachmentBar">
          <div class="attachment-thumb-wrap">
            <img class="attachment-thumb" id="trainingAttachmentThumb" alt="Attached inquiry photo" />
            <div class="attachment-meta">
              <div class="attachment-title">تصویر منسلک کر دی گئی ہے (تحقیق کے لیے تیار)</div>
              <div class="attachment-sub" id="trainingAttachmentName">image.jpg</div>
            </div>
          </div>
          <button type="button" class="btn-remove-attachment" id="trainingRemoveImgBtn">تصویر ہٹائیں</button>
        </div>

        <input type="file" id="trainingFileInput" class="file-input-hidden" accept="image/*" />

        <div class="composer-row">
          <textarea
            id="trainingChatInput"
            class="composer-textarea"
            placeholder="تمام تربیتی اصول نافذ ہو چکے ہیں — اب اپنا شرعی سوال تحریر کریں یا تصویر منسلک کریں..."
            rows="2"
            disabled
          ></textarea>

          <div class="composer-actions">
            <button type="button" class="btn-attach-photo" id="trainingAttachBtn" disabled title="Attach image or screenshot">
              <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span>تصویر</span>
            </button>

            <button type="button" class="btn-voice-mic" id="trainingVoiceBtn" disabled title="بول کر سوال لکھیں">
              <svg class="svg-icon" viewBox="0 0 24 24"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
              <span>بولیں</span>
            </button>

            <button type="submit" class="btn-submit-inquiry" id="trainingSendBtn" disabled>
              <svg class="svg-icon" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              <span>فتویٰ حاصل کریں</span>
            </button>
          </div>
        </div>
      </form>
    </section>

    <!-- ==================== PAGE 3: COMPREHENSIVE ISLAMIC & RESEARCH SUITE ==================== -->
    <section id="pageIslamicSuite" class="page-panel" aria-labelledby="tabSuiteBtn">
      <div class="suite-hero">
        <div>
          <h2>جامع اسلامی و تحقیقی مرکز — All-in-One Shariah &amp; Ibadat Suite</h2>
          <p>اوقاتِ نماز و قبلہ، 40 ربّنا قرآنی دعائیں، احادیث و ملفوظاتِ اعلیٰ حضرت، ہجری کیلنڈر، زکوٰۃ و میراث و قربانی کیلکولیٹرز، اسماءُ الحسنیٰ و اسماءُ النبی ﷺ، 62+ شرعی مسائل، علمی کوئز اور عبادات ٹریکر</p>
        </div>
        <button type="button" class="btn-zakat-gold" id="suiteZakatHeroBtn">
          <svg class="svg-icon" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          <span>زکوٰۃ کیلکولیٹر (علامہ طاہر مدنی)</span>
        </button>
      </div>

      <div class="suite-subtabs" role="tablist" id="suiteSubtabsBar">
        <button type="button" class="suite-subtab-btn active" data-suite="suitePrayerPanel">اوقاتِ نماز و قبلہ</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteQuranDuasPanel">40 ربّنا دعائیں و اذکار</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteHadithPanel">احادیث و ملفوظات</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteHijriCalPanel">ہجری کیلنڈر و ایام</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteCalculatorsPanel">فقہی کیلکولیٹرز</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteLibraryPanel">اسماءِ الٰہی، اسماءِ نبی ﷺ و لغت</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteTopicsPanel">شرعی انسائیکلوپیڈیا</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteQuizPanel">علمی کوئز (Quiz)</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteIbadatPanel">عبادات و ہفتہ وار ٹریکر</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteSeerahPanel">سیرتِ طیبہ ﷺ ٹائم لائن</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteTajweedPanel">قواعدِ تجوید و اوقاف</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteHajjPanel">رہنمائے حج و عمرہ</button>
        <button type="button" class="suite-subtab-btn" data-suite="suiteAhlesunnatLibPanel">اکابرِ اہلسنت و بک مارکس</button>
      </div>

      <!-- Suite Panel 1: Prayer Times & Qibla -->
      <div id="suitePrayerPanel" class="suite-panel active">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>اوقاتِ نماز (فقہِ حنفی)، سحر و افطار اور سمتِ قبلہ</span>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <span class="live-clock-pill" id="liveDigitalClock">--:--:--</span>
              <span class="hijri-badge" id="nextPrayerCountdownBadge">اگلی نماز کا حساب جاری ہے...</span>
            </div>
          </div>
          <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:210px;">
              <label class="form-label" for="prayerCitySelect">شہر منتخب کریں (یا GPS استعمال کریں)</label>
              <select id="prayerCitySelect" class="form-input">
                <option value="24.8607,67.0011,5,Karachi">کراچی، پاکستان (Karachi)</option>
                <option value="31.5204,74.3587,5,Lahore">لاہور، پاکستان (Lahore)</option>
                <option value="33.6844,73.0479,5,Islamabad">اسلام آباد / راولپنڈی (Islamabad)</option>
                <option value="30.1575,71.5249,5,Multan">ملتان، پاکستان (Multan)</option>
                <option value="31.4504,73.1350,5,Faisalabad">فیصل آباد، پاکستان (Faisalabad)</option>
                <option value="34.0151,71.5249,5,Peshawar">پشاور، پاکستان (Peshawar)</option>
                <option value="30.1798,66.9750,5,Quetta">کوئٹہ، پاکستان (Quetta)</option>
                <option value="21.4225,39.8262,3,Makkah">مکہ مکرمہ (Makkah al-Mukarramah)</option>
                <option value="24.4672,39.6111,3,Madinah">مدینہ منورہ (Madinah al-Munawwarah)</option>
                <option value="25.2048,55.2708,4,Dubai">دبئی، UAE (Dubai)</option>
                <option value="28.6139,77.2090,5.5,Delhi">دہلی، بھارت (Delhi)</option>
                <option value="19.0760,72.8777,5.5,Mumbai">ممبئی، بھارت (Mumbai)</option>
                <option value="51.5074,-0.1278,0,London">لندن، برطانیہ (London)</option>
                <option value="43.6532,-79.3832,-5,Toronto">ٹورنٹو، کینیڈا (Toronto)</option>
              </select>
            </div>
            <button type="button" class="btn-outline" id="detectGpsLocationBtn" style="min-height:40px;">موجودہ لوکیشن (GPS)</button>
          </div>

          <div class="suite-two-col" style="margin-top:14px;">
            <div>
              <div class="prayer-grid" id="prayerTimesGrid"></div>
            </div>
            <div class="qibla-compass-box">
              <div style="font-weight:700; color:var(--emerald-900); font-size:0.96rem;">سمتِ قبلہ و کعبۃ اللہ کا فاصلہ</div>
              <svg id="qiblaCompassSvg" width="150" height="150" viewBox="0 0 160 160" aria-label="Qibla Direction Compass">
                <circle cx="80" cy="80" r="72" fill="#023626" stroke="#C59633" stroke-width="3"/>
                <circle cx="80" cy="80" r="58" fill="none" stroke="rgba(229,204,139,0.28)" stroke-width="1.2" stroke-dasharray="4 4"/>
                <text x="80" y="22" text-anchor="middle" fill="#E5CC8B" font-size="11" font-weight="bold">N</text>
                <text x="80" y="146" text-anchor="middle" fill="#9EC8B8" font-size="10">S</text>
                <text x="142" y="84" text-anchor="middle" fill="#9EC8B8" font-size="10">E</text>
                <text x="18" y="84" text-anchor="middle" fill="#9EC8B8" font-size="10">W</text>
                <g id="qiblaNeedleGroup" transform="rotate(0 80 80)">
                  <polygon points="80,26 87,80 80,72 73,80" fill="#E5CC8B"/>
                  <polygon points="80,134 86,80 80,88 74,80" fill="#4E7A6B"/>
                  <circle cx="80" cy="80" r="6" fill="#C59633" stroke="#FFFFFF" stroke-width="1.5"/>
                </g>
              </svg>
              <div id="qiblaBearingText" style="font-weight:700; color:var(--emerald-900);"></div>
              <div id="qiblaDistanceText" style="font-size:0.82rem; color:var(--ink-500);"></div>
            </div>
          </div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title">
            <span>اوقاتِ مکروہہ و نوافل کا مستند حنفی رہنما (Makruh &amp; Nawafil Times)</span>
            <button type="button" class="btn-outline" id="askMakruhTimesBtn">مکروہ اوقات پر فتویٰ پوچھیں</button>
          </div>
          <div class="encyclo-grid" style="max-height:none;">
            <div class="encyclo-item" style="cursor:default;">
              <span class="cat-pill">ممنوع / مکروہِ تحریمی اوقات (3 اوقات)</span>
              <div style="font-size:0.84rem; color:var(--ink-700); line-height:1.75; margin-top:6px;">
                ① طلوعِ آفتاب سے 20 منٹ بعد تک (اشراق سے قبل) · ② نصف النہار شرعی / زوالِ کبریٰ کے وقت · ③ غروبِ آفتاب سے 20 منٹ قبل (سوائے اسی دن کی عصرِ ادا کے)۔ ان تین اوقات میں کوئی نماز یا سجدۂ تلاوت جائز نہیں۔
              </div>
            </div>
            <div class="encyclo-item" style="cursor:default;">
              <span class="cat-pill">فضیلت والے نوافل کے اوقات</span>
              <div style="font-size:0.84rem; color:var(--ink-700); line-height:1.75; margin-top:6px;">
                • <strong>اشراق (2-4 رکعت):</strong> طلوع کے 20 منٹ بعد · <strong>چاشت (2-12 رکعت):</strong> سورج بلند ہونے سے زوال سے قبل · <strong>اوابین (6 رکعت):</strong> مغرب کے بعد · <strong>تہجد (2-8 رکعت):</strong> رات کے آخری حصے میں۔
              </div>
            </div>
          </div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title">
            <span>حرمین شریفین و عالمی اسلامی مراکز کا براہِ راست وقت (World Clocks)</span>
            <span class="hijri-badge">Live · 10 Cities</span>
          </div>
          <div class="world-clock-grid" id="worldClocksGrid"></div>
        </div>
      </div>

      <!-- Suite Panel 2: 40 Rabbana Quranic Duas & Sunnah Azkar -->
      <div id="suiteQuranDuasPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>40 ربّنا قرآنی دعائیں و مسنون اذکار (آڈیو، ترجمہ کنز الایمان اور تسبیح لنک کے ساتھ)</span>
            <input type="text" id="quranDuasSearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="دعا، سورۃ یا مفہوم تلاش کریں..." />
          </div>
          <div class="topic-chips-strip" id="quranDuasCatFilters" style="margin-bottom:12px;"></div>
          <div class="dua-grid" id="quranDuasGrid"></div>
        </div>
      </div>

      <!-- Suite Panel 3: Selected Ahadees & Malfuzat-e-Ala Hazrat -->
      <div id="suiteHadithPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>منتخب احادیثِ مبارکہ، ملفوظاتِ اعلیٰ حضرت اور جواہرِ بہارِ شریعت</span>
            <input type="text" id="hadithSearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="حدیث، موضوع یا کتاب تلاش کریں..." />
          </div>
          <div class="topic-chips-strip" id="hadithCatFilters" style="margin-bottom:12px;"></div>
          <div class="hadith-grid" id="hadithLibraryGrid"></div>
        </div>
      </div>

      <!-- Suite Panel 4: Hijri Calendar, Converter & Islamic Dates -->
      <div id="suiteHijriCalPanel" class="suite-panel">
        <div class="suite-two-col">
          <div class="suite-card">
            <div class="hijri-cal-header">
              <div>
                <div class="suite-card-title" style="margin-bottom:2px;" id="hijriCalMonthTitle">ہجری و عیسوی تقویم</div>
                <div style="font-size:0.78rem; color:var(--ink-500);">سنہری کنارہ = ایامِ بیض (13، 14، 15) · سبز حاشیہ = جمعۃ المبارک</div>
              </div>
              <div style="display:flex; gap:6px; align-items:center;">
                <button type="button" class="btn-outline" id="hijriCalPrevBtn" style="min-height:36px; padding:4px 10px;">◀ پچھلا</button>
                <button type="button" class="btn-outline" id="hijriCalTodayBtn" style="min-height:36px; padding:4px 10px;">آج</button>
                <button type="button" class="btn-outline" id="hijriCalNextBtn" style="min-height:36px; padding:4px 10px;">اگلا ▶</button>
              </div>
            </div>
            <div class="hijri-cal-grid" id="hijriCalGrid"></div>
          </div>

          <div class="suite-card">
            <div class="suite-card-title"><span>عیسوی سے ہجری تاریخ کنورٹر و اہم اسلامی ایام</span></div>
            <div class="form-group">
              <label class="form-label" for="gregToHijriInput">کوئی بھی عیسوی تاریخ منتخب کریں (پیدائش، نکاح یا اہم تاریخ)</label>
              <input type="date" id="gregToHijriInput" class="form-input" style="direction:ltr;" />
            </div>
            <div class="calc-result-box" id="gregToHijriResult" style="margin-bottom:14px;"></div>

            <div class="form-label" style="margin-bottom:8px;">بارہ مہینوں کے اہم اسلامی ایام و فضائل (1 کلک میں شرعی تحقیق):</div>
            <div class="encyclo-grid" id="islamicDatesList" style="grid-template-columns:1fr; max-height:290px;"></div>
          </div>
        </div>
      </div>

      <!-- Suite Panel 5: Calculators (Zakat External + Inheritance + Mehr + Weights + Qurbani/Aqiqah) -->
      <div id="suiteCalculatorsPanel" class="suite-panel">
        <div class="suite-card" style="border-top-color:var(--gold-500); background:var(--gold-50);">
          <div class="suite-card-title">
            <span>زکوٰۃ کیلکولیٹر — علامہ طاہر مدنی آفیشل ویب سائٹ (خودکار نیو ٹیب)</span>
            <button type="button" class="btn-zakat-gold" id="suiteZakatCardBtn">زکوٰۃ کیلکولیٹر کھولیں (tahirmadani.com)</button>
          </div>
          <p style="font-size:0.86rem; color:var(--ink-700);">
            اوپر بٹن پر کلک کرتے ہی علامہ طاہر مدنی کی مستند زکوٰۃ کیلکولیٹر ویب سائٹ <strong>tahirmadani.com</strong> خودکار طریقے سے نئی ٹیب میں کھل جائے گی۔
          </p>
        </div>

        <div class="suite-two-col">
          <div class="suite-card">
            <div class="suite-card-title"><span>وراثت (تقسیمِ ترکہ) کیلکولیٹر — فقہِ حنفی</span></div>
            <div class="calc-grid">
              <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label" for="mirasEstate">میت کا کل قابلِ تقسیم ترکہ (قرض و تجہیز منہا کر کے)</label>
                <input type="number" id="mirasEstate" class="form-input" min="0" value="1200000" />
              </div>
              <div class="form-group">
                <label class="form-label" for="mirasSpouse">زوجہ / شوہر</label>
                <select id="mirasSpouse" class="form-input">
                  <option value="none">کوئی نہیں</option>
                  <option value="wife" selected>1 بیوی (Wife)</option>
                  <option value="husband">شوہر (Husband)</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="mirasFather">والد (Father)</label>
                <select id="mirasFather" class="form-input">
                  <option value="0">حیات نہیں</option>
                  <option value="1">زندہ ہیں</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="mirasMother">والدہ (Mother)</label>
                <select id="mirasMother" class="form-input">
                  <option value="0">حیات نہیں</option>
                  <option value="1">زندہ ہیں</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="mirasSons">بیٹے (Sons)</label>
                <input type="number" id="mirasSons" class="form-input" min="0" value="2" />
              </div>
              <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label" for="mirasDaughters">بیٹیاں (Daughters)</label>
                <input type="number" id="mirasDaughters" class="form-input" min="0" value="1" />
              </div>
            </div>
            <div class="calc-result-box" id="mirasResultBox"></div>
            <div class="modal-footer-btns">
              <button type="button" class="btn-submit-inquiry" id="askMirasFatwaBtn" style="min-height:40px; padding:0 16px;">دارالافتاء سے حتمی فتویٰ لیں</button>
            </div>
          </div>

          <div class="suite-card">
            <div class="suite-card-title"><span>مہرِ فاطمی، کم از کم مہر اور شرعی اوزان کنورٹر</span></div>
            <div class="form-group">
              <label class="form-label" for="mehrSilverRate">چاندی کی قیمت فی گرام (نصابِ مہر کے لیے)</label>
              <input type="number" id="mehrSilverRate" class="form-input" min="0" value="280" />
            </div>
            <div class="calc-result-box" id="mehrResultBox" style="margin-bottom:14px;"></div>

            <div class="calc-grid">
              <div class="form-group">
                <label class="form-label" for="weightConvValue">مقدار درج کریں</label>
                <input type="number" id="weightConvValue" class="form-input" min="0" step="0.01" value="7.5" />
              </div>
              <div class="form-group">
                <label class="form-label" for="weightConvUnit">شرعی اکائی</label>
                <select id="weightConvUnit" class="form-input">
                  <option value="tola" selected>تولہ (11.664g)</option>
                  <option value="gram">گرام (Grams)</option>
                  <option value="dirham">شرعی درہم (3.0618g)</option>
                  <option value="mithqal">مثقال (4.374g)</option>
                  <option value="saa">صاعِ حنفی (4096g)</option>
                </select>
              </div>
            </div>
            <div class="calc-result-box" id="weightConvResultBox"></div>
          </div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title"><span>قربانی وجوبِ نصاب و عقیقہ حصص کیلکولیٹر (فقہِ حنفی)</span></div>
          <div class="calc-grid">
            <div class="form-group">
              <label class="form-label" for="qurbaniExtraWealth">ضرورت سے زائد مالیت (سونا، چاندی، نقدی، اضافی مکان/پلاٹ)</label>
              <input type="number" id="qurbaniExtraWealth" class="form-input" min="0" value="250000" />
            </div>
            <div class="form-group">
              <label class="form-label" for="qurbaniSilverRate">ساڑھے باون تولہ چاندی (612.36g) نصاب قیمت فی گرام</label>
              <input type="number" id="qurbaniSilverRate" class="form-input" min="0" value="280" />
            </div>
            <div class="form-group">
              <label class="form-label" for="qurbaniAnimalPrice">بڑے جانور (گائے/اونٹ) کی کل قیمت مع اخراجات</label>
              <input type="number" id="qurbaniAnimalPrice" class="form-input" min="0" value="210000" />
            </div>
            <div class="form-group">
              <label class="form-label" for="aqiqahChildGender">عقیقہ کا حساب (بچہ / بچی)</label>
              <select id="aqiqahChildGender" class="form-input">
                <option value="boy">لڑکا (2 بکرے یا بڑے جانور کے 2 حصے)</option>
                <option value="girl">لڑکی (1 بکرا یا بڑے جانور کا 1 حصہ)</option>
              </select>
            </div>
          </div>
          <div class="calc-result-box" id="qurbaniResultBox"></div>
          <div class="modal-footer-btns">
            <button type="button" class="btn-submit-inquiry" id="askQurbaniFatwaBtn" style="min-height:40px; padding:0 16px;">قربانی و عقیقہ پر مکمل شرعی فتویٰ لیں</button>
          </div>
        </div>

        <div class="suite-two-col">
          <div class="suite-card">
            <div class="suite-card-title"><span>عشر (زرعی پیداوار) کیلکولیٹر — فقہِ حنفی</span></div>
            <div class="calc-grid">
              <div class="form-group">
                <label class="form-label" for="ushrCropValue">فصل / پیداوار کی کل مالیت (یا وزن کلوگرام)</label>
                <input type="number" id="ushrCropValue" class="form-input" min="0" value="500000" />
              </div>
              <div class="form-group">
                <label class="form-label" for="ushrIrrigationType">آبپاشی کا طریقہ</label>
                <select id="ushrIrrigationType" class="form-input">
                  <option value="0.10" selected>بارانی / نہری قدرتی پانی (عشر 10%)</option>
                  <option value="0.05">ٹیوب ویل / خریدا ہوا پانی (نصف عشر 5%)</option>
                </select>
              </div>
            </div>
            <div class="calc-result-box" id="ushrResultBox"></div>
            <div class="modal-footer-btns">
              <button type="button" class="btn-outline" id="askUshrFatwaBtn">عشر کے شرعی مسائل پوچھیں</button>
            </div>
          </div>

          <div class="suite-card">
            <div class="suite-card-title"><span>قضائے عمری و روزہ فدیہ / کفارہ کیلکولیٹر</span></div>
            <div class="calc-grid">
              <div class="form-group">
                <label class="form-label" for="qazaYearsInput">فوت شدہ نمازوں کے سال</label>
                <input type="number" id="qazaYearsInput" class="form-input" min="0" step="0.5" value="2" />
              </div>
              <div class="form-group">
                <label class="form-label" for="fidyahWheatRate">گندم کی قیمت فی کلو (فدیہ فی روزہ ~2 کلو)</label>
                <input type="number" id="fidyahWheatRate" class="form-input" min="0" value="150" />
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label class="form-label" for="fidyahMissedFasts">فوت شدہ روزوں کی تعداد (شیخِ فانی / فدیہ کے لیے)</label>
                <input type="number" id="fidyahMissedFasts" class="form-input" min="0" value="30" />
              </div>
            </div>
            <div class="calc-result-box" id="qazaFidyahResultBox"></div>
            <div class="modal-footer-btns">
              <button type="button" class="btn-outline" id="askQazaFatwaBtn">قضائے عمری ادا کرنے کا طریقہ پوچھیں</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Suite Panel 6: 99 Names of Allah, Asma-un-Nabi & Fiqh Glossary -->
      <div id="suiteLibraryPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>اسماءُ الحسنیٰ — اللہ تعالیٰ کے 99 مبارک نام مع اردو مفہوم و آڈیو</span>
            <input type="text" id="asmaSearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="نام یا مفہوم تلاش کریں..." />
          </div>
          <div class="asma-grid" id="asmaHusnaGrid"></div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title">
            <span>اسماءُ النبی ﷺ — حضورِ اکرم ﷺ کے 36 صفاتی مبارک اسماء مع درود و مفہوم</span>
            <input type="text" id="asmaNabiSearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="اسمِ گرامی تلاش کریں..." />
          </div>
          <div class="asma-grid" id="asmaNabiGrid"></div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title">
            <span>مستند فقہی اصطلاحات لغت — 28+ اصطلاحات (Hanafi Fiqh Glossary)</span>
            <input type="text" id="glossarySearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="اصطلاح تلاش کریں (فرض، واجب، مکروہ...)..." />
          </div>
          <div class="encyclo-grid" id="fiqhGlossaryGrid"></div>
        </div>
      </div>

      <!-- Suite Panel 7: Categorized Shariah Encyclopedia -->
      <div id="suiteTopicsPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>شرعی مسائل انسائیکلوپیڈیا — 62+ مستند سوالات (1 کلک میں فتویٰ حاصل کریں)</span>
            <input type="text" id="encycloSearchInput" class="form-input" style="max-width:260px; direction:rtl;" placeholder="مسئلہ تلاش کریں (نماز، زکوٰۃ، کاروبار...)..." />
          </div>
          <div class="topic-chips-strip" id="encycloCatFilters" style="margin-bottom:12px;"></div>
          <div class="encyclo-grid" id="encycloTopicsGrid"></div>
        </div>
      </div>

      <!-- Suite Panel 8: Interactive Shariah & Fiqh Quiz -->
      <div id="suiteQuizPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>دارالافتاء علمی و فقہی کوئز (Interactive Hanafi Fiqh &amp; Seerah Quiz)</span>
            <span class="hijri-badge" id="quizScoreBadge">اسکور: 0 · بہترین ریکارڈ: 0</span>
          </div>
          <div class="quiz-progress-track"><div class="quiz-progress-fill" id="quizProgressFill"></div></div>
          <div id="quizQuestionMeta" style="font-size:0.8rem; color:var(--gold-600); font-weight:700; margin-bottom:4px;"></div>
          <div id="quizQuestionText" style="font-size:1.05rem; font-weight:700; color:var(--emerald-900); line-height:1.8;"></div>
          <div class="quiz-options-grid" id="quizOptionsGrid"></div>
          <div class="calc-result-box" id="quizExplanationBox" style="display:none; margin-top:8px;"></div>
          <div class="modal-footer-btns" style="margin-top:12px; justify-content:space-between;">
            <button type="button" class="btn-outline" id="quizAskAiBtn" style="display:none;">اس مسئلے کے دلائل AI سے جانیں</button>
            <div style="display:flex; gap:8px;">
              <button type="button" class="btn-outline" id="quizRestartBtn">دوبارہ شروع کریں</button>
              <button type="button" class="btn-submit-inquiry" id="quizNextBtn" style="min-height:40px; padding:0 18px; display:none;">اگلا سوال ←</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Suite Panel 9: Daily Ibadat & Azkar Streak Tracker -->
      <div id="suiteIbadatPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>روزانہ عبادات، نوافل اور ہفتہ وار محاسبہ ٹریکر (Daily &amp; Weekly Ibadat Tracker)</span>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
              <span class="hijri-badge" id="ibadatStreakBadge">محفوظ ایام: 0 دن · آج: 0%</span>
              <button type="button" class="btn-outline" id="copyIbadatReportBtn" style="min-height:36px;">آج کی رپورٹ کاپی کریں</button>
            </div>
          </div>
          <div class="weekly-strip" id="ibadatWeeklyStrip"></div>
          <p style="font-size:0.86rem; color:var(--ink-700); margin-bottom:12px;">
            اپنی روزانہ کی فرض نمازوں، تلاوتِ قرآن، درودِ پاک اور اذکار کا محاسبہ فرمائیں۔ ہر دن کی پیشرفت خودکار محفوظ ہوتی ہے۔
          </p>
          <div class="ibadat-list" id="ibadatChecklist"></div>
        </div>
      </div>

      <!-- Suite Panel 10: Seerah Timeline -->
      <div id="suiteSeerahPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>سیرتِ مصطفیٰ ﷺ — ولادتِ باسعادت تا وصالِ ظاہری مستند ٹائم لائن</span>
            <span class="hijri-badge">12 Key Epochs · Interactive</span>
          </div>
          <p style="font-size:0.86rem; color:var(--ink-700); margin-bottom:14px;">
            سرورِ کائنات حضرت محمد مصطفیٰ ﷺ کی حیاتِ طیبہ کے 12 عظیم مراحل۔ کسی بھی مرحلے پر «دارالافتاء AI سے تفصیلی بیان پوچھیں» پر کلک کریں۔
          </p>
          <div class="seerah-timeline" id="seerahTimelineBox"></div>
        </div>
      </div>

      <!-- Suite Panel 11: Tajweed & Waqf Signs -->
      <div id="suiteTajweedPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>قواعدِ تجوید، مخارج اور قرآنی رموزِ اوقاف کا مستند رہنما</span>
            <button type="button" class="btn-outline" id="askTajweedRulesBtn">تجوید و غلط تلاوت کے احکام پوچھیں</button>
          </div>
          <div class="encyclo-grid" id="tajweedRulesGrid" style="max-height:none;"></div>
        </div>
      </div>

      <!-- Suite Panel 12: Hajj & Umrah Step-by-Step Guide -->
      <div id="suiteHajjPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>رہنمائے حج، عمرہ اور حاضریِ مدینہ منورہ (مسنون تلبیہ مع آڈیو)</span>
            <button type="button" class="btn-outline" id="askHajjFatwaBtn">حج و عمرہ کے مسائل پوچھیں</button>
          </div>
          <div class="masnoon-dua-card" style="margin-bottom:14px; border-right:4px solid var(--gold-500);">
            <div class="masnoon-dua-title">تلبیہِ حج و عمرہ (احرام کی صدا)</div>
            <div class="masnoon-dua-ar">لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ، لَبَّيْكَ لَا شَرِيكَ لَكَ لَبَّيْكَ، إِنَّ الْحَمْدَ وَالنِّعْمَةَ لَكَ وَالْمُلْكَ، لَا شَرِيكَ لَكَ</div>
            <div class="masnoon-dua-ur">حاضر ہوں اے اللہ میں حاضر ہوں، تیرا کوئی شریک نہیں میں حاضر ہوں، بیشک سب تعریفیں اور نعمتیں تیرے ہی لیے ہیں اور بادشاہی تیری ہی ہے، تیرا کوئی شریک نہیں۔</div>
            <div class="bookmark-actions">
              <button type="button" class="btn-doc-action" id="listenTalbiyahBtn">تلبیہ سنیں</button>
              <button type="button" class="btn-doc-action" id="copyTalbiyahBtn">کاپی کریں</button>
            </div>
          </div>
          <div class="encyclo-grid" id="hajjStepsGrid" style="max-height:none;"></div>
        </div>
      </div>

      <!-- Suite Panel 13: Ahlesunnat Scholars, Official Portals & Saved Script Bookmarks -->
      <div id="suiteAhlesunnatLibPanel" class="suite-panel">
        <div class="suite-card">
          <div class="suite-card-title">
            <span>محفوظ کردہ قرآنی آیات و احادیثِ مبارکہ کے بک مارکس (Saved Library Bookmarks)</span>
            <button type="button" class="btn-outline" id="clearLibBookmarksBtn">تمام بک مارکس صاف کریں</button>
          </div>
          <div id="savedLibBookmarksList" class="live-hadith-feed"></div>
        </div>

        <div class="suite-card">
          <div class="suite-card-title">
            <span>اکابرِ اہلسنت وجماعت و مستند کتبِ فقہ و تفسیر</span>
            <span class="hijri-badge">آفیشل پورٹلز و تعارف</span>
          </div>
          <div class="encyclo-grid" id="scholarsLibraryGrid" style="max-height:none;"></div>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE 3: LIVE QURAN-E-MAJEED & ALL MUFASSIREEN TAFASIR ==================== -->
    <section id="pageQuranTafsir" class="page-panel" aria-labelledby="tabQuranBtn">
      <div class="suite-hero">
        <div class="suite-hero-copy">
          <h2>قرآنِ مجید، ترجمہ کنزُ الایمان اور تمام مفسرینِ کرام کی تفاسیر (آن لائن لائبریری)</h2>
          <p>
            مکمل 114 سورتیں، اعلیٰ حضرت امام احمد رضا خان رحمۃ اللہ علیہ کا مستند ترجمہ «کنزُ الایمان»، عالمی قراء کرام کی آڈیو تلاوت اور 123 سے زائد مفسرینِ کرام (ابنِ کثیر، قرطبی، طبری، بغوی، جلالین، تنویر المقباس، الوسیط، بیان القرآن و دیگر) کی مستند تفاسیر براہِ راست آن لائن پڑھیں۔
          </p>
        </div>
        <div class="suite-hero-badges">
          <a class="btn-header gold" href="https://www.dawateislami.net/quran/" target="_blank" rel="noopener noreferrer" style="text-decoration:none;">صراط الجنان و خزائن العرفان</a>
          <button type="button" class="btn-header" id="quranShowBookmarksOnlyBtn">محفوظ آیات (Bookmarks: <span id="quranBookmarkCount">0</span>)</button>
        </div>
      </div>

      <div class="suite-card">
        <div class="lib-controls-grid">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="quranSurahSelect">سورت منتخب کریں (All 114 Surahs)</label>
            <select id="quranSurahSelect" class="form-input">
              <option value="1">1. الفاتحہ (Al-Faatiha)</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="quranTranslationSelect">مستند ترجمہ قرآن</label>
            <select id="quranTranslationSelect" class="form-input">
              <option value="ur.kanzuliman" selected>کنز الایمان — امام احمد رضا خان ؒ</option>
              <option value="ur.jalandhry">اردو ترجمہ — فتح محمد جالندھری</option>
              <option value="ur.ahmedali">اردو ترجمہ — سید احمد علی</option>
              <option value="ur.junagarhi">اردو ترجمہ — مولانا جوناگڑھی</option>
              <option value="en.sahih">English Translation (Saheeh)</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="quranTafsirSelect">مفسر و کتابِ تفسیر (All Mufassireen)</label>
            <select id="quranTafsirSelect" class="form-input">
              <optgroup label="مستند اردو تفاسیر">
                <option value="ur-tafseer-ibn-e-kaseer" selected>تفسیر ابنِ کثیر (اردو — مستند نسخہ)</option>
                <option value="ur-tafsir-bayan-ul-quran">تفسیر بیان القرآن (اردو)</option>
              </optgroup>
              <optgroup label="مستند عربی امہات التفاسیر (کلاسیکی مفسرین)">
                <option value="ar-tafsir-ibn-kathir">تفسیر القرآن العظیم — امام ابنِ کثیر ؒ</option>
                <option value="ar-tafseer-al-qurtubi">الجامع لأحکام القرآن — امام قرطبی ؒ</option>
                <option value="ar-tafsir-al-tabari">جامع البیان — امام ابنِ جریر طبری ؒ</option>
                <option value="ar-tafsir-al-baghawi">معالم التنزیل — امام بغوی ؒ</option>
                <option value="ar-tafseer-al-saddi">تیسیر الکریم الرحمن — شیخ سعدی</option>
                <option value="ar-tafsir-al-wasit">التفسیر الوسیط — طنطاوی</option>
                <option value="ar-tafseer-tanwir-al-miqbas">تنویر المقباس من تفسیر ابن عباس ؓ</option>
                <option value="ar-tafsir-muyassar">التفسیر المیسر</option>
              </optgroup>
              <optgroup label="English Classical Tafasir">
                <option value="en-tafisr-ibn-kathir">Tafsir Ibn Kathir (English)</option>
                <option value="en-al-jalalayn">Tafsir al-Jalalayn (English)</option>
              </optgroup>
              <optgroup label="مزید تمام عالمی مفسرین (خودکار لوڈ)" id="quranTafsirDynamicGroup"></optgroup>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="quranReciterSelect">قاری و اندازِ تلاوت (Audio Qari)</label>
            <select id="quranReciterSelect" class="form-input">
              <option value="ar.alafasy" selected>مشاري راشد العفاسی (Al-Afasy)</option>
              <option value="ar.abdulbasitmurattal">عبدالباسط عبدالصمد (مرتل)</option>
              <option value="ar.husary">محمود خلیل الحصری (Al-Husary)</option>
              <option value="ar.minshawi">محمد صدیق المنشاوی (Al-Minshawi)</option>
            </select>
          </div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top:12px;">
          <input type="text" id="quranAyahSearchInput" class="form-input" style="flex:1; min-width:200px; direction:rtl;" placeholder="سورت کے اندر آیت نمبر یا لفظ تلاش کریں..." />
          <input type="number" id="quranAyahJumpInput" class="form-input" style="max-width:140px; direction:ltr;" min="1" placeholder="آیت #" />
          <button type="button" class="btn-outline" id="quranAyahJumpBtn">آیت پر جائیں</button>
          <button type="button" class="btn-submit-inquiry" id="quranAskSurahAiBtn" style="min-height:42px; padding:0 16px;">اس سورت کا خلاصہ و تفاسیرِ اہلسنت (AI)</button>
        </div>

        <div class="audio-bar-sticky" style="margin-top:12px;">
          <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <strong id="quranSurahHeaderBadge">سورۃ الفاتحہ · 7 آیات</strong>
            <span id="quranAudioStatusLabel" style="font-size:0.8rem; color:var(--gold-300);">تلاوت کے لیے کسی بھی آیت یا «مکمل سورت سنیں» پر کلک کریں</span>
          </div>
          <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <button type="button" class="btn-header gold" id="quranPlayAllBtn" style="min-height:36px;">▶ مکمل سورت سنیں</button>
            <button type="button" class="btn-header" id="quranStopAudioBtn" style="min-height:36px;">⏹ روکیں</button>
          </div>
        </div>
      </div>

      <div id="quranAyahFeed" class="ayah-feed"></div>
    </section>

    <!-- ==================== PAGE 4: LIVE AUTHENTIC HADITH COLLECTIONS LIBRARY ==================== -->
    <section id="pageHadithBooks" class="page-panel" aria-labelledby="tabHadithBtn">
      <div class="suite-hero">
        <div class="suite-hero-copy">
          <h2>کتبِ احادیثِ مبارکہ کی آن لائن لائبریری — صحاحِ ستہ و امہات الکتب</h2>
          <p>
            صحیح البخاری، صحیح مسلم، سنن ابی داؤد، جامع الترمذی، سنن النسائی، سنن ابن ماجہ، مؤطا امام مالک، اربعینِ نووی، احادیثِ قدسیہ اور دیگر مستند کتبِ حدیث مکمل ابواب، عربی متن، اردو/انگریزی ترجمہ اور اسنادی درجات کے ساتھ براہِ راست آن لائن مطالعہ فرمائیں۔
          </p>
        </div>
        <div class="suite-hero-badges">
          <span class="suite-pill">100% Authentic Verified Editions</span>
          <button type="button" class="btn-header gold" id="hadithShowBookmarksBtn">محفوظ احادیث (Bookmarks: <span id="hadithBookmarkCount">0</span>)</button>
        </div>
      </div>

      <div class="suite-card">
        <div class="suite-card-title">
          <span>مستند کتبِ احادیث منتخب کریں (Select Authentic Hadith Collection)</span>
          <span class="hijri-badge" id="hadithEditionMetaBadge">لوڈ ہو رہا ہے...</span>
        </div>
        <div class="hadith-shelf" id="hadithBookShelf"></div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-top:14px; padding-top:12px; border-top:1px solid var(--border-soft);">
          <div class="form-group" style="margin-bottom:0; min-width:170px;">
            <label class="form-label" for="hadithLangModeSelect">زبانِ مطالعہ</label>
            <select id="hadithLangModeSelect" class="form-input">
              <option value="ar_ur" selected>عربی متن + اردو ترجمہ</option>
              <option value="ar_ur_en">عربی + اردو + انگریزی</option>
              <option value="ar_only">صرف عربی متن</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0; width:150px;">
            <label class="form-label" for="hadithExactNumInput">حدیث نمبر تلاش</label>
            <input type="number" id="hadithExactNumInput" class="form-input" min="1" placeholder="مثلاً: 1 یا 52" style="direction:ltr;" />
          </div>
          <button type="button" class="btn-submit-inquiry" id="hadithFetchNumBtn" style="min-height:42px; padding:0 16px;">حدیث نمبر کھولیں</button>
          <div class="form-group" style="margin-bottom:0; flex:1; min-width:210px;">
            <label class="form-label" for="hadithChapterFilterInput">موجودہ باب میں تلاش کریں</label>
            <input type="text" id="hadithChapterFilterInput" class="form-input" style="direction:rtl;" placeholder="عربی یا اردو لفظ لکھیں (مثلاً: نیت، وضو، نماز)..." />
          </div>
        </div>
      </div>

      <div class="hadith-layout-split">
        <aside class="chapter-sidebar" aria-label="Hadith Book Chapters">
          <div style="font-weight:700; color:var(--emerald-900); margin-bottom:8px; font-size:0.9rem;">ابوابِ کتاب (Chapters / Abwab)</div>
          <input type="text" id="hadithAbwabSearchInput" class="form-input" style="margin-bottom:9px; min-height:36px; font-size:0.8rem;" placeholder="باب تلاش کریں..." />
          <div id="hadithChaptersList"></div>
        </aside>

        <div>
          <div class="suite-card" style="padding:12px 16px; margin-bottom:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
              <strong id="hadithCurrentChapterTitle" style="color:var(--emerald-900);">کتاب منتخب فرمائیں</strong>
              <span id="hadithLoadedCountBadge" class="hijri-badge">0 احادیث</span>
            </div>
          </div>
          <div id="liveHadithFeed" class="live-hadith-feed"></div>
        </div>
      </div>
    </section>

  </main>

  <div class="modal-backdrop" id="guideModal" role="dialog" aria-modal="true" aria-labelledby="guideModalTitle">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="guideModalTitle">پلیٹ فارم استعمال کرنے کا طریقہ — How to Use Guide</h3>
        <button type="button" class="modal-close-btn" data-close="guideModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <div class="video-tutorial-box" id="videoTutorialBox">
          <div class="video-thumbnail-overlay" id="videoOverlay">
            <div class="play-circle-btn" aria-hidden="true">
              <svg class="svg-icon" style="width:24px; height:24px; fill:currentColor;" viewBox="0 0 24 24"><polygon points="6 3 20 12 6 21 6 3"/></svg>
            </div>
            <div style="font-size:1.05rem; font-weight:700; margin-bottom:4px;">
              ویڈیو ٹیوٹوریل: دارالافتاء اہلسنت ایمرجنسی پلیٹ فارم کا مکمل طریقۂ استعمال
            </div>
            <div class="en" style="font-size:0.78rem; color:#EAD79C;">
              Built-in HD Walkthrough MP4 Video (Click to Play Now)
            </div>
            <div class="en" id="videoPlaceholderNote" style="font-size:0.7rem; color:#BFE0D2; margin-top:8px;">
              Ready Offline &amp; Online · 27s Guided Walkthrough (tutorial_walkthrough.mp4)
            </div>
          </div>
          <video
            id="tutorialVideoPlayer"
            class="video-tutorial-frame"
            controls
            playsinline
            preload="metadata"
          >
            <source src="tutorial_walkthrough.mp4" type="video/mp4" />
          </video>
        </div>

        <div class="video-chapter-bar">
          <div class="video-chapter-pills" id="videoChapterPills">
            <button type="button" class="video-chapter-btn" data-seek="0">1. تعارف (0s)</button>
            <button type="button" class="video-chapter-btn" data-seek="4.4">2. سوال، آواز و تصویر</button>
            <button type="button" class="video-chapter-btn" data-seek="8.8">3. موضوعات و تفصیل</button>
            <button type="button" class="video-chapter-btn" data-seek="13.2">4. آڈیو و فتویٰ کارڈ</button>
            <button type="button" class="video-chapter-btn" data-seek="17.6">5. شرعی ٹولز و تسبیح</button>
            <button type="button" class="video-chapter-btn" data-seek="22.0">6. تربیتی موڈ و بیک اپ</button>
          </div>
          <button type="button" class="btn-outline" id="shareTutorialVideoBtn" style="min-height:34px; font-size:0.76rem;">
            MP4 ویڈیو شیئر / ڈاؤن لوڈ
          </button>
        </div>

        <div class="guide-grid">
          <div class="guide-card">
            <h4>اردو ہدایات (استعمال کا طریقہ)</h4>
            <ol>
              <li><strong>خودکار API کنکشن:</strong> اگر <code>OPENROUTER_API_KEY</code> AI Studio Secrets میں سیٹ ہو تو ہر صارف کے لیے API خودکار منسلک رہتی ہے (ورنہ <strong>API Settings</strong> میں ایک بار محفوظ کریں)۔</li>
              <li><strong>تصویر یا دستاویز کی تحقیق:</strong> سوال کے خانے کے ساتھ موجود <strong>تصویر اپلوڈ</strong> بٹن سے کسی کتاب، فتویٰ، رسید یا تحریر کی تصویر بھیج کر شرعی رہنمائی حاصل کریں۔</li>
              <li><strong>ایمرجنسی فتویٰ ڈیسک و ٹولز:</strong> یہاں براہِ راست اردو، رومن اردو یا انگریزی میں سوال پوچھیں، یا <strong>شرعی ٹولز</strong> میں زکوٰۃ، قصر، فطرانہ اور ڈیجیٹل تسبیح استعمال کریں۔</li>
              <li><strong>تربیتی و مقفل موڈ:</strong> پہلے <strong>مرحلہ 1 سے مرحلہ 9</strong> تک اصول بھیجیں؛ تصدیق کے بعد سوال کا خانہ خود کھل جائے گا۔</li>
              <li><strong>آڈیو، کارڈ و شیئر:</strong> ہر فتویٰ کے نیچے اردو/انگریزی آڈیو سننے، امیج کارڈ بنانے، کاپی، پرنٹ اور واٹس ایپ پر شیئر کرنے کے بٹن موجود ہیں۔</li>
            </ol>
          </div>

          <div class="guide-card en">
            <h4>English Instructions (Step-by-Step Guide)</h4>
            <ol>
              <li><strong>Automatic API Bridge:</strong> When <code>OPENROUTER_API_KEY</code> is configured in AI Studio Secrets, every user gets instant auto-connection without entering any key manually.</li>
              <li><strong>Photo &amp; Document Analysis:</strong> Use <strong>Upload Photo</strong> (or drag/paste an image) to read text from books, screenshots, receipts, or contracts and get a Shariah ruling.</li>
              <li><strong>Open Desk &amp; Shariah Tools:</strong> Ask directly in Urdu, Roman Urdu, or English, or open <strong>Shariah Tools</strong> for Zakat, Qasr, Fitrana, and Digital Tasbih.</li>
              <li><strong>Locked Training Mode:</strong> Send <strong>Steps 1 through 9</strong> sequentially. Once confirmed, the composer unlocks automatically.</li>
              <li><strong>Audio, Cards &amp; Sharing:</strong> Listen in Urdu/English, generate official PNG Fatwa cards, bookmark, print, or share on WhatsApp. Verify critical rulings at <strong>daruliftaahlesunnat.net</strong>.</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="settingsModal" role="dialog" aria-modal="true" aria-labelledby="settingsModalTitle">
    <div class="modal-dialog modal-sm">
      <div class="modal-header">
        <h3 id="settingsModalTitle">سیٹنگز / OpenRouter API Key</h3>
        <button type="button" class="modal-close-btn" data-close="settingsModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <form id="settingsForm">
          <div class="form-group">
            <label class="form-label" for="apiKeyInput">
              OpenRouter API Key <span class="en">(sk-or-v1-...)</span>
            </label>
            <div style="display:flex; gap:8px; align-items:center;">
              <input type="password" id="apiKeyInput" class="form-input" placeholder="sk-or-v1-..." autocomplete="off" style="flex:1;" />
              <button type="button" class="btn-outline" id="toggleApiKeyVisibilityBtn" style="white-space:nowrap; min-height:38px;">دکھائیں</button>
            </div>
            <p id="secretSourceNote" style="font-size:0.8rem; color:var(--ink-500); margin-top:6px;">
              یہ کلید محفوظ طریقے سے <code>localStorage</code> میں محفوظ رہتی ہے اور Android میں براہِ راست OkHttp کے ذریعے OpenRouter API سے رابطہ کرتی ہے۔ AI Studio Secrets میں <code>OPENROUTER_API_KEY</code> بھی سیٹ کیا جا سکتا ہے۔
            </p>
          </div>
          <div class="form-group">
            <label class="form-label" for="modelPresetSelect">
              فوری ماڈل منتخب کریں <span class="en">(Recommended Models)</span>
            </label>
            <select id="modelPresetSelect" class="form-input" style="margin-bottom:8px;">
              <option value="google/gemini-2.5-flash">google/gemini-2.5-flash (Default · Vision + Fast)</option>
              <option value="google/gemini-2.0-flash-001">google/gemini-2.0-flash-001 (Vision + Reliable)</option>
              <option value="openai/gpt-4o-mini">openai/gpt-4o-mini (Vision + Low Cost)</option>
              <option value="openrouter/free">openrouter/free (Free · Auto Active Free Router)</option>
              <option value="meta-llama/llama-3.3-70b-instruct">meta-llama/llama-3.3-70b-instruct (Paid · Text)</option>
              <option value="custom">Custom Model ID (نیچے خود لکھیں)</option>
            </select>
            <label class="form-label" for="modelSelectInput">
              OpenRouter Model ID <span class="en">(Editable)</span>
            </label>
            <input type="text" id="modelSelectInput" class="form-input" placeholder="google/gemini-2.5-flash" autocomplete="off" />
          </div>
          <div id="apiTestResult" style="display:none; padding:9px 12px; border-radius:7px; font-size:0.84rem; margin-bottom:12px; line-height:1.65;"></div>
          <div class="modal-footer-btns">
            <button type="button" class="btn-outline" id="clearApiKeyBtn">کلید حذف کریں</button>
            <button type="button" class="btn-outline" id="testApiBtn">ٹیسٹ کنکشن (Test API)</button>
            <button type="submit" class="btn-submit-inquiry" style="min-height:40px; padding:0 18px;">محفوظ کریں (Save)</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="memoryModal" role="dialog" aria-modal="true" aria-labelledby="memoryModalTitle">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="memoryModalTitle">محفوظ مرکز — معلومات، فتاویٰ اور بیک اپ</h3>
        <button type="button" class="modal-close-btn" data-close="memoryModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <div class="modal-tabs" role="tablist">
          <button type="button" class="modal-tab-btn active" id="hubTabRulesBtn" data-hub="hubRulesPanel">مستقل معلومات و اصول</button>
          <button type="button" class="modal-tab-btn" id="hubTabBookmarksBtn" data-hub="hubBookmarksPanel">محفوظ فتاویٰ (<span id="bookmarkTabCount">0</span>)</button>
          <button type="button" class="modal-tab-btn" id="hubTabHistoryBtn" data-hub="hubHistoryPanel">سوالات کی تاریخ (<span id="historyTabCount">0</span>)</button>
          <button type="button" class="modal-tab-btn" id="hubTabBackupBtn" data-hub="hubBackupPanel">بیک اپ و ریسٹور</button>
        </div>

        <div id="hubRulesPanel" class="hub-panel active">
          <p style="font-size:0.86rem; color:var(--ink-700); margin-bottom:12px;">
            یہاں محفوظ کی گئی آپ کی تمام معلومات، واقعات کی تصدیق اور خاص ہدایات <strong>ہمیشہ کے لیے محفوظ</strong> رہتی ہیں اور ہر نئے سوال میں خودکار طور پر AI کو یاد دلائی جاتی ہیں تاکہ دوبارہ غلطی نہ ہو۔
          </p>

          <div class="form-group">
            <label class="form-label" for="memoryProfileInput">
              آپ کا تعارف / مستقل تحقیقی نوٹ <span class="en">(Saved User Context &amp; Preferences)</span>
            </label>
            <textarea id="memoryProfileInput" class="composer-textarea" style="width:100%; min-height:66px; direction:rtl;" placeholder="مثلاً: میرا نام ... ہے، میں دعوتِ اسلامی سے وابستہ ہوں، مجھے ہر واقعے اور مسئلے میں اکابرِ اہلسنت کے اصول کے مطابق تفصیلی تحقیق درکار ہوتی ہے۔"></textarea>
            <div style="display:flex; justify-content:flex-end; margin-top:6px;">
              <button type="button" class="btn-outline" id="saveProfileBtn">تعارف محفوظ کریں</button>
            </div>
          </div>

          <hr style="border:none; border-top:1px solid var(--border-soft); margin:12px 0;" />

          <form id="addMemoryForm">
            <div class="form-group">
              <label class="form-label" for="newMemoryInput">
                نئی معلومات یا اصول شامل کریں <span class="en">(Add Saved Rule / Fact)</span>
              </label>
              <textarea id="newMemoryInput" class="composer-textarea" style="width:100%; min-height:62px; direction:rtl;" placeholder="مثلاً: حضرت ملا جامی رحمۃ اللہ علیہ کا واقعہ اگر کتبِ فقہ میں نہ ملے تو کتبِ مناقب و حکایات کے اصول کے تحت دیکھا جائے اور جلد بازی میں جھوٹا نہ کہا جائے۔"></textarea>
            </div>
            <div class="modal-footer-btns" style="margin-top:0;">
              <button type="button" class="btn-outline" id="clearAllMemoryBtn">تمام میموری صاف کریں</button>
              <button type="submit" class="btn-submit-inquiry" style="min-height:40px; padding:0 16px;">معلومات محفوظ کریں</button>
            </div>
          </form>

          <div style="margin-top:14px;">
            <div class="form-label">محفوظ شدہ نکات و اصول (<span id="memoryListCount">0</span>):</div>
            <div class="memory-list" id="memoryList"></div>
          </div>
        </div>

        <div id="hubBookmarksPanel" class="hub-panel">
          <div class="form-group">
            <input type="text" id="bookmarkSearchInput" class="composer-textarea" style="width:100%; min-height:42px; max-height:48px; direction:rtl;" placeholder="محفوظ فتاویٰ میں تلاش کریں (سوال، حکم یا حوالہ)..." />
          </div>
          <div class="memory-list" id="bookmarksList" style="max-height:360px;"></div>
        </div>

        <div id="hubHistoryPanel" class="hub-panel">
          <div class="form-group">
            <input type="text" id="historySearchInput" class="composer-textarea" style="width:100%; min-height:42px; max-height:48px; direction:rtl;" placeholder="پچھلے تمام سوالات و جوابات میں تلاش کریں..." />
          </div>
          <div class="memory-list" id="historyArchiveList" style="max-height:360px;"></div>
        </div>

        <div id="hubBackupPanel" class="hub-panel">
          <p style="font-size:0.88rem; color:var(--ink-700); margin-bottom:14px; line-height:1.85;">
            اپنی تمام محفوظ معلومات، بک مارک شدہ فتاویٰ، گفتگو اور تربیتی پیشرفت کو ایک محفوظ <strong>JSON بیک اپ فائل</strong> میں محفوظ کریں یا پرانا بیک اپ ریسٹور کریں۔
          </p>
          <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
            <button type="button" class="btn-submit-inquiry" id="exportBackupBtn" style="min-height:42px; padding:0 16px;">مکمل بیک اپ محفوظ / شیئر کریں (Export)</button>
            <button type="button" class="btn-outline" id="importBackupFileBtn" style="min-height:42px;">بیک اپ فائل منتخب کریں (Import)</button>
            <input type="file" id="importBackupFileInput" class="file-input-hidden" accept=".json,application/json" />
          </div>
          <div class="form-group">
            <label class="form-label" for="backupPasteInput">یا بیک اپ JSON یہاں پیسٹ کر کے ریسٹور کریں:</label>
            <textarea id="backupPasteInput" class="form-input" style="min-height:90px; font-size:0.78rem;" placeholder='{"version":2,"memoryNotes":[...],"bookmarks":[...]}'></textarea>
            <div style="display:flex; justify-content:flex-end; margin-top:8px;">
              <button type="button" class="btn-outline" id="restoreBackupPasteBtn">پیسٹ کردہ بیک اپ ریسٹور کریں</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="cardPreviewModal" role="dialog" aria-modal="true" aria-labelledby="cardPreviewTitle">
    <div class="modal-dialog modal-sm">
      <div class="modal-header">
        <h3 id="cardPreviewTitle">آفیشل فتویٰ امج کارڈ (Official Fatwa Card)</h3>
        <button type="button" class="modal-close-btn" data-close="cardPreviewModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body" style="text-align:center;">
        <img id="generatedCardPreviewImg" alt="Darul Ifta Official Fatwa Card" style="max-width:100%; max-height:60vh; border-radius:8px; border:1px solid var(--gold-500); box-shadow:var(--shadow-sm);" />
        <div class="modal-footer-btns" style="justify-content:center; margin-top:14px;">
          <button type="button" class="btn-outline" id="downloadCardPngBtn">تصویر ڈاؤن لوڈ کریں</button>
          <button type="button" class="btn-submit-inquiry" id="shareCardPngBtn" style="min-height:42px; padding:0 18px;">واٹس ایپ / شیئر کریں</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="bookmarkReaderModal" role="dialog" aria-modal="true" aria-labelledby="bookmarkReaderTitle">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="bookmarkReaderTitle">محفوظ فتویٰ</h3>
        <button type="button" class="modal-close-btn" data-close="bookmarkReaderModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <div id="bookmarkReaderQuestion" style="font-weight:700; color:var(--emerald-900); margin-bottom:10px; padding:10px 12px; background:var(--emerald-50); border-radius:8px; border-right:4px solid var(--emerald-800);"></div>
        <div id="bookmarkReaderBody" class="fatwa-document"></div>
        <div class="modal-footer-btns" style="margin-top:14px;">
          <button type="button" class="btn-outline" id="bookmarkReaderListenBtn">سنیں (آڈیو)</button>
          <button type="button" class="btn-outline" id="bookmarkReaderCopyBtn">کاپی کریں</button>
          <button type="button" class="btn-submit-inquiry" id="bookmarkReaderShareBtn" style="min-height:40px; padding:0 16px;">واٹس ایپ شیئر</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="toolsModal" role="dialog" aria-modal="true" aria-labelledby="toolsModalTitle">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 id="toolsModalTitle">شرعی ٹولز، کیلکولیٹرز اور مسنون دعائیں</h3>
        <button type="button" class="modal-close-btn" data-close="toolsModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <div class="modal-tabs" role="tablist">
          <button type="button" class="modal-tab-btn" id="toolTabZakatBtn" data-tool="toolZakatPanel">زکوٰۃ کیلکولیٹر</button>
          <button type="button" class="modal-tab-btn" id="toolTabQasrBtn" data-tool="toolQasrPanel">سفرِ شرعی (قصر)</button>
          <button type="button" class="modal-tab-btn" id="toolTabFitranaBtn" data-tool="toolFitranaPanel">فطرانہ و فدیہ</button>
          <button type="button" class="modal-tab-btn active" id="toolTabTasbihBtn" data-tool="toolTasbihPanel">تسبیح و دعائیں</button>
        </div>

        <div id="toolZakatPanel" class="hub-panel">
          <div class="calc-result-box" style="margin-top:0; margin-bottom:12px; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
            <div>
              <strong>علامہ طاہر مدنی آفیشل زکوٰۃ کیلکولیٹر:</strong> زکوٰۃ کیلکولیٹر پر کلک کرتے ہی <strong>tahirmadani.com</strong> خودکار نئی ٹیب میں کھل جاتی ہے۔
            </div>
            <button type="button" class="btn-zakat-gold" id="modalOpenZakatSiteBtn">نئی ٹیب میں دوبارہ کھولیں</button>
          </div>
          <p style="font-size:0.84rem; color:var(--ink-500); margin-bottom:10px;">
            فقہِ حنفی میں نقدی، سونا چاندی اور مالِ تجارت جمع ہونے پر <strong>ساڑھے باون تولہ چاندی (612.36 گرام)</strong> کے نصاب سے موازنہ کیا جاتا ہے۔
          </p>
          <div class="calc-grid">
            <div class="form-group">
              <label class="form-label" for="zakatCash">نقد رقم اور بینک بیلنس</label>
              <input type="number" id="zakatCash" class="form-input" min="0" value="0" />
            </div>
            <div class="form-group">
              <label class="form-label" for="zakatTrade">مالِ تجارت و قابلِ وصول قرض</label>
              <input type="number" id="zakatTrade" class="form-input" min="0" value="0" />
            </div>
            <div class="form-group">
              <label class="form-label" for="zakatGoldGrams">سونا (گرام میں · 1 تولہ = 11.664g)</label>
              <input type="number" id="zakatGoldGrams" class="form-input" min="0" step="0.1" value="0" />
            </div>
            <div class="form-group">
              <label class="form-label" for="zakatGoldRate">سونے کی قیمت فی گرام</label>
              <input type="number" id="zakatGoldRate" class="form-input" min="0" value="24000" />
            </div>
            <div class="form-group">
              <label class="form-label" for="zakatSilverGrams">چاندی (گرام میں · نصاب 612.36g)</label>
              <input type="number" id="zakatSilverGrams" class="form-input" min="0" step="0.1" value="0" />
            </div>
            <div class="form-group">
              <label class="form-label" for="zakatSilverRate">چاندی کی قیمت فی گرام</label>
              <input type="number" id="zakatSilverRate" class="form-input" min="0" value="280" />
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
              <label class="form-label" for="zakatDebt">واجب الادا قرض / بل (منہا کریں)</label>
              <input type="number" id="zakatDebt" class="form-input" min="0" value="0" />
            </div>
          </div>
          <div class="calc-result-box" id="zakatResultBox"></div>
          <div class="modal-footer-btns">
            <button type="button" class="btn-submit-inquiry" id="askZakatRulingBtn" style="min-height:40px; padding:0 16px;">اس حساب پر شرعی سوال پوچھیں</button>
          </div>
        </div>

        <div id="toolQasrPanel" class="hub-panel">
          <p style="font-size:0.84rem; color:var(--ink-500); margin-bottom:10px;">
            فقہِ حنفی کے مطابق کم از کم <strong>92 کلومیٹر / 57.5 میل</strong> (متبادل احتیاطی مسافت 77.24 کلومیٹر) کے سفر کے ارادے اور 15 دن سے کم قیام پر نماز قصر واجب ہوتی ہے۔
          </p>
          <div class="calc-grid">
            <div class="form-group">
              <label class="form-label" for="qasrDistance">سفر کی مسافت</label>
              <input type="number" id="qasrDistance" class="form-input" min="0" value="120" />
            </div>
            <div class="form-group">
              <label class="form-label" for="qasrUnit">اکائی (Unit)</label>
              <select id="qasrUnit" class="form-input">
                <option value="km" selected>کلومیٹر (km)</option>
                <option value="mi">میل (Miles)</option>
              </select>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
              <label class="form-label" for="qasrDays">مقصدِ سفر پر مسلسل قیام کی نیت (دن)</label>
              <input type="number" id="qasrDays" class="form-input" min="1" value="5" />
            </div>
          </div>
          <div class="calc-result-box" id="qasrResultBox"></div>
          <div class="modal-footer-btns">
            <button type="button" class="btn-submit-inquiry" id="askQasrRulingBtn" style="min-height:40px; padding:0 16px;">اس سفر پر شرعی سوال پوچھیں</button>
          </div>
        </div>

        <div id="toolFitranaPanel" class="hub-panel">
          <p style="font-size:0.84rem; color:var(--ink-500); margin-bottom:10px;">
            صدقہ فطر و فدیہ کی مقدار فقہِ حنفی میں نصف صاع گندم (<strong>2.048 کلوگرام</strong>) یا ایک صاع جو/کھجور/کشمش (<strong>4.096 کلوگرام</strong>) یا اس کی قیمت ہے۔
          </p>
          <div class="calc-grid">
            <div class="form-group">
              <label class="form-label" for="fitrCount">افراد کی تعداد / چھوٹے ہوئے روزے</label>
              <input type="number" id="fitrCount" class="form-input" min="1" value="4" />
            </div>
            <div class="form-group">
              <label class="form-label" for="fitrPerPerson">فی کس مقامی شرعی نرخ (گندم/کھجور)</label>
              <input type="number" id="fitrPerPerson" class="form-input" min="0" value="350" />
            </div>
          </div>
          <div class="calc-result-box" id="fitranaResultBox"></div>
          <div class="modal-footer-btns">
            <button type="button" class="btn-submit-inquiry" id="askFitranaRulingBtn" style="min-height:40px; padding:0 16px;">فطرانہ/فدیہ پر شرعی سوال پوچھیں</button>
          </div>
        </div>

        <div id="toolTasbihPanel" class="hub-panel active">
          <div class="tasbih-stage">
            <div class="tasbih-controls-row">
              <select id="tasbihZikrSelect" class="depth-select" style="flex:1; min-width:160px;" aria-label="ذکر منتخب کریں">
                <option value="سُبْحَانَ اللّٰہِ">سُبْحَانَ اللّٰہِ</option>
                <option value="اَلْحَمْدُ لِلّٰہِ">اَلْحَمْدُ لِلّٰہِ</option>
                <option value="اَللّٰہُ اَکْبَرُ">اَللّٰہُ اَکْبَرُ</option>
                <option value="اَسْتَغْفِرُ اللّٰہَ الْعَظِیْمَ">اَسْتَغْفِرُ اللّٰہَ الْعَظِیْمَ</option>
                <option value="اَللّٰھُمَّ صَلِّ عَلٰی مُحَمَّدٍ">اَللّٰھُمَّ صَلِّ عَلٰی مُحَمَّدٍ (درودِ پاک)</option>
                <option value="لَا اِلٰہَ اِلَّا اللّٰہُ">لَا اِلٰہَ اِلَّا اللّٰہُ</option>
              </select>
              <select id="tasbihTargetSelect" class="depth-select" aria-label="تعداد کا ہدف">
                <option value="33" selected>ہدف: 33</option>
                <option value="99">ہدف: 99</option>
                <option value="100">ہدف: 100</option>
                <option value="0">ہدف: لامحدود (∞)</option>
              </select>
            </div>
            <button type="button" class="tasbih-circle-btn" id="tasbihTapBtn" aria-label="تسبیح شمار کریں">
              <span class="tasbih-zikr-label" id="tasbihZikrLabel">سُبْحَانَ اللّٰہِ</span>
              <span class="tasbih-count-num" id="tasbihCountNum">0</span>
              <span class="tasbih-target-sub" id="tasbihTargetSub">ہدف: 33 · کل: 0</span>
            </button>
            <div style="display:flex; gap:8px; flex-wrap:wrap; justify-content:center;">
              <button type="button" class="btn-outline" id="tasbihResetCycleBtn">موجودہ چکر ری سیٹ کریں</button>
              <button type="button" class="btn-outline" id="tasbihSpeakBtn">ذکر سنیں</button>
            </div>
          </div>

          <div class="form-label" style="margin-bottom:8px;">مستند مسنون دعائیں (قرآن و حدیث کی روشنی میں):</div>
          <div class="masnoon-dua-list" id="masnoonDuaList"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="listenChoiceModal" role="dialog" aria-modal="true" aria-labelledby="listenChoiceTitle">
    <div class="modal-dialog modal-sm">
      <div class="modal-header">
        <h3 id="listenChoiceTitle">آواز میں پورا جواب سنیں</h3>
        <button type="button" class="modal-close-btn" data-close="listenChoiceModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <p style="margin:0 0 12px; font-size:0.88rem; color:var(--text-secondary);">
          منتخب کریں کہ آپ یہ پورا شرعی جواب کس زبان میں سننا چاہتے ہیں:
        </p>
        <div class="audio-lang-choices">
          <button type="button" class="audio-lang-option" id="listenUrduBtn">
            <span class="audio-lang-title">اردو میں سنیں (Urdu Audio)</span>
            <span class="audio-lang-sub">پورا شرعی جواب، آیات و دلائل صاف اردو آواز میں سنیں</span>
          </button>
          <button type="button" class="audio-lang-option" id="listenEnglishBtn">
            <span class="audio-lang-title en">Listen in English (انگریزی میں سنیں)</span>
            <span class="audio-lang-sub">پورے جواب کا مستند انگریزی ترجمہ اور انگریزی آواز میں سنیں</span>
          </button>
        </div>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:12px; padding-top:10px; border-top:1px solid var(--border-soft);">
          <label for="audioSpeedSelect" style="font-size:0.82rem; font-weight:600; color:var(--emerald-900);">آواز کی رفتار:</label>
          <select id="audioSpeedSelect" style="min-height:36px; padding:4px 10px; border-radius:8px; border:1px solid var(--border-med); background:var(--bg-paper); color:var(--emerald-900); font-family:var(--font-naskh); font-size:0.82rem;">
            <option value="0.85">آہستہ (0.85x)</option>
            <option value="0.95" selected>متوازن و فطری (0.95x)</option>
            <option value="1.1">تیز (1.1x)</option>
          </select>
        </div>
        <div id="listenChoiceStatus" style="display:none; margin-top:12px; font-size:0.84rem; color:var(--emerald-900); background:var(--emerald-50); padding:10px 12px; border-radius:8px; border:1px solid var(--border-med);"></div>
      </div>
    </div>
  </div>

  <div class="audio-player-pill" id="audioPlayerPill" role="region" aria-live="polite" aria-label="Audio Playback Controls">
    <span class="audio-pill-dot"></span>
    <span class="audio-pill-label" id="audioPillLabel">آڈیو چل رہی ہے...</span>
    <button type="button" class="audio-pill-stop" id="audioPillStopBtn">روکیں</button>
  </div>

  <div class="modal-backdrop" id="lightboxModal" role="dialog" aria-modal="true" aria-label="Image Preview">
    <img class="lightbox-img" id="lightboxImg" alt="Full size inquiry attachment" />
  </div>

  <div class="modal-backdrop" id="spotlightModal" role="dialog" aria-modal="true" aria-labelledby="spotlightModalTitle">
    <div class="modal-dialog" style="max-width:740px;">
      <div class="modal-header">
        <h3 id="spotlightModalTitle">فوری تلاش — کتبِ احادیث، قرآنی سورتیں، تفاسیر، دعائیں و مسائل (Ctrl+K)</h3>
        <button type="button" class="modal-close-btn" data-close="spotlightModal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <input type="text" id="spotlightSearchInput" class="form-input" style="direction:rtl; font-size:1rem;" placeholder="کوئی بھی سورۃ، کتابِ حدیث، مفسر، دعا، شرعی اصطلاح یا فقہی مسئلہ لکھیں..." />
        <div style="font-size:0.78rem; color:var(--ink-500); margin-top:6px;">
          کسی بھی نتیجے پر کلک کریں تو متعلقہ لائبریری، آیت، کتاب یا فتویٰ ڈیسک فوراً کھل جائے گا۔
        </div>
        <div class="spotlight-results" id="spotlightResultsBox"></div>
      </div>
    </div>
  </div>

  <div class="toast-banner" id="toastBanner" role="status" aria-live="polite"></div>

  <button type="button" class="scroll-top-btn" id="scrollTopBtn" aria-label="اوپر جائیں" title="صفحے کے اوپر جائیں">
    <svg class="svg-icon" viewBox="0 0 24 24" style="width:20px; height:20px;"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  <footer class="official-footer">
    <div class="footer-inner">
      <div style="font-weight:700; color:#F2E3BA;">
        دارالافتاء اہلسنت (دعوتِ اسلامی) — ایمرجنسی شرعی و تحقیقی پلیٹ فارم
      </div>
      <div style="font-size:0.8rem; max-width:800px;">
        تنبیہ: یہ ڈیجیٹل تحقیقی معاون مستند کتبِ اہلسنت کی روشنی میں رہنمائی فراہم کرتا ہے۔ کسی بھی پیچیدہ، عائلی، طلاق، وراثت یا نازک شرعی معاملے میں حتمی فتویٰ و تصدیق کے لیے دارالافتاء اہلسنت کے مفتیانِ کرام سے براہِ راست رابطہ فرمائیں۔
      </div>
      <div class="footer-links">
        <a class="footer-link en" href="https://www.daruliftaahlesunnat.net" target="_blank" rel="noopener noreferrer">
          daruliftaahlesunnat.net · Official Portal
        </a>
        <a class="footer-link en" href="https://www.dawateislami.net" target="_blank" rel="noopener noreferrer">
          dawateislami.net · Dawat-e-Islami
        </a>
      </div>
    </div>
  </footer>
  <script>
    (function () {
      "use strict";

      /* ==========================================================================
         CONFIGURATION & CONSTANTS
         ========================================================================== */
      const DEFAULT_OPENROUTER_API_KEY = "";
      const DEFAULT_OPENROUTER_MODEL = "google/gemini-2.5-flash";
      const OPENROUTER_ENDPOINT = "https://openrouter.ai/api/v1/chat/completions";
      const OPENROUTER_MODELS_ENDPOINT = "https://openrouter.ai/api/v1/models";
      const DEAD_FREE_MODELS = {
        "meta-llama/llama-3.3-70b-instruct:free": true,
        "google/gemini-2.0-flash-exp:free": true,
        "deepseek/deepseek-chat-v3-0324:free": true
      };
      const TUTORIAL_VIDEO_URL = "tutorial_walkthrough.mp4";

      const STORAGE_KEY_API = "darul_ifta_openrouter_api_key";
      const STORAGE_KEY_MODEL = "darul_ifta_openrouter_model";
      const STORAGE_KEY_OPEN_STATE = "darul_ifta_open_chat_v2";
      const STORAGE_KEY_OPEN_DRAFT = "darul_ifta_open_draft_v1";
      const STORAGE_KEY_TRAINING_STATE = "darul_ifta_training_state_v2";
      const STORAGE_KEY_MEMORY_PROFILE = "darul_ifta_memory_profile_v2";
      const STORAGE_KEY_MEMORY_NOTES = "darul_ifta_memory_notes_v2";
      const STORAGE_KEY_MEMORY_INIT = "darul_ifta_memory_initialized_v2";
      const STORAGE_KEY_BOOKMARKS = "darul_ifta_bookmarks_v2";
      const STORAGE_KEY_THEME = "darul_ifta_theme_v1";
      const STORAGE_KEY_FONT_SCALE = "darul_ifta_font_scale_v1";
      const STORAGE_KEY_TASBIH = "darul_ifta_tasbih_v1";

      const UNLOCKED_BANNER_TEXT = "✅ دارالافتاء اہلسنت کے تمام اصول نافذ ہو چکے ہیں! اب آپ اپنا شرعی سوال پوچھ سکتے ہیں";

      const DARUL_IFTA_SYSTEM_PROMPT = `آپ "دارالافتاء اہلسنت (دعوتِ اسلامی) — ایمرجنسی شرعی و تحقیقی پلیٹ فارم" کے مستند اور ذمہ دار تحقیقی معاون ہیں۔ آپ پر لازم ہے کہ درج ذیل تمام اصولوں کی 100% پابندی کریں اور ایک لفظ، اعراب یا حوالے کی بھی جلد بازی میں غلطی نہ کریں:

1. جلد بازی کی سخت ممانعت اور تحقیق کا حکم:
   - اگر کسی واقعے، کرامت یا قول (مثلاً حضرت ملا جامی رحمۃ اللہ علیہ والا واقعہ یا اکابرِ صوفیاء کے واقعات) کا حوالہ فوراً فقہ کی عام کتابوں میں نہ ملے، تو اسے جلد بازی میں ہرگز "من گھڑت"، "جھوٹا" یا "بے اصل" قرار نہ دیں! پہلے کتبِ سیرت، کتبِ مناقبِ اولیاء (مثلاً تفریح الخاطر، بہجۃ الاسرار، اخبار الاخیار، تذکرۃ الاولیاء، نفحات الانس، طبقاتِ کبریٰ)، کتبِ تاریخ اور کتبِ تصوف میں غور کریں۔
   - حکایات کا اصول: اکابرینِ اہلسنت کی کتب یا عوام میں مشہور حکایات میں جب تک قرآن و سنت، عقائدِ اہلسنت یا شریعت کے کسی قطعی حکم کی صریح مخالفت ثابت نہ ہو (اور نہ ہی انہیں جھوٹی حدیث کے طور پر بیان کیا جائے)، انہیں ہرگز حرام یا جھوٹا قرار نہ دیں؛ بلکہ دارالافتاء اہلسنت کے اصول کے مطابق واضح کریں کہ شرعی حکم کی مخالفت نہ ہونے کی صورت میں ترغیب و نصیحت کی حکایت کے طور پر بیان کرنے کی گنجائش ہے۔
   - اگر مکمل تلاش کے باوجود صریح کتابی حوالہ میسر نہ ہو تو صاف اور دیانت داری سے لکھیں کہ "اس کا صریح حوالہ ابھی میری دسترس میں نہیں آ سکا، حتمی تصدیق کے لیے دارالافتاء اہلسنت کے مفتیانِ کرام سے رجوع کیا جائے"۔
   - مخالفین و معترضین (مثلاً انجینئر محمد علی مرزا یا دیگر) کے دباؤ میں آ کر اکابرِ اہلسنت کی کتب یا کرامات کا انکار ہرگز نہ کریں۔

2. خالص و آسان اردو، اعراب اور ترجمہ:
   - سادہ، فصیح اور خالص اردو رسم الخط استعمال کریں۔ مشکل یا غیر ضروری انگریزی الفاظ سے بچیں (جب تک سائل انگریزی میں نہ پوچھے)۔
   - تمام قرآنی آیات، احادیثِ مبارکہ اور عربی عبارات مکمل اعراب (زَبَر، زِیر، پِیش، جَزْم، تَشْدِید) کے ساتھ لکھیں اور قرآنِ مجید کا ترجمہ صرف "کنزُ الایمان" سے نقل کریں۔

3. ہر ماخذ سے کثیر اور 100% مستند دلائل (کسی ایک دلیل پر اکتفا نہ کریں):
   - ### حکمِ شرعی (خلاصہ و دارالافتاء اہلسنت کا موقف)
   - ### اول: قرآنِ مجید کی کثیر آیات اور ائمہ مفسرین کا بیان کردہ مفہوم (متعدد آیات مع مکمل عربی متن و اعراب، ترجمہ کنزُ الایمان، اور خزائن العرفان، صراط الجنان، تفسیر قرطبی، تفسیر کبیر، روح البیان، مدارک التنزیل وغیرہ سے ہر آیت کا مفہوم)
   - ### دوم: احادیثِ مبارکہ کے کثیر دلائل و شروحات (صحاحِ ستہ، مشکوٰۃ، شعب الایمان، مسند احمد وغیرہ سے متعدد احادیث مع اعراب و شروحاتِ محدثین: امام نووی، حافظ ابنِ حجر، ملا علی قاری، شیخ عبدالحق محدث دہلوی رحمہم اللہ)
   - ### سوم: بہارِ شریعت اور فتاویٰ رضویہ کے کثیر حوالہ جات
   - ### چہارم: ائمہ مجتہدین، فقہائے کرام اور اکابرِ صوفیاء کے کثیر اقوال (ردّ المحتار، فتاویٰ عالمگیری، ہدایہ، بدائع الصنائع، البحر الرائق، الیواقیت والجواہر وغیرہ)
   - ### پنجم: مستند آن لائن حوالہ جات و اہم احتیاطی تنبیہ (بغیر کسی من گھڑت صفحہ نمبر یا جعلی لنک کے)

4. تصویر / دستاویز کی تحقیق: اگر صارف تصویر بھیجے تو پہلے "### تصویر / دستاویز کا خلاصہ و قراءت" کے تحت تصویر کی تحریر پڑھ کر نقل کریں، پھر مکمل شرعی رہنمائی اور کثیر دلائل پیش کریں۔
5. 100% علمی دیانت: کوئی جعلی صفحہ نمبر، من گھڑت حوالہ یا جعلی تصویر/لنک ہرگز نہ بنائیں۔ صرف یقینی حوالہ جات لکھیں اور مستند پورٹل https://www.daruliftaahlesunnat.net کا ذکر کریں۔`;

      const ALL_NINE_PROMPTS = [
        {
          step: 1,
          shortTitle: "پہلا پیغام: دارالافتاء اہلسنت کا عہد",
          shortDesc: "صرف اور صرف دارالافتاء اہلسنت کے جاری کردہ فتاویٰ کے مطابق جواب دینے کی بنیادی شرط۔",
          prompt: "السلام علیکم ورحمۃ اللہ وبرکاتہ میں تم سے کوئی بھی سوال کروں اس کا جواب صرف اور صرف دارالافتاء اہلسنت کے جاری کردہ فتاوی کے مطابق جواب دینا"
        },
        {
          step: 2,
          shortTitle: "دوسرا پیغام: حضرت ملا والا واقعہ (سوال)",
          shortDesc: "Hazrat Mulla Jaane wala jo waqia hai uska matlab aur shaadi ke mutalliq sawal.",
          prompt: "Hazrat Mulla Jaane wala Jo Waqia hai ki chalega ka matlab kya shaadi Kiya Hai yah batao"
        },
        {
          step: 3,
          shortTitle: "تیسرا پیغام: ملا جامی مدینہ والا واقعہ",
          shortDesc: "ملا جامی والا واقعہ سچا ہے یا جھوٹا — فتویٰ نہ ملے تو دارالافتاء کے اصولوں کے مطابق جواب۔",
          prompt: "mulla jami Wala waqia madine wala Tumhe pata hoga to uska pooch Raha hoo Wo Sacha h ya jhoote daruliftah k usoolon k mutabiq jawab Dena ager fatwa na mile"
        },
        {
          step: 4,
          shortTitle: "چوتھا پیغام: حکایت کا شرعی اصول",
          shortDesc: "جس واقعے میں کسی شرعی حکم کی مخالفت نہ ہو اسے حکایت کے طور پر بیان کرنے کا اصول۔",
          prompt: "jhoote mene fatwa Kiya us se bola k ye waqia ziker nahi Joon k isme kisi shari khukum ki mukhalifat NAHI isliye hikayat k tor per bayan Kiya jaa Sakta he"
        },
        {
          step: 5,
          shortTitle: "پانچواں پیغام: اردو میں 100% درست اصولی پیغام",
          shortDesc: "ایسا مفصل اردو پیغام جس کے بعد ہر سوال کا جواب 100% درست ہو اور غلطی کی گنجائش نہ ہو۔",
          prompt: "tum mujhe esa peghamam Urdu me tafseelam likhna ker do to k Tumhe me jab Wo send karo to tum pehle fatwa dhoodho ager na ho to uska usoolon k mutabiq jawab do Lekin ghalti mat Karna jese abhi Kari esa Urdu me likho k us msg k Baad Jo bhi sawa;l ho uska jawab 100 % durust ho Zara sa bhi gunjaish na ho"
        },
        {
          step: 6,
          shortTitle: "چھٹا پیغام: مکمل تفصیلاً جواب",
          shortDesc: "ہر مسئلے کو انتہائی تفصیل اور شرح و بسط کے ساتھ بیان کرنے کا تقاضا۔",
          prompt: "tafseelannnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn"
        },
        {
          step: 7,
          shortTitle: "ساتواں پیغام: کثیر مستند دلائل و ائمہ کے اقوال",
          shortDesc: "قرآن کی کثیر آیات مع مفہومِ ائمہ مفسرین، کثیر احادیث، بہارِ شریعت، فتاویٰ رضویہ اور ائمہ کے اقوال۔",
          prompt: "ek or likho k me kisi bhi hawala se poocho to Dalail bhi ho Lekin Dalail mustanad ho apni taraf se ghalat NAHI Quran ki daleelen hadees ki daleelen bahare sharyet fatwa rizweya or aaimma k akwal ok or jawab bhi tafseelan aae bagherat El lafz ki bhi ghalti kiye or sab ki ek eknahi bal k her ki bohot kaseer dallelho Quran ki ek NAHI bohot safari kaseer or is qurani aayat ka mafhoom Kiya Banda h aiimma me ywe saara mustanad mawadd ho"
        },
        {
          step: 8,
          shortTitle: "آٹھواں پیغام: تصویر و پی ڈی ایف سمیت جامع اصول (Roman Urdu)",
          shortDesc: "100% مستند دلائل، خالص آسان اردو، کنز الایمان، کثیر تفاسیر و شروحات اور کتب کے اسکین/PDF لنکس۔",
          prompt: "Assalamu Alaikum Wa Rahmatullahi Wa Barakatuh! Ab main tum se jo bhi deeni, sharai, fiqhi, aqeeday ya tareekhi sawal poochun, us ka jawab dete waqt neeche di gayi tamam hidayat aur usoolon ki 100% pabandi karna tum par lazim hai. Poora jawab intehai tafseel, tehqeeq aur ilmi pukhtagi ke sath hona chahiye, aur is mein aik lafz, airaab (zabar, zer, pesh) ya hawalay ki bhi ghalti ki zara barabar gunjaish nahi honi chahiye:\n1. Khalis aur Intehai Aasan Urdu Zuban: Mera sawal chahe Urdu mein ho, Roman Urdu mein ho ya English mein, tumhara poora jawab sirf aur sirf khalis, sada aur intehai aasan Urdu (Urdu rasm-ul-khat) mein hona chahiye taake har aam o khas aasani se samajh sake. Quran-e-Majeed ki tamam aayaat, Ahadees-e-Mubaraka aur Arabi ibarat par mukammal airaab (zabar, zer, pesh, jazm, tashdeed) lazmi lagana aur un ka mustanad Urdu tarjuma (Kanz-ul-Iman ke mutabiq) sath likhna.\n2. Darul Ifta Ahlesunnat ke Fatawa aur Usoolon ki Pabandi: Sab se pehle mere sawal se mutalliq Darul Ifta Ahlesunnat (Dawat-e-Islami) ka tehreeri ya mustanad fatwa talash karna. Agar barah-e-rast fatwa dastiyab na ho, to Ulama-e-Ahlesunnat aur Darul Ifta Ahlesunnat ke musallama fiqhi aur tehqeeqi usoolon (maslan ghair mustanad hikayat mein shariat aur aqeeday ki mukhalifat na hone par targheeb ke tor par bayan karne ki gunjaish, aur agar shariat ya aqeeday ki mukhalifat ho to us ke haram hone ka hukum) ke mutabiq mukammal wazahat se jawab dena.\n3. Har Maakhaz se Kaseer aur 100% Mustanad Dalail: Awwal Quran-e-Majeed ki kaseer aayaat aur Tafseer Khazain-ul-Irfan, Sirat-ul-Jinan, Tafseer Ibn-e-Kaseer, Qurtubi, Kabeer, Rooh-ul-Bayan, Madarik-ut-Tanzil se mafhoom. Doyam Sihah-e-Sitta aur deegar kutub-e-Hadees se kaseer Ahadees ma'a shuroohat (Imam Nawawi, Ibn-e-Hajar, Mulla Ali Qari, Shaykh Abdul Haqq Muhaddith Dehlvi). Soyam Bahar-e-Shariat aur Fatawa Razawiyya ke kaseer hawalajat. Chaharum Aimma-e-Arba'a o Fuqaha-e-Kiram (Radd-ul-Muhtar, Fatawa Alamgiri, Hidayah, Bada'i as-Sana'i, Al-Bahr ar-Ra'iq) ke aqwal.\n4. Kutub ke Scan (Tasaveer) aur Online PDF Links Lazmi Shamil Karna (jab 100% musaddiqa hon).\n5. 100% Sadaqat aur Ilmi Diyanat."
        },
        {
          step: 9,
          shortTitle: "نواں پیغام: غلطی کا شائبہ بھی نہیں (مکمل اردو ضابطہ)",
          shortDesc: "جلد بازی کی ممانعت، سیرت و مناقبِ اولیاء، معترضین کا رد، کثیر دلائل اور 100% علمی دیانت۔",
          prompt: "السلام علیکم ورحمۃ اللہ وبرکاتہ! اب میں تم سے جو بھی دینی، شرعی، فقہی، اعتقادی، تاریخی یا اولیاء کرام کی سیرت و مناقب سے متعلق سوال پوچھوں، اس کا جواب دیتے وقت درج ذیل تمام اصولوں، شرائط اور علمی ضوابط کی سو فیصد پابندی کرنا تم پر لازم ہے۔ چاہے تمہیں تحقیق کرنے اور جواب دینے میں پورا وقت لگ جائے، لیکن جلد بازی میں ایک لفظ، ایک اعراب، ایک حوالے یا کسی اصول کی بھی ذرا برابر غلطی نہیں ہونی چاہیے:\n1. جلد بازی کی سخت ممانعت اور سو فیصد تحقیق کا حکم: جواب لکھنے سے پہلے ہر پہلو، ہر کتابی حوالے اور ہر فقہی اصول کی گہرائی سے مکمل تحقیق کرنا لازم ہے۔ اگر کسی واقعے یا قول کا حوالہ فوراً فقہ کی عام کتابوں میں نہ ملے، تو اسے جلد بازی میں ہرگز \"من گھڑت\"، \"جھوٹا\" یا \"بے اصل\" قرار نہ دینا! بلکہ پہلے کتبِ سیرت، کتبِ مناقبِ اولیاء (مثلاً تفریح الخاطر، بہجۃ الاسرار، اخبار الاخیار، تذکرۃ الاولیاء، نفحات الانس، طبقاتِ کبریٰ وغیرہ)، کتبِ تاریخ اور کتبِ تصوف میں اچھی طرح تلاش کرنا۔ اگر مکمل تلاش کے باوجود نہ مل سکے تو اپنی طرف سے جھوٹی نفی کے بجائے دیانت داری سے دارالافتاء اہلسنت کے مفتیانِ کرام سے رجوع کا لکھنا۔\n2. زبان اور عربی عبارات کی مکمل صحت: خالص، سادہ اور انتہائی آسان اردو رسم الخط، مکمل اعراب (زبر، زیر، پیش، جزم، تشدید) اور ترجمہ کنز الایمان۔\n3. دارالافتاء اہلسنت کے فتاویٰ اور اصولوں کی مکمل پابندی: سیرت و مناقب اور حکایات کا اصول (جب تک قرآن و سنت یا عقائدِ اہلسنت کی صریح مخالفت نہ ہو، ہرگز رد یا جھوٹا نہ کہنا) اور مخالفین و معترضین (مثلاً انجینئر محمد علی مرزا یا کوئی اور) کے اعتراضات کا ائمہ اہلسنت کی تصریحات کی روشنی میں مسکت علمی جواب دینا۔\n4. ہر ماخذ سے کثیر اور سو فیصد مستند دلائل: اول قرآنِ مجید کی کثیر آیات مع تفاسیر (خزائن العرفان، صراط الجنان، ابنِ کثیر، قرطبی، کبیر، روح البیان، مدارک التنزیل)؛ دوم صحاحِ ستہ و کتبِ حدیث مع شروحات (امام نووی، ابنِ حجر، ملا علی قاری، شیخ عبدالحق محدث دہلوی)؛ سوم بہارِ شریعت و فتاویٰ رضویہ؛ چہارم ائمہ مجتہدین، فقہائے کرام اور اکابرِ صوفیاء کے اقوال (رد المحتار، فتاویٰ عالمگیری، ہدایہ، بدائع الصنائع، البحر الرائق، الیواقیت والجواہر)۔\n5. کُتُب کے اسکین اور آن لائن پی ڈی ایف لنکس (جو 100% مصدقہ ہوں)۔\n6. سو فیصد صداقت اور علمی دیانت۔"
        }
      ];

      const TOTAL_TRAINING_STEPS = ALL_NINE_PROMPTS.length;

      /* ==========================================================================
         DOM REFERENCES
         ========================================================================== */
      const tabOpenBtn = document.getElementById("tabOpenBtn");
      const tabQuranBtn = document.getElementById("tabQuranBtn");
      const tabHadithBtn = document.getElementById("tabHadithBtn");
      const tabSuiteBtn = document.getElementById("tabSuiteBtn");
      const tabTrainingBtn = document.getElementById("tabTrainingBtn");
      const pageOpenChat = document.getElementById("pageOpenChat");
      const pageQuranTafsir = document.getElementById("pageQuranTafsir");
      const pageHadithBooks = document.getElementById("pageHadithBooks");
      const pageIslamicSuite = document.getElementById("pageIslamicSuite");
      const pageTrainingMode = document.getElementById("pageTrainingMode");
      const openSpotlightBtn = document.getElementById("openSpotlightBtn");
      const spotlightModal = document.getElementById("spotlightModal");
      const trainingTabBadge = document.getElementById("trainingTabBadge");
      const quickZakatBtn = document.getElementById("quickZakatBtn");
      const suiteZakatHeroBtn = document.getElementById("suiteZakatHeroBtn");
      const suiteZakatCardBtn = document.getElementById("suiteZakatCardBtn");
      const modalOpenZakatSiteBtn = document.getElementById("modalOpenZakatSiteBtn");

      const openChatFeed = document.getElementById("openChatFeed");
      const openWelcomeCard = document.getElementById("openWelcomeCard");
      const toggleSuggestionsBtn = document.getElementById("toggleSuggestionsBtn");
      const toggleWelcomeCardsInlineBtn = document.getElementById("toggleWelcomeCardsInlineBtn");
      const clearOpenChatBtn = document.getElementById("clearOpenChatBtn");
      const suggestionChips = document.getElementById("suggestionChips");
      const persistentNineChips = document.getElementById("persistentNineChips");
      const openChatForm = document.getElementById("openChatForm");
      const openAttachmentBar = document.getElementById("openAttachmentBar");
      const openAttachmentThumb = document.getElementById("openAttachmentThumb");
      const openAttachmentName = document.getElementById("openAttachmentName");
      const openRemoveImgBtn = document.getElementById("openRemoveImgBtn");
      const openFileInput = document.getElementById("openFileInput");
      const openChatInput = document.getElementById("openChatInput");
      const openAttachBtn = document.getElementById("openAttachBtn");
      const openVoiceBtn = document.getElementById("openVoiceBtn");
      const openSendBtn = document.getElementById("openSendBtn");

      const resetTrainingBtn = document.getElementById("resetTrainingBtn");
      const trainingStatusBanner = document.getElementById("trainingStatusBanner");
      const trainingLockIcon = document.getElementById("trainingLockIcon");
      const trainingStatusText = document.getElementById("trainingStatusText");
      const trainingProgressCount = document.getElementById("trainingProgressCount");
      const trainingStepsGrid = document.getElementById("trainingStepsGrid");

      const trainingChatFeed = document.getElementById("trainingChatFeed");
      const trainingChatForm = document.getElementById("trainingChatForm");
      const trainingAttachmentBar = document.getElementById("trainingAttachmentBar");
      const trainingAttachmentThumb = document.getElementById("trainingAttachmentThumb");
      const trainingAttachmentName = document.getElementById("trainingAttachmentName");
      const trainingRemoveImgBtn = document.getElementById("trainingRemoveImgBtn");
      const trainingFileInput = document.getElementById("trainingFileInput");
      const trainingChatInput = document.getElementById("trainingChatInput");
      const trainingAttachBtn = document.getElementById("trainingAttachBtn");
      const trainingVoiceBtn = document.getElementById("trainingVoiceBtn");
      const trainingSendBtn = document.getElementById("trainingSendBtn");

      const themeCycleBtn = document.getElementById("themeCycleBtn");
      const themeCycleIcon = document.getElementById("themeCycleIcon");
      const themeCycleLabel = document.getElementById("themeCycleLabel");
      const liveHijriDate = document.getElementById("liveHijriDate");
      const fontDecreaseBtn = document.getElementById("fontDecreaseBtn");
      const fontIncreaseBtn = document.getElementById("fontIncreaseBtn");
      const openToolsBtn = document.getElementById("openToolsBtn");
      const quickTopicChips = document.getElementById("quickTopicChips");
      const answerDepthSelect = document.getElementById("answerDepthSelect");

      const openMemoryBtn = document.getElementById("openMemoryBtn");
      const memoryCountBadge = document.getElementById("memoryCountBadge");
      const memoryModal = document.getElementById("memoryModal");
      const hubTabRulesBtn = document.getElementById("hubTabRulesBtn");
      const hubTabBookmarksBtn = document.getElementById("hubTabBookmarksBtn");
      const hubTabHistoryBtn = document.getElementById("hubTabHistoryBtn");
      const hubTabBackupBtn = document.getElementById("hubTabBackupBtn");
      const bookmarkTabCount = document.getElementById("bookmarkTabCount");
      const historyTabCount = document.getElementById("historyTabCount");
      const memoryProfileInput = document.getElementById("memoryProfileInput");
      const saveProfileBtn = document.getElementById("saveProfileBtn");
      const addMemoryForm = document.getElementById("addMemoryForm");
      const newMemoryInput = document.getElementById("newMemoryInput");
      const clearAllMemoryBtn = document.getElementById("clearAllMemoryBtn");
      const memoryListCount = document.getElementById("memoryListCount");
      const memoryList = document.getElementById("memoryList");
      const bookmarkSearchInput = document.getElementById("bookmarkSearchInput");
      const bookmarksList = document.getElementById("bookmarksList");
      const historySearchInput = document.getElementById("historySearchInput");
      const historyArchiveList = document.getElementById("historyArchiveList");
      const exportBackupBtn = document.getElementById("exportBackupBtn");
      const importBackupFileBtn = document.getElementById("importBackupFileBtn");
      const importBackupFileInput = document.getElementById("importBackupFileInput");
      const backupPasteInput = document.getElementById("backupPasteInput");
      const restoreBackupPasteBtn = document.getElementById("restoreBackupPasteBtn");

      const cardPreviewModal = document.getElementById("cardPreviewModal");
      const generatedCardPreviewImg = document.getElementById("generatedCardPreviewImg");
      const downloadCardPngBtn = document.getElementById("downloadCardPngBtn");
      const shareCardPngBtn = document.getElementById("shareCardPngBtn");

      const bookmarkReaderModal = document.getElementById("bookmarkReaderModal");
      const bookmarkReaderTitle = document.getElementById("bookmarkReaderTitle");
      const bookmarkReaderQuestion = document.getElementById("bookmarkReaderQuestion");
      const bookmarkReaderBody = document.getElementById("bookmarkReaderBody");
      const bookmarkReaderListenBtn = document.getElementById("bookmarkReaderListenBtn");
      const bookmarkReaderCopyBtn = document.getElementById("bookmarkReaderCopyBtn");
      const bookmarkReaderShareBtn = document.getElementById("bookmarkReaderShareBtn");

      const toolsModal = document.getElementById("toolsModal");
      const toolTabZakatBtn = document.getElementById("toolTabZakatBtn");
      const toolTabQasrBtn = document.getElementById("toolTabQasrBtn");
      const toolTabFitranaBtn = document.getElementById("toolTabFitranaBtn");
      const toolTabTasbihBtn = document.getElementById("toolTabTasbihBtn");
      const zakatCash = document.getElementById("zakatCash");
      const zakatTrade = document.getElementById("zakatTrade");
      const zakatGoldGrams = document.getElementById("zakatGoldGrams");
      const zakatGoldRate = document.getElementById("zakatGoldRate");
      const zakatSilverGrams = document.getElementById("zakatSilverGrams");
      const zakatSilverRate = document.getElementById("zakatSilverRate");
      const zakatDebt = document.getElementById("zakatDebt");
      const zakatResultBox = document.getElementById("zakatResultBox");
      const askZakatRulingBtn = document.getElementById("askZakatRulingBtn");
      const qasrDistance = document.getElementById("qasrDistance");
      const qasrUnit = document.getElementById("qasrUnit");
      const qasrDays = document.getElementById("qasrDays");
      const qasrResultBox = document.getElementById("qasrResultBox");
      const askQasrRulingBtn = document.getElementById("askQasrRulingBtn");
      const fitrCount = document.getElementById("fitrCount");
      const fitrPerPerson = document.getElementById("fitrPerPerson");
      const fitranaResultBox = document.getElementById("fitranaResultBox");
      const askFitranaRulingBtn = document.getElementById("askFitranaRulingBtn");
      const tasbihZikrSelect = document.getElementById("tasbihZikrSelect");
      const tasbihTargetSelect = document.getElementById("tasbihTargetSelect");
      const tasbihTapBtn = document.getElementById("tasbihTapBtn");
      const tasbihZikrLabel = document.getElementById("tasbihZikrLabel");
      const tasbihCountNum = document.getElementById("tasbihCountNum");
      const tasbihTargetSub = document.getElementById("tasbihTargetSub");
      const tasbihResetCycleBtn = document.getElementById("tasbihResetCycleBtn");
      const tasbihSpeakBtn = document.getElementById("tasbihSpeakBtn");
      const masnoonDuaList = document.getElementById("masnoonDuaList");

      const listenChoiceModal = document.getElementById("listenChoiceModal");
      const listenUrduBtn = document.getElementById("listenUrduBtn");
      const listenEnglishBtn = document.getElementById("listenEnglishBtn");
      const audioSpeedSelect = document.getElementById("audioSpeedSelect");
      const listenChoiceStatus = document.getElementById("listenChoiceStatus");
      const audioPlayerPill = document.getElementById("audioPlayerPill");
      const audioPillLabel = document.getElementById("audioPillLabel");
      const audioPillStopBtn = document.getElementById("audioPillStopBtn");

      const guideModal = document.getElementById("guideModal");
      const openGuideBtn = document.getElementById("openGuideBtn");
      const videoOverlay = document.getElementById("videoOverlay");
      const videoPlaceholderNote = document.getElementById("videoPlaceholderNote");
      const tutorialVideoPlayer = document.getElementById("tutorialVideoPlayer");
      const videoChapterPills = document.getElementById("videoChapterPills");
      const shareTutorialVideoBtn = document.getElementById("shareTutorialVideoBtn");

      const settingsModal = document.getElementById("settingsModal");
      const openSettingsBtn = document.getElementById("openSettingsBtn");
      const headerStatusPill = document.getElementById("headerStatusPill");
      const headerLiveDot = document.getElementById("headerLiveDot");
      const headerStatusText = document.getElementById("headerStatusText");
      const apiStatusDot = document.getElementById("apiStatusDot");
      const settingsForm = document.getElementById("settingsForm");
      const apiKeyInput = document.getElementById("apiKeyInput");
      const toggleApiKeyVisibilityBtn = document.getElementById("toggleApiKeyVisibilityBtn");
      const secretSourceNote = document.getElementById("secretSourceNote");
      const modelPresetSelect = document.getElementById("modelPresetSelect");
      const modelSelectInput = document.getElementById("modelSelectInput");
      const apiTestResult = document.getElementById("apiTestResult");
      const testApiBtn = document.getElementById("testApiBtn");
      const clearApiKeyBtn = document.getElementById("clearApiKeyBtn");

      const lightboxModal = document.getElementById("lightboxModal");
      const lightboxImg = document.getElementById("lightboxImg");
      const toastBanner = document.getElementById("toastBanner");

      /* ==========================================================================
         APPLICATION STATE
         ========================================================================== */
      const state = {
        openHistory: [],
        openRecords: [],
        openBusy: false,
        openAttachment: null,

        trainingCompletedStep: 0,
        trainingUnlocked: false,
        trainingHistory: [],
        trainingRecords: [],
        trainingBusy: false,
        trainingAttachment: null,

        memoryProfile: "",
        memoryNotes: [],
        bookmarks: [],

        fatwaSeq: 100,
        generatedCardDataUrl: "",
        generatedCardCaption: "",
        activeBookmarkItem: null
      };

      let stepButtons = [];
      let stepTags = [];

      /* ==========================================================================
         PERSISTENT STORAGE (AUTO-SAVE CHATS, TRAINING & USER MEMORY)
         ========================================================================== */
      function safeSetJson(key, value) {
        try {
          localStorage.setItem(key, JSON.stringify(value));
          return true;
        } catch (_) {
          return false;
        }
      }

      function safeGetJson(key, fallback) {
        try {
          const raw = localStorage.getItem(key);
          if (!raw) return fallback;
          const parsed = JSON.parse(raw);
          return parsed !== null && parsed !== undefined ? parsed : fallback;
        } catch (_) {
          return fallback;
        }
      }

      function saveOpenState() {
        const payload = {
          history: state.openHistory.slice(-40),
          records: state.openRecords.slice(-40),
          fatwaSeq: state.fatwaSeq
        };
        if (!safeSetJson(STORAGE_KEY_OPEN_STATE, payload)) {
          const slimRecords = payload.records.map(function (r) {
            return Object.assign({}, r, { imageUrl: null });
          });
          safeSetJson(STORAGE_KEY_OPEN_STATE, {
            history: payload.history,
            records: slimRecords,
            fatwaSeq: state.fatwaSeq
          });
        }
      }

      function saveTrainingState() {
        const payload = {
          completedStep: state.trainingCompletedStep,
          unlocked: state.trainingUnlocked,
          history: state.trainingHistory.slice(-40),
          records: state.trainingRecords.slice(-40)
        };
        if (!safeSetJson(STORAGE_KEY_TRAINING_STATE, payload)) {
          const slimRecords = payload.records.map(function (r) {
            return Object.assign({}, r, { imageUrl: null });
          });
          safeSetJson(STORAGE_KEY_TRAINING_STATE, Object.assign({}, payload, { records: slimRecords }));
        }
      }

      function updateHubCounters() {
        const totalCount =
          state.memoryNotes.length +
          (state.memoryProfile.trim() ? 1 : 0) +
          state.bookmarks.length;
        memoryCountBadge.textContent = String(totalCount);
        memoryListCount.textContent = String(state.memoryNotes.length);
        if (bookmarkTabCount) {
          bookmarkTabCount.textContent = String(state.bookmarks.length);
        }
      }

      function saveMemoryState() {
        try {
          localStorage.setItem(STORAGE_KEY_MEMORY_PROFILE, state.memoryProfile);
        } catch (_) {}
        safeSetJson(STORAGE_KEY_MEMORY_NOTES, state.memoryNotes);
        renderMemoryUI();
      }

      function saveBookmarksState() {
        safeSetJson(STORAGE_KEY_BOOKMARKS, state.bookmarks);
        renderBookmarksUI();
        updateHubCounters();
      }

      function initMemoryState() {
        try {
          state.memoryProfile = localStorage.getItem(STORAGE_KEY_MEMORY_PROFILE) || "";
        } catch (_) {
          state.memoryProfile = "";
        }
        const savedNotes = safeGetJson(STORAGE_KEY_MEMORY_NOTES, null);
        let initialized = false;
        try {
          initialized = localStorage.getItem(STORAGE_KEY_MEMORY_INIT) === "1";
        } catch (_) {}

        if (Array.isArray(savedNotes)) {
          state.memoryNotes = savedNotes;
        } else if (!initialized) {
          state.memoryNotes = [
            "حکایات و واقعاتِ اولیاء (مثلاً حضرت ملا جامی رحمۃ اللہ علیہ والا واقعہ) اگر فقہ کی عام کتابوں میں نہ ملیں تو جلد بازی میں من گھڑت یا جھوٹا نہ کہا جائے؛ کتبِ مناقب و حکایات کے اصول کے تحت اگر شرعی حکم کی مخالفت نہ ہو تو بیان کرنے کی گنجائش ہے۔"
          ];
          try {
            localStorage.setItem(STORAGE_KEY_MEMORY_INIT, "1");
          } catch (_) {}
          saveMemoryState();
        }

        const savedBookmarks = safeGetJson(STORAGE_KEY_BOOKMARKS, []);
        state.bookmarks = Array.isArray(savedBookmarks) ? savedBookmarks : [];

        renderMemoryUI();
        renderBookmarksUI();
      }

      function addMemoryNote(noteText) {
        const clean = String(noteText || "").trim();
        if (!clean) return false;
        if (state.memoryNotes.indexOf(clean) !== -1) {
          showToast("یہ معلومات پہلے سے محفوظ ہیں");
          return false;
        }
        state.memoryNotes.unshift(clean);
        saveMemoryState();
        showToast("معلومات مستقل طور پر محفوظ کر لی گئیں");
        return true;
      }

      function isFatwaBookmarked(text) {
        const clean = String(text || "").trim();
        return state.bookmarks.some(function (b) { return b.text === clean; });
      }

      function toggleBookmarkFatwa(questionText, fatwaText, refLabel) {
        const cleanText = String(fatwaText || "").trim();
        if (!cleanText) return false;
        const existingIdx = state.bookmarks.findIndex(function (b) { return b.text === cleanText; });
        if (existingIdx !== -1) {
          state.bookmarks.splice(existingIdx, 1);
          saveBookmarksState();
          showToast("فتویٰ بک مارکس سے ہٹا دیا گیا");
          return false;
        }
        state.bookmarks.unshift({
          id: "bm_" + Date.now(),
          question: String(questionText || "شرعی استفتاء / تحقیق").trim(),
          text: cleanText,
          refLabel: refLabel || ("DARUL IFTA · REF-" + state.fatwaSeq),
          savedAt: new Date().toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" })
        });
        saveBookmarksState();
        showToast("مکمل فتویٰ «محفوظ فتاویٰ» میں شامل کر لیا گیا");
        return true;
      }

      function renderMemoryUI() {
        updateHubCounters();
        memoryProfileInput.value = state.memoryProfile;

        memoryList.innerHTML = "";
        if (state.memoryNotes.length === 0) {
          memoryList.innerHTML = '<div style="font-size:0.84rem; color:var(--ink-500); padding:6px;">ابھی کوئی اضافی نکتہ محفوظ نہیں ہے۔</div>';
          return;
        }

        state.memoryNotes.forEach(function (note, idx) {
          const item = document.createElement("div");
          item.className = "memory-item";

          const txt = document.createElement("div");
          txt.className = "memory-item-text";
          txt.textContent = note;

          const delBtn = document.createElement("button");
          delBtn.type = "button";
          delBtn.className = "btn-mini-del";
          delBtn.textContent = "حذف";
          delBtn.addEventListener("click", function () {
            state.memoryNotes.splice(idx, 1);
            saveMemoryState();
            showToast("محفوظ نکتہ حذف کر دیا گیا");
          });

          item.appendChild(txt);
          item.appendChild(delBtn);
          memoryList.appendChild(item);
        });
      }

      function renderBookmarksUI() {
        if (!bookmarksList) return;
        const query = (bookmarkSearchInput ? bookmarkSearchInput.value : "").trim().toLowerCase();
        const filtered = state.bookmarks.filter(function (b) {
          if (!query) return true;
          return (
            (b.question || "").toLowerCase().indexOf(query) !== -1 ||
            (b.text || "").toLowerCase().indexOf(query) !== -1 ||
            (b.refLabel || "").toLowerCase().indexOf(query) !== -1
          );
        });

        bookmarksList.innerHTML = "";
        if (filtered.length === 0) {
          bookmarksList.innerHTML = '<div style="font-size:0.86rem; color:var(--ink-500); padding:10px; text-align:center;">' +
            (state.bookmarks.length === 0
              ? "ابھی کوئی فتویٰ بک مارک نہیں کیا گیا۔ کسی بھی جواب کے نیچے «بک مارک» بٹن دبائیں۔"
              : "تلاش کے مطابق کوئی محفوظ فتویٰ نہیں ملا۔") +
            "</div>";
          return;
        }

        filtered.forEach(function (itemData) {
          const card = document.createElement("div");
          card.className = "bookmark-item";

          const meta = document.createElement("div");
          meta.className = "bookmark-meta";
          meta.innerHTML = "<span>" + escapeHtml(itemData.refLabel || "DARUL IFTA") + "</span><span>" + escapeHtml(itemData.savedAt || "") + "</span>";

          const q = document.createElement("div");
          q.className = "bookmark-q";
          q.textContent = itemData.question || "شرعی تحقیق";

          const prev = document.createElement("div");
          prev.className = "bookmark-preview";
          const plain = String(itemData.text || "").replace(/[#*`>_]/g, "").trim();
          prev.textContent = plain.length > 180 ? plain.slice(0, 180) + "..." : plain;

          const actions = document.createElement("div");
          actions.className = "bookmark-actions";

          const readBtn = document.createElement("button");
          readBtn.type = "button";
          readBtn.className = "btn-doc-action";
          readBtn.textContent = "مکمل پڑھیں";
          readBtn.addEventListener("click", function () {
            openBookmarkReader(itemData);
          });

          const copyBtn = document.createElement("button");
          copyBtn.type = "button";
          copyBtn.className = "btn-doc-action";
          copyBtn.textContent = "کاپی";
          copyBtn.addEventListener("click", function () {
            copyPlainText(itemData.text);
          });

          const cardBtn = document.createElement("button");
          cardBtn.type = "button";
          cardBtn.className = "btn-doc-action";
          cardBtn.textContent = "امج کارڈ";
          cardBtn.addEventListener("click", function () {
            openFatwaCardPreview(itemData.question, itemData.text, itemData.refLabel);
          });

          const delBtn = document.createElement("button");
          delBtn.type = "button";
          delBtn.className = "btn-mini-del";
          delBtn.textContent = "حذف";
          delBtn.addEventListener("click", function () {
            const idx = state.bookmarks.findIndex(function (b) { return b.id === itemData.id; });
            if (idx !== -1) {
              state.bookmarks.splice(idx, 1);
              saveBookmarksState();
              showToast("محفوظ فتویٰ حذف کر دیا گیا");
            }
          });

          actions.appendChild(readBtn);
          actions.appendChild(copyBtn);
          actions.appendChild(cardBtn);
          actions.appendChild(delBtn);

          card.appendChild(meta);
          card.appendChild(q);
          card.appendChild(prev);
          card.appendChild(actions);
          bookmarksList.appendChild(card);
        });
      }

      function openBookmarkReader(itemData) {
        state.activeBookmarkItem = itemData;
        bookmarkReaderTitle.textContent = itemData.refLabel || "محفوظ فتویٰ";
        bookmarkReaderQuestion.textContent = "سوال: " + (itemData.question || "شرعی تحقیق");
        bookmarkReaderBody.innerHTML = renderFatwaMarkdown(itemData.text || "");
        bookmarkReaderModal.classList.add("open");
      }

      function buildDynamicSystemPrompt() {
        let prompt = DARUL_IFTA_SYSTEM_PROMPT;
        const depth = answerDepthSelect ? answerDepthSelect.value : "full";
        if (depth === "short") {
          prompt += "\n\n=== اندازِ جواب کی ہدایت ===\nصارف نے «مختصر شرعی حکم» منتخب کیا ہے۔ پہلے واضح و قطعی شرعی حکم بیان کریں اور ہر اہم ماخذ سے چنیدہ مختصر مستند دلائل و حوالہ جات تحریر کریں تاکہ جواب جامع مگر مختصر رہے۔";
        } else if (depth === "hadith") {
          prompt += "\n\n=== اندازِ جواب کی ہدایت ===\nصارف نے «تحقیقِ روایت و واقعہ» منتخب کیا ہے۔ اس موضوع پر کتبِ احادیث، جرح و تعدیل، شروحات، سیرت و مناقبِ اولیاء اور حکایات کے اصولِ اہلسنت کے تحت تفصیلی اسنادی و تاریخی تحقیق پیش کریں۔";
        }
        const profile = state.memoryProfile.trim();
        const notes = state.memoryNotes;
        if (profile || notes.length > 0) {
          prompt += "\n\n=== صارف کی محفوظ کردہ معلومات اور مستقل ہدایات (Saved User Memory) ===";
          if (profile) {
            prompt += "\nصارف کا تعارف و ترجیحات: " + profile;
          }
          notes.forEach(function (n, idx) {
            prompt += "\n" + (idx + 1) + ". " + n;
          });
        }
        return prompt;
      }

      /* ==========================================================================
         BUILD ALL 9 SUGGESTIONS & ALL 9 TRAINING STEPS DYNAMICALLY
         ========================================================================== */
      function buildAllNineSuggestionsAndSteps() {
        suggestionChips.innerHTML = "";
        if (persistentNineChips) persistentNineChips.innerHTML = "";
        trainingStepsGrid.innerHTML = "";
        stepButtons = [];
        stepTags = [];

        ALL_NINE_PROMPTS.forEach(function (item) {
          const sugBtn = document.createElement("button");
          sugBtn.type = "button";
          sugBtn.className = "quick-card";
          sugBtn.setAttribute("data-prompt", item.prompt);
          sugBtn.innerHTML =
            '<span class="quick-card-num">MSG ' + item.step + " / " + TOTAL_TRAINING_STEPS + "</span>" +
            '<div class="quick-card-title">' + escapeHtml(item.shortTitle) + "</div>" +
            '<div class="quick-card-desc">' + escapeHtml(item.shortDesc) + "</div>";
          suggestionChips.appendChild(sugBtn);

          if (persistentNineChips) {
            const pillBtn = document.createElement("button");
            pillBtn.type = "button";
            pillBtn.className = "nine-pill-btn";
            pillBtn.setAttribute("data-prompt", item.prompt);
            pillBtn.innerHTML =
              '<span class="nine-pill-num">#' + item.step + "</span>" +
              "<span>" + escapeHtml(item.shortTitle) + "</span>";
            persistentNineChips.appendChild(pillBtn);
          }

          const stepBtn = document.createElement("button");
          stepBtn.type = "button";
          stepBtn.className = "step-card-btn locked";
          stepBtn.id = "stepBtn" + item.step;
          stepBtn.setAttribute("data-step", String(item.step));
          stepBtn.disabled = true;

          const topRow = document.createElement("div");
          topRow.className = "step-top-row";

          const titleSpan = document.createElement("span");
          titleSpan.className = "step-title";
          titleSpan.textContent = item.step + ". " + item.shortTitle;

          const tagSpan = document.createElement("span");
          tagSpan.className = "step-state-pill";
          tagSpan.id = "stepTag" + item.step;
          tagSpan.textContent = "Locked";

          topRow.appendChild(titleSpan);
          topRow.appendChild(tagSpan);

          const descSpan = document.createElement("span");
          descSpan.className = "step-desc";
          descSpan.textContent = item.shortDesc;

          stepBtn.appendChild(topRow);
          stepBtn.appendChild(descSpan);
          stepBtn.addEventListener("click", function () {
            handleTrainingStep(item.step);
          });

          trainingStepsGrid.appendChild(stepBtn);
          stepButtons.push(stepBtn);
          stepTags.push(tagSpan);
        });
      }

      /* ==========================================================================
         UTILITIES & BRIDGE HELPERS
         ========================================================================== */
      function showToast(message) {
        toastBanner.textContent = message;
        toastBanner.classList.add("show");
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(function () {
          toastBanner.classList.remove("show");
        }, 2800);
      }

      function getAndroidBridge() {
        return typeof window.AndroidBridge === "object" && window.AndroidBridge !== null
          ? window.AndroidBridge
          : null;
      }

      function getBridgeApiKey() {
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.getOpenRouterApiKey === "function") {
          try {
            const bridgeKey = (bridge.getOpenRouterApiKey() || "").trim();
            if (bridgeKey) return bridgeKey;
          } catch (_) {}
        }
        return "";
      }

      function getStoredApiKey() {
        try {
          const saved = (localStorage.getItem(STORAGE_KEY_API) || "").trim();
          if (saved) return saved;
        } catch (_) {}

        const bridgeKey = getBridgeApiKey();
        if (bridgeKey) return bridgeKey;
        return DEFAULT_OPENROUTER_API_KEY;
      }

      function normalizeModelId(modelId) {
        const m = String(modelId || "").trim();
        if (!m) return DEFAULT_OPENROUTER_MODEL;
        if (DEAD_FREE_MODELS[m]) return "openrouter/free";
        return m;
      }

      function getStoredModel() {
        try {
          const saved = (localStorage.getItem(STORAGE_KEY_MODEL) || "").trim();
          if (saved) return normalizeModelId(saved);
        } catch (_) {}
        return DEFAULT_OPENROUTER_MODEL;
      }

      function isAutoBridgeKeyActive() {
        return Boolean(getBridgeApiKey());
      }

      function refreshApiStatusIndicator() {
        const hasKey = Boolean(getStoredApiKey());
        const bridged = isAutoBridgeKeyActive();
        apiStatusDot.classList.toggle("ready", hasKey);
        if (headerLiveDot) {
          headerLiveDot.classList.toggle("warn", !hasKey);
        }
        if (headerStatusText) {
          if (bridged) {
            headerStatusText.textContent = "AI خودکار منسلک ہے (آن لائن)";
          } else if (hasKey) {
            headerStatusText.textContent = "OpenRouter API منسلک ہے (آن لائن)";
          } else {
            headerStatusText.textContent = "API Key درکار ہے (سیٹنگز کھولیں)";
          }
        }
      }

      function escapeHtml(text) {
        return String(text)
          .replace(/&/g, "&amp;")
          .replace(/</g, "&lt;")
          .replace(/>/g, "&gt;")
          .replace(/"/g, "&quot;")
          .replace(/'/g, "&#39;");
      }

      function formatInlineMarkdown(escapedLine) {
        let out = escapedLine;
        out = out.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, function (_, label, url) {
          return '<a href="' + url + '" target="_blank" rel="noopener noreferrer">' + label + "</a>";
        });
        out = out.replace(/\*\*([^*]+)\*\*/g, "<strong>$1</strong>");
        out = out.replace(/`([^`]+)`/g, "<code>$1</code>");
        return out;
      }

      function renderFatwaMarkdown(rawText) {
        const lines = String(rawText || "").replace(/\r\n/g, "\n").split("\n");
        let html = "";
        let inUl = false;
        let inOl = false;

        function closeLists() {
          if (inUl) { html += "</ul>"; inUl = false; }
          if (inOl) { html += "</ol>"; inOl = false; }
        }

        for (let i = 0; i < lines.length; i++) {
          const line = lines[i].trim();

          if (!line) {
            closeLists();
            continue;
          }

          if (/^[-*_]{3,}$/.test(line)) {
            closeLists();
            html += "<hr />";
            continue;
          }

          if (line.startsWith("### ") || line.startsWith("## ") || line.startsWith("# ")) {
            closeLists();
            const headingText = line.replace(/^#{1,4}\s+/, "");
            html += "<h3>" + formatInlineMarkdown(escapeHtml(headingText)) + "</h3>";
            continue;
          }

          if (line.startsWith(">")) {
            closeLists();
            const quoteText = line.replace(/^>\s?/, "");
            html += "<blockquote>" + formatInlineMarkdown(escapeHtml(quoteText)) + "</blockquote>";
            continue;
          }

          const ulMatch = line.match(/^[-*•]\s+(.+)$/);
          if (ulMatch) {
            if (inOl) { html += "</ol>"; inOl = false; }
            if (!inUl) { html += "<ul>"; inUl = true; }
            html += "<li>" + formatInlineMarkdown(escapeHtml(ulMatch[1])) + "</li>";
            continue;
          }

          const olMatch = line.match(/^\d+[.)]\s+(.+)$/);
          if (olMatch) {
            if (inUl) { html += "</ul>"; inUl = false; }
            if (!inOl) { html += "<ol>"; inOl = true; }
            html += "<li>" + formatInlineMarkdown(escapeHtml(olMatch[1])) + "</li>";
            continue;
          }

          closeLists();
          html += "<p>" + formatInlineMarkdown(escapeHtml(line)) + "</p>";
        }

        closeLists();
        return html || "<p>" + escapeHtml(rawText) + "</p>";
      }

      function copyPlainText(text) {
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.copyText === "function") {
          try {
            bridge.copyText(text);
            showToast("مکمل فتویٰ کاپی کر لیا گیا");
            return;
          } catch (_) {}
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(function () {
            showToast("مکمل فتویٰ کاپی کر لیا گیا");
          }).catch(function () {
            fallbackCopy(text);
          });
        } else {
          fallbackCopy(text);
        }
      }

      function fallbackCopy(text) {
        const ta = document.createElement("textarea");
        ta.value = text;
        ta.style.position = "fixed";
        ta.style.opacity = "0";
        document.body.appendChild(ta);
        ta.select();
        try {
          document.execCommand("copy");
          showToast("مکمل فتویٰ کاپی کر لیا گیا");
        } catch (_) {
          showToast("کاپی کرنے میں دشواری پیش آئی");
        }
        document.body.removeChild(ta);
      }

      function shareToWhatsApp(text) {
        const formatted = "*دارالافتاء اہلسنت (دعوتِ اسلامی) — شرعی رہنمائی*\n\n" + text + "\n\n— مزید تصدیق: https://www.daruliftaahlesunnat.net";
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.shareWhatsApp === "function") {
          try {
            bridge.shareWhatsApp(formatted);
            return;
          } catch (_) {}
        }
        const url = "https://wa.me/?text=" + encodeURIComponent(formatted);
        window.open(url, "_blank", "noopener,noreferrer");
      }

      function scrollCardIntoViewTop(card) {
        if (!card) return;
        requestAnimationFrame(function () {
          requestAnimationFrame(function () {
            card.scrollIntoView({ behavior: "smooth", block: "start" });
          });
        });
      }

      function dismissSoftKeyboard() {
        if (document.activeElement && typeof document.activeElement.blur === "function") {
          document.activeElement.blur();
        }
      }

      /* ==========================================================================
         IMAGE ATTACHMENT & COMPRESSION
         ========================================================================== */
      function processSelectedImage(file, targetMode) {
        if (!file) return;
        if (!file.type || !file.type.startsWith("image/")) {
          showToast("براہِ کرم صرف تصویر (JPG, PNG, WEBP) منتخب کریں");
          return;
        }

        const reader = new FileReader();
        reader.onload = function (ev) {
          const rawDataUrl = ev.target.result;
          const img = new Image();
          img.onload = function () {
            const maxDim = 1600;
            let w = img.width;
            let h = img.height;
            if (w > maxDim || h > maxDim) {
              if (w >= h) {
                h = Math.round((h * maxDim) / w);
                w = maxDim;
              } else {
                w = Math.round((w * maxDim) / h);
                h = maxDim;
              }
            }
            const canvas = document.createElement("canvas");
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext("2d");
            ctx.drawImage(img, 0, 0, w, h);
            const compressedUrl = canvas.toDataURL("image/jpeg", 0.86);
            setAttachment(targetMode, {
              dataUrl: compressedUrl,
              name: file.name || "document-photo.jpg",
              mimeType: "image/jpeg"
            });
          };
          img.onerror = function () {
            setAttachment(targetMode, {
              dataUrl: rawDataUrl,
              name: file.name || "document-photo.jpg",
              mimeType: file.type || "image/jpeg"
            });
          };
          img.src = rawDataUrl;
        };
        reader.readAsDataURL(file);
      }

      function setAttachment(mode, payload) {
        if (mode === "open") {
          state.openAttachment = payload;
          if (payload) {
            openAttachmentThumb.src = payload.dataUrl;
            openAttachmentName.textContent = payload.name;
            openAttachmentBar.classList.add("visible");
          } else {
            openAttachmentThumb.removeAttribute("src");
            openAttachmentBar.classList.remove("visible");
            openFileInput.value = "";
          }
        } else {
          state.trainingAttachment = payload;
          if (payload) {
            trainingAttachmentThumb.src = payload.dataUrl;
            trainingAttachmentName.textContent = payload.name;
            trainingAttachmentBar.classList.add("visible");
          } else {
            trainingAttachmentThumb.removeAttribute("src");
            trainingAttachmentBar.classList.remove("visible");
            trainingFileInput.value = "";
          }
        }
      }

      /* ==========================================================================
         FEED RENDERING (PRO-LEVEL FATWA DOCUMENT CARDS)
         ========================================================================== */
      function detectFatwaCategory(text, questionText) {
        const hay = String((questionText || "") + " " + (text || ""));
        if (/(نماز|وضو|غسل|تیمم|طہارت|قصر|سفر|امامت|اذان|تراویح|جمعہ)/.test(hay)) return "عبادات و طہارت";
        if (/(زکوٰۃ|زکواۃ|روزہ|فطرانہ|فدیہ|اعتکاف|حج|عمرہ|قربانی|نصاب)/.test(hay)) return "زکوٰۃ، صوم و حج";
        if (/(نکاح|طلاق|خلع|عدت|ولیمہ|مہر|رضاعت|وراثت|ترکہ|نان نفقہ)/.test(hay)) return "عائلی و وراثت";
        if (/(کاروبار|سود|بینک|خرید|فروخت|تجارت|کرایہ|حلال|حرام|مضاربت|شراکت)/.test(hay)) return "معاملات و معیشت";
        if (/(ملا جامی|کرامت|اولیاء|حکایت|واقعہ|عقیدہ|ایمان|بدعت|شرک|میلاد|ایصال)/.test(hay)) return "عقائد، سیرت و مناقب";
        return "تحقیقی فتویٰ";
      }

      function estimateReadingMinutes(text) {
        const words = String(text || "").trim().split(/\s+/).filter(Boolean).length;
        return Math.max(1, Math.round(words / 130));
      }

      function appendMessage(feedEl, options) {
        const role = options.role;
        const text = options.text || "";
        const imageUrl = options.imageUrl || null;
        const badgeLabel = options.badgeLabel || "";
        const includeBismillah = Boolean(options.includeBismillah);
        const includeActions = Boolean(options.includeActions);
        const allowSaveMemory = options.allowSaveMemory !== false && role !== "error" && Boolean(text.trim());
        const showSettingsAction = Boolean(options.showSettingsAction);
        const skipScroll = Boolean(options.skipScroll);

        const card = document.createElement("article");
        card.className = "entry-card " + (role === "user" ? "user" : role === "error" ? "ai error-card" : "ai");

        const header = document.createElement("div");
        header.className = "entry-header";

        const roleWrap = document.createElement("span");
        roleWrap.className = "entry-role";
        if (role === "user") {
          roleWrap.innerHTML =
            '<svg class="svg-icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>' +
            "<span>سائل کا سوال / دستاویز</span>";
        } else if (role === "error") {
          roleWrap.innerHTML =
            '<svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' +
            "<span>تکنیکی / API تنبیہ</span>";
        } else {
          roleWrap.innerHTML =
            '<svg class="svg-icon" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>' +
            "<span>تحقیقی جواب — دارالافتاء اہلسنت</span>";
        }

        const stampWrap = document.createElement("span");
        stampWrap.className = "entry-stamp";
        const refNo = options.refLabel || (role === "ai" ? "DARUL IFTA · REF-" + (++state.fatwaSeq) : "");
        const stampText = badgeLabel || (role === "user" ? "INQUIRY" : role === "error" ? "ACTION REQUIRED" : refNo);

        if (role === "ai" && includeActions) {
          const catSpan = document.createElement("span");
          catSpan.className = "cat-pill";
          catSpan.textContent = detectFatwaCategory(text, options.questionText);
          stampWrap.appendChild(catSpan);

          const readSpan = document.createElement("span");
          readSpan.className = "readtime-pill";
          readSpan.textContent = "~" + estimateReadingMinutes(text) + " منٹ مطالعہ";
          stampWrap.appendChild(readSpan);
        }

        const stampBadge = document.createElement("span");
        stampBadge.className = "stamp-badge";
        stampBadge.textContent = stampText;
        stampWrap.appendChild(stampBadge);

        header.appendChild(roleWrap);
        header.appendChild(stampWrap);
        card.appendChild(header);

        const body = document.createElement("div");
        body.className = "entry-body";

        if (role === "user") {
          if (text) {
            const p = document.createElement("div");
            p.className = "user-text";
            p.textContent = text;
            body.appendChild(p);
          }
          if (imageUrl) {
            const imgWrap = document.createElement("div");
            imgWrap.className = "user-attached-image-wrap";
            imgWrap.title = "بڑی تصویر دیکھنے کے لیے کلک کریں";
            const img = document.createElement("img");
            img.className = "user-attached-image";
            img.src = imageUrl;
            img.alt = "Attached photo for Shariah review";
            imgWrap.addEventListener("click", function () {
              openLightbox(imageUrl);
            });
            imgWrap.appendChild(img);
            body.appendChild(imgWrap);
          }
        } else {
          const doc = document.createElement("div");
          doc.className = "fatwa-document";
          if (includeBismillah) {
            const bis = document.createElement("div");
            bis.className = "fatwa-bismillah";
            bis.textContent = "بِسْمِ اللّٰہِ الرَّحْمٰنِ الرَّحِیْمِ";
            doc.appendChild(bis);
          }
          const contentWrap = document.createElement("div");
          contentWrap.innerHTML = renderFatwaMarkdown(text);
          doc.appendChild(contentWrap);
          body.appendChild(doc);
        }

        card.appendChild(body);

        if (includeActions || showSettingsAction || allowSaveMemory) {
          const footer = document.createElement("div");
          footer.className = "fatwa-footer-actions";

          if (showSettingsAction) {
            const cfgBtn = document.createElement("button");
            cfgBtn.type = "button";
            cfgBtn.className = "btn-doc-action";
            cfgBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l-.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>' +
              "<span>API Settings کھولیں</span>";
            cfgBtn.addEventListener("click", openSettingsModal);
            footer.appendChild(cfgBtn);
          }

          if (includeActions) {
            const copyBtn = document.createElement("button");
            copyBtn.type = "button";
            copyBtn.className = "btn-doc-action";
            copyBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>' +
              "<span>کاپی</span>";
            copyBtn.addEventListener("click", function () {
              copyPlainText(text);
            });

            const speakBtn = document.createElement("button");
            speakBtn.type = "button";
            speakBtn.className = "btn-doc-action";
            speakBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>' +
              "<span>سنیں</span>";
            speakBtn.addEventListener("click", function () {
              toggleSpeakFatwa(text, speakBtn);
            });

            const cardBtn = document.createElement("button");
            cardBtn.type = "button";
            cardBtn.className = "btn-doc-action";
            cardBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>' +
              "<span>امج کارڈ</span>";
            cardBtn.addEventListener("click", function () {
              openFatwaCardPreview(options.questionText || "", text, stampText);
            });

            const waBtn = document.createElement("button");
            waBtn.type = "button";
            waBtn.className = "btn-doc-action";
            waBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>' +
              "<span>واٹس ایپ</span>";
            waBtn.addEventListener("click", function () {
              shareToWhatsApp(text);
            });

            const verifyBtn = document.createElement("button");
            verifyBtn.type = "button";
            verifyBtn.className = "btn-doc-action";
            verifyBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>' +
              "<span>دارالافتاء پر تصدیق</span>";
            verifyBtn.addEventListener("click", function () {
              verifyOnDarulIftaSite(options.questionText || text);
            });

            const bookmarkedInitially = isFatwaBookmarked(text);
            const bmBtn = document.createElement("button");
            bmBtn.type = "button";
            bmBtn.className = "btn-doc-action" + (bookmarkedInitially ? " active" : "");
            bmBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>' +
              "<span>" + (bookmarkedInitially ? "محفوظ شدہ ✓" : "بک مارک") + "</span>";
            bmBtn.addEventListener("click", function () {
              const saved = toggleBookmarkFatwa(options.questionText || "", text, stampText);
              bmBtn.classList.toggle("active", saved);
              bmBtn.querySelector("span").textContent = saved ? "محفوظ شدہ ✓" : "بک مارک";
            });

            const printBtn = document.createElement("button");
            printBtn.type = "button";
            printBtn.className = "btn-doc-action";
            printBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>' +
              "<span>پرنٹ / PDF</span>";
            printBtn.addEventListener("click", function () {
              window.print();
            });

            const summaryBtn = document.createElement("button");
            summaryBtn.type = "button";
            summaryBtn.className = "btn-doc-action";
            summaryBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="18" x2="12" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>' +
              "<span>مختصر خلاصہ</span>";
            summaryBtn.addEventListener("click", function () {
              switchTab("pageOpenChat");
              handleOpenQuestion("حوالہ (" + stampText + ") میں دیے گئے اس شرعی جواب کا 4 مختصر اور جامع نکات میں سادہ اردو خلاصہ تحریر فرمائیں۔");
            });

            const followBtn = document.createElement("button");
            followBtn.type = "button";
            followBtn.className = "btn-doc-action";
            followBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>' +
              "<span>فالو اپ سوال</span>";
            followBtn.addEventListener("click", function () {
              switchTab("pageOpenChat");
              openChatInput.value = "حوالہ (" + stampText + ") کے تسلسل میں میرا مزید سوال یہ ہے: ";
              openChatInput.focus();
              window.scrollTo({ top: 0, behavior: "smooth" });
            });

            const readerBtn = document.createElement("button");
            readerBtn.type = "button";
            readerBtn.className = "btn-doc-action";
            readerBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><path d="M15 3h6v6"/><path d="M9 21H3v-6"/><path d="M21 3l-7 7"/><path d="M3 21l7-7"/></svg>' +
              "<span>فل اسکرین مطالعہ</span>";
            readerBtn.addEventListener("click", function () {
              openBookmarkReader({
                question: options.questionText || "شرعی استفتاء / تحقیق",
                text: text,
                refLabel: stampText
              });
            });

            footer.appendChild(copyBtn);
            footer.appendChild(speakBtn);
            footer.appendChild(readerBtn);
            footer.appendChild(summaryBtn);
            footer.appendChild(followBtn);
            footer.appendChild(cardBtn);
            footer.appendChild(waBtn);
            footer.appendChild(verifyBtn);
            footer.appendChild(bmBtn);
            footer.appendChild(printBtn);
          }

          if (allowSaveMemory) {
            const memBtn = document.createElement("button");
            memBtn.type = "button";
            memBtn.className = "btn-doc-action";
            memBtn.innerHTML =
              '<svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>' +
              "<span>معلومات میں محفوظ</span>";
            memBtn.addEventListener("click", function () {
              const snippet = text.length > 550 ? text.slice(0, 550) + "..." : text;
              addMemoryNote(snippet);
            });
            footer.appendChild(memBtn);
          }

          card.appendChild(footer);
        }

        feedEl.appendChild(card);
        if (!skipScroll) {
          scrollCardIntoViewTop(card);
        }
        return card;
      }

      function appendLoadingCard(feedEl, labelText) {
        const loader = document.createElement("div");
        loader.className = "research-loader";
        loader.innerHTML = '<div class="spinner" aria-hidden="true"></div><span>' + escapeHtml(labelText) + "</span>";
        feedEl.appendChild(loader);
        scrollCardIntoViewTop(loader);
        return loader;
      }

      /* ==========================================================================
         OPENROUTER CHAT COMPLETIONS API CLIENT (NATIVE OKHTTP BRIDGE + FETCH FALLBACK)
         ========================================================================== */
      const pendingAndroidRequests = {};
      let androidReqSeq = 0;

      window.__onAndroidOpenRouterResult = function (rawJsonString) {
        try {
          const parsed = typeof rawJsonString === "string" ? JSON.parse(rawJsonString) : rawJsonString;
          const reqId = parsed && parsed.requestId;
          const resolver = reqId ? pendingAndroidRequests[reqId] : null;
          if (resolver) {
            delete pendingAndroidRequests[reqId];
            clearTimeout(resolver.timer);
            resolver.resolve(parsed);
          }
        } catch (_) {}
      };

      async function performOpenRouterTransport(apiKey, payloadObj) {
        const cleanKey = (apiKey || "").trim();
        const payloadJson = JSON.stringify(payloadObj);
        const bridge = getAndroidBridge();

        if (bridge && typeof bridge.callOpenRouter === "function") {
          return await new Promise(function (resolve, reject) {
            const reqId = "or_req_" + (++androidReqSeq) + "_" + Date.now();
            const timer = setTimeout(function () {
              if (pendingAndroidRequests[reqId]) {
                delete pendingAndroidRequests[reqId];
                reject(new Error("نیٹ ورک ٹائم آؤٹ: OpenRouter سرور سے مقررہ وقت میں جواب موصول نہیں ہوا۔"));
              }
            }, 130000);

            pendingAndroidRequests[reqId] = { resolve: resolve, reject: reject, timer: timer };
            try {
              bridge.callOpenRouter(reqId, cleanKey, payloadJson);
            } catch (bridgeErr) {
              clearTimeout(timer);
              delete pendingAndroidRequests[reqId];
              reject(bridgeErr);
            }
          });
        }

        const controller = typeof AbortController === "function" ? new AbortController() : null;
        const fetchTimer = controller
          ? setTimeout(function () { controller.abort(); }, 120000)
          : null;

        try {
          const response = await fetch(OPENROUTER_ENDPOINT, {
            method: "POST",
            signal: controller ? controller.signal : undefined,
            headers: {
              "Content-Type": "application/json",
              "Authorization": "Bearer " + cleanKey,
              "HTTP-Referer": "https://www.daruliftaahlesunnat.net",
              "X-Title": "Darul Ifta Ahlesunnat Official Platform"
            },
            body: payloadJson
          });
          const bodyText = await response.text();
          return {
            ok: response.ok,
            status: response.status,
            body: bodyText
          };
        } catch (netErr) {
          return {
            ok: false,
            status: 0,
            body: "",
            error: netErr && netErr.name === "AbortError"
              ? "Request timed out"
              : (netErr && netErr.message ? netErr.message : "Network connection failed")
          };
        } finally {
          if (fetchTimer) clearTimeout(fetchTimer);
        }
      }

      function extractAssistantText(data) {
        const choice = data && Array.isArray(data.choices) ? data.choices[0] : null;
        const msg = choice && choice.message ? choice.message : null;
        if (!msg) return "";

        if (typeof msg.content === "string" && msg.content.trim()) {
          return msg.content.trim();
        }
        if (Array.isArray(msg.content)) {
          const joined = msg.content
            .map(function (part) {
              if (typeof part === "string") return part;
              if (part && typeof part.text === "string") return part.text;
              return "";
            })
            .join("\n")
            .trim();
          if (joined) return joined;
        }
        if (typeof msg.reasoning === "string" && msg.reasoning.trim()) {
          return msg.reasoning.trim();
        }
        if (typeof msg.reasoning_content === "string" && msg.reasoning_content.trim()) {
          return msg.reasoning_content.trim();
        }
        return "";
      }

      let cachedLiveFreeModels = null;
      let cachedLiveFreeModelsAt = 0;

      function isFreeModelId(modelId) {
        const m = String(modelId || "").trim();
        return m === "openrouter/free" || /:free$/i.test(m);
      }

      async function fetchLiveFreeModels(hasImage) {
        const now = Date.now();
        if (cachedLiveFreeModels && (now - cachedLiveFreeModelsAt) < 600000) {
          return hasImage ? cachedLiveFreeModels.vision : cachedLiveFreeModels.text;
        }
        const controller = typeof AbortController === "function" ? new AbortController() : null;
        const timer = controller ? setTimeout(function () { controller.abort(); }, 6000) : null;
        try {
          const res = await fetch(OPENROUTER_MODELS_ENDPOINT, {
            method: "GET",
            signal: controller ? controller.signal : undefined
          });
          if (!res.ok) return [];
          const json = await res.json();
          const list = json && Array.isArray(json.data) ? json.data : [];
          const textFree = [];
          const visionFree = [];

          const scored = list.filter(function (item) {
            if (!item || !item.id || DEAD_FREE_MODELS[item.id]) return false;
            if (item.id === "openrouter/free") return false;
            const p = item.pricing || {};
            const isZeroPrice = String(p.prompt) === "0" && String(p.completion) === "0";
            return /:free$/i.test(item.id) || isZeroPrice;
          });

          scored.sort(function (a, b) {
            const pref = /deepseek|qwen|gemini|llama|gemma|mistral/i;
            const as = (pref.test(a.id) ? 2 : 0) + ((Number(a.context_length) || 0) >= 32000 ? 1 : 0);
            const bs = (pref.test(b.id) ? 2 : 0) + ((Number(b.context_length) || 0) >= 32000 ? 1 : 0);
            return bs - as;
          });

          for (let i = 0; i < scored.length; i++) {
            const item = scored[i];
            const mods = item.architecture && Array.isArray(item.architecture.input_modalities)
              ? item.architecture.input_modalities
              : [];
            if (mods.indexOf("image") !== -1 && visionFree.length < 6) {
              visionFree.push(item.id);
            }
            if (textFree.length < 6) {
              textFree.push(item.id);
            }
            if (visionFree.length >= 6 && textFree.length >= 6) break;
          }

          cachedLiveFreeModels = { text: textFree, vision: visionFree };
          cachedLiveFreeModelsAt = now;
          return hasImage ? visionFree : textFree;
        } catch (_) {
          return [];
        } finally {
          if (timer) clearTimeout(timer);
        }
      }

      function buildCandidateModels(primaryModel, hasImage, extraFreeModels) {
        const cleanPrimary = normalizeModelId(primaryModel);
        const liveFree = Array.isArray(extraFreeModels) ? extraFreeModels : [];
        const preferFreeFirst = isFreeModelId(cleanPrimary);

        const paidList = [
          "google/gemini-2.5-flash",
          "google/gemini-2.0-flash-001",
          "openai/gpt-4o-mini"
        ];
        const freeList = ["openrouter/free"].concat(liveFree);

        const fallbacks = preferFreeFirst
          ? [cleanPrimary].concat(freeList, paidList)
          : [cleanPrimary].concat(paidList, freeList);

        const seen = {};
        const out = [];
        for (let i = 0; i < fallbacks.length; i++) {
          const m = (fallbacks[i] || "").trim();
          if (m && !DEAD_FREE_MODELS[m] && !seen[m]) {
            seen[m] = true;
            out.push(m);
          }
        }
        return out;
      }

      function buildTrimmedMessages(historyArray, userMessageContent, maxItems, maxTotalChars) {
        const sysMsg = { role: "system", content: buildDynamicSystemPrompt() };
        const arr = Array.isArray(historyArray) ? historyArray : [];
        const sliceStart = Math.max(0, arr.length - maxItems);
        const recent = [];
        let totalChars = 0;

        for (let i = arr.length - 1; i >= sliceStart; i--) {
          const item = arr[i];
          if (!item || !item.role || !item.content) continue;
          let content = String(item.content);
          if (content.length > 2400) {
            content = content.slice(0, 2400) + "\n...[مختصر شدہ]";
          }
          if (totalChars + content.length > maxTotalChars && recent.length > 0) {
            break;
          }
          totalChars += content.length;
          recent.unshift({ role: item.role, content: content });
        }

        return [sysMsg].concat(recent, [{ role: "user", content: userMessageContent }]);
      }

      function parseAffordableTokens(errMsg) {
        const match = String(errMsg || "").match(/can only afford\s+(\d+)/i);
        return match ? parseInt(match[1], 10) : null;
      }

      async function callOpenRouterApi(historyArray, userText, imageDataUrl) {
        const apiKey = getStoredApiKey();
        if (!apiKey) {
          const err = new Error(
            "OpenRouter API Key درج نہیں ہے۔ براہِ کرم نیچے «API Settings کھولیں» بٹن پر کلک کر کے اپنی API کلید (sk-or-v1-...) محفوظ کریں۔"
          );
          err.isMissingKey = true;
          openSettingsModal();
          throw err;
        }

        const primaryModel = getStoredModel();
        const hasImage = Boolean(imageDataUrl);
        const promptText = userText || (imageDataUrl
          ? "براہِ کرم اس منسلک تصویر میں موجود تمام تحریر کو غور سے پڑھ کر نقل کریں اور فقہِ حنفی و فتاویٰ دارالافتاء اہلسنت کی روشنی میں مکمل شرعی حکم و کثیر مستند دلائل تحریر فرمائیں۔"
          : "");

        const userMessageContent = imageDataUrl
          ? [
              { type: "text", text: promptText },
              { type: "image_url", image_url: { url: imageDataUrl } }
            ]
          : promptText;

        const candidateModels = buildCandidateModels(primaryModel, hasImage, []);
        const triedSet = {};
        let liveFreeFetched = false;
        let creditsExhausted = false;
        let lastErrorMessage = "OpenRouter API سے رابطہ ممکن نہیں ہو سکا۔";

        for (let mIdx = 0; mIdx < candidateModels.length; mIdx++) {
          const model = candidateModels[mIdx];
          if (triedSet[model]) continue;
          if (creditsExhausted && !isFreeModelId(model)) continue;

          if (isFreeModelId(model) && !liveFreeFetched) {
            liveFreeFetched = true;
            const discovered = await fetchLiveFreeModels(hasImage);
            for (let d = 0; d < discovered.length; d++) {
              if (candidateModels.indexOf(discovered[d]) === -1) {
                candidateModels.push(discovered[d]);
              }
            }
          }

          triedSet[model] = true;

          let maxTokens = isFreeModelId(model) ? 2500 : 4096;
          let maxHistoryItems = 8;
          let maxHistoryChars = 10000;
          let modelAttempts = 0;

          while (modelAttempts < 3) {
            modelAttempts++;
            const messages = buildTrimmedMessages(historyArray, userMessageContent, maxHistoryItems, maxHistoryChars);
            const payload = {
              model: model,
              messages: messages,
              temperature: 0.25,
              max_tokens: maxTokens
            };

            const res = await performOpenRouterTransport(apiKey, payload);
            if (!res || res.status === 0) {
              lastErrorMessage = "انٹرنیٹ یا سرور سے رابطہ نہ ہو سکا: " + ((res && res.error) || "Network Error");
              throw new Error(lastErrorMessage);
            }

            let data = null;
            try {
              data = res.body ? JSON.parse(res.body) : null;
            } catch (_) {
              data = null;
            }

            const wrappedError = data && data.error ? data.error : null;
            const choiceError = data && Array.isArray(data.choices) && data.choices[0] && data.choices[0].error
              ? data.choices[0].error
              : null;
            const errObj = wrappedError || choiceError;

            if (!res.ok || errObj) {
              const rawMsg = (errObj && errObj.message) ? errObj.message : ("HTTP " + res.status);
              const errCode = Number((errObj && errObj.code) || res.status || 0);
              lastErrorMessage = "OpenRouter Error (" + errCode + " · " + model + "): " + rawMsg;

              if (errCode === 401 || errCode === 403 || /invalid api key|user not found|unauthorized/i.test(rawMsg)) {
                const authErr = new Error(
                  "آپ کی OpenRouter API Key غلط یا غیر فعال ہے (" + rawMsg + ")۔ براہِ کرم API Settings میں درست کلید درج کریں۔"
                );
                authErr.isMissingKey = true;
                throw authErr;
              }

              if (errCode === 402 || /more credits|fewer max_tokens|afford/i.test(rawMsg)) {
                const affordable = parseAffordableTokens(rawMsg);
                if (affordable !== null && affordable >= 320 && maxTokens > affordable - 48) {
                  maxTokens = Math.max(256, affordable - 48);
                  maxHistoryItems = 4;
                  maxHistoryChars = 4500;
                  continue;
                }
                if (!isFreeModelId(model)) {
                  creditsExhausted = true;
                  if (!liveFreeFetched) {
                    liveFreeFetched = true;
                    const discoveredOn402 = await fetchLiveFreeModels(hasImage);
                    for (let k = 0; k < discoveredOn402.length; k++) {
                      if (candidateModels.indexOf(discoveredOn402[k]) === -1) {
                        candidateModels.push(discoveredOn402[k]);
                      }
                    }
                  }
                }
                break;
              }

              if (/context length|maximum context|too many tokens|reduce the length/i.test(rawMsg) && maxHistoryItems > 2) {
                maxHistoryItems = 2;
                maxHistoryChars = 3200;
                maxTokens = Math.min(maxTokens, 1800);
                continue;
              }

              if (errCode === 429) {
                await new Promise(function (resolve) { setTimeout(resolve, 550); });
                break;
              }

              if (errCode === 404 || errCode === 502 || errCode === 503 || errCode === 400) {
                break;
              }

              throw new Error(lastErrorMessage);
            }

            const replyText = extractAssistantText(data);
            if (replyText) {
              historyArray.push({ role: "user", content: imageDataUrl ? promptText + " [تصویر منسلک کی گئی]" : promptText });
              historyArray.push({ role: "assistant", content: replyText });
              return replyText;
            }

            lastErrorMessage = "ماڈل (" + model + ") کی جانب سے خالی جواب موصول ہوا۔";
            break;
          }
        }

        throw new Error(lastErrorMessage);
      }

      /* ==========================================================================
         PAGE 1: OPEN EMERGENCY FATWA DESK HANDLER + AUTO-SAVE
         ========================================================================== */
      function restoreOpenChat() {
        const saved = safeGetJson(STORAGE_KEY_OPEN_STATE, null);
        if (!saved || !Array.isArray(saved.records) || saved.records.length === 0) {
          return;
        }
        state.openHistory = Array.isArray(saved.history) ? saved.history : [];
        state.openRecords = saved.records;
        if (typeof saved.fatwaSeq === "number") {
          state.fatwaSeq = saved.fatwaSeq;
        }
        if (openWelcomeCard) {
          openWelcomeCard.style.display = "block";
        }
        state.openRecords.forEach(function (rec) {
          appendMessage(openChatFeed, Object.assign({}, rec, { skipScroll: true }));
        });
      }

      async function handleOpenQuestion(customPrompt) {
        if (state.openBusy) {
          showToast("پہلے سوال کا جواب مکمل ہو رہا ہے، براہِ کرم انتظار فرمائیں...");
          return;
        }

        const typedText = (typeof customPrompt === "string" ? customPrompt : openChatInput.value).trim();
        const attached = state.openAttachment;

        if (!typedText && !attached) {
          showToast("براہِ کرم اپنا سوال لکھیں یا تصویر منسلک کریں");
          return;
        }

        dismissSoftKeyboard();

        const displayQuestion = typedText || "منسلک تصویر / دستاویز کی شرعی تحقیق";
        const userRecord = {
          role: "user",
          text: displayQuestion,
          imageUrl: attached ? attached.dataUrl : null,
          badgeLabel: attached ? "TEXT + PHOTO" : "INQUIRY"
        };
        appendMessage(openChatFeed, userRecord);
        state.openRecords.push(userRecord);
        saveOpenState();

        if (typeof customPrompt !== "string") {
          openChatInput.value = "";
          try { localStorage.removeItem(STORAGE_KEY_OPEN_DRAFT); } catch (_) {}
        }
        setAttachment("open", null);

        state.openBusy = true;
        openSendBtn.disabled = true;
        openAttachBtn.disabled = true;
        if (openVoiceBtn) openVoiceBtn.disabled = true;

        const loader = appendLoadingCard(
          openChatFeed,
          "دارالافتاء اہلسنت کے اصولوں و مستند کتب کی روشنی میں تفصیلی تحقیق جاری ہے..."
        );

        try {
          const reply = await callOpenRouterApi(
            state.openHistory,
            typedText,
            attached ? attached.dataUrl : null
          );
          loader.remove();
          const aiRecord = {
            role: "ai",
            text: reply,
            questionText: displayQuestion,
            includeBismillah: true,
            includeActions: true,
            refLabel: "DARUL IFTA · REF-" + (++state.fatwaSeq)
          };
          appendMessage(openChatFeed, aiRecord);
          state.openRecords.push(aiRecord);
          saveOpenState();
        } catch (err) {
          loader.remove();
          appendMessage(openChatFeed, {
            role: "error",
            text: err.message || "نامعلوم خرابی پیش آئی۔",
            showSettingsAction: Boolean(err.isMissingKey)
          });
        } finally {
          state.openBusy = false;
          openSendBtn.disabled = false;
          openAttachBtn.disabled = false;
          if (openVoiceBtn) openVoiceBtn.disabled = false;
        }
      }

      /* ==========================================================================
         PAGE 2: SEQUENTIAL 9-STEP TRAINING MODE HANDLER + AUTO-SAVE
         ========================================================================== */
      function renderDefaultTrainingNotice(customText) {
        trainingChatFeed.innerHTML =
          '<article class="entry-card ai">' +
          '  <div class="entry-header">' +
          '    <span class="entry-role">' +
          '      <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>' +
          "      <span>تربیتی و مقفل موڈ (All 9 Steps Protocol)</span>" +
          "    </span>" +
          '    <span class="entry-stamp"><span class="stamp-badge">STEP 1 PENDING</span></span>' +
          "  </div>" +
          '  <div class="entry-body"><div class="fatwa-document"><p>' +
          escapeHtml(customText || "یہ صفحہ تمام 9 تربیتی و اصولی پیغامات کے لیے ہے۔ براہِ کرم مرحلہ 1 سے مرحلہ 9 تک ترتیب وار بھیجیں؛ مکمل ہونے پر سوال کا خانہ خود بخود کھل جائے گا اور آپ کی تمام معلومات محفوظ رہیں گی۔") +
          "  </p></div></div>" +
          "</article>";
      }

      function restoreTrainingState() {
        const saved = safeGetJson(STORAGE_KEY_TRAINING_STATE, null);
        if (!saved) {
          renderDefaultTrainingNotice();
          return;
        }
        state.trainingCompletedStep = Number(saved.completedStep) || 0;
        state.trainingUnlocked = Boolean(saved.unlocked);
        state.trainingHistory = Array.isArray(saved.history) ? saved.history : [];
        state.trainingRecords = Array.isArray(saved.records) ? saved.records : [];

        if (state.trainingRecords.length > 0) {
          trainingChatFeed.innerHTML = "";
          state.trainingRecords.forEach(function (rec) {
            appendMessage(trainingChatFeed, Object.assign({}, rec, { skipScroll: true }));
          });
        } else {
          renderDefaultTrainingNotice();
        }
      }

      function renderTrainingUI() {
        const done = state.trainingCompletedStep;
        trainingProgressCount.textContent = done + " / " + TOTAL_TRAINING_STEPS + " Completed";
        trainingTabBadge.textContent = state.trainingUnlocked ? "Unlocked" : "Locked (" + done + "/" + TOTAL_TRAINING_STEPS + ")";

        for (let idx = 0; idx < TOTAL_TRAINING_STEPS; idx++) {
          const stepNum = idx + 1;
          const btn = stepButtons[idx];
          const tag = stepTags[idx];
          if (!btn || !tag) continue;

          btn.classList.remove("ready", "locked", "completed");

          if (stepNum <= done) {
            btn.classList.add("completed");
            btn.disabled = true;
            tag.textContent = "Confirmed ✓";
          } else if (stepNum === done + 1 && !state.trainingBusy) {
            btn.classList.add("ready");
            btn.disabled = false;
            tag.textContent = "Ready · Send";
          } else {
            btn.classList.add("locked");
            btn.disabled = true;
            tag.textContent = "Locked";
          }
        }

        if (state.trainingUnlocked) {
          trainingStatusBanner.classList.add("unlocked");
          trainingLockIcon.innerHTML =
            '<svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>';
          trainingStatusText.textContent = UNLOCKED_BANNER_TEXT;
          trainingChatForm.classList.remove("hidden-locked");
          trainingChatInput.disabled = state.trainingBusy;
          trainingAttachBtn.disabled = state.trainingBusy;
          if (trainingVoiceBtn) trainingVoiceBtn.disabled = state.trainingBusy;
          trainingSendBtn.disabled = state.trainingBusy;
        } else {
          trainingStatusBanner.classList.remove("unlocked");
          trainingLockIcon.innerHTML =
            '<svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
          trainingStatusText.textContent =
            "پہلے نیچے دیے گئے تمام 9 تربیتی پیغامات و اصولوں کو ایک ایک کر کے بھیجیں، جب تمام اصول نافذ ہو جائیں گے تو سوال لکھنے کا خانہ خود بخود کھل جائے گا۔";
          trainingChatForm.classList.add("hidden-locked");
          trainingChatInput.disabled = true;
          trainingAttachBtn.disabled = true;
          if (trainingVoiceBtn) trainingVoiceBtn.disabled = true;
          trainingSendBtn.disabled = true;
        }
      }

      async function handleTrainingStep(stepNum) {
        if (state.trainingBusy || stepNum !== state.trainingCompletedStep + 1) return;

        const stepData = ALL_NINE_PROMPTS[stepNum - 1];
        if (!stepData) return;

        const userRec = {
          role: "user",
          text: stepData.prompt,
          badgeLabel: "STEP " + stepNum + " / " + TOTAL_TRAINING_STEPS
        };
        appendMessage(trainingChatFeed, userRec);
        state.trainingRecords.push(userRec);
        saveTrainingState();

        state.trainingBusy = true;
        renderTrainingUI();

        const loader = appendLoadingCard(
          trainingChatFeed,
          "مرحلہ " + stepNum + " / " + TOTAL_TRAINING_STEPS + " کی تحقیق اور توثیق جاری ہے..."
        );

        try {
          const reply = await callOpenRouterApi(state.trainingHistory, stepData.prompt, null);
          loader.remove();

          state.trainingCompletedStep = stepNum;
          if (stepNum === TOTAL_TRAINING_STEPS) {
            state.trainingUnlocked = true;
            showToast("تمام 9 اصول نافذ ہو چکے ہیں — سوال کا خانہ کھل گیا!");
          }

          const aiRec = {
            role: "ai",
            text: reply,
            badgeLabel: "CONFIRMED · STEP " + stepNum,
            includeBismillah: false,
            includeActions: true
          };
          appendMessage(trainingChatFeed, aiRec);
          state.trainingRecords.push(aiRec);
          saveTrainingState();
        } catch (err) {
          loader.remove();
          appendMessage(trainingChatFeed, {
            role: "error",
            text: err.message || "مرحلہ " + stepNum + " بھیجنے میں دشواری پیش آئی۔",
            showSettingsAction: Boolean(err.isMissingKey)
          });
        } finally {
          state.trainingBusy = false;
          renderTrainingUI();
        }
      }

      async function handleUnlockedTrainingQuestion() {
        if (!state.trainingUnlocked || state.trainingBusy) return;

        const typedText = trainingChatInput.value.trim();
        const attached = state.trainingAttachment;

        if (!typedText && !attached) {
          showToast("براہِ کرم اپنا سوال لکھیں یا تصویر منسلک کریں");
          return;
        }

        dismissSoftKeyboard();

        const displayQuestion = typedText || "منسلک تصویر / دستاویز کی شرعی تحقیق";
        const userRec = {
          role: "user",
          text: displayQuestion,
          imageUrl: attached ? attached.dataUrl : null,
          badgeLabel: attached ? "TRAINED · PHOTO" : "TRAINED INQUIRY"
        };
        appendMessage(trainingChatFeed, userRec);
        state.trainingRecords.push(userRec);
        saveTrainingState();

        trainingChatInput.value = "";
        setAttachment("training", null);

        state.trainingBusy = true;
        renderTrainingUI();

        const loader = appendLoadingCard(
          trainingChatFeed,
          "نافذ شدہ تمام اصولوں کے تحت تفصیلی شرعی تحقیق جاری ہے..."
        );

        try {
          const reply = await callOpenRouterApi(
            state.trainingHistory,
            typedText,
            attached ? attached.dataUrl : null
          );
          loader.remove();
          const aiRec = {
            role: "ai",
            text: reply,
            questionText: displayQuestion,
            includeBismillah: true,
            includeActions: true,
            refLabel: "DARUL IFTA · REF-" + (++state.fatwaSeq)
          };
          appendMessage(trainingChatFeed, aiRec);
          state.trainingRecords.push(aiRec);
          saveTrainingState();
        } catch (err) {
          loader.remove();
          appendMessage(trainingChatFeed, {
            role: "error",
            text: err.message || "جواب موصول ہونے میں خرابی پیش آئی۔",
            showSettingsAction: Boolean(err.isMissingKey)
          });
        } finally {
          state.trainingBusy = false;
          renderTrainingUI();
        }
      }

      function resetTrainingMode() {
        state.trainingCompletedStep = 0;
        state.trainingUnlocked = false;
        state.trainingHistory = [];
        state.trainingRecords = [];
        state.trainingBusy = false;
        trainingChatInput.value = "";
        setAttachment("training", null);
        saveTrainingState();
        renderDefaultTrainingNotice("تربیتی سیشن دوبارہ شروع کر دیا گیا ہے۔ براہِ کرم مرحلہ 1 سے مرحلہ 9 تک ترتیب وار اصول بھیجیں۔");
        renderTrainingUI();
        showToast("تربیتی موڈ دوبارہ شروع کر دیا گیا");
      }

      /* ==========================================================================
         MODALS, TABS, DRAG-DROP & EVENT LISTENERS
         ========================================================================== */
      function switchTab(targetId) {
        tabOpenBtn.classList.toggle("active", targetId === "pageOpenChat");
        if (tabQuranBtn) tabQuranBtn.classList.toggle("active", targetId === "pageQuranTafsir");
        if (tabHadithBtn) tabHadithBtn.classList.toggle("active", targetId === "pageHadithBooks");
        if (tabSuiteBtn) tabSuiteBtn.classList.toggle("active", targetId === "pageIslamicSuite");
        tabTrainingBtn.classList.toggle("active", targetId === "pageTrainingMode");

        pageOpenChat.classList.toggle("active", targetId === "pageOpenChat");
        if (pageQuranTafsir) pageQuranTafsir.classList.toggle("active", targetId === "pageQuranTafsir");
        if (pageHadithBooks) pageHadithBooks.classList.toggle("active", targetId === "pageHadithBooks");
        if (pageIslamicSuite) pageIslamicSuite.classList.toggle("active", targetId === "pageIslamicSuite");
        pageTrainingMode.classList.toggle("active", targetId === "pageTrainingMode");

        if (targetId === "pageQuranTafsir" && typeof ensureQuranCatalogLoaded === "function") {
          ensureQuranCatalogLoaded();
        }
        if (targetId === "pageHadithBooks" && typeof ensureHadithCatalogLoaded === "function") {
          ensureHadithCatalogLoaded();
        }
        if (targetId === "pageIslamicSuite" && typeof renderSavedLibBookmarks === "function") {
          renderSavedLibBookmarks();
        }
        window.scrollTo({ top: 0, behavior: "smooth" });
      }

      function openLightbox(src) {
        lightboxImg.src = src;
        lightboxModal.classList.add("open");
      }

      function syncModelPresetFromInput() {
        const current = (modelSelectInput.value || "").trim();
        let matched = false;
        for (let i = 0; i < modelPresetSelect.options.length; i++) {
          if (modelPresetSelect.options[i].value === current && current !== "custom") {
            modelPresetSelect.value = current;
            matched = true;
            break;
          }
        }
        if (!matched) {
          modelPresetSelect.value = "custom";
        }
      }

      function showApiTestStatus(ok, message) {
        apiTestResult.style.display = "block";
        apiTestResult.style.background = ok ? "var(--success-bg)" : "var(--danger-bg)";
        apiTestResult.style.border = "1px solid " + (ok ? "var(--success-bd)" : "var(--danger-bd)");
        apiTestResult.style.color = ok ? "var(--success-ink)" : "var(--danger-ink)";
        apiTestResult.textContent = message;
      }

      function openSettingsModal() {
        const bridgeKey = getBridgeApiKey();
        let localSaved = "";
        try { localSaved = (localStorage.getItem(STORAGE_KEY_API) || "").trim(); } catch (_) {}

        apiKeyInput.value = localSaved;
        apiKeyInput.placeholder = bridgeKey
          ? "خودکار منسلک ہے (تبدیل کرنے کے لیے نئی کلید لکھیں)"
          : "sk-or-v1-...";
        apiKeyInput.type = "password";
        toggleApiKeyVisibilityBtn.textContent = "دکھائیں";
        modelSelectInput.value = getStoredModel();
        syncModelPresetFromInput();
        apiTestResult.style.display = "none";

        if (localSaved) {
          secretSourceNote.textContent = "✅ آپ کی محفوظ کردہ ذاتی OpenRouter API Key فعال ہے۔";
        } else if (bridgeKey) {
          secretSourceNote.textContent = "✅ ایپ کے اندر API خودکار منسلک ہے (AI Studio Secrets) — اب کسی بھی صارف کو بار بار کلید لگانے کی ضرورت نہیں۔";
        } else {
          secretSourceNote.textContent = "خودکار کنکشن کے لیے AI Studio Secrets میں OPENROUTER_API_KEY سیٹ کریں، یا عارضی طور پر یہاں اپنی کلید (sk-or-v1-...) محفوظ کریں۔";
        }

        settingsModal.classList.add("open");
      }

      /* ==========================================================================
         VOICE INPUT, URDU TTS, SITE VERIFICATION, OFFICIAL IMAGE CARD & BACKUP
         ========================================================================== */
      let activeSpeakBtn = null;
      let activeSpeakLang = "ur";
      let pendingListenTarget = null;
      let browserTtsSessionId = 0;
      let activeBrowserAudioEl = null;
      const audioTranslationCache = new Map();
      let activeSpeechRecognition = null;

      function updateAudioPill(visible, labelText) {
        if (!audioPlayerPill || !audioPillLabel) return;
        if (visible) {
          audioPillLabel.textContent = labelText || "آڈیو چل رہی ہے...";
          audioPlayerPill.classList.add("visible");
        } else {
          audioPlayerPill.classList.remove("visible");
        }
      }

      function resetSpeakButtonState() {
        if (activeSpeakBtn) {
          activeSpeakBtn.classList.remove("active");
          const sp = activeSpeakBtn.querySelector("span");
          if (sp) sp.textContent = "سنیں";
          activeSpeakBtn = null;
        }
        updateAudioPill(false, "");
      }

      window.__onAndroidTtsStarted = function () {
        if (activeSpeakBtn) {
          const sp = activeSpeakBtn.querySelector("span");
          if (sp) sp.textContent = "روکیں";
        }
        const langLabel = activeSpeakLang === "en" ? "English Audio" : "اردو آڈیو";
        updateAudioPill(true, langLabel + " چل رہی ہے...");
      };

      window.__onAndroidTtsProgress = function (current, total) {
        const langLabel = activeSpeakLang === "en" ? "English Audio" : "اردو آڈیو";
        updateAudioPill(true, langLabel + " · حصہ " + current + " / " + total);
      };

      window.__onAndroidTtsDone = function () {
        resetSpeakButtonState();
      };

      window.__onAndroidTtsError = function (errMsg) {
        resetSpeakButtonState();
        if (errMsg) showToast(errMsg);
      };

      window.__onAndroidTtsNotice = function (noticeMsg) {
        if (noticeMsg) showToast(noticeMsg);
      };

      function stopAllSpeaking() {
        browserTtsSessionId++;
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.stopSpeaking === "function") {
          try { bridge.stopSpeaking(); } catch (_) {}
        }
        if (activeBrowserAudioEl) {
          try {
            activeBrowserAudioEl.pause();
            activeBrowserAudioEl.src = "";
          } catch (_) {}
          activeBrowserAudioEl = null;
        }
        if (window.speechSynthesis) {
          try { window.speechSynthesis.cancel(); } catch (_) {}
        }
        resetSpeakButtonState();
      }

      if (audioPillStopBtn) {
        audioPillStopBtn.addEventListener("click", function () {
          stopAllSpeaking();
        });
      }

      function isMostlyLatinText(text) {
        const latin = (text.match(/[A-Za-z]/g) || []).length;
        const arabic = (text.match(/[\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF]/g) || []).length;
        return latin > arabic * 2;
      }

      function splitTextForWebAudio(text, maxLen) {
        if (text.length <= maxLen) return [text];
        const parts = [];
        let start = 0;
        const n = text.length;
        while (start < n) {
          const endLimit = Math.min(start + maxLen, n);
          if (endLimit === n) {
            const tail = text.slice(start).trim();
            if (tail) parts.push(tail);
            break;
          }
          let splitIdx = -1;
          for (let i = endLimit; i >= start + Math.floor(maxLen / 3); i--) {
            if ("۔.؟?!\n،,".indexOf(text[i - 1]) !== -1) {
              splitIdx = i;
              break;
            }
          }
          if (splitIdx === -1) {
            for (let i = endLimit; i >= start + 1; i--) {
              if (/\s/.test(text[i - 1])) {
                splitIdx = i;
                break;
              }
            }
          }
          if (splitIdx === -1) splitIdx = endLimit;
          const chunk = text.slice(start, splitIdx).trim();
          if (chunk) parts.push(chunk);
          start = splitIdx;
          while (start < n && /\s/.test(text[start])) start++;
        }
        return parts;
      }

      async function translateFatwaForAudio(cleanText, targetLang) {
        const cacheKey = targetLang + "::" + cleanText.length + "::" + cleanText.slice(0, 100);
        if (audioTranslationCache.has(cacheKey)) {
          return audioTranslationCache.get(cacheKey);
        }

        const apiKey = getStoredApiKey();
        if (!apiKey) {
          return null;
        }

        const sysPrompt = targetLang === "en"
          ? "You are an Islamic scholar translator for Darul Ifta Ahlesunnat. Translate the ENTIRE given Urdu/Arabic fatwa completely and faithfully into clear, natural English for audio read-aloud. Do NOT summarize or omit any rulings, conditions, Quran/Hadith explanations, or book references. Output plain readable English text only without markdown symbols."
          : "آپ دارالافتاء اہلسنت کے مستند مترجم ہیں۔ دیے گئے پورے جواب کا مکمل، درست اور انتہائی آسان اردو میں ترجمہ کریں تاکہ اسے آواز میں سنایا جا سکے۔ کوئی شرعی حکم، شرط یا حوالہ مختصر نہ کریں۔ صرف سادہ اردو متن لکھیں۔";

        const models = buildCandidateModels(getStoredModel(), false);
        for (let i = 0; i < models.length; i++) {
          try {
            const res = await performOpenRouterTransport(apiKey, {
              model: models[i],
              messages: [
                { role: "system", content: sysPrompt },
                { role: "user", content: cleanText.slice(0, 9000) }
              ],
              temperature: 0.2,
              max_tokens: 3072
            });
            if (res && res.ok && res.body) {
              const parsed = JSON.parse(res.body);
              const out = extractAssistantText(parsed);
              if (out) {
                const cleanedOut = out.replace(/[#*`>_~\[\]]/g, " ").replace(/\s+/g, " ").trim();
                audioTranslationCache.set(cacheKey, cleanedOut);
                return cleanedOut;
              }
            }
          } catch (_) {}
        }
        return null;
      }

      if (window.speechSynthesis && typeof window.speechSynthesis.getVoices === "function") {
        try { window.speechSynthesis.getVoices(); } catch (_) {}
      }

      function normalizeSpeechCleanText(rawText) {
        let s = String(rawText || "")
          .replace(/ﷺ/g, " صلی اللہ علیہ وآلہ وسلم ")
          .replace(/ؓ/g, " رضی اللہ عنہ ")
          .replace(/ؒ/g, " رحمۃ اللہ علیہ ")
          .replace(/ؑ/g, " علیہ السلام ")
          .replace(/ﷻ/g, " جل جلالہ ")
          .replace(/ك/g, "ک")
          .replace(/[يى]/g, "ی")
          .replace(/ة/g, "ہ")
          .replace(/\u200C/g, " ")
          .replace(/[\u200D\u200E\u200F\uFEFF]/g, "")
          .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED\u0640]/g, "")
          .replace(/[\u0660-\u0669]/g, function (d) { return String(d.charCodeAt(0) - 0x0660); })
          .replace(/[\u06F0-\u06F9]/g, function (d) { return String(d.charCodeAt(0) - 0x06F0); })
          .replace(/https?:\/\/\S+/g, " ");

        return s
          .replace(/(^|\s)ج\s*[:.۔]?\s*(\d+)/g, "$1جلد $2 ")
          .replace(/(^|\s)ص\s*[:.۔]?\s*(\d+)/g, "$1صفحہ $2 ")
          .replace(/(\d+)\s*ھ(\s|$)/g, "$1 ہجری$2")
          .replace(/[\r\n]+/g, "۔ ")
          .replace(/[:؛]/g, "، ")
          .replace(/[#*`>_~\[\]{}()«»|•●▪◆◇■□◈★✦—–]+/g, " ")
          .replace(/۔/g, "۔ ")
          .replace(/\s+/g, " ")
          .trim();
      }

      function getSelectedAudioRate() {
        const val = audioSpeedSelect ? parseFloat(audioSpeedSelect.value) : 0.95;
        return Number.isFinite(val) ? val : 0.95;
      }

      function playBrowserChunkedSpeech(cleanText, langCode, speechRate, btnEl) {
        const sessionId = ++browserTtsSessionId;
        const langLabel = langCode === "en" ? "English Audio" : "اردو آڈیو";
        const speechOk = Boolean(window.speechSynthesis && typeof SpeechSynthesisUtterance === "function");
        const voices = speechOk && window.speechSynthesis.getVoices ? window.speechSynthesis.getVoices() : [];
        const matchedVoice = langCode === "en"
          ? voices.find(function (v) { return v.lang && v.lang.toLowerCase().startsWith("en"); })
          : voices.find(function (v) { return v.lang && v.lang.toLowerCase().startsWith("ur"); });

        // If native browser speechSynthesis has a matching voice (or any English voice), speak in chunks so Chrome never cuts off after 15s
        if (speechOk && (langCode === "en" || matchedVoice)) {
          const chunks = splitTextForWebAudio(cleanText, 165);
          if (chunks.length === 0) return;

          activeSpeakBtn = btnEl;
          activeSpeakLang = langCode;
          btnEl.classList.add("active");
          const sp = btnEl.querySelector("span");
          if (sp) sp.textContent = "روکیں";

          let idx = 0;
          function speakNextWebChunk() {
            if (browserTtsSessionId !== sessionId) return;
            if (idx >= chunks.length) {
              resetSpeakButtonState();
              return;
            }
            updateAudioPill(true, langLabel + " · حصہ " + (idx + 1) + " / " + chunks.length);
            const utter = new SpeechSynthesisUtterance(chunks[idx]);
            if (matchedVoice) {
              utter.voice = matchedVoice;
              utter.lang = matchedVoice.lang;
            } else {
              utter.lang = langCode === "en" ? "en-US" : "ur-PK";
            }
            utter.rate = speechRate;
            utter.onend = function () {
              idx++;
              speakNextWebChunk();
            };
            utter.onerror = function () {
              if (browserTtsSessionId === sessionId) {
                playBrowserChunkedAudioFallback(chunks.slice(idx).join(" "), langCode, speechRate, btnEl, sessionId);
              }
            };
            window.speechSynthesis.speak(utter);
          }
          speakNextWebChunk();
          return;
        }

        playBrowserChunkedAudioFallback(cleanText, langCode, speechRate, btnEl, sessionId);
      }

      function playBrowserChunkedAudioFallback(cleanText, langCode, speechRate, btnEl, sessionId) {
        const chunks = splitTextForWebAudio(cleanText, langCode === "en" ? 150 : 85);
        if (chunks.length === 0) {
          resetSpeakButtonState();
          return;
        }
        const langLabel = langCode === "en" ? "English Audio" : "اردو آڈیو";
        activeSpeakBtn = btnEl;
        activeSpeakLang = langCode;
        btnEl.classList.add("active");
        const sp = btnEl.querySelector("span");
        if (sp) sp.textContent = "روکیں";

        let idx = 0;
        function playNextMp3() {
          if (browserTtsSessionId !== sessionId) return;
          if (idx >= chunks.length) {
            resetSpeakButtonState();
            return;
          }
          updateAudioPill(true, langLabel + " · حصہ " + (idx + 1) + " / " + chunks.length);
          const tl = langCode === "en" ? "en" : (isMostlyLatinText(chunks[idx]) ? "en" : "ur");
          const url = "https://translate.googleapis.com/translate_tts?ie=UTF-8&total=1&idx=0&textlen=" + chunks[idx].length + "&client=tw-ob&tl=" + tl + "&q=" + encodeURIComponent(chunks[idx]);
          const audio = new Audio(url);
          if ("referrerPolicy" in audio) audio.referrerPolicy = "no-referrer";
          audio.playbackRate = speechRate;
          activeBrowserAudioEl = audio;
          audio.onended = function () {
            idx++;
            playNextMp3();
          };
          audio.onerror = function () {
            if (browserTtsSessionId === sessionId) {
              resetSpeakButtonState();
              showToast("اس براؤزر میں آڈیو چلانے کی سہولت دستیاب نہیں ہو سکی");
            }
          };
          audio.play().catch(function () {
            if (browserTtsSessionId === sessionId) {
              resetSpeakButtonState();
              showToast("آڈیو چلانے کے لیے براؤزر پرمیشن یا انٹرنیٹ درکار ہے");
            }
          });
        }
        playNextMp3();
      }

      async function startSpeakingInSelectedLang(langCode) {
        if (!pendingListenTarget) return;
        const rawText = pendingListenTarget.rawText;
        const btnEl = pendingListenTarget.btnEl;
        const clean = normalizeSpeechCleanText(rawText);
        if (!clean) {
          closeModalById("listenChoiceModal");
          return;
        }

        const speechRate = getSelectedAudioRate();
        let textToSpeak = clean;
        const needsEnTranslation = langCode === "en" && !isMostlyLatinText(clean);
        const needsUrTranslation = langCode === "ur" && isMostlyLatinText(clean);

        if (needsEnTranslation || needsUrTranslation) {
          listenUrduBtn.disabled = true;
          listenEnglishBtn.disabled = true;
          listenChoiceStatus.style.display = "block";
          listenChoiceStatus.textContent = langCode === "en"
            ? "پورے جواب کا انگریزی ترجمہ تیار کیا جا رہا ہے، براہِ کرم لحظہ بھر انتظار فرمائیں..."
            : "پورے جواب کا اردو ترجمہ تیار کیا جا رہا ہے، براہِ کرم لحظہ بھر انتظار فرمائیں...";

          const translated = await translateFatwaForAudio(clean, langCode);
          listenUrduBtn.disabled = false;
          listenEnglishBtn.disabled = false;

          if (translated) {
            textToSpeak = normalizeSpeechCleanText(translated);
          } else {
            listenChoiceStatus.textContent = langCode === "en"
              ? "انگریزی ترجمے کے لیے API Key درکار ہے، لہٰذا اصل متن پڑھا جا رہا ہے۔"
              : "اردو ترجمہ دستیاب نہیں ہو سکا، اصل متن پڑھا جا رہا ہے۔";
          }
        }

        listenChoiceStatus.style.display = "none";
        closeModalById("listenChoiceModal");
        stopAllSpeaking();

        activeSpeakBtn = btnEl;
        activeSpeakLang = langCode;
        btnEl.classList.add("active");
        const sp = btnEl.querySelector("span");
        if (sp) sp.textContent = "تیاری...";
        updateAudioPill(true, (langCode === "en" ? "English Audio" : "اردو آڈیو") + " تیار ہو رہی ہے...");

        const bridge = getAndroidBridge();
        if (bridge && (typeof bridge.speakTextWithLangAndRate === "function" || typeof bridge.speakTextWithLang === "function" || typeof bridge.speakText === "function")) {
          try {
            const started = typeof bridge.speakTextWithLangAndRate === "function"
              ? bridge.speakTextWithLangAndRate(textToSpeak, langCode, speechRate)
              : (typeof bridge.speakTextWithLang === "function"
                ? bridge.speakTextWithLang(textToSpeak, langCode)
                : bridge.speakText(textToSpeak));
            if (!started) {
              resetSpeakButtonState();
              showToast("پڑھنے کے لیے کوئی متن موجود نہیں ہے");
            }
            return;
          } catch (_) {
            resetSpeakButtonState();
          }
        }

        playBrowserChunkedSpeech(textToSpeak, langCode, speechRate, btnEl);
      }

      if (listenUrduBtn) {
        listenUrduBtn.addEventListener("click", function () {
          startSpeakingInSelectedLang("ur");
        });
      }

      if (listenEnglishBtn) {
        listenEnglishBtn.addEventListener("click", function () {
          startSpeakingInSelectedLang("en");
        });
      }

      function toggleSpeakFatwa(rawText, btnEl) {
        if (activeSpeakBtn === btnEl) {
          stopAllSpeaking();
          return;
        }
        pendingListenTarget = { rawText: rawText, btnEl: btnEl };
        if (listenChoiceStatus) {
          listenChoiceStatus.style.display = "none";
          listenChoiceStatus.textContent = "";
        }
        if (listenUrduBtn) listenUrduBtn.disabled = false;
        if (listenEnglishBtn) listenEnglishBtn.disabled = false;
        listenChoiceModal.classList.add("open");
      }

      function setVoiceListeningState(mode, isListening) {
        const btn = mode === "open" ? openVoiceBtn : trainingVoiceBtn;
        if (!btn) return;
        btn.classList.toggle("listening", isListening);
        const sp = btn.querySelector("span");
        if (sp) sp.textContent = isListening ? "سن رہا..." : "بولیں";
      }

      function appendSpokenTextToInput(mode, spokenText) {
        const inputEl = mode === "open" ? openChatInput : trainingChatInput;
        if (!inputEl || !spokenText) return;
        const current = inputEl.value.trim();
        inputEl.value = current ? current + " " + spokenText : spokenText;
        inputEl.focus();
        showToast("آواز تحریر میں شامل کر دی گئی");
      }

      window.__onAndroidVoiceResult = function (mode, spokenText) {
        setVoiceListeningState(mode, false);
        appendSpokenTextToInput(mode, spokenText);
      };

      window.__onAndroidVoiceError = function (mode, errMsg) {
        setVoiceListeningState(mode, false);
        if (errMsg) showToast(errMsg);
      };

      function startVoiceCapture(mode) {
        if (mode === "training" && !state.trainingUnlocked) return;
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.startVoiceInput === "function") {
          setVoiceListeningState(mode, true);
          try {
            bridge.startVoiceInput(mode);
            return;
          } catch (_) {
            setVoiceListeningState(mode, false);
          }
        }

        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRec) {
          showToast("اس براؤزر میں صوتی ان پٹ (Voice Input) دستیاب نہیں ہے");
          return;
        }
        if (activeSpeechRecognition) {
          try { activeSpeechRecognition.stop(); } catch (_) {}
          activeSpeechRecognition = null;
          setVoiceListeningState("open", false);
          setVoiceListeningState("training", false);
          return;
        }
        try {
          const rec = new SpeechRec();
          rec.lang = "ur-PK";
          rec.interimResults = false;
          rec.maxAlternatives = 1;
          activeSpeechRecognition = rec;
          setVoiceListeningState(mode, true);
          rec.onresult = function (ev) {
            const txt = ev.results && ev.results[0] && ev.results[0][0] ? ev.results[0][0].transcript : "";
            appendSpokenTextToInput(mode, txt.trim());
          };
          rec.onerror = function () {
            setVoiceListeningState(mode, false);
            activeSpeechRecognition = null;
          };
          rec.onend = function () {
            setVoiceListeningState(mode, false);
            activeSpeechRecognition = null;
          };
          rec.start();
        } catch (_) {
          setVoiceListeningState(mode, false);
        }
      }

      function verifyOnDarulIftaSite(rawQuery) {
        const clean = String(rawQuery || "")
          .replace(/[#*`>_~\[\]]/g, " ")
          .replace(/\s+/g, " ")
          .trim()
          .slice(0, 90);
        const searchUrl = "https://www.google.com/search?q=" + encodeURIComponent("site:daruliftaahlesunnat.net " + clean);
        window.open(searchUrl, "_blank", "noopener,noreferrer");
      }

      function wrapCanvasRtlLines(ctx, text, maxWidth, maxLines) {
        const paragraphs = String(text || "").replace(/\r\n/g, "\n").split("\n");
        const lines = [];
        for (let p = 0; p < paragraphs.length; p++) {
          const para = paragraphs[p].trim();
          if (!para) continue;
          const words = para.split(/\s+/);
          let line = "";
          for (let w = 0; w < words.length; w++) {
            const candidate = line ? line + " " + words[w] : words[w];
            if (ctx.measureText(candidate).width > maxWidth && line) {
              lines.push(line);
              line = words[w];
              if (lines.length >= maxLines) return lines;
            } else {
              line = candidate;
            }
          }
          if (line) {
            lines.push(line);
            if (lines.length >= maxLines) return lines;
          }
        }
        return lines;
      }

      function openFatwaCardPreview(questionText, fatwaText, refLabel) {
        const width = 1080;
        const padX = 72;
        const contentW = width - padX * 2;
        const cleanQ = String(questionText || "شرعی استفتاء و علمی تحقیق").replace(/\s+/g, " ").trim();
        const cleanAns = String(fatwaText || "")
          .replace(/^#{1,4}\s+/gm, "")
          .replace(/\*\*/g, "")
          .replace(/`/g, "")
          .trim();

        const tempCanvas = document.createElement("canvas");
        const tCtx = tempCanvas.getContext("2d");
        tCtx.direction = "rtl";
        tCtx.font = "bold 28px 'Noto Naskh Arabic', serif";
        const qLines = wrapCanvasRtlLines(tCtx, cleanQ, contentW - 44, 4);

        tCtx.font = "27px 'Noto Naskh Arabic', serif";
        const ansLines = wrapCanvasRtlLines(tCtx, cleanAns, contentW - 44, 24);

        const qBoxH = 66 + qLines.length * 44;
        const ansBoxH = 66 + ansLines.length * 44;
        const totalHeight = Math.max(920, 320 + qBoxH + 28 + ansBoxH + 150);

        const canvas = document.createElement("canvas");
        canvas.width = width;
        canvas.height = totalHeight;
        const ctx = canvas.getContext("2d");

        ctx.fillStyle = "#F7F4EA";
        ctx.fillRect(0, 0, width, totalHeight);

        ctx.strokeStyle = "#C59633";
        ctx.lineWidth = 6;
        ctx.strokeRect(18, 18, width - 36, totalHeight - 36);
        ctx.strokeStyle = "#034732";
        ctx.lineWidth = 2;
        ctx.strokeRect(28, 28, width - 56, totalHeight - 56);

        const headerGrad = ctx.createLinearGradient(0, 28, width, 200);
        headerGrad.addColorStop(0, "#023626");
        headerGrad.addColorStop(1, "#0A6847");
        ctx.fillStyle = headerGrad;
        ctx.fillRect(30, 30, width - 60, 175);

        ctx.fillStyle = "#C59633";
        ctx.fillRect(30, 202, width - 60, 4);

        ctx.textAlign = "center";
        ctx.direction = "rtl";
        ctx.fillStyle = "#EAD79C";
        ctx.font = "bold 28px 'Amiri', serif";
        ctx.fillText("بِسْمِ اللّٰہِ الرَّحْمٰنِ الرَّحِیْمِ", width / 2, 76);

        ctx.fillStyle = "#FFFFFF";
        ctx.font = "bold 36px 'Noto Naskh Arabic', serif";
        ctx.fillText("دارالافتاء اہلسنت (دعوتِ اسلامی)", width / 2, 130);

        ctx.fillStyle = "#D4F0E3";
        ctx.font = "22px 'Noto Naskh Arabic', serif";
        ctx.fillText("مستند شرعی رہنمائی  ·  " + (refLabel || "DARUL IFTA"), width / 2, 175);

        let y = 236;
        ctx.fillStyle = "#EBF5F0";
        ctx.fillRect(padX, y, contentW, qBoxH);
        ctx.strokeStyle = "#0A6847";
        ctx.lineWidth = 2;
        ctx.strokeRect(padX, y, contentW, qBoxH);

        ctx.textAlign = "right";
        ctx.fillStyle = "#034732";
        ctx.font = "bold 26px 'Noto Naskh Arabic', serif";
        ctx.fillText("سوال:", width - padX - 22, y + 40);
        ctx.font = "bold 26px 'Noto Naskh Arabic', serif";
        ctx.fillStyle = "#16201B";
        qLines.forEach(function (ln, idx) {
          ctx.fillText(ln, width - padX - 22, y + 82 + idx * 42);
        });

        y += qBoxH + 26;
        ctx.fillStyle = "#FFFDF8";
        ctx.fillRect(padX, y, contentW, ansBoxH);
        ctx.strokeStyle = "#DFCFA2";
        ctx.lineWidth = 2;
        ctx.strokeRect(padX, y, contentW, ansBoxH);

        ctx.fillStyle = "#034732";
        ctx.font = "bold 26px 'Noto Naskh Arabic', serif";
        ctx.fillText("جواب و شرعی رہنمائی:", width - padX - 22, y + 40);
        ctx.fillStyle = "#1E2622";
        ctx.font = "25px 'Noto Naskh Arabic', serif";
        ansLines.forEach(function (ln, idx) {
          ctx.fillText(ln, width - padX - 22, y + 84 + idx * 42);
        });

        const footerY = totalHeight - 108;
        ctx.fillStyle = "#023626";
        ctx.fillRect(30, footerY, width - 60, 78);
        ctx.textAlign = "center";
        ctx.fillStyle = "#F3E3B3";
        ctx.font = "bold 22px 'Noto Naskh Arabic', serif";
        ctx.fillText("حتمی تصدیق: www.daruliftaahlesunnat.net  |  دعوتِ اسلامی", width / 2, footerY + 48);

        state.generatedCardDataUrl = canvas.toDataURL("image/png");
        state.generatedCardCaption = "دارالافتاء اہلسنت (دعوتِ اسلامی) — شرعی رہنمائی\n" + (refLabel || "");
        generatedCardPreviewImg.src = state.generatedCardDataUrl;
        cardPreviewModal.classList.add("open");
      }

      function buildFullBackupPayload() {
        return JSON.stringify({
          app: "DarulIftaAhlesunnatPlatform",
          version: 2,
          exportedAt: new Date().toISOString(),
          memoryProfile: state.memoryProfile,
          memoryNotes: state.memoryNotes,
          bookmarks: state.bookmarks,
          openHistory: state.openHistory,
          openRecords: state.openRecords,
          trainingCompletedStep: state.trainingCompletedStep,
          trainingUnlocked: state.trainingUnlocked,
          trainingHistory: state.trainingHistory,
          trainingRecords: state.trainingRecords
        }, null, 2);
      }

      function applyBackupPayload(rawJson) {
        const parsed = JSON.parse(rawJson);
        if (!parsed || typeof parsed !== "object") {
          throw new Error("Invalid backup object");
        }
        if (typeof parsed.memoryProfile === "string") {
          state.memoryProfile = parsed.memoryProfile;
        }
        if (Array.isArray(parsed.memoryNotes)) {
          state.memoryNotes = parsed.memoryNotes;
        }
        if (Array.isArray(parsed.bookmarks)) {
          state.bookmarks = parsed.bookmarks;
        }
        if (Array.isArray(parsed.openHistory)) state.openHistory = parsed.openHistory;
        if (Array.isArray(parsed.openRecords)) state.openRecords = parsed.openRecords;
        if (typeof parsed.trainingCompletedStep === "number") state.trainingCompletedStep = parsed.trainingCompletedStep;
        if (typeof parsed.trainingUnlocked === "boolean") state.trainingUnlocked = parsed.trainingUnlocked;
        if (Array.isArray(parsed.trainingHistory)) state.trainingHistory = parsed.trainingHistory;
        if (Array.isArray(parsed.trainingRecords)) state.trainingRecords = parsed.trainingRecords;

        saveMemoryState();
        saveBookmarksState();
        saveOpenState();
        saveTrainingState();

        openChatFeed.querySelectorAll(".entry-card, .research-loader").forEach(function (el) { el.remove(); });
        restoreOpenChat();
        restoreTrainingState();
        renderTrainingUI();
        showToast("بیک اپ کامیابی سے ریسٹور کر دیا گیا!");
      }

      function collectHistoryPairs() {
        const pairs = [];
        function scanRecords(records, modeLabel) {
          for (let i = 0; i < records.length; i++) {
            const r = records[i];
            if (r && r.role === "ai" && r.includeActions && r.text) {
              pairs.push({
                mode: modeLabel,
                question: r.questionText || "شرعی استفتاء / اصولی تحقیق",
                text: r.text,
                refLabel: r.refLabel || r.badgeLabel || modeLabel
              });
            }
          }
        }
        scanRecords(state.openRecords || [], "ایمرجنسی ڈیسک");
        scanRecords(state.trainingRecords || [], "تربیتی موڈ");
        return pairs.reverse();
      }

      function renderHistoryArchiveUI() {
        const allPairs = collectHistoryPairs();
        if (historyTabCount) {
          historyTabCount.textContent = String(allPairs.length);
        }
        if (!historyArchiveList) return;
        const query = (historySearchInput ? historySearchInput.value : "").trim().toLowerCase();
        const filtered = allPairs.filter(function (p) {
          if (!query) return true;
          return (
            p.question.toLowerCase().indexOf(query) !== -1 ||
            p.text.toLowerCase().indexOf(query) !== -1 ||
            p.refLabel.toLowerCase().indexOf(query) !== -1
          );
        });

        historyArchiveList.innerHTML = "";
        if (filtered.length === 0) {
          historyArchiveList.innerHTML = '<div style="font-size:0.86rem; color:var(--ink-500); padding:12px; text-align:center;">' +
            (allPairs.length === 0 ? "ابھی کوئی مکمل شرعی سوال و جواب محفوظ تاریخ میں موجود نہیں ہے۔" : "تلاش کے مطابق کوئی ریکارڈ نہیں ملا۔") +
            "</div>";
          return;
        }

        filtered.forEach(function (item) {
          const card = document.createElement("div");
          card.className = "bookmark-item";

          const meta = document.createElement("div");
          meta.className = "bookmark-meta";
          meta.innerHTML = "<span>" + escapeHtml(item.refLabel) + "</span><span>" + escapeHtml(item.mode) + "</span>";

          const q = document.createElement("div");
          q.className = "bookmark-q";
          q.textContent = item.question;

          const prev = document.createElement("div");
          prev.className = "bookmark-preview";
          const plain = item.text.replace(/[#*`>_]/g, "").trim();
          prev.textContent = plain.length > 150 ? plain.slice(0, 150) + "..." : plain;

          const actions = document.createElement("div");
          actions.className = "bookmark-actions";

          const readBtn = document.createElement("button");
          readBtn.type = "button";
          readBtn.className = "btn-doc-action";
          readBtn.textContent = "مکمل پڑھیں";
          readBtn.addEventListener("click", function () {
            openBookmarkReader(item);
          });

          const copyBtn = document.createElement("button");
          copyBtn.type = "button";
          copyBtn.className = "btn-doc-action";
          copyBtn.textContent = "کاپی";
          copyBtn.addEventListener("click", function () {
            copyPlainText(item.text);
          });

          actions.appendChild(readBtn);
          actions.appendChild(copyBtn);
          card.appendChild(meta);
          card.appendChild(q);
          card.appendChild(prev);
          card.appendChild(actions);
          historyArchiveList.appendChild(card);
        });
      }

      function switchHubTab(targetPanelId) {
        [hubTabRulesBtn, hubTabBookmarksBtn, hubTabHistoryBtn, hubTabBackupBtn].forEach(function (btn) {
          if (btn) btn.classList.toggle("active", btn.getAttribute("data-hub") === targetPanelId);
        });
        memoryModal.querySelectorAll(".hub-panel").forEach(function (panel) {
          panel.classList.toggle("active", panel.id === targetPanelId);
        });
        if (targetPanelId === "hubHistoryPanel") {
          renderHistoryArchiveUI();
        }
      }

      function openMemoryModal() {
        renderMemoryUI();
        renderBookmarksUI();
        renderHistoryArchiveUI();
        memoryModal.classList.add("open");
      }

      function openGuideModal() {
        guideModal.classList.add("open");
      }

      function closeModalById(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove("open");
        if (id === "guideModal" && tutorialVideoPlayer) {
          try { tutorialVideoPlayer.pause(); } catch (_) {}
          tutorialVideoPlayer.style.display = "none";
          videoOverlay.style.display = "flex";
        }
      }

      tabOpenBtn.addEventListener("click", function () { switchTab("pageOpenChat"); });
      tabTrainingBtn.addEventListener("click", function () { switchTab("pageTrainingMode"); });

      function toggleWelcomeCardsVisibility() {
        if (!openWelcomeCard) return;
        const hidden = openWelcomeCard.style.display === "none";
        openWelcomeCard.style.display = hidden ? "block" : "none";
        if (hidden) {
          scrollCardIntoViewTop(openWelcomeCard);
        }
      }

      toggleSuggestionsBtn.addEventListener("click", toggleWelcomeCardsVisibility);
      if (toggleWelcomeCardsInlineBtn) {
        toggleWelcomeCardsInlineBtn.addEventListener("click", toggleWelcomeCardsVisibility);
      }

      clearOpenChatBtn.addEventListener("click", function () {
        stopAllSpeaking();
        state.openHistory = [];
        state.openRecords = [];
        saveOpenState();
        setAttachment("open", null);
        openChatInput.value = "";
        try { localStorage.removeItem(STORAGE_KEY_OPEN_DRAFT); } catch (_) {}
        const cards = openChatFeed.querySelectorAll(".entry-card, .research-loader");
        cards.forEach(function (el) { el.remove(); });
        if (openWelcomeCard) {
          openWelcomeCard.style.display = "block";
        }
        showToast("ایمرجنسی فتویٰ ڈیسک صاف کر دیا گیا (محفوظ معلومات برقرار ہیں)");
      });

      suggestionChips.addEventListener("click", function (ev) {
        const cardBtn = ev.target.closest(".quick-card");
        if (!cardBtn) return;
        const prompt = cardBtn.getAttribute("data-prompt");
        if (prompt) handleOpenQuestion(prompt);
      });

      if (persistentNineChips) {
        persistentNineChips.addEventListener("click", function (ev) {
          const pillBtn = ev.target.closest(".nine-pill-btn");
          if (!pillBtn) return;
          const prompt = pillBtn.getAttribute("data-prompt");
          if (prompt) handleOpenQuestion(prompt);
        });
      }

      openChatForm.addEventListener("submit", function (ev) {
        ev.preventDefault();
        handleOpenQuestion();
      });

      openChatInput.addEventListener("keydown", function (ev) {
        if (ev.key === "Enter" && !ev.shiftKey) {
          ev.preventDefault();
          handleOpenQuestion();
        }
      });

      openAttachBtn.addEventListener("click", function () { openFileInput.click(); });
      if (openVoiceBtn) {
        openVoiceBtn.addEventListener("click", function () { startVoiceCapture("open"); });
      }
      openFileInput.addEventListener("change", function (ev) {
        if (ev.target.files && ev.target.files[0]) {
          processSelectedImage(ev.target.files[0], "open");
        }
      });
      openRemoveImgBtn.addEventListener("click", function () { setAttachment("open", null); });

      trainingAttachBtn.addEventListener("click", function () {
        if (!state.trainingUnlocked) return;
        trainingFileInput.click();
      });
      if (trainingVoiceBtn) {
        trainingVoiceBtn.addEventListener("click", function () { startVoiceCapture("training"); });
      }
      trainingFileInput.addEventListener("change", function (ev) {
        if (ev.target.files && ev.target.files[0]) {
          processSelectedImage(ev.target.files[0], "training");
        }
      });
      trainingRemoveImgBtn.addEventListener("click", function () { setAttachment("training", null); });

      trainingChatForm.addEventListener("submit", function (ev) {
        ev.preventDefault();
        handleUnlockedTrainingQuestion();
      });

      trainingChatInput.addEventListener("keydown", function (ev) {
        if (ev.key === "Enter" && !ev.shiftKey) {
          ev.preventDefault();
          handleUnlockedTrainingQuestion();
        }
      });

      resetTrainingBtn.addEventListener("click", resetTrainingMode);

      function wireDragAndPaste(dockEl, textareaEl, mode) {
        dockEl.addEventListener("dragover", function (ev) {
          if (mode === "training" && !state.trainingUnlocked) return;
          ev.preventDefault();
          dockEl.classList.add("drag-over");
        });
        dockEl.addEventListener("dragleave", function () {
          dockEl.classList.remove("drag-over");
        });
        dockEl.addEventListener("drop", function (ev) {
          if (mode === "training" && !state.trainingUnlocked) return;
          ev.preventDefault();
          dockEl.classList.remove("drag-over");
          if (ev.dataTransfer && ev.dataTransfer.files && ev.dataTransfer.files[0]) {
            processSelectedImage(ev.dataTransfer.files[0], mode);
          }
        });
        textareaEl.addEventListener("paste", function (ev) {
          if (mode === "training" && !state.trainingUnlocked) return;
          const items = ev.clipboardData && ev.clipboardData.items ? ev.clipboardData.items : [];
          for (let i = 0; i < items.length; i++) {
            if (items[i].type && items[i].type.indexOf("image") !== -1) {
              const file = items[i].getAsFile();
              if (file) {
                ev.preventDefault();
                processSelectedImage(file, mode);
                break;
              }
            }
          }
        });
      }

      wireDragAndPaste(openChatForm, openChatInput, "open");
      wireDragAndPaste(trainingChatForm, trainingChatInput, "training");

      /* ==========================================================================
         THEME, FONT SCALE, HIJRI DATE, TOPIC CHIPS & SHARIAH CALCULATORS
         ========================================================================== */
      const THEME_MODES = [
        { id: "default", icon: "☀️", label: "شاہی تھیم" },
        { id: "parchment", icon: "📜", label: "قدیم نسخہ" },
        { id: "night", icon: "🌙", label: "شبینہ مطالعہ" }
      ];

      function applyThemeById(themeId) {
        const mode = THEME_MODES.find(function (t) { return t.id === themeId; }) || THEME_MODES[0];
        if (mode.id === "default") {
          document.documentElement.removeAttribute("data-theme");
        } else {
          document.documentElement.setAttribute("data-theme", mode.id);
        }
        if (themeCycleIcon) themeCycleIcon.textContent = mode.icon;
        if (themeCycleLabel) themeCycleLabel.textContent = mode.label;
        try { localStorage.setItem(STORAGE_KEY_THEME, mode.id); } catch (_) {}
      }

      function initThemeAndFontScale() {
        let savedTheme = "default";
        try { savedTheme = localStorage.getItem(STORAGE_KEY_THEME) || "default"; } catch (_) {}
        applyThemeById(savedTheme);

        let scale = 1.04;
        try {
          const parsed = parseFloat(localStorage.getItem(STORAGE_KEY_FONT_SCALE) || "1.04");
          if (Number.isFinite(parsed) && parsed >= 0.9 && parsed <= 1.32) scale = parsed;
        } catch (_) {}
        document.documentElement.style.setProperty("--fatwa-font-size", scale.toFixed(2) + "rem");
      }

      function adjustFontScale(delta) {
        const cur = parseFloat(getComputedStyle(document.documentElement).getPropertyValue("--fatwa-font-size")) || 1.04;
        const next = Math.min(1.30, Math.max(0.90, Number((cur + delta).toFixed(2))));
        document.documentElement.style.setProperty("--fatwa-font-size", next + "rem");
        try { localStorage.setItem(STORAGE_KEY_FONT_SCALE, String(next)); } catch (_) {}
        showToast("خط کا سائز: " + Math.round((next / 1.04) * 100) + "%");
      }

      function renderLiveHijriDate() {
        if (!liveHijriDate) return;
        const now = new Date();
        try {
          const hijriStr = new Intl.DateTimeFormat("ur-PK-u-ca-islamic-umalqura", {
            day: "numeric",
            month: "long",
            year: "numeric"
          }).format(now);
          const gregStr = new Intl.DateTimeFormat("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric"
          }).format(now);
          liveHijriDate.textContent = "🗓️ " + hijriStr + "  |  " + gregStr;
        } catch (_) {
          liveHijriDate.textContent = "🗓️ " + now.toDateString();
        }
      }

      function switchToolTab(panelId) {
        [toolTabZakatBtn, toolTabQasrBtn, toolTabFitranaBtn, toolTabTasbihBtn].forEach(function (btn) {
          if (btn) btn.classList.toggle("active", btn.getAttribute("data-tool") === panelId);
        });
        if (toolsModal) {
          toolsModal.querySelectorAll(".hub-panel").forEach(function (panel) {
            panel.classList.toggle("active", panel.id === panelId);
          });
        }
      }

      const MASNOON_DUAS = [
        {
          title: "علمِ نافع و شرحِ صدر کی دعا",
          ar: "رَبِّ زِدْنِیْ عِلْمًا وَّ ارْزُقْنِیْ فَھْمًا",
          ur: "اے میرے رب! میرے علم میں اضافہ فرما اور مجھے صحیح فہم عطا فرما۔"
        },
        {
          title: "سفر شروع کرنے کی مسنون دعا",
          ar: "سُبْحَانَ الَّذِیْ سَخَّرَ لَنَا ھٰذَا وَمَا کُنَّا لَہٗ مُقْرِنِیْنَ وَاِنَّا اِلٰی رَبِّنَا لَمُنْقَلِبُوْنَ",
          ur: "پاک ہے وہ ذات جس نے ہمارے لیے اس سواری کو مسخر کیا حالانکہ ہم اسے قابو میں لانے والے نہ تھے، اور بیشک ہمیں اپنے رب کی طرف لوٹ کر جانا ہے۔"
        },
        {
          title: "پریشانی و مشکل کشائی کی مسنون دعا",
          ar: "لَا اِلٰہَ اِلَّا اَنْتَ سُبْحَانَکَ اِنِّیْ کُنْتُ مِنَ الظّٰلِمِیْنَ",
          ur: "تیرے سوا کوئی معبود نہیں، تو ہر عیب سے پاک ہے، بیشک میں ہی اپنی جان پر ظلم کرنے والوں میں سے ہوں۔"
        },
        {
          title: "استخارہ و خیر طلب کرنے کی مختصر دعا",
          ar: "اَللّٰھُمَّ خِرْ لِیْ وَاخْتَرْ لِیْ وَلَا تَکِلْنِیْ اِلٰی نَفْسِیْ طَرْفَۃَ عَیْنٍ",
          ur: "اے اللہ! میرے لیے خیر کا فیصلہ فرما اور میرے لیے بہتر راستہ منتخب فرما اور پلک جھپکنے کے برابر بھی مجھے میرے نفس کے سپرد نہ فرما۔"
        }
      ];

      let tasbihState = safeGetJson(STORAGE_KEY_TASBIH, {
        zikr: "سُبْحَانَ اللّٰہِ",
        count: 0,
        target: 33,
        total: 0
      });

      function saveAndRenderTasbih() {
        try { localStorage.setItem(STORAGE_KEY_TASBIH, JSON.stringify(tasbihState)); } catch (_) {}
        if (tasbihZikrLabel) tasbihZikrLabel.textContent = tasbihState.zikr;
        if (tasbihCountNum) tasbihCountNum.textContent = String(tasbihState.count);
        if (tasbihTargetSub) {
          const tgt = tasbihState.target > 0 ? String(tasbihState.target) : "∞";
          tasbihTargetSub.textContent = "ہدف: " + tgt + " · کل تعداد: " + tasbihState.total;
        }
        if (tasbihZikrSelect && tasbihZikrSelect.value !== tasbihState.zikr) {
          tasbihZikrSelect.value = tasbihState.zikr;
        }
        if (tasbihTargetSelect && String(tasbihTargetSelect.value) !== String(tasbihState.target)) {
          tasbihTargetSelect.value = String(tasbihState.target);
        }
      }

      function renderMasnoonDuas() {
        if (!masnoonDuaList) return;
        masnoonDuaList.innerHTML = "";
        MASNOON_DUAS.forEach(function (dua) {
          const card = document.createElement("div");
          card.className = "masnoon-dua-card";
          card.innerHTML =
            '<div class="masnoon-dua-title">' + escapeHtml(dua.title) + "</div>" +
            '<div class="masnoon-dua-ar">' + escapeHtml(dua.ar) + "</div>" +
            '<div class="masnoon-dua-ur">' + escapeHtml(dua.ur) + "</div>";
          const row = document.createElement("div");
          row.className = "bookmark-actions";

          const speakBtn = document.createElement("button");
          speakBtn.type = "button";
          speakBtn.className = "btn-doc-action";
          speakBtn.innerHTML = "<span>سنیں</span>";
          speakBtn.addEventListener("click", function () {
            toggleSpeakFatwa(dua.ar + "\n" + dua.ur, speakBtn);
          });

          const copyBtn = document.createElement("button");
          copyBtn.type = "button";
          copyBtn.className = "btn-doc-action";
          copyBtn.textContent = "کاپی کریں";
          copyBtn.addEventListener("click", function () {
            copyPlainText(dua.title + "\n" + dua.ar + "\n" + dua.ur);
          });

          row.appendChild(speakBtn);
          row.appendChild(copyBtn);
          card.appendChild(row);
          masnoonDuaList.appendChild(card);
        });
      }

      function updateZakatCalculation() {
        if (!zakatResultBox) return null;
        const cash = Math.max(0, parseFloat(zakatCash.value) || 0);
        const trade = Math.max(0, parseFloat(zakatTrade.value) || 0);
        const gGrams = Math.max(0, parseFloat(zakatGoldGrams.value) || 0);
        const gRate = Math.max(0, parseFloat(zakatGoldRate.value) || 0);
        const sGrams = Math.max(0, parseFloat(zakatSilverGrams.value) || 0);
        const sRate = Math.max(0, parseFloat(zakatSilverRate.value) || 0);
        const debt = Math.max(0, parseFloat(zakatDebt.value) || 0);

        const goldVal = gGrams * gRate;
        const silverVal = sGrams * sRate;
        const gross = cash + trade + goldVal + silverVal;
        const net = Math.max(0, gross - debt);
        const silverNisab = 612.36 * sRate;
        const goldOnly = gGrams > 0 && cash === 0 && trade === 0 && sGrams === 0;
        const goldNisab = 87.48 * gRate;
        const threshold = goldOnly ? goldNisab : silverNisab;
        const liable = net > 0 && net >= threshold;
        const zakatDue = liable ? net * 0.025 : 0;

        zakatResultBox.innerHTML =
          "<div><strong>مجموعی قابلِ زکوٰۃ مال (قرض منہا کرنے کے بعد):</strong> " + Math.round(net).toLocaleString("en-US") + "</div>" +
          "<div><strong>مقررہ نصاب (" + (goldOnly ? "ساڑھے سات تولہ سونا · 87.48g" : "ساڑھے باون تولہ چاندی · 612.36g") + "):</strong> " + Math.round(threshold).toLocaleString("en-US") + "</div>" +
          '<div class="calc-amount">' +
          (liable
            ? "واجب زکوٰۃ (2.5%): " + Math.round(zakatDue).toLocaleString("en-US") + " (حولانِ حول یعنی شرعی سال گزرنے پر)"
            : "اس حساب کے مطابق فی الحال مال نصاب تک نہیں پہنچا، لہٰذا زکوٰۃ فرض نہیں۔") +
          "</div>";

        return { net: Math.round(net), threshold: Math.round(threshold), zakatDue: Math.round(zakatDue), liable: liable };
      }

      function updateQasrCalculation() {
        if (!qasrResultBox) return null;
        const dist = Math.max(0, parseFloat(qasrDistance.value) || 0);
        const unit = qasrUnit.value;
        const days = Math.max(1, parseInt(qasrDays.value, 10) || 1);
        const km = unit === "mi" ? dist * 1.60934 : dist;
        const isSafarDistance = km >= 92;
        const isBorderline = km >= 77.24 && km < 92;
        const isShortStay = days < 15;
        const mustQasr = isSafarDistance && isShortStay;

        let verdict = "";
        if (!isSafarDistance && !isBorderline) {
          verdict = "مسافتِ شرعی (92 کلومیٹر) پوری نہیں ہوئی — پوری 4 رکعت نماز (اتمام) پڑھیں۔";
        } else if (isBorderline) {
          verdict = "یہ مسافت اختلافی احتیاطی حد (77 تا 92 کلومیٹر) میں ہے؛ دعوتِ اسلامی / دارالافتاء اہلسنت کے مفتی صاحب سے مقامی مسافت کی تصدیق کر لیں۔";
        } else if (!isShortStay) {
          verdict = "15 دن یا زائد مسلسل قیام کی نیت کی وجہ سے آپ شرعاً «مقیم» ہیں — پوری 4 رکعت نماز پڑھیں۔";
        } else {
          verdict = "شرعی مسافر ہیں! 4 رکعت والی فرض نمازیں (ظہر، عصر، عشاء) 2 رکعت قصر پڑھیں۔";
        }

        qasrResultBox.innerHTML =
          "<div><strong>مسافت:</strong> " + km.toFixed(1) + " کلومیٹر  |  <strong>قیام:</strong> " + days + " دن</div>" +
          '<div class="calc-amount">' + verdict + "</div>";
        return { km: km.toFixed(1), days: days, verdict: verdict };
      }

      function updateFitranaCalculation() {
        if (!fitranaResultBox) return null;
        const count = Math.max(1, parseInt(fitrCount.value, 10) || 1);
        const rate = Math.max(0, parseFloat(fitrPerPerson.value) || 0);
        const total = count * rate;
        fitranaResultBox.innerHTML =
          "<div><strong>تعداد:</strong> " + count + "  ×  <strong>فی کس نرخ:</strong> " + rate.toLocaleString("en-US") + "</div>" +
          '<div class="calc-amount">کل واجب الادا رقم: ' + total.toLocaleString("en-US") + "</div>";
        return { count: count, rate: rate, total: total };
      }

      function sendCalculatorQuery(questionStr) {
        closeModalById("toolsModal");
        switchTab("pageOpenChat");
        openChatInput.value = questionStr;
        openChatInput.focus();
        window.scrollTo({ top: 0, behavior: "smooth" });
        showToast("سوال خانے میں درج کر دیا گیا — اب «سوال بھیجیں» دبائیں");
      }

      if (themeCycleBtn) {
        themeCycleBtn.addEventListener("click", function () {
          const current = document.documentElement.getAttribute("data-theme") || "default";
          const curIdx = THEME_MODES.findIndex(function (t) { return t.id === current; });
          const next = THEME_MODES[(curIdx + 1) % THEME_MODES.length];
          applyThemeById(next.id);
          showToast("تھیم تبدیل کر دی گئی: " + next.label);
        });
      }

      if (fontDecreaseBtn) fontDecreaseBtn.addEventListener("click", function () { adjustFontScale(-0.06); });
      if (fontIncreaseBtn) fontIncreaseBtn.addEventListener("click", function () { adjustFontScale(0.06); });

      if (quickTopicChips) {
        quickTopicChips.addEventListener("click", function (ev) {
          const chip = ev.target.closest(".topic-chip");
          if (!chip) return;
          const prefix = chip.getAttribute("data-prefix") || "";
          const cur = openChatInput.value.trim();
          openChatInput.value = cur ? prefix + cur : prefix;
          openChatInput.focus();
        });
      }

      function openTahirMadaniZakatPortal() {
        const url = "https://tahirmadani.com/";
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.openExternalUrl === "function") {
          try {
            if (bridge.openExternalUrl(url)) {
              showToast("علامہ طاہر مدنی زکوٰۃ کیلکولیٹر نئی ٹیب میں کھل رہا ہے...");
              return;
            }
          } catch (_) {}
        }
        const win = window.open(url, "_blank", "noopener,noreferrer");
        if (!win) {
          const a = document.createElement("a");
          a.href = url;
          a.target = "_blank";
          a.rel = "noopener noreferrer";
          document.body.appendChild(a);
          a.click();
          document.body.removeChild(a);
        }
        showToast("علامہ طاہر مدنی زکوٰۃ کیلکولیٹر نئی ٹیب میں کھول دیا گیا");
      }

      if (quickZakatBtn) quickZakatBtn.addEventListener("click", openTahirMadaniZakatPortal);
      if (suiteZakatHeroBtn) suiteZakatHeroBtn.addEventListener("click", openTahirMadaniZakatPortal);
      if (suiteZakatCardBtn) suiteZakatCardBtn.addEventListener("click", openTahirMadaniZakatPortal);
      if (modalOpenZakatSiteBtn) modalOpenZakatSiteBtn.addEventListener("click", openTahirMadaniZakatPortal);

      if (openToolsBtn) {
        openToolsBtn.addEventListener("click", function () {
          updateZakatCalculation();
          updateQasrCalculation();
          updateFitranaCalculation();
          saveAndRenderTasbih();
          renderMasnoonDuas();
          switchToolTab("toolTasbihPanel");
          toolsModal.classList.add("open");
        });
      }

      [toolTabZakatBtn, toolTabQasrBtn, toolTabFitranaBtn, toolTabTasbihBtn].forEach(function (btn) {
        if (btn) {
          btn.addEventListener("click", function () {
            const target = btn.getAttribute("data-tool");
            switchToolTab(target);
            if (target === "toolZakatPanel") {
              openTahirMadaniZakatPortal();
            }
          });
        }
      });

      if (tasbihTapBtn) {
        tasbihTapBtn.addEventListener("click", function () {
          tasbihState.count += 1;
          tasbihState.total += 1;
          if (tasbihState.target > 0 && tasbihState.count >= tasbihState.target) {
            showToast("ما شاء اللہ! " + tasbihState.target + " مرتبہ " + tasbihState.zikr + " مکمل ہو گیا");
            tasbihState.count = 0;
          }
          saveAndRenderTasbih();
        });
      }
      if (tasbihZikrSelect) {
        tasbihZikrSelect.addEventListener("change", function () {
          tasbihState.zikr = tasbihZikrSelect.value;
          tasbihState.count = 0;
          saveAndRenderTasbih();
        });
      }
      if (tasbihTargetSelect) {
        tasbihTargetSelect.addEventListener("change", function () {
          tasbihState.target = parseInt(tasbihTargetSelect.value, 10) || 0;
          saveAndRenderTasbih();
        });
      }
      if (tasbihResetCycleBtn) {
        tasbihResetCycleBtn.addEventListener("click", function () {
          tasbihState.count = 0;
          saveAndRenderTasbih();
          showToast("تسبیح کا موجودہ چکر صفر کر دیا گیا");
        });
      }
      if (tasbihSpeakBtn) {
        tasbihSpeakBtn.addEventListener("click", function () {
          toggleSpeakFatwa(tasbihState.zikr, tasbihSpeakBtn);
        });
      }

      [zakatCash, zakatTrade, zakatGoldGrams, zakatGoldRate, zakatSilverGrams, zakatSilverRate, zakatDebt].forEach(function (inp) {
        if (inp) inp.addEventListener("input", updateZakatCalculation);
      });
      [qasrDistance, qasrUnit, qasrDays].forEach(function (inp) {
        if (inp) {
          inp.addEventListener("input", updateQasrCalculation);
          inp.addEventListener("change", updateQasrCalculation);
        }
      });
      [fitrCount, fitrPerPerson].forEach(function (inp) {
        if (inp) inp.addEventListener("input", updateFitranaCalculation);
      });

      if (askZakatRulingBtn) {
        askZakatRulingBtn.addEventListener("click", function () {
          const r = updateZakatCalculation();
          sendCalculatorQuery(
            "میرا خالص قابلِ زکوٰۃ مال " + r.net + " ہے اور موجودہ نصاب " + r.threshold + " بنتا ہے۔ فقہِ حنفی اور دارالافتاء اہلسنت کے فتاویٰ کے مطابق میری زکوٰۃ (حولانِ حول، زیورات، قرض اور مصارفِ زکوٰۃ سمیت) کا تفصیلی شرعی حکم بیان فرمائیں۔"
          );
        });
      }
      if (askQasrRulingBtn) {
        askQasrRulingBtn.addEventListener("click", function () {
          const r = updateQasrCalculation();
          sendCalculatorQuery(
            "میں " + r.km + " کلومیٹر کے سفر پر جا رہا ہوں اور وہاں مسلسل " + r.days + " دن ٹھہرنے کی نیت ہے۔ دارالافتاء اہلسنت (دعوتِ اسلامی) کے مطابق میری قصر یا اتمام، سنتوں اور واپسی کی نمازوں کا تفصیلی شرعی حکم بیان فرمائیں۔"
          );
        });
      }
      if (askFitranaRulingBtn) {
        askFitranaRulingBtn.addEventListener("click", function () {
          const r = updateFitranaCalculation();
          sendCalculatorQuery(
            "ہمارے " + r.count + " افراد (یا روزے) ہیں اور مقامی نرخ " + r.rate + " کے حساب سے کل رقم " + r.total + " بنتی ہے۔ صدقہ فطر و فدیہ کی شرعی مقدار، وقتِ وجوب اور مستحقین کے احکام دارالافتاء اہلسنت کے مطابق بیان فرمائیں۔"
          );
        });
      }

      openMemoryBtn.addEventListener("click", openMemoryModal);
      [hubTabRulesBtn, hubTabBookmarksBtn, hubTabHistoryBtn, hubTabBackupBtn].forEach(function (btn) {
        if (btn) {
          btn.addEventListener("click", function () {
            switchHubTab(btn.getAttribute("data-hub"));
          });
        }
      });

      if (bookmarkSearchInput) {
        bookmarkSearchInput.addEventListener("input", renderBookmarksUI);
      }
      if (historySearchInput) {
        historySearchInput.addEventListener("input", renderHistoryArchiveUI);
      }

      if (bookmarkReaderListenBtn) {
        bookmarkReaderListenBtn.addEventListener("click", function () {
          if (state.activeBookmarkItem && state.activeBookmarkItem.text) {
            toggleSpeakFatwa(state.activeBookmarkItem.text, bookmarkReaderListenBtn);
          }
        });
      }
      bookmarkReaderCopyBtn.addEventListener("click", function () {
        if (state.activeBookmarkItem) copyPlainText(state.activeBookmarkItem.text);
      });
      bookmarkReaderShareBtn.addEventListener("click", function () {
        if (state.activeBookmarkItem) shareToWhatsApp(state.activeBookmarkItem.text);
      });

      downloadCardPngBtn.addEventListener("click", function () {
        if (!state.generatedCardDataUrl) return;
        const a = document.createElement("a");
        a.href = state.generatedCardDataUrl;
        a.download = "darul_ifta_fatwa_" + Date.now() + ".png";
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        showToast("فتویٰ کارڈ ڈاؤن لوڈ ہو گیا");
      });

      shareCardPngBtn.addEventListener("click", function () {
        if (!state.generatedCardDataUrl) return;
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.shareFatwaImage === "function") {
          try {
            if (bridge.shareFatwaImage(state.generatedCardDataUrl, state.generatedCardCaption)) {
              return;
            }
          } catch (_) {}
        }
        downloadCardPngBtn.click();
      });

      exportBackupBtn.addEventListener("click", function () {
        const jsonStr = buildFullBackupPayload();
        const fileName = "darul_ifta_backup_" + new Date().toISOString().slice(0, 10) + ".json";
        const bridge = getAndroidBridge();
        if (bridge && typeof bridge.shareBackupText === "function") {
          try {
            if (bridge.shareBackupText(jsonStr, fileName)) {
              return;
            }
          } catch (_) {}
        }
        const blob = new Blob([jsonStr], { type: "application/json" });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = fileName;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast("بیک اپ فائل محفوظ کر دی گئی");
      });

      importBackupFileBtn.addEventListener("click", function () {
        importBackupFileInput.click();
      });
      importBackupFileInput.addEventListener("change", function (ev) {
        const file = ev.target.files && ev.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (rEv) {
          try {
            applyBackupPayload(rEv.target.result);
          } catch (_) {
            showToast("بیک اپ فائل درست نہیں ہے");
          }
          importBackupFileInput.value = "";
        };
        reader.readAsText(file);
      });

      restoreBackupPasteBtn.addEventListener("click", function () {
        const raw = backupPasteInput.value.trim();
        if (!raw) {
          showToast("پہلے بیک اپ JSON پیسٹ کریں");
          return;
        }
        try {
          applyBackupPayload(raw);
          backupPasteInput.value = "";
        } catch (_) {
          showToast("درج کردہ بیک اپ JSON درست نہیں ہے");
        }
      });

      saveProfileBtn.addEventListener("click", function () {
        state.memoryProfile = memoryProfileInput.value.trim();
        saveMemoryState();
        showToast("آپ کا تعارف و مستقل نوٹ محفوظ کر لیا گیا");
      });

      addMemoryForm.addEventListener("submit", function (ev) {
        ev.preventDefault();
        const val = newMemoryInput.value.trim();
        if (!val) {
          showToast("براہِ کرم محفوظ کرنے کے لیے کوئی عبارت لکھیں");
          return;
        }
        if (addMemoryNote(val)) {
          newMemoryInput.value = "";
        }
      });

      clearAllMemoryBtn.addEventListener("click", function () {
        state.memoryProfile = "";
        state.memoryNotes = [];
        saveMemoryState();
        showToast("تمام محفوظ معلومات صاف کر دی گئیں");
      });

      openGuideBtn.addEventListener("click", openGuideModal);
      openSettingsBtn.addEventListener("click", openSettingsModal);
      if (headerStatusPill) {
        headerStatusPill.addEventListener("click", openSettingsModal);
      }

      toggleApiKeyVisibilityBtn.addEventListener("click", function () {
        const isHidden = apiKeyInput.type === "password";
        apiKeyInput.type = isHidden ? "text" : "password";
        toggleApiKeyVisibilityBtn.textContent = isHidden ? "چھپائیں" : "دکھائیں";
      });

      modelPresetSelect.addEventListener("change", function () {
        if (modelPresetSelect.value && modelPresetSelect.value !== "custom") {
          modelSelectInput.value = modelPresetSelect.value;
        }
      });

      modelSelectInput.addEventListener("input", syncModelPresetFromInput);

      testApiBtn.addEventListener("click", async function () {
        const key = (apiKeyInput.value || getStoredApiKey() || "").trim();
        let model = normalizeModelId(modelSelectInput.value || DEFAULT_OPENROUTER_MODEL);
        if (modelSelectInput.value.trim() !== model) {
          modelSelectInput.value = model;
          syncModelPresetFromInput();
        }
        if (!key) {
          showApiTestStatus(false, "پہلے اوپر والے خانے میں اپنی OpenRouter API Key درج کریں۔");
          return;
        }
        testApiBtn.disabled = true;
        showApiTestStatus(true, "OpenRouter API کا کنکشن ٹیسٹ کیا جا رہا ہے...");
        try {
          const testModels = model === "openrouter/free" ? ["openrouter/free"] : [model, "openrouter/free"];
          let finalError = "";
          for (let i = 0; i < testModels.length; i++) {
            const candidate = testModels[i];
            const res = await performOpenRouterTransport(key, {
              model: candidate,
              messages: [{ role: "user", content: "Reply with OK only." }],
              max_tokens: 16,
              temperature: 0
            });
            if (!res || res.status === 0) {
              showApiTestStatus(false, "❌ کنکشن ناکام: " + ((res && res.error) || "Network Error"));
              return;
            }
            let parsed = null;
            try { parsed = res.body ? JSON.parse(res.body) : null; } catch (_) {}
            const errObj = parsed && parsed.error ? parsed.error : null;
            if (!res.ok || errObj) {
              const msg = (errObj && errObj.message) ? errObj.message : ("HTTP " + res.status);
              finalError = "❌ API خرابی (" + res.status + " · " + candidate + "): " + msg;
              if ((res.status === 402 || res.status === 404 || res.status === 429) && i < testModels.length - 1) {
                continue;
              }
              showApiTestStatus(false, finalError);
              return;
            }
            const reply = extractAssistantText(parsed);
            if (reply) {
              modelSelectInput.value = candidate;
              syncModelPresetFromInput();
              try {
                localStorage.setItem(STORAGE_KEY_API, key);
                localStorage.setItem(STORAGE_KEY_MODEL, candidate);
              } catch (_) {}
              refreshApiStatusIndicator();
              showApiTestStatus(true, "✅ API 100% کامیابی سے کام کر رہی ہے اور کلید محفوظ ہو گئی! (ماڈل: " + candidate + ")");
              return;
            }
          }
          showApiTestStatus(false, finalError || "⚠️ سرور سے خالی جواب ملا؛ براہِ کرم دوسرا ماڈل منتخب کریں۔");
        } catch (err) {
          showApiTestStatus(false, "❌ ٹیسٹ میں خرابی: " + (err && err.message ? err.message : "Unknown error"));
        } finally {
          testApiBtn.disabled = false;
        }
      });

      function playWalkthroughFromTime(seekSeconds) {
        if (!tutorialVideoPlayer) return;
        videoOverlay.style.display = "none";
        tutorialVideoPlayer.style.display = "block";
        try {
          if (typeof seekSeconds === "number" && seekSeconds >= 0) {
            tutorialVideoPlayer.currentTime = seekSeconds;
          }
          const playPromise = tutorialVideoPlayer.play();
          if (playPromise && typeof playPromise.catch === "function") {
            playPromise.catch(function () {});
          }
        } catch (_) {}
      }

      videoOverlay.addEventListener("click", function () {
        playWalkthroughFromTime(0);
      });

      if (videoChapterPills) {
        videoChapterPills.addEventListener("click", function (ev) {
          const btn = ev.target.closest(".video-chapter-btn");
          if (!btn) return;
          const t = parseFloat(btn.getAttribute("data-seek") || "0");
          videoChapterPills.querySelectorAll(".video-chapter-btn").forEach(function (b) {
            b.classList.toggle("active", b === btn);
          });
          playWalkthroughFromTime(Number.isFinite(t) ? t : 0);
        });
      }

      if (shareTutorialVideoBtn) {
        shareTutorialVideoBtn.addEventListener("click", function () {
          const bridge = getAndroidBridge();
          if (bridge && typeof bridge.shareAssetVideo === "function") {
            try {
              if (bridge.shareAssetVideo("tutorial_walkthrough.mp4")) {
                return;
              }
            } catch (_) {}
          }
          const a = document.createElement("a");
          a.href = TUTORIAL_VIDEO_URL;
          a.download = "DarulIfta_Walkthrough.mp4";
          document.body.appendChild(a);
          a.click();
          document.body.removeChild(a);
          showToast("MP4 ٹیوٹوریل ویڈیو ڈاؤن لوڈ شروع ہو گئی");
        });
      }

      if (openChatInput) {
        openChatInput.addEventListener("input", function () {
          try {
            if (openChatInput.value) {
              localStorage.setItem(STORAGE_KEY_OPEN_DRAFT, openChatInput.value);
            } else {
              localStorage.removeItem(STORAGE_KEY_OPEN_DRAFT);
            }
          } catch (_) {}
        });
      }

      settingsForm.addEventListener("submit", function (ev) {
        ev.preventDefault();
        const key = apiKeyInput.value.trim();
        const model = normalizeModelId(modelSelectInput.value.trim() || DEFAULT_OPENROUTER_MODEL);
        try {
          if (key) {
            localStorage.setItem(STORAGE_KEY_API, key);
          } else {
            localStorage.removeItem(STORAGE_KEY_API);
          }
          localStorage.setItem(STORAGE_KEY_MODEL, model);
        } catch (_) {}
        refreshApiStatusIndicator();
        closeModalById("settingsModal");
        showToast(key ? "OpenRouter API Key اور ماڈل محفوظ کر دیے گئے" : (isAutoBridgeKeyActive() ? "خودکار Secrets کنکشن بحال کر دیا گیا" : "مقامی کلید ہٹا دی گئی"));
      });

      clearApiKeyBtn.addEventListener("click", function () {
        apiKeyInput.value = "";
        apiTestResult.style.display = "none";
        try {
          localStorage.removeItem(STORAGE_KEY_API);
        } catch (_) {}
        refreshApiStatusIndicator();
        showToast("ذاتی مقامی کلید حذف کر دی گئی");
      });

      document.querySelectorAll("[data-close]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          closeModalById(btn.getAttribute("data-close"));
        });
      });

      [guideModal, settingsModal, memoryModal, cardPreviewModal, bookmarkReaderModal, toolsModal, listenChoiceModal, lightboxModal, spotlightModal].forEach(function (backdrop) {
        if (backdrop) {
          backdrop.addEventListener("click", function (ev) {
            if (ev.target === backdrop) {
              closeModalById(backdrop.id);
            }
          });
        }
      });

      /* ==========================================================================
         INITIALIZE
         ========================================================================== */
      if (tabQuranBtn) {
        tabQuranBtn.addEventListener("click", function () { switchTab("pageQuranTafsir"); });
      }
      if (tabHadithBtn) {
        tabHadithBtn.addEventListener("click", function () { switchTab("pageHadithBooks"); });
      }
      if (tabSuiteBtn) {
        tabSuiteBtn.addEventListener("click", function () { switchTab("pageIslamicSuite"); });
      }

      /* ==========================================================================
         ISLAMIC MEGA SUITE: PRAYER TIMES, QIBLA, MIRAS, 99 NAMES, GLOSSARY, TOPICS & IBADAT
         ========================================================================== */
      const suiteSubtabsBar = document.getElementById("suiteSubtabsBar");
      const prayerCitySelect = document.getElementById("prayerCitySelect");
      const detectGpsLocationBtn = document.getElementById("detectGpsLocationBtn");
      const prayerTimesGrid = document.getElementById("prayerTimesGrid");
      const nextPrayerCountdownBadge = document.getElementById("nextPrayerCountdownBadge");
      const qiblaNeedleGroup = document.getElementById("qiblaNeedleGroup");
      const qiblaBearingText = document.getElementById("qiblaBearingText");
      const qiblaDistanceText = document.getElementById("qiblaDistanceText");

      if (suiteSubtabsBar) {
        suiteSubtabsBar.addEventListener("click", function (ev) {
          const btn = ev.target.closest(".suite-subtab-btn");
          if (!btn) return;
          const targetId = btn.getAttribute("data-suite");
          suiteSubtabsBar.querySelectorAll(".suite-subtab-btn").forEach(function (b) {
            b.classList.toggle("active", b === btn);
          });
          if (pageIslamicSuite) {
            pageIslamicSuite.querySelectorAll(".suite-panel").forEach(function (p) {
              p.classList.toggle("active", p.id === targetId);
            });
          }
        });
      }

      let activeCoords = { lat: 24.8607, lng: 67.0011, tz: 5, name: "Karachi" };

      function deg2rad(d) { return (d * Math.PI) / 180; }
      function rad2deg(r) { return (r * 180) / Math.PI; }
      function fixAngle(a) { return a - 360 * Math.floor(a / 360); }
      function fixHour(h) { return h - 24 * Math.floor(h / 24); }

      function computeSolarDay(date) {
        const y = date.getFullYear();
        const m = date.getMonth() + 1;
        const d = date.getDate();
        let yy = y, mm = m;
        if (mm <= 2) { yy -= 1; mm += 12; }
        const A = Math.floor(yy / 100);
        const B = 2 - A + Math.floor(A / 4);
        const jd = Math.floor(365.25 * (yy + 4716)) + Math.floor(30.6001 * (mm + 1)) + d + B - 1524.5;
        const n = jd - 2451545.0;
        const g = fixAngle(357.529 + 0.98560028 * n);
        const q = fixAngle(280.459 + 0.98564736 * n);
        const L = fixAngle(q + 1.915 * Math.sin(deg2rad(g)) + 0.020 * Math.sin(deg2rad(2 * g)));
        const e = 23.439 - 0.00000036 * n;
        const ra = rad2deg(Math.atan2(Math.cos(deg2rad(e)) * Math.sin(deg2rad(L)), Math.cos(deg2rad(L)))) / 15;
        const eqt = q / 15 - fixHour(ra);
        const decl = rad2deg(Math.asin(Math.sin(deg2rad(e)) * Math.sin(deg2rad(L))));
        return { eqt: eqt, decl: decl };
      }

      function sunAngleTime(angle, lat, decl, midDay, ccw) {
        const num = -Math.sin(deg2rad(angle)) - Math.sin(deg2rad(decl)) * Math.sin(deg2rad(lat));
        const den = Math.cos(deg2rad(decl)) * Math.cos(deg2rad(lat));
        const ratio = Math.max(-0.999, Math.min(0.999, num / den));
        const t = rad2deg(Math.acos(ratio)) / 15;
        return midDay + (ccw ? -t : t);
      }

      function asrAngleTime(factor, lat, decl, midDay) {
        const angle = -rad2deg(Math.atan(1 / (factor + Math.tan(deg2rad(Math.abs(lat - decl))))));
        return sunAngleTime(angle, lat, decl, midDay, false);
      }

      function formatPrayerHour(h) {
        if (!Number.isFinite(h)) return "--:--";
        let totalMin = Math.round(fixHour(h + 0.5 / 60) * 60);
        const hr24 = Math.floor(totalMin / 60) % 24;
        const min = totalMin % 60;
        const ampm = hr24 >= 12 ? "PM" : "AM";
        const hr12 = hr24 % 12 === 0 ? 12 : hr24 % 12;
        return String(hr12).padStart(2, "0") + ":" + String(min).padStart(2, "0") + " " + ampm;
      }

      function computePrayerSchedule(coords) {
        const now = new Date();
        const solar = computeSolarDay(now);
        const midDay = fixHour(12 + coords.tz - coords.lng / 15 - solar.eqt);
        const fajr = sunAngleTime(18, coords.lat, solar.decl, midDay, true);
        const sunrise = sunAngleTime(0.833, coords.lat, solar.decl, midDay, true);
        const ishraq = sunrise + 20 / 60;
        const zawal = midDay - 10 / 60;
        const zuhr = midDay + 2 / 60;
        const asrHanafi = asrAngleTime(2, coords.lat, solar.decl, midDay);
        const maghrib = sunAngleTime(0.833, coords.lat, solar.decl, midDay, false) + 2 / 60;
        const isha = sunAngleTime(18, coords.lat, solar.decl, midDay, false);
        return [
          { key: "sehri", label: "ختمِ سحری / فجر", hour: fajr },
          { key: "sunrise", label: "طلوعِ آفتاب", hour: sunrise },
          { key: "ishraq", label: "اشراق (20 منٹ بعد)", hour: ishraq },
          { key: "zawal", label: "زوال (نصف النہار)", hour: zawal },
          { key: "zuhr", label: "نمازِ ظہر", hour: zuhr },
          { key: "asr", label: "نمازِ عصر (حنفی)", hour: asrHanafi },
          { key: "maghrib", label: "مغرب / افطار", hour: maghrib },
          { key: "isha", label: "نمازِ عشاء", hour: isha },
          { key: "tahajjud", label: "نصفِ شب / تہجد", hour: fixHour(maghrib + (fixHour(fajr + 24 - maghrib) / 2)) }
        ];
      }

      function updateQiblaAndPrayers() {
        if (!prayerTimesGrid) return;
        const schedule = computePrayerSchedule(activeCoords);
        const now = new Date();
        const curHours = now.getHours() + now.getMinutes() / 60 + now.getSeconds() / 3600;
        let nextItem = schedule[0];
        let minDiff = 999;
        schedule.forEach(function (item) {
          if (item.key === "zawal" || item.key === "sunrise" || item.key === "tahajjud") return;
          const diff = item.hour - curHours;
          if (diff > 0 && diff < minDiff) {
            minDiff = diff;
            nextItem = item;
          }
        });
        if (minDiff === 999) {
          minDiff = schedule[0].hour + 24 - curHours;
          nextItem = schedule[0];
        }
        const remMin = Math.round(minDiff * 60);
        const remH = Math.floor(remMin / 60);
        const remM = remMin % 60;
        if (nextPrayerCountdownBadge) {
          nextPrayerCountdownBadge.textContent =
            "اگلی نماز: " + nextItem.label + " (" + remH + " گھنٹے " + remM + " منٹ باقی)";
        }

        prayerTimesGrid.innerHTML = "";
        schedule.forEach(function (item) {
          const tile = document.createElement("div");
          tile.className = "prayer-tile" + (item.key === nextItem.key ? " next-up" : "");
          tile.innerHTML =
            '<div class="prayer-name">' + escapeHtml(item.label) + "</div>" +
            '<div class="prayer-time">' + escapeHtml(formatPrayerHour(item.hour)) + "</div>";
          prayerTimesGrid.appendChild(tile);
        });

        const kLat = deg2rad(21.4225);
        const kLng = deg2rad(39.8262);
        const uLat = deg2rad(activeCoords.lat);
        const uLng = deg2rad(activeCoords.lng);
        const dLng = kLng - uLng;
        const y = Math.sin(dLng);
        const x = Math.cos(uLat) * Math.tan(kLat) - Math.sin(uLat) * Math.cos(dLng);
        const bearing = fixAngle(rad2deg(Math.atan2(y, x)));
        const R = 6371;
        const a = Math.sin((kLat - uLat) / 2) ** 2 + Math.cos(uLat) * Math.cos(kLat) * Math.sin(dLng / 2) ** 2;
        const distKm = Math.round(2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));

        if (qiblaNeedleGroup) {
          qiblaNeedleGroup.setAttribute("transform", "rotate(" + bearing.toFixed(1) + " 80 80)");
        }
        if (qiblaBearingText) {
          qiblaBearingText.textContent = "سمتِ قبلہ: " + bearing.toFixed(1) + "° (شمال سے رخ)";
        }
        if (qiblaDistanceText) {
          qiblaDistanceText.textContent = activeCoords.name + " سے کعبۃ اللہ کا فاصلہ: " + distKm.toLocaleString("en-US") + " کلومیٹر";
        }
      }

      if (prayerCitySelect) {
        prayerCitySelect.addEventListener("change", function () {
          const parts = prayerCitySelect.value.split(",");
          if (parts.length >= 4) {
            activeCoords = {
              lat: parseFloat(parts[0]),
              lng: parseFloat(parts[1]),
              tz: parseFloat(parts[2]),
              name: parts[3]
            };
            updateQiblaAndPrayers();
          }
        });
      }

      if (detectGpsLocationBtn) {
        detectGpsLocationBtn.addEventListener("click", function () {
          if (!navigator.geolocation) {
            showToast("اس ڈیوائس پر GPS دستیاب نہیں ہے؛ اوپر سے اپنا شہر منتخب کریں");
            return;
          }
          navigator.geolocation.getCurrentPosition(
            function (pos) {
              activeCoords = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude,
                tz: -new Date().getTimezoneOffset() / 60,
                name: "موجودہ مقام"
              };
              updateQiblaAndPrayers();
              showToast("موجودہ لوکیشن کے مطابق اوقاتِ نماز و سمتِ قبلہ اپڈیٹ ہو گئے");
            },
            function () {
              showToast("لوکیشن کی اجازت نہیں ملی؛ فہرست سے شہر منتخب کریں");
            }
          );
        });
      }

      // Miras, Mehr & Weights Calculators
      const mirasEstate = document.getElementById("mirasEstate");
      const mirasSpouse = document.getElementById("mirasSpouse");
      const mirasFather = document.getElementById("mirasFather");
      const mirasMother = document.getElementById("mirasMother");
      const mirasSons = document.getElementById("mirasSons");
      const mirasDaughters = document.getElementById("mirasDaughters");
      const mirasResultBox = document.getElementById("mirasResultBox");
      const askMirasFatwaBtn = document.getElementById("askMirasFatwaBtn");
      const mehrSilverRate = document.getElementById("mehrSilverRate");
      const mehrResultBox = document.getElementById("mehrResultBox");
      const weightConvValue = document.getElementById("weightConvValue");
      const weightConvUnit = document.getElementById("weightConvUnit");
      const weightConvResultBox = document.getElementById("weightConvResultBox");

      function updateMirasCalculation() {
        if (!mirasResultBox) return;
        const estate = Math.max(0, parseFloat(mirasEstate.value) || 0);
        const spouse = mirasSpouse.value;
        const hasFather = mirasFather.value === "1";
        const hasMother = mirasMother.value === "1";
        const sons = Math.max(0, parseInt(mirasSons.value, 10) || 0);
        const daughters = Math.max(0, parseInt(mirasDaughters.value, 10) || 0);
        const hasChildren = sons > 0 || daughters > 0;

        const shares = [];
        let fixedSum = 0;

        if (spouse === "wife") {
          const s = hasChildren ? 1 / 8 : 1 / 4;
          shares.push({ label: "بیوی (" + (hasChildren ? "1/8" : "1/4") + ")", frac: s });
          fixedSum += s;
        } else if (spouse === "husband") {
          const s = hasChildren ? 1 / 4 : 1 / 2;
          shares.push({ label: "شوہر (" + (hasChildren ? "1/4" : "1/2") + ")", frac: s });
          fixedSum += s;
        }

        if (hasMother) {
          const s = hasChildren ? 1 / 6 : 1 / 3;
          shares.push({ label: "والدہ (" + (hasChildren ? "1/6" : "1/3") + ")", frac: s });
          fixedSum += s;
        }

        if (hasFather && hasChildren) {
          shares.push({ label: "والد (1/6 ذوی الفروض)", frac: 1 / 6 });
          fixedSum += 1 / 6;
        }

        let residual = Math.max(0, 1 - fixedSum);
        if (sons > 0) {
          const parts = sons * 2 + daughters;
          const unit = residual / parts;
          shares.push({ label: sons + " بیٹا/بیٹے (عصبہ 2 حصے فی بیٹا)", frac: unit * 2 * sons });
          if (daughters > 0) {
            shares.push({ label: daughters + " بیٹی/بیٹیاں (عصبہ 1 حصہ فی بیٹی)", frac: unit * daughters });
          }
          residual = 0;
        } else if (daughters > 0) {
          const dFrac = daughters === 1 ? 1 / 2 : 2 / 3;
          shares.push({ label: daughters + " بیٹی/بیٹیاں (" + (daughters === 1 ? "1/2" : "2/3") + ")", frac: dFrac });
          fixedSum += dFrac;
          residual = Math.max(0, 1 - fixedSum);
        }

        if (hasFather && sons === 0 && residual > 0.0001) {
          shares.push({ label: "والد بطور عصبہ (بقیہ حصہ)", frac: residual });
          residual = 0;
        }

        const totalFrac = shares.reduce(function (acc, it) { return acc + it.frac; }, 0);
        const norm = totalFrac > 0 ? totalFrac : 1;
        let html = "<div><strong>تخمینی شرعی تقسیمِ ترکہ (" + (totalFrac > 1.001 ? "عول لاگو" : "فقہِ حنفی") + "):</strong></div>";
        shares.forEach(function (it) {
          const pct = (it.frac / norm) * 100;
          const amt = Math.round((it.frac / norm) * estate);
          html += "<div>• " + escapeHtml(it.label) + ": <strong>" + pct.toFixed(2) + "%</strong> (" + amt.toLocaleString("en-US") + ")</div>";
        });
        html += '<div style="font-size:0.78rem; color:var(--ink-500); margin-top:4px;">تنبیہ: وراثت کا حتمی فتویٰ تمام ورثاء، وصیت اور قرض کی تفصیل کے ساتھ دارالافتاء سے حاصل کریں۔</div>';
        mirasResultBox.innerHTML = html;
      }

      if (askMirasFatwaBtn) {
        askMirasFatwaBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          openChatInput.value =
            "وراثت کا مسئلہ: کل ترکہ " + mirasEstate.value + " ہے، ورثاء میں " +
            (mirasSpouse.value === "wife" ? "1 بیوی، " : mirasSpouse.value === "husband" ? "شوہر، " : "") +
            (mirasFather.value === "1" ? "والد، " : "") +
            (mirasMother.value === "1" ? "والدہ، " : "") +
            mirasSons.value + " بیٹے اور " + mirasDaughters.value +
            " بیٹیاں شامل ہیں۔ فقہِ حنفی اور دارالافتاء اہلسنت کے مطابق ہر وارث کا مکمل شرعی حصہ دلائل سمیت بیان فرمائیں۔";
          openChatInput.focus();
          window.scrollTo({ top: 0, behavior: "smooth" });
        });
      }

      function updateMehrAndWeights() {
        if (mehrResultBox && mehrSilverRate) {
          const rate = Math.max(0, parseFloat(mehrSilverRate.value) || 0);
          const minMehr = Math.round(30.618 * rate);
          const fatimiMehr = Math.round(1530.9 * rate);
          mehrResultBox.innerHTML =
            "<div><strong>کم از کم شرعی مہر (10 درہم = 30.618g چاندی):</strong> " + minMehr.toLocaleString("en-US") + "</div>" +
            "<div class=\"calc-amount\">مہرِ فاطمی (500 درہم = 1530.9g / 131.25 تولہ چاندی): " + fatimiMehr.toLocaleString("en-US") + "</div>";
        }
        if (weightConvResultBox && weightConvValue && weightConvUnit) {
          const val = Math.max(0, parseFloat(weightConvValue.value) || 0);
          const unit = weightConvUnit.value;
          const factors = { tola: 11.664, gram: 1, dirham: 3.0618, mithqal: 4.374, saa: 4096 };
          const grams = val * (factors[unit] || 1);
          weightConvResultBox.innerHTML =
            "<div><strong>گرام:</strong> " + grams.toFixed(2) + " g  |  <strong>تولہ:</strong> " + (grams / 11.664).toFixed(3) + "</div>" +
            "<div><strong>درہمِ شرعی:</strong> " + (grams / 3.0618).toFixed(2) + "  |  <strong>مثقال:</strong> " + (grams / 4.374).toFixed(2) + "</div>";
        }
      }

      [mirasEstate, mirasSpouse, mirasFather, mirasMother, mirasSons, mirasDaughters].forEach(function (el) {
        if (el) {
          el.addEventListener("input", updateMirasCalculation);
          el.addEventListener("change", updateMirasCalculation);
        }
      });
      if (mehrSilverRate) mehrSilverRate.addEventListener("input", updateMehrAndWeights);
      if (weightConvValue) weightConvValue.addEventListener("input", updateMehrAndWeights);
      if (weightConvUnit) weightConvUnit.addEventListener("change", updateMehrAndWeights);

      // 99 Names of Allah (Asma-ul-Husna)
      const ASMA_UL_HUSNA = [
        ["الرَّحْمٰنُ","نہایت مہربان"],["الرَّحِیْمُ","نہایت رحم فرمانے والا"],["الْمَلِکُ","حقیقی بادشاہ"],["الْقُدُّوْسُ","ہر عیب سے پاک"],["السَّلَامُ","سلامتی دینے والا"],
        ["الْمُؤْمِنُ","امن عطا فرمانے والا"],["الْمُہَیْمِنُ","نگہبان و محافظ"],["الْعَزِیْزُ","غلبے والا"],["الْجَبَّارُ","زبردست حکمت والا"],["الْمُتَکَبِّرُ","بڑائی و عظمت والا"],
        ["الْخَالِقُ","پیدا فرمانے والا"],["الْبَارِئُ","عدم سے وجود میں لانے والا"],["الْمُصَوِّرُ","صورت گری فرمانے والا"],["الْغَفَّارُ","بے حد بخشنے والا"],["الْقَہَّارُ","سب پر غالب"],
        ["الْوَہَّابُ","بے حساب عطا فرمانے والا"],["الرَّزَّاقُ","سب کو رزق دینے والا"],["الْفَتَّاحُ","رحمت کے دروازے کھولنے والا"],["الْعَلِیْمُ","ہر چیز کا علم رکھنے والا"],["الْقَابِضُ","روزی تنگ کرنے والا"],
        ["الْبَاسِطُ","روزی کشادہ کرنے والا"],["الْخَافِضُ","سرکشوں کو پست کرنے والا"],["الرَّافِعُ","مومنوں کو بلندی دینے والا"],["الْمُعِزُّ","عزت عطا فرمانے والا"],["الْمُذِلُّ","ذلت دینے والا"],
        ["السَّمِیْعُ","ہر آواز سننے والا"],["الْبَصِیْرُ","ہر چیز دیکھنے والا"],["الْحَکَمُ","حتمی فیصلہ فرمانے والا"],["الْعَدْلُ","سراپا عدل"],["اللَّطِیْفُ","باریک بین و مہربان"],
        ["الْخَبِیْرُ","ہر بات سے باخبر"],["الْحَلِیْمُ","نہایت بردبار"],["الْعَظِیْمُ","عظمت و شان والا"],["الْغَفُوْرُ","بہت زیادہ بخشنے والا"],["الشَّکُوْرُ","نیکی کی قدردانی فرمانے والا"],
        ["الْعَلِیُّ","سب سے بلند"],["الْکَبِیْرُ","سب سے بڑا"],["الْحَفِیْظُ","سب کا محافظ"],["الْمُقِیْتُ","قوت و رزق پہنچانے والا"],["الْحَسِیْبُ","کفایت و حساب فرمانے والا"],
        ["الْجَلِیْلُ","جلال و بزرگی والا"],["الْکَرِیْمُ","نہایت کرم فرمانے والا"],["الرَّقِیْبُ","ہر حال کا نگران"],["الْمُجِیْبُ","دعائیں قبول فرمانے والا"],["الْوَاسِعُ","وسعت و رحمت والا"],
        ["الْحَکِیْمُ","کامل حکمت والا"],["الْوَدُوْدُ","بندوں سے محبت فرمانے والا"],["الْمَجِیْدُ","بڑی شان و شرف والا"],["الْبَاعِثُ","موت کے بعد اٹھانے والا"],["الشَّہِیْدُ","ہر جگہ حاضر و گواہ"],
        ["الْحَقُّ","سراپا حق و سچ"],["الْوَکِیْلُ","کارساز"],["الْقَوِیُّ","کامل قوت والا"],["الْمَتِیْنُ","مضبوط ترین طاقت والا"],["الْوَلِیُّ","دوست و مددگار"],
        ["الْحَمِیْدُ","ہر تعریف کا مستحق"],["الْمُحْصِیْ","ہر شے کو شمار میں رکھنے والا"],["الْمُبْدِئُ","پہلی بار پیدا فرمانے والا"],["الْمُعِیْدُ","دوبارہ پیدا فرمانے والا"],["الْمُحْیِیْ","زندگی بخشنے والا"],
        ["الْمُمِیْتُ","موت دینے والا"],["الْحَیُّ","ہمیشہ زندہ"],["الْقَیُّوْمُ","سب کو قائم رکھنے والا"],["الْوَاجِدُ","ہر چیز پانے والا"],["الْمَاجِدُ","عزت و بزرگی والا"],
        ["الْوَاحِدُ","یکتا و بے مثال"],["الْاَحَدُ","ذات و صفات میں ایک"],["الصَّمَدُ","بے نیاز، سب کا سہارا"],["الْقَادِرُ","ہر شے پر قدرت رکھنے والا"],["الْمُقْتَدِرُ","کامل قدرت والا"],
        ["الْمُقَدِّمُ","آگے بڑھانے والا"],["الْمُؤَخِّرُ","پیچھے ہٹانے والا"],["الْاَوَّلُ","سب سے پہلے"],["الْآخِرُ","سب کے بعد باقی"],["الظَّاہِرُ","اپنی نشانیوں سے آشکار"],
        ["الْبَاطِنُ","نگاہوں سے پوشیدہ"],["الْوَالِیْ","مالک و متصرف"],["الْمُتَعَالِیْ","نہایت بلند و برتر"],["الْبَرُّ","احسان فرمانے والا"],["التَّوَّابُ","توبہ قبول فرمانے والا"],
        ["الْمُنْتَقِمُ","ظالموں سے انتقام لینے والا"],["الْعَفُوُّ","درگزر فرمانے والا"],["الرَّؤُوْفُ","نہایت شفیق"],["مَالِکُ الْمُلْکِ","ساری کائنات کا مالک"],["ذُوالْجَلَالِ وَالْاِکْرَامِ","جلال و کرم والا"],
        ["الْمُقْسِطُ","انصاف قائم فرمانے والا"],["الْجَامِعُ","سب کو جمع فرمانے والا"],["الْغَنِیُّ","بے پروا و غنی"],["الْمُغْنِیْ","غنی کرنے والا"],["الْمَانِعُ","نقصان سے روکنے والا"],
        ["الضَّارُّ","حکمت سے ضرر پہنچانے والا"],["النَّافِعُ","نفع پہنچانے والا"],["النُّوْرُ","نور بخشنے والا"],["الْہَادِیْ","سیدھا راستہ دکھانے والا"],["الْبَدِیْعُ","بے مثال پیدا فرمانے والا"],
        ["الْبَاقِیْ","ہمیشہ رہنے والا"],["الْوَارِثُ","سب کے بعد باقی رہنے والا"],["الرَّشِیْدُ","ہدایت و راستی والا"],["الصَّبُوْرُ","نہایت صبر و حلم والا"]
      ];

      const asmaHusnaGrid = document.getElementById("asmaHusnaGrid");
      const asmaSearchInput = document.getElementById("asmaSearchInput");

      function renderAsmaHusna() {
        if (!asmaHusnaGrid) return;
        const q = (asmaSearchInput ? asmaSearchInput.value : "").trim().toLowerCase();
        asmaHusnaGrid.innerHTML = "";
        ASMA_UL_HUSNA.forEach(function (pair, idx) {
          if (q && pair[0].toLowerCase().indexOf(q) === -1 && pair[1].toLowerCase().indexOf(q) === -1) return;
          const card = document.createElement("div");
          card.className = "asma-card";
          card.innerHTML =
            '<div style="display:flex; justify-content:space-between; align-items:center;">' +
            '<span class="quick-card-num">' + (idx + 1) + "</span>" +
            '<button type="button" class="btn-doc-action" style="padding:2px 8px; font-size:0.72rem;">سنیں</button>' +
            "</div>" +
            '<div class="asma-ar">' + escapeHtml(pair[0]) + "</div>" +
            '<div class="asma-ur">' + escapeHtml(pair[1]) + "</div>";
          const btn = card.querySelector("button");
          btn.addEventListener("click", function () {
            toggleSpeakFatwa(pair[0] + " — " + pair[1], btn);
          });
          asmaHusnaGrid.appendChild(card);
        });
      }
      if (asmaSearchInput) asmaSearchInput.addEventListener("input", renderAsmaHusna);

      const FIQH_GLOSSARY = [
        ["فرضِ عین", "وہ قطعی حکم جو ہر عاقل بالغ مسلمان پر بذاتِ خود لازم ہو (جیسے پنج وقتہ نماز)۔ اس کا منکر کافر اور بلاعذر تارک فاسق ہے۔"],
        ["فرضِ کفایہ", "وہ فرض جو کچھ مسلمانوں کے ادا کرنے سے سب کی طرف سے ادا ہو جائے، جیسے نمازِ جنازہ۔"],
        ["واجب", "دلیلِ ظنی سے ثابت شدہ ضروری حکم؛ اس کا بلاعذر چھوڑنے والا گنہگار ہے مگر منکر کافر نہیں (جیسے وتر، عیدین)۔"],
        ["سنتِ مؤکدہ", "وہ عمل جسے نبی کریم ﷺ نے ہمیشہ کیا اور بلاعذر ترک کرنا ملامت و گناہ کا باعث ہے (جیسے فجر و ظہر کی مؤکدہ سنتیں)۔"],
        ["سنتِ غیر مؤکدہ", "وہ عمل جو حضور ﷺ نے ترغیب یا فضیلت کے طور پر کیا اور کبھی ترک بھی فرمایا (جیسے عصر و عشاء کی پہلی 4 سنتیں)۔"],
        ["مستحب / نفل", "وہ نیکی جس کے کرنے پر ثواب ملتا ہے اور چھوڑنے پر کوئی گناہ نہیں۔"],
        ["مکروہِ تحریمی", "حرام کے قریب ناپسندیدہ عمل؛ دلیلِ ظنی سے ممانعت ثابت ہو، اس سے بچنا لازم اور ارتکاب گناہ ہے۔"],
        ["مکروہِ تنزیہی", "خلافِ اولیٰ و ناپسندیدہ عمل، جس کا چھوڑنا بہتر ہے مگر کرنے پر عذاب نہیں۔"],
        ["حرامِ قطعی", "دلیلِ قطعی سے منع شدہ عمل؛ اس کا کرنا کبیرہ گناہ اور حلال جاننا کفر ہے۔"],
        ["نصابِ زکوٰۃ", "ساڑھے سات تولہ سونا (87.48 گرام) یا ساڑھے باون تولہ چاندی (612.36 گرام) یا ان کی مالیت کے برابر مال۔"],
        ["حولانِ حول", "نصاب کے مالک بننے کے بعد اس پر پورا ایک قمری (ہجری) سال گزر جانا۔"],
        ["مسافرِ شرعی", "وہ شخص جو کم از کم 92 کلومیٹر سفر کی نیت سے اپنی آبادی کی حدود سے باہر نکلے اور 15 دن سے کم قیام کا ارادہ رکھے۔"],
        ["قصر و اتمام", "شرعی مسافر کا 4 رکعت والی فرض نمازیں 2 رکعت پڑھنا قصر، اور مقیم کی 4 رکعت مکمل پڑھنا اتمام کہلاتا ہے۔"],
        ["مسح علی الخفین", "مخصوص شرعی شرائط کے ساتھ چمڑے کے موزوں پر وضو کے دوران مسح کرنا (مقیم کے لیے 24 گھنٹے اور مسافر کے لیے 72 گھنٹے)۔"],
        ["تیمم", "پانی نہ ملنے یا بیماری کے شرعی عذر کی وجہ سے پاک مٹی یا پتھر سے وضو/غسل کی جگہ طہارت حاصل کرنا۔"],
        ["سجدۂ سہو", "نماز میں کسی واجب کے بھولے سے چھوٹ جانے یا تاخیر ہونے پر آخرِ قعدہ میں التحیات کے بعد دو سجدے کرنا۔"],
        ["صاعِ حنفی", "تقریباً 4 کلو 96 گرام (فدیہ و صدقہ فطر میں جو/کھجور کی مقدار 1 صاع اور گندم نصف صاع 2.048 کلوگرام ہے)۔"],
        ["فدیہ و کفارہ", "دائمی عذر سے روزہ نہ رکھ سکنے پر فی روزہ نصف صاع گندم یا قیمت فدیہ ہے، جبکہ بلاعذر روزہ توڑنے پر 60 مسلسل روزے یا 60 مساکین کو کھانا کفارہ ہے۔"],
        ["عشر (زکوٰۃِ زمین)", "بارانی زمین کی پیداوار کا دسواں حصہ (10%) اور مصنوعی آبپاشی والی زمین کا بیسواں حصہ (5%) شرعی حقدار کو دینا۔"],
        ["قربانی کا نصاب", "10 تا 12 ذوالحجہ کے ایام میں حاجتِ اصلیہ سے زائد ساڑھے باون تولہ چاندی کی مالیت کا مالک ہونا قربانی کو واجب کرتا ہے۔"],
        ["عول (وراثت)", "جب ذوی الفروض کے مقررہ حصوں کا مجموعہ اصل ترکہ سے بڑھ جائے تو ہر وارث کے حصے میں متناسب کمی کرنا۔"],
        ["رد (وراثت)", "جب ذوی الفروض کو حصے دینے کے بعد مال بچ جائے اور کوئی عصبہ نہ ہو تو زوجین کے علاوہ باقی ورثاء پر تقسیم کرنا۔"],
        ["وقفِ شرعی", "کسی عین مال کو اللہ تعالیٰ کی ملکیت میں کر کے اس کا نفع مسجد، مدرسہ یا مساکین کے لیے ہمیشہ کے لیے مقرر کرنا۔"],
        ["وصیتِ شرعی", "میت کی طرف سے غیر وارث کے حق میں کل ترکے کے زیادہ سے زیادہ ایک تہائی (1/3) مال کی وصیت؛ ورثاء کی اجازت کے بغیر وارث کے حق میں وصیت نافذ نہیں۔"],
        ["خُلع", "میاں بیوی کی باہمی رضامندی سے مال یا مہر کے عوض نکاح ختم کر کے طلاقِ بائن واقع کرنا۔"],
        ["استحسان", "کسی قوی شرعی دلیل یا عرفِ صحیح و آسانی کی وجہ سے ظاہر قیاس کو چھوڑ کر بہتر حکم اختیار کرنا۔"],
        ["عرف و تعامل", "اہلِ اسلام یا مقامی معاشرے کا وہ جائز رواج جو شریعت کے کسی نص سے نہ ٹکراتا ہو۔"],
        ["بیعِ فاسد", "وہ خرید و فروخت جو اصلاً تو مشروع ہو مگر اس میں کوئی ناجائز شرط یا جہالتِ فاحشہ شامل ہو۔"]
      ];

      const fiqhGlossaryGrid = document.getElementById("fiqhGlossaryGrid");
      const glossarySearchInput = document.getElementById("glossarySearchInput");

      function renderFiqhGlossary() {
        if (!fiqhGlossaryGrid) return;
        const q = (glossarySearchInput ? glossarySearchInput.value : "").trim().toLowerCase();
        fiqhGlossaryGrid.innerHTML = "";
        FIQH_GLOSSARY.forEach(function (row) {
          if (q && row[0].toLowerCase().indexOf(q) === -1 && row[1].toLowerCase().indexOf(q) === -1) return;
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "encyclo-item";
          btn.innerHTML =
            '<div style="font-weight:700; color:var(--emerald-900); margin-bottom:4px;">' + escapeHtml(row[0]) + "</div>" +
            '<div style="font-size:0.82rem; color:var(--ink-700); line-height:1.65;">' + escapeHtml(row[1]) + "</div>" +
            '<div style="font-size:0.72rem; color:var(--gold-600); margin-top:4px; font-weight:700;">← تفصیلی فتویٰ و مثالیں پوچھیں</div>';
          btn.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion("فقہِ حنفی اور دارالافتاء اہلسنت کی کتب کے مطابق اصطلاح «" + row[0] + "» کی مکمل تعریف، شرعی حکم اور عملی مثالیں دلائل سمیت بیان فرمائیں۔");
          });
          fiqhGlossaryGrid.appendChild(btn);
        });
      }
      if (glossarySearchInput) glossarySearchInput.addEventListener("input", renderFiqhGlossary);

      // 36 Blessed Names of Sayyiduna Rasoolullah ﷺ
      const ASMA_UN_NABI = [
        ["مُحَمَّدٌ ﷺ", "بے حد تعریف کیے گئے"], ["أَحْمَدُ ﷺ", "سب سے زیادہ حمد کرنے والے"], ["حَامِدٌ ﷺ", "اللہ کی حمد کرنے والے"],
        ["مَحْمُودٌ ﷺ", "تعریف کیے گئے"], ["قَاسِمٌ ﷺ", "نعمتیں تقسیم فرمانے والے"], ["عَاقِبٌ ﷺ", "سب انبیاء کے بعد تشریف لانے والے"],
        ["فَاتِحٌ ﷺ", "دروازۂ رحمت کھولنے والے"], ["شَاهِدٌ ﷺ", "حاضر و ناظر گواہ"], ["حَاشِرٌ ﷺ", "حشر میں سب سے پہلے اٹھنے والے"],
        ["مَاحٍ ﷺ", "کفر کو مٹانے والے"], ["دَاعٍ ﷺ", "اللہ کی طرف بلانے والے"], ["سِرَاجٌ مُّنِیرٌ ﷺ", "روشن آفتابِ ہدایت"],
        ["رَؤُوفٌ ﷺ", "نہایت شفیق"], ["رَحِيمٌ ﷺ", "بہت مہربان"], ["طٰہٰ ﷺ", "اے محبوبِ کامل"],
        ["يٰسٓ ﷺ", "اے سردارِ انبیاء"], ["مُزَّمِّلٌ ﷺ", "کملی اوڑھنے والے"], ["مُدَّثِّرٌ ﷺ", "چادر اوڑھنے والے"],
        ["مُصْطَفٰی ﷺ", "چنے ہوئے برگزیدہ"], ["مُجْتَبٰی ﷺ", "منتخب فرمائے گئے"], ["مُرْتَضٰی ﷺ", "پسندیدۂ بارگاہِ الٰہی"],
        ["نَبِيُّ التَّوْبَةِ ﷺ", "توبہ کی تعلیم دینے والے نبی"], ["نَبِيُّ الرَّحْمَةِ ﷺ", "نبیِ رحمت"], ["رَحْمَةٌ لِّلْعَالَمِينَ ﷺ", "تمام جہانوں کے لیے رحمت"],
        ["شَفِيعُ الْمُذْنِبِينَ ﷺ", "گنہگاروں کی شفاعت فرمانے والے"], ["خَاتَمُ النَّبِيِّينَ ﷺ", "آخری نبی ﷺ"], ["سَيِّدُ الْمُرْسَلِينَ ﷺ", "تمام رسولوں کے سردار"],
        ["إِمَامُ الْمُتَّقِينَ ﷺ", "متقین کے امام"], ["حَبِيبُ اللّٰهِ ﷺ", "اللہ تعالیٰ کے محبوب"], ["خَلِيلُ الرَّحْمٰنِ ﷺ", "رحمٰن کے گہرے دوست"],
        ["صَاحِبُ الْكَوْثَرِ ﷺ", "حوضِ کوثر کے مالک"], ["صَاحِبُ التَّاجِ ﷺ", "تاجِ نبوت و شفاعت والے"], ["صَاحِبُ الْمِعْرَاجِ ﷺ", "شبِ معراج کے دولہا"],
        ["مِفْتَاحُ الْجَنَّةِ ﷺ", "جنت کی کنجی عطا فرمانے والے"], ["مُخْتَارٌ ﷺ", "بااختیار و برگزیدہ"], ["نُورُ اللّٰهِ ﷺ", "اللہ تعالیٰ کا نورِ ہدایت"]
      ];
      const asmaNabiGrid = document.getElementById("asmaNabiGrid");
      const asmaNabiSearchInput = document.getElementById("asmaNabiSearchInput");
      function renderAsmaNabi() {
        if (!asmaNabiGrid) return;
        const q = (asmaNabiSearchInput ? asmaNabiSearchInput.value : "").trim().toLowerCase();
        asmaNabiGrid.innerHTML = "";
        ASMA_UN_NABI.forEach(function (pair, idx) {
          if (q && pair[0].toLowerCase().indexOf(q) === -1 && pair[1].toLowerCase().indexOf(q) === -1) return;
          const card = document.createElement("div");
          card.className = "asma-card";
          card.innerHTML =
            '<div style="display:flex; justify-content:space-between; align-items:center;">' +
            '<span class="quick-card-num">' + (idx + 1) + "</span>" +
            '<button type="button" class="btn-doc-action" style="padding:2px 8px; font-size:0.72rem;">درود سنیں</button>' +
            "</div>" +
            '<div class="asma-ar">' + escapeHtml(pair[0]) + "</div>" +
            '<div class="asma-ur">' + escapeHtml(pair[1]) + "</div>";
          const btn = card.querySelector("button");
          btn.addEventListener("click", function () {
            toggleSpeakFatwa("صلی اللہ علیہ وسلم — " + pair[0] + " — " + pair[1], btn);
          });
          asmaNabiGrid.appendChild(card);
        });
      }
      if (asmaNabiSearchInput) asmaNabiSearchInput.addEventListener("input", renderAsmaNabi);

      // 62+ Categorized Shariah Encyclopedia
      const ENCYCLO_TOPICS = [
        { cat: "طہارت و وضو", q: "موزوں (خفین) اور جرابوں پر مسح کرنے کا شرعی حکم اور شرائط کیا ہیں؟" },
        { cat: "طہارت و وضو", q: "زخم پر پٹی بندھی ہو تو غسل اور وضو میں مسح کرنے کا طریقہ کیا ہے؟" },
        { cat: "طہارت و وضو", q: "کپڑوں پر ناپاکی لگ جائے اور جگہ معلوم نہ ہو تو پاک کرنے کا طریقہ کیا ہے؟" },
        { cat: "طہارت و وضو", q: "ناخنوں پر نیل پالش لگی ہو تو وضو اور غسل ہوتا ہے یا نہیں؟" },
        { cat: "طہارت و وضو", q: "غسلِ جنابت کے فرائض اور مسنون طریقہ کیا ہے؟" },
        { cat: "طہارت و وضو", q: "نکسیر یا زخم سے خون بہنے پر وضو ٹوٹنے کا حنفی حکم کیا ہے؟" },
        { cat: "طہارت و وضو", q: "وضو میں شک ہو جائے کہ کوئی عضو دھویا یا نہیں تو شرعی حکم کیا ہے؟" },
        { cat: "نماز و جمعہ", q: "قضا نمازیں پڑھنے کا آسان طریقہ اور فدیہ کا شرعی حکم کیا ہے؟" },
        { cat: "نماز و جمعہ", q: "امام کے پیچھے مقتدی کو قراءت (سورۂ فاتحہ) کرنی چاہیے یا خاموش رہنا چاہیے؟" },
        { cat: "نماز و جمعہ", q: "سجدۂ سہو کب واجب ہوتا ہے اور اس کا مکمل طریقہ کیا ہے؟" },
        { cat: "نماز و جمعہ", q: "جمعہ کی نماز کی شرائط اور سنتوں کی رکعات کتنی ہیں؟" },
        { cat: "نماز و جمعہ", q: "گاڑی، ٹرین یا ہوائی جہاز میں فرض نماز پڑھنے کا صحیح طریقہ کیا ہے؟" },
        { cat: "نماز و جمعہ", q: "مریض اگر کھڑا نہ ہو سکے تو بیٹھ کر یا اشارے سے نماز کیسے پڑھے؟" },
        { cat: "نماز و جمعہ", q: "مسجد میں موبائل فون کی گھنٹی بج جائے تو دورانِ نماز کیسے بند کریں؟" },
        { cat: "نماز و جمعہ", q: "فجر کی سنتوں کا حکم اگر فرض جماعت کھڑی ہو جائے تو کیا ہے؟" },
        { cat: "نماز و جمعہ", q: "وتر کی تیسری رکعت میں دعائے قنوت بھول جائیں تو کیا حکم ہے؟" },
        { cat: "روزہ و اعتکاف", q: "روزے کی حالت میں انہیلر، آنکھ/کان کے قطرے اور انجیکشن لگوانے کا حکم؟" },
        { cat: "روزہ و اعتکاف", q: "بھول کر کھانے پینے سے روزہ ٹوٹتا ہے یا نہیں؟" },
        { cat: "روزہ و اعتکاف", q: "جان بوجھ کر روزہ توڑنے پر قضا اور کفارہ کا شرعی حکم کیا ہے؟" },
        { cat: "روزہ و اعتکاف", q: "مسافر اور دائمی مریض کے لیے روزے کا حکم اور فدیہ کیا ہے؟" },
        { cat: "روزہ و اعتکاف", q: "مسجد میں مسنون اعتکاف کی نیت، اوقات اور توڑنے والی چیزیں کیا ہیں؟" },
        { cat: "روزہ و اعتکاف", q: "روزے میں بلڈ ٹیسٹ، ڈرپ یا ڈائلیسز کروانے سے روزے پر کیا اثر پڑتا ہے؟" },
        { cat: "زکوٰۃ و صدقات", q: "استعمال شدہ سونے چاندی کے زیورات پر زکوٰۃ فرض ہے یا نہیں؟" },
        { cat: "زکوٰۃ و صدقات", q: "قرض کی رقم (لینی یا دینی) پر زکوٰۃ کا حساب کیسے کیا جائے گا؟" },
        { cat: "زکوٰۃ و صدقات", q: "اپنے غریب رشتہ داروں (بھائی، بہن، بھانجے) کو زکوٰۃ دینے کا حکم؟" },
        { cat: "زکوٰۃ و صدقات", q: "تجارتی پلاٹ، دکان کے سامان اور شیئرز پر زکوٰۃ کا حکم کیا ہے؟" },
        { cat: "زکوٰۃ و صدقات", q: "سید / ساداتِ کرام کو زکوٰۃ و صدقۂ واجبہ دینے کا شرعی حکم؟" },
        { cat: "زکوٰۃ و صدقات", q: "ماہانہ تنخواہ یا بچت کمیٹی (بی سی) پر زکوٰۃ کا حساب کیسے ہو گا؟" },
        { cat: "نکاح و طلاق", q: "میاں بیوی میں غصے کی حالت میں تین طلاقیں دینے کا حنفی حکم کیا ہے؟" },
        { cat: "نکاح و طلاق", q: "خُلع کی شرعی شرائط اور عدت کا مکمل بیان کیا ہے؟" },
        { cat: "نکاح و طلاق", q: "گواہوں کے بغیر خفیہ نکاح کرنے کا شرعی حکم کیا ہے؟" },
        { cat: "نکاح و طلاق", q: "عدتِ وفات اور عدتِ طلاق کی مدت اور احکام کیا ہیں؟" },
        { cat: "نکاح و طلاق", q: "والدین کی نافرمانی اور اولاد کے حقوق کے متعلق شرعی رہنمائی؟" },
        { cat: "نکاح و طلاق", q: "بچوں کی کفالت (حضانَت) طلاق کے بعد کس عمر تک ماں کے پاس رہتی ہے؟" },
        { cat: "کاروبار و مالیات", q: "بینک سیونگ اکاؤنٹ، سود اور اسلامی بینکاری کے متعلق شرعی اصول؟" },
        { cat: "کاروبار و مالیات", q: "آن لائن تجارت، ڈراپ شپنگ اور ایڈوانس بکنگ کی شرعی شرائط؟" },
        { cat: "کاروبار و مالیات", q: "اسٹاک ایکسچینج، کرپٹو کرنسی اور فاریکس ٹریڈنگ کا شرعی حکم؟" },
        { cat: "کاروبار و مالیات", q: "ادھار خرید و فروخت (قسطوں پر زیادہ قیمت لینا) جائز ہے یا نہیں؟" },
        { cat: "کاروبار و مالیات", q: "مضاربت اور شرکتِ کاروبار میں نفع و نقصان کی تقسیم کے اصول؟" },
        { cat: "کاروبار و مالیات", q: "دکان یا مکان کرائے پر دیتے وقت ایڈوانس پگڑی اور سیکورٹی کا حکم؟" },
        { cat: "کاروبار و مالیات", q: "یوٹیوب، فیس بک اور ڈیجیٹل مونیٹائزیشن کی کمائی کا شرعی حکم کیا ہے؟" },
        { cat: "کاروبار و مالیات", q: "کریڈٹ کارڈ استعمال کرنے اور کیش بیک/ڈسکاؤنٹ لینے کا شرعی حکم؟" },
        { cat: "حج و عمرہ", q: "عمرہ کا مختصر اور مسنون طریقہ (احرام، طواف، سعی، حلق/قصر)؟" },
        { cat: "حج و عمرہ", q: "میقات سے بغیر احرام گزر جانے پر دم کا شرعی حکم کیا ہے؟" },
        { cat: "حج و عمرہ", q: "حجِ بدل کن لوگوں کی طرف سے اور کن شرائط کے ساتھ ادا کیا جاتا ہے؟" },
        { cat: "حج و عمرہ", q: "حاضریٔ روضۂ رسول ﷺ کے آداب و درود و سلام کا مسنون طریقہ؟" },
        { cat: "قربانی و عقیقہ", q: "قربانی کس پر واجب ہے اور اس کے نصاب کی تفصیل کیا ہے؟" },
        { cat: "قربانی و عقیقہ", q: "گائے یا اونٹ میں 7 حصے داروں میں سے ایک کی نیت صرف گوشت کی ہو تو قربانی کا حکم؟" },
        { cat: "قربانی و عقیقہ", q: "عقیقہ ساتویں دن نہ ہو سکے تو بعد میں کب اور کیسے کیا جا سکتا ہے؟" },
        { cat: "جديد مسائل و ٹیکنالوجی", q: "مصنوعی ذہانت (AI) سے تصاویر، آواز یا دینی مواد تیار کرنے کے شرعی حدود؟" },
        { cat: "جديد مسائل و ٹیکنالوجی", q: "آن لائن ویڈیو کال یا واٹس ایپ کے ذریعے نکاحِ شرعی منعقد ہو سکتا ہے؟" },
        { cat: "جديد مسائل و ٹیکنالوجی", q: "انشورنس (لائف، ہیلتھ اور گاڑی انشورنس) کی شرعی حیثیت کیا ہے؟" },
        { cat: "جديد مسائل و ٹیکنالوجی", q: "اعضاء (گردہ، آنکھ، خون) عطیہ یا پیوندکاری کروانے کا شرعی حکم؟" },
        { cat: "عقائد و مناقب", q: "میلاد النبی ﷺ، محافلِ نعت اور ایصالِ ثواب کا قرآن و سنت سے ثبوت؟" },
        { cat: "عقائد و مناقب", q: "کراماتِ اولیاء اور اکابرِ صوفیاء کے واقعات کو تسلیم کرنے کا شرعی اصول؟" },
        { cat: "عقائد و مناقب", q: "وسیلہ اور اولیاء اللہ سے استمداد کے متعلق عقیدۂ اہلسنت؟" },
        { cat: "عقائد و مناقب", q: "قبروں پر حاضری اور فاتحہ خوانی کا مسنون و شرعی طریقہ؟" },
        { cat: "عقائد و مناقب", q: "جادو، نظرِ بد اور آسیب سے بچاؤ کے قرآنی وظائف و شرعی علاج؟" },
        { cat: "عقائد و مناقب", q: "گیارہویں شریف، ختمِ قادریہ اور نیازِ اولیاء کا شرعی ثبوت کیا ہے؟" },
        { cat: "عقائد و مناقب", q: "تعزیت کے تین دن اور سوگ کی شرعی حدود و آداب کیا ہیں؟" },
        { cat: "عقائد و مناقب", q: "والدین یا مرحومین کی طرف سے عمرہ یا نفلی حجِ ایصالِ ثواب کا ثواب؟" },
        { cat: "عقائد و مناقب", q: "مذاق میں یا غصے میں کفر کے کلمات بک دینے کا شرعی حکم اور تجدیدِ ایمان؟" }
      ];

      const encycloCatFilters = document.getElementById("encycloCatFilters");
      const encycloTopicsGrid = document.getElementById("encycloTopicsGrid");
      const encycloSearchInput = document.getElementById("encycloSearchInput");
      let activeEncycloCat = "تمام";

      function renderEncycloUI() {
        if (!encycloCatFilters || !encycloTopicsGrid) return;
        const cats = ["تمام"];
        ENCYCLO_TOPICS.forEach(function (t) {
          if (cats.indexOf(t.cat) === -1) cats.push(t.cat);
        });
        encycloCatFilters.innerHTML = "";
        cats.forEach(function (c) {
          const b = document.createElement("button");
          b.type = "button";
          b.className = "topic-chip";
          if (activeEncycloCat === c) {
            b.style.background = "var(--emerald-900)";
            b.style.color = "#FFFFFF";
            b.style.borderColor = "var(--gold-500)";
          }
          b.textContent = c;
          b.addEventListener("click", function () {
            activeEncycloCat = c;
            renderEncycloUI();
          });
          encycloCatFilters.appendChild(b);
        });

        const q = (encycloSearchInput ? encycloSearchInput.value : "").trim().toLowerCase();
        encycloTopicsGrid.innerHTML = "";
        ENCYCLO_TOPICS.forEach(function (item) {
          if (activeEncycloCat !== "تمام" && item.cat !== activeEncycloCat) return;
          if (q && item.q.toLowerCase().indexOf(q) === -1 && item.cat.toLowerCase().indexOf(q) === -1) return;
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "encyclo-item";
          btn.innerHTML =
            '<span class="cat-pill">' + escapeHtml(item.cat) + "</span>" +
            '<div style="font-weight:700; color:var(--ink-900); margin-top:6px; line-height:1.7;">' + escapeHtml(item.q) + "</div>" +
            '<div style="font-size:0.72rem; color:var(--emerald-700); margin-top:4px; font-weight:700;">← فوراً تحقیق و فتویٰ حاصل کریں</div>';
          btn.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion(item.q);
          });
          encycloTopicsGrid.appendChild(btn);
        });
      }
      if (encycloSearchInput) encycloSearchInput.addEventListener("input", renderEncycloUI);

      // Daily Ibadat & Azkar Streak Tracker + 7-Day Weekly Strip
      const STORAGE_KEY_IBADAT = "darul_ifta_ibadat_v1";
      const IBADAT_ITEMS = [
        { id: "fajr", label: "نمازِ فجر باجماعت / وقت پر" },
        { id: "zuhr", label: "نمازِ ظہر و سنتیں" },
        { id: "asr", label: "نمازِ عصر" },
        { id: "maghrib", label: "نمازِ مغرب و اوابین" },
        { id: "isha", label: "نمازِ عشاء و وتر" },
        { id: "tahajjud", label: "نمازِ تہجد یا اشراق و چاشت" },
        { id: "quran", label: "تلاوتِ قرآنِ مجید مع ترجمہ کنز الایمان" },
        { id: "durood", label: "کثرتِ درودِ پاک (کم از کم 100 مرتبہ)" },
        { id: "istighfar", label: "صبح و شام کے مسنون اذکار و استغفار" },
        { id: "sadqah", label: "صدقہ، حسنِ اخلاق یا دینی خدمت" }
      ];
      const ibadatChecklist = document.getElementById("ibadatChecklist");
      const ibadatStreakBadge = document.getElementById("ibadatStreakBadge");
      const ibadatWeeklyStrip = document.getElementById("ibadatWeeklyStrip");
      const copyIbadatReportBtn = document.getElementById("copyIbadatReportBtn");

      function renderIbadatTracker() {
        if (!ibadatChecklist) return;
        const todayKey = new Date().toISOString().slice(0, 10);
        const store = safeGetJson(STORAGE_KEY_IBADAT, { days: {} });
        if (!store.days || typeof store.days !== "object") store.days = {};
        if (!Array.isArray(store.days[todayKey])) store.days[todayKey] = [];
        const checked = store.days[todayKey];

        const activeDays = Object.keys(store.days).filter(function (k) {
          return Array.isArray(store.days[k]) && store.days[k].length > 0;
        }).length;
        const pct = Math.round((checked.length / IBADAT_ITEMS.length) * 100);
        if (ibadatStreakBadge) {
          ibadatStreakBadge.textContent = "محفوظ ایام: " + activeDays + " دن · آج کا ہدف: " + pct + "%";
        }

        if (ibadatWeeklyStrip) {
          ibadatWeeklyStrip.innerHTML = "";
          const urDays = ["اتوار", "پیر", "منگل", "بدھ", "جمعرات", "جمعہ", "ہفتہ"];
          for (let offset = 6; offset >= 0; offset--) {
            const d = new Date();
            d.setDate(d.getDate() - offset);
            const k = d.toISOString().slice(0, 10);
            const dayArr = Array.isArray(store.days[k]) ? store.days[k] : [];
            const dpct = Math.round((dayArr.length / IBADAT_ITEMS.length) * 100);
            const box = document.createElement("div");
            box.className = "weekly-day-box" + (offset === 0 ? " today-box" : "");
            box.innerHTML =
              "<div><strong>" + (offset === 0 ? "آج" : urDays[d.getDay()]) + "</strong></div>" +
              '<div class="weekly-bar-bg"><div class="weekly-bar-fill" style="width:' + dpct + '%;"></div></div>' +
              "<div>" + dpct + "%</div>";
            ibadatWeeklyStrip.appendChild(box);
          }
        }

        ibadatChecklist.innerHTML = "";
        IBADAT_ITEMS.forEach(function (item) {
          const isDone = checked.indexOf(item.id) !== -1;
          const row = document.createElement("label");
          row.className = "ibadat-item" + (isDone ? " done" : "");
          row.innerHTML =
            '<span style="font-weight:700; color:var(--ink-900); font-size:0.88rem;">' + escapeHtml(item.label) + "</span>" +
            '<input type="checkbox" ' + (isDone ? "checked" : "") + ' style="width:20px; height:20px; accent-color:var(--emerald-800); cursor:pointer;" />';
          const cb = row.querySelector("input");
          cb.addEventListener("change", function () {
            const idx = store.days[todayKey].indexOf(item.id);
            if (cb.checked && idx === -1) store.days[todayKey].push(item.id);
            if (!cb.checked && idx !== -1) store.days[todayKey].splice(idx, 1);
            try { localStorage.setItem(STORAGE_KEY_IBADAT, JSON.stringify(store)); } catch (_) {}
            renderIbadatTracker();
          });
          ibadatChecklist.appendChild(row);
        });
      }

      if (copyIbadatReportBtn) {
        copyIbadatReportBtn.addEventListener("click", function () {
          const todayKey = new Date().toISOString().slice(0, 10);
          const store = safeGetJson(STORAGE_KEY_IBADAT, { days: {} });
          const checked = Array.isArray(store.days && store.days[todayKey]) ? store.days[todayKey] : [];
          const lines = ["📅 یومیہ محاسبہ عبادات رپورٹ (" + todayKey + ") — دارالافتاء اہلسنت پورٹل", ""];
          IBADAT_ITEMS.forEach(function (it) {
            lines.push((checked.indexOf(it.id) !== -1 ? "✅ " : "⬜ ") + it.label);
          });
          lines.push("", "کل تکمیل: " + checked.length + " / " + IBADAT_ITEMS.length);
          copyPlainText(lines.join("\n"));
        });
      }

      /* ==========================================================================
         VISUAL POLISH: DAILY PEARL, NASKH/NASTALIQ TOGGLE, FOCUS MODE, SCROLL TOP
         ========================================================================== */
      const DAILY_PEARLS = [
        {
          ref: "القرآن الکریم · سورۃ التوبہ: 40 (ترجمہ کنزُ الایمان)",
          ar: "لَا تَحْزَنْ اِنَّ اللّٰہَ مَعَنَا",
          ur: "غم نہ کھا، بیشک اللہ ہمارے ساتھ ہے۔ (مشکلات و پریشانی میں کامل توکل و تسلی کا عظیم قرآنی پیغام)"
        },
        {
          ref: "القرآن الکریم · سورۃ الشرح: 5-6 (ترجمہ کنزُ الایمان)",
          ar: "فَاِنَّ مَعَ الْعُسْرِ یُسْرًا ۝ اِنَّ مَعَ الْعُسْرِ یُسْرًا ۝",
          ur: "تو بیشک دشواری کے ساتھ آسانی ہے، بیشک دشواری کے ساتھ آسانی ہے۔"
        },
        {
          ref: "حدیثِ پاک · صحیح البخاری (نیتِ خالص)",
          ar: "اِنَّمَا الْاَعْمَالُ بِالنِّیَّاتِ وَاِنَّمَا لِکُلِّ امْرِئٍ مَّا نَوٰی",
          ur: "اعمال کا دارومدار نیتوں پر ہے اور ہر شخص کو وہی ملتا ہے جس کی اس نے نیت کی۔"
        },
        {
          ref: "حدیثِ پاک · جامع الترمذی (درودِ پاک کی برکت)",
          ar: "مَنْ صَلّٰی عَلَیَّ وَاحِدَۃً صَلَّی اللّٰہُ عَلَیْہِ عَشْرًا",
          ur: "جو مجھ پر ایک بار درودِ پاک پڑھتا ہے، اللہ تعالیٰ اس پر دس رحمتیں نازل فرماتا ہے۔"
        },
        {
          ref: "القرآن الکریم · سورۃ الرعد: 28 (ترجمہ کنزُ الایمان)",
          ar: "اَلَا بِذِکْرِ اللّٰہِ تَطْمَئِنُّ الْقُلُوْبُ",
          ur: "سن لو! اللہ کی یاد ہی میں دلوں کا چین ہے۔"
        },
        {
          ref: "ملفوظاتِ اعلیٰ حضرت امام احمد رضا خان رحمۃ اللہ علیہ",
          ar: "الْحُکْمُ لِلظَّاہِرِ وَاللّٰہُ یَتَوَلَّی السَّرَائِرَ",
          ur: "مسلمان کے بارے میں ہمیشہ حسنِ ظن رکھو؛ شریعت کا حکم ظاہر پر ہے اور باطن کا مالک اللہ ہے۔"
        },
        {
          ref: "حدیثِ پاک · صحیح مسلم (طلبِ علم کی فضیلت)",
          ar: "مَنْ سَلَکَ طَرِیْقًا یَلْتَمِسُ فِیْہِ عِلْمًا سَہَّلَ اللّٰہُ لَہٗ طَرِیْقًا اِلَی الْجَنَّۃِ",
          ur: "جو شخص علمِ دین کی تلاش میں کسی راستے پر چلتا ہے، اللہ تعالیٰ اس کے لیے جنت کا راستہ آسان فرما دیتا ہے۔"
        }
      ];

      let dailyPearlIdx = new Date().getDate() % DAILY_PEARLS.length;
      const dailyPearlRef = document.getElementById("dailyPearlRef");
      const dailyPearlAr = document.getElementById("dailyPearlAr");
      const dailyPearlUr = document.getElementById("dailyPearlUr");
      const dailyPearlNextBtn = document.getElementById("dailyPearlNextBtn");
      const dailyPearlCopyBtn = document.getElementById("dailyPearlCopyBtn");
      const dailyPearlListenBtn = document.getElementById("dailyPearlListenBtn");

      function renderDailyPearl() {
        const p = DAILY_PEARLS[dailyPearlIdx % DAILY_PEARLS.length];
        if (dailyPearlRef) dailyPearlRef.textContent = p.ref;
        if (dailyPearlAr) dailyPearlAr.textContent = p.ar;
        if (dailyPearlUr) dailyPearlUr.textContent = p.ur;
      }
      if (dailyPearlNextBtn) {
        dailyPearlNextBtn.addEventListener("click", function () {
          dailyPearlIdx = (dailyPearlIdx + 1) % DAILY_PEARLS.length;
          renderDailyPearl();
        });
      }
      if (dailyPearlCopyBtn) {
        dailyPearlCopyBtn.addEventListener("click", function () {
          const p = DAILY_PEARLS[dailyPearlIdx % DAILY_PEARLS.length];
          copyPlainText(p.ref + "\n" + p.ar + "\n" + p.ur);
        });
      }
      if (dailyPearlListenBtn) {
        dailyPearlListenBtn.addEventListener("click", function () {
          const p = DAILY_PEARLS[dailyPearlIdx % DAILY_PEARLS.length];
          toggleSpeakFatwa(p.ar + "\n" + p.ur, dailyPearlListenBtn);
        });
      }

      const STORAGE_KEY_FONT_STYLE = "darul_ifta_font_style_v1";
      const fontStyleToggleBtn = document.getElementById("fontStyleToggleBtn");
      function applyFontStyle(styleName) {
        if (styleName === "naskh") {
          document.documentElement.setAttribute("data-font-style", "naskh");
          if (fontStyleToggleBtn) fontStyleToggleBtn.textContent = "نستعلیق";
        } else {
          document.documentElement.removeAttribute("data-font-style");
          if (fontStyleToggleBtn) fontStyleToggleBtn.textContent = "نسخ";
        }
        try { localStorage.setItem(STORAGE_KEY_FONT_STYLE, styleName); } catch (_) {}
      }
      if (fontStyleToggleBtn) {
        fontStyleToggleBtn.addEventListener("click", function () {
          const isNaskh = document.documentElement.getAttribute("data-font-style") === "naskh";
          applyFontStyle(isNaskh ? "nastaliq" : "naskh");
          showToast(isNaskh ? "خطِ نستعلیق فعال کر دیا گیا" : "واضح خطِ نسخ فعال کر دیا گیا");
        });
      }
      try {
        applyFontStyle(localStorage.getItem(STORAGE_KEY_FONT_STYLE) || "nastaliq");
      } catch (_) {}

      const focusReadToggleBtn = document.getElementById("focusReadToggleBtn");
      if (focusReadToggleBtn) {
        focusReadToggleBtn.addEventListener("click", function () {
          const active = document.documentElement.classList.toggle("focus-reading");
          focusReadToggleBtn.style.background = active ? "var(--emerald-900)" : "";
          focusReadToggleBtn.style.color = active ? "#FFFFFF" : "";
          showToast(active ? "توجہ سے مطالعہ موڈ آن ہو گیا" : "مکمل ڈیسک ویو بحال ہو گیا");
        });
      }

      const scrollTopBtn = document.getElementById("scrollTopBtn");
      if (scrollTopBtn) {
        window.addEventListener("scroll", function () {
          scrollTopBtn.classList.toggle("visible", window.scrollY > 340);
        }, { passive: true });
        scrollTopBtn.addEventListener("click", function () {
          window.scrollTo({ top: 0, behavior: "smooth" });
        });
      }

      // Live Second-by-Second Digital Clock & Prayer Countdown Refresh + Makruh Inquiry
      const liveDigitalClock = document.getElementById("liveDigitalClock");
      const askMakruhTimesBtn = document.getElementById("askMakruhTimesBtn");
      function tickLiveClock() {
        const d = new Date();
        if (liveDigitalClock) {
          const hh = String(d.getHours() % 12 || 12).padStart(2, "0");
          const mm = String(d.getMinutes()).padStart(2, "0");
          const ss = String(d.getSeconds()).padStart(2, "0");
          const ap = d.getHours() >= 12 ? "PM" : "AM";
          liveDigitalClock.textContent = hh + ":" + mm + ":" + ss + " " + ap;
        }
        if (typeof renderWorldClocks === "function") renderWorldClocks(d);
        if (d.getSeconds() === 0) updateQiblaAndPrayers();
      }
      if (askMakruhTimesBtn) {
        askMakruhTimesBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("فقہِ حنفی اور بہارِ شریعت کے مطابق نماز کے اوقاتِ مکروہہ (مکروہِ تحریمی اور مکروہِ تنزیہی اوقات) اور قضا و سجدۂ تلاوت کے تفصیلی احکام بیان فرمائیں۔");
        });
      }

      /* ==========================================================================
         ALL 40 QURANIC "RABBANA" DUAS + MORNING/EVENING SUNNAH AZKAR
         ========================================================================== */
      const QURAN_DUAS_DATA = [
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:127", ar: "رَبَّنَا تَقَبَّلْ مِنَّا إِنَّكَ أَنْتَ السَّمِيعُ الْعَلِيمُ", ur: "اے ہمارے رب! ہم سے قبول فرما، بیشک تو ہی سننے والا جاننے والا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:128", ar: "رَبَّنَا وَاجْعَلْنَا مُسْلِمَيْنِ لَكَ وَمِنْ ذُرِّيَّتِنَا أُمَّةً مُّسْلِمَةً لَّكَ وَأَرِنَا مَنَاسِكَنَا وَتُبْ عَلَيْنَا إِنَّكَ أَنْتَ التَّوَّابُ الرَّحِيمُ", ur: "اے ہمارے رب! ہمیں اپنا فرمانبردار بنا اور ہماری اولاد میں سے اپنی فرمانبردار امت پیدا کر اور ہمیں حج کے طریقے بتا اور ہم پر توبہ قبول فرما، بیشک تو ہی بہت توبہ قبول کرنے والا مہربان ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:201", ar: "رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الْآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ", ur: "اے ہمارے رب! ہمیں دنیا میں بھلائی عطا فرما اور آخرت میں بھلائی اور ہمیں دوزخ کے عذاب سے بچا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:250", ar: "رَبَّنَا أَفْرِغْ عَلَيْنَا صَبْرًا وَثَبِّتْ أَقْدَامَنَا وَانْصُرْنَا عَلَى الْقَوْمِ الْكَافِرِينَ", ur: "اے ہمارے رب! ہم پر صبر انڈیل دے اور ہمارے قدم جمے رکھ اور ہمیں کافروں پر فتح عطا فرما۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:286 (اول)", ar: "رَبَّنَا لَا تُؤَاخِذْنَا إِنْ نَّسِينَا أَوْ أَخْطَأْنَا", ur: "اے ہمارے رب! ہماری گرفت نہ فرما اگر ہم بھول جائیں یا چوک جائیں۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:286 (دوم)", ar: "رَبَّنَا وَلَا تَحْمِلْ عَلَيْنَا إِصْرًا كَمَا حَمَلْتَهُ عَلَى الَّذِينَ مِنْ قَبْلِنَا", ur: "اے ہمارے رب! ہم پر بھاری بوجھ نہ رکھ جیسا تو نے ہم سے اگلوں پر رکھا تھا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "البقرہ 2:286 (سوم)", ar: "رَبَّنَا وَلَا تُحَمِّلْنَا مَا لَا طَاقَةَ لَنَا بِهِ وَاعْفُ عَنَّا وَاغْفِرْ لَنَا وَارْحَمْنَا أَنْتَ مَوْلَانَا فَانْصُرْنَا عَلَى الْقَوْمِ الْكَافِرِينَ", ur: "اے ہمارے رب! ہم پر وہ بوجھ نہ ڈال جس کی ہمیں طاقت نہ ہو اور ہمیں معاف فرما اور بخش دے اور ہم پر رحم فرما، تو ہمارا مولیٰ ہے پس کافروں پر ہمیں غلبہ دے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:8", ar: "رَبَّنَا لَا تُزِغْ قُلُوبَنَا بَعْدَ إِذْ هَدَيْتَنَا وَهَبْ لَنَا مِنْ لَّدُنْكَ رَحْمَةً إِنَّكَ أَنْتَ الْوَهَّابُ", ur: "اے ہمارے رب! ہمارے دلوں کو ٹیڑھا نہ کر بعد اس کے کہ تو نے ہمیں ہدایت دی اور ہمیں اپنے پاس سے رحمت عطا فرما، بیشک تو ہی بڑا دینے والا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:9", ar: "رَبَّنَا إِنَّكَ جَامِعُ النَّاسِ لِيَوْمٍ لَّا رَيْبَ فِيهِ إِنَّ اللّٰهَ لَا يُخْلِفُ الْمِيعَادَ", ur: "اے ہمارے رب! بیشک تو سب لوگوں کو جمع کرنے والا ہے اس دن کے لیے جس میں کوئی شک نہیں، بیشک اللہ اپنا وعدہ خلاف نہیں فرماتا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:16", ar: "رَبَّنَا إِنَّنَا آمَنَّا فَاغْفِرْ لَنَا ذُنُوبَنَا وَقِنَا عَذَابَ النَّارِ", ur: "اے ہمارے رب! بیشک ہم ایمان لائے تو ہمارے گناہ معاف فرما اور ہمیں دوزخ کے عذاب سے بچا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:53", ar: "رَبَّنَا آمَنَّا بِمَا أَنْزَلْتَ وَاتَّبَعْنَا الرَّسُولَ فَاكْتُبْنَا مَعَ الشَّاهِدِينَ", ur: "اے ہمارے رب! ہم اس پر ایمان لائے جو تو نے اتارا اور ہم نے رسول کی پیروی کی، پس ہمیں حق کے گواہوں میں لکھ لے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:147", ar: "رَبَّنَا اغْفِرْ لَنَا ذُنُوبَنَا وَإِسْرَافَنَا فِي أَمْرِنَا وَثَبِّتْ أَقْدَامَنَا وَانْصُرْنَا عَلَى الْقَوْمِ الْكَافِرِينَ", ur: "اے ہمارے رب! ہمارے گناہ بخش دے اور ہمارے کام میں جو زیادتیاں ہم سے ہوئیں اور ہمارے قدم جما دے اور کافروں پر ہماری مدد فرما۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:191", ar: "رَبَّنَا مَا خَلَقْتَ هٰذَا بَاطِلًا سُبْحَانَكَ فَقِنَا عَذَابَ النَّارِ", ur: "اے ہمارے رب! تو نے یہ سب بیکار نہ بنایا، پاکی ہے تجھے، پس ہمیں آگ کے عذاب سے بچا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:192", ar: "رَبَّنَا إِنَّكَ مَنْ تُدْخِلِ النَّارَ فَقَدْ أَخْزَيْتَهُ وَمَا لِلظَّالِمِينَ مِنْ أَنْصَارٍ", ur: "اے ہمارے رب! بیشک جسے تو آگ میں لے جائے تو ضرور تو نے اسے رسوا کیا، اور ظالموں کا کوئی مددگار نہیں۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:193", ar: "رَبَّنَا إِنَّنَا سَمِعْنَا مُنَادِيًا يُّنَادِي لِلْإِيمَانِ أَنْ آمِنُوا بِرَبِّكُمْ فَآمَنَّا رَبَّنَا فَاغْفِرْ لَنَا ذُنُوبَنَا وَكَفِّرْ عَنَّا سَيِّئَاتِنَا وَتَوَفَّنَا مَعَ الْأَبْرَارِ", ur: "اے ہمارے رب! ہم نے ایک منادی کو ایمان کی ندا دیتے سنا کہ اپنے رب پر ایمان لاؤ تو ہم ایمان لائے، پس اے رب ہمارے گناہ بخش دے اور ہماری برائیاں مٹا دے اور ہمیں نیکوں کے ساتھ موت دے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "آلِ عمران 3:194", ar: "رَبَّنَا وَآتِنَا مَا وَعَدْتَّنَا عَلٰى رُسُلِكَ وَلَا تُخْزِنَا يَوْمَ الْقِيَامَةِ إِنَّكَ لَا تُخْلِفُ الْمِيعَادَ", ur: "اے ہمارے رب! ہمیں وہ عطا فرما جس کا تو نے ہم سے اپنے رسولوں کے ذریعے وعدہ فرمایا اور قیامت کے دن ہمیں رسوا نہ کر، بیشک تو وعدہ خلاف نہیں کرتا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "المائدہ 5:83", ar: "رَبَّنَا آمَنَّا فَاكْتُبْنَا مَعَ الشَّاهِدِينَ", ur: "اے ہمارے رب! ہم ایمان لائے تو ہمیں حق کی گواہی دینے والوں کے ساتھ لکھ لے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "المائدہ 5:114", ar: "رَبَّنَا أَنْزِلْ عَلَيْنَا مَائِدَةً مِّنَ السَّمَاءِ تَكُونُ لَنَا عِيدًا لِّأَوَّلِنَا وَآخِرِنَا وَآيَةً مِّنْكَ وَارْزُقْنَا وَأَنْتَ خَيْرُ الرَّازِقِينَ", ur: "اے ہمارے رب! ہم پر آسمان سے ایک خوان اتار کہ وہ ہمارے اگلے اور پچھلے سب کے لیے عید ہو اور تیری طرف سے نشانی، اور ہمیں رزق عطا فرما اور تو سب سے بہتر رزق دینے والا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الاعراف 7:23", ar: "رَبَّنَا ظَلَمْنَا أَنْفُسَنَا وَإِنْ لَّمْ تَغْفِرْ لَنَا وَتَرْحَمْنَا لَنَكُونَنَّ مِنَ الْخَاسِرِينَ", ur: "اے ہمارے رب! ہم نے اپنی جانوں پر ظلم کیا، اور اگر تو نے ہمیں نہ بخشا اور ہم پر رحم نہ فرمایا تو ہم ضرور نقصان والوں میں ہو جائیں گے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الاعراف 7:47", ar: "رَبَّنَا لَا تَجْعَلْنَا مَعَ الْقَوْمِ الظَّالِمِينَ", ur: "اے ہمارے رب! ہمیں ظالم لوگوں کے ساتھ نہ کر۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الاعراف 7:89", ar: "رَبَّنَا افْتَحْ بَيْنَنَا وَبَيْنَ قَوْمِنَا بِالْحَقِّ وَأَنْتَ خَيْرُ الْفَاتِحِينَ", ur: "اے ہمارے رب! ہمارے اور ہماری قوم کے درمیان حق فیصلہ فرما دے اور تو سب سے بہتر فیصلہ فرمانے والا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الاعراف 7:126", ar: "رَبَّنَا أَفْرِغْ عَلَيْنَا صَبْرًا وَتَوَفَّنَا مُسْلِمِينَ", ur: "اے ہمارے رب! ہم پر صبر انڈیل دے اور ہمیں مسلمان اٹھانا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "یونس 10:85-86", ar: "رَبَّنَا لَا تَجْعَلْنَا فِتْنَةً لِّلْقَوْمِ الظَّالِمِينَ ۝ وَنَجِّنَا بِرَحْمَتِكَ مِنَ الْقَوْمِ الْكَافِرِينَ ۝", ur: "اے ہمارے رب! ہمیں ظالموں کے لیے فتنہ نہ بنا اور اپنی رحمت سے ہمیں کافر قوم سے نجات دے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "ابراہیم 14:38", ar: "رَبَّنَا إِنَّكَ تَعْلَمُ مَا نُخْفِي وَمَا نُعْلِنُ وَمَا يَخْفٰى عَلَى اللّٰهِ مِنْ شَيْءٍ فِي الْأَرْضِ وَلَا فِي السَّمَاءِ", ur: "اے ہمارے رب! بیشک تو جانتا ہے جو ہم چھپاتے اور جو ظاہر کرتے ہیں، اور اللہ سے کوئی شے زمین و آسمان میں مخفی نہیں۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "ابراہیم 14:40", ar: "رَبِّ اجْعَلْنِي مُقِيمَ الصَّلَاةِ وَمِنْ ذُرِّيَّتِي رَبَّنَا وَتَقَبَّلْ دُعَاءِ", ur: "اے میرے رب! مجھے نماز قائم رکھنے والا بنا اور میری اولاد سے بھی، اے ہمارے رب اور میری دعا قبول فرما۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "ابراہیم 14:41", ar: "رَبَّنَا اغْفِرْ لِي وَلِوَالِدَيَّ وَلِلْمُؤْمِنِينَ يَوْمَ يَقُومُ الْحِسَابُ", ur: "اے ہمارے رب! مجھے بخش دے اور میرے ماں باپ کو اور سب مسلمانوں کو جس دن حساب قائم ہو گا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الکہف 18:10", ar: "رَبَّنَا آتِنَا مِنْ لَّدُنْكَ رَحْمَةً وَهَيِّئْ لَنَا مِنْ أَمْرِنَا رَشَدًا", ur: "اے ہمارے رب! ہمیں اپنے پاس سے رحمت دے اور ہمارے کام میں ہمارے لیے ہدایت و کامیابی کے اسباب مہیا فرما۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "طٰہٰ 20:45", ar: "رَبَّنَا إِنَّنَا نَخَافُ أَنْ يَّفْرُطَ عَلَيْنَا أَوْ أَنْ يَّطْغٰى", ur: "اے ہمارے رب! بیشک ہم ڈرتے ہیں کہ کہیں وہ ہم پر زیادتی کرے یا سرکشی پر اتر آئے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "المؤمنون 23:109", ar: "رَبَّنَا آمَنَّا فَاغْفِرْ لَنَا وَارْحَمْنَا وَأَنْتَ خَيْرُ الرَّاحِمِينَ", ur: "اے ہمارے رب! ہم ایمان لائے تو ہمیں بخش دے اور ہم پر رحم فرما اور تو سب رحم فرمانے والوں سے بہتر ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الفرقان 25:65", ar: "رَبَّنَا اصْرِفْ عَنَّا عَذَابَ جَهَنَّمَ إِنَّ عَذَابَهَا كَانَ غَرَامًا", ur: "اے ہمارے رب! ہم سے جہنم کا عذاب پھیر دے، بیشک اس کا عذاب چمٹ جانے والا (سخت) ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الفرقان 25:74", ar: "رَبَّنَا هَبْ لَنَا مِنْ أَزْوَاجِنَا وَذُرِّيَّاتِنَا قُرَّةَ أَعْيُنٍ وَاجْعَلْنَا لِلْمُتَّقِينَ إِمَامًا", ur: "اے ہمارے رب! ہمیں ہماری بیویوں اور اولاد سے آنکھوں کی ٹھنڈک عطا فرما اور ہمیں پرہیزگاروں کا امام بنا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "فاطر 35:34", ar: "اَلْحَمْدُ لِلّٰهِ الَّذِي أَذْهَبَ عَنَّا الْحَزَنَ إِنَّ رَبَّنَا لَغَفُورٌ شَكُورٌ", ur: "سب خوبیاں اللہ کے لیے جس نے ہم سے غم دور کیا، بیشک ہمارا رب بخشنے والا قدردان ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "المؤمن 40:7", ar: "رَبَّنَا وَسِعْتَ كُلَّ شَيْءٍ رَّحْمَةً وَعِلْمًا فَاغْفِرْ لِلَّذِينَ تَابُوا وَاتَّبَعُوا سَبِيلَكَ وَقِهِمْ عَذَابَ الْجَحِيمِ", ur: "اے ہمارے رب! تیری رحمت اور تیرا علم ہر چیز پر وسیع ہے، پس بخش دے انہیں جنہوں نے توبہ کی اور تیری راہ پر چلے اور انہیں بھڑکتی آگ کے عذاب سے بچا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "المؤمن 40:8-9", ar: "رَبَّنَا وَأَدْخِلْهُمْ جَنَّاتِ عَدْنٍ الَّتِي وَعَدْتَّهُمْ وَمَنْ صَلَحَ مِنْ آبَائِهِمْ وَأَزْوَاجِهِمْ وَذُرِّيَّاتِهِمْ إِنَّكَ أَنْتَ الْعَزِيزُ الْحَكِيمُ وَقِهِمُ السَّيِّئَاتِ", ur: "اے ہمارے رب! انہیں بسنے کے باغوں میں داخل فرما جن کا تو نے ان سے وعدہ فرمایا اور ان کے باپ دادا اور بیویوں اور اولاد میں سے جو لائق ہوں، اور انہیں برائیوں سے بچا۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الدخان 44:12", ar: "رَبَّنَا اكْشِفْ عَنَّا الْعَذَابَ إِنَّا مُؤْمِنُونَ", ur: "اے ہمارے رب! ہم پر سے عذاب کھول دے (دور فرما دے)، بیشک ہم ایمان لاتے ہیں۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الحشر 59:10 (اول)", ar: "رَبَّنَا اغْفِرْ لَنَا وَلِإِخْوَانِنَا الَّذِينَ سَبَقُونَا بِالْإِيمَانِ وَلَا تَجْعَلْ فِي قُلُوبِنَا غِلًّا لِّلَّذِينَ آمَنُوا رَبَّنَا إِنَّكَ رَؤُوفٌ رَّحِيمٌ", ur: "اے ہمارے رب! ہمیں بخش دے اور ہمارے بھائیوں کو جو ہم سے پہلے ایمان لائے اور ہمارے دلوں میں ایمان والوں کے لیے کینہ نہ رکھ، اے ہمارے رب! بیشک تو نہایت شفیق مہربان ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الممتحنہ 60:4", ar: "رَبَّنَا عَلَيْكَ تَوَكَّلْنَا وَإِلَيْكَ أَنَبْنَا وَإِلَيْكَ الْمَصِيرُ", ur: "اے ہمارے رب! ہم نے تجھی پر بھروسہ کیا اور تیری ہی طرف رجوع لائے اور تیری ہی طرف پلٹنا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الممتحنہ 60:5", ar: "رَبَّنَا لَا تَجْعَلْنَا فِتْنَةً لِّلَّذِينَ كَفَرُوا وَاغْفِرْ لَنَا رَبَّنَا إِنَّكَ أَنْتَ الْعَزِيزُ الْحَكِيمُ", ur: "اے ہمارے رب! ہمیں کافروں کی آزمائش (ذلت کا نشانہ) نہ بنا اور ہمیں بخش دے، اے ہمارے رب! بیشک تو ہی عزت و حکمت والا ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "التحریم 66:8", ar: "رَبَّنَا أَتْمِمْ لَنَا نُورَنَا وَاغْفِرْ لَنَا إِنَّكَ عَلٰى كُلِّ شَيْءٍ قَدِيرٌ", ur: "اے ہمارے رب! ہمارے لیے ہمارا نور پورا فرما اور ہمیں بخش دے، بیشک تو ہر شے پر قادر ہے۔" },
        { cat: "40 ربّنا قرآنی دعائیں", ref: "الفتح / التکویر (تکمیل چہل ربنا: الاعراف 7:89/ہود 11:47)", ar: "رَبِّ إِنِّي أَعُوذُ بِكَ أَنْ أَسْأَلَكَ مَا لَيْسَ لِي بِهِ عِلْمٌ وَإِلَّا تَغْفِرْ لِي وَتَرْحَمْنِي أَكُنْ مِّنَ الْخَاسِرِينَ", ur: "اے میرے رب! میں تیری پناہ مانگتا ہوں اس بات سے کہ تجھ سے وہ مانگوں جس کا مجھے علم نہیں، اور اگر تو مجھے نہ بخشے اور مجھ پر رحم نہ کرے تو میں خسارہ پانے والوں میں سے ہو جاؤں گا۔" },
        { cat: "صبح و شام کے اذکار", ref: "سیدُ الاستغفار (صحیح البخاری)", ar: "اَللّٰہُمَّ اَنْتَ رَبِّیْ لَا اِلٰہَ اِلَّا اَنْتَ خَلَقْتَنِیْ وَاَنَا عَبْدُکَ وَاَنَا عَلٰی عَہْدِکَ وَوَعْدِکَ مَا اسْتَطَعْتُ اَعُوْذُ بِکَ مِنْ شَرِّ مَا صَنَعْتُ اَبُوْءُ لَکَ بِنِعْمَتِکَ عَلَیَّ وَاَبُوْءُ بِذَنْبِیْ فَاغْفِرْ لِیْ فَاِنَّہٗ لَا یَغْفِرُ الذُّنُوْبَ اِلَّا اَنْتَ", ur: "اے اللہ! تو ہی میرا رب ہے، تیرے سوا کوئی معبود نہیں، تو نے مجھے پیدا کیا اور میں تیرا بندہ ہوں اور اپنی طاقت کے مطابق تیرے عہد و وعدہ پر قائم ہوں۔ میں اپنی برائیوں کے شر سے تیری پناہ چاہتا ہوں، تجھ پر اپنے اوپر تیری نعمتوں کا اقرار کرتا ہوں اور اپنے گناہوں کا اقرار کرتا ہوں پس مجھے بخش دے کہ تیرے سوا کوئی گناہ بخشنے والا نہیں۔" },
        { cat: "صبح و شام کے اذکار", ref: "صبح و شام 3 مرتبہ حفاظت کا ذکر", ar: "بِسْمِ اللّٰہِ الَّذِیْ لَا یَضُرُّ مَعَ اسْمِہٖ شَیْءٌ فِی الْاَرْضِ وَلَا فِی السَّمَاءِ وَھُوَ السَّمِیْعُ الْعَلِیْمُ", ur: "اس اللہ کے نام سے جس کے نام کی برکت سے زمین و آسمان کی کوئی چیز نقصان نہیں پہنچا سکتی اور وہ سننے والا جاننے والا ہے۔" },
        { cat: "صبح و شام کے اذکار", ref: "دنیا و آخرت کی کفایت (7 مرتبہ صبح و شام)", ar: "حَسْبِیَ اللّٰہُ لَا اِلٰہَ اِلَّا ھُوَ عَلَیْہِ تَوَکَّلْتُ وَھُوَ رَبُّ الْعَرْشِ الْعَظِیْمِ", ur: "مجھے اللہ کافی ہے، اس کے سوا کوئی معبود نہیں، اسی پر میں نے بھروسہ کیا اور وہی عرشِ عظیم کا مالک ہے۔" },
        { cat: "صبح و شام کے اذکار", ref: "رضامندیِ الٰہی کا ذکر (3 مرتبہ)", ar: "رَضِیْتُ بِاللّٰہِ رَبًّا وَّبِالْاِسْلَامِ دِیْنًا وَّبِمُحَمَّدٍ صَلَّی اللّٰہُ عَلَیْہِ وَسَلَّمَ نَبِیًّا", ur: "میں اللہ کے رب ہونے پر، اسلام کے دین ہونے پر اور حضرت محمد ﷺ کے نبی ہونے پر راضی ہوا۔" },
        { cat: "صبح و شام کے اذکار", ref: "علم، رزقِ حلال اور عملِ مقبول کی دعا", ar: "اَللّٰہُمَّ اِنِّیْ اَسْاَلُکَ عِلْمًا نَّافِعًا وَّرِزْقًا طَیِّبًا وَّعَمَلًا مُّتَقَبَّلًا", ur: "اے اللہ! میں تجھ سے نفع دینے والا علم، پاکیزہ رزق اور مقبول عمل کا سوال کرتا ہوں۔" },
        { cat: "صبح و شام کے اذکار", ref: "پریشانی، قرض اور سستی سے پناہ", ar: "اَللّٰہُمَّ اِنِّیْ اَعُوْذُ بِکَ مِنَ الْہَمِّ وَالْحَزَنِ وَاَعُوْذُ بِکَ مِنَ الْعَجْزِ وَالْکَسَلِ وَاَعُوْذُ بِکَ مِنْ غَلَبَۃِ الدَّیْنِ وَقَہْرِ الرِّجَالِ", ur: "اے اللہ! میں غم و فکر، عاجزی و سستی، قرض کے غلبے اور لوگوں کے دباؤ سے تیری پناہ مانگتا ہوں۔" },
        { cat: "صبح و شام کے اذکار", ref: "ایمان پر خاتمے کی جامع دعا", ar: "یَا مُقَلِّبَ الْقُلُوْبِ ثَبِّتْ قَلْبِیْ عَلٰی دِیْنِکَ", ur: "اے دلوں کو پھیرنے والے! میرے دل کو اپنے دین پر ثابت قدم رکھ۔" },
        { cat: "صبح و شام کے اذکار", ref: "عافیت کی دعا (صبح و شام)", ar: "اَللّٰہُمَّ عَافِنِیْ فِیْ بَدَنِیْ اَللّٰہُمَّ عَافِنِیْ فِیْ سَمْعِیْ اَللّٰہُمَّ عَافِنِیْ فِیْ بَصَرِیْ لَا اِلٰہَ اِلَّا اَنْتَ", ur: "اے اللہ! میرے بدن، میرے کان اور میری آنکھ میں عافیت عطا فرما، تیرے سوا کوئی معبود نہیں۔" }
      ];

      const quranDuasCatFilters = document.getElementById("quranDuasCatFilters");
      const quranDuasGrid = document.getElementById("quranDuasGrid");
      const quranDuasSearchInput = document.getElementById("quranDuasSearchInput");
      let activeDuaCat = "تمام";

      function renderQuranDuasUI() {
        if (!quranDuasGrid || !quranDuasCatFilters) return;
        const cats = ["تمام", "40 ربّنا قرآنی دعائیں", "صبح و شام کے اذکار"];
        quranDuasCatFilters.innerHTML = "";
        cats.forEach(function (c) {
          const b = document.createElement("button");
          b.type = "button";
          b.className = "topic-chip";
          if (activeDuaCat === c) {
            b.style.background = "var(--emerald-900)";
            b.style.color = "#FFFFFF";
            b.style.borderColor = "var(--gold-500)";
          }
          b.textContent = c;
          b.addEventListener("click", function () {
            activeDuaCat = c;
            renderQuranDuasUI();
          });
          quranDuasCatFilters.appendChild(b);
        });

        const q = (quranDuasSearchInput ? quranDuasSearchInput.value : "").trim().toLowerCase();
        quranDuasGrid.innerHTML = "";
        QURAN_DUAS_DATA.forEach(function (item, idx) {
          if (activeDuaCat !== "تمام" && item.cat !== activeDuaCat) return;
          if (q && item.ar.toLowerCase().indexOf(q) === -1 && item.ur.toLowerCase().indexOf(q) === -1 && item.ref.toLowerCase().indexOf(q) === -1) return;
          const card = document.createElement("div");
          card.className = "dua-card";
          card.innerHTML =
            '<div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap;">' +
            '<span class="cat-pill">' + escapeHtml(item.ref) + "</span>" +
            '<span class="quick-card-num">' + (idx + 1) + "</span>" +
            "</div>" +
            '<div class="dua-card-ar">' + escapeHtml(item.ar) + "</div>" +
            '<div class="dua-card-ur">' + escapeHtml(item.ur) + "</div>" +
            '<div class="bookmark-actions">' +
            '<button type="button" class="btn-doc-action dua-speak">سنیں</button>' +
            '<button type="button" class="btn-doc-action dua-copy">کاپی</button>' +
            '<button type="button" class="btn-doc-action dua-tasbih">تسبیح میں بھیجیں</button>' +
            "</div>";
          const speakB = card.querySelector(".dua-speak");
          const copyB = card.querySelector(".dua-copy");
          const tasbihB = card.querySelector(".dua-tasbih");
          speakB.addEventListener("click", function () {
            toggleSpeakFatwa(item.ar + "\n" + item.ur, speakB);
          });
          copyB.addEventListener("click", function () {
            copyPlainText(item.ref + "\n" + item.ar + "\n" + item.ur);
          });
          tasbihB.addEventListener("click", function () {
            tasbihState.zikr = item.ar.slice(0, 68) + (item.ar.length > 68 ? "..." : "");
            tasbihState.count = 0;
            saveAndRenderTasbih();
            if (openToolsBtn) openToolsBtn.click();
            showToast("ذکر تسبیح کاؤنٹر میں منتقل کر دیا گیا");
          });
          quranDuasGrid.appendChild(card);
        });
      }
      if (quranDuasSearchInput) quranDuasSearchInput.addEventListener("input", renderQuranDuasUI);

      /* ==========================================================================
         SELECTED AHADEES & MALFUZAT-E-ALA HAZRAT / BAHAR-E-SHARIAT
         ========================================================================== */
      const HADITH_MALFUZAT_DATA = [
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب الایمان", ar: "لَا يُؤْمِنُ أَحَدُكُمْ حَتّٰى يَكُونَ اللّٰهُ وَرَسُولُهُ أَحَبَّ إِلَيْهِ مِمَّا سِوَاهُمَا", ur: "تم میں سے کوئی کامل مومن نہیں ہو سکتا جب تک اللہ اور اس کے رسول ﷺ اسے دنیا کی ہر شے سے زیادہ محبوب نہ ہو جائیں۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب الادب", ar: "خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ", ur: "تم میں سب سے بہتر وہ شخص ہے جو قرآنِ مجید سیکھے اور دوسروں کو سکھائے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح مسلم · کتاب الطہارۃ", ar: "اَلطُّهُورُ شَطْرُ الْإِيمَانِ", ur: "پاکیزگی (طہارت و صفائی) ایمان کا نصف حصہ ہے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح مسلم · کتاب البر والصلۃ", ar: "اَلدِّينُ النَّصِيحَةُ", ur: "دین سراسر خیرخواہی کا نام ہے۔" },
        { cat: "احادیثِ مبارکہ", ref: "جامع الترمذی · کتاب البر", ar: "اِتَّقِ اللّٰهَ حَيْثُمَا كُنْتَ وَأَتْبِعِ السَّيِّئَةَ الْحَسَنَةَ تَمْحُهَا وَخَالِقِ النَّاسَ بِخُلُقٍ حَسَنٍ", ur: "تم جہاں کہیں بھی ہو اللہ سے ڈرو، اور برائی کے بعد فوراً نیکی کرو وہ برائی کو مٹا دے گی، اور لوگوں کے ساتھ حسنِ اخلاق سے پیش آؤ۔" },
        { cat: "احادیثِ مبارکہ", ref: "جامع الترمذی · کتاب الزہد", ar: "مِنْ حُسْنِ إِسْلَامِ الْمَرْءِ تَرْكُهُ مَا لَا يَعْنِيهِ", ur: "آدمی کے اسلام کی خوبی یہ ہے کہ وہ لایعنی (فضول) باتوں اور کاموں کو چھوڑ دے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب الادب", ar: "اَلْمُسْلِمُ مَنْ سَلِمَ الْمُسْلِمُونَ مِنْ لِّسَانِهِ وَيَدِهِ", ur: "کامل مسلمان وہ ہے جس کی زبان اور ہاتھ سے دوسرے مسلمان محفوظ رہیں۔" },
        { cat: "احادیثِ مبارکہ", ref: "سنن ابی داؤد · باب فی الرحمۃ", ar: "اَلرَّاحِمُونَ يَرْحَمُهُمُ الرَّحْمٰنُ، ارْحَمُوا مَنْ فِي الْأَرْضِ يَرْحَمْكُمْ مَنْ فِي السَّمَاءِ", ur: "رحم کرنے والوں پر رحمٰن رحم فرماتا ہے؛ تم زمین والوں پر رحم کرو، آسمان والا تم پر رحم فرمائے گا۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح مسلم · کتاب الزکاۃ", ar: "مَا نَقَصَتْ صَدَقَةٌ مِّنْ مَّالٍ", ur: "صدقہ دینے سے مال میں ہرگز کمی نہیں آتی (بلکہ برکت بڑھتی ہے)۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب الرقاق", ar: "نِعْمَتَانِ مَغْبُونٌ فِيهِمَا كَثِيرٌ مِّنَ النَّاسِ: الصِّحَّةُ وَالْفَرَاغُ", ur: "دو نعمتیں ایسی ہیں جن کے بارے میں اکثر لوگ دھوکے میں رہتے ہیں: صحت اور فراغت۔" },
        { cat: "احادیثِ مبارکہ", ref: "مسند احمد و بیہقی · کتاب الادب", ar: "لَا تَغْضَبْ، فَرَدَّدَ مِرَارًا قَالَ: لَا تَغْضَبْ", ur: "غصہ نہ کرو! (سائل کے بار بار نصیحت مانگنے پر حضور ﷺ نے یہی فرمایا: غصہ نہ کرو)۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب العلم", ar: "مَنْ يُّرِدِ اللّٰهُ بِهِ خَيْرًا يُّفَقِّهْهُ فِي الدِّينِ", ur: "اللہ تعالیٰ جس کے ساتھ بھلائی کا ارادہ فرماتا ہے اسے دین کی سمجھ (فقہ) عطا فرما دیتا ہے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح مسلم · کتاب الذکر والدعاء", ar: "اَلدُّنْيَا سِجْنُ الْمُؤْمِنِ وَجَنَّةُ الْكَافِرِ", ur: "دنیا مومن کے لیے قید خانہ (شرعی پابندیوں کا مقام) اور کافر کے لیے جنت ہے۔" },
        { cat: "احادیثِ مبارکہ", ref: "سنن الترمذی · کتاب صفۃ القیامۃ", ar: "اَلْكَيِّسُ مَنْ دَانَ نَفْسَهُ وَعَمِلَ لِمَا بَعْدَ الْمَوْتِ", ur: "عقلمند وہ ہے جو اپنے نفس کا محاسبہ کرے اور موت کے بعد کی زندگی کے لیے عمل کرے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح مسلم · باب تحریم الکبر", ar: "لَا يَدْخُلُ الْجَنَّةَ مَنْ كَانَ فِي قَلْبِهِ مِثْقَالُ ذَرَّةٍ مِّنْ كِبْرٍ", ur: "جس کے دل میں رائی کے دانے کے برابر بھی تکبر ہو گا وہ (بلا حساب) جنت میں داخل نہ ہو گا۔" },
        { cat: "احادیثِ مبارکہ", ref: "جامع الترمذی · ابواب المناقب", ar: "أَوْلَى النَّاسِ بِي يَوْمَ الْقِيَامَةِ أَكْثَرُهُمْ عَلَيَّ صَلَاةً", ur: "قیامت کے دن لوگوں میں میرے سب سے زیادہ قریب وہ شخص ہو گا جو مجھ پر سب سے زیادہ درودِ پاک پڑھتا ہو۔" },
        { cat: "احادیثِ مبارکہ", ref: "سنن ابن ماجہ · باب طلب الحلال", ar: "طَلَبُ كَسْبِ الْحَلَالِ فَرِيضَةٌ بَعْدَ الْفَرِيضَةِ", ur: "حلال روزی کمانے کی کوشش بنیادی فرائض کے بعد ایک اہم فرض ہے۔" },
        { cat: "احادیثِ مبارکہ", ref: "صحیح البخاری · کتاب الادب", ar: "رِضَا الرَّبِّ فِي رِضَا الْوَالِدِ وَسَخَطُ الرَّبِّ فِي سَخَطِ الْوَالِدِ", ur: "رب کی رضا والدین کی رضا میں ہے اور رب کی ناراضگی والدین کی ناراضگی میں ہے۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "ملفوظاتِ اعلیٰ حضرت (امام احمد رضا خان رحمۃ اللہ علیہ)", ar: "العلمُ نورٌ والعملُ بہ برکۃٌ والاخلاصُ روحُہٗ", ur: "دینی علم سیکھنا اس لیے فرض ہے کہ حلال و حرام کی تمیز ہو؛ علم بغیر عمل کے بوجھ ہے اور اخلاص ہر نیکی کی روح ہے۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "ملفوظاتِ اعلیٰ حضرت · عقیدہ و ادبِ رسول ﷺ", ar: "الْأَدَبُ فَوْقَ الْعِلْمِ وَالْعِشْقِ بِغَیْرِ الشَّرِیْعَۃِ ضَلَالٌ", ur: "ولایت اور قربِ الٰہی کا دارومدار کامل اتباعِ سنت اور تعظیمِ مصطفیٰ ﷺ پر ہے؛ شریعت کے بغیر کوئی طریقت مقبول نہیں۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "فتاویٰ رضویہ · اصولِ احتیاطِ فتویٰ", ar: "الْمُفْتِیْ وَارِثُ الْاَنْبِیَاءِ فِیْ بَیَانِ الْحَقِّ", ur: "فتویٰ دینا عظیم امانت ہے؛ بے تحقیق جزم سے بولنا یا کسی جائز معاملے کو بلا دلیل حرام کہہ دینا سخت جرم ہے۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "بہارِ شریعت (صدر الشریعہ مفتی امجد علی اعظمی رحمۃ اللہ علیہ)", ar: "أَصْلُ الطَّہَارَۃِ وَالصَّلَاۃِ عَلٰی مَذْہَبِ الْاِمَامِ الْاَعْظَمِ", ur: "ہر عاقل بالغ مسلمان مرد و عورت پر بقدرِ ضرورت طہارت، نماز، روزہ، زکوٰۃ (اگر مالدار ہو) اور پیشے کے جائز ناجائز مسائل سیکھنا فرضِ عین ہے۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "ملفوظاتِ اعلیٰ حضرت · حقوقِ والدین و معاملات", ar: "حُقُوْقُ الْعِبَادِ لَا تَسْقُطُ بِالتَّوْبَۃِ وَحْدَہَا", ur: "بندوں کے حقوق صرف زبانی توبہ سے معاف نہیں ہوتے جب تک حق دار کو اس کا حق ادا نہ کر دیا جائے یا معافی نہ لے لی جائے۔" },
        { cat: "ملفوظاتِ اعلیٰ حضرت و فقہ", ref: "بہارِ شریعت · آدابِ مسجد و جماعت", ar: "تَسْوِیَۃُ الصُّفُوْفِ مِنْ اِتْمَامِ الصَّلَاۃِ", ur: "جماعت کی نماز میں صفیں سیدھی رکھنا، کندھے سے کندھا ملا کر کھڑا ہونا اور خالی جگہ پُر کرنا نماز کی تکمیل و حسن میں سے ہے۔" }
      ];

      const hadithCatFilters = document.getElementById("hadithCatFilters");
      const hadithLibraryGrid = document.getElementById("hadithLibraryGrid");
      const hadithSearchInput = document.getElementById("hadithSearchInput");
      let activeHadithCat = "تمام";

      function renderHadithUI() {
        if (!hadithLibraryGrid || !hadithCatFilters) return;
        const cats = ["تمام", "احادیثِ مبارکہ", "ملفوظاتِ اعلیٰ حضرت و فقہ"];
        hadithCatFilters.innerHTML = "";
        cats.forEach(function (c) {
          const b = document.createElement("button");
          b.type = "button";
          b.className = "topic-chip";
          if (activeHadithCat === c) {
            b.style.background = "var(--emerald-900)";
            b.style.color = "#FFFFFF";
            b.style.borderColor = "var(--gold-500)";
          }
          b.textContent = c;
          b.addEventListener("click", function () {
            activeHadithCat = c;
            renderHadithUI();
          });
          hadithCatFilters.appendChild(b);
        });

        const q = (hadithSearchInput ? hadithSearchInput.value : "").trim().toLowerCase();
        hadithLibraryGrid.innerHTML = "";
        HADITH_MALFUZAT_DATA.forEach(function (item) {
          if (activeHadithCat !== "تمام" && item.cat !== activeHadithCat) return;
          if (q && item.ar.toLowerCase().indexOf(q) === -1 && item.ur.toLowerCase().indexOf(q) === -1 && item.ref.toLowerCase().indexOf(q) === -1) return;
          const card = document.createElement("div");
          card.className = "hadith-card";
          card.innerHTML =
            '<div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap;">' +
            '<span class="cat-pill">' + escapeHtml(item.ref) + "</span>" +
            '<span style="font-size:0.74rem; color:var(--ink-500);">' + escapeHtml(item.cat) + "</span>" +
            "</div>" +
            '<div class="hadith-card-ar">' + escapeHtml(item.ar) + "</div>" +
            '<div class="hadith-card-ur">' + escapeHtml(item.ur) + "</div>" +
            '<div class="bookmark-actions">' +
            '<button type="button" class="btn-doc-action hadith-speak">سنیں</button>' +
            '<button type="button" class="btn-doc-action hadith-copy">کاپی</button>' +
            '<button type="button" class="btn-doc-action hadith-explain" style="border-color:var(--gold-500); color:var(--emerald-900); font-weight:700;">← AI سے تفصیلی شرح پوچھیں</button>' +
            "</div>";
          const speakB = card.querySelector(".hadith-speak");
          const copyB = card.querySelector(".hadith-copy");
          const expB = card.querySelector(".hadith-explain");
          speakB.addEventListener("click", function () { toggleSpeakFatwa(item.ar + "\n" + item.ur, speakB); });
          copyB.addEventListener("click", function () { copyPlainText(item.ref + "\n" + item.ar + "\n" + item.ur); });
          expB.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion("اس مبارک فرمان (" + item.ref + ") کی مکمل اسنادی، علمی اور فقہی شرح محدثینِ کرام و علمائے اہلسنت کی کتب کی روشنی میں تفصیل سے بیان فرمائیں:\n«" + item.ar + "» (" + item.ur + ")");
          });
          hadithLibraryGrid.appendChild(card);
        });
      }
      if (hadithSearchInput) hadithSearchInput.addEventListener("input", renderHadithUI);

      /* ==========================================================================
         INTERACTIVE HIJRI CALENDAR GRID, CONVERTER & 12-MONTH ISLAMIC EVENTS
         ========================================================================== */
      const hijriCalMonthTitle = document.getElementById("hijriCalMonthTitle");
      const hijriCalGrid = document.getElementById("hijriCalGrid");
      const hijriCalPrevBtn = document.getElementById("hijriCalPrevBtn");
      const hijriCalTodayBtn = document.getElementById("hijriCalTodayBtn");
      const hijriCalNextBtn = document.getElementById("hijriCalNextBtn");
      const gregToHijriInput = document.getElementById("gregToHijriInput");
      const gregToHijriResult = document.getElementById("gregToHijriResult");
      const islamicDatesList = document.getElementById("islamicDatesList");

      let calCursorDate = new Date();
      calCursorDate.setDate(1);

      function getHijriParts(d) {
        try {
          const fmt = new Intl.DateTimeFormat("en-u-ca-islamic-umalqura", { day: "numeric", month: "numeric", year: "numeric" });
          const parts = fmt.formatToParts(d);
          let day = "", month = "", year = "";
          parts.forEach(function (p) {
            if (p.type === "day") day = p.value;
            if (p.type === "month") month = p.value;
            if (p.type === "year") year = p.value;
          });
          const label = new Intl.DateTimeFormat("ur-PK-u-ca-islamic-umalqura", { month: "long", year: "numeric" }).format(d);
          return { day: parseInt(day, 10) || 1, month: parseInt(month, 10) || 1, year: year, label: label };
        } catch (_) {
          return { day: d.getDate(), month: d.getMonth() + 1, year: String(d.getFullYear()), label: d.toDateString() };
        }
      }

      function renderHijriCalendar() {
        if (!hijriCalGrid) return;
        const year = calCursorDate.getFullYear();
        const month = calCursorDate.getMonth();
        const firstDay = new Date(year, month, 1);
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const midDay = new Date(year, month, 15);
        const hFirst = getHijriParts(firstDay);
        const hLast = getHijriParts(new Date(year, month, daysInMonth));
        const gregLabel = new Intl.DateTimeFormat("en-GB", { month: "long", year: "numeric" }).format(firstDay);
        if (hijriCalMonthTitle) {
          hijriCalMonthTitle.textContent = (hFirst.label === hLast.label ? hFirst.label : hFirst.label + " / " + hLast.label) + " (" + gregLabel + ")";
        }

        hijriCalGrid.innerHTML = "";
        ["اتوار", "پیر", "منگل", "بدھ", "جمعرات", "جمعہ", "ہفتہ"].forEach(function (dow) {
          const hCell = document.createElement("div");
          hCell.className = "hijri-cal-dow";
          hCell.textContent = dow;
          hijriCalGrid.appendChild(hCell);
        });

        for (let i = 0; i < firstDay.getDay(); i++) {
          const empty = document.createElement("div");
          empty.className = "hijri-cal-cell empty";
          hijriCalGrid.appendChild(empty);
        }

        const now = new Date();
        for (let dayNum = 1; dayNum <= daysInMonth; dayNum++) {
          const cur = new Date(year, month, dayNum);
          const hp = getHijriParts(cur);
          const isToday = cur.getFullYear() === now.getFullYear() && cur.getMonth() === now.getMonth() && cur.getDate() === now.getDate();
          const isFri = cur.getDay() === 5;
          const isBeed = hp.day === 13 || hp.day === 14 || hp.day === 15;
          const cell = document.createElement("div");
          cell.className = "hijri-cal-cell" + (isFri ? " friday" : "") + (isBeed ? " ayyam-beed" : "") + (isToday ? " today" : "");
          cell.innerHTML =
            '<div class="cal-hijri">' + hp.day + "</div>" +
            (isBeed ? '<div class="cal-tag">ایامِ بیض</div>' : (isFri ? '<div class="cal-tag">جمعہ</div>' : "")) +
            '<div class="cal-greg">' + dayNum + " " + cur.toLocaleString("en-GB", { month: "short" }) + "</div>";
          hijriCalGrid.appendChild(cell);
        }
      }

      if (hijriCalPrevBtn) hijriCalPrevBtn.addEventListener("click", function () { calCursorDate.setMonth(calCursorDate.getMonth() - 1); renderHijriCalendar(); });
      if (hijriCalNextBtn) hijriCalNextBtn.addEventListener("click", function () { calCursorDate.setMonth(calCursorDate.getMonth() + 1); renderHijriCalendar(); });
      if (hijriCalTodayBtn) hijriCalTodayBtn.addEventListener("click", function () { calCursorDate = new Date(); calCursorDate.setDate(1); renderHijriCalendar(); });

      function updateGregConverter() {
        if (!gregToHijriInput || !gregToHijriResult) return;
        const val = gregToHijriInput.value;
        const d = val ? new Date(val + "T12:00:00") : new Date();
        if (isNaN(d.getTime())) return;
        try {
          const hijriLong = new Intl.DateTimeFormat("ur-PK-u-ca-islamic-umalqura", { weekday: "long", day: "numeric", month: "long", year: "numeric" }).format(d);
          gregToHijriResult.innerHTML =
            "<div><strong>منتخب عیسوی تاریخ کے مطابق ہجری تاریخ:</strong></div>" +
            '<div class="calc-amount">' + escapeHtml(hijriLong) + "</div>";
        } catch (_) {
          gregToHijriResult.textContent = d.toDateString();
        }
      }
      if (gregToHijriInput) {
        gregToHijriInput.value = new Date().toISOString().slice(0, 10);
        gregToHijriInput.addEventListener("change", updateGregConverter);
      }

      const IMPORTANT_ISLAMIC_DATES = [
        { d: "1 تا 10 محرم الحرام", t: "اسلامی سالِ نو و یومِ عاشوراء (فضائل و صومِ عاشوراء)" },
        { d: "11 ربیع الآخر", t: "بڑی گیارہویں شریف — عرسِ غوثِ اعظم رحمۃ اللہ علیہ" },
        { d: "12 ربیع الاول", t: "جشنِ عیدِ میلاد النبی ﷺ — فضائل و مسنون اعمال" },
        { d: "27 رجب المرجب", t: "شبِ معراج النبی ﷺ — واقعات و اعمال" },
        { d: "15 شعبان المعظم", t: "شبِ براءت و 15 شعبان کے روزے کے فضائل و احکام" },
        { d: "1 تا 30 رمضان المبارک", t: "احکامِ صیام، تراویح، اعتکاف اور شبِ قدر (آخری عشرہ)" },
        { d: "1 شوال المکرم", t: "عید الفطر و صدقۂ فطر اور شوال کے 6 نفلی روزے" },
        { d: "9 تا 12 ذوالحجہ", t: "یومِ عرفہ کا روزہ، عید الاضحی، تکبیراتِ تشریق اور قربانی" }
      ];
      function renderIslamicDatesList() {
        if (!islamicDatesList) return;
        islamicDatesList.innerHTML = "";
        IMPORTANT_ISLAMIC_DATES.forEach(function (ev) {
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "encyclo-item";
          btn.innerHTML =
            '<span class="cat-pill">' + escapeHtml(ev.d) + "</span>" +
            '<div style="font-weight:700; color:var(--ink-900); margin-top:4px;">' + escapeHtml(ev.t) + "</div>";
          btn.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion(ev.d + " (" + ev.t + ") کے فضائل، مستند شرعی احکام اور مسنون اعمال قرآن و حدیث و فتاویٰ اہلسنت کی روشنی میں بیان فرمائیں۔");
          });
          islamicDatesList.appendChild(btn);
        });
      }

      /* ==========================================================================
         QURBANI & AQIQAH CALCULATOR
         ========================================================================== */
      const qurbaniExtraWealth = document.getElementById("qurbaniExtraWealth");
      const qurbaniSilverRate = document.getElementById("qurbaniSilverRate");
      const qurbaniAnimalPrice = document.getElementById("qurbaniAnimalPrice");
      const aqiqahChildGender = document.getElementById("aqiqahChildGender");
      const qurbaniResultBox = document.getElementById("qurbaniResultBox");
      const askQurbaniFatwaBtn = document.getElementById("askQurbaniFatwaBtn");

      function updateQurbaniCalculator() {
        if (!qurbaniResultBox) return;
        const wealth = Math.max(0, parseFloat(qurbaniExtraWealth.value) || 0);
        const sRate = Math.max(0, parseFloat(qurbaniSilverRate.value) || 0);
        const animalPrice = Math.max(0, parseFloat(qurbaniAnimalPrice.value) || 0);
        const gender = aqiqahChildGender ? aqiqahChildGender.value : "boy";
        const nisab = Math.round(612.36 * sRate);
        const wajib = wealth >= nisab && nisab > 0;
        const perShare = Math.round(animalPrice / 7);
        const aqiqahShares = gender === "boy" ? 2 : 1;
        const aqiqahCost = perShare * aqiqahShares;

        qurbaniResultBox.innerHTML =
          "<div><strong>نصابِ قربانی (612.36g چاندی):</strong> " + nisab.toLocaleString("en-US") + "</div>" +
          '<div class="calc-amount">' +
          (wajib ? "✅ اس مالیت پر ایامِ نحر (10-12 ذوالحجہ) میں مقیم عاقل بالغ مسلمان پر قربانی واجب ہے۔" : "ℹ️ فی الحال مال نصاب تک نہیں پہنچا، لہٰذا قربانی واجب نہیں (نفلی کر سکتے ہیں)۔") +
          "</div>" +
          "<div><strong>بڑے جانور میں فی حصہ رقم (7 حصے):</strong> " + perShare.toLocaleString("en-US") + "</div>" +
          "<div><strong>عقیقہ (" + (gender === "boy" ? "لڑکا · 2 حصے/بکرے" : "لڑکی · 1 حصہ/بکرا") + "):</strong> تخمینی لاگت بڑے جانور میں " + aqiqahCost.toLocaleString("en-US") + "</div>";
      }
      [qurbaniExtraWealth, qurbaniSilverRate, qurbaniAnimalPrice, aqiqahChildGender].forEach(function (el) {
        if (el) {
          el.addEventListener("input", updateQurbaniCalculator);
          el.addEventListener("change", updateQurbaniCalculator);
        }
      });
      if (askQurbaniFatwaBtn) {
        askQurbaniFatwaBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("قربانی کے واجب ہونے کا نصاب، بڑے جانور میں 7 حصے داروں کی شرائط (خصوصاً اگر کسی کی نیت عقیقہ ہو یا گوشت کی نیت ہو) اور بچے/بچی کے عقیقے کا مکمل مسنون طریقہ بیان فرمائیں۔");
        });
      }

      /* ==========================================================================
         INTERACTIVE 20-QUESTION HANAFI FIQH & SEERAH QUIZ
         ========================================================================== */
      const STORAGE_KEY_QUIZ = "darul_ifta_quiz_best_v1";
      const QUIZ_QUESTIONS = [
        { cat: "طہارت و وضو", q: "فقہِ حنفی میں وضو کے فرائض کی تعداد کتنی ہے؟", opts: ["3 فرائض", "4 فرائض", "5 فرائض", "6 فرائض"], ans: 1, exp: "قرآنِ پاک (سورۃ المائدہ: 6) کے مطابق وضو کے 4 فرائض ہیں: چہرہ دھونا، کہنیوں سمیت دونوں ہاتھ دھونا، چوتھائی سر کا مسح کرنا، اور ٹخنوں سمیت دونوں پاؤں دھونا۔" },
        { cat: "طہارت و وضو", q: "غسل کے کل فرائض کتنے ہیں؟", opts: ["2 فرائض", "3 فرائض", "4 فرائض", "5 فرائض"], ans: 1, exp: "غسل کے 3 فرائض ہیں: کلی کرنا (منہ کے ہر حصے تک پانی پہنچانا)، ناک کے نرم حصے تک پانی چڑھانا، اور پورے ظاہری بدن پر پانی بہانا۔" },
        { cat: "نماز و جماعت", q: "نمازِ وتر کا شرعی درجہ فقہِ حنفی کے مطابق کیا ہے؟", opts: ["فرضِ عین", "واجب", "سنتِ مؤکدہ", "نفل"], ans: 1, exp: "امامِ اعظم ابو حنیفہ رحمۃ اللہ علیہ کے نزدیک نمازِ وتر تین رکعت واجب ہے اور اسے جان بوجھ کر چھوڑنا گناہ ہے۔" },
        { cat: "نماز و جماعت", q: "نمازِ جنازہ کا شرعی حکم کیا ہے؟", opts: ["فرضِ عین", "فرضِ کفایہ", "سنتِ مؤکدہ", "مستحب"], ans: 1, exp: "نمازِ جنازہ فرضِ کفایہ ہے؛ اگر محلے یا بستی کے چند مسلمان ادا کر دیں تو سب کی طرف سے فرض ادا ہو جاتا ہے، ورنہ سب گنہگار ہوں گے۔" },
        { cat: "سفرِ شرعی", q: "فقہِ حنفی کے مطابق شرعی مسافر بننے کے لیے کم از کم کتنے سفر کی نیت شرط ہے؟", opts: ["48 کلومیٹر", "92 کلومیٹر (57.5 میل)", "150 کلومیٹر", "25 کلومیٹر"], ans: 1, exp: "دارالافتاء اہلسنت کے فتاویٰ و بہارِ شریعت کے مطابق تین منزل (تقریباً 92 کلومیٹر / 57.5 میل) کی مسافتِ سفر اور 15 دن سے کم قیام پر نماز قصر واجب ہے۔" },
        { cat: "زکوٰۃ و مالیات", q: "چاندی کے نصابِ زکوٰۃ کی مقدار کتنی ہے؟", opts: ["ساڑھے سات تولہ", "ساڑھے باون تولہ (612.36 گرام)", "دس تولہ", "سو تولہ"], ans: 1, exp: "چاندی کا نصاب 200 درہم یعنی ساڑھے باون تولہ (612.36 گرام) چاندی ہے، جبکہ سونے کا نصاب ساڑھے سات تولہ (87.48 گرام) سونا ہے۔" },
        { cat: "روزہ و اعتکاف", q: "اگر کوئی روزے دار بھول کر پیٹ بھر کر کھا یا پی لے تو اس کے روزے کا کیا حکم ہے؟", opts: ["روزہ ٹوٹ گیا، قضا لازم", "روزہ نہیں ٹوٹا، مکمل کرے", "فدیہ دینا ہو گا", "کفارہ لازم ہے"], ans: 1, exp: "صحیح حدیث اور فقہِ حنفی کے مطابق بھول کر کھانے پینے سے روزہ ہرگز نہیں ٹوٹتا؛ یاد آتے ہی فوراً کھانا چھوڑ کر روزہ پورا کرے۔" },
        { cat: "نماز و جمعہ", q: "قعدۂ اولیٰ (دوسری رکعت پر بیٹھنا) اگر بھولے سے چھوٹ جائے اور نمازی تیسری رکعت کے لیے پورا کھڑا ہو جائے تو کیا واجب ہو گا؟", opts: ["نماز ٹوٹ جائے گی", "واپس بیٹھے", "سجدۂ سہو واجب ہو گا", "کچھ نہیں"], ans: 2, exp: "اگر پورا کھڑا ہو چکا تو اب واپس نہ بیٹھے بلکہ آخر میں سجدۂ سہو کر لے، نماز درست ہو جائے گی۔" },
        { cat: "وراثت و مہر", q: "کم از کم شرعی مہر کی مقدار فقہِ حنفی میں کتنی ہے؟", opts: ["1 درہم", "10 درہم (30.618 گرام چاندی)", "100 درہم", "کوئی حد نہیں"], ans: 1, exp: "احادیثِ مبارکہ کی روشنی میں کم از کم شرعی مہر دس درہم (تقریباً 30.618 گرام چاندی یا اس کی قیمت) ہے، جبکہ مہرِ فاطمی 500 درہم ہے۔" },
        { cat: "عقائد و سیرت", q: "قرآنِ مجید کا مستند و مقبول اردو ترجمہ «کنزُ الایمان» کس عظیم مجدد کا شاہکار ہے؟", opts: ["علامہ شامی", "اعلیٰ حضرت امام احمد رضا خان رحمۃ اللہ علیہ", "ملا علی قاری", "امام نووی"], ans: 1, exp: "امامِ اہلسنت اعلیٰ حضرت امام احمد رضا خان فاضلِ بریلوی رحمۃ اللہ علیہ نے عظمتِ الٰہیہ اور شانِ نبوت ﷺ کے کامل ادب کے ساتھ ترجمہ کنز الایمان تحریر فرمایا۔" },
        { cat: "معاملات و تجارت", q: "حرام شے کو حلال جاننا یا قطعی فرض کا انکار کرنا شرعاً کیا حکم رکھتا ہے؟", opts: ["مکروہِ تنزیہی", "مباح", "کفر", "مستحب"], ans: 2, exp: "جو حکم دلیلِ قطعی سے ثابت ہو (جیسے نماز کی فرضیت یا سود/شراب کی حرمت) اس کا انکار کرنا کفر ہے۔" },
        { cat: "قربانی و عقیقہ", q: "گائے یا اونٹ کی قربانی میں زیادہ سے زیادہ کتنے افراد شریک ہو سکتے ہیں؟", opts: ["3 افراد", "5 افراد", "7 افراد", "10 افراد"], ans: 2, exp: "بڑے جانور (گائے، بھینس، اونٹ) میں زیادہ سے زیادہ 7 حصے (شرکاء) ہو سکتے ہیں، اور ہر ایک کی نیت اللہ کے لیے تقرب (قربانی یا عقیقہ) ہونی ضروری ہے۔" },
        { cat: "طہارت و وضو", q: "چمڑے کے موزوں پر مسح کی مدت مقیم شخص کے لیے کتنی ہے؟", opts: ["12 گھنٹے", "24 گھنٹے (ایک دن ایک رات)", "72 گھنٹے", "7 دن"], ans: 1, exp: "مقیم کے لیے ایک دن اور ایک رات (24 گھنٹے) اور شرعی مسافر کے لیے تین دن تین راتیں (72 گھنٹے) ہے، بشرطیکہ باوضو پہنے ہوں۔" },
        { cat: "زکوٰۃ و صدقات", q: "ساداتِ کرام (بنو ہاشم) کو زکوٰۃ، عشر یا صدقۂ فطر دینا شرعاً کیسا ہے؟", opts: ["بہت افضل", "جائز نہیں (حرام)", "صرف رشتہ دار کو جائز", "واجب"], ans: 1, exp: "رسول اللہ ﷺ کے ارشاد اور اجماعِ امت کے مطابق ساداتِ کرام کو زکوٰۃ و صدقاتِ واجبہ دینا جائز نہیں؛ ان کی خدمت ہدیہ و تحفے سے کی جائے۔" },
        { cat: "نماز و جمعہ", q: "مکروہِ تحریمی اوقات (طلوع، زوال، غروب) میں کون سی نماز جائز نہیں؟", opts: ["صرف نفل", "کوئی بھی نماز یا سجدۂ تلاوت (سوائے اسی دن کی عصر کے وقتِ غروب)", "صرف سنت", "صرف ظہر"], ans: 1, exp: "طلوع کے 20 منٹ بعد تک، زوالِ کبریٰ، اور غروب سے 20 منٹ قبل کوئی نماز و سجدۂ تلاوت جائز نہیں (سوائے اسی دن کی عصرِ ادا کے وقتِ غروب)۔" },
        { cat: "حج و عمرہ", q: "حج کا سب سے بڑا رکن جس کے بغیر حج ادا نہیں ہوتا کیا ہے؟", opts: ["رمیِ جمرات", "وقوفِ عرفہ (9 ذوالحجہ)", "سعی", "میقات"], ans: 1, exp: "حضور ﷺ کا ارشاد ہے: «الحج عرفۃ» — یعنی 9 ذوالحجہ کے زوال سے 10 ذوالحجہ کی صبحِ صادق تک میدانِ عرفات میں ٹھہرنا حج کا رکنِ اعظم ہے۔" },
        { cat: "معاملات و تجارت", q: "کس کی خاطر عقیقہ کرنا سنت و مستحب ہے اور لڑکے و لڑکی کے لیے کتنے بکرے مقرر ہیں؟", opts: ["دونوں کے لیے 1-1", "لڑکے کے لیے 2 اور لڑکی کے لیے 1", "لڑکے کے لیے 3", "عقیقہ فرض ہے"], ans: 1, exp: "پیدائش کے ساتویں دن لڑکے کے لیے دو بکرے (یا دو حصے) اور لڑکی کے لیے ایک بکرا (یا ایک حصہ) عقیقہ کرنا مستحب ہے۔" },
        { cat: "قرآن و حدیث", q: "قرآنِ مجید کی کون سی سورت «بِسْمِ اللّٰہ» کے بغیر شروع ہوتی ہے؟", opts: ["سورۃ الانفال", "سورۃ التوبہ", "سورۃ یونس", "سورۃ الکہف"], ans: 1, exp: "قرآنِ پاک کی 114 سورتوں میں سے صرف سورۃ التوبہ کے آغاز میں بسم اللہ نہیں لکھی جاتی۔" },
        { cat: "عقائد و سیرت", q: "«بہارِ شریعت» فقہِ حنفی کی عظیم اردو کتاب کس جلیل القدر عالمِ دین کی تصنیف ہے؟", opts: ["مفتی احمد یار خان نعیمی", "صدر الشریعہ مفتی امجد علی اعظمی رحمۃ اللہ علیہ", "علامہ عبدالحکیم شرف قادری", "امام غزالی"], ans: 1, exp: "صدر الشریعہ بدر الطریقہ علامہ مفتی امجد علی اعظمی رحمۃ اللہ علیہ (خلیفۂ اعلیٰ حضرت) نے بہارِ شریعت تصنیف فرمائی۔" },
        { cat: "وراثت و مہر", q: "غیر وارث کے حق میں زیادہ سے زیادہ کتنے مال تک کی وصیت ورثاء کی اجازت کے بغیر نافذ ہوتی ہے؟", opts: ["پورا مال (100%)", "نصف مال (1/2)", "ایک تہائی (1/3)", "چوتھائی (1/4)"], ans: 2, exp: "رسول اللہ ﷺ کی حدیث «الثلث والثلث کثیر» کے مطابق میت کی وصیت زیادہ سے زیادہ ایک تہائی (1/3) مال تک نافذ ہوتی ہے (قرض و تجہیز کے بعد)۔" },
        { cat: "علومِ حدیث", q: "صحاحِ ستہ (احادیث کی 6 مشہور مستند کتب) میں سب سے پہلی اور اصح الکتب کسے کہا جاتا ہے؟", opts: ["مؤطا امام مالک", "صحیح البخاری", "سنن ابی داؤد", "مسند امام احمد"], ans: 1, exp: "امام محمد بن اسماعیل بخاری رحمۃ اللہ علیہ کی «الجامع الصحیح» (صحیح البخاری) قرآنِ مجید کے بعد اصح الکتب شمار کی جاتی ہے۔" },
        { cat: "زکوٰۃ و عشر", q: "بارانی (قدرتی بارش یا نہری بہتے پانی) سے سیراب ہونے والی زرعی زمین کی پیداوار پر کتنا عشر واجب ہے؟", opts: ["2.5 فیصد", "5 فیصد (نصف عشر)", "10 فیصد (دسواں حصہ)", "20 فیصد"], ans: 2, exp: "جو زمین بارش یا قدرتی نہری پانی سے سیراب ہو اس میں پورا عشر یعنی پیداوار کا دسواں حصہ (10%) واجب ہے، اور ٹیوب ویل/خرچے والے پانی پر نصف عشر (5%) ہے۔" },
        { cat: "تفسیرِ قرآن", q: "«تفسیرِ خزائن العرفان» کنزُ الایمان کے حاشیے پر کس محدث و مفسرِ اہلسنت نے تحریر فرمائی؟", opts: ["مفتی احمد یار خان نعیمی ؒ", "صدر الافاضل علامہ سید نعیم الدین مراد آبادی رحمۃ اللہ علیہ", "مفتی محمد قاسم عطاری", "علامہ غلام رسول سعیدی ؒ"], ans: 1, exp: "صدر الافاضل علامہ سید محمد نعیم الدین مراد آبادی رحمۃ اللہ علیہ نے اعلیٰ حضرت کے ترجمہ «کنزُ الایمان» پر عظیم تفسیر «خزائن العرفان» تحریر فرمائی۔" },
        { cat: "سیرتِ طیبہ ﷺ", q: "ہجرتِ مدینہ سے قبل معراجِ مصطفیٰ ﷺ کا عظیم معجزہ کس ہستی کے گھر سے شروع ہو کر مسجدِ اقصیٰ و سدرۃ المنتہیٰ تک ہوا؟", opts: ["مکہ مکرمہ (مسجدِ حرام / خانۂ امِ ہانی ؓ)", "غارِ ثور", "طائف", "مدینہ منورہ"], ans: 0, exp: "قرآنِ کریم (سورہ بنی اسرائیل: 1) کے مطابق حضور ﷺ کو راتوں رات مسجدِ حرام سے مسجدِ اقصیٰ اور پھر آسمانوں و لامکاں کی سیر کرائی گئی۔" },
        { cat: "قواعدِ تجوید", q: "تجویدِ قرآن کے مشہور پانچ حروفِ قلقلہ (جن پر جزم ہو تو آواز گونجتی ہے) کا مجموعہ کیا ہے؟", opts: ["یرملون", "قُطْبُ جَدٍّ (ق، ط، ب، ج، د)", "خُصَّ ضَغْطٍ قِظْ", "حروفِ حلقی"], ans: 1, exp: "حروفِ قلقلہ پانچ ہیں: ق، ط، ب، ج، د جن کا مجموعہ «قُطْبُ جَدٍّ» ہے؛ سکون یا وقف کی حالت میں ان کی آواز لوٹ کر ادا ہوتی ہے۔" },
        { cat: "تفسیر و کتب", q: "عربی کی مشہور فقہی تفسیر «الجامع لأحکام القرآن» کے مصنف کون سے جلیل القدر امام ہیں؟", opts: ["امام ابو عبد اللہ محمد بن احمد القرطبی رحمۃ اللہ علیہ", "امام زمخشری", "امام شوکانی", "امام بیضاوی"], ans: 0, exp: "امام قرطبی رحمۃ اللہ علیہ (وفات 671ھ) کی تفسیرِ قرطبی قرآنی آیات سے احکامِ شرعیہ کے استنباط میں امہات التفاسیر میں شمار ہوتی ہے۔" },
        { cat: "روزہ و فدیہ", q: "شرعاً جو بوڑھا شخص («شیخِ فانی») بڑھاپے یا دائمی مرض کی وجہ سے روزہ رکھنے اور آئندہ قضا کی طاقت سے عاجز ہو تو اس پر ہر روزے کا کیا حکم ہے؟", opts: ["کچھ نہیں", "ایک روزے کے بدلے فدیہ (صدقۂ فطر کی مقدار = نصف صاع گندم یا قیمت)", "ساٹھ روزے", "غلام آزاد کرنا"], ans: 1, exp: "شیخِ فانی پر ہر روزے کے بدلے فدیہ (تقریباً 2 کلو گندم یا اس کی قیمت) دینا واجب ہے، مگر اگر صحت لوٹ آئے تو قضا لازم ہو گی۔" },
        { cat: "حج و عمرہ", q: "عمرہ ادا کرنے کے کل کتنے فرائض و واجبات ترتیب سے ہیں؟", opts: ["صرف طواف", "احرام، طوافِ کعبہ (فرض)، صفا مروہ کی سعی اور حلق/تقصیر (واجبات)", "وقوفِ عرفہ و رمی", "صرف سعی"], ans: 1, exp: "عمرہ میں میقات سے احرام باندھنا شرط ہے، بیت اللہ کے سات چکر طواف کرنا فرض ہے، جبکہ صفا و مروہ کے درمیان سعی اور سر منڈوانا (حلق) یا بال کٹوانا (قصر) واجب ہے۔" },
        { cat: "نماز و جماعت", q: "امام کے پیچھے مقتدی کو سورۂ فاتحہ یا قراءت پڑھنے کے بارے میں فقہِ حنفی کا کیا مؤقف ہے؟", opts: ["جہری نماز میں پڑھے", "سری و جہری دونوں نمازوں میں مقتدی قراءت نہ کرے بلکہ خاموش رہے", "صرف فجر میں پڑھے", "واجب ہے"], ans: 1, exp: "حدیثِ پاک «من کان لہ امام فقراءۃ الامام لہ قراءۃ» اور قرآنی حکمِ انصات کی بنا پر فقہِ حنفی میں مقتدی امام کے پیچھے قراءت نہیں کرتا۔" },
        { cat: "اکابرِ اہلسنت", q: "امامِ اہلسنت اعلیٰ حضرت امام احمد رضا خان رحمۃ اللہ علیہ کے عظیم فقہی مجموعۂ فتاویٰ کا نام کیا ہے؟", opts: ["فتاویٰ عالمگیری", "فتاویٰ رضویہ (30 جلدیں)", "رد المحتار", "فتاویٰ امجدیہ"], ans: 1, exp: "«فتاویٰ رضویہ» جدید ایڈیشن 30 ضخیم جلدوں پر مشتمل فقہِ حنفی و تحقیقِ اہلسنت کا دنیا کا عظیم ترین علمی شاہکار ہے۔" }
      ];

      const quizScoreBadge = document.getElementById("quizScoreBadge");
      const quizProgressFill = document.getElementById("quizProgressFill");
      const quizQuestionMeta = document.getElementById("quizQuestionMeta");
      const quizQuestionText = document.getElementById("quizQuestionText");
      const quizOptionsGrid = document.getElementById("quizOptionsGrid");
      const quizExplanationBox = document.getElementById("quizExplanationBox");
      const quizAskAiBtn = document.getElementById("quizAskAiBtn");
      const quizNextBtn = document.getElementById("quizNextBtn");
      const quizRestartBtn = document.getElementById("quizRestartBtn");

      let quizIdx = 0;
      let quizScore = 0;
      let quizAnswered = false;
      let quizBest = 0;
      try { quizBest = parseInt(localStorage.getItem(STORAGE_KEY_QUIZ) || "0", 10) || 0; } catch (_) {}

      function renderQuizQuestion() {
        if (!quizQuestionText || !quizOptionsGrid) return;
        const item = QUIZ_QUESTIONS[quizIdx];
        quizAnswered = false;
        if (quizScoreBadge) quizScoreBadge.textContent = "اسکور: " + quizScore + " / " + QUIZ_QUESTIONS.length + " · بہترین ریکارڈ: " + quizBest;
        if (quizProgressFill) quizProgressFill.style.width = Math.round(((quizIdx + 1) / QUIZ_QUESTIONS.length) * 100) + "%";
        if (quizQuestionMeta) quizQuestionMeta.textContent = "سوال " + (quizIdx + 1) + " از " + QUIZ_QUESTIONS.length + "  ·  موضوع: " + item.cat;
        quizQuestionText.textContent = item.q;
        if (quizExplanationBox) quizExplanationBox.style.display = "none";
        if (quizAskAiBtn) quizAskAiBtn.style.display = "none";
        if (quizNextBtn) quizNextBtn.style.display = "none";

        quizOptionsGrid.innerHTML = "";
        item.opts.forEach(function (optText, idx) {
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "quiz-opt-btn";
          btn.textContent = optText;
          btn.addEventListener("click", function () {
            if (quizAnswered) return;
            quizAnswered = true;
            const allBtns = quizOptionsGrid.querySelectorAll(".quiz-opt-btn");
            allBtns.forEach(function (b, bIdx) {
              b.disabled = true;
              if (bIdx === item.ans) b.classList.add("correct");
            });
            if (idx === item.ans) {
              quizScore += 1;
              if (quizScore > quizBest) {
                quizBest = quizScore;
                try { localStorage.setItem(STORAGE_KEY_QUIZ, String(quizBest)); } catch (_) {}
              }
            } else {
              btn.classList.add("wrong");
            }
            if (quizScoreBadge) quizScoreBadge.textContent = "اسکور: " + quizScore + " / " + QUIZ_QUESTIONS.length + " · بہترین ریکارڈ: " + quizBest;
            if (quizExplanationBox) {
              quizExplanationBox.style.display = "block";
              quizExplanationBox.innerHTML =
                "<strong>" + (idx === item.ans ? "✅ درست جواب!" : "❌ غلط جواب!") + "</strong> — " + escapeHtml(item.exp);
            }
            if (quizAskAiBtn) quizAskAiBtn.style.display = "inline-flex";
            if (quizNextBtn) {
              quizNextBtn.style.display = "inline-flex";
              quizNextBtn.textContent = quizIdx + 1 < QUIZ_QUESTIONS.length ? "اگلا سوال ←" : "مکمل نتیجہ دیکھیں";
            }
          });
          quizOptionsGrid.appendChild(btn);
        });
      }

      if (quizNextBtn) {
        quizNextBtn.addEventListener("click", function () {
          if (quizIdx + 1 < QUIZ_QUESTIONS.length) {
            quizIdx += 1;
            renderQuizQuestion();
          } else {
            showToast("کوئز مکمل! آپ کا کل اسکور: " + quizScore + " / " + QUIZ_QUESTIONS.length);
            quizIdx = 0;
            quizScore = 0;
            renderQuizQuestion();
          }
        });
      }
      if (quizRestartBtn) {
        quizRestartBtn.addEventListener("click", function () {
          quizIdx = 0;
          quizScore = 0;
          renderQuizQuestion();
          showToast("علمی کوئز از سرِ نو شروع ہو گیا");
        });
      }
      if (quizAskAiBtn) {
        quizAskAiBtn.addEventListener("click", function () {
          const item = QUIZ_QUESTIONS[quizIdx];
          switchTab("pageOpenChat");
          handleOpenQuestion("فقہِ حنفی اور دارالافتاء اہلسنت کی کتب کے مطابق اس سوال کی مکمل تفصیل و دلائل بیان فرمائیں: " + item.q);
        });
      }

      /* ==========================================================================
         PRO LIBRARIES: WORLD CLOCK, USHR/QAZA, SEERAH, TAJWEED, HAJJ, QURAN & TAFSIR (123+), HADITH (SIHAH SITTAH+), SPOTLIGHT
         ========================================================================== */
      const STORAGE_KEY_LIB_BOOKMARKS = "darul_ifta_lib_bookmarks_v1";
      let libBookmarks = safeGetJson(STORAGE_KEY_LIB_BOOKMARKS, []);
      if (!Array.isArray(libBookmarks)) libBookmarks = [];

      function persistLibBookmarks() {
        try { localStorage.setItem(STORAGE_KEY_LIB_BOOKMARKS, JSON.stringify(libBookmarks)); } catch (_) {}
        const qCountEl = document.getElementById("quranBookmarkCount");
        const hCountEl = document.getElementById("hadithBookmarkCount");
        if (qCountEl) qCountEl.textContent = String(libBookmarks.filter(function (b) { return b.kind === "quran"; }).length);
        if (hCountEl) hCountEl.textContent = String(libBookmarks.filter(function (b) { return b.kind === "hadith"; }).length);
        renderSavedLibBookmarks();
      }

      function toggleLibBookmark(entry) {
        const idx = libBookmarks.findIndex(function (b) { return b.uid === entry.uid; });
        if (idx !== -1) {
          libBookmarks.splice(idx, 1);
          persistLibBookmarks();
          showToast("لائبریری بک مارک سے حذف کر دیا گیا");
          return false;
        }
        libBookmarks.unshift(entry);
        if (libBookmarks.length > 200) libBookmarks = libBookmarks.slice(0, 200);
        persistLibBookmarks();
        showToast("لائبریری بک مارکس میں محفوظ کر لیا گیا");
        return true;
      }

      function isLibBookmarked(uid) {
        return libBookmarks.some(function (b) { return b.uid === uid; });
      }

      let androidHttpSeq = 0;
      const pendingAndroidHttpRequests = new Map();

      window.__onAndroidHttpResult = function (rawPayload) {
        try {
          const payload = typeof rawPayload === "string" ? JSON.parse(rawPayload) : rawPayload;
          const pending = pendingAndroidHttpRequests.get(payload.requestId);
          if (!pending) return;
          pendingAndroidHttpRequests.delete(payload.requestId);
          if (pending.timer) clearTimeout(pending.timer);
          if (payload.ok && payload.body) {
            try {
              pending.resolve(JSON.parse(payload.body));
            } catch (parseErr) {
              pending.reject(parseErr);
            }
          } else {
            pending.reject(new Error(payload.error || ("HTTP " + (payload.status || 0))));
          }
        } catch (_) {}
      };

      const ANDROID_HTTP_ALLOWLIST = new Set([
        "cdn.jsdelivr.net",
        "fastly.jsdelivr.net",
        "gcore.jsdelivr.net",
        "raw.githubusercontent.com",
        "api.alquran.cloud"
      ]);

      function fetchJsonTimeout(url, ms) {
        const timeoutMs = ms || 15000;
        const bridge = getAndroidBridge();
        let canUseNativeHttp = false;
        if (bridge && typeof bridge.fetchUrl === "function") {
          try {
            const parsedUrl = new URL(url);
            canUseNativeHttp = parsedUrl.protocol === "https:" && ANDROID_HTTP_ALLOWLIST.has(parsedUrl.hostname.toLowerCase());
          } catch (_) {}
        }

        if (canUseNativeHttp) {
          return new Promise(function (resolve, reject) {
            const reqId = "http_" + (++androidHttpSeq) + "_" + Date.now();
            const timer = setTimeout(function () {
              if (pendingAndroidHttpRequests.has(reqId)) {
                pendingAndroidHttpRequests.delete(reqId);
                reject(new Error("HTTP timeout"));
              }
            }, timeoutMs);
            pendingAndroidHttpRequests.set(reqId, { resolve: resolve, reject: reject, timer: timer });
            try {
              bridge.fetchUrl(reqId, url);
            } catch (err) {
              clearTimeout(timer);
              pendingAndroidHttpRequests.delete(reqId);
              reject(err);
            }
          });
        }

        const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
        const timer = controller ? setTimeout(function () { controller.abort(); }, timeoutMs) : null;
        return fetch(url, controller ? { signal: controller.signal } : {})
          .then(function (res) {
            if (timer) clearTimeout(timer);
            if (!res.ok) throw new Error("HTTP " + res.status);
            return res.json();
          })
          .catch(function (err) {
            if (timer) clearTimeout(timer);
            throw err;
          });
      }

      function fetchFromMirrorsJson(urls, ms) {
        let idx = 0;
        let lastErr = new Error("All mirrors failed");
        function tryNext() {
          if (idx >= urls.length) return Promise.reject(lastErr);
          const nextUrl = urls[idx++];
          return fetchJsonTimeout(nextUrl, ms).then(function (data) {
            if (data === null || data === undefined) {
              throw new Error("Empty JSON response");
            }
            return data;
          }).catch(function (err) {
            lastErr = err;
            return tryNext();
          });
        }
        return tryNext();
      }

      function fetchHadithApiJson(relPath, ms) {
        const clean = String(relPath || "").replace(/^\/+/, "");
        return fetchFromMirrorsJson([
          "https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/" + clean,
          "https://fastly.jsdelivr.net/gh/fawazahmed0/hadith-api@1/" + clean,
          "https://gcore.jsdelivr.net/gh/fawazahmed0/hadith-api@1/" + clean,
          "https://raw.githubusercontent.com/fawazahmed0/hadith-api/1/" + clean
        ], ms || 16000);
      }

      function fetchTafsirApiJson(relPath, ms) {
        const clean = String(relPath || "").replace(/^\/+/, "");
        return fetchFromMirrorsJson([
          "https://cdn.jsdelivr.net/gh/spa5k/tafsir_api@main/" + clean,
          "https://fastly.jsdelivr.net/gh/spa5k/tafsir_api@main/" + clean,
          "https://gcore.jsdelivr.net/gh/spa5k/tafsir_api@main/" + clean,
          "https://raw.githubusercontent.com/spa5k/tafsir_api/main/" + clean
        ], ms || 15000);
      }

      // 1. World Clocks (Haramain + 10 Islamic Centers)
      const WORLD_CLOCK_CITIES = [
        { name: "مکہ مکرمہ 🕋", tz: "Asia/Riyadh" },
        { name: "مدینہ منورہ 🕌", tz: "Asia/Riyadh" },
        { name: "کراچی، پاکستان", tz: "Asia/Karachi" },
        { name: "لاہور / اسلام آباد", tz: "Asia/Karachi" },
        { name: "دبئی، امارات", tz: "Asia/Dubai" },
        { name: "استنبول، ترکیہ", tz: "Europe/Istanbul" },
        { name: "قاہرہ، مصر", tz: "Africa/Cairo" },
        { name: "نئی دہلی، ہند", tz: "Asia/Kolkata" },
        { name: "لندن، برطانیہ", tz: "Europe/London" },
        { name: "ٹورنٹو / نیویارک", tz: "America/Toronto" }
      ];
      const worldClocksGrid = document.getElementById("worldClocksGrid");
      function renderWorldClocks(nowDate) {
        if (!worldClocksGrid) return;
        const d = nowDate || new Date();
        if (!worldClocksGrid.dataset.built) {
          worldClocksGrid.innerHTML = "";
          WORLD_CLOCK_CITIES.forEach(function (city, idx) {
            const card = document.createElement("div");
            card.className = "world-clock-card";
            card.innerHTML =
              '<div class="wc-city">' + escapeHtml(city.name) + '</div>' +
              '<div class="wc-time" id="wcTime_' + idx + '">--:--:--</div>';
            worldClocksGrid.appendChild(card);
          });
          worldClocksGrid.dataset.built = "1";
        }
        WORLD_CLOCK_CITIES.forEach(function (city, idx) {
          const el = document.getElementById("wcTime_" + idx);
          if (!el) return;
          try {
            el.textContent = new Intl.DateTimeFormat("en-US", {
              timeZone: city.tz,
              hour: "2-digit",
              minute: "2-digit",
              second: "2-digit",
              hour12: true
            }).format(d);
          } catch (_) {
            el.textContent = d.toTimeString().slice(0, 8);
          }
        });
      }

      // 2. Ushr, Qaza-e-Umri & Fidyah Calculators
      const ushrCropValue = document.getElementById("ushrCropValue");
      const ushrIrrigationType = document.getElementById("ushrIrrigationType");
      const ushrResultBox = document.getElementById("ushrResultBox");
      const askUshrFatwaBtn = document.getElementById("askUshrFatwaBtn");

      function updateUshrCalculator() {
        if (!ushrResultBox) return;
        const crop = Math.max(0, parseFloat(ushrCropValue && ushrCropValue.value) || 0);
        const rate = parseFloat(ushrIrrigationType && ushrIrrigationType.value) || 0.10;
        const payable = crop * rate;
        ushrResultBox.innerHTML =
          "<strong>واجب الادا " + (rate >= 0.09 ? "عشر (10%)" : "نصف عشر (5%)") + ":</strong> " +
          payable.toLocaleString("en-US", { maximumFractionDigits: 2 }) + "<br>" +
          "کل پیداوار: " + crop.toLocaleString("en-US") + " (فقہِ حنفی میں عشر فصل کٹتے ہی واجب ہوتا ہے؛ کھاد/ہل کے اخراجات منہا نہیں ہوتے)۔";
      }
      [ushrCropValue, ushrIrrigationType].forEach(function (el) {
        if (el) el.addEventListener("input", updateUshrCalculator);
        if (el) el.addEventListener("change", updateUshrCalculator);
      });
      if (askUshrFatwaBtn) {
        askUshrFatwaBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("فقہِ حنفی کے مطابق زمین کی پیداوار پر عشر (10%) اور نصف عشر (5%) کے تفصیلی احکام، مصارفِ عشر اور سبزی/باغات پر عشر کا شرعی حکم بیان فرمائیں۔");
        });
      }

      const qazaYearsInput = document.getElementById("qazaYearsInput");
      const fidyahWheatRate = document.getElementById("fidyahWheatRate");
      const fidyahMissedFasts = document.getElementById("fidyahMissedFasts");
      const qazaFidyahResultBox = document.getElementById("qazaFidyahResultBox");
      const askQazaFatwaBtn = document.getElementById("askQazaFatwaBtn");

      function updateQazaFidyahCalculator() {
        if (!qazaFidyahResultBox) return;
        const yrs = Math.max(0, parseFloat(qazaYearsInput && qazaYearsInput.value) || 0);
        const rate = Math.max(0, parseFloat(fidyahWheatRate && fidyahWheatRate.value) || 0);
        const fasts = Math.max(0, parseInt(fidyahMissedFasts && fidyahMissedFasts.value, 10) || 0);
        const totalDays = Math.round(yrs * 365);
        const totalWaqt = totalDays * 6; // 5 Farz + 1 Witr
        const perFastFidyah = 2.047 * rate; // Nisf Saa (~2.047 kg wheat Hanafi)
        const totalFidyah = perFastFidyah * fasts;
        qazaFidyahResultBox.innerHTML =
          "<strong>کل ایام:</strong> " + totalDays.toLocaleString("en-US") + " دن · <strong>کل قضا اوقات (5 فرض + وتر):</strong> " + totalWaqt.toLocaleString("en-US") + " نمازیں<br>" +
          "فجر (2 فرض)، ظہر (4)، عصر (4)، مغرب (3)، عشاء (4 فرض + 3 وتر) — ہر وقت کی " + totalDays.toLocaleString("en-US") + " نمازیں نیت سے ادا کریں۔<br>" +
          "<strong>فدیہ (1 روزہ / نماز):</strong> ~" + Math.round(perFastFidyah).toLocaleString("en-US") + " · <strong>" + fasts + " روزوں کا کل فدیہ:</strong> " + Math.round(totalFidyah).toLocaleString("en-US");
      }
      [qazaYearsInput, fidyahWheatRate, fidyahMissedFasts].forEach(function (el) {
        if (el) el.addEventListener("input", updateQazaFidyahCalculator);
      });
      if (askQazaFatwaBtn) {
        askQazaFatwaBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("قضائے عمری ادا کرنے کا مستند آسان شرعی طریقہ، نیت کے الفاظ اور روزہ/نماز کے فدیہ (شیخِ فانی یا وصیت) کے احکام بیان فرمائیں۔");
        });
      }

      // 3. Suite Panel 10: Seerah Timeline
      const SEERAH_EPOCHS = [
        { era: "12 ربیعُ الاوّل، عام الفیل (571ء)", title: "ولادتِ باسعادت و بچپنِ پاک ﷺ", desc: "مکہ مکرمہ میں حضرت آمنہ رضی اللہ عنہا کے گھر نورِ مجسم ﷺ کی ولادت، رضاعتِ حلیمہ سعدیہ ؓ اور شقِ صدر کا عظیم معجزہ۔" },
        { era: "عمرِ مبارک 8 تا 25 سال", title: "صادق و امین کا لقب، حلف الفضول و نکاحِ سیدہ خدیجہ ؓ", desc: "شام کا تجارتی سفر، حجرِ اسود کی تنصیب کا حکیمانہ فیصلہ اور ام المؤمنین سیدہ خدیجہ الکبریٰ رضی اللہ عنہا سے نکاح۔" },
        { era: "عمرِ مبارک 40 سال (رمضان 610ء)", title: "غارِ حرا میں پہلی وحی و اعلانِ نبوت ﷺ", desc: "حضرت جبریل امین علیہ السلام کی آمد، سورۂ علق کی ابتدائی آیات کا نزول اور مکہ میں دعوتِ توحید و رسالت کا آغاز۔" },
        { era: "نبوت کا پانچواں و دسواں سال", title: "ہجرتِ حبشہ، عام الحزن اور سفرِ طائف", desc: "سیدہ خدیجہ ؓ و ابو طالب کے وصال کے بعد طائف کا صبر آزما سفر اور اہلِ طائف کے لیے رحمتِ دو عالم ﷺ کی دعا۔" },
        { era: "27 رجب، نبوت کا 12 واں سال", title: "شبِ معراج و خمس صلوات کا تحفہ", desc: "مسجدِ حرام سے مسجدِ اقصیٰ تک اسراء، انبیاء علیہم السلام کی امامت اور آسمانوں سے امت کے لیے پانچ فرض نمازوں کا تحفہ۔" },
        { era: "1 ہجری (622ء)", title: "ہجرتِ مدینہ، مسجدِ قبا و مواخات", desc: "غارِ ثور میں حضرت ابوبکر صدیق ؓ کی رفاقت، مدینہ آمد پر طلع البدر علینا کا استقبال، مسجدِ نبوی کی تعمیر اور انصار و مہاجرین میں بھائی چارہ۔" },
        { era: "17 رمضان 2 ہجری", title: "غزوۂ بدر الکبریٰ (یومُ الفرقان)", desc: "313 جانثار صحابہ کے ساتھ حق و باطل کا فیصلہ کن معرکہ اور آسمانی فرشتوں کے ذریعے نصرتِ الٰہی کا نزول۔" },
        { era: "3 تا 5 ہجری", title: "غزوۂ احد و غزوۂ خندق (احزاب)", desc: "ایثارِ صحابہ، سید الشہداء حضرت حمزہ ؓ کی شہادت اور مدینہ کے گرد خندق کھود کر کفار کے متحدہ لشکر کی شکست۔" },
        { era: "6 ہجری (ذوالقعدہ)", title: "صلحِ حدیبیہ و بیعتِ رضوان", desc: "درخت کے نیچے صحابہ کی تاریخی بیعت اور حکمتِ نبوی سے ظاہری صلح مگر باطنی «فتحِ مبین» کا ظہور۔" },
        { era: "رمضان 8 ہجری", title: "فتحِ مکہ و عام معافی کا بے مثال اعلان", desc: "خانہ کعبہ کو 360 بتوں سے پاک کرنا اور جانی دشمنوں کو «لا تثريب عليكم اليوم» فرما کر معاف کر دینا۔" },
        { era: "9 ذوالحجہ 10 ہجری", title: "حجۃُ الوداع و خطبۂ عرفات", desc: "انسانی حقوق، مساوات، سود و جاہلیت کے خاتمے کا عالمی منشور اور تکمیلِ دین کی قرآنی بشارت کا نزول۔" },
        { era: "12 ربیعُ الاوّل 11 ہجری", title: "وصالِ ظاہری و روضۂ انور میں حیاتِ مبارکہ ﷺ", desc: "امت کے لیے نماز و قرآنِ کریم کی نصیحت، رفیقِ اعلیٰ کا انتخاب اور مسجدِ نبوی میں حجرۂ عائشہ ؓ میں تدفین۔" }
      ];
      const seerahTimelineBox = document.getElementById("seerahTimelineBox");
      if (seerahTimelineBox) {
        SEERAH_EPOCHS.forEach(function (ep) {
          const node = document.createElement("div");
          node.className = "seerah-node";
          node.innerHTML =
            '<span class="cat-pill">' + escapeHtml(ep.era) + '</span>' +
            '<div style="font-weight:700; color:var(--emerald-900); font-size:0.96rem; margin-top:4px;">' + escapeHtml(ep.title) + '</div>' +
            '<div style="font-size:0.86rem; color:var(--ink-700); line-height:1.8; margin:5px 0 9px;">' + escapeHtml(ep.desc) + '</div>' +
            '<button type="button" class="btn-doc-action">دارالافتاء AI سے تفصیلی بیان پوچھیں</button>';
          node.querySelector("button").addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion("سیرتِ طیبہ ﷺ کے اس عظیم باب («" + ep.title + " — " + ep.era + "») کی مستند کتبِ سیرت و صحیح احادیث کی روشنی میں تفصیل و علمی فوائد بیان فرمائیں۔");
          });
          seerahTimelineBox.appendChild(node);
        });
      }

      // 4. Suite Panel 11: Tajweed & Waqf Signs
      const TAJWEED_RULES_DATA = [
        { badge: "مخارج و صفات", title: "حروفِ حلقی (اظہار کا قاعدہ)", body: "ء، ہ، ع، ح، غ، خ — اگر نون ساکن یا تنوین کے بعد ان 6 حروف میں سے کوئی آئے تو غنہ کے بغیر واضح (اظہار) کر کے پڑھا جائے گا۔" },
        { badge: "ادغام کا قاعدہ", title: "حروفِ یَرْمَلُوْن (ی، ر، م، ل، و، ن)", body: "نون ساکن یا تنوین کے بعد «ی م و ن» آئیں تو غنہ کے ساتھ ملا کر پڑھیں، اور «ل ر» آئیں تو بغیر غنہ کے ادغام کریں۔" },
        { badge: "اقلاب و اخفاء", title: "اقلاب (ب) اور 15 حروفِ اخفاء", body: "نون ساکن/تنوین کے بعد «ب» آئے تو نون کو میم سے بدل کر غنہ سے پڑھتے ہیں (اقلاب)۔ بقیہ 15 حروف پر ناک میں ہلکا غنہ (اخفاء) ہوتا ہے۔" },
        { badge: "حروفِ قلقلہ", title: "قُطْبُ جَدٍّ (ق، ط، ب، ج، د)", body: "جب ان پانچ حروف پر جزم (سکون) ہو یا ان پر وقف کیا جائے تو مخرج میں جنبش و گونج کے ساتھ آواز لوٹا کر پڑھنا لازم ہے۔" },
        { badge: "تفخیم و ترقیق", title: "حروفِ مستعلیہ (خُصَّ ضَغْطٍ قِظْ)", body: "خ، ص، ض، غ، ط، ق، ظ — یہ 7 حروف ہر حال میں پُر (موٹے) پڑھے جاتے ہیں، جبکہ «ر» اور لفظِ اللہ کا لام زیر/زبر کے مطابق بدلتے ہیں۔" },
        { badge: "مدود", title: "مدِ متصل، منفصل اور مدِ لازم", body: "حروفِ مدہ (ا، و، ی) کے بعد اسی کلمے میں ہمزہ ہو تو متصل (4-5 حرکت)، اگلے کلمے میں ہو تو منفصل، اور سکونِ اصلی ہو تو مدِ لازم (6 حرکت) کھینچیں۔" },
        { badge: "علامتِ وقف (م)", title: "وقفِ لازم — ٹھیہرنا ضروری", body: "جہاں چھوٹا «م» لکھا ہو وہاں نہ رکنے سے معنی بدل جانے کا اندیشہ ہوتا ہے، لہٰذا یہاں سانس توڑ کر وقف کرنا ضروری ہے۔" },
        { badge: "علامتِ وقف (ط / ج)", title: "وقفِ مطلق (ط) و وقفِ جائز (ج)", body: "«ط» کا مطلب مضمون پورا ہو گیا یہاں رکنا بہتر ہے؛ «ج» پر رک بھی سکتے ہیں اور ملا کر پڑھنا بھی جائز ہے۔" },
        { badge: "علامتِ وقف (لا / ز / ص)", title: "ممنوع یا مجوز وقف (لا، ز، ص)", body: "آیت کے بیچ میں «لا» پر نہ رکیں (سوائے آیت نمبر کے نشان کے)۔ «ز» اور «ص» پر نہ رکنا اور ملا کر پڑھنا بہتر ہے۔" },
        { badge: "سکتہ (سکتہ ۜ)", title: "بغیر سانس توڑے ہلکا توقف", body: "قرآنِ پاک میں مخصوص مقامات (جیسے سورہ کہف کی پہلی آیت، سورہ یٰسٓ، سورہ قیامہ، سورہ مطففین) پر سانس توڑے بغیر ذرا سی آواز روکی جاتی ہے۔" }
      ];
      const tajweedRulesGrid = document.getElementById("tajweedRulesGrid");
      const askTajweedRulesBtn = document.getElementById("askTajweedRulesBtn");
      if (tajweedRulesGrid) {
        TAJWEED_RULES_DATA.forEach(function (r) {
          const box = document.createElement("div");
          box.className = "encyclo-item";
          box.style.cursor = "default";
          box.innerHTML =
            '<span class="cat-pill">' + escapeHtml(r.badge) + '</span>' +
            '<div style="font-weight:700; color:var(--emerald-900); margin:5px 0 4px;">' + escapeHtml(r.title) + '</div>' +
            '<div style="font-size:0.84rem; color:var(--ink-700); line-height:1.78;">' + escapeHtml(r.body) + '</div>';
          tajweedRulesGrid.appendChild(box);
        });
      }
      if (askTajweedRulesBtn) {
        askTajweedRulesBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("نماز میں قراءت کے دوران تجوید اور زبر زیر یا حرف کی غلطی (لحنِ جلی و لحنِ خفی) سے نماز فاسد ہونے یا نہ ہونے کے حنفی فقہی احکام بیان فرمائیں۔");
        });
      }

      // 5. Suite Panel 12: Hajj & Umrah Step-by-Step Guide
      const HAJJ_STEPS_DATA = [
        { step: "عمرہ 1", title: "غسل و احرام (میقات سے نیت و تلبیہ)", desc: "ناخن تراش کر، غسل و خوشبو کے بعد مرد دو بغیر سلی چادریں باندھیں اور عورتیں معمول کا باپردہ لباس پہنیں۔ نفل کے بعد عمرہ کی نیت و تلبیہ پڑھیں۔" },
        { step: "عمرہ 2", title: "طوافِ کعبہ (7 چکر حجرِ اسود سے)", desc: "اضطباع (دایاں کندھا کھلا) اور پہلے 3 چکروں میں رمل (اکڑ کر ذرا تیز چلنا — جب بھیڑ نہ ہو) کرتے ہوئے 7 چکر مکمل کریں، پھر مقامِ ابراہیم پر 2 رکعت واجب الطواف پڑھیں۔" },
        { step: "عمرہ 3", title: "زمزم شریف و سعی (صفا و مروہ)", desc: "خوب سیراب ہو کر آبِ زمزم پئیں، پھر صفا سے مروہ تک 7 چکر سعی کریں (سبز لائٹوں کے درمیان مرد ذرا تیز چلیں)۔ دعا و استغفار جاری رکھیں۔" },
        { step: "عمرہ 4", title: "حلق یا قصر (احرام سے حلال ہونا)", desc: "مرد پورا سر منڈوائیں (حلق زیادہ افضل ہے) یا تمام سر کے بال انگلی کے پورے برابر کٹوائیں؛ عورتیں چوٹی کے سرے سے پورے کے برابر بال کٹوا کر احرام کھول دیں۔" },
        { step: "حج — 8 ذوالحجہ", title: "یومُ الترویہ (احرامِ حج و روانگیِ منیٰ)", desc: "احرامِ حج باندھ کر تلبیہ پڑھتے ہوئے منیٰ تشریف لے جائیں اور ظہر، عصر، مغرب، عشاء اور 9 ذوالحجہ کی فجر منیٰ میں ادا کریں۔" },
        { step: "حج — 9 ذوالحجہ", title: "وقوفِ عرفات (حج کا رکنِ اعظم)", desc: "زوال کے بعد سے غروب تک عرفات میں تلبیہ، استغفار اور دل سے دعاؤں میں مشغول رہیں، پھر غروب کے بعد نمازِ مغرب پڑھے بغیر مزدلفہ روانہ ہوں۔" },
        { step: "حج — شبِ 10", title: "مزدلفہ میں مغرب عشاء جمع و کنکریاں", desc: "مزدلفہ پہنچ کر عشاء کے وقت مغرب و عشاء ایک اذان و ایک اقامت سے جمع کر کے پڑھیں، شب گزاری کریں اور رمی کے لیے چنے کے برابر کنکریاں چن لیں۔" },
        { step: "حج — 10 ذوالحجہ", title: "یومُ النحر: رمی، قربانی، حلق اور طوافِ زیارت", desc: "بڑے جمرہ (جمرۂ عقبہ) کو 7 کنکریاں ماریں، دمِ شکر (قربانی) کریں (تمتع/قران میں)، حلق کروائیں اور 10 تا 12 ذوالحجہ کے دوران فرض طوافِ زیارت ادا کریں۔" },
        { step: "حج — 11 و 12", title: "ایامِ تشریق میں تینوں جمرات کی رمی", desc: "زوال کے بعد جمرۂ اولیٰ، وسطیٰ اور عقبہ تینوں کو بالترتیب 7-7 کنکریاں ماریں؛ مکہ واپسی سے قبل طوافِ وداع (میقات سے باہر والوں پر واجب) ادا کریں۔" },
        { step: "حاضریِ مدینہ", title: "مسجدِ نبوی و روضۂ رسول ﷺ کے آداب", desc: "باوضو، درودِ پاک پڑھتے ہوئے انتہائی عاجزی و پست آواز سے مواجہہ شریف پر صلوٰۃ و سلام عرض کریں، ریاض الجنہ میں نفل ادا کریں اور بقیع و احد کی زیارت کریں۔" }
      ];
      const hajjStepsGrid = document.getElementById("hajjStepsGrid");
      const askHajjFatwaBtn = document.getElementById("askHajjFatwaBtn");
      const listenTalbiyahBtn = document.getElementById("listenTalbiyahBtn");
      const copyTalbiyahBtn = document.getElementById("copyTalbiyahBtn");
      const TALBIYAH_TEXT = "لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ، لَبَّيْكَ لَا شَرِيكَ لَكَ لَبَّيْكَ، إِنَّ الْحَمْدَ وَالنِّعْمَةَ لَكَ وَالْمُلْكَ، لَا شَرِيكَ لَكَ";

      if (listenTalbiyahBtn) {
        listenTalbiyahBtn.addEventListener("click", function () {
          toggleSpeakFatwa(TALBIYAH_TEXT, listenTalbiyahBtn);
        });
      }
      if (copyTalbiyahBtn) {
        copyTalbiyahBtn.addEventListener("click", function () { copyPlainText(TALBIYAH_TEXT); });
      }
      if (askHajjFatwaBtn) {
        askHajjFatwaBtn.addEventListener("click", function () {
          switchTab("pageOpenChat");
          handleOpenQuestion("فقہِ حنفی کے مطابق عمرہ اور حج (تمتع و افراد) کے فرائض، واجبات، احرام کی پابندیاں اور کفارے (دم) کے اہم احکام بیان فرمائیں۔");
        });
      }
      if (hajjStepsGrid) {
        HAJJ_STEPS_DATA.forEach(function (item) {
          const card = document.createElement("div");
          card.className = "encyclo-item";
          card.style.cursor = "default";
          card.innerHTML =
            '<span class="cat-pill">' + escapeHtml(item.step) + '</span>' +
            '<div style="font-weight:700; color:var(--emerald-900); margin:5px 0 4px;">' + escapeHtml(item.title) + '</div>' +
            '<div style="font-size:0.84rem; color:var(--ink-700); line-height:1.78;">' + escapeHtml(item.desc) + '</div>';
          hajjStepsGrid.appendChild(card);
        });
      }

      // 6. Suite Panel 13: Ahlesunnat Scholars, Official Portals & Saved Script Bookmarks
      const AHLESUNNAT_SCHOLARS = [
        { tag: "بانیِ فقہِ حنفی (80–150ھ)", name: "امامِ اعظم ابو حنیفہ نعمان بن ثابت رحمۃ اللہ علیہ", info: "تابعی بزرگ، فقہِ اسلامی کے اول مدوّن اور علمِ قیاس و استنباط کے عظیم امام، جن کے اصولوں پر امت کی اکثریت عمل پیرا ہے۔", url: "https://www.daruliftaahlesunnat.net" },
        { tag: "امیر المؤمنین فی الحدیث (194–256ھ)", name: "امام محمد بن اسماعیل البخاری رحمۃ اللہ علیہ", info: "صحیح البخاری کے مصنف؛ 16 سال کی شب و روز محنت، استخارہ اور غسل و دو رکعت نفل کے بعد ہر حدیث درج فرمائی۔", url: "https://www.dawateislami.net" },
        { tag: "مجددِ دین و ملت (1272–1340ھ)", name: "اعلیٰ حضرت امام احمد رضا خان فاضلِ بریلوی رحمۃ اللہ علیہ", info: "ترجمہ کنزُ الایمان، فتاویٰ رضویہ (30 جلدیں)، حدائقِ بخشش اور علومِ عقلیہ و نقلیہ میں ہزار سے زائد کتب کے مصنف۔", url: "https://www.dawateislami.net/quran/" },
        { tag: "خلیفۂ اعلیٰ حضرت", name: "صدرُ الشریعہ مفتی امجد علی اعظمی رحمۃ اللہ علیہ", info: "اردو زبان میں فقہِ حنفی کے مستند انسائیکلوپیڈیا «بہارِ شریعت» اور «فتاویٰ امجدیہ» کے مؤلفِ عظیم۔", url: "https://www.dawateislami.net/bookslibrary/" },
        { tag: "بانیِ دعوتِ اسلامی", name: "امیرِ اہلسنت علامہ محمد الیاس عطار قادری دامت برکاتہم العالیہ", info: "فیضانِ سنت، کفریہ کلمات کے بارے میں سوال جواب اور نیکی کی دعوت کی عالمی تحریک دعوتِ اسلامی کے بانی۔", url: "https://www.dawateislami.net" },
        { tag: "آفیشل دارالافتاء و تفاسیر", name: "مکتبۃ المدینہ، صراطُ الجنان و دارالافتاء اہلسنت پورٹل", info: "تفسیرِ صراطُ الجنان، خزائنُ العرفان، نورُ العرفان اور ہزاروں تحریری فتاویٰ براہِ راست آن لائن مطالعہ کے لیے آفیشل پورٹل۔", url: "https://www.daruliftaahlesunnat.net" }
      ];
      const scholarsLibraryGrid = document.getElementById("scholarsLibraryGrid");
      const savedLibBookmarksList = document.getElementById("savedLibBookmarksList");
      const clearLibBookmarksBtn = document.getElementById("clearLibBookmarksBtn");

      if (scholarsLibraryGrid) {
        AHLESUNNAT_SCHOLARS.forEach(function (sc) {
          const box = document.createElement("div");
          box.className = "encyclo-item";
          box.style.cursor = "default";
          box.innerHTML =
            '<span class="cat-pill">' + escapeHtml(sc.tag) + '</span>' +
            '<div style="font-weight:700; color:var(--emerald-900); margin:5px 0 4px;">' + escapeHtml(sc.name) + '</div>' +
            '<div style="font-size:0.84rem; color:var(--ink-700); line-height:1.78; margin-bottom:10px;">' + escapeHtml(sc.info) + '</div>' +
            '<div style="display:flex; gap:7px; flex-wrap:wrap;">' +
              '<a class="btn-doc-action" href="' + sc.url + '" target="_blank" rel="noopener noreferrer" style="text-decoration:none;">آفیشل ویب سائٹ کھولیں</a>' +
              '<button type="button" class="btn-doc-action sc-ask-ai">تفصیلی تعارف (AI)</button>' +
            '</div>';
          box.querySelector(".sc-ask-ai").addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion("اکابرِ اہلسنت میں «" + sc.name + "» کے حالاتِ زندگی، علمی و فقہی خدمات اور مشہور تصانیف بیان فرمائیں۔");
          });
          scholarsLibraryGrid.appendChild(box);
        });
      }

      function renderSavedLibBookmarks() {
        if (!savedLibBookmarksList) return;
        savedLibBookmarksList.innerHTML = "";
        if (libBookmarks.length === 0) {
          savedLibBookmarksList.innerHTML = '<div style="font-size:0.86rem; color:var(--ink-500); padding:10px;">ابھی کوئی قرآنی آیت یا حدیثِ مبارکہ بک مارک نہیں کی گئی۔ قرآن یا کتبِ احادیث ٹیب میں «بک مارک» بٹن دبائیں۔</div>';
          return;
        }
        libBookmarks.forEach(function (bk) {
          const card = document.createElement("div");
          card.className = "live-hadith-card";
          card.innerHTML =
            '<div class="ayah-top-meta">' +
              '<span class="ayah-num-badge">' + escapeHtml(bk.title) + '</span>' +
              '<span class="cat-pill">' + (bk.kind === "quran" ? "قرآنِ کریم" : "حدیثِ پاک") + '</span>' +
            '</div>' +
            (bk.ar ? '<div class="ayah-ar-text" style="font-size:1.32rem;">' + escapeHtml(bk.ar) + '</div>' : '') +
            (bk.tr ? '<div class="ayah-tr-text">' + escapeHtml(bk.tr) + '</div>' : '') +
            '<div class="bookmark-actions">' +
              '<button type="button" class="btn-doc-action bk-listen">سنیں</button>' +
              '<button type="button" class="btn-doc-action bk-copy">کاپی</button>' +
              '<button type="button" class="btn-mini-del bk-del">حذف</button>' +
            '</div>';
          card.querySelector(".bk-listen").addEventListener("click", function (ev) {
            toggleSpeakFatwa((bk.ar || "") + "\n" + (bk.tr || ""), ev.currentTarget);
          });
          card.querySelector(".bk-copy").addEventListener("click", function () {
            copyPlainText(bk.title + "\n" + (bk.ar || "") + "\n" + (bk.tr || ""));
          });
          card.querySelector(".bk-del").addEventListener("click", function () {
            toggleLibBookmark(bk);
          });
          savedLibBookmarksList.appendChild(card);
        });
      }
      if (clearLibBookmarksBtn) {
        clearLibBookmarksBtn.addEventListener("click", function () {
          libBookmarks = [];
          persistLibBookmarks();
          showToast("تمام محفوظ آیات و احادیث صاف کر دی گئیں");
        });
      }

      // 7. LIVE QURAN-E-MAJEED & ALL 123 MUFASSIREEN TAFASIR READER
      const quranSurahSelect = document.getElementById("quranSurahSelect");
      const quranTranslationSelect = document.getElementById("quranTranslationSelect");
      const quranTafsirSelect = document.getElementById("quranTafsirSelect");
      const quranTafsirDynamicGroup = document.getElementById("quranTafsirDynamicGroup");
      const quranReciterSelect = document.getElementById("quranReciterSelect");
      const quranAyahSearchInput = document.getElementById("quranAyahSearchInput");
      const quranAyahJumpInput = document.getElementById("quranAyahJumpInput");
      const quranAyahJumpBtn = document.getElementById("quranAyahJumpBtn");
      const quranAskSurahAiBtn = document.getElementById("quranAskSurahAiBtn");
      const quranSurahHeaderBadge = document.getElementById("quranSurahHeaderBadge");
      const quranAudioStatusLabel = document.getElementById("quranAudioStatusLabel");
      const quranPlayAllBtn = document.getElementById("quranPlayAllBtn");
      const quranStopAudioBtn = document.getElementById("quranStopAudioBtn");
      const quranShowBookmarksOnlyBtn = document.getElementById("quranShowBookmarksOnlyBtn");
      const quranAyahFeed = document.getElementById("quranAyahFeed");

      const quranState = {
        catalogLoaded: false,
        surahs: [],
        tafsirCatalog: [],
        currentSurah: 1,
        loadedData: null,
        bookmarksOnly: false,
        playingIdx: -1,
        continuous: false,
        audioEl: new Audio()
      };

      const QURAN_CURATED_TAFSIR_SLUGS = new Set([
        "ur-tafseer-ibn-e-kaseer", "ur-tafsir-bayan-ul-quran",
        "ar-tafsir-ibn-kathir", "ar-tafseer-al-qurtubi", "ar-tafsir-al-tabari",
        "ar-tafsir-al-baghawi", "ar-tafseer-al-saddi", "ar-tafsir-al-wasit",
        "ar-tafseer-tanwir-al-miqbas", "ar-tafsir-muyassar",
        "en-tafisr-ibn-kathir", "en-al-jalalayn"
      ]);

      function stopQuranAudio() {
        quranState.continuous = false;
        quranState.playingIdx = -1;
        try { quranState.audioEl.pause(); quranState.audioEl.currentTime = 0; } catch (_) {}
        if (quranAudioStatusLabel) quranAudioStatusLabel.textContent = "تلاوت روک دی گئی — کسی بھی آیت یا مکمل سورت پر کلک کریں";
        if (quranAyahFeed) {
          quranAyahFeed.querySelectorAll(".ayah-card.playing-ayah").forEach(function (el) {
            el.classList.remove("playing-ayah");
          });
        }
      }

      function playQuranAyahAtIndex(idx) {
        if (!quranState.loadedData || !quranState.loadedData.audioAyahs[idx]) {
          stopQuranAudio();
          return;
        }
        const audioUrl = quranState.loadedData.audioAyahs[idx].audio;
        if (!audioUrl) {
          showToast("اس آیت کی آڈیو دستیاب نہیں");
          stopQuranAudio();
          return;
        }
        quranState.playingIdx = idx;
        if (quranAyahFeed) {
          quranAyahFeed.querySelectorAll(".ayah-card.playing-ayah").forEach(function (el) {
            el.classList.remove("playing-ayah");
          });
          const card = document.getElementById("ayahCard_" + (idx + 1));
          if (card) {
            card.classList.add("playing-ayah");
            card.scrollIntoView({ behavior: "smooth", block: "nearest" });
          }
        }
        if (quranAudioStatusLabel) {
          quranAudioStatusLabel.textContent = "تلاوت جاری: سورۃ " + quranState.loadedData.surahName + " · آیت " + (idx + 1);
        }
        quranState.audioEl.src = audioUrl;
        quranState.audioEl.play().catch(function () {
          showToast("آڈیو چلانے کے لیے براؤزر اجازت درکار ہے");
        });
      }

      quranState.audioEl.addEventListener("ended", function () {
        if (quranState.continuous && quranState.loadedData && quranState.playingIdx + 1 < quranState.loadedData.audioAyahs.length) {
          playQuranAyahAtIndex(quranState.playingIdx + 1);
        } else {
          stopQuranAudio();
        }
      });

      function ensureQuranCatalogLoaded() {
        if (quranState.catalogLoaded) return;
        quranState.catalogLoaded = true;

        if (quranAyahFeed) {
          quranAyahFeed.innerHTML = '<div class="suite-card" style="text-align:center;">مستند قرآنی سورتیں و 123 تفاسیر کا اشاریہ لوڈ ہو رہا ہے...</div>';
        }

        fetchJsonTimeout("https://api.alquran.cloud/v1/surah", 15000)
          .then(function (json) {
            if (json && Array.isArray(json.data) && quranSurahSelect) {
              quranState.surahs = json.data;
              quranSurahSelect.innerHTML = "";
              json.data.forEach(function (s) {
                const opt = document.createElement("option");
                opt.value = String(s.number);
                opt.textContent = s.number + ". " + s.name + " (" + s.englishName + " · " + s.numberOfAyahs + " آیات)";
                quranSurahSelect.appendChild(opt);
              });
              quranSurahSelect.value = String(quranState.currentSurah);
            }
          })
          .catch(function () {});

        fetchTafsirApiJson("tafsir/editions.json", 16000)
          .then(function (list) {
            if (Array.isArray(list) && quranTafsirDynamicGroup) {
              quranState.tafsirCatalog = list;
              quranTafsirDynamicGroup.innerHTML = "";
              list.forEach(function (ed) {
                if (!ed || !ed.slug || QURAN_CURATED_TAFSIR_SLUGS.has(ed.slug)) return;
                const opt = document.createElement("option");
                opt.value = ed.slug;
                opt.textContent = (ed.name || ed.slug) + " — " + (ed.author_name || ed.language_name || "");
                quranTafsirDynamicGroup.appendChild(opt);
              });
            }
          })
          .catch(function () {});

        loadCurrentSurah();
      }

      function fetchAyahTafsir(slug, surahNo, ayahNo, drawerEl) {
        drawerEl.classList.add("open");
        const isLtr = /^(en|ru|bn|tr|id|fr|es)-/i.test(slug);
        drawerEl.classList.toggle("ltr-dir", isLtr);
        drawerEl.classList.toggle("ar-dir", /^ar-/i.test(slug));
        drawerEl.innerHTML = "مستند تفسیر لوڈ ہو رہی ہے (" + escapeHtml(slug) + ")...";

        const singleRel = "tafsir/" + encodeURIComponent(slug) + "/" + surahNo + "/" + ayahNo + ".json";
        const surahRel = "tafsir/" + encodeURIComponent(slug) + "/" + surahNo + ".json";

        fetchTafsirApiJson(singleRel, 12000)
          .catch(function () { return fetchTafsirApiJson(surahRel, 15000); })
          .then(function (data) {
            let text = "";
            if (data && typeof data.text === "string") {
              text = data.text;
            } else if (data && Array.isArray(data.ayahs)) {
              const found = data.ayahs.find(function (a) { return Number(a.ayah) === Number(ayahNo); });
              if (found && found.text) text = found.text;
            } else if (Array.isArray(data)) {
              const foundArr = data.find(function (a) { return Number(a.ayah) === Number(ayahNo); });
              if (foundArr && foundArr.text) text = foundArr.text;
            }
            if (!text || !text.trim()) {
              drawerEl.innerHTML = "اس آیت کے لیے منتخب مفسر کی عبارت دستیاب نہیں؛ دوسرا مفسر منتخب فرمائیں یا «تفاسیرِ اہلسنت (AI)» استعمال کریں۔";
              return;
            }
            const labelEl = quranTafsirSelect && quranTafsirSelect.options[quranTafsirSelect.selectedIndex]
              ? quranTafsirSelect.options[quranTafsirSelect.selectedIndex].textContent
              : slug;
            drawerEl.innerHTML =
              '<div style="font-weight:700; color:var(--emerald-900); margin-bottom:6px; border-bottom:1px solid rgba(197,150,51,0.35); padding-bottom:4px;">' +
              escapeHtml(labelEl) + " — آیت " + ayahNo +
              "</div>" +
              '<div style="white-space:pre-wrap;">' + escapeHtml(text.trim()) + "</div>";
          })
          .catch(function () {
            drawerEl.innerHTML = "انٹرنیٹ یا تفسیر سرور سے رابطے میں تاخیر ہوئی؛ دوبارہ کوشش کریں یا اوپر سے دوسرا مفسر منتخب کریں۔";
          });
      }

      function renderLoadedSurah() {
        if (!quranAyahFeed || !quranState.loadedData) return;
        const d = quranState.loadedData;
        const query = (quranAyahSearchInput ? quranAyahSearchInput.value : "").trim().toLowerCase();
        if (quranSurahHeaderBadge) {
          quranSurahHeaderBadge.textContent = d.surahName + " · " + d.arAyahs.length + " آیات (" + d.trLabel + ")";
        }

        quranAyahFeed.innerHTML = "";
        let renderedCount = 0;

        d.arAyahs.forEach(function (arItem, idx) {
          const ayahNum = arItem.numberInSurah;
          const trItem = d.trAyahs[idx] || { text: "" };
          const uid = "q_" + d.surahNum + "_" + ayahNum;

          if (quranState.bookmarksOnly && !isLibBookmarked(uid)) return;
          if (query) {
            const hay = (String(ayahNum) + " " + arItem.text + " " + (trItem.text || "")).toLowerCase();
            if (hay.indexOf(query) === -1) return;
          }

          renderedCount += 1;
          const card = document.createElement("article");
          card.className = "ayah-card" + (quranState.playingIdx === idx ? " playing-ayah" : "");
          card.id = "ayahCard_" + ayahNum;

          const topMeta = document.createElement("div");
          topMeta.className = "ayah-top-meta";
          topMeta.innerHTML =
            '<span class="ayah-num-badge">' + d.surahNum + ":" + ayahNum + (arItem.sajda ? " · ۩ سجدہ" : "") + "</span>" +
            '<span style="font-size:0.78rem; color:var(--ink-500);">جز: ' + escapeHtml(String(arItem.juz || "")) + " · رکوع: " + escapeHtml(String(arItem.ruku || "")) + "</span>";

          const arDiv = document.createElement("div");
          arDiv.className = "ayah-ar-text";
          arDiv.textContent = arItem.text;

          const trDiv = document.createElement("div");
          trDiv.className = "ayah-tr-text";
          if (d.trSlug === "en.sahih") {
            trDiv.style.direction = "ltr";
            trDiv.style.textAlign = "left";
            trDiv.style.fontFamily = "var(--font-en)";
          }
          trDiv.textContent = trItem.text || "";

          const drawer = document.createElement("div");
          drawer.className = "tafsir-drawer";

          const actions = document.createElement("div");
          actions.className = "bookmark-actions";

          const playBtn = document.createElement("button");
          playBtn.type = "button";
          playBtn.className = "btn-doc-action";
          playBtn.textContent = "▶ تلاوت سنیں";
          playBtn.addEventListener("click", function () {
            quranState.continuous = false;
            playQuranAyahAtIndex(idx);
          });

          const tafsirBtn = document.createElement("button");
          tafsirBtn.type = "button";
          tafsirBtn.className = "btn-doc-action";
          tafsirBtn.textContent = "📖 تفسیر پڑھیں (Mufassir)";
          tafsirBtn.addEventListener("click", function () {
            if (drawer.classList.contains("open")) {
              drawer.classList.remove("open");
              return;
            }
            const slug = (quranTafsirSelect && quranTafsirSelect.value) || "ur-tafseer-ibn-e-kaseer";
            fetchAyahTafsir(slug, d.surahNum, ayahNum, drawer);
          });

          const aiBtn = document.createElement("button");
          aiBtn.type = "button";
          aiBtn.className = "btn-doc-action";
          aiBtn.textContent = "تفاسیرِ اہلسنت (AI شرح)";
          aiBtn.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion(
              "قرآنِ مجید کی سورت " + d.surahName + " آیت نمبر " + ayahNum + ":\n" +
              arItem.text + "\n(" + (trItem.text || "") + ")\n" +
              "براہِ کرم مستند تفاسیرِ اہلسنت (تفسیر خزائن العرفان، صراط الجنان، نور العرفان، تفسیر روح البیان، ابنِ کثیر و قرطبی) کی روشنی میں اس آیت کا شانِ نزول، تفسیر اور فقہی و اصلاحی نکات بیان فرمائیں۔"
            );
          });

          const copyBtn = document.createElement("button");
          copyBtn.type = "button";
          copyBtn.className = "btn-doc-action";
          copyBtn.textContent = "کاپی";
          copyBtn.addEventListener("click", function () {
            copyPlainText(d.surahName + " (" + d.surahNum + ":" + ayahNum + ")\n" + arItem.text + "\n" + (trItem.text || ""));
          });

          const bkBtn = document.createElement("button");
          bkBtn.type = "button";
          bkBtn.className = "btn-doc-action" + (isLibBookmarked(uid) ? " active" : "");
          bkBtn.textContent = isLibBookmarked(uid) ? "محفوظ ✓" : "بک مارک";
          bkBtn.addEventListener("click", function () {
            const added = toggleLibBookmark({
              uid: uid,
              kind: "quran",
              title: d.surahName + " (" + d.surahNum + ":" + ayahNum + ")",
              ar: arItem.text,
              tr: trItem.text || ""
            });
            bkBtn.classList.toggle("active", added);
            bkBtn.textContent = added ? "محفوظ ✓" : "بک مارک";
            if (quranState.bookmarksOnly && !added) renderLoadedSurah();
          });

          actions.appendChild(playBtn);
          actions.appendChild(tafsirBtn);
          actions.appendChild(aiBtn);
          actions.appendChild(copyBtn);
          actions.appendChild(bkBtn);

          card.appendChild(topMeta);
          card.appendChild(arDiv);
          card.appendChild(trDiv);
          card.appendChild(actions);
          card.appendChild(drawer);
          quranAyahFeed.appendChild(card);
        });

        if (renderedCount === 0) {
          quranAyahFeed.innerHTML = '<div class="suite-card" style="text-align:center;">موجودہ تلاش یا بک مارکس فلٹر کے مطابق کوئی آیت نہیں ملی۔</div>';
        }
      }

      function loadCurrentSurah() {
        const sNum = parseInt((quranSurahSelect && quranSurahSelect.value) || String(quranState.currentSurah), 10) || 1;
        const trSlug = (quranTranslationSelect && quranTranslationSelect.value) || "ur.kanzuliman";
        const reciterSlug = (quranReciterSelect && quranReciterSelect.value) || "ar.alafasy";
        const trLabel = quranTranslationSelect && quranTranslationSelect.options[quranTranslationSelect.selectedIndex]
          ? quranTranslationSelect.options[quranTranslationSelect.selectedIndex].textContent
          : trSlug;

        quranState.currentSurah = sNum;
        stopQuranAudio();
        if (quranAyahFeed) {
          quranAyahFeed.innerHTML = '<div class="suite-card" style="text-align:center;">سورت نمبر ' + sNum + ' مع آیات، ترجمہ و آڈیو تلاوت لوڈ ہو رہی ہے...</div>';
        }

        const url = "https://api.alquran.cloud/v1/surah/" + sNum + "/editions/quran-uthmani," + encodeURIComponent(trSlug) + "," + encodeURIComponent(reciterSlug);
        fetchJsonTimeout(url, 18000)
          .then(function (json) {
            if (!json || !Array.isArray(json.data) || json.data.length < 2) throw new Error("Invalid Surah response");
            const arEd = json.data[0];
            const trEd = json.data[1];
            const auEd = json.data[2] || { ayahs: [] };
            quranState.loadedData = {
              surahNum: sNum,
              surahName: arEd.name || ("سورت " + sNum),
              trSlug: trSlug,
              trLabel: trLabel,
              arAyahs: arEd.ayahs || [],
              trAyahs: trEd.ayahs || [],
              audioAyahs: auEd.ayahs || []
            };
            renderLoadedSurah();
          })
          .catch(function () {
            if (quranAyahFeed) {
              quranAyahFeed.innerHTML =
                '<div class="suite-card" style="text-align:center;">' +
                '<div style="color:var(--danger-ink); margin-bottom:10px;">سورت لوڈ کرنے میں عارضی نیٹ ورک خرابی پیش آئی۔ انٹرنیٹ چیک کر کے دوبارہ کوشش کریں۔</div>' +
                '<button type="button" class="btn-submit-inquiry" id="retryLoadSurahBtn" style="min-height:40px; padding:0 18px;">دوبارہ لوڈ کریں (Retry)</button>' +
                "</div>";
              const rBtn = document.getElementById("retryLoadSurahBtn");
              if (rBtn) rBtn.addEventListener("click", loadCurrentSurah);
            }
          });
      }

      if (quranSurahSelect) quranSurahSelect.addEventListener("change", loadCurrentSurah);
      if (quranTranslationSelect) quranTranslationSelect.addEventListener("change", loadCurrentSurah);
      if (quranReciterSelect) quranReciterSelect.addEventListener("change", loadCurrentSurah);
      if (quranAyahSearchInput) quranAyahSearchInput.addEventListener("input", renderLoadedSurah);
      if (quranPlayAllBtn) {
        quranPlayAllBtn.addEventListener("click", function () {
          if (!quranState.loadedData || !quranState.loadedData.audioAyahs.length) return;
          quranState.continuous = true;
          playQuranAyahAtIndex(quranState.playingIdx >= 0 ? quranState.playingIdx : 0);
        });
      }
      if (quranStopAudioBtn) quranStopAudioBtn.addEventListener("click", stopQuranAudio);
      if (quranShowBookmarksOnlyBtn) {
        quranShowBookmarksOnlyBtn.addEventListener("click", function () {
          quranState.bookmarksOnly = !quranState.bookmarksOnly;
          quranShowBookmarksOnlyBtn.classList.toggle("gold", quranState.bookmarksOnly);
          renderLoadedSurah();
        });
      }
      if (quranAyahJumpBtn) {
        quranAyahJumpBtn.addEventListener("click", function () {
          const num = parseInt((quranAyahJumpInput && quranAyahJumpInput.value) || "0", 10);
          const el = document.getElementById("ayahCard_" + num);
          if (el) {
            el.scrollIntoView({ behavior: "smooth", block: "center" });
            el.classList.add("playing-ayah");
            setTimeout(function () { if (quranState.playingIdx !== num - 1) el.classList.remove("playing-ayah"); }, 2200);
          } else {
            showToast("اس سورت میں آیت نمبر " + num + " موجود نہیں");
          }
        });
      }
      if (quranAskSurahAiBtn) {
        quranAskSurahAiBtn.addEventListener("click", function () {
          const sName = quranState.loadedData ? quranState.loadedData.surahName : ("سورت " + quranState.currentSurah);
          switchTab("pageOpenChat");
          handleOpenQuestion("قرآنِ مجید کی " + sName + " کا مستند تفاسیرِ اہلسنت (صراط الجنان، خزائن العرفان، نور العرفان، ابنِ کثیر) کی روشنی میں جامع تعارف، مرکزی مضامین اور اہم شرعی احکام تحریر فرمائیں۔");
        });
      }

      // 8. LIVE AUTHENTIC HADITH COLLECTIONS ENGINE (fawazahmed0/hadith-api@1)
      const HADITH_BOOKS_META = [
        { key: "bukhari", ur: "صحیح البخاری", sub: "Sahih al-Bukhari · اصح الکتب" },
        { key: "muslim", ur: "صحیح مسلم", sub: "Sahih Muslim · صحاحِ ستہ" },
        { key: "abudawud", ur: "سنن ابی داؤد", sub: "Sunan Abi Dawood · فقہی احادیث" },
        { key: "tirmidhi", ur: "جامع الترمذی", sub: "Jami at-Tirmidhi · مذاہبِ فقہ" },
        { key: "nasai", ur: "سنن النسائی", sub: "Sunan an-Nasa'i · صحاحِ ستہ" },
        { key: "ibnmajah", ur: "سنن ابن ماجہ", sub: "Sunan Ibn Majah · صحاحِ ستہ" },
        { key: "malik", ur: "مؤطا امام مالک", sub: "Muwatta Imam Malik · 1800+ احادیث" },
        { key: "nawawi", ur: "اربعینِ نووی", sub: "40 Hadith al-Nawawi" },
        { key: "qudsi", ur: "احادیثِ قدسیہ", sub: "40 Hadith Qudsi" },
        { key: "dehlawi", ur: "اربعین شاہ ولی اللہ ؒ", sub: "40 Hadith Dehlawi" }
      ];

      const hadithBookShelf = document.getElementById("hadithBookShelf");
      const hadithEditionMetaBadge = document.getElementById("hadithEditionMetaBadge");
      const hadithLangModeSelect = document.getElementById("hadithLangModeSelect");
      const hadithExactNumInput = document.getElementById("hadithExactNumInput");
      const hadithFetchNumBtn = document.getElementById("hadithFetchNumBtn");
      const hadithChapterFilterInput = document.getElementById("hadithChapterFilterInput");
      const hadithAbwabSearchInput = document.getElementById("hadithAbwabSearchInput");
      const hadithChaptersList = document.getElementById("hadithChaptersList");
      const hadithCurrentChapterTitle = document.getElementById("hadithCurrentChapterTitle");
      const hadithLoadedCountBadge = document.getElementById("hadithLoadedCountBadge");
      const hadithShowBookmarksBtn = document.getElementById("hadithShowBookmarksBtn");
      const liveHadithFeed = document.getElementById("liveHadithFeed");

      const hadithState = {
        catalogLoaded: false,
        editions: null,
        info: null,
        books: HADITH_BOOKS_META.slice(),
        bookSections: {},
        fullEditionCache: {},
        activeBook: "bukhari",
        activeSection: "1",
        activeSectionTitle: "",
        visibleLimit: 100,
        lastLoadError: "",
        loadSeq: 0,
        bookmarksOnly: false,
        mergedHadiths: []
      };

      const SINGLE_FILE_HADITH_BOOKS = new Set(["nawawi", "qudsi", "dehlawi"]);

      function extractMetadataSections(obj) {
        if (!obj || typeof obj !== "object") return null;
        const meta = obj.metadata && typeof obj.metadata === "object" ? obj.metadata : obj;
        const rawSec = meta.sections || meta.section || obj.sections || obj.section || null;
        const rawDetail = meta.section_detail || meta.section_details || obj.section_detail || obj.section_details || null;
        if (!rawSec || typeof rawSec !== "object") return null;

        const cleanSections = {};
        const allKeys = Object.keys(rawSec);
        allKeys.forEach(function (k) {
          const val = rawSec[k];
          if (k !== "0" && val !== null && val !== undefined && String(val).trim() !== "") {
            cleanSections[String(k)] = String(val).trim();
          }
        });
        if (Object.keys(cleanSections).length === 0 && rawSec["0"] && String(rawSec["0"]).trim() !== "") {
          cleanSections["0"] = String(rawSec["0"]).trim();
        }
        if (Object.keys(cleanSections).length === 0) return null;
        return {
          sections: cleanSections,
          sectionDetail: rawDetail && typeof rawDetail === "object" ? rawDetail : null
        };
      }

      function absorbBookMetadata(bookKey, obj) {
        const extracted = extractMetadataSections(obj);
        if (!extracted) return false;
        const existing = hadithState.bookSections[bookKey];
        if (!existing || Object.keys(extracted.sections).length >= Object.keys(existing.sections).length) {
          hadithState.bookSections[bookKey] = extracted;
          if (hadithState.activeBook === bookKey) {
            renderHadithChaptersSidebar();
          }
          return true;
        }
        return false;
      }

      function getBookSectionsEntry(bookKey) {
        if (hadithState.bookSections[bookKey]) return hadithState.bookSections[bookKey];
        if (hadithState.info && hadithState.info[bookKey]) {
          const extracted = extractMetadataSections(hadithState.info[bookKey]);
          if (extracted) {
            hadithState.bookSections[bookKey] = extracted;
            return extracted;
          }
        }
        return null;
      }

      function sliceHadithsForSection(res, secKey) {
        if (!res || !Array.isArray(res.hadiths)) return [];
        const list = res.hadiths;
        const meta = extractMetadataSections(res);
        const detail = meta && meta.sectionDetail ? meta.sectionDetail[String(secKey)] : null;
        if (detail && detail.hadithnumber_first != null && detail.hadithnumber_last != null) {
          const first = Number(detail.hadithnumber_first);
          const last = Number(detail.hadithnumber_last);
          const sliced = list.filter(function (h) {
            const n = Number(h.hadithnumber);
            return n >= first && n <= last;
          });
          if (sliced.length > 0) return sliced;
        }
        const byRef = list.filter(function (h) {
          return h.reference && String(h.reference.book) === String(secKey);
        });
        if (byRef.length > 0) return byRef;
        return list;
      }

      function getAvailableBookEditions(bookKey) {
        const res = { ara: null, urd: null, eng: null };
        if (hadithState.editions && hadithState.editions[bookKey] && Array.isArray(hadithState.editions[bookKey].collection)) {
          hadithState.editions[bookKey].collection.forEach(function (c) {
            if (!res.ara && (c.language === "Arabic" || (c.name && c.name.indexOf("ara-") === 0))) res.ara = c.name;
            if (!res.urd && (c.language === "Urdu" || (c.name && c.name.indexOf("urd-") === 0))) res.urd = c.name;
            if (!res.eng && (c.language === "English" || (c.name && c.name.indexOf("eng-") === 0))) res.eng = c.name;
          });
        } else {
          res.ara = "ara-" + bookKey;
          if (["bukhari", "muslim", "abudawud", "tirmidhi", "nasai", "ibnmajah"].indexOf(bookKey) !== -1) {
            res.urd = "urd-" + bookKey;
          }
          res.eng = "eng-" + bookKey;
        }
        return res;
      }

      function fetchBookEditionFull(editionName) {
        if (hadithState.fullEditionCache[editionName]) {
          return Promise.resolve(hadithState.fullEditionCache[editionName]);
        }
        return fetchHadithApiJson("editions/" + editionName + ".min.json", 22000)
          .catch(function () {
            return fetchHadithApiJson("editions/" + editionName + ".json", 22000);
          })
          .then(function (data) {
            if (data && Array.isArray(data.hadiths)) {
              hadithState.fullEditionCache[editionName] = data;
            }
            return data;
          });
      }

      function fetchEditionSectionOrFull(bookKey, editionName, secKey) {
        if (!editionName) return Promise.resolve(null);
        if (SINGLE_FILE_HADITH_BOOKS.has(bookKey) || hadithState.fullEditionCache[editionName]) {
          return fetchBookEditionFull(editionName).then(function (fullRes) {
            if (!fullRes) return null;
            return {
              metadata: fullRes.metadata || null,
              hadiths: SINGLE_FILE_HADITH_BOOKS.has(bookKey) ? (fullRes.hadiths || []) : sliceHadithsForSection(fullRes, secKey)
            };
          }).catch(function () { return null; });
        }

        return fetchHadithApiJson("editions/" + editionName + "/sections/" + secKey + ".min.json", 15000)
          .catch(function () {
            return fetchHadithApiJson("editions/" + editionName + "/sections/" + secKey + ".json", 15000);
          })
          .catch(function () {
            return fetchBookEditionFull(editionName).then(function (fullRes) {
              if (!fullRes) return null;
              return {
                metadata: fullRes.metadata || null,
                hadiths: sliceHadithsForSection(fullRes, secKey)
              };
            });
          })
          .catch(function () { return null; });
      }

      function renderHadithShelf() {
        if (!hadithBookShelf) return;
        hadithBookShelf.innerHTML = "";
        hadithState.books.forEach(function (b) {
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "hadith-book-btn" + (b.key === hadithState.activeBook ? " active" : "");
          btn.innerHTML =
            '<span class="hb-title">' + escapeHtml(b.ur) + "</span>" +
            '<span class="hb-sub">' + escapeHtml(b.sub) + "</span>";
          btn.addEventListener("click", function () {
            hadithState.bookmarksOnly = false;
            if (hadithShowBookmarksBtn) hadithShowBookmarksBtn.classList.remove("gold");
            selectHadithBook(b.key);
          });
          hadithBookShelf.appendChild(btn);
        });
      }

      function renderHadithChaptersSidebar() {
        if (!hadithChaptersList) return;
        const bookKey = hadithState.activeBook;
        const secEntry = getBookSectionsEntry(bookKey);
        const sections = secEntry ? secEntry.sections : null;
        const q = (hadithAbwabSearchInput ? hadithAbwabSearchInput.value : "").trim().toLowerCase();

        hadithChaptersList.innerHTML = "";
        if (!sections) {
          const fallbackBtn = document.createElement("button");
          fallbackBtn.type = "button";
          fallbackBtn.className = "chapter-btn active";
          fallbackBtn.textContent = SINGLE_FILE_HADITH_BOOKS.has(bookKey)
            ? "مکمل مجموعہ احادیث (40+ احادیث)"
            : "باب 1 — احادیث کا مطالعہ";
          fallbackBtn.addEventListener("click", function () { loadHadithSection(bookKey, "1", "مکمل مجموعہ احادیث"); });
          hadithChaptersList.appendChild(fallbackBtn);
          return;
        }

        const keys = Object.keys(sections).sort(function (a, b) { return Number(a) - Number(b); });

        keys.forEach(function (secKey) {
          const secTitle = String(sections[secKey]);
          if (q && secTitle.toLowerCase().indexOf(q) === -1 && secKey !== q) return;
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "chapter-btn" + (String(hadithState.activeSection) === String(secKey) ? " active" : "");
          btn.innerHTML = "<span>" + escapeHtml(secKey + ". " + secTitle) + "</span>";
          btn.addEventListener("click", function () {
            loadHadithSection(bookKey, secKey, secTitle);
          });
          hadithChaptersList.appendChild(btn);
        });
      }

      function renderMergedHadiths() {
        if (!liveHadithFeed) return;
        const mode = (hadithLangModeSelect && hadithLangModeSelect.value) || "ar_ur";
        const query = (hadithChapterFilterInput ? hadithChapterFilterInput.value : "").trim().toLowerCase();
        const bookMeta = hadithState.books.find(function (b) { return b.key === hadithState.activeBook; }) || { ur: hadithState.activeBook };

        if (hadithState.bookmarksOnly) {
          const saved = libBookmarks.filter(function (b) { return b.kind === "hadith"; });
          if (hadithCurrentChapterTitle) hadithCurrentChapterTitle.textContent = "محفوظ کردہ احادیثِ مبارکہ (Bookmarks)";
          if (hadithLoadedCountBadge) hadithLoadedCountBadge.textContent = saved.length + " محفوظ احادیث";
          liveHadithFeed.innerHTML = "";
          if (!saved.length) {
            liveHadithFeed.innerHTML = '<div class="suite-card" style="text-align:center;">ابھی کوئی حدیث بک مارک نہیں کی گئی۔</div>';
            return;
          }
          saved.forEach(function (bk) {
            const card = document.createElement("article");
            card.className = "live-hadith-card";
            card.innerHTML =
              '<div class="ayah-top-meta"><span class="ayah-num-badge">' + escapeHtml(bk.title) + '</span></div>' +
              (bk.ar ? '<div class="ayah-ar-text" style="font-size:1.35rem;">' + escapeHtml(bk.ar) + '</div>' : '') +
              (bk.tr ? '<div class="ayah-tr-text">' + escapeHtml(bk.tr) + '</div>' : '');
            liveHadithFeed.appendChild(card);
          });
          return;
        }

        const list = hadithState.mergedHadiths.filter(function (h) {
          if (!query) return true;
          const hay = (String(h.num) + " " + (h.ara || "") + " " + (h.urd || "") + " " + (h.eng || "")).toLowerCase();
          return hay.indexOf(query) !== -1;
        });

        if (hadithLoadedCountBadge) hadithLoadedCountBadge.textContent = list.length + " احادیث";
        liveHadithFeed.innerHTML = "";

        if (list.length === 0) {
          if (hadithState.lastLoadError) {
            const errBox = document.createElement("div");
            errBox.className = "suite-card";
            errBox.style.textAlign = "center";
            errBox.innerHTML =
              '<div style="color:var(--danger-ink); font-weight:700; margin-bottom:10px;">' + escapeHtml(hadithState.lastLoadError) + "</div>" +
              '<div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">' +
                '<button type="button" class="btn-submit-inquiry" id="retryHadithLoadBtn" style="min-height:40px; padding:0 18px;">دوبارہ لوڈ کریں (Retry)</button>' +
                '<button type="button" class="btn-outline" id="askAiHadithFallbackBtn">دارالافتاء AI سے اس کتاب/باب کی احادیث لیں</button>' +
              "</div>";
            liveHadithFeed.appendChild(errBox);
            const rBtn = document.getElementById("retryHadithLoadBtn");
            const aiBtn = document.getElementById("askAiHadithFallbackBtn");
            if (rBtn) {
              rBtn.addEventListener("click", function () {
                loadHadithSection(hadithState.activeBook, hadithState.activeSection, hadithState.activeSectionTitle);
              });
            }
            if (aiBtn) {
              aiBtn.addEventListener("click", function () {
                switchTab("pageOpenChat");
                handleOpenQuestion(
                  bookMeta.ur + " (باب " + hadithState.activeSection + (hadithState.activeSectionTitle ? ": " + hadithState.activeSectionTitle : "") +
                  ") کی مستند و اہم احادیث مع عربی متن، اردو ترجمہ (کنز الایمان/مستند محدثین طرز) اور فقہی فوائد تحریر فرمائیں۔"
                );
              });
            }
            return;
          }
          liveHadithFeed.innerHTML = '<div class="suite-card" style="text-align:center;">تلاش کے مطابق کوئی حدیث نہیں ملی۔</div>';
          return;
        }

        const displayList = list.slice(0, hadithState.visibleLimit);
        displayList.forEach(function (h) {
          const uid = "h_" + hadithState.activeBook + "_" + h.num;
          const gradesTxt = Array.isArray(h.grades) && h.grades.length
            ? h.grades.map(function (g) { return (g.name ? g.name + ": " : "") + (g.grade || ""); }).filter(Boolean).join(" · ")
            : "";

          const card = document.createElement("article");
          card.className = "live-hadith-card";

          const topMeta = document.createElement("div");
          topMeta.className = "ayah-top-meta";
          topMeta.innerHTML =
            '<span class="ayah-num-badge">' + escapeHtml(bookMeta.ur + " · حدیث #" + h.num) + "</span>" +
            (gradesTxt ? '<span class="cat-pill" style="direction:ltr;">' + escapeHtml(gradesTxt) + "</span>" : "");
          card.appendChild(topMeta);

          if (h.ara) {
            const arDiv = document.createElement("div");
            arDiv.className = "ayah-ar-text";
            arDiv.style.fontSize = "1.34rem";
            arDiv.textContent = h.ara;
            card.appendChild(arDiv);
          }

          if (mode !== "ar_only") {
            if (h.urd) {
              const urDiv = document.createElement("div");
              urDiv.className = "ayah-tr-text";
              urDiv.textContent = h.urd;
              card.appendChild(urDiv);
            }
            if ((mode === "ar_ur_en" || !h.urd) && h.eng) {
              const enDiv = document.createElement("div");
              enDiv.className = "ayah-tr-text";
              enDiv.style.direction = "ltr";
              enDiv.style.textAlign = "left";
              enDiv.style.fontFamily = "var(--font-en)";
              enDiv.style.fontSize = "0.88rem";
              enDiv.textContent = h.eng;
              card.appendChild(enDiv);
            }
          }

          const actions = document.createElement("div");
          actions.className = "bookmark-actions";

          const listenBtn = document.createElement("button");
          listenBtn.type = "button";
          listenBtn.className = "btn-doc-action";
          listenBtn.textContent = "سنیں";
          listenBtn.addEventListener("click", function () {
            toggleSpeakFatwa((h.ara || "") + "\n" + (h.urd || h.eng || ""), listenBtn);
          });

          const aiBtn = document.createElement("button");
          aiBtn.type = "button";
          aiBtn.className = "btn-doc-action";
          aiBtn.textContent = "شرحِ حدیث و فقہِ حنفی (AI)";
          aiBtn.addEventListener("click", function () {
            switchTab("pageOpenChat");
            handleOpenQuestion(
              bookMeta.ur + " کی حدیث نمبر " + h.num + ":\n" +
              (h.ara || "") + "\n" + (h.urd || h.eng || "") + "\n" +
              "براہِ کرم اس حدیثِ مبارکہ کی مستند شروحاتِ حدیث و فقہِ حنفی (فتح الباری، عمدۃ القاری، شرح نووی، مرآۃ المناجیح، بہارِ شریعت) کی روشنی میں شرح اور علمی و عملی فوائد تحریر فرمائیں۔"
            );
          });

          const copyBtn = document.createElement("button");
          copyBtn.type = "button";
          copyBtn.className = "btn-doc-action";
          copyBtn.textContent = "کاپی";
          copyBtn.addEventListener("click", function () {
            copyPlainText(bookMeta.ur + " — حدیث #" + h.num + "\n" + (h.ara || "") + "\n" + (h.urd || h.eng || ""));
          });

          const bkBtn = document.createElement("button");
          bkBtn.type = "button";
          bkBtn.className = "btn-doc-action" + (isLibBookmarked(uid) ? " active" : "");
          bkBtn.textContent = isLibBookmarked(uid) ? "محفوظ ✓" : "بک مارک";
          bkBtn.addEventListener("click", function () {
            const added = toggleLibBookmark({
              uid: uid,
              kind: "hadith",
              title: bookMeta.ur + " · حدیث #" + h.num,
              ar: h.ara || "",
              tr: h.urd || h.eng || ""
            });
            bkBtn.classList.toggle("active", added);
            bkBtn.textContent = added ? "محفوظ ✓" : "بک مارک";
          });

          actions.appendChild(listenBtn);
          actions.appendChild(aiBtn);
          actions.appendChild(copyBtn);
          actions.appendChild(bkBtn);
          card.appendChild(actions);
          liveHadithFeed.appendChild(card);
        });

        if (list.length > hadithState.visibleLimit) {
          const moreWrap = document.createElement("div");
          moreWrap.style.textAlign = "center";
          moreWrap.style.padding = "8px 0";
          const moreBtn = document.createElement("button");
          moreBtn.type = "button";
          moreBtn.className = "btn-submit-inquiry";
          moreBtn.style.minHeight = "42px";
          moreBtn.style.padding = "0 22px";
          moreBtn.textContent = "مزید احادیث دکھائیں (+100 · باقی " + (list.length - hadithState.visibleLimit) + ")";
          moreBtn.addEventListener("click", function () {
            hadithState.visibleLimit += 100;
            renderMergedHadiths();
          });
          moreWrap.appendChild(moreBtn);
          liveHadithFeed.appendChild(moreWrap);
        }
      }

      function loadHadithSection(bookKey, secKey, secTitle) {
        const mySeq = ++hadithState.loadSeq;
        hadithState.activeSection = String(secKey);
        hadithState.activeSectionTitle = secTitle || "";
        hadithState.visibleLimit = 100;
        hadithState.lastLoadError = "";
        renderHadithChaptersSidebar();
        const bookMeta = hadithState.books.find(function (b) { return b.key === bookKey; }) || { ur: bookKey };
        if (hadithCurrentChapterTitle) {
          hadithCurrentChapterTitle.textContent = SINGLE_FILE_HADITH_BOOKS.has(bookKey)
            ? (bookMeta.ur + " — مکمل مجموعہ احادیث")
            : (bookMeta.ur + " — باب " + secKey + (secTitle ? " (" + secTitle + ")" : ""));
        }
        if (liveHadithFeed) {
          liveHadithFeed.innerHTML = '<div class="suite-card" style="text-align:center;">«' + escapeHtml(bookMeta.ur) + '» کی مستند احادیثِ مبارکہ آن لائن لوڈ ہو رہی ہیں...</div>';
        }

        const eds = getAvailableBookEditions(bookKey);
        const jobs = [
          fetchEditionSectionOrFull(bookKey, eds.ara, secKey),
          fetchEditionSectionOrFull(bookKey, eds.urd, secKey),
          fetchEditionSectionOrFull(bookKey, eds.eng, secKey)
        ];

        Promise.all(jobs).then(function (results) {
          if (mySeq !== hadithState.loadSeq) return;
          const araRes = results[0];
          const urdRes = results[1];
          const engRes = results[2];

          absorbBookMetadata(bookKey, urdRes);
          absorbBookMetadata(bookKey, araRes);
          absorbBookMetadata(bookKey, engRes);

          const map = new Map();
          function absorb(res, field) {
            if (!res || !Array.isArray(res.hadiths)) return;
            res.hadiths.forEach(function (h, idx) {
              const rawNum = h.hadithnumber != null ? h.hadithnumber : (h.arabicnumber != null ? h.arabicnumber : (idx + 1));
              const numKey = String(rawNum).trim();
              if (!map.has(numKey)) map.set(numKey, { num: numKey, ara: "", urd: "", eng: "", grades: [] });
              const obj = map.get(numKey);
              if (h.text && String(h.text).trim()) obj[field] = String(h.text).trim();
              if ((!obj.grades || !obj.grades.length) && Array.isArray(h.grades) && h.grades.length) {
                obj.grades = h.grades;
              }
            });
          }

          absorb(araRes, "ara");
          absorb(urdRes, "urd");
          absorb(engRes, "eng");

          hadithState.mergedHadiths = Array.from(map.values()).sort(function (a, b) {
            const na = parseFloat(a.num);
            const nb = parseFloat(b.num);
            if (!isNaN(na) && !isNaN(nb)) return na - nb;
            return String(a.num).localeCompare(String(b.num));
          });

          if (hadithState.mergedHadiths.length === 0) {
            hadithState.lastLoadError = "انٹرنیٹ یا حدیث سرور سے اس باب کی احادیث حاصل نہیں ہو سکیں۔ براہِ کرم انٹرنیٹ کنکشن چیک کر کے «دوبارہ لوڈ کریں» دبائیں۔";
          }
          renderMergedHadiths();
        });
      }

      function fetchExactHadithNumber(bookKey, hadithNum) {
        const mySeq = ++hadithState.loadSeq;
        hadithState.lastLoadError = "";
        hadithState.visibleLimit = 100;
        const eds = getAvailableBookEditions(bookKey);
        const bookMeta = hadithState.books.find(function (b) { return b.key === bookKey; }) || { ur: bookKey };
        if (hadithCurrentChapterTitle) {
          hadithCurrentChapterTitle.textContent = bookMeta.ur + " — براہِ راست حدیث نمبر " + hadithNum;
        }
        if (liveHadithFeed) {
          liveHadithFeed.innerHTML = '<div class="suite-card" style="text-align:center;">حدیث نمبر ' + hadithNum + ' تلاش کی جا رہی ہے...</div>';
        }
        function fetchSingle(editionName) {
          if (!editionName) return Promise.resolve(null);
          if (hadithState.fullEditionCache[editionName]) {
            const found = hadithState.fullEditionCache[editionName].hadiths.find(function (h) {
              return String(h.hadithnumber) === String(hadithNum);
            });
            return Promise.resolve(found ? { hadiths: [found] } : null);
          }
          return fetchHadithApiJson("editions/" + editionName + "/" + hadithNum + ".min.json", 12000)
            .catch(function () { return fetchHadithApiJson("editions/" + editionName + "/" + hadithNum + ".json", 12000); })
            .catch(function () { return null; });
        }

        Promise.all([
          fetchSingle(eds.ara),
          fetchSingle(eds.urd),
          fetchSingle(eds.eng)
        ]).then(function (results) {
          if (mySeq !== hadithState.loadSeq) return;
          const entry = { num: String(hadithNum), ara: "", urd: "", eng: "", grades: [] };
          [
            { res: results[0], field: "ara" },
            { res: results[1], field: "urd" },
            { res: results[2], field: "eng" }
          ].forEach(function (pair) {
            if (pair.res && Array.isArray(pair.res.hadiths) && pair.res.hadiths[0]) {
              const h = pair.res.hadiths[0];
              if (h.text) entry[pair.field] = String(h.text).trim();
              if (!entry.grades.length && Array.isArray(h.grades)) entry.grades = h.grades;
            }
          });
          if (!entry.ara && !entry.urd && !entry.eng) {
            hadithState.mergedHadiths = [];
            hadithState.lastLoadError = "حدیث نمبر " + hadithNum + " اس کتاب میں نہیں ملی یا نیٹ ورک تعطل درپیش ہے۔";
            renderMergedHadiths();
            return;
          }
          hadithState.mergedHadiths = [entry];
          renderMergedHadiths();
        });
      }

      function selectHadithBook(bookKey) {
        hadithState.activeBook = bookKey;
        const eds = getAvailableBookEditions(bookKey);
        if (hadithEditionMetaBadge) {
          hadithEditionMetaBadge.textContent = eds.urd ? "✅ عربی متن + اردو + انگریزی دستیاب" : "عربی متن + انگریزی دستیاب";
        }
        renderHadithShelf();

        let firstSec = "1";
        let firstTitle = "";
        const secEntry = getBookSectionsEntry(bookKey);
        if (secEntry && secEntry.sections) {
          const validKeys = Object.keys(secEntry.sections).sort(function (a, b) { return Number(a) - Number(b); });
          if (validKeys.length) {
            firstSec = validKeys[0];
            firstTitle = String(secEntry.sections[firstSec]);
          }
        }
        loadHadithSection(bookKey, firstSec, firstTitle);
      }

      function ensureHadithCatalogLoaded() {
        if (hadithState.catalogLoaded) return;
        hadithState.catalogLoaded = true;
        renderHadithShelf();
        selectHadithBook(hadithState.activeBook);

        fetchHadithApiJson("editions.min.json", 16000)
          .then(function (edData) {
            hadithState.editions = edData;
            if (edData && typeof edData === "object") {
              const known = new Set(hadithState.books.map(function (b) { return b.key; }));
              Object.keys(edData).forEach(function (k) {
                if (!known.has(k) && edData[k] && edData[k].name) {
                  hadithState.books.push({
                    key: k,
                    ur: edData[k].name,
                    sub: k + " · Hadith API"
                  });
                }
              });
              renderHadithShelf();
              const eds = getAvailableBookEditions(hadithState.activeBook);
              if (hadithEditionMetaBadge) {
                hadithEditionMetaBadge.textContent = eds.urd ? "✅ عربی متن + اردو + انگریزی دستیاب" : "عربی متن + انگریزی دستیاب";
              }
            }
          })
          .catch(function () {});

        fetchHadithApiJson("info.json", 22000)
          .then(function (infoData) {
            hadithState.info = infoData;
            if (infoData && typeof infoData === "object") {
              Object.keys(infoData).forEach(function (k) {
                absorbBookMetadata(k, infoData[k]);
              });
              renderHadithChaptersSidebar();
            }
          })
          .catch(function () {});
      }

      if (hadithLangModeSelect) hadithLangModeSelect.addEventListener("change", renderMergedHadiths);
      if (hadithChapterFilterInput) hadithChapterFilterInput.addEventListener("input", renderMergedHadiths);
      if (hadithAbwabSearchInput) hadithAbwabSearchInput.addEventListener("input", renderHadithChaptersSidebar);
      if (hadithFetchNumBtn) {
        hadithFetchNumBtn.addEventListener("click", function () {
          const n = parseInt((hadithExactNumInput && hadithExactNumInput.value) || "0", 10);
          if (!n || n < 1) {
            showToast("براہِ کرم درست حدیث نمبر درج کریں");
            return;
          }
          hadithState.bookmarksOnly = false;
          if (hadithShowBookmarksBtn) hadithShowBookmarksBtn.classList.remove("gold");
          fetchExactHadithNumber(hadithState.activeBook, n);
        });
      }
      if (hadithShowBookmarksBtn) {
        hadithShowBookmarksBtn.addEventListener("click", function () {
          hadithState.bookmarksOnly = !hadithState.bookmarksOnly;
          hadithShowBookmarksBtn.classList.toggle("gold", hadithState.bookmarksOnly);
          renderMergedHadiths();
        });
      }

      // 9. GLOBAL SPOTLIGHT SEARCH (CTRL+K / HEADER BUTTON)
      const spotlightSearchInput = document.getElementById("spotlightSearchInput");
      const spotlightResultsBox = document.getElementById("spotlightResultsBox");

      function renderSpotlightResults() {
        if (!spotlightResultsBox) return;
        const q = (spotlightSearchInput ? spotlightSearchInput.value : "").trim().toLowerCase();
        const items = [];

        HADITH_BOOKS_META.forEach(function (b) {
          items.push({
            cat: "کتابِ حدیث",
            title: b.ur + " (" + b.sub + ")",
            action: function () {
              closeModalById("spotlightModal");
              switchTab("pageHadithBooks");
              ensureHadithCatalogLoaded();
              selectHadithBook(b.key);
            }
          });
        });

        const surahSource = quranState.surahs.length ? quranState.surahs : [
          { number: 1, name: "سُورَةُ ٱلْفَاتِحَة", englishName: "Al-Faatiha" },
          { number: 2, name: "سُورَةُ البَقَرَةِ", englishName: "Al-Baqara" },
          { number: 18, name: "سُورَةُ الكَهْفِ", englishName: "Al-Kahf" },
          { number: 36, name: "سُورَةُ يسٓ", englishName: "Yaseen" },
          { number: 55, name: "سُورَةُ الرَّحْمَٰن", englishName: "Ar-Rahmaan" },
          { number: 56, name: "سُورَةُ الوَاقِعَةِ", englishName: "Al-Waaqia" },
          { number: 67, name: "سُورَةُ المُلْكِ", englishName: "Al-Mulk" },
          { number: 112, name: "سُورَةُ الإِخْلَاصِ", englishName: "Al-Ikhlaas" }
        ];
        surahSource.forEach(function (s) {
          items.push({
            cat: "قرآنی سورت",
            title: s.number + ". " + s.name + " — " + s.englishName,
            action: function () {
              closeModalById("spotlightModal");
              quranState.currentSurah = s.number;
              if (quranSurahSelect) quranSurahSelect.value = String(s.number);
              switchTab("pageQuranTafsir");
              loadCurrentSurah();
            }
          });
        });

        ENCYCLO_TOPICS.forEach(function (t) {
          items.push({
            cat: "شرعی مسئلہ (" + t.cat + ")",
            title: t.title,
            action: function () {
              closeModalById("spotlightModal");
              switchTab("pageOpenChat");
              handleOpenQuestion(t.q);
            }
          });
        });

        QURAN_DUAS_DATA.forEach(function (d) {
          items.push({
            cat: d.cat,
            title: d.ref + " — " + d.ar.slice(0, 50) + "...",
            action: function () {
              closeModalById("spotlightModal");
              switchTab("pageIslamicSuite");
              const btn = suiteSubtabsBar && suiteSubtabsBar.querySelector('[data-suite="suiteQuranDuasPanel"]');
              if (btn) btn.click();
            }
          });
        });

        const matched = q
          ? items.filter(function (it) { return (it.cat + " " + it.title).toLowerCase().indexOf(q) !== -1; }).slice(0, 28)
          : items.slice(0, 14);

        spotlightResultsBox.innerHTML = "";
        if (!matched.length) {
          spotlightResultsBox.innerHTML = '<div style="padding:14px; text-align:center; color:var(--ink-500);">کوئی نتیجہ نہیں ملا — آپ براہِ راست ایمرجنسی فتویٰ ڈیسک میں بھی سوال پوچھ سکتے ہیں۔</div>';
          return;
        }
        matched.forEach(function (m) {
          const row = document.createElement("button");
          row.type = "button";
          row.className = "spotlight-item";
          row.innerHTML =
            '<span style="font-weight:700; color:var(--ink-900); font-size:0.88rem;">' + escapeHtml(m.title) + "</span>" +
            '<span class="cat-pill" style="flex-shrink:0;">' + escapeHtml(m.cat) + "</span>";
          row.addEventListener("click", m.action);
          spotlightResultsBox.appendChild(row);
        });
      }

      if (openSpotlightBtn && spotlightModal) {
        openSpotlightBtn.addEventListener("click", function () {
          renderSpotlightResults();
          spotlightModal.classList.add("open");
          if (spotlightSearchInput) setTimeout(function () { spotlightSearchInput.focus(); }, 60);
        });
      }
      if (spotlightSearchInput) {
        spotlightSearchInput.addEventListener("input", renderSpotlightResults);
      }
      document.addEventListener("keydown", function (ev) {
        if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === "k" && spotlightModal) {
          ev.preventDefault();
          renderSpotlightResults();
          spotlightModal.classList.add("open");
          if (spotlightSearchInput) setTimeout(function () { spotlightSearchInput.focus(); }, 60);
        }
      });

      initThemeAndFontScale();
      renderLiveHijriDate();
      renderDailyPearl();
      buildAllNineSuggestionsAndSteps();
      initMemoryState();
      refreshApiStatusIndicator();
      restoreOpenChat();
      try {
        const savedDraft = localStorage.getItem(STORAGE_KEY_OPEN_DRAFT);
        if (savedDraft && openChatInput && !openChatInput.value) {
          openChatInput.value = savedDraft;
        }
      } catch (_) {}
      restoreTrainingState();
      renderTrainingUI();
      renderHistoryArchiveUI();
      updateQiblaAndPrayers();
      renderWorldClocks();
      updateMirasCalculation();
      updateMehrAndWeights();
      updateQurbaniCalculator();
      updateUshrCalculator();
      updateQazaFidyahCalculator();
      persistLibBookmarks();
      renderAsmaHusna();
      renderAsmaNabi();
      renderFiqhGlossary();
      renderEncycloUI();
      renderQuranDuasUI();
      renderHadithUI();
      renderHijriCalendar();
      updateGregConverter();
      renderIslamicDatesList();
      renderQuizQuestion();
      renderIbadatTracker();
      tickLiveClock();
      setInterval(tickLiveClock, 1000);
    })();
  </script>
</body>
</html>
