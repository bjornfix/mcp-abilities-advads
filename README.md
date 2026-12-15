# MCP Abilities - Advanced Ads

Find out which ad a placement points to, inspect its status and check the saved result after an edit. Your MCP client works with the ads, groups and placements already in WordPress.

[![Release 1.0.7](https://img.shields.io/badge/release-1.0.7-blue.svg)](https://downloads.devenia.com/mcp-abilities-advads.zip)
[![License GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0%2B-blue.svg)](https://spdx.org/licenses/GPL-2.0-or-later.html)
[![WordPress 6.9+](https://img.shields.io/badge/WordPress-6.9%2B-blue.svg)](https://wordpress.org/)
[![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://www.php.net/)

- **Tested up to:** 7.2
- **Stable tag:** 1.0.7
- **License:** GPLv2 or later
- **Tags:** mcp, advanced-ads, adsense, ads

## What It Does

The add-on exposes 17 WordPress abilities through the Model Context Protocol (MCP). Read ads by status, check the item assigned to a placement, edit groups and inspect general, AdSense and privacy settings. Advanced Ads controls when visitors see an ad.

## The Real Workflow

A sidebar looks empty. Start with `advads/list-placements`. Find the placement and check its status and `item`. An item starting with `ad_` refers to an ad. One starting with `group_` refers to a group.

For a single ad, use its ID with `advads/get-ad` and check whether it is still a draft. For a group, look up the ID in `advads/list-groups` and check its ad count. After an authorized edit, read the record again and check the relevant page as a visitor.

## Why This Feels Different

A placement can be published while its group is empty. Checking both records lets you narrow down the cause before touching site-wide settings. The diagnostic report includes published counts and AdSense configuration. A site that only runs its own ads may have no AdSense publisher ID.

## Before vs After

| Question | In WordPress | With the add-on |
| --- | --- | --- |
| Which ads are drafts? | Filter the Ads screen by status. | Request drafts in batches with a limit and offset. |
| What does a placement use? | Open the placement and inspect its item. | Read its item and follow the ad or group ID. |
| Did the edit stick? | Reopen the record. | Request the same ID and compare the changed field. |

## Who It Is For

Publishers and site administrators using Advanced Ads who want to inspect their inventory or make specific changes from an authenticated MCP client.

## Requirements

- WordPress 6.9 or later with the Abilities API and PHP 7.4 or later. Check the requirements of the other plugins in your installation.
- [Advanced Ads](https://wordpress.org/plugins/advanced-ads/) with the 2.x placement format.
- [WordPress MCP Adapter](https://github.com/WordPress/mcp-adapter), [MCP Expose Abilities](https://devenia.com/plugins/mcp-expose-abilities/) and a connected client.
- A WordPress account with the `manage_options` capability, including for reads.

## Documentation

See the [Advanced Ads add-on guide](https://devenia.com/plugins/mcp-abilities-advads/) and the [MCP setup guide](https://devenia.com/plugins/mcp-expose-abilities/).

## Installation

1. Activate Advanced Ads, WordPress MCP Adapter and MCP Expose Abilities.
2. Download the [plugin ZIP](https://downloads.devenia.com/mcp-abilities-advads.zip). In WordPress, open **Plugins → Add Plugin → Upload Plugin**, select the ZIP and activate the add-on.
3. Connect your MCP client to the intended site and refresh the list of abilities.

For WordPress update offers, install the optional [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). You choose whether to enable automatic updates for this add-on in WordPress.

## Start Here

Ask your client to list draft ads and show their IDs and titles without making changes. A successful empty list means the query matched no ads. If the request fails, check the connected account and whether Advanced Ads is active.

## Abilities (17)

| Ability | What it does |
| --- | --- |
| `advads/list-ads` | Filter by status and return a batch of ads with the total number of matches. |
| `advads/get-ad` | Read one ad, including saved content and options. |
| `advads/create-ad` | Create an ad from a title and content. Set status to draft for review. |
| `advads/update-ad` | Edit the specified fields of an existing ad. |
| `advads/delete-ad` | Delete an ad by ID. |
| `advads/list-placements` | Return up to 100 placements as a list. The total counts the rows returned. |
| `advads/get-placement` | Read one placement and its assigned item by ID. |
| `advads/create-placement` | Publish a placement with a slug, name, type and item. |
| `advads/update-placement` | Change an existing placement by ID. |
| `advads/delete-placement` | Permanently delete a placement. |
| `advads/list-groups` | List groups, including empty ones, with ad counts and options. |
| `advads/create-group` | Create a named group. |
| `advads/update-group` | Edit an existing group by ID. |
| `advads/delete-group` | Delete a group and its saved group options. |
| `advads/get-settings` | Read general, AdSense and privacy settings. |
| `advads/update-settings` | Merge supplied settings into the selected sections. |
| `advads/diagnose` | Check published counts, the Advanced Ads version and AdSense configuration. |

## Usage Examples

Read the first 20 drafts. Increase `offset` by the number returned for each subsequent batch. Stop at the total or when a batch is empty.

```json
{
  "ability_name": "advads/list-ads",
  "parameters": { "status": "draft", "limit": 20, "offset": 0 }
}
```

Inspect the placements without changing them.

```json
{
  "ability_name": "advads/list-placements",
  "parameters": {}
}
```

Check published counts and whether AdSense Auto ads are enabled.

```json
{
  "ability_name": "advads/diagnose",
  "parameters": {}
}
```

## Safe Use

Read the target record first. A new ad defaults to published, and creating a placement publishes it immediately. Confirm the site, ID and requested change before writing. Deletions can be permanent. Keep ad code, account details and settings private.

## Changelog

### 1.0.7

- Report a failed ad or placement save before writing its settings. A failed creation no longer returns a successful result with ID zero.

### 1.0.6

- Describe the placement list as an array and include the new placement ID in the response schema.
- Correct the ad listing example and document all 17 abilities.
- Show administrators how to connect the optional updater from the Plugins screen.

### 1.0.5

- Allow read operations that take no parameters to run without an input object.

## Contributing

Include the WordPress and Advanced Ads versions, the ability name, a redacted example and the expected result when reporting a problem.

## License

[GNU General Public License, version 2 or later](https://spdx.org/licenses/GPL-2.0-or-later.html).

## Author

[basicus](https://profiles.wordpress.org/basicus/)

## Links

- [Plugin page](https://devenia.com/plugins/mcp-abilities-advads/)
- [Download the ZIP](https://downloads.devenia.com/mcp-abilities-advads.zip)
