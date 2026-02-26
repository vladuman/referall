=== ReferAll ===
Contributors: vladuman
Tags: referral, affiliate, elementor, tracking, statistics
Requires at least: 6.0
Tested up to: 6.9
Stable tag: 1.1.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Referral tracking system that integrates with Elementor and Contact Form 7. Manage associates, track visits, and control content visibility.

== Description ==

ReferAll is a lightweight yet powerful referral tracking system for WordPress. It allows you to create "Associates" and track visitors who land on your site using their unique referral links.

The plugin features deep integration with Elementor, allowing you to:
* Display associate-specific content like names and logos.
* Automatically hide or show any Elementor element (widgets, sections, containers) based on whether a referral cookie is present.
* Use dynamic tags like `%ref_name%` and `%ref_id%` within custom Elementor widgets.

It also integrates with Contact Form 7 to capture the referral ID in form submissions.

== Installation ==

1. Upload the `referall` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to 'ReferAll' in the admin menu to start adding associates.

== Frequently Asked Questions ==

= How do I create a referral link? =
Links are automatically generated based on the associate's slug. Example: `https://your-site.com/?ref=associate-slug`.

= Does it work with Elementor Free? =
Yes, all features are compatible with the free version of Elementor.

== Screenshots ==

1. The Associate management screen where you can see visit counts.

== Changelog ==

= 1.1.0 =
* Added Contact Form 7 integration for referral tracking.
* Implemented "Late Escaping" and hardened security (nonces & permissions).
* Added Associate logo previews and UI improvements.

= 1.0.0 =
* Initial release.
