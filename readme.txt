=== Themes Inn Starter Sites ===
Contributors: marcelo1968
Tags: starter-sites, site-import, gutenberg, block-editor, website-templates
Requires at least: 6.0
Requires PHP: 7.4
Tested up to: 7.1
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Import Themes Inn starter sites with editable WordPress content.

== Description ==
Themes Inn Starter Sites imports starter designs into an existing WordPress installation. Importing is initiated manually. The included design requires Twenty Twenty-Three. Other themes, including Twenty Twenty-Five, are not currently supported. Import and design controls are unavailable until the required theme is active. The plugin never changes the active theme automatically.

The starter design includes Home, Services, About Us, Blog and Contact pages, editable native blocks, bundled placeholder images, and optional header and footer layouts. Customize colors, typography, navigation, site identity and header settings from the plugin administration screens.

Existing content is protected by confirmation and backup controls for supported replacement operations. Imported content remains in WordPress when the plugin is deactivated; plugin-provided styles will no longer load.

== Installation ==
1. Install and activate Twenty Twenty-Three.
2. Upload the plugin ZIP under Plugins > Add New > Upload Plugin.
3. Activate Themes Inn Starter Sites.
4. Open Starter Sites and select Import Site.
5. Install the optional header and footer and create missing interior pages using the plugin screens.
6. Customize the site using the plugin settings.

== Frequently Asked Questions ==
= Which themes are supported? =
Only Twenty Twenty-Three is supported by the included design. Install and activate it manually under Appearance > Themes.

= Does activation import content? =
No. Importing requires an explicit administrator action.

= Can I edit the imported pages? =
Yes. The pages use native WordPress blocks.

= Are existing pages overwritten? =
Initial import protects an existing Home page. Supported replacement operations require confirmation and retain backups.

= Are external services used? =
If you select a Google font, visitor browsers request font resources from Google Fonts (https://fonts.google.com/). System fonts do not require these requests. Google privacy policy: https://policies.google.com/privacy.

= Where do the images come from? =
The placeholder images are bundled locally. See sites/bloques-custom/ASSET-CREDITS.txt for asset credits.

== Screenshots ==
1. Starter site homepage with hero section and navigation.
2. Editable four-column content section.
3. Flexible two-column features section.
4. Call-to-action section.
5. Customizable footer layout.
6. Starter Sites administration and import panel.
7. Design customization and color settings.
8. Typography and font customization settings.
9. Site identity, logo and header settings.


== Source Code ==

The complete, human-readable source code is included in this plugin package. JavaScript source files are located in assets/navigation.js, assets/identity.js and assets/interior-confirm.js. PHP and CSS source files are also included. These files are used directly by the plugin; no compilation or build step is required.

== Changelog ==
= 1.0.5 =
* Specify the Google Fonts stylesheet version to improve cache invalidation.

= 1.0.4 =
* Detect the active theme, show compatibility guidance, and prevent unsupported design operations.

= 1.0.3 =
* Use distinct plugin-specific prefixes consistently across settings, metadata, actions and interface identifiers.

= 1.0.2 =
* Improve JavaScript formatting and document the bundled source code.

= 1.0.1 =
* Improve JavaScript source readability.
* Sanitize header and footer confirmation inputs.

= 1.0.0 =
* Initial public release.
* Update contributor and author information.
* Improve translatable administration labels.

= 0.28.0 =
* Use a per-user success notice after saving appearance settings.

= 0.27.0 =
* Improve input sanitization, request handling and function prefixes.

= 0.26.0 =
* Improve the blog layout.

= 0.25.0 =
* Match the default accent color to the orange logo. Existing saved colors are preserved.

= 0.24.0 =
* Compact footer typography and navigation spacing.
* Explicit starter page links when installing or replacing the footer.
= 0.23.0 =
* English administration interface, messages and documentation.
= 0.22.0 =
* Site identity and header controls for logo, site icon, name, width, spacing and sticky positioning.
= 0.21.0 =
* Header navigation hover and centered desktop dropdown styling.
