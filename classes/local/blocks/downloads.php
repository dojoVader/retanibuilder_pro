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
 * Downloads: a list of files or links with their type.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class downloads extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 50;
    }

    #[\Override]
    public function icon(): string {
        return 'M12 4v11M7 10l5 5 5-5M5 20h14';
    }

    #[\Override]
    public function default_width(): int {
        return 6;
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Course documents',
            'items' => [
                ['label' => 'Student handbook', 'url' => '', 'note' => 'PDF, 2 MB'],
                ['label' => 'Timetable', 'url' => '', 'note' => 'Spreadsheet'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::items('content.items', 'files', [
                self::f('label', 'text', 'label'),
                self::f('url', 'text', 'fileurl', ['hint' => self::str('fileurlhint')]),
                self::f('note', 'text', 'filenote'),
            ], ['itemlabel' => 'label']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(function ($i) {
            $path = (string) parse_url($i['href'], PHP_URL_PATH);
            $ext = \core_text::strtoupper(pathinfo($path, PATHINFO_EXTENSION));
            return $i + ['ext' => preg_match('/^[A-Z0-9]{1,5}$/', $ext) ? $ext : 'LINK'];
        }, self::item_data($block, 'items', $renderer));
        return ['p' => $c, 'items' => $items];
    }
}
