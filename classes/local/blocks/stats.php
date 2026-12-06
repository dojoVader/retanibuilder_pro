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
 * Stats: big numbers with labels.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stats extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 20;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 20V10M10 20V4M16 20v-7M22 20H2';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Dark';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => '',
            'columns' => '4',
            'align' => 'left',
            'items' => [
                ['value' => '12,000+', 'label' => 'Learners'],
                ['value' => '140', 'label' => 'Courses'],
                ['value' => '94%', 'label' => 'Would recommend'],
                ['value' => '36', 'label' => 'Employer partners'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::f('content.align', 'seg', 'alignment', ['opts' => self::align_opts()]),
            self::items('content.items', 'stats', [
                self::f('value', 'text', 'statvalue'),
                self::f('label', 'text', 'label'),
            ], ['itemlabel' => 'value', 'max' => 8]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return ['p' => $c, 'items' => self::item_data($block, 'items', $renderer), 'cols' => (int) $c['columns'] ?: 4,
            'center' => $c['align'] === 'center'];
    }
}
