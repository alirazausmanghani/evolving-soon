=== Evolving Soon ===
Contributors: aliraza
Tags: maintenance mode, under construction, coming soon, maintenance page, 503
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Premium maintenance & under construction mode plugin. Modern design, zero WordPress footprints, advanced access control, 7 beautiful templates.

== Description ==

**Evolving Soon** is a premium-quality maintenance mode plugin built for professional websites. When activated, it intercepts all frontend requests and displays a beautiful, fully-customizable maintenance page — while letting logged-in administrators browse the full site normally.

= Key Features =

**Core**
* 503 Service Unavailable + Retry-After headers
* Admin users always bypass — no disruption to your workflow
* Scheduled maintenance (define start/end datetime)
* Zero WordPress footprints on the frontend page

**7 Premium Templates**
* **Minimal Dark** — dark gradient with particle effects and glassmorphism
* **Split Screen** — left content panel + right visual panel
* **Corporate** — light professional layout with animated progress bar
* **Luxury Dark** — deep dark with radial glows and premium card
* **Creative Agency** — bold animated blob backgrounds with oversized typography
* **Tech / Cyberpunk** — matrix rain, glitch headline and terminal UI
* **Developer Workshop** — warm illustrated scene with an animated developer, pause and optional keyboard sound; follows your accent color

**Customization**
* Logo, favicon, background image, OG image
* Accent color, background gradient, overlay opacity
* Body & heading font selector (8 Google Fonts)
* Headline, description, CTA button with URL
* Optional countdown timer
* Contact info: phone, WhatsApp, email, address
* Social links: Facebook, Instagram, LinkedIn, TikTok, X/Twitter, YouTube
* Custom CSS + Custom JS fields

**Access Control**
* URL exclusion patterns with wildcard support
* IP whitelist with CIDR range support
* Role-based bypass (allow editors, shop managers, etc.)
* Configurable Retry-After header

**SEO**
* Meta title & description
* Open Graph image
* noindex/nofollow enforced automatically
* Removes WordPress generator & footprint tags

**Admin Panel**
* Modern SaaS-quality settings dashboard
* AJAX save — no page reload
* Import / Export settings as JSON
* Quick enable toggle in admin bar

= Compatibility =

Works with any WordPress theme, Elementor, Gutenberg, WooCommerce, Traveler theme, and multisite installations. Never modifies theme files.

= Theme Overrides =

Place custom templates in `/your-theme/evso-templates/template-{name}.php` to override plugin templates.

== Installation ==

1. Upload the `evolving-soon` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** screen
3. Navigate to **Evolving Soon** in the admin sidebar
4. Configure your settings and enable maintenance mode

== Frequently Asked Questions ==

= Will admins see the maintenance page? =

No. Users with the `manage_options` capability (administrators) always bypass maintenance mode and see the full website.

= Can I allow specific user roles through? =

Yes. Use the **Advanced → Allow by User Role** setting to grant bypass access to editors, shop managers, or any other role.

= Can I allow specific IPs? =

Yes. The **IP Whitelist** field supports individual IPs and CIDR ranges (e.g. `192.168.1.0/24`).

= Does it affect wp-admin? =

No. The plugin only intercepts frontend requests via `template_redirect`. The WordPress admin, login page, REST API, admin-ajax, and cron all work normally.

= What HTTP status code is returned? =

503 Service Unavailable with a `Retry-After` header (configurable, default 1 hour). Search engines treat this correctly as a temporary outage.

= Can I create my own template? =

Yes. Place a PHP file at `your-theme/evso-templates/template-{name}.php`. The Renderer instance is available as `$this`, giving you full access to all settings.

== Screenshots ==

1. Admin settings panel — General tab
2. Admin settings panel — Branding & Templates tabs
3. Minimal Dark template
4. Split Screen template
5. Corporate template
6. Luxury Dark template
7. Creative Agency template

== Changelog ==

= 1.7.2 =
* Fixed the invisible Maintenance Mode toggle on the General tab.
* Fixed the Contact tab icon.
* Agency template: social icons no longer stretch across the page.
* Split Screen template: footer text now stays under the content panel.

= 1.7.1 =
* New template: Developer Workshop (animated illustration, uses system fonts, supports logo, countdown, button, contact and social links).

= 1.7.0 =
* Version numbering reset: releases now go 1.7.0, 1.7.1 ... 1.7.9, 1.8.0 and so on.
* Author and website details updated.

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.7.2 =
Bug fixes for the admin toggle and two templates.

= 1.7.1 =
Adds the Developer Workshop template.

= 1.7.0 =
Author details updated; new version numbering.
