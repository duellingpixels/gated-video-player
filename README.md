# Gated Video Player

A WordPress plugin that puts a name and email form in front of a video. A visitor fills in the form, the plugin saves their details, and the video player appears.

Version 1.0.2.

## Read this first: it does not protect the video

The gate runs in the visitor's browser only. The video link is written into the page source, so anyone who views the source can open the video without filling in the form. The plugin collects contact details. It does not protect the video. Do not use it for content that must stay private.

## What it does

- Adds a `[gated_video]` shortcode.
- Shows a form over the video area with a name field, an email field and a button. Both fields are required.
- Shows a background image behind the form. This is the image you set with `poster`, or the YouTube thumbnail when the link is a YouTube link and no poster is set.
- Saves each submission in its own database table: name, email, video link, video title, the visitor's IP address and the time.
- After a successful submission, shows a short message for about one and a half seconds, then shows the player with its controls. The video does not start by itself. The visitor presses play.
- Sets a cookie in the visitor's browser so the same video opens without the form next time. There is one cookie per video link. The default life is 30 days.
- Limits submissions to 10 per IP address per hour.
- Adds a "Video Leads" screen in the WordPress admin for administrators. It lists submissions 20 per page in four columns: Name, Email, Video and Date. It shows a total and a count for the last seven days. Search looks at the name, email and video title, not the video link. You can sort by name, email or date. You can delete in bulk and export everything as a CSV file.
- Adds a settings screen for the default button text, default heading, success message, cookie life in days and accent colour. Only the heading and the button text can be changed per shortcode. The success message, cookie life and accent colour apply to the whole site.
- Loads its script and stylesheet only on pages whose content contains the shortcode.
- Removes its database table and settings when you delete the plugin from the Plugins screen. Deactivating the plugin keeps them.

## What it needs

- WordPress 6.0 or later.
- PHP 8.0 or later.
- A browser that supports JavaScript modules.

The built script and stylesheet are included in `assets/js`. You do not need to run a build to use the plugin.

## Install

1. Download this repository as a zip file, or clone it.
2. Put the folder in `wp-content/plugins/` and name it `gated-video-player`.
3. In the WordPress admin, go to Plugins and activate Gated Video Player. Activation creates the database table.

## Use

Add the shortcode to a page or post:

```
[gated_video url="https://www.youtube.com/watch?v=VIDEO_ID" title="Your video title" description="Optional description" button_text="Watch now" poster="https://example.com/image.jpg"]
```

| Attribute | Required | What it does |
| --- | --- | --- |
| `url` | Yes | The video link. Without it the shortcode prints a notice in place of the video. |
| `title` | No | Heading above the form. Also saved with each submission as the video title. Falls back to the Gate Heading setting, and that text is then saved as the video title. |
| `description` | No | Text under the heading. |
| `button_text` | No | Text on the button. Falls back to the Button Text setting. |
| `poster` | No | Link to a background image for the form. |

Settings are under Video Leads, then Settings.

Submissions are under Video Leads. The Export CSV button always downloads every submission, even when a search is showing only some of them. The file has these columns: Name, Email, Video Title, Video URL, Date. Cells that start with `=`, `+`, `-`, `@`, a tab or a carriage return get a leading single quote, so a spreadsheet program shows them as text and does not run them as formulas.

### Video sources

Playback is handled by the bundled [react-player](https://github.com/cookpete/react-player) library. The built files include its player modules for YouTube, Vimeo, Wistia, Facebook, Twitch, SoundCloud, Streamable, Mixcloud, Dailymotion, Kaltura, Vidyard, Mux and direct file links. The plugin passes your link to that library unchanged.

### For developers

- Filter `gvp_force_assets`: return `true` to load the script and stylesheet on a page where the shortcode is not in the main post content, for example when it is in a popup or a template.
- `window.gvpInit(element)`: call this in the browser to start any gated videos added to the page after it loaded.
- The front-end source is in `frontend/src`. `package.json` defines the build command. The build output is already in `assets/js`.

## Limits

- The gate is not access control. See the note at the top.
- The cookie that remembers a visitor holds their email address in plain text, and scripts on the page can read it. Any value in that cookie opens the video. The page's script sets the cookie, so it cannot be hidden from scripts (the HttpOnly setting). It is also not limited to secure https connections (the Secure setting).
- The plugin does not send emails, does not check that an email address belongs to the visitor, and does not connect to any mailing list or CRM service. Submissions stay in the WordPress database until you export or delete them.
- There is no consent checkbox and no privacy notice on the form. The plugin stores names, email addresses and IP addresses. Meeting privacy law is up to the site owner.
- The IP address is saved in the database but is not shown on the Video Leads screen and is not in the CSV export.
- The submission limit reads the visitor's IP address from the `X-Forwarded-For` header when that header is present. A visitor can set that header, so the limit can be bypassed on servers that pass it through.
- The form uses a WordPress security token that expires. On a site that serves cached pages, a visitor who gets an old cached page may see an error when they submit.
- The stylesheet and script load automatically only when the shortcode is in the main content of the current post or page. For a shortcode placed anywhere else, the stylesheet may not load unless you use the `gvp_force_assets` filter.
- The stylesheet includes a general `.container` rule from Tailwind CSS. On pages that load it, this rule can change the width of theme elements that use a class named `container`.
- The settings screen says the gate defaults "can be overridden per shortcode". That is true of the heading and the button text only.
- The Cookie Duration field is limited to 1 to 365 days in the browser only. The server accepts any whole number. If 0 is saved, the cookie expires at once and the form appears again on every visit.
- If the Button Text setting is saved empty, the button is blank unless the shortcode sets `button_text`. The default text does not come back.
- The Accent Color setting changes one thing: the colour of the outline around the name and email fields while a visitor is typing in them. The button colour is fixed.
- The field labels, the waiting text on the button and two error messages in the form are in English and are not translatable. No translation files are included.
- When the link is a YouTube link and no poster is set, the visitor's browser requests the thumbnail from YouTube before the visitor submits the form. When the player loads the video, it fetches scripts from the video provider. Some sources also fetch scripts from other services. Direct links to HLS, DASH or FLV video fetch a helper script from cdn.jsdelivr.net or cdnjs.cloudflare.com. Mux links fetch the Mux player from cdn.jsdelivr.net. Kaltura and Streamable links fetch a script from cdn.embed.ly.
- On a multisite network, activating the plugin creates the table for the current site only.
- There is no block for the block editor. The plugin works through the shortcode.

## Third-party code

The built files in `assets/js` include React, React DOM, Scheduler, react-player, deepmerge, load-script, memoize-one, prop-types and react-fast-compare. The stylesheet is generated by Tailwind CSS. All of these are under the MIT licence.

## Licence

GPL-2.0-or-later. See [LICENSE](LICENSE) and https://www.gnu.org/licenses/gpl-2.0.html.

Copyright Duelling Pixels.

## Provided as is

This plugin is provided as is, with no warranty. Report bugs as GitHub issues at https://github.com/duellingpixels/gated-video-player/issues.
