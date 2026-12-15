=== MCP Abilities - Advanced Ads ===
Contributors: basicus
Tags: mcp, advanced-ads, adsense, ads
Requires at least: 6.9
Tested up to: 7.2
Stable tag: 1.0.7
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://spdx.org/licenses/GPL-2.0-or-later.html

Inspect ads, check where they appear and manage Advanced Ads records from an authenticated MCP client.

== Description ==

Use these 17 abilities to check which ads and groups a placement uses, work with drafts and review site settings. The connected WordPress account needs the manage_options capability. Advanced Ads handles display and targeting.

= Ads =

* advads/list-ads - Filter by status and page through ads with limit and offset.
* advads/get-ad - Inspect one ad and its saved options.
* advads/create-ad - Create an ad. Set status to draft for review.
* advads/update-ad - Edit an ad by ID.
* advads/delete-ad - Delete an ad by ID.

= Placements =

* advads/list-placements - Read up to 100 placements and the number returned.
* advads/get-placement - Read one placement by ID.
* advads/create-placement - Publish a placement for an ad or group.
* advads/update-placement - Change a placement by ID.
* advads/delete-placement - Permanently delete a placement.

= Groups =

* advads/list-groups - List ad groups, including empty ones.
* advads/create-group - Create a group.
* advads/update-group - Edit a group.
* advads/delete-group - Delete a group.

= Settings and diagnostics =

* advads/get-settings - Inspect general, AdSense and privacy settings.
* advads/update-settings - Merge changes into those settings.
* advads/diagnose - Check published counts and AdSense configuration.

== Installation ==

1. Activate Advanced Ads, the WordPress MCP Adapter and MCP Expose Abilities.
2. Upload the plugin ZIP using the WordPress plugin installer and activate it.
3. Connect your MCP client and try advads/list-ads with limit and offset before making changes.

Devenia MCP Updater is optional. Choose automatic updates for this plugin on the WordPress Plugins screen.

== Changelog ==

= 1.0.7 =
* Report a failed ad or placement save before writing its settings. A failed creation no longer returns a successful result with ID zero.

= 1.0.6 =
* Describe the placement list as an array and include the new placement ID in the response schema.
* Correct the ad listing example and document all 17 abilities.
* Show administrators how to connect the optional updater from the Plugins screen.

= 1.0.5 =
* Fixed: Treat parameterless read abilities as no-input abilities so MCP calls without parameters validate correctly

= 1.0.4 =
* Fixed: Updated WordPress compatibility metadata for the Abilities API requirement and refreshed the public package checksum

= 1.0.3 =
* Fixed: Removed hard plugin header dependency on abilities-api to avoid slug-mismatch activation blocking


= 1.0.2 =
* Improve list query efficiency and normalize status input
* Use a direct placement slug lookup for faster create checks

= 1.0.1 =
* Fixed placements to use Advanced Ads 2.0+ custom post type storage
* Placements are now stored as `advanced_ads_plcmnt` posts, not options

= 1.0.0 =
* Initial release
* 9 abilities for ads, placements, groups, and settings management
