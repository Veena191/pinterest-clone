# Pinterest Clone

A pixel-perfect Pinterest UI clone built with HTML, CSS, Bootstrap 5, and vanilla JavaScript.

## How to Run

### Option 1 — Open directly in browser (simplest)
1. Extract the zip file
2. Double-click `index.html` to open it in your browser
3. That's it! No server needed.

### Option 2 — Use a local server (recommended for best performance)

**If you have Python installed:**
```bash
cd pinterest-clone
python -m http.server 8080
```
Then open http://localhost:8080 in your browser.

**If you have Node.js installed:**
```bash
npx serve pinterest-clone
```
Then open the URL shown in your terminal.

**If you use VS Code:**
- Install the "Live Server" extension
- Right-click `index.html` → "Open with Live Server"

## User Flow

1. **Landing Page** — See the hero with sliding text, nav links (About, Businesses, Create, News)
2. **Login** — Click "Log in" → fill email + password → submit
3. **Sign Up** — Click "Sign up" → fill email + password + age → submit
4. **Onboarding** (5 steps):
   - Enter your birthdate
   - Enter your name
   - Select gender identity
   - Select country & language
   - Pick 3+ interests
5. **Dashboard** — Pinterest-style masonry pin feed with sidebar navigation

## Features

- ✅ Landing page with animated hero slider
- ✅ About / Businesses / Create / News info pages
- ✅ Login modal with QR code panel
- ✅ Sign up modal
- ✅ Full 5-step onboarding flow
- ✅ Masonry pin grid (home feed)
- ✅ Today / Explore page
- ✅ Profile / Boards / Collages page with tabs
- ✅ Sidebar navigation (Home, Explore, Saved, Create, Notifications, Messages, Settings)
- ✅ Side panels: Create, Notifications, Messages, Settings & Support
- ✅ Logout functionality
- ✅ Responsive design

## Tech Stack

- HTML5
- CSS3 (custom properties, grid, flexbox, animations)
- Bootstrap 5.3
- Vanilla JavaScript (ES6+)
- Google Fonts (Playfair Display + DM Sans)
- Picsum Photos (placeholder images)
