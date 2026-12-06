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
 * Accordion: sections that open and close.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class accordion extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 20;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 6h16M4 12h16M4 18h16M18 4l2 2-2 2';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => '',
            'openfirst' => true,
            'single' => true,
            'items' => [
                ['title' => 'Module 1: Foundations', 'body' => 'Spreadsheets, formulas and clean data.'],
                ['title' => 'Module 2: Analysis', 'body' => 'Pivot tables, SQL queries and charts.'],
                ['title' => 'Module 3: Project', 'body' => 'Analyse a real dataset and present your findings.'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.openfirst', 'toggle', 'openfirst'),
            self::f('content.single', 'toggle', 'singleopen'),
            self::items('content.items', 'sections', [
                self::f('title', 'text', 'title'),
                self::f('body', 'area', 'body', ['rows' => 5]),
            ], ['itemlabel' => 'title']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(
            fn($i) => $i + ['open' => $i['first'] && !empty($c['openfirst'])],
            self::item_data($block, 'items', $renderer)
        );
        return ['p' => $c, 'items' => $items, 'group' => !empty($c['single']) ? self::domid($block) : ''];
    }
}
