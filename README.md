# Kerbit | AI Agent Friendly WordPress Starter Theme

**Kerbit is a WordPress starter theme that AI agents understand, built with [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields) and [Easy SVG Pro](https://www.unleash-wp.com/en/plugins/easy-svg-pro/).** Tell your agent about your company, and it turns the theme into your own website.

| Built with | Why it helps you and your agent |
| --- | --- |
| `AGENTS.md` | Your agent knows the rules, the folders and the next step before it writes the first line |
| Easy Fields | Your agent builds real blocks in PHP, and you edit every text and picture yourself without code |
| Easy SVG Pro | You choose icons in a picker, and your agent adds new ones as simple SVG files. The theme also runs without it |

You also get finished blocks, a full example website, an elegant dark design and a professional development setup. Made by [UnleashWP](https://www.unleash-wp.com).

![The start page of the example website, with a steak over an oak fire](screenshot.png)

## Who may use it

| What you build | Free | Needs Enterprise License |
| --- | :---: | :---: |
| Your own private website | ✅ | ❌ |
| The website or shop of your own company | ✅ | ❌ |
| A free project for the community that stays free | ✅ | ❌ |
| Websites for clients | ❌ | ✅ |
| A theme, template or other product you sell | ❌ | ✅ |
| SaaS, website builder or hosting offer | ❌ | ✅ |

For an Enterprise License write to **business@unleash-wp.com**.

## What you get

| | Included |
| --- | :---: |
| Instructions that guide your AI assistant (`AGENTS.md`) | ✅ |
| Block theme with templates, header and footer | ✅ |
| Ready-made blocks and patterns, editable without code | ✅ |
| Menu with prices, allergens and a filter | ✅ |
| Opening hours that know whether you are open now | ✅ |
| Example website to start from | ✅ |
| Structured data for search engines | ✅ |
| Development setup with SCSS, checks and ZIP build | ✅ |
| Automatic updates | ❌ |

There are no automatic updates on purpose, because this is your theme now and nothing should overwrite your work. The restaurant you see is only sample content, the theme fits every kind of business. The light sister theme is [Shaderbit](https://github.com/unleash-wp/shaderbit-dev).

## Plugins

| Plugin | Needed | What it does here |
| --- | :---: | --- |
| [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields) | ✅ | Gives every block its fields in the editor. Free |
| [Easy SVG](https://wordpress.org/plugins/easy-svg/) | optional | Safe SVG uploads and your own icon library. Free |
| [Easy SVG Pro](https://www.unleash-wp.com/en/plugins/easy-svg-pro/) | optional | Icon sets and an icon picker in the fields of the blocks. Paid |

You also need a current version of WordPress and PHP. Node.js is only needed when you change the SCSS.

The blocks of Kerbit are part of the theme, so there is only one ZIP to upload.

## Start

| Step | What to do |
| --- | --- |
| 1. Install | Upload `kerbit-dev.zip` under Appearance, Themes, Add Theme. It is in the [releases](https://github.com/unleash-wp/kerbit-dev/releases) |
| 2. Activate | First Easy Fields, then the theme |
| 3. Fill in | "Venue details" and your "Dishes" in the admin menu |
| 4. Build | Create a page and choose one of the Kerbit pages from the patterns |

You prefer Git, or want the example website? See [GUIDE.md](GUIDE.md#install-with-git).

## Build it with your AI assistant

Open the folder of the theme in your assistant and tell it what you need. `AGENTS.md` shows it where everything is.

| Step | What to do |
| --- | --- |
| 1. Add the skills | `/plugin install easy-fields --marketplace unleash-wp/easy-fields-skills` in Claude Code, or [another assistant](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start#install-and-update-the-skills) |
| 2. Say what you want | "Turn this theme into the website of my company. Ask me for facts you do not have." |
| 3. Check the result | Replace every sample photo, name and address before your website goes live |

A longer example and all steps are in [GUIDE.md](GUIDE.md#make-it-your-own-website).

## Where things are

| Folder | Content |
| --- | --- |
| `theme.json` | Every color, size, font and duration |
| `templates/`, `parts/`, `patterns/` | Page layouts, header, footer and sections |
| `blocks/` | One folder for each block |
| `src/scss/` | Styles of the theme and what several blocks share |
| `demo/`, `tests/` | Example website and checks, only in the repository |

## Commands

| Command | What it does |
| --- | --- |
| `npm install` | Sets up the tools, once |
| `npm run watch` | Builds the CSS while you work |
| `npm run build` | Builds the final files, run it before a commit |
| `npm run lint` | Checks styles, scripts and PHP |
| `npm run zip` | Makes the ZIP file from the last commit |

## Learn more

| You want to | Read |
| --- | --- |
| Turn it into your own website | [Make it your own website](GUIDE.md#make-it-your-own-website) |
| Add a block | [Add your own block](GUIDE.md#add-your-own-block) |
| See where each block is edited | [How you edit the blocks](GUIDE.md#how-you-edit-the-blocks) |
| Add icons | [Icons](GUIDE.md#icons) |
| Set up search engines | [Search engines and AI](GUIDE.md#search-engines-and-ai) |
| Solve a problem | [Common mistakes](GUIDE.md#common-mistakes) |
| Learn how Easy Fields works | [Documentation](https://support.unleash-wp.com/en/guides/easy-fields/introduction) |

## License

- Your own website, private or for your own company: free.
- Free projects for the community: free.
- Websites for clients, a paid product or SaaS: Enterprise License, business@unleash-wp.com.

The UnleashWP Starter Theme License in [LICENSE.md](LICENSE.md) has the full text. It also covers the development setup and the instructions for AI assistants, and it says what you may not publish.

The PHP code that runs inside WordPress may also be used on its own under the GNU General Public License, version 2 or later, see [licenses/GPL-2.0.txt](licenses/GPL-2.0.txt). Page layouts, texts, demo content, scripts and tests are not part of that. Other people's work keeps its own license and is listed in [THIRD-PARTY.md](THIRD-PARTY.md), the example photos in `demo/PHOTOS.md`.

UnleashWP® is a registered trademark in Germany.
