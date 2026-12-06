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
 * Gallery: a grid of images with captions and a full-size view.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class gallery extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 10;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 5h18v14H3zM3 15l5-5 4 4 3-3 6 6M15 9h.01';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => '',
            'columns' => '3',
            'ratio' => '4:3',
            'items' => [
                ['image' => '', 'alt' => '', 'caption' => 'Graduation day'],
                ['image' => '', 'alt' => '', 'caption' => 'Campus library'],
                ['image' => '', 'alt' => '', 'caption' => 'Design studio'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::f('content.ratio', 'seg', 'ratio', ['opts' => self::opts(['1:1' => '1:1', '4:3' => '4:3',
                '16:9' => '16:9', '3:4' => '3:4'], true)]),
            self::items('content.items', 'images', [
                self::f('image', 'image', 'imagefile'),
                self::f('alt', 'text', 'alttext', ['hint' => self::str('alttexthint')]),
                self::f('caption', 'text', 'caption'),
            ], ['itemlabel' => 'caption']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $ratio = in_array($c['ratio'], ['1:1', '4:3', '16:9', '3:4'], true) ? str_replace(':', ' / ', $c['ratio']) : '4 / 3';
        $items = self::item_data($block, 'items', $renderer);
        foreach ($items as $n => $item) {
            if (!$item['hasimg']) {
                $items[$n]['imgsrc'] = \local_retanipage_builder\local\art::data_uri('Grid', 'Lime', $n + 1);
            }
        }
        return ['p' => $c, 'items' => $items, 'cols' => (int) $c['columns'] ?: 3, 'ratio' => $ratio];
    }
}
