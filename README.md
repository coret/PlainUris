# PlainUris

Omeka S module to render `href` attributes with plain HTML escaping instead of Laminas' aggressive hex-entity escaping, so machine consumers read clean URLs.

## The problem

Omeka S renders links through the core `hyperlink` view helper, which escapes the
`href` with Laminas' `escapeHtmlAttr()`. That escaper is built for *unquoted*
attribute values, so it hex-encodes everything outside a small alphanumeric set —
including `:` and `/`. A perfectly ordinary URI comes out in the page as:

```html
<a href="https&#x3A;&#x2F;&#x2F;example.org&#x2F;path">…</a>
```

Browsers decode this fine, but anything else reading the HTML — scrapers,
harvesters, link checkers, structured-data validators, people looking at view
source — sees mangled URIs.

## What this module does

It overrides the `hyperlink` view helper with a subclass of the core one that
escapes the `href` using `escapeHtml()` (`&`, `<`, `>`, `"`, `'`) instead. Since
laminas-view always emits quoted attribute values, `escapeHtml()` is sufficient
and safe here, and the URI stays readable:

```html
<a href="https://example.org/path">…</a>
```

Everything else about the helper — attribute handling, the `aria-label`
fallback for title-only links — is unchanged from core.

## Requirements

* Omeka S ^4.0.0

## Installation

### From a release zip

1. Download `PlainUris.zip` from the [latest release](https://github.com/coret/Omeka-S-module-PlainUris/releases/latest).
2. Unzip it into your Omeka S `modules/` directory, so the module lives at
   `modules/PlainUris/`.
3. In the Omeka S admin, go to **Modules**, find **Plain URIs** and click
   **Install**.

### From source

```bash
cd /path/to/omeka-s/modules
git clone https://github.com/coret/Omeka-S-module-PlainUris.git PlainUris
```

Then install it from **Modules** in the admin as above.

The directory name **must** be `PlainUris` — Omeka S resolves the module by
directory name.

There is nothing to configure; the helper override is active as soon as the
module is installed and active.

## License

MIT — see [LICENSE](LICENSE).
