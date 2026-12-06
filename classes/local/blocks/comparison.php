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
 * Comparison table: features against plans, with yes and no marks.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class comparison extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 90;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 5h18v14H3zM9 5v14M15 5v14M5 10l1 1 2-2';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Compare plans',
            'columns' => 'Starter | Learner | Team',
            'highlight' => 2,
            'items' => [
                ['label' => 'Course previews', 'values' => 'yes | yes | yes'],
                ['label' => 'Certificates', 'values' => 'no | yes | yes'],
                ['label' => 'Tutor support', 'values' => 'no | yes | yes'],
                ['label' => 'Reports', 'values' => 'no | no | yes'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.columns', 'text', 'comparecolumns', ['hint' => self::str('pipehint')]),
            self::f('content.highlight', 'range', 'highlightcolumn', ['min' => 1, 'max' => 6, 'step' => 1]),
            self::items('content.items', 'rows', [
                self::f('label', 'text', 'label'),
                self::f('values', 'text', 'comparevalues', ['hint' => self::str('comparevalueshint')]),
            ], ['itemlabel' => 'label']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $cols = array_map('trim', explode('|', (string) $c['columns']));
        $hl = (int) $c['highlight'];
        $head = [];
        foreach ($cols as $i => $col) {
            $head[] = ['text' => $col, 'hl' => $i + 1 === $hl];
        }
        $rows = [];
        foreach (self::item_data($block, 'items', $renderer) as $item) {
            $values = array_map('trim', explode('|', (string) $item['values']));
            $cells = [];
            foreach (array_keys($cols) as $i) {
                $v = $values[$i] ?? '';
                $low = \core_text::strtolower($v);
                $cells[] = ['text' => $v, 'yes' => in_array($low, ['yes', 'y', '✓', 'true'], true),
                    'no' => in_array($low, ['no', 'n', '✗', '-', 'false', ''], true), 'hl' => $i + 1 === $hl];
            }
            $rows[] = ['label' => $item['label'], 'cells' => $cells];
        }
        return ['p' => $c, 'head' => $head, 'rows' => $rows, 'yes' => get_string('yes'), 'no' => get_string('no')];
    }
}
