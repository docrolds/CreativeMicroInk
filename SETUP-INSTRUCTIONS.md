# Creative Micro Ink WordPress Theme - Setup Instructions

**Version:** 1.0.0
**Last Updated:** December 1, 2024
**Theme Type:** Full Site Editing (FSE) Block Theme

---

## Table of Contents

1. [Quick Start Guide](#quick-start-guide)
2. [Installation Steps](#installation-steps)
3. [Initial Configuration](#initial-configuration)
4. [Adding Your Portfolio Photos](#adding-your-portfolio-photos)
5. [Customizing Content](#customizing-content)
6. [Setting Up Booking](#setting-up-booking)
7. [SEO & Performance](#seo--performance)
8. [Troubleshooting](#troubleshooting)
9. [Support & Resources](#support--resources)

---

## Quick Start Guide

### What You Need:
- WordPress 6.0 or higher
- PHP 7.4 or higher
- A WordPress hosting account (recommended: Bluehost, SiteGround, or WP Engine)

### Installation Time:
Approximately 15-30 minutes

---

## Installation Steps

### Step 1: Upload the Theme

1. **Log in to your WordPress admin panel** (usually `yoursite.com/wp-admin`)
2. Go to **Appearance → Themes**
3. Click **Add New** → **Upload Theme**
4. Click **Choose File** and select `Creative-Micro-Ink.zip`
5. Click **Install Now**
6. Once installed, click **Activate**

### Step 2: Verify Installation

After activation, you should see:
- Creative Micro Ink listed as your active theme
- Your site should display the homepage with placeholder content

---

## Initial Configuration

### Step 1: Set Site Title and Tagline

1. Go to **Settings → General**
2. Set **Site Title:** `Creative Micro Ink`
3. Set **Tagline:** `Where Professionalism Meets Creativity`
4. Save Changes

### Step 2: Set Permalink Structure

1. Go to **Settings → Permalinks**
2. Select **Post name** (most SEO-friendly option)
3. Click **Save Changes**

### Step 3: Create Your Pages

The theme requires these pages to work properly:

1. Go to **Pages → Add New**
2. Create the following pages and assign the correct templates:

| Page Name       | Template to Assign      |
|----------------|-------------------------|
| Home           | Front Page              |
| Services       | Services Template       |
| Gallery        | Gallery Template        |
| About          | About Template          |
| Contact        | Contact Template        |
| Privacy Policy | Privacy Policy Template |

**To assign a template:**
- While editing a page, look for the **Template** dropdown in the right sidebar
- Select the appropriate template from the list
- Click **Publish**

### Step 4: Set Homepage and Menus

1. Go to **Settings → Reading**
2. Select **A static page** under "Your homepage displays"
3. Choose **Home** for the Homepage
4. Save Changes

---

## Adding Your Portfolio Photos

### Quick Method (Recommended for Beginners)

1. Go to **Pages → Gallery**
2. Click **Edit**
3. Find the gallery section (scroll down to "Gallery Grid")
4. Click the **+** button to add a new block
5. Select **Image** block
6. Upload your photos
7. For each image:
   - Add a caption describing the service (optional)
   - In the **Advanced** section on the right sidebar, add custom CSS class:
     - For eyebrow photos: `gallery-item eyebrows`
     - For eyeliner photos: `gallery-item eyeliner`
     - For lip photos: `gallery-item lips`

### Alternative Method: Using Gallery Block

1. Go to **Pages → Gallery → Edit**
2. Add a **Gallery** block
3. Upload multiple images at once
4. In Block settings, you can adjust:
   - Number of columns
   - Image spacing
   - Link settings

**Note:** The filter tabs (All Work, Eyebrows, Eyeliner, Lips) will work automatically when you use the CSS classes mentioned above.

---

## Customizing Content

### Updating Contact Information

All contact info is hardcoded in template files. To update:

1. **Phone Number:**
   - Current: (718) 954-5525
   - Used in: Header, Footer, Contact page
   - All "Book Now" buttons link to `tel:7189545525`

2. **Address:**
   - Current: 1612 W Water Ave Ste 103, Tampa, FL 33604
   - Used in: Footer, Contact page

3. **Business Hours:**
   - Current: 9:00 AM - 9:00 PM, By Appointment Only
   - Used in: Header, Footer

**To change these:**
- Go to **Appearance → Editor**
- Select the template part (Header or Footer)
- Click on the text you want to edit
- Make your changes
- Click **Save**

### Adding/Editing Services

1. Go to **Pages → Services → Edit**
2. Find the service card you want to edit
3. Click on it to edit:
   - Service title
   - Description
   - Price
   - Duration
   - Features list
4. Click **Update** to save

### Updating About Page

1. Go to **Pages → About → Edit**
2. Update:
   - Your photo (click on the image to replace)
   - Your bio text
   - Credentials section (when you have certifications)
3. Click **Update**

---

## Setting Up Booking

### Option 1: Phone Booking (Current Setup)

All "Book Now" buttons currently link to your phone number `tel:7189545525`. When clicked:
- On mobile: Opens the phone dialer
- On desktop: May open default calling app or show the number

**No additional setup required** - this works out of the box!

### Option 2: Calendly Integration (Recommended)

[Calendly](https://calendly.com/) is a free scheduling tool that makes booking easy.

**Steps to integrate Calendly:**

1. **Create a Calendly account:**
   - Go to [calendly.com](https://calendly.com)
   - Sign up for a free account
   - Set up your availability and service types

2. **Get your Calendly link:**
   - In Calendly dashboard, copy your scheduling link
   - Example: `https://calendly.com/creativemicroink/consultation`

3. **Update booking links in WordPress:**
   - Go to **Appearance → Editor**
   - Edit each template (Front Page, Services, Gallery, About)
   - Find "Book Now" buttons
   - Replace `tel:7189545525` with your Calendly link
   - Save changes

### Option 3: Contact Form (Alternative)

If you prefer a contact form:

1. **Install a form plugin:**
   - Go to **Plugins → Add New**
   - Search for "WPForms" or "Contact Form 7"
   - Install and activate

2. **Create a booking form:**
   - Create fields for: Name, Email, Phone, Service Type, Preferred Date/Time, Message
   - Get the shortcode

3. **Add to pages:**
   - Edit the Contact page
   - Add a **Shortcode** block
   - Paste your form shortcode
   - Save

---

## SEO & Performance

### Built-in SEO Features

The theme includes automatic SEO optimization:

✅ **Meta descriptions** for each page
✅ **Open Graph tags** for social media sharing
✅ **Schema.org markup** for local business
✅ **Twitter Card tags**
✅ **Optimized page titles**

### Adding Google Maps

To add an interactive map to your Contact page:

**Method 1: Using a Plugin**
1. Install "WP Google Maps" plugin
2. Create a new map with your address
3. Add the map shortcode to your Contact page

**Method 2: Google Maps Embed**
1. Go to [Google Maps](https://maps.google.com)
2. Search for your address: `1612 W Water Ave Ste 103, Tampa, FL 33604`
3. Click **Share** → **Embed a map**
4. Copy the iframe code
5. In WordPress, edit the Contact page
6. Add a **Custom HTML** block
7. Paste the iframe code
8. Save

### Performance Tips

1. **Install a caching plugin:**
   - WP Rocket (paid, best)
   - W3 Total Cache (free)
   - WP Super Cache (free)

2. **Image optimization:**
   - Install "Smush" or "ShortPixel" plugin
   - Compress your portfolio photos before uploading
   - Recommended size: 1200px wide maximum

3. **Use a CDN** (optional but recommended):
   - Cloudflare (free)
   - BunnyCDN (paid)

---

## Troubleshooting

### Issue: Gallery filter buttons don't work

**Solution:**
- Make sure you added the correct CSS classes to your images:
  - `gallery-item eyebrows`
  - `gallery-item eyeliner`
  - `gallery-item lips`
- Clear your browser cache and reload the page

### Issue: Mobile menu doesn't open

**Solution:**
- Go to **Appearance → Editor**
- Make sure the mobile menu JavaScript is loading
- Check browser console for JavaScript errors (F12 key)
- Clear site cache if using a caching plugin

### Issue: "Book Now" buttons don't work

**Solution:**
- If using phone links: Ensure `tel:7189545525` format is correct
- If using Calendly: Verify the Calendly link is correct and publicly accessible
- Test on mobile device to see if phone dialer opens

### Issue: Images won't upload

**Solution:**
- Check your file size (max usually 8MB)
- Verify file type (JPG, PNG, WebP allowed)
- Increase PHP upload limit (contact hosting if needed)
- Try resizing images before uploading

### Issue: Pages look broken after theme activation

**Solution:**
- Clear all caches (site cache + browser cache)
- Go to **Settings → Permalinks** and click Save
- Verify you're using WordPress 6.0+
- Check if another plugin is causing conflicts (deactivate plugins one by one)

---

## Support & Resources

### Helpful WordPress Resources

- **WordPress.org Documentation:** [wordpress.org/documentation](https://wordpress.org/documentation/)
- **Block Editor Guide:** [wordpress.org/gutenberg](https://wordpress.org/gutenberg/)
- **WordPress TV Tutorials:** [wordpress.tv](https://wordpress.tv)

### Recommended Plugins

**Essential:**
- **Yoast SEO** - Additional SEO features
- **WPForms** - Contact forms and booking forms
- **UpdraftPlus** - Automatic backups
- **Wordfence** - Security

**Optional:**
- **Instagram Feed** - Display Instagram photos
- **Google Analytics for WordPress** - Track site visitors
- **Smush** - Image optimization
- **WP Rocket** - Performance & caching (paid)

### Theme File Structure

```
Creative Micro Inc/
├── assets/
│   ├── css/
│   │   └── main.css          # Main stylesheet
│   └── js/
│       ├── mobile-menu.js     # Mobile navigation
│       └── gallery-filter.js  # Gallery filtering
├── parts/
│   ├── header.html           # Site header
│   └── footer.html           # Site footer
├── templates/
│   ├── front-page.html       # Homepage
│   ├── page-services.html    # Services page
│   ├── page-gallery.html     # Gallery page
│   ├── page-about.html       # About page
│   ├── page-contact.html     # Contact page
│   ├── page-privacy-policy.html  # Privacy page
│   └── index.html            # Blog/archive fallback
├── functions.php             # Theme functions
├── style.css                 # Theme metadata
├── theme.json                # FSE configuration
└── screenshot.png            # Theme preview
```

### Making Custom Changes

**⚠️ Important:** If you want to make code changes:

1. **Always create a backup first**
2. **Use a child theme** for major customizations
3. **Test changes on a staging site** before going live

### Getting More Help

If you need assistance:

1. **Check this documentation first**
2. **Search WordPress.org forums**
3. **Contact your hosting provider** for server-related issues
4. **Hire a WordPress developer** for custom modifications

---

## Next Steps

✅ **Week 1:** Set up the basic site and add 5-10 portfolio photos
✅ **Week 2:** Set up booking system (Calendly or contact form)
✅ **Week 3:** Add Google Maps, Instagram feed, and test on mobile
✅ **Week 4:** Install SEO plugin and submit site to Google Search Console

### Before Going Live:

- [ ] Test all pages on mobile, tablet, and desktop
- [ ] Verify all "Book Now" buttons work
- [ ] Add at least 10-15 portfolio photos
- [ ] Set up SSL certificate (https://)
- [ ] Install security plugin
- [ ] Set up automatic backups
- [ ] Test contact forms
- [ ] Add Google Analytics
- [ ] Submit sitemap to Google
- [ ] Proofread all content

---

## Final Notes

This theme is designed to grow with your business:

- Start simple with phone booking
- Add photos as you complete client work
- Expand with testimonials when you have them
- Integrate advanced features as needed

**Remember:** Your website is never "finished" - it's a living tool that evolves with your business!

---

**Questions or issues?** Refer back to the Troubleshooting section or WordPress.org documentation.

**Good luck with your Creative Micro Ink website!** 🎨✨
