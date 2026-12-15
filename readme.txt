=== Attentive Security – Hide Version & Redirect Admin ===
Contributors: ThemeAtelier, faysal61, shshakib2001
Tags: security, hide wp version, wp-admin, login, generator
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hide your WordPress version and send logged-out visitors who open /wp-admin to your home page or another page.

== Description ==

Attentive Security does two small things that make your site a little less interesting to automated scanners. Both are off until you turn them on under **Settings → Attentive Security**.

= Hide the WordPress version =

* Removes the `<meta name="generator">` tag from the page head.
* Removes the version from RSS and Atom feeds.
* Replaces `?ver=6.x.x` on WordPress script and style files with a short code, so the version is not shown but browsers still load fresh files after an update.

= Redirect wp-admin =

Visitors who are not logged in and open `/wp-admin` are sent to your home page, or to a page you choose, instead of the login form. Logged-in users are not affected, and features that use `admin-ajax.php` or `admin-post.php` on the front end keep working.

Your login page (`/wp-login.php`) is not changed or hidden. Bookmark it to log in.

Hiding the version and the wp-admin redirect reduce information and noise; they do not replace updates, strong passwords and backups.

== Installation ==

1. In your dashboard go to **Plugins → Add New**, search for “Attentive Security” and click **Install Now**, then **Activate**.
2. Go to **Settings → Attentive Security**, tick the options you want and click **Save Changes**.

== Frequently Asked Questions ==

= I turned on the wp-admin redirect. How do I log in? =

Open `/wp-login.php` on your site, for example `https://example.com/wp-login.php`. The settings page shows the exact address. After logging in, /wp-admin works as usual.

= Will hiding the version break caching of scripts and styles? =

No. The version is replaced with a short code that changes whenever WordPress is updated, so browsers still fetch the new files.

= What happens to my settings when I delete the plugin? =

They are removed. Deactivating the plugin keeps them.

== Screenshots ==

1. Settings → Attentive Security.

== Changelog ==

= 1.4.0 – December 14, 2026 =
* Fixed: PHP warnings on every page when one of the options had never been turned on.
* Fixed: A PHP 8.1 deprecation notice for script and style URLs without a query string.
* Fixed: The wp-admin redirect changed the login link everywhere. “Log in” links and WordPress’s “session expired” login window led to the home page, which made it look as if nobody could log in. Now only /wp-admin is redirected, and the login page works as usual.
* Fixed: Translations did not work (the plugin used the wrong text domain).
* Improved: Hiding the version no longer removes ?ver= from WordPress files, which could make browsers keep old files after an update. It is replaced with a short code instead.
* Improved: Choose the redirect page from a list instead of typing its slug. Addresses of other sites are refused.
* Improved: The settings page explains each option, shows where visitors are sent and reminds you of your login address.
* Added: A “Settings” link on the Plugins screen.
* Added: Settings are removed when the plugin is deleted.
* Updated: Code updated to WordPress coding standards after a full Plugin Check review.
* Updated: Requires WordPress 5.8 and PHP 7.4. Tested with WordPress 7.2.

= 1.3.3 – October 25, 2025 =
* Tested: WordPress 6.8.3 compatibility.
* Update: Improved some codebase.

= 1.3.2 =
* Changed the code to be compatible with PHP 8.1.

= 1.0 =
* Initial release.

== Upgrade Notice ==

= 1.4.0 =
Fixes PHP warnings and the wp-admin redirect, which no longer hides the login link. Your settings are kept.
