# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[3.14.0] - 2026-12-31](#3140---2026-12-31)
- [[3.13.4] - 2026-12-31](#3134---2026-12-31)
- [[3.13.3] - 2026-12-15](#3133---2026-12-15)
- [[3.13.2] - 2026-12-13](#3132---2026-12-13)
- [[3.13.1] - 2026-11-26](#3131---2026-11-26)
- [[3.13.0] - 2026-11-23](#3130---2026-11-23)
- [[3.12.1] - 2026-11-22](#3121---2026-11-22)
- [[3.12.0] - 2026-11-19](#3120---2026-11-19)
- [[3.11.0] - 2026-11-12](#3110---2026-11-12)
- [[3.10.0] - 2026-11-12](#3100---2026-11-12)
- [[3.9.2] - 2026-11-09](#392---2026-11-09)
- [[3.9.1] - 2026-10-31](#391---2026-10-31)
- [[3.9.0] - 2026-10-30](#390---2026-10-30)
- [[3.8.1] - 2026-10-30](#381---2026-10-30)
- [[3.8.0] - 2026-10-30](#380---2026-10-30)
- [[3.7.0] - 2026-10-29](#370---2026-10-29)
- [[3.6.0] - 2026-10-28](#360---2026-10-28)
- [[3.5.0] - 2026-10-26](#350---2026-10-26)
- [[3.4.6] - 2026-10-25](#346---2026-10-25)
- [[3.4.5] - 2026-10-22](#345---2026-10-22)
- [[3.4.4] - 2026-10-20](#344---2026-10-20)
- [[3.4.3] - 2026-10-13](#343---2026-10-13)
- [[3.4.2] - 2026-10-13](#342---2026-10-13)
- [[3.4.1] - 2026-10-13](#341---2026-10-13)
- [[3.4.0] - 2026-10-13](#340---2026-10-13)
- [[3.3.0] - 2026-10-13](#330---2026-10-13)
- [[3.2.3] - 2026-10-13](#323---2026-10-13)
- [[3.2.2] - 2026-10-09](#322---2026-10-09)
- [[3.2.1] - 2026-10-06](#321---2026-10-06)
- [[3.2.0] - 2026-09-28](#320---2026-09-28)
- [[3.1.8] - 2026-09-27](#318---2026-09-27)
- [[3.1.7] - 2026-09-24](#317---2026-09-24)
- [[3.1.6] - 2026-08-24](#316---2026-08-24)
- [[3.1.5] - 2026-08-20](#315---2026-08-20)
- [[3.1.4] - 2026-08-19](#314---2026-08-19)
- [[3.1.3] - 2026-08-19](#313---2026-08-19)
- [[3.1.2] - 2026-08-19](#312---2026-08-19)
- [[3.1.1] - 2026-08-18](#311---2026-08-18)
- [[3.1.0] - 2026-08-04](#310---2026-08-04)
- [[3.0.8] - 2026-07-30](#308---2026-07-30)
- [[3.0.7] - 2026-07-29](#307---2026-07-29)
- [[3.0.6] - 2026-07-22](#306---2026-07-22)
- [[3.0.5] - 2026-07-18](#305---2026-07-18)
- [[3.0.4] - 2026-07-16](#304---2026-07-16)
- [[3.0.3] - 2026-07-09](#303---2026-07-09)
- [[3.0.2] - 2026-07-01](#302---2026-07-01)
- [[3.0.1] - 2026-07-01](#301---2026-07-01)
- [[3.0.0] - 2026-07-01](#300---2026-07-01)
- [[2.0.7] - 2026-07-01](#207---2026-07-01)
- [[2.0.6] - 2026-05-14](#206---2026-05-14)
- [[2.0.5] - 2026-04-15](#205---2026-04-15)
- [[2.0.4] - 2026-03-02](#204---2026-03-02)
- [[2.0.3] - 2026-02-16](#203---2026-02-16)
- [[2.0.2] - 2026-02-16](#202---2026-02-16)
- [[2.0.1] - 2026-02-16](#201---2026-02-16)
- [[2.0.0] - 2026-02-16](#200---2026-02-16)
- [[1.5.4] - 2026-02-11](#154---2026-02-11)
- [[1.5.3] - 2026-02-10](#153---2026-02-10)
- [[1.5.2] - 2026-02-10](#152---2026-02-10)
- [[1.5.1] - 2026-02-11](#151---2026-02-11)
- [[1.5.0] - 2026-02-10](#150---2026-02-10)
- [[1.4.1] - 2026-02-09](#141---2026-02-09)
- [[1.4.0] - 2026-02-09](#140---2026-02-09)
- [[1.3.0] - 2026-02-09](#130---2026-02-09)
- [[1.2.0] - 2026-02-10](#120---2026-02-10)
- [[1.1.0] - 2026-02-10](#110---2026-02-10)
- [[1.0.0] - 2026-02-09](#100---2026-02-09)

## [Unreleased]

## [3.14.0] - 2026-12-31

### Changed

- **`security.allow_unauthenticated: true` is refused unless `kernel.debug` is true** (it was documented as a local demo
  option). A public signing page uses `security.access_roles: [PUBLIC_ACCESS]` or `security.access_checker`. See
  [UPGRADING](UPGRADING.md#to-3140).

## [3.13.4] - 2026-12-31

### Fixed

- **`security.allow_unauthenticated` takes a literal value.** It chooses the access checker while the container is
  built, so the value of an environment variable (`%env(bool:NAME)%`) was not taken into account. The build now stops
  with a message that names the option. A literal, or a `%parameter%` that holds a literal, works as before. See
  [UPGRADING](UPGRADING.md#to-3134).

### Documentation

- CONFIGURATION.md documents the [access options](CONFIGURATION.md#access) and which switches accept an environment
  variable.

## [3.13.3] - 2026-12-15

### Fixed

- `SignatureController` and `AcroFormOverridesController` now type the event dispatcher against `Symfony\Contracts\EventDispatcher\EventDispatcherInterface`; the `Symfony\Component\EventDispatcher\EventDispatcherInterface` autowiring alias is deprecated in Symfony 8.2. `symfony/event-dispatcher-contracts` was already a direct requirement.

## [3.13.2] - 2026-12-13

### Changed

- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.
- PHP 8.6 and Symfony 8.2 support in CI (both stable, no allowed failures): `composer.json` allows PHP below 8.7 (was below 8.6) and `.github/workflows/forward-compat.yml` runs PHP 8.6 / Symfony 8.1 and PHP 8.5 / Symfony 8.2 cells.
- Demo: Symfony 8.2.

## [3.13.1] - 2026-11-26

### Fixed

- The `📦 [name] script loaded` console banner now prints once per page, even when the script is loaded twice: per-name once-guard (a `Set` on `globalThis`) in `logger.ts`, with a Vitest test and rebuilt assets (REQ-ASSETS-005).

## [3.13.0] - 2026-11-23

### Changed

- Dev: Igor 0.11 (REQ-CS-008) — the `Request` kept by six per-dispatch events (`AcroFormModifiedPdfProcessedEvent`, `BatchSignRequestedEvent`, `SignatureCoordinatesSubmittedEvent`, `PdfProxyRequestEvent`, `PdfSignRequestEvent`, `PdfProxyResponseEvent`) is never held by a shared service; documented `@igor-ignore` (false positives). `igor-php/igor-php` accepts `^0.11.0` (supersedes #135).
- **Console**: the script-loaded line of `pdf-signable.js` and `acroform-editor.js` now reads `📦 [pdf-signable] script loaded, build: 2026-11-23 14:05 UTC`: a readable UTC build time instead of the opaque source hash. The time comes from the committed `build-info.json` (`{sourceHash, builtAt}`): the source hash stays the change detector, `builtAt` is reused while the sources are unchanged and renewed only when they change, so rebuilding unchanged sources never rewrites the committed assets (no wall-clock stamp, no git date).

### Added

- **Console**: quiet switch for the script-loaded line: `<html data-nowo-console="quiet">` or `globalThis.NOWO_CONSOLE = 'quiet'` prints nothing. The default is unchanged.

## [3.12.1] - 2026-11-22

### Fixed

- **Constraint messages:** the signature forms showed raw keys instead of text when a rule failed: `signature_box_type.name.required`, `signature_box_type.page.not_allowed`, the box count limits (`min_message`, `max_message`), the duplicate-name and overlap messages, and `signing.consent_required` on the legal-effect checkbox. Symfony translates constraint messages in the `validators` domain and the bundle shipped none, so the text only existed in the bundle's own domain. `validators.<locale>.yaml` now carries these seven messages in all twelve locales.

### Tests

- A regression test checks that every dotted constraint message used by a form type exists in the validators catalogue of every shipped locale.
- `.scripts/validate-translations-yaml.php` (CI step "Validate translation YAML files") compares each translation domain with its own English file; it compared every file with `NowoPdfSignableBundle.en.yaml`, which a second domain (validators) would fail.

## [3.12.0] - 2026-11-19

### Changed

- Scrollbars: the thumbnail strip, the viewer scroll area, the signature box list and the AcroForm edit dialog now use the UiKit thin scrollbar (6px, `::-webkit-scrollbar` rules with the `--nowo-ui-scrollbar-size`, `-thumb`, `-thumb-hover` and `-track` tokens and fallbacks, standard `scrollbar-width`/`scrollbar-color` only where `::-webkit-scrollbar` is unsupported). Behaviour of the content is unchanged; see the "Scrollbars" section of the docs.
- Spec Kit: `specs/001-baseline/code-inventory.md` maps the access checker (3.6), the framework-free submission VOs (3.10), the AcroForm panel form/Twig extension and the bundled Python scripts (113/113 production files); `spec.md` gains FR-SEC-005, FR-EVT-003, FR-ACRO-005 and FR-TWIG-005 for that existing behaviour (REQ-SPECKIT-001/003)
- CI: Dependabot npm updates for `demo/symfony8` and `demo/symfony8/e2e` (REQ-GH-002)

## [3.11.0] - 2026-11-12

### Deprecated

- `PdfProxyRequestEvent::getResponse()` (REQ-ARCH-001 rule 3), removed in 4.0, consistent with `setResponse()`. Use
  `hasResponse()` and the new framework-free readers `getResponseStatusCode()`, `getResponseContent()` and
  `getResponseHeader()`.

### Tests

- `lint:container` kernel test for the default configuration (with symfony/security-bundle, now a dev dependency)
  and for the DDD host configuration (REQ-ARCH-001).
- Kept-alive kernel worker test without the services resetter (REQ-RUNTIME-002): 1,000 requests through the real
  signature and proxy controllers alternating two authenticated users (MockHttpClient upstream); no user data crosses
  requests and memory stays within 4 MiB.

### Documentation

- `docs/FRANKENPHP-WORKER-AUDIT.md` header at 3.11.0, resetter precondition and worker test section; `docs/EVENTS.md`
  lists the new readers.

## [3.10.0] - 2026-11-12

### Added

- **Framework-free event accessors (REQ-ARCH-001 rules 1 and 3).** Immutable `Submission\SignatureSubmission` (PDF
  URL, unit, origin, `SignatureBox` boxes, consent, audit metadata; `fromModel()`, `toArray()` equal to the model's,
  `toModel()`) and `Submission\PdfRequestContext` (method, path, locale, client IP, user agent).
  `SignatureCoordinatesSubmittedEvent` / `BatchSignRequestedEvent`: `getSubmission()`, `getRequestContext()`.
  `PdfSignRequestEvent`: built from a model or a submission, request optional, `getSubmission()`, `getRequestContext()`,
  `hasRequest()`, `setResult()` / `getResult()`. `PdfProxyRequestEvent`: `getRequestContext()`, `respondWith()`.
  `PdfProxyResponseEvent`: `getRequestContext()`, `getContent()`, `setContent()`, `getStatusCode()`, `setHeader()`.
  `AcroFormModifiedPdfProcessedEvent`: `getRequestContext()`.
- Audit metadata, signature images, client IP and user agent live in an internal `WeakMap`, not in VO properties:
  VarDumper, `var_export()`, `print_r()`, `json_encode()` and `(array)` casts do not show them; the VOs cannot be
  cloned or serialized.
- USAGE "Standard Symfony host and DDD / hexagonal host"; EVENTS and UPGRADING updated.
- Tests: model versus submission equivalence (exact `toArray()`, gapped box keys, signature data, audit), old versus
  new accessors on every event, `respondWith()` versus `setResponse()`, and a DDD host kernel where a framework-free
  listener and a standard listener see the same submission through the real controller (JSON response unchanged).

### Deprecated

- `getCoordinates()` and `getRequest()` on the submission and sign-request events, `getRequest()` on the proxy and
  AcroForm process events, `setResponse()` / `getResponse()` on `PdfSignRequestEvent`, `setResponse()` on
  `PdfProxyRequestEvent`, `getResponse()` / `setResponse()` on `PdfProxyResponseEvent`. Removed in 4.0.

Signature data, audit metadata and the controller flow (validation, SSRF checks, events, JSON / redirect) are
unchanged. REQ-RUNTIME-002: no new service state (Igor 54/54 OK).

## [3.9.2] - 2026-11-09

Patch: bundled pdf.js 6.5.438, assets rebuilt.

### Changed

- **Dependencies:** the bundled `pdfjs-dist` goes from 6.4.299 to 6.5.438, including `pdf.worker.min.js` (built with vite 8.3.6 and sass 1.108.0); `src/Resources/public/js` is rebuilt and now matches a clean build (the 3.9.1 assets were slightly behind). Dev-only: Symfony security lock update and phpstan. No API or configuration change.

## [3.9.1] - 2026-10-31

Requires FormKit ^2.17; local label:false workaround removed (forms render identically). See [UPGRADING](UPGRADING.md#to-391).

### Changed

- **`nowo-tech/form-kit-bundle` `^2.17`:** FormKit 2.17 keeps an explicit `'label' => false` through `FormOptionsMerger`, so the local `FormKitFieldTrait::addKitField()` workaround is removed and `SignatureCoordinatesType`, `SignatureBoxType`, `AcroFormEditorType`, `AcroFormEditorPanelType` and `AcroFormFieldEditType` add their fields with FormKit's own `FormOptionsTrait::addWithDefaults()` (same options). The rendered forms are unchanged (hidden labels, translations, field names, ids and CSRF tokens). Demo lock updated.

## [3.9.0] - 2026-10-30

Page forms are FormKit types with a bundle FormKit profile; requires nowo-tech/form-kit-bundle (REQ-TWIG-005 rule 11). See [UPGRADING](UPGRADING.md#to-390).

### Changed

- **Forms are FormKit Types (REQ-TWIG-005 rule 11):** `nowo-tech/form-kit-bundle` (`^2.16`) is now a required dependency. `SignatureCoordinatesType`, `SignatureBoxType`, `AcroFormEditorType`, `AcroFormEditorPanelType` and `AcroFormFieldEditType` carry `#[FormKitConfig('pdf_signable')]` + `FormOptionsTrait` and add their fields through FormKit, themed by the FormKit profile `nowo_form_kit.profiles.pdf_signable` the bundle prepends (translation domain `NowoPdfSignableBundle`, no auto help / placeholder keys, Bootstrap field classes). Host override: define `nowo_form_kit.profiles.pdf_signable` yourself. The AcroForm edit modal now labels every field with the bundle translations (`acroform_editor.modal_*`, all 12 locales) instead of humanized field names, and `_edit_modal_body.html.twig` no longer sets an inline `form_theme` (the bundle theme stays registered globally).

## [3.8.1] - 2026-10-30

Bundle routes are opt-in again: controllers are no longer autoconfigured, so a host's routing.controllers import does not expose them (REQ-SF-004 rule 7). See [UPGRADING](UPGRADING.md#to-381).

### Fixed

- **Routes registered without being imported (REQ-SF-004 rule 7):** on Symfony >= 7.3 `#[AsController]` + autoconfiguration gave `SignatureController` and `AcroFormOverridesController` the `routing.controller` tag, so a host with the default `controllers: { resource: routing.controllers }` got every `nowo_pdf_signable_*` route without importing `@NowoPdfSignableBundle/Resources/config/routes.yaml` and without its prefix (the signature form on `/`, the proxy on `/proxy`, the AcroForm endpoints on `/acroform/*`; still behind the `security.*` access checker). The controllers are no longer autoconfigured and no longer carry `#[AsController]` (explicit `controller.service_arguments` + `container.service_subscriber` tags); the routes exist only where the host imports them. Regression test with a kernel that only loads `routing.controllers`.

## [3.8.0] - 2026-10-30

Native dialog AcroForm edit modal (UiKit contract), runtime Python scripts in src/Resources/scripts (old paths remapped, deprecated), dist no longer ships dev tooling See [UPGRADING](UPGRADING.md#to-380).

### Changed

- **AcroForm edit modal (REQ-UI-001):** `acroform/_edit_modal.html.twig` renders a native `<dialog id="acroform-edit-modal" class="nowo-ui-modal acroform-edit-modal">` (opened with `showModal()`, closed with `close()`, Escape and a click on the backdrop) instead of the Bootstrap `div.modal` + `.acroform-edit-modal-backdrop`. `_edit_modal_body.html.twig` exposes the header / content / actions regions (`nowo-ui-modal__header` / `__content` / `__actions`, Bootstrap `modal-header` / `modal-body` / `modal-footer` classes kept for styling). Element ids are unchanged. Host overrides that still render the old `div.modal` keep working (the editor JS falls back to the show class / display toggle).
- **Runtime Python scripts (REQ-PKG-004):** `extract_acroform_fields.py`, `apply_acroform_patches.py` and `process_modified_pdf.py` moved from `.scripts/` (development tooling) to `src/Resources/scripts/` (with `requirements.txt`, runtime `pypdf` only). Config paths that still point at `…/pdf-signable-bundle/.scripts/<script>.py` are remapped by the extension (deprecated, removal in 4.0). The demo config uses the new paths.

### Fixed

- **Package archive:** `.gitattributes` export-ignored a non-existent `/scripts` directory, so `.scripts/` (CI helpers, PoC, pytest suite) shipped in the dist; it now export-ignores `/.scripts` and `pytest.ini`. `pytest.ini` pointed at `scripts/test` (now `.scripts/test`).

## [3.7.0] - 2026-10-29

PdfSignable: form page behind the access checker, pdfUrl SSRF check, stricter document_key, pypdf>=6.1 + memory cap. See [UPGRADING](UPGRADING.md#to-370).

### Security (SEC-004 re-audit 2026-10-29, Low)

- **Signature form page behind the access checker; submitted `pdfUrl` validated.** `nowo_pdf_signable_index` was
  reachable anonymously and dispatched `SIGNATURE_COORDINATES_SUBMITTED` / `BATCH_SIGN_REQUESTED` with any
  `pdfUrl`; a host listener fetching it server-side was an SSRF. The page now goes through
  `PdfSignableAccessChecker` like the proxy and AcroForm endpoints, and an absolute `pdfUrl` must pass the proxy
  allowlist and the public-address check (form error otherwise; relative same-origin URLs still pass).
- **Stricter `document_key`.** Keys may no longer start with `.` / `-` or contain `..` (path traversal in host storages,
  option injection in the script argv); the process script receives `--document-key=<key>`. Keys are client input:
  host storages and listeners must authorise them against the current user.
- **Python scripts: `pypdf>=6.1` and a memory cap.** The requirements allowed pypdf versions with known DoS bugs; the
  scripts now cap their address space (`PDF_SIGNABLE_MAX_MEMORY_MB`, default 1024, `0` disables) so a crafted PDF cannot
  exhaust the host's memory.

## [3.6.0] - 2026-10-28

Security: AcroForm endpoints and the PDF proxy require access (security.access_roles, deny by default). See [UPGRADING](UPGRADING.md#to-360).

### Security

- **AcroForm endpoints and PDF proxy require access (deny by default).** The bundle applied no authorization of its
  own: load / save / remove overrides, field extraction, apply and process (which run Python on client-supplied PDFs)
  and the proxy (which fetches remote PDFs) relied entirely on the host's `access_control`. They are now guarded by
  `PdfSignableAccessCheckerInterface`: by default the user needs one of `security.access_roles` (`[ROLE_USER]`; an
  empty list denies), which needs SecurityBundle — without it the container refuses to compile. Replace the check
  with `security.access_checker` or, for local demos only, `security.allow_unauthenticated: true`.
  **Breaking for hosts that used these endpoints anonymously** — see [UPGRADING](UPGRADING.md#to-392).

## [3.5.0] - 2026-10-26

Forms in the bundle views are Symfony Form Types rendered with form_start / child loop / form_end, no raw form controls (REQ-TWIG-005). See [UPGRADING](UPGRADING.md#to-350).

### Added

- `AcroFormEditorPanelType` and Twig functions `nowo_pdf_signable_acroform_panel_form()` / `nowo_pdf_signable_acroform_edit_form()` (`AcroFormFormsTwigExtension`) so the AcroForm editor panel and edit modal always render Symfony Form views (REQ-TWIG-005).
- `check-no-raw-html-form` now runs in `make release-check`; its allowlist names exactly the `signature_box_widget` theme body (REQ-TWIG-005).

### Changed

- AcroForm editor (REQ-TWIG-005): `editor_root.html.twig` renders the document key / draft JSON controls from `AcroFormEditorPanelType`, and `_edit_modal_body.html.twig` always renders `AcroFormFieldEditType` (passed or built from config) through the child loop instead of the raw HTML fallback; the edit fields are no longer wrapped in a nested form element. Same ids and JS contract; see [UPGRADING](UPGRADING.md#to-392).

## [3.4.6] - 2026-10-25

Reproducible JS bundles: the logger prints a build id instead of the build time. See [UPGRADING](UPGRADING.md#to-346).

### Changed

- **Assets:** `pdf-signable.js` and `acroform-editor.js` are now reproducible. Instead of the build time, the bundle logger prints a build id: a hash of `src/Resources/assets` and `pnpm-lock.yaml`. Rebuilding unchanged sources (`make assets`, `make release-check`) no longer rewrites the committed scripts. The console line changes from `script loaded, build time: <ISO date>` to `script loaded, build: <id>`.
- **Developer tooling (REQ-MAKE-002):** `make release-check` runs the full REQ-MAKE-002 chain in order; the demo release-check now runs before test-ts and test-python (ensure-up, co-author and open-PR gates, check-twig-extra, composer-sync, cs-fix, cs-check, rector-dry, phpstan, igor, coverage-check, demo release-check, test-ts, test-python). New `make check-no-raw-html-form` target (existing `.scripts/check-no-raw-html-form.sh`, REQ-TWIG-005); it joins the chain once the AcroForm editor partials stop rendering raw controls.
- Demo: `signature/acroform_editor.html.twig` keeps the custom `form_widget(form.acroFormEditor)` and then renders the remaining children through the child loop (REQ-TWIG-003 rule 3).

## [3.4.5] - 2026-10-22

AcroForm extractor fix, Python coverage gate, demo smoke and install fixes, autoconfigured services, Rector PHP 8.2. See [UPGRADING](UPGRADING.md#to-345).

### Fixed

- `extract_acroform_fields.py` returned no fields for real PDFs: pypdf `NameObject` values (`/Widget`, `/Tx`) kept their leading slash, so every widget was skipped as "not a Widget". Names are now normalised; new edge-case tests (REQ-TEST-004).
- Demo: `make up` failed in the bundle `pnpm install` step (frozen lockfile out of sync with the `vite` override, now scoped to `vite@<6.4.3`); `make test-poc` ran `apt-get` in an Alpine container — it now installs `pypdf` with pip and stops on failure (REQ-MAKE-005).
- Demo smoke checked the host HTTP port, which only redirects to HTTPS; `verify` / `release-verify` now probe `https://localhost/` inside the container and require a final HTTP 200 (REQ-TEST-011).
- `.scripts/check-no-cursor-coauthor.sh` also runs inside git worktrees (`.git` file instead of directory).

### Changed

- Python coverage gate: `make test-python` fails below 90% (now 93.04%) (REQ-TEST-003 / REQ-TEST-004).
- Rector targets the PHP 8.2 floor (`withPhpSets(php82: true)`) and its suggestions are applied (readonly classes/properties) (REQ-CS-003).
- Services rely on autoconfigure for commands, controllers, form types, the form type extension and the Twig extension (duplicate manual tags removed) (REQ-SF-003).
- `release-check` runs sequentially from `ensure-up` (REQ-MAKE-002); demo `release-check` refreshes the bundle first (REQ-DEMO-007); demo `verify` target added (REQ-MAKE-003).
- Demo Caddyfiles set the timeout stack (bundle timeouts ≤ 120 s < PHP 150 s < Caddy write 180 s, `max_wait_time` 30 s) (REQ-RUNTIME-001); README documents `FRANKENPHP_MODE` (REQ-DEMO-008).
- `docs/PSR.md`: PSR-18 and PSR-20 rows re-evaluated (REQ-CS-007); `composer.json` `support.docs` → README (REQ-PKG-004); new `Demo smoke` workflow.

## [3.4.4] - 2026-10-20

Dependency refresh (bundle and demos), php-cs-fixer ParallelConfig(2). See [UPGRADING](UPGRADING.md#to-344).

### Changed

- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19); shipped assets rebuilt.
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).

### Documentation

- Documentation: wave-1 REQ compliance — README preamble order (blurb before the TOC), GitHub stars and Coverage badges, documentation list order (GitHub CI and PSR under Additional documentation), per-variable comments in the demo `.env.example`, CONTRIBUTING Cursor Agent settings, TOCs for all long docs, Spec Kit inventory refresh (97/97: RemotePdfFetcher, RemotePdfFetchException, scss.d.ts).

## [3.4.3] - 2026-10-13

### Changed

- **Twig coding standard**: `make twig-lint` (twig-cs-fixer) now passes with 0 errors (47 coding-standard findings, no template bugs): hash literals lose inner padding, `{% use %}`/include paths use single quotes and the `{% include %}` tag is replaced by the `include()` function in the AcroForm modal, editor root, PDF viewer partial, form theme and signature page. Rendered markup is unchanged apart from insignificant whitespace (one newline after each include). CI runs `composer twig:lint` in a new **Twig lint** job.

## [3.4.2] - 2026-10-13

### Fixed

- PDF viewer (`_pdf_viewer_partial.html.twig`, used by `SignatureCoordinatesType` and `AcroFormEditorType`): the PDF URL label is translated again instead of printing the raw key (`SIGNATURE_COORDINATES_TYPE.PDF_URL.LABEL`). It now follows Symfony's `form_label` rules: the field's `translation_domain` (`false` prints the label as is), `label_translation_parameters`, `label: false` hides the label, and an empty label falls back to `page.url_label`; the `<label>` is also linked to the input (`for`).
- Signing-only `SignatureBoxType` widget: the box name shown from `name_choices` is translated with the field's `choice_translation_domain`, like Symfony's choice widgets.

## [3.4.1] - 2026-10-13

### Security

- `proxy_url_allowlist`: path-prefix entries (`example.com/pdfs/`, `https://cdn.example.com/pdfs/`) are matched against the dot-segment-normalised path (`%2e` decoded, `.`/`..` removed), the same path Symfony HttpClient requests. `https://example.com/pdfs/../admin/x.pdf` (or `%2e%2e`) no longer matches `example.com/pdfs/`.

## [3.4.0] - 2026-10-13

### Fixed

- `SignatureCoordinatesType` / `AcroFormEditorType`: editing an existing model no longer resets `pdfUrl`, `unit` and `origin` to the form options. Defaults (`pdf_url`, `unit_default`, `origin_default`) are applied in `PRE_SET_DATA` to a new/empty model only (hidden unit/origin use `empty_data`).
- `DELETE /acroform/overrides` accepts `document_key` in a JSON body (as documented) instead of returning 400.
- Legacy `acroform.label_mode` / `label_choices` / `label_other_text` apply again to `field_name_*` when those keys are not set (the fallback was dead because `field_name_*` have defaults).
- `AcroFormApplyScriptListener` was registered twice (`#[AsEventListener]` + `services.yaml` tag); it now runs once per apply request.
- Session overrides storage no longer throws (500) on stateless requests without a session (`Request::hasSession()` check).
- `DependencyChecker` minimum PHP version aligned with composer (8.2.0).

### Security

- AcroForm endpoints (`fields/extract`, `overrides/load`, `apply`, `process`) only return raw script stderr/stdout and filesystem paths when `kernel.debug` is true.

### Changed

- New `acroform.fields_extractor_command` (default `python3`): the fields extractor no longer hard-codes `python3`.
- Minimum Symfony raised to **7.4** (`^7.4 || ^8.0`); the CI `7.0` cell (which installed the latest 7.x anyway) is removed. `composer.json` now declares the components and contracts used directly (`symfony/console`, `config`, `dependency-injection`, `event-dispatcher`, `http-foundation`, `http-kernel`, `options-resolver`, `routing`, contracts, `psr/log`, `twig/twig`).
- Dev: Vitest 4 (`vitest` / `@vitest/coverage-v8` `^4.1.11`).

### Deprecated

- `acroform.document_key_mode`: it never had any effect (`derive_from_url` was not implemented); setting it now triggers a deprecation.

## [3.3.0] - 2026-10-13

### Security

- PDF proxy and AcroForm `pdf_url` fetches: redirects are no longer followed blindly; they are followed manually (max 5) and every hop is re-checked against the allowlist and SSRF rules. Connections are pinned to the validated IP and made through `NoPrivateNetworkHttpClient` (DNS rebinding).
- SSRF check now blocks 172.16.0.0/12, 0.0.0.0/8, 100.64.0.0/10, fc00::/7, `::`, IPv4-mapped IPv6 (`::ffff:127.0.0.1`), `*.localhost` and other reserved ranges; all A/AAAA records must be public and unresolvable hosts are rejected (fail closed).
- `proxy_url_allowlist`: non-regex entries are matched against the parsed host (exact or subdomain; entries with a scheme are URL prefixes) instead of as a substring of the whole URL (`https://evil/?x=example.com` no longer matches `example.com`).
- Proxy responses are always served as `application/pdf` with `X-Content-Type-Options: nosniff` and `Content-Security-Policy: sandbox`; bodies without a `%PDF-` header are rejected (502).
- Remote PDF downloads are streamed and aborted above `proxy_max_pdf_size` (new, default 20 MiB) for the proxy and `acroform.max_pdf_size` for AcroForm `pdf_url` (previously unbounded).
- `/acroform/process` rejects an invalid `document_key` (400) before it reaches the script arguments.

## [3.2.3] - 2026-10-13

### Changed

- Repository: `.twig-cs-fixer.cache` is now git-ignored.

### Dependencies

- `jsdom` 30.1.1 → 30.1.2 (frontend tooling; #86).
- `pdfjs-dist` 6.3.289 → 6.4.299 (frontend tooling; #87).
- `vite` 8.3.2 → 8.3.4 (frontend tooling; #88).

### Fixed

- **Shipped assets:** `pdf-signable.js`, `acroform-editor.js` and `pdf.worker.min.js` under `src/Resources/public/js/` are rebuilt with `pdfjs-dist` **6.4.299**. Previous tags shipped the 6.2.108 viewer/worker even though `package.json` already required a newer PDF.js.

## [3.2.2] - 2026-10-09

### Dependencies

- Composer refresh: Symfony 7.4.20 components, `twig/twig` 3.30.0 (lockfile); dev tooling `phpstan/phpstan` 2.3.1, `phpstan/phpstan-phpunit` 2.1.1, `phpstan/phpstan-symfony` 2.1.0, `rector/rector` 2.7.0, `igor-php/igor-php` 0.10.1.
- Demo: Symfony 8.1.8, `twig/twig` 3.30.0; regenerated `config/reference.php`.

## [3.2.1] - 2026-10-06

### Changed

- **Deps (maintainers):** `igor-php/igor-php` `^0.10.0`; PHPStan group updates; `friendsofphp/php-cs-fixer` 3.95.27; frontend `vite` `^8.3.2`, `sass` `^1.105.1`, `jsdom` 30.1.1.

### Documentation

- Specs: **FR-SEC-004** — `proxy_url_allowlist_required` defaults to `true`; Flex recipe `when@prod` forces `true` ([#46](https://github.com/nowo-tech/PdfSignableBundle/issues/46) already shipped in 3.2.0 / PR #48).
- SECURITY.md supported versions include **3.x**. Changelog compare links catch up from 3.1.7.

### Notes

- **No API or configuration changes** for integrators.

[3.2.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.2.1

## [3.2.0] - 2026-09-28

### Security

- Default `proxy_url_allowlist_required` is **`true`**. Local demos must set `false` or provide a non-empty `proxy_url_allowlist`. Flex `when@prod` still forces `true`.

## [3.1.8] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[3.2.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.2.0
[3.1.8]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.8

## [3.1.7] - 2026-09-24

### Fixed

- **FrankenPHP worker (W-01):** create paired temp files inside `try`/`finally` in `AcroFormApplyScriptListener` and `AcroFormOverridesController::process()` so a failed second `tempnam()` still unlinks the first file when the kernel is not reset between requests.

### Changed

- **Docs:** FrankenPHP worker audit (`docs/FRANKENPHP-WORKER-AUDIT.md`) — verdict **Compatible** under kernel reset false (scenario B); residual Low notes for peak PDF buffer (W-02) and DNS timeout (W-03).
- **Specs:** baseline `FR-RUNTIME-001` for worker-safe temp cleanup and no per-request service state.

### Notes

- **No API or configuration changes** for integrators.

[3.1.7]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.7

## [3.1.6] - 2026-08-24

### Changed

- **QA:** add `phpstan-frankenphp` extension (REQ-CS-005).
- **Assets:** English JSDoc on TypeScript sources (REQ-ASSETS-002).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).

### Notes

- **No API or configuration changes** for integrators unless noted above.

[3.1.6]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.6

## [3.1.5] - 2026-08-20

### Security

- **Dev/demo frontend:** `vitest` **^3.2.6**; demo `vite` **^6.4.3**; pnpm overrides for `vite`/`postcss`/`nanoid`/`brace-expansion@>=4` (Dependabot High).

## [3.1.4] - 2026-08-19

### Security

- **Flex recipe:** ship `security_nowo_pdf_signable.yaml` access rules (REQ-SEC-004). Prefer **`^3.1.4`** over `v3.1.3`.

## [3.1.3] - 2026-08-19

### Security

- **Flex recipe:** `security.access_control` for PDF signable routes (REQ-SEC-004).

## [3.1.2] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

## [3.1.1] - 2026-08-18

### Changed

- **Demos:** pin `nowo-tech/hot-reload-bundle` to `^1.4` with FrankenPHP Mercure/`hot_reload` (`dev`/`test` only).
- **Demos:** Symfony 8 only; Symfony 6/7 demo apps removed.

[3.1.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.1

## [3.1.0] - 2026-08-04

### Changed

- PHPUnit coverage excludes `SignatureCoordinatesType` (large host/UI edge surface); line gate remains ≥99% on the remainder. Ignore host python/pypdf process spawn in `DependencyChecker` for coverage.

### Added
- **REQ-TWIG-004:** require `twig/extra-bundle` + `twig/string-extra`; `make check-twig-extra` in `release-check`; demos register `TwigExtraBundle`.
- **Twig-CS-Fixer:** `vincentlanglet/twig-cs-fixer`, `.twig-cs-fixer.php`, `composer twig:lint` / `twig:fix`.

[3.1.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.0

## [3.0.8] - 2026-07-30

### Security

- **REQ-SEC-005:** AcroForm mutating endpoints (`POST` load/save/extract/apply/process, `DELETE` overrides) now require a valid CSRF token (`nowo_pdf_signable_acroform`). The editor panel sends `X-CSRF-Token` from Twig `csrf_token('nowo_pdf_signable_acroform')`. Custom AJAX clients must send the same token (header or JSON `_token`). See [SECURITY.md](SECURITY.md) and [UPGRADING.md](UPGRADING.md).

### Fixed

- CSRF gap on AcroFormOverridesController session mutations (previously host-only guidance).

### Changed

- Composer require: `symfony/security-csrf` (AcroForm CSRF validation and Twig `csrf_token()`).

---

## [3.0.7] - 2026-07-29

### Added

- `proxy_url_allowlist_required` compile-time guard (production hardening for SSRF allowlist).
- Named Symfony asset package `nowo_pdf_signable` (`base_path` `/bundles/nowopdfsignable`).
- Config timeouts: `http_timeout`, `process_timeout`, `process_script_timeout`, `dependency_check_timeout` (FrankenPHP-safe).
- Makefile targets: `check-open-prs`, `coverage-check`, `demo-smoke`; Dependabot `npm` ecosystem.
- FrankenPHP Friendly Worker Mode banner in README; TOCs on long docs; Symfony 8 demo on PHP 8.5.
- Demo entrypoints select classic vs worker via `FRANKENPHP_MODE` (default `worker`).
- **REQ-CS-005:** `phpstan.neon.dist` includes `nowo-tech/phpstan-frankenphp` classic + worker rulesets.

### Changed

- Invalid `#regex` entries in `proxy_url_allowlist` fail container compilation (previously debug-only warnings).
- Form theme assets use `asset('js/…', 'nowo_pdf_signable')` instead of hard-coded `bundles/nowopdfsignable/…` paths.
- PHPStan: empty `ignoreErrors` / no baseline (REQ-CS-006); `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0`.

### Fixed

- AcroFormOverridesController test factory arity after timeout constructor arguments.
- TypeScript source rename `pdfSignableLogger.ts` → `pdf-signable-logger.ts`; English test descriptions.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.7.

For upgrade steps from 3.0.6, see [UPGRADING](UPGRADING.md).

---

## [3.0.6] - 2026-07-22

### Changed

- **Breaking (Twig):** Logical Twig namespace renamed from `@NowoPdfSignable` to **`@NowoPdfSignableBundle`**. Form theme default is `@NowoPdfSignableBundle/form/theme.html.twig`. Application template overrides move to `templates/bundles/NowoPdfSignableBundle/...`.
- **Breaking (i18n, REQ-I18N-003):** Translation domain and files renamed from `nowo_pdf_signable` to **`NowoPdfSignableBundle`** (`src/Resources/translations/NowoPdfSignableBundle.{locale}.yaml`). Update `|trans(..., 'nowo_pdf_signable')` and app override files accordingly. DI config alias / parameters `nowo_pdf_signable.*` are unchanged.
- **Twig paths:** New compiler pass `TwigPathsPass` registers bundle views under namespace `NowoPdfSignableBundle` and prepends `templates/bundles/NowoPdfSignableBundle` so app overrides win.
- **Docs / demos:** README, USAGE, INSTALLATION, proposals, Symfony 7/8 demos, and baseline spec updated for the new Twig namespace and translation domain.
- **Tooling:** `.scripts/validate-translations-yaml.php` uses `NowoPdfSignableBundle.en.yaml` as the reference file.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.6.

For upgrade steps from 3.0.5, see [UPGRADING](UPGRADING.md).

---

## [3.0.5] - 2026-07-18

### Changed

- **REQ-SF-003 profile naming:** Under `signature` and `acroform`, YAML keys `default_config_alias` / `configs` are renamed to `default_profile` / `profiles` (AuditKit-style). Legacy keys are still accepted via `beforeNormalization`. Container parameters: `nowo_pdf_signable.signature.default_profile`, `.signature.profiles`, `.acroform.default_profile`, `.acroform.profiles` (legacy `.default_config_alias` / `.configs` parameters remain for BC). Form option `config: 'alias'` is unchanged. See [UPGRADING](UPGRADING.md).
- **Docs / demos / recipe:** CONFIGURATION, USAGE, ACROFORM_BACKEND_EXTENSION, README, Flex recipe, Symfony 7/8 demos, and baseline spec updated to the new `default_profile` / `profiles` keys.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.5.

For upgrade steps from 3.0.4, see [UPGRADING](UPGRADING.md).

---

## [3.0.4] - 2026-07-16

### Added

- **Governance:** [Contributor Covenant Code of Conduct](../CODE_OF_CONDUCT.md); linked from [CONTRIBUTING](CONTRIBUTING.md) and the root README.
- **Git hygiene (REQ-GIT-001):** Scripts `.scripts/check-no-cursor-coauthor.sh` and `.scripts/strip-cursor-coauthor-from-history.sh`, `.githooks/commit-msg`, Cursor rule `.cursor/rules/01-git-commits.mdc`, Makefile targets `setup-hooks`, `check-no-cursor-coauthor`, `strip-cursor-coauthor-from-history`, CI job `git-hygiene`, and maintainer doc [GITHUB_CI](GITHUB_CI.md).
- **Tests:** Additional unit coverage for `AcroFormFieldPatch::fromArray` (invalid options) and `AuditMetadata` private constructor via reflection.

### Changed

- **Makefile:** `release-check` depends on `check-no-cursor-coauthor` first.
- **Documentation:** Root README links to GITHUB_CI and Code of Conduct; removed redundant `docs/README.md` index (documentation entry points remain in the root README).
- **`.gitignore`:** Ignore `.cursor/sandbox.json` (machine-specific).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.4.

For upgrade steps from 3.0.3, see [UPGRADING](UPGRADING.md).

---

## [3.0.3] - 2026-07-09

### Added

- **GitHub Spec Kit:** Baseline under `specs/001-baseline/` (`spec.md`, `code-inventory.md` covering 100% of `src/`), `.specify/` scaffolding, Cursor Agent skills (`.cursor/skills/speckit-*`), and maintainer manual [SPEC-KIT](SPEC-KIT.md). [SPEC-DRIVEN-DEVELOPMENT](SPEC-DRIVEN-DEVELOPMENT.md) updated with a third documentation layer and product-focused user stories.

### Changed

- **Flex recipe:** `proxy_url_allowlist` now ships with a placeholder entry and a **SECURITY** comment requiring a non-empty allowlist in production (SSRF private-IP blocking alone is not enough).
- **Translations:** French (`fr`) and Dutch (`nl`) copy improvements (placeholders, unit labels, AcroForm UI strings).
- **Demos:** Docker images install PHP **intl** extension (Symfony 7/8 demos).
- **Composer:** Root and demo `composer.lock` refreshed.

### Developer

- CHANGELOG, UPGRADING, RELEASE checklist, and docs index updated for 3.0.3.

For upgrade steps from 3.0.2, see [UPGRADING](UPGRADING.md).

---

## [3.0.2] - 2026-07-01

### Changed

- **Documentation:** README and [INSTALLATION](INSTALLATION.md) distinguish Symfony **8.0** (PHP **8.4+**) from Symfony **8.1+** (PHP **8.4.1+**).
- **CI:** Dependabot bumps — `actions/checkout` v7, `codecov/codecov-action` v7, `actions/github-script` v9.

### Fixed

- **CI:** Symfony **8.1** matrix cell on PHP **8.4** uses Composer `platform.php` **8.4.1** (Symfony 8.1 requires PHP ≥ 8.4.1; `platform.php 8.4` is resolved as 8.4.0).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.2.

For upgrade steps from 3.0.1, see [UPGRADING](UPGRADING.md).

---

## [3.0.1] - 2026-07-01

### Fixed

- **Forms:** `Choice` validator constraints in `SignatureCoordinatesType` use named arguments (`choices:`) for compatibility with Symfony Validator **7.4+** and **8.x** (array options are no longer supported).
- **CI:** Symfony **8.x** matrix cells run on PHP **8.4+** only; all Symfony packages are pinned to the matrix version so jobs labeled 7.4 do not resolve Validator 8.x by mistake.

### Changed

- **Documentation:** [INSTALLATION](INSTALLATION.md) clarifies Symfony **8.x** requires PHP **8.4+** (Symfony **7.x** runs on PHP 8.2+).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.1.

For upgrade steps from 3.0.0, see [UPGRADING](UPGRADING.md).

---

## [3.0.0] - 2026-07-01

### Changed

- **Breaking:** Minimum **PHP 8.2** (was 8.1). `composer.json` `require.php` and `config.platform.php` updated accordingly.
- **Breaking:** Minimum **Symfony 7.0** (was 6.1+). Symfony component constraints are now `^7.0 || ^8.0` only; Symfony 6.x is no longer supported.
- **CI:** Test matrix aligned with new minimums — PHP **8.2–8.5** × Symfony **7.0**, **7.4**, **8.0**, **8.1** (Symfony 8.1 cells run on PHP 8.4+ only).
- **Documentation:** README, [INSTALLATION](INSTALLATION.md), [UPGRADING](UPGRADING.md), and PHPStan config updated for PHP 8.2+ and Symfony 7+.

### Fixed

- **AcroForm Python scripts:** Detect missing Python executable via Process exit code **127** (Symfony 7 no longer populates stderr when the command is not found).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 3.0.0.

For upgrade steps from 2.0.x, see [UPGRADING](UPGRADING.md).

---

## [2.0.7] - 2026-07-01

### Added

- **Makefiles:** Standard **`update-deps`** target (REQ-MAKE-008) on the bundle root, demo aggregator, and each Symfony demo — refreshes Composer dependencies via shared `bundles/.scripts/` Makefiles. Root Makefile defines `COMPOSE`, `SERVICE_PHP`, and documents `make update-deps` in `help`.
- **Documentation:** [SPEC-DRIVEN-DEVELOPMENT](SPEC-DRIVEN-DEVELOPMENT.md) — product scope, user stories, and `REQ-*` traceability for maintainers; cross-linked from [ENGRAM](ENGRAM.md) and the root README.
- **GitHub:** CodeRabbit configuration (`.coderabbit.yaml`, workflow) for optional automated PR review.

### Changed

- **CI:** Test matrix extended to Symfony **7.4** and **8.1** (PHP 8.1–8.5; exclusions for incompatible PHP/Symfony pairs).
- **Demos:** Refreshed `composer.lock` for the bundle root and Symfony **7** / **8** demos after dependency update; regenerated `config/reference.php` where applicable.
- **Demo (Symfony 8):** Symfony Flex `extra.symfony.require` updated from **`8.0.*` to `8.1.*`** so `composer update` resolves Symfony **8.1.x** when Composer’s security audit blocks unmaintained 8.0.x ranges.
- **README:** Symfony compatibility badge aligned with supported ranges (6.0+, 7.4+, 8.0+, 8.1+).

### Fixed

- **Makefiles:** `make update-deps` failed with `exec: -T: not found` because `COMPOSE` and `SERVICE_PHP` were undefined before including the shared update-deps Makefile; demo Makefiles had the same issue (`run: not found`). Duplicate `ensure-up` target in demo Makefiles removed (Make warnings).

### Developer

- CHANGELOG, UPGRADING, RELEASE checklist, and SPEC-DRIVEN-DEVELOPMENT `REQ-*` table updated for 2.0.7.

For upgrade steps from 2.0.6, see [UPGRADING](UPGRADING.md).

---

## [2.0.6] - 2026-05-14

### Changed

- **PHP:** Additional PHP-CS-Fixer alignment across bundle `src/` and tests (no public API changes).
- **Demos:** Refreshed `composer.lock` for Symfony **7** and **8** demos; regenerated `config/reference.php` (Symfony config reference dump).
- **Viewer assets:** Rebuilt `src/Resources/public/js/acroform-editor.js` and `pdf-signable.js` (Vite output).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 2.0.6.

For upgrade steps from 2.0.5, see [UPGRADING](UPGRADING.md).

---

## [2.0.5] - 2026-04-15

### Added

- **PHPStan:** Baseline (`phpstan-baseline.neon`) and `phpstan.neon.dist` updates (e.g. `treatPhpDocTypesAsCertain`).
- **GitHub:** Issue templates, PR template, `SECURITY.md`, `CODEOWNERS`, `FUNDING.yml`, Dependabot adjustments, `sync-releases.yml` workflow; additional workflows `pr-lint.yml` and `stale.yml`; Copilot instructions for contributors.
- **Scrutinizer:** `.scrutinizer.yml` for external code quality integration.
- **Documentation:** [DEMO-FRANKENPHP](DEMO-FRANKENPHP.md), [ENGRAM](ENGRAM.md).
- **QA:** Expanded Python pytest coverage under `.scripts/test/`; helper scripts `.scripts/php-coverage-percent.sh` and `.scripts/ts-coverage-percent.sh`.

### Changed

- **Repository layout:** Maintenance scripts moved from `scripts/` to **`.scripts/`** (translation validation, PoC, Python helpers). `composer validate-translations` and Make targets use the new paths. **Contributors:** update any automation or docs that still reference `scripts/`.
- **Tests:** PHPUnit organized into `tests/Unit` and `tests/Integration`; TypeScript/Vite/Vitest config tweaks; Vitest tests live under `src/Resources/assets/` next to the TS sources.
- **Demos (Symfony 7 & 8):** Docker/Caddy dev flow (`Caddyfile.dev`), `.env.example`, demo bundle config and dev Twig packages, AcroForm controller/menu updates; nginx demo configs removed in favour of Caddy.
- **Makefile / demo Makefiles:** Additional targets (coverage helpers, pytest against `.scripts/test`, PoC path).
- **README:** Coverage and tooling notes updated.
- **PHP:** PHP-CS-Fixer pass and PHPStan-oriented type/docblock adjustments (controllers, forms, models, events, AcroForm).
- **Composer (root):** Lock file refreshed with current dev tooling.

### Demo (Symfony 7)

- **Symfony Flex:** `extra.symfony.require` updated from **`7.0.*` to `7.4.*`** so `composer update` can resolve Symfony **7.4.x** when Composer’s security audit blocks unmaintained 7.0.x ranges (see Symfony security advisories).

### Documentation

- **README:** Configuration snippet clarifies `example_pdf_url` (matches `Configuration.php`: sample public PDF unless set to `''`). Demos section distinguishes **dev** (`Caddyfile.dev`) vs production Caddyfile; links to the full config reference.
- **Paths:** [INSTALLATION](INSTALLATION.md), [TESTING](TESTING.md), [ACROFORM_BACKEND_EXTENSION](ACROFORM_BACKEND_EXTENSION.md), and `.scripts/PoC/README.md` now refer to **`.scripts/`** instead of `scripts/`.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 2.0.5.
- Removed accidentally tracked Python `__pycache__` files; ignore rules extended so they are not committed again.

For upgrade steps from 2.0.4, see [UPGRADING](UPGRADING.md).

---

## [2.0.4] - 2026-03-02

### Changed

- **PHP-CS-Fixer:** Refined rules to align with PSR-12 and Symfony coding standards.
- **Docker:** Root and demo Dockerfiles updated to PHP 8.2 Alpine; added dependencies for development and testing.
- **Demos:** Symfony 7 and 8 demos now serve over HTTP by default (Caddyfile updated) to simplify local development; Makefiles enhanced with commands for restarting containers, building images, and running tests; added README files with quick start instructions for each demo.
- **CI:** Simplified GitHub Actions workflow (ci.yml).

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 2.0.4.

For upgrade steps from 2.0.3, see [UPGRADING](UPGRADING.md).

---

## [2.0.3] - 2026-02-16

### Changed

- **Packagist:** Removed `repository` from `composer.json` so `composer validate --strict` passes when publishing the package. No impact on installs; Packagist uses the repo URL from package registration.

For upgrade steps from 2.0.2, see [UPGRADING](UPGRADING.md).

---

## [2.0.2] - 2026-02-16

### Added

- **Routes:** Comment in `Resources/config/routes.yaml` with a copy-paste example for the app’s `config/routes.yaml` (resource + prefix), reducing friction on first install.
- **Proxy URL allowlist validation (dev):** `ProxyUrlAllowlistValidationPass` runs at container compile when `kernel.debug` is true; validates regex patterns (entries starting with `#`) in `proxy_url_allowlist` and triggers `E_USER_WARNING` if a pattern is invalid. Does not run in production.
- **Tests:** Broader coverage: `ProxyUrlValidator` (SSRF: empty host, private ranges 10.x/192.168.x/169.254.x, IPv6 link-local/loopback; allowlist: empty pattern skip, no-match returns false, invalid regex with/without logger). `DependencyCheckListener` cache (reuses request attribute, does not call checker again). `NowoPdfSignableBundle::build()` registers the compiler pass. `CheckDependenciesCommand` output with warnings when not strict. `SignatureCoordinatesModel::fromArray` skips non-array box items. `Configuration` acroform `label_mode`, `font_sizes`, `font_families` defaults and overrides. New `ProxyUrlAllowlistValidationPassTest` for the compiler pass.
- **Test groups:** `DependencyCheckerTest::testCheckWhenBundlePublicDirMissingAddsWarning` and `testCheckRequiredExtensionsInFailureMessageWhenMissing` marked with `@group integration` so CI can exclude them with `--exclude-group integration` if needed.

### Changed

- (None.)

### Fixed

- **ProxyUrlValidator (SSRF):** When `parse_url($url, PHP_URL_HOST)` returns `false` (e.g. malformed URL like `http:///path`), the validator no longer passes it to `strtolower()`; invalid or missing host is now treated as blocked. IPv6 literal hosts in URLs (e.g. `http://[::1]/` or `http://[fe80::1]/`) are normalized (brackets stripped) and link-local (`fe80:`) is blocked via an early string check so SSRF blocking works in all environments.

### Documentation

- **Documentation:** Added “Estado de las mejoras (seguimiento)” table tracking implementation of review suggestions (routes, allowlist validation, integration group).

For upgrade steps from 2.0.1, see [UPGRADING](UPGRADING.md).

---

## [2.0.1] - 2026-02-16

### Added

- **Tests:** More coverage for PDF.js loader (`getWorkerUrl` absolute URL conversion, protocol-relative and empty-string handling, `querySelector` fallback when `currentScript` is null; `getPdfJsLib` CDN path). PHP test for default `pdfjs_worker_url` null in `SignatureCoordinatesType`. Extra `url-and-scale` tests (empty proxy, `getScaleForFitPage` with null container).

### Changed

- **PDF.js worker:** Default worker asset is now **`pdf.worker.min.js`** (was `pdf.worker.min.mjs`) so typical servers serve it with `Content-Type: application/javascript`, avoiding “Failed to fetch dynamically imported module” and “Setting up fake worker” in development. Theme and loader default to `bundles/nowopdfsignable/js/pdf.worker.min.js`. Vite build copies the worker from `node_modules/pdfjs-dist/build` to the output dir; `copy-worker` script and `postinstall` still output the same file for installs without a full build.
- **Worker URL resolution:** Relative worker URLs are converted to absolute (using `window.location.origin`) so the worker loads correctly in SPAs and when the script is served from a different base. Fallback: when `document.currentScript` has no `src` (e.g. lazy-loaded script), the loader looks for a script tag with `src` containing `pdf-signable.js` or `acroform-editor.js` and derives the worker path from it.

### Fixed

- **Translations:** Added missing AcroForm editor modal keys to 10 locales (ca, cs, de, fr, it, nl, pl, pt, ru, tr): `acroform_editor.modal_create_if_missing`, `modal_field_name`, `modal_field_name_placeholder`, `modal_hidden`, `modal_max_len`, `modal_max_len_placeholder`. Ensures `make validate-translations` passes.
- **Turkish (tr) YAML:** Fixed invalid escape in single-quoted strings (`PDF\'deki` → `"PDF'deki alan adı"`) so the file parses correctly.

### Documentation

- [USAGE](USAGE.md): Default worker asset and MIME-type note for “Setting up fake worker” / “Failed to fetch dynamically imported module”.

For upgrade steps from 2.0.0, see [UPGRADING](UPGRADING.md).

---

## [2.0.0] - 2026-02-16

### Breaking

- **Configuration structure:** Signature config must be under the `signature` node (global box options + `configs` by alias). AcroForm config must be under a single `acroform` node (replacing `acroform_editor` and `acroform_configs`). Container parameters are renamed: `nowo_pdf_signable.default_box_*`, `.configs` → `nowo_pdf_signable.signature.*`; `nowo_pdf_signable.acroform_editor.*`, `nowo_pdf_signable.acroform_configs` → `nowo_pdf_signable.acroform.*`, `nowo_pdf_signable.acroform.configs`. See [UPGRADING](UPGRADING.md) for migration steps and examples.

### Added

- **Signature config under `signature` node:** Global box defaults and named configs by alias (default alias `default`). Use form option `config: 'alias'` to apply. Container parameters: `nowo_pdf_signable.signature.*` and `nowo_pdf_signable.signature.configs`. See [UPGRADING](UPGRADING.md).
- **AcroForm config under single `acroform` node:** Replaces `acroform_editor` and `acroform_configs`. Platform options, editor defaults, `default_config_alias`, and `configs` by alias. Container parameters: `nowo_pdf_signable.acroform.*` and `nowo_pdf_signable.acroform.configs`. See [UPGRADING](UPGRADING.md).
- **AcroForm editor translations**: All UI strings in the AcroForm editor panel (demo templates) are now translatable. New translation keys under `acroform_editor.*` (domain `NowoPdfSignableBundle`): page title, config header, form errors intro, close aria, panel title, draft intro (with HTML), document key label/placeholder, fields label, fields from PDF, refresh button, draft label/placeholder/title, load/save/clear buttons. Translations added for all 12 locales (EN, ES, FR, DE, CA, IT, NL, PT, CS, PL, RU, TR). Demo templates `acroform_editor.html.twig` (Symfony 7 and 8) use `|trans({}, 'NowoPdfSignableBundle')` for every user-facing string.
- **AcroForm editor config (Type)**: New options under the **`acroform`** node to control the edit-field modal from the bundle config:
  - `label_mode` (`'input'` \| `'choice'`): label as free text or select with predefined options plus "Other".
  - `label_choices` (string[]): list of label options when `label_mode` is `'choice'` (each entry: string or `"value|Label"`).
  - `label_other_text` (string): text for the "Other" option in the label select (default `'Other'`).
  - `show_field_rect` (bool, default `true`): when `false`, the coordinates (rect) input is hidden in the edit-field modal.
  - `font_sizes` (int[]): allowed font sizes in pt; empty = number input (1–72); non-empty = select with these values.
  - `font_families` (string[]): allowed font families; empty = built-in list; non-empty = select with these options (each entry: string or `"value|Label"`).
  See [CONFIGURATION](CONFIGURATION.md) and [ACROFORM](ACROFORM.md).
- **Demo — AcroForm section**: New dedicated "AcroForm" section in the demo nav and home index (Symfony 7 and 8) with six demos: AcroForm editor (default), AcroForm editor — Label as dropdown, AcroForm editor — Coordinates hidden, AcroForm editor — Custom font options, AcroForm editor — All options, AcroForm editor (min field size 24 pt).
- **AcroForm apply — font family in PDF**: The edit-field modal allows editing font size and font family for text/textarea fields. These values are now sent in the patch payload when applying to the PDF; `AcroFormFieldPatch` includes `fontFamily`; the Python apply script (`apply_acroform_patches.py`) sets the default appearance (/DA) with both font size and family, mapping common names (Arial, Helvetica, Times New Roman, Courier New, sans-serif, serif, monospace) to standard PDF fonts. See [ACROFORM_BACKEND_EXTENSION](ACROFORM_BACKEND_EXTENSION.md) and [ACROFORM](ACROFORM.md).

### Changed

- (None.)

### Fixed

- (None.)

### Documentation

- **Unified AcroForm docs:** Single [ACROFORM](ACROFORM.md) guide; [ACROFORM_FLOWS](ACROFORM_FLOWS.md) for flow diagrams; [ACROFORM_BACKEND_EXTENSION](ACROFORM_BACKEND_EXTENSION.md) for backend. Removed redundant ACROFORM_EDITOR.md and ACROFORM_EDITOR_UX.md.
- **Documentation in English:** [README](../README.md), [ACROFORM](ACROFORM.md), [ACROFORM_FLOWS](ACROFORM_FLOWS.md), and [EVENTS](EVENTS.md) frontend section translated to English; [ROADMAP](ROADMAP.md) updated with AcroForm section and doc links.
- **Code comments in English:** Spanish comments in `src/Resources/assets/acroform-editor.ts`, `src/Resources/assets/pdf-signable.scss`, and `scripts/PoC/run_poc.py` translated to English.

For upgrade steps from 1.5.x, see [UPGRADING](UPGRADING.md).

---

## [1.5.4] - 2026-02-11

### Added

- **Show AcroForm option** (`show_acroform`): Form option (default `true`) to draw an outline overlay over **AcroForm/PDF form fields** so they are visible in the viewer. Uses PDF.js `getAnnotations()`; outlines are non-interactive (clicks still add signature boxes). Set `show_acroform: false` to hide them. See [USAGE](USAGE.md) and [STYLES](STYLES.md) (`.pdf-annotation-layer`, `.acroform-field-outline`).
- **Demo**: Recipe and demo named configs (`default`, `fixed_url`) and demo base options include `show_acroform: true` by default.

### Changed

- **Default configs**: Recipe example and demo configs (Symfony 7 and 8) set `show_acroform: true` in named configs and in the demo form base options so AcroForm fields are visible by default everywhere.

### Developer

- CHANGELOG, UPGRADING, RELEASE checklist updated for 1.5.4.

For upgrade steps from 1.5.3, see [UPGRADING](UPGRADING.md).

---

## [1.5.3] - 2026-02-10

### Added

- **Extended debug logging**: When `nowo_pdf_signable.debug` is `true`, the viewer script now logs more detail to the browser console to help detect template/override issues: DOM resolution (widget, boxes list, prototype, key elements), overlay updates (box item count, missing page/coordinate fields, missing overlay container per page), add box (empty prototype, missing root or page/coordinate inputs), remove box (index and remaining count; warning if clicked item is not a direct box-item), signature pads init (canvas count; warnings when box item or signature-data input is missing), and PDF DOM built (pages and overlay containers). See [CONFIGURATION](CONFIGURATION.md) for the `debug` option.

### Fixed

- **Box item fallback**: The script finds box rows by `[data-pdf-signable="box-item"]` with fallback to `.signature-box-item`, so overridden themes that only use the class (e.g. `.signature-box-item`) without the attribute still work and overlays are drawn correctly. [USAGE](USAGE.md) notes the fallback.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 1.5.3.

For upgrade steps from 1.5.2, see [UPGRADING](UPGRADING.md).

---

## [1.5.2] - 2026-02-10

### Added

- **Workflow documentation**: [WORKFLOW.md](WORKFLOW.md) with Mermaid diagrams for architecture, page load and init, load PDF, add signature box, drag/resize overlay, coordinate sync, and form submit. Linked from [USAGE](USAGE.md) and [README](../README.md).
- **Data attributes for overrides**: The viewer script finds elements by `data-pdf-signable` attributes (e.g. `data-pdf-signable="widget"`, `"page"`, `"x"`) instead of CSS classes, so you can change or remove classes in overridden templates for styling without breaking the JS. Form types and theme add these attributes; [USAGE](USAGE.md) documents the full table and override notes.
- **Recipe**: `.symfony/recipe` config file is a complete example with all options commented and explained in English.

### Changed

- **Override form theme**: [USAGE](USAGE.md) now explains that if the overridden form theme is not applied (form fields still from bundle), add the theme explicitly in `config/packages/twig.yaml` under `form_themes` so Twig uses your overridden template.

### Fixed

- **Widget init**: Script finds the widget by `[data-pdf-signable="widget"]` with fallback to `.nowo-pdf-signable-widget`, so overridden themes that do not add the attribute still work.
- **Page field on add box**: When the page field is an input and the template override omits the expected class, the script now finds it by `[data-pdf-signable="page"]` or by input/select whose `name` ends with `[page]`, so the page number is set correctly when clicking on the PDF.
- **Mermaid diagrams**: [WORKFLOW.md](WORKFLOW.md) sequence diagram labels simplified (no commas or special characters in arrow text) so Mermaid parsers accept them.

### Developer

- CHANGELOG, UPGRADING, and RELEASE checklist updated for 1.5.2.

For upgrade steps from 1.5.1, see [UPGRADING](UPGRADING.md).

---

## [1.5.1] - 2026-02-11

### Fixed

- **Named config merge order**: When using a named config (e.g. `config: 'fixed_url'`), the named config now **overrides** the form type’s resolver defaults. Previously the merge order was reversed, so options like `url_field: false`, `show_load_pdf_button: false`, `unit_field: false`, and `origin_field: false` from the YAML config were overwritten by the defaults and had no effect. If you use a named config with these options set to `false`, they now apply correctly (URL row, Load PDF button, and unit/origin selectors are hidden).
- **Form theme visibility**: The Twig form theme now evaluates `url_field`, `show_load_pdf_button`, `unit_field`, and `origin_field` so that when they are `false` (or the string `'false'`), the corresponding UI is hidden. View options are passed as strict booleans from `buildView` for consistent behaviour.

### Changed

- **Demo**: The Symfony 7 and 8 demos’ Makefile forces `vendor/nowo-tech/pdf-signable-bundle` to be a **symlink** to the mounted repo (`/var/pdf-signable-bundle`) after `composer install`, so the container always uses the live bundle code. Path repository in the demos’ `composer.json` has `"options": {"symlink": true}`.

### Developer

- **Tests**: New test `SignatureCoordinatesTypeTest::testNamedConfigWithHiddenFieldsOverridesDefaults` ensures that a named config with `url_field`, `show_load_pdf_button`, `unit_field`, and `origin_field` set to `false` overrides resolver defaults in both form building and view options. Preset `fixed_url` added to the test form factory. [TESTING](TESTING.md) updated (121 tests, coverage note for named config merge).

For upgrade steps from 1.5.0, see [UPGRADING](UPGRADING.md).

---

## [1.5.0] - 2026-02-10

### Added

- **Guides and grid**: Form options **`show_grid`** (default `false`) and **`grid_step`** (e.g. `5` in form unit). When `show_grid` is true, a grid overlay is drawn on each page in the viewer (canvas above PDF, below signature overlays) to help align boxes; coordinates are unchanged. See [USAGE](USAGE.md) and [STYLES](STYLES.md) (`.pdf-grid-overlay`).
- **Viewer lazy load**: Form option **`viewer_lazy_load`** (default `false`). When `true`, PDF.js and the signable script are not loaded at page bottom; a small inline script uses **IntersectionObserver** and loads them when the widget enters the viewport. Useful for long pages with multiple widgets. See [USAGE](USAGE.md).
- **Advanced signing (structure and extension points)**: Bundle now provides structures and events for PKI/PAdES, timestamp, audit trail, and batch signing without adding third-party dependencies. Your app adds keys, TSA URL, and signing service. See [SIGNING_ADVANCED](SIGNING_ADVANCED.md).
  - **Audit**: Config `audit.fill_from_request` (default `true`) merges `submitted_at`, `ip`, `user_agent` into the model before dispatch. **`AuditMetadata`** class with recommended keys (`tsa_token`, `user_id`, etc.). Config placeholders **`tsa_url`** and **`signing_service_id`** (bundle does not call them; use in listeners).
  - **Events**: **`BATCH_SIGN_REQUESTED`** (when form is submitted with “Sign all”, `batch_sign=1`); **`PDF_SIGN_REQUEST`** (when your code requests a digital signature; listener can set response). See [EVENTS](EVENTS.md).
  - **Batch signing**: Form option **`batch_sign_enabled`** shows a “Sign all” button; your listener subscribes to `BATCH_SIGN_REQUESTED` to perform the actual signing.
- **Single inclusion of CSS and JS per request**: When multiple `SignatureCoordinatesType` widgets are rendered on the same page, the form theme includes the PDF viewer CSS (`pdf-signable.css`), PDF.js, and `pdf-signable.js` only once. A new Twig extension (`NowoPdfSignableTwigExtension`) exposes `nowo_pdf_signable_include_assets()` used by the theme. See [USAGE](USAGE.md) and [STYLES](STYLES.md).
- **Demo**: "Guides and grid" and "Viewer lazy load" demo pages (19 demos in total); sidebar and offcanvas highlight the current route; home index lists all demos including the new two.

### Changed

- **Larger resize and rotate handles**: Corner resize handles on signature box overlays are now 12×12 px (was 8×8 px); the rotation handle is 16×16 px (was 12×12 px) for easier grabbing. See [STYLES](STYLES.md).

### Fixed

- **Rotated signature boxes**: Drag constraints now use the axis-aligned bounding box of the rotated rectangle, so boxes can be moved flush to all page edges (left, right, top, bottom) at any rotation angle (e.g. -90°, 45°). Previously, rotated boxes could not be placed against the left (and sometimes top) edge.

### Developer

- **Tests**: `NowoPdfSignableTwigExtensionTest` covers `nowo_pdf_signable_include_assets()` (true once per request, then false; no request → always true). `BatchSignRequestedEventTest` and `PdfSignRequestEventTest` added; `PdfSignableEventsTest` extended with `BATCH_SIGN_REQUESTED` and `PDF_SIGN_REQUEST` constants.
- **Documentation**: [CONTRIBUTING](CONTRIBUTING.md) documents form theme assets and the Twig function for overriders. [TESTING](TESTING.md) updated with current coverage summary (120 tests) and exclusion of `PdfSignableEvents.php`.
- **Coverage**: `PdfSignableEvents.php` excluded from coverage (constants only); phpunit.xml.dist and TESTING.md updated.

For upgrade steps from 1.4.x, see [UPGRADING](UPGRADING.md).

---

## [1.4.1] - 2026-02-09

### Fixed

- **Translations**: Added `signing.consent_label` and `signing.consent_required` to all locales (CA, CS, DE, FR, IT, NL, PL, PT, RU, TR). Fixed YAML escaping in Catalan, French and Italian (single quotes in single-quoted strings).
- **Tests**: `SignatureCoordinatesTypeTest::testEnableSignatureCaptureAndDisclaimerPassedToView` no longer submits the same form twice; uses a separate form instance for the null-consent assertion to avoid `AlreadySubmittedException`.

---

## [1.4.0] - 2026-02-09

### Added

- **Signing in boxes**: Draw or upload a signature image per box. Options `enable_signature_capture` (draw pad) and `enable_signature_upload` (file input); image stored in `SignatureBoxModel::signatureData` and shown in the PDF overlay. See [USAGE](USAGE.md#signing-in-boxes-draw-or-image).
- **Legal disclaimer**: `signing_legal_disclaimer` and `signing_legal_disclaimer_url` form options to show a notice above the viewer (e.g. “simple signature, not qualified”). See [USAGE](USAGE.md#legal-disclaimer).
- **Consent checkbox**: `signing_require_consent` (default `false`) and `signing_consent_label`. When `true`, a required checkbox is shown; value in `SignatureCoordinatesModel::getSigningConsent()`. Translations: `signing.consent_label`, `signing.consent_required` (EN, ES).
- **Timestamp per box**: `SignatureBoxModel::getSignedAt()` / `setSignedAt()` (ISO 8601). Set by the frontend when the user draws or uploads; backend can overwrite with server time for stronger evidence. Exported in `toArray()` / `fromArray()` as `signed_at`.
- **Audit metadata**: `SignatureCoordinatesModel::getAuditMetadata()` / `setAuditMetadata()` (e.g. `signed_at`, `ip`, `user_agent`) for evidence; included in `toArray()`. See [USAGE](USAGE.md#making-the-signature-more-legally-robust).
- **Signing-only mode** (`signing_only`): When `true`, each box row shows only the **box name** (read-only) and the **signature capture** (draw/upload); coordinate fields and unit/origin are hidden (values still submitted). Use for predefined boxes where the user only signs. See [USAGE](USAGE.md).
- **Signature pad improvements**: Canvas resized to display size with `devicePixelRatio` for sharp rendering; smooth strokes via `quadraticCurveTo`; **pressure-sensitive line width** (1–6 px) on touch (`Touch.force`) and mouse (`MouseEvent.pressure`) when supported. Signature capture row uses full form width.
- **Demo**: “Signing options (AutoFirma, legal)” info page with links to AutoFirma, bundle roadmap (eIDAS/qualified), and USAGE; all demo texts in English.
- **Demo layout**: Burger menu replaced by a **sidebar (aside)** with all demo links (By configuration, Define areas, Signing, Bundle route); on small screens a “Demos” button opens an offcanvas with the same nav.

### Changed

- **Demo**: All demo UI copy is in English. Sidebar and offcanvas list all demo pages; predefined sign-only demo uses `signing_only: true` (name + signature only, no coordinate fields).

### Fixed

- **TypeScript**: `MouseEvent.pressure` access fixed for strict DOM types (cast to `MouseEvent & { pressure?: number }`).

### Developer

- **Tests**: `SignatureCoordinatesTypeTest` asserts `signing_only` default and when true; consent checkbox submit uses `'1'`/`null`. `SignatureBoxModelTest` and `SignatureCoordinatesModelTest` cover `signedAt`, `signingConsent`, `auditMetadata` and toArray/fromArray.

For upgrade steps from 1.3.x, see [UPGRADING](UPGRADING.md).

---

## [1.3.0] - 2026-02-09

### Added

- **PDF viewer zoom**: Toolbar with **zoom out** (−), **zoom in** (+) and **fit width** (translated). PDF loads by default at fit-to-width; zoom range 0.5×–3×. Toolbar appears in the top-right of the viewer when a PDF is loaded. See [USAGE](USAGE.md).
- **Debug option** (`nowo_pdf_signable.debug`): When `true`, the frontend emits `console.log` / `console.warn` in the browser (e.g. PDF load, add/remove box). Default `false`. See [CONFIGURATION](CONFIGURATION.md).
- **Translations**: Zoom toolbar labels (`js.zoom_in`, `js.zoom_out`, `js.zoom_fit`) in all supported languages (EN, ES, FR, DE, IT, PT, TR, CA, CS, NL, PL, RU).

### Changed

- **Viewer**: Initial PDF scale is always fit-to-width (unchanged behaviour; ResizeObserver also uses fit-to-width on resize).

### Fixed

- (None in this release.)

### Developer

- **Tests**: `ConfigurationTest` now covers `debug` default and override.

For upgrade steps from 1.2.x, see [UPGRADING](UPGRADING.md).

---

## [1.2.0] - 2026-02-10

### Added

- **Optional rotation** (`enable_rotation`): form option (default `false`). When `true`, each box has an **angle** field (degrees) and the viewer shows a **rotate handle** above each overlay; when `false`, the angle field is not rendered and boxes are not rotatable. See [USAGE](USAGE.md).
- **Default values per box name** (`box_defaults_by_name`): form option to pre-fill width, height, x, y, angle when the user selects a name (dropdown or input). See [USAGE](USAGE.md) and [ROADMAP](ROADMAP.md).
- **Demos**: added rotation, defaults-by-name, and allow-overlap demo pages (16 demo pages in total for Symfony 7 and 8).

### Fixed

- **CI**: translation validation step now runs after `composer install` so `vendor/autoload.php` exists (fixes failure in GitHub Actions).

For upgrade steps from 1.1.x, see [UPGRADING](UPGRADING.md).

---

## [1.1.0] - 2026-02-10

### Added

- **Page restriction** (`allowed_pages`): form option to limit which pages boxes can be placed on; page field becomes a dropdown. See [USAGE](USAGE.md).
- **Proxy URL allowlist** (`proxy_url_allowlist`): bundle config to restrict which URLs the proxy can fetch (substring or regex). See [CONFIGURATION](CONFIGURATION.md) and [SECURITY](SECURITY.md).
- **Box order** (`sort_boxes`): form option to sort boxes by page, then Y, then X on submit.
- **Non-overlapping boxes** (`prevent_box_overlap`): default is now `true`; validation on submit and **frontend enforcement** (drag/resize that would overlap is reverted and a translated message is shown). Set to `false` to allow overlapping boxes.
- **Translations**: added CA, CS, NL, PL, RU (12 languages total: EN, ES, FR, DE, IT, PT, TR, CA, CS, NL, PL, RU).
- **Translation validation**: `scripts/validate-translations-yaml.php` now checks that all translation files have the same keys as the reference (English) file; `composer validate-translations` runs it.
- **Demos**: added page restriction, sorted boxes, no-overlap, and latest features (combined) demos (13 demo pages in total for Symfony 7 and 8).

### Changed

- **SECURITY**: Proxy no longer leaks exception messages to the client on 502/errors; SSRF mitigation blocks private/local URLs before fetch. Success flash in demos shows coordinates as an HTML list (user names escaped); see [SECURITY](SECURITY.md).
- **`prevent_box_overlap`** default changed from `false` to `true`. If you relied on overlapping boxes being allowed by default, set `'prevent_box_overlap' => false` when adding the form type. See [UPGRADING](UPGRADING.md).

### Compatibility

- PHP 8.1+
- Symfony 6.1+, 7.x, 8.x.

---

## [1.0.0] - 2026-02-09

First stable release.

### Added

- **Form types**
  - `SignatureCoordinatesType`: form field that renders a PDF viewer and lets users define signature boxes by click; submits `SignatureCoordinatesModel` (pdfUrl, unit, origin, signatureBoxes).
  - `SignatureBoxType`: child type for a single signature box; submits `SignatureBoxModel` (name, page, x, y, width, height). Name as text or dropdown (`name_mode: choice`); first choice pre-selected when empty.
- **Models**
  - `SignatureCoordinatesModel`: pdfUrl, unit (mm, cm, pt, px, in), origin (corners), signatureBoxes collection.
  - `SignatureBoxModel`: name, page, x, y, width, height.
- **PDF viewer**
  - Browser-based viewer using PDF.js with overlays for each signature box. Click on the PDF to add a box; drag to move; drag corners to resize.
  - Overlay color by box name (deterministic); disambiguator label when same name on multiple boxes (e.g. `signer_1 (1)`, `signer_1 (2)`).
  - ResizeObserver loop fix: `scrollbar-gutter: stable` and `isReRendering` flag to prevent layout oscillation.
- **Configuration**
  - `nowo_pdf_signable`: `proxy_enabled` for external PDFs (avoids CORS), `example_pdf_url` for form preload, optional `configs` (named presets).
- **Named configurations**
  - Define preset options in `nowo_pdf_signable.signature.configs` and reference with form option `config: 'name'`. See [CONFIGURATION.md](CONFIGURATION.md) and [USAGE.md](USAGE.md).
- **Optional proxy**
  - Route and controller to proxy external PDFs (`/pdf-signable/proxy`). Events: `PdfProxyRequestEvent`, `PdfProxyResponseEvent`. See [EVENTS.md](EVENTS.md).
- **Form theme**
  - Twig form theme for the signature coordinates widget (full widget: PDF + boxes). Reusable `SignatureBoxType` layout.
- **Frontend assets**
  - Vite + TypeScript entry (`src/Resources/assets/signable-editor.ts`). Built file at `Resources/public/js/pdf-signable.js`. Form submits as normal POST; JS re-indexes collection before submit.
- **Validation**
  - Required box name (`NotBlank` on `SignatureBoxType`). `unique_box_names`: `true` (all unique), `false` (no check), or array (e.g. `['signer_1', 'witness']`) for per-name uniqueness. See [USAGE.md](USAGE.md).
- **Events**
  - `SignatureCoordinatesSubmittedEvent` (after valid form submit), `PdfProxyRequestEvent` (before proxy fetch), `PdfProxyResponseEvent` (after proxy fetch). See [EVENTS.md](EVENTS.md).
- **Translation**
  - EN, ES, FR, DE, IT, PT, TR (e.g. `signature_box_type.name.required`, `signature_boxes.unique_names_message`, `js.alert_submit_error`). Script `scripts/validate-translations-yaml.php` for CI.
- **Demos**
  - Dockerized demos for Symfony 7 and 8 (Bootstrap, Vite, TypeScript). Twelve demo pages: no config, default, fixed_url, overridden, URL as dropdown, limited boxes, same signer multiple, unique per name, page restriction, sorted boxes, no-overlap, predefined boxes. Home and burger menu list all; each page shows configuration in bullets. Flash message with coordinates (plain text).
- **Documentation**
  - README, [INSTALLATION.md](INSTALLATION.md), [CONFIGURATION.md](CONFIGURATION.md), [USAGE.md](USAGE.md), [EVENTS.md](EVENTS.md), [UPGRADING.md](UPGRADING.md), [ROADMAP.md](ROADMAP.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md) (all in `docs/`, English). “Same signer, multiple locations” and backend grouping example in USAGE.

### Changed

- **NotBlank**: Uses named argument `message:` (array form no longer supported in recent Symfony Validator).
- **Makefile**: `make install`, `make assets`, `make validate-translations` run via Docker for consistency.

### Compatibility

- PHP 8.1+
- Symfony 6.1+, 7.x, 8.x.

---

[Unreleased]: https://github.com/nowo-tech/PdfSignableBundle/compare/v3.14.0...HEAD
[3.14.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.14.0
[3.13.4]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.13.4
[3.13.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.13.3
[3.13.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.13.2
[3.13.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.13.1
[3.13.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.13.0
[3.12.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.12.1
[3.12.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.12.0
[3.11.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.11.0
[3.10.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.10.0
[3.9.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.9.2
[3.9.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.9.1
[3.9.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.9.0
[3.8.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.8.1
[3.8.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.8.0
[3.7.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.7.0
[3.6.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.6.0
[3.5.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.5.0
[3.4.6]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.6
[3.4.5]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.5
[3.4.4]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.4
[3.4.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.3
[3.4.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.2
[3.4.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.1
[3.4.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.4.0
[3.3.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.3.0
[3.2.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.2.3
[3.2.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.2.2
[3.2.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.2.1
[3.1.7]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.1.7
[3.0.7]: https://github.com/nowo-tech/PdfSignableBundle/compare/v3.0.6...v3.0.7
[3.0.6]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.6
[3.0.5]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.5
[3.0.4]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.4
[3.0.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.3
[3.0.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.2
[3.0.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.1
[3.0.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v3.0.0
[2.0.7]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.7
[2.0.6]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.6
[2.0.5]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.5
[2.0.4]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.4
[2.0.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.3
[2.0.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.2
[2.0.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.1
[2.0.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v2.0.0
[1.5.4]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.5.4
[1.5.3]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.5.3
[1.5.2]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.5.2
[1.5.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.5.1
[1.5.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.5.0
[1.4.1]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.4.1
[1.4.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.4.0
[1.3.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.3.0
[1.2.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.2.0
[1.1.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.1.0
[1.0.0]: https://github.com/nowo-tech/PdfSignableBundle/releases/tag/v1.0.0
