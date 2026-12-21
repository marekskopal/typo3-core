# Changelog

All notable changes to `ms_core` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [14.2.2] - 2026-12-21

### Fixed

- The extension manager's *Composer Support of Extensions* no longer reports "Extension Title missing". TYPO3 checks that the `composer.json` description is exactly "<ext_emconf title> - <ext_emconf description>"; 14.1.4 changed only the `composer.json` side, so the `ext_emconf.php` description ("Core settings extension.") still differed. It now reads "Core plugin for Marek Skopal's TYPO3 CMS webs".

## [14.2.1] - 2026-12-21

### Changed

- `marekskopal/typo3-gallery` is no longer required, only suggested, and ms_core no longer includes its lightbox script and CSS. The content templates keep the lightbox markup; a site that wants the lightbox requires the gallery and adds its site set `marekskopal/typo3-gallery-news`, which loads the script on every page. Without it, zoomable images open the image itself.

## [14.2.0] - 2026-12-21

### Changed

- Zoomable content images open in the dependency-free lightbox of `marekskopal/typo3-gallery` (EXT:ms_gallery), which is now required. Galleries of a content element and its text are grouped per element (`data-ms-lightbox`); a single zoomable image outside a gallery is grouped by its content element. The image description becomes the lightbox caption.

### Removed

- The bundled jQuery 4.0.0, lightGallery 1.10.0 and `ms-gallery.js`, and their global includes (`page.includeJSFooterlibs.jquery`, `.lightGallery`, `page.includeJSFooter.msGallery`, `page.includeCSS.lightGallery`). Sites that used jQuery in their own scripts must include it themselves. The classes `lightgallery`, `lightgallery-content`, `lightgallery-link` and `lightgallery-text` are gone from the content templates; the gallery wrapper is now `gallery-content`.

## [14.1.4] - 2026-12-13

### Security

- Raised the minimum TYPO3 requirement to `^14.3.12` (`typo3/cms-core`, `cms-backend`, `cms-fluid-styled-content`, `cms-rte-ckeditor`). Earlier 14.3 releases are affected by published TYPO3 security advisories.

### Added

- TYPO3 v14 extension metadata in `composer.json`: `extra.typo3/cms.version` and `extra.typo3/cms.Package.providesPackages`. TYPO3 v14 needs these in place of the deprecated `ext_emconf.php`.

### Changed

- The `composer.json` description now starts with the extension title ("Marek Skopal Core - …"), which TYPO3 v14 uses as the extension title. The `ext_emconf.php` title is now "Marek Skopal Core".
- The CI workflow now runs a PHPStan matrix, a Composer dependency audit, PHPCS and PHPUnit. `phpstan/phpstan` is bumped to `^2.4`.

## [14.1.3] - 2026-06-14

### Changed

- Requires TYPO3 v14.3 (`^14.3` in `composer.json`, `14.3.0` in `ext_emconf.php`).
- The `applicationContext` page template variable is now resolved the same way as in TYPO3 core (`data = applicationcontext`). It falls back to `Production` when `TYPO3_CONTEXT` is not set.

### Removed

- TypoScript options that no longer do anything in TYPO3 v14: `config.noScaleUp`, `page.5 < styles.content.editPanelPage`, TMENU `noBlur`, `lib.stdheader`, `config.admPanel`, and the legacy `L` language parameter (`config.linkVars = L` and `addQueryString.exclude = L`). Site routing now handles the language.

## [14.1.2] - 2026-06-01

### Fixed

- `FlexImageViewHelper` accepts the `row` argument again (it was removed in 14.1.0), so templates that still pass `row` render again.

### Changed

- Composer homepage links now point to `marekskopal.com`.
- Added `.gitattributes`, which keeps development files (`.github`, `CLAUDE.md`, `phpstan.neon`) out of the distributed package, and a PHPStan CI workflow.

## [14.1.1] - 2026-04-09

### Fixed

- `NewsController` resolves `Context` and `ErrorController` at runtime again. This reverts the constructor injection added in 14.1.0.

## [14.1.0] - 2026-04-07

### Added

- Code block button (CKEditor 5 `codeBlock` plugin) in the `ms_core` RTE preset.
- TypoScript constants `page.theme.navigationstyle`, `page.theme.copyright.enable` and `page.theme.copyright.text`. The page template already used them, but they were never defined, so they always came out empty.
- TypoScript constants `page.logo.height` and `page.logo.width`. The logo constant `page.logo.path` is renamed to `page.logo.file`, the name `setup.typoscript` actually reads.

### Changed

- Page TSconfig now sets `RTE.default.preset = ms_core` directly.
- `LanguageMenuProcessor` reads the request from `$cObj->getRequest()` instead of `$GLOBALS['TYPO3_REQUEST']`.
- `NewsController` uses constructor injection for `Context` and `ErrorController` (reverted in 14.1.1).
- `ext_emconf.php` constraints are aligned with `composer.json` (TYPO3 14.1).
- The `Gallery.html` media partial is simplified: the Bootstrap 3 `visible-*` placeholder divs are gone and the identical column cases are merged.

### Fixed

- Accordion, Tabs4, Tabs6 and TabsSimple templates use Bootstrap 5 data attributes (`data-bs-toggle`, `data-bs-target`, `data-bs-parent`), so they work with the bundled Bootstrap 5.3. Accordion buttons now set `aria-expanded` from their actual state.
- Fatal error when RTE content contains images: `lib.parseFunc` and `lib.parseFunc_RTE` no longer reference the removed `ImageRenderingController`.
- `FlexImageViewHelper` returns an empty string for images with zero height instead of dividing by zero.
- Invalid trailing comma in the `tt_content` definition in `ext_tables.sql`.

### Removed

- The old rtehtmlarea page TSconfig (`Configuration/TsConfig/Page/rte.tsconfig`). CKEditor 5 is configured through the `Configuration/RTE/` YAML files.
- The deprecated `addStaticFile()` registration in `sys_template.php`. Include the TypoScript through the `MS - Core` site set.
- Deprecated `config` options: `renderCharset`, `metaCharset`, `doctype`, `inlineStyle2TempFile`, `simulateStaticDocuments`, `frontend_editing`, `sys_language_overlay`, `removeDefaultCss`/`removeDefaultJS` and `uniqueLinkVars`. Also removed `addQueryString.method` and `useCacheHash` from the `lib.language` menu.
- The unused `row` argument of `FlexImageViewHelper` (restored in 14.1.2).

## [14.0.3] - 2026-03-06

### Changed

- Popper and Bootstrap are now shipped as one file, `bootstrap-popper.min.js`, which replaces the separate `popper.min.js` and `bootstrap.min.js` includes.

### Removed

- The `config.compressJs`, `compressCss`, `concatenateJs` and `concatenateCss` constants and their TypoScript settings.
- The legacy `ext_icon.gif` (replaced by `Resources/Public/Icons/Extension.svg` in 14.0.2).

## [14.0.2] - 2026-01-27

### Added

- Extension icon `Resources/Public/Icons/Extension.svg`.

### Fixed

- The language menu (`LanguageMenuProcessor`) now finds news translations by `l10n_parent` as well as `uid`, so a language stays in the menu on news detail pages that show a translated record.

## [13.4.16] - 2026-01-27

Backport of the 14.0.2 changes to the TYPO3 v13 branch.

### Added

- Extension icon `Resources/Public/Icons/Extension.svg`.

### Fixed

- The language menu (`LanguageMenuProcessor`) now finds news translations by `l10n_parent` as well as `uid`.

## [14.0.1] - 2026-01-24

### Changed

- Requires TYPO3 v14.1 (`^14.1`) and `netresearch/rte-ckeditor-image` `^13.2`.

### Fixed

- The "new record" button in the backend record list (the `DatabaseRecordList` override) works with the TYPO3 v14 button API (`ComponentFactory` link button, `TcaSchemaFactory` table titles), and its link passes the current module.

## [13.4.15] - 2026-01-24

Maintenance release on the TYPO3 v13 branch.

### Changed

- Requires TYPO3 `^13.4.24`.

### Fixed

- The `createActionButtonNewRecord()` override in `DatabaseRecordList` is now public, matching the core signature.

## [14.0.0] - 2025-12-24

### Changed

- Requires TYPO3 v14.0 (`typo3/cms-core`, `cms-backend`, `cms-fluid-styled-content`, `cms-rte-ckeditor` `^14.0`).

## [13.4.14] - 2025-12-23

### Changed

- Requires `netresearch/rte-ckeditor-image` `^13.1` and `tpwd/ke_search` `^7.0`.
- The ke_search `ResultlistPlugin` override now hooks into `getSearchResults()` (ke_search 7 API) instead of `initFluidTemplate()`.
- The RTE toolbar uses the `insertimage` button name from the updated image plugin.

### Removed

- The custom `ImageRenderingController` (`<figure>`/`<figcaption>` wrapper for RTE images). Image rendering is left to `rte_ckeditor_image`.

## [13.4.13] - 2025-11-27

### Changed

- Requires `georgringer/news` `^14.0`.

## [13.4.12] - 2025-11-14

### Changed

- Requires `georgringer/news` `^13.0` and adds an explicit `typo3/cms-backend` `^13.4` dependency.
- XCLASS registrations in `ext_localconf.php` now use `::class` references.

## [13.4.11] - 2025-10-10

### Changed

- The `ms_core` RTE preset is rewritten for CKEditor 5:
  - Explicit toolbar, including style, heading, alignment, find & replace, table, image, special characters, horizontal line and source editing.
  - Heading options H1–H6 and pre-formatted text.
  - Style definitions: Lead, Small, Muted, H1–H6 classes and Icon.
  - Bootstrap 5 alignment classes (`text-start`, `text-center`, `text-end`, `text-justify`).
  - Table content toolbar.
  - Whitespace and TYPO3 link plugins.
  - New `Editor/LinkBrowser.yaml`.
- Removed CKEditor 4 options (`stylesSet`, `toolbarGroups`, `extraPlugins`, `removeButtons`, `quicktable`, and others).

## [13.4.10] - 2025-09-14

### Added

- `page.includeJS.async` constant (default `1`), which loads the bundled JavaScript (jQuery, Popper, Bootstrap, lightGallery, ms-gallery, `main.js`) with the `async` attribute.

### Changed

- All TypoScript constants are grouped under the `plugin.tx_mscore` category in the constant editor, and the logo constant's Czech label is translated to English.

### Removed

- Unused `page.theme.*` constants (navigation style, breadcrumb, copyright and news list/pagination settings) and `searchForm.pageId`.

## [13.4.9] - 2025-09-11

### Added

- Backend record list shows a direct "Create new record" button for every table, including `tt_content`, through an XCLASS of `DatabaseRecordList`.
- User TSconfig raises the file list to 100 files per page (`options.file_list.filesPerPage`).

## [13.4.8] - 2025-09-06

### Changed

- Updated bundled jQuery to 4.0.0-rc.1 and Bootstrap to 5.3.8.

## [13.4.7] - 2025-08-03

### Changed

- Updated bundled lightGallery to 1.10.0 and Bootstrap to 5.3.7.

### Fixed

- `LanguageMenuProcessor` no longer errors when the `tx_news_pi1` query parameters have no `action` or `news` key.

## [13.4.6] - 2025-08-02

### Fixed

- Corrected the parameter type annotations of `NewsController::detailAction()`.

## [13.4.5] - 2025-07-21

### Added

- "CSS class" field (`frame_css_class`) in the Frames palette of content elements. Its value is added to the element's frame wrapper classes. Includes English and Czech labels and a new `tt_content` column.

## [13.4.4] - 2025-01-12

### Added

- RTE image support is back: the `rte_ckeditor_image` plugin and the custom `ImageRenderingController` (which wraps images in `<figure>` with a `<figcaption>` from the image title) are restored on top of the TYPO3 v13 image rendering API.

### Changed

- RTE images take their `loading` attribute from `lib.contentElement.settings.media.lazyLoading`.
- Code updated for PHP 8.4. `phpstan/phpstan` is bumped to `^2.0`.
- Requires `georgringer/news` `^12.2` and `netresearch/rte-ckeditor-image` `^13.0` (stable releases instead of a fork or dev branch).

### Fixed

- A warning in `ImageRenderingController` when an image has no `src` attribute.

## [13.4.3] - 2024-10-29

### Changed

- Updated bundled jQuery to 4.0.0-beta.2 (replacing 3.7.1) and Popper to 2.11.8.
- Added a README with installation and usage instructions.

## [13.4.2] - 2024-10-29

### Changed

- TypoScript moved into the site set `marekskopal/typo3-core` ("MS - Core") in `Configuration/Sets/MsCore/`. Include it in your site configuration.
- `tt_content` TCA uses the TYPO3 v13 syntax (`number` type and associative `label`/`value` select items).

### Fixed

- The news detail view now shows TYPO3's standard "page not found" response (via `ErrorController`) when no translation of the news record exists. Previously it called the removed `pageNotFoundAndExit()`.

## [13.4.1] - 2024-10-29

### Changed

- Page and user TSconfig are loaded automatically from `Configuration/page.tsconfig` and `Configuration/user.tsconfig` instead of being registered in `ext_tables.php`.
- Updated the version constraints in `ext_emconf.php`. The hard-coded `version` field is removed from `composer.json`.

## [13.4.0] - 2024-10-28

### Changed

- Requires TYPO3 v13.4, `georgringer/news` `^12.0`, `tpwd/ke_search` `^6.0` and `georgringer/numbered-pagination` `^2.1`.
- The news detail view and the language menu use `LanguageAspect` for news translation lookups, and the language menu reads the news parameters from the request instead of `_GP()`.
- With the `Development` application context, pages are sent with `robots: noindex, nofollow` and `googlebot: nosnippet, noarchive`, and caching is disabled. The context is available to the page template as `applicationContext`.
- `config.admPanel` is now off, and `config.contentObjectExceptionHandler = 0` is set. RealURL leftovers are removed from the TypoScript `config`.
- Comments in the TypoScript setup are in English. Added `LICENSE.txt` (GPL-2.0) and `.editorconfig`, and PHPStan at level max.

### Removed

- Font Awesome plugin from the RTE preset and the `dirkpersky/typo3-rte-ckeditor-fontawesome` dependency.
- RTE image support (`rte_ckeditor_image` plugin and `ImageRenderingController`) for now, because the extension did not yet support TYPO3 v13 (restored in 13.4.4).
- The `siteTitle` page template variable.

## [12.4.0] - 2024-09-21

### Changed

- Requires TYPO3 v12.4, `georgringer/news` `^11.4`, `tpwd/ke_search` `^5.5`, `netresearch/rte-ckeditor-image` `^12.0`, `dirkpersky/typo3-rte-ckeditor-fontawesome` `^12.2` and `georgringer/numbered-pagination` `^2.0`.
- Updated bundled jQuery to 3.7.1 and Bootstrap to 5.3.3.
- `NewsController::detailAction()` returns a PSR-7 response. `LanguageMenuProcessor` no longer uses the removed Extbase `ObjectManager`.
- Uses the `defined('TYPO3')` access guard. `composer.lock` is no longer tracked.
- Shortened the HTML header comment.

### Removed

- jQuery UI, its CSS and the datepicker locale files.
- `PageBrowsingViewHelper` (indexed_search page browser).

## [11.5.1] - 2023-02-16

### Fixed

- `ImageRenderingController` works with the updated `rte_ckeditor_image` signature and handles images without a `src` or file UID.
- Added Composer `allow-plugins` settings for the TYPO3 installers.

## [11.5.0] - 2022-12-17

### Changed

- Requires TYPO3 v11.5, `georgringer/news` `^9.4`, `tpwd/ke_search` `^4.5`, `netresearch/rte-ckeditor-image` `^11.0` and `dirkpersky/typo3-rte-ckeditor-fontawesome` `^11.5`.
- News list pagination uses `georgringer/numbered-pagination` through a new `List/Pagination.html` partial, replacing the old paginate widget template.
- RTE images take their `loading` attribute from `lib.contentElement.settings.media.lazyLoading` instead of always using `lazy`. Title and alt overrides are applied correctly.

### Fixed

- The breadcrumb condition for news detail pages no longer fails when the `tx_news_pi1` parameter is missing.

### Removed

- Dependencies on `gridelementsteam/gridelements` and `laxap/bootstrap-grids`.

## [10.4.4] - 2021-12-31

- Maintenance release (version bump only).

## [10.4.3] - 2021-12-31

### Fixed

- Form content elements (`form_formframework`) show the full headers palette, including the subheader.

## [10.4.2] - 2021-12-31

### Added

- "Section title" field (`section_title`) in the content element section palette, with English and Czech labels.

## [10.4.1] - 2021-12-24

### Fixed

- `ImageRenderingController` no longer defines its own private `getLogger()` method and uses the logger of the parent `rte_ckeditor_image` controller.

## [10.4.0] - 2021-11-05

Initial release: the shared base configuration for Marek Skopal's TYPO3 CMS websites. It requires TYPO3 v10.4.

### Added

- TypoScript template "MS - Core":
  - `PAGE` setup rendered through `FLUIDTEMPLATE`, with configurable template, partial and layout paths.
  - Logo, theme and meta tag constants.
  - `lib.breadcrumb`, `lib.language` and `lib.navigation`, with news-aware breadcrumbs.
  - Bundled frontend assets: jQuery 3.5.1, jQuery UI, Popper, Bootstrap 5.0.2, lightGallery 1.6.11 and `ms-gallery.js`.
- `fluid_styled_content` template overrides:
  - Default layout with section anchors.
  - Header partials and media gallery partials.
  - Text, Textmedia, Textpic and Image templates.
  - Bootstrap 2/3/4-column, Accordion and Tabs templates.
- Template overrides for the indexed_search and news paginate widgets.
- `tt_content` TCA tweaks:
  - Section palette with `section_hash` and `section_sorting` fields.
  - Bootstrap container options for the layout field.
  - Frame classes "Style 1–3" and "none" spacing options.
  - Default `CType` `text` and limited image column choices.
- `ms_core` CKEditor RTE preset with the `rte_ckeditor_image` and Font Awesome plugins, plus page and user TSconfig.
- XCLASS overrides:
  - `LanguageMenuProcessor` hides languages in which the current news record has no translation.
  - `NewsController` resolves the translated news record on the detail view, or returns a 404.
  - The ke_search `ResultlistPlugin` renders the search box together with the results.
  - `ImageRenderingController` renders RTE images as responsive, lazy-loaded `<figure>` elements with captions.
- `FlexImageViewHelper`, which outputs a `flex:` style based on an image's aspect ratio, and `PageBrowsingViewHelper` for indexed_search.

[14.2.2]: https://github.com/marekskopal/typo3-core/releases/tag/v14.2.2
[14.2.1]: https://github.com/marekskopal/typo3-core/releases/tag/v14.2.1
[14.2.0]: https://github.com/marekskopal/typo3-core/releases/tag/v14.2.0
[14.1.4]: https://github.com/marekskopal/typo3-core/releases/tag/v14.1.4
[14.1.3]: https://github.com/marekskopal/typo3-core/releases/tag/v14.1.3
[14.1.2]: https://github.com/marekskopal/typo3-core/releases/tag/v14.1.2
[14.1.1]: https://github.com/marekskopal/typo3-core/releases/tag/v14.1.1
[14.1.0]: https://github.com/marekskopal/typo3-core/releases/tag/v14.1.0
[14.0.3]: https://github.com/marekskopal/typo3-core/releases/tag/v14.0.3
[14.0.2]: https://github.com/marekskopal/typo3-core/releases/tag/v14.0.2
[13.4.16]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.16
[14.0.1]: https://github.com/marekskopal/typo3-core/releases/tag/v14.0.1
[13.4.15]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.15
[14.0.0]: https://github.com/marekskopal/typo3-core/releases/tag/v14.0.0
[13.4.14]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.14
[13.4.13]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.13
[13.4.12]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.12
[13.4.11]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.11
[13.4.10]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.10
[13.4.9]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.9
[13.4.8]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.8
[13.4.7]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.7
[13.4.6]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.6
[13.4.5]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.5
[13.4.4]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.4
[13.4.3]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.3
[13.4.2]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.2
[13.4.1]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.1
[13.4.0]: https://github.com/marekskopal/typo3-core/releases/tag/v13.4.0
[12.4.0]: https://github.com/marekskopal/typo3-core/releases/tag/v12.4.0
[11.5.1]: https://github.com/marekskopal/typo3-core/releases/tag/v11.5.1
[11.5.0]: https://github.com/marekskopal/typo3-core/releases/tag/v11.5.0
[10.4.4]: https://github.com/marekskopal/typo3-core/releases/tag/10.4.4
[10.4.3]: https://github.com/marekskopal/typo3-core/releases/tag/10.4.3
[10.4.2]: https://github.com/marekskopal/typo3-core/releases/tag/10.4.2
[10.4.1]: https://github.com/marekskopal/typo3-core/releases/tag/10.4.1
[10.4.0]: https://github.com/marekskopal/typo3-core/releases/tag/10.4.0
