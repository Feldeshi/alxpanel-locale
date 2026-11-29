# Contributing a translation

Thank you for helping translate alxpanel. This repository holds the panel's
language packs; each pack is one JSON file in `locales/`.

## Licence

Everything here is under the MIT licence in [`LICENSE`](LICENSE). By opening
a pull request you agree that your contribution is released under it.

## How to add or update a language

1. Fork the repository and create `locales/<code>.json` (see
   [File names](#file-names)), or edit the file that is already there.
2. The file is one flat JSON object: each key is an English string copied
   exactly from `en.json`, each value is your translation.

   ```json
   {
       "Save": "Сохранить",
       "Delete :name?": "Удалить :name?"
   }
   ```

3. Translate as many strings as you like. Leave out the ones you do not
   translate; do not copy them in English. A missing string simply shows in
   English.
4. Open a pull request. The `validate` check runs on it and tells you which
   strings it rejected and why.

A pull request changes only files in `locales/`. `en.json`, `validate.php`,
`check.sh` and `.github/` are maintained by the project; pull requests that
touch them are not merged.

To try the check before you push, run `bash check.sh` from the repository's
top folder (it needs bash and PHP 8.1 or newer with mbstring). No output and exit code 0 means
every string passed.

`en.json` changes as the panel changes. When the check says a key is
`unknown`, the English text was reworded or removed: drop that entry, and
translate the new text if there is one.

## File names

A file name is a locale code followed by `.json`: a language code, then
optionally a script and a region, joined by `_`. For example `de.json`,
`pt_BR.json`, `sr_Cyrl.json`.

- Regional English such as `en_GB.json` is welcome.
- `en.json` in `locales/` is refused: English is the source language.
- Right-to-left languages (Arabic, Hebrew, Persian, Urdu and others) are
  refused for now, because the panel's layout does not support them yet.

## What `en.json` tells you

`en.json` maps each English key to a few facts about it:

```json
"Every :count minute|Every :count minutes": {"panels": ["admin", "customer"], "plural": true},
"validation.required": {"panels": ["admin", "customer"], "plural": false, "source": "The :attribute field is required."}
```

- `panels`: where the string appears, the administrator panel (`admin`), the
  customer panel (`customer`) or both. Useful context, and a way to start
  with the part of the panel you care about.
- `plural`: `true` means the string has singular and plural forms separated
  by `|`; your translation must split it the way your language needs (see
  [Plurals](#plurals)).
- `source`: present on the `validation.*` keys, whose key is a name rather
  than text. Translate the `source` text and use the key as it is:

  ```json
  "validation.required": "Поле :attribute обязательно."
  ```

## Rules the check enforces

A string that breaks a rule is rejected and shows in English in the panel;
the rest of your file still works.

- **Placeholders.** Words starting with a colon (`:name`, `:count`,
  `:attribute`) are replaced by the panel. Copy every one exactly, no more and
  no fewer; you may move them within the sentence. Case matters:
  `:Attribute` and `:ATTRIBUTE` are different placeholders from `:attribute`.
- **No colon glued to a word.** Text like `x:input` is read as a placeholder,
  so it is rejected unless the English has it too. Put a space after a colon.
- **Plurals.** For keys with `"plural": true`, separate the forms with `|`.
  None of the forms may be empty.
- **No markup.** No `<` or `>`, and no character references such as `&amp;`
  or `&#46;` that the English does not have. Write the character itself.
  An `&` directly followed by a letter or `#` counts as a reference even
  without `;` (`R&D`, `AT&T`), so it is rejected unless the English has the
  same text; write `&` followed by a space, or avoid it.
- **No invisible or unusual characters.** Soft hyphens, zero-width spaces,
  direction marks and other invisible control characters are rejected, as
  are spaces other than the normal space, the no-break space and the narrow
  no-break space, and the three subdivision flag emoji (England, Scotland,
  Wales). The zero-width joiner and non-joiner (U+200D, U+200C) are allowed,
  since some scripts need them. A line break (`\n`) is allowed; a carriage
  return (`\r`) or a tab is not.
- **No new links.** A URL or web address the English does not contain, or a
  Markdown link (`[text](...)`), is rejected.
- **Length.** A translation may not be far longer than its English (more than
  four times the English plus 200 characters).
- **The file as a whole** must be a valid flat JSON object of strings, with
  no key twice, and under 1 MiB; otherwise the whole file is rejected.

## Plurals

The panel uses Laravel, which picks a plural form by your language's own
rules. A plural value therefore has as many `|`-separated forms as your
language needs, whatever the English has. English has two; Russian,
Ukrainian and similar languages have three (one, few, many):

```json
":count site|:count sites": ":count сайт|:count сайта|:count сайтов"
```

Only the keys marked `"plural": true` in `en.json` are chosen by number;
split those. Do not add `|` to other keys.

## Things to know

The panel is translated string by string, so some strings need care.

**Same English, different roles.**

- Keys that differ only in case are used in different places and may need
  different translations: `active` and `Active`, `failed` and `Failed`,
  `content` and `Content`, `www alias` and `Www alias`. Check `panels` and
  the context in the panel itself.
- Some English words have two meanings and one key serves both: `Files` (a
  row in disk usage and the file manager), `new`/`New`, `Disabled`, `Action`,
  `Unknown`, `Changed`, `Allow`. Choose a translation that reads well in both.

**Phrases inside phrases.** Some strings take another translated phrase or
label through a placeholder, for example `:time` in the cron schedule
sentences (`At :time every day in :month`), `:link` in `… See the :link.`,
`:files` in `… or in :files.`, the malware scanner's last-scan line, and
`:feature` in `Enable :feature` and `:feature max age`. A malware finding's
status is also shown in place of a status word, as `open · dismissed by
customer`, so translate it like the other status words. Translate the outer
string so that it still reads well whatever goes into the placeholder; this
often means a construction such as "Feature: …" rather than relying on
grammatical case. A few status lines are also built by joining separate
strings with ` · ` or putting one in brackets (system updates, version lines,
backup destinations and a backup's last run); translate each part so it
stands on its own.

**Counts.**

- Some plural keys have a single English form, or the same text twice,
  because English does not change there: `:count critical`, `:count
  queued|:count queued`, `:count cores|:count cores`. They are still chosen
  by number, so give them as many forms as your language needs.
- Some strings carry two numbers in one key, such as `Every :minutes minutes
  of every :hours hours` or `:count security update (:important
  important)|…`. The first is not a plural key, and in the second only
  `:count` picks the form, so word the other numbers to fit any value (for
  example "important: :important").
- Some usage keys pick the plural form by `:limit`, not `:count`, for
  example `:count of :limit process used.|:count of :limit processes used.`:
  the form must agree with the limit, whatever `:count` is.
- A few durations are plain keys (`1 hour`, `30 days`), not plurals.
- A count can be a fraction (CPU cores, such as 1.5).

**Not language.** Some keys contain words that are names, not language;
keep them as they are: `phpinfo()` in `View phpinfo()`, the file types
`.sql` and `.sql.gz`, the PHP-FPM modes `ondemand` and `dynamic`, and the
`queue:` prefix of a task error. In `Use HH:MM, 24-hour (e.g. :example).`,
the check treats `:MM` as a placeholder, so keep the Latin `:MM` unchanged
(you may translate `HH`).

**Dates.** Weekday and month names come from the panel's date library in the
nominative case, not from your file. Phrase sentences such as `At :time on
day :day of :month` so that the nominative form fits (for example "…, :month,
day :day").

**Text that stays English.** Some text is not in `en.json` and shows in
English in every language: the panel's error pages (403, 404, 500 and
similar), the maintenance page shown while the panel upgrades, the short
uptime on the dashboard (`12d 5h`), status codes shown as they are stored
(account, site and task status words in the administrator tables, Cloudflare
zone status, the update channel), error text from the server agent and from
Cloudflare, the PHP information page, and the plan name `Unlimited`.

## Review

1. The `validate` check must be green.
2. A maintainer reviews and merges the pull request.
3. The panel project then pins a commit of this repository and builds the
   language packs from it.

Nothing you contribute reaches a server before both a merge here and that
pin. Packs are published to the test channel first, then to stable.
