<p align="center">
  <img src=".github/images/banner.svg" alt="Evolving Soon - premium maintenance and coming soon mode for WordPress" width="100%">
</p>

<p align="center">
  <img alt="Version" src="https://img.shields.io/badge/version-1.7.1-6366f1?style=for-the-badge">
  <img alt="WordPress" src="https://img.shields.io/badge/WordPress-6.0%2B-0ea5e9?style=for-the-badge">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.0%2B-7c3aed?style=for-the-badge">
  <img alt="License" src="https://img.shields.io/badge/license-GPL%20v2%2B-10b981?style=for-the-badge">
</p>

<p align="center">
  <img src=".github/images/stats.svg" alt="7 premium templates, 9 settings tabs, 0 WordPress footprints, 503 correct SEO status" width="100%">
</p>

> **Everything you need, nothing you don't.** Built on PHP 8.0 with modern JavaScript and a clean OOP architecture. No bloat, no page builders, no unnecessary dependencies.

---

## ✨ Core features

| | Feature | What it does |
|---|---|---|
| ⚡ | **Instant activation** | One click turns maintenance mode on. Visitors get your custom page with the correct `503 Service Unavailable` response. |
| 📅 | **Scheduled maintenance** | Set a start and end date and time. The plugin switches on and off by itself. |
| ⏱ | **Countdown timer** | A live countdown to your launch date, in days, hours, minutes and seconds. |
| 🎨 | **Full branding control** | Logo, background image, overlay color and opacity, accent color and Google Fonts, all from the admin panel. |
| 📱 | **Contact and social links** | Phone, WhatsApp, email and address, plus Facebook, Instagram, LinkedIn, TikTok, X/Twitter and YouTube. |
| 🔒 | **Access control** | IP whitelist with CIDR ranges, role-based bypass and URL exclusions, so your team keeps working. |
| 📤 | **Import / export** | Export your whole configuration as JSON and import it on any other site. Ideal for agencies. |
| 💻 | **Custom CSS and JS** | Inject your own CSS and JavaScript into the page without touching template files. |

---

## 🖼 7 production-ready templates

Every template is a standalone HTML page with no theme assets and no bloat. Each one is mobile-responsive.

| | Template | Style |
|---|---|---|
| 🪟 | **Minimal** | Clean, centered and distraction-free. |
| ◧ | **Split Screen** | Two panels, visual on one side and content on the other. A modern SaaS feel. |
| 🏢 | **Corporate** | Professional and authoritative. Ideal for business sites. |
| 🌙 | **Dark Mode** | Sleek dark background with glowing accents. |
| ✦ | **Agency** | Bold typography and vibrant colors for creative studios. |
| ⌨ | **Tech / Cyberpunk** | Animated Matrix rain, glitch effects and neon green. |
| ☕ | **Developer Workshop** | Warm illustrated scene with an animated developer, a pause button and optional keyboard sound. Follows your accent color. |

---

## 🔍 SEO: protect your rankings

Correct SEO handling matters during maintenance. Evolving Soon does it at the protocol level, not with a meta tag.

- ✅ `503 Service Unavailable` header, the correct status for maintenance
- ✅ `Retry-After` header tells search engines when to come back
- ✅ `X-Robots-Tag: noindex, nofollow` header on every request
- ✅ `robots.txt` `Disallow: /` to block crawlers site-wide
- ✅ Search engine blocking can be switched on or off from the admin panel
- ✅ Search engines treat a temporary 503 differently from a permanent 404, so rankings are preserved when maintenance ends

---

## 🧰 Admin panel

A custom admin page with **9 organized tabs**, not the standard WordPress Settings API forms.

| | Feature | What it does |
|---|---|---|
| 💾 | **AJAX save** | Settings save instantly with a toast notification. No page reload. |
| 🖼 | **Media Library** | Pick logos and backgrounds with the native WordPress media picker. |
| 🔔 | **Active notice** | An admin notice and an admin bar indicator show when maintenance mode is on. |
| ↩ | **Reset to defaults** | One click returns every setting to its default. |

---

## 🏆 What makes it different

1. **Zero WordPress footprints.** Every template is a clean standalone HTML document. Nothing on the page reveals WordPress.
2. **Animated, living templates.** Real-time Canvas Matrix rain, CSS glitch effects, typewriter text and an animated illustrated scene. No video files and no GIFs.
3. **Correct SEO at the protocol level.** `X-Robots-Tag` headers plus `robots.txt`, not only a meta tag.
4. **CIDR IP whitelist.** Whitelist a whole office network with one entry such as `192.168.1.0/24`, not only exact IPs.
5. **Modern PHP 8.0+ codebase.** Strict types, namespaces, typed properties and a PSR-style OOP structure.
6. **No page-builder bloat.** One fast settings page with clean form controls.
7. **Built for agency workflows.** Configure once, export the JSON, and deploy to every client site.

---

## 🛠 Technical specifications

| | | |
|---|---|---|
| 🐘 **PHP** 8.0+ | 🔷 **WordPress** 6.0+ | 🏗 **Architecture** OOP / PSR |
| 🔐 **Strict types** enabled | 📦 **Autoloading** SPL, no Composer | 🧩 **Namespace** `EvolvingSoon\` |

- Singleton pattern for the core plugin class
- Nonce-protected AJAX endpoints
- Capability checks on all admin actions
- Input sanitization on every setting
- Output escaping on all rendered values
- No external API dependencies (Google Fonts is optional)

---

## 🚀 Installation

1. Download this repository as a ZIP, or clone it into `wp-content/plugins/evolving-soon/`.
2. Activate **Evolving Soon** under **Plugins** in WordPress.
3. Open **Evolving Soon** in the admin sidebar, choose a template and switch maintenance mode on.

## 📝 Changelog

- **1.7.1**: new Developer Workshop template; plugin renamed to Evolving Soon.
- **1.7.0**: version numbering reset; author and website details updated.

---

<p align="center">
  Made by <a href="https://evolvelayers.com/"><b>Ali Raza Usman</b></a> · <a href="https://evolvelayers.com/">evolvelayers.com</a> · GPL v2 or later
</p>
