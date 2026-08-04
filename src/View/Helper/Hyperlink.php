<?php
namespace PlainUris\View\Helper;

use Omeka\View\Helper\Hyperlink as BaseHyperlink;

/**
 * Same as the core hyperlink helper, but the href is escaped with escapeHtml
 * instead of Laminas' escapeHtmlAttr, which hex-encodes ":" and "/" and turns
 * every URL into "https&#x3A;&#x2F;&#x2F;example.org&#x2F;path".
 *
 * escapeHtmlAttr is only needed for unquoted attributes; laminas-view always
 * emits quoted attributes, so escapeHtml (& < > " ') is sufficient and safe.
 */
class Hyperlink extends BaseHyperlink
{
    public function raw($html = null, $href = null, array $attributes = [])
    {
        unset($attributes['href']);
        if (($html === null || $html === '')
            && isset($attributes['title'])
            && !isset($attributes['aria-label'])
        ) {
            $attributes['aria-label'] = $attributes['title'];
        }
        $hrefAttr = sprintf(' href="%s"', $this->getView()->escapeHtml((string) $href));
        return '<a' . $hrefAttr . $this->htmlAttribs($attributes) . '>' . $html . '</a>';
    }
}
