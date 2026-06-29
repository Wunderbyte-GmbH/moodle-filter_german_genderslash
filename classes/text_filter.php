<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Gender-fair spelling (slash) text filter.
 *
 * Rewrites German gender notations in displayed content to the slash form, e.g.
 * "Nutzer:innen" / "NutzerInnen" / "Nutzer*innen" / "Nutzer_innen" -> "Nutzer/innen",
 * "ein:e" -> "ein/e", "der:die" -> "der/die". Uses the same rule set as the mod_booking
 * language variant "de_gs".
 *
 * @package    filter_german_genderslash
 * @copyright  2026 Wunderbyte GmbH <info@wunderbyte.at>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace filter_german_genderslash;

/**
 * Replaces gender notations without a slash by the slash spelling.
 */
class text_filter extends \core_filters\text_filter {
    /** @var string[] HTML elements whose contents must never be rewritten. */
    public const SKIP_TAGS = ['script', 'style', 'textarea', 'code', 'pre', 'kbd', 'samp'];

    public function filter($text, array $options = []) {
        if (!is_string($text) || $text === '') {
            return $text;
        }

        // Fast path: skip if there is no candidate separator (: * _) and no Binnen-I.
        if (
            strpos($text, ':') === false
            && strpos($text, '*') === false
            && strpos($text, '_') === false
            && !preg_match('/[a-zäöüß]I/u', $text)
        ) {
            return $text;
        }

        [$search, $replace] = self::get_patterns();

        // Transform visible text only - never markup, nor the contents of code/script/style/etc.
        $parts = preg_split('/(<[^>]+>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $skipdepth = 0;
        foreach ($parts as $i => $part) {
            if ($part === '') {
                continue;
            }
            if ($part[0] === '<') {
                if (
                    preg_match('#^<\s*(/?)\s*([a-zA-Z0-9]+)#', $part, $m)
                    && in_array(strtolower($m[2]), self::SKIP_TAGS, true)
                ) {
                    if ($m[1] === '/') {
                        $skipdepth = max(0, $skipdepth - 1);
                    } else if (substr(rtrim($part), -2) !== '/>') {
                        $skipdepth++;
                    }
                }
                continue;
            }
            if ($skipdepth === 0) {
                $new = preg_replace($search, $replace, $part);
                if ($new !== null) {
                    $parts[$i] = $new;
                }
            }
        }

        return implode('', $parts);
    }

    /**
     * The gender-fair rewrite rules (the same set used by the mod_booking "de_gs" variant).
     *
     * The separator class [:*_] covers colon (Nutzer:innen), Gendersternchen (Nutzer*innen)
     * and Gender-Gap underscore (Nutzer_innen).
     *
     * @return array{0: string[], 1: string[]} [patterns, replacements]
     */
    public static function get_patterns(): array {
        $patterns = [
            '/([A-Za-zäöüßÄÖÜ])[:*_]innen/u' => '$1/innen', // Nutzer:innen / Nutzer*innen / Nutzer_innen.
            '/([A-Za-zäöüßÄÖÜ])[:*_]in\b/u' => '$1/in', // Nutzer:in / Nutzer*in / Nutzer_in.
            '/([a-zäöüß])Innen/u' => '$1/innen', // Binnen-I plural: NutzerInnen.
            '/([a-zäöüß])In\b/u' => '$1/in', // Binnen-I singular: NutzerIn.
            '/\b(ein|kein|Ein|Kein)[:*_]e\b/u' => '$1/e', // Articles: ein:e / ein_e / kein*e.
            '/([A-Za-zäöüß]*e)[:*_]r\b/u' => '$1/r', // Adjective endings: welche:r / zugewiesene_r.
            '/\bihm[:*_]ihr\b/u' => 'ihm/ihr',
            '/\bder[:*_]die\b/u' => 'der/die',
            '/\bjede[:*_]n\b/u' => 'jede/n',
        ];
        return [array_keys($patterns), array_values($patterns)];
    }
}
