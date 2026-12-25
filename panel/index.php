<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
<title>Al Bariq Oud &amp; Bokhour</title>
<meta name="application-name" content="Al Bariq">
<meta name="theme-color" content="#1b140f">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Al Bariq">
<link rel="manifest" href="/panel/manifest.webmanifest">
<link rel="icon" type="image/png" href="https://albariq.ae/favicon.png">
<link rel="apple-touch-icon" href="https://albariq.ae/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800;900&family=Cinzel:wght@700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<style>
  :root {
    --bg: #f4f1ea;
    --surface: #ffffff;
    --soft: #faf7f2;
    --ink: #1e1812;
    --muted: #6c6257;
    --line: #e6dfd2;
    --sidebar: #1b140f;
    --burgundy: #4a1220;
    --gold: #c8a25f;
    --gold-deep: #8f6c2e;
    --gold-tint: #f6eedb;
    --ok: #059669;
    --ok-soft: #e6f9f1;
    --warn: #d97706;
    --warn-soft: #fef3c7;
    --err: #dc2626;
    --err-soft: #fee2e2;
    --radius: 18px;
    --shadow: 0 10px 30px rgba(30,24,18,.07);
    --c-overview: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
    --c-products: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
    --c-inventory: linear-gradient(135deg, #059669 0%, #10b981 100%);
    --c-orders: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%);
    --c-notifs: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
    --c-integrations: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);
    --c-settings: linear-gradient(135deg, #334155 0%, #475569 100%);
  }

  * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
  html, body {
    margin: 0; padding: 0;
    width: 100%; max-width: 100vw; overflow-x: hidden;
    background: var(--bg); color: var(--ink);
    font-family: 'Cairo', 'Poppins', system-ui, sans-serif;
    font-size: 14.5px; font-weight: 600;
    min-height: 100vh; min-height: 100dvh;
    -webkit-font-smoothing: antialiased;
  }
  html[lang="en"] body { font-family: 'Poppins', 'Cairo', system-ui, sans-serif; }
  button, input, select, textarea { font: inherit; color: inherit; }
  img { max-width: 100%; }

  /* Subtle Motion Animations */
  @keyframes cardPop {
    from { transform: translateY(8px); }
    to { transform: translateY(0); }
  }
  .anim-in { animation: cardPop .25s ease both; }

  /* Brand Logo — Crisp, Full Calligraphy, ZERO cropping, ZERO white borders */
  .brand-emblem {
    width: 78px; height: 78px;
    margin: 0 auto 10px;
    border-radius: 22px;
    background: var(--burgundy);
    border: 2px solid var(--gold);
    display: flex; align-items: center; justify-content: center;
    padding: 4px;
    box-shadow: 0 10px 24px rgba(74,18,32,.32);
    overflow: hidden;
  }
  .brand-emblem img {
    width: 100%; height: 100%;
    object-fit: contain; display: block;
    border-radius: 16px;
  }

  /* Auth / Setup Screen */
  .auth-wrap {
    min-height: 100vh; min-height: 100dvh;
    display: flex; align-items: center; justify-content: center;
    padding: 20px env(safe-area-inset-right) 20px env(safe-area-inset-left);
    background:
      radial-gradient(circle at top right, rgba(200,162,95,.25), transparent 45%),
      radial-gradient(circle at bottom left, rgba(74,18,32,.35), transparent 50%),
      linear-gradient(160deg, #1d1610 0%, #120d09 100%);
  }
  .auth-card {
    width: 100%; max-width: 420px;
    background: var(--surface); border-radius: 22px;
    padding: 28px 24px; border: 1.5px solid var(--gold);
    box-shadow: 0 24px 60px rgba(0,0,0,.45);
    animation: fadeSlideUp .4s ease both;
  }
  .auth-top { display: flex; justify-content: flex-end; margin-bottom: 4px; }
  .auth-brand { text-align: center; margin-bottom: 18px; }
  .brand-title { font-family: 'Cinzel', serif; font-size: 20px; font-weight: 800; letter-spacing: .08em; color: #1b140f; }
  .brand-sub { font-size: 12.5px; color: var(--gold-deep); font-weight: 800; margin-top: 2px; }

  /* Forms & Buttons */
  .field { margin-bottom: 13px; }
  .field label { display: block; font-size: 13px; font-weight: 800; margin-bottom: 5px; color: var(--ink); }
  .input, .select, .textarea {
    width: 100%; min-width: 0;
    border: 1.5px solid var(--line); background: var(--surface);
    border-radius: 12px; padding: 10px 12px; font-size: 14px; font-weight: 600;
    outline: none; transition: border-color .15s, box-shadow .15s;
  }
  .input:focus, .select:focus, .textarea:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,162,95,.22); }
  .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    border: none; border-radius: 12px; padding: 9px 15px;
    font-size: 13.5px; font-weight: 800; cursor: pointer;
    transition: transform .12s, box-shadow .18s, filter .15s;
    white-space: nowrap;
  }
  .btn:hover { transform: translateY(-1px); }
  .btn:active { transform: translateY(1px); }
  .btn:disabled { opacity: .55; cursor: not-allowed; transform: none; }
  .btn-gold { background: linear-gradient(135deg, #d7b26d 0%, #b58c45 100%); color: #16100b; }
  .btn-primary { background: var(--c-overview); color: #fff; }
  .btn-ghost { background: var(--soft); border: 1.5px solid var(--line); color: var(--ink); }
  .btn-ghost:hover { border-color: var(--gold); }
  .btn-danger { background: var(--err-soft); border: 1.5px solid #fca5a5; color: var(--err); }
  .btn-danger:hover { background: #fecaca; }
  .btn-wa { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: #fff; }
  .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 9px; }
  .w-full { width: 100%; }

  .alert { padding: 11px 14px; border-radius: 12px; font-size: 13px; font-weight: 700; margin-bottom: 14px; line-height: 1.5; }
  .alert-err { background: var(--err-soft); color: var(--err); border: 1.5px solid #fca5a5; }
  .alert-ok { background: var(--ok-soft); color: var(--ok); border: 1.5px solid #6ee7b7; }
  .alert-warn { background: var(--warn-soft); color: var(--warn); border: 1.5px solid #fcd34d; }

  /* Main App Layout */
  .app { display: grid; grid-template-columns: 270px minmax(0, 1fr); min-height: 100vh; width: 100%; max-width: 100vw; overflow-x: hidden; }

  /* Desktop Sidebar */
  .sidebar {
    background: linear-gradient(180deg, #1d1610 0%, #120d09 100%);
    color: #f3eadc; padding: 18px 14px;
    display: flex; flex-direction: column;
    position: sticky; top: 0; height: 100vh;
    border-inline-end: 1px solid rgba(200,162,95,.25);
    overflow-y: auto;
  }
  .sb-brand {
    background: linear-gradient(145deg, rgba(255,250,240,.08), rgba(200,162,95,.06));
    border: 1px solid rgba(200,162,95,.35);
    border-radius: 18px; padding: 14px 10px; text-align: center; margin-bottom: 16px;
  }
  .sb-brand .brand-title { color: #f6e7c8; font-size: 17px; }
  .sb-brand .brand-sub { color: #d7b26d; font-size: 11.5px; }

  .nav-btn {
    width: 100%; text-align: start;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.06);
    color: #e6ddd0; padding: 10px 12px; border-radius: 14px;
    font-size: 13.5px; font-weight: 700; cursor: pointer; margin-bottom: 7px;
    display: flex; align-items: center; gap: 10px;
    transition: transform .16s, background .16s, box-shadow .16s;
  }
  .nav-btn:hover { transform: translateX(-3px); background: rgba(255,255,255,.1); }
  html[lang="en"] .nav-btn:hover { transform: translateX(3px); }
  .nav-ico {
    width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,.22);
  }
  .nav-btn[data-tab="overview"] .nav-ico { background: var(--c-overview); }
  .nav-btn[data-tab="analytics"] .nav-ico { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); }
  .nav-btn[data-tab="products"] .nav-ico { background: var(--c-products); }
  .nav-btn[data-tab="inventory"] .nav-ico { background: var(--c-inventory); }
  .nav-btn[data-tab="orders"] .nav-ico { background: var(--c-orders); }
  .nav-btn[data-tab="notifications"] .nav-ico { background: var(--c-notifs); }
  .nav-btn[data-tab="feedback"] .nav-ico { background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); }
  .nav-btn[data-tab="integrations"] .nav-ico { background: var(--c-integrations); }
  .nav-btn[data-tab="settings"] .nav-ico { background: var(--c-settings); }

  .nav-btn.active { color: #fff; border-color: transparent; box-shadow: 0 8px 20px rgba(0,0,0,.35); }
  .nav-btn[data-tab="overview"].active { background: var(--c-overview); }
  .nav-btn[data-tab="analytics"].active { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); }
  .nav-btn[data-tab="products"].active { background: var(--c-products); }
  .nav-btn[data-tab="inventory"].active { background: var(--c-inventory); }
  .nav-btn[data-tab="orders"].active { background: var(--c-orders); }
  .nav-btn[data-tab="notifications"].active { background: var(--c-notifs); }
  .nav-btn[data-tab="feedback"].active { background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); }
  .nav-btn[data-tab="integrations"].active { background: var(--c-integrations); }
  .nav-btn[data-tab="settings"].active { background: var(--c-settings); }
  .nav-btn.active .nav-ico { background: rgba(255,255,255,.22); box-shadow: none; }
  .nav-ico svg { width: 19px; height: 19px; stroke: #fff; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

  .nav-badge {
    margin-inline-start: auto; background: #ef4444; color: #fff;
    font-size: 11px; font-weight: 800; border-radius: 999px; padding: 1px 7px;
    animation: pulseRing 2s infinite;
  }
  .sb-foot { margin-top: auto; padding-top: 12px; border-top: 1px solid rgba(255,255,255,.1); display: flex; flex-direction: column; gap: 7px; }
  .lang-btn {
    border: 1px solid rgba(200,162,95,.45); background: #2a2018; color: #f6e7c8;
    border-radius: 999px; padding: 7px 13px; font-size: 12.5px; font-weight: 800; cursor: pointer;
  }
  .sb-meta { text-align: center; color: #a89984; font-size: 11px; font-weight: 700; }

  /* Main Area */
  .main { padding: 18px 22px 48px; min-width: 0; width: 100%; max-width: 100%; overflow-x: hidden; }
  .top-header {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    padding: 12px 16px; margin-bottom: 18px; box-shadow: var(--shadow);
  }
  .hdr-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
  .mob-logo { display: none; width: 42px; height: 42px; border-radius: 12px; background: var(--burgundy); border: 1.5px solid var(--gold); padding: 2px; flex-shrink: 0; }
  .mob-logo img { width: 100%; height: 100%; object-fit: contain; border-radius: 9px; display: block; }
  .page-title { font-size: 20px; font-weight: 900; margin: 0; }
  .page-sub { font-size: 12.5px; color: var(--muted); font-weight: 600; margin-top: 1px; }
  .header-actions { display: flex; align-items: center; gap: 8px; position: relative; }

  .bell-btn {
    position: relative; width: 42px; height: 42px; border-radius: 12px;
    border: 1.5px solid var(--line); background: var(--soft); cursor: pointer;
    font-size: 19px; display: flex; align-items: center; justify-content: center;
  }
  .bell-count {
    position: absolute; top: -5px; inset-inline-end: -5px; min-width: 20px; height: 20px;
    border-radius: 999px; background: #e11d48; color: #fff; font-size: 10.5px; font-weight: 800;
    display: flex; align-items: center; justify-content: center; border: 2px solid #fff; padding: 0 5px;
    animation: pulseRing 2s infinite;
  }
  .notif-panel {
    position: fixed; top: 72px; inset-inline-end: 16px; width: 350px; max-width: calc(100vw - 32px);
    background: var(--surface); border: 1.5px solid var(--gold); border-radius: 18px;
    box-shadow: 0 22px 55px rgba(20,14,9,.24); z-index: 1100; overflow: hidden;
  }
  .notif-head { display: flex; align-items: center; justify-content: space-between; padding: 12px 15px; background: var(--soft); border-bottom: 1px solid var(--line); }
  .notif-list { max-height: 310px; overflow-y: auto; }
  .notif-item { display: flex; gap: 10px; align-items: flex-start; padding: 11px 14px; border-bottom: 1px solid var(--line); cursor: pointer; }
  .notif-item.unread { background: #fbf5e9; }
  .notif-ico { width: 36px; height: 36px; border-radius: 10px; background: var(--gold-tint); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
  .notif-title { font-size: 13px; font-weight: 800; }
  .notif-desc { font-size: 12px; color: var(--muted); margin-top: 2px; line-height: 1.4; }
  .notif-time { font-size: 11px; color: var(--gold-deep); font-weight: 700; margin-top: 2px; }

  /* Animated Colorful Service Hub Grid (Overview) */
  .service-grid {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px;
  }
  .svc-card {
    position: relative; overflow: hidden; border: none; text-align: start;
    border-radius: 20px; padding: 16px; color: #fff; cursor: pointer;
    min-height: 122px; display: flex; flex-direction: column; justify-content: space-between;
    box-shadow: 0 10px 24px rgba(0,0,0,.14); opacity: 1;
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .svc-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(0,0,0,.22); }
  .svc-card:active { transform: scale(.98); }
  .svc-card.sc-analytics { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); }
  .svc-card.sc-products { background: var(--c-products); }
  .svc-card.sc-inventory { background: var(--c-inventory); }
  .svc-card.sc-orders { background: var(--c-orders); }
  .svc-card.sc-notifs { background: var(--c-notifs); }
  .svc-card.sc-integrations { background: var(--c-integrations); }
  .svc-card.sc-settings { background: var(--c-settings); }
  .svc-art {
    position: absolute; inset-inline-end: -8px; bottom: -10px;
    width: 96px; height: 96px; opacity: .22; pointer-events: none;
  }
  .svc-ico-box {
    width: 40px; height: 40px; border-radius: 12px;
    background: rgba(255,255,255,.22); display: flex; align-items: center; justify-content: center;
  }
  .svc-ico-box svg { width: 22px; height: 22px; stroke: #fff; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
  .prog-row { margin-bottom: 10px; }
  .prog-head { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px; }
  .prog-track { width: 100%; height: 9px; background: var(--soft); border-radius: 999px; overflow: hidden; border: 1px solid var(--line); }
  .prog-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #4f46e5, #06b6d4); transition: width .4s ease; }
  .int-card { cursor: pointer; transition: transform .18s, border-color .18s; }
  .int-card:hover { transform: translateY(-3px); border-color: var(--gold); }
  .mode-pill { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; }
  .mode-live { background: #dcfce7; color: #166534; }
  .mode-test { background: #fef3c7; color: #92400e; }
  .svc-top { display: flex; align-items: center; justify-content: space-between; position: relative; z-index: 1; }
  .svc-badge { background: rgba(255,255,255,.22); backdrop-filter: blur(6px); padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; }
  .svc-emoji { font-size: 26px; }
  .svc-title { font-size: 17px; font-weight: 900; position: relative; z-index: 1; margin-top: 10px; }
  .svc-desc { font-size: 12px; opacity: .92; font-weight: 600; position: relative; z-index: 1; }

  /* KPI & Cards */
  .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 13px; margin-bottom: 18px; }
  .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; }
  .card {
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    box-shadow: var(--shadow); padding: 18px; min-width: 0; overflow: hidden;
  }
  .card h3 { margin: 0 0 12px; font-size: 16px; font-weight: 900; }
  .kpi-card { cursor: pointer; transition: transform .18s, border-color .18s; }
  .kpi-card:hover { transform: translateY(-3px); border-color: var(--gold); }
  .kpi-label { font-size: 12.5px; color: var(--muted); font-weight: 700; }
  .kpi-val { font-size: 28px; font-weight: 900; margin-top: 4px; color: var(--ink); line-height: 1.1; }
  .kpi-note { font-size: 12px; color: var(--gold-deep); font-weight: 700; margin-top: 4px; }

  .chart-box { position: relative; height: 245px; width: 100%; }

  /* Toolbar & Chips */
  .toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
  .cat-chips { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 7px; margin-bottom: 14px; padding-bottom: 4px; -webkit-overflow-scrolling: touch; }
  .cat-chips::-webkit-scrollbar { height: 4px; }
  .chip {
    flex-shrink: 0; padding: 7px 13px; border-radius: 999px;
    border: 1.5px solid var(--line); background: var(--surface);
    font-size: 12.5px; font-weight: 700; cursor: pointer; white-space: nowrap;
    transition: all .15s;
  }
  .chip.active { background: var(--c-products); color: #fff; border-color: transparent; }

  /* Tables */
  .table-wrap { width: 100%; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
  table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
  th, td { padding: 10px 9px; border-bottom: 1px solid var(--line); text-align: start; vertical-align: middle; }
  th { font-size: 12.5px; color: var(--muted); font-weight: 800; background: var(--soft); white-space: nowrap; }
  tr:last-child td { border-bottom: none; }
  tr.click-row { cursor: pointer; transition: background .12s; }
  tr.click-row:hover { background: #fbf6ec; }

  .prod-cell { display: flex; align-items: center; gap: 10px; min-width: 175px; }
  .thumb {
    width: 48px; height: 48px; border-radius: 12px;
    object-fit: cover; background: var(--soft); border: 1px solid var(--line);
    flex-shrink: 0; display: flex; align-items: center; justify-content: center;
  }
  .prod-ar { font-size: 11.5px; color: var(--gold-deep); font-weight: 700; }
  .inline-input {
    width: 88px; padding: 6px 8px; border: 1.5px solid var(--line);
    border-radius: 9px; font-size: 13.5px; font-weight: 700; background: var(--soft);
  }
  .inline-input:focus { border-color: var(--gold); background: #fff; outline: none; }
  .mini-meta { width: 112px; padding: 5px 8px; font-size: 12px; }
  .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 800; white-space: nowrap; }
  .badge-ok { background: var(--ok-soft); color: var(--ok); }
  .badge-warn { background: var(--warn-soft); color: var(--warn); }
  .badge-err { background: var(--err-soft); color: var(--err); }
  .badge-gold { background: var(--gold-tint); color: var(--gold-deep); }

  .sku-box { display: inline-flex; flex-direction: column; align-items: center; background: #fffdf9; border: 1px solid #d9cbb2; border-radius: 7px; padding: 3px 7px; min-width: 78px; }
  .sku-bars { width: 100%; height: 12px; background: repeating-linear-gradient(90deg,#1b140f 0,#1b140f 2px,transparent 2px,transparent 4px,#1b140f 4px,#1b140f 5px,transparent 5px,transparent 7px); }
  .sku-txt { font-size: 9.5px; font-weight: 700; letter-spacing: .06em; color: #514335; margin-top: 2px; }

  .stepper { display: inline-flex; align-items: center; gap: 4px; }
  .stepper button { width: 28px; height: 28px; border-radius: 8px; border: 1.5px solid var(--line); background: var(--soft); font-weight: 900; font-size: 15px; cursor: pointer; }

  .print-check { display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; border-radius: 8px; font-size: 14px; }
  .print-check.done { background: var(--ok-soft); color: var(--ok); border: 1.5px solid #6ee7b7; }
  .print-check.empty { background: var(--soft); color: transparent; border: 1.5px dashed var(--line); }

  /* Integrations */
  .int-card { display: flex; flex-direction: column; gap: 11px; border: 1.5px solid var(--line); border-radius: 18px; background: var(--surface); padding: 18px; box-shadow: var(--shadow); }
  .int-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .int-icon { width: 46px; height: 46px; border-radius: 13px; background: var(--gold-tint); display: flex; align-items: center; justify-content: center; font-size: 22px; }
  .int-title { font-size: 16px; font-weight: 900; }
  .int-desc { font-size: 13px; color: var(--muted); line-height: 1.5; }
  .switch { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
  .switch input { opacity: 0; width: 0; height: 0; }
  .slider { position: absolute; cursor: pointer; inset: 0; background: #cbd5e1; border-radius: 999px; transition: .2s; }
  .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: .2s; box-shadow: 0 2px 4px rgba(0,0,0,.2); }
  input:checked + .slider { background: var(--ok); }
  input:checked + .slider:before { transform: translateX(22px); }

  /* Modals */
  .modal-bg { position: fixed; inset: 0; background: rgba(18,13,9,.66); backdrop-filter: blur(3px); display: flex; align-items: center; justify-content: center; padding: 14px 14px calc(22px + env(safe-area-inset-bottom)); z-index: 1600; }
  .modal { width: 100%; max-width: 620px; max-height: 86vh; max-height: 86dvh; overflow-y: auto; -webkit-overflow-scrolling: touch; background: var(--surface); border-radius: 20px; padding: 18px 18px 22px; border: 1.5px solid var(--gold); box-shadow: 0 24px 60px rgba(0,0,0,.42); animation: cardPop .2s ease both; }
  .modal-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; position: sticky; top: 0; background: var(--surface); padding-bottom: 8px; z-index: 2; }
  .modal-head h3 { margin: 0; font-size: 16.5px; font-weight: 900; }
  .upload-box { display: flex; align-items: center; gap: 12px; background: var(--soft); border: 1.5px dashed var(--gold); border-radius: 14px; padding: 10px 12px; margin-bottom: 13px; }
  .upload-preview { width: 64px; height: 64px; border-radius: 12px; object-fit: cover; border: 1px solid var(--line); background: #fff; flex-shrink: 0; }
  .adv-details { border: 1px solid var(--line); border-radius: 12px; padding: 8px 12px; margin-bottom: 12px; background: var(--soft); }
  .adv-details summary { cursor: pointer; font-weight: 800; font-size: 13px; color: var(--muted); padding: 4px 0; user-select: none; }
  .adv-details[open] summary { margin-bottom: 10px; color: var(--ink); }

  .detail-hero { display: grid; grid-template-columns: 170px 1fr; gap: 16px; align-items: start; margin-bottom: 14px; }
  .detail-img { width: 170px; height: 170px; border-radius: 16px; object-fit: cover; border: 1.5px solid var(--line); background: var(--soft); }

  /* Printable Waybill — Quiqup 4x6 Thermal Label Layout */
  .waybill-sheet {
    background: #fff; color: #000; border: 2px solid #000; border-radius: 0;
    padding: 0; font-family: 'Poppins', 'Cairo', Arial, sans-serif;
    width: 100%; max-width: 400px; margin: 0 auto; direction: ltr; text-align: left; line-height: 1.35;
  }
  .wb-row { border-bottom: 1.5px solid #000; padding: 9px 12px; }
  .wb-row:last-child { border-bottom: none; }
  .wb-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .wb-logo-group { display: flex; align-items: center; gap: 8px; min-width: 0; }
  .wb-logo-badge {
    width: 50px; height: 50px; border-radius: 12px; background: var(--burgundy);
    display: flex; align-items: center; justify-content: center; padding: 2px; flex-shrink: 0;
  }
  .wb-logo-badge img { width: 100%; height: 100%; object-fit: contain; display: block; border-radius: 10px; }
  .wb-brand-name { font-size: 15px; font-weight: 800; color: #000; line-height: 1.1; }
  .wb-brand-sub { font-size: 10px; font-weight: 700; color: #333; }
  .wb-top-bc { text-align: center; width: 170px; flex-shrink: 0; }
  .wb-bars-sm { height: 34px; width: 100%; background: repeating-linear-gradient(90deg,#000 0,#000 2px,#fff 2px,#fff 4px,#000 4px,#000 5px,#fff 5px,#fff 7px,#000 7px,#000 10px,#fff 10px,#fff 12px,#000 12px,#000 13px,#fff 13px,#fff 15px); }
  .wb-bars-lg { height: 50px; width: 92%; margin: 6px auto 4px; background: repeating-linear-gradient(90deg,#000 0,#000 2px,#fff 2px,#fff 4px,#000 4px,#000 7px,#fff 7px,#fff 9px,#000 9px,#000 10px,#fff 10px,#fff 13px,#000 13px,#000 16px,#fff 16px,#fff 18px); }
  .wb-bc-num { font-size: 11px; font-weight: 700; letter-spacing: .08em; margin-top: 2px; font-family: monospace; }
  .wb-kv { display: grid; grid-template-columns: 78px 1fr; gap: 4px 8px; font-size: 13px; }
  .wb-k { font-weight: 800; text-align: right; color: #000; }
  .wb-v { font-weight: 500; color: #000; word-break: break-word; }
  .wb-split { display: grid; grid-template-columns: 1.45fr 1fr; padding: 0; }
  .wb-split-l { padding: 9px 12px; border-right: 1.5px solid #000; }
  .wb-split-r { padding: 9px 12px; display: flex; align-items: center; }
  .wb-cod-row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; font-weight: 700; }
  .wb-foot { display: grid; grid-template-columns: 135px 1fr; padding: 0; }
  .wb-foot-l { padding: 10px 12px; border-right: 1.5px solid #000; font-size: 12px; display: flex; flex-direction: column; justify-content: space-between; gap: 8px; }
  .wb-foot-r { padding: 8px 14px; display: flex; align-items: center; justify-content: flex-end; }
  .wb-qr { width: 82px; height: 82px; display: block; image-rendering: pixelated; }

  @media print {
    body * { visibility: hidden !important; }
    #waybillModal, #waybillModal .waybill-sheet, #waybillModal .waybill-sheet * { visibility: visible !important; }
    #waybillModal { position: fixed !important; inset: 0 !important; background: #fff !important; padding: 8px !important; display: block !important; }
    #waybillModal .modal { box-shadow: none !important; border: none !important; max-width: 100% !important; max-height: none !important; padding: 0 !important; }
    #waybillModal .no-print { display: none !important; }
  }

  /* Mobile Bottom App Navigation Bar */
  .mob-nav {
    display: none; position: fixed; bottom: 0; left: 0; right: 0; z-index: 950;
    background: rgba(27,20,15,.97); backdrop-filter: blur(12px);
    border-top: 1px solid rgba(200,162,95,.3);
    padding: 6px 6px calc(8px + env(safe-area-inset-bottom));
    justify-content: space-around; align-items: center;
  }
  .mob-nav button {
    background: transparent; border: none; color: #cbbda9; font-size: 10.5px; font-weight: 700;
    display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 4px 6px; border-radius: 10px;
    flex: 1; min-width: 0;
  }
  .mob-nav button span.mi { font-size: 20px; line-height: 1.1; }
  .mob-nav button.active { color: #f7d58b; background: rgba(200,162,95,.14); }

  .hidden { display: none !important; }
  .muted { color: var(--muted); font-size: 12.5px; font-weight: 600; }
  .mb-3 { margin-bottom: 14px; }
  .toast {
    position: fixed; bottom: 82px; inset-inline-end: 16px;
    background: var(--sidebar); color: #f7e3b7; border: 1px solid var(--gold);
    padding: 11px 16px; border-radius: 12px; font-size: 13.5px; font-weight: 700;
    box-shadow: 0 12px 30px rgba(0,0,0,.3); z-index: 2000;
  }

  /* Responsive Mobile (iOS & Android) — ZERO horizontal overflow */
  @media (max-width: 960px) {
    .app { grid-template-columns: 1fr; }
    .sidebar { display: none; }
    .mob-nav { display: flex; }
    .mob-logo { display: block; }
    .main { padding: calc(12px + env(safe-area-inset-top)) 12px calc(86px + env(safe-area-inset-bottom)); }
    .top-header { padding: 10px 12px; margin-bottom: 14px; }
    .page-title { font-size: 17px; }
    .page-sub { font-size: 11.5px; }
    .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .svc-card { min-height: 112px; padding: 14px; }
    .svc-title { font-size: 14.5px; }
    .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .grid-2, .grid-3 { grid-template-columns: 1fr; gap: 12px; }
    .detail-hero { grid-template-columns: 1fr; }
    .detail-img { width: 100%; height: 220px; }
    .card { padding: 14px; }
    .toast { inset-inline-end: 12px; inset-inline-start: 12px; text-align: center; }
  }
</style>
</head>
<body>

<!-- AUTH / FIRST-RUN SETUP SCREEN -->
<div id="authScreen" class="auth-wrap hidden">
  <div class="auth-card">
    <div class="auth-top">
      <button class="lang-btn" id="authLangBtn" type="button">EN</button>
    </div>
    <div class="auth-brand">
      <div class="brand-emblem">
        <img src="https://albariq.ae/favicon.png" alt="Al Bariq">
      </div>
      <div class="brand-title">AL BARIQ</div>
      <div class="brand-sub" data-i18n="panelSub">لوحة تحكم صاحب المتجر</div>
    </div>
    <div id="authAlert" class="alert alert-err hidden"></div>
    <div id="setupNotice" class="alert alert-warn hidden" data-i18n="setupNotice">
      أول تشغيل للوحة: اختر كلمة مرور من 6 أرقام أو أكثر للمستخدم <strong>admin</strong>.
    </div>
    <form id="authForm">
      <div class="field">
        <label for="authUser" data-i18n="username">اسم المستخدم</label>
        <input id="authUser" class="input" type="text" value="admin" autocomplete="username" required>
      </div>
      <div class="field">
        <label for="authPass" data-i18n="password">كلمة المرور (6 أرقام أو أكثر)</label>
        <input id="authPass" class="input" type="password" inputmode="numeric" minlength="6" autocomplete="current-password" required>
      </div>
      <button id="authSubmit" class="btn btn-gold w-full" type="submit" data-i18n="signIn">دخول</button>
    </form>
  </div>
</div>

<!-- MAIN APP -->
<div id="appScreen" class="app hidden">
  <!-- Desktop Sidebar -->
  <aside class="sidebar">
    <div class="sb-brand">
      <div class="brand-emblem">
        <img src="https://albariq.ae/favicon.png" alt="Al Bariq">
      </div>
      <div class="brand-title">AL BARIQ</div>
      <div class="brand-sub" data-i18n="panelSub">لوحة تحكم صاحب المتجر</div>
    </div>

    <button class="nav-btn active" data-tab="overview" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><span data-i18n="navOverview">نظرة عامة</span></button>
    <button class="nav-btn" data-tab="analytics" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></span><span data-i18n="navAnalytics">التحليلات</span></button>
    <button class="nav-btn" data-tab="products" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M9 3h6v4H9z"/><rect x="6" y="7" width="12" height="14" rx="3"/></svg></span><span data-i18n="navProducts">المنتجات والأسعار</span></button>
    <button class="nav-btn" data-tab="inventory" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M12 2l9 5-9 5-9-5 9-5z"/><path d="M3 12l9 5 9-5"/><path d="M3 17l9 5 9-5"/></svg></span><span data-i18n="navInventory">المخزون</span></button>
    <button class="nav-btn" data-tab="orders" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M6 7h12l1.5 13h-15L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></span><span data-i18n="navOrders">المبيعات والطلبات</span></button>
    <button class="nav-btn" data-tab="notifications" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg></span><span data-i18n="navNotifs">مركز الإشعارات</span><span class="nav-badge hidden" id="sbNotifCount">0</span></button>
    <button class="nav-btn" data-tab="feedback" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><span data-i18n="navFeedback">التقييمات والشكاوى</span></button>
    <button class="nav-btn" data-tab="integrations" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l2.8-2.8a5 5 0 0 0-7.1-7.1L11 4.9"/><path d="M14 11a5 5 0 0 0-7.1 0l-2.8 2.8a5 5 0 1 0 7.1 7.1l1.8-1.8"/></svg></span><span data-i18n="navIntegrations">الربط والتكامل</span></button>
    <button class="nav-btn" data-tab="settings" type="button"><span class="nav-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span><span data-i18n="navSettings">الإعدادات</span></button>

    <div class="sb-foot">
      <button class="lang-btn hidden" id="installBtn" type="button">📲 <span data-i18n="installApp">تثبيت التطبيق</span></button>
      <button class="lang-btn" id="appLangBtn" type="button">English</button>
      <button class="btn btn-ghost btn-sm" id="logoutBtn" type="button" style="background:#2b221a;color:#f3eadc;border-color:rgba(200,162,95,.25);" data-i18n="logout">تسجيل الخروج</button>
      <div class="sb-meta" id="sbUserMeta">albariq.ae/panel • admin</div>
    </div>
  </aside>

  <main class="main">
    <!-- Persistent Top Header -->
    <div class="top-header">
      <div class="hdr-left">
        <div class="mob-logo"><img src="https://albariq.ae/favicon.png" alt="Al Bariq"></div>
        <div>
          <h1 class="page-title" id="headerTitle">نظرة عامة</h1>
          <div class="page-sub" id="headerSub">ملخص مباشر وتحليلات متجر البريق للعود والبخور</div>
        </div>
      </div>
      <div class="header-actions">
        <button class="btn btn-ghost btn-sm" id="mobLangBtn" type="button">EN</button>
        <button class="bell-btn" id="bellBtn" type="button" title="Notifications">
          🔔
          <span class="bell-count hidden" id="bellCount">0</span>
        </button>
      </div>
    </div>

    <div class="notif-panel hidden" id="notifDropdown">
      <div class="notif-head">
        <strong data-i18n="notifTitle">الإشعارات والتنبيهات</strong>
        <button class="btn btn-ghost btn-sm" type="button" onclick="markAllRead()" data-i18n="markRead">تحديد الكل كمقروء</button>
      </div>
      <div class="notif-list" id="notifDropdownList"></div>
      <div style="padding:10px 14px;background:var(--soft);text-align:center;border-top:1px solid var(--line)">
        <button class="btn btn-ghost btn-sm" type="button" onclick="$('notifDropdown').classList.add('hidden');showTab('notifications');" data-i18n="viewAllNotifs">عرض الكل</button>
      </div>
    </div>

    <div id="wcBanner" class="alert alert-warn hidden"></div>

    <!-- OVERVIEW -->
    <section id="tab-overview">
      <!-- Animated Colorful Service Cards (parallel grid) -->
      <div class="service-grid">
        <button type="button" class="svc-card sc-products" onclick="showTab('products')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><rect x="44" y="12" width="32" height="18" rx="6" fill="#fff"/><rect x="30" y="34" width="60" height="72" rx="18" fill="#fff"/><circle cx="60" cy="70" r="14" fill="#d97706"/></svg>
          <div class="svc-top"><span class="svc-emoji">🧴</span><span class="svc-badge" id="scProdBadge">60</span></div>
          <div><div class="svc-title" data-i18n="navProducts">المنتجات والأسعار</div><div class="svc-desc" data-i18n="scProdDesc">إدارة الصور والأسعار</div></div>
        </button>
        <button type="button" class="svc-card sc-inventory" onclick="showTab('inventory')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><path d="M60 12L104 36V84L60 108L16 84V36L60 12Z" fill="#fff"/><path d="M60 60L104 36M60 60L16 36M60 60V108" stroke="#059669" stroke-width="6"/></svg>
          <div class="svc-top"><span class="svc-emoji">📦</span><span class="svc-badge" id="scInvBadge">0</span></div>
          <div><div class="svc-title" data-i18n="navInventory">المخزون</div><div class="svc-desc" data-i18n="scInvDesc">الكميات والتنبيهات</div></div>
        </button>
        <button type="button" class="svc-card sc-orders" onclick="showTab('orders')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><path d="M24 38H96L88 104H32L24 38Z" fill="#fff"/><path d="M42 38C42 22 78 22 78 38" stroke="#fff" stroke-width="9" stroke-linecap="round"/></svg>
          <div class="svc-top"><span class="svc-emoji">🛍️</span><span class="svc-badge" id="scOrdBadge">0</span></div>
          <div><div class="svc-title" data-i18n="navOrders">المبيعات والطلبات</div><div class="svc-desc" data-i18n="scOrdDesc">البوليصة وواتساب</div></div>
        </button>
        <button type="button" class="svc-card sc-notifs" onclick="showTab('notifications')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><path d="M60 16C40 16 28 32 28 54V76L16 90H104L92 76V54C92 32 80 16 60 16Z" fill="#fff"/><circle cx="60" cy="98" r="10" fill="#fff"/></svg>
          <div class="svc-top"><span class="svc-emoji">🔔</span><span class="svc-badge" id="scNotifBadge">0</span></div>
          <div><div class="svc-title" data-i18n="navNotifs">مركز الإشعارات</div><div class="svc-desc" data-i18n="scNotifDesc">تنبيهات فورية</div></div>
        </button>
        <button type="button" class="svc-card sc-integrations" onclick="showTab('integrations')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><circle cx="34" cy="60" r="18" fill="#fff"/><circle cx="86" cy="34" r="14" fill="#fff"/><circle cx="86" cy="86" r="14" fill="#fff"/><path d="M50 52L74 40M50 68L74 80" stroke="#fff" stroke-width="8"/></svg>
          <div class="svc-top"><span class="svc-emoji">🔌</span><span class="svc-badge">3</span></div>
          <div><div class="svc-title" data-i18n="navIntegrations">الربط والتكامل</div><div class="svc-desc" data-i18n="scIntDesc">Paymennt &amp; Quiqup</div></div>
        </button>
        <button type="button" class="svc-card sc-settings" onclick="showTab('settings')">
          <svg class="svc-art" viewBox="0 0 120 120" fill="none"><circle cx="60" cy="60" r="36" stroke="#fff" stroke-width="14" stroke-dasharray="18 12"/><circle cx="60" cy="60" r="14" fill="#fff"/></svg>
          <div class="svc-top"><span class="svc-emoji">⚙️</span><span class="svc-badge">API</span></div>
          <div><div class="svc-title" data-i18n="navSettings">الإعدادات</div><div class="svc-desc" data-i18n="scSetDesc">الحساب والأمان</div></div>
        </button>
      </div>

      <!-- Clickable KPI Counters -->
      <div class="grid-4">
        <div class="card kpi-card" onclick="showTab('products')">
          <div class="kpi-label" data-i18n="kpiTotal">إجمالي المنتجات</div>
          <div class="kpi-val" id="kTotal">—</div>
          <div class="kpi-note" id="kCatsNote"></div>
        </div>
        <div class="card kpi-card" onclick="showTab('products')">
          <div class="kpi-label" data-i18n="kpiPriced">منتجات مسعّرة</div>
          <div class="kpi-val" id="kPriced">—</div>
          <div class="kpi-note" id="kMissingNote"></div>
        </div>
        <div class="card kpi-card" onclick="showTab('inventory')">
          <div class="kpi-label" data-i18n="kpiLow">تنبيهات المخزون</div>
          <div class="kpi-val" id="kLow">—</div>
          <div class="kpi-note" data-i18n="kpiAlertSub">اضغط لفتح المخزون</div>
        </div>
        <div class="card kpi-card" onclick="showTab('orders')">
          <div class="kpi-label" data-i18n="kpiOrders">أحدث الطلبات</div>
          <div class="kpi-val" id="kOrders">—</div>
          <div class="kpi-note" id="kProcessing"></div>
        </div>
      </div>

      <!-- Analytics Charts -->
      <div class="grid-2 mb-3">
        <div class="card">
          <h3 data-i18n="chartCats">توزيع المنتجات حسب الفئة</h3>
          <div class="chart-box"><canvas id="catChart"></canvas></div>
        </div>
        <div class="card">
          <h3 data-i18n="chartReadiness">حالة التسعير والمخزون</h3>
          <div class="chart-box"><canvas id="healthChart"></canvas></div>
        </div>
      </div>

      <div class="grid-2">
        <div class="card kpi-card" onclick="showTab('orders')">
          <h3 data-i18n="recentOrdersTitle">أحدث الطلبات (اضغط للفتح)</h3>
          <div class="table-wrap">
            <table>
              <thead><tr><th data-i18n="colOrder">الطلب</th><th data-i18n="colCustomer">العميل</th><th data-i18n="colTotal">الإجمالي</th><th data-i18n="colStatus">الحالة</th></tr></thead>
              <tbody id="recentOrdersBody"></tbody>
            </table>
          </div>
        </div>
        <div class="card">
          <h3 data-i18n="activeIntegrations">حالة الشركات المرتبطة</h3>
          <table><tbody id="overviewIntBody"></tbody></table>
          <button class="btn btn-ghost btn-sm" type="button" style="margin-top:12px" onclick="showTab('integrations')" data-i18n="manageInt">إدارة الربط ←</button>
        </div>
      </div>
    </section>

    <!-- ANALYTICS -->
    <section id="tab-analytics" class="hidden">
      <div class="grid-4">
        <div class="card"><div class="kpi-label" data-i18n="kpiTotal">إجمالي المنتجات</div><div class="kpi-val" id="anTotal">—</div><div class="kpi-note" id="anCatsNote"></div></div>
        <div class="card"><div class="kpi-label" data-i18n="kpiPriced">منتجات مسعّرة</div><div class="kpi-val" id="anPriced">—</div><div class="kpi-note" id="anMissingNote"></div></div>
        <div class="card"><div class="kpi-label" data-i18n="anSalesLbl">إجمالي المبيعات</div><div class="kpi-val" id="anSales">—</div><div class="kpi-note">AED</div></div>
        <div class="card"><div class="kpi-label" data-i18n="kpiOrders">أحدث الطلبات</div><div class="kpi-val" id="anOrders">—</div><div class="kpi-note" id="anOrdersNote"></div></div>
      </div>
      <div class="grid-2 mb-3">
        <div class="card"><h3 data-i18n="chartCats">توزيع المنتجات حسب الفئة</h3><div class="chart-box"><canvas id="anCatChart"></canvas></div></div>
        <div class="card"><h3 data-i18n="chartReadiness">حالة التسعير والمخزون</h3><div class="chart-box"><canvas id="anHealthChart"></canvas></div></div>
      </div>
      <div class="card">
        <h3 data-i18n="catBreakdown">نسب الفئات في المتجر</h3>
        <div id="catProgressList"></div>
      </div>
    </section>

    <!-- PRODUCTS -->
    <section id="tab-products" class="hidden">
      <div class="card mb-3">
        <div class="toolbar" style="justify-content:space-between">
          <div class="toolbar">
            <input id="prodSearch" class="input" type="search" data-i18n-placeholder="searchPlaceholder" placeholder="ابحث باسم العطر أو الباركود..." style="width:220px">
            <select id="prodStockFilter" class="select" style="width:140px">
              <option value="" data-i18n="allStock">كل الحالات</option>
              <option value="instock" data-i18n="inStock">متوفر</option>
              <option value="outofstock" data-i18n="outStock">نفد</option>
            </select>
            <button class="btn btn-primary btn-sm" id="prodFilterBtn" type="button" data-i18n="searchBtn">بحث</button>
          </div>
          <div class="toolbar">
            <button class="btn btn-ghost btn-sm" id="syncMediaBtn" type="button" data-i18n="syncMedia">🖼️ مزامنة الصور</button>
            <button class="btn btn-ghost btn-sm" id="addProductBtn" type="button" data-i18n="addProduct">+ منتج جديد</button>
            <button class="btn btn-gold btn-sm" id="saveAllPricesBtn" type="button" data-i18n="saveAll">حفظ الأسعار ✓</button>
          </div>
        </div>
      </div>
      <div class="cat-chips" id="catChips"></div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th data-i18n="colProduct">المنتج</th>
                <th data-i18n="colBarcode">الباركود</th>
                <th data-i18n="colCategory">الفئة</th>
                <th data-i18n="colPrice">السعر</th>
                <th data-i18n="colSale">التخفيض</th>
                <th data-i18n="colActions">إجراءات</th>
              </tr>
            </thead>
            <tbody id="productsBody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- INVENTORY -->
    <section id="tab-inventory" class="hidden">
      <div class="toolbar mb-3" style="justify-content:flex-end">
        <button class="btn btn-ghost btn-sm" id="refreshInvBtn" type="button" data-i18n="refresh">تحديث</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th data-i18n="colProduct">المنتج</th>
                <th data-i18n="colBarcode">الباركود</th>
                <th data-i18n="colQty">الكمية</th>
                <th data-i18n="colStatus">الحالة</th>
                <th data-i18n="colAction">حفظ</th>
              </tr>
            </thead>
            <tbody id="inventoryBody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ORDERS -->
    <section id="tab-orders" class="hidden">
      <div class="card mb-3">
        <div class="toolbar" style="justify-content:space-between">
          <select id="orderStatusFilter" class="select" style="width:180px">
            <option value="any" data-i18n="allOrders">كل الطلبات</option>
            <option value="processing">Processing</option>
            <option value="pending">Pending</option>
            <option value="on-hold">On hold</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
            <option value="refunded">Refunded</option>
          </select>
          <button class="btn btn-ghost btn-sm" id="refreshOrdersBtn" type="button" data-i18n="refresh">تحديث</button>
        </div>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th data-i18n="colOrder">الطلب</th>
                <th data-i18n="colRefTrack">المرجع / التتبع</th>
                <th data-i18n="colCustomer">العميل</th>
                <th data-i18n="colPayShip">الدفع / الشحن</th>
                <th data-i18n="colTotal">الإجمالي</th>
                <th data-i18n="colStatus">الحالة</th>
                <th data-i18n="colPrint">الطباعة</th>
                <th data-i18n="colActions">إجراءات</th>
              </tr>
            </thead>
            <tbody id="ordersBody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- NOTIFICATIONS & ERROR DIAGNOSTICS -->
    <section id="tab-notifications" class="hidden">
      <div class="card" style="margin-bottom:16px">
        <div class="toolbar" style="justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:8px">
          <h3 style="margin:0" data-i18n="errCardTitle">🚨 الأخطاء والتشخيص (الدفع • الشحن • تجربة العميل)</h3>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button class="btn btn-primary btn-sm" type="button" onclick="runDiagnostics()" data-i18n="runDiagBtn">🔍 فحص الربط الآن</button>
            <button class="btn btn-ghost btn-sm" type="button" onclick="clearResolvedErrors()" data-i18n="clearResolvedBtn">🧹 مسح المحلول</button>
          </div>
        </div>
        <div class="toolbar" style="gap:8px;margin-bottom:14px;flex-wrap:wrap" id="errFilterBar">
          <button class="btn btn-primary btn-sm" type="button" data-err-cat="all" onclick="loadErrorLogs('all')"><span data-i18n="errCatAll">الكل</span> (<span id="errCntAll">0</span>)</button>
          <button class="btn btn-ghost btn-sm" type="button" data-err-cat="payment" onclick="loadErrorLogs('payment')"><span data-i18n="errCatPay">💳 أوبشن أخطاء الدفع</span> (<span id="errCntPay">0</span>)</button>
          <button class="btn btn-ghost btn-sm" type="button" data-err-cat="shipping" onclick="loadErrorLogs('shipping')"><span data-i18n="errCatShip">🚚 أوبشن أخطاء الشحن</span> (<span id="errCntShip">0</span>)</button>
          <button class="btn btn-ghost btn-sm" type="button" data-err-cat="ux" onclick="loadErrorLogs('ux')"><span data-i18n="errCatUx">👤 تجربة العميل</span> (<span id="errCntUx">0</span>)</button>
        </div>
        <div id="diagResultInline"></div>
        <div id="errorLogsList"></div>
      </div>

      <div class="card">
        <div class="toolbar" style="justify-content:space-between;margin-bottom:14px">
          <h3 style="margin:0" data-i18n="notifTitle">الإشعارات والتنبيهات</h3>
          <button class="btn btn-ghost btn-sm" type="button" onclick="markAllRead()" data-i18n="markRead">تحديد الكل كمقروء</button>
        </div>
        <div id="notifFullList"></div>
      </div>
    </section>

    <!-- REVIEWS & COMPLAINTS -->
    <section id="tab-feedback" class="hidden">
      <div class="grid-2">
        <div class="card">
          <div class="toolbar" style="justify-content:space-between;margin-bottom:12px">
            <h3 style="margin:0" data-i18n="reviewsTitle">تقييمات العملاء</h3>
            <button class="btn btn-ghost btn-sm" type="button" onclick="loadFeedback()" data-i18n="refresh">تحديث</button>
          </div>
          <div id="adminReviewsList"></div>
        </div>
        <div class="card">
          <h3 style="margin:0 0 12px" data-i18n="complaintsTitle">الشكاوى والاقتراحات</h3>
          <div id="adminComplaintsList"></div>
        </div>
      </div>
    </section>

    <!-- INTEGRATIONS -->
    <section id="tab-integrations" class="hidden">
      <div class="card" style="margin-bottom:16px">
        <div class="toolbar" style="justify-content:space-between;flex-wrap:wrap;gap:8px">
          <div>
            <h3 style="margin:0 0 4px" data-i18n="diagCardTitle">🔍 فحص الربط المباشر (الدفع والشحن والمتجر)</h3>
            <div class="muted" data-i18n="diagCardDesc">يفحص مفاتيح Paymennt، مناطق الشحن و Quiqup، واتصال WooCommerce ويعطيك خطوة التصحيح فوراً.</div>
          </div>
          <button class="btn btn-primary btn-sm" type="button" onclick="runDiagnostics()" data-i18n="runDiagBtn">فحص الربط الآن</button>
        </div>
        <div id="diagReportBox" style="margin-top:12px"></div>
      </div>
      <div class="grid-3" id="integrationsGrid"></div>
    </section>

    <!-- SETTINGS -->
    <section id="tab-settings" class="hidden">
      <div class="grid-2">
        <div class="card">
          <h3 data-i18n="wcConnTitle">ربط متجر WooCommerce</h3>
          <div id="wcConnMsg" class="alert hidden"></div>
          <form id="wcSettingsForm">
            <div class="field"><label data-i18n="storeUrl">رابط المتجر</label><input id="wcUrl" class="input" type="url" value="https://albariq.ae" required></div>
            <div class="field"><label>Consumer Key (ck_...)</label><input id="wcKey" class="input" type="text" placeholder="ck_..." required></div>
            <div class="field"><label>Consumer Secret (cs_...)</label><input id="wcSecret" class="input" type="password" placeholder="cs_..." required></div>
            <button class="btn btn-gold" type="submit" data-i18n="saveAndTest">حفظ واختبار الاتصال</button>
          </form>
        </div>
        <div class="card">
          <h3 data-i18n="changePassTitle">تغيير كلمة مرور اللوحة</h3>
          <div id="passMsg" class="alert hidden"></div>
          <form id="passForm">
            <div class="field"><label data-i18n="currentPass">كلمة المرور الحالية</label><input id="curPass" class="input" type="password" required></div>
            <div class="field"><label data-i18n="newPass">كلمة المرور الجديدة (6 أرقام أو أكثر)</label><input id="newPass" class="input" type="password" minlength="6" required></div>
            <button class="btn btn-primary" type="submit" data-i18n="updatePass">تحديث كلمة المرور</button>
          </form>
          <hr style="border:none;border-top:1px solid var(--line);margin:16px 0">
          <h4 style="margin:0 0 8px;font-size:14px">🚚 إعدادات التوصيل المجاني</h4>
          <div class="grid-3" style="grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:8px">
            <div class="field" style="margin:0"><label style="font-size:11.5px">حد المجاني (AED)</label><input id="cfgFreeShip" class="input" type="number" min="0" value="500"></div>
            <div class="field" style="margin:0"><label style="font-size:11.5px">عادي (AED)</label><input id="cfgStdShip" class="input" type="number" min="0" value="20"></div>
            <div class="field" style="margin:0"><label style="font-size:11.5px">سريع (AED)</label><input id="cfgExpShip" class="input" type="number" min="0" value="35"></div>
          </div>
          <button class="btn btn-gold btn-sm w-full" id="saveShipRulesBtn" type="button" style="margin-bottom:12px">حفظ إعدادات التوصيل ✓</button>
          <button class="btn btn-ghost w-full" id="exportBackupBtn" type="button" style="margin-bottom:10px" data-i18n="exportBackup">⬇️ تصدير نسخة احتياطية كاملة (JSON)</button>
          <button class="btn btn-danger w-full" id="mobLogoutBtn" type="button" data-i18n="logout">تسجيل الخروج</button>
        </div>
      </div>
    </section>
  </main>
</div>

<!-- Mobile Bottom Navigation Bar -->
<nav class="mob-nav" id="mobNav">
  <button type="button" class="active" data-tab="overview"><span class="mi">🏠</span><span data-i18n="mbHome">الرئيسية</span></button>
  <button type="button" data-tab="analytics"><span class="mi">📈</span><span data-i18n="mbAnalytics">التحليلات</span></button>
  <button type="button" data-tab="products"><span class="mi">🧴</span><span data-i18n="mbProd">المنتجات</span></button>
  <button type="button" data-tab="orders"><span class="mi">🛍️</span><span data-i18n="mbOrd">الطلبات</span></button>
  <button type="button" data-tab="integrations"><span class="mi">🔌</span><span data-i18n="mbInt">الربط</span></button>
</nav>

<!-- Integration Config Modal (Paymennt / Quiqup / WhatsApp) -->
<div id="intModal" class="modal-bg hidden">
  <div class="modal" style="max-width:540px">
    <div class="modal-head">
      <h3 id="intModalTitle">Integration Settings</h3>
      <button class="btn btn-ghost btn-sm" type="button" onclick="$('intModal').classList.add('hidden')">✕</button>
    </div>
    <form id="intConfigForm">
      <input type="hidden" id="intCfgId">
      <div id="intCfgFields"></div>
      <div class="toolbar" style="justify-content:flex-end;margin-top:14px">
        <button class="btn btn-ghost" type="button" onclick="$('intModal').classList.add('hidden')" data-i18n="cancel">إلغاء</button>
        <button class="btn btn-gold" type="submit" data-i18n="save">حفظ الإعدادات ✓</button>
      </div>
    </form>
  </div>
</div>

<!-- Product Detail Modal -->
<div id="detailModal" class="modal-bg hidden">
  <div class="modal">
    <div class="modal-head">
      <h3 data-i18n="detailTitle">تفاصيل المنتج</h3>
      <button class="btn btn-ghost btn-sm" type="button" onclick="$('detailModal').classList.add('hidden')">✕</button>
    </div>
    <div id="detailContent"></div>
  </div>
</div>

<!-- Add / Edit Product Modal (ALWAYS Bilingual AR + EN!) -->
<div id="productModal" class="modal-bg hidden">
  <div class="modal">
    <div class="modal-head">
      <h3 id="modalTitle">Edit Product</h3>
      <button class="btn btn-ghost btn-sm" id="closeModalBtn" type="button">✕</button>
    </div>
    <form id="modalForm">
      <input type="hidden" id="mId">
      <div class="upload-box">
        <img id="mImagePreview" class="upload-preview" src="https://albariq.ae/favicon.png" alt="">
        <div style="flex:1;min-width:0">
          <div style="font-size:13px;font-weight:800;margin-bottom:5px" data-i18n="uploadTitle">صورة المنتج</div>
          <label class="btn btn-gold btn-sm" style="cursor:pointer">
            📷 <span id="uploadBtnTxt" data-i18n="uploadImgBtn">رفع صورة من الجهاز</span>
            <input id="mImageFile" type="file" accept="image/jpeg,image/png,image/webp,image/gif" style="display:none">
          </label>
        </div>
      </div>
      <div class="grid-2">
        <div class="field"><label>الاسم بالعربية *</label><input id="mNameAr" class="input" dir="rtl" placeholder="مثال: عطر روزا" required></div>
        <div class="field"><label>Name in English *</label><input id="mNameEn" class="input" dir="ltr" placeholder="e.g. Rosa EDP" required></div>
      </div>
      <div class="grid-2">
        <div class="field"><label data-i18n="colPrice">السعر (AED)</label><input id="mPrice" class="input" type="number" step="0.01" min="0"></div>
        <div class="field"><label data-i18n="colSale">سعر التخفيض</label><input id="mSale" class="input" type="number" step="0.01" min="0"></div>
      </div>
      <div class="grid-2">
        <div class="field"><label>الوصف بالعربية</label><textarea id="mDescAr" class="textarea" rows="2" dir="rtl"></textarea></div>
        <div class="field"><label>Description (EN)</label><textarea id="mDescEn" class="textarea" rows="2" dir="ltr"></textarea></div>
      </div>
      <details class="adv-details">
        <summary data-i18n="advOptions">⚙️ خيارات متقدمة (الفئة، المخزون، SKU، الوزن، رابط الصورة)</summary>
        <div class="grid-2">
          <div class="field"><label data-i18n="colCategory">الفئة</label><select id="mCategory" class="select"></select></div>
          <div class="field"><label>SKU</label><input id="mSku" class="input" dir="ltr"></div>
        </div>
        <div class="grid-2">
          <div class="field"><label data-i18n="colQty">الكمية</label><input id="mQty" class="input" type="number" min="0"></div>
          <div class="field"><label data-i18n="colStatus">الحالة</label><select id="mStockStatus" class="select"><option value="instock" data-i18n="inStock">متوفر</option><option value="outofstock" data-i18n="outStock">نفد</option></select></div>
        </div>
        <div class="grid-2">
          <div class="field"><label data-i18n="weightKg">الوزن (kg)</label><input id="mWeight" class="input" type="number" step="0.01" min="0"></div>
          <div class="field"><label data-i18n="imgUrl">رابط الصورة</label><input id="mImageUrl" class="input" dir="ltr" placeholder="https://albariq.ae/..."></div>
        </div>
      </details>
      <div class="toolbar" style="justify-content:flex-end;padding-top:6px">
        <button class="btn btn-ghost" type="button" id="cancelModalBtn" data-i18n="cancel">إلغاء</button>
        <button class="btn btn-gold" type="submit" data-i18n="save">حفظ</button>
      </div>
    </form>
  </div>
</div>

<!-- Waybill Print Modal -->
<div id="waybillModal" class="modal-bg hidden">
  <div class="modal" style="max-width:520px">
    <div class="modal-head no-print">
      <h3 data-i18n="waybillTitle">بوليصة الشحن — Al Bariq</h3>
      <button class="btn btn-ghost btn-sm" id="closeWaybillBtn" type="button">✕</button>
    </div>
    <div id="waybillContent" class="waybill-sheet"></div>
    <div class="toolbar no-print" style="justify-content:flex-end;margin-top:14px">
      <button class="btn btn-ghost" type="button" id="cancelWaybillBtn" data-i18n="cancel">إغلاق</button>
      <button class="btn btn-gold" type="button" id="confirmPrintBtn" data-i18n="printNow">🖨️ طباعة البوليصة</button>
    </div>
  </div>
</div>

<div id="toast" class="toast hidden"></div>

<script>
const I18N = {
  ar: {
    panelSub: 'لوحة تحكم صاحب المتجر', setupNotice: 'أول تشغيل للوحة: اختر كلمة مرور من 6 أرقام أو أكثر للمستخدم <strong>admin</strong>.',
    username: 'اسم المستخدم', password: 'كلمة المرور (6 أرقام أو أكثر)', signIn: 'دخول', createPass: 'حفظ والدخول', logout: 'تسجيل الخروج',
    installApp: 'تثبيت التطبيق',
    uploadTitle: 'صورة المنتج', uploadImgBtn: 'رفع صورة من الجهاز', uploadingImg: 'جاري الرفع...', advOptions: '⚙️ خيارات متقدمة (الفئة، المخزون، SKU، الوزن، رابط الصورة)', exportBackup: '⬇️ تصدير نسخة احتياطية كاملة (JSON)',
    navOverview: 'نظرة عامة', navAnalytics: 'التحليلات', navProducts: 'المنتجات والأسعار', navInventory: 'المخزون', navOrders: 'المبيعات والطلبات',
    navNotifs: 'مركز الإشعارات', navFeedback: 'التقييمات والشكاوى', navIntegrations: 'الربط والتكامل', navSettings: 'الإعدادات',
    feedbackSub: 'الموافقة على التقييمات قبل ظهورها للزوار ومتابعة الشكاوى', reviewsTitle: 'تقييمات العملاء', complaintsTitle: 'الشكاوى والاقتراحات',
    mbHome: 'الرئيسية', mbAnalytics: 'التحليلات', mbProd: 'المنتجات', mbInv: 'المخزون', mbOrd: 'الطلبات', mbInt: 'الربط', mbSet: 'الإعدادات',
    analyticsSub: 'تحليلات تفصيلية للفئات والتسعير والمخزون والمبيعات', anSalesLbl: 'إجمالي المبيعات', catBreakdown: 'نسب الفئات في المتجر',
    cfgBtn: '⚙️ إعدادات الربط / API', modeLive: 'Live (مباشر)', modeTest: 'Test (تجريبي)',
    scProdDesc: 'إدارة الصور والأسعار', scInvDesc: 'الكميات والتنبيهات', scOrdDesc: 'البوليصة وواتساب',
    scNotifDesc: 'تنبيهات فورية', scIntDesc: 'Paymennt & Quiqup', scSetDesc: 'الحساب والأمان',
    overviewSub: 'تحليلات مباشرة وبطاقات سريعة لمتجر البريق', prodSub: 'اضغط على أي منتج لعرض صورته وتفاصيله، أو عدّل السعر مباشرة',
    invSub: 'اضبط الكميات المتوفرة وحالة التوفر', ordersSub: 'متابعة الطلبات، طباعة البوليصة، وإرسال واتساب للعميل',
    notifSub: 'تنبيهات الطلبات الجديدة والمخزون', intSub: 'تحكم في فصل أو إعادة ربط الشركات', settingsSub: 'ربط WooCommerce وتغيير كلمة المرور',
    notifTitle: 'الإشعارات والتنبيهات', markRead: 'تحديد الكل كمقروء', viewAllNotifs: 'عرض الكل', refresh: 'تحديث',
    kpiTotal: 'إجمالي المنتجات', kpiPriced: 'منتجات مسعّرة', kpiLow: 'تنبيهات المخزون', kpiAlertSub: 'اضغط لفتح المخزون',
    kpiOrders: 'أحدث الطلبات', chartCats: 'توزيع المنتجات حسب الفئة', chartReadiness: 'حالة التسعير والمخزون',
    recentOrdersTitle: 'أحدث الطلبات (اضغط للفتح)', activeIntegrations: 'حالة الشركات المرتبطة', manageInt: 'إدارة الربط ←',
    searchPlaceholder: 'ابحث باسم العطر أو الباركود...', searchBtn: 'بحث', syncMedia: '🖼️ مزامنة الصور',
    addProduct: '+ منتج جديد', saveAll: 'حفظ الأسعار ✓', allCats: 'الكل', allStock: 'كل الحالات', allOrders: 'كل الطلبات',
    colProduct: 'المنتج', colBarcode: 'الباركود', colCategory: 'الفئة', colPrice: 'السعر', colSale: 'التخفيض',
    colStatus: 'الحالة', colAction: 'حفظ', colQty: 'الكمية', colOrder: 'الطلب', colRefTrack: 'المرجع / التتبع',
    colCustomer: 'العميل', colPayShip: 'الدفع / الشحن', colTotal: 'الإجمالي', colPrint: 'الطباعة', colActions: 'إجراءات',
    inStock: 'متوفر', outStock: 'نفد', missingPrice: 'بانتظار السعر', save: 'حفظ', edit: 'تعديل', del: 'حذف', cancel: 'إلغاء',
    saved: 'تم الحفظ بنجاح ✓', deleted: 'تم حذف المنتج نهائياً ✓', confirmDelete: 'هل أنت متأكد من حذف هذا المنتج نهائياً؟',
    noChanges: 'لا توجد أسعار معدّلة', weightKg: 'الوزن (kg)', imgUrl: 'رابط الصورة',
    wcConnTitle: 'ربط متجر WooCommerce', storeUrl: 'رابط المتجر', saveAndTest: 'حفظ واختبار الاتصال',
    changePassTitle: 'تغيير كلمة مرور اللوحة', currentPass: 'كلمة المرور الحالية', newPass: 'كلمة المرور الجديدة (6+)', updatePass: 'تحديث كلمة المرور',
    wcNotConfigured: 'اللوحة غير مربوطة بـ WooCommerce بعد. افتح الإعدادات وأدخل مفاتيح API.',
    noData: 'لا توجد بيانات حالياً.', noOrders: 'لا توجد طلبات فعلية بعد — فور وصول طلب سيظهر هنا مع البوليصة وواتساب.',
    editProduct: 'تعديل المنتج (عربي + إنجليزي)', newProduct: 'إضافة منتج جديد (عربي + إنجليزي)', detailTitle: 'تفاصيل المنتج',
    processingLabel: 'قيد التجهيز', toggle: 'English',
    statusConnected: 'متصل وفعّال', statusPending: 'بانتظار المفاتيح', statusDisconnected: 'مفصول',
    disconnectBtn: 'فصل الشركة', reconnectBtn: 'إعادة الربط',
    disconnectedMsg: 'تم فصل الشركة', connectedMsg: 'تم إعادة الربط ✓',
    printWaybill: 'طباعة', sendWhatsapp: 'واتساب', printedLabel: 'طُبعت', waybillTitle: 'بوليصة الشحن — Al Bariq', printNow: '🖨️ طباعة البوليصة',
    refPlaceholder: 'الرقم المرجعي', trackPlaceholder: 'رقم التتبع',
    diagCardTitle: '🔍 فحص الربط المباشر (الدفع والشحن والمتجر)',
    diagCardDesc: 'يفحص مفاتيح Paymennt، مناطق الشحن و Quiqup، واتصال WooCommerce ويعطيك خطوة التصحيح فوراً.',
    runDiagBtn: '🔍 فحص الربط الآن', clearResolvedBtn: '🧹 مسح المحلول',
    errCardTitle: '🚨 الأخطاء والتشخيص (الدفع • الشحن • تجربة العميل)',
    errCatAll: 'الكل', errCatPay: '💳 أوبشن أخطاء الدفع', errCatShip: '🚚 أوبشن أخطاء الشحن', errCatUx: '👤 تجربة العميل',
    noErrorsMsg: '✅ لا توجد أخطاء مسجّلة في هذا القسم حالياً.',
    diagChecking: 'جاري فحص الدفع والشحن والمتجر...', diagErr: 'تعذر إجراء الفحص',
    diagWorking: 'شغال ✓', diagNeedsFix: 'يحتاج مراجعة ✕',
    diagReadyMsg: '✅ المتجر جاهز لاستقبال طلب تجريبي الآن.',
    diagNotReadyMsg: '⚠️ أصلح البنود الحمراء أولاً قبل تجربة الطلب.',
    reasonLbl: 'السبب:', fixStepLbl: 'خطوة التصحيح:', markResolvedBtn: 'تم الحل ✓', resolvedLbl: 'تم الحل ✓',
    wooLabel: '🛒 متجر WooCommerce', payLabel: '💳 بوابة الدفع Paymennt', quiqupLabel: '🚚 شركة الشحن Quiqup',
  },
  en: {
    panelSub: 'Store Owner Dashboard', setupNotice: 'First run: choose a password (6+ digits) for <strong>admin</strong>.',
    username: 'Username', password: 'Password (6+ digits)', signIn: 'Sign In', createPass: 'Save & Sign In', logout: 'Sign Out',
    installApp: 'Install App',
    uploadTitle: 'Product Image', uploadImgBtn: 'Upload Photo', uploadingImg: 'Uploading...', advOptions: '⚙️ Advanced (Category, Stock, SKU, Weight, URL)', exportBackup: '⬇️ Export Full Backup (JSON)',
    navOverview: 'Overview', navAnalytics: 'Analytics', navProducts: 'Products & Prices', navInventory: 'Inventory', navOrders: 'Sales & Orders',
    navNotifs: 'Notifications', navFeedback: 'Reviews & Complaints', navIntegrations: 'Integrations', navSettings: 'Settings',
    feedbackSub: 'Approve reviews before visitors see them and resolve complaints', reviewsTitle: 'Customer Reviews', complaintsTitle: 'Complaints & Suggestions',
    mbHome: 'Home', mbAnalytics: 'Analytics', mbProd: 'Products', mbInv: 'Stock', mbOrd: 'Orders', mbInt: 'Apps', mbSet: 'Settings',
    analyticsSub: 'Detailed analytics for categories, pricing, stock, and sales', anSalesLbl: 'Total Sales', catBreakdown: 'Category Share',
    cfgBtn: '⚙️ API & Settings', modeLive: 'Live', modeTest: 'Test / Sandbox',
    scProdDesc: 'Photos & prices', scInvDesc: 'Stock & alerts', scOrdDesc: 'Waybill & WhatsApp',
    scNotifDesc: 'Live alerts', scIntDesc: 'Paymennt & Quiqup', scSetDesc: 'Account & security',
    overviewSub: 'Live analytics and quick actions for Al Bariq', prodSub: 'Click any product for photo & full details, or edit prices inline',
    invSub: 'Manage stock quantities and availability', ordersSub: 'Track orders, print waybills, and send WhatsApp confirmations',
    notifSub: 'Alerts for orders and low stock', intSub: 'Connect or disconnect providers', settingsSub: 'WooCommerce API and panel password',
    diagCardTitle: '🔍 Live Integration Diagnostics (Payment, Shipping & Store)',
    diagCardDesc: 'Tests Paymennt API keys, WooCommerce shipping zones & Quiqup, and store connectivity with actionable fix steps.',
    runDiagBtn: '🔍 Run Live Check', clearResolvedBtn: '🧹 Clear Resolved',
    errCardTitle: '🚨 Errors & Diagnostics (Payment • Shipping • Customer UX)',
    errCatAll: 'All', errCatPay: '💳 Payment Errors', errCatShip: '🚚 Shipping Errors', errCatUx: '👤 Customer UX',
    noErrorsMsg: '✅ No errors recorded in this category.',
    diagChecking: 'Checking Payment, Shipping & Store...', diagErr: 'Could not run diagnostics',
    diagWorking: 'Working ✓', diagNeedsFix: 'Needs Attention ✕',
    diagReadyMsg: '✅ Store is ready to receive a test order now.',
    diagNotReadyMsg: '⚠️ Fix the red items first before testing an order.',
    reasonLbl: 'Reason:', fixStepLbl: 'Fix Step:', markResolvedBtn: 'Mark Resolved ✓', resolvedLbl: 'Resolved ✓',
    wooLabel: '🛒 WooCommerce Store', payLabel: '💳 Paymennt Gateway', quiqupLabel: '🚚 Quiqup Shipping',
    notifTitle: 'Notifications & Alerts', markRead: 'Mark all read', viewAllNotifs: 'View all', refresh: 'Refresh',
    kpiTotal: 'Total Products', kpiPriced: 'Priced Products', kpiLow: 'Stock Alerts', kpiAlertSub: 'Click to open stock',
    kpiOrders: 'Recent Orders', chartCats: 'Products by Category', chartReadiness: 'Pricing & Stock Health',
    recentOrdersTitle: 'Recent Orders (click to open)', activeIntegrations: 'Connected Providers', manageInt: 'Manage →',
    searchPlaceholder: 'Search perfume or barcode...', searchBtn: 'Search', syncMedia: '🖼️ Sync Photos',
    addProduct: '+ New Product', saveAll: 'Save Prices ✓', allCats: 'All', allStock: 'All Stock', allOrders: 'All Orders',
    colProduct: 'Product', colBarcode: 'Barcode', colCategory: 'Category', colPrice: 'Price', colSale: 'Sale',
    colStatus: 'Status', colAction: 'Save', colQty: 'Qty', colOrder: 'Order', colRefTrack: 'Ref / Tracking',
    colCustomer: 'Customer', colPayShip: 'Payment / Shipping', colTotal: 'Total', colPrint: 'Print', colActions: 'Actions',
    inStock: 'In Stock', outStock: 'Out', missingPrice: 'awaiting price', save: 'Save', edit: 'Edit', del: 'Delete', cancel: 'Close',
    saved: 'Saved successfully ✓', deleted: 'Product permanently deleted ✓', confirmDelete: 'Permanently delete this product?',
    noChanges: 'No modified prices', weightKg: 'Weight (kg)', imgUrl: 'Image URL',
    wcConnTitle: 'WooCommerce Connection', storeUrl: 'Store URL', saveAndTest: 'Save & Test',
    changePassTitle: 'Change Panel Password', currentPass: 'Current Password', newPass: 'New Password (6+)', updatePass: 'Update Password',
    wcNotConfigured: 'Not connected to WooCommerce yet. Open Settings and enter API keys.',
    noData: 'No data yet.', noOrders: 'No live orders yet — new orders appear here with waybill & WhatsApp.',
    editProduct: 'Edit Product (AR + EN)', newProduct: 'Add New Product (AR + EN)', detailTitle: 'Product Details',
    processingLabel: 'processing', toggle: 'العربية',
    statusConnected: 'Connected', statusPending: 'Awaiting Keys', statusDisconnected: 'Disconnected',
    disconnectBtn: 'Disconnect', reconnectBtn: 'Reconnect',
    disconnectedMsg: 'Provider disconnected', connectedMsg: 'Provider reconnected ✓',
    printWaybill: 'Print', sendWhatsapp: 'WhatsApp', printedLabel: 'Printed', waybillTitle: 'Shipping Waybill — Al Bariq', printNow: '🖨️ Print Waybill',
    refPlaceholder: 'Reference #', trackPlaceholder: 'Tracking #',
  }
};

const INTEGRATIONS_META = [
  { id: 'paymennt', icon: '💳', name: 'Paymennt',
    arDesc: 'بوابة الدفع الإلكتروني بالبطاقات داخل الإمارات (Visa / Mastercard / Apple Pay).',
    enDesc: 'UAE card payment gateway (Visa / Mastercard / Apple Pay).',
    arMeta: 'الوضع: Testing • بانتظار مفاتيح API', enMeta: 'Mode: Testing • awaiting API keys' },
  { id: 'quiqup', icon: '🚚', name: 'Quiqup',
    arDesc: 'شركة الشحن والتوصيل السريع (Same Day & Next Day) من فرع المجاز 2 — الشارقة.',
    enDesc: 'Express last-mile delivery (Same Day & Next Day) from Al Majaz 2, Sharjah.',
    arMeta: 'عنوان الاستلام: Al Majaz 2, Sharjah', enMeta: 'Pickup: Al Majaz 2, Sharjah' },
  { id: 'whatsapp', icon: '💬', name: 'WhatsApp Alerts',
    arDesc: 'رسائل تأكيد الطلبات للعملاء والتنبيهات المباشرة عبر واتساب المتجر.',
    enDesc: 'Direct WhatsApp order confirmations and customer alerts.',
    arMeta: 'تأكيد فوري بالطلب ورقم التتبع', enMeta: 'Instant confirmation with tracking' },
];

let state = {
  lang: localStorage.getItem('albariq_lang') || 'ar',
  currentTab: 'overview', activeCat: '', csrf: '', username: 'admin',
  needsSetup: false, wcConfigured: false,
  categories: [], products: [], orders: [],
  dirtyPrices: {}, printedOrders: {}, orderTracking: {},
  integrations: {
    paymennt: { connected: true, status_key: 'pendingKeys' },
    quiqup: { connected: true, status_key: 'connected' },
    whatsapp: { connected: true, status_key: 'connected' },
  },
  readNotifIds: JSON.parse(localStorage.getItem('albariq_read_notifs') || '[]'),
  liveNotifs: [], activeWaybillOrderId: null,
};

let catChartObj = null;
let healthChartObj = null;
let deferredInstallPrompt = null;

const $ = (id) => document.getElementById(id);
const t = (k) => (I18N[state.lang] && I18N[state.lang][k]) || k;
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const decodeHtml = (s) => { const el = document.createElement('textarea'); el.innerHTML = String(s ?? ''); return el.value; };
const skuFor = (p) => p.sku ? p.sku : ('ABQ-' + String(p.id).padStart(4, '0'));

function getMeta(p, key) {
  const arr = Array.isArray(p.meta_data) ? p.meta_data : [];
  const hit = arr.find(m => m.key === key);
  return hit ? String(hit.value || '') : '';
}
function prodImage(p) {
  return (p.images && p.images[0] && p.images[0].src) || getMeta(p, '_albariq_image_url') || 'https://albariq.ae/favicon.png';
}
function prodNameAr(p) { return getMeta(p, '_albariq_name_ar'); }
function prodNameEn(p) { return getMeta(p, '_albariq_name_en') || p.name || ''; }

function toast(msg) {
  const el = $('toast'); el.textContent = msg; el.classList.remove('hidden');
  clearTimeout(window.__toastTimer); window.__toastTimer = setTimeout(() => el.classList.add('hidden'), 2600);
}

async function api(action, opts = {}) {
  const method = opts.method || 'GET';
  const query = opts.query ? '&' + new URLSearchParams(opts.query).toString() : '';
  const headers = {};
  if (method !== 'GET') { headers['Content-Type'] = 'application/json'; headers['X-CSRF-Token'] = state.csrf; }
  const res = await fetch(`api.php?action=${encodeURIComponent(action)}${query}`, {
    method, headers, body: opts.body ? JSON.stringify(opts.body) : undefined, credentials: 'same-origin', cache: 'no-store',
  });
  const data = await res.json();
  if (!res.ok && !data.error) data.error = 'HTTP ' + res.status;
  return { ok: res.ok && data.ok !== false, status: res.status, data };
}

/* Auto-refresh installed app when returning from background */
document.addEventListener('visibilitychange', () => {
  if (!document.hidden && state.authenticated && state.wcConfigured) {
    state._dashCache = null;
    if (state.currentTab === 'overview') loadDashboard();
    else if (state.currentTab === 'analytics') loadAnalytics();
    else if (state.currentTab === 'products') loadProducts();
    else if (state.currentTab === 'inventory') loadInventory();
    else if (state.currentTab === 'orders') loadOrders();
  }
});

/* PWA Service Worker & Install Prompt */
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/panel/sw.js').catch(() => {}));
}
window.addEventListener('beforeinstallprompt', (e) => {
  e.preventDefault(); deferredInstallPrompt = e;
  $('installBtn')?.classList.remove('hidden');
});
$('installBtn').onclick = async () => {
  if (!deferredInstallPrompt) return;
  deferredInstallPrompt.prompt();
  await deferredInstallPrompt.userChoice;
  deferredInstallPrompt = null;
  $('installBtn').classList.add('hidden');
};

function baseNotifs() {
  return [
    { id: 'welcome', icon: '🌟',
      arTitle: 'مرحباً بك في تطبيق Al Bariq', enTitle: 'Welcome to Al Bariq App',
      arDesc: 'يمكنك إضافة اللوحة للشاشة الرئيسية في الموبايل لتعمل كتطبيق مستقل باسم وشعار Al Bariq.',
      enDesc: 'Add this panel to your phone home screen to run as a standalone Al Bariq app.',
      arTime: 'النظام', enTime: 'System' },
    { id: 'paymennt-info', icon: '💳',
      arTitle: 'تحديث بوابة الدفع Paymennt', enTitle: 'Paymennt Gateway Update',
      arDesc: 'بانتظار إضافة بطاقة صاحب المتجر ومفاتيح API.',
      enDesc: 'Waiting for owner card verification and API keys.',
      arTime: 'Paymennt', enTime: 'Paymennt' },
    { id: 'quiqup-info', icon: '🚚',
      arTitle: 'تحديث شركة الشحن Quiqup', enTitle: 'Quiqup Shipping Update',
      arDesc: 'تم ربط عنوان الاستلام: Al Majaz 2, Sharjah.',
      enDesc: 'Pickup linked: Al Majaz 2, Sharjah.',
      arTime: 'Quiqup', enTime: 'Quiqup' },
  ];
}
function allNotifs() {
  return [...state.liveNotifs, ...baseNotifs()].map(n => ({ ...n, unread: !state.readNotifIds.includes(String(n.id)) }));
}
function renderNotifs() {
  const list = allNotifs();
  const unread = list.filter(n => n.unread).length;
  ['bellCount', 'sbNotifCount'].forEach(id => { $(id).textContent = unread; $(id).classList.toggle('hidden', unread === 0); });
  if ($('scNotifBadge')) $('scNotifBadge').textContent = unread;
  const html = list.map(n => `
    <div class="notif-item ${n.unread ? 'unread' : ''}" onclick="markOneRead('${esc(n.id)}')">
      <div class="notif-ico">${n.icon}</div>
      <div>
        <div class="notif-title">${esc(state.lang === 'ar' ? n.arTitle : n.enTitle)}</div>
        <div class="notif-desc">${esc(state.lang === 'ar' ? n.arDesc : n.enDesc)}</div>
        <div class="notif-time">${esc(state.lang === 'ar' ? n.arTime : n.enTime)}</div>
      </div>
    </div>`).join('');
  $('notifDropdownList').innerHTML = html;
  $('notifFullList').innerHTML = html;
}
window.markOneRead = (id) => {
  const sid = String(id);
  if (!state.readNotifIds.includes(sid)) { state.readNotifIds.push(sid); localStorage.setItem('albariq_read_notifs', JSON.stringify(state.readNotifIds)); renderNotifs(); }
};
window.markAllRead = () => {
  allNotifs().forEach(n => { const s = String(n.id); if (!state.readNotifIds.includes(s)) state.readNotifIds.push(s); });
  localStorage.setItem('albariq_read_notifs', JSON.stringify(state.readNotifIds)); renderNotifs(); toast(t('saved'));
};

function updateHeader() {
  const map = {
    overview: ['navOverview', 'overviewSub'], analytics: ['navAnalytics', 'analyticsSub'], products: ['navProducts', 'prodSub'],
    inventory: ['navInventory', 'invSub'], orders: ['navOrders', 'ordersSub'],
    notifications: ['navNotifs', 'notifSub'], feedback: ['navFeedback', 'feedbackSub'], integrations: ['navIntegrations', 'intSub'],
    settings: ['navSettings', 'settingsSub'],
  };
  const [tk, sk] = map[state.currentTab] || map.overview;
  $('headerTitle').textContent = t(tk);
  $('headerSub').textContent = t(sk);
}

function applyLang() {
  document.documentElement.lang = state.lang;
  document.documentElement.dir = state.lang === 'ar' ? 'rtl' : 'ltr';
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (key === 'setupNotice') el.innerHTML = t(key); else el.textContent = t(key);
  });
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => el.placeholder = t(el.getAttribute('data-i18n-placeholder')));
  $('authLangBtn').textContent = state.lang === 'ar' ? 'EN' : 'ع';
  $('mobLangBtn').textContent = state.lang === 'ar' ? 'EN' : 'ع';
  $('appLangBtn').textContent = t('toggle');
  $('authSubmit').textContent = state.needsSetup ? t('createPass') : t('signIn');
  if (!state.wcConfigured) $('wcBanner').textContent = t('wcNotConfigured');
  updateHeader(); renderCatChips(); renderIntegrations(); renderNotifs();
}
function toggleLang() {
  state.lang = state.lang === 'ar' ? 'en' : 'ar';
  localStorage.setItem('albariq_lang', state.lang);
  applyLang();
  if (state.currentTab === 'overview') loadDashboard();
  if (state.currentTab === 'analytics') loadAnalytics();
  if (state.currentTab === 'products') renderProductsTable();
  if (state.currentTab === 'inventory') loadInventory();
  if (state.currentTab === 'orders') renderOrdersTable();
  if (state.currentTab === 'notifications') loadErrorLogs(activeErrCat);
  if (state.currentTab === 'feedback') loadFeedback();
  if (lastDiagData) renderDiagnostics(lastDiagData);
}

window.showTab = (tab) => {
  state.currentTab = tab;
  document.querySelectorAll('.nav-btn, .mob-nav button').forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
  ['overview', 'analytics', 'products', 'inventory', 'orders', 'notifications', 'feedback', 'integrations', 'settings'].forEach(id => {
    const sec = $('tab-' + id);
    sec.classList.toggle('hidden', id !== tab);
    if (id === tab) { sec.classList.remove('anim-in'); void sec.offsetWidth; sec.classList.add('anim-in'); }
  });
  updateHeader();
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (tab === 'overview') loadDashboard();
  if (tab === 'analytics') loadAnalytics();
  if (tab === 'products') loadProducts();
  if (tab === 'inventory') loadInventory();
  if (tab === 'orders') loadOrders();
  if (tab === 'notifications') loadErrorLogs(activeErrCat);
  if (tab === 'feedback') loadFeedback();
  if (tab === 'integrations') loadIntegrations();
};

let activeErrCat = 'all';
let lastDiagData = null;
window.loadErrorLogs = async (cat = 'all') => {
  activeErrCat = cat;
  document.querySelectorAll('#errFilterBar button').forEach(b => {
    const on = b.dataset.errCat === cat;
    b.classList.toggle('btn-primary', on);
    b.classList.toggle('btn-ghost', !on);
  });
  const r = await api('error_logs', { query: { category: cat } });
  if (!r.ok) return;
  const c = r.data.counts || {};
  if ($('errCntAll')) $('errCntAll').textContent = c.all || 0;
  if ($('errCntPay')) $('errCntPay').textContent = c.payment || 0;
  if ($('errCntShip')) $('errCntShip').textContent = c.shipping || 0;
  if ($('errCntUx')) $('errCntUx').textContent = c.ux || 0;
  const list = r.data.logs || [];
  const host = $('errorLogsList');
  if (!host) return;
  if (!list.length) {
    host.innerHTML = `<div class="muted" style="padding:14px;text-align:center;background:var(--soft);border-radius:12px">${t('noErrorsMsg')}</div>`;
    return;
  }
  const catMeta = {
    payment: [t('errCatPay'), 'badge-err'],
    shipping: [t('errCatShip'), 'badge-warn'],
    ux: [t('errCatUx'), 'badge-warn'],
  };
  host.innerHTML = list.map(row => {
    const m = catMeta[row.category] || catMeta.ux;
    return `<div style="border:1px solid var(--border);border-radius:14px;padding:12px 14px;margin-bottom:10px;background:${row.resolved ? 'var(--soft)' : '#fff'};opacity:${row.resolved ? '.68' : '1'}">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
          <span class="badge ${m[1]}">${m[0]}</span>
          <strong>${esc(row.title)}</strong>
          ${row.order_number ? `<span class="badge badge-ok">#${esc(row.order_number)}</span>` : ''}
        </div>
        <div style="display:flex;align-items:center;gap:8px">
          <span class="muted" style="font-size:11px">${esc((row.created_at || '').slice(0, 16).replace('T', ' '))}</span>
          ${row.resolved ? `<span class="badge badge-ok">${t('resolvedLbl')}</span>` : `<button class="btn btn-ghost btn-sm" type="button" onclick="resolveErrorLog('${esc(row.id)}')">${t('markResolvedBtn')}</button>`}
        </div>
      </div>
      <div style="font-size:13px;color:var(--ink);margin-bottom:6px"><strong>${t('reasonLbl')}</strong> ${esc(row.reason)}</div>
      <div style="font-size:12.5px;background:#fef3c7;color:#92400e;padding:8px 10px;border-radius:10px"><strong>${t('fixStepLbl')}</strong> ${esc(row.fix_step)}</div>
    </div>`;
  }).join('');
};

window.resolveErrorLog = async (id) => {
  const r = await api('resolve_error_log', { method: 'POST', body: { id } });
  if (r.ok) { toast(t('saved')); loadErrorLogs(activeErrCat); }
};

window.clearResolvedErrors = async () => {
  const r = await api('resolve_error_log', { method: 'POST', body: { clear_resolved: true } });
  if (r.ok) { toast(t('saved')); loadErrorLogs(activeErrCat); }
};

function renderDiagnostics(data) {
  lastDiagData = data;
  const targets = [$('diagReportBox'), $('diagResultInline')].filter(Boolean);
  const ch = data.checks || {};
  const ar = state.lang !== 'en';
  const rows = [
    [t('wooLabel'), ch.woocommerce],
    [t('payLabel'), ch.paymennt],
    [t('quiqupLabel'), ch.quiqup],
  ];
  const html = rows.map(([label, item]) => {
    const ok = !!(item && item.ok);
    const msg = ar ? (item?.message_ar || item?.message || '') : (item?.message_en || item?.message || '');
    const fix = ar ? (item?.fix_ar || item?.fix_step || '') : (item?.fix_en || item?.fix_step || '');
    return `<div style="border:1px solid ${ok ? '#a7f3d0' : '#fecaca'};background:${ok ? '#ecfdf5' : '#fef2f2'};border-radius:12px;padding:10px 12px;margin-bottom:8px">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
        <strong>${label}</strong>
        <span class="badge ${ok ? 'badge-ok' : 'badge-err'}">${ok ? t('diagWorking') : t('diagNeedsFix')}</span>
      </div>
      <div style="font-size:13px;margin-top:4px">${esc(msg)}</div>
      ${fix ? `<div style="font-size:12.5px;margin-top:6px;background:#fff;padding:7px 10px;border-radius:8px;color:#991b1b"><strong>${t('fixStepLbl')}</strong> ${esc(fix)}</div>` : ''}
    </div>`;
  }).join('') + `<div style="font-size:13px;font-weight:700;margin-top:6px">${data.ready_for_test_order ? t('diagReadyMsg') : t('diagNotReadyMsg')}</div>`;
  targets.forEach(el => { el.innerHTML = html; });
}

window.runDiagnostics = async () => {
  const targets = [$('diagReportBox'), $('diagResultInline')].filter(Boolean);
  targets.forEach(el => { el.innerHTML = `<div class="muted">${t('diagChecking')}</div>`; });
  const r = await api('diagnose_integrations', { query: { lang: state.lang } });
  if (!r.ok) {
    targets.forEach(el => { el.innerHTML = `<div class="badge badge-err">${t('diagErr')}</div>`; });
    return;
  }
  renderDiagnostics(r.data);
  if (state.currentTab === 'notifications') loadErrorLogs(activeErrCat);
};

function renderCharts(cats, pricedCount, missingCount, inStock, lowCount, outCount) {
  if (typeof Chart === 'undefined') return;
  const palette = ['#4f46e5','#d97706','#059669','#e11d48','#7c3aed','#0284c7','#ea580c','#0d9488','#be185d','#64748b'];
  const cCtx = $('catChart')?.getContext('2d');
  if (cCtx) {
    if (catChartObj) catChartObj.destroy();
    const filtered = cats.filter(c => (c.count || 0) > 0);
    catChartObj = new Chart(cCtx, {
      type: 'bar',
      data: {
        labels: filtered.map(c => decodeHtml(c.name)),
        datasets: [{ data: filtered.map(c => c.count || 0), backgroundColor: palette.slice(0, filtered.length), borderRadius: 8 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }
  const hCtx = $('healthChart')?.getContext('2d');
  if (hCtx) {
    if (healthChartObj) healthChartObj.destroy();
    healthChartObj = new Chart(hCtx, {
      type: 'doughnut',
      data: {
        labels: state.lang === 'ar'
          ? ['مسعّر', 'بانتظار السعر', 'نفد / منخفض']
          : ['Priced', 'Awaiting Price', 'Low / Out'],
        datasets: [{
          data: [pricedCount, missingCount, lowCount + outCount],
          backgroundColor: ['#059669', '#f59e0b', '#e11d48'],
          borderWidth: 2, borderColor: '#fff'
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '64%',
        plugins: { legend: { position: 'bottom', labels: { font: { family: 'Cairo, Poppins, sans-serif', weight: 'bold' } } } }
      }
    });
  }
}

window.loadFeedback = async () => {
  const r = await api('admin_feedback');
  if (!r.ok) return toast(r.data.error || 'Error');
  const revs = r.data.reviews || [];
  const cmps = r.data.complaints || [];
  $('adminReviewsList').innerHTML = revs.length ? revs.map(rv => `
    <div style="border:1px solid var(--line);border-radius:12px;padding:12px;margin-bottom:10px;background:var(--soft)">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px">
        <strong>${esc(rv.name)} — ${'★'.repeat(rv.rating || 5)}</strong>
        <span class="badge ${rv.status==='approved'?'badge-ok':rv.status==='reject'?'badge-err':'badge-warn'}">${rv.status==='approved'?'معتمد':rv.status==='reject'?'مرفوض':'بانتظار الموافقة'}</span>
      </div>
      ${rv.product ? `<div class="muted">${esc(rv.product)}</div>` : ''}
      <p style="margin:6px 0;font-size:13.5px">${esc(rv.comment)}</p>
      <div class="toolbar">
        <button class="btn btn-gold btn-sm" type="button" onclick="modReview('${esc(rv.id)}','approve')">✓ موافقة</button>
        <button class="btn btn-ghost btn-sm" type="button" onclick="modReview('${esc(rv.id)}','pending')">إخفاء</button>
        <button class="btn btn-danger btn-sm" type="button" onclick="modReview('${esc(rv.id)}','delete')">🗑️</button>
      </div>
    </div>`).join('') : `<div class="muted">${t('noData')}</div>`;
  $('adminComplaintsList').innerHTML = cmps.length ? cmps.map(c => `
    <div style="border:1px solid var(--line);border-radius:12px;padding:12px;margin-bottom:10px;background:var(--soft)">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px">
        <strong>${esc(c.name)} ${c.phone ? '— ' + esc(c.phone) : ''}</strong>
        <span class="badge ${c.status==='resolved'?'badge-ok':'badge-err'}">${c.status==='resolved'?'تم الحل':'مفتوحة'}</span>
      </div>
      <div class="muted">${esc(c.subject || '')} • ${esc((c.created_at||'').slice(0,10))}</div>
      <p style="margin:6px 0;font-size:13.5px">${esc(c.message)}</p>
      <div class="toolbar">
        <button class="btn btn-gold btn-sm" type="button" onclick="modComplaint('${esc(c.id)}','${c.status==='resolved'?'open':'resolved'}')">${c.status==='resolved'?'إعادة فتح':'✓ تم الحل'}</button>
        <button class="btn btn-danger btn-sm" type="button" onclick="modComplaint('${esc(c.id)}','delete')">🗑️</button>
      </div>
    </div>`).join('') : `<div class="muted">${t('noData')}</div>`;
};
window.modReview = async (id, op) => {
  const r = await api('moderate_review', { method: 'POST', body: { id, op } });
  if (r.ok) { toast(t('saved')); loadFeedback(); }
};
window.modComplaint = async (id, op) => {
  const r = await api('moderate_complaint', { method: 'POST', body: { id, op } });
  if (r.ok) { toast(t('saved')); loadFeedback(); }
};

function intStatusBadge(info) {
  if (!info.connected) return ['badge-err', t('statusDisconnected')];
  if (info.status_key === 'pendingKeys') return ['badge-warn', t('statusPending')];
  return ['badge-ok', t('statusConnected')];
}
let anCatChartObj = null;
let anHealthChartObj = null;

async function fetchDashFast() {
  const now = Date.now();
  if (state._dashCache && (now - state._dashCacheAt) < 30000) {
    return { ok: true, data: state._dashCache };
  }
  const dashRes = await api('dashboard');
  if (dashRes.ok) {
    state._dashCache = dashRes.data;
    state._dashCacheAt = now;
  }
  return dashRes;
}

async function loadAnalytics() {
  if (!state.wcConfigured) return;
  const dashRes = await fetchDashFast();
  if (!dashRes.ok) return toast(dashRes.data.error || 'Error');
  const s = dashRes.data.stats;
  const allProds = dashRes.data.products_snapshot || [];
  const pricedCount = allProds.filter(p => String(p.regular_price || '').trim() !== '').length;
  const missingCount = Math.max(0, allProds.length - pricedCount);
  $('anTotal').textContent = s.total_products;
  $('anCatsNote').textContent = `${state.categories.length} ${state.lang === 'ar' ? 'فئات' : 'categories'}`;
  $('anPriced').textContent = pricedCount;
  $('anMissingNote').textContent = `${missingCount} ${t('missingPrice')}`;
  $('anSales').textContent = Number(s.recent_sales_total || 0).toFixed(2);
  $('anOrders').textContent = s.recent_orders_count;
  $('anOrdersNote').textContent = `${s.processing_orders} ${t('processingLabel')}`;

  const totalCount = Math.max(1, state.categories.reduce((a, c) => a + Number(c.count || 0), 0));
  $('catProgressList').innerHTML = state.categories.map(c => {
    const pct = Math.round(((c.count || 0) / totalCount) * 100);
    return `<div class="prog-row"><div class="prog-head"><span>${esc(decodeHtml(c.name))}</span><span>${c.count || 0} (${pct}%)</span></div><div class="prog-track"><div class="prog-fill" style="width:${pct}%"></div></div></div>`;
  }).join('');

  if (typeof Chart === 'undefined') return;
  const palette = ['#4f46e5','#d97706','#059669','#e11d48','#7c3aed','#0284c7','#ea580c','#0d9488','#be185d','#64748b'];
  const cCtx = $('anCatChart')?.getContext('2d');
  if (cCtx) {
    if (anCatChartObj) anCatChartObj.destroy();
    const filtered = state.categories.filter(c => (c.count || 0) > 0);
    anCatChartObj = new Chart(cCtx, {
      type: 'bar',
      data: { labels: filtered.map(c => decodeHtml(c.name)), datasets: [{ data: filtered.map(c => c.count || 0), backgroundColor: palette.slice(0, filtered.length), borderRadius: 8 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }
  const hCtx = $('anHealthChart')?.getContext('2d');
  if (hCtx) {
    if (anHealthChartObj) anHealthChartObj.destroy();
    anHealthChartObj = new Chart(hCtx, {
      type: 'doughnut',
      data: { labels: state.lang === 'ar' ? ['مسعّر', 'بانتظار السعر', 'نفد / منخفض'] : ['Priced', 'Awaiting Price', 'Low / Out'], datasets: [{ data: [pricedCount, missingCount, s.low_stock_count + s.out_of_stock], backgroundColor: ['#059669', '#f59e0b', '#e11d48'], borderWidth: 2, borderColor: '#fff' }] },
      options: { responsive: true, maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom' } } }
    });
  }
}

function renderIntegrations() {
  if ($('overviewIntBody')) {
    $('overviewIntBody').innerHTML = INTEGRATIONS_META.map(m => {
      const info = state.integrations[m.id] || { connected: true, status_key: 'connected', mode: 'test' };
      const st = intStatusBadge(info);
      return `<tr class="click-row" onclick="openIntConfig('${m.id}')"><td><strong>${m.icon} ${esc(m.name)}</strong></td><td style="text-align:end"><span class="badge ${st[0]}">${st[1]}</span></td></tr>`;
    }).join('');
  }
  if ($('integrationsGrid')) {
    $('integrationsGrid').innerHTML = INTEGRATIONS_META.map(m => {
      const info = state.integrations[m.id] || { connected: true, status_key: 'connected', mode: m.id === 'paymennt' ? 'test' : 'live' };
      const st = intStatusBadge(info);
      const modeBadge = m.id !== 'whatsapp'
        ? `<span class="mode-pill ${info.mode === 'live' ? 'mode-live' : 'mode-test'}">${info.mode === 'live' ? t('modeLive') : t('modeTest')}</span>`
        : '';
      const keyNote = info.has_api_key ? `API Key: ${esc(info.api_key_masked)}` : (state.lang === 'ar' ? m.arMeta : m.enMeta);
      return `<div class="int-card" onclick="openIntConfig('${m.id}')">
        <div class="int-top">
          <div style="display:flex;align-items:center;gap:10px">
            <div class="int-icon">${m.icon}</div>
            <div><div class="int-title">${esc(m.name)} ${modeBadge}</div><span class="badge ${st[0]}">${st[1]}</span></div>
          </div>
          <label class="switch" onclick="event.stopPropagation()"><input type="checkbox" ${info.connected ? 'checked' : ''} onchange="toggleIntegration('${m.id}', this.checked)"><span class="slider"></span></label>
        </div>
        <div class="int-desc">${esc(state.lang === 'ar' ? m.arDesc : m.enDesc)}</div>
        <div class="muted" style="background:var(--soft);padding:8px 10px;border-radius:10px">${keyNote}</div>
        <div class="toolbar" style="justify-content:space-between" onclick="event.stopPropagation()">
          <button type="button" class="btn btn-primary btn-sm" onclick="openIntConfig('${m.id}')">${t('cfgBtn')}</button>
          <button type="button" class="btn ${info.connected ? 'btn-danger' : 'btn-gold'} btn-sm" onclick="toggleIntegration('${m.id}', ${!info.connected})">${info.connected ? t('disconnectBtn') : t('reconnectBtn')}</button>
        </div>
      </div>`;
    }).join('');
  }
}

window.openIntConfig = (id) => {
  const info = state.integrations[id] || {};
  $('intCfgId').value = id;
  if (id === 'paymennt') {
    $('intModalTitle').textContent = '💳 Paymennt — إعدادات الدفع و API';
    $('intCfgFields').innerHTML = `
      <div class="field"><label>وضع التشغيل (Mode)</label><select id="cfgMode" class="select"><option value="test" ${info.mode!=='live'?'selected':''}>Test / تجريبي</option><option value="live" ${info.mode==='live'?'selected':''}>Live / مباشر</option></select></div>
      <div class="field"><label>API Key ${info.has_api_key ? '<span class="badge badge-ok">محفوظ: '+esc(info.api_key_masked)+'</span>' : ''}</label><input id="cfgApiKey" class="input" dir="ltr" placeholder="أدخل API Key الجديد لتغييره"></div>
      <div class="field"><label>API Secret ${info.has_api_secret ? '<span class="badge badge-ok">محفوظ</span>' : ''}</label><input id="cfgApiSecret" class="input" type="password" dir="ltr" placeholder="أدخل API Secret الجديد"></div>
      <div class="field"><label>Webhook Secret ${info.has_webhook_secret ? '<span class="badge badge-ok">محفوظ</span>' : ''}</label><input id="cfgWebhookSecret" class="input" type="password" dir="ltr" placeholder="اختياري"></div>`;
  } else if (id === 'quiqup') {
    $('intModalTitle').textContent = '🚚 Quiqup — إعدادات الشحن و API';
    $('intCfgFields').innerHTML = `
      <div class="field"><label>وضع التشغيل (Mode)</label><select id="cfgMode" class="select"><option value="live" ${info.mode==='live'?'selected':''}>Live / مباشر</option><option value="test" ${info.mode!=='live'?'selected':''}>Test / تجريبي</option></select></div>
      <div class="field"><label>Client ID / API Key ${info.has_api_key ? '<span class="badge badge-ok">محفوظ: '+esc(info.api_key_masked)+'</span>' : ''}</label><input id="cfgApiKey" class="input" dir="ltr" placeholder="أدخل API Key / Client ID"></div>
      <div class="field"><label>API Secret ${info.has_api_secret ? '<span class="badge badge-ok">محفوظ</span>' : ''}</label><input id="cfgApiSecret" class="input" type="password" dir="ltr" placeholder="أدخل API Secret"></div>
      <div class="field"><label>عنوان الاستلام (Pickup Address)</label><input id="cfgPickup" class="input" value="${esc(info.pickup_address || 'Al Yousufi Bldg - Shop No. 9 Corniche St - Al Majaz 2 - Sharjah')}"></div>
      <div class="grid-2">
        <div class="field"><label>هاتف الاستلام</label><input id="cfgPickupPhone" class="input" dir="ltr" value="${esc(info.pickup_phone || '+971552176976')}"></div>
        <div class="field"><label>Next Day / Same Day (AED)</label><div style="display:flex;gap:6px"><input id="cfgNextRate" class="input" type="number" value="${esc(info.next_day_rate || '20')}"><input id="cfgSameRate" class="input" type="number" value="${esc(info.same_day_rate || '35')}"></div></div>
      </div>`;
  } else {
    $('intModalTitle').textContent = '💬 WhatsApp Alerts — إعدادات رسائل التأكيد';
    const defTpl = "مرحباً {customer} 🌟\nتم تأكيد طلبك من *Al Bariq Oud & Bokhour*\nرقم الطلب: #{order}\nالرقم المرجعي: {ref}\nرقم التتبع: {tracking}\nالإجمالي: {total}";
    $('intCfgFields').innerHTML = `
      <div class="field"><label>رقم واتساب المتجر</label><input id="cfgWaPhone" class="input" dir="ltr" value="${esc(info.phone || '+971552176976')}"></div>
      <div class="field"><label>قالب رسالة التأكيد ({customer}, {order}, {ref}, {tracking}, {total})</label><textarea id="cfgWaTpl" class="textarea" rows="5">${esc(info.template || defTpl)}</textarea></div>`;
  }
  $('intModal').classList.remove('hidden');
};

$('intConfigForm').onsubmit = async (e) => {
  e.preventDefault();
  const id = $('intCfgId').value;
  const body = { id };
  if ($('cfgMode')) body.mode = $('cfgMode').value;
  if ($('cfgApiKey')) body.api_key = $('cfgApiKey').value.trim();
  if ($('cfgApiSecret')) body.api_secret = $('cfgApiSecret').value.trim();
  if ($('cfgWebhookSecret')) body.webhook_secret = $('cfgWebhookSecret').value.trim();
  if ($('cfgPickup')) body.pickup_address = $('cfgPickup').value.trim();
  if ($('cfgPickupPhone')) body.pickup_phone = $('cfgPickupPhone').value.trim();
  if ($('cfgNextRate')) body.next_day_rate = $('cfgNextRate').value.trim();
  if ($('cfgSameRate')) body.same_day_rate = $('cfgSameRate').value.trim();
  if ($('cfgWaPhone')) body.phone = $('cfgWaPhone').value.trim();
  if ($('cfgWaTpl')) body.template = $('cfgWaTpl').value;
  const r = await api('save_integration_config', { method: 'POST', body });
  if (!r.ok) return toast(r.data.error || 'Error');
  $('intModal').classList.add('hidden');
  await loadIntegrations();
  toast(t('saved'));
};
async function loadIntegrations() {
  const r = await api('integrations');
  if (r.ok && r.data.integrations) { state.integrations = r.data.integrations; renderIntegrations(); }
}
window.toggleIntegration = async (id, connected) => {
  const r = await api('toggle_integration', { method: 'POST', body: { id, connected } });
  if (!r.ok) return toast(r.data.error || 'Error');
  state.integrations[id] = r.data.integration; renderIntegrations();
  toast(connected ? t('connectedMsg') : t('disconnectedMsg'));
};

async function init() {
  applyLang();
  const r = await api('me');
  state.csrf = r.data.csrf || '';
  state.needsSetup = !!r.data.needs_setup;
  state.wcConfigured = !!r.data.wc_configured;
  state.username = r.data.username || 'admin';
  if (r.data.store_url) $('wcUrl').value = r.data.store_url;
  $('sbUserMeta').textContent = `albariq.ae/panel • ${state.username}`;
  applyLang();
  if (r.data.authenticated) {
    $('authScreen').classList.add('hidden');
    $('appScreen').classList.remove('hidden');
    $('wcBanner').classList.toggle('hidden', state.wcConfigured);
    await loadIntegrations();
    await loadCategories();
    showTab('overview');
  } else {
    $('appScreen').classList.add('hidden');
    $('authScreen').classList.remove('hidden');
    $('setupNotice').classList.toggle('hidden', !state.needsSetup);
  }
}

$('authLangBtn').onclick = toggleLang;
$('mobLangBtn').onclick = toggleLang;
$('appLangBtn').onclick = toggleLang;
$('bellBtn').onclick = (e) => { e.stopPropagation(); $('notifDropdown').classList.toggle('hidden'); };
document.addEventListener('click', (e) => { if (!$('notifDropdown').contains(e.target) && e.target !== $('bellBtn')) $('notifDropdown').classList.add('hidden'); });
document.querySelectorAll('.nav-btn, .mob-nav button').forEach(b => b.onclick = () => showTab(b.dataset.tab));

$('authForm').onsubmit = async (e) => {
  e.preventDefault(); $('authAlert').classList.add('hidden');
  const r = await api(state.needsSetup ? 'setup' : 'login', { method: 'POST', body: { username: $('authUser').value.trim(), password: $('authPass').value } });
  if (!r.ok) { $('authAlert').textContent = r.data.error || 'Error'; $('authAlert').classList.remove('hidden'); return; }
  state.csrf = r.data.csrf || state.csrf; $('authPass').value = ''; init();
};
const doLogout = async () => { await api('logout', { method: 'POST' }); init(); };
$('logoutBtn').onclick = doLogout;
$('mobLogoutBtn').onclick = doLogout;

async function loadCategories() {
  if (!state.wcConfigured) return;
  const r = await api('categories');
  if (!r.ok) return;
  state.categories = (r.data.categories || []).map(c => ({ ...c, name: decodeHtml(c.name) }));
  $('mCategory').innerHTML = `<option value="">—</option>` + state.categories.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
  renderCatChips();
}
function renderCatChips() {
  if (!$('catChips')) return;
  const all = `<button type="button" class="chip ${state.activeCat === '' ? 'active' : ''}" onclick="selectCat('')">${t('allCats')}</button>`;
  $('catChips').innerHTML = all + state.categories.map(c =>
    `<button type="button" class="chip ${String(state.activeCat) === String(c.id) ? 'active' : ''}" onclick="selectCat('${c.id}')">${esc(c.name)} (${c.count ?? 0})</button>`
  ).join('');
}
window.selectCat = (catId) => { state.activeCat = catId; renderCatChips(); loadProducts(); };

async function loadDashboard() {
  renderIntegrations();
  if (!state.wcConfigured) return;
  const dashRes = await fetchDashFast();
  if (!dashRes.ok) return toast(dashRes.data.error || 'Error');
  const s = dashRes.data.stats;
  const allProds = dashRes.data.products_snapshot || [];
  const pricedCount = allProds.filter(p => String(p.regular_price || '').trim() !== '').length;
  const missingCount = Math.max(0, allProds.length - pricedCount);

  $('kTotal').textContent = s.total_products;
  $('kCatsNote').textContent = `${state.categories.length} ${state.lang === 'ar' ? 'فئات' : 'categories'}`;
  $('kPriced').textContent = pricedCount;
  $('kMissingNote').textContent = `${missingCount} ${t('missingPrice')}`;
  $('kLow').textContent = s.low_stock_count;
  $('kOrders').textContent = s.recent_orders_count;
  $('kProcessing').textContent = `${s.processing_orders} ${t('processingLabel')}`;
  $('scProdBadge').textContent = s.total_products;
  $('scInvBadge').textContent = s.low_stock_count;
  $('scOrdBadge').textContent = s.recent_orders_count;

  const ord = dashRes.data.recent_orders || [];
  $('recentOrdersBody').innerHTML = ord.length
    ? ord.map(o => `<tr><td><strong>#${esc(o.number)}</strong></td><td>${esc((o.billing?.first_name||'')+' '+(o.billing?.last_name||''))}</td><td>${esc(o.total)} ${esc(o.currency)}</td><td><span class="badge badge-gold">${esc(o.status)}</span></td></tr>`).join('')
    : `<tr><td colspan="4" class="muted">${t('noOrders')}</td></tr>`;

  renderCharts(state.categories, pricedCount, missingCount, s.in_stock, s.low_stock_count, s.out_of_stock);
}

async function loadProducts() {
  if (!state.wcConfigured) { $('productsBody').innerHTML = `<tr><td colspan="6" class="muted" style="text-align:center;padding:24px">${t('wcNotConfigured')}</td></tr>`; return; }
  const r = await api('products', { query: { search: $('prodSearch').value.trim(), category: state.activeCat, stock_status: $('prodStockFilter').value, per_page: 100 } });
  if (!r.ok) return toast(r.data.error || 'Error');
  state.products = r.data.products || [];
  state.dirtyPrices = {};
  renderProductsTable();
}
function renderProductsTable() {
  if (!state.products.length) { $('productsBody').innerHTML = `<tr><td colspan="6" class="muted" style="text-align:center;padding:24px">${t('noData')}</td></tr>`; return; }
  $('productsBody').innerHTML = state.products.map(p => {
    const img = prodImage(p);
    const arName = prodNameAr(p);
    const cats = (p.categories || []).map(c => esc(decodeHtml(c.name))).join(', ') || '—';
    return `<tr class="click-row" onclick="openProductDetail(${p.id})">
      <td>
        <div class="prod-cell">
          <img class="thumb" src="${esc(img)}" alt="" loading="lazy" onerror="this.src='https://albariq.ae/favicon.png'">
          <div>
            <strong>${esc(p.name)}</strong>
            ${arName ? `<div class="prod-ar">${esc(arName)}</div>` : ''}
          </div>
        </div>
      </td>
      <td><div class="sku-box"><div class="sku-bars"></div><div class="sku-txt">${esc(skuFor(p))}</div></div></td>
      <td><span class="muted">${cats}</span></td>
      <td onclick="event.stopPropagation()"><input class="inline-input" id="pr_${p.id}" type="number" step="0.01" min="0" placeholder="AED" value="${esc(p.regular_price || '')}" oninput="markPriceDirty(${p.id})"></td>
      <td onclick="event.stopPropagation()"><input class="inline-input" id="sa_${p.id}" type="number" step="0.01" min="0" placeholder="—" value="${esc(p.sale_price || '')}" oninput="markPriceDirty(${p.id})"></td>
      <td onclick="event.stopPropagation()" style="white-space:nowrap">
        <button class="btn btn-gold btn-sm" type="button" onclick="quickSavePrice(${p.id})">${t('save')}</button>
        <button class="btn btn-ghost btn-sm" type="button" onclick="openEditProduct(${p.id})">✏️</button>
        <button class="btn btn-danger btn-sm" type="button" onclick="deleteProduct(${p.id})" title="${t('del')}">🗑️</button>
      </td>
    </tr>`;
  }).join('');
}

window.openProductDetail = (id) => {
  const p = state.products.find(x => x.id === id); if (!p) return;
  const img = prodImage(p);
  const arName = prodNameAr(p);
  const notesAr = getMeta(p, '_albariq_notes_ar');
  const notesEn = getMeta(p, '_albariq_notes_en');
  const cats = (p.categories || []).map(c => decodeHtml(c.name)).join(', ') || '—';
  $('detailContent').innerHTML = `
    <div class="detail-hero">
      <img class="detail-img" src="${esc(img)}" alt="" onerror="this.src='https://albariq.ae/favicon.png'">
      <div>
        <h2 style="margin:0 0 4px;font-size:20px">${esc(p.name)}</h2>
        ${arName ? `<div style="color:var(--gold-deep);font-weight:800;margin-bottom:8px">${esc(arName)}</div>` : ''}
        <div class="toolbar" style="margin-bottom:8px">
          <span class="badge badge-gold">${esc(skuFor(p))}</span>
          <span class="badge ${p.stock_status === 'outofstock' ? 'badge-err' : 'badge-ok'}">${p.stock_status === 'outofstock' ? t('outStock') : t('inStock')} (${p.stock_quantity ?? '—'})</span>
        </div>
        <div class="muted">${t('colCategory')}: <strong>${esc(cats)}</strong></div>
        <div class="muted">${t('colPrice')}: <strong>${p.regular_price ? esc(p.regular_price) + ' AED' : t('missingPrice')}</strong></div>
        <div class="muted">${t('weightKg')}: <strong>${esc(p.weight || '0.5')} kg</strong></div>
      </div>
    </div>
    ${notesAr ? `<div class="alert alert-warn" style="margin-bottom:8px"><strong>النوتات / الوصف (عربي):</strong><br>${esc(notesAr)}</div>` : ''}
    ${notesEn ? `<div class="alert" style="background:var(--soft);border:1px solid var(--line)" dir="ltr"><strong>Notes / Description (EN):</strong><br>${esc(notesEn)}</div>` : ''}
    <div class="toolbar" style="justify-content:flex-end;margin-top:12px">
      <button class="btn btn-danger btn-sm" type="button" onclick="$('detailModal').classList.add('hidden');deleteProduct(${p.id})">🗑️ ${t('del')}</button>
      <button class="btn btn-gold btn-sm" type="button" onclick="$('detailModal').classList.add('hidden');openEditProduct(${p.id})">✏️ ${t('edit')}</button>
    </div>
  `;
  $('detailModal').classList.remove('hidden');
};

window.markPriceDirty = (id) => { state.dirtyPrices[id] = { regular_price: $('pr_' + id).value, sale_price: $('sa_' + id).value }; };
window.quickSavePrice = async (id) => {
  const r = await api('update_product', { method: 'POST', body: { id, regular_price: $('pr_' + id).value, sale_price: $('sa_' + id).value } });
  if (!r.ok) return toast(r.data.error || 'Error');
  delete state.dirtyPrices[id];
  const p = state.products.find(x => x.id === id);
  if (p) { p.regular_price = $('pr_' + id).value; p.sale_price = $('sa_' + id).value; }
  toast(t('saved'));
};
window.deleteProduct = async (id) => {
  if (!confirm(t('confirmDelete'))) return;
  const r = await api('delete_product', { method: 'POST', body: { id } });
  if (!r.ok) return toast(r.data.error || 'Error');
  state._dashCache = null;
  state.products = state.products.filter(x => x.id !== id);
  renderProductsTable();
  loadCategories();
  toast(t('deleted'));
};
$('syncMediaBtn').onclick = async () => {
  const btn = $('syncMediaBtn'); btn.disabled = true; const orig = btn.textContent; btn.textContent = '...';
  const r = await api('sync_catalog_media', { method: 'POST' });
  btn.disabled = false; btn.textContent = orig;
  if (!r.ok) return toast(r.data.error || 'Error');
  toast(`✓ Updated ${r.data.updated} products with real photos & details`);
  loadProducts();
};
$('saveAllPricesBtn').onclick = async () => {
  const ids = Object.keys(state.dirtyPrices);
  if (!ids.length) return toast(t('noChanges'));
  const btn = $('saveAllPricesBtn'); btn.disabled = true; let ok = 0;
  for (const idStr of ids) {
    const id = parseInt(idStr, 10);
    const r = await api('update_product', { method: 'POST', body: { id, ...state.dirtyPrices[idStr] } });
    if (r.ok) { ok++; delete state.dirtyPrices[idStr]; }
  }
  state._dashCache = null;
  btn.disabled = false; toast(`${t('saved')} (${ok})`); loadProducts();
};
$('prodFilterBtn').onclick = loadProducts;
$('prodSearch').onkeydown = (e) => { if (e.key === 'Enter') loadProducts(); };

async function loadInventory() {
  if (!state.wcConfigured) return;
  const r = await api('products', { query: { per_page: 100 } });
  if (!r.ok) return toast(r.data.error || 'Error');
  const list = r.data.products || [];
  $('inventoryBody').innerHTML = list.length ? list.map(p => `<tr>
    <td><div class="prod-cell"><img class="thumb" src="${esc(prodImage(p))}" alt="" onerror="this.src='https://albariq.ae/favicon.png'"><strong>${esc(p.name)}</strong></div></td>
    <td><div class="sku-box"><div class="sku-bars"></div><div class="sku-txt">${esc(skuFor(p))}</div></div></td>
    <td><div class="stepper"><button type="button" onclick="stepQty(${p.id},-1)">-</button><input class="inline-input" style="width:62px;text-align:center" id="iq_${p.id}" type="number" min="0" value="${p.stock_quantity ?? 0}"><button type="button" onclick="stepQty(${p.id},1)">+</button></div></td>
    <td><select class="select" style="width:115px;padding:6px 8px;font-size:13px" id="is_${p.id}"><option value="instock" ${p.stock_status==='instock'?'selected':''}>${t('inStock')}</option><option value="outofstock" ${p.stock_status==='outofstock'?'selected':''}>${t('outStock')}</option></select></td>
    <td><button class="btn btn-gold btn-sm" type="button" onclick="saveInventory(${p.id})">${t('save')}</button></td>
  </tr>`).join('') : `<tr><td colspan="5" class="muted">${t('noData')}</td></tr>`;
}
window.stepQty = (id, d) => { const el = $('iq_' + id); el.value = Math.max(0, parseInt(el.value || '0', 10) + d); };
window.saveInventory = async (id) => {
  const r = await api('update_product', { method: 'POST', body: { id, manage_stock: true, stock_quantity: parseInt($('iq_' + id).value || '0', 10), stock_status: $('is_' + id).value } });
  if (!r.ok) return toast(r.data.error || 'Error'); toast(t('saved'));
};
$('refreshInvBtn').onclick = loadInventory;

/* Orders + Waybill + Print Status + WhatsApp */
function extractOrderMeta(o) {
  const meta = Array.isArray(o.meta_data) ? o.meta_data : [];
  const find = (re) => { const m = meta.find(x => re.test(String(x.key || '')) && x.value); return m ? String(m.value) : ''; };
  const saved = state.orderTracking[String(o.id)] || {};
  return {
    ref: saved.ref || find(/ref|quiqup.*id|order.*ref|shipment.*id/i) || ('ABQ-' + String(o.number || o.id)),
    tracking: saved.tracking || find(/track|waybill|awb|quiqup.*track/i) || '',
  };
}
function normalizeUaePhone(phone) {
  let d = String(phone || '').replace(/[^\d]/g, '');
  if (!d) return '';
  if (d.startsWith('00')) d = d.slice(2);
  if (d.startsWith('0') && d.length === 10) d = '971' + d.slice(1);
  if (d.length === 9 && d.startsWith('5')) d = '971' + d;
  return d;
}
async function loadOrders() {
  if (!state.wcConfigured) { $('ordersBody').innerHTML = `<tr><td colspan="8" class="muted" style="text-align:center;padding:24px">${t('wcNotConfigured')}</td></tr>`; return; }
  const [r, metaRes] = await Promise.all([api('orders', { query: { status: $('orderStatusFilter').value, per_page: 30 } }), api('order_meta')]);
  if (!r.ok) return toast(r.data.error || 'Error');
  if (metaRes.ok) { state.printedOrders = metaRes.data.printed_orders || {}; state.orderTracking = metaRes.data.order_tracking || {}; }
  state.orders = r.data.orders || [];
  renderOrdersTable();
}
function renderOrdersTable() {
  const list = state.orders;
  $('ordersBody').innerHTML = list.length ? list.map(o => {
    const ship = (o.shipping_lines || []).map(l => esc(l.method_title)).join(', ') || '—';
    const statuses = ['pending','processing','on-hold','completed','cancelled','refunded'];
    const om = extractOrderMeta(o);
    const isPrinted = !!state.printedOrders[String(o.id)];
    return `<tr>
      <td><strong>#${esc(o.number)}</strong><div class="muted">${esc((o.date_created || '').slice(0,10))}</div></td>
      <td><input class="input mini-meta" style="margin-bottom:4px" id="ref_${o.id}" placeholder="${t('refPlaceholder')}" value="${esc(om.ref)}" onblur="saveOrderMeta(${o.id})"><input class="input mini-meta" id="trk_${o.id}" placeholder="${t('trackPlaceholder')}" value="${esc(om.tracking)}" onblur="saveOrderMeta(${o.id})"></td>
      <td><strong>${esc((o.billing?.first_name||'')+' '+(o.billing?.last_name||''))}</strong><div class="muted">${esc(o.billing?.phone||'')}</div></td>
      <td><div>${esc(o.payment_method_title||'—')}</div><div class="muted">${ship}</div></td>
      <td><strong>${esc(o.total)} ${esc(o.currency)}</strong></td>
      <td><select class="select" style="width:120px;padding:5px 7px;font-size:12.5px" onchange="updateOrderStatus(${o.id}, this.value)">${statuses.map(s => `<option value="${s}" ${o.status===s?'selected':''}>${s}</option>`).join('')}</select></td>
      <td style="text-align:center"><span class="print-check ${isPrinted?'done':'empty'}" title="${isPrinted?t('printedLabel'):''}">${isPrinted?'🖨️':''}</span></td>
      <td style="white-space:nowrap">
        <button class="btn btn-gold btn-sm" type="button" onclick="openWaybill(${o.id})">🖨️ ${t('printWaybill')}</button>
        <button class="btn btn-wa btn-sm" type="button" onclick="sendOrderWhatsApp(${o.id})">💬 ${t('sendWhatsapp')}</button>
      </td>
    </tr>`;
  }).join('') : `<tr><td colspan="8" class="muted" style="text-align:center;padding:24px">${t('noOrders')}</td></tr>`;
}
window.saveOrderMeta = async (id) => {
  const r = await api('save_order_tracking', { method: 'POST', body: { id, ref: ($('ref_'+id)?.value||'').trim(), tracking: ($('trk_'+id)?.value||'').trim() } });
  if (r.ok) { state.orderTracking[String(id)] = r.data.info; toast(t('saved')); }
};
window.updateOrderStatus = async (id, status) => {
  const r = await api('update_order_status', { method: 'POST', body: { id, status } });
  if (!r.ok) return toast(r.data.error || 'Error'); toast(t('saved'));
};
window.openWaybill = (id) => {
  const o = state.orders.find(x => x.id === id); if (!o) return;
  state.activeWaybillOrderId = id;
  const om = extractOrderMeta(o);
  const custName = ((o.shipping?.first_name||o.billing?.first_name||'')+' '+(o.shipping?.last_name||o.billing?.last_name||'')).trim();
  const custPhone = o.shipping?.phone || o.billing?.phone || '—';
  const custAddr = [o.shipping?.address_1||o.billing?.address_1, o.shipping?.address_2||o.billing?.address_2, o.shipping?.city||o.billing?.city].filter(Boolean).join(', ') || '—';
  const custCity = (o.shipping?.city||o.billing?.city||'Sharjah') + ', ' + (o.shipping?.country||o.billing?.country||'AE');
  const ship = (o.shipping_lines||[]).map(l => l.method_title).join(', ') || 'Next day';
  const trackingTxt = om.tracking || ('ABQ' + String(o.number || o.id));
  const refTxt = om.ref || ('ABQ-' + String(o.number || o.id));
  const isCod = /cod|cash/i.test(String(o.payment_method||'') + ' ' + String(o.payment_method_title||''));
  const codAmount = isCod ? (Number(o.total||0).toFixed(2) + ' ' + (o.currency||'AED')) : ('0.00 ' + (o.currency||'AED'));
  const totalWeight = (o.line_items||[]).reduce((a,it) => a + (Number(it.quantity||1)*0.5), 0) || 1.0;
  const d = o.date_created ? new Date(o.date_created) : new Date();
  const reqDate = String(d.getDate()).padStart(2,'0')+'/'+String(d.getMonth()+1).padStart(2,'0')+'/'+d.getFullYear();
  const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=0&data=${encodeURIComponent(`ALBARIQ|ORD:${o.number}|REF:${refTxt}|TRK:${trackingTxt}|TEL:${custPhone}`)}`;
  $('waybillContent').innerHTML = `
    <div class="wb-row wb-top">
      <div class="wb-logo-group">
        <div class="wb-logo-badge"><img src="https://albariq.ae/favicon.png" alt="Al Bariq"></div>
        <div><div class="wb-brand-name">Al Bariq</div><div class="wb-brand-sub">Quiqup</div></div>
      </div>
      <div class="wb-top-bc"><div class="wb-bars-sm"></div><div class="wb-bc-num">${esc(trackingTxt)}-1</div></div>
    </div>
    <div class="wb-row"><div class="wb-kv">
      <div class="wb-k">To:</div><div class="wb-v"><b>${esc(custName||'—')}</b></div>
      <div class="wb-k">Phone:</div><div class="wb-v">${esc(custPhone)}</div>
      <div class="wb-k">Address:</div><div class="wb-v">${esc(custAddr)}</div>
      <div class="wb-k">City:</div><div class="wb-v">${esc(custCity)}</div>
    </div></div>
    <div class="wb-row wb-split">
      <div class="wb-split-l"><div class="wb-kv" style="grid-template-columns:72px 1fr">
        <div class="wb-k">Service:</div><div class="wb-v">${esc(ship)}</div>
        <div class="wb-k">Tracking:</div><div class="wb-v">${esc(trackingTxt)}</div>
      </div></div>
      <div class="wb-split-r"><div style="font-size:13px"><b>Weight:</b> ${totalWeight.toFixed(1)} kg</div></div>
    </div>
    <div class="wb-row"><div class="wb-kv" style="grid-template-columns:80px 1fr"><div class="wb-k">Reference:</div><div class="wb-v">${esc(refTxt)}</div></div></div>
    <div class="wb-row wb-cod-row"><div><b>COD:</b> ${esc(codAmount)}</div><div><b>ID:</b> No</div></div>
    <div class="wb-row">
      <div class="wb-kv" style="grid-template-columns:50px 1fr"><div class="wb-k">From:</div><div class="wb-v"><b>Al Bariq Oud &amp; Bokhour</b> (+971 55 217 6976)</div></div>
      <div class="wb-bars-lg"></div>
      <div style="font-size:12px;margin-top:4px;text-align:center"><b>City:</b> Al Yousufi Bldg - Shop 9, Al Majaz 2, Sharjah, AE</div>
    </div>
    <div class="wb-row wb-foot">
      <div class="wb-foot-l"><div><b>Parcels:</b> 1/1</div><div><b>Request Date:</b><br>${esc(reqDate)}</div></div>
      <div class="wb-foot-r"><img class="wb-qr" src="${qrUrl}" alt="QR"></div>
    </div>`;
  $('waybillModal').classList.remove('hidden');
};
window.sendOrderWhatsApp = (id) => {
  const o = state.orders.find(x => x.id === id); if (!o) return;
  const phone = normalizeUaePhone(o.billing?.phone || o.shipping?.phone || '');
  if (!phone) return toast('No phone number');
  const om = extractOrderMeta(o);
  const custName = ((o.billing?.first_name||'')+' '+(o.billing?.last_name||'')).trim();
  const ship = (o.shipping_lines||[]).map(l => l.method_title).join(', ') || 'Quiqup';
  const items = (o.line_items||[]).map(it => `- ${it.name} × ${it.quantity}`).join('\n');
  const msg = `مرحباً ${custName} 🌟\nتم تأكيد طلبك من *Al Bariq Oud & Bokhour*\n\nرقم الطلب: #${o.number}\nالرقم المرجعي: ${om.ref}\n` + (om.tracking ? `رقم التتبع: ${om.tracking}\n` : '') + `الشحن: ${ship}\nالإجمالي: ${o.total} ${o.currency}\n` + (items ? `\nالمنتجات:\n${items}\n` : '') + `\nشكراً لاختيارك البريق للعود والبخور 🤍`;
  window.open(`https://wa.me/${phone}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
};
$('refreshOrdersBtn').onclick = loadOrders;
$('orderStatusFilter').onchange = loadOrders;
$('closeWaybillBtn').onclick = () => $('waybillModal').classList.add('hidden');
$('cancelWaybillBtn').onclick = () => $('waybillModal').classList.add('hidden');
$('confirmPrintBtn').onclick = async () => {
  const id = state.activeWaybillOrderId; window.print();
  if (id) { const r = await api('mark_order_printed', { method: 'POST', body: { id } }); if (r.ok) { state.printedOrders[String(id)] = r.data.printed_at; renderOrdersTable(); } }
};

/* Bilingual Add/Edit Product Modal */
$('addProductBtn').onclick = () => {
  $('modalTitle').textContent = t('newProduct');
  $('mId').value = ''; $('mNameAr').value = ''; $('mNameEn').value = '';
  $('mPrice').value = ''; $('mSale').value = ''; $('mSku').value = '';
  $('mWeight').value = '0.5'; $('mQty').value = '20'; $('mStockStatus').value = 'instock';
  $('mCategory').value = state.activeCat || ''; $('mImageUrl').value = '';
  $('mImagePreview').src = 'https://albariq.ae/favicon.png';
  $('mImageFile').value = '';
  $('mDescAr').value = ''; $('mDescEn').value = '';
  $('productModal').classList.remove('hidden');
};
window.openEditProduct = (id) => {
  const p = state.products.find(x => x.id === id); if (!p) return;
  $('modalTitle').textContent = t('editProduct');
  $('mId').value = p.id;
  $('mNameAr').value = prodNameAr(p);
  $('mNameEn').value = prodNameEn(p);
  $('mPrice').value = p.regular_price || '';
  $('mSale').value = p.sale_price || '';
  $('mSku').value = p.sku || '';
  $('mWeight').value = p.weight || '';
  $('mQty').value = p.stock_quantity ?? '';
  $('mStockStatus').value = p.stock_status || 'instock';
  $('mCategory').value = p.categories?.[0]?.id || '';
  const imgUrl = prodImage(p);
  $('mImageUrl').value = imgUrl;
  $('mImagePreview').src = imgUrl;
  $('mImageFile').value = '';
  $('mDescAr').value = getMeta(p, '_albariq_desc_ar') || getMeta(p, '_albariq_notes_ar');
  $('mDescEn').value = getMeta(p, '_albariq_desc_en') || getMeta(p, '_albariq_notes_en');
  $('productModal').classList.remove('hidden');
};
$('mImageUrl').oninput = () => { if ($('mImageUrl').value.trim()) $('mImagePreview').src = $('mImageUrl').value.trim(); };
$('mImageFile').onchange = async (e) => {
  const file = e.target.files?.[0];
  if (!file) return;
  $('uploadBtnTxt').textContent = t('uploadingImg');
  const fd = new FormData();
  fd.append('image', file);
  const res = await fetch('api.php?action=upload_image', {
    method: 'POST',
    headers: { 'X-CSRF-Token': state.csrf },
    body: fd,
    credentials: 'same-origin',
  });
  const data = await res.json();
  $('uploadBtnTxt').textContent = t('uploadImgBtn');
  if (!res.ok || !data.ok) return toast(data.error || 'Upload error');
  $('mImageUrl').value = data.url;
  $('mImagePreview').src = data.url;
  const prodId = parseInt($('mId').value || '0', 10);
  if (prodId > 0) {
    const up = await api('update_product', { method: 'POST', body: { id: prodId, image_url: data.url } });
    if (up.ok) {
      state._dashCache = null;
      const idx = state.products.findIndex(x => x.id === prodId);
      if (idx >= 0 && up.data.product) state.products[idx] = up.data.product;
      renderProductsTable();
      toast(t('saved'));
      return;
    }
  }
  toast(state.lang === 'ar' ? 'تم رفع الصورة — اضغط حفظ لتأكيد المنتج' : 'Photo uploaded — click Save to apply');
};
$('saveShipRulesBtn').onclick = async () => {
  const r = await api('save_store_settings', { method: 'POST', body: {
    free_shipping_threshold: Number($('cfgFreeShip').value || 500),
    next_day_rate: Number($('cfgStdShip').value || 20),
    same_day_rate: Number($('cfgExpShip').value || 35),
  }});
  toast(r.ok ? t('saved') : (r.data.error || 'Error'));
};
api('store_settings').then(r => {
  if (r.ok) {
    if ($('cfgFreeShip')) $('cfgFreeShip').value = r.data.free_shipping_threshold;
    if ($('cfgStdShip')) $('cfgStdShip').value = r.data.next_day_rate;
    if ($('cfgExpShip')) $('cfgExpShip').value = r.data.same_day_rate;
  }
}).catch(() => {});

$('exportBackupBtn').onclick = async () => {
  const r = await api('export_backup');
  if (!r.ok) return toast(r.data.error || 'Export error');
  const blob = new Blob([JSON.stringify(r.data, null, 2)], { type: 'application/json' });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `albariq_backup_${new Date().toISOString().slice(0,10)}.json`;
  a.click();
  URL.revokeObjectURL(a.href);
  toast(t('saved'));
};
$('closeModalBtn').onclick = () => $('productModal').classList.add('hidden');
$('cancelModalBtn').onclick = () => $('productModal').classList.add('hidden');
$('modalForm').onsubmit = async (e) => {
  e.preventDefault();
  const id = $('mId').value;
  const payload = {
    name: $('mNameEn').value.trim() || $('mNameAr').value.trim(),
    name_ar: $('mNameAr').value.trim(),
    name_en: $('mNameEn').value.trim(),
    regular_price: $('mPrice').value,
    sale_price: $('mSale').value,
    sku: $('mSku').value.trim(),
    weight: $('mWeight').value,
    stock_status: $('mStockStatus').value,
    desc_ar: $('mDescAr').value.trim(),
    desc_en: $('mDescEn').value.trim(),
    description: ($('mDescAr').value.trim() + '\n\n' + $('mDescEn').value.trim()).trim(),
    image_url: $('mImageUrl').value.trim(),
  };
  if ($('mQty').value !== '') { payload.manage_stock = true; payload.stock_quantity = parseInt($('mQty').value, 10); }
  if ($('mCategory').value) payload.categories = [parseInt($('mCategory').value, 10)];
  if (id) payload.id = parseInt(id, 10);
  const r = await api(id ? 'update_product' : 'create_product', { method: 'POST', body: payload });
  if (!r.ok) return toast(r.data.error || 'Error');
  state._dashCache = null;
  $('productModal').classList.add('hidden'); toast(t('saved')); loadProducts(); loadCategories();
};

/* Settings */
$('wcSettingsForm').onsubmit = async (e) => {
  e.preventDefault(); const msg = $('wcConnMsg'); msg.classList.add('hidden');
  const r = await api('save_wc_settings', { method: 'POST', body: { store_url: $('wcUrl').value.trim(), consumer_key: $('wcKey').value.trim(), consumer_secret: $('wcSecret').value.trim() } });
  msg.className = 'alert ' + (r.ok ? 'alert-ok' : 'alert-err');
  msg.textContent = r.ok ? `${t('saved')} (${r.data.total_products})` : (r.data.error || 'Error');
  msg.classList.remove('hidden');
  if (r.ok) { state.wcConfigured = true; $('wcBanner').classList.add('hidden'); loadCategories(); }
};
$('passForm').onsubmit = async (e) => {
  e.preventDefault(); const msg = $('passMsg'); msg.classList.add('hidden');
  const r = await api('change_password', { method: 'POST', body: { current_password: $('curPass').value, new_password: $('newPass').value } });
  msg.className = 'alert ' + (r.ok ? 'alert-ok' : 'alert-err');
  msg.textContent = r.ok ? t('saved') : (r.data.error || 'Error');
  msg.classList.remove('hidden');
  if (r.ok) { $('curPass').value = ''; $('newPass').value = ''; }
};

init();
</script>
</body>
</html>
