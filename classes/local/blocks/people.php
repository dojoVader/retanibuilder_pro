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
 * People: team members or tutors with photo, role and bio.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class people extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 70;
    }

    #[\Override]
    public function icon(): string {
        return 'M8 11a3 3 0 100-6 3 3 0 000 6zM16 11a3 3 0 100-6 3 3 0 000 6zM2 20c0-3 3-5 6-5s6 2 6 5M14 15c3 0 8 1 8 5';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Meet your tutors',
            'columns' => '4',
            'items' => [
                ['name' => 'Tunde Bakare', 'role' => 'Data science', 'bio' => '', 'image' => '', 'url' => ''],
                ['name' => 'Ngozi Eze', 'role' => 'Product design', 'bio' => '', 'image' => '', 'url' => ''],
                ['name' => 'Sam Wilson', 'role' => 'Web development', 'bio' => '', 'image' => '', 'url' => ''],
                ['name' => 'Aisha Bello', 'role' => 'Business', 'bio' => '', 'image' => '', 'url' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::items('content.items', 'people', [
                self::f('name', 'text', 'name'),
                self::f('role', 'text', 'quoterole'),
                self::f('bio', 'area', 'bio', ['rows' => 3]),
                self::f('image', 'image', 'photo'),
                self::f('url', 'text', 'profilelink', ['hint' => self::str('urlhint')]),
            ], ['itemlabel' => 'name', 'max' => 24]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(function ($i) {
            $initials = '';
            foreach (preg_split('/\s+/', trim($i['name'])) as $word) {
                $initials .= \core_text::strtoupper(\core_text::substr($word, 0, 1));
            }
            return $i + ['initials' => \core_text::substr($initials, 0, 2)];
        }, self::item_data($block, 'items', $renderer));
        return ['p' => $c, 'items' => $items, 'cols' => (int) $c['columns'] ?: 4];
    }
}
