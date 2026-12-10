# Tagline Rotator

Shows a random site tagline on every page load, and optionally keeps rotating it while the page is open. Plain JavaScript, no jQuery.

- **Version:** 3.0
- **Requires:** WordPress 6.5+, PHP 8.0+
- **Tested up to:** WordPress 7.1.5
- **License:** GPL2

## Credits

This is a rewrite from scratch by [seefood](https://github.com/seefood) of **jQuery Tagline Rotator** 0.1.5 by **Arvin Johansson Arbab** ([arvtard.com](http://arvtard.com)). The original idea, the name of the option keys it reads for migration, and the "list of taglines in the options table" approach are his. Thank you, Arvin.

## What it does

- Wraps your site tagline in `<span class="tagline-rotator">` and swaps it for a random one from your list.
- Works with block themes (the Site Tagline block) and classic themes (`bloginfo( 'description' )`). It leaves `<title>`, the document head and feeds alone.
- **Page-cache friendly:** the first tagline is picked in the browser too, so a statically cached page still shows a different tagline per visit.
- **Rotate or pick once** (setting): either change the tagline every N seconds after load, or only pick a random one at load time.
- Fades between taglines with the Web Animations API, skips the fade for visitors who prefer reduced motion, and pauses while the tab is hidden.
- Without JavaScript, visitors see the random tagline the server picked.

## Install

1. Copy this directory to `wp-content/plugins/tagline-rotator/`.
2. Activate **Tagline Rotator**. If the old jQuery Tagline Rotator is active, deactivate it first.
3. Go to **Settings → Tagline Rotator** to edit the list and options.

If you used the old plugin, your taglines, delay and fade time are picked up automatically until you save the new settings page for the first time. Nothing is deleted from the old options.

Block themes: if your theme doesn't show the tagline, add a **Site Tagline** block to the header in the Site Editor.

## Settings

| Setting | Default | Notes |
| --- | --- | --- |
| Taglines | none | One per line, plain text. At least two are needed to rotate. |
| Keep rotating | on | Off = pick one random tagline per page load. |
| Seconds between changes | 10 | Only used when rotating. |
| Fade time (ms) | 300 | 0 disables the fade. |

Settings are stored in a single option, `tagline_rotator`, which is removed on uninstall.

## Changes from 0.1.5

- No jQuery; plain JS loaded with `defer` through the enqueue API (fixes the "`wp_enqueue_script` was called incorrectly" notice).
- Settings API with a nonce and sanitizing, instead of raw `$_POST` handling and GET "delete" links.
- Random-per-visit tagline that survives page caching.
- Block theme support.
- New "Keep rotating" setting.
- Taglines are plain text only (the old version allowed arbitrary HTML).

## Changelog

### 3.0
- Rewrite from scratch (see above), added the "Keep rotating" setting.

### 0.1.5 and earlier
- See the original plugin by Arvin Johansson Arbab.
