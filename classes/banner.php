<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_runningtext;

use html_writer;

/**
 * Running text banner renderer and validation helpers.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class banner {
    /** @var string Default separator between multi-line entries. */
    public const DEFAULT_SEPARATOR = '•';

    /** @var string Default banner background colour. */
    public const DEFAULT_BGCOLOR = '#c8102e';

    /** @var string Default banner text colour. */
    public const DEFAULT_TEXTCOLOR = '#ffffff';

    /** @var int Default scroll duration in seconds. */
    public const DEFAULT_SPEED = 25;

    /** @var int Minimum allowed scroll duration in seconds. */
    public const MIN_SPEED = 5;

    /** @var int Maximum allowed scroll duration in seconds. */
    public const MAX_SPEED = 120;

    /** @var string[] Page layouts where the banner must never appear. */
    public const EXCLUDED_LAYOUTS = [
        'embedded',
        'popup',
        'print',
        'redirect',
        'maintenance',
        'frametop',
        'secure',
    ];

    /**
     * Render the running text banner HTML, or an empty string when inactive.
     *
     * @return string
     */
    public static function render_html(): string {
        global $CFG;

        if (
            during_initial_install() ||
            !empty($CFG->upgraderunning) ||
            (defined('CLI_SCRIPT') && CLI_SCRIPT) ||
            (defined('AJAX_SCRIPT') && AJAX_SCRIPT) ||
            (defined('WS_SERVER') && WS_SERVER) ||
            (defined('ABORT_AFTER_CONFIG') && ABORT_AFTER_CONFIG)
        ) {
            return '';
        }

        try {
            $config = get_config('local_runningtext');
        } catch (\Throwable $e) {
            return '';
        }

        if (!$config instanceof \stdClass || !self::should_display($config)) {
            return '';
        }

        $rawtext = isset($config->text) ? (string)$config->text : '';
        $lines = self::extract_lines($rawtext);
        if (empty($lines)) {
            return '';
        }

        $separator = isset($config->separator) ? trim((string)$config->separator) : self::DEFAULT_SEPARATOR;
        $linkurl = self::sanitize_url(isset($config->linkurl) ? (string)$config->linkurl : '');
        $bgcolor = self::sanitize_hex_color(
            isset($config->bgcolor) ? (string)$config->bgcolor : null,
            self::DEFAULT_BGCOLOR
        );
        $textcolor = self::sanitize_hex_color(
            isset($config->textcolor) ? (string)$config->textcolor : null,
            self::DEFAULT_TEXTCOLOR
        );
        $speed = self::sanitize_speed($config->speed ?? self::DEFAULT_SPEED);
        $pauseonhover = !isset($config->pauseonhover) || !empty($config->pauseonhover);
        $dismissible = !empty($config->dismissible);

        $contenthtml = self::build_content_html($lines, $separator);

        $classes = ['local-runningtext', 'd-print-none'];
        if ($pauseonhover) {
            $classes[] = 'local-runningtext--pause-hover';
        }
        if ($dismissible) {
            $classes[] = 'local-runningtext--dismissible';
        }
        if ($linkurl !== '') {
            $classes[] = 'local-runningtext--linked';
        }

        $style = sprintf(
            '--local-runningtext-bg:%s;--local-runningtext-color:%s;--local-runningtext-speed:%ds;',
            $bgcolor,
            $textcolor,
            $speed
        );

        $primaryinner = self::wrap_item_html($contenthtml, $linkurl, false);
        $cloneinner = self::wrap_item_html($contenthtml, $linkurl, true);

        $viewport = html_writer::div(
            html_writer::div($primaryinner, 'local-runningtext__group') .
            html_writer::div($cloneinner, 'local-runningtext__group', ['aria-hidden' => 'true']),
            'local-runningtext__viewport'
        );

        $dismisshtml = '';
        $scripthtml = '';
        $bannerattrs = [
            'id' => 'local-runningtext-banner',
            'class' => implode(' ', $classes),
            'role' => 'region',
            'aria-label' => get_string('bannerlabel', 'local_runningtext'),
            'style' => $style,
        ];

        if ($dismissible) {
            $token = substr(sha1(implode("\n", $lines) . '|' . $linkurl), 0, 12);
            $bannerattrs['data-dismiss-token'] = $token;
            $dismisslabel = get_string('dismiss', 'local_runningtext');
            $closeicon = '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" ' .
                'xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">' .
                '<path d="M3 3L11 11M11 3L3 11" stroke="currentColor" stroke-width="1.8" ' .
                'stroke-linecap="round"/></svg>';

            $dismisshtml = html_writer::tag('button', $closeicon, [
                'type' => 'button',
                'class' => 'local-runningtext__dismiss',
                'aria-label' => $dismisslabel,
                'title' => $dismisslabel,
            ]);

            $scripthtml = self::build_dismiss_script();
        }

        return html_writer::tag('div', $viewport . $dismisshtml, $bannerattrs) . $scripthtml;
    }

    /**
     * Determine whether the banner should be displayed on the current page.
     *
     * @param \stdClass $config Plugin configuration object.
     * @return bool
     */
    public static function should_display(\stdClass $config): bool {
        global $PAGE;

        if (empty($config->enabled)) {
            return false;
        }

        $pagelayout = (isset($PAGE) && isset($PAGE->pagelayout)) ? (string)$PAGE->pagelayout : '';
        if ($pagelayout !== '' && in_array($pagelayout, self::EXCLUDED_LAYOUTS, true)) {
            return false;
        }

        $showonlogin = !isset($config->showonlogin) || !empty($config->showonlogin);
        if (!$showonlogin) {
            if ($pagelayout === 'login') {
                return false;
            }
            if (!isloggedin() || isguestuser()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Split multi-line input into trimmed non-empty lines.
     *
     * @param string $rawtext Raw textarea content.
     * @return string[]
     */
    public static function extract_lines(string $rawtext): array {
        $split = preg_split('/\R/u', $rawtext);
        if ($split === false) {
            return [];
        }

        $lines = [];
        foreach ($split as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $lines[] = $trimmed;
            }
        }

        return $lines;
    }

    /**
     * Validate a hex colour value (#RGB or #RRGGBB), returning the fallback if invalid.
     *
     * @param string|null $color Candidate colour string.
     * @param string $default Safe hex fallback.
     * @return string
     */
    public static function sanitize_hex_color(?string $color, string $default): string {
        if ($color === null) {
            return $default;
        }

        $trimmed = trim($color);
        if (preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $trimmed) === 1) {
            return strtolower($trimmed);
        }

        return $default;
    }

    /**
     * Validate an optional URL (http/https or single-slash relative path /...).
     *
     * @param string|null $url Candidate URL.
     * @return string Validated URL or empty string.
     */
    public static function sanitize_url(?string $url): string {
        if ($url === null) {
            return '';
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return '';
        }

        // Reject whitespace and ASCII control characters.
        if (preg_match('/[\x00-\x20\x7f]/', $trimmed) === 1) {
            return '';
        }

        // Allow relative paths starting with a single slash, excluding protocol-relative //.
        if (preg_match('#^/(?!/).*$#', $trimmed) === 1) {
            return $trimmed;
        }

        // Allow absolute http:// or https:// URLs only.
        if (filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
            $parts = parse_url($trimmed);
            $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : '';
            if (in_array($scheme, ['http', 'https'], true) && !empty($parts['host'])) {
                return $trimmed;
            }
        }

        return '';
    }

    /**
     * Clamp animation duration to the allowed [MIN_SPEED, MAX_SPEED] range.
     *
     * @param mixed $speed Raw configured speed value.
     * @return int
     */
    public static function sanitize_speed($speed): int {
        if (!is_numeric($speed)) {
            return self::DEFAULT_SPEED;
        }

        $seconds = (int)$speed;
        if ($seconds < self::MIN_SPEED) {
            return self::MIN_SPEED;
        }
        if ($seconds > self::MAX_SPEED) {
            return self::MAX_SPEED;
        }

        return $seconds;
    }

    /**
     * Check whether a validated URL points to an external host.
     *
     * @param string $url Validated URL.
     * @return bool
     */
    protected static function is_external_url(string $url): bool {
        global $CFG;

        if ($url === '' || $url[0] === '/') {
            return false;
        }

        $urlhost = parse_url($url, PHP_URL_HOST);
        $sitehost = isset($CFG->wwwroot) ? parse_url($CFG->wwwroot, PHP_URL_HOST) : null;

        if (empty($urlhost)) {
            return false;
        }

        return $sitehost === null || strcasecmp($urlhost, $sitehost) !== 0;
    }

    /**
     * Build escaped HTML segments for one ticker group.
     *
     * @param string[] $lines Non-empty announcement lines.
     * @param string $separator Trimmed separator string.
     * @return string
     */
    protected static function build_content_html(array $lines, string $separator): string {
        $segments = [];
        foreach ($lines as $line) {
            $segments[] = html_writer::span(s($line), 'local-runningtext__segment');
        }

        if (count($segments) === 1) {
            return $segments[0];
        }

        $sephtml = $separator !== ''
            ? html_writer::span(s($separator), 'local-runningtext__sep', ['aria-hidden' => 'true'])
            : html_writer::span(' ', 'local-runningtext__sep', ['aria-hidden' => 'true']);

        $html = implode($sephtml, $segments);

        if ($separator !== '') {
            $html .= html_writer::span(
                s($separator),
                'local-runningtext__sep local-runningtext__sep--loop',
                ['aria-hidden' => 'true']
            );
        }

        return $html;
    }

    /**
     * Wrap ticker group content in an anchor or span container.
     *
     * @param string $contenthtml Escaped inner HTML.
     * @param string $linkurl Validated URL or empty string.
     * @param bool $isclone Whether this is the decorative duplicate group.
     * @return string
     */
    protected static function wrap_item_html(string $contenthtml, string $linkurl, bool $isclone): string {
        if ($linkurl === '') {
            return html_writer::span($contenthtml, 'local-runningtext__item');
        }

        $attrs = [
            'class' => 'local-runningtext__item local-runningtext__link',
            'href' => $linkurl,
        ];
        if (self::is_external_url($linkurl)) {
            $attrs['rel'] = 'noopener noreferrer';
        }
        if ($isclone) {
            $attrs['tabindex'] = '-1';
        }

        return html_writer::tag('a', $contenthtml, $attrs);
    }

    /**
     * Build the minimal inline script for per-session dismissal via sessionStorage.
     *
     * Runs synchronously right after the banner element so a previously dismissed
     * banner is hidden before first paint without layout shift.
     *
     * @return string
     */
    protected static function build_dismiss_script(): string {
        return '<script>(function(){' .
            'var b=document.getElementById("local-runningtext-banner");' .
            'if(!b){return;}' .
            'var k="local_runningtext_dismissed",t=b.getAttribute("data-dismiss-token")||"1";' .
            'try{if(window.sessionStorage&&sessionStorage.getItem(k)===t){b.hidden=true;return;}}catch(e){}' .
            'var c=b.querySelector(".local-runningtext__dismiss");' .
            'if(c){c.addEventListener("click",function(){' .
            'b.hidden=true;' .
            'try{if(window.sessionStorage){sessionStorage.setItem(k,t);}}catch(e){}' .
            '});}' .
            '})();</script>';
    }
}
