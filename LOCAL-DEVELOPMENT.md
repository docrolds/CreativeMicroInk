# Local Development Guide for CreativeMicroInk Theme

This guide will help you preview and modify the theme locally on your computer before deploying it to WordPress.

## 📁 Project Structure

```
Creative Micro Inc/
├── local-preview/          ← Preview HTML files (open these in browser!)
│   ├── index.html          ← Homepage preview
│   ├── booking.html        ← Booking page preview
│   ├── services.html       ← Services page preview (if created)
│   └── gallery.html        ← Gallery page preview (if created)
│
├── assets/
│   ├── css/
│   │   └── main.css        ← ALL STYLES ARE HERE - Edit this file!
│   └── js/
│       └── theme.js        ← JavaScript functionality
│
├── WordPress Theme Files (PHP)
│   ├── functions.php       ← Theme features & setup
│   ├── header.php          ← Header template
│   ├── footer.php          ← Footer template
│   ├── front-page.php      ← Homepage template
│   ├── page-booking.php    ← Booking page template
│   ├── page-services.php   ← Services page template
│   └── page-gallery.php    ← Gallery page template
│
└── Documentation
    ├── README.md           ← General theme info
    ├── PAGE-SETUP-GUIDE.md ← WordPress setup instructions
    └── LOCAL-DEVELOPMENT.md ← This file
```

## 🚀 Quick Start - Preview Locally

### Option 1: Simple File Opening (Basic)

1. **Navigate** to the `local-preview/` folder
2. **Double-click** `index.html` to open in your browser
3. **Browse** between pages using the navigation menu

**Limitations:**
- Some JavaScript features may not work (browser security restrictions)
- Good for viewing layout and design

### Option 2: Local Web Server (Recommended)

#### Using Python (if installed):

```bash
# Navigate to the theme folder
cd "c:\Users\Thedo\Downloads\CreativeMicroInc_fixed\Creative Micro Inc"

# Start a simple web server on port 8000
python -m http.server 8000

# Or if you have Python 2:
python -m SimpleHTTPServer 8000
```

Then open: `http://localhost:8000/local-preview/`

#### Using Node.js (if installed):

```bash
# Install http-server globally (one time only)
npm install -g http-server

# Navigate to theme folder
cd "c:\Users\Thedo\Downloads\CreativeMicroInc_fixed\Creative Micro Inc"

# Start server
http-server -p 8000

# Or use npx (no installation needed)
npx http-server -p 8000
```

Then open: `http://localhost:8000/local-preview/`

#### Using PHP (if installed):

```bash
# Navigate to theme folder
cd "c:\Users\Thedo\Downloads\CreativeMicroInc_fixed\Creative Micro Inc"

# Start PHP server
php -S localhost:8000
```

Then open: `http://localhost:8000/local-preview/`

#### Using Visual Studio Code:

1. Install "Live Server" extension
2. Right-click on `local-preview/index.html`
3. Select "Open with Live Server"

## ✏️ Making Changes

### 1. Editing Styles (CSS)

**File to Edit:** `assets/css/main.css`

This file contains ALL the styles. It's organized into sections:

```css
/* Color Variables */
:root {
    --color-primary-cream: #FAF7F2;
    --color-accent-rose: #D4A574;
    /* Change these to customize colors */
}

/* Find sections like: */
/* HEADER */
/* BUTTONS */
/* HERO SECTION */
/* SERVICE CARDS */
/* etc. */
```

**Common Customizations:**

```css
/* Change primary accent color */
:root {
    --color-accent-rose: #YOUR_COLOR_HERE;
}

/* Change button style */
.btn-primary {
    background-color: var(--color-accent-rose);
    border-radius: 12px; /* Make more/less rounded */
}

/* Change font sizes */
:root {
    --font-size-huge: 3rem; /* Hero titles */
    --font-size-xlarge: 2rem; /* Section titles */
}

/* Adjust spacing */
.section {
    padding: 6rem 0; /* Increase/decrease section spacing */
}
```

### 2. Editing Content (HTML)

**Files to Edit:** `local-preview/*.html`

- **index.html** - Homepage content
- **booking.html** - Booking page content

**Common Changes:**

```html
<!-- Change hero title -->
<h1 class="hero-title">Your Custom Title Here</h1>

<!-- Change service prices -->
<div class="service-price">From $YOUR_PRICE</div>

<!-- Change contact info -->
<p class="phone-number">📞 YOUR_PHONE_NUMBER</p>
```

### 3. Editing JavaScript

**File to Edit:** `assets/js/theme.js`

This file controls interactive features:
- Mobile menu
- Gallery lightbox
- Form validation
- Smooth scrolling
- Square Appointments integration

### 4. Testing Your Changes

1. **Save your file**
2. **Refresh your browser** (Ctrl+F5 or Cmd+Shift+R for hard refresh)
3. **Check the changes**

**Pro Tip:** Use browser DevTools (F12) to:
- Test CSS changes live
- Debug JavaScript
- Check mobile responsiveness

## 🎨 Customization Guide

### Changing Colors

Edit `assets/css/main.css`:

```css
:root {
    /* Primary Colors */
    --color-primary-cream: #FAF7F2;     /* Background */
    --color-accent-rose: #D4A574;       /* Buttons, links */
    --color-text-dark: #2D2D2D;         /* Body text */

    /* Update these with your brand colors */
}
```

### Changing Fonts

1. **Choose a font** from [Google Fonts](https://fonts.google.com/)

2. **Update the `<head>` in HTML files:**

```html
<!-- Replace Inter with your font -->
<link href="https://fonts.googleapis.com/css2?family=YOUR_FONT:wght@300;400;500;600;700&display=swap" rel="stylesheet">
```

3. **Update CSS:**

```css
:root {
    --font-family-primary: "YOUR_FONT", sans-serif;
}
```

### Adding a New Service Card

In `index.html` or `services.html`, copy this template:

```html
<div class="service-card">
    <div class="service-icon">✨</div>
    <h3 class="service-title">Your Service Name</h3>
    <p class="service-description">Description of your service...</p>
    <div class="service-price">From $XXX</div>
    <div class="service-duration">X hours</div>
    <a href="services.html#service-id" class="btn btn-secondary">Learn More</a>
</div>
```

### Customizing the Booking Widget

In `booking.html`, find this section:

```html
<div class="booking-embed-area">
    <!-- Replace placeholder with your Square Appointments code -->
    <div class="booking-placeholder">
        PASTE YOUR SQUARE APPOINTMENTS EMBED CODE HERE
    </div>
</div>
```

## 📱 Testing Responsiveness

### Browser DevTools Method:

1. Press **F12** to open DevTools
2. Click the **device icon** (📱) or press Ctrl+Shift+M
3. Select different devices from dropdown
4. Test at these breakpoints:
   - Mobile: 375px, 414px
   - Tablet: 768px, 1024px
   - Desktop: 1280px, 1920px

### Actual Device Testing:

If using a local server:

1. Find your computer's IP address:
   ```bash
   # Windows
   ipconfig

   # Mac/Linux
   ifconfig
   ```

2. On your phone/tablet browser, navigate to:
   ```
   http://YOUR_COMPUTER_IP:8000/local-preview/
   ```

## 🔧 Common Issues & Solutions

### Issue: CSS changes don't appear

**Solution:**
1. Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)
2. Clear browser cache
3. Check if you're editing the correct file (`assets/css/main.css`)

### Issue: JavaScript doesn't work

**Solution:**
- Use a local web server (see Option 2 above)
- Check browser console for errors (F12 → Console tab)

### Issue: Images don't load

**Solution:**
- Check file paths are correct
- Use relative paths: `../assets/images/photo.jpg`
- Ensure images exist in the correct folder

### Issue: Mobile menu doesn't work

**Solution:**
- Must use a local web server (not file://)
- Check browser console for JavaScript errors

## 🚀 Deploying to WordPress

Once you're happy with your changes:

### 1. Update WordPress Theme Files

The HTML preview files are for testing only. You need to update the PHP files:

- **CSS Changes:** Already applied to `assets/css/main.css` ✅
- **JavaScript Changes:** Already applied to `assets/js/theme.js` ✅
- **Content Changes:** Update the corresponding PHP template files:
  - `index.html` → `front-page.php`
  - `booking.html` → `page-booking.php`
  - etc.

### 2. Upload to WordPress

```bash
# Zip the theme folder (EXCLUDE local-preview folder)
1. Select all files EXCEPT local-preview/
2. Right-click → Send to → Compressed (zipped) folder
3. Name it: creativemicroink.zip
```

### 3. Install in WordPress

1. Go to WordPress Admin → **Appearance** → **Themes**
2. Click **Add New** → **Upload Theme**
3. Choose your `creativemicroink.zip` file
4. Click **Install Now**
5. **Activate** the theme

### 4. Configure WordPress Pages

Follow the instructions in `PAGE-SETUP-GUIDE.md`

## 📝 Development Workflow

**Recommended workflow:**

1. **Edit locally** - Make changes to HTML/CSS/JS files
2. **Preview in browser** - Test with local server
3. **Test responsive** - Check mobile/tablet views
4. **Update PHP files** - Copy content changes to WordPress templates
5. **Deploy to WordPress** - Upload and activate theme
6. **Final testing** - Test on live WordPress site

## 🎯 Quick Reference

### File Locations

| What You Want to Change | File to Edit |
|------------------------|-------------|
| Colors | `assets/css/main.css` (`:root` section) |
| Fonts | `assets/css/main.css` and HTML `<head>` |
| Button styles | `assets/css/main.css` (BUTTONS section) |
| Homepage content | `local-preview/index.html` |
| Service info | `local-preview/services.html` |
| Booking page | `local-preview/booking.html` |
| Menu items | HTML files (navigation section) |
| JavaScript features | `assets/js/theme.js` |

### Key Classes

| Class | Purpose |
|-------|---------|
| `.btn-primary` | Primary button (rose gold) |
| `.btn-secondary` | Secondary button (outlined) |
| `.btn-large` | Larger button size |
| `.service-card` | Service cards on homepage |
| `.testimonial-card` | Customer testimonials |
| `.grid-2`, `.grid-3` | Responsive grid layouts |
| `.section` | Full-width sections |
| `.container` | Content container (max 1200px) |

## 💡 Tips

1. **Use browser DevTools** - Best way to experiment with CSS
2. **Save often** - Create backups before major changes
3. **Test on multiple browsers** - Chrome, Firefox, Safari, Edge
4. **Mobile-first** - Always test on mobile devices
5. **Use version control** - Consider using Git for tracking changes

## 📚 Additional Resources

- [Google Fonts](https://fonts.google.com/)
- [CSS-Tricks](https://css-tricks.com/)
- [MDN Web Docs](https://developer.mozilla.org/)
- [Can I Use](https://caniuse.com/) - Check browser compatibility
- [Square Appointments](https://squareup.com/us/en/appointments) - Booking widget docs

## ❓ Need Help?

- Check browser console (F12) for errors
- Validate HTML: https://validator.w3.org/
- Validate CSS: https://jigsaw.w3.org/css-validator/
- Review `PAGE-SETUP-GUIDE.md` for WordPress-specific help

---

**Ready to start? Open `local-preview/index.html` in your browser and start customizing!** 🎨
