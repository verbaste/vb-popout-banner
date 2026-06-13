# VB Popout Banner

Lightweight popout banner plugin for WordPress.

## Features

- Global enable/disable option
- Separate desktop and mobile banner images
- Optional banner link
- Same-tab or new-tab link target
- Bottom, top and center banner positions
- Display delay in seconds
- Close button
- Session-based dismissal when duration is set to 0
- Persistent dismissal for a selected number of days
- Lightweight frontend CSS and JavaScript
- Assets loaded only when the banner can be displayed

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher

## Usage

1. Install and activate the plugin.
2. Go to **Settings → VB Popout Banner**.
3. Select desktop and/or mobile banner images.
4. Configure the link, position, delay and dismissal duration.
5. Enable the banner and save changes.

## Development Notes

The plugin is intentionally lightweight.

It uses:

- classic WordPress admin UI,
- WordPress media library,
- a single WordPress option for settings,
- vanilla JavaScript,
- plain CSS.

It does not use React, external JavaScript libraries or custom database tables.

## License

GPL-2.0-or-later
