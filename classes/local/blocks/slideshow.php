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

namespace local_retani_pro\local\blocks;

use local_retanipage_builder\local\block_renderer;

/**
 * Slideshow: full-width slides with text and a button, arrows, dots and autoplay.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class slideshow extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 10;
    }

    #[\Override]
    public function icon(): string {
        return 'M2 6h20v12H2zM7 21h10M6 12l-2 0M20 12h-2';
    }

    #[\Override]
    public function default_padding(): string {
        return 'S';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Dark';
    }

    #[\Override]
    public function require_js(): void {
        $this->load_interactive();
    }

    #[\Override]
    public function default_content(): array {
        return [
            'height' => 'M',
            'autoplay' => true,
            'interval' => 6,
            'items' => [
                ['image' => '', 'alt' => '', 'title' => 'New courses this term', 'text' => 'Data, design and business.',
                    'cta' => 'See courses', 'url' => '/course/index.php'],
                ['image' => '', 'alt' => '', 'title' => 'Study anywhere', 'text' => 'Download the app and learn offline.',
                    'cta' => '', 'url' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.height', 'seg', 'slideheight', ['opts' => self::opts(['S' => 'S', 'M' => 'M', 'L' => 'L'], true)]),
            self::f('content.autoplay', 'toggle', 'autoplay'),
            self::f('content.interval', 'range', 'interval', ['min' => 3, 'max' => 20, 'step' => 1, 'unit' => 's',
                'showif' => ['content.autoplay' => true]]),
            self::items('content.items', 'slides', [
                self::f('image', 'image', 'imagefile'),
                self::f('alt', 'text', 'alttext', ['hint' => self::str('alttexthint')]),
                self::f('title', 'text', 'title'),
                self::f('text', 'area', 'body', ['rows' => 2]),
                self::f('cta', 'text', 'buttonlabel'),
                self::f('url', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            ], ['itemlabel' => 'title', 'max' => 12]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = self::item_data($block, 'items', $renderer);
        foreach ($items as $n => $item) {
            if (!$item['hasimg']) {
                $items[$n]['imgsrc'] = \local_retanipage_builder\local\art::data_uri('Orbit', 'Lime', $n * 7 + 3);
            }
            $items[$n]['slidelabel'] = get_string('slidenofm', 'local_retani_pro', ['n' => $n + 1, 'm' => count($items)]);
        }
        return ['p' => $c, 'items' => $items, 'heightclass' => 'is-' . strtolower($c['height']),
            'autoplay' => !empty($c['autoplay']), 'interval' => max(3, min(20, (int) $c['interval'])) * 1000,
            'multiple' => count($items) > 1, 'domid' => self::domid($block)];
    }
}
