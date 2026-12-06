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
 * Partner logos: a row of logos with optional links.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class logos extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 60;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 7h5v5H3zM10 7h5v5h-5zM17 7h4v5h-4zM6 15h12';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Trusted by employers and universities',
            'grayscale' => true,
            'items' => [
                ['name' => 'Partner one', 'image' => '', 'url' => ''],
                ['name' => 'Partner two', 'image' => '', 'url' => ''],
                ['name' => 'Partner three', 'image' => '', 'url' => ''],
                ['name' => 'Partner four', 'image' => '', 'url' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.grayscale', 'toggle', 'grayscale'),
            self::items('content.items', 'logos', [
                self::f('name', 'text', 'name'),
                self::f('image', 'image', 'imagefile'),
                self::f('url', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            ], ['itemlabel' => 'name', 'max' => 24]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return ['p' => $c, 'items' => self::item_data($block, 'items', $renderer), 'grayscale' => !empty($c['grayscale'])];
    }
}
