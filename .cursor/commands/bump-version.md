---
name: bump-version
description: Bump the plugin version across all files using semver rules, and log the change in readme.txt
---

Bump the PhotoShelter Importer plugin version consistently across every file that declares it, following [Semantic Versioning](https://semver.org/) (`MAJOR.MINOR.PATCH`).

Arguments: `$ARGUMENTS`

- If the arguments contain an explicit version (e.g. `1.5.0`), use it verbatim.
- Otherwise, if the arguments name a bump type (`major`, `minor`, `patch`), apply that bump to the current version.
- Otherwise, infer the bump type from the described change using these rules:
  - **patch** — bug fixes, "Tested up to" WordPress compatibility updates, copy/doc tweaks, no behavior or API changes.
  - **minor** — new backward-compatible features or enhancements.
  - **major** — breaking changes (removed/renamed settings, changed public hooks, dropped support for a WP/PHP version, etc.).
- If the request includes a WordPress version to test against (e.g. "tested with WordPress 7.0.2"), treat that as a **patch** bump unless other, larger changes are also being released alongside it.

## Steps

1. Read the current version from the `Version:` header in `photoshelter-importer.php` — this is the source of truth.
2. Compute the new version per the rules above.
3. Update the version in every one of these locations, keeping them all identical:
   - `photoshelter-importer.php` — the `Version:` line in the plugin header docblock, and the `PHOTOSHELTER_IMPORTER_VERSION` constant.
   - `package.json` — the `version` field.
   - `composer.json` — the `version` field.
   - `readme.txt` — both the `Stable tag:` and `Version:` header fields.
4. If a WordPress version was mentioned, also update `Tested up to:` in `readme.txt` to that version, and update `.wp-env.json`'s `core` field (`WordPress/WordPress#<version>`) if it doesn't already match.
5. Add a new entry at the top of the `== Changelog ==` section in `readme.txt`, above the previous version's entry, formatted like the existing entries:

   ```
   = <new version> =
   * <one bullet per change, in plain user-facing language>
   ```

   For a compatibility-only bump, a single bullet like `* Tested with WordPress <version>.` is sufficient (see the `1.4.1`, `1.4.0`, `1.3.0`, etc. entries for the established style).
6. Do not add an `== Upgrade Notice ==` entry unless the change requires manual action from site owners upgrading.
7. Report the old version, the new version, the bump type used (and why), and the list of files changed.

Do not run the asset build or create a zip — version files are already included in the packaged zip via `config/zip/include.lst`, so the next `pnpm run zip` will pick up these changes automatically.
