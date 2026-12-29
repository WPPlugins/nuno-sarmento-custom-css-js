=== Nuno Sarmento Custom CSS - JS ===
Contributors: nunosarmento
Donate link: https://nuno-sarmento.com/
Tags: custom css, custom javascript, code snippets, header and footer, block editor
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add custom CSS and JavaScript to your whole site or a single page, from a tidy snippet library or the block editor sidebar.

== Description ==

Custom CSS and JavaScript usually ends up scattered: some in the theme, some in the Customizer, some pasted into a page. This plugin keeps it in one place, and your code stays put when you change or update your theme.

Save each piece of code as a snippet with its own name and on/off switch, then choose where it runs. If the code is only for one post or page, add it from the editor while you work on that page.

[youtube https://www.youtube.com/watch?v=o2vAEweoacw]

= Snippets for your whole site =

* Add CSS, JavaScript, external stylesheets and external scripts.
* Switch each snippet on or off without deleting it.
* Run a snippet across the whole site, or only on the front page, chosen content types, chosen posts, or the blog and archives.
* Show a snippet to everyone, or only to logged-in or logged-out visitors.
* Place code in the header, after the opening body tag, or in the footer.
* Load external scripts with defer or async.
* Go back to an earlier version of your code with revisions.
* Move snippets between sites with import and export.

= Code for one post or page =

* Add code from a sidebar in the block editor, with a larger editor when you need more room.
* Use the same fields in a tabbed box in the classic editor.
* Turn the feature on for custom post types in Settings.
* See every post that has its own code on one screen.

= Made for the block editor =

CSS snippets can also apply inside the block editor, so what you see while editing is closer to the finished page. You can apply them to the login page too.

= Safe by default =

* Only users WordPress trusts with unfiltered HTML can add code to a post. Only administrators with that permission can manage snippets.
* Snippets never run in the WordPress admin, so you can always get back in to switch one off.
* One line in wp-config.php turns off all custom code at once.
* The plugin has no tracking and no adverts, and makes no connections of its own. Your site only loads the external files you add.

= About the author =

I'm Nuno Sarmento. I build websites, software and AI tools in London, and run the servers behind them. See more at [nuno-sarmento.com](https://nuno-sarmento.com/).

== Installation ==

1. Go to Plugins > Add New Plugin and search for "Nuno Sarmento Custom CSS - JS".
2. Select Install Now, then Activate.
3. Open Custom CSS & JS in the admin menu and choose Add snippet.

To add code to one post or page, open it in the editor and select the NS icon in the top toolbar.

== Frequently Asked Questions ==

= Will I lose my code when I update from version 1? =

No. Your site-wide code becomes snippets, already switched on, and code on individual posts stays where it is. The original site-wide settings are also kept in the database as a backup.

Version 1 removed backslashes from JavaScript on posts. If you doubled yours to work around that, those scripts are adjusted once so that they keep working. JavaScript with single backslashes now runs as you typed it.

Site-wide CSS now loads in the header instead of the footer, which stops pages flashing unstyled. In rare cases this changes which of two competing CSS rules wins, so check your site after updating.

Site-wide CSS still applies to the login page, and you can switch that off in the snippet. Site-wide JavaScript no longer runs there, so a broken script cannot lock you out.

= Should I check anything after updating? =

Yes. Version 1 let anyone who could edit a post add code to it, and that code keeps running. Open Custom CSS & JS > Code on posts and pages, and check that you recognise everything listed there.

Code saved on your blog page or WooCommerce Shop page did not run in version 1. It does now, so check those two pages.

= Where did the Appearance menu item go? =

The plugin now has its own Custom CSS & JS item in the admin menu, just below Appearance. If you used the site-wide code in version 1, the Appearance item stays too and takes you to the new screen.

= A snippet broke my site. What do I do? =

Snippets cannot lock you out of the WordPress admin, so go to Custom CSS & JS and switch the snippet off. To turn off all custom code at once, add this line to wp-config.php:

`define( 'NUNO_SARMENTO_CCJ_DISABLE', true );`

= Why can't some users see the code fields? =

JavaScript can do anything the person viewing the page can do, so only users with the unfiltered_html permission can add it. On a standard site those are administrators and editors. On a multisite network, only super admins have it.

= Do I need to add style or script tags? =

No. Enter the code on its own and the plugin adds the tags. If your code includes its own tags, the editor asks you to remove them.

= Does it work with the block editor and the classic editor? =

Yes. In the block editor, the code for a post or page is in the Custom CSS & JS sidebar. In the classic editor, it is in a box below the content.

= Can I add code to custom post types? =

Yes. Go to Custom CSS & JS > Settings and choose the content types you want. Posts and pages are on from the start. If you update from version 1, any other public type that already has code is switched on for you.

= Does it work with WooCommerce? =

Yes. It has been tested with WooCommerce 11.4, including the shop, product, cart and checkout pages, and placing an order. Snippets can target all products, a single product, or a page such as Shop, Cart or Checkout.

To add code while editing a product, turn on Products in Settings. Shop managers cannot add or change code, and if one duplicates a product, its code is not copied.

= Does it work with Advanced Custom Fields? =

Yes. It has been tested with Advanced Custom Fields 6.8. Content types you create with it appear in Settings, and its fields and your code can be used on the same post.

= Does it work on multisite? =

Yes. You can activate it on the whole network or on single sites, and each site keeps its own snippets. Only super admins can add code.

= Which versions of WordPress and PHP does it need? =

WordPress 6.6 or later and PHP 7.4 or later. Updating from version 1 has been tested on WordPress 6.6 and 7.2.

= Can I add PHP? =

No. A mistake in PHP can take the whole site down, so this plugin only handles CSS and JavaScript.

= My changes don't show on the site =

Clear your caching plugin, server cache or CDN, then reload the page.

= What happens if I delete the plugin? =

Your snippets stay in the database in case you come back. To remove everything, turn on that option in Settings before you delete the plugin.

== Screenshots ==

1. The snippet library, with a switch for each snippet.
2. Editing a snippet and choosing where it runs.
3. Adding code to one post from the block editor sidebar.
4. Every post and page that has its own code, on one screen.

== Changelog ==

= 2.0.0 =
* Security: only users with the unfiltered_html permission can now add code to posts. Please update.
* New: snippet library with on/off switches, targeting, position, priority and revisions.
* New: block editor sidebar for code on individual posts, with revisions.
* New: external stylesheets, on the whole site or on one post.
* New: support for custom post types.
* New: import and export.
* New: syntax highlighting, using the code editor built into WordPress.
* New: option to apply CSS snippets inside the block editor.
* New: redesigned admin screens.
* Improved: CSS now loads in the header, so pages no longer flash unstyled.
* Improved: the code follows the WordPress Coding Standards.
* Fixed: site-wide CSS containing quotes was output with extra backslashes.
* Fixed: JavaScript on posts lost its backslashes.
* Fixed: only one external script worked in each box.
* Fixed: code from a single post could appear on archive pages.
* Fixed: translations did not load.
* Changed: site-wide JavaScript no longer runs on the login page. Site-wide CSS still does.
* Changed: requires WordPress 6.6 and PHP 7.4 or newer.

= 1.0.3 =
* Moved the menu item under Appearance and improved the instructions.

= 1.0.2 =
* Tidied the plugin folder.

= 1.0.1 =
* Added meta boxes to posts and pages.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 2.0.0 =
Security fix. Existing code is converted and keeps running, so check the list under Custom CSS & JS > Code on posts and pages for anything you do not recognise. CSS moves to the header.
