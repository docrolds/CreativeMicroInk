# WordPress Setup Guide for Creative Micro Ink Theme

## IMPORTANT: Pages You Must Create in WordPress

After uploading the theme, you MUST create these pages with the EXACT slugs listed below. Otherwise you'll get 404 errors.

### Required Pages to Create:

1. **Homepage**
   - Title: `Home` or any title you want
   - Slug: Will be automatically set as homepage
   - Template: `front-page.html` (automatically used)
   - Set as: **Settings → Reading → Homepage displays → A static page → Homepage: [Your home page]**

2. **Services Page**
   - Title: `Services`
   - Slug: **MUST be** `services` (lowercase, no spaces)
   - Template: Will automatically use `page-services.html`
   - Publish as: Published

3. **Gallery Page**
   - Title: `Gallery`
   - Slug: **MUST be** `gallery` (lowercase, no spaces)
   - Template: Will automatically use `page-gallery.html`
   - Publish as: Published

4. **About Page**
   - Title: `About`
   - Slug: **MUST be** `about` (lowercase, no spaces)
   - Template: Will automatically use `page-about.html`
   - Publish as: Published

5. **Contact Page**
   - Title: `Contact`
   - Slug: **MUST be** `contact` (lowercase, no spaces)
   - Template: Will automatically use `page-contact.html`
   - Publish as: Published

6. **Booking Page**
   - Title: `Book Appointment` or `Booking`
   - Slug: **MUST be** `booking-page` (with hyphen, lowercase)
   - Template: Will automatically use `page-booking.html`
   - Publish as: Published

7. **Privacy Policy Page**
   - Title: `Privacy Policy`
   - Slug: **MUST be** `privacy-policy` (with hyphen, lowercase)
   - Template: Will automatically use `page-privacy-policy.html`
   - Publish as: Published
   - Optional: Set as Privacy Policy page in Settings → Privacy

---

## Step-by-Step WordPress Setup

### Step 1: Upload Theme
1. Zip the `Creative Micro Inc` folder
2. Go to WordPress Admin → Appearance → Themes → Add New → Upload Theme
3. Upload the ZIP file
4. Click "Activate"

### Step 2: Create All Pages
1. Go to **Pages → Add New**
2. For each page listed above:
   - Enter the **Title**
   - WordPress will auto-generate the slug (check it matches!)
   - **DO NOT add any content** - the template has all the content
   - Click **Publish**

### Step 3: Set Homepage
1. Go to **Settings → Reading**
2. Under "Your homepage displays"
   - Select **A static page**
   - Homepage: Select your **Home** page
   - Posts page: Leave as "— Select —"
3. Click **Save Changes**

### Step 4: Verify Navigation Works
1. Visit your site
2. Click on each navigation link:
   - Home → Should load homepage
   - Services → Should load `/services`
   - Gallery → Should load `/gallery`
   - About → Should load `/about`
   - Contact → Should load `/contact`
   - Book Now → Should load `/booking-page/`

---

## Troubleshooting 404 Errors

If you get 404 errors, check these:

### 1. Page Slug Mismatch
- Go to **Pages → All Pages**
- Click **Quick Edit** on the problematic page
- Verify the **Slug** matches exactly:
  - Services page slug: `services`
  - Gallery page slug: `gallery`
  - About page slug: `about`
  - Contact page slug: `contact`
  - Booking page slug: `booking-page` (with hyphen!)
  - Privacy page slug: `privacy-policy` (with hyphen!)

### 2. Permalink Settings
- Go to **Settings → Permalinks**
- Select **Post name** (recommended)
- Click **Save Changes**
- This will flush rewrite rules

### 3. Page Not Published
- Make sure all pages are set to **Published**, not **Draft**

### 4. Template Not Loading
- Check if the template file exists: `templates/page-[slug].html`
- For example: `templates/page-services.html`

---

## URL Structure Reference

After setup, your URLs should be:

- Homepage: `https://yoursite.com/`
- Services: `https://yoursite.com/services/`
- Gallery: `https://yoursite.com/gallery/`
- About: `https://yoursite.com/about/`
- Contact: `https://yoursite.com/contact/`
- Booking: `https://yoursite.com/booking-page/`
- Privacy: `https://yoursite.com/privacy-policy/`

---

## Quick Checklist Before Going Live

- [ ] Theme uploaded and activated
- [ ] 7 pages created with correct slugs
- [ ] Homepage set in Settings → Reading
- [ ] Permalinks set to "Post name"
- [ ] All navigation links tested
- [ ] "Book Now" button works
- [ ] Square booking widget loads on booking page
- [ ] Contact form tested
- [ ] Mobile menu works
- [ ] Site tested on mobile and desktop

---

## Contact Form Setup

The contact form sends emails to: **Creativemicroink@gmail.com**

Make sure:
1. WordPress can send emails (test with a plugin like WP Mail SMTP if needed)
2. Check spam folder if you don't receive test submissions

---

## Square Appointments Setup

The booking page is pre-configured with your Square merchant ID:
- Merchant ID: `mqg2qbsbetp3qk`
- Location ID: `LNT7960JWJJ0Z`

All 13 services on the Services page link directly to their Square booking URLs.

---

## Need Help?

If you encounter issues:
1. Check this guide's troubleshooting section
2. Verify all page slugs are correct
3. Re-save permalinks (Settings → Permalinks → Save Changes)
4. Clear any caching plugins
