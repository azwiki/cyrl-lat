# Cyrl-Lat Slugs

WordPress generates a post or page URL slug from its title. With a Cyrillic title, the slug can contain Cyrillic characters that appear as long strings of percent codes when the link is copied.

Cyrl-Lat Slugs automatically transliterates Cyrillic and folds Latin diacritics to produce readable ASCII slugs. The displayed title keeps its original spelling, and you can still edit the slug in WordPress. The plugin supports Belarusian Cyrillic, Belarusian Latin (`be-Latn`), Ukrainian Cyrillic, Polish, and Russian Cyrillic. It runs as a single PHP file with no settings page or external service.

| Input | Title | Generated slug |
| --- | --- | --- |
| Belarusian Cyrillic | Новыя падзеі ў Мінску | `novyja-padzei-w-minsku` |
| Belarusian Latin | Ščučyn i ŭsiodniašniaje žyćcio | `shchuchyn-i-wsiodniashniaje-zhyccio` |
| Ukrainian | Київ, Україна | `kyiv-ukraina` |
| Polish | Łódź nad Wisłą | `lodz-nad-wisla` |
| Russian | Ёлка и щука | `jolka-i-shchuka` |

## How it works

- Belarusian and Russian Cyrillic share a Belarusian-oriented mapping. For example, `г → h`, `ў → w`, and `і → i`.
- Ukrainian uses its own mapping, including `и → y`, `ґ → g`, and position-dependent forms such as `Ї → yi` at the start of a word. A title containing `є`, `ї`, or `ґ` selects Ukrainian automatically. A Ukrainian WordPress locale also selects Ukrainian for titles written entirely with shared Cyrillic letters. On a multilingual site with a different locale, a title such as «Львів» may need a manual slug like `lviv`.
- Polish uses WordPress's built-in accent folding, such as `ł → l` and `ż → z`. Belarusian Latin also folds to ASCII, with `č → ch`, `š → sh`, `ž → zh`, and `ŭ → w` to match the corresponding Cyrillic slugs.

The plugin transliterates slugs during WordPress sanitization, including slugs for posts, pages, categories, and tags. WordPress handles slug formatting and uniqueness. Displayed titles keep their original spelling, and installation does not migrate existing URLs.

## Installation

1. If you're switching from Cyrlitera or another slug transliteration plugin, deactivate it first.
2. Upload [cyrl-lat.zip](https://github.com/azwiki/cyrl-lat/releases/latest/download/cyrl-lat.zip) through **Plugins → Add New Plugin → Upload Plugin**. For manual installation, copy the [cyrl-lat](cyrl-lat/) folder into `wp-content/plugins/`.
3. Activate **Cyrl-Lat Slugs** on the **Plugins** screen.

## Set a custom slug

WordPress generates a slug when you save a new post or page. To set your own, use the URL field in the block editor or click **Edit** next to the permalink in the Classic Editor. For example, enter `minsk-news` for «Новыя падзеі ў Мінску».

## License

GPL-2.0-or-later
