<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pinterest — Find ideas you'll love</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<style>
 
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
  --red: #E60023;
  --red-hover: #AD081B;
  --black: #111111;
  --dark: #1a1a1a;
  --gray: #767676;
  --light-gray: #efefef;
  --white: #ffffff;
  --bg: #f8f7f5;
  --sidebar-width: 72px;
  --font-display: 'Playfair Display', serif;
  --font-body: 'DM Sans', sans-serif;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: var(--font-body);
  background: var(--bg);
  color: var(--black);
}

/* ===== UTILITY ===== */
.btn-red {
  background: var(--red);
  color: #fff;
  border: none;
  border-radius: 24px;
  padding: 12px 24px;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: background .2s;
}
.btn-red:hover { background: var(--red-hover); color:#fff; }

.btn-outline {
  background: transparent;
  color: var(--black);
  border: 2px solid var(--black);
  border-radius: 24px;
  padding: 11px 24px;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: background .2s, color .2s;
}
.btn-outline:hover { background: var(--black); color: #fff; }

.btn-gray {
  background: var(--light-gray);
  color: var(--black);
  border: none;
  border-radius: 24px;
  padding: 12px 24px;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: background .2s;
}
.btn-gray:hover { background: #ddd; }

/* ===== LANDING PAGE ===== */
#landing-page {
  min-height: 100vh;
  background: var(--white);
}

.landing-nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 40px;
  background: var(--white);
  position: sticky;
  top: 0;
  z-index: 100;
  border-bottom: 1px solid #eee;
}

.landing-logo {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: var(--font-display);
  font-size: 22px;
  font-weight: 700;
  color: var(--red);
  text-decoration: none;
}

.landing-logo svg { width: 28px; height: 28px; }

.landing-nav-links {
  display: flex;
  gap: 8px;
  list-style: none;
}

.landing-nav-links a {
  color: var(--black);
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  padding: 8px 16px;
  border-radius: 24px;
  transition: background .2s;
}
.landing-nav-links a:hover { background: var(--light-gray); }

.landing-nav-actions { display: flex; gap: 8px; }

.landing-hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 80px 80px 60px;
  min-height: calc(100vh - 70px);
  gap: 60px;
}

.hero-text { flex: 1; max-width: 520px; }

.hero-text h1 {
  font-family: var(--font-display);
  font-size: 52px;
  line-height: 1.15;
  font-weight: 700;
  margin-bottom: 12px;
}

.hero-text h1 span { color: var(--red); }

.hero-text p {
  font-size: 18px;
  color: var(--gray);
  margin-bottom: 32px;
  line-height: 1.6;
}

.hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }

.hero-visual {
  flex: 1;
  max-width: 500px;
  position: relative;
  height: 480px;
}

.hero-pin {
  position: absolute;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0,0,0,.15);
}

.hero-pin img { width: 100%; height: 100%; object-fit: cover; }

.hero-pin-1 { width: 220px; height: 300px; top: 0; left: 60px; transform: rotate(-6deg); }
.hero-pin-2 { width: 200px; height: 260px; top: 80px; left: 230px; transform: rotate(4deg); }
.hero-pin-3 { width: 180px; height: 240px; bottom: 0; left: 20px; transform: rotate(2deg); }

.pin-badge {
  position: absolute;
  top: -16px;
  right: -16px;
  background: #FF6B35;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 22px;
  box-shadow: 0 4px 12px rgba(255,107,53,.4);
  z-index: 10;
}

.hero-text-slide {
  display: inline-block;
  transition: opacity .5s, transform .5s;
}

/* Slide dots */
.slide-dots {
  display: flex;
  gap: 8px;
  margin-top: 24px;
}
.slide-dot {
  width: 10px; height: 10px;
  border-radius: 50%;
  background: #ddd;
  cursor: pointer;
  transition: background .2s;
}
.slide-dot.active { background: var(--red); }

/* ===== MODAL / OVERLAY ===== */
.modal-overlay {
  display: none;
  position: fixed; inset: 0;
  background: rgba(0,0,0,.5);
  z-index: 1000;
  align-items: center;
  justify-content: center;
}
.modal-overlay.active { display: flex; }

.modal-box {
  background: var(--white);
  border-radius: 24px;
  padding: 40px;
  width: 100%;
  max-width: 480px;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  animation: modalIn .25s ease;
}

@keyframes modalIn {
  from { transform: scale(.95); opacity: 0; }
  to   { transform: scale(1);   opacity: 1; }
}

.modal-close {
  position: absolute;
  top: 16px; right: 16px;
  background: var(--light-gray);
  border: none;
  border-radius: 50%;
  width: 36px; height: 36px;
  font-size: 18px;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: background .2s;
}
.modal-close:hover { background: #ddd; }

.modal-title {
  font-family: var(--font-display);
  font-size: 28px;
  font-weight: 700;
  text-align: center;
  margin-bottom: 8px;
}
.modal-subtitle {
  text-align: center;
  color: var(--gray);
  font-size: 14px;
  margin-bottom: 28px;
}

/* Login form */
.form-group { margin-bottom: 16px; }
.form-label { font-size: 13px; font-weight: 600; color: var(--black); margin-bottom: 6px; display: block; }
.form-input {
  width: 100%;
  border: 1.5px solid #ddd;
  border-radius: 16px;
  padding: 12px 16px;
  font-family: var(--font-body);
  font-size: 15px;
  outline: none;
  transition: border-color .2s;
  background: #fff;
}
.form-input:focus { border-color: var(--black); }

.input-wrapper { position: relative; }
.input-wrapper .form-input { padding-right: 44px; }
.toggle-pw {
  position: absolute;
  right: 14px; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  cursor: pointer; font-size: 18px; color: var(--gray);
}

.forgot-link { color: #0074D9; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-block; margin: 4px 0 20px; }
.forgot-link:hover { text-decoration: underline; }

.divider { text-align: center; color: var(--gray); font-size: 13px; margin: 16px 0; position: relative; }
.divider::before, .divider::after {
  content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #eee;
}
.divider::before { left: 0; }
.divider::after { right: 0; }

.google-btn {
  width: 100%;
  border: 1.5px solid #ddd;
  background: #fff;
  border-radius: 24px;
  padding: 12px;
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 10px;
  transition: background .2s;
}
.google-btn:hover { background: var(--light-gray); }

.modal-footer-text { font-size: 13px; color: var(--gray); text-align: center; margin-top: 20px; line-height: 1.5; }
.modal-footer-text a { color: var(--red); text-decoration: none; font-weight: 600; }
.modal-footer-text a:hover { text-decoration: underline; }

/* ===== ONBOARDING MODAL ===== */
.onboarding-progress {
  display: flex; gap: 6px; justify-content: center; margin-bottom: 32px;
}
.progress-bar {
  height: 6px; border-radius: 3px; background: var(--light-gray); flex: 1; max-width: 80px;
  transition: background .4s;
}
.progress-bar.active { background: var(--red); }
.progress-bar.done { background: #ffb3b3; }

.onboarding-emoji { font-size: 40px; text-align: center; margin-bottom: 12px; }
.onboarding-title { font-family: var(--font-display); font-size: 30px; font-weight: 700; margin-bottom: 8px; }
.onboarding-subtitle { font-size: 15px; color: var(--gray); margin-bottom: 28px; line-height: 1.5; }

.gender-btn {
  width: 100%;
  background: var(--light-gray);
  border: 2px solid transparent;
  border-radius: 16px;
  padding: 16px;
  font-family: var(--font-body);
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  margin-bottom: 12px;
  transition: all .2s;
  text-align: center;
}
.gender-btn:hover, .gender-btn.selected {
  background: #fff;
  border-color: var(--black);
}

/* Interest grid */
.interest-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  max-height: 380px;
  overflow-y: auto;
  margin-bottom: 20px;
  padding-right: 4px;
}

.interest-card {
  border-radius: 16px;
  overflow: hidden;
  cursor: pointer;
  position: relative;
  border: 3px solid transparent;
  transition: border-color .2s, transform .2s;
  aspect-ratio: 1;
  background: #ddd;
}

.interest-card img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
}

.interest-card-label {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  background: linear-gradient(transparent, rgba(0,0,0,.7));
  color: #fff;
  padding: 16px 8px 8px;
  font-size: 13px;
  font-weight: 600;
}

.interest-card.selected { border-color: var(--red); transform: scale(.97); }
.interest-card.selected::after {
  content: '✓';
  position: absolute;
  top: 8px; right: 8px;
  background: var(--red);
  color: white;
  border-radius: 50%;
  width: 22px; height: 22px;
  display: flex; align-items: center; justify-content: center;
  font-size: 13px;
  font-weight: 700;
}

.interest-count {
  text-align: center;
  font-size: 14px;
  color: var(--gray);
  margin-bottom: 8px;
}

/* ===== MAIN APP ===== */
#app-page { display: none; min-height: 100vh; }

.app-layout {
  display: flex;
  min-height: 100vh;
}

/* Sidebar */
.sidebar {
  width: var(--sidebar-width);
  background: var(--white);
  position: fixed;
  left: 0; top: 0;
  height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 16px 0;
  z-index: 200;
  border-right: 1px solid #eee;
  gap: 4px;
}

.sidebar-logo {
  color: var(--red);
  margin-bottom: 16px;
  cursor: pointer;
}

.sidebar-btn {
  width: 48px; height: 48px;
  border-radius: 50%;
  border: none;
  background: transparent;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px;
  color: var(--black);
  transition: background .2s;
  position: relative;
}
.sidebar-btn:hover, .sidebar-btn.active {
  background: var(--light-gray);
}
.sidebar-btn.active { background: var(--light-gray); }

.sidebar-bottom { margin-top: auto; }

/* Top bar */
.topbar {
  position: fixed;
  top: 0; left: var(--sidebar-width); right: 0;
  height: 60px;
  background: var(--white);
  display: flex;
  align-items: center;
  padding: 0 20px;
  gap: 12px;
  z-index: 100;
  border-bottom: 1px solid #eee;
}

.search-bar {
  flex: 1;
  background: var(--light-gray);
  border: none;
  border-radius: 24px;
  padding: 10px 18px 10px 40px;
  font-family: var(--font-body);
  font-size: 15px;
  outline: none;
  transition: background .2s;
}
.search-bar:focus { background: #e6e6e6; }

.search-wrapper {
  flex: 1;
  position: relative;
}
.search-wrapper::before {
  content: '🔍';
  position: absolute;
  left: 14px; top: 50%;
  transform: translateY(-50%);
  font-size: 14px;
  pointer-events: none;
}

.topbar-right {
  display: flex; align-items: center; gap: 12px;
}

.mic-btn {
  background: var(--light-gray);
  border: none;
  border-radius: 50%;
  width: 40px; height: 40px;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  font-size: 18px;
  transition: background .2s;
}
.mic-btn:hover { background: #ddd; }

.user-avatar {
  width: 40px; height: 40px;
  border-radius: 50%;
  background: var(--gray);
  display: flex; align-items: center; justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  user-select: none;
}

.topbar-dropdown { position: relative; }
.dropdown-arrow { font-size: 12px; cursor: pointer; }

/* Main content area */
.main-content {
  margin-left: var(--sidebar-width);
  padding-top: 60px;
  flex: 1;
  min-height: 100vh;
}

/* ===== PAGES ===== */
.page { display: none; }
.page.active { display: block; }

/* Home feed */
.pin-grid {
  columns: 5;
  column-gap: 12px;
  padding: 20px;
}

@media (max-width: 1400px) { .pin-grid { columns: 4; } }
@media (max-width: 1100px) { .pin-grid { columns: 3; } }
@media (max-width: 768px)  { .pin-grid { columns: 2; } }

.pin-card {
  break-inside: avoid;
  border-radius: 18px;
  overflow: hidden;
  margin-bottom: 12px;
  position: relative;
  cursor: pointer;
  background: #ddd;
  transition: transform .2s, box-shadow .2s;
}
.pin-card:hover { transform: scale(1.01); box-shadow: 0 8px 24px rgba(0,0,0,.15); }

.pin-card img {
  width: 100%;
  display: block;
}

.pin-card-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,.2);
  opacity: 0;
  transition: opacity .2s;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 12px;
  border-radius: 18px;
}
.pin-card:hover .pin-card-overlay { opacity: 1; }

.save-btn-overlay {
  background: var(--red);
  color: white;
  border: none;
  border-radius: 24px;
  padding: 8px 16px;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  align-self: flex-end;
  transition: background .2s;
}
.save-btn-overlay:hover { background: var(--red-hover); }

.pin-actions-overlay {
  display: flex;
  gap: 8px;
  justify-content: flex-end;
}
.pin-action-btn {
  background: rgba(255,255,255,.9);
  border: none;
  border-radius: 50%;
  width: 32px; height: 32px;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  font-size: 15px;
  transition: background .2s;
}
.pin-action-btn:hover { background: white; }

/* ===== TODAY PAGE ===== */
.today-page { padding: 40px 60px; }
.today-date { font-size: 14px; font-weight: 600; color: var(--gray); margin-bottom: 4px; }
.today-title { font-family: var(--font-display); font-size: 36px; font-weight: 700; margin-bottom: 32px; }

.today-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.today-card {
  border-radius: 20px;
  overflow: hidden;
  position: relative;
  cursor: pointer;
  min-height: 280px;
  background: #ddd;
}

.today-card img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  min-height: 280px;
}

.today-card-label {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  background: linear-gradient(transparent, rgba(0,0,0,.65));
  color: white;
  padding: 40px 20px 20px;
}

.today-card-subtitle { font-size: 12px; opacity: .8; margin-bottom: 4px; }
.today-card-title { font-size: 20px; font-weight: 700; }

/* ===== PROFILE PAGE ===== */
.profile-page { padding: 20px 40px; }
.profile-header { display: flex; align-items: center; gap: 20px; margin-bottom: 32px; }
.profile-avatar-lg {
  width: 72px; height: 72px;
  border-radius: 50%;
  background: var(--gray);
  display: flex; align-items: center; justify-content: center;
  color: white; font-size: 28px; font-weight: 700;
}
.profile-name { font-family: var(--font-display); font-size: 24px; font-weight: 700; }
.profile-meta { color: var(--gray); font-size: 14px; margin-top: 4px; }
.share-profile-btn { margin-left: auto; }

.profile-tabs {
  display: flex;
  gap: 4px;
  border-bottom: 1px solid #eee;
  margin-bottom: 24px;
}
.profile-tab {
  background: none;
  border: none;
  padding: 12px 20px;
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  color: var(--gray);
  border-bottom: 2px solid transparent;
  transition: color .2s, border-color .2s;
}
.profile-tab.active { color: var(--black); border-bottom-color: var(--black); }

.profile-create-btn { position: absolute; right: 40px; top: 100px; }

.empty-state {
  text-align: center;
  padding: 60px 20px;
}
.empty-state-img { font-size: 80px; margin-bottom: 20px; }
.empty-state-title { font-family: var(--font-display); font-size: 22px; font-weight: 700; margin-bottom: 8px; }
.empty-state-text { color: var(--gray); font-size: 15px; max-width: 380px; margin: 0 auto 24px; line-height: 1.5; }

/* ===== SIDE PANEL ===== */
.side-panel {
  position: fixed;
  left: var(--sidebar-width);
  top: 60px;
  width: 320px;
  height: calc(100vh - 60px);
  background: var(--white);
  border-right: 1px solid #eee;
  z-index: 150;
  transform: translateX(-100%);
  transition: transform .3s ease;
  overflow-y: auto;
  padding: 20px;
}
.side-panel.open { transform: translateX(0); }

.side-panel-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid #eee;
}

.side-panel-title { font-size: 20px; font-weight: 700; }
.side-panel-close {
  margin-left: auto;
  background: none;
  border: none;
  font-size: 22px;
  cursor: pointer;
  color: var(--gray);
}

.panel-item {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 14px;
  border-radius: 16px;
  cursor: pointer;
  transition: background .2s;
  text-decoration: none;
  color: var(--black);
  margin-bottom: 4px;
}
.panel-item:hover { background: var(--light-gray); }

.panel-item-icon {
  width: 48px; height: 48px;
  border-radius: 12px;
  background: var(--light-gray);
  display: flex; align-items: center; justify-content: center;
  font-size: 22px;
  flex-shrink: 0;
}

.panel-item-text h4 { font-size: 15px; font-weight: 600; margin-bottom: 2px; }
.panel-item-text p { font-size: 13px; color: var(--gray); line-height: 1.4; }

/* Settings panel */
.settings-section { margin-bottom: 24px; }
.settings-section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--gray); letter-spacing: 1px; margin-bottom: 8px; }
.settings-link {
  display: flex;
  align-items: center;
  padding: 10px 0;
  font-size: 15px;
  cursor: pointer;
  color: var(--black);
  text-decoration: none;
  gap: 8px;
  border-radius: 8px;
  transition: color .2s;
}
.settings-link:hover { color: var(--red); }
.settings-link .ext-icon { margin-left: auto; font-size: 12px; color: var(--gray); }

/* Messages panel */
.new-msg-btn {
  display: flex; align-items: center; gap: 12px;
  padding: 14px;
  border-radius: 16px;
  cursor: pointer;
  background: none;
  border: none;
  width: 100%;
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 600;
  transition: background .2s;
  margin-bottom: 4px;
}
.new-msg-btn:hover { background: var(--light-gray); }

.new-msg-icon {
  width: 44px; height: 44px;
  border-radius: 50%;
  background: var(--red);
  color: white;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
}

/* Notifications panel */
.notification-empty {
  text-align: center;
  padding: 40px 20px;
}
.notification-empty img { font-size: 64px; }

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #ddd; border-radius: 3px; }

/* ===== EXPLORE FEATURED ===== */
.section-title {
  font-family: var(--font-display);
  font-size: 22px;
  font-weight: 700;
  padding: 20px 20px 12px;
}

.featured-scroll {
  display: flex;
  gap: 12px;
  padding: 0 20px 20px;
  overflow-x: auto;
}
.featured-scroll::-webkit-scrollbar { height: 0; }

.featured-card {
  border-radius: 16px;
  overflow: hidden;
  flex-shrink: 0;
  width: 180px;
  background: #ddd;
  cursor: pointer;
  position: relative;
}
.featured-card img { width: 100%; height: 120px; object-fit: cover; display: block; }
.featured-card-title { padding: 8px 12px; font-size: 13px; font-weight: 600; }

/* ===== INFO PAGES ===== */
.info-page { padding: 60px 80px; max-width: 900px; margin: 0 auto; }
.info-page h1 { font-family: var(--font-display); font-size: 40px; font-weight: 700; margin-bottom: 20px; }
.info-page p { font-size: 16px; color: var(--gray); line-height: 1.7; margin-bottom: 16px; }
.info-page h2 { font-family: var(--font-display); font-size: 26px; font-weight: 700; margin: 32px 0 12px; }

/* ===== LANDING INFO PAGES (no sidebar) ===== */
#about-landing, #business-landing, #create-landing, #news-landing {
  min-height: 100vh;
  background: var(--white);
}

.landing-info-hero {
  padding: 80px;
  background: linear-gradient(135deg, #fff0f0 0%, #fff 60%);
  min-height: 60vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.landing-info-hero h1 {
  font-family: var(--font-display);
  font-size: 56px;
  font-weight: 700;
  margin-bottom: 20px;
  max-width: 600px;
  line-height: 1.1;
}
.landing-info-hero h1 span { color: var(--red); }
.landing-info-hero p { font-size: 20px; color: var(--gray); max-width: 500px; line-height: 1.6; }

.info-cards {
  padding: 60px 80px;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.info-card {
  background: var(--bg);
  border-radius: 20px;
  padding: 28px;
}
.info-card-icon { font-size: 36px; margin-bottom: 16px; }
.info-card h3 { font-family: var(--font-display); font-size: 20px; font-weight: 700; margin-bottom: 8px; }
.info-card p { font-size: 14px; color: var(--gray); line-height: 1.6; }

/* Signup modal */
.signup-steps { display: none; }
.signup-step { display: none; }
.signup-step.active { display: block; }

/* Responsive */
@media (max-width: 768px) {
  .landing-hero { flex-direction: column; padding: 40px 20px; }
  .hero-visual { display: none; }
  .landing-nav { padding: 12px 20px; }
  .landing-nav-links { display: none; }
  .pin-grid { columns: 2; }
  .today-grid { grid-template-columns: 1fr; }
  .info-cards { grid-template-columns: 1fr; padding: 40px 20px; }
  .landing-info-hero { padding: 40px 20px; }
  .landing-info-hero h1 { font-size: 36px; }
}

</style>
<!-- ===================== LANDING PAGE ===================== -->
<div id="landing-page">
  <nav class="landing-nav">
    <a class="landing-logo" href="#" onclick="backToLanding(); return false;">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      Pinterest
    </a>
    <ul class="landing-nav-links">
      <li><a href="#" onclick="showLandingSection('about-landing'); return false;">About</a></li>
      <li><a href="#" onclick="showLandingSection('business-landing'); return false;">Businesses</a></li>
      <li><a href="#" onclick="showLandingSection('create-landing'); return false;">Create</a></li>
      <li><a href="#" onclick="showLandingSection('news-landing'); return false;">News</a></li>
    </ul>
    <div class="landing-nav-actions">
      <button class="btn-red" onclick="openLogin()">Log in</button>
      <button class="btn-outline" onclick="openSignup()">Sign up</button>
    </div>
  </nav>

  <section class="landing-hero">
    <div class="hero-text">
      <h1>
        <span id="hero-prefix" class="hero-text-slide" style="transition: opacity .3s;">Find ideas for</span><br>
        <span id="hero-highlight" class="hero-text-slide" style="color: var(--red); transition: opacity .3s;">cozy home decor</span>
      </h1>
      <p>Discover billions of ideas to try with a free Pinterest account.</p>
      <div class="hero-actions">
        <button class="btn-red" onclick="openSignup()" style="font-size:16px; padding:14px 32px;">Get started</button>
        <button class="btn-gray" onclick="openLogin()" style="font-size:16px; padding:14px 32px;">Log in</button>
      </div>
      <div class="slide-dots" id="slide-dots">
        <div class="slide-dot active" onclick="slideIdx=0;updateSlide()"></div>
        <div class="slide-dot" onclick="slideIdx=1;updateSlide()"></div>
        <div class="slide-dot" onclick="slideIdx=2;updateSlide()"></div>
        <div class="slide-dot" onclick="slideIdx=3;updateSlide()"></div>
        <div class="slide-dot" onclick="slideIdx=4;updateSlide()"></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="pin-badge">📌</div>
      <div class="hero-pin hero-pin-1">
        <img src="https://picsum.photos/seed/hero1/300/400" alt="Pin">
      </div>
      <div class="hero-pin hero-pin-2">
        <img src="https://picsum.photos/seed/hero2/280/360" alt="Pin">
      </div>
      <div class="hero-pin hero-pin-3">
        <img src="https://picsum.photos/seed/hero3/260/320" alt="Pin">
      </div>
    </div>
  </section>
</div>

<!-- ===================== LANDING INFO PAGES ===================== -->

<!-- About -->
<div id="about-landing" class="landing-page-section" style="display:none;">
  <nav class="landing-nav">
    <a class="landing-logo" href="#" onclick="backToLanding(); return false;">
      <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      Pinterest
    </a>
    <ul class="landing-nav-links">
      <li><a href="#" onclick="showLandingSection('about-landing'); return false;">About</a></li>
      <li><a href="#" onclick="showLandingSection('business-landing'); return false;">Businesses</a></li>
      <li><a href="#" onclick="showLandingSection('create-landing'); return false;">Create</a></li>
      <li><a href="#" onclick="showLandingSection('news-landing'); return false;">News</a></li>
    </ul>
    <div class="landing-nav-actions">
      <button class="btn-red" onclick="openLogin()">Log in</button>
      <button class="btn-outline" onclick="openSignup()">Sign up</button>
    </div>
  </nav>
  <div class="landing-info-hero">
    <h1>About <span>Pinterest</span></h1>
    <p>Pinterest is the world's catalog of ideas — a place where people discover things they love and want to try.</p>
  </div>
  <div class="info-cards">
    <div class="info-card">
      <div class="info-card-icon">🌍</div>
      <h3>Global Reach</h3>
      <p>Over 450 million people around the world use Pinterest every month to find and save inspiring ideas.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">💡</div>
      <h3>Positive Discovery</h3>
      <p>Pinterest is built on positivity — we help people find ideas that make them feel good and inspire action.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">🚀</div>
      <h3>Our Mission</h3>
      <p>Bring everyone the inspiration to create a life they love, one pin at a time.</p>
    </div>
  </div>
</div>

<!-- Businesses -->
<div id="business-landing" class="landing-page-section" style="display:none;">
  <nav class="landing-nav">
    <a class="landing-logo" href="#" onclick="backToLanding(); return false;">
      <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      Pinterest
    </a>
    <ul class="landing-nav-links">
      <li><a href="#" onclick="showLandingSection('about-landing'); return false;">About</a></li>
      <li><a href="#" onclick="showLandingSection('business-landing'); return false;">Businesses</a></li>
      <li><a href="#" onclick="showLandingSection('create-landing'); return false;">Create</a></li>
      <li><a href="#" onclick="showLandingSection('news-landing'); return false;">News</a></li>
    </ul>
    <div class="landing-nav-actions">
      <button class="btn-red" onclick="openLogin()">Log in</button>
      <button class="btn-outline" onclick="openSignup()">Sign up</button>
    </div>
  </nav>
  <div class="landing-info-hero">
    <h1>Grow your <span>Business</span></h1>
    <p>Pinterest is where people discover what to buy next. Reach over 450M monthly active users who are ready to act.</p>
  </div>
  <div class="info-cards">
    <div class="info-card">
      <div class="info-card-icon">📈</div>
      <h3>Advertising</h3>
      <p>Promote your products with Pinterest Ads and reach people at the right moment in their journey.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">🛍️</div>
      <h3>Shopping</h3>
      <p>Connect your catalog and let shoppers discover and buy your products directly on Pinterest.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">📊</div>
      <h3>Analytics</h3>
      <p>Track your content performance with detailed analytics and understand what resonates with your audience.</p>
    </div>
  </div>
</div>

<!-- Create -->
<div id="create-landing" class="landing-page-section" style="display:none;">
  <nav class="landing-nav">
    <a class="landing-logo" href="#" onclick="backToLanding(); return false;">
      <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      Pinterest
    </a>
    <ul class="landing-nav-links">
      <li><a href="#" onclick="showLandingSection('about-landing'); return false;">About</a></li>
      <li><a href="#" onclick="showLandingSection('business-landing'); return false;">Businesses</a></li>
      <li><a href="#" onclick="showLandingSection('create-landing'); return false;">Create</a></li>
      <li><a href="#" onclick="showLandingSection('news-landing'); return false;">News</a></li>
    </ul>
    <div class="landing-nav-actions">
      <button class="btn-red" onclick="openLogin()">Log in</button>
      <button class="btn-outline" onclick="openSignup()">Sign up</button>
    </div>
  </nav>
  <div class="landing-info-hero">
    <h1>Start <span>Creating</span></h1>
    <p>Share your ideas with the world. Pin photos, videos, and links to curated boards that inspire others.</p>
  </div>
  <div class="info-cards">
    <div class="info-card">
      <div class="info-card-icon">📌</div>
      <h3>Pins</h3>
      <p>Save images, videos, and links from across the web, or upload your own content to share your ideas.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">🗂️</div>
      <h3>Boards</h3>
      <p>Organize your pins into beautiful boards by theme, project, or anything you love.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">✂️</div>
      <h3>Collages</h3>
      <p>Mix and match ideas to build your vision and create something entirely new and unique.</p>
    </div>
  </div>
</div>

<!-- News -->
<div id="news-landing" class="landing-page-section" style="display:none;">
  <nav class="landing-nav">
    <a class="landing-logo" href="#" onclick="backToLanding(); return false;">
      <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      Pinterest
    </a>
    <ul class="landing-nav-links">
      <li><a href="#" onclick="showLandingSection('about-landing'); return false;">About</a></li>
      <li><a href="#" onclick="showLandingSection('business-landing'); return false;">Businesses</a></li>
      <li><a href="#" onclick="showLandingSection('create-landing'); return false;">Create</a></li>
      <li><a href="#" onclick="showLandingSection('news-landing'); return false;">News</a></li>
    </ul>
    <div class="landing-nav-actions">
      <button class="btn-red" onclick="openLogin()">Log in</button>
      <button class="btn-outline" onclick="openSignup()">Sign up</button>
    </div>
  </nav>
  <div class="landing-info-hero">
    <h1>Pinterest <span>Newsroom</span></h1>
    <p>The latest news, announcements, and updates from Pinterest.</p>
  </div>
  <div class="info-cards">
    <div class="info-card">
      <div class="info-card-icon">🗞️</div>
      <h3>Product Updates</h3>
      <p>Stay up to date with the latest Pinterest features, tools, and product improvements rolling out to users worldwide.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">🤝</div>
      <h3>Partnerships</h3>
      <p>Learn about our latest brand collaborations, integrations, and partnerships that enhance the Pinterest experience.</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">🌱</div>
      <h3>Trends Report</h3>
      <p>Explore our latest Pinterest Predicts trend report — what people are pinning and planning for the year ahead.</p>
    </div>
  </div>
</div>


<!-- ===================== LOGIN MODAL ===================== -->
<div class="modal-overlay" id="login-modal">
  <div class="modal-box" style="max-width: 920px; display: flex; gap: 0; padding: 0; overflow: hidden;">
    <!-- Left: Form -->
    <div style="flex:1; padding: 48px 40px;">
      <button class="modal-close" onclick="closeLogin()">✕</button>
      <div class="modal-title">Welcome to Pinterest</div>
      <form onsubmit="handleLogin(event)" style="margin-top: 24px;">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-input" id="login-email" placeholder="Email" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-wrapper">
            <input type="password" class="form-input" id="login-pass" placeholder="Password" required>
            <button type="button" class="toggle-pw" onclick="togglePassword('login-pass')">👁</button>
          </div>
        </div>
        <a href="#" class="forgot-link">Forgot your password?</a>
        <button type="submit" class="btn-red w-100" style="width:100%; margin-bottom: 12px;">Log in</button>
        <button type="button" class="google-btn" onclick="handleGoogleLogin()">
          <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 0 0 2.38-5.88c0-.57-.05-.66-.15-1.18z"/><path fill="#34A853" d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2a4.8 4.8 0 0 1-7.18-2.54H1.83v2.07A8 8 0 0 0 8.98 17z"/><path fill="#FBBC05" d="M4.5 10.52a4.8 4.8 0 0 1 0-3.04V5.41H1.83a8 8 0 0 0 0 7.18l2.67-2.07z"/><path fill="#EA4335" d="M8.98 4.18c1.17 0 2.23.4 3.06 1.2l2.3-2.3A8 8 0 0 0 1.83 5.4L4.5 7.49a4.77 4.77 0 0 1 4.48-3.3z"/></svg>
          Continue with Google
        </button>
        <p style="text-align:center;font-size:13px;color:var(--gray);margin-top:16px;">Facebook login is no longer available. <a href="#" style="color:var(--black);font-weight:600;">Update login method</a></p>
        <p class="modal-footer-text">Not on Pinterest yet? <a href="#" onclick="closeLogin(); openSignup(); return false;">Sign up</a></p>
        <p class="modal-footer-text">Are you a business? <a href="#">Get started here!</a></p>
        <p style="font-size:11px;color:var(--gray);text-align:center;margin-top:12px;line-height:1.5;">
          By continuing, you agree to Pinterest's <a href="#" style="color:var(--black);">Terms of Service</a> and acknowledge you've read our <a href="#" style="color:var(--black);">Privacy Policy</a>. <a href="#" style="color:var(--black);">Notice at collection</a>.
        </p>
      </form>
    </div>
    <!-- Right: QR Code -->
    <div style="width: 340px; background: #f8f7f5; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px;">
      <div style="background: white; border-radius: 20px; padding: 24px; text-align: center;">
        <div style="font-size: 80px; margin-bottom: 16px; background: #111; border-radius: 12px; padding: 16px; display: inline-block; color: white;">
          <svg width="80" height="80" viewBox="0 0 80 80" fill="white">
            <rect x="5" y="5" width="30" height="30" rx="3" fill="none" stroke="white" stroke-width="3"/>
            <rect x="12" y="12" width="16" height="16" fill="white"/>
            <rect x="45" y="5" width="30" height="30" rx="3" fill="none" stroke="white" stroke-width="3"/>
            <rect x="52" y="12" width="16" height="16" fill="white"/>
            <rect x="5" y="45" width="30" height="30" rx="3" fill="none" stroke="white" stroke-width="3"/>
            <rect x="12" y="52" width="16" height="16" fill="white"/>
            <rect x="45" y="45" width="8" height="8" fill="white"/>
            <rect x="57" y="45" width="8" height="8" fill="white"/>
            <rect x="45" y="57" width="8" height="8" fill="white"/>
            <rect x="57" y="57" width="8" height="8" fill="white"/>
            <rect x="69" y="45" width="6" height="6" fill="white"/>
            <rect x="45" y="69" width="6" height="6" fill="white"/>
            <rect x="63" y="69" width="12" height="6" fill="white"/>
          </svg>
        </div>
        <h3 style="font-family: var(--font-display); font-size: 20px; font-weight: 700; margin-bottom: 8px;">Log in instantly</h3>
        <p style="font-size: 14px; color: var(--gray); line-height: 1.5;">Scan QR code with your phone and confirm login in the Pinterest app</p>
      </div>
    </div>
  </div>
</div>


<!-- ===================== SIGNUP MODAL ===================== -->
<div class="modal-overlay" id="signup-modal">
  <div class="modal-box">
    <button class="modal-close" onclick="closeSignup()">✕</button>
    <div class="modal-title" style="font-size:24px;">Create your account</div>
    <form onsubmit="handleSignup(event)" style="margin-top:24px;">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" class="form-input" id="signup-email" placeholder="Email" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrapper">
          <input type="password" class="form-input" id="signup-pass" placeholder="Create a password" required>
          <button type="button" class="toggle-pw" onclick="togglePassword('signup-pass')">👁</button>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Age</label>
        <input type="number" class="form-input" placeholder="Age" min="13" max="120">
      </div>
      <button type="submit" class="btn-red" style="width:100%; margin-bottom:12px;">Continue</button>
      <div class="divider">OR</div>
      <button type="button" class="google-btn" onclick="handleGoogleSignup()">
        <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 0 0 2.38-5.88c0-.57-.05-.66-.15-1.18z"/><path fill="#34A853" d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2a4.8 4.8 0 0 1-7.18-2.54H1.83v2.07A8 8 0 0 0 8.98 17z"/><path fill="#FBBC05" d="M4.5 10.52a4.8 4.8 0 0 1 0-3.04V5.41H1.83a8 8 0 0 0 0 7.18l2.67-2.07z"/><path fill="#EA4335" d="M8.98 4.18c1.17 0 2.23.4 3.06 1.2l2.3-2.3A8 8 0 0 0 1.83 5.4L4.5 7.49a4.77 4.77 0 0 1 4.48-3.3z"/></svg>
        Continue with Google
      </button>
      <p class="modal-footer-text" style="margin-top:16px;">Already a member? <a href="#" onclick="closeSignup(); openLogin(); return false;">Log in</a></p>
      <p class="modal-footer-text">Are you a business? <a href="#">Get started here!</a></p>
      <p style="font-size:11px;color:var(--gray);text-align:center;margin-top:12px;line-height:1.5;">
        By continuing, you agree to Pinterest's <a href="#" style="color:var(--black);">Terms of Service</a> and acknowledge you've read our <a href="#" style="color:var(--black);">Privacy Policy</a>. <a href="#" style="color:var(--black);">Notice at collection</a>.
      </p>
    </form>
  </div>
</div>


<!-- ===================== ONBOARDING MODAL ===================== -->
<div class="modal-overlay" id="onboarding-modal">
  <div class="modal-box">
    <!-- Progress bars -->
    <div class="onboarding-progress">
      <div class="progress-bar active"></div>
      <div class="progress-bar"></div>
      <div class="progress-bar"></div>
      <div class="progress-bar"></div>
      <div class="progress-bar"></div>
    </div>

    <!-- Step 1: Date of Birth -->
    <div id="ob-dob">
      <div class="onboarding-emoji">🎂</div>
      <div class="onboarding-title">Enter your birthdate</div>
      <div class="onboarding-subtitle">To help keep Pinterest safe, we now require your birthdate. Your birthdate also helps us provide more personalized recommendations. We won't share this information without your permission.</div>
      <div class="form-group">
        <input type="date" class="form-input" id="dob-input" placeholder="dd-mm-yyyy">
      </div>
      <p style="font-size:13px;color:var(--gray);text-align:center;margin-bottom:20px;">Use your own birthday, even if this a business account</p>
      <button class="btn-gray" style="width:100%;font-size:16px;" onclick="if(document.getElementById('dob-input').value){nextOnboarding()}else{alert('Please enter your birthdate.')}">Create account</button>
      <p style="font-size:11px;color:var(--gray);text-align:center;margin-top:12px;line-height:1.5;">By continuing, you agree to Pinterest's <a href="#" style="color:var(--black);">Terms of Service</a> and acknowledge you've read our <a href="#" style="color:var(--black);">Privacy Policy</a>.</p>
      <p style="text-align:center;margin-top:12px;font-size:14px;">Already a member? <a href="#" onclick="document.getElementById('onboarding-modal').classList.remove('active'); openLogin(); return false;" style="font-weight:700;color:var(--black);">Log in</a></p>
      <p style="text-align:center;font-size:14px;">Are you a business? <a href="#" style="font-weight:700;color:var(--black);">Get started here!</a></p>
    </div>

    <!-- Step 2: Name -->
    <div id="ob-name" style="display:none;">
      <div style="height:6px;background:var(--light-gray);border-radius:3px;margin-bottom:32px;">
        <div style="width:40%;height:100%;background:var(--red);border-radius:3px;"></div>
      </div>
      <div class="onboarding-title" style="font-size:28px;">Nice to meet you!<br>What's your name?</div>
      <div class="onboarding-subtitle">Your answers to the next few questions will help us find the right ideas for you</div>
      <div class="form-group">
        <label class="form-label">Name</label>
        <input type="text" class="form-input" id="name-input" placeholder="Name" value="">
      </div>
      <p style="font-size:13px;color:var(--gray);margin-bottom:20px;" id="ob-email-display"></p>
      <button class="btn-red" style="width:100%;font-size:16px;" onclick="if(document.getElementById('name-input').value){state.currentUser.displayName=document.getElementById('name-input').value;nextOnboarding();}else{alert('Please enter your name.')}">Continue</button>
      <p style="text-align:center;margin-top:16px;font-size:14px;">Already have a Pinterest account? <a href="#" onclick="document.getElementById('onboarding-modal').classList.remove('active'); openLogin(); return false;" style="font-weight:700;color:var(--black);">Log in instead</a></p>
    </div>

    <!-- Step 3: Gender -->
    <div id="ob-gender" style="display:none;">
      <div style="height:6px;background:var(--light-gray);border-radius:3px;margin-bottom:32px;">
        <div style="width:60%;height:100%;background:var(--red);border-radius:3px;"></div>
      </div>
      <div class="onboarding-title" style="font-size:28px;">How do you identify?</div>
      <p style="font-size:14px;color:var(--gray);margin-bottom:24px;">This information will always be private</p>
      <button class="gender-btn" onclick="selectGender(this)">Female</button>
      <button class="gender-btn" onclick="selectGender(this)">Male</button>
      <button class="gender-btn" onclick="selectGender(this)">Other</button>
    </div>

    <!-- Step 4: Location -->
    <div id="ob-location" style="display:none;">
      <div style="height:6px;background:var(--light-gray);border-radius:3px;margin-bottom:32px;">
        <div style="width:80%;height:100%;background:var(--red);border-radius:3px;"></div>
      </div>
      <div class="onboarding-title" style="font-size:24px;">Where do you live, and what language do you speak?</div>
      <p style="font-size:14px;color:var(--gray);margin-bottom:24px;">This information will always be private</p>
      <div class="form-group">
        <label class="form-label">Country</label>
        <select class="form-input" id="country-select">
          <option>India (भारत)</option>
          <option>United States</option>
          <option>United Kingdom</option>
          <option>Canada</option>
          <option>Australia</option>
          <option>Germany</option>
          <option>France</option>
          <option>Japan</option>
          <option>Brazil</option>
          <option>Mexico</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Language</label>
        <select class="form-input" id="language-select">
          <option>English (US)</option>
          <option>Hindi</option>
          <option>Spanish</option>
          <option>French</option>
          <option>German</option>
          <option>Portuguese</option>
          <option>Japanese</option>
          <option>Arabic</option>
          <option>Korean</option>
        </select>
      </div>
      <button class="btn-red" style="width:100%;font-size:16px;" onclick="nextOnboarding()">Continue</button>
    </div>

    <!-- Step 5: Interests -->
    <div id="ob-interests" style="display:none;">
      <div style="height:6px;background:var(--light-gray);border-radius:3px;margin-bottom:20px;">
        <div style="width:100%;height:100%;background:var(--red);border-radius:3px;"></div>
      </div>
      <div class="onboarding-title" style="font-size:24px;margin-bottom:16px;">What are you in the mood to do?</div>
      <div id="interest-count" class="interest-count">Pick 3 or more to continue</div>
      <div class="interest-grid" id="interest-grid"></div>
      <button class="btn-gray" id="interests-continue" style="width:100%;font-size:16px;" onclick="finishOnboarding()" disabled>Done</button>
    </div>
  </div>
</div>


<!-- ===================== MAIN APP ===================== -->
<div id="app-page" style="display:none;">
  <div class="app-layout">

    <!-- SIDEBAR -->
    <nav class="sidebar">
      <!-- Logo -->
      <div class="sidebar-logo" onclick="navigateTo('home')">
        <svg viewBox="0 0 24 24" fill="currentColor" width="32" height="32"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
      </div>

      <button class="sidebar-btn active" id="nav-home" title="Home" onclick="navigateTo('home')">🏠</button>
      <button class="sidebar-btn" id="nav-explore" title="Explore" onclick="navigateTo('today')">🧭</button>
      <button class="sidebar-btn" id="nav-boards" title="Saved" onclick="navigateTo('profile')">⊞</button>
      <button class="sidebar-btn" id="nav-create" title="Create" onclick="togglePanel('panel-create')">➕</button>
      <button class="sidebar-btn" id="nav-notif" title="Notifications" onclick="togglePanel('panel-notifications')">🔔</button>
      <button class="sidebar-btn" id="nav-msg" title="Messages" onclick="togglePanel('panel-messages')">💬</button>

      <div class="sidebar-bottom">
        <button class="sidebar-btn" id="nav-settings" title="Settings" onclick="togglePanel('panel-settings')">⚙️</button>
      </div>
    </nav>

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="search-wrapper">
        <input type="text" class="search-bar" placeholder="Search" id="main-search">
      </div>
      <div class="topbar-right">
        <button class="mic-btn" title="Voice search">🎤</button>
        <div style="display:flex;align-items:center;gap:6px;cursor:pointer;">
          <div class="user-avatar" id="user-initials">K</div>
          <span class="dropdown-arrow">▾</span>
        </div>
      </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">

      <!-- HOME PAGE -->
      <div class="page active" id="page-home">
        <div class="pin-grid" id="pin-feed"></div>
        <div class="section-title">Explore featured boards</div>
        <div class="featured-scroll" id="featured-scroll"></div>
        <div class="section-title">Ideas you might like</div>
        <div class="pin-grid" id="pin-feed-2" style="padding-top:0;"></div>
      </div>

      <!-- TODAY PAGE -->
      <div class="page" id="page-today">
        <div class="today-page">
          <div class="today-date" id="today-date-display">March 17, 2026</div>
          <div class="today-title">Stay Inspired</div>
          <div class="today-grid" id="today-grid"></div>
        </div>
      </div>

      <!-- PROFILE/BOARDS PAGE -->
      <div class="page" id="page-profile" style="position:relative;">
        <div class="profile-page">
          <div class="profile-header">
            <div class="profile-avatar-lg" id="profile-avatar">K</div>
            <div>
              <div class="profile-name" id="profile-name-display">KONDA SONITH</div>
              <div class="profile-meta">0 following</div>
            </div>
            <button class="btn-gray share-profile-btn">Share profile</button>
          </div>

          <div class="profile-tabs">
            <button class="profile-tab active" onclick="switchTab(this,'pins-tab')">Pins</button>
            <button class="profile-tab" onclick="switchTab(this,'boards-tab')">Boards</button>
            <button class="profile-tab" onclick="switchTab(this,'collages-tab')">Collages</button>
          </div>

          <button class="btn-red" style="position:absolute;right:40px;top:20px;" onclick="togglePanel('panel-create')">Create</button>

          <div id="pins-tab">
            <div class="empty-state">
              <div class="empty-state-img">📌</div>
              <div class="empty-state-title">Save your first Pin</div>
              <div class="empty-state-text">Tap the Save button whenever you see something you love. Your saves will appear here.</div>
              <button class="btn-red" onclick="navigateTo('home')">Browse ideas</button>
            </div>
          </div>

          <div id="boards-tab" style="display:none;">
            <div class="empty-state">
              <div class="empty-state-img" style="font-size:60px;">🗂️</div>
              <div class="empty-state-title">Organize your ideas</div>
              <div class="empty-state-text">Pins are sparks of inspiration. Boards are where they live. Create boards to organize your Pins your way.</div>
              <button class="btn-red" onclick="togglePanel('panel-create')">Create a board</button>
            </div>
          </div>

          <div id="collages-tab" style="display:none;">
            <div class="empty-state">
              <div class="empty-state-img" style="font-size:60px;">✂️</div>
              <div class="empty-state-title">Mix ideas into a collage</div>
              <div class="empty-state-text">Build your vision by combining multiple images and ideas into one unique creation.</div>
              <button class="btn-red" onclick="togglePanel('panel-create')">Create a collage</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- SIDE PANELS -->

  <!-- Create Panel -->
  <div class="side-panel" id="panel-create">
    <div class="side-panel-header">
      <div class="side-panel-title">Create</div>
      <button class="side-panel-close" onclick="closePanel('panel-create')">✕</button>
    </div>
    <div class="panel-item" onclick="alert('Pin creation coming soon!')">
      <div class="panel-item-icon">📌</div>
      <div class="panel-item-text">
        <h4>Pin</h4>
        <p>Post your photos or videos and add links, stickers, effects and more</p>
      </div>
    </div>
    <div class="panel-item" onclick="alert('Board creation coming soon!')">
      <div class="panel-item-icon">⊞</div>
      <div class="panel-item-text">
        <h4>Board</h4>
        <p>Organize a collection of your favorite Pins by creating a board</p>
      </div>
    </div>
    <div class="panel-item" onclick="alert('Collage creation coming soon!')">
      <div class="panel-item-icon">✂️</div>
      <div class="panel-item-text">
        <h4>Collage</h4>
        <p>Mix and match ideas to build your vision and create something new</p>
      </div>
    </div>
  </div>

  <!-- Notifications Panel -->
  <div class="side-panel" id="panel-notifications">
    <div class="side-panel-header">
      <div class="side-panel-title">Updates</div>
      <button class="side-panel-close" onclick="closePanel('panel-notifications')">✕</button>
    </div>
    <div class="notification-empty" style="text-align:center; padding: 40px 20px;">
      <div style="font-size:64px; margin-bottom:16px;">🕶️</div>
      <h3 style="font-family: var(--font-display); font-size:18px; font-weight:700; margin-bottom:8px;">Updates are on their way</h3>
      <p style="font-size:14px;color:var(--gray);line-height:1.5;margin-bottom:20px;">Use updates to see activity on your Pins and boards and get tips on topics to explore. They'll be here soon.</p>
      <button class="btn-gray" onclick="navigateTo('home'); closePanel('panel-notifications')">Browse home feed</button>
    </div>
  </div>

  <!-- Messages Panel -->
  <div class="side-panel" id="panel-messages">
    <div class="side-panel-header">
      <div class="side-panel-title">Messages</div>
      <button class="side-panel-close" onclick="closePanel('panel-messages')">✕</button>
    </div>
    <button class="new-msg-btn" onclick="alert('Messaging coming soon!')">
      <div class="new-msg-icon">✏️</div>
      <span>New message</span>
    </button>
    <div class="panel-item" onclick="alert('Invite feature coming soon!')">
      <div class="panel-item-icon" style="background: #e8e8e8;">👥</div>
      <div class="panel-item-text">
        <h4>Invite your friends</h4>
        <p>Connect to start chatting</p>
      </div>
    </div>
    <div style="text-align:center;padding:40px 20px;">
      <div style="font-size:64px;margin-bottom:16px;">✉️</div>
      <p style="font-size:14px;color:var(--gray);line-height:1.5;">Updates show activity on your Pins and boards and give you tips on topics to explore. They'll be here soon.</p>
    </div>
  </div>

  <!-- Settings Panel -->
  <div class="side-panel" id="panel-settings">
    <div class="side-panel-header">
      <div class="side-panel-title">Settings & Support</div>
      <button class="side-panel-close" onclick="closePanel('panel-settings')">✕</button>
    </div>
    <div class="settings-section">
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Settings</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Refine your recommendations</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Link to Pinterest</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Reports and violations center</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Install the Windows app</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Be a beta tester <span class="ext-icon">↗</span></a>
    </div>
    <div class="settings-section">
      <div class="settings-section-title">Support</div>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Help center <span class="ext-icon">↗</span></a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Create widget <span class="ext-icon">↗</span></a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Removals <span class="ext-icon">↗</span></a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Personalized Ads <span class="ext-icon">↗</span></a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Your privacy rights</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Privacy policy <span class="ext-icon">↗</span></a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Terms of service <span class="ext-icon">↗</span></a>
    </div>
    <div class="settings-section">
      <div class="settings-section-title">Resources</div>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Advertise on Pinterest</a>
      <a href="#" class="settings-link" onclick="closePanel('panel-settings'); return false;">Pinterest for Business</a>
    </div>
    <div style="padding-top:20px;border-top:1px solid #eee;">
      <button class="btn-outline" style="width:100%;" onclick="logoutUser()">Log out</button>
    </div>
  </div>

</div>

<!-- ===================== SCRIPTS ===================== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
<script>
  // Google login stubs
  function handleGoogleLogin() {
    state.currentUser = { email: 'user@gmail.com', name: 'Google User' };
    closeLogin();
    startOnboarding();
  }
  function handleGoogleSignup() {
    state.currentUser = { email: 'user@gmail.com', name: 'Google User' };
    closeSignup();
    startOnboarding();
  }

  // Profile tab switching
  function switchTab(btn, tabId) {
    document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    ['pins-tab','boards-tab','collages-tab'].forEach(id => {
      document.getElementById(id).style.display = id === tabId ? 'block' : 'none';
    });
  }

  // Logout
  function logoutUser() {
    if (confirm('Log out of Pinterest?')) {
      document.getElementById('app-page').style.display = 'none';
      document.getElementById('landing-page').style.display = 'block';
      closePanel('panel-settings');
      state.currentUser = null;
    }
  }

  // Pre-fill name field
  document.getElementById('onboarding-modal').addEventListener('transitionend', () => {
    if (state.currentUser) {
      document.getElementById('name-input').value = state.currentUser.name || '';
      document.getElementById('ob-email-display').textContent = state.currentUser.email || '';
    }
  });

  // Second pin feed (same pins, different seeds for variety)
  document.addEventListener('DOMContentLoaded', () => {
    // Duplicate feed on load happens via launchApp → buildPinFeed
  });

  // Also populate the second feed after launch
  const origLaunch = launchApp;
  window.launchApp = function() {
    origLaunch();
    const grid2 = document.getElementById('pin-feed-2');
    if (grid2) {
      const extraPins = Array.from({length:12}, (_,i) => ({
        id: i+21,
        img: `https://picsum.photos/seed/extra${i+1}/300/${250 + (i%5)*60}`,
        h: 250 + (i%5)*60
      }));
      grid2.innerHTML = extraPins.map(p => `
        <div class="pin-card">
          <img src="${p.img}" alt="Pin" loading="lazy" style="min-height:${p.h/3}px">
          <div class="pin-card-overlay">
            <div></div>
            <div style="display:flex;justify-content:space-between;align-items:center">
              <span></span>
              <div style="display:flex;gap:6px;align-items:center">
                <button class="pin-action-btn">↗</button>
                <button class="pin-action-btn">•••</button>
                <button class="save-btn-overlay">Save</button>
              </div>
            </div>
          </div>
        </div>
      `).join('');
    }
  };
</script>
<script>
  const state = {
  currentUser: null,
  onboardingStep: 0,
  selectedInterests: [],
  currentPage: 'home'
};

// ===== PIN DATA =====
const PIN_COLORS = [
  '#E8D5B7','#B5D8CC','#F2C4CE','#C9D8E8','#D4C5E2',
  '#F5E6CA','#C2D8B0','#E8C4B8','#B8C8E8','#E2D4C5'
];

const PINS = [
  { id:1, img:'https://picsum.photos/seed/pin1/300/400', h:400 },
  { id:2, img:'https://picsum.photos/seed/pin2/300/320', h:320 },
  { id:3, img:'https://picsum.photos/seed/pin3/300/500', h:500 },
  { id:4, img:'https://picsum.photos/seed/pin4/300/280', h:280 },
  { id:5, img:'https://picsum.photos/seed/pin5/300/450', h:450 },
  { id:6, img:'https://picsum.photos/seed/pin6/300/350', h:350 },
  { id:7, img:'https://picsum.photos/seed/pin7/300/300', h:300 },
  { id:8, img:'https://picsum.photos/seed/pin8/300/420', h:420 },
  { id:9, img:'https://picsum.photos/seed/pin9/300/380', h:380 },
  { id:10, img:'https://picsum.photos/seed/pin10/300/460', h:460 },
  { id:11, img:'https://picsum.photos/seed/pin11/300/340', h:340 },
  { id:12, img:'https://picsum.photos/seed/pin12/300/290', h:290 },
  { id:13, img:'https://picsum.photos/seed/pin13/300/410', h:410 },
  { id:14, img:'https://picsum.photos/seed/pin14/300/360', h:360 },
  { id:15, img:'https://picsum.photos/seed/pin15/300/440', h:440 },
  { id:16, img:'https://picsum.photos/seed/pin16/300/310', h:310 },
  { id:17, img:'https://picsum.photos/seed/pin17/300/480', h:480 },
  { id:18, img:'https://picsum.photos/seed/pin18/300/270', h:270 },
  { id:19, img:'https://picsum.photos/seed/pin19/300/390', h:390 },
  { id:20, img:'https://picsum.photos/seed/pin20/300/330', h:330 },
];

const INTERESTS = [
  { label:'Weddings', img:'https://picsum.photos/seed/wed/200/200' },
  { label:'Phone wallpapers', img:'https://picsum.photos/seed/wall/200/200' },
  { label:'Cute greetings', img:'https://picsum.photos/seed/greet/200/200' },
  { label:'Workouts', img:'https://picsum.photos/seed/workout/200/200' },
  { label:'Aesthetics', img:'https://picsum.photos/seed/aest/200/200' },
  { label:'Video games', img:'https://picsum.photos/seed/game/200/200' },
  { label:'Nail trends', img:'https://picsum.photos/seed/nail/200/200' },
  { label:'Pop culture', img:'https://picsum.photos/seed/pop/200/200' },
  { label:'Baking', img:'https://picsum.photos/seed/bake/200/200' },
  { label:'Small spaces', img:'https://picsum.photos/seed/space/200/200' },
  { label:'Travel', img:'https://picsum.photos/seed/trav/200/200' },
  { label:'Fashion', img:'https://picsum.photos/seed/fash/200/200' },
];

const FEATURED = [
  { label:'Cozy spaces', img:'https://picsum.photos/seed/feat1/180/120' },
  { label:'Meal prep', img:'https://picsum.photos/seed/feat2/180/120' },
  { label:'DIY decor', img:'https://picsum.photos/seed/feat3/180/120' },
  { label:'Streetwear', img:'https://picsum.photos/seed/feat4/180/120' },
  { label:'Minimalism', img:'https://picsum.photos/seed/feat5/180/120' },
  { label:'Art prints', img:'https://picsum.photos/seed/feat6/180/120' },
];

const TODAY_CARDS = [
  { subtitle:'Brewed bites', title:'Creative recipes with coffee', img:'https://picsum.photos/seed/tod1/600/300' },
  { subtitle:'Celebrate in style', title:'Your Navratri kurta edit', img:'https://picsum.photos/seed/tod2/600/300' },
  { subtitle:'Spring refresh', title:'Wardrobe update ideas', img:'https://picsum.photos/seed/tod3/600/300' },
  { subtitle:'Tech aesthetics', title:'Minimal desk setups', img:'https://picsum.photos/seed/tod4/600/300' },
];

const HERO_SLIDES = [
  { prefix:'Find ideas for', highlight:'cozy home decor' },
  { prefix:'Discover your next', highlight:'travel adventure' },
  { prefix:'Get inspired for', highlight:'fashion & style' },
  { prefix:'Explore ideas for', highlight:'healthy living' },
  { prefix:'Create your perfect', highlight:'dream wardrobe' },
];

// ===== UTILS =====
function show(id) { document.getElementById(id).style.display = 'flex'; }
function hide(id) { document.getElementById(id).style.display = 'none'; }
function showPage(id) {
  document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
  document.getElementById(id).classList.add('active');
}

// ===== LANDING HERO SLIDER =====
let slideIdx = 0;
function initSlider() {
  const prefix = document.getElementById('hero-prefix');
  const highlight = document.getElementById('hero-highlight');
  const dots = document.querySelectorAll('.slide-dot');

  function updateSlide() {
    const s = HERO_SLIDES[slideIdx];
    prefix.style.opacity = 0;
    highlight.style.opacity = 0;
    setTimeout(() => {
      prefix.textContent = s.prefix;
      highlight.textContent = s.highlight;
      prefix.style.opacity = 1;
      highlight.style.opacity = 1;
    }, 300);
    dots.forEach((d,i) => d.classList.toggle('active', i === slideIdx));
  }

  dots.forEach((d,i) => d.addEventListener('click', () => { slideIdx = i; updateSlide(); }));
  setInterval(() => { slideIdx = (slideIdx + 1) % HERO_SLIDES.length; updateSlide(); }, 3500);
}

// ===== LOGIN MODAL =====
function openLogin() {
  document.getElementById('login-modal').classList.add('active');
}

function closeLogin() {
  document.getElementById('login-modal').classList.remove('active');
}

function handleLogin(e) {
  e.preventDefault();
  const email = document.getElementById('login-email').value;
  const pass  = document.getElementById('login-pass').value;
  if (!email || !pass) { alert('Please fill in all fields.'); return; }
  state.currentUser = { email, name: email.split('@')[0].toUpperCase() };
  closeLogin();
  startOnboarding();
}

// ===== SIGNUP MODAL =====
function openSignup() {
  document.getElementById('signup-modal').classList.add('active');
}
function closeSignup() {
  document.getElementById('signup-modal').classList.remove('active');
}

function handleSignup(e) {
  e.preventDefault();
  const email = document.getElementById('signup-email').value;
  const pass  = document.getElementById('signup-pass').value;
  if (!email || !pass) { alert('Please fill in all fields.'); return; }
  state.currentUser = { email, name: email.split('@')[0].toUpperCase() };
  closeSignup();
  startOnboarding();
}

// ===== ONBOARDING =====
const ONBOARDING_STEPS = ['ob-dob','ob-name','ob-gender','ob-location','ob-interests'];

function startOnboarding() {
  state.onboardingStep = 0;
  showOnboardingStep(0);
  document.getElementById('onboarding-modal').classList.add('active');
}

function showOnboardingStep(idx) {
  ONBOARDING_STEPS.forEach((id,i) => {
    document.getElementById(id).style.display = i === idx ? 'block' : 'none';
  });
  // Update progress bars
  document.querySelectorAll('.progress-bar').forEach((bar,i) => {
    bar.classList.remove('active','done');
    if (i === idx) bar.classList.add('active');
    else if (i < idx) bar.classList.add('done');
  });
}

function nextOnboarding() {
  state.onboardingStep++;
  if (state.onboardingStep >= ONBOARDING_STEPS.length) {
    finishOnboarding();
  } else {
    showOnboardingStep(state.onboardingStep);
  }
}

function finishOnboarding() {
  document.getElementById('onboarding-modal').classList.remove('active');
  launchApp();
}

function selectGender(btn) {
  document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  setTimeout(nextOnboarding, 400);
}

function toggleInterest(card) {
  const label = card.dataset.label;
  card.classList.toggle('selected');
  if (card.classList.contains('selected')) {
    state.selectedInterests.push(label);
  } else {
    state.selectedInterests = state.selectedInterests.filter(l => l !== label);
  }
  const count = state.selectedInterests.length;
  const btn = document.getElementById('interests-continue');
  const countEl = document.getElementById('interest-count');
  countEl.textContent = count < 3 ? `Pick ${3 - count} more to continue` : `${count} selected — looking good!`;
  btn.disabled = count < 3;
  btn.style.opacity = count < 3 ? '.5' : '1';
}

// Build interest grid
function buildInterestGrid() {
  const grid = document.getElementById('interest-grid');
  grid.innerHTML = INTERESTS.map(int => `
    <div class="interest-card" data-label="${int.label}" onclick="toggleInterest(this)">
      <img src="${int.img}" alt="${int.label}" loading="lazy">
      <div class="interest-card-label">${int.label}</div>
    </div>
  `).join('');
}

// ===== APP =====
function launchApp() {
  document.getElementById('landing-page').style.display = 'none';
  document.querySelectorAll('.landing-page-section').forEach(s => s.style.display = 'none');
  document.getElementById('app-page').style.display = 'block';

  // Set user info
  const name = state.currentUser?.name || 'K';
  document.getElementById('user-initials').textContent = name[0].toUpperCase();
  document.getElementById('profile-name-display').textContent = name + ' ' + name;

  buildPinFeed();
  buildFeatured();
  buildTodayPage();
  navigateTo('home');
}

function buildPinFeed() {
  const grid = document.getElementById('pin-feed');
  grid.innerHTML = PINS.map(p => `
    <div class="pin-card">
      <img src="${p.img}" alt="Pin" loading="lazy" style="min-height:${p.h/3}px">
      <div class="pin-card-overlay">
        <div></div>
        <div style="display:flex;justify-content:space-between;align-items:center">
          <span></span>
          <div style="display:flex;gap:6px;align-items:center">
            <button class="pin-action-btn" title="Share">↗</button>
            <button class="pin-action-btn" title="More">•••</button>
            <button class="save-btn-overlay">Save</button>
          </div>
        </div>
      </div>
    </div>
  `).join('');
}

function buildFeatured() {
  const scroll = document.getElementById('featured-scroll');
  scroll.innerHTML = FEATURED.map(f => `
    <div class="featured-card">
      <img src="${f.img}" alt="${f.label}" loading="lazy">
      <div class="featured-card-title">${f.label}</div>
    </div>
  `).join('');
}

function buildTodayPage() {
  const grid = document.getElementById('today-grid');
  const today = new Date().toLocaleDateString('en-US', { month:'long', day:'numeric', year:'numeric' });
  document.getElementById('today-date-display').textContent = today;
  grid.innerHTML = TODAY_CARDS.map(c => `
    <div class="today-card">
      <img src="${c.img}" alt="${c.title}" loading="lazy">
      <div class="today-card-label">
        <div class="today-card-subtitle">${c.subtitle}</div>
        <div class="today-card-title">${c.title}</div>
      </div>
    </div>
  `).join('');
}

// ===== NAVIGATION =====
function navigateTo(page) {
  state.currentPage = page;
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.sidebar-btn').forEach(b => b.classList.remove('active'));

  // Close all side panels
  document.querySelectorAll('.side-panel').forEach(p => p.classList.remove('open'));

  const pageEl = document.getElementById('page-' + page);
  if (pageEl) pageEl.classList.add('active');

  const btnEl = document.getElementById('nav-' + page);
  if (btnEl) btnEl.classList.add('active');
}

function togglePanel(panelId) {
  const panel = document.getElementById(panelId);
  const isOpen = panel.classList.contains('open');
  document.querySelectorAll('.side-panel').forEach(p => p.classList.remove('open'));
  if (!isOpen) panel.classList.add('open');
}

function closePanel(panelId) {
  document.getElementById(panelId).classList.remove('open');
}

// ===== LANDING NAV =====
function showLandingSection(sectionId) {
  document.getElementById('landing-page').style.display = 'none';
  document.querySelectorAll('.landing-page-section').forEach(s => s.style.display = 'none');
  document.getElementById(sectionId).style.display = 'block';
}

function backToLanding() {
  document.querySelectorAll('.landing-page-section').forEach(s => s.style.display = 'none');
  document.getElementById('landing-page').style.display = 'block';
}

// ===== TOGGLE PASSWORD =====
function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  input.type = input.type === 'password' ? 'text' : 'password';
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
  initSlider();
  buildInterestGrid();

  // Close modals on overlay click
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('active');
    });
  });
});
</script>
</body>
</html>
