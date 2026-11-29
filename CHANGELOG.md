# Changelog

## [Unreleased] — from d0dd447 to a8e62ca (2026-11-29)

### Added
- The glossary page now ships its own JavaScript and CSS. Letters in the A–Z index act as filters: clicking a letter shows only that section, and clicking it again shows everything. The current letter is highlighted, and the index is styled as round buttons.
- When a term link is opened (`showterm`), the page scrolls smoothly to the term and highlights it. A page can hook into this with `window.glossaryPageAnchorCallback`.
- Annotation now receives the full page object rather than just its ID. A page can offer `getAlternativeGlossaryPage()` so that term links point to a different glossary page. `Term::getLink()` accepts an optional glossary page, and `ReplacerBuilder` has a new `addPage()` method.
- A reusable `GlossaryPageInner.ss` template holds the glossary listing, so projects can include it in their own layouts.
- A new `move-glossary-tables` build task copies the glossary page tables from the old namespaced names (`Sunnysideup_Glossary_PageTypes_GlossaryPage*`) to the new `GlossaryPage*` names.

### Changed
- A term's short explanation is now `Text` instead of `Varchar(255)`, so longer explanations fit.
- On the glossary page in the CMS, the terms link/message moved to its own "Terms" tab. The "no annotation on this page" option is hidden and always forced on for glossary pages.
- `GlossaryPage` now has an explicit table name (`GlossaryPage`).
- `GlossaryPage::canCreate()` now only blocks creation when a page of exactly this class already exists, so subclasses can still be created.
- `Term::link_glossary_terms()` now takes a `SiteTree` page instead of an integer page ID. `isAnnotationEnabled()` is now public.
- Internal type hints and imports were tidied in the replacer classes.

### Fixed
- Term escaping in the replacer now also escapes the `/` regex delimiter, so terms containing a slash no longer break matching.
- The scroll to a term no longer overshoots the target, and it now lands on the exact letter section.

### Removed
- The inline scroll-to-term script that the glossary controller generated. It is replaced by the shared `app.js`.

### Dependencies
- No package changes. `composer.json` was only reformatted (indentation), and the requirements are unchanged.

### ⚠️ Review carefully
- **Database changes:** the `GlossaryPage` table name changes, and a term's `ExplanationShort` column changes type from `Varchar(255)` to `Text`. After deploying, run `dev/build`. Then run the `move-glossary-tables` task, or existing glossary pages may appear missing. The task runs raw SQL (`CREATE TABLE ... LIKE`, `INSERT ... SELECT *`) and is MySQL-specific. It copies rows and does not delete the old tables.
- **Changed public API:** `Term::link_glossary_terms()` has a new signature (a page object instead of an int ID), and `Replacer`'s constructor and `getLink()` have new optional parameters. Custom code calling these needs updating.
- **Glossary pages:** saving a glossary page now always sets `NoAnnotationOnThisPage` to true.
- **Frontend:** the glossary controller loads new JS and CSS from `client/dist`. Run `vendor-expose` so they are published. The controller also imports `PharIo\Manifest\Requirement`, which looks unintended and is a dev-only class.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
