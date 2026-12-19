# Running Text Banner (`local_runningtext`)

A lightweight Moodle local plugin that adds a fixed, responsive scrolling announcement banner at the top of your site—built with pure CSS and no external dependencies.

Compatible with **Moodle 4.4+ and 5.x** (tested on Moodle 5.3.1), supporting `theme_boost`, `theme_alpha5`, and standard Moodle themes.

## Features

- Fixed top banner that stays visible while scrolling, with automatic header offset (resets when dismissed).
- Pure CSS infinite marquee with pause-on-hover and `prefers-reduced-motion` support.
- Multi-line announcements joined by a custom separator, plus an optional link URL.
- Configurable colors (hex color picker), scroll speed, and optional per-session dismiss button.
- Flexible display scope: **All pages**, **Login page only**, or **Logged-in pages only**.
- Built-in XSS escaping, URL/color validation, RTL/ARIA support, and English (`en`) / Indonesian (`id`) language packs.

## Installation

### Option 1: Upload ZIP

1. Package the plugin with `runningtext/` as the root folder:
   ```bash
   git archive --format=zip --prefix=runningtext/ -o local_runningtext.zip main
   ```
2. Go to **Site administration → Plugins → Install plugins**, upload `local_runningtext.zip`, and complete the upgrade.

### Option 2: Git Clone

For **Moodle 5.x**:
```bash
git clone https://github.com/FrostLynn/moodle-local_runningtext.git public/local/runningtext
```

For **Moodle 4.4–4.5**, clone into `local/runningtext` instead.

Then run the database upgrade and purge caches:
- Go to **Site administration → Notifications** (or run `php admin/cli/upgrade.php`).
- Go to **Site administration → Development → Purge all caches** (or run `php admin/cli/purge_caches.php`).

> **OPcache note:** If PHP-FPM runs with `opcache.validate_timestamps=0`, restart your `app` and `cron` services after installing or updating.

## Settings

Go to **Site administration → Plugins → Local plugins → Running Text Banner**:

| Setting | Default | Description |
| --- | --- | --- |
| `enabled` | `0` | Turn the banner on or off. |
| `text` | *(empty)* | Announcement text. Multiple lines are joined with `separator`. |
| `separator` | `•` | Separator between multiple lines. |
| `linkurl` | *(empty)* | Optional `http://`, `https://`, or relative `/...` link. |
| `bgcolor` | `#c8102e` | Banner background color. |
| `textcolor` | `#ffffff` | Banner text color. |
| `speed` | `25` | Scroll duration per loop in seconds (`5`–`120`). |
| `pauseonhover` | `1` | Pause animation on hover or keyboard focus. |
| `displayscope` | `all` | Where to show: `all`, `login`, or `authenticated`. |
| `dismissible` | `0` | Allow users to close the banner for the current session. |

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
