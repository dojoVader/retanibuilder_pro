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
 * Tabs: content panels switched by tabs.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tabs extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 30;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 8h6V5h6v3h6v11H3z';
    }

    #[\Override]
    public function require_js(): void {
        $this->load_interactive();
    }

    #[\Override]
    public function default_content(): array {
        return [
            'items' => [
                ['label' => 'Overview', 'body' => 'What the course covers and who it is for.'],
                ['label' => 'Syllabus', 'body' => "Week 1: Foundations\nWeek 2: Analysis\nWeek 3: Project"],
                ['label' => 'Fees', 'body' => 'Pay monthly or once. Scholarships are available.'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::items('content.items', 'tabsitems', [
                self::f('label', 'text', 'label'),
                self::f('body', 'area', 'body', ['rows' => 6]),
            ], ['itemlabel' => 'label', 'max' => 10]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        return ['items' => self::item_data($block, 'items', $renderer), 'domid' => self::domid($block)];
    }
}
