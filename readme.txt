=== NXT Floating Chat ===
Contributors: nxtwebsite
Donate link: https://nxtwebsite.com/
Tags: whatsapp, floating button, chat, contact, widget
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, customizable WhatsApp floating button with position and size options, a pre-filled message, and optional click tracking.

== Description ==

NXT Floating Chat adds a clean WhatsApp floating action button to your site so visitors can start a chat in one click.

You can configure the WhatsApp number, a pre-filled message, button position, size, and optional click tracking.

Developed and maintained by NXTWEBSITE.

**Features:**

* Four corner positions
* Three responsive size presets
* Optional animated live glow effect
* Emoji-friendly pre-filled messages
* Custom numbers or a selected NXT Cloud Chat tenant profile
* Optional, privacy-friendly click counting
* Cloud Chat-inspired, responsive administration interface
* Lightweight, dependency-free frontend code with separated assets
* Translation-ready strings

== Disclaimer ==

NXT Floating Chat is not affiliated with or endorsed by WhatsApp. WhatsApp is a trademark of its respective owner.

== Privacy ==

This plugin does not collect, store, or transmit personal data. When click tracking is enabled, it stores one aggregate integer counter in the WordPress options table. It does not store IP addresses or user identifiers. Uninstalling the plugin removes its settings and counter.

Clicking the button opens the third-party WhatsApp service. The visitor's interaction with that service is subject to WhatsApp's own privacy policy.

== Installation ==

1. Upload the `nxt-floating-chat-widget` folder to `/wp-content/plugins/`, or install the plugin through WordPress.
2. Activate the plugin from the Plugins screen.
3. Open NXT Floating Chat from the WordPress admin menu.
4. Enter a WhatsApp number in international format and save the settings.

== Frequently Asked Questions ==

= How should I enter my WhatsApp number? =

Use the international format with digits only, without a plus sign or spaces. For example: `911234567890`.

= Does click tracking store personal data? =

No. It increments only an aggregate integer in the WordPress options table.

= Will this work with caching plugins? =

Yes. The button uses static HTML and CSS. Optional click tracking uses a lightweight AJAX request.

= Can the widget use an NXT Cloud Chat number? =

Yes. When NXT Cloud Chat is active and configured, select one of its tenant profiles as the phone number source. The current profile number is resolved when the widget is displayed.

== Screenshots ==

1. Settings page with phone source, message, position, glow, size, and tracking options.
2. Floating button displayed on a site.

== Changelog ==

= 1.0.1 =

* Improved input validation, accessibility, performance, and click-count reliability.
* Improved multisite uninstall cleanup and coding-standards compliance.
* Added NXT Cloud Chat tenant profile integration and a top-level admin menu.
* Added a size-aware, reduced-motion-friendly live glow effect.
* Rebuilt the plugin with separated admin, frontend, model, page, asset, and DAO layers.
* Updated compatibility metadata for WordPress 7.0.

= 1.0.0 =

* Initial release.

== Upgrade Notice ==

= 1.0.1 =

Compatibility, reliability, accessibility, and standards improvements.
