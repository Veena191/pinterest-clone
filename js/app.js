// ===== STATE =====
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
