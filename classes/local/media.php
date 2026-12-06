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

namespace local_retani_pro\local;

/**
 * Media helpers: video sources, allowed embeds and dates.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class media {
    /** @var string Default hosts allowed in the Embed block (one per line in the setting). */
    public const DEFAULT_EMBED_HOSTS = "www.youtube-nocookie.com\nwww.youtube.com\nplayer.vimeo.com\nwww.google.com\n" .
        "docs.google.com\nforms.office.com\nh5p.org\nviewer.diagrams.net\npadlet.com\nview.genially.com\nwww.canva.com\n" .
        "embed.figma.com\nwww.openstreetmap.org";

    /**
     * Where a video URL plays from: an embed player (YouTube, Vimeo) or a video file.
     *
     * @param string $url Absolute URL.
     * @return array kind (embed, file or none) and src.
     */
    public static function video_source(string $url): array {
        if ($url === '') {
            return ['kind' => 'none', 'src' => ''];
        }
        $patterns = [
            '#^https?://(?:www\.|m\.)?youtube\.com/watch\?(?:.*&)?v=([\w-]{6,20})#i' => 'https://www.youtube-nocookie.com/embed/%s',
            '#^https?://(?:www\.)?youtube\.com/(?:embed|shorts|live)/([\w-]{6,20})#i' =>
                'https://www.youtube-nocookie.com/embed/%s',
            '#^https?://(?:www\.)?youtube-nocookie\.com/embed/([\w-]{6,20})#i' => 'https://www.youtube-nocookie.com/embed/%s',
            '#^https?://youtu\.be/([\w-]{6,20})#i' => 'https://www.youtube-nocookie.com/embed/%s',
            '#^https?://(?:www\.)?vimeo\.com/(\d{5,12})#i' => 'https://player.vimeo.com/video/%s',
            '#^https?://player\.vimeo\.com/video/(\d{5,12})#i' => 'https://player.vimeo.com/video/%s',
        ];
        foreach ($patterns as $pattern => $embed) {
            if (preg_match($pattern, $url, $m)) {
                return ['kind' => 'embed', 'src' => sprintf($embed, $m[1])];
            }
        }
        $path = (string) parse_url($url, PHP_URL_PATH);
        if (preg_match('/\.(mp4|webm|ogv|ogg|mov|m4v)$/i', $path) || str_contains($url, '/pluginfile.php/')) {
            return ['kind' => 'file', 'src' => $url];
        }
        return ['kind' => 'none', 'src' => ''];
    }

    /**
     * Hosts allowed in the Embed block.
     *
     * @return string[]
     */
    public static function embed_hosts(): array {
        $setting = get_config('local_retani_pro', 'embedhosts');
        $setting = ($setting === false || $setting === null) ? self::DEFAULT_EMBED_HOSTS : (string) $setting;
        $hosts = array_filter(array_map(fn($h) => \core_text::strtolower(trim($h)), preg_split('/[\s,]+/', $setting)));
        return array_values(array_unique($hosts));
    }

    /**
     * The URL to frame when it is https and its host is allowed, else ''.
     *
     * @param string $url
     * @return string
     */
    public static function embed_source(string $url): string {
        if (!preg_match('#^https://#i', $url)) {
            return '';
        }
        $host = \core_text::strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return '';
        }
        foreach (self::embed_hosts() as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
                return $url;
            }
        }
        return '';
    }

    /**
     * A "YYYY-MM-DD HH:MM" date in the user's time zone, as a timestamp; 0 when it cannot be read.
     *
     * @param string $value
     * @return int
     */
    public static function parse_datetime(string $value): int {
        $value = trim($value);
        $tz = \core_date::get_user_timezone_object();
        foreach (['Y-m-d H:i', 'Y-m-d\TH:i', 'Y-m-d'] as $format) {
            $date = \DateTime::createFromFormat('!' . $format, $value, $tz);
            if ($date && $date->format($format) === $value) {
                return $date->getTimestamp();
            }
        }
        return 0;
    }
}
