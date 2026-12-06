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
 * Steps: a numbered how-it-works sequence.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class steps extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 40;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 6h4M4 12h8M4 18h12M18 6l2 2 3-4';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'How it works',
            'layout' => 'row',
            'items' => [
                ['title' => 'Create an account', 'text' => 'Sign up in a minute with your email.'],
                ['title' => 'Pick a course', 'text' => 'Browse by subject and start with a free lesson.'],
                ['title' => 'Earn your certificate', 'text' => 'Finish the projects and share your certificate.'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.layout', 'seg', 'steplayout', ['opts' => self::opts(['row' => 'layoutrow',
                'column' => 'layoutcolumn'])]),
            self::items('content.items', 'steps', [
                self::f('title', 'text', 'title'),
                self::f('text', 'area', 'body', ['rows' => 3]),
            ], ['itemlabel' => 'title', 'max' => 12]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return ['p' => $c, 'items' => self::item_data($block, 'items', $renderer), 'isrow' => $c['layout'] !== 'column'];
    }
}
