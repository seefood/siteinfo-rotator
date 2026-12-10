=== Siteinfo Rotator ===
Contributors: seefood
Tags: tagline, rotator, random, site tagline, slogan
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows a random site tagline on every page load, and optionally keeps rotating it. Plain JavaScript, no jQuery.

== Description ==

Siteinfo Rotator wraps your site tagline in a `<span class="siteinfo-rotator">` and swaps it for a random one from a list you maintain under Settings.

* Works with block themes (the Site Tagline block) and classic themes (`bloginfo( 'description' )`). The `<title>`, document head and feeds are left alone.
* **Page-cache friendly:** the first tagline is also picked in the browser, so a statically cached page still shows a different tagline per visit.
* **Rotate or pick once:** change the tagline every N seconds after load, or only pick one at load time.
* Fades between taglines with the Web Animations API, skips the fade for visitors who prefer reduced motion, and pauses while the tab is hidden.
* Without JavaScript, visitors see the random tagline the server picked.
* Taglines are plain text only.

= Credits =

A rewrite from scratch of "jQuery Tagline Rotator" 0.1.5 by Arvin Johansson Arbab (arvtard.com). The original idea, the old option names read for migration, and the list-of-taglines approach are his.

== Installation ==

1. Upload the `siteinfo-rotator` directory to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate **Siteinfo Rotator**. If the old jQuery Tagline Rotator is active, deactivate it first.
3. Go to **Settings > Siteinfo Rotator** to edit the list and options.

If you used the old plugin, your taglines, delay and fade time are picked up automatically until you first save the new settings page. Nothing is deleted from the old options.

== Frequently Asked Questions ==

= My block theme doesn't show a tagline =

Add a **Site Tagline** block to the header in the Site Editor.

= How many taglines do I need? =

At least two to rotate; one per line, plain text.

= What settings are there? =

* Taglines: one per line.
* Keep rotating: on by default. Off picks one random tagline per page load.
* Seconds between changes: default 10.
* Fade time in ms: default 300, 0 disables the fade.

Settings are stored in the single option `siteinfo_rotator` (settings saved by the earlier `tagline_rotator` build are picked up automatically), which is removed on uninstall.

== Changelog ==

= 3.0 =
* Rewrite from scratch: no jQuery, script loaded through the enqueue API.
* Settings API with nonce and sanitizing.
* Random-per-visit tagline that survives page caching.
* Block theme support.
* New "Keep rotating" setting.
* Taglines are plain text only.

= 0.1.5 and earlier =
* The original jQuery Tagline Rotator by Arvin Johansson Arbab.

== Upgrade Notice ==

= 3.0 =
Complete rewrite. Old taglines and timings are picked up automatically.
