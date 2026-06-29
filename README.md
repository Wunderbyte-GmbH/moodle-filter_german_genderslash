# Gender-fair spelling (slash) — filter_german_genderslash

A Moodle text filter that renders German gender-fair notations with a **slash** when
content is displayed. It rewrites the colon, Gendersternchen, Gender-Gap underscore and
Binnen-I spellings on output, without changing the stored content.

| Input | Output |
|-------|--------|
| `Nutzer:innen` | `Nutzer/innen` |
| `Nutzer*innen` | `Nutzer/innen` |
| `Nutzer_innen` | `Nutzer/innen` |
| `NutzerInnen` | `Nutzer/innen` |
| `Nutzer:in` / `NutzerIn` | `Nutzer/in` |
| `ein:e` / `kein:e` | `ein/e` / `kein/e` |
| `der:die` | `der/die` |
| `welche:r` / `zugewiesene:r` | `welche/r` / `zugewiesene/r` |
| `ihm:ihr` | `ihm/ihr` |
| `jede:n` / `jede_n` | `jede/n` |

## Requirements

Moodle 4.5 or later (tested on Moodle 4.5 and 5.x).

## Installation

1. Place the plugin in `filter/german_genderslash` of your Moodle installation,
   or install the ZIP via *Site administration → Plugins → Install plugins*.
2. Open *Site administration → Notifications* to finish the installation.

## Activation

Enable and order the filter under
*Site administration → Plugins → Filters → Manage filters*
(entry **"Geschlechtergerechte Schreibweise (Schrägstrich)"**). It can be enabled
site-wide or restricted to specific contexts, like any other text filter.

## How it works

- Only **visible text** is transformed. HTML tags and attributes (e.g. link targets) and
  the contents of `code`, `pre`, `script`, `style`, `textarea`, `kbd` and `samp` are left
  untouched.
- **Idempotent:** text that already uses a slash is not changed.
- The rule set is identical to the *mod_booking* `de_gs` ("Deutsch mit Genderslash")
  language variant.

## Scope and caveats

The filter is applied to content regardless of the interface language. Because the rules
are German-specific, in rare cases a non-German token that resembles a gender form could be
matched in prose — e.g. `opt_in` → `opt/in` or `LinkedIn` → `Linked/in`. Markup and code
regions are already excluded, so in practice this is very unlikely.

## Bug reports and feedback

Please use the [GitHub issue tracker](https://github.com/Wunderbyte-GmbH/moodle-filter_german_genderslash/issues).

## License

© Wunderbyte GmbH — https://www.wunderbyte.at

Licensed under the [GNU General Public License v3 or later](LICENSE).
