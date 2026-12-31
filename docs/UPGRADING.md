# Upgrade Guide

This guide explains how to upgrade the PdfSignable Bundle between versions. For a list of changes in each version, see [CHANGELOG.md](CHANGELOG.md).

**Note:** Version **3.0.8** adds CSRF enforcement on AcroForm mutating AJAX endpoints. Custom clients must send a CSRF token. See [Upgrading to 3.0.8 (AcroForm CSRF)](#upgrading-to-308-acroform-csrf).

**Note:** Version **3.0.7** adds `proxy_url_allowlist_required`, named asset package `nowo_pdf_signable`, and HTTP/process timeouts. See [Upgrading to 3.0.7](#upgrading-to-307).

**Note:** Version **3.0.6** renames the Twig namespace to `@NowoPdfSignableBundle` and the translation domain to `NowoPdfSignableBundle` (REQ-I18N-003). See [Upgrading to 3.0.6](#upgrading-to-306-2026-07-22).

**Note:** Version **3.0.0** raises minimum **PHP to 8.2** and **Symfony to 7.0** (Symfony 6.x and PHP 8.1 are no longer supported). If you are on 2.0.x with PHP 8.1 or Symfony 6.x, read [Upgrading to 3.0.0](#upgrading-to-300-2026-07-01) before updating.

Version **2.0.0** is a **breaking** release for configuration: the YAML structure changes (signature under `signature`, AcroForm under a single `acroform` node). If you are on 1.5.x or earlier, read the [Upgrading to 2.0.0](#upgrading-to-200-2026-02-16) section before updating.

## Table of contents

- [Unreleased](#unreleased)
- [To 3.14.0](#to-3140)
- [To 3.13.4](#to-3134)
- [To 3.13.3](#to-3133)
- [To 3.13.2](#to-3132)
- [To 3.13.1](#to-3131)
- [To 3.13.0](#to-3130)
- [To 3.12.1](#to-3121)
- [To 3.12.0](#to-3120)
- [To 3.11.0](#to-3110)
- [To 3.10.0](#to-3100)
- [To 3.9.2](#to-392)
- [To 3.9.1](#to-391)
- [To 3.9.0](#to-390)
- [To 3.8.1](#to-381)
- [To 3.8.0](#to-380)
- [To 3.7.0](#to-370)
- [To 3.6.0](#to-360)
- [To 3.5.0](#to-350)
- [To 3.4.6](#to-346)
- [To 3.4.5](#to-345)
- [To 3.4.4](#to-344)
- [To 3.4.3](#to-343)
- [To 3.4.2](#to-342)
- [To 3.4.1](#to-341)
- [To 3.4.0](#to-340)
- [To 3.3.0](#to-330)
- [To 3.2.3](#to-323)
- [To 3.2.2](#to-322)
- [To 3.2.1](#to-321)
- [To 3.2.0](#to-320)
- [To 3.1.8](#to-318)
- [From 3.1.6 to 3.1.7](#from-316-to-317)
- [From 3.1.5 to 3.1.6](#from-315-to-316)
- [To 3.1.5](#to-315)
- [To 3.1.4](#to-314)
- [To 3.1.3](#to-313)
- [To 3.1.2](#to-312)
- [To 3.1.1](#to-311)
- [To 3.1.0](#to-310)
  - [Twig Extra Bundle (REQ-TWIG-004)](#twig-extra-bundle-req-twig-004)
  - [Twig-CS-Fixer (maintainers)](#twig-cs-fixer-maintainers)
- [General upgrade process](#general-upgrade-process)
- [Upgrading by version](#upgrading-by-version)
  - [Upgrading to 3.0.8 (AcroForm CSRF)](#upgrading-to-308-acroform-csrf)
  - [Upgrading to 3.0.7](#upgrading-to-307)
  - [Upgrading to 3.0.6 (2026-07-22)](#upgrading-to-306-2026-07-22)
  - [Upgrading to 3.0.5 (2026-07-18)](#upgrading-to-305-2026-07-18)
  - [Upgrading to 3.0.4 (2026-07-16)](#upgrading-to-304-2026-07-16)
  - [Upgrading to 3.0.3 (2026-07-09)](#upgrading-to-303-2026-07-09)
  - [Upgrading to 3.0.2 (2026-07-01)](#upgrading-to-302-2026-07-01)
  - [Upgrading to 3.0.1 (2026-07-01)](#upgrading-to-301-2026-07-01)
  - [Upgrading to 3.0.0 (2026-07-01)](#upgrading-to-300-2026-07-01)
  - [Upgrading to 2.0.7 (2026-07-01)](#upgrading-to-207-2026-07-01)
  - [Upgrading to 2.0.6 (2026-05-14)](#upgrading-to-206-2026-05-14)
  - [Upgrading to 2.0.5 (2026-04-15)](#upgrading-to-205-2026-04-15)
  - [Upgrading to 2.0.4 (2026-03-02)](#upgrading-to-204-2026-03-02)
  - [Upgrading to 2.0.0 (2026-02-16)](#upgrading-to-200-2026-02-16)
  - [Upgrading to 2.0.3 (2026-02-16)](#upgrading-to-203-2026-02-16)
  - [Upgrading to 2.0.2 (2026-02-16)](#upgrading-to-202-2026-02-16)
  - [Upgrading to 2.0.1 (2026-02-16)](#upgrading-to-201-2026-02-16)
  - [Upgrading to 1.5.4](#upgrading-to-154)
  - [Upgrading to 1.5.3](#upgrading-to-153)
  - [Upgrading to 1.5.2](#upgrading-to-152)
  - [Upgrading to 1.5.1](#upgrading-to-151)
  - [Upgrading to 1.5.0](#upgrading-to-150)
  - [Upgrading to 1.4.0](#upgrading-to-140)
  - [Upgrading to 1.4.1](#upgrading-to-141)
  - [Upgrading to 1.3.0](#upgrading-to-130)
  - [Upgrading to 1.2.0](#upgrading-to-120)
  - [Upgrading to 1.1.0](#upgrading-to-110)
  - [Upgrading to 1.0.0](#upgrading-to-100)
  - [Upgrading to a future version (e.g. 2.0.0)](#upgrading-to-a-future-version-eg-200)
- [Troubleshooting](#troubleshooting)
  - [Configuration errors after upgrade](#configuration-errors-after-upgrade)
  - [Form or viewer not working after upgrade](#form-or-viewer-not-working-after-upgrade)
  - [Proxy or PDF loading issues](#proxy-or-pdf-loading-issues)
- [Version compatibility](#version-compatibility)
- [See also](#see-also)

## Unreleased

## To 3.14.0

From **3.13.4**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

Nothing to do when `nowo_pdf_signable.security.allow_unauthenticated` is unset or `false`.

**A literal `allow_unauthenticated: true` with `kernel.debug` off** (`prod`, `staging`, or tests with `APP_DEBUG=0`): the
build stops with `nowo_pdf_signable.security.allow_unauthenticated: true is for local demos and is refused unless
kernel.debug is true`. To keep the pages open to visitors without an account:

```yaml
nowo_pdf_signable:
    security:
        access_roles: [PUBLIC_ACCESS] # needs symfony/security-bundle
```

Without SecurityBundle, set `security.access_checker` to your own `PdfSignableAccessCheckerInterface` service. Nothing
changes when `access_checker` is already set, or when `kernel.debug` is on.

## To 3.13.4

From **3.13.3**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

Nothing to do when `nowo_pdf_signable.security.allow_unauthenticated` is unset, a literal `true` or `false`, or a
`%parameter%` that holds one.

If it is an environment variable (`%env(bool:NAME)%`), directly or through a parameter, the build now stops with
`"nowo_pdf_signable.security.allow_unauthenticated" must be a literal true or false`.

- **With `security.access_checker` set:** your checker decided, and still does. The option had no effect: remove it.
- **Without `access_checker`:** the option counted as `true` whatever the variable said, so the pages, the AcroForm
  endpoints and the proxy were open to everybody. Remove it, or write the value you want in the environment that needs
  it:

```yaml
when@dev:
    nowo_pdf_signable:
        security:
            allow_unauthenticated: true # local demos only
```

Everywhere else access follows `security.access_roles` (default `[ROLE_USER]`, which needs SecurityBundle) or your
`security.access_checker`. If visitors without an account must keep using the pages, set
`security.access_roles: [PUBLIC_ACCESS]`. Clear and warm up the cache of each environment before you deploy.

## To 3.13.3

From **3.13.2**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.13.2

From **3.13.1**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.13.1

From **3.13.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.13.0

From **3.12.1**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.12.1

From **3.12.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.12.0

From **3.11.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.11.0

From **3.10.0**: no configuration change, nothing to migrate now.

```bash
composer require nowo-tech/pdf-signable-bundle:^3.11
```

| Event | Deprecated (removed in 4.0) | Use instead |
|---|---|---|
| `PdfProxyRequestEvent` | `getResponse()` | `hasResponse()`, `getResponseStatusCode()`, `getResponseContent()`, `getResponseHeader()` |

- `getResponse()` keeps working until 4.0 (the bundle's proxy controller still uses it to return the response a
  listener set). A listener that only needs to know whether an earlier listener answered calls `hasResponse()`.
- `getResponseContent()` returns `null` for a streamed or binary-file response set through the deprecated
  `setResponse()`.

## To 3.10.0

From **3.9.2** (`composer update nowo-tech/pdf-signable-bundle`): no configuration change. Additive (REQ-ARCH-001 rules 1 and 3); the deprecated accessors keep working
until 4.0.

```bash
composer require nowo-tech/pdf-signable-bundle:^3.10
```

| Event | Deprecated (removed in 4.0) | Use instead |
|---|---|---|
| `SignatureCoordinatesSubmittedEvent`, `BatchSignRequestedEvent` | `getCoordinates()`, `getRequest()` | `getSubmission()` (immutable `SignatureSubmission`), `getRequestContext()` |
| `PdfSignRequestEvent` | `getCoordinates()`, `getRequest()`, `setResponse()`, `getResponse()` | `getSubmission()`, `getRequestContext()`, `setResult()` / `getResult()` |
| `PdfProxyRequestEvent` | `getRequest()`, `setResponse()` | `getRequestContext()`, `respondWith()` |
| `PdfProxyResponseEvent` | `getRequest()`, `getResponse()`, `setResponse()` | `getRequestContext()`, `getContent()` / `setContent()`, `getStatusCode()`, `setHeader()` |
| `AcroFormModifiedPdfProcessedEvent` | `getRequest()` | `getRequestContext()` |

- `getSubmission()` is a snapshot of the model when called: `toArray()` returns the same array as
  `getCoordinates()->toArray()` (box keys included). It is read-only: a listener that changed the model to alter the
  JSON response of the bundle controller still has to do so through `getCoordinates()` until 4.0.
- `PdfSignRequestEvent` can now be created without a request (`new PdfSignRequestEvent($submission, options: [...])`);
  `getRequest()` then throws a `LogicException` (`hasRequest()` tells).
- The new VOs keep audit metadata, signature images, client IP and user agent outside their properties (no leak in
  dumps); they cannot be cloned or serialized. Use `toArray()` to export.
- Signature data, audit metadata, the JSON response and the order of the events are unchanged.

## To 3.9.2

From **3.9.1**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

No configuration or API change. The shipped assets were rebuilt with the updated front-end dependencies; clear the asset cache (`assets:install`) after updating.

## To 3.9.1

From **3.9.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

`nowo-tech/form-kit-bundle` is now required at `^2.17` (was `^2.16`); update both packages together:

```bash
composer update nowo-tech/pdf-signable-bundle nowo-tech/form-kit-bundle
```

No configuration or template change: the rendered forms are the same. `FormKitFieldTrait` (an internal helper of the bundle form types) is removed; it was never part of the public API.

## To 3.9.0

From **3.8.1**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

- **New required dependency `nowo-tech/form-kit-bundle` (`^2.16`, REQ-TWIG-005 rule 11):** register `Nowo\FormKitBundle\NowoFormKitBundle::class => ['all' => true]` in `config/bundles.php` (Symfony Flex does it on `composer update`). The bundle form types get their field options from FormKit; without the FormKit bundle registered they fail with an uninitialized `FormOptionsMerger`.
- **Form theme through the FormKit profile:** field classes / translation domain of the bundle forms come from `nowo_form_kit.profiles.pdf_signable` (prepended by the bundle; see [CONFIGURATION](CONFIGURATION.md#formkit-profile)). To change them, define that profile in `config/packages/nowo_form_kit.yaml` instead of overriding the field options. Classes set by the types themselves (`form-control-sm`, the `acroform-edit-*` ids the JS reads) are unchanged. `@NowoPdfSignableBundle/form/theme.html.twig` stays registered in `twig.form_themes`; an `acroform/_edit_modal_body.html.twig` override no longer needs `{% form_theme %}`.
- **AcroForm edit modal labels:** the modal fields are now labelled with `acroform_editor.modal_*` translations (domain `NowoPdfSignableBundle`) instead of humanized names (`Control type`, `Max len`…); host translations of those humanized strings in `messages` are no longer used.

## To 3.8.1

From **3.8.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

No action needed when you import `@NowoPdfSignableBundle/Resources/config/routes.yaml` (as documented). If the bundle routes only appeared through Symfony's default `controllers: { resource: routing.controllers }` (Symfony >= 7.3, without prefix), import `routes.yaml` with your prefix: the bundle controllers are no longer registered there (REQ-SF-004 rule 7).

## To 3.8.0

From **3.7.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

- **AcroForm Python scripts moved:** point `acroform.fields_extractor_script`, `acroform.apply_script` and `acroform.process_script` at `%kernel.project_dir%/vendor/nowo-tech/pdf-signable-bundle/src/Resources/scripts/<script>.py` (was `…/pdf-signable-bundle/.scripts/<script>.py`). The old paths are still remapped automatically, but `.scripts/` is no longer shipped and the remap will be removed in 4.0. Runtime Python deps: `pip install -r vendor/nowo-tech/pdf-signable-bundle/src/Resources/scripts/requirements.txt`.
- **AcroForm edit modal is a native `<dialog>`:** if you override `@NowoPdfSignableBundle/acroform/_edit_modal.html.twig`, keep `id="acroform-edit-modal"` on a `<dialog>` root (the legacy Bootstrap `div.modal` override still works through a JS fallback, but REQ-UI-001 requires `<dialog>`). If you override `_edit_modal_body.html.twig`, keep the element ids; adding the `nowo-ui-modal__header` / `__content` / `__actions` classes is recommended. Host CSS that targeted `#acroform-edit-modal.show` or `.acroform-edit-modal-backdrop` should target `#acroform-edit-modal[open]` / `#acroform-edit-modal::backdrop`.

## To 3.7.0

From **3.6.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

- The signature form page (`nowo_pdf_signable_index`) now requires `security.access_roles` like the proxy and the
  AcroForm endpoints. Public signing pages can set `security.access_roles: [PUBLIC_ACCESS]` (granted to everyone by Symfony),
  a custom `access_checker`, or `allow_unauthenticated` (dev only).
- Absolute `pdfUrl` values submitted through the form must match `proxy_url_allowlist` and resolve to public addresses.
- `document_key` values starting with `.` / `-` or containing `..` are rejected (400).
- Reinstall the Python requirements (`pypdf>=6.1`); set `PDF_SIGNABLE_MAX_MEMORY_MB` if 1024 MB is too low for your PDFs.

## To 3.6.0

From **3.5.0**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

**The AcroForm endpoints and the PDF proxy now require access.** New configuration (defaults shown):

```yaml
nowo_pdf_signable:
    security:
        access_roles: [ROLE_USER]   # any one of them; [] denies everybody
        access_checker: null        # or your PdfSignableAccessCheckerInterface service id
        allow_unauthenticated: false # true = everybody (local demos only)
```

- With the defaults, SecurityBundle is required (`composer require symfony/security-bundle`); otherwise the container
  refuses to compile.
- Signing pages that let anonymous visitors use the AcroForm editor or the proxy must set `access_roles` to a role
  those visitors have, provide an `access_checker`, or (demos only) `allow_unauthenticated: true`. Denied requests
  answer 403.
- The signature form page itself is not affected.

## To 3.5.0

From **3.4.6**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

- **Template overrides (REQ-TWIG-005):** `acroform/_edit_modal_body.html.twig` no longer ships the static HTML fallback: when `acroform_edit_form` is not passed, the modal renders `AcroFormFieldEditType` built from the editor config (`nowo_pdf_signable_acroform_edit_form()`), with the same `acroform-edit-*` ids. The form is no longer wrapped in its own form element (`#acroform-edit-form` is now a `div`), which fixes the nested form element inside the editor widget. `acroform/editor_root.html.twig` renders the document key and draft JSON from `AcroFormEditorPanelType` (new optional `acroform_panel_form` variable, built automatically otherwise). Same ids for `acroform-editor.js`. If you override those templates, use the Form views as documented in [ACROFORM.md](ACROFORM.md).

## To 3.4.6

From **3.4.5**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.4.5

From **3.4.4**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.4.4

From **3.4.3**:

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.4.3

From **3.4.2** — Twig coding-standard cleanup; twig-lint in CI

```bash
composer update nowo-tech/pdf-signable-bundle
```

- No breaking changes. No application upgrade steps.

## To 3.4.2

From **3.4.1** — translate the PDF URL label and signing-only box names

```bash
composer update nowo-tech/pdf-signable-bundle
```

- No breaking changes. No application upgrade steps.

## To 3.4.1

From **3.4.0** — security - proxy allowlist path prefixes compared on the normalised path (no dot-segment bypass).

```bash
composer update nowo-tech/pdf-signable-bundle
```

- `proxy_url_allowlist` path-prefix entries now compare against the normalised path: URLs whose `..` / `%2e%2e` segments leave the allowed prefix are rejected (403). No configuration change needed.

## To 3.4.0

From **3.3.0** — fixes - forms keep bound model values, AcroForm endpoints hardened, Symfony >=7.4, direct dependencies declared.

```bash
composer update nowo-tech/pdf-signable-bundle
```

- **Symfony 7.4+ required** (`^7.4 || ^8.0`; was `^7.0`). Upgrade the application to Symfony 7.4 or 8.x first.
- **Form edit behaviour:** `SignatureCoordinatesType` and `AcroFormEditorType` keep the `pdfUrl`, `unit` and `origin` of the model you bind. `pdf_url`, `unit_default` and `origin_default` only initialise a new model (or `null` data, or a model without PDF URL and without boxes). If you relied on the options overriding stored values, set them on the model before creating the form.
- **Error responses:** AcroForm script errors no longer include `detail` (raw stderr/stdout) or script paths unless `kernel.debug` is true. Check the logs in production.
- **`acroform.document_key_mode`** is deprecated and has no effect: remove it from your configuration.
- New optional **`acroform.fields_extractor_command`** (default `python3`) for the fields extractor executable.

## To 3.3.0

From **3.2.3** — security: hardened remote PDF fetching (SSRF, redirects, size limit, forced content type).

```bash
composer update nowo-tech/pdf-signable-bundle
```

- **`proxy_url_allowlist`**: plain entries now match the URL **host** (`example.com` = host + subdomains; `.example.com` = subdomains only; optional path prefix `example.com/pdfs/`), and entries with a scheme are URL prefixes (same scheme, exact host and port, path prefix). Entries that relied on matching a substring elsewhere in the URL must be rewritten (or use an anchored `#regex#`).
- **Remote fetches** (proxy and AcroForm `pdf_url`): hosts that do not resolve, or that have any private/reserved A/AAAA record, are rejected (403). Redirects are still followed (max 5) but each hop must pass the allowlist and SSRF checks. Proxy responses whose body is not a PDF (`%PDF-`) now return 502.
- New `proxy_max_pdf_size` (default 20 MiB) caps proxied downloads; `acroform.max_pdf_size` now also caps `pdf_url` downloads. `/acroform/process` returns 400 for an invalid `document_key` (allowed: `[A-Za-z0-9_.-]`, max 256).

## To 3.2.3

From **3.2.2** — shipped PDF.js assets rebuilt with pdfjs-dist 6.4.299.

```bash
composer update nowo-tech/pdf-signable-bundle
php bin/console assets:install
```

- No bundle API or configuration changes.
- Run `assets:install` (or your asset pipeline) so the rebuilt viewer and `pdf.worker.min.js` are published; clear any CDN/browser cache that pins the old worker.

## To 3.2.2

From **3.2.1** — dependency refresh only.

```bash
composer update nowo-tech/pdf-signable-bundle
```

- No breaking changes. No application upgrade steps.

## To 3.2.1

From **3.2.0** — No application upgrade steps (maintainer/dev dependency bumps and docs only).

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.2.0

From **3.1.8** — proxy URL allowlist required by default.

```bash
composer update nowo-tech/pdf-signable-bundle
php bin/console cache:clear
```

- Default `proxy_url_allowlist_required` is **`true`**. Local demos must set `false` or provide a non-empty `proxy_url_allowlist`. Production Flex recipe still forces `true`.

## To 3.1.8

From **3.1.7** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/pdf-signable-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

## From 3.1.6 to 3.1.7

From **3.1.6** — No application upgrade steps. Patch fixes AcroForm temp-file cleanup for FrankenPHP worker mode with kernel not reset between requests (W-01). See [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md).

```bash
composer update nowo-tech/pdf-signable-bundle
```

## From 3.1.5 to 3.1.6

From **3.1.5** — No application upgrade steps (QA/docs/assets maintainers only: phpstan-frankenphp, English JSDoc, PSR evaluation).

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.5

From **3.1.4** — No application upgrade steps (dev/demo frontend Dependabot bumps only).

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.4

Review Flex recipe `security_nowo_pdf_signable.yaml` after update.

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.3

From **3.1.2** — Review Flex recipe `security_nowo_pdf_signable.yaml` access rules after install/update.

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.2

From **3.1.1** — No application upgrade steps.

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.1

From **3.1.0** — No application upgrade steps. **Demos only:** Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`). Shipped demos are Symfony 8 only (Symfony 6/7 demo apps removed).

```bash
composer update nowo-tech/pdf-signable-bundle
```

## To 3.1.0

From **3.0.8** — Adds required Twig Extra (REQ-TWIG-004) and Twig-CS-Fixer. Register TwigExtraBundle if Flex did not.

```bash
composer update nowo-tech/pdf-signable-bundle
php bin/console cache:clear
```

### Twig Extra Bundle (REQ-TWIG-004)

Hosts that render this bundle's Twig templates must install:

```bash
composer require twig/extra-bundle twig/string-extra
```

and enable `Twig\Extra\TwigExtraBundle\TwigExtraBundle`. Flex recipes usually register it automatically.

### Twig-CS-Fixer (maintainers)

Package maintainers: `composer twig:lint` / `composer twig:fix` use `.twig-cs-fixer.php` over `src/` (and `templates/` when present).

## General upgrade process

1. **Back up configuration**  
   Back up `config/packages/nowo_pdf_signable.yaml` (or wherever you configure the bundle) before upgrading.

2. **Check the changelog**  
   Review [CHANGELOG.md](CHANGELOG.md) for the target version to see new features, changes, and breaking changes.

3. **Update the package**  
   Run:
   ```bash
   composer update nowo-tech/pdf-signable-bundle
   ```

4. **Apply configuration changes**  
   If the new version introduces or changes config options, update your config accordingly (see version-specific sections below).

5. **Rebuild frontend assets (if you use the bundle’s assets)**  
   If your app uses the bundle’s Vite/TS entry (e.g. `signable-editor.ts`), run your build again:
   ```bash
   pnpm run build
   ```

6. **Clear cache**  
   ```bash
   php bin/console cache:clear
   ```

7. **Test**  
   Verify the PDF signable form and viewer (and proxy, if used) work as expected.

---

## Upgrading by version

### Upgrading to 3.0.8 (AcroForm CSRF)

**Release date:** 2026-07-30

**Breaking for custom AcroForm AJAX clients** (the bundled `acroform-editor.js` / `editor_root.html.twig` are updated).

Mutating AcroForm routes now require a CSRF token (token id `nowo_pdf_signable_acroform`):

| Method | Route (under your prefix) |
|--------|---------------------------|
| POST | `/acroform/overrides/load` |
| POST | `/acroform/overrides` (save) |
| DELETE | `/acroform/overrides` |
| POST | `/acroform/fields/extract` |
| POST | `/acroform/apply` |
| POST | `/acroform/process` |

Send the token as:

- Header: `X-CSRF-Token: …`, or
- JSON/form body field: `_token`

In Twig:

```twig
{{ csrf_token('nowo_pdf_signable_acroform') }}
```

Example `fetch`:

```js
fetch(url, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-Token': csrfToken, // from csrf_token('nowo_pdf_signable_acroform')
  },
  body: JSON.stringify(payload),
});
```

Rebuild/reinstall bundle assets after upgrade (`assets:install` / `pnpm run build` if you build from source). Missing or invalid tokens return **403** `{ "error": "Invalid CSRF token" }`.

See [SECURITY.md](SECURITY.md).

### Upgrading to 3.0.7

**Release date:** 2026-07-29

No intentional breaking changes to route names or Twig namespace (still `@NowoPdfSignableBundle` / domain `NowoPdfSignableBundle` from 3.0.6).

- **Security:** New option `proxy_url_allowlist_required` (default `false`). Set `true` in production with a non-empty `proxy_url_allowlist`. Invalid `#regex` allowlist entries now fail container compilation.
- **Assets:** Twig themes use the `nowo_pdf_signable` asset package (`asset('js/…', 'nowo_pdf_signable')`). Re-run `assets:install` after upgrade and clear cache.
- **Runtime:** Config keys `http_timeout`, `process_timeout`, `process_script_timeout`, `dependency_check_timeout` (FrankenPHP-safe defaults).
- **AcroForm:** Protect `/pdf-signable/acroform/*` with host firewalls. CSRF on those mutations is enforced from **3.0.8**. See [SECURITY.md](SECURITY.md).
- **Contributors:** PHPStan loads FrankenPHP classic + worker rulesets; `make coverage-check` / `check-open-prs` / `demo-smoke` available.

### Upgrading to 3.0.6 (2026-07-22)

**Release date:** 2026-07-22

**Breaking for Twig template references and translation overrides** (DI config alias `nowo_pdf_signable` and route names are unchanged).

#### Twig namespace

| Before | After |
|--------|--------|
| `@NowoPdfSignable/...` | `@NowoPdfSignableBundle/...` |
| `form_themes: ['@NowoPdfSignable/form/theme.html.twig']` | `form_themes: ['@NowoPdfSignableBundle/form/theme.html.twig']` |
| `templates/bundles/NowoPdfSignable/...` | `templates/bundles/NowoPdfSignableBundle/...` |

#### Translation domain (REQ-I18N-003)

| Before | After |
|--------|--------|
| Domain `nowo_pdf_signable` | Domain `NowoPdfSignableBundle` |
| Files `translations/nowo_pdf_signable.{locale}.yaml` | `translations/NowoPdfSignableBundle.{locale}.yaml` |
| `\|trans(..., 'nowo_pdf_signable')` | `\|trans(..., 'NowoPdfSignableBundle')` |
| `translation_domain => 'nowo_pdf_signable'` | `translation_domain => 'NowoPdfSignableBundle'` |

DI config alias / parameters `nowo_pdf_signable.*` are unchanged. The Twig namespace string matches the translation domain (intentional).

#### Upgrade steps (from 3.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Update Twig form themes and any `@NowoPdfSignable` references to `@NowoPdfSignableBundle`.
3. Rename app translation overrides and update `|trans` / `translation_domain` to `NowoPdfSignableBundle`.
4. Move template overrides to `templates/bundles/NowoPdfSignableBundle/` if you use them.
5. Clear cache: `php bin/console cache:clear`.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 3.0.5 (2026-07-18)

**Release date:** 2026-07-18

**Patch release with preferred config rename (legacy keys still accepted):** Aligns with AuditKit-style multi-config naming (REQ-SF-003). Existing YAML using `default_config_alias` / `configs` continues to work; migrate when convenient.

#### What changed

Under both `signature` and `acroform`:

| Old key | New key |
|---------|---------|
| `default_config_alias` | `default_profile` |
| `configs` | `profiles` |

Container parameters:

| Old parameter | New parameter |
|---------------|---------------|
| `nowo_pdf_signable.signature.default_config_alias` | `nowo_pdf_signable.signature.default_profile` |
| `nowo_pdf_signable.signature.configs` | `nowo_pdf_signable.signature.profiles` |
| `nowo_pdf_signable.acroform.default_config_alias` | `nowo_pdf_signable.acroform.default_profile` |
| `nowo_pdf_signable.acroform.configs` | `nowo_pdf_signable.acroform.profiles` |

Legacy YAML keys and legacy parameter names remain for BC (parameters are set under both names). Prefer the new names in new config and code.

Validation: when `profiles` is non-empty, `default_profile` must be a key in that map. When `profiles` is empty, `default_profile` may stay `'default'`.

Form option `config: 'name'` is unchanged.

#### Migration example

```yaml
# Before
nowo_pdf_signable:
    signature:
        default_config_alias: default
        configs:
            default: { units: ['mm'] }
    acroform:
        default_config_alias: default
        configs:
            default: {}

# After
nowo_pdf_signable:
    signature:
        default_profile: default
        profiles:
            default: { units: ['mm'] }
    acroform:
        default_profile: default
        profiles:
            default: {}
```

If you inject `%nowo_pdf_signable.signature.configs%` (or AcroForm equivalents) in PHP, switch to `.profiles` / `.default_profile`.

#### Upgrade steps (from 3.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Optionally rename YAML keys to `default_profile` / `profiles` as above (legacy keys still work).
3. If you inject container parameters for configs, prefer `.profiles` / `.default_profile`.
4. Clear cache: `php bin/console cache:clear`.

See [CHANGELOG.md](CHANGELOG.md) and [CONFIGURATION.md](CONFIGURATION.md) for the full option list.

---

### Upgrading to 3.0.4 (2026-07-16)

**Release date:** 2026-07-16

**Patch release:** No breaking changes and no new bundle configuration keys. Contributor governance (Code of Conduct), Git hygiene tooling for maintainers (REQ-GIT-001), and additional unit tests.

#### Upgrade steps (from 3.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No YAML or runtime config changes are required for applications using the bundle.

#### Contributors / maintainers

- After cloning, run `make setup-hooks` once so `.githooks/commit-msg` strips Cursor co-author trailers (REQ-GIT-001). See [GITHUB_CI](GITHUB_CI.md) and [CONTRIBUTING](CONTRIBUTING.md).

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 3.0.3 (2026-07-09)

**Release date:** 2026-07-09

**Patch release:** No breaking changes for existing applications. New Flex installs get an updated recipe default for `proxy_url_allowlist`; translation and maintainer-documentation updates only for most consumers.

#### Upgrade steps (from 3.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No YAML changes are required unless you want the updated `fr` / `nl` strings (they apply automatically from the bundle).

#### New installs (Symfony Flex recipe)

The recipe now sets `proxy_url_allowlist` to a placeholder (`your-cdn.example.com`) with a security comment. **Replace it with your real CDN or PDF host patterns** before production; do not leave the placeholder.

#### Existing `proxy_url_allowlist` configuration

If you already configure `nowo_pdf_signable.proxy_url_allowlist` in your app, this release does not change your YAML. Review [CONFIGURATION](CONFIGURATION.md) and [SECURITY](SECURITY.md) if your allowlist is still empty in production.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 3.0.2 (2026-07-01)

**Release date:** 2026-07-01

**Patch release:** No breaking changes and no new configuration keys. Documentation clarifies Symfony **8.1+** needs PHP **8.4.1+**; CI fix only for maintainers.

#### Upgrade steps (from 3.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

If you run Symfony **8.1+**, ensure the host application uses PHP **8.4.1** or later (Symfony **8.0** requires PHP **8.4+**).

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 3.0.1 (2026-07-01)

**Release date:** 2026-07-01

**Patch release:** No breaking changes and no new configuration keys. Bug fixes for Symfony Validator 7.4+/8.x (`Choice` constraints) and CI/documentation clarifications.

#### Upgrade steps (from 3.0.0)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No YAML or runtime config changes are required.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 3.0.0 (2026-07-01)

**Release date:** 2026-07-01

**Breaking release:** Minimum **PHP 8.2** and **Symfony 7.0**. Symfony **6.x** and **PHP 8.1** are no longer supported. No bundle YAML or public API changes beyond the platform requirements.

#### Before you upgrade

1. Upgrade your application to **PHP 8.2+** and **Symfony 7.0+** (or Symfony 8.x) first.
2. If you still run Symfony 6.x or PHP 8.1, stay on **2.0.x** until the host application is upgraded.

#### Upgrade steps (from 2.0.x)

1. Ensure the host app runs PHP **8.2+** and Symfony **7+**.
2. Run `composer update nowo-tech/pdf-signable-bundle`.
3. Clear cache: `php bin/console cache:clear`.
4. Rebuild frontend assets if you use the bundle’s Vite/TypeScript entry.

No configuration key renames are required for 3.0.0.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.7 (2026-07-01)

**Release date:** 2026-07-01

**Patch release:** No breaking changes and no new bundle configuration keys. Maintenance release: Makefile `update-deps` fix, CI matrix (Symfony 7.4 / 8.1), refreshed demo lock files, and contributor documentation.

#### Upgrade steps (from 2.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No YAML or runtime config changes are required for applications using the bundle.

#### Contributors and demos (Docker)

- **`make update-deps`** now works on the bundle root and each demo (`demo/symfony8`). Requires `COMPOSE` / `SERVICE_PHP` variables (already set in this repository’s Makefiles).
- If you run the Symfony **8** demo from this repository, `demo/symfony8/composer.json` uses Symfony Flex **`extra.symfony.require: "8.1.*"`**; run `composer update -W` inside the demo container (or `make update-deps`) after pulling.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.6 (2026-05-14)

**Release date:** 2026-05-14

**Patch release:** No breaking changes and no new bundle configuration keys. Maintenance refresh of demos, config reference dumps, built viewer JS, and code style.

#### Upgrade steps (from 2.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

#### Demos (Docker)

If you run the Symfony **7** or **8** demo from this repository, run `composer update -W` (or `make install`) inside the demo container after pulling so `composer.lock` matches the refreshed Symfony patch versions.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.5 (2026-04-15)

**Release date:** 2026-04-15

**Patch release:** No breaking changes for bundle consumers (`composer.json` constraints unchanged). Tooling and repository layout change for **contributors** (see below).

#### Upgrade steps (from 2.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No YAML or runtime config changes are required for applications using the bundle.

#### Contributors and custom automation

- **Script paths:** Maintenance scripts now live under **`.scripts/`** (was `scripts/`). Update any local commands, CI, or forks that referenced `scripts/validate-translations-yaml.php`, `scripts/PoC/`, or `scripts/test/` to use **`.scripts/`** instead. The Composer script `validate-translations` already points to `.scripts/`.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.4 (2026-03-02)

**Release date:** 2026-03-02

**Patch release:** No breaking changes. Improves development tooling: PHP-CS-Fixer rules (PSR-12/Symfony), Docker (PHP 8.2 Alpine, dev/test deps), demo Makefiles (restart, build, test commands), demos served over HTTP by default, and READMEs for Symfony 7 and 8 demos. CI workflow simplified.

#### Upgrade steps (from 2.0.x)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No config or asset changes required. See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.0 (2026-02-16)

**Release date**: 2026-02-16

**Breaking release:** This version changes the configuration structure. Signature options move under a `signature` node; AcroForm options are merged into a single `acroform` node (replacing `acroform_editor` and `acroform_configs`). You must migrate your YAML and any PHP that reads container parameters. Form types, models, events and Twig APIs are unchanged. See sections and examples below.

#### Container parameter renames (if you inject or read parameters in PHP)

- **Signature:** `nowo_pdf_signable.default_box_width` → `nowo_pdf_signable.signature.default_box_width` (and same for `default_box_height`, `lock_box_width`, `lock_box_height`, `min_box_width`, `min_box_height`). `nowo_pdf_signable.configs` → `nowo_pdf_signable.signature.configs`.
- **AcroForm:** `nowo_pdf_signable.acroform_editor.<key>` → `nowo_pdf_signable.acroform.<key>` (e.g. `acroform_editor.enabled` → `acroform.enabled`). `nowo_pdf_signable.acroform_configs` → `nowo_pdf_signable.acroform.configs`.

#### Breaking: Signature config under `signature` node (global + configs by alias)

- **Before:** Top-level keys: `default_box_width`, `default_box_height`, `lock_box_width`, `lock_box_height`, `min_box_width`, `min_box_height`, and `configs` (named presets for the signature form).
- **After:** A single **`signature`** node containing:
  - **`default_config_alias`** (string, default `'default'`): alias used when form option `config` is not set; resolved from `signature.configs[alias]`.
  - **Global box options:** `default_box_width`, `default_box_height`, `lock_box_width`, `lock_box_height`, `min_box_width`, `min_box_height` (same meaning as before).
  - **`configs`** (map alias → form options): named configs (e.g. `default: {}`, `fixed_url: { pdf_url: ... }`). Use form option `config: 'alias'` to apply.

**Migration:** Move the six box options and `configs` under `signature`:

```yaml
# Before
nowo_pdf_signable:
  default_box_width: null
  default_box_height: null
  lock_box_width: false
  lock_box_height: false
  min_box_width: null
  min_box_height: null
  configs:
    default: {}
    fixed_url: { pdf_url: '%env(EXAMPLE_PDF_URL)%', ... }

# After
nowo_pdf_signable:
  signature:
    default_config_alias: default   # optional
    default_box_width: null
    default_box_height: null
    lock_box_width: false
    lock_box_height: false
    min_box_width: null
    min_box_height: null
    configs:
      default: {}
      fixed_url: { pdf_url: '%env(EXAMPLE_PDF_URL)%', ... }
```

- **Container parameters:** All `nowo_pdf_signable.default_box_*`, `nowo_pdf_signable.lock_box_*`, `nowo_pdf_signable.min_box_*` and `nowo_pdf_signable.configs` become `nowo_pdf_signable.signature.default_box_*`, `nowo_pdf_signable.signature.lock_box_*`, `nowo_pdf_signable.signature.min_box_*` and `nowo_pdf_signable.signature.configs`. If you read these in PHP, update the parameter names.

#### Breaking: AcroForm config merged into single `acroform` node

- **Before:** Two top-level keys: `acroform_editor` (platform + editor defaults) and `acroform_configs` (named configs).
- **After:** A single **`acroform`** node containing:
  - **Platform / global** (not per-alias): `enabled`, `overrides_storage`, `document_key_mode`, `allow_pdf_modify`, `editor_service_id`, `max_pdf_size`, `max_patches`, `fields_extractor_script`, `apply_script`, `apply_script_command`, `process_script`, `process_script_command`.
  - **Editor defaults** (global; overridable per config alias): `min_field_width`, `min_field_height`, `label_mode`, `label_choices`, `label_other_text`, `show_field_rect`, `font_sizes`, `font_families`.
  - **`default_config_alias`** (string, default `'default'`): alias used when form option `config` is not set; resolved from `acroform.configs[alias]`.
  - **`configs`** (map alias → options): named configs (e.g. `default: {}`, `label_dropdown: { label_mode: choice, ... }`, `with_fonts: { font_sizes: [...] }`). Use form option `config: 'alias'` to apply.

**Migration:** Replace `acroform_editor:` and `acroform_configs:` with one block:

```yaml
# Before
nowo_pdf_signable:
  acroform_editor:
    enabled: true
    label_mode: input
    # ...
  acroform_configs:
    label_dropdown: { label_mode: choice, ... }

# After
nowo_pdf_signable:
  acroform:
    enabled: true
    # platform: fields_extractor_script, apply_script, process_script, ...
    # default_config_alias: default   # optional
    label_mode: input
    # ... (editor defaults)
    configs:
      default: {}
      label_dropdown: { label_mode: choice, ... }
```

- **Container parameters:** All `nowo_pdf_signable.acroform_editor.*` and `nowo_pdf_signable.acroform_configs` become `nowo_pdf_signable.acroform.*` and `nowo_pdf_signable.acroform.configs`. If you read these in PHP (e.g. in a controller), update the parameter names.

#### What's new (no breaking changes besides config)

- **AcroForm apply — font family in PDF**: When applying patches to the PDF, `fontSize` and `fontFamily` are now sent in the payload and written to the PDF default appearance (/DA) by the Python apply script. `AcroFormFieldPatch` includes `fontFamily`.
- **Demo AcroForm section**: Dedicated "AcroForm" section in the demo nav with seven demos showcasing the new options.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. **Migrate signature config:** Move top-level `default_box_width`, `default_box_height`, `lock_box_width`, `lock_box_height`, `min_box_width`, `min_box_height` and `configs` under a `signature:` node as shown above. If you read these in PHP, update parameter names to `nowo_pdf_signable.signature.*` and `nowo_pdf_signable.signature.configs`.
3. **Migrate AcroForm config:** Replace `acroform_editor` and `acroform_configs` with a single `acroform` node as shown above. Ensure `configs` includes at least a `default` entry if you rely on the default alias. Update parameter names: `nowo_pdf_signable.acroform_editor.*` → `nowo_pdf_signable.acroform.*`, `nowo_pdf_signable.acroform_configs` → `nowo_pdf_signable.acroform.configs`.
4. Rebuild assets if you use the bundle's JS; then `php bin/console cache:clear`.

For the full list of options in the new structure, see [CONFIGURATION.md](CONFIGURATION.md). For the full list of changes in this version, see [CHANGELOG.md](CHANGELOG.md).

---

### Upgrading to 2.0.3 (2026-02-16)

**Release date:** 2026-02-16

**Patch release:** No breaking changes. `composer.json` no longer includes the `repository` property so `composer validate --strict` passes when publishing to Packagist; no impact on applications installing the bundle.

#### What's new

- **Packagist:** Removed `repository` from root `composer.json` so CI and Packagist strict validation pass. Packagist uses the repo URL from package registration.

#### Upgrade steps (from 2.0.0, 2.0.1 or 2.0.2)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No config or asset changes required. See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.2 (2026-02-16)

**Release date:** 2026-02-16

**Patch release:** No breaking changes. Improves first-time setup (copy-paste example for routes in the bundle’s routes YAML), adds optional validation of `proxy_url_allowlist` regex patterns in dev (compiler pass warns on invalid patterns), extends test coverage, and marks environment-dependent tests with `@group integration`.

#### What's new

- **Routes:** The bundle’s `Resources/config/routes.yaml` now includes a comment with a ready-to-paste block for your app’s `config/routes.yaml` (resource + prefix).
- **Allowlist validation (dev only):** When `kernel.debug` is true, invalid regex entries (prefix `#`) in `proxy_url_allowlist` trigger a PHP warning at container compile. Fix or remove invalid patterns; production is unaffected.
- **Tests:** Additional tests for proxy validator (SSRF, allowlist), dependency listener cache, bundle build, command output, models and config. Two `DependencyCheckerTest` methods are in `@group integration` for optional CI exclusion.
- **ProxyUrlValidator (SSRF):** Fixed handling when the URL has no valid host (`parse_url` returns `false`) and improved IPv6 literal blocking (bracket stripping, early `fe80:` check) so tests and SSRF mitigation work in all environments.

#### Upgrade steps (from 2.0.0 or 2.0.1)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.

No config or asset changes required. See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 2.0.1 (2026-02-16)

**Release date:** 2026-02-16

**Patch release:** No breaking changes. Fixes translations (missing AcroForm modal keys in 10 locales, Turkish YAML), PDF.js worker loading (default worker is now `.js` for correct MIME type; absolute URL resolution and script fallback), and adds tests.

#### Upgrade steps (from 2.0.0)

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Rebuild assets if you use the bundle’s JS so the default worker `pdf.worker.min.js` is emitted: `pnpm run build` in the bundle repo, or `php bin/console assets:install` in your app to copy updated public files.
3. Optional: run `make validate-translations` in the bundle repo.
4. Clear cache: `php bin/console cache:clear`.

If you override `pdfjs_worker_url`, you can point it to `bundles/nowopdfsignable/js/pdf.worker.min.js` or leave it null for the theme default. See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

---

### Upgrading to 1.5.4

**Release date**: 2026-02-11

#### What's new (no breaking changes)

- **Show AcroForm** (`show_acroform`): New form option (default `true`). When enabled, the viewer draws an outline over PDF AcroForm/form fields so they are visible. Uses PDF.js `getAnnotations()`; outlines do not block clicks (you can still add signature boxes). Set `show_acroform: false` to hide them. See [USAGE](USAGE.md).
- **Defaults**: Recipe example and demo named configs include `show_acroform: true` so AcroForm visibility is on by default when using those presets.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Rebuild assets if you use the bundle’s JS: `make assets` or `pnpm run build`; then `php bin/console cache:clear`.
3. Optional: set `show_acroform: false` on your form or in a named config if you do not want AcroForm outlines.

---

### Upgrading to 1.5.3

**Release date**: 2026-02-10

#### What's new (no breaking changes)

- **Box item fallback**: Overridden themes that use only the class `.signature-box-item` (without `data-pdf-signable="box-item"`) are now supported; the viewer still finds box rows and draws overlays correctly.
- **Debug logging**: With `nowo_pdf_signable.debug: true`, the viewer logs more detail (DOM resolution, overlay updates, add/remove box, signature pads init, PDF DOM) to help detect missing or wrong elements in overridden templates.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Rebuild assets if you use the bundle’s JS: `make assets` or `pnpm run build`; then `php bin/console cache:clear`.
3. Optional: set `debug: true` in config when debugging template overrides; check the browser console for `[PdfSignable]` messages.

---

### Upgrading to 1.5.2

**Release date**: 2026-02-12

#### What's new (no breaking changes)

- **Data attributes**: The viewer script finds elements by `data-pdf-signable` attributes instead of CSS classes. Form types and the bundle theme add these automatically. When overriding templates, keep these attributes on the same elements (see [USAGE](USAGE.md#data-attributes-required-when-overriding)); you can change classes for styling.
- **Widget fallback**: If your override does not add `data-pdf-signable="widget"` to the root div, the script still finds the widget by the class `.nowo-pdf-signable-widget`.
- **Page field**: The script finds the page input by `data-pdf-signable="page"` or by `name` ending with `[page]`, so the page number is set when adding a box even if your template override changed the field’s class.
- **Form theme override**: If your overridden form theme is not applied (only the page layout changes), add the theme in `config/packages/twig.yaml` under `form_themes` (see [USAGE](USAGE.md#overriding-the-form-theme)).
- **Workflow doc**: [WORKFLOW.md](WORKFLOW.md) describes init, load PDF, add/drag box, coordinate sync, and submit with Mermaid diagrams.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you override the form theme or signature box widget, add the `data-pdf-signable` attributes to the same elements (or rely on the widget/page fallbacks). See [USAGE](USAGE.md#data-attributes-required-when-overriding).
3. Rebuild assets if you use the bundle’s JS: `make assets` or `pnpm run build`; then `php bin/console cache:clear`.

---

### Upgrading to 1.5.1

**Release date**: 2026-02-11

#### What's new (no breaking changes)

- **Named config merge fix**: When you use a named config (e.g. `config: 'fixed_url'` in your form), the config’s values now correctly **override** the form type’s defaults. If your named config sets `url_field: false`, `show_load_pdf_button: false`, `unit_field: false`, or `origin_field: false`, those options now take effect (URL row, Load PDF button, and unit/origin selectors are hidden).
- **Form theme**: Visibility of the URL row, Load PDF button, and unit/origin row now correctly respects the above options when they are `false`.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. Clear cache: `php bin/console cache:clear`.
3. If you use a named config with `url_field`, `unit_field`, or `origin_field` set to `false`, verify that the form now hides those elements as intended.

---

### Upgrading to 1.5.0

**Release date**: 2026-02-10

#### What's new (no breaking changes)

- **Guides and grid**: Form options `show_grid` (default `false`) and `grid_step` (e.g. `5` in form unit). When enabled, a grid overlay is drawn on each page in the viewer. See [USAGE](USAGE.md).
- **Viewer lazy load**: Form option `viewer_lazy_load` (default `false`). When `true`, PDF.js and the signable script load when the widget enters the viewport (IntersectionObserver). See [USAGE](USAGE.md).
- **Single inclusion of assets**: CSS and JS for the PDF viewer are output only once per request when you have multiple signature-coordinates widgets on the same page. If you override `signature_coordinates_widget` and inject the bundle assets yourself, use the Twig function `nowo_pdf_signable_include_assets()` so behaviour stays consistent (see [CONTRIBUTING](CONTRIBUTING.md)).
- **Larger handles**: Resize handles (corners) and the rotation handle on signature boxes are slightly larger (12×12 px and 16×16 px) for easier use.
- **Rotated boxes**: Drag limits for rotated signature boxes now use the visual bounding box, so you can place boxes flush to all page edges (left, right, top, bottom) at any angle (e.g. -90°, 45°).
- **Advanced signing (optional)**: New config `audit.fill_from_request` (default `true`), optional placeholders `tsa_url` and `signing_service_id`; new events `BATCH_SIGN_REQUESTED` and `PDF_SIGN_REQUEST`; form option `batch_sign_enabled` and “Sign all” button. See [SIGNING_ADVANCED](SIGNING_ADVANCED.md) and [EVENTS](EVENTS.md). No breaking changes; existing config remains valid.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you use the bundle’s assets, run `pnpm run build` (or `make assets`) and `php bin/console assets:install`.
3. Clear cache: `php bin/console cache:clear`.

---

### Upgrading to 1.4.0

**Release date**: 2026-02-09

#### What's new

- **Signing in boxes**: Draw or upload a signature per box (`enable_signature_capture`, `enable_signature_upload`); image in `SignatureBoxModel::signatureData`. See [USAGE](USAGE.md#signing-in-boxes-draw-or-image).
- **Legal disclaimer**: `signing_legal_disclaimer` and `signing_legal_disclaimer_url` form options. See [USAGE](USAGE.md#legal-disclaimer).
- **Consent checkbox**: `signing_require_consent` and `signing_consent_label`; value in `SignatureCoordinatesModel::getSigningConsent()`.
- **Timestamp per box**: `SignatureBoxModel::getSignedAt()` / `setSignedAt()` (ISO 8601); in toArray/fromArray as `signed_at`.
- **Audit metadata**: `SignatureCoordinatesModel::getAuditMetadata()` / `setAuditMetadata()`; in toArray. See [USAGE](USAGE.md#making-the-signature-more-legally-robust).
- **Signing-only mode**: `signing_only: true` shows only box name (read-only) and signature capture; coordinates hidden but submitted.
- **Signature pad**: High-DPI canvas, smooth strokes, pressure-sensitive line width; full-width signature row.
- **Demo**: "Signing options" page; sidebar with all demos; offcanvas on small screens; all copy in English.

#### Breaking changes

None.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you use the bundle's assets, run `pnpm run build` (or `make assets`) and `php bin/console assets:install`.
3. Clear cache: `php bin/console cache:clear`.
4. Optional: enable `enable_signature_capture` / `enable_signature_upload`, `signing_require_consent`, `signing_only`, or legal disclaimer (see [USAGE](USAGE.md)).

---

### Upgrading to 1.4.1

**Release date**: 2026-02-09

Patch release: consent translations (`signing.consent_label`, `signing.consent_required`) added to all locales (CA, CS, DE, FR, IT, NL, PL, PT, RU, TR). No breaking changes. Run `composer update nowo-tech/pdf-signable-bundle` and clear cache as usual.

---

### Upgrading to 1.3.0

**Release date**: 2026-02-09

#### What’s new

- **PDF viewer zoom**: Toolbar with zoom out (−), zoom in (+) and fit width (translated). PDF loads at fit-to-width; zoom range 0.5×–3×. Toolbar in the top-right of the viewer when a PDF is loaded. See [USAGE](USAGE.md).
- **Debug option** (`nowo_pdf_signable.debug`): When `true`, the frontend emits console logs in the browser (PDF load, add/remove box, errors). Default `false`. See [CONFIGURATION](CONFIGURATION.md).
- **Translations**: Zoom labels (`js.zoom_in`, `js.zoom_out`, `js.zoom_fit`) in all supported languages.

#### Breaking changes

None.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you use the bundle’s assets, run `pnpm run build` (or `make assets`) and `php bin/console assets:install`.
3. Clear cache: `php bin/console cache:clear`.
4. Optional: set `debug: true` in `nowo_pdf_signable` for development console logging.

---

### Upgrading to 1.2.0

**Release date**: 2026-02-10

#### What’s new

- **Optional rotation** (`enable_rotation`): form option (default `false`). When `true`, each box has an **angle** field and the viewer shows a rotate handle above each overlay; when `false`, the angle field is not rendered and boxes are not rotatable. See [USAGE](USAGE.md).
- **Default values per box name** (`box_defaults_by_name`): form option to pre-fill width, height, x, y, angle when the user selects a name (dropdown or input). See [USAGE](USAGE.md).
- **Demos**: rotation, defaults-by-name, and allow-overlap demo pages (16 demo pages in total for Symfony 7 and 8).

#### Breaking changes

None.

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you use the bundle’s assets, run `pnpm run build` (or `make assets`) and `php bin/console assets:install`.
3. Clear cache: `php bin/console cache:clear`.
4. Optional: set `'enable_rotation' => true` and/or `box_defaults_by_name` on your form if you want rotation or name-based defaults.

---

### Upgrading to 1.1.0

**Release date**: 2026-02-10

#### What’s new

- **Page restriction** (`allowed_pages`): limit which pages boxes can be placed on; page field becomes a dropdown.
- **Proxy URL allowlist** (`proxy_url_allowlist`): restrict which URLs the proxy can fetch (see [CONFIGURATION](CONFIGURATION.md)).
- **Box order** (`sort_boxes`): sort boxes by page, then Y, then X on submit.
- **Non-overlapping boxes** (`prevent_box_overlap`): now **default `true`** with frontend enforcement (drag/resize that would overlap is reverted). Five new translations (CA, CS, NL, PL, RU). Translation validation script checks key parity. Security: proxy no longer leaks exception messages; SSRF mitigation for private/local URLs.

#### Breaking changes / behavior changes

- **`prevent_box_overlap`** default changed from `false` to `true`. If your app allowed overlapping boxes and relied on the previous default, set it explicitly when creating the form:
  ```php
  $builder->add('signatureCoordinates', SignatureCoordinatesType::class, [
      'prevent_box_overlap' => false,
  ]);
  ```

#### Upgrade steps

1. Run `composer update nowo-tech/pdf-signable-bundle`.
2. If you use the bundle’s assets, run `pnpm run build` (or `make assets`) and `php bin/console assets:install`.
3. Optional: add `proxy_url_allowlist` to your config if you want to restrict proxy URLs (see [CONFIGURATION](CONFIGURATION.md)).
4. If you need to allow overlapping boxes, add `'prevent_box_overlap' => false` to your form options.
5. Clear cache: `php bin/console cache:clear`.

---

### Upgrading to 1.0.0

**Release date**: 2026-02-09

#### What’s in this version

- First stable release. Form types `SignatureCoordinatesType` and `SignatureBoxType`, models `SignatureCoordinatesModel` and `SignatureBoxModel`, PDF viewer (PDF.js + overlays), optional proxy, Twig form theme, Vite/TypeScript assets.
- Named configs, events, validation (`unique_box_names` global or per-name), translations (EN, ES, FR, DE, IT, PT, TR).
- Demos for Symfony 7 and 8 with multiple configuration variants (no config, default, fixed URL, overridden, URL as dropdown, limited boxes, same signer multiple, unique per name, page restriction, sorted boxes, no-overlap, predefined boxes).

#### Breaking changes

None — this is the initial stable release.

#### Upgrade steps (from dev version)

If you were using `dev-main` or `dev-master`:

1. Update your constraint in `composer.json` to `^1.0` (or `>=1.0 <2.0`).
2. Run:
   ```bash
   composer update nowo-tech/pdf-signable-bundle
   ```
3. Follow [INSTALLATION.md](INSTALLATION.md) (register bundle, routes, config) if you had a custom setup.
4. Optionally configure `nowo_pdf_signable` as in [CONFIGURATION.md](CONFIGURATION.md).
5. Clear cache: `php bin/console cache:clear`.
6. If you use the bundle’s assets, run `php bin/console assets:install` and ensure the PDF signable script is loaded on the page where the form is rendered.

---

### Upgrading to a future version (e.g. 2.0.0)

When a new version is released, a new subsection will be added here with:

- **What’s new** (features, options, behavior changes).
- **Breaking changes** (if any): config renames, removed options, API or form model changes.
- **Upgrade steps**: exact config/code changes and any new dependencies or commands.

Always read [CHANGELOG.md](CHANGELOG.md) for the target version before upgrading.

---

## Troubleshooting

### Configuration errors after upgrade

- Run `php bin/console debug:config nowo_pdf_signable` and compare with [CONFIGURATION.md](CONFIGURATION.md).
- Remove deprecated or renamed options and add any new required ones.

### Form or viewer not working after upgrade

- Clear cache: `php bin/console cache:clear`.
- Rebuild frontend assets if you use the bundle’s Vite/TypeScript entry.
- Ensure your Twig form theme still includes the bundle’s theme (e.g. `form_themes: ['@NowoPdfSignableBundle/form/theme.html.twig']` or equivalent).

### Proxy or PDF loading issues

- Check that the proxy route is registered (`/pdf-signable/proxy`) and that `proxy_enabled: true` in `nowo_pdf_signable` config.
- See [USAGE.md](USAGE.md) and [CONFIGURATION.md](CONFIGURATION.md) for proxy and URL options.

---

## Version compatibility

| Bundle version | Symfony      | PHP   | Notes |
|----------------|-------------|-------|-------|
| 3.2.x          | 7.x, 8.x    | 8.2+ (Symfony **8.0** needs PHP **8.4+**; **8.1+** needs **8.4.1+**) | **3.2.0:** PHP default `proxy_url_allowlist_required: true` (SEC-004); Flex `when@prod` still forces `true`. **3.2.1:** maintainer deps + docs (issue #46 closed as already shipped). |
| 3.1.x          | 7.x, 8.x    | 8.2+ (Symfony **8.0** needs PHP **8.4+**; **8.1+** needs **8.4.1+**) | **3.1.8:** Igor worker audit (REQ-CS-008). **3.1.7:** FrankenPHP worker Compatible with kernel reset false (W-01 temp cleanup); audit doc. **3.1.6:** phpstan-frankenphp / docs. **3.1.4+:** Flex security access control. |
| 3.0.x          | 7.x, 8.x    | 8.2+ (Symfony **8.0** needs PHP **8.4+**; **8.1+** needs **8.4.1+**) | **3.0.0 breaking:** Minimum PHP 8.2 and Symfony 7.0. **3.0.1:** `Choice` constraints for Validator 7.4+/8.x. **3.0.2:** Symfony 8.1 PHP 8.4.1+ documented. **3.0.3:** Flex recipe `proxy_url_allowlist` placeholder + security note; Spec Kit baseline; `fr`/`nl` translations. **3.0.4:** Code of Conduct; REQ-GIT-001. **3.0.5:** `default_profile` / `profiles` (legacy keys still accepted). **3.0.6:** Twig `@NowoPdfSignableBundle` + translation domain `NowoPdfSignableBundle` (REQ-I18N-003). **3.0.7:** `proxy_url_allowlist_required`; named asset package `nowo_pdf_signable`; HTTP/process timeouts; PHPStan FrankenPHP rulesets. |
| 2.0.x          | 6.1+, 7.x, 8.x | 8.1+ | **2.0.0 breaking:** Signature under `signature` node; AcroForm under single `acroform` node. **2.0.1:** PDF.js worker default `.js` (MIME fix), worker URL absolute/fallback, translations (AcroForm modal keys + tr YAML), tests. **2.0.2:** Routes YAML copy-paste example, allowlist regex validation in dev (compiler pass), extended tests, `@group integration` for env-dependent tests. **2.0.4:** PHP-CS-Fixer (PSR-12/Symfony), Docker PHP 8.2 Alpine, demo Makefiles/HTTP/READMEs, CI simplified. |
| 1.5.x          | 6.1+, 7.x, 8.x | 8.1+ | 1.5.0: guides and grid, viewer lazy load, advanced signing, single asset inclusion, larger handles, rotated box drag fix, 19 demos. 1.5.1: named config merge fix, demo symlink. 1.5.2: element lookup by data-pdf-signable (with class/name fallbacks), WORKFLOW.md, override form theme note, recipe complete example. 1.5.3: box-item class fallback (.signature-box-item), extended debug logging. 1.5.4: show_acroform option (default true), AcroForm outline overlay; recipe and demos set show_acroform: true in signature.configs / acroform.configs. |
| 1.4.x          | 6.1+, 7.x, 8.x | 8.1+ | Signing in boxes (draw/upload), consent, signedAt, auditMetadata, signing_only, signature pad, demo sidebar. 1.4.1: consent translations in all locales, test fix. |
| 1.3.x          | 6.1+, 7.x, 8.x | 8.1+ | PDF viewer zoom (in/out/fit), debug config, zoom translations. |
| 1.2.x          | 6.1+, 7.x, 8.x | 8.1+ | Optional rotation (enable_rotation), box_defaults_by_name, 16 demos. |
| 1.1.x          | 6.1+, 7.x, 8.x | 8.1+ | Page restriction, proxy allowlist, sort_boxes, prevent_box_overlap default true, 12 languages. |
| 1.0.x          | 6.1+, 7.x, 8.x | 8.1+ | First stable release. |
| dev-main       | 7.x, 8.x    | 8.2+ | Development; use only if you need unreleased changes. See [INSTALLATION.md](INSTALLATION.md). |

---

## See also

- [CHANGELOG.md](CHANGELOG.md) — Full version history.
- [INSTALLATION.md](INSTALLATION.md) — Install and register the bundle.
- [CONFIGURATION.md](CONFIGURATION.md) — Configuration reference.
- [USAGE.md](USAGE.md) — Using the form type and proxy in your app.
- [SIGNING_ADVANCED.md](SIGNING_ADVANCED.md) — PKI, timestamp, audit, and batch signing (from 1.5.0).
