<?php
// This file is part of Moodle - http://moodle.org/
//
// GNU GPL v3 or later.

namespace qtype_matrix\local;

/**
 * Helpers for answer statements written in the rich text editor.
 */
class rowtext {

    /** File areas, item id = qtype_matrix_rows.id. */
    const AREAS = ['rowtext', 'rowfeedback'];

    /** Text of an editor value or of a plain string. */
    public static function text($value): string {
        return (string) (is_array($value) ? ($value['text'] ?? '') : $value);
    }

    /** True if there is neither text nor any embedded object. */
    public static function is_blank($value): bool {
        $html = strip_tags(self::text($value), '<img><video><audio><math><svg><iframe><table><object>');
        return trim(str_replace(['&nbsp;', "\xc2\xa0"], ' ', $html)) === '';
    }

    /**
     * Statements saved before the editor existed are plain text. Escape them so
     * that the editor does not treat "a<b" in a formula as a tag.
     */
    public static function to_html(string $text): string {
        // Only a closing tag or a complete void tag is proof of HTML: "a<b và c>d" is not.
        if (preg_match('~</[a-z][a-z0-9]*\s*>|<(?:br|hr)\s*/?>|<img\s[^>]*src\s*=~i', $text)) {
            return $text;
        }
        return htmlspecialchars($text, ENT_NOQUOTES, 'UTF-8', false);
    }

    public static function editor_options(\context $context): array {
        global $CFG;
        // Defines EDITOR_UNLIMITED_FILES; not loaded yet when importing from a script.
        require_once($CFG->libdir . '/formslib.php');
        return ['maxfiles' => EDITOR_UNLIMITED_FILES, 'maxbytes' => $CFG->maxbytes,
            'subdirs' => 0, 'context' => $context, 'noclean' => true];
    }

    /** One-line plain text, for reports. */
    public static function plain(string $text): string {
        $text = preg_replace('~<img[^>]*\balt="([^"]*)"[^>]*>~i', ' $1 ', $text);
        return trim(preg_replace('~\s+~u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
