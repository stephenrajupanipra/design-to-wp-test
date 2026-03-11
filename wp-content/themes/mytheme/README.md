# My Theme - WP Boilerplate

A clean, minimal WordPress theme boilerplate with zero default styles.

## File Structure
```
mytheme/
├── assets/
│   ├── css/style.css     ← your styles here
│   ├── js/main.js        ← your scripts here
│   └── images/
├── style.css             ← theme info header only
├── functions.php         ← enqueue assets + theme setup
├── header.php            ← paste your HTML header/nav
├── footer.php            ← paste your HTML footer
├── index.php             ← blog/home loop
├── page.php              ← static pages
└── single.php            ← single post
```

## How to use
1. Upload `mytheme/` folder to `wp-content/themes/`
2. Go to WP Admin → Appearance → Themes → Activate
3. Paste your HTML into `header.php` and `footer.php`
4. Add your CSS to `assets/css/style.css`
5. Add your JS to `assets/js/main.js`
