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
 * Skill bars: labelled progress bars.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class skills extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 100;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 6h16M4 12h11M4 18h7';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'What you will learn',
            'showvalue' => true,
            'items' => [
                ['label' => 'Spreadsheets', 'percent' => 90],
                ['label' => 'SQL', 'percent' => 75],
                ['label' => 'Python', 'percent' => 60],
                ['label' => 'Data storytelling', 'percent' => 80],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.showvalue', 'toggle', 'showvalue'),
            self::items('content.items', 'skills', [
                self::f('label', 'text', 'label'),
                self::f('percent', 'range', 'percent', ['min' => 1, 'max' => 100, 'step' => 1, 'unit' => '%']),
            ], ['itemlabel' => 'label', 'max' => 20]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(
            fn($i) => array_merge($i, ['percent' => max(1, min(100, (int) $i['percent']))]),
            self::item_data($block, 'items', $renderer)
        );
        return ['p' => $c, 'items' => $items, 'showvalue' => !empty($c['showvalue'])];
    }
}
