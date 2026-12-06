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
 * Image comparison: drag a handle to compare a before and after image.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class compare extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 60;
    }

    #[\Override]
    public function icon(): string {
        return 'M12 3v18M3 5h18v14H3zM9 12l-2 2M9 12l-2-2M15 12l2 2M15 12l2-2';
    }

    #[\Override]
    public function require_js(): void {
        $this->load_interactive();
    }

    #[\Override]
    public function default_content(): array {
        return [
            'caption' => '',
            'ratio' => '16:9',
            'items' => [
                ['label' => 'Before', 'image' => '', 'alt' => ''],
                ['label' => 'After', 'image' => '', 'alt' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.caption', 'text', 'caption'),
            self::f('content.ratio', 'seg', 'ratio', ['opts' => self::opts(['16:9' => '16:9', '4:3' => '4:3',
                '1:1' => '1:1'], true)]),
            self::items('content.items', 'images', [
                self::f('label', 'text', 'label'),
                self::f('image', 'image', 'imagefile'),
                self::f('alt', 'text', 'alttext', ['hint' => self::str('alttexthint')]),
            ], ['itemlabel' => 'label', 'max' => 2]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = self::item_data($block, 'items', $renderer);
        $fallback = ['Orbit', 'Waves'];
        foreach ([0, 1] as $n) {
            $items[$n] = ($items[$n] ?? ['label' => '', 'alt' => '', 'hasimg' => false, 'imgsrc' => '']);
            if (empty($items[$n]['hasimg'])) {
                $items[$n]['imgsrc'] = \local_retanipage_builder\local\art::data_uri($fallback[$n], 'Lime', 5);
            }
        }
        $ratio = in_array($c['ratio'], ['16:9', '4:3', '1:1'], true) ? str_replace(':', ' / ', $c['ratio']) : '16 / 9';
        return ['p' => $c, 'before' => $items[0], 'after' => $items[1], 'ratio' => $ratio, 'domid' => self::domid($block)];
    }
}
