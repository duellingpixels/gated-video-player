=== Gated Video Player ===
Tags: video, lead capture, email, shortcode, opt-in
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.0.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Puts a name and email form in front of a video. It collects contact details. It does not protect the video.

== Description ==

Gated Video Player adds a `[gated_video]` shortcode. A visitor sees a form over the video area, enters a name and an email address, and the video player appears. The plugin saves each submission in the WordPress database.

= Important limit =

The gate runs in the visitor's browser only. The video link is written into the page source, so anyone who views the source can open the video without filling in the form. The plugin collects contact details. It does not protect the video. Do not use it for content that must stay private.

= What it does =

* Adds a `[gated_video]` shortcode.
* Shows a form with a name field, an email field and a button. Both fields are required.
* Shows a background image behind the form: the image set with `poster`, or the YouTube thumbnail for a YouTube link with no poster.
* Saves each submission in its own database table: name, email, video link, video title, IP address and time.
* Shows a short message after a successful submission, then shows the player with its controls. The video does not start by itself. The visitor presses play.
* Sets a cookie so the same video opens without the form next time. One cookie per video link. The default life is 30 days.
* Limits submissions to 10 per IP address per hour.
* Adds a "Video Leads" admin screen for administrators, with search, sorting, bulk delete and CSV export. The list shows Name, Email, Video and Date. Search looks at the name, email and video title. Sorting works on name, email and date. The CSV export always holds every submission, even when a search is showing only some of them.
* Adds a settings screen for the default button text, default heading, success message, cookie life in days and accent colour. Only the heading and the button text can be changed per shortcode. The success message, cookie life and accent colour apply to the whole site.
* Loads its script and stylesheet only on pages whose content contains the shortcode.
* Removes its database table and settings when the plugin is deleted. Deactivating keeps them.

= Shortcode =

`[gated_video url="https://www.youtube.com/watch?v=VIDEO_ID" title="Your video title" description="Optional description" button_text="Watch now" poster="https://example.com/image.jpg"]`

* `url` (required): the video link.
* `title`: heading above the form, also saved with each submission as the video title. Falls back to the Gate Heading setting, and that text is then saved as the video title.
* `description`: text under the heading.
* `button_text`: text on the button. Falls back to the Button Text setting.
* `poster`: link to a background image for the form.

= Video sources =

Playback is handled by the bundled react-player library. The built files include its player modules for YouTube, Vimeo, Wistia, Facebook, Twitch, SoundCloud, Streamable, Mixcloud, Dailymotion, Kaltura, Vidyard, Mux and direct file links. The plugin passes your link to that library unchanged.

= Limits =

* The gate is not access control. See the important limit above.
* The cookie that remembers a visitor holds their email address in plain text, and scripts on the page can read it. Any value in that cookie opens the video. The page's script sets the cookie, so it cannot be hidden from scripts (the HttpOnly setting). It is also not limited to secure https connections (the Secure setting).
* The plugin does not send emails, does not check that an email address belongs to the visitor, and does not connect to any mailing list or CRM service.
* There is no consent checkbox and no privacy notice on the form. The plugin stores names, email addresses and IP addresses. Meeting privacy law is up to the site owner.
* The IP address is saved but is not shown on the Video Leads screen and is not in the CSV export.
* The submission limit reads the IP address from the `X-Forwarded-For` header when present. A visitor can set that header, so the limit can be bypassed on servers that pass it through.
* The form uses a WordPress security token that expires. On a site that serves cached pages, a visitor who gets an old cached page may see an error when they submit.
* The stylesheet and script load automatically only when the shortcode is in the main content of the current post or page. Use the `gvp_force_assets` filter for other placements.
* The stylesheet includes a general `.container` rule from Tailwind CSS, which can change the width of theme elements that use a class named `container` on pages that load it.
* The settings screen says the gate defaults "can be overridden per shortcode". That is true of the heading and the button text only.
* The Cookie Duration field is limited to 1 to 365 days in the browser only. The server accepts any whole number. If 0 is saved, the cookie expires at once and the form appears again on every visit.
* If the Button Text setting is saved empty, the button is blank unless the shortcode sets `button_text`. The default text does not come back.
* The Accent Color setting changes only the colour of the outline around the name and email fields while a visitor is typing in them. The button colour is fixed.
* The field labels, the waiting text on the button and two error messages in the form are in English and are not translatable. No translation files are included.
* For a YouTube link with no poster, the visitor's browser requests the thumbnail from YouTube before the form is submitted. When the player loads the video, it fetches scripts from the video provider. Some sources also fetch scripts from other services. Direct links to HLS, DASH or FLV video fetch a helper script from cdn.jsdelivr.net or cdnjs.cloudflare.com. Mux links fetch the Mux player from cdn.jsdelivr.net. Kaltura and Streamable links fetch a script from cdn.embed.ly.
* On a multisite network, activating the plugin creates the table for the current site only.
* There is no block for the block editor.

= Third-party code =

The built files in `assets/js` include React, React DOM, Scheduler, react-player, deepmerge, load-script, memoize-one, prop-types and react-fast-compare. The stylesheet is generated by Tailwind CSS. All of these are under the MIT licence.

= Provided as is =

This plugin is provided as is, with no warranty. Report bugs as GitHub issues at https://github.com/duellingpixels/gated-video-player/issues.

== Installation ==

1. Put the `gated-video-player` folder in `wp-content/plugins/`.
2. Activate Gated Video Player on the Plugins screen. Activation creates the database table.
3. Add the `[gated_video]` shortcode to a page or post.
4. Change the defaults under Video Leads, then Settings.

The built script and stylesheet are included. No build step is needed.

== Frequently Asked Questions ==

= Does this stop people watching the video without giving their email? =

No. The video link is in the page source and the gate runs in the browser only. It collects contact details. It does not protect the video.

= Where are submissions stored? =

In a table named `gvp_leads` with your WordPress table prefix. View them under Video Leads and export them with the Export CSV button.

= What happens to the data when I remove the plugin? =

Deactivating keeps the table and settings. Deleting the plugin from the Plugins screen removes both.

== Changelog ==

= 1.0.2 =
* Security: bulk delete of leads now checks that the user is an administrator.
* Security: CSV export now adds a leading single quote to cells that a spreadsheet program would run as a formula.
* The Accent Color setting now has a description that says what it changes.
* One version number is used in every file.
* Added README.md, readme.txt and LICENSE.
