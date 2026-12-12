=== Neo332 Viewport Motion ===
Contributors: neo332
Tags: animation, scroll, blocks, effects
Donate link: https://kselax.github.io/support/
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds lightweight scroll reveal animations to headings, images, and content blocks.

== Description ==

Neo332 Viewport Motion adds smooth reveal animations to website content as visitors scroll through a page.

Features include:

* Automatic animations for headings, images, and supported content blocks.
* Manual animations using a custom CSS class.
* Three animation modes: Automatic, Manual, and Automatic and Manual.
* Adjustable animation duration from 200 to 1500 milliseconds.
* Respects visitors' reduced-motion preferences.
* Uses the browser's built-in Intersection Observer API.
* No external JavaScript libraries required.

== Screenshots ==

1. Plugin settings page.
2. Animated scroll reveal effect on website content.

== Installation ==

1. Upload the neo332-viewport-motion folder to the /wp-content/plugins/ directory, or install the plugin ZIP through the WordPress admin panel.
2. Activate Neo332 Viewport Motion through the Plugins menu.
3. Open the plugin's settings page.
4. Choose an animation mode and set the animation duration.
5. Save your settings.

== Usage ==

= Automatic mode =

Select Automatic to animate supported headings, images, and content blocks as they enter the viewport.

= Manual mode =

Select a block in the WordPress block editor.

1. Open the block's Advanced settings.
2. Find Additional CSS class(es).
3. Add the following class:

sr-reveal

4. Save or update the page.

The selected block will animate when it enters the viewport.

= Automatic and Manual mode =

Use both automatic animations and manually selected blocks.

= Animation duration =

Set the animation duration between 200 and 1500 milliseconds. The default duration is 600 milliseconds.

== Frequently Asked Questions ==

= Can I animate a specific block? =

Yes. Select Manual or Automatic and Manual mode, then add the sr-reveal CSS class to the block.

= Does the animation repeat when scrolling back up? =

No. Each element is animated once when it first enters the viewport and remains visible afterward.

= Does the plugin respect reduced-motion preferences? =

Yes. Animations are disabled when the visitor's operating system requests reduced motion.

= Does the plugin require external libraries? =

No external JavaScript libraries are required.

== Changelog ==

= 1.0.0 =
* Initial release.
* Added automatic and manual scroll reveal animations.
* Added animation mode and duration settings.
* Added reduced-motion support.