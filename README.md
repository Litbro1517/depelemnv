# Coin Carrière - WordPress Theme (Elementor-First)

Modern Arabic RTL WordPress theme for tourism marketing, fully optimized for Elementor.

## 📁 Theme Structure

```
coin-carriere/
├── assets/
│   ├── js/
│   │   └── main.js              # Vanilla JS (mobile menu, forms, animations)
│   └── images/
│       └── hero-bg.jpg          # Hero background image
├── elementor-templates/         # Importable Elementor templates
│   ├── header-template.json     # Fixed header with nav
│   ├── footer-template.json     # Footer with links
│   ├── hero-section.json        # Hero with stats
│   ├── video-section.json       # Video placeholder
│   ├── why-section.json         # Challenge cards
│   ├── problem-section.json     # Problem cards
│   ├── solution-section.json    # Solution cards (dark bg)
│   ├── process-section.json     # 5-step timeline
│   └── contact-section.json     # Contact form
├── style.css                    # Global CSS with design tokens
├── functions.php                # Theme setup, enqueues, Customizer
├── header.php                   # Fallback header (Elementor override)
├── footer.php                   # Fallback footer (Elementor override)
├── index.php                    # Main template
├── page-home.php                # Elementor homepage template
└── page-landing.php             # Static fallback homepage
```

## 🚀 Installation

1. Upload the `coin-carriere` folder to `/wp-content/themes/`
2. Activate the theme in **Appearance → Themes**
3. Install and activate **Elementor** (free version is sufficient)
4. Install **Elementor Pro** for header/footer builder (optional but recommended)

## 📥 Importing Elementor Templates

### Method 1: Template Library (Recommended)
1. Go to **Templates → Saved Templates**
2. Click **Import Templates**
3. Upload each JSON file from `/elementor-templates/`
4. Insert templates into your pages

### Method 2: Copy/Paste
1. Open a JSON file in a text editor
2. Copy the `content` array
3. In Elementor, right-click → Paste Style or Paste

### Template Mapping

| Template File | WordPress Location |
|--------------|-------------------|
| `header-template.json` | Theme Builder → Header |
| `footer-template.json` | Theme Builder → Footer |
| `hero-section.json` | Homepage → First Section |
| `video-section.json` | Homepage → Second Section |
| `why-section.json` | Homepage → Third Section |
| `problem-section.json` | Homepage → Fourth Section |
| `solution-section.json` | Homepage → Fifth Section |
| `process-section.json` | Homepage → Sixth Section |
| `contact-section.json` | Homepage → Seventh Section |

## 🎨 Dynamic Fields

### WordPress Customizer
Navigate to **Appearance → Customize** to edit:

| Section | Fields |
|---------|--------|
| **Hero Section** | Badge text, Title, Subtitle, CTA text, Stats (values & labels) |
| **Contact Section** | Email, Phone |
| **Footer** | Copyright text |

### Elementor Dynamic Tags
In Elementor, use **Dynamic Tags** to connect:
- **Site Title**: `{site:name}`
- **Site Tagline**: `{site:tagline}`
- **Custom Fields**: Connect to ACF fields if installed

### ACF Fields (Optional)
If ACF Pro is installed, these field groups are auto-registered:
- `hero_badge`, `hero_title`, `hero_subtitle`, `hero_background`
- `stats` (repeater with `value` and `label`)

## 🔧 Customization

### CSS Variables (style.css)
```css
:root {
  /* Brand Colors */
  --cc-blue-dark: 199 79% 19%;      /* #0A354A */
  --cc-lime: 68 99% 53%;            /* #DCFE11 */
  
  /* Fonts */
  --font-heading: 'Cairo', sans-serif;
  --font-body: 'Tajawal', sans-serif;
  
  /* Gradients */
  --gradient-hero: linear-gradient(135deg, hsl(199 79% 19%) 0%, hsl(199 79% 12%) 100%);
  --gradient-lime: linear-gradient(135deg, hsl(68 99% 53%) 0%, hsl(67 97% 50%) 100%);
}
```

### Elementor Global Styles
1. Go to **Elementor → Settings → Style**
2. Set Primary Color: `#0A354A`
3. Set Accent Color: `#DCFE11`
4. Set Heading Font: Cairo
5. Set Body Font: Tajawal

## 📧 Contact Form

The contact form uses AJAX submission:
- Data sent to WordPress admin email
- Toast notifications for success/error
- No page reload required

### Changing recipient email:
**Appearance → Customize → Contact Section → Email**

## 📱 Responsive Design

All templates are mobile-first with breakpoints:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🔄 Re-importing Templates

If you need to update templates:
1. Delete existing template in **Templates → Saved Templates**
2. Re-import the updated JSON file
3. Update page content to use new template

## 📝 Menu Setup

1. Go to **Appearance → Menus**
2. Create menu for "Primary Menu" location:
   - الرئيسية (Home) → `#`
   - الفيديو (Video) → `#video`
   - لماذا نحن (Why Us) → `#why`
   - اتصل بنا (Contact) → `#contact`
3. Create menu for "Footer Menu" location with similar structure

## ⚡ Performance

- CSS is optimized and minified
- JavaScript is deferred loading
- Fonts use `display=swap` for fast rendering
- No React runtime - pure vanilla JS

## 🌐 RTL Support

Theme is fully RTL-enabled:
- `dir="rtl"` set in header.php
- All CSS uses logical properties where possible
- Elementor RTL mode supported

## 📄 License

GNU General Public License v2 or later

---

**Version**: 1.0.0  
**Requires WordPress**: 6.0+  
**Tested up to**: 6.4  
**Requires PHP**: 7.4+  
**Text Domain**: coin-carriere
