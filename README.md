# Kerbit

Kerbit by UnleashWP is a Developer Starter Theme for any kind of business. A developer or an AI assistant copies it and builds your own website from it. It is only a starting point and not a finished product, and there are no automatic updates.

The whole package, with the theme, the development setup and the instructions for AI assistants, is made by [UnleashWP](https://www.unleash-wp.com).

- Your own website, private or for your own company: free.
- Websites for clients, a product or SaaS: Enterprise License, business@unleash-wp.com.

![The start page of the example website, with a steak over an oak fire](screenshot.png)

The restaurant "Ember & Oak" you see in it is only example content. It shows how a real website is put together: a menu with courses, prices, allergens and sold out dishes, opening hours that know whether you are open now, and one reservation button that calls, writes or opens a booking page. Keep what fits your business and replace the rest.

Kerbit is dark. Its light sister theme is called Shaderbit.

Kerbit is also an example of what Easy Fields can do. Every section is a block written only in PHP, with fields that appear in the editor by themselves.

Needs a current version of WordPress and PHP, and the free plugin [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields).

## Start in three steps

1. Install and activate Easy Fields.
2. Get the theme and activate it. There are two ways:
   - Upload `kerbit-dev.zip` under Appearance, Themes, Add Theme.
   - Or clone the repository into `wp-content/themes`. The folder is then called `kerbit-dev`, as it should be:

     ```sh
     git clone https://github.com/unleash-wp/kerbit-dev
     ```

3. Fill in **Venue details** and add your **Dishes**. Then add a page and pick one of the Kerbit pages from the patterns.

The example website comes with the clone, not with the ZIP. Run this in the WordPress folder:

```sh
wp eval-file wp-content/themes/kerbit-dev/demo/setup.php all --user=1
```

Without `all` nothing changes that is there already, and the command names what it left out: `permalinks`, `front-page`, `settings` (tagline, time zone, dates and icon) and `drafts` (the examples every new WordPress has). Your own pages, dishes, posts and menus always stay, also when they have the address of an example. Venue details are filled in only while all of them are empty.

A second run adds only what is missing. An example you deleted for good comes back, one in the trash does not. If a run was cut off, start it again and it goes on where it stopped.

In a multisite add `--url=https://your.site`. The pages, posts, photos and settings are made with the abilities of Easy Fields. WordPress functions only do what no ability can: the start page, page templates, courses, featured images and the order of the dishes.

The restaurant, its people, the address, the phone number and the email address are invented. The portraits show real people from stock photos who have nothing to do with your business. Replace all of it before your website goes live.

## Make it your own website

This is your theme now. Change `theme.json`, the blocks, the templates and the SCSS directly, because there is no update that could overwrite your work.

**Give it your name.** Change Theme Name, Author and Description at the top of `style.css` and put your own `screenshot.png` in its place. Leave the two license lines as they are, and keep the line "Based on Kerbit by UnleashWP, https://www.unleash-wp.com" in the description and at the top of the README. Keep the prefixes `uwp-kerbit` and `uwp_kerbit_`, because they stand in every saved block and setting, and with other names your pages would no longer find them. Keep the folder name `kerbit-dev` as well, or choose a name of your own before you start. Never shorten it to `kerbit`, or WordPress could take it for another theme and overwrite it.

**Change the look from the outside in.** Look first at `theme.json`, which holds every color, size, font and duration. Then come the shared parts in `src/scss/components/`, such as buttons and titles, and only at the end the `style.scss` of a single block. Run `npm install` once and `npm run build` after every change to SCSS.

**Let an AI assistant help.** `AGENTS.md` in this folder tells it where everything is. For new blocks, new fields or a whole website there are also the free skills [Easy Fields Skills](https://github.com/unleash-wp/easy-fields-skills). A cloned theme already tells Claude Code where they are, so in its folder you install them once with `claude plugin install easy-fields@unleashwp --scope project`, and everywhere else with `/plugin install easy-fields --marketplace unleash-wp/easy-fields-skills`. For other assistants see [docs/install.md](https://github.com/unleash-wp/easy-fields-skills/blob/main/docs/install.md). To change only texts, dishes, pictures and menus, a connection to your website is enough. To change the look as well, the assistant needs the folder of the theme. Keep Easy Fields active, so you can still edit every field yourself.

**Fill it with your content.** By hand or with an assistant, the order is the same:

1. **Read the plan.** The ability `uwp-kerbit/get-site-plan` lists the pages and what they are for, every block, the keys of "Venue details", the menus and which example content nobody has changed yet. It only reads and needs the right to edit pages.
2. **Name.** Settings, General: site title and tagline.
3. **Colors, font, logo.** In the Site Editor under Styles, or in `theme.json`. Keep the slugs of the colors, every block uses them.
4. **Venue details.** `easy-fields/update-options-values` with the page `uwp-kerbit-venue`.
5. **Dishes, texts and pictures.** `easy-fields/set-block-values` changes a block on a page that is there, `easy-fields/build-page` makes a new page or dish. Pictures go in with `easy-fields/import-media`. You choose the course of a dish yourself, no ability does it.
6. **Imprint and privacy policy.** The theme brings neither. Write your own pages, because the two links in the example footer lead to the pages of UnleashWP.
7. **Menus.** `easy-fields/set-menu` with `replace`, under the names from the plan. The header shows "Main menu", the footer "Explore", "On the menu" and "Legal".
8. **Delete what is left of the examples.** Look at the list first, then move it to the trash:

   ```sh
   wp post list --post_type=page,post,uwp_dish --post_status=any --meta_key=_uwp_kerbit_sample
   wp eval 'array_map( "wp_trash_post", get_posts( array( "post_type" => array( "page", "post", "uwp_dish" ), "post_status" => "any", "meta_key" => "_uwp_kerbit_sample", "numberposts" => -1, "fields" => "ids" ) ) );'
   ```

   A page you have changed is not in the list, because the mark leaves with the first change. Delete example photos in the media library when no page shows them any more.

An assistant that is connected to your website can do steps 1, 4, 5 and 7. A request that works:

> Turn this website into the one of Trattoria Lindner, a small Italian restaurant in Graz with thirty seats. Read uwp-kerbit/get-site-plan and easy-fields/get-guide first. Then change the venue details, the texts of every page, the dishes and the menus. Ask me for facts you do not have, such as prices, allergens, names and phone numbers, and do not invent any. At the end tell me which example photos I still have to replace.

## Where things are

| Folder | What is in it |
| --- | --- |
| `theme.json` | every color, size, font and duration |
| `blocks/` | one folder per block: `block.php` has the fields, `render.php` the output, `style.css` the finished CSS, `view.js` the script |
| `inc/` | content types, fields, opening hours, menu, bindings and the helpers the blocks share |
| `src/scss/` | the styles you edit for the theme, and the parts that several blocks share |
| `blocks/*/style.scss` | the styles you edit for one block |
| `templates/`, `parts/` | page layouts, header, footer and the menu on small screens |
| `patterns/` | every section, whole pages, and other headers and footers |
| `styles/` | the color variations Hearth, Linen and Olive |
| `demo/`, `tests/` | the example content and the checks, not part of the ZIP |

Templates and parts are HTML, because WordPress reads them only like this for the Site Editor. Texts are in `patterns/`, output and logic in `blocks/`, and both are PHP.

## How you edit the blocks

| Blocks | Where | Why |
| --- | --- | --- |
| Courses, Opening hours, Quote, Contact, Credit, Quick bar, Reservation button | in the sidebar (`sidebar`) | They have up to four fields. |
| Hero, Picture and text, Menu, House dishes, Team, Visit us, Call to action, Features with icons, Questions and answers | in a window (`panel`) | They have pictures, links or tabs, and there they get the room for it. |
| Fields of a dish | in the sidebar, panel **On the menu** | Price, description and availability come first. Diet and allergens open below them. |
| Status, Notice, Social, Dish details | nothing to edit | They show Venue details or the dish itself. |
| Accordion of WordPress | in the sidebar | An example of how to extend a block of WordPress: one switch of ours says whether it holds questions and answers. |

Header and footer are template parts in the Site Editor. The footer uses core paragraphs that are bound to Venue details. You can bind your own paragraph to `uwp-kerbit/venue` with the key `phone`, `email`, `map`, `address` or `today`.

## Good to know

- Without Easy Fields the website keeps showing all content. You need the plugin to edit it.
- The opening status follows the time zone under Settings, General. The browser moves it on, and the marked day too, so a cached page stays right.
- The filter of the menu works without JavaScript as a normal link.
- The search leaves out the pages of the menu **Legal**. They stand in every footer.
- Movement stops for visitors who ask their system for less motion.

## Search engines and AI

Every page brings a description, a preview for social networks and structured data in one block of JSON-LD. It says what the page shows: the restaurant with address and opening hours, the menu with prices and diets, the team, posts, breadcrumbs, photos with their credit, the block Questions and answers, and an accordion of WordPress only when you switch on "Questions and answers". All values come from the fields you already filled in. The description is the excerpt of a page or post, else the text of the hero.

- A dish without a text of its own is only on the menu. Its page stays out of the sitemap and tells search engines not to list it. Write a text about the dish, and it is found.
- Phone and email stay out of it, because programs that collect addresses could read them there.
- Prices need a clear currency. The theme knows € and £. For other countries write the code into **Venue details, Prices**, such as USD.
- With Yoast SEO, Rank Math, All in One SEO, The SEO Framework or SEOPress the theme prints nothing of this.

Two filters change it:

```php
// Something else already prints it.
add_filter( 'uwp_kerbit_prints_seo', '__return_false' );

// Add a fact that only your website knows.
add_filter(
	'uwp_kerbit_schema',
	function ( array $graph ) {
		foreach ( $graph as $index => $entry ) {
			if ( 'Restaurant' === $entry['@type'] ) {
				$graph[ $index ]['servesCuisine'] = 'Austrian';
			}
		}
		return $graph;
	}
);
```

## Photo credit and AI

Open a picture in the media library and fill in "Photo credit" or "AI". The picture then shows a small sign that opens the name, and the official AI sign of the EU stands on it all the time. A picture as small as a thumbnail shows only the AI sign. A file that already says in its IPTC data that AI made it is marked when you upload it. Smaller copies lose this note, so check the field for pictures from elsewhere.

In your own block, `uwp_kerbit_credit( $image_id )` prints both. Put it beside a link, never inside.

## Icons

To add an icon, put an SVG file into `assets/icons`, and it is there as `uwp-kerbit/name`, with and without [Easy SVG Pro](https://support.unleash-wp.com/en/api/easy-svg-pro/tutorials/ship-icons-from-a-theme-or-plugin). The file name may have small letters, numbers, `-` and `_`, and a nicer label can go into `manifest.json` beside it. A folder with SVG files in `assets/icons` becomes a set of its own in the picker, like `ai-labels`. Those are the AI signs of the EU, dark and light. Their form and colors stay as they are, and screen readers hear their words.

With Easy SVG Pro the icon field of a block opens a picker, without it you get a list. The picker needs two features of the plugin. Switch them on under **Easy SVG, Settings, Features**, or for good in `wp-content/easy-svg-pro.json`:

```json
{ "features": { "sets": true, "icon_field_blocks": true, "cli": true } }
```

The theme never changes the settings of a plugin.

## Add your own block

Make the folder `blocks/note` with two files. Easy Fields finds it by itself.

`block.php`

```php
<?php
defined( 'ABSPATH' ) || exit;

return array(
	'name'        => 'uwp-kerbit/note',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Note', 'kerbit-dev' ),
	'description' => __( 'One short note.', 'kerbit-dev' ),
	'category'    => 'unleashwp',
	'icon'        => 'edit',
	'edit_mode'   => 'sidebar',
	'easy_fields' => array(
		'text' => array( 'type' => 'textarea', 'label' => __( 'Text', 'kerbit-dev' ), 'rows' => 3 ),
	),
	'style'       => 'file:./style.css',
);
```

`render.php`

```php
<?php
defined( 'ABSPATH' ) || exit;
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'wp-block-uwp-kerbit-note__text' ); ?>
</div>
```

Put the styles in `blocks/note/style.scss` and run the build, which makes `style.css`. A block without styles of its own needs no line `style`.

## Build and check

```sh
npm install
npm run build    # SCSS to CSS, then a small file beside every style and script
npm run watch    # SCSS to CSS while you work, see SCRIPT_DEBUG below
npm run lint     # styles, scripts and PHP, set PHPCS when phpcs is not in your PATH
npm run zip      # ../kerbit-dev.zip from the last commit
tests/check.sh <WordPress root> <site address>
tests/multisite.sh <WordPress root> <easy-fields.zip> <MySQL socket> <work folder>
```

`tests/check.sh` writes test content, so use a copy of your website and never the real one.

The ZIP has everything to change and build the theme. Only `tests/` and `demo/` are missing in it, they are in the repository, and `npm run zip` needs one of Git. The finished files are in both, so the theme also runs without a build. Visitors get the small ones, such as `style.min.css`. With `define( 'SCRIPT_DEBUG', true );` in `wp-config.php` you get the readable ones.

## Page cache

Every page can come from a page cache. It has no values of a visitor in it, and the browser itself works out whether you are open and which day is today. The theme has no page cache of its own, your host or a plugin does that better.

The address of every style and script ends in a version made from its content, such as `?ver=6f7ecde914b1`. The browser may keep them for a year:

```apache
<If "%{QUERY_STRING} =~ /(^|&)ver=/">
	Header set Cache-Control "public, max-age=31536000, immutable"
</If>
```

## Common mistakes

- **A change in SCSS does not show.** `npm run watch` builds the readable files. Visitors get the small ones, so run `npm run build`, or set `SCRIPT_DEBUG` while you work.
- **A new block does not appear.** Its folder needs both `block.php` and `render.php`, and the name in `block.php` has to be new.
- **A new pattern does not appear.** WordPress remembers the list of patterns. Run `wp eval 'wp_get_theme()->delete_pattern_cache();'` once.
- **A menu does not show.** The theme finds menus by their name, see "Make it your own website".
- **A change in `templates/` or `parts/` does not show.** What was saved in the Site Editor wins over the file.

## Several websites

One website needs no child theme. If you build several on the same base, keep this theme as it is and put what differs into a child theme for each of them. It can replace templates, parts, all values of `theme.json` and the output of a block with its own `blocks/<name>/render.php`.

## License

- Your own website, private or for your own company: free.
- Websites for clients, a product or SaaS: Enterprise License, business@unleash-wp.com.

The UnleashWP Starter Theme License in `LICENSE.md` has the full text. It also covers the development setup and the instructions for AI assistants, and it says what you may not publish.

The PHP code that runs inside WordPress may also be used on its own under the GNU General Public License, version 2 or later, see `licenses/GPL-2.0.txt`. Page layouts, texts, demo content, scripts and tests are not part of that. Other people's work keeps its own license and is listed in `THIRD-PARTY.md`, the example photos in `demo/PHOTOS.md`.

UnleashWP® is a registered trademark in Germany.
